<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Jobs\SendEmailJob;
use Hash,
    Mail,
    Redirect,
    Validator,
    Excel,
    Cookie,
    Auth,
    Session,
    DB,
    URL,
    Storage;
use App\Models\Admin,
    App\Models\Orders,
    App\Models\OrderDetail,
    App\Models\Customers,
    App\Models\EmailTemplate,
    App\Models\Notifications,
    App\Models\VectorOrders,
    App\Models\AdminLoginLogs,
    App\Models\AllowedIps,
    App\Models\MonthlyPaymentInvoice;
use App\Models\AdminUserTimeTracking;
use App\Models\AdminUserWorkTimeTracking;
use App\Models\OrderDashboardNotifications;
use App\Models\ContactUs;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Response;
use Carbon\Carbon;
use Hashids\Hashids;
use App\Events\ListingViewed;

class AuthenticateController extends BaseController {

    public function __construct() {
        $this->block_ip();
        parent::__construct();
    }

    public function new_design(Request $request) {
        return view('admin.authenticate.test', array('title' => 'new_design'));
    }

    public function index(Request $request) {

        if (Auth::guard('admin')->check() || Auth::guard('admin')->viaRemember()) {
            return redirect(ADMIN_URL . 'dashboard');
        }

        $hashids = new Hashids();
        if (Cookie::has('Prime')) {
            $value = $request->cookie('Prime');
            if (isset($value) && !empty($value)) {
                $value = $hashids->decode($value)[0];
                if (Auth::guard('admin')->loginUsingId($value, true)) {
                    $userData = Auth::guard('admin')->user();
                    $userData = $userData->toArray();

                    Session::put('admin_type', $userData['e_user_type']);
                    Session::put('admin_logged_id', $userData['id']);
                    Session::put('admin_array', $userData);

                    // admin login logs for admin
                    $loginLogs = new AdminLoginLogs;
                    $loginLogs->i_user_id = $userData['id'];
                    $loginLogs->d_time = date("Y-m-d H:i:s");
                    $loginLogs->v_ip_address = $this->getClientIPaddress();
                    $loginLogs->save();

                    return redirect(ADMIN_URL . 'dashboard');
                }
            }
        }

        $data = $request->all();
        if (Input::all()) {
            $remember = (Input::has('remember')) ? true : false;
            if ($remember) {
                Session::put('remember', 'yes');
            }

            if (!array_key_exists('v_email', $data) || !array_key_exists('password', $data)) {
                Session::remove('msg');
                Session::flash('message', ERR_PWS);
                return redirect(ADMIN_URL);
                exit;
            }

            $admindata = Auth::guard('admin')->attempt(['v_email' => $data['v_email'], 'password' => $data['password'], 'e_status' => ACTIVE_STATUS], $remember);

            if (!$admindata) {
                $admindata = Auth::guard('admin')->attempt(['v_username' => $data['v_email'], 'password' => $data['password'], 'e_status' => ACTIVE_STATUS], $remember);
            }

            if (!empty($admindata)) {
                $userData = Auth::guard('admin')->user()->toArray();
                Session::put('admin_type', $userData['e_user_type']);
                Session::put('admin_logged_id', $userData['id']);
                Session::put('admin_array', $userData);

                // admin login logs for admin
                $loginLogs = new AdminLoginLogs;
                $loginLogs->i_user_id = $userData['id'];
                $loginLogs->d_time = date("Y-m-d H:i:s");
                $loginLogs->v_ip_address = $this->getClientIPaddress();
                $loginLogs->save();

                if ($userData['e_user_type'] == 'Designer' || $userData['e_user_type'] == 'Quality Control' || $userData['e_user_type'] == 'Sampling User') {
                    $userTime = AdminUserWorkTimeTracking::where('admin_user_id', $userData['id'])->orderBy('id', 'desc')->first();
                    if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                        $userTime->stop_time = Carbon::now();
                        $userTime->save();
                    }
                    $InProgressOrder = AdminUserTimeTracking::where(['admin_user_id' => $userData['id'], 'admin_user_role' => $userData['e_user_type']])->whereNull('upload_time')->first();
                    if (isset($InProgressOrder) && !empty($InProgressOrder)) {
                        //tracker changes
                        $stop_time = Carbon::now();
                        $WorkedHours = Carbon::now()->diffInHours(Carbon::parse($InProgressOrder->download_time));
                        if ($WorkedHours >= LOGGED_HOURS) {
                            $stop_time = date("Y-m-d H:i:s", strtotime('+' . LOGGED_HOURS . ' hours'));
                        }
                        $InProgressOrder->upload_time = $stop_time;
                        $InProgressOrder->comment = '';
                        $InProgressOrder->save();
                    }
                }

                if ($remember) {
                    return redirect(ADMIN_URL . 'dashboard')->withCookie(cookie()->forever('Prime', $hashids->encode($userData['id'])));
                } else {
                    return redirect(ADMIN_URL . 'dashboard');
                }
                exit;
            } else {
                Session::remove('msg');
                Session::flash('message', ERR_PWS);
                return redirect(ADMIN_URL);
                exit;
            }
        }
        return view('admin.authenticate.login', array('title' => 'Login'));
    }

    public function getTrackerLog(Request $request) {
        $resume = 'FALSE';
        $auth_user = auth()->guard('admin')->user();
        if ($auth_user->e_user_type == 'Designer' || $auth_user->e_user_type == 'Quality Control' || $auth_user->e_user_type == 'Sampling User') {
            $userTime = AdminUserWorkTimeTracking::where('admin_user_id', auth()->guard('admin')->user()->id)->orderBy('id', 'desc')->first();
            if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                if (isset($userTime->break_time) && $userTime->break_time != '') {
                    $data_default = (array) json_decode($userTime->break_time);
                    $lastBreakTime = (array) end($data_default);
                    $count = count($data_default) - 1;
                    if ($count > 0) {
                        if ($lastBreakTime[$count]->end_time == null) {
                            $resume = 'TRUE';
                        }
                    } else {
                        if (isset($lastBreakTime['end_time']) && $lastBreakTime['end_time'] == null) {
                            $resume = 'TRUE';
                        }
                    }
                }
            } else {
                $resume = 'TRUE';
            }
        }
        return $resume;
    }

    public function startTrackerForLastPauseOrder(Request $request) {
        $auth_user = auth()->guard('admin')->user();
        if ($auth_user->e_user_type == 'Designer' || $auth_user->e_user_type == 'Quality Control' || $auth_user->e_user_type == 'Sampling User') {
            $InProgressOrder = AdminUserTimeTracking::where(['is_last_working_file' => 1, 'admin_user_id' => $auth_user->id, 'admin_user_role' => $auth_user->e_user_type])->first();

            $userTime = AdminUserWorkTimeTracking::where('admin_user_id', auth()->guard('admin')->user()->id)->orderBy('id', 'desc')->first();
            if (isset($InProgressOrder) && !empty($InProgressOrder)) {
                $ajax_data = $request->all();
                $InProgressOrder->is_last_working_file = 0;
                $InProgressOrder->save();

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
                    $userTime->save();
                } else {
                    $record = new AdminUserWorkTimeTracking();
                    $record->admin_user_id = auth()->guard('admin')->user()->id;
                    $record->start_time = Carbon::now();
                    $record->created_at = Carbon::now();
                    $record->updated_at = Carbon::now();
                    $record->save();
                }

                if (empty($ajax_data)) {
                    $newTrackerLog = new AdminUserTimeTracking;
                    $newTrackerLog->order_id = $InProgressOrder->order_id;
                    $newTrackerLog->admin_user_id = $auth_user->id;
                    $newTrackerLog->admin_user_role = $auth_user->e_user_type;
                    $newTrackerLog->download_time = Carbon::now();
                    $newTrackerLog->comment = 'Logged in with last in-progress order';
                    $newTrackerLog->is_download = '1';
                    $newTrackerLog->save();
                }

                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function dashboard(Request $request) {
        $ajax_data = $request->all();
        $responseData = array();
        if (auth()->guard('admin')->user()->e_user_type == 'SEO') {
            return Redirect(ADMIN_URL . 'cms-pages');
        }

        if (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') {
            $responseData['User'] = Admin::count();

            $responseData['new_order'] = Orders::join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id')->where('e_request_type', 'Place Order')->whereHas('order_detail')->where('i_order_status_id', 1)->where('is_delete', '0')->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->count();

            //$responseData['ready_order'] = Orders::where('e_request_type', 'Place Order')->whereHas('order_detail')->where('i_order_status_id', 6)->where('is_delete', '0')->count();
            $query = Orders::where('i_order_status_id', 8)->where('orders.is_archived', '0')->where('orders.is_on_hold', '0');
            $query = $query->orWhere(function ($q1) {
                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                $q1->where('i_order_status_id', 7)->where('is_paid_order_reopend', 2);
            });
            $responseData['ready_order'] = $query->where('is_delete', '0')->whereHas('order_detail')->count();

            $responseData['hold_order'] = Orders::where('e_request_type', 'Place Order')->where('orders.is_archived', '0')->where('orders.is_on_hold', '1')->where('is_delete', '0')->whereHas('order_detail')->count();

            $responseData['rush_order'] = Orders::join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->leftjoin('order_design_files', 'orders.id', '=', 'order_design_files.i_rel_id')->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id')->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->where('is_delete', '0')->where('order_detail.v_turnaround', '1')->whereIn('i_order_status_id', [1, 2, 3, 4, 5, 10, 11, 13, 14])->where('e_request_type', 'Place Order')->count();
            
            $responseData['quote_order'] = Orders::join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id')->where('e_request_type', 'Get A Quote')->whereHas('order_detail')->where('i_order_status_id', 1)->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->where('is_delete', '0')->count();

            $responseData['order_new_edit'] = Orders::join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id')->where('e_request_type', 'Place Order')->where('orders.is_on_hold', '0')->where('orders.is_archived', '0')->whereHas('order_detail')->Where(function ($q1) {
                        //                        ->where('d_reopen_date', '!=', '')
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->where('i_order_status_id', 5);
                    })->orWhere(function ($q1) {
                        //                        ->where('d_reopen_date', '!=', '')
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                    })->where('is_delete', '0')->count();
            $resultIds = OrderDetail::whereNull('quotation_images')->orderBy('id', 'desc')->pluck('i_order_id')->all();

            $responseData['in_process_order'] = Orders::join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id')->where('orders.is_on_hold', '0')->where('orders.is_delete', '0')->where('orders.is_archived', '0')->whereHas('order_detail')->where(function ($q1) {
                        $q1->whereNull('d_reopen_date')->whereNull('reopen_remark');
                        $q1->whereIn('i_order_status_id', [2, 3, 4, 5, 10, 11, 13, 14]);
                        $q1->where('e_request_type', 'Place Order');
                        $q1->where('orders.is_delete', '0');
                        $q1->where('orders.is_on_hold', '0');
                        $q1->where('orders.is_archived', '0');
                    })->orWhere(function ($q1) use ($resultIds) {
                        $q1->whereNotNull('i_designer_id');
                        $q1->whereNull('d_reopen_date')->whereNull('reopen_remark');
                        $q1->whereIn('i_order_status_id', ['5', '1']);
                        $q1->whereIn('orders.id', $resultIds);
                        $q1->where('e_request_type', 'Get A Quote');
                        $q1->where('orders.is_delete', '0');
                        $q1->where('orders.is_on_hold', '0');
                        $q1->where('orders.is_archived', '0');
                    })->where('orders.is_delete', '0')->where('orders.is_on_hold', '0')->count();
        }
        if (auth()->guard('admin')->user()->e_user_type == 'Designer') {
            $responseData['User'] = Admin::count();
            $InProgressOrder = AdminUserTimeTracking::where(['is_last_working_file' => 1, 'admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->Join('orders', 'orders.id', 'admin_user_time_tracking.order_id')->select('orders.v_order_id as order_id')->first();
            if (isset($InProgressOrder) && !empty($InProgressOrder)) {
                $responseData['InProgressOrderID'] = $InProgressOrder['order_id'];
            }
            $order_ids = Orders::where(['i_designer_id' => auth()->guard('admin')->user()->id, 'i_order_status_id' => 5, 'is_delete' => '0'])->where('orders.is_on_hold', '0')->where('orders.is_archived', '0')->pluck('id')->all();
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
            $responseData['new_order'] = Orders::whereIn('orders.id', $resultIds)->where('i_designer_id', auth()->guard('admin')->user()->id)->where('orders.is_archived', '0')->where('is_delete', '0')->where('orders.is_on_hold', '0')->count();

            $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
            $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
                        $q1->whereNull('upload_time');
                        $q1->orWhereNull('v_file');
                    })->get()->pluck('order_id', 'id');
            $query = Orders::whereIn('orders.id', $order_ids)->where('orders.is_archived', '0')->where('orders.is_on_hold', '0');
            $responseData['in_process_order'] = $query->where('i_designer_id', auth()->guard('admin')->user()->id)->where('is_delete', '0')->count();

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
            //$order_ids = array_diff($order_ids, $Inorder_ids);
            //$query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_reopen' => 0, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
            //$Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNotNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
            $order_ids = array_diff($order_ids, $Inorder_ids);
            $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
            $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
                        $q1->whereNull('upload_time');
                        $q1->orWhereNull('v_file');
                    })->pluck('order_id', 'id')->all();
            $resultIds = array_diff($order_ids, $Inorder_ids);
            $query = Orders::whereIn('orders.id', $resultIds);
            $responseData['order_new_edit'] = $query->where('i_designer_id', auth()->guard('admin')->user()->id)->where('is_delete', '0')->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->count();

            $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
            $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNotNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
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
            $newOrderIds = Orders::where(['i_designer_id' => auth()->guard('admin')->user()->id, 'i_order_status_id' => 5, 'is_delete' => '0'])->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->pluck('id')->all();
            $order_ids = array_diff($order_ids, $newOrderIds);
            // $resultIds = array_diff($order_ids, $Inorder_ids);
            $order_ids = array_diff($order_ids, $Inorder_ids);
            $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
            $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
                        $q1->whereNull('upload_time');
                        $q1->orWhereNull('v_file');
                    })->pluck('order_id', 'id')->all();
            $resultIds = array_diff($order_ids, $Inorder_ids);
            $responseData['completed_order'] = Orders::whereIn('orders.id', $resultIds)->where('is_delete', '0')->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->count();
        }
        if (auth()->guard('admin')->user()->e_user_type == 'Quality Control') {
            $responseData['User'] = Admin::count();

            $query = Orders::where(['orders.is_sewout' => '0', 'i_order_status_id' => 10])->where('orders.is_archived', '0')->where('orders.is_on_hold', '0');
            $query = $query->orWhere(function ($q1) {
                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                $q1->whereIn('is_paid_order_reopend', [3])->where('i_order_status_id', 7);
                $q1->Where('orders.is_sewout', 0);
            });
            $responseData['new_order'] = $query->where('qc_id', auth()->guard('admin')->user()->id)->where('e_request_type', 'Place Order')->where('is_delete', '0')->count();

            $query = Orders::where(['orders.is_sewout' => '1'])->whereIn('i_order_status_id', [10, 13, 14])->where('orders.is_archived', '0')->where('orders.is_on_hold', '0');
            $query = $query->orWhere(function ($q1) {
                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                $q1->whereIn('is_paid_order_reopend', [3])->where('i_order_status_id', 7);
                $q1->Where('orders.is_sewout', 1);
            });
            $responseData['pending_order'] = $query->where('qc_id', auth()->guard('admin')->user()->id)->where('is_delete', '0')->count();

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

            $responseData['completed_order'] = Orders::whereIn('orders.id', $resultIds)->whereIn('i_order_status_id', [5, 6, 7, 8, 11])->where('qc_id', auth()->guard('admin')->user()->id)->where('e_request_type', 'Place Order')->where('is_delete', '0')->where('orders.is_archived', '0')->count();
            //$responseData['completed_order'] = Orders::whereIn('i_order_status_id', [6, 7, 8, 11])->where('qc_id', auth()->guard('admin')->user()->id)->where('e_request_type', 'Place Order')->where('is_delete', '0')->count();
        }
        if (auth()->guard('admin')->user()->e_user_type == 'Sampling User') {
            $responseData['User'] = Admin::count();

            $order_ids = Orders::where(['orders.is_sewout' => 1])->where(['is_delete' => '0'])->whereIn('i_order_status_id', [10])->pluck('id')->where('orders.is_archived', 0)->where('orders.is_on_hold', 0)->all();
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
            $responseData['new_order'] = Orders::whereIn('orders.id', $resultIds)->where('e_request_type', 'Place Order')->where('is_delete', '0')->where('orders.is_archived', '0')->count();
            //$responseData['new_order'] = Orders::where(['i_order_status_id' => 5])->where(['orders.is_sewout' => 1])->where('e_request_type', 'Place Order')->where('is_delete', '0')->count();

            $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
            $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNull('upload_time')->get()->pluck('order_id', 'id');
            $query = Orders::whereIn('orders.id', $order_ids);
            $responseData['in_process_order'] = $query->where(['orders.is_sewout' => 1])->where('is_delete', '0')->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->count();

            $query = Orders::Where(function ($q1) {
                        $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                        $q1->where('i_order_status_id', 13);
                    });
            $query = $query->orWhere(function ($q1) {
                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                $q1->where('i_order_status_id', 5);
            });
            $query = $query->orWhere(function ($q1) {
                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                $q1->WhereIn('is_paid_order_reopend', ['1', '3'])->where('i_order_status_id', 7);
            });
            $query = $query->whereNotNull('i_designer_id');
            $query = $query->Where(function ($q1) {
                $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                $q1->where('is_reopen_sewout', 1);
            });
            $responseData['order_new_edit'] = $query->where(['orders.is_sewout' => 1])->where('e_request_type', 'Place Order')->where('is_delete', '0')->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->count();

            $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
            $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNotNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
            $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
            $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->whereNull('upload_time')->get()->pluck('order_id', 'id')->toArray();
            $resultIds = array_diff($order_ids, $Inorder_ids);
            $query = Orders::whereIn('orders.id', $resultIds);
            $query = $query->whereIn('i_order_status_id', [6, 7, 8, 10, 11]);
            $responseData['completed_order'] = $query->where(['orders.is_sewout' => 1])->where('e_request_type', 'Place Order')->where('is_delete', '0')->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->count();
        }
