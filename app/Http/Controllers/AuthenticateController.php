<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Carbon\Carbon;
use App\Models\Customers;
use App\Models\SiteSettings;
use App\Models\CustomerLoginLogs;
use App\Models\EmailTemplate,
    App\Models\Notifications,
    App\Models\SavedCard,
    App\Models\AdminUserTimeTracking,
    App\Models\OrderTransactions,
    App\Models\News,
    App\Models\Feedback,
    App\Models\FeedbackSubmit,
    App\Models\Promocodes,
    App\Models\OrderNotificationSettings;
use App\Models\AdminUserWorkTimeTracking;
use App\Models\OrderComments;
use App\Models\DesignSettings;
use App\Models\AddToCart;
use App\Models\CustomerDashboard;
use App\Jobs\SendEmailJob;
use Hash,
    Mail,
    Session,
    Redirect,
    Auth,
    Validator,
    DB,
    Config,
    View,
    Storage,
    DateTime,
    DateTimeZone,
    URL;
use App\Models\Orders;
use App\Models\Sewout;
use App\Models\SewoutPriceSettings;
use App\Models\OrderDetail;
use App\Models\OrderUpdates;
use App\Models\Messages;
use App\Models\LoginImages;
use App\Models\Admin;
use App\Models\Cms;
use App\Models\MonthlyPaymentInvoice;
use Hashids\Hashids;
use Illuminate\Support\Facades\Crypt;
use Intervention\Image\Facades\Image;
use PDF;

class AuthenticateController extends Controller {

    public function index(Request $request) {
        $data = $request->all();
        $token = isset($data['token']) ? $data['token'] : '';
        if (!empty($token)) {
            $userData = Customers::where('admin_link_login_token', $token)->first();
            if (isset($userData) && !empty($userData)) {
                if (isset($userData) && $userData->is_archived == '1') {
                    Session::remove('msg');
                    Session::flash('login_error', 'Your account is inactive, Please contact support!');
                    return redirect(SITE_URL . 'login');
                    exit;
                }
                if (isset($userData) && $userData->e_status == '1') {
                    if ($userData->admin_link_login_token_count >= 3) {
                        Session::remove('msg');
                        Session::flash('login_error', 'Your Login URL has been expired. To regenerate email us at support@primedigitizing.com.');
                        return redirect(SITE_URL . 'login');
                        exit;
                    }
                    $id = $userData->id;
                    auth()->guard('web')->logout();
                    if (Auth::guard('web')->loginUsingId($id, true)) {
                        $ip = $this->getClientIPaddress();
                        $loginUser = $userData;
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
                        $loginUser->increment('admin_link_login_token_count');
                        $loginUser->save();
                        return redirect('dashboard');
                    }
                } else {
                    if (!isset($userData)) {
                        Session::remove('msg');
                        Session::flash('login_error', ERR_PWS);
                        return redirect(SITE_URL . 'login');
                        exit;
                    } else {
                        Session::remove('msg');
                        Session::flash('login_error', 'Your account is inactivated. To reactivate your account email us at support@primedigitizing.com.');
                        return redirect(SITE_URL . 'login');
                        exit;
                    }
                }
            } else {
                Session::remove('msg');
                Session::flash('login_error', ERR_PWS);
                return redirect(SITE_URL . 'login');
                exit;
            }
        }
        $request->session()->put('url.intended', URL::previous());

        $cmsPages = Cms::find(10);

        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;

        $request->session()->put('loginurl', URL::previous());
        if ($request->isMethod('get') && $request->redirect) {
            $request->session()->put('loginurl', SITE_URL . $request->redirect);
        }
        $records = SiteSettings::first();
        if (Auth::check()) {
            redirect(url()->previous());
        }
        $image = LoginImages::where('e_status', '1')->inRandomOrder()->first();
        if (!empty($image)) {
            if (Storage::disk('s3')->exists(BANNERS_PATH . '/' . $image['v_image'])) {
                $image = \App\Http\Controllers\AuthenticateController::getURI($image['v_image'], 'banner');
            }
        }
        return view('login', array('meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'records' => $records, 'image' => $image));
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

    public function register(Request $request) {
// $request->session()->put('url.intended', url()->previous());
// if (Auth::check()) {
//     redirect(url()->previous());
// }
        $records = SiteSettings::first();
        return view('register', array('meta_title' => 'Register', 'records' => $records));
    }

    public function login(Request $request) {
        $data = $request->all();
        $ip = $this->getClientIPaddress();
        if ($data) {
            $remember = ($request->has('remember')) ? true : false;
            if ($remember) {
                Session::put('remember', 'yes');
            }

            $fieldType = 'v_email';
            $fieldCCType = 'v_cc_email';
//            $fieldType = filter_var($data['username'], FILTER_VALIDATE_EMAIL) ? 'v_email' : 'username';
            $validator = Validator::make($data, [
                        "username" => 'required',
                        "password" => 'required',
            ]);

            if ($validator->fails()) {
                if ($request->ajax()) {
                    $result['success'] = 'valid_error';
                    $result['errors'] = $validator->getMessageBag()->toArray();
                    return $result;
                } else {
                    return redirect()->back()->withErrors($validator)->withInput($request->input());
                }
            } else {
                $userData = Customers::where($fieldType, $data['username'])->orWhere($fieldCCType, $data['username'])->first();
                if (isset($userData) && $userData->is_archived == '1') {
                    if ($request->ajax()) {
                        $result['success'] = 'inactive';
                        $result['error'] = 'Your account is inactive, Please contact support!';
                        return $result;
                    } else {
                        Session::remove('msg');
                        Session::flash('login_error', 'Your account is inactive, Please contact support!');
                        return redirect(SITE_URL . 'login');
                        exit;
                    }
                }
                if (isset($userData) && $userData->e_status == '1') {
                    if ($data['username'] == $userData->v_cc_email) {
                        $data['username'] = $userData->v_email;
                    }
                    $record = Auth::guard('web')->attempt([$fieldType => $data['username'], 'password' => $data['password'], 'e_status' => '1', 'is_archived' => '0'], $remember);
                    if (!empty($record)) {

// Last log of login
                        $loginUser = Customers::where($fieldType, $data['username'])->first();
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
                        $loginLogs = new CustomerLoginLogs;
                        $loginLogs->i_customer_id = $loginUser->id;
                        $loginLogs->d_time = date("Y-m-d H:i:s");
                        $loginLogs->v_ip_address = $ip;
                        $loginLogs->v_ip_address_location = json_encode($location);
                        if ($request->session()->has('timezone')) {
                            $loginLogs->timezone = $request->session()->get('timezone');
                        }
                        if ($request->session()->has('tz_string')) {
                            $loginLogs->timezone_string = $request->session()->get('tz_string');
                        }
                        $loginLogs->save();

                        $count = CustomerLoginLogs::where('i_customer_id', $loginUser->id)->count();
                        if ($count >= 10) {
                            CustomerLoginLogs::where('i_customer_id', $loginUser->id)->orderBy('id', 'asc')->first()->delete();
                        }

                        if (Session::has('place_order_data') && !empty(Session::get('place_order_data'))) {
                            if ($request->ajax()) {
                                $result['success'] = 'true';
                                $result['url'] = SITE_URL . 'place-order-after-login';
                                return $result;
                            } else {
                                return redirect('place-order-after-login');
                            }
                        } elseif (Session::has('vector_place_order_data') && !empty(Session::get('vector_place_order_data'))) {
                            if ($request->ajax()) {
                                $result['success'] = 'true';
                                $result['url'] = SITE_URL . 'vector-place-order-after-login';
                                return $result;
                            } else {
                                return redirect('vector-place-order-after-login');
                            }
                        }

                        if (Session::has('download_sample_id')) {
                            if ($request->ajax()) {
                                $result['success'] = 'true';
                                $result['url'] = SITE_URL . 'download-sample-art/' . session('download_sample_id');
                                return $result;
                            } else {
                                return redirect('dashboard');
                            }
                        }
                        if ($request->session()->has('loginurl')) {
                            if ($request->session()->get('loginurl') == SITE_URL) {
                                if ($request->ajax()) {
                                    $result['success'] = 'true';
                                    $result['url'] = SITE_URL . 'dashboard';
                                    return $result;
                                } else {
                                    return redirect('dashboard');
                                }
                            }
                            if ($request->ajax()) {
                                $result['success'] = 'true';
                                $result['url'] = $request->session()->get('loginurl');
                                return $result;
                            } else {
                                return redirect($request->session()->get('loginurl'));
                            }
                        }
                        if ($request->session()->has('url.intended')) {
                            if ($request->session()->get('url.intended') == SITE_URL) {
                                if ($request->ajax()) {
                                    $result['success'] = 'true';
                                    $result['url'] = SITE_URL . 'dashboard';
                                    return $result;
                                } else {
                                    return redirect('dashboard');
                                }
                            }
                            if ($request->ajax()) {
                                $result['success'] = 'true';
                                $result['url'] = $request->session()->get('url.intended');
                                return $result;
                            } else {
                                return redirect($request->session()->get('url.intended'));
                            }
                        }

                        if ($request->ajax()) {
                            $result['success'] = 'true';
                            $result['url'] = SITE_URL . 'dashboard';
                            return $result;
                        } else {
                            return redirect('dashboard');
                        }
                    } else {
                        if ($request->ajax()) {
                            $result['success'] = 'false';
                            $result['error'] = ERR_PWS;
                            return $result;
                        } else {
                            Session::remove('msg');
                            Session::flash('login_error', ERR_PWS);
                            return redirect(SITE_URL . 'login');
                            exit;
                        }
                    }
                } else {
                    if (!isset($userData)) {
                        if ($request->ajax()) {
                            $result['success'] = 'false';
                            $result['error'] = ERR_PWS;
                            return $result;
                        } else {
                            Session::remove('msg');
                            Session::flash('login_error', ERR_PWS);
                            return redirect(SITE_URL . 'login');
                            exit;
                        }
                    } else {
                        if ($request->ajax()) {
                            $result['success'] = 'inactive';
                            $result['error'] = 'Your account is inactivated. To reactivate your account email us at support@primedigitizing.com.';
                            return $result;
                        } else {
                            Session::remove('msg');
                            Session::flash('login_error', 'Your account is inactivated. To reactivate your account email us at support@primedigitizing.com.');
                            return redirect(SITE_URL . 'login');
                            exit;
                        }
                    }
                }
            }
        }
    }

    public function signup(Request $request) {

        if ($request->isMethod('post')) {
            $data = $request->all();
            $ip = $this->getClientIPaddress();
            $validator = Validator::make($data, [
                        "email" => 'required|unique:customers,v_email,NULL,id,deleted_at,NULL',
//                        "username" => 'required|unique:customers,username,NULL,id,deleted_at,NULL',
                        "firstname" => 'required',
                        "lastname" => 'required',
                        "password" => 'required',
                        'g_recaptcha_response' => 'required|recaptcha',
//                        "phone" => 'required',
//'g-recaptcha-response' => 'required|recaptcha'
            ]);

            if ($validator->fails()) {
                if ($request->ajax()) {
                    $result['success'] = 'false';
                    $result['errors'] = $validator->getMessageBag()->toArray();
                    return $result;
                } else {
                    return redirect()->back()->withErrors($validator)->withInput($request->input());
                }
            } else {
                if (isset($data['g_recaptcha_response'])) {
                    $record = new Customers;
                    $record->v_email = $data['email'];
                    $record->v_firstname = $data['firstname'];
                    $record->username = null;
                    $record->v_lastname = $data['lastname'];
                    $record->password = Hash::make($data['password']);
                    $record->v_phone = null;
                    $record->v_signup_ip = $ip;
                    $location = \Location::get($ip);
                    unset($location->driver);
                    if (!empty($location)) {
                        $record->v_last_ip_location = json_encode($location);
                    }

                    $sign_location = \Location::get($ip);
                    unset($sign_location->driver);
                    if (!empty($sign_location)) {
                        $record->v_signup_ip_location = json_encode($sign_location);
                    }

                    $list = Customers::selectRaw('SUM(is_sewout) as status, COUNT(id) as customer')->first();
                    $status = 0;
                    if ($list->status == $list->customer) {
                        $status = 1;
                    }

                    $record->is_sewout = $status;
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
                        $cust_id = $record->id + 450;
                        $record->v_cust_id = 'PM' . str_pad($cust_id, 5, "0", STR_PAD_LEFT);

                        $email_verification_token = str_random(32);
                        $record->v_email_verification_token = $email_verification_token;
                        $record->save();

//add subcription on mailgun
                        $mgClient = $this->getMailgunClient();
//                        $mailing_list = CONTACT_EMAIL_ID;
                        $mailing_list = SUPPORT_EMAIL_ID;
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
                        $mail_result_list = $mgClient->mailingList()->member()->createMultiple($mailing_list, $members);
// $objEmailTemplate = EmailTemplate::find(20)->toArray();
// $strTemplate = $objEmailTemplate['t_email_content'];
// $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
// $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
// $strTemplate = str_replace('[VERIFICATION_LINK]', SITE_URL . 'email-verify/' . $email_verification_token, $strTemplate);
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
//for verify link
// $mail_result = $mgClient->messages()->send($domain, array(
//     'from'	=> SITE_NAME.' '. CONTACT_EMAIL_ID,
//     'to'	=> $recipient,
//     'subject' => 'Verify Email Address for the user account',
//     'o:testmode' => $mode,
//     'template' => VERIFY_LINK,
//     'v:USERNAME' => $record->v_firstname,
//     'v:VERIFY_LINK' => 'https://digitizingservicesusa.com/email-verify/' . $email_verification_token,
// ));
// for welcome message
                            $mail_result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . CONTACT_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                'subject' => 'HORRAY! You made it!',
                                'o:testmode' => $mode,
                                'template' => WELCOME_TO_MELCO,
                                'v:USERNAME' => $record->v_firstname,
                                'v:VERIFY_LINK' => SITE_URL . 'email-verify/' . $email_verification_token,
                            ));
                        }

//                        if (Session::has('place_order_data') && !empty(Session::get('place_order_data'))) {
//                            auth()->loginUsingId($record->id, true);
//                            return redirect('place-order-after-login');
//                        }

                        Session::remove('msg');

                        $login_record = Auth::guard('web')->attempt(['v_email' => $data['email'], 'password' => $data['password'], 'e_status' => '1', 'is_archived' => 0]);
                        if (!empty($login_record)) {

// Last log of login
                            $loginUser = Customers::where('v_email', $data['email'])->first();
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
                            $loginLogs = new CustomerLoginLogs;
                            $loginLogs->i_customer_id = $loginUser->id;
                            $loginLogs->d_time = date("Y-m-d H:i:s");
                            $loginLogs->v_ip_address = $ip;
                            $loginLogs->v_ip_address_location = json_encode($location);
                            if ($request->session()->has('timezone')) {
                                $loginLogs->timezone = $request->session()->get('timezone');
                            }
                            if ($request->session()->has('tz_string')) {
                                $loginLogs->timezone_string = $request->session()->get('tz_string');
                            }
                            $loginLogs->save();

//Session::put('timezone', $request->tz);

                            if (Session::has('place_order_data') && !empty(Session::get('place_order_data'))) {
                                auth()->loginUsingId($record->id, true);
                                if ($request->ajax()) {
                                    $result['success'] = 'true';
                                    $result['url'] = SITE_URL . 'place-order-after-login';
                                    return $result;
                                } else {
                                    return redirect('place-order-after-login');
                                }
                            } elseif (Session::has('vector_place_order_data') && !empty(Session::get('vector_place_order_data'))) {
                                auth()->loginUsingId($record->id, true);
                                if ($request->ajax()) {
                                    $result['success'] = 'true';
                                    $result['url'] = SITE_URL . 'vector-place-order-after-login';
                                    return $result;
                                } else {
                                    return redirect('vector-place-order-after-login');
                                }
//return redirect('vector-place-order-after-login');
                            }

                            if (Session::has('download_sample_id')) {
                                if ($request->ajax()) {
                                    $result['success'] = 'true';
                                    $result['url'] = SITE_URL . 'download-sample-art/' . session('download_sample_id');
                                    return $result;
                                } else {
                                    return redirect('dashboard');
                                }
//return redirect('download-sample-art/' . session('download_sample_id'));
                            }

                            if ($request->session()->has('url.intended')) {
                                if ($request->session()->get('url.intended') == SITE_URL) {
                                    if ($request->ajax()) {
                                        $result['success'] = 'true';
                                        $result['url'] = SITE_URL . 'dashboard';
                                        return $result;
                                    } else {
                                        return redirect('dashboard');
                                    }
//return redirect('dashboard');
                                }
                                if ($request->ajax()) {
                                    $result['success'] = 'true';
                                    $result['url'] = $request->session()->get('url.intended');
                                    return $result;
                                } else {
                                    return redirect($request->session()->get('url.intended'));
                                }
//return redirect($request->session()->get('url.intended'));
                            }

                            if ($request->ajax()) {
                                $result['success'] = 'true';
                                $result['url'] = SITE_URL . 'dashboard';
                                return $result;
                            } else {
                                return redirect('dashboard');
                            }
                        } else {
                            if ($request->ajax()) {
                                $result['success'] = 'false';
                                $result['error'] = ERR_PWS;
                                return $result;
                            } else {
                                Session::remove('msg');
                                Session::flash('login_error', ERR_PWS);
                                return redirect(SITE_URL . 'login');
                                exit;
                            }
                        }

                        /* if ($request->ajax()) {
                          $result['signup_message'] = 'You have successfully registered. Please check your registered email for email verification.';
                          $result['success'] = 'true';
                          $result['url'] = SITE_URL . 'login';
                          return $result;
                          } else {
                          Session::flash('signup_message', 'You have successfully registered. Please check your registered email for email verification.');
                          return redirect(SITE_URL . 'login');
                          } */
                    }
                } else {
                    $result['success'] = 'false';
                    $result['errors'] = 'Please ensure that you are a human!';
                    return $result;
                }
            }
        } else {
            $image = LoginImages::where('e_status', '1')->inRandomOrder()->first();
            if (!empty($image)) {
                if (Storage::disk('s3')->exists(BANNERS_PATH . '/' . $image['v_image'])) {
                    $image = \App\Http\Controllers\AuthenticateController::getURI($image['v_image'], 'banner');
                }
            }
            $records = SiteSettings::first();
            return view('register', array('meta_title' => 'Register', 'image' => $image, 'records' => $records));
        }
    }

    public function sendVerificationEmail($type = '') {
        $record = auth()->guard('web')->user();
        $email_verification_token = str_random(32);
        $record->v_email_verification_token = $email_verification_token;
        $record->save();

        $objEmailTemplate = EmailTemplate::find(20)->toArray();
        $strTemplate = $objEmailTemplate['t_email_content'];
        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
        $strTemplate = str_replace('[VERIFICATION_LINK]', SITE_URL . 'email-verify/' . $email_verification_token, $strTemplate);
        $strTemplate = str_replace('[USERNAME]', $record->v_firstname, $strTemplate);

        if ($type == 'edited') {
            $sendEmailData['email'] = $record->v_edited_email;
        } else {
            $sendEmailData['email'] = $record->v_email;
        }

        $sendEmailData['from'] = CONTACT_EMAIL_ID;
        $sendEmailData['from_name'] = SITE_NAME;
        $sendEmailData['strTemplate'] = $strTemplate;
        $sendEmailData['subject'] = $objEmailTemplate['v_template_subject'];

        $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
        dispatch($sendEmail);

        Session::flash('account_success_message', 'The verification link sent to your email address.');
        return redirect('/my-account');
    }

    public function emailVerify($code) {
        $record = Customers::where('v_email_verification_token', $code)->first();
        if (isset($record->id)) {
            $record->e_email_verification = '1';
            $record->v_email_verification_token = null;
            $record->v_email = $record->v_edited_email !== null ? $record->v_edited_email : $record->v_email;
            $record->v_edited_email = null;
            $record->save();

            if (auth()->guard('web')->check()) {
                Session::flash('account_success_message', 'Your email address verified.');
                return redirect('dashboard');
            } else {
                Session::flash('login_success', 'Your email address verified.');
                return redirect('login');
            }
        }
        if (auth()->guard('web')->check()) {
            Session::flash('account_error_message', 'Please try again later.');
            return redirect('dashboard');
        } else {
            Session::flash('login_error', 'Please try again later.');
            return redirect('login');
        }
    }

    public function setupUser($code) {
        $record = Customers::where('user_login_token', $code)->first();
        if (isset($record->id) && $record->username == '') {
            $hashids = new Hashids();
            return view('setup-user', ['title' => 'Setup User Details', 'meta_title' => 'Setup User Details', 'user_id' => $hashids->encode($record->id)]);
        }
        if (auth()->guard('web')->check()) {
            Session::flash('account_error_message', 'Please try again later.');
            return redirect('my-account');
        } else {
            Session::flash('login_error', 'Please try again later.');
            return redirect('login');
        }
    }

    public function SetUserDetails(Request $request, $id) {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $hashids = new Hashids();
            $id = $hashids->decode($id)[0];
            $record = Customers::find($id);

            if ($record) {
                $validator = Validator::make($data, [
                            "username" => 'required|unique:customers,username,NULL,id,deleted_at,NULL',
                            "password" => 'required',
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput($request->input());
                } else {
                    $record->username = $data['username'];
                    $record->password = Hash::make($data['password']);
                    $record->save();
                    Session::flash('signup_message', 'User details updated.');
                    return redirect(SITE_URL . 'login');
                }
            } else {
                
            }
        }
    }

    public function logout() {
        Session::put('timezone', '');
        Session::put('tz_string', '');

        auth()->guard('web')->logout();
        return redirect(SITE_URL);
    }

    public function editAccount(Request $request) {
        $user = auth()->guard('web')->user();

        $data = explode("$$", $user->v_address_line_1);
        if (count($data) > 1) {
            $user->v_address_line_1 = $data[0];
            $user->v_address_line_2 = ($data[1] ? $data[1] : '');
            $user->v_city = ($data[2] ? $data[2] : '');
            $user->v_state = ($data[3] ? $data[3] : '');
            $user->v_zipcode = ($data[4] ? $data[4] : '');
        }

        $states = $this->getStates();
        return view('authenticate.edit-account', ['title' => 'Edit Account', 'meta_title' => 'Edit Account', 'user' => $user, 'states' => $states]);
    }

    public function myAccount(Request $request) {
        $user = auth()->guard('web')->user();
        $hashids = new Hashids();
        $cards = SavedCard::where(['i_customer_id' => $user->id])->select('id', 'v_stripe_card_id')->whereNull('deleted_at')->orderBy('id', 'desc')->get()->toArray();
        $customer = Customers::where(['id' => $user->id])->select('stripe_customer_id')->first();
        $PMCards = [];
        if (isset($cards) && !empty($cards)) {
//            foreach ($user->saved_card as $key => $cards):
//                $user->saved_card[$key]['card_id'] = $hashids->encode($cards->id);
//            endforeach;

            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

            /* if (env('PAYMENT_MODE') == 'sandbox') {
              $secretKey = getStripeKey(env('PAYMENT_MODE'), 'secret');
              } else {
              $secretKey = getStripeKey(env('PAYMENT_MODE'), 'secret');
              } */
            $secretKey = getStripeKey('secret');
            \Stripe\Stripe::setApiKey($secretKey);

            $errorMessage = '';

            try {
//                $cards = \Stripe\Customer::allSources($cards['v_stripe_cust_id'], ['object' => 'card']);
                $PaymentMethods = \Stripe\PaymentMethod::all([
                            'customer' => $customer->stripe_customer_id,
                            'type' => 'card',
                ]);

                if (isset($PaymentMethods) && !empty($PaymentMethods)) {
                    foreach ($PaymentMethods as $key => $PaymentMethod) {
                        $PMCards[$key]['id'] = $PaymentMethod->id;
                        $PMCards[$key]['last4'] = $PaymentMethod->card->last4;
                        $PMCards[$key]['brand'] = $PaymentMethod->card->brand;
                        if (isset($cards[$key]) && $PaymentMethod->id == $cards[$key]['v_stripe_card_id']) {
                            $PMCards[$key]['id'] = $hashids->encode($cards[$key]['id']);
                        }
                    }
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
        }
        if ($request->isMethod('post')) {
            $oldData = $user->toArray();

            $data = $request->all();

            $emailChanged = false;
            $usernameChanged = false;

            if ($user->v_email != $data['v_email']) {
                $user->v_edited_email = $data['v_email'];
                $email_verification_token = str_random(32);
                $user->v_email_verification_token = $email_verification_token;
//add subcription on mailgun
                $mgClient = $this->getMailgunClient();
                $mailing_list = CONTACT_EMAIL_ID;
                $recipient = $data['v_email'];
                $name = $user->v_firstname;
                $vars = array(
                    'id' => $user->id,
                );
                $result = $mgClient->mailingList()->member()->create($mailing_list, $recipient, $name, $vars);
                $emailChanged = true;
            }
            if ($user->username != $data['username']) {
                $usernameChanged = true;
            }
            if ($usernameChanged == true) {
                $validator = Validator::make($data, [
                            "username" => 'required|unique:customers,username,NULL,id,deleted_at,NULL',
                            "v_cc_email" => 'required|unique:customers,v_cc_email,NULL,id,deleted_at,NULL',
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput($request->input());
                } else {
                    $user->username = $data['username'];
                }
            }

            $user->v_firstname = $data['v_firstname'];
            $user->v_lastname = $data['v_lastname'];
            $user->v_cc_email = $data['v_cc_email'];
            $user->v_phone = trim($data['v_phone']) != '' ? $data['v_phone'] : null;
            if (isset($data['password']) && $data['password'] != '') {
                $user->password = Hash::make($data['password']);
            }

            $user->v_address_line_1 = trim($data['v_address_line_1']) != '' ? $data['v_address_line_1'] . '$$' : '$$';
            $user->v_address_line_1 .= trim($data['v_address_line_2']) != '' ? $data['v_address_line_2'] . '$$' : '$$';
            $user->v_address_line_1 .= trim($data['v_city']) != '' ? $data['v_city'] . '$$' : '$$';
            $user->v_address_line_1 .= trim($data['v_state']) != '' ? $data['v_state'] . '$$' : '$$';
            $user->v_address_line_1 .= trim($data['v_zipcode']) != '' ? $data['v_zipcode'] . '$$' : '$$';
//$user->v_address_line_1 = trim($data['v_address_line_1']) != '' ? $data['v_address_line_1'] : null;
            $user->v_city = trim($data['v_city']) != '' ? $data['v_city'] : '';
            $user->v_company_name = trim($data['v_company_name']) != '' ? $data['v_company_name'] : null;
            $user->v_comp_phone = trim($data['v_comp_phone']) != '' ? $data['v_comp_phone'] : null;
            $user->v_comp_email = trim($data['v_comp_email']) != '' ? $data['v_comp_email'] : null;

            if ($user->save()) {

                $this->customerUpdateLog($oldData, $user->toArray());

                if ($emailChanged) {
                    $mail_result_list = $mgClient->mailingList()->member()->create($mailing_list, $recipient, $name, $vars);

// $objEmailTemplate = EmailTemplate::find(20)->toArray();
// $strTemplate = $objEmailTemplate['t_email_content'];
// $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
// $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
// $strTemplate = str_replace('[VERIFICATION_LINK]', SITE_URL . 'email-verify/' . $email_verification_token, $strTemplate);
// $strTemplate = str_replace('[USERNAME]', $user->v_firstname, $strTemplate);
// $sendEmailData['email'] = $user->v_edited_email;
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
                        $recipient = $user->v_edited_email;
                        $recipient_cc = $user->v_cc_email;
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $mail_result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . CONTACT_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'Verify your email address',
                            'o:testmode' => $mode,
                            'template' => VERIFY_LINK,
                            'v:USERNAME' => $user->v_firstname,
                            'v:VERIFY_LINK' => SITE_URL . 'email-verify/' . $email_verification_token,
                        ));
                    }
                    Session::flash('account_success_message', 'Profile updated. <strong>Please verify your email address to update your email address.</strong>');
                } else {
// $SPApiClient = $this->getEmailClient();
// $user->v_email = 'test1111@gmail.com';
// $EmailDetails = $SPApiClient->getEmailInfo(ADDRESS_BOOK_ID, $user->v_email);
// $variables = array(
//     'phone' => $user->v_phone,
//     'name' => $user->v_firstname,
// );
// $SPApiClient->updateEmailVariables(ADDRESS_BOOK_ID, $user->v_email, $variables);
                    $siteSettings = \App\Models\SiteSettings::first();
                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                        $mgClient = $this->getMailgunClient();
                        $domain = $this->getMailgunDomain();
                        $recipient = $user->v_email;
                        $recipient_cc = $user->v_cc_email;
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . CONTACT_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'Your account details updated with Prime Digitizing',
                            'o:testmode' => $mode,
                            'template' => ACCOUNT_DETAILS_UPDATED,
                            'v:FIRST_NAME' => $user->v_firstname,
                            'v:LAST_NAME' => $user->v_lastname,
                            'v:MOBILE' => $user->v_phone,
                            'v:EMAIL_ADDRESS' => (string) $user->v_email,
                            'v:USERNAME' => $user->v_firstname,
                            'v:COMPANY_NAME' => (string) $user->v_company_name,
                        ));
                    }
                    Session::flash('account_success_message', 'Profile updated.');
                }

                return redirect(SITE_URL . 'my-account');
            } else {
                Session::flash('account_error_message', 'Please try again later.');
                return redirect(SITE_URL . 'my-account');
            }
        }
