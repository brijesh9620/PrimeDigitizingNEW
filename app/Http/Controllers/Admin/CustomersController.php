<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Hash,
    Session,
    Validator,
    DB,
    Redirect,
    Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Customers;
use App\Models\SiteSettings;
use Illuminate\Http\Request;
use App\Models\EmailTemplate,
    App\Models\Notifications,
    App\Models\OrderNotificationSettings;
use App\Models\CustomerLoginLogs;
use App\Models\Orders;
use App\Models\OrderReport;
use App\Models\Countries;
use App\Models\OrderRefund;
use App\Models\OrderTransactions;
use App\Models\OrderReopenLog;
use App\Models\OrderTurnaround;
use App\Models\MonthlyPaymentInvoice;
use App\Models\OrderNotifications;
use App\Models\CustomerPriceSettings;
use App\Models\OrderLogs;
use App\Models\Sewout;
use Mail;
use Carbon\Carbon;
use App\Jobs\SendEmailJob;
use Hashids\Hashids;
use PDF;
use Illuminate\Support\Facades\Crypt;

class CustomersController extends BaseController {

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

    public function getIndex() {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $customer_levels = CustomerPriceSettings::select('id', 'name')->get();

        $customer_levels = $customer_levels->mapToGroups(function ($item, $key) use ($hashids) {
            return [$hashids->encode($item['id']) => $item['name']];
        });

        return View('admin.customers.index', array('title' => 'Customers', 'auth_user' => $auth_user, 'customer_levels' => $customer_levels));
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('v_cust_id', 'v_firstname', 'v_lastname', 'v_email', 'created_at', 'orders_created_at', 'orders_count', 'e_status', 'is_sewout', 'created_at');
        $query = new Customers;

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('v_firstname', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_lastname', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_email', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_last_ip', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_cust_id', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['v_firstname']) && $data['v_firstname'] != '') {
            $query = $query->where('v_firstname', 'LIKE', '%' . $data['v_firstname'] . '%');
        }
        if (isset($data['v_lastname']) && $data['v_lastname'] != '') {
            $query = $query->where('v_lastname', 'LIKE', '%' . $data['v_lastname'] . '%');
        }
        if (isset($data['v_email']) && $data['v_email'] != '') {
            $query = $query->where('v_email', 'LIKE', '%' . $data['v_email'] . '%');
        }
        if (isset($data['v_last_ip']) && $data['v_last_ip'] != '') {
            $query = $query->where('v_last_ip', 'LIKE', '%' . $data['v_last_ip'] . '%');
        }

        if (isset($data['v_cust_id']) && $data['v_cust_id'] != '') {
            $query = $query->where('v_cust_id', 'LIKE', '%' . $data['v_cust_id'] . '%');
        }

        if (isset($data['v_join_date']) && $data['v_join_date'] != '') {
            $query = $query->where(DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y")'), $data['v_join_date']);
        }

        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', "=", $data['e_status']);
        }

        if (isset($data['is_sewout']) && $data['is_sewout'] != '') {
            $query = $query->where('is_sewout', "=", $data['is_sewout']);
        }

