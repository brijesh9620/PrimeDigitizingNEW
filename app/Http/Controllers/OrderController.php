<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\OrderDetail;
use App\Models\OrderReport;
use App\Models\EmailTemplate;
use App\Models\OrderTransactions;
use App\Models\OrderDesignFiles;
use App\Models\OrderComments;
use App\Models\PriceSettings;
use App\Models\OrderImportantNotes;
use App\Models\Customers;
use App\Models\OrderFabrics;
use App\Models\SavedCard;
use App\Models\OrderUpdates;
use App\Models\CustomerLockDetail;
use App\Models\OrderNotificationSettings;
use App\Models\OrderTurnaround;
use Illuminate\Http\Request;
use App\Jobs\SendEmailJob;
use Illuminate\Support\Facades\Storage;
use App\Models\OrderApplications;
use App\Models\MonthlyPaymentInvoice;
use App\Models\CustomerDashboard;
use App\Models\OrderReopenLog;
use App\Models\DesignSettings;
use App\Models\AddToCart;
use App\Models\Messages;
use App\Models\Promocodes;
use App\Models\Sewout;
use App\Models\Cms;
use Carbon\Carbon;
use DB,
    Session,
    Config,
    View,
    Validator;
use Mailgun\Mailgun;
use Hashids\Hashids;
//use Spatie\PdfToImage\Pdf;
use Illuminate\Http\File;
use Spatie\PdfToImage\Exceptions\InvalidFormat;
use Spatie\PdfToImage\Exceptions\PageDoesNotExist;
use Spatie\PdfToImage\Exceptions\PdfDoesNotExist;
use Org_Heigl\Ghostscript\Ghostscript;
use imagick;
use PDF;
use Montesjmm\ResizeAndWatermark\ResizeAndWatermark;

class OrderController extends Controller {
    /*     * @uses to place order. 
     * @param Request $request detail of order.
     * @return array errors.
     * @author 
     * @date datetime [Last Edited : 21/12/2020] */

    public function placeOrder(Request $request) {
        $hashids = new Hashids();

        $order_option = $this->getOrderOption();
        $Data = $this->getEnableApplicationId('Embroidery');
        $enableApplicationId = $Data['enableApplicationId'];
        $priceSettings = $Data['priceSettings'];
        $applicationData = [];
        foreach ($enableApplicationId as $key => $val) {
            $application = OrderApplications::where('id', $val)->first();
            $applicationData[$key]['v_image'] = $application->v_image;
            $applicationData[$key]['v_active_image'] = $application->v_active_image;
        }
        $fabricData = [];
        foreach ($order_option['fabric'] as $val => $label) {
            $fabric = OrderFabrics::where('id', $val)->first();
            $fabricData[$val]['v_image'] = $fabric->v_image;
        }

        $turnaroundData = [];
        foreach ($order_option['turnaround'] as $key => $val) {
            $turnaround = OrderTurnaround::where('id', $key)->first();
            $turnaroundData[$key]['v_image'] = $turnaround->v_image;
            $turnaroundData[$key]['v_active_image'] = $turnaround->v_active_image;
        }
        $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
        $paymentReceived = 0;
        $autoCanceled = 0;
        if (auth()->guard('web')->check()) {
            $user = auth()->guard('web')->user();
            $customer = Customers::where(['id' => $user->id])->select('is_sewout', 'is_sewout_mandatory')->first();
            $promocode = \App\Models\Promocodes::where('promocode_type', 'Sampling')->whereRaw("customer_id like '%" . auth()->guard('web')->user()->id . "%'")->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1')->first();

            $customerLockDetail = CustomerLockDetail::where('customer_id', auth()->guard('web')->user()->id)->where('request_type', "Embroidery")->first();

            if ($user->e_allow_monthly_payment == 1) {
                $transaction = orderTransactions::where('customer_id', $user->id)->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();
                if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                    $todayDate = date("Y-m-d");
//              $days = ($auth_user->auto_canceled_limit != null) ? $auth_user->auto_canceled_limit : date($date);
//              $nextPaymentDate = date("Y-m-d ", strtotime("+" . $days . " days", strtotime($user->next_payment_date)));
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
                    $orders = Orders::where('i_customer_id', $user->id)->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where(DB::raw('DATE(`created_at`)'), '>=', $start_date)->where(DB::raw('DATE(`created_at`)'), '<', $end_date)->get();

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
        }
        if ($request->isMethod('post')) {

            $data = $request->all();
            if (!empty($data)) {
                if ($data['request_type'] == 'Embroidery') {
                    $validation_array = [
                        "v_design_name" => 'required',
                        "v_design" => 'required',
                        "d_dimensions_width" => 'required',
                        "d_dimensions_type" => 'required',
                        "e_dimensions_type" => 'required',
                        "e_design_type" => 'required',
                        "e_include_background_color" => 'required',
                        "v_turnaround" => 'required',
                        "v_stitch" => 'required',
                        "v_applique" => 'required',
                    ];
                } else if ($data['request_type'] == 'Vectors') {
                    $validation_array = [
                        "v_design_name" => 'required',
                        "v_design" => 'required',
                        "d_dimensions_width" => 'required',
                        "d_dimensions_type" => 'required',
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
                    if (auth()->guard('web')->check()) {
                        $res = $this->saveOrder($data);
                        // return $res;
                        if ($res != 'FAILED') {
                            $hashids = new Hashids();
                            $id = $hashids->encode($res->v_order_id);
                            if ($res->e_request_type == 'Place Order') {
//                                $temp = $this->sendMailPlaceOrder($res); // commented on 27-09-2023
                                // return $temp;
                                Session::flash('order_place_success', 'Order placed.');
                                return redirect('order/' . $id);
                                //return redirect('orders/')->with('order_detail',$hashids->encode($id));
                            } else {
                                $temp = $this->sendQuoteMail($res);
                                // return $temp;
                                Session::flash('order_quote_success', 'Order placed.');
                                return redirect('quotation/' . $id);
                                //return redirect('quotation/' . $id);
                                // return redirect('quotations/')->with('order_detail',$hashids->encode($id));
                                //return redirect('orders/')->with('order_detail',$hashids->encode($id));
                            }
                        } else {
                            Session::flash('order_general_error', 'We are unable to process your order, please try again.');
                            return redirect('place-order');
                        }
                    } else {
                        $checkOrderId = Orders::where('v_order_id', '22461')->first();
                        if ($checkOrderId) {
                            $checkOrderId = Orders::orderBy('id', 'desc')->first();
                            $order_id = $checkOrderId->id += 1;
                            $v_order_id = $checkOrderId->v_order_id += 1;
                        } else {
                            $v_order_id = 22461;
                        }
                        $order_id = $v_order_id;

                        if (isset($data['v_design'])) {
//                            $designs = $data['v_design'];
//                            $files_name = [];
//                            foreach ($designs as $index => $file) {
//                                $additional_image_cnt = ($index == 0) ? '' : ($index);
//                                $files = explode('.', $file->getClientOriginalName());
//                                $filename = $order_id . '-' . str_replace(' ', '', $data['v_design_name']) . $additional_image_cnt . '.' . $files[1];
//                                if ($file->move(TEMP_FILES_PATH, $filename)) {
//                                    $files_name[] = $filename;
//                                }
//                            }

                            $v_design = [];
                            $v_email_image = [];
                            $v_design_name_array = [];
                            $files_coverted_name = [];
                            $files_resized_name = [];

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
                                $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                                $filePath = ORDER_FILES_PATH . '/' . $v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                $file->storeAs('', $fileName);
                                $files_name[] = $v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                $file_ext = $file->getClientOriginalExtension();
                                $email_file_name = $v_order_id . '-' . str_replace(' ', '', $data['v_design_name']) . '.' . $file_ext;
                                $email_image_name = explode('/', $fileName);
                                $v_email_image[] = array(
                                    'filePath' => storage_path() . '/app/' . end($email_image_name),
                                    'filename' => $email_file_name,
                                );
                                $request_status = $s3->putObject([
                                    'Bucket' => $bucket,
                                    'Key' => $filePath . "/" . $fileName,
                                    'SourceFile' => $file,
                                    'ContentType' => $file->getMimeType(),
                                    'ACL' => ACL_VISIBILITY,
                                    'CacheControl' => CACHE_CONTROL,
                                ]);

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
                                        $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.png';
                                        $request_status = $s3->putObject([
                                            'Bucket' => $bucket,
                                            'Key' => $filePath . "/" . $convertfileName,
                                            'SourceFile' => storage_path() . '/app/' . $coverted_name . 'png',
                                            'ContentType' => 'image/png',
                                            'ACL' => ACL_VISIBILITY,
                                            'CacheControl' => CACHE_CONTROL,
                                        ]);

                                        $files_coverted_name[] = $v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName;
                                        unlink(storage_path() . '/app/' . $fileNamePDf);
                                        gc_collect_cycles();
                                        unlink(storage_path() . '/app/' . $coverted_name . 'png');
                                    }
                                } else {
                                    $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                                    $files_coverted_name[] = $v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName;
                                }

                                if (strtolower($file_ext) == 'jpeg' || strtolower($file_ext) == 'jpg' || strtolower($file_ext) == 'png') {
                                    $resizer = new ResizeAndWatermark;
                                    $filename = $uplaodFile->getClientOriginalName();
                                    $picture = $resizer->store($uplaodFile);
                                    $pic_url = $picture->url('medium');
                                    $resize_url = str_replace(SITE_URL, public_path() . '/', $pic_url);

                                    $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uplaodFile->getClientOriginalExtension();
                                    $filePath = ORDER_FILES_PATH . '/' . $v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                    $files_resized_name[] = $v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                    $request_status = $publics3->putObject([
                                        'Bucket' => $publicbucket,
                                        'Key' => $filePath . "/" . $fileName,
                                        'SourceFile' => $resize_url,
                                        'ContentType' => $mimeType,
                                        'ACL' => PUBLIC_ACL_VISIBILITY,
                                        'CacheControl' => CACHE_CONTROL,
                                    ]);
                                    //unlink($resize_url);

                                    gc_collect_cycles();
                                    unlink($resize_url);
                                    $private_pic_url = str_replace(SITE_URL . 'uploads', base_path() . '/private-uploads/', $pic_url);
                                    $private_pic_url = str_replace('medium', 'orig', $private_pic_url);
                                    gc_collect_cycles();
                                    unlink($private_pic_url);
                                } else {
                                    $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $uplaodFile->getClientOriginalExtension();
                                    $filePath = ORDER_FILES_PATH . '/' . $v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                    $files_resized_name[] = $v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                                }
                            }

                            $data['v_design_temp']['files_name'] = $files_name;
                            $data['v_design_temp']['files_coverted_name'] = $files_coverted_name;
                            $data['v_design_temp']['files_resized_name'] = $files_resized_name;
                            $data['v_design_temp']['v_email_image'] = $v_email_image;
                            unset($data['v_design']);
                        }
                        Session::put('place_order_data', $data);

                        return redirect('login#login-signup-section');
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

            $cmsPages = Cms::find(13);
            $meta_title = $cmsPages->v_meta_title;
            $meta_keywords = $cmsPages->v_meta_keywords;
            $meta_description = $cmsPages->v_meta_description;

            return view('place-order', ['meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'order_option' => $order_option, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'request_for' => 'Place Order', 'order_id' => $hashids->encode($order_id), 'sewout_status' => (isset($customer) ? $customer->is_sewout : null), 'is_sewout_mandatory' => (isset($customer) ? $customer->is_sewout_mandatory : null), 'promocode' => (isset($promocode) ? $promocode : null), 'start_date' => $start_date, 'applicationData' => $applicationData, 'fabricData' => $fabricData, 'customerLockDetail' => (isset($customerLockDetail) ? $customerLockDetail : null), 'turnaroundData' => $turnaroundData, 'paymentReceived' => $paymentReceived, 'autoCanceled' => $autoCanceled]);
        }
    }

    /*     * @uses to save order. 
     * @param $data detail of order and action detaion of add or edit.
     * @return array of order detail.
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    protected function saveOrder($data, $action = 'Add') {
        ini_set('open_basedir', '/www/wwwroot/primedigitizing.com/:/tmp/:/usr/bin/');
        $user = auth()->guard('web')->user();
        $hashids = new Hashids();
        if ($action == 'Add') {
            $checkOrderId = Orders::where('v_order_id', '22461')->first();
            if ($checkOrderId) {
                $checkOrderId = Orders::orderBy('id', 'desc')->first();
                $order_id = $checkOrderId->v_order_id += 1;
            } else {
                $order_id = 22461;
            }
            $order = new Orders;
            $order->i_order_status_id = '1';

            $order->v_invoice_id = 'INV-' . substr(auth()->guard('web')->user()->v_cust_id, -3) . $order_id;
            if (isset($data['sewout_paid']) && $data['sewout_paid'] == 1) {
                $order->e_request_type = 'Place Order';
            } else {
                $order->e_request_type = (isset($data['get_a_quote']) && $data['request_for'] == 'Place Order') ? 'Get A Quote' : 'Place Order';
            }
            $order->request_type = $data['request_type'];
            $order->v_order_id = $order_id;
            if (isset($data['get_a_quote']) && $data['request_for'] == 'Place Order') {
                $order_update = OrderUpdates::where('id', 18)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $order->update_order = $order_update->text;
                }
            } else {
                $order_update = OrderUpdates::where('id', 1)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $order->update_order = $order_update->text;
                }
            }
        } else {
            $order = Orders::where('id', $data['id'])->first();
            $order_update = OrderUpdates::where('id', 13)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $order->update_order = $order_update->text;
            }
        }
        $order->i_customer_id = auth()->guard('web')->user()->id;
        $order->d_total_price = $this->getOrderPrice($data, $order->customer->customer_level_id);
        if ($action == 'Add') {
            if ($user->is_sewout_mandatory == 1 && $order->request_type == 'Embroidery') {
                $sewout_mandatory_option = getCustomerMandatorySewoutOption(auth()->guard('web')->user()->id);
                $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $data['v_application'])->where('e_status', '1')->first();
                $sewout_price = array();
                if ($priceSetting) {
                    if ($priceSetting['sewout_price'] != '') {
                        $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                        if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
                            $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
                        }
                    }

                    $order->is_sewout = 1;
                    $order->is_sewout_mandatory = '1';
                    if (!empty($sewout_price) && $sewout_mandatory_option != null) {
                        // Need to change here for sewout mandatory
                        $order->sewout_price = (isset($sewout_price[$sewout_mandatory_option])) ? $sewout_price[$sewout_mandatory_option] : 0;
                    } else {
                        $order->sewout_price = 0;
                    }
                    $order->d_total_price = $order->d_total_price + $order->sewout_price;
                    $order->sewout_option_id = (isset($data['sewout_price_id'])) ? $data['sewout_price_id'] : null;
                }
            } else {
                if (isset($data['sewout_payment_later']) && $data['sewout_payment_later'] == '1') {
                    $order->is_sewout_later = $data['sewout_payment_later'];
                }
                $order->is_sewout = (isset($data['sewout_paid']) && $data['sewout_paid'] == 1) ? 1 : 0;
                $order->sewout_option_id = (isset($data['sewout_price_id'])) ? $data['sewout_price_id'] : null;
                if ($order->is_sewout == 1) {
                    $order->sewout_price = (Session::has('sewout_price')) ? Session::get('sewout_price') : 0;
                } else {
                    $order->sewout_price = 0;
                }
            }
            if (Session::has('sewout_price_discount_id')) {
                $order->i_promocode_sampling_id = Session::get('sewout_price_discount_id');
                Session::forget('sewout_price_discount_id');
            }
            if (isset($data['promo_code']) && !empty($data['promo_code']) && !empty($data['promo_code_id'])) {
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

            if (auth()->guard('web')->user()->e_allow_monthly_payment == '1') {
                $order->is_add_in_billing = '1';
            }
        }
//        pr($order, 1);
        if ($order->save()) {
            if ($action == 'Add') {
                $order_detail = new OrderDetail;
                if (isset($data['sewout_paid']) && $data['sewout_paid'] == 1) {
                    $order_transaction = OrderTransactions::where('i_order_id', $order_id)->first();
                    if ($order_transaction) {
                        $order_transaction->i_order_id = $order->id;
                        $order_transaction->save();
                    }
                }
            } else {
                $order_detail = $order->order_detail;
            }
            $order_id = $order->v_order_id;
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
//                                $files_name = [];
//                                foreach ($data['v_design_temp'] as $index => $file) {
//                                    if (file_exists(TEMP_FILES_PATH . $file)) {
//                                        if (rename(TEMP_FILES_PATH . $file, CUSTOMER_DESIGNS_PATH . $file)) {
//                                            $files_name[] = $file;
//                                        }
//                                    }
//                                }
//                                $order_detail->v_design = count($data['v_design_temp']) > 0 ? '["' . implode('","', $files_name) . '"]' : null;
                $files_name = $data['v_design_temp']['files_name'];
                $files_coverted_name = $data['v_design_temp']['files_coverted_name'];
                $files_resized_name = $data['v_design_temp']['files_resized_name'];
                $v_email_image = $data['v_design_temp']['v_email_image'];
                $order_detail->v_design = (isset($files_name) && !empty($files_name)) ? '["' . implode('","', $files_name) . '"]' : null;
                $order_detail->v_design_converted_file = (isset($files_coverted_name) && !empty($files_coverted_name)) ? '["' . implode('","', $files_coverted_name) . '"]' : null;
                $order_detail->v_resize_design_file = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;
            } else {
                $files_name = [];
                $files_coverted_name = [];
                $files_resized_name = [];
                $convert = [];
                $edit_count = 0;
                if ($action == 'Edit') {
                    $files_name = $data['v_design_added'];
                    $files_coverted_name = $data['v_design_convert_added'];
                    $files_resized_name = $data['v_design_resize_added'];
                    $edit_count = count($files_name);
                }
                if (isset($data['v_design'])) {
                    $v_design = [];
                    $v_design_new_edit = [];
                    $v_design_new_edit_name = [];
                    $v_email_image = [];
                    $allFiles = explode(",", $data['file_input_uploaded_files']);
                    $allFilesNames = explode(",", $data['file_input_uploaded_files_names']);
                    $removedFiles = explode(",", $data['file_input_removed_files']);
                    $allFiles = array_unique($allFiles);
                    $v_design_name_array = [];
                    $designs_array = $data['v_design'];
                    foreach ($allFiles as $key => $value) {
                        if (!in_array($value, $removedFiles)) {
                            foreach ($designs_array as $index => $file) {
                                if ($file->getClientOriginalName() == $allFilesNames[$key]) {
                                    if (!in_array($file->getClientOriginalName(), $v_design_name_array)) {
                                        $v_design_name_array[] = $file->getClientOriginalName();
                                        $v_design[] = $data['v_design'][$index];
                                    }
                                }
                            }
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
                        $filePath = ORDER_FILES_PATH . '/' . $order_id . '/' . CUSTOMER_DESIGNS_PATH;
                        $file->storeAs('', $fileName);
                        //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                        //$files_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
                        $files_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                        $v_design_new_edit[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                        //$file_ext = strtolower(pathinfo($fileUrl, PATHINFO_EXTENSION));
                        $file_ext = $file->getClientOriginalExtension();
                        $email_file_name = $order->v_order_id . '-' . str_replace(' ', '', $order_detail->v_design_name) . $edit_count . '.' . $file_ext;
                        $email_image_name = explode('/', $fileName);
                        $v_email_image[] = array(
                            'filePath' => storage_path() . '/app/' . end($email_image_name),
                            'filename' => $email_file_name,
                        );
                        $v_design_new_edit_name[] = $order->v_order_id . '-' . str_replace(' ', '', $order_detail->v_design_name) . $edit_count . '.' . $file_ext;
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
                            //unlink($resize_url);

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
            }
            if ($action == "Add") {
                $orderLog = [];
                $orderLog['i_order_id'] = $order->id;
                if ($order->e_request_type == 'Get A Quote') {
                    $orderLog['v_message'] = 'Quote requested';
                    $orderLog['show_user_type'] = ['Admin' => 'New quote', 'Customer' => 'Quote requested'];
                } else {
                    $orderLog['v_message'] = 'Order placed';
                    $orderLog['show_user_type'] = ['Admin' => 'New order', 'Customer' => 'New order'];
                }
                $orderLog['e_user_type'] = 'Customer';
                $orderLog['user_id'] = auth()->guard('web')->user()->id;
                // $orderLog['status'] = ['New order','New order'];
                $orderLog['v_file'] = (isset($v_design_new_edit) && !empty($v_design_new_edit)) ? '["' . implode('","', $v_design_new_edit) . '"]' : null;
                $orderLog['v_file_name'] = (isset($v_design_new_edit_name) && !empty($v_design_new_edit_name)) ? '["' . implode('","', $v_design_new_edit_name) . '"]' : null;
                $this->saveOrderLog($orderLog);
            }
            if ($order_detail->save()) {
                if ($action == 'Edit') {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $order->id;
                    if ($order->e_request_type == 'Get A Quote') {
                        $orderLog['v_message'] = 'Quote details updated';
                    } else {
                        $orderLog['v_message'] = 'Order details updated';
                    }

                    $order_detail_log = Orders::where('id', $order->id)->first();
                    $order_changes_log = '';
                    $order_changes = $order_detail->getChanges();
                    if ($order->request_type == 'Embroidery') {
                        $orderOptionslogs = $this->getOrderOption();
                    } else if ($order->request_type == 'Vectors') {
                        $orderOptionslogs = $this->getVectorOrderOption();
                    }

                    if (isset($order_changes['v_design_name'])) {
                        $order_changes_log .= 'Design Name: ' . $order_detail_log->order_detail->v_design_name . '<br>';
                    }
                    if (isset($order_changes['v_po_number'])) {
                        $order_changes_log .= 'PO Number: ' . $order_detail_log->order_detail->v_po_number . '<br>';
                    }
                    if (isset($order_changes['d_dimensions_height']) || isset($order_changes['d_dimensions_width']) && isset($order_changes['d_dimensions_type'])) {
                        $d_dimensions_type = "";
                        $d_dimensions_width = "";
                        if ($order_detail_log->order_detail->d_dimensions_height != '') {
                            $d_dimensions_type = "Height";
                            $d_dimensions_width = $order_detail_log->order_detail->d_dimensions_height;
                        } else {
                            $d_dimensions_type = "Width";
                            $d_dimensions_width = $order_detail_log->order_detail->d_dimensions_width;
                        }
                        $order_changes_log .= 'Dimensions: ' . $d_dimensions_width . ' ' . $order_detail_log->order_detail->e_dimensions_type . '|' . $d_dimensions_type . '<br>';
                    }
                    if (isset($order_changes['e_design_type'])) {
                        $order_changes_log .= 'Design Type: ' . $order_detail_log->order_detail->e_design_type . '<br>';
                    }

                    if (isset($order_changes['v_application'])) {
                        if (isset($orderOptionslogs['application'][$order_detail_log->order_detail->v_application])) {
                            $order_changes_log .= 'Application: ' . $orderOptionslogs['application'][$order_detail_log->order_detail->v_application] . '<br>';
                        }
                    }
                    if (isset($order_changes['v_turnaround'])) {
                        $order_changes_log .= 'Turnaround: ' . $orderOptionslogs['turnaround'][$order_detail_log->order_detail->v_turnaround] . '<br>';
                    }
                    if (isset($order_changes['v_stitch'])) {
                        if (isset($orderOptionslogs['stitch'][$order_detail_log->order_detail->v_stitch])) {
                            $order_changes_log .= 'Stitch: ' . $orderOptionslogs['stitch'][$order_detail_log->order_detail->v_stitch] . '<br>';
                        }
                    }
                    if (isset($order_changes['v_no_of_design_colors'])) {
                        $order_changes_log .= 'No. of colors: ' . $order_detail_log->order_detail->v_no_of_design_colors . '<br>';
                    }
                    if (isset($order_changes['v_applique'])) {
                        $order_changes_log .= 'Applique: ' . $order_detail_log->order_detail->v_applique . '<br>';
                    }
                    if (isset($order_changes['e_include_background_color'])) {
                        $order_changes_log .= 'Background Color: ' . $order_detail_log->order_detail->e_include_background_color . '<br>';
                    }
                    if (isset($order_changes['v_fabric'])) {
                        if (isset($orderOptionslogs['fabric'][$order_detail_log->order_detail->v_fabric])) {
                            $order_changes_log .= 'Fabric: ' . $orderOptionslogs['fabric'][$order_detail_log->order_detail->v_fabric] . '<br>';
                        }
                    }
                    if (isset($order_changes['v_thread'])) {
                        if (isset($orderOptionslogs['thread'][$order_detail_log->order_detail->v_thread])) {
                            $order_changes_log .= 'Thread: ' . $orderOptionslogs['thread'][$order_detail_log->order_detail->v_thread] . '<br>';
                        }
                    }
                    if (isset($order_changes['format'])) {
                        if (isset($orderOptionslogs['format'][$order_detail_log->order_detail->v_format])) {
                            $order_changes_log .= 'Format: ' . $orderOptionslogs['format'][$order_detail_log->order_detail->v_format] . '<br>';
                        }
                    }
                    if (isset($order_changes['v_printing_process'])) {
                        $order_changes_log .= 'Printing Process: ' . $order_detail_log->order_detail->v_printing_process . '<br>';
                    }
                    if (isset($order_changes['v_color'])) {
                        if ($order_detail_log->order_detail->v_color == 'Other') {
                            $order_changes_log .= 'Color: ' . $order_detail_log->order_detail->v_other_color . '<br>';
                        } else {
                            $order_changes_log .= 'Color: ' . $order_detail_log->order_detail->v_color . '<br>';
                        }
                    }
                    if (isset($order_changes['v_important_note']) && $order_changes['v_important_note'] != '') {
                        $important_note = explode(',', str_replace("'", '', $order_detail_log->order_detail->v_important_note));
                        if (isset($important_note) && !empty($important_note)) {
                            $order_changes_log .= 'Important Note:' . '<br>';
                            foreach ($important_note as $index => $value) {
                                if (isset($orderOptionslogs['importantNote'][$value])) {
                                    $order_changes_log .= '- ' . $orderOptionslogs['importantNote'][$value] . '<br>';
                                }
                            }
                        }
                    }
                    if (isset($order_changes['t_comments'])) {
                        $order_changes_log .= 'Comments: ' . $order_detail_log->order_detail->t_comments;
                    }

                    $orderLog['v_message'] = $order_changes_log;
                    $orderLog['e_user_type'] = 'Customer';
                    $orderLog['user_id'] = auth()->guard('web')->user()->id;
                    //$orderLog['status'] = $order->order_status->v_status;
                    if ($order->e_request_type == 'Get A Quote') {
                        $orderLog['show_user_type'] = ['Admin' => 'Quote details updated', 'Customer' => 'Quote details updated', 'Designer' => 'Quote details updated', 'Quality Control' => 'Quote details updated'];
                    } else {
                        $orderLog['show_user_type'] = ['Admin' => 'Order details updated', 'Customer' => 'Order details updated', 'Designer' => 'Order details updated', 'Quality Control' => 'Order details updated'];
                    }
                    $orderLog['v_file'] = (isset($v_design_new_edit) && !empty($v_design_new_edit)) ? '["' . implode('","', $v_design_new_edit) . '"]' : null;
                    $orderLog['v_file_name'] = (isset($v_design_new_edit_name) && !empty($v_design_new_edit_name)) ? '["' . implode('","', $v_design_new_edit_name) . '"]' : null;
                    $this->saveOrderLog($orderLog);

                    $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                    foreach ($admins as $key => $value) {
                        $notificationData = [];
                        $notificationData['i_order_id'] = $order->id;
                        $notificationData['e_msg_sent_to'] = 'Admin';
                        $notificationData['i_user_id'] = $value;
                        $notificationData['v_message'] = 'Order details changed';
                        $this->saveNotifications($notificationData);
                    }
                }

                if ($action == "Add") {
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
                    if ($order->e_request_type == 'Get A Quote') {
                        $order_detail_email = Orders::where('id', $order->id)->with(['order_detail'])->whereHas('order_detail')->first();

                        if ($order->request_type == 'Embroidery') {
                            $orderOptionsCopy = $this->getOrderOption();
                        } else if ($order->request_type == 'Vectors') {
                            $orderOptionsCopy = $this->getVectorOrderOption();
                        }
                        $order_detail_copy = view('admin.orders.copy_email_order_detail', ['record' => $order_detail_email, 'orderOptions' => $orderOptionsCopy])->render();

                        $mgClient = $this->getMailgunClient();
                        $domain = $this->getMailgunDomain();
                        $recipient = NEW_ORDER_EMAIL_ID;
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                            'to' => $recipient,
                            'subject' => 'New Quote - ' . $order->v_order_id,
                            'o:testmode' => $mode,
                            'template' => PLACE_ORDER_ADMIN,
                            'v:CONTENT' => $order_detail_copy,
                            'attachment' => (isset($v_email_image) ? $v_email_image : array())
                        ));

                        if (isset($designs) && !empty($designs)) {
                            foreach ($designs as $index => $design) {
                                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                    $email_image_name = explode('/', $design);
                                    unlink(storage_path() . '/app/' . end($email_image_name));
                                }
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
                            $recipient = $order->customer->v_email;
                            $recipient_cc = $order->customer->v_cc_email;
                            $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                            $total_price = (($order->d_total_price + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));
                            $result = $mgClient->messages()->send($domain, array(
                                'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                                'to' => $recipient,
                                'cc' => $recipient_cc,
                                // 'bcc' => NEW_ORDER_EMAIL_ID,
                                'subject' => 'Quote request recieved for order #' . $order->v_order_id,
                                'o:testmode' => $mode,
                                'template' => QUOTE_REQUEST_CONFIRMED,
                                'v:USERNAME' => $order->customer->v_firstname,
                                'v:ORDER_ID' => (string) $order->v_order_id,
                                'v:ORDER_NAME' => $order->order_detail->v_design_name,
                                'v:IMAGE_LINK' => (string) $generate_url,
                                'v:TURNAROUND' => (string) $order->order_detail->order_turnaround->text,
                                'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                                'v:ORDER_PRICE' => '$' . $total_price,
                                'v:ORDER_DETAIL_LINK' => SITE_URL . 'quotation/' . $hashids->encode($order->v_order_id),
                            ));
                        }
                    } else {

                        $order_detail_email = Orders::where('id', $order->id)->with(['order_detail'])->whereHas('order_detail')->first();
                        // return $order_detail;
                        if ($order->request_type == 'Embroidery') {
                            $orderOptionsCopy = $this->getOrderOption();
                        } else if ($order->request_type == 'Vectors') {
                            $orderOptionsCopy = $this->getVectorOrderOption();
                        }
                        $order_detail_copy = view('admin.orders.copy_email_order_detail', ['record' => $order_detail_email, 'orderOptions' => $orderOptionsCopy])->render();

                        $mgClient = $this->getMailgunClient();
                        $domain = $this->getMailgunDomain();
                        $recipient = NEW_ORDER_EMAIL_ID;
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                            'to' => $recipient,
                            'subject' => 'New Order - ' . $order->v_order_id,
                            'o:testmode' => $mode,
                            'template' => PLACE_ORDER_ADMIN,
                            'v:CONTENT' => $order_detail_copy,
                            'attachment' => (isset($v_email_image) ? $v_email_image : array())
                        ));
                        if (isset($designs) && !empty($designs)) {
                            foreach ($designs as $index => $design) {
                                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                    $email_image_name = explode('/', $design);
                                    unlink(storage_path() . '/app/' . end($email_image_name));
                                }
                            }
                        }

                        if ($order->is_sewout == 1) {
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
                                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                $total_price = ((($order->d_total_price + $order->sewout_price) + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));
                                $result = $mgClient->messages()->send($domain, array(
                                    'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                                    'to' => $recipient,
                                    'cc' => $recipient_cc,
                                    // 'bcc' => NEW_ORDER_EMAIL_ID,
                                    'subject' => 'Order confirmation',
                                    'o:testmode' => $mode,
                                    'template' => ORDER_CONFIRMATION_WITH_SEWOUT,
                                    'v:USERNAME' => $order->customer->v_firstname,
                                    'v:ORDER_ID' => (string) $order->v_order_id,
                                    'v:ORDER_NAME' => $order->order_detail->v_design_name,
                                    'v:IMAGE_LINK' => (string) $generate_url,
                                    'v:TURNAROUND' => (string) $order->order_detail->order_turnaround->text,
                                    'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                                    'v:SEWOUT_PRICE' => (string) $order->sewout_price,
                                    'v:ORDER_PRICE' => (string) $order->d_total_price,
                                    'v:TOTAL_PRICE' => '$' . ($total_price),
                                    'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                                    'v:INVOICE_LINK' => SITE_URL . 'invoice/' . $hashids->encode($order->v_order_id),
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
                                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                $total_price = (($order->d_total_price + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));

                                $result = $mgClient->messages()->send($domain, array(
                                    'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                                    'to' => $recipient,
                                    'cc' => $recipient_cc,
                                    // 'bcc' => NEW_ORDER_EMAIL_ID,
                                    'subject' => 'Order confirmation',
                                    'o:testmode' => $mode,
                                    'template' => ORDER_CONFIRMATION,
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
                    $DefaultMessages = Messages::where('message_type', 'Default')->where('e_status', 1)->orderBy('sequence_no', 'asc')->get();
                    if ($DefaultMessages) {
                        foreach ($DefaultMessages as $key => $message) {
                            $total = 0;
                            $customerDashboard = CustomerDashboard::where('message_id', $message['id'])->where('customer_id', auth()->guard('web')->user()->id)->first();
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
                                $customerDashboard->customer_id = auth()->guard('web')->user()->id;
                                $customerDashboard->orders = $message['no_of_order'];
                                $customerDashboard->message_orders = $message['no_of_order'];
                                $customerDashboard->save();
                            }
                        }
                    }
                }

                Session::remove('sewout_price');
                return $order;
            } else {
                return 'FAILED';
            }
        }

        return 'FAILED';
    }

    /*     * @uses to payment for orders through PayPal. 
     * @param $order_id of order's id.
     * @return array errors.
     * @author 
     * @date datetime [Last Edited : 16/01/2021] */

    public function orderPayment($order_id, $sewout = 'no') {
        $hashids = new Hashids();
        if ($order_id == 'cart_order') {
            $cartData = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->select('design_settings.*', 'add_to_cart.id as cart_id', 'add_to_cart.coupon_amount')->where('is_order_done', '0')->where('customer_id', auth()->guard('web')->user()->id)->get();
        } else if ($order_id == 'available') {
            $availableOrder = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                            $q->with(['order_detail'])->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                        }])->get();
        } else {
            $order_id = $hashids->decode($order_id)[0];
            $order = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    })->where('v_order_id', $order_id)->first();
        }
        $sewout_price = 0;
        if (Session::has('sewout_price')) {
            $sewout_price = Session::get('sewout_price');
        }
        if (isset($order->i_order_status_id) || (isset($cartData) && !empty($cartData) && count($cartData) > 0) || (isset($availableOrder) && !empty($availableOrder) && count($availableOrder) > 0) || ($sewout == 'yes' && $sewout_price > 0)) {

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

            $payer = new \PayPal\Api\Payer();
            $payer->setPaymentMethod('paypal');

            $orderIds = [];

            if ($order_id == 'cart_order') {
                $orderTotal = 0;
                $name = auth()->guard('web')->user()->first_name . ' design order';
                if (isset($cartData) && !empty($cartData) && (count($cartData) > 0)) {
                    foreach ($cartData as $key => $value) {
                        $orderTotal += $value['is_free'] == '1' ? 0 : ($value['discount_price'] == '' ? $value['price'] - ($value['coupon_amount'] != null ? $value['coupon_amount'] : 0) : $value['discount_price']);
                    }
                }
            } elseif ($order_id == 'available') {
                $orderTotal = 0;
                $orderIds = [];
                $orderId = '';
                $orderDetail = [];
                $name = auth()->guard('web')->user()->first_name . ' auto payment';
                if (isset($availableOrder) && !empty($availableOrder) && (count($availableOrder) > 0)) {
                    foreach ($availableOrder as $key => $value) {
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
                        }
                    }
                    $orderId = implode(', ', $orderIds);
                }
            } elseif ($sewout == 'yes' && $sewout_price > 0) {
                $orderTotal = $sewout_price;
                $name = 'Sewout payment for Order #' . $order_id;
            } else {
                $needToPay = $order->d_total_price - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
                $paidAmount = $order->getPaidAmount();
                $sewout_amt = 0;
                if ($order->is_sewout == 1 && $order->is_sewout_later == '1') {
                    $sewout_amt = $order->sewout_price;
                }
                $orderTotal = ($needToPay + $sewout_amt - $paidAmount);
                $name = $order->order_detail->v_design_name;
            }

            // $orderTotal = $order->d_total_price + ($order->d_additional_cost !== null ? $order->d_additional_cost : 0);

            $item1 = new \PayPal\Api\Item();
            $item1->setName($name)
                    ->setCurrency('USD')
                    ->setQuantity(1)
                    ->setPrice($orderTotal);

            $itemList = new \PayPal\Api\ItemList();
            $itemList->setItems(array($item1));

            $amount = new \PayPal\Api\Amount();
            $amount->setCurrency("USD")->setTotal($orderTotal);

            $transaction = new \PayPal\Api\Transaction();
            $transaction->setAmount($amount);

            if ($order_id == 'cart_order' || $order_id == 'available') {
                $redirectUrls = new \PayPal\Api\RedirectUrls();
                $redirectUrls->setReturnUrl(SITE_URL . 'order/payment-response/' . $order_id)->setCancelUrl(SITE_URL . 'order/payment-cancel/' . $order_id);
            } else {
                $redirectUrls = new \PayPal\Api\RedirectUrls();
                $redirectUrls->setReturnUrl(SITE_URL . 'order/payment-response/' . $hashids->encode($order_id))->setCancelUrl(SITE_URL . 'order/payment-cancel/' . $hashids->encode($order_id));
            }

            $payment = new \PayPal\Api\Payment();
            $payment->setIntent('sale')
                    ->setPayer($payer)
                    ->setTransactions(array($transaction))
                    ->setRedirectUrls($redirectUrls);

            try {

                $payment->create($apiContext);
                $orderTransaction = new OrderTransactions;
                $orderTransaction->i_order_id = (($order_id == 'cart_order' || $order_id == 'available' || ($sewout == 'yes' && $sewout_price > 0)) ? null : $order->id);
                $orderTransaction->monthly_order_id = (isset($orderIds) && !empty($orderIds)) ? json_encode($orderIds) : '';
                $orderTransaction->customer_id = auth()->guard('web')->user()->id;
                $orderTransaction->is_monthly_payment = ($sewout == 'yes' && $sewout_price > 0) ? 0 : 1;
                $orderTransaction->is_for_sewout = ($sewout == 'yes' && $sewout_price > 0) ? 1 : 0;
                $orderTransaction->v_payment_id = $payment->id;
                $orderTransaction->v_transaction_amount = $orderTotal;
                $orderTransaction->v_transaction_status = ucfirst($payment->state);
                $orderTransaction->e_payment_method = 'PayPal';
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
                return redirect('/orders');
            }
        }

        Session::flash('order_general_error', 'Your request cannot be processed at this time. Please try again later. If this message persists, please <a href="' . SITE_URL . 'contact-us">contact us</a>');

        return redirect('/orders');
    }

    /** @uses to payment for orders through Stripe. 
     * @param $order_id of order's id.
     * @return saved cards and view.
     * @author 
     * @date datetime [Last Edited : 16/01/2021] */
    public function paymentMethod($order_id = '', Request $request) {
        $hashids = new Hashids();
        $for = '';
        if ($order_id == 'retry') {
            $customers = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->whereNotNull('monthly_payment_card_id')->with(['orders' => function ($q) {
                            $q->with(['order_detail'])->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                        }, 'saved_default_card'])->get();
            $orderTotal = 0;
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
                }
            }
        } else if ($order_id == 'available') {
            $availableOrder = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                            $q->with(['order_detail'])->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                        }])->get();
            $orderTotal = 0;
            if (isset($availableOrder) && !empty($availableOrder) && (count($availableOrder) > 0)) {
                foreach ($availableOrder as $key => $value) {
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
                }
            }
        } else if ($order_id == 'cart_order') {
            $data = $request->all();
            $cartData = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->select('design_settings.*', 'add_to_cart.id as cart_id', 'add_to_cart.coupon_amount')->where('is_order_done', '0')->where('customer_id', auth()->guard('web')->user()->id)->get();

            if (isset($cartData) && !empty($cartData) && (count($cartData) > 0)) {
                $orderTotal = 0;
                foreach ($cartData as $key => $value) {
                    $orderTotal += $value['is_free'] == '1' ? 0 : ($value['discount_price'] == '' ? $value['price'] - ($value['coupon_amount'] != null ? $value['coupon_amount'] : 0) : $value['discount_price']);
                }
            }
        } else if ($order_id == 'request_edit') {
            $data = $request->all();
            $for = $order_id;
            if (isset($data['id'])) {
                $v_order_id = $data['id'];
                $sewoutRequestPayment = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                            $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                        })->where('v_order_id', $v_order_id)->first();
            }
            $orderTotal = $data['sewout_price'];
        } else {
            $order_id = $hashids->decode($order_id)[0];
            $order = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    })->where('v_order_id', $order_id)->first();
        }

        $card = \App\Models\SavedCard::where('i_customer_id', auth()->guard('web')->user()->id)->whereNull('deleted_at')->first();
        $existingCards = [];
        $PMCards = [];
        if (isset($card) && !empty($card)) {
            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
            $secretKey = getStripeKey('secret');
            \Stripe\Stripe::setApiKey($secretKey);

            $errorMessage = '';

            try {

                $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('stripe_customer_id')->first();
                $PaymentMethods = \Stripe\PaymentMethod::all([
                            'customer' => $customer->stripe_customer_id,
                            'type' => 'card',
                ]);
                if (isset($PaymentMethods) && !empty($PaymentMethods)) {
                    foreach ($PaymentMethods as $key => $PaymentMethod) {
                        $existingCards[$key]['id'] = $PaymentMethod->id;
                        $existingCards[$key]['last4'] = $PaymentMethod->card->last4;
                        $existingCards[$key]['brand'] = $PaymentMethod->card->brand;
                        $existingCards[$key]['postal_code'] = $PaymentMethod->card->postal_code;
                    }
                }

                $cards = SavedCard::where(['i_customer_id' => auth()->guard('web')->user()->id])->select('id', 'v_stripe_card_id')->whereNull('deleted_at')->orderBy('id', 'desc')->get()->toArray();
                $customer_stripe_id = Customers::where(['id' => auth()->guard('web')->user()->id])->select('stripe_customer_id')->first();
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
        $states = $this->getStates();
        $isCards = 0;
        if (isset($PMCards) && !empty($PMCards)) {
            $isCards = 1;
        }

        if (isset($customers) && !empty($customers)) {

            $data = ['cards' => $existingCards, 'states' => $states, 'PMCards' => $PMCards, 'orderTotal' => $orderTotal];
            $returnHTML = view('partials.retry_payment_method', $data)->render();
            return response()->json(array('success' => true, 'html' => $returnHTML, 'isCards' => $isCards));
        } else if (isset($cartData) && !empty($cartData)) {

            $data = ['cards' => $existingCards, 'states' => $states, 'PMCards' => $PMCards, 'totalAmount' => $orderTotal, 'order_id' => $order_id];
            $returnHTML = view('partials.payment-method', $data)->render();
            return response()->json(array('success' => true, 'html' => $returnHTML, 'isCards' => $isCards));
        } else if (isset($availableOrder) && !empty($availableOrder)) {
            $data = ['cards' => $existingCards, 'states' => $states, 'PMCards' => $PMCards, 'totalAmount' => $orderTotal, 'order_id' => $order_id];
            $returnHTML = view('partials.payment-method', $data)->render();
            return response()->json(array('success' => true, 'html' => $returnHTML, 'isCards' => $isCards));
        } else if (isset($sewoutRequestPayment) && !empty($sewoutRequestPayment)) {
            $data = ['sewoutrecord' => $sewoutRequestPayment, 'cards' => $existingCards, 'states' => $states, 'PMCards' => $PMCards, 'totalAmount' => $orderTotal, 'order_id' => $order_id, 'For' => $for];
            $returnHTML = view('partials.payment-method', $data)->render();
            return response()->json(array('success' => true, 'html' => $returnHTML, 'isCards' => $isCards));
        } else {
            if (!empty($order)) {
                if (isset($order->i_order_status_id)) {
                    $data = ['record' => $order, 'order_id' => $hashids->encode($order_id), 'cards' => $existingCards, 'states' => $states, 'PMCards' => $PMCards];
                    $returnHTML = view('partials.payment-method', $data)->render();
                    return response()->json(array('success' => true, 'html' => $returnHTML, 'isCards' => $isCards));
                }
            } else {
                $data = ['order_id' => $hashids->encode($order_id), 'cards' => $existingCards, 'states' => $states, 'PMCards' => $PMCards];
                $returnHTML = view('partials.payment-method', $data)->render();
                return response()->json(array('success' => true, 'html' => $returnHTML, 'isCards' => $isCards));
            }
        }
        return response()->json(array('error' => true));
    }

    /*     * @uses to create stripe intent. 
     * @param $order_id of order's id, $cardId detail of savecard id.
     * @return array errors.
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    public function stripeIntent($order_id, $cardId = '', Request $request) {
        $hashids = new Hashids();
        if ($order_id == 'cart_order') {
            $cartData = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->select('design_settings.*', 'add_to_cart.id as cart_id', 'add_to_cart.coupon_amount')->where('is_order_done', '0')->where('customer_id', auth()->guard('web')->user()->id)->get();
        } else if ($order_id == 'available') {
            $availableOrder = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                            $q->with(['order_detail'])->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                        }])->get();
        } else if ($order_id == 'request_edit') {
            
        } else {
            $order_id = $hashids->decode($order_id)[0];
            $order = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    })->where('v_order_id', $order_id)->first();
        }
        $card = \App\Models\SavedCard::where('i_customer_id', auth()->guard('web')->user()->id)->whereNull('deleted_at')->first();
        $data = $request->all();
        require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

        /* if (env('PAYMENT_MODE') == 'sandbox') {
          $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
          } else {
          $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
          } */
        $secretKey = getStripeKey('secret');
        \Stripe\Stripe::setApiKey($secretKey);

        try {
            if ($order_id == 'cart_order') {
                if (isset($cartData) && !empty($cartData) && (count($cartData) > 0)) {
                    $orderTotal = 0;
                    foreach ($cartData as $key => $value) {
                        $orderTotal += $value['is_free'] == '1' ? 0 : ($value['discount_price'] == '' ? $value['price'] - ($value['coupon_amount'] != null ? $value['coupon_amount'] : 0) : $value['discount_price']);
                    }
                }
                $pay = 'Payment';
            } else if ($order_id == 'available') {
                $orderTotal = 0;
                if (isset($availableOrder) && !empty($availableOrder) && (count($availableOrder) > 0)) {
                    foreach ($availableOrder as $key => $value) {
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
                    }
                }
                $pay = 'Auto Payment';
            } else if ($order_id == 'request_edit') {
                if ($request->session()->has('sewout_price')) {
                    $orderTotal = $request->session()->get('sewout_price');
                } else {
                    $orderTotal = SEWOUT_PRICE;
                }
                $pay = 'Sew Out Payment while edit request';
            } else {
                if (isset($order->i_order_status_id)) {
                    $sewout = OrderTransactions::where('i_order_id', $order->id)->where('is_for_sewout', '1')->where('v_transaction_status', 'Approved')->get();
                    $paidSewoutAmount = 0;
                    if (isset($sewout) && !empty($sewout)) {
                        foreach ($sewout as $key => $val) {
                            $paidSewoutAmount += $val->v_transaction_amount;
                        }
                    }
//                          $needToPay = $order->d_total_price - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
                    $needToPay = $order->d_total_price + (($order->is_sewout == 1 && $order->is_sewout_mandatory == '0' && $paidSewoutAmount == 0) ? $order->sewout_price : 0) + ($order->d_additional_cost !== null ? $order->d_additional_cost : 0) - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
//                                                                                                                                                    $paidAmount = $order->getPaidAmount();
                    $transactions = OrderTransactions::where(['v_transaction_status' => 'Approved', 'is_for_sewout' => 0, 'i_order_id' => $order->id])->get();
                    $paidAmount = 0;
                    foreach ($transactions as $key => $value) {
                        $paidAmount += $value->v_transaction_amount;
                    }
                    $orderTotal = ($needToPay - $paidAmount);
                    $pay = 'Payment';
                } else {
                    if ($request->session()->has('sewout_price')) {
                        $orderTotal = $request->session()->get('sewout_price');
                    } else {
                        $orderTotal = SEWOUT_PRICE;
                    }
                    $pay = 'Sew Out Payment';
                }
            }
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
            $price = $orderTotal * 100;
//                    if (in_array(auth()->guard('web')->user()->id, ['99', '2', '26'])) {
//                        $price = 0.50 * 100;
//                    }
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
                $intent = \Stripe\PaymentIntent::create([
                            'amount' => $price,
                            'currency' => 'USD',
                            'metadata' => [
                                'order_id' => $order_id,
                            ],
                            'description' => $order_id . ' ' . $pay,
                            'customer' => $customerId,
                            'payment_method' => $cardId,
                            'payment_method_types' => ['card'],
                ]);
                echo json_encode(array('client_secret' => $intent->client_secret, 'customer' => $customerId, 'card' => $selCard));
            } else {
                $intent = \Stripe\PaymentIntent::create([
                            'amount' => $price,
                            'currency' => 'USD',
                            'metadata' => [
                                'order_id' => $order_id,
                            ],
                            'customer' => $customerId,
                            'description' => $order_id . ' ' . $pay,
                ]);
                echo json_encode(array('client_secret' => $intent->client_secret, 'customer' => $customerId));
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

    /*     * @uses to get stripe payment. 
     * @param $order_id of order's id, Request $request detail of payment.
     * @return array errors.
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    public function stripePayment($order_id, Request $request) {
        $hashids = new Hashids();
        if ($order_id == 'cart_order') {
            $data = $request->all();
            if (isset($data) && !empty($data)) {
                try {
                    $res = $this->saveCartOrder();
                    if ($res == 'FALSE') {
                        Session::flash('order_general_error', 'We are unable to process your order, please try again.');
                        return 'FALSE';
                    } else {

                        $paymentInfo = json_decode($data['paymentIntent']);
                        require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

                        $secretKey = getStripeKey('secret');

                        if (isset($data['save_card']) && $data['save_card'] == 1) {
                            \Stripe\Stripe::setApiKey($secretKey);
                            $paymentMethod = \Stripe\PaymentMethod::retrieve($paymentInfo->payment_method, [
                                        'type' => 'card',
                            ]);
                            $paymentMethod->attach(['customer' => $paymentMethod->customer]);
                            if (!empty($paymentMethod)) {
                                $card = new \App\Models\SavedCard;
                                $card->i_customer_id = auth()->guard('web')->user()->id;
                                $card->v_stripe_card_id = $paymentMethod->id;
                                $card->v_stripe_cust_id = $paymentMethod->customer;
                                $card->v_card_number = $paymentMethod->card->last4;
                                $card->i_card_exp_month = $paymentMethod->card->exp_month;
                                $card->i_card_exp_year = $paymentMethod->card->exp_year;
                                $card->v_card_type = $paymentMethod->card->brand;
                                $card->save();
                            }
                        }

                        $ip = $this->getClientIPaddress();
                        $orderTransaction = new OrderTransactions;
                        $orderTransaction->i_order_id = $res->id;
                        $orderTransaction->v_payment_id = $paymentInfo->id;
                        $orderTransaction->v_transaction_status = 'Approved';
                        $orderTransaction->v_transaction_id = $paymentInfo->client_secret;
                        $orderTransaction->v_transaction_amount = ($paymentInfo->amount / 100);
                        $orderTransaction->v_transaction_currency = strtoupper($paymentInfo->currency);
                        $orderTransaction->e_payment_method = 'Stripe';
                        $orderTransaction->payment_method_id = $paymentInfo->payment_method;
                        $orderTransaction->v_payment_ip = $ip;
                        $orderTransaction->created_at = Carbon::now();
                        $orderTransaction->save();

                        $monthlyInvoice = new MonthlyPaymentInvoice;
                        $monthlyInvoice->customer_id = auth()->guard('web')->user()->id;
                        $monthlyInvoice->invoice_no = $res->v_invoice_id;
                        $monthlyInvoice->order_id = $res->v_order_id;
                        $monthlyInvoice->invoice_type = 'design';
                        $monthlyInvoice->order_logs = null;
                        $monthlyInvoice->invoice_date = Carbon::now();
                        $monthlyInvoice->payment_date = date('Y-m-d');
                        $monthlyInvoice->payment_id = $orderTransaction->v_payment_id;
                        $monthlyInvoice->amount = $orderTransaction->v_transaction_amount;
                        $monthlyInvoice->payment_status = 'Success';
                        $monthlyInvoice->invoice_url = $res->v_invoice_id;
                        $monthlyInvoice->created_at = Carbon::now();
                        $monthlyInvoice->save();

                        Session::flash('order_place_success', 'Order placed.');
                        return $hashids->encode($res->v_order_id);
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
                    Session::flash('order_general_error', $errorMessage);
                    return 'FALSE';
                }
            }
        } elseif ($order_id == 'available') {
            $customers = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                            $q->with(['order_detail'])->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                        }])->get();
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
                    }

                    $errorMessage = '';
                    if ($orderTotal > 0) {
                        try {
                            $data = $request->all();
                            $paymentInfo = json_decode($data['paymentIntent']);
                            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

                            $secretKey = getStripeKey('secret');
                            \Stripe\Stripe::setApiKey($secretKey);
                            $paymentMethod = \Stripe\PaymentMethod::retrieve($paymentInfo->payment_method, [
                                        'type' => 'card',
                            ]);
                            if (isset($data['save_card']) && $data['save_card'] == 1) {
                                \Stripe\Stripe::setApiKey($secretKey);
                                $paymentMethod = \Stripe\PaymentMethod::retrieve($paymentInfo->payment_method, [
                                            'type' => 'card',
                                ]);
                                $paymentMethod->attach(['customer' => $paymentMethod->customer]);
                                if (!empty($paymentMethod)) {
                                    $card = new \App\Models\SavedCard;
                                    $card->i_customer_id = auth()->guard('web')->user()->id;
                                    $card->v_stripe_card_id = $paymentMethod->id;
                                    $card->v_stripe_cust_id = $paymentMethod->customer;
                                    $card->v_card_number = $paymentMethod->card->last4;
                                    $card->i_card_exp_month = $paymentMethod->card->exp_month;
                                    $card->i_card_exp_year = $paymentMethod->card->exp_year;
                                    $card->v_card_type = $paymentMethod->card->brand;
                                    $card->save();
                                }
                            }
                            if ($data['paymentIntent_status'] == 'succeeded') {
                                //pr($paymentInfo, 1);
                                $ip = $this->getClientIPaddress();
                                $orderTransaction = new OrderTransactions;
                                $orderTransaction->customer_id = $value->id;
                                $orderTransaction->monthly_order_id = json_encode($orderIds);
                                $orderTransaction->is_monthly_payment = 1;
                                $orderTransaction->v_payment_id = $paymentInfo->id;
                                $orderTransaction->v_transaction_status = 'Approved';
                                $orderTransaction->v_transaction_id = $paymentInfo->client_secret;
                                $orderTransaction->v_transaction_amount = $orderTotal;
                                $orderTransaction->v_transaction_currency = strtoupper($paymentInfo->currency);
                                $orderTransaction->e_payment_method = 'Stripe';
                                $orderTransaction->payment_method_id = $paymentInfo->payment_method;
                                $orderTransaction->v_payment_ip = $ip;
                                $orderTransaction->created_at = Carbon::now();
                                $orderTransaction->save();

                                $orderTransaction->last4 = $paymentMethod->card->last4;
                                $orderTransaction->brand = $paymentMethod->card->brand;
                                $res = $this->monthlyManualPayment($value, $value->orders, $orderTransaction, 'success', $orderIds, $orderDetail, $orderTotal, $sewoutPaidAmount);

                                if ($res == "SUCCESS") {
                                    Session::flash('account_success_message', 'Payment successful');
                                    return 'SUCCESS';
                                }
                            } else {

                                $ip = $this->getClientIPaddress();
                                $orderTransaction = new OrderTransactions;
                                $orderTransaction->customer_id = $value->id;
                                $orderTransaction->monthly_order_id = json_encode($orderIds);
                                $orderTransaction->is_monthly_payment = 1;
                                $orderTransaction->v_payment_id = isset($paymentInfo->id) ? $paymentInfo->id : null;
                                $orderTransaction->v_transaction_status = 'Failed';
                                $orderTransaction->v_transaction_id = isset($paymentInfo->charges->data[0]->balance_transaction) ? $paymentInfo->charges->data[0]->balance_transaction : null;
                                ;
                                $orderTransaction->v_transaction_amount = $orderTotal;
                                $orderTransaction->v_transaction_currency = isset($paymentInfo->currency) ? strtoupper($paymentInfo->currency) : null;
                                $orderTransaction->e_payment_method = 'Stripe';
                                $orderTransaction->payment_method_id = $paymentInfo->payment_method;
                                $orderTransaction->v_payment_ip = $ip;
                                $orderTransaction->created_at = Carbon::now();
                                $orderTransaction->save();

                                $res = $this->monthlyManualPayment($value, $value->orders, $orderTransaction, 'failed', $orderIds, $orderDetail, $orderTotal, $sewoutPaidAmount);

                                if ($res == "FAILED") {
                                    Session::flash('account_error_message', 'Payment failed');
                                    return 'FAILED';
                                }
                            }
                        } catch (\Stripe\Exception\CardException $e) {
                            $errorMessage = $e->getError()->message;
                        } catch (\Stripe\Exception\RateLimitException $e) {
                            $errorMessage = $e->getError()->message;
                        } catch (\Stripe\Exception\InvalidRequestException $e) {
                            $errorMessage = $e->getError()->message;
                        } catch (\Stripe\Exception\AuthenticationException $e) {
                            $errorMessage = $e->getMessage();
                        } catch (\Stripe\Exception\ApiConnectionException $e) {
                            $errorMessage = $e->getError()->message;
                        } catch (\Stripe\Exception\ApiErrorException $e) {
                            $errorMessage = $e->getError()->message;
                        } catch (Exception $e) {
                            $errorMessage = $e->getMessage();
                        }

                        if ($errorMessage != '') {
                            $ip = $this->getClientIPaddress();
                            $orderTransaction = new OrderTransactions;
                            $orderTransaction->customer_id = $value->id;
                            $orderTransaction->monthly_order_id = json_encode($orderIds);
                            $orderTransaction->is_monthly_payment = 1;
                            $orderTransaction->v_payment_id = isset($paymentInfo->id) ? $paymentInfo->id : null;
                            $orderTransaction->v_transaction_status = 'Failed';
                            $orderTransaction->v_transaction_id = isset($paymentInfo->charges->data[0]->balance_transaction) ? $paymentInfo->charges->data[0]->balance_transaction : null;
                            ;
                            $orderTransaction->v_transaction_amount = $orderTotal;
                            $orderTransaction->v_transaction_currency = isset($paymentInfo->currency) ? strtoupper($paymentInfo->currency) : null;
                            $orderTransaction->e_payment_method = 'Stripe';
                            $orderTransaction->payment_method_id = $paymentInfo->payment_method;
                            $orderTransaction->v_payment_ip = $ip;
                            $orderTransaction->created_at = Carbon::now();
                            $orderTransaction->save();

                            $res = $this->monthlyManualPayment($value, $value->orders, $orderTransaction, 'failed', $orderIds, $orderDetail, $orderTotal, $sewoutPaidAmount);

                            if ($res == "FAILED") {
                                Session::flash('account_error_message', 'Payment failed');
                                return 'FAILED';
                            }
                        }
                    }
                }
            }
        } elseif ($order_id == 'request_edit') {
            if ($request->isMethod('post')) {
                $data = $request->all();
                if (isset($data) && !empty($data)) {
                    $order = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('v_order_id', $data['v_order_id'])->first();
                    try {
                        if ($data['paymentIntent_status'] == 'succeeded') {
                            $paymentInfo = json_decode($data['paymentIntent']);

                            $ip = $this->getClientIPaddress();
                            $needToPay = $order->d_total_price - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
                            $paidAmount = $order->getPaidAmount();
                            $orderTotal = ($needToPay - $paidAmount);
                            $orderTransaction = new OrderTransactions;
                            $orderTransaction->i_order_id = $order->id;
                            $orderTransaction->v_payment_id = $paymentInfo->id;
                            $orderTransaction->v_transaction_status = 'Approved';
                            $orderTransaction->v_transaction_id = $paymentInfo->client_secret;
                            $orderTransaction->v_transaction_amount = ($paymentInfo->amount / 100);
                            $orderTransaction->v_transaction_currency = strtoupper($paymentInfo->currency);
                            $orderTransaction->e_payment_method = 'Stripe';
                            $orderTransaction->payment_method_id = $paymentInfo->payment_method;
                            $orderTransaction->is_for_sewout = 1;
                            $orderTransaction->v_payment_ip = $ip;
                            $orderTransaction->created_at = Carbon::now();
                            $orderTransaction->save();

                            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                            foreach ($admins as $key => $value) {
                                $notificationData = [];
                                $notificationData['i_order_id'] = $order->id;
                                $notificationData['e_msg_sent_to'] = 'Admin';
                                $notificationData['i_user_id'] = $value;
                                $notificationData['v_message'] = 'Payment received';
                            }

                            $orderLog = [];
                            $orderLog['i_order_id'] = $order->id;
                            $orderLog['v_message'] = '$' . ($paymentInfo->amount / 100) . ' Payment Received';
                            $orderLog['e_user_type'] = 'Customer';
                            $orderLog['show_user_type'] = ['Admin' => 'Paid', 'Customer' => 'Paid'];
                            $orderLog['user_id'] = auth()->guard('web')->user()->id;
                            $this->saveOrderLog($orderLog);

                            return $order_id;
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
                        $orderTransaction->v_transaction_amount = ($paymentInfo->amount / 100);
                        $orderTransaction->v_transaction_status = 'Failed';
                        $orderTransaction->e_payment_method = 'Stripe';
                        $orderTransaction->created_at = Carbon::now();
                        $orderTransaction->save();

                        Session::flash('order_general_error', $errorMessage);
                    }
                }
            }
        } else {
            $order_id = $hashids->decode($order_id)[0];
            $order = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    })->where('v_order_id', $order_id)->first();
            if ($request->isMethod('post')) {
                try {
                    $data = $request->all();
                    if ($data['paymentIntent_status'] == 'succeeded') {
                        $paymentInfo = json_decode($data['paymentIntent']);
                        require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

                        $secretKey = getStripeKey('secret');

                        if (isset($data['save_card']) && $data['save_card'] == 1) {
                            \Stripe\Stripe::setApiKey($secretKey);
                            $paymentMethod = \Stripe\PaymentMethod::retrieve($paymentInfo->payment_method, [
                                        'type' => 'card',
                            ]);
                            $paymentMethod->attach(['customer' => $paymentMethod->customer]);
                            if (!empty($paymentMethod)) {
                                // $cardDetail = \App\Models\SavedCard::where(['v_stripe_cust_id' => $paymentMethod->customer , 'v_card_type' => strtolower($paymentMethod->card->brand) ,'v_card_number' => $paymentMethod->card->last4])->first();
                                // if(empty($cardDetail)) {
                                $card = new \App\Models\SavedCard;
                                $card->i_customer_id = auth()->guard('web')->user()->id;
                                $card->v_stripe_card_id = $paymentMethod->id;
                                $card->v_stripe_cust_id = $paymentMethod->customer;
                                $card->v_card_number = $paymentMethod->card->last4;
                                $card->i_card_exp_month = $paymentMethod->card->exp_month;
                                $card->i_card_exp_year = $paymentMethod->card->exp_year;
                                $card->v_card_type = $paymentMethod->card->brand;
                                $card->save();
                                // }
                            }
                        }
                        if ($order) {
                            $ip = $this->getClientIPaddress();
                            $needToPay = $order->d_total_price - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
                            $paidAmount = $order->getPaidAmount();
                            $orderTotal = ($needToPay - $paidAmount);
                            $orderTransaction = new OrderTransactions;
                            $orderTransaction->i_order_id = $order->id;
                            $orderTransaction->v_payment_id = $paymentInfo->id;
                            $orderTransaction->v_transaction_amount = $orderTotal;
                            $orderTransaction->v_transaction_status = 'Approved';
                            $orderTransaction->v_transaction_id = $paymentInfo->client_secret;
                            $orderTransaction->v_transaction_amount = ($paymentInfo->amount / 100);
                            $orderTransaction->v_transaction_currency = strtoupper($paymentInfo->currency);
                            $orderTransaction->e_payment_method = 'Stripe';
                            $orderTransaction->payment_method_id = $paymentInfo->payment_method;
                            //Need to change here
//                                                                    $orderTransaction->is_for_sewout = 1;
                            $orderTransaction->v_payment_ip = $ip;
                            $orderTransaction->created_at = Carbon::now();
                            $orderTransaction->save();

                            $request->session()->put('sewout_price', ($paymentInfo->amount / 100));

                            if (in_array($order->i_order_status_id, [1, 2, 3, 4, 5]) && $order->e_upfront_payment == '1') {
                                
                            } else {
                                $order->i_order_status_id = '7';
                                $order->e_upfront_payment = '0';
                                // $order_update = OrderUpdates::where('id', 15)->first();
                                // if (isset($order_update) && $order_update->is_active == 1) {
                                //     $order->update_order = $order_update->text;
                                // }
                                $order->save();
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

                            $notificationsetting = OrderNotificationSettings::where(['customer_id' => auth()->guard('web')->user()->id])->first();
                            if (isset($notificationsetting) && $notificationsetting->is_email_paid_active == 1) {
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
                                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                    $total_price = (($order->d_total_price + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));
                                    $result = $mgClient->messages()->send($domain, array(
                                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                        'to' => $recipient,
                                        'cc' => $recipient_cc,
                                        'subject' => 'Payment confirmation for order #' . $order->v_order_id,
                                        'o:testmode' => $mode,
                                        'template' => ORDER_COMPLETED_WITH_PAYMENT_RECEIVED,
                                        'v:USERNAME' => $order->customer->v_firstname,
                                        'v:ORDER_ID' => (string) $order->v_order_id,
                                        'v:ORDER_NAME' => $order->order_detail->v_design_name,
                                        'v:IMAGE_LINK' => (string) $generate_url,
                                        'v:TURNAROUND' => (string) $order->order_detail->order_turnaround->text,
                                        'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                                        'v:TOTAL_PRICE' => '$' . $total_price,
                                        'v:DOWNLOAD_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                                        'v:INVOICE_LINK' => SITE_URL . 'invoice/' . $hashids->encode($order->v_order_id),
                                    ));
                                }
                            }

                            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                            foreach ($admins as $key => $value) {
                                $notificationData = [];
                                $notificationData['i_order_id'] = $order->id;
                                $notificationData['e_msg_sent_to'] = 'Admin';
                                $notificationData['i_user_id'] = $value;
                                $notificationData['v_message'] = 'Payment received';
//                                                                                                                                                                        $this->saveNotifications($notificationData);
                            }

                            $orderLog = [];
                            $orderLog['i_order_id'] = $order->id;
                            $orderLog['v_message'] = '$' . ($paymentInfo->amount / 100) . ' Payment Received';
                            $orderLog['e_user_type'] = 'Customer';
                            $orderLog['show_user_type'] = ['Admin' => 'Paid', 'Customer' => 'Paid'];
                            $orderLog['user_id'] = auth()->guard('web')->user()->id;
                            // $orderLog['status'] = 'Paid';
                            $this->saveOrderLog($orderLog);

                            if ($order->i_order_status_id == '6' && isset($order->design_files->v_designer_file) && Storage::exists($order->design_files->v_designer_file)) {
                                Session::flash('download.in.the.next.request', SITE_URL . 'download-file/' . $order->design_files->v_designer_file);
                            }
                            Session::flash('order_payment_success', 'Thank you! Transaction completed.');
                        } else {
                            $quote = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->where('id', $order_id)->first();
                            if ($quote) {
                                $quote->is_sewout = 1;
                                $quote->save();
                            }
                            $orderTransaction = new OrderTransactions;
                            $orderTransaction->i_order_id = $order_id;
                            $orderTransaction->v_payment_id = $paymentInfo->id;
                            $orderTransaction->v_transaction_amount = SEWOUT_PRICE;
                            $orderTransaction->v_transaction_status = 'Approved';
                            $orderTransaction->v_transaction_id = $paymentInfo->client_secret;
                            $orderTransaction->v_transaction_amount = ($paymentInfo->amount / 100);
                            $orderTransaction->v_transaction_currency = strtoupper($paymentInfo->currency);
                            $orderTransaction->e_payment_method = 'Stripe';
                            $orderTransaction->payment_method_id = $paymentInfo->payment_method;
                            $orderTransaction->is_for_sewout = 1;
                            $orderTransaction->created_at = Carbon::now();
                            $orderTransaction->save();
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
                if (isset($errorMessage)) {
                    $orderTransaction = new OrderTransactions;
                    $orderTransaction->i_order_id = $order->id;
                    $orderTransaction->v_transaction_amount = $orderTotal;
                    $orderTransaction->v_transaction_status = 'Failed';
                    $orderTransaction->e_payment_method = 'Stripe';
                    $orderTransaction->created_at = Carbon::now();
                    $orderTransaction->save();

                    Session::flash('order_general_error', $errorMessage);
                    // $order_update = OrderUpdates::where('id', 14)->first();
                    // if (isset($order_update) && $order_update->is_active == 1) {
                    //     $order->update_order = $order_update->text;
                    // }
//                                                    $order->save();
                }
                if ($order) {
                    //return redirect('/order/' . $hashids->encode($order->v_order_id));
                    //$request->session()->put('order_detail',$hashids->encode($order->v_order_id));
                    return $hashids->encode($order->v_order_id);
                } else {
                    return 'TRUE';
                }
            }
        }
    }

    /*     * @uses to save a reopen order record. 
     * @param array .
     * @return array if save record return true otherwise false.
     * @author 
     * @date datetime [Last Edited : 21/12/2020] */

    public function reopenOrder(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        if (isset($data['t_comments']) && isset($data['order_id'])) {
            $order_id = $hashids->decode($data['order_id'])[0];
            $record = Orders::where('v_order_id', $order_id)->where(function ($q) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    })->whereIn('i_order_status_id', [6, 7])->first();
        }
        if (isset($record->id)) {
            if ($record->i_order_status_id == '7') {
                $record->is_paid_order_reopend = 1;
            } else {
                $record->i_order_status_id = 5;
            }

            if (isset($data['sewout_payment_later']) && $data['sewout_payment_later'] == '1') {
                $record->is_sewout_later = $data['sewout_payment_later'];
            }
            $record->is_sewout = (isset($data['sewout_option_id']) && $data['sewout_option_id'] != null) ? 1 : 0;
            $record->sewout_option_id = (isset($data['sewout_option_id'])) ? $data['sewout_option_id'] : 0;
            if ($record->is_sewout == 1) {
                $record->sewout_price = (isset($data['sewout_option'])) ? $data['sewout_option'] : 0;
            } else {
                $record->sewout_price = 0;
            }

            $record->i_designer_id = null;
            $record->completed_order_date = null;
            $record->is_admin_cancelled_reopen = 0;
            $record->reopen_remark = $data['t_comments'];
            $record->d_reopen_date = Carbon::now();
            $order_update = OrderUpdates::where('id', 7)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $record->update_order = $order_update->text;
            }
            $files_name = [];
            $files_coverted_name = [];
            $order_logs_file_name = [];
            $files_resized_name = [];
            $mimeType = '';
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
                foreach ($designs as $index => $file) {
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
                    $mimeType = $file->getMimeType();
                    $uplaodFile = $file;

                    /* $convertfileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                      $files_coverted_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName; */
                    if (strtolower($file_ext) == 'pdf' || strtolower($file_ext) == 'eps' || strtolower($file_ext) == 'gif' || strtolower($file_ext) == 'pcd' || strtolower($file_ext) == 'pes' || strtolower($file_ext) == 'svg' || strtolower($file_ext) == 'ai' || strtolower($file_ext) == 'art') {

                        $fileNamePDf = Storage::disk('local')->putFile('pdf_to_image_files', $file); //save in local
                        $filepath = storage_path() . '/app/' . $fileNamePDf; // get static path
                        if ($_SERVER['REMOTE_ADDR'] == '127.0.0.1') {
                            Ghostscript::setGsPath("C:\Program Files\gs\gs9.53.3\bin\gswin64c.exe");
                        } else {
                            Ghostscript::setGsPath("/usr/bin/ghostscript");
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
                                'SourceFile' => storage_path() . '/app/' . $coverted_name . "png",
                                'ContentType' => 'image/png',
                                'ACL' => ACL_VISIBILITY,
                                'CacheControl' => CACHE_CONTROL,
                            ]);
                            $files_coverted_name[] = $record->v_order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $convertfileName;
                            unlink(storage_path() . '/app/' . $fileNamePDf);
                            gc_collect_cycles();
                            unlink(storage_path() . '/app/' . $coverted_name . 'png');
                        }
                    } else if (strtolower($file_ext) == 'jpeg' || strtolower($file_ext) == 'jpg' || strtolower($file_ext) == 'png') {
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

            $reopen_v_design = (isset($files_name) && !empty($files_name)) ? '["' . implode('","', $files_name) . '"]' : null;
            $reopen_converted_design = (isset($files_coverted_name) && !empty($files_coverted_name)) ? '["' . implode('","', $files_coverted_name) . '"]' : null;
            $reopen_resize_design = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;

            $record->reopen_v_design = $reopen_v_design;
            $record->reopen_converted_design = $reopen_converted_design;
            $record->reopen_resize_design = $reopen_resize_design;
            $record->save();

            $sewoutTotal = 0;
            if (Session::has('sewout_price')) {
                $sewoutTotal = Session::get('sewout_price');
            }
            // Save All Reopen Files in Logs
            $order_reopen_log = new OrderReopenLog;
            $order_reopen_log->order_id = $record->id;
            $order_reopen_log->reopen_remark = $data['t_comments'];
            $order_reopen_log->reopen_date = Carbon::now();
            $order_reopen_log->reopen_v_design = $reopen_v_design;
            $order_reopen_log->reopen_converted_design = $reopen_converted_design;
            $order_reopen_log->reopen_resize_design = $reopen_resize_design;
            $order_reopen_log->sewout_price = (isset($data['sewout_option'])) ? $data['sewout_option'] : 0;
            $order_reopen_log->sewout_option_id = isset($data['sewout_option_id']) ? $data['sewout_option_id'] : 0;
            $order_reopen_log->save();

            $designFile = new orderDesignFiles;
            $designFile->e_rel_type = ($record->request_type == "Vectors") ? 'Vector' : 'Embroidery';
            $designFile->i_rel_id = $record->id;
            $designFile->created_at = Carbon::now();

            $designFile->save();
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

            if (isset($record->reopen_v_design) && $record->reopen_v_design != null && $record->reopen_v_design != '') {
                $designfile_email = json_decode($record->reopen_v_design);
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designfile_email['0']);
            } else {
                $file_ext = strtolower(pathinfo($old_designs['0'], PATHINFO_EXTENSION));
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $file_ext = strtolower(pathinfo($old_designs['0'], PATHINFO_EXTENSION));
                    if (empty($resize_designs)) {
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
                $total_price = (($record->d_total_price + ((isset($record->d_additional_cost) && $record->d_additional_cost != '' ) ? $record->d_additional_cost : 0)) - ((isset($record->d_discount_amount) && $record->d_discount_amount != '' ) ? $record->d_discount_amount : 0));
                $result = $mgClient->messages()->send($domain, array(
                    'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                    'to' => $recipient,
                    'cc' => $recipient_cc,
                    'subject' => 'Edit request received for your order #' . $record->v_order_id,
                    'o:testmode' => $mode,
                    'template' => EDIT_REQUESTED,
                    'v:USERNAME' => $record->customer->v_firstname,
                    'v:ORDER_ID' => (string) $record->v_order_id,
                    'v:ORDER_NAME' => $record->order_detail->v_design_name,
                    'v:IMAGE_LINK' => (string) $generate_url,
                    'v:TURNAROUND' => (string) $record->order_detail->order_turnaround->text,
                    'v:DESIGN_TYPE' => $record->order_detail->e_design_type,
                    'v:TOTAL_PRICE' => '$' . $total_price,
                    'v:T_COMMENTS' => (string) $data['t_comments'],
                    'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($record->v_order_id),
                ));
            }

            $notificationData = [];
            $notificationData['i_order_id'] = $record->id;
            $notificationData['e_msg_sent_to'] = 'Admin';
            $notificationData['v_message'] = 'Edit requested';

            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
            foreach ($admins as $key => $value) {
                $notificationData['i_user_id'] = $value;
                //$this->saveNotifications($notificationData);

                $this->saveOrderNotifications($notificationData);
            }

            if ($record->i_designer_id !== null) {
                $notificationData['i_user_id'] = $record->i_designer_id;
                $this->saveNotifications($notificationData);
            }
            $orderReopenLog = OrderReopenLog::where('order_id', $record->id)->count();
            $orderLog = [];
            $orderLog['i_order_id'] = $record->id;
            //$orderLog['v_message'] = 'Edit request ' . $data['t_comments'];
            $orderLog['v_message'] = $data['t_comments'];
            $orderLog['e_user_type'] = 'Customer';
            $orderLog['user_id'] = auth()->guard('web')->user()->id;
            // $orderLog['status'] = 'Edit requested';
            $orderLog['show_user_type'] = ['Admin' => 'Edit ' . $orderReopenLog, 'Customer' => 'Edit ' . $orderReopenLog . ' requested'];
            $orderLog['v_file'] = $record->reopen_v_design;
            $orderLog['v_file_name'] = (isset($order_logs_file_name) ? json_encode($order_logs_file_name) : null);
            $this->saveOrderLog($orderLog);

            Session::flash('order_reopen_success', 'Edit requested');
            //return 'TRUE';
            return redirect('order/' . $data['order_id']);
        }

        Session::flash('order_general_error', 'Please try again later.');
        return redirect('order/' . $data['order_id']);
        //return 'FALSE';
    }

    public function anyDashboardListOrderAjax(Request $request) {
        $auth_user = auth()->guard('web')->user();
        $data = $request->all();
        $sortColumn = array('v_order_id', 'v_design_name', 'v_application', 'i_order_status_id', 'orders.updated_at');

        $query = new Orders;

        $query = $query->with(['design_files', 'order_comments_record', 'order_design_file', 'orders_sample_file', 'customer', 'order_status', 'designer' => function ($q) {
                $q = $q->select('id', 'v_username', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
            }, 'my_order_detail' => function ($q) {
                $q->with(['order_application']);
            }]);
        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->leftjoin('order_design_files', 'orders.id', '=', 'order_design_files.i_rel_id')/* ->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id') */;

        $query = $query->where('i_customer_id', auth()->guard('web')->user()->id);
        //$query = $query->where('is_delete', '0');

        $query = $query->select('orders.reopen_remark', 'order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.updated_at as order_updated_at', 'v_order_id', 'sewout_price', 'i_customer_id', 'i_order_status_id', 'is_updated', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'orders.is_paid_order_reopend', 'orders.is_admin_cancelled_reopen', 'orders.v_designer_file', 'orders.v_designer_file_name', 'orders.e_allow_without_payment', 'orders.is_monthly_payment_paid', 'orders.is_add_in_billing', 'orders.e_upfront_payment', 'orders.update_order', 'orders.is_cart_order', 'orders.e_request_type', DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'), 'orders.d_total_price', 'orders.d_additional_cost', 'orders.is_sewout', 'orders.d_discount_amount', DB::raw('(SELECT SUM(order_transactions.v_transaction_amount) AS payment_price FROM order_transactions WHERE order_transactions.is_for_sewout = 0 AND order_transactions.v_transaction_status = "Approved" AND order_transactions.i_order_id = orders.id GROUP BY order_transactions.i_order_id) AS payment_price'), 'orders.is_sewout_mandatory', 'orders.is_on_hold', 'orders.change_design_bg_status', 'orders.is_sewout_later');

        /* $sort_order = $data['order']['0']['dir'];
          $order_field = $sortColumn[$data['order']['0']['column']]; */

        /* if ($sort_order != '' && $order_field != '') {
          $query = $query->orderBy($order_field, $sort_order);
          } else { */
        $query = $query->orderBy('is_updated', 'desc');
        $query = $query->orderBy('orders.is_updated_date', 'desc');
        /* } */
        $query = $query->groupBy('orders.id');
        $records = $query->paginate(5);
//                $records = $query->toSql();
//                pr($records);
//                die;
        $records = $records->toArray();

        $hashids = new Hashids();
        $order_options = $this->getOrderOption();
        $vector_order_options = $this->getVectorOrderOption();
        $recordsData = [];
        $order_id = '';
        $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();

        $dueAmount = 0;
        foreach ($records['data'] as $key => $val) {
            $dueAmount = number_format((($val['d_total_price'] + $val['d_additional_cost'] + (($val['is_sewout'] == 1 && $val['customer']['e_allow_monthly_payment'] == '1' && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0) - $val['d_discount_amount'])) - $val['payment_price'], 2, '.', ',');
            $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $val['v_application'])->where('e_status', '1')->first();
            $app_sewout_price = 0;
            if ($priceSetting) {
                $sewout_price = array();
                if ($priceSetting['sewout_price'] != '') {
                    $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                    if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
                        $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
                    }
                }

                $app_sewout_price = !empty($sewout_price) ? 1 : 0;
            } else {
                $app_sewout_price = 0;
            }

            $paymentReceived = 0;
            $user = auth()->guard('web')->user();
            if ($user->e_allow_monthly_payment == 1) {
                $transaction = orderTransactions::where('customer_id', $user->id)->whereRaw('json_contains(monthly_order_id, \'["' . $val['v_order_id'] . '"]\')')->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();
                if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                    $todayDate = date("Y-m-d");
//                                                                                                                                                                            $days = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : DEFAULT_LIMIT;
//                                                                                                                                                                            $nextPaymentDate = date("Y-m-d", strtotime("+" . $days . " days", strtotime($user->next_payment_date)));
                    $date = "Y-m-" . DEFAULT_LIMIT;
                    $nextPaymentDate = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : date($date, strtotime('+1 month'));
                    if ($todayDate >= $nextPaymentDate) {
                        $paymentReceived = 1;
                    }
                }
            }
            $orderDetail = [];
            if (isset($val['design_order_detail']) && $val['design_order_detail'] != '') {
                $orderDetail = json_decode($val['design_order_detail']);
                if (json_last_error() !== 0) {
                    $orderDetail[] = $val['design_order_detail'];
                }
            }
            $index = 0;
            $upload_class = 'hide';
            if ($val['is_updated'] == 1) {
                $upload_class = '';
            }
            $href = '';
            if ($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') {
                $href .= SITE_URL . 'order/' . $hashids->encode($val['v_order_id']);
            } else if ($val['e_request_type'] == 'Get A Quote') {
                $href .= SITE_URL . 'quotation/' . $hashids->encode($val['v_order_id']);
            }
            $recordsData[$key][$index++] = '<span class="row-type"><span class="upload-dashboard-alert badge-danger ' . $upload_class . '" id="upload_noti_alert_' . $hashids->encode($val['v_order_id']) . '"></span><a class="dashboard_order_number" href="' . $href . '" data-id="' . $hashids->encode($val['v_order_id']) . '">' . $val['v_order_id'] . '</a></span>';
            $designimg = "";
            $downloadimg = "";
            $Sample_file = "";
            $imageExtensions = ['jpg', 'jpeg', 'gif', 'png'];
            $design_bg_class = '';
            if ($val['change_design_bg_status'] == 1) {
                $design_bg_class = 'sample-image-bg-changed';
            }
            if ($val['is_cart_order'] == '1') {
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) {
                    $v_image = [];
                    if (isset($orderDetail['0']->design) && $orderDetail['0']->design != '') {
                        $v_image = json_decode($orderDetail['0']->design);
                        if (json_last_error() !== 0) {
                            $v_image[] = $orderDetail['0']->design;
                        }
                    }

                    if (isset($v_image) && !empty($v_image)):
                        if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $v_image['0'])):
                            $file_ext = strtolower(pathinfo($v_image['0'], PATHINFO_EXTENSION));
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($v_image['0'], 'design');
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])):
                                $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"><img id="image0" src="' . $generate_url . '" width="50px"/></a>';
                            else:
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                            endif;
                        endif;
                    endif;
                }
            } else {
                $designs = [];
                $convert_designs = [];
                $resize_designs = [];

                $temp_file = [];
                $temp_name = [];
                $sample_files = [];
                $sample_files_status = [];
                if (isset($val['orders_sample_file']) && $val['orders_sample_file'] != '') {
                    foreach ($val['orders_sample_file'] as $key1 => $order_file) {
                        if (isset($order_file['v_designer_sample_file']) && $order_file['v_designer_sample_file'] != '') {
                            $sample_files_status = json_decode($order_file['v_designer_sample_file_status']);
                            $temp_file = json_decode($order_file['v_designer_sample_file']);
                            if (json_last_error() !== 0) {
                                $temp_file[] = $order_file['v_designer_sample_file'];
                                $sample_files_status[] = $order_file['v_designer_sample_file_status'];
                            }
                            foreach ($temp_file as $key2 => $value) {
                                if ($sample_files_status[$key2] == "1") {
                                    $sample_files[] = $value;
                                }
                            }
                        }
                    }
                }
                if (isset($sample_files) && empty($sample_files)) {
                    if ($val['v_design'] !== null && ($val['v_design'] != '')) {
                        $designs = json_decode($val['v_design']);
                        $resize_designs = json_decode($val['v_resize_design_file']);
                        $convert_designs = json_decode($val['v_design_converted_file']);
                        if (json_last_error() !== 0) {
                            $designs[] = $val['v_design'];
                            $resize_designs[] = $val['v_resize_design_file'];
                            $convert_designs[] = $val['v_design_converted_file'];
                        }
                    }
                }

                if (intval($val['v_order_id']) > LAST_ORDER) {
                    if (isset($designs) && !empty($designs)) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $designs['0'])) {
                            //$generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);

                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                if (empty($resize_designs)) {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                                } else {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                                }
                            } else {
                                if ($val['v_design_converted_file'] != '') {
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
                            //$generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                            if (in_array($file_ext, $imageExtensions)) {
                                $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"> 
                                <img id="image0" src="' . $generate_url . '" width="50px"/>
                            </a>';
                            } else {
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                            }
                        }
                    } else if (isset($sample_files) && !empty($sample_files)) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $sample_files['0'])) {
                            $file_ext = strtolower(pathinfo($sample_files['0'], PATHINFO_EXTENSION));
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sample_files['0']);
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"> 
                                <img id="image0" src="' . $generate_url . '" width="50px" class="' . $design_bg_class . '"/>
                            </a>';
                            } else {
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px" class="' . $design_bg_class . '"/>';
                            }
                        }
                    } else {
                        $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                    }
                } else {
                    if (isset($designs) && !empty($designs)) {
                        if (Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0']) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $designs['0'])) {
                            //$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0'];
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0'], 'exists');
                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                            //$extension = end($explodeImage);
                            if ($val['v_order_id'] > LAST_OLD_ORDER) {
                                if (in_array($file_ext, $imageExtensions)) {
                                    $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"> 
                                                                          <img id="image0" src="' . $generate_url . '" width="50px" />
                                                                          </a>';
                                } else {
                                    $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                                }
                            } else {
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                            }
                        } else {
                            $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                        }
                    } else if (isset($sample_files) && !empty($sample_files)) {
                        $Sample_file = str_replace('sample_image_files/', '', $sample_files[0]);
                        if (Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Sample_file)) {
                            $file_ext = strtolower(pathinfo($Sample_file, PATHINFO_EXTENSION));
                            //$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $sample_files['0'];

                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file, 'sample_exists');
                            if ($val['v_order_id'] > LAST_OLD_ORDER) {
                                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                    $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"><img id="image0" src="' . $generate_url . '" width="50px" class="' . $design_bg_class . '"/>
                                                                      </a>';
                                } else {
                                    $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px" class="' . $design_bg_class . '"/>';
                                }
                            } else {
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px" class="' . $design_bg_class . '"/>';
                            }
                        } else {
                            $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px" class="' . $design_bg_class . '"/>';
                        }
                    } else {
                        $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px" />';
                    }
                }
            }
            $recordsData[$key][$index++] = $designimg;
            $name = '';
            if ($val['is_cart_order'] == '1') :
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) :
                    $name = count($orderDetail) > 1 ? MULTIPLE_DESIGNS : $orderDetail[0]->design_name;
                endif;
            else:
                $name = $val['v_design_name'];
            endif;
            $recordsData[$key][$index++] = $name;
            $status = '';
            if ($val['is_delete'] == 1) {
                if ($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') {
                    $status .= '<span class="status new-order light-red">Order canceled</span>';
                } else if ($val['e_request_type'] == 'Get A Quote') {
                    $status .= '<span class="status new-order light-red">Quote canceled</span>';
                }
            } else {
                if ($val['is_on_hold'] == '1') {
                    $status .= '<span class="status new-order light-red">Hold</span>';
                } else {
                    if ($val['i_order_status_id'] == 1) {
                        if ($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') {
                            $status .= '<span class="status new-order light-blue">New order</span>';
                        } else if ($val['e_request_type'] == 'Get A Quote') {
                            $status .= '<span class="status new-order light-blue">Quote requested</span>';
                        }
                    } elseif ($val['i_order_status_id'] == 2 || $val['i_order_status_id'] == 3 || $val['i_order_status_id'] == 4 || $val['i_order_status_id'] == 5 || $val['i_order_status_id'] == 8 || $val['i_order_status_id'] == 10) {
                        if ($val['d_reopen_date'] != null && $val['reopen_remark'] != '') {
                            if ($val['i_order_status_id'] == 5 || $val['i_order_status_id'] == 8) {
                                $status .= '<span class="status in-process light-yellow">Edit in-process</span>';
                            } else {
                                $status .= '<span class="status in-process light-yellow">Edit requested</span>';
                            }
                        } else {
                            if ($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') {
                                $status .= '<span class="status in-process light-yellow">In-process</span>';
                            } else if ($val['e_request_type'] == 'Get A Quote') {
                                $status .= '<span class="status in-process light-violet" style="line-height: 19px;">Quote received</span>';
                            }
                        }
                    } elseif ($val['i_order_status_id'] == 6) {
                        if ($val['is_admin_cancelled_reopen'] == 1) {
                            $status .= '<span class="status cancelled light-red">Edit request canceled</span>';
                        } else {
                            $status .= '<span class="status ready light-green">Ready</span>';
                        }
                    } elseif ($val['i_order_status_id'] == 7) {
                        if ($val['is_admin_cancelled_reopen'] == 1) {
                            $status .= '<span class="status cancelled light-red">Edit request canceled</span>';
                        } else {
                            if ($val['is_paid_order_reopend'] == 1) {
                                $status .= '<span class="status paid light-shadow">Paid</span><br><span class="status in-process light-yellow">Edit requested</span>';
                            } elseif ($val['is_paid_order_reopend'] == 2 || $val['is_paid_order_reopend'] == 3) {
                                $status .= '<span class="status paid light-shadow">Paid</span><br><span class="status in-process light-yellow">Edit in-process</span>';
                            } elseif ($val['is_paid_order_reopend'] == 0) {
                                $status .= '<span class="status paid light-shadow">Paid</span>';
                            }
                        }
                    }
                }
            }
            $recordsData[$key][$index++] = $status;
            $v_order_id = $hashids->encode($val['v_order_id']);

            if ($val['is_cart_order'] == '1') {
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) {
                    if (count($orderDetail) == 1):
                        $digitizedFile = [];
                        $digitizedFileName = [];
                        $designOrder = getDesignRecord($orderDetail['0']->design_id);
                        if (isset($designOrder) && !empty($designOrder)) {
                            $designFile = json_decode($designOrder->digitized_file);
                            $designFileName = json_decode($designOrder->digitized_file_name);
                            $designStatus = json_decode($designOrder->digitized_file_status);
                            if (json_last_error() !== 0) {
                                $designFile[] = $designOrder->digitized_file;
                                $designFileName[] = $designOrder->digitized_file_name;
                                $designStatus[] = $designOrder->digitized_file_status;
                            }
                        }

                        if (isset($designFile) && !empty($designFile)) {
                            foreach ($designFile as $key5 => $value) {
                                if ($designStatus[$key5] == '1') {
                                    $digitizedFile[] = $value;
                                    $digitizedFileName[] = $designFileName[$key5];
                                }
                            }
                        }
                    endif;
                    if (isset($digitizedFile) && !empty($digitizedFile)):
                        if (count($digitizedFile) == 1):
                            if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $digitizedFile[0])):
                                $file_ext = strtolower(pathinfo($digitizedFile[0], PATHINFO_EXTENSION));
                                $filename = $digitizedFileName[0];
                                $download_url = SITE_URL . 'get-design-image/' . $digitizedFile[0] . '/' . $filename . '/' . $val['v_order_id'];
                                $downloadimg .= '<a href="' . $download_url . '" download="' . $download_url . ' " class="action-detail download_update_file" data-id="' . $hashids->encode($val['v_order_id']) . '">Download</a>';
                            endif;
                        else:
                            $downloadimg .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                        endif;
                    endif;
                }
            } else {
                $temp_file = [];
                $temp_name = [];
                $temp_time = [];
                $Designer_files = [];
                $Designer_file_Names = [];
                $designer_file_Status = [];
                $designer_file_time = array();
                if (isset($val['order_design_file']) && $val['order_design_file'] != '') {
                    foreach ($val['order_design_file'] as $key1 => $order_file) {
                        if (isset($order_file['v_designer_file']) && $order_file['v_designer_file'] != '') {
                            $designer_file_Status = json_decode($order_file['v_designer_file_status']);
                            $temp_name = json_decode($order_file['v_designer_file_name']);
                            $temp_file = json_decode($order_file['v_designer_file']);
                            $temp_time = json_decode($order_file['v_designer_file_time']);
                            if (json_last_error() !== 0) {
                                $temp_file[] = $order_file['v_designer_file'];
                                $temp_name[] = $order_file['v_designer_file_name'];
                                $designer_file_Status[] = $order_file['v_designer_file_status'];
                                $designer_file_time[] = ($order_file['v_designer_file_time'] != '') ? $this->time_elapsed_string_user($order_file['v_designer_file_time']) : $this->time_elapsed_string_user($order_file['created_at']);
                            }
                            foreach ($temp_file as $key3 => $value) {
                                if ($designer_file_Status[$key3] == "1") {
                                    $Designer_files[] = $value;
                                    $Designer_file_Names[] = $temp_name[$key3];
                                    $designer_file_time[] = ($order_file['v_designer_file_time'] != '' && isset($temp_time[$key3])) ? $this->time_elapsed_string_user($temp_time[$key3]) : $this->time_elapsed_string_user($order_file['created_at']);
                                }
                            }
                        }
                    }
                }
                if (isset($Designer_files) && !empty($Designer_files)) {
                    if (intval($val['v_order_id']) > LAST_ORDER) {
                        if (count($Designer_files) == 1) {
                            if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_files[0])) {
                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_files[0];
                                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                $downloadimg .= '<a href="' . $download_url . '" download="' . $download_url . ' " class="action-detail download_update_file" data-id="' . $hashids->encode($val['v_order_id']) . '">Download</a>';
                            }
                        } else {
                            $downloadimg .= ' <button class="dropdown-toggle zip-btn action-detail order-download-button" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Download
                            </button><div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">';
                            foreach ($Designer_files as $index3 => $Designer_file) {
                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
                                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_file)) {
                                    $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                                    if ($file_size >= 1048576) {
                                        $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                    } else {
                                        $file_size = number_format($file_size / 1024, 2) . ' KB';
                                    }
//                                                                                                                                                                                            $downloadimg .= '<a class="dropdown-item download_update_file" href="' . $download_url . '" download="' . $download_url . '" data-id="' . $hashids->encode($val['v_order_id']) . '">' . ($index3 + 1) . '. ' . $Designer_file_Names[$index3] . '(' . $file_size . ')</a>';
                                    $downloadimg .= '<a class="dropdown-item download_update_file" href="' . $download_url . '" download="' . $download_url . '" data-id="' . $hashids->encode($val['v_order_id']) . '">' . ($index3 + 1) . '. ' . $Designer_file_Names[$index3] . '<span class="designer_file_time ml-auto"> ' . $designer_file_time[$index3] . '</span></a>';
                                }
                            }
                            $downloadimg .= '</div>';
                        }
                    } else {
                        if (count($Designer_files) == 1) {
                            $Designer_file = str_replace('designer_files/', '', $Designer_files[0]);
                            $str = explode("/", $Designer_file);
                            if (count($str) > 1) {
                                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_files[0])) {
                                    $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_files[0];
                                    $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                    $downloadimg .= '<a href="' . $download_url . '" download="' . $download_url . ' " class="action-detail download_update_file" data-id="' . $hashids->encode($val['v_order_id']) . '">Download</a>';
                                }
                            } else {
                                if (Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file)) {
                                    $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_files[0];
                                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[0];

                                    $downloadimg .= '<a href="' . $download_url . '" download="' . $download_url . ' " class="action-detail download_update_file" data-id="' . $hashids->encode($val['v_order_id']) . '">Download</a>';
                                }
                            }
                        } else {
                            $downloadimg .= ' <button class="dropdown-toggle zip-btn action-detail order-download-button" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Download</button><div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">';
                            foreach ($Designer_files as $index3 => $Designer_file) {
                                $str = explode("/", $Designer_file);
                                if (count($str) > 2) {
                                    $Designer_file = $Designer_file;
                                } else {
                                    $Designer_file = str_replace('designer_files/', '', $Designer_file);
                                }

                                if (Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_file)) {
                                    if (count($str) > 2) {
                                        $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                                        $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                    } else {
                                        $file_size = Storage::disk('s3')->size(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file);
                                        $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                    }
                                    if ($file_size >= 1048576) {
                                        $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                    } else {
                                        $file_size = number_format($file_size / 1024, 2) . ' KB';
                                    }
                                    $downloadimg .= '<a class="dropdown-item download_update_file" href="' . $download_url . '" download="' . $download_url . '" data-id="' . $hashids->encode($val['v_order_id']) . '">' . ($index3 + 1) . '. ' . $Designer_file_Names[$index3] . '(' . $file_size . ')</a>';
                                }
                            }
                            $downloadimg .= '</div>';
                        }
                    }
                }
            }
            $action = '<td class="text-center">';
            if ($val['is_cart_order'] == '1') {
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) {
                    if (count($orderDetail) == 1):
                        $action .= $downloadimg;
                    else:
                        $action .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                    endif;
                }
            } else {
                if (intval($val['v_order_id']) > LAST_OLD_ORDER) {
                    if ($val['is_delete'] == 1) {
                        $action .= '<a href="' . SITE_URL . 'order/restore/' . $v_order_id . '" class="action-detail">Reinstate</a>';
                    } else {
                        if ($val['i_order_status_id'] == 1) {
                            if ($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') {
                                $action .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                            } else if ($val['e_request_type'] == 'Get A Quote') {

                                if ($customer['is_sewout'] == '0' || $app_sewout_price == 0) {
                                    $action .= '<a href="' . SITE_URL . 'quote-generate-as-order/' . $hashids->encode($val['v_order_id']) . '" class="action-detail">Convert to Order</a>';
                                } else {
                                    $action .= '<input type="hidden" class="form-check-input-styled-primary sewout_paid" name="sewout_paid" /><a href="javascript: void(0);" payment-url="' . SITE_URL . 'order/payment-method/' . $hashids->encode($val['order_id']) . '" data-id="' . $hashids->encode($val['order_id']) . '" data-href="' . SITE_URL . 'quote-generate-as-order/' . $hashids->encode($val['v_order_id']) . '" class="action-detail generate_as_order my_quote_convert" data-requestType="' . $val['request_type'] . '" payment-amt="' . $val['sewout_price'] . '">Convert to Order</a>';
                                }
                            }
                        } elseif ($val['i_order_status_id'] == 2 || $val['i_order_status_id'] == 3 || $val['i_order_status_id'] == 4 || $val['i_order_status_id'] == 5 || $val['i_order_status_id'] == 8 || $val['i_order_status_id'] == 10) {

                            if ($val['d_reopen_date'] != null && $val['reopen_remark'] != '') {
                                if ($val['i_order_status_id'] == 5 || $val['i_order_status_id'] == 8) {
                                    $action .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                                } else {
                                    $action .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                                }
                            } else {
                                if ($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') {
                                    $action .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                                } else if ($val['e_request_type'] == 'Get A Quote') {

                                    if ($val['i_order_status_id'] == '5') {
                                        $action .= '<a data-id="' . $hashids->encode($val['v_order_id']) . '" data-toggle="modal" href="#" data-target="#updated_quote_details" class="action-detail show_updated_quote">View Quote</a>';
                                    } else {
                                        if ($customer['is_sewout'] == '0' || $app_sewout_price == 0) {
                                            $action .= '<a href="' . SITE_URL . 'quote-generate-as-order/' . $hashids->encode($val['v_order_id']) . '" class="action-detail">Convert to Order</a>';
                                        } else {
                                            $action .= '<input type="hidden" class="form-check-input-styled-primary sewout_paid" name="sewout_paid" /><a href="javascript: void(0);" payment-url="' . SITE_URL . 'order/payment-method/' . $hashids->encode($val['order_id']) . '" data-id="' . $hashids->encode($val['order_id']) . '" data-href="' . SITE_URL . 'quote-generate-as-order/' . $hashids->encode($val['v_order_id']) . '" class="action-detail generate_as_order my_quote_convert" data-requestType="' . $val['request_type'] . '" payment-amt="' . $val['sewout_price'] . '">Convert to Order</a>';
                                        }
                                    }
                                }
                            }
//                                                                                                                                                                                } elseif ($val['e_request_type'] == 'Place Order' && ((($val['i_order_status_id'] == '6' && ($val['customer']['e_allow_monthly_payment'] == '0' || ($val['e_upfront_payment'] == '1' || $val['is_add_in_billing'] == '0'))) && $val['e_allow_without_payment'] == '0'))) {
                        } elseif ((($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') && ((($val['i_order_status_id'] == '6' && ($val['customer']['e_allow_monthly_payment'] == '0' || ($val['e_upfront_payment'] == '1' || $val['is_add_in_billing'] == '0')))))) || ($dueAmount > 0 && ($val['i_order_status_id'] == '7' || ($val['i_order_status_id'] == '6' && ($val['e_allow_without_payment'] == '1' || ($val['customer']['e_allow_monthly_payment'] == '1' && $val['is_add_in_billing'] == '1')))))) {
                            if ($val['e_allow_without_payment'] == '1' || ($val['customer']['e_allow_monthly_payment'] == '1' && $val['is_add_in_billing'] == '1')) {
                                $action .= $downloadimg;
                            } else {
                                if ($val['is_admin_cancelled_reopen'] == 1) {
                                    $action .= '<a href="' . SITE_URL . 'order/payment-method/' . $hashids->encode($val['v_order_id']) . '"  data-toggle="modal" id="pay_now_' . $hashids->encode($val['v_order_id']) . '" class="action-detail pay-now">Pay now</a>';
                                } else {
                                    $action .= '<a href="' . SITE_URL . 'order/payment-method/' . $hashids->encode($val['v_order_id']) . '"  data-toggle="modal" id="pay_now_' . $hashids->encode($val['v_order_id']) . '" class="action-detail pay-now">Pay now</a>';
                                }
                            }
                        } elseif (($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') && ($dueAmount <= 0 || ($record->customer->e_allow_monthly_payment == '1' && $record->is_add_in_billing == '1')) && ((($val['i_order_status_id'] == '7') || ($val['i_order_status_id'] == '6' && ($val['e_allow_without_payment'] == '1' || ($val['customer']['e_allow_monthly_payment'] == '1' && $val['is_add_in_billing'] == '1')))) && $paymentReceived == 0) && $val['e_upfront_payment'] == '0') {
                            if ($val['is_admin_cancelled_reopen'] == 1) {
                                $action .= $downloadimg;
                            } else {
                                if ($val['is_paid_order_reopend'] == 1) {
                                    $action .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                                } elseif ($val['is_paid_order_reopend'] == 2 || $val['is_paid_order_reopend'] == 3) {
                                    $action .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                                } elseif ($val['is_paid_order_reopend'] == 0) {
                                    $action .= $downloadimg;
                                }
                            }
                        } else {
                            if ($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') {
                                $action .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                            } else if ($val['e_request_type'] == 'Get A Quote') {
                                $action .= '<a href="' . SITE_URL . 'quotation/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class="action-detail">Quote details</a>';
                            }
                        }
                    }
                } else {
                    if ($downloadimg != '') {
                        $action .= $downloadimg;
                    } else {
                        if ($val['e_request_type'] == 'Place Order' || $val['e_request_type'] == 'Place Complete Order') {
                            $action .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                        } else if ($val['e_request_type'] == 'Get A Quote') {
                            $action .= '<a href="' . SITE_URL . 'quotation/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class="action-detail">Quote details</a>';
                        }
                    }
                }
            }
            // if ($val['i_order_status_id'] == 6 || ($val['i_order_status_id'] == 7 && $val['is_paid_order_reopend'] == 0 )):
            //     $action .= '<span class="display_designs" id="display_designs_' . $val['v_order_id'] . '" data-id="' . $v_order_id . '"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="15.5" viewBox="0 0 17 15.5"><path id="Path_264" data-name="Path 264" d="M18.19,11.049a4.926,4.926,0,0,0-6.095.337,4.708,4.708,0,0,0-.946,5.922H2.81A.8.8,0,0,1,2,16.513V3.795A.8.8,0,0,1,2.81,3h6L10.43,4.59h6.951a.8.8,0,0,1,.81.795v5.664Zm-1.619,3.079H19v1.59H16.571V18.5l-4.048-3.577,4.048-3.577Z" transform="translate(-2 -3)" fill="#637483"/></svg></span>';
            // else:
            //     $action .= '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path d="M12.414 5H21a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h7.414l2 2zM4 7v12h16V7H4z"/></svg>';
            // endif;
            $action .= '</td>';
            $recordsData[$key][$index++] = $action;

            $chat_icon = '';
            if ($val['update_order'] == 'New message') {
                $chat_icon .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" class="btn btn-secondary-light chatButton mb-0 dashboard_chat_button" type="button" data-id="' . $val['v_order_id'] . '">' .
                        '<svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">' .
                        '<path d="M7.33335 0.5H10.6667C12.4348 0.5 14.1305 1.20238 15.3807 2.45262C16.631 3.70286 17.3334 5.39856 17.3334 7.16667C17.3334 8.93478 16.631 10.6305 15.3807 11.8807C14.1305 13.131 12.4348 13.8333 10.6667 13.8333V16.75C6.50002 15.0833 0.666687 12.5833 0.666687 7.16667C0.666687 5.39856 1.36907 3.70286 2.61931 2.45262C3.86955 1.20238 5.56524 0.5 7.33335 0.5ZM9.00002 12.1667H10.6667C11.3233 12.1667 11.9735 12.0373 12.5801 11.7861C13.1867 11.5348 13.7379 11.1665 14.2022 10.7022C14.6665 10.2379 15.0348 9.68671 15.2861 9.08008C15.5374 8.47346 15.6667 7.82328 15.6667 7.16667C15.6667 6.51006 15.5374 5.85988 15.2861 5.25325C15.0348 4.64662 14.6665 4.09543 14.2022 3.63113C13.7379 3.16684 13.1867 2.79854 12.5801 2.54727C11.9735 2.296 11.3233 2.16667 10.6667 2.16667H7.33335C6.00727 2.16667 4.7355 2.69345 3.79782 3.63113C2.86014 4.56881 2.33335 5.84058 2.33335 7.16667C2.33335 10.175 4.38502 12.1383 9.00002 14.2333V12.1667Z" fill="#3E3F3F"/>' .
                        '</svg>' .
                        '<span class="chat-noti-alert ' . (isset($val['order_comments_record']) && !empty($val['order_comments_record']) ? '' : 'hide') . '"></span>' .
                        '</a>';
            }

            $recordsData[$key][$index++] = '<td>' . $val['update_order'] . ' ' . $chat_icon . '</td>';
        }
        $return_data['data'] = $recordsData;
        $return_data['recordsTotal'] = $records['total'];
        $return_data['recordsFiltered'] = $records['total'];
        return $return_data;
    }

    public function invoiceIndividualDetails($order_id, $download = '') {
        $hashids = new Hashids();
        $id = $hashids->decode($order_id);
        if (!empty($id)) {
            $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();
            $order_id = $hashids->decode($order_id)[0];
            $record = Orders::with(['customer', 'order_detail', 'order_payment_transaction', 'order_refund_transaction'])->where('v_order_id', $order_id)->first();
            $payment = [];
            if ($record['order_payment_transaction'] != '') {
                require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
                /* if (env('PAYMENT_MODE') == 'sandbox') {
                  $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
                  } else {
                  $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
                  } */
                $secretKey = getStripeKey('secret');
                \Stripe\Stripe::setApiKey($secretKey);
                $paidAmount = 0;
                foreach ($record['order_payment_transaction'] as $key => $value) {

                    $paidAmount += $value->v_transaction_amount;
                    if (strtolower($value['e_payment_method']) == 'stripe') {
                        $payment[] = \Stripe\PaymentMethod::retrieve($value['payment_method_id']);
                    } else {
                        $payment[] = $value;
                    }
                }
            }

            if ($download != '') {
                view()->share(['meta_title' => 'Invoice Individual Details', 'download' => $download, 'request_for' => 'Invoice Individual Details', 'record' => $record, 'payment' => $payment, 'paidAmount' => $paidAmount, 'order_id' => $hashids->encode($record['v_order_id'])]);
                $pdf = PDF::loadView('invoice', [$record, $payment, $paidAmount, $hashids->encode($record['v_order_id']), $download]);
                //return $pdf->stream();  // view pdf
                ob_end_clean();
                return $pdf->download($record['v_invoice_id'] . '.pdf'); //download pdf
            } else {
                return view('invoice-individual-details', ['meta_title' => 'Invoice Individual Details', 'request_for' => 'Invoice Individual Details', 'record' => $record, 'payment' => $payment, 'paidAmount' => $paidAmount, 'order_id' => $hashids->encode($record['v_order_id'])]);
            }
        } else {
            return redirect('orders');
        }
    }

    public function newOrderDetails() {
        $order_option = $this->getOrderOption();
        $Data = $this->getEnableApplicationId('Embroidery');
        $enableApplicationId = $Data['enableApplicationId'];
        $priceSettings = $Data['priceSettings'];
        return view('new-order-details', ['meta_title' => 'Order Details', 'order_option' => $order_option, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'request_for' => 'Order Details']);
    }

    public function newPlaceOrder() {
        $order_option = $this->getOrderOption();
        $Data = $this->getEnableApplicationId('Embroidery');
        $enableApplicationId = $Data['enableApplicationId'];
        $priceSettings = $Data['priceSettings'];
        return view('new-place-order-radio', ['meta_title' => 'Place Order', 'order_option' => $order_option, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'request_for' => 'Place Order']);
    }

    public function saveCardsAccount() {
        $order_option = $this->getOrderOption();
        $Data = $this->getEnableApplicationId('Embroidery');
        $enableApplicationId = $Data['enableApplicationId'];
        $priceSettings = $Data['priceSettings'];
        $user = auth()->guard('web')->user();
        $hashids = new Hashids();
        $cards = SavedCard::where(['i_customer_id' => $user->id])->select('id', 'v_stripe_card_id')->orderBy('id', 'desc')->get()->toArray();
        $customer = Customers::where(['id' => $user->id])->select('stripe_customer_id')->first();
        $customer_auto = Customers::where(['id' => $user->id])->first();
        $PMCards = [];
        if (isset($cards) && !empty($cards)) {
//            foreach ($user->saved_card as $key => $cards):
//                $user->saved_card[$key]['card_id'] = $hashids->encode($cards->id);
//            endforeach;

            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

            /* if (env('PAYMENT_MODE') == 'sandbox') {
              $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
              } else {
              $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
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
                        $PMCards[$key]['payment_id'] = $PaymentMethod->id;
                        $PMCards[$key]['last4'] = $PaymentMethod->card->last4;
                        $PMCards[$key]['brand'] = $PaymentMethod->card->brand;
                        $PMCards[$key]['i_card_exp_month'] = $PaymentMethod->card->exp_month;
                        $PMCards[$key]['i_card_exp_year'] = $PaymentMethod->card->exp_year;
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
        return view('authenticate.save-cards-account', ['meta_title' => 'Save cards', 'user' => $user, 'request_for' => 'Save cards', 'cards' => $cards, 'PMCards' => $PMCards, 'monthly_payment_card_id' => $customer_auto->monthly_payment_card_id]);
    }

    public function changePassword() {
        $user = auth()->guard('web')->user();
        $user = Customers::where('id', $user->id)->first();
        return view('authenticate.change-password', ['meta_title' => 'Change password', 'request_for' => 'Change Password', 'user' => $user]);
    }

    public function orderReportsAccount(Request $request, $invoice_id = '') {
        if ($invoice_id != '') {
            $report = OrderReport::where('invoice_id', $invoice_id)->first();
            $report_detail = $this->invoiceGroupDetails($report, $invoice_id);
            $customer = auth()->guard('web')->user();
            $order_option = $this->getOrderOption();
            view()->share(['meta_title' => 'Invoice Group Details', 'request_for' => 'Invoice Group Details', 'record' => $report_detail['record'], 'report' => $report, "customer" => auth()->guard('web')->user(), 'paidAmount' => $report_detail['paidAmount'], 'payment' => $report_detail['payment'], 'order_option' => $order_option]);
            $pdf = PDF::loadView('group-invoice', [$report_detail['record'], $report_detail['payment'], $report_detail['paidAmount'], $customer, $report, $order_option]);
            //return $pdf->stream();
            ob_end_clean();
            return $pdf->download($report->invoice_id . '.pdf');
        } else {
            if ($request->isMethod('post')) {
                $data = $request->all();
                $all = 0;
                if (isset($data['all']) && $data['all'] == '1') {
                    $all = 1;
                    $data['quote_requested'] = 1;
                    $data['quote_received'] = 1;
                    $data['new_order'] = 1;
                    $data['order_cancelled'] = 1;
                    $data['order_in_process'] = 1;
                    $data['ready'] = 1;
                    $data['request_edit'] = 1;
                    $data['request_edit_cancelled'] = 1;
                    $data['paid'] = 1;
                }
                $where = [];
                $where = [
                    'start_date' => date('Y-m-d', strtotime($data['start_date'])),
                    'end_date' => date('Y-m-d', strtotime($data['end_date'])),
                    'digitizing' => (isset($data['digitizing']) && $data['digitizing'] != '') ? $data['digitizing'] : 0,
                    'vector_art' => (isset($data['vector_art']) && $data['vector_art'] != '') ? $data['vector_art'] : 0,
                    'quote_requested' => (isset($data['quote_requested']) && $data['quote_requested'] != '') ? $data['quote_requested'] : 0,
                    'quote_received' => (isset($data['quote_received']) && $data['quote_received'] != '') ? $data['quote_received'] : 0,
                    'new_order' => (isset($data['new_order']) && $data['new_order'] != '') ? $data['new_order'] : 0,
                    'order_cancelled' => (isset($data['order_cancelled']) && $data['order_cancelled'] != '') ? $data['order_cancelled'] : 0,
                    'order_in_process' => (isset($data['order_in_process']) && $data['order_in_process'] != '') ? $data['order_in_process'] : 0,
                    'ready' => (isset($data['ready']) && $data['ready'] != '') ? $data['ready'] : 0,
                    'request_edit' => (isset($data['request_edit']) && $data['request_edit'] != '') ? $data['request_edit'] : 0,
                    'paid' => (isset($data['paid']) && $data['paid'] != '') ? $data['paid'] : 0,
                    'request_edit_cancelled' => (isset($data['request_edit_cancelled']) && $data['request_edit_cancelled'] != '') ? $data['request_edit_cancelled'] : 0,
                ];
                $report = OrderReport::where($where)->first();
                $order_option = $this->getOrderOption();
                if (!empty($report)) {
                    $report_detail = $this->invoiceGroupDetails($report);
                    return view('invoice-group-details', ['meta_title' => 'Invoice Group Details', 'request_for' => 'Invoice Group Details', 'record' => $report_detail['record'], 'report' => $report, "customer" => auth()->guard('web')->user(), 'paidAmount' => $report_detail['paidAmount'], 'payment' => $report_detail['payment'], 'order_option' => $order_option]);
                } else {
                    $report_data = OrderReport::where('v_cust_id', auth()->guard('web')->user()->id)->orderBy('id', 'desc')->first();
                    $report = new OrderReport;
                    if (!empty($report_data)) {
                        $report->invoice_id = 'INV-' . (str_pad((str_replace('INV-', '', $report_data['invoice_id'])) + 1, 6, "0", STR_PAD_LEFT));
                    } else {
                        $report->invoice_id = 'INV-' . str_replace('PM', '', auth()->guard('web')->user()->v_cust_id) . '1';
                    }

                    $report->v_cust_id = auth()->guard('web')->user()->id;
                    $report->start_date = date('Y-m-d', strtotime(trim($data['start_date'])));
                    $report->end_date = date('Y-m-d', strtotime(trim($data['end_date'])));
                    $report->digitizing = (isset($data['digitizing']) && $data['digitizing'] != '') ? $data['digitizing'] : 0;
                    $report->vector_art = (isset($data['vector_art']) && $data['vector_art'] != '') ? $data['vector_art'] : 0;
                    $report->quote_requested = (isset($data['quote_requested']) && $data['quote_requested'] != '') ? $data['quote_requested'] : 0;
                    $report->quote_received = (isset($data['quote_received']) && $data['quote_received'] != '') ? $data['quote_received'] : 0;
                    $report->new_order = (isset($data['new_order']) && $data['new_order'] != '') ? $data['new_order'] : 0;
                    $report->order_cancelled = (isset($data['order_cancelled']) && $data['order_cancelled'] != '') ? $data['order_cancelled'] : 0;
                    $report->order_in_process = (isset($data['order_in_process']) && $data['order_in_process'] != '') ? $data['order_in_process'] : 0;
                    $report->ready = (isset($data['ready']) && $data['ready'] != '') ? $data['ready'] : 0;
                    $report->request_edit = (isset($data['request_edit']) && $data['request_edit'] != '') ? $data['request_edit'] : 0;
                    $report->request_edit_cancelled = (isset($data['request_edit_cancelled']) && $data['request_edit_cancelled'] != '') ? $data['request_edit_cancelled'] : 0;
                    $report->paid = (isset($data['paid']) && $data['paid'] != '') ? $data['paid'] : 0;

                    $report->invoice_report = (isset($data['invoice_report']) && $data['invoice_report'] != '') ? $data['invoice_report'] : 0;
                    //$report->order_report = (isset($data['order_report']) && $data['order_report'] != '') ? $data['order_report'] : 0;

                    $report->all = $all;
                    $report_detail = $this->invoiceGroupDetails($report);
                    if (count($report_detail['record']) > 0) {
                        $report->v_total_amount = $report_detail['total'];
                        unset($report->all);
                        if ($report->save()) {
                            if (empty($report_detail['record'])) {
                                Session::flash('account_warning_message', 'Sorry, You have no orders.');
                                return redirect()->back();
                            } else {
                                return view('invoice-group-details', ['meta_title' => 'Invoice Group Details', 'request_for' => 'Invoice Group Details', 'record' => $report_detail['record'], 'report' => $report, "customer" => auth()->guard('web')->user(), 'paidAmount' => $report_detail['paidAmount'], 'payment' => $report_detail['payment'], 'order_option' => $order_option]);
                                Session::flash('account_success_message', 'Invoice detail saved.');
                            }
                        } else {
                            Session::flash('account_error_message', 'Please try again later.');
                            return redirect()->back();
                        }
                    } else {
                        Session::flash('account_warning_message', 'Sorry, You have no orders.');
                    }
                }
            }
            return view('authenticate.order-reports-account', ['meta_title' => 'Order reports']);
        }
    }

    public function invoiceGroupDetails($report = '', $download = '') {
        require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));
        /* if (env('PAYMENT_MODE') == 'sandbox') {
          $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
          } else {
          $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
          } */
        $secretKey = getStripeKey('secret');
        \Stripe\Stripe::setApiKey($secretKey);
        $hashids = new Hashids();
        $query = new Orders;
        $status = '';
        $ptype = '';
        $qtype = '';

        $where = '(';
        $start_date = $this->getDefaultTime(str_replace(" 00:00:00", '', $report->start_date) . " 00:00:00");
        $end_date = $this->getDefaultTime(str_replace(" 00:00:00", '', $report->end_date) . " 23:59:59");
        $query = $query->with(['order_detail', 'order_payment_transaction']);
        $query = $query->whereHas('order_detail')->where('i_customer_id', auth()->guard('web')->user()->id);

        $request_type = '';
        if ($report->digitizing == '1') {
            $request_type .= '"Embroidery",';
        }

        if ($report->vector_art == '1') {
            $request_type .= '"Vectors",';
        }

        if (!empty($request_type)) {
            $request_type = rtrim($request_type, ',');
            $where .= "(`request_type` in (" . $request_type . ")) ";
        }

        $e_request_type = '';
        $status = '';
        $status_where = '';
        $or_where = '';
        $date_where = '';
        $orCheck = array();

        if (isset($report->all) && $report->all == "1") {
            $e_request_type .= '"Place Order","Place Complete Order","Get A Quote"';
        }

        if ($report->new_order == '1' || $report->order_cancelled == '1' || $report->order_in_process == '1' || $report->ready == '1' || $report->request_edit == '1' || $report->request_edit_cancelled == '1' || $report->paid == '1') {
            $e_request_type .= '"Place Order",';

            if ($report->new_order == '1') {
                $status .= '"1",';
            }
            if ($report->order_cancelled == '1') {
                $orCheck[] = 'is_delete = "1"';
            }
            if ($report->order_in_process == '1') {
                $status .= '"2","3","4","5","8","10","11","13","14",';
            }
            if ($report->ready == '1') {
                $status .= '"6",';
            }
            if ($report->request_edit == '1') {
                $status .= '"5","7",';
                $orCheck[] = 'd_reopen_date is not null';
            }
            if ($report->request_edit_cancelled == '1') {
                $status .= '"6","7",';
                $orCheck[] = 'is_admin_cancelled_reopen = "1"';
            }
            if ($report->paid == '1') {
                $status .= '"7",';
            }
        }
        if ($report->quote_requested == '1' || $report->quote_received == '1') {
            $e_request_type .= '"Get A Quote",';
            if ($report->quote_requested == '1') {
                $status .= '"1",';
            }
            if ($report->quote_received == '1') {
                $status .= '"5",';
            }
        }

        if (!empty($e_request_type)) {
            $e_request_type = rtrim($e_request_type, ',');
            $where .= " and (`e_request_type` in (" . $e_request_type . ")) ";
        }

        if ($status != '') {
            $status = rtrim($status, ',');
            $where .= " and `i_order_status_id` in (" . $status . ") ";
        }

        if (!empty($orCheck)) {
            $or_where .= 'or (';
            foreach ($orCheck as $key => $value) {
                $or_where .= $value . " or ";
            }
            $or_where = rtrim($or_where, 'or ');
            $or_where .= ')';
            $where .= $or_where;
        }
        $where .= ' )';

        if ($report->start_date != '' || $report->end_date != '') {
            $date_where = ' and `created_at` >= "' . $start_date . '" and `created_at` <= "' . $end_date . '"';
        }
        if ($date_where != '') {
            $where .= $date_where;
        }
        $query = $query->whereRaw($where);
        $query = $query->orderBy('id', 'desc');
        $data = [];
        $data['record'] = $query->get();

        $paidAmount = 0;
        $payment = [];
        $total = 0;
        foreach ($data['record'] as $key => $value) {
            $total = $total + $value['d_total_price'] - $value['d_discount_amount'] + (($value['is_sewout'] == 1) ? $value['sewout_price'] : 0 );
            if (isset($value['order_payment_transaction']) && !empty($value['order_payment_transaction'])) {
                foreach ($value['order_payment_transaction'] as $key => $val) {
                    $paidAmount += $val->v_transaction_amount;
                    if (strtolower($val['e_payment_method']) == 'stripe') {
                        $payment[] = \Stripe\PaymentMethod::retrieve($val['payment_method_id']);
                    } else {
                        $payment[] = $val;
                    }
                }
            }
        }
        $data['total'] = $total;
        $data['paidAmount'] = $paidAmount;
        $data['payment'] = $payment;
        return $data;
    }

    public function paymentDetails(Request $request) {
        $user = auth()->guard('web')->user();
        if ($user->e_allow_monthly_payment == '1') {
            $paymentReceived = 0;
            if ($user->e_allow_monthly_payment == 1) {
                $transaction = orderTransactions::where('customer_id', $user->id)->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();
                if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                    $paymentReceived = 1;
                }
            }

            $customers = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->with(['orders' => function ($q) {
                            $q->with(['order_detail'])->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                        }])->get();

            $orderTotal = 0;
            $totalOrders = 0;
            if (isset($customers) && !empty($customers) && (count($customers) > 0)) {
                foreach ($customers as $key => $value) {
                    if (isset($value->orders) && !empty($value->orders) && (count($value->orders) > 0)) {
                        $totalOrders = count($value->orders);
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

            return view('authenticate.payment-details', ['meta_title' => 'Payment Details', 'request_for' => 'Payment Details', 'paymentReceived' => $paymentReceived, 'totalOrders' => $totalOrders, 'orderTotal' => $orderTotal, 'isPaymentAvailable' => $isPaymentAvailable]);
        } else {
            return redirect('my-account');
        }
    }

    public function anyPaymentInvoiceListAjax(Request $request) {
        $user = auth()->guard('web')->user();
        $hashids = new Hashids();
        $query = new MonthlyPaymentInvoice;
        $query = $query->join('customers', 'customers.id', 'monthly_payment_invoice.customer_id');
        $query = $query->where('customers.id', $user->id);
        $query = $query->select('monthly_payment_invoice.*', 'customers.v_cust_id', 'customers.payment_duration');

        $rec_per_page = REC_PER_PAGE;
        if (isset($data['length'])) {
            if ($data['length'] == '-1') {
                $rec_per_page = '';
            } else {
                $rec_per_page = $data['length'];
            }
        }

        $start = 0;
        if (isset($data['start']) && $data['start'] > 0) {
            $start = $data['start'];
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
            $query = $query->orderBy('monthly_payment_invoice.created_at', 'desc');
        }

        $records = $query->paginate($rec_per_page);
        $arrRecords = $records->toArray();
        $data = array();
        foreach ($arrRecords['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = $val['invoice_no'];
            if ($val['invoice_type'] == 'auto') {
                if ($val['monthly_duration'] == "monthly") {
                    $date = date("M Y", strtotime("-1 months", strtotime($val['payment_date'])));
                } else if ($val['monthly_duration'] == "weekly") {
                    $date = date("m/d/Y", strtotime("-1 week", strtotime($val['payment_date']))) . ' - ' . date("m/d/Y", strtotime($val['payment_date']));
                }
            } else {
                $date = date("m/d/Y", strtotime($val['payment_date']));
            }
            $data[$key][$index++] = $date;
            $data[$key][$index++] = ($val['invoice_type'] == 'auto') ? ucfirst($val['monthly_duration']) : 'Design';
            $data[$key][$index++] = date("m/d/Y", strtotime($val['created_at']));
            $data[$key][$index++] = '$' . $val['amount'];
            $data[$key][$index++] = $val['payment_status'];
            $invoice_generate_url = '';
            if ($val['invoice_type'] == 'auto') {
                if ($val['refund_invoice'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $val['refund_invoice'])) {
                    $invoice_generate_url = \App\Http\Controllers\AuthenticateController::getURI($val['refund_invoice'], 'monthly');
                } else {
                    if ($val['invoice_url'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $val['invoice_url'])) {
                        $invoice_generate_url = \App\Http\Controllers\AuthenticateController::getURI($val['invoice_url'], 'monthly');
                    }
                }
                $data[$key][$index++] = $val['invoice_url'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $val['invoice_url']) ? '<a href="' . SITE_URL . 'get-pdf/' . $val['invoice_url'] . '/' . $val['invoice_no'] . '.pdf">' . $val['invoice_no'] . '.pdf</a>' : '';
            } else {
                $data[$key][$index++] = '<a href="' . SITE_URL . 'invoice/' . $hashids->encode($val['order_id']) . '/download">' . $val['invoice_no'] . '.pdf</a>';
            }
        }

        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrRecords['total'];
        $return_data['recordsFiltered'] = $arrRecords['total'];
        $return_data['data_array'] = $arrRecords['data'];
        return $return_data;
    }

    public function notificationSettingsAccount() {
        $record = OrderNotificationSettings::where('customer_id', auth()->guard('web')->user()->id)->first();
        $Data = $this->getEnableApplicationId('Embroidery');
        return view('authenticate.notification-settings-account', ['meta_title' => 'Notification settings', 'request_for' => 'Notification settings', 'record' => $record]);
    }

    public function changeNotificationSetting(Request $request, $name) {
        $record = OrderNotificationSettings::where('customer_id', auth()->guard('web')->user()->id)->first();
        if (empty($record)) {
            $record = new OrderNotificationSettings();
            $record->customer_id = auth()->guard('web')->user()->id;
        }
        if ($request->aria_pressed == 'false') {
            $record->$name = 0;
        } else {
            $record->$name = 1;
        }
        if ($record->save()) {
            return "True";
        } else {
            return "False";
        }
    }

    /** @uses to place order after login. 
     * @param Request $request detail of order.
     * @return array errors.
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */
    public function placeOrderAfterLogin(Request $request) {

        if (Session::has('place_order_data')) {
            $data = Session::get('place_order_data');

            if (!empty($data)) {
                if (auth()->guard('web')->check()) {
                    $res = $this->saveOrder($data);

                    if ($res != 'FAILED') {
                        $hashids = new Hashids();
                        $id = $hashids->encode($res->v_order_id);
                        if ($res->e_request_type == 'Place Order') {
                            Session::flash('order_place_success', 'Order placed.');
                            $request->session()->forget('place_order_data');

                            $this->sendMailPlaceOrder($res);

                            return redirect('order/' . $id);
                            //return redirect('orders/')->with('order_detail',$hashids->encode($id));
                        } else {
                            $this->sendQuoteMail($res);
                            Session::flash('order_quote_success', 'Order placed.');
                            $request->session()->forget('place_order_data');
                            //return redirect('quotation/' . $id);
                            //return redirect('quotations/')->with('order_detail',$hashids->encode($id));
                            return redirect('quotation/' . $id);
                            //return redirect('orders/')->with('order_detail',$hashids->encode($id));
                        }
                    } else {
                        Session::flash('order_general_error', 'Please try again later.');
                        return redirect('place-order');
                    }
                }
            }
        }

        exit;
    }

    public function saveFreeOrder($status) {
        $user = auth()->guard('web')->user();
        $hashids = new Hashids();
        if ($status == 'cart') {
            $res = $this->saveCartOrder();
            if ($res == 'FALSE') {
                Session::flash('order_general_error', 'We are unable to process your order, please try again.');
                return redirect('add-to-cart');
            } else {

                Session::flash('order_place_success', 'Order placed.');
                return redirect('order/' . $hashids->encode($res->v_order_id));
            }
        }
    }

    public function saveCartOrder() {

        $hashids = new Hashids();
        $user = auth()->guard('web')->user();
        $checkOrderId = Orders::where('v_order_id', '22461')->first();
        if ($checkOrderId) {
            $checkOrderId = Orders::orderBy('id', 'desc')->first();
            $order_id = $checkOrderId->v_order_id += 1;
        } else {
            $order_id = 22461;
        }
        $cartData = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->select('design_settings.*', 'add_to_cart.id as cart_id', 'add_to_cart.coupon_amount', 'add_to_cart.coupon_code')->where('customer_id', $user->id)->where('is_order_done', '0')->get();

        $designDetails = [];
        $designId = [];
        $designJson = '';
        $totalAmount = 0;
        $totalDiscount = 0;
        $totalMRP = 0;
        $totalMRPDiscount = 0;
        $publics3 = $this->getPublicS3Client();
        $publicbucket = $this->getPublicS3Bucket();
        $publicFiles = [];
        $designEmailDetails['DESIGN_DETAILS'] = [];
        if (isset($cartData) && !empty($cartData) && count($cartData) > 0) {
            foreach ($cartData as $key => $cart) {
                $designId[] = $cart->cart_id;
                $designDetails[] = array(
                    'design_id' => $cart->id,
                    'design_sku' => $cart->design_sku,
                    'design_name' => $cart->design_name,
                    'design_type' => $cart->design_type,
                    'is_free' => $cart->is_free,
                    'price' => $cart->price,
                    'discount_price' => $cart->discount_price,
                    'dimensions_type' => $cart->dimensions_type,
                    'dimensions_width' => $cart->dimensions_width,
                    'dimensions_height' => $cart->dimensions_height,
                    'stitch_count' => $cart->stitch_count,
                    'file_type' => $cart->file_type,
                    'design' => $cart->design,
                    'coupon_code' => $cart->coupon_code,
                    'coupon_amount' => $cart->coupon_amount,
                );

                $v_image = [];
                if (isset($cart['design']) && $cart['design'] != '') {
                    $v_image = json_decode($cart['design']);
                    if (json_last_error() !== 0) {
                        $v_image[] = $cart['design'];
                    }
                }

                if (isset($v_image) && !empty($v_image)) {
                    $files_resized_name = [];
                    $file_path = '';
                    foreach ($v_image as $key1 => $value) {
                        $s3 = Storage::disk('s3')->getDriver()->getAdapter()->getClient();
                        $bucket = Config::get('filesystems.disks.s3.bucket');
                        if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $value)) {
                            $generate_url = $bucket . '/' . DESIGN_PATH . '/' . $value;
                            $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . pathinfo($value, PATHINFO_EXTENSION);
                            $filePath = ORDER_FILES_PATH . '/' . $order_id . '/' . CUSTOMER_DESIGNS_PATH;
                            $files_resized_name[] = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                            $file_path = $order_id . '/' . CUSTOMER_DESIGNS_PATH . '/' . $fileName;
                            $result = $publics3->copyObject([
                                'Bucket' => $publicbucket,
                                'Key' => $filePath . "/" . $fileName,
                                'CopySource' => $generate_url,
                                'ACL' => PUBLIC_ACL_VISIBILITY,
                                'CacheControl' => CACHE_CONTROL,
                            ]);
                        }
                    }
                    $publicFiles[] = $file_path;
                }

                $d_dimensions_type = "";
                $d_dimensions_width = "";
                if ($cart['dimensions_height'] != '') {
                    $d_dimensions_type = "Height";
                    $d_dimensions_width = $cart['dimensions_height'];
                } else {
                    $d_dimensions_type = "Width";
                    $d_dimensions_width = $cart['dimensions_width'];
                }
                $generate_url = '';
                if (isset($files_resized_name) && !empty($files_resized_name)) {
                    if (Storage::disk('publics3')->exists(ORDER_FILES_PATH . '/' . $files_resized_name['0'])):
                        $file_ext = strtolower(pathinfo($files_resized_name[0], PATHINFO_EXTENSION));
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) :
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($files_resized_name['0'], 'resize');
                        else :
                            $generate_url = DEFAULT_IMAGE;
                        endif;
                    endif;
                }

                $designEmailDetails['DESIGN_DETAILS'][] = array(
                    'IMAGE_LINK' => $generate_url,
                    'DESIGN_NAME' => ucwords($cart->design_name),
                    'PRICE' => $cart['is_free'] == '1' ? "FREE" : ($cart['discount_price'] == '' ? '$' . ($cart['price'] - ($cart['coupon_amount'] != null ? $cart['coupon_amount'] : 0)) : '$' . $cart['discount_price']),
                    'DESIGN_TYPE' => $cart->design_type,
                    'SIZE' => $d_dimensions_width . ' ' . $cart['dimensions_type'] . '|' . $d_dimensions_type,
                    'STITCH_COUNT' => $cart->stitch_count,
                    'FILE_TYPE' => $cart->file_type,
                );

                $totalAmount += $cart['is_free'] == '1' ? 0 : ($cart['discount_price'] == '' ? $cart['price'] : $cart['discount_price']);
                $totalDiscount += $cart->coupon_amount != null ? $cart->coupon_amount : 0;
                $totalMRP += $cart['is_free'] == '1' ? 0 : $cart['price'];
                $totalMRPDiscount += $cart['discount_price'] == '' ? 0 : ($cart['price'] - $cart['discount_price']);
            }
        }

        if (isset($designDetails) && !empty($designDetails)) {
            $designJson = json_encode($designDetails);
        }
        $i_promocode_design_id = '';
        if ($cart->coupon_code != '') {
            $Promocode = Promocodes::where(['v_code' => $cart->coupon_code, 'promocode_type' => 'Design'])->select('id')->first();
            if ($Promocode) {
                $i_promocode_design_id = $Promocode->id;
            }
        }

        $order = new Orders;
        $order->i_order_status_id = '7';
        $order->is_cart_order = '1';
        $order->v_invoice_id = 'INV-' . substr(auth()->guard('web')->user()->v_cust_id, -3) . $order_id;
        $order->v_order_id = $order_id;
        $order->i_customer_id = auth()->guard('web')->user()->id;
        $order->i_promocode_design_id = $i_promocode_design_id;
        $order->d_total_price = $totalAmount;
        $order->d_discount_amount = $totalDiscount;
        $order_update = OrderUpdates::where('id', 10)->first();
        if (isset($order_update) && $order_update->is_active == 1) {
            $order->update_order = $order_update->text;
        }

        if ($order->save()) {
            $order_detail = new OrderDetail;
            $order_id = $order->v_order_id;
            $order_detail->i_order_id = $order->id;
            $order_detail->design_order_detail = $designJson;
            $order_detail->timezone = Session::get('timezone');
            $order_detail->timezone_string = Session::get('tz_string');
            $order_detail->v_design = json_encode($publicFiles);
            $order_detail->v_resize_design_file = json_encode($publicFiles);
            if ($order_detail->save()) {

                AddToCart::whereIn('id', $designId)->update(['is_order_done' => '1']);

                $DefaultMessages = Messages::where('message_type', 'Default')->where('e_status', 1)->orderBy('sequence_no', 'asc')->get();
                if ($DefaultMessages) {
                    foreach ($DefaultMessages as $key => $message) {
                        $total = 0;
                        $customerDashboard = CustomerDashboard::where('message_id', $message['id'])->where('customer_id', auth()->guard('web')->user()->id)->first();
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
                            $customerDashboard->customer_id = auth()->guard('web')->user()->id;
                            $customerDashboard->orders = $message['no_of_order'];
                            $customerDashboard->message_orders = $message['no_of_order'];
                            $customerDashboard->save();
                        }
                    }
                }

                $orderLog = [];
                $orderLog['i_order_id'] = $order->id;
                $orderLog['v_message'] = 'Order placed';
                $orderLog['show_user_type'] = ['Admin' => 'Completed', 'Customer' => 'Completed'];
                $orderLog['e_user_type'] = 'Customer';
                $orderLog['user_id'] = auth()->guard('web')->user()->id;
                $this->saveOrderLog($orderLog);

                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $user->v_email;
                    $recipient_cc = $user->v_cc_email;
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $result = $mgClient->messages()->send($domain, array(
                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                        'to' => $recipient,
                        'cc' => $recipient_cc,
                        'subject' => 'Order confirmation',
                        'o:testmode' => $mode,
                        'template' => ORDER_CONFIRMATION_FREE_PAID_DESIGN,
                        'h:X-Mailgun-Variables' => json_encode($designEmailDetails),
                        'v:ORDER_ID' => (string) $order->v_order_id,
                        'v:USERNAME' => ucwords($user->v_firstname) . ' ' . ucwords($user->v_lastname),
                        'v:TOTAL_ITEMS' => count($designDetails) . ' ' . count($designDetails) > 1 ? 'Items' : 'Item',
                        'v:TOTAL_MRP' => (string) ($totalMRP > 0 ? '$' . number_format($totalMRP, 2, '.', ',') : 'FREE'),
                        'v:DISCOUNT_ON_MRP' => (string) ($totalMRPDiscount > 0 ? '$' . number_format($totalMRPDiscount, 2, '.', ',') : '-'),
                        'v:COUPON_DISCOUNT' => (string) ($totalDiscount > 0 ? '$' . number_format($totalDiscount, 2, '.', ',') : '-'),
                        'v:TOTAL_AMOUNT' => (string) ($totalAmount > 0 ? '$' . number_format($totalAmount, 2, '.', ',') : 'FREE'),
                        'v:VIEW_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                    ));
                }

//                $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
//                foreach ($admins as $key => $value) {
//                    $notificationData = [];
//                    $notificationData['i_order_id'] = $order->id;
//                    $notificationData['e_msg_sent_to'] = 'Admin';
//                    $notificationData['i_user_id'] = $value;
//                    $notificationData['v_message'] = 'Design purchased ';
//
//                    $this->saveNotifications($notificationData);
//                }

                Session::flash('order_place_success', 'Order completed');
                return $order;
            } else {
                Session::flash('order_general_error', 'We are unable to process your order, please try again.');
                return 'FALSE';
            }
        }
    }

    /** @uses to display orders. 
     * @param Request $request detail of order.
     * @return view.
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */
    public function myOrders(Request $request, $order_id = '') {
        $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
        $promocode = \App\Models\Promocodes::where('promocode_type', 'Sampling')->whereRaw("customer_id like '%" . auth()->guard('web')->user()->id . "%'")->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1')->first();
        $data = $request->all();
        $order_option = $this->getOrderOption();
        if (isset($data['category'])) {
            if ($data['category'] == 'Embroidery') {
                $orderOptions = $this->getOrderOption();
                $Data = $this->getEnableApplicationId('Embroidery');
            } else if ($data['category'] == 'Vectors') {
                $orderOptions = $this->getVectorOrderOption();
                $Data = $this->getEnableApplicationId('Vectors');
            }
            $enableApplicationId = $Data['enableApplicationId'];
        }


        $query = new Orders;

        $query = $query->with(['order_status', 'order_design_file', 'customer', 'my_order_detail' => function ($q) {
                $q->with(['order_application']);
            }]);
        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_status', 'orders.i_order_status_id', '=', 'order_status.id')/* ->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id') */;
        $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id);
        //->where('orders.is_delete', '0');
        /* if($order_id != ''){
          $query = $query->where('v_order_id', $hashids->decode($request->order_id)[0]);
          } */
        $hashids = new Hashids();
        $query = $query->select('orders.id as order_id', 'orders.created_at as order_created_at', 'e_request_type', 'quotation_description', 'sewout_price', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'is_updated', 'd_total_price', 'd_additional_cost', 'orders.request_type', 'orders.d_total_price', 'orders.d_additional_cost', 'orders.d_discount_amount', 'orders.order_as', 'orders.is_delete', 'order_detail.v_design_name', 'order_detail.v_design', 'order_detail.v_design_converted_file', 'order_detail.v_resize_design_file', 'orders.is_paid_order_reopend', 'orders.d_reopen_date', 'orders.e_upfront_payment', 'orders.e_allow_without_payment', 'orders.is_monthly_payment_paid', 'orders.is_add_in_billing', 'orders.is_sewout_mandatory', 'orders.is_cart_order', 'order_detail.quotation_images', 'order_detail.is_quotation_received', 'orders.d_reopen_date', 'orders.is_admin_cancelled_reopen', 'orders.reopen_remark', 'order_detail.v_application', 'order_detail.e_design_type', 'orders.is_sewout', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ') as total_cost'), 'orders.is_on_hold', 'orders.change_design_bg_status', 'orders.is_sewout_later');
        $query = $query->selectRaw("(SELECT SUM(order_transactions.v_transaction_amount) AS payment_price FROM order_transactions WHERE order_transactions.is_for_sewout = 0 AND order_transactions.v_transaction_status = 'Approved' AND order_transactions.i_order_id = orders.id GROUP BY order_transactions.i_order_id) AS payment_price");

        // $query = $query->with(['order_status', 'order_detail', 'designer' => function($q) {
        //                 $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
        //             }])->whereHas('order_detail')->orderBy('created_at', 'desc');

        $query = $query->orderBy('orders.created_at', 'desc');
        //$query = $query->groupBy('order_transactions.i_order_id');
        $recordsTotal = $query->count();
        $rec_per_page = REC_PER_PAGE_MY_ORDERS;
        $totalPages = ceil($recordsTotal / $rec_per_page);
        $start = 0;
        $page = 1;
        if ($request->session()->has('notification_order')) {
            $order_id = $request->session()->get('notification_order');
            $myOrders = $query->get();
            $i = 0;
            foreach ($myOrders as $key => $val) {

                if ($val['v_order_id'] == $order_id) {
                    $i = $key;
                    break;
                }
            }

            $page = ceil($i / $rec_per_page);
            $start = ($page * $rec_per_page) - $rec_per_page;
            if ($page == 0) {
                $page = 1;
            }
        }

        $myOrders = $query->skip($start)->with('order_comments_record')
                ->take($rec_per_page)
                ->get();

        $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();
        $html = '';
        if ($recordsTotal > 0) {
            foreach ($myOrders as $key => $val) {
                $orderOptions = [];
                $application = '';
                if ($val['request_type'] == 'Embroidery') {
                    $orderOptions = $this->getOrderOption();
                } else if ($val['request_type'] == 'Vectors') {
                    $orderOptions = $this->getVectorOrderOption();
                }
//                $myOrders[$key]['application'] = $orderOptions['application'][$val['v_application']]; 
                //$myOrders[$key]['application'] = $val['order_application_name'];
                $myOrders[$key]['application'] = ($val['is_cart_order'] == '1' ? '' : (isset($val['my_order_detail']['order_application']['name']) ? $val['my_order_detail']['order_application']['name'] : ''));
                $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $val['v_application'])->where('e_status', '1')->first();
                //pr($priceSetting,1);
                if ($priceSetting) {
                    $sewout_price = array();
                    if ($priceSetting['sewout_price'] != '') {
                        $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                        if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
                            $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
                        }
                    }
                    $myOrders[$key]['app_sewout_price'] = !empty($sewout_price) ? 1 : 0;
                } else {
                    $myOrders[$key]['app_sewout_price'] = 0;
                }

                $paymentReceived = 0;
                $user = auth()->guard('web')->user();
                if ($user->e_allow_monthly_payment == 1) {
                    $transaction = orderTransactions::where('customer_id', $user->id)->whereRaw('json_contains(monthly_order_id, \'["' . $val['v_order_id'] . '"]\')')->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();
                    if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                        $todayDate = date("Y-m-d");
//                                                $days = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : DEFAULT_LIMIT;
//                                                $nextPaymentDate = date("Y-m-d", strtotime("+" . $days . " days", strtotime($user->next_payment_date)));
                        $date = "Y-m-" . DEFAULT_LIMIT;
                        $nextPaymentDate = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : date($date, strtotime('+1 month'));

                        if ($todayDate >= $nextPaymentDate) {
                            $paymentReceived = 1;
                        }
                    }
                }
                $myOrders[$key]['paymentReceived'] = $paymentReceived;
            }
        }

        \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('is_payment_notification', '1')->update(['e_read' => '1']);

        if (isset($data['category'])) {
            return view('my-orders', ['meta_title' => 'My Orders', 'myOrders' => $myOrders, 'order_option' => $order_option, 'enableApplicationId' => $enableApplicationId, 'data' => $data, 'total_pages' => $totalPages, 'recordsTotal' => $recordsTotal, 'customer' => $customer, 'promocode' => $promocode, 'start_date' => $start_date]);
        } else {
            return view('my-orders', ['meta_title' => 'My Orders', 'myOrders' => $myOrders, 'order_option' => $order_option, 'data' => $data, 'total_pages' => $totalPages, 'recordsTotal' => $recordsTotal, 'order_id' => $order_id, 'page' => $page, 'customer' => $customer, 'promocode' => $promocode, 'start_date' => $start_date]);
        }
    }

    /*     * @uses to display orders list. 
     * @param Request $request detail of search order.
     * @return array result.
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    public function myOrdersAjax(Request $request, $order_id = '') {
        Session::put('notification_order', '');
        $hashids = new Hashids();
        $data = $request->all();
        if (isset($data['order_id']) && $data['order_id'] != '') {
            $order_id = $data['order_id'];
            $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->with(['order_status', 'order_detail' => function ($q) {
                            $q->with(['order_application', 'order_fabric', 'order_stitch', 'order_thread', 'order_turnaround', 'order_format']);
                            //->leftjoin('order_design_files', 'orders.id', '=', 'order_design_files.i_rel_id');
                        }])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
            if (isset($record) && !empty($record)) {
                if ($record->request_type == "Embroidery") {
                    $order_option = $this->getOrderOption();
                } else if ($record->request_type == "Vectors") {
                    $order_option = $this->getVectorOrderOption();
                }
                if (isset($record->d_total_price)) {
                    $record->d_total_price = $record->d_total_price - ($record->d_additional_cost ? $record->d_additional_cost : 0);
                }

                if (isset($record->i_order_status_id)) {
                    \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('i_order_id', $record->id)->update(['e_read' => '1']);
                    // OrderComments::where('i_order_id', $record->id)->whereNotNull('i_adminuser_id')->where('e_read', '0')->update(['e_read' => '1']);
                }
            }
            if ($record->e_request_type == 'Place Order') {
                $view = 'admin.orders.order_discussion';
            } elseif ($record->e_request_type == 'Get A Quote') {
                $view = 'admin.quotations.order_discussion';
            }
            return view($view, ['from' => 'Front', 'record' => $record, 'order_option' => $order_option, 'order_id' => $hashids->encode($order_id), 'id' => $hashids->encode($record->id), 'order_date' => $this->getTime($record->created_at)]);
        }

        $query = new Orders;
        $query = $query->with(['order_status', 'order_design_file', 'customer', 'my_order_detail' => function ($q) {
                $q->with(['order_application']);
            }]);
        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_status', 'orders.i_order_status_id', '=', 'order_status.id')/* ->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id') */;
        $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id);
        //        ->where('orders.is_delete', '0');

        $query = $query->select('orders.id as order_id', 'orders.created_at as order_created_at', 'e_request_type', 'quotation_description', 'v_order_id', 'sewout_price', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'is_updated', 'd_total_price', 'd_additional_cost', 'orders.request_type', 'orders.d_total_price', 'orders.d_additional_cost', 'orders.d_discount_amount', 'orders.order_as', 'orders.is_delete', 'order_detail.v_design_name', 'order_detail.v_design', 'order_detail.v_design_converted_file', 'order_detail.v_resize_design_file', 'orders.is_paid_order_reopend', 'orders.d_reopen_date', 'orders.e_upfront_payment', 'orders.e_allow_without_payment', 'orders.is_monthly_payment_paid', 'orders.is_add_in_billing', 'orders.is_sewout_mandatory', 'orders.is_cart_order', 'order_detail.quotation_images', 'order_detail.is_quotation_received', 'orders.d_reopen_date', 'orders.is_admin_cancelled_reopen', 'orders.reopen_remark', 'order_detail.v_application', 'order_detail.e_design_type', 'orders.is_sewout', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ') as total_cost', 'orders.change_design_bg_status', 'orders.is_sewout_later'));
        $query = $query->selectRaw("(SELECT SUM(order_transactions.v_transaction_amount) AS payment_price FROM order_transactions WHERE order_transactions.is_for_sewout = 0 AND order_transactions.i_order_id = orders.id GROUP BY order_transactions.i_order_id) AS payment_price");

        if (isset($data['search']) && $data['search'] != '') {
            $keyword = $data['search'];
            $query->Where(function ($q) use ($keyword) {
                $q->orWhere('v_order_id', 'LIKE', '%' . $keyword . '%')->orWhere('order_detail.v_design_name', 'LIKE', '%' . $keyword . '%')->orWhere('request_type', 'LIKE', '%' . $keyword . '%')->orWhere('order_detail.v_design_name', 'LIKE', '%' . $keyword . '%')->orWhere('order_status.v_status', 'LIKE', '%' . $keyword . '%')->orWhere(DB::raw("(DATE_FORMAT(orders.created_at,'%d-%m-%Y'))"), 'LIKE', '%' . $keyword . '%')->OrWhere(DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ')'), 'LIKE', '%' . $keyword . '%');
                if (str_contains('in-process', strtolower($keyword))) {
                    $q->orWhereIn('orders.i_order_status_id', [2, 3, 4, 5, 8, 10, 11, 13, 14]);
                }
                /* elseif (str_contains('EditRequestSent', strtolower(trim($keyword))) || str_contains('EditIn-Process', strtolower(trim($keyword))) || str_contains('EditCanceled', strtolower(trim($keyword)))) {
                  $q->orWhereIn('orders.i_order_status_id', [6, 7]);
                  } */
            });
        }
        if (isset($data['sort_type']) && $data['sort_type'] != '') {
            if ($data['sort_type'] == "name_asc") {
                $query = $query->orderBy('order_detail.v_design_name', 'asc');
            } elseif ($data['sort_type'] == "name_desc") {
                $query = $query->orderBy('order_detail.v_design_name', 'desc');
            } elseif ($data['sort_type'] == "date_desc") {
                $query = $query->orderBy('orders.created_at', 'desc');
            } elseif ($data['sort_type'] == "date_asc") {
                $query = $query->orderBy('orders.created_at', 'asc');
            } elseif ($data['sort_type'] == "updated_date_desc") {
                $query = $query->orderBy('orders.is_updated_date', 'desc');
            }
        } else {
            $query = $query->orderBy('orders.created_at', 'desc');
        }

        $rec_per_page = REC_PER_PAGE_MY_ORDERS;
        $recordsTotal = $query->count();
        $start = 0;
        if (isset($data['notification_order_id']) && $data['notification_order_id'] != '') {
            $order_id = $data['notification_order_id'];
            $myOrders = $query->get();
            $i = 0;
            foreach ($myOrders as $key => $val) {

                if ($val['v_order_id'] == $order_id) {
                    $i = $key;
                    break;
                }
            }

            $page = ceil($i / $rec_per_page);
            $start = ($page * $rec_per_page) - $rec_per_page;
        } else {
            $page = 1;
            if (isset($data['page'])) {
                if ($data['page'] == 0 || $data['page'] == 1 || $data['page'] == '') {
                    $page = 1;
                    $start = 0;
                } else {
                    $page = $data['page'];
                    $start = ($data['page'] * $rec_per_page) - $rec_per_page;
                }
            }
        }
        $myOrders = $query->skip($start)->with('order_comments_record')
                ->take($rec_per_page)
                ->get();

        $totalPages = ceil($recordsTotal / $rec_per_page);

        $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();
        $result = [];
        $result['page'] = $page;
        $result['total_pages'] = $totalPages;
        $result['recordsTotal'] = $recordsTotal;
        $html = '';
        if ($recordsTotal > 0) {
            foreach ($myOrders as $key => $val) {
                $orderOptions = [];
                $application = '';
                if ($val['request_type'] == 'Embroidery') {
                    $orderOptions = $this->getOrderOption();
                } else if ($val['request_type'] == 'Vectors') {
                    $orderOptions = $this->getVectorOrderOption();
                }
                //$myOrders[$key]['application'] = $orderOptions['application'][$val['v_application']];
                $myOrders[$key]['application'] = ($val['is_cart_order'] == '1' ? '' : $val['my_order_detail']['order_application']['name']);
                $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $val['v_application'])->where('e_status', '1')->first();
                if ($priceSetting) {
                    $sewout_price = array();
                    if ($priceSetting['sewout_price'] != '') {
                        $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                        if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
                            $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
                        }
                    }
                    $myOrders[$key]['app_sewout_price'] = !empty($sewout_price) ? 1 : 0;
                } else {
                    $myOrders[$key]['app_sewout_price'] = 0;
                }

                $paymentReceived = 0;
                $user = auth()->guard('web')->user();
                if ($user->e_allow_monthly_payment == 1) {
                    $transaction = orderTransactions::where('customer_id', $user->id)->whereRaw("monthly_order_id like '" . $val['v_order_id'] . "'")->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();
                    if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                        $todayDate = date("Y-m-d");
//                                                                $days = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : DEFAULT_LIMIT;
//                                                                $nextPaymentDate = date("Y-m-d", strtotime("+" . $days . " days", strtotime($user->next_payment_date)));
                        $date = "Y-m-" . DEFAULT_LIMIT;
                        $nextPaymentDate = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : date($date, strtotime('+1 month'));

                        if ($todayDate >= $nextPaymentDate) {
                            $paymentReceived = 1;
                        }
                    }
                }
                $myOrders[$key]['paymentReceived'] = $paymentReceived;
            }
        }

        $result['html'] = View::make('my-order-design', ['myOrders' => $myOrders, 'customer' => $customer])->render();
        //return \Response::json(array('result'=>$result)); 
        return $result;
    }

    /*     * @uses to show order detail. 
     * @param Request $request detail of order.
     * @return order detail.
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    public function orderDetailAjax(Request $request) {
        $request->session()->put('order_detail', '');
        $data = $request->all();
        $hashids = new Hashids();
        if (isset($data['order_id']) && $data['order_id'] != '') {
            $order_id = $hashids->decode($data['order_id'])[0];
            $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->with(['order_status', 'order_detail' => function ($q) {
                            $q->with(['order_application', 'order_fabric', 'order_stitch', 'order_thread', 'order_turnaround', 'order_format']);
                        }])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
            $important_note_id = explode(',', str_replace("'", '', $record->order_detail->v_important_note));
            $important_notes = orderImportantNotes::select('text')->findMany($important_note_id);
            if (isset($record) && !empty($record)) {
                if ($record->request_type == "Embroidery") {
                    $order_option = $this->getOrderOption();
                } else if ($record->request_type == "Vectors") {
                    $order_option = $this->getVectorOrderOption();
                }
                if (isset($record->d_total_price)) {
                    $record->d_total_price = $record->d_total_price - ($record->d_additional_cost ? $record->d_additional_cost : 0);
                }

                // if (isset($record->v_turnaround)) {
                //     // \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('i_order_id', $record->id)->update(['e_read' => '1']);
                //     OrderTurnaround::where('id', $record->v_turnaround)->get();
                // }
            }
            return view('order_detail_ajax', ['from' => 'Front', 'record' => $record, 'order_option' => $order_option, 'order_id' => $hashids->encode($order_id), 'id' => $hashids->encode($record->id), 'important_notes' => $important_notes, 'order_date' => $this->getTime($record->created_at)]);
        }
    }

    /*     * @uses to show order design files. 
     * @param Request $request detail of order's id.
     * @return view.
     * @author 
     * @date datetime [Last Edited : 16/01/2021] */

    public function orderImageCarouselAjax(Request $request) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($request->order_id)[0];
        $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->with(['order_status', 'order_sample_file', 'order_detail' => function ($q) {
                        $q->with(['order_application', 'order_fabric', 'order_stitch', 'order_thread', 'order_turnaround', 'order_format']);
                    }])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
        // return $order_id;
        return view('order-image-carousel-ajax', ['record' => $record, 'order_id' => $hashids->encode($order_id), 'id' => $hashids->encode($record->id), 'order_date' => $this->getTime($record->created_at)]);
    }

    /*     * @uses to display quotation list. 
     * @param Request $request detail of quote.
     * @return html .
     * @author 
     * @date datetime [Last Edited : 16/01/2021] */

    public function myQuotationAjax(Request $request) {
        return redirect('dashboard');
        $hashids = new Hashids();
        $data = $request->all();
        if (isset($data['order_id']) && $data['order_id'] != '') {
            $order_id = $data['order_id'];
            $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->with(['order_status', 'order_detail'])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
            $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();
            if (isset($record) && !empty($record)) {
                if ($record->request_type == "Embroidery") {
                    $order_option = $this->getOrderOption();
                } else if ($record->request_type == "Vectors") {
                    $order_option = $this->getVectorOrderOption();
                }

                if (isset($record->i_order_status_id)) {
                    \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('i_order_id', $record->id)->update(['e_read' => '1']);
                    // OrderComments::where('i_order_id', $record->id)->whereNotNull('i_adminuser_id')->where('e_read', '0')->update(['e_read' => '1']);
                }
            }
            return view('admin.quotations.order_discussion', ['from' => 'Front', 'record' => $record, 'order_option' => $order_option, 'order_id' => $hashids->encode($order_id), 'id' => $hashids->encode($record->id), 'order_date' => $this->getTime($record->created_at)]);
        }
        $query = new Orders;
        $query = $query->with(['order_status']);
        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_status', 'orders.i_order_status_id', '=', 'order_status.id');
        $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote');
        //        ->where('orders.is_delete', '0');

        $query = $query->select('orders.id as order_id', 'orders.created_at as order_created_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'orders.request_type', 'orders.d_total_price', 'orders.d_additional_cost', 'orders.d_discount_amount', 'orders.order_as', 'orders.is_delete', 'order_detail.v_design_name', 'order_detail.v_design', 'order_detail.quotation_images', 'order_detail.v_application', 'order_detail.is_quotation_update', 'order_detail.stitch_count', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ') as total_cost'));

        if (isset($data['search']) && $data['search'] != '') {
            $keyword = $data['search'];
            $query->Where(function ($q) use ($keyword) {
                $q->orWhere('v_order_id', 'LIKE', '%' . $keyword . '%')->orWhere('order_detail.v_design_name', 'LIKE', '%' . $keyword . '%')->orWhere('request_type', 'LIKE', '%' . $keyword . '%')->orWhere('order_detail.v_design_name', 'LIKE', '%' . $keyword . '%')->orWhere('order_status.v_status', 'LIKE', '%' . $keyword . '%')->orWhere(DB::raw("(DATE_FORMAT(orders.created_at,'%d-%m-%Y'))"), 'LIKE', '%' . $keyword . '%')->OrWhere(DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ')'), 'LIKE', '%' . $keyword . '%');
                if (str_contains('in-process', strtolower($keyword))) {
                    $q->orWhereIn('orders.i_order_status_id', [3, 5]);
                }
            });
        }

        $query = $query->orderBy('orders.id', 'desc');
        $rec_per_page = REC_PER_PAGE;
        $recordsTotal = $query->count();
        $start = 0;
        if ($data['page'] == 0 || $data['page'] == 1 || $data['page'] == '') {
            $start = 0;
        } else {
            $start = ($data['page'] * $rec_per_page) - $rec_per_page;
        }
        $myOrders = $query->skip($start)
                ->take($rec_per_page)
                ->get();

        $totalPages = ceil($recordsTotal / $rec_per_page);
        //$myOrders = $query->simplePaginate($rec_per_page);;
        $result = [];
        $result['total_pages'] = $totalPages;
        $result['recordsTotal'] = $recordsTotal;
        $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();
        $html = '';
        if ($recordsTotal > 0) {
            if (isset($myOrders) && !empty($myOrders)) {
                $hashids = new Hashids();
                foreach ($myOrders as $key => $val) {
                    $orderOptions = [];
                    $application = '';
                    if ($val['request_type'] == 'Embroidery') {
                        $orderOptions = $this->getOrderOption();
                    } else if ($val['request_type'] == 'Vectors') {
                        $orderOptions = $this->getVectorOrderOption();
                    }
                    $application = $orderOptions['application'][$val['v_application']];

                    $html .= '<div class="card">
                            <div class="card-header d-flex align-items-center clearfix">
                                <div class="info-left float-left mr-auto">
                                    <ul class="d-flex flex-wrap">
                                    <li class="order-id"><a href="#" data-toggle="modal" id="order-number-ajax" data-target="#order_detail_popup" data-id="' . $hashids->encode($val['v_order_id']) . '">' . $val['v_order_id'] . '</a></li>
                                        <li class="order-number">' . $val['v_design_name'] . '</li>
                                        <li class="order-date">' . date('d-m-Y', strtotime($this->getTime($val['order_created_at']))) . '</li>
                                    </ul>
                                </div>
                                <div class="info-right d-flex flex-wrap align-items-center float-right">
                                <a href="#" class="btn btn-light order-detail-ajax" data-toggle="modal" id="order-detail-ajax" data-target="#order_detail_popup" data-id="' . $hashids->encode($val['v_order_id']) . '">Order details</a>
                                    <a href="#" class="btn btn-light">Invoice</a>
                                </div>
                            </div>
                            <div class="card-body d-table w-100">
                                <div class="thumbnail-content d-table-cell align-top">
                                    <div class="product-img d-table-cell align-middle">';
                    $designs = [];
                    if ($val['v_design'] !== null && $val['v_design'] != '') {
                        $designs = json_decode($val['v_design']);
                        if (json_last_error() !== 0) {
                            $designs[] = $val['v_design'];
                        }
                    }
                    if (isset($designs) && !empty($designs)) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $designs[0])) {
                            $file_ext = strtolower(pathinfo($designs[0], PATHINFO_EXTENSION));
                            $filename = $val['v_order_id'] . '-' . str_replace(' ', '', $val['order_detail']['v_design_name']) . '0' . '.' . $file_ext;
                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $designs['0']);
                            $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $designs['0'];
                            $download_url = SITE_URL . 'get-image/' . $designs['0'] . '/' . $filename;
                            if ($file_size >= 1048576) {
                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                            } else {
                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                            }

                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $html .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"> 
                                                            <img id="image0" src="' . $generate_url . '" width="128" height="97"/>
                                                    </a>';
                            } else {
                                /* $html .= '<span class="image-name"><a href="'. $download_url .'" download="'. $filename .'">'.$filename .'</a></span>'; */
                                $html .= '<svg width="128" height="97" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <rect width="128" height="97" fill="#C4C4C4"/>
                                                        </svg>';
                            }
                        }
                    } else {
                        $html .= '<svg width="128" height="97" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="128" height="97" fill="#C4C4C4"/>
                                        </svg>';
                    }

                    $html .= '</div>
                                    <div class="product-content d-table-cell">';
                    if ($val['is_delete'] == 1):
                        $html .= '<span class="badge badge-red"> Canceled </span>';
                    else:
                        if ($val['i_order_status_id'] == 1) {
                            $html .= '<span class="badge badge-blue"> New Order </span>';
                        } elseif (in_array($val['i_order_status_id'], [2, 3, 4, 5, 8, 10, 11, 13, 14])) {
                            if ($val['d_reopen_date'] != null && $val['reopen_remark'] != '') {
                                if (in_array($val['i_order_status_id'], [5, 8, 10, 11, 13, 14])) {
                                    $html .= '<span class="badge badge-yellow"> Edit In-Process </span>';
                                } else {
                                    $html .= '<span class="badge badge-yellow"> Edit Request Sent </span>';
                                }
                            } else {
                                $html .= '<span class="badge badge-yellow"> In-Process </span>';
                            }
                        } elseif ($val['i_order_status_id'] == 6) {
                            if ($val['is_admin_cancelled_reopen'] == 1) {
                                $html .= '<span class="badge badge-red"> Edit Canceled </span>';
                            } else {
                                $html .= '<span class="badge badge-green"> Ready </span>';
                            }
                        } elseif ($val['i_order_status_id'] == 7) {
                            if ($val['is_admin_cancelled_reopen'] == 1) {
                                $html .= '<span class="badge badge-red"> Edit Canceled </span>';
                            } else {
                                if ($val['is_paid_order_reopend'] == 1) {
                                    $html .= '<span class="badge badge-yellow"> Edit Request Sent </span>';
                                } elseif ($val['is_paid_order_reopend'] == 2) {
                                    $html .= '<span class="badge badge-yellow"> Edit In-Process </span>';
                                } elseif ($val['is_paid_order_reopend'] == 0) {
                                    $html .= '<span class="badge badge-grey"> Paid </span>';
                                }
                            }
                        }
                    endif;
                    $html .= '<ul class="product-type d-flex flex-wrap">
                                            <li>' . $val['request_type'] . '</li>
                                            <li>' . $application . '</li>
                                        </ul>
                                        <span class="product-price">' . $val['total_cost'] . '</span>
                                    </div>
                                </div>
                                <div class="product-action d-table-cell">
                                    <div class="btn-action float-right">';
                    if ($val['i_order_status_id'] == 1) {
                        $html .= '<a class="btn btn-secondary" href="' . SITE_URL . 'quotation/edit/' . $hashids->encode($val['v_order_id']) . '">Edit order details</a>';
                    }
                    if ($val['is_delete'] == 0) {
                        $html .= ' <a class="btn btn-outline-danger cancel_order_btn" data-id="' . $hashids->encode($val['v_order_id']) . '" href="#" data-toggle="modal" data-target="#cancel_order">Cancel order</a>';
                    } else {
                        $html .= ' <a class="btn btn-secondary" href="' . SITE_URL . 'order/restore/' . $hashids->encode($val['v_order_id']) . '" >Restore order</a>';
                    }

                    $needToPay = $val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0);
                    $paidAmount = $val->getPaidAmount();
                    if ($val['i_order_status_id'] == '5') {
                        if ($customer['is_sewout'] == 0) {
                            $html .= '<a href="' . SITE_URL . 'quote-generate-as-order/' . $hashids->encode($val['v_order_id']) . '" class="btn btn-secondary">Convert to Order</a>';
                        } else {
                            $html .= '<input type="hidden" class="form-check-input-styled-primary sewout_paid" name="sewout_paid" />';
                            $html .= '<a href="javascript: void(0);" payment-url=" ' . SITE_URL . 'order/payment-method/' . $hashids->encode($val['v_order_id']) . '" data-id=' . $hashids->encode($val['v_order_id']) . ' data-href="' . SITE_URL . 'quote-generate-as-order/' . $hashids->encode($val['v_order_id']) . '" class="btn btn-secondary generate_as_order my_quote_convert" data-requestType=' . $val['request_type'] . '>Convert to Order</a>';
                        }
                    }
                    $html .= '<button class="btn btn-secondary-light chatButton mb-0" type="button" id="chatButton" data-toggle="modal" data-target="#chatsupport" data-id="' . $val['v_order_id'] . '">Chat with support
                                            <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.33335 0.5H10.6667C12.4348 0.5 14.1305 1.20238 15.3807 2.45262C16.631 3.70286 17.3334 5.39856 17.3334 7.16667C17.3334 8.93478 16.631 10.6305 15.3807 11.8807C14.1305 13.131 12.4348 13.8333 10.6667 13.8333V16.75C6.50002 15.0833 0.666687 12.5833 0.666687 7.16667C0.666687 5.39856 1.36907 3.70286 2.61931 2.45262C3.86955 1.20238 5.56524 0.5 7.33335 0.5ZM9.00002 12.1667H10.6667C11.3233 12.1667 11.9735 12.0373 12.5801 11.7861C13.1867 11.5348 13.7379 11.1665 14.2022 10.7022C14.6665 10.2379 15.0348 9.68671 15.2861 9.08008C15.5374 8.47346 15.6667 7.82328 15.6667 7.16667C15.6667 6.51006 15.5374 5.85988 15.2861 5.25325C15.0348 4.64662 14.6665 4.09543 14.2022 3.63113C13.7379 3.16684 13.1867 2.79854 12.5801 2.54727C11.9735 2.296 11.3233 2.16667 10.6667 2.16667H7.33335C6.00727 2.16667 4.7355 2.69345 3.79782 3.63113C2.86014 4.56881 2.33335 5.84058 2.33335 7.16667C2.33335 10.175 4.38502 12.1383 9.00002 14.2333V12.1667Z" fill="#3E3F3F"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>';
                }
            }
        } else {
            $html = '<p class=text-center>No data currently available.</p>';
        }
        $result['html'] = $html;
        return $result;
    }

    /*     * @uses to update order. 
     * @param Request $request detail of order.
     * @return array errors.
     * @author 
     * @date datetime [Last Edited : 16/01/2021] */

    public function editOrder($order_id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($order_id);
        if (!empty($id)) {
            $order_id = $hashids->decode($order_id)[0];
            $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->with(['order_status', 'order_detail'])->where('v_order_id', $order_id)->whereHas('order_detail')->first();

            $applicationIds = [];
            $priceSettingQuery = [];
            if ($record['request_type'] == 'Embroidery') {
                $order_page = 'edit-order';
                $order_option = $this->getOrderOption();
                $Data = $this->getEnableApplicationId('Embroidery');
            } else if ($record['request_type'] == 'Vectors') {
                $order_page = 'edit-vector-order';
                $order_option = $this->getVectorOrderOption();
                $Data = $this->getEnableApplicationId('Vectors');
            }
            $enableApplicationId = $Data['enableApplicationId'];
            $priceSettings = $Data['priceSettings'];

            $applicationData = [];
            foreach ($enableApplicationId as $key => $val) {
                $application = OrderApplications::where('id', $val)->first();
                $applicationData[$key]['v_image'] = $application->v_image;
                $applicationData[$key]['v_active_image'] = $application->v_active_image;
            }
            $fabricData = [];
            if (isset($order_option['fabric']) && !empty($order_option['fabric'])) {
                foreach ($order_option['fabric'] as $val => $label) {
                    $fabric = OrderFabrics::where('id', $val)->first();
                    $fabricData[$val]['v_image'] = $fabric->v_image;
                }
            }

            $turnaroundData = [];
            foreach ($order_option['turnaround'] as $key => $val) {
                $turnaround = OrderTurnaround::where('id', $key)->first();
                $turnaroundData[$key]['v_image'] = $turnaround->v_image;
                $turnaroundData[$key]['v_active_image'] = $turnaround->v_active_image;
            }

            $customerLockDetail = CustomerLockDetail::where('customer_id', auth()->guard('web')->user()->id)->where('request_type', "Embroidery")->first();

            if ($request->isMethod('post')) {
                $data = $request->all();
                if (!empty($data)) {
                    if ($record['request_type'] == 'Embroidery') {
                        $validation_array = [
                            "v_design_name" => 'required',
                            "d_dimensions_width" => 'required_without:d_dimensions_height',
                            "d_dimensions_height" => 'required_without:d_dimensions_width',
                            "e_dimensions_type" => 'required',
                            "e_design_type" => 'required',
                            "e_include_background_color" => 'required',
                            "v_turnaround" => 'required',
                            "v_stitch" => 'required',
                            "v_applique" => 'required',
                                //                        'g-recaptcha-response' => 'required|recaptcha'
                        ];
                    } else if ($record['request_type'] == 'Vectors') {
                        $validation_array = [
                            "v_design_name" => 'required',
                            "d_dimensions_width" => 'required_without:d_dimensions_height',
                            "d_dimensions_height" => 'required_without:d_dimensions_width',
                            "e_dimensions_type" => 'required',
                            "e_include_background_color" => 'required',
                            "v_application" => 'required',
                            "v_turnaround" => 'required',
                                //                        'g-recaptcha-response' => 'required|recaptcha'
                        ];
                    }
                    $validator = Validator::make($data, $validation_array);
                    if ($validator->fails()) {
                        return redirect()->back()->withErrors($validator)->withInput($request->input());
                    } else {
                        if (auth()->guard('web')->check()) {
                            $res = $this->saveOrder($data, 'Edit');
                            // return $res;
                            if ($res != 'FAILED') {
                                if ($res->e_request_type == 'Place Order') {
                                    $this->orderUpdateLog($record, $res, 'Place Order', $data);
                                    Session::flash('order_place_success', 'Order ' . $res->v_order_id . ' updated.');
                                    return redirect('order/' . $hashids->encode($res->v_order_id));
                                    //return redirect('orders/')->with('order_detail',$hashids->encode($res->v_order_id));
                                } else {
                                    $this->orderUpdateLog($record, $res, 'Quotation', $data);
                                    Session::flash('order_quote_success', 'Quotation updated.');
                                    //return redirect('quotation/' . $hashids->encode($res->v_order_id));
                                    //return redirect('quotations/')->with('order_detail',$hashids->encode($res->v_order_id));
                                    return redirect('quotation/' . $hashids->encode($res->v_order_id));
                                    //return redirect('orders/')->with('order_detail',$hashids->encode($res->v_order_id));
                                }


                                //      send mail to user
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
                                    $recipient = $res->customer->v_email;
                                    $recipient_cc = $res->customer->v_cc_email;
                                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                    $total_price = (($res->d_total_price + ((isset($res->d_additional_cost) && $res->d_additional_cost != '' ) ? $res->d_additional_cost : 0)) - ((isset($res->d_discount_amount) && $res->d_discount_amount != '' ) ? $res->d_discount_amount : 0));
                                    $result = $mgClient->messages()->send($domain, array(
                                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                        'to' => $recipient,
                                        'cc' => $recipient_cc,
                                        'subject' => 'Order details updated for your order #' . $record->v_order_id,
                                        'o:testmode' => $mode,
                                        'template' => ORDER_DETAILS_UPDATED,
                                        'v:USERNAME' => $res->customer->v_firstname,
                                        'v:ORDER_ID' => (string) $res->v_order_id,
                                        'v:ORDER_NAME' => $res->order_detail->v_design_name,
                                        'v:IMAGE_LINK' => (string) $generate_url,
                                        'v:TURNAROUND' => (string) $res->order_detail->order_turnaround->text,
                                        'v:DESIGN_TYPE' => $res->order_detail->e_design_type,
                                        'v:TOTAL_PRICE' => '$' . $total_price,
                                        'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($res->v_order_id),
                                    ));
                                }
                            } else {
                                Session::flash('order_general_error', 'Please try again  later.');
                                if ($res->e_request_type == 'Place Order') {
                                    return redirect('orders');
                                } else {
                                    //return redirect('quotations');
                                    return redirect('orders');
                                }
                            }
                        }
                    }
                }
            }

            if (isset($record->i_order_status_id) && $record->i_designer_id === null) {
                return view($order_page, ['meta_title' => 'Edit Order ' . $record->v_order_id, 'order_option' => $order_option, 'record' => $record, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'request_for' => 'Place Order', 'order_id' => $hashids->encode($order_id), 'applicationData' => $applicationData, 'fabricData' => $fabricData, 'customerLockDetail' => $customerLockDetail, 'turnaroundData' => $turnaroundData]);
            }

            Session::flash('order_general_error', 'Please try again later.');

            return redirect('/orders');
        } else {
            return redirect('/orders');
        }
    }

    /*     * @uses to display order detail. 
     * @param $order_id of order's id.
     * @return view.
     * @author 
     * @date datetime [Last Edited : 16/01/2021] */

    public function orderDetails($order_id) {
        $hashids = new Hashids();
        $id = $hashids->decode($order_id);
        if (!empty($id)) {
            $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();
            $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
            $promocode = \App\Models\Promocodes::where('promocode_type', 'Sampling')->whereRaw("customer_id like '%" . auth()->guard('web')->user()->id . "%'")->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1')->first();
            $order_id = $hashids->decode($order_id)[0];
            $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    })->with(['order_status', 'order_sample_file', 'order_detail_design_file', 'order_payment_detail', 'customer', 'order_detail' => function ($q) {
                            $q->with(['order_application', 'order_fabric', 'order_stitch', 'order_thread', 'order_turnaround', 'order_format']);
                        }])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
            $important_notes = '';
            if (isset($record->order_detail->v_important_note) && $record->order_detail->v_important_note != '') {
                $important_note_id = explode(',', str_replace("'", '', $record->order_detail->v_important_note));
                $important_notes = orderImportantNotes::select('text')->findMany($important_note_id);
            }
            if (isset($record) && !empty($record)) {
                if ($record->request_type == "Embroidery") {
                    $order_option = $this->getOrderOption();
                } else if ($record->request_type == "Vectors") {
                    $order_option = $this->getVectorOrderOption();
                    /* $order_title = 'Vector Order Detail';
                      $order_view = 'vector-order-details'; */
                }
                if (isset($record->d_total_price)) {
                    $record->d_total_price = $record->d_total_price - ($record->d_discount_amount ? $record->d_discount_amount : 0);
                }
                $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $record->order_detail->v_application)->where('e_status', '1')->first();
                if ($priceSetting) {
                    $sewout_price = array();
                    if ($priceSetting['sewout_price'] != '') {
                        $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                        if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
                            $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
                        }
                    }
                    $record->app_sewout_price = !empty($sewout_price) ? 1 : 0;
                } else {
                    $record->app_sewout_price = 0;
                }

                $paymentReceived = 0;
                $user = auth()->guard('web')->user();
                if ($user->e_allow_monthly_payment == 1) {
                    $transaction = orderTransactions::where('customer_id', $user->id)->whereRaw('json_contains(monthly_order_id, \'["' . $order_id . '"]\')')->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();
                    if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                        $todayDate = date("Y-m-d");
//                                                                                        $days = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : DEFAULT_LIMIT;
//                                                                                        $nextPaymentDate = date("Y-m-d", strtotime("+" . $days . " days", strtotime($user->next_payment_date)));
                        $date = "Y-m-" . DEFAULT_LIMIT;
                        $nextPaymentDate = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : date($date, strtotime('+1 month'));

                        if ($todayDate >= $nextPaymentDate) {
                            $paymentReceived = 1;
                        }
                    }
                }

                if ($record->is_cart_order == '1') {
                    $orderDetail = [];
                    $updateDetail = [];
                    if (isset($record->order_detail->design_order_detail) && $record->order_detail->design_order_detail != '') {
                        $orderDetail = json_decode($record->order_detail->design_order_detail);
                        if (json_last_error() !== 0) {
                            $orderDetail[] = $record->order_detail->design_order_detail;
                        }
                    }

                    if (isset($orderDetail) && !empty($orderDetail)) {
                        foreach ($orderDetail as $key => $order) {
                            $digitizedFile = [];
                            $digitizedFileName = [];
                            $designOrder = DesignSettings::where('id', $order->design_id)->first();
                            if (isset($designOrder) && !empty($designOrder)) {
                                $designFile = json_decode($designOrder->digitized_file);
                                $designFileName = json_decode($designOrder->digitized_file_name);
                                $designStatus = json_decode($designOrder->digitized_file_status);
                                if (json_last_error() !== 0) {
                                    $designFile[] = $designOrder->digitized_file;
                                    $designFileName[] = $designOrder->digitized_file_name;
                                    $designStatus[] = $designOrder->digitized_file_status;
                                }
                            }

                            if (isset($designFile) && !empty($designFile)) {
                                foreach ($designFile as $key => $value) {
                                    if ($designStatus[$key] == '1') {
                                        $digitizedFile[] = $value;
                                        $digitizedFileName[] = $designFileName[$key];
                                    }
                                }
                            }

                            $order->digitizedFile = json_encode($digitizedFile);
                            $order->digitizedFileName = json_encode($digitizedFileName);
                            $updateDetail[] = $order;
                        }
                    }

                    $record->order_detail->design_order_detail = json_encode($updateDetail);
                }
                //pr($record,1);
                //$record->app_sewout_price = $priceSetting['sewout_price'];
                $order_title = 'Order Detail';
                $order_view = 'order-details';
                if (isset($record->i_order_status_id)) {
                    \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('i_order_id', $record->id)->update(['e_read' => '1']);

                    \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('is_payment_notification', '1')->update(['e_read' => '1']);

                    // OrderComments::where('i_order_id', $record->id)->whereNotNull('i_adminuser_id')->where('e_read', '0')->update(['e_read' => '1', 'e_read_time' => Carbon::now()]);
                    Orders::where('v_order_id', $order_id)->where('is_updated', '1')->update(['is_updated' => '0']);
                    //Sewout Deatils
                    $sewout_used = '';
                    if ($record->is_sewout == '1' && !empty($record->sewout_option_id)) {
                        $sewout_record = Sewout::find($record->sewout_option_id);
                        $sewout_used = ($sewout_record) ? $sewout_record->name : '';
                    }

                    return view($order_view, ['meta_title' => $order_title . ' - ' . $record->v_order_id, 'title' => $order_title . $record->v_order_id, 'order_option' => $order_option, 'record' => $record, 'order_id' => $hashids->encode($order_id), 'id' => $hashids->encode($record->id), 'important_notes' => $important_notes, 'customer' => $customer, 'order_date' => $this->getTime($record->created_at), 'promocode' => $promocode, 'start_date' => $start_date, 'paymentReceived' => $paymentReceived, 'sewout_used' => $sewout_used]);
                }
            }
            Session::flash('order_general_error', 'Please try again later.');

            return redirect('/orders');
        } else {
            return redirect('/orders');
        }
    }

    public function additionalCostApproved($order_id) {
        $order = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->where('v_order_id', $order_id)->first();
        if (isset($order->i_order_status_id)) {
            if ($order->i_order_status_id != 5)
                $order->i_order_status_id = 3;
            if ($order->save()) {

                $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                foreach ($admins as $key => $value) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['i_user_id'] = $value;
                    $notificationData['v_message'] = 'Approved additional cost';
                    $this->saveNotifications($notificationData);
                }

                // $orderLog = [];
                // $orderLog['i_order_id'] = $order->id;
                // $orderLog['v_message'] = $order->customer->v_firstname . ' has approved additional cost.';
                // $this->saveOrderLog($orderLog);

                $orderLog = [];
                $orderLog['i_order_id'] = $order->id;
                $orderLog['v_message'] = 'Approved additional cost';
                $orderLog['e_user_type'] = 'Customer';
                $orderLog['user_id'] = auth()->guard('web')->user()->id;
                //$orderLog['status'] = $order->order_status->v_status;
                $this->saveOrderLog($orderLog);

                Session::flash('order_place_success', 'Thank you for the confirming the additional cost.');
                return redirect('order/' . $order_id);
            }
        }

        Session::flash('order_general_error', 'Please try again later.');
    }

    /*     * @uses to get PayPal payment response. 
     * @param $order_id of order's id, Request $request detail of payment.
     * @return array errors.
     * @author 
     * @date datetime [Last Edited : 16/01/2021] */

    public function paymentResponse($order_id, Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        if ($order_id == 'cart_order') {
            $cartData = AddToCart::join('design_settings', 'design_settings.id', 'add_to_cart.design_id')->select('design_settings.*', 'add_to_cart.id as cart_id', 'add_to_cart.coupon_amount')->where('is_order_done', '0')->where('customer_id', auth()->guard('web')->user()->id)->get();
        } else if ($order_id == 'available') {
            $availableOrder = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                            $q->with(['order_detail'])->where(function ($q) {
                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                        }])->get();
        } else {
            $order_id = $hashids->decode($order_id)[0];
            $order = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                    })->where('v_order_id', $order_id)->first();
        }

        if (isset($order->i_order_status_id) || (isset($cartData) && !empty($cartData) && count($cartData) > 0) || (isset($availableOrder) && !empty($availableOrder) && count($availableOrder) > 0)) {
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
                    if ($order_id == 'cart_order' || $order_id == 'available') {
                        $orderTransaction = OrderTransactions::where('v_payment_id', $payment->id)->first();
                    } else {
                        $orderTransaction = OrderTransactions::where('v_payment_id', $payment->id)->where('i_order_id', $order->id)->first();
                    }
                    if (!empty($orderTransaction)) {
                        if ($order_id == 'cart_order') {
                            $res = $this->saveCartOrder();
                            if ($res == 'FALSE') {
                                Session::flash('order_general_error', 'We are unable to process your order, please try again.');
                                return redirect('/add-to-cart');
                            } else {
                                $ip = $this->getClientIPaddress();
                                $orderTransaction->i_order_id = $res->id;
                                $orderTransaction->v_transaction_status = ucfirst($payment->state);
                                $orderTransaction->v_transaction_id = $payment->transactions[0]->related_resources[0]->sale->id;
                                $orderTransaction->v_transaction_amount = $payment->transactions[0]->amount->total;
                                $orderTransaction->v_transaction_currency = $payment->transactions[0]->amount->currency;
                                $orderTransaction->v_payment_ip = $ip;
                                $orderTransaction->save();

                                $monthlyInvoice = new MonthlyPaymentInvoice;
                                $monthlyInvoice->customer_id = auth()->guard('web')->user()->id;
                                $monthlyInvoice->invoice_no = $res->v_invoice_id;
                                $monthlyInvoice->order_id = $res->v_order_id;
                                $monthlyInvoice->invoice_type = 'design';
                                $monthlyInvoice->order_logs = null;
                                $monthlyInvoice->invoice_date = Carbon::now();
                                $monthlyInvoice->payment_date = date('Y-m-d');
                                $monthlyInvoice->payment_id = $orderTransaction->v_payment_id;
                                $monthlyInvoice->amount = $orderTransaction->v_transaction_amount;
                                $monthlyInvoice->payment_status = 'Success';
                                $monthlyInvoice->invoice_url = $res->v_invoice_id;
                                $monthlyInvoice->created_at = Carbon::now();
                                $monthlyInvoice->save();

                                Session::flash('order_place_success', 'Order placed.');
                                return redirect('order/' . $hashids->encode($res->v_order_id));
                            }
                        } elseif ($order_id == 'available') {
                            $customers = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                                            $q->with(['order_detail'])->where(function ($q) {
                                                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                                            })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                                        }])->get();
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
                                    }
                                    $ip = $this->getClientIPaddress();
                                    $orderTransaction->i_order_id = null;
                                    $orderTransaction->v_transaction_status = ucfirst($payment->state);
                                    $orderTransaction->v_transaction_id = $payment->transactions[0]->related_resources[0]->sale->id;
                                    $orderTransaction->v_transaction_amount = $payment->transactions[0]->amount->total;
                                    $orderTransaction->v_transaction_currency = $payment->transactions[0]->amount->currency;
                                    $orderTransaction->v_payment_ip = $ip;
                                    $orderTransaction->save();

                                    $res = $this->monthlyManualPayment($value, $value->orders, $orderTransaction, 'success', $orderIds, $orderDetail, $orderTotal, $sewoutPaidAmount);

                                    if ($res == "SUCCESS") {
                                        Session::flash('account_success_message', 'Payment successful');
                                        return redirect('dashboard');
                                    }
                                }
                            }
                        } else {
                            $ip = $this->getClientIPaddress();
                            $orderTransaction->v_transaction_status = ucfirst($payment->state);
                            $orderTransaction->v_transaction_id = $payment->transactions[0]->related_resources[0]->sale->id;
                            $orderTransaction->v_transaction_amount = $payment->transactions[0]->amount->total;
                            $orderTransaction->v_transaction_currency = $payment->transactions[0]->amount->currency;
                            $orderTransaction->v_payment_ip = $ip;
                            $orderTransaction->save();

                            if (in_array($order->i_order_status_id, [1, 2, 3, 4, 5]) && $order->e_upfront_payment == '1') {
                                
                            } else {
                                $order->i_order_status_id = '7';
                                // $order_update = OrderUpdates::where('id', 15)->first();
                                // if (isset($order_update) && $order_update->is_active == 1) {
                                //     $order->update_order = $order_update->text;
                                // }
                            }
                            $order->save();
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

                            //Send to Customer
                            $notificationsetting = OrderNotificationSettings::where(['customer_id' => auth()->guard('web')->user()->id])->first();
                            if (isset($notificationsetting) && $notificationsetting->is_email_paid_active == 1) {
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
                                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                                    $total_price = (($order->d_total_price + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));
                                    $result = $mgClient->messages()->send($domain, array(
                                        'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                                        'to' => $recipient,
                                        'cc' => $recipient_cc,
                                        'subject' => 'Payment confirmation for order #' . $order->v_order_id,
                                        'o:testmode' => $mode,
                                        'template' => ORDER_COMPLETED_WITH_PAYMENT_RECEIVED,
                                        'v:USERNAME' => $order->customer->v_firstname,
                                        'v:ORDER_ID' => (string) $order->v_order_id,
                                        'v:ORDER_NAME' => $order->order_detail->v_design_name,
                                        'v:IMAGE_LINK' => (string) $generate_url,
                                        'v:TURNAROUND' => (string) $order->order_detail->order_turnaround->text,
                                        'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
                                        'v:TOTAL_PRICE' => '$' . $total_price,
                                        'v:DOWNLOAD_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
                                        'v:INVOICE_LINK' => SITE_URL . 'invoice/' . $hashids->encode($order->v_order_id),
                                    ));
                                }
                            }
                            //Send to Admin
                            // $objEmailTemplate = EmailTemplate::find(10)->toArray();
                            // $strTemplate = $objEmailTemplate['t_email_content'];
                            // $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                            // $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                            // $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                            // $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $order->id, $strTemplate);
                            // $strTemplate = str_replace(['[ORDER_ID]', '[PAYMENT_DATE]', '[TOTAL_AMOUNT]', '[TRANSACTION_ID]'], [$order->v_order_id, Carbon::createFromFormat('Y-m-d H:i:s', $orderTransaction->created_at)->format('m-d-Y H:i A'), '$' . number_format($orderTransaction->v_transaction_amount, 2), $orderTransaction->v_transaction_id], $strTemplate);
                            // $sendEmailData['from'] = CONTACT_EMAIL_ID;
                            // $sendEmailData['from_name'] = SITE_NAME;
                            // $sendEmailData['strTemplate'] = $strTemplate;
                            // $sendEmailData['subject'] = $subject;
                            // $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
                            // $sendEmailData['email'] = ORDER_UPDATE_EMAIL_ID;
                            // $sendEmailData['strTemplate'] = $email_body;
                            // $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                            // dispatch($sendEmail);


                            $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                            foreach ($admins as $key => $value) {
                                $notificationData = [];
                                $notificationData['i_order_id'] = $order->id;
                                $notificationData['e_msg_sent_to'] = 'Admin';
                                $notificationData['i_user_id'] = $value;
                                $notificationData['v_message'] = 'Payment received';
//                                                                                                                        $this->saveNotifications($notificationData);
                            }


                            $orderLog = [];
                            $orderLog['i_order_id'] = $order->id;
                            $orderLog['v_message'] = '$' . $payment->transactions[0]->amount->total . ' Payment Received';
                            $orderLog['e_user_type'] = 'Customer';
                            $orderLog['user_id'] = auth()->guard('web')->user()->id;
                            // $orderLog['status'] = 'Paid';
                            $orderLog['show_user_type'] = ['Admin' => 'Paid', 'Customer' => 'Paid'];
                            $this->saveOrderLog($orderLog);
                        }
                    }

                    if ($order->i_order_status_id == '6' && isset($order->design_files->v_designer_file) && Storage::exists($order->design_files->v_designer_file)) {
                        Session::flash('download.in.the.next.request', SITE_URL . 'download-file/' . $order->design_files->v_designer_file);
                    }

                    Session::flash('order_payment_success', 'Thank you! Transaction completed.');

                    return redirect('/orders');
                } else {
                    if ($order_id == 'cart_order' || $order_id == "available") {
                        $orderTransaction = OrderTransactions::where('v_payment_id', $data['paymentId'])->first();
                    } else {
                        $orderTransaction = OrderTransactions::where('v_payment_id', $data['paymentId'])->where('i_order_id', $order->id)->first();
                    }
                    if (!empty($orderTransaction)) {
                        $orderTransaction->v_transaction_status = 'Failed';
                        $orderTransaction->save();
                    }

                    if ($order_id == 'cart_order') {
                        Session::flash('order_general_error', 'Transaction failed.');
                        return redirect('/add-to-cart');
                    } elseif ($order_id == 'available') {
                        $customers = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                                        $q->with(['order_detail'])->where(function ($q) {
                                            $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                                        })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                                    }])->get();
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
                                }
                                $res = $this->monthlyManualPayment($value, $value->orders, $orderTransaction, 'failed', $orderIds, $orderDetail, $orderTotal, $sewoutPaidAmount);

                                if ($res == "FAILED") {
                                    Session::flash('account_error_message', 'Payment failed');
                                    return redirect('/dashboard');
                                }
                            }
                        }
                    } else {
                        Session::flash('order_general_error', 'Transaction failed.');
                        return redirect('/orders');
                    }
                }
            } catch (\PayPal\Exception\PayPalConnectionException $ex) {
                $res = $ex->getData();

                $res = json_decode($res, true);
                if ($order_id == 'cart_order') {
                    $orderTransaction = OrderTransactions::where('v_payment_id', $data['paymentId'])->first();
                } else {
                    $orderTransaction = OrderTransactions::where('v_payment_id', $data['paymentId'])->where('i_order_id', $order->id)->first();
                }

                if (!empty($orderTransaction)) {
                    $orderTransaction->v_transaction_status = 'Failed';
                    $orderTransaction->save();
                }

                if ($order_id == 'available') {
                    $customers = Customers::where('id', auth()->guard('web')->user()->id)->where('e_allow_monthly_payment', '1')->where('is_manual_payment', '1')->with(['orders' => function ($q) {
                                    $q->with(['order_detail'])->where(function ($q) {
                                        $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                                    })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
                                }])->get();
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
                            }
                            $res = $this->monthlyManualPayment($value, $value->orders, $orderTransaction, 'failed', $orderIds, $orderDetail, $orderTotal, $sewoutPaidAmount);

                            if ($res == "FAILED") {
                                Session::flash('account_error_message', 'Payment failed');
                                return redirect('/dashboard');
                            }
                        }
                    }
                } else {
                    if (isset($res['error_description'])) {
                        Session::flash('sample_download_error', $res['error_description']);
                    } else if (isset($res['details'][0]['issue'])) {
                        Session::flash('sample_download_error', $res['details'][0]['issue']);
                    } else {
                        Session::flash('sample_download_error', 'Your request cannot be processed at this time. Please try again later. If this message persists, please <a href="' . SITE_URL . 'contact-us">contact us</a>');
                    }

                    if ($order_id == 'cart_order') {
                        return redirect('/add-to-cart');
                    } else {
                        return redirect('/orders');
                    }
                }
            }
        }
    }

    /*     * @uses to cancel order payment. 
     * @param $order_id of order's id.
     * @return array errors.
     * @author 
     * @date datetime [Last Edited : 16/01/2021] */

    public function paymentCancel($order_id, Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        if ($order_id == 'cart_order' || $order_id == 'available') {
            if (isset($data['paymentId'])) {
                $orderTransaction = OrderTransactions::where('v_payment_id', $data['paymentId'])->first();
            }
        } else {
            $order_id = $hashids->decode($order_id)[0];
            $orderTransaction = OrderTransactions::where('i_order_id', $order_id)->where('e_order_type', 'Embroidery')->first();
        }

        if (!empty($orderTransaction)) {
            $orderTransaction->v_transaction_status = 'Canceled';
            $orderTransaction->save();
        }

        Session::flash('order_general_error', 'Payment transaction canceled.');
        if ($order_id == 'cart_order') {
            return redirect('/add-to-cart');
        } elseif ($order_id == 'available') {
            return redirect('/dashboard');
        } else {
            return redirect('/orders');
        }
    }

    /*     * @uses to validate stripe card. 
     * @param Request $request detail of card.
     * @return array errors.
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    public function stripeSavedCardValidation(Request $request) {
        $data = $request->all();
        if (isset($data['stripe_token']) && $data['stripe_token'] !== '') {
            $user = auth()->guard('web')->user();
            $cards = \App\Models\SavedCard::where(['i_customer_id' => $user->id])->select('v_stripe_cust_id')->whereNull('deleted_at')->first();
            $record = Customers::where(['id' => $user->id])->select('stripe_customer_id')->first();
            require_once ( base_path('app/Libraries/Stripe/vendor/autoload.php'));

            /* if (env('PAYMENT_MODE') == 'sandbox') {
              $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
              } else {
              $secretKey = getStripeKey(env('PAYMENT_MODE'),'secret');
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
                    $index = array_search($response['card']['fingerprint'], $fingerprint);
                    $data['pm_id'] = $list['data'][$index]['id'];
                    $data['msg'] = 'TRUE';
                    return $data;
                } else {
                    $data['msg'] = 'FALSE';
                    return $data;
                }
            } else {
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
                            }
                        }
                    }
                    $data['msg'] = 'FALSE';
                    return $data;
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
        }
    }

    public function monthlyManualPayment($customer, $orders, $orderTransaction, $status, $orderIds, $orderDetail, $orderTotal, $sewoutPaidAmount) {
        if ($status == 'success') {
            //$customer = $value;
            $pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
            $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
            $year = date('Y');
            $month = date('m');
            $files_name = $year . '/' . $month . '/' . $pdfName;
            if (isset($orders) && !empty($orders)) {
                foreach ($orders as $key1 => $order) {
                    $order->i_order_status_id = 7;
                    $order->is_monthly_payment_paid = 1;
                    $order->save();
                }
            }

            //$customer = $value;
            $old_next_payment_date = $customer->next_payment_date;
            $customer->next_payment_date = ($customer['payment_duration'] == 'monthly') ? date('Y-m-d', mktime(0, 0, 0, date('m') + 1, 1, date('Y'))) : date("Y-m-d", strtotime("+1 week"));
            $customer->save();

            $order_option = $this->getOrderOption();

            $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
            view()->share(['meta_title' => 'Monthly invoice', 'request_for' => 'Monthly invoice', 'record' => $orders, "customer" => $customer, 'paidAmount' => $orderTotal, 'orderTransaction' => $orderTransaction, 'order_option' => $order_option, 'invoiceId' => $invoiceId, 'sewoutPaidAmount' => $sewoutPaidAmount]);
            $pdf = PDF::loadView('monthly_invoice', [$orders, $orderTransaction, $orderTotal, $customer, $order_option, $invoiceId]);
            file_put_contents(storage_path() . '/app/' . $pdfName, $pdf->output());
            //$pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
            //return $pdf->stream();


            $monthlyInvoice = new MonthlyPaymentInvoice;
            $monthlyInvoice->customer_id = $customer['id'];
            $monthlyInvoice->invoice_no = $invoiceId;
            $monthlyInvoice->order_id = json_encode($orderIds);
            $monthlyInvoice->order_logs = json_encode($orderDetail);
            $monthlyInvoice->monthly_duration = $customer->payment_duration;
            $monthlyInvoice->invoice_type = 'auto';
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
            $notificationData['i_user_id'] = $customer->id;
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
                if ($customer->payment_duration == "monthly") {
                    $date = date("M", strtotime("-1 months", strtotime($old_next_payment_date))) . ' month';
                } else if ($customer->payment_duration == "weekly") {
                    $date = date("d, M", strtotime("-1 week", strtotime($old_next_payment_date))) . ' - ' . date("d, M", strtotime($old_next_payment_date)) . ' days';
                }
                $notificationData['v_message'] = $customer->v_cust_id . ' - Invoice paid for ' . $date;
                $notificationData['invoice_file'] = $files_name;
                $notificationData['is_payment_notification'] = '1';
                $this->saveNotifications($notificationData);
            }
            gc_collect_cycles();
            unlink(storage_path() . '/app/' . $pdfName);

            $date = '';
            if ($customer->payment_duration == "monthly") {
                $date = date("M", strtotime("-1 months", strtotime($old_next_payment_date)));
            } else if ($customer->payment_duration == "weekly") {
                $date = date("d, M", strtotime("-1 week", strtotime($old_next_payment_date))) . ' - ' . date("d, M", strtotime($old_next_payment_date)) . ' days';
            }
            $siteSettings = \App\Models\SiteSettings::first();
            if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                $mgClient = $this->getMailgunClient();
                $domain = $this->getMailgunDomain();
                $recipient = $customer->v_email;
                $recipient_cc = $customer->v_cc_email;
                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                $remainingAmount = (int) $orderTotal - (int) $orderTransaction->v_transaction_amount;
                $mail_result = $mgClient->messages()->send($domain, array(
                    'from' => SITE_NAME . ' ' . ORDER_UPDATE_EMAIL_ID,
                    'to' => $recipient,
                    'cc' => $recipient_cc,
                    'subject' => 'Payment Success',
                    'o:testmode' => $mode,
                    'template' => AUTO_PAYMENT_RECEIVED_FROM_CUSTOMER,
                    'v:USERNAME' => $customer->v_firstname,
                    'v:MONTH' => (string) $date,
                    'v:TOTAL_ORDERS' => (string) count($orderIds),
                    'v:TOTAL_AMOUNT' => (string) '$' . $orderTotal,
                    'v:AMOUNT_RECEIVED' => (string) '$' . $orderTransaction->v_transaction_amount,
                    'v:REMAINING_AMOUNT' => (string) '$' . $remainingAmount,
                    'v:INOICE_LINK' => SITE_URL . 'payment-details',
                ));
            }
            return "SUCCESS";
        } elseif ($status == 'failed') {
            //$customer = $value;
            $pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
            $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
            $year = date('Y');
            $month = date('m');
            $files_name = $year . '/' . $month . '/' . $pdfName;
            $order_option = $this->getOrderOption();
            $orderTotal = 0;
            view()->share(['meta_title' => 'Monthly invoice', 'request_for' => 'Monthly invoice', 'record' => $orders, "customer" => $customer, 'paidAmount' => $orderTotal, 'order_option' => $order_option, 'invoiceId' => $invoiceId, 'sewoutPaidAmount' => $sewoutPaidAmount]);
            $pdf = PDF::loadView('monthly_invoice', [$orders, $orderTotal, $customer, $order_option, $invoiceId, $sewoutPaidAmount]);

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
            $notificationData['i_user_id'] = $customer->id;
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
                $notificationData['v_message'] = $customer->v_cust_id . ' - Payment failed for Iinvoice #' . $invoiceId;
                $notificationData['is_payment_notification'] = '1';
                $notificationData['is_payment_failed'] = '1';
                $notificationData['invoice_file'] = $files_name;
                $this->saveNotifications($notificationData);
            }

            $siteSettings = \App\Models\SiteSettings::first();
            if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                $mgClient = $this->getMailgunClient();
                $domain = $this->getMailgunDomain();
                $recipient = $customer['v_email'];
                $recipient_cc = $customer['v_cc_email'];
                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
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

            return 'FAILED';
        }
    }

    /*     * @uses to download design file. 
     * @param $order_id of order's id.
     * @return download file.
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    public function downloadDesign($order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $order = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('v_order_id', $order_id)->first();

        if (isset($order->i_order_status_id)) {
            $allowDownload = false;
            if ($order['request_type'] == 'Embroidery') {
                $needToPay = $order->d_total_price - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
            } else if ($order['request_type'] == 'Vectors') {
                $needToPay = $order->d_total_price + $order->d_additional_cost - ($order->d_discount_amount !== null ? $order->d_discount_amount : 0);
            }
            $paidAmount = $order->getPaidAmount();

            if ($order->d_reopen_date !== null && $paidAmount > 0) {
                $allowDownload = true;
            }

            if (($order->i_order_status_id == '7' ) || ($order->i_order_status_id == '6' && $order->e_allow_without_payment == '1') || ($allowDownload) || ($order->e_upfront_payment == '1' && $paidAmount <= $needToPay)) {
                if (isset($order->design_files->v_designer_file) && Storage::exists($order->design_files->v_designer_file)) {
                    $ext = pathinfo(Storage::path($order->design_files->v_designer_file), PATHINFO_EXTENSION);
                    return Storage::download($order->design_files->v_designer_file, $order->design_files->v_designer_file_name);
                }
            }
        }

        Session::flash('order_general_error', 'Your request cannot be processed at this time. Please try again later. If this message persists, please <a href="' . SITE_URL . 'contact-us">contact us</a>');

        return redirect('/orders');
    }

    /*     * @uses to save comment. 
     * @param Request $request detail of comment.
     * @return array of comment detail .
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    public function saveComment(Request $request) {
        $data = $request->all();
        if ((isset($data['message_text']) || isset($data['attachments']) && count($data['attachments']) > 0) && isset($data['order_id'])) {
            $hashids = new Hashids();
            $order_id = $hashids->decode($data['order_id'])[0];
            $orderComment = new OrderComments;
            $orderComment->i_order_id = $order_id;
            $orderComment->v_comments = $data['message_text'];
            $orderComment->i_customer_id = auth()->guard('web')->user()->id;
            $orderComment->e_page = $data['page_type'];

            $total_attachment = OrderComments::where('i_order_id', $orderComment->i_order_id)->whereNotNull('v_attachments')->count();
            $order = Orders::find($orderComment->i_order_id);
            $record = Orders::with(['order_detail'])->where('id', $orderComment->i_order_id)->whereHas('order_detail')->first();
            $files_name = [];
            $original_name = [];
            if (isset($data['attachments']) && count($data['attachments']) > 0) {
                $attachments = $data['attachments'];
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();

                foreach ($attachments as $index => $file) {
//                            $filename = 'attach-' . str_random(5) . $index . '_' . $file->getClientOriginalName();
                    $cnt = ($index >= 1) ? $index : '';
                    $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $filePath = ORDER_FILES_PATH . '/' . $order->v_order_id . '/' . ATTACHMENT_FILE_PATH;
                    $files_name[] = $order->v_order_id . '/' . ATTACHMENT_FILE_PATH . '/' . $fileName;
                    $original_name[] = $file->getClientOriginalName();
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $fileName,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => S3_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    // $fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                    // $files_name[] = str_replace(ORDER_FILES_PATH . '/', '', $fileUrl);
//                            if ($file->move(ATTACHMENTS_PATH, $filename)) {
//                                $files_name[] = $filename;
//                            }
                }
                $orderComment->v_attachments = '["' . implode('","', $files_name) . '"]';
                $orderComment->v_attachment_name = '["' . implode('","', $original_name) . '"]';
            }

            if ($orderComment->save()) {
                $lastId = $orderComment->id - 1;
                $chatEvent['last_message_id'] = $lastId;
                $chatEvent['order_id'] = $order_id;
                $chatEvent['page_type'] = $data['page_type'];
                $chatEvent['request_from'] = 'Admin';
                $chatEvent['comment_for_which'] = 'New';
                event(new \App\Events\ChatMessage('AdminLatestChat', $chatEvent));
                $objEmailTemplate = EmailTemplate::find(4)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_ID]', $order->v_order_id, $strTemplate);
                $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                $strTemplate = str_replace('[COMMENT]', nl2br($orderComment->v_comments), $strTemplate);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . ($data['page_type'] == 'Order' ? 'order/detail/' : 'quotations/detail/') . $order->id, $strTemplate);

                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;

                $sendEmailData['subject'] = $subject;

                $attachments = [];
                $attachmentHtml = [];

                $attachment_mail_html = '';

                $attachment_name = [];
                $cnt_index = 0;
                $cntindex = 0;
                if ($total_attachment > 0) {
                    $cntindex = $total_attachment;
                }

                if (count($files_name) > 0) {
                    $attachment_mail_html = '<div class="attachments" style="margin-top: 5px;"><p style="line-height: 20px; margin-bottom: 5px;font-weight: bold;" >Attachments: </p>';
                    foreach ($files_name as $index => $file) {
                        //$attachments[] = S3_URL . ORDER_FILES_PATH . '/' . $file;
                        $cntindex = $cntindex + 1;
                        $nameArr = explode(".", $file);
                        $fileExt = strtolower(end($nameArr));
                        $nameArr = explode(".", $file);
                        if (count($nameArr) > 1 && Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $file)) {
                            $attachments[] = \App\Http\Controllers\AuthenticateController::getURI($file);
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
                                $attachmentHtml[] = '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;" /></a>' . '(' . $file_size . ')' . '<br><a href="' . $download_url . '" download="' . $dis_name . '" style="font-size: 13px;">' . $dis_name . '</a>';
                            } else {
                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                $dis_name = $order->v_order_id . '_' . $record->order_detail->v_design_name . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                $download_url = SITE_URL . 'get-image/' . $file . '/' . $dis_name;
                                $attachment_mail_html .= '<a href="' . S3_URL . ORDER_FILES_PATH . $file . '" download >' . $dis_name . '</a>';
                                $attachment_name[] = $dis_name;

                                $attachmentHtml[] = '<a href="' . $download_url . '" download="' . $dis_name . '" >' . $dis_name . '</a>';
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
                    $notificationData['i_user_id'] = $value;
                    $notificationData['is_chat_notification'] = 1;
                    $notificationData['e_rel_type'] = ($order->request_type == 'Embroidery') ? 'Embroidery Order' : 'Vector Order';
                    if (count($files_name) > 0) {
                        $notificationData['v_message'] = 'Sent attachment';
                    } else {
                        $notificationData['v_message'] = $orderComment->v_comments;
                    }
                    $this->saveNotifications($notificationData);
                }
                $returnData = [
                    'id' => $orderComment->id,
                    'v_comments' => $orderComment->v_comments,
                    'i_customer_id' => $orderComment->i_adminuser_id,
                    'created_at' => date('h:iA', strtotime($this->getTime($orderComment->created_at))) . ', Today',
                    'attachments' => $attachments,
                    'attach_name' => $attachment_name,
                    'attach_html' => $attachmentHtml
                ];

                return $returnData;
            }
        }

        return 'FALSE';
    }

    /*     * @uses to save comment. 
     * @param Request $request detail of comment.
     * @return array of comment .
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    public function getOrderPrice($data, $customer_level_id = '') {
        $price = 10;
        if ($data['request_type'] == 'Embroidery') {
            $priceSetting = \App\Models\PriceSettings::where('e_price_type', 'Embroidery Pricing')->where('i_application_id', $data['v_application'])->where('e_design_type', $data['e_design_type'])->first();
        } else if ($data['request_type'] == 'Vectors') {
            $priceSetting = PriceSettings::where('e_price_type', 'Vector Art Pricing')->where('i_application_id', $data['v_application'])->first();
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

    /*     * @uses to save comment. 
     * @param Request $request detail of comment.
     * @return array of comment .
     * @author 
     * @date datetime [Last Edited : 19/01/2021] */

    public function getAQuote() {
        $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();
        $order_option = $this->getOrderOption();
        $Data = $this->getEnableApplicationId('Embroidery');
        $enableApplicationId = $Data['enableApplicationId'];
        $priceSettings = $Data['priceSettings'];
        $checkOrderId = Orders::where('v_order_id', '22461')->first();
        if ($checkOrderId) {
            $checkOrderId = Orders::orderBy('id', 'desc')->first();
            $order_id = $checkOrderId->v_order_id += 1;
        } else {
            $order_id = 22461;
        }
        $hashids = new Hashids();

        return view('place-order', ['meta_title' => 'Get A Quote', 'order_option' => $order_option, 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'request_for' => 'Get A Quote', 'sewout_status' => $customer->is_sewout, 'order_id' => $hashids->encode($order_id)]);
    }

    public function editQuote($order_id) {
        $hashids = new Hashids();
        $id = $hashids->decode($order_id);
        if (!empty($id)) {
            $order_id = $hashids->decode($order_id)[0];
            $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->with(['order_status', 'order_detail'])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
            $applicationIds = [];
            $priceSettingQuery = [];
            if ($record['request_type'] == 'Embroidery') {
                $order_option = $this->getOrderOption();
                $Data = $this->getEnableApplicationId('Embroidery');
                $order_page = 'edit-order';
            } else if ($record['request_type'] == 'Vectors') {
                $order_option = $this->getVectorOrderOption();
                $Data = $this->getEnableApplicationId('Vectors');
                $order_page = 'edit-vector-order';
            }

            $enableApplicationId = $Data['enableApplicationId'];
            $priceSettings = $Data['priceSettings'];

            $applicationData = [];
            foreach ($enableApplicationId as $key => $val) {
                $application = OrderApplications::where('id', $val)->first();
                $applicationData[$key]['v_image'] = $application->v_image;
                $applicationData[$key]['v_active_image'] = $application->v_active_image;
            }
            $fabricData = [];
            if (isset($order_option['fabric']) && !empty($order_option['fabric'])) {
                foreach ($order_option['fabric'] as $val => $label) {
                    $fabric = OrderFabrics::where('id', $val)->first();
                    $fabricData[$val]['v_image'] = $fabric->v_image;
                }
            }

            $turnaroundData = [];
            foreach ($order_option['turnaround'] as $key => $val) {
                $turnaround = OrderTurnaround::where('id', $key)->first();
                $turnaroundData[$key]['v_image'] = $turnaround->v_image;
                $turnaroundData[$key]['v_active_image'] = $turnaround->v_active_image;
            }

            $customerLockDetail = CustomerLockDetail::where('customer_id', auth()->guard('web')->user()->id)->where('request_type', "Embroidery")->first();

            if (isset($record->i_order_status_id)) {
                return view($order_page, ['meta_title' => 'Edit Quote ' . $record->v_order_id, 'order_option' => $order_option, 'record' => $record, 'request_for' => 'Get A Quote', 'priceSettings' => $priceSettings, 'enableApplicationId' => $enableApplicationId, 'order_id' => $hashids->encode($order_id), 'turnaroundData' => $turnaroundData, 'fabricData' => $fabricData]);
            }

            Session::flash('order_general_error', 'Please try again later.');

            //return redirect('/quotations');
            return redirect('/orders');
        } else {
            return redirect('/orders');
        }
    }

    public function myQuotations() {
        return redirect('dashboard');
        $order_option = $this->getOrderOption();
        $query = new Orders;
        $query = $query->with(['order_status']);
        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_status', 'orders.i_order_status_id', '=', 'order_status.id');
        $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote');
        //        ->where('orders.is_delete', '0');

        $query = $query->select('orders.id as order_id', 'orders.created_at as order_created_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'orders.request_type', 'orders.d_total_price', 'orders.d_additional_cost', 'orders.d_discount_amount', 'orders.order_as', 'orders.is_delete', 'order_detail.v_design_name', 'order_detail.v_design', 'order_detail.quotation_images', 'order_detail.v_application', 'order_detail.is_quotation_update', 'order_detail.stitch_count', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ') as total_cost'));

        $query = $query->orderBy('orders.id', 'desc');
        $rec_per_page = REC_PER_PAGE;
        $recordsTotal = $query->count();
        $start = 0;

        $myQuotations = $query->skip(0)
                ->take($rec_per_page)
                ->get();

        $totalPages = ceil($recordsTotal / $rec_per_page);
        // $myQuotations = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->with(['order_status', 'order_detail', 'designer' => function($q) {
        //                 $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
        //             }])->whereHas('order_detail')->orderBy('created_at', 'desc')->get();

        return view('my-quotations', ['meta_title' => 'My Quotations', 'myQuotations' => $myQuotations, 'order_option' => $order_option, 'total_pages' => $totalPages, 'recordsTotal' => $recordsTotal]);
    }

    public function getQuoteAjaxData(Request $request) {
        return redirect('dashboard');
        if (auth()->guard('web')->check()) {
            $data = $request->all();
            $sortColumn = array('', 'v_order_id', 'order_detail.v_design_name', 'request_type', 'd_total_price', 'i_order_status_id', 'orders.created_at', 'orders.id');
            $query = new Orders;

            $query = $query->with(['order_status']);
            $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_status', 'orders.i_order_status_id', '=', 'order_status.id');

            $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote');
//        ->where('orders.is_delete', '0');

            $query = $query->select('orders.id as order_id', 'orders.created_at as order_created_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'orders.request_type', 'orders.d_total_price', 'orders.d_additional_cost', 'orders.d_discount_amount', 'orders.order_as', 'orders.is_delete', 'order_detail.v_design_name', 'order_detail.v_design', 'order_detail.quotation_images', 'order_detail.v_application', 'order_detail.is_quotation_update', 'order_detail.stitch_count', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ') as total_cost'));

            $keyword = $data['search']['value'];
            if ($keyword != '') {
                $query->Where(function ($q) use ($keyword) {
                    $q->orWhere('v_order_id', 'LIKE', '%' . $keyword . '%')->orWhere('order_detail.v_design_name', 'LIKE', '%' . $keyword . '%')->orWhere('request_type', 'LIKE', '%' . $keyword . '%')->orWhere('order_detail.v_design_name', 'LIKE', '%' . $keyword . '%')->orWhere('order_status.v_status', 'LIKE', '%' . $keyword . '%')->orWhere(DB::raw("(DATE_FORMAT(orders.created_at,'%d-%m-%Y'))"), 'LIKE', '%' . $keyword . '%')->OrWhere(DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ')'), 'LIKE', '%' . $keyword . '%');
                    if (str_contains('in-process', strtolower($keyword))) {
                        $q->orWhereIn('orders.i_order_status_id', [3, 5]);
                    }
                });
            }

            $rec_per_page = REC_PER_PAGE;
            if (isset($data['length'])) {
                if ($data['length'] == '-1') {
                    $rec_per_page = '';
                } else {
                    $rec_per_page = $data['length'];
                }
            }

            $sort_order = $data['order']['0']['dir'];
            $order_field = $sortColumn[$data['order']['0']['column']];
            if ($sort_order != '' && $order_field != '') {
                $query = $query->orderBy($order_field, $sort_order);
            } else {
                $query = $query->orderBy('orders.id', 'desc');
            }
            $recordsTotal = $query->count();
            $records = $query->skip($data['start'])
                    ->take($rec_per_page)
                    ->get();
            $records = $records->toArray();

            $recordsData = array();
            $orderOptions = $this->getOrderOption();
            $hashids = new Hashids();
            foreach ($records as $key => $val) {
                $index = 0;
                $recordsData[$key][$index++] = '';
                $recordsData[$key][$index++] = '<a class="order-id-ajax" href="' . SITE_URL . 'quotation/' . $hashids->encode($val['v_order_id']) . '">' . $val['v_order_id'] . '</a>';

//                        $designs = [];
//                        $designHtml = '';
//                        if ($val['v_design'] !== null && $val['v_design'] != '') {
////                    $designHtml .= '<span class="text-melco mr-3">Designs <span>';
//                            $designs = json_decode($val['v_design']);
//                        }
//                        foreach ($designs as $i => $design):
//                            if (file_exists(CUSTOMER_DESIGNS_PATH . $design)):
//                                if (in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png'])):
//                                    $designHtml .= '<a href="' . SITE_URL . CUSTOMER_DESIGNS_PATH . $design . '"  data-popup="lightbox"><img class="mr-1 mb-1" src="' . SITE_URL . CUSTOMER_DESIGNS_PATH . $design . '" style="width: 30px;" /></a>';
//                                else:
//                                    $designHtml.='<ul class="list list-unstyled mb-0">';
//                                    $designHtml .='<li class="font-size-lg"><i class="icon-arrow-right15 mr-2"></i><a href="' . SITE_URL . TEMP_FILES_PATH . $design . '" download="' . $design . '">' . $design . '</a></li>';
//                                    $designHtml .= '</ul>';
//                                endif;
//                            endif;
//                        endforeach;                
                $orderOptions = [];
                $application = '';
                if ($val['request_type'] == 'Embroidery') {
                    $orderOptions = $this->getOrderOption();
                } else if ($val['request_type'] == 'Vectors') {
                    $orderOptions = $this->getVectorOrderOption();
                }
                $application = '<span class="label label-sm label-primary" style="font-size: 13px;">' . $orderOptions['application'][$val['v_application']] . '</span>';
                $recordsData[$key][$index++] = $val['v_design_name'];
                $recordsData[$key][$index++] = "<span>" . $val['request_type'] . "</span><br/><span class='text-info-600 mt-5'>" . $application . "</span>";

                $recordsData[$key][$index++] = $val['total_cost'];
                $status = '';
                if ($val['is_delete'] == 1):
                    $status .= '<span class="badge badge-light"> Canceled </span>';
                else:
                    if ($val['i_order_status_id'] == 1) {
                        $status .= '<span class="badge badge-light"> New </span>';
                    } elseif ($val['i_order_status_id'] == 3 || $val['i_order_status_id'] == 5) {
                        $status .= '<span class="badge badge-light"> In-Process </span>';
                    }
                endif;
                $recordsData[$key][$index++] = $status;
                $recordsData[$key][$index++] = date('d-m-Y', strtotime($this->getTime($val['order_created_at'])));
                $v_order_id = $hashids->encode($val['v_order_id']);
                $action = '<td class="text-center">';
                if ($val['i_order_status_id'] == 5 && $val['stitch_count'] != 0 && $val['is_quotation_update'] == 1):
                    $action .= '<span class="display_quotations" id="display_quotations_' . $val['v_order_id'] . '" data-id="' . $v_order_id . '"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="15.5" viewBox="0 0 17 15.5"><path id="Path_264" data-name="Path 264" d="M18.19,11.049a4.926,4.926,0,0,0-6.095.337,4.708,4.708,0,0,0-.946,5.922H2.81A.8.8,0,0,1,2,16.513V3.795A.8.8,0,0,1,2.81,3h6L10.43,4.59h6.951a.8.8,0,0,1,.81.795v5.664Zm-1.619,3.079H19v1.59H16.571V18.5l-4.048-3.577,4.048-3.577Z" transform="translate(-2 -3)" fill="#637483"/></svg></span>';
                else:
                    $action .= '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path d="M12.414 5H21a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h7.414l2 2zM4 7v12h16V7H4z"/></svg>';
                endif;
                $action .= '</td>';
                $recordsData[$key][$index++] = $action;
            }

            $return_data['data'] = $recordsData;
            $return_data['recordsTotal'] = $recordsTotal;
            $return_data['recordsFiltered'] = $recordsTotal;

            return $return_data;
        }
    }

    public function getOrderAjaxData(Request $request, $status = '') {
        if (auth()->guard('web')->check()) {
            $data = $request->all();
            $sortColumn = array('', 'v_order_id', 'order_detail.v_design_name', 'request_type', 'd_total_price', 'i_order_status_id', '', 'orders.created_at', 'orders.id');
            $query = new Orders;

            $query = $query->with(['order_status']);
            $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->join('order_status', 'orders.i_order_status_id', '=', 'order_status.id')->leftJoin('order_design_files', function ($q) {
                $q->on('orders.id', '=', 'order_design_files.i_rel_id')->whereRaw('order_design_files.id IN (select MAX(a2.id) from order_design_files as a2 join orders as u2 on u2.id = a2.i_rel_id group by u2.id)');
            });
            $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
            });
//        ->where('orders.is_delete', '0');
            if ($status != '') {
                if ($status == 'ready')
                    $query->where('i_order_status_id', 6);
                elseif ($status == 'in-process')
                    $query->whereIn('i_order_status_id', [4, 5, 8, 10, 11, 13, 14]);
            }

            $query = $query->select('orders.id as order_id', 'orders.created_at as order_created_at', 'v_order_id', 'i_customer_id', 'i_designer_id', 'i_order_status_id', 'd_total_price', 'd_additional_cost', 'orders.request_type', 'orders.d_total_price', 'orders.d_additional_cost', 'orders.d_discount_amount', 'orders.order_as', 'orders.is_delete', 'order_detail.v_design_name', 'order_detail.v_design', 'orders.is_paid_order_reopend', 'orders.d_reopen_date', 'orders.e_upfront_payment', 'orders.e_allow_without_payment', 'order_detail.quotation_images', 'orders.d_reopen_date', 'orders.is_admin_cancelled_reopen', 'orders.reopen_remark', 'order_detail.v_application', 'order_design_files.v_designer_file', 'order_design_files.v_designer_file_name', 'order_design_files.v_designer_sample_file_name', 'order_design_files.v_designer_sample_file', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ') as total_cost'));
            $keyword = $data['search']['value'];
            if ($keyword != '') {
                $query->Where(function ($q) use ($keyword) {
                    $q->orWhere('v_order_id', 'LIKE', '%' . $keyword . '%')->orWhere('order_detail.v_design_name', 'LIKE', '%' . $keyword . '%')->orWhere('request_type', 'LIKE', '%' . $keyword . '%')->orWhere('order_detail.v_design_name', 'LIKE', '%' . $keyword . '%')->orWhere('order_status.v_status', 'LIKE', '%' . $keyword . '%')->orWhere(DB::raw("(DATE_FORMAT(orders.created_at,'%d-%m-%Y'))"), 'LIKE', '%' . $keyword . '%')->OrWhere(DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost)) - (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount))" . ')'), 'LIKE', '%' . $keyword . '%');
                    if (str_contains('in-process', strtolower($keyword))) {
                        $q->orWhereIn('orders.i_order_status_id', [2, 3, 4, 5, 8, 10, 11, 13, 14]);
                    }
//                    elseif (str_contains('EditRequestSent', strtolower(trim($keyword))) || str_contains('EditIn-Process', strtolower(trim($keyword))) || str_contains('EditCanceled', strtolower(trim($keyword)))) {
//                        $q->orWhereIn('orders.i_order_status_id', [6, 7]);
//                    }
                });
            }
//            $query = $query->groupBy('orders.id');
            $rec_per_page = REC_PER_PAGE;
            if (isset($data['length'])) {
                if ($data['length'] == '-1') {
                    $rec_per_page = '';
                } else {
                    $rec_per_page = $data['length'];
                }
            }

            $sort_order = $data['order']['0']['dir'];
            $order_field = $sortColumn[$data['order']['0']['column']];
            if ($sort_order != '' && $order_field != '') {
                $query = $query->orderBy($order_field, $sort_order);
            } else {
                $query = $query->orderBy('orders.id', 'desc');
            }
            $recordsTotal = $query->count();
            $records = $query->skip($data['start'])
                    ->take($rec_per_page)
                    ->get();
            $paidAmount = [];
            foreach ($records as $key => $val) {
                $val['paidAmount'] = $val->getPaidAmount();
            }
            $records = $records->toArray();
            $recordsData = array();

            $hashids = new Hashids();
            foreach ($records as $key => $val) {
                $index = 0;
                $recordsData[$key][$index++] = '';
                $recordsData[$key][$index++] = '<a class="order-id-ajax" href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '">' . $val['v_order_id'] . '</a>';
                $orderOptions = [];
                $application = '';
                if ($val['request_type'] == 'Embroidery') {
                    $orderOptions = $this->getOrderOption();
                } else if ($val['request_type'] == 'Vectors') {
                    $orderOptions = $this->getVectorOrderOption();
                }
                $application = '<span class="label label-sm label-primary" style="font-size: 13px;">' . $orderOptions['application'][$val['v_application']] . '</span>';
                $recordsData[$key][$index++] = $val['v_design_name'];
                $recordsData[$key][$index++] = "<span>" . $val['request_type'] . "</span><br/><span class='text-info-600'>" . $application . "</span>";

                $recordsData[$key][$index++] = $val['total_cost'];
                $status = '';
                if ($val['is_delete'] == 1):
                    $status .= '<span class="badge badge-light"> Canceled </span>';
                else:
                    if ($val['i_order_status_id'] == 1) {
                        $status .= '<span class="badge badge-light"> New </span>';
                    } elseif (in_array($val['i_order_status_id'], [2, 3, 4, 5, 8, 10, 11, 13, 14])) {
                        if ($val['d_reopen_date'] != null && $val['reopen_remark'] != '') {
                            if (in_array($val['i_order_status_id'], [5, 8, 10, 11, 13, 14])) {
                                $status .= '<span class="badge badge-light"> Edit In-Process </span>';
                            } else {
                                $status .= '<span class="badge badge-light"> Edit Request Sent </span>';
                            }
                        } else {
                            $status .= '<span class="badge badge-light"> In-Process </span>';
                        }
                    } elseif ($val['i_order_status_id'] == 6) {
                        if ($val['is_admin_cancelled_reopen'] == 1) {
                            $status .= '<span class="badge badge-light"> Edit Canceled </span>';
                        } else {
                            $status .= '<span class="badge badge-light"> Ready </span>';
                        }
                    } elseif ($val['i_order_status_id'] == 7) {
                        if ($val['is_admin_cancelled_reopen'] == 1) {
                            $status .= '<span class="text-success">$</span><span class="badge badge-light"> Edit Canceled </span>';
                        } else {
                            if ($val['is_paid_order_reopend'] == 1) {
                                $status .= '<span class="text-success">$</span><span class="badge badge-light"> Edit Request Sent </span>';
                            } elseif ($val['is_paid_order_reopend'] == 2) {
                                $status .= '<span class="text-success">$</span><span class="badge badge-light"> Edit In-Process </span>';
                            } elseif ($val['is_paid_order_reopend'] == 0) {
                                $status .= '<span class="badge badge-light"> Paid </span>';
                            }
                        }
                    }
                endif;
                $recordsData[$key][$index++] = $status;
//                $recordsData[$key][$index++] = $DdesignHtml . '' . $designHtml;
                $recordsData[$key][$index++] = date('d-m-Y', strtotime($this->getTime($val['order_created_at'])));
                $order_id = $hashids->encode($val['order_id']);
                $v_order_id = $hashids->encode($val['v_order_id']);
                $action = '<td class="text-center">';
                if ($val['i_order_status_id'] == 6 || ($val['i_order_status_id'] == 7 && $val['is_paid_order_reopend'] == 0 )):
                    $action .= '<span class="display_designs" id="display_designs_' . $val['v_order_id'] . '" data-id="' . $v_order_id . '"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="15.5" viewBox="0 0 17 15.5"><path id="Path_264" data-name="Path 264" d="M18.19,11.049a4.926,4.926,0,0,0-6.095.337,4.708,4.708,0,0,0-.946,5.922H2.81A.8.8,0,0,1,2,16.513V3.795A.8.8,0,0,1,2.81,3h6L10.43,4.59h6.951a.8.8,0,0,1,.81.795v5.664Zm-1.619,3.079H19v1.59H16.571V18.5l-4.048-3.577,4.048-3.577Z" transform="translate(-2 -3)" fill="#637483"/></svg></span>';
                else:
                    $action .= '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path d="M12.414 5H21a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h7.414l2 2zM4 7v12h16V7H4z"/></svg>';
                endif;
                $action .= '</td>';
                $recordsData[$key][$index++] = $action;
            }

            $return_data['data'] = $recordsData;
            $return_data['recordsTotal'] = $recordsTotal;
            $return_data['recordsFiltered'] = $recordsTotal;

            return $return_data;
        }
    }

    public function quotationDetail($order_id) {
        $hashids = new Hashids();
        $id = $hashids->decode($order_id);
        if (!empty($id)) {
            $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();
            $start_date = date('Y-m-d', strtotime($this->getTime(date('Y-m-d'))));
            $promocode = \App\Models\Promocodes::where('promocode_type', 'Sampling')->whereRaw("customer_id like '%" . auth()->guard('web')->user()->id . "%'")->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date)->where('e_status', '1')->first();
            $order_id = $hashids->decode($order_id)[0];
            $record_is_updated = Orders::where('v_order_id', $order_id)->where('e_request_type', 'Get A Quote')->first();
            $record_is_updated->is_updated = '0';
            $record_is_updated->save();
            $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->with(['order_status', 'order_sample_file', 'order_detail_design_file', 'order_payment_detail', 'customer', 'order_detail' => function ($q) {
                            $q->with(['order_application', 'order_fabric', 'order_stitch', 'order_thread', 'order_turnaround', 'order_format']);
                        }])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
            $important_notes = '';
            if (isset($record->order_detail->v_important_note) && $record->order_detail->v_important_note != '') {
                $important_note_id = explode(',', str_replace("'", '', $record->order_detail->v_important_note));
                $important_notes = orderImportantNotes::select('text')->findMany($important_note_id);
            }
            if (isset($record) && !empty($record)) {
                if ($record->request_type == "Embroidery") {
                    $order_option = $this->getOrderOption();
                } else if ($record->request_type == "Vectors") {
                    $order_option = $this->getVectorOrderOption();
                    /* $order_title = 'Vector Order Detail';
                      $order_view = 'vector-order-details'; */
                }
                if (isset($record->d_total_price)) {
                    $record->d_total_price = $record->d_total_price - ($record->d_discount_amount ? $record->d_discount_amount : 0);
                }
                $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $record->order_detail->v_application)->where('e_status', '1')->first();
                if ($priceSetting) {
                    $record->app_sewout_price = 0;
                    if ($priceSetting['sewout_price'] != '') {

                        $sewout_price = array();
                        $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                        if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
                            $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
                        }
                    }
                    $record->app_sewout_price = !empty($sewout_price) ? 1 : 0;
                } else {
                    $record->app_sewout_price = 0;
                }
                //pr($record,1);

                $paymentReceived = 0;
                $user = auth()->guard('web')->user();
                if ($user->e_allow_monthly_payment == 1) {
                    $transaction = orderTransactions::where('customer_id', $user->id)->whereRaw('json_contains(monthly_order_id, \'["' . $order_id . '"]\')')->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();
                    if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                        $todayDate = date("Y-m-d");
//                                                                                                                                                                        $days = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : DEFAULT_LIMIT;
//                                                                                                                                                                        $nextPaymentDate = date("Y-m-d", strtotime("+" . $days . " days", strtotime($user->next_payment_date)));
                        $date = "Y-m-" . DEFAULT_LIMIT;
                        $nextPaymentDate = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : date($date, strtotime('+1 month'));

                        if ($todayDate >= $nextPaymentDate) {
                            $paymentReceived = 1;
                        }
                    }
                }

                $order_title = 'Order Detail';
                $order_view = 'order-details';
                if (isset($record->i_order_status_id)) {
                    \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('i_order_id', $record->id)->update(['e_read' => '1']);
                    \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('is_payment_notification', '1')->update(['e_read' => '1']);
                    // OrderComments::where('i_order_id', $record->id)->whereNotNull('i_adminuser_id')->where('e_read', '0')->update(['e_read' => '1', 'e_read_time' => Carbon::now()]);

                    return view($order_view, ['meta_title' => $order_title . ' - ' . $record->v_order_id, 'title' => $order_title . $record->v_order_id, 'order_option' => $order_option, 'record' => $record, 'order_id' => $hashids->encode($order_id), 'id' => $hashids->encode($record->id), 'important_notes' => $important_notes, 'customer' => $customer, 'order_date' => $this->getTime($record->created_at), 'promocode' => $promocode, 'start_date' => $start_date, 'paymentReceived' => $paymentReceived]);
                }
            }
            Session::flash('order_general_error', 'Please try again later.');

            return redirect('/orders');
        } else {
            return redirect('/orders');
        }
        /* return redirect('dashboard');
          $hashids = new Hashids();
          $order_id = $hashids->decode($order_id)[0];
          $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->with(['order_status', 'order_detail'])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
          $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();

          if ($record->request_type == "Embroidery") {
          $order_option = $this->getOrderOption();
          $order_title = 'Quotation Detail';
          $order_view = 'quotation-details';
          } else if ($record->request_type == "Vectors") {
          $order_option = $this->getVectorOrderOption();
          $order_title = 'Vector Quotation Detail';
          $order_view = 'vector-quotation-details';
          }

          if (isset($record->i_order_status_id)) {
          \App\Models\Notifications::where('notifications.i_user_id', auth()->guard('web')->user()->id)->where('e_msg_sent_to', 'Customer')->where('e_read', '0')->where('i_order_id', $record->id)->update(['e_read' => '1']);
          OrderComments::where('i_order_id', $record->id)->whereNotNull('i_adminuser_id')->update(['e_read' => '1']);
          return view($order_view, ['title' => $order_title . $hashids->encode($order_id), 'order_option' => $order_option, 'record' => $record, 'order_id' => $hashids->encode($order_id), 'id' => $hashids->encode($record->id), 'order_date' => $this->getTime($record->created_at), 'sewout_status' => $customer->is_sewout]);
          }

          Session::flash('order_general_error', 'Your request cannot be processed at this time. Please try again later.');

          //return redirect('/quotations');
          return redirect('/orders'); */
    }

    public function quoteGenerateAsOrder($order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->with(['order_status', 'order_detail'])->where('v_order_id', $order_id)->first();

        if (isset($record->id)) {
            if ($record->request_type == 'Embroidery') {
                $order_option = $this->getOrderOption();
            } else if ($record->request_type == 'Vectors') {
                $order_option = $this->getVectorOrderOption();
            }
            $record->e_request_type = 'Place Order';
            $record->v_additional_cost_comments = null;
            $record->i_order_status_id = 1;
            $record->i_designer_id = null;
            $record->is_quotation_as_order = 1;
            if (isset($_GET['is_sewout']) && $_GET['is_sewout'] == 1) {
                $user = auth()->guard('web')->user();
                $sewout_mandatory_option = $user->sewout_mandatory_option;
                if ($user->is_sewout_mandatory == 1) {
                    $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $record->order_detail->v_application)->where('e_status', '1')->first();
                    if ($priceSetting) {
                        $record->is_sewout = 1;
                        $record->is_sewout_mandatory = '1';
                        $sewout_price = 0;
                        if ($priceSetting['sewout_price'] != '') {
                            $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                            if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
                                $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
                            }
                        }
                        if (!empty($sewout_price) && $sewout_mandatory_option != null) {
                            $record->sewout_price = (isset($sewout_price[$sewout_mandatory_option])) ? $sewout_price[$sewout_mandatory_option] : 0;
                            $record->d_total_price = $record->d_total_price + $record->sewout_price;
                        } else {
                            $record->sewout_price = 0;
                            $record->d_total_price = $record->d_total_price + $record->sewout_price;
                        }
                    }
                } else {
                    $record->is_sewout = (isset($_GET['is_sewout']) && $_GET['is_sewout'] == 1) ? 1 : 0;
                    $record->sewout_option_id = (isset($_GET['sewout_option'])) ? $_GET['sewout_option'] : null;
                    if ($record->is_sewout == 1) {
                        $record->sewout_price = (Session::has('sewout_price')) ? Session::get('sewout_price') : 0;
                    } else {
                        $record->sewout_price = 0;
                    }
                }
                //$record->is_sewout = 1;
            }
            $order_update = OrderUpdates::where('id', 1)->first();
            if (isset($order_update) && $order_update->is_active == 1) {
                $record->update_order = $order_update->text;
            }
//                                                                                                                                                                    pr($record, 1);
            if ($record->save()) {
                OrderComments::where('i_order_id', $record->id)->where('e_page', 'Quote')->update(['e_page' => 'Order']);

                $objEmailTemplate = EmailTemplate::find(24)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[ADMIN_ORDER_LINK]', ADMIN_URL . 'order/detail/' . $record->id, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', 'Admin', $strTemplate);
                $searchFields = ['[ORDER_DATE]', '[ORDER_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[DESIGN_TYPE]', '[TURNAROUND]', '[YOU_DESIGN]'];

                $designLink = '';
                $designs = [];
                if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                    $designs = json_decode($record->order_detail->v_design);
                    if (json_last_error() !== 0) {
                        $designs[] = $record->order_detail->v_design;
                    }
                }
                if (isset($designs) && !empty($designs)) {
                    if (intval($record->v_orderid) > LAST_ORDER) {
                        foreach ($designs as $index => $design) {
                            $cnt = ($index >= 1) ? $index : '';
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                            $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                            if (file_exists(CUSTOMER_DESIGNS_PATH . $design)) {
                                $designLink .= '<a href="' . $download_url . '" download="' . $filename . '">' . $filename . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
                            }
                        }
                    } else {
                        foreach ($designs as $index => $design) {
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            $download_url = SITE_URL . 'get-exist-image/' . $design;
                            if (Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design)) {
                                $designLink .= '<a href="' . $download_url . '" download="' . $design . '">' . $design . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
                            }
                        }
                    }
                }

                $fieldValues = [Carbon::createFromFormat('Y-m-d H:i:s', $record->created_at)->format('m-d-Y H:i A'), $record->v_order_id, $record->order_detail->v_design_name, $record->order_detail->v_po_number, $record->order_detail->e_design_type, $order_option['turnaround'][$record->order_detail->v_turnaround], $designLink];

                $strTemplate = str_replace($searchFields, $fieldValues, $strTemplate);
                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;
                $sendEmailData['subject'] = 'Your Quote has been generated as an Order - ' . $record->v_order_id . ' successfully.';
                $sendEmailData['email'] = NEW_ORDER_EMAIL_ID;
                $sendEmailData['strTemplate'] = $strTemplate;
                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);

                $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                foreach ($admins as $key => $value) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $record->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['i_user_id'] = $value;
                    $notificationData['v_message'] = 'Quote converted to order';
                    $this->saveNotifications($notificationData);

                    $this->saveOrderNotifications($notificationData);
                }
                $orderLog = [];
                $orderLog['i_order_id'] = $record->id;
                $orderLog['v_message'] = 'Quote converted to order';
                $orderLog['e_user_type'] = 'Customer';
                $orderLog['user_id'] = auth()->guard('web')->user()->id;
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
                $order_logs_file_name = [];
                $v_email_image = [];
                $designLink = '';
                $designLinkHref = '';
                if (isset($designs) && !empty($designs)) {
                    foreach ($designs as $index => $design) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            $cnt = ($index >= 1) ? $index : '';
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                            $original_file = Storage::disk('s3')->get(ORDER_FILES_PATH . '/' . $design);
                            $emailImageName = md5(uniqid(rand(), true) . microtime()) . '.' . $file_ext;
                            $original_files = file_put_contents(storage_path() . '/app/' . $emailImageName, $original_file);
                            $order_logs_file_name[] = $emailImageName;
                            $v_email_image[] = array(
                                'filePath' => storage_path() . '/app/' . $emailImageName,
                                'filename' => $filename,
                            );
                            $designLink .= '<a href="' . SITE_URL . 'get-image/' . $design . '/' . $filename . '" download="' . $filename . '">' . $filename . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
                        }
                    }
                }
                $order_detail_email = Orders::where('id', $record->id)->with(['order_detail'])->whereHas('order_detail')->first();
                // return $order_detail;
                if ($record->request_type == 'Embroidery') {
                    $orderOptionsCopy = $this->getOrderOption();
                } else if ($record->request_type == 'Vectors') {
                    $orderOptionsCopy = $this->getVectorOrderOption();
                }
                $order_detail_copy = view('admin.orders.copy_email_order_detail', ['record' => $order_detail_email, 'orderOptions' => $orderOptionsCopy])->render();

                $mgClient = $this->getMailgunClient();
                $domain = $this->getMailgunDomain();
                $recipient = NEW_ORDER_EMAIL_ID;
                $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                $result = $mgClient->messages()->send($domain, array(
                    'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                    'to' => $recipient,
                    'subject' => 'New Order - ' . $record->v_order_id,
                    'o:testmode' => $mode,
                    'template' => PLACE_ORDER_ADMIN,
                    'v:CONTENT' => $order_detail_copy,
                    'attachment' => $v_email_image
                ));
                if (isset($order_logs_file_name) && !empty($order_logs_file_name)) {
                    foreach ($order_logs_file_name as $index => $design) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            $email_image_name = explode('/', $design);
                            unlink(storage_path() . '/app/' . end($email_image_name));
                        }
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
                Session::remove('sewout_price');
                Session::flash('order_quote_success', 'Order ' . $record->v_order_id . ' generated.');
                return redirect('order/' . $hashids->encode($order_id));
                //return redirect('orders/')->with('order_detail',$hashids->encode($order_id));
            }
        }

        Session::flash('order_general_error', 'Please try again later.');

        //return redirect('/quotations');
        return redirect('/orders');
    }

    public function sendMailPlaceOrder($order) {
        if ($order->request_type == 'Embroidery') {
            $order_option = $this->getOrderOption();
        } else if ($order->request_type == 'Vectors') {
            $order_option = $this->getVectorOrderOption();
        }


// Send to Customer 
        $hashids = new Hashids();
        // $objEmailTemplate = EmailTemplate::find(2)->toArray();
        // $strTemplate = $objEmailTemplate['t_email_content'];
        // $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
        // $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
        // $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
        // $strTemplate = str_replace('[ORDER_DETAIL_LINK]', SITE_URL . 'order/' . $hashids->encode($order->v_order_id), $strTemplate);

        $searchFields = ['[ORDER_DATE]', '[ORDER_ID]', '[DESIGN_NAME]', '[PO_NUMBER]', '[DESIGN_TYPE]', '[TURNAROUND]', '[YOU_DESIGN]'];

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
        $order_logs_file_name = [];
        $v_email_image = [];
        $designLink = '';
        $designLinkHref = '';
        if (isset($designs) && !empty($designs)) {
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
        }
        $fieldValues = [Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at)->format('m-d-Y H:i A'), $order->v_order_id, $order->order_detail->v_design_name, $order->order_detail->v_po_number, $order->order_detail->e_design_type, $order_option['turnaround'][$order->order_detail->v_turnaround], $designLink];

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


        // $order_detail = Orders::where('id', $order->id)->with(['order_detail'])->whereHas('order_detail')->first();
        // // return $order_detail;
        // if ($order_detail['request_type'] == 'Embroidery') {
        //     $orderOptionsCopy = $this->getOrderOption();
        // } else if ($order_detail['request_type'] == 'Vectors') {
        //     $orderOptionsCopy = $this->getVectorOrderOption();
        // }
        // $order_detail_copy = view('admin.orders.copy_email_order_detail', ['record' => $order_detail, 'orderOptions' => $orderOptionsCopy])->render();
        // $mgClient = $this->getMailgunClient();
        // $domain = $this->getMailgunDomain();
        // $recipient = NEW_ORDER_EMAIL_ID;
        // $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
        // $result = $mgClient->messages()->send($domain, array(
        //     'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
        //     'to' => $recipient,
        //     'subject' => 'New Order - ' . $order_detail->v_order_id,
        //     'o:testmode' => $mode,
        //     'template' => PLACE_ORDER_ADMIN,
        //     'v:CONTENT' => $order_detail_copy,
        //     'attachment' => $v_email_image
        // ));
        // if (isset($designs) && !empty($designs)) {
        //     foreach ($designs as $index => $design) {
        //         if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
        //             $email_image_name = explode('/', $design);
        //             unlink(storage_path() . '/app/' . end($email_image_name));
        //         }
        //     }
        // }
        // if ($order->is_sewout == 1) {
        //     $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
        //     if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
        //         $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
        //         if(empty($resize_designs)) {
        //             $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
        //         } else {
        //             $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
        //         }
        //     } else {
        //         if ($order->order_detail->v_design_converted_file != '') {
        //             $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
        //             if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
        //                 $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs['0']);
        //             } else {
        //                 $generate_url = DEFAULT_IMAGE;
        //             }
        //         } else {
        //             $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
        //             $generate_url = DEFAULT_IMAGE;
        //         }
        //     }
        //     $mgClient = $this->getMailgunClient();
        //     $domain = $this->getMailgunDomain();
        //     $recipient = $order->customer->v_email;
        //     $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
        //     $total_price = ((($order->d_total_price + $order->sewout_price) + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));
        //     $result = $mgClient->messages()->send($domain, array(
        //         'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
        //         'to' => $recipient,
        //         'bcc' => NEW_ORDER_EMAIL_ID,
        //         'subject' => 'Order confirmation',
        //         'o:testmode' => $mode,
        //         'template' => ORDER_CONFIRMATION_WITH_SEWOUT,
        //         'v:USERNAME' => $order->customer->v_firstname,
        //         'v:ORDER_ID' => (string) $order->v_order_id,
        //         'v:ORDER_NAME' => $order->order_detail->v_design_name,
        //         'v:IMAGE_LINK' => (string) $generate_url,
        //         'v:TURNAROUND' => (string) $order->order_detail->order_turnaround->text,
        //         'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
        //         'v:SEWOUT_PRICE' => (string) $order->sewout_price,
        //         'v:ORDER_PRICE' => (string) $order->d_total_price,
        //         'v:TOTAL_PRICE' => '$' . ($total_price),
        //         'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
        //         'v:INVOICE_LINK' => SITE_URL . 'invoice/' . $hashids->encode($order->v_order_id),
        //     ));
        // } else {
        //     $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
        //     if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
        //         $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
        //         if(empty($resize_designs)) {
        //             $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
        //         } else {
        //             $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
        //         }
        //     } else {
        //         if ($order->order_detail->v_design_converted_file != '') {
        //             $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
        //             if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
        //                 $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs['0']);
        //             } else {
        //                 $generate_url = DEFAULT_IMAGE;
        //             }
        //         } else {
        //             $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
        //             $generate_url = DEFAULT_IMAGE;
        //         }
        //     }
        //     $mgClient = $this->getMailgunClient();
        //     $domain = $this->getMailgunDomain();
        //     $recipient = $order->customer->v_email;
        //     $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
        //     $total_price = (($order->d_total_price + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));
        //     $result = $mgClient->messages()->send($domain, array(
        //         'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
        //         'to' => $recipient,
        //         'bcc' => NEW_ORDER_EMAIL_ID,
        //         'subject' => 'Order confirmation',
        //         'o:testmode' => $mode,
        //         'template' => ORDER_CONFIRMATION,
        //         'v:USERNAME' => $order->customer->v_firstname,
        //         'v:ORDER_ID' => (string) $order->v_order_id,
        //         'v:ORDER_NAME' => $order->order_detail->v_design_name,
        //         'v:IMAGE_LINK' => (string) $generate_url,
        //         'v:TURNAROUND' => (string) $order->order_detail->order_turnaround->text,
        //         'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
        //         'v:TOTAL_PRICE' => '$' . $total_price,
        //         'v:ORDER_DETAIL_LINK' => SITE_URL . 'order/' . $hashids->encode($order->v_order_id),
        //     ));
        // }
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

        $order_logs_file_name = [];
        $v_email_image = [];
        $designLink = '';
        if (isset($designs) && !empty($designs)) {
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
        }
        $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
        foreach ($admins as $key => $value) {
            $notificationData = [];
            $notificationData['i_order_id'] = $order->id;
            $notificationData['e_msg_sent_to'] = 'Admin';
            $notificationData['e_rel_type'] = ($order->request_type == 'Embroidery') ? 'Embroidery Order' : 'Vector Order';
            $notificationData['i_user_id'] = $value;
            $notificationData['v_message'] = 'New quote request';
            // $this->saveNotifications($notificationData);

            $this->saveOrderNotifications($notificationData);
        }


        // $order_detail = Orders::where('id', $order->id)->with(['customer', 'order_status', 'payment_transaction', 'order_detail', 'order_status_history', 'admin_user_time_tracking', 'admin_users_time_tracking', 'designer_files', 'designer' => function($q) {
        //     $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
        // }, 'order_comments' => function($q) {
        //     $q = $q->select('id', 'i_order_id', 'i_customer_id', 'i_adminuser_id', 'v_comments', 'v_edit_comments', 'v_attachments', 'e_page', 'e_read', 'created_at')->orderBy('created_at', 'asc')->with('support:v_firstname,v_lastname');
        // }])->whereHas('order_detail')->first();
        // if ($order_detail['request_type'] == 'Embroidery') {
        //     $orderOptionsCopy = $this->getOrderOption();
        // } else if ($order_detail['request_type'] == 'Vectors') {
        //     $orderOptionsCopy = $this->getVectorOrderOption();
        // }
        // $order_detail_copy = view('admin.orders.copy_email_order_detail', ['record' => $order_detail, 'orderOptions' => $orderOptionsCopy])->render();
        // $mgClient = $this->getMailgunClient();
        // $domain = $this->getMailgunDomain();
        // $recipient = NEW_ORDER_EMAIL_ID;
        // $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
        // $result = $mgClient->messages()->send($domain, array(
        //     'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
        //     'to' => $recipient,
        //     'subject' => 'New Quote - ' . $order_detail->v_order_id,
        //     'o:testmode' => $mode,
        //     'template' => PLACE_ORDER_ADMIN,
        //     'v:CONTENT' => $order_detail_copy,
        //     'attachment' => $v_email_image
        // ));
        // if (isset($designs) && !empty($designs)) {
        //     foreach ($designs as $index => $design) {
        //         if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
        //             $email_image_name = explode('/', $design);
        //             unlink(storage_path() . '/app/' . end($email_image_name));
        //         }
        //     }
        // }
        // $fieldValues = [Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at)->format('m-d-Y H:i A'), $order->v_order_id, $order->order_detail->v_design_name, $order->order_detail->v_po_number, $order->order_detail->e_design_type, $order_option['turnaround'][$order->order_detail->v_turnaround], $designLink];
        //     $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
        //     if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
        //         $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
        //         if(empty($resize_designs)) {
        //             $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
        //         } else {
        //             $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
        //         }
        //     } else {
        //         if ($order->order_detail->v_design_converted_file != '') {
        //             $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
        //             if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
        //                 $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs['0']);
        //             } else {
        //                 $generate_url = DEFAULT_IMAGE;
        //             }
        //         } else {
        //             $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
        //             $generate_url = DEFAULT_IMAGE;
        //         }
        //     }
        //     $mgClient = $this->getMailgunClient();
        //     $domain = $this->getMailgunDomain();
        //     $recipient = $order->customer->v_email;
        //     $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
        //     $total_price = (($order->d_total_price + ((isset($order->d_additional_cost) && $order->d_additional_cost != '' ) ? $order->d_additional_cost : 0)) - ((isset($order->d_discount_amount) && $order->d_discount_amount != '' ) ? $order->d_discount_amount : 0));
        //     $result = $mgClient->messages()->send($domain, array(
        //         'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
        //         'to' => $recipient,
        //         'bcc' => NEW_ORDER_EMAIL_ID,
        //         'subject' => 'Quote request recieved for order #' . $order->v_order_id,
        //         'o:testmode' => $mode,
        //         'template' => QUOTE_REQUEST_CONFIRMED,
        //         'v:USERNAME' => $order->customer->v_firstname,
        //         'v:ORDER_ID' => (string) $order->v_order_id,
        //         'v:ORDER_NAME' => $order->order_detail->v_design_name,
        //         'v:IMAGE_LINK' => (string) $generate_url,
        //         'v:TURNAROUND' => (string) $order->order_detail->order_turnaround->text,
        //         'v:DESIGN_TYPE' => $order->order_detail->e_design_type,
        //         'v:ORDER_PRICE' => '$' . $total_price,
        //         'v:ORDER_DETAIL_LINK' => SITE_URL . 'quotation/' . $hashids->encode($order->v_order_id),
        //     ));
// Send to Admin
        // $objEmailTemplate = EmailTemplate::find(17)->toArray();
        // $strTemplate = $objEmailTemplate['t_email_content'];
        // $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
        // $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
        // $strTemplate = str_replace('[ADMIN_ORDER_LINK]', ADMIN_URL . 'order/detail/' . $order->id, $strTemplate);
        // $strTemplate = str_replace($searchFields, $fieldValues, $strTemplate);
        // $sendEmailData['from'] = CONTACT_EMAIL_ID;
        // $sendEmailData['from_name'] = SITE_NAME;
        // $sendEmailData['subject'] = $objEmailTemplate['v_template_subject'];
        // $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
        // $sendEmailData['email'] = NEW_ORDER_EMAIL_ID;
        // $sendEmailData['strTemplate'] = $email_body;
        // $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
        // dispatch($sendEmail);
    }

    public function getLatestChat(Request $request) {

        if (auth()->guard('web')->check() || auth()->guard('admin')->check()) {
            $data = $request->all();
            $latestComment = [];
            $order = [];
            if (isset($data['order_id'])) {
                $hashids = new Hashids();
                $data['order_id'] = $hashids->decode($data['order_id'])[0];
                $query = OrderComments::where('i_order_id', $data['order_id'])->where('e_page', $data['page_type'])->where('comment_for', 'Customer');

                if (isset($data['last_message_id']) && $data['last_message_id'] > 0) {
                    $query = $query->where('id', '>', $data['last_message_id']);
                }

// $query->orderBy('id', 'asc')->update(['e_read' => '1']);
                $records = $query->get();
                $records = $records->toArray();
            }
            $total_attachment = OrderComments::where('i_order_id', $data['order_id'])->whereNotNull('v_attachments')->count();
            $order = Orders::where('id', $data['order_id'])->first();
            $order_name = Orders::with(['order_detail'])->where('id', $data['order_id'])->whereHas('order_detail')->first();
            if (auth()->guard('web')->check()) {
                if (isset($records) && !empty($records)) {
                    foreach ($records as $key => $value) {
                        if ($data['request_from'] == 'Admin') {
                            if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                $messageClass = 'you';
                            } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                $messageClass = 'you';
                            } else {
                                $messageClass = 'me';
                            }
                        } else if ($data['request_from'] == 'Support') {
                            if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                $messageClass = 'me';
                            } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                $messageClass = 'you';
                            } else {
                                $messageClass = 'you';
                            }
                        } else if ($data['request_from'] == 'Designer') {
                            if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                $messageClass = 'me';
                            } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                $messageClass = 'you';
                            } else {
                                $messageClass = 'you';
                            }
                        } else {
                            $messageClass = $value['i_customer_id'] !== null ? 'media-chat-item-reverse' : '';
                        }
                        $value['messageClass'] = $messageClass;
                        $value['message_time'] = (date('d-m-Y') == date('d-m-Y', strtotime($value['created_at']))) ? date('h:iA', strtotime($this->getTime($value['created_at']))) . ', Today' : date('h:iA, m/d/Y', strtotime($this->getTime($value['created_at'])));

                        $attachments = [];
                        $attachments_name = [];
                        if ($value['v_attachments'] !== null && $value['v_attachments'] != '') {
                            $attachments = json_decode($value['v_attachments']);
                            $attachments_name = json_decode($value['v_attachment_name']);
                        }

                        $attachmentHtml = '';
                        $cntindex = 0;
                        if ($total_attachment > 0) {
                            $cntindex = $total_attachment - 1;
                        }
                        if (count($attachments) > 0) {
                            $attachmentHtml = '<div class="media-chat-item attachments mt-1">';
                            if (intval($order->v_order_id) > LAST_ORDER) {
                                foreach ($attachments as $index => $design) {
                                    if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                        $cntindex = $cntindex + 1;
                                        $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                        if ($file_size >= 1048576) {
                                            $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                        } else {
                                            $file_size = number_format($file_size / 1024, 2) . ' KB';
                                        }
                                        $nameArr = explode(".", $design);
                                        //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                        if (count($nameArr) > 1) {
                                            $cnt_index = ($index >= 1) ? '_' . $index : '';
                                            $ext = strtolower(end($nameArr));
                                            $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                            $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                            if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>(' . $file_size . ')' . '<br><a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a>';
                                            } else {
                                                $attachmentHtml .= '<a href="' . $download_url . '" download >' . $dis_name . '</a>' . '(' . $file_size . ')';
                                                $attachment_name[] = $dis_name;
                                            }
                                            //$attachmentHtml .= '<br><br>';
                                        }
                                    }
                                }
                            } else {
                                foreach ($attachments as $index => $design) {
                                    if (Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                        $cntindex = $cntindex + 1;
                                        $nameArr = explode(".", $design);
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists_attachment');
                                        $ext = strtolower(end($nameArr));
                                        $cnt_index = ($index >= 1) ? '_' . $index : '';
                                        $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                        if (Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design)) {
                                            $file_size = Storage::disk('s3')->size(ATTACHMENT_FILE_EXIST_PATH . '/' . $design);
                                            $download_url = SITE_URL . 'get-exist-image/' . $design . '/' . ATTACHMENT_FILE_EXIST_PATH;
                                        } else if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                            $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                        }
                                        if ($file_size >= 1048576) {
                                            $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                        } else {
                                            $file_size = number_format($file_size / 1024, 2) . ' KB';
                                        }
                                        if (count($nameArr) > 1) {
                                            $ext = strtolower(end($nameArr));
                                            if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                if ($order->v_order_id > LAST_OLD_ORDER) {
                                                    $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>(' . $file_size . ')' . '<br><a href="' . $download_url . '" download style="font-size: 13px;">' . $design . '</a>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a>' . '(' . $file_size . ')';
                                                }
                                            } else {
                                                $attachmentHtml .= '<a href="' . $download_url . '" download >' . $design . '</a>' . '(' . $file_size . ')';
                                            }
                                            //$attachmentHtml .= '<br><br>';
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
            } else if (auth()->guard('admin')->check()) {
                if (auth()->guard('admin')->user()->e_user_type == "Admin" || auth()->guard('admin')->user()->e_user_type == "Support") {
                    if (isset($records) && !empty($records)) {
                        foreach ($records as $key => $value) {
                            $messageClass = '';
                            if ($data['request_from'] == 'Admin') {
                                if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                    $messageClass = 'you';
                                } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                    $messageClass = 'you';
                                } else {
                                    $messageClass = 'me';
                                }
                            } else if ($data['request_from'] == 'Support') {
                                if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                    $messageClass = 'me';
                                } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                    $messageClass = 'you';
                                } else {
                                    $messageClass = 'you';
                                }
                            } else if ($data['request_from'] == 'Designer') {
                                if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                    $messageClass = 'me';
                                } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                    $messageClass = 'you';
                                } else {
                                    $messageClass = 'you';
                                }
                            } else {
                                $messageClass = $value['i_customer_id'] !== null ? 'me' : 'you';
                            }
                            $value['messageClass'] = $messageClass;
                            $value['message_time'] = date('d-m-Y') == date('d-m-Y', strtotime($value['created_at'])) ? date('h:iA', strtotime($value['created_at'])) . ', Today' : date('h:iA, Y-m-d', strtotime($value['created_at']));
                            if (auth()->guard('admin')->check() && in_array(auth()->guard('admin')->user()->e_user_type, ['Designer'])) {
                                $comments = preg_replace('/\$\w+\s*/i', '*** ', $value['v_comments']);
                                if ($comments != '' && $comments != null) {
                                    $value['v_comments'] = $comments;
                                } else {
                                    $value['v_comments'] = '';
                                }
                            }

                            $attachments = [];
                            if ($value['v_attachments'] !== null && $value['v_attachments'] != '') {
                                $attachments = json_decode($value['v_attachments']);
                            }

                            $attachmentHtml = '';
                            $attachment_name = [];
                            $cntindex = 0;
                            if ($total_attachment > 0) {
                                $cntindex = $total_attachment - 1;
                            }
                            if (count($attachments) > 0) {
                                $attachmentHtml = '<div class="bubble ' . $messageClass . '" id=""><div class="attachments margin-top-5">';
                                if (intval($order->v_order_id) > LAST_ORDER) {
                                    foreach ($attachments as $index => $design) {
                                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                            $cntindex = $cntindex + 1;
                                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                            if ($file_size >= 1048576) {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            } else {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            $nameArr = explode(".", $design);
                                            if (count($nameArr) > 1) {
                                                $ext = strtolower(end($nameArr));
                                                //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                                $ext = strtolower(end($nameArr));
                                                $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                                $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                    $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>';
                                                    if ($data['request_from'] == 'Admin' && $value['v_edit_attachment'] == '' && $value['i_customer_id'] != '') {
                                                        $attachmentHtml .= '<a class="edit btn default btn-sm yellow-gold mb5 chat_edit" rel="" href="#" title="Edit" data-toggle="modal" data-target="#chatEditModal" data-img-msg="' . $design . '" data-msg="' . $generate_url . '" data-id="' . $value['id'] . '" data-type="attachment" id="attach_edit_' . $value['id'] . '"><i class="fa fa-paper-plane"></i> </a>';
                                                    }
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a><br>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="margin-right: 5px;font-size: 15px;">' . $dis_name . '</a><br>';
                                                    if ($data['request_from'] == 'Admin' && $value['v_edit_attachment'] == '' && $value['i_customer_id'] != '') {
                                                        $attachmentHtml .= '<a class="edit btn default btn-sm yellow-gold mb5 chat_edit" rel="" href="#" title="Edit" data-toggle="modal" data-target="#chatEditModal" data-img-msg="' . $design . '" data-msg="' . $generate_url . '" data-id="' . $value['id'] . '" data-type="attachment" id="attach_edit_' . $value['id'] . '"><i class="fa fa-paper-plane"></i> </a><br>';
                                                    }
                                                    $attachment_name[] = $dis_name;
                                                }
                                                //$attachmentHtml .= '<br><br>';
                                            }
                                        }
                                    }
                                } else {
                                    foreach ($attachments as $index => $design) {
                                        if (Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                            $cntindex = $cntindex + 1;
                                            $nameArr = explode(".", $design);
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists_attachment');
                                            $ext = strtolower(end($nameArr));
                                            $cnt_index = ($index >= 1) ? '_' . $index : '';
                                            $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                            if (Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design)) {
                                                $file_size = Storage::disk('s3')->size(ATTACHMENT_FILE_EXIST_PATH . '/' . $design);
                                                $download_url = SITE_URL . 'get-exist-image/' . $design . '/' . ATTACHMENT_FILE_EXIST_PATH;
                                            } else if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                                $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                                $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                            }
                                            if ($file_size >= 1048576) {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            } else {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            if (count($nameArr) > 1) {
                                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                    // $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>';
                                                    if ($data['request_from'] == 'Admin' && $value['v_edit_attachment'] == '' && $value['i_customer_id'] != '') {
                                                        if ($order->v_order_id > LAST_OLD_ORDER) {
                                                            $attachmentHtml .= '<a class="edit btn default btn-sm yellow-gold mb5 chat_edit" rel="" href="#" title="Edit" data-toggle="modal" data-target="#chatEditModal" data-img-msg="' . $design . '" data-msg="' . $generate_url . '" data-id="' . $value['id'] . '" data-type="attachment" id="attach_edit_' . $value['id'] . '"><i class="fa fa-paper-plane"></i> </a>';
                                                        }
                                                    }
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a><br>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="margin-right: 5px;font-size: 15px;">' . $dis_name . '</a><br>';
                                                    if ($data['request_from'] == 'Admin' && $value['v_edit_attachment'] == '' && $value['i_customer_id'] != '') {
                                                        $attachmentHtml .= '<a class="edit btn default btn-sm yellow-gold mb5 chat_edit" rel="" href="#" title="Edit" data-toggle="modal" data-target="#chatEditModal" data-img-msg="' . $design . '" data-msg="' . $generate_url . '" data-id="' . $value['id'] . '" data-type="attachment" id="attach_edit_' . $value['id'] . '"><i class="fa fa-paper-plane"></i> </a><br>';
                                                    }
                                                    $attachment_name[] = $dis_name;
                                                }
                                                //$attachmentHtml .= '<br><br>';
                                            }
                                        }
                                    }
                                }

                                $attachmentHtml .= '</div></div>';
                            }

                            $value['attachmentHtml'] = $attachmentHtml;

                            $latestComment[] = $value;
                        }
                    }
                } else if (auth()->guard('admin')->user()->e_user_type == "Designer") {
                    $cntindex = 0;
                    if (isset($records) && !empty($records)) {
                        foreach ($records as $key => $value) {
                            $messageClass = '';
                            $messageName = '';
                            if ($data['request_from']) {
                                if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                    $messageClass = 'me';
                                    $messageName = 'Designer';
                                } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                    $messageClass = 'you';
                                    $messageName = 'Customer';
                                } else {
                                    $messageClass = 'you';
                                    $messageName = 'You';
                                }
                            } else {
                                $messageClass = $value['i_customer_id'] !== null ? 'me' : 'you';
                                $messageName = $value['i_customer_id'] == null ? 'Support' : 'Customer';
                            }
                            $value['messageClass'] = $messageClass;
                            $value['messageName'] = $messageName;
                            $value['message_time'] = date('d-m-Y') == date('d-m-Y', strtotime($value['created_at'])) ? date('h:iA', strtotime($value['created_at'])) . ', Today' : date('h:iA, Y-m-d', strtotime($value['created_at']));
                            if (auth()->guard('admin')->check() && in_array(auth()->guard('admin')->user()->e_user_type, ['Designer'])) {
                                $comments = preg_replace('/\$\w+\s*/i', '*** ', $value['v_edit_comments']);
                                if ($comments != '' && $comments != null) {
                                    $value['v_edit_comments'] = $comments;
                                } else {
                                    $value['v_edit_comments'] = '';
                                }
                            }

                            $attachments = [];
                            if ($value['v_edit_attachment'] !== null && $value['v_edit_attachment'] != '') {
                                if (trim($value['v_edit_attachment']) != '') {
                                    $attachments = json_decode($value['v_edit_attachment']);
                                }
                            }

                            $attachmentHtml = '';
                            $attachment_name = [];

                            if (count($attachments) > 0) {
                                $attachmentHtml = '<div class="bubble ' . $messageClass . '" id=""><div class="attachments margin-top-5">';
                                if (intval($order->v_order_id) > LAST_ORDER) {
                                    $cntindex = $cntindex + 1;
                                    foreach ($attachments as $index => $design) {
                                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {

                                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                            if ($file_size >= 1048576) {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            } else {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            $nameArr = explode(".", $design);
                                            if (count($nameArr) > 1) {
                                                $ext = strtolower(end($nameArr));
                                                //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                                $ext = strtolower(end($nameArr));
                                                $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                                $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                    $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>';
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a><br>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="margin-right: 5px;font-size: 15px;">' . $dis_name . '</a><br>';
                                                    $attachment_name[] = $dis_name;
                                                }
                                                //$attachmentHtml .= '<br><br>';
                                            }
                                        }
                                    }
                                } else {
                                    $cntindex = $cntindex + 1;
                                    foreach ($attachments as $index => $design) {
                                        if (Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design)) {

                                            $file_size = Storage::disk('s3')->size(ATTACHMENT_FILE_EXIST_PATH . '/' . $design);
                                            if ($file_size >= 1048576) {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            } else {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            $nameArr = explode(".", $design);
                                            if (count($nameArr) > 1) {
                                                $ext = strtolower(end($nameArr));
                                                //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                $generate_url = S3_URL . ATTACHMENT_FILE_EXIST_PATH . '/' . $design;
                                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                                $ext = strtolower(end($nameArr));
                                                $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                                $download_url = SITE_URL . 'get-exist-image/' . $design . '/' . ATTACHMENT_FILE_EXIST_PATH;
                                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                    // $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>';
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a><br>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="margin-right: 5px;font-size: 15px;">' . $dis_name . '</a><br>';
                                                    $attachment_name[] = $dis_name;
                                                }
                                                //$attachmentHtml .= '<br><br>';
                                            }
                                        }
                                    }
                                }

                                $attachmentHtml .= '</div></div>';
                            }

                            $value['attachmentHtml'] = $attachmentHtml;

                            $latestComment[] = $value;
                        }
                    }
                }
            }
            return $latestComment;
        }
    }

    public function orderUpdateLog($oldData, $newData, $page, $requestData = "") {
        if ($oldData->request_type == 'Embroidery') {
            $order_option = $this->getOrderOption();
            $array1 = [
                'v_design' => $oldData->order_detail->v_design,
                'v_suporting_design1' => $oldData->order_detail->v_suporting_design1,
                'v_suporting_design2' => $oldData->order_detail->v_suporting_design2,
                'v_design_name' => $oldData->order_detail->v_design_name,
                'v_po_number' => $oldData->order_detail->v_po_number,
                'e_dimensions_type' => $oldData->order_detail->e_dimensions_type,
                'd_dimensions_width' => $oldData->order_detail->d_dimensions_width,
                'd_dimensions_height' => $oldData->order_detail->d_dimensions_height,
                'e_design_type' => $oldData->order_detail->e_design_type,
                'v_important_note' => $oldData->order_detail->v_important_note,
                'e_include_background_color' => $oldData->order_detail->e_include_background_color,
                'v_no_of_design_colors' => $oldData->order_detail->v_no_of_design_colors,
                'v_turnaround' => $oldData->order_detail->v_turnaround,
                'v_stitch' => $oldData->order_detail->v_stitch,
                'v_application' => $oldData->order_detail->v_application,
                'v_fabric' => $oldData->order_detail->v_fabric,
                'v_thread' => $oldData->order_detail->v_thread,
                'v_applique' => $oldData->order_detail->v_applique,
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
                'e_design_type' => $newData->order_detail->e_design_type,
                'v_important_note' => $newData->order_detail->v_important_note,
                'e_include_background_color' => $newData->order_detail->e_include_background_color,
                'v_no_of_design_colors' => $newData->order_detail->v_no_of_design_colors,
                'v_turnaround' => $newData->order_detail->v_turnaround,
                'v_stitch' => $newData->order_detail->v_stitch,
                'v_application' => $newData->order_detail->v_application,
                'v_fabric' => $newData->order_detail->v_fabric,
                'v_thread' => $newData->order_detail->v_thread,
                'v_applique' => $newData->order_detail->v_applique,
                't_comments' => $newData->order_detail->t_comments,
            ];

            $staticFields = ['v_design_name' => 'Design Name', 'v_po_number' => 'PO Number', 'd_dimensions_width' => 'Dimensions Width', 'd_dimensions_height' => 'Dimensions Heigth', 'e_dimensions_type' => 'Dimensions Type', 'e_design_type' => 'Design Type', 'e_include_background_color' => 'Include the background colour?', 'v_applique' => 'Applique', 't_comments' => 'Comments'];
        } else if ($oldData->request_type == 'Vectors') {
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

            $staticFields = ['v_design_name' => 'Design Name', 'v_po_number' => 'PO Number', 'd_dimensions_width' => 'Dimensions Width', 'd_dimensions_height' => 'Dimensions Heigth', 'e_dimensions_type' => 'Dimensions Type', 'e_include_background_color' => 'Include the background colour?', 'v_printing_process' => 'Printing Process', 'v_format' => 'Format', 'v_color' => 'Color', 'v_other_color' => 'Other Color', 't_comments' => 'Comments'];
        }

        $result = array_diff($array2, $array1);
//                                                                                                                                                                pr($result, 1);
        if (count($result) > 0) {
            $newData->is_edited = '1';
            $newData->save();

// Send to Admin
            $objEmailTemplate = EmailTemplate::find(18)->toArray();
            $strTemplate = $objEmailTemplate['t_email_content'];
            $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
            $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
            $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL . 'order/detail/' . $newData->id, $strTemplate);

            $sendEmailData['from'] = CONTACT_EMAIL_ID;
            $sendEmailData['from_name'] = SITE_NAME;
            $sendEmailData['subject'] = str_replace('[ORDER_ID]', $newData->v_order_id, $objEmailTemplate['v_template_subject']);

            $updatedFieldHtml = '<table bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;max-width:640px;width:99%;margin-left: 10px;"> <tbody>';

            $fieldTitle = $fieldValue = '';
            $order_logs_file_name = [];
            $index = 1;

            foreach ($result as $key => $value) {
                $fieldTitle = $fieldValue = '';

                if (isset($staticFields[$key])) {
                    $fieldValue = $value;
                    $fieldTitle = $staticFields[$key];
                } else if ($key == 'v_design') {
                    $designs = json_decode($value);
                    $order_logs_file_name = [];

                    if (json_last_error() !== 0) {
                        $designs[] = $value;
                    }
                    foreach ($designs as $index => $design) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                            $cnt = ($index >= 1) ? $index : '';
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            $filename = $newData->v_order_id . '-' . str_replace(' ', '', $newData->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                            $order_logs_file_name[] = $filename;
                            $fieldValue .= '<a href="' . SITE_URL . 'get-image/' . $design . '/' . $filename . '" download="' . $filename . '">' . $filename . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
                        }
                    }
                    $fieldTitle = 'Design';
                } else if ($key == 'v_suporting_design1' || $key == 'v_suporting_design2') {
                    $designs = [];
                    if ($value !== null && $value != '') {
                        $designs = json_decode($value);
                        if (json_last_error() !== 0) {
                            $designs[] = $value;
                        }
                    }

                    foreach ($designs as $index => $design) {
                        if (Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design)) {
                            $cnt = ($index >= 1) ? $index : '';
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            $filename = $newData->v_order_id . '-' . str_replace(' ', '', $newData->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                            //$order_logs_file_name[] = $filename;
                            $download_url = SITE_URL . 'get-exist-image/' . $design;
                            $fieldValue .= '<a href="' . $download_url . '" download="' . $design . '">' . $design . '</a>' . (count($designs) == ($index + 1) ? '' : ', ');
                        }
                    }

                    $fieldTitle = 'Suporting Design file ' . (($key == 'v_suporting_design1') ? '1' : '2');
                } else if ($key == 'v_important_note') {
                    $fieldValue = '';
                    $important_note = explode(',', str_replace("'", '', $value));
                    foreach ($important_note as $index => $value) {
                        if (isset($order_option['importantNote'][$value])) {
                            $fieldValue .= '- ' . $order_option['importantNote'][$value] . (($index + 1) == count($important_note) ? '' : '<br>');
                        }
                    }
                    $fieldTitle = 'Important Note';
                } else if ($key == 'v_turnaround') {
                    $fieldValue = $order_option['turnaround'][$value];
                    $fieldTitle = 'Turnaround';
                } else if ($key == 'v_stitch') {
                    $fieldValue = $order_option['stitch'][$value];
                    $fieldTitle = 'Stitch';
                } else if ($key == 'v_application') {
                    $fieldValue = $order_option['application'][$value];
                    $fieldTitle = 'Application';
                } else if ($key == 'v_fabric') {
                    $fieldValue = $order_option['fabric'][$value];
                    $fieldTitle = 'Fabric';
                } else if ($key == 'v_thread') {
                    $fieldValue = $order_option['thread'][$value];
                    $fieldTitle = 'Thread';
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
            // $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
            // dispatch($sendEmail);
            // $OldDesigns = [];
            // $OldDesigns = json_decode($newData->order_detail->v_design);
            // if (json_last_error() !== 0) {
            //     $OldDesigns[] = $newData->order_detail->v_design;
            // } 
            if ($requestData != "") {
                $order_logs_file_name_old = [];
                foreach ($result as $key => $value) {
                    if ($key == 'v_design') {
                        $designs = json_decode($value);

                        if (json_last_error() !== 0) {
                            $designs[] = $value;
                        }
                        foreach ($designs as $index => $design) {
                            if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                $cnt = ($index >= 1) ? $index : '';
                                $file_ext_old = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                //$fileName = md5(uniqid(rand(),true).microtime()).'.'.$design->getClientOriginalExtension();
                                $filePath_old = ORDER_FILES_PATH . '/' . $newData->v_order_id . '/' . CUSTOMER_DESIGNS_PATH;
                                //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                                $filename_old = $newData->v_order_id . '-' . str_replace(' ', '', $newData->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                                // $filename = explode('/',$design);
                                // $files_name[] = array_pop($filename);
                                $order_logs_file_name_old[] = $filename_old;
                            }
                        }
                        $fieldTitle = 'Design';
                    }
                }
            }
            //$order_logs_file_name = (isset($files_name) && !empty($files_name)) ? '["' . implode('","', $files_name) . '"]' : null;
            // foreach ($OldDesigns as $index1 => $value) {
            //     if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $value)) {
            //         $cnt = ($index1 >= 1) ? $index1 : '';
            //         $file_ext = strtolower(pathinfo($value, PATHINFO_EXTENSION));
            //         $filename = $newData->v_order_id . '-' . str_replace(' ', '', $newData->order_detail->v_design_name) . $cnt . '.' . $file_ext;
            //         $order_logs_file_name[] = $filename;
            //     }
            // }
        }
    }

    public function getApplicationByType(Request $request) {
        $data = $request->all();
        if (isset($data['request_type'])) {
            if ($data['request_type'] == 'Embroidery') {
                $application_option = $this->getApplication();
            }
            return json_encode($application_option);
            die;
        }
        return 'FALSE';
    }

    /* @uses to add last 5 records of orders to ajax data table of dashboard. 
     * @param array 
     * @return array return_data store table data,records total.
     * @author 
     * @date datetime [Last Edited : 21/12/2020] */

    public function OrderMonthlyPayment(Request $request) {
        $auth_user = auth()->guard('web')->user();
        $data = $request->all();
        $sortColumn = array('v_order_id', 'v_design_name', 'v_application', 'i_order_status_id', 'orders.updated_at');
        $totalOrdersAll = Orders::join('customers', 'orders.i_customer_id', '=', 'customers.id')->where('customers.e_allow_monthly_payment', '1')->where('customers.id', auth()->guard('web')->user()->id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1')->get();
        $totalOrders = count($totalOrdersAll);
        $query = new Orders;

        $query = $query->with(['design_files', 'order_design_file', 'orders_sample_file', 'customer', 'order_status', 'designer' => function ($q) {
                $q = $q->select('id', 'v_username', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
            }, 'my_order_detail' => function ($q) {
                $q->with(['order_application']);
            }]);

        $query = $query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->leftjoin('order_design_files', 'orders.id', '=', 'order_design_files.i_rel_id')/* ->join('order_applications', 'order_detail.v_application', '=', 'order_applications.id') */;

        $query = $query->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');
        $query = $query->where('i_customer_id', auth()->guard('web')->user()->id);
        //$query = $query->where('is_delete', '0');

        $query = $query->select('orders.reopen_remark', 'order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.updated_at as order_updated_at', 'v_order_id', 'sewout_price', 'i_customer_id', 'i_order_status_id', 'is_updated', 'is_edited', 'd_reopen_date', 'is_delete', 'orders.request_type', 'orders.is_paid_order_reopend', 'orders.is_admin_cancelled_reopen', 'orders.v_designer_file', 'orders.v_designer_file_name', 'orders.e_allow_without_payment', 'orders.is_monthly_payment_paid', 'orders.is_add_in_billing', 'orders.e_upfront_payment', 'orders.update_order', 'orders.is_cart_order', 'd_total_price', 'orders.e_request_type', DB::raw('group_concat(order_design_files.v_designer_sample_file) as v_designer_sample_file'));

        /* $sort_order = $data['order']['0']['dir'];
          $order_field = $sortColumn[$data['order']['0']['column']]; */

        /* if ($sort_order != '' && $order_field != '') {
          $query = $query->orderBy($order_field, $sort_order);
          } else { */
        $query = $query->orderBy('orders.is_updated_date', 'desc');
        /* } */
        $query = $query->groupBy('orders.id');
        $records = $query->paginate($totalOrders);
        $records = $records->toArray();

        $hashids = new Hashids();
        $order_options = $this->getOrderOption();
        $vector_order_options = $this->getVectorOrderOption();
        $recordsData = [];
        $order_id = '';
        $customer = Customers::where(['id' => auth()->guard('web')->user()->id])->select('is_sewout')->first();
        foreach ($records['data'] as $key => $val) {
//                                                                                                                                                                            $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $val['v_application'])->where('e_design_type', $val['e_design_type'])->where('e_status', '1')->first();
//                                                                                                                                                                            if ($priceSetting) {
//                                                                                                                                                                                $sewout_price = 0;
//                                                                                                                                                                                if ($priceSetting['sewout_price'] != '') {
//                                                                                                                                                                                    $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
//                                                                                                                                                                                    if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
//                                                                                                                                                                                        $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
//                                                                                                                                                                                    }
//                                                                                                                                                                                }
//                                                                                                                                                                                $app_sewout_price = $sewout_price;
//                                                                                                                                                                            } else {
//                                                                                                                                                                                $app_sewout_price = 0;
//                                                                                                                                                                            }

            $paymentReceived = 0;
            $user = auth()->guard('web')->user();
            if ($user->e_allow_monthly_payment == 1) {
                $transaction = orderTransactions::where('customer_id', $user->id)->whereRaw('json_contains(monthly_order_id, \'["' . $val['v_order_id'] . '"]\')')->where('e_payment_method', 'Stripe')->where('is_monthly_payment', '1')->orderBy('created_at', 'desc')->first();
                if (isset($transaction) && !empty($transaction) && $transaction->v_transaction_status == "Failed" && $transaction->created_at > auth()->guard('web')->user()->auto_allowed_date) {
                    $todayDate = date("Y-m-d");
//                                                                                                                                                                                    $days = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : DEFAULT_LIMIT;
//                                                                                                                                                                                    $nextPaymentDate = date("Y-m-d", strtotime("+" . $days . " days", strtotime($user->next_payment_date)));
                    $date = "Y-m-" . DEFAULT_LIMIT;
                    $nextPaymentDate = (auth()->guard('web')->user()->auto_canceled_limit != null) ? auth()->guard('web')->user()->auto_canceled_limit : date($date, strtotime('+1 month'));

                    if ($todayDate >= $nextPaymentDate) {
                        $paymentReceived = 1;
                    }
                }
            }
            $orderDetail = [];
            if (isset($val['design_order_detail']) && $val['design_order_detail'] != '') {
                $orderDetail = json_decode($val['design_order_detail']);
                if (json_last_error() !== 0) {
                    $orderDetail[] = $val['design_order_detail'];
                }
            }
            $index = 0;
            $upload_class = 'hide';
            if ($val['is_updated'] == 1) {
                $upload_class = '';
            }
            $recordsData[$key][$index++] = '<span class="row-type"><span class="upload-dashboard-alert badge-danger ' . $upload_class . '" id="upload_noti_alert_' . $hashids->encode($val['v_order_id']) . '"></span><a class="dashboard_order_number" href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '">' . $val['v_order_id'] . '</a></span>';
            $designimg = "";
            $downloadimg = "";
            $Sample_file = "";
            $imageExtensions = ['jpg', 'jpeg', 'gif', 'png'];
            if ($val['is_cart_order'] == '1') {
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) {
                    $v_image = [];
                    if (isset($orderDetail['0']->design) && $orderDetail['0']->design != '') {
                        $v_image = json_decode($orderDetail['0']->design);
                        if (json_last_error() !== 0) {
                            $v_image[] = $orderDetail['0']->design;
                        }
                    }

                    if (isset($v_image) && !empty($v_image)):
                        if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $v_image['0'])):
                            $file_ext = strtolower(pathinfo($v_image['0'], PATHINFO_EXTENSION));
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($v_image['0'], 'design');
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])):
                                $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"> 
                                                                                <img id="image0" src="' . $generate_url . '" width="50px"/>
                                                                            </a>';
                            else:
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                            endif;
                        endif;
                    endif;
                }
            } else {
                $designs = [];
                $convert_designs = [];
                $resize_designs = [];

                $temp_file = [];
                $temp_name = [];
                $sample_files = [];
                $sample_files_status = [];
                if (isset($val['orders_sample_file']) && $val['orders_sample_file'] != '') {
                    foreach ($val['orders_sample_file'] as $key1 => $order_file) {
                        if (isset($order_file['v_designer_sample_file']) && $order_file['v_designer_sample_file'] != '') {
                            $sample_files_status = json_decode($order_file['v_designer_sample_file_status']);
                            $temp_file = json_decode($order_file['v_designer_sample_file']);
                            if (json_last_error() !== 0) {
                                $temp_file[] = $order_file['v_designer_sample_file'];
                                $sample_files_status[] = $order_file['v_designer_sample_file_status'];
                            }
                            foreach ($temp_file as $key2 => $value) {
                                if ($sample_files_status[$key2] == "1") {
                                    $sample_files[] = $value;
                                }
                            }
                        }
                    }
                }
                if (isset($sample_files) && empty($sample_files)) {
                    if ($val['v_design'] !== null && ($val['v_design'] != '')) {
                        $designs = json_decode($val['v_design']);
                        $resize_designs = json_decode($val['v_resize_design_file']);
                        $convert_designs = json_decode($val['v_design_converted_file']);
                        if (json_last_error() !== 0) {
                            $designs[] = $val['v_design'];
                            $resize_designs[] = $val['v_resize_design_file'];
                            $convert_designs[] = $val['v_design_converted_file'];
                        }
                    }
                }

                if (intval($val['v_order_id']) > LAST_ORDER) {
                    if (isset($designs) && !empty($designs)) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $designs['0'])) {
                            //$generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);

                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                if (empty($resize_designs)) {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                                } else {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                                }
                            } else {
                                if ($val['v_design_converted_file'] != '') {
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
                            //$generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                            if (in_array($file_ext, $imageExtensions)) {
                                $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"> 
                                <img id="image0" src="' . $generate_url . '" width="50px"/>
                            </a>';
                            } else {
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                            }
                        }
                    } else if (isset($sample_files) && !empty($sample_files)) {
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $sample_files['0'])) {
                            $file_ext = strtolower(pathinfo($sample_files['0'], PATHINFO_EXTENSION));
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sample_files['0']);
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"> 
                                <img id="image0" src="' . $generate_url . '" width="50px"/>
                            </a>';
                            } else {
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                            }
                        }
                    } else {
                        $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                    }
                } else {
                    if (isset($designs) && !empty($designs)) {
                        if (Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0']) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $designs['0'])) {
                            //$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0'];
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0'], 'exists');
                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                            //$extension = end($explodeImage);
                            if ($val['v_order_id'] > LAST_OLD_ORDER) {
                                if (in_array($file_ext, $imageExtensions)) {
                                    $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"> 
                                                                          <img id="image0" src="' . $generate_url . '" width="50px"/>
                                                                          </a>';
                                } else {
                                    $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                                }
                            } else {
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                            }
                        } else {
                            $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                        }
                    } else if (isset($sample_files) && !empty($sample_files)) {
                        $Sample_file = str_replace('sample_image_files/', '', $sample_files[0]);
                        if (Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Sample_file)) {
                            $file_ext = strtolower(pathinfo($Sample_file, PATHINFO_EXTENSION));
                            //$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $sample_files['0'];

                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file, 'sample_exists');
                            if ($val['v_order_id'] > LAST_OLD_ORDER) {
                                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                    $designimg .= '<a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="' . $hashids->encode($val['v_order_id']) . '"><img id="image0" src="' . $generate_url . '" width="50px"/>
                                                                      </a>';
                                } else {
                                    $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                                }
                            } else {
                                $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                            }
                        } else {
                            $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                        }
                    } else {
                        $designimg .= '<img id="image0" src="' . DEFAULT_IMAGE . '" width="50px"/>';
                    }
                }
            }
            $recordsData[$key][$index++] = $designimg;
            $name = '';
            if ($val['is_cart_order'] == '1') :
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) :
                    $name = count($orderDetail) > 1 ? MULTIPLE_DESIGNS : $orderDetail[0]->design_name;
                endif;
            else:
                $name = $val['v_design_name'];
            endif;
            $recordsData[$key][$index++] = $name;
            $status = '';
            if ($val['is_delete'] == 1) {
                if ($val['e_request_type'] == 'Place Order') {
                    $status .= '<span class="status new-order light-red">Order canceled</span>';
                } else if ($val['e_request_type'] == 'Get A Quote') {
                    $status .= '<span class="status new-order light-red">Quote canceled</span>';
                }
            } else {
                if ($val['i_order_status_id'] == 1) {
                    if ($val['e_request_type'] == 'Place Order') {
                        $status .= '<span class="status new-order light-blue">New order</span>';
                    } else if ($val['e_request_type'] == 'Get A Quote') {
                        $status .= '<span class="status new-order light-blue">Quote requested</span>';
                    }
                } elseif ($val['i_order_status_id'] == 2 || $val['i_order_status_id'] == 3 || $val['i_order_status_id'] == 4 || $val['i_order_status_id'] == 5 || $val['i_order_status_id'] == 8 || $val['i_order_status_id'] == 10) {
                    if ($val['d_reopen_date'] != null && $val['reopen_remark'] != '') {
                        if ($val['i_order_status_id'] == 5 || $val['i_order_status_id'] == 8) {
                            $status .= '<span class="status in-process light-yellow">Edit in-process</span>';
                        } else {
                            $status .= '<span class="status in-process light-yellow">Edit requested</span>';
                        }
                    } else {
                        if ($val['e_request_type'] == 'Place Order') {
                            $status .= '<span class="status in-process light-yellow">In-process</span>';
                        } else if ($val['e_request_type'] == 'Get A Quote') {
                            $status .= '<span class="status in-process light-violet" style="line-height: 19px;">Quote received</span>';
                        }
                    }
                } elseif ($val['i_order_status_id'] == 6) {
                    if ($val['is_admin_cancelled_reopen'] == 1) {
                        $status .= '<span class="status cancelled light-red">Edit request canceled</span>';
                    } else {
                        $status .= '<span class="status ready light-green">Ready</span>';
                    }
                } elseif ($val['i_order_status_id'] == 7) {
                    if ($val['is_admin_cancelled_reopen'] == 1) {
                        $status .= '<span class="status cancelled light-red">Edit request canceled</span>';
                    } else {
                        if ($val['is_paid_order_reopend'] == 1) {
                            $status .= '<span class="status paid light-shadow">Paid</span><br><span class="status in-process light-yellow">Edit requested</span>';
                        } elseif ($val['is_paid_order_reopend'] == 2 || $val['is_paid_order_reopend'] == 3) {
                            $status .= '<span class="status paid light-shadow">Paid</span><br><span class="status in-process light-yellow">Edit in-process</span>';
                        } elseif ($val['is_paid_order_reopend'] == 0) {
                            $status .= '<span class="status paid light-shadow">Paid</span>';
                        }
                    }
                }
            }
            $recordsData[$key][$index++] = $status;
            $v_order_id = $hashids->encode($val['v_order_id']);

            if ($val['is_cart_order'] == '1') {
                if (isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0) {
                    if (count($orderDetail) == 1):
                        $digitizedFile = [];
                        $digitizedFileName = [];
                        $designOrder = getDesignRecord($orderDetail['0']->design_id);
                        if (isset($designOrder) && !empty($designOrder)) {
                            $designFile = json_decode($designOrder->digitized_file);
                            $designFileName = json_decode($designOrder->digitized_file_name);
                            $designStatus = json_decode($designOrder->digitized_file_status);
                            if (json_last_error() !== 0) {
                                $designFile[] = $designOrder->digitized_file;
                                $designFileName[] = $designOrder->digitized_file_name;
                                $designStatus[] = $designOrder->digitized_file_status;
                            }
                        }

                        if (isset($designFile) && !empty($designFile)) {
                            foreach ($designFile as $key5 => $value) {
                                if ($designStatus[$key5] == '1') {
                                    $digitizedFile[] = $value;
                                    $digitizedFileName[] = $designFileName[$key5];
                                }
                            }
                        }
                    endif;
                    if (isset($digitizedFile) && !empty($digitizedFile)):
                        if (count($digitizedFile) == 1):
                            if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $digitizedFile[0])):
                                $file_ext = strtolower(pathinfo($digitizedFile[0], PATHINFO_EXTENSION));
                                $filename = $digitizedFileName[0];
                                $download_url = SITE_URL . 'get-design-image/' . $digitizedFile[0] . '/' . $filename . '/' . $val['v_order_id'];
                                $downloadimg .= '<a href="' . $download_url . '" download="' . $download_url . ' " class="action-detail download_update_file" data-id="' . $hashids->encode($val['v_order_id']) . '">Download</a>';
                            endif;
                        else:
                            $downloadimg .= '<a href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '" data-id="' . $hashids->encode($val['v_order_id']) . '" class=" action-detail">Order details</a>';
                        endif;
                    endif;
                }
            } else {
                $temp_file = [];
                $temp_name = [];
                $temp_time = [];
                $Designer_files = [];
                $Designer_file_Names = [];
                $designer_file_Status = [];
                $designer_file_time = array();
                if (isset($val['order_design_file']) && $val['order_design_file'] != '') {
                    foreach ($val['order_design_file'] as $key1 => $order_file) {
                        if (isset($order_file['v_designer_file']) && $order_file['v_designer_file'] != '') {
                            $designer_file_Status = json_decode($order_file['v_designer_file_status']);
                            $temp_name = json_decode($order_file['v_designer_file_name']);
                            $temp_file = json_decode($order_file['v_designer_file']);
                            $temp_time = json_decode($order_file['v_designer_file_time']);
                            if (json_last_error() !== 0) {
                                $temp_file[] = $order_file['v_designer_file'];
                                $temp_name[] = $order_file['v_designer_file_name'];
                                $temp_time[] = $order_file['v_designer_file_time'];
                                $designer_file_Status[] = $order_file['v_designer_file_status'];
                                $designer_file_time[] = ($order_file['v_designer_file_time'] != '') ? $this->time_elapsed_string_user($order_file['v_designer_file_time']) : $order_file['created_at'];
                            }
                            foreach ($temp_file as $key3 => $value) {
                                if ($designer_file_Status[$key3] == "1") {
                                    $Designer_files[] = $value;
                                    $Designer_file_Names[] = $temp_name[$key3];
                                    $designer_file_time[] = ($order_file['v_designer_file_time'] != '' && isset($temp_time[$key3])) ? $this->time_elapsed_string_user($temp_time[$key3]) : $order_file['created_at'];
                                }
                            }
                        }
                    }
                }
                if (isset($Designer_files) && !empty($Designer_files)) {
                    if (intval($val['v_order_id']) > LAST_ORDER) {
                        if (count($Designer_files) == 1) {
                            if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_files[0])) {
                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_files[0];
                                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                $downloadimg .= '<a href="' . $download_url . '" download="' . $download_url . ' " class="action-detail download_update_file" data-id="' . $hashids->encode($val['v_order_id']) . '">Download</a>';
                            }
                        } else {
                            $downloadimg .= ' <button class="dropdown-toggle zip-btn action-detail order-download-button" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Download
                            </button><div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">';
                            foreach ($Designer_files as $index3 => $Designer_file) {
                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
                                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_file)) {
                                    $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                                    if ($file_size >= 1048576) {
                                        $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                    } else {
                                        $file_size = number_format($file_size / 1024, 2) . ' KB';
                                    }
                                    $downloadimg .= '<a class="dropdown-item download_update_file" href="' . $download_url . '" download="' . $download_url . '" data-id="' . $hashids->encode($val['v_order_id']) . '">' . ($index3 + 1) . '. ' . $Designer_file_Names[$index3] . '<span class="designer_file_time ml-auto "> ' . $designer_file_time[$index3] . '</span></a>';
                                }
                            }
                            $downloadimg .= '</div>';
                        }
                    } else {
                        if (count($Designer_files) == 1) {
                            $Designer_file = str_replace('designer_files/', '', $Designer_files[0]);
                            $str = explode("/", $Designer_file);
                            if (count($str) > 1) {
                                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_files[0])) {
                                    $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_files[0];
                                    $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                    $downloadimg .= '<a href="' . $download_url . '" download="' . $download_url . ' " class="action-detail download_update_file" data-id="' . $hashids->encode($val['v_order_id']) . '">Download</a>';
                                }
                            } else {
                                if (Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file)) {
                                    $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_files[0];
                                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[0];

                                    $downloadimg .= '<a href="' . $download_url . '" download="' . $download_url . ' " class="action-detail download_update_file" data-id="' . $hashids->encode($val['v_order_id']) . '">Download</a>';
                                }
                            }
                        } else {
                            $downloadimg .= ' <button class="dropdown-toggle zip-btn action-detail order-download-button" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Download</button><div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">';
                            foreach ($Designer_files as $index3 => $Designer_file) {
                                $str = explode("/", $Designer_file);
                                if (count($str) > 2) {
                                    $Designer_file = $Designer_file;
                                } else {
                                    $Designer_file = str_replace('designer_files/', '', $Designer_file);
                                }

                                if (Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_file)) {
                                    if (count($str) > 2) {
                                        $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                                        $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                    } else {
                                        $file_size = Storage::disk('s3')->size(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file);
                                        $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                    }
                                    if ($file_size >= 1048576) {
                                        $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                    } else {
                                        $file_size = number_format($file_size / 1024, 2) . ' KB';
                                    }
                                    $downloadimg .= '<a class="dropdown-item download_update_file" href="' . $download_url . '" download="' . $download_url . '" data-id="' . $hashids->encode($val['v_order_id']) . '">' . ($index3 + 1) . '. ' . $Designer_file_Names[$index3] . '(' . $file_size . ')</a>';
                                }
                            }
                            $downloadimg .= '</div>';
                        }
                    }
                }
            }
            $action = '<td class="text-center">';
            $action .= $val['d_total_price'];
            $action .= '</td>';
            $recordsData[$key][$index++] = $action;
            // $recordsData[$key][$index++] = '<td><a href="' . SITE_URL . 'order/payment-method/' . $hashids->encode($val['v_order_id']) . '"  data-toggle="modal" id="pay_now_' . $hashids->encode($val['v_order_id']) . '" class="action-detail pay-now pay-monthly-payment">Pay now</a></td>';
        }
        $return_data['data'] = $recordsData;
        $return_data['recordsTotal'] = $records['total'];
        $return_data['recordsFiltered'] = $records['total'];
        return $return_data;
    }

    public function getFilesDetails($order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where(function ($q) {
                    $q->where('e_request_type', 'Place Order')->orWhere('e_request_type', 'Place Complete Order');
                })->with(['order_detail', 'design_files', 'past_design_files'])->where('v_order_id', $order_id)->whereHas('order_detail')->leftjoin('order_design_files', 'orders.id', '=', 'order_design_files.i_rel_id')->first();
        $result = [];

        if (isset($record) && !empty($record)) {
            $result['v_order_id'] = $order_id;
            $result['order_id'] = $hashids->encode($order_id);
            $result['status_id'] = $record->i_order_status_id;
            if (isset($record->d_total_price)) {
                $record->d_total_price = $record->d_total_price - ($record->d_additional_cost ? $record->d_additional_cost : 0);
            }
            $needToPay = $record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0);
            $paidAmount = $record->getPaidAmount();
            $result['comment'] = '';
            $result['payableAmount'] = 0;
            $result['pay_order'] = false;
            if ((($record->i_order_status_id == '6' && $record->e_allow_without_payment == '0') || $record->e_upfront_payment == '1') && $paidAmount < $needToPay) {
                $result['payableAmount'] = number_format(($needToPay - $paidAmount), 2, '.', ',');
                $result['pay_order'] = true;
            }
            $result['reopen_order'] = false;
            if (($record->i_order_status_id == '7' && $record->is_paid_order_reopend == 0) || $record->i_order_status_id == '6') {
                $result['reopen_order'] = true;
            }
            $designs = [];
            $designNames = [];
            if ($record['v_designer_file'] !== null && $record['v_designer_file'] != '') {
                $designs = json_decode($record['v_designer_file']);
                $designNames = json_decode($record['v_designer_file_name']);
                if (json_last_error() !== 0) {
                    $designs[] = $record['v_designer_file'];
                    $designNames[] = $record['v_designer_file_name'];
                }
            }
            $Ddesigns = [];
            $DdesignNames = [];
            if ($record['v_designer_sample_file'] !== null && $record['v_designer_sample_file'] != '') {
                $Ddesigns = json_decode($record['v_designer_sample_file']);
                $DdesignNames = json_decode($record['v_designer_sample_file_name']);
                if (json_last_error() !== 0) {
                    $Ddesigns[] = $record['v_designer_sample_file'];
                    $DdesignNames[] = $record['v_designer_sample_file_name'];
                }
            }

            if (isset($record->past_design_files) && count($record->past_design_files) > 1) {
//                                                                                                                                                                                pr($record->past_design_files, 1);
            }

            $urls = [];
            if ($order_id > LAST_ORDER) {
                if (isset($designs) && !empty($designs)):
                    foreach ($designs as $i => $design):
                        //                                if ($i == 0):
                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)):
                            $urls[$i]['designer_generate_url'] = S3_URL . ORDER_FILES_PATH . '/' . $design;
                            $urls[$i]['designer_download_url'] = SITE_URL . 'get-image/' . $design . '/' . $designNames[$i];
                            $urls[$i]['designer_filename'] = $designNames[$i];
                        endif;
                        //                                endif;
                    endforeach;
                endif;
                if (isset($Ddesigns) && !empty($Ddesigns)):
                    foreach ($Ddesigns as $iQ => $Ddesign):
                        if ($iQ <= 1):
                            if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Ddesign)):
                                $urls[$iQ]['sample_generate_url'] = S3_URL . ORDER_FILES_PATH . '/' . $Ddesign;
                                $urls[$iQ]['sample_download_url'] = SITE_URL . 'get-image/' . $Ddesign . '/' . $DdesignNames[$iQ];
                            endif;
                        endif;
                    endforeach;
                endif;
            } else {
                if (isset($designs) && !empty($designs)):
                    foreach ($designs as $i => $design):
                        $design = str_replace('designer_files/', '', $design);
                        //                                if ($i == 0):
                        if (Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH . '/' . $design)):
                            $urls[$i]['designer_generate_url'] = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $design;
                            $urls[$i]['designer_download_url'] = SITE_URL . 'get-exist-designer-image/' . $design . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $designNames[$i];
                            $urls[$i]['designer_filename'] = $designNames[$i];
                        endif;
                        //                                endif;
                    endforeach;
                endif;

                if (isset($Ddesigns) && !empty($Ddesigns)):
                    foreach ($Ddesigns as $iQ => $Ddesign):
                        $Ddesign = str_replace('sample_image_files/', '', $Ddesign);
                        if ($iQ <= 1):
                            if (Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH . '/' . $Ddesign)):
                                $urls[$iQ]['sample_generate_url'] = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Ddesign;
                                $urls[$iQ]['sample_download_url'] = SITE_URL . 'get-exist-designer-image/' . $Ddesign . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $DdesignNames[$iQ];
                            endif;
                        endif;
                    endforeach;
                endif;
            }
            $result['files'] = $urls;
            //                    $result['designer_generate_url'] = $designer_generate_url;
            //                    $result['designer_download_url'] = $designer_download_url;
            //                    $result['sample_generate_url'] = $sample_generate_url;
            //                    $result['sample_download_url'] = $sample_download_url;

            echo json_encode(array('success' => true, 'result' => $result));
        } else {
            echo json_encode(array('error' => true));
        }
        die;
    }

    /*   /*@uses to get quotation detail. 
     * @param $id of order id
     * @return true if order delete otherwise false
     * @author 
     * @date datetime [Last Edited : 21/12/2020] */

    public function getQuotationDetails($order_id) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($order_id)[0];
        $record = Orders::where('i_customer_id', auth()->guard('web')->user()->id)->where('e_request_type', 'Get A Quote')->with(['order_detail', 'design_files'])->where('v_order_id', $order_id)->whereHas('order_detail')->first();
        $result = [];

        if (isset($record) && !empty($record)) {
            $result['v_order_id'] = $order_id;
            $Qdesigns = [];
            $QdesignHtml = '';
            if ($record['order_detail']['quotation_images'] !== null && $record['order_detail']['quotation_images'] != '') {
                $Qdesigns = json_decode($record['order_detail']['quotation_images']);
                if (json_last_error() !== 0) {
                    $Qdesigns[] = $record['order_detail']['quotation_images'];
                }
            }
            $generate_url = $download_url = '';
            $urls = [];
            if ($order_id > LAST_ORDER) {
                if (isset($Qdesigns) && !empty($Qdesigns)):
                    foreach ($Qdesigns as $iQ => $Qdesign):
                        $cnt = ($iQ >= 1) ? '_' . $iQ : '';
                        $file_ext = strtolower(pathinfo($Qdesign, PATHINFO_EXTENSION));
                        $filename = $record->v_order_id . '_quotation_file' . $cnt . '.' . $file_ext;
                        if ($iQ <= 1):
                            if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Qdesign)):
                                $urls[$iQ]['generate_url'] = S3_URL . ORDER_FILES_PATH . '/' . $Qdesign;
                                $urls[$iQ]['download_url'] = SITE_URL . 'get-image/' . $Qdesign . '/' . $filename;
                            endif;
                        endif;
                    endforeach;
                endif;
            } else {
                if (isset($Qdesigns) && !empty($Qdesigns)):
                    foreach ($Qdesigns as $iQ => $Qdesign):
                        if ($iQ <= 1):
                            if (Storage::disk('s3')->exists(TEMP_FILES_PATH . '/' . $Qdesign)):
                                $urls[$iQ]['generate_url'] = S3_URL . TEMP_FILES_PATH . '/' . $Qdesign;
                                $urls[$iQ]['download_url'] = SITE_URL . 'get-exist-image/' . $Qdesign . '/' . TEMP_FILES_PATH;
                            endif;
                        endif;
                    endforeach;
                endif;
            }
            $result['files'] = $urls;
            $result['stitch_count'] = $record->order_detail->stitch_count;
            $result['quotation_cost'] = '$' . $record->order_detail->quotation_cost;
            $result['quotation_description'] = $record->order_detail->quotation_description;
            $result['convert_href'] = SITE_URL . 'quote-generate-as-order/' . $hashids->encode($order_id);
            echo json_encode(array('success' => true, 'result' => $result));
        } else {
            echo json_encode(array('error' => true));
        }
        die;
    }

    /*   /*@uses to delete order. 
     * @param $id of order id, Request $request detail of delete order 
     * @return true if order delete otherwise false..
     * @author 
     * @date datetime [Last Edited : 21/12/2020] */

    public function deleteOrder($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = Orders::where('v_order_id', $id)->first();
        if (!empty($record)) {
            $data = $request->all();
            if ($data)
                $record->cancel_remark = $data['cancel_remark'];
            $record->is_delete = '1';
            if ($record->e_request_type == 'Get A Quote') {
                $order_update = OrderUpdates::where('id', 21)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
            } else {
                $order_update = OrderUpdates::where('id', 11)->first();
                if (isset($order_update) && $order_update->is_active == 1) {
                    $record->update_order = $order_update->text;
                }
            }
            if ($record->save()) {
                if ($record->e_request_type == 'Get A Quote') {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = $data['cancel_remark'];
                    $orderLog['e_user_type'] = 'Customer';
                    $orderLog['user_id'] = auth()->guard('web')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'Quote canceled', 'Customer' => 'Quote canceled'];
                    // $orderLog['status'] = 'Quote Canceled';
                    $this->saveOrderLog($orderLog);
                } else {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = $data['cancel_remark'];
                    $orderLog['e_user_type'] = 'Customer';
                    $orderLog['user_id'] = auth()->guard('web')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'Order canceled', 'Customer' => 'Order canceled'];
                    // $orderLog['status'] = 'Order Canceled';
                    $this->saveOrderLog($orderLog);

                    $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                    foreach ($admins as $key => $value) {
                        $notificationData = [];
                        $notificationData['i_order_id'] = $record->id;
                        $notificationData['e_msg_sent_to'] = 'Admin';
                        $notificationData['i_user_id'] = $value;
                        $notificationData['v_message'] = 'Order canceled';
                        $this->saveNotifications($notificationData);
                    }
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
                Session::flash('order_place_success', 'Order ' . $record->v_order_id . ' canceled.');
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
        die;
    }

    /*    /*@uses to restore deleted order. 
     * @param $id of order id  
     * @return redirect to order page.
     * @author 
     * @date datetime [Last Edited : 21/12/2020] */

    public function RestoreOrder($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = Orders::where('v_order_id', $id)->first();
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
            if ($record->save()) {
                if ($record->e_request_type == 'Get A Quote') {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Quote restored';
                    $orderLog['e_user_type'] = 'Customer';
                    $orderLog['user_id'] = auth()->guard('web')->user()->id;
                    $orderLog['status'] = 'Quote requested';
                    $orderLog['show_user_type'] = ['Admin' => 'Quote restored', 'Customer' => 'Quote restored'];
                    $this->saveOrderLog($orderLog);
                } else {
                    $orderLog = [];
                    $orderLog['i_order_id'] = $record->id;
                    $orderLog['v_message'] = 'Order restored';
                    $orderLog['e_user_type'] = 'Customer';
                    $orderLog['user_id'] = auth()->guard('web')->user()->id;
                    $orderLog['show_user_type'] = ['Admin' => 'Order restored', 'Customer' => 'Order restored'];
                    // $orderLog['status'] = 'New order';
                    $this->saveOrderLog($orderLog);

                    $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                    foreach ($admins as $key => $value) {
                        $notificationData = [];
                        $notificationData['i_order_id'] = $record->id;
                        $notificationData['e_msg_sent_to'] = 'Admin';
                        $notificationData['i_user_id'] = $value;
                        $notificationData['v_message'] = 'Order restored';
                        $this->saveNotifications($notificationData);
                    }
                }
                Session::flash('order_place_success', 'Order ' . $record->v_order_id . ' restored.');
            }
        } else {
            Session::flash('order_general_error', 'Something went wrong, Please check again.');
        }
        if ($record->e_request_type == 'Place Order')
            return redirect('order/' . $hashids->encode($id));
        //return redirect('orders/')->with('order_detail',$hashids->encode($id));
        else
        //return redirect('quotation/' . $hashids->encode($id));
        //return redirect('quotations/')->with('order_detail',$hashids->encode($id));
            return redirect('quotation/' . $hashids->encode($id));
        //return redirect('orders/')->with('order_detail',$hashids->encode($id));
    }

    public function testEmail() {
        $SPApiClient = $this->getEmailClient();
        $bookID = 16118;
//                $emails = array(
//                    array(
//                        'email' => 'hemadri.chavda@gmail.com',
//                        'variables' => array(
//                            'phone' => '+919537800320',
//                            'name' => 'Hemadri Chavada',
//                        )
//                    )
//                );
//                $additionalParams = array(
//                    'confirmation' => 'force',
//                    'sender_email' => "info@melcodigitizer.com",
//                );
//With confirmation
//                pr($SPApiClient->addEmails($bookID, $emails), 1);
//                
//                For SMS:
// Add Phone in bookID
// get Details of BookId and phone
//                pr($SPApiClient->deletePhones($bookID, ['9537800320']), 1);
//                pr($SPApiClient->addPhones($bookID, ['9537800320', '8460779620']));
//                $variables = [
//                    [
//                        'name' => 'var_val_1',
//                        'type' => 'string',
//                        'value' => 'Hemadri',
//                    ],
//                    [
//                        'name' => 'var_val_2',
//                        'type' => 'string',
//                        'value' => 'Brijesh',
//                    ]
//                ];
//
//                pr($SPApiClient->updatePhoneVaribales($bookID, ['919537800320', '918460779620'], $variables));
//                pr($SPApiClient->getPhoneInfo($bookID, '919537800320'));
//                pr($SPApiClient->getPhoneInfo($bookID, '918460779620'));
//                $params = [
//                    'sender' => 'Melco',
//                    'body' => 'Hey, Its just a test message to check sms things.'
//                ];
//                $additionalParams = [
//                    'transliterate' => 0,
//                ];
//                pr($SPApiClient->sendSmsByBook($bookID, $params, $additionalParams), 1);
//                pr($SPApiClient->getSmsCampaignInfo(46915), 1);
//                46915
        $email = array(
//                    'html' => '<p>Hello!</p>',
//                    'text' => 'Hello!',
            'template' => [
                'id' => 14944,
                'variables' => [
                    'USERNAME' => 'Hemadri',
                    'ORDER_ID' => '12345',
                    'ORDER_DATE' => '12/10/2020',
                    'DESIGN_NAME' => 'TestEmail',
                    'DESIGN_TYPE' => 'Simple',
                    'total_price' => '15.00',
                    'PO_NUMBER' => '1234567890',
                    'TURNAROUND' => 'Two days 24 to 48 hours',
                    'item.img' => 'https://melcodigitizer.s3.ap-south-1.amazonaws.com/files/order-files/22585/customer_designs/WnGuSOd18k7XCNy47xmuhYVovGqmRKAzjjLZUtAR.png',
                    'item.url' => SITE_URL . 'dashboard',
                ],
            ],
            'subject' => 'Send email through SendPulse for test',
            'from' => array(
                'name' => SITE_NAME,
                'email' => "info@melcodigitizer.com",
            ),
            'to' => array(
                array(
                    'name' => 'Brijesh',
                    'email' => 'brijeshop9620@gmail.com',
                ),
            ),
            'bcc' => array(
                array(
                    'name' => 'Hemadri Chavada',
                    'email' => 'hemadri.chavada@gmail.com',
                ),
            ),
            'attachments' => array(
                'logo.png' => file_get_contents('https://melcodigitizer.s3.ap-south-1.amazonaws.com/files/order-files/22585/customer_designs/WnGuSOd18k7XCNy47xmuhYVovGqmRKAzjjLZUtAR.png'),
            ),
        );
//                pr($email, 1);
        pr($SPApiClient->smtpSendMail($email), 1);
    }

    public function testEmailMailgun() {
        // $mgClient = $this->getMailgunClient();
        // $domain = $this->getMailgunDomain();
        // $recipient = ORDER_UPDATE_EMAIL_ID;
        // $cc = 'hemadri.chavada@gmail.com';
        // $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
        // $result = $mgClient->messages()->send($domain, array(
        //     'from' => SITE_NAME . ' info@digitizingservicesusa.com',
        //     'to' => $recipient,
        //     'cc' => $cc,
        //     'subject' => 'Hello',
        //     'text' => 'Testing some Mailgun awesomness!',
        //     'o:testmode' => $mode,
        //     'template' => ORDER_CONFIRMATION_WITH_SEWOUT,
        //     'v:USERNAME' => 'Prime',
        //     'v:ORDER_ID' => '12345',
        //     'v:IMAGE_LINK' => 'http://melcodigitizer.s3.ap-south-1.amazonaws.com/files/order-files/22496/sample_files/95356e87c52a645b4ab3f7fba4efb946.png?X-Amz-Content-Sha256=UNSIGNED-PAYLOAD&X-Amz-Algorithm=AWS4-HMAC-SHA256&X-Amz-Credential=AKIA4REYLUAJBTCE27VF%2F20210201%2Fap-south-1%2Fs3%2Faws4_request&X-Amz-Date=20210201T120849Z&X-Amz-SignedHeaders=host&X-Amz-Expires=600&X-Amz-Signature=6794591707daf87b76828cebd224fd2f4632686f6c3735055ee81181dd2c0ea0',
        //     'v:SEW_OUT_PRICE' => '10',
        //     'v:AMOUNT_DUE' => '30',
        //     'v:TOTAL_PRICE' => '48',
        //     'v:DESIGN_TYPE' => 'Complex',
        //     'v:TURNAROUND' => 'Express 6 to 8 hours',
        //     'v:ORDER_DETAIL_LINK' => 'https://digitizingservicesusa.com/order/pXpX',
        //     'v:ORDER_PRICE' => '38',
        //     'INVOICE_LINK' => 'https://digitizingservicesusa.com/invoice/qMqD',
        // ));
        // pr($result);
        $order_detail = Orders::where('id', '219')->with(['customer', 'order_status', 'payment_transaction', 'order_detail', 'order_status_history', 'admin_user_time_tracking', 'admin_users_time_tracking', 'designer_files', 'designer' => function ($q) {
                        $q = $q->select('id', DB::raw('CONCAT(v_firstname, " ", v_lastname) as manager_name'));
                    }, 'order_comments' => function ($q) {
                        $q = $q->select('id', 'i_order_id', 'i_customer_id', 'i_adminuser_id', 'v_comments', 'v_edit_comments', 'v_attachments', 'e_page', 'e_read', 'created_at')->orderBy('created_at', 'asc')->with('support:v_firstname,v_lastname');
                    }])->whereHas('order_detail')->first();

        if ($order_detail['request_type'] == 'Embroidery') {
            $orderOptionsCopy = $this->getOrderOption();
        } else if ($order_detail['request_type'] == 'Vectors') {
            $orderOptionsCopy = $this->getVectorOrderOption();
        }
        // return view('admin.orders.copy_email_order_detail', ['record' => $order_detail, 'orderOptions' => $orderOptionsCopy])->render();
        $order_detail_copy = view('admin.orders.copy_email_order_detail', ['record' => $order_detail, 'orderOptions' => $orderOptionsCopy])->render();
        $mgClient = $this->getMailgunClient();
        $domain = $this->getMailgunDomain();
        $recipient = ORDER_UPDATE_EMAIL_ID;
        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
        $result = $mgClient->messages()->send($domain, array(
            'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
            'to' => $recipient,
            'subject' => '219',
            'o:testmode' => $mode,
            'template' => PLACE_ORDER_ADMIN,
            'v:CONTENT' => $order_detail_copy,
        ));
        // pr($result);
    }

    public function mailingList() {
        $mgClient = $this->getMailgunClient();
        $domain = $this->getMailgunDomain();
        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
        $mailing_list = 'info@digitizingservicesusa.com';
        $recipient = ORDER_UPDATE_EMAIL_ID;
        $name = 'Prime';
        $vars = array("id" => "123456");
        $list_name = 'Subscribers';
        $list_description = 'News and service updates';
        $access_level = 'readonly';

        //$result = $mgClient->mailingList()->create($mailing_list, $list_name, $list_description, $access_level);
        $result = $mgClient->mailingList()->member()->create(
                $mailing_list, $recipient, $name, $vars);
//                                                                                                                                                                        pr($result);
        //$result = $mgClient->mailingList()->member()->delete($mailing_list, $recipient);
        //$result =  $mgClient->mailingList()->member()->index($mailing_list);
        $result = $mgClient->events()->get($domain, ['recipient' => $recipient]);
//                                                                                                                                                                        pr($result);
    }

    public function testupload() {
        return view('testupload');
    }

    public function orderLockUnlock(Request $request) {
        $data = $request->all();
        if (!empty($data)) {
            //pr($data, 1);
            $field = $data['field'];
            $customer = CustomerLockDetail::where('customer_id', auth()->guard('web')->user()->id)->where('request_type', $data['request_type'])->first();
            if (!empty($customer)) {
                if ($data['type'] == "unlock") {
                    $customer->$field = null;
                    if ($data['value'] == "applique") {
                        $customer->applique_type_id = null;
                    }
                } else {
                    if ($data['value'] == "important_note") {
                        $customer->$field = json_encode($data['lockId']);
                    } elseif ($data['value'] == "applique") {
                        $customer->$field = $data['lockId'];
                        if ($data['lockId'] == "Yes") {
                            $customer->applique_type_id = $data['applique_type'];
                        } else {
                            $customer->applique_type_id = null;
                        }
                    } else {
                        $customer->$field = $data['lockId'];
                    }
                }
                if ($customer->save()) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else {
                $record = new CustomerLockDetail;
                $record->customer_id = auth()->guard('web')->user()->id;
                $record->request_type = $data['request_type'];
                if ($data['value'] == "important_note") {
                    $record->$field = json_encode($data['lockId']);
                } elseif ($data['value'] == "applique") {
                    $record->$field = $data['lockId'];
                    if ($data['lockId'] == "Yes") {
                        $record->applique_type_id = $data['applique_type'];
                    } else {
                        $record->applique_type_id = null;
                    }
                } else {
                    $record->$field = $data['lockId'];
                }
                //$record->$field = $data['lockId'];
                if ($record->save()) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        } else {
            return 'FALSE';
        }
    }

    public function getUpdatedQuoteDetails($order_id) {
        $hashids = new Hashids();
        $id = $hashids->decode($order_id);
        if (!empty($id)) {
            $order_id = $hashids->decode($order_id)[0];
            $record = Orders::with(['order_detail'])->where('v_order_id', $order_id)->first();
            $priceSetting = \App\Models\SewoutPriceSettings::where('i_application_id', $record->order_detail->v_application)->where('e_status', '1')->first();
            //pr($priceSetting,1);
            if ($priceSetting) {
                $sewout_price = array();
                if ($priceSetting['sewout_price'] != '') {
                    $sewout_price_array = @json_decode($priceSetting['sewout_price'], true);
                    if (!empty($sewout_price_array) && isset($sewout_price_array[auth()->guard('web')->user()->customer_level_id])) {
                        $sewout_price = $sewout_price_array[auth()->guard('web')->user()->customer_level_id];
                    }
                }
                $record['app_sewout_price'] = !empty($sewout_price) ? 1 : 0;
            } else {
                $record['app_sewout_price'] = 0;
            }
            //pr($record,1);
            if ($record) {
                $order_detail = $record->order_detail;
                $order_detail->is_quotation_received = '0';
                $order_detail->save();
            }
            $result['msg'] = "TRUE";
            $result['status'] = "200";
            $result['html'] = View::make('updated-quotation-detail', ['record' => $record])->render();
            return $result;
        }
    }

    public function quoteImageCarouselAjax(Request $request) {
        $hashids = new Hashids();
        $order_id = $hashids->decode($request->order_id)[0];
        $record = Orders::with(['order_detail'])->where('v_order_id', $order_id)->first();
        // return $order_id;
        return view('quote-image-carousel-ajax', ['record' => $record, 'order_id' => $hashids->encode($order_id), 'id' => $hashids->encode($record->id), 'order_date' => $this->getTime($record->created_at)]);
    }

}

?>