//$user->v_address_line_1 = str_replace('$$', ' ', $user->v_address_line_1);
        $states = $this->getStates();
        return view('authenticate.my-account', ['title' => 'My Account', 'meta_title' => 'My Account', 'user' => $user, 'states' => $states, 'cards' => $cards, 'PMCards' => $PMCards]);
    }

    public function changeOldPassword(Request $request) {
        $user = auth()->guard('web')->user();
        $user = Customers::where('id', $user->id)->first();
        $data = $request->all();
        $validator = Validator::make($data, [
                    "new_password" => 'required',
                    "confirm_password" => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->input());
        } else {
            if (!isset($request->current_password)) {
                $record = Customers::find($user->id);
                $record->password = Hash::make($data['new_password']);
                $record->save();
                Session::flash('success_message', 'Password has been changed.');
                return redirect('my-account');
            } else {
                if (Hash::check($request->current_password, $user->password)) {
                    if (Hash::check($request->new_password, $user->password)) {
                        Session::flash('error_message', 'The current password and new password are must be different.');
                        return redirect()->back();
                    } else {
                        $record = Customers::find($user->id);
                        $record->password = Hash::make($data['new_password']);
                        $record->save();
                        Session::flash('success_message', 'Password has been changed.');
                        return redirect('my-account');
                    }
                } else {
                    Session::flash('error_message', 'The current password you have entered is incorrect.');
                    return redirect()->back();
                }
            }
        }
        return redirect()->back();
    }

    public function forgotPassword(Request $request) {
        $hashids = new Hashids();
        if ($request->isMethod('post')) {

            if ($request->has('v_email')) {
                $data = $request->all();
                $validator = Validator::make($data, [
                            "v_email" => 'required',
                ]);
                if ($validator->fails()) {
                    if ($request->ajax()) {
                        $result['success'] = 'valid_error';
                        $result['errors'] = $validator->getMessageBag()->toArray();
                        return $result;
                    } else {
                        return redirect()->back()->withErrors($validator)->withInput($request->input());
                    }
                } else {
                    $record = Customers::where('v_email', '=', e(trim($request->get('v_email'))))->first();
                    if (is_null($record)) {
                        if ($request->ajax()) {
                            $result['forgot_pass_message'] = INVALID_EMAIL;
                            $result['success'] = 'false';
                            return $result;
                        } else {
                            Session::flash('forgot_pass_message_error', INVALID_EMAIL);
                            Session::put('FORGOTPASS_FLAG', '1');
                            return redirect('login');
                        }
                    } else {
                        $v_access_code = str_random(32);
                        $record->v_reset_pass_token = $v_access_code;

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

                            Session::remove('FORGOTPASS_FLAG');
                            Session::flash('forgot_pass_message', PWD_SENT);

                            if ($request->ajax()) {
                                $result['forgot_pass_message'] = PWD_SENT;
                                $result['success'] = 'true';
                                return $result;
                            } else {
                                $image = LoginImages::where('e_status', '1')->inRandomOrder()->first();
                                if (!empty($image)) {
                                    if (Storage::disk('s3')->exists(BANNERS_PATH . '/' . $image['v_image'])) {
                                        $image = \App\Http\Controllers\AuthenticateController::getURI($image['v_image'], 'banner');
                                    }
                                }
                                return view('mailbox-form', ['title' => 'Forgot Password', 'meta_title' => 'Forgot Password', 'image' => $image]);
                            }
                        }
                    }
                }
            }
        } else {
            $image = LoginImages::where('e_status', '1')->inRandomOrder()->first();
            if (!empty($image)) {
                if (Storage::disk('s3')->exists(BANNERS_PATH . '/' . $image['v_image'])) {
                    $image = \App\Http\Controllers\AuthenticateController::getURI($image['v_image'], 'banner');
                }
            }
            return view('forgot-password', ['title' => 'Forgot Password', 'meta_title' => 'Forgot Password', 'image' => $image]);
        }
    }

    public function resetPassword($code, Request $request) {
        $record = Customers::where('v_reset_pass_token', Crypt::decryptString($code))->first();
        if (!isset($record->id)) {
            return redirect('login');
        }

        if ($request->isMethod('post')) {
            if ($request->has('password') && $request->has('confirm_password') && $request->get('password') != '') {
                $record->password = Hash::make($request->get('password'));
                $record->v_reset_pass_token = null;
                $record->save();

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
                        'subject' => 'Password reset successfully',
                        'o:testmode' => $mode,
                        'template' => PASSWORD_RESET_SUCCESSFULLY,
                        'v:USERNAME' => $record->v_firstname,
                    ));
                }
                Session::flash('login_success', PASSWORD_SUCCESS);
                Session::remove('FORGOTPASS_FLAG');
                return redirect('login');
            } else {
                Session::flash('reset_pass_error', 'Invalid Password');
                return redirect()->back();
            }
        }
        $image = LoginImages::where('e_status', '1')->inRandomOrder()->first();
        if (!empty($image)) {
            if (Storage::disk('s3')->exists(BANNERS_PATH . '/' . $image['v_image'])) {
                $image = \App\Http\Controllers\AuthenticateController::getURI($image['v_image'], 'banner');
            }
        }
        return view('reset_password', ['record' => $record, 'image' => $image])->with('meta_title', 'Reset Password');
    }

    public function customerUpdateLog($oldData, $newData) {
        $array1 = [
            'v_firstname' => $oldData['v_firstname'],
            'v_lastname' => $oldData['v_lastname'],
            'v_email' => $oldData['v_email'],
            'v_phone' => $oldData['v_phone'],
            'v_company_name' => $oldData['v_company_name'],
            'v_comp_email' => $oldData['v_comp_email'],
            'v_comp_phone' => $oldData['v_comp_phone'],
            'v_address_line_1' => $oldData['v_address_line_1']
        ];

        $array2 = [
            'v_firstname' => $newData['v_firstname'],
            'v_lastname' => $newData['v_lastname'],
            'v_email' => $newData['v_email'],
            'v_phone' => $newData['v_phone'],
            'v_company_name' => $newData['v_company_name'],
            'v_comp_email' => $newData['v_comp_email'],
            'v_comp_phone' => $newData['v_comp_phone'],
            'v_address_line_1' => $newData['v_address_line_1']
        ];

        $result = array_diff($array2, $array1);

        if (count($result) > 0) {

// Send to Admin
            $objEmailTemplate = EmailTemplate::find(19)->toArray();
            $strTemplate = $objEmailTemplate['t_email_content'];
            $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
            $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
            $strTemplate = str_replace('[CUSTOMER_DETAIL_LINK]', ADMIN_URL . 'customer/view/' . $newData['id'], $strTemplate);

            $sendEmailData['from'] = CONTACT_EMAIL_ID;
            $sendEmailData['from_name'] = SITE_NAME;
            $sendEmailData['subject'] = $objEmailTemplate['v_template_subject'];

            $staticFields = ['v_firstname' => 'First Name', 'v_lastname' => 'Last Name', 'v_email' => 'Email', 'v_phone' => 'Mobile', 'v_company_name' => 'Company Name', 'v_comp_email' => 'Cc Email', 'v_comp_phone' => 'Work/Company Mobile', 'v_address_line_1' => 'Address'];

            $updatedFieldHtml = '<table bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;max-width:640px;width:99%;margin-left: 10px;"> <tbody>';

            $fieldTitle = $fieldValue = '';

            $index = 1;

            foreach ($result as $key => $value) {
                $fieldTitle = $fieldValue = '';

                if (isset($staticFields[$key])) {
                    $fieldValue = $value;
                    $fieldTitle = $staticFields[$key];
                }

                if ($fieldTitle != '' && $fieldValue != '') {
                    $updatedFieldHtml .= '<tr> <td  style="font-size:12px;font-family:verdana!important;font-family:arial,sans-serif;color:#333;font-family:arial,sans-serif;color:#333333; width: 33%; padding: 5px 5px;' . ($index ? 'background-color: #f9f9f9;' : '') . '"> <strong>' . $fieldTitle . ': </strong> </td> <td style="font-size:12px;font-family:verdana!important;font-family:arial,sans-serif;color:#333;font-family:arial,sans-serif;color:#333333;padding: 5px 0px; ' . ($index ? 'background-color: #f9f9f9;' : '') . '">' . $fieldValue . '</td> </tr>';
                }

                $index = $index ? 0 : 1;
            }

            $updatedFieldHtml .= '</tbody> </table>';

            $strTemplate = str_replace('[UPDATED_FIELDS]', $updatedFieldHtml, $strTemplate);

            $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
            $sendEmailData['email'] = SUPPORT_EMAIL_ID;
            $sendEmailData['strTemplate'] = $email_body;
            $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
            dispatch($sendEmail);
            /*
              $notificationData = [];
              $notificationData['i_order_id'] = $newData->id;
              $notificationData['e_msg_sent_to'] = 'Admin';
              $notificationData['v_message'] =   $newData->customer->v_firstname. ' has changed '. ($page == 'Place Order' ? 'order' : 'quotation') .' #' . $newData->v_order_id .' details. Please check the update details at below: ' . $updatedFieldHtml;
              $this->saveNotifications($notificationData); */
        }
    }

    /* public function getURI($order_id, $path, $image) {
      $client = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
      $bucket = Config::get('filesystems.disks.s3.bucket');
      $command = $client->getCommand('GetObject', [
      'Bucket' => $bucket,
      'Key' => ORDER_FILES_PATH . '/' . $order_id . '/' . $path . '/' . $image,
      ]);
      $request = Storage::disk('s3')->getDriver()->getAdapter()->getClient()->createPresignedRequest($command, '+10 minutes');
      return $request->getUri();
      } */

    public static function getURI($path, $vector = '') {
        $time = FOUR_DAY_IMAGE_SESSION;
        if (Auth::guard('admin')->check()) {
            $time = ONE_DAY_IMAGE_SESSION;
        }
        if ($vector == "resize" || $vector == "monthly" || $vector == 'resize_contact_us') {
            $s3 = Storage::disk('publics3')->getDriver()->getAdapter()->getClient();
            $bucket = Config::get('filesystems.disks.publics3.bucket');
            if ($vector == "resize") {
                $filePath = ORDER_FILES_PATH . "/" . $path;
            } elseif ($vector == "monthly") {
                $filePath = MONTHLY_INVOICE_PATH . "/" . $path;
            } elseif ($vector == "resize_contact_us") {
                $filePath = CONTACTUS_PATH . $path;
            }
            $file_acl = $s3->getObjectAcl([
                'Bucket' => $bucket,
                'Key' => $filePath
            ]);
            $is_private = true;
            foreach ($file_acl['Grants'] as $grant) {
                if (isset($grant['Grantee']['URI']) && $grant['Grantee']['URI'] == 'http://acs.amazonaws.com/groups/global/AllUsers' && $grant['Permission'] == 'READ') {
                    $is_private = false;
                }
            }

            if ($is_private == false) {
                $file_url = $s3->getObjectUrl($bucket, $filePath);
            } else {
                if (Cache::has($filePath)) {
                    $cache = Cache::get($filePath);
                    $file_url = unserialize($cache);
                } else {
                    $url_creator = $s3->getCommand('GetObject', [
                        'Bucket' => $bucket,
                        'Key' => $filePath
                    ]);
                    $file_url = $s3->createPresignedRequest($url_creator, '+6days')->getUri();
                    Cache::put($filePath, serialize($file_url), now()->addMinutes($time));
                }
            }
        } else {
            $s3 = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
            $bucket = Config::get('filesystems.disks.s3.bucket');
            if ($vector == '') {
                $filePath = ORDER_FILES_PATH . "/" . $path;
            } else if ($vector == 'vector') {
                $filePath = VECTOR_IMAGE_FILES_PATH . "/" . $path;
            } else if ($vector == 'banner') {
                $filePath = BANNERS_PATH . "/" . $path;
            } else if ($vector == 'application') {
                $filePath = APPLICATION_PATH . "/" . $path;
            } else if ($vector == 'design') {
                $filePath = DESIGN_PATH . "/" . $path;
            } else if ($vector == 'fabric') {
                $filePath = FABRIC_PATH . "/" . $path;
            } else if ($vector == 'testimonial') {
                $filePath = TESTIMONIAL_PATH . "/" . $path;
            } else if ($vector == 'turnaround') {
                $filePath = TURNAROUND_PATH . "/" . $path;
            } else if ($vector == 'price') {
                $filePath = PRICE_IMG_PATH . "/" . $path;
            } else if ($vector == 'message') {
                $filePath = MESSAGE_IMAGE_FILES_PATH . "/" . $path;
            } else if ($vector == 'contact_us') {
                $filePath = CONTACTUS_PATH . $path;
            } else if ($vector == 'profile') {
                $filePath = USER_PROFILE_IMAGE_PATH . "/" . $path;
            } else if ($vector == 'profile_path') {
                $filePath = $path;
            } else if ($vector == 'exists') {
                $str = explode("/", $path);
                if (count($str) > 2) {
                    $filePath = ORDER_FILES_PATH . "/" . $path;
                } else {
                    $filePath = CUSTOMER_DESIGNS_EXIST_PATH . "/" . $path;
                }
            } else if ($vector == 'exists_attachment') {
                $str = explode("/", $path);
                if (count($str) > 2) {
                    $filePath = ORDER_FILES_PATH . "/" . $path;
                } else {
                    $filePath = ATTACHMENT_FILE_EXIST_PATH . "/" . $path;
                }
            } else if ($vector == 'sample_exists') {
                $str = explode("/", $path);
                if (count($str) > 2) {
                    $filePath = ORDER_FILES_PATH . "/" . $path;
                } else {
                    $filePath = SAMPLE_FILES_EXIST_PATH . "/" . $path;
                }
//$filePath = SAMPLE_FILES_EXIST_PATH . "/" . $path;
            } else if ($vector == 'digitizer_exists') {
                $str = explode("/", $path);
                if (count($str) > 2) {
                    $filePath = ORDER_FILES_PATH . "/" . $path;
                } else {
                    $filePath = DESIGNER_FILES_EXIST_PATH . "/" . $path;
                }
//$filePath = DESIGNER_FILES_EXIST_PATH . "/" . $path;
            }

            $file_acl = $s3->getObjectAcl([
                'Bucket' => $bucket,
                'Key' => $filePath
            ]);

            $is_private = true;
            foreach ($file_acl['Grants'] as $grant) {
                if (isset($grant['Grantee']['URI']) && $grant['Grantee']['URI'] == 'http://acs.amazonaws.com/groups/global/AllUsers' && $grant['Permission'] == 'READ') {
                    $is_private = false;
                }
            }

            if ($is_private == false) {
                $file_url = $s3->getObjectUrl($bucket, $filePath);
            } else {
//                Cache::flush();
                if (Cache::has($filePath)) {
                    $cache = Cache::get($filePath);
                    $file_url = unserialize($cache);
                } else {
                    $url_creator = $s3->getCommand('GetObject', [
                        'Bucket' => $bucket,
                        'Key' => $filePath
                    ]);
                    $file_url = $s3->createPresignedRequest($url_creator, '+6days')->getUri();
                    Cache::put($filePath, serialize($file_url), now()->addMinutes($time));
                }
            }
        }
        return $file_url;
    }

    public function getImage($order_id, $path, $image, $name) {
        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $order_id . '/' . $path . '/' . $image)) {
            $s3 = $this->getS3Client();
            $bucket = $this->getS3Bucket();
            $filePath = ORDER_FILES_PATH . '/' . $order_id . '/' . $path . '/' . $image;

            // Retrieve MIME type
            $fileMimeType = Storage::disk('s3')->mimeType($filePath);

            // Save the file locally (optional)
            $order = Orders::where('v_order_id', $order_id)->select('id')->first();
            if (auth()->guard('admin')->check()) {
                if ((auth()->guard('admin')->user()->e_user_type == 'Designer' && $path == CUSTOMER_DESIGNS_PATH) || (auth()->guard('admin')->user()->e_user_type == 'Sampling User' && $path == DEGITIZER_FILES_PATH) || (auth()->guard('admin')->user()->e_user_type == 'Quality Control' && ($path == DEGITIZER_FILES_PATH || $path == SAMPLE_FILES_PATH))) {
                    $totalDownload = AdminUserTimeTracking::where(['order_id' => $order->id, 'admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->whereNull('upload_time')->count();

                    if ($totalDownload == 0) {
                        $record = new AdminUserTimeTracking;
                        $record->order_id = $order->id;
                        $record->admin_user_id = auth()->guard('admin')->user()->id;
                        $record->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $record->download_time = Carbon::now();
                        $record->comment = 'File Downloaded';
                        $record->is_last_working_file = 0;
                        $record->save();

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
                    }
                }
            }
            ob_end_clean();
            return Storage::disk('s3')->download($filePath, $name);
        }
    }

    public function getMonthlyPdf($path, $month, $image, $name) {
        if (Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $path . '/' . $month . '/' . $image)) {
//            $headers = [
//                'Content-Disposition' => 'attachment; filename="' . $name . '"',
//            ];
//            return \Response::make(Storage::disk('publics3')->get(MONTHLY_INVOICE_PATH . '/' . $path . '/' . $month . '/' . $image), 200, $headers);
            ob_end_clean();
            return Storage::disk('publics3')->download(MONTHLY_INVOICE_PATH . '/' . $path . '/' . $month . '/' . $image, $name);
        }
    }

    public function getDesignImage($image, $name, $order_id = '') {
        if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image)) {
            if (auth()->guard('web')->check()) {
                $order = Orders::where('v_order_id', $order_id)->select('id')->first();
                $orderLog = [];
                $orderLog['i_order_id'] = $order->id;
                $orderLog['v_message'] = 'File downloaded : ' . $name;
                $orderLog['show_user_type'] = ['Admin' => '', 'Customer' => ''];
                $orderLog['e_user_type'] = 'Customer';
                $orderLog['user_id'] = auth()->guard('web')->user()->id;
                $orderLog['v_file'] = (isset($image) && $image != '') ? '["' . $image . '"]' : null;
                $orderLog['v_file_name'] = (isset($name) && $name != '') ? '["' . $name . '"]' : null;
                $this->saveOrderLog($orderLog);
            }

//            $headers = [
//                'Content-Disposition' => 'attachment; filename="' . $name . '"',
//            ];
//            return \Response::make(Storage::disk('s3')->get(DESIGN_PATH . '/' . $image), 200, $headers);
            ob_end_clean();
            return Storage::disk('s3')->download(DESIGN_PATH . '/' . $image, $name);
        }
    }

    public function getImageReadyFile($order_id, $path, $image, $name) {
        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $order_id . '/' . $path . '/' . $image)) {
            $order = Orders::where('v_order_id', $order_id)->select('id')->first();
            /* $order_update = OrderUpdates::where('id', 17)->first();
              if (isset($order_update) && $order_update->is_active == 1) {
              if($order->update_order != $order_update->text) {
              $order->update_order = $order_update->text;
              $order->save();
              }
              } */

            $orderLog = [];
            $orderLog['i_order_id'] = $order->id;
            $orderLog['v_message'] = 'File downloaded : ' . $name;
            $orderLog['e_user_type'] = 'Customer';
            $orderLog['user_id'] = auth()->guard('web')->user()->id;
//$orderLog['status'] = $order->order_status->v_status;
            $this->saveOrderLog($orderLog);
            if (auth()->guard('web')->check()) {
                Orders::where('v_order_id', $order_id)->where('is_updated', '1')->update(['is_updated' => '0']);

                \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('i_order_id', $order->id)->update(['e_read' => '1']);
            }
            if (auth()->guard('admin')->check()) {
                if ((auth()->guard('admin')->user()->e_user_type == 'Designer' && $path == CUSTOMER_DESIGNS_PATH) || (auth()->guard('admin')->user()->e_user_type == 'Sampling User' && $path == DEGITIZER_FILES_PATH) || (auth()->guard('admin')->user()->e_user_type == 'Quality Control' && ($path == DEGITIZER_FILES_PATH || $path == SAMPLE_FILES_PATH))) {
                    $totalDownload = AdminUserTimeTracking::where(['order_id' => $order->id, 'admin_user_id' => auth()->guard('admin')->user()->id, 'admin_user_role' => auth()->guard('admin')->user()->e_user_type])->whereNull('upload_time')->count();
                    if ($totalDownload == 0) {
                        $record = new AdminUserTimeTracking;
                        $record->order_id = $order->id;
                        $record->admin_user_id = auth()->guard('admin')->user()->id;
                        $record->admin_user_role = auth()->guard('admin')->user()->e_user_type;
                        $record->download_time = Carbon::now();
                        $record->is_download = '1';
                        $record->save();
                    }
                }
            }
//            $headers = [
//                'Content-Disposition' => 'attachment; filename="' . $name . '"',
//            ];
//            return \Response::make(Storage::disk('s3')->get(ORDER_FILES_PATH . '/' . $order_id . '/' . $path . '/' . $image), 200, $headers);
            ob_end_clean();
            return Storage::disk('s3')->download(ORDER_FILES_PATH . '/' . $order_id . '/' . $path . '/' . $image, $name);
        }
    }

    public function getImageForContactUS($image, $name) {
        if (Storage::disk('s3')->exists(CONTACTUS_PATH . '/' . $image)) {
//            $headers = [
//                'Content-Disposition' => 'attachment; filename="' . $name . '"',
//            ];
//            return \Response::make(Storage::disk('s3')->get(CONTACTUS_PATH . '/' . $image), 200, $headers);
            ob_end_clean();
            return Storage::disk('s3')->download(CONTACTUS_PATH . '/' . $image, $name);
        }
    }

    public function getExistImage($image, $folder = CUSTOMER_DESIGNS_EXIST_PATH, $folder1 = '') {
        if ($folder1 != '') {
            if (Storage::disk('s3')->exists($folder . '/' . $folder1 . '/' . $image)) {
//                $headers = [
//                    'Content-Disposition' => 'attachment; filename="' . $image . '"',
//                ];
//                return \Response::make(Storage::disk('s3')->get($folder . '/' . $folder1 . '/' . $image), 200, $headers);
                ob_end_clean();
                return Storage::disk('s3')->download($folder . '/' . $folder1 . '/' . $image, $image);
            }
        } else {
            if (Storage::disk('s3')->exists($folder . '/' . $image)) {
//                $headers = [
//                    'Content-Disposition' => 'attachment; filename="' . $image . '"',
//                ];
//                return \Response::make(Storage::disk('s3')->get($folder . '/' . $image), 200, $headers);
                ob_end_clean();
                return Storage::disk('s3')->download($folder . '/' . $image, $image);
            }
        }
    }

    public function getExistDesignerImage($image, $folder = '', $folder1 = '', $name = '') {
        if (Storage::disk('s3')->exists($folder . '/' . $folder1 . '/' . $image)) {
//            $headers = [
//                'Content-Disposition' => 'attachment; filename="' . $name . '"',
//            ];
//            return \Response::make(Storage::disk('s3')->get($folder . '/' . $folder1 . '/' . $image), 200, $headers);
            ob_end_clean();
            return Storage::disk('s3')->download($folder . '/' . $folder1 . '/' . $image, $name);
        }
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

    public function validatePromocode(Request $request) {
        $data = $request->all();
        if (isset($data['promocode']) && $data['promocode'] != '') {
            $orderAmount = 0;
            if (isset($data['application']) && isset($data['turnaround']) && isset($data['design_type'])) {
                if (isset($data['page']) && $data['page'] == 'Vector') {
                    $priceSetting = \App\Models\PriceSettings::where('i_application_id', $data['application'])->where('e_status', '1')->first();
                } else {
                    $priceSetting = \App\Models\PriceSettings::where('i_application_id', $data['application'])->where('e_design_type', $data['design_type'])->where('e_status', '1')->first();
                }
                if ($priceSetting) {
                    $price = json_decode($priceSetting->v_price, true);
                    $customer_level = auth()->guard('web')->user()->customer_level_id;
                    if (isset($price[$customer_level][$data['turnaround']])) {
                        $orderAmount = $price[$customer_level][$data['turnaround']];
                        /* $promocode = \App\Models\Promocodes::where('v_code', $data['promocode'])->where(DB::raw('DATE(`d_starts_date`)'), '<=', date('Y-m-d'))->where(DB::raw('DATE(`d_expiry_date`)'), '>=', date('Y-m-d'))->where('e_status', '1')->first(); */
                        $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
                        $promocode_for_all = \App\Models\Promocodes::where('v_code', $data['promocode'])->first();
                        if (empty($promocode_for_all)) {
                            return response()->json([
                                        'status' => 'FALSE',
                                        'message' => 'Invalid promocode !!',
                            ]);
                        }
                        $query = new Orders;

                        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id');
                        $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id);
                        $query = $query->where('orders.i_promocode_id', $promocode_for_all->id);
                        $recordsTotal = $query->count();
                        if (isset($promocode_for_all->is_for_all) && $promocode_for_all->is_for_all == '1') {
                            $promocode = \App\Models\Promocodes::where('v_code', $data['promocode'])->whereRaw('json_contains(i_application_id, \'["' . $data['application'] . '"]\')')->whereRaw('json_contains(i_turnaround_id, \'["' . $data['turnaround'] . '"]\')')->whereRaw('json_contains(order_type, \'["' . $data['order_type'] . '"]\')')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
                            $promocode = $promocode->Where(function ($q) use ($recordsTotal) {
                                $q->whereNull('no_of_orders')->orWhere('no_of_orders', '>', $recordsTotal);
                            });
                            $promocode = $promocode->first();
                        } else if (isset($promocode_for_all->is_for_all) && $promocode_for_all->is_for_all == '2') {
                            $promocode = \App\Models\Promocodes::where('v_code', $data['promocode'])->whereRaw('not json_contains(customer_id, \'["' . auth()->guard('web')->user()->id . '"]\')')->whereRaw('json_contains(i_application_id, \'["' . $data['application'] . '"]\')')->whereRaw('json_contains(i_turnaround_id, \'["' . $data['turnaround'] . '"]\')')->whereRaw('json_contains(order_type, \'["' . $data['order_type'] . '"]\')')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
                            $promocode = $promocode->Where(function ($q) use ($recordsTotal) {
                                $q->whereNull('no_of_orders')->orWhere('no_of_orders', '>', $recordsTotal);
                            });
                            $promocode = $promocode->first();
                        } else {
                            $promocode = \App\Models\Promocodes::where('v_code', $data['promocode'])->whereRaw('json_contains(customer_id, \'["' . auth()->guard('web')->user()->id . '"]\')')->whereRaw('json_contains(i_application_id, \'["' . $data['application'] . '"]\')')->whereRaw('json_contains(i_turnaround_id, \'["' . $data['turnaround'] . '"]\')')->whereRaw('json_contains(order_type, \'["' . $data['order_type'] . '"]\')')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
                            $promocode = $promocode->Where(function ($q) use ($recordsTotal) {
                                $q->whereNull('no_of_orders')->orWhere('no_of_orders', '>', $recordsTotal);
                            });
                            $promocode = $promocode->first();
                        }
                        if ($promocode) {
                            if ($promocode->d_expiry_date == '' || $promocode->d_expiry_date >= $start_date) {
                                $exceedmessage = '';
                                if ($promocode->e_is_fixed == '1') {
                                    $discount = $promocode->i_discount;
                                    if (($orderAmount - $promocode->i_discount) < 0) {
                                        $discountedAmount = 0;
                                        $discount = $orderAmount;
                                    } else {
                                        $discountedAmount = $orderAmount - $promocode->i_discount;
                                    }
                                } else {
                                    $discount = round(($orderAmount * $promocode->i_discount) / 100, 2);
                                    if ($promocode->max_discount_amount > 0 && $promocode->max_discount_amount < $discount) {

                                        $discount = round($promocode->max_discount_amount, 2);
                                        $exceedmessage = ' (Max discount $' . $discount . ')';
                                    }
                                    $discountedAmount = $orderAmount - $discount;
                                }
                                if ($promocode->i_min_order_value !== null) {
                                    if ($orderAmount >= $promocode->i_min_order_value) {
                                        $amount = ($promocode->e_is_fixed == '1') ? '$' . $discount : $promocode->i_discount . '%';
                                        return response()->json([
                                                    'status' => 'TRUE',
                                                    'message' => 'Promo-code applied successfully' . $exceedmessage,
                                                    'id' => $promocode->id,
                                                    'desc' => $promocode->v_description,
                                                    'discount' => $discount,
                                                    'discountedAmount' => $discountedAmount,
                                                    'recordsTotal' => $recordsTotal
                                        ]);
                                    } else {
                                        return response()->json([
                                                    'status' => 'FALSE',
                                                    'message' => 'Minimum order value is $' . $promocode->i_min_order_value
                                        ]);
                                    }
                                } else {
                                    $amount = ($promocode->e_is_fixed == '1') ? '$' . $discount : $promocode->i_discount . '%';
                                    return response()->json([
                                                'status' => 'TRUE',
                                                'id' => $promocode->id,
                                                //'message' => $data['promocode'] . '<br/> - Applied successfully.',
                                                'message' => 'Promo-code applied successfully' . $exceedmessage,
                                                'desc' => $promocode->v_description,
                                                'discount' => $discount,
                                                'discountedAmount' => $discountedAmount,
                                                'recordsTotal' => $recordsTotal
                                    ]);
                                }
                            } else {
                                $promocode_expiry_date = \App\Models\Promocodes::where('v_code', $data['promocode'])->where(DB::raw('DATE(d_expiry_date)'), '<=', date('Y-m-d'))->first();
                                if (!empty($promocode_expiry_date)) {
                                    return response()->json([
                                                'status' => 'FALSE',
                                                'message' => 'Promocode has expired!!',
                                    ]);
                                }
                            }
                        }
                        $promocode_expiry_date = \App\Models\Promocodes::where('v_code', $data['promocode'])->where(DB::raw('DATE(d_expiry_date)'), '<=', date('Y-m-d'))->first();
                        if (!empty($promocode_expiry_date)) {
                            return response()->json([
                                        'status' => 'FALSE',
                                        'message' => 'Promocode has expired!!',
                            ]);
                        }
                        return response()->json([
                                    'status' => 'FALSE',
                                    'message' => 'Invalid promocode !!',
                        ]);
                    }
                }
            }
        }

        return response()->json([
                    'status' => 'FALSE',
                    'message' => 'Please fill in the required fields',
        ]);
    }

