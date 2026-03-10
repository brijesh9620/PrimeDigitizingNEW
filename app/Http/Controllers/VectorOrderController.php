<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\OrderDetail;
use App\Models\VectorOrders;
use App\Models\VectorOrderDetail;
use App\Models\EmailTemplate;
use App\Models\OrderTransactions;
use App\Models\OrderComments;
use App\Models\PriceSettings;
use App\Models\CustomerLockDetail;
use App\Models\Cms;
use Illuminate\Http\Request;
use App\Jobs\SendEmailJob;
use App\Models\OrderTurnaround;
use App\Models\OrderApplications;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use DB,
    Session,
    Validator;

class VectorOrderController extends Controller {

    public function placeOrder(Request $request) {
        $order_option = $this->getVectorOrderOption();

        $Data = $this->getEnableApplicationId('Vectors');
        $enableApplicationId = $Data['enableApplicationId'];
        $priceSettings = $Data['priceSettings'];

        $applicationData = [];
        foreach ($enableApplicationId as $key => $val) {
            $application = OrderApplications::where('id', $val)->first();
            $applicationData[$key]['v_image'] = $application->v_image;
            $applicationData[$key]['v_active_image'] = $application->v_active_image;
        }

        $turnaroundData = [];
        foreach ($order_option['turnaround'] as $key => $val) {
            $turnaround = OrderTurnaround::where('id', $key)->first();
            $turnaroundData[$key]['v_image'] = $turnaround->v_image;
            $turnaroundData[$key]['v_active_image'] = $turnaround->v_active_image;
        }

        $paymentReceived = 0;
        $autoCanceled = 0;

        if (auth()->guard('web')->check()) {
            $user = auth()->guard('web')->user();
            if ($user->e_allow_monthly_payment == 1) {
                $transaction = orderTransactions::where('customer_id', $user->id)->where('v_transaction_status', 'Failed')->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();

                if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                    $todayDate = date("Y-m-d");
//                $days = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : DEFAULT_LIMIT;
//                $nextPaymentDate = date("Y-m-d", strtotime("+".$days." days", strtotime($user->next_payment_date)));
                    $date = "Y-m-" . DEFAULT_LIMIT;
                    $nextPaymentDate = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : date($date, strtotime('+1 month'));
                    if ($todayDate >= $nextPaymentDate) {
                        $paymentReceived = 1;
                    }
                }
            } else {
                if ($user->e_allow_monthly_payment == 0 && $user->auto_payment_canceled_date != null && $user->is_get_old_order_payment == '1') {
                    $start_date = date('Y-m-d', strtotime($user->payment_start_date));
                    $end_date = date('Y-m-d', strtotime($user->auto_payment_canceled_date));
                    $orders = Orders::where('i_customer_id', $user->id)->where('e_request_type', 'Place Order')->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where(DB::raw('DATE(`created_at`)'), '>=', $start_date)->where(DB::raw('DATE(`created_at`)'), '<', $end_date)->get();

                    if (isset($orders) && !empty($orders) && count($orders) > 0) {
                        $todayDate = date("Y-m-d");
//                    $days = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : DEFAULT_LIMIT;
//                    $nextPaymentDate = date("Y-m-d", strtotime("+" . $days . " days", strtotime($user->auto_payment_canceled_date)));
                        $date = "Y-m-" . DEFAULT_LIMIT;
                        $nextPaymentDate = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : date($date, strtotime('+1 month'));
                        if ($todayDate >= $nextPaymentDate) {
                            $autoCanceled = 1;
                        }
                    }
                }
            }

            $customerLockDetail = CustomerLockDetail::where('customer_id', auth()->guard('web')->user()->id)->where('request_type', "Vectors")->first();
        }

        $cmsPages = Cms::find(14);
        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;

        return view('vector-place-order', ['meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'order_option' => $order_option, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'request_for' => 'Place Order', 'customerLockDetail' => (isset($customerLockDetail) ? $customerLockDetail : null), 'applicationData' => $applicationData, 'turnaroundData' => $turnaroundData, 'paymentReceived' => $paymentReceived, 'autoCanceled' => $autoCanceled]);
    }

    public function placeOrderAfterLogin(Request $request) {

        if (Session::has('vector_place_order_data')) {
            $data = Session::get('vector_place_order_data');

            if (!empty($data)) {
                if (auth()->guard('web')->check()) {

                    $res = $this->saveOrder($data);

                    if ($res != 'FAILED') {
                        if ($res->e_request_type == 'Place Order') {
                            Session::flash('order_place_success', 'Order placed.');
                            $request->session()->forget('vector_place_order_data');

                            $this->sendMailPlaceOrder($res);

                            return redirect('vector-art-order/' . $res->v_order_id);
                        } else {
                            $this->sendQuoteMail($res);
                            Session::flash('order_place_success', 'Order placed.');
                            $request->session()->forget('vector_place_order_data');
                            return redirect('vector-art-quotation/' . $res->v_order_id);
                        }
                    } else {
                        Session::flash('order_place_error', 'Please try again later.');
                        return redirect('place-order');
                    }
                }
            }
        }

        exit;
    }

    protected function saveOrder($data, $action = 'Add') {
        if ($action == 'Add') {
            $checkOrderId = VectorOrders::where('v_order_id', '22461')->first();
            if ($checkOrderId) {
                $checkOrderId = VectorOrders::orderBy('id', 'desc')->first();
                $order_id = $checkOrderId->v_order_id += 1;
            } else {
                $order_id = 22461;
            }

            $order = new VectorOrders;
            $order->i_order_status_id = '1';
            $order->e_request_type = isset($data['place_order']) ? 'Place Order' : 'Get A Quote';
            $order->v_order_id = $order_id;
            $order_update = OrderUpdates::where('id', 1)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $order->update_order = $order_update->text;
            }
        } else {
            $order = VectorOrders::where('id', $data['id'])->first();
            $order_update = OrderUpdates::where('id', 13)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $order->update_order = $order_update->text;
            }
        }

        $order->i_customer_id = auth()->guard('web')->user()->id;
        $order->d_total_price = $this->getOrderPrice($data);

        if ($action == 'Add') {
            if (isset($data['promo_code']) && $data['promo_code'] !== '' && isset($data['promo_code_id']) && $data['promo_code_id'] !== '') {
                $res = $this->getDiscount(['promo_code' => $data['promo_code'], 'turnaround' => $data['v_turnaround'], 'application' => $data['v_application'], 'page' => 'Vector']);
                if ($res && isset($res['id'])) {
                    $order->i_promocode_id = $res['id'];
                    $order->d_discount_amount = $res['discount'];
                    $order->v_promocode_name = $data['promo_code'];
                }
            }
        }

