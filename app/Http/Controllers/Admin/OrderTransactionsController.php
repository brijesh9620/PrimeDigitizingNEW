<?php

namespace App\Http\Controllers\Admin;

use DB;
use App\Models\OrderTransactions;
use App\Models\Orders;
use App\Models\Customers;
use App\Models\OrderDetail;
use App\Models\OrderNotificationSettings;
use App\Models\MonthlyPaymentInvoice;
use Illuminate\Http\Request;
use App\Models\OrderNotifications;
use Carbon\Carbon;
use Hashids\Hashids;
use Storage;
use PDF;

class OrderTransactionsController extends BaseController {

    public function __construct() {
        $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user->e_user_type != 'Admin' && $auth_user->e_user_type != 'Support') {
                return redirect(ADMIN_PATH . 'dashboard');
            }
            return $next($request);
        });
    }

    public function getIndex() {
        return View('admin.order_transactions.index', array('title' => 'Payments'));
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $user = auth()->guard('admin')->user();
        if ($data) {
            $sortColumn = array('v_cust_id', 'order_id', 'v_payment_id', 'v_transaction_amount', 'order_transactions.created_at', '', 'e_payment_method', 'v_transaction_status');
            $query = new OrderTransactions;

            $query = $query->leftJoin('orders', 'orders.id', 'order_transactions.i_order_id')->leftJoin('vector_orders', 'vector_orders.id', 'order_transactions.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id')->select('order_transactions.*', 'orders.id as order_id', 'orders.v_order_id', 'vector_orders.v_order_id as vector_order_id', 'vector_orders.id as vector_id', 'customers.id as customer_id', 'customers.v_cust_id');

            $query = $query->whereNull('customers.deleted_at');

            $query = $query->where(function($q) {
                $q->where(function($q) {
                    $q->where('order_transactions.e_order_type', 'Embroidery')->whereNull('orders.deleted_at');
                })->orWhere(function($q) {
                    $q->where('order_transactions.e_order_type', 'Vector')->whereNull('vector_orders.deleted_at');
                });
            });

            if (isset($data['search']['value']) && $data['search']['value'] != '') {
                $query = $query->where('v_cust_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('orders.v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_payment_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_transaction_amount', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('e_payment_method', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('e_status', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_payment_ip', 'LIKE', '%' . $data['search']['value'] . '%');
                /* if(strlen($data['search']['value']) >= 6){
                  $data['search']['value'] = str_replace('/', '-', $data['search']['value']);
                  $data['search']['value'] = Carbon::createFromFormat('d-m-Y', $data['search']['value'])->format('Y-m-d');
                  $query = $query->orWhere('order_transactions.created_at', 'LIKE', '%' . $data['search']['value'] .'%' );
                  } */
            }

            if (isset($data['v_cust_id']) && $data['v_cust_id'] != '') {
                $query = $query->where('v_cust_id', 'LIKE', '%' . trim($data['v_cust_id']) . '%');
            }
            if (isset($data['v_order_id']) && $data['v_order_id'] != '') {
                $query = $query->where(function($q) use ($data) {
                    $q->where('orders.v_order_id', $data['v_order_id'])->orWhere('vector_orders.v_order_id', $data['v_order_id']);
                });
            }
            if (isset($data['v_payment_id']) && $data['v_payment_id'] != '') {
                $query = $query->where('v_payment_id', trim($data['v_payment_id']));
            }
            if (isset($data['v_transaction_amount']) && $data['v_transaction_amount'] != '') {
                $query = $query->where('v_transaction_amount', trim($data['v_transaction_amount']));
            }

            if (isset($data['from_created_at']) && $data['from_created_at'] != "") {
                $data['from_created_at'] = str_replace('/', '-', $data['from_created_at']);
                $data['from_created_at'] = Carbon::createFromFormat('d-m-Y', $data['from_created_at'])->format('Y-m-d 00:00:00');
                $query = $query->where('order_transactions.created_at', '>=', $data['from_created_at']);
            }

            if (isset($data['to_created_at']) && $data['to_created_at'] != "") {
                $data['to_created_at'] = str_replace('/', '-', $data['to_created_at']);
                $data['to_created_at'] = Carbon::createFromFormat('d-m-Y', $data['to_created_at'])->format('Y-m-d 23:59:59');
                $query = $query->where('order_transactions.created_at', '<=', $data['to_created_at']);
            }

            if (isset($data['e_payment_method']) && $data['e_payment_method'] != '') {
                $query = $query->where('e_payment_method', trim($data['e_payment_method']));
            }

            if (isset($data['v_ip_address']) && $data['v_ip_address'] != '') {
                $query = $query->where('v_payment_ip', trim($data['v_ip_address']));
            }

            if (isset($data['e_status']) && $data['e_status'] != '') {
                if ($data['e_status'] == 'Success') {
                    $query = $query->whereIn('v_transaction_status', ['Approved', 'approved']);
                } elseif ($data['e_status'] == 'Canceled') {
                    $query = $query->whereIn('v_transaction_status', ['Created', 'Canceled']);
                } elseif ($data['e_status'] == 'Failed') {
                    $query = $query->whereIn('v_transaction_status', ['Failed']);
                } elseif ($data['e_status'] == 'Other') {
                    $query = $query->whereNotIn('v_transaction_status', ['Approved', 'approved', 'Created', 'Canceled', 'Failed']);
                }
            }

            $rec_per_page = REC_PER_PAGE;
            if (isset($data['length'])) {
                if ($data['length'] == '-1') {
                    $rec_per_page = '';
                } else {
                    $rec_per_page = $data['length'];
                }
            }

            $sort_order = '';
            $order_field = '';
            if (isset($data['order'])) {
                $sort_order = $data['order']['0']['dir'];
                $order_field = $sortColumn[$data['order']['0']['column']];
            }
            if ($sort_order != '' && $order_field != '') {
                if ($order_field == 'order_id') {
                    $query = $query->orderBy('v_order_id', $sort_order)->orderBy('vector_order_id', $sort_order);
                } else {
                    $query = $query->orderBy($order_field, $sort_order);
                }
            } else {
                $query = $query->orderBy('id', 'desc');
            }

            $result = $query->paginate($rec_per_page);
            ;
            $arrResult = $result->toArray();


            $data = array();

            foreach ($arrResult['data'] as $key => $val) {
                $index = 0;

                $data[$key][$index++] = $val['v_cust_id'];

                if ($val['e_order_type'] == 'Embroidery') {
                    $url = '<a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '">' . $val['v_order_id'] . '</a>';
                } else {
                    $url = '<a href="' . ADMIN_URL . 'vector-art-order/detail/' . $hashids->encode($val['vector_id']) . '">' . $val['vector_order_id'] . '</a>';
                }

                $data[$key][$index++] = $url;
                $data[$key][$index++] = $val['v_payment_id'];
                $data[$key][$index++] = '<div class="table-price-center">$' . number_format($val['v_transaction_amount'], 2) . '</div>';
                $data[$key][$index++] = date('d/m/Y H:i A', strtotime($val['created_at']));
                $data[$key][$index++] = $val['v_payment_ip'];
                $data[$key][$index++] = $val['e_payment_method'];

                $status = $val['v_transaction_status'];

                if ($val['v_transaction_status'] == 'Approved' || $val['v_transaction_status'] == 'approved') {
                    $status = 'Paid';
                } else if ($val['v_transaction_status'] == 'Created' || $val['v_transaction_status'] == 'Canceled') {
                    $status = 'Canceled';
                }
                $data[$key][$index++] = $status;
                if ($val['e_order_type'] == 'Embroidery') {
                    $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']) . '" title="Edit" edit-for="Users"><i class="fa fa-eye"></i> View </a>';
                } else {
                    $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" href="' . ADMIN_URL . 'vector-art-order/detail/' . $hashids->encode($val['vector_id']) . '" title="Edit" edit-for="Users"><i class="fa fa-eye"></i> View </a>';
                }
                $data[$key][$index++] = $action;
            }

            $return_data['data'] = $data;
            $return_data['recordsTotal'] = $arrResult['total'];
            $return_data['recordsFiltered'] = $arrResult['total'];
            $return_data['data_array'] = $arrResult['data'];
            return $return_data;
        }
    }

    public function addPayment(Request $request) {
        $hashids = new Hashids();
        if ($request->isMethod('post')) {
            $data = $request->all();
            if (!empty($data)) {
                $customer_id = $hashids->decode($data['customer_id'])[0];
                $customer = Customers::find($customer_id);

                $orderIds = [];
                $orderDetail = [];
                $totalOrderPayment = 0;
                foreach ($data['order_id'] as $key => $order_id) {
                    $orderid = $hashids->decode($order_id)[0];
                    $order = Orders::where('v_order_id', $orderid)->first();
                    if ($customer->e_allow_monthly_payment == '1') {
                        $orderIds[] = $orderid;
                        $orderDetail[] = array(
                            $order->v_order_id => array(
                                'd_total_price' => $order->d_total_price,
                                'sewout_price' => ($order->is_sewout == 1 ? $order->sewout_price : 0),
                                'd_additional_cost' => ($order->d_additional_cost !== null ? $order->d_additional_cost : 0),
                                'd_discount_amount' => ($order->d_discount_amount !== null ? $order->d_discount_amount : 0),
                            )
                        );
                    } else {
                        $orderIds[] = $order->id;
                    }
                    $totalOrderPayment += (int) $order->d_total_price;
                    $orderDetailEmail[] = array(
                        'v_order_id' => $order->v_order_id,
                        'v_design_name' => $order->order_Detail->v_design_name,
                        'd_total_price' => $order->d_total_price,
                        'created_date' => date('Y-m-d', strtotime($order->created_at)),
                    );
                }
                $orderTotal = ($data['amount'] + $data['additional_amount']) - $data['discount_amount'];
                $orderTransaction = new OrderTransactions;
                $orderTransaction->customer_id = $customer_id;
                if ($customer->e_allow_monthly_payment == '1') {
                    $orderTransaction->monthly_order_id = json_encode($orderIds);
                    $orderTransaction->is_monthly_payment = 1;
                } else {
                    $orderTransaction->i_order_id = $orderIds[0];
                }
                $orderTransaction->v_payment_id = $data['payment_id'];
                $orderTransaction->v_transaction_amount = $orderTotal;
                $orderTransaction->v_transaction_status = $data['payment_status'];
                $orderTransaction->v_transaction_id = $data['transaction_id'];
                $orderTransaction->additional_amount = $data['additional_amount'];
                $orderTransaction->discount_amount = $data['discount_amount'];
                $orderTransaction->v_transaction_currency = "USD";
                $payment_method = $data['payment_source'];
                if ($data['payment_source'] == "other") {
                    $payment_method = $data['other_source'];
                }
                $orderTransaction->e_payment_method = ucwords($payment_method);
                $orderTransaction->v_payment_date = date('Y-m-d', strtotime($data['payment_date']));
                $orderTransaction->created_at = Carbon::now();

                if ($orderTransaction->save()) {
                    foreach ($data['order_id'] as $key => $order_id) {
                        $orderid = $hashids->decode($order_id)[0];
                        $order = Orders::where('v_order_id', $orderid)->first();
                        $order->i_order_status_id = '7';
                        if ($customer->e_allow_monthly_payment == '1') {
                            $order->is_monthly_payment_paid = 1;
                        }
                        if ($customer->e_allow_monthly_payment == '0') {
                            $order->d_additional_cost = ($data['additional_amount'] > 0) ? $data['additional_amount'] : null;
                            $order->d_discount_amount = ($data['discount_amount'] > 0) ? $data['discount_amount'] : null;
                        }
                        $order->save();
                        $pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
                        if ($customer->e_allow_monthly_payment == '1') {
                            //$pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
                            $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
                            $year = date('Y');
                            $month = date('m');
                            $files_name = $year . '/' . $month . '/' . $pdfName;

                            $orderLog = [];
                            $orderLog['i_order_id'] = $order->id;
                            $orderLog['v_message'] = '$'.$orderTotal.' Auto payment received';
                            $orderLog['e_user_type'] = 'Customer';
                            $orderLog['user_id'] = $customer['id'];
                            $orderLog['show_user_type'] = ['Admin' => "Paid"];
                            $orderLog['status'] = 'Paid';
                            $orderLog['v_file'] = $files_name;
                            $orderLog['v_file_name'] = $invoiceId . '.pdf';
                            $this->saveOrderLog($orderLog);
                        } else {
                            $orderLog = [];
                            $orderLog['i_order_id'] = $order->id;
                            $orderLog['v_message'] = '$'.$orderTotal.' Payment Received';
                            $orderLog['e_user_type'] = 'Customer';
                            $orderLog['show_user_type'] = ['Admin' => 'Paid', 'Customer' => 'Paid'];
                            $orderLog['user_id'] = $customer->id;
                            // $orderLog['status'] = 'Paid';
                            $this->saveOrderLog($orderLog);
                        }
                    }

                    if ($customer->e_allow_monthly_payment == '0') {
                        $orderid = $orderIds[0];
                        $order = Orders::where('id', $orderid)->first();
                        $order_notification = OrderNotifications::find(18);
                        if (!empty($order_notification) && $order_notification->is_active == 1) {
                            $notificationData = [];
                            $notificationData['i_order_id'] = $order->id;
                            $notificationData['e_msg_sent_to'] = 'Customer';
                            $notificationData['i_user_id'] = $order->i_customer_id;
                            $notificationData['v_message'] = str_replace('[ORDER_ID]', $order->v_order_id, $order_notification->text);
                            $this->saveNotifications($notificationData);
                        }
                    } else {
                        $notificationData = [];
                        $notificationData['i_order_id'] = '';
                        $notificationData['e_msg_sent_to'] = 'Customer';
                        $notificationData['i_user_id'] = $customer->id;
                        $notificationData['v_message'] = 'Auto payment complete';
                        $this->saveNotifications($notificationData);
                    }

                    if ($customer->e_allow_monthly_payment == '1') {
                        $orders = Orders::with(['order_detail'])->whereIn('v_order_id', $orderIds)->get();
                        $order_option = $this->getOrderOption();
                        $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
                        $discount_amount = $data['discount_amount'];
                        view()->share(['meta_title' => 'Monthly invoice', 'request_for' => 'Monthly invoice', 'record' => $orders, "customer" => $customer, 'paidAmount' => $orderTotal, 'orderTransaction' => $orderTransaction, 'order_option' => $order_option, 'invoiceId' => $invoiceId, 'discount_amount' => $discount_amount]);
                        $pdf = PDF::loadView('monthly_invoice', [$orders, $orderTransaction, $orderTotal, $customer, $order_option, $invoiceId, $discount_amount]);

                        file_put_contents(storage_path() . '/app/' . $pdfName, $pdf->output());
                        $monthlyInvoice = new MonthlyPaymentInvoice;
                        $monthlyInvoice->customer_id = $customer['id'];
                        $monthlyInvoice->invoice_no = $invoiceId;
                        $monthlyInvoice->order_id = json_encode($orderIds);
                        $monthlyInvoice->order_logs = json_encode($orderDetail);
                        $monthlyInvoice->invoice_date = Carbon::now();
                        $monthlyInvoice->payment_date = $customer->next_payment_date;
                        $monthlyInvoice->payment_id = $orderTransaction->v_payment_id;
                        $monthlyInvoice->amount = $orderTransaction->v_transaction_amount;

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

                        gc_collect_cycles();
                        unlink(storage_path() . '/app/' . $pdfName);
                    }
                    $order_detail_copy = view('admin.order_transactions.copy_add_payment_table', ['record' => $orderDetailEmail, 'totalOrderPayment' => $totalOrderPayment])->render();
                    $siteSettings = \App\Models\SiteSettings::first();
                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                        $mgClient = $this->getMailgunClient();
                        $domain = $this->getMailgunDomain();
                        $recipient = $customer['v_email'];
//                        $cc = $customer['v_email'];
                        $recipient_cc = $customer['v_cc_email'];
                        $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'Payment',
                            'o:testmode' => $mode,
                            'template' => PAYMENT_FROM_OTHER_SOURCE,
                            'v:USERNAME' => ucwords($customer['v_firstname']),
                            'v:ORDER_DETAIL_TABLE' => $order_detail_copy,
                            'v:PAYMENT_DATE' => (string) date('Y-m-d', strtotime($data['payment_date'])),
                            'v:PAYMENT_METHODS' => (string) ucwords($payment_method),
                            'v:TOTAL_AMOUNT' => (string) $orderTotal,
                        ));
                    }

                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        } else {
            return View('admin.order_transactions.add', array('title' => 'Add Payment'));
        }
    }

    public function addMonthlyPayment(Request $request) {
        $hashids = new Hashids();
        if ($request->isMethod('post')) {
            $data = $request->all();
            if (!empty($data)) {
                $customer_id = $hashids->decode($data['customer_id'])[0];
                $customer = Customers::find($customer_id);

                $orderIds = [];
                $orderDetail = [];

                $turnaround = $this->getTurnaround();

                $query = new Orders;

                $query = $query->with(['order_detail'])->whereHas('order_detail');

                $query = $query->join('customers', 'orders.i_customer_id', '=', 'customers.id')->where('customers.e_allow_monthly_payment', '1')->where('customers.id', $customer_id);
                $query = $query->select('orders.*');
                $query = $query->where('e_request_type', 'Place Order')->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('is_add_in_billing', '1');

                $totalOrdersAll = $query->get();
                $totalOrders = count($totalOrdersAll);
                $orderTotal = ($data['amount']) + $data['discount_amount'];
                $ordersTotal = 0;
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
                        $ordersTotal +=($needToPay - $paidAmount);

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

                $paidOldAmount = 0;
                $paidOldAmount = OrderTransactions::where('monthly_order_id', json_encode($orderIds))->where('is_half_pay', '1')->where('v_transaction_status', 'Approved')->sum('v_transaction_amount');
                $DueAmount = $ordersTotal - $paidOldAmount;
                $remainingAmount = ($ordersTotal - $orderTotal);
                if ($DueAmount <= 0 || $remainingAmount < 0) {
                    return 'DueAmountError';
                }

                $orderTransaction = new OrderTransactions;
                $orderTransaction->customer_id = $customer_id;
                if ($customer->e_allow_monthly_payment == '1') {
                    $orderTransaction->monthly_order_id = !empty($orderIds) ? json_encode($orderIds) : null;
                    $orderTransaction->is_monthly_payment = 1;
                }
                if ($remainingAmount > 0 && $DueAmount > 0) {
                    $orderTransaction->is_half_pay = 1;
                } else {
                    $orderTransaction->is_half_pay = 0;
                }
                $orderTransaction->v_payment_id = $data['payment_id'];
                $orderTransaction->v_transaction_amount = $data['amount'];
                $orderTransaction->v_transaction_status = $data['payment_status'];
                $orderTransaction->v_transaction_id = $data['transaction_id'];
                $orderTransaction->additional_amount = 0;
                $orderTransaction->discount_amount = $data['discount_amount'];
                $orderTransaction->v_transaction_currency = "USD";
                $orderTransaction->is_from_admin = 1;
                $payment_method = $data['payment_source'];
                if ($data['payment_source'] == "other") {
                    $payment_method = $data['other_source'];
                }
                $orderTransaction->e_payment_method = ucwords($payment_method);
                $orderTransaction->v_payment_date = date('Y-m-d', strtotime($data['payment_date']));
                $orderTransaction->created_at = Carbon::now();

                $pdfName = 'monthly_invoive_' . md5(uniqid(rand(), true) . microtime()) . '.pdf';
                $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
                $old_next_payment_date = $customer->next_payment_date;
                if ($orderTransaction->save()) {
                    $year = date('Y');
                    $month = date('m');
                    $files_name = $year . '/' . $month . '/' . $pdfName;
                    if (isset($totalOrdersAll) && !empty($totalOrdersAll)) {
                        foreach ($totalOrdersAll as $key1 => $order) {
                            $order->i_order_status_id = 7;
                            $order->is_monthly_payment_paid = 1;
                            $order->save();
                        }
                    }
                    $customer->next_payment_date = ($customer['payment_duration'] == 'monthly') ? date('Y-m-d', mktime(0, 0, 0, date('m') + 1, 7, date('Y'))) : date("Y-m-d", strtotime("+1 week"));
                    $customer->save();

                    $order_option = $this->getOrderOption();

                    $invoiceId = 'INV-' . str_replace('PM', '', $customer['v_cust_id']) . date('y') . date('m');
                    view()->share(['meta_title' => 'Monthly invoice', 'request_for' => 'Monthly invoice', 'record' => $totalOrdersAll, "customer" => $customer, 'paidAmount' => $ordersTotal, 'orderTransaction' => $orderTransaction, 'order_option' => $order_option, 'invoiceId' => $invoiceId, 'sewoutPaidAmount' => $sewoutPaidAmount]);
                    $pdf = PDF::loadView('monthly_invoice', [$totalOrdersAll, $orderTransaction, $ordersTotal, $customer, $order_option, $invoiceId]);
                    file_put_contents(storage_path() . '/app/' . $pdfName, $pdf->output());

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

                    $monthlyExistingInvoice = MonthlyPaymentInvoice::where(['invoice_no' => $invoiceId, 'customer_id' => $customer['id'], 'order_id' => json_encode($orderIds)])->count();
                    if ($monthlyExistingInvoice == 0) {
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
                        $monthlyInvoice->created_at = Carbon::now();
                    } else {
                        $monthlyInvoice = MonthlyPaymentInvoice::where(['invoice_no' => $invoiceId, 'customer_id' => $customer['id'], 'order_id' => json_encode($orderIds)])->first();
                        $total = $monthlyInvoice->amount + $orderTransaction->v_transaction_amount;
                        $monthlyInvoice->amount = $total;
                    }
                    $monthlyInvoice->invoice_url = $files_name;
                    $monthlyInvoice->save();

                    $notificationData = [];
                    $notificationData['i_order_id'] = 0;
                    $notificationData['e_msg_sent_to'] = 'Customer';
                    $notificationData['i_user_id'] = $customer->id;
                    $notificationData['v_message'] = 'Payment successful for invoice #' . $invoiceId . ' of $' . $orderTotal;
                    $notificationData['invoice_file'] = $files_name;
                    $notificationData['is_payment_notification'] = '1';
                    $this->saveNotifications($notificationData);

                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $recipient = $customer->v_email;
                    $recipient_cc = $customer->v_cc_email;
//                    $cc = $customer->v_email;
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $date = '';
                    $date_type = '';
                    if ($customer->payment_duration == "monthly") {
                        $date = date("M Y", strtotime("-1 months", strtotime($old_next_payment_date)));
                        $date_type = 'month';
                    } else if ($customer->payment_duration == "weekly") {
                        $date = date("d, M", strtotime("-1 week", strtotime($old_next_payment_date))) . ' - ' . date("d, M", strtotime($old_next_payment_date));
                        $date_type = 'week';
                    }
                    $siteSettings = \App\Models\SiteSettings::first();
                    if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                        $result = $mgClient->messages()->send($domain, array(
                            'from' => SITE_NAME . ' ' . NEW_ORDER_EMAIL_ID,
                            'to' => $recipient,
                            'cc' => $recipient_cc,
                            'subject' => 'Invoice for the ' . $date_type . ' of ' . $date,
                            'o:testmode' => $mode,
                            'template' => MONTHLY_PAYMENT,
                            'v:USERNAME' => ucwords($customer->v_firstname) . ' ' . ucwords($customer->v_lastname),
                            'attachment' => array(
                                array(
                                    'filePath' => storage_path() . '/app/' . $pdfName,
                                    'filename' => $pdfName,
                                )
                            )
                        ));
                    }
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        } else {
            return redirect('');
        }
    }

    public function findCustomer(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $json = [];
        if (isset($data['q']) && $data['q'] != '') {
            $records = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname', 'v_email', 'v_phone')->where(function ($query) use ($data) {
                        $query->where('e_email_verification', '1')->where('e_status', '1');
                    })->Where(function($query) use ($data) {
                $query->orWhere('v_firstname', 'LIKE', '%' . trim($data['q']) . '%')->orWhere('v_lastname', 'LIKE', '%' . trim($data['q']) . '%')->orWhere('v_edited_email', 'LIKE', '%' . trim($data['q']) . '%')->orWhere('v_phone', 'LIKE', '%' . trim($data['q']) . '%')->orWhere('v_email', 'LIKE', '%' . trim($data['q']) . '%');
            });

            $records = $records->get();

            if (isset($records) && !empty($records)) {
                foreach ($records as $val) {
                    $json[] = ['id' => $hashids->encode($val['id']), 'text' => '[' . $val['v_cust_id'] . '] - ' . $val['v_firstname'] . ' ' . $val['v_lastname'] . ' - [' . $val['v_email'] . '] - [' . $val['v_phone'] . ']'];
                }
            }
        }
        echo json_encode($json);
    }

    public function getCustomer($id, Request $request) {
        $data = $request->all();
        $json = [];
        if (isset($id) && $id != '') {
            $hashids = new Hashids();
            $id = $hashids->decode($id)[0];
            $record = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname', 'v_email', 'v_phone')->where(function ($query) use ($id) {
                $query->where('e_email_verification', '1')->where('e_status', '1')->where('id', $id);
            });

            $record = $record->first();

            if (isset($record) && !empty($record)) {
                $json = ['id' => $hashids->encode($record['id']), 'text' => '[' . $record['v_cust_id'] . '] - ' . $record['v_firstname'] . ' ' . $record['v_lastname'] . ' - [' . $record['v_email'] . '] - [' . $record['v_phone'] . ']'];
            }
        }
        echo json_encode($json);
    }

    public function getCustomerOrders($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $auth_user = auth()->guard('admin')->user();
        $customer = Customers::find($id);
        if ($customer->e_allow_monthly_payment == '1') {
            $orders = Orders::where('e_request_type', 'Place Order')->where('i_order_status_id', '6')->where('e_upfront_payment', '0')->where('is_monthly_payment_paid', 0)->where('e_allow_without_payment', '0')->where('i_customer_id', $id)->orderBy('updated_at', 'desc')->get();
        } else {
            $orders = Orders::where('e_request_type', 'Place Order')->where('i_order_status_id', '6')->where('is_monthly_payment_paid', 0)->where('e_allow_without_payment', '0')->where('i_customer_id', $id)->orderBy('updated_at', 'desc')->get();
        }

        if (isset($orders) && !empty($orders)) {
            $html = '';
            $orderIds = [];
            foreach ($orders as $key => $value) {
                $orderIds[] = $hashids->encode($value->v_order_id);
                $html .= '<option value="' . $hashids->encode($value->v_order_id) . '">' . $value->v_order_id . '</option>';
            }
            $data['html'] = $html;
            $data['monthly_allow'] = $customer->e_allow_monthly_payment;
            if ($customer->e_allow_monthly_payment == '1') {
                $data['select_value'] = json_encode($orderIds);
            }
            return $data;
        } else {
            return 'NO_ORDERS';
        }
        return 'FALSE';
    }

    public function getCustomerOrdersPrice($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $auth_user = auth()->guard('admin')->user();
        $order = Orders::where('v_order_id', $id)->first();
        $orderTotal = 0;
        if (isset($order) && !empty($order)) {
            $orderTotal = $order->d_total_price + ($order->is_sewout == 1 ? $order->sewout_price : 0);
        }
        return $orderTotal;
    }

}

?>