//    public function stripeIntent(Request $request) {
//        require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
//
//        if (env('PAYMENT_MODE') == 'sandbox') {
//            $secretKey = env('STRIPE_SANDBOX_SECRET_KEY');
//        } else {
//            $secretKey = env('STRIPE_LIVE_SECRET_KEY');
//        }
//        \Stripe\Stripe::setApiKey($secretKey);
//
//        try {
//
//            $intent = \Stripe\PaymentIntent::create([
//                        'currency' => 'USD',
//                        'metadata' => [
//                            'order_id' => $order_id,
//                        ],
//                        'customer' => $customerId,
//            ]);
//            echo json_encode(array('client_secret' => $intent->client_secret, 'customer' => $customerId));
//        } catch (\Stripe\Exception\CardException $e) {
//            $errorMessage = $e->getError()->message;
//        } catch (\Stripe\Exception\RateLimitException $e) {
//            $errorMessage = $e->getError()->message;
//        } catch (\Stripe\Exception\InvalidRequestException $e) {
//            $errorMessage = $e->getError()->message;
//        } catch (\Stripe\Exception\AuthenticationException $e) {
//            $errorMessage = $e->getError()->message;
//        } catch (\Stripe\Exception\ApiConnectionException $e) {
//            $errorMessage = $e->getError()->message;
//        } catch (\Stripe\Exception\ApiErrorException $e) {
//            $errorMessage = $e->getError()->message;
//        } catch (Exception $e) {
//            $errorMessage = $e->getMessage();
//        }
//    }

    public function saveCard(Request $request) {
        $data = $request->all();

        if (isset($data['stripe_token']) && $data['stripe_token'] !== '') {
            $user = auth()->guard('web')->user();
            $cards = SavedCard::where(['i_customer_id' => $user->id])->select('v_stripe_cust_id')->whereNull('deleted_at')->first();
            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

            /* if (env('PAYMENT_MODE') == 'sandbox') {
              $secretKey = getStripeKey(env('PAYMENT_MODE'), 'secret');
              } else {
              $secretKey = getStripeKey(env('PAYMENT_MODE'), 'secret');
              } */
            $secretKey = getStripeKey('secret');
            \Stripe\Stripe::setApiKey($secretKey);
            $errorMessage = '';

            $response = \Stripe\Token::retrieve(
                            $data['stripe_token']
            );
            $flag = 0;
            if (isset($cards) && !empty($cards)) {

                $list = \Stripe\PaymentMethod::all([
                            'customer' => $cards->v_stripe_cust_id,
                            'type' => 'card',
                ]);
                $fingerprint = [];
                for ($i = 0; $i < count($list['data']); $i++) {
                    $fingerprint[] = $list['data'][$i]['card']['fingerprint'];
                }

                if (in_array($response['card']['fingerprint'], $fingerprint) && $cards->v_stripe_cust_id == $list['data'][0]['customer']) {
                    $flag = 1;
                } else {
                    $flag = 0;
                }
            }

            if ($flag == 0) {
                try {
                    $paymentMethod = \Stripe\PaymentMethod::create(
                                    [
                                        'type' => 'card',
                                        'card' => [
                                            'token' => $data['stripe_token'],
                                        ],
                    ]);
                    $paymentMethodAttach = \Stripe\PaymentMethod::retrieve($paymentMethod->id);
                    if (isset($cards) && !empty($cards)) {
                        $customer = Customers::where(['id' => $user->id])->select('stripe_customer_id')->first();
                        $paymentMethodAttach->attach(['customer' => $customer->stripe_customer_id]);
                    } else {
                        $customer = \Stripe\Customer::create([
                                    'name' => auth()->guard('web')->user()->v_firstname . ' ' . auth()->guard('web')->user()->v_lastname,
                                    'email' => auth()->guard('web')->user()->v_email,
                                    'description' => "From My Account"
                        ]);
                        $paymentMethodAttach->attach(['customer' => $customer->id]);

                        $record = Customers::find($user->id);
                        if ($record) {
                            $record->stripe_customer_id = trim($customer->id);
                            $record->save();
                        }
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

                if (!empty($paymentMethodAttach)) {
                    $card = new \App\Models\SavedCard;
                    $card->i_customer_id = $user->id;
                    $card->v_stripe_card_id = $paymentMethodAttach->id;
                    $card->v_stripe_cust_id = $paymentMethodAttach->customer;
                    $card->v_card_number = $paymentMethodAttach->card->last4;
                    $card->i_card_exp_month = $paymentMethodAttach->card->exp_month;
                    $card->i_card_exp_year = $paymentMethodAttach->card->exp_year;
                    $card->v_card_type = $paymentMethodAttach->card->brand;
                    $total_cards = 0;
                    $record = Customers::find($user->id);
                    if (isset($record) && $record->e_allow_monthly_payment == '1') {
                        $total_cards = SavedCard::where(['i_customer_id' => $user->id])->whereNull('deleted_at')->count();
                    }
                    if ($card->save()) {
                        if ($total_cards == 0) {
                            $record->monthly_payment_card_id = $card->id;
                            $record->save();
                        } else {
                            if (isset($data['card_type']) && $data['card_type'] == "default") {
                                $record->monthly_payment_card_id = $card->id;
                                $record->save();
                            }
                        }
                        Session::flash('account_success_message', 'Your card successfully saved.');
                        return 'TRUE';
                    }
                } else {
                    Session::flash('account_error_message', $errorMessage);
                    return 'FALSE';
                }
            } else {
//Session::flash('account_error_message', 'Your card already saved.');
                return 'FALSE';
            }
//            if (isset($customer->id)) {
//                if (isset($cards) && !empty($cards)) {
//                    $card = new \App\Models\SavedCard;
//                    $card->i_customer_id = $user->id;
//                    $card->v_stripe_card_id = $customer->id;
//                    $card->v_stripe_cust_id = $customer->customer;
//                    $card->v_card_number = $customer->last4;
//                    $card->i_card_exp_month = $customer->exp_month;
//                    $card->i_card_exp_year = $customer->exp_year;
//                    $card->v_card_type = $customer->brand;
//                } else {
//                    $card = new \App\Models\SavedCard;
//                    $card->i_customer_id = $user->id;
//                    $card->v_stripe_card_id = $customer->sources->data[0]->id;
//                    $card->v_stripe_cust_id = $customer->id;
//                    $card->v_card_number = $customer->sources->data[0]->last4;
//                    $card->i_card_exp_month = $customer->sources->data[0]->exp_month;
//                    $card->i_card_exp_year = $customer->sources->data[0]->exp_year;
//                    $card->v_card_type = $customer->sources->data[0]->brand;
//
////                $card->address_line = $data['v_address_line_1'] . ':=:' . $data['v_address_line_2'];
////                $card->city = $data['v_address_city'];
////                $card->state = $data['v_address_state'];
////                $card->zipcode = $data['v_address_zipcode'];
//                }
//                if ($card->save()) {
//                    Session::flash('account_success_message', 'Your card successfully saved.');
//                    return 'TRUE';
//                }
//            } else {
//                Session::flash('account_error_message', $errorMessage);
//                return 'FALSE';
//            }
        }
        Session::flash('account_error_message', 'Please try again later.');

        return 'FALSE';
    }

    public function removeCard($id) {
        if ($id != '') {
//            $hashids = new Hashids();
//            $id = $hashids->decode($id)[0];
//            $card = \App\Models\SavedCard::find($id);
//            if (isset($card->id)) {
            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
            $secretKey = getStripeKey('secret');
            \Stripe\Stripe::setApiKey($secretKey);
            $errorMessage = '';

            try {
//                    $PaymentMethod = \Stripe\PaymentMethod::retrieve($card->v_stripe_card_id);
                $PaymentMethod = \Stripe\PaymentMethod::retrieve($id);
                $PaymentMethod->detach();
                $card = \App\Models\SavedCard::where('i_customer_id', auth()->guard('web')->user()->id)->where('v_stripe_card_id', $id)->whereNull('deleted_at')->first();
                $card->delete();
                Session::flash('account_success_message', 'Your card successfully removed.');
                return redirect('save-cards-account');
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
//            }
        }
        Session::flash('account_error_message', 'Please try again later.');
        return redirect('save-cards-account');
    }

    public function editCard($id = '', Request $request) {
        $data = $request->all();
        if (isset($data) && !empty($data)) {
            $expire_date = explode("/", $data['existing_card_expiry']);
            $expire_month = $expire_date['0'];
            $expire_year = $expire_date['1'];
            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
            $secretKey = getStripeKey('secret');
            \Stripe\Stripe::setApiKey($secretKey);

            try {
                $response = \Stripe\PaymentMethod::update(
                                $data['pm_id'], ['card' => [
                                'exp_month' => $expire_month,
                                'exp_year' => $expire_year
                            ]]
                );
                if ($response) {
//pr($response, 1);
                    $card = \App\Models\SavedCard::where('i_customer_id', auth()->guard('web')->user()->id)->where('v_stripe_card_id', $data['pm_id'])->whereNull('deleted_at')->first();
                    $card->i_card_exp_month = $response['card']['exp_month'];
                    $card->i_card_exp_year = $response['card']['exp_year'];
                    $card->save();
                    Session::flash('account_success_message', 'Card updated.');
                    return 'TRUE';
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
            if (isset($errorMessage)) {
//Session::flash('account_error_message', $errorMessage);
                return $errorMessage;
            }
        } else {
            $card = \App\Models\SavedCard::where('i_customer_id', auth()->guard('web')->user()->id)->whereNull('deleted_at')->first();
            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
            $secretKey = getStripeKey('secret');
            \Stripe\Stripe::setApiKey($secretKey);
            try {
                if (isset($card) && !empty($card)) {
                    $customerId = $card['v_stripe_cust_id'];
                } else {
                    $customer = \Stripe\Customer::create([
                                'name' => auth()->guard('web')->user()->v_firstname . ' ' . auth()->guard('web')->user()->v_lastname,
                                'email' => auth()->guard('web')->user()->v_email,
                                'description' => "From Add card"
                    ]);
                    $customerId = $customer->id;
                    $record = Customers::find(auth()->guard('web')->user()->id);
                    if ($record) {
                        $record->stripe_customer_id = trim($customerId);
                        $record->save();
                    }
                }
                $cardId = $id;
                if ($customerId != '' && $cardId != '') {
                    $selCard = [];
                    $card = \Stripe\PaymentMethod::retrieve($cardId);
                    if ($card) {
                        $selCard['last4'] = $card->card->last4;
                        $selCard['brand'] = $card->card->brand;
                        $selCard['id'] = $card->id;
                        $selCard['exp_month'] = $card->card->exp_month;
                        $selCard['exp_year'] = substr($card->card->exp_year, 2, 4);
                        $selCard['name'] = $card->billing_details->name;
                        $selCard['postal_code'] = $card->billing_details->address->postal_code;
                    }
                    echo json_encode(array('customer' => $customerId, 'card' => $selCard));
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
            if (isset($errorMessage)) {
                echo json_encode(array('error' => 404, 'message' => $errorMessage));
            }
            die;
        }
    }

    public function retryPayment($card_id = '') {
        $hashids = new Hashids();
        $user = auth()->guard('web')->user();

        if ($card_id != '') {
            $card_id = $hashids->decode($card_id)[0];
            $customer = Customers::where('id', $user->id)->first();
            $customer->monthly_payment_card_id = $card_id;
            $customer->save();
        }

        $res = $this->monthlyPayment($user->id);

        if (!empty($res)) {
            if ($res['status'] == 'EMPTY') {
                Session::flash('account_error_message', 'No orders found.');
            } elseif ($res['status'] == 'SUCCESS') {
                Session::flash('account_success_message', 'Payment successful');
            } elseif ($res['status'] == 'FAILED') {
                Session::flash('account_error_message', 'Payment failed');
            }
        } else {
            Session::flash('account_error_message', 'Something went wrong. Please try again later.');
        }
        return redirect('dashboard');
    }

    public function sendAutoMonthlyPaymentMail() {
        $today = date('Y-m-d');
        $next_payment_date = date("Y-m-d", strtotime("+1 days", strtotime($today)));

        $customers = Customers::where('e_allow_monthly_payment', '1')->whereDate('next_payment_date', '=', $next_payment_date)->where('is_manual_payment', '0')->whereNotNull('monthly_payment_card_id')->with(['orders' => function ($q) {
                        $q->with(['order_detail'])->where(function ($q) {
                            $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                        })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                    }, 'saved_default_card'])->get();
        $this->sendMonthlyInvoiceMail($customers, 'auto');
    }

    public function sendManualMonthlyPaymentMail() {
        $today = Carbon::today();
        $next_payment_date = $today->format('Y-m-d');

        $customers = Customers::where('e_allow_monthly_payment', '1')->whereDate('next_payment_date', '=', $next_payment_date)->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                        $q->with(['order_detail'])->where(function ($q) {
                            $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                        })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                    }, 'saved_default_card'])->get();

        $this->sendMonthlyInvoiceMail($customers, 'manual');
    }

    public function sendMonthlyInvoiceMail($customers, $status) {
        if (isset($customers) && !empty($customers) && (count($customers) > 0)) {
            foreach ($customers as $key => $value) {
                $orderTotal = 0;
                $sewoutPaidAmount = [];
                if (isset($value->orders) && !empty($value->orders) && (count($value->orders) > 0)) {
                    foreach ($value->orders as $key1 => $order) {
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

                if ($orderTotal > 0) {

                    $customer = $value;
                    $pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
                    $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
                    $order_option = $this->getOrderOption();

                    $orderTransaction = [];
                    view()->share(['meta_title' => 'Monthly invoice', 'request_for' => 'Monthly invoice', 'record' => $value->orders, "customer" => $customer, 'paidAmount' => $orderTotal, 'orderTransaction' => $orderTransaction, 'order_option' => $order_option, 'invoiceId' => $invoiceId, 'sewoutPaidAmount' => $sewoutPaidAmount]);
                    $pdf = PDF::loadView('monthly_invoice', [$value->orders, $orderTransaction, $orderTotal, $customer, $order_option, $invoiceId]);
                    file_put_contents(storage_path() . '/app/' . $pdfName, $pdf->output());

                    $old_next_payment_date = $customer->next_payment_date;
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $customer['v_email'];
                    $recipient_cc = $customer['v_cc_email'];
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $date = '';
                    $date_type = '';
                    if ($value->payment_duration == "monthly") {
                        $date = date("M Y", strtotime("-1 months", strtotime($old_next_payment_date)));
                        $date_type = 'month';
                    } else if ($value->payment_duration == "weekly") {
                        $date = date("d, M", strtotime("-1 week", strtotime($old_next_payment_date))) . ' - ' . date("d, M", strtotime($old_next_payment_date));
                        $date_type = 'week';
                    }

                    if ($status == 'auto') {
                        $siteSettings = \App\Models\SiteSettings::first();
                        if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                            $result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                'subject' => 'Invoice for the ' . $date_type . ' of ' . $date,
                                'o:testmode' => $mode,
                                'template' => MONTHLY_PAYMENT,
                                'v:USERNAME' => ucwords($customer['v_firstname']) . ' ' . ucwords($customer['v_lastname']),
                                'attachment' => array(
                                    array(
                                        'filePath' => storage_path() . '/app/' . $pdfName,
                                        'filename' => $pdfName,
                                    )
                                )
                            ));
                        }
                    } elseif ($status == 'manual') {
                        $siteSettings = \App\Models\SiteSettings::first();
                        if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                            $result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                'subject' => 'Invoice for the ' . $date_type . ' of ' . $date,
                                'o:testmode' => $mode,
                                'template' => MANUAL_PAYMENT,
                                'v:USERNAME' => ucwords($customer['v_firstname']) . ' ' . ucwords($customer['v_lastname']),
                                'v:PAYMENT_LINK' => SITE_URL . 'dashboard?pay=auto',
                                'attachment' => array(
                                    array(
                                        'filePath' => storage_path() . '/app/' . $pdfName,
                                        'filename' => $pdfName,
                                    )
                                )
                            ));
                        }
                    }

                    gc_collect_cycles();
                    unlink(storage_path() . '/app/' . $pdfName);
                }
            }
        }
    }

    public function MarkAllRead() {
        $auth_user = auth()->guard('web')->user();
        $res = Notifications::where(['e_read' => '0', 'i_user_id' => $auth_user->id, 'e_msg_sent_to' => 'Customer'])->update(array('e_read' => '1'));
    }

    public function MarkPaymentNotification($id) {
        $auth_user = auth()->guard('web')->user();
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $res = Notifications::where(['e_read' => '0', 'e_msg_sent_to' => 'Customer', 'id' => $id])->update(array('e_read' => '1'));
        if ($res) {
            return 'TRUE';
        } else {
            return 'FALSE';
        }
    }

    public function getNotifications(Request $request) {
        $auth_user = auth()->guard('web')->user();
        $data = $request->all();

        $query = new Notifications;

        $query = $query->where('e_msg_sent_to', 'Customer')->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id');

        $query = $query->where('notifications.i_user_id', $auth_user->id);

//        $query1 = $query->where('e_read', '0');
//        $unreadCount = $query1->count();
        $unreadCount = 0;

        if (isset($data['LatestId']) && $data['LatestId'] > 0 && $data['LatestId'] != '') {
            $query = $query->where('notifications.id', '>', $data['LatestId']);
        }

        $records = $query->orderBy('created_at', 'desc')->take(20)->get();

        $notifications = [];
        $latestId = '';
        $hashids = new Hashids();
        foreach ($records as $key => $value) {
            $url = '';
            $e_read_class = '';
            if ($value['is_payment_notification'] == '1' && $value['is_payment_failed'] == '0') {
                if ($value['invoice_file'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $value['invoice_file'])) {
                    $url = \App\Http\Controllers\AuthenticateController::getURI($value['invoice_file'], 'monthly');
                }
            } else {
                if ($value['e_request_type'] == 'Get A Quote') {
                    $url = SITE_URL . 'quotation/' . $hashids->encode($value['v_order_id']);
//$request->session()->put('notification_order', $value['v_order_id']);
//$url = SITE_URL . 'orders/';
                } elseif ($value['e_request_type'] == 'Place Order' || $value['e_request_type'] == 'Place Complete Order') {
                    $url = SITE_URL . 'order/' . $hashids->encode($value['v_order_id']);
//$request->session()->put('notification_order', $value['v_order_id']);
//$url = SITE_URL . 'orders/';
                } else {
                    $url = 'javascript:void(0);';
                    $e_read_class = 'payment_notification_link';
                }
            }

            $comment = OrderComments::where('i_order_id', $value->order_id)->whereNotNull('i_adminuser_id')->where('e_read', '0')->first();
            $order_comment = 0;
            if (!empty($comment)) {
                $order_comment = 1;
            }
            $notifications[] = [
                'message' => strlen(strip_tags($value->v_message)) > 55 ? substr(strip_tags($value->v_message), 0, 55) . '...' : strip_tags($value->v_message),
                'time' => $this->time_elapsed_string_user($value->created_at),
                'url' => $url,
                'e_read_class' => $e_read_class,
                'read' => $value->e_read,
                'order_id' => $value->v_order_id,
                'id' => $hashids->encode($value->v_order_id),
                'order_comment' => $order_comment,
                'is_payment_notification' => $value['is_payment_notification'],
                'is_payment_failed' => $value['is_payment_failed'],
                'notification_id' => $hashids->encode($value->id),
            ];

            if ($key == 0) {
                $latestId = $value->id;
            }
        }
        $read_message = Notifications::where(['e_msg_sent_to' => 'Customer', 'e_read' => '0', 'i_user_id' => $auth_user->id])->get()->toArray();
        $read_notification = 'false';
        if (!empty($read_message)) {
            $read_notification = 'true';
        }

        return ['notifications' => $notifications, 'latestId' => $latestId, 'unreadCount' => $unreadCount, 'read_notification' => $read_notification];
    }

    public function notificationSession(Request $request) {
        $data = $request->all();
        $request->session()->put('notification_order', $data['order_id']);
        if ($request->session()->has('notification_order')) {
            return 'TRUE';
        } else {
            return 'FALSE';
        }
    }

    public function test(Request $request) {
        require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

        /* if (env('PAYMENT_MODE') == 'sandbox') {
          $secretKey = getStripeKey(env('PAYMENT_MODE'), 'secret');
          } else {
          $secretKey = getStripeKey(env('PAYMENT_MODE'), 'secret');
          } */
        $secretKey = getStripeKey('secret');
        \Stripe\Stripe::setApiKey($secretKey);

        $paymentMethod = \Stripe\PaymentMethod::retrieve('pm_1HTjaYIjvuy1jurBWekSP6Ed');
        pr($paymentMethod, 1);

        $createCard = \Stripe\Customers::createSource($paymentMethod->customer, [
                    'source' => $customerId,
        ]);

        return view('test');
    }

    public function addToCart(Request $request) {
//                                        return redirect('coming-soon');
        $hashids = new Hashids();
        $cartCount = 0;
        $cartData = $user = array();
        if (auth()->guard('web')->check()) {
            $user = auth()->guard('web')->user();
            $cartData = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->select('design_settings.*', 'add_to_cart.id as cart_id', 'add_to_cart.coupon_code', 'add_to_cart.coupon_amount')->where('customer_id', $user->id)->where('is_order_done', '0')->get();
            $designs = array();
            $design_ids = array();
            if (Session::has('user_cart_data')) {
                $session_data = Session::get('user_cart_data');
                $cartIds = $session_data;
                if (!empty($cartIds)) {
                    foreach ($cartIds as $cartId) {
                        $design_ids[] = $hashids->decode($cartId)[0];
                    }
                    $designs = DesignSettings::whereIn('id', $design_ids)->get();
                }
            }
            if (!empty($cartData)) {
                foreach ($cartData as $key => $value) {
                    if (isset($design_ids) && !empty($design_ids) && $dkey = array_search($value->id, $design_ids)) {
                        unset($design_ids[$dkey]);
                    }
                    $cart = AddToCart::where('id', $value->cart_id)->first();
                    $cart->coupon_code = null;
                    $cart->coupon_amount = null;
                    $cart->save();
                }
                if (isset($design_ids) && !empty($design_ids)) {
                    foreach ($design_ids as $id) {
                        $ExistingDesign = DesignSettings::where('id', $id)->first();
                        $cart = new AddToCart;
                        $cart->customer_id = auth()->guard('web')->user()->id;
                        $cart->design_id = $ExistingDesign->id;
                        $cart->is_free = $ExistingDesign->is_free;
                        $cart->price = $ExistingDesign->price;
                        $cart->discount_price = $ExistingDesign->discount_price;
                        $cart->quantity = '1';
                        $cart->save();
                    }
                }
            } else {
                if (isset($designs) && !empty($designs)) {
                    foreach ($designs as $design) {
                        $cart = new AddToCart;
                        $cart->customer_id = auth()->guard('web')->user()->id;
                        $cart->design_id = $design->id;
                        $cart->is_free = $design->is_free;
                        $cart->price = $design->price;
                        $cart->discount_price = $design->discount_price;
                        $cart->quantity = '1';
                        $cart->save();
                    }
                }
            }
            Session::remove('user_cart_data');
        } elseif (Session::has('user_cart_data')) {
            $session_data = Session::get('user_cart_data');
            $cartCount = count($session_data);
            $cartIds = $session_data;
            if (!empty($cartIds)) {
                $design_ids = array();
                foreach ($cartIds as $cartId) {
                    $design_ids[] = $hashids->decode($cartId)[0];
                }
                $cartData = DesignSettings::whereIn('id', $design_ids)->get();
            }
        }
        $cmsPages = Cms::find(16);
        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;
        return View('add-to-cart', ['meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'user' => $user, 'cartCount' => $cartCount, 'cartData' => $cartData]);
    }

    public function addDesignToCart(Request $request, $id = '') {
        $hashids = new Hashids();
        $desgin_id = $hashids->decode($id);
        if (!empty($desgin_id)) {
            $id = $hashids->decode($id)[0];
            $design = DesignSettings::where('id', $id)->first();

            if (auth()->guard('web')->check()) {
                $flag = 0;
                $user = auth()->guard('web')->user();
                if ($design->is_free == '1') {
                    $records = SiteSettings::first();
                    if ($records->free_limit != null) {
                        $freeCount = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->where('customer_id', $user->id)->where('is_order_done', '0')->where('design_settings.is_free', '1')->count();
                        if ($freeCount >= $records->free_limit) {
                            $flag = 1;
                        }
                    }
                }
                if ($flag == 0) {
                    $cart = new AddToCart;
                    $cart->customer_id = auth()->guard('web')->user()->id;
                    $cart->design_id = $id;
                    $cart->is_free = $design->is_free;
                    $cart->price = $design->price;
                    $cart->discount_price = $design->discount_price;
                    $cart->quantity = '1';

                    if ($cart->save()) {
                        $data['msg'] = 'TRUE';
                        $cartcount = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->select('design_settings.*', 'add_to_cart.id as cart_id')->where('customer_id', $user->id)->where('is_order_done', '0')->count();
                        $data['cartcount'] = $cartcount;
                        $data['lastId'] = $hashids->encode($cart->id);
                        return $data;
                    } else {
                        return 'FALSE';
                    }
                } elseif ($flag == 1) {
                    $data['msg'] = 'FREE_LIMIT';
                    $data['limit'] = $records->free_limit;
                    return $data;
                } else {
                    return 'FALSE';
                }
            } else {
                $count = 1;
                $flag = 0;
                if (Session::has('user_cart_data')) {
                    $session_data = Session::get('user_cart_data');
                    $freeCount = count($session_data);
                    $count = ($freeCount + 1);
                }
                if ($design->is_free == '1') {
                    $records = SiteSettings::first();
                    if ($records->free_limit != null) {
                        if ($freeCount >= $records->free_limit) {
                            $flag = 1;
                        }
                    }
                }
                if ($flag == 0) {
//                                                    $session_data['cartcount'] = $count;
                    $session_data[$count] = $hashids->encode($id);
                    Session::put('user_cart_data', $session_data);
                    $data['msg'] = 'TRUE';
                    $data['cartcount'] = count($session_data);
                    return $data;
                } elseif ($flag == 1) {
                    $data['msg'] = 'FREE_LIMIT';
                    $data['limit'] = $records->free_limit;
                    return $data;
                } else {
                    return 'FALSE';
                }
            }
        } else {
            return 'FALSE';
        }
    }

    public function removeDesignToCart(Request $request, $id = '') {
        $hashids = new Hashids();
        $total_price = (float) $request->total_price;
        $total_mrp = (float) $request->total_mrp;
        $discount_mrp = (float) $request->discount_mrp;
        $desgin_id = $hashids->decode($id);
        if (!empty($desgin_id)) {
            $id = $hashids->decode($id)[0];

            if (auth()->guard('web')->check()) {
                $cart = AddToCart::where('id', $id)->where('customer_id', auth()->guard('web')->user()->id)->first();
                if (!empty($cart)) {
                    $order_price = $cart->is_free == '1' ? 0 : ($cart->discount_price == null ? $cart->price : $cart->discount_price);
                    $total_price = $total_price - $order_price;
                    $total_mrp_price = $cart->is_free == '1' ? 0 : $cart->price;
                    $total_mrp = $total_mrp - $total_mrp_price;
                    $discount_mrp_price = $cart->discount_price == null ? 0 : ($cart->price - $cart->discount_price);
                    $discount_mrp = $discount_mrp - $discount_mrp_price;
                    $design = DesignSettings::where('id', $cart->design_id)->first();
                    if ($cart->delete()) {
//                                                        Session::flash('success_message', 'Successfully removed ' . ucfirst($design->design_name) . ' from your cart');
                        $data['msg'] = 'TRUE';
                        $data['design_id'] = $hashids->encode($cart->design_id);
                        $data['cartcount'] = getCartCount(auth()->guard('web')->user()->id);
                        $data['success_message'] = 'Successfully removed ' . ucfirst($design->design_name) . ' from your cart';
                        $data['total_price'] = $total_price;
                        $data['total_mrp'] = $total_mrp;
                        $data['discount_mrp'] = $discount_mrp;

                        return $data;
                    } else {
//                                                        Session::flash('error_message', 'Something went wrong, Please check again.');
                        return 'FALSE';
                    }
                } else {
//                                                    Session::flash('error_message', 'Something went wrong, Please check again.');
                    return 'FALSE';
                }
            } elseif (Session::has('user_cart_data')) {
                $id = $hashids->encode($id);
                $session_data = Session::get('user_cart_data');
                $cartCount = count($session_data);
                if (!empty($session_data)) {
                    if (($key = array_search($id, $session_data)) !== false) {
                        unset($session_data[$key]);
                    }
                    Session::put('user_cart_data', $session_data);
                    $data['msg'] = 'TRUE';
                    $data['cartcount'] = count($session_data);
                    $data['success_message'] = 'Successfully removed from your cart';
                    return $data;
                } else {
//                                                    Session::flash('error_message', 'Something went wrong, Please check again.');
                    return 'FALSE';
                }
            } else {
                return 'REDIRECT';
            }
        } else {
            return 'FALSE';
        }
    }

    public function applyDesignCoupon(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        if (isset($data['coupon']) && $data['coupon'] != '') {

            $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
            $promocode = \App\Models\Promocodes::where('v_code', $data['coupon'])->where('promocode_type', 'Design')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1')->first();
            if (isset($promocode) && !empty($promocode)) {
                $flag_user = $cartData = 0;
                $session_data = array();
                if (auth()->guard('web')->check()) {
                    $user = auth()->guard('web')->user();
                    $flag_user = 1;
                    $cartData = AddToCart::where('is_free', '0')->whereNull('discount_price')->where('customer_id', $user->id)->where('is_order_done', '1')->where(DB::raw('DATE(`created_at`)'), '>=', $promocode->d_starts_date)->count();
                } elseif (Session::has('user_cart_data')) {
                    $flag_user = 0;
                    $cartData = 0;
                }

                if ($promocode->no_of_orders == null || $promocode->no_of_orders > $cartData) {
                    if ($promocode->d_expiry_date == '' || $promocode->d_expiry_date >= $start_date) {
                        $allowedItems = 0;
                        if ($promocode->no_of_orders != null) {
                            $allowedItems = $promocode->no_of_orders - $cartData;
                        }

                        if ($flag_user == 1) {
                            $cartNewData = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->where('design_settings.is_free', '0')->whereNull('design_settings.discount_price')->select('design_settings.*', 'add_to_cart.id as cart_id', 'add_to_cart.is_order_done')->where('customer_id', $user->id)->where('add_to_cart.is_order_done', '0')->orderBy('price', 'asc')->get();
                        } elseif ($flag_user == 0) {
                            $session_data = Session::get('user_cart_data');
                            $cartIds = $session_data;
                            if (!empty($cartIds)) {
                                $design_ids = array();
                                foreach ($cartIds as $cartId) {
                                    $design_ids[] = $hashids->decode($cartId)[0];
                                }
                                $cartNewData = DesignSettings::whereIn('id', $design_ids)->where('is_free', '0')->whereNull('discount_price')->orderBy('price', 'asc')->get();
                            }
                        }

                        $orderAmount = 0;
                        $discountPrice = 0;
                        $design = [];
                        $is_free = '';
                        if (isset($cartNewData) && !empty($cartNewData)) {
                            $i = 0;
                            foreach ($cartNewData as $key => $value) {
                                $max_discount = '';
                                if ($i < $allowedItems || $allowedItems == 0) {
                                    $id = (isset($value->cart_id)) ? $hashids->encode($value->cart_id) : $hashids->encode($value->id);
                                    $orderAmount += $value->price;
                                    if ($promocode->e_is_fixed == '2') {
                                        $is_free = '0';
                                        $discount = round(($value->price * $promocode->i_discount) / 100, 2);
                                        if ($promocode->max_discount_amount > 0 && $promocode->max_discount_amount < $discount) {
                                            $discount = round($promocode->max_discount_amount, 2);
                                            $max_discount = round($promocode->max_discount_amount, 2);
                                        }
                                        $discountPrice += $discount;
                                    } else {
                                        $is_free = '1';
                                        $discount = $value->price;
                                        $discountPrice += $value->price;
                                    }

                                    $design[$id] = array(
                                        'price' => $value->price,
                                        'discount' => $discount,
                                        'max_discount_price' => $max_discount,
                                        'discounted_amt' => number_format($value->price - $discount, 2, '.', ','),
                                    );
                                    if ($flag_user == 1) {
                                        $cart = AddToCart::where('id', $value->cart_id)->first();
                                        $cart->coupon_code = $data['coupon'];
                                        $cart->coupon_amount = $discount;
                                        $cart->save();
                                    }
                                    $i++;
                                }
                            }
                            if ($flag_user == 0) {
                                $session_coupon_data = array(
                                    'discount' => number_format($discountPrice, 2, '.', ','),
                                    'totalPrice' => number_format(($data['total'] - $discountPrice), 2, '.', ','),
                                    'is_free' => $is_free,
                                    'designInfo' => $design,
                                );
                                Session::put('user_cart_discount_data', $session_coupon_data);
                            }
                        }

                        if ($discountPrice > 0) {
                            return response()->json([
                                        'status' => 'TRUE',
                                        'message' => 'Coupon applied!!',
                                        'discount' => number_format($discountPrice, 2, '.', ','),
                                        'totalPrice' => number_format(($data['total'] - $discountPrice), 2, '.', ','),
                                        'is_free' => $is_free,
                                        'designInfo' => $design,
                            ]);
                        } else {
                            return response()->json([
                                        'status' => 'FALSE',
                                        'message' => 'Invalid coupon for already discounted design!!',
                            ]);
                        }
                    } else {
                        $promocode_expiry_date = \App\Models\Promocodes::where('v_code', $data['coupon'])->where(DB::raw('DATE(d_expiry_date)'), '<=', date('Y-m-d'))->where('e_status', '1')->first();
                        if (!empty($promocode_expiry_date)) {
                            return response()->json([
                                        'status' => 'FALSE',
                                        'message' => 'Coupon has expired!!',
                            ]);
                        }
                    }
                } else {
                    return response()->json([
                                'status' => 'FALSE',
                                'message' => 'Coupon limit is over !!',
                    ]);
                }
            } else {
                return response()->json([
                            'status' => 'FALSE',
                            'message' => 'Invalid coupon !!',
                ]);
            }
        }
//                                        return 'REDIRECT';
    }

    public function removeDesignCoupon(Request $request) {
        $data = $request->all();
        if (isset($data) && !empty($data)) {
            $hashids = new Hashids();
            if (auth()->guard('web')->check()) {
                $user = auth()->guard('web')->user();
                $flag_user = 1;
                $cartNewData = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->where('design_settings.is_free', '0')->whereNull('design_settings.discount_price')->whereNotNull('coupon_code')->whereNotNull('coupon_amount')->select('design_settings.*', 'add_to_cart.id as cart_id', 'add_to_cart.is_order_done')->where('customer_id', $user->id)->where('add_to_cart.is_order_done', '0')->orderBy('price', 'asc')->get();
            } elseif (Session::has('user_cart_data')) {
                $flag_user = 0;
                $session_data = Session::get('user_cart_data');
                $cartIds = $session_data;
                if (!empty($cartIds)) {
                    $design_ids = array();
                    foreach ($cartIds as $cartId) {
                        $design_ids[] = $hashids->decode($cartId)[0];
                    }
                    $cartNewData = DesignSettings::whereIn('id', $design_ids)->where('is_free', '0')->whereNull('discount_price')->orderBy('price', 'asc')->get();
                }
            }
            $design = [];
            if (isset($cartNewData) && !empty($cartNewData)) {
                foreach ($cartNewData as $key => $value) {
                    $id = (isset($value->cart_id)) ? $hashids->encode($value->cart_id) : $hashids->encode($value->id);
                    if ($flag_user == 1) {
                        $cart = AddToCart::where('id', $value->cart_id)->first();
                        $cart->coupon_code = null;
                        $cart->coupon_amount = null;
                        $cart->save();
                    }

                    $design[$id] = array(
                        'price' => $value->price,
                    );
                }
                if ($flag_user == 0) {
                    Session::remove('user_cart_discount_data');
                }

                return response()->json([
                            'status' => 'TRUE',
                            'message' => 'Coupon removed!!',
                            'totalPrice' => number_format(($data['total']), 2, '.', ','),
                            'designInfo' => $design,
                ]);
            } else {
                return response()->json([
                            'status' => 'FALSE',
                            'message' => 'Something is wrong, Please try again.',
                ]);
            }
        }
    }

    public function dashboard(Request $request) {
// $timezone = timezone_name_from_abbr(null, -5 * 3600, TRUE);
// $dateTime = new DateTime();
// $dateTime->setTimeZone(new DateTimeZone($timezone));
// $timezone = $dateTime->format('T');
// $now = Carbon::now();
// $time = $now->tzName;
// //or 
// $time1 = $now->timezone->getName();
//$data1 = new Date().getTimezoneOffset()/60;
//$request->Session()->put('time',$time1);
        $auto = 0;
        $data = $request->all();
        if (isset($data['pay']) && $data['pay'] != '' && $data['pay'] == 'auto') {
            $auto = 1;
        }

        $DefaultMessages1 = Messages::where('message_type', 'Default')->where('e_status', 1)->orderBy('sequence_no', 'asc')->get();
        if ($DefaultMessages1) {
            foreach ($DefaultMessages1 as $key => $message) {
                $customerDashboard = CustomerDashboard::where('message_id', $message['id'])->where('customer_id', auth()->guard('web')->user()->id)->first();
                if ($customerDashboard) {
                    if ($message['no_of_order'] > $customerDashboard->message_orders) {
                        $total = $message['no_of_order'] - $customerDashboard->message_orders;
                        $customerDashboard->orders = ($customerDashboard->orders + $total);
                    } elseif ($message['no_of_order'] < $customerDashboard->message_orders) {
                        $total = $customerDashboard->message_orders - $message['no_of_order'];
                        if ($total == $customerDashboard->orders) {
                            $customerDashboard->orders = 0;
                        } else {
                            $total = $customerDashboard->message_orders - $message['no_of_order'];
                            if ($customerDashboard->orders != 0) {
                                $customerDashboard->orders = ($customerDashboard->orders - $total);
                            }
                        }
                    }
                    $customerDashboard->message_orders = $message['no_of_order'];
                    $customerDashboard->save();
                } else {
                    $customerDashboard = new CustomerDashboard();
                    $customerDashboard->message_id = $message['id'];
                    $customerDashboard->customer_id = auth()->guard('web')->user()->id;
                    $customerDashboard->orders = $message['no_of_order'];
                    $customerDashboard->message_orders = $message['no_of_order'];
                    $customerDashboard->save();
                }
            }
        }

        $responseData = array();
        $responseData['total_order_placed'] = Orders::where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->where('i_customer_id', auth()->guard('web')->user()->id)->where('is_delete', '0')->whereHas('order_detail')->count();
        $responseData['completed_order'] = Orders::where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->where('i_order_status_id', 6)->where('i_customer_id', auth()->guard('web')->user()->id)->where('is_delete', '0')->whereHas('order_detail')->count();
        $responseData['in_process_order'] = Orders::where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->whereIn('i_order_status_id', [4, 5, 8])->where('is_delete', '0')->where('i_customer_id', auth()->guard('web')->user()->id)->whereHas('order_detail')->count();
        $responseData['paid_order'] = Orders::where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->where('i_customer_id', auth()->guard('web')->user()->id)->where('is_delete', '0')->where('i_order_status_id', '7')->whereHas('order_detail')->count();
        $responseData['order_quote'] = Orders::where('e_request_type', 'Get A Quote')->where('i_customer_id', auth()->guard('web')->user()->id)->where('is_delete', '0')->whereHas('order_detail')->count();

        $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
        $promocode = \App\Models\Promocodes::where('promocode_type', 'Sampling')->whereRaw("customer_id like '%" . auth()->guard('web')->user()->id . "%'")->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1')->first();

        $Messages = Messages::where('message_type', 'Message')->where('start_date', '<=', date('Y-m-d'))->where(function ($query) {
                    $query->whereNull('end_date')
                            ->orWhere('end_date', '>=', date('Y-m-d'));
                })->where(function ($query) {
                    $query->whereNull('customer_id')
                            ->orWhereRaw("customer_id like '%" . auth()->guard('web')->user()->id . "%'");
                })->where('e_status', 1)->orderBy('sequence_no', 'asc')->get();

        $query = new Orders;
        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_status', 'orders.i_order_status_id', '=', 'order_status.id');
        $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id);
        $orders = $query->count();

        $totalOrdersAll = Orders::join('customers', 'orders.i_customer_id', '=', 'customers.id')->where('customers.e_allow_monthly_payment', '1')->where('customers.id', auth()->guard('web')->user()->id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1')->get();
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
        if (auth()->guard('web')->user()->e_allow_monthly_payment == 1) {
            $transaction = orderTransactions::where('customer_id', auth()->guard('web')->user()->id)->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();

            if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                $paymentReceived = 1;
            }

            $failed = MonthlyPaymentInvoice::where('customer_id', auth()->guard('web')->user()->id)->orderBy('created_at', 'desc')->first();
            if (isset($failed) && !empty($failed)) {
                if ($failed->payment_status == 'Failed') {
                    if ($failed->invoice_url !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $failed->invoice_url)) {
                        $invoice_generate_url = \App\Http\Controllers\AuthenticateController::getURI($failed->invoice_url, 'monthly');
                    }
                }
            }
        }

        $today = Carbon::today();
        $next_payment_date = $today->format('Y-m-d');

        $customers = Customers::where('e_allow_monthly_payment', '1')->where('id', auth()->guard('web')->user()->id)->whereDate('next_payment_date', '<=', $next_payment_date)->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                        $q->with(['order_detail'])->where(function ($q) {
                            $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                        })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                    }, 'saved_default_card'])->get();
        $isPaymentAvailable = 0;
        if (isset($customers) && !empty($customers) && (count($customers) > 0)) {
            foreach ($customers as $key => $value) {
                $orderTotal = 0;
                $sewoutPaidAmount = [];
                if (isset($value->orders) && !empty($value->orders) && (count($value->orders) > 0)) {
                    foreach ($value->orders as $key1 => $order) {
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

                if ($orderTotal > 0) {
                    $isPaymentAvailable = 1;
                }
            }
        }

        $DefaultMessages = Messages::join('customer_dashboard', 'messages.id', '=', 'customer_dashboard.message_id')->where('message_type', 'Default')->where('e_status', 1)->where('start_date', '<=', date('Y-m-d'))->where(function ($query) {
                    $query->whereNull('end_date')
                            ->orWhere('end_date', '>=', date('Y-m-d'));
                })->where('customer_dashboard.customer_id', auth()->guard('web')->user()->id)->orderBy('sequence_no', 'asc')->get();

        $newses = News::where('e_status', '1')->where('is_archived', '0')->where('is_deleted', '0')->where(function ($q1) {
//                        ->where('d_reopen_date', '!=', '')
                    $q1->whereIn('news_for', ['Landing Page + Dashboard']);
                    $q1->orwhereIn('is_for_all', ['1']);
                    $q1->orwhereIn('news_for', ['Dashboard'])->whereRaw('json_contains(customer_id, \'["' . auth()->guard('web')->user()->id . '"]\')');
                })->where('start_date', '<=', date('Y-m-d'))->Where('end_date', '>=', date('Y-m-d'))->get();

//                                                return view('dashboard', array('meta_title' => 'Dashboard', 'responseData' => $responseData, 'Messages' => $Messages, 'orders' => $orders, 'DefaultMessages' => $DefaultMessages, 'promocode' => $promocode, 'start_date' => $start_date, 'totalOrders' => $totalOrders, 'orderTotal' => $orderTotal, 'paymentReceived' => $paymentReceived, 'invoice_generate_url' => $invoice_generate_url, 'isPaymentAvailable' => $isPaymentAvailable, 'auto' => $auto, 'newses' => $newses, 'feedback' => $feedback));
        $Feedback1 = Feedback::where('start_date', '<=', date('Y-m-d'))->Where('end_date', '>=', date('Y-m-d'))->where('e_status', 1)->where(function ($q1) {
                    $q1->orwhereIn('is_for_all', ['1']);
                    $q1->orwhereIn('is_for_all', ['0'])->whereRaw('json_contains(feedback.customer_id, \'["' . auth()->guard('web')->user()->id . '"]\')');
                })->get();
        if ($Feedback1) {
            foreach ($Feedback1 as $key => $feedback) {
                $feedbackSubmit = FeedbackSubmit::where('feedback_id', $feedback['id'])->where('customer_id', auth()->guard('web')->user()->id)->first();
                if (!isset($feedbackSubmit->id)) {
                    $feedbackSubmit = new FeedbackSubmit();
                    $feedbackSubmit->feedback_id = $feedback['id'];
                    $feedbackSubmit->customer_id = auth()->guard('web')->user()->id;
                    $feedbackSubmit->e_status = 0;
                    $feedbackSubmit->save();
                }
            }
        }
        $feedback = Feedback::join('feedback_submit', 'feedback.id', '=', 'feedback_submit.feedback_id')->where('feedback.e_status', '1')->where(function ($q1) {
                    $q1->orwhereIn('is_for_all', ['1']);
                    $q1->orwhereIn('is_for_all', ['0'])->whereRaw('json_contains(feedback.customer_id, \'["' . auth()->guard('web')->user()->id . '"]\')');
                })->where(function ($q1) {
// $q1->whereNotIn('feedback_submit.customer_id',[auth()->guard('web')->user()->id]);
                    $q1->whereIn('feedback_submit.customer_id', [auth()->guard('web')->user()->id])->whereNull('Answer');
                })->where('start_date', '<=', date('Y-m-d'))->Where('end_date', '>=', date('Y-m-d'))->select('feedback.id', 'feedback.customer_id', 'feedback.is_for_all', 'feedback.question', 'feedback.feedback_type', 'feedback.mcq_values', 'feedback.e_status', 'feedback_submit.feedback_id', 'feedback_submit.id as feedback_submit_id')->get();
// return $feedback;
        return view('dashboard', array('meta_title' => 'Dashboard', 'responseData' => $responseData, 'Messages' => $Messages, 'orders' => $orders, 'DefaultMessages' => $DefaultMessages, 'promocode' => $promocode, 'start_date' => $start_date, 'totalOrders' => $totalOrders, 'orderTotal' => $orderTotal, 'paymentReceived' => $paymentReceived, 'invoice_generate_url' => $invoice_generate_url, 'isPaymentAvailable' => $isPaymentAvailable, 'auto' => $auto, 'newses' => $newses, 'feedback' => $feedback));
    }

    public function feedbackAnswer(Request $request) {
        $hashids = new Hashids();
        $query = FeedbackSubmit::find($hashids->decode($request->feedback_submit_id)[0]);
        $query->feedback_id = $hashids->decode($request->feedback_id)[0];
        $query->customer_id = auth()->guard('web')->user()->id;
        $query->answer = is_array($request->mcq_values) ? json_encode($request->mcq_values) : $request->mcq_values;
        $query->e_status = 1;
        if ($query->save()) {
            return 'TRUE';
        } else {
            return 'FALSE';
        }
    }

    public function changeEmail(Request $request) {
        $user_name = explode(" ", $request->name);
        if ($request->email != auth()->guard('web')->user()->v_email) {
            $user = Customers::find(auth()->guard('web')->user()->id);
            $customer = $request->all();
            $validator = Validator::make($customer, [
                        "email" => 'email|unique:customers,v_email,' . $request->email,
            ]);
            if ($validator->fails()) {
                return 'ERROR_UNIQUE';
            }
            $user->v_email = $request->email;
            $user_name = explode(" ", $request->name);
            $user->v_firstname = '';
            $user->v_lastname = '';
            if (isset($user_name[0])) {
                $user->v_firstname = $user_name[0];
            }
            if (isset($user_name[1])) {
                $user->v_lastname = $user_name[1];
            }
            $user->is_first_time_login = '0';
            $email_verification_token = str_random(32);
            $user->v_email_verification_token = $email_verification_token;
//add subcription on mailgun
            $mgClient = $this->getMailgunClient();
            $mailing_list = CONTACT_EMAIL_ID;
            $recipient = $request->email;
            $name = $user->v_firstname;
            $vars = array(
                'id' => $user->id,
            );
            if ($user->save()) {
                $result = $mgClient->mailingList()->member()->create($mailing_list, $recipient, $name, $vars);
                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $user->v_edited_email;
                    $recipient_cc = $user->v_cc_email;
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $mail_result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . CONTACT_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Verify your email address',
                        'o:testmode' => $mode,
                        'template' => VERIFY_LINK,
                        'v:USERNAME' => $user->v_firstname,
                        'v:VERIFY_LINK' => SITE_URL . 'email-verify/' . $email_verification_token,
                    ));
                }
                return 'TRUE';
            } else {
                return 'FALSE';
            }
