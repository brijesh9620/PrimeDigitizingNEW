<?php

use \App\Http\Controllers\Controller;
use Carbon\Carbon;
use Hashids\Hashids;

$hashids = new Hashids();
?>
@extends(ADMIN_LAYOUT)
@section('content')

<!--<link href="{{ SITE_URL }}css/order-descussion.css" rel="stylesheet" />-->
<!--<script src="{{FRONT_ASSET_URL}}js/plugins/media/fancybox.min.js{{ JS_VERSION }}"></script>-->
<link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}assets/css/place-order.css">
<link href="{{ ADMIN_ASSET_URL }}assets/css/components/tabs-accordian/custom-tabs.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/tables/table-basic.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/components/timeline/custom-timeline.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/apps/mailing-chat.css" rel="stylesheet" type="text/css" />
<script src="{{ ADMIN_ASSET_URL }}assets/js/apps/mailbox-chat.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>
<link href="{{FRONT_ASSET_URL}}css/components.min.css" rel="stylesheet" type="text/css">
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
            {{-- <div class="title">
                <h3>Order Details</h3>
            </div> --}}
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
                        <!--<div class="col-xl-12 col-md-12 col-sm-12 col-12">-->
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <h4>{{($record->request_type=='Vectors')? 'Vector Art':$record->request_type}} Order Details - {{ $record->v_order_id }} 
                                @if($record['is_delete']==1)
                                <span class="badge outline-badge-danger">Canceled</span>
                                @elseif($record->i_order_status_id == 2)
                                <span class="badge outline-badge-warning">{{ $record->order_status->v_status }}</span>
                                <!--                                @elseif($record->i_order_status_id == 3 && $record->v_additional_cost_approved_by == 'Admin' && isset($record->additional_cost_approved_by->id))
                                                                <span class="label label-success">Additional Cost Approved by {{ $record->additional_cost_approved_by->v_firstname .' '. $record->additional_cost_approved_by->v_lastname}}</span>-->
                                @else
                                @if($record->order_status->v_status == "Ready")
                                <span class="badge outline-badge-primary">Completed</span>
                                @else
                                @if($record->i_order_status_id == 5 && $record->i_designer_id == null && $record->d_reopen_date != null && $record->d_reopen_date != '')
                                <span class="badge outline-badge-warning"> Edit {{$orderReopenLog}} </span>
                                @elseif($record->d_reopen_date != null && $record->d_reopen_date != '' && ($record->i_order_status_id == 5 || $record->i_order_status_id == 8))
                                <span class="badge outline-badge-warning"> Edit {{$orderReopenLog}} In-Process </span>
                                @if($record->i_order_status_id == 8)
                                <span class="badge outline-badge-primary"> Ready for Review </span>
                                @endif
                                @else
                                <span class="badge outline-badge-primary">{{$record->order_status->v_status}}</span>
                                @endif
                                @endif
                                @endif

                                @if ($record->is_paid_order_reopend == 1 && $record->i_designer_id == null)
                                <span class="badge outline-badge-warning"> Edit {{$orderReopenLog}} </span>
                                @elseif ($record->is_paid_order_reopend == 1 || $record->is_paid_order_reopend == 2)
                                <span class="badge outline-badge-warning"> Edit {{$orderReopenLog}} In-Process </span>
                                @if($record->is_paid_order_reopend == 2 )
                                <span class="badge outline-badge-primary"> Ready for Review </span>
                                @endif
                                @endif

                                @if($record->e_upfront_payment == '1') 
                                <span class="badge outline-badge-primary"> Upfront payment required </span>
                                @endif
                            </h4>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mt-2 text-right">
                            <div class="actions">
                                <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                    <div class="btn-group" role="group">
                                        <button id="btnGroupVerticalDrop1" type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Manage
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">
                                            @if($record->is_archived == 0)
                                            @if($record['is_delete'] == 1)
                                            <a class="dropdown-item" id="Restore_order" href="javascript: void(0);" data-href="{{ ADMIN_URL . 'order/restoredetail/' . $id}}" title="Restore"><i class="fa fa-undo"></i> Restore</a>
                                            @else

                                            <a class="edit dropdown-item" href="{{ ADMIN_URL . 'order/edit/' . $id}}" title="Edit"><i class="fa fa-edit"></i> Edit Order Detail</a>

                                            <a class="copy dropdown-item" href="javascript:void(0)" data-url="{{SITE_URL.'order/'.$vid}}"><i class="fa fa-copy"></i> Copy Link</a>

                                            @if((($record->customer->e_allow_monthly_payment == '1') && (($record->is_monthly_payment_paid == 0 && $record->i_order_status_id == '7') || ($record->e_upfront_payment == '1' || $record->is_add_in_billing == '0'))) || ($record->customer->e_allow_monthly_payment == '0' && $record->is_monthly_payment_paid == 0 ))
                                            <a class="copy dropdown-item" href="{{ADMIN_URL.'single-invoice/'.$vid}}" target="_blank"><i class="fa fa-file"></i> Invoice</a>

                                            @if($record->i_order_status_id == '6')
                                            <?php
                                            $invoice_class = 'hide';
                                            if ($record->v_invoice_count > 0) {
                                                $invoice_class = '';
                                            }
                                            ?>
                                            <a class="dropdown-item mail_pdf" data-url="{{ADMIN_URL.'single-invoice/'.$vid.'/email'}}" data-id="{{$vid}}" rel="" href="javascript:void(0);" title="Edit" ><i class="fa fa-envelope"></i> Send Invoice <span class="{{$invoice_class}}" id="invoice_{{$vid}}">({{$record->v_invoice_count}} {{$record->v_invoice_count == 1 ? 'time' : 'times'}})</span> </a>
                                            @endif
                                            @endif

                                            @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                            @if($record->i_order_status_id == '6')
                                            <?php
                                            $completed_email_class = 'hide';
                                            if ($record->v_completed_email_count > 0) {
                                                $completed_email_class = '';
                                            }
                                            ?>
                                            <a class="edit dropdown-item" href="javascript: void(0);" data-type="" id="send_completed_email" data-url="{{ ADMIN_URL }}order/send-completed-email/{{ $id }}" data-id="{{ $id }}" style="margin-bottom: 0;"><i class="fa fa-envelope"></i>  Send Email <span class="{{$completed_email_class}}" id="completed_email_{{$id}}">({{$record->v_completed_email_count}} {{$record->v_completed_email_count == 1 ? 'time' : 'times'}})</span> </a>
                                            @endif
                                            @endif

                                            @if($record->i_order_status_id == '7')
                                            @if($record->customer->e_allow_monthly_payment == '0' && $record->is_monthly_payment_paid == '0')
                                            <a class="edit dropdown-item refund_btn" href="#" data-toggle="modal" data-target="#refund_payment" title="Refund"><i class="fa fa-exchange"></i> Refund </a>
                                            @endif
                                            @endif

                                            @if((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') && ($record->i_order_status_id == '6' || ($record->i_order_status_id == '7' && $record->is_paid_order_reopend == 0)))
                                            <a class="dropdown-item" id="reopen_order" href="#reopen_order_modal" data-toggle="modal"  data-backdrop="static" data-keyboard="false" data-id="{{$id}}"  title="Edit request"><i class="fa fa-repeat"></i> Edit Request</a>
                                            @endif

                                            @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                            @if($record->customer->e_allow_monthly_payment == '1')
                                            @if($record->e_allow_without_payment == '0')
                                            @if(in_array($record->i_order_status_id, [1,2,3,4,5,6]))
                                            <a class="upfront_payment dropdown-item" rel="1" href="javascript: void(0);" data-type="{{ $record->e_upfront_payment == '1' ? 'Remove' : 'Add' }}" data-href="{{ ADMIN_URL }}order/upfront-payment/{{ $record->e_upfront_payment == '1' ? 'Remove' : 'Add' }}/{{ $id }}" title="{{ $record->e_upfront_payment == '1' ? 'Remove' : 'Required' }} Upfront Payment " style="margin-bottom: 0;"><i class="fa fa-tag"></i> {{ $record->e_upfront_payment == '1' ? 'Remove' : 'Required' }} Upfront Payment</a>
                                            @endif
                                            @endif
                                            @endif
                                            @endif

                                            @if((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support' ) && (($record->i_order_status_id != '7' && $record->i_order_status_id != '6' && $record['d_reopen_date'] !== null && $record['d_reopen_date'] != '') || $record->i_order_status_id == '7' && $record->is_paid_order_reopend == 1))
                                            <a class="edit dropdown-item cancel_order_btn" id="cancel_reopen_order" href="javascript: void(0);" data-href="{{ ADMIN_URL . 'order/cancel-reopen-order/' . $id}}" title="Cancel edit request Order"><i class="fa fa-close"></i> Cancel Edit Request</a>
                                            @endif

                                            @if(auth()->guard('admin')->user()->e_user_type == 'Admin' && !in_array($record->i_order_status_id,[4,5,6,7,8]))
                                            <a class="edit dropdown-item cancel_order_btn" href="javascript:void(0);" data-toggle="modal" data-target="#cancel_order_modal" id='send' title="Cancel"><i class="fa fa-times"></i> Cancel Order</a>
                                            @endif
                                            @if($record->customer->e_allow_monthly_payment == '0')
                                            @if($record->e_upfront_payment == '0')
                                            @if($record->e_allow_without_payment == '0')
                                            <a class="edit dropdown-item approve_allow_wo_payment" id="approve_allow_wo_payment" data-status="Approved-Without-Payment"  href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/allow-without-payment/Approved-Without-Payment/{{ $id }}" title="View"><i class="fa fa-check" ></i> Allow Without Payment</a>
                                            @else 
                                            <a class="edit dropdown-item approve_allow_wo_payment cancel_allow_payment" id="approve_allow_wo_payment" data-status="Approved-Without-Payment"  href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/allow-without-payment/Cancel-Without-Payment/{{ $id }}" title="View"><i class="fa fa-times" ></i> Cancel Allow Without Payment</a>
                                            @endif
                                            @endif
                                            @endif
                                            @endif
                                            <a class="edit dropdown-item archive_order archive_view" rel="{{$id}}" data-url="{{ADMIN_URL}}orders/archive/{{$id}}" title="Archive"><i class="fa fa-archive"></i> Archive Order</a>
                                            @else
                                            <a class="edit dropdown-item restore_archive_order archive_view" rel="{{$id}}" data-url="{{ADMIN_URL}}orders/restore-archived/{{$id}}" title="Restore Archived"><i class="fa fa-folder"></i> Restore Archived Order</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--</div>-->
                </div>
                <div class="widget-content widget-content-area vertical-pill widget-boxs">
                    <div class="row detail-row">
                        <div class="col-sm-1 col-12">
                            <div class="nav flex-column nav-pills mb-sm-0 mb-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                <a class="nav-link {{ isset($chat) && $chat == "chat" ? "" : "active"}} mb-2" id="v-order-details-tab" data-toggle="pill" href="#v-order-details" role="tab" aria-controls="v-order-details" aria-selected="true">Details</a>
                                <a class="admin-upload-e-read nav-link mb-2" id="v-order-upload-tab" data-toggle="pill" href="#v-order-upload" role="tab" aria-controls="v-order-upload" aria-selected="false">Upload</a>
                                <?php $upload_class = 'hide'; ?>
                                @if($record->admin_e_read == 0)
                                <?php $upload_class = '' ?>
                                @endif
                                <span class="upload-alert upload_noti_alert {{$upload_class}}"></span>
                                <?php
                                $payment_transaction = $record->payment_transaction;
                                //->where('v_transaction_status', 'Approved');
                                $totalTransaction = count($payment_transaction);
                                $refund_transaction = $record->refund_transaction;

                                //->where('v_transaction_status', 'Approved');
                                $totalRefund = count($refund_transaction);
                                ?>

                                @if(($totalTransaction > 0 && $record->is_delete==0) || ($totalRefund > 0 && $record->is_delete==0))
                                <a class="nav-link mb-2" id="v-order-payment-tab" data-toggle="pill" href="#v-order-payment" role="tab" aria-controls="v-order-payment" aria-selected="false">Payment</a>
                                @endif
                                <a class="chat-link nav-link mb-2 {{ isset($chat) && $chat == "chat" ? "active" : ""}}" id="v-order-chat-tab" data-toggle="pill" href="#v-order-chat" role="tab" aria-controls="v-order-chat" aria-selected="false">Chat
                                    <?php $chatclass = 'hide'; ?>
                                    @if($orderChatCount > 0)
                                    <?php $chatclass = '' ?>
                                    @endif
                                    <span class="chat-alert chat_noti_alert {{$chatclass}}"></span>
                                </a>
                                <a class="nav-link" id="v-order-logs-tab" data-toggle="pill" href="#v-order-logs" role="tab" aria-controls="v-order-logs" aria-selected="false">Logs</a>
                            </div>
                        </div>

                        <div class="col-sm-10 col-12 ml-5">
                            <div class="tab-content" id="v-pills-tabContent">
                                <div class="tab-pane fade {{ isset($chat) && $chat == "chat" ? "" : "show active"}}" id="v-order-details" role="tabpanel" aria-labelledby="v-order-details">
                                    @include('admin.elements.order_layouts.order_detail_table')
                                    @if((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') && ($record->is_delete==0))
                                    <hr/> 
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="">
                                                <div class="">
                                                    <div class="row ">
                                                        <div class="col-xl-6 col-md-6 col-sm-6 col-6 mb-3">
                                                            <h4>Accept order </h4>
                                                        </div>
                                                        {{--<div class="col-xl-6 col-md-6 col-sm-6 col-6 text-right mt-2">
                                                        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                                        @if(in_array($record->i_order_status_id, [1,2,3,4,5]))
                                                                <a class="edit btn btn-primary open-confirmation-popup" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/upfront-payment/{{ $record->e_upfront_payment == '1' ? 'Remove' : 'Add' }}/{{ $id }}" title="{{ $record->e_upfront_payment == '1' ? 'Remove' : 'Required' }} Upfront Payment " style="margin-bottom: 0;">{{ $record->e_upfront_payment == '1' ? 'Remove' : 'Required' }} Upfront Payment</a>
                                                        @endif
                                                        @endif
                                                    </div>--}}
                                                </div>
                                            </div>
                                            <div class="">
                                                @if(auth()->guard('admin')->user()->e_user_type != 'Support')
                                                <div class="row">
                                                    @if($record->i_order_status_id == 7 && $record->customer->e_allow_monthly_payment == '1' && $record->is_add_in_billing == '1')
                                                    @else
                                                    <div class="col-md-12 col-sm-12 mb-0">
                                                        <div class="row static-info">
                                                            <div class="col-md-3 name">
                                                                Estimated Price
                                                            </div>
                                                            <div class="col-md-9 value">
                                                                <div class="estimated-price">
                                                                    <?php
                                                                    $total_estimate = number_format($record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0), 2);
                                                                    ?>
                                                                    <span class='estimated-price-value'>${{ $total_estimate }}</span> 
                                                                    <span class="btn btn-outline-primary edit-estimated-price-btn ml-5" title="Edit Estimated Price">Update price</span>
                                                                </div>

                                                                {{-- <div class="edit-estimated-price row hide">
                                                                            <form role="form" method="post" class="form-horizontal" id="estimatedPriceFrm" name="estimatedPriceFrm" onsubmit="return false;">
                                                                                <input type="hidden" value="{{ $id }}" name="order_id" />
                                                                <div class="row">
                                                                    <div class='col-md-8'>
                                                                        <input type="text" class="form-control form-filter input-sm number required" id="estimated_price" name="estimated_price" value="{{ $total_estimate }}"  old-value="{{ $total_estimate }}" placeholder="Estimated Price">
                                                                    </div>
                                                                    <div class='col-md-4'>
                                                                        <button type="submit" class="btn btn-primary blue-madison button-next" id="estimated_price_submit">Save </button>
                                                                    </div>
                                                                </div>
                                                                </form>
                                                            </div> --}}
                                                        </div>                              
                                                    </div>

                                                </div>
                                                <div class="col-md-12 col-sm-12 mb-0 edit-estimated-price pt-1"  style="display: none;">
                                                    <form role="form" method="post" class="form-horizontal" id="estimatedPriceFrm" name="estimatedPriceFrm" onsubmit="return false;">
                                                        <input type="hidden" value="{{ $id }}" name="order_id" />
                                                        <div class="row static-info mb-2">
                                                            <div class="col-md-3 name">

                                                            </div>
                                                            <div class="col-md-9 value">
                                                                <input type="text" class="form-control form-control-sm form-filter input-sm number required" id="estimated_price" name="estimated_price" value="{{ $total_estimate }}" old-value="{{ $total_estimate }}" placeholder="Estimated Price">
                                                            </div>                              
                                                        </div>
                                                        <div class="row static-info mb-2">
                                                            <div class="col-md-3 name">

                                                            </div>
                                                            <div class="col-md-9 value">
                                                                <textarea id="estimated_price_description" name="estimated_price_description" class="form-control form-filter" rows="3" placeholder="Estimated Price Description">{{$record->v_total_price_comment}}</textarea>
                                                                <button type="submit" class="btn btn-primary button-next mt-2" id="estimated_price_submit"><div class="spinner-form spinner-border text-white mr-2 align-self-center loader-sm change_estimated_price" style="width: 1rem; height: 1rem; display: none;"></div>Save </button>
                                                            </div>                              
                                                        </div>
                                                    </form>
                                                </div>
                                                @endif
                                                <hr/>
                                                @if(in_array($record->i_order_status_id, [6]) || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0)))
                                                <form role="form" method="post" id="frmReopenEditOrder" name="frmReopenEditOrder" onsubmit="return false;" class="col-md-12 col-sm-12 pl-0">
                                                    <div class="col-md-12 col-sm-12" id="place-order-page">
                                                        <div class="row">
                                                            <div class="col-xl-6 col-md-6 col-sm-6 col-6 mb-3">
                                                                <h4>Edit and Assign</h4>
                                                            </div>
                                                        </div>
                                                        @if(isset($record->i_designer_id) && $record->i_designer_id != null)
                                                        <div class="row static-info mb-3">
                                                            <div class="col-md-3 name pt-0">
                                                                Assigned User
                                                            </div>
                                                            <div class="col-md-4 value">
                                                                @if((isset($record->i_designer_id) && $record->i_designer_id != null) || (isset($record->qc_id) && $record->qc_id != null && $record->qc_id != '') || (isset($record->sampling_user_id) && $record->sampling_user_id != null && $record->sampling_user_id != ''))
                                                                <?php
                                                                echo ($designersName->where('id', $record->i_designer_id)->first()->v_name . ' (' . $designersName->where('id', $record->i_designer_id)->first()->e_user_type . ')');
                                                                ?><br>
                                                                @endif
                                                                @if(isset($record->qc_id) && $record->qc_id != null && $record->qc_id != '')
                                                                <?php
                                                                echo ($designersName->where('id', $record->qc_id)->first()->v_name . ' (' . $designersName->where('id', $record->qc_id)->first()->e_user_type . ')');
                                                                ?><br>
                                                                @endif
                                                                @if(isset($record->sampling_user_id) && $record->sampling_user_id != null && $record->sampling_user_id != '')
                                                                <?php
                                                                echo ($designersName->where('id', $record->sampling_user_id)->first()->v_name . ' (' . $designersName->where('id', $record->sampling_user_id)->first()->e_user_type . ')');
                                                                ?>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        @endif
                                                        <div class="row static-info mb-3">
                                                            <div class="col-md-3 name">
                                                                Assign User <span class="text-danger"> *</span>
                                                            </div>
                                                            <div class="col-md-5 value">
                                                                <input type="hidden" id="a_edit_order_id" name="a_edit_order_id" value="{{$id}}" />
                                                                <select class="form-control form-control-sm form-filter input-sm selectpicker required" id="order_edit_designer_id" name="order_edit_designer_id" old-value="{{ $record->i_designer_id }}" style="margin-bottom: 10px;">
                                                                    <option value="">Select</option>
                                                                    @if(isset($designers) && !empty($designers))
                                                                    @foreach($designers->where('e_user_type','Designer') as $key => $designer)
                                                                    @if($record->i_designer_id != $designer->id)
                                                                    <option value="{{ $designer->id }}" data-id="{{$designer->e_user_type}}">{{ $designer->v_name . ' (' .$designer->e_user_type . ')' }}</option>
                                                                    @endif
                                                                    @endforeach
                                                                    @endif
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row static-info">
                                                            <div class="col-md-3 name">
                                                                Your Design
                                                            </div>
                                                            <div class="col-md-7 value">
                                                                <div class="form-group">
                                                                    <div class="form-group file-input-reopen-div">
                                                                        <input type="hidden" name="file_count" id="file_count_reopen" value="3">
                                                                        {{-- <label class="col-form-label">Your Design</label> --}}
                                                                        <span class="form-text text-muted">Please upload upto 2 images showcasing the issue.
                                                                            <br/>(Upload sewout image to avoid delays)
                                                                            <br/>Only 5MB file size or less.
                                                                        </span>
                                                                        <div class="v_design_reopen_div" id="v_design_reopen_div_1">
                                                                            <input type="file" class="file-input-reopen required-file file_extension" id="v_design_reopen_1" name="v_design[]" placeholder="Design" multiple="multiple" data-key="1" groupid="v_design" data-fouc >
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" name="file_input_uploaded_files_count" id="file_input_uploaded_files_count_reopen" value="">
                                                                    <input type="hidden" name="file_input_uploaded_files" id="file_input_uploaded_files_reopen" value="">
                                                                    <input type="hidden" name="file_input_removed_files" id="file_input_removed_files_reopen" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row static-info">
                                                            <div class="col-md-3 name">
                                                                Remark <span class="text-danger"> *</span>
                                                            </div>
                                                            <div class="col-md-7 value">
                                                                <textarea id="designer_edit_description" name="designer_edit_description" class="form-control required" rows="3" ><?php
                                                                    if ($record->reopen_remark !== null && $record->reopen_remark != '') {
                                                                        echo $record->reopen_remark;
                                                                    } else {
                                                                        if ($record->designer_remark != '') {
                                                                            echo $record->designer_remark;
                                                                        } else {
                                                                            echo $record->order_detail->t_comments;
                                                                        }
                                                                    }
                                                                    ?></textarea>
                                                                <button type="button" class="btn btn-primary blue-madison button-next mt-3" id="assign_edit_order"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm assign_edit_order_loader" style="width:1rem;height:1rem"></div>Assign Edit</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                                @endif
                                                <div class="col-md-12 col-sm-12 status_accept_order_div">
                                                    <form action="{{ ADMIN_URL }}order/accept/{{$id}}" method="post" class="form-horizontal margin-top-25" enctype="multipart/form-data">
                                                        @if(!in_array($record->i_order_status_id, [6,7]) || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 1)))
                                                        @if($record->i_order_status_id >= 5 && isset($record->i_designer_id) || $record->i_order_status_id == 6 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 0))
                                                        <div class="row static-info mb-3">
                                                            <div class="col-md-3 name pt-0">
                                                                Assigned User
                                                            </div>
                                                            <div class="col-md-4 value">
                                                                @if(isset($record->i_designer_id))
                                                                <?php
                                                                echo ($designersName->where('id', $record->i_designer_id)->first()->v_name . ' (' . $designersName->where('id', $record->i_designer_id)->first()->e_user_type . ')');
                                                                ?>

                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="row static-info mb-3">
                                                            <div class="col-md-3 name">
                                                                Assign New User <span class="text-danger"> *</span>
                                                            </div>
                                                            <div class="col-md-4 value">
                                                                @if(isset($record->i_designer_id))
                                                                <input type="hidden" id="a_order_id" value="{{$id}}" />
                                                                <select class="form-control form-filter form-control-sm input-sm selectpicker" id="order_designer_id" name="order_designer_id" old-value="{{ $record->i_designer_id }}" style="margin-bottom: 10px;">
                                                                    <option value="">Select</option>
                                                                    @if(isset($designers) && !empty($designers))
                                                                    @foreach($designers->where('e_user_type','Designer') as $key => $designer)
                                                                    @if($record->i_designer_id != $designer->id)
                                                                    <option value="{{ $designer->id }}">{{ $designer->v_name . ' (' .$designer->e_user_type . ')' }}</option>
                                                                    @endif
                                                                    @endforeach
                                                                    @endif
                                                                </select>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        @else
                                                        <div class="row static-info mb-3">
                                                            <div class="col-md-3 name">
                                                                Assign User <span class="text-danger"> *</span>
                                                            </div>
                                                            <div class="col-md-5 value">
                                                                <input type="hidden" id="a_order_id" value="{{$id}}" />
                                                                <select class="form-control form-filter form-control-sm input-sm selectpicker" id="order_designer_id" name="order_designer_id" old-value="{{ $record->i_designer_id }}" style="margin-bottom: 10px;">
                                                                    <option value="">Select</option>
                                                                    @if(isset($designers) && !empty($designers))
                                                                    @foreach($designers->where('e_user_type','Designer') as $key => $designer)
                                                                    <option value="{{ $designer->id }}">{{ $designer->v_name . ' (' .$designer->e_user_type . ')' }}</option>
                                                                    @endforeach
                                                                    @endif
                                                                </select>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        <div class="row static-info">
                                                            <div class="col-md-3 name">
                                                                Description
                                                            </div>
                                                            <div class="col-md-7 value">
                                                                <textarea id="designer_description" name="designer_description" class="form-control" rows="3"><?php
                                                                    if ($record->reopen_remark !== null && $record->reopen_remark != '') {
                                                                        echo $record->reopen_remark;
                                                                    } else {
                                                                        if ($record->designer_remark != '') {
                                                                            echo $record->designer_remark;
                                                                        } else {
                                                                            echo $record->order_detail->t_comments;
                                                                        }
                                                                    }
                                                                    ?>
                                                                </textarea>
                                                                <button type="button" class="btn btn-primary blue-madison button-next mt-3" id="change_order_designer"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm change_order_designer_loader" style="width:1rem;height:1rem"></div>Assign order</button>
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </form>
                                                </div>
                                                {{-- <div class="col-md-12 col-sm-12 status_quotation_div hide">
                                                                <form action="{{ ADMIN_URL }}quotations/send-updation-mail" method="post" class="form-horizontal" enctype="multipart/form-data">
                                                <input type="hidden" value="{{ $id }}" name="order_id" />
                                                <input type="hidden" value="1" name="convert"/>
                                                <div class="quotation_div">
                                                    <div class="row static-info quotation_body" data-value="1" id="quotation_body_1">
                                                        <div class="col-md-3 name">
                                                            Image File
                                                        </div>
                                                        <div class="col-md-7 value quotation_body" data-value="1">
                                                            <button class="btn btn-primary btn-circle quotation_image_file_button" id="quotation_image_file_button_1" type="button">Upload File</button>
                                                            <span class="file-name"></span>
                                                            <input type="file" name="quotation_image_file[]" class="quotation_image_file" id="quotation_image_file_1" style="display: none;">
                                                        </div>
                                                        <div class="col-md-1">
                                                            <a class="btn btn-primary btn-circle add_quotation_image_div" href="javascript:void(0)" id="add_quotation_image_div_1">
                                                                <i class="fa fa-plus"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row static-info mt-2">
                                                    <div class="col-md-3 name">
                                                        Quotation Amount
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        <input type="number" class="form-control form-filter input-sm number required" id="quotation_cost" name="quotation_cost" placeholder="Quotation Amount"  value='{{ number_format($record->d_total_price, 2) }}'>
                                                    </div>
                                                </div>

                                                <div class="row static-info mt-2">
                                                    <div class="col-md-3 name">
                                                        Stitch Count
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        <input type="number" class="form-control form-filter input-sm number required" id="stitch_count" name="stitch_count" placeholder="Stitch Count">
                                                    </div>
                                                </div>

                                                <div class="row static-info mt-2">
                                                    <div class="col-md-3 name">
                                                        Description
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        <textarea id="quotation_description" name="quotation_description" class="form-control required" rows="3"></textarea>
                                                        <button type="submit" class="btn btn-primary blue-madison button-next mt-3" id="quotation_cost_submit">Save</button>
                                                    </div>
                                                </div>
                                                </form>
                                            </div> --}}
                                            <div class="col-md-12 col-sm-12 status_cancel_quotation_div hide">
                                                <form action="{{ ADMIN_URL }}order/delete/{{$id}}" method="post" class="form-horizontal margin-top-25" enctype="multipart/form-data">
                                                    <div class="row static-info">
                                                        <div class="col-md-3 name">
                                                            Description
                                                        </div>
                                                        <div class="col-md-7 value">
                                                            <textarea id="cancel_remark" name="cancel_remark" class="form-control" rows="3" required></textarea>
                                                            <button type="submit" class="btn btn-primary blue-madison button-next mt-3">Save</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div id="right_table_detail"></div>
                    </div>
                    <div class="tab-pane fade" id="v-order-upload" role="tabpanel" aria-labelledby="v-order-upload-tab">
                        <div class="bio layout-spacing ">
                            <div class="widget-content widget-content-area sample-digitized-files single-bio-data">
                                @if($record->is_delete==0)
                                @if(auth()->guard('admin')->user()->e_user_type == 'Designer' ||
                                ((auth()->guard('admin')->user()->e_user_type == 'Admin' && ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 1))||
                                ((auth()->guard('admin')->user()->e_user_type == 'Admin') && !in_array($record->i_order_status_id, [6,7,8]))))
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 mb-0">
                                        <div class="portlet blue-hoki box">
                                            <div class="portlet-body">
                                                <?php
                                                $Sample_files = [];
                                                $Sample_file_Names = [];
                                                if (isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') {
                                                    $Sample_file_Names = json_decode($record->design_files->v_designer_sample_file_name);
                                                    $Sample_files = json_decode($record->design_files->v_designer_sample_file);
                                                    if (json_last_error() !== 0) {
                                                        $Sample_file_Names[] = $record->design_files->v_designer_sample_file_name;
                                                        $Sample_files[] = $record->design_files->v_designer_sample_file;
                                                    }
                                                }
                                                $Designer_files = [];
                                                $Designer_file_Names = [];
                                                if (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '') {
                                                    $Designer_file_Names = json_decode($record->design_files->v_designer_file_name);
                                                    $Designer_files = json_decode($record->design_files->v_designer_file);
                                                    if (json_last_error() !== 0) {
                                                        $Designer_file_Names[] = $record->design_files->v_designer_file_name;
                                                        $Designer_files[] = $record->design_files->v_designer_file;
                                                    }
                                                }
                                                ?>

                                                @if (((isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '' && isset($Sample_files) && !empty($Sample_files))) && ((isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') && isset($Designer_files) && !empty($Designer_files)))
                                                @endif
                                                @if(((!empty($Designer_files) && $record->design_files->e_approved == 0 && $record->design_files->e_approved == 1 && $record->i_order_status_id == 5)) || $record->i_order_status_id == 6 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2 && $record->design_files->e_approved == 0) || $record->i_order_status_id == 8)
                                                {{-- <div class="row static-info">
                                                                <div class="col-md-2 name pr0">
                                                                    Sample Image:
                                                                </div>
                                                                <div class="col-md-5 value pl0">
                                                                    @if(isset($record->design_files->v_designer_sample_file) && Storage::disk('local')->exists($record->design_files->v_designer_sample_file))
                            
                                                                    <div style="display: inline;">
                                                                        @if(in_array(strtolower(pathinfo($record->design_files->v_designer_file_name,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                        <a href="{{ ADMIN_URL }}view-image/{{ $record->design_files->v_designer_sample_file }}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image">
                                                <img class="" src="{{ ADMIN_URL }}view-image/{{ $record->design_files->v_designer_sample_file }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" />
                                                </a>
                                                @endif

                                                <a href="{{ ADMIN_URL }}view-image/{{ $record->design_files->v_designer_sample_file }}" download="{{ $record->design_files->v_designer_sample_file_name }}">{{ $record->design_files->v_designer_sample_file_name }}</a>
                                            </div>

                                            @endif
                                        </div>
                                    </div>

                                    <div class="row static-info mb-20">
                                        <div class="col-md-2 name pr0">
                                            Digitized File:
                                        </div>
                                        <div class="col-md-5 value pl0">
                                            @if(isset($record->design_files->v_designer_file) &&
                                            Storage::disk('local')->exists($record->design_files->v_designer_file))
                                            <a href="{{ ADMIN_URL }}order/download/designer-file/{{ $record->design_files->id }}" download="{{  $record->design_files->v_designer_file_name }}">{{ $record->design_files->v_designer_file_name }}</a>
                                            @endif
                                        </div>
                                    </div> --}}
                                    @else
                                    {{-- <form role="form" method="post" class="form-horizontal" id="uploadAdminDesignerFilesFrm" name="additionalCostFrm" onsubmit="return false;" enctype="multipart/form-data">
                                                                <input type="hidden" value="{{ $id }}" name="order_id" />
                                    <input type="hidden" value="{{$record->v_order_id}}" id="v_order_id" />
                                    <div class="">
                                        <div class="row static-info mb-20">
                                            <div class="col-md-2 name pr0">
                                                Sample Image:
                                            </div>
                                            <div class="sample_div mb-0" data-total="1">
                                                <div class="col-md-2 value pl0 btn-select-file sample_body" data-value="1" id="sample_body_1">
                                                    <button class="mb-2 btn btn-outline-primary sample_image_file_button" id="sample_image_file_button_1" type="button">Select File</button>
                                                    <span class="file-name"></span>
                                                    <input type="file" name="sample_image_file[]" id="sample_image_file_1" class="required sample_image_file" style="display: none;">
                                                    <div class="add_sample_image_div_1">
                                                        <a class="btn btn-outline-primary btn-circle add_sample_image_div" href="javascript:void(0)" id="add_sample_image_div_1">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="">
                                        <div class="row static-info mb-20">
                                            <div class="col-md-2 name pr0">
                                                Vector File:
                                            </div>
                                            <div class="designer_div" data-total="1">
                                                <div class="col-md-2 value pl0 btn-select-file designer_body" data-value="1" id="designer_body_1">
                                                    <button class="mb-2 btn btn-outline-primary btn-circle designer_file_button" id="designer_file_button_1" type="button">Select File</button>
                                                    <span class="file-name"></span>

                                                    <input type="file" name="designer_file[]" id="designer_file_1" class="required designer_file" style="display: none;">
                                                    <div class="add_designer_image_div_1">
                                                        <a class="btn btn-outline-primary btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_1">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- <div class="row static-info">
                                        <div class="col-md-2 name pr0">
                                            Order Status :
                                        </div>
                                        <div class="col-md-5 value pl0">
                                            <select class="form-control form-filter input-sm" id="i_order_status"
                                                    name="i_order_status" old-value="{{ $record->i_order_status_id }}"
                                                    style="width: 150px;">
                                                <option value="5" {{ $record->i_order_status_id == '5' ? 'selected=""' : '' }}>In-Process</option>
                                                <option value="8" {{ $record->i_order_status_id == '8' ? 'selected=""' : '' }}>Ready for Review</option>
                                            </select>
                                        </div>
                                    </div> -->
                                    <div class="row static-info mt30">
                                        <div class="col-md-2 name pr0">
                                            &nbsp;
                                        </div>
                                        <div class="col-md-5 value pl0">
                                            <button type="submit" class="btn btn-primary blue-madison button-next mt-3" id="uplaod_vector_designer_files_button">Upload</button>
                                        </div>
                                    </div>
                                    </form> --}}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endif

                    @if($record['is_delete']==0)
                    @if(auth()->guard('admin')->user()->e_user_type=='Admin' && (($record->i_order_status_id == 6 || $record->i_order_status_id == 1 || $record->i_order_status_id == 5 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 ||$record->is_paid_order_reopend == 1 || $record->is_paid_order_reopend == 2)) || $record->i_order_status_id == 8)))

                    <div class="row">
                        <div class="col-xl-7 col-lg-7 col-md-7 col-sm-7 col-12">
                            <h3 class="">Upload Files
                                @if(in_array($record->i_order_status_id, [6,7]))
                                <span class="badge outline-badge-success">Design sent to customer</span> &nbsp;&nbsp;&nbsp;
                                @endif
                                @if (($record->i_order_status_id == 5 || $record->is_paid_order_reopend == 1) && (isset($record->i_designer_id) && $record->i_designer_id != ''))
                                <span class="badge outline-badge-warning"> Designer In-progress</span>
                                @endif
                            </h3>
                        </div>
                        <div class="col-xl-5 col-lg-5 col-md-5 col-sm-5 col-12 col-md-0 text-right">
                            <div class="row">
                                <div class="col-12 col-xl-9 col-lg-9 col-md-9 mt-2">
                                    <h5>Change Background </h5>
                                </div>
                                <div class="col-3 col-xl-3 col-lg-3 col-md-3 text-right">
                                    <label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 ">
                                        <input type="checkbox" name="design_bg_status"class="switch change_design_bg_status" data-href="{{ ADMIN_URL }}order/change-design-bg-status/{{$id}}" <?php echo ($record->change_design_bg_status == 1) ? 'checked="cchecked"' : '' ?>>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                            @if(in_array($record->i_order_status_id, [6,7]) || (isset($record->past_design_files) && count($record->past_design_files) > 1))
                            @if(isset($record->past_design_files) && count($record->past_design_files) > 1)
                            <!-- <a href="#past_designer_file_modal" data-toggle="modal"
                               class="btn btn-primary float-right">Past Vector Files</a> -->
                            @endif
                            @endif
                        </div>
                    </div>

                    <form role="form" method="post" class="form-horizontal" id="uploadAdminDesignerFilesFrm" name="additionalCostFrm" onsubmit="return false;" enctype="multipart/form-data">
                        <div class="bio-skill-box pt-0 pb-0">
                            <div class="row">
                                <div class="col-12 col-xl-6 col-lg-12">
                                    <div class="b-skills sample-images">
                                        <div class="">
                                            <h5> Sample Image </h5>
                                            @if(isset($record->past_design_files) && count($record->past_design_files) > 1)
                                            @foreach($record->past_design_files as $index => $val)
                                            @if($index != 0)
                                            <?php
                                            $Sample_files = [];
                                            $Sample_file_Names = [];
                                            $Sample_files_status = [];
                                            if (isset($val->v_designer_sample_file) && $val->v_designer_sample_file != '') {
                                                $Sample_files_status = json_decode($val->v_designer_sample_file_status);
                                                $Sample_file_Names = json_decode($val->v_designer_sample_file_name);
                                                $Sample_files = json_decode($val->v_designer_sample_file);

                                                if (json_last_error() !== 0) {
                                                    $Sample_file_Names[] = $val->v_designer_sample_file_name;
                                                    $Sample_files[] = $val->v_designer_sample_file;
                                                    $Sample_files_status[] = $val->v_designer_sample_file_status;
                                                }
                                            }
                                            ?>

                                            @if(isset($Sample_files) && !empty($Sample_files))
                                            @if (intval($record->v_order_id) > LAST_ORDER)
                                            @foreach($Sample_files as $i => $Sample_file)
                                            @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                            <?php
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file);
                                            $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$i];
                                            ?>
                                            @endif
                                            <div class="row">
                                                <div class="col-9 col-xl-9 col-lg-9 col-md-9">
                                                    <div class="align-items-center">
                                                        @if(in_array(strtolower(pathinfo($Sample_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                        <a href="{{ $generate_url }}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{ $generate_url }}" width="50" height="50" /></a>
                                                        @endif
                                                        <a href="{{ $download_url}}" download="{{ $Sample_file_Names[$i] }}" class='margin-right-10'>{{ $Sample_file_Names[$i] }}</a>
                                                    </div>
                                                </div>
                                                <div class="col-3 col-xl-3 col-lg-3 col-md-3 text-right mt-2">
                                                    <label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 ">
                                                        <input type="checkbox" name="e_status" rel="{{$i}}" class="customer_sew_out switch change_upload_image_status sample_image_status" data-href="{{ ADMIN_URL }}order/change-upload-image-status" data-type='sample' data-id='{{ $hashids->encode($val["id"]) }}' id="e_status" @if($Sample_files_status[$i] == "1") checked="checked"; @endif>
                                                               <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            @endforeach
                                            @else
                                            @foreach($Sample_files as $i => $Sample_file)
                                            <?php $Sample_file = str_replace('sample_image_files/', '', $Sample_file); ?>
                                            @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Sample_file))
                                            <?php
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file, 'sample_exists');
                                            $str = explode("/", $Sample_file);
                                            if (count($str) > 2) {
                                                $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$i];
                                            } else {
                                                $download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$i];
                                            }
                                            ?>
                                            <div class="row">
                                                <div class="col-9 col-xl-9 col-lg-9 col-md-9">
                                                    <div class="align-items-center">
                                                        @if(in_array(strtolower(pathinfo($Sample_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                        @if($record->v_order_id > LAST_OLD_ORDER)
                                                        <a href="{{ $generate_url}}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{$generate_url}}" width="50" height="50" /></a>
                                                        @endif
                                                        @endif
                                                        <a href="{{ $download_url}}" download="{{ $Sample_file_Names[$i] }}" class='margin-right-10'>{{ $Sample_file_Names[$i] }}</a>
                                                    </div>
                                                </div>

                                                <div class="col-3 col-xl-3 col-lg-3 col-md-3 text-right mt-2">
                                                    <label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 ">
                                                        <input type="checkbox" name="e_status" rel="{{$i}}" class="customer_sew_out switch change_upload_image_status sample_image_status" data-href="{{ ADMIN_URL }}order/change-upload-image-status" data-type='sample' data-id='{{ $hashids->encode($val["id"]) }}' id="e_status" @if($Sample_files_status[$i] == "1") checked="checked"; @endif>
                                                               <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            @endif
                                            @endforeach
                                            @endif
                                            @endif
                                            @endif
                                            @endforeach
                                            <hr/><br>
                                            @endif
                                            <?php
                                            $Sample_files = [];
                                            $Sample_file_Names = [];
                                            $Sample_files_status = [];
                                            if (isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') {
                                                $Sample_files_status = json_decode($record->design_files->v_designer_sample_file_status);
                                                $Sample_file_Names = json_decode($record->design_files->v_designer_sample_file_name);
                                                $Sample_files = json_decode($record->design_files->v_designer_sample_file);

                                                if (json_last_error() !== 0) {
                                                    $Sample_file_Names[] = $record->design_files->v_designer_sample_file_name;
                                                    $Sample_files[] = $record->design_files->v_designer_sample_file;
                                                    $Sample_files_status[] = $record->design_files->v_designer_sample_file_status;
                                                }
                                            }
                                            ?>

                                            @if(isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file!= '' && !empty($Sample_files))
                                            <?php
                                            if (isset($Sample_files) && !empty($Sample_files)):
                                                if (intval($record->v_order_id) > LAST_ORDER):
                                                    foreach ($Sample_files as $index => $Sample_file):
                                                        ?>
                                                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                                        <?php
                                                        //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Sample_file;
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file);
                                                        $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$index];
                                                        ?>
                                                        <div class="row">
                                                            <div class="col-9 col-xl-9 col-lg-9 col-md-9">
                                                                <div class="align-items-center">
                                                                    @if(in_array(strtolower(pathinfo($Sample_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                    <a href="{{ $generate_url }}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{ $generate_url }}" width="50" height="50" /></a>
                                                                    @endif
                                                                    <a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index] }}" class='margin-right-10'>{{ $Sample_file_Names[$index] }}</a>
                                                                    @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2 ))
                                                                    <a class="text-danger ml-3 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='sample' data-id='{{ $id }}' title="Remove Sample Image"><i class="fa fa-close"></i> Remove</a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-3 col-xl-3 col-lg-3 col-md-3 text-right mt-2">
                                                                <label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 ">
                                                                    <input type="checkbox" name="e_status" rel="{{$index}}" class="customer_sew_out switch change_upload_image_status sample_image_status" data-href="{{ ADMIN_URL }}order/change-upload-image-status" data-type='sample' data-id='{{ $hashids->encode($record->design_files->id) }}' id="e_status" @if($Sample_files_status[$index] == "1") checked="checked"; @endif>
                                                                           <span class="slider"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        <?php
                                                    endforeach;
                                                else:
                                                    foreach ($Sample_files as $index => $Sample_file):
                                                        $Sample_file = str_replace('sample_image_files/', '', $Sample_file);
                                                        ?>
                                                        @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                                        <?php
                                                        //$generate_url = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file;
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file, 'sample_exists');
                                                        $str = explode("/", $Sample_file);
                                                        if (count($str) > 2) {
                                                            $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$index];
                                                        } else {
                                                            $download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$index];
                                                        }
                                                        //$download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$index];
                                                        ?>
                                                        <div class="row">
                                                            <div class="col-9 col-xl-9 col-lg-9 col-md-9">
                                                                <div class="align-items-center">
                                                                    @if(in_array(strtolower(pathinfo($Sample_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                    @if($record->v_order_id > LAST_OLD_ORDER)
                                                                    <a href="{{ $generate_url}}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{$generate_url}}" width="50" height="50" /></a>
                                                                    @endif
                                                                    @endif
                                                                    <a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index] }}" class='margin-right-10'>{{ $Sample_file_Names[$index] }}</a>
                                                                    @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2 ))
                                                                    <a class="text-danger ml-3 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='sample' data-id='{{ $id }}' title="Remove Sample Image"><i class="fa fa-close"></i> Remove</a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-3 col-xl-3 col-lg-3 col-md-3 text-right mt-2">
                                                                <label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 ">
                                                                    <input type="checkbox" name="e_status" rel="{{$index}}" class="customer_sew_out switch change_upload_image_status sample_image_status" data-href="{{ ADMIN_URL }}order/change-upload-image-status" data-type='sample' data-id='{{ $hashids->encode($record->design_files->id) }}' id="e_status" @if($Sample_files_status[$index] == "1") checked="checked"; @endif>
                                                                           <span class="slider"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        <?php
                                                    endforeach;
                                                endif;
                                            endif;
                                            ?>
                                            @endif
                                            <?php $allow_file_count = (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Designer') ? TOTAL_FILE_UPLOAD_ALLOW : TOTAL_FILE_UPLOAD_ALLOW_OTHER; ?>
                                            @if(count($Sample_files) < $allow_file_count)
                                            {{-- @if($record->i_order_status_id == 6 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 0)) --}}
                                            {{-- @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 1 || $record->is_paid_order_reopend == 2))) --}}

                                            <!-- <form role="form" method="post" class="form-horizontal uploadImageFrm" id="uploadSampleImageFrm"  name="uploadImageFrm" onsubmit="return false;" enctype="multipart/form-data"> -->
                                            <input type="hidden" value="{{ $id }}" name="order_id" />
                                            <input type="hidden" value="sample" name="image_type" id='sample_image_type' />
                                            <input type="hidden" value="{{$record->v_order_id}}" name='v_order_id' id="v_order_id" />
                                            <!-- <div class="sample_div">
                                                <div class="row static-info mb-20 sample_body" data-value="1" id="sample_body_1">
                                                    <div class="col-md-2 value pl0 btn-select-file">
                                                        <button class="btn btn-outline-primary mb-1 sample_image_file_button" id="sample_image_file_button_1" type="button">Select File</button>
                                                        <span class="file-name"></span>
                                                        <input type="file" name="sample_image_file[]" id="sample_image_file_1" data-id="{{$record->v_order_id}}" class="required sample_image_file" style="display: none;">
                                                        <button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_files_btn_1">Upload </button>
                                                        <a class="btn btn-outline-primary btn-circle add_designed_sample_image_div" href="javascript:void(0)" id="add_designed_sample_image_div_1">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <div class="row static-info mb-20">
                                                <div class="sample_div" data-total="{{count($Sample_files) > 0 ? count($Sample_files) + 1 : 1}}">
                                                    <div class="col-md-2 value pl0 btn-select-file sample_body"  data-value="1" id="sample_body_1">
                                                        <button class="btn btn-outline-primary btn-circle sample_image_file_button" id="sample_image_file_button_1" type="button">Select File</button>
                                                        <span class="file-name"></span>
                                                        <input type="file" name="sample_image_file[]" id="sample_image_file_1" data-id="{{$record->v_order_id}}" class="sample_image_file" style="display: none;">
                                                        <div class="add_admin_designed_sample_image_div_1">
                                                            <a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_sample_image_div" href="javascript:void(0)" id="add_admin_designed_sample_image_div_1">
                                                                <i class="fa fa-plus"></i>
                                                            </a>
                                                        </div>
                                                        <!-- <button type="submit" class="btn btn-primary mb-2 button-next upload_files_btn" id="upload_files_btn_1">Upload </button> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- </form> -->
                                            {{-- @endif --}}
                                            {{-- @endif --}}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-6 col-lg-12 ">
                                    <div class="b-skills sample-images">
                                        <div class="">
                                            <h5>Vector File</h5>
                                            @if(isset($record->past_design_files) && count($record->past_design_files) > 1)
                                            @foreach($record->past_design_files as $index => $val)
                                            @if($index != 0)
                                            <?php
                                            $Designer_files = [];
                                            $Designer_file_Names = [];
                                            $Designer_files_status = [];
                                            if (isset($val->v_designer_file) && $val->v_designer_file != '') {
                                                $Designer_files_status = json_decode($val->v_designer_file_status);
                                                $Designer_file_Names = json_decode($val->v_designer_file_name);
                                                $Designer_files = json_decode($val->v_designer_file);

                                                if (json_last_error() !== 0) {
                                                    $Designer_file_Names[] = $val->v_designer_file_name;
                                                    $Designer_files[] = $val->v_designer_file;
                                                    $Designer_files_status[] = $val->v_designer_file_status;
                                                }
                                            }
                                            ?>

                                            @if(isset($Designer_files) && !empty($Designer_files))
                                            @if(intval($record->v_order_id) > LAST_ORDER)
                                            @foreach($Designer_files as $i1 => $Designer_file)

                                            @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                            <?php
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file);
                                            $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$i1];
                                            ?>
                                            <div class="row">
                                                <div class="col-9 col-xl-9 col-lg-9 col-md-9">
                                                    <div class="align-items-center">
                                                        @if(in_array(strtolower(pathinfo($Designer_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                        <a href="{{ $generate_url }}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{ $generate_url }}" width="50" height="50" /></a>
                                                        @endif
                                                        <a href="{{ $download_url}}" download="{{ $Designer_file_Names[$i1] }}" class='margin-right-10'>{{ $Designer_file_Names[$i1] }}</a>
                                                    </div>
                                                </div>

                                                <div class="col-3 col-xl-3 col-lg-3 col-md-3 text-right">
                                                    <label class="switch s-icons s-outline s-outline-primary ml-2">
                                                        <input type="checkbox" name="e_status" rel="{{$i1}}" class="customer_sew_out switch change_upload_image_status digitized_file_status" data-href="{{ ADMIN_URL }}order/change-upload-image-status" data-type='digitized' data-id='{{ $hashids->encode($val["id"]) }}' id="e_status" @if($Designer_files_status[$i1] == "1") checked="checked"; @endif>
                                                               <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            @endif
                                            @endforeach

                                            @else
                                            @foreach($Designer_files as $i => $Designer_file)
                                            <?php
                                            //$Designer_file = str_replace('designer_files/', '', $Designer_file); 
                                            $str = explode("/", $Designer_file);
                                            if (count($str) > 2) {
                                                $Designer_file = $Designer_file;
                                            } else {
                                                $Designer_file = str_replace('designer_files/', '', $Designer_file);
                                            }
                                            ?>
                                            @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                            <?php
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file, 'digitizer_exists');
                                            $str = explode("/", $Designer_file);
                                            if (count($str) > 2) {
                                                $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$i];
                                            } else {
                                                $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$i];
                                            }
                                            ?>
                                            <div class="row">
                                                <div class="col-9 col-xl-9 col-lg-9 col-md-9">
                                                    <div class="align-items-center">
                                                        @if(in_array(strtolower(pathinfo($Designer_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                        <a href="{{ $generate_url }}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{ $generate_url }}" width="50" height="50" /></a>
                                                        @endif
                                                        <a href="{{ $download_url}}" download="{{ $Designer_file_Names[$i] }}" class='margin-right-10'>{{ $Designer_file_Names[$i] }}</a>
                                                    </div>
                                                </div>

                                                <div class="col-3 col-xl-3 col-lg-3 col-md-3 text-right">
                                                    <label class="switch s-icons s-outline s-outline-primary ml-2">
                                                        <input type="checkbox" name="e_status" rel="{{$i}}" class="customer_sew_out switch change_upload_image_status digitized_file_status" data-href="{{ ADMIN_URL }}order/change-upload-image-status" data-type='digitized' data-id='{{ $hashids->encode($record->design_files->id) }}' id="e_status" @if($Designer_files_status[$i] == "1") checked="checked"; @endif>
                                                               <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            @endif
                                            @endforeach
                                            @endif
                                            @endif
                                            @endif
                                            @endforeach
                                            <hr/><br>
                                            @endif

                                            <?php
                                            $Designer_files = [];
                                            $Designer_file_Names = [];
                                            $Designer_files_status = [];
                                            if (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '') {
                                                $Designer_files_status = json_decode($record->design_files->v_designer_file_status);
                                                $Designer_file_Names = json_decode($record->design_files->v_designer_file_name);
                                                $Designer_files = json_decode($record->design_files->v_designer_file);

                                                if (json_last_error() !== 0) {
                                                    $Designer_file_Names[] = $record->design_files->v_designer_file_name;
                                                    $Designer_files[] = $record->design_files->v_designer_file;
                                                    $Designer_files_status[] = $record->design_files->v_designer_file_status;
                                                }
                                            }
                                            ?>

                                            @if(isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '' && !empty($Designer_files))
                                            <?php
                                            if (isset($Designer_files) && !empty($Designer_files)):
                                                if (intval($record->v_order_id) > LAST_ORDER):
                                                    foreach ($Designer_files as $index => $Designer_file):
                                                        ?>
                                                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                        <?php
                                                        //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file);
                                                        $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index];
                                                        ?>
                                                        <div class="row">
                                                            <div class="col-9 col-xl-9 col-lg-9 col-md-9">
                                                                <div class="align-items-center">
                                                                    @if(in_array(strtolower(pathinfo($Designer_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                    <a href="{{$generate_url}}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{$generate_url }}" width="50" height="50" /></a>
                                                                    <a href="{{ $download_url}}" download="{{ $Designer_file_Names[$index] }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                                    @else
                                                                    <a href="{{ $download_url }}" download="{{ $download_url }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                                    @endif
                                                                    @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                                                                    <a class="text-danger ml-3 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='digitized' data-id='{{ $id }}' title="Remove Vector File"><i class="fa fa-close"></i> Remove</a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-3 col-xl-3 col-lg-3 col-md-3 text-right">
                                                                <label class="switch s-icons s-outline s-outline-primary ml-2">
                                                                    <input type="checkbox" name="e_status" rel="{{$index}}" class="customer_sew_out switch change_upload_image_status digitized_file_status" data-href="{{ ADMIN_URL }}order/change-upload-image-status" data-type='digitized' data-id='{{ $hashids->encode($record->design_files->id) }}' id="e_status" @if($Designer_files_status[$index] == "1") checked="checked"; @endif>
                                                                           <span class="slider"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        <?php
                                                    endforeach;
                                                else:
                                                    foreach ($Designer_files as $index => $Designer_file):
                                                        $str = explode("/", $Designer_file);
                                                        if (count($str) > 2) {
                                                            $Designer_file = $Designer_file;
                                                        } else {
                                                            $Designer_file = str_replace('designer_files/', '', $Designer_file);
                                                        }
                                                        //$Designer_file = str_replace('designer_files/', '', $Designer_file);
                                                        ?>
                                                        @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                        <?php
                                                        //$generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file;
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file, 'digitizer_exists');
                                                        $str = explode("/", $Designer_file);
                                                        if (count($str) > 2) {
                                                            $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index];
                                                        } else {
                                                            $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index];
                                                        }
                                                        //$download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index];
                                                        ?>
                                                        <div class="row">
                                                            <div class="col-9 col-xl-9 col-lg-9 col-md-9">
                                                                <div class="align-items-center">
                                                                    @if(in_array(strtolower(pathinfo($Designer_file,PATHINFO_EXTENSION)), ['jpeg', 'jpg', 'png']))
                                                                    @if($record->v_order_id > LAST_OLD_ORDER)
                                                                    <a href="{{ $generate_url}}" class="fancybox-button" data-rel="fancybox-button-upload" data-fancybox="image"><img class="" src="{{$generate_url }}" width="50" height="50" /></a>
                                                                    @endif
                                                                    <a href="{{ $download_url }}" download="{{ $Designer_file_Names[$index] }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                                    @else
                                                                    <a href="{{ $download_url }}" download="{{ $Designer_file_Names[$index] }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                                    @endif
                                                                    @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                                                                    <a class="text-danger ml-3 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='digitized' data-id='{{ $id }}' title="Remove Vector File"><i class="fa fa-close"></i> Remove</a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-3 col-xl-3 col-lg-3 col-md-3 text-right">
                                                                <label class="switch s-icons s-outline s-outline-primary ml-2 ">
                                                                    <input type="checkbox" name="e_status" rel="{{$index}}" class="customer_sew_out switch change_upload_image_status digitized_file_status" data-href="{{ ADMIN_URL }}order/change-upload-image-status" data-type='digitized' data-id='{{ $hashids->encode($record->design_files->id) }}' id="e_status" @if($Designer_files_status[$index] == "1") checked="checked"; @endif>
                                                                           <span class="slider"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        <?php
                                                    endforeach;
                                                endif;
                                            endif;
                                            ?>
                                            @endif
                                            <?php $allow_file_count = (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Designer') ? TOTAL_FILE_UPLOAD_ALLOW : TOTAL_FILE_UPLOAD_ALLOW_OTHER; ?>
                                            @if(count($Designer_files) < $allow_file_count)
                                            {{-- @if($record->i_order_status_id == 6 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 0)) --}}
                                            {{-- @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 2))) --}}
                                            <!-- <form role="form" method="post" class="form-horizontal uploadImageFrm" id="uploadDesignerImageFrm" name="uploadImageFrm" onsubmit="return false;" enctype="multipart/form-data"> -->
                                            <input type="hidden" value="{{ $id }}" name="order_id" />
                                            <input type="hidden" value="degitized" name="image_type" id='designer_image_type' />
                                            <input type="hidden" value="{{$record->v_order_id}}" id="v_order_id" />
                                            <!-- <div class="designer_div">
                                                <div class="row static-info mb-20 designer_body" data-value="1" id="designer_body_1">
                                                    <div class="col-md-2 value pl0 btn-select-file">
                                                        <button class="btn btn-outline-primary mb-1 designer_file_button" id="designer_file_button_1" type="button">Select File</button>
                                                        <span class="file-name"></span>

                                                        <input type="file" name="designer_file[]" id="designer_file_1" class="required designer_file" style="display: none;">
                                                        <button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_dfiles_btn_1">Upload </button>
                                                        <a class="btn btn-outline-primary btn-circle add_designed_designer_image_div" href="javascript:void(0)" id="add_designed_designer_image_div_1">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                    
                                                </div>
                                            </div> -->

                                            <div class="row static-info mb-20">
                                                <div class="designer_div" data-total="{{count($Designer_files) > 0 ? count($Designer_files) + 1 : 1}}">
                                                    <div class="col-md-2 value pl0 btn-select-file designer_body" data-value="1" id="designer_body_1">
                                                        <button class="btn btn-outline-primary btn-circle designer_file_button" id="designer_file_button_1" type="button">Select File</button>
                                                        <span class="file-name"></span>
                                                        <input type="file" name="designer_file[]" id="designer_file_1" class="designer_file" style="display: none;">
                                                        <div class="add_admin_designed_designer_image_div_1">
                                                            <a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_designer_image_div" href="javascript:void(0)" id="add_admin_designed_designer_image_div_1">
                                                                <i class="fa fa-plus"></i>
                                                            </a>
                                                        </div>
                                                        <!-- <button type="submit" class="btn btn-primary button-next mb-2 upload_files_btn" id="upload_dfiles_btn_1">Upload </button> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- </form> -->
                                            {{-- @endif --}}
                                            {{-- @endif --}}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- @if($record->i_order_status_id == 6 || $record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 2)))--}}
                        @if(!in_array($record->i_order_status_id, [6,7]) || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 1 || $record->is_paid_order_reopend == 2 || $record->is_paid_order_reopend == 3)))
                        <div class="row static-info mt30 col-md-12">
                            <div class="col-md-10 value pl0 mb-2">

                                <input type="hidden" value="{{ $id }}" name="order_id" />
                                <input type="hidden" value="{{$record->v_order_id}}" id="v_order_id" />
                                <input type="hidden" value="{{isset($record->design_files->v_designer_file) ? $record->design_files->v_designer_file : null}}" id="designer_file_approve" />
                                <input type="hidden" value="{{isset($record->design_files->v_designer_sample_file) ? $record->design_files->v_designer_sample_file : null}}" id="designer_sample_file_approve" />
                                <div class="progress br-30 progress-upload-design hide">
                                    <div class="progress-bar bg-info progress-bar-animated" id="progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">0%</div>
                                </div>
                                <button type="submit" class="btn btn-primary blue-madison button-next mt-3" id="uplaod_vector_designer_files_button"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm uplaod_admin_designer_files_loader" style="width:1rem;height:1rem"></div><i class="fa fa-check"></i> Approve and Upload</button>

                                @if(auth()->guard('admin')->user()->e_user_type == 'Admin' )
                                @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))

                                <?php
                                $disabled = '';
                                if ((isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file == null) || (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file == null)):
                                    $disabled = 'disabled="disabled"';
                                endif;
                                ?>
                                <a class="btn btn-primary btn-outline red ml-2 mt-3 decline_design" href="#decline_design_modal" data-toggle="modal" data-backdrop="static" data-keyboard="false" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Decline/{{ $id }}" title="View" {{$disabled}}><i class="fa fa-close"></i> Decline Design</a>
                                @endif
                                @endif
                            </div>
                        </div>
                        @else
                        @if(in_array($record->i_order_status_id, [6,7]))
                        <div class="row static-info mt30 col-md-12">
                            <div class="col-md-10 value pl0 mb-2">
                                <input type="hidden" value="{{ $id }}" name="order_id" />
                                <input type="hidden" value="{{$record->v_order_id}}" id="v_order_id" />
                                <input type="hidden" value="" id="designer_file_approve" />
                                <input type="hidden" value="" id="designer_sample_file_approve" />
                                <div class="progress br-30 progress-all-upload-design hide">
                                    <div class="progress-bar bg-info progress-bar-animated" id="progress-all-upload-design-animated" role="progressbar" style="width: 0%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">0%</div>
                                </div>
                                <button type="submit" class="btn btn-primary button-next mt-3" id="uplaod_admin_all_designer_files_button" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm uplaod_admin_designer_files_loader" style="width:1rem;height:1rem"></div><i class="fa fa-check"></i> Approve and Upload </button>
                            </div>
                        </div>
                        @endif
                        @endif
                    </form>
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                    @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                    <?php
                    $disabled = '';
                    if ((isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file == null) || (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file == null)):
                        $disabled = 'disabled="disabled"';
                    endif;
                    ?>
                    <!-- <div class="row mb-3">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="row static-info mb-20">
                                <div class="col-md-12 name pr0">
                                    <a class="btn btn-primary margin-bottom-5 open-confirmation-popup approve_design" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Approved/{{ $id }}" title="View" {{$disabled}}><i class="fa fa-check"></i> Approve Design </a> &nbsp;

                                    <a class="btn btn-primary btn-outline red margin-bottom-5 decline_design" href="#decline_design_modal" data-toggle="modal" data-backdrop="static" data-keyboard="false" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Decline/{{ $id }}" title="View" {{$disabled}}><i class="fa fa-close"></i> Decline Design</a>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    @endif
                    @endif
                    @endif
                    @endif
                    {{-- <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <h3 class="">Total Time</h3>
                            <div class="mb-5">
                                @if(isset($totalDuration))
                                @foreach($totalDuration as $totalTime)
                                {{$totalTime->v_name}} ({{$totalTime->e_user_type}}) :-  {{$totalTime->timesum}}<br>
                    @endforeach
                    @endif
                </div>
            </div>
        </div> --}}
        @if(isset($totalDuration[0]) && !empty($totalDuration))
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <h3 class="">Total completed Time</h3>
                <table class="table table-striped table-bordered table-hover dataTable">
                    <thead>
                        <tr role="row" class="heading">
                            <!-- <th width="70%">Name</th> -->
                            <th >Admin users</th>
                            <th >Total Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($totalDuration))
                    <div style="display: table;">
                        @foreach($totalDuration as $index1 => $totalTime)
                        <tr>
                            <td>
                                {{$totalTime->v_name}} ({{$totalTime->e_user_type}})
                            </td>

                            <td>{{$totalTime->timesum}}</td>
                        </tr>
                        @endforeach
                    </div>
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
        @endif
        @if(!empty($totalDuration1[0]))
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <h3 class="">Uploaded files and timeline</h3>
                <table class="table table-striped table-bordered table-hover dataTable">
                    <thead>
                        <tr role="row" class="heading">
                            <!-- <th width="70%">Name</th> -->
                            <th >Files</th>
                            <th >User</th>
                            <th >Start Time</th>
                            <th >End Time</th>
                            <th >Total Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($totalDuration1[0]))
                    <div style="display: table;">
                        @foreach($totalDuration1 as $index1 => $total)
                        <tr>
                            <!-- <td>
                            {{$total['v_firstname']}} {{$total['v_lastname']}}</td> -->
                            <td>
                                <?php
                                $html = '';
                                $Designer_files = [];
                                $Designer_file_Names = [];
                                if (isset($total['v_file']) && $total['v_file'] != '') {
                                    $Designer_file_Names = json_decode($total['v_file_name']);
                                    $Designer_files = json_decode($total['v_file']);
                                    if (json_last_error() !== 0) {
                                        $Designer_file_Names[] = $total['v_file_name'];
                                        $Designer_files[] = $total['v_file'];
                                    }
                                }
                                ?>
                                @if(isset($Designer_files) && !empty($Designer_files))
                                @foreach($Designer_files as $i => $Designer_file)
                                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                <?php
                                $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$i];
                                $html .= ($i + 1) . '. ' . '<a href="' . $download_url . '">' . $Designer_file_Names[$i] . '</a><br/>';
                                ?>
                                @endif
                                @endforeach
                                <?php echo $html; ?>
                                @endif
                            </td>

                            <td>{{$total['e_user_type']}} <br> {{'(' . $total['v_firstname'] . ' ' . $total['v_lastname'] .')'}}</td>
                            @if($total['is_download'] == '1')
                            <td >{{ date(' j F g:i A', strtotime(Controller::getTime($total['download_time'], '-330'))) }}</td>
                            <td >{{date(' j F g:i A', strtotime(Controller::getTime($total['upload_time'], '-330'))) }}</td>
                            <?php
                            $remainingTime = Carbon::parse($total['upload_time'])->diff(Carbon::parse($total['download_time']))->format('%d:%H:%I');
                            $Times = explode(":", $remainingTime);
                            if (isset($Times) && !empty($Times)) {
                                $days = ($Times[0] > 1) ? 'days' : 'day';
                                $hours = ($Times[1] > 1) ? 'hrs' : 'hr';
                                $minutes = ($Times[2] > 1) ? 'mins' : 'min';
                            }
                            $time_string = '';
                            if ($Times[0] > 0) {
                                $time_string = $Times[0] . ' ' . $days . ' ';
                            }
                            $remainingTime = $time_string . $Times[1] . ' ' . $hours . ' ' . $Times[2] . ' ' . $minutes;
                            ?>
                            <td>{{$remainingTime}}</td>
                            @else 
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            @endif
                        </tr>
                        @endforeach
                    </div>
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
</div>

