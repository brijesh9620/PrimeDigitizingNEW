<?php

use \App\Http\Controllers\Controller;
use Carbon\Carbon;
use Hashids\Hashids;
$hashids = new Hashids();
?>
@extends(ADMIN_LAYOUT)
@section('content')

<link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}assets/css/place-order.css">
<link href="{{ ADMIN_ASSET_URL }}assets/css/components/tabs-accordian/custom-tabs.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/tables/table-basic.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/components/timeline/custom-timeline.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/apps/mailing-chat.css" rel="stylesheet" type="text/css" />
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>
<link href="{{FRONT_ASSET_URL}}css/components.min.css" rel="stylesheet" type="text/css">
<script src="{{ ADMIN_ASSET_URL }}assets/js/apps/mailbox-chat.js"></script>
<style>
    .error-inner{color:red;}
    .hide{display: none !important;}
    .table-hover:not(.table-dark) tbody tr:hover {
        background-color: none !important; 
        -webkit-transform: none !important; 
        transform: none !important; 
    }
</style>

<div class="layout-px-spacing">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Orders</a></li>
                <li class="breadcrumb-item active"  aria-current="page"><a href="javascript:void(0);">Order Details - {{ $record->v_order_id }}</a></li>
            </ol>
        </nav>
    </div>

    <div class="row layout-top-spacing" id="cancel-row">
        <div id="tabsVertical"  class="col-xl-9 col-lg-9 col-md-9 col-sm-9 layout-spacing">
            <div class="statbox widget box box-shadow">
                <div class="widget-header">
                    <div class="row">
                        <div class="col-xl-9 col-lg-6 col-md-6 col-sm-6">
                            <h4>Order Details - {{ $record->v_order_id }} <span class="badge outline-badge-primary">Completed</span>
                            </h4>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mt-2 text-right">
                            <div class="actions">
                                <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                    <div class="btn-group" role="group">
                                        <button id="btnGroupVerticalDrop1" type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Manage
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">
                                            @if((($record->customer->e_allow_monthly_payment == '1') && (($record->is_monthly_payment_paid == 0 && $record->i_order_status_id == '7') || ($record->e_upfront_payment == '1' || $record->is_add_in_billing == '0'))) || ($record->customer->e_allow_monthly_payment == '0' && $record->is_monthly_payment_paid == 0 ))
                                                <a class="copy dropdown-item" href="{{ADMIN_URL.'single-invoice/'.$vid}}" target="_blank"><i class="fa fa-file"></i> Invoice</a>

                                                @if($record->i_order_status_id == '6')
                                                <?php
                                                $invoice_class = 'hide';
                                                if ($record->v_invoice_count > 0) {
                                                    $invoice_class = '';
                                                }
                                                ?>
                                                <a class="dropdown-item mail_pdf" data-url="{{ADMIN_URL.'single-invoice/'.$vid.'/email'}}" data-id="{{$vid}}" rel="" href="javascript:void(0);" title="Edit" ><i class="fa fa-envelope"></i> Send Invoice <span class="badge badge-danger {{$invoice_class}}" id="invoice_{{$vid}}">{{$record->v_invoice_count}}</span> </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="widget-content widget-content-area vertical-pill widget-boxs">
                    <div class="row">
                        <div class="col-sm-1 col-12">
                            <div class="nav flex-column nav-pills mb-sm-0 mb-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                <a class="nav-link {{ isset($chat) && $chat == "chat" ? "" : "active"}} mb-2" id="v-order-details-tab" data-toggle="pill" href="#v-order-details" role="tab" aria-controls="v-order-details" aria-selected="true">Details</a>
                                <?php
                                $orderDetail = [];
                                if(isset($record->order_detail->design_order_detail) && $record->order_detail->design_order_detail != '') {
                                    $orderDetail = json_decode($record->order_detail->design_order_detail);
                                    if (json_last_error() !== 0) {
                                        $orderDetail[] = $record->order_detail->design_order_detail;
                                    }
                                }
                                $totalAmount = 0;
                                foreach ($orderDetail as $key => $value) {
                                    $totalAmount += $value->is_free == '1' ? 0 : ($value->discount_price == '' ? ($value->price - ($value->coupon_amount != null ? $value->coupon_amount : 0)) : $value->discount_price);
                                }
                                ?>
                                @if($totalAmount > 0)
                                    <a class="nav-link mb-2" id="v-order-payment-tab" data-toggle="pill" href="#v-order-payment" role="tab" aria-controls="v-order-payment" aria-selected="false">Payment</a>
                                @endif

                                <a class="chat-link nav-link mb-2 {{ isset($chat) && $chat == "chat" ? "active" : ""}}" id="v-order-chat-tab" data-toggle="pill" href="#v-order-chat" role="tab" aria-controls="v-order-chat" aria-selected="false">Chat 
                                    <?php $class = 'hide'; ?>
                                    @if($orderChatCount > 0)
                                    <?php $class = '' ?>
                                    @endif
                                    <span class="chat-alert chat_noti_alert {{$class}}"></span>
                                </a>

                                <a class="nav-link" id="v-order-logs-tab" data-toggle="pill" href="#v-order-logs" role="tab" aria-controls="v-order-logs" aria-selected="false">Logs</a>
                            </div>
                        </div>

                        <div class="col-sm-10 col-12 ml-5">
                            <div class="tab-content" id="v-pills-tabContent">
                                <div class="tab-pane fade  {{ isset($chat) && $chat == "chat" ? "" : "show active"}}" id="v-order-details" role="tabpanel" aria-labelledby="v-order-details">
                                    <div class="row static-info">
                                        <div class="col-lg-12">
                                            <div class="table-responsive mb-4">
                                                <table class="table table-striped table-bordered table-hover dataTable">
                                                    <thead>
                                                        <tr role="row" class="heading">
                                                            <th>No.</th>
                                                            <th>Design Name</th>
                                                            <th>Design Image</th>
                                                            <th>SKU</th>
                                                            <th>Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if(isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0)
                                                            @foreach ($orderDetail as $key => $order)
                                                            <tr>
                                                                <td>{{$key + 1}}</td>
                                                                <td>{{ucwords($order->design_name)}}</td>
                                                                <td>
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
                                                                                    <div class="cart-image float-left">
                                                                                        <img class="img-fluid" src="{{$generate_url}}" width="130" alt="" />
                                                                                    </div>
                                                                                @else
                                                                                    
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                </td>
                                                                <td><a href="{{ADMIN_URL}}design"> {{$order->design_sku}} </a></td>
                                                                <td><strong>{{$order->is_free == '1' ? 'Free' : ($order->discount_price == '' ? "$".($order->price - ($order->coupon_amount != null ? $order->coupon_amount : 0)) : "$".$order->discount_price)}}</strong></td>
                                                            </tr>
                                                            @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row static-info">
                                        <div class="col-lg-7"></div>
                                        <div class="col-lg-5">
                                            <?php
                                            $payment_transaction = $record->payment_transaction;
                                            $paidAmount = 0;
                                            if (isset($payment_transaction) && !empty($payment_transaction)){
                                                foreach($payment_transaction as $index => $value) {
                                                    $paidAmount += $value->v_transaction_amount;
                                                }
                                            }
                                            ?>
                                            <div class="table-responsive mb-4">
                                                <table class="table table-striped table-bordered table-hover dataTable">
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
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="v-order-payment" role="tabpanel" aria-labelledby="v-order-payment-tab">
                                    <?php
                                    $payment_transaction = $record->payment_transaction;
                                    $totalTransaction = count($payment_transaction);
                                    ?>

                                    @if(($totalTransaction > 0 && $record->is_delete==0))
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered dataTable">
                                                        <thead>
                                                            <tr>
                                                                <th>Payment Date</th>
                                                                <th>Total Amount</th>
                                                                <th>Payment ID</th>
                                                                <th>Payment Method</th>
                                                                <th>Payment ip</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @if (isset($payment_transaction) && !empty($payment_transaction))
                                                            @foreach($payment_transaction as $index => $val)
                                                            <tr>
                                                                <td width='22%'>{{date(' m-d-Y H:i', strtotime(Controller::getTime($val->created_at, $record->customer->timezone)))}}</td>
                                                                <td>{{ '$'.number_format($val->v_transaction_amount, 2) }}</td>
                                                                <td>{{ $val->v_payment_id }}</td>
                                                                <td>{{ $val->e_payment_method }}</td>
                                                                <td>{{ $val->v_payment_ip }}</td>
                                                                <td>{{ $val->v_transaction_status == 'Approved' ? 'Success' : 'Failed' }}</td>
                                                            </tr>
                                                            @endforeach
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="tab-pane fade {{ isset($chat) && $chat == "chat" ? "show active" : ""}}" id="v-order-chat" role="tabpanel" aria-labelledby="v-order-chat">
                                    <div class="row">
                                        @if(in_array(auth()->guard('admin')->user()->e_user_type, ['Admin', 'Support']))
                                        <div class="chat-section layout-top-spacing">
                                            <div class="chat-system">
                                                <div class="chat-box">
                                                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                                        @include('admin.orders.order_discussion', ['from' => 'Admin'])
                                                    @elseif(auth()->guard('admin')->user()->e_user_type == 'Support')
                                                        @include('admin.orders.order_discussion', ['from' => 'Support'])
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="v-order-logs" role="tabpanel" aria-labelledby="v-order-logs">
                                    @include('admin.elements.order_layouts.order_logs')
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('admin.elements.order_layouts.order_detail_sidebar')
    </div>
