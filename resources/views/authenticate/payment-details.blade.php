<?php

use Hashids\Hashids;

$hashids = new Hashids();
?>
@extends('layouts.main')
<script src="https://js.stripe.com/v3/"></script>

@section('content')
<style>
    #postal-code{
        color: #31325F !important;
        line-height: 30px ;
        font-weight: 400 ;
        font-family: 'Roboto' ;
        font-size: 14px !important;
    }  
    #add_card_stripe_frm .invalid {
        border-color: #eb1c26!important;
    } 
    #edit_card_stripe_frm .invalid {
        border-color: #eb1c26!important;
    } 
</style>
<!-- Content area -->
<div class="content my-account-page">
    <!-- Container -->
    <div class="container h-100">
        <div class="row">
            <div class="col-md-12">
                @include('partials.alert_messages')
            </div>
        </div>

        <div class="row no-gutters min-h100">
            @include('authenticate.sidebar')
            <div class="account-details payment-details col-md-8 col-lg-9">
                <div class="card">
                    <div class="card-header bg-primary text-white header-elements-inline">
                        <h3 class="card-title">Payment Details</h3>
                    </div>
                    <!-- Card detail -->
                    <div class="card-body card-detail">
                        <div class="row no-gutters order-count-div mx-0">
                            <div class="col-12">
                                <div class="card holder-box" id='ready-orders'>
                                    <div class="monthly-div-process">
                                        <h3>
                                            {{(auth()->guard('web')->user()->payment_duration == 'monthly') ? date("M-Y", strtotime("-1 months", strtotime(auth()->guard('web')->user()->next_payment_date))) : date("d M", strtotime("-1 week", strtotime(auth()->guard('web')->user()->next_payment_date))) . ' - ' . date("d M", strtotime(auth()->guard('web')->user()->next_payment_date))}} 
                                            @if($paymentReceived == '1')
                                            <span class="badge badge-red declined m-0">Declined</span>
                                            @endif
                                        </h3>
                                        <div class="total-order">
                                            <p class="payment_detail_total"><a href="#order_monthly_payment" data-toggle="modal" id="order_monthly_payment_popup">Total Orders : {{$totalOrders}}</a></p>
                                        </div>
                                        <div class="order-total">
                                            <p class="payment_detail_total">Total Amount : ${{$orderTotal}}</p>
                                        </div>
                                    </div>                                    
                                    <div class="payment-buy">
                                        @if($paymentReceived == '1')
                                            <a class="btn btn-primary float-right monthly_payment_failed" href="javascript:void(0);">Pay Now</a>
                                        @elseif($isPaymentAvailable == '1')
                                            <a class="btn btn-primary float-right ml-2 buy-now-btn monthly_payment_available" href="javascript:void(0);">Pay Now</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card table-last updated-order-tbl">
                            <div class="card-header">
                                <span><h5 class="card-title">Payment Invoice</h5>
                            </div>
                            <div class="updated-order-table scrollbar-inner">
                                <table class="table" id="monthly_payment_detail_datatable">
                                    <thead>
                                        <tr>
                                            <th class="order no-sort">INVOICE NO</th>
                                            <th class="order no-sort">INVOICE DATE</th>
                                            <th class="design-img no-sort">TYPE</th>
                                            <th class="name no-sort">PAYMENT DATE</th>
                                            <th class="statuss no-sort">AMOUNT</th>
                                            <th class="statuss no-sort">STATUS</th>
                                            <th class="action no-sort">INVOICE</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- End Card detail -->
                </div>

            </div>
        </div>
    </div>

</div>
@include('partials.monthly-order-list-modal')
<!-- End Content area -->
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/dashboard.js"></script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/orders.js"></script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/order-monthly-payment.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        var url = SITE_URL + 'order/payment-invoice-list-ajax';
        TableAjax.init(url);
    })
</script>
@stop
