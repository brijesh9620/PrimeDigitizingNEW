
<div class="table-responsive mb-4">
    <form  action="{{action('Admin\DesignFileTypeController@anyEdit',array('id' => $id))}}" class="form-horizontal" id="frmEdit" method="POST">
        <input type="hidden" value="{{ action('Admin\DesignFileTypeController@getIndex') }}" name="redirect_url" id="redirect_url">
        <div class="form-group">
            <label for="inputAddress">Name <span class="text-danger"> *</span></label>
            <input type="text" class="form-control required" name="name" placeholder="Name" id="name" value="{{ old('name', empty($record) ? '' : $record->name) }}">
            @if ($errors->has('text'))
            <span class="help-block help-block-error" >{{ $errors->first('text') }}</span>
            @endif 
        </div>
        <div class="form-group">
            <label>
                Design Type <span class="text-danger"> *</span>
            </label>
            <div class="row">
                <div class="col-4">
                    <div class="n-chk">
                        <label class="new-control new-checkbox checkbox-primary">
                            <input type="radio" class="new-control-input switch required-least-one design_type" name="design_type" id="embroidery" value="Embroidery" groupid="design_type" {{ $record->design_type == 'Embroidery' ? 'checked="checked"' : '' }}>
                            <span class="new-control-indicator "></span>Embroidery
                        </label>
                    </div>
                </div>
                <div class="col-4">
                    <div class="n-chk">
                        <label class="new-control new-checkbox checkbox-primary">
                            <input type="radio" class="new-control-input switch design_type" name="design_type" id="vector_art" value="Vector Art" groupid="design_type" {{ $record->design_type == 'Vector Art' ? 'checked="checked"' : '' }}>
                            <span class="new-control-indicator"></span>Vector Art
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label for="inputState">Status <span class="text-danger"> *</span></label>
            <div class="form-group">
                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                    <input type="checkbox" name="is_active" class="customer_sew_out switch" id="is_active" @if(old('e_status', empty($record))) " "; @else @if($record->is_active == '1') checked="checked"; @endif @endif>
                           <span class="slider"></span>
                </label>
            </div>
            @if ($errors->has('is_active'))
            <span class="help-block help-block-error" >{{ $errors->first('is_active') }}</span>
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
                            toastr.success('Design File Type edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else {
                            //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('#add-form').show();
                            toastr.success('Design File Type edited.', 'Success!');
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