<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Hash,
    Session,
    Validator,
    DB,
    Str;
use App\Jobs\SendEmailJob;
use App\Models\VectorOrders,
    App\Models\Admin,
    App\Models\OrderComments,
    App\Models\OrderDesignFiles,
    App\Models\Notifications;
use App\Models\OrderStatus;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Carbon\Carbon;

class VectorOrdersController extends BaseController {

    public function __construct() {
        $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user->e_user_type != 'Admin' && $auth_user->e_user_type != 'Support') {
                return redirect(ADMIN_PATH . 'dashboard');
            }
            return $next($request);
        });
    }

    public function getIndex($field = '', $id = '') {
        $auth_user = auth()->guard('admin')->user();
        $order_status = new OrderStatus;

        if ($auth_user->e_user_type != 'Admin') {
            $order_status = $order_status->whereIn('id', [4, 5, 6]);
        }

        $order_status = $order_status->pluck('v_status', 'id');

        return View('admin.vector_orders.index', array('title' => 'Vector Orders', 'auth_user' => $auth_user, 'order_status' => $order_status, 'default_filter_field' => $field, 'default_filter_value' => $id));
    }

    public function anyListAjax($customer_id = '', Request $request) {

        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $sortColumn = array('', 'v_order_id', 'v_cust_id', 'v_design_name', 'v_turnaround', '', 'd_total_price', 'i_order_status_id', 'created_at');
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            $sortColumn = array('v_order_id', 'v_design_name', 'v_turnaround', 'created_at');
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
            $sortColumn = array('v_order_id', '', 'v_design_name', 'v_turnaround', 'i_order_status_id', 'created_at');
        }

        $query = new VectorOrders;

        if (isset($customer_id) && $customer_id != '') {
            $query = $query->where('i_customer_id', $customer_id);
        }

        $query = $query->with(['order_status', 'designer' => function($q) {
                $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
            }]);

        $query = $query->join('vector_order_detail', 'vector_orders.id', '=', 'vector_order_detail.i_order_id')->join('customers', 'vector_orders.i_customer_id', '=', 'customers.id');

        if ($auth_user->e_user_type == 'Admin') {
            $query = $query->with(['payment_transaction' => function($q) {
                    $q = $q->where('v_transaction_status', 'Approved');
                }]);
        }

        if (isset($data['cust_name']) && $data['cust_name'] != '') {
            $query->where(function($q) use ($data) {
                $q->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['cust_name'] . '%')->orWhere('customers.v_cust_id', $data['cust_name']);
            });
        }

        if (isset($data['designer_name']) && $data['designer_name'] != '') {
            $query = $query->whereHas('designer', function($q) use($data) {
                $q = $q->where(DB::raw('CONCAT(v_firstname, " ", v_lastname)'), 'LIKE', '%' . $data['designer_name'] . '%');
            });
        }

        if (isset($data['order_id']) && $data['order_id'] != '') {
            $query = $query->where('v_order_id', $data['order_id']);
        }
        if (isset($data['design_name']) && $data['design_name'] != '') {
            $query = $query->where('v_design_name', $data['design_name']);
        }

        if (isset($data['order_type']) && $data['order_type'] != '') {
            $query = $query->where('v_turnaround', $data['order_type']);
        }

        if (isset($data['price_min']) && $data['price_min'] != '') {
            $query = $query->where('d_total_price', '>=', $data['price_min']);
        }

        if (isset($data['price_max']) && $data['price_max'] != '') {
            $query = $query->where('d_total_price', '<=', $data['price_max']);
        }

        if (isset($data['order_date']) && $data['order_date'] != '') {
            $query = $query->where(DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y")'), $data['order_date']);
        }

        if ($auth_user->e_user_type == 'Designer') {
            if (isset($data['i_order_status_id']) && $data['i_order_status_id'] != '') {
                $query = $query->where('i_order_status_id', $data['i_order_status_id']);
            }
            $query = $query->where('i_designer_id', $auth_user->id);
        } else {
            if (isset($data['i_order_status_id']) && $data['i_order_status_id'] != '') {
                $query = $query->where('i_order_status_id', $data['i_order_status_id']);
            } else {
                // $query = $query->whereIn('i_order_status_id', [1, 3]);
            }
        }

        $query = $query->where('e_request_type', 'Place Order')->select('vector_order_detail.*', 'vector_orders.id', 'vector_orders.id as order_id', 'vector_orders.created_at as order_created_at', 'vector_orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'is_edited', 'd_reopen_date', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id');
//        $query = $query->where('is_delete', '0');

        $rec_per_page = REC_PER_PAGE;
        if (isset($data['length'])) {
            if ($data['length'] == '-1') {
                $rec_per_page = '';
            } else {
                $rec_per_page = $data['length'];
            }
        }

        $sort_order = '';
        $order_field = '';
        if (isset($data['order'])) {
            $sort_order = $data['order']['0']['dir'];
            $order_field = $sortColumn[$data['order']['0']['column']];
        }

        if ($sort_order != '' && $order_field != '') {
            $query = $query->orderBy($order_field, $sort_order);
        } else {
            $query = $query->orderBy('updated_at', 'desc');
        }
        $records = $query->paginate($rec_per_page);
        ;
        $records = $records->toArray();
        $recordsData = array();

        /* echo auth()->guard('admin')->user()->e_user_type;
          exit; */

        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $recordsData = $this->getListForAdmin($records);
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            $recordsData = $this->getListForDesigner($records);
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
            $recordsData = $this->getListForSupportUser($records);
        }


        $return_data['data'] = $recordsData;
        $return_data['recordsTotal'] = $records['total'];
        $return_data['recordsFiltered'] = $records['total'];

        return $return_data;
    }

    public function getListForAdmin($records) {
        $orderOptions = $this->getVectorOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            $chk_box = '<input type="checkbox" name="id[]" value="' . $val['id'] . '" class="delete_' . $val['order_id'] . '">';
            $recordsData[$key][$index++] = $chk_box;

            $rowColor = '';
            if ($val['is_edited'] == '1') {
                $rowColor = 'light-yellow';
            } else if ($val['i_order_status_id'] == '1') {
                $rowColor = 'light-blue';
            } else if ($val['i_order_status_id'] == '8') {
                $rowColor = 'light-green';
            } else if ($val['i_order_status_id'] == '5') {
                $rowColor = 'in-process-color';
            }

            $reopenOrder = '';
            if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                $reopenOrder = '<br> <span class="label label-sm label-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;"> Edit request </span>';
            }

            $recordsData[$key][$index++] = '<span class="row-type" row-color="' . $rowColor . '">' . $val['v_order_id'] . '</span>' . $reopenOrder;
            $recordsData[$key][$index++] = $val['v_firstname'] . ' ' . $val['v_lastname'];
            $recordsData[$key][$index++] = $val['v_design_name'];

            if ($val['v_turnaround'] == '1') {
                $turnaround = '<span class="badge outline-badge-rush">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else if ($val['v_turnaround'] == '2') {
                $turnaround = '<span class="badge outline-badge-nextday">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else {
                $turnaround = '<span class="badge outline-badge-twodays">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            }

            $recordsData[$key][$index++] = $turnaround;

            $recordsData[$key][$index++] = isset($val['designer']['id']) ? $val['designer']['manager_name'] : '';
            $recordsData[$key][$index++] = '$' . number_format($val['d_total_price'] + ($val['d_additional_cost'] !== null ? $val['d_additional_cost'] : 0), 2, '.', ',');
            $recordsData[$key][$index++] = $val['order_status']['v_status'];
            $recordsData[$key][$index++] = date('d-m-Y H:i A', strtotime($val['created_at']));

            $needToPay = $val['d_total_price'] + $val['d_additional_cost'];
            $paidAmount = 0;
            foreach ($val['payment_transaction'] as $va) {
                $paidAmount += $va['v_transaction_amount'];
            }

            if ($needToPay <= $paidAmount) {
                $pstatus = 'Paid';
            } else {
                $pstatus = 'Unpaid';
            }

            $recordsData[$key][$index++] = $pstatus;

            $needTime = 0;
            if ($val['v_turnaround'] == '1') {
                $needTime = 8;
            } else if ($val['v_turnaround'] == '2') {
                $needTime = 24;
            } else if ($val['v_turnaround'] == '3') {
                $needTime = 48;
            }

            $createdAt = Carbon::parse($val['order_created_at'])->addHours($needTime);
            $currentDate = Carbon::now();

            $remainingTime = '00:00';

            if ($createdAt > $currentDate) {
                $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                $remainingTime = $createdAt->diff($currentDate)->format('%H:%I');
            }
            $recordsData[$key][$index++] = $remainingTime;

            $action = '<a class="btn btn-sm blue-hoki margin-bottom-5" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'vector-art-order/detail/' . $val['order_id'] . '" title="View"><i class="fa fa-eye"></i> View </a>';

            $action .= '<a class="edit btn default btn-sm yellow-gold margin-bottom-5" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'vector-art-order/edit/' . $val['order_id'] . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

            $action .= '<a href="javascript:;" id="delete_record" rel="' . $val['order_id'] . '" delete-url="' . ADMIN_URL . 'vector-art-order/delete/' . $val['order_id'] . '" class="btn btn-sm btn-outline red margin-bottom-5" title="Delete"><i class="fa fa-times"></i> Delete </a>';

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function getListForDesigner($records) {
        $orderOptions = $this->getVectorOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            // $chk_box = '<input type="checkbox" name="id[]" value="'.$val['id'].'" class="delete_'.$val['order_id'].'">';
            // $recordsData[$key][$index++] = $chk_box;
            $reopenOrder = '';
            if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                $reopenOrder = '<br> <span class="label label-sm label-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;"> Edit request </span>';
            }

            $recordsData[$key][$index++] = '<span>' . $val['v_order_id'] . '</span>' . $reopenOrder;
            $recordsData[$key][$index++] = $val['v_design_name'];
            if ($val['v_turnaround'] == '1') {
                $turnaround = '<span class="badge outline-badge-rush">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else if ($val['v_turnaround'] == '2') {
                $turnaround = '<span class="badge outline-badge-nextday">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else {
                $turnaround = '<span class="badge outline-badge-twodays">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            }

            $recordsData[$key][$index++] = $turnaround;
            if ($val['i_order_status_id'] == '4') {
                $status = 'Assigned to you';
            } else if (in_array($val['i_order_status_id'], [2, 3, 5])) {
                $status = 'In-Process';
            } else if ($val['i_order_status_id'] == '8') {
                $status = 'Under Review';
            } else if ($val['i_order_status_id'] == '6' || $val['i_order_status_id'] == '7') {
                $status = 'Ready';
            } else if ($val['i_order_status_id'] == '1') {
                $status = 'New Order';
            } else {
                $status = 'In-Process';
            }
            $recordsData[$key][$index++] = $status;
            $recordsData[$key][$index++] = date('d-m-Y H:i A', strtotime($val['created_at']));

            $needTime = 0;
            if ($val['v_turnaround'] == '1') {
                $needTime = 8;
            } else if ($val['v_turnaround'] == '2') {
                $needTime = 24;
            } else if ($val['v_turnaround'] == '3') {
                $needTime = 48;
            }

            $createdAt = Carbon::parse($val['order_created_at'])->addHours($needTime);
            $currentDate = Carbon::now();

            $remainingTime = '00:00';

            if ($createdAt > $currentDate) {
                $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                $remainingTime = $createdAt->diff($currentDate)->format('%H:%I');
            }
            $recordsData[$key][$index++] = $remainingTime;

            $action = '<a class="btn btn-sm blue-hoki" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'vector-art-order/detail/' . $val['order_id'] . '" title="View"><i class="fa fa-eye"></i> View </a>';

            /* $action .= '<a class="edit btn default btn-sm yellow-gold margin-bottom-5" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'order/edit/' . $val['order_id'] . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>'; */

            //$action .= '<a href="javascript:;" id="delete_record" rel="' . $val['order_id'] . '" delete-url="' . ADMIN_URL . 'order/delete/' . $val['order_id'] . '" class="btn btn-sm btn-outline red" title="Delete"><i class="fa fa-times"></i> Delete </a>';

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function getListForManager($records) {
        $orderOptions = $this->getVectorOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            // $chk_box = '<input type="checkbox" name="id[]" value="'.$val['id'].'" class="delete_'.$val['order_id'].'">';
            // $recordsData[$key][$index++] = $chk_box;
            $rowColor = '';
            if ($val['is_edited'] == '1') {
                $rowColor = 'light-yellow';
            } else if ($val['i_order_status_id'] == '1') {
                $rowColor = 'light-blue';
            } else if ($val['i_order_status_id'] == '8') {
                $rowColor = 'light-green';
            } else if ($val['i_order_status_id'] == '5') {
                $rowColor = 'in-process-color';
            }

            $recordsData[$key][$index++] = '<span class="row-type" row-color="' . $rowColor . '">' . $val['v_order_id'] . '</span>';

            // $recordsData[$key][$index++] = $val['customer']['v_firstname'] . ' ' . $val['customer']['v_lastname'];
            $recordsData[$key][$index++] = $val['v_design_name'];

            if ($val['v_turnaround'] == '1') {
                $turnaround = '<span class="badge outline-badge-rush">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else if ($val['v_turnaround'] == '2') {
                $turnaround = '<span class="badge outline-badge-nextday">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else {
                $turnaround = '<span class="badge outline-badge-twodays">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            }

            $recordsData[$key][$index++] = $turnaround;
            $recordsData[$key][$index++] = $val['order_status']['v_status'];
            $recordsData[$key][$index++] = date('d-m-Y H:i A', strtotime($val['created_at']));

            $action = '<a class="btn btn-sm blue-hoki margin-bottom-5" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'vector-art-order/detail/' . $val['order_id'] . '" title="View"><i class="fa fa-eye"></i> View </a>';

            $action .= '<a class="edit btn default btn-sm yellow-gold margin-bottom-5" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'vector-art-order/edit/' . $val['order_id'] . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';


            // $action .= '<a href="javascript:;" id="delete_record" rel="' . $val['order_id'] . '" delete-url="' . ADMIN_URL . 'vector-art-order/delete/' . $val['order_id'] . '" class="btn btn-sm btn-outline red" title="Delete"><i class="fa fa-times"></i> Delete </a>';

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function getListForSupport($records) {
        $orderOptions = $this->getVectorOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            // $chk_box = '<input type="checkbox" name="id[]" value="'.$val['id'].'" class="delete_'.$val['order_id'].'">';
            // $recordsData[$key][$index++] = $chk_box;
            $recordsData[$key][$index++] = $val['v_order_id'];
            $recordsData[$key][$index++] = $val['v_firstname'] . ' ' . $val['v_lastname'];
            $recordsData[$key][$index++] = $val['v_design_name'];
            if ($val['v_turnaround'] == '1') {
                $turnaround = '<span class="badge outline-badge-rush">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else if ($val['v_turnaround'] == '2') {
                $turnaround = '<span class="badge outline-badge-nextday">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else {
                $turnaround = '<span class="badge outline-badge-twodays">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            }

            $recordsData[$key][$index++] = $turnaround;
            $recordsData[$key][$index++] = $val['order_status']['v_status'];
            $recordsData[$key][$index++] = date('d-m-Y H:i A', strtotime($val['created_at']));

            $action = '<a class="btn btn-sm blue-hoki margin-bottom-5" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'vector-art-order/detail/' . $val['order_id'] . '" title="View"><i class="fa fa-eye"></i> View </a>';

            if (!in_array($val['i_order_status_id'], [6, 7, 8])) {
                $action .= '<a class="edit btn default btn-sm yellow-gold margin-bottom-5" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'vector-art-order/edit/' . $val['order_id'] . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';
            }

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function getListForSupportUser($records) {
        $orderOptions = $this->getVectorOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            // $chk_box = '<input type="checkbox" name="id[]" value="'.$val['id'].'" class="delete_'.$val['order_id'].'">';
            // $recordsData[$key][$index++] = $chk_box;
            $recordsData[$key][$index++] = $val['v_order_id'];
            $recordsData[$key][$index++] = $val['v_firstname'] . ' ' . $val['v_lastname'];
            $recordsData[$key][$index++] = $val['v_design_name'];
            if ($val['v_turnaround'] == '1') {
                $turnaround = '<span class="badge outline-badge-rush">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else if ($val['v_turnaround'] == '2') {
                $turnaround = '<span class="badge outline-badge-nextday">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            } else {
                $turnaround = '<span class="badge outline-badge-twodays">' . $orderOptions['turnaround'][$val['v_turnaround']] . '</span>';
            }

            $recordsData[$key][$index++] = $turnaround;
            $recordsData[$key][$index++] = $val['order_status']['v_status'];
            $recordsData[$key][$index++] = date('d-m-Y H:i A', strtotime($val['created_at']));

            $action = '<a class="btn btn-sm blue-hoki margin-bottom-5" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'vector-art-order/detail/' . $val['order_id'] . '" title="View"><i class="fa fa-eye"></i> View </a>';

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function orderDetail($id) {
        $record = VectorOrders::where('id', $id)->where('e_request_type', 'Place Order')->with(['customer', 'order_status', 'payment_transaction', 'order_detail', 'designer' => function($q) {
                        $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
                    }, 'order_comments' => function($q) {
                        $q = $q->select('id', 'i_order_id', 'i_customer_id', 'i_adminuser_id', 'v_comments', 'v_attachments', 'e_page', 'e_read', 'created_at')->orderBy('created_at', 'asc');
                    }])->whereHas('order_detail')->first();

        if (!isset($record) && empty($record)) {
            return redirect(ADMIN_URL . 'vector-art-orders');
        }

        $designers = Admin::where('e_status', 'Active')->where('e_user_type', 'Designer')->select(DB::raw('CONCAT(v_firstname, " ", v_lastname) as v_name'), 'id')->pluck('v_name', 'id');

        $orderOptions = $this->getVectorOrderOption();

        OrderComments::where('i_order_id', $record->id)->whereNotNull('i_customer_id')->where('e_read', '0')->update(['e_read' => '1']);

        Notifications::where('i_order_id', $record->id)->where('e_rel_type', 'Vector Order')->where('i_user_id', auth()->guard('admin')->user()->id)->update(['e_read' => '1']);
        $totalDuration = AdminUserTimeTracking::where(['order_id' => $id])->join('administrator', 'admin_user_time_tracking.admin_user_id', '=', 'administrator.id')->select('v_firstname', 'v_lastname', 'admin_user_id', DB::raw("SEC_TO_TIME(SUM( TIME_TO_SEC( TIMEDIFF(upload_time,download_time)))) as timesum"))->groupBy('admin_user_id')->get();

        return View('admin.vector_orders.detail', ['title' => 'Order Detail', 'record' => $record, 'orderOptions' => $orderOptions, 'designers' => $designers, 'totalDuration' => $totalDuration]);
    }

    public function assignDesigner(Request $request) {
        $data = $request->all();
        if (isset($data['order_id']) && isset($data['order_designer_id'])) {
            $record = VectorOrders::where('id', $data['order_id'])->first();
            $record->i_designer_id = $data['order_designer_id'];
            $record->i_order_status_id = 4;
            if ($record->save()) {
                $order_option = $this->getVectorOrderOption();

                // Send to designer
                $objEmailTemplate = EmailTemplate::find(5)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'vector-art-order/detail/' . $record->id, $strTemplate);

                $searchFields = ['[ORDER_DATE]', '[ORDER_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[DESIGN_TYPE]', '[TURNAROUND]',
                    '[YOU_DESIGN]'];

                $designs = [];
                if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                    $designs = json_decode($record->order_detail->v_design);
                }

                $designLink = '';
                foreach ($designs as $index => $design) {
                    if (file_exists(CUSTOMER_DESIGNS_PATH . $design)) {
//                        $imgExp = explode('_', $design, 2);
//                        $display_name = $record->v_order_id . '-' . (count($imgExp) > 1 ? $imgExp[1] : $imgExp[0]);

                        $designLink .= '<a href="' . SITE_URL . CUSTOMER_DESIGNS_PATH . $design . '" download="' . ($design) . '">' . ($design) . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
                    }
                }

                $fieldValues = [Carbon::createFromFormat('Y-m-d H:i:s', $record->created_at)->format('m-d-Y H:i A'), $record->v_order_id, $record->order_detail->v_design_name, $record->order_detail->v_po_number, $record->order_detail->e_design_type, $order_option['turnaround'][$record->order_detail->v_turnaround],
                    $designLink];

                $strTemplate = str_replace($searchFields, $fieldValues, $strTemplate);
                $sendEmailData['email'] = $record->designer->v_email;
                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;
                $sendEmailData['strTemplate'] = $strTemplate;
                $sendEmailData['subject'] = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);

                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);

                $notificationData = [];
                $notificationData['i_order_id'] = $record->id;
                $notificationData['e_msg_sent_to'] = 'Admin';
                $notificationData['e_rel_type'] = 'Vector Order';
                $notificationData['i_user_id'] = $record->i_designer_id;
                $notificationData['v_message'] = 'Assigned to you';
                $this->saveNotifications($notificationData);

                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                $orderLog['e_rel_type'] = 'Vector Order';
                //$orderLog['v_message'] = 'Desiggner ' . $record->designer->v_firstname . ' assigned';
                $orderLog['v_message'] = $record->designer_remark;
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                $orderLog['status'] = 'In-Process';
                $this->saveOrderLog($orderLog);

                Session::flash('success-message', 'Designer assigned.');
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function addAdditionalCost(Request $request) {
        $data = $request->all();
        if (isset($data['order_id']) && isset($data['additional_cost'])) {
            $record = VectorOrders::where('id', $data['order_id'])/* ->where('e_request_type', 'Place Order') */->first();
            $costChanged = false;

            if ($record->d_additional_cost != $data['additional_cost']) {
                $costChanged = true;
            }
            $record->d_additional_cost = $data['additional_cost'];
            $record->v_additional_cost_comments = $data['additional_comments'];

            if ($costChanged) {
                if (!in_array($record->i_order_status_id, [6, 7, 8])) {
                    $record->i_order_status_id = 3;
                }
            }

            if ($record->save()) {
                // Send to Customer
                $objEmailTemplate = EmailTemplate::find(6)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'vector-art-order/' . $record->v_order_id, $strTemplate);

                $searchFields = ['[ORDER_ID]', '[ORDER_PRICE]', '[ADDITIONAL_COST]', '[GRAND_TOTAL]'];

                $fieldValues = [$record->v_order_id, '$' . number_format($record->d_total_price, 2, '.', ','), '$' . number_format($record->d_additional_cost, 2, '.', ','), '$' . number_format($record->d_total_price + $record->d_additional_cost, 2, '.', ',')];

                $strTemplate = str_replace($searchFields, $fieldValues, $strTemplate);
                $sendEmailData['email'] = $record->customer->v_email;
                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;
                $sendEmailData['strTemplate'] = $strTemplate;
                $sendEmailData['subject'] = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);

                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);

                // $notificationData = [];
                // $notificationData['i_order_id'] = $record->id;
                // $notificationData['e_msg_sent_to'] = 'Customer';
                // $notificationData['e_rel_type'] = 'Vector Order';
                // $notificationData['i_user_id'] = $record->i_customer_id;
                // $notificationData['v_message'] = 'The ' . SITE_NAME . ' has added additional cost for order ' . $record->v_order_id . '.';
                // $this->saveNotifications($notificationData);

                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                $orderLog['e_rel_type'] = 'Vector Order';
                $orderLog['v_message'] = 'Additional cost added : $' . $data['additional_cost'];
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                $orderLog['status'] = $record->order_status->v_status;
                $this->saveOrderLog($orderLog);


                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function uploadDesignerFiles(Request $request) {
        if ($request->has('order_id')) {
            $record = VectorOrders::where('id', $request->get('order_id'))/* ->where('e_request_type', 'Place Order') */->first();
            if ($record) {
                if ($request->has('designer_file') && $request->has('sample_image_file')) {
                    $designFile = new OrderDesignFiles;
                    $designFile->e_rel_type = 'Vector';
                    $designFile->i_rel_id = $record->id;

                    if ($request->has('designer_file')) {
                        $designer_file = $request->file('designer_file');
                        $designFile->v_designer_file_name = $designer_file->getClientOriginalName();
                        $designFile->v_designer_file = Storage::disk('local')->putFile('designer_files', $designer_file);
                    }

                    if ($request->has('sample_image_file')) {
                        $sample_image_file = $request->file('sample_image_file');
                        $designFile->v_designer_sample_file_name = $sample_image_file->getClientOriginalName();
                        $designFile->v_designer_sample_file = Storage::disk('local')->putFile('sample_image_files', $sample_image_file);
                    }

                    if ($request->has('i_order_status') && $record->i_order_status_id != $request->get('i_order_status')) {
                        $record->i_order_status_id = $request->get('i_order_status');
                    }

                    $designFile->created_at = Carbon::now();

                    if ($record->save() && $designFile->save()) {
                        if ($record->i_order_status_id == '8') {
                            // Send to Customer
                            $objEmailTemplate = EmailTemplate::find(7)->toArray();
                            $strTemplate = $objEmailTemplate['t_email_content'];
                            $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                            $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                            $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
                            $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
                            $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'vector-art-order/detail/' . $record->id, $strTemplate);

                            $sendEmailData['from'] = CONTACT_EMAIL_ID;
                            $sendEmailData['from_name'] = SITE_NAME;
                            $sendEmailData['subject'] = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);


                            // $adminUsers = \App\Models\Admin::where('e_user_type', 'Admin')->get();
                            // foreach ($adminUsers as $key => $value) {
                            //     $email_body = str_replace('[USERNAME]', $value->v_firstname, $strTemplate);
                            //     $sendEmailData['email'] = $value->v_email;
                            //     $sendEmailData['strTemplate'] = $email_body;
                            //     $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                            //     dispatch($sendEmail);
                            // }

                            $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
                            $sendEmailData['email'] = ORDER_UPDATE_EMAIL_ID;
                            $sendEmailData['strTemplate'] = $email_body;
                            $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                            dispatch($sendEmail);


                            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                            foreach ($admins as $key => $value) {
                                $notificationData = [];
                                $notificationData['i_order_id'] = $record->id;
                                $notificationData['e_msg_sent_to'] = 'Admin';
                                $notificationData['e_rel_type'] = 'Vector Order';
                                $notificationData['i_user_id'] = $value;
                                $notificationData['v_message'] = 'Design file uploaded';
                                $this->saveNotifications($notificationData);
                            }

                            $orderLog = [];
                            $orderLog['i_order_id'] = $record->id;
                            $orderLog['v_message'] = 'The designer has uploaded design files.';
                            //$orderLog['v_message'] = $data['remark'];
                            $orderLog['e_rel_type'] = 'Vector Order';
                            $orderLog['e_user_type'] = 'Designer';
                            $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                            $orderLog['status'] = 'Ready';
                            $orderLog['v_file'] = $designFile->v_designer_file;
                            $orderLog['v_file_name'] = $designFile->v_designer_file_name;
                            $this->saveOrderLog($orderLog);
                        }
                        return 'TRUE';
                    }
                }
            }
        }

        return 'FALSE';
    }

    public function anyDelete($id) {
        $record = VectorOrders::where('id', $id)->where('e_request_type', 'Place Order')->first();
        if (!empty($record)) {
            if ($record->delete()) {
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function downloadOrderFile($fileType, $order_id) {
        $record = OrderDesignFiles::where('id', $order_id)->first();
        if ($record) {
            if ($fileType == 'designer-file') {
                return Storage::download($record->v_designer_file, $record->v_designer_file_name);
            } else if ($fileType == 'sample-image') {
                return Storage::download($record->v_designer_sample_file, $record->v_designer_sample_file_name);
            }
        }
    }

    public function sendComment(Request $request) {
        $data = $request->all();
        if ((isset($data['message_text']) || isset($data['attachments']) && count($data['attachments']) > 0) && isset($data['order_id'])) {
            $orderComment = new OrderComments;
            $orderComment->i_order_id = $data['order_id'];
            $orderComment->v_comments = $data['message_text'];
            $orderComment->i_adminuser_id = auth()->guard('admin')->user()->id;
            $orderComment->e_page = $data['page_type'];

            $files_name = [];

            if (isset($data['attachments']) && count($data['attachments']) > 0) {
                $attachments = $data['attachments'];

                foreach ($attachments as $index => $file) {
                    $filename = 'attach-' . str_random(5) . $index . '_' . $file->getClientOriginalName();
                    if ($file->move(ATTACHMENTS_PATH, $filename)) {
                        $files_name[] = $filename;
                    }
                }
                $orderComment->v_attachments = '["' . implode('","', $files_name) . '"]';
            }

            if ($orderComment->save()) {
                $order = VectorOrders::find($orderComment->i_order_id);

                $objEmailTemplate = EmailTemplate::find(4)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_ID]', $order->v_order_id, $strTemplate);
                $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                $strTemplate = str_replace('[COMMENT]', nl2br($orderComment->v_comments), $strTemplate);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . ($data['page_type'] == 'Order' ? 'vector-art-order/' : 'vector-art-quotation/') . $order->v_order_id, $strTemplate);

                $sendEmailData['email'] = $order->customer->v_email;
                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;

                $sendEmailData['subject'] = $subject;

                $attachments = [];
                $attachment_mail_html = '';

                if (count($files_name) > 0) {
                    $attachment_mail_html = '<div class="attachments" style="margin-top: 5px;"><p style="line-height: 20px; margin-bottom: 5px;font-weight: bold;" >Attachments: </p>';

                    foreach ($files_name as $index => $file) {
                        $attachments[] = SITE_URL . ATTACHMENTS_PATH . $file;

                        $nameArr = explode(".", $file);
                        if (count($nameArr) > 1 && file_exists(ATTACHMENTS_PATH . $file)) {
                            $ext = strtolower(end($nameArr));
                            if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                $attachment_mail_html .= '<a href="' . SITE_URL . ATTACHMENTS_PATH . $file . '" class="fancybox-img-link" data-rel="fancybox-button" data-fancybox="image" style="margin-right: 5px;"><img class="" src="' . SITE_URL . ATTACHMENTS_PATH . $file . '" style="width: 60px;"></a>';
                            } else {
                                $attachment_mail_html .= '<a href="' . SITE_URL . ATTACHMENTS_PATH . $file . '" download >' . ltrim(strstr($file, '_', false), '_') . '</a>';
                            }
                        }
                    }
                }

                $strTemplate = str_replace('[ATTACHMENT_FILES]', $attachment_mail_html, $strTemplate);

                $sendEmailData['strTemplate'] = $strTemplate;

                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);

                $notificationData = [];
                $notificationData['i_order_id'] = $order->id;
                $notificationData['e_msg_sent_to'] = 'Customer';
                $notificationData['e_rel_type'] = 'Vector Order';
                $notificationData['i_user_id'] = $order->i_customer_id;
                $notificationData['v_message'] = 'The ' . SITE_NAME . ' has commented on the order ' . $order->v_order_id . ':  "' . $orderComment->v_comments . '"';
                $this->saveNotifications($notificationData);

                $returnData = [
                    'id' => $orderComment->id,
                    'v_comments' => $orderComment->v_comments,
                    'i_adminuser_id' => $orderComment->i_adminuser_id,
                    'created_at' => date('h:iA', strtotime($orderComment->created_at)) . ', Today',
                    'attachments' => $attachments
                ];

                return $returnData;
            }
        }

        return 'FALSE';
    }

    public function approvedDesign($status, $order_id) {
        $record = VectorOrders::where('id', $order_id)->where('e_request_type', 'Place Order')->first();
        if (isset($record->id)) {

            if ($status == 'Apploved' || $status == 'Apploved-Without-Payment') {
                $record->i_order_status_id = 6;
                $record->completed_order_date = Carbon::today();
                // $record->d_reopen_date = null;

                if ($status == 'Apploved-Without-Payment') {
                    $record->e_allow_without_payment = '1';
                }

                $orderDesignFiles = OrderDesignFiles::where('i_rel_id', $record->id)->where('e_rel_type', 'Vector')->orderBy('created_at', 'desc')->first();
                $orderDesignFiles->e_approved = '1';
                $orderDesignFiles->save();

                $record->save();
                Session::flash('success-message', 'Design approved.');

                $objEmailTemplate = EmailTemplate::find(9)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
                $subject = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'vector-art-order/' . $record->v_order_id, $strTemplate);

                $sendEmailData['email'] = $record->customer->v_email;
                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;
                $sendEmailData['strTemplate'] = $strTemplate;
                $sendEmailData['subject'] = $subject;

                $notificationData = [];
                $notificationData['i_order_id'] = $record->id;
                $notificationData['e_msg_sent_to'] = 'Customer';
                $notificationData['e_rel_type'] = 'Vector Order';
                $notificationData['i_user_id'] = $record->i_customer_id;
                $notificationData['v_message'] = 'The design is ready for order ' . $record->v_order_id;
                $this->saveNotifications($notificationData);

                // $orderLog = [];
                // $orderLog['i_order_id'] = $record->id;
                // $orderLog['v_message'] = 'The admin has approved design files.';
                // $orderLog['e_rel_type'] = 'Vector Order';
                // $this->saveOrderLog($orderLog);
                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                $orderLog['v_message'] = 'Order approved';
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                $orderLog['e_rel_type'] = 'Vector Order';
                $orderLog['status'] = 'Completed';
                $this->saveOrderLog($orderLog);

                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);
            } else if ($status == 'Decline') {
                $record->i_order_status_id = 5;
                $record->save();
                Session::flash('success-message', 'Design declined.');

                $objEmailTemplate = EmailTemplate::find(8)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $record->designer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
                $subject = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'vector-art-order/detail/' . $record->id, $strTemplate);

                $sendEmailData['email'] = $record->designer->v_email;
                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;
                $sendEmailData['strTemplate'] = $strTemplate;
                $sendEmailData['subject'] = $subject;

                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);

                $notificationData = [];
                $notificationData['i_order_id'] = $record->id;
                $notificationData['e_msg_sent_to'] = 'Admin';
                $notificationData['e_rel_type'] = 'Vector Order';
                $notificationData['i_user_id'] = $record->i_designer_id;
                $notificationData['v_message'] = 'Design file declined';
                $this->saveNotifications($notificationData);

                // $orderLog = [];
                // $orderLog['i_order_id'] = $record->id;
                // $orderLog['v_message'] = 'The admin has declined design files.';
                // $orderLog['e_rel_type'] = 'Vector Order';
                // $this->saveOrderLog($orderLog);
                if (empty($record->d_reopen_date)) {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['e_rel_type'] = 'Vector Order';
                    $orderLog['v_message'] = $data['decline_design_remark'];
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['status'] = 'In-Process';
                    $this->saveOrderLog($orderLog);
                } else {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['e_rel_type'] = 'Vector Order';
                    $orderLog['v_message'] = $data['decline_design_remark'];
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['status'] = 'Edit Requested';
                    $this->saveOrderLog($orderLog);
                }
            }


            return redirect(ADMIN_URL . 'vector-art-order/detail/' . $record->id);
        }
    }

    public function anyEdit($id, Request $request) {
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $record = VectorOrders::where('id', $id)->first();

            if (auth()->guard('admin')->user()->e_user_type == 'Admin' && !in_array($record->i_order_status_id, [6, 7])) {
                if ($record) {
                    $order_option = $this->getVectorOrderOption();
                    if ($request->isMethod('post')) {
                        $data = $request->all();

                        $validator = Validator::make($data, [
                                    "v_design_name" => 'required',
                                    "d_dimensions_width" => 'required_without:d_dimensions_height',
                                    "d_dimensions_height" => 'required_without:d_dimensions_width',
                                    "e_dimensions_type" => 'required',
                                    "e_include_background_color" => 'required',
                                    "v_application" => 'required',
                                    "v_turnaround" => 'required',
                        ]);

                        if ($validator->fails()) {
                            return redirect()->back()->withErrors($validator)->withInput($request->input());
                        } else {
                            $record->d_total_price = $this->getVectorOrderPrice($data);
                            if ($record->save()) {
                                $order_detail = $record->order_detail;
                                $order_detail->i_order_id = $record->id;
                                $order_detail->v_design_name = $data['v_design_name'];
                                $order_detail->v_po_number = $data['v_po_number'];
                                $order_detail->e_dimensions_type = $data['e_dimensions_type'];
                                $order_detail->d_dimensions_width = $data['d_dimensions_width'];
                                $order_detail->d_dimensions_height = $data['d_dimensions_height'];
                                $order_detail->e_include_background_color = isset($data['e_include_background_color']) && $data['e_include_background_color'] != '' ? $data['e_include_background_color'] : null;
                                $order_detail->v_no_of_design_colors = $data['v_no_of_design_colors'];
                                $order_detail->v_turnaround = $data['v_turnaround'];
                                $order_detail->v_printing_process = isset($data['v_printing_process']) && $data['v_printing_process'] != '' ? $data['v_printing_process'] : null;
                                $order_detail->v_application = $data['v_application'];
                                $order_detail->v_format = isset($data['v_format']) && $data['v_format'] != '' ? $data['v_format'] : null;
                                $order_detail->v_color = isset($data['v_color']) && $data['v_color'] != '' ? $data['v_color'] : null;
                                $order_detail->v_other_color = isset($data['v_color']) && $data['v_color'] != '' && $data['v_color'] == 'Other' ? $data['v_other_color'] : null;

                                if (isset($data['v_design'])) {
                                    $designs = array_filter($data['v_design']);
                                    if (count($designs) > 0) {
                                        $files_name = [];
                                        foreach ($designs as $index => $file) {
                                            $filename = 'design-' . str_random(5) . $index . '_' . $file->getClientOriginalName();
                                            if ($file->move(CUSTOMER_DESIGNS_PATH, $filename)) {
                                                $files_name[] = $filename;
                                            }
                                        }
                                        $order_detail->v_design = count($data['v_design']) > 0 ? '["' . implode('","', $files_name) . '"]' : null;
                                    }
                                }

                                if (isset($data['v_suporting_design1'])) {
                                    $file = $data['v_suporting_design1'];
                                    $filename = 'suporting_design-' . str_random(5) . '_' . $file->getClientOriginalName();
                                    $file->move(CUSTOMER_DESIGNS_PATH, $filename);
                                    $order_detail->v_suporting_design1 = '["' . $filename . '"]';
                                }

                                if (isset($data['v_suporting_design2'])) {
                                    $file = $data['v_suporting_design2'];
                                    $filename = 'suporting_design-' . str_random(5) . '_' . $file->getClientOriginalName();
                                    $file->move(CUSTOMER_DESIGNS_PATH, $filename);
                                    $order_detail->v_suporting_design2 = '["' . $filename . '"]';
                                }

                                if ($order_detail->save()) {
                                    Session::flash('success-message', 'Order details updated.');
                                    return redirect(ADMIN_PATH . 'vector-art-orders');
                                } else {
                                    
                                }
                            }
                        }
                    } else {
                        return view('admin.vector_orders.edit', ['title' => 'Edit Order - ' . $record->v_order_id, 'order_option' => $order_option, 'record' => $record]);
                    }
                }
            }
        }

        Session::flash('error-message', 'You are not authorized to access this page.');
        return redirect(ADMIN_PATH . 'vector-art-orders');
    }

    public function quoteGenerateAsOrder($order_id) {

        $record = VectorOrders::where('e_request_type', 'Get A Quote')->with(['order_status', 'order_detail'])->where('id', $order_id)->first();

        if (isset($record->id)) {
            $record->v_order_id = str_replace('VGC', 'VOD', $record->v_order_id);
            $record->e_request_type = 'Place Order';
            $record->v_additional_cost_comments = null;
            $record->i_order_status_id = 1;

            if ($record->save()) {
                OrderComments::where('i_order_id', $record->id)->where('e_page', 'VectorQuote')->update(['e_page' => 'VectorOrder']);

                $notificationData = [];
                $notificationData['i_order_id'] = $record->id;
                $notificationData['e_msg_sent_to'] = 'Customer';
                $notificationData['e_rel_type'] = 'Vector Order';
                $notificationData['i_user_id'] = $record->i_customer_id;
                $notificationData['v_message'] = 'The ' . SITE_NAME . '  has created an order from quotation: Order Id - ' . $record->v_order_id;
                $this->saveNotifications($notificationData);

                Session::flash('success-message', 'order generated.');
                return redirect(ADMIN_PATH . 'vector-art-order/detail/' . $record->id);
            }
        }

        Session::flash('order_general_error', 'Please try again later.');

        return redirect(ADMIN_PATH . 'vector-art-quotation');
    }

    public function reopenOrder(Request $request) {
        $data = $request->all();
        if (isset($data['reopen_remark']) && isset($data['order_id'])) {
            $record = VectorOrders::where('id', $data['order_id'])->where('e_request_type', 'Place Order')->whereIn('i_order_status_id', [6, 7])->first();
        }

        if (isset($record->id)) {
            if ((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support' ) && ($record->i_order_status_id == '6' || $record->i_order_status_id == '7')) {
                $record->i_order_status_id = 5;
                $record->completed_order_date = null;
                $record->reopen_remark = $data['reopen_remark'];
                $record->d_reopen_date = Carbon::now();
                $record->save();

//                Session::flash('success-message', 'Order successfully reopened.');

                if (isset($record->designer->v_firstname)) {
                    $objEmailTemplate = EmailTemplate::find(15)->toArray();
                    $strTemplate = $objEmailTemplate['t_email_content'];
                    $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                    $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                    $strTemplate = str_replace('[USERNAME]', $record->designer->v_firstname, $strTemplate);
                    $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
                    $subject = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
                    $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'vector-art-order/detail/' . $record->id, $strTemplate);

                    $sendEmailData['email'] = $record->designer->v_email;
                    $sendEmailData['from'] = CONTACT_EMAIL_ID;
                    $sendEmailData['from_name'] = SITE_NAME;
                    $sendEmailData['strTemplate'] = $strTemplate;
                    $sendEmailData['subject'] = $subject;

                    $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                    dispatch($sendEmail);

                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['e_rel_type'] = 'Vector Order';
                    $notificationData['i_user_id'] = $record->i_designer_id;
                    if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                        $type = 'admin';
                    } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
                        $type = 'Support (' . auth()->guard('admin')->user()->v_firstname . ' ' . auth()->guard('admin')->user()->v_firstname . ')';
                    }
                    $notificationData['v_message'] = 'Edit requested';
                    //$this->saveNotifications($notificationData);
                }
                $remark_text = '';
                if ($data['reopen_remark'] != '') {
                    $remark_text = ', with Remark "<b>' . $data['reopen_remark'] . '</b>"';
                }
                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                $orderLog['e_rel_type'] = 'Vector Order';
                $orderLog['v_message'] = $remark_text;
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                $orderLog['status'] = 'Edit Requested';
                $this->saveOrderLog($orderLog);
                return 'TRUE';
//                return redirect(ADMIN_URL . 'vector-art-order/detail/' . $record->id);
            } else {
                return 'UNATHORIZED';
//                Session::flash('error-message', 'You are not authorized to access this page.');
//                return redirect(ADMIN_PATH . 'vector-art-order');
            }
        }
        return 'FALSE';
