<?php

use \App\Http\Controllers\Controller; ?>
@extends(ADMIN_LAYOUT)
@section('content')

<!--<link href="{{ SITE_URL }}css/order-descussion.css" rel="stylesheet" />-->
<!--<script src="{{FRONT_ASSET_URL}}js/plugins/media/fancybox.min.js{{ JS_VERSION }}"></script>-->
<link href="{{ ADMIN_ASSET_URL }}assets/css/components/tabs-accordian/custom-tabs.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/tables/table-basic.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/components/timeline/custom-timeline.css" rel="stylesheet" type="text/css" />
<link href="{{ ADMIN_ASSET_URL }}assets/css/apps/mailing-chat.css" rel="stylesheet" type="text/css" />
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
<!-- <link href="{{ SITE_URL }}css/order-descussion.css" rel="stylesheet" /> -->
<div class="layout-px-spacing">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>Quotation Details</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Quotation</a></li>
                <li class="breadcrumb-item active"  aria-current="page"><a href="javascript:void(0);">Quotation Details - {{ $record->v_order_id }}</a></li>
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
                            <h4>{{($record->request_type=='Vectors')? 'Vector Art':$record->request_type}} Quotation Detail {{ $record->v_order_id }} 
                                @if($record['is_delete']==1)
                                <span class="badge outline-badge-danger">Canceled</span>
                                @endif
                            </h4>
                        </div>
                        @if(auth()->guard('admin')->user()->e_user_type != 'Support')
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 mt-2 text-right">
                            <div class="actions">
                                <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                    <div class="btn-group" role="group">
                                        <button id="btnGroupVerticalDrop1" type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Manage
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">
                                            <a href="javascript:void(0)" class="copy dropdown-item" data-url="{{SITE_URL.'quotation/'.$vid}}"><i class="fa fa-copy"></i> Copy Link</a>
                                            @if($record->is_archived == 0)
                                            @if($record['is_delete']==0)
                                            <a href="{{ ADMIN_URL.'quotation/edit/'. $id }}" class="edit dropdown-item">
                                                <i class="fa fa-edit"></i> Edit Quotation
                                            </a>
                                            <a href="javascript: void(0);" data-href="{{ ADMIN_URL.'quote-generate-as-order/'. $id }}" class="dropdown-item" data-toggle="modal" data-target="#quote_convert_modal">
                                                <span class="hidden-480"> <i class="fa fa-sync"></i> Convert to order </span>
                                            </a>
                                            @endif
                                            @if(auth()->guard('admin')->user()->e_user_type == 'Admin' && $record->is_archived == 0)
                                            <a class="edit dropdown-item archive_quote archive_view" rel="{{$id}}" data-url="{{ADMIN_URL}}quotations/archive/{{$id}}" title="Archive"><i class="fa fa-archive"></i> Archive Quotation</a>
                                            @elseif(auth()->guard('admin')->user()->e_user_type == 'Admin' && $record->is_archived == 1)
                                            <a class="edit dropdown-item restore_archive_quote archive_view" rel="{{$id}}" data-url="{{ADMIN_URL}}quotations/restore-archived/{{$id}}" title="Restore Archived"><i class="fa fa-folder"></i> Restore Archived Quotation</a>
                                            @endif
                                            @if($record['is_delete']==0)
                                            <a href="{{ ADMIN_URL.'quotation/edit/'. $id }}" class="edit dropdown-item" data-toggle="modal" data-target="#cancel_order_modal">
                                                <i class="fa fa-times"></i> Cancel Quotation
                                            </a>
                                            @else
                                            <a class="dropdown-item open-confirmation-popup" id="Restore_order" href="javascript: void(0);" data-href="{{ ADMIN_URL . 'quotations/restore/' . $id}}" title="Restore"><i class="fa fa-undo"></i> Restore</a>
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
                        @endif
                    </div>
                    <!--</div>-->
                </div>

                <div class="widget-content widget-content-area vertical-pill widget-boxs">
                    <div class="row detail-row">
                        <div class="col-sm-1 col-12">
                            <div class="nav flex-column nav-pills mb-sm-0 mb-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                <a class="nav-link {{ isset($chat) && $chat == "chat" ? "" : "active"}} mb-2" id="v-order-details-tab" data-toggle="pill" href="#v-order-details" role="tab" aria-controls="v-order-details" aria-selected="true">Details</a>
                                <a class="nav-link mb-2 {{ isset($chat) && $chat == "chat" ? "active" : ""}}" id="v-order-chat-tab" data-toggle="pill" href="#v-order-chat" role="tab" aria-controls="v-order-chat" aria-selected="false">Chat</a>
                                <a class="nav-link" id="v-order-logs-tab" data-toggle="pill" href="#v-order-logs" role="tab" aria-controls="v-order-logs" aria-selected="false">Logs</a>
                            </div>
                        </div>

                        <div class="col-sm-10 col-12 ml-5">
                            <div class="tab-content" id="v-pills-tabContent">
                                <div class="tab-pane fade {{ isset($chat) && $chat == "chat" ? "" : "show active"}}" id="v-order-details" role="tabpanel" aria-labelledby="v-order-details">
                                    @include('admin.elements.order_layouts.order_detail_table')

                                    <div class="row mt-3">
                                        <div class="col-12">
                                            @if((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') && ($record->is_delete==0))
                                            <hr/>
                                            <div class="clearfix">
                                                <div class="clearfix">
                                                    <div class="row clearfix w-100">
                                                        <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                                            <h4>Send New Quotation </h4>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clearfix">
                                                    <div class="row">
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
                                                                        <span class='estimated-price-value'>${{ $total_estimate }}</span><span class="btn btn-outline-primary edit-estimated-price-btn ml-5" title="Edit Estimated Price">Update price</span>
                                                                    </div>
                                                                </div>                              
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 mb-0 edit-estimated-price pt-1" style="display: none;">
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
                                                                        <button type="submit" class="btn btn-primary button-next mt-2" id="estimated_price_submit">Save </button>
                                                                    </div>                              
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <hr/>
                                                        {{--<div class="col-md-12 col-sm-12 mb-0">
                                                            <div class="row ">
                                                                <div class="col-md-3 status-lable">
                                                                    Status <span class="text-danger"> *</span>
                                                                </div>
                                                                <div class="col-md-9 ">
                                                                    <div class="form-group">
                                                                        <div class="row">
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio new-radio-text radio-primary">
                                                                                        <input type="radio" class="new-control-input switch status required-least-one" id='send' name="status" checked>
                                                                                        <span class="new-control-indicator"></span>
                                                                                        <span class="new-radio-content">
                                                                                            @if($record->i_order_status_id == 5 )
                                                                                            Generate As Order
                                                                                            @else
                                                                                            Send New Quotation
                                                                                            @endif
                                                                                        </span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control  new-radio new-radio-text radio-primary">
                                                                                        <input type="radio" class="new-control-input switch status" id='cancel' name="status">
                                                                                        <span class="new-control-indicator"></span>
                                                                                        <span class="new-radio-content">Cancel Quotation</span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>--}}

                                                        @if(auth()->guard('admin')->user()->e_user_type != 'Support')
                                                        <div class="col-md-12 col-sm-12 status_quotation_div">
                                                            @if($record->i_order_status_id == 5 )
                                                            <!-- <div class="row static-info">
                                                                <div class="col-md-3"></div>
                                                                <div class="col-md-7 margin-left-15 margin-top-25">
                                                                    <a href="javascript: void(0);" data-href="{{ ADMIN_URL.'quote-generate-as-order/'. $id }}" class="btn btn-primary open-confirmation-popup">
                                                                        <span class="hidden-480"> Generate As Order </span>
                                                                    </a>
                                                                </div>
                                                            </div> -->
                                                            @else
                                                            <form action="{{ ADMIN_URL }}quotations/send-updation-mail" method="post" class="form-horizontal margin-top-25" enctype="multipart/form-data">
                                                                <input type="hidden" value="{{ $id }}" name="order_id" />

                                                                <div class="quotation_div mb-2">
                                                                    <div class="row static-info quotation_body" data-value="1" id="quotation_body_1">
                                                                        <div class="col-md-3 name">
                                                                            Image File
                                                                        </div>
                                                                        <div class="col-md-2 value quotation_body btn-select-file" data-value="1">
                                                                            <button class="mb-2 btn btn-outline-primary default btn-circle quotation_image_file_button" id="quotation_image_file_button_1" type="button">Select File</button>
                                                                            <span class="file-name"></span>
                                                                            <input type="file" name="quotation_image_file[]" class="quotation_image_file" id="quotation_image_file_1" style="display: none;">
                                                                        </div>
                                                                        <div class="col-md-1">
                                                                            <a class="btn btn-outline-primary btn-circle add_quotation_image_div" href="javascript:void(0)" id="add_quotation_image_div_1">
                                                                                <i class="fa fa-plus"></i>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row static-info mb-2">
                                                                    <div class="col-md-3 name">
                                                                        Quotation Amount
                                                                    </div>
                                                                    <div class="col-md-7 value">
                                                                        <input type="number" class="form-control form-control-sm form-filter input-sm number required" id="quotation_cost" name="quotation_cost" placeholder="Quotation Amount"  value='{{ number_format($record->d_total_price, 2) }}'>
                                                                    </div>
                                                                </div>

                                                                <div class="row static-info mb-2">
                                                                    <div class="col-md-3 name">
                                                                        Stitch Count
                                                                    </div>
                                                                    <div class="col-md-7 value">
                                                                        <input type="number" class="form-control form-control-sm form-filter input-sm number required" id="stitch_count" name="stitch_count" placeholder="Stitch Count">
                                                                    </div>
                                                                </div>

                                                                <div class="row static-info">
                                                                    <div class="col-md-3 name mb-2">
                                                                        Description
                                                                    </div>
                                                                    <div class="col-md-7 value">
                                                                        <textarea id="quotation_description" name="quotation_description" class="form-control required" rows="3" ></textarea>
                                                                        <button type="submit" class="btn btn-primary button-next mt-2" id="quotation_cost_submit">Save</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 status_cancel_quotation_div hide">
                                                            <form action="{{ ADMIN_URL }}quotations/delete/{{$id}}" method="post" class="form-horizontal margin-top-25" enctype="multipart/form-data">
                                                                <div class="row static-info">
                                                                    <div class="col-md-3 name">
                                                                        Description
                                                                    </div>
                                                                    <div class="col-md-7 value">
                                                                        <textarea id="cancel_remark" name="cancel_remark" class="form-control" rows="3" style="margin-bottom: 10px;" required></textarea>

                                                                        <button type="submit" class="btn btn-primary button-next" id="">Save </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        @endif

                                                        @if( in_array(auth()->guard('admin')->user()->e_user_type, ['Admin', 'Support']) && ($record->i_order_status_id == 6 || $record->i_order_status_id == 7))
                                                        <div class="col-md-6 col-sm-12">
                                                            <div class="portlet blue-hoki box">
                                                                <div class="portlet-title">
                                                                    <div class="caption">
                                                                        <i class="fa fa-file"></i>Designed Files
                                                                    </div>
                                                                </div>
                                                                <div class="portlet-body" style="min-height: 158px;">
                                                                    <div class="row static-info mb-20">
                                                                        <div class="col-md-3 name pr0">
                                                                            Digitized File:
                                                                        </div>
                                                                        <div class="col-md-5 value pl0">
                                                                            <a href="{{ ADMIN_URL }}order/download/designer-file/{{ $record->design_files->id }}" download="">Download</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row static-info mb-20">
                                                                        <div class="col-md-3 name pr0">
                                                                            Sample Image:
                                                                        </div>
                                                                        <div class="col-md-5 value pl0">
                                                                            <a href="{{ ADMIN_URL }}order/download/sample-image/{{ $record->design_files->id }}" download="">Download</a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div id="right_table_detail"></div>
                                </div>

                                <div class="tab-pane fade {{ isset($chat) && $chat == "chat" ? "show active" : ""}}" id="v-order-chat" role="tabpanel" aria-labelledby="v-order-chat">
                                    <div class="chat-section layout-top-spacing">
                                        <div class="chat-system">
                                            <div class="chat-box">
                                                @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                                @include('admin.quotations.order_discussion', ['from' => 'Admin'])
                                                @elseif(auth()->guard('admin')->user()->e_user_type == 'Support')
                                                @include('admin.quotations.order_discussion', ['from' => 'Support'])
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="v-order-logs" role="tabpanel" aria-labelledby="v-order-logs">
                                    {{-- <div class="row">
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

            <form action="{{ ADMIN_URL }}quotations/delete/{{$id}}" method="post" class="form-horizontal margin-top-25">
                <div class="modal-body">

                    <div class="row static-info">
                        <div class="col-md-3 name">
                            Description
                        </div>
                        <div class="col-md-9 value">
                            <textarea id="cancel_remark" name="cancel_remark" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary blue-madison button-next">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="quote_convert_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" id="exampleModalLabel"><span id="title_order_id">{{$record->v_order_id}} - Convert to Order</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
                <!-- <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title"><span id="title_order_id">{{$record->v_order_id}}</span> | Refund</h4> -->
            </div>

            <form action="{{ ADMIN_URL.'quote-generate-as-order/'. $id }}" method="post" class="form-horizontal margin-top-25">
                <?php
                $total_estimate = number_format($record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0), 2);
                ?>
                <div class="modal-body">
                    <input type="hidden" value="{{ $id }}" name="order_id" />
                    <div class="row static-info mb-2">
                        <div class="col-md-3 name">
                            Estimate Price
                        </div>
                        <div class="col-md-9 value">
                            <input type="text" class="form-control form-control-sm form-filter input-sm number required" id="estimate_price" name="estimate_price" value="{{ $total_estimate }}" old-value="{{ $total_estimate }}" placeholder="Estimated Price">
                        </div>                              
                    </div>
                    <div class="row static-info mb-2">
                        <div class="col-md-3 name">
                            Description
                        </div>
                        <div class="col-md-9 value">
                            <textarea id="estimate_description" name="estimate_description" class="form-control form-filter" rows="3" placeholder="Estimated Price Description">{{$record->v_total_price_comment}}</textarea>
                        </div>                              
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary blue-madison button-next">Convert to order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var attachmentFiles = [];
    $(document).ready(function () {

    @if (Session::has('success-message'))
            toastr.success('{{ Session::get("success-message") }}', 'Success!');
    @endif

            @if (Session::has('error-message'))
            toastr.error('{{ Session::get("error-message") }}', 'Error!');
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
    $('#chat-conversation-box-scroll #chat').animate({scrollTop: $('#chat-conversation-box-scroll #chat').prop("scrollHeight")}, 500);
    $('#msg_send_btn').click(function (e) {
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
    postData.append("page_type", 'Quote');
    // let postData = { message_text: message_text, order_id: '{{ $id }}' };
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
            attachmentHtml += '<div class="bubble me" id=""><div class="attachments margin-top-5">';
            $.each(data.attach_html, function (index, val) {
            attachmentHtml += data.attach_html[index];
            });
            /*$.each(data.attachments, function (index, val) {
             var result = val.split('/');
             if (val != '' && result.length > 1) {
             
             var fileName = result[result.length - 1];
             var result1 = fileName.split('.');
             if (result1.length > 1) {
             var fileExt = result1[result1.length - 1].toLowerCase();
             if (fileExt == 'jpg' || fileExt == 'jpeg' || fileExt == 'png' || fileExt == 'gif') {
             attachmentHtml += '<a href="' + val + '" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' + val + '" style="width: 50px;margin-right: 5px;" /></a>';
             } else {
             attachmentHtml += '<a href="' + val + '" download="' + data.attach_name[index] + '" >' + data.attach_name[index] + '</a>';
             }
             }
             }
             });*/
            attachmentHtml += '</div>';
            }
            var cmt = (data.v_comments !== null && data.v_comments != '' ? '<div class="bubble me" id="">' + nl2br(data.v_comments) + '</div>' : '');
            var html = '<div id="order-comment-' + data.id + '"><div class="entete me" id="order-comment-' + data.id + '"><h2 class="no-margin chat-customer">You</h2> <h3 class="no-margin chat-time">' + data.created_at + '</h3></div>' + cmt + '' + attachmentHtml + ' </div></div>';
            $('#chat-conversation-box-scroll #chat').append(html);
            $('#chat-conversation-box-scroll #chat').animate({scrollTop: $('#chat-conversation-box-scroll #chat').prop("scrollHeight")}, 500);
            }

            $('#message_text').val('');
            $('#msg_send_btn').removeAttr('disabled');
            }
            },
            error: function (data) {
            $('#msg_send_btn').removeAttr('disabled');
            }
    });
    } else {
    $('#message_text').focus();
    $('#msg_send_btn').removeAttr('disabled');
    }
    });
    $('.open-confirmation-popup').click(function () {
    var url = $(this).attr('data-href');
    bootbox.confirm('Are you sure you want to do this? ', function (confirmed) {
    if (confirmed) {
    window.location.href = url
    }
    });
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
            '<div class="col-md-2 value quotation_body_' + num + ' btn-select-file">' + '<button class="mb-2 btn btn-outline-primary default btn-circle quotation_image_file_button" id="quotation_image_file_button_' + num + '" type="button" style="margin-right: 4px;">Select File</button>' +
            '<span class="file-name"></span>' +
            '<input type="file" name="quotation_image_file[]" class="quotation_image_file" id="quotation_image_file_' + num + '" style="display: none;">' +
            '</div>' +
            '<div class="col-md-1">' +
            '<a class="btn btn-outline-primary default btn-circle add_quotation_image_div" href="javascript:void(0)" id="add_quotation_image_div_' + num + '">' +
            '<i class="fa fa-plus"></i>' +
            ' </a>' +
            '</div>' +
            '</div>';
    $(this).parents('.quotation_div').append(html);
    $('#add_quotation_image_div_' + div_id).remove();
    }
    });
    $('.edit-estimated-price-btn').click(function(){
    //$(document).find('.estimated-price').addClass('hide');
    //$(document).find('.edit-estimated-price').removeClass('hide');
    if ($(".edit-estimated-price").is(":hidden")) {
    $(this).text('Close');
    $(".edit-estimated-price").slideDown("slow");
    } else {
    $(this).text('Update price');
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
    var estimated_price_description = $('#estimatedPriceFrm #estimated_price_description').val();
    var old_estimated_price = $('#estimatedPriceFrm #estimated_price').attr('old-value');
    if (estimated_price != old_estimated_price) {
    var postData = $("#estimatedPriceFrm").serialize();
    $('#estimated_price_submit').attr('disabled', 'disabled');
    $.post(ADMIN_URL + 'order/update-estimated-price', postData, function (data) {
    if (data.msg == 'TRUE') {
    $('.edit-estimated-price-btn').text('Update price');
    $(".edit-estimated-price").slideUp("slow");
    $(document).find('.estimated-price-value').text('$' + data.estimated_price);
    $(document).find('.estimated-price').removeClass('hide');
    //$(document).find('.edit-estimated-price').addClass('hide');
    //$(document).find('.edit-estimated-price').hide();
    $('#estimated_price_submit').removeAttr('disabled');
    toastr.success('Estimated price saved.', 'Success!');
    setTimeout(function () {
    //    window.location.href = window.location.href;
    }, 1000);
    } else {
    toastr.error('Please try again later.', 'Error!');
    }
    $('#estimated_price_submit').removeAttr('disabled');
    }).fail(function (response) {
    $('#estimated_price_submit').removeAttr('disabled');
    toastr.error('Please try again later.', 'Error!');
    });
    } else {
    //    toastr.error('Please change Estimated price before click on the submit button.', 'Error!');
    $(document).find('.estimated-price').removeClass('hide');
    //$(document).find('.edit-estimated-price').addClass('hide');
    $(document).find('.edit-estimated-price').hide();
    }
    }
    }
    return false
    });
    });
</script>

@stop
