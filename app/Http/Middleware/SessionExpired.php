<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Session\Store;
use Auth;
use Session;
use Carbon\Carbon;
use App\Models\AdminLoginLogs;
use App\Models\AdminUserTimeTracking;
use App\Models\AdminUserWorkTimeTracking;

class SessionExpired {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    protected $session;

    public function __construct(Store $session) {
        $this->session = $session;
    }

    public function handle($request, Closure $next) {
        // If user is not logged in...
        if (!Auth::guard('admin')->check()) {
            return $next($request);
        }
        $auth_user = Auth::guard('admin')->user();
        if ($auth_user->e_user_type != 'Admin') {
            $userLoginTime = AdminLoginLogs::where('i_user_id', $auth_user->id)->orderBy('id', 'desc')->first();
            if (isset($userLoginTime) && !empty($userLoginTime)) {
                $absence = Carbon::now()->diffInHours(Carbon::parse($userLoginTime->d_time));
                if ($auth_user->e_user_type == 'Designer' && ($absence + 1) >= config('session.lifetime')) {

                    $userTime = AdminUserWorkTimeTracking::where('admin_user_id', $auth_user->id)->orderBy('id', 'desc')->first();
                    if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
                        $userTime->stop_time = Carbon::now();
                        $userTime->save();
                    }

                    $InProgressOrder = AdminUserTimeTracking::where(['admin_user_id' => $auth_user->id, 'admin_user_role' => $auth_user->e_user_type])->whereNull('upload_time')->first();
                    if (isset($InProgressOrder) && !empty($InProgressOrder)) {
                        $InProgressOrder->upload_time = Carbon::now();
                        $InProgressOrder->comment = $auth_user->v_admin_id . ' - ' . $auth_user->v_firstname . ' logged out in between';
                        $InProgressOrder->is_last_working_file = 1;
                        $InProgressOrder->save();
                    }
                    Auth::guard('admin')->logout();
                    $request->session()->invalidate();
                }
            }
        }
        return $next($request);
    }

}