<div class="tab-pane fade" id="v-order-payment" role="tabpanel" aria-labelledby="v-order-payment-tab">
    <?php
    $payment_transaction = $record->payment_transaction;
    ; //->where('v_transaction_status', 'Approved');
    $totalTransaction = count($payment_transaction);
    $refund_transaction = $record->refund_transaction;

    //->where('v_transaction_status', 'Approved');
    $totalRefund = count($refund_transaction);
    ?>

    @if(($totalTransaction > 0 && $record->is_delete==0) || ($totalRefund > 0 && $record->is_delete==0))
    <div class="row">
        <div class="col-md-12  col-sm-12">
            <div class="portlet blue-hoki box">

                <div class="portlet-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <table class="table table-striped table-bordered dataTable">
                                <thead>
                                    <tr>
                                        <th>Payment/Refund Date</th>
                                        <th>Total Amount</th>
                                        <th>Payment/Refund ID</th>
                                        <th>Payment Method</th>
                                        <th>Payment ip</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($refund_transaction) && !empty($refund_transaction))
                                    @foreach($refund_transaction as $index1 => $value)
                                    <tr>
                                        <td width='22%'>{{date(' m-d-Y H:i', strtotime(Controller::getTime($value->created_at, $record->customer->timezone)))}}</td>
                                        <td>{{ '$'.number_format($value->v_refund_amount, 2) }}</td>
                                        <td>{{ $value->v_refund_id }}</td>
                                        <td>{{ $value->e_payment_method == 'Stripe' ? 'Stripe Refund' : 'PayPal Refund' }}</td>
                                        <td>{{ $value->v_refund_status == 'succeeded' ? 'Success' : 'Failed' }}</td>
                                    </tr>
                                    @endforeach
                                    @endif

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
            </div>
        </div>
    </div>
    @endif