        $query = $query->where('customers.is_archived', '0');
// $query = $query->leftJoin('orders', 'customers.id', 'orders.i_customer_id');
        $query = $query->leftJoin('orders', 'customers.id', 'orders.i_customer_id');
        $query = $query->select('customers.*', DB::raw('max(orders.created_at) as orders_created_at'), DB::raw('count(orders.id) as orders_count'));
        $query = $query->groupBy('customers.id');
// $query = $query->select('customers.*');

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
            if ($order_field == 'orders_created_at') {
// $query = $query->orderBy('orders.created_at', $sort_order);
// $query = $query->with(['orders' => function ($q) use ($sort_order){
//     $q = $q->select(DB::raw('max(orders.created_at) as orders_created_at'));
//     $q = $q->orderBy('orders_created_at', $sort_order);
// }]);
// $query = $query->orderBy( DB::raw('IF(max(orders.created_at) IS NULL, max(orders.created_at), 1000000)'), 'desc');
// $query = $query->whereNotNull(DB::raw('max(orders.created_at)'));
                $query = $query->orderBy('orders_created_at', $sort_order);
// $query = $query->orderByRaw('max(orders.created_at) IS NULL, orders_created_at DESC');
// return $order_field;
            } else {
                $query = $query->orderBy($order_field, $sort_order);
            }
        } else {
            $query = $query->orderBy('customers.created_at', 'desc');
        }

        $records = $query->paginate($rec_per_page);
        $arrRecords = $records->toArray();
        $data = array();

        foreach ($arrRecords['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['id']) . '">' . $val['v_cust_id'] . '</a></span>';
            $data[$key][$index++] = $val['v_firstname'];
            $data[$key][$index++] = $val['v_lastname'];
            $data[$key][$index++] = $val['v_email'];
// $data[$key][$index++] = $val['v_last_ip'];
            $data[$key][$index++] = date('d-m-Y H:i A', strtotime($val['created_at']));
            $order = Orders::where('i_customer_id', $val['id'])->orderBy('created_at', 'desc')->first();
            $data[$key][$index++] = isset($order->created_at) ? date('d-m-Y H:i A', strtotime($order->created_at)) : '';
// $order_count = Orders::where('i_customer_id', $val['id'])->count();
            $data[$key][$index++] = $val['orders_count'];
            $data[$key][$index++] = (!empty($val['admin_link_login_token'])) ? SITE_URL . 'login?token=' . $val['admin_link_login_token'] : '';
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="customer_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="customer_status" value="' . $val['e_status'] . '" ' . $status . ' ' . (auth()->guard('admin')->user()->e_user_type == 'Admin' ? '' : 'disabled') . '>
                            <span class="slider"></span>
                        </label>
                    </div>';

            $status = '';
            if ($val['is_sewout'] == '1') {
                $status = "checked";
            }
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                           <input type="checkbox" name="customer_sew_out" data-id ="' . $val['v_cust_id'] . '"  class="form-control input-icon customer_sew_out" id="customer_sew_out" data-on="Yes" data-off="No" data-toggle="toggle" value="' . $val['is_sewout'] . '" ' . $status . ' ' . (auth()->guard('admin')->user()->e_user_type == 'Admin' ? '' : 'disabled') . '/>
                            <span class="slider"></span>
                        </label>
                    </div>';

            $action = '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Actions
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
            $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
            if ($auth_user->e_user_type != 'Support') {
                $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'customer/edit/' . $hashids->encode($val['id']) . '" title="Edit" ><i class="fa fa-edit"></i> Edit </a>';
                if ($auth_user->e_user_type == 'Admin') {
                    $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'customer/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                    $action .= '<a href="javascript:;" rel="' . $hashids->encode($val['id']) . '" data-url="' . ADMIN_URL . 'customer/archive/' . $hashids->encode($val['id']) . '" class="dropdown-item archive_customer" title="Archive"><i class="fa fa-archive"></i> Archive </a>';
                    $action .= '<a class="dropdown-item open-login-confirmation-popup" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" data-username="' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '" data-href="' . ADMIN_URL . 'customers/login-as-customer/' . $hashids->encode($val['id']) . '" title="Login As Customer" ><i class="fa fa-lock"></i> Login As Customer </a>';
                    $action .= '<a class="dropdown-item" id="password-reset-from-admin" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-username="' . $val['v_firstname'] . '" title="Send forgot password link"><i class="fa fa-lock"></i> Send forget password link </a>';
                    if ($val['e_allow_monthly_payment'] == '0') {
                        $action .= '<a class="dropdown-item" id="allow-monthly-payment" href="#allow_monthly_payment_modal" data-toggle="modal"  data-backdrop="static" data-keyboard="false" data-id="' . $hashids->encode($val['id']) . '" title="Allow monthly payment"><i class="fa fa-lock"></i> Allow monthly payment </a>';
                    } else {
                        $action .= '<a class="dropdown-item text-danger" id="cancel-monthly-payment" href="javascript:;" data-id="' . $hashids->encode($val['id']) . '" title="Cancel monthly payment"><i class="fa fa-times"></i> Cancel monthly payment </a>';
                    }
                    $action .= '<a class="dropdown-item" id="change-customer-level_btn" href="#change_customer_level_modal" data-toggle="modal"  data-backdrop="static" data-keyboard="false" data-id="' . $hashids->encode($val['id']) . '" data-level="' . $hashids->encode($val['customer_level_id']) . '"  title="Change Customer Level"><i class="fa fa-edit"></i> Change Customer Level </a>';
                    $action .= '<a class="dropdown-item generate-login-link-cls" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" data-href="' . ADMIN_URL . 'customers/generate-login-link/' . $hashids->encode($val['id']) . '" title="Generate Login Link"><i class="fa fa-lock"></i> Generate Login Link</a>';
                }
            }
            $action .= '</div></div></div>';
            $data[$key][$index++] = $action;
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrRecords['total'];
        $return_data['recordsFiltered'] = $arrRecords['total'];
        $return_data['data_array'] = $arrRecords['data'];
        return $return_data;
    }

    public function getArchived() {
        $auth_user = auth()->guard('admin')->user();
        return View('admin.customers.archive', array('title' => 'Customers', 'auth_user' => $auth_user));
    }

    public function anyArchivedListAjax(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('v_cust_id', 'v_firstname', 'v_lastname', 'v_email', 'v_last_ip', 'created_at', 'e_status', 'is_sewout', 'created_at');
        $query = new Customers;

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('v_firstname', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_lastname', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_email', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_last_ip', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_cust_id', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['v_firstname']) && $data['v_firstname'] != '') {
            $query = $query->where('v_firstname', 'LIKE', '%' . $data['v_firstname'] . '%');
        }
        if (isset($data['v_lastname']) && $data['v_lastname'] != '') {
            $query = $query->where('v_lastname', 'LIKE', '%' . $data['v_lastname'] . '%');
        }
        if (isset($data['v_email']) && $data['v_email'] != '') {
            $query = $query->where('v_email', 'LIKE', '%' . $data['v_email'] . '%');
        }
        if (isset($data['v_last_ip']) && $data['v_last_ip'] != '') {
            $query = $query->where('v_last_ip', 'LIKE', '%' . $data['v_last_ip'] . '%');
        }

        if (isset($data['v_cust_id']) && $data['v_cust_id'] != '') {
            $query = $query->where('v_cust_id', 'LIKE', '%' . $data['v_cust_id'] . '%');
        }

        if (isset($data['v_join_date']) && $data['v_join_date'] != '') {
            $query = $query->where(DB::raw('DATE_FORMAT(created_at,"%d-%m-%Y")'), $data['v_join_date']);
        }

        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', "=", $data['e_status']);
        }

        if (isset($data['is_sewout']) && $data['is_sewout'] != '') {
            $query = $query->where('is_sewout', "=", $data['is_sewout']);
        }

        $query = $query->where('is_archived', '1');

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
            $query = $query->orderBy('created_at', 'desc');
        }

        $records = $query->paginate($rec_per_page);
        $arrRecords = $records->toArray();
        $data = array();

        foreach ($arrRecords['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['id']) . '">' . $val['v_cust_id'] . '</a></span>';
            $data[$key][$index++] = $val['v_firstname'];
            $data[$key][$index++] = $val['v_lastname'];
            $data[$key][$index++] = $val['v_email'];
            $data[$key][$index++] = $val['v_last_ip'];
            $data[$key][$index++] = date('d-m-Y H:i A', strtotime($val['created_at']));
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="customer_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="customer_status" value="' . $val['e_status'] . '" ' . $status . ' ' . (auth()->guard('admin')->user()->e_user_type == 'Admin' ? '' : 'disabled') . '>
                            <span class="slider"></span>
                        </label>
                    </div>';

            $status = '';
            if ($val['is_sewout'] == '1') {
                $status = "checked";
            }
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                           <input type="checkbox" name="customer_sew_out" data-id ="' . $val['v_cust_id'] . '"  class="form-control input-icon customer_sew_out" id="customer_sew_out" data-on="Yes" data-off="No" data-toggle="toggle" value="' . $val['is_sewout'] . '" ' . $status . ' ' . (auth()->guard('admin')->user()->e_user_type == 'Admin' ? '' : 'disabled') . '/>
                            <span class="slider"></span>
                        </label>
                    </div>';

            $action = '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Actions
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
            $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
            if ($auth_user->e_user_type == 'Admin') {
                $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'customer/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                $action .= '<a href="javascript:;" rel="' . $hashids->encode($val['id']) . '" data-url="' . ADMIN_URL . 'customer/restore/' . $hashids->encode($val['id']) . '" class="dropdown-item restore_customer" title="Restore"><i class="fa fa-folder"></i> Restore </a>';
            }
            $action .= '</div></div></div>';
            $data[$key][$index++] = $action;
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrRecords['total'];
        $return_data['recordsFiltered'] = $arrRecords['total'];
        $return_data['data_array'] = $arrRecords['data'];
        return $return_data;
    }

    public function anyOrderListAjax($customer_id = '', Request $request) {
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $sortColumn = array('v_order_id', 'request_type', DB::raw('(d_total_price + (CASE WHEN d_additional_cost != null THEN d_additional_cost ELSE 0 END) - (CASE WHEN d_discount_amount != null THEN d_discount_amount ELSE 0 END))'), 'v_turnaround', 'order_detail.v_application', 'order_as', 'created_at', 'i_order_status_id');
        }

        $query = new Orders;
        $query = $query->with(['order_status', 'designer' => function ($q) {
                $q = $q->select('id', 'v_username', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
            }, 'my_order_detail' => function ($q) {
                $q->with(['order_application']);
            }]);

        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')/* ->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id') */;

        if ($auth_user->e_user_type == 'Admin') {
            $query = $query->with(['payment_transaction' => function ($q) {
                    $q = $q->where('v_transaction_status', 'Approved');
                }]);
        }
        if ($auth_user->e_user_type == 'Admin' || $auth_user->e_user_type == 'Support') {
            if (isset($customer_id) && $customer_id != '') {
                $hashids = new Hashids();
                $customer_id = $hashids->decode($customer_id)[0];
                $query = $query->where('i_customer_id', $customer_id);
//$query = $query->where('is_delete', '0');
                $query = $query->whereIn('e_request_type', ['Place Order', 'Get A Quote']);
            } else {
                $query = $query->where('is_delete', '0');
            }
        } else {
            $query = $query->where('is_delete', '0');
        }

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
//     $where = '(';
//     $where .= '(CONCAT(customers.v_firstname, " ", customers.v_lastname) LIKE "'.$data['search']['value'].'" or `v_order_id` LIKE "'.$data['search']['value'].'")';
//     $where .= 'or (customers.v_company_name LIKE "'.$data['search']['value'].'")';
//     $query = $query->where(function($q) use ($data) {
//         //$q->orWhere(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_order_id', 'LIKE', '%' . $data['search']['value'] . '%');
//     });
//     $query = $query->orWhere(function($q) use ($data) {
//         //$q->orWhere(DB::raw('customers.v_company_name'), 'LIKE', '%' . $data['search']['value'] . '%');
//     });
//     /*$query = $query->whereHas('designer', function($q) use($data) {
//         $q = $q->orWhere(DB::raw('CONCAT(v_firstname, " ", v_lastname)'), 'LIKE', '%' . $data['search']['value'] . '%');
//     });*/
//     $turnaround = OrderTurnaround::select('id')->where('text', 'LIKE', '%' . $data['search']['value'] . '%')->first();
//     if (isset($turnaround)) {
//         //$query = $query->orWhere('v_turnaround', $turnaround->id);
//         $where .= ' or `v_turnaround` = '.$turnaround->id;
//     }
//    //$query = $query->orWhere('orders.request_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('order_as', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere(DB::raw('DATE_FORMAT(orders.created_at,"%d-%m-%Y")'), 'LIKE', '%' . $data['search']['value'] . '%');
//     $where .= ' or `orders`.`request_type` LIKE "'.$data['search']['value'].'" or `v_order_id` LIKE "'.$data['search']['value'].'" or `order_as` LIKE "'.$data['search']['value'].'" or DATE_FORMAT(orders.created_at,"%d-%m-%Y") LIKE "'.$data['search']['value'] .'"';
//     $where .= ')';
//     $query = $query->whereRaw($where);  
            $query = $query->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('customers.v_cust_id', $data['search']['value'])->orWhere(DB::raw('customers.v_company_name'), 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.request_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.i_order_status_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('d_total_price', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('order_as', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['v_cust_id']) && $data['v_cust_id'] != '') {
            $query->where(function ($q) use ($data) {
                $q->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['v_cust_id'] . '%')->orWhere('customers.v_cust_id', $data['v_cust_id']);
            });
        }

        if (isset($data['cust_name']) && $data['cust_name'] != '') {
            $query->where(function ($q) use ($data) {
                $q->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['cust_name'] . '%')->orWhere('customers.v_cust_id', $data['cust_name']);
            });
        }

        if (isset($data['v_company_name']) && $data['v_company_name'] != '') {
            $query->where(function ($q) use ($data) {
                $q->where(DB::raw('customers.v_company_name'), 'LIKE', '%' . $data['v_company_name'] . '%');
            });
        }

        if (isset($data['i_order_status_id']) && $data['i_order_status_id'] != '') {
            if ($data['i_order_status_id'] == '5') {
                $query->where(function ($q) use ($data) {
                    $q->OrwhereIn('orders.i_order_status_id', [2, 3, 5]);
                });
            } else {
                $query = $query->where('i_order_status_id', $data['i_order_status_id']);
            }
        }

        if (isset($data['designer_name']) && $data['designer_name'] != '') {
            $query = $query->whereHas('designer', function ($q) use ($data) {
                $q = $q->where(DB::raw('CONCAT(v_firstname, " ", v_lastname)'), 'LIKE', '%' . $data['designer_name'] . '%');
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
        if (isset($data['order_as']) && $data['order_as'] != '') {
            $query = $query->where('order_as', $data['order_as']);
        }

        if (isset($data['v_application']) && $data['v_application'] != '') {
            if (strpos('vector art', strtolower($data['v_application'])) !== false) {
                $key = 11;
                $query = $query->where('v_application', $key);
            } else {
                $order_option = $this->getApplication();
                foreach ($order_option as $key => $val) {
                    if ($key == 6 || $key == 8 || $key == 9 || $key == 10) {
                        if ($val == ucfirst($data['v_application'])) {
                            $query = $query->where('v_application', $key);
                        }
                    }
                }
            }
        }

        if (isset($data['order_date']) && $data['order_date'] != '') {
            $query = $query->where(DB::raw('DATE_FORMAT(orders.created_at,"%d-%m-%Y")'), $data['order_date']);
        }

        $query = $query->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'e_request_type', 'd_total_price', 'd_additional_cost', 'is_edited', 'is_paid_order_reopend', 'd_reopen_date', 'd_additional_cost', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id', 'is_delete', 'orders.request_type', 'orders.d_discount_amount', 'customers.v_company_name', 'orders.order_as', 'orders.is_monthly_payment_paid', 'customers.e_allow_monthly_payment', 'orders.is_cart_order', 'orders.is_on_hold');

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
        if ($auth_user->e_user_type == 'Admin' || $auth_user->e_user_type == 'Support') {
            $recordsData = $this->getListForAdmin($records, $customer_id);
        }

        $return_data['data'] = $recordsData;
        $return_data['recordsTotal'] = $records['total'];
        $return_data['recordsFiltered'] = $records['total'];
        if (auth()->guard('admin')->user()->e_user_type != 'Designer' && auth()->guard('admin')->user()->e_user_type != 'Sampling User' && auth()->guard('admin')->user()->e_user_type != 'Quality Control') {
            $total_amount = 0;
            foreach ($records['data'] as $val):
                $total_amount += $val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0);
            endforeach;
            $return_data['totalAmount'] = $total_amount;
        }
        return $return_data;
    }

    public function getListForAdmin($records, $customer_id = '') {
        $auth_user = auth()->guard('admin')->user();
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            if (isset($customer_id) && $customer_id != '') {

                $rowColor = '';
//                    if ($val['is_edited'] == '1') {
//                        $rowColor = 'light-yellow';
//                    } else if ($val['i_order_status_id'] == '1') {
//                        $rowColor = 'light-blue';
//                    } else if ($val['i_order_status_id'] == '8') {
//                        $rowColor = 'light-green';
//                    } else if ($val['i_order_status_id'] == '5') {
//                        $rowColor = 'in-process-color';
//                    }

                $reopenOrder = '';
                if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
//                    $reopenOrder = '<br> <span class="badge badge-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;"> Reopned On <br/> ' . date('d-m-Y H:i A', strtotime($val['d_reopen_date'])) . '</span>';
                    $orderReopenLog = OrderReopenLog::where('order_id', $val['id'])->count();
                    $reopenOrder = '<br> <span class="badge badge-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;"> Edit ' . $orderReopenLog . '</span>';
                }
                if ($val['e_request_type'] == "Place Order") {
                    $recordsData[$key][$index++] = '<span class="row-type" row-color="' . $rowColor . '"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>' . $reopenOrder;
                } elseif ($val['e_request_type'] == "Get A Quote") {
                    $recordsData[$key][$index++] = '<a href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a>';
                }
                /* $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span><br/><span class="font-blue" style="color: #1b55e2">' . $val['v_company_name'] . '</span>'; */
// $recordsData[$key][$index++] = $val['v_company_name'];
                $recordsData[$key][$index++] = ($val['is_cart_order'] == '1' ? '-' : $val['request_type']);
                $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';

                $turnaround = '';
                if ($val['is_cart_order'] == '1') {
                    $turnaround = '-';
                } else {
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']]) && !empty($val['v_turnaround'])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
                }
                $recordsData[$key][$index++] = $turnaround;
                if ($val['is_cart_order'] == '1') {
                    $application = '-';
                } else {
                    if ($val['request_type'] == 'Embroidery') {
                        $application = '-';
                        if (isset($val['my_order_detail']['order_application']['name'])) {
                            $application = '<span class="badge outline-badge-primary">' . $val['my_order_detail']['order_application']['name'] . '</span>';
                        }
                    } else if ($val['request_type'] == 'Vectors') {
                        $application = '<span class="badge outline-badge-dark">Vector Art</span>';
                    }
                }
                $recordsData[$key][$index++] = $application;
                $class = ($val['order_as'] == 'Admin') ? "font-green" : "";
                $recordsData[$key][$index++] = '<span class="' . $class . '">' . strtoupper($val['order_as']) . '</span>';
                $recordsData[$key][$index++] = date(' j F, Y g:i A', strtotime($this->getTime($val['created_at'], '-330')));
                if ($val['is_delete'] == 1) {
                    $status = '<span class="badge outline-badge-danger">Canceled</span>';
                } else if ($val['is_on_hold'] == '1') {
                    $status = '<span class="badge outline-badge-danger">Hold</span>';
                } else if ($val['i_order_status_id'] == '4') {
                    $status = '<span class="badge outline-badge-primary">Designer Assigned</span>';
                } else if (in_array($val['i_order_status_id'], [2, 3])) {
                    $status = '<span class="badge outline-badge-primary">In-Process</span>';
                } else if ($val['i_order_status_id'] == '5') {
                    if (empty($val['d_reopen_date'])) {
                        $status = '<span class="badge outline-badge-primary">In-Process</span>';
                    } elseif ($val['i_designer_id'] == null) {
                        $status = '<span class="badge outline-badge-primary">Edit Requested</span>';
                    } else {
                        $status = '<span class="badge outline-badge-primary">Edit In-Process</span>';
                    }
                } else if ($val['i_order_status_id'] == '10') {
                    if (empty($val['d_reopen_date'])) {
                        $status = '<span class="badge outline-badge-primary">In-Process</span>';
                    } else {
                        $status = '<span class="badge outline-badge-primary">Edit In-Process</span>';
                    }
                } else if ($val['i_order_status_id'] == '8') {
                    $status = '<span class="badge outline-badge-primary">QC Completed</span>';
                } else if ($val['i_order_status_id'] == '6') {
                    $status = '<span class="badge outline-badge-primary">Completed</span>';
                } else if ($val['i_order_status_id'] == '7') {
                    if ($val['is_paid_order_reopend'] == '1') {
                        if ($val['i_designer_id'] == null) {
                            $status = '<span class="badge outline-badge-primary status-paid-orders">Paid</span><span class="badge outline-badge-primary">Edit Requested</span>';
                        } else {
                            $status = '<span class="badge outline-badge-primary status-paid-orders">Paid</span><span class="badge outline-badge-primary">Edit In-Process</span>';
                        }
                    } else if ($val['is_paid_order_reopend'] == '3') {
                        $status = '<span class="badge outline-badge-primary status-paid-orders">Paid</span><span class="badge outline-badge-primary">Edit In-Process</span>';
                    } else if ($val['is_paid_order_reopend'] == '2') {
                        $status = '<span class="badge outline-badge-primary status-paid-orders">Paid</span><span class="badge outline-badge-primary">QC Completed</span>';
                    } else {
                        $status = '<span class="badge outline-badge-primary">Paid</span>';
                    }
                } else if ($val['i_order_status_id'] == '1') {
                    if ($val['e_request_type'] == "Place Order") {
                        $status = '<span class="badge outline-badge-primary">New Order</span>';
                    } else if ($val['e_request_type'] == "Get A Quote") {
                        $status = '<span class="badge outline-badge-primary">New Quote</span>';
                    }
                } else {
                    $status = '<span class="badge outline-badge-primary">In-Process</span>';
                }
                $recordsData[$key][$index++] = $status;

                /* if($val['e_request_type'] == "Place Order") {
                  $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View">View </a>';
                  } elseif ($val['e_request_type'] == "Get A Quote") {
                  $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                  } */

                $total = 0;
                $action = '';
                if ($val['is_delete'] == '0') {
                    if ($val['is_cart_order'] == '1') {
                        $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                    } else {
                        if ($val['i_order_status_id'] == '7' && $auth_user->e_user_type == 'Admin') {
                            if ($val['is_monthly_payment_paid'] == '0') {
                                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                if ($val['e_request_type'] == "Place Order") {
                                    $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                                } elseif ($val['e_request_type'] == "Get A Quote") {
                                    $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                                }
                                $refund = OrderRefund::select(DB::raw('SUM(v_refund_amount) as refund_amount'))->where('i_order_id', $val['order_id'])->where('v_refund_status', 'succeeded')->groupBy('i_order_id')->first();
                                $order_transactions = OrderTransactions::where('i_order_id', $val['order_id'])->where('v_transaction_status', 'Approved')->orderBy('id', 'desc')->first();
                                $total = $val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0);

                                $action .= '<a class="dropdown-item refund_btn" data-id="' . $val['v_order_id'] . '" rel="' . $hashids->encode($val['order_id']) . '" data-price = "' . $total . '" href="#" data-toggle="modal" data-payment="' . ((isset($order_transactions) && !empty($order_transactions)) ? $order_transactions['v_payment_id'] : '' ) . '" data-refund="' . ((isset($refund) && !empty($refund)) ? $refund['refund_amount'] : 0 ) . '" data-target="#refund_payment" title="Refund"><i class="fa fa-exchange"></i> Refund </a>';
                                $action .= '</div></div></div>';
                            } else {
                                if ($val['e_request_type'] == "Place Order") {
                                    $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                                } elseif ($val['e_request_type'] == "Get A Quote") {
                                    $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                                }
                            }
                        } else {
                            if ($val['e_request_type'] == "Place Order") {
                                $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                            } elseif ($val['e_request_type'] == "Get A Quote") {
                                $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                            }
//$action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                        }
                    }
                } else {
                    $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Actions
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                    $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';

                    if ($auth_user->e_user_type == 'Admin') {
                        if ($val['e_request_type'] == "Place Order") {
                            $action .= '<a href="javascript:;" id="restore_record" rel="' . $hashids->encode($val['order_id']) . '" restore-url="' . ADMIN_URL . 'order/restore/' . $hashids->encode($val['order_id']) . '" class="dropdown-item" title="Restore"><i class="fa fa-repeat"></i> Restore </a>';
                        } elseif ($val['e_request_type'] == "Get A Quote") {
                            $action .= '<a href="javascript:;" id="restore_record" rel="' . $hashids->encode($val['order_id']) . '" restore-url="' . ADMIN_URL . 'quotations/restore/' . $hashids->encode($val['order_id']) . '" class="dropdown-item" title="Restore"><i class="fa fa-repeat"></i> Restore </a>';
                        }
                    }
                    $action .= '</div></div></div>';
                }
                $recordsData[$key][$index++] = $action;
            }
        }

        return $recordsData;
    }

    public function OrderMonthlyPayment(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $auth_user = Customers::where('id', $id)->first();
        $data = $request->all();
        $sortColumn = array('v_order_id', 'v_design_name', 'v_application', 'i_order_status_id', 'orders.updated_at');
        $totalOrdersAll = Orders::join('customers', 'orders.i_customer_id', '=', 'customers.id')->where('customers.e_allow_monthly_payment', '1')->where('customers.id', $auth_user->id)->where('e_request_type', 'Place Order')->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1')->get();
        $totalOrders = count($totalOrdersAll);
        $query = new Orders;

        $query = $query->with(['design_files', 'order_design_file', 'orders_sample_file', 'customer', 'order_status', 'designer' => function ($q) {
                $q = $q->select('id', 'v_username', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
            }, 'my_order_detail' => function ($q) {
                $q->with(['order_application']);
            }]);

        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->leftjoin('order_design_files', 'orders.id', '=', 'order_design_files.i_rel_id')/* ->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id') */;

        $query = $query->where('e_request_type', 'Place Order')->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
        $query = $query->where('i_customer_id', $auth_user->id);
//$query = $query->where('is_delete', '0');

        $query = $query->select('orders.reopen_remark', 'order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.updated_at as order_updated_at', 'v_order_id', 'sewout_price', 'i_customer_id', 'i_order_status_id', 'is_updated', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'orders.is_paid_order_reopend', 'orders.is_admin_cancelled_reopen', 'orders.v_designer_file', 'orders.v_designer_file_name', 'orders.e_allow_without_payment', 'orders.is_monthly_payment_paid', 'orders.is_add_in_billing', 'orders.e_upfront_payment', 'orders.update_order', 'orders.is_cart_order', 'd_total_price', 'orders.e_request_type', DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'));

        /* $sort_order = $data['order']['0']['dir'];
          $order_field = $sortColumn[$data['order']['0']['column']]; */

        /* if ($sort_order != '' && $order_field != '') {
          $query = $query->orderBy($order_field, $sort_order);
          } else { */
        $query = $query->orderBy('orders.is_updated_date', 'desc');
        /* } */
        $query = $query->groupBy('orders.id');
        $records = $query->paginate($totalOrders);
        $records = $records->toArray();

        $hashids = new Hashids();
        $order_options = $this->getOrderOption();
        $vector_order_options = $this->getVectorOrderOption();
        $recordsData = [];
        $order_id = '';
        $customer = Customers::where(['id' => $auth_user->id])->select('is_sewout')->first();
        foreach ($records['data'] as $key => $val) {
            $priceSetting = \App\Models\PriceSettings::where('i_application_id', $val['v_application'])->where('e_design_type', $val['e_design_type'])->where('e_status', '1')->first();
            if ($priceSetting) {
                $app_sewout_price = 0;
                if ($priceSetting['sewout_price'] != '') {
                    $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                    if (!empty($sewout_price_array) && isset($sewout_price_array[$auth_user->customer_level_id])) {
                        $app_sewout_price = $sewout_price_array[$auth_user->customer_level_id];
                    }
                }
//                                $app_sewout_price = $priceSetting['sewout_price'];
            } else {
                $app_sewout_price = 0;
            }

            $paymentReceived = 0;
            $user = $auth_user;
            if ($user->e_allow_monthly_payment == 1) {
                $transaction = orderTransactions::where('customer_id', $user->id)->whereRaw('json_contains(monthly_order_id, \'["' . $val['v_order_id'] . '"]\')')->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();
                if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > $auth_user->auto_allowed_date) {
                    $todayDate = date("Y-m-d");
//                                    $days = ($auth_user->auto_canceled_limit != null) ? $auth_user->auto_canceled_limit : date($date);
//                                    $nextPaymentDate = date("Y-m-d ", strtotime("+" . $days . " days", strtotime($user->next_payment_date)));

                    $date = "Y-m-" . DEFAULT_LIMIT;
                    $nextPaymentDate = ($auth_user->auto_canceled_limit != null) ? $auth_user->auto_canceled_limit : date($date, strtotime('+1 month'));
                    if ($todayDate >= $nextPaymentDate) {
                        $paymentReceived = 1;
                    }
                }
            }
            $orderDetail = [];
            if (isset($val['design_order_detail']) && $val['design_order_detail'] != '') {
                $orderDetail = json_decode($val['design_order_detail']);
                if (json_last_error() !== 0) {
                    $orderDetail[] = $val['design_order_detail'];
                }
            }
            $index = 0;
            $upload_class = 'hide';
            if ($val['is_updated'] == 1) {
                $upload_class = '';
            }
            $recordsData[$key][$index++] = '<span class="row-type"><span class="upload-dashboard-alert badge-danger ' . $upload_class . '" id="upload_noti_alert_' . $hashids->encode($val['v_order_id']) . '"></span><a class="dashboard_order_number" href="' . ADMIN_URL . 'orders/detail/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '">' . $val['v_order_id'] . '</a></span>';
            $designimg = "";
            $downloadimg = "";
            $Sample_file = "";
            $imageExtensions = ['jpg', 'jpeg', 'gif', 'png'];
            if ($val['is_cart_order'] == '1') {
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) {
                    $v_image = [];
                    if (isset($orderDetail['0']->design) && $orderDetail['0']->design != '') {
                        $v_image = json_decode($orderDetail['0']->design);
                        if (json_last_error() !== 0) {
                            $v_image[] = $orderDetail['0']->design;
                        }
                    }

                    if (isset($v_image) && !empty($v_image)):
                        if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $v_image['0'])):
                            $file_ext = strtolower(pathinfo($v_image['0'], PATHINFO_EXTENSION));
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($v_image['0'], 'design');
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])):
                                $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"> 
                                                            <img id = "image0" src = "' . $generate_url . '" width = "50px"/>
                                                            </a>';
                            else:
                                $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                            endif;
                        endif;
                    endif;
                }
            } else {
                $designs = [];
                $convert_designs = [];
                $resize_designs = [];

                $temp_file = [];
                $temp_name = [];
                $sample_files = [];
                $sample_files_status = [];
                if (isset($val['orders_sample_file']) && $val['orders_sample_file'] != '') {
                    foreach ($val['orders_sample_file'] as $key1 => $order_file) {
                        if (isset($order_file['v_designer_sample_file']) && $order_file['v_designer_sample_file'] != '') {
                            $sample_files_status = json_decode($order_file['v_designer_sample_file_status']);
                            $temp_file = json_decode($order_file['v_designer_sample_file']);
                            if (json_last_error() !== 0) {
                                $temp_file[] = $order_file['v_designer_sample_file'];
                                $sample_files_status[] = $order_file['v_designer_sample_file_status'];
                            }
                            foreach ($temp_file as $key2 => $value) {
                                if ($sample_files_status[$key2] == "1") {
                                    $sample_files[] = $value;
                                }
                            }
                        }
                    }
                }
                if (isset($sample_files) && empty($sample_files)) {
                    if ($val['v_design'] !== null && ($val['v_design'] != '')) {
                        $designs = json_decode($val['v_design']);
                        $resize_designs = json_decode($val['v_resize_design_file']);
                        $convert_designs = json_decode($val['v_design_converted_file']);
                        if (json_last_error() !== 0) {
                            $designs[] = $val['v_design'];
                            $resize_designs[] = $val['v_resize_design_file'];
                            $convert_designs[] = $val['v_design_converted_file'];
                        }
                    }
                }

                if (intval($val['v_order_id']) > LAST_ORDER) {
                    if (isset($designs) && !empty($designs)) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $designs['0'])) {
//$generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);

                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                if (empty($resize_designs)) {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                                } else {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                                }
                            } else {
                                if ($val['v_design_converted_file'] != '') {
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
//$generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                            if (in_array($file_ext, $imageExtensions)) {
                                $designimg .= '<a href = "#" class = "order-image-thumbnail-carousel" data-toggle = "modal" data-target = "#order-image-thumbnail-carousel-main" data-id = "' . $hashids->encode($val['v_order_id']) . '">
                                            <img id = "image0" src = "' . $generate_url . '" width = "50px"/>
                                            </a>';
                            } else {
                                $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                            }
                        }
                    } else if (isset($sample_files) && !empty($sample_files)) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $sample_files['0'])) {
                            $file_ext = strtolower(pathinfo($sample_files['0'], PATHINFO_EXTENSION));
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sample_files['0']);
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $designimg .= '<a href = "#" class = "order-image-thumbnail-carousel" data-toggle = "modal" data-target = "#order-image-thumbnail-carousel-main" data-id = "' . $hashids->encode($val['v_order_id']) . '">
                                            <img id = "image0" src = "' . $generate_url . '" width = "50px"/>
                                            </a>';
                            } else {
                                $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                            }
                        }
                    } else {
                        $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                    }
                } else {
                    if (isset($designs) && !empty($designs)) {
                        if (Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0']) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $designs['0'])) {
//$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0'];
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0'], 'exists');
                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
//$extension = end($explodeImage);
                            if ($val['v_order_id'] > LAST_OLD_ORDER) {
                                if (in_array($file_ext, $imageExtensions)) {
                                    $designimg .= '<a href = "#" class = "order-image-thumbnail-carousel" data-toggle = "modal" data-target = "#order-image-thumbnail-carousel-main" data-id = "' . $hashids->encode($val['v_order_id']) . '">
                                            <img id = "image0" src = "' . $generate_url . '" width = "50px"/>
                                            </a>';
                                } else {
                                    $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                                }
                            } else {
                                $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                            }
                        } else {
                            $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                        }
                    } else if (isset($sample_files) && !empty($sample_files)) {
                        $Sample_file = str_replace('sample_image_files/', '', $sample_files[0]);
                        if (Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Sample_file)) {
                            $file_ext = strtolower(pathinfo($Sample_file, PATHINFO_EXTENSION));
//$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $sample_files['0'];

                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file, 'sample_exists');
                            if ($val['v_order_id'] > LAST_OLD_ORDER) {
                                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                    $designimg .= '<a href = "#" class = "order-image-thumbnail-carousel" data-toggle = "modal" data-target = "#order-image-thumbnail-carousel-main" data-id = "' . $hashids->encode($val['v_order_id']) . '"><img id = "image0" src = "' . $generate_url . '" width = "50px"/>
                                            </a>';
                                } else {
                                    $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                                }
                            } else {
                                $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                            }
                        } else {
                            $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                        }
                    } else {
                        $designimg .= '<img id = "image0" src = "' . DEFAULT_IMAGE . '" width = "50px"/>';
                    }
                }
            }
            $recordsData[$key][$index++] = $designimg;
            $name = '';
            if ($val['is_cart_order'] == '1') :
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) :
                    $name = count($orderDetail) > 1 ? MULTIPLE_DESIGNS : $orderDetail[0]->design_name;
                endif;
            else:
                $name = $val['v_design_name'];
            endif;
            $recordsData[$key][$index++] = $name;
            $status = '';
            if ($val['is_delete'] == 1) {
                if ($val['e_request_type'] == 'Place Order') {
                    $status .= '<span class = "status new-order light-red">Order canceled</span>';
                } else if ($val['e_request_type'] == 'Get A Quote') {
                    $status .= '<span class = "status new-order light-red">Quote canceled</span>';
                }
            } else {
                if ($val['i_order_status_id'] == 1) {
                    if ($val['e_request_type'] == 'Place Order') {
                        $status .= '<span class = "status new-order light-blue">New order</span>';
                    } else if ($val['e_request_type'] == 'Get A Quote') {
                        $status .= '<span class = "status new-order light-blue">Quote requested</span>';
                    }
                } elseif ($val['i_order_status_id'] == 2 || $val['i_order_status_id'] == 3 || $val['i_order_status_id'] == 4 || $val['i_order_status_id'] == 5 || $val['i_order_status_id'] == 8 || $val['i_order_status_id'] == 10) {
                    if ($val['d_reopen_date'] != null && $val['reopen_remark'] != '') {
                        if ($val['i_order_status_id'] == 5 || $val['i_order_status_id'] == 8) {
                            $status .= '<span class = "status in-process light-yellow">Edit in-process</span>';
                        } else {
                            $status .= '<span class = "status in-process light-yellow">Edit requested</span>';
                        }
                    } else {
                        if ($val['e_request_type'] == 'Place Order') {
                            $status .= '<span class = "status in-process light-yellow">In-process</span>';
                        } else if ($val['e_request_type'] == 'Get A Quote') {
                            $status .= '<span class = "status in-process light-violet" style = "line-height: 19px;">Quote received</span>';
                        }
                    }
                } elseif ($val['i_order_status_id'] == 6) {
                    if ($val['is_admin_cancelled_reopen'] == 1) {
                        $status .= '<span class = "status cancelled light-red">Edit request canceled</span>';
                    } else {
                        $status .= '<span class = "status ready light-green">Ready</span>';
                    }
                } elseif ($val['i_order_status_id'] == 7) {
                    if ($val['is_admin_cancelled_reopen'] == 1) {
                        $status .= '<span class = "status cancelled light-red">Edit request canceled</span>';
                    } else {
                        if ($val['is_paid_order_reopend'] == 1) {
                            $status .= '<span class = "status paid light-shadow">Paid</span><br><span class = "status in-process light-yellow">Edit requested</span>';
                        } elseif ($val['is_paid_order_reopend'] == 2 || $val['is_paid_order_reopend'] == 3) {
                            $status .= '<span class = "status paid light-shadow">Paid</span><br><span class = "status in-process light-yellow">Edit in-process</span>';
                        } elseif ($val['is_paid_order_reopend'] == 0) {
                            $status .= '<span class = "status paid light-shadow">Paid</span>';
                        }
                    }
                }
            }
            $recordsData[$key][$index++] = $status;
            $v_order_id = $hashids->encode($val['v_order_id']);

            if ($val['is_cart_order'] == '1') {
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) {
                    if (count($orderDetail) == 1):
                        $digitizedFile = [];
                        $digitizedFileName = [];
                        $designOrder = getDesignRecord($orderDetail['0']->design_id);
                        if (isset($designOrder) && !empty($designOrder)) {
                            $designFile = json_decode($designOrder->digitized_file);
                            $designFileName = json_decode($designOrder->digitized_file_name);
                            $designStatus = json_decode($designOrder->digitized_file_status);
                            if (json_last_error() !== 0) {
                                $designFile[] = $designOrder->digitized_file;
                                $designFileName[] = $designOrder->digitized_file_name;
                                $designStatus[] = $designOrder->digitized_file_status;
                            }
                        }

                        if (isset($designFile) && !empty($designFile)) {
                            foreach ($designFile as $key5 => $value) {
                                if ($designStatus[$key5] == '1') {
                                    $digitizedFile[] = $value;
                                    $digitizedFileName[] = $designFileName[$key5];
                                }
                            }
                        }
                    endif;
                    if (isset($digitizedFile) && !empty($digitizedFile)):
                        if (count($digitizedFile) == 1):
                            if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $digitizedFile[0])):
                                $file_ext = strtolower(pathinfo($digitizedFile[0], PATHINFO_EXTENSION));
                                $filename = $digitizedFileName[0];
                                $download_url = SITE_URL . 'get-design-image/' . $digitizedFile[0] . '/' . $filename . '/' . $val['v_order_id'];
                                $downloadimg .= '<a href = "' . $download_url . '" download = "' . $download_url . ' " class = "action-detail download_update_file" data-id = "' . $hashids->encode($val['v_order_id']) . '">Download</a>';
                            endif;
                        else:
                            $downloadimg .= '<a href = "' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id = "' . $hashids->encode($val['v_order_id']) . '" class = " action-detail">Order details</a>';
                        endif;
                    endif;
                }
            } else {
                $temp_file = [];
                $temp_name = [];
                $Designer_files = [];
                $Designer_file_Names = [];
                $designer_file_Status = [];
                if (isset($val['order_design_file']) && $val['order_design_file'] != '') {
                    foreach ($val['order_design_file'] as $key1 => $order_file) {
                        if (isset($order_file['v_designer_file']) && $order_file['v_designer_file'] != '') {
                            $designer_file_Status = json_decode($order_file['v_designer_file_status']);
                            $temp_name = json_decode($order_file['v_designer_file_name']);
                            $temp_file = json_decode($order_file['v_designer_file']);
                            if (json_last_error() !== 0) {
                                $temp_file[] = $order_file['v_designer_file'];
                                $temp_name[] = $order_file['v_designer_file_name'];
                                $designer_file_Status[] = $order_file['v_designer_file_status'];
                            }
                            foreach ($temp_file as $key3 => $value) {
                                if ($designer_file_Status[$key3] == "1") {
                                    $Designer_files[] = $value;
                                    $Designer_file_Names[] = $temp_name[$key3];
                                }
                            }
                        }
                    }
                }
                if (isset($Designer_files) && !empty($Designer_files)) {
                    if (intval($val['v_order_id']) > LAST_ORDER) {
                        if (count($Designer_files) == 1) {
                            if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_files[0])) {
                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_files[0];
                                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                $downloadimg .= '<a href = "' . $download_url . '" download = "' . $download_url . ' " class = "action-detail download_update_file" data-id = "' . $hashids->encode($val['v_order_id']) . '" >Download</a>';
                            }
                        } else {
                            $downloadimg .= ' <button class = "dropdown-toggle zip-btn action-detail order-download-button" id =   "dropdownzipfile" data-toggle = "dropdown" aria-haspopup = "true" aria-expanded = "false">
                                                    Download
                                                    </button><div class = "dropdown-menu dropdown-menu-left" aria-labelledby = "dropdownzipfile">';
                            foreach ($Designer_files as $index3 => $Designer_file) {
                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
                                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_file)) {
                                    $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                                    if ($file_size >= 1048576) {
                                        $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                    } else {
                                        $file_size = number_format($file_size / 1024, 2) . ' KB';
                                    }
                                    $downloadimg .= '<a class = "dropdown-item download_update_file" href = "' . $download_url . '" download = "' . $download_url . '" data-id = "' . $hashids->encode($val['v_order_id']) . ' ">' . ($index3 + 1) . '. ' . $Designer_file_Names[$index3] . '(  ' . $file_size . ')</a>';
                                }
                            }
                            $downloadimg .= '</div>';
                        }
                    } else {
                        if (count($Designer_files) == 1) {
                            $Designer_file = str_replace('designer_files/', '', $Designer_files[0]);
                            $str = explode("/", $Designer_file);
                            if (count($str) > 1) {
                                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_files[0])) {
                                    $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_files[0];
                                    $download_url = SITE_URL . 'get-image-ready- file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                    $downloadimg .= '<a href = "' . $download_url . '" download = "' . $download_url . ' " class = "action-detail download_update_file" data-id = "' . $hashids->encode($val['v_order_id']) . '">Download< / a > ';
                                }
                            } else {
                                if (Storage::disk('s3 ')->exists(DESIGNER_FILES_EXIST_PATH . '/ ' . $Designer_file)) {
                                    $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_files[0];
                                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[0];

                                    $downloadimg .= '<a href = "' . $download_url . '" download = "' . $download_url . ' " class = "action-detail download_update_file" data-id = "' . $hashids->encode($val['v_order_id']) . '">Download< / a> ';
                                }
                            }
                        } else {
                            $downloadimg .= '  <button class = "dropdown-toggle zip-btn action-detail order-download-button" id = "dropdownzipfile" data-toggle = "dropdown" aria-haspopup = "true" aria-expanded = "false">Download</button><div class = "dropdown-menu dropdown-menu-left" aria-labelledby = "dropdownzipfile">';
                            foreach ($Designer_files as $index3 => $Designer_file) {
                                $str = explode("/", $Designer_file);
                                if (count($str) > 2) {
                                    $Designer_file = $Designer_file;
                                } else {
                                    $Designer_file = str_replace('designer_files/', '', $Designer_file);
                                }

                                if (Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_file)) {
                                    if (count($str) > 2) {
                                        $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                                        $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                    } else {
                                        $file_size = Storage::disk('s3')->size(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file);
                                        $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                    }
                                    if ($file_size >= 1048576) {
                                        $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                    } else {
                                        $file_size = number_format($file_size / 1024, 2) . ' KB';
                                    }
                                    $downloadimg .= '<a class = "dropdown-item download_update_file" href = "' . $download_url . '" download = "' . $download_url . '" data-id = "' . $hashids->encode($val['v_order_id']) . '">' . ($index3 + 1) . '.  ' . $Designer_file_Names[$index3] . '(' . $file_size . ')</a>';
                                }
                            }
                            $downloadimg .= '</div>';
                        }
                    }
                }
            }
            $action = '<td class = "text-center">';
            $action .= $val['d_total_price'];
            $action .= '</td>';
            $recordsData[$key][$index++] = $action;
