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
use App\Models\Orders,
    App\Models\OrderUpdates,
    App\Models\Admin,
    App\Models\OrderComments,
    App\Models\OrderNotifications,
    App\Models\Notifications,
    App\Models\OrderDesignFiles,
    App\Models\OrderReopenLog,
    App\Models\OrderDetail,
    App\Models\OrderNotificationSettings,
    App\Models\AdminUserTimeTracking;
use App\Models\OrderStatusHistory;
use App\Models\OrderStatus;
use App\Models\EmailTemplate;
use Carbon\Carbon;
use App\Jobs\SendEmailJob;
use App\Models\OrderTurnaround;
use Illuminate\Http\Request;
use Hashids\Hashids;
use Org_Heigl\Ghostscript\Ghostscript;
use imagick;
use Montesjmm\ResizeAndWatermark\ResizeAndWatermark;

class QuotationsController extends BaseController {

    public function __construct() {
        // $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user->e_user_type != 'Admin' && $auth_user->e_user_type != 'Designer' && $auth_user->e_user_type != 'Support') {
                return redirect(ADMIN_PATH . 'dashboard');
            }
            return $next($request);
        });
    }

    public function getIndex($status = 'new') {
        $auth_user = auth()->guard('admin')->user();
        $order_status = new OrderStatus;
        $c_status = new OrderStatus;

        if ($auth_user->e_user_type != 'Admin') {
            $order_status = $order_status->whereIn('id', [4, 5, 6]);
        }
        $turnaround = $this->getTurnaround();
        $order_status = $order_status->pluck('v_status', 'id');
        if ($status != '') {
            return View('admin.quotations.index', array('title' => 'Quotes - ' . ucfirst($status), 'auth_user' => $auth_user, 'order_status' => $order_status, 'status' => $status, 'turnaround' => $turnaround));
        }
    }

    public function anyListAjax(Request $request, $status = '') {
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $sortColumn = array('v_order_id', 'v_cust_id', 'request_type', 'd_total_price', 'v_turnaround', 'order_detail.v_application', 'order_as', 'created_at');
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
            $sortColumn = array('v_order_id', 'v_cust_id', 'request_type', 'd_total_price', 'v_turnaround', 'order_detail.v_application', 'created_at');
        }

        $query = new Orders;

        $query = $query->with(['order_status', 'designer' => function($q) {
                $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
            }]);
        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id');
        if ($status != '') {
            if ($status == 'new') {
                $status_id = 1;
                $query = $query->whereNull('i_designer_id');
                $query = $query->where('i_order_status_id', $status_id);
                $query = $query->where('e_request_type', 'Get A Quote');
                $query = $query->where('orders.is_delete', '0');
            } elseif ($status == 'in-progress') {
                $query = $query->whereNotNull('i_designer_id');
                $resultIds = OrderDetail::whereNull('quotation_images')->orderBy('id', 'desc')->pluck('i_order_id')->all();
                $query = $query->whereIn('orders.id', $resultIds);
                $query = $query->whereIn('i_order_status_id', ['5', '1']);
                $query = $query->where('e_request_type', 'Get A Quote');
                $query = $query->where('orders.is_delete', '0');
            } elseif ($status == 'quote-sent') {
                $resultIds = OrderDetail::whereNotNull('quotation_images')->orderBy('id', 'desc')->pluck('i_order_id')->all();
                $status_id = 5;
                $query = $query->where('i_order_status_id', $status_id);
                $query = $query->whereIn('orders.id', $resultIds);
                $query = $query->where('e_request_type', 'Get A Quote');
                $query = $query->where('orders.is_delete', '0');
            } elseif ($status == 'accepted') {
                $query = $query->where('is_quotation_as_order', '1');
                $query = $query->where('e_request_type', 'Place Order');
                $query = $query->where('orders.is_delete', '0');
            } elseif ($status == 'canceled') {
                $query = $query->where('orders.is_delete', '1');
                $query = $query->where('e_request_type', 'Get A Quote');
            } elseif ($status == 'archived') {
                $query = $query->where('orders.is_archived', '1');
                $query = $query->where('e_request_type', 'Get A Quote');
                $query = $query->where('orders.is_delete', '0');
            }
            $query = $query->where('orders.is_archived', '0');
        }

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('customers.v_cust_id', $data['search']['value'])->orWhere(DB::raw('customers.v_company_name'), 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.request_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('d_total_price', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('order_as', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['v_cust_id']) && $data['v_cust_id'] != '') {
            $query->where(function($q) use ($data) {
                $q->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['v_cust_id'] . '%')->orWhere('customers.v_cust_id', $data['v_cust_id']);
            });
        }
        if (isset($data['cust_name']) && $data['cust_name'] != '') {
            $query->where(function($q) use ($data) {
                $q->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['cust_name'] . '%')->orWhere('customers.v_cust_id', $data['cust_name']);
            });
        }
        if (isset($data['v_company_name']) && $data['v_company_name'] != '') {
            $query->where(function($q) use ($data) {
                $q->where(DB::raw('customers.v_company_name'), 'LIKE', '%' . $data['v_company_name'] . '%');
            });
        }
        if (isset($data['order_id']) && $data['order_id'] != '') {
            $query = $query->where('orders.v_order_id', $data['order_id']);
        }
        if (isset($data['request_type']) && $data['request_type'] != '') {
            $query = $query->where('orders.request_type', $data['request_type']);
        }

        if (isset($data['price_min']) && $data['price_min'] != '') {
            $query = $query->where('d_total_price', '>=', $data['price_min']);
        }

        if (isset($data['price_max']) && $data['price_max'] != '') {
            $query = $query->where('d_total_price', '<=', $data['price_max']);
        }
        if (isset($data['order_type']) && $data['order_type'] != '') {
            $query = $query->where('v_turnaround', $data['order_type']);
        }
        if (isset($data['start_date_filter']) && isset($data['end_date_filter'])) {
            $query = $query->whereBetween('orders.created_at', [date('Y-m-d', strtotime(trim($data['start_date_filter']))) . " 00:00:00", date('Y-m-d', strtotime(trim($data['end_date_filter']))) . " 23:59:59"]);
        }
        if (isset($data['order_as']) && $data['order_as'] != '') {
            $query = $query->where('order_as', $data['order_as']);
        }

        if (isset($data['v_application']) && $data['v_application'] != '') {
            if (stripos('vector art', strtolower($data['v_application'])) !== false) {
                $key = 11;
                $query = $query->where('v_application', $key);
            } else {
                $order_option = $this->getApplication();
                foreach ($order_option as $key => $val) {
                    if ($key == 6 || $key == 8 || $key == 9 || $key == 10) {
                        if (stripos($val, $data['v_application']) !== false) {
                            $query = $query->where('v_application', $key);
                        }
                    }
                }
            }
        }

        if (isset($data['order_date']) && $data['order_date'] != '') {
            $query = $query->where(DB::raw('DATE_FORMAT(orders.created_at,"%d-%m-%Y")'), $data['order_date']);
        }

        $query = $query->select('order_detail.*', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id', 'customers.v_company_name', 'orders.request_type', 'orders.d_total_price', 'orders.d_additional_cost', 'orders.d_discount_amount', 'orders.order_as', 'orders.is_delete', 'order_applications.name as order_application_name');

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
        //$query = $query->toSql();
        //pr($query, 1);
        $records = $query->paginate($rec_per_page);
        $records = $records->toArray();
        $recordsData = array();

        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            if ($status == 'new') {
                Orders::join('order_dashboard_notifications', 'orders.id', '=', 'order_dashboard_notifications.i_order_id')->where('e_request_type', 'Get A Quote')->whereHas('order_detail')->where('i_order_status_id', 1)->where('is_delete', '0')->where('order_dashboard_notifications.i_user_id', auth()->guard('admin')->user()->id)->where('order_dashboard_notifications.e_read', '0')->update(['order_dashboard_notifications.e_read' => '1']);
            }
            $recordsData = $this->getListForAdmin($records, $status);
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
            $recordsData = $this->getListForSupportUser($records);
        }

        $return_data['data'] = $recordsData;
        $return_data['recordsTotal'] = $records['total'];
        $return_data['recordsFiltered'] = $records['total'];

        return $return_data;
    }

    public function getListForAdmin($records, $status = '') {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            $recordsData[$key][$index++] = '<a href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a>';
            $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue fw-700">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span><br/><span class="font-blue fw-500" >' . $val['v_company_name'] . '</span>';
            // $recordsData[$key][$index++] = $val['v_company_name'];
            $recordsData[$key][$index++] = $val['request_type'];

            if ($val['v_turnaround'] == '1') {
                $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
            } else if ($val['v_turnaround'] == '2') {
                $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
            } else {
                $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
            }

            $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
            $recordsData[$key][$index++] = $turnaround;

            if ($val['request_type'] == 'Embroidery') {
                $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
            } else if ($val['request_type'] == 'Vectors') {
                $application = '<span class="badge outline-badge-dark">Vector Art</span>';
            }
            $recordsData[$key][$index++] = $application;
            $class = ($val['order_as'] == 'Admin') ? "font-green" : "";
            $recordsData[$key][$index++] = '<span class="' . $class . '">' . strtoupper($val['order_as']) . '</span>';
            $recordsData[$key][$index++] = date(' j F, Y g:i A', strtotime($this->getTime($val['created_at'], '-330')));
            if ($status == 'accepted') {
                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';

                /* $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/edit/' . $hashids->encode($val['order_id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

                  $action .= '<a href="javascript:;" id="delete_record" rel="' . $hashids->encode($val['order_id']) . '" delete-url="' . ADMIN_URL . 'order/delete/' . $hashids->encode($val['order_id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>'; */
            } else {

                if ($val['is_delete'] == '0') {
                    $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                    /* $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'quotation/edit/' . $hashids->encode($val['order_id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

                      $action .= '<a href="javascript:;" id="delete_record" rel="' . $hashids->encode($val['order_id']) . '" delete-url="' . ADMIN_URL . 'quotations/delete/' . $hashids->encode($val['order_id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>'; */
                } else {
                    $action = '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Actions
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                    $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';

                    $action .= '<a href="javascript:;" id="restore_record" rel="' . $hashids->encode($val['order_id']) . '" restore-url="' . ADMIN_URL . 'quotations/restore/' . $hashids->encode($val['order_id']) . '" class="dropdown-item" title="Restore"><i class="fa fa-repeat"></i> Restore </a>';
                    $action .= '</div></div></div>';
                    /* $action .= '<a href="javascript:;" id="restore_record" rel="' . $hashids->encode($val['order_id']) . '" restore-url="' . ADMIN_URL . 'quotations/restore/' . $hashids->encode($val['order_id']) . '" class="edit btn btn-sm btn-outline-primary mb-1" title="Restore">Restore </a>'; */
                }
            }

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function getListForSupportUser($records) {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            /* $chk_box = '<input type="checkbox" name="id[]" value="'.$val['id'].'" class="delete_'.$val['order_id'].'">';
              $recordsData[$key][$index++] = $chk_box; */
            $recordsData[$key][$index++] = '<a href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a>';
            $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue fw-700">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span><br/><span class="font-blue fw-500">' . $val['v_company_name'] . '</span>';
            // $recordsData[$key][$index++] = $val['v_company_name'];
            $recordsData[$key][$index++] = $val['request_type'];

            if ($val['v_turnaround'] == '1') {
                $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
            } else if ($val['v_turnaround'] == '2') {
                $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
            } else {
                $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
            }

            $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
            $recordsData[$key][$index++] = $turnaround;
            if ($val['request_type'] == 'Embroidery') {
                $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
            } else if ($val['request_type'] == 'Vectors') {
                $application = '<span class="badge outline-badge-dark">Vector Art</span>';
            }
            $recordsData[$key][$index++] = $application;
            $class = ($val['order_as'] == 'Admin') ? "font-green" : "";
            $recordsData[$key][$index++] = '<span class="' . $class . '">' . strtoupper($val['order_as']) . '</span>';
            $recordsData[$key][$index++] = date(' j F, Y g:i A', strtotime($this->getTime($val['created_at'], '-330')));

            $action = '<a class="btn btn-sm blue-hoki margin-bottom-5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function orderDetail($id, $chat = '') {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = Orders::where('id', $id)->where('e_request_type', 'Get A Quote')->with(['customer', 'order_status', 'order_detail', 'designer' => function($q) {
                        $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
                    }, 'order_comments' => function($q) {
                        $q = $q->select('id', 'i_order_id', 'i_customer_id', 'i_adminuser_id', 'v_comments', 'created_at', 'e_page', 'v_attachments', 'e_read', 'e_read_time', 'comment_for')->orderBy('created_at', 'asc');
                    }])->whereHas('order_detail')->first();

        // if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
        //     $record = Orders::where('id', $id)->where('i_designer_id', auth()->guard('admin')->user()->id)->first();
        //     if (empty($record)) {
        //         Session::flash('error-message', 'You are not authorized to access this Order Id.');
        //         return redirect(ADMIN_PATH . 'dashboard');
        //     }
        // }

        if (!isset($record) && empty($record)) {
            return redirect(ADMIN_URL . 'quotations');
        }
        $orderChatCount = OrderComments::where('i_order_id', $record->id)->whereNotNull('i_customer_id')->where(['e_read' => '0'])->count();
        $query = new Orders;

        $query = $query->with(['my_order_detail' => function($q) {
                $q->with(['order_application']);
            }]);
                $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')/* ->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id') */;

                $query = $query->where('i_customer_id', $record->customer->id);
                //$query = $query->where('e_request_type', 'Place Order');

                $query = $query->select('orders.id', 'order_detail.*', 'orders.request_type', 'orders.is_sewout', 'orders.id as order_id', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_order_status_id', 'd_reopen_date', 'orders.is_cart_order', 'is_paid_order_reopend', 'i_designer_id', 'orders.is_delete as order_is_delete', 'e_request_type', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ') as total_cost'), 'orders.is_on_hold');

                $query = $query->orderBy('orders.created_at', 'desc');
                $records = $query->paginate(5);
                $orderHistory = $records->toArray();
                $orderHistoryOptions = $this->getOrderOption();

                Notifications::where('i_order_id', $record->id)->where('i_user_id', auth()->guard('admin')->user()->id)->where('e_read', '0')->update(['e_read' => '1']);
                // OrderComments::where('i_order_id', $record->id)->whereNotNull('i_adminuser_id')->where('e_read', '0')->update(['e_read' => '1', 'e_read_time' => Carbon::now()]);
                $designers = Admin::where('e_status', 'Active')->where('e_user_type', 'Designer')->select(DB::raw('CONCAT(v_firstname, " ", v_lastname) as v_name'), 'id')->pluck('v_name', 'id');
                $status = '';
                if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
                    if (isset($record->admin_user_time_tracking->admin_user_role)) {
                        $timeTracking = $record->admin_user_time_tracking->where(['admin_user_role' => auth()->guard('admin')->user()->e_user_type, 'is_rework' => 0, 'order_id' => $id])->first();
                    }
                    if (!empty($timeTracking) && $timeTracking->download_time != null && $record['is_edited'] == 0 && $timeTracking->upload_time == null) {
                        $status = 'In-Process';
                    } elseif (!empty($timeTracking) && $timeTracking->upload_time != null && $timeTracking->download_time != null) {
                        if ($record['i_order_status_id'] == 7) {
                            $status = 'Paid';
                        } else {
                            $status = 'Completed';
                        }
                    } elseif ($record['i_order_status_id'] == 5 && empty($timeTracking)) {
                        $status = 'New Order';
                    } else if (empty($timeTracking) && $timeTracking['is_reopen'] == 0 && ($record['i_order_status_id'] == 5)) {
                        $status = 'New Order';
                    } else if (!empty($timeTracking) && $timeTracking['is_reopen'] == 1 && ($record['i_order_status_id'] == 5 || $record['i_order_status_id'] == 7)) {
                        $status = 'New Order';
                    } elseif (!empty($timeTracking) && $timeTracking['upload_time'] != null && $timeTracking['is_reopen'] == 1 && $timeTracking['download_time'] == null) {
                        $status = 'Edit In-Process';
                    }
                }

                if ($record['request_type'] == 'Embroidery') {
                    $orderOptions = $this->getOrderOption();
                    $orderView = 'admin.quotations.detail';
                    if (in_array(auth()->guard('admin')->user()->e_user_type, ['Designer'])) {
                        $orderView = 'admin.quotations.detail_user';
                    }
                } else if ($record['request_type'] == 'Vectors') {
                    $orderOptions = $this->getVectorOrderOption();
                    $orderView = 'admin.vector_quotations.detail';
                }

                $designerComment = OrderComments::where('i_order_id', $record->id)->whereNotNull('v_edit_comments')->count();
                $designerUnreadCount = OrderComments::where('i_order_id', $record->id)->whereNotNull('v_edit_comments')->where('designer_e_read', '0')->count();
                $designerOrderComment = OrderStatusHistory::where('i_order_id', $record->id)->where('user_role', 'Designer')->orderBy('id', 'desc')->first();
                $totalDuration1 = AdminUserTimeTracking::where(['order_id' => $id])->join('administrator', 'admin_user_time_tracking.admin_user_id', '=', 'administrator.id')->where('admin_user_role', auth()->guard('admin')->user()->e_user_type)->where('admin_user_id', auth()->guard('admin')->user()->id)->whereNotNull('admin_user_time_tracking.upload_time')->select('v_firstname', 'v_lastname', 'e_user_type', 'admin_user_id', 'v_file', 'v_file_name', 'upload_time', 'download_time', 'comment', 'v_sample_file', 'v_sample_file_name', 'is_download', DB::raw("SEC_TO_TIME(( TIME_TO_SEC( TIMEDIFF(upload_time,download_time)))) as timesum"))->orderBy('admin_user_time_tracking.created_at', 'desc')->get();
                $orderReopenLog = OrderReopenLog::where('order_id', $record->id)->count();
                $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
                $promocode = new \App\Models\Promocodes;
                // $promocode = \App\Models\Promocodes::whereRaw('json_contains(i_application_id, \'["' . $record->order_detail->v_application . '"]\')')->where('e_status', '1');
                // $promocode = $promocode->Where(function ($q) use($recordsTotal) {
                //     $q->whereNull('no_of_orders')->orWhere('no_of_orders', '>', $recordsTotal);
                // });
                $promocode = $promocode->leftJoin('orders', 'promocodes.id', 'orders.i_promocode_id');
                $promocode = $promocode->where(function ($q) use($record, $start_date) {
                    $q->where('is_for_all', '1')->whereRaw('json_contains(i_application_id, \'["' . $record->order_detail->v_application . '"]\')')->whereRaw('json_contains(i_turnaround_id, \'["' . $record->order_detail->v_turnaround . '"]\')')->whereRaw('json_contains(order_type, \'["' . $record->request_type . '"]\')')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
                });
                $promocode = $promocode->orWhere(function ($q) use($record, $start_date) {
                    $q->where('is_for_all', '2')->whereRaw('not json_contains(customer_id, \'["' . $record->i_customer_id . '"]\')')->whereRaw('json_contains(i_application_id, \'["' . $record->order_detail->v_application . '"]\')')->whereRaw('json_contains(i_turnaround_id, \'["' . $record->order_detail->v_turnaround . '"]\')')->whereRaw('json_contains(order_type, \'["' . $record->request_type . '"]\')')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
                });
                $promocode = $promocode->orWhere(function ($q) use($record, $start_date) {
                    $q->where('is_for_all', '0')->whereRaw('json_contains(customer_id, \'["' . $record->i_customer_id . '"]\')')->whereRaw('json_contains(i_application_id, \'["' . $record->order_detail->v_application . '"]\')')->whereRaw('json_contains(i_turnaround_id, \'["' . $record->order_detail->v_turnaround . '"]\')')->whereRaw('json_contains(order_type, \'["' . $record->request_type . '"]\')')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
                });
                $promocode = $promocode->select('promocodes.*', DB::raw("COUNT(case when promocodes.id = orders.i_promocode_id AND i_customer_id = '" . $record->i_customer_id . "' then 1 end) AS promocode_count"))->groupBy('id');
                // $promocode = $promocode->selectRaw("COUNT(case when promocodes.id = orders.i_promocode_id then 1 end) AS promocode_count")->groupBy('id');
                // $promocode = $promocode->where(function ($q) {
                //     $q->whereNull('no_of_orders')->orWhere('no_of_orders', '>', 'promocode_count');
                // });
                $promocode = $promocode->get();
                return View($orderView, ['title' => 'Quotation Detail', 'record' => $record, 'orderOptions' => $orderOptions, 'designers' => $designers, 'vid' => $hashids->encode($record->v_order_id), 'id' => $hashids->encode($record->id), 'cid' => $hashids->encode($record->customer->id), 'chat' => $chat, 'orderHistory' => $orderHistory, 'orderHistoryOptions' => $orderHistoryOptions, 'orderChatCount' => $orderChatCount, 'designerStatus' => $status, 'designerComment' => $designerComment, 'chat' => $chat, 'designerUnreadCount' => $designerUnreadCount, 'designerOrderComment' => $designerOrderComment, 'orderReopenLog' => $orderReopenLog, 'totalDuration1' => $totalDuration1, 'promocode' => $promocode]);
            }

            public function assignDesigner(Request $request) {
                $data = $request->all();
                if (isset($data['order_id']) && isset($data['order_designer_id'])) {
                    $record = Orders::find($data['order_id']);
                    $record->i_designer_id = $data['order_designer_id'];
                    $record->i_order_status_id = 4;
                    if ($record->save()) {
                        return 'TRUE';
                    }
                }
                return 'FALSE';
            }

            public function addAdditionalCost(Request $request) {
                $data = $request->all();
                if (isset($data['order_id']) && isset($data['additional_cost'])) {
                    $record = Orders::find($data['order_id']);
                    $costChanged = false;

                    if ($record->d_additional_cost != $data['additional_cost']) {
                        $costChanged = true;
                    }
                    $record->d_additional_cost = $data['additional_cost'];
                    $record->v_additional_cost_comments = $data['additional_comments'];

                    if ($costChanged) {
                        $record->i_order_status_id = 2;
                    }

                    if ($record->save()) {
                        return 'TRUE';
                    }
                }
                return 'FALSE';
            }

            public function uploadDesignerFiles(Request $request) {
                if ($request->has('order_id')) {
                    $record = Orders::find($request->get('order_id'));
                    if ($record) {
                        if ($request->has('designer_file')) {
                            $designer_file = $request->file('designer_file');
                            $record->v_designer_file = Storage::disk('local')->putFile('designer_files', $designer_file);
                        }

                        if ($request->has('sample_image_file')) {
                            $sample_image_file = $request->file('sample_image_file');
                            $record->v_designer_sample_file = Storage::disk('local')->putFile('sample_image_files', $sample_image_file);
                        }
                        if ($request->has('i_order_status') && $record->i_order_status_id != $request->get('i_order_status')) {
                            $record->i_order_status_id = $request->get('i_order_status');
                        }

                        if ($record->save()) {
                            return 'TRUE';
                        }
                    }
                }

                return 'FALSE';
            }

            public function uploadQuotationFiles(Request $request) {
                if ($request->has('order_id')) {
                    $hashids = new Hashids();
                    $order_id = $request->get('order_id');
                    $order_id = $hashids->decode($order_id)[0];
                    $record = Orders::where('id', $order_id)/* ->where('e_request_type', 'Place Order') */->first();
                    if ($record) {
                        $data = $request->all();
                        $record->admin_e_read = '0';
                        if ($request->has('designer_file')) {

                            //$designFile = new OrderDesignFiles;
                            $designFile = OrderDesignFiles::where('i_rel_id', $order_id)->orderBy('id', 'DESC')->first();
                            if (empty($designFile)) {
                                $designFile = new OrderDesignFiles();
                            }
                            //pr($designFile, 1);
                            $designFile->e_rel_type = ($record->request_type == "Embroidery") ? 'Embroidery' : 'Vector';
                            $designFile->i_rel_id = $record->id;

                            $FileNames = [];
                            $DesignerFiles = [];
                            $TempFileNames = [];
                            $TempDesignerFiles = [];
                            $designfile = [];
                            $designfilename = [];
                            $s3 = $this->getS3Client();
                            $bucket = $this->getS3Bucket();
                            $designer_files = $request->file('designer_file');
                            foreach ($designer_files as $index => $designer_file) {
                                $cnt = ($index >= 1) ? $index : '';
                                $FileNames[] = $designer_file->getClientOriginalName();
                                $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $designer_file->getClientOriginalExtension();
                                $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . QUOTATION_FILES_PATH;
                                $DesignerFiles[] = $record->v_order_id . '/' . QUOTATION_FILES_PATH . '/' . $fileName;
                                $request_status = $s3->putObject([
                                    'Bucket' => $bucket,
                                    'Key' => $filePath . "/" . $fileName,
                                    'SourceFile' => $designer_file,
                                    'ContentType' => $designer_file->getMimeType(),
                                    'ACL' => ACL_VISIBILITY,
                                    'CacheControl' => CACHE_CONTROL,
                                ]);
                                //$fileUrl = Storage::disk('s3')->put($filePath, $designer_file, S3_VISIBILITY);
                                //$DesignerFiles[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
//                            $DesignerFiles[] = Storage::disk('local')->putFile('designer_files', $designer_file);
                            }
                            $designFile->v_designer_quotation_file = json_encode($DesignerFiles);
                            $designFile->v_designer_quotation_filename = json_encode($FileNames);
                            $designFile->created_at = Carbon::now();

                            $is_sampling = 0;
                            if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
                                $DesignerSamplingTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type, 'is_rework' => 1])->orderBy('created_at', 'desc')->first();
                                if ($DesignerSamplingTT)
                                    $is_sampling = $DesignerSamplingTT->is_sampling;
                                $DesignerTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_id' => auth()->guard('admin')->user()->id, 'is_reopen' => 0, 'is_rework' => 0])->orderBy('created_at', 'desc')->first();
                                if ($DesignerTT) {
//                            $DesignerTT = new AdminUserTimeTracking;
                                    $DesignerTT->order_id = $order_id;
                                    $DesignerTT->admin_user_id = auth()->guard('admin')->user()->id;
                                    $DesignerTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                                    $DesignerTT->upload_time = Carbon::now();
                                    $DesignerTT->v_file = $designFile->v_designer_quotation_file;
                                    $DesignerTT->v_file_name = $designFile->v_designer_quotation_filename;
                                    $DesignerTT->request_type = 'Get A Quote';
                                    $DesignerTT->comment = $data['designer_remark'];
                                    $DesignerTT->save();
                                } else {
                                    $DesignerTT = new AdminUserTimeTracking;
                                    $DesignerTT->order_id = $order_id;
                                    $DesignerTT->admin_user_id = auth()->guard('admin')->user()->id;
                                    $DesignerTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                                    $DesignerTT->download_time = Carbon::now();
                                    $DesignerTT->upload_time = Carbon::now();
                                    $DesignerTT->v_file = $designFile->v_designer_quotation_file;
                                    $DesignerTT->v_file_name = $designFile->v_designer_quotation_filename;
                                    $DesignerTT->request_type = 'Get A Quote';
                                    $DesignerTT->comment = $data['designer_remark'];
                                    $DesignerTT->is_download = '0';
                                    $DesignerTT->save();
                                }
                            }
                            $statusHist = new OrderStatusHistory;
                            $statusHist->i_order_id = $record->id;
                            $statusHist->i_administrator_id = auth()->guard('admin')->user()->id;
                            $statusHist->user_role = auth()->guard('admin')->user()->e_user_type;
                            $statusHist->comments = $data['designer_remark'];
                            $statusHist->created_at = Carbon::now();

                            $record->i_order_status_id = 1;
                            // $record->qc_id = $order_id = $hashids->decode($data['qc_id'])[0];
                            // $order_update = OrderUpdates::where('id', 4)->first();
                            // if (isset($order_update) && $order_update->is_active == 1) {
                            //     $record->update_order = $order_update->text;
                            // }

                            if ($record->save() && $designFile->save() && $statusHist->save()) {
                                $orderLog = [];
                                $orderLog['i_order_id'] = $record->id;
                                //$orderLog['v_message'] = 'The designer has uploaded design files.';
                                $orderLog['v_message'] = isset($data['designer_remark']) && $data['designer_remark'] != '' ? $data['designer_remark'] : 'The designer has uploaded quotation files.';
                                $orderLog['e_user_type'] = 'Designer';
                                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                                $orderLog['show_user_id'] = ['Designer' => $record->i_designer_id];
                                $orderLog['show_user_type'] = ['Admin' => 'Quote ready', 'Designer' => 'Completed'];
                                //$orderLog['status'] = 'In-Process';
                                $orderLog['v_file'] = $designFile->v_designer_quotation_file;
                                $orderLog['v_file_name'] = $designFile->v_designer_quotation_filename;
                                $this->saveOrderLog($orderLog);
                                return 'TRUE';
                            }
                        }
                    }
                }

                return 'FALSE';
            }

            public function anyDelete($id, Request $request) {
                $hashids = new Hashids();
                $id = $hashids->decode($id)[0];
                $record = Orders::find($id);
                if (!empty($record)) {
                    $data = $request->all();
                    if ($data)
                        $record->cancel_remark = $data['cancel_remark'];
                    $record->is_delete = '1';
                    $order_update = OrderUpdates::where('id', 21)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                    $record->is_updated = '1';
                    $record->is_updated_date = Carbon::now();
                    if ($record->save()) {
                        $order_notification = OrderNotifications::find(11);
                        if (!empty($order_notification) && $order_notification->is_active == 1) {
                            $notificationData = [];
                            $notificationData['i_order_id'] = $record->id;
                            $notificationData['e_msg_sent_to'] = 'Customer';
                            $notificationData['i_user_id'] = $record->i_customer_id;
                            $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                            $this->saveNotifications($notificationData);
                        }
                        $orderLog = [];
                        $orderLog['i_order_id'] = $record->id;
                        $orderLog['v_message'] = $data['cancel_remark'];
                        $orderLog['e_user_type'] = 'Admin';
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        $orderLog['show_user_type'] = ['Admin' => 'Quote canceled', 'Customer' => 'Quote canceled'];
                        // $orderLog['status'] = 'Quote canceled';
                        $this->saveOrderLog($orderLog);
                        if ($data && !isset($data['remark_from'])) {
                            Session::flash('success-message', 'Quotation deleted.');
                            return redirect(ADMIN_URL . 'quotations/detail/' . $hashids->encode($id));
                        }
                        return 'TRUE';
                    } else {
                        return 'FALSE';
                    }
                } else {
                    return 'FALSE';
                }
            }

            public function downloadOrderFile($fileType, $order_id) {
                $hashids = new Hashids();
                $order_id = $hashids->decode($order_id)[0];
                $record = Orders::find($order_id);
                if ($record) {
                    if ($fileType == 'designer-file') {
                        return Storage::download($record->v_designer_file);
                    } else if ($fileType == 'sample-image') {
                        return Storage::download($record->v_designer_sample_file);
                    }
                }
            }

            public function sendComment(Request $request) {
                $data = $request->all();
                $hashids = new Hashids();
                $data['order_id'] = $hashids->decode($data['order_id'])[0];
                if (isset($data['message_text']) && isset($data['order_id'])) {
                    $orderComment = new OrderComments;
                    $orderComment->i_order_id = $data['order_id'];
                    $orderComment->v_comments = $data['message_text'];
                    $orderComment->i_adminuser_id = auth()->guard('admin')->user()->id;
                    $orderComment->e_page = $data['page_type'];
                    if ($orderComment->save()) {
                        $returnData = [
                            'v_comments' => $orderComment->v_comments,
                            'i_adminuser_id' => $orderComment->i_adminuser_id,
                            'created_at' => date('h:iA', strtotime($orderComment->created_at)) . ', Today'
                        ];

                        return $returnData;
                    }
                }

                return 'FALSE';
            }

            public function anyEdit($id, Request $request) {
                $hashids = new Hashids();
                $id = $hashids->decode($id)[0];
                $record = Orders::where('id', $id)->first();
                if ($record) {
                    if ($record['request_type'] == 'Embroidery') {
                        $order_option = $this->getOrderOption();
                        $Data = $this->getEnableApplicationId('Embroidery');
                        $order_view = 'admin.quotations.edit';
                    } else if ($record['request_type'] == 'Vectors') {
                        $order_option = $this->getVectorOrderOption();
                        $Data = $this->getEnableApplicationId('Vectors');
                        $order_view = 'admin.vector_quotations.edit';
                    }
                    $enableApplicationId = $Data['enableApplicationId'];
                    $priceSettings = $Data['priceSettings'];
                    if ($request->isMethod('post')) {

                        $data = $request->all();
                        if ($record['request_type'] == 'Embroidery') {
                            $validation_array = [
                                "v_design_name" => 'required',
                                "d_dimensions_width" => 'required_without:d_dimensions_height',
                                "d_dimensions_height" => 'required_without:d_dimensions_width',
                                "e_dimensions_type" => 'required',
                                "e_design_type" => 'required',
                                "e_include_background_color" => 'required',
                                "v_turnaround" => 'required',
                                "v_stitch" => 'required',
                                "v_applique" => 'required',
                            ];
                        } else if ($record['request_type'] == 'Vectors') {
                            $validation_array = [
                                "v_design_name" => 'required',
                                "d_dimensions_width" => 'required_without:d_dimensions_height',
                                "d_dimensions_height" => 'required_without:d_dimensions_width',
                                "e_dimensions_type" => 'required',
                                "e_include_background_color" => 'required',
                                "v_application" => 'required',
                                "v_turnaround" => 'required',
                            ];
                        }
                        $validator = Validator::make($data, $validation_array);

                        if ($validator->fails()) {
                            return redirect()->back()->withErrors($validator)->withInput($request->input());
                        } else {
                            $record->d_total_price = $this->getOrderPrice($data, $record->customer->customer_level_id);
                            if ($record->save()) {
                                $designs = [];
                                $resize_designs = [];
                                $convert_designs = [];
                                if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                                    $designs = json_decode($record->order_detail->v_design);
                                    $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                                    $convert_designs = json_decode($record->order_detail->v_design_converted_file);
                                }
                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                    $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                    if (empty($resize_designs)) {
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                                    } else {
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                                    }
                                } else {
                                    if ($record->order_detail->v_design_converted_file != '') {
                                        $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
                                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs['0']);
                                        } else {
                                            $generate_url = DEFAULT_IMAGE;
                                        }
                                    } else {
                                        $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
                                        $generate_url = DEFAULT_IMAGE;
                                    }
                                }
                                $siteSettings = \App\Models\SiteSettings::first();
                                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                                    $mgClient = $this->getMailgunClient();
                                    $domain = $this->getMailgunDomain();
                                    $recipient = $record->customer->v_email;
                                    $recipient_cc = $record->customer->v_email;
                                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                    $result = $mgClient->messages()->send($domain, array(
                                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                        'to' => $recipient,
                                        'cc' => $recipient_cc,
                                        'subject' => 'Order details updated for your order #' . $record->v_order_id,
                                        'o:testmode' => $mode,
                                        'template' => ORDER_DETAILS_UPDATED,
                                        'v:USERNAME' => $record->customer->v_firstname,
                                        'v:ORDER_ID' => (string) $record->v_order_id,
                                        'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                        'v:IMAGE_LINK' => (string) $generate_url,
                                        'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                        'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                        'v:TOTAL_PRICE' => '$' . $record->d_total_price,
                                        'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                                    ));
                                }
                                $order_notification = OrderNotifications::find(8);
                                if (!empty($order_notification) && $order_notification->is_active == 1) {
                                    $notificationData = [];
                                    $notificationData['i_order_id'] = $record->id;
                                    $notificationData['e_msg_sent_to'] = 'Customer';
                                    $notificationData['i_user_id'] = $record->i_customer_id;
                                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                                    $this->saveNotifications($notificationData);
                                }
                                $order_detail = $record->order_detail;
                                $order_detail->i_order_id = $record->id;
                                $order_detail->v_design_name = $data['v_design_name'];
                                $order_detail->v_po_number = $data['v_po_number'];
                                $order_detail->e_dimensions_type = $data['e_dimensions_type'];
                                $order_detail->d_dimensions_width = (isset($data['d_dimensions_type']) && $data['d_dimensions_type'] == 'Width') ? $data['d_dimensions_width'] : null;
                                $order_detail->d_dimensions_height = (isset($data['d_dimensions_type']) && $data['d_dimensions_type'] == 'Height') ? $data['d_dimensions_width'] : null;
                                $order_detail->e_design_type = isset($data['e_design_type']) ? $data['e_design_type'] : null;
                                $order_detail->v_important_note = (isset($data['v_important_note']) && count($data['v_important_note']) > 0) ? "'" . implode("','", $data['v_important_note']) . "'" : null;
                                $order_detail->e_include_background_color = $data['e_include_background_color'];
                                $order_detail->v_no_of_design_colors = $data['e_include_background_color'] == 'Yes' ? $data['v_no_of_design_colors'] : null;
                                $order_detail->v_turnaround = $data['v_turnaround'];
                                $order_detail->v_stitch = isset($data['v_stitch']) ? $data['v_stitch'] : null;
                                $order_detail->v_application = isset($data['v_application']) ? $data['v_application'] : null;
                                $order_detail->v_fabric = isset($data['v_fabric']) ? $data['v_fabric'] : null;
                                $order_detail->v_thread = isset($data['v_thread']) ? $data['v_thread'] : null;
                                $order_detail->v_applique = isset($data['v_applique']) ? ($data['v_applique'] == 'Yes') ? $data['v_applique_value'] : $data['v_applique'] : null;
                                $order_detail->v_printing_process = isset($data['v_printing_process']) && $data['v_printing_process'] != '' ? $data['v_printing_process'] : null;
                                $order_detail->v_format = isset($data['v_format']) && $data['v_format'] != '' ? $data['v_format'] : null;
                                $order_detail->v_color = isset($data['v_color']) && $data['v_color'] != '' ? $data['v_color'] : null;
                                $order_detail->v_other_color = isset($data['v_color']) && $data['v_color'] != '' && $data['v_color'] == 'Other' ? $data['v_other_color'] : null;
                                $order_detail->t_comments = $data['t_comments'];
                                $files_coverted_name = [];
                                $files_resized_name = [];
                                $files_coverted_name = $data['v_design_convert_added'];
                                $files_resized_name = $data['v_design_resize_added'];
                                $files_name = isset($data['v_design_added']) && !empty($data['v_design_added']) ? $data['v_design_added'] : [];
                                $edit_count = count($files_name);
                                if (isset($data['v_design'])) {
                                    $v_design = [];
                                    $v_design_new_edit = [];
                                    $v_design_new_edit_name = [];
                                    $allFiles = explode(",", $data['file_input_uploaded_files']);
                                    $removedFiles = explode(",", $data['file_input_removed_files']);

                                    foreach ($allFiles as $key => $value) {
                                        if (!in_array($value, $removedFiles)) {
                                            $v_design[] = $data['v_design'][$key];
                                        }
                                    }
                                    $data['v_design'] = $v_design;
                                    $designs = $data['v_design'];
                                    $s3 = $this->getS3Client();
                                    $bucket = $this->getS3Bucket();
                                    $publics3 = $this->getPublicS3Client();
                                    $publicbucket = $this->getPublicS3Bucket();
                                    $mimeType = '';
                                    foreach ($designs as $index => $file) {
                                        $mimeType = $file->getMimeType();
                                        $file_ext = $file->getClientOriginalExtension();
                                        $edit_count++;
                                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                                        $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                        $files_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                        $request_status = $s3->putObject([
                                            'Bucket' => $bucket,
                                            'Key' => $filePath . "/" . $fileName,
                                            'SourceFile' => $file,
                                            'ContentType' => $file->getMimeType(),
                                            'ACL' => ACL_VISIBILITY,
                                            'CacheControl' => CACHE_CONTROL,
                                        ]);

                                        /* $convertfileName = md5(uniqid(rand(),true).microtime()).'.'.$file->getClientOriginalExtension();
                                          $files_coverted_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName; */

                                        if (strtolower($file_ext) == 'pdf' || strtolower($file_ext) == 'eps' || strtolower($file_ext) == 'gif' || strtolower($file_ext) == 'pcd' || strtolower($file_ext) == 'pes' || strtolower($file_ext) == 'svg' || strtolower($file_ext) == 'ai' || strtolower($file_ext) == 'art') {

                                            $fileNamePDf = Storage::disk('local')->putFile('pdf_to_image_files', $file); //save in local
                                            $filepath = storage_path() . '/app/' . $fileNamePDf; // get static path
                                            // echo "<pre>";
                                            // print_r($filepath);
                                            // exit;
                                            if ($_SERVER['REMOTE_ADDR'] == '127.0.0.1') {
                                                Ghostscript::setGsPath(GS_PATH_LOCAL);
                                            } else {
                                                Ghostscript::setGsPath(GS_PATH_DEV_SERVER);
                                            }
                                            $im = new imagick($filepath);
                                            $im->setImageFormat('png');
                                            $convert = explode("/", $files_name[$index]);
                                            $coverted_name = str_replace($file_ext, '', end($convert));
                                            $im->writeImage(storage_path() . '/app/' . $coverted_name . "png");
                                            header('Content-Type: image/png');
                                            if ($im != '') {
                                                //$fileConvertUrl = Storage::disk('s3')->put($filePath, new File(storage_path() . '/app/'.$coverted_name.".png"), S3_VISIBILITY);
                                                $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.png';
                                                $request_status = $s3->putObject([
                                                    'Bucket' => $bucket,
                                                    'Key' => $filePath . "/" . $convertfileName,
                                                    'SourceFile' => storage_path() . '/app/' . $coverted_name . 'png',
                                                    'ContentType' => 'image/png',
                                                    'ACL' => ACL_VISIBILITY,
                                                    'CacheControl' => CACHE_CONTROL,
                                                ]);

                                                //$files_coverted_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileConvertUrl);
                                                $files_coverted_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName;
                                                unlink(storage_path() . '/app/' . $fileNamePDf);
                                                gc_collect_cycles();
                                                unlink(storage_path() . '/app/' . $coverted_name . 'png');
                                            }
                                        } else {
                                            //$fileConvertUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                                            //$files_coverted_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileConvertUrl);
                                            $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                                            $files_coverted_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName;
                                        }

                                        if (strtolower($file_ext) == 'jpeg' || strtolower($file_ext) == 'jpg' || strtolower($file_ext) == 'png') {
                                            $resizer = new ResizeAndWatermark;
                                            $filename = $file->getClientOriginalName();
                                            $picture = $resizer->store($file);
                                            $pic_url = $picture->url('medium');
                                            $resize_url = str_replace(SITE_URL, public_path() . '/', $pic_url);

                                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                                            $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                            $files_resized_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                            //$file_ext = $file->getClientOriginalExtension();
                                            $request_status = $publics3->putObject([
                                                'Bucket' => $publicbucket,
                                                'Key' => $filePath . "/" . $fileName,
                                                'SourceFile' => $resize_url,
                                                'ContentType' => $mimeType,
                                                'ACL' => PUBLIC_ACL_VISIBILITY,
                                                'CacheControl' => CACHE_CONTROL,
                                            ]);

                                            gc_collect_cycles();
                                            unlink($resize_url);

                                            $private_pic_url = str_replace(SITE_URL . 'uploads', base_path() . '/private-uploads/', $pic_url);
                                            $private_pic_url = str_replace('medium', 'orig', $private_pic_url);
                                            gc_collect_cycles();
                                            unlink($private_pic_url);
                                        } else {
                                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                                            $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                            $files_resized_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                        }

                                        $v_design_new_edit[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                        $v_design_new_edit_name[] = $record->v_order_id . '-' . str_replace(' ', '', $order_detail->v_design_name) . $edit_count . '.' . $file_ext;
                                        //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                                        //$files_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
//                                $image_cnt = (array_key_last($files_name) + 1);
//                                $files = explode('.', $file->getClientOriginalName());
//                                $filename = $record->v_order_id . '-' . str_replace(' ', '', $data['v_design_name']) . $image_cnt . '.' . $files[1];
//                                if ($file->move(CUSTOMER_DESIGNS_PATH, $filename)) {
//                                    $files_name[] = $filename;
//                                }
                                    }
                                    $order_detail->v_design = (isset($files_name) && !empty($files_name)) ? '["' . implode('","', $files_name) . '"]' : null;
                                    $order_detail->v_design_converted_file = (isset($files_coverted_name) && !empty($files_coverted_name)) ? '["' . implode('","', $files_coverted_name) . '"]' : null;
                                    $order_detail->v_resize_design_file = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;
                                }

                                if ($order_detail->save()) {
                                    $orderLog = [];
                                    $orderLog['i_order_id'] = $record->id;
                                    $orderLog['v_message'] = 'Quote details changed';
                                    $orderLog['e_user_type'] = 'Admin';
                                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                                    //$orderLog['status'] = 'New Order';
                                    $orderLog['v_file'] = (isset($v_design_new_edit) && !empty($v_design_new_edit)) ? json_encode($v_design_new_edit) : null;
                                    $orderLog['v_file_name'] = (isset($v_design_new_edit_name) && !empty($v_design_new_edit_name)) ? json_encode($v_design_new_edit_name) : null;
                                    $this->saveOrderLog($orderLog);
                                    Session::flash('success-message', 'Quotation details updated.');
                                    return redirect(ADMIN_PATH . 'quotations');
                                } else {

                                }
                            }
                        }
                    } else {
                        return view($order_view, ['title' => 'Edit Quotation - ' . $record->v_order_id, 'order_option' => $order_option, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'record' => $record, 'id' => $hashids->encode($record->id)]);
                    }
                }
            }

            public function sendUpdateQuotation(Request $request) {
                $data = $request->all();
                $companyDesignLink = '';

                $validator = Validator::make($data, [
                            "order_id" => 'required',
                            "stitch_count" => 'required|integer',
                            "quotation_cost" => 'required',
                ]);

                if ($validator->fails()) {
                    Session::flash('error-message', 'Provided Improper data.');
                    return redirect()->back();
                }

                if (isset($data['order_id'])) {
                    $hashids = new Hashids();
                    $data['order_id'] = $hashids->decode($data['order_id'])[0];
                    $order_option = $this->getOrderOption();
                    $order = Orders::where('id', $data['order_id'])->first();
                    $order_files = OrderDesignFiles::where('i_rel_id', $data['order_id'])->orderBy('id', 'DESC')->first();
                    $insert_filename = [];
                    $orderlog_filename = [];
                    $designImage = '';
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    if (isset($data['quotation_image_file'])) {
                        foreach ($data['quotation_image_file'] as $key => $val) {
                            $file = $val;
//                    $filename = 'quotation_image_file-' . str_random(5) . '_' . $file->getClientOriginalName();
//                    $file->move(TEMP_FILES_PATH, $filename);
                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                            $filePath = ORDER_FILES_PATH . '/' . $order->v_order_id . '/' . QUOTATION_FILES_PATH;
                            //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                            $fileUrl = $order->v_order_id . '/' . QUOTATION_FILES_PATH . '/' . $fileName;
                            $insert_filename[] = $order->v_order_id . '/' . QUOTATION_FILES_PATH . '/' . $fileName;
                            $orderlog_filename[] = $order->v_order_id . '-' . $file->getClientOriginalName();
                            $request_status = $s3->putObject([
                                'Bucket' => $bucket,
                                'Key' => $filePath . "/" . $fileName,
                                'SourceFile' => $file,
                                'ContentType' => $file->getMimeType(),
                                'ACL' => ACL_VISIBILITY,
                                'CacheControl' => CACHE_CONTROL,
                            ]);
                            //$insert_filename[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
                            $filename = ($key >= 1) ? $order->v_order_id . '_quotation_file_' . ($key) : $order->v_order_id . '_quotation_file';

                            $companyDesignLink .= '<a href="' . S3_URL . $fileUrl . '" download="' . $filename . '">' . $filename . '</a>';
                            if (in_array(strtolower(pathinfo($insert_filename[$key], PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png'])):
                                $style = (array_key_first($data['quotation_image_file']) == ($key) ? 'margin-left: 0px !important;' : 'margin-left: 20px !important;');
                                $designImage .= '<a href="' . S3_URL . $fileUrl . '"  data-popup="lightbox" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image" style="' . $style . '"><img class="" src="' . S3_URL . $fileUrl . '" style="width: 60px;"></a>';
                            else:
                                $style = (array_key_last($data['quotation_image_file']) == ($key) ? '' : ' &nbsp; ');
                                $br = (array_key_first($data['quotation_image_file']) == ($key)) ? '' : '<br/>';
                                $designImage .= $br . '<a href="' . S3_URL . $fileUrl . '" download="' . $filename . '">' . $filename . '</a>' . $style;
                            endif;
                        }
                        unset($data['quotation_image_file']);
                    }
                    if (isset($order_files) && !empty($order_files)) {
                        if ($order_files->v_designer_quotation_file != '' && $order_files->v_designer_quotation_filename != '') {
                            $designfile = json_decode($order_files->v_designer_quotation_file);
                            $insert_filename = array_merge($insert_filename, $designfile);
                            $designfilename = (array) json_decode($order_files->v_designer_quotation_filename);
                            $orderlog_filename = array_merge($orderlog_filename, $designfilename);
                            // $designFile->v_designer_file = json_encode($DesignerFiles);
                            // $designFile->v_designer_file_name = json_encode($FileNames);
                        } else {
                            // $designFile->v_designer_file = json_encode($TempDesignerFiles);
                            // $designFile->v_designer_file_name = json_encode($TempFileNames);
                        }
                    } else {
                        // $designFile->v_designer_file = json_encode($TempDesignerFiles);
                        // $designFile->v_designer_file_name = json_encode($TempFileNames);
                    }
                    if (!empty($order)) {
                        if (isset($data['convert']) && $data['convert'] == 1) {
                            $order->e_request_type = 'Get A Quote';
                            $orderLog = [];
                            $orderLog['i_order_id'] = $order->id;
                            $orderLog['v_message'] = 'Order converted to quote';
                            $orderLog['e_user_type'] = 'Admin';
                            $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                            $orderLog['show_user_type'] = ['Admin' => 'Quote requested', 'Customer' => 'New quote'];
                            // $orderLog['status'] = 'Quote requested';
                            $this->saveOrderLog($orderLog);
                            $order_notification = OrderNotifications::find(12);
                            if (!empty($order_notification) && $order_notification->is_active == 1) {
                                $notificationData = [];
                                $notificationData['i_order_id'] = $order->id;
                                $notificationData['e_msg_sent_to'] = 'Customer';
                                $notificationData['i_user_id'] = $order->i_customer_id;
                                $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                                $this->saveNotifications($notificationData);
                            }
                        } else {
                            $order_notification = OrderNotifications::find(9);
                            if (!empty($order_notification) && $order_notification->is_active == 1) {
                                $notificationData = [];
                                $notificationData['i_order_id'] = $order->id;
                                $notificationData['e_msg_sent_to'] = 'Customer';
                                $notificationData['i_user_id'] = $order->i_customer_id;
                                $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                                $this->saveNotifications($notificationData);
                            }
                        }
                        $order_update = OrderUpdates::where('id', 19)->first();
                        if (isset($order_update) && $order_update->is_active == 1) {
                            $order->update_order = $order_update->text;
                        }
                        $order->is_updated = '1';
                        $order->is_updated_date = Carbon::now();
                        $order->i_order_status_id = 5;
//                $data['quotation_cost'] = $order->d_total_price;

                        if ($order->save()) {
                            $order_detail = $order->order_detail;
                            $order_detail->i_order_id = $order->id;
                            $order_detail->stitch_count = $data['stitch_count'];
                            $order_detail->quotation_cost = $data['quotation_cost'];
                            $order_detail->quotation_description = $data['quotation_description'];
                            $order_detail->quotation_images = json_encode($insert_filename);
                            $order_detail->is_quotation_update = 1;
                            $order_detail->is_quotation_received = '1';
                            $order_detail->save();
                        }
                    }

                    $Logdata = [];
                    $Logdata['Stitch Count'] = $data['stitch_count'];
                    $Logdata['New Quotation Cost'] = '$' . $data['quotation_cost'];
                    $Logdata['Quotation Description'] = $data['quotation_description'];
                    $Logdata['Quotation Files'] = $designImage;
                    // Send to Customer
                    // $objEmailTemplate = EmailTemplate::find(23)->toArray();
                    // $strTemplate = $objEmailTemplate['t_email_content'];
                    // $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                    // $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                    // $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
                    // $strTemplate = str_replace('[ORDER_LINK]', SITE_URL . 'quotations', $strTemplate);

                    $searchFields = ['[ORDER_DATE]', '[QUOTE_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[DESIGN_TYPE]', '[TURNAROUND]', '[YOUR_DESIGN]', '[QUOTE_PRICE]', '[QUOTE_UPDATE]', '[COMPANY_DESIGN]'];

                    $designs = [];
                    $resize_designs = [];
                    $convert_designs = [];
                    if ($order->order_detail->v_design !== null && $order->order_detail->v_design != '') {
                        $designs = json_decode($order->order_detail->v_design);
                        $resize_designs = json_decode($order->order_detail->v_resize_design_file);
                        $convert_designs = json_decode($order->order_detail->v_design_converted_file);
                    }

                    $designLink = '';
                    $order_logs_file_name = [];
                    foreach ($designs as $index => $design) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            $cnt = ($index >= 1) ? $index : '';
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            $filename = $order->v_order_id . '-' . str_replace(' ', '', $order->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                            $order_logs_file_name[] = $filename;
                            $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                            $designLink .= '<a href="' . $download_url . '" download="' . $filename . '">' . $filename . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
                        }
                    }

                    $fieldValues = [Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at)->format('m-d-Y H:i A'), $order->v_order_id, $order->order_detail->v_design_name, $order->order_detail->v_po_number, $order->order_detail->e_design_type, $order_option['turnaround'][$order->order_detail->v_turnaround], $designLink, $data['quotation_cost'], $data['quotation_description'], $companyDesignLink];

                    // $strTemplate = str_replace($searchFields, $fieldValues, $strTemplate);
                    // $sendEmailData['email'] = $order->customer->v_email;
                    // $sendEmailData['from'] = CONTACT_EMAIL_ID;
                    // $sendEmailData['from_name'] = SITE_NAME;
                    // $attachments = [];
                    // $attachment_mail_html = '';
                    // if (count($insert_filename) > 0) {
                    //     $attachment_mail_html = '';
                    //     foreach ($insert_filename as $index => $file) {
                    //         $attachments = S3_URL . ORDER_FILES_PATH . $file;
                    //         $nameArr = explode(".", $file);
                    //         if (count($nameArr) > 1 && Storage::disk('s3')->exists(ORDER_FILES_PATH . $file)) {
                    //             $ext = strtolower(end($nameArr));
                    //             if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                    //                 $attachment_mail_html .= '<a href="' . $attachments . '" class="fancybox-img-link" data-rel="fancybox-button" data-fancybox="image" style="margin-right: 5px;"><img class="" src="' . $attachments . '" style="width: 60px;"></a>';
                    //             } else {
                    //                 $attachment_mail_html .= '<a href="' . $attachments . '" download >' . ltrim(strstr($file, '_', false), '_') . '</a>';
                    //             }
                    //         }
                    //     }
                    // }
//             $strTemplate = str_replace('[ATTACHMENT_FILES]', $attachment_mail_html, $strTemplate);
//             $sendEmailData['strTemplate'] = $strTemplate;
// //            $sendEmailData['attachment'] = $attachment;
//             $sendEmailData['subject'] = $objEmailTemplate['v_template_subject'];
//             $sendEmailData['strTemplate'] = $strTemplate;
//             $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
//             dispatch($sendEmail);
                    $designfile_quote = '';
                    if($order->order_detail->quotation_images != null){
                        $designfile_quote = json_decode($order->order_detail->quotation_images);
                    }
                    if ($order->order_detail->quotation_images != '' && !empty($designfile_quote)) {
                        $designfile = json_decode($order->order_detail->quotation_images);
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designfile['0']);
                    } else {
                        $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                            if (empty($resize_designs)) {
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                            } else {
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                            }
                        } else {
                            if ($order->order_detail->v_design_converted_file != '') {
                                $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
                                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs['0']);
                                } else {
                                    $generate_url = DEFAULT_IMAGE;
                                }
                            } else {
                                $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
                                $generate_url = DEFAULT_IMAGE;
                            }
                        }
                    }
                    $notificationsetting = OrderNotificationSettings::where(['customer_id' => $order->customer->id])->first();
                    $siteSettings = \App\Models\SiteSettings::first();
                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                        if (isset($notificationsetting) && $notificationsetting->is_email_quote_recieved_active == 1) {
                            $mgClient = $this->getMailgunClient();
                            $domain = $this->getMailgunDomain();
                            $recipient = $order->customer->v_email;
                            $recipient_cc = $order->customer->v_cc_email;
                            $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                            $result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                'subject' => 'Quote received for order #' . $order->v_order_id,
                                'o:testmode' => $mode,
                                'template' => QUOTATION_UPDATE,
                                'v:USERNAME' => $order->customer->v_firstname,
                                'v:ORDER_ID' => (string) $order->v_order_id,
                                'v:ORDER_NAME' => $order->order_detail->v_design_name,
                                'v:IMAGE_LINK' => (string) $generate_url,
                                'v:QUOTE_STICH' => (string) $data['stitch_count'],
                                'v:ORDER_PRICE' => '$' . $order->d_total_price,
                                'v:QUOTE_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                                'v:CONVERT_TO_ORDER_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                            ));
                        }
                    }
                    $updatedFieldHtml = '<table class="table table-striped table-bordered"> <tbody>';
                    foreach ($Logdata as $fieldTitle => $fieldValue) {
                        $updatedFieldHtml .= '<tr> <td  class="fonr-weight-semibold" width="30%">' . $fieldTitle . '</td> <td>' . $fieldValue . '</td> </tr>';
                    }
                    $updatedFieldHtml .= '</tbody> </table>';

                    $orderLog = [];
                    $orderLog['i_order_id'] = $order->id;
                    $orderLog['v_message'] = 'Quote updated';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'Quote updated', 'Customer' => 'Quote received'];
                    //$orderLog['status'] = 'Quote Requested';
                    $orderLog['v_file'] = (isset($insert_filename) ? json_encode($insert_filename) : '');
                    $orderLog['v_file_name'] = (isset($orderlog_filename) ? json_encode($orderlog_filename) : '');
                    $this->saveOrderLog($orderLog);
                    Session::flash('success-message', 'Sent updated quotation mail.');
                    if (isset($data['convert']) && $data['convert'] == 1) {

                        return redirect(ADMIN_URL . 'quotations/detail/' . $hashids->encode($data['order_id']));
                    } else {
                        return redirect()->back();
                    }
                }
                Session::flash('error-message', 'Not valid Order Id.');
                return redirect()->back();
            }

            public function anyRestore($id) {
                $hashids = new Hashids();
                $id = $hashids->decode($id)[0];
                $record = Orders::where('id', $id)->where('e_request_type', 'Get A Quote')->first();
                if (!empty($record)) {
                    $record->is_delete = '0';
                    if ($record->save()) {
                        $orderLog = [];
                        $orderLog['i_order_id'] = $record->id;
                        $orderLog['v_message'] = 'Quote restored';
                        $orderLog['e_user_type'] = 'Admin';
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        $orderLog['show_user_type'] = ['Admin' => 'Quote requested', 'Customer' => 'Quote requested'];
                        // $orderLog['status'] = 'Quote requested';
                        $this->saveOrderLog($orderLog);
                        Session::flash('success-message', 'Order restore.');
                        return redirect(ADMIN_URL . 'quotations/detail/' . $hashids->encode($id));
                    } else {
                        Session::flash('error-message', 'Please try again later.');
                        return redirect(ADMIN_URL . 'quotations/detail/' . $hashids->encode($id));
                    }
                } else {
                    Session::flash('error-message', 'Please try again later.');
                    return redirect(ADMIN_URL . 'quotations/detail/' . $hashids->encode($id));
                }
            }

            public function anyDashboardListAjax(Request $request, $status = '') {
                $auth_user = auth()->guard('admin')->user();
                $data = $request->all();
                if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                    $sortColumn = array('v_order_id', 'v_cust_id', 'v_turnaround', 'v_stitch', 'v_application', 'd_total_price');
                } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
                    $sortColumn = array('v_order_id', 'v_cust_id', 'v_turnaround', 'v_stitch', 'v_application', 'd_total_price');
                }

                $query = new Orders;

                $query = $query->with(['order_status', 'designer' => function($q) {
                        $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
                    }]);
                $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id');
                if ($status != '') {
                    if ($status == 'new') {
                        $status_id = 1;
                        $query = $query->where('i_order_status_id', $status_id);
                        $query = $query->where('e_request_type', 'Get A Quote');
                        $query = $query->where('orders.is_delete', '0');
                    } elseif ($status == 'in-progress') {
                        $status_id = 5;
                        $query = $query->where('i_order_status_id', $status_id);
                        $query = $query->where('e_request_type', 'Get A Quote');
                        $query = $query->where('orders.is_delete', '0');
                    } elseif ($status == 'accepted') {
                        $query = $query->where('is_quotation_as_order', '1');
                        $query = $query->where('e_request_type', 'Place Order');
                        $query = $query->where('orders.is_delete', '0');
                    }
                }

                $query = $query->select('order_detail.*', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id', 'customers.v_company_name', 'orders.request_type', 'orders.d_total_price', 'orders.d_additional_cost', 'orders.d_discount_amount', 'orders.order_as', 'orders.is_delete', DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR)) AS total_remaining_time"));

//        $rec_per_page = REC_PER_PAGE;
//        if (isset($data['length'])) {
//            if ($data['length'] == '-1') {
//                $rec_per_page = '';
//            } else {
//                $rec_per_page = $data['length'];
//            }
//        }

                $sort_order = '';
                $order_field = '';
                if (isset($data['order'])) {
                    $sort_order = $data['order']['0']['dir'];
                    $order_field = $sortColumn[$data['order']['0']['column']];
                }
                if ($sort_order != '' && $order_field != '') {
                    $query = $query->orderBy($order_field, $sort_order);
                } else {
                    if (auth()->guard('admin')->user()->e_user_type == 'Admin' && isset($status) && $status != '' && $status == 'new') {
                        $query = $query->orderBy('total_remaining_time', 'asc');
                    } else {
                        $query = $query->orderBy('updated_at', 'desc');
                    }
                }

                $records = $query->paginate(10);
                $records = $records->toArray();
                $recordsData = array();

                if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                    if ($status == 'new') {
                        Orders::join('order_dashboard_notifications', 'orders.id', '=', 'order_dashboard_notifications.i_order_id')->where('e_request_type', 'Get A Quote')->whereHas('order_detail')->where('i_order_status_id', 1)->where('is_delete', '0')->where('order_dashboard_notifications.i_user_id', auth()->guard('admin')->user()->id)->where('order_dashboard_notifications.e_read', '0')->update(['order_dashboard_notifications.e_read' => '1']);
                    }
                    $recordsData = $this->getListForAdminDashboard($records, $status);
                } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
                    $recordsData = $this->getListForSupportUserDashboard($records);
                }

                $return_data['data'] = $recordsData;
                $return_data['recordsTotal'] = $records['total'];
                $return_data['recordsFiltered'] = $records['total'];

                return $return_data;
            }

            public function getListForAdminDashboard($records, $status = '') {
                $hashids = new Hashids();
                $orderOptions = $this->getOrderOption();
                $recordsData = [];
                foreach ($records['data'] as $key => $val) {
                    $index = 0;
                    if ($status == 'accepted') {
                        $recordsData[$key][$index++] = '<a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a>';
                    } else {
                        $recordsData[$key][$index++] = '<a href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a>';
                    }
                    $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span>';
                    if ($val['v_turnaround'] == '1') {
                        $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                    } else if ($val['v_turnaround'] == '2') {
                        $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    } else {
                        $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    }
                    $recordsData[$key][$index++] = $turnaround;
                    $recordsData[$key][$index++] = (isset($orderOptions['stitch'][$val['v_stitch']]) ? $orderOptions['stitch'][$val['v_stitch']] : '-');
                    if ($val['request_type'] == 'Embroidery') {
                        $application = '<span class="badge outline-badge-primary">' . $orderOptions['application'][$val['v_application']] . '</span>';
                    } else if ($val['request_type'] == 'Vectors') {
                        $application = '<span class="badge outline-badge-dark">Vector Art</span>';
                    }
                    $recordsData[$key][$index++] = $application;
                    $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
                    $action = '';

                    if ($status == 'accepted') {
                        $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                    } else {
                        if ($val['is_delete'] == '0') {
                            $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                        }
                    }

                    $recordsData[$key][$index++] = $action;
                }

                return $recordsData;
            }

            public function getListForSupportUserDashboard($records, $status = '') {
                $hashids = new Hashids();
                $orderOptions = $this->getOrderOption();
                $recordsData = [];
                foreach ($records['data'] as $key => $val) {
                    $index = 0;
                    $recordsData[$key][$index++] = '<a href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a>';
                    $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span>';
                    if ($val['v_turnaround'] == '1') {
                        $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                    } else if ($val['v_turnaround'] == '2') {
                        $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    } else {
                        $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    }
                    $recordsData[$key][$index++] = $turnaround;
                    $recordsData[$key][$index++] = (isset($orderOptions['stitch'][$val['v_stitch']]) ? $orderOptions['stitch'][$val['v_stitch']] : '-');
                    if ($val['request_type'] == 'Embroidery') {
                        $application = '<span class="badge outline-badge-primary">' . $orderOptions['application'][$val['v_application']] . '</span>';
                    } else if ($val['request_type'] == 'Vectors') {
                        $application = '<span class="badge outline-badge-dark">Vector Art</span>';
                    }
                    $recordsData[$key][$index++] = $application;
                    $recordsData[$key][$index++] = '$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0));

                    if ($status == 'accepted') {
                        $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                    } else {
                        $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                    }

                    $recordsData[$key][$index++] = $action;
                }

                return $recordsData;
            }

            public function anyArchive($id) {
                $hashids = new Hashids();
                $id = $hashids->decode($id)[0];
                if ($id != '') {
                    $record = Orders::find($id);
                    if (!empty($record)) {
                        $record->is_archived = '1';
                        if ($record->save()) {
                            return 'TRUE';
                        } else {
                            return 'FALSE';
                        }
                    } else {
                        return 'FALSE';
                    }
                } else {
                    return 'FALSE';
                }
            }

            public function anyArchivedRestore($id) {
                $hashids = new Hashids();
                $id = $hashids->decode($id)[0];
                if ($id != '') {
                    $record = Orders::find($id);
                    if (!empty($record)) {
                        $record->is_archived = '0';
                        if ($record->save()) {
                            return 'TRUE';
                        } else {
                            return 'FALSE';
                        }
                    } else {
                        return 'FALSE';
                    }
                } else {
                    return 'FALSE';
                }
            }

        }