</div>
<div class="tab-pane fade {{ isset($chat) && $chat == "chat" ? "show active" : ""}}" id="v-order-chat" role="tabpanel" aria-labelledby="v-order-chat">
    <div class="row">
        @if(in_array(auth()->guard('admin')->user()->e_user_type, ['Admin', 'Designer','Support','Sampling User','Quality Control']))
        <div class="chat-section layout-top-spacing">
            <div class="chat-system">
                <div class="chat-box">
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                    @include('admin.orders.order_discussion', ['from' => 'Admin'])
                    @elseif(auth()->guard('admin')->user()->e_user_type == 'Support')
                    @include('admin.orders.order_discussion', ['from' => 'Support'])
                    @elseif(auth()->guard('admin')->user()->e_user_type == 'Designer')
                    @include('admin.orders.order_discussion', ['from' => 'Designer'])
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
<div class="tab-pane fade" id="v-order-logs" role="tabpanel" aria-labelledby="v-order-logs">
    {{-- <div class="row">
                                        @if( in_array(auth()->guard('admin')->user()->e_user_type, ['Admin','Designer','Support']))
                                        <div class="timeline-line">
                                            @if(count($record->order_logs) > 0)
                                            @foreach($record->order_logs as $v)
                                            <div class="item-timeline">
                                                <div class="t-dot t-dot-primary">
                                                </div>
                                                <div class="t-text">
                                                    <p>{!! $v->v_message !!}</p>
                                                    <p class="t-time">{{ \Carbon\Carbon::parse($v->created_at)->format('g:i A j F, Y')}}</p>
</div>
</div>
@endforeach
@else
<div style="text-align: center;">No logs found.</div>
@endif
</div>
@endif
</div> --}}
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