// $recordsData[$key][$index++] = '<td><a href = "' . SITE_URL . 'order/payment-method/' . $hashids->encode($val['v_order_id']) . '" data-toggle = "modal" id = "pay_now_' . $hashids->encode($val['v_order_id']) . '" class = "action-detail pay-now pay-monthly-payment">Pay now</a></td>';
        }
        $return_data['data'] = $recordsData;
        $return_data['recordsTotal'] = $records['total'];
        $return_data['recordsFiltered'] = $records['total'];
        return $return_data;
    }

    public function anyEdit(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $current_user = auth()->guard('admin')->user();
        $inputs = $request->all();
        $record = Customers::find($id);

        if ($record) {
            if ($inputs) {
                $validator = Validator::make($request->all(), array(
                            "v_email" => 'required|unique:customers,v_email,' . $id . ',id,deleted_at,NULL'));

                $attributeNames = array(
                    'v_email' => 'Email',
                );
                $validator->setAttributeNames($attributeNames);
                if ($validator->fails()) {
                    /* if ($request->ajax()) {
                      $result['success'] = 'valid_error';
                      $result['errors'] = $validator->getMessageBag()->toArray();
                      return $result;
                      } else {
                      return redirect()->back()->withErrors($validator)->withInput($request->input());
                      } */
                    return $validator->errors();
                } else {
                    $status = '0';
                    if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                        $status = '1';
                    }
                    $record->v_email = trim($inputs['v_email']);
                    $record->v_firstname = trim($inputs['firstname']);
                    $record->v_lastname = trim($inputs['lastname']);
                    $record->v_phone = $inputs['phone'];
                    $record->v_address_line_1 = trim($inputs['v_address_line_1']) != '' ? $inputs['v_address_line_1'] . '$$' : '$$';
                    $record->v_address_line_1 .= (isset($inputs['v_address_line_2']) && trim($inputs['v_address_line_2'])) != '' ? $data['v_address_line_2'] . '$$' : '$$';
                    $record->v_address_line_1 .= trim($inputs['v_address_city']) != '' ? $inputs['v_address_city'] . '$$' : '$$';
                    $record->v_address_line_1 .= trim($inputs['v_address_state']) != '' ? $inputs['v_address_state'] . '$$' : '$$';
                    $record->v_address_line_1 .= trim($inputs['v_address_zipcode']) != '' ? $inputs['v_address_zipcode'] . '$$' : '$$';
                    $record->v_city = trim($inputs['v_address_city']) != '' ? $inputs['v_address_city'] : '';
                    $record->v_company_name = trim($inputs['v_company_name']) != '' ? $inputs['v_company_name'] : null;
                    $record->v_comp_phone = trim($inputs['v_comp_phone']) != '' ? $inputs['v_comp_phone'] : null;
                    $record->v_comp_email = trim($inputs['v_comp_email']) != '' ? $inputs['v_comp_email'] : null;
                    $record->e_status = $status;

                    if ($inputs['password'] != "" && $inputs['cpassword'] != "" && $inputs['password'] == $inputs['cpassword']) {
                        $record->password = Hash::make($inputs['password']);
                    }
                    if ($record->save()) {
                        Session::flash('success-message', 'Customer updated');
                        return '';
                    }
                }
            } else {

                return View('admin.customers.edit', array('record' => $record, 'title' => 'Edit Customer', 'id' => $hashids->encode($record->id)));
            }
        }

        return redirect(ADMIN_URL . 'customers');
    }

    public function getInvoiceListAjax(Request $request, $id = '', $invoice = '') {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('v_invoice_id', 'v_order_id', DB::raw('(d_total_price + (CASE WHEN d_additional_cost != null THEN d_additional_cost ELSE 0 END) - (CASE WHEN d_discount_amount != null THEN d_discount_amount ELSE 0 END))'));
        $query = new Orders;
        $query = $query->where('i_customer_id', $id)->whereNotNull('v_invoice_id')->where('e_request_type', 'Place Order')->where('is_delete', '0');
        $query = $query->select('id', 'v_invoice_id', 'v_invoice_count', 'v_order_id', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(d_additional_cost IS NULL, 0, d_additional_cost)) - (IF(d_discount_amount IS NULL, 0, d_discount_amount))" . ') as total_cost'));

        if ($invoice != '') {
            $query = $query->where('v_invoice_id', 'INV-' . trim($invoice));
        }
        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('v_invoice_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere(DB::raw('d_total_price + (IF(d_additional_cost IS NULL, 0, d_additional_cost)) - (IF(d_discount_amount IS NULL, 0, d_discount_amount))'), 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['invoice_id']) && $data['invoice_id'] != '') {
            $query = $query->where('v_invoice_id', 'LIKE', '%' . $data['invoice_id'] . '%');
        }

        if (isset($data['order_id']) && $data['order_id'] != '') {
            $query = $query->Where('v_order_id', 'LIKE', '%' . $data['order_id'] . '%');
        }

        if (isset($data['total_amount']) && $data['total_amount'] != '') {
            $query = $query->Where(DB::raw('d_total_price + (IF(d_additional_cost IS NULL, 0, d_additional_cost)) - (IF(d_discount_amount IS NULL, 0, d_discount_amount))'), 'LIKE', '%' . $data['total_amount'] . '%');
        }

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
        $arrRecords = $records->toArray();
        $data = array();
        foreach ($arrRecords['data'] as $key => $val) {
            $index = 0;
//$name = $val['v_firstname'] . " " . $val['v_lastname'];
//$chk_box = '<input type="checkbox" name="id[]" value="'.$val['id'].'" class="delete_'.$val['id'].'">';
//$data[$key][$index++] = $chk_box;
            $data[$key][$index++] = $val['v_invoice_id'];
            $data[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['id']) . '">' . $val['v_order_id'] . '</a></span>';
            $data[$key][$index++] = $val['total_cost'];
            $invoice_class = 'hide';
            if ($val['v_invoice_count'] > 0) {
                $invoice_class = '';
            }
            $action = '';
            $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Actions
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
            $action .= '<a class="dropdown-item" rel="" href="' . ADMIN_URL . 'single-invoice/' . $hashids->encode($val['v_order_id']) . '/download" title="Download"><i class="fa fa-download"></i> Download </a>';

            $action .= '<a class="dropdown-item mail_pdf" data-url="' . ADMIN_URL . 'single-invoice/' . $hashids->encode($val['v_order_id']) . '/email" data-id="' . $hashids->encode($val['v_order_id']) . '" rel="" href="javascript:void(0);" title="Edit" ><i class="fa fa-envelope"></i> Send Invoice <span class="badge badge-danger ' . $invoice_class . '" id="invoice_' . $hashids->encode($val['v_order_id']) . '">' . $val['v_invoice_count'] . '</span> </a>';
            $action .= '</div></div></div>';
            /* $action = '<a class="btn btn-sm btn-outline-primary mb-1 mr-2" rel="" href="'.ADMIN_URL.'single-invoice/'.$hashids->encode($val['v_order_id']).'/download" title="Download"><i class="fa fa-download"></i> Download </a>';
              $action .= '<a class="btn btn-sm btn-outline-primary mb-1 mr-2 mail_pdf" data-url="'.ADMIN_URL.'single-invoice/'.$hashids->encode($val['v_order_id']).'/email" data-id="'.$hashids->encode($val['v_order_id']).'" rel="" href="javascript:void(0);" title="Edit" ><i class="fa fa-envelope"></i> Send Email</a> '.'<span class="badge badge-danger '.$invoice_class.'" id="invoice_'.$hashids->encode($val['v_order_id']).'">'.$val['v_invoice_count'].'</span>'; */
            $data[$key][$index++] = $action;
        }
//$record = Orders::select('v_invoice_id',DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(d_additional_cost IS NULL, 0, d_additional_cost)) - (IF(d_discount_amount IS NULL, 0, d_discount_amount))" . ') as total_cost'))->where('i_customer_id',$id)->whereNotNull('v_invoice_id')->where('is_delete', '0')->get();
        /* echo "<pre>";
          print_r($record);
          die(); */
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrRecords['total'];
        $return_data['recordsFiltered'] = $arrRecords['total'];
        $return_data['data_array'] = $arrRecords['data'];
        return $return_data;
    }

    public function getMonthlyInvoiceListAjax(Request $request, $id = '', $invoice = '') {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('', 'monthly_duration', 'created_at', '', 'monthly_payment_invoice.amount', 'payment_status', '', '');

        $query = new MonthlyPaymentInvoice;
        if ($invoice != '') {
            $query = $query->where('invoice_no', 'INV-' . trim($invoice));
        }
        $query = $query->join('customers', 'customers.id', 'monthly_payment_invoice.customer_id');
        $query = $query->where('customers.id', $id);
        $query = $query->select('monthly_payment_invoice.*', 'customers.v_cust_id', 'customers.payment_duration');
//$customers = MonthlyPaymentInvoice::join('customers', 'customers.id', 'monthly_payment_invoice.customer_id')->where('customers.id', $id)->get();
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
            $query = $query->orderBy('monthly_payment_invoice.created_at', 'desc');
        }

        $records = $query->paginate($rec_per_page);
        $arrRecords = $records->toArray();
        $data = array();
        foreach ($arrRecords['data'] as $key => $val) {
            $index = 0;
            if ($val['monthly_duration'] == "monthly") {
                $date = date("M-Y", strtotime("-1 months", strtotime($val['payment_date'])));
            } else if ($val['monthly_duration'] == "weekly") {
                $date = date("m/d/Y", strtotime("-1 week", strtotime($val['payment_date']))) . ' - ' . date("m/d/Y", strtotime($val['payment_date']));
            }
            $data[$key][$index++] = isset($date) ? $date : '';
            $data[$key][$index++] = $val['monthly_duration'];
            $data[$key][$index++] = date("m/d/Y", strtotime($val['created_at']));
            $data[$key][$index++] = $val['payment_id'];
            $data[$key][$index++] = '$' . $val['amount'];
            $data[$key][$index++] = $val['payment_status'];
            $invoice_generate_url = '';
            if ($val['invoice_url'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $val['invoice_url'])) {
                $invoice_generate_url = \App\Http\Controllers\AuthenticateController::getURI($val['invoice_url'], 'monthly');
            }
            $data[$key][$index++] = $val['invoice_url'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $val['invoice_url']) ? '<a href="' . SITE_URL . 'get-pdf/' . $val['invoice_url'] . '/' . $val['invoice_no'] . '.pdf">' . $val['invoice_no'] . '.pdf</a>' : '';

            $generate_url = '';
            if ($val['refund_invoice'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $val['refund_invoice'])) {
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($val['refund_invoice'], 'monthly');
            }
            $data[$key][$index++] = $val['refund_invoice'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $val['refund_invoice']) ? '<a href="' . SITE_URL . 'get-pdf/' . $val['refund_invoice'] . '/' . 'refund_' . $val['invoice_no'] . '.pdf">' . 'refund_' . $val['invoice_no'] . '.pdf</a>' : '';
            $action = '';
            if ($val['invoice_url'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $val['invoice_url'])) {
                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                $action .= '<a class="dropdown-item" rel="" href="' . $invoice_generate_url . '" title="View" target="_blank"><i class="fa fa-eye"></i> View </a>';

                $action .= '<a class="dropdown-item refund_monthly_payment" href="javascript:void(0);" data-id="' . $hashids->encode($val['id']) . '" data title="Refund" data-toggle="modal"><i class="fa fa-exchange"></i> Refund </a>';
                $action .= '</div></div></div>';

                /* $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" href="'.$generate_url.'" title="View" target="_blank"><i class="fa fa-eye"></i> View </a>';

                  $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" href="javascript:void(0);" title="Refund"><i class="fa fa-exchange"></i> Refund </a>'; */
            }
            $data[$key][$index++] = $action;
        }

        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrRecords['total'];
        $return_data['recordsFiltered'] = $arrRecords['total'];
        $return_data['data_array'] = $arrRecords['data'];
        return $return_data;
    }

    public function getMonthlyInvoiceOrder($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $auth_user = auth()->guard('admin')->user();
        $invoice = MonthlyPaymentInvoice::where('id', $id)->first();
        if (isset($invoice) && !empty($invoice)) {
            $orderIds = json_decode($invoice->order_id);
            $html = '';
            $html .= '<option value = "" disabled>Select OrderId</option>';
            foreach ($orderIds as $key => $value) {
                $html .= '<option value = "' . $hashids->encode($value) . '">' . $value . '</option>';
            }

            return $html;
        }
        return 'FALSE';
    }

    public function getInvoiceOrderPrice($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $auth_user = auth()->guard('admin')->user();
        $order = Orders::where('v_order_id', $id)->first();
        $orderTotal = 0;
        if (isset($order) && !empty($order)) {
            $needToPay = $order->d_total_price + ($order->is_sewout == 1 ? $order->sewout_price : 0) + ($order->d_additional_cost !== null ? $order->d_additional_cost : 0) - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
            $paidAmount = $order->getPaidAmount();
            $orderTotal = ($needToPay - $paidAmount);
            return $orderTotal;
        }
        return 'FALSE';
    }

    public function refundMonthlyPayment($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $invoice = MonthlyPaymentInvoice::where('id', $id)->first();
        $orderIds = [];
        $orderPrice = 0;
        if (isset($data) && !empty($data)) {
            $orderId = $hashids->decode($data['orderId'])[0];
            $order = Orders::with(['order_detail'])->where('v_order_id', $orderId)->first();
            $turnaround = OrderTurnaround::where('id', $order->order_detail->v_turnaround)->first();
            $orderIds = (array) json_decode($invoice->order_id);
            $index = array_search($orderId, $orderIds);
            $orderLogs = (array) json_decode($invoice->order_logs);

            if (isset($invoice) && !empty($invoice)) {
                if ($invoice->payment_id != '') {
                    require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
                    $secretKey = getStripeKey('secret');
                    \Stripe\Stripe::setApiKey($secretKey);

                    try {
                        $response = \Stripe\Refund::create([
                                    'amount' => ($data['price'] * 100),
                                    'payment_intent' => $invoice->payment_id,
                        ]);

                        if ($response) {
                            $refund = new OrderRefund();
                            $refund->i_order_id = $order['id'];
                            $refund->e_order_type = $order['request_type'];
                            $refund->v_refund_id = $response->id;
                            $refund->v_refund_amount = ($response->amount / 100);
                            $refund->v_refund_currency = $response->currency;
                            $refund->v_refund_status = $response->status;
                            $refund->e_payment_method = "Stripe";
                            $refund->is_monthly_paid = '1';
                            $refund->comment = $data['comment'];
                            $refund->created_at = Carbon::now();

                            if ($refund->save()) {
                                $needToPay = $order->d_total_price + ($order->is_sewout == 1 ? $order->sewout_price : 0) + ($order->d_additional_cost !== null ? $order->d_additional_cost : 0) - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
                                $paidAmount = $order->getPaidAmount();
                                $orderPrice = ($needToPay - $paidAmount);
                                if ($refund->v_refund_amount == $orderPrice) {
                                    unset($orderIds[$index]);
                                    unset($orderLogs[$index]);
                                    $invoice->order_id = json_encode(array_values($orderIds));
                                    $invoice->order_logs = json_encode(array_values($orderLogs));
                                }

                                $orders = [];
                                if (isset($orderIds) && !empty($orderIds) && count($orderIds) > 0) {
                                    $orders = Orders::with(['order_detail'])->whereIn('v_order_id', $orderIds)->get();
                                    $customer = Customers::where('id', $invoice->customer_id)->first();
                                    $orderTotal = $invoice->amount - $refund->v_refund_amount;
                                    $refund_amt = 0;
                                    if ($refund->v_refund_amount != $orderPrice) {
                                        $refund_amt = $refund->v_refund_amount;
                                    }
                                    $orderTransaction = OrderTransactions::where('v_payment_id', $invoice->payment_id)->first();
                                    $order_option = $this->getOrderOption();
                                    $invoiceId = $invoice->invoice_no;
                                    $intent = \Stripe\PaymentIntent::retrieve($invoice->payment_id);
                                    $orderTransaction->last4 = $intent->charges->data[0]->payment_method_details->card->last4;
                                    $orderTransaction->brand = $intent->charges->data[0]->payment_method_details->card->brand;
                                    $pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';

                                    view()->share(['meta_title' => 'Monthly invoice', 'request_for' => 'Monthly invoice', 'record' => $orders, "customer" => $customer, 'paidAmount' => $orderTotal, 'orderTransaction' => $orderTransaction, 'order_option' => $order_option, 'invoiceId' => $invoiceId, 'refund_amt' => $refund_amt]);
                                    $pdf = PDF::loadView('monthly_invoice', [$orders, $orderTransaction, $orderTotal, $customer, $order_option, $invoiceId, $refund_amt]);

                                    file_put_contents(storage_path() . '/app/' . $pdfName, $pdf->output());
                                    $publics3 = $this->getPublicS3Client();
                                    $publicbucket = $this->getPublicS3Bucket();
                                    $year = date('Y');
                                    $month = date('m');
                                    $filePath = MONTHLY_INVOICE_PATH . '/' . $year . '/' . $month . '/' . $pdfName;
                                    $files_name = $year . '/' . $month . '/' . $pdfName;
                                    $request_status = $publics3->putObject([
                                        'Bucket' => $publicbucket,
                                        'Key' => $filePath,
                                        'SourceFile' => storage_path() . '/app/' . $pdfName,
                                        'ContentType' => 'application/pdf',
                                        'ACL' => PUBLIC_ACL_VISIBILITY,
                                        'CacheControl' => CACHE_CONTROL,
                                    ]);

                                    $invoice->refund_invoice = $files_name;

                                    if ($invoice->save()) {
                                        $order_notification = OrderNotifications::find(17);
                                        if (!empty($order_notification) && $order_notification->is_active == 1) {
                                            $notificationData = [];
                                            $notificationData['i_order_id'] = $order->id;
                                            $notificationData['e_msg_sent_to'] = 'Customer';
                                            $notificationData['i_user_id'] = $order->i_customer_id;
                                            $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                                            $this->saveNotifications($notificationData);
                                        }

                                        $orderLog = [];
                                        $orderLog['i_order_id'] = $order->id;
                                        $orderLog['v_message'] = 'Refunded';
                                        $orderLog['e_user_type'] = 'Customer';
                                        $orderLog['user_id'] = $order->i_customer_id;
                                        $orderLog['show_user_type'] = ['Admin' => ''];
                                        $orderLog['v_file'] = $files_name;
                                        $orderLog['v_file_name'] = 'refund_' . $invoiceId . '.pdf';
                                        $this->saveOrderLog($orderLog);

                                        $designs = [];
                                        $resize_designs = [];
                                        $convert_designs = [];
                                        if ($order->order_detail->v_design !== null && $order->order_detail->v_design != '') {
                                            $designs = json_decode($order->order_detail->v_design);
                                            $resize_designs = json_decode($order->order_detail->v_resize_design_file);
                                            $convert_designs = json_decode($order->order_detail->v_design_converted_file);
                                            if (json_last_error() !== 0) {
                                                $designs[] = $order->order_detail->v_design;
                                                $resize_designs[] = $order->order_detail->v_resize_design_file;
                                                $convert_designs[] = $order->order_detail->v_design_converted_file;
                                            }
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
                                        $siteSettings = \App\Models\SiteSettings::first();
                                        if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                                            $mgClient = $this->getMailgunClient();
                                            $domain = $this->getMailgunDomain();
                                            $recipient = $customer->v_email;
                                            $recipient_cc = $customer->v_cc_email;
                                            $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                            $result = $mgClient->messages()->send($domain, array(
                                                'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                                'to' => $recipient,
                                                'cc' => $recipient_cc,
                                                'subject' => 'Order refund #' . $order->v_order_id,
                                                'o:testmode' => $mode,
                                                'template' => ORDER_REFUND,
                                                'v:USERNAME' => $customer->v_firstname,
                                                'v:ORDER_ID' => (string) $order->v_order_id,
                                                'v:ORDER_NAME' => $order->order_detail->v_design_name,
                                                'v:IMAGE_LINK' => (string) $generate_url,
                                                'v:TURNAROUND' => (string) $turnaround->text,
                                                'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                                                'v:TOTAL_PRICE' => '$' . $order->d_total_price,
                                                'v:REFUND_AMOUNT' => '$' . $refund->v_refund_amount,
                                                'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                                            ));
                                        }
                                    }
                                }
                                return 'TRUE';
                            } else {
                                return 'FALSE';
                            }
                        } else {
                            return 'FALSE';
                        }
                    } catch (\Stripe\Exception\CardException $e) {
                        $errorMessage = $e->getError()->message;
                    } catch (\Stripe\Exception\RateLimitException $e) {
                        $errorMessage = $e->getError()->message;
                    } catch (\Stripe\Exception\InvalidRequestException $e) {
                        $errorMessage = $e->getError()->message;
                    } catch (\Stripe\Exception\AuthenticationException $e) {
                        $errorMessage = $e->getError()->message;
                    } catch (\Stripe\Exception\ApiConnectionException $e) {
                        $errorMessage = $e->getError()->message;
                    } catch (\Stripe\Exception\ApiErrorException $e) {
                        $errorMessage = $e->getError()->message;
                    } catch (Exception $e) {
                        $errorMessage = $e->getMessage();
                    }

                    if ($errorMessage != '') {
                        return $errorMessage;
                    }
                }
            }
        }
    }

    public function getGroupInvoiceListAjax(Request $request, $id = '') {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('v_invoice_id');
        $query = new OrderReport;
        $query = $query->where('v_cust_id', $id);
        $query = $query->select('*');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('invoice_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_total_amount', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['invoice_id']) && $data['invoice_id'] != '') {
            $query = $query->where('invoice_id', 'LIKE', '%' . $data['invoice_id'] . '%');
        }

        if (isset($data['total_amount']) && $data['total_amount'] != '') {
            $query = $query->Where('v_total_amount', 'LIKE', '%' . $data['total_amount'] . '%');
        }

        $rec_per_page = REC_PER_PAGE;
        if (isset($data['length'])) {
            if ($data['length'] == '-1') {
                $rec_per_page = '';
            } else {
                $rec_per_page = $data['length'];
            }
        }

        /* $sort_order = $data['order']['0']['dir'];
          $order_field = $sortColumn[$data['order']['0']['column']];
          if ($sort_order != '' && $order_field != '') {
          $query = $query->orderBy($order_field, $sort_order);
          } else {
          $query = $query->orderBy('id', 'desc');
          } */

        $records = $query->paginate($rec_per_page);
        $arrRecords = $records->toArray();
        $data = array();
        $total = 0;
        foreach ($arrRecords['data'] as $key => $val) {
            $index = 0;
            $total = 0;
            $report = $this->invoiceGroupDetails((object) $val);
//$name = $val['v_firstname'] . " " . $val['v_lastname'];
//$chk_box = '<input type="checkbox" name="id[]" value="'.$val['id'].'" class="delete_'.$val['id'].'">';
//$data[$key][$index++] = $chk_box;
            $data[$key][$index++] = $val['invoice_id'];
            foreach ($report['record'] as $key2 => $value) {
                $total = $total + $value['d_total_price'] - $value['d_discount_amount'] + (($value['is_sewout'] == 1) ? $value['sewout_price'] : 0);
            }
            $data[$key] [$index++] = "$" . $total;
            $invoice_class = 'hide';
            if ($val['v_invoice_count'] > 0) {
                $invoice_class = '';
            }
            $action = '';
            $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Actions
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
            $action .= '<a class="dropdown-item" rel="" href="' . ADMIN_URL . 'group-invoice/' . $hashids->encode($val['id']) . '/download" title="Download"><i class="fa fa-download"></i> Download </a>';

            $action .= '<a class="dropdown-item mail_pdf" data-url="' . ADMIN_URL . 'group-invoice/' . $hashids->encode($val['id']) . '/email" data-id="' . $hashids->encode($val['id']) . '" rel="" href="javascript:void(0);" title="Send Email" ><i class="fa fa-envelope"></i> Send Invoice <span class="badge badge-danger ' . $invoice_class . '" id="invoice_' . $hashids->encode($val['id']) . '">' . $val['v_invoice_count'] . '</span> </a>';
            $action .= '</div></div></div>';
            /* $action = '<a class="btn btn-sm btn-outline-primary mb-1 mr-2" rel="" href="'.ADMIN_URL.'group-invoice/'.$hashids->encode($val['id']).'/download" title="Download"><i class="fa fa-download"></i> Download </a>';
              $action .= '<a class="btn btn-sm btn-outline-primary mb-1 mr-2 mail_pdf" data-url="'.ADMIN_URL.'group-invoice/'.$hashids->encode($val['id']).'/email" data-id="'.$hashids->encode($val['id']).'" rel="" href="javascript:void(0);" title="Send Email" ><i class="fa fa-envelope"></i> Send Email </a>'.'<span class="badge badge-danger '.$invoice_class.'" id="invoice_'.$hashids->encode($val['id']).'">'.$val['v_invoice_count'].'</span>'; */
            $data[$key][$index++] = $action;
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrRecords['total'];
        $return_data['recordsFiltered'] = $arrRecords['total'];
        $return_data['data_array'] = $arrRecords['data'];
        return $return_data;
    }

    public function invoiceIndividual($order_id, $download = '') {
        $hashids = new Hashids();
        $id = $hashids->decode($order_id);
        $siteSettings = SiteSettings::first();
        if (!empty($id)) {
            $order_id = $hashids->decode($order_id)[0];
            $record = Orders::with(['customer', 'order_detail', 'order_payment_transaction', 'order_refund_transaction'])->where('v_order_id', $order_id)->first();
            $payment = [];
            if ($record['order_payment_transaction'] != '') {
                require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
                $secretKey = getStripeKey('secret');
                \Stripe\Stripe::setApiKey($secretKey);
                $paidAmount = 0;
                foreach ($record['order_payment_transaction'] as $key => $value) {

                    $paidAmount += $value->v_transaction_amount;
                    if (strtolower($value['e_payment_method']) == 'stripe') {
                        $payment[] = \Stripe\PaymentMethod::retrieve($value['payment_method_id']);
                    }
                }
            }

            if ($download == 'download' || $download == 'print') {
                view()->share(['meta_title' => 'Invoice Individual Details', 'download' => $download, 'request_for' => 'Invoice Individual Details', 'record' => $record, 'payment' => $payment, 'paidAmount' => $paidAmount, 'order_id' => $hashids->encode($record['v_order_id'])]);
                $pdf = PDF::loadView('invoice', [$record, $payment, $paidAmount, $hashids->encode($record['v_order_id']), $download]);
//$pdf = PDF::loadView('invoice');
//return $pdf->stream();  // view pdf
                ob_end_clean();
                return $pdf->download($record['v_invoice_id'] . '.pdf'); //download pdf
            } elseif ($download == 'email') {
                view()->share(['meta_title' => 'Invoice Individual Details', 'download' => $download, 'request_for' => 'Invoice Individual Details', 'record' => $record, 'payment' => $payment, 'paidAmount' => $paidAmount, 'order_id' => $hashids->encode($record['v_order_id'])]);
                $pdf = PDF::loadView('invoice', [$record, $payment, $paidAmount, $hashids->encode($record['v_order_id']), $download]);

                $old_designs = [];
                $resize_designs = [];
                if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                    $old_designs = json_decode($record->order_detail->v_design);
                    $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                    if (json_last_error() !== 0) {
                        $old_designs[] = $record->order_detail->v_design;
                        $resize_designs[] = $record->order_detail->v_resize_design_file;
                    }
                }
                $generate_url = '';
                if (isset($old_designs) && !empty($old_designs)) {
                    if (intval($record->v_order_id) > LAST_ORDER) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $old_designs['0'])) {
                            $file_ext = strtolower(pathinfo($old_designs['0'], PATHINFO_EXTENSION));
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                if (empty($resize_designs)) {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($old_designs['0']);
                                } else {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                                }
                            } else {
                                $generate_url = DEFAULT_IMAGE;
                            }
                        } else {
                            $generate_url = DEFAULT_IMAGE;
                        }
                    } else {
                        if (Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $old_designs['0'])) {
                            $file_ext = strtolower(pathinfo($old_designs['0'], PATHINFO_EXTENSION));
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($old_designs['0'], 'exists');
                            } else {
                                $generate_url = DEFAULT_IMAGE;
                            }
                        } else {
                            $generate_url = DEFAULT_IMAGE;
                        }
                    }
                }

                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $record['customer']['v_email'];
