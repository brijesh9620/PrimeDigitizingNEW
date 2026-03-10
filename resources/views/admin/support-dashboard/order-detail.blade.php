@extends('admin.layouts.default')
@section('css')
<style>
    .queries-list .queries-list-container {
        padding: 10px;
        margin: 0;
        list-style-type: none;
        overflow-y: auto;
        min-height: 300px;
        max-height: 400px;
        border-top: 2px solid #fff;
        border-bottom: 2px solid #fff;
        padding-bottom: 10px;
    }
    .queries-list .queries-list-container .query-item {
        margin-bottom: 20px;
    }
    .queries-list .footer {
        padding: 20px;
        background-color: #e9eff3;
        overflow: hidden;
    }
    .queries-list .footer textarea {
        resize: none;
        display: inline;
        width: calc(100% - 140px);
        height: 80px;
        border-radius: 3px;
        padding: 10px;
        font-size: 14px;
        vertical-align: middle;
    }
    .queries-list .footer #msg_send_btn {
        margin-left: 25px;
    }
    .queries-list .queries-list-container h2, .queries-list-container h3 {
        display: inline-block;
        font-size: 14px;
        font-weight: bold;
        color: #333333;
        text-transform: capitalize;
    }
    .queries-list .queries-list-container .message {
        padding: 10px 0px;
        font-size: 14px;
        color: #333333;
        line-height: 25px;
        max-width: 90%;
        display: inline-block;
        text-align: left;
        border-radius: 5px;
    }
</style>
@stop

@section('content')