@if(isset($record->past_design_files) && count($record->past_design_files) > 1)
<div class="modal fade" id="past_designer_file_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" id="exampleModalLabel">Past Vector Files</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive pl-3 pr-3">
                    <table class="table table-striped table-hover table-bordered dataTable">
                        <thead>
                            <tr>
                                <th>Vector File</th>
                                <th>Sample Image</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($record->past_design_files as $index => $val)
                            @if($index != 0)
                            <tr>
                                <td>
                                    <?php
                                    $html = '';
                                    $Designer_files = [];
                                    $Designer_file_Names = [];
                                    if (isset($val->v_designer_file) && $val->v_designer_file != '') {
                                        $Designer_file_Names = json_decode($val->v_designer_file_name);
                                        $Designer_files = json_decode($val->v_designer_file);
                                        if (json_last_error() !== 0) {
                                            $Designer_file_Names[] = $val->v_designer_file_name;
                                            $Designer_files[] = $val->v_designer_file;
                                        }
                                    }
                                    ?>
                                    @if(isset($Designer_files) && !empty($Designer_files))
                                    @if (intval($record->v_order_id) > LAST_ORDER)
                                    @foreach($Designer_files as $i => $Designer_file)
                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                    <?php
                                    $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$i];
                                    $html .= ($i + 1) . '. ' . '<a href="' . $download_url . '">' . $Designer_file_Names[$i] . '</a><br/>';
                                    ?>
                                    @endif
                                    @endforeach
                                    <?php echo $html; ?>
                                    @else
                                    @foreach($Designer_files as $i => $Designer_file)
                                    <?php $Designer_file = str_replace('designer_files/', '', $Designer_file); ?>
                                    @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file))
                                    <?php
                                    $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$i];
                                    $html .= ($i + 1) . '. ' . '<a href="' . $download_url . '">' . $Designer_file_Names[$i] . '</a><br/>';
                                    ?>
                                    @endif
                                    @endforeach
                                    <?php echo $html; ?>
                                    @endif
                                    @endif
                                </td>
                                <td>
                                    <?php
                                    $html = '';
                                    $Sample_files = [];
                                    $Sample_file_Names = [];
                                    if (isset($val->v_designer_sample_file) && $val->v_designer_sample_file != '') {
                                        $Sample_file_Names = json_decode($val->v_designer_sample_file_name);
                                        $Sample_files = json_decode($val->v_designer_sample_file);
                                        if (json_last_error() !== 0) {
                                            $Sample_file_Names[] = $val->v_designer_sample_file_name;
                                            $Sample_files[] = $val->v_designer_sample_file;
                                        }
                                    }
                                    ?>
                                    @if(isset($Sample_files) && !empty($Sample_files))
                                    @if (intval($record->v_order_id) > LAST_ORDER)
                                    @foreach($Sample_files as $i => $Sample_file)
                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                    <?php
                                    $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$i];
                                    $html .= ($i + 1) . '. ' . '<a href="' . ADMIN_URL . "order/download/" . $Sample_file . '" download="' . $Sample_file_Names[$i] . '">' . $Sample_file_Names[$i] . '</a><br/>';
                                    ?>
                                    @endif
                                    @endforeach
                                    <?php echo $html; ?>
                                    @else
                                    @foreach($Sample_files as $i => $Sample_file)
                                    <?php $Sample_file = str_replace('sample_image_files/', '', $Sample_file); ?>
                                    @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file))
                                    <?php
                                    $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$i];
                                    $html .= ($i + 1) . '. ' . '<a href="' . ADMIN_URL . "order/download/" . $Sample_file . '" download="' . $Sample_file_Names[$i] . '">' . $Sample_file_Names[$i] . '</a><br/>';
                                    ?>
                                    @endif
                                    @endforeach
                                    <?php echo $html; ?>
                                    @endif
                                    @endif
                                </td>
                                <td>{{ $val->e_approved == '1' ? 'Approved' : 'Not Approved' }}</td>
                                <td>{{ date('m/d/Y H:i A', strtotime($val->created_at)) }}</td>
                            </tr>
                            @endif
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-danger" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Close</button>
            </div>
        </div>
    </div>
