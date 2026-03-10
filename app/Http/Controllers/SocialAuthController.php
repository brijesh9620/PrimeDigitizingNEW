<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Socialite;
use App\Services\SocialFacebookAccountService;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;
use App\Models\Customers;
use App\Models\CustomerLoginLogs;
use App\Models\EmailTemplate;
use App\Models\OrderNotificationSettings;
use App\Jobs\SendEmailJob;
use Hash,
    Mail,
    Session,
    Redirect,
    Auth,
    DB,
    Config,
    Storage;
use Exception;
use Hashids\Hashids;

class SocialAuthController extends Controller {

    protected $providers = [
        'facebook', 'google', 'apple'
    ];

    /**
     * Create a redirect method to facebook api.
     *
     * @return void
     */
    public function redirectToProvider($driver, Request $request) {
        if (!$this->isProviderAllowed($driver)) {
            return $this->sendFailedResponse("{$driver} is not currently supported");
        }

        try {
            return Socialite::driver($driver)->redirect();
        } catch (Exception $e) {
            // You should show something simple fail message
            return $this->sendFailedResponse($e->getMessage());
        }
    }

    /**
     * Return a callback method from facebook api.
     *
     * @return callback URL from facebook
     */
    public function handleProviderCallback($driver) {
        try {
            $user = Socialite::driver($driver)->user();
        } catch (Exception $e) {
            return $this->sendFailedResponse($e->getMessage());
        }

        // check for email in returned user
        if ($driver == 'apple') {
            return empty($user->email) ? $this->sendFailedResponse("No email id returned from {$driver} provider.") : $this->appleloginOrCreateAccount($user, $driver);
        } else {
            return empty($user->email) ? $this->sendFailedResponse("No email id returned from {$driver} provider.") : $this->loginOrCreateAccount($user, $driver);
        }
    }

    protected function sendSuccessResponse() {
        if (Session::has('place_order_data') && !empty(Session::get('place_order_data'))) {
            return redirect('place-order-after-login');
        } elseif (Session::has('vector_place_order_data') && !empty(Session::get('vector_place_order_data'))) {
            return redirect('vector-place-order-after-login');
        }
        if (Session::has('loginurl')) {
            return redirect(Session::get('loginurl'));
        }
        return redirect('dashboard#');
    }

    protected function sendFailedResponse($msg = null) {
        return redirect('login')->withErrors(['msg' => $msg ? : 'Unable to login, try with another provider to login.']);
    }

