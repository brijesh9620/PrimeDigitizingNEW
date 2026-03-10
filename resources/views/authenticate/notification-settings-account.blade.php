@extends('layouts.main')
<script src="https://js.stripe.com/v3/"></script>

@section('content')
<!-- Content area -->
<div class="content placeorder-bg notification-settings-account my-account-page">
    <!-- Container -->
    <div class="container h-100">
        <div class="row">
            <div class="col-md-12">
            
            </div>
        </div>

        <div class="row no-gutters min-h100">
            @include('authenticate.sidebar')
            <div class="account-details col-md-8 col-lg-9">
                <!-- Account Content -->
                <div class="card my-account-content">
                    <div class="card-header alpha-indigo text-white header-elements-inline">
                        <h3 class="card-title">Notification settings</h3>
                    </div>
                    <div class="card-body">
                        <div class="switch-items">
                            <h6>Send me email when order status change to</h6>
                            <div class="row">
                                <div class="col-12 col-sm-8 col-lg-6 col-xl-5">
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">In process</label>
                                        <button id="notification" type="button" class="btn btn-switch {{(!empty($record) && $record->is_email_inprocess_active == 1) ? "active" : "" }}" data-toggle="button" aria-pressed="{{(!empty($record) && $record->is_email_ready_active == 1) ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_email_inprocess_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Ready</label>
                                        <button id="notification" type="button" class="btn btn-switch {{(!empty($record) && $record->is_email_ready_active == 1) ? "active" : "" }}" data-toggle="button" aria-pressed="{{(!empty($record) && $record->is_email_ready_active == 1) ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_email_ready_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Paid</label>
                                        <button id="notification" type="button" class="btn btn-switch {{(!empty($record) && $record->is_email_paid_active == 1) ? "active" : "" }}" data-toggle="button" aria-pressed="{{(!empty($record) && $record->is_email_paid_active == 1) ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_email_paid_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Canceled</label>
                                        <button id="notification" type="button" class="btn btn-switch {{(!empty($record) && $record->is_email_cancelled_active == 1) ? "active" : "" }}" data-toggle="button" aria-pressed="{{(!empty($record) && $record->is_email_cancelled_active == 1) ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_email_cancelled_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Quotes recieved</label>
                                        <button id="notification" type="button" class="btn btn-switch {{(!empty($record) && $record->is_email_quote_recieved_active) == 1 ? "active" : "" }}" data-toggle="button" aria-pressed="{{(!empty($record) && $record->is_email_quote_recieved_active) == 1 ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_email_quote_recieved_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Edit request canceled</label>
                                        <button id="notification" type="button" class="btn btn-switch {{(!empty($record) && $record->is_email_edit_request_cancelled_active == 1) ? "active" : "" }}" data-toggle="button" aria-pressed="{{(!empty($record) && $record->is_email_edit_request_cancelled_active == 1) ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_email_edit_request_cancelled_active"><span class="switch"></span></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="switch-items">
                            <h6>Send me SMS when order status change to</h6>
                            <div class="row">
                                <div class="col-12 col-sm-8 col-lg-6 col-xl-5">
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">In process</label>
                                        <button id="notification" type="button" class="btn btn-switch {{$record->is_sms_inprocess_active == 1 ? "active" : "" }}" data-toggle="button" aria-pressed="{{$record->is_sms_inprocess_active == 1 ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_sms_inprocess_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Ready</label>
                                        <button id="notification" type="button" class="btn btn-switch {{$record->is_sms_ready_active == 1 ? "active" : "" }}" data-toggle="button" aria-pressed="{{$record->is_sms_ready_active == 1 ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_sms_ready_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Paid</label>
                                        <button id="notification" type="button" class="btn btn-switch {{$record->is_sms_paid_active == 1 ? "active" : "" }}" data-toggle="button" aria-pressed="{{$record->is_sms_paid_active == 1 ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_sms_paid_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Canceled</label>
                                        <button id="notification" type="button" class="btn btn-switch {{$record->is_sms_cancelled_active == 1 ? "active" : "" }}" data-toggle="button" aria-pressed="{{$record->is_sms_cancelled_active == 1 ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_sms_cancelled_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Quotes received</label>
                                        <button id="notification" type="button" class="btn btn-switch {{$record->is_sms_quote_recieved_active == 1 ? "active" : "" }}" data-toggle="button" aria-pressed="{{$record->is_sms_quote_recieved_active == 1 ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_sms_quote_recieved_active"><span class="switch"></span></button>
                                    </div>
                                    <div class="form-group d-flex flex-wrap">
                                        <label class="col-form-label d-inline-block pb-0 mr-auto">Edit request canceled</label>
                                        <button id="notification" type="button" class="btn btn-switch {{$record->is_sms_edit_request_cancelled_active == 1 ? "active" : "" }}" data-toggle="button" aria-pressed="{{$record->is_sms_edit_request_cancelled_active == 1 ? "true" : "false" }}" autocomplete="off" data-href="notification-settings-account/is_sms_edit_request_cancelled_active	"><span class="switch"></span></button>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
                <!-- End Account Content -->
            </div>
        </div>
    </div>
    <!-- End Container -->
</div>
<!-- End Content area -->

<?php
/*if (env('PAYMENT_MODE') == 'sandbox') {
    $secretKey = getStripeKey(env('PAYMENT_MODE'),'public');
} else {
    $secretKey = getStripeKey(env('PAYMENT_MODE'),'public');
}*/
$secretKey = getStripeKey('public');
$session = 'FALSE';
if (Session::has('order_place_success') || Session::has('order_place_error')):
    $session = 'TRUE';
endif;
?>
<script>
   
    $(document).ready(function () {
        $('.status_success_message').hide();
        $(document).on('click', '#notification', function (e) {
            e.preventDefault();
            var url = $(this).attr('data-href');
            var aria_pressed= $(this).attr('aria-pressed');
            $.ajax({
                type: "post",
                url: url,
                data: { aria_pressed: aria_pressed},
                success: function (data) {
                    if($.trim(data) == "True"){
                        //$('.status_error_message').hide();
                        //$('.status_success_message').show();
                        /*new Noty({
                            text: 'Status successfully changed.',
                            type: 'success',
                            timeout: 5000
                        }).show();*/
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        setTimeout(function () {
                            $(".status_success_message").fadeOut(2000);
                        }, 4000);
                    }
                    else{
                        //$('.status_success_message').hide();
                        //$('.status_error_message').show();
                        new Noty({
                            text: 'Something went wrong, Please check again.',
                            type: 'error',
                            timeout: 5000
                        }).show();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        setTimeout(function () {
                            $(".status_error_message").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        });
    });
</script>
@stop
