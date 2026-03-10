<div class="modal fade" id="refund_monthly_payment_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" >Refunt payment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <form role="form" method="post" id="frmInvoiceRefundPayment" name="frmInvoiceRefundPayment" onsubmit="return false;">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Order Ids</label>
                        <input type="hidden" class="form-control input-icon" name="monthly_invoice_id"  id="monthly_invoice_id" value=""/>
                        <select class="form-control selectpicker required" name="invoice_order_id" id="invoice_order_id">
                            
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Price</label>
                        <input type="hidden" name="actual_price" id="actual_price">
                        <input type="text" class="form-control form-control-sm form-filter input-sm number required" id="invoice_refund_price" name="invoice_refund_price" value="" placeholder="Refund Price">
                    </div>

                    <div class="form-group">
                        <label>Comment</label>
                        <textarea id="invoice_refund_comment" name="invoice_refund_comment" class="form-control form-filter required" rows="3" placeholder="Comment"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary invoice_refund_button"><span class="refund-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        $(document).on('click', '.refund_monthly_payment', function(){
            var invoiceId = $(this).attr('data-id');
            $("#monthly_invoice_id").val(invoiceId);
            $.ajax({
                type:'GET',
                url:ADMIN_URL+'customers/monthly-invoice-order/'+invoiceId,
                success:function(data) {
                    if(data == "FALSE") {
                        toastr.error('Something went wrong', 'Error!');
                    } else {
                        $("#frmInvoiceRefundPayment").trigger('reset');
                        $(document).find('#invoice_order_id').html(data);
                        $('#invoice_order_id').selectpicker('val', data);
                        $('.selectpicker').selectpicker('refresh');
                        setTimeout(function () {
                            $(document).find('#refund_monthly_payment_modal').modal({
                                backdrop: 'static',
                                keyboard: false
                            });
                        }, 100);
                    }
                }
            });
        });

        $(document).on('change', '#invoice_order_id', function(){
            var orderId = $(this).val();     
            $.ajax({
                type:'GET',
                url:ADMIN_URL+'customers/monthly-invoice-order-price/'+orderId,
                success:function(data) {
                    if(data == "FALSE") {
                        toastr.error('Something went wrong', 'Error!');
                    } else {
                        $("#invoice_refund_price").val(data);
                        $("#actual_price").val(data);
                    }
                }
            }); 
        });

        $(".invoice_refund_button").click(function () {
            var id = $(document).find('#monthly_invoice_id').val();
            var orderId = $(document).find('#invoice_order_id option:selected').val();
            var price = $(document).find('#invoice_refund_price').val();
            var orderPrice = $(document).find('#actual_price').val();
            var comment = $(document).find('#invoice_refund_comment').val();
            var btn = $(this);
            if(orderPrice < price) {
                $("#invoice_refund_price").closest(".form-group").addClass('has-error');
                $("#invoice_refund_price").attr('style', 'border-color: rgb(185, 74, 72);');
                $("#invoice_refund_price").after('<span id="invoice_refund_price_error" class="help-block help-block-error">Refund price is greater than order price.</span>');
            } else {
                if(form_valid("#frmInvoiceRefundPayment")) {
                    $(document).find('.refund-loader').removeClass('hide');
                    $(this).attr('disabled', true);
                    $.ajax({
                        type: 'POST',
                        url: ADMIN_URL + 'customer/refund-monthly-payment/' + id,
                        data: {id: id, orderId: orderId, price:price, comment:comment},
                        success: function (data) {
                            if($.trim(data) == "TRUE") {
                                $(document).find('.refund-loader').addClass('hide');
                                $(btn).removeAttr('disabled');
                                $(document).find('#refund_monthly_payment_modal').modal('toggle');
                                toastr.success('Refund success', 'Success!');
                                setTimeout(function () {
                                    window.location.reload();
                                }, 1000);
                            } else if($.trim(data) == "FALSE") {
                                $(document).find('.refund-loader').addClass('hide');
                                $(btn).removeAttr('disabled');
                                toastr.error('Something went wrong', 'Error!');
                            } else {
                                $(document).find('.refund-loader').addClass('hide');
                                $(btn).removeAttr('disabled');
                                toastr.error(data, 'Error!');
                            }
                        }
                    });
                } else {
                    return false;
                }
            }
        });
    });
</script>