<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\ArtSamples,
    App\Models\ArtVectors,
    App\Models\AllowedIps,
    App\Models\OrderImportantNotes,
    App\Models\OrderApplications,
    App\Models\OrderFabrics,
    App\Models\OrderFormat,
    App\Models\OrderNoOfDesignColors,
    App\Models\OrderStitch,
    App\Models\OrderThread,
    App\Models\PriceSettings,
    App\Models\customers,
    App\Models\Admin,
    App\Models\OrderTurnaround,
    App\Models\Countries,
    App\Models\AccessCountries;
use View,
    Redirect,
    Config,
    DB;
use Route;
use Hashids\Hashids;
use Carbon\Carbon;
use Sendpulse\RestApi\ApiClient;
use Mailgun\Mailgun;
use Sendpulse\RestApi\Storage\FileStorage;
use Session;

class Controller extends BaseController {

    use AuthorizesRequests,
        DispatchesJobs,
        ValidatesRequests;

    public function __construct() {

        $data = getCurrentControllerAction();
        $param = last(explode('/', url()->current()));
        $explode_data = explode("||", $data);
        $curr_action = (isset($explode_data[1])) ? $explode_data[1] : '';

//        $ip = \Request::ip();
        $ip = $this->getClientIPaddress();
//        $ip = '47.128.124.116';
        $location = \Location::get($ip);
        if (!empty($location)) {
            if ($curr_action == 'RequestIpForAllow') {
                $AllowIp = AllowedIps::where('country', $location->countryCode)->where('ip', $ip)->first();
                if (empty($AllowIp)) {
                    $AllowNewIp = new AllowedIps();
                    $AllowNewIp->ip = $ip;
                    $AllowNewIp->city = $location->cityName;
                    $AllowNewIp->country = $location->countryCode;
                    $AllowNewIp->created_at = date("Y-m-d H:i:s");
                    $AllowNewIp->e_read = '0';
                    $AllowNewIp->save();
                    event(new \App\Events\SendMessage('RequestIp'));
                    redirect(SITE_URL);
                }
            }

            $countryResult = AccessCountries::select('countries.country_code')->join('countries', 'countries.country_id', '=', 'site_access_countries.country_id')->get()->pluck('country_code')->toArray();
//            pr($countryResult);
//            if (!in_array($location->countryCode, ['US', 'CA', 'FR', 'AU', 'GB', 'DE', 'ES', 'JP', 'SG', 'HK', 'ZA', 'BR', 'GL', 'NZ', 'IL'])) {
            if (!in_array($location->countryCode, $countryResult)) {
                $Ips = AllowedIps::where('country', $location->countryCode)->where('ip', $ip)->where('is_allowed', 1)->first();
                if (empty($Ips)) {
                    abort(403, 'Unauthorized action.');
                }
            } else {
                $Ips = AllowedIps::where('ip', $ip)->where('is_allowed', 2)->first();
                if (!empty($Ips)) {
                    abort(403, 'Unauthorized action.');
                }
            }
        }
        $artVectorCommon = ArtVectors::where('e_image_type', 'vector')->where('e_status', '1')->get()->toArray();
        $artEmbroideryCommon = ArtVectors::where('e_image_type', 'embroidery')->where('e_status', '1')->get();
        if (count($artEmbroideryCommon) > 0) {
            if (count($artEmbroideryCommon) > 4) {
                $artEmbroideryCommon = $artEmbroideryCommon->random(4)->toArray();
            } else {
                $artEmbroideryCommon = $artEmbroideryCommon->random(count($artEmbroideryCommon))->toArray();
            }
        }

        $artSamplesCommon = array();
        if (count($artEmbroideryCommon) > 0 || count($artVectorCommon) > 0) {
            $artSamplesCommon[] = array_merge($artVectorCommon, $artEmbroideryCommon);
        }
        $siteSettings = \App\Models\SiteSettings::first();

        View::share(['artSamplesCommon' => $artSamplesCommon, 'siteSettings' => $siteSettings]);
    }

    public function getClientIPaddress() {
        if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
            $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
            $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        }
        $client = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote = $_SERVER['REMOTE_ADDR'];

