<div class="row" id="place-order-page">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing placeorder-bg">
        <div class="education layout-spacing customer-notification-settings">
            <div class="widget-content widget-content-area">
                <h3 class="order_title">Add Customer Payment</h3>
                <form  action="{{ action('Admin\OrderTransactionsController@addPayment') }}" class="form-horizontal" id="paymentFrm" method="POST" enctype="multipart/form-data" onsubmit="return false;">
                    <div class="row">
                        <div class="col-6">
                            <input type="hidden" class="form-control" name="customer_id" value="{{$id}}" />

                            <div class="form-group monthly_order hide">
                                <label for="inputAddress" class="control-label">Orders <span class="text-danger"> *</span></label>
                                <select class="form-control selectpicker required" name="order_id[]" id="order_id" placeholder="Orders" multiple="multiple" data-live-search="true" data-selected-text-format="count > 5" data-actions-box="true">

                                </select>
                                @if ($errors->has('order_id'))
                                <span class="help-block help-block-error">{{ $errors->first('order_id') }}</span>
                                @endif
                            </div>

                            <div class="form-group single_order">
                                <label for="inputAddress" class="control-label">Orders <span class="text-danger"> *</span></label>
                                <select class="form-control selectpicker required" name="order_id[]" id="single_order_id" placeholder="Orders" data-live-search="true">

                                </select>
                                @if ($errors->has('order_id'))
                                <span class="help-block help-block-error">{{ $errors->first('order_id') }}</span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="inputAddress" class="control-label "> Payment ID </label>
                                <input type="text" class="form-control form-control-sm input-icon" name="payment_id" placeholder="Payment ID" id="payment_id"/>
                                @if ($errors->has('payment_id'))
                                <span class="help-block help-block-error" >{{ $errors->first('payment_id') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress" class="control-label "> Payment transaction ID </label>
                                <input type="text" class="form-control form-control-sm input-icon" name="transaction_id" placeholder="Payment transaction ID " id="transaction_id"/>
                                @if ($errors->has('transaction_id'))
                                <span class="help-block help-block-error" >{{ $errors->first('transaction_id') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress" class="control-label "> Payment Source <span class="text-danger"> *</span></label>
                                <select class="form-control selectpicker required" name="payment_source" id="payment_source">
                                    <option value="" disabled="">Select payment source</option>
                                    <option value="stripe">Stripe</option>
                                    <option value="paypal">Paypal</option>
                                    <option value="cash">Cash</option>
                                    <option value="other">Other</option>
                                </select>
                                @if ($errors->has('payment_source'))
                                <span class="help-block help-block-error" >{{ $errors->first('payment_source') }}</span>
                                @endif 
                            </div>

                            <div class="form-group hide">
                                <label for="inputAddress" class="control-label "> Other Source <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control form-control-sm input-icon" name="other_source" placeholder="Other Source " id="other_source" />
                                @if ($errors->has('other_source'))
                                <span class="help-block help-block-error" >{{ $errors->first('other_source') }}</span>
                                @endif 
                            </div>
                        </div>
                        <div class="col-6">

                            <div class="form-group">
                                <label for="inputAddress" class="control-label "> Amount <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control form-control-sm input-icon required" name="amount" placeholder="Amount " id="amount" />
                                @if ($errors->has('amount'))
                                <span class="help-block help-block-error" >{{ $errors->first('amount') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress" class="control-label "> Payment Date <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control form-control-sm input-icon required" name="payment_date" placeholder="Payment date " id="payment_date"/>
                                @if ($errors->has('payment_date'))
                                <span class="help-block help-block-error" >{{ $errors->first('payment_date') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress" class="control-label "> Payment Status <span class="text-danger"> *</span></label>
                                <select class="form-control selectpicker required" name="payment_status" id="payment_status">
                                    <option value="Approved">Approved</option>
                                    <option value="Failed">Declined</option>
                                </select>
                                @if ($errors->has('payment_status'))
                                <span class="help-block help-block-error" >{{ $errors->first('payment_status') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress" class="control-label "> Discount amount </label>
                                <input type="text" class="form-control form-control-sm input-icon" name="discount_amount" placeholder="Discount amount " id="discount_amount" value="0" />
                                @if ($errors->has('discount_amount'))
                                <span class="help-block help-block-error" >{{ $errors->first('discount_amount') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress" class="control-label "> Additional amount </label>
                                <input type="text" class="form-control form-control-sm input-icon" name="additional_amount" placeholder="Additional amount " id="additional_amount" value="0" />
                                @if ($errors->has('additional_amount'))
                                <span class="help-block help-block-error" >{{ $errors->first('additional_amount') }}</span>
                                @endif 
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="col-md-offset-2 col-md-9">
                                <input type="submit" class="btn btn-primary button-next" id="payment_frm" name="payment" value="Payment">
                                <button  type="button" class="btn btn-outline-danger button-previous" id="reset_payment_form">Cancel </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {

        $("#payment_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
            endDate: new Date(),
        }).datepicker("setDate", new Date());

        // $('#customer_id').select2({
        //     placeholder: 'Select a Customer',
        //     ajax: {
        //         url: ADMIN_URL + 'payments/find-customer',
        //         dataType: 'json',
        //         delay: 250,
        //         processResults: function (data) {
        //             //console.log(data);
        //             return {
        //                 results: data
        //             };
        //         },
        //         cache: true
        //     }
        // });

        // var customer = '{{$id}}';
        // if (customer != '') {
        //     $.ajax({
        //         enctype: 'multipart/form-data',
        //         url: ADMIN_URL + 'payments/get-customer/' + customer,
        //         processData: false,
        //         contentType: false,
        //         cache: false,
        //         timeout: 600000,
        //         success: function (data) {
        //             if (data) {
        //                 data = JSON.parse(data);
        //                 $('#customer_id').select2('destroy').empty().select2({data: [data]});
        //                 setTimeout(function () {
        //                     $("#customer_id").trigger('change');
        //                 }, 1000);
        //             } else {
        //                 toastr.error('Please try again later.', 'Error!');
        //             }
        //         },
        //         error: function (e) {
        //             toastr.error('Please try again later.', 'Error!');
        //         }
        //     });
        // }
        // $(document).on('change', '#customer_id', function () {
        //     var customer_id = $(this).val();
        //     $.ajax({
        //         type: 'GET',
        //         url: ADMIN_URL + 'payments/customer-order/' + customer_id,
        //         success: function (data) {
        //             if (data == 'NO_ORDERS') {
        //                 toastr.error('No orders found.', 'Error!');
        //             } else if (data == 'FALSE') {
        //                 toastr.error('Please try again later.', 'Error!');
        //             } else {

        //                 if (data.monthly_allow == '1') {
        //                     $("#order_id").html(data.html);
        //                     var select_items = JSON.parse(data.select_value);
        //                     $('#order_id').selectpicker('val', select_items);
        //                     $('#order_id').selectpicker('refresh');
        //                     $('.single_order').addClass('hide');
        //                     $('.monthly_order').removeClass('hide');
        //                     $('#single_order_id').removeClass('required');
        //                     $('#order_id').addClass('required');
        //                 } else {
        //                     $("#single_order_id").html(data.html);
        //                     $('#single_order_id').selectpicker('val', data.html);
        //                     $('#single_order_id').selectpicker('refresh');
        //                     $('.single_order').removeClass('hide');
        //                     $('.monthly_order').addClass('hide');
        //                     $('#single_order_id').addClass('required');
        //                     $('#order_id').removeClass('required');
        //                 }
        //             }
        //         }
        //     });
        // });

        /*$(document).on('change', '#order_id', function() {
         var all = $("#order_id :selected").map(function () {
         return this.value;
         }).get();
         var order_id = all[all.length - 1];
         
         $.ajax({
         type:'GET',
         url:ADMIN_URL+'payments/customer-order-price/'+order_id,
         success:function(data) {
         if(data == 'FALSE') {
         toastr.error('Please try again later.', 'Error!');
         } else {
         var total = 0;
         total = parseInt($("#amount").val()) + parseInt(data);
         $("#amount").val(total);
         }
         }
         });
         });*/

        $(document).on("click", "#reset_payment_form", function () {
            $(document).find('.selectpicker').selectpicker('refresh');
            $(document).find('.required').removeAttr('style');
            $(document).find('.help-block').remove();
            $(document).find('#paymentFrm .form-group').removeClass('has-error');
            $(document).find('.duplicate-error').hide();
            $(document).find('.duplicate_name_error').hide();
            $('#paymentFrm').trigger("reset");
        });
        $(document).on('change', '#payment_source', function () {
            var value = $(this).val();
            if (value == "other") {
                $("#other_source").closest('.form-group').removeClass('hide');
                $("#other_source").addClass('required');
            } else {
                $("#other_source").closest('.form-group').addClass('hide');
                $("#other_source").removeClass('required');
            }
        });

        $(document).on("click", "#payment_frm", function (event) {
            event.preventDefault();
            if (form_valid('#paymentFrm')) {
                $(this).attr('disabled', 'disabled');
                var url = $("#paymentFrm").attr('action');
                var formData = new FormData($('#paymentFrm')[0]);
                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    timeout: 600000,
                    success: function (data) {
                        if ($.trim(data) == "TRUE") {
                            $('#payment_frm').removeAttr('disabled');
                            toastr.success('Payment created', 'Success!');
                            setTimeout(function () {
                                window.location.href = ADMIN_URL + 'payments';
                            }, 1000);
                        } else {
                            $('#payment_frm').removeAttr('disabled');
                            toastr.error('Something went wrong. Try again.', 'Error!');
                        }

                    },
                    error: function (e) {
                        $('#payment_frm').removeAttr('disabled');
                        toastr.error('Something went wrong. Try again.', 'Error!');
                    }
                });
            }
        });
    });

    $(document).ready(function () {
        var customer_id = '{{$id}}';
        $.ajax({
            type: 'GET',
            url: ADMIN_URL + 'payments/customer-order/' + customer_id,
            success: function (data) {
                if ($.trim(data) == 'NO_ORDERS') {
                    toastr.error('No orders found.', 'Error!');
                } else if ($.trim(data) == 'FALSE') {
                    toastr.error('Please try again later.', 'Error!');
                } else {

                    if (data.monthly_allow == '1') {
                        $("#order_id").html(data.html);
                        var select_items = JSON.parse(data.select_value);
                        $('#order_id').selectpicker('val', select_items);
                        $('#order_id').selectpicker('refresh');
                        $('.single_order').addClass('hide');
                        $('.monthly_order').removeClass('hide');
                        $('#single_order_id').removeClass('required');
                        $('#order_id').addClass('required');
                    } else {
                        $("#single_order_id").html(data.html);
                        $('#single_order_id').selectpicker('val', data.html);
                        $('#single_order_id').selectpicker('refresh');
                        $('.single_order').removeClass('hide');
                        $('.monthly_order').addClass('hide');
                        $('#single_order_id').addClass('required');
                        $('#order_id').removeClass('required');
                    }
                }
            }
        });
    });
</script>
{{-- @stop --}}