        if ($order->save()) {
            if ($action == 'Add') {
                /* $order_id = $order->id + 1000;
                  $order->v_order_id = str_pad($order_id, 6, "0", STR_PAD_LEFT);
                  $order->save(); */

                $order_detail = new VectorOrderDetail;
            } else {
                $order_detail = $order->order_detail;
            }

            $order_detail->i_order_id = $order->id;
            $order_detail->v_design_name = $data['v_design_name'];
            $order_detail->v_po_number = isset($data['v_po_number']) && $data['v_po_number'] != '' ? $data['v_po_number'] : null;
            $order_detail->e_dimensions_type = $data['e_dimensions_type'];
            $order_detail->d_dimensions_width = $data['d_dimensions_width'];
            $order_detail->d_dimensions_height = $data['d_dimensions_height'];
            ;
            $order_detail->e_include_background_color = isset($data['e_include_background_color']) && $data['e_include_background_color'] != '' ? $data['e_include_background_color'] : null;
            $order_detail->v_turnaround = $data['v_turnaround'];
            $order_detail->v_application = $data['v_application'];
            $order_detail->v_no_of_design_colors = $data['v_no_of_design_colors'];
            $order_detail->v_printing_process = isset($data['v_printing_process']) && $data['v_printing_process'] != '' ? $data['v_printing_process'] : null;
            $order_detail->v_format = isset($data['v_format']) && $data['v_format'] != '' ? $data['v_format'] : null;
            $order_detail->v_color = isset($data['v_color']) && $data['v_color'] != '' ? $data['v_color'] : null;
            $order_detail->v_other_color = isset($data['v_color']) && $data['v_color'] != '' && $data['v_color'] == 'Other' ? $data['v_other_color'] : null;
            $order_detail->t_comments = $data['t_comments'];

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
                if (isset($data['v_design'])) {
                    $designs = $data['v_design'];
                    $files_name = [];
                    foreach ($designs as $index => $file) {
                        $filename = 'design-' . str_random(5) . $index . '_' . $file->getClientOriginalName();
                        if ($file->move(CUSTOMER_DESIGNS_PATH, $filename)) {
                            $files_name[] = $filename;
                        }
                    }
                    $order_detail->v_design = count($data['v_design']) > 0 ? '["' . implode('","', $files_name) . '"]' : null;
                }
            }

            if (isset($data['v_suporting_design1_temp'])) {
                if (file_exists(TEMP_FILES_PATH . $data['v_suporting_design1_temp'])) {
                    if (rename(TEMP_FILES_PATH . $data['v_suporting_design1_temp'], CUSTOMER_DESIGNS_PATH . $data['v_suporting_design1_temp'])) {
                        $order_detail->v_suporting_design1 = '["' . $data['v_suporting_design1_temp'] . '"]';
                    }
                }
            } else {
                if (isset($data['v_suporting_design1'])) {
                    $file = $data['v_suporting_design1'];
                    $filename = 'suporting_design-' . str_random(5) . '_' . $file->getClientOriginalName();
                    $file->move(CUSTOMER_DESIGNS_PATH, $filename);
                    $order_detail->v_suporting_design1 = '["' . $filename . '"]';
                }
            }

            if (isset($data['v_suporting_design2_temp'])) {
                if (file_exists(TEMP_FILES_PATH . $data['v_suporting_design2_temp'])) {
                    if (rename(TEMP_FILES_PATH . $data['v_suporting_design2_temp'], CUSTOMER_DESIGNS_PATH . $data['v_suporting_design2_temp'])) {
                        $order_detail->v_suporting_design2 = '["' . $data['v_suporting_design2_temp'] . '"]';
                    }
                }
            } else {
                if (isset($data['v_suporting_design2'])) {
                    $file = $data['v_suporting_design2'];
                    $filename = 'suporting_design-' . str_random(5) . '_' . $file->getClientOriginalName();
                    $file->move(CUSTOMER_DESIGNS_PATH, $filename);
                    $order_detail->v_suporting_design2 = '["' . $filename . '"]';
                }
            }

