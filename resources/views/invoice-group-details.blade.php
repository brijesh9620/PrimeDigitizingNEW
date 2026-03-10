<?php
use Hashids\Hashids;
use \App\Http\Controllers\Controller; ?>
@extends('layouts.main')
<link href="{{FRONT_ASSET_URL}}css/print.min.css{{ CSS_VERSION }}" rel="stylesheet" />
<link href="//fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,800;1,700&display=swap" rel="stylesheet"> 
<script src="{{FRONT_ASSET_URL}}js/print.min.js{{ JS_VERSION }}"></script>

@section('content')
<div class="placeorder-title text-right invoice-head" style="padding-bottom: 0px;max-width: 723px;">
    <a href="javascript:void(0);" class="btn btn-light float-right" onclick="printJS({printable:'{{SITE_URL}}order-reports-account/{{ $report->invoice_id }}', type:'pdf', showModal:true})">Print</a>
    <a href="{{SITE_URL}}order-reports-account/{{ $report->invoice_id }}" class="btn btn-light float-right">Download</a>
</div>
<!-- Content area -->
<div class="content invoice-details-page" style="max-width: 723px;">
    <!-- Order Group Invoice -->
    <div class="order-invoice-details" id="order-group-invoice">
        <!-- Invoice Content -->
        <div class="invoice-inner">
            <div class="invoice-header">
                <!-- <p>Date of download <span>INVOICE - PRIME DIGITIZING</span></p> -->
                <h4><span class="logo-img"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" style="max-width: 99px;"></span><!-- <span class="logo-name">Prime  Diziting</span> --></h4>
            </div>
            <div class="invoice-body">
                <h6 class="in-num">Invoice report</h6>
                <h6>{{ date('m/d/Y', strtotime(Controller::getTime('now'))) }}</h6>
                <ul class="info-detail clearfix">
                    <li>
                        <p>Sold To</p>
                        <span>{{ucwords($customer['v_firstname']) . ' ' . ucwords($customer['v_lastname'])}}</span>
                        <span>Member ID: {{$customer['v_cust_id']}}</span>
                        <?php 
                        $data = explode("$$", $customer['v_address_line_1']);
                        $v_address_line_1 = '';
                        $v_address_line_2 = '';
                        $v_city = '';
                        $v_state = '';
                        $v_zipcode = '';
                        if (count($data) > 1) {
                            $v_address_line_1 = $data[0];
                            $v_address_line_2 = ($data[1] ? ' '.$data[1] : '');
                            $v_city = ($data[2] ? ', '.$data[2] : '');
                            $v_state = ($data[3] ? ', '.$data[3] : '');
                            $v_zipcode = ($data[4] ? ' - '.$data[4] : '');
                        }
                        ?>
                        <span>{{$v_address_line_1}}{{$v_address_line_2}}{{$v_city}}{{$v_zipcode}}{{$v_state}}</span>
                        <span>{{$customer['v_phone']}}</span>
                    </li>
                </ul>
                <div class="invoice-detail-tbl order-details clearfix">
                    <h6>Order details</h6>
                    <div class="detail-tbl">
                        <table>
                            <thead>
                                <tr>
                                    <th class="text-left id">#</th>
                                    <th class="text-left dn">Design</th>
                                    <th class="text-left dna">Name</th>
                                    <th class="text-left od">Order Date</th>
                                    <th class="text-left on">Type</th>
                                    <th class="text-left on">Turnaround</th>
                                    <th class="text-left pr">Price</th>
                                    <th class="text-left od">Paid / Unpaid</th>
                                    <th class="text-left on">Invoice Number</th>
                                    <!-- <th class="text-left on">Order Number</th>
                                    <th class="text-left ad">Additional price</th>
                                    <th class="text-right swp">SewOut price</th>
                                    <th class="text-right tp">Total price</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                $subtotal = 0;
                                $promotional_saving = 0;
                                $total = 0;
                                $amount_due = 0;
                                foreach ($record as $key => $val) {
                                    $i = $i + 1;
                                    $subtotal = $subtotal + $val['d_total_price'] + $val['d_additional_cost'] + (($val['is_sewout'] == 1 && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0 );
                                    $promotional_saving = $promotional_saving + ($val['d_discount_amount'] ? $val['d_discount_amount'] : 0 );
                                    $total = $total + $val['d_total_price'] - $val['d_discount_amount'] + (($val['is_sewout'] == 1 && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0 );
                                    $amount_due = $amount_due + (($val['d_total_price'] + $val['d_additional_cost'] - $val['d_discount_amount']) + (($val['is_sewout'] == 1 && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0 ));
                                    ?>
                                    @if($val['is_cart_order'] == '1')
                                        <?php
                                            $orderDetail = [];
                                            if(isset($val['order_detail']['design_order_detail']) && $val['order_detail']['design_order_detail'] != '') {
                                                $orderDetail = json_decode($val['order_detail']['design_order_detail']);
                                                if (json_last_error() !== 0) {
                                                    $orderDetail[] = $val['order_detail']['design_order_detail'];
                                                }
                                            }
                                        ?>
                                    @endif
                                    <tr>
                                        <td class="text-left">{{$i}}</td>
                                        <td class="text-left"> 
                                            @if($val['is_cart_order'] == '1')   
                                                <?php
                                                $v_image = [];
                                                if (isset($orderDetail['0']->design) && $orderDetail['0']->design != '') {
                                                    $v_image = json_decode($orderDetail['0']->design);
                                                    if (json_last_error() !== 0) {
                                                        $v_image[] = $orderDetail['0']->design;
                                                    }
                                                }
                                                ?>
                                                @if(isset($v_image) && !empty($v_image))
                                                    @foreach($v_image as $index1 => $image)
                                                        @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                                                            <?php
                                                            $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                                            if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'design');
                                                            } else {
                                                                $generate_url = DEFAULT_IMAGE;
                                                            }
                                                            ?>
                                                            @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                                                <img id="image0" src="{{ $generate_url }}" width="40" height="40"/>
                                                            @else
                                                                <img id="image0" src="{{ DEFAULT_IMAGE }}" width="40" height="40"/>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @else                                       
                                                <?php 
                                                $designs = [];
                                                $convert_designs = [];
                                                $resize_designs = [];
                                                if ($val['order_detail']['v_design'] !== null && $val['order_detail']['v_design'] != '') {
                                                    $designs = json_decode($val['order_detail']['v_design']);
                                                    $convert_designs = json_decode($val['order_detail']['v_design_converted_file']);
                                                    $resize_designs = json_decode($val['order_detail']['v_resize_design_file']);
                                                    if (json_last_error() !== 0) {
                                                        $designs[] = $val['order_detail']['v_design'];
                                                        $convert_designs[] = $val['order_detail']['v_design_converted_file'];
                                                        $resize_designs[] = $val['order_detail']['v_resize_design_file'];
                                                    }
                                                } ?>
                                                @if(isset($designs) && !empty($designs))
                                                    @if (intval($val['v_order_id']) > LAST_ORDER)
                                                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$designs['0']))
                                                            <?php
                                                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH.'/'.$designs['0']);
                                                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $designs['0'];
                                                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                            //$download_url = SITE_URL . 'get-image/' . $designs['0'] . '/' . $filename;
                                                            ?>
                                                            @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                                <?php
                                                                if(empty($resize_designs)) {
                                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                                                                } else {
                                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                                                                }
                                                                ?>
                                                                <img id="image0" src="{{ $generate_url }}" width="40" height="40"/>
                                                            @else
                                                                <img id="image0" src="{{ DEFAULT_IMAGE }}" width="40" height="40"/>
                                                            @endif
                                                        @endif
                                                    @else
                                                        @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$designs['0']))
                                                            <?php
                                                            $file_size = Storage::disk('s3')->size(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0']);
                                                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                            //$download_url = SITE_URL . 'get-image/' . $designs['0'] . '/' . $filename;
                                                            ?>
                                                            @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                                <?php
                                                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0'], 'exists');
                                                                ?>
                                                                @if($val['v_order_id'] > LAST_OLD_ORDER)
                                                                <img id="image0" src="{{ $generate_url }}" width="48" height="48" style="max-width: 48px;max-height: 48px;"/>
                                                                @endif
                                                            @else
                                                                <img id="image0" src="{{ DEFAULT_IMAGE }}" width="48" height="48" style="max-width: 48px;max-height: 48px;"/>
                                                            @endif
                                                        @endif
                                                    @endif
                                                @else
                                                    <img id="image0" src="{{ DEFAULT_IMAGE }}" width="40" height="40"/>
                                                @endif  
                                            @endif                                            
                                        </td>
                                        <td class="name text-left">{{ ( $val['is_cart_order'] == 1 ? ((count($orderDetail) > 1) ? MULTIPLE_DESIGNS : $orderDetail['0']->design_name) :ucwords($val['order_detail']['v_design_name'])) }}</td>
                                        <td class="text-left">{{ date('m/d/Y', strtotime(Controller::getTime($val['created_at']))) }}</td>
                                        <td class="text-left">{{ $val['is_cart_order'] == 1 ? '-' : $val['request_type'] }}</td>
                                        <td class="text-left">{{ ($val['is_cart_order'] == 1 ? '-' : $order_option['turnaround'][$val['order_detail']['v_turnaround']] ) }}</td>
                                        <td class="text-right">${{number_format($val['d_total_price'] + $val['d_additional_cost'] + (($val['is_sewout'] == 1 && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0 ), 2, '.', ',')}}</td>
                                        <td class="text-left">{{ (($val['i_order_status_id'] == '7') ? 'Paid' : 'Unpaid' ) }}</td>
                                        <td class="text-left">{{($val['v_invoice_id'] != '') ? $val['v_invoice_id'] : 'INV-'.substr( auth()->guard('web')->user()->v_cust_id, -3 ).$val['v_order_id'] }}</td>
                                        <!-- <td class="text-left">{{$val['v_order_id']}}</td>
                                        <td class="text-right">${{$val['d_total_price']}}</td>
                                        <td class="text-right">{{($val['d_additional_cost'] ? '$'.$val['d_additional_cost'] : '-' )}}</td>
                                        <td class="text-right">{{(($val['is_sewout'] == 1) ? '$'.number_format($val['sewout_price'], 2, '.', ',') : '-' )}}</td> -->
                                    </tr>
                                    <?php
                                }
                                ?>
                                
                                <!-- <tr>       
                                    <td>2</td>
                                    <td>
                                        <div class="invoice-thumb">
                                            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="48" height="48" fill="#C4C4C4"/>
                                            </svg>
                                            <span class="name">Design name will be here</span>
                                        </div>
                                    </td>
                                    <td class="text-left">123456789</td>
                                    <td class="text-left">12/12/12</td>
                                    <td class="text-right">$40.00</td>
                                    <td class="text-right">$4.00</td>
                                    <td class="text-right">$44.00</td>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                    <div class="invoice-footer">
                        <table>
                            <tr>
                                <th>Subtotal</th>
                                <td>${{number_format($subtotal, 2, '.', ',')}}</td>
                            </tr>
                            <tr>
                                <th>Promotional savings</th>
                                <td>{{($promotional_saving ? '-$'.number_format($promotional_saving, 2, '.', ',') : '-' )}}</td>
                                <!-- <td>-${{number_format($promotional_saving, 2, '.', ',')}}</td> -->
                            </tr>
                            <tr>
                                <th>Total</th>
                                <td>${{number_format($total, 2, '.', ',')}}</td>
                            </tr>
                            <tr>
                                <th>Amount paid</th>
                                <td>${{number_format($paidAmount, 2, '.', ',')}}</td>
                            </tr>
                            <tr>
                                <th>Amount due</th>
                                <td><b style="font-weight:600;">${{number_format((($subtotal - $promotional_saving) - $paidAmount), 2, '.', ',')}}</b></td>
                            </tr>
                        </table>
                    </div>
                </div>
                @if(isset($payment) && !empty($payment))
                <div class="invoice-detail-tbl payment-details clearfix">
                    <h6>Payment details</h6>
                    <div class="detail-tbl">
                        <table>
                            <thead>
                                <tr>
                                    <th class="text-left">Payment date</th>
                                    <th class="text-left">Payment ID</th>
                                    <th class="text-left">Payment Method</th>
                                    <th class="text-right">Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($payment) && !empty($payment))
                                    @foreach ($record as $key => $val)
                                        @foreach($val['order_payment_transaction'] as $key => $value)
                                        <tr>
                                            <td class="text-left">{{ date('d-m-Y', strtotime(Controller::getTime($value['created_at']))) }}</td>
                                            <td class="text-left">{{$value['v_payment_id']}}</td>
                                            <td class="text-left">{{(strtolower($value['e_payment_method']) == 'stripe') ? $payment[$key]['card']['brand'].' '. 'XXXXXXXXXXXX'.$payment[$key]['card']['last4'] : $value['e_payment_method']}}</td>
                                            <td class="text-right">${{$value['v_transaction_amount']}}</td>
                                        </tr>
                                        @endforeach
                                    @endforeach
                                @endif
                                <!-- <tr>
                                    <td class="text-left">Date</td>
                                    <td class="text-left">1234567890</td>
                                    <td class="text-left">Visa XXXXXXXXXXXX0002</td>
                                    <td class="text-right">$40.00</td>
                                </tr> -->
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


<script type='text/javascript'>
    /*$(document).on("click", "#download", function(){
        //console.log("TEst");
        var report = '<?php echo json_encode($report) ?>';
        console.log(report);
        $.ajax({
            type:'POST',
            url:SITE_URL+'order-reports-account/download',
            dataType: "json",
            data : {report:report},
            success:function(data) {
                return false;
            }
        });
    });*/
</script>

@stop