</div>
<script src="{{ADMIN_ASSET_URL}}assets/js/file-input.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        @if (Session::has('success-message'))
            toastr.success('{{ Session::get("success-message") }}', 'Success!');
        @endif
        @if (Session::has('error-message'))
            toastr.error('{{ Session::get("error-message") }}', 'error!');
        @endif
         
        OrderDetailPage.init();
        $("#open-order-history").click(function(){
            if ($("#order-history").is(":hidden")) {
                $("#order-history").slideDown("slow");
            } else {
                $("#order-history").slideUp("slow");
            }
        });
        $('#privateNoteFrm').on('submit', function(){
            if (form_valid('#privateNoteFrm')) {
                var estimated_price = $('#privateNoteFrm #private_note').val();
                var postData = $("#privateNoteFrm").serialize();
                $('#private_note_btn').attr('disabled', 'disabled');
                $.post(ADMIN_URL + 'order/update-private-note', postData, function (data) {
                    if (data.msg == 'TRUE') {
                        $('#privateNoteFrm #private_note').val(data.private_note)
                        $('#private_note_btn').removeAttr('disabled');
                        toastr.success('Private note saved.', 'Success!');
                        setTimeout(function () {
                        //    window.location.href = window.location.href;
                        }, 1000);
                    } else {
                        toastr.error('Please try again later.', 'Error!');
                    }
                    $('#private_note_btn').removeAttr('disabled');
                }).fail(function (response) {
                    $('#private_note_btn').removeAttr('disabled');
                    toastr.error('Please try again later.', 'Error!');
                });
            }
            return false
        });

        $('#chat-conversation-box-scroll #chat').animate({
        scrollTop: $('#chat-conversation-box-scroll #chat').prop("scrollHeight")
        }, 500);

        $('#msg_send_btn').click(function(e) {
            e.preventDefault();
            var message_text = $('#message_text').val();
            $('#msg_send_btn').attr('disabled', 'disabled');
            if ((message_text != '' && $.trim(message_text) !== '') || attachmentFiles.length > 0) {
                var postData = new FormData();
                for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                    postData.append("attachments[]", attachmentFiles[i].file);
                }
                postData.append("message_text", message_text);
                postData.append("order_id", '{{ $id }}');
                postData.append("page_type", 'Order');
                $.ajax({
                    url: '{{ ADMIN_URL }}order/send-comment',
                    data: postData,
                    processData: false,
                    contentType: false,
                    type: "POST",
                    success: function(data) {
                        if (data == 'FALSE') {
                            toastr.error('Please try again later.', 'Error!');
                        } else {
                            attachmentFiles = [];
                            $('#image_attachment_input').val('');
                            $('#image_upload_preview').html('');
                            if ($('#order-comment-' + data.id).length == 0) {
                                var attachmentHtml = '';
                                if (data.attach_html !== '' && data.attach_html.length > 0) {
                                    attachmentHtml += '<div class="bubble me" id=""><div class="attachments margin-top-5">';
                                    $.each(data.attach_html, function (index, val) {
                                        attachmentHtml += data.attach_html[index];
                                    });
                                    attachmentHtml += '</div>';
                                }
                                var cmt = (data.v_comments !== null && data.v_comments != '' ? '<div class="bubble me" id="">' + nl2br(data.v_comments) + '</div>' : '');
                                var html = '<div id="order-comment-' + data.id + '"><div class="entete me" id="order-comment-' + data.id + '"><h2 class="no-margin chat-customer">You</h2> <h3 class="no-margin chat-time">' + data.created_at + '</h3></div>' + cmt + '' + attachmentHtml + ' </div></div>';
                                $('#chat-conversation-box-scroll #chat').append(html);
                                $('#chat-conversation-box-scroll #chat').animate({
                                    scrollTop: $('#chat-conversation-box-scroll #chat').prop("scrollHeight")
                                }, 500);
                            }

                            $('#message_text').val('');
                            $('#msg_send_btn').removeAttr('disabled');
                        }
                    },
                    error: function(data) {
                        // alert("ERROR - " + data.responseText);
                    }
                });
            } else {
                $('#message_text').focus();
                $('#msg_send_btn').removeAttr('disabled');
            }
        });
    });
</script>
@stop