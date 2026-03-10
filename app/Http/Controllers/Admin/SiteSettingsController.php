<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests;
use App\Models\SiteSettings;
use App\Models\ApiSetting;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Carbon\Carbon;
use Hash,
    Mail,
    Session,
    Redirect,
    Auth,
    Validator,
    Excel,
    Cookie,
    DB,
    Config;
use Hashids\Hashids;
use App\Models\EmailTemplate;
use App\Models\Customers;
use App\Models\OrderNotificationSettings;

class SiteSettingsController extends BaseController {

    public function __construct() {
        $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user->e_user_type != 'Admin') {
                return redirect(ADMIN_PATH . 'dashboard');
            }
            return $next($request);
        });
    }

    public function getIndex() {
        $records = SiteSettings::first();
        $api_records = ApiSetting::where('key', 'stripe')->first();
        $paypal_record = ApiSetting::where('key', 'paypal')->first();
        $list = Customers::selectRaw('SUM(is_sewout) as status, COUNT(id) as customer')->first();
        $status = 0;
        if ($list->status == $list->customer) {
            $status = 1;
        }
        $id = $records['id'];
        if (Input::all()) {
            $inputs = Input::all();
            if (empty($records)) {
                $records = new SiteSettings;
            }

            $records->v_address = trim($inputs['v_address']);
            $records->v_phone = trim($inputs['v_phone']);
            $records->v_email = trim($inputs['v_email']);
            $records->v_copyright_text = trim($inputs['v_copyright_text']);
            $records->v_facebook_link = trim($inputs['v_facebook_link']) == '' ? null : trim($inputs['v_facebook_link']);
            $records->v_linkedin_link = trim($inputs['v_linkedin_link']) == '' ? null : trim($inputs['v_linkedin_link']);
            $records->v_twitter_link = trim($inputs['v_twitter_link']) == '' ? null : trim($inputs['v_twitter_link']);
            $records->v_instagram_link = trim($inputs['v_instagram_link']) == '' ? null : trim($inputs['v_instagram_link']);
            $records->v_youtube_link = trim($inputs['v_youtube_link']) == '' ? null : trim($inputs['v_youtube_link']);
            $records->free_limit = isset($inputs['free_limit']) && trim($inputs['free_limit']) != '' ? trim($inputs['free_limit']) : null;
            $records->updated_at = Carbon::now();

            if ($records->save()) {
                return json_encode(['status' => 'TRUE']);
            }
        } else {
            $record = OrderNotificationSettings::get();
            return View('admin.site_settings.index', array('title' => 'Site Settings', 'records' => $records, 'is_sewout' => $status, 'record' => $record, 'api_records' => $api_records, 'paypal_record' => $paypal_record));
        }
    }

    public function freeLimitSetting() {
        $records = SiteSettings::first();
        if (Input::all()) {
            $inputs = Input::all();
            if (empty($records)) {
                $records = new SiteSettings;
            }

            $records->free_limit = trim($inputs['free_limit']) == '' ? null : trim($inputs['free_limit']);
            $records->updated_at = Carbon::now();

            if ($records->save()) {
                return json_encode(['status' => 'TRUE']);
            }
        }
    }

    public function getAPISetting() {
        $records = ApiSetting::where('key', 'stripe')->first();
        if (Input::all()) {
            $inputs = Input::all();
            if (empty($records)) {
                $records = new ApiSetting;
            }
            $data = [];
            $status = 'sandbox';
            if (isset($inputs['stripe_mode']) && $inputs['stripe_mode'] != '' && $inputs['stripe_mode'] == "live") {
                $status = 'live';
            }
            if ((isset($inputs['sandbox_public']) && $inputs['sandbox_public'] != '') && (isset($inputs['sandbox_secret']) && $inputs['sandbox_secret'] != '') && (isset($inputs['live_public']) && $inputs['live_public'] != '') && (isset($inputs['live_secret']) && $inputs['live_secret'] != '')) {
                $records->key = 'stripe';
                $records->payment_mode = $status;
                $data['sandbox'] = array(
                    'public' => $inputs['sandbox_public'],
                    'secret' => $inputs['sandbox_secret'],
                );

                $data['live'] = array(
                    'public' => $inputs['live_public'],
                    'secret' => $inputs['live_secret'],
                );

                $records->value = json_encode($data);
                if ($records->save()) {
                    return json_encode(['status' => 'TRUE']);
                }
            }
        } else {
            return View('admin.api_setting.api_setting', array('title' => 'API Settings', 'records' => $records));
        }
    }

    public function getPayPalAPISetting() {
        $records = ApiSetting::where('key', 'paypal')->first();
        if (Input::all()) {
            $inputs = Input::all();
            if (empty($records)) {
                $records = new ApiSetting;
            }
            $data = [];
            $status = 'sandbox';
            if (isset($inputs['paypal_mode']) && $inputs['paypal_mode'] != '' && $inputs['paypal_mode'] == "live") {
                $status = 'live';
            }
            if ((isset($inputs['paypal_sandbox_username']) && $inputs['paypal_sandbox_username'] != '') && (isset($inputs['paypal_sandbox_client_id']) && $inputs['paypal_sandbox_client_id'] != '') && (isset($inputs['paypal_sandbox_client_secret']) && $inputs['paypal_sandbox_client_secret'] != '') && (isset($inputs['paypal_live_username']) && $inputs['paypal_live_username'] != '') && (isset($inputs['paypal_live_client_id']) && $inputs['paypal_live_client_id'] != '') && (isset($inputs['paypal_live_client_secret']) && $inputs['paypal_live_client_secret'] != '')) {
                $records->key = 'paypal';
                $records->payment_mode = $status;
                $data['sandbox'] = array(
                    'username' => $inputs['paypal_sandbox_username'],
                    'client_id' => $inputs['paypal_sandbox_client_id'],
                    'client_secret' => $inputs['paypal_sandbox_client_secret'],
                );

                $data['live'] = array(
                    'username' => $inputs['paypal_live_username'],
                    'client_id' => $inputs['paypal_live_client_id'],
                    'client_secret' => $inputs['paypal_live_client_secret'],
                );

                $records->value = json_encode($data);
                if ($records->save()) {
                    return json_encode(['status' => 'TRUE']);
                }
            }
        } else {
            return View('admin.api_setting.api_setting', array('title' => 'API Settings', 'records' => $records));
        }
    }

    public function sewOutStatusChanges($id = '', Request $request) {
        $status = $request->status;
        if ($id == '') {
            $result = Customers::where('is_sewout', '!=', $status)->update(array('is_sewout' => $status));
        } else if ($id != '') {
            $result = Customers::where('v_cust_id', '=', $id)->update(array('is_sewout' => $status));
        } else {
            return 'FALSE';
        }
        if ($result > 0) {
            return 'TRUE';
        } else {
            return 'FALSE';
        }
    }

    public function changeNotificationSetting(Request $request, $name) {
        if ($request->status == 0) {
            $status = 1;
        } else {
            $status = 0;
        }
        if (isset($request->id)) {
            $hashids = new Hashids();
            $id = $hashids->decode($request->id)[0];
            $record = OrderNotificationSettings::where('customer_id', $id)->first();
            if (empty($record)) {
                $record = new OrderNotificationSettings();
                $record->customer_id = $id;
            }
            $record->$name = $request->status;
            $record = $record->save();
        } else {
            $record = OrderNotificationSettings::where($name, '=', $status)->update(array($name => $request->status));
        }

        if ($record) {
            return "True";
        } else {
            return "False";
        }
    }

    public function changeSocialSinginSetting(Request $request, $name) {
        $records = SiteSettings::first();
        if ($request->status == 0) {
            $status = 1;
        } else {
            $status = 0;
        }
        if (isset($records['id'])) {
            $record = SiteSettings::where('id', $records['id'])->update(array($name => $request->status));
        } else {
            $record->$name = $request->status;
            $record->save();
        }

        if ($record) {
            return "True";
        } else {
            return "False";
        }
    }

    public function checkPassword(Request $request) {
        $data = $request->all();
        $admindata = auth()->guard('admin')->user();
        if (Hash::check($data['password'], $admindata->password)) {
            return 'TRUE';
        } else {
            $data['status'] = 'PASSWORD_ERROR';
            $data['error_message'] = 'You are not authenticate to change the payment API settings.';
            return $data;
        }
    }

}