//                                    $cc = $record['customer']['v_email'];
                    $recipient_cc = $record['customer']['v_cc_email'];
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    file_put_contents(storage_path() . '/app/' . $record['v_invoice_id'] . '.pdf', $pdf->output());
                    $total_price = (($record->d_total_price + ((isset($record->d_additional_cost) && $record->d_additional_cost != '' ) ? $record->d_additional_cost : 0)) - ((isset($record->d_discount_amount) && $record->d_discount_amount != '' ) ? $record->d_discount_amount : 0));
                    $result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Invoice for order #' . $record['v_order_id'],
                        'o:testmode' => $mode,
                        'template' => ORDER_SINGLE_INVOICE_SEND,
                        'v:USERNAME' => $record['customer']['v_firstname'],
                        'v:ORDER_ID' => (string) $record['v_order_id'],
                        'v:ORDER_NAME' => $record['order_detail']['v_design_name'],
                        'v:IMAGE_LINK' => (string) $generate_url,
                        'v:TURNAROUND' => isset($record['order_detail']['order_turnaround']['text']) ? (string) $record['order_detail']['order_turnaround']['text'] : '',
                        'v:DESIGN_TYPE' => $record['order_detail']['e_design_type'],
                        'v:SEWOUT_PRICE' => (string) $record['sewout_price'],
                        'v:ORDER_PRICE' => (string) $record['d_total_price'],
                        'v:TOTAL_PRICE' => '$' . ($total_price),
                        'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($record['v_order_id']),
                        'v:INVOICE_LINK' => SITE_URL . 'invoice/' . $hashids->encode($record['v_order_id']),
                        'attachment' => array(
                            array(
                                'filePath' => storage_path() . '/app/' . $record['v_invoice_id'] . '.pdf',
                                'filename' => $record['v_invoice_id'] . '.pdf',
                            )
                        )
                    ));
                }
                if ($result) {
                    unlink(storage_path() . '/app/' . $record['v_invoice_id'] . '.pdf');
                    $total = 0;
                    $total = $record['v_invoice_count'] + 1;
                    Orders::where('v_order_id', $order_id)->update(['v_invoice_count' => $total]);
                    return $total;
                } else {
                    return 'FALSE';
                }
            } else {
                $customer = Customers::where('id', $record->v_cust_id)->first();
                return view('admin.customers.invoice_template', ['title' => 'Invoice', 'request_for' => 'Invoice', 'record' => $record, 'payment' => $payment, 'paidAmount' => $paidAmount, 'order_id' => $hashids->encode($record['v_order_id']), 'siteSettings' => $siteSettings, 'customer' => $customer]);
            }
        } else {
            return redirect('orders');
        }
    }

    public function groupInvoice(Request $request, $customer_id = '', $invoice_id = '', $download = '') {
        $hashids = new Hashids();
//$invoice_id = $hashids->decode($invoice_id);
        $customer_id = $hashids->decode($customer_id);
        if ($invoice_id != '' && ($download == 'download') || $download == 'print') {
            $report = OrderReport::where('invoice_id', $invoice_id)->first();
            $report_detail = $this->invoiceGroupDetails($report, $invoice_id);
            $customer = Customers::where(['id' => $report->v_cust_id])->first();
            $order_option = $this->getOrderOption();
            view()->share(['meta_title' => 'Invoice Group Details', 'request_for' => 'Invoice Group Details', 'record' => $report_detail['record'], 'report' => $report, "customer" => $customer, 'paidAmount' => $report_detail['paidAmount'], 'payment' => $report_detail['payment'], 'order_option' => $order_option]);
            $pdf = PDF::loadView('group-invoice', [$report_detail['record'], $report_detail['payment'], $report_detail['paidAmount'], $customer, $report]);
//return $pdf->stream();
            ob_end_clean();
            return $pdf->download($report->invoice_id . '.pdf');
        } else if ($invoice_id != '' && $download == 'email') {

            $report = OrderReport::where('invoice_id', $invoice_id)->first();
            $report_detail = $this->invoiceGroupDetails($report, $invoice_id);
            $customer = Customers::where(['id' => $report->v_cust_id])->first();
            $order_option = $this->getOrderOption();
            view()->share(['meta_title' => 'Invoice Group Details', 'request_for' => 'Invoice Group Details', 'record' => $report_detail['record'], 'report' => $report, "customer" => $customer, 'paidAmount' => $report_detail['paidAmount'], 'payment' => $report_detail['payment'], 'order_option' => $order_option]);
            $pdf = PDF::loadView('group-invoice', [$report_detail['record'], $report_detail['payment'], $report_detail['paidAmount'], $customer, $report]);

            $siteSettings = \App\Models\SiteSettings::first();
            if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                $mgClient = $this->getMailgunClient();
                $domain = $this->getMailgunDomain();
                $recipient = $customer['v_email'];
//                                $cc = $customer['v_email'];
                $recipient_cc = $customer['v_cc_email'];
                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                file_put_contents(storage_path() . '/app/' . $report->invoice_id . '.pdf', $pdf->output());
                $result = $mgClient->messages()->send($domain, array(
                    'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                    'to' => $recipient,
                    'cc' => $recipient_cc,
                    'subject' => 'Invoice',
                    'text' => 'You have new monthly invoice from Prime Digitizing.',
                    'o:testmode' => $mode,
                    'attachment' => array(
                        array(
                            'filePath' => storage_path() . '/app/' . $report->invoice_id . '.pdf',
                            'filename' => $report->invoice_id . '.pdf',
                        )
                    )
                ));
            }
            if ($result) {
                unlink(storage_path() . '/app/' . $report->invoice_id . '.pdf');
                $total = 0;
                $total = $report->v_invoice_count + 1;
                OrderReport::where('id', $invoice_id)->update(['v_invoice_count' => $total]);
                return $total;
            } else {
                return 'FALSE';
            }
        } else {
            if ($request->isMethod('post')) {
                $data = $request->all();
                $all = 0;
                if (isset($data['all']) && $data['all'] == '1') {
                    $all = 1;
                    $data['quote_requested'] = 1;
                    $data['quote_received'] = 1;
                    $data['new_order'] = 1;
                    $data['order_cancelled'] = 1;
                    $data['order_in_process'] = 1;
                    $data['ready'] = 1;
                    $data['request_edit'] = 1;
                    $data['request_edit_cancelled'] = 1;
                    $data['paid'] = 1;
                }
                $where = [];
                $where = [
                    'start_date' => date('Y-m-d', strtotime($data['start_date'])),
                    'end_date' => date('Y-m-d', strtotime($data['end_date'])),
                    'digitizing' => (isset($data['digitizing']) && $data['digitizing'] != '') ? $data['digitizing'] : 0,
                    'vector_art' => (isset($data['vector_art']) && $data['vector_art'] != '') ? $data['vector_art'] : 0,
                    'quote_requested' => (isset($data['quote_requested']) && $data['quote_requested'] != '') ? $data['quote_requested'] : 0,
                    'quote_received' => (isset($data['quote_received']) && $data['quote_received'] != '') ? $data['quote_received'] : 0,
                    'new_order' => (isset($data['new_order']) && $data['new_order'] != '') ? $data['new_order'] : 0, 'order_cancelled' =>
                    (isset($data['order_cancelled']) && $data['order_cancelled'] != '') ? $data['order_cancelled'] : 0,
                    'order_in_process' => (isset($data['order_in_process']) && $data['order_in_process'] != '') ? $data['order_in_process'] : 0,
                    'ready' => (isset($data['ready']) && $data['ready'] != '') ? $data['ready'] : 0,
                    'request_edit' => (isset($data['request_edit']) && $data['request_edit'] != '') ? $data['request_edit'] : 0,
                    'paid' => (isset($data['paid']) && $data['paid'] != '') ? $data['paid'] : 0,
                    'request_edit_cancelled' => (isset($data['request_edit_cancelled']) && $data['request_edit_cancelled'] != '') ? $data['request_edit_cancelled'] : 0,
                ];
                $report = OrderReport::where($where)->first();
                $order_option = $this->getOrderOption();
                $customer = Customers::where(['id' => $customer_id])->first();
                if (!empty($report)) {
                    $report_detail = $this->invoiceGroupDetails($report);
                    return view('admin.customers.group_invoice_template', ['title' => 'Invoice Group Details', 'request_for' => 'Invoice Group Details', 'record' => $report_detail['record'],
                        'report' => $report, "customer" => $customer, 'paidAmount' => $report_detail['paidAmount'], 'payment' => $report_detail['payment'], 'order_option' => $order_option, 'customer_id' => $hashids->encode($customer->id)]);
                } else {
                    $report_data = OrderReport::where('v_cust_id', $customer_id)->orderBy('id', 'desc')->first();
                    $report = new OrderReport;
                    if (!empty($report_data)) {
                        $report->invoice_id = 'INV-' . (str_pad((str_replace('INV-', '', $report_data['invoice_id'])) + 1, 6, "0", STR_PAD_LEFT));
                    } else {
                        $report->invoice_id = 'INV-' . str_replace('PM', '', $customer->v_cust_id) . '1';
                    }

                    $report->v_cust_id = $customer->id;
                    $report->start_date = date('Y-m-d', strtotime(trim($data['start_date'])));
                    $report->end_date = date('Y-m-d', strtotime(trim($data['end_date'])));
                    $report->digitizing = (isset($data['digitizing']) && $data['digitizing'] != '') ? $data['digitizing'] : 0;
                    $report->vector_art = ( isset($data['vector_art']) && $data['vector_art'] != '') ? $data['vector_art'] : 0;
                    $report->quote_requested = (isset($data['quote_requested']) && $data['quote_requested'] != '') ? $data['quote_requested'] : 0;
                    $report->quote_received = (isset($data['quote_received']) && $data['quote_received'] != '') ? $data['quote_received'] : 0;
                    $report->new_order = (isset($data['new_order']) && $data['new_order'] != '') ? $data['new_order'] : 0;
                    $report->order_cancelled = (isset($data['order_cancelled']) && $data['order_cancelled'] != '') ? $data['order_cancelled'] : 0;
                    $report->order_in_process = (isset($data['order_in_process']) && $data['order_in_process'] != '') ? $data['order_in_process'] : 0;
                    $report->ready = (isset($data['ready']) && $data['ready'] != '') ? $data['ready'] : 0;
                    $report->request_edit = (isset($data['request_edit']) && $data['request_edit'] != '') ? $data['request_edit'] : 0;
                    $report->request_edit_cancelled = (isset($data['request_edit_cancelled']) && $data['request_edit_cancelled'] != '') ? $data['request_edit_cancelled'] : 0;
                    $report->paid = (isset($data['paid']) && $data['paid'] != '') ? $data['paid'] : 0;

                    $report->invoice_report = (isset($data['invoice_report']) && $data['invoice_report'] != '') ? $data['invoice_report'] : 0;
//$report->order_report = (isset($data['order_report']) && $data['order_report'] != '') ? $data['order_report'] : 0;

                    $report->all = $all;
                    $report_detail = $this->invoiceGroupDetails($report);
//pr($report_detail, 1);
                    if (count($report_detail['record']) > 0) {
                        $report->v_total_amount = $report_detail['total'];
                        unset($report->all);
                        if ($report->save()) {
                            if (empty($report_detail['record'])) {
                                Session::flash('account_warning_message', 'Sorry, You have no orders.');
                                return redirect()->back();
                            } else {
                                return view('admin.customers.group_invoice_template', ['title' => 'Invoice Group Details', 'request_for' => 'Invoice Group Details', 'record' => $report_detail['record'], 'report' => $report, "customer" => $customer, 'paidAmount' => $report_detail['paidAmount'], 'payment' => $report_detail['payment'], 'order_option' => $order_option, 'customer_id' => $hashids->encode($customer->id)]);
                                Session::flash('account_success_message', 'Invoice detail saved.');
                            }
                        } else {
                            Session::flash('account_error_message', 'Please try again later.');
                            return redirect()->back();
                        }
                    } else {
// Session::flash('account_warning_message', 'Sorry, You have no orders.');
                        return redirect()->back()->with('account_warning_message', 'Sorry, You have no orders.');
                    }
                }
            }
//return view('authenticate.order-reports-account', ['meta_title' => 'Order reports']);
        }
    }

    public function invoiceGroupDetails($report = '', $download = '') {
        require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
        /* if (env('PAYMENT_MODE') == 'sandbox') {
          $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
          } else {
          $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
          } */
        $customer = Customers::where(['id' => $report->v_cust_id])->select('timezone')->first();
        $secretKey = getStripeKey('secret');
        \Stripe\Stripe::setApiKey($secretKey);
        $hashids = new Hashids();
        $query = new Orders;
        $status = '';
        $ptype = '';
        $qtype = '';

        $where = '(';
        $start_date = $this->getDefaultTime(str_replace(" 00:00:00", '', $report->start_date) . " 00:00:00", $customer->timezone);
        $end_date = $this->getDefaultTime(str_replace(" 00:00:00", '', $report->end_date) . " 23:59:59", $customer->timezone);
        $query = $query->with(['order_detail', 'order_payment_transaction']);
        $query = $query->whereHas('order_detail')->where('i_customer_id', $report->v_cust_id);

        $request_type = '';
        if ($report->digitizing == '1') {
            $request_type .= '"Embroidery",';
        }

        if ($report->vector_art == '1') {
            $request_type .= '"Vectors",';
        }

        if (!empty($request_type)) {
            $request_type = rtrim($request_type, ',');
            $where .= "(`request_type` in (" . $request_type . ")) ";
        }

        $e_request_type = '';
        $status = '';
        $status_where = '';
        $or_where = '';
        $date_where = '';
        $orCheck = array();

        if (isset($report->all) && $report->all == "1") {
            $e_request_type .= '"Place Order","Get A Quote"';
        }

        if ($report->new_order == '1' || $report->order_cancelled == '1' || $report->order_in_process == '1' || $report->ready == '1' || $report->request_edit == '1' || $report->request_edit_cancelled == '1' || $report->paid == '1') {
            $e_request_type .= '"Place Order",';

            if ($report->new_order == '1') {
                $status .= '"1",';
            }
            if ($report->order_cancelled == '1') {
                $orCheck[] = 'is_delete = "1"';
            }
            if ($report->order_in_process == '1') {
                $status .= '"2","3","4","5","8","10","11","13","14",';
            }
            if ($report->ready == '1') {
                $status .= '"6",';
            }
            if ($report->request_edit == '1') {
                $status .= '"5","7",';
                $orCheck[] = 'd_reopen_date is not null';
            }
            if ($report->request_edit_cancelled == '1') {
                $status .= '"6","7",';
                $orCheck[] = 'is_admin_cancelled_reopen = "1"';
            }
            if ($report->paid == '1') {
                $status .= '"7",';
            }
        }
        if ($report->quote_requested == '1' || $report->quote_received == '1') {
            $e_request_type .= '"Get A Quote",';
            if ($report->quote_requested == '1') {
                $status .= '"1",';
            }
            if ($report->quote_received == '1') {
                $status .= '"5",';
            }
        }

        if (!empty($e_request_type)) {
            $e_request_type = rtrim($e_request_type, ',');
            $where .= " and (`e_request_type` in (" . $e_request_type . ")) ";
        }

        if ($status != '') {
            $status = rtrim($status, ',');
            $where .= " and `i_order_status_id` in (" . $status . ") ";
        }

        if (!empty($orCheck)) {
            $or_where .= 'or (';
            foreach ($orCheck as $key => $value) {
                $or_where .= $value . " or ";
            }
            $or_where = rtrim($or_where, 'or ');
            $or_where .= ')';
            $where .= $or_where;
        }
        $where .= ' )';

        if ($report->start_date != '' || $report->end_date != '') {
            $date_where = ' and `created_at` >= "' . $start_date . '" and `created_at` <= "' . $end_date . '"';
        }
        if ($date_where != '') {
            $where .= $date_where;
        }
        $query = $query->whereRaw($where);
        $query = $query->orderBy('id', 'desc');
        $data = [];
        $data['record'] = $query->get();

        $paidAmount = 0;
        $payment = [];
        $total = 0;
        foreach ($data['record'] as $key => $value) {
            $total = $total + $value['d_total_price'] - $value['d_discount_amount'] + (($value['is_sewout'] == 1) ? $value['sewout_price'] : 0 );
            if (isset($value['order_payment_transaction']) && !empty($value['order_payment_transaction'])) {
                foreach ($value['order_payment_transaction'] as $key => $val) {
                    $paidAmount += $val->v_transaction_amount;
                    if (strtolower($val['e_payment_method']) == 'stripe') {
                        $payment[] = \Stripe\PaymentMethod::retrieve($val['payment_method_id']);
                    }
                }
            }
        }
        $data['total'] = $total;
        $data['paidAmount'] = $paidAmount;
        $data['payment'] = $payment;
        return $data;
    }

    public function getView($id, Request $request) {
        $getData = $request->all();
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $notification_record = OrderNotificationSettings::where('customer_id', $id)->first();
        $record = Customers::join('customer_price_settings', 'customer_price_settings.id', '=', 'customers.customer_level_id')->select('customers.*', 'customer_price_settings.*', 'customers.updated_at as customer_updated_at', 'customers.created_at as customer_created_at')->find($id);
        if (!isset($record) || empty($record)) {
            return redirect(ADMIN_URL . 'customers');
        }
        $auth_user = auth()->guard('admin')->user();
        $order_status = new \App\Models\OrderStatus;

        if ($auth_user->e_user_type != 'Admin') {
            $order_status = $order_status->whereIn('id', [4, 5, 6]);
        }

        $order_status = $order_status->pluck('v_status', 'id');
        if (isset($record) && !empty($record)) {
            $location = json_decode($record->v_signup_ip_location);
            $country = [];
            if ($location) {
                $country = Countries::where('country_code', strtoupper($location->countryCode))->first();
            }
        }
        $turnaround = $this->getTurnaround();
        $totalOrdersAll = Orders::join('customers', 'orders.i_customer_id', '=', 'customers.id')->where('customers.e_allow_monthly_payment', '1')->where('customers.id', $id)->where('e_request_type', 'Place Order')->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1')->get();
        $totalOrders = count($totalOrdersAll);
        $orderTotal = 0;
        if ($totalOrders > 0) {
            foreach ($totalOrdersAll as $key => $order) {

                $sewout = OrderTransactions::where('i_order_id', $order->id)->where('is_for_sewout', '1')->where('v_transaction_status', 'Approved')->get();
                $paidSewoutAmount = 0;
                if (isset($sewout) && !empty($sewout)) {
                    foreach ($sewout as $key => $val) {
                        $paidSewoutAmount += $val->v_transaction_amount;
                    }
                }
                $sewoutPaidAmount[] = $paidSewoutAmount;
                $needToPay = $order->d_total_price + (($order->is_sewout == 1 && $order->is_sewout_mandatory == '0' && $paidSewoutAmount == 0) ? $order->sewout_price : 0) + ($order->d_additional_cost !== null ? $order->d_additional_cost : 0) - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
                $paidAmount = $order->getPaidAmount();
                $orderTotal += ($needToPay - $paidAmount);
            }
        }
        $paymentReceived = 0;
        $invoice_generate_url = '';
        if ($record->e_allow_monthly_payment == 1) {
            $transaction = orderTransactions::where('customer_id', $record->id)->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();

            if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > $record->auto_allowed_date) {
                $paymentReceived = 1;
            }

            $failed = MonthlyPaymentInvoice::where('customer_id', $record->id)->orderBy('created_at', 'desc')->first();
            if (isset($failed) && !empty($failed)) {
                if ($failed->payment_status == 'Failed') {
                    if ($failed->invoice_url !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $failed->invoice_url)) {
                        $invoice_generate_url = \App\Http\Controllers\ AuthenticateController::getURI($failed->invoice_url, 'monthly');
                    }
                }
            }
        }
        $today = Carbon::today();
        $next_payment_date = $today->format('Y-m-d');

        $customers = Customers::where('e_allow_monthly_payment', '1')->where('id', $record->id)->whereDate('next_payment_date', '<=', $next_payment_date)->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                        $q->with(['order_detail'])->where('e_request_type', 'Place Order')->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                    }, 'saved_default_card'])->get();
        $isPaymentAvailable = 0;
        if ($orderTotal > 0) {
            $isPaymentAvailable = 1;
        }
