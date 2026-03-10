<div class="table-responsive mb-4">
    <form  action="{{action('Admin\CMSPagesController@anyEdit',array('id'=>$id) )}}" class="form-horizontal" id="frmEdit" method="POST" enctype="multipart/form-data">
        <input type="hidden" value="{{ action('Admin\CMSPagesController@getIndex') }}" name="redirect_url" id="redirect_url">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
        <div class="form-group">
            <label for="inputAddress" class="control-label">Page Title</label>
            <input type="hidden" name="for" value="Page" id="request_for">
            <input type="text" class="form-control input-icon required alpha" name="v_title" placeholder="Title" id="v_title_edit"  value="{{$modelCms->v_title}}"/>
            @if ($errors->has('v_title'))
            <span class="help-block help-block-error" >{{ $errors->first('v_title') }}</span>
            @endif 
        </div>

        <div class="form-group">
            <label for="inputAddress" class="control-label">Slug (Page Url)</label>
            @if($modelCms->e_page_type == 'Dynamic')
                <input type="text" class="form-control input-icon required alpha" name="v_slug" placeholder="Slug" id="v_slug_edit" value="{{$modelCms->v_slug}}"/>
            @else 
                <input type="hidden" class="form-control input-icon alpha" name="v_slug" placeholder="Slug" id="v_slug_edit" value="{{$modelCms->v_slug}}"/>
            @endif
            <div id="SlugUrlLink_edit">{{ SITE_URL.$modelCms->v_slug }}</div>
            @if ($errors->has('v_slug'))
            <span class="help-block help-block-error" >{{ $errors->first('v_slug') }}</span>
            @endif
        </div>
        <div class="form-group">
            <label for="inputAddress" class="control-label">Banner Image</label>
            <div class="form-group">
                <button class="btn btn-primary" type="button" id="file_input_edit_trriger">Select Image</button>
                <input name="v_banner_image" id="v_banner_edit_image" type="file" class="hide"  />
                <img src="{{ $modelCms->v_banner_image != null && $modelCms->v_banner_image != '' && Storage::disk('s3')->exists(BANNERS_PATH . '/' . $modelCms->v_banner_image) ? \App\Http\Controllers\AuthenticateController::getURI($modelCms->v_banner_image, 'banner') : '' }}" id="banner_img_preview" class="{{ $modelCms->v_banner_image != null && $modelCms->v_banner_image != '' && Storage::disk('s3')->exists(BANNERS_PATH . '/' . $modelCms->v_banner_image) ? '' : 'hide' }}" style="display: block; max-width: 100%; margin-top: 10px;">
            </div>
            @if ($errors->has('v_banner_image'))
            <span class="help-block help-block-error" >{{ $errors->first('v_banner_image') }}</span>
            @endif
        </div>
        <div class="form-group">
            <label for="inputAddress" class="control-label">Content <span class="text-danger"> *</span></label>
            <textarea name="v_description" id="v_description_edit" class="form-control input-icon required text_area" placeholder="Content" rows="5">{{str_replace('[SITE_URL]', SITE_URL, str_replace('[site_url]', SITE_URL, $modelCms->t_content)) }}</textarea>
            @if ($errors->has('v_description'))
            <span class="help-block help-block-error" >{{ $errors->first('v_description') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="inputAddress" class="control-label">Meta Title <span class="text-danger"> *</span></label>
            <input type="text" class="form-control input-icon required" name="v_meta_title" placeholder="Meta Title" id="v_meta_title" value="{{ $modelCms->v_meta_title }}"/>
            @if ($errors->has('v_meta_title'))
            <span class="help-block help-block-error" >{{ $errors->first('v_meta_title') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="inputAddress" class="control-label">Meta Keywords <span class="text-danger"> *</span></label>
            <input type="text" class="form-control input-icon required" name="v_meta_keywords" placeholder="Meta Keywords" id="v_meta_keywords" maxlength="255" value="{{ $modelCms->v_meta_keywords }}"/>
            @if ($errors->has('v_meta_keywords'))
            <span class="help-block help-block-error" >{{ $errors->first('v_meta_keywords') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="inputAddress" class="control-label">Meta Description <span class="text-danger"> *</span></label>
            <input type="text" class="form-control input-icon required" name="v_meta_description" placeholder="Meta Description" id="v_meta_description" maxlength="500" value="{{ $modelCms->v_meta_description }}"/>
            @if ($errors->has('v_meta_description'))
            <span class="help-block help-block-error" >{{ $errors->first('v_meta_description') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="inputAddress" class="control-label">List Order <span class="text-danger"> *</span></label>
            <input type="text" class="form-control input-icon required digits" name="v_order" placeholder="Order" id="v_order" maxlength="500" value="{{ $modelCms->i_order }}"/>
            @if ($errors->has('v_order'))
            <span class="help-block help-block-error" >{{ $errors->first('v_order') }}</span>
            @endif
        </div>

        @if($modelCms->e_page_type == 'Dynamic')
            <div class="form-group">
                <label for="inputState" class="control-label">Status</label>
                {{-- <select class="form-control input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                    <option value="">Select</option>
                    <option value="1" @if(old('e_status', empty($modelCms))) " "; @else @if($modelCms->e_status == '
                        1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                    <option value="0" @if(old('e_status', empty($modelCms))) " "; @else @if($modelCms->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                </select> --}}
                <div class="form-group">
                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                        <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" @if(old('e_status', empty($modelCms))) " "; @else @if($modelCms->e_status == '1') checked="checked"; @endif @endif>
                        <span class="slider"></span>
                    </label>
                </div>
                @if ($errors->has('e_status'))
                <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                @endif 
            </div>
        @endif
        <button type="submit" class="btn btn-primary mt-3" id="cms_edit_submit"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
        <button type="button" class="btn btn-outline-primary mt-3" id="reset_form">Reset</button>
        </div>
    </form>
</div>

<script>
    $(document).ready(function () {
        $('.spinner-add-edit-form').hide();
        $('#v_description_edit').ckeditor();
        CKEDITOR.instances.v_description_edit.on('blur', function() { CKEDITOR.instances.v_description.updateElement();});

        $(document).on("click","#cms_edit_submit",function(){
            CKEDITOR.instances.v_description_edit.updateElement();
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

    if ($('#v_description_edit').length > 0) {
        CKEDITOR.instances.v_description_edit.updateElement();
        $('#v_description_edit').val(CKEDITOR.instances['v_description_edit'].getData());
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
                        $('.form-content').hide();
                        $('#add-form').show();
                        toastr.success('Page edited.', 'Success!');
                        $('#datatable_ajax').DataTable().ajax.reload();
                    } else {
                        //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                        $('#frmAdd_new').trigger("reset");
                        $('#edit-form').hide();
                        $('.form-content').hide();
                        $('#add-form').show();
                        toastr.success('Page edited.', 'Success!');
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