            if ($order_detail->save()) {
                return $order;
            } else {
                return 'FAILED';
            }
        }

        return 'FAILED';
    }

    public function myOrders(Request $request) {
        $data = $request->all();

        $order_option = $this->getVectorOrderOption();
        $applicationIds = array_keys($order_option['application']);
        $priceSettingQuery = PriceSettings::where('e_price_type', 'Vector Art Pricing')->where('e_status', '1')->select('id', 'e_design_type', 'e_status', 'i_application_id', 'v_price')->get()->toArray();

        $enableApplicationId = [];

        foreach ($priceSettingQuery as $key => $value) {
            $enableApplicationId[$value['i_application_id']] = $value['i_application_id'];
        }

        $myOrders = new Orders;
        $myOrders = $myOrders->where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Place Order')->where('request_type', 'Vectors');

        if (isset($data['order_type']) && $data['order_type'] != '') {
            if ($data['order_type'] == 'current') {
                $myOrders = $myOrders->whereIn('i_order_status_id', ['1', '2', '3', '4', '5', '8']);
            } else if ($data['order_type'] == 'past') {
                $myOrders = $myOrders->whereIn('i_order_status_id', ['6', '7']);
            }
        }

        if (isset($data['order_status']) && $data['order_status'] != '') {
            if ($data['order_status'] == 'new') {
                $myOrders = $myOrders->whereIn('i_order_status_id', ['1']);
            } else if ($data['order_status'] == 'in-process') {
                $myOrders = $myOrders->whereIn('i_order_status_id', ['2', '3', '4', '5', '8']);
            } else if ($data['order_status'] == 'completed') {
                $myOrders = $myOrders->whereIn('i_order_status_id', ['6', '7']);
            }
        }


        $myOrders = $myOrders->with(['order_status', 'order_detail', 'designer' => function($q) {
                        $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
                    }])->whereHas('order_detail')->orderBy('created_at', 'desc');

        if (isset($data['v_application']) && $data['v_application'] != '') {
            $v_application = $data['v_application'];
            $myOrders = $myOrders->whereHas('order_detail', function($q) use($v_application) {
                $q = $q->where('v_application', $v_application);
            });
        }

        // if(isset($data['e_design_type']) && $data['e_design_type'] != '') {
        //     $e_design_type = $data['e_design_type'];
        //     $myOrders = $myOrders->whereHas('order_detail', function($q) use($e_design_type){
        //         $q = $q->where('e_design_type',$e_design_type);
        //     });
        // }

        $myOrders = $myOrders->get();

        return view('my-vector-orders', ['meta_title' => 'My Cector Orders', 'myOrders' => $myOrders, 'order_option' => $order_option, 'enableApplicationId' => $enableApplicationId, 'data' => $data]);
    }

    public function editOrder($order_id, Request $request) {
        $order_option = $this->getVectorOrderOption();
        $record = VectorOrders::where('i_customer_id', auth()->guard('web')->user()->id)->with(['order_status', 'order_detail'])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
        $applicationIds = array_keys($order_option['application']);

        $priceSettingQuery = PriceSettings::where('e_price_type', 'Vector Art Pricing')->where('e_status', '1')->select('id', 'e_status', 'i_application_id', 'v_price')->get()->toArray();

        $enableApplicationId = [];
        $priceSettings = [];

        foreach ($priceSettingQuery as $key => $value) {
            $enableApplicationId[$value['i_application_id']] = $value['i_application_id'];
            $value['v_price'] = json_decode($value['v_price'], true);
            $priceSettings[] = $value;
        }

        if ($request->isMethod('post')) {
            $data = $request->all();

            if (!empty($data)) {
                $validator = Validator::make($data, [
                            "v_design_name" => 'required',
                            "d_dimensions_width" => 'required_without:d_dimensions_height',
                            "d_dimensions_height" => 'required_without:d_dimensions_width',
                            "e_dimensions_type" => 'required',
                            "e_include_background_color" => 'required',
                            "v_application" => 'required',
                            "v_turnaround" => 'required',
                            'g-recaptcha-response' => 'required|recaptcha'
                ]);

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput($request->input());
                } else {
                    if (auth()->guard('web')->check()) {
                        $res = $this->saveOrder($data, 'Edit');

                        if ($res != 'FAILED') {

                            if ($res->e_request_type == 'Place Order') {

                                $this->orderUpdateLog($record, $res, 'Place Order');

                                Session::flash('order_place_success', 'Order updated.');
                                return redirect('vector-art-order/' . $res->v_order_id);
                            } else {
                                $this->orderUpdateLog($record, $res, 'Quotation');
                                Session::flash('order_place_success', 'Quotation updated.');
                                return redirect('vector-art-quotation/' . $res->v_order_id);
                            }
                        } else {
                            Session::flash('order_general_error', 'Please try again later.');
                            if ($res->e_request_type == 'Place Order') {
                                return redirect('orders');
                            } else {
                                return redirect('quotations');
                            }
                        }
                    }
                }
            }
        }

        if (isset($record->i_order_status_id) && $record->i_designer_id === null) {
            return view('edit-vector-order', ['meta_title' => 'Edit Order ' . $record->v_order_id, 'order_option' => $order_option, 'record' => $record, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'request_for' => 'Place Order', 'request_for' => 'Place Order']);
        }

        Session::flash('order_general_error', 'Please try again later.');

        return redirect('/vector-art-orders');
    }

    public function orderDetails($order_id) {
        $order_option = $this->getVectorOrderOption();

        $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Place Order')->with(['order_status', 'order_detail'])->where('v_order_id', $order_id)->where('request_type', 'Vectors')->whereHas('order_detail')->first();

        if (isset($record->i_order_status_id)) {
            OrderComments::where('i_order_id', $record->id)->whereNotNull('i_adminuser_id')->where('e_read', '0')->update(['e_read' => '1']);
            return view('vector-order-details', ['title' => 'Vector Order Detail' . $record->v_order_id, 'order_option' => $order_option, 'record' => $record]);
        }

        Session::flash('order_general_error', 'Please try again later.');

        return redirect('/vector-art-orders');
    }

    public function additionalCostApproved($order_id) {
        $order = VectorOrders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Place Order')->where('v_order_id', $order_id)->first();
        if (isset($order->i_order_status_id)) {
            $order->i_order_status_id = 3;
            if ($order->save()) {
                $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                foreach ($admins as $key => $value) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['e_rel_type'] = 'Vector Order';
                    $notificationData['i_user_id'] = $value;
                    $notificationData['v_message'] = 'Approved additional cost';
                    $this->saveNotifications($notificationData);
                }

                $orderLog = [];
                $orderLog['i_order_id'] = $order->id;
                $orderLog['e_rel_type'] = 'Vector Order';
                $orderLog['v_message'] = 'Additional cost approved';
                $orderLog['e_user_type'] = 'Customer';
                $orderLog['user_id'] = auth()->guard('admin')->user()->id;
                //$orderLog['status'] = 'New Order';
                $this->saveOrderLog($orderLog);

                Session::flash('order_place_success', 'Thank you for the confirming the additional cost.');
                return redirect('vector-art-order/' . $order_id);
            }
        }

        Session::flash('order_general_error', 'Please try again later.');
    }

    public function orderPayment($order_id) {
        $order = VectorOrders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Place Order')->where('v_order_id', $order_id)->first();
        if (isset($order->i_order_status_id)) {
            require_once ( base_path('app/Libraries/PayPal/vendor/autoload.php'));
            $client_id = $clientSecretKey = '';
            /* if (env('PAYMENT_MODE') == 'sandbox') {
              $client_id = env('PAYPAL_SANDBOX_API_CLIENT_ID');
              $clientSecretKey = env('PAYPAL_SANDBOX_API_CLIENT_SECRET');
              } else {
              $client_id = env('PAYPAL_LIVE_API_CLIENT_ID');
              $clientSecretKey = env('PAYPAL_LIVE_API_CLIENT_SECRET');
              } */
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

            $payer = new \PayPal\Api\Payer();
            $payer->setPaymentMethod('paypal');

            $needToPay = $order->d_total_price + $order->d_additional_cost - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
            $paidAmount = $order->getPaidAmount();
            $orderTotal = ($needToPay - $paidAmount);

            $item1 = new \PayPal\Api\Item();
            $item1->setName($order->order_detail->v_design_name)
                    ->setCurrency('USD')
                    ->setQuantity(1)
                    ->setPrice($orderTotal);

            $itemList = new \PayPal\Api\ItemList();
            $itemList->setItems(array($item1));

            $amount = new \PayPal\Api\Amount();
            $amount->setCurrency("USD")->setTotal($orderTotal);

            $transaction = new \PayPal\Api\Transaction();
            $transaction->setAmount($amount);

            $redirectUrls = new \PayPal\Api\RedirectUrls();
            $redirectUrls->setReturnUrl(SITE_URL . 'vector-art-order/payment-response/' . $order->v_order_id)->setCancelUrl(SITE_URL . 'vector-art-order/payment-cancel/' . $order->v_order_id);

            $payment = new \PayPal\Api\Payment();
            $payment->setIntent('sale')
                    ->setPayer($payer)
                    ->setTransactions(array($transaction))
                    ->setRedirectUrls($redirectUrls);

            try {
                $payment->create($apiContext);

                $orderTransaction = new OrderTransactions;
                $orderTransaction->i_order_id = $order->id;
                $orderTransaction->v_payment_id = $payment->id;
                $orderTransaction->v_transaction_amount = $orderTotal;
                $orderTransaction->v_transaction_status = ucfirst($payment->state);
                $orderTransaction->e_order_type = 'Vector';
                $orderTransaction->created_at = Carbon::now();
                $orderTransaction->save();

                $url = $payment->getApprovalLink();

                return redirect()->to($url);
            } catch (\PayPal\Exception\PayPalConnectionException $ex) {
                $res = $ex->getData();

                $res = json_decode($res, true);
                if (isset($res['error_description'])) {
                    Session::flash('order_general_error', $res['error_description']);
                } else if (isset($res['details'][0]['issue'])) {
                    Session::flash('order_general_error', $res['details'][0]['issue']);
                } else {
                    Session::flash('order_general_error', 'Your request cannot be processed at this time. Please try again later. If this message persists, please <a href="' . SITE_URL . 'contact-us">contact us</a>');
                }

                return redirect('/vector-art-orders');
            }
        }

        Session::flash('order_general_error', 'Your request cannot be processed at this time. Please try again later. If this message persists, please <a href="' . SITE_URL . 'contact-us">contact us</a>');

        return redirect('/vector-art-orders');
    }

    public function paymentResponse($order_id, Request $request) {
        $data = $request->all();
        $order = VectorOrders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Place Order')->where('v_order_id', $order_id)->first();

        if (isset($order->i_order_status_id)) {
            require_once ( base_path('app/Libraries/PayPal/vendor/autoload.php'));

            $client_id = $clientSecretKey = '';
            /* if (env('PAYMENT_MODE') == 'sandbox') {
              $client_id = env('PAYPAL_SANDBOX_API_CLIENT_ID');
              $clientSecretKey = env('PAYPAL_SANDBOX_API_CLIENT_SECRET');
              } else {
              $client_id = env('PAYPAL_LIVE_API_CLIENT_ID');
              $clientSecretKey = env('PAYPAL_LIVE_API_CLIENT_SECRET');
              } */

            $payPalDetail = [];
            $payPalDetail = getPayPalKey();
            $client_id = $payPalDetail['client_id'];
            $clientSecretKey = $payPalDetail['clientSecretKey'];

            $apiContext = new \PayPal\Rest\ApiContext(
                    new \PayPal\Auth\OAuthTokenCredential(
                    $client_id, // ClientID
                    $clientSecretKey // ClientSecret
                    )
            );

            $apiContext->setConfig([
                'mode' => $payPalDetail['mode']
            ]);

            $payment = \PayPal\Api\Payment::get($data['paymentId'], $apiContext);

            $execution = (new \PayPal\Api\PaymentExecution())
                    ->setPayerId($data['PayerID'])
                    ->setTransactions($payment->getTransactions());

            try {
                $payment->execute($execution, $apiContext);
                if ($payment->state == 'approved') {

                    $orderTransaction = OrderTransactions::where('v_payment_id', $payment->id)->where('i_order_id', $order->id)->first();
                    if (!empty($orderTransaction)) {
                        $orderTransaction->v_transaction_status = ucfirst($payment->state);
                        $orderTransaction->v_transaction_id = $payment->transactions[0]->related_resources[0]->sale->id;
                        $orderTransaction->v_transaction_amount = $payment->transactions[0]->amount->total;
                        $orderTransaction->v_transaction_currency = $payment->transactions[0]->amount->currency;
                        $orderTransaction->save();

                        if (in_array($order->i_order_status_id, [1, 2, 3, 4, 5]) && $order->e_upfront_payment == '1') {
                            
                        } else {
                            $order->i_order_status_id = '7';
                        }
                        $order->save();

                        //Send to Customer
                        $objEmailTemplate = EmailTemplate::find(11)->toArray();
                        $strTemplate = $objEmailTemplate['t_email_content'];
                        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                        $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                        $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'vector-art-order/' . $order->v_order_id, $strTemplate);
                        $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);

                        $strTemplate = str_replace(['[ORDER_ID]', '[PAYMENT_DATE]', '[TOTAL_AMOUNT]', '[TRANSACTION_ID]'], [$order->v_order_id, Carbon::createFromFormat('Y-m-d H:i:s', $orderTransaction->created_at)->format('m-d-Y H:i A'), '$' . number_format($orderTransaction->v_transaction_amount, 2), $orderTransaction->v_transaction_id], $strTemplate);

                        $sendEmailData['from'] = CONTACT_EMAIL_ID;
                        $sendEmailData['from_name'] = SITE_NAME;
                        $sendEmailData['strTemplate'] = $strTemplate;
                        $sendEmailData['subject'] = $subject;
                        $sendEmailData['email'] = $order->customer->v_email;
                        $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                        dispatch($sendEmail);

                        //Send to Admin
                        $objEmailTemplate = EmailTemplate::find(10)->toArray();
                        $strTemplate = $objEmailTemplate['t_email_content'];
                        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                        $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                        $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'vector-art-order/detail/' . $order->id, $strTemplate);

                        $strTemplate = str_replace(['[ORDER_ID]', '[PAYMENT_DATE]', '[TOTAL_AMOUNT]', '[TRANSACTION_ID]'], [$order->v_order_id, Carbon::createFromFormat('Y-m-d H:i:s', $orderTransaction->created_at)->format('m-d-Y H:i A'), '$' . number_format($orderTransaction->v_transaction_amount, 2), $orderTransaction->v_transaction_id], $strTemplate);

                        $sendEmailData['from'] = CONTACT_EMAIL_ID;
                        $sendEmailData['from_name'] = SITE_NAME;
                        $sendEmailData['strTemplate'] = $strTemplate;
                        $sendEmailData['subject'] = $subject;

                        $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
                        $sendEmailData['email'] = ORDER_UPDATE_EMAIL_ID;
                        $sendEmailData['strTemplate'] = $email_body;
                        $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                        dispatch($sendEmail);

                        $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                        foreach ($admins as $key => $value) {
                            $notificationData = [];
                            $notificationData['i_order_id'] = $order->id;
                            $notificationData['e_msg_sent_to'] = 'Admin';
                            $notificationData['e_rel_type'] = 'Vector Order';
                            $notificationData['i_user_id'] = $value;
                            $notificationData['v_message'] = 'Payment received';
//                            $this->saveNotifications($notificationData);
                        }


                        $orderLog = [];
                        $orderLog['i_order_id'] = $order->id;
                        $orderLog['e_rel_type'] = 'Vector Order';
                        $orderLog['v_message'] = '$' . $payment->transactions[0]->amount->total . ' Payment Received';
                        $orderLog['e_user_type'] = 'Customer';
                        $orderLog['user_id'] = auth()->guard('web')->user()->id;
                        $orderLog['status'] = 'Paid';
                        $this->saveOrderLog($orderLog);
                    }

                    if ($order->i_order_status_id == '6') {
                        Session::flash('download.in.the.next.request', SITE_URL . 'download-file/' . $order->design_files->v_designer_file);
                    }

                    Session::flash('order_payment_success', 'Thank you! Transaction completd. The Payment Referece Id is <strong>' . $orderTransaction->v_payment_id . '</strong>');

                    return redirect('vector-art-order/' . $order->v_order_id);
                } else {
                    $orderTransaction = OrderTransactions::where('v_payment_id', $data['paymentId'])->where('i_order_id', $order->id)->first();
                    if (!empty($orderTransaction)) {
                        $orderTransaction->v_transaction_status = 'Failed';
                        $orderTransaction->save();
                    }
                }
            } catch (\PayPal\Exception\PayPalConnectionException $ex) {
                $res = $ex->getData();

                $res = json_decode($res, true);

                $orderTransaction = OrderTransactions::where('v_payment_id', $data['paymentId'])->where('i_order_id', $order->id)->first();
                if (!empty($orderTransaction)) {
                    $orderTransaction->v_transaction_status = 'Failed';
                    $orderTransaction->save();
                }

                if (isset($res['error_description'])) {
                    Session::flash('sample_download_error', $res['error_description']);
                } else if (isset($res['details'][0]['issue'])) {
                    Session::flash('sample_download_error', $res['details'][0]['issue']);
                } else {
                    Session::flash('sample_download_error', 'Your request cannot be processed at this time. Please try again later. If this message persists, please <a href="' . SITE_URL . 'contact-us">contact us</a>');
                }
                return redirect('/orders');
            }
        }
    }

    public function paymentCancel($order_id, Request $request) {
        $orderTransaction = OrderTransactions::where('i_order_id', $order_id)->where('e_order_type', 'Vector')->first();
        if (!empty($orderTransaction)) {
            $orderTransaction->v_transaction_status = 'Canceled';
            $orderTransaction->save();
        }

        Session::flash('order_general_error', 'Your payment transaction was canceled.');

        return redirect('/vector-art-orders');
    }

    public function paymentMethod($order_id) {
        $order = VectorOrders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Place Order')->where('v_order_id', $order_id)->first();
        if (isset($order->i_order_status_id)) {
            return view('partials.payment-method', ['record' => $order, 'page' => 'Vector']);
        }
    }

    public function stripePayment($order_id, Request $request) {
        if ($request->isMethod('post')) {
            $order = VectorOrders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Place Order')->where('v_order_id', $order_id)->first();

            if (isset($order->i_order_status_id)) {
                $data = $request->all();
                require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

                /* if (env('PAYMENT_MODE') == 'sandbox') {
                  $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
                  } else {
                  $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
                  } */
                $secretKey = getStripeKey('secret');
                \Stripe\Stripe::setApiKey($secretKey);

                $needToPay = $order->d_total_price + $order->d_additional_cost - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
                $paidAmount = $order->getPaidAmount();
                $orderTotal = ($needToPay - $paidAmount);

                try {
                    //code...
                    $token = $data['stripe_token'];
                    $charge = \Stripe\Charge::create([
                                'amount' => ($orderTotal * 100),
                                'currency' => 'USD',
                                'description' => $order->order_detail->v_design_name,
                                'source' => $token,
                    ]);

                    if ($charge->status == 'succeeded') {

                        $orderTransaction = new OrderTransactions;
                        $orderTransaction->i_order_id = $order->id;
                        $orderTransaction->v_payment_id = $charge->id;
                        $orderTransaction->v_transaction_amount = $orderTotal;
                        $orderTransaction->v_transaction_status = 'Approved';
                        $orderTransaction->e_order_type = 'Vector';
                        $orderTransaction->v_transaction_id = $charge->balance_transaction;
                        $orderTransaction->v_transaction_amount = ($charge->amount / 100);
                        $orderTransaction->v_transaction_currency = strtoupper($charge->currency);
                        $orderTransaction->e_payment_method = 'Stripe';
                        $orderTransaction->created_at = Carbon::now();
                        $orderTransaction->save();

                        $order->i_order_status_id = '7';
                        $order->save();

                        //Send to Customer
                        $objEmailTemplate = EmailTemplate::find(11)->toArray();
                        $strTemplate = $objEmailTemplate['t_email_content'];
                        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                        $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                        $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'vector-art-order/' . $order->v_order_id, $strTemplate);
                        $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);

                        $strTemplate = str_replace(['[ORDER_ID]', '[PAYMENT_DATE]', '[TOTAL_AMOUNT]', '[TRANSACTION_ID]'], [$order->v_order_id, Carbon::createFromFormat('Y-m-d H:i:s', $orderTransaction->created_at)->format('m-d-Y H:i A'), '$' . number_format($orderTransaction->v_transaction_amount, 2), $orderTransaction->v_transaction_id], $strTemplate);

                        $sendEmailData['from'] = CONTACT_EMAIL_ID;
                        $sendEmailData['from_name'] = SITE_NAME;
                        $sendEmailData['strTemplate'] = $strTemplate;
                        $sendEmailData['subject'] = $subject;
                        $sendEmailData['email'] = $order->customer->v_email;
                        $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                        dispatch($sendEmail);

                        //Send to Admin
                        $objEmailTemplate = EmailTemplate::find(10)->toArray();
                        $strTemplate = $objEmailTemplate['t_email_content'];
                        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                        $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                        $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'vector-art-order/detail/' . $order->id, $strTemplate);

                        $strTemplate = str_replace(['[ORDER_ID]', '[PAYMENT_DATE]', '[TOTAL_AMOUNT]', '[TRANSACTION_ID]'], [$order->v_order_id, Carbon::createFromFormat('Y-m-d H:i:s', $orderTransaction->created_at)->format('m-d-Y H:i A'), '$' . number_format($orderTransaction->v_transaction_amount, 2), $orderTransaction->v_transaction_id], $strTemplate);

                        $sendEmailData['from'] = CONTACT_EMAIL_ID;
                        $sendEmailData['from_name'] = SITE_NAME;
                        $sendEmailData['strTemplate'] = $strTemplate;
                        $sendEmailData['subject'] = $subject;

                        $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
                        $sendEmailData['email'] = ORDER_UPDATE_EMAIL_ID;
                        $sendEmailData['strTemplate'] = $email_body;
                        $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                        dispatch($sendEmail);

                        $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                        foreach ($admins as $key => $value) {
                            $notificationData = [];
                            $notificationData['i_order_id'] = $order->id;
                            $notificationData['e_msg_sent_to'] = 'Admin';
                            $notificationData['e_rel_type'] = 'Vector Order';
                            $notificationData['i_user_id'] = $value;
                            $notificationData['v_message'] = '$' . ($charge->amount / 100) . ' Payment received';
//                            $this->saveNotifications($notificationData);
                        }

                        $orderLog = [];
                        $orderLog['i_order_id'] = $order->id;
                        $orderLog['e_rel_type'] = 'Vector Order';
                        $orderLog['v_message'] = 'Payment Received';
                        $orderLog['e_user_type'] = 'Customer';
                        $orderLog['user_id'] = auth()->guard('web')->user()->id;
                        $orderLog['status'] = 'Paid';
                        $this->saveOrderLog($orderLog);

                        if ($order->i_order_status_id == '6') {
                            Session::flash('download.in.the.next.request', SITE_URL . 'download-file/' . $order->design_files->v_designer_file);
                        }

                        Session::flash('order_payment_success', 'Thank you! Your transaction has been completd successfully. The Payment Referece Id is <strong>' . $orderTransaction->v_payment_id . '</strong>');

                        return redirect('/vector-art-order/' . $order->v_order_id);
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
                    $orderTransaction = new OrderTransactions;
                    $orderTransaction->i_order_id = $order->id;
                    $orderTransaction->e_order_type = 'Vector';
                    // $orderTransaction->v_payment_id = $payment->id;
                    $orderTransaction->v_transaction_amount = $orderTotal;
                    $orderTransaction->v_transaction_status = 'Failed';
                    $orderTransaction->e_payment_method = 'Stripe';
                    $orderTransaction->created_at = Carbon::now();
                    $orderTransaction->save();
                    Session::flash('order_general_error', $errorMessage);
                }

                return redirect('/vector-art-order/' . $order->v_order_id);
            }
        }
    }

    public function downloadDesign($order_id) {
        $order = VectorOrders::where('i_customer_id', auth()->guard('web')->user()->id)->where('v_order_id', $order_id)->first();

        if (isset($order->i_order_status_id)) {
            $allowDownload = false;
            $needToPay = $order->d_total_price + $order->d_additional_cost - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
            $paidAmount = $order->getPaidAmount();

            if ($order->d_reopen_date !== null && $paidAmount > 0) {
                $allowDownload = true;
            }

            if (($order->i_order_status_id == '7' ) || ($order->i_order_status_id == '6' && $order->e_allow_without_payment == '1') || ($allowDownload)) {
                if (isset($order->design_files->v_designer_file) && Storage::exists($order->design_files->v_designer_file)) {
                    $ext = pathinfo(Storage::path($order->design_files->v_designer_file), PATHINFO_EXTENSION);
                    return Storage::download($order->design_files->v_designer_file, 'design-' . $order_id . '.' . $ext);
                }
            }
        }

        Session::flash('order_general_error', 'Your request cannot be processed at this time. Please try again later. If this message persists, please <a href="' . SITE_URL . 'contact-us">contact us</a>');

        return redirect('/vector-art-orders');
    }

    public function saveComment(Request $request) {
        $data = $request->all();

        if ((isset($data['message_text']) || isset($data['attachments']) && count($data['attachments']) > 0) && isset($data['order_id'])) {
            $orderComment = new OrderComments;
            $orderComment->i_order_id = $data['order_id'];
            $orderComment->v_comments = $data['message_text'];
            $orderComment->i_customer_id = auth()->guard('web')->user()->id;
            $orderComment->e_page = $data['page_type'];
            $files_name = [];
            if (isset($data['attachments']) && count($data['attachments']) > 0) {
                $attachments = $data['attachments'];

                foreach ($attachments as $index => $file) {
                    $filename = 'attach-' . str_random(5) . $index . '_' . $file->getClientOriginalName();
                    if ($file->move(ATTACHMENTS_PATH, $filename)) {
                        $files_name[] = $filename;
                    }
                }
                $orderComment->v_attachments = '["' . implode('","', $files_name) . '"]';
            }

            if ($orderComment->save()) {
                $order = VectorOrders::find($orderComment->i_order_id);
                $objEmailTemplate = EmailTemplate::find(4)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_ID]', $order->v_order_id, $strTemplate);
                $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                $strTemplate = str_replace('[COMMENT]', nl2br($orderComment->v_comments), $strTemplate);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . ($data['page_type'] == 'Order' ? 'vector-art-order/detail/' : 'quotations/detail/') . $order->id, $strTemplate);

                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;

                $sendEmailData['subject'] = $subject;

                $attachments = [];

                $attachment_mail_html = '';

                if (count($files_name) > 0) {
                    $attachment_mail_html = '<div class="attachments" style="margin-top: 5px;"><p style="line-height: 20px; margin-bottom: 5px;font-weight: bold;" >Attachments: </p>';

                    foreach ($files_name as $index => $file) {
                        $attachments[] = SITE_URL . ATTACHMENTS_PATH . $file;
                        $nameArr = explode(".", $file);
                        if (count($nameArr) > 1 && file_exists(ATTACHMENTS_PATH . $file)) {
                            $ext = strtolower(end($nameArr));
                            if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                $attachment_mail_html .= '<a href="' . SITE_URL . ATTACHMENTS_PATH . $file . '" class="fancybox-img-link" data-rel="fancybox-button" data-fancybox="image" style="margin-right: 5px;"><img class="" src="' . SITE_URL . ATTACHMENTS_PATH . $file . '" style="width: 60px;"></a>';
                            } else {
                                $attachment_mail_html .= '<a href="' . SITE_URL . ATTACHMENTS_PATH . $file . '" download >' . $file . '</a>';
                            }
                        }
                    }
                }

                $strTemplate = str_replace('[ATTACHMENT_FILES]', $attachment_mail_html, $strTemplate);
                $sendEmailData['strTemplate'] = $strTemplate;

                $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
                $sendEmailData['email'] = ORDER_UPDATE_EMAIL_ID;
                $sendEmailData['strTemplate'] = $email_body;
                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);

                $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                foreach ($admins as $key => $value) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['e_rel_type'] = 'Vector Order';
                    $notificationData['i_user_id'] = $value;