</div>
@endif

<div class="modal" id="send_email_to_customer_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Send Email to Customer</h4>
            </div>
            <form role="form" method="post" id="frmSendEmailToCustomer" name="frmSendEmailToCustomer" onsubmit="return false;
                  ">
                <input type="hidden" class="form-control input-icon required" name="v_email"  id="v_email" value=" {{$record->customer->v_email}}"/>
                <div class="modal-body">  

                    <div class="form-group">
                        <label>Subject <span class="redLabel"> * </span></label>
                        <div class="input-group" style="width: 100%;
                             ">
                            <input type="text" class="form-control input-icon required" name="v_subject" placeholder="Subject" id="v_subject" value="Your design is ready"/>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email Content <span class="redLabel"> * </span></label>
                        <div class="input-group" style="width: 100%;
                             ">
                            <textarea id="t_email_content" name="t_email_content" class="form-control ckeditor input-icon required" placeholder="Email Content">
                                            <p>Hello {{ $record->customer->v_firstname }},<br></p>
                                            
                                            <p>Your design is ready as per request, please make a pay using your login credentials and receive you design.<br></p>
                                            
                                            <p><br></p>
                                            
                                            <p>Thanks, <br>{{ SITE_NAME }}</p>
                                            
                            </textarea>  
                        </div>
                    </div>


                    <span id="t_email_content_error" class="help-block help-block-error hide">Please enter email content.</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn blue-madison" id="send_email_to_customer">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="decline_design_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" id="exampleModalLabel">Decline Design</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <form role="form" method="post" id="frmDeclineDesignRemark" name="frmDeclineDesignRemark" onsubmit="return false;">
                <div class="modal-body">  
                    <div class="form-group">
                        <input type="hidden" class="form-control input-icon" id="d_order_id" value="{{$id}}"/>
                        <label>Remark </label>
                        <div class="input-group" style="width: 100%;">
                            <input type="text" class="form-control input-icon required" name="decline_design_remark" placeholder="Enter Remark" id="decline_design_remark" value=""/>
                        </div>
                    </div>
                    <span id="t_remark_content_error" class="help-block help-block-error hide">Please enter remark content.</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="send_decline_design_remark">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="reopen_order_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" id="place-order-page">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" id="exampleModalLabel">Edit Request</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <form role="form" method="post" id="frmReopenOrderRemark" name="frmReopenOrderRemark" onsubmit="return false;
                  ">
                <div class="modal-body">  
                    <input type="hidden" class="form-control input-icon" name="order_id"  id="order_id" value="{{$id}}"/>
                    <div class="form-group">
                        <div class="form-group file-input-div">
                            <input type="hidden" name="file_count" id="file_count" value="3">
                            <label class="col-form-label">Your Design </label>
                            <span class="form-text text-muted">Please upload upto 2 images showcasing the issue.
                                <br/>(Upload sewout image to avoid delays)
                                <br/>Only 5MB file size or less.
                            </span>
                            <div class="v_design_div" id="v_design_div_1">
                                <input type="file" class="file-input required-file file_extension" id="v_design_1" name="v_design[]" multiple="multiple" data-key="1" groupid="v_design" data-fouc >
                            </div>

                        </div>
                        <input type="hidden" name="file_input_uploaded_files_count" id="file_input_uploaded_files_count" value="">
                        <input type="hidden" name="file_input_uploaded_files" id="file_input_uploaded_files" value="">
                        <input type="hidden" name="file_input_removed_files" id="file_input_removed_files" value="">
                    </div>
                    <div class="form-group">
                        <label>Remark <?php
                            if (isset(auth()->guard('admin')->user()->e_user_type) & auth()->guard('admin')->user()->e_user_type != 'Admin') {
                                echo '<span class="redLabel"> * </span>';
                            }
                            ?></label>
                        <div class="input-group" style="width: 100%;
                             ">
                            <input type="text" class="form-control input-icon required <?php echo (isset(auth()->guard('admin')->user()->e_user_type) & auth()->guard('admin')->user()->e_user_type == 'Admin') ? '' : 'required'
                            ?>" name="reopen_remark" placeholder="Enter reopen remark" id="reopen_remark" value=""/>
                        </div>
                    </div>

                    <span id="t_remark_content_error" class="help-block help-block-error hide">Please enter remark content.</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="send_reopen_order_remark">Confirm</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($record->i_order_status_id == '7')