//        if (auth()->guard('admin')->user()->e_user_type == 'Support') {
//            return view('admin.support-dashboard.index', array('title' => 'Support Panel'));
//        } else {
        return view('admin.authenticate.dashboard', array('title' => 'Dashboard', 'responseData' => $responseData));
//        }
    }

    public function logout() {
        $auth_user = auth()->guard('admin')->user();
        if ($auth_user->e_user_type == 'Designer' || $auth_user->e_user_type == 'Quality Control' || $auth_user->e_user_type == 'Sampling User') {
            $userTime = AdminUserWorkTimeTracking::where('admin_user_id', $auth_user->id)->orderBy('id', 'desc')->first();
            if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                $userTime->stop_time = Carbon::now();
                $userTime->save();
            }
            $InProgressOrder = AdminUserTimeTracking::where(['admin_user_id' => $auth_user->id, 'admin_user_role' => $auth_user->e_user_type])->whereNull('upload_time')->first();
            if (isset($InProgressOrder) && !empty($InProgressOrder)) {
                //tracker changes
                $stop_time = Carbon::now();
                $WorkedHours = Carbon::now()->diffInHours(Carbon::parse($InProgressOrder->download_time));
                if ($WorkedHours >= LOGGED_HOURS) {
                    $stop_time = date("Y-m-d H:i:s", strtotime('+' . LOGGED_HOURS . ' hours'));
                }
                $InProgressOrder->upload_time = $stop_time;
                $InProgressOrder->comment = $auth_user->v_admin_id . ' - ' . $auth_user->v_firstname . ' logged out in between';
                $InProgressOrder->is_last_working_file = 1;
                $InProgressOrder->save();
            }
        }
        Auth::guard('admin')->logout();
        Session::remove('admin_logged_id');
        Session::remove('admin_array');
        Session::flash('msg', "You are successfully logged out.");
        if (Cookie::has('Prime')) {
            return Redirect::to(ADMIN_URL)->withCookie(Cookie::forget('Prime'));
        } else {
            return Redirect::to(ADMIN_URL);
        }
    }

    public function hoursLogout() {
        $admin_user = AdminUserWorkTimeTracking::whereNull('stop_time')->get();
        foreach ($admin_user as $key => $value) {
            $diff = 0;
            $userLoginTime = AdminLoginLogs::where('i_user_id', $value['admin_user_id'])->orderBy('id', 'desc')->first();
            $diff = Carbon::now()->diffInHours(Carbon::parse($userLoginTime->d_time));
            if (($diff + 1) >= 8) {
                $userTime = AdminUserWorkTimeTracking::where('admin_user_id', $value['admin_user_id'])->orderBy('id', 'desc')->first();
                if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                    $userTime->stop_time = Carbon::now();
                    $userTime->save();
                }
                Auth::guard('admin')->logout();
            }
        }
        /* $diff = 0;
          if(strtolower($admin_user['e_user_type']) == 'designer' || strtolower($admin_user['e_user_type']) == 'sampling user' || strtolower($admin_user['e_user_type']) == 'quality control' || strtolower($admin_user['e_user_type']) == 'support') {
          $userLoginTime = AdminLoginLogs::where('i_user_id', $admin_user['id'])->orderBy('id','desc')->first();

          } */
    }

    public function randomPassword() {
        $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
        $pass = array();
        $alphaLength = strlen($alphabet) - 1;
        for ($i = 0; $i < 60; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass);
    }

    public function forgot_password() {
        if (Input::all() and Input::has('v_email')) {
            $adminData = Admin::where('v_email', '=', e(trim(Input::get('v_email'))))->first();
            if (is_null($adminData)) {
                Session::flash('message', INVALID_EMAIL); // Message of invalid email
                Session::put('FORGOTPASS_FLAG', '1');
                return Redirect(ADMIN_URL . 'login');
            } else {
                $v_access_code = str_random(10);
                $adminData->remember_token = $v_access_code; // random access_code

                if ($adminData->save()) {
                    // $objEmailTemplate = EmailTemplate::find(1)->toArray();
                    // $strTemplate = $objEmailTemplate['t_email_content'];
                    // $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                    // $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                    // $strTemplate = str_replace('../', SITE_URL, $strTemplate);
                    // $strTemplate = str_replace('[LINK]', ADMIN_URL . 'reset-password/' . $v_access_code, $strTemplate);
                    // $strTemplate = str_replace('[USERNAME]', $adminData->v_firstname . " " . $adminData->v_lastname, $strTemplate);
                    // $sendEmailData['email'] = $adminData->v_email;
                    // $sendEmailData['from'] = CONTACT_EMAIL_ID;
                    // $sendEmailData['from_name'] = SITE_NAME;
                    // $sendEmailData['strTemplate'] = $strTemplate;
                    // $sendEmailData['subject'] = 'Forgot Password';
                    // mail sent to user with new link
                    /* Mail::send('emails.auth.generate-email-template', array('strTemplate' => $strTemplate), function($message) use ($adminData) {
                      $message->from(CONTACT_EMAIL_ID, SITE_NAME);
                      $message->to($adminData->v_email);
                      $message->subject('Forgot Password');
                      }); */
                    // $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                    // dispatch($sendEmail);

                    $siteSettings = \App\Models\SiteSettings::first();
                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                        $mgClient = $this->getMailgunClient();
                        $domain = $this->getMailgunDomain();
                        $recipient = $adminData->v_email;
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $mail_result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . SUPPORT_EMAIL_ID,
                            'to' => $recipient,
                            'subject' => 'Password reset link',
                            'o:testmode' => $mode,
                            'template' => PASSWORD_RESET_LINK,
                            'v:USERNAME' => $adminData->v_firstname,
                            'v:PASSWORD_RESET_LINK' => ADMIN_URL . 'reset-password/' . $v_access_code,
                        ));
                    }

                    Session::flash('forget_msg', PWD_SENT);
                    Session::remove('FORGOTPASS_FLAG');
                    return Redirect(ADMIN_URL . 'login');
                }
            }
        }
        exit;
    }

    public function reset_password($code) {
        $records = Admin::where('remember_token', '=', $code)->first();
        if ($records['remember_token'] == '') {
            return Redirect(ADMIN_URL . 'login');
            exit();
        }
        $id = $records['id'];
        $rec = Admin::find($id);
        if (Input::all()) {
            $inputs = Input::all();
            if ($inputs['password'] != "" && $inputs['confirm_password'] != "" && $inputs['password'] == $inputs['confirm_password']) {
                $rec->password = Hash::make($inputs['password']);
                $rec->remember_token = '';
                $rec->save();
                Session::flash('msg', PASSWORD_SUCCESS);
                Session::remove('FORGOTPASS_FLAG');
                return Redirect(ADMIN_URL . 'login');
                exit();
            } else {
                Session::flash('message', 'Invalid Password');
            }
        }
        return View('admin.authenticate.reset_password')->with('record', $records)->with('title', 'Reset Password');
    }

    public function my_profile(Request $request) {
        $records = Auth::guard('admin')->user();
        $id = $records['id'];
        if (Input::all()) {
            $inputs = Input::all();
            $rules = [];

            if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                $rules = array(
//                    "v_email" => 'required|unique:administrator,v_email,' . $id . ',id,deleted_at,NULL',
                    "v_username" => 'required|unique:administrator,v_username,' . $id . ',id,deleted_at,NULL'
                );
            }
            $validator = Validator::make($inputs, $rules);

            $attributeNames = array(
//                'v_email' => 'Email',
                'v_username' => 'Username',
            );

            $validator->setAttributeNames($attributeNames);

            if ($validator->fails()) {
                return json_encode($validator->errors());
            } else {
                if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
//                    $records->v_email = trim($inputs['v_email']);
                    $records->v_username = trim($inputs['v_username']);
                }
                $records->v_firstname = trim($inputs['v_firstname']);
                $records->v_lastname = trim($inputs['v_lastname']);
                if ($inputs['password_new'] != "" && $inputs['password_retype'] != "" && $inputs['password_new'] == $inputs['password_retype']) {
                    $records->password = Hash::make($inputs['password_new']);
                    $records->remember_token = '';
                }
                /* if (isset($inputs['imgbase64']) && $inputs['imgbase64'] != '') {
                  $profileImgPath = USER_PROFILE_IMAGE_PATH;
                  $profileImgThumbPath = USER_PROFILE_THUMB_IMAGE_PATH;
                  $imageName = $this->cropImages($inputs['imgbase64'], $inputs['x'], $inputs['y'], $inputs['h'], $inputs['w'], $profileImgPath, $profileImgThumbPath);
                  @unlink(USER_PROFILE_THUMB_IMAGE_PATH . $records->v_profile_image);
                  @unlink(USER_PROFILE_IMAGE_PATH . ($records->v_profile_image));

                  $records->v_profile_image = $imageName;
                  } else {
                  $records->v_profile_image = '';
                  } */
                if ($request->hasFile('v_profile_image')) {
                    $image = $request->file('v_profile_image');
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    //$name = time() . '.' . $image->getClientOriginalExtension();
                    //                $image->move($destinationPath, $name);
                    //$store = Storage::disk('s3')->put(BANNERS_PATH, $image, S3_VISIBILITY);
                    $fileName = time() . '.' . $image->getClientOriginalExtension();
                    $filePath = USER_PROFILE_IMAGE_PATH;
                    $files_name = USER_PROFILE_IMAGE_PATH . '/' . $fileName;
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $fileName,
                        'SourceFile' => $image,
                        'ContentType' => $image->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    if ($request_status) {
                        $filename = $fileName;
                        $records->v_profile_image = $filename;
                    }
                }

                if ($records->save()) {
                    return json_encode(['status' => 'TRUE', 'image' => $records->v_profile_image]);
                }
            }
        } else {
            return View('admin.authenticate.my_profile', array('title' => 'My Profile', 'records' => $records));
        }
    }

    public function check_base64_image($base64) {
        $img = imagecreatefromstring(base64_decode($base64));
        if (!$img) {
            return false;
        }
        imagepng($img, 'tmp.png');
        $info = getimagesize('tmp.png');
        unlink('tmp.png');
        if ($info[0] > 0 && $info[1] > 0 && $info['mime']) {
            return true;
        }
        return false;
    }

    public function viewImage($path, $image) {
        if (Storage::exists($path . '/' . $image)) {
            return Storage::get($path . '/' . $image);
        }
    }

    public function downloadFile($path, $image) {
        if (Storage::exists($path . '/' . $image)) {
            return Storage::download($path . '/' . $image);
        }
    }

    public function MarkAllRead() {
        $auth_user = auth()->guard('admin')->user();
        $res = Notifications::where(['e_read' => '0', 'i_user_id' => $auth_user->id, 'e_msg_sent_to' => 'Admin'])->update(array('e_read' => '1'));
        return $res;
    }

    public function MarkAllReadChat() {
        $auth_user = auth()->guard('admin')->user();
        $res = Notifications::where(['e_read' => '0', 'i_user_id' => $auth_user->id, 'e_msg_sent_to' => 'Admin', 'is_chat_notification' => '1'])->update(array('e_read' => '1'));
        return $res;
    }

    public function MarkPaymentNotification($id) {
        $auth_user = auth()->guard('admin')->user();
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $res = Notifications::where(['e_read' => '0', 'i_user_id' => $auth_user->id, 'e_msg_sent_to' => 'Admin', 'id' => $id])->update(array('e_read' => '1'));
        if ($res) {
            return 'TRUE';
        } else {
            return 'FALSE';
        }
    }

    public function getNotifications(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();

        $query = new Notifications;

        $query = $query->where('e_msg_sent_to', 'Admin')->where('is_chat_notification', 0)->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id');

        $query = $query->where('notifications.i_user_id', $auth_user->id);

        //$query = $query->where('e_read', '0');
        if (isset($data['LatestId']) && $data['LatestId'] > 0 && $data['LatestId'] != '') {
            $query = $query->where('notifications.id', '>', $data['LatestId']);
        }

        $records = $query->orderBy('created_at', 'desc')->take(20)->get();

        $query1 = Notifications::where('e_read', '0')->where('e_msg_sent_to', 'Admin')->where('is_chat_notification', '0')->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id')->where('notifications.i_user_id', $auth_user->id);
        $unreadCount = $query1->count();

        $notifications = [];
        $latestId = '';

        foreach ($records as $key => $value) {
            $e_read_class = '';
            if ($value['is_payment_notification'] == '1') {
                if ($value['invoice_file'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $value['invoice_file'])) {
                    $url = \App\Http\Controllers\AuthenticateController::getURI($value['invoice_file'], 'monthly');
                }
            } else {
                if ($value['e_request_type'] == 'Get A Quote') {
                    $url = ADMIN_URL . 'quotations/detail/' . $hashids->encode($value['i_order_id']);
                } elseif ($value['e_request_type'] == 'Place Order') {
                    $url = ADMIN_URL . 'order/detail/' . $hashids->encode($value['i_order_id']);
                } else {
                    $url = 'javascript:void(0);';
                    $e_read_class = 'payment_notification_link';
                }
            }

            $notifications[] = [
                'message' => strlen(strip_tags($value->v_message)) > 55 ? substr(strip_tags($value->v_message), 0, 55) . '...' : strip_tags($value->v_message),
                'time' => $this->time_elapsed_string_user($value->created_at),
                'url' => $url,
                'e_read_class' => $e_read_class,
                'read' => $value->e_read,
                'order_id' => $value->v_order_id,
                'is_payment_notification' => $value['is_payment_notification'],
                'notification_id' => $hashids->encode($value->id),
            ];

            if ($key == 0) {
                $latestId = $value->id;
            }
        }
        $read_message = Notifications::where(['e_msg_sent_to' => 'Admin', 'e_read' => '0', 'is_chat_notification' => '0', 'i_user_id' => $auth_user->id])->get()->toArray();
        $read_notification = 'false';
        if (!empty($read_message)) {
            $read_notification = 'true';
        }
        return ['notifications' => $notifications, 'latestId' => $latestId, 'unreadCount' => $unreadCount, 'read_notification' => $read_notification];
    }

    public function getChatNotifications(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();

        $query = new Notifications;

        $query = $query->where('e_msg_sent_to', 'Admin')->where('is_chat_notification', 1)->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id');

        $query = $query->where('notifications.i_user_id', $auth_user->id);

        if (isset($data['LatestId']) && $data['LatestId'] > 0 && $data['LatestId'] != '') {
            $query = $query->where('notifications.id', '>', $data['LatestId']);
        }


        $records = $query->orderBy('created_at', 'desc')->take(20)->get();
//      sent_notifications

        $query1 = Notifications::where('e_read', '0')->where('e_msg_sent_to', 'Admin')->where('is_chat_notification', 1)->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id')->where('notifications.i_user_id', $auth_user->id);
        $unreadCount = $query1->count();

        $notifications = [];
        $latestId = '';
        foreach ($records as $key => $value) {

            if ($value['e_request_type'] == 'Get A Quote') {
                $url = ADMIN_URL . 'quotations/detail/' . $hashids->encode($value['i_order_id']) . '/chat';
            } else {
                $url = ADMIN_URL . 'order/detail/' . $hashids->encode($value['i_order_id']) . '/chat';
            }
//            $value->v_message = utf8_encode($value->v_message);
            $v_message = mb_convert_encoding($value->v_message, 'UTF-8', 'UTF-8');
            $notifications[] = [
                'message' => strlen(strip_tags($v_message)) > 55 ? substr(strip_tags($v_message), 0, 55) . '...' : strip_tags($v_message),
//                'message' => strlen(strip_tags($value->v_message)) > 55 ? substr(strip_tags($value->v_message), 0, 55) . '...' : strip_tags($value->v_message),
                'time' => $this->time_elapsed_string_user($value->created_at),
                'url' => $url,
                'read' => $value->e_read,
                'order_id' => $value->v_order_id,
            ];

            if ($key == 0) {
                $latestId = $value->id;
            }
        }
        $sent_notifications = [];
        $sent_query = new Notifications;
        $sent_query = $sent_query->where('e_msg_sent_to', '!=', 'Admin')->where('is_chat_notification', 1)->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id');
        $sent_records = $sent_query->orderBy('created_at', 'desc')->take(20)->get();
        if (isset($sent_records) && !empty($sent_records)) {
            foreach ($sent_records as $skey => $svalue) {
                if ($svalue['e_request_type'] == 'Get A Quote') {
                    $url = ADMIN_URL . 'quotations/detail/' . $hashids->encode($svalue['i_order_id']) . '/chat';
                } else {
                    $url = ADMIN_URL . 'order/detail/' . $hashids->encode($svalue['i_order_id']) . '/chat';
                }
//                $svalue->v_message = utf8_encode($svalue->v_message);
                $v_message = mb_convert_encoding($svalue->v_message, 'UTF-8', 'UTF-8');
                $sent_notifications[] = [
                    'message' => strlen(strip_tags($v_message)) > 55 ? substr(strip_tags($v_message), 0, 55) . '...' : strip_tags($v_message),
                    'time' => $this->time_elapsed_string_user($svalue->created_at),
                    'url' => $url,
                    'read' => '1',
                    'order_id' => $svalue->v_order_id,
                ];
            }
        }

        $read_message = Notifications::where(['e_msg_sent_to' => 'Admin', 'e_read' => '0', 'is_chat_notification' => '1', 'i_user_id' => $auth_user->id])->get()->toArray();
        $read_notification = 'false';
        if (!empty($read_message)) {
            $read_notification = 'true';
        }
        $result = ['notifications' => $notifications, 'sent_notifications' => $sent_notifications, 'latestId' => $latestId, 'unreadCount' => $unreadCount, 'read_notification' => $read_notification];
        return $result;
    }

    public function getContactNotifications(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();

        $query = new ContactUs;

        if (isset($data['LatestId']) && $data['LatestId'] > 0 && $data['LatestId'] != '') {
            $query = $query->where('contact_us.id', '>', $data['LatestId']);
        }

        $query = $query->where('e_read', '0');
        $unreadCount = $query->count();

        return ['unreadCount' => $unreadCount];
    }

    public function getRequestNotifications(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();

        $query = new AllowedIps;

        if (isset($data['LatestId']) && $data['LatestId'] > 0 && $data['LatestId'] != '') {
            $query = $query->where('id', '>', $data['LatestId']);
        }

        $query = $query->where('e_read', '0');
        $unreadCount = $query->count();

        return ['unreadCount' => $unreadCount];
    }

    public function searchOrder(Request $request) {
        $data = $request->all();
        $hashids = new Hashids();
        if (isset($data['orderId']) && trim($data['orderId']) !== '') {
            if (strlen($data['orderId']) >= 8) {
                $invoice = Orders::where('v_invoice_id', 'INV-' . trim($data['orderId']))->whereNotNull('v_invoice_id')->first();
                $Monthlyinvoice = MonthlyPaymentInvoice::where('invoice_no', 'INV-' . trim($data['orderId']))->first();
                if ($invoice) {
                    return [
                        'status' => 'TRUE',
                        'url' => ADMIN_URL . 'customer/view/' . $hashids->encode($invoice->i_customer_id) . '?t=1&inv=' . $data['orderId']
                    ];
                } elseif ($Monthlyinvoice) {
                    return [
                        'status' => 'TRUE',
                        'url' => ADMIN_URL . 'customer/view/' . $hashids->encode($Monthlyinvoice->customer_id) . '?t=2&inv=' . $data['orderId']
                    ];
                }
            }
            $order = Orders::where('v_order_id', trim($data['orderId']))->first();
            $customer = Customers::where('v_cust_id', trim($data['orderId']))->first();
            $customer_id = explode('-', $data['orderId']);
            if ($customer_id[0]) {
                $customer = Customers::where('v_cust_id', trim($customer_id[0]))->first();
            }
            if ($order) {
                if ($order->e_request_type == 'Get A Quote') {
                    return [
                        'status' => 'TRUE',
                        'url' => ADMIN_URL . 'quotations/detail/' . $hashids->encode($order->id)
                    ];
                } else {
                    return [
                        'status' => 'TRUE',
                        'url' => ADMIN_URL . 'order/detail/' . $hashids->encode($order->id)
                    ];
                }
            } elseif ($customer) {
                return [
                    'status' => 'TRUE',
                    'url' => ADMIN_URL . 'customer/view/' . $hashids->encode($customer->id)
                ];
            } else {
                return [
                    'status' => 'NOT_FOUND',
                ];
            }
        }

        return [
            'status' => 'FAILD',
        ];
    }

    public function searchCustomer(Request $request) {
        $data = $request->all();
        $json = [];
        if (isset($data['search']) && $data['search'] != '') {
            $records = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where(function ($query) use ($data) {
                        $query->where('e_email_verification', '1')->where('e_status', '1');
                    })->Where(function ($query) use ($data) {
                $query->orWhere('v_firstname', 'LIKE', '%' . trim($data['search']) . '%')->orWhere('v_lastname', 'LIKE', '%' . trim($data['search']) . '%');
            });

            $records = $records->get();

            if (isset($records) && !empty($records)) {
                foreach ($records as $val) {
                    $json[] = ['value' => '[' . $val['v_cust_id'] . '] - ' . $val['v_firstname'] . ' ' . $val['v_lastname'], 'data' => $val['id']];
                }
            }
        }
        echo json_encode($json);
        /* $html = '';
          $html .= "<datalist id='listit'>";
          if(isset($records) && !empty($records)){
          foreach ($records as $val) {
          $html .= "<option value='".$val['id']."'> ".'[' . $val['v_cust_id'] . '] - ' . $val['v_firstname'] . ' ' . $val['v_lastname']." </option>";
          }
          }
          $html .= "</datalist>";
          return $html; */
    }

    public function sendNotification() {
        event(new ListingViewed('There?')); // fire the event
        return View('test', ['title' => 'notification']);
    }

    public function loginAsAdminUser($id) {
        if (isset($id) && $id != '') {
            $hashids = new Hashids();
            $id = $hashids->decode($id)[0];
            $record = Admin::where(function ($query) use ($id) {
                        $query->where('e_status', 'active')->where('id', $id);
                    });
            $record = $record->first();
            if (isset($record) && !empty($record)) {
                auth()->guard('admin')->logout();
                if (Auth::guard('admin')->loginUsingId($id, true)) {
                    $userData = Auth::guard('admin')->user();
                    $userData = $userData->toArray();
                    Session::put('admin_type', $userData['e_user_type']);
                    Session::put('admin_logged_id', $userData['id']);
                    Session::put('admin_array', $userData);

                    // admin login logs for admin
                    $loginLogs = new AdminLoginLogs;
                    $loginLogs->i_user_id = $userData['id'];
                    $loginLogs->d_time = date("Y-m-d H:i:s");
                    $loginLogs->v_ip_address = $this->getClientIPaddress();
                    $loginLogs->save();

                    return redirect(ADMIN_URL . 'dashboard');
                }
            }
        }
        return Redirect::back();
    }

}