<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-shopping-cart"></i>Order #{{ $record->v_order_id }}
                    <span class="hidden-480"> | {{ date('M d, Y H:i:s A', strtotime($record->created_at)) }}</span>

                    @if($record->i_order_status_id == 2)
                    <span class="label label-warning">{{ $record->order_status->v_status }}</span>
                    @elseif($record->i_order_status_id == 3 && $record->v_additional_cost_approved_by == 'Admin' && isset($record->additional_cost_approved_by->id))
                    <span class="label label-success">Additional Cost Approved by {{ $record->v_additional_cost_approved_by
                        }}</span>
                    @else
                    <span class="label label-success">
                        {{ $record->i_order_status_id == '6' || $record->i_order_status_id == '7' ? 'Ready' : $record->order_status->v_status }}
                    </span>
                    @endif                   

                </div>
                <div class="actions">
                    <a href="{{ url()->previous() }}" class="btn default yellow-stripe">
                        <i class="fa fa-angle-left"></i>
                        <span class="hidden-480"> Back </span>
                    </a>

                </div>
            </div>


            <div class="portlet-body">               
                <div class="row"> 
                    <div class="col-sm-12 col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="icon-user"></i>Customer Information
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="row static-info">
                                    <div class="col-md-5 name">
                                        Customer First Name:
                                    </div>
                                    <div class="col-md-7 value">
                                        {{ $record->customer->v_firstname }}
                                    </div>
                                </div>
                                <div class="row static-info">
                                    <div class="col-md-5 name">
                                        Customer Last Name:
                                    </div>
                                    <div class="col-md-7 value">
                                        {{ $record->customer->v_lastname }}
                                    </div>
                                </div>
                                <div class="row static-info">
                                    <div class="col-md-5 name">
                                        Email:
                                    </div>
                                    <div class="col-md-7 value">
                                        {{ $record->customer->v_email }}
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-cogs"></i>Order Detail
                                </div>
                                <div class="actions" style=" padding: 11px 0 9px 0;">
                                    <span class="hidden-480" style="font-size: 14px;"> Order time:
                                        {{ date('m/d/Y H:i A', strtotime($record->created_at)) }}</span>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Design:
                                        </div>
                                        <div class="col-md-7 value">
                                            <?php
                                            $designs = [];
                                            if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                                                $designs = json_decode($record->order_detail->v_design);
                                            }
                                            ?>
                                            @foreach($designs as $index => $design)
                                            @if(file_exists(CUSTOMER_DESIGNS_PATH.$design))
                                            <div>
                                                @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg',
                                                'jpg', 'png']))
                                                <a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" class="fancybox-button" data-rel="fancybox-button-design" data-fancybox="image"><img class="" src="{{  SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                <span class='mr-2'><a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" download="{{ $design }}">{{ $design }}</a></span>
                                                @endif
                                                <a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" download="{{ $design }}">{{ $design }}</a>{{ count($designs) == ($index + 1) ? '' : ', ' }}
                                            </div>
                                            @endif
                                            @endforeach

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Additional Design 1:
                                        </div>
                                        <div class="col-md-7 value">
                                            <?php
                                            $designs = [];
                                            if ($record->order_detail->v_suporting_design1 !== null && $record->order_detail->v_suporting_design1 != '') {
                                                $designs = json_decode($record->order_detail->v_suporting_design1);
                                            }
                                            ?>
                                            @foreach($designs as $index => $design)
                                            @if(file_exists(CUSTOMER_DESIGNS_PATH.$design))
                                            <div>
                                                @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                                <a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" class="fancybox-button" data-rel="fancybox-button-additional1" data-fancybox="image"><img class="" src="{{  SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                <span class='mr-2'><a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" download="{{ $design }}">{{ $design }}</a></span>
                                                @endif
                                                <a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" download="{{ $design }}">{{ $design }}</a>{{ count($designs) == ($index + 1) ? '' : ', ' }}
                                            </div>
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Design Name:
                                        </div>
                                        <div class="col-md-7 value">
                                            {{ $record->order_detail->v_design_name }}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Additional Design 2:
                                        </div>
                                        <div class="col-md-7 value">
                                            <?php
                                            $designs = [];
                                            if ($record->order_detail->v_suporting_design2 !== null && $record->order_detail->v_suporting_design2 != '') {
                                                $designs = json_decode($record->order_detail->v_suporting_design2);
                                            }
                                            ?>
                                            @foreach($designs as $index => $design)
                                            @if(file_exists(CUSTOMER_DESIGNS_PATH.$design))
                                            <div>
                                                @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                                <a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" class="fancybox-button" data-rel="fancybox-button-additional2" data-fancybox="image"><img class="" src="{{  SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                <span class='mr-2'><a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" download="{{ $design }}">{{ $design }}</a></span>
                                                @endif
                                                <a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" download="{{ $design }}">{{ $design }}</a>{{ count($designs) == ($index + 1) ? '' : ', ' }}
                                            </div>
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Dimensions Type:
                                        </div>
                                        <div class="col-md-7 value">
                                            {{ $record->order_detail->e_dimensions_type }}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            PO Number:
                                        </div>
                                        <div class="col-md-7 value">
                                            {{ $record->order_detail->v_po_number }}
                                        </div>
                                    </div>
                                </div>

                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Dimensions Width:
                                        </div>
                                        <div class="col-md-7 value">
                                            <b>{{ $record->order_detail->d_dimensions_width }}</b>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Design Type:
                                        </div>
                                        <div class="col-md-7 value">
                                            {{ $record->order_detail->e_design_type }}
                                        </div>
                                    </div>

                                </div>

                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Dimensions Heigth:
                                        </div>
                                        <div class="col-md-7 value">
                                            {{ $record->order_detail->d_dimensions_height }}
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Turnaround:
                                        </div>
                                        <div class="col-md-7 value">
                                            <?php
                                            if ($record->order_detail->v_turnaround == '1') {
                                                $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$record->order_detail->v_turnaround]), 0, 1)) . '</span>';
                                            } else if ($record->order_detail->v_turnaround == '2') {
                                                $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$record->order_detail->v_turnaround]), 0, 2)) . '</span>';
                                            } else {
                                                $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$record->order_detail->v_turnaround]), 0, 2)) . '</span>';
                                            }
                                            ?>

                                            {!! $turnaround !!}
                                        </div>
                                    </div>

                                </div>

                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Important Note:
                                        </div>
                                        <div class="col-md-7 value">
                                            <?php
                                            $important_note = explode(',', str_replace("'", '', $record->order_detail->v_important_note));
                                            ?>
                                            @foreach($important_note as $index => $value)
                                            @if(isset($orderOptions['importantNote'][$value]))
                                            - {!! $orderOptions['importantNote'][$value].(($index + 1) ==
                                            count($important_note) ? '' : '<br>') !!}
                                            @endif
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Include the background colour?:
                                        </div>
                                        <div class="col-md-7 value">
                                            {{ $record->order_detail->e_include_background_color }}
                                        </div>
                                    </div>

                                </div>

                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Stitch:
                                        </div>
                                        <div class="col-md-7 value">
                                            <b>{{ isset($orderOptions['stitch'][$record->order_detail->v_stitch]) ? $orderOptions['stitch'][$record->order_detail->v_stitch] : ''}}</b>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Application:
                                        </div>
                                        <div class="col-md-7 value">
                                            <b>{{ isset($orderOptions['application'][$record->order_detail->v_application]) ? $orderOptions['application'][$record->order_detail->v_application] : ''}}</b>
                                        </div>
                                    </div>
                                </div>

                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Fabric:
                                        </div>
                                        <div class="col-md-7 value">
                                            {{ isset($orderOptions['fabric'][$record->order_detail->v_fabric]) ? $orderOptions['fabric'][$record->order_detail->v_fabric] : ''}}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Thread:
                                        </div>
                                        <div class="col-md-7 value">
                                            {{ isset($orderOptions['thread'][$record->order_detail->v_thread]) ? $orderOptions['thread'][$record->order_detail->v_thread] : ''}}
                                        </div>
                                    </div>
                                </div>

                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <div class="col-md-5 name">
                                            Applique:
                                        </div>
                                        <div class="col-md-7 value">
                                            {{ $record->order_detail->v_applique }}
                                        </div>
                                    </div>

                                </div>

                                <div class="row static-info">
                                    <div class="col-md-12">
                                        <div class="col-md-2 name">
                                            Comments:
                                        </div>
                                        <div class="col-md-10 value">
                                            <b>{!! $record->order_detail->t_comments !!}</b>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>


                <div class="row">
                    @if((($record->i_order_status_id == 6 || $record->i_order_status_id == 7 || $record->i_order_status_id
                    == 8) || $record->d_reopen_date !== null ))
                    <div class="col-md-12 col-sm-12">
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
                                        @if(isset($record->design_files->v_designer_file) &&
                                        Storage::disk('local')->exists($record->design_files->v_designer_file))

                                        <a href="{{ ADMIN_URL }}order/download/designer-file/{{ $record->design_files->id }}"
                                           download="{{ $record->design_files->v_designer_file_name }}">{{ $record->design_files->v_designer_file_name }}</a>

                                        @endif
                                    </div>
                                </div>
                                <div class="row static-info mb-20">
                                    <div class="col-md-3 name pr0">
                                        Sample Image:
                                    </div>
                                    <div class="col-md-5 value pl0">
                                        @if(isset($record->design_files->v_designer_sample_file) &&
                                        Storage::disk('local')->exists($record->design_files->v_designer_sample_file))
                                        <div style="display: inline;">
                                            @if(in_array(pathinfo($record->design_files->v_designer_sample_file,
                                            PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                            <a href="{{ ADMIN_URL }}view-image/{{ $record->design_files->v_designer_sample_file }}"
                                               class="fancybox-button" data-rel="fancybox-button"
                                               data-fancybox="image"><img class=""
                                                                       src="{{ ADMIN_URL }}view-image/{{ $record->design_files->v_designer_sample_file }}"
                                                                       style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                            @endif

                                            <a href="{{ ADMIN_URL }}order/download/sample-image/{{ $record->design_files->id }}"
                                               download="{{ $record->design_files->v_designer_sample_file_name }}">{{ $record->design_files->v_designer_sample_file_name }}</a>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                @if($record->i_order_status_id == 8)
                                <div class="row static-info mb-20">
                                    <div class="col-md-12 name pr0">
                                        <a class="btn btn-sm blue-madison margin-bottom-5 open-confirmation-popup" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Apploved/{{ $record->id }}" title="View"><i class="fa fa-check"></i> Approve Design </a> &nbsp;

                                        @if($record->e_upfront_payment == '0')
                                        <a class="btn btn-sm blue-madison  margin-bottom-5 open-confirmation-popup" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Apploved-Without-Payment/{{ $record->id }}" title="View"><i class="fa fa-check"></i> Approve And Allow Without Payment
                                        </a> &nbsp;
                                        @endif

                                        <a class="btn btn-sm btn-outline red margin-bottom-5 open-confirmation-popup" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Decline/{{ $record->id }}" title="View"><i class="fa fa-close"></i> Decline Design</a>
                                    </div>
                                </div>
                                @endif

                                @if(in_array($record->i_order_status_id, [6,7]) || (isset($record->past_design_files) &&
                                count($record->past_design_files) > 1))
                                <div class="row">
                                    <div class="col-md-12 name pr0">
                                        @if(in_array($record->i_order_status_id, [6,7]))
                                        <p class="label label-success"
                                           style="font-size: 14px; vertical-align: middle; padding: 4px 10px 5px 10px;">
                                            Design sent to customer</p> &nbsp;&nbsp;&nbsp;
                                        @endif

                                        @if(isset($record->past_design_files) && count($record->past_design_files) > 1)
                                        <a href="#past_designer_file_modal" data-toggle="modal"
                                           class="btn btn-sm blue-madison">Past Digitized Files</a>
                                        @endif
                                    </div>
                                </div>
                                @endif

                            </div>
                        </div>
                    </div>

                    @endif
                </div>

                <div class="row">                    
                    <div class="col-sm-12 col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption">Submit Queries</div>
                            </div>
                            <div class="portlet-body nopadding">

                                <div class="queries-list">
                                    <ul class="queries-list-container">
                                        @foreach($record->order_queries as $query)
                                        <li class="query-item">
                                            <div class="entete">                                                        
                                                <h3 class="no-margin" style="vertical-align: middle;">
                                                    {{ date('d-m-Y H:i A', strtotime($query->created_at)) }}
                                                </h3>

                                            </div>
                                            <div class="message">
                                                {!! nl2br($query->v_query) !!}
                                            </div>
                                        </li>
                                        @endforeach

                                    </ul>

                                    <div class="footer">
                                        <textarea placeholder="Type Query" id="message_text"></textarea>
                                        <button type="button" class="btn btn-sm blue-madison button-next" id="msg_send_btn">Submit</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    var attachmentFiles = [];
    $(document).ready(function () {
    @if (Session:: has('success-message'))
            toastr.success('{{ Session::get("success-message") }}', 'Success!');
    @endif

            $('.queries-list .queries-list-container').animate({ scrollTop: $('.queries-list .queries-list-container').prop("scrollHeight") }, 500);
    $('#msg_send_btn').click(function (e) {
    e.preventDefault();
    var message_text = $('#message_text').val();
    $('#msg_send_btn').attr('disabled', 'disabled');
    if ((message_text != '' && $.trim(message_text) !== '') || attachmentFiles.length > 0) {
    var postData = new FormData();
    postData.append("message_text", message_text);
    postData.append("order_id", '{{ $record->id }}');
    postData.append("page_type", 'Order');
    $.ajax({
    url: '{{ ADMIN_URL }}support-panel/submit-queries',
            data: postData,
            processData: false,
            contentType: false,
            type: "POST",
            success: function (data) {
            if (data == 'FALSE') {
            toastr.error('Please try again later.', 'Error!');
            } else {

            var html = '<li class="query-item"> \
                                            <div class="entete"> \
                                                <h3 class="no-margin">' + data.created_at + '</h3> \
                                            </div>\
                                            <div class="message">' + nl2br(data.v_query) + '</div> \
                                        </li>';
            $('.queries-list .queries-list-container').append(html);
            $('.queries-list .queries-list-container').animate({ scrollTop: $('.queries-list .queries-list-container').prop("scrollHeight") }, 500);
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
    $('.open-confirmation-popup').click(function () {
    var url = $(this).attr('data-href');
    bootbox.confirm('Are you sure you want to do this? ', function (confirmed) {
    if (confirmed) {
    window.location.href = url
    }
    });
    });
    });

</script>

@stop