        if (filter_var($client, FILTER_VALIDATE_IP)) {
            $clientIp = $client;
        } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
            $clientIp = $forward;
        } else {
            $clientIp = $remote;
        }
        if (empty($clientIp)) {
            $clientIp = \Request::ip();
        }

        return $clientIp;
    }

    public function getImportantNote() {
        $record = OrderImportantNotes::where(['is_active' => 1, 'is_deleted' => 0])->select('id', 'text')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = ucfirst(strtolower($val['text']));
            endforeach;
        endif;
        return $res;
    }

    public function getTurnaround() {
        $record = OrderTurnaround::where(['is_active' => 1, 'is_deleted' => 0])->select('id', 'text')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['text'];
            endforeach;
        endif;
        return $res;
    }

    public function getStitch() {
        $record = OrderStitch::where(['is_active' => 1, 'is_deleted' => 0])->select('id', 'text')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['text'];
            endforeach;
        endif;
        return $res;
    }

    public function getApplication() {
        $record = OrderApplications::where(['is_active' => 1, 'is_deleted' => 0, 'type' => 'Embroidery'])->select('id', 'name')->orderBy('sequence_no', 'asc')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['name'];
            endforeach;
        endif;
        return $res;
    }

    public function getAllApplication() {
        $record = OrderApplications::where(['type' => 'Embroidery'])->select('id', 'name')->orderBy('sequence_no', 'asc')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['name'];
            endforeach;
        endif;
        return $res;
    }

    public function getFabric() {
        $record = OrderFabrics::where(['is_active' => 1, 'is_deleted' => 0])->select('id', 'text')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['text'];
            endforeach;
        endif;
        return $res;
    }

    public function getThread() {
        $record = OrderThread::where(['is_active' => 1, 'is_deleted' => 0])->select('id', 'text')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['text'];
            endforeach;
        endif;
        return $res;
    }

    public function getOrderOption() {
        return [
            'importantNote' => $this->getImportantNote(),
            'turnaround' => $this->getTurnaround(),
            'stitch' => $this->getStitch(),
            'application' => $this->getApplication(),
            'fabric' => $this->getFabric(),
            'thread' => $this->getThread(),
            'no_of_design_colors' => $this->getNoOfDesignColors(),
        ];
    }

    public function getVectorOrderOption() {
        return [
            'application' => $this->getVectorApplication(),
            'format' => $this->getVectorFormat(),
            'turnaround' => $this->getTurnaround()
        ];
    }

    public function getNoOfDesignColors() {
        $record = OrderNoOfDesignColors::where(['is_active' => 1, 'is_deleted' => 0])->select('id', 'text')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['text']] = $val['text'];
            endforeach;
        endif;
        return $res;
    }

    public function getVectorApplication() {
        $record = OrderApplications::where(['is_active' => 1, 'is_deleted' => 0, 'type' => 'VectorArt'])->select('id', 'name')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['name'];
            endforeach;
        endif;
        return $res;
    }

    public function getVectorFormat() {
        $record = OrderFormat::where(['is_active' => 1, 'is_deleted' => 0])->select('id', 'text')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['text'];
            endforeach;
        endif;
        return $res;
    }

    public function verifyCaptcha($recaptcha_response) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'secret' => env('GOOGLE_RECAPTCHA_SECRAT_KEY'),
            'response' => $recaptcha_response,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ]);

        $resp = json_decode(curl_exec($ch));
        curl_close($ch);

        if ($resp->success) {
            return true;
        } else {
            return false;
        }
    }

    public function getOrderPrice($data, $customer_level_id = '') {
        $price = 10;
        if ($data['request_type'] == 'Embroidery') {
            $priceSetting = \App\Models\PriceSettings::where('e_price_type', 'Embroidery Pricing')->where('i_application_id', $data['v_application'])->where('e_design_type', $data['e_design_type'])->first();
        } else if ($data['request_type'] == 'Vectors') {
            $priceSetting = \App\Models\PriceSettings::where('e_price_type', 'Vector Art Pricing')->where('i_application_id', $data['v_application'])->first();
        }

        if (isset($priceSetting->id)) {
            $price = @json_decode($priceSetting->v_price, true);
            if ($customer_level_id == '') {
                $customer_level_id = auth()->guard('web')->user()->customer_level_id;
            }
            if (isset($price[$customer_level_id][$data['v_turnaround']])) {
                return $price[$customer_level_id][$data['v_turnaround']];
            }
        }

        return 0;
    }

    public function getStates() {
        return [
            'Alabama', 'Alaska', 'Arizona', 'Arkansas', 'California', 'Colorado', 'Connecticut', 'Delaware', 'District of Columbia', 'Florida', 'Georgia', 'Hawaii', 'Idaho', 'Illinois', 'Indiana', 'Iowa', 'Kansas', 'Kentucky', 'Louisiana', 'Maine', 'Maryland', 'Massachusetts', 'Michigan', 'Minnesota', 'Mississippi', 'Missouri', 'Montana', 'Nebraska', 'Nevada', 'New Hampshire', 'New Jersey', 'New Mexico', 'New York', 'North Carolina', 'North Dakota', 'Ohio', 'Oklahoma', 'Oregon', 'Pennsylvania', 'Rhode Island', 'South Carolina', 'South Dakota', 'Tennessee', 'Texas', 'Utah', 'Vermont', 'Virginia', 'Washington', 'West Virginia', 'Wisconsin', 'Wyoming'
        ];
    }

    public function getPricingApplication() {
        return [
            'embroidery' => $this->getApplication(),
            'vectorArt' => $this->getVectorApplication()
        ];
    }

    public function saveNotifications($data) {
        $notification = new \App\Models\Notifications;

        $notification->i_order_id = $data['i_order_id'];
        $notification->v_message = $data['v_message'];
        $notification->e_msg_sent_to = $data['e_msg_sent_to'];
        $notification->i_user_id = $data['i_user_id'];
        $notification->is_chat_notification = isset($data['is_chat_notification']) ? $data['is_chat_notification'] : 0;
        $notification->e_rel_type = isset($data['e_rel_type']) ? $data['e_rel_type'] : 'Embroidery Order';
        $notification->invoice_file = isset($data['invoice_file']) ? $data['invoice_file'] : null;
        $notification->is_payment_notification = isset($data['is_payment_notification']) ? $data['is_payment_notification'] : '0';
        $notification->is_payment_failed = isset($data['is_payment_failed']) ? $data['is_payment_failed'] : '0';
        $notification->created_at = Carbon::now();
        $siteSettings = \App\Models\SiteSettings::first();
        $flag = 'false';
        if ($data['e_msg_sent_to'] == 'Customer') {
            if (isset($siteSettings->is_notification_active) && $siteSettings->is_notification_active == '1') {
                $notification->save();
                $flag = 'false';
            }
        } else {
            $notification->save();
            $flag = 'true';
        }

        if ($flag == 'true') {
            $last_id = $notification->id - 1;
            if ($data['e_msg_sent_to'] == 'Admin') {
                if ($notification->is_chat_notification == 0) {
                    event(new \App\Events\SendMessage($data['e_msg_sent_to'], $last_id));
                } else {
                    event(new \App\Events\SendMessage('AdminChat', $last_id));
                }
            } else {
                event(new \App\Events\SendMessage($data['e_msg_sent_to'], $last_id));
            }
        }
    }

    public function saveOrderNotifications($data) {
        $notification = new \App\Models\OrderDashboardNotification;

        $notification->i_order_id = $data['i_order_id'];
        $notification->e_msg_sent_to = 'Admin';
        $notification->i_user_id = $data['i_user_id'];
        $notification->created_at = Carbon::now();

        $notification->save();
    }

    public function saveOrderLog($data) {
        $hashids = new Hashids();
        if (isset($data['show_user_type'])) {
            $orderlog = [];
            $index = 1;
            //$orderlog = new \App\Models\OrderLogs;
            foreach ($data['show_user_type'] as $show_user_type => $status) {
                $orderlog[$index]['i_order_id'] = $data['i_order_id'];
                if (isset($data['show_user_message'])) {
                    foreach ($data['show_user_message'] as $show_user_message_type => $show_user_message) {
                        if ($show_user_type == $show_user_message_type) {
                            $orderlog[$index]['v_message'] = isset($show_user_message) ? $show_user_message : null;
                        }
                    }
                } else {
                    $orderlog[$index]['v_message'] = $data['v_message'];
                }
                $orderlog[$index]['e_rel_type'] = isset($data['e_rel_type']) ? $data['e_rel_type'] : 'Embroidery Order';
                $orderlog[$index]['e_user_type'] = isset($data['e_user_type']) ? $data['e_user_type'] : null;
                $orderlog[$index]['user_id'] = isset($data['user_id']) ? $data['user_id'] : null;
                $orderlog[$index]['show_user_type'] = $show_user_type;
                $orderlog[$index]['show_user_id'] = null;
                if (isset($data['show_user_id'])) {
                    foreach ($data['show_user_id'] as $show_user_id_type => $show_user_id) {
                        if ($show_user_type == $show_user_id_type) {
                            $orderlog[$index]['show_user_id'] = isset($show_user_id) ? $show_user_id : null;
                        }
                    }
                }
                $orderlog[$index]['status'] = isset($status) ? $status : null;
                $orderlog[$index]['v_file'] = isset($data['v_file']) ? $data['v_file'] : null;
                $orderlog[$index]['v_file_name'] = isset($data['v_file_name']) ? $data['v_file_name'] : null;
                if (isset($data['e_user_type']) && isset($data['user_id']) && $data['e_user_type'] == 'Customer') {
                    $v_cust_id = Customers::where('id', $data['user_id'])->select('v_cust_id')->first();
                    $orderlog[$index]['v_user_id'] = $v_cust_id->v_cust_id;
                } elseif (isset($data['e_user_type']) && isset($data['user_id'])) {
                    $v_admin_id = Admin::where('id', $data['user_id'])->select('v_admin_id')->first();
                    $orderlog[$index]['v_user_id'] = $v_admin_id->v_admin_id;
                }
                $orderlog[$index]['created_at'] = Carbon::now();
                $index++;
            }

            $order_log_insert = \App\Models\OrderLogs::insert($orderlog);
        } else {
            $hashids = new Hashids();
            $orderlog = new \App\Models\OrderLogs;
            $orderlog->i_order_id = $data['i_order_id'];
            $orderlog->v_message = $data['v_message'];
            $orderlog->e_rel_type = isset($data['e_rel_type']) ? $data['e_rel_type'] : 'Embroidery Order';
            $orderlog->e_user_type = isset($data['e_user_type']) ? $data['e_user_type'] : null;
            $orderlog->user_id = isset($data['user_id']) ? $data['user_id'] : null;
            $orderlog->status = isset($data['status']) ? $data['status'] : null;
            $orderlog->v_file = isset($data['v_file']) ? $data['v_file'] : null;
            $orderlog->v_file_name = isset($data['v_file_name']) ? $data['v_file_name'] : null;
            if (isset($data['e_user_type']) && isset($data['user_id']) && $data['e_user_type'] == 'Customer') {
                $v_cust_id = Customers::where('id', $data['user_id'])->select('v_cust_id')->first();
                $orderlog->v_user_id = '<a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($data['user_id']) . '">' . $v_cust_id->v_cust_id . '</a>';
            } elseif (isset($data['e_user_type']) && isset($data['user_id'])) {
                $v_admin_id = Admin::where('id', $data['user_id'])->select('v_admin_id')->first();
                $orderlog->v_user_id = $v_admin_id->v_admin_id;
            }
            $orderlog->created_at = Carbon::now();

            $orderlog->save();
        }
    }

    public function getDiscount($data) {
        if (isset($data['promo_code']) && $data['promo_code'] != '') {
            $orderAmount = 0;
            if (isset($data['application']) && isset($data['turnaround'])) {
                if (isset($data['page']) && $data['page'] == 'Vector') {
                    $priceSetting = \App\Models\PriceSettings::where('i_application_id', $data['application'])->where('e_status', '1')->first();
                } else {
                    $priceSetting = \App\Models\PriceSettings::where('i_application_id', $data['application'])->where('e_design_type', $data['design_type'])->where('e_status', '1')->first();
                }

                if ($priceSetting) {
                    $price = json_decode($priceSetting->v_price, true);
                    $customer_level_id = auth()->guard('web')->user()->customer_level_id;
                    if (isset($price[$customer_level_id][$data['turnaround']])) {
                        $orderAmount = $price[$customer_level_id][$data['turnaround']];
                        /* $promocode = \App\Models\Promocodes::where('v_code', $data['promo_code'])->where(DB::raw('DATE(d_starts_date)'), '<=', date('Y-m-d'))->where(DB::raw('DATE(d_expiry_date)'), '>=', date('Y-m-d'))->where('e_status', '1')->first(); */
                        $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
                        $promocode = \App\Models\Promocodes::where('v_code', $data['promo_code'])->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1')->first();

                        if ($promocode) {
                            if ($promocode->d_expiry_date == '' || $promocode->d_expiry_date >= $start_date) {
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
                                    }
                                    $discountedAmount = $orderAmount - $discount;
                                }

                                if ($promocode->i_min_order_value !== null) {
                                    if ($orderAmount >= $promocode->i_min_order_value) {
                                        return [
                                            'id' => $promocode->id,
                                            'discount' => $discount,
                                        ];
                                    } else {
                                        return false;
                                    }
                                } else {
                                    return [
                                        'id' => $promocode->id,
                                        'discount' => $discount,
                                    ];
                                }
                            } else {
                                return false;
                            }
                        }
                        return false;
                    }
                }
            }
        }

        return false;
    }

    public function time_elapsed_string($datetime, $full = false) {
        $now = new \DateTime;
        $ago = new \DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = array(
            'y' => 'year',
            'm' => 'month',
            'w' => 'week',
            'd' => 'day',
            'h' => 'hour',
            'i' => 'minute',
            's' => 'second',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }

        if (!$full)
            $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . '' : 'just now';
    }

    public function time_elapsed_string_user($datetime, $full = false) {
        $now = new \DateTime;
        $ago = new \DateTime($datetime);
        $diff = $now->diff($ago);
        //$v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;
        $diff->y = floor(($diff->y * 365) / 7);
        $diff->m = floor(($diff->m * 30) / 7);
        $string = array(
            'y' => 'w',
            'm' => 'w',
            'w' => 'w',
            'd' => 'd',
            'h' => 'h',
            'i' => 'm',
            's' => 's',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v;
            } else {
                unset($string[$k]);
            }
        }
        $v = $diff->i;

        $minutes = $diff->days * 24 * 60;
        $minutes += $diff->h * 60;
        $minutes += $diff->i;
        // echo $minutes.' minutes';

        if (($minutes == 0 || $minutes == 1) && ($v == 0 || $v == 1)) {
            return 'just now';
        }

        if (!$full)
            $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . '' : 'just now';
    }

    function TimeToWords($time, $status) {
        $Times = explode(":", $time);
        if (isset($Times) && !empty($Times)) {
            $days = ($Times[0] > 1) ? 'days' : 'day';
            $hours = ($Times[1] > 1) ? 'hours' : 'hour';
            $minutes = ($Times[2] > 1) ? 'minutes' : 'minute';
            if ($status == 'remain') {
                $remainingTime = 'Remaining Time -';
                $remainingClass = 'text-success';
            } elseif ($status == 'delayed') {
                $remainingTime = 'Delayed By -';
                $remainingClass = 'text-danger';
            }

            $time_string = '';
            if ($Times[0] > 0) {
                $time_string = $Times[0] . ' ' . $days . ' ';
            }
            $remainingTime = '<span class="' . $remainingClass . '">' . $remainingTime . ' <br>' . $time_string . $Times[1] . ' ' . $hours . ' ' . $Times[2] . ' ' . $minutes . '</span>';
            return $remainingTime;
        }
    }

    public function getEnableApplicationId($category) {
        if ($category == 'Embroidery') {
            $order_option = $this->getOrderOption();
            $applicationIds = array_keys($order_option['application']);
            $priceSettingQuery = PriceSettings::join('order_applications', 'order_applications.id', '=', 'price_settings.i_application_id')->where('e_price_type', 'Embroidery Pricing')->where('e_status', '1')->select('price_settings.id', 'price_settings.e_design_type', 'price_settings.e_status', 'price_settings.i_application_id', 'price_settings.v_price');
            $priceSettingQuery->where(function ($q) use ($applicationIds) {
                foreach ($applicationIds as $key => $value) {
                    $q->orWhere(function ($q1) use ($value) {
                        $q1->where('i_application_id', $value)->where('e_design_type', 'Complex');
                        $q1->orWhere('i_application_id', $value)->where('e_design_type', 'Simple');
                    });
                }
            });

            $priceSettingQuery = $priceSettingQuery->orderBy('order_applications.sequence_no', 'asc')->get()->toArray();
        } else if ($category == 'Vectors') {
            $order_option = $this->getVectorOrderOption();
            $applicationIds = array_keys($order_option['application']);
            $priceSettingQuery = PriceSettings::where('e_price_type', 'Vector Art Pricing')->where('e_status', '1')->select('id', 'e_design_type', 'e_status', 'i_application_id', 'v_price')->get()->toArray();
        }
        $enableApplicationId = [];
        $priceSettings = [];

        foreach ($priceSettingQuery as $key => $value) {
            $enableApplicationId[$value['i_application_id']] = $value['i_application_id'];
            $value['v_price'] = json_decode($value['v_price'], true);
            $priceSettings[] = $value;
        }
        return ['enableApplicationId' => $enableApplicationId, 'priceSettings' => $priceSettings];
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

    public function getS3Client() {

        $s3 = \Aws\S3\S3Client::factory([
                    'credentials' => [
                        'key' => Config::get('filesystems.disks.s3.key'),
                        'secret' => Config::get('filesystems.disks.s3.secret')
                    ],
                    'version' => Config::get('filesystems.disks.s3.version'),
                    'region' => Config::get('filesystems.disks.s3.region')
        ]);
        return $s3;
    }

    public function getS3Bucket() {
        return Config::get('filesystems.disks.s3.bucket');
    }

    public function getPublicS3Client() {
        $s3 = \Aws\S3\S3Client::factory([
                    'credentials' => [
                        'key' => Config::get('filesystems.disks.publics3.key'),
                        'secret' => Config::get('filesystems.disks.publics3.secret')
                    ],
                    'version' => Config::get('filesystems.disks.publics3.version'),
                    'region' => Config::get('filesystems.disks.publics3.region')
        ]);
        return $s3;
    }

    public function getPublicS3Bucket() {
        return Config::get('filesystems.disks.publics3.bucket');
    }

    public function getEmailClient() {
        $SPApiClient = new ApiClient(SENDPULSE_API_USER_ID, SENDPULSE_API_SECRET, new FileStorage());
        return $SPApiClient;
    }

    public function getMailgunClient() {
        $mgClient = Mailgun::create(MAILGUN_SECRET, "https://api.mailgun.net");
        return $mgClient;
    }

    public function getMailgunDomain() {
        $domain = MAILGUN_DOMAIN;
        return $domain;
    }

    public static function getTime($date, $tz = '') {
        $date = date("Y-m-d H:i:s", strtotime($date));
        $dtz = DEFAULT_TZ;
        if ($tz == '') {
            if (isset(auth()->guard('web')->user()->timezone) && auth()->guard('web')->user()->timezone != '') {
                $tz = auth()->guard('web')->user()->timezone;
            } else {
                $tz = DEFAULT_TZ;
            }
        }
        if ($tz > $dtz) {
            $timezone = '-' . abs($tz - $dtz);
        } elseif ($dtz > $tz) {
            $timezone = '+' . abs($dtz - $tz);
        } else {
            $timezone = $dtz;
            $d = date('j M Y h:i A', strtotime($date));
            return $d;
        }
        $d = date('j M Y h:i A', strtotime($timezone . ' minutes', strtotime($date)));
        return $d;
    }

    public static function getDefaultTime($date, $dtz = '') {
        $date = date("Y-m-d H:i:s", strtotime($date));
        //$dtz = auth()->guard('web')->user()->timezone;
        if ($dtz == '') {
            if (isset(auth()->guard('web')->user()->timezone) && auth()->guard('web')->user()->timezone != '') {
                $dtz = auth()->guard('web')->user()->timezone;
            } else {
                $dtz = DEFAULT_TZ;
            }
        }
        $tz = DEFAULT_TZ;
        if ($tz > $dtz) {
            $timezone = '-' . abs($tz - $dtz);
        } elseif ($dtz > $tz) {
            $timezone = '+' . abs($dtz - $tz);
        } else {
            $timezone = $dtz;
        }

        $d = date('Y-m-d H:i:s', strtotime($timezone . ' minutes', strtotime($date)));
        return $d;
    }

    public static function getUserId($user_type, $user_id) {
        if ($user_type == 'Customer') {
            $v_cust_id = Customers::where('id', $user_id)->select('v_cust_id')->first();
            return $v_cust_id->v_cust_id;
        } else {
            $v_admin_id = Admin::where('id', $user_id)->select('v_admin_id')->first();
            return $v_admin_id->v_admin_id;
        }
    }
}