// $customer = Customers::where('id',auth()->guard('web')->user()->id)->update(['v_email' => $request->email,'is_first_time_login' => '0']);
        } else if ((isset($user_name[0]) && $user_name[0] != auth()->guard('web')->user()->v_firstname) || (isset($user_name[1]) && $user_name[1] != auth()->guard('web')->user()->v_lastname)) {
            $user = Customers::find(auth()->guard('web')->user()->id);
            $customer = $request->all();
            $user_name = explode(" ", $request->name);
            $user->v_firstname = '';
            $user->v_lastname = '';
            if (isset($user_name[0])) {
                $user->v_firstname = $user_name[0];
            }
            if (isset($user_name[1])) {
                $user->v_lastname = $user_name[1];
            }
            $user->is_first_time_login = '0';
            if ($user->save()) {
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            $customer = Customers::where('id', auth()->guard('web')->user()->id)->update(['is_first_time_login' => '0']);
            return 'Changed';
        }
    }

    public function RequestIpForAllow(Request $request) {
        return redirect('/');
    }

    public function checkSewOutPrice(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        Session::remove('sewout_price');

        $query = new Orders;

        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id');
        $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id);
        $recordsTotal = $query->count();

        $customer = Customers::where('id', auth()->guard('web')->user()->id)->first();
        $sewout_price = isset($data['price']) ? $data['price'] : 0;
        if ($data['sewout_id'] > 0 && $sewout_price > 0) {
            $expire = 0;

            $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
            $promocodes = Promocodes::where(function ($q) use ($start_date) {
                        $q->where('is_for_all', '1')->where('promocode_type', 'Sampling')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
                    });
            $promocodes = $promocodes->orWhere(function ($q) use ($start_date) {
                $q->where('is_for_all', '2')->whereRaw('not json_contains(customer_id, \'["' . auth()->guard('web')->user()->id . '"]\')')->where('promocode_type', 'Sampling')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
            });
            $promocodes = $promocodes->orWhere(function ($q) use ($start_date) {
                $q->where('is_for_all', '0')->whereRaw('json_contains(customer_id, \'["' . auth()->guard('web')->user()->id . '"]\')')->where('promocode_type', 'Sampling')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1');
            });
            $promocodes = $promocodes->get()->toArray();
            foreach ($promocodes as $p) {
                $query = new Orders;
                $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id');
                $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id);
                $query = $query->where('orders.i_promocode_sampling_id', $p['id']);
                $recordsTotal = $query->count();
                $promocode = Promocodes::where(function ($q) use ($recordsTotal) {
                            $q->whereNull('no_of_orders')->orWhere('no_of_orders', '>', $recordsTotal);
                        })->where('id', $p['id'])->first();
                if ($promocode) {
                    break;
                }
            }

            if (isset($promocode) && $promocode) {
                $request->session()->put('sewout_price_discount_id', $promocode->id);
                if ($promocode->d_expiry_date == '' || $promocode->d_expiry_date >= $start_date) {
                    $expire = 1;
                    if ($promocode->e_is_fixed == '2') {
                        $discount = round(($sewout_price * $promocode->i_discount) / 100, 2);
                        if ($promocode->max_discount_amount > 0 && $promocode->max_discount_amount < $discount) {
                            $discount = round($promocode->max_discount_amount, 2);
                        }
                        $discountedAmount = $sewout_price - $discount;
                        $request->session()->put('sewout_price', $discountedAmount);
                    } else {
                        $request->session()->put('sewout_price', 0);
                    }
                } else {
                    $request->session()->put('sewout_price', $sewout_price);
                }
            } else {
                $request->session()->put('sewout_price', $sewout_price);
            }

            if ($request->session()->has('sewout_price')) {
                $data['code'] = (isset($promocode) && !empty($promocode)) ? $promocode->e_is_fixed : '';
                $data['expire'] = $expire;
                $data['price'] = $request->session()->get('sewout_price');
                $data['msg'] = 'TRUE';
                $data['is_sewout_mandatory'] = auth()->guard('web')->user()->is_sewout_mandatory;
                if ($customer->e_allow_monthly_payment != 1) {
                    $data['monthly_payment_allow'] = '0';
                } else if ($customer->e_allow_monthly_payment == 1 && $customer->is_manual_payment == '1') {
                    $data['monthly_payment_allow'] = '1';
                    $data['manual_payment_allow'] = '1';
                    $data['monthly_payment_default_card'] = '0';
                } else if ($customer->e_allow_monthly_payment == 1 && $customer->is_manual_payment == '0') {
                    $data['monthly_payment_allow'] = '1';
                    $data['manual_payment_allow'] = '0';
                    if ($customer->monthly_payment_card_id !== null && $customer->monthly_payment_card_id != '') {
                        $data['monthly_payment_default_card'] = '1';
                    } else if ($customer->monthly_payment_card_id === null && $customer->monthly_payment_card_id == '') {
                        $checkOrderId = Orders::where('v_order_id', '22461')->first();
                        if ($checkOrderId) {
                            $checkOrderId = Orders::orderBy('id', 'desc')->first();
                            $order_id = $checkOrderId->v_order_id += 1;
                        } else {
                            $order_id = 22461;
                        }
                        $hashids = new Hashids();
                        $cards = SavedCard::where(['i_customer_id' => auth()->guard('web')->user()->id])->select('id', 'v_stripe_card_id')->whereNull('deleted_at')->orderBy('id', 'desc')->get()->toArray();
                        $customer_stripe_id = Customers::where(['id' => auth()->guard('web')->user()->id])->select('stripe_customer_id')->first();
                        $PMCards = [];
                        $existingCards = [];
                        if (isset($cards) && !empty($cards)) {
                            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

                            $secretKey = getStripeKey('secret');
                            \Stripe\Stripe::setApiKey($secretKey);

                            $errorMessage = '';

                            try {
                                $cards = \Stripe\Customer::allSources($cards['v_stripe_cust_id'], ['object' => 'card']);
                                $PaymentMethods = \Stripe\PaymentMethod::all([
                                            'customer' => $customer_stripe_id->stripe_customer_id,
                                            'type' => 'card',
                                ]);

                                if (isset($PaymentMethods) && !empty($PaymentMethods)) {
                                    foreach ($PaymentMethods as $key => $PaymentMethod) {
                                        $PMCards[$key]['id'] = $PaymentMethod->id;
                                        $PMCards[$key]['last4'] = $PaymentMethod->card->last4;
                                        $PMCards[$key]['brand'] = $PaymentMethod->card->brand;
                                        $PMCards[$key]['i_card_exp_month'] = $PaymentMethod->card->exp_month;
                                        $PMCards[$key]['i_card_exp_year'] = $PaymentMethod->card->exp_year;
                                        if (isset($cards[$key]) && $PaymentMethod->id == $cards[$key]['v_stripe_card_id']) {
                                            $PMCards[$key]['id'] = $hashids->encode($cards[$key]['id']);
                                        }

                                        $existingCards[$key]['id'] = $PaymentMethod->id;
                                        $existingCards[$key]['last4'] = $PaymentMethod->card->last4;
                                        $existingCards[$key]['brand'] = $PaymentMethod->card->brand;
                                    }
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
                        }
                        $isCards = 0;
                        if (isset($PMCards) && !empty($PMCards)) {
                            $isCards = 1;
                        }
                        $states = $this->getStates();
                        $data1 = ['order_id' => $hashids->encode($order_id), 'cards' => $existingCards, 'states' => $states, 'PMCards' => $PMCards];
                        $returnHTML = view('partials.payment-method', $data1)->render();
                        $data['isCards'] = $isCards;
                        $data['html'] = $returnHTML;
                        $data['monthly_payment_default_card'] = '0';
                    }
                }
                return $data;
            } else {
                $data['msg'] = 'FALSE';
                return $data;
            }
        } else {
            return 'TRUE';
        }
    }

    public function getSewOutPrice(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        Session::remove('sewout_price');

        $customer = Customers::where('id', auth()->guard('web')->user()->id)->first();
        $application = 0;
        if (isset($data['application']) && isset($data['turnaround'])) {
            $application = $data['application'];
            $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $data['application'])->where('e_status', '1')->first();
        } elseif (isset($data['order_id']) && $data['order_id'] != '') {
            $order_id = $hashids->decode($data['order_id'])[0];
            if (isset($data['for']) && $data['for'] == 'reopen_sewout') {
                $orders = Orders::where('v_order_id', $order_id)->with('order_detail')->first();
                $application = $orders->order_detail->v_application;
                $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $orders->order_detail->v_application)->where('e_status', '1')->first();
                $data['is_sewout'] = $orders->is_sewout;
            } else {
                $order_detail = OrderDetail::where('i_order_id', $order_id)->first();
                $application = $order_detail->v_application;
                $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $order_detail->v_application)->where('e_status', '1')->first();
            }
        } else {
            $data['msg'] = 'FALSE';
        }
        if ($priceSetting) {
            $sewout_price = array();
            if ($priceSetting['sewout_price'] != '') {
                $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
                    $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
                }
            }
            $new_sewout_price = array();
            $html = '';
            if (!empty($sewout_price)) {
                $Sewouts = Sewout::select('id', 'name')->whereJsonContains('i_application_id', (string) $application)->where('e_status', '1')->get()->pluck('name', 'id')->toArray();
                if (isset($Sewouts) && !empty($Sewouts)) {
                    foreach ($Sewouts as $sk => $sv) {
                        if (array_key_exists($sk, $sewout_price)) {
                            $val = $sewout_price[$sk];
                            $new_sewout_price[] = array(
                                'key' => $sk,
                                'name' => $sv,
                                'price' => $val
                            );
                        }
                    }
                }
            }
            if (!empty($new_sewout_price)) {
                $html .= '<div class="sewout-option-div card-number mt-2">';
//                                        $html.='<div class="item">'
//                                                . '<input type="radio" id="sewout_option_free" data-id="0" name="sewout_option" value="0" class="sewout-option-radio">'
//                                                . '<label for="sewout_option_free" class="sewout_option_text">Sample for Free (Free of charge)</label>'
//                                                . '</div>';
                foreach ($new_sewout_price as $sok => $sov) {
                    $price_html = ($sov['price'] > 0) ? 'Add on Charges - $' . $sov['price'] : 'Free of charge';
                    $html .= '<div class="item">'
                            . '<input type="radio" id="sewout_option_' . $sov['key'] . '" data-id="' . $sov['key'] . '" name="sewout_option" value="' . $sov['price'] . '" class="sewout-option-radio">'
                            . '<label for="sewout_option_' . $sov['key'] . '" class="sewout_option_text">' . $sov['name'] . ' (' . $price_html . ')</label>'
                            . '</div>';
                }
                $html .= '</div>';

                $data['msg'] = 'TRUE';
                $data['is_sewout'] = auth()->guard('web')->user()->is_sewout;
                $data['is_sewout_mandatory'] = auth()->guard('web')->user()->is_sewout_mandatory;
                if ($customer->e_allow_monthly_payment != 1) {
                    $data['monthly_payment_allow'] = '0';
                } else if ($customer->e_allow_monthly_payment == 1 && $customer->is_manual_payment == '1') {
                    $data['monthly_payment_allow'] = '1';
                    $data['manual_payment_allow'] = '1';
                    $data['monthly_payment_default_card'] = '0';
                } else if ($customer->e_allow_monthly_payment == 1 && $customer->is_manual_payment == '0') {
                    $data['monthly_payment_allow'] = '1';
                    $data['manual_payment_allow'] = '0';
                }
            }
            $data['msg'] = 'TRUE';
            $data['html'] = $html;
        } else {
            $data['msg'] = 'FALSE';
        }
        return $data;
    }

    public function checkDefaultCard(Request $request) {
        $customer = Customers::where('id', auth()->guard('web')->user()->id)->first();
        $data = [];
        if (isset($customer) && !empty($customer)) {
            $data['msg'] = 'TRUE';
            if ($customer->e_allow_monthly_payment != 1) {
                $data['monthly_payment_allow'] = '0';
            } else if ($customer->e_allow_monthly_payment == 1 && $customer->is_manual_payment == '1') {
                $data['monthly_payment_allow'] = '1';
                $data['manual_payment_allow'] = '1';
                $data['monthly_payment_default_card'] = '0';
            } else if ($customer->e_allow_monthly_payment == 1) {
                $data['monthly_payment_allow'] = '1';
                $data['manual_payment_allow'] = '0';
                if ($customer->monthly_payment_card_id !== null && $customer->monthly_payment_card_id != '') {
                    $data['monthly_payment_default_card'] = '1';
                } else if ($customer->monthly_payment_card_id === null && $customer->monthly_payment_card_id == '') {
                    $checkOrderId = Orders::where('v_order_id', '22461')->first();
                    if ($checkOrderId) {
                        $checkOrderId = Orders::orderBy('id', 'desc')->first();
                        $order_id = $checkOrderId->v_order_id += 1;
                    } else {
                        $order_id = 22461;
                    }
                    $hashids = new Hashids();
                    $cards = SavedCard::where(['i_customer_id' => auth()->guard('web')->user()->id])->select('id', 'v_stripe_card_id')->whereNull('deleted_at')->orderBy('id', 'desc')->get()->toArray();
                    $customer_stripe_id = Customers::where(['id' => auth()->guard('web')->user()->id])->select('stripe_customer_id')->first();
                    $PMCards = [];
                    $existingCards = [];
                    if (isset($cards) && !empty($cards)) {
                        require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

                        $secretKey = getStripeKey('secret');
                        \Stripe\Stripe::setApiKey($secretKey);

                        $errorMessage = '';

                        try {
// $cards = \Stripe\Customer::allSources($cards['v_stripe_cust_id'], ['object' => 'card']);
                            $PaymentMethods = \Stripe\PaymentMethod::all([
                                        'customer' => $customer_stripe_id->stripe_customer_id,
                                        'type' => 'card',
                            ]);

                            if (isset($PaymentMethods) && !empty($PaymentMethods)) {
                                foreach ($PaymentMethods as $key => $PaymentMethod) {
                                    $PMCards[$key]['id'] = $PaymentMethod->id;
                                    $PMCards[$key]['last4'] = $PaymentMethod->card->last4;
                                    $PMCards[$key]['brand'] = $PaymentMethod->card->brand;
                                    $PMCards[$key]['i_card_exp_month'] = $PaymentMethod->card->exp_month;
                                    $PMCards[$key]['i_card_exp_year'] = $PaymentMethod->card->exp_year;
                                    if (isset($cards[$key]) && $PaymentMethod->id == $cards[$key]['v_stripe_card_id']) {
                                        $PMCards[$key]['id'] = $hashids->encode($cards[$key]['id']);
                                    }

                                    $existingCards[$key]['id'] = $PaymentMethod->id;
                                    $existingCards[$key]['last4'] = $PaymentMethod->card->last4;
                                    $existingCards[$key]['brand'] = $PaymentMethod->card->brand;
                                }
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
                    }
                    $isCards = 0;
                    if (isset($PMCards) && !empty($PMCards)) {
                        $isCards = 1;
                    }
                    $states = $this->getStates();
                    $data1 = ['order_id' => $hashids->encode($order_id), 'cards' => $existingCards, 'states' => $states, 'PMCards' => $PMCards, 'status' => 'default'];
                    $returnHTML = view('partials.payment-method', $data1)->render();
                    $data['isCards'] = $isCards;
                    $data['html'] = $returnHTML;
                    $data['monthly_payment_default_card'] = '0';
                }
            }
        }
        return $data;
    }

    public function checkSewOut(Request $request) {
        $data = $request->all();
        if (isset($data['application'])) {
            $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $data['application'])->where('e_status', '1')->first();
            if ($priceSetting) {
                if ($priceSetting['sewout_price'] != '') {
                    $sewout_price = @json_decode($priceSetting['sewout_price'], true);
                    if (empty($sewout_price[auth()->guard('web')->user()->customer_level_id])) {
                        $data['is_sewout_mandatory'] = auth()->guard('web')->user()->is_sewout_mandatory;
                        $data['msg'] = 'FALSE';
                        return $data;
                    } else {
                        return "TRUE";
                    }
                } else {
                    return "NOTEXISTS";
                }
            } else {
                return "NOTEXISTS";
            }
        }
    }

    public function markCardAsDefault($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $user = auth()->guard('web')->user();
        $record = Customers::find($user->id);
        if ($record) {
            $record->monthly_payment_card_id = $id;
            $record->save();
            Session::flash('success_message', 'Card marked as default');
            return 'TRUE';
        } else {
            Session::flash('error_message', 'Something went wrong!');
            return 'FALSE';
        }
//return redirect(SITE_URL . 'save-cards-account');
    }

    public function testIpLocation($ip = '') {
        $location = new \Stevebauman\Location\Location();
        if ($ip != '') {
            $location1 = $location->get($ip);
            echo $ip . "<br>";
            pr($location1, 1);
        } else {
            $ip = \Request::ip();
            $location1 = $location->get($ip);
            echo $ip . "<br>";
            pr($location1, 1);
        }
    }

    public function monthlyPayment($customer_id = '') {
        require_once (base_path('app/Libraries/Stripe/vendor/autoload.php'));

        $secretKey = getStripeKey('secret');
        \Stripe\Stripe::setApiKey($secretKey);

        $today = Carbon::today();
        $next_payment_date = $today->format('Y-m-d');

        if ($customer_id != '') {
            $customers = Customers::where('id', $customer_id)->where('e_allow_monthly_payment', '1')->where('is_manual_payment', '0')->whereNotNull('monthly_payment_card_id')->with(['orders' => function ($q) {
                            $q->with(['order_detail'])->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                        }, 'saved_default_card'])->get();
        } else {
            $customers = Customers::where('e_allow_monthly_payment', '1')->whereDate('next_payment_date', '=', $next_payment_date)->where('is_manual_payment', '0')->whereNotNull('monthly_payment_card_id')->with(['orders' => function ($q) {
                            $q->with(['order_detail'])->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                        }, 'saved_default_card'])->get();
        }

        $response = [];
        if (isset($customers) && !empty($customers) && (count($customers) > 0)) {
            foreach ($customers as $key => $value) {
                $orderTotal = 0;
                $orderIds = [];
                $orderId = '';
                $orderDetail = [];
                $sewoutPaidAmount = [];
                if (isset($value->orders) && !empty($value->orders) && (count($value->orders) > 0)) {
                    foreach ($value->orders as $key1 => $order) {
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
                        $orderIds[] = $order->v_order_id;
                        $orderDetail[] = array(
                            $order->v_order_id => array(
                                'd_total_price' => $order->d_total_price,
                                'sewout_price' => ($order->is_sewout == 1 ? $order->sewout_price : 0),
                                'd_additional_cost' => ($order->d_additional_cost !== null ? $order->d_additional_cost : 0),
                                'd_discount_amount' => ($order->d_discount_amount !== null ? $order->d_discount_amount : 0),
                            )
                        );
                    }
                    $orderId = implode(', ', $orderIds);
                } else {
                    if ($customer_id != '') {
                        $response = array(
                            'status' => 'EMPTY'
                        );
                    } else {
                        $customer = $value;
                        $old_next_payment_date = $customer->next_payment_date;
                        $customer->next_payment_date = ($customer['payment_duration'] == 'monthly') ? date('Y-m-d', mktime(0, 0, 0, date('m') + 1, 7, date('Y'))) : date("Y-m-d", strtotime("+1 week"));
                        $customer->save();
                    }
                }

                $customer = $value;
                $mgClient = $this->getMailgunClient();
                $domain = $this->getMailgunDomain();
                $recipient = $customer['v_email'];
                $recipient_cc = $customer['v_cc_email'];
//                $cc = $customer['v_email'];
                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';

                $errorMessage = '';
                if ($orderTotal > 0) {
                    try {
//                                        if (in_array(auth()->guard('web')->user()->id, ['99', '2', '26'])) {
//                                            $IntentArray = [
//                                                'amount' => (0.01),
//                                                'currency' => 'USD',
//                                                'metadata' => [
//                                                    'order_id' => $orderId,
//                                                ],
//                                                'description' => 'Auto Payment',
//                                                'customer' => $value->stripe_customer_id,
//                                                'payment_method' => $value->saved_default_card->v_stripe_card_id,
//                                                'payment_method_types' => ['card'],
//                                                'confirm' => true,
//                                                'setup_future_usage' => 'off_session'
//                                            ];
//                                        } else {
                        $IntentArray = [
                            'amount' => ($orderTotal * 100),
                            'currency' => 'USD',
                            'metadata' => [
                                'order_id' => $orderId,
                            ],
                            'description' => 'Auto Payment',
                            'customer' => $value->stripe_customer_id,
                            'payment_method' => $value->saved_default_card->v_stripe_card_id,
                            'payment_method_types' => ['card'],
                            'confirm' => true,
                            'setup_future_usage' => 'off_session'
                        ];
//                                        }
                        $intent = \Stripe\PaymentIntent::create($IntentArray);
                        if ($intent->status == 'succeeded') {
                            $orderTransaction = new OrderTransactions;
                            $orderTransaction->customer_id = $value->id;
                            $orderTransaction->monthly_order_id = json_encode($orderIds);
                            $orderTransaction->is_monthly_payment = 1;
                            $orderTransaction->v_payment_id = $intent->id;
                            $orderTransaction->v_transaction_amount = $orderTotal;
                            $orderTransaction->v_transaction_status = 'Approved';
                            $orderTransaction->v_transaction_id = $intent->charges->data[0]->balance_transaction;
                            $orderTransaction->v_transaction_amount = ($intent->amount / 100);
                            $orderTransaction->v_transaction_currency = strtoupper($intent->currency);
                            $orderTransaction->e_payment_method = 'Stripe';
                            $orderTransaction->created_at = Carbon::now();
                            $orderTransaction->save();

                            $customer = $value;
                            $pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
                            $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
                            $year = date('Y');
                            $month = date('m');
                            $files_name = $year . '/' . $month . '/' . $pdfName;
                            if (isset($value->orders) && !empty($value->orders)) {
                                foreach ($value->orders as $key1 => $order) {
                                    $order->i_order_status_id = 7;
                                    $order->is_monthly_payment_paid = 1;
                                    $order->save();
                                }
                            }

                            $customer = $value;
                            $old_next_payment_date = $customer->next_payment_date;
                            $customer->next_payment_date = ($customer['payment_duration'] == 'monthly') ? date('Y-m-d', mktime(0, 0, 0, date('m') + 1, 7, date('Y'))) : date("Y-m-d", strtotime("+1 week"));
                            $customer->save();

                            $order_option = $this->getOrderOption();

                            $orderTransaction->last4 = $intent->charges->data[0]->payment_method_details->card->last4;
                            $orderTransaction->brand = $intent->charges->data[0]->payment_method_details->card->brand;
                            $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
                            view()->share(['meta_title' => 'Monthly invoice', 'request_for' => 'Monthly invoice', 'record' => $value->orders, "customer" => $customer, 'paidAmount' => $orderTotal, 'orderTransaction' => $orderTransaction, 'order_option' => $order_option, 'invoiceId' => $invoiceId, 'sewoutPaidAmount' => $sewoutPaidAmount]);
                            $pdf = PDF::loadView('monthly_invoice', [$value->orders, $orderTransaction, $orderTotal, $customer, $order_option, $invoiceId]);
                            file_put_contents(storage_path() . '/app/' . $pdfName, $pdf->output());
//$pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
//return $pdf->stream();


                            $monthlyInvoice = new MonthlyPaymentInvoice;
                            $monthlyInvoice->customer_id = $customer['id'];
                            $monthlyInvoice->invoice_no = $invoiceId;
                            $monthlyInvoice->order_id = json_encode($orderIds);
                            $monthlyInvoice->order_logs = json_encode($orderDetail);
                            $monthlyInvoice->invoice_type = 'auto';
                            $monthlyInvoice->monthly_duration = $customer->payment_duration;
                            $monthlyInvoice->invoice_date = Carbon::now();
                            $monthlyInvoice->payment_date = $old_next_payment_date;
                            $monthlyInvoice->payment_id = $orderTransaction->v_payment_id;
                            $monthlyInvoice->amount = $orderTransaction->v_transaction_amount;
                            $monthlyInvoice->payment_status = 'Success';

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

                            $monthlyInvoice->invoice_url = $files_name;
                            $monthlyInvoice->created_at = Carbon::now();
                            $monthlyInvoice->save();

                            $notificationData = [];
                            $notificationData['i_order_id'] = '';
                            $notificationData['e_msg_sent_to'] = 'Customer';
                            $notificationData['i_user_id'] = $value->id;
                            $notificationData['v_message'] = 'Payment successful for invoice #' . $invoiceId;
                            $notificationData['invoice_file'] = $files_name;
                            $notificationData['is_payment_notification'] = '1';
                            $this->saveNotifications($notificationData);

                            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                            foreach ($admins as $key => $admin) {
                                $notificationData = [];
                                $notificationData['i_order_id'] = '';
                                $notificationData['e_msg_sent_to'] = 'Admin';
                                $notificationData['i_user_id'] = $admin;
                                $date = '';
                                if ($value->payment_duration == "monthly") {
                                    $date = date("M", strtotime("-1 months", strtotime($old_next_payment_date))) . ' month';
                                } else if ($value->payment_duration == "weekly") {
                                    $date = date("d, M", strtotime("-1 week", strtotime($old_next_payment_date))) . ' - ' . date("d, M", strtotime($old_next_payment_date)) . ' days';
                                }
                                $notificationData['v_message'] = $value->v_cust_id . ' - Invoice paid for ' . $date;
                                $notificationData['invoice_file'] = $files_name;
                                $notificationData['is_payment_notification'] = '1';
                                $this->saveNotifications($notificationData);
                            }
                            $date = '';
                            if ($value->payment_duration == "monthly") {
                                $date = date("M", strtotime("-1 months", strtotime($old_next_payment_date)));
                            } else if ($value->payment_duration == "weekly") {
                                $date = date("d, M", strtotime("-1 week", strtotime($old_next_payment_date))) . ' - ' . date("d, M", strtotime($old_next_payment_date)) . ' days';
                            }
                            $siteSettings = \App\Models\SiteSettings::first();
                            if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                                $mgClient = $this->getMailgunClient();
                                $domain = $this->getMailgunDomain();
                                $recipient = $value->v_email;
                                $recipient_cc = $value->v_cc_email;
                                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                $remainingAmount = (int) $orderTotal - (int) $orderTransaction->v_transaction_amount;
                                $mail_result = $mgClient->messages()->send($domain, array(
                                    'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                    'to' => $recipient,
                                    'cc' => $recipient_cc,
                                    'subject' => 'Payment Success',
                                    'o:testmode' => $mode,
                                    'template' => AUTO_PAYMENT_RECEIVED_FROM_CUSTOMER,
                                    'v:USERNAME' => $value->v_firstname,
                                    'v:MONTH' => (string) $date,
                                    'v:TOTAL_ORDERS' => (string) count($orderIds),
                                    'v:TOTAL_AMOUNT' => (string) '$' . $orderTotal,
                                    'v:AMOUNT_RECEIVED' => (string) '$' . $orderTransaction->v_transaction_amount,
                                    'v:REMAINING_AMOUNT' => (string) '$' . $remainingAmount,
                                    'v:INOICE_LINK' => SITE_URL . 'payment-details',
                                ));
                            }
                            gc_collect_cycles();
                            unlink(storage_path() . '/app/' . $pdfName);
                        } else {
                            $customer = $value;
                            $orderTransaction = new OrderTransactions;
                            $orderTransaction->customer_id = $value->id;
                            $orderTransaction->monthly_order_id = json_encode($orderIds);
                            $orderTransaction->v_payment_id = isset($intent->id) ? $intent->id : null;
                            $orderTransaction->v_transaction_id = isset($intent->charges->data[0]->balance_transaction) ? $intent->charges->data[0]->balance_transaction : null;
                            $orderTransaction->is_monthly_payment = 1;
                            $orderTransaction->v_transaction_status = 'Failed';
                            $orderTransaction->v_transaction_amount = isset($intent->amount) ? ($intent->amount / 100) : $orderTotal;
                            $orderTransaction->v_transaction_currency = isset($intent->currency) ? strtoupper($intent->currency) : null;
                            $orderTransaction->e_payment_method = 'Stripe';
                            $orderTransaction->created_at = Carbon::now();
                            $orderTransaction->save();

                            $customer = $value;
                            $pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
                            $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
                            $year = date('Y');
                            $month = date('m');
                            $files_name = $year . '/' . $month . '/' . $pdfName;
                            $order_option = $this->getOrderOption();
                            $orderTotal = 0;
                            view()->share(['meta_title' => 'Monthly invoice', 'request_for' => 'Monthly invoice', 'record' => $value->orders, "customer" => $customer, 'paidAmount' => $orderTotal, 'order_option' => $order_option, 'invoiceId' => $invoiceId, 'sewoutPaidAmount' => $sewoutPaidAmount]);
                            $pdf = PDF::loadView('monthly_invoice', [$value->orders, $orderTotal, $customer, $order_option, $invoiceId, $sewoutPaidAmount]);

                            file_put_contents(storage_path() . '/app/' . $pdfName, $pdf->output());
                            $monthlyInvoice = new MonthlyPaymentInvoice;
                            $monthlyInvoice->customer_id = $customer['id'];
                            $monthlyInvoice->invoice_no = $invoiceId;
                            $monthlyInvoice->order_id = json_encode($orderIds);
                            $monthlyInvoice->order_logs = json_encode($orderDetail);
                            $monthlyInvoice->monthly_duration = $customer->payment_duration;
                            $monthlyInvoice->invoice_type = 'auto';
                            $monthlyInvoice->invoice_date = Carbon::now();
                            $monthlyInvoice->payment_date = $customer['next_payment_date'];
                            $monthlyInvoice->payment_id = isset($orderTransaction->v_payment_id) ? $orderTransaction->v_payment_id : null;
                            $monthlyInvoice->amount = $orderTransaction->v_transaction_amount;
                            $monthlyInvoice->payment_status = 'Failed';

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

                            $monthlyInvoice->invoice_url = $files_name;
                            $monthlyInvoice->created_at = Carbon::now();
                            $monthlyInvoice->save();

                            $notificationData = [];
                            $notificationData['i_order_id'] = '';
                            $notificationData['e_msg_sent_to'] = 'Customer';
                            $notificationData['i_user_id'] = $value->id;
                            $notificationData['v_message'] = 'Payment failed for invoice #' . $invoiceId;
                            $notificationData['is_payment_failed'] = '1';
                            $notificationData['is_payment_notification'] = '1';
                            $notificationData['invoice_file'] = $files_name;
                            $this->saveNotifications($notificationData);

                            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                            foreach ($admins as $key => $admin) {
                                $notificationData = [];
                                $notificationData['i_order_id'] = '';
                                $notificationData['e_msg_sent_to'] = 'Admin';
                                $notificationData['i_user_id'] = $admin;
                                $notificationData['v_message'] = $value->v_cust_id . ' - Payment failed for Iinvoice #' . $invoiceId;
                                $notificationData['is_payment_notification'] = '1';
                                $notificationData['is_payment_failed'] = '1';
                                $notificationData['invoice_file'] = $files_name;
                                $this->saveNotifications($notificationData);
                            }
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
                                    'v:INVOICE_NO' => $invoiceId,
                                    'v:UPDATE_CARD_LINK' => SITE_URL . 'save-cards-account',
                                    'v:DAYS_LIMIT' => (string) $customer->auto_canceled_limit,
                                ));
                            }

                            gc_collect_cycles();
                            unlink(storage_path() . '/app/' . $pdfName);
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
                        $customer = $value;
                        $orderTransaction = new OrderTransactions;
                        $orderTransaction->customer_id = $value->id;
                        $orderTransaction->monthly_order_id = json_encode($orderIds);
                        $orderTransaction->v_payment_id = isset($intent->id) ? $intent->id : null;
                        $orderTransaction->v_transaction_id = isset($intent->charges->data[0]->balance_transaction) ? $intent->charges->data[0]->balance_transaction : null;
                        $orderTransaction->is_monthly_payment = 1;
                        $orderTransaction->v_transaction_status = 'Failed';
                        $orderTransaction->v_transaction_amount = isset($intent->amount) ? ($intent->amount / 100) : $orderTotal;
                        $orderTransaction->v_transaction_currency = isset($intent->currency) ? strtoupper($intent->currency) : null;
                        $orderTransaction->e_payment_method = 'Stripe';
                        $orderTransaction->created_at = Carbon::now();
                        $orderTransaction->save();

                        $customer = $value;
                        $pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
                        $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
                        $year = date('Y');
                        $month = date('m');
                        $files_name = $year . '/' . $month . '/' . $pdfName;
                        $order_option = $this->getOrderOption();
                        $orderTotal = 0;
                        view()->share(['meta_title' => 'Monthly invoice', 'request_for' => 'Monthly invoice', 'record' => $value->orders, "customer" => $customer, 'paidAmount' => $orderTotal, 'order_option' => $order_option, 'invoiceId' => $invoiceId, 'sewoutPaidAmount' => $sewoutPaidAmount]);
                        $pdf = PDF::loadView('monthly_invoice', [$value->orders, $orderTotal, $customer, $order_option, $invoiceId, $sewoutPaidAmount]);

                        file_put_contents(storage_path() . '/app/' . $pdfName, $pdf->output());
                        $monthlyInvoice = new MonthlyPaymentInvoice;
                        $monthlyInvoice->customer_id = $customer['id'];
                        $monthlyInvoice->invoice_no = $invoiceId;
                        $monthlyInvoice->order_id = json_encode($orderIds);
                        $monthlyInvoice->order_logs = json_encode($orderDetail);
                        $monthlyInvoice->monthly_duration = $customer->payment_duration;
                        $monthlyInvoice->invoice_type = 'auto';
                        $monthlyInvoice->invoice_date = Carbon::now();
                        $monthlyInvoice->payment_date = $customer['next_payment_date'];
                        $monthlyInvoice->payment_id = isset($orderTransaction->v_payment_id) ? $orderTransaction->v_payment_id : null;
                        $monthlyInvoice->amount = $orderTransaction->v_transaction_amount;
                        $monthlyInvoice->payment_status = 'Failed';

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

                        $monthlyInvoice->invoice_url = $files_name;
                        $monthlyInvoice->created_at = Carbon::now();
                        $monthlyInvoice->save();

                        $notificationData = [];
                        $notificationData['i_order_id'] = '';
                        $notificationData['e_msg_sent_to'] = 'Customer';
                        $notificationData['i_user_id'] = $value->id;
                        $notificationData['v_message'] = 'Payment failed for invoice #' . $invoiceId;
                        $notificationData['is_payment_failed'] = '1';
                        $notificationData['is_payment_notification'] = '1';
                        $notificationData['invoice_file'] = $files_name;
                        $this->saveNotifications($notificationData);

                        $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                        foreach ($admins as $key => $admin) {
                            $notificationData = [];
                            $notificationData['i_order_id'] = '';
                            $notificationData['e_msg_sent_to'] = 'Admin';
                            $notificationData['i_user_id'] = $admin;
                            $notificationData['v_message'] = $value->v_cust_id . ' - Payment failed for invoice #' . $invoiceId;
                            $notificationData['is_payment_notification'] = '1';
                            $notificationData['is_payment_failed'] = '1';
                            $notificationData['invoice_file'] = $files_name;
                            $this->saveNotifications($notificationData);
                        }

                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'Action required: Update your payment information now',
                            'o:testmode' => $mode,
                            'template' => DECLINED_MONTHLY_PAYMENT,
                            'v:USERNAME' => ucwords($customer['v_firstname']) . ' ' . ucwords($customer['v_lastname']),
                            'v:INVOICE_NO' => $invoiceId,
                            'v:UPDATE_CARD_LINK' => SITE_URL . 'save-cards-account',
                            'v:DAYS_LIMIT' => (string) $customer->auto_canceled_limit,
                        ));

                        gc_collect_cycles();
                        unlink(storage_path() . '/app/' . $pdfName);

                        if ($customer_id != '') {
                            $response = array(
                                'status' => 'FAILED'
                            );
                        }
                    }
                }
            }
        } else {
            $response = array(
                'status' => 'EMPTY'
            );
        }
        if ($customer_id != '') {
            return $response;
        }
    }

}