<div class="modal fade" id="refund_payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" id="exampleModalLabel"><span id="title_order_id">{{$record->v_order_id}}</span> | Refund</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
                <!-- <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><span id="title_order_id">{{$record->v_order_id}}</span> | Refund</h4> -->
            </div>
            <form role="form" method="post" id="frmRefund" name="frmRefund" onsubmit="return false;">
                <div class="modal-body">

                    <div class="price d-block">
                        <p>Order Price</p>
                        <h4 id="order_title_price" style="font-size: 21px;">${{$total_price}}</h4>
                    </div>

                    <div class="price d-block">
                        <p>Payment ID</p>
                        <h4 id="order_payment_id" style="font-size: 19px;">{{(isset($order_transactions) && !empty($order_transactions) ? $order_transactions['v_payment_id'] : '' )}}</h4>
                    </div> <br> 
                    <div class="form-group">
                        <input type="hidden" class="form-control input-icon" name="order_id"  id="refund_order_id" value="{{$id}}"/>
                        <input type="hidden" class="form-control input-icon" name="order_price"  id="order_price" value="{{$total_price}}"/>
                        <input type="hidden" class="form-control input-icon" name="refund_amt"  id="refund_amt" value="{{((isset($refund) && !empty($refund)) ? $refund['refund_amount'] : 0 )}}"/>
                        <label>How much do you want to refund?</label>
                        <div class="input-group" style="width: 100%;">
                            <input type="text" class="form-control input-icon required" name="refund_amount" placeholder="Refund amount" id="refund_amount" value=""/>
                        </div>
                    </div>
                    <span id="t_remark_content_error" class="help-block help-block-error hide">Please enter refund amount.</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="send_decline_design_remark">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