// if (isset($customers) && !empty($customers) && (count($customers) > 0)) {
//     foreach ($customers as $key => $value) {
//         $orderTotal = 0;
//         $sewoutPaidAmount = [];
//         if (isset($value->orders) && !empty($value->orders) && (count($value->orders) > 0)) {
//             foreach ($value->orders as $key1 => $order) {
//                 $sewout = OrderTransactions::where('i_order_id', $order->id)->where('is_for_sewout', '1')->where('v_transaction_status', 'Approved')->get();
//                 $paidSewoutAmount = 0;
//                 if (isset($sewout) && !empty($sewout)) {
//                     foreach ($sewout as $key => $val) {
//                         $paidSewoutAmount += $val->v_transaction_amount;
//                     }
//                 }
//                 $sewoutPaidAmount[] = $paidSewoutAmount;
//                 $needToPay = $order->d_total_price + (($order->is_sewout == 1 && $order->is_sewout_mandatory == '0' && $paidSewoutAmount == 0) ? $order->sewout_price : 0) + ($order->d_additional_cost !== null ? $order->d_additional_cost : 0) - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
//                 $paidAmount = $order->getPaidAmount();
//                 $orderTotal +=($needToPay - $paidAmount);
//             }
//         }
//         if ($orderTotal > 0) {
//             $isPaymentAvailable = 1;
//         }
//     }
// }
        $customer_levels = CustomerPriceSettings::select('id', 'name')->get();

        $customer_levels = $customer_levels->mapToGroups(function ($item, $key) use ($hashids) {
            return [$hashids->encode($item['id']) => $item['name']];
        });

        $sewouts = Sewout::select('id', 'name')->get()->pluck('name', 'id')->toArray();
        return View('admin.customers.view', array('record' => $record, 'notification_record' => $notification_record, 'title' => 'Customer Details', 'order_status' => $order_status, 'default_filter_field ' => '', 'id' => $hashids->encode($id), 'country' => $country, 'turnaround' => $turnaround, 'totalOrders' => $totalOrders, 'orderTotal' => $orderTotal, 'paymentReceived' => $paymentReceived, 'invoice_generate_url' => $invoice_generate_url, 'isPaymentAvailable' => $isPaymentAvailable, 'getData' => $getData, 'customer_levels' => $customer_levels, 'current_level' => ($hashids->encode($record->customer_level_id)), 'sewouts' => $sewouts));
    }

    public function getDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $customer = Customers :: find($id);
        if (!empty($customer)) {
            $exist_user_count = Customers::onlyTrashed()->where('v_email', 'LIKE', '%dl_' . $customer->v_email)->count();
            if ($exist_user_count > 0) {
                $customer->v_email = ($exist_user_count + 1) . '_dl_' . $customer->v_email;
            } else {
                $customer->v_email = '1_dl_' . $customer->v_email;
            }
            $customer->save();
            if ($customer->delete()) {
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function anyArchive($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        if ($id != '') {
            $record = Customers::find($id);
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

    public function anyRestore($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        if ($id != '') {
            $record = Customers::find($id);
            if (!empty($record)) {
                $record->is_archived = '0 ';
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

    public function postBulkAction(Request $request) {
        $data = $request->all();
        if (count($data) > 0) {
            $hashids = new Hashids();
            foreach ($data['ids'] as $i => $d_id) {
                $data['ids'][$i] = $hashids->decode($d_id)[0];
            }
            if ($data['action'] == 'Active') {
                if (Customers::whereIn('id', $data['ids'])->update(array('e_status' => '1'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Inactive') {
                if (Customers::whereIn('id', $data['ids'])->update(array('e_status' => '0'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Delete') {
                $user_data = Customers::whereIn('id', array_values($data['ids']))->get();
                if ($user_data) {
                    foreach ($user_data as $data) {
                        $exist_user_count = Customers::onlyTrashed()->where('v_email', 'LIKE', '%dl_' . $data->v_email)->count();
                        if ($exist_user_count > 0) {
                            $data->v_email = ($exist_user_count + 1) . '_dl_' . $data->v_email;
                        } else {
                            $data->v_email = '1_dl_' . $data->v_email;
                        }
                        $data->save();
                        $data->delete();
                    }
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        }
    }

    public function getMonthlyBillingOrder(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $id = $hashids->decode($data['id'])[0];
        $date = date('Y-m-d');
        if ($data['type'] == 'monthly') {
            $date = date('Y-m-01', strtotime($date));
        }

        $orders = Orders::where(DB::raw('DATE(`created_at`)'), '<=', $date)->whereNotIn('i_order_status_id', ['7'])->where('is_monthly_payment_paid', '0')->where('i_customer_id', $id)->orderBy('created_at', 'desc')->get();
        if (isset($orders) && !empty($orders)) {
            $html = '';
            $html .= '<option value="" disabled>Select OrderId</option>';
            foreach ($orders as $key => $value) {

                $html .= '<option value="' . $value->v_order_id . '">' . $value->v_order_id . '</option>';
            }

            return $html;
        }
        return 'FALSE';
    }

    public function allowMonthlyPayment(Request $request, $id) {
        $data = $request->all();
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $customer = Customers::where('id', $id)->first();
        $response = array();
        if ($customer) {
            $status = '0';
            if (isset($data['is_active_billing']) && $data['is_active_billing'] != '' && $data['is_active_billing'] == "on") {
                $status = '1';
            }
            $customer->e_allow_monthly_payment = '1';
            $customer->payment_duration = $data['payment_duration'];
            $customer->payment_date = ($data['payment_duration'] == 'monthly') ? '1' : '0';
            $customer->auto_allowed_date = date('Y-m-d');
            $customer->next_payment_date = ($data['payment_duration'] == 'monthly') ? date('Y-m-d', mktime(0, 0, 0, date('m') + 1, 1, date('Y'))) : date("Y-m-d", strtotime("+1 week"));
            $customer->is_add_old_orders = $status;
            $date = date('Y-m-d');
            if ($data['payment_duration'] == 'monthly') {
                $date = date('Y-m-01', strtotime($date));
            }
            $customer->payment_start_date = $date;

            if ($status == '1') {
                if (isset($data['billing_order_id']) && !empty($data['billing_order_id'])) {
                    $orders = Orders::whereIn('v_order_id', $data['billing_order_id'])->get();
                    if (isset($orders) && !empty($orders) && count($orders) > 0) {
                        foreach ($orders as $key => $order) {
                            $order->is_add_in_billing = $status;
                            $order->save();
                        }
                    }
                }
            }

            $newdate = date('Y-m-d');
            if ($data['payment_duration'] == 'monthly') {
                $newOrders = Orders::where(DB::raw('DATE(`created_at`)'), '<=', $newdate)->where(DB::raw('DATE(`created_at`)'), '>=', $date)->whereNotIn('i_order_status_id', ['7'])->where('is_monthly_payment_paid', '0')->where('i_customer_id', $id)->orderBy('created_at', 'desc')->get();
                if (isset($newOrders) && !empty($newOrders) && count($newOrders) > 0) {
                    foreach ($newOrders as $key => $new) {
                        $new->is_add_in_billing = '1';
                        $new->save();
                    }
                }
            }
            if ($customer->save()) {
                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $customer->v_email;
                    $recipient_cc = $customer->v_cc_email;

                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';

                    $result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . CONTACT_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Successfully enrolled in a ' . $customer->payment_duration . ' payment system',
                        'o:testmode' => $mode,
                        'template' => ALLOW_ORDER_PAYMENT,
                        'v:USERNAME' => $customer->v_firstname . ' ' . $customer->v_lastname,
                        'v:DURATION' => $customer->payment_duration,
                        'v:TYPE' => ($customer->payment_duration == 'monthly' ? 'month' : 'week'),
                    ));
                }

                $notificationData = [];
                $notificationData['i_order_id'] = '';
                $notificationData['e_msg_sent_to'] = 'Customer';
                $notificationData['i_user_id'] = $id;
                $notificationData['v_message'] = 'Congratulations! ' . $customer->payment_duration . ' payment enabled';
                $this->saveNotifications($notificationData);

                $totalOrdersAll = Orders::join('customers', 'orders.i_customer_id', '=', 'customers.id')->where('customers.e_allow_monthly_payment', '1')->where('customers.id', $id)->where('e_request_type', 'Place Order')->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1')->get();
                $totalOrders = count($totalOrdersAll);
                $orderTotal = 0;
                if ($totalOrders > 0) {
                    foreach ($totalOrdersAll as $key => $order) {

                        $sewout = OrderTransactions::where('i_order_id', $order->id)->where('is_for_sewout', '1')->where('v_transaction_status', 'Approved')->get();
                        $paidSewoutAmount = 0;
                        if (isset($sewout) && !empty($sewout)) {
                            foreach ($sewout as $key => $val) {
                                $paidSewoutAmount += $val->v_transaction_amount;
                            }
                        }
                        $sewoutPaidAmount[] = $paidSewoutAmount;
                        $needToPay = $order->d_total_price + (($order->is_sewout == 1 && $order->is_sewout_mandatory == '0' && $paidSewoutAmount == 0) ? $order->sewout_price : 0) + ($order->d_additional_cost !== null ? $order->d_additional_cost : 0) - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
                        $paidAmount = $order->getPaidAmount();
                        $orderTotal += ($needToPay - $paidAmount);
                    }
                }
                $customer_data = Customers::where('id', $id)->first();
                $response = array('status' => true, 'message' => ucfirst($customer->payment_duration) . ' Auto payment set for (' . $customer->v_firstname . ' ' . $customer->v_lastname . ' - ' . $customer->v_cust_id . ')', 'customer' => $customer_data, 'totalOrders' => $totalOrders, 'orderTotal' => $orderTotal);
            }
        } else {
            $response = array('status' => false);
        }
        echo json_encode($response);
        die;
    }

    public function cancelMonthlyPayment($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $customer = Customers::where('id', $id)->first();
        $response = array();
        if ($customer) {

            $date = date('Y-m-d', strtotime($customer->payment_start_date));
            $customer->e_allow_monthly_payment = '0';
            $customer->auto_allowed_date = null;
            $customer->payment_date = null;
            $customer->next_payment_date = null;
//$customer->payment_start_date = null;
            $customer->auto_payment_canceled_date = date('Y-m-d');

            $orders = Orders::whereNotIn('i_order_status_id', ['7'])->where('i_customer_id', $id)->where('is_add_in_billing', '1')->get();
            if (isset($orders) && !empty($orders) && count($orders) > 0) {
                foreach ($orders as $key => $order) {
                    $order->is_add_in_billing = '0';
                    $order->save();
                }
            }

            if ($customer->save()) {
                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $customer->v_email;
                    $recipient_cc = $customer->v_cc_email;

                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';

                    $result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . CONTACT_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Update on your ' . $customer->payment_duration . ' payment system',
                        'o:testmode' => $mode,
                        'template' => CANCEL_ORDER_PAYMENT,
                        'v:USERNAME' => $customer->v_firstname . ' ' . $customer->v_lastname,
                        'v:DURATION' => $customer->payment_duration,
                    ));
                }

                $notificationData = [];
                $notificationData['i_order_id'] = '';
                $notificationData['e_msg_sent_to'] = 'Customer';
                $notificationData['i_user_id'] = $id;
                $notificationData['v_message'] = 'Your ' . $customer->payment_duration . ' payment canceled';
                $this->saveNotifications($notificationData);

                $response = array('status' => true, 'message' => ucfirst($customer->payment_duration) . ' Auto payment removed for (' . $customer->v_firstname . ' ' . $customer->v_lastname . ' - ' . $customer->v_cust_id . ')');
            }
        } else {
            $response = array('status' => false);
        }
        echo json_encode($response);
        die;
    }

    public function autoCanceledLimitSetting(Request $request, $id, $email_sent) {
        $hashids = new Hashids();
        $data = $request->all();
        $id = $hashids->decode($id)[0];
        $customer = Customers::where('id', $id)->first();
        if ($customer) {
            $status = '0';
            if (isset($data['order_payment']) && $data['order_payment'] != '' && $data['order_payment'] == "on") {
                $status = "1";
            }
            $customer->auto_canceled_limit = date('Y-m-d', strtotime($data['canceled_limit']));
            $customer->is_get_old_order_payment = $status;
            if ($customer->save()) {
                if (isset($email_sent) && $email_sent != '' && $email_sent == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $customer['v_email'];
                    $recipient_cc = $customer['v_cc_email'];
//                                            $cc = $customer['v_email'];
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';

                    $siteSettings = \App\Models\SiteSettings::first();
                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'Action required: Update your payment information now',
                            'o:testmode' => $mode,
                            'template' => DECLINED_MONTHLY_PAYMENT,
                            'v:USERNAME' => ucwords($customer['v_firstname']) . ' ' . ucwords($customer['v_lastname']),
                            'v:INVOICE_NO' => '',
                            'v:UPDATE_CARD_LINK' => SITE_URL . 'save-cards-account',
                            'v:DAYS_LIMIT' => (string) date('j, F Y', strtotime($customer->auto_canceled_limit)),
                        ));
                    }
                }

                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function create() {
        return View('admin.customers.create', array('title' => 'Create Customer'));
    }

    public function store(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $type = ($request->query('type')) ? $request->query('type') : '';
        $for = ($request->query('for')) ? $request->query('for') : '';
        $validator = Validator::make($data, [
                    "email" => 'required|unique:customers,v_email,NULL,id,deleted_at,NULL',
                    "firstname" => 'required',
                    "lastname" => 'required',
//                    "password" => 'required',
//                    "phone" => 'required',
        ]);

        $attributeNames = array(
            'email' => 'Email',
        );

        $validator->setAttributeNames($attributeNames);

        if ($validator->fails()) {

            /* if ($request->ajax()) {
              $result['success'] = 'valid_error';
              $result['errors'] = $validator->getMessageBag()->toArray();
              return $result;
              } else {
              return redirect()->back()->withErrors($validator)->withInput($request->input());
              } */
            return $validator->errors();
        } else {
            $lastUser = Customers::orderBy('id', 'desc')->first();
            $record = new Customers;
            $record->v_email = $data['email'];
            $record->v_firstname = $data['firstname'];
            $record->v_lastname = $data['lastname'];
//            $record->password = Hash::make($data['password']);
            $record->v_phone = $data['phone'];
            $record->v_signup_ip = $this->getClientIPaddress();
            $record->v_address_line_1 = trim($data['v_address_line_1']) != '' ? $data['v_address_line_1'] . '$$' : '$$';
            $record->v_address_line_1 .= (isset($data['v_address_line_2']) && trim($data['v_address_line_2'])) != '' ? $data['v_address_line_2'] . '$$' : '$$';
            $record->v_address_line_1 .= trim($data['v_address_city']) != '' ? $data['v_address_city'] . '$$' : '$$';
            $record->v_address_line_1 .= trim($data['v_address_state']) != '' ? $data['v_address_state'] . '$$' : '$$';
            $record->v_address_line_1 .= trim($data['v_address_zipcode']) != '' ? $data['v_address_zipcode'] . '$$' : '$$';
//$record->v_address_line_1 = trim($data['v_address_line_1']) != '' ? $data['v_address_line_1'] : null;
            $record->v_city = trim($data['v_address_city']) != '' ? $data['v_address_city'] : '';
            $record->v_company_name = trim($data['v_company_name']) != '' ? $data['v_company_name'] : null;
            $record->v_comp_phone = trim($data['v_comp_phone']) != '' ? $data['v_comp_phone'] : null;
            $record->v_comp_email = trim($data['v_comp_email']) != '' ? $data['v_comp_email'] : null;
            $cust_id = $lastUser->id + 451;
            $record->v_cust_id = 'PM' . str_pad($cust_id, 5, "0", STR_PAD_LEFT);
            $record->e_email_verification = '1';
            $record->user_login_token = str_random(32);
            $list = Customers::selectRaw('SUM(is_sewout) as status, COUNT(id) as customer')->first();
            $status = 0;
            if ($list->status == $list->customer) {
                $status = 1;
            }
            $record->is_sewout = $status;
//            pr($record, 1);
            if ($record->save()) {
                $adminNotificationSetting = OrderNotificationSettings::get();
                $notificationsetting = new OrderNotificationSettings;
                $notificationsetting->customer_id = $record->id;
                $notificationsetting->is_email_inprocess_active = OrderNotificationSettings::where(['is_email_inprocess_active' => 1])->count() >= 1 ? 1 : 0;
                $notificationsetting->is_email_ready_active = OrderNotificationSettings::where(['is_email_ready_active' => 1])->count() >= 1 ? 1 : 0;
                $notificationsetting->is_email_cancelled_active = OrderNotificationSettings::where(['is_email_cancelled_active' => 1])->count() >= 1 ? 1 : 0;
                $notificationsetting->is_email_edit_request_cancelled_active = OrderNotificationSettings::where(['is_email_edit_request_cancelled_active' => 1])->count() >= 1 ? 1 : 0;
                $notificationsetting->is_email_quote_recieved_active = OrderNotificationSettings::where(['is_email_quote_recieved_active' => 1])->count() >= 1 ? 1 : 0;
                $notificationsetting->is_email_paid_active = OrderNotificationSettings::where(['is_email_paid_active' => 1])->count() >= 1 ? 1 : 0;
                $notificationsetting->save();
                Session::remove('msg');
                Session::flash('signup_message', 'You have successfully registered. Please check your registered email for email verification.');
//add subcription on mailgun
                $mgClient = $this->getMailgunClient();
                $mailing_list = CONTACT_EMAIL_ID;
                $recipient = $record->v_email;
                $name = $record->v_firstname . ' ' . $record->v_lastname;
                $vars = array(
                    'id' => $record->id,
                );
                $members = array(
                    array(
                        'address' => $recipient,
                        'name' => $name,
                        'vars' => $vars
                    )
                );
                $mail_result_list = $mgClient->mailingList()->member()->createMultiple(
                        $mailing_list, $members);

                if ($type != '') {
                    if ($request->ajax()) {
                        $result['success'] = 'url';
                        $result['redirect_url'] = ADMIN_URL . 'orders/place-order/' . $type . '?customer=' . $hashids->encode($record->id);
                        if ($for != '') {
                            $result['redirect_url'] = ADMIN_URL . 'orders/place-complete-order/' . $type . '?customer=' . $hashids->encode($record->id);
                        }
                        return $result;
                    } else {
                        return redirect(ADMIN_URL . 'orders/place-order/' . $type . '?customer=' . $record->id);
                    }
                } else {
                    $objEmailTemplate = EmailTemplate::find(20)->toArray();
                    $strTemplate = $objEmailTemplate['t_email_content'];
                    $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                    $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                    $strTemplate = str_replace('[VERIFICATION_LINK]', SITE_URL . 'setup-user/' . $record->user_login_token, $strTemplate);
                    $strTemplate = str_replace('[USERNAME]', $record->v_firstname, $strTemplate);

                    $sendEmailData['email'] = $record->v_email;
                    $sendEmailData['from'] = CONTACT_EMAIL_ID;
                    $sendEmailData['from_name'] = SITE_NAME;
                    $sendEmailData['strTemplate'] = $strTemplate;
                    $sendEmailData['subject'] = $objEmailTemplate['v_template_subject'];

                    $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                    dispatch($sendEmail);
//return redirect(ADMIN_URL . 'customers');
                    $return['redirect_url'] = ADMIN_URL . 'customers';
                    $return['success'] = 'url';
                    return $return;
                }
            }
        }
    }

    public function findCustomer(Request $request) {
        $data = $request->all();
        $json = [];
        if (isset($data['q']) && $data['q'] != '') {
            $records = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname', 'v_email', 'v_phone')->where(function ($query) use ($data) {
//                                        ->where('e_email_verification', '0')
                        $query->where('e_status', '1');
                    })->Where(function ($query) use ($data) {
                $query->orWhere('v_firstname', 'LIKE', '%' . trim($data['q']) . '%')->orWhere('v_lastname', 'LIKE', '%' . trim($data['q']) . '%')->orWhere('v_edited_email', 'LIKE', '%' . trim($data['q']) . '%')->orWhere('v_phone', 'LIKE', '%' . trim($data['q']) . '%')->orWhere('v_email', 'LIKE', '%' . trim($data['q']) . '%');
            });

            $records = $records->get();

            if (isset($records) && !empty($records)) {
                foreach ($records as $val) {
                    $json[] = ['id' => $val['id'], 'text' => '[' . $val['v_cust_id'] . '] - ' . $val['v_firstname'] . ' ' . $val['v_lastname'] . ' - [' . $val['v_email'] . '] - [' . $val['v_phone'] . ']'];
                }
            }
        }
        echo json_encode($json);
    }

    public function getCustomer($id, Request $request) {
        $data = $request->all();
        $json = [];
        if (isset($id) && $id != '') {
            $hashids = new Hashids();
            $id = $hashids->decode($id)[0];
            $record = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname', 'v_email', 'v_phone')->where(function ($query) use ($id) {
                $query->where('e_email_verification', '1')->where('e_status', '1')->where('id', $id);
            });

            $record = $record->first();

            if (isset($record) && !empty($record)) {
                $json = ['id' => $record['id'], 'text' => '[' . $record ['v_cust_id'] . '] - ' . $record['v_firstname'] . ' ' . $record['v_lastname'] . ' - [' . $record['v_email'] . '] - [' . $record['v_phone'] . ']'];
            }
        }
        echo json_encode($json);
    }

    public function loginAsCustomer(Request $request, $id) {
        if (isset($id) && $id != '') {
            $hashids = new Hashids();
            $id = $hashids->decode($id)[0];
            $record = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname', 'v_email', 'v_phone')->where(function ($query) use ($id) {
                $query->where('e_status', '1')->where('id', $id);
            });

            $record = $record->first();
//$record = Customers::where('e_status', '1')->where('id', $id)->first();

            if (isset($record) && !empty($record)) {
                auth()->guard('web')->logout();
                if (Auth::guard('web')->loginUsingId($id, true)) {
//Auth::guard('web')->login($record);
                    $ip = $this->getClientIPaddress();
                    $loginUser = $record;
                    $loginUser->v_last_ip = $ip;
                    $location = \Location::get($ip);
                    unset($location->driver);
                    if (!empty($location)) {
                        $loginUser->v_last_ip_location = json_encode($location);
                    }

                    if ($request->session()->has('timezone')) {
                        $loginUser->timezone = $request->session()->get('timezone');
                    }
                    if ($request->session()->has('tz_string')) {
                        $loginUser->timezone_string = $request->session()->get('tz_string');
                    }

                    $loginUser->save();

// Customer login logs for admin
// $loginLogs = new CustomerLoginLogs;
// $loginLogs->i_customer_id = $loginUser->id;
// $loginLogs->d_time = date("Y-m-d H:i:s");
// $loginLogs->v_ip_address = $ip;
// $loginLogs->v_ip_address_location = json_encode($location);
// $loginLogs->save();
                    return redirect('dashboard');
                }
            }
        }
//echo json_encode($json);
        return Redirect::back();
    }

    public function setSession(Request $request, $tz) {
        $data = $request->all();
        $request->session()->put('timezone', $tz);
        $request->session()->put('tz_string', $data['tzstring']);
        if ($request->session()->has('timezone')) {
            echo "Session Set ";
        } else {
            echo "Session Failed";
        }
    }

    public function editStatus(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
//$current_user = auth()->guard('admin')->user();
        $data = $request->all();
        $record = Customers::find($id);

        if ($record) {
            $record->e_status = $data['e_status'];
            if ($record->save()) {
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function resetPassword(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $record = Customers::where('id', $id)->first();
        if (is_null($record)) {
            Session::flash('forgot_pass_message', INVALID_EMAIL);
            Session::put('FORGOTPASS_FLAG', '1');
            return 'FALSE';
        } else {
            $v_access_code = ($record->v_reset_pass_token != null) ? $record->v_reset_pass_token : str_random(32);
            $record->v_reset_pass_token = $v_access_code;
//$temp = Crypt::encryptString($v_access_code);
//return Crypt::decryptString($temp);
            if ($record->save()) {
// $objEmailTemplate = EmailTemplate::find(12)->toArray();
// $strTemplate = $objEmailTemplate['t_email_content'];
// $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
// $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
// $strTemplate = str_replace('../', SITE_URL, $strTemplate);
// $strTemplate = str_replace('[RESET_PASS_LINK]', SITE_URL . 'reset-password/' . $v_access_code, $strTemplate);
// $strTemplate = str_replace('[USERNAME]', $record->v_firstname, $strTemplate);
// $sendEmailData['email'] = $record->v_email;
// $sendEmailData['from'] = CONTACT_EMAIL_ID;
// $sendEmailData['from_name'] = SITE_NAME;
// $sendEmailData['strTemplate'] = $strTemplate;
// $sendEmailData['subject'] = $objEmailTemplate['v_template_subject'];
// $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
// dispatch($sendEmail);
                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $record->v_email;
                    $recipient_cc = $record->v_cc_email;
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $mail_result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . SUPPORT_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Password reset link',
                        'o:testmode' => $mode,
                        'template' => PASSWORD_RESET_LINK,
                        'v:USERNAME' => $record->v_firstname,
                        'v:PASSWORD_RESET_LINK' => SITE_URL . 'reset-password/' . Crypt::encryptString($v_access_code),
                    ));
                }
                return 'TRUE';
            }
        }
        return $id;
    }

    public function changeSewoutSetting(Request $request, $field) {
        if (isset($request->id)) {
            $hashids = new Hashids();
            $id = $hashids->decode($request->id)[0];
            $record = Customers::where('id', $id)->first();
            if (!empty($record)) {
                $record->$field = ($request->sewout_mandatory_option) ? $request->sewout_mandatory_option : $request->status;
                $record->save();
                return "True";
            } else {
                return "False";
            }
        }
    }

    public function changeCustomerLevel($id, Request $request) {
        if ($id) {
            $hashids = new Hashids();
            $id = $hashids->decode($id)[0];
            $data = $request->all();
            $record = Customers::where('id', $id)->first();
            if (!empty($record)) {
                $record->customer_level_id = $hashids->decode($data['customer_level_id'])[0];
                $record->save();
                return "TRUE";
            } else {
                return "FALSE";
            }
        }
    }

    public function generateLoginLink($id, Request $request) {
        if ($id) {
            $hashids = new Hashids();
            $id = $hashids->decode($id)[0];
            $data = $request->all();
            $record = Customers::where('id', $id)->first();
            if (!empty($record)) {
                $token = str_random(50);
                $record->admin_link_login_token = $token;
                $record->save();
                $login_url = SITE_URL . 'login?token=' . $token;
                return $login_url;
            } else {
                return "False";
            }
        }
    }

    public function generateLoginLinkForAll() {
        $record = Customers::get();
        if (!empty($record)) {
            foreach ($record as $customer) {
                $token = str_random(50);
                $customer->admin_link_login_token = $token;
                $customer->save();
            }
        }
    }

}
