@extends('layouts.default')

@section('css')
<link href="{{ SITE_URL }}front/css/sample-page.css" rel="stylesheet" />
<link rel="stylesheet" href="{{ SITE_URL }}front/css/jquery.modal.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paymentfont/1.1.2/css/paymentfont.min.css" />
<link rel="stylesheet" href="{{SITE_URL}}front/css/jquery-confirm.min.css">
@stop

@section('js')
<script src="{{ SITE_URL }}front/js/jquery.modal.min.js"></script>
<script src="{{ SITE_URL }}front/js/jquery-confirm.min.js"></script>
<script src="https://js.stripe.com/v3/"></script>
@stop

@section('content')

<div class="inner-content-section default-page my-orders padding-top-20">
    <div class="container">

        <div class="content-header">
            <div class="breadcrumb-div">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ SITE_URL }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ SITE_URL }}my-account">My Account</a></li>
                    <li class="breadcrumb-item active">My Vector Art Orders</li>
                </ol>
            </div>
            <div class="action-div">
                <a href="{{ SITE_URL }}vector-art-quotations" class="custom-btn margin-right-10" title="View Quotations"><span>&nbsp;&nbsp;View Quotations</span></a>
                <a href="{{ SITE_URL }}vector-art-place-order" class="custom-btn margin-right-10" title="Get A Quote"><span>&nbsp;&nbsp;Get A Quote</span></a>
            </div>
        </div>

        <div class="content-box place-order-frm" style="margin-bottom: 30px;">
            <h4>Filter</h4>
            <div class="place-order-page order-filter-div">
                <form action="{{SITE_URL}}vector-art-orders" method="GET">
                    <div class="contact-right">
                        <div class="row-form">
                            <div class="form-col" >
                                <select name="order_type" >
                                    <option value="">--Select--</option>
                                    <option value="current" {{ (isset($data['order_type']) && $data['order_type'] == 'current') ? ' selected=""' : '' }}>Current Order</option>
                                    <option value="past" {{ (isset($data['order_type']) && $data['order_type'] == 'past') ? ' selected=""' : '' }}>Past Order</option>
                                </select>
                            </div>
                            {{--  <div class="form-col">
                                <select name="e_design_type">
                                    <option value="">--Select Design Type--</option>
                                    <option value="Simple" {{ (isset($data['e_design_type']) && $data['e_design_type'] == 'Simple') ? ' selected=""' : '' }}>Simple</option>
                            <option value="Complex" {{ (isset($data['e_design_type']) && $data['e_design_type'] == 'Complex') ? ' selected=""' : '' }}>Complex</option>
                            </select>
                        </div>  --}}
                        <div class="form-col">
                            <select name="v_application">
                                <option value="">--Select Application--</option>
                                @foreach($enableApplicationId as $val)
                                <option value="{{ $val }}" {{ (isset($data['v_application']) && $data['v_application'] == $val) ? ' selected=""' : '' }}>{{ $order_option['application'][$val] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-col last_div">
                            <select name="order_status">
                                <option value="">--Select Process Status--</option>
                                <option value="new" {{ (isset($data['order_status']) && $data['order_status'] == 'new') ? ' selected=""' : '' }}>New</option>
                                <option value="in-process" {{ (isset($data['order_status']) && $data['order_status'] == 'in-process') ? ' selected=""' : '' }}>In-process</option>
                                <option value="ready" {{ (isset($data['order_status']) && $data['order_status'] == 'ready') ? ' selected=""' : '' }}>Ready</option>
                            </select>
                        </div>

                    </div>
                    <div>
                        <input type="submit" name="submit" value="Search" />
                        <a href="{{ SITE_URL }}vector-art-orders/" class="buy-btn">Reset</a>
                    </div>
            </div>
            </form>
        </div>
    </div>

    <div class="content-box">
        <h3>My Vector Art Orders</h3>
        <div class="gallery-section">
            @if(Session::has('order_general_error'))
            <div class="Metronic-alerts alert alert-danger fade in" style="margin-bottom: 40px;">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                <i class="fa-lg fa fa-close"></i>
                <span class="message">{!!Session::get('order_general_error')!!}</span>
            </div>
            @endif

            @if(Session::has('order_payment_success'))
            <div class="Metronic-alerts alert alert-success fade in" style="margin-bottom: 40px;">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                <i class="fa-lg fa fa-check"></i>
                <span class="message">{!!Session::get('order_payment_success')!!}</span>
            </div>
            @endif

            @foreach($myOrders as $val)
            <div class="order-block">
                <div class="order-header">
                    <a href="{{ SITE_URL }}vector-art-order/{{ $val->v_order_id }}" class="buy-btn">{{ $val->v_order_id }}</a>

                    <span style="margin-left: 10px"><b>Ordered On: </b>{{ date('m-d-Y', strtotime($val->created_at)) }}</span>

                    <?php
                    $needToPay = $val->d_total_price + $val->d_additional_cost - ($val->d_discount_amount !== null ? $val->d_discount_amount : 0);
                    $paidAmount = $val->getPaidAmount();
                    ?>

                    @if((($val->i_order_status_id == '6' && $val->e_allow_without_payment == '0') || $val->e_upfront_payment == '1') && $paidAmount < $needToPay)
                    <a href="{{ SITE_URL.'vector-art-order/payment-method/'. $val->v_order_id }}" rel="modal:open" class="order-btn pay-now float-right">Pay Now ${{ number_format(($needToPay - $paidAmount), 2, '.', ',') }} </a>
                    @endif

                    @if($val->i_order_status_id == '7' || $val->i_order_status_id == '6')
                    <a href="javascript: void(0);" data-href="{{ SITE_URL }}vector-art-order/reopen-order/{{ $val->v_order_id }}" class="buy-btn pay-now float-right open-confirmation-popup" style="padding: 10px 15px; margin-left: 20px;"><i class="fa fa-refresh" aria-hidden="true"></i><span>&nbsp;&nbsp; Reopen Order</span></a>
                    @endif


                    @if($val->i_designer_id === null && $val->d_reopen_date === null)
                    <a href="{{ SITE_URL }}vector-art-order/edit/{{ $val->v_order_id }}" class="order-btn pay-now float-right"><i class="fa fa-pencil" aria-hidden="true"></i><span>&nbsp;&nbsp;Edit Order details</span></a>
                    @endif

                    @if($val->i_order_status_id == '1')
                    <span class="order-status label-info">Ordered</span>

                    @elseif(in_array($val->i_order_status_id, [2,3,4,5,8]))
                    <span class="order-status label-info">In-Process</span>

                    @elseif($val->i_order_status_id == '6')
                    <span class="order-status label-success">Ready</span>

                    @elseif($val->i_order_status_id == '7')
                    <span class="order-status label-success">Paid</span>

                    @endif

                    <a href="{{ SITE_URL }}vector-art-order/{{ $val->v_order_id }}" class="view-detail">View Order Details</a>
                </div>
                <div class="order-detail">
                    <div class="row three-column">
                        <div class="column">
                            <div><strong>Design Name: </strong> {{ $val->order_detail->v_design_name }}</div>
                        </div>
                        <div class="column">
                            <div><strong>PO Number: </strong>{{ $val->order_detail->v_po_number }}</div>
                        </div>
                        <div class="column">
                            <div>
                                <strong>Turnaround: </strong>
                                <?php
                                if ($val->order_detail->v_turnaround == '1') {
                                    $turnaround = '<span class="badge outline-badge-rush">' . $order_option['turnaround'][$val->order_detail->v_turnaround] . '</span>';
                                } else if ($val->order_detail->v_turnaround == '2') {
                                    $turnaround = '<span class="badge outline-badge-nextday">' . $order_option['turnaround'][$val->order_detail->v_turnaround] . '</span>';
                                } else {
                                    $turnaround = '<span class="badge outline-badge-twodays">' . $order_option['turnaround'][$val->order_detail->v_turnaround] . '</span>';
                                }
                                ?>

                                {!! $turnaround !!}</div>
                        </div>
                    </div>
                    <div class="row three-column">
                        <div class="column">
                            <div><strong>Your Design: </strong>
                                <?php
                                $designs = [];
                                if ($val->order_detail->v_design !== null && $val->order_detail->v_design != '') {
                                    $designs = json_decode($val->order_detail->v_design);
                                }
                                ?>
                                @foreach($designs as $index => $design)
                                @if(file_exists(CUSTOMER_DESIGNS_PATH.$design))
                                <div class="margin-top-5">
                                    @if(in_array(pathinfo($design, PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                    <a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" data-fancybox="image" style="vertical-align: middle; display: inline-block;">
                                        <img class="" src="{{  SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" style="width: 80px; margin-right: 5px;margin-bottom: 5px;"/>
                                    </a>
                                    @endif
                                    <a href="{{ SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" download="{{ $design }}">{{ $design }}</a>
                                </div>
                                @endif
                                @endforeach</div>
                        </div>

                        @if((($val->i_order_status_id == '7' || $val->i_order_status_id == '6') || $val->d_reopen_date !== null) && isset($val->design_files->v_designer_sample_file) && Storage::exists($val->design_files->v_designer_sample_file) )
                        <div class="column">
                            <div class="title"><strong>Designer Sample Image: </strong></div>
                            <div class="field-value">
                                <a href="{{ SITE_URL.'view-image/'.$val->design_files->v_designer_sample_file }}" data-fancybox="image">
                                    <img src="{{ SITE_URL.'view-image/'.$val->design_files->v_designer_sample_file }}" style="width: 80px;">
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="order-footer" style="padding: 0px">
                    @if((($val->i_order_status_id == '7' || $val->i_order_status_id == '6') || $val->d_reopen_date !== null) &&
                    (isset($val->design_files->v_designer_sample_file) && Storage::exists($val->design_files->v_designer_sample_file)))
<?php
$allowDownload = false;
if ($val->d_reopen_date !== null && $paidAmount > 0) {
    $allowDownload = true;
}
?>
                    @if(($val->i_order_status_id == '7' ) || ($val->i_order_status_id == '6' && $val->e_allow_without_payment == '1') || ($allowDownload))
                    <div style="display: inline-block; float: right; vertical-align: middle; padding: 6px;">
                        <a href="{{ SITE_URL }}vector-art-order/download-design/{{ $val->v_order_id }}" class="order-btn pay-now float-right"><i class="fa fa-download" aria-hidden="true"></i><span>&nbsp;&nbsp;Download</span></a>
                    </div>
                    @endif
                    @endif

                    <div class="order-total" style="padding: 15px;">
                        @if($val->d_additional_cost !== null || $val->d_discount_amount !== null)                                
                        <span class="_38bdEf"><span class="_38bdEf">Sub Total </span>
                            <span class="_37pJH1">${{ number_format($val->d_total_price, 2, '.', ',') }}</span></span>
                        @endif     

                        @if($val->d_additional_cost !== null)
                        <span class="_38bdEf">+</span>
                        <span class="_38bdEf">
                            <span class="_38bdEf">Additional Cost </span>
                            <span class="_37pJH1">${{ number_format($val->d_additional_cost, 2, '.', ',') }}</span>
                            <span class="_38bdEf">&nbsp; = &nbsp;</span>
                        </span>
                        @endif

                        @if($val->d_discount_amount !== null)
                        <span class="_38bdEf">-</span>
                        <span class="_38bdEf">
                            <span class="_38bdEf">Promocode </span>
                            <span class="_37pJH1">${{ number_format($val->d_discount_amount, 2, '.', ',') }}</span>
                            <span class="_38bdEf">&nbsp; = &nbsp;</span>
                        </span>
                        @endif

                        <span class="_38bdEf">
                            <span class="_38bdEf">Total Order Price </span>
                            <span class="_37pJH1">${{ number_format(($val->d_total_price + $val->d_additional_cost -  ($val->d_discount_amount !== null ? $val->d_discount_amount : 0)), 2, '.', ',') }}</span>
                        </span>
                    </div>
                </div>

            </div>
            @endforeach

            @if(count($myOrders) == 0)
            <div class="no-order">
                You have not placed any orders, if you want to place order then <a href="{{ SITE_URL }}vector-art-place-order">click here</a>.
            </div>
            @endif
        </div>

    </div>
</div>

</div>

<script>
$(document).ready(function () {
    $.modal.defaults = {
        showClose: true,
        modalClass: "modal",
        showSpinner: true,
        escapeClose: false,
        clickClose: false,
        blockerClass: "jquery-modal ",
        spinnerHtml: '<div class="rect1"></div><div class="rect2"></div><div class="rect3"></div><div class="rect4"></div>',
        showSpinner: true,
    };

    $('.open-confirmation-popup').click(function () {
        var url = $(this).attr('data-href');
        $.confirm({
            title: 'Confirm!',
            content: 'Are you sure you want to do this?',
            buttons: {
                confirm: function () {
                    window.location.href = url;
                },
                cancel: function () {
                    console.log('Cancel!')
                }
            }
        });
    });

});
</script>

@stop