<div class="modal fade" id="cancel_order_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" id="exampleModalLabel"><span id="title_order_id">{{$record->v_order_id}} - Cancel Order</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
                <!-- <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><span id="title_order_id">{{$record->v_order_id}}</span> | Refund</h4> -->
            </div>
            <form action="{{ ADMIN_URL }}order/delete/{{$id}}" id="frmcancelOrderRemark" name="frmcancelOrderRemark" method="post" class="form-horizontal margin-top-25" onsubmit="return false;">
                <div class="modal-body">
                    <div class="row static-info">
                        <div class="col-md-3 name">Description</div>
                        <div class="col-md-9 value">
                            <textarea id="cancel_remark" name="cancel_remark" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary blue-madison button-next" id="cancel_order_btn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="add_promocode_table" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <form action="{{ADMIN_URL.'promocode/add'}}" id="frmAddPromocode" name="frmAddPromocode" method="post" class="form-horizontal margin-top-25" onsubmit="return false;">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Promocode</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
                <div class="modal-body" id="message-body">
                    <div class="row static-info mb-3">
                        <div class="col-md-3 name">
                            Promocode
                        </div>
                        <div class="col-md-7 value">
                            <input type="hidden" id="order_id" name="order_id" value="{{$id}}" />
                            <select class="form-control form-control-sm form-filter input-sm required" id="promocode_id" name="promocode_id" style="margin-bottom: 10px;">
                                <option value="">Select</option>
                                @if(isset($promocode) && !empty($promocode))
                                @foreach($promocode->where('promocode_type','Promocode') as $key => $promocode1)
                                @if($promocode1->no_of_orders == null || $promocode1->no_of_orders > $promocode1->promocode_count)
                                <?php $i_discount = ($promocode1->e_is_fixed == '0' || $promocode1->e_is_fixed == '2') ? $promocode1->i_discount . '%' : '$' . number_format($promocode1->i_discount, 2, '.', ',') . ''; ?>
                                <option value="{{ $hashids->encode($promocode1->id) }}">{{ $promocode1->v_code . ' (' . $i_discount . ')' }}</option>
                                @endif
                                @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary blue-madison button-next" id="cancel_order_btn"><div class="spinner-add-promocode-form spinner-border text-white mr-2 align-self-center loader-sm add_promocode_loader" style="width: 1rem; height: 1rem; display: none;"></div>Save</button>
                </div>
            </form>
        </div>
    </div>
</div> 
<script src="{{ADMIN_ASSET_URL}}assets/js/file-input.js"></script>
<script src="{{ADMIN_ASSET_URL}}assets/js/file-input-reopen.js"></script>
<script>
                var attachmentFiles = [];
                $(document).ready(function () {
                @if (Session:: has('success-message'))
                        toastr.success('{{ Session::get("success-message") }}', 'Success!');
                @endif

                        @if (Session::has('error-message'))
                        toastr.error('{{ Session::get("error-message") }}', 'error!');
                @endif

                        VectorOrderDetailPage.init();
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
                return false;
                });
                $('#frmRefund').submit(function() {
                var order_id = $('#refund_order_id').val();
                var amount = $("#refund_amount").val();
                var order_price = $('#order_price').val();
                var refund_amt = $("#refund_amt").val();
                if (amount >= (order_price - refund_amt)) {
                $("#refund_amount").after('<span id="refund_payment_error" class="help-block help-block-error">Please enter valid refund amount.</span>');
                return false;
                }
                if (form_valid('#frmRefund')) {

                $('#refund_payment').find('button').attr('disabled', 'disabled');
                $('#send_decline_design_remark').text('Sending...');
                var postData = $("#frmRefund").serialize();
                $.post(ADMIN_URL + 'orders/refund-amount/' + order_id, postData, function(data) {
                $('#refund_payment').find('button').removeAttr('disabled');
                $('#send_decline_design_remark').text('Send');
                if ($.trim(data) == 'TRUE') {
                $('#refund_payment').modal('toggle');
                toastr.success('Refund successfully.', 'Success!');
                setTimeout(function(){window.location.reload(); }, 200);
                } else if ($.trim(data) == 'UNATHORIZED'){
                toastr.error('You are not authorized to access this page.', 'Error!');
                } else if ($.trim(data) != 'FALSE' && $.trim(data)!=''){
                toastr.error($.trim(data), 'Error!');
                } else {
                toastr.error('Please try again later.', 'Error!');
                }
                });
                }
                });
                $('.order-discussion #chat').animate({ scrollTop: $('.order-discussion #chat').prop("scrollHeight") }, 500);
                $('#msg_send_btn').click(function (e) {
                e.preventDefault();
                var message_text = $('#message_text').val();
                var comment_for = $('#comment_for').val();
                if (comment_for == ''){
                toastr.error('Please select comment_for field', 'Error!');
                return false;
                }
                $('#msg_send_btn').attr('disabled', 'disabled');
                if ((message_text != '' && $.trim(message_text) !== '') || attachmentFiles.length > 0) {
                var postData = new FormData();
                for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                postData.append("attachments[]", attachmentFiles[i].file);
                }
                postData.append("message_text", message_text);
                postData.append("order_id", '{{ $id }}');
                postData.append("page_type", 'Order');
                postData.append("comment_for", comment_for);
                $.ajax({
                url: '{{ ADMIN_URL }}order/send-comment',
                        data: postData,
                        processData: false,
                        contentType: false,
                        type: "POST",
                        success: function (data) {
                        if (data == 'FALSE') {
                        toastr.error('Please try again later.', 'Error!');
                        } else {
                        attachmentFiles = [];
                        $('#image_attachment_input').val('');
                        $('#image_upload_preview').html('');
                        if ($('#order-comment-' + data.id).length == 0) {
                        var attachmentHtml = '';
                        if (data.attach_html !== '' && data.attach_html.length > 0) {
                        attachmentHtml += '<div class="bubble me" id="">' + '<span class="no-margin chat-customer to-chat-comment">To ' + comment_for + '</span><br>' + '<div class="attachments margin-top-5">';
                        $.each(data.attach_html, function (index, val) {
                        attachmentHtml += data.attach_html[index];
                        });
                        /*$.each(data.attachments, function(index, val) {
                         var result = val.split('/');
                         if (val != '' && result.length > 1) {
                         var fileName = result[result.length - 1];
                         var result1 = fileName.split('.');
                         if (result1.length > 1) {
                         var fileExt = result1[result1.length - 1].toLowerCase(); if (fileExt == 'jpg' || fileExt == 'jpeg' || fileExt == 'png' || fileExt == 'gif') {             attachmentHtml += '<a href="' + val + '" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' + val + '" style="width: 50px;margin-right: 5px;" /></a>';
                         } else {             attachmentHtml += '<a href="' + val + '" download="' + data.attach_name[index] + '" >' + data.attach_name[index] + '</a>';
                         }
                         }
                         }
                         });*/
                        attachmentHtml += '</div>';
                        }
                        var cmt = (data.v_comments !== null && data.v_comments != '' ? '<div class="bubble me" id="">' + '<span class="no-margin chat-customer to-chat-comment">To ' + comment_for + '</span><br>' + nl2br(data.v_comments) + '</div>' : '');
                        var html = '<div id="order-comment-' + data.id + '"><div class="entete me" id="order-comment-' + data.id + '"><h2 class="no-margin chat-customer">You</h2> <h3 class="no-margin chat-time">' + data.created_at + '</h3></div>' + cmt + '' + attachmentHtml + ' </div></div>';
                        /* var html = '<li class="me" id="order-comment-' + data.id + '"> \
                         <div class="entete"> \
                         <h2 class="no-margin">You</h2> \
                         <h3 class="no-margin">' + data.created_at + '</h3> \
                         </div>\
                         ' + cmt + ' \
                         ' + attachmentHtml + ' \
                         </li>';*/
                        $('#chat-conversation-box-scroll #chat').append(html);
                        $('#chat-conversation-box-scroll #chat').animate({
                        scrollTop: $('#chat-conversation-box-scroll #chat').prop("scrollHeight")
                        }, 500);
                        }

                        $('#message_text').val('');
                        $('#msg_send_btn').removeAttr('disabled');
                        }
                        },
                        error: function (data) {
                        // alert("ERROR - " + data.responseText);
                        }
                });
                } else {
                $('#message_text').focus();
                }

                });
