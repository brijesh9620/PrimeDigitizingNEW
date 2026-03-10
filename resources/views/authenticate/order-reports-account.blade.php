@extends('layouts.main')
<script src="https://js.stripe.com/v3/"></script>

@section('content')

<!-- Content area -->
<div class="content placeorder-bg order-reports-account my-account-page">
    <!-- Container -->
    <div class="container h-100">
        <div class="row">
            <div class="col-md-12">
                @include('partials.alert_messages')
            </div>
        </div>

        <div class="row no-gutters min-h100">
            @include('authenticate.sidebar')
            
                <div class="account-details col-md-8 col-lg-9">
                    <!-- Account Content -->
                    <div class="card my-account-content">
                        <div class="card-header alpha-indigo text-white header-elements-inline">
                            <h3 class="card-title">Order reports</h3>
                        </div>
                        <form action="{{SITE_URL}}order-reports-account" id="orderReportFrm" method="post" target="_blank">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    
                                    <div class="form-group">
                                        <label class="col-form-label">Report from <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control required d_starts_date" placeholder="Start Date" id="d_starts_date" name="start_date" value="" autocomplete="off">
                                            <!-- <div class="input-group-append align-content-center">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M13.1667 2.49967H16.5C16.721 2.49967 16.933 2.58747 17.0892 2.74375C17.2455 2.90003 17.3333 3.11199 17.3333 3.33301V16.6663C17.3333 16.8874 17.2455 17.0993 17.0892 17.2556C16.933 17.4119 16.721 17.4997 16.5 17.4997H1.49999C1.27898 17.4997 1.06701 17.4119 0.910734 17.2556C0.754454 17.0993 0.666656 16.8874 0.666656 16.6663V3.33301C0.666656 3.11199 0.754454 2.90003 0.910734 2.74375C1.06701 2.58747 1.27898 2.49967 1.49999 2.49967H4.83332V0.833008H6.49999V2.49967H11.5V0.833008H13.1667V2.49967ZM11.5 4.16634H6.49999V5.83301H4.83332V4.16634H2.33332V7.49967H15.6667V4.16634H13.1667V5.83301H11.5V4.16634ZM15.6667 9.16634H2.33332V15.833H15.6667V9.16634Z" fill="#151515"/>
                                                </svg>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Report to <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control required d_end_date" placeholder="End Date" id="d_end_date" name="end_date" value="" autocomplete="off">
                                            <!-- <div class="input-group-append align-content-center">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M13.1667 2.49967H16.5C16.721 2.49967 16.933 2.58747 17.0892 2.74375C17.2455 2.90003 17.3333 3.11199 17.3333 3.33301V16.6663C17.3333 16.8874 17.2455 17.0993 17.0892 17.2556C16.933 17.4119 16.721 17.4997 16.5 17.4997H1.49999C1.27898 17.4997 1.06701 17.4119 0.910734 17.2556C0.754454 17.0993 0.666656 16.8874 0.666656 16.6663V3.33301C0.666656 3.11199 0.754454 2.90003 0.910734 2.74375C1.06701 2.58747 1.27898 2.49967 1.49999 2.49967H4.83332V0.833008H6.49999V2.49967H11.5V0.833008H13.1667V2.49967ZM11.5 4.16634H6.49999V5.83301H4.83332V4.16634H2.33332V7.49967H15.6667V4.16634H13.1667V5.83301H11.5V4.16634ZM15.6667 9.16634H2.33332V15.833H15.6667V9.16634Z" fill="#151515"/>
                                                </svg>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Order type <span class="text-danger">*</span></label>
                                <div class="form-check-div"> 
                                    <div class="form-check">
                                        <label class="form-check-label" for="order_type1" >
                                            <input type="checkbox" class="form-check-input-styled-primary required-report" id="order_type1" value="1" name="digitizing" groupid="order_type">
                                                Digitizing
                                        </label>
                                    </div>
                                    <div class="form-check" id="required-report">
                                        <label class="form-check-label" for="order_type2" >
                                            <input type="checkbox" class="form-check-input-styled-primary" id="order_type2" value="1" name="vector_art" groupid="order_type">
                                                Vector art
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group order-status-items">
                                <label class="col-form-label">Order status<span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="col-xl-8">
                                        <div class="form-check-div d-flex flex-wrap"> 
                                            <div class="form-check select-all w-100">
                                                <label class="form-check-label" for="order_status_select_all" >
                                                    <input type="checkbox" class="form-check-input-styled-primary" id="order_status_select_all" value="1" name="all" groupid="order_status">
                                                        All
                                                </label>
                                            </div>
                                            <!-- <div class="form-check clear-all w-100">
                                                <label class="form-check-label" for="order_status_clear_all" >
                                                    <input type="checkbox" class="form-check-input-styled-primary" id="order_status_clear_all" value="" name="" checked="">
                                                        All
                                                </label>
                                            </div> -->
                                            <div class="form-check">
                                                <label class="form-check-label" for="order_status1" >
                                                    <input type="checkbox" class="form-check-input-styled-primary order_status" id="order_status1" value="1" name="quote_requested" groupid="order_status">
                                                        Quote requested
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label" for="order_status2" >
                                                    <input type="checkbox" class="form-check-input-styled-primary order_status" id="order_status2" value="1" name="quote_received" groupid="order_status">
                                                        Quote received
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label" for="order_status3" >
                                                    <input type="checkbox" class="form-check-input-styled-primary order_status" id="order_status3" value="1" name="new_order" groupid="order_status">
                                                        New order
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label" for="order_status4" >
                                                    <input type="checkbox" class="form-check-input-styled-primary order_status" id="order_status4" value="1" name="order_cancelled" groupid="order_status">
                                                        Order canceled
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label" for="order_status5" >
                                                    <input type="checkbox" class="form-check-input-styled-primary order_status" id="order_status5" value="1" name="order_in_process" groupid="order_status">
                                                        Order in process
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label" for="order_status6" >
                                                    <input type="checkbox" class="form-check-input-styled-primary order_status" id="order_status6" value="1" name="ready" groupid="order_status">
                                                        Ready
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label" for="order_status7" >
                                                    <input type="checkbox" class="form-check-input-styled-primary order_status" id="order_status7" value="1" name="request_edit" groupid="order_status">
                                                        Request edit
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label" for="order_status8" >
                                                    <input type="checkbox" class="form-check-input-styled-primary order_status" id="order_status8" value="1" name="request_edit_cancelled" groupid="order_status">
                                                        Request edit canceled
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label" for="order_status9" >
                                                    <input type="checkbox" class="form-check-input-styled-primary order_status required-report" id="order_status9" value="1" name="paid" groupid="order_status">
                                                        Paid
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Report type <span class="text-danger">*</span></label>
                                <div class="form-check-div"> 
                                    <div class="form-check">
                                        <label class="form-check-label" for="report_type2" >
                                            <input type="checkbox" class="form-check-input-styled-primary required-report" id="report_type2" value="1" name="invoice_report" groupid="order_report_type">
                                                Invoice report
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 button-action">
                                <div class="form-group d-flex justify-content-start mb-0">
                                    <button type="submit" class="btn btn-primary legitRipple mr-2">Generate report</button>
                                    <!-- <button type="reset" class="btn btn-secondary legitRipple">Clear</button> -->
                                </div>
                            </div>
                        </div>
                        </form>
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
<script type="text/javascript">
    $(document).ready(function () {
        /*$("#d_starts_date").datepicker({
            format: 'dd-mm-yyyy',
            endDate: '+d',
            autoclose: true,
        });

        $("#d_end_date").datepicker({
            format: 'dd-mm-yyyy',
            endDate: '+d',
            autoclose: true,
        });*/

        $(".d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_end_date').datepicker('setStartDate', startDate);
            $('.d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_end_date').datepicker('setStartDate', null);
        });

        $(".d_end_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.d_starts_date').datepicker('setEndDate', endDate);
            $('.d_end_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_starts_date').datepicker('setEndDate', null);
        }).datepicker('setEndDate', new Date());

    });
    $(document).ready(function(){
        $(document).on('change','#order_status_select_all', function(){
            if($(this).prop('checked')) {
                $(".order_status").parent().addClass('checked');
            } else {
                $(".order_status").parent().removeClass('checked');
            }
        });

        $(document).on('change','.order_status', function(){ 
            var numberOfChecked = $(document).find('.order_status:checked').length;
            var numberOfCheckbox = $(document).find('.order_status').length;
            if(numberOfCheckbox == numberOfChecked) {
                $(document).find("#order_status_select_all").parent().addClass('checked');
            } else {
                $(document).find("#order_status_select_all").parent().removeClass('checked');
            }
        });
    });
</script>
@stop
