<div class="table-responsive mb-4">
    <form  action="{{ action('Admin\PromocodesController@anyEdit', ['id'=> $id] ) }}" class="form-horizontal" id="frmEdit" method="POST" >
        <input type="hidden" value="{{ action('Admin\PromocodesController@getIndex') }}" name="redirect_url" id="redirect_url">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="form-group">
                <label for="inputAddress"> Promo Code <span class="text-danger"> *</span></label>
                <input type="hidden" name="for" value="Promocode" id="request_for">
                <input type="text" class="form-control input-icon required" name="v_code" placeholder="Promo code" id="v_code" value="{{ $record->v_code }}" />
                @if ($errors->has('v_code'))
                <span class="help-block help-block-error" >{{ $errors->first('v_code') }}</span>
                @endif 
            </div>

            <div class="form-group">
                <label for="inputAddress"> Description </label>
                <textarea class="form-control input-icon" name="v_description" placeholder="Description" id="v_description" maxlength="255">{{ $record->v_description }}</textarea>
            </div>

            <div class="form-group">
                <label for="inputAddress"> Promo Code Type <span class="text-danger"> *</span></label>
                <select class="form-control input-icon required selectpicker" id="e_is_fixed" name="e_is_fixed" placeholder="promo code type">
                    <option value="" >Select</option>
                    <option value="0" {{ $record->e_is_fixed == '0' ? ' selected=""' :  ''}}>Percentage</option>
                    <option value="1"  {{ $record->e_is_fixed == '1' ? ' selected=""' :  ''}}>Fixed Amount</option>
                </select>
            </div>

            <div class="form-group">
                <label for="inputAddress">Amount <span class="text-danger"> *</span></label>
                <input type="text" class="form-control input-icon required digit" name="i_discount" placeholder="Amount" id="i_discount" value="{{ $record->i_discount }} "/>
            </div>

            <div class="form-group">
                <label for="inputAddress"> Min Order Value </label>
                <input type="text" class="form-control input-icon" name="i_min_order_value" placeholder="Min Order Value" id="i_min_order_value" value="{{ $record->i_min_order_value }} "/>
            </div>

            <div class="form-group">
                <label for="inputAddress"> Start Date <span class="text-danger"> *</span></label>
                <input type="text" class="form-control input-icon required d_starts_date" name="d_starts_date" placeholder="Start Date" id="d_starts_date" value="{{ date('m/d/Y', strtotime($record->d_starts_date)) }}"/>
            </div>

            <div class="form-group">
                <label for="inputAddress"> Expiry Date </label>
                <input type="text" class="form-control input-icon d_expiry_date" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ strtotime($record->d_expiry_date) > 0 ? date('m/d/Y', strtotime($record->d_expiry_date)) : ''}}"/>
            </div>

            <div class="form-group">
                <label for="inputState">Status <span class="text-danger"> *</span></label>
                    <!-- <select class="form-control input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                        <option value="">Select</option>
                        <option value="1" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                        <option value="0" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                    </select> -->
                <div class="form-group">
                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                        <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') checked="checked"; @endif @endif>
                               <span class="slider"></span>
                    </label>
                </div>
                @if ($errors->has('e_status'))
                <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                @endif  
            </div>
            <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
        </div>
    </form>
</div>

<script>
    $(document).ready(function () {
        $('.spinner-add-edit-form').hide();
    });
    $("#frmEdit").submit(function () {
        var form = $("#frmEdit");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#v_cms_content').length > 0) {
            CKEDITOR.instances.v_cms_content.updateElement();
            $('#v_cms_content').val(CKEDITOR.instances['v_cms_content'].getData());
        }
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }

        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }

        if ($('#t_full_description').length > 0) {
            CKEDITOR.instances.t_full_description.updateElement();
            $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
        }
        if ($('#t_terms_conditions').length > 0) {
            CKEDITOR.instances.t_terms_conditions.updateElement();
            $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
        }
        if ($('#t_check_in_information').length > 0) {
            CKEDITOR.instances.t_check_in_information.updateElement();
            $('#t_check_in_information').val(CKEDITOR.instances['t_check_in_information'].getData());
        }

        if (form_valid("#frmEdit")) {
            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEdit')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEdit").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                beforeSend: function () {
                    $('.spinner-add-edit-form').show();
                },
                success: function (data) {
                    $('.spinner-add-edit-form').hide();
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function () {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            //window.location.href = $("#redirect_url").val();
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('.form-content').hide();
                            $('#add-form').show();
                            toastr.success('Promocode edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else {
                            //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('.form-content').hide();
                            $('#add-form').show();
                            toastr.success('Promocode edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                    } else {
                        form.find('.duplicate_name_error').show();
                        $("#btn_usp_intro").text("Save");
                        $("#btn_usp_intro").append("<i class='fa fa-check-square-o'></i>");
                        $(data).each(function (i, val) {

                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#error_' + key).show();
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Please try again later.', 'error!');
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
</script>