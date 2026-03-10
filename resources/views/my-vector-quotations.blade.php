@extends('layouts.default')

@section('css')
<link href="{{ SITE_URL }}front/css/sample-page.css" rel="stylesheet" />
@stop

@section('js')
<!-- <script src="{{ SITE_URL }}front/js/bootstrap-select.min.js"></script> -->
@stop

@section('content')

<div class="inner-content-section default-page my-orders padding-top-20">
    <div class="container">
        
        <div class="content-header">
            <div class="breadcrumb-div">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ SITE_URL }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ SITE_URL }}my-account">My Account</a></li>
                    <li class="breadcrumb-item active">Vector Art Quotations</li>
                </ol>
            </div>
            <div class="action-div">                
                <a href="{{ SITE_URL }}vector-art-place-order" class="custom-btn margin-right-10" title="Get A Quote"><span>&nbsp;&nbsp;Get A Quote</span></a>
            </div>
        </div>

        <div class="content-box">
            <h3>Vector Art Quotations</h3>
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

                @foreach($myQuotations as $val)
                    <div class="order-block">
                        <div class="order-header">
                            <a href="{{ SITE_URL }}vector-art-quotation/{{ $val->v_order_id }}" class="buy-btn">{{ $val->v_order_id }}</a>

                            <a href="{{ SITE_URL }}vector-art-quote/generate-as-order/{{ $val->v_order_id }}" class="order-btn pay-now float-right">Generate As Order</a>
                            <a href="{{ SITE_URL }}vector-art-quotation/edit/{{ $val->v_order_id }}" class="order-btn pay-now float-right"><i class="fa fa-pencil" aria-hidden="true"></i><span>&nbsp;&nbsp;Edit</span></a>

                            <a href="{{ SITE_URL }}vector-art-quotation/{{ $val->v_order_id }}" class="view-detail">View Details</a>
                        </div>
                        <div class="order-detail">
                            <div class="row four-column">
                                <div class="column">
                                    <div><strong>Design Name: </strong> {{ $val->order_detail->v_design_name }}</div>
                                </div>
                                <div class="column">
                                    <div><strong>PO Number: </strong>{{ $val->order_detail->v_po_number }}</div>
                                </div>
                                <div class="column">
                                        <div style="display: flex;">
                                            <span><strong>Turnaround: </strong></span>
                                            <span style="padding-left: 5px;">{{ isset($order_option['application'][$val->order_detail->v_application]) ? $order_option['application'][$val->order_detail->v_application] : ''}}</span>
                                        </div>
                                </div>
                                <div class="column">
                                    <div><strong>Turnaround:
                                        </strong>{{ $order_option['turnaround'][$val->order_detail->v_turnaround] }}</div>
                                </div>
                            </div>
                            <div class="row three-column">
                                <div class="column">
                                    <div><strong>Your Design: </strong>
                                        <?php 
                                    
                                            $designs = [];
                                            if($val->order_detail->v_design !== null && $val->order_detail->v_design != '') {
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
                            </div>
                        </div>
                        <div class="order-footer">
                            <div class="order-date"><span class="_38bdEf">Ordered On </span>{{ date('m-d-Y', strtotime($val->created_at)) }}</div>
                                
                            <div class="order-total">
                                @if($val->d_additional_cost !== null) 
                                <span class="_38bdEf"><span class="_38bdEf">Order Price </span> 
                                <span class="_37pJH1">${{ number_format($val->d_total_price, 2, '.', ',') }}</span>
                                <span class="_38bdEf">+</span>
                                
                                <span class="_38bdEf"><span class="_38bdEf">Additional Cost </span> 
                                <span class="_37pJH1">${{ number_format($val->d_additional_cost, 2, '.', ',') }}</span>
                                <span class="_38bdEf">&nbsp; = &nbsp;</span>
                            @endif
                            <span class="_38bdEf"><span class="_38bdEf">Total Order Price </span> 
                            <span class="_37pJH1">${{ number_format(($val->d_total_price + $val->d_additional_cost), 2, '.', ',') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
                @if(count($myQuotations) == 0)
                    <div class="no-order">
                        You have not placed any Quotation, if you want to place Quotation then <a href="{{ SITE_URL }}vector-art-get-a-quote">click here</a>.
                    </div>
                @endif
            </div>

        </div>
    </div>

</div>

<script>

</script>

@stop