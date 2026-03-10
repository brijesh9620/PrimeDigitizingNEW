<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Hash,
    Session,
    Validator,
    DB,
    Str,
    Auth;
use App\Jobs\SendEmailJob;
use App\Models\Orders,
    App\Models\Customers,
    App\Models\OrderDetail,
    App\Models\Admin,
    App\Models\OrderComments,
    App\Models\OrderDesignFiles,
    App\Models\OrderNotifications,
    App\Models\Notifications,
    App\Models\Promocodes,
    App\Models\OrderNotificationSettings,
    App\Models\OrderReopenLog;
use App\Models\PriceSettings;
use App\Models\OrderTransactions;
use App\Models\OrderRefund;
use App\Models\OrderStatus;
use App\Models\OrderUpdates;
use App\Models\AdminUserTimeTracking;
use App\Models\AdminUserWorkTimeTracking;
use App\Models\OrderStatusHistory;
use App\Models\EmailTemplate;
use App\Models\OrderTurnaround;
use App\Models\CustomerDashboard;
use App\Models\Messages;
use App\Models\OrderLogs;
use App\Models\Sewout;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Hashids\Hashids;
use DateTime;
use Org_Heigl\Ghostscript\Ghostscript;
use imagick;
use Montesjmm\ResizeAndWatermark\ResizeAndWatermark;

class OrdersController extends BaseController {

    public function __construct() {
        $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
//            if ($auth_user->e_user_type == 'Support') {
//               return redirect(ADMIN_PATH . 'dashboard');
//            }
            return $next($request);
        });
        parent::__construct();
    }

    public function getIndex($field = '', $id = '') {
        $auth_user = auth()->guard('admin')->user();
        $order_status = new OrderStatus;
        $summaryData = [];

        if ($auth_user->e_user_type != 'Admin') {
            $order_status = $order_status->whereIn('id', [4, 5, 6]);
        } else {
            $insightData = DB::table('orders')
                    ->select(DB::raw('orders.id, order_status.v_status as status, IFNULL(sum(order_transactions.v_transaction_amount),0) as paid_amount, orders.d_total_price as need_pay,  orders.created_at as placed_date, DATE(orders.created_at) < DATE(NOW()) as is_old_date'))
                    ->join('order_status', 'order_status.id', '=', 'orders.i_order_status_id')
                    ->leftjoin('order_transactions', 'order_transactions.i_order_id', '=', 'orders.id')
                    ->whereNull('orders.deleted_at')
                    ->where('orders.is_delete', '0')
                    ->where('orders.e_request_type', 'Place Order')
                    ->groupBy('orders.id')
                    ->get();
            $summaryData['paid'] = 0;
            $summaryData['unpaid'] = 0;
            $summaryData['today'] = 0;

            foreach ($insightData as $key => $val) {
                if ($val->status == 'Paid') {
                    $summaryData['paid'] += $val->need_pay;
                }
                if ($val->status == 'Ready') {
                    if ($val->paid_amount < $val->need_pay) {
                        $summaryData['unpaid'] += $val->need_pay;
                    }
                }
                if ($val->is_old_date == 0) {
                    $summaryData['today'] += $val->need_pay;
                }
            }
        }

        $order_status = $order_status->pluck('v_status', 'id');
        if ($field == '') {
            if ($auth_user->e_user_type == 'Designer' || $auth_user->e_user_type == 'Quality Control' || $auth_user->e_user_type == 'Sampling User') {
                $hashids = new Hashids();
                return redirect(ADMIN_URL . 'orders/all');
            } else {
                return redirect(ADMIN_URL . 'orders/new');
            }
        }

        $turnaround = $this->getTurnaround();
        $field_change = ($field != '' && $field == 'ready') ? 'Completed' : $field;
        $title = ($field != '') ? 'Orders - ' . ucfirst($field_change) : 'Orders';

        $title = ($field == 'pending-on-qc') ? 'Pending on QC' : $title;
        return View('admin.orders.index', array('title' => $title, 'auth_user' => $auth_user, 'order_status' => $order_status, 'default_filter_field' => $field, 'default_filter_value' => $id, 'summaryData' => $summaryData, 'turnaround' => $turnaround));
    }

    public function anyListAjax($customer_id = '', Request $request) {
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $sortColumn = array('v_order_id', 'v_cust_id', 'request_type', DB::raw('(d_total_price + (CASE WHEN d_additional_cost != null THEN d_additional_cost ELSE 0 END) - (CASE WHEN d_discount_amount != null THEN d_discount_amount ELSE 0 END))'), 'v_turnaround', 'order_detail.v_application', 'order_as', 'created_at');
            if (isset($customer_id) && $customer_id != '') {
                if ($customer_id == 'remaining') {
                    $sortColumn = array('v_order_id', 'v_turnaround', 'created_at', 'i_designer_id', 'i_order_status_id', 'request_type', 'order_detail.v_application', DB::raw('(d_total_price + (CASE WHEN d_additional_cost != null THEN d_additional_cost ELSE 0 END) - (CASE WHEN d_discount_amount != null THEN d_discount_amount ELSE 0 END))'));
                } elseif ($customer_id == 'all' || $customer_id == 'archived') {
                    $sortColumn = array('v_order_id', 'v_cust_id', 'request_type', DB::raw('(d_total_price + (CASE WHEN d_additional_cost != null THEN d_additional_cost ELSE 0 END) - (CASE WHEN d_discount_amount != null THEN d_discount_amount ELSE 0 END))'), 'v_turnaround', 'order_detail.v_application', 'v_status', 'order_as', 'created_at');
                } elseif ($customer_id == 'design') {
                    // ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0))
                    $sortColumn = array('v_order_id', 'v_cust_id', '', '', '', 'd_discount_amount', DB::raw('(d_total_price + (CASE WHEN d_additional_cost != null THEN d_additional_cost ELSE 0 END) - (CASE WHEN d_discount_amount != null THEN d_discount_amount ELSE 0 END))'), 'created_at');
                }
            }
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            $sortColumn = array('v_order_id', 'request_type', 'v_turnaround', 'order_detail.v_application', 'created_at');
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Support' || auth()->guard('admin')->user()->e_user_type == 'Quality Control' || auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
            $sortColumn = array('v_order_id', 'v_cust_id', 'customers.v_company_name', 'request_type', 'd_total_price', 'v_turnaround', 'order_detail.v_application', 'order_as', 'created_at');
            if (isset($customer_id) && $customer_id != '') {
                if ($customer_id == 'remaining') {
                    $sortColumn = array('v_order_id', 'v_turnaround', 'created_at', 'i_designer_id', 'i_order_status_id', 'request_type', 'order_detail.v_application', 'd_total_price');
                }
            }
        }

        $query = new Orders;
        $query = $query->with(['order_status', 'designer' => function ($q) {
                $q = $q->select('id', 'v_username', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
            }]);

        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id');
        if ($customer_id != 'design') {
            $query = $query->leftJoin('order_applications', 'order_detail.v_application', '=', 'order_applications.id');
        }

        if ($auth_user->e_user_type == 'Admin') {
            $query = $query->with(['payment_transaction' => function ($q) {
                    $q = $q->where('v_transaction_status', 'Approved');
                }]);
        }

        if ($auth_user->e_user_type == 'Admin' || $auth_user->e_user_type == 'Support') {
            if (isset($customer_id) && $customer_id != '') {
                if ($customer_id == 'new' || $customer_id == 'paid') {
                    $status = OrderStatus::where('v_status', 'LIKE', '%' . ucfirst($customer_id) . '%')->first();
                    if (isset($status) && !empty($status)) {
                        $query = $query->where('i_order_status_id', $status->id);
                        $query = $query->where('is_delete', '0');
                    }
                    $query = $query->where('e_request_type', 'Place Order');
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                } elseif ($customer_id == 'ready' || $customer_id == 'monthly') {
                    $query = $query->where('i_order_status_id', '6');
                    $query = $query->where('is_delete', '0');
//                    $query = $query->where('e_request_type', 'Place Order');
                    $query = $query->where(function ($q) use ($data) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    });
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                    if ($customer_id == 'ready') {
                        //$query = $query->where('customers.e_allow_monthly_payment', '0');
                        $query = $query->where(function ($q) use ($data) {
                            $q->where('customers.e_allow_monthly_payment', '0')->orWhere('e_upfront_payment', '1');
                        });
                    } else {
                        $query = $query->where('customers.e_allow_monthly_payment', '1');
                        $query = $query->where('e_upfront_payment', '0');
                    }
                } elseif ($customer_id == 'in-process') {
                    $query = $query->wherein('i_order_status_id', [2, 3, 4, 5, 8, 10, 11, 13, 14]);
                    $query = $query->where('is_delete', '0');
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                    $query = $query->where('e_request_type', 'Place Order');
                } elseif ($customer_id == 'pending-on-qc') {
                    $order_ids = OrderDesignFiles::whereNull('v_designer_sample_file')->get()->unique('i_rel_id')->pluck('i_rel_id');

                    $query = $query->where(function ($q) use ($order_ids) {
                        $q->where('orders.is_sewout', '1')->whereNotIn('orders.id', $order_ids);
                    });
                    $query = $query->whereIn('i_order_status_id', [10, 11, 13, 14]);
                    $query = $query->orWhere(function ($q) {
                        $q->where('i_order_status_id', '7')->Where('is_paid_order_reopend', '3');
                    });
                    $query = $query->where('is_delete', '0');
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                    $query = $query->where('e_request_type', 'Place Order');
                } elseif ($customer_id == 'canceled') {
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                    $query = $query->where('orders.is_delete', '1');
                } elseif ($customer_id == 'remaining') {
                    $query = $query->where('is_delete', '0');
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                    $query = $query->wherein('i_order_status_id', [1, 2, 3, 4, 5, 8, 10, 11, 13, 14]);
                    $query = $query->where('e_request_type', 'Place Order');
                } elseif ($customer_id == 'sewout-in-process') {
                    $query = $query->where('is_delete', '0');
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                    $query = $query->where(['orders.is_sewout' => '1'])->whereIn('i_order_status_id', [10, 13, 14]);
                    $query = $query->where('e_request_type', 'Place Order');
                } elseif ($customer_id == 'all') {
                    //$query = $query->where('is_delete', '0');
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                    $query = $query->where('e_request_type', 'Place Order');
                } elseif ($customer_id == 'design') {
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                    $query = $query->where('is_cart_order', '1');
                } elseif ($customer_id == 'archived') {
                    $query = $query->where('e_request_type', 'Place Order');
                    $query = $query->where('orders.is_archived', '1');
                } else {
                    $query = $query->where('orders.is_archived', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                    $hashids = new Hashids();
                    $customer_id = $hashids->decode($customer_id)[0];
                    $query = $query->where('i_customer_id', $customer_id);
                    //$query = $query->where('is_delete', '0');
                    $query = $query->whereIn('e_request_type', ['Place Order', 'Get A Quote']);
                }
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
            $query = $query->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('customers.v_cust_id', $data['search']['value'])->orWhere(DB::raw('customers.v_company_name'), 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.request_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('d_total_price', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('order_as', 'LIKE', '%' . $data['search']['value'] . '%');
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
        if (isset($data['design_sku']) && $data['design_sku'] != '') {
            $query = $query->whereRaw('json_contains(order_detail.design_order_detail, \'[{"design_sku":"' . $data['design_sku'] . '"}]\')');
        }
        if (isset($data['start_date_filter']) && isset($data['end_date_filter'])) {
            $query = $query->whereBetween('orders.created_at', [date('Y-m-d', strtotime(trim($data['start_date_filter']))) . " 00:00:00", date('Y-m-d', strtotime(trim($data['end_date_filter']))) . " 23:59:59"]);
        }
        // if (isset($data['items']) && $data['items'] != '') {
        //     $query = $query->whereRaw('json_contains(order_detail.design_order_detail, \'[{"discount_price":"' . $data['items'] . '"}]\')');
        // }
        if (isset($data['discount_price']) && $data['discount_price'] != '') {
            $query->where(function ($q) use ($data) {
                $q->where(DB::raw('d_discount_amount'), 'LIKE', '%' . $data['discount_price'] . '%');
            });
        }
        if (isset($data['design_name_json']) && $data['design_name_json'] != '') {
            $query = $query->whereRaw('json_contains(order_detail.design_order_detail, \'[{"design_name":"' . $data['design_name_json'] . '"}]\')');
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

        if ($auth_user->e_user_type == 'Designer') {
            $query = $query->where('i_designer_id', $auth_user->id);
            $query = $query->where('e_request_type', 'Place Order')->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_designer_id', 'i_order_status_id', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'orders.order_as', 'order_applications.name as order_application_name', DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR)) AS total_remaining_time"));
        } else if ($auth_user->e_user_type == 'Sampling User') {
            $query = $query->where('orders.is_sewout', 1);
            $query = $query->where('e_request_type', 'Place Order')->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_designer_id', 'i_order_status_id', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'orders.order_as', 'order_applications.name as order_application_name', DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR)) AS total_remaining_time"));
        } else if ($auth_user->e_user_type == 'Quality Control') {
            $query = $query->where('qc_id', $auth_user->id);
            $query = $query->where('e_request_type', 'Place Order')->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_designer_id', 'i_order_status_id', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'orders.order_as', 'order_applications.name as order_application_name', DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR)) AS total_remaining_time"));
        } else {
            if ($customer_id == 'design') {
                $query = $query->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'e_request_type', 'i_order_status_id', 'is_paid_order_reopend', 'd_total_price', 'd_additional_cost', 'is_edited', 'd_reopen_date', 'd_additional_cost', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id', 'is_delete', 'orders.request_type', 'orders.d_discount_amount', 'customers.v_company_name', 'orders.order_as', 'orders.is_monthly_payment_paid', 'customers.e_allow_monthly_payment', DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR)) AS total_remaining_time"));
            } else {
                $query = $query->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'sampling_user_id', 'qc_id', 'e_request_type', 'i_order_status_id', 'is_paid_order_reopend', 'd_total_price', 'd_additional_cost', 'is_edited', 'd_reopen_date', 'd_additional_cost', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id', 'is_delete', 'orders.request_type', 'orders.d_discount_amount', 'customers.v_company_name', 'orders.order_as', 'order_applications.name as order_application_name', 'orders.is_monthly_payment_paid', 'customers.e_allow_monthly_payment', 'orders.is_sewout', 'v_completed_email_count', DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR)) AS total_remaining_time"), 'orders.is_on_hold');
            }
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
            if ($auth_user->e_user_type == 'Designer') {
                $query = $query->orderBy('total_remaining_time', 'asc');
            } elseif ($auth_user->e_user_type == 'Sampling User') {
                $query = $query->orderBy('total_remaining_time', 'asc');
            } elseif ($auth_user->e_user_type == 'Quality Control') {
                $query = $query->orderBy('total_remaining_time', 'asc');
            } else {
                // $query = $query->orderBy(DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR))"), 'asc');
                if ($customer_id == 'new' || $customer_id == 'in-process' || $customer_id == 'pending-on-qc' || $customer_id == 'remaining' || $customer_id == 'sewout-in-process') {
                    $query = $query->orderBy('total_remaining_time', 'asc');
                } else if ($customer_id == 'all') {
                    $query = $query->orderBy('orders.id', 'asc');
                } else {
                    $query = $query->orderBy('orders.updated_at', 'desc');
                }
            }
            // $query = $query->orderBy('order_detail.updated_at', 'desc');
        }
//        echo '<br/> $rec_per_page : ' . $rec_per_page . '<br/>';
//        $query = $query->toSql();
//        pr($query,1);
//        die;
        $records = $query->paginate($rec_per_page);
        $records = $records->toArray();

        $recordsData = array();
        if ($auth_user->e_user_type == 'Admin') {
            if ($customer_id == 'new') {
                Orders::join('order_dashboard_notifications', 'orders.id', '=', 'order_dashboard_notifications.i_order_id')->where('e_request_type', 'Place Order')->whereHas('order_detail')->where('i_order_status_id', 1)->where('is_delete', '0')->where('order_dashboard_notifications.i_user_id', auth()->guard('admin')->user()->id)->where('order_dashboard_notifications.e_read', '0')->update(['order_dashboard_notifications.e_read' => '1']);
            } elseif ($customer_id == 'ready') {
                Orders::join('order_dashboard_notifications', 'orders.id', '=', 'order_dashboard_notifications.i_order_id')->where('e_request_type', 'Place Order')->whereHas('order_detail')->where(function ($q1) {
//                        ->where('d_reopen_date', '!=', '')
                    $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                    $q1->where('i_order_status_id', 6);
                })->where('is_delete', '0')->where('order_dashboard_notifications.i_user_id', auth()->guard('admin')->user()->id)->where('order_dashboard_notifications.e_read', '0')->update(['order_dashboard_notifications.e_read' => '1']);
            } elseif ($customer_id == 'paid') {
                Orders::join('order_dashboard_notifications', 'orders.id', '=', 'order_dashboard_notifications.i_order_id')->where('e_request_type', 'Place Order')->whereHas('order_detail')->where(function ($q1) {
                    //                        ->where('d_reopen_date', '!=', '')
                    $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                    $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                })->where('is_delete', '0')->where('order_dashboard_notifications.i_user_id', auth()->guard('admin')->user()->id)->where('order_dashboard_notifications.e_read', '0')->update(['order_dashboard_notifications.e_read' => '1']);
            }
            $recordsData = $this->getListForAdmin($records, $customer_id);
        } elseif ($auth_user->e_user_type == 'Designer') {
            $recordsData = $this->getListForDesigner($records);
        } elseif ($auth_user->e_user_type == 'Support') {
            $recordsData = $this->getListForSupportUser($records, $customer_id);
        } elseif ($auth_user->e_user_type == 'Quality Control') {
            $recordsData = $this->getListForQualityControl($records, $customer_id);
        } elseif ($auth_user->e_user_type == 'Sampling User') {
            $recordsData = $this->getListForSamplingUser($records, $customer_id);
        }

        $return_data['data'] = $recordsData;
        $return_data['recordsTotal'] = $records['total'];
        $return_data['recordsFiltered'] = $records['total'];
        if (auth()->guard('admin')->user()->e_user_type != 'Designer' && auth()->guard('admin')->user()->e_user_type != 'Sampling User' && auth()->guard('admin')->user()->e_user_type != 'Quality Control') {
            $total_amount = 0;
            foreach ($records['data'] as $val):
                $total_amount += $val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0);
            endforeach;

            if ($customer_id == 'monthly') {
                $return_data['monthlytotalAmount'] = number_format($total_amount, 2);
            } else {
                $return_data['totalAmount'] = number_format($total_amount, 2);
            }
        }
        return $return_data;
    }

    public function getListForAdmin($records, $customer_id = '') {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            if (isset($customer_id) && $customer_id != '') {
                if ($customer_id == 'remaining') {
                    $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                    $turnaround = '';
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
                    $recordsData[$key][$index++] = $turnaround;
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

                    $remainingTime = '';
                    if ($createdAt > $currentDate) {
                        $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                        $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                        $Time = 'remain';
                    } else if ($createdAt <= $currentDate) {
                        $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                        $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                        $Time = 'delayed';
                    }
                    $remainingTime = $this->TimeToWords($remainingTime, $Time);
                    $recordsData[$key][$index++] = $remainingTime;
                    $recordsData[$key][$index++] = (isset($val['designer']['manager_name']) && $val['designer']['manager_name'] != '') ? '<span class="text-primary">' . $val['designer']['manager_name'] . '</span><br/><span>(' . $val['designer']['v_username'] . ')</span>' : '';
                    if ($val['is_delete'] == 1) {
                        $status = 'Canceled';
                    } else if ($val['is_on_hold'] == '1') {
                        $status = 'Hold';
                    } else if ($val['i_order_status_id'] == '4') {
                        $status = 'Designer Assigned';
                    } else if (in_array($val['i_order_status_id'], [2, 3, 5])) {
                        $status = 'In-Process';
                    } else if ($val['i_order_status_id'] == '8') {
                        $status = 'QC complete';
                    } else if ($val['i_order_status_id'] == '6') {
                        $status = 'Ready';
                    } else if ($val['i_order_status_id'] == '7') {
                        $status = 'Paid';
                    } else if ($val['i_order_status_id'] == '1') {
                        $status = 'New Order';
                    } else {
                        $status = 'In-Process';
                    }
                    $recordsData[$key][$index++] = '<span class="badge outline-badge-primary">' . $status . '</span>';
                    $recordsData[$key][$index++] = $val['request_type'];

                    if ($val['request_type'] == 'Embroidery') {
                        $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
                    } else if ($val['request_type'] == 'Vectors') {
                        $application = '<span class="badge outline-badge-dark">Vector Art</span>';
                    }
                    $recordsData[$key][$index++] = $application;
                    $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
                    $recordsData[$key][$index++] = "";
                } elseif ($customer_id == 'all' || $customer_id == 'archived') {
                    $rowColor = '';
                    $reopenOrder = '';
                    if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                        $orderReopenLog = OrderReopenLog::where('order_id', $val['id'])->count();
                        $reopenOrder = '<br> <span class="badge badge-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;"> Edit ' . $orderReopenLog . '</span>';
                    }

                    $recordsData[$key][$index++] = '<span class="row-type" row-color="' . $rowColor . '"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>' . $reopenOrder;
                    $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue fw-700">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span><br/><span class="font-blue fw-500">' . $val['v_company_name'] . '</span>';
                    // $recordsData[$key][$index++] = $val['v_company_name'];
                    $recordsData[$key][$index++] = $val['request_type'];
                    $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
                    $turnaround = '';
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
                    $recordsData[$key][$index++] = $turnaround;
                    if ($val['request_type'] == 'Embroidery') {
                        $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
                    } else if ($val['request_type'] == 'Vectors') {
                        $application = '<span class="badge outline-badge-dark">Vector Art</span>';
                    }
                    $recordsData[$key][$index++] = $application;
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
                    $class = ($val['order_as'] == 'Admin') ? "font-green" : "";
                    $recordsData[$key][$index++] = '<span class="' . $class . '">' . strtoupper($val['order_as']) . '</span>';
                    $recordsData[$key][$index++] = date(' j F, Y g:i A', strtotime($this->getTime($val['created_at'], '-330')));

                    $total = 0;
                    $action = '';
                    if ($val['is_delete'] == '0') {
                        /* if ($customer_id != 'new') {
                          $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/edit/' . $hashids->encode($val['order_id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';
                          $action .= '<a href="javascript:;" id="delete_record" rel="' . $hashids->encode($val['order_id']) . '" delete-url="' . ADMIN_URL . 'order/delete/' . $hashids->encode($val['order_id']) . '" class="btn btn-sm btn-outline-primary" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                          } */

                        if ($val['i_order_status_id'] == '7') {
                            if ($val['is_monthly_payment_paid'] == '0') {
                                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                                $refund = OrderRefund::select(DB::raw('SUM(v_refund_amount) as refund_amount'))->where('i_order_id', $val['order_id'])->where('v_refund_status', 'succeeded')->groupBy('i_order_id')->first();
                                $order_transactions = OrderTransactions::where('i_order_id', $val['order_id'])->where('v_transaction_status', 'Approved')->orderBy('id', 'desc')->first();
                                $total = $val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0);

                                $action .= '<a class="dropdown-item refund_btn" data-id="' . $val['v_order_id'] . '" rel="' . $hashids->encode($val['order_id']) . '" data-price = "' . $total . '" href="#" data-toggle="modal" data-payment="' . ((isset($order_transactions) && !empty($order_transactions)) ? $order_transactions['v_payment_id'] : '' ) . '" data-refund="' . ((isset($refund) && !empty($refund)) ? $refund['refund_amount'] : 0 ) . '" data-target="#refund_payment" title="Refund"><i class="fa fa-exchange"></i> Refund </a>';
                                $action .= '</div></div></div>';
                            } else {
                                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                            }
                        } else {
                            $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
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

                        $action .= '<a href="javascript:;" id="restore_record" rel="' . $hashids->encode($val['order_id']) . '" restore-url="' . ADMIN_URL . 'order/restore/' . $hashids->encode($val['order_id']) . '" class="dropdown-item" title="Restore"><i class="fa fa-repeat"></i> Restore </a>';
                        $action .= '</div></div></div>';
                    }
                    $recordsData[$key][$index++] = $action;
                } elseif ($customer_id == "design") {
                    $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                    $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue fw-700">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span><br/><span class="font-blue fw-500">' . $val['v_company_name'] . '</span>';

                    $orderDetail = [];
                    if ($val['design_order_detail'] != '') {
                        $orderDetail = json_decode($val['design_order_detail']);
                        if (json_last_error() !== 0) {
                            $orderDetail[] = $val['design_order_detail'];
                        }
                    }
                    $sku = '<a class="design-show hide_content" data-id="' . $hashids->encode($orderDetail['0']->design_id) . '" href="javascript:;" data-toggle="modal" >' . $orderDetail['0']->design_sku . '</a>';
                    $recordsData[$key][$index++] = '<span class="row-type">' . ((count($orderDetail) > 1) ? $sku . '<span class="text-default"> +' . (count($orderDetail) - 1) . 'More </span>' : $sku) . '</span>';
                    $recordsData[$key][$index++] = '<span class="row-type">' . ((count($orderDetail) > 1) ? MULTIPLE_DESIGNS : $orderDetail['0']->design_name) . '</span>';
                    $recordsData[$key][$index++] = '<span class="row-type">' . count($orderDetail) . '</span>';
                    $recordsData[$key][$index++] = '<span class="row-type">' . ($val['d_discount_amount'] > 0 ? '$' . $val['d_discount_amount'] : '-') . '</span>';
                    $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
                    $recordsData[$key][$index++] = date(' j F, Y g:i A', strtotime($this->getTime($val['created_at'], '-330')));
                    $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                    $recordsData[$key][$index++] = $action;
                } elseif ($customer_id == "pending-on-qc") {
                    $rowColor = '';
                    $reopenOrder = '';
                    if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                        $orderReopenLog = OrderReopenLog::where('order_id', $val['id'])->count();
                        $reopenOrder = '<br> <span class="badge badge-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;">Edit ' . $orderReopenLog . '</span>';
                    }

                    $recordsData[$key][$index++] = '<span class="row-type" row-color="' . $rowColor . '"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>' . $reopenOrder;
                    $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue fw-700">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span><br/><span class="font-blue fw-500">' . $val['v_company_name'] . '</span>';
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

                    $remainingTime = '';
                    if ($createdAt > $currentDate) {
                        $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                        $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                        $Time = 'remain';
                    } else if ($createdAt <= $currentDate) {
                        $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                        $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                        $Time = 'delayed';
                    }
                    $remainingTime = $this->TimeToWords($remainingTime, $Time);
                    $recordsData[$key][$index++] = $remainingTime;
                    // $recordsData[$key][$index++] = $val['v_company_name'];
                    $recordsData[$key][$index++] = $val['request_type'];

//                    $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
//                    if ($val['v_turnaround'] == '1') {
//                        $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
//                    } else if ($val['v_turnaround'] == '2') {
//                        $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
//                    } else {
//                        $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
//                    }
//                    $recordsData[$key][$index++] = $turnaround;
//                    // $recordsData[$key][$index++] = '<span class="badge outline-badge-primary">Pending From QC</span>';
//                    if ($val['request_type'] == 'Embroidery') {
//                        $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
//                    } else if ($val['request_type'] == 'Vectors') {
//                        $application = '<span class="badge outline-badge-dark">Vector Art</span>';
//                    }
//                    $recordsData[$key][$index++] = $application;
//                    $class = ($val['order_as'] == 'Admin') ? "font-green" : "";
//                    $recordsData[$key][$index++] = '<span class="' . $class . '">' . strtoupper($val['order_as']) . '</span>';
//                    $recordsData[$key][$index++] = date(' j F, Y g:i A', strtotime($this->getTime($val['created_at'], '-330')));

                    $total = 0;
                    $action = '';
                    if ($val['is_delete'] == '0') {
                        /* if ($customer_id != 'new') {
                          $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/edit/' . $hashids->encode($val['order_id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';
                          $action .= '<a href="javascript:;" id="delete_record" rel="' . $hashids->encode($val['order_id']) . '" delete-url="' . ADMIN_URL . 'order/delete/' . $hashids->encode($val['order_id']) . '" class="btn btn-sm btn-outline-primary" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                          } */

                        if ($customer_id == 'paid') {
                            if ($val['is_monthly_payment_paid'] == '0') {
                                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                                $refund = OrderRefund::select(DB::raw('SUM(v_refund_amount) as refund_amount'))->where('i_order_id', $val['order_id'])->where('v_refund_status', 'succeeded')->groupBy('i_order_id')->first();
                                $order_transactions = OrderTransactions::where('i_order_id', $val['order_id'])->where('v_transaction_status', 'Approved')->orderBy('id', 'desc')->first();
                                $total = $val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0);

                                $action .= '<a class="dropdown-item refund_btn" data-id="' . $val['v_order_id'] . '" rel="' . $hashids->encode($val['order_id']) . '" data-price = "' . $total . '" href="#" data-toggle="modal" data-payment="' . ((isset($order_transactions) && !empty($order_transactions)) ? $order_transactions['v_payment_id'] : '' ) . '" data-refund="' . ((isset($refund) && !empty($refund)) ? $refund['refund_amount'] : 0 ) . '" data-target="#refund_payment" title="Refund"><i class="fa fa-exchange"></i> Refund </a>';
                                $action .= '</div></div></div>';
                            } else {
                                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                            }
                        } else {
                            $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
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

                        $action .= '<a href="javascript:;" id="restore_record" rel="' . $hashids->encode($val['order_id']) . '" restore-url="' . ADMIN_URL . 'order/restore/' . $hashids->encode($val['order_id']) . '" class="dropdown-item" title="Restore"><i class="fa fa-repeat"></i> Restore </a>';
                        $action .= '</div></div></div>';
                    }
                    $recordsData[$key][$index++] = $action;
                } elseif ($customer_id == "in-process") {

                    $rowColor = '';
                    $reopenOrder = '';
                    if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                        $orderReopenLog = OrderReopenLog::where('order_id', $val['id'])->count();
                        $reopenOrder = '<br> <span class="badge badge-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;">Edit ' . $orderReopenLog . '</span>';
                    }

                    $recordsData[$key][$index++] = '<span class="row-type" row-color="' . $rowColor . '"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>' . $reopenOrder;
                    $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue fw-700">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span><br/><span class="font-blue fw-500">' . $val['v_company_name'] . '</span>';
                    // $recordsData[$key][$index++] = $val['v_company_name'];
                    $recordsData[$key][$index++] = $val['request_type'];
                    $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
                    $turnaround = '';
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
                    $recordsData[$key][$index++] = $turnaround;
                    if ($val['request_type'] == 'Embroidery') {
                        $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
                    } else if ($val['request_type'] == 'Vectors') {
                        $application = '<span class="badge outline-badge-dark">Vector Art</span>';
                    }
                    $recordsData[$key][$index++] = $application;
                    // $class = ($val['order_as'] == 'Admin') ? "font-green" : "";
                    // $recordsData[$key][$index++] = '<span class="' . $class . '">' . strtoupper($val['order_as']) . '</span>';

                    $class = ($val['order_as'] == 'Admin') ? "font-green" : "";
                    $admin_user_paused = '';
                    $admin_status = '';
                    if (($val['i_order_status_id'] == 5 || ($val['i_order_status_id'] == 7 && $val['is_paid_order_reopend'] == 1)) && (isset($val['i_designer_id']) && $val['i_designer_id'] != '')) {
                        $admin_status .= '<span class="badge outline-badge-warning">Designing in-process</span><br>';
                        $isPaused = AdminUserTimeTracking::where(['order_id' => $val['order_id']])->where('admin_user_role', 'Designer')->where('admin_user_id', $val['i_designer_id'])->orderBy('id', 'desc')->first();
                        if (!isset($isPaused)) {
                            $admin_user_paused = '<span class="badge outline-badge-primary">In-queue</span>';
                        } else if (isset($isPaused->upload_time) && $isPaused->upload_time != null) {
                            $admin_user_paused = '<span class="badge outline-badge-primary">Paused</span>';
                        } else {
                            $admin_user_paused = '<span class="badge outline-badge-danger">Working</span>';
                        }
                        $admin_status .= $admin_user_paused;
                    } elseif (($val['i_order_status_id'] == 10 || ($val['i_order_status_id'] == 7 && $val['is_paid_order_reopend'] == 3)) && ((isset($val['design_files']['v_designer_sample_file']) && $val['design_files']['v_designer_sample_file'] != '' && $val['is_sewout'] == 1) || $val['is_sewout'] == 0)) {
                        $admin_status .= '<span class="badge outline-badge-warning"> Qc in-process</span><br>';
                        $isPaused = AdminUserTimeTracking::where(['order_id' => $val['order_id']])->where('admin_user_role', 'Quality Control')->where('admin_user_id', $val['qc_id'])->orderBy('id', 'desc')->first();
                        if (!isset($isPaused)) {
                            $admin_user_paused = '<span class="badge outline-badge-primary">In-queue</span>';
                        } else if (isset($isPaused->upload_time) && $isPaused->upload_time != null) {
                            $admin_user_paused = '<span class="badge outline-badge-primary">Paused</span>';
                        } else {
                            $admin_user_paused = '<span class="badge outline-badge-danger">Working</span>';
                        }
                        $admin_status .= $admin_user_paused;
                    } elseif ($val['i_order_status_id'] == 10 || ($val['i_order_status_id'] == 7 && $val['is_paid_order_reopend'] == 3)) {
                        $admin_status .= '<span class="badge outline-badge-warning"> Sampling in-process/Qc in-process </span><br>';
                        $isPaused = AdminUserTimeTracking::where(['order_id' => $val['order_id']])->where('admin_user_role', 'Sampling User')->where('admin_user_id', $val['sampling_user_id'])->orderBy('id', 'desc')->first();
                        if (!isset($isPaused)) {
                            $admin_user_paused = '<span class="badge outline-badge-primary">In-queue</span>';
                        } else if (isset($isPaused->upload_time) && $isPaused->upload_time != null) {
                            $admin_user_paused = '<span class="badge outline-badge-primary">Paused</span>';
                        } else {
                            $admin_user_paused = '<span class="badge outline-badge-danger">Working</span>';
                        }
                        $admin_status .= $admin_user_paused;
                    } elseif ($val['i_order_status_id'] == 8 || ($val['i_order_status_id'] == 7 && $val['is_paid_order_reopend'] == 2)) {
                        $admin_status .= '<span class="badge outline-badge-warning"> Approval pending </span>';
                    } elseif (($val['i_designer_id'] == null || $val['i_designer_id'] == '') && $val['i_order_status_id'] == 5) {
                        $admin_status .= '<span class="badge outline-badge-warning"> Assign admin-pending </span>';
                    }
                    $recordsData[$key][$index++] = $admin_status;
                    $recordsData[$key][$index++] = date(' j F, Y g:i A', strtotime($this->getTime($val['created_at'], '-330')));

                    $total = 0;
                    $action = '';
                    if ($val['is_delete'] == '0') {
                        /* if ($customer_id != 'new') {
                          $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/edit/' . $hashids->encode($val['order_id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';
                          $action .= '<a href="javascript:;" id="delete_record" rel="' . $hashids->encode($val['order_id']) . '" delete-url="' . ADMIN_URL . 'order/delete/' . $hashids->encode($val['order_id']) . '" class="btn btn-sm btn-outline-primary" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                          } */

                        if ($customer_id == 'paid') {
                            if ($val['is_monthly_payment_paid'] == '0') {
                                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                                $refund = OrderRefund::select(DB::raw('SUM(v_refund_amount) as refund_amount'))->where('i_order_id', $val['order_id'])->where('v_refund_status', 'succeeded')->groupBy('i_order_id')->first();
                                $order_transactions = OrderTransactions::where('i_order_id', $val['order_id'])->where('v_transaction_status', 'Approved')->orderBy('id', 'desc')->first();
                                $total = $val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0);

                                $action .= '<a class="dropdown-item refund_btn" data-id="' . $val['v_order_id'] . '" rel="' . $hashids->encode($val['order_id']) . '" data-price = "' . $total . '" href="#" data-toggle="modal" data-payment="' . ((isset($order_transactions) && !empty($order_transactions)) ? $order_transactions['v_payment_id'] : '' ) . '" data-refund="' . ((isset($refund) && !empty($refund)) ? $refund['refund_amount'] : 0 ) . '" data-target="#refund_payment" title="Refund"><i class="fa fa-exchange"></i> Refund </a>';
                                $action .= '</div></div></div>';
                            } else {
                                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                            }
                        } else if ($customer_id == 'ready') {
                            $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';

                            $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                            if ($val['i_order_status_id'] == '6' && $val['e_allow_monthly_payment'] == '0') {
                                $action .= '<a class="edit dropdown-item" href="javascript: void(0);" data-type="" id="send_completed_email" data-url="' . ADMIN_URL . 'order/send-completed-email/' . $hashids->encode($val['order_id']) . '" style="margin-bottom: 0;"><i class="fa fa-envelope"></i> Send Email</a>';
                            }
                            $action .= '</div></div></div>';
                            // $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View1 </a>';
                        } else {
                            $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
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

                        $action .= '<a href="javascript:;" id="restore_record" rel="' . $hashids->encode($val['order_id']) . '" restore-url="' . ADMIN_URL . 'order/restore/' . $hashids->encode($val['order_id']) . '" class="dropdown-item" title="Restore"><i class="fa fa-repeat"></i> Restore </a>';
                        $action .= '</div></div></div>';
                    }
                    $recordsData[$key][$index++] = $action;
                } else {
                    $rowColor = '';
                    $reopenOrder = '';
                    if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                        $orderReopenLog = OrderReopenLog::where('order_id', $val['id'])->count();
                        $reopenOrder = '<br> <span class="badge badge-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;">Edit ' . $orderReopenLog . '</span>';
                    }

                    $recordsData[$key][$index++] = '<span class="row-type" row-color="' . $rowColor . '"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>' . $reopenOrder;
                    $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue fw-700">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span><br/><span class="font-blue fw-500">' . $val['v_company_name'] . '</span>';
                    // $recordsData[$key][$index++] = $val['v_company_name'];
                    $recordsData[$key][$index++] = $val['request_type'];
                    $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';

                    $turnaround = '';
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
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

                    $total = 0;
                    $action = '';
                    if ($val['is_delete'] == '0') {
                        /* if ($customer_id != 'new') {
                          $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/edit/' . $hashids->encode($val['order_id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';
                          $action .= '<a href="javascript:;" id="delete_record" rel="' . $hashids->encode($val['order_id']) . '" delete-url="' . ADMIN_URL . 'order/delete/' . $hashids->encode($val['order_id']) . '" class="btn btn-sm btn-outline-primary" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                          } */

                        if ($customer_id == 'paid') {
                            if ($val['is_monthly_payment_paid'] == '0') {
                                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                                $refund = OrderRefund::select(DB::raw('SUM(v_refund_amount) as refund_amount'))->where('i_order_id', $val['order_id'])->where('v_refund_status', 'succeeded')->groupBy('i_order_id')->first();
                                $order_transactions = OrderTransactions::where('i_order_id', $val['order_id'])->where('v_transaction_status', 'Approved')->orderBy('id', 'desc')->first();
                                $total = $val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0);

                                $action .= '<a class="dropdown-item refund_btn" data-id="' . $val['v_order_id'] . '" rel="' . $hashids->encode($val['order_id']) . '" data-price = "' . $total . '" href="#" data-toggle="modal" data-payment="' . ((isset($order_transactions) && !empty($order_transactions)) ? $order_transactions['v_payment_id'] : '' ) . '" data-refund="' . ((isset($refund) && !empty($refund)) ? $refund['refund_amount'] : 0 ) . '" data-target="#refund_payment" title="Refund"><i class="fa fa-exchange"></i> Refund </a>';
                                $action .= '</div></div></div>';
                            } else {
                                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                            }
                        } else if ($customer_id == 'ready') {
                            $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';

                            $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                            if ($val['i_order_status_id'] == '6' && $val['e_allow_monthly_payment'] == '0') {
                                $completed_email_class = 'hide';
                                if ($val['v_completed_email_count'] > 0) {
                                    $completed_email_class = '';
                                }
                                if ($val['v_completed_email_count'] == 1) {
                                    $file_count_time = 'time';
                                } else {
                                    $file_count_time = 'times';
                                }
                                $action .= '<a class="edit dropdown-item" href="javascript: void(0);" data-type="" id="send_completed_email" data-url="' . ADMIN_URL . 'order/send-completed-email/' . $hashids->encode($val['order_id']) . '" style="margin-bottom: 0;" data-id="' . $hashids->encode($val['order_id']) . '" ><i class="fa fa-envelope"></i> Send Email <span class="' . $completed_email_class . '" id="completed_email_' . $hashids->encode($val['order_id']) . '">(' . $val['v_completed_email_count'] . ' ' . $file_count_time . ')</span> </a>';
                            }
                            $action .= '</div></div></div>';
                            // $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View1 </a>';
                        } else {
                            $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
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

                        $action .= '<a href="javascript:;" id="restore_record" rel="' . $hashids->encode($val['order_id']) . '" restore-url="' . ADMIN_URL . 'order/restore/' . $hashids->encode($val['order_id']) . '" class="dropdown-item" title="Restore"><i class="fa fa-repeat"></i> Restore </a>';
                        $action .= '</div></div></div>';
                    }
                    $recordsData[$key][$index++] = $action;
                }
            }
        }

        return $recordsData;
    }

    public function changeDesignBgStatus(Request $request, $order_id = '') {
        $data = $request->all();
        $hashids = new Hashids();

        if ($order_id != '' && $data['status'] != '') {
            $id = $hashids->decode($order_id)[0];
            $order = Orders::where('id', $id)->where('is_delete', '0')->first();
            if (isset($order) && !empty($order)) {
                $order->change_design_bg_status = $data['status'];
                if ($order->save()) {
                    return 'TRUE';
                }
            } else {
                return 'FALSE';
            }
        }
        return 'FALSE';
    }

    public function orderPaymentRefund(Request $request, $order_id = '') {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $order = Orders::where('id', $order_id)->where('is_delete', '0')->first();
        if ($order) {
            if ((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')) {
//                $order_transactions = OrderTransactions::where('i_order_id', $order['id'])->where('v_transaction_status', 'Approved')->orderBy('id', 'desc')->where('e_payment_method', 'Stripe')->where('is_for_sewout', '0')->first();
                $order_transactions = OrderTransactions::where('i_order_id', $order['id'])->where('v_transaction_status', 'Approved')->orderBy('id', 'desc')->where('is_for_sewout', '0')->first();

                if ($order_transactions) {
                    $data = $request->all();
                    if ($order_transactions['e_payment_method'] == 'Stripe') {
                        require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
                        $secretKey = getStripeKey('secret');
                        \Stripe\Stripe::setApiKey($secretKey);
                        try {
                            $response = \Stripe\Refund::create([
                                        'amount' => ($data['refund_amount'] * 100),
                                        'payment_intent' => $order_transactions['v_payment_id'],
                            ]);
                            if ($response) {
                                $order->d_refund_amount = $order->d_refund_amount + ($response->amount / 100);
                                $order->save();
                                $refund = new OrderRefund();
                                $refund->i_order_id = $order['id'];
                                $refund->e_order_type = $order['request_type'];
                                $refund->v_refund_id = $response->id;
                                $refund->v_refund_amount = ($response->amount / 100);
                                $refund->v_refund_currency = $response->currency;
                                $refund->v_refund_status = $response->status;
                                $refund->e_payment_method = "Stripe";
                                $refund->created_at = Carbon::now();
                                if ($refund->save()) {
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
                    } elseif ($order_transactions['e_payment_method'] == 'PayPal') {
                        require_once ( base_path('app/Libraries/PayPal/vendor/autoload.php'));
                        $client_id = $clientSecretKey = '';

                        $payPalDetail = [];
                        $payPalDetail = getPayPalKey();
                        $client_id = $payPalDetail['client_id'];
                        $clientSecretKey = $payPalDetail['clientSecretKey'];

                        $apiContext = new \PayPal\Rest\ApiContext(
                                new \PayPal\Auth\OAuthTokenCredential(
                                        $client_id, $clientSecretKey
                                )
                        );
                        $apiContext->setConfig([
                            'mode' => $payPalDetail['mode']
                        ]);

                        $payment = \PayPal\Api\Payment::get($order_transactions['v_payment_id'], $apiContext);

                        $amt = new \PayPal\Api\Amount();
                        $amt->setCurrency('USD')->setTotal($data['refund_amount']);

                        $refund = new \PayPal\Api\Refund();
                        $refund->setAmount($amt);

                        if ($payment->transactions[0]->related_resources[0]->sale->id) {
                            $saleId = $payment->transactions[0]->related_resources[0]->sale->id;
                            $sale = new \PayPal\Api\Sale();
                            $sale->setId($saleId);
                        }

                        try {
                            if ($sale)
                                $refundedSale = $sale->refund($refund, $apiContext);
                            if ($refundedSale) {
                                $order->d_refund_amount = $order->d_refund_amount + ($refundedSale->amount->total);
                                $order->save();

                                $refund = new OrderRefund();
                                $refund->i_order_id = $order['id'];
                                $refund->e_order_type = $order['request_type'];
                                $refund->v_refund_id = $refundedSale->id;
                                $refund->v_refund_amount = ($refundedSale->amount->total);
                                $refund->v_refund_currency = $refundedSale->amount->currency;
                                $refund->v_refund_status = $refundedSale->state;
                                $refund->e_payment_method = "Paypal";
                                $refund->created_at = Carbon::now();
                                if ($refund->save()) {
                                    return 'TRUE';
                                } else {
                                    return 'FALSE';
                                }
                            } else {
                                return 'FALSE';
                            }
                        } catch (\PayPal\Exception\PayPalConnectionException $ex) {
                            $res = $ex->getData();
                            $res = json_decode($res, true);
                            return ($ex->getMessage() != '') ? 'Please check refund Amount' : '';
                        }
                    }
                } else {
                    return 'FALSE';
                }
            } else {
                return 'UNATHORIZED';
            }
        } else {
            return 'FALSE';
        }
    }

    public function getListForDesigner($records) {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            $reopenOrder = '';
            if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                $reopenOrder = '<br> <span class="badge badge-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;width: 164px;"> Edit request</span>';
            }

            $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>' . $reopenOrder;
            $recordsData[$key][$index++] = $val['request_type'];

            $turnaround = '';
            if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                if ($val['v_turnaround'] == '1') {
                    $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                } else if ($val['v_turnaround'] == '2') {
                    $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                } else {
                    $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                }
            }
            $recordsData[$key][$index++] = $turnaround;
            if ($val['request_type'] == 'Embroidery') {
                $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
            } else if ($val['request_type'] == 'Vectors') {
                $application = '<span class="badge outline-badge-dark">Vector Art</span>';
            }
            $recordsData[$key][$index++] = $application;

            $remainingTime = '';
            /* if (isset($val['i_order_status_id']) && in_array($val['i_order_status_id'], [1, 2, 3, 4, 5])) { */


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

            if ($createdAt > $currentDate) {
                $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                $Time = 'remain';
            } else if ($createdAt <= $currentDate) {
                $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                $Time = 'delayed';
            }
            $remainingTime = $this->TimeToWords($remainingTime, $Time);
            /* } */
            $recordsData[$key][$index++] = $remainingTime;

            $action = '<a class="edit btn btn-sm btn-outline-primary mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View">View </a>';

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function getListForSupportUser($records, $customer_id = '') {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            if ($customer_id == 'remaining') {
                $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                $turnaround = '';
                if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                    if ($val['v_turnaround'] == '1') {
                        $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                    } else if ($val['v_turnaround'] == '2') {
                        $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    } else {
                        $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    }
                }
                $recordsData[$key][$index++] = $turnaround;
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

                $remainingTime = '';
                if ($createdAt > $currentDate) {
                    $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                    $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                    $Time = 'remain';
                } else if ($createdAt <= $currentDate) {
                    $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                    $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                    $Time = 'delayed';
                }
                $remainingTime = $this->TimeToWords($remainingTime, $Time);
                $recordsData[$key][$index++] = $remainingTime;
                $recordsData[$key][$index++] = (isset($val['designer']['manager_name']) && $val['designer']['manager_name'] != '') ? '<span class="text-primary">' . $val['designer']['manager_name'] . '</span><br/><span>(' . $val['designer']['v_username'] . ')</span>' : '';
                if ($val['is_delete'] == 1) {
                    $status = 'Canceled';
                } else if ($val['is_on_hold'] == '1') {
                    $status = 'Hold';
                } elseif ($val['i_order_status_id'] == '4') {
                    $status = 'Designer Assigned';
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
                $recordsData[$key][$index++] = $val['request_type'];

                if ($val['request_type'] == 'Embroidery') {
                    $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
                } else if ($val['request_type'] == 'Vectors') {
                    $application = '<span class="badge outline-badge-dark">Vector Art</span>';
                }
                $recordsData[$key][$index++] = $application;
                $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
                $recordsData[$key][$index++] = "";
            } else {
                $reopenOrder = '';
                if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                    $reopenOrder = '<br> <span class="badge badge-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;"> Edit request</span>';
                }

                $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>' . $reopenOrder;
                $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue fw-700">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span><br/><span class="font-blue fw-500">' . $val['v_company_name'] . '</span>';
                // $recordsData[$key][$index++] = $val['v_company_name'];
                $recordsData[$key][$index++] = $val['request_type'];
                $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';

                $turnaround = '';
                if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                    if ($val['v_turnaround'] == '1') {
                        $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                    } else if ($val['v_turnaround'] == '2') {
                        $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    } else {
                        $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    }
                }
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
                // $remainingTime = '';
                // /*if (isset($val['i_order_status_id']) && in_array($val['i_order_status_id'], [1, 2, 3, 4, 5])) {*/
                //     $needTime = 0;
                //     if ($val['v_turnaround'] == '1') {
                //         $needTime = 8;
                //     } else if ($val['v_turnaround'] == '2') {
                //         $needTime = 24;
                //     } else if ($val['v_turnaround'] == '3') {
                //         $needTime = 48;
                //     }
                //     $createdAt = Carbon::parse($val['order_created_at'])->addHours($needTime);
                //     $currentDate = Carbon::now();
                //     if ($createdAt > $currentDate) {
                //         $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                //         $remainingTime = $createdAt->diff($currentDate)->format('%H:%I');
                //         $Time = 'remain';
                //     } else if ($createdAt <= $currentDate) {
                //         $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                //         $remainingTime = $createdAt->diff($currentDate)->format('%H:%I');
                //         $Time = 'delayed';
                //     }
                //     $remainingTime = $this->TimeToWords($remainingTime, $Time);
                // /*}*/
                // $recordsData[$key][$index++] = $remainingTime;

                $action = '<a class="edit btn btn-sm btn-outline-primary mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View">View </a>';
                $recordsData[$key][$index++] = $action;
            }
        }

        return $recordsData;
    }

    public function getListForQualityControl($records) {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            $reopenOrder = '';
            if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                $reopenOrder = '<br> <span class="badge badge-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;width:164px;"> Edit request </span>';
            }

            $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>' . $reopenOrder;
            $recordsData[$key][$index++] = $val['request_type'];

            $turnaround = '';
            if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                if ($val['v_turnaround'] == '1') {
                    $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                } else if ($val['v_turnaround'] == '2') {
                    $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                } else {
                    $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                }
            }
            $recordsData[$key][$index++] = $turnaround;
            if ($val['request_type'] == 'Embroidery') {
                $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
            } else if ($val['request_type'] == 'Vectors') {
                $application = '<span class="badge outline-badge-dark">Vector Art</span>';
            }
            $recordsData[$key][$index++] = $application;

            $remainingTime = '';
            /* if (isset($val['i_order_status_id']) && in_array($val['i_order_status_id'], [1, 2, 3, 4, 5])) { */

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

            if ($createdAt > $currentDate) {
                $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                $Time = 'remain';
            } else if ($createdAt <= $currentDate) {
                $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                $Time = 'delayed';
            }
            $remainingTime = $this->TimeToWords($remainingTime, $Time);
            /* } */
            $recordsData[$key][$index++] = $remainingTime;

            $action = '<a class="edit btn btn-sm btn-outline-primary mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View">View </a>';

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function getListForSamplingUser($records) {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            $reopenOrder = '';
            if ($val['d_reopen_date'] !== null && $val['d_reopen_date'] != '') {
                $reopenOrder = '<br> <span class="label label-sm label-danger" style="font-size: 13px; margin-top: 5px;display: block;padding: 3px 6px 3px 6px;"> Edit request </span>';
            }

            $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>' . $reopenOrder;
            $recordsData[$key][$index++] = $val['request_type'];

            $turnaround = '';
            if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                if ($val['v_turnaround'] == '1') {
                    $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                } else if ($val['v_turnaround'] == '2') {
                    $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                } else {
                    $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                }
            }
            $recordsData[$key][$index++] = $turnaround;
            if ($val['request_type'] == 'Embroidery') {
                $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
            } else if ($val['request_type'] == 'Vectors') {
                $application = '<span class="badge outline-badge-dark">Vector Art</span>';
            }
            $recordsData[$key][$index++] = $application;

            $remainingTime = '';
            /* if (isset($val['i_order_status_id']) && in_array($val['i_order_status_id'], [1, 2, 3, 4, 5])) { */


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

            if ($createdAt > $currentDate) {
                $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                $Time = 'remain';
            } else if ($createdAt <= $currentDate) {
                $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                $Time = 'delayed';
            }
            $remainingTime = $this->TimeToWords($remainingTime, $Time);
            /* } */
            $recordsData[$key][$index++] = $remainingTime;

            $action = '<a class="edit btn btn-sm btn-outline-primary mb-1" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"> View </a>';

            $recordsData[$key][$index++] = $action;
        }

        return $recordsData;
    }

    public function orderDetail($id, $chat = '') {

        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        /* if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
          $record = Orders::where('id', $id)->where('i_designer_id', auth()->guard('admin')->user()->id)->first();
          if (empty($record)) {
          Session::flash('error-message', 'You are not authorized to access this Order Id.');
          return redirect(ADMIN_PATH . 'dashboard');
          }
          } */
        if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
//            $record = Orders::where('id', $id)->where('qc_id', auth()->guard('admin')->user()->id)->first();
            $record = Orders::where('id', $id)->first();
            if (empty($record)) {
                Session::flash('error-message', 'You are not authorized to access this Order Id.');
                return redirect(ADMIN_PATH . 'dashboard');
            }
        }
        if (auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
            $record = Orders::where('id', $id)->where('is_sewout', 1)->first();
            if (empty($record)) {
                Session::flash('error-message', 'You are not authorized to access this Order Id.');
                return redirect(ADMIN_PATH . 'dashboard');
            }
        }
        $record = Orders::where('id', $id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->with(['customer', 'order_status', 'payment_transaction', 'order_detail', 'order_status_history', 'admin_user_time_tracking', 'admin_users_time_tracking', 'designer_files', 'designer' => function ($q) {
                        $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
                    }, 'order_comments' => function ($q) {
                        $q = $q->select('id', 'i_order_id', 'comment_for', 'i_designer_id', 'i_customer_id', 'i_adminuser_id', 'v_comments', 'v_edit_comments', 'designer_e_read', 'v_attachments', 'v_edit_attachment', 'e_page', 'e_read', 'e_read_time', 'created_at')->orderBy('created_at', 'asc')->with('support:v_firstname,v_lastname');
                    }])->whereHas('order_detail')->first();

        if (!isset($record) && empty($record)) {
            return redirect(ADMIN_URL . 'orders/new');
        }
        $orderChatCount = OrderComments::where('i_order_id', $record->id)->whereNull('i_adminuser_id')->where(['e_read' => '0'])->count();

        $customerInfo = Orders::where('i_customer_id', $record->i_customer_id)->where('e_request_type', 'Place Order')->count();

        if ($customerInfo <= 5) {
            $record['new_customer'] = TRUE;
        }
        if (empty($record->d_reopen_date)) {
            $designers = Admin::where('e_status', 'Active')->whereIn('e_user_type', ['Designer', 'Quality Control'])->select(DB::raw('CONCAT(v_firstname, " ", v_lastname) as v_name'), 'id', 'e_user_type')->orderBy('e_user_type')->get();
            $designersName = Admin::whereIn('e_user_type', ['Sampling User', 'Designer', 'Quality Control'])->select(DB::raw('CONCAT(v_firstname, " ", v_lastname) as v_name'), 'id', 'e_user_type')->orderBy('e_user_type')->get();
        } else {
            $designers = Admin::where('e_status', 'Active')->whereIn('e_user_type', ['Designer', 'Quality Control'])->select(DB::raw('CONCAT(v_firstname, " ", v_lastname) as v_name'), 'id', 'e_user_type')->orderBy('e_user_type')->get();
            $designersName = Admin::whereIn('e_user_type', ['Sampling User', 'Designer', 'Quality Control'])->select(DB::raw('CONCAT(v_firstname, " ", v_lastname) as v_name'), 'id', 'e_user_type')->orderBy('e_user_type')->get();
        }


        if ($record['is_cart_order'] == '1') {
            $orderOptions = $this->getOrderOption();
            $orderView = 'admin.orders.design_detail';
        } else {
            if ($record['request_type'] == 'Embroidery') {
                $orderOptions = $this->getOrderOption();
                $orderView = 'admin.orders.detail';
                if (in_array(auth()->guard('admin')->user()->e_user_type, ['Designer', 'Quality Control', 'Sampling User'])) {
                    $orderView = 'admin.orders.detail_user';
                }
            } else if ($record['request_type'] == 'Vectors') {
                $orderOptions = $this->getVectorOrderOption();
                $orderView = 'admin.vector_orders.detail';
                if (in_array(auth()->guard('admin')->user()->e_user_type, ['Designer'])) {
                    $orderView = 'admin.vector_orders.detail_user';
                }
            }
        }

        //Sewout Deatils
        $sewout_used = '';
        $sewout_paid_label = '';
        if ($record->is_sewout == '1' && !empty($record->sewout_option_id)) {
            $sewout_record = Sewout::find($record->sewout_option_id);
            $sewout_used = ($sewout_record) ? $sewout_record->name : '';
            $sewout_paid = OrderTransactions::where('i_order_id', $record->id)->where('is_for_sewout', '1')->where('v_transaction_status', 'Approved')->count();
            if ($sewout_paid > 0) {
                $sewout_paid_label = 'Paid';
            }
        }
        // OrderComments::where('i_order_id', $record->id)->whereNotNull('i_customer_id')->where('e_read', '0')->update(['e_read' => '1']);
        Orders::join('order_dashboard_notifications', 'orders.id', '=', 'order_dashboard_notifications.i_order_id')->where('orders.id', $record->id)->whereHas('order_detail')->where('i_order_status_id', 1)->where('order_dashboard_notifications.i_user_id', auth()->guard('admin')->user()->id)->where('order_dashboard_notifications.e_read', '0')->update(['order_dashboard_notifications.e_read' => '1']);

        $QC = Admin::where('e_status', 'Active')->where('e_user_type', 'Quality Control')->select(DB::raw('CONCAT(v_firstname, " ", v_lastname) as v_name'), 'id')->get()->toArray();
        $QCExiting = [];
        if (isset($QC) && !empty($QC)) {
            foreach ($QC as $k => $q) {
                $QCExiting[$hashids->encode($q['id'])] = $q['v_name'];
            }
        }
        $admins = Admin::where('e_user_type', 'Admin')->pluck('id');
        Notifications::where('i_order_id', $record->id)->whereIn('i_user_id', $admins)->where('e_read', '0')->update(['e_read' => '1']);

//        $totalDuration = AdminUserTimeTracking::where(['order_id' => $id,'admin_user_role' => 'Designer'])->select('admin_user_id',DB::raw("SEC_TO_TIME(SUM( TIME_TO_SEC( TIMEDIFF(upload_time,download_time)))) as timesum"))->groupBy('admin_user_id')->get();

        $totalDuration = AdminUserTimeTracking::where(['order_id' => $id])->whereNotIn('e_user_type', ['Admin'])->join('administrator', 'admin_user_time_tracking.admin_user_id', '=', 'administrator.id')->select('v_firstname', 'v_lastname', 'e_user_type', 'admin_user_id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as v_name'), DB::raw("SEC_TO_TIME(SUM( TIME_TO_SEC( TIMEDIFF(upload_time,download_time)))) as timesum"))->groupBy('admin_user_id')->get();

        if (auth()->guard('admin')->user()->e_user_type == 'Designer' || auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
            $totalDuration1 = AdminUserTimeTracking::where(['order_id' => $id])->join('administrator', 'admin_user_time_tracking.admin_user_id', '=', 'administrator.id')->where('admin_user_role', auth()->guard('admin')->user()->e_user_type)->where('admin_user_id', auth()->guard('admin')->user()->id)->whereNotNull('admin_user_time_tracking.upload_time')->select('v_firstname', 'v_lastname', 'e_user_type', 'admin_user_id', 'v_file', 'v_file_name', 'upload_time', 'download_time', 'comment', 'v_sample_file', 'v_sample_file_name', 'is_download', DB::raw("SEC_TO_TIME(( TIME_TO_SEC( TIMEDIFF(upload_time,download_time)))) as timesum"))->orderBy('admin_user_time_tracking.created_at', 'desc')->get();
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Quality Control' || auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') {
            $totalDuration1 = AdminUserTimeTracking::where(['order_id' => $id])->join('administrator', 'admin_user_time_tracking.admin_user_id', '=', 'administrator.id')->whereNotNull('admin_user_time_tracking.upload_time')->select('v_firstname', 'v_lastname', 'e_user_type', 'admin_user_id', 'v_file', 'v_file_name', 'upload_time', 'download_time', 'comment', 'v_sample_file', 'v_sample_file_name', 'is_download', DB::raw("SEC_TO_TIME(( TIME_TO_SEC( TIMEDIFF(upload_time,download_time)))) as timesum"))->orderBy('admin_user_time_tracking.created_at', 'desc')->get();
        }

        $orderReopenLog = OrderReopenLog::where('order_id', $record->id)->count();
        $orderReopenFiles = OrderReopenLog::where('order_id', $record->id)->orderBy('id', 'asc')->get();
        $status = '';
        $timeTracking = [];
        if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            if (isset($record->admin_user_time_tracking->admin_user_role)) {
                $timeTrackingQuote = AdminUserTimeTracking::where(['admin_user_role' => auth()->guard('admin')->user()->e_user_type, 'admin_user_id' => auth()->guard('admin')->user()->id, 'order_id' => $id, 'request_type' => 'Get A Quote'])->orderBy('id', 'desc')->first();
                $timeTracking = $record->admin_user_time_tracking->where(['admin_user_role' => auth()->guard('admin')->user()->e_user_type, 'order_id' => $id, 'request_type' => 'Place Order'])->orderBy('id', 'desc')->first();
            }
            if (($record['i_order_status_id'] == 1) && empty($timeTracking) && !empty($timeTrackingQuote) && $record['i_designer_id'] == null) {
                $status = 'Completed';
            } elseif (!empty($timeTracking) && $orderReopenLog <= 0 && $timeTracking->download_time != null && $record['is_edited'] == 0 && $timeTracking->upload_time == null) {
                $status = 'In-Process';
            } elseif (!empty($timeTracking) && $record['i_order_status_id'] != 5 && $record['is_paid_order_reopend'] != 1 && $timeTracking->upload_time != null && $timeTracking->download_time != null) {
                if ($record['i_order_status_id'] == 7) {
                    $status = 'Paid';
                } else {
                    $status = 'Completed';
                }
            } elseif ($record['i_order_status_id'] == 5 && empty($timeTracking)) {
                $status = 'New Order';
            } else if (empty($timeTracking) && ($record['i_order_status_id'] == 5 || ($record['i_order_status_id'] == 7 && $record['is_paid_order_reopend'] == 1))) {
                $status = 'New Order';
            } elseif (!empty($timeTracking) && $orderReopenLog > 0 && $timeTracking['upload_time'] == null && $timeTracking['download_time'] != null) {
                $timeTrackingDesignerReopen = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'order_id' => $record->id, 'request_type' => 'Place Order'])->whereNotNull('upload_time')->count();
                if ($timeTrackingDesignerReopen > 0) {
                    $status = 'Edit In-Process';
                } else {
                    $status = 'In-Process';
                }
            } elseif (!empty($timeTracking) && $orderReopenLog > 0 && ($record['i_order_status_id'] == 5 || ($record['i_order_status_id'] == 7 && $record['is_paid_order_reopend'] == 1))) {
                $timeTrackingDesignerReopen = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'order_id' => $record->id, 'request_type' => 'Place Order'])->whereNotNull('upload_time')->count();
                if ($timeTrackingDesignerReopen > 0) {
                    $status = 'Edit request';
                } else {
                    $status = 'New Order';
                }
            } elseif (!empty($timeTracking) && $timeTracking->download_time != null && $timeTracking->upload_time == null) {
                $timeTrackingDesignerReopen = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'order_id' => $record->id, 'request_type' => 'Place Order'])->whereNotNull('upload_time')->count();
                if ($timeTrackingDesignerReopen > 0 && $record['d_reopen_date']) {
                    $status = 'Edit In-Process';
                } else {
                    $status = 'In-Process';
                }
            } elseif (!empty($timeTracking) && $record['decline_remark'] != '') {
                $timeTrackingDesignerReopen = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'order_id' => $record->id, 'request_type' => 'Place Order'])->whereNotNull('upload_time')->count();
                if ($timeTrackingDesignerReopen > 0 && $record['d_reopen_date']) {
                    $status = 'Edit request';
                } else {
                    $status = 'New Order';
                }
            }
        } else if (auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
            if (isset($record->admin_user_time_tracking->admin_user_role)) {
                $timeTracking = $record->admin_user_time_tracking->where(['admin_user_role' => auth()->guard('admin')->user()->e_user_type, 'admin_user_id' => auth()->guard('admin')->user()->id, 'order_id' => $id, 'request_type' => 'Place Order'])->orderBy('id', 'desc')->first();
            }
            if (!empty($timeTracking) && $timeTracking->download_time != null && $timeTracking->upload_time == null) {
                $status = 'In-Process';
            } elseif (($record['i_order_status_id'] != 10 && ($record['i_order_status_id'] == 7 && $record['is_paid_order_reopend'] != 3)) && !empty($timeTracking) && $timeTracking->upload_time != null && $timeTracking->download_time != null) {
                if ($record['i_order_status_id'] == 7) {
                    $status = 'Paid';
                } else {
                    $status = 'Completed';
                }
            } elseif (empty($timeTracking) && $record['i_order_status_id'] != 5) {
                $status = 'New Order';
            } elseif (!empty($timeTracking) && ($record['i_order_status_id'] == 10 || ($record['i_order_status_id'] == 7 && $record['is_paid_order_reopend'] == 3)) && $timeTracking->upload_time == null && $timeTracking->download_time != null && $record['is_reopen_sewout'] == '1') {
                $status = 'In-Process';
            } else if (!empty($timeTracking) && empty($record->design_files->v_designer_sample_file) && ($record['i_order_status_id'] == 10 || ($record['i_order_status_id'] == 7 && $record['is_paid_order_reopend'] == 3)) && $record['is_reopen_sewout'] == '1') {
                $status = 'New Order';
            } else {
                if ($record['i_order_status_id'] == 7) {
                    $status = 'Paid';
                } else {
                    $status = 'Completed';
                }
            }
        } else if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
            if (isset($record->admin_user_time_tracking->admin_user_role)) {
                $timeTracking_sampling = $record->admin_user_time_tracking->where(['admin_user_role' => 'Sampling User', 'order_id' => $id, 'request_type' => 'Place Order'])->orderBy('id', 'desc')->first();
                $timeTracking = $record->admin_user_time_tracking->where(['admin_user_role' => auth()->guard('admin')->user()->e_user_type, 'admin_user_id' => auth()->guard('admin')->user()->id, 'order_id' => $id, 'request_type' => 'Place Order'])->orderBy('id', 'desc')->first();
            }
            if ($record['is_sewout'] == '1' && ($record['i_order_status_id'] == 10 || ($record['i_order_status_id'] == '7' && $record['is_paid_order_reopend'] == '3')) && !empty($timeTracking_sampling) && $timeTracking_sampling->download_time != null && $timeTracking_sampling->upload_time == null) {
                $status = 'Sampling in process';
            } else if (!empty($timeTracking) && $orderReopenLog > 0 && ($record['i_order_status_id'] == '5' || ($record['i_order_status_id'] == '7' && $record['is_paid_order_reopend'] == '1'))) {
                $status = 'Edit ' . $orderReopenLog . ' review';
            } elseif (!empty($timeTracking) && $timeTracking->download_time != null && $timeTracking->upload_time == null) {
                $status = 'Pending From QC';
            } elseif ($record['is_sewout'] == '1' && $record['i_order_status_id'] == 14) {
                $status = 'Sample Query';
            } elseif ($record['i_order_status_id'] != '10' && $record['is_paid_order_reopend'] != '3' && in_array($record['i_order_status_id'], [6, 7, 8, 11])) {
                if ($record['i_order_status_id'] == 7) {
                    $status = 'Paid';
                } else {
                    $status = 'Completed';
                }
            } elseif ($record['is_sewout'] == '0' && ($record['i_order_status_id'] == '10' || ($record['i_order_status_id'] == '7' && $record['is_paid_order_reopend'] == '3'))) {
                $status = 'Ready orders';
            } elseif ($record['i_order_status_id'] == '10' || ($record['i_order_status_id'] == '7' && $record['is_paid_order_reopend'] == '3')) {
                $status = 'Ready orders';
            } else {
                if ($record['i_order_status_id'] == 7) {
                    $status = 'Paid';
                } else {
                    $status = 'Completed';
                }
            }
        } else {
            $status = $record['order_status']['v_status'];
        }

        $query = new Orders;

        $query = $query->with(['my_order_detail' =>
            function ($q) {
                $q->with(['order_application']);
            }]);

        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')/* ->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id') */;

        if (isset($record->customer->id)) {
            $query = $query->where('i_customer_id', $record->customer->id);
        }
        //$query = $query->where('e_request_type', 'Place Order');

        $query = $query->select('orders.id', 'order_detail.*', 'orders.request_type', 'orders.is_sewout', 'orders.id as order_id', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_order_status_id', 'd_reopen_date', 'orders.is_cart_order', 'is_paid_order_reopend', 'i_designer_id', 'orders.is_delete as order_is_delete', 'e_request_type', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ') as total_cost'), 'orders.is_on_hold');

        $query = $query->orderBy('orders.created_at', 'desc');
        $records = $query->paginate(5);
        $orderHistory = $records->toArray();

        $orderHistoryOptions = $this->getOrderOption();

        $refund = OrderRefund::select(DB::raw('SUM(v_refund_amount) as refund_amount'))->where('i_order_id', $record->id)->where('v_refund_status', 'succeeded')->groupBy('i_order_id')->first();

        $order_transactions = OrderTransactions::where('i_order_id', $record->id)->where('v_transaction_status', 'Approved')->orderBy('id', 'desc')->first();
        $total_price = $record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0);
        $designerComment = OrderComments::where('i_order_id', $record->id)->where('comment_for', 'Designer')->count();
        $designerUnreadCount = OrderComments::where('i_order_id', $record->id)->whereNotNull('v_edit_comments')->where('designer_e_read', '0')->count();

        $designerOrderComment = OrderStatusHistory::where('i_order_id', $record->id)->where('user_role', 'Designer')->orderBy('id', 'desc')->first();
        $QcOrderComment = OrderStatusHistory::where('i_order_id', $record->id)->where('user_role', 'Quality Control')->orderBy('id', 'desc')->first();
        $samplingOrderComment = OrderStatusHistory::where('i_order_id', $record->id)->where('user_role', 'Sampling User')->orderBy('id', 'desc')->first();

        // Check alreay worked on another order
        $in_progress = null;
        $in_progress = AdminUserTimeTracking::where(['order_id' => $record->id, 'admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->whereNull('upload_time')->join('orders', 'orders.id', '=', 'admin_user_time_tracking.order_id')->select('orders.v_order_id')->first();
        $alreadyDownloaded = 0;
        $alreadyDownloadedOrder = array();
        if (auth()->guard('admin')->user()->e_user_type == 'Designer' || auth()->guard('admin')->user()->e_user_type == 'Sampling User' || auth()->guard('admin')->user()->e_user_type == 'Quality Control') {

            $alreadyDownloaded = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->whereNull('upload_time')->where('order_id', '!=', $record->id)->count();
            if ($alreadyDownloaded > 0) {
                $alreadyDownloadedOrder = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->whereNull('upload_time')->where('order_id', '!=', $record->id)->join('orders', 'orders.id', '=', 'admin_user_time_tracking.order_id')->select('orders.v_order_id', 'orders.id as stop_order_id')->first();
            }
        }

        // $query = new Orders;
        // $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id');
        // $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id);
        // $query = $query->where('orders.i_promocode_id', $record->id);
        // $recordsTotal = $query->count();
        $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
        $promocode = new \App\Models\Promocodes;
        // $promocode = \App\Models\Promocodes::whereRaw('json_contains(i_application_id, \'["' . $record->order_detail->v_application . '"]\')')->where('e_status', '1');
        // $promocode = $promocode->Where(function ($q) use($recordsTotal) {
        //     $q->whereNull('no_of_orders')->orWhere('no_of_orders', '>', $recordsTotal);
        // });
        $promocode = $promocode->leftJoin('orders', 'promocodes.id', 'orders.i_promocode_id');
        $promocode = $promocode->where(function ($q) use ($record, $start_date) {
            $q->where('is_for_all', '1')->whereRaw('json_contains(i_turnaround_id, \'["' . $record->order_detail->v_turnaround . '"]\')')->whereRaw('json_contains(order_type, \'["' . $record->request_type . '"]\')')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
            if ($record->request_type == 'Embroidery') {
                $q->whereRaw('json_contains(i_application_id, \'["' . $record->order_detail->v_application . '"]\')');
            }
        });
        $promocode = $promocode->orWhere(function ($q) use ($record, $start_date) {
            $q->where('is_for_all', '2')->whereRaw('not json_contains(customer_id, \'["' . $record->i_customer_id . '"]\')')->whereRaw('json_contains(i_turnaround_id, \'["' . $record->order_detail->v_turnaround . '"]\')')->whereRaw('json_contains(order_type, \'["' . $record->request_type . '"]\')')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
            if ($record->request_type == 'Embroidery') {
                $q->whereRaw('json_contains(i_application_id, \'["' . $record->order_detail->v_application . '"]\')');
            }
        });
        $promocode = $promocode->orWhere(function ($q) use ($record, $start_date) {
            $q->where('is_for_all', '0')->whereRaw('json_contains(customer_id, \'["' . $record->i_customer_id . '"]\')')->whereRaw('json_contains(i_turnaround_id, \'["' . $record->order_detail->v_turnaround . '"]\')')->whereRaw('json_contains(order_type, \'["' . $record->request_type . '"]\')')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
            if ($record->request_type == 'Embroidery') {
                $q->whereRaw('json_contains(i_application_id, \'["' . $record->order_detail->v_application . '"]\')');
            }
        });

        $promocode = $promocode->select('promocodes.*', DB::raw("COUNT(case when promocodes.id = orders.i_promocode_id AND i_customer_id = '" . $record->i_customer_id . "' then 1 end) AS promocode_count"))->groupBy('id');
        // $promocode = $promocode->selectRaw("COUNT(case when promocodes.id = orders.i_promocode_id then 1 end) AS promocode_count")->groupBy('id');
        // $promocode = $promocode->where(function ($q) {
        //     $q->whereNull('no_of_orders')->orWhere('no_of_orders', '>', 'promocode_count');
        // });
        $promocode = $promocode->get();

        //Hold Button

        $hold = false;
        if ($record->is_on_hold == '0') {
            $designer_tracking = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'admin_user_role' => 'Designer', 'order_id' => $record->id])->whereNotNull('download_time')->orderBy('created_at', 'DESC')->Where(function ($q1) {
                        $q1->whereNull('upload_time');
                        $q1->orwhereNull('v_file');
                    })->first();
            if (!$designer_tracking) {
                $hold = true;
            }
        }

        $TotalOrders = Orders::where('e_request_type', 'Place Order')->whereHas('order_detail')->where('i_customer_id', $record->i_customer_id)->where('is_delete', '0')->count();
        $UnpaidOrders = Orders::where('e_request_type', 'Place Order')->whereHas('order_detail')->where('i_order_status_id', 6)->where('i_customer_id', $record->i_customer_id)->where('is_delete', '0')->count();

        $enc_cid = isset($record->customer->id) ? $hashids->encode($record->customer->id) : '';
        return View($orderView, ['title' => 'Order Detail', 'record' => $record, 'orderOptions' => $orderOptions, 'designers' => $designers, 'designersName' => $designersName, 'vid' => $hashids->encode($record->v_order_id), 'id' => $hashids->encode($record->id), 'cid' => $enc_cid, 'QC' => $QCExiting, 'designerStatus' => $status, 'refund' => $refund, 'order_transactions' => $order_transactions, 'total_price' => $total_price, 'totalDuration' => $totalDuration, 'orderHistory' => $orderHistory, 'orderHistoryOptions' => $orderHistoryOptions, 'totalDuration1' => $totalDuration1, 'designerComment' => $designerComment, 'chat' => $chat, 'designerUnreadCount' => $designerUnreadCount, 'designerOrderComment' => $designerOrderComment, 'QcOrderComment' => $QcOrderComment, 'samplingOrderComment' => $samplingOrderComment, 'orderReopenLog' => $orderReopenLog, 'orderReopenFiles' => $orderReopenFiles, 'orderChatCount' => $orderChatCount, 'alreadyDownloaded' => $alreadyDownloaded, 'alreadyDownloadedOrder' => $alreadyDownloadedOrder, 'in_progress' => $in_progress, 'promocode' => $promocode, 'hold' => $hold, 'TotalOrders' => $TotalOrders, 'UnpaidOrders' => $UnpaidOrders, 'sewout_used' => $sewout_used, 'sewout_paid_label' => $sewout_paid_label]);
    }

    public function stopOrderTracker($id, Request $request) {
        $hashids = new Hashids();
        if ($id != '') {
            $order_id = $hashids->decode($id)[0];
            $auth_user = auth()->guard('admin')->user();
            $alreadyDownloaded = AdminUserTimeTracking::where(['admin_user_id' => $auth_user->id, 'admin_user_role' => $auth_user->e_user_type])->whereNull('upload_time')->where('order_id', '!=', $order_id)->first();
            $data = $request->all();
            if (isset($alreadyDownloaded) && !empty($alreadyDownloaded)) {
                //tracker changes
                $stop_time = Carbon::now();
                $WorkedHours = Carbon::now()->diffInHours(Carbon::parse($alreadyDownloaded->download_time));
                if ($WorkedHours >= LOGGED_HOURS) {
                    $stop_time = date("Y-m-d H:i:s", strtotime('+' . LOGGED_HOURS . ' hours'));
                }
                $alreadyDownloaded->upload_time = $stop_time;
                $alreadyDownloaded->comment = 'Stop worked on #' . $data['old_order_id'] . ' and start work on #' . $data['new_order_id'];
                $alreadyDownloaded->is_last_working_file = 0;
                $alreadyDownloaded->save();
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function stopOrderTrackerIndivisual($id) {
        $hashids = new Hashids();
        if ($id != '') {
            $order_id = $hashids->decode($id)[0];
            $auth_user = auth()->guard('admin')->user();
            $StopTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_id' => $auth_user->id, 'admin_user_role' => $auth_user->e_user_type])->whereNull('upload_time')->first();
            if (isset($StopTT) && !empty($StopTT)) {
                //tracker changes
                $stop_time = Carbon::now();
                $WorkedHours = Carbon::now()->diffInHours(Carbon::parse($StopTT->download_time));
                if ($WorkedHours >= LOGGED_HOURS) {
                    $stop_time = date("Y-m-d H:i:s", strtotime('+' . LOGGED_HOURS . ' hours'));
                }
                $StopTT->upload_time = $stop_time;
                $StopTT->comment = 'Work stopped';
                $StopTT->is_last_working_file = 0;
                $StopTT->save();
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function startOrderTracker($id, $downloaded = null, Request $request) {
        $hashids = new Hashids();
        if ($id != '') {
            $order_id = $hashids->decode($id)[0];
            $auth_user = auth()->guard('admin')->user();

            $DesignerTT = new AdminUserTimeTracking;
            $DesignerTT->order_id = $order_id;
            $DesignerTT->admin_user_id = $auth_user->id;
            $DesignerTT->admin_user_role = $auth_user->e_user_type;
            $DesignerTT->download_time = Carbon::now();
            $DesignerTT->comment = 'Work started';
            $DesignerTT->is_last_working_file = 0;
            $DesignerTT->save();

            $userTime = AdminUserWorkTimeTracking::where('admin_user_id', auth()->guard('admin')->user()->id)->orderBy('id', 'desc')->first();
            if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                if (isset($userTime->break_time) && $userTime->break_time != '') {
                    $data_default = (array) json_decode($userTime->break_time);
                    $lastBreakTime = (array) end($data_default);
                    $count = count($data_default) - 1;
                    if ($count > 0) {
                        if ($lastBreakTime[$count]->end_time == null) {
                            $lastBreakTime[$count]->end_time = Carbon::now();
                            $data_default[$count] = $lastBreakTime;
                            $userTime->break_time = json_encode($data_default);
                        }
                    } else {
                        if ($lastBreakTime['end_time'] == null) {
                            $lastBreakTime['end_time'] = Carbon::now();
                            $data_default[$count] = $lastBreakTime;
                            $userTime->break_time = json_encode($data_default);
                        }
                    }
                }
                $userTime->save();
            } else {
                $record = new AdminUserWorkTimeTracking();
                $record->admin_user_id = auth()->guard('admin')->user()->id;
                $record->start_time = Carbon::now();
                $record->created_at = Carbon::now();
                $record->updated_at = Carbon::now();
                $record->save();
            }
            if ($downloaded != null) {
                $stop_id = $hashids->decode($downloaded)[0];
                $alreadyDownloaded = AdminUserTimeTracking::where(['admin_user_id' => $auth_user->id, 'admin_user_role' => $auth_user->e_user_type])->whereNull('upload_time')->where('order_id', '!=', $order_id)->first();
                $data = $request->all();
                if (isset($alreadyDownloaded) && !empty($alreadyDownloaded)) {
                    //tracker changes
                    $stop_time = Carbon::now();
                    $WorkedHours = Carbon::now()->diffInHours(Carbon::parse($alreadyDownloaded->download_time));
                    if ($WorkedHours >= LOGGED_HOURS) {
                        echo $WorkedHours . 'here';
                        $stop_time = date("Y-m-d H:i:s", strtotime('+' . LOGGED_HOURS . ' hours'));
                    }
                    $alreadyDownloaded->upload_time = $stop_time;
                    $alreadyDownloaded->comment = 'Stop worked on #' . $data['old_order_id'] . ' and start work on #' . $data['new_order_id'];
                    $alreadyDownloaded->is_last_working_file = 0;
                    $alreadyDownloaded->save();
                } else {
                    return 'FALSE';
                }
            }
            return 'TRUE';
        } else {
            return 'FALSE';
        }
    }

    public function assignDesigner(Request $request) {
        $data = $request->all();
        if (isset($data['order_id']) && isset($data['order_designer_id'])) {
            $hashids = new Hashids();
            $data['order_id'] = $hashids->decode($data['order_id'])[0];
            $record = Orders::where('id', $data['order_id'])->first();
            // $record->i_designer_id = $data['order_designer_id'];
            $record->designer_remark = $data['remark'];

            if (!in_array($record->i_order_status_id, [6, 7, 8])) {
                $record->i_order_status_id = 5;
            }
            $qc_id = Admin::where(['id' => $data['order_designer_id'], 'e_user_type' => 'Quality Control'])->first();
            if (isset($qc_id->id)) {
                $record->qc_id = $data['order_designer_id'];
                if ($record->i_order_status_id == 7) {
                    $record->is_paid_order_reopend = 3;
                } else {
                    $record->i_order_status_id = 10;
                }
            } else {
                $record->i_designer_id = $data['order_designer_id'];
            }

            // if($record->request_type == 'Embroidery'){
            $record->is_reopen_sewout = isset($data['sew_out']) && $data['sew_out'] != '' ? $data['sew_out'] : '0';
            // }
            if (empty($record->d_reopen_date)) {
                if ($record->e_request_type == "Get A Quote") {
                    $order_update = OrderUpdates::where('id', 26)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                } else {
                    $order_update = OrderUpdates::where('id', 3)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                }
            } else {
                if (isset($qc_id->id)) {
                    $order_update = OrderUpdates::where('id', 4)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                } else {
                    $order_update = OrderUpdates::where('id', 9)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                }
            }
            if ($record->save()) {
                $record->i_designer_id = $data['order_designer_id'];
                if ($record['request_type'] == 'Embroidery') {
                    $order_option = $this->getOrderOption();
                } else if ($record['request_type'] == 'Vectors') {
                    $order_option = $this->getVectorOrderOption();
                }

// Send to designer
                // $objEmailTemplate = EmailTemplate::find(5)->toArray();
                // $strTemplate = $objEmailTemplate['t_email_content'];
                // $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                // $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                // $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
                // $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $hashids->encode($record->id), $strTemplate);

                $searchFields = ['[ORDER_DATE]', '[ORDER_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[DESIGN_TYPE]', '[TURNAROUND]', '[YOU_DESIGN]'];

                $designs = [];
                $resize_designs = [];
                $convert_designs = [];
                if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                    $designs = json_decode($record->order_detail->v_design);
                    $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                    $convert_designs = json_decode($record->order_detail->v_design_converted_file);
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

                // $strTemplate = str_replace($searchFields, $fieldValues, $strTemplate);
                // $sendEmailData['email'] = $record->designer->v_email;
                // $sendEmailData['from'] = CONTACT_EMAIL_ID;
                // $sendEmailData['from_name'] = SITE_NAME;
                // $sendEmailData['strTemplate'] = $strTemplate;
                // $sendEmailData['subject'] = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
                // $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                // dispatch($sendEmail);
                //Send to Customer
                $notificationsetting = OrderNotificationSettings::where(['customer_id' => $record->i_customer_id])->first();
                if (isset($notificationsetting) && $notificationsetting->is_email_inprocess_active == 1) {
                    $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                    if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                        $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                        if (empty($resize_designs)) {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                        } else {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                        }
                    } else {
                        if (!empty($convert_designs)) {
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
                    }

                    $siteSettings = \App\Models\SiteSettings::first();
                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                        $mgClient = $this->getMailgunClient();
                        $domain = $this->getMailgunDomain();
                        $recipient = $record->customer->v_email;
                        $recipient_cc = $record->customer->v_cc_email;
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'Your order #' . $record->v_order_id . ' is in-process',
                            'o:testmode' => $mode,
                            'template' => ORDER_IN_PROCESS,
                            'v:USERNAME' => $record->customer->v_firstname,
                            'v:ORDER_ID' => (string) $record->v_order_id,
                        ));
                    }
                }

                $notificationData = [];
                $notificationData['i_order_id'] = $record->id;
                $notificationData['e_msg_sent_to'] = 'Admin';
                $notificationData['i_user_id'] = $record->i_designer_id;
                $notificationData['v_message'] = 'Assigned to you';
                $this->saveNotifications($notificationData);
                if (isset($qc_id->id)) {
                    $timeTracking = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'order_id' => $record->id, 'request_type' => 'Place Order'])->count();
                    $orderReopenLog = OrderReopenLog::where('order_id', $record->id)->count();
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    //$orderLog['v_message'] = 'Designer ' . $record->designer->v_firstname . ' assigned';
                    $orderLog['v_message'] = $record->designer_remark != '' ? $record->designer_remark : 'Designer ' . $record->designer->v_firstname . ' assigned';
                    $orderLog['e_user_type'] = 'Admin';
                    // $orderLog['show_user_id'] = ['Designer' => $record->i_designer_id];
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    // $orderLog['status'] = 'In-process';
                    $orderLog['show_user_type'] = ['Admin' => 'QC in process', 'Quality Control' => 'Ready to review', 'Customer' => 'Quality check'];
                } else {
                    $timeTracking = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'order_id' => $record->id, 'request_type' => 'Place Order'])->count();
                    $orderReopenLog = OrderReopenLog::where('order_id', $record->id)->count();
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    //$orderLog['v_message'] = 'Designer ' . $record->designer->v_firstname . ' assigned';
                    $orderLog['v_message'] = $record->designer_remark != '' ? '<a href="#">Designer ' . $record->designer->v_firstname . '</a><br/><br/><b>' . $record->designer_remark . '</b>' : '<a href="#">Designer ' . $record->designer->v_firstname . '</a>';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['show_user_id'] = ['Designer' => $record->i_designer_id];
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    // $orderLog['status'] = 'In-process';
                    if ($record->request_type == "Vectors") {
                        if ($timeTracking > 0) {
                            $orderLog['show_user_type'] = ['Admin' => 'Edit accepted', 'Designer' => 'Edit request', 'Customer' => 'In-process'];
                        } elseif (!empty($record->d_reopen_date)) {
                            $orderLog['show_user_type'] = ['Admin' => 'Edit accepted', 'Designer' => 'New order', 'Customer' => 'In-process'];
                        } else {
                            $orderLog['show_user_type'] = ['Admin' => 'Accepted/Assigned to designer', 'Designer' => 'New order', 'Customer' => 'In-process'];
                        }
                    } else {
                        if ($timeTracking > 0) {
                            $orderLog['show_user_type'] = ['Admin' => 'Edit accepted', 'Designer' => 'Edit request', 'Quality Control' => 'Edit ' . $orderReopenLog, 'Customer' => 'In-process'];
                        } elseif (!empty($record->d_reopen_date)) {
                            $orderLog['show_user_type'] = ['Admin' => 'Edit accepted', 'Designer' => 'New order', 'Quality Control' => 'Edit ' . $orderReopenLog, 'Customer' => 'In-process'];
                        } else {
                            $orderLog['show_user_type'] = ['Admin' => 'Accepted/Assigned to designer', 'Designer' => 'New order', 'Customer' => 'In-process'];
                        }
                    }
                }
                $this->saveOrderLog($orderLog);

                Session::flash('success-message', 'Designer assigned.');
                $data = [];
                $data['status'] = 'TRUE';
                $data['msg'] = 'Asssigned to ' . $record->designer->v_firstname . ' ' . $record->designer->v_lastname;
                return $data;
            }
        }
        return 'FALSE';
    }

    public function assignEditDesigner(Request $request) {
        $data = $request->all();
        $data['order_id'] = $data['a_edit_order_id'];
        $data['order_designer_id'] = $data['order_edit_designer_id'];
        // $data['order_id'] = $data['a_edit_order_id'];

        if (isset($data['order_id']) && isset($data['order_designer_id'])) {
            $hashids = new Hashids();
            $data['order_id'] = $hashids->decode($data['order_id'])[0];
            $record = Orders::where('id', $data['order_id'])->where('e_request_type', 'Place Order')->whereIn('i_order_status_id', ['6', '7'])->first();
            $order_id = $record->v_order_id;
            $record->designer_remark = $data['designer_edit_description'];

            if ($record->i_order_status_id == '7') {
                $record->is_paid_order_reopend = 1;
            } else {
                $record->i_order_status_id = 5;
            }

            $qc_id = Admin::where(['id' => $data['order_designer_id'], 'e_user_type' => 'Quality Control'])->first();
            if (isset($qc_id->id)) {
                $record->qc_id = $data['order_designer_id'];
                if ($record->i_order_status_id == 7) {
                    $record->is_paid_order_reopend = 3;
                } else {
                    $record->i_order_status_id = 10;
                }
            } else {
                $record->i_designer_id = $data['order_designer_id'];
            }

            $record->is_reopen_sewout = isset($data['sew_out']) && $data['sew_out'] != '' ? $data['sew_out'] : '0';

            if (empty($record->d_reopen_date)) {
                if ($record->e_request_type == "Get A Quote") {
                    $order_update = OrderUpdates::where('id', 26)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                } else {
                    $order_update = OrderUpdates::where('id', 3)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                }
            } else {
                if (isset($qc_id->id)) {
                    $order_update = OrderUpdates::where('id', 4)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                } else {
                    $order_update = OrderUpdates::where('id', 9)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                }
            }

            //Reopen Code
            $record->is_admin_cancelled_reopen = 0;

            if ($data['designer_edit_description'] != '') {
                $record->reopen_remark = $data['designer_edit_description'];
            }

            $record->d_reopen_date = Carbon::now();

            $order_update = OrderUpdates::where('id', 7)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $record->update_order = $order_update->text;
            }
            $record->is_updated = '1';
            $record->is_updated_date = Carbon::now();

            $files_name = [];
            $files_coverted_name = [];
            $order_logs_file_name = [];
            $files_resized_name = [];
            if (isset($data['v_design'])) {
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                $publics3 = $this->getPublicS3Client();
                $publicbucket = $this->getPublicS3Bucket();
                $v_design = [];
                $allFiles = explode(",", $data['file_input_uploaded_files']);
                $removedFiles = explode(",", $data['file_input_removed_files']);
                $allFiles = array_unique($allFiles);
                foreach ($allFiles as $key => $value) {
                    if (!in_array($value, $removedFiles)) {
                        $v_design[] = $data['v_design'][$key];
                    }
                }
                $data['v_design'] = $v_design;
                $designs = $data['v_design'];
                $mimeType = '';
                foreach ($designs as $index => $file) {
                    $uploadFile = $file;
                    $mimeType = $file->getMimeType();
                    $cnt = ($index >= 1) ? $index : '';
                    $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                    //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                    //$files_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
                    $files_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                    $file_ext = $file->getClientOriginalExtension();
                    $order_logs_file_name[] = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $fileName,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);

                    /* $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                      $files_coverted_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName; */

                    if (strtolower($file_ext) == 'pdf' || strtolower($file_ext) == 'eps' || strtolower($file_ext) == 'gif' || strtolower($file_ext) == 'pcd' || strtolower($file_ext) == 'pes' || strtolower($file_ext) == 'svg' || strtolower($file_ext) == 'ai' || strtolower($file_ext) == 'art') {

                        $fileNamePDf = Storage::disk('local')->putFile('pdf_to_image_files', $file); //save in local
                        $filepath = storage_path() . '/app/' . $fileNamePDf; // get static path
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
                        $filename = $uploadFile->getClientOriginalName();
                        $picture = $resizer->store($uploadFile);
                        $pic_url = $picture->url('medium');
                        $resize_url = str_replace(SITE_URL, public_path() . '/', $pic_url);

                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uploadFile->getClientOriginalExtension();
                        $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                        $files_resized_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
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
                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uploadFile->getClientOriginalExtension();
                        $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                        $files_resized_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                    }
                }
            }

            $reopen_v_design = (isset($files_name) && !empty($files_name)) ? '["' . implode('","', $files_name) . '"]' : null;
            $reopen_converted_design = (isset($files_coverted_name) && !empty($files_coverted_name)) ? '["' . implode('","', $files_coverted_name) . '"]' : null;
            $reopen_resize_design = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;

            $record->reopen_v_design = $reopen_v_design;
            $record->reopen_converted_design = $reopen_converted_design;
            $record->reopen_resize_design = $reopen_resize_design;
            $record->save();

            $order_reopen_log = new OrderReopenLog;
            $order_reopen_log->order_id = $record->id;
            $order_reopen_log->reopen_remark = $data['designer_edit_description'];
            $order_reopen_log->reopen_date = Carbon::now();
            $order_reopen_log->reopen_v_design = $reopen_v_design;
            $order_reopen_log->reopen_converted_design = $reopen_converted_design;
            $order_reopen_log->reopen_resize_design = $reopen_resize_design;
            $order_reopen_log->save();

            if ($record->save()) {
                $record->i_designer_id = $data['order_designer_id'];
                if ($record['request_type'] == 'Embroidery') {
                    $order_option = $this->getOrderOption();
                } else if ($record['request_type'] == 'Vectors') {
                    $order_option = $this->getVectorOrderOption();
                }

                $designFile = new orderDesignFiles;
                $designFile->e_rel_type = ($record->request_type == "Vectors") ? 'Vector' : 'Embroidery';
                $designFile->i_rel_id = $record->id;
                $designFile->created_at = Carbon::now();

                $designFile->save();

                $notificationData = [];
                $notificationData['i_order_id'] = $record->id;
                $notificationData['e_msg_sent_to'] = 'Admin';
                $notificationData['i_user_id'] = $record->i_designer_id;
                $notificationData['v_message'] = 'Assigned to you';
                $this->saveNotifications($notificationData);

                $order_notification = OrderNotifications::find(13);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $record->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                    $this->saveNotifications($notificationData);
                }

                $admin_user_time_tracking_ids = AdminUserTimeTracking::where(['order_id' => $data['order_id'], 'request_type' => 'Place Order'])->pluck('id');
                if (isset($admin_user_time_tracking_ids) && !empty($admin_user_time_tracking_ids))
                    AdminUserTimeTracking::whereIn('id', $admin_user_time_tracking_ids)->update(['is_reopen' => 1]);

                if (isset($qc_id->id)) {
                    $timeTracking = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'order_id' => $record->id, 'request_type' => 'Place Order'])->count();
                    $orderReopenLog = OrderReopenLog::where('order_id', $record->id)->count();
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = $record->designer_remark != '' ? $record->designer_remark : 'Designer ' . $record->designer->v_firstname . ' assigned';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'QC in process', 'Quality Control' => 'Ready to review', 'Customer' => 'Quality check'];
                } else {
                    $timeTracking = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'order_id' => $record->id, 'request_type' => 'Place Order'])->count();
                    $orderReopenLog = OrderReopenLog::where('order_id', $record->id)->count();
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
//                            $orderLog['v_message'] = $record->designer_remark != '' ? 'Designer ' . $record->designer->v_firstname . ' assigned <br/><br/><b>'.$record->designer_remark . '</b>' : 'Designer ' . $record->designer->v_firstname . ' assigned';
                    $orderLog['v_message'] = $record->designer_remark != '' ? '<a href="#">Designer ' . $record->designer->v_firstname . '</a><br/><br/><b>' . $record->designer_remark . '</b>' : '<a href="#">Designer ' . $record->designer->v_firstname . '</a>';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['show_user_id'] = ['Designer' => $record->i_designer_id];
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    if ($record->request_type == "Vectors") {
                        if ($timeTracking > 0) {
                            $orderLog['show_user_type'] = ['Admin' => 'Edit accepted', 'Designer' => 'Edit request', 'Customer' => 'In-process'];
                        } elseif (!empty($record->d_reopen_date)) {
                            $orderLog['show_user_type'] = ['Admin' => 'Edit accepted', 'Designer' => 'New order', 'Customer' => 'In-process'];
                        } else {
                            $orderLog['show_user_type'] = ['Admin' => 'Accepted/Assigned to designer', 'Designer' => 'New order', 'Customer' => 'In-process'];
                        }
                    } else {
                        if ($timeTracking > 0) {
                            $orderLog['show_user_type'] = ['Admin' => 'Edit accepted', 'Designer' => 'Edit request', 'Quality Control' => 'Edit ' . $orderReopenLog, 'Customer' => 'In-process'];
                        } elseif (!empty($record->d_reopen_date)) {
                            $orderLog['show_user_type'] = ['Admin' => 'Edit accepted', 'Designer' => 'New order', 'Quality Control' => 'Edit ' . $orderReopenLog, 'Customer' => 'In-process'];
                        } else {
                            $orderLog['show_user_type'] = ['Admin' => 'Accepted/Assigned to designer', 'Designer' => 'New order', 'Customer' => 'In-process'];
                        }
                    }
                }
                $this->saveOrderLog($orderLog);

                $remark_text = '';
                if ($data['designer_edit_description'] != '') {
                    $remark_text = ', with Remark "<b>' . $data['designer_edit_description'] . '</b>"';
                }
                if (isset($record->designer->v_firstname)) {
                    $objEmailTemplate = EmailTemplate::find(15)->toArray();
                    $strTemplate = $objEmailTemplate['t_email_content'];
                    $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                    $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                    $strTemplate = str_replace('[USERNAME]', $record->designer->v_firstname, $strTemplate);
                    $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
                    $strTemplate = str_replace('[USER_TYPE]', 'admin', $strTemplate);
                    $strTemplate = str_replace('[REMARK]', ($record->reopen_remark == '') ? 'No Remark' : $record->reopen_remark, $strTemplate);
                    $subject = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
                    $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $hashids->encode($record->id), $strTemplate);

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
                    $notificationData['i_user_id'] = $record->i_designer_id;
                    if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                        $type = 'admin';
                    } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
                        $type = 'Support (' . auth()->guard('admin')->user()->v_firstname . ' ' . auth()->guard('admin')->user()->v_lastname . ')';
                    }

                    $notificationData['v_message'] = 'Edit requested';
                    $this->saveNotifications($notificationData);
                }

                $orderReopenLog = OrderReopenLog::where('order_id', $record->id)->count();
                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                    $type = 'admin';
                } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
                    $type = 'Support (' . auth()->guard('admin')->user()->v_firstname . ' ' . auth()->guard('admin')->user()->v_lastname . ')';
                }
                $orderLog['v_message'] = $data['designer_edit_description'];
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                $orderLog['show_user_type'] = ['Admin' => 'Edit ' . $orderReopenLog, 'Customer' => 'Edit ' . $orderReopenLog . ' requested'];
                $orderLog['v_file'] = $record->reopen_v_design;
                $orderLog['v_file_name'] = (isset($order_logs_file_name) ? json_encode($order_logs_file_name) : null);
                $this->saveOrderLog($orderLog);

                $data = [];
                $data['status'] = 'TRUE';
                $data['msg'] = 'Asssigned to ' . $record->designer->v_firstname . ' ' . $record->designer->v_lastname . ' and edit requested';
                return $data;
            }
        }
        return 'FALSE';
    }

    public function addAdditionalCost(Request $request) {
        $data = $request->all();
        if (isset($data['order_id']) && isset($data['d_additional_cost'])) {
            $hashids = new Hashids();
            $data['order_id'] = $hashids->decode($data['order_id'])[0];
            $record = Orders::where('id', $data['order_id'])->first();
            if ($record) {
                $old_price = $record->d_additional_cost;
                $record->d_additional_cost = $data['d_additional_cost'];
                if (isset($data['v_additional_cost_comments'])) {
                    $record->v_additional_cost_comments = $data['v_additional_cost_comments'];
                }
                $order_update = OrderUpdates::where('id', 5)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
                $record->is_updated = '1';
                $record->is_updated_date = Carbon::now();
                if ($record->save()) {
                    $order_notification = OrderNotifications::find(19);
                    if (!empty($order_notification) && $order_notification->is_active == 1) {
                        $notificationData = [];
                        $notificationData['i_order_id'] = $record->id;
                        $notificationData['e_msg_sent_to'] = 'Customer';
                        $notificationData['i_user_id'] = $record->i_customer_id;
                        $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                        $notificationData['v_message'] = str_replace('[ADDITIONAL_PRICE]', '$' . $data['d_additional_cost'], $notificationData['v_message']);
                        $this->saveNotifications($notificationData);
                    }

                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Additional Price changed $' . $old_price . ' to $' . $data['d_additional_cost'];
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                    $this->saveOrderLog($orderLog);

                    $data['additional_price'] = number_format($data['d_additional_cost'], 2);
                    $data['msg'] = 'TRUE';
                    return $data;
                }
            }
            return 'FALSE';
        }
        return 'FALSE';
    }

    public function updateEstimatedPrice(Request $request) {
        $data = $request->all();
        if (isset($data['order_id']) && isset($data['estimated_price'])) {
            $hashids = new Hashids();
            $data['order_id'] = $hashids->decode($data['order_id'])[0];
            $record = Orders::where('id', $data['order_id'])->first();
            if ($record) {
                $old_price = $record->d_total_price;
                $record->d_total_price = $data['estimated_price'];
                if (isset($data['estimated_price_description'])) {
                    $record->v_total_price_comment = $data['estimated_price_description'];
                }
                $order_update = OrderUpdates::where('id', 6)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = str_replace('[PRICE]', '$' . $data['estimated_price'], $order_update->text);
                }
                $record->is_updated = '1';
                $record->is_updated_date = Carbon::now();
                if ($record->save()) {
                    $order_notification = OrderNotifications::find(3);
                    if (!empty($order_notification) && $order_notification->is_active == 1) {
                        $notificationData = [];
                        $notificationData['i_order_id'] = $record->id;
                        $notificationData['e_msg_sent_to'] = 'Customer';
                        $notificationData['i_user_id'] = $record->i_customer_id;
                        $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                        $notificationData['v_message'] = str_replace('[FINAL_PRICE]', '$' . $data['estimated_price'], $notificationData['v_message']);
                        $this->saveNotifications($notificationData);
                    }

                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Price changed $' . $old_price . ' to $' . $data['estimated_price'] . '<br>"' . $data['estimated_price_description'] . '"';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                    //$orderLog['status'] = $record->order_status->v_status;
                    $this->saveOrderLog($orderLog);

                    $data['estimated_price'] = number_format($data['estimated_price'], 2);
                    $data['msg'] = 'TRUE';
                    return $data;
                }
            }
            return 'FALSE';
        }
        return 'FALSE';
    }

    public function updatePrivateNote(Request $request) {
        $data = $request->all();
        if (isset($data['cust_id'])) {
            $hashids = new Hashids();
            $data['cust_id'] = $hashids->decode($data['cust_id'])[0];
            $record = Customers::where('id', $data['cust_id'])->first();
            if ($record) {
                $record->private_note = $data['private_note'] != '' ? $data['private_note'] : '';
                if ($record->save()) {
                    /* $order_notification = OrderNotifications::find(3);
                      if(!empty($order_notification) && $order_notification->is_active == 1){
                      $notificationData = [];
                      $notificationData['i_order_id'] = $record->id;
                      $notificationData['e_msg_sent_to'] = 'Customer';
                      $notificationData['i_user_id'] = $record->i_customer_id;
                      $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                      $notificationData['v_message'] = str_replace('[FINAL_PRICE]', '$'.$data['estimated_price'], $notificationData['v_message']);
                      $this->saveNotifications($notificationData);
                      } */
                    /* $orderLog = [];
                      $orderLog['i_order_id'] = $record->id;
                      $orderLog['v_message'] = 'The ' . SITE_NAME . ' has updated $' . $data['estimated_price'] . ' estimated Price.';
                      $this->saveOrderLog($orderLog); */
                    $data['private_note'] = $data['private_note'];
                    $data['msg'] = 'TRUE';
                    return $data;
                }
            }
            return 'FALSE';
        }
        return 'FALSE';
    }

    public function UploadFileValidation(Request $request) {
        $data = $request->all();
        $order = Orders::where('v_order_id', $data['order_id'])->first();
        $order_files = OrderDesignFiles::where('i_rel_id', $order['id'])->get();
        $samplefile = [];
        $tempfile = [];
        foreach ($order_files as $key => $value) {
            if ($data['type'] == 'sample_image_file') {
                $tempfile = json_decode($value['v_designer_sample_file_name']);
                if (json_last_error() !== 0) {
                    $tempfile[] = json_decode($value['v_designer_sample_file_name']);
                }
            } elseif ($data['type'] == 'digitize_file') {
                $tempfile = json_decode($value['v_designer_file_name']);
                if (json_last_error() !== 0) {
                    $tempfile[] = json_decode($value['v_designer_file_name']);
                }
            } elseif ($data['type'] == 'designer_file') {
                $tempfile = json_decode($value['v_designer_digitized_filename']);
                if (json_last_error() !== 0) {
                    $tempfile[] = json_decode($value['v_designer_digitized_filename']);
                }
            } elseif ($data['type'] == 'sewout_image_file') {
                $tempfile = json_decode($value['v_sewout_filename']);
                if (json_last_error() !== 0) {
                    $tempfile[] = json_decode($value['v_sewout_filename']);
                }
            }

            foreach ($tempfile as $key => $value) {
                $samplefile[] = $value;
            }
        }
        if (in_array($data['file'], $samplefile)) {
            return "FALSE";
        } else {
            return "TRUE";
        }
    }

    public function uploadDesignerFiles(Request $request) {
        if ($request->has('order_id')) {
            $hashids = new Hashids();
            $order_id = $request->get('order_id');
            $order_id = $hashids->decode($order_id)[0];
            $old_order = Orders::with(['order_detail'])->where('id', $order_id)->first();
            $record = Orders::where('id', $order_id)/* ->where('e_request_type', 'Place Order') */->first();
            if (!empty($record)) {
                $data = $request->all();
                if ($request->has('i_order_status') && $data['i_order_status'] == '51') {
                    $data['i_order_status'] = '5';
                }

                if ($record->request_type == "Embroidery") {
                    $order_files = OrderDesignFiles::where('i_rel_id', $order_id)->orderBy('id', 'DESC')->first();
                    /* if ($request->has('i_order_status') && $data['i_order_status'] == '5') {
                      $designFile = new OrderDesignFiles();
                      } else { */
                    $designFile = OrderDesignFiles::where('i_rel_id', $order_id)->orderBy('id', 'DESC')->first();
                    /* } */
                } elseif ($record->request_type == "Vectors") {
                    //$order_files = new OrderDesignFiles();
                    //$designFile = new OrderDesignFiles();
                    $order_files = OrderDesignFiles::where('i_rel_id', $order_id)->orderBy('id', 'DESC')->first();
                    /* if ($request->has('i_order_status') && $data['i_order_status'] == '5') {
                      $designFile = new OrderDesignFiles();
                      } else { */
                    $designFile = OrderDesignFiles::where('i_rel_id', $order_id)->orderBy('id', 'DESC')->first();
                }
                if (empty($designFile)) {
                    $designFile = new OrderDesignFiles();
                }

                if (auth()->guard('admin')->user()->e_user_type == "Admin") {
                    $designFile->e_approved = '1';
                    $record->completed_order_date = Carbon::today();
                    if ($record->i_order_status_id == 7) {
                        $record->is_paid_order_reopend = 0;
                    } else {
                        $record->i_order_status_id = 6;
                    }
                } else {
                    if ($data['i_order_status'] == '6') {
                        $designFile->e_approved = '1';
                    }
                    $record->admin_e_read = '0';
                }
                $designFile->e_rel_type = ($record->request_type == "Embroidery") ? 'Embroidery' : 'Vector';
                $designFile->i_rel_id = $record->id;
                if ($request->has('designer_file')) {
                    $FileNames = [];
                    $FileStatus = [];
                    $DesignerFiles = [];
                    $TempFileNames = [];
                    $TempDesignerFiles = [];
                    $TempFileStatus = [];
                    $TempFileTime = [];
                    $designfile = [];
                    $designfilename = [];
                    $designfilestatus = [];
                    $designfileTime = [];
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $designer_files = $request->file('designer_file');
                    foreach ($designer_files as $index => $designer_file) {
                        $cnt = ($index >= 1) ? $index : '';
                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $designer_file->getClientOriginalExtension();
                        $TempFileNames[] = $designer_file->getClientOriginalName();
                        $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . DESIGNER_FILES_PATH;
                        $TempDesignerFiles[] = $record->v_order_id . '/' . DESIGNER_FILES_PATH . '/' . $fileName;
                        $request_status = $s3->putObject([
                            'Bucket' => $bucket,
                            'Key' => $filePath . "/" . $fileName,
                            'SourceFile' => $designer_file,
                            'ContentType' => $designer_file->getMimeType(),
                            'ACL' => ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);
                        $TempFileStatus[] = '1';
                        $TempFileTime[] = date('Y-m-d H:i:s');
                        //$fileUrl = Storage::disk('s3')->put($filePath, $designer_file, S3_VISIBILITY);
                        //$TempDesignerFiles[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
//                            $DesignerFiles[] = Storage::disk('local')->putFile('designer_files', $designer_file);
                    }

                    if (isset($order_files) && !empty($order_files)) {
                        if ($order_files->v_designer_file != '' && $order_files->v_designer_file_name != '') {
                            $designfile = json_decode($order_files->v_designer_file);
                            $DesignerFiles = array_merge($designfile, $TempDesignerFiles);
                            $designfilename = (array) json_decode($order_files->v_designer_file_name);
                            $designfilestatus = (array) json_decode($order_files->v_designer_file_status);
                            $designfileTime = (array) json_decode($order_files->v_designer_file_time);
                            $FileNames = array_merge($designfilename, $TempFileNames);
                            $FileStatus = array_merge($designfilestatus, $TempFileStatus);
                            $FileTime = array_merge($designfileTime, $TempFileTime);
                            $designFile->v_designer_file = json_encode($DesignerFiles);
                            $designFile->v_designer_file_name = json_encode($FileNames);
                            $designFile->v_designer_file_status = json_encode($FileStatus);
                            $designFile->v_designer_file_time = json_encode($FileTime);
                        } else {
                            $designFile->v_designer_file = json_encode($TempDesignerFiles);
                            $designFile->v_designer_file_name = json_encode($TempFileNames);
                            $designFile->v_designer_file_status = json_encode($TempFileStatus);
                            $designFile->v_designer_file_time = json_encode($TempFileTime);
                        }
                    } else {
                        $designFile->v_designer_file = json_encode($TempDesignerFiles);
                        $designFile->v_designer_file_name = json_encode($TempFileNames);
                        $designFile->v_designer_file_status = json_encode($TempFileStatus);
                        $designFile->v_designer_file_time = json_encode($TempFileTime);
                    }
                }
                if ($request->has('sample_image_file')) {
                    $SFileNames = [];
                    $SFileStatus = [];
                    $SampleFiles = [];
                    $TempSFileNames = [];
                    $TempSampleFiles = [];
                    $TempSFileStatus = [];
                    $TempSFileTime = [];
                    $LogsTempSFileNames = [];
                    $LogsTempSampleFiles = [];
                    $samplefile = [];
                    $semplefilename = [];
                    $semplefilestatus = [];
                    $semplefiletime = [];
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $sample_image_files = $request->file('sample_image_file');
                    foreach ($sample_image_files as $index => $sample_image_file) {
                        $cnt = ($index >= 1) ? $index : '';
                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $sample_image_file->getClientOriginalExtension();
                        $TempSFileNames[] = $sample_image_file->getClientOriginalName();
                        $LogsTempSFileNames[] = $sample_image_file->getClientOriginalName();
                        $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . SAMPLE_FILES_PATH;
                        $TempSampleFiles[] = $record->v_order_id . '/' . SAMPLE_FILES_PATH . '/' . $fileName;
                        $LogsTempSampleFiles[] = $record->v_order_id . '/' . SAMPLE_FILES_PATH . '/' . $fileName;
                        $request_status = $s3->putObject([
                            'Bucket' => $bucket,
                            'Key' => $filePath . "/" . $fileName,
                            'SourceFile' => $sample_image_file,
                            'ContentType' => $sample_image_file->getMimeType(),
                            'ACL' => ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);
                        $TempSFileStatus[] = "1";
                        $TempSFileTime[] = date('Y-m-d H:i:s');
                        //$fileUrl = Storage::disk('s3')->put($filePath, $sample_image_file, S3_VISIBILITY);
                        //$TempSampleFiles[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
                    }
                    if (isset($order_files) && !empty($order_files)) {
                        if ($order_files->v_designer_sample_file_name != '' && $order_files->v_designer_sample_file != '') {
                            $samplefile = (array) json_decode($order_files->v_designer_sample_file);
                            $SampleFiles = array_merge($samplefile, $TempSampleFiles);
                            $semplefilename = (array) json_decode($order_files->v_designer_sample_file_name);
                            $semplefilestatus = (array) json_decode($order_files->v_designer_sample_file_status);
                            $semplefiletime = (array) json_decode($order_files->v_designer_sample_file_time);
                            $SFileNames = array_merge($semplefilename, $TempSFileNames);
                            $SFileStatus = array_merge($semplefilestatus, $TempSFileStatus);
                            $SFileTime = array_merge($semplefiletime, $TempSFileTime);
                            $designFile->v_designer_sample_file_name = json_encode($SFileNames);
                            $designFile->v_designer_sample_file = json_encode($SampleFiles);
                            $designFile->v_designer_sample_file_status = json_encode($SFileStatus);
                            $designFile->v_designer_sample_file_time = json_encode($SFileTime);
                        } else {
                            $designFile->v_designer_sample_file_name = json_encode($TempSFileNames);
                            $designFile->v_designer_sample_file = json_encode($TempSampleFiles);
                            $designFile->v_designer_sample_file_status = json_encode($TempSFileStatus);
                            $designFile->v_designer_sample_file_time = json_encode($TempSFileTime);
                        }
                    } else {
                        $designFile->v_designer_sample_file_name = json_encode($TempSFileNames);
                        $designFile->v_designer_sample_file = json_encode($TempSampleFiles);
                        $designFile->v_designer_sample_file_status = json_encode($TempSFileStatus);
                        $designFile->v_designer_sample_file_time = json_encode($TempSFileTime);
                    }
                }
                if ($request->has('sewout_image_file')) {
                    $SWFileNames = [];
                    $SewOutFiles = [];
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $sewout_image_files = $request->file('sewout_image_file');
                    foreach ($sewout_image_files as $index => $sewout_image_file) {
                        $cnt = ($index >= 1) ? $index : '';
                        $SWFileNames[] = $sewout_image_file->getClientOriginalName();
                        $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . SEWOUT_FILES_PATH;
                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $sewout_image_file->getClientOriginalExtension();
                        //$fileUrl = Storage::disk('s3')->put($filePath, $sewout_image_file, S3_VISIBILITY);
                        $SewOutFiles[] = $record->v_order_id . '/' . SEWOUT_FILES_PATH . '/' . $fileName;
                        //$SewOutFiles[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
                        $request_status = $s3->putObject([
                            'Bucket' => $bucket,
                            'Key' => $filePath . "/" . $fileName,
                            'SourceFile' => $sewout_image_file,
                            'ContentType' => $sewout_image_file->getMimeType(),
                            'ACL' => ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);
                    }
                    $designFile->v_sewout_filename = json_encode($SWFileNames);
                    $designFile->v_sewout_file = json_encode($SewOutFiles);
                }

                if ($request->has('i_order_status') && $record->i_order_status_id != $data['i_order_status']) {
                    if ($record->i_order_status_id != '7') {
                        $record->i_order_status_id = $data['i_order_status'];
                    } else {
                        if (auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
                            $record->is_paid_order_reopend = 3;
                        } else {
                            if ($data['i_order_status'] == 5) {
                                $record->is_paid_order_reopend = 1;
                            } elseif ($data['i_order_status'] == 6) {
                                $record->is_paid_order_reopend = 0;
                            } else {
                                $record->is_paid_order_reopend = 2;
                            }
                        }
                    }
                }
                if ($request->has('i_order_status') && $data['i_order_status'] == 5) {
                    $designFile = new orderDesignFiles;
                    $designFile->e_rel_type = ($record->request_type == "Vectors") ? 'Vector' : 'Embroidery';
                    $designFile->i_rel_id = $record->id;
                    $designFile->created_at = Carbon::now();

                    $designFile->save();
                }
                if ($request->has('i_order_status') && $data['i_order_status'] == 6) {
                    if (empty($record->d_reopen_date)) {
                        $order_update = OrderUpdates::where('id', 8)->first();
                        if (isset($order_update) && $order_update->is_active == 1) {
                            $record->update_order = $order_update->text;
                        }
                    } else {
                        $order_update = OrderUpdates::where('id', 10)->first();
                        if (isset($order_update) && $order_update->is_active == 1) {
                            $record->update_order = $order_update->text;
                        }
                    }
                    $record->is_updated = '1';
                    $record->is_updated_date = Carbon::now();
                }

                $designFile->created_at = Carbon::now();
                if (auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
                    $SamplingTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_id' => auth()->guard('admin')->user()->id])->whereNull('upload_time')->orderBy('created_at', 'desc')->first();
                    if ($SamplingTT) {
//                            $DesignerTT = new AdminUserTimeTracking;
                        $SamplingTT->order_id = $order_id;
                        $SamplingTT->admin_user_id = auth()->guard('admin')->user()->id;
                        $SamplingTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $SamplingTT->upload_time = Carbon::now();
                        $SamplingTT->v_file = $designFile->v_designer_sample_file;
                        $SamplingTT->v_file_name = $designFile->v_designer_sample_file_name;
                        $SamplingTT->comment = $data['remark'];
                        $SamplingTT->is_last_working_file = 0;
                        $SamplingTT->save();
                    } else {
                        $SamplingTT = new AdminUserTimeTracking;
                        $SamplingTT->order_id = $order_id;
                        $SamplingTT->admin_user_id = auth()->guard('admin')->user()->id;
                        $SamplingTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $SamplingTT->download_time = Carbon::now();
                        $SamplingTT->upload_time = Carbon::now();
                        $SamplingTT->v_file = $designFile->v_designer_sample_file;
                        $SamplingTT->v_file_name = $designFile->v_designer_sample_file_name;
                        $SamplingTT->comment = $data['remark'];
                        $SamplingTT->is_download = '0';
                        $SamplingTT->save();
                    }
                }

                if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
                    $QcTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_id' => auth()->guard('admin')->user()->id])->whereNull('upload_time')->orderBy('created_at', 'desc')->first();
                    if ($QcTT) {
//                            $DesignerTT = new AdminUserTimeTracking;
                        $QcTT->order_id = $order_id;
                        $QcTT->admin_user_id = auth()->guard('admin')->user()->id;
                        $QcTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $QcTT->upload_time = Carbon::now();
                        $v_file = (array) json_decode($designFile->v_designer_file);
                        $v_file_name = (array) json_decode($designFile->v_designer_file_name);

                        if ($request->has('sewout_image_file')) {
                            $v_sample_file = (array) json_decode($designFile->v_sewout_file);
                            $v_sample_file_name = (array) json_decode($designFile->v_sewout_filename);
                        }

                        if ($request->has('sample_image_file')) {
                            $v_sample_file = $LogsTempSampleFiles;
                            $v_sample_file_name = $LogsTempSFileNames;
                        }
                        if ($request->has('sample_image_file')) {
                            $qcfile = array_merge($v_file, $v_sample_file);
                            $qcfilename = array_merge($v_file_name, $v_sample_file_name);
                        } else {
                            $qcfile = $v_file;
                            $qcfilename = $v_file_name;
                        }
                        $QcTT->v_file = json_encode($qcfile);
                        $QcTT->v_file_name = json_encode($qcfilename);
                        $QcTT->comment = $data['remark'];
                        $QcTT->is_last_working_file = 0;
                        $QcTT->save();
                    } else {
                        $QcTT = new AdminUserTimeTracking;
                        $QcTT->order_id = $order_id;
                        $QcTT->admin_user_id = auth()->guard('admin')->user()->id;
                        $QcTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $QcTT->download_time = Carbon::now();
                        $QcTT->upload_time = Carbon::now();
                        $v_file = (array) json_decode($designFile->v_designer_file);
                        $v_file_name = (array) json_decode($designFile->v_designer_file_name);

                        if ($request->has('sewout_image_file')) {
                            $v_sample_file = (array) json_decode($designFile->v_sewout_file);
                            $v_sample_file_name = (array) json_decode($designFile->v_sewout_filename);
                        }

                        if ($request->has('sample_image_file')) {
                            $v_sample_file = (array) json_decode($designFile->v_designer_sample_file);
                            $v_sample_file_name = (array) json_decode($designFile->v_designer_sample_file_name);
                        }
                        if ($request->has('sample_image_file')) {
                            $qcfile = array_merge($v_file, $v_sample_file);
                            $qcfilename = array_merge($v_file_name, $v_sample_file_name);
                        } else {
                            $qcfile = $v_file;
                            $qcfilename = $v_file_name;
                        }
                        $QcTT->v_file = json_encode($qcfile);
                        $QcTT->v_file_name = json_encode($qcfilename);
                        $QcTT->comment = $data['remark'];
                        $QcTT->is_download = '0';
                        $QcTT->save();
                    }
                }
                if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
                    $DesignerTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_role' => 'Designer', 'admin_user_id' => $record->i_designer_id, 'is_reopen' => 0, 'is_rework' => 0])->orderBy('created_at', 'desc')->first();
                    if ($record->i_order_status_id == '14' || $request->get('i_order_status') == '5') {
                        $DesignerTT->is_rework = 1;
                        if ($request->has('i_order_status') && $request->get('i_order_status') == 51)
                            $DesignerTT->is_sampling = 1;
                        $DesignerTT->save();
                    }
                }

                if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
                    $DesignerSamplingTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type, 'is_rework' => 1])->orderBy('created_at', 'desc')->first();
                    if ($DesignerSamplingTT) {
                        $is_sampling = $DesignerSamplingTT->is_sampling;
                    }
                    $DesignerTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_id' => auth()->guard('admin')->user()->id, 'is_reopen' => 0, 'is_rework' => 0])->whereNull('upload_time')->orderBy('created_at', 'desc')->first();
                    if ($DesignerTT) {
//                            $DesignerTT = new AdminUserTimeTracking;
                        $DesignerTT->order_id = $order_id;
                        $DesignerTT->admin_user_id = auth()->guard('admin')->user()->id;
                        $DesignerTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $DesignerTT->upload_time = Carbon::now();
                        $DesignerTT->is_last_working_file = 0;
                        $v_file = (array) json_decode($designFile->v_designer_file);
                        $v_file_name = (array) json_decode($designFile->v_designer_file_name);

                        if ($request->has('sample_image_file')) {
                            $v_sample_file = (array) json_decode($designFile->v_designer_sample_file);
                            $v_sample_file_name = (array) json_decode($designFile->v_designer_sample_file_name);
                            $qcfile = array_merge($v_file, $v_sample_file);
                            $qcfilename = array_merge($v_file_name, $v_sample_file_name);
                        } else {
                            $qcfile = $v_file;
                            $qcfilename = $v_file_name;
                        }

                        $DesignerTT->v_file = json_encode($qcfile);
                        $DesignerTT->v_file_name = json_encode($qcfilename);
                        /* $DesignerTT->v_file = $designFile->v_designer_file;
                          $DesignerTT->v_file_name = $designFile->v_designer_file_name; */
                        $DesignerTT->comment = '';
                        $DesignerTT->save();
                    } else {
                        $today = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
                        $DesignerLastTT = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id])->whereNotNull('upload_time')->where(DB::raw('DATE(`upload_time`)'), '>=', $today)->orderBy('upload_time', 'desc')->first();
                        $DesignerLastLoginTT = AdminUserWorkTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id])->where(DB::raw('DATE(`start_time`)'), '>=', $today)->orderBy('start_time', 'desc')->first();

                        $download_time = Carbon::now();
                        $is_download = '0';
                        if ($DesignerLastTT) {
                            $download_time = $DesignerLastTT->upload_time;
                            $is_download = '1';
                        } elseif ($DesignerLastLoginTT) {
                            $download_time = $DesignerLastLoginTT->start_time;
                            $is_download = '1';
                            if (isset($DesignerLastLoginTT->break_time) && $DesignerLastLoginTT->break_time != '') {
                                $data_default = (array) json_decode($DesignerLastLoginTT->break_time);
                                $lastBreakTime = (array) end($data_default);
                                $count = count($data_default) - 1;
                                if ($count > 0) {
                                    if ($lastBreakTime[$count]->end_time != null)
                                        $download_time = $lastBreakTime[$count]->end_time;
                                } else {
                                    if ($lastBreakTime[$count]->end_time != null)
                                        $download_time = $lastBreakTime['end_time'];
                                }
                            }
                        } else {
                            // login logs time 
                            $DesignerLoginTime = AdminLoginLogs::where(['i_user_id' => auth()->guard('admin')->user()->id])->where(DB::raw('DATE(`d_time`)'), '>=', $today)->orderBy('d_time', 'desc')->first();
                            if ($DesignerLoginTime) {
                                $download_time = $DesignerLoginTime->d_time;
                                $is_download = '1';
                            }
                        }

                        $DesignerTT = new AdminUserTimeTracking;
                        $DesignerTT->order_id = $order_id;
                        $DesignerTT->admin_user_id = auth()->guard('admin')->user()->id;
                        $DesignerTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $DesignerTT->download_time = $download_time;
                        $DesignerTT->upload_time = Carbon::now();
                        $v_file = (array) json_decode($designFile->v_designer_file);
                        $v_file_name = (array) json_decode($designFile->v_designer_file_name);

                        if ($request->has('sample_image_file')) {
                            $v_sample_file = (array) json_decode($designFile->v_designer_sample_file);
                            $v_sample_file_name = (array) json_decode($designFile->v_designer_sample_file_name);
                            $qcfile = array_merge($v_file, $v_sample_file);
                            $qcfilename = array_merge($v_file_name, $v_sample_file_name);
                        } else {
                            $qcfile = $v_file;
                            $qcfilename = $v_file_name;
                        }

                        $DesignerTT->v_file = json_encode($qcfile);
                        $DesignerTT->v_file_name = json_encode($qcfilename);
                        $DesignerTT->comment = '';
                        $DesignerTT->is_download = $is_download;
                        $DesignerTT->save();
                    }
                }

                $statusHist = new OrderStatusHistory;
                $statusHist->i_order_id = $record->id;
                $statusHist->i_administrator_id = auth()->guard('admin')->user()->id;
                $statusHist->user_role = auth()->guard('admin')->user()->e_user_type;
                if (isset($data['remark'])) {
                    $statusHist->comments = $data['remark'];
                }
                $statusHist->created_at = Carbon::now();

                $statusHist->i_order_status = $request->has('i_order_status') ? $data['i_order_status'] : $record->i_order_status_id;
                if ($request->has('order_designer_id') && $record->i_designer_id != $data['order_designer_id'] && $data['order_designer_id'] != '') {
                    $old_i_designer_id = $record->i_designer_id;
                    $record->i_designer_id = $data['order_designer_id'];
                }
                if ($record->save() && $designFile->save() && $statusHist->save()) {
                    if ($record->i_order_status_id == '8' || ($record->i_order_status_id == '7' && $record->is_paid_order_reopend == 2 )) {
                        // Send to Customer
                        $objEmailTemplate = EmailTemplate::find(7)->toArray();
                        $strTemplate = $objEmailTemplate['t_email_content'];
                        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                        $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
                        $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
                        $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $hashids->encode($record->id), $strTemplate);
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
                            $notificationData['i_user_id'] = $value;
                            $notificationData['v_message'] = 'Design file uploaded';
                            $this->saveNotifications($notificationData);
                        }
                    }

                    if (auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
                        $orderLog = [];
                        $orderLog['i_order_id'] = $record->id;
                        //$orderLog['v_message'] = 'The Sampling User has uploaded design files.';
                        $orderLog['v_message'] = $data['remark'];
                        $orderLog['e_user_type'] = 'Sampling User';
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        //$orderLog['status'] = 'Ready';
                        $orderLog['show_user_type'] = ['Admin' => 'Sampling completed', 'Quality Control' => 'Ready to review', 'Sampling User' => 'Completed', 'Customer' => 'Sampling completed'];
                        $orderLog['v_file'] = $designFile->v_designer_sample_file;
                        $orderLog['v_file_name'] = $designFile->v_designer_sample_file_name;
                        $this->saveOrderLog($orderLog);
                        $order_update = OrderUpdates::where('id', 29)->first();
                        if (isset($order_update) && $order_update->is_active == 1) {
                            $record->update_order = $order_update->text;
                        }
                        $record->save();
                    } elseif (auth()->guard('admin')->user()->e_user_type == 'Designer') {
                        $samplefile = (array) json_decode($designFile->v_designer_sample_file);
                        $samplefilename = (array) json_decode($designFile->v_designer_sample_file_name);
                        $designerfile = (array) json_decode($designFile->v_designer_file);
                        $designerfilename = (array) json_decode($designFile->v_designer_file_name);
                        $qcfile = array_merge($samplefile, $designerfile);
                        $qcfilename = array_merge($samplefilename, $designerfilename);
                        $orderLog = [];
                        $orderLog['i_order_id'] = $record->id;
                        $orderLog['v_message'] = 'The designer has uploaded design files.';
                        $orderLog['show_user_id'] = ['Designer' => $record->i_designer_id];
                        //$orderLog['v_message'] = $data['remark'];
                        $orderLog['e_user_type'] = 'Designer';
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        if ($record->request_type == "Vectors") {
                            $orderLog['show_user_type'] = ['Admin' => 'Design completed', 'Designer' => 'Completed', 'Customer' => 'Design completed'];
                            $order_update = OrderUpdates::where('id', 28)->first();
                            if (isset($order_update) && $order_update->is_active == 1) {
                                $record->update_order = $order_update->text;
                            }
                            $record->is_updated_date = Carbon::now();
                            $record->save();
                        } else {
                            if (empty($record->d_reopen_date)) {
                                if ($record->is_sewout == 1) {
                                    $orderLog['show_user_type'] = ['Admin' => 'Design completed', 'Designer' => 'Completed', 'Sampling User' => 'New order', 'Quality Control' => 'Design completed', 'Customer' => 'Design completed'];
                                    $order_update = OrderUpdates::where('id', 28)->first();
                                    if (isset($order_update) && $order_update->is_active == 1) {
                                        $record->update_order = $order_update->text;
                                    }
                                    $record->save();
                                } else {
                                    $orderLog['show_user_type'] = ['Admin' => 'QC review', 'Designer' => 'Completed', 'Quality Control' => 'Ready to review', 'Customer' => 'Quality check'];
                                    $order_update = OrderUpdates::where('id', 4)->first();
                                    if (isset($order_update) && $order_update->is_active == 1) {
                                        $record->update_order = $order_update->text;
                                    }
                                    $record->save();
                                }
                            } else {
                                if ($record->is_sewout == 1 && $record->is_reopen_sewout == 1) {
                                    $orderLog['show_user_type'] = ['Admin' => 'Design completed', 'Designer' => 'Completed', 'Sampling User' => 'Edit request', 'Quality Control' => 'Design completed', 'Customer' => 'Design completed'];
                                    $order_update = OrderUpdates::where('id', 28)->first();
                                    if (isset($order_update) && $order_update->is_active == 1) {
                                        $record->update_order = $order_update->text;
                                    }
                                    $record->save();
                                } else {
                                    $orderLog['show_user_type'] = ['Admin' => 'QC review', 'Designer' => 'Completed', 'Quality Control' => 'Ready to review', 'Customer' => 'Quality check'];
                                    $order_update = OrderUpdates::where('id', 4)->first();
                                    if (isset($order_update) && $order_update->is_active == 1) {
                                        $record->update_order = $order_update->text;
                                    }
                                    $record->save();
                                }
                            }
                        }
                        // $orderLog['status'] = 'Ready';
                        $orderLog['v_file'] = json_encode($qcfile);
                        $orderLog['v_file_name'] = json_encode($qcfilename);
                        $this->saveOrderLog($orderLog);
                    } elseif (auth()->guard('admin')->user()->e_user_type == 'Admin') {

                        if ($request->has('sample_image_file') || $request->has('designer_file')) {
                            $QcTT = new AdminUserTimeTracking;
                            $QcTT->order_id = $order_id;
                            $QcTT->admin_user_id = auth()->guard('admin')->user()->id;
                            $QcTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                            $QcTT->download_time = Carbon::now();
                            $QcTT->upload_time = Carbon::now();
                            $v_file = (array) json_decode($designFile->v_designer_file);
                            $v_file_name = (array) json_decode($designFile->v_designer_file_name);

                            if ($request->has('sample_image_file')) {
                                $v_sample_file = $TempSampleFiles;
                                $v_sample_file_name = $TempSFileNames;
                            }

                            if ($request->has('designer_file')) {
                                $v_design_file = $TempDesignerFiles;
                                $v_design_file_name = $TempFileNames;
                            }

                            if ($request->has('sample_image_file') && $request->has('designer_file')) {
                                $qcfile = array_merge($v_sample_file, $v_design_file);
                                $qcfilename = array_merge($v_sample_file_name, $v_design_file_name);
                            } elseif ($request->has('sample_image_file')) {
                                $qcfile = $v_sample_file;
                                $qcfilename = $v_sample_file_name;
                            } elseif ($request->has('designer_file')) {
                                $qcfile = $v_design_file;
                                $qcfilename = $v_design_file_name;
                            }

                            $QcTT->v_file = json_encode($qcfile);
                            $QcTT->v_file_name = json_encode($qcfilename);
                            //$QcTT->comment = '';
                            $QcTT->is_download = '0';
                            $QcTT->save();
                        }

                        $designs = [];
                        $resize_designs = [];
                        $convert_designs = [];
                        if ($old_order->order_detail->v_design !== null && $old_order->order_detail->v_design != '') {
                            $designs = json_decode($old_order->order_detail->v_design);
                            $resize_designs = json_decode($old_order->order_detail->v_resize_design_file);
                            $convert_designs = json_decode($old_order->order_detail->v_design_converted_file);
                            if (json_last_error() !== 0) {
                                $designs[] = $old_order->order_detail->v_design;
                                $resize_designs[] = $old_order->order_detail->v_resize_design_file;
                                $convert_designs[] = $old_order->order_detail->v_design_converted_file;
                            }
                        }
                        if ($old_order->i_order_status_id == 6 || ($old_order->i_order_status_id == 7 && $old_order->is_paid_order_reopend == 0 )) {
                            $order_update = OrderUpdates::where('id', 23)->first();
                            if (isset($order_update) && $order_update->is_active == 1) {
                                $record->update_order = $order_update->text;
                            }
                            $record->is_updated = '1';
                            $record->is_updated_date = Carbon::now();
                            $record->save();
                            $notificationsetting = OrderNotificationSettings::where(['customer_id' => $record->i_customer_id])->first();
                            if (isset($notificationsetting) && $notificationsetting->is_email_ready_active == 1) {
                                if (isset($designFile->v_designer_sample_file) && $designFile->v_designer_sample_file != null && $designFile->v_designer_sample_file != '' && ($request->has('sample_image_file') || $request->has('designer_file'))) {

                                    if ($request->has('sample_image_file')) {
                                        $v_sample_file = $TempSampleFiles;
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($v_sample_file['0']);
                                    } else {
                                        $sampledesignfileemail = json_decode($designFile->v_designer_sample_file);
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sampledesignfileemail['0']);
                                    }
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
                                        if ($old_order->order_detail->v_design_converted_file != '') {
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

                                $siteSettings = \App\Models\SiteSettings::first();
                                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                                    $mgClient = $this->getMailgunClient();
                                    $domain = $this->getMailgunDomain();
                                    $recipient = $record->customer->v_email;
                                    $recipient_cc = $record->customer->v_cc_email;
                                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                    $result = $mgClient->messages()->send($domain, array(
                                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                        'to' => $recipient,
                                        'cc' => $recipient_cc,
                                        'subject' => 'File updated for order #' . $record->v_order_id,
                                        'o:testmode' => $mode,
                                        'template' => ORDER_FILE_UPDATED,
                                        'v:USERNAME' => $record->customer->v_firstname,
                                        'v:ORDER_ID' => (string) $record->v_order_id,
                                        'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                        'v:IMAGE_LINK' => (string) $generate_url,
                                        'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                        'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                        'v:ORDER_PRICE' => '$' . $record->d_total_price,
                                        'v:PAY_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                                    ));
                                }
                            }
                        } else {
                            if (empty($record->d_reopen_date)) {
                                $order_update = OrderUpdates::where('id', 10)->first();
                                if (isset($order_update) && $order_update->is_active == 1) {
                                    $record->update_order = $order_update->text;
                                }
                                $record->is_updated = '1';
                                $record->is_updated_date = Carbon::now();
                                $record->save();

                                $notificationsetting = OrderNotificationSettings::where(['customer_id' => $record->i_customer_id])->first();
                                if (isset($notificationsetting) && $notificationsetting->is_email_ready_active == 1) {
                                    if (isset($designFile->v_designer_sample_file) && $designFile->v_designer_sample_file != null && $designFile->v_designer_sample_file != '') {
                                        $sampledesignfileemail = json_decode($designFile->v_designer_sample_file);
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sampledesignfileemail['0']);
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
                                            if ($old_order->order_detail->v_design_converted_file != '') {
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

                                    $siteSettings = \App\Models\SiteSettings::first();
                                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                                        $mgClient = $this->getMailgunClient();
                                        $domain = $this->getMailgunDomain();
                                        $recipient = $record->customer->v_email;
                                        $recipient_cc = $record->customer->v_cc_email;
                                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                        $result = $mgClient->messages()->send($domain, array(
                                            'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                            'to' => $recipient,
                                            'cc' => $recipient_cc,
                                            'subject' => 'You order #' . $record->v_order_id . ' completed',
                                            'o:testmode' => $mode,
                                            'template' => ORDER_COMPLETED,
                                            'v:USERNAME' => $record->customer->v_firstname,
                                            'v:ORDER_ID' => (string) $record->v_order_id,
                                            'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                            'v:IMAGE_LINK' => (string) $generate_url,
                                            'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                            'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                            'v:ORDER_PRICE' => '$' . $record->d_total_price,
                                            'v:PAY_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                                        ));
                                    }
                                }
                            } else {
                                $order_update = OrderUpdates::where('id', 8)->first();
                                if (isset($order_update) && $order_update->is_active == 1) {
                                    $record->update_order = $order_update->text;
                                }

                                $record->is_updated = '1';
                                $record->is_updated_date = Carbon::now();
                                $record->save();

                                if ($record->i_order_status_id == 7) {
                                    if (isset($designFile->v_designer_sample_file) && $designFile->v_designer_sample_file != null && $designFile->v_designer_sample_file != '') {
                                        $sampledesignfileemail = json_decode($designFile->v_designer_sample_file);
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sampledesignfileemail['0']);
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
                                            if ($old_order->order_detail->v_design_converted_file != '') {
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
                                    $siteSettings = \App\Models\SiteSettings::first();
                                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                                        $mgClient = $this->getMailgunClient();
                                        $domain = $this->getMailgunDomain();
                                        $recipient = $record->customer->v_email;
                                        $recipient_cc = $record->customer->v_cc_email;
                                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                        $result = $mgClient->messages()->send($domain, array(
                                            'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                            'to' => $recipient,
                                            'cc' => $recipient_cc,
                                            'subject' => 'Edit completed for you order #' . $record->v_order_id,
                                            'o:testmode' => $mode,
                                            'template' => EDIT_COMPLETED_WITH_PAID,
                                            'v:USERNAME' => $record->customer->v_firstname,
                                            'v:ORDER_ID' => (string) $record->v_order_id,
                                            'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                            'v:IMAGE_LINK' => (string) $generate_url,
                                            'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                            'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                            'v:TOTAL_PRICE' => '$' . $record->d_total_price,
                                            'v:DOWNLOAD_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                                        ));
                                    }
                                } else {
                                    if (isset($designFile->v_designer_sample_file) && $designFile->v_designer_sample_file != null && $designFile->v_designer_sample_file != '') {
                                        $sampledesignfileemail = json_decode($designFile->v_designer_sample_file);
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sampledesignfileemail['0']);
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
                                            if ($old_order->order_detail->v_design_converted_file != '') {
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
                                    $siteSettings = \App\Models\SiteSettings::first();
                                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                                        $mgClient = $this->getMailgunClient();
                                        $domain = $this->getMailgunDomain();
                                        $recipient = $record->customer->v_email;
                                        $recipient_cc = $record->customer->v_cc_email;
                                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                        $result = $mgClient->messages()->send($domain, array(
                                            'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                            'to' => $recipient,
                                            'cc' => $recipient_cc,
                                            'subject' => 'Edit completed for you order #' . $record->v_order_id,
                                            'o:testmode' => $mode,
                                            'template' => EDIT_COMPLETED_NOT_PAID,
                                            'v:USERNAME' => $record->customer->v_firstname,
                                            'v:ORDER_ID' => (string) $record->v_order_id,
                                            'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                            'v:IMAGE_LINK' => (string) $generate_url,
                                            'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                            'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                            'v:TOTAL_PRICE' => '$' . $record->d_total_price,
                                            'v:PAY_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                                        ));
                                    }
                                }
                            }
                        }

                        if ($old_order->i_order_status_id == 6 || ($old_order->i_order_status_id == 7 && $old_order->is_paid_order_reopend == 0 )) {
                            $order_notification = OrderNotifications::find(14);
                            if (!empty($order_notification) && $order_notification->is_active == 1) {
                                $notificationData = [];
                                $notificationData['i_order_id'] = $record->id;
                                $notificationData['e_msg_sent_to'] = 'Customer';
                                $notificationData['i_user_id'] = $record->i_customer_id;
                                $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                                $this->saveNotifications($notificationData);
                            }
                        } else {
                            if (empty($record->d_reopen_date)) {
                                $order_notification = OrderNotifications::find(1);
                                if (!empty($order_notification) && $order_notification->is_active == 1) {
                                    $notificationData = [];
                                    $notificationData['i_order_id'] = $record->id;
                                    $notificationData['e_msg_sent_to'] = 'Customer';
                                    $notificationData['i_user_id'] = $record->i_customer_id;
                                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                                    $this->saveNotifications($notificationData);
                                }
                            } else {
                                $order_notification = OrderNotifications::find(4);
                                if (!empty($order_notification) && $order_notification->is_active == 1) {
                                    $notificationData = [];
                                    $notificationData['i_order_id'] = $record->id;
                                    $notificationData['e_msg_sent_to'] = 'Customer';
                                    $notificationData['i_user_id'] = $record->i_customer_id;
                                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                                    $this->saveNotifications($notificationData);
                                }
                            }
                        }

                        if ($old_order->i_order_status_id == 6 || ($old_order->i_order_status_id == 7 && $old_order->is_paid_order_reopend == 0 )) {
                            if ($request->has('sample_image_file') || $request->has('designer_file')) {
                                $orderLog = [];
                                $orderLog['i_order_id'] = $record->id;
                                $orderLog['v_message'] = 'Files added';
                                $orderLog['e_user_type'] = 'Admin';
                                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                                $orderLog['show_user_type'] = ['Admin' => 'Files added', 'Customer' => 'File updated'];

                                $v_file = (array) json_decode($designFile->v_designer_file);
                                $v_file_name = (array) json_decode($designFile->v_designer_file_name);

                                if ($request->has('sample_image_file')) {
                                    $v_sample_file = $TempSampleFiles;
                                    $v_sample_file_name = $TempSFileNames;
                                }

                                if ($request->has('designer_file')) {
                                    $v_design_file = $TempDesignerFiles;
                                    $v_design_file_name = $TempFileNames;
                                }

                                if ($request->has('sample_image_file') && $request->has('designer_file')) {
                                    $qcfile = array_merge($v_sample_file, $v_design_file);
                                    $qcfilename = array_merge($v_sample_file_name, $v_design_file_name);
                                } elseif ($request->has('sample_image_file')) {
                                    $qcfile = $v_sample_file;
                                    $qcfilename = $v_sample_file_name;
                                } elseif ($request->has('designer_file')) {
                                    $qcfile = $v_design_file;
                                    $qcfilename = $v_design_file_name;
                                }
                                $orderLog['v_file'] = json_encode($qcfile);
                                $orderLog['v_file_name'] = json_encode($qcfilename);
                                $this->saveOrderLog($orderLog);
                            }
                        } else {

                            if ($request->has('sample_image_file') || $request->has('designer_file')) {
                                $orderLog = [];
                                $orderLog['i_order_id'] = $record->id;
                                $orderLog['v_message'] = 'The Admin has uploaded design files and approved.';
                                $orderLog['e_user_type'] = 'Admin';
                                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                                if (empty($record->d_reopen_date)) {
                                    $orderLog['show_user_type'] = ['Admin' => 'Completed', 'Customer' => 'Completed'];
                                } else {
                                    $orderLog['show_user_type'] = ['Admin' => 'Edit completed', 'Customer' => 'Edit completed'];
                                }
                                $v_file = (array) json_decode($designFile->v_designer_file);
                                $v_file_name = (array) json_decode($designFile->v_designer_file_name);

                                if ($request->has('sample_image_file')) {
                                    $v_sample_file = $TempSampleFiles;
                                    $v_sample_file_name = $TempSFileNames;
                                }

                                if ($request->has('designer_file')) {
                                    $v_design_file = $TempDesignerFiles;
                                    $v_design_file_name = $TempFileNames;
                                }

                                if ($request->has('sample_image_file') && $request->has('designer_file')) {
                                    $qcfile = array_merge($v_sample_file, $v_design_file);
                                    $qcfilename = array_merge($v_sample_file_name, $v_design_file_name);
                                } elseif ($request->has('sample_image_file')) {
                                    $qcfile = $v_sample_file;
                                    $qcfilename = $v_sample_file_name;
                                } elseif ($request->has('designer_file')) {
                                    $qcfile = $v_design_file;
                                    $qcfilename = $v_design_file_name;
                                }
                                $orderLog['v_file'] = json_encode($qcfile);
                                $orderLog['v_file_name'] = json_encode($qcfilename);
                                $this->saveOrderLog($orderLog);
                            } else {
                                $orderLog = [];
                                $orderLog['i_order_id'] = $record->id;
                                $orderLog['v_message'] = 'Order approved';
                                //$orderLog['v_message'] = 'Order approved';
                                $orderLog['e_user_type'] = 'Admin';
                                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                                // $orderLog['status'] = 'Completed';
                                if (empty($record->d_reopen_date)) {
                                    $orderLog['show_user_type'] = ['Admin' => 'Completed', 'Customer' => 'Completed'];
                                } else {
                                    $orderLog['show_user_type'] = ['Admin' => 'Edit completed', 'Customer' => 'Edit completed'];
                                }
                                $this->saveOrderLog($orderLog);
                            }
                        }
                    } elseif (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
                        // $samplefile = (array) json_decode($designFile->v_designer_sample_file);
                        // $samplefilename = (array) json_decode($designFile->v_designer_sample_file_name);
                        if ($request->has('sewout_image_file')) {
                            $samplefile = (array) json_decode($designFile->v_sewout_file);
                            $samplefilename = (array) json_decode($designFile->v_sewout_filename);
                        }

                        if ($request->has('sample_image_file')) {
                            $samplefile = $LogsTempSampleFiles;
                            $samplefilename = $LogsTempSFileNames;
                        }
                        $designerfile = (array) json_decode($designFile->v_designer_file);
                        $designerfilename = (array) json_decode($designFile->v_designer_file_name);
                        if ($request->has('sample_image_file')) {
                            $qcfile = array_merge($samplefile, $designerfile);
                            $qcfilename = array_merge($samplefilename, $designerfilename);
                        } else {
                            $qcfile = $designerfile;
                            $qcfilename = $designerfilename;
                        }
                        $orderLog = [];
                        $orderLog['i_order_id'] = $record->id;
                        //$orderLog['v_message'] = 'The Quality Control has uploaded design files.';
                        $orderLog['v_message'] = $data['remark'];
                        $orderLog['e_user_type'] = 'Quality Control';
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        $orderLog['show_user_id'] = ['Designer' => $record->i_designer_id,];
                        if ($data['i_order_status'] == '6') {
                            if (empty($record->d_reopen_date)) {
                                $orderLog['show_user_type'] = ['Admin' => 'Completed', 'Quality Control' => 'Completed', 'Customer' => 'Completed'];
                            } else {
                                $orderLog['show_user_type'] = ['Admin' => 'Edit completed', 'Quality Control' => 'Edit completed', 'Customer' => 'Edit completed'];
                            }
                        } elseif ($data['i_order_status'] == '5') {
                            $order_update = OrderUpdates::where('id', 3)->first();
                            if (isset($order_update) && $order_update->is_active == 1) {
                                $record->update_order = $order_update->text;
                            }
                            $record->save();
                            $timeTracking = AdminUserTimeTracking::where(['admin_user_id' => $record->i_designer_id, 'order_id' => $record->id])->count();
                            if ($timeTracking > 0) {
                                $orderLog['show_user_type'] = ['Admin' => 'Desingn decline', 'Designer' => 'Design changes', 'Quality Control' => 'Design declined', 'Customer' => 'In-process'];
                            } else {
                                $orderLog['show_user_type'] = ['Admin' => 'Desingn decline', 'Designer' => 'New order', 'Quality Control' => 'Design declined', 'Customer' => 'In-process'];
                            }
                        } else {
                            $orderLog['show_user_type'] = ['Admin' => 'Quality check completed', 'Quality Control' => 'Completed', 'Customer' => 'Quality check completed'];
                            $order_update = OrderUpdates::where('id', 31)->first();
                            if (isset($order_update) && $order_update->is_active == 1) {
                                $record->update_order = $order_update->text;
                            }
                            $record->save();
                        }
                        // $orderLog['status'] = 'Ready';
                        $orderLog['v_file'] = json_encode($qcfile);
                        $orderLog['v_file_name'] = json_encode($qcfilename);
                        $this->saveOrderLog($orderLog);
                    }
                    return 'TRUE';
                }
            }
        }

        return 'FALSE';
    }

    public function uploadDigitizerFiles(Request $request) {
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
                        $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . DEGITIZER_FILES_PATH;
                        $DesignerFiles[] = $record->v_order_id . '/' . DEGITIZER_FILES_PATH . '/' . $fileName;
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
                    $designFile->v_designer_digitized_file = json_encode($DesignerFiles);
                    $designFile->v_designer_digitized_filename = json_encode($FileNames);
                    $designFile->created_at = Carbon::now();

                    $is_sampling = 0;
                    if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
                        $DesignerSamplingTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type, 'is_rework' => 1])->orderBy('created_at', 'desc')->first();
                        if ($DesignerSamplingTT)
                            $is_sampling = $DesignerSamplingTT->is_sampling;
                        $DesignerTT = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_id' => auth()->guard('admin')->user()->id, 'is_reopen' => 0, 'is_rework' => 0])->whereNull('upload_time')->orderBy('created_at', 'desc')->first();
                        if ($DesignerTT) {
//                            $DesignerTT = new AdminUserTimeTracking;
                            $DesignerTT->order_id = $order_id;
                            $DesignerTT->admin_user_id = auth()->guard('admin')->user()->id;
                            $DesignerTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                            $DesignerTT->upload_time = Carbon::now();
                            $DesignerTT->v_file = $designFile->v_designer_digitized_file;
                            $DesignerTT->v_file_name = $designFile->v_designer_digitized_filename;
                            $DesignerTT->comment = $data['designer_remark'];
                            $DesignerTT->is_last_working_file = 0;
                            $DesignerTT->save();
                        } else {
                            $today = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
                            $DesignerLastTT = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id])->whereNotNull('upload_time')->where(DB::raw('DATE(`upload_time`)'), '>=', $today)->orderBy('upload_time', 'desc')->first();
                            $DesignerLastLoginTT = AdminUserWorkTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id])->where(DB::raw('DATE(`start_time`)'), '>=', $today)->orderBy('start_time', 'desc')->first();

                            $download_time = Carbon::now();
                            $is_download = '0';
                            if ($DesignerLastTT) {
                                $download_time = $DesignerLastTT->upload_time;
                                $is_download = '1';
                            } elseif ($DesignerLastLoginTT) {
                                $download_time = $DesignerLastLoginTT->start_time;
                                $is_download = '1';
                            }

                            $DesignerTT = new AdminUserTimeTracking;
                            $DesignerTT->order_id = $order_id;
                            $DesignerTT->admin_user_id = auth()->guard('admin')->user()->id;
                            $DesignerTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                            $DesignerTT->download_time = $download_time;
                            $DesignerTT->upload_time = Carbon::now();
                            $DesignerTT->v_file = $designFile->v_designer_digitized_file;
                            $DesignerTT->v_file_name = $designFile->v_designer_digitized_filename;
                            $DesignerTT->comment = $data['designer_remark'];
                            $DesignerTT->is_download = $is_download;
                            $DesignerTT->save();
                        }
                    }
                    $statusHist = new OrderStatusHistory;
                    $statusHist->i_order_id = $record->id;
                    $statusHist->i_administrator_id = auth()->guard('admin')->user()->id;
                    $statusHist->user_role = auth()->guard('admin')->user()->e_user_type;
                    $statusHist->comments = $data['designer_remark'];
                    $statusHist->created_at = Carbon::now();

                    if ($record->is_sewout == 0 || $is_sampling == 0) {
                        if ($record->i_order_status_id == 7) {
                            $record->is_paid_order_reopend = 3;
                        } else {
                            $record->i_order_status_id = 10;
                        }
                        $statusHist->i_order_status = 10;
                    } else {
                        if ($record->i_order_status_id == 7) {
                            $record->is_paid_order_reopend = 3;
                        } else {
                            $record->i_order_status_id = 13;
                        }
                        $statusHist->i_order_status = 13;
                    }
                    $record->qc_id = $order_id = $hashids->decode($data['qc_id'])[0];
                    $order_update = OrderUpdates::where('id', 4)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }

                    if ($record->save() && $designFile->save() && $statusHist->save()) {
                        $orderLog = [];
                        $orderLog['i_order_id'] = $record->id;
                        //$orderLog['v_message'] = 'The designer has uploaded design files.';
                        $orderLog['v_message'] = $data['designer_remark'];
                        $orderLog['e_user_type'] = 'Designer';
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        $orderLog['show_user_id'] = ['Designer' => $record->i_designer_id];
                        if (empty($record->d_reopen_date)) {
                            if ($record->is_sewout == 1) {
                                $orderLog['show_user_type'] = ['Admin' => 'Design completed', 'Designer' => 'Completed', 'Sampling User' => 'New order', 'Quality Control' => 'Design completed', 'Customer' => 'Design completed'];
                                $order_update = OrderUpdates::where('id', 28)->first();
                                if (isset($order_update) && $order_update->is_active == 1) {
                                    $record->update_order = $order_update->text;
                                }
                                $record->save();
                            } else {
                                $orderLog['show_user_type'] = ['Admin' => 'QC review', 'Designer' => 'Completed', 'Quality Control' => 'Ready to review', 'Customer' => 'Quality check'];
                                $order_update = OrderUpdates::where('id', 4)->first();
                                if (isset($order_update) && $order_update->is_active == 1) {
                                    $record->update_order = $order_update->text;
                                }
                                $record->save();
                            }
                        } else {
                            if ($record->is_sewout == 1 && $record->is_reopen_sewout == 1) {
                                $orderLog['show_user_type'] = ['Admin' => 'Design completed', 'Designer' => 'Completed', 'Sampling User' => 'New order', 'Quality Control' => 'Design completed', 'Customer' => 'Design completed'];
                                $order_update = OrderUpdates::where('id', 28)->first();
                                if (isset($order_update) && $order_update->is_active == 1) {
                                    $record->update_order = $order_update->text;
                                }
                            } else {
                                $orderLog['show_user_type'] = ['Admin' => 'QC review', 'Designer' => 'Completed', 'Quality Control' => 'Ready to review', 'Customer' => 'Quality check'];
                                $order_update = OrderUpdates::where('id', 4)->first();
                                if (isset($order_update) && $order_update->is_active == 1) {
                                    $record->update_order = $order_update->text;
                                }
                                $record->save();
                            }
                        }
                        //$orderLog['status'] = 'In-Process';
                        $orderLog['v_file'] = $designFile->v_designer_digitized_file;
                        $orderLog['v_file_name'] = $designFile->v_designer_digitized_filename;
                        $this->saveOrderLog($orderLog);

//                        if ($record->i_order_status_id == '8' || ($record->i_order_status_id == '7' && $record->is_paid_order_reopend == 2 )) {
//// Send to Customer
//                            $objEmailTemplate = EmailTemplate::find(7)->toArray();
//                            $strTemplate = $objEmailTemplate['t_email_content'];
//                            $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
//                            $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
//                            $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
//                            $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
//                            $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $hashids->encode($record->id), $strTemplate);
//
//                            $sendEmailData['from'] = CONTACT_EMAIL_ID;
//                            $sendEmailData['from_name'] = SITE_NAME;
//                            $sendEmailData['subject'] = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
//
//                            $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
//                            $sendEmailData['email'] = ORDER_UPDATE_EMAIL_ID;
//                            $sendEmailData['strTemplate'] = $email_body;
//                            $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
//                            dispatch($sendEmail);
//
//                            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
//                            foreach ($admins as $key => $value) {
//                                $notificationData = [];
//                                $notificationData['i_order_id'] = $record->id;
//                                $notificationData['e_msg_sent_to'] = 'Admin';
//                                $notificationData['i_user_id'] = $value;
//                                $notificationData['v_message'] = 'The designer has uploaded design files for order ' . $record->v_order_id;
//                                $this->saveNotifications($notificationData);
//                            }
//
//                            $orderLog = [];
//                            $orderLog['i_order_id'] = $record->id;
//                            $orderLog['v_message'] = 'The designer has uploaded design files.';
//                            $this->saveOrderLog($orderLog);
//                        }
                        return 'TRUE';
                    }
                }
            }
        }

        return 'FALSE';
    }

    public function sendCompletedEmail($id, Request $request) {
        // return $id;
        $hashids = new Hashids();
        // $order_id = $request->get('order_id');
        $order_id = $hashids->decode($id)[0];
        $old_order = Orders::with(['order_detail'])->where('id', $order_id)->first();
        $record = Orders::where('id', $order_id)/* ->where('e_request_type', 'Place Order') */->first();
        $record->v_completed_email_count = (int) $record->v_completed_email_count + 1;
        $record->save();
        $designFile = OrderDesignFiles::where('i_rel_id', $order_id)->orderBy('id', 'DESC')->first();
        $designs = [];
        $resize_designs = [];
        $convert_designs = [];
        if ($old_order->order_detail->v_design !== null && $old_order->order_detail->v_design != '') {
            $designs = json_decode($old_order->order_detail->v_design);
            $resize_designs = json_decode($old_order->order_detail->v_resize_design_file);
            $convert_designs = json_decode($old_order->order_detail->v_design_converted_file);
            if (json_last_error() !== 0) {
                $designs[] = $old_order->order_detail->v_design;
                $resize_designs[] = $old_order->order_detail->v_resize_design_file;
                $convert_designs[] = $old_order->order_detail->v_design_converted_file;
            }
        }
        if (empty($record->d_reopen_date)) {
            $notificationsetting = OrderNotificationSettings::where(['customer_id' => $record->i_customer_id])->first();
            if (isset($notificationsetting) && $notificationsetting->is_email_ready_active == 1) {
                if (isset($designFile->v_designer_sample_file) && $designFile->v_designer_sample_file != null && $designFile->v_designer_sample_file != '') {
                    $sampledesignfileemail = json_decode($designFile->v_designer_sample_file);
                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sampledesignfileemail['0']);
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
                        if ($old_order->order_detail->v_design_converted_file != '') {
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

                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $record->customer->v_email;
                    $recipient_cc = $record->customer->v_cc_email;
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'You order #' . $record->v_order_id . ' completed',
                        'o:testmode' => $mode,
                        'template' => ORDER_COMPLETED,
                        'v:USERNAME' => $record->customer->v_firstname,
                        'v:ORDER_ID' => (string) $record->v_order_id,
                        'v:ORDER_NAME' => $record->order_detail->v_design_name,
                        'v:IMAGE_LINK' => (string) $generate_url,
                        'v:TURNAROUND' => isset($record->order_detail->order_turnaround->text) ? (string) $record->order_detail->order_turnaround->text : '',
                        'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                        'v:ORDER_PRICE' => '$' . $record->d_total_price,
                        'v:PAY_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                    ));
                }
            }
        } else {
            if ($record->i_order_status_id == 7) {
                if (isset($designFile->v_designer_sample_file) && $designFile->v_designer_sample_file != null && $designFile->v_designer_sample_file != '') {
                    $sampledesignfileemail = json_decode($designFile->v_designer_sample_file);
                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sampledesignfileemail['0']);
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
                        if ($old_order->order_detail->v_design_converted_file != '') {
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
                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $record->customer->v_email;
                    $recipient_cc = $record->customer->v_cc_email;
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Edit completed for you order #' . $record->v_order_id,
                        'o:testmode' => $mode,
                        'template' => EDIT_COMPLETED_WITH_PAID,
                        'v:USERNAME' => $record->customer->v_firstname,
                        'v:ORDER_ID' => (string) $record->v_order_id,
                        'v:ORDER_NAME' => $record->order_detail->v_design_name,
                        'v:IMAGE_LINK' => (string) $generate_url,
                        'v:TURNAROUND' => isset($record->order_detail->order_turnaround->text) ? (string) $record->order_detail->order_turnaround->text : '',
                        'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                        'v:TOTAL_PRICE' => '$' . $record->d_total_price,
                        'v:DOWNLOAD_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                    ));
                }
            } else {
                if (isset($designFile->v_designer_sample_file) && $designFile->v_designer_sample_file != null && $designFile->v_designer_sample_file != '') {
                    $sampledesignfileemail = json_decode($designFile->v_designer_sample_file);
                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sampledesignfileemail['0']);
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
                        if ($old_order->order_detail->v_design_converted_file != '') {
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
                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $record->customer->v_email;
                    $recipient_cc = $record->customer->v_cc_email;
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Edit completed for you order #' . $record->v_order_id,
                        'o:testmode' => $mode,
                        'template' => EDIT_COMPLETED_NOT_PAID,
                        'v:USERNAME' => $record->customer->v_firstname,
                        'v:ORDER_ID' => (string) $record->v_order_id,
                        'v:ORDER_NAME' => $record->order_detail->v_design_name,
                        'v:IMAGE_LINK' => (string) $generate_url,
                        'v:TURNAROUND' => isset($record->order_detail->order_turnaround->text) ? (string) $record->order_detail->order_turnaround->text : '',
                        'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                        'v:TOTAL_PRICE' => '$' . $record->d_total_price,
                        'v:PAY_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                    ));
                }
            }
        }
        $data['message'] = "TRUE";
        $data['count'] = $record->v_completed_email_count;
        return $data;
    }

    public function anyDelete($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
//        $record = Orders::where('id', $id)->where('e_request_type', 'Place Order')->first();
        $record = Orders::where('id', $id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->first();
        if (!empty($record)) {
            $data = $request->all();
            if ($data)
                $record->cancel_remark = $data['cancel_remark'];
            $record->is_delete = '1';
            if (empty($record->d_reopen_date)) {
                $order_update = OrderUpdates::where('id', 11)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
            } else {
                $order_update = OrderUpdates::where('id', 30)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
            }
            $record->is_updated = '1';
            $record->is_updated_date = Carbon::now();
            if ($record->save()) {
                $order_notification = OrderNotifications::find(5);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $record->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                    $this->saveNotifications($notificationData);
                }
                $designs = [];
                $resize_designs = [];
                $convert_designs = [];
                if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                    $designs = json_decode($record->order_detail->v_design);
                    $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                    $convert_designs = json_decode($record->order_detail->v_design_converted_file);
                    if (json_last_error() !== 0) {
                        $designs[] = $record->order_detail->v_design;
                        $resize_designs[] = $record->order_detail->v_resize_design_file;
                        $convert_designs[] = $record->order_detail->v_design_converted_file;
                    }
                }
                if (empty($record->d_reopen_date)) {
                    $notificationsetting = OrderNotificationSettings::where(['customer_id' => $record->i_customer_id])->first();
                    if (isset($notificationsetting) && $notificationsetting->is_email_cancelled_active == 1) {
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
                            $recipient_cc = $record->customer->v_cc_email;
                            $total_price = (($record->d_total_price + ((isset($record->d_additional_cost) && $record->d_additional_cost != '' ) ? $record->d_additional_cost : 0)) - ((isset($record->d_discount_amount) && $record->d_discount_amount != '' ) ? $record->d_discount_amount : 0));
                            $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                            $result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                'subject' => 'Your order #' . $record->v_order_id . ' is canceled',
                                'o:testmode' => $mode,
                                'template' => ORDER_CANCELLED,
                                'v:USERNAME' => $record->customer->v_firstname,
                                'v:ORDER_ID' => (string) $record->v_order_id,
                                'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                'v:IMAGE_LINK' => (string) $generate_url,
                                'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                'v:TOTAL_PRICE' => '$' . $total_price,
                                'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                            ));
                        }
                    }
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = $data['cancel_remark'];
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'Order canceled', 'Customer' => 'Order canceled'];
                    // $orderLog['status'] = 'Order canceled';

                    $this->saveOrderLog($orderLog);
                } else {
                    $notificationsetting = OrderNotificationSettings::where(['customer_id' => $record->i_customer_id])->first();
                    if (isset($notificationsetting) && $notificationsetting->is_email_edit_request_cancelled_active == 1) {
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
                            $recipient_cc = $record->customer->v_cc_email;
                            $total_price = (($record->d_total_price + ((isset($record->d_additional_cost) && $record->d_additional_cost != '' ) ? $record->d_additional_cost : 0)) - ((isset($record->d_discount_amount) && $record->d_discount_amount != '' ) ? $record->d_discount_amount : 0));
                            $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                            $result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                'subject' => 'Edit request canceled for your order #' . $record->v_order_id,
                                'o:testmode' => $mode,
                                'template' => EDIT_REQUEST_CANCELLED,
                                'v:USERNAME' => $record->customer->v_firstname,
                                'v:ORDER_ID' => (string) $record->v_order_id,
                                'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                'v:IMAGE_LINK' => (string) $generate_url,
                                'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                'v:TOTAL_PRICE' => '$' . $total_price,
                                'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                            ));
                        }
                    }
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Edit request canceled';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'Edit canceled', 'Customer' => 'Edit canceled'];
                    // $orderLog['status'] = 'Edit request canceled';
                    $this->saveOrderLog($orderLog);
                }
                if ($data && !isset($data['remark_from'])) {
                    Session::flash('success-message', 'Order canceled.');
                    return 'TRUE';
                    //return redirect(ADMIN_URL . 'order/detail/' . $hashids->encode($id));
                }
                return 'TRUE';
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
        $record = Orders::where('id', $id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->first();
        if (!empty($record)) {
            $record->is_delete = '0';
            if ($record->e_request_type == 'Get A Quote') {
                $order_update = OrderUpdates::where('id', 32)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
            } else {
                $order_update = OrderUpdates::where('id', 12)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
            }
            $record->is_updated = '1';
            $record->is_updated_date = Carbon::now();
            if ($record->save()) {
                $order_notification = OrderNotifications::find(6);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $record->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                    $this->saveNotifications($notificationData);
                }
                if ($record->e_request_type == 'Get A Quote') {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Quote request restored';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    // $orderLog['status'] = 'Quote requested';
                    $orderLog['show_user_type'] = ['Admin' => 'Quote restored', 'Customer' => 'Quote restored'];
                    $this->saveOrderLog($orderLog);
                } else {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Order restored';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    // $orderLog['status'] = 'New order';
                    $orderLog['show_user_type'] = ['Admin' => 'Order restored', 'Customer' => 'Order restored'];
                    $this->saveOrderLog($orderLog);
                }
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function detailAnyRestore($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id);
        $record = Orders::where('id', $id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->first();
        if (!empty($record)) {
            $record->is_delete = '0';
            if ($record->e_request_type == 'Get A Quote') {
                $order_update = OrderUpdates::where('id', 32)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
            } else {
                $order_update = OrderUpdates::where('id', 12)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
            }
            $record->is_updated = '1';
            $record->is_updated_date = Carbon::now();
            if ($record->save()) {
                $order_notification = OrderNotifications::find(6);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $record->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                    $this->saveNotifications($notificationData);
                }
                if ($record->e_request_type == 'Get A Quote') {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Quote request restored';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'Quote restored', 'Customer' => 'Quote restored'];
                    // $orderLog['status'] = 'Quote requested';
                    $this->saveOrderLog($orderLog);
                } else {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Order restored';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'Order restored', 'Customer' => 'Order restored'];
                    // $orderLog['status'] = 'New order';
                    $this->saveOrderLog($orderLog);
                }
                Session::flash('success-message', 'Order restored.');
                return 'TRUE';
                //return redirect(ADMIN_URL . 'order/detail/' . $hashids->encode($id));
            } else {
                Session::flash('error-message', 'Please try again later.');
                return 'FALSE';
                //return redirect(ADMIN_URL . 'order/detail/' . $hashids->encode($id));
            }
        } else {
            Session::flash('error-message', 'Please try again later.');
            return 'FALSE';
            //return redirect(ADMIN_URL . 'order/detail/' . $hashids->encode($id));
        }
    }

    public function downloadOrderFile($fileType, $order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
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
            $hashids = new Hashids();

            $data['order_id'] = $hashids->decode($data['order_id'])[0];
            $orderComment = new OrderComments;
            $orderComment->i_order_id = $data['order_id'];
            $orderComment->v_comments = $data['message_text'];
            if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
                $orderComment->i_designer_id = auth()->guard('admin')->user()->id;
            } else {
                $orderComment->i_adminuser_id = auth()->guard('admin')->user()->id;
            }
            $orderComment->e_page = $data['page_type'];
            $orderComment->comment_for = isset($data['comment_for']) ? $data['comment_for'] : 'Designer';

            $total_attachment = OrderComments::where('i_order_id', $orderComment->i_order_id)->whereNotNull('v_attachments')->count();
            $order = Orders::find($orderComment->i_order_id);
            $record = Orders::with(['order_detail'])->where('id', $orderComment->i_order_id)->whereHas('order_detail')->first();
            $order_update = OrderUpdates::where('id', 2)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $order->update_order = $order_update->text;
            }
            $order->is_updated = '1';
            $order->is_updated_date = Carbon::now();
            $order->save();
            $files_name = [];
            $s3 = $this->getS3Client();
            $bucket = $this->getS3Bucket();
            if (isset($data['attachments']) && count($data['attachments']) > 0) {
                $attachments = $data['attachments'];

                foreach ($attachments as $index => $file) {
                    $cnt = ($index >= 1) ? $index : '';
                    $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
//                    $filename = 'attach-' . str_random(5) . $index . '_' . $file->getClientOriginalName();
                    $filePath = ORDER_FILES_PATH . '/' . $order->v_order_id . '/' . ATTACHMENT_FILE_PATH;
                    $files_name[] = $order->v_order_id . '/' . ATTACHMENT_FILE_PATH . '/' . $fileName;
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $fileName,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                    //$files_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
//                    if ($file->move(ATTACHMENTS_PATH, $filename)) {
//                        $files_name[] = $filename;
//                    }
                }
                $orderComment->v_attachments = '["' . implode('","', $files_name) . '"]';
            }
            $last_messages = OrderComments::where('i_order_id', $orderComment->i_order_id)->orderBy('id', 'desc')->select('v_comments')->limit(3)->get();
            if ($orderComment->save()) {
                $lastId = $orderComment->id - 1;
                $chatEvent['last_message_id'] = $lastId;
                $chatEvent['order_id'] = $data['order_id'];
                $chatEvent['page_type'] = $data['page_type'];
                $chatEvent['comment_for_which'] = 'New';
                if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
                    $chatEvent['request_from'] = 'Admin';
                    event(new \App\Events\ChatMessage('AdminLatestChat', $chatEvent));
                } else {
                    if ($data['comment_for'] == 'Designer') {
                        $chatEvent['request_from'] = 'Designer';
                        event(new \App\Events\ChatMessage('DesignerLatestChat', $chatEvent));
                    } else {
                        $chatEvent['request_from'] = 'Customer';
                        event(new \App\Events\ChatMessage('GetLatestChat', $chatEvent));
                    }
                }
                // $objEmailTemplate = EmailTemplate::find(4)->toArray();
                // $strTemplate = $objEmailTemplate['t_email_content'];
                // $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                // $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                // $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
                // $strTemplate = str_replace('[ORDER_ID]', $order->v_order_id, $strTemplate);
                // $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                // $strTemplate = str_replace('[COMMENT]', nl2br($orderComment->v_comments), $strTemplate);
                // $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . ($data['page_type'] == 'Order' ? 'order/' : 'quotation/') . $hashids->encode($order->v_order_id), $strTemplate);
                // $sendEmailData['email'] = $order->customer->v_email;
                // $sendEmailData['from'] = CONTACT_EMAIL_ID;
                // $sendEmailData['from_name'] = SITE_NAME;
                // $sendEmailData['subject'] = $subject;

                $attachments = [];
                $attachmentHtml = [];
                $attachment_mail_html = '';

                $attachment_name = [];
                $cnt_index = 0;
                $cntindex = 0;
                if ($total_attachment > 0) {
                    $cntindex = ($total_attachment + 1);
                }
                if (count($files_name) > 0) {
                    $attachment_mail_html = '<div class="attachments" style="margin-top: 5px;"><p style="line-height: 20px; margin-bottom: 5px;font-weight: bold;" >Attachments: </p>';
                    foreach ($files_name as $index => $file) {
                        //$attachments[] = S3_URL . ORDER_FILES_PATH . '/' . $file;
                        //$attachments[] = \App\Http\Controllers\AuthenticateController::getURI($file);
                        $nameArr = explode(".", $file);
                        $fileExt = strtolower(end($nameArr));
                        $nameArr = explode(".", $file);
                        if (count($nameArr) > 1 && Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $file)) {
                            $attachments[] = \App\Http\Controllers\AuthenticateController::getURI($file);
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($file);
                            $ext = strtolower(end($nameArr));
                            if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                $attachment_mail_html .= '<a href="' . S3_URL . ORDER_FILES_PATH . '/' . $file . '" class="fancybox-img-link" data-rel="fancybox-button" data-fancybox="image" style="margin-right: 5px;"><img class="" src="' . S3_URL . ORDER_FILES_PATH . '/' . $file . '" style="width: 60px;"></a>';
                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                $dis_name = $order->v_order_id . '_' . $record->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                $download_url = SITE_URL . 'get-image/' . $file . '/' . $dis_name;
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($file);
                                $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $file);
                                if ($file_size >= 1048576) {
                                    $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                } else {
                                    $file_size = number_format($file_size / 1024, 2) . ' KB';
                                }
                                if ($order->v_order_id > LAST_OLD_ORDER) {
                                    $attachmentHtml[] = '<a href="' . $generate_url . '" class="fancybox-img-link" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;" /></a><a href="' . $download_url . '" download="' . $dis_name . '" style="font-size: 13px;">' . $dis_name . '</a><br>';
                                } else {
                                    $attachmentHtml[] = '<a href="' . $download_url . '" download="' . $dis_name . '" style="font-size: 13px;">' . $dis_name . '</a><br>';
                                }
                            } else {
                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                $dis_name = $order->v_order_id . '_' . $record->order_detail->v_design_name . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                $download_url = SITE_URL . 'get-image/' . $file . '/' . $dis_name;
                                $attachment_mail_html .= '<a href="' . S3_URL . ORDER_FILES_PATH . $file . '" download >' . $dis_name . '</a>';
                                $attachment_name[] = $dis_name;

                                $attachmentHtml[] = '<a href="' . $download_url . '" download="' . $dis_name . '" >' . $dis_name . '</a><br>';
                            }
                        }
                    }
                }
                // $strTemplate = str_replace('[ATTACHMENT_FILES]', $attachment_mail_html, $strTemplate);
                // $sendEmailData['strTemplate'] = $strTemplate;
                // $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                // dispatch($sendEmail);
                $old_designs = [];
                $resize_designs = [];
                $convert_designs = [];
                if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                    $old_designs = json_decode($record->order_detail->v_design);
                    $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                    $convert_designs = json_decode($record->order_detail->v_design_converted_file);
                    if (json_last_error() !== 0) {
                        $old_designs[] = $record->order_detail->v_design;
                        $resize_designs[] = $record->order_detail->v_resize_design_file;
                        $convert_designs[] = $record->order_detail->v_design_converted_file;
                    }
                }

                $file_ext = isset($old_designs[0]) ? strtolower(pathinfo($old_designs['0'], PATHINFO_EXTENSION)) : '';
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $file_ext = isset($old_designs[0]) ? strtolower(pathinfo($old_designs['0'], PATHINFO_EXTENSION)) : '';
                    if (empty($resize_designs)) {
                        if (isset($old_designs[0]))
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($old_designs['0']);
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
                        $file_ext = isset($convert_designs['0']) ? strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION)) : '';
                        $generate_url = DEFAULT_IMAGE;
                    }
                }

                $message['LAST_MESSAGE'] = [];
                if (isset($last_messages) && !empty($last_messages)) {
                    foreach ($last_messages as $key => $value) {
                        $message['LAST_MESSAGE'][] = array(
                            'LAST_MSG' => nl2br($value->v_comments),
                        );
                    }
                }
                $message['LAST_MESSAGE'] = array_reverse($message['LAST_MESSAGE']);
                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $record->customer->v_email;
                    $recipient_cc = $record->customer->v_cc_email;
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $result = array(
                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Order #' . $order->v_order_id . ' - New message received',
                        'o:testmode' => $mode,
                        'template' => NEW_MESSAGE,
                        'h:X-Mailgun-Variables' => json_encode($message),
                        'v:USERNAME' => $order->customer->v_firstname,
                        'v:ORDER_ID' => (string) $order->v_order_id,
                        'v:IMAGE_LINK' => (string) $generate_url,
                        'v:NEW_MESSAGE' => nl2br($orderComment->v_comments),
                        'v:REPLY_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                    );
                    $email_send = $mgClient->messages()->send($domain, $result);
                }
                $order_notification = OrderNotifications::find(2);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['is_chat_notification'] = 1;
                    $notificationData['i_user_id'] = $order->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                    if (empty($attachments)) {
                        $notificationData['v_message'] = str_replace('[MESSAGE]', $data['message_text'], $notificationData['v_message']);
                    } else {
                        $notificationData['v_message'] = str_replace('[MESSAGE]', 'attachment', $notificationData['v_message']);
                    }
                    $this->saveNotifications($notificationData);
                }
                // $notificationData = [];
                // $notificationData['i_order_id'] = $order->id;
                // $notificationData['e_msg_sent_to'] = 'Customer';
                // $notificationData['i_user_id'] = $order->i_customer_id;
                // if (count($files_name) > 0) {
                //     $notificationData['v_message'] = 'The ' . SITE_NAME . ' has sent attachment on the order ' . $order->v_order_id;
                // } else {
                //     $notificationData['v_message'] = 'The ' . SITE_NAME . ' has commented on the order ' . $order->v_order_id . ':  "' . $orderComment->v_comments . '"';
                // }
                // $notificationData['e_rel_type'] = ($order->request_type == 'Embroidery') ? 'Embroidery Order' : 'Vector Order';
                // $notificationData['is_chat_notification'] = 1;
                // $this->saveNotifications($notificationData);

                $returnData = [
                    'id' => $orderComment->id,
                    'v_comments' => $orderComment->v_comments,
                    'i_adminuser_id' => $orderComment->i_adminuser_id,
                    'created_at' => date('h:iA', strtotime($orderComment->created_at)) . ', Today',
                    'attachments' => $attachments,
                    'attach_name' => $attachment_name,
                    'attach_html' => $attachmentHtml
                ];

                return $returnData;
            }
        }

        return 'FALSE';
    }

    public function allowWithoutPayment($status, $order_id, Request $request) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $record = Orders::where('id', $order_id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->first();
        if (isset($record->id)) {
            if ($status == 'Approved-Without-Payment') {
                $order_update = OrderUpdates::where('id', 24)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
                $record->e_allow_without_payment = '1';
                if ($record->save()) {

                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Allowed without payment';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $this->saveOrderLog($orderLog);

                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($status == 'Cancel-Without-Payment') {
                $order_update = OrderUpdates::where('id', 25)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
                $record->e_allow_without_payment = '0';
                if ($record->save()) {

                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Canceled allowed without payment';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $this->saveOrderLog($orderLog);

                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        } else {
            return 'FALSE';
        }
    }

    public function approvedDesign($status, $order_id, Request $request) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $record = Orders::where('id', $order_id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->first();
        $designs = [];
        $resize_designs = [];
        $convert_designs = [];
        if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
            $designs = json_decode($record->order_detail->v_design);
            $resize_designs = json_decode($record->order_detail->v_resize_design_file);
            $convert_designs = json_decode($record->order_detail->v_design_converted_file);
            if (json_last_error() !== 0) {
                $designs[] = $record->order_detail->v_design;
                $resize_designs[] = $record->order_detail->v_resize_design_file;
                $convert_designs[] = $record->order_detail->v_design_converted_file;
            }
        }
        if (isset($record->id)) {
            if ($status == 'Approved' || $status == 'Approved-Without-Payment') {
                if ($record->i_order_status_id == 7) {
                    $record->is_paid_order_reopend = 0;
                } else {
                    $record->i_order_status_id = 6;
                }
                if (empty($record->d_reopen_date)) {
                    $order_update = OrderUpdates::where('id', 10)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                    $record->is_updated = '1';
                    $record->is_updated_date = Carbon::now();

                    $notificationsetting = OrderNotificationSettings::where(['customer_id' => $record->i_customer_id])->first();
                    if (isset($notificationsetting) && $notificationsetting->is_email_ready_active == 1) {
                        if ($status == 'Approved-Without-Payment') {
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
                                $recipient_cc = $record->customer->v_cc_email;
                                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                $result = $mgClient->messages()->send($domain, array(
                                    'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                    'to' => $recipient,
                                    'cc' => $recipient_cc,
                                    'subject' => 'Your order #' . $record->v_order_id . ' completed',
                                    'o:testmode' => $mode,
                                    'template' => ORDER_COMPLETED_ALLOW_WITHOUT_PAYMENT,
                                    'v:USERNAME' => $record->customer->v_firstname,
                                    'v:ORDER_ID' => (string) $record->v_order_id,
                                    'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                    'v:IMAGE_LINK' => (string) $generate_url,
                                    'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                    'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                    'v:ORDER_PRICE' => '$' . $record->d_total_price,
                                    'v:DOWNLOAD_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                                ));
                            }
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
                                $recipient_cc = $record->customer->v_cc_email;
                                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                $result = $mgClient->messages()->send($domain, array(
                                    'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                    'to' => $recipient,
                                    'cc' => $recipient_cc,
                                    'subject' => 'You order #' . $record->v_order_id . ' completed',
                                    'o:testmode' => $mode,
                                    'template' => ORDER_COMPLETED,
                                    'v:USERNAME' => $record->customer->v_firstname,
                                    'v:ORDER_ID' => (string) $record->v_order_id,
                                    'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                    'v:IMAGE_LINK' => (string) $generate_url,
                                    'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                    'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                    'v:ORDER_PRICE' => '$' . $record->d_total_price,
                                    'v:PAY_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                                ));
                            }
                        }
                    }
                } else {
                    $order_update = OrderUpdates::where('id', 8)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $record->update_order = $order_update->text;
                    }
                    $record->is_updated = '1';
                    $record->is_updated_date = Carbon::now();
                    if ($record->i_order_status_id == 7) {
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
                            $recipient_cc = $record->customer->v_cc_email;
                            $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                            $result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                'subject' => 'Edit completed for you order #' . $record->v_order_id,
                                'o:testmode' => $mode,
                                'template' => EDIT_COMPLETED_WITH_PAID,
                                'v:USERNAME' => $record->customer->v_firstname,
                                'v:ORDER_ID' => (string) $record->v_order_id,
                                'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                'v:IMAGE_LINK' => (string) $generate_url,
                                'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                'v:TOTAL_PRICE' => '$' . $record->d_total_price,
                                'v:DOWNLOAD_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                            ));
                        }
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
                            $recipient_cc = $record->customer->v_cc_email;
                            $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                            $result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                'subject' => 'Edit completed for you order #' . $record->v_order_id,
                                'o:testmode' => $mode,
                                'template' => EDIT_COMPLETED_NOT_PAID,
                                'v:USERNAME' => $record->customer->v_firstname,
                                'v:ORDER_ID' => (string) $record->v_order_id,
                                'v:ORDER_NAME' => $record->order_detail->v_design_name,
                                'v:IMAGE_LINK' => (string) $generate_url,
                                'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                                'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                                'v:TOTAL_PRICE' => '$' . $record->d_total_price,
                                'v:PAY_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                            ));
                        }
                    }
                }
                // $record->d_reopen_date = null;


                if ($status == 'Approved-Without-Payment') {
                    $record->e_allow_without_payment = '1';
                }

                $orderDesignFiles = OrderDesignFiles::where('i_rel_id', $record->id)->orderBy('created_at', 'desc')->first();

                $orderDesignFiles->e_approved = '1';
                $record->completed_order_date = Carbon::today();
                $orderDesignFiles->save();

                $record->save();
                Session::flash('success-message', 'Order sent.');
                $hashids = new Hashids();
                // $objEmailTemplate = EmailTemplate::find(9)->toArray();
                // $strTemplate = $objEmailTemplate['t_email_content'];
                // $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                // $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                // $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
                // $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
                // $subject = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
                // $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'order/' . $hashids->encode($record->v_order_id), $strTemplate);
                // $sendEmailData['email'] = $record->customer->v_email;
                // $sendEmailData['from'] = CONTACT_EMAIL_ID;
                // $sendEmailData['from_name'] = SITE_NAME;
                // $sendEmailData['strTemplate'] = $strTemplate;
                // $sendEmailData['subject'] = $subject;

                if (empty($record->d_reopen_date)) {
                    $order_notification = OrderNotifications::find(1);
                    if (!empty($order_notification) && $order_notification->is_active == 1) {
                        $notificationData = [];
                        $notificationData['i_order_id'] = $record->id;
                        $notificationData['e_msg_sent_to'] = 'Customer';
                        $notificationData['i_user_id'] = $record->i_customer_id;
                        $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                        $this->saveNotifications($notificationData);
                    }
                } else {
                    $order_notification = OrderNotifications::find(4);
                    if (!empty($order_notification) && $order_notification->is_active == 1) {
                        $notificationData = [];
                        $notificationData['i_order_id'] = $record->id;
                        $notificationData['e_msg_sent_to'] = 'Customer';
                        $notificationData['i_user_id'] = $record->i_customer_id;
                        $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                        $this->saveNotifications($notificationData);
                    }
                }



                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                if ($status == 'Approved-Without-Payment') {
                    $orderLog['v_message'] = 'Order approved without payment';
                } else {
                    $orderLog['v_message'] = 'Order approved';
                }
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                $orderLog['status'] = 'Completed';
                $this->saveOrderLog($orderLog);

                // $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                // dispatch($sendEmail);
            } else if ($status == 'Decline') {
                $data = $request->all();
                if ($data) {
                    $record->decline_remark = $data['decline_design_remark'];
                }
                if ($record->i_order_status_id == 7) {
                    //$record->is_paid_order_reopend = 0;
                    $record->is_paid_order_reopend = 1;
                } else {
                    $record->i_order_status_id = 5;
                }
                $record->save();

                $designFile = new orderDesignFiles;
                $designFile->e_rel_type = $record->request_type;
                $designFile->i_rel_id = $record->id;
                $designFile->created_at = Carbon::now();

                $designFile->save();
                if (isset($record->designer->v_firstname)) {
                    // $objEmailTemplate = EmailTemplate::find(8)->toArray();
                    // $strTemplate = $objEmailTemplate['t_email_content'];
                    // $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                    // $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                    // $strTemplate = str_replace('[USERNAME]', $record->designer->v_firstname, $strTemplate);
                    // $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
                    // $subject = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
                    // $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $hashids->encode($record->id), $strTemplate);
                    // $sendEmailData['email'] = $record->designer->v_email;
                    // $sendEmailData['from'] = CONTACT_EMAIL_ID;
                    // $sendEmailData['from_name'] = SITE_NAME;
                    // $sendEmailData['strTemplate'] = $strTemplate;
                    // $sendEmailData['subject'] = $subject;
                    // $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                    // dispatch($sendEmail);

                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['i_user_id'] = $record->i_designer_id;
                    $notificationData['v_message'] = 'Design file declined';
                    $this->saveNotifications($notificationData);
                }

                if (empty($record->d_reopen_date)) {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    //$orderLog['v_message'] = 'Order declined';
                    $orderLog['v_message'] = $data['decline_design_remark'];
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    // $orderLog['status'] = 'In-process';
                    $orderLog['show_user_type'] = ['Admin' => 'Desingn decline', 'Designer' => 'Design changes', 'Customer' => 'In-process'];
                    $this->saveOrderLog($orderLog);
                } else {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    //$orderLog['v_message'] = 'Order declined';
                    $orderLog['v_message'] = $data['decline_design_remark'];
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    // $orderLog['status'] = 'Edit requested';
                    $orderLog['show_user_type'] = ['Admin' => 'Desingn decline', 'Designer' => 'Design changes', 'Customer' => 'In-process'];
                    $this->saveOrderLog($orderLog);
                }
                return "TRUE";
            }

            return redirect(ADMIN_URL . 'order/detail/' . $hashids->encode($record->id));
        }
    }

    public function anyEdit($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $record = Orders::where('id', $id)->first();
            if (auth()->guard('admin')->user()->e_user_type == 'Admin' && !in_array($record->i_order_status_id, [6, 7])) {
                if ($record) {
                    if ($record['request_type'] == 'Embroidery') {
                        $order_option = $this->getOrderOption();
                        $Data = $this->getEnableApplicationId('Embroidery');
                        $order_view = 'admin.orders.edit';
                    } else if ($record['request_type'] == 'Vectors') {
                        $order_option = $this->getVectorOrderOption();
                        $Data = $this->getEnableApplicationId('Vectors');
                        $order_view = 'admin.vector_orders.edit';
                    }
                    $enableApplicationId = $Data['enableApplicationId'];
                    $priceSettings = $Data['priceSettings'];
                    if ($request->isMethod('post')) {
                        $data = $request->all();
                        if ($record['request_type'] == 'Embroidery') {
                            $validation_array = [
                                "v_design_name" => 'required',
                                // "d_dimensions_width" => 'required_without:d_dimensions_height',
                                // "d_dimensions_height" => 'required_without:d_dimensions_width',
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
                                // "d_dimensions_width" => 'required_without:d_dimensions_height',
                                // "d_dimensions_height" => 'required_without:d_dimensions_width',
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

                            $order_update = OrderUpdates::where('id', 13)->first();
                            if (isset($order_update) && $order_update->is_active == 1) {
                                $record->update_order = $order_update->text;
                            }
                            $record->is_updated = '1';
                            $record->is_updated_date = Carbon::now();
                            if (isset($data['order_by'])) {
                                $record->order_by = $data['order_by'];
                            }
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
                                    $recipient_cc = $record->customer->v_cc_email;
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

                                $files_name = [];
                                $files_coverted_name = [];
                                $files_resized_name = [];
                                $convert = [];
                                $edit_count = 0;
                                $files_name = $data['v_design_added'];
                                $files_coverted_name = $data['v_design_convert_added'];
                                $files_resized_name = $data['v_design_resize_added'];
                                $edit_count = count($files_name);
                                if (isset($data['v_design'])) {
                                    $v_design = [];
                                    $v_design_new_edit = [];
                                    $v_design_new_edit_name = [];
                                    $allFiles = explode(",", $data['file_input_uploaded_files']);
                                    $removedFiles = explode(",", $data['file_input_removed_files']);
                                    $allFiles = array_unique($allFiles);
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
                                        $uplaodFile = $file;
                                        $mimeType = $file->getMimeType();
                                        $cnt = ($index >= 1) ? $index : '';
                                        $edit_count++;
                                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                                        $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                        //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                                        $files_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                        //$files_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
                                        $file_ext = $file->getClientOriginalExtension();
                                        $v_design_new_edit[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                        $v_design_new_edit_name[] = $record->v_order_id . '-' . str_replace(' ', '', $order_detail->v_design_name) . $edit_count . '.' . $file_ext;
                                        $request_status = $s3->putObject([
                                            'Bucket' => $bucket,
                                            'Key' => $filePath . "/" . $fileName,
                                            'SourceFile' => $file,
                                            'ContentType' => $file->getMimeType(),
                                            'ACL' => ACL_VISIBILITY,
                                            'CacheControl' => CACHE_CONTROL,
                                        ]);

                                        /* $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                                          $files_coverted_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName; */
                                        if (strtolower($file_ext) == 'pdf' || strtolower($file_ext) == 'eps' || strtolower($file_ext) == 'gif' || strtolower($file_ext) == 'pcd' || strtolower($file_ext) == 'pes' || strtolower($file_ext) == 'svg' || strtolower($file_ext) == 'ai' || strtolower($file_ext) == 'art') {

                                            $fileNamePDf = Storage::disk('local')->putFile('pdf_to_image_files', $file); //save in local
                                            $filepath = storage_path() . '/app/' . $fileNamePDf; // get static path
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
                                            $filename = $uplaodFile->getClientOriginalName();
                                            $picture = $resizer->store($uplaodFile);
                                            $pic_url = $picture->url('medium');
                                            $resize_url = str_replace(SITE_URL, public_path() . '/', $pic_url);

                                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uplaodFile->getClientOriginalExtension();
                                            $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                            $files_resized_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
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
                                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uplaodFile->getClientOriginalExtension();
                                            $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                            $files_resized_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                        }
                                    }
                                }
                                $order_detail->v_design = (isset($files_name) && !empty($files_name)) ? '["' . implode('","', $files_name) . '"]' : null;
                                $order_detail->v_design_converted_file = (isset($files_coverted_name) && !empty($files_coverted_name)) ? '["' . implode('","', $files_coverted_name) . '"]' : null;
                                $order_detail->v_resize_design_file = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;
                                if ($order_detail->save()) {
                                    $orderLog = [];
                                    $orderLog['i_order_id'] = $record->id;
                                    if ($record->e_request_type == 'Get A Quote') {
                                        $orderLog['v_message'] = 'Quote details updated';
                                    } else {
                                        $orderLog['v_message'] = 'Order details updated';
                                    }
                                    $orderLog['e_user_type'] = 'Admin';
                                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                                    //$orderLog['status'] = $record->order_status->v_status;
                                    if ($record->e_request_type == 'Get A Quote') {
                                        $orderLog['show_user_type'] = ['Admin' => 'Quote details updated', 'Customer' => 'Quote details updated'];
                                    } else {
                                        $orderLog['show_user_type'] = ['Admin' => 'Order details updated', 'Customer' => 'Order details updated'];
                                    }
                                    $orderLog['v_file'] = (isset($v_design_new_edit) && !empty($v_design_new_edit)) ? json_encode($v_design_new_edit) : null;
                                    $orderLog['v_file_name'] = (isset($v_design_new_edit_name) && !empty($v_design_new_edit_name)) ? json_encode($v_design_new_edit_name) : null;
                                    $this->saveOrderLog($orderLog);
                                    Session::flash('success-message', 'Order details updated.');
                                    return redirect(ADMIN_PATH . 'order/detail/' . $hashids->encode($id));
                                } else {
                                    
                                }
                            }
                        }
                    } else {
                        return view($order_view, ['title' => 'Edit Order - ' . $record->v_order_id, 'order_option' => $order_option, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'record' => $record, 'id' => $hashids->encode($record->id)]);
                    }
                }
            }
        }
        Session::flash('error-message', 'You are not authorized to access this page.');
        return redirect(ADMIN_PATH . 'orders/new');
    }

    public function quoteGenerateAsOrder(Request $request, $order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $data = $request->all();
        if (isset($data['order_id']) && isset($data['estimate_price'])) {
            $hashids = new Hashids();
            $data['order_id'] = $hashids->decode($data['order_id'])[0];
            $record = Orders::where('id', $data['order_id'])->first();
            if ($record) {
                $record->d_total_price = $data['estimate_price'];
                if (isset($data['estimate_description'])) {
                    $record->v_total_price_comment = $data['estimate_description'];
                }
                $order_update = OrderUpdates::where('id', 1)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
                if ($record->save()) {
                    $order_notification = OrderNotifications::find(3);
                    if (!empty($order_notification) && $order_notification->is_active == 1) {
                        $notificationData = [];
                        $notificationData['i_order_id'] = $record->id;
                        $notificationData['e_msg_sent_to'] = 'Customer';
                        $notificationData['i_user_id'] = $record->i_customer_id;
                        $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                        $notificationData['v_message'] = str_replace('[FINAL_PRICE]', '$' . $data['estimate_price'], $notificationData['v_message']);
                        $this->saveNotifications($notificationData);
                    }
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Price updated : $' . $data['estimate_price'];
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                    //$orderLog['status'] = $record->order_status->v_status;
                    $this->saveOrderLog($orderLog);

                    /* $data['estimate_price'] = number_format($data['estimate_price'], 2);
                      $data['msg'] = 'TRUE';
                      return $data; */
                }
            }
            //return 'FALSE';
        }
        $record = Orders::where('e_request_type', 'Get A Quote')->with(['order_status', 'order_detail'])->where('id', $order_id)->first();

        if (isset($record->id)) {
            $record->v_order_id = str_replace('GC', 'OD', $record->v_order_id);
            $record->e_request_type = 'Place Order';
            $record->i_designer_id = null;
            $record->v_additional_cost_comments = null;
            $record->i_order_status_id = 1;

            $order_update = OrderUpdates::where('id', 20)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $record->update_order = $order_update->text;
            }
            $record->is_updated = '1';
            $record->is_updated_date = Carbon::now();

            if ($record->save()) {
                OrderComments::where('i_order_id', $record->id)->where('e_page', 'Quote')->update(['e_page' => 'Order']);

                $order_notification = OrderNotifications::find(10);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $record->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                    $this->saveNotifications($notificationData);

                    $this->saveOrderNotifications($notificationData);
                }
                $orderLog['i_order_id'] = $record->id;
                $orderLog['v_message'] = 'Quote converted to order';
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                // $orderLog['status'] = 'New order';
                $orderLog['show_user_type'] = ['Admin' => 'New order', 'Customer' => 'New order'];
                $this->saveOrderLog($orderLog);
                $designs = [];
                $resize_designs = [];
                $convert_designs = [];
                if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                    $designs = json_decode($record->order_detail->v_design);
                    $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                    $convert_designs = json_decode($record->order_detail->v_design_converted_file);
                    if (json_last_error() !== 0) {
                        $designs[] = $record->order_detail->v_design;
                        $resize_designs[] = $record->order_detail->v_resize_design_file;
                        $convert_designs[] = $record->order_detail->v_design_converted_file;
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
                    $recipient = $record->customer->v_email;
                    $recipient_cc = $record->customer->v_cc_email;
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Order confirmation',
                        'o:testmode' => $mode,
                        'template' => ORDER_CONFIRMATION,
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

                Session::flash('success-message', 'Order generated.');
                return redirect(ADMIN_PATH . 'order/detail/' . $hashids->encode($record->id));
            }
        }

        Session::flash('order_general_error', 'Please try again later.');

        return redirect(ADMIN_PATH . 'quotations');
    }

    public function reopenOrder(Request $request) {
        $data = $request->all();
        if (isset($data['order_id'])) {
            $hashids = new Hashids();
            $data['order_id'] = $hashids->decode($data['order_id'])[0];
            $record = Orders::where('id', $data['order_id'])->where(function ($q) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    })->whereIn('i_order_status_id', [6, 7])->first();
        }
        if (isset($record->id)) {
            $order_id = $record->v_order_id;
            if ((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support' ) && ($record->i_order_status_id == '6' || $record->i_order_status_id == '7')) {
                if ($record->i_order_status_id == '7') {
                    $record->is_paid_order_reopend = 1;
                } else {
                    $record->i_order_status_id = 5;
                }
                $record->i_designer_id = null;
                $record->completed_order_date = null;
                $record->is_admin_cancelled_reopen = 0;
                if ($data['reopen_remark'] != '') {
                    $record->reopen_remark = ($data['reopen_remark'] != '') ? $data['reopen_remark'] : null;
                }

                $record->d_reopen_date = Carbon::now();
                $order_update = OrderUpdates::where('id', 7)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
                $record->is_updated = '1';
                $record->is_updated_date = Carbon::now();
                $files_name = [];
                $files_coverted_name = [];
                $order_logs_file_name = [];
                $files_resized_name = [];
                if (isset($data['v_design'])) {
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $publics3 = $this->getPublicS3Client();
                    $publicbucket = $this->getPublicS3Bucket();
                    $v_design = [];
                    $allFiles = explode(",", $data['file_input_uploaded_files']);
                    $removedFiles = explode(",", $data['file_input_removed_files']);
                    $allFiles = array_unique($allFiles);
                    foreach ($allFiles as $key => $value) {
                        if (!in_array($value, $removedFiles)) {
                            $v_design[] = $data['v_design'][$key];
                        }
                    }
                    $data['v_design'] = $v_design;
                    $designs = $data['v_design'];
                    $mimeType = '';
                    foreach ($designs as $index => $file) {
                        $uploadFile = $file;
                        $mimeType = $file->getMimeType();
                        $cnt = ($index >= 1) ? $index : '';
                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                        $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                        //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                        //$files_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
                        $files_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                        $file_ext = $file->getClientOriginalExtension();
                        $order_logs_file_name[] = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                        $request_status = $s3->putObject([
                            'Bucket' => $bucket,
                            'Key' => $filePath . "/" . $fileName,
                            'SourceFile' => $file,
                            'ContentType' => $file->getMimeType(),
                            'ACL' => ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);

                        /* $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                          $files_coverted_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName; */

                        if (strtolower($file_ext) == 'pdf' || strtolower($file_ext) == 'eps' || strtolower($file_ext) == 'gif' || strtolower($file_ext) == 'pcd' || strtolower($file_ext) == 'pes' || strtolower($file_ext) == 'svg' || strtolower($file_ext) == 'ai' || strtolower($file_ext) == 'art') {

                            $fileNamePDf = Storage::disk('local')->putFile('pdf_to_image_files', $file); //save in local
                            $filepath = storage_path() . '/app/' . $fileNamePDf; // get static path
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
                            $filename = $uploadFile->getClientOriginalName();
                            $picture = $resizer->store($uploadFile);
                            $pic_url = $picture->url('medium');
                            $resize_url = str_replace(SITE_URL, public_path() . '/', $pic_url);

                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uploadFile->getClientOriginalExtension();
                            $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                            $files_resized_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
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
                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uploadFile->getClientOriginalExtension();
                            $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                            $files_resized_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                        }
                    }
                }
//                        $record->reopen_v_design = (isset($files_name) && !empty($files_name)) ? '["' . implode('","', $files_name) . '"]' : null;
//                        $record->reopen_converted_design = (isset($files_coverted_name) && !empty($files_coverted_name)) ? '["' . implode('","', $files_coverted_name) . '"]' : null;
//                        $record->reopen_resize_design = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;
//                        $record->save();

                $reopen_v_design = (isset($files_name) && !empty($files_name)) ? '["' . implode('","', $files_name) . '"]' : null;
                $reopen_converted_design = (isset($files_coverted_name) && !empty($files_coverted_name)) ? '["' . implode('","', $files_coverted_name) . '"]' : null;
                $reopen_resize_design = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;

                $record->reopen_v_design = $reopen_v_design;
                $record->reopen_converted_design = $reopen_converted_design;
                $record->reopen_resize_design = $reopen_resize_design;
                $record->save();

                // Save All Reopen Files in Logs
                $order_reopen_log = new OrderReopenLog;
                $order_reopen_log->order_id = $record->id;
                $order_reopen_log->reopen_remark = ($data['reopen_remark'] != '') ? $data['reopen_remark'] : null;
                $order_reopen_log->reopen_date = Carbon::now();
                $order_reopen_log->reopen_v_design = $reopen_v_design;
                $order_reopen_log->reopen_converted_design = $reopen_converted_design;
                $order_reopen_log->reopen_resize_design = $reopen_resize_design;
                $order_reopen_log->save();

                $designFile = new orderDesignFiles;
                $designFile->e_rel_type = ($record->request_type == "Vectors") ? 'Vector' : 'Embroidery';
                $designFile->i_rel_id = $record->id;
                $designFile->created_at = Carbon::now();

                $designFile->save();

                $order_notification = OrderNotifications::find(13);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $record->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $record->v_order_id, $order_notification->text);
                    $this->saveNotifications($notificationData);
                }

                $admin_user_time_tracking_ids = AdminUserTimeTracking::where(['order_id' => $data['order_id'], 'request_type' => 'Place Order'])->pluck('id');
                if (isset($admin_user_time_tracking_ids) && !empty($admin_user_time_tracking_ids))
                    AdminUserTimeTracking::whereIn('id', $admin_user_time_tracking_ids)->update(['is_reopen' => 1]);
//                Session::flash('success-message', 'Order successfully reopened.');
                $remark_text = '';
                if ($data['reopen_remark'] != '') {
                    $remark_text = ', with Remark "<b>' . $data['reopen_remark'] . '</b>"';
                }
                if (isset($record->designer->v_firstname)) {
                    $objEmailTemplate = EmailTemplate::find(15)->toArray();
                    $strTemplate = $objEmailTemplate['t_email_content'];
                    $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                    $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                    $strTemplate = str_replace('[USERNAME]', $record->designer->v_firstname, $strTemplate);
                    $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
                    $strTemplate = str_replace('[USER_TYPE]', 'admin', $strTemplate);
                    $strTemplate = str_replace('[REMARK]', ($record->reopen_remark == '') ? 'No Remark' : $record->reopen_remark, $strTemplate);
                    $subject = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
                    $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $hashids->encode($record->id), $strTemplate);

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
                    $notificationData['i_user_id'] = $record->i_designer_id;
                    if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                        $type = 'admin';
                    } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
                        $type = 'Support (' . auth()->guard('admin')->user()->v_firstname . ' ' . auth()->guard('admin')->user()->v_lastname . ')';
                    }

                    $notificationData['v_message'] = 'Edit requested';
                    $this->saveNotifications($notificationData);
                }
                $orderReopenLog = OrderReopenLog::where('order_id', $record->id)->count();
                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                    $type = 'admin';
                } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
                    $type = 'Support (' . auth()->guard('admin')->user()->v_firstname . ' ' . auth()->guard('admin')->user()->v_lastname . ')';
                }
                //$orderLog['v_message'] = 'Edit request' . $remark_text;
                $orderLog['v_message'] = $data['reopen_remark'];
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                // $orderLog['status'] = 'Edit requested';
                $orderLog['show_user_type'] = ['Admin' => 'Edit ' . $orderReopenLog, 'Customer' => 'Edit ' . $orderReopenLog . ' requested'];
                $orderLog['v_file'] = $record->reopen_v_design;
                $orderLog['v_file_name'] = (isset($order_logs_file_name) ? json_encode($order_logs_file_name) : null);
                $this->saveOrderLog($orderLog);
                return 'TRUE';
//                return redirect(ADMIN_URL . 'order/detail/' . $record->id);
            } else {
                return 'UNATHORIZED';
//                Session::flash('error-message', 'You are not authorized to access this page.');
//                return redirect(ADMIN_PATH . 'orders');
            }
        }
        return 'FALSE';
//        Session::flash('order_general_error', 'Your request cannot be processed at this time. Please try again later.');
    }

    public function removePromocodes(Request $request, $order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $order = Orders::where('id', $order_id)->first();
        if ($order) {
            $order->d_discount_amount = null;
            $order->i_promocode_id = null;
            $order->v_promocode_name = null;
            if ($order->save()) {
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function addPromocodes(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $order_id = $hashids->decode($data['order_id'])[0];
        $promocode_id = $hashids->decode($data['promocode_id'])[0];
        $order = Orders::where('id', $order_id)->first();
        $promocode = Promocodes::where('id', $promocode_id)->first();
        if ($order && $promocode) {
            $order->i_promocode_id = $promocode->id;
            $order->v_promocode_name = $promocode->v_code;
            $orderAmount = $order->d_total_price;
            if ($promocode->e_is_fixed == '1') {
                $discount = $promocode->i_discount;
                if (($orderAmount - $promocode->i_discount) < 0) {
                    $discountedAmount = 0;
                    $discount = $orderAmount;
                }
            } else {
                $discount = round(($orderAmount * $promocode->i_discount) / 100, 2);
                if ($promocode->max_discount_amount > 0 && $promocode->max_discount_amount < $discount) {

                    $discount = round($promocode->max_discount_amount, 2);
                    $exceedmessage = ' (Max discount $' . $discount . ')';
                }
                $discountedAmount = $orderAmount - $discount;
            }
            $order->d_discount_amount = $discount;
            if ($order->save()) {
                $order_update = OrderUpdates::where('id', 33)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $order->update_order = $order_update->text;
                }
                $order->is_updated = '1';
                $order->is_updated_date = Carbon::now();
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function cancelreopenOrder($order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $order = Orders::where('id', $order_id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->whereNotNull('d_reopen_date')->first();
        if ($order) {
            $needToPay = $order->d_total_price - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
            $paidAmount = $order->getPaidAmount();
            $orderTotal = ($needToPay - $paidAmount);
            if ($order->i_order_status_id != 7) {
                if ($orderTotal <= 0) {
                    $order->i_order_status_id = 7;
                } else {
                    $order->i_order_status_id = 6;
                }
            }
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
            if (empty($order->d_reopen_date)) {
                $notificationsetting = OrderNotificationSettings::where(['customer_id' => $order->i_customer_id])->first();
                if (isset($notificationsetting) && $notificationsetting->is_email_cancelled_active == 1) {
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
                        $recipient = $order->customer->v_email;
                        $recipient_cc = $order->customer->v_cc_email;
                        $total_price = (($order->d_total_price + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'Your order #' . $record->v_order_id . ' is cancelled',
                            'o:testmode' => $mode,
                            'template' => ORDER_CANCELLED,
                            'v:USERNAME' => $order->customer->v_firstname,
                            'v:ORDER_ID' => (string) $order->v_order_id,
                            'v:ORDER_NAME' => $order->order_detail->v_design_name,
                            'v:IMAGE_LINK' => (string) $generate_url,
                            'v:TURNAROUND' => (string) $order->order_detail->order_turnaround->text,
                            'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                            'v:TOTAL_PRICE' => '$' . $total_price,
                            'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                        ));
                    }
                }
            } else {
                $notificationsetting = OrderNotificationSettings::where(['customer_id' => $order->i_customer_id])->first();
                if (isset($notificationsetting) && $notificationsetting->is_email_edit_request_cancelled_active == 1) {
                    if (isset($order->reopen_v_design) && $order->reopen_v_design != null && $order->reopen_v_design != '') {
                        $designfile_email = json_decode($order->reopen_v_design);
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designfile_email['0']);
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
                    $siteSettings = \App\Models\SiteSettings::first();
                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                        $mgClient = $this->getMailgunClient();
                        $domain = $this->getMailgunDomain();
                        $recipient = $order->customer->v_email;
                        $recipient_cc = $order->customer->v_cc_email;
                        $total_price = (($order->d_total_price + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'Edit request cancelled for your order #' . $order->v_order_id,
                            'o:testmode' => $mode,
                            'template' => EDIT_REQUEST_CANCELLED,
                            'v:USERNAME' => $order->customer->v_firstname,
                            'v:ORDER_ID' => (string) $order->v_order_id,
                            'v:ORDER_NAME' => $order->order_detail->v_design_name,
                            'v:IMAGE_LINK' => (string) $generate_url,
                            'v:TURNAROUND' => (string) $order->order_detail->order_turnaround->text,
                            'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                            'v:TOTAL_PRICE' => '$' . $total_price,
                            'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                        ));
                    }
                }
            }

            $order->is_paid_order_reopend = 0;
            $order->d_reopen_date = null;
            $order->reopen_remark = null;
            $order->reopen_v_design = null;
            $order->reopen_converted_design = null;
            $order->reopen_resize_design = null;
            $order->is_admin_cancelled_reopen = 1;
            $order_update = OrderUpdates::where('id', 30)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $order->update_order = $order_update->text;
            }
            $order->is_updated = '1';
            $order->is_updated_date = Carbon::now();
            $order->save();

            $orderDetail = orderDesignFiles::where('i_rel_id', $order->id)->orderBy('created_at', 'desc')->first();
            $orderDetail->delete();
            $order_notification = OrderNotifications::find(5);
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
            if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                $type = 'admin';
            } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
                $type = 'Support (' . auth()->guard('admin')->user()->v_firstname . ' ' . auth()->guard('admin')->user()->v_lastname . ')';
            }
            $orderLog['v_message'] = 'Edit request canceled';
            $orderLog['e_user_type'] = 'Admin';
            $orderLog['user_id'] = auth()->guard('admin')->user()->id;
            // $orderLog['status'] = 'Order canceled';
            $orderLog['show_user_type'] = ['Admin' => 'Edit canceled', 'Customer' => 'Edit canceled'];

            $this->saveOrderLog($orderLog);

            Session::flash('success-message', 'Edit request canceled.');
            return 'TRUE';
            //return redirect(ADMIN_URL . 'order/detail/' . $hashids->encode($order->id));
        }

        Session::flash('error-message', 'You are not authorized to access this page.');
        return 'FALSE';
        //return redirect(ADMIN_PATH . 'orders');
    }

    public function additionalCostApproved($order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $order = Orders::where('e_request_type', 'Place Order')->where('v_order_id', $order_id)->first();

        if (isset($order->i_order_status_id)) {
            $order->i_order_status_id = 3;
            $order->v_additional_cost_approved_by = 'Admin';
            $order->i_additional_cost_approved_by = auth()->guard('admin')->user()->id;
            if ($order->save()) {
                $hashids = new Hashids();
// Send to Customer
                $objEmailTemplate = EmailTemplate::find(16)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'order/' . $hashids->encode($order->v_order_id), $strTemplate);
                $strTemplate = str_replace('[ORDER_ID]', $order->v_order_id, $strTemplate);

                $sendEmailData['email'] = $order->customer->v_email;
                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;
                $sendEmailData['strTemplate'] = $strTemplate;
                $sendEmailData['subject'] = str_replace(['[ORDER_ID]', '[SITE_NAME]'], [$order->v_order_id, SITE_NAME], $objEmailTemplate['v_template_subject']);

                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);

                // $notificationData = [];
                // $notificationData['i_order_id'] = $order->id;
                // $notificationData['e_msg_sent_to'] = 'Customer';
                // $notificationData['i_user_id'] = $order->i_customer_id;
                // $notificationData['v_message'] = 'The' . SITE_NAME . ' has approved additional cost for order - ' . $order->v_order_id;
                // $this->saveNotifications($notificationData);

                $orderLog = [];
                $orderLog['i_order_id'] = $order->id;
                $orderLog['v_message'] = 'Additional cost approved';
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                //$orderLog['status'] = $order->order_status->v_status;
                $this->saveOrderLog($orderLog);

                Session::flash('success-message', 'Additional cost successfully approved.');
                return redirect(ADMIN_PATH . 'order/detail/' . $hashids->encode($order->id));
            }
        }

        Session::flash('order_general_error', 'Please try again later.');
    }

    public function changeStatusInProcess($order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $order = Orders::where('e_request_type', 'Place Order')->where('v_order_id', $order_id)->first();
        if (isset($order->i_order_status_id)) {
            $order->i_order_status_id = 5;
            if ($order->save()) {
                $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                foreach ($admins as $key => $value) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['i_user_id'] = $value;
                    $notificationData['v_message'] = 'Changed order status to In-Process.';
                    $this->saveNotifications($notificationData);
                }

                // $notificationData = [];
                // $notificationData['i_order_id'] = $order->id;
                // $notificationData['e_msg_sent_to'] = 'Customer';
                // $notificationData['i_user_id'] = $order->i_customer_id;
                // $notificationData['v_message'] = 'The order ' . $order->v_order_id . '  is in Process.';
                // $this->saveNotifications($notificationData);

                $orderLog = [];
                $orderLog['i_order_id'] = $order->id;
                $orderLog['v_message'] = 'The order status changed to In-Process';
                $orderLog['e_user_type'] = 'Admin';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                $orderLog['show_user_type'] = ['Admin' => 'In-process', 'Designer' => 'New order', 'Customer' => 'In-process'];
                // $orderLog['status'] = 'In-process';
                $this->saveOrderLog($orderLog);

                Session::flash('success-message', 'Order status changed to In-Process.');
                return redirect(ADMIN_PATH . 'order/detail/' . $hashids->encode($order->id));
            }
        }

        Session::flash('order_general_error', 'Please try again later.');
    }

    function getOrderLogMessage(Request $req) {
        //$hashids = new Hashids();
        //$id = $hashids->decode($req->id)[0];
        $orderlog_message = OrderLogs::where('id', $req->id)->select('v_message')->first();
        if ($orderlog_message) {
            return $orderlog_message;
        }
        return 'FALSE';
    }

    public function requiredUpfrontPayment($type, $order_id) {
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $hashids = new Hashids();
            $order_id = $hashids->decode($order_id)[0];
            $order = Orders::with(['order_detail', 'customer'])->where(function ($q) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    })->where('id', $order_id)->first();
            $turnaround = OrderTurnaround::where('id', $order->order_detail->v_turnaround)->first();
            $customer = Customers::where('id', $order->i_customer_id)->first();
            if (isset($order->i_order_status_id) && in_array($order->i_order_status_id, [1, 2, 3, 4, 5, 6])) {
                if ($type == 'Add') {
                    $order->e_upfront_payment = '1';
                    $order_update = OrderUpdates::where('id', 27)->first();
                    if (isset($order_update) && $order_update->is_active == 1) {
                        $order->update_order = $order_update->text;
                    }
                    $order->is_updated = '1';
                    $order->is_updated_date = Carbon::now();
                } else {
                    $order->e_upfront_payment = '0';
                    $order_update = OrderUpdates::where('id', 27)->first();
                    if ($order->update_order == $order_update->text) {
                        $orderlog = OrderLogs::where('i_order_id', $order_id)->where('show_user_type', 'Customer')->whereNotNull('status')->where('status', '!=', '')->orderBy('created_at', 'desc')->first();
                        if (isset($orderlog) && !empty($orderlog)) {
                            $order->update_order = $orderlog->status;
                        } else {
                            $order->update_order = null;
                        }
                    }

                    $order->is_updated = '1';
                    $order->is_updated_date = Carbon::now();
                }
                $order->is_on_hold = '1';
                $order->hold_details = 'Upfront payment required';
                if ($order->save()) {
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
                    if ($type == 'Add') {
                        $order_notification = OrderNotifications::find(15);
                        if (!empty($order_notification) && $order_notification->is_active == 1) {
                            $notificationData = [];
                            $notificationData['i_order_id'] = $order->id;
                            $notificationData['e_msg_sent_to'] = 'Customer';
                            $notificationData['i_user_id'] = $order->i_customer_id;
                            $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                            $this->saveNotifications($notificationData);
                        }

                        $siteSettings = \App\Models\SiteSettings::first();
                        if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                            $mgClient = $this->getMailgunClient();
                            $domain = $this->getMailgunDomain();
                            $recipient = $order->customer->v_email;
                            $recipient_cc = $order->customer->v_cc_email;
                            $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                            $result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                'subject' => 'Upfront payment required #' . $order->v_order_id,
                                'o:testmode' => $mode,
                                'template' => REQUIRED_UPFRONT_PAYMENT,
                                'v:USERNAME' => $order->customer->v_firstname,
                                'v:ORDER_ID' => (string) $order->v_order_id,
                                'v:ORDER_NAME' => $order->order_detail->v_design_name,
                                'v:IMAGE_LINK' => (string) $generate_url,
                                'v:TURNAROUND' => (string) $turnaround->text,
                                'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                                'v:TOTAL_PRICE' => '$' . $order->d_total_price,
                                'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                            ));
                        }

                        Session::flash('success-message', 'The upfront payment set.');
                        $orderLog = [];
                        $orderLog['i_order_id'] = $order->id;
                        $orderLog['show_user_message'] = ['Admin' => 'Upfront payment required', 'Customer' => 'Payment terms changed'];
                        $orderLog['e_user_type'] = 'Admin';
                        $orderLog['show_user_type'] = ['Admin' => 'Upfront payment required', 'Customer' => ''];
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        //$orderLog['status'] = $order->order_status->v_status;
                        $this->saveOrderLog($orderLog);

                        $data['status'] = 'TRUE';
                        $data['message'] = "Upfront payment required for order #" . $order->v_order_id;
                        return $data;
                    } else {

                        /* $mgClient = $this->getMailgunClient();
                          $domain = $this->getMailgunDomain();
                          $recipient = $order->customer->v_email;
                          $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                          $result = $mgClient->messages()->send($domain, array(
                          'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                          'to' => $recipient,
                          'subject' => 'Upfront payment removed #' . $order->v_order_id,
                          'o:testmode' => $mode,
                          'template' => REMOVED_UPFRONT_PAYMENT,
                          'v:USERNAME' => $order->customer->v_firstname,
                          'v:ORDER_ID' => (string) $order->v_order_id,
                          'v:ORDER_NAME' => $order->order_detail->v_design_name,
                          'v:IMAGE_LINK' => (string) $generate_url,
                          'v:TURNAROUND' => (string) $turnaround->text,
                          'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                          'v:TOTAL_PRICE' => '$' . $order->d_total_price,
                          'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                          )); */

                        $orderLog = [];
                        $orderLog['i_order_id'] = $order->id;
                        $orderLog['show_user_message'] = ['Admin' => 'Upfront payment canceled', 'Customer' => 'Payment terms changed'];
                        $orderLog['e_user_type'] = 'Admin';
                        $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        //$orderLog['status'] = $order->order_status->v_status;
                        $this->saveOrderLog($orderLog);

                        Session::flash('success-message', 'The upfront payment removed.');
                        $data['status'] = 'TRUE';
                        $data['message'] = "Upfront payment canceled for order #" . $order->v_order_id;
                        return $data;
                    }
                    //return redirect(ADMIN_PATH . 'order/detail/' . $hashids->encode($order->id));
                }
            }
        }
        //return redirect(ADMIN_PATH . 'order/detail/' . $hashids->encode($order_id));
        Session::flash('order_general_error', 'Please try again later.');
        return 'FALSE';
    }

    public function emailSendToCustomer(Request $request) {
        $data = $request->all();

        if (isset($data['t_email_content']) && isset($data['v_email']) && isset($data['v_subject']) && $data['t_email_content'] != '' && $data['v_email'] != '' && $data['v_subject'] != '') {
            $objEmailTemplate = EmailTemplate::find(22)->toArray();
            $strTemplate = $objEmailTemplate['t_email_content'];
            $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
            $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
            $strTemplate = str_replace('[EMAIL_CONTENT]', $data['t_email_content'], $strTemplate);

            $sendEmailData['email'] = $data['v_email'];
            $sendEmailData['from'] = CONTACT_EMAIL_ID;
            $sendEmailData['from_name'] = SITE_NAME;
            $sendEmailData['strTemplate'] = $strTemplate;
            $sendEmailData['subject'] = $data['v_subject'];

            $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
            dispatch($sendEmail);

            return 'TRUE';
        }

        return 'FALSE';
    }

    public function removeUploadImage(Request $request) {
        $data = $request->all();
        if (isset($data['order_id']) && isset($data['image_type']) && isset($data['image_no']) && $data['order_id'] != '' && $data['image_type'] != '' && $data['image_no'] != '') {
            $hashids = new Hashids();
            $data['order_id'] = $hashids->decode($data['order_id'])[0];
            $record = Orders::where('id', $data['order_id'])->first();
            $designFile = OrderDesignFiles::where('i_rel_id', $data['order_id'])->orderBy('id', 'desc')->first();
            $Files = [];
            $FileNames = [];
            $FileStatus = [];
            if ($data['image_type'] == 'sample') {
                $Files = json_decode($designFile->v_designer_sample_file);
                $FileNames = json_decode($designFile->v_designer_sample_file_name);
                $FileStatus = json_decode($designFile->v_designer_sample_file_status);
                if (json_last_error() !== 0) {
                    $FileNames[] = $designFile->v_designer_sample_file_name;
                    $Files[] = $designFile->v_designer_sample_file;
                    $FileStatus[] = $designFile->v_designer_sample_file_status;
                }
                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                $orderLog['v_message'] = 'Sample file removed';
                $orderLog['e_user_type'] = auth()->guard('admin')->user()->e_user_type == 'Admin' ? 'Admin' : 'Quality Control';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
                    $orderLog['show_user_type'] = ['Admin' => '', 'Quality Control' => ''];
                } else {
                    $orderLog['show_user_type'] = ['Admin' => ''];
                }
                // $orderLog['status'] = 'New Order';
                $orderLog['v_file'] = $Files[$data['image_no']];
                $orderLog['v_file_name'] = $FileNames[$data['image_no']];
                $this->saveOrderLog($orderLog);
                unset($Files[$data['image_no']]);
                unset($FileNames[$data['image_no']]);
                unset($FileStatus[$data['image_no']]);
                $designFile->v_designer_sample_file_name = json_encode(array_values($FileNames));
                $designFile->v_designer_sample_file = json_encode(array_values($Files));
                $designFile->v_designer_sample_file_status = json_encode(array_values($FileStatus));
            } else if ($data['image_type'] == 'digitized') {
                $Files = json_decode($designFile->v_designer_file);
                $FileNames = json_decode($designFile->v_designer_file_name);
                $FileStatus = json_decode($designFile->v_designer_file_status);
                if (json_last_error() !== 0) {
                    $Files[] = $designFile->v_designer_file;
                    $FileNames[] = $designFile->v_designer_file_name;
                    $FileStatus[] = $designFile->v_designer_file_status;
                }
                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                $orderLog['v_message'] = 'Digitized file removed';
                $orderLog['e_user_type'] = auth()->guard('admin')->user()->e_user_type == 'Admin' ? 'Admin' : 'Quality Control';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
                    $orderLog['show_user_type'] = ['Admin' => '', 'Quality Control' => ''];
                } else {
                    $orderLog['show_user_type'] = ['Admin' => ''];
                }
                // $orderLog['status'] = 'New Order';
                $orderLog['v_file'] = $Files[$data['image_no']];
                $orderLog['v_file_name'] = $FileNames[$data['image_no']];
                $this->saveOrderLog($orderLog);
                unset($Files[$data['image_no']]);
                unset($FileNames[$data['image_no']]);
                unset($FileStatus[$data['image_no']]);
                $designFile->v_designer_file_name = json_encode(array_values($FileNames));
                $designFile->v_designer_file = json_encode(array_values($Files));
                $designFile->v_designer_file_status = json_encode(array_values($FileStatus));
            } else if ($data['image_type'] == 'sewout') {
                $Files = json_decode($designFile->v_sewout_file);
                $FileNames = json_decode($designFile->v_sewout_filename);
                $orderLog['i_order_id'] = $record->id;
                $orderLog['v_message'] = 'Sewout file removed';
                $orderLog['e_user_type'] = auth()->guard('admin')->user()->e_user_type == 'Admin' ? 'Admin' : 'Quality Control';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
                    $orderLog['show_user_type'] = ['Admin' => '', 'Quality Control' => ''];
                } else {
                    $orderLog['show_user_type'] = ['Admin' => ''];
                }
                // $orderLog['status'] = 'New Order';
                $orderLog['v_file'] = $Files[$data['image_no']];
                $orderLog['v_file_name'] = $FileNames[$data['image_no']];
                $this->saveOrderLog($orderLog);
                unset($Files[$data['image_no']]);
                unset($FileNames[$data['image_no']]);
                $designFile->v_sewout_filename = json_encode(array_values($FileNames));
                $designFile->v_sewout_file = json_encode(array_values($Files));
            } else if ($data['image_type'] == 'quotation') {
                $Files = json_decode($designFile->v_designer_quotation_file);
                $FileNames = json_decode($designFile->v_designer_quotation_filename);
                $orderLog['i_order_id'] = $record->id;
                $orderLog['v_message'] = 'Quotation file removed';
                $orderLog['e_user_type'] = auth()->guard('admin')->user()->e_user_type == 'Admin' ? 'Admin' : 'Designer';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                $orderLog['show_user_type'] = ['Admin' => ''];
                // $orderLog['status'] = 'New Order';
                $orderLog['v_file'] = $Files[$data['image_no']];
                $orderLog['v_file_name'] = $FileNames[$data['image_no']];
                $this->saveOrderLog($orderLog);
                unset($Files[$data['image_no']]);
                unset($FileNames[$data['image_no']]);
                $designFile->v_designer_quotation_filename = json_encode(array_values($FileNames));
                $designFile->v_designer_quotation_file = json_encode(array_values($Files));
            }
            if ($designFile->save()) {
//                $record->i_order_status_id = 5;
                if (auth()->guard('admin')->user()->e_user_type != 'Admin') {
                    $record->admin_e_read = '0';
                    $record->save();
                }
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function changeUploadImageStatus(Request $request) {
        $data = $request->all();
        $hashids = new Hashids();
        if (isset($data['order_id']) && isset($data['image_type']) && isset($data['image_no']) && isset($data['status']) && $data['order_id'] != '' && $data['image_type'] != '' && $data['image_no'] != '' && $data['status'] != '') {
            $id = $hashids->decode($data['order_id'])[0];
            $designFile = OrderDesignFiles::where('id', $id)->first();
            $Files_status = [];
            $FileNames = [];
            if (isset($designFile) && !empty($designFile)) {
                if ($data['image_type'] == 'sample') {
                    $Files_status = json_decode($designFile->v_designer_sample_file_status);
                    if (json_last_error() !== 0) {
                        $Files_status[] = $designFile->v_designer_sample_file_status;
                    }

                    $Files_status[$data['image_no']] = $data['status'];
                    $designFile->v_designer_sample_file_status = json_encode(array_values($Files_status));
                } else if ($data['image_type'] == 'digitized') {
                    $Files_status = json_decode($designFile->v_designer_file_status);
                    if (json_last_error() !== 0) {
                        $Files_status[] = $designFile->v_designer_file_status;
                    }

                    $Files_status[$data['image_no']] = $data['status'];
                    $designFile->v_designer_file_status = json_encode(array_values($Files_status));
                }

                if ($designFile->save()) {
                    return 'TRUE';
                }
            } else {
                return 'FALSE';
            }
        }
        return 'FALSE';
    }

    public function uploadNewDesignerFiles(Request $request) {
        $data = $request->all();
        if ($request->has('order_id') && $request->has('image_type')) {
            $hashids = new Hashids();
            $order_id = $request->get('order_id');
            $order_id = $hashids->decode($order_id)[0];
            $record = Orders::where('id', $order_id)->first();
            $designFile = OrderDesignFiles::where('i_rel_id', $order_id)->orderBy('id', 'desc')->first();
            if ($record) {
                if (auth()->guard('admin')->user()->e_user_type != 'Admin') {
                    $record->admin_e_read = '0';
                    $record->save();
                }
                if ($request->image_type == 'sample') {
                    if ($request->has('file')) {
                        $SFileNames = [];
                        $SFileStatus = [];
                        $SampleFiles = [];
                        $newFilestatus = [];
                        $oldDesignFilestatus = [];
                        $s3 = $this->getS3Client();
                        $bucket = $this->getS3Bucket();
                        $sample_image_files = $request->file('file');
                        foreach ($sample_image_files as $index => $sample_image_file) {
                            $cnt = ($index >= 1) ? $index : '';
                            $SFileNames[] = $sample_image_file->getClientOriginalName();
                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $sample_image_file->getClientOriginalExtension();
                            $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . SAMPLE_FILES_PATH;
                            $SampleFiles[] = $record->v_order_id . '/' . SAMPLE_FILES_PATH . '/' . $fileName;
                            $request_status = $s3->putObject([
                                'Bucket' => $bucket,
                                'Key' => $filePath . "/" . $fileName,
                                'SourceFile' => $sample_image_file,
                                'ContentType' => $sample_image_file->getMimeType(),
                                'ACL' => ACL_VISIBILITY,
                                'CacheControl' => CACHE_CONTROL,
                            ]);
                            $SFileStatus[] = '1';
                            //$fileUrl = Storage::disk('s3')->put($filePath, $sample_image_file, S3_VISIBILITY);
                            //$SampleFiles[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
//                            $SampleFiles[] = Storage::disk('local')->putFile('sample_image_files', $sample_image_file);
                        }

                        if ($designFile->v_designer_sample_file != '' && $designFile->v_designer_sample_file_name != '') {
                            $oldDesignFile = (array) json_decode($designFile->v_designer_sample_file);
                            $newDesignerFiles = array_merge($SampleFiles, $oldDesignFile);
                            $oldDesignFilename = (array) json_decode($designFile->v_designer_sample_file_name);
                            $oldDesignFilestatus = (array) json_decode($designFile->v_designer_sample_file_status);
                            $newFileNames = array_merge($SFileNames, $oldDesignFilename);
                            $newFilestatus = array_merge($SFileStatus, $oldDesignFilestatus);
                            $designFile->v_designer_sample_file = json_encode($newDesignerFiles);
                            $designFile->v_designer_sample_file_name = json_encode($newFileNames);
                            $designFile->v_designer_sample_file_status = json_encode($newFilestatus);
                        } else {
                            $designFile->v_designer_sample_file_name = json_encode($SFileNames);
                            $designFile->v_designer_sample_file = json_encode($SampleFiles);
                            $designFile->v_designer_sample_file_status = json_encode($SFileStatus);
                        }

                        $orderLog = [];
                        $orderLog['i_order_id'] = $record->id;
                        $orderLog['v_message'] = 'Sample file added';
                        $orderLog['e_user_type'] = auth()->guard('admin')->user()->e_user_type == 'Admin' ? 'Admin' : 'Quality Control';
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
                            $orderLog['show_user_type'] = ['Admin' => '', 'Quality Control' => ''];
                        } else {
                            $orderLog['show_user_type'] = ['Admin' => ''];
                        }
                        // $orderLog['status'] = 'New Order';
                        $orderLog['v_file'] = json_encode($SampleFiles);
                        $orderLog['v_file_name'] = json_encode($SFileNames);
                        $this->saveOrderLog($orderLog);

                        $QcTT = new AdminUserTimeTracking;
                        $QcTT->order_id = $order_id;
                        $QcTT->admin_user_id = auth()->guard('admin')->user()->id;
                        $QcTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $QcTT->download_time = Carbon::now();
                        $QcTT->upload_time = Carbon::now();
                        $QcTT->v_file = json_encode($SampleFiles);
                        $QcTT->v_file_name = json_encode($SFileNames);
                        $QcTT->comment = '';
                        $QcTT->is_download = '0';
                        $QcTT->save();
                    }
                } else if ($request->image_type == 'degitized') {
                    if ($request->has('file')) {
                        $FileNames = [];
                        $FileStatus = [];
                        $DesignerFiles = [];
                        $newFilestatus = [];
                        $oldDesignFilestatus = [];
                        $s3 = $this->getS3Client();
                        $bucket = $this->getS3Bucket();
                        $designer_files = $request->file('file');

                        foreach ($designer_files as $index => $designer_file) {
                            $cnt = ($index >= 1) ? $index : '';
                            $FileNames[] = $designer_file->getClientOriginalName();
                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $designer_file->getClientOriginalExtension();
                            $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . DESIGNER_FILES_PATH;
                            $DesignerFiles[] = $record->v_order_id . '/' . DESIGNER_FILES_PATH . '/' . $fileName;
                            $request_status = $s3->putObject([
                                'Bucket' => $bucket,
                                'Key' => $filePath . "/" . $fileName,
                                'SourceFile' => $designer_file,
                                'ContentType' => $designer_file->getMimeType(),
                                'ACL' => ACL_VISIBILITY,
                                'CacheControl' => CACHE_CONTROL,
                            ]);
                            $FileStatus[] = '1';
                            //$fileUrl = Storage::disk('s3')->put($filePath, $designer_file, S3_VISIBILITY);
                            //$DesignerFiles[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
//                            $DesignerFiles[] = Storage::disk('local')->putFile('designer_files', $designer_file);
                        }

                        if ($designFile->v_designer_file != '' && $designFile->v_designer_file_name != '') {
                            $oldDesignFile = (array) json_decode($designFile->v_designer_file);
                            $newDesignerFiles = array_merge($DesignerFiles, $oldDesignFile);
                            $oldDesignFilename = (array) json_decode($designFile->v_designer_file_name);
                            $oldDesignFilestatus = (array) json_decode($designFile->v_designer_file_status);
                            $newFileNames = array_merge($FileNames, $oldDesignFilename);
                            $newFilestatus = array_merge($FileStatus, $oldDesignFilestatus);
                            $designFile->v_designer_file = json_encode($newDesignerFiles);
                            $designFile->v_designer_file_name = json_encode($newFileNames);
                            $designFile->v_designer_file_status = json_encode($newFilestatus);
                        } else {
                            $designFile->v_designer_file = json_encode($DesignerFiles);
                            $designFile->v_designer_file_name = json_encode($FileNames);
                            $designFile->v_designer_file_status = json_encode($FileStatus);
                        }

                        $orderLog = [];
                        $orderLog['i_order_id'] = $record->id;
                        $orderLog['v_message'] = 'Degitized file added';
                        $orderLog['e_user_type'] = auth()->guard('admin')->user()->e_user_type == 'Admin' ? 'Admin' : 'Quality Control';
                        if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
                            $orderLog['show_user_type'] = ['Admin' => '', 'Quality Control' => ''];
                        } else {
                            $orderLog['show_user_type'] = ['Admin' => ''];
                        }
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        // $orderLog['status'] = 'New Order';
                        $orderLog['v_file'] = json_encode($DesignerFiles);
                        $orderLog['v_file_name'] = json_encode($FileNames);
                        $this->saveOrderLog($orderLog);

                        $QcTT = new AdminUserTimeTracking;
                        $QcTT->order_id = $order_id;
                        $QcTT->admin_user_id = auth()->guard('admin')->user()->id;
                        $QcTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $QcTT->download_time = Carbon::now();
                        $QcTT->upload_time = Carbon::now();
                        $QcTT->v_file = json_encode($DesignerFiles);
                        $QcTT->v_file_name = json_encode($FileNames);
                        $QcTT->comment = '';
                        $QcTT->is_download = '0';
                        $QcTT->save();
                    }
                } else if ($request->image_type == 'sewout') {
                    if ($request->has('file')) {
                        $FileNames = [];
                        $DesignerFiles = [];
                        $s3 = $this->getS3Client();
                        $bucket = $this->getS3Bucket();
                        $designer_files = $request->file('file');

                        foreach ($designer_files as $index => $designer_file) {
                            $cnt = ($index >= 1) ? $index : '';
                            $FileNames[] = $designer_file->getClientOriginalName();
                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $designer_file->getClientOriginalExtension();
                            $filePath = ORDER_FILES_PATH . '/' . $record->v_order_id . '/' . DESIGNER_FILES_PATH;
                            $DesignerFiles[] = $record->v_order_id . '/' . DESIGNER_FILES_PATH . '/' . $fileName;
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
                        $orderLog = [];
                        $orderLog['i_order_id'] = $record->id;
                        $orderLog['v_message'] = 'Sewout file added';
                        $orderLog['e_user_type'] = auth()->guard('admin')->user()->e_user_type == 'Admin' ? 'Admin' : 'Quality Control';
                        if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
                            $orderLog['show_user_type'] = ['Admin' => '', 'Quality Control' => ''];
                        } else {
                            $orderLog['show_user_type'] = ['Admin' => ''];
                        }
                        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                        // $orderLog['status'] = 'New Order';
                        $orderLog['v_file'] = json_encode($DesignerFiles);
                        $orderLog['v_file_name'] = json_encode($FileNames);
                        $this->saveOrderLog($orderLog);

                        $QcTT = new AdminUserTimeTracking;
                        $QcTT->order_id = $order_id;
                        $QcTT->admin_user_id = auth()->guard('admin')->user()->id;
                        $QcTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $QcTT->download_time = Carbon::now();
                        $QcTT->upload_time = Carbon::now();
                        $QcTT->v_file = json_encode($DesignerFiles);
                        $QcTT->v_file_name = json_encode($FileNames);
                        $QcTT->comment = '';
                        $QcTT->is_download = '0';
                        $QcTT->save();

                        if ($designFile->v_sewout_file != '' && $designFile->v_sewout_filename != '') {
                            $oldDesignFile = (array) json_decode($designFile->v_sewout_file);
                            $newDesignerFiles = array_merge($DesignerFiles, $oldDesignFile);
                            $oldDesignFilename = (array) json_decode($designFile->v_sewout_filename);
                            $newFileNames = array_merge($FileNames, $oldDesignFilename);
                            $designFile->v_sewout_file = json_encode($newDesignerFiles);
                            $designFile->v_sewout_filename = json_encode($newFileNames);
                        } else {
                            $designFile->v_sewout_file = json_encode($DesignerFiles);
                            $designFile->v_sewout_filename = json_encode($FileNames);
                        }
                    }
                }
                if ($designFile->save()) {
//                    // Send to Customer
//                    $objEmailTemplate = EmailTemplate::find(7)->toArray();
//                    $strTemplate = $objEmailTemplate['t_email_content'];
//                    $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
//                    $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
//                    $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
//                    $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
//                    $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $record->id, $strTemplate);
//
//                    $sendEmailData['from'] = CONTACT_EMAIL_ID;
//                    $sendEmailData['from_name'] = SITE_NAME;
//                    $sendEmailData['subject'] = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
//
//                    $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
//                    $sendEmailData['email'] = ORDER_UPDATE_EMAIL_ID;
//                    $sendEmailData['strTemplate'] = $email_body;
//                    $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
//                    dispatch($sendEmail);
//
//                    $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
//                    foreach ($admins as $key => $value) {
//                        $notificationData = [];
//                        $notificationData['i_order_id'] = $record->id;
//                        $notificationData['e_msg_sent_to'] = 'Admin';
//                        $notificationData['i_user_id'] = $value;
//                        $notificationData['v_message'] = 'Admin has uploaded design files for order ' . $record->v_order_id;
//                        $this->saveNotifications($notificationData);
//                    }
//
//                    $orderLog = [];
//                    $orderLog['i_order_id'] = $record->id;
//                    $orderLog['v_message'] = 'Admin has uploaded design files.';
//                    $this->saveOrderLog($orderLog);
                    return 'TRUE';
                }
            }
        }
        return 'FALSE';
    }

    public function placeOrder($request_type, Request $request) {
        $hashids = new Hashids();
        $customers = Customers::where('e_email_verification', '1')->where('e_status', '1')->select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->get();
        if ($request_type == 'Embroidery') {
            $order_view = 'admin.orders.place-order';
            $order_option = $this->getOrderOption();
            $Data = $this->getEnableApplicationId('Embroidery');
        } elseif ($request_type == 'Vectors') {
            $order_view = 'admin.orders.vector-place-order';
            $order_option = $this->getVectorOrderOption();
            $Data = $this->getEnableApplicationId('Vectors');
        }
        $enableApplicationId = $Data['enableApplicationId'];
        $priceSettings = $Data['priceSettings'];

        if ($request->isMethod('post')) {
            $data = $request->all();
            if (!empty($data)) {
                if ($request_type == 'Embroidery') {
                    $validation_array = [
                        "customer_id" => 'required',
                        "v_design_name" => 'required',
                        "v_design" => 'required',
                        // "d_dimensions_width" => 'required_without:d_dimensions_height',
                        // "d_dimensions_height" => 'required_without:d_dimensions_width',
                        "e_dimensions_type" => 'required',
                        "e_design_type" => 'required',
                        "e_include_background_color" => 'required',
                        "v_turnaround" => 'required',
                        "v_stitch" => 'required',
                        "v_applique" => 'required',
                    ];
                } else if ($request_type == 'Vectors') {
                    $validation_array = [
                        "customer_id" => 'required',
                        "v_design" => 'required',
                        "v_design_name" => 'required',
                        // "d_dimensions_width" => 'required_without:d_dimensions_height',
                        // "d_dimensions_height" => 'required_without:d_dimensions_width',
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
                    $data['request_type'] = $request_type;
                    $res = $this->saveOrder($data);
                    if ($res != 'FAILED') {
                        if ($res->e_request_type == 'Place Order') {
                            $this->sendMailPlaceOrder($res);

                            Session::flash('order_place_success', 'Order placed.');

                            return redirect(ADMIN_URL . 'order/detail/' . $hashids->encode($res->id));
                        } else {
                            $this->sendQuoteMail($res);
                            Session::flash('order_place_success', 'Order placed.');

                            return redirect(ADMIN_URL . 'quotations/detail/' . $res->id);
                        }
                    } else {
                        Session::flash('order_place_error', 'Please try again later.');
                        return redirect('place-order');
                    }
                }
            }
        } else {
            $checkOrderId = Orders::where('v_order_id', '22461')->first();
            if ($checkOrderId) {
                $checkOrderId = Orders::orderBy('id', 'desc')->first();
                $order_id = $checkOrderId->v_order_id += 1;
            } else {
                $order_id = 22461;
            }
            $hashids = new Hashids();
            return view($order_view, ['title' => 'Place Order', 'order_option' => $order_option, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'request_for' => 'Place Order', 'customers' => $customers, 'order_id' => $hashids->encode($order_id)]);
        }
    }

    public function placeCompleteOrder(Request $request) {
        $hashids = new Hashids();
        $customers = Customers::where('e_email_verification', '1')->where('e_status', '1')->select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->get();
        $order_view = 'admin.orders.place-complete-order';
        if ($request->isMethod('post')) {
            $data = $request->all();
            if (!empty($data)) {
                $validation_array = [
                    "customer_id" => 'required',
                    "v_design_name" => 'required',
                    "sample_image_file" => 'required',
                    "designer_file" => 'required',
                    "v_price" => 'required',
                ];
                $validator = Validator::make($data, $validation_array);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput($request->input());
                } else {
//                    $data['request_type'] = $request_type;
                    $res = $this->saveCompleteOrder($data);
                    if ($res != 'FAILED') {
                        Session::flash('order_place_success', 'Order placed.');
                        return redirect(ADMIN_URL . 'order/detail/' . $hashids->encode($res->id));
                    } else {
                        Session::flash('order_place_error', 'Please try again later.');
                        return redirect('place-complete-order');
                    }
                }
            }
        } else {
            $checkOrderId = Orders::where('v_order_id', '22461')->first();
            if ($checkOrderId) {
                $checkOrderId = Orders::orderBy('id', 'desc')->first();
                $order_id = $checkOrderId->v_order_id += 1;
            } else {
                $order_id = 22461;
            }
            $hashids = new Hashids();
            return view($order_view, ['title' => 'Place Complete Order', 'request_for' => 'Place Complete Order', 'customers' => $customers, 'order_id' => $hashids->encode($order_id)]);
        }
    }

    protected function saveOrder($data) {
        $checkOrderId = Orders::where('v_order_id', '22461')->first();
        if ($checkOrderId) {
            $checkOrderId = Orders::orderBy('id', 'desc')->first();
            $order_id = $checkOrderId->v_order_id += 1;
        } else {
            $order_id = 22461;
        }
        $order = new Orders;
        $order->i_order_status_id = '1';
        $order->e_request_type = isset($data['place_order']) ? 'Place Order' : 'Get A Quote';
        $order->order_as = 'Admin';
        $order->request_type = $data['request_type'];
        $order->v_order_id = $order_id;
        $order->i_customer_id = $data['customer_id'];
        $order->d_total_price = $this->getOrderPrice($data, $order->customer->customer_level_id);
        if (isset($data['place_order'])) {
            $order_update = OrderUpdates::where('id', 1)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $order->update_order = $order_update->text;
            }
            $order->is_updated = '1';
            $order->is_updated_date = Carbon::now();
            if (isset($data['order_by'])) {
                $order->order_by = $data['order_by'];
            }
        } else {
            $order_update = OrderUpdates::where('id', 18)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $order->update_order = $order_update->text;
            }
            $order->is_updated = '1';
            $order->is_updated_date = Carbon::now();
        }

        if (isset($data['promo_code']) && $data['promo_code'] !== '' && isset($data['promo_code_id']) && $data['promo_code_id'] !== '') {
            if ($data['request_type'] == 'Embroidery') {
                $res = $this->getDiscount(['promo_code' => $data['promo_code'], 'turnaround' => $data['v_turnaround'], 'design_type' => $data['e_design_type'], 'application' => $data['v_application']]);
            } else if ($data['request_type'] == 'Vectors') {
                $res = $this->getDiscount(['promo_code' => $data['promo_code'], 'turnaround' => $data['v_turnaround'], 'application' => $data['v_application'], 'page' => 'Vector']);
            }
            if ($res && isset($res['id'])) {
                $order->i_promocode_id = $res['id'];
                $order->d_discount_amount = $res['discount'];
                $order->v_promocode_name = $data['promo_code'];
            }
        }
        if ($order->save()) {
            if (isset($data['place_order']) && isset($data['order_by'])) {
                $order_notification = OrderNotifications::find(7);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $order->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                    $notificationData['v_message'] = str_replace('[ORDER_BY]', $data['order_by'], $notificationData['v_message']);
                    $this->saveNotifications($notificationData);
                }
            }

            $order_detail = new OrderDetail;

            $order_detail->i_order_id = $order->id;
            $order_detail->v_design_name = $data['v_design_name'];
            $order_detail->v_po_number = isset($data['v_po_number']) && $data['v_po_number'] != '' ? $data['v_po_number'] : null;
            $order_detail->e_dimensions_type = $data['e_dimensions_type'];
            $order_detail->d_dimensions_width = (isset($data['d_dimensions_type']) && $data['d_dimensions_type'] == 'Width') ? $data['d_dimensions_width'] : null;
            $order_detail->d_dimensions_height = (isset($data['d_dimensions_type']) && $data['d_dimensions_type'] == 'Height') ? $data['d_dimensions_width'] : null;
            $order_detail->e_design_type = isset($data['e_design_type']) ? $data['e_design_type'] : null;
            $order_detail->v_important_note = isset($data['v_important_note']) && count($data['v_important_note']) > 0 ? "'" . implode("','", $data['v_important_note']) . "'" : null;
            $order_detail->e_include_background_color = isset($data['e_include_background_color']) && $data['e_include_background_color'] != '' ? $data['e_include_background_color'] : null;
            $order_detail->v_turnaround = $data['v_turnaround'];
            $order_detail->v_stitch = isset($data['v_stitch']) ? $data['v_stitch'] : null;
            $order_detail->v_application = $data['v_application'];
            $order_detail->v_no_of_design_colors = $data['v_no_of_design_colors'];
            $order_detail->v_fabric = isset($data['v_fabric']) && $data['v_fabric'] != '' ? $data['v_fabric'] : null;
            $order_detail->v_thread = isset($data['v_thread']) && $data['v_thread'] != '' ? $data['v_thread'] : null;
            $order_detail->v_applique = (isset($data['v_applique'])) ? ($data['v_applique'] == 'Yes' ? $data['v_applique_value'] : $data['v_applique']) : null;
            $order_detail->v_printing_process = isset($data['v_printing_process']) && $data['v_printing_process'] != '' ? $data['v_printing_process'] : null;
            $order_detail->v_format = isset($data['v_format']) && $data['v_format'] != '' ? $data['v_format'] : null;
            $order_detail->v_color = isset($data['v_color']) && $data['v_color'] != '' ? $data['v_color'] : null;
            $order_detail->v_other_color = isset($data['v_color']) && $data['v_color'] != '' && $data['v_color'] == 'Other' ? $data['v_other_color'] : null;
            $order_detail->t_comments = $data['t_comments'];
            $order_detail->timezone = $data['offset'];
            $order_detail->timezone_string = $data['tz_string'];

            if (isset($data['v_design_temp'])) {
                $files_name = [];
                foreach ($data['v_design_temp'] as $index => $file) {
                    if (file_exists(TEMP_FILES_PATH . $file)) {
                        if (rename(TEMP_FILES_PATH . $file, CUSTOMER_DESIGNS_PATH . $file)) {
                            $files_name[] = $file;
                        }
                    }
                }
                $order_detail->v_design = count($data['v_design_temp']) > 0 ? '["' . implode('","', $files_name) . '"]' : null;
            } else {
                $files_name = [];
                $files_coverted_name = [];
                $files_resized_name = [];
                $convert = [];
                $mimeType = '';
                if (isset($data['v_design'])) {
                    $v_design = [];
                    $allFiles = explode(",", $data['file_input_uploaded_files']);
                    $removedFiles = explode(",", $data['file_input_removed_files']);
                    $allFiles = array_unique($allFiles);
                    foreach ($allFiles as $key => $value) {
                        if (!in_array($value, $removedFiles)) {
                            $v_design[] = $data['v_design'][$key];
                        }
                    }
                    $data['v_design'] = $v_design;
                    $designs = $data['v_design'];
                    $files_name = [];
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $publics3 = $this->getPublicS3Client();
                    $publicbucket = $this->getPublicS3Bucket();
                    foreach ($designs as $index => $file) {
                        $uplaodFile = $file;
                        $mimeType = $file->getMimeType();
                        $cnt = ($index >= 1) ? $index : '';
                        //$fileName = $order->v_order_id . '-' . str_replace(' ', '', $data['v_design_name']) . $cnt . '.' . $file->getClientOriginalExtension();
                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                        $filePath = ORDER_FILES_PATH . '/' . $order_id . '/' . CUSTOMER_DESIGNS_PATH;
                        $files_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                        $file->storeAs('', $fileName);

                        $file_ext = $file->getClientOriginalExtension();
                        $request_status = $s3->putObject([
                            'Bucket' => $bucket,
                            'Key' => $filePath . "/" . $fileName,
                            'SourceFile' => $file,
                            'ContentType' => $file->getMimeType(),
                            'ACL' => ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);
                        //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                        //$files_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);

                        /* $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                          $files_coverted_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName; */

                        if (strtolower($file_ext) == 'pdf' || strtolower($file_ext) == 'eps' || strtolower($file_ext) == 'gif' || strtolower($file_ext) == 'pcd' || strtolower($file_ext) == 'pes' || strtolower($file_ext) == 'svg' || strtolower($file_ext) == 'ai' || strtolower($file_ext) == 'art') {

                            $fileNamePDf = Storage::disk('local')->putFile('pdf_to_image_files', $file); //save in local
                            $filepath = storage_path() . '/app/' . $fileNamePDf; // get static path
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
                                $files_coverted_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName;
                                unlink(storage_path() . '/app/' . $fileNamePDf);
                                gc_collect_cycles();
                                unlink(storage_path() . '/app/' . $coverted_name . 'png');
                            }
                        } else {
                            //$fileConvertUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                            //$files_coverted_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileConvertUrl);
                            $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                            $files_coverted_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName;
                        }

                        if (strtolower($file_ext) == 'jpeg' || strtolower($file_ext) == 'jpg' || strtolower($file_ext) == 'png') {
                            $resizer = new ResizeAndWatermark;
                            $filename = $uplaodFile->getClientOriginalName();
                            $picture = $resizer->store($uplaodFile);
                            $pic_url = $picture->url('medium');
                            $resize_url = str_replace(SITE_URL, public_path() . '/', $pic_url);

                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uplaodFile->getClientOriginalExtension();
                            $filePath = ORDER_FILES_PATH . '/' . $order_id . '/' . CUSTOMER_DESIGNS_PATH;
                            $files_resized_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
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
                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uplaodFile->getClientOriginalExtension();
                            $filePath = ORDER_FILES_PATH . '/' . $order_id . '/' . CUSTOMER_DESIGNS_PATH;
                            $files_resized_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                        }
                    }
                }
                $order_detail->v_design = (isset($files_name) && !empty($files_name)) ? '["' . implode('","', $files_name) . '"]' : null;
                $order_detail->v_design_converted_file = (isset($files_coverted_name) && !empty($files_coverted_name)) ? '["' . implode('","', $files_coverted_name) . '"]' : null;
                $order_detail->v_resize_design_file = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;
//                if (isset($data['v_design'])) {
//                    $designs = $data['v_design'];
//                    $files_name = [];
//                    foreach ($designs as $index => $file) {
//                        $files = explode('.', $file->getClientOriginalName());
//                        $filename = $order_id . '-' . str_replace(' ', '', $data['v_design_name']) . '.' . $files[1];
//                        if ($file->move(CUSTOMER_DESIGNS_PATH, $filename)) {
//                            $files_name[] = $filename;
//                        }
//                    }
//                    $order_detail->v_design = count($data['v_design']) > 0 ? '["' . implode('","', $files_name) . '"]' : null;
//                }
            }

//            if (isset($data['v_suporting_design1_temp'])) {
//                if (file_exists(TEMP_FILES_PATH . $data['v_suporting_design1_temp'])) {
//                    if (rename(TEMP_FILES_PATH . $data['v_suporting_design1_temp'], CUSTOMER_DESIGNS_PATH . $data['v_suporting_design1_temp'])) {
//                        $order_detail->v_suporting_design1 = '["' . $data['v_suporting_design1_temp'] . '"]';
//                    }
//                }
//            } else {
//                if (isset($data['v_suporting_design1'])) {
//                    $file = $data['v_suporting_design1'];
//                    $files = explode('.', $file->getClientOriginalName());
//                    $filename = $order_id . '-' . str_replace(' ', '', $data['v_design_name']) . '1' . '.' . $files[1];
//                    $file->move(CUSTOMER_DESIGNS_PATH, $filename);
//                    $order_detail->v_suporting_design1 = '["' . $filename . '"]';
//                }
//            }
//
//            if (isset($data['v_suporting_design2_temp'])) {
//                if (file_exists(TEMP_FILES_PATH . $data['v_suporting_design2_temp'])) {
//                    if (rename(TEMP_FILES_PATH . $data['v_suporting_design2_temp'], CUSTOMER_DESIGNS_PATH . $data['v_suporting_design2_temp'])) {
//                        $order_detail->v_suporting_design2 = '["' . $data['v_suporting_design2_temp'] . '"]';
//                    }
//                }
//            } else {
//                if (isset($data['v_suporting_design2'])) {
//                    $file = $data['v_suporting_design2'];
//                    $files = explode('.', $file->getClientOriginalName());
//                    $filename = $order_id . '-' . str_replace(' ', '', $data['v_design_name']) . '2' . '.' . $files[1];
//                    $file->move(CUSTOMER_DESIGNS_PATH, $filename);
//                    $order_detail->v_suporting_design2 = '["' . $filename . '"]';
//                }
//            }

            if ($order_detail->save()) {
                $DefaultMessages = Messages::where('message_type', 'Default')->where('e_status', 1)->orderBy('sequence_no', 'asc')->get();
                if ($DefaultMessages) {
                    foreach ($DefaultMessages as $key => $message) {
                        $total = 0;
                        $customerDashboard = CustomerDashboard::where('message_id', $message['id'])->where('customer_id', $data['customer_id'])->first();
                        if ($customerDashboard) {
                            if ($customerDashboard->orders != 0) {
                                $total = $customerDashboard->orders - 1;
                            }
                            $customerDashboard->orders = $total;
                            $customerDashboard->message_orders = $message['no_of_order'];
                            $customerDashboard->save();
                        } else {
                            $customerDashboard = new CustomerDashboard();
                            $customerDashboard->message_id = $message['id'];
                            $customerDashboard->customer_id = $data['customer_id'];
                            $customerDashboard->orders = $message['no_of_order'];
                            $customerDashboard->message_orders = $message['no_of_order'];
                            $customerDashboard->save();
                        }
                    }
                }
                return $order;
            } else {
                return 'FAILED';
            }
        }

        return 'FAILED';
    }

    protected function saveCompleteOrder($data) {
        $hashids = new Hashids();
        $checkOrderId = Orders::where('v_order_id', '22461')->first();
        if ($checkOrderId) {
            $checkOrderId = Orders::orderBy('id', 'desc')->first();
            $order_id = $checkOrderId->v_order_id += 1;
        } else {
            $order_id = 22461;
        }
        $order = new Orders;
        $order->e_request_type = isset($data['place_complete_order']) ? 'Place Complete Order' : 'Place Order';
        $order->order_as = 'Admin';
        $order->request_type = $data['request_type'];
        $order->v_order_id = $order_id;
        $order->i_customer_id = $data['customer_id'];
        $order->d_total_price = $data['v_price'];
        $order->i_order_status_id = '6';
        if (isset($data['place_complete_order'])) {
            $order_update = OrderUpdates::where('id', 10)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $order->update_order = $order_update->text;
            }
            $order->is_updated = '1';
            $order->is_updated_date = Carbon::now();
            if (isset($data['order_by'])) {
                $order->order_by = $data['order_by'];
            }
        }

        if ($order->save()) {
            if (isset($data['place_complete_order'])) {
                $order_notification = OrderNotifications::find(7);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $order->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                    $notificationData['v_message'] = str_replace('[ORDER_BY]', 'Email', $notificationData['v_message']);
                    $this->saveNotifications($notificationData);
                }
            }

            $order_detail = new OrderDetail;

            $order_detail->i_order_id = $order->id;
            $order_detail->v_design_name = $data['v_design_name'];
            $order_detail->t_comments = $data['t_comments'];
            $order_detail->timezone = $data['offset'];
            $order_detail->timezone_string = $data['tz_string'];

            if ($order_detail->save()) {
                $designFile = new orderDesignFiles;
                $designFile->e_rel_type = ($data['request_type'] == "Vectors") ? 'Vector' : 'Embroidery';
                $designFile->i_rel_id = $order->id;
                $designFile->created_at = Carbon::now();

                if (isset($data['designer_file']) && !empty($data['designer_file'])) {
                    $TempFileNames = [];
                    $TempDesignerFiles = [];
                    $TempFileStatus = [];
                    $TempFileTime = [];
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $designer_files = $data['designer_file'];
                    foreach ($designer_files as $index => $designer_file) {
                        $cnt = ($index >= 1) ? $index : '';
                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $designer_file->getClientOriginalExtension();
                        $TempFileNames[] = $designer_file->getClientOriginalName();
                        $filePath = ORDER_FILES_PATH . '/' . $order->v_order_id . '/' . DESIGNER_FILES_PATH;
                        $TempDesignerFiles[] = $order->v_order_id . '/' . DESIGNER_FILES_PATH . '/' . $fileName;
                        $request_status = $s3->putObject([
                            'Bucket' => $bucket,
                            'Key' => $filePath . "/" . $fileName,
                            'SourceFile' => $designer_file,
                            'ContentType' => $designer_file->getMimeType(),
                            'ACL' => ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);
                        $TempFileStatus[] = '1';
                        $TempFileTime[] = date('Y-m-d H:i:s');
                    }

                    $designFile->v_designer_file = json_encode($TempDesignerFiles);
                    $designFile->v_designer_file_name = json_encode($TempFileNames);
                    $designFile->v_designer_file_status = json_encode($TempFileStatus);
                    $designFile->v_designer_file_time = json_encode($TempFileTime);
                }

                if (isset($data['sample_image_file']) && !empty($data['sample_image_file'])) {
                    $TempSFileNames = [];
                    $TempSampleFiles = [];
                    $TempSFileStatus = [];
                    $TempSFileTime = [];
                    $LogsTempSFileNames = [];
                    $LogsTempSampleFiles = [];
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $sample_image_files = $data['sample_image_file'];
                    foreach ($sample_image_files as $index => $sample_image_file) {
                        $cnt = ($index >= 1) ? $index : '';
                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $sample_image_file->getClientOriginalExtension();
                        $TempSFileNames[] = $sample_image_file->getClientOriginalName();
                        $LogsTempSFileNames[] = $sample_image_file->getClientOriginalName();
                        $filePath = ORDER_FILES_PATH . '/' . $order->v_order_id . '/' . SAMPLE_FILES_PATH;
                        $TempSampleFiles[] = $order->v_order_id . '/' . SAMPLE_FILES_PATH . '/' . $fileName;
                        $LogsTempSampleFiles[] = $order->v_order_id . '/' . SAMPLE_FILES_PATH . '/' . $fileName;
                        $request_status = $s3->putObject([
                            'Bucket' => $bucket,
                            'Key' => $filePath . "/" . $fileName,
                            'SourceFile' => $sample_image_file,
                            'ContentType' => $sample_image_file->getMimeType(),
                            'ACL' => ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);
                        $TempSFileStatus[] = "1";
                        $TempSFileTime[] = date('Y-m-d H:i:s');
                    }

                    $designFile->v_designer_sample_file_name = json_encode($TempSFileNames);
                    $designFile->v_designer_sample_file = json_encode($TempSampleFiles);
                    $designFile->v_designer_sample_file_status = json_encode($TempSFileStatus);
                    $designFile->v_designer_sample_file_time = json_encode($TempSFileTime);
                }

                $statusHist = new OrderStatusHistory;
                $statusHist->i_order_id = $order->id;
                $statusHist->i_administrator_id = auth()->guard('admin')->user()->id;
                $statusHist->user_role = auth()->guard('admin')->user()->e_user_type;
                if (isset($data['remark'])) {
                    $statusHist->comments = $data['remark'];
                }
                $statusHist->created_at = Carbon::now();

                $statusHist->i_order_status = 6;
                if ($designFile->save() && $statusHist->save()) {
                    $QcTT = new AdminUserTimeTracking;
                    $QcTT->order_id = $order_id;
                    $QcTT->admin_user_id = auth()->guard('admin')->user()->id;
                    $QcTT->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                    $QcTT->download_time = Carbon::now();
                    $QcTT->upload_time = Carbon::now();
                    $v_file = (array) json_decode($designFile->v_designer_file);
                    $v_file_name = (array) json_decode($designFile->v_designer_file_name);

                    if (isset($data['sample_image_file']) && !empty($data['sample_image_file'])) {
                        $v_sample_file = $TempSampleFiles;
                        $v_sample_file_name = $TempSFileNames;
                    }

                    if (isset($data['designer_file']) && !empty($data['designer_file'])) {
                        $v_design_file = $TempDesignerFiles;
                        $v_design_file_name = $TempFileNames;
                    }

                    if ((isset($data['sample_image_file']) && !empty($data['sample_image_file'])) && (isset($data['designer_file']) && !empty($data['designer_file']))) {
                        $qcfile = array_merge($v_sample_file, $v_design_file);
                        $qcfilename = array_merge($v_sample_file_name, $v_design_file_name);
                    } elseif (isset($data['sample_image_file']) && !empty($data['sample_image_file'])) {
                        $qcfile = $v_sample_file;
                        $qcfilename = $v_sample_file_name;
                    } elseif (isset($data['designer_file']) && !empty($data['designer_file'])) {
                        $qcfile = $v_design_file;
                        $qcfilename = $v_design_file_name;
                    }

                    $QcTT->v_file = json_encode($qcfile);
                    $QcTT->v_file_name = json_encode($qcfilename);
                    $QcTT->is_download = '0';
                    $QcTT->save();

                    $orderLog = [];
                    $orderLog['i_order_id'] = $order->id;
                    $orderLog['v_message'] = 'The Admin has uploaded design files and approved.';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'Completed', 'Customer' => 'Completed'];

                    $orderLog['v_file'] = json_encode($qcfile);
                    $orderLog['v_file_name'] = json_encode($qcfilename);
                    $this->saveOrderLog($orderLog);
                }

                $notificationsetting = OrderNotificationSettings::where(['customer_id' => $order->i_customer_id])->first();
                if (isset($notificationsetting) && $notificationsetting->is_email_ready_active == 1) {
                    if (isset($designFile->v_designer_sample_file) && $designFile->v_designer_sample_file != null && $designFile->v_designer_sample_file != '' && ((isset($data['sample_image_file']) && !empty($data['sample_image_file'])) && (isset($data['designer_file']) && !empty($data['designer_file'])))) {

                        if (isset($data['sample_image_file']) && !empty($data['sample_image_file'])) {
                            $v_sample_file = $TempSampleFiles;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($v_sample_file['0']);
                        } else {
                            $sampledesignfileemail = json_decode($designFile->v_designer_sample_file);
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sampledesignfileemail['0']);
                        }
                    }

                    $siteSettings = \App\Models\SiteSettings::first();
                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                        $mgClient = $this->getMailgunClient();
                        $domain = $this->getMailgunDomain();
                        $recipient = $order->customer->v_email;
                        $recipient_cc = $order->customer->v_cc_email;
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'You order #' . $order->v_order_id . ' completed',
                            'o:testmode' => $mode,
                            'template' => ORDER_COMPLETED,
                            'v:USERNAME' => $order->customer->v_firstname,
                            'v:ORDER_ID' => (string) $order->v_order_id,
                            'v:ORDER_NAME' => $order->order_detail->v_design_name,
                            'v:IMAGE_LINK' => (string) $generate_url,
                            'v:TURNAROUND' => '',
                            'v:DESIGN_TYPE' => isset($data['e_design_type']) ? $data['e_design_type'] : null,
                            'v:ORDER_PRICE' => '$' . $order->d_total_price,
                            'v:PAY_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                        ));

                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'File updated for order #' . $order->v_order_id,
                            'o:testmode' => $mode,
                            'template' => ORDER_FILE_UPDATED,
                            'v:USERNAME' => $order->customer->v_firstname,
                            'v:ORDER_ID' => (string) $order->v_order_id,
                            'v:ORDER_NAME' => $data['v_design_name'],
                            'v:IMAGE_LINK' => (string) $generate_url,
                            'v:TURNAROUND' => '',
                            'v:DESIGN_TYPE' => isset($data['e_design_type']) ? $data['e_design_type'] : null,
                            'v:ORDER_PRICE' => '$' . $order->d_total_price,
                            'v:PAY_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                        ));
                    }
                }

                $order_notification = OrderNotifications::find(14);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $order->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                    $this->saveNotifications($notificationData);
                }
                $order_notification = OrderNotifications::find(1);
                if (!empty($order_notification) && $order_notification->is_active == 1) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $order->i_customer_id;
                    $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                    $this->saveNotifications($notificationData);
                }

                $DefaultMessages = Messages::where('message_type', 'Default')->where('e_status', 1)->orderBy('sequence_no', 'asc')->get();
                if ($DefaultMessages) {
                    foreach ($DefaultMessages as $key => $message) {
                        $total = 0;
                        $customerDashboard = CustomerDashboard::where('message_id', $message['id'])->where('customer_id', $data['customer_id'])->first();
                        if ($customerDashboard) {
                            if ($customerDashboard->orders != 0) {
                                $total = $customerDashboard->orders - 1;
                            }
                            $customerDashboard->orders = $total;
                            $customerDashboard->message_orders = $message['no_of_order'];
                            $customerDashboard->save();
                        } else {
                            $customerDashboard = new CustomerDashboard();
                            $customerDashboard->message_id = $message['id'];
                            $customerDashboard->customer_id = $data['customer_id'];
                            $customerDashboard->orders = $message['no_of_order'];
                            $customerDashboard->message_orders = $message['no_of_order'];
                            $customerDashboard->save();
                        }
                    }
                }
                return $order;
            } else {
                return 'FAILED';
            }
        }

        return 'FAILED';
    }

    public function sendMailPlaceOrder($order) {
        if ($order->request_type == 'Embroidery') {
            $order_option = $this->getOrderOption();
        } else if ($order->request_type == 'Vectors') {
            $order_option = $this->getVectorOrderOption();
        }
// Send to Customer
        $hashids = new Hashids();
        $searchFields = ['[ORDER_DATE]', '[ORDER_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[DESIGN_TYPE]', '[TURNAROUND]', '[YOU_DESIGN]'];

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
        $v_email_image = [];
        if (!empty($designs)) {
            foreach ($designs as $index => $design) {
                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                    $cnt = ($index >= 1) ? $index : '';
                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                    $filename = $order->v_order_id . '-' . str_replace(' ', '', $order->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                    $order_logs_file_name[] = $filename;
                    $email_image_name = explode('/', $design);
                    $v_email_image[] = array(
                        'filePath' => storage_path() . '/app/' . end($email_image_name),
                        'filename' => $filename,
                    );
                    $designLink .= '<a href="' . SITE_URL . 'get-image/' . $design . '/' . $filename . '" download="' . $filename . '">' . $filename . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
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
        }
        $fieldValues = [Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at)->format('m-d-Y H:i A'), $order->v_order_id, $order->order_detail->v_design_name, $order->order_detail->v_po_number, $order->order_detail->e_design_type, $order_option['turnaround'][$order->order_detail->v_turnaround], $designLink];

        $siteSettings = \App\Models\SiteSettings::first();
        if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
            $mgClient = $this->getMailgunClient();
            $domain = $this->getMailgunDomain();
            $recipient = $order->customer->v_email;
            $recipient_cc = $order->customer->v_cc_email;
            $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
            $result = $mgClient->messages()->send($domain, array(
                'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                'to' => $recipient,
                'cc' => $recipient_cc,
                'subject' => 'Order confirmation',
                'o:testmode' => $mode,
                'template' => ORDER_CONFIRMATION,
                'v:USERNAME' => $order->customer->v_firstname,
                'v:ORDER_ID' => (string) $order->v_order_id,
                'v:ORDER_NAME' => $order->order_detail->v_design_name,
                'v:IMAGE_LINK' => (string) $generate_url,
                'v:TURNAROUND' => (string) isset($order->order_detail->order_turnaround->text) ? $order->order_detail->order_turnaround->text : '',
                'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                'v:TOTAL_PRICE' => '$' . $order->d_total_price,
                'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
            ));
        }

        $order_detail = Orders::where('id', $order->id)->with(['customer', 'order_status', 'payment_transaction', 'order_detail', 'order_status_history', 'admin_user_time_tracking', 'admin_users_time_tracking', 'designer_files', 'designer' => function ($q) {
                        $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
                    }, 'order_comments' => function ($q) {
                        $q = $q->select('id', 'i_order_id', 'i_customer_id', 'i_adminuser_id', 'v_comments', 'v_edit_comments', 'v_attachments', 'e_page', 'e_read', 'created_at')->orderBy('created_at', 'asc')->with('support:v_firstname,v_lastname');
                    }])->whereHas('order_detail')->first();

        if ($order_detail['request_type'] == 'Embroidery') {
            $orderOptionsCopy = $this->getOrderOption();
        } else if ($order_detail['request_type'] == 'Vectors') {
            $orderOptionsCopy = $this->getVectorOrderOption();
        }
        $order_detail_copy = view('admin.orders.copy_email_order_detail', ['record' => $order_detail, 'orderOptions' => $orderOptionsCopy])->render();
        $mgClient = $this->getMailgunClient();
        $domain = $this->getMailgunDomain();
        $recipient = NEW_ORDER_EMAIL_ID;
        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
        $result = $mgClient->messages()->send($domain, array(
            'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
            'to' => $recipient,
            'subject' => 'New Order - ' . (string) $order_detail->v_order_id,
            'o:testmode' => $mode,
            'template' => PLACE_ORDER_ADMIN,
            'v:CONTENT' => $order_detail_copy,
            'attachment' => (isset($v_email_image) ? $v_email_image : array())
        ));
        if (isset($designs) && !empty($designs)) {
            foreach ($designs as $index => $design) {
                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                    $email_image_name = explode('/', $design);
//                            unlink(storage_path() . '/app/' . end($email_image_name));
                }
            }
        }

        $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
        foreach ($admins as $key => $value) {
            $notificationData = [];
            $notificationData['i_order_id'] = $order->id;
            $notificationData['e_msg_sent_to'] = 'Admin';
            $notificationData['e_rel_type'] = ($order->request_type == 'Embroidery') ? 'Embroidery Order' : 'Vector Order';
            $notificationData['i_user_id'] = $value;
            $notificationData['v_message'] = 'New order placed';

            //$this->saveNotifications($notificationData);

            $this->saveOrderNotifications($notificationData);
        }

        $orderLog = [];
        $orderLog['i_order_id'] = $order->id;
        $orderLog['v_message'] = 'Order placed';
        $orderLog['e_user_type'] = 'Admin';
        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
        // $orderLog['status'] = 'New order';
        $orderLog['show_user_type'] = ['Admin' => 'New order', 'Customer' => 'New order'];
        $orderLog['v_file'] = $order->order_detail->v_design;
        $orderLog['v_file_name'] = (isset($order_logs_file_name) ? json_encode($order_logs_file_name) : null);
        $this->saveOrderLog($orderLog);
    }

    public function sendQuoteMail($order) {
        $hashids = new Hashids();
        if ($order->request_type == 'Embroidery') {
            $order_option = $this->getOrderOption();
            $searchFields = ['[ORDER_DATE]', '[QUOTE_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[DESIGN_TYPE]', '[TURNAROUND]', '[YOUR_DESIGN]'];
        } else if ($order->request_type == 'Vectors') {
            $order_option = $this->getVectorOrderOption();
            $searchFields = ['[ORDER_DATE]', '[QUOTE_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[TURNAROUND]', '[YOUR_DESIGN]'];
        }

        $designs = [];
        if ($order->order_detail->v_design !== null && $order->order_detail->v_design != '') {
            $designs = json_decode($order->order_detail->v_design);
        }

        $order_logs_file_name = [];
        $designLink = '';
        if (isset($designs) && !empty($designs)) {
            foreach ($designs as $index => $design) {
                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                    $cnt = ($index >= 1) ? $index : '';
                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                    $filename = $order->v_order_id . '-' . str_replace(' ', '', $order->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                    $order_logs_file_name[] = $filename;
                    $designLink .= '<a href="' . SITE_URL . 'get-image/' . $design . '/' . $filename . '" download="' . $filename . '">' . $filename . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
                }
            }
        }

        $fieldValues = [Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at)->format('m-d-Y H:i A'), $order->v_order_id, $order->order_detail->v_design_name, $order->order_detail->v_po_number, $order->order_detail->e_design_type, $order_option['turnaround'][$order->order_detail->v_turnaround], $designLink];

// Send to Admin
        $objEmailTemplate = EmailTemplate::find(17)->toArray();
        $strTemplate = $objEmailTemplate['t_email_content'];
        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
        $strTemplate = str_replace('[ADMIN_ORDER_LINK]', ADMIN_URL . 'order/detail/' . $hashids->encode($order->id), $strTemplate);
        $strTemplate = str_replace($searchFields, $fieldValues, $strTemplate);

        $sendEmailData['from'] = CONTACT_EMAIL_ID;
        $sendEmailData['from_name'] = SITE_NAME;
        $sendEmailData['subject'] = $objEmailTemplate['v_template_subject'];

        $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
        $sendEmailData['email'] = NEW_ORDER_EMAIL_ID;
        $sendEmailData['strTemplate'] = $email_body;
        $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
        dispatch($sendEmail);

        $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
        foreach ($admins as $key => $value) {
            $notificationData = [];
            $notificationData['i_order_id'] = $order->id;
            $notificationData['e_msg_sent_to'] = 'Admin';
            $notificationData['e_rel_type'] = ($order->request_type == 'Embroidery') ? 'Embroidery Order' : 'Vector Order';
            $notificationData['i_user_id'] = $value;
            $notificationData['v_message'] = 'New quote request';
            //$this->saveNotifications($notificationData);

            $this->saveOrderNotifications($notificationData);
        }
        $orderLog = [];
        $orderLog['i_order_id'] = $order->id;
        $orderLog['v_message'] = 'Quote requested';
        $orderLog['e_user_type'] = 'Admin';
        $orderLog['user_id'] = auth()->guard('admin')->user()->id;
        $orderLog['show_user_type'] = ['Admin' => 'New quote', 'Customer' => 'Quote requested'];
        // $orderLog['status'] = 'Quote requested';
        $orderLog['v_file'] = $order->order_detail->v_design;
        $orderLog['v_file_name'] = (isset($order_logs_file_name) ? json_encode($order_logs_file_name) : null);
        $this->saveOrderLog($orderLog);
    }

    public function anyDashboardListAjax($customer_id = '', Request $request) {
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        if (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') {
            if ($customer_id == 'edited') {
                $sortColumn = array('v_order_id', 'v_cust_id', '', 'reopen_remark');
            } else if ($customer_id == 'in-process') {
                $sortColumn = array('v_order_id', 'v_cust_id', 'created_at', '');
            } else if ($customer_id == 'ready') {
                $sortColumn = array('v_order_id', 'v_cust_id', 'created_at', 'v_turnaround', 'v_stitch', 'v_application');
            } else if ($customer_id == 'hold') {
                $sortColumn = array('v_order_id', 'v_cust_id', 'created_at', 'v_turnaround', 'v_stitch', 'v_application', 'hold_details');
            } else if ($customer_id == 'rush') {
                $sortColumn = array('v_order_id', 'v_cust_id', 'created_at', 'v_turnaround', 'v_stitch', 'v_application');
            } else {
                $sortColumn = array('v_order_id', 'v_cust_id', 'v_turnaround', 'v_stitch', 'v_application');
            }
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            if ($customer_id == 'new') {
                $sortColumn = array('v_order_id', 'v_turnaround', 'remaining', '');
            } else {
                $sortColumn = array('v_order_id', 'request_type', 'v_turnaround', 'order_detail.v_application', 'created_at');
            }
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Sampling User' || auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
            $sortColumn = array('v_order_id', 'request_type', 'v_turnaround', 'order_detail.v_application', 'created_at');
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
            if ($customer_id == 'edited') {
                $sortColumn = array('v_order_id', 'v_cust_id', '', 'reopen_remark');
            } else {
                $sortColumn = array('v_order_id', 'v_cust_id', 'v_turnaround', 'v_stitch', 'v_application');
            }
            //$sortColumn = array('v_order_id', 'v_cust_id', 'v_turnaround', 'v_stitch', 'v_application');
        }

        $query = new Orders;

        $query = $query->with(['order_status', 'designer' => function ($q) {
                $q = $q->select('id', 'v_username', 'v_admin_id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
            }, 'sampling_user' => function ($q) {
                $q = $q->select('id', 'v_username', 'v_admin_id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as sampling_name'));
            }, 'quality_control' => function ($q) {
                $q = $q->select('id', 'v_username', 'v_admin_id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as qc_name'));
            }]);

        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->leftjoin('order_design_files', 'orders.id', '=', 'order_design_files.i_rel_id')->leftJoin('order_applications', 'order_detail.v_application', '=', 'order_applications.id');

        if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            if ($customer_id == 'completed') {
                $query = $query->join('admin_user_time_tracking', 'orders.id', '=', 'admin_user_time_tracking.order_id');
                $query = $query->where('admin_user_time_tracking.admin_user_id', auth()->guard('admin')->user()->id);
            }
        }

        if ($auth_user->e_user_type == 'Admin') {
            $query = $query->with(['payment_transaction' => function ($q) {
                    $q = $q->where('v_transaction_status', 'Approved');
                }]);
        }

        $query = $query->where('orders.is_archived', '0');
        if (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') {
            if (isset($customer_id) && $customer_id != '') {
                if ($customer_id == 'new' || $customer_id == 'paid') {
                    $status = OrderStatus::where('v_status', 'LIKE', '%' . ucfirst($customer_id) . '%')->first();
                    if (isset($status) && !empty($status)) {
                        $query = $query->where('i_order_status_id', $status->id);
                        $query = $query->where('is_delete', '0');
                        $query = $query->where('orders.is_on_hold', '0');
                    }
                } elseif ($customer_id == 'ready') {
                    $query = $query->where('i_order_status_id', 8);
                    $query = $query->orWhere(function ($q1) {
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->where('i_order_status_id', 7)->where('is_paid_order_reopend', 2)->whereNotNull('order_design_files.v_designer_file');
                    });
                    $query = $query->where('is_delete', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                } elseif ($customer_id == 'in-process') {
                    $query = $query->where(function ($q1) {
                        $q1->whereNull('d_reopen_date')->whereNull('reopen_remark');
                        $q1->whereIn('i_order_status_id', [2, 3, 4, 5, 10, 11, 13, 14]);
                        $q1->where('e_request_type', 'Place Order');
                        $q1->where('is_delete', '0');
                        $q1->where('orders.is_on_hold', '0');
                        $q1->where('orders.is_archived', '0');
                    });
                    $resultIds = OrderDetail::whereNull('quotation_images')->orderBy('id', 'desc')->pluck('i_order_id')->all();
                    $query = $query->orWhere(function ($q1) use ($resultIds) {
                        $q1->whereNotNull('i_designer_id');
                        $q1->whereNull('d_reopen_date')->whereNull('reopen_remark');
                        $q1->whereIn('i_order_status_id', ['5', '1']);
                        $q1->whereIn('orders.id', $resultIds);
                        $q1->where('e_request_type', 'Get A Quote');
                        $q1->where('is_delete', '0');
                        $q1->where('orders.is_on_hold', '0');
                        $q1->where('orders.is_archived', '0');
                    });

                    $query = $query->where('is_delete', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                } elseif ($customer_id == 'canceled') {
                    $query = $query->where('orders.is_delete', '1');
                    $query = $query->where('orders.is_on_hold', '0');
                } elseif ($customer_id == 'hold') {
                    $query = $query->where('orders.is_on_hold', '1');
                    $query = $query->where('is_delete', '0');
                } elseif ($customer_id == 'edited') {
                    $query = $query->Where(function ($q1) {
//                        ->where('d_reopen_date', '!=', '')
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->where('i_order_status_id', 5);
                    });
                    $query = $query->orWhere(function ($q1) {
//                        ->where('d_reopen_date', '!=', '')
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                    });
                    $query = $query->where('is_delete', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                } elseif ($customer_id == 'rush') {
//                            $query = $query->join('order_turnaround', 'order_turnaround.id', '=', 'order_detail.v_turnaround');
//                            $query = $query->whereRaw("order_detail.v_turnaround like 'Rush%'");
                    $query = $query->whereIn('i_order_status_id', [1, 2, 3, 4, 5, 10, 11, 13, 14]);
                    $query = $query->where('order_detail.v_turnaround', '1');
                    $query = $query->where('orders.is_on_hold', '0');
                    $query = $query->where('is_delete', '0');
                } else {
                    $query = $query->where('i_customer_id', $customer_id);
                    $query = $query->where('is_delete', '0');
                    $query = $query->where('orders.is_on_hold', '0');
                }
            } else {
                $query = $query->where('is_delete', '0');
                $query = $query->where('orders.is_on_hold', '0');
            }
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            if (isset($customer_id) && $customer_id != '') {
                if ($customer_id == 'new') {
                    $order_ids = Orders::where(['i_designer_id' => auth()->guard('admin')->user()->id, 'i_order_status_id' => 5, 'is_delete' => '0'])->pluck('id')->all();
                    $Inorder_ids = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->whereNull('upload_time')->whereNotNull('download_time')->pluck('order_id', 'id')->all();
                    $order_ids = array_diff($order_ids, $Inorder_ids);
                    $query_diff = Orders::Where(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->where('i_order_status_id', 5);
                            });
                    $Inorder_ids = $query_diff->orWhere(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                            })->pluck('id')->all();
                    $order_ids = array_diff($order_ids, $Inorder_ids);
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
                    $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
                                $q1->whereNull('upload_time');
                                $q1->orWhereNull('v_file');
                            })->pluck('order_id', 'id')->all();
                    $resultIds = array_diff($order_ids, $Inorder_ids);
                    $query = $query->whereIn('orders.id', $resultIds);
                } elseif ($customer_id == 'in-process') {
                    //$order_ids = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_reopen' => 0, 'is_rework' => 0])->whereNull('upload_time')->whereNotNull('download_time')->pluck('order_id', 'id')->all();
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
                    $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
                                $q1->whereNull('upload_time');
                                $q1->orwhereNull('v_file');
                            })->get()->pluck('order_id', 'id');
                    $query = $query->whereIn('orders.id', $order_ids);
                } elseif ($customer_id == 'completed') {
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');

                    $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNotNull('upload_time')->get()->pluck('order_id', 'id')->toArray();

                    /* $query_diff = Orders::Where(function($q1) {
                      $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                      $q1->where('i_order_status_id', 5);
                      });
                      $Inorder_ids = $query_diff->orWhere(function($q1) {
                      $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                      $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                      })->pluck('id')->all(); */

                    //$resultIds = array_diff($order_ids, $Inorder_ids);
                    // $Inorder_ids = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_reopen' => 0, 'is_rework' => 0])->whereNotNull('download_time')->whereNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
                    // $resultIds = array_diff($order_ids, $Inorder_ids);

                    $query_diff = Orders::Where(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->where('i_order_status_id', 5);
                                $q1->whereNotNull('i_designer_id')->where('i_designer_id', auth()->guard('admin')->user()->id);
                            });

                    $Inorder_ids = $query_diff->orWhere(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                                $q1->whereNotNull('i_designer_id')->where('i_designer_id', auth()->guard('admin')->user()->id);
                            })->pluck('id')->all();

                    /* $Inorder_ids = $query_diff->where(function($q1) {
                      $q1->whereNotNull('i_designer_id')->where('i_designer_id', auth()->guard('admin')->user()->id);
                      })->pluck('id')->all(); */

                    //pr($order_ids);
                    //pr($Inorder_ids, 1);
                    $newOrderIds = Orders::where(['i_designer_id' => auth()->guard('admin')->user()->id, 'i_order_status_id' => 5, 'is_delete' => '0'])->pluck('id')->all();
                    $order_ids = array_diff($order_ids, $newOrderIds);
                    // $resultIds = array_diff($order_ids, $Inorder_ids);
                    $order_ids = array_diff($order_ids, $Inorder_ids);
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
                    $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
                                $q1->whereNull('upload_time');
                                $q1->orWhereNull('v_file');
                            })->pluck('order_id', 'id')->all();
                    $resultIds = array_diff($order_ids, $Inorder_ids);

                    $query = $query->whereIn('orders.id', $resultIds);
                } elseif ($customer_id == 'edited') {
                    $query_diff = Orders::Where(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->where('i_order_status_id', 5);
                            });
                    $order_ids = $query_diff->orWhere(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                            })->pluck('id')->all();
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
                    $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
                    // $order_ids = array_diff($order_ids, $Inorder_ids);
                    // $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_reopen' => 0, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
                    // $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNotNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
                    $order_ids = array_diff($order_ids, $Inorder_ids);
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
                    $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
                                $q1->whereNull('upload_time');
                                $q1->orWhereNull('v_file');
                            })->pluck('order_id', 'id')->all();
                    $resultIds = array_diff($order_ids, $Inorder_ids);
                    $query = $query->whereIn('orders.id', $resultIds);

                    //$query = $query->whereIn('orders.id', $order_ids);
                }
                $query = $query->where('is_delete', '0');
            }
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
            if (isset($customer_id) && $customer_id != '') {
                if ($customer_id == 'new') {
                    $order_ids = Orders::where(['orders.is_sewout' => 1])->where(['is_delete' => '0'])->whereIn('i_order_status_id', [10])->pluck('id')->all();
                    $Inorder_ids = AdminUserTimeTracking::where('admin_user_id', auth()->guard('admin')->user()->id)->whereNull('upload_time')->whereNotNull('download_time')->get()->pluck('order_id', 'id')->toArray();
                    $order_ids = array_diff($order_ids, $Inorder_ids);
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
                    $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNotNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
                    $order_ids = array_diff($order_ids, $Inorder_ids);
                    $query_diff = Orders::Where(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->where('i_order_status_id', 13);
                            });
                    $query_diff = $query_diff->orWhere(function ($q1) {
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->where('i_order_status_id', 5);
                    });
                    $Inorder_ids = $query_diff->orWhere(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                            })->pluck('id')->all();
                    $resultIds = array_diff($order_ids, $Inorder_ids);
                    $query = $query->whereIn('orders.id', $resultIds);
                } elseif ($customer_id == 'in-process') {
                    //$order_ids = AdminUserTimeTracking::where('admin_user_id', auth()->guard('admin')->user()->id)->whereNull('upload_time')->whereNotNull('download_time')->get()->pluck('order_id', 'id');
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
                    $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNull('upload_time')->get()->pluck('order_id', 'id');
                    $query = $query->whereIn('orders.id', $order_ids);
                } elseif ($customer_id == 'completed') {
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
                    $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNotNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
                    //$order_ids = AdminUserTimeTracking::where('admin_user_id', auth()->guard('admin')->user()->id)->whereNotNull('upload_time')->whereNotNull('download_time')->get()->pluck('order_id', 'id');
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
                    $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
                    $resultIds = array_diff($order_ids, $Inorder_ids);
                    $query = $query->whereIn('orders.id', $resultIds);
                    $query = $query->whereIn('i_order_status_id', [6, 7, 8, 10, 11]);
                    // $query = $query->Where(function($q1) {
                    //     $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                    //     $q1->whereNotNull('order_design_files.v_designer_sample_file');
                    // });
                } elseif ($customer_id == 'edited') {
                    $query = $query->Where(function ($q1) {
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->where('i_order_status_id', 13);
                    });
                    $query = $query->orWhere(function ($q1) {
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->where('i_order_status_id', 5);
                    });
                    $query = $query->orWhere(function ($q1) {
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->whereIn('is_paid_order_reopend', [1, 3])->where('i_order_status_id', 7);
                    });
                    $query = $query->whereNotNull('i_designer_id');
                    $query = $query->Where(function ($q1) {
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->where('is_reopen_sewout', 1);
                    });
                }
                $query = $query->where('is_delete', '0');
            }
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
            if (isset($customer_id) && $customer_id != '') {
                if ($customer_id == 'new') {
                    $query = $query->where(['orders.is_sewout' => '0', 'i_order_status_id' => 10]);
                    $query = $query->orWhere(function ($q1) {
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->whereIn('is_paid_order_reopend', [3])->where('i_order_status_id', 7);
                        $q1->Where('orders.is_sewout', 0);
                    });
                } elseif ($customer_id == 'pending') {
                    $query = $query->where(['orders.is_sewout' => '1'])->whereIn('i_order_status_id', [10, 13, 14]);
                    $query = $query->orWhere(function ($q1) {
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->whereIn('is_paid_order_reopend', [3])->where('i_order_status_id', 7);
                        $q1->Where('orders.is_sewout', 1);
                    });
                } elseif ($customer_id == 'completed') {
                    $query = $query->whereIn('i_order_status_id', [5, 6, 7, 8, 11]);
                    $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
                    $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNotNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
                    $query1 = Orders::where(['orders.is_sewout' => '0', 'i_order_status_id' => 10]);
                    $Inorder_ids = $query1->orWhere(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->whereIn('is_paid_order_reopend', [3])->where('i_order_status_id', 7);
                                $q1->Where('orders.is_sewout', 0);
                            })->pluck('id')->all();
                    $order_ids = array_diff($order_ids, $Inorder_ids);
                    $query1 = Orders::where(['orders.is_sewout' => 1])->whereIn('i_order_status_id', [10, 13, 14]);
                    $Inorder_ids = $query1->orWhere(function ($q1) {
                                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                                $q1->whereIn('is_paid_order_reopend', [3])->where('i_order_status_id', 7);
                                $q1->Where('orders.is_sewout', 1);
                            })->pluck('id')->all();
                    $resultIds = array_diff($order_ids, $Inorder_ids);

                    $query = $query->whereIn('orders.id', $resultIds);
                }
                $query = $query->where('is_delete', '0');
            }
        }

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            if (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') {
                $query = $query->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('customers.v_cust_id', $data['search']['value'])->orWhere('orders.v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.request_type', 'LIKE', '%' . $data['search']['value'] . '%');
            } else {
                $query = $query->where('orders.v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.request_type', 'LIKE', '%' . $data['search']['value'] . '%');
            }
        }

        if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            /* if ($customer_id != 'completed') {
              $query = $query->where('i_designer_id', auth()->guard('admin')->user()->id);
              } */
            /* $query = $query->where('e_request_type', 'Place Order')->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_designer_id', 'i_order_status_id', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type','order_applications.name as order_application_name', 'orders.reopen_remark','orders.order_as', DB::raw('group_concat(order_design_files.v_designer_digitized_file) as v_designer_digitized_file'), DB::raw('group_concat(order_design_files.v_designer_digitized_filename) as v_designer_digitized_filename'), DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'), DB::raw('group_concat(order_design_files.v_designer_sample_file_name) as v_designer_sample_filename'), DB::raw('group_concat(admin_user_time_tracking.v_file_name) as v_filename'), DB::raw('group_concat(admin_user_time_tracking.v_file) as v_file')); */

            if ($customer_id == 'completed') {
                $query = $query->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_designer_id', 'i_order_status_id', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'orders.e_request_type', 'order_applications.name as order_application_name', 'orders.reopen_remark', 'orders.order_as', DB::raw('group_concat(order_design_files.v_designer_digitized_file) as v_designer_digitized_file'), DB::raw('group_concat(order_design_files.v_designer_digitized_filename) as v_designer_digitized_filename'), DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'), DB::raw('group_concat(order_design_files.v_designer_sample_file_name) as v_designer_sample_filename'), DB::raw('group_concat(admin_user_time_tracking.v_file_name) as v_filename'), DB::raw('group_concat(admin_user_time_tracking.v_file) as v_file'), 'orders.is_on_hold');
            } else {
                $query = $query->where('i_designer_id', auth()->guard('admin')->user()->id);
                $query = $query->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_designer_id', 'i_order_status_id', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'orders.e_request_type', 'order_applications.name as order_application_name', 'orders.reopen_remark', 'orders.order_as', DB::raw('group_concat(order_design_files.v_designer_digitized_file) as v_designer_digitized_file'), DB::raw('group_concat(order_design_files.v_designer_digitized_filename) as v_designer_digitized_filename'), DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'), DB::raw('group_concat(order_design_files.v_designer_sample_file_name) as v_designer_sample_filename'), DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR)) as v_turnaround_hours"), 'orders.is_on_hold', 'orders.hold_details');
            }
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
            $query = $query->where('qc_id', auth()->guard('admin')->user()->id);
            $query = $query->where('e_request_type', 'Place Order')->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_designer_id', 'i_order_status_id', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'order_applications.name as order_application_name', 'orders.order_as', DB::raw('group_concat(order_design_files.v_designer_digitized_file) as v_designer_digitized_file'), DB::raw('group_concat(order_design_files.v_designer_digitized_filename) as v_designer_digitized_filename'), DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'), DB::raw('group_concat(order_design_files.v_designer_sample_file_name) as v_designer_sample_filename'));
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
            $query = $query->where(['orders.is_sewout' => 1]);
            $query = $query->where('e_request_type', 'Place Order')->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_designer_id', 'i_order_status_id', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'order_applications.name as order_application_name', 'orders.order_as', DB::raw('group_concat(order_design_files.v_designer_digitized_file) as v_designer_digitized_file'), DB::raw('group_concat(order_design_files.v_designer_digitized_filename) as v_designer_digitized_filename'), DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'), DB::raw('group_concat(order_design_files.v_designer_sample_file_name) as v_designer_sample_filename'));
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') {
            if (isset($customer_id) && $customer_id != '' && $customer_id == 'in-process') {
                $query = $query->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'e_request_type', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'is_edited', 'order_applications.name as order_application_name', 'd_reopen_date', 'd_additional_cost', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id', 'is_delete', 'orders.request_type', 'orders.d_discount_amount', 'customers.v_company_name', 'orders.order_as', DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'), DB::raw('group_concat(order_design_files.v_designer_sample_file_name) as v_designer_sample_filename'), 'orders.is_on_hold', 'orders.sampling_user_id', 'orders.qc_id', DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR)) AS total_remaining_time"));
            } else {
                $query = $query->where('e_request_type', 'Place Order')->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.reopen_remark', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'is_edited', 'order_applications.name as order_application_name', 'd_reopen_date', 'd_additional_cost', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id', 'is_delete', 'orders.request_type', 'orders.d_discount_amount', 'customers.v_company_name', 'orders.order_as', DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'), DB::raw('group_concat(order_design_files.v_designer_sample_file_name) as v_designer_sample_filename'), 'orders.is_on_hold', 'orders.hold_details', DB::raw("(DATE_ADD(orders.created_at, INTERVAL (CASE WHEN (v_turnaround = '1') THEN '8' WHEN (v_turnaround = '2') THEN '24' WHEN (v_turnaround = '3') THEN '48' END) HOUR)) AS total_remaining_time"));
            }
        } else {
            $query = $query->where('e_request_type', 'Place Order')->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'is_edited', 'order_applications.name as order_application_name', 'd_reopen_date', 'd_additional_cost', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id', 'is_delete', 'orders.request_type', 'orders.d_discount_amount', 'customers.v_company_name', 'orders.order_as', DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'), DB::raw('group_concat(order_design_files.v_designer_sample_file_name) as v_designer_sample_filename'), 'orders.is_on_hold');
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
            if ($order_field == 'remaining') {
                // $query = $query->orderByRaw('((TIMESTAMPDIFF(HOUR,current_timestamp(),orders.created_at)) + (v_turnaround * 8)) '. $sort_order);
                // $query = $query->orderByRaw('DATE_ADD(orders.created_at, INTERVAL v_turnaround_hours HOUR) '. $sort_order);
                $query = $query->orderBy('v_turnaround_hours', $sort_order);
            } else {
                $query = $query->orderBy($order_field, $sort_order);
            }
        } else {
            if (auth()->guard('admin')->user()->e_user_type == 'Admin' && isset($customer_id) && $customer_id != '' && ($customer_id == 'new' || $customer_id == 'in-process' || $customer_id == 'edited' || $customer_id == 'ready' )) {
                $query = $query->orderBy('total_remaining_time', 'asc');
            } else {
                $query = $query->orderBy('orders.updated_at', 'desc');
                $query = $query->orderBy('order_detail.updated_at', 'desc');
            }
        }
        $query = $query->groupBy('orders.id');
        $records = $query->paginate($rec_per_page);
        $records = $records->toArray();

        $recordsData = array();
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            if ($customer_id == 'new') {
                Orders::join('order_dashboard_notifications', 'orders.id', '=', 'order_dashboard_notifications.i_order_id')->where('e_request_type', 'Place Order')->whereHas('order_detail')->where('i_order_status_id', 1)->where('is_delete', '0')->where('order_dashboard_notifications.i_user_id', auth()->guard('admin')->user()->id)->where('order_dashboard_notifications.e_read', '0')->update(['order_dashboard_notifications.e_read' => '1']);
            } elseif ($customer_id == 'edited') {
                Orders::join('order_dashboard_notifications', 'orders.id', '=', 'order_dashboard_notifications.i_order_id')->where('e_request_type', 'Place Order')->whereHas('order_detail')->Where(function ($q1) {
//                        ->where('d_reopen_date', '!=', '')
                    $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                    $q1->where('i_order_status_id', 5);
                })->orWhere(function ($q1) {
                    //                        ->where('d_reopen_date', '!=', '')
                    $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                    $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                })->where('is_delete', '0')->where('order_dashboard_notifications.i_user_id', auth()->guard('admin')->user()->id)->where('order_dashboard_notifications.e_read', '0')->update(['order_dashboard_notifications.e_read' => '1']);
            }
            $recordsData = $this->getListForAdminDashboard($records, $customer_id);
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            $recordsData = $this->getListForDesignerDashboard($records, $customer_id);
            $recordsCount = $this->getDesignerDashboardCount();
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
            $recordsData = $this->getListForSamplingUserDashboard($records, $customer_id);
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
            $recordsData = $this->getListForQualityControlDashboard($records, $customer_id);
        } elseif (auth()->guard('admin')->user()->e_user_type == 'Support') {
            $recordsData = $this->getListForAdminDashboard($records, $customer_id);
        }
        $return_data['data'] = $recordsData;
        $return_data['recordsTotal'] = $records['total'];
        $return_data['recordsFiltered'] = $records['total'];
        $return_data['recordsCount'] = (isset($recordsCount)) ? $recordsCount : array();
        return $return_data;
    }

    public function getListForAdminDashboard($records, $customer_id = '') {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $VectorOrderOption = $this->getVectorOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            if (isset($customer_id) && $customer_id != '') {
                if ($customer_id == 'in-process' && $val['e_request_type'] == 'Get A Quote') {
                    $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                } else {
                    $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                }

                $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span>';
                if ($customer_id == 'in-process' || $customer_id == 'ready' || $customer_id == 'hold' || $customer_id == 'rush') {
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
                    $remainingTime = '';
                    if ($createdAt > $currentDate) {
                        $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                        $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                        $Time = 'remain';
                    } else if ($createdAt <= $currentDate) {
                        $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                        $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                        $Time = 'delayed';
                    }
                    $remainingTime = $this->TimeToWords($remainingTime, $Time);
                    $recordsData[$key][$index++] = $remainingTime;
                }
                if ($customer_id == 'in-process') {
                    $UserStatus = '';
                    // Designer In-Process
                    $designer_tracking = AdminUserTimeTracking::where(['admin_user_id' => $val['i_designer_id'], 'admin_user_role' => 'Designer', 'order_id' => $val['order_id']])->whereNotNull('download_time')->orderBy('created_at', 'DESC')->Where(function ($q1) {
                                $q1->whereNull('upload_time');
                                $q1->whereNull('v_file');
                            })->first();

                    $designer_start = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => $val['i_designer_id'], 'admin_user_role' => 'Designer', 'order_id' => $val['order_id']])->select('id')->first();
                    if ($designer_start) {
                        $designer_start_tracking = AdminUserTimeTracking::where('id', $designer_start->id)->whereNotNull('download_time')->Where(function ($q1) {
                                    $q1->whereNull('upload_time');
                                    $q1->orwhereNull('v_file');
                                })->first();
                    }
                    // Sampling In-Process
                    $sampling_tracking = AdminUserTimeTracking::where(['admin_user_id' => $val['sampling_user_id'], 'admin_user_role' => 'Sampling User', 'order_id' => $val['order_id']])->whereNotNull('download_time')->orderBy('created_at', 'DESC')->Where(function ($q1) {
                                $q1->whereNull('upload_time');
                                $q1->whereNull('v_file');
                            })->first();
                    $sampling_start = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => $val['sampling_user_id'], 'admin_user_role' => 'Sampling User', 'order_id' => $val['order_id']])->select('id')->first();
                    if ($sampling_start) {
                        $sampling_start_tracking = AdminUserTimeTracking::where('id', $sampling_start->id)->whereNotNull('download_time')->Where(function ($q1) {
                                    $q1->whereNull('upload_time');
                                    $q1->orwhereNull('v_file');
                                })->first();
                    }
                    // QC In-Process
                    $QC_tracking = AdminUserTimeTracking::where(['admin_user_id' => $val['qc_id'], 'admin_user_role' => 'Quality Control', 'order_id' => $val['order_id']])->whereNotNull('download_time')->orderBy('created_at', 'DESC')->Where(function ($q1) {
                                $q1->whereNull('upload_time');
                                $q1->whereNull('v_file');
                            })->first();
                    $qc_start = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => $val['qc_id'], 'admin_user_role' => 'Quality Control', 'order_id' => $val['order_id']])->select('id')->first();
                    if ($qc_start) {
                        $QC_start_tracking = AdminUserTimeTracking::where('id', $qc_start->id)->whereNotNull('download_time')->Where(function ($q1) {
                                    $q1->whereNull('upload_time');
                                    $q1->orwhereNull('v_file');
                                })->first();
                    }
                    if (isset($designer_start_tracking) && $designer_start_tracking) {
                        if ($val['i_designer_id'] != '' && isset($val['designer']) && !empty($val['designer'])) {
                            $UserStatus .= '<span class="">' . $val['designer']['manager_name'] . '</span><br/>';
                        }
                    } elseif (isset($sampling_start_tracking) && $sampling_start_tracking) {
                        if ($val['sampling_user_id'] != '' && isset($val['sampling_user']) && !empty($val['sampling_user'])) {
                            $UserStatus .= '<span class="">' . $val['quality_control']['sampling_name'] . '</span><br/>';
                        }
                    } elseif (isset($QC_start_tracking) && $QC_start_tracking) {
                        if ($val['qc_id'] != '' && isset($val['quality_control']) && !empty($val['quality_control'])) {
                            $UserStatus .= '<span class="">' . $val['quality_control']['qc_name'] . '</span><br/>';
                        }
                    }
                    if ($UserStatus == '') {
                        if ($val['qc_id'] != '' && $val['i_order_status_id'] == 10 && isset($val['quality_control']) && !empty($val['quality_control'])) {
                            $UserStatus .= '<span class="">' . $val['quality_control']['qc_name'] . '</span><br/>';
                        } elseif ($val['sampling_user_id'] != '' && $val['i_order_status_id'] == 13 && isset($val['sampling_user']) && !empty($val['sampling_user'])) {
                            $UserStatus .= '<span class="">' . $val['quality_control']['sampling_name'] . '</span><br/>';
                        } elseif ($val['i_designer_id'] != '' && isset($val['designer']) && !empty($val['designer'])) {
                            $UserStatus .= '<span class="">' . $val['designer']['manager_name'] . '</span><br/>';
                        }
                    }
                    if ($designer_tracking) {
                        $UserStatus .= '(currently working)';
                    } elseif ($sampling_tracking) {
                        $UserStatus .= '(currently working)';
                    } elseif ($QC_tracking) {
                        $UserStatus .= '(currently working)';
                    }
                    $recordsData[$key][$index++] = $UserStatus;
                } else {
                    if ($customer_id != 'edited') {
                        $turnaround = '';
                        if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                            if ($val['v_turnaround'] == '1') {
                                $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                            } else if ($val['v_turnaround'] == '2') {
                                $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                            } else {
                                $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                            }
                        }
                        $recordsData[$key][$index++] = $turnaround;
                    }
                }

                if ($customer_id == 'edited') {
                    $files_html = '';
                    $designs = [];
                    $Sample_files = [];
                    if ($val['v_designer_sample_file'] !== null && $val['v_designer_sample_file'] != '') {
                        $designs = explode(',', $val['v_designer_sample_file']);
                        $designNames = explode(',', $val['v_designer_sample_filename']);
                        if (count($designs) <= 1) {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = str_replace(['["', '"]'], '', $designNames[0]);
                        } else {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = last($designNames);
                            $designName = str_replace(['["', '"]'], '', $designName);
                        }
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                            if (in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png'])):
                                $files_html = '<a href="' . $generate_url . '" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' . $generate_url . '" style="width: 50px;margin-right: 5px;"/></a>';
                            else:
                                $files_html = '<span class="mr-2"><a href="' . SITE_URL . 'get-image/' . $design . '/' . $designName . '" download="' . $designName . '">' . $designName . '</a></span>';
                            endif;
                        }
                    }
                    $files_html .= '<td>';
                    $recordsData[$key][$index++] = $files_html;
                    $recordsData[$key][$index++] = $val['reopen_remark'];
                } else {
                    if ($customer_id != 'in-process') {
                        $recordsData[$key][$index++] = (isset($orderOptions['stitch'][$val['v_stitch']]) ? $orderOptions['stitch'][$val['v_stitch']] : (isset($VectorOrderOption['format'][$val['v_format']]) ? $VectorOrderOption['format'][$val['v_format']] : '-'));
                        if ($val['request_type'] == 'Embroidery') {
                            $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
                        } else if ($val['request_type'] == 'Vectors') {
                            $application = '<span class="badge outline-badge-dark">Vector Art</span>';
                        }
                        $recordsData[$key][$index++] = $application;
                    }
                }
                if ($customer_id == 'hold') {
                    $recordsData[$key][$index++] = $val['hold_details'];
                }
                $action = '';
                if ($val['is_delete'] == '0') {
                    $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                    if ($customer_id == 'new' && $val['i_designer_id'] == null && ($val['i_order_status_id'] == 1 || $val['i_order_status_id'] == 5) && $val['d_reopen_date'] == null && $val['is_on_hold'] == '0') {
                        $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 on_hold_btn" data-id="' . $hashids->encode($val['order_id']) . '" href="#" title="Hold"><i class="fa fa-eye"></i> Hold </a>';
                    }
                    if ($customer_id == 'in-process' && $val['is_on_hold'] == '0') {
                        $designer_tracking = AdminUserTimeTracking::where(['admin_user_id' => $val['i_designer_id'], 'admin_user_role' => 'Designer', 'order_id' => $val['order_id']])->whereNotNull('download_time')->orderBy('created_at', 'DESC')->Where(function ($q1) {
                                    $q1->whereNull('upload_time');
                                    $q1->orwhereNull('v_file');
                                })->first();
                        if (!$designer_tracking) {
                            $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 on_hold_btn" data-id="' . $hashids->encode($val['order_id']) . '" href="#" title="Hold"><i class="fa fa-eye"></i> Hold </a>';
                        }
                    }
                    if ($customer_id == 'hold' && $val['is_on_hold'] == '1') {
                        $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 on_unhold_btn" data-href="' . ADMIN_URL . 'order/put_on_unhold/' . $hashids->encode($val['order_id']) . '" title="Resume"><i class="fa fa-undo"></i> Resume </a>';
                    }
                }
                $recordsData[$key][$index++] = $action;
            }
        }
        return $recordsData;
    }

    public function getListForDesignerDashboard($records, $customer_id = '') {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            if (isset($customer_id) && $customer_id != '') {
                if ($val['e_request_type'] == 'Place Order') {
                    $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                } else {
                    $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                }
                if ($customer_id == 'edited') {
                    $files_html = '';
                    $designs = [];
                    if ($val['v_designer_sample_file'] !== null && $val['v_designer_sample_file'] != '') {
                        $designs = explode(',', $val['v_designer_sample_file']);
                        $designNames = explode(',', $val['v_designer_sample_filename']);
                        if (count($designs) <= 1) {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = str_replace(['["', '"]'], '', $designNames[0]);
                        } else {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = last($designNames);
                        }
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                            if (in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png'])):
                                $files_html = '<a href="' . $generate_url . '" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' . $generate_url . '" style="width: 50px;margin-right: 5px;"/></a>';
                            else:
                                $files_html = '<span class="mr-2"><a href="' . SITE_URL . 'get-image/' . $design . '/' . $designName . '" download="' . $designName . '">' . $designName . '</a></span>';
                            endif;
                        }
                    }
                    $files_html .= '<td>';
                    $recordsData[$key][$index++] = $files_html;

                    $recordsData[$key][$index++] = $val['reopen_remark'];
                    $totalDuration = AdminUserTimeTracking::where(['order_id' => $val['order_id']])->join('administrator', 'admin_user_time_tracking.admin_user_id', '=', 'administrator.id')->where('admin_user_role', auth()->guard('admin')->user()->e_user_type)->where('admin_user_id', auth()->guard('admin')->user()->id)->whereNotNull('admin_user_time_tracking.upload_time')->select('v_firstname', 'v_lastname', 'e_user_type', 'admin_user_id', DB::raw("SEC_TO_TIME(SUM( TIME_TO_SEC( TIMEDIFF(upload_time,download_time)))) as timesum"))->groupBy('admin_user_id')->first();
                    if (!empty($totalDuration)) {
                        $recordsData[$key][$index++] = $totalDuration->timesum;
                    } else {
                        $recordsData[$key][$index++] = '';
                    }
                } elseif ($customer_id == 'completed') {
                    $files_html = '';
                    $designs = [];
                    if ($val['v_file'] !== null && $val['v_file'] != '') {
                        $designs = explode(',', $val['v_file']);
                        $Digitizer_file_Names = explode(',', $val['v_filename']);
                        if (count($designs) <= 1) {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $Digitizer_file_Name = str_replace(['["', '"]'], '', $Digitizer_file_Names[0]);
                        } else {
                            $design = str_replace(['["', '"]', '"'], '', last($designs));
                            $design = str_replace('\/', '/', $design);
                            //$design = last($designs);
                            $Digitizer_file_Name = last($Digitizer_file_Names);
                        }
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                            if (in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png'])):
                                $files_html = '<a href="' . $generate_url . '" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' . $generate_url . '" style="width: 50px;margin-right: 5px;"/></a>';
                            else:
                                $files_html = '<span class="mr-2"><a href="' . SITE_URL . 'get-image/' . $design . '/' . $Digitizer_file_Name . '" download="' . $Digitizer_file_Name . '">' . $Digitizer_file_Name . '</a></span>';
                            endif;
                        }
                    }
                    $files_html .= '<td>';
                    $recordsData[$key][$index++] = $files_html;
                    $totalDuration = AdminUserTimeTracking::where(['order_id' => $val['order_id']])->join('administrator', 'admin_user_time_tracking.admin_user_id', '=', 'administrator.id')->where('admin_user_role', auth()->guard('admin')->user()->e_user_type)->where('admin_user_id', auth()->guard('admin')->user()->id)->whereNotNull('admin_user_time_tracking.upload_time')->select('v_firstname', 'v_lastname', 'e_user_type', 'admin_user_id', DB::raw("SEC_TO_TIME(SUM( TIME_TO_SEC( TIMEDIFF(upload_time,download_time)))) as timesum"))->groupBy('admin_user_id')->first();
                    if (!empty($totalDuration)) {
                        $recordsData[$key][$index++] = $totalDuration->timesum;
                    } else {
                        $recordsData[$key][$index++] = '';
                    }
                } elseif ($customer_id == 'in-process') {
                    $turnaround = '';
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
                    $recordsData[$key][$index++] = $turnaround;

                    $totalDuration = AdminUserTimeTracking::where(['order_id' => $val['order_id']])->join('administrator', 'admin_user_time_tracking.admin_user_id', '=', 'administrator.id')->where('admin_user_role', auth()->guard('admin')->user()->e_user_type)->where('admin_user_id', auth()->guard('admin')->user()->id)->whereNotNull('admin_user_time_tracking.upload_time')->select('v_firstname', 'v_lastname', 'e_user_type', 'admin_user_id', DB::raw("SEC_TO_TIME(SUM( TIME_TO_SEC( TIMEDIFF(upload_time,download_time)))) as timesum"))->groupBy('admin_user_id')->first();
                    if (!empty($totalDuration)) {
                        $recordsData[$key][$index++] = $totalDuration->timesum;
                    } else {
                        $recordsData[$key][$index++] = '';
                    }
                    $isPaused = AdminUserTimeTracking::where(['order_id' => $val['order_id']])->join('administrator', 'admin_user_time_tracking.admin_user_id', '=', 'administrator.id')->where('admin_user_role', auth()->guard('admin')->user()->e_user_type)->where('admin_user_id', auth()->guard('admin')->user()->id)->orderBy('admin_user_time_tracking.id', 'desc')->first();

                    if (isset($isPaused->upload_time) && $isPaused->upload_time != null) {
                        $extra_attr = $class = '';
                        $alreadyDownloaded = 0;
                        $alreadyDownloadedOrder = array();

                        $alreadyDownloaded = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->whereNull('upload_time')->where('order_id', '!=', $val['order_id'])->count();
                        if ($alreadyDownloaded > 0) {
                            $alreadyDownloadedOrder = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->whereNull('upload_time')->where('order_id', '!=', $val['order_id'])->join('orders', 'orders.id', '=', 'admin_user_time_tracking.order_id')->select('orders.v_order_id', 'orders.id as stop_order_id')->first();
                        }
                        if (isset($alreadyDownloaded) && $alreadyDownloaded > 0) {
                            $class = 'alreadyDownloaded';
                            $extra_attr = ' data-old=' . $alreadyDownloadedOrder->v_order_id . ' data-stop=' . $hashids->encode($alreadyDownloadedOrder->stop_order_id);
                        }
                        $recordsData[$key][$index++] = '<span class="badge outline-badge-primary">Paused</span><a class="btn btn-outline-primary btn-sm ml-2 edit start_work float-right ' . $class . '" data-id="' . $hashids->encode($val['order_id']) . '" data-new="' . $val['v_order_id'] . '" ' . $extra_attr . '>Start Work</a>';
                    } else {
                        $recordsData[$key][$index++] = '<span class="badge outline-badge-danger">In-Progress</span><a class="btn btn-outline-primary btn-sm ml-2 edit stop_work float-right" data-id="' . $hashids->encode($val['order_id']) . '" data-new="' . $val['v_order_id'] . '">Stop Work</a>';
                    }

//                            $recordsData[$key][$index++] = '<span class="badge outline-badge-danger mr-2">In-Progress</span>';
                } elseif ($customer_id == 'new') {
                    $turnaround = '';
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
                    $recordsData[$key][$index++] = $turnaround;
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

                    $remainingTime = '';
                    if ($createdAt > $currentDate) {
                        $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                        $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                        $Time = 'remain';
                    } else if ($createdAt <= $currentDate) {
                        $createdAt = Carbon::createFromTimeStamp(strtotime($val['order_created_at']))->addHours($needTime);
                        $remainingTime = $createdAt->diff($currentDate)->format('%d:%H:%I');
                        $Time = 'delayed';
                    }
                    $remainingTime = $this->TimeToWords($remainingTime, $Time);
                    $recordsData[$key][$index++] = $remainingTime;
                } else {
                    $turnaround = '';
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
                    $recordsData[$key][$index++] = $turnaround;
                }
                $action = '';
                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                $recordsData[$key][$index++] = $action;
            }
        }

        return $recordsData;
    }

    public function getListForSamplingUserDashboard($records, $customer_id = '') {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            if (isset($customer_id) && $customer_id != '') {
                $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                if ($customer_id == 'edited' || $customer_id == 'completed') {
                    $files_html = '';
                    $designs = [];
                    if ($val['v_designer_sample_file'] !== null && $val['v_designer_sample_file'] != '') {
                        $designs = explode(',', $val['v_designer_sample_file']);
                        $designNames = explode(',', $val['v_designer_sample_filename']);
                        if (count($designs) <= 1) {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = str_replace(['["', '"]'], '', $designNames[0]);
                        } else {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = last($designNames);
                        }
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                            if (in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png'])):
                                $files_html = '<a href="' . $generate_url . '" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' . $generate_url . '" style="width: 50px;margin-right: 5px;"/></a>';
                            else:
                                $files_html = '<span class="mr-2"><a href="' . SITE_URL . 'get-image/' . $design . '/' . $designName . '" download="' . $designName . '">' . $designName . '</a></span>';
                            endif;
                        }
                    }
                    $files_html .= '<td>';
                    $recordsData[$key][$index++] = $files_html;
                } else {
                    $turnaround = '';
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
                    $recordsData[$key][$index++] = $turnaround;
                }
                $action = '';
                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                $recordsData[$key][$index++] = $action;
            }
        }

        return $recordsData;
    }

    public function getListForQualityControlDashboard($records, $customer_id = '') {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            if (isset($customer_id) && $customer_id != '') {
                $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                if ($customer_id == 'completed') {
                    $files_html = '';
                    $designs = [];
                    if ($val['v_designer_sample_file'] !== null && $val['v_designer_sample_file'] != '') {
                        $designs = explode(',', $val['v_designer_sample_file']);
                        $designNames = explode(',', $val['v_designer_sample_filename']);
                        if (count($designs) <= 1) {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = str_replace(['["', '"]'], '', $designNames[0]);
                        } else {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = last($designNames);
                        }
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                            if (in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png'])):
                                $files_html = '<a href="' . $generate_url . '" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' . $generate_url . '" style="width: 50px;margin-right: 5px;"/></a>';
                            else:
                                $files_html = '<span class="mr-2"><a href="' . SITE_URL . 'get-image/' . $design . '/' . $designName . '" download="' . $designName . '">' . $designName . '</a></span>';
                            endif;
                        }
                    }
                    $files_html .= '<td>';
                    $recordsData[$key][$index++] = $files_html;
                } else {
                    $turnaround = '';
                    if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                        if ($val['v_turnaround'] == '1') {
                            $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                        } else if ($val['v_turnaround'] == '2') {
                            $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        } else {
                            $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                        }
                    }
                    $recordsData[$key][$index++] = $turnaround;
                }
                $action = '';
                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                $recordsData[$key][$index++] = $action;
            }
        }

        return $recordsData;
    }

    public function getListForSupportUserDashboard($records, $customer_id = '') {
        $hashids = new Hashids();
        $orderOptions = $this->getOrderOption();
        $recordsData = [];
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            if (isset($customer_id) && $customer_id != '') {
                $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
                $recordsData[$key][$index++] = '<span><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cust_id']) . '">' . $val['v_cust_id'] . '</a></span><br/><span class="font-blue">' . $val['v_firstname'] . ' ' . $val['v_lastname'] . '</span>';
                $turnaround = '';
                if (isset($orderOptions['turnaround'][$val['v_turnaround']])) {
                    if ($val['v_turnaround'] == '1') {
                        $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
                    } else if ($val['v_turnaround'] == '2') {
                        $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    } else {
                        $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
                    }
                }
                $recordsData[$key][$index++] = $turnaround;

                if ($customer_id == 'edited') {
                    $files_html = '';
                    $designs = [];
                    if ($val['v_designer_sample_file'] !== null && $val['v_designer_sample_file'] != '') {
                        $designs = explode(',', $val['v_designer_sample_file']);
                        $designNames = explode(',', $val['v_designer_sample_filename']);
                        if (count($designs) <= 1) {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = str_replace(['["', '"]'], '', $designNames[0]);
                        } else {
                            $design = str_replace(['["', '"]'], '', $designs[0]);
                            $design = str_replace('\/', '/', $design);
                            $designName = last($designNames);
                        }
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                            if (in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png'])):
                                $files_html = '<a href="' . $generate_url . '" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' . $generate_url . '" style="width: 50px;margin-right: 5px;"/></a>';
                            else:
                                $files_html = '<span class="mr-2"><a href="' . SITE_URL . 'get-image/' . $design . '/' . $designName . '" download="' . $designName . '">' . $designName . '</a></span>';
                            endif;
                        }
                    }
                    $files_html .= '<td>';
                    $recordsData[$key][$index++] = $files_html;
                } else {
                    $recordsData[$key][$index++] = (isset($orderOptions['stitch'][$val['v_stitch']]) ? $orderOptions['stitch'][$val['v_stitch']] : '-');
                    if ($val['request_type'] == 'Embroidery') {
                        $application = '<span class="badge outline-badge-primary">' . $val['order_application_name'] . '</span>';
                    } else if ($val['request_type'] == 'Vectors') {
                        $application = '<span class="badge outline-badge-dark">Vector Art</span>';
                    }
                    $recordsData[$key][$index++] = $application;
                }
                $action = '';
                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['order_id']) . '" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="View"><i class="fa fa-eye"></i> View </a>';
                $recordsData[$key][$index++] = $action;
            }
        }

        return $recordsData;
    }

    public function editChatMessage(Request $request) {
        $data = $request->all();
        if (isset($data) && !empty($data)) {
            $comment = OrderComments::where('id', $data['id'])->first();
            if ($data['type'] == 'attachment') {
                if (!empty($comment)) {
                    //$v_edit_attachment = [];
                    if ($comment->v_attachments != null && $comment->v_attachments != '') {
                        $result = OrderComments::where('id', $data['id'])->update(['v_edit_attachment' => $comment->v_attachments]);
                    }
                }
            }

            if ($data['type'] == 'message') {
                $result = OrderComments::where('id', $data['id'])->update(['v_edit_comments' => $data['message']]);
            }

            if ($result > 0) {
                if (!empty($comment)) {
                    if ($comment->comment_for == "Designer") {
                        $chatEvent['last_message_id'] = $comment->id;
                        $chatEvent['order_id'] = $comment->i_order_id;
                        $chatEvent['page_type'] = $comment->e_page;
                        $chatEvent['request_from'] = 'Customer';
                        $chatEvent['comment_for_which'] = 'Edit';
                        event(new \App\Events\ChatMessage('GetLatestChat', $chatEvent));
                    } else {
                        $chatEvent['last_message_id'] = $comment->id;
                        $chatEvent['order_id'] = $comment->i_order_id;
                        $chatEvent['page_type'] = $comment->e_page;
                        $chatEvent['request_from'] = 'Designer';
                        $chatEvent['comment_for_which'] = 'Edit';
                        event(new \App\Events\ChatMessage('DesignerLatestChat', $chatEvent));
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

    function designerChatRead(Request $request, $from = '') {
        if ($from == 'Customer') {
            $data = OrderComments::where('i_order_id', $request->id)->where('comment_for', 'Customer')->whereNotNull('i_adminuser_id')->where('e_read', '0')->update(['e_read' => '1', 'e_read_time' => Carbon::now()]);
            $data = OrderComments::where('i_order_id', $request->id)->where('comment_for', 'Designer')->whereNotNull('i_designer_id')->where('designer_e_read', '0')->update(['designer_e_read' => '1', 'e_read_time' => Carbon::now()]);
        } elseif ($from == 'Admin') {
            $data = OrderComments::where('i_order_id', $request->id)->whereNull('i_adminuser_id')->where(['e_read' => '0'])->update(['e_read' => '1', 'e_read_time' => Carbon::now()]);
        } else {
            // $data = OrderComments::where('i_order_id', $request->id)->where('comment_for','Designer')->whereNotNull('v_edit_comments')->update(['designer_e_read' => '1']);
            $data = OrderComments::where('i_order_id', $request->id)->where('comment_for', 'Designer')->whereNotNull('i_adminuser_id')->where('e_read', '0')->update(['e_read' => '1', 'e_read_time' => Carbon::now()]);
            $data = OrderComments::where('i_order_id', $request->id)->where('comment_for', 'Customer')->whereNotNull('i_customer_id')->where('designer_e_read', '0')->update(['designer_e_read' => '1', 'e_read_time' => Carbon::now()]);
        }
        return $data;
    }

    public function resendCompleteOrderEmail() {
        $hashids = new Hashids();
        $records = Orders::where([
                    ['completed_order_date', Carbon::today()->subDays(3)],
                    ['i_order_status_id', 6]
                ])->get();
        $objEmailTemplate = EmailTemplate::find(9)->toArray();
        foreach ($records as $record) {
            $strTemplate = $objEmailTemplate['t_email_content'];
            $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
            $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
            $strTemplate = str_replace('[USERNAME]', $record->customer->v_firstname, $strTemplate);
            $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
            $subject = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
            $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'order/' . $hashids->encode($record->v_order_id), $strTemplate);

            $sendEmailData['email'] = $record->customer->v_email;
            $sendEmailData['from'] = CONTACT_EMAIL_ID;
            $sendEmailData['from_name'] = SITE_NAME;
            $sendEmailData['strTemplate'] = $strTemplate;
            $sendEmailData['subject'] = $subject;

            $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
            dispatch($sendEmail);
        }
    }

    public function getPauseOrder(Request $request) {
        if ($request->isMethod('get')) {
            $hashids = new Hashids();
            $InProgressOrder = AdminUserTimeTracking::where(['is_last_working_file' => 1, 'admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->Join('orders', 'orders.id', 'admin_user_time_tracking.order_id')->select('orders.v_order_id as order_id', 'orders.id as id')->first();
            if (isset($InProgressOrder) && !empty($InProgressOrder)) {
                $responseData['InProgressOrderID'] = $InProgressOrder['order_id'];
                $responseData['OrderID'] = $hashids->encode($InProgressOrder['id']);
                $responseData['status'] = 'TRUE';
                return json_encode($responseData);
            } else {
                return 'FALSE';
            }
        }
    }

    public function getInProgressOrderCount(Request $request) {
        if ($request->isMethod('get')) {
            $data = $request->all();
            $hashids = new Hashids();
            $auth_user = auth()->guard('admin')->user();
            $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => $auth_user->id])->get()->unique('order_id')->pluck('id');
            $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
//                                $q1->whereNull('upload_time');
                        $q1->orWhereNull('v_file');
                    })->get()->pluck('order_id', 'id')->toArray();
            $query = Orders::whereIn('orders.id', $order_ids)->where('i_order_status_id', 5);
            $order_count = $query->where('i_designer_id', $auth_user->id)->where('is_delete', '0')->count();
            if ($order_count >= 5) {
                if (isset($data['order_id'])) {
                    $order_id = $hashids->decode($data['order_id'])[0];
                    if (!in_array($order_id, $order_ids)) {
                        return 'FALSE';
                    } else {
                        return 'TRUE';
                    }
                } else {
                    return 'FALSE';
                }
            } else {
                return 'TRUE';
            }
        }
    }

    public function timerStart(Request $request) {
        if ($request->isMethod('post')) {
            $record = new AdminUserWorkTimeTracking();
            $record->admin_user_id = auth()->guard('admin')->user()->id;
            $record->start_time = Carbon::now();
            $record->created_at = Carbon::now();
            $record->updated_at = Carbon::now();

            if ($record->save()) {
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        }
    }

    public function timerResume(Request $request) {
        if ($request->isMethod('post')) {
            $userTime = AdminUserWorkTimeTracking::where('admin_user_id', auth()->guard('admin')->user()->id)->orderBy('id', 'desc')->first();
            $data = [];
            $breakTime = [];
            $lastBreakTime = [];
            if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                if (isset($userTime->break_time) && $userTime->break_time != '') {
                    $data_default = (array) json_decode($userTime->break_time);
                    $lastBreakTime = (array) end($data_default);
                    $count = count($data_default) - 1;
                    if ($count > 0) {
                        $lastBreakTime[$count]->end_time = Carbon::now();
                        $data_default[$count] = $lastBreakTime;
                        $userTime->break_time = json_encode($data_default);
                    } else {
                        $lastBreakTime['end_time'] = Carbon::now();
                        $data_default[$count] = $lastBreakTime;
                        $userTime->break_time = json_encode($data_default);
                    }
                } else {
                    $breakTime[0]['time_id'] = $userTime->id;
                    $breakTime[0]['start_time'] = Carbon::now();
                    $userTime->break_time = json_encode($breakTime);
                }

                $InProgressOrder = AdminUserTimeTracking::where(['is_last_working_file' => 1, 'admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->Join('orders', 'orders.id', 'admin_user_time_tracking.order_id')->select('orders.v_order_id as order_id', 'orders.id as Oid')->first();
                if (isset($InProgressOrder) && !empty($InProgressOrder)) {

                    $InProgressOrder->is_last_working_file = 0;
                    $InProgressOrder->save();

                    $newTrackerLog = new AdminUserTimeTracking;
                    $newTrackerLog->order_id = $InProgressOrder->Oid;
                    $newTrackerLog->admin_user_id = auth()->guard('admin')->user()->id;
                    $newTrackerLog->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                    $newTrackerLog->download_time = Carbon::now();
                    $newTrackerLog->comment = 'Resume login with last in-progress order';
                    $newTrackerLog->is_download = '1';
                    $newTrackerLog->save();
                }
                if ($userTime->save()) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        }
    }

    public function timerBreak(Request $request) {
        if ($request->isMethod('post')) {
            $userTime = AdminUserWorkTimeTracking::where('admin_user_id', auth()->guard('admin')->user()->id)->orderBy('id', 'desc')->first();
            $data = [];
            $breakTime = [];
            $count = 0;
            if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                if (isset($userTime->break_time) && $userTime->break_time != '') {
                    $data_default = (array) json_decode($userTime->break_time);
                    $count = count($data_default) - 1;
                    $count++;
                    $data[$count]['time_id'] = $userTime->id;
                    $data[$count]['start_time'] = Carbon::now();
                    $data[$count]['end_time'] = null;

                    $data_default[$count] = $data;
                    $userTime->break_time = json_encode($data_default);
                } else {
                    $breakTime[0]['time_id'] = $userTime->id;
                    $breakTime[0]['start_time'] = Carbon::now();
                    $breakTime[0]['end_time'] = null;
                    $userTime->break_time = json_encode($breakTime);
                }
                if ($userTime->save()) {
                    $auth_user = auth()->guard('admin')->user();
                    $inProgressOrder = AdminUserTimeTracking::where(['admin_user_id' => $auth_user->id, 'admin_user_role' => $auth_user->e_user_type])->whereNull('upload_time')->first();
                    if (isset($inProgressOrder) && !empty($inProgressOrder)) {
                        //tracker changes
                        $stop_time = Carbon::now();
                        $WorkedHours = Carbon::now()->diffInHours(Carbon::parse($inProgressOrder->download_time));
                        if ($WorkedHours >= LOGGED_HOURS) {
                            $stop_time = date("Y-m-d H:i:s", strtotime('+' . LOGGED_HOURS . ' hours'));
                        }

                        $inProgressOrder->upload_time = $stop_time;
                        $inProgressOrder->comment = 'Pause login tracker';
                        $inProgressOrder->is_last_working_file = 1;
                        $inProgressOrder->save();
                    }
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        }
    }

    public function timerStop(Request $request) {
        if ($request->isMethod('post')) {
            $auth_user = auth()->guard('admin')->user();
            $userTime = AdminUserWorkTimeTracking::where('admin_user_id', $auth_user->id)->orderBy('id', 'desc')->first();
            if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                $userTime->stop_time = Carbon::now();
                if ($userTime->save()) {
                    $inProgressOrder = AdminUserTimeTracking::where(['admin_user_id' => $auth_user->id, 'admin_user_role' => $auth_user->e_user_type])->whereNull('upload_time')->first();
                    if (isset($inProgressOrder) && !empty($inProgressOrder)) {
                        //tracker changes
                        $stop_time = Carbon::now();
                        $WorkedHours = Carbon::now()->diffInHours(Carbon::parse($inProgressOrder->download_time));
                        if ($WorkedHours >= LOGGED_HOURS) {
                            $stop_time = date("Y-m-d H:i:s", strtotime('+' . LOGGED_HOURS . ' hours'));
                        }

                        $inProgressOrder->upload_time = $stop_time;
                        $inProgressOrder->comment = 'Stop login tracker';
                        $inProgressOrder->is_last_working_file = 1;
                        $inProgressOrder->save();
                    }
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else {
                return 'FALSE';
            }
        }
    }

    public function orderDetailCopy(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id);
        //return $id;
        $record = Orders::where('id', $id)->with(['customer', 'order_status', 'payment_transaction', 'order_detail', 'order_status_history', 'admin_user_time_tracking', 'admin_users_time_tracking', 'designer_files', 'designer' => function ($q) {
                        $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
                    }, 'order_comments' => function ($q) {
                        $q = $q->select('id', 'i_order_id', 'i_customer_id', 'i_adminuser_id', 'v_comments', 'v_edit_comments', 'v_attachments', 'e_page', 'e_read', 'created_at')->orderBy('created_at', 'asc')->with('support:v_firstname,v_lastname');
                    }])->whereHas('order_detail')->first();

        if ($record['request_type'] == 'Embroidery') {
            $orderOptions = $this->getOrderOption();
        } else if ($record['request_type'] == 'Vectors') {
            $orderOptions = $this->getVectorOrderOption();
        }
        return view('admin.orders.copy_order_detail', ['record' => $record, 'orderOptions' => $orderOptions])->render();
    }

    public function testAddData() {
        $designFiles = OrderDesignFiles::get();
        if (isset($designFiles) && !empty($designFiles)) {
            foreach ($designFiles as $key => $designFile) {
                $orderFile = OrderDesignFiles::where('id', $designFile->id)->first();
                $Sample_files = [];
                $TempFileStatus = [];
                $Designer_files = [];
                $DTempFileStatus = [];
                if (isset($designFile->v_designer_sample_file) && $designFile->v_designer_sample_file != '') {
                    $Sample_files = json_decode($designFile->v_designer_sample_file);
                    if (json_last_error() !== 0) {
                        $Sample_files[] = $designFile->v_designer_sample_file;
                    }
                }
                if (isset($Sample_files) && !empty($Sample_files)) {
                    $count = count($Sample_files);
                    for ($i = 0; $i < $count; $i++) {
                        $TempFileStatus[] = '1';
                    }
                    $orderFile->v_designer_sample_file_status = json_encode($TempFileStatus);
                }

                if (isset($designFile->v_designer_file) && $designFile->v_designer_file != '') {
                    $Designer_files = json_decode($designFile->v_designer_file);
                    if (json_last_error() !== 0) {
                        $Designer_files[] = $designFile->v_designer_file;
                    }
                }
                if (isset($Designer_files) && !empty($Designer_files)) {
                    $dcount = count($Designer_files);
                    for ($i = 0; $i < $dcount; $i++) {
                        $DTempFileStatus[] = '1';
                    }
                    $orderFile->v_designer_file_status = json_encode($DTempFileStatus);
                }
                $orderFile->save();
            }
        }
    }

    public function cancelAssignedUser(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $record = Orders::where('id', $id)->update(['i_order_status_id' => 1, 'i_designer_id' => null, 'qc_id' => null, 'sampling_user_id' => null]);
        if ($record) {
            return "TRUE";
        } else {
            return "FALSE";
        }
    }

    public function uploadMarkAsRead(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $record = Orders::where('id', $id)->where('admin_e_read', '0')->update(['admin_e_read' => '1']);
        if ($record) {
            return "TRUE";
        } else {
            return "FALSE";
        }
    }

    public function getSearchCustomers(Request $request) {

        $search = $request->search;
        $hashids = new Hashids();
        //$id = $hashids->decode($request->id)[0];
        if ($search == '') {
            $customers = Customers::orderby('v_firstname', 'asc')->select('id', 'v_firstname', 'v_lastname', 'v_cust_id')->limit(5)->get();
        } else {

            if (preg_match('/(^[0-9]+$)+/', $search)) {
                $query = Orders::orderby('v_order_id', 'asc')->select('id', 'v_order_id', 'e_request_type');
                $query->where(function ($q) use ($search) {
                    $q->where('v_order_id', 'LIKE', '%' . $search . '%');
                });
                $orders = $query->get();
            } elseif (preg_match('/^(PM|pm)([0-9]+$)+/', $search)) {
                $query = Customers::orderby('id', 'desc')->select('id', 'v_firstname', 'v_lastname', 'v_cust_id');
                $query->where(function ($q) use ($search) {
                    $q->where('v_cust_id', 'LIKE', '%' . $search . '%');
                });
                $customers = $query->get();
            } else {
                $query = Customers::orderby('v_firstname', 'asc')->select('id', 'v_firstname', 'v_lastname', 'v_cust_id');
                $query->where(function ($q) use ($search) {
                    $q->where(DB::raw('CONCAT(v_firstname, " ", v_lastname)'), 'LIKE', '%' . $search . '%');
                });
                $customers = $query->get();
            }
        }
        // if (isset($data['v_cust_id']) && $data['v_cust_id'] != '') {
        //     $query->where(function($q) use ($data) {
        //         $q->where(DB::raw('CONCAT(customers.v_firstname, " ", customers.v_lastname)'), 'LIKE', '%' . $data['v_cust_id'] . '%')->orWhere('customers.v_cust_id', $data['v_cust_id']);
        //     });
        // }
        $response = array();
        if (isset($customers) && !empty($customers) && count($customers) > 0) {
            foreach ($customers as $customer) {
                $cust_id = '';
                if ($customer->v_cust_id != '') {
                    $cust_id = $customer->v_cust_id . ' - ';
                }
                $response[] = array("value" => $cust_id . '' . $customer->v_firstname . ' ' . $customer->v_lastname, "data" => $hashids->encode($customer->id));
            }
        } else if (isset($orders) && !empty($orders) && count($orders) > 0) {
            foreach ($orders as $order) {
                $response[] = array("label" => $order->v_order_id, "value" => $hashids->encode($order->id), "data" => strtolower(str_replace(' ', '_', $order->e_request_type)));
            }
        } else {
            $response[] = array("value" => 'No results found!', "data" => '');
        }

        return response()->json($response);
    }

    public function automaticStopTrackerLogout(Request $request) {
        $hashids = new Hashids();
        if ($id != '') {
            $order_id = $hashids->decode($id)[0];
            $auth_user = auth()->guard('admin')->user();
            $alreadyDownloaded = AdminUserTimeTracking::where(['order_id' => $order_id, 'admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => $auth_user->e_user_type])->whereNull('upload_time')->first();
            if (isset($alreadyDownloaded) && !empty($alreadyDownloaded)) {
                //tracker changes
                $stop_time = Carbon::now();
                $WorkedHours = Carbon::now()->diffInHours(Carbon::parse($alreadyDownloaded->download_time));
                if ($WorkedHours >= LOGGED_HOURS) {
                    $stop_time = date("Y-m-d H:i:s", strtotime('+' . LOGGED_HOURS . ' hours'));
                }
                $alreadyDownloaded->upload_time = $stop_time;
                $alreadyDownloaded->comment = $auth_user->v_admin_id . ' - ' . $auth_user->v_firstname . ' stop worked and start new one';
                $alreadyDownloaded->save();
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
            $record = Orders::find($id);
            if (!empty($record)) {
                $record->is_archived = '1';
                if ($record->save()) {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'The order status changed to Archived';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                    $this->saveOrderLog($orderLog);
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
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'The archived order has been restored';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                    $this->saveOrderLog($orderLog);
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

    public function putOnHold($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        if ($id != '') {
            $record = Orders::find($id);
            if (!empty($record)) {
                $record->is_on_hold = '1';
                $record->hold_details = $data['hold_details'];
                if ($record->save()) {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = ($record->hold_details != '') ? $record->hold_details : 'The order put on hold';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                    $this->saveOrderLog($orderLog);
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

    public function putOnUnHold($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        if ($id != '') {
            $record = Orders::find($id);
            if (!empty($record)) {
                $record->is_on_hold = '0';
                $record->hold_details = null;
                if ($record->save()) {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'The order restored from hold';
                    $orderLog['e_user_type'] = 'Admin';
                    $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                    $this->saveOrderLog($orderLog);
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

    public function anyUnpaidListAjax($customer_id = '', Request $request) {
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
            $sortColumn = array('v_order_id', 'request_type', 'order_detail.v_application', 'order_detail.v_design_name', DB::raw('(d_total_price + (CASE WHEN d_additional_cost != null THEN d_additional_cost ELSE 0 END) - (CASE WHEN d_discount_amount != null THEN d_discount_amount ELSE 0 END))'),);
        }

        $query = new Orders;
        $query = $query->with(['order_status', 'my_order_detail' => function ($q) {
                $q->with(['order_application']);
            }]);

        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id');

        if ($auth_user->e_user_type == 'Admin' || $auth_user->e_user_type == 'Support') {
            if (isset($customer_id) && $customer_id != '') {
                $hashids = new Hashids();
                $customer_id = $hashids->decode($customer_id)[0];
                $query = $query->where('i_customer_id', $customer_id);
                $query = $query->whereIn('e_request_type', ['Place Order']);
                $query = $query->where('i_order_status_id', 6);
            } else {
                $query = $query->where('is_delete', '0');
            }
        }

        $query = $query->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'orders.updated_at as order_updated_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'e_request_type', 'd_total_price', 'd_additional_cost', 'is_edited', 'is_paid_order_reopend', 'd_reopen_date', 'd_additional_cost', 'customers.id as cust_id', 'is_delete', 'orders.request_type', 'orders.d_discount_amount', 'orders.is_cart_order');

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
        foreach ($records['data'] as $key => $val) {
            $index = 0;
            if ($val['e_request_type'] == "Place Order") {
                $recordsData[$key][$index++] = '<span class="row-type"><a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a></span>';
            }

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
            $recordsData[$key][$index++] = $val['v_design_name'];
            $recordsData[$key][$index++] = '<div class="table-price-center">$' . ($val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0)) . '</div>';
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

    public function insertFilesInLogs() {
        $orders = Orders::where(function ($q) use ($data) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->whereNotNull('reopen_v_design')->get();

        if (isset($orders) && !empty($orders)) {
            foreach ($orders as $key => $order) {
                $orderReopenFiles = OrderReopenLog::where('order_id', $order->id)->orderBy('id', 'desc')->first();
                if (isset($orderReopenFiles) && !empty($orderReopenFiles)) {
                    $orderReopenFiles->reopen_v_design = $order->reopen_v_design;
                    $orderReopenFiles->reopen_converted_design = $order->reopen_converted_design;
                    $orderReopenFiles->reopen_resize_design = $order->reopen_resize_design;
                    $orderReopenFiles->save();
                }
            }
        }
    }

}
