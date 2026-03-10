<?php

use Illuminate\Support\Str;
use App\Models\ApiSetting;
use App\Models\ContactUs;
use App\Models\AllowedIps;
use App\Models\DesignSettings;
use App\Models\AddToCart;
use App\Models\Customers;
use Carbon\Carbon;
use App\Models\AdminUserWorkTimeTracking;

if (!function_exists("pr")) {
if (!function_exists("pr")) {
if (!function_exists("pr")) { function pr($data, $die = 0) {
    echo '<pre>';
    print_r($data);
        }
        }
    if ($die == 1)
        die;
}

function getCurrentControllerAction() {
    $routeArray = Str::parseCallback(Route::currentRouteAction(), null);

    $controller = '';
    $action = '';
    if (last($routeArray) != null) {
        // Remove 'controller' from the controller name.
        $controller = str_replace('Controller', '', class_basename(head($routeArray)));

        // Take out the method from the action.
        $action = str_replace(['get', 'post', 'patch', 'put', 'delete'], '', last($routeArray));
        return $controller . '||' . $action;
    }

    return '';
}

function getStripeKey($key) {
    $records = ApiSetting::where('key', 'stripe')->first();
    $data = [];
    if (isset($records) && !empty($records)) {
        $data = (array) json_decode($records['value']);
    }
    $mode = $records['payment_mode'];
    $keys = [];
    if (strtolower($mode) == 'sandbox') {
        if (strtolower($key) == 'public') {
            return $data['sandbox']->public;
        } elseif (strtolower($key) == 'secret') {
            return $data['sandbox']->secret;
        }
    } elseif (strtolower($mode) == 'live') {
        if (strtolower($key) == 'public') {
            return $data['live']->public;
        } elseif (strtolower($key) == 'secret') {
            return $data['live']->secret;
        }
    }
    //return $keys;
}

function getPublicStripeKey($key) {
    $records = ApiSetting::where('key', 'stripe')->first();
    $data = [];
    if (isset($records) && !empty($records)) {
        $data = (array) json_decode($records['value']);
    }
    //$mode = $records['payment_mode'];
    $keys = [];
    if (strtolower($key) == 'public') {
        return $data['sandbox']->public;
    } elseif (strtolower($key) == 'secret') {
        return $data['sandbox']->secret;
    }
    //return $keys;
}

function getPayPalKey() {
    $records = ApiSetting::where('key', 'paypal')->first();
    $data = [];
    if (isset($records) && !empty($records)) {
        $data = (array) json_decode($records['value']);
    }
    $payPalData = [];
    $mode = $records['payment_mode'];
    $payPalData['mode'] = $records['payment_mode'];
    $keys = [];
    if (strtolower($mode) == 'sandbox') {
        $payPalData['username'] = $data['sandbox']->username;
        $payPalData['client_id'] = $data['sandbox']->client_id;
        $payPalData['clientSecretKey'] = $data['sandbox']->client_secret;
        return $payPalData;
    } elseif (strtolower($mode) == 'live') {
        $payPalData['username'] = $data['live']->username;
        $payPalData['client_id'] = $data['live']->client_id;
        $payPalData['clientSecretKey'] = $data['live']->client_secret;
        return $payPalData;
    }
    //return $keys;
}

function getContactUSCount() {
    $records = ContactUs::where('e_read', '0')->count();
    return $records;
}

function getAccessCount() {
    $records = AllowedIps::where('e_read', '0')->count();
    return $records;
}

function getDesignRecord($id) {
    $designOrder = DesignSettings::where('id', $id)->first();
    return $designOrder;
}

function getCartCount($user_id) {
    $records = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->select('design_settings.*', 'add_to_cart.id as cart_id')->where('customer_id', $user_id)->where('is_order_done', '0')->count();
    return $records;
}

function getCustomerLevelId($user_id) {
    $records = Customers::select('customer_level_id')->where('id', $user_id)->first();
    return $records->customer_level_id;
}

function getCustomerSewoutPayment($user_id) {
    $records = Customers::select('is_sewout_later')->where('id', $user_id)->first();
    return $records->is_sewout_later;
}

function getCustomerMandatorySewoutOption($user_id) {
    $records = Customers::select('sewout_mandatory_option')->where('id', $user_id)->first();
    return $records->sewout_mandatory_option;
}

function timerDetail($id) {
    $userTime = App\Models\AdminUserWorkTimeTracking::where('admin_user_id', $id)->orderBy('id', 'desc')->first();
    //$date = date('Y-m-d H:i:s');
    $diff = 0;
    $diff1 = 0;
    $diff2 = 0;
    $diff3 = 0;
    $resume = 0;
    $diff_sum = 0;
    $data = [];
    if (isset($userTime) && !empty($userTime) && $userTime->stop_time == '') {
        $diff = Carbon::now()->diffInSeconds(Carbon::parse($userTime->start_time));

        if (isset($userTime->break_time) && $userTime->break_time != '') {
            $data_default = (array) json_decode($userTime->break_time);
            $lastBreakTime = (array) end($data_default);
            $count = count($data_default) - 1;

            if ($count > 0) {
                foreach ($data_default as $key => $value) {
                    if ($key > 0) {
                        if ($value->$key->end_time != '') {
                            $diff2 = Carbon::now()->diffInSeconds(Carbon::parse($value->$key->start_time));
                            $diff3 = Carbon::now()->diffInSeconds(Carbon::parse($value->$key->end_time));
                            $diff_sum = $diff_sum + ($diff2 - $diff3);
                        } else {
                            $diff2 = Carbon::now()->diffInSeconds(Carbon::parse($value->$key->start_time));
                            $diff_sum = $diff_sum + $diff2;
                        }
                        $diff1 = Carbon::now()->diffInSeconds(Carbon::parse($userTime->start_time));
                        $diff = $diff1 - $diff_sum;
                    } else {
                        $diff2 = Carbon::now()->diffInSeconds(Carbon::parse($value->start_time));
                        $diff3 = Carbon::now()->diffInSeconds(Carbon::parse($value->end_time));
                        $diff_sum = $diff_sum + ($diff2 - $diff3);
                    }
                }
                if (property_exists($lastBreakTime[$count], 'end_time') && $lastBreakTime[$count]->end_time == '') {
                    $resume = 1;
                }
            } else {
                $lastBreakTime = (array) $lastBreakTime;
//                if (isset($lastBreakTime['end_time'])) {
                if ($lastBreakTime['end_time'] == null) {
                    $resume = 1;
                    $diff1 = Carbon::now()->diffInSeconds(Carbon::parse($userTime->start_time));
                    $diff2 = Carbon::now()->diffInSeconds(Carbon::parse($lastBreakTime['start_time']));
                    $diff = $diff1 - $diff2;
                } else {
                    $diff1 = Carbon::now()->diffInSeconds(Carbon::parse($userTime->start_time));
                    $diff2 = Carbon::now()->diffInSeconds(Carbon::parse($lastBreakTime['start_time']));
                    $diff3 = Carbon::now()->diffInSeconds(Carbon::parse($lastBreakTime['end_time']));
                    $diff = $diff1 - ($diff2 - $diff3);
                }
//                }
            }
        }
    }
    $data['resume'] = $resume;
    $data['diff'] = $diff;
    return $data;
}

define('JS_VERSION', env('JS_VERSION'));
define('CSS_VERSION', env('CSS_VERSION'));
define('HTML_VERSION', env('HTML_VERSION'));
define('ADMIN_JS_VERSION', env('ADMIN_JS_VERSION'));
define('ADMIN_CSS_VERSION', env('ADMIN_CSS_VERSION'));

define('DEFAULT_TIMEZONE', env('DEFAULT_TIMEZONE'));
define('DEFAULT_TZ', env('DEFAULT_TZ'));

// $SITE_URL = url('')."/";
$SITE_URL = env('SITE_URL');

define('CONTACT_EMAIL_ID', env('CONTACT_EMAIL_ID'));
define('NEW_ORDER_EMAIL_ID', env('NEW_ORDER_EMAIL_ID'));
define('ORDER_UPDATE_EMAIL_ID', env('ORDER_UPDATE_EMAIL_ID'));
define('SUPPORT_EMAIL_ID', env('SUPPORT_EMAIL_ID'));

define('LABEL_SITE_NAME', 'Prime Digitizing');
define('SITE_NAME', 'Prime Digitizing');
define('BASE_PATH', '/melco/');
define('SITE_URL', $SITE_URL);
define('SITE_YEAR', '2020');
define('ASSET_URL', SITE_URL . "assets/");
define('FRONT_ASSET_URL', SITE_URL . "front/");
define('ADMIN_ASSET_URL', SITE_URL . "admin_assets/");
define('ADMIN_LAYOUT', 'admin.new-layouts.default');
define('WWW_ROOT', $_SERVER['DOCUMENT_ROOT']);
define('ADMIN_PATH', "admin/");
define('ADMIN_URL', SITE_URL . ADMIN_PATH);
define('REC_PER_PAGE', '10');
define('REC_PER_PAGE_MY_ORDERS', '20');
define('MULTIPLE_DESIGNS', 'Multiple designs');
define('DEFAULT_LIMIT', '7');

define('ERR_PWS', 'Invalid Email or Password.');
define('ERR_USERNAME_PWS', 'Invalid Username or Password.');
define('INVALID_EMAIL', 'Unknown email address.');
define('PWD_SENT', 'Password has been successfully sent to your email address.');
define('PASSWORD_SUCCESS', 'Password has been set successfully.');
define('PROFILE_SUCCESS', 'Your personal information is successfully updated!');
define('INVALID_USERNAME_OR_PASSWORD', 'Email Id and Password do not match. Please try again!');
define('DEFAULT_IMG_SERVER', SITE_URL . 'get');
define('DEFAULT_IMG_PATH', 'img/');
define('DEFAULT_TEMP_IMG_PATH', 'public/files/customer_design');
define('USER_PROFILE_IMAGE_PATH', 'files/profile');
define('USER_PROFILE_THUMB_IMAGE_PATH', 'files/profile/thumb');
define('ADMIN_PROFILE_IMG_PATH_URL', 'files/admin_profile');
define('BANNERS_PATH', 'files/banners');
define('PRICE_IMG_PATH', 'files/price_files');
define('VECTOR_IMAGE_FILES_PATH', 'files/vector_image_files');
define('ATTACHMENTS_PATH', 'files/attachments/');
define('CONTACTUS_PATH', 'files/contact_us/');
define('MESSAGE_IMAGE_FILES_PATH', 'files/messages_image_files');
define('APPLICATION_PATH', 'files/order_form_files/application-files');
define('FABRIC_PATH', 'files/order_form_files/fabric-files');
define('TESTIMONIAL_PATH', 'files/testimonials');
define('TURNAROUND_PATH', 'files/order_form_files/turnaround-files');
define('DESIGN_PATH', 'files/designs');
// orders
define('CUSTOMER_DESIGNS_EXIST_PATH', 'files/customer_designs');
define('CUSTOMER_DESIGNS_PATH', 'customer_designs');
define('QUOTATION_FILES_PATH', 'quotation_files');
define('DESIGNER_FILES_EXIST_PATH', 'files/designer_files');
define('DESIGNER_FILES_PATH', 'designer_files');
define('DEGITIZER_FILES_PATH', 'digitizer_files');
define('SEWOUT_FILES_PATH', 'sewout_files');
define('SAMPLE_FILES_EXIST_PATH', 'files/sample_files');
define('SAMPLE_FILES_PATH', 'sample_files');
define('ATTACHMENT_FILE_PATH', 'attachments');
define('ATTACHMENT_FILE_EXIST_PATH', 'files/attachments');
define('TEMP_FILES_PATH', 'files/temp');
define('ORDER_FILES_PATH', 'files/order_files');
define('MONTHLY_INVOICE_PATH', 'files/monthly_payment_invoice');
define('EXCEL_FORMAT', 'xlsx');
define('ACTIVE_STATUS', 'Active');
define('INACTIVE_STATUS', 'Inactive');
define('DELETE_STATUS', 1);
define('LAST_ORDER', 22660);
define('LAST_OLD_ORDER', 22652);
//define('LAST_ORDER', 22450);
//define('LAST_OLD_ORDER', 22450);
define('SEWOUT_PRICE', 10);
define('SEWOUT_PAYMENT_LATER', 0);
define('ADDRESS_BOOK_ID', 95473);
define('LOAD_MORE', 12);
define('DEFAULT_IMAGE', FRONT_ASSET_URL . 'images/default-image.png');
define('BLANK_IMAGE', FRONT_ASSET_URL . 'images/default-img.png');
//define('S3_VISIBILITY', 'brijeshop9620');
// define('S3_VISIBILITY', 'public');
define('S3_VISIBILITY', 'private');
define('ACL_VISIBILITY', 'private');
define('PUBLIC_ACL_VISIBILITY', 'public-read');
define('GS_PATH_LOCAL', 'C:\Program Files\gs\gs9.53.3\bin\gswin64c.exe');
// define('GS_PATH_DEV_SERVER', '/usr/bin/gs');
//define('GS_PATH_DEV_SERVER', '/usr/bin/ghostscript');
define('GS_PATH_DEV_SERVER', '/www/wwwroot/primedigitizing.com/gs');
define('S3_URL', 'https://' . env('AWS_BUCKET') . '.s3.' . env('AWS_DEFAULT_REGION') . '.amazonaws.com/');
define('CACHE_CONTROL', 'max-age=315360000');

define('SENDPULSE_API_USER_ID', env('SENDPULSE_API_USER_ID'));
define('SENDPULSE_API_SECRET', env('SENDPULSE_API_SECRET'));
define('SENDPULSE_PATH_TO_ATTACH_FILE', env('SENDPULSE_PATH_TO_ATTACH_FILE'));

define('EMB_ALLOWED', '3');
define('VECTOR_ALLOWED', '3');
define('HALL_OF_FAME_ALLOWED', '2');

//Mailgun
define('MAILGUN_SECRET', env('MAILGUN_SECRET'));
define('MAILGUN_DOMAIN', env('MAILGUN_DOMAIN'));
define('MAILGUN_MODE', env('MAILGUN_MODE'));

define('VERIFY_LINK', 'verify-link');
define('WELCOME_TO_MELCO', 'welcome-to-prime-digitizing');
define('QUOTE_REQUEST_CONFIRMED', 'quote-request-confirmed');
define('QUOTATION_UPDATE', 'quotation-update');
define('ORDER_CONFIRMATION', 'order-confirmation');
define('ORDER_CONFIRMATION_WITH_SEWOUT', 'order-confirmation-with-sewout');
define('ORDER_DETAILS_UPDATED', 'order-details-updated');
define('ORDER_COMPLETED', 'order-completed');
define('ORDER_COMPLETED_ALLOW_WITHOUT_PAYMENT', 'order-completed-allow-without-payment');
define('EDIT_COMPLETED_WITH_PAID', 'edit-completed-with-paid');
define('EDIT_COMPLETED_NOT_PAID', 'edit-completed-not-paid');
define('ORDER_COMPLETED_WITH_PAYMENT_RECEIVED', 'order-completed-with-payment-received');
define('EDIT_REQUESTED', 'edit-requested');
define('ACCOUNT_DETAILS_UPDATED', 'account-details-updated');
define('NEW_MESSAGE', 'new-message');
define('PASSWORD_RESET_LINK', 'password-reset-link');
define('PASSWORD_RESET_SUCCESSFULLY', 'password-reset-successfully');
define('CONTACT_US_REPLAY', 'contact-us-reply');
define('ORDER_SINGLE_INVOICE_SEND', 'order-single-invoice-send');
define('PLACE_ORDER_ADMIN', 'place-order-admin');
define('ALLOW_ORDER_PAYMENT', 'allow_auto_payment');
define('CANCEL_ORDER_PAYMENT', 'cancel_auto_payment');
define('MONTHLY_PAYMENT', 'monthly-payment');
define('MONTHLY_PAYMENT_ADMIN', 'monthly-invoice-admin');
define('AUTO_PAYMENT_RECEIVED_FROM_CUSTOMER', 'auto-payment-received-from-customer');
define('DECLINED_MONTHLY_PAYMENT', 'declined-monthly-payment');
define('REQUIRED_UPFRONT_PAYMENT', 'required-upfront-payment');
define('REMOVED_UPFRONT_PAYMENT', 'remove-upfront-payment');
define('ORDER_REFUND', 'order-refund');
define('PAYMENT_FROM_OTHER_SOURCE', 'payment-from-other-source');
define('ORDER_CONFIRMATION_FREE_PAID_DESIGN', 'order-confirmation-free-paid-design');
define('MANUAL_PAYMENT', 'manual-payment');
define('ORDER_FILE_UPDATED', 'order-file-updated');

define('BEGINNER_LEVEL_ID', '1');

//Error message
define('STATUS_SUCCESS', 'Status changed successfully.');
define('STATUS_ERROR', 'You have some form errors. Please check below..');
define('PRICE_SUCCESS', 'Status changed successfully.');
define('ORDER_IN_PROCESS', 'order-in-process');
define('ORDER_CANCELLED', 'order-cancelled');
define('EDIT_REQUEST_CANCELLED', 'edit-request-cancelled');

//file size of upload file

define('IMAGE_MAX_FILE_SIZE', 5);
define('ZIP_MAX_FILE_SIZE', 50);

//define('FOUR_DAY_IMAGE_SESSION',345600);
//define('ONE_MONTH_IMAGE_SESSION',2628000);
define('FOUR_DAY_IMAGE_SESSION', 5760);
define('ONE_DAY_IMAGE_SESSION', 1440);
define('LOGGED_HOURS', 8);

define('TOTAL_FILE_UPLOAD_ALLOW', 10);
define('TOTAL_FILE_UPLOAD_ALLOW_OTHER', 5);

//Lock Unlock Text

define('LOCK_TEXT', 'Lock this option for all future orders');
define('UNLOCK_TEXT', 'Unlock this option for all future orders. Choosing different option in locked field will not change all future oders. Click on lock button to make changes for all future orders');

}