//        Session::flash('order_general_error', 'Your request cannot be processed at this time. Please try again later.');
    }

    public function cancelreopenOrder($order_id) {
        $order = VectorOrders::where('id', $order_id)->where('e_request_type', 'Place Order')->whereNotNull('d_reopen_date')->where('d_reopen_date', '!=', '')->first();

        if ($order) {
            $needToPay = $order->d_total_price + $order->d_additional_cost - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
            $paidAmount = $order->getPaidAmount();
            $orderTotal = ($needToPay - $paidAmount);
            if ($orderTotal <= 0) {
                $order->i_order_status_id = 7;
            } else {
                $order->i_order_status_id = 6;
            }

            $order->d_reopen_date = null;
            $order->reopen_remark = null;
            $order->save();

            $notificationData = [];
            $notificationData['i_order_id'] = $order->id;
            $notificationData['e_rel_type'] = 'Vector Order';
            $notificationData['e_msg_sent_to'] = 'Customer';
            $notificationData['i_user_id'] = $order->i_customer_id;
            $notificationData['v_message'] = 'The admin has canceled edit request order - ' . $order->v_order_id;
            $this->saveNotifications($notificationData);

            $orderLog = [];
            $orderLog['i_order_id'] = $order->id;
            $orderLog['e_rel_type'] = 'Vector Order';
            $orderLog['v_message'] = 'Edit request canceled';
            $orderLog['e_user_type'] = 'Admin';
            $orderLog['user_id'] = auth()->guard('admin')->user()->id;
            $orderLog['status'] = 'Edit Request Canceled';
            $this->saveOrderLog($orderLog);

            Session::flash('success-message', 'Edit order request canceled.');

            return redirect(ADMIN_URL . 'vector-art-order/detail/' . $order->id);
        }

        Session::flash('error-message', 'You are not authorized to access this page.');
        return redirect(ADMIN_PATH . 'vector-art-order');
    }

    public function additionalCostApproved($order_id) {
        $order = VectorOrders::where('e_request_type', 'Place Order')->where('v_order_id', $order_id)->first();

        if (isset($order->i_order_status_id)) {
            $order->i_order_status_id = 3;
            $order->v_additional_cost_approved_by = 'Admin';
            $order->i_additional_cost_approved_by = auth()->guard('admin')->user()->id;

            if ($order->save()) {
                // Send to Customer
                $objEmailTemplate = EmailTemplate::find(16)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'vector-art-order/' . $order->v_order_id, $strTemplate);
                $strTemplate = str_replace('[ORDER_ID]', $order->v_order_id, $strTemplate);

                $sendEmailData['email'] = $order->customer->v_email;
                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;
                $sendEmailData['strTemplate'] = $strTemplate;
                $sendEmailData['subject'] = str_replace(['[ORDER_ID]', '[SITE_NAME]'], [$order->v_order_id, SITE_NAME], $objEmailTemplate['v_template_subject']);

                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);

                $notificationData = [];
                $notificationData['i_order_id'] = $order->id;
                $notificationData['e_msg_sent_to'] = 'Customer';
                $notificationData['e_rel_type'] = 'Vector Order';
                $notificationData['i_user_id'] = $order->i_customer_id;
                $notificationData['v_message'] = 'The' . SITE_NAME . ' has approved additional cost for order - ' . $order->v_order_id;
                $this->saveNotifications($notificationData);

                $orderLog = [];
                $orderLog['i_order_id'] = $order->id;
                $orderLog['e_rel_type'] = 'Vector Order';
                $orderLog['v_message'] = 'Additional cost approved';
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                //$orderLog['status'] = $order->order_status->v_status;
                $this->saveOrderLog($orderLog);

                Session::flash('success-message', 'Additional cost approved.');
                return redirect(ADMIN_PATH . 'vector-art-order/detail/' . $order->id);
            }
        }

        Session::flash('order_general_error', 'Please try again later.');
    }

    public function changeStatusInProcess($order_id) {
        $order = VectorOrders::where('e_request_type', 'Place Order')->where('v_order_id', $order_id)->first();

        if (isset($order->i_order_status_id)) {
            $order->i_order_status_id = 5;

            if ($order->save()) {
                $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                foreach ($admins as $key => $value) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['e_rel_type'] = 'Vector Order';
                    $notificationData['i_user_id'] = $value;
                    $notificationData['v_message'] = 'Changed order status to In-Process.';
                    $this->saveNotifications($notificationData);
                }

                $notificationData = [];
                $notificationData['i_order_id'] = $order->id;
                $notificationData['e_msg_sent_to'] = 'Customer';
                $notificationData['e_rel_type'] = 'Vector Order';
                $notificationData['i_user_id'] = $order->i_customer_id;
                $notificationData['v_message'] = 'The order ' . $order->v_order_id . '  is in Process.';
                $this->saveNotifications($notificationData);

                $orderLog = [];
                $orderLog['i_order_id'] = $order->id;
                $orderLog['v_message'] = 'The order status changed to In-Process.';
                $orderLog['e_rel_type'] = 'Vector Order';
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                $orderLog['status'] = 'In-Process';
                $this->saveOrderLog($orderLog);

                Session::flash('success-message', 'Order status changed to In-Process.');
                return redirect(ADMIN_PATH . 'vector-art-order/detail/' . $order->id);
            }
        }

        Session::flash('order_general_error', 'Please try again later.');
    }

    public function getVectorOrderPrice($data) {
        $price = 10;

        $priceSetting = \App\Models\PriceSettings::where('e_price_type', 'Vector Art Pricing')->where('i_application_id', $data['v_application'])->first();

        if (isset($priceSetting->id)) {
            $price = @json_decode($priceSetting->v_price, true);
            $customer_level = auth()->guard('web')->user()->customer_level_id;
            if (isset($price[$customer_level][$data['v_turnaround']])) {
                return $price[$customer_level][$data['v_turnaround']];
            }
        }

        return 0;
    }

    public function requiredUpfrontPayment($type, $order_id) {
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $order = VectorOrders::where('e_request_type', 'Place Order')->where('id', $order_id)->first();

            if (isset($order->i_order_status_id) && in_array($order->i_order_status_id, [1, 2, 3, 4, 5])) {
                if ($type == 'Add') {
                    $order->e_upfront_payment = '1';
                } else {
                    $order->e_upfront_payment = '0';
                }

                if ($order->save()) {

                    if ($type == 'Add') {
                        // $orderLog = [];
                        // $orderLog['i_order_id'] = $order->id;
                        // $orderLog['v_message'] = 'The marked as required Upfront Payment';
                        // $orderLog['e_rel_type'] = 'Vector Order';
                        // $this->saveOrderLog($orderLog);
                        $orderLog = [];
                        $orderLog['i_order_id'] = $order->id;
                        $orderLog['e_rel_type'] = 'Vector Order';
                        $orderLog['v_message'] = 'The marked as required Upfront Payment';
                        $orderLog['e_user_type'] = 'Admin';
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        //$orderLog['status'] = $order->order_status->v_status;
                        $this->saveOrderLog($orderLog);
                        Session::flash('success-message', 'The upfront payment set.');
                    } else {
                        // $orderLog = [];
                        // $orderLog['i_order_id'] = $order->id;
                        // $orderLog['v_message'] = 'The removed Upfront Payment';
                        // $orderLog['e_rel_type'] = 'Vector Order';
                        // $this->saveOrderLog($orderLog);
                        $orderLog = [];
                        $orderLog['i_order_id'] = $order->id;
                        $orderLog['e_rel_type'] = 'Vector Order';
                        $orderLog['v_message'] = 'The removed Upfront Payment';
                        $orderLog['e_user_type'] = 'Admin';
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        //$orderLog['status'] = $order->order_status->v_status;
                        $this->saveOrderLog($orderLog);
                        Session::flash('success-message', 'The upfront payment removed.');
                    }
                    return redirect(ADMIN_PATH . 'vector-art-order/detail/' . $order->id);
                }
            }
        }
        return redirect(ADMIN_PATH . 'vector-art-order/detail/' . $order_id);
        Session::flash('order_general_error', 'Please try again later.');
    }

}
