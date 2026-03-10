<div class="modal fade" id="change_customer_level_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title">Change Customer Level</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <form role="form" method="post" id="frmChangeCustomerLevel" name="frmChangeCustomerLevel" onsubmit="return false;">
                <div class="modal-body">
                    <input type="hidden" class="form-control input-icon" name="customer_id"  id="customer_id" value=""/>
                    <input type="hidden" class="form-control input-icon" id="reload" value="false"/>
                    <div class="form-group">
                        <label>Customer Level <span class="text-danger"> *</span></label>
                        <select class="form-control selectpicker required" name="customer_level_id" id="customer_level_id">
                            <!--<option value="">Select Customer Level</option>-->
                            @if(isset($customer_levels) && !empty($customer_levels))
                            @foreach($customer_levels as $key=>$level)
                            <option value="{{$key}}">{{str_replace(array("[","]","\""), "",$level)}}</option>    
                            @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary change_customer_level"><span class="allow-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {

        $(document).on('click', "#change-customer-level_btn", function () {
            var id = $(this).attr('data-id');
            $(document).find('#customer_id').val(id);
            var level = $(this).attr('data-level');
            $(document).find('#customer_level_id').val(level).trigger('change');
        });
        $(document).on('click', ".change_customer_level", function () {
            var id = $(document).find('#customer_id').val();
            var customer_level_id = $(document).find('#customer_level_id option:selected').val();
            var btn = $(this);
            $(document).find('.allow-loader').removeClass('hide');
            $(this).attr('disabled', true);

            var formData = new FormData($('#frmChangeCustomerLevel')[0]);
            if (customer_level_id != '') {
                $.ajax({
                    type: 'POST',
                    url: ADMIN_URL + 'customer/change-customer-level/' + id,
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    timeout: 600000,
                    success: function (data) {
                        $(document).find('#change_customer_level_modal').modal('toggle');
                        $('.allow-loader').addClass('hide');
                        $(btn).attr('disabled', false);
                        if (data == 'TRUE') {
                            $('.allow-loader').addClass('hide');
                            toastr.success('Customer level changed successfully.', 'Success!');
                        } else {
                            $('.allow-loader').addClass('hide');
                            $(btn).removeAttr('disabled');
                            toastr.error('Something went wrong', 'Error!');
                        }
                        setTimeout(function () {
                            window.location.reload();
                        }, 1000);
                    }
                });
            } else {
                toastr.error('Select customer level', 'Error!');
                $(document).find('.allow-loader').addClass('hide');
                $(document).find('.allow_payment').removeAttr('disabled');
            }
        });

    });
</script>