//                    $notificationData['v_message'] = $orderComment->v_comments . ' (New chat message) ';
                    $notificationData['v_message'] = $orderComment->v_comments;
                    $this->saveNotifications($notificationData);
                }

                $returnData = [
                    'id' => $orderComment->id,
                    'v_comments' => $orderComment->v_comments,
                    'i_customer_id' => $orderComment->i_adminuser_id,
                    'created_at' => date('h:iA', strtotime($orderComment->created_at)) . ', Today',
                    'attachments' => $attachments
                ];

                return $returnData;
            }
        }
        return 'FALSE';
    }

    public function getOrderPrice($data, $customer_level_id = '') {
        $price = 10;

        $priceSetting = PriceSettings::where('e_price_type', 'Vector Art Pricing')->where('i_application_id', $data['v_application'])->first();

        if (isset($priceSetting->id)) {
            $price = @json_decode($priceSetting->v_price, true);
            $customer_level_id = auth()->guard('web')->user()->customer_level_id;
            if (isset($price[$customer_level_id][$data['v_turnaround']])) {
                return $price[$customer_level_id][$data['v_turnaround']];
            }
        }

        return 0;
    }

    public function getAQuote() {
        $order_option = $this->getVectorOrderOption();
        $Data = $this->getEnableApplicationId('Vectors');
        $enableApplicationId = $Data['enableApplicationId'];
        $priceSettings = $Data['priceSettings'];

        return view('vector-place-order', ['meta_title' => 'Get A Vector Art Quote', 'order_option' => $order_option, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'request_for' => 'Get A Quote']);
    }

    public function editQuote($order_id) {
        $order_option = $this->getVectorOrderOption();
        $Data = $this->getEnableApplicationId('Vectors');
        $enableApplicationId = $Data['enableApplicationId'];
        $priceSettings = $Data['priceSettings'];

        if (isset($record->i_order_status_id)) {
            return view('edit-vector-order', ['meta_title' => 'Edit Quote ' . $record->v_order_id, 'order_option' => $order_option, 'record' => $record, 'request_for' => 'Get A Quote', 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId]);
        }

        Session::flash('order_general_error', 'Please try again later.');

        return redirect('/quotations');
    }

    public function myQuotations() {
        $order_option = $this->getVectorOrderOption();
        $myQuotations = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->where('request_type', 'Vectors')->with(['order_status', 'order_detail', 'designer' => function($q) {
                        $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
                    }])->whereHas('order_detail')->orderBy('created_at', 'desc')->get();

        return view('my-vector-quotations', ['meta_title' => 'My Quotations', 'myQuotations' => $myQuotations, 'order_option' => $order_option]);
    }

    public function quotationDetail($order_id) {
        $order_option = $this->getVectorOrderOption();
        $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->where('request_type', 'Vectors')->with(['order_status', 'order_detail'])->where('v_order_id', $order_id)->whereHas('order_detail')->first();

        if (isset($record->i_order_status_id)) {
            return view('vector-quotation-details', ['title' => 'Quotation Details' . $record->v_order_id, 'order_option' => $order_option, 'record' => $record]);
        }

        Session::flash('order_general_error', 'Your request cannot be processed at this time. Please try again later.');

        return redirect('/vector-quotations');
    }

    public function quoteGenerateAsOrder($order_id) {
        $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->where('request_type', 'Vectors')->with(['order_status', 'order_detail'])->where('v_order_id', $order_id)->first();
        if (isset($record->id)) {
            $record->e_request_type = 'Place Order';
            $record->v_additional_cost_comments = null;
            $record->i_order_status_id = 1;
            $record->is_quotation_as_order = 1;

            if ($record->save()) {
                OrderComments::where('i_order_id', $record->id)->where('e_page', 'VectorQuote')->update(['e_page' => 'VectorOrder']);

                $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                foreach ($admins as $key => $value) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['e_rel_type'] = 'Vector Order';
                    $notificationData['i_user_id'] = $value;
                    $notificationData['v_message'] = 'Quote converted to order';
                    $this->saveNotifications($notificationData);
                }

                Session::flash('order_place_success', 'Order generated.');
                return redirect('vector-art-order/' . $record->v_order_id);
            }
        }

        Session::flash('order_general_error', 'Please try again later.');

        return redirect('/vector-art-quotations');
    }

    public function sendMailPlaceOrder($order) {
        $order_option = $this->getVectorOrderOption();

        // Send to Customer
        $objEmailTemplate = EmailTemplate::find(2)->toArray();
        $strTemplate = $objEmailTemplate['t_email_content'];
        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
        $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
        $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'vector-art-order/' . $order->v_order_id, $strTemplate);

        $searchFields = ['[ORDER_DATE]', '[ORDER_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[DESIGN_TYPE]', '[TURNAROUND]', '[YOU_DESIGN]'];
        $order_logs_file_name = [];
        $designs = [];
        if ($order->order_detail->v_design !== null && $order->order_detail->v_design != '') {
            $designs = json_decode($order->order_detail->v_design);
        }

        $designLink = '';
        foreach ($designs as $index => $design) {
            if (file_exists(CUSTOMER_DESIGNS_PATH . $design)) {
//                $imgExp = explode('_', $design, 2);
//                $display_name = $order->v_order_id . '-' . (count($imgExp) > 1 ? $imgExp[1] : $imgExp[0]);
                $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                $order_logs_file_name[] = $order->v_order_id . '-' . str_replace(' ', '', $order->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                $designLink .= '<a href="' . SITE_URL . CUSTOMER_DESIGNS_PATH . $design . '" download="' . ($design) . '">' . ($design) . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
            }
        }

        $fieldValues = [ Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at)->format('m-d-Y H:i A'), $order->v_order_id, $order->order_detail->v_design_name, $order->order_detail->v_po_number, $order->order_detail->e_design_type, $order_option['turnaround'][$order->order_detail->v_turnaround], $designLink];

        $strTemplate = str_replace($searchFields, $fieldValues, $strTemplate);
        $sendEmailData['email'] = $order->customer->v_email;
        $sendEmailData['from'] = CONTACT_EMAIL_ID;
        $sendEmailData['from_name'] = SITE_NAME;
        $sendEmailData['strTemplate'] = $strTemplate;
        $sendEmailData['subject'] = $objEmailTemplate['v_template_subject'];

        $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
        dispatch($sendEmail);

        // Send to Admin
        $objEmailTemplate = EmailTemplate::find(3)->toArray();
        $strTemplate = $objEmailTemplate['t_email_content'];
        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
        $strTemplate = str_replace('[ADMIN_ORDER_LINK]', ADMIN_URL . 'vector-art-order/detail/' . $order->id, $strTemplate);
        $strTemplate = str_replace($searchFields, $fieldValues, $strTemplate);

        $objEmailTemplate = EmailTemplate::find(3)->toArray();
        $sendEmailData['from'] = CONTACT_EMAIL_ID;
        $sendEmailData['from_name'] = SITE_NAME;
        $sendEmailData['subject'] = 'New Order Placed - ' . $order->v_order_id;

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
            $notificationData['e_rel_type'] = 'Vector Order';
            $notificationData['i_user_id'] = $value;
            $notificationData['v_message'] = 'New order placed';
            //$this->saveNotifications($notificationData);
        }

        $orderLog = [];
        $orderLog['i_order_id'] = $order->id;
        $orderLog['e_rel_type'] = 'Vector Order';
        $orderLog['v_message'] = 'Order placed';
        $orderLog['e_user_type'] = 'Customer';
        $orderLog['user_id'] = auth()->guard('web')->user()->id;
        $orderLog['status'] = 'New Order';
        $orderLog['v_file'] = $order->order_detail->v_design;
        $orderLog['v_file_name'] = (isset($order_logs_file_name) ? json_encode($order_logs_file_name) : null);
        $this->saveOrderLog($orderLog);
    }

    public function sendQuoteMail($order) {
        $order_option = $this->getVectorOrderOption();

        $searchFields = ['[ORDER_DATE]', '[QUOTE_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[TURNAROUND]', '[YOUR_DESIGN]'];

        $designs = [];
        if ($order->order_detail->v_design !== null && $order->order_detail->v_design != '') {
            $designs = json_decode($order->order_detail->v_design);
        }

        $designLink = '';
        foreach ($designs as $index => $design) {
            if (file_exists(CUSTOMER_DESIGNS_PATH . $design)) {
//                $imgExp = explode('_', $design, 2);
//                $display_name = $order->v_order_id . '-' . (count($imgExp) > 1 ? $imgExp[1] : $imgExp[0]);

                $designLink .= '<a href="' . SITE_URL . CUSTOMER_DESIGNS_PATH . $design . '" download="' . ($design) . '">' . ($design) . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
            }
        }

        $fieldValues = [ Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at)->format('m-d-Y H:i A'), $order->v_order_id, $order->order_detail->v_design_name, $order->order_detail->v_po_number, $order_option['turnaround'][$order->order_detail->v_turnaround], $designLink];


        // Send to Admin
        $objEmailTemplate = EmailTemplate::find(17)->toArray();
        $strTemplate = $objEmailTemplate['t_email_content'];
        $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
        $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
        $strTemplate = str_replace('[ADMIN_ORDER_LINK]', ADMIN_URL . 'vector-art-order/detail/' . $order->id, $strTemplate);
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
            $notificationData['e_rel_type'] = 'Vector Order';
            $notificationData['i_user_id'] = $value;
            $notificationData['v_message'] = 'New quote request';
            $this->saveNotifications($notificationData);
        }
    }

    public function getLatestChat(Request $request) {

        if (auth()->guard('web')->check() || auth()->guard('admin')->check()) {
            $data = $request->all();
            $latestComment = [];

            if (isset($data['order_id'])) {
                $query = OrderComments::where('i_order_id', $data['order_id'])->where('e_page', $data['page_type']);

                if (isset($data['last_message_id']) && $data['last_message_id'] > 0) {
                    $query = $query->where('id', '>', $data['last_message_id']);
                }

                // $query->orderBy('id', 'asc')->update(['e_read' => '1']);

                $records = $query->get();

                $records = $records->toArray();

                foreach ($records as $key => $value) {
                    $messageClass = '';
                    if ($data['request_from'] == 'Admin') {
                        $messageClass = $value['i_customer_id'] == null ? 'me' : 'you';
                    } else {
                        $messageClass = $value['i_customer_id'] !== null ? 'me' : 'you';
                    }

                    $value['messageClass'] = $messageClass;
                    $value['message_time'] = date('d-m-Y') == date('d-m-Y', strtotime($value['created_at'])) ? date('h:iA', strtotime($value['created_at'])) . ', Today' : date('h:iA, Y-m-d', strtotime($value['created_at']));

                    if (auth()->guard('admin')->check() && in_array(auth()->guard('admin')->user()->e_user_type, ['Designer'])) {
                        $value['v_comments'] = preg_replace('/\$\w+\s*/i', '*** ', $value['v_comments']);
                    }

                    $attachments = [];
                    if ($value['v_attachments'] !== null && $value['v_attachments'] != '') {
                        $attachments = json_decode($value['v_attachments']);
                    }

                    $attachmentHtml = '';

                    if (count($attachments) > 0) {
                        $attachmentHtml = '<div class="attachments margin-top-5">';
                        foreach ($attachments as $index => $design) {
                            if (file_exists(ATTACHMENTS_PATH . $design)) {
                                $nameArr = explode(".", $design);
                                if (count($nameArr) > 1 && file_exists(ATTACHMENTS_PATH . $design)) {
                                    $ext = strtolower(end($nameArr));
                                    if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                        $attachmentHtml .= '<a href="' . SITE_URL . ATTACHMENTS_PATH . $design . '" class="fancybox-img-link" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' . SITE_URL . ATTACHMENTS_PATH . $design . '" style="width: 50px;margin-right: 5px;"/></a>';
                                    } else {
                                        $attachmentHtml .= '<a href="' . SITE_URL . ATTACHMENTS_PATH . $design . '" download >' . $design . '</a>';
                                    }
                                }
                            }
                        }
                        $attachmentHtml .= '</div>';
                    }

                    $value['attachmentHtml'] = $attachmentHtml;

                    $latestComment[] = $value;
                }
            }

            return $latestComment;
        }
    }

    public function orderUpdateLog($oldData, $newData, $page) {
        $order_option = $this->getVectorOrderOption();

        $array1 = [
            'v_design' => $oldData->order_detail->v_design,
            'v_suporting_design1' => $oldData->order_detail->v_suporting_design1,
            'v_suporting_design2' => $oldData->order_detail->v_suporting_design2,
            'v_design_name' => $oldData->order_detail->v_design_name,
            'v_po_number' => $oldData->order_detail->v_po_number,
            'e_dimensions_type' => $oldData->order_detail->e_dimensions_type,
            'd_dimensions_width' => $oldData->order_detail->d_dimensions_width,
            'd_dimensions_height' => $oldData->order_detail->d_dimensions_height,
            'e_include_background_color' => $oldData->order_detail->e_include_background_color,
            'v_no_of_design_colors' => $oldData->order_detail->v_no_of_design_colors,
            'v_turnaround' => $oldData->order_detail->v_turnaround,
            'v_printing_process ' => $oldData->order_detail->v_printing_process,
            'v_application' => $oldData->order_detail->v_application,
            'v_format' => $oldData->order_detail->v_format,
            'v_color' => $oldData->order_detail->v_color,
            'v_other_color' => $oldData->order_detail->v_other_color,
            't_comments' => $oldData->order_detail->t_comments,
        ];

        $array2 = [
            'v_design' => $newData->order_detail->v_design,
            'v_suporting_design1' => $newData->order_detail->v_suporting_design1,
            'v_suporting_design2' => $newData->order_detail->v_suporting_design2,
            'v_design_name' => $newData->order_detail->v_design_name,
            'v_po_number' => $newData->order_detail->v_po_number,
            'e_dimensions_type' => $newData->order_detail->e_dimensions_type,
            'd_dimensions_width' => $newData->order_detail->d_dimensions_width,
            'd_dimensions_height' => $newData->order_detail->d_dimensions_height,
            'e_include_background_color' => $newData->order_detail->e_include_background_color,
            'v_no_of_design_colors' => $newData->order_detail->v_no_of_design_colors,
            'v_turnaround' => $newData->order_detail->v_turnaround,
            'v_printing_process ' => $newData->order_detail->v_printing_process,
            'v_application' => $newData->order_detail->v_application,
            'v_format' => $newData->order_detail->v_format,
            'v_color' => $newData->order_detail->v_color,
            'v_other_color' => $newData->order_detail->v_other_color,
            't_comments' => $newData->order_detail->t_comments,
        ];

        $result = array_diff($array2, $array1);

        if (count($result) > 0) {
            $newData->is_edited = '1';
            $newData->save();

            // Send to Admin
            $objEmailTemplate = EmailTemplate::find(18)->toArray();
            $strTemplate = $objEmailTemplate['t_email_content'];
            $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
            $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
            $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'vector-art-order/detail/' . $newData->id, $strTemplate);


            $sendEmailData['from'] = CONTACT_EMAIL_ID;
            $sendEmailData['from_name'] = SITE_NAME;
            $sendEmailData['subject'] = str_replace('[ORDER_ID]', $newData->v_order_id, $objEmailTemplate['v_template_subject']);


            $staticFields = ['v_design_name' => 'Design Name', 'v_po_number' => 'PO Number', 'd_dimensions_width' => 'Dimensions Width', 'd_dimensions_height' => 'Dimensions Heigth', 'e_dimensions_type' => 'Dimensions Type', 'e_include_background_color' => 'Include the background colour?', 'v_printing_process' => 'Printing Process', 'v_format' => 'Format', 'v_color' => 'Color', 'v_other_color' => 'Other Color', 't_comments' => 'Comments'];


            $updatedFieldHtml = '<table bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;max-width:640px;width:99%;margin-left: 10px;"> <tbody>';


            $fieldTitle = $fieldValue = '';

            $index = 1;
            $order_logs_file_name = [];
            foreach ($result as $key => $value) {
                $fieldTitle = $fieldValue = '';

                if (isset($staticFields[$key])) {
                    $fieldValue = $value;
                    $fieldTitle = $staticFields[$key];
                } else if ($key == 'v_design') {
                    $designs = json_decode($value);
                    foreach ($designs as $index => $design) {
                        if (file_exists(CUSTOMER_DESIGNS_PATH . $design)) {
//                            $imgExp = explode('_', $design, 2);
//                            $display_name = $newData->v_order_id . '-' . (count($imgExp) > 1 ? $imgExp[1] : $imgExp[0]);
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            $order_logs_file_name[] = $newData->v_order_id . '-' . str_replace(' ', '', $newData->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                            $fieldValue .= ' <a href="' . SITE_URL . CUSTOMER_DESIGNS_PATH . $design . '" download="' . ($design) . '">' . ($design) . '</a>' . ( count($designs) == ($index + 1) ? '' : ', ');
                        }
                    }

                    $fieldTitle = 'Design';
                } else if ($key == 'v_suporting_design1' || $key == 'v_suporting_design2') {
                    $designs = [];
                    if ($value !== null && $value != '') {
                        $designs = json_decode($value);
                    }

                    foreach ($designs as $index => $design) {
                        if (file_exists(CUSTOMER_DESIGNS_PATH . $design)) {
//                            $imgExp = explode('_', $design, 2);
//                            $display_name = $newData->v_order_id . '-' . (count($imgExp) > 1 ? $imgExp[1] : $imgExp[0]);
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            $order_logs_file_name[] = $newData->v_order_id . '-' . str_replace(' ', '', $newData->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                            $fieldValue .= '<a href="' . SITE_URL . CUSTOMER_DESIGNS_PATH . $design . '" download="' . ($design) . '">' . ($design) . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
                        }
                    }

                    $fieldTitle = 'Suporting Design file ' . (($key == 'v_suporting_design1') ? '1' : '2');
                } else if ($key == 'v_turnaround') {
                    $fieldValue = $order_option['turnaround'][$value];
                    $fieldTitle = 'Turnaround';
                } else if ($key == 'v_format') {
                    $fieldValue = $order_option['v_format'][$value];
                    $fieldTitle = 'Format';
                } else if ($key == 'v_application') {
                    $fieldValue = $order_option['application'][$value];
                    $fieldTitle = 'Application';
                }

                if ($fieldTitle != '' && $fieldValue != '') {
                    $updatedFieldHtml .= '<tr> <td  style="font-size:12px;font-family:verdana!important;font-family:arial,sans-serif;color:#333;font-family:arial,sans-serif;color:#333333; width: 33%; padding: 5px 5px;' . ($index ? 'background-color: #f9f9f9;' : '') . '"> <strong>' . $fieldTitle . ': </strong> </td> <td style="font-size:12px;font-family:verdana!important;font-family:arial,sans-serif;color:#333;font-family:arial,sans-serif;color:#333333;padding: 5px 0px; ' . ($index ? 'background-color: #f9f9f9;' : '') . '">' . $fieldValue . '</td> </tr>';
                }

                $index = $index ? 0 : 1;
            }

            $updatedFieldHtml .= '</tbody> </table>';

            $strTemplate = str_replace('[UPDATED_FIELDS]', $updatedFieldHtml, $strTemplate);

            $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
            $sendEmailData['email'] = ORDER_UPDATE_EMAIL_ID;
            $sendEmailData['strTemplate'] = $email_body;
            $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
            dispatch($sendEmail);

            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
            foreach ($admins as $key => $value) {
                $notificationData = [];
                $notificationData['i_order_id'] = $newData->id;
                $notificationData['e_msg_sent_to'] = 'Admin';
                $notificationData['e_rel_type'] = 'Vector Order';
                $notificationData['i_user_id'] = $value;
                $notificationData['v_message'] = 'Order details changed';
                $this->saveNotifications($notificationData);
            }

            $orderLog = [];
            $orderLog['i_order_id'] = $newData->id;
            $orderLog['e_rel_type'] = 'Vector Order';
            $orderLog['v_message'] = 'Order details changed';
            $orderLog['e_user_type'] = 'Customer';
            $orderLog['user_id'] = auth()->guard('web')->user()->id;
            //$orderLog['status'] = 'New Order';
            $orderLog['v_file'] = $newData->order_detail->v_design;
            $orderLog['v_file_name'] = (isset($order_logs_file_name) ? json_encode($order_logs_file_name) : null);
            $this->saveOrderLog($orderLog);
        }
    }

    public function reopenOrder($order_id) {
        $record = VectorOrders::where('v_order_id', $order_id)->where('e_request_type', 'Place Order')->whereIn('i_order_status_id', [6, 7])->first();

        if (isset($record->id)) {
            $record->i_order_status_id = 5;
            $record->completed_order_date = null;
            $record->d_reopen_date = Carbon::now();
            $order_update = OrderUpdates::where('id', 7)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $order->update_order = $order_update->text;
            }
            $record->save();

            $objEmailTemplate = EmailTemplate::find(15)->toArray();
            $strTemplate = $objEmailTemplate['t_email_content'];
            $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
            $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
            $strTemplate = str_replace('[USERNAME]', $record->designer->v_firstname, $strTemplate);
            $strTemplate = str_replace('[ORDER_ID]', $record->v_order_id, $strTemplate);
            $strTemplate = str_replace('[USER_TYPE]', 'customer', $strTemplate);
            $subject = str_replace('[ORDER_ID]', $record->v_order_id, $objEmailTemplate['v_template_subject']);
            $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $record->id, $strTemplate);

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
            $notificationData['e_rel_type'] = 'Vector Order';
            $notificationData['v_message'] = 'Edit requested';

            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
            foreach ($admins as $key => $value) {
                $notificationData['i_user_id'] = $value;
                //$this->saveNotifications($notificationData);
            }

            $notificationData['i_user_id'] = $order->i_designer_id;
            //$this->saveNotifications($notificationData);

            $orderLog = [];
            $orderLog['i_order_id'] = $order->id;
            $orderLog['e_rel_type'] = 'Vector Order';
            $orderLog['v_message'] = 'Edit request';
            //$orderLog['v_message'] = $data['t_comments'];
            $orderLog['e_user_type'] = 'Customer';
            $orderLog['user_id'] = auth()->guard('web')->user()->id;
            $orderLog['status'] = 'Edit Requested';
            $this->saveOrderLog($orderLog);

            // Session::flash('success-message', 'Order successfully reopened.');
            Session::flash('order_place_success', 'Order successfully Edit requested.');
            return redirect('vector-art-order/' . $record->v_order_id);
        }

        Session::flash('order_general_error', 'Please try again later.');
        return redirect()->back();
    }

}

?>
