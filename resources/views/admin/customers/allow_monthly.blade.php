<div class="modal fade" id="allow_monthly_payment_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content modal-content-allow-monthly-payment">
            <div class="modal-header">
                <h5 class="modal-title status-title" >Auto payment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <form role="form" method="post" id="frmMonthlyPayment" name="frmMonthlyPayment" onsubmit="return false;">
                <div class="modal-body">
                    <input type="hidden" class="form-control input-icon" name="customer_id"  id="auto_customer_id" value=""/>
                    <input type="hidden" class="form-control input-icon" id="reload" value="false"/>
                    <div class="form-group">
                        <label>Duration <span class="text-danger"> *</span></label>
                        <select class="form-control selectpicker required" name="payment_duration" id="payment_duration">
                            <option value="">Select duration</option>
                            <option value="monthly">Monthly</option>
                            <option value="weekly">Weekly</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inputState">Add old orders to next billing?</label>
                        <div class="form-group">
                            <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                <input type="checkbox" name="is_active_billing" class="customer_sew_out switch" id="is_active_billing" checked="checked">
                                    <span class="slider"></span>
                            </label>
                        </div>
                        @if ($errors->has('is_active'))
                        <span class="help-block help-block-error" >{{ $errors->first('is_active') }}</span>
                        @endif  
                    </div>

                    <div class="form-group" id="order_id_selection">
                        <label>Order Ids</label>
                        <select class="form-control selectpicker required" name="billing_order_id[]" id="billing_order_id" multiple="multiple" data-live-search="true" data-selected-text-format="count > 3" data-actions-box="true">

                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary allow_payment"><span class="allow-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Allow</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        $(document).on('click', '#allow-monthly-payment', function (e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            // console.log(id);
            if ($(this).hasClass('switch')) {
                if ($(this).prop('checked')) {
                    $('.allow-loader').addClass('hide');
                    $(this).removeAttr('disabled');
                    $(document).find('#auto_customer_id').val(id);
                    $(document).find('#allow_monthly_payment_modal').modal('toggle');
                    $(document).find('#reload').val(false);
                } else {
                    cancel_payment(id, false);
                }
            } else {
                $('.allow-loader').addClass('hide');
                $(this).removeAttr('disabled');
                $(document).find('#auto_customer_id').val(id);
                $(document).find('#allow_monthly_payment_modal').modal('toggle');
                $(document).find('#reload').val(true);
            }
        });

        $(document).on('change', '#payment_duration', function (e) {
            var type = $(this).val();
            var id = $(document).find('#auto_customer_id').val();
            $.ajax({
                type: 'POST',
                url: ADMIN_URL + 'customers/monthly-billing-order',
                data: {type: type, id: id},
                success: function (data) {
                    if (data == "FALSE") {
                        toastr.error('Something went wrong', 'Error!');
                    } else {
                        $(document).find('#billing_order_id').html(data);
                        $('#billing_order_id').selectpicker('val', data);
                        $('.selectpicker').selectpicker('refresh');
                    }
                }
            });
        });

        $(document).on('change', '#is_active_billing', function (e) {
            if ($(this).prop('checked')) {
                $("#order_id_selection").removeClass('hide');
                $("#billing_order_id").addClass('required');
            } else {
                $("#order_id_selection").addClass('hide');
                $("#billing_order_id").removeClass('required');
            }
        });

        $(document).on('click', ".allow_payment", function () {
            var id = $(document).find('#auto_customer_id').val();
            var payment_duration = $(document).find('#payment_duration option:selected').val();
            var is_active = $(document).find('#is_active_billing:checked').val();
            var btn = $(this);
            $(document).find('.allow-loader').removeClass('hide');
            $(this).attr('disabled', true);

            var formData = new FormData($('#frmMonthlyPayment')[0]);
            if (payment_duration != '') {
                $.ajax({
                    type: 'POST',
                    url: ADMIN_URL + 'customer/allow-monthly-payment/' + id,
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    timeout: 600000,
                    success: function (data) {
                        $(document).find('#allow_monthly_payment_modal').modal('toggle');
                        data = JSON.parse(data);
                        $('.allow-loader').addClass('hide');
                        $(btn).attr('disabled', false);
                        if (data.status) {
                            $('.allow-loader').addClass('hide');
                            var success_count=$(document).find('.toast-success').length;
                            if(success_count==0){
                                toastr.success(data.message, 'Success!');
                            }
                            setTimeout(function () {
                                if ($(document).find('#reload').val() === true) {
                                    window.location.reload();
                                } else {
                                    $('.allow-auto-payment').removeClass('hide');
                                    $('#allow-monthly-payment').prop('checked', true);
                                    var start_date = (data.customer.payment_duration == "monthly") ? '{{date("M-Y", strtotime("-1 months", strtotime( ".' + data.customer.next_payment_date + ' . ")))}}' : '{{date("d M", strtotime("-1 week", strtotime( ' + data.customer.next_payment_date + '))) . " - " . date("d M", strtotime( ' + data.customer.next_payment_date + '))}}';
                                    const date = new Date(data.customer.next_payment_date);
                                    const week_date = new Date(data.customer.next_payment_date);
                                    const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                                    week_date.setDate(week_date.getDate() - 7);
                                    var start_date_js = (data.customer.payment_duration == "monthly") ? months[date.getMonth() - 1] + ' - ' + date.getFullYear() : week_date.getDate() + ' ' + months[week_date.getMonth()] + ' - ' + date.getDate() + ' ' + months[date.getMonth()] ;
                                    $('.monthly_payment_date').html(start_date_js);
                                    $('.monthly_order_total_amount').html(data.orderTotal);
                                    $('.monthly_order_total_orders').html(data.totalOrders);
                                    $('.monthly_due_date').html(date.getDate() + ' ' + months[date.getMonth()] + ' ' + date.getFullYear());
                                }
                            }, 1000);
                        } else {
                            $('.allow-loader').addClass('hide');
                            $(btn).removeAttr('disabled');
                            toastr.error('Something went wrong', 'Error!');
                        }
                    }
                });
            } else {
                var error_count=$(document).find('.toast-error').length;
                if(error_count==0){
                    toastr.error('Select duration', 'Error!');
                }
                $(document).find('.allow-loader').addClass('hide');
                $(document).find('.allow_payment').removeAttr('disabled');
            }
        });

        $(document).on('click', '#cancel-monthly-payment', function (e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            cancel_payment(id, true);
        });

        function cancel_payment(id, reload) {
            bootbox.confirm('Are you sure you want to do this? ', function (confirmed) {
                if (confirmed) {
                    $('#preloader').addClass('active');
                    $.ajax({
                        type: 'POST',
                        url: ADMIN_URL + 'customer/cancel-monthly-payment/' + id,
                        success: function (data) {
                            data = JSON.parse(data);
                            if (data.status) {
                                $('#preloader').removeClass('active');
                                toastr.success(data.message, 'Success!');
                                setTimeout(function () {
                                    if (reload == true) {
                                        window.location.reload();
                                    } else {
                                        $('.allow-auto-payment').addClass('hide');
                                        $('#allow-monthly-payment').prop('checked', false);
                                    }
                                }, 1000);
                            } else {
                                $('#preloader').removeClass('active');
                                toastr.error('Something went wrong', 'Error!');
                            }
                        }
                    });
                }
            });
        }
    });
</script>