//    $('#reopen_order').click(function () {
//    var url = $(this).attr('data-href');
//    bootbox.confirm('Are you sure you want to reopen this order? ', function (confirmed) {
//    if (confirmed) {
//    window.location.href = url
//    }
//    });
//    });

                $('#cancel_reopen_order').click(function () {
                var url = $(this).attr('data-href');
                bootbox.confirm('Are you sure you want to cancel edit request? ', function (confirmed) {
                if (confirmed) {
                $.ajax({
                type: "POST",
                        enctype: 'multipart/form-data',
                        url: url,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 600000,
                        success: function (data) {
                        if ($.trim(data) == 'TRUE') {
                        toastr.success('Edit request canceled', 'Success!');
                        setTimeout(function(){window.location.reload(); }, 200);
                        } else if ($.trim(data) == 'UNATHORIZED'){
                        toastr.error('You are not authorized to access this page', 'Error!');
                        } else {
                        toastr.error('Please try again later', 'Error!');
                        }
                        }
                });
                //window.location.href = url
                }
                });
                });
                $('.open-confirmation-popup').click(function () {
                var url = $(this).attr('data-href');
                bootbox.confirm('Are you sure you want to do this? ', function (confirmed) {
                if (confirmed) {
                window.location.href = url
                }
                });
                });
                $('#frmReopenOrderRemark').submit(function() {
                var remark = $('#reopen_remark').val();
                var order_id = $('#reopen_order').data('id');
                if (form_valid('#frmReopenOrderRemark')) {
                $('#reopen_order_modal').find('button').attr('disabled', 'disabled');
                $('#send_reopen_order_remark').text('Confirming...');
                //var postData = $("#frmReopenOrderRemark").serialize();
                //$.post(ADMIN_URL + 'order/reopen-order', postData, function(data) {
                var formData = new FormData($('#frmReopenOrderRemark')[0]);
                $.ajax({
                type: "POST",
                        enctype: 'multipart/form-data',
                        url: ADMIN_URL + 'order/reopen-order',
                        data: formData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 600000,
                        success: function (data) {
                        $('#reopen_order_modal').find('button').removeAttr('disabled');
                        $('#send_reopen_order_remark').text('Send');
                        if ($.trim(data) == 'TRUE') {
                        $('#reopen_order_modal').modal('toggle');
                        toastr.success('Edit requested', 'Success!');
                        setTimeout(function(){window.location.reload(); }, 200);
                        } else if ($.trim(data) == 'UNATHORIZED'){
                        toastr.error('You are not authorized to access this page.', 'Error!');
                        } else {
                        toastr.error('Please try again later.', 'Error!');
                        }
                        }
                });
                }

                });
                $('#frmcancelOrderRemark').submit(function() {
                var remark = $('#cancel_remark').val();
                if (form_valid('#frmcancelOrderRemark')) {
                $('#cancel_order_modal').find('button').attr('disabled', 'disabled');
                $('#cancel_order_btn').text('Saving...');
                //var postData = $("#frmReopenOrderRemark").serialize();
                //$.post(ADMIN_URL + 'order/reopen-order', postData, function(data) {
                var formData = new FormData($('#frmcancelOrderRemark')[0]);
                $.ajax({
                type: "POST",
                        enctype: 'multipart/form-data',
                        url: $('#frmcancelOrderRemark').attr('action'),
                        data: formData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 600000,
                        success: function (data) {
                        $('#cancel_order_modal').find('button').removeAttr('disabled');
                        $('#cancel_order_btn').text('Save');
                        if ($.trim(data) == 'TRUE') {
                        $('#cancel_order_modal').modal('toggle');
                        toastr.success('Order canceled', 'Success!');
                        setTimeout(function(){window.location.reload(); }, 200);
                        } else if ($.trim(data) == 'UNATHORIZED'){
                        toastr.error('You are not authorized to access this page', 'Error!');
                        } else {
                        toastr.error('Please try again later', 'Error!');
                        }
                        }
                });
                }

                });
                $(document).on('click', '.remove_sample', function(){
                var image_no = $(this).attr('rel');
                var url = $(this).data('href');
                var order_id = $(this).data('id');
                console.log(order_id);
                var image_type = $(this).data('type');
                bootbox.confirm('Are you sure you want to do this? ', function(confirmed) {
                if (confirmed) {
                console.log(url, order_id, image_type);
                $.post(url, {'order_id':order_id, 'image_type':image_type, 'image_no':image_no}, function(data) {
                if (data == 'FALSE') {
                toastr.error('Please try again later.', 'Error!');
                } else {
                window.location.reload();
                }
                });
                return false;
                }
                });
                });
                var total_sample = $(document).find('.sample_body').length;
                var total_desginer = $(document).find('.designer_div').length;
                // if (total_sample > 0 || total_desginer > 0){
                // $('.approve_design').attr('disabled', 'disabled');
                // $('.approve_allow_wo_payment').attr('disabled', 'disabled');
                // $('.decline_design').attr('disabled', 'disabled');
                // }

                $(document).on('submit', '.uploadImageFrm', function (event) {
                event.preventDefault();
                var ajaxData = new FormData();
                var form_id = $(this).attr('id');
                var order_id = $('#order_id').val();
                var v_order_id = $('#v_order_id').val();
                ajaxData.append('order_id', order_id);
                ajaxData.append('v_order_id', v_order_id);
                if (form_valid('#' + form_id)) {
                var btn_id = $('.upload_files_btn').attr('id');
                $('#' + btn_id).attr('disabled', 'disabled');
                if (form_id == 'uploadSampleImageFrm'){
                var image_type = $('#sample_image_type').val();
                ajaxData.append('image_type', image_type);
                $.each($("input[name^='sample_image_file[]']"), function(j, obj) {
                $.each(obj.files, function(i, file){
                ajaxData.append('file[' + j + ']', file)
                })
                });
                } else if (form_id == 'uploadDesignerImageFrm'){
                var image_type = $('#designer_image_type').val();
                ajaxData.append('image_type', image_type);
                $.each($("input[name^='designer_file[]']"), function(j, obj) {
                $.each(obj.files, function(i, file){
                ajaxData.append('file[' + j + ']', file)
                })
                });
                }
                $.ajax({
                type: "POST",
//            enctype: 'multipart/form-data',
                        url: ADMIN_URL + 'order/upload-new-files',
                        data: ajaxData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 600000,
                        success: function (data) {
                        if (data == 'TRUE') {
                        toastr.success('Files uploaded.', 'Success!');
                        $('.approve_design').removeAttr('disabled');
                        $('.approve_allow_wo_payment').removeAttr('disabled');
                        $('.decline_design').removeAttr('disabled');
                        setTimeout(function () {
                        window.location.reload();
                        }, 1000);
                        } else {
                        toastr.error('Please try again later.', 'Error!');
                        }
                        $('#upload_files_btn').removeAttr('disabled');
                        },
                        error: function (e) {
                        $('#upload_files_btn').removeAttr('disabled');
                        toastr.error('Please try again later.', 'Error!');
                        }
                });
                }
                return false
                });
                $('#frmDeclineDesignRemark').submit(function() {
                var order_id = $('#d_order_id').val();
                if (form_valid('#frmDeclineDesignRemark')) {
                $('#decline_design_modal').find('button').attr('disabled', 'disabled');
                $('#send_decline_design_remark').text('Sending...');
                var postData = $("#frmDeclineDesignRemark").serialize();
                $.post(ADMIN_URL + 'order/design-check/Decline/' + order_id, postData, function(data) {
                $('#decline_design_modal').find('button').removeAttr('disabled');
                $('#send_decline_design_remark').text('Send');
                if ($.trim(data) == 'TRUE') {
                $('#decline_design_modal').modal('toggle');
                toastr.success('Design declined.', 'Success!');
                setTimeout(function(){window.location.reload(); }, 200);
                } else if ($.trim(data) == 'UNATHORIZED'){
                toastr.error('You are not authorized to access this page.', 'Error!');
                } else {
                toastr.error('Please try again later.', 'Error!');
                }
                });
                }
                });
                // $('.edit-estimated-price-btn').on('click', function(){
                // $(document).find('.estimated-price').addClass('hide');
                // $(document).find('.edit-estimated-price').removeClass('hide');
                // });
                $('.edit-estimated-price-btn').click(function(){
                //$(document).find('.estimated-price').addClass('hide');
                //$(document).find('.edit-estimated-price').removeClass('hide');
                if ($(".edit-estimated-price").is(":hidden")) {
                $(this).text('Close');
                $(this).removeClass('btn-outline-primary');
                $(this).addClass('btn-outline-danger');
                $(".edit-estimated-price").slideDown("slow");
                } else {
                $(this).text('Update price');
                $(this).addClass('btn-outline-primary');
                $(this).removeClass('btn-outline-danger');
                $(".edit-estimated-price").slideUp("slow");
                }
                });
                $('#estimated_price_submit').click(function(e){
                e.preventDefault();
                if (form_valid('#estimatedPriceFrm')) {

                var estimated_price = $('#estimatedPriceFrm #estimated_price').val();
                if ($('#estimatedPriceFrm #estimated_price').val() <= 0) {
                toastr.error('Please try again later.', 'Error!');
                return false;
                } else {
                var old_estimated_price = $('#estimatedPriceFrm #estimated_price').attr('old-value');
                if (estimated_price != old_estimated_price) {
                var postData = $("#estimatedPriceFrm").serialize();
                $('.change_estimated_price').show();
                $('#estimated_price_submit').attr('disabled', 'disabled');
                $.post(ADMIN_URL + 'order/update-estimated-price', postData, function (data) {
                if (data.msg == 'TRUE') {
                $('.edit-estimated-price-btn').text('Update price');
                $('.edit-estimated-price-btn').addClass('btn-outline-primary');
                $('.edit-estimated-price-btn').removeClass('btn-outline-danger');
                $(".edit-estimated-price").slideUp("slow");
                $(document).find('.estimated-price-value').text('$' + data.estimated_price);
                $(document).find('.estimated-price').removeClass('hide');
                //$(document).find('.edit-estimated-price').addClass('hide');
                $('.change_estimated_price').hide();
                $('#estimated_price_submit').removeAttr('disabled');
                toastr.success('Estimated price updated.', 'Success!');
                setTimeout(function () {
                //    window.location.href = window.location.href;
                }, 1000);
                } else {
                toastr.error('Please try again later.', 'Error!');
                }
                $('.change_estimated_price').hide();
                $('#estimated_price_submit').removeAttr('disabled');
                }).fail(function (response) {
                $('.change_estimated_price').hide();
                $('#estimated_price_submit').removeAttr('disabled');
                toastr.error('Please try again later.', 'Error!');
                });
                } else {
//    toastr.error('Please change Estimated price before click on the submit button.', 'Error!');
                $(document).find('.estimated-price').removeClass('hide');
                $(document).find('.edit-estimated-price').addClass('hide');
                }
                }
                }
                return false
                });
                $(document).on('click', '.quotation_image_file_button', function () {
                var div_id = $(this).parents('.quotation_body').attr('data-value');
                $('#quotation_image_file_' + div_id).trigger('click');
                });
                $(document).on('change', '.quotation_image_file', function() {
                var div_id = $(this).parents('.quotation_body').attr('data-value');
                var file = this.files[0];
                if (1 /* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
                $(this).closest('div').find('.help-block-error').remove();
                $(this).closest('div').find('.file-name').text(file.name);
                } else {
                $(this).closest('div').find('.file-name').text('');
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg)', 'Error!');
                return false;
                }
                });
                $(document).on('click', '.add_quotation_image_div', function(){
                var div_id = $(this).parents('.quotation_body').attr('data-value');
                var total_allow_count = '<?php echo (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Designer') ? TOTAL_FILE_UPLOAD_ALLOW : TOTAL_FILE_UPLOAD_ALLOW_OTHER; ?>';
                if (div_id < total_allow_count) {
                var num = parseInt(div_id) + 1;
                var html = '<div class="row static-info quotation_body" data-value="' + num + '" id="quotation_body_' + num + '">' +
                        '<div class="col-md-3 name"></div>' +
                        '<div class="col-md-7 value quotation_body_' + num + '">' + '<button class="btn btn-sm default btn-circle quotation_image_file_button" id="quotation_image_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
                        '<span class="file-name"></span>' +
                        '<input type="file" name="quotation_image_file[]" class="quotation_image_file" id="quotation_image_file_' + num + '" style="display: none;">' +
                        '</div>' +
                        '<div class="col-md-1">' +
                        '<a class="btn blue-madison btn-circle add_quotation_image_div" href="javascript:void(0)" id="add_quotation_image_div_' + num + '">' +
                        '<i class="fa fa-plus"></i>' +
                        ' </a>' +
                        '</div>' +
                        '</div>';
                $(this).parents('.quotation_div').append(html);
                $('#add_quotation_image_div_' + div_id).remove();
                }
                });
                });
                $(document).ready(function () {
                $('#Restore_order').click(function (e) {
                var url = $(this).attr('data-href');
                bootbox.confirm("Are you sure you want to Restore this record?", function(result){
                if (result){
                $.ajax({
                type: "POST",
                        enctype: 'multipart/form-data',
                        url: url,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 600000,
                        success: function (data) {
                        if ($.trim(data) == 'TRUE') {
                        toastr.success('Order restored', 'Success!');
                        setTimeout(function(){window.location.reload(); }, 200);
                        } else if ($.trim(data) == 'UNATHORIZED'){
                        toastr.error('You are not authorized to access this page', 'Error!');
                        } else {
                        toastr.error('Please try again later', 'Error!');
                        }
                        }
                });
                // window.location.href = url; 
                }
                });
                });
                $(document).on('click', '.admin-upload-e-read', function(){
                $.ajax({
                type: "post",
                        url: "{{ADMIN_URL}}order/admin-upload-read",
                        data: {'id': "{{$id}}"},
                        success: function (response) {
                        if (response){
                        $(".upload_noti_alert").addClass('hide');
                        }
                        }
                });
                });
                });
</script>

@stop
