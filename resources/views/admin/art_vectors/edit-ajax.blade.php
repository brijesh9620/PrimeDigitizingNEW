<div class="table-responsive mb-4">
    <form  action="{{action('Admin\ArtVectorsController@anyEdit', array('id'=> $id) )}}" class="form-horizontal" id="frmEdit" method="POST" enctype="multipart/form-data">
        <input type="hidden" value="{{ action('Admin\AdminUserController@getIndex') }}" name="redirect_url" id="redirect_url">
        <input type="hidden" name="edit_art_type_total" value="{{$art_vectors}}" id="edit_art_type_total">
        <div class="form-group">
            <label for="inputAddress">Vector Image (260x220)<span class="text-danger"> *</span></label>
            <input type="hidden" name="for" value="Art vector" id="request_for">
            <div class="col-md-9">
                <button class="btn btn-outline-primary" type="button" id="vector_file_input_edit_trriger">Select Image</button>
                <input name="v_vector_img" id="v_vector_edit_img" type="file" class=" hide" style="display: none" /><br>
                <?php
                $generate_url = '';
                $style = 'display: none; width: 200px; margin-top: 10px;';
                $class = "hide";
                if($record->v_vector_img !== null && Storage::disk('s3')->exists(VECTOR_IMAGE_FILES_PATH.'/'.str_replace('vector_image_files/', '', $record->v_vector_img))) {
                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI(str_replace('vector_image_files/', '', $record->v_vector_img), 'vector');
                    $style = 'width: 200px; margin-top: 10px;';
                    $class = '';
                }
                ?>
                
                <img src="{{ $generate_url }}" id="banner_img_edit_preview" class="{{$class}}" style="{{ $style }}">
            </div>
            @if ($errors->has('v_vector_img'))
            <span class="help-block help-block-error" >{{ $errors->first('v_vector_img') }}</span>
            @endif 
        </div>

        <div class="form-group">
            <label for="type">Image Type <span class="text-danger"> *</span></label>
            <select class="form-control input-icon required selectpicker" id="e_edit_image_type" name="e_image_type"  placeholder="user type">
                <option value="">Select</option>
                <option value="embroidery" {{$record->e_image_type == 'embroidery' ? 'selected' : '' }}>Embroidery</option>
                <option value="vector" {{$record->e_image_type == 'vector' ? 'selected' : ''}}>Vector</option>
                <option value="hall_of_fame" {{$record->e_image_type == 'hall_of_fame' ? 'selected' : ''}}>Hall of fame</option>
            </select> 
            @if ($errors->has('e_image_type'))
            <span class="help-block help-block-error" >{{ $errors->first('e_image_type') }}</span>
            @endif                                 
        </div>

        <div class="form-group">
            <label for="inputState">Show on Landing page <span class="text-danger"> *</span></label>
            <div class="form-group">
                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                    <input type="checkbox" name="landing_page" class="customer_sew_out switch required landing_page" id="edit_landing_page">
                    <span class="slider"></span>
                </label>
            </div>
            @if ($errors->has('v_status'))
            <span class="help-block help-block-error" >{{ $errors->first('v_status') }}</span>
            @endif  
        </div>
        
        <div class="form-group">
            <label for="inputState">Status <span class="text-danger"> *</span></label>
            <!-- <select class="form-control input-icon required selectpicker" id="v_status" name="v_status" placeholder="Status">
                <option value="">Select</option>
                <option value="1" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                <option value="0" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
            </select> -->
            <div class="form-group">
                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                    <input type="checkbox" name="v_status" class="customer_sew_out switch required" id="v_status" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') checked="checked"; @endif @endif>
                    <span class="slider"></span>
                </label>
            </div>
            @if ($errors->has('e_status'))
            <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
            @endif  
        </div>
        <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
        <button type="button" class="btn btn-outline-danger mt-3 cancel_btn" id="reset_form">Cancel</button>
    </form>
</div>
<script>
    $(document).ready(function () {
        $('.spinner-add-edit-form').hide();

        $(document).on('change', '#e_edit_image_type', function() {
            $("#edit_landing_page").prop('checked', false);
            $("#edit_landing_page").attr('disabled', 'disabled');
            var value = $(this).val();
            var token = '<?php echo csrf_token() ?>';
            var url = '{{ ADMIN_URL }}landing-page-art';
            $.ajax({
                type:'POST',
                url:url,
                data:{_token:token ,value:value},
                success:function(data) {
                    $("#edit_art_type_total").val(data);
                    $("#edit_landing_page").removeAttr('disabled');
                }
            });
        });

        $(document).on('change', '#edit_landing_page', function() {
            var total = $("#edit_art_type_total").val();
            var type = $("#e_edit_image_type").val();
            if(type == "hall_of_fame") {
                if(total >= HALL_OF_FAME_ALLOWED) {
                    toastr.error('Only '+HALL_OF_FAME_ALLOWED+' Hall of Fame images are allowed!', 'Error!');
                    $(this).prop('checked', false);
                }
            } else if(type == "vector") {
                if(total >= VECTOR_ALLOWED) {
                    toastr.error('Only '+VECTOR_ALLOWED+' Vector images are allowed!', 'Error!');
                    $(this).prop('checked', false);
                }
            } else if(type == "embroidery") {
                if(total >= EMB_ALLOWED) {
                    toastr.error('Only '+EMB_ALLOWED+' Embroidery images are allowed!', 'Error!');
                    $(this).prop('checked', false);
                }
            }
        });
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
            beforeSend: function(){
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
                        toastr.success('Art vector edited.', 'Success!');
                        $('#datatable_ajax').DataTable().ajax.reload();
                    } else {
                        //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                        $('#frmAdd_new').trigger("reset");
                        $('#edit-form').hide();
                        $('#add-form').show();
                        toastr.success('Art vector edited.', 'Success!');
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