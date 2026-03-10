<?php

namespace App\Http\Middleware;

use Closure,
    Session,
    Route,
    redirect;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\AdminLoginLogs;
use App\Models\AdminUserTimeTracking;
use App\Models\AdminUserWorkTimeTracking;

class AdminAuthenticate {

    /**
     * The Guard implementation.
     *
     * @var Guard
     */
    protected $auth;

    /**
     * Create a new filter instance.
     *
     * @param  Guard  $auth
     * @return void
     */
    public function __construct() {
        $this->auth = Auth::guard('admin');
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {
        /*         * *
          To check current session value match with current page added $para and else part
         */

        // If user is not logged in...
        if (!Auth::guard('admin')->check()) {
            return redirect(ADMIN_PATH . 'login');
        }

        $userLoginTime = AdminLoginLogs::where('i_user_id', Auth::guard('admin')->user()->id)->orderBy('id', 'desc')->first();
        $absence = Carbon::now()->diffInMinutes(Carbon::parse($userLoginTime->d_time));
        if (Auth::guard('admin')->user()->e_user_type == 'Designer' && ($absence + 1) >= config('session.lifetime')) {

            $userTime = AdminUserWorkTimeTracking::where('admin_user_id', Auth::guard('admin')->user()->id)->orderBy('id', 'desc')->first();
            $stop_time = Carbon::now();
            if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                $loggedHours = Carbon::now()->diffInHours(Carbon::parse($userLoginTime->d_time));
                if ($loggedHours >= LOGGED_HOURS) {
                    $stop_time = date("Y-m-d H:i:s", strtotime('+' . LOGGED_HOURS . ' hours'));
//                    $start_date = date('Y-m-d', strtotime($userLoginTime->d_time));
//                    $stop_date = date('Y-m-d', strtotime($stop_time));
//                    if ($start_date != $stop_date) {
//                        $stop_time = date("Y-m-d H:i:s", mktime(23, 59, 59));
//                    }
                }
                $userTime->stop_time = $stop_time;
                $userTime->save();
            }
            $InProgressOrder = AdminUserTimeTracking::where(['admin_user_id' => Auth::guard('admin')->user()->id, 'admin_user_role' => Auth::guard('admin')->user()->e_user_type])->whereNull('upload_time')->first();
            if (isset($InProgressOrder) && !empty($InProgressOrder)) {
                $InProgressOrder->upload_time = $stop_time;
                $InProgressOrder->comment = Auth::guard('admin')->user()->v_admin_id . ' - ' . Auth::guard('admin')->user()->v_firstname . ' logged out in between';
                $InProgressOrder->is_last_working_file = 1;
                $InProgressOrder->save();
            }
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
        }

        if (Auth::guard('admin')->guest()) {
            if ($request->ajax()) {
                return response('Unauthorized.', 401);
            } else {
                return redirect(ADMIN_PATH . 'login');
            }
        } else {
            return $next($request);
        }
        return $next($request);
    }

}