    protected function appleloginOrCreateAccount($providerUser, $driver) {
        // check for already has account
        $ip = $this->getClientIPaddress();
        $provider = Socialite::with('apple')->userFromToken($providerUser->token);
        $user = Customers::where('provider_user_id', $provider->id)->first();
        // if user already found
        if ($user) {
            // update the avatar and provider that might have changed
            $user->provider = $driver;
            $user->provider_user_id = $provider->id;
            $user->access_token = $provider->token;
            $user->v_last_ip = $ip;
            $location = \Location::get($ip);
            unset($location->driver);
            if (!empty($location)) {
                $user->v_last_ip_location = json_encode($location);
            }

            if (session()->has('timezone')) {
                $user->timezone = session()->get('timezone');
            }
            if (session()->has('tz_string')) {
                $user->timezone_string = session()->get('tz_string');
            }

            $user->save();

            $loginLogs = new CustomerLoginLogs;
            $loginLogs->i_customer_id = $user->id;
            $loginLogs->d_time = date("Y-m-d H:i:s");
            $loginLogs->v_ip_address = $ip;
            $loginLogs->v_ip_address_location = json_encode($location);
            if (session()->has('timezone')) {
                $loginLogs->timezone = session()->get('timezone');
            }
            if (session()->has('tz_string')) {
                $loginLogs->timezone_string = session()->get('tz_string');
            }
            $loginLogs->save();

            $count = CustomerLoginLogs::where('i_customer_id', $user->id)->count();
            if ($count >= 10) {
                CustomerLoginLogs::where('i_customer_id', $user->id)->orderBy('id', 'asc')->first()->delete();
            }
        } else {
            $user = new Customers;
            if (isset($provider->user['name']) && !empty($provider->user['name'])) {
                $user->v_firstname = $provider->user['name']['firstName'];
                $user->v_lastname = $provider->user['name']['lastName'];
            } else {
                //$s = "smartwayofworking@gmail.com";    
                $user->v_firstname = strtok($providerUser->getEmail(), '@');
            }
            // create a new user

            $user->v_email = $providerUser->getEmail();
            $user->provider = $driver;
            $user->provider_user_id = $provider->id;
            $user->access_token = $provider->token;
            $user->password = Hash::make(rand(1, 100000));

            $user->e_email_verification = 1;
            $user->v_last_ip = $ip;
            $location = \Location::get($ip);
            unset($location->driver);
            if (!empty($location)) {
                $user->v_last_ip_location = json_encode($location);
            }
            $user->v_signup_ip = $ip;
            $sign_location = \Location::get($ip);
            unset($sign_location->driver);
            if (!empty($sign_location)) {
                $user->v_signup_ip_location = json_encode($sign_location);
            }

            $list = Customers::selectRaw('SUM(is_sewout) as status, COUNT(id) as customer')->first();
            $status = 0;
            if ($list->status == $list->customer) {
                $status = 1;
            }
            $user->is_sewout = $status;

            if (session()->has('timezone')) {
                $user->timezone = session()->get('timezone');
            }
            if (session()->has('tz_string')) {
                $user->timezone_string = session()->get('tz_string');
            }
            $user->save();
            $cust_id = $user->id + 450;
            $user->v_cust_id = 'PM' . str_pad($cust_id, 5, "0", STR_PAD_LEFT);
            $user->save();

            $adminNotificationSetting = OrderNotificationSettings::get();
            $notificationsetting = new OrderNotificationSettings;
            $notificationsetting->customer_id = $user->id;
            $notificationsetting->is_email_inprocess_active = OrderNotificationSettings::where(['is_email_inprocess_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_ready_active = OrderNotificationSettings::where(['is_email_ready_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_cancelled_active = OrderNotificationSettings::where(['is_email_cancelled_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_edit_request_cancelled_active = OrderNotificationSettings::where(['is_email_edit_request_cancelled_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_quote_recieved_active = OrderNotificationSettings::where(['is_email_quote_recieved_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_paid_active = OrderNotificationSettings::where(['is_email_paid_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->save();
        }

        // login the user
        Auth::guard('web')->login($user, true);

        return $this->sendSuccessResponse();
    }

    protected function loginOrCreateAccount($providerUser, $driver) {
        // check for already has account
        $ip = $this->getClientIPaddress();
        $user = Customers::where('v_email', $providerUser->getEmail())->first();
        $name = explode(" ", $providerUser->getName());
        // if user already found
        if ($user) {
            // update the avatar and provider that might have changed
            $user->v_firstname = $name[0];
            $user->v_lastname = $name[1];
            $user->provider = $driver;
            $user->provider_user_id = $providerUser->getId();
            $user->access_token = $providerUser->token;
            $user->v_last_ip = $ip;
            $location = \Location::get($ip);
            unset($location->driver);
            if (!empty($location)) {
                $user->v_last_ip_location = json_encode($location);
            }

            if (session()->has('timezone')) {
                $user->timezone = session()->get('timezone');
            }
            if (session()->has('tz_string')) {
                $user->timezone_string = session()->get('tz_string');
            }
            $user->save();

            $loginLogs = new CustomerLoginLogs;
            $loginLogs->i_customer_id = $user->id;
            $loginLogs->d_time = date("Y-m-d H:i:s");
            $loginLogs->v_ip_address = $ip;
            $loginLogs->v_ip_address_location = json_encode($location);
            if (session()->has('timezone')) {
                $loginLogs->timezone = session()->get('timezone');
            }
            if (session()->has('tz_string')) {
                $loginLogs->timezone_string = session()->get('tz_string');
            }
            $loginLogs->save();

            $count = CustomerLoginLogs::where('i_customer_id', $user->id)->count();
            if ($count >= 10) {
                CustomerLoginLogs::where('i_customer_id', $user->id)->orderBy('id', 'asc')->first()->delete();
            }
        } else {
            $user = new Customers;
            // create a new user
            $user->v_firstname = $name[0];
            $user->v_lastname = $name[1];
            $user->v_email = $providerUser->getEmail();
            $user->provider = $driver;
            $user->provider_user_id = $providerUser->getId();
            $user->access_token = $providerUser->token;
            //$user->password = Hash::make(rand(1, 100000));
            $user->password = null;

            $user->e_email_verification = 1;
            $user->v_last_ip = $ip;

            $location = \Location::get($ip);
            unset($location->driver);
            if (!empty($location)) {
                $user->v_last_ip_location = json_encode($location);
            }

            $user->v_signup_ip = $ip;
            $sign_location = \Location::get($ip);
            unset($sign_location->driver);
            if (!empty($sign_location)) {
                $user->v_signup_ip_location = json_encode($sign_location);
            }

            $list = Customers::selectRaw('SUM(is_sewout) as status, COUNT(id) as customer')->first();
            $status = 0;
            if ($list->status == $list->customer) {
                $status = 1;
            }
            $user->is_sewout = $status;

            if (session()->has('timezone')) {
                $user->timezone = session()->get('timezone');
            }
            if (session()->has('tz_string')) {
                $user->timezone_string = session()->get('tz_string');
            }
            $user->save();
            $cust_id = $user->id + 450;
            $user->v_cust_id = 'PM' . str_pad($cust_id, 5, "0", STR_PAD_LEFT);
            $user->save();

            $adminNotificationSetting = OrderNotificationSettings::get();
            $notificationsetting = new OrderNotificationSettings;
            $notificationsetting->customer_id = $user->id;
            $notificationsetting->is_email_inprocess_active = OrderNotificationSettings::where(['is_email_inprocess_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_ready_active = OrderNotificationSettings::where(['is_email_ready_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_cancelled_active = OrderNotificationSettings::where(['is_email_cancelled_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_edit_request_cancelled_active = OrderNotificationSettings::where(['is_email_edit_request_cancelled_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_quote_recieved_active = OrderNotificationSettings::where(['is_email_quote_recieved_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->is_email_paid_active = OrderNotificationSettings::where(['is_email_paid_active' => 1])->count() >= 1 ? 1 : 0;
            $notificationsetting->save();
        }

        // login the user
        Auth::guard('web')->login($user, true);

        return $this->sendSuccessResponse();
    }

    private function isProviderAllowed($driver) {
        return in_array($driver, $this->providers) && config()->has("services.{$driver}");
    }

}
