<?php

use Hashids\Hashids;
use \App\Http\Controllers\Controller;
?>
@extends(ADMIN_LAYOUT)
<link href="{{FRONT_ASSET_URL}}css/print.min.css{{ CSS_VERSION }}" rel="stylesheet" />
<link href="//fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,800;1,700&display=swap" rel="stylesheet"> 
<style>
    @import url('//fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;0,800;1,300;1,400;1,600;1,700;1,800&display=swap');
</style>
<script src="{{FRONT_ASSET_URL}}js/print.min.js{{ JS_VERSION }}"></script>

@section('content')

<div class="invoice-main-content">
<!-- Page header -->
<div class="placeorder-title text-right invoice-head" style="padding-bottom: 0px;">
    <a href="javascript:void(0);" class="btn btn-ouline-primary float-right" onclick="printJS({printable:'{{ADMIN_URL}}single-invoice/{{ $order_id }}/download', type:'pdf', showModal:true})">Print</a>
    <a href="{{ADMIN_URL}}single-invoice/{{ $order_id }}/download" class="btn btn-ouline-primary float-right">Download</a>
</div>

<!-- Content area -->
<div class="content invoice-details-page">
    <!-- Order Group Invoice -->
    <div class="order-invoice-details" id="order-individual-invoice">
        <!-- Invoice Content -->
        <div class="invoice-inner">
            <div class="invoice-header">
                <!-- <p>Date of download <span>INVOICE - PRIME DIGITIZING</span></p> -->
                <h4><span class="logo-img"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" style="max-width: 99px;"></span><!-- <span class="logo-name">Prime  Digitizing</span> --></h4>
            </div>
            <div class="invoice-body">
                <h6 class="in-num">{{(isset($record['v_invoice_id']) && $record['v_invoice_id'] != '') ? $record['v_invoice_id'] : 'INV-'.substr( $customer['v_cust_id'], -3 ).$record['v_order_id'] }}</h6>
                <h6>{{date('m/d/Y', strtotime(Controller::getTime('now')))}}</h6>
                <ul class="info-detail clearfix">
                    <li>
                        <div class="info-one">
                            <p>Order Number</p>
                            <span>{{$record['v_order_id']}}</span>
                        </div>
                        <div class="info-two">
                            <p>Order Date</p>
                            <span>{{ date('d-m-Y', strtotime(Controller::getTime($record['created_at']))) }}</span>
                        </div>
                    </li>
                    <li>
                        <p>Sold To</p>
                        <span>{{ucwords($record['customer']['v_firstname']) . ' ' . ucwords($record['customer']['v_lastname'])}}</span>
                        <span>Member ID: {{$record['customer']['v_cust_id']}}</span>
                        <?php
                        $data = explode("$$", $record['customer']['v_address_line_1']);
                        $v_address_line_1 = '';
                        $v_address_line_2 = '';
                        $v_city = '';
                        $v_state = '';
                        $v_zipcode = '';
                        if (count($data) > 1) {
                            $v_address_line_1 = $data[0];
                            $v_address_line_2 = ($data[1] ? ' ' . $data[1] : '');
                            $v_city = ($data[2] ? ', ' . $data[2] : '');
                            $v_state = ($data[3] ? ', ' . $data[3] : '');
                            $v_zipcode = ($data[4] ? ' - ' . $data[4] : '');
                        }
                        ?>
                        <span>{{$v_address_line_1}}{{$v_address_line_2}}{{$v_city}}{{$v_zipcode}}{{$v_state}}</span>
                        <span>{{$record['customer']['v_phone']}}</span>
                    </li>
                </ul>
                <div class="invoice-detail-tbl order-details clearfix">
                    <h6>Order details</h6>
                    <div class="detail-tbl">
                        <table>
                            <thead>
                                <tr>
                                    <th class="text-left design-name">Design</th>
                                    <th class="text-left de-name">Name</th>
                                    <th class="text-right price">Price</th>
                                    @if($record['is_cart_order'] == '1')
                                        <th class="text-right additional-price">Discounted Price</th>
                                    @else
                                        <th class="text-right additional-price">Additional price</th>
                                        <th class="text-right sewOut-price">SewOut price</th>
                                    @endif
                                    <th class="text-right total-price">Total price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($record['is_cart_order'] == '1')
                                    <?php
                                    $orderDetail = [];
                                    if(isset($record->order_detail->design_order_detail) && $record->order_detail->design_order_detail != '') {
                                        $orderDetail = json_decode($record->order_detail->design_order_detail);
                                        if (json_last_error() !== 0) {
                                            $orderDetail[] = $record->order_detail->design_order_detail;
                                        }
                                    }
                                    ?>

                                    @if(isset($orderDetail) && !empty($orderDetail))
                                        @foreach ($orderDetail as $key => $order)
                                            <tr>
                                                <td class="text-left design-name">
                                                    <?php
                                                        $v_image = [];
                                                        if (isset($order->design) && $order->design != '') {
                                                            $v_image = json_decode($order->design);
                                                            if (json_last_error() !== 0) {
                                                                $v_image[] = $order->design;
                                                            }
                                                        }
                                                    ?>
                                                    @if(isset($v_image) && !empty($v_image))
                                                        @foreach($v_image as $index1 => $image)
                                                            @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                                                                <?php
                                                                $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'design');
                                                                ?>
                                                                @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                                                    <img id="image0" src="{{ $generate_url }}" width="48" height="48" style="max-width: 48px;max-height: 48px;"/>
                                                                @else
                                                                    <img id="image0" src="{{ DEFAULT_IMAGE }}" width="48" height="48" style="max-width: 48px;max-height: 48px;"/>
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </td>
                                                <td class="text-left name">{{ucwords($order->design_name)}}</td>
                                                <td class="text-right price">{{$order->is_free == '1' ? 'Free' : "$".$order->price}}</td>
                                                <td class="text-right sewOut-price">{{($order->discount_price == '' ? '-' : "$".$order->discount_price)}}</td>
                                                <td class="text-right total-price">{{$order->is_free == '1' ? 'Free' : ($order->discount_price == '' ? "$".($order->price) : "$".$order->discount_price)}}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                @else
                                    <tr>
                                        <td class="text-left design-name">
                                            <?php
                                            $designs = [];
                                            $resize_designs = [];
                                            $convert_designs = [];
                                            if ($record['order_detail']['v_design'] !== null && $record['order_detail']['v_design'] != '') {
                                                $designs = json_decode($record['order_detail']['v_design']);
                                                $convert_designs = json_decode($record['order_detail']['v_design_converted_file']);
                                                $resize_designs = json_decode($record['order_detail']['v_resize_design_file']);
                                                if (json_last_error() !== 0) {
                                                    $designs[] = $record['order_detail']['v_design'];
                                                    $convert_designs[] = $record['order_detail']['v_design_converted_file'];
                                                    $resize_designs[] = $record['order_detail']['v_resize_design_file'];
                                                }
                                            }
                                            ?>
                                            @if(isset($designs) && !empty($designs))
                                                @if (intval($record->v_order_id) > LAST_ORDER)
                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$designs['0']))
                                                        <?php
                                                        $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $designs['0']);
                                                        $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                        ?>
                                                        @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                            <?php
                                                            if(empty($resize_designs)) {
                                                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                                                            } else {
                                                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                                                            }
                                                            ?>
                                                            <img id="image0" src="{{ $generate_url }}" width="48" height="48" style="max-width: 48px;max-height: 48px;"/>
                                                        @else
                                                            <img id="image0" src="{{ DEFAULT_IMAGE }}" width="48" height="48" style="max-width: 48px;max-height: 48px;"/>
                                                        @endif
                                                    @endif
                                                @else
                                                    @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$designs['0']))
                                                        <?php
                                                        $file_size = Storage::disk('s3')->size(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0']);
                                                        $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                        ?>
                                                        @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                            <?php
                                                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0'], 'exists');
                                                            ?>
                                                            @if($record->v_order_id > LAST_OLD_ORDER)
                                                            <img id="image0" src="{{ $generate_url }}" width="48" height="48" style="max-width: 48px;max-height: 48px;"/>
                                                            @endif
                                                        @else
                                                            <img id="image0" src="{{ DEFAULT_IMAGE }}" width="48" height="48" style="max-width: 48px;max-height: 48px;"/>
                                                        @endif
                                                    @endif
                                                @endif
                                            @else
                                            <img id="image0" src="{{ DEFAULT_IMAGE }}" width="48" height="48" style="max-width: 48px;max-height: 48px;"/>
                                            @endif
                                        </td>
                                        <td class="text-left name">{{ucwords($record['order_detail']['v_design_name'])}}</td>
                                        <td class="text-right price">${{$record['d_total_price']}}</td>
                                        <td class="text-right additional-price">{{($record['d_additional_cost'] ? '$'.$record['d_additional_cost'] : '-' )}}</td>
                                        <td class="text-right sewOut-price">{{(($record['is_sewout'] == 1 && $record['is_sewout_mandatory'] == '0' ) ? '$'.number_format($record['sewout_price'], 2, '.', ',') : '-' )}}</td>
                                        <td class="text-right total-price">${{number_format($record['d_total_price'] + $record['d_additional_cost'] + (($record['is_sewout'] == 1 && $record['is_sewout_mandatory'] == '0') ? $record['sewout_price'] : 0 ), 2, '.', ',')}}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="invoice-footer">
                        <table>
                            <tr class="subtotal">
                                <th>Subtotal</th>
                                <td>${{number_format($record['d_total_price'] + $record['d_additional_cost'] + (($record['is_sewout'] == 1 && $record['is_sewout_mandatory'] == '0') ? $record['sewout_price'] : 0 ), 2, '.', ',')}}</td>
                            </tr>
                            <tr class="promotionl-saving">
                                <th>Promotional savings</th>
                                <td>{{($record['d_discount_amount'] ? '-$'.$record['d_discount_amount'] : '-' )}}</td>
                            </tr>
                            <tr class="total">
                                <th>Total</th>
                                <td>${{number_format($record['d_total_price'] - $record['d_discount_amount'] + (($record['is_sewout'] == 1 && $record['is_sewout_mandatory'] == '0') ? $record['sewout_price'] : 0 ), 2, '.', ',')}}</td>
                            </tr>
                            <tr class="amount-paid">
                                <th>Amount paid</th>
                                <td>${{number_format($paidAmount, 2, '.', ',')}}</td>
                            </tr>
                            <tr class="amount-due">
                                <th>Amount due</th>
                                <td><b style="font-weight:600;">${{number_format((($record['d_total_price'] + $record['d_additional_cost'] - $record['d_discount_amount']) + (($record['is_sewout'] == 1 && $record['is_sewout_mandatory'] == '0') ? $record['sewout_price'] : 0 )) - $paidAmount, 2, '.', ',')}}</b></td>
                            </tr>
                        </table>
                    </div>
                </div>
                @if((isset($payment) && !empty($payment)))
                <div class="invoice-detail-tbl payment-details clearfix">
                    <h6>Payment details</h6>
                    <div class="detail-tbl">
                        <table>
                            <thead>
                                <tr>
                                    <th class="text-left payment-date">Payment date</th>
                                    <th class="text-left payment-id">Payment ID</th>
                                    <th class="text-left Payment-method">Payment Method</th>
                                    <th class="text-right total-amount">Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($payment) && $payment != '')
                                @foreach($record['order_payment_transaction'] as $key => $value)
                                <tr>
                                    <td class="text-left payment-date">{{ date('m/d/Y', strtotime(Controller::getTime($value['created_at']))) }}</td>
                                    <td class="text-left payment-id">{{$value['v_payment_id']}}</td>
                                    <td class="text-left payment-method">{{(strtolower($value['e_payment_method']) == 'stripe') ? $payment[$key]['card']['brand'].' '. 'XXXXXXXXXXXX'.$payment[$key]['card']['last4'] : 'PayPal'}}</td>
                                    <td class="text-right total-amount">${{$value['v_transaction_amount']}}</td>
                                </tr>
                                @endforeach
                                @endif
                                @if(isset($record['order_refund_transaction']) && !empty($record['order_refund_transaction']))
                                @foreach($record['order_refund_transaction'] as $key1 => $value1)
                                <tr>
                                    <td class="text-left payment-date">{{ date('m/d/Y', strtotime(Controller::getTime($value1['created_at']))) }}</td>
                                    <td class="text-left payment-id">{{$value1['v_refund_id']}}</td>
                                    <td class="text-left payment-method">{{ $value1['e_payment_method'] == 'Stripe' ? 'Stripe Refund' : 'PayPal Refund' }}</td>
                                    <td class="text-right total-amount">{{ '$'.number_format($value1['v_refund_amount'], 2) }}</td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
                <div class="download-pagi">
                    <ul class="clearfix" style="background-color:#fff;">
                        <li class="text-left float-left">Prime  Digitizing</li>
                        <li class="text-right float-right">1/1</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- End Invoice Content -->
    </div>
    <!-- End Order Group Invoice -->
</div>
</div>

<script type='text/javascript'>

</script>

@stop
