
<div class="mb-4">
    <form  action="{{action('Admin\SewoutController@anyEdit',array('id' => $id))}}" class="form-horizontal" id="frmEdit" method="POST">
        <input type="hidden" value="{{ action('Admin\SewoutController@getIndex') }}" name="redirect_url" id="redirect_url">
        <div class="form-group">
            <label for="country">Application <span class="text-danger">*</span></label>
            <div class="customers-boxs">
                <select class="selectpicker form-control required" multiple data-actions-box="true" data-selected-text-format="count > 1" id="i_application_id" name="i_application_id[]" placeholder="Application">
                    @foreach($mixApplication as $key => $val)
                    <option value="{{$val['value']}}" <?php
                    $sewout_application = json_decode($record->i_application_id);
                    if ($sewout_application != '') {
                        echo (in_array($key, $sewout_application)) ? 'selected="selected"' : '';
                    }
                    ?>>{{ $val['label'] }}</option>
                    @endforeach
                </select>
                @if ($errors->has('i_application_id'))
                <span class="help-block help-block-error" >{{ $errors->first('i_application_id') }}</span>
                @endif
            </div>
        </div>
        <div class="form-group">
            <label for="inputAddress">Text <span class="text-danger"> *</span></label>
            <input type="text" class="form-control required" name="name" placeholder="Text" id="text"  value="{{ old('name', empty($record) ? '' : $record->name) }}">
            @if ($errors->has('name'))
            <span class="help-block help-block-error" >{{ $errors->first('name') }}</span>
            @endif 
        </div>
        <div class="form-group">
            <label for="inputState">Status <span class="text-danger"> *</span></label>
            <div class="form-group">
                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                    <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="is_active" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') checked="checked"; @endif @endif>
                           <span class="slider"></span>
                </label>
            </div>
            @if ($errors->has('e_status'))
            <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
            @endif  
        </div>
        <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
        <button type="button" class="btn btn-outline-danger mt-3" id="reset_form">Cancel</button>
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
                        $(document).find('.required').removeAttr('style');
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
                            $('#add-form').show();
                            toastr.success('Order update edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else {
                            //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('#add-form').show();
                            toastr.success('Order update edited.', 'Success!');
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