<div class="table-responsive mb-4">
    <form role="form" method="post" class="form-horizontal" id="frmEdit" name="frmEdit" action="{{action('Admin\BannersController@anyEdit', array('id'=> $id) )}}" enctype="multipart/form-data">
        <input type="hidden" value="{{ action('Admin\BannersController@getIndex') }}" name="redirect_url" id="redirect_url">
        <div class="form-group">
            <label for="inputAddress"> Banner Title <span class="text-danger"> *</span></label>
            <input type="hidden" name="for" value="Banner" id="request_for">
            <input type="text" class="form-control input-icon alpha" name="v_title" placeholder="Title" id="v_title_edit"  value="{{$record->v_title}}" maxlength="255" />
            @if ($errors->has('v_title_edit'))
            <span class="help-block help-block-error" >{{ $errors->first('v_title_edit') }}</span>
            @endif 
        </div>

        <div class="form-group">
            <label for="inputAddress">Banner Image <span class="text-danger"> *</span></label>
            <div class="form-group">
                <button class="btn btn-outline-primary" type="button" id="file_input_edit_trriger">Select Image</button>
                <input name="v_banner_image" id="v_banner_edit_image" type="file" class="hide"  /><br>
                <img src="{{ $record->v_image != null && $record->v_image != '' && Storage::disk('s3')->exists(BANNERS_PATH.'/'.$record->v_image) ? \App\Http\Controllers\AuthenticateController::getURI($record->v_image, 'banner') : '' }}" id="banner_img_edit_preview" class="{{ $record->v_image != null && $record->v_image != '' && Storage::disk('s3')->exists(BANNERS_PATH.'/'.$record->v_image) ? '' : 'hide' }}" style="display: block; max-height: 200px; margin-top: 10px;">
            </div>
            @if ($errors->has('v_banner_image'))
            <span class="help-block help-block-error" >{{ $errors->first('v_banner_image') }}</span>
            @endif 
        </div>

        <div class="after_banner_image_div" id="after_banner_image_div" {{$record->type == 'embroidry_services_banner' || $record->type == 'vector_services_banner' ? '' : 'style=display:none;'}}>
            <div class="form-group">
                <label for="inputAddress">After Banner Image <span class="text-danger"> *</span></label>
                <div class="form-group">
                    <button class="btn btn-outline-primary" type="button" id="file_input_edit_trriger_after">Select Image</button>
                    <input name="v_banner_image_after" id="v_banner_image_after_edit" type="file" class="hide"  /><br>
                    <img src="{{ $record->v_after_image != null && $record->v_after_image != '' && Storage::disk('s3')->exists(BANNERS_PATH.'/'.$record->v_after_image) ? \App\Http\Controllers\AuthenticateController::getURI($record->v_after_image, 'banner') : '' }}" id="banner_img_preview_after_edit" class="{{ $record->v_after_image != null && $record->v_after_image != '' && Storage::disk('s3')->exists(BANNERS_PATH.'/'.$record->v_after_image) ? '' : 'hide' }}" style="display: block; max-height: 200px; margin-top: 10px;">
                </div>
                @if ($errors->has('v_banner_image'))
                <span class="help-block help-block-error" >{{ $errors->first('v_banner_image') }}</span>
                @endif 
            </div>
        </div>

        <div class="form-group">
            <label for="inputState">Type <span class="text-danger"> *</span></label>
            <select class="form-control form-control-sm input-icon required selectpicker" id="type" name="type" placeholder="Type">
                <option value="main_header_banner" {{$record->type == 'main_header_banner' ? 'selected' : ''}}>Main Header Banner (1980x550)</option>
                <option value="embroidry_services_banner" {{$record->type == 'embroidry_services_banner' ? 'selected' : ''}}>Embroidery Services Banner (544x462)</option>
                <option value="vector_services_banner" {{$record->type == 'vector_services_banner' ? 'selected' : ''}}>Vector Art Services Banner (545x465)</option>
                <option value="embroidry_software_images" {{$record->type == 'embroidry_software_images' ? 'selected' : ''}}>Embroidery Software Images</option>
                <option value="vector_software_images" {{$record->type == 'vector_software_images' ? 'selected' : ''}}>Vector Art Software Images</option>
            </select>
            @if ($errors->has('type'))
            <span class="help-block help-block-error" >{{ $errors->first('type') }}</span>
            @endif  
        </div>

        <div class="form-group">
            <label for="inputAddress">Display Order <span class="text-danger"> *</span></label>
            {{-- <input type="text" class="form-control input-icon required digits" name="i_order" placeholder="Order" id="i_order" value="{{ $record->i_order }}"maxlength="500"/> --}}
            <select class="form-control form-control-sm required selectpicker" id="i_order_edit" name="i_order"  placeholder="Type">
                <option value="">Select</option>
                @if($banners_order_count > 0)
                @for ($i = 0; $i < $banners_order_count; $i++)
                <option value="{{$i + 1 }}" {{$record->i_order == $i + 1 ? 'selected' : ''}}>{{$i + 1 }}</option>
                @endfor
                @endif
                {{-- <option value="{{$banners_order_count + 1 }}">{{$banners_order_count + 1 }}</option> --}}
            </select>
            @if ($errors->has('i_order'))
            <span class="help-block help-block-error" >{{ $errors->first('i_order') }}</span>
            @endif 
        </div>

        <div class="main_banner_div" id="main_banner_div" {{$record->type == 'main_header_banner' ? '' : 'style=display:none;'}}>
            <div class="form-group">
                <label for="inputAddress">Main Title</label>
                <textarea type="text" class="form-control form-control-sm input-icon text_area" name="main_title" placeholder="Main Title" rows="3" id="main_title_edit">{{$record->main_title}}</textarea>
                @if ($errors->has('main_title'))
                <span class="help-block help-block-error" >{{ $errors->first('main_title') }}</span>
                @endif 
            </div>

            <div class="form-group">
                <label for="inputAddress">Description</label>
                <textarea class="form-control input-icon text_area" name="description" placeholder="Description" id="description_edit" rows="5">{{$record->description}}</textarea> 
            </div>

            <div class="form-group">
                <label for="inputAddress">Display Gradient <span class="text-danger"> *</span></label>
                <div class="form-group">
                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                        <input type="checkbox" name="display_gradient" class="customer_sew_out switch" id="display_gradient" @if(old('display_gradient', empty($record))) " "; @else @if($record->display_gradient == '1') checked="checked"; @endif @endif>
                        <span class="slider"></span>
                    </label>
                </div>
                @if ($errors->has('main_title'))
                <span class="help-block help-block-error" >{{ $errors->first('main_title') }}</span>
                @endif 
            </div>

            <div class="form-group">
                <label for="inputAddress">Button Status <span class="text-danger"> *</span></label>
                <div class="form-group">
                    <label class="switch s-icons s-outline s-outline-primary mr-2">
                        <input type="checkbox" name="btn_status" class="customer_sew_out switch" id="btn_status" @if(old('btn_status', empty($record))) " "; @else @if($record->button_status == '1') checked="checked"; @endif @endif>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <?php
            $button_info = [];
            if (isset($record->button_info) && $record->button_info != '') {
                $button_info = json_decode($record->button_info);
                if (json_last_error() !== 0) {
                    $button_info[] = $record->button_info;
                }
            }
            ?>
            <div class="form-group">
                <div class="row mb-1">
                    <div class="col-md-6">
                        <label for="inputAddress">Button Info.</label>
                    </div>
                    <div class="col-md-6 sample_body" data-value="{{(count($button_info) == 0) ? 1 : count($button_info) }}">
                        <a class="btn btn-outline-primary btn-circle add_main_banner_btn_div float-right" href="javascript:void(0)" id="add_designed_sample_image_div_1">
                            <i class="fa fa-plus"></i>
                        </a>
                    </div>
                </div>
                <div class="form-group sample_div">
                    @if(isset($button_info) && !empty($button_info))
                    @foreach($button_info as $index => $button)
                    <div class="form-group btn_body" data-value="{{$index + 1}}" id="sample_body_{{$index + 1}}">
                        <div class="row align-items-center">
                            <div class="col">
                                <input type="text" class="form-control form-control-sm input-icon alpha main_banner_btn" name="main_banner_btn[]" id="main_banner_btn_{{$index + 1}}" placeholder="Button Name" value="{{$button->button}}">
                            </div>
                            <div class="col">
                                <input type="text" class="form-control form-control-sm input-icon main_banner_btn_link" name="main_banner_btn_link[]" id="main_banner_btn_link_{{$index + 1}}" placeholder="Button link" value="{{$button->button_link}}">
                            </div>
                            <div class="col-md-1">
                                <a class="remove_main_banner_btn_div" href="javascript:void(0)" id="add_designed_sample_image_div_1"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"></path></svg></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div> 
            </div>
        </div>

        <div class="form-group">
            <label for="inputState">Status <span class="text-danger"> *</span></label>
            {{-- <select class="form-control input-icon required selectpicker" id="e_status" name="v_status" placeholder="Status">
                <option value="">Select</option>
                <option value="1" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                <option value="0" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
            </select> --}}
            <div class="form-group">
                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                    <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') checked="checked"; @endif @endif>
                    <span class="slider"></span>
                </label>
            </div>
            @if ($errors->has('e_status'))
            <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
            @endif  
        </div>

        <button type="submit" class="btn btn-primary mt-3"  id="landing_submit_edit"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
        <button type="button" class="btn btn-outline-danger mt-3 cancel_btn" id="reset_form">Cancel</button>
    </form>
</div>
<script>
    $(document).ready(function () {
            $('.spinner-add-edit-form').hide();    
        $('#main_title_edit').ckeditor();
        $('#description_edit').ckeditor();
        CKEDITOR.instances.main_title_edit.on('change', function() { CKEDITOR.instances.main_title_edit.updateElement();});
        
        CKEDITOR.instances.description_edit.on('blur', function() { CKEDITOR.instances.description_edit.updateElement();});

        $("#landing_submit_edit").click(function(){
            CKEDITOR.instances.main_title_edit.updateElement();
            CKEDITOR.instances.description_edit.updateElement();
        });
    });
    $(document).on('change', '#type', function() {
        var value = $(this).val();
        var url = '{{ ADMIN_URL }}landing-page/count-order';
        var option_html = '';
        $.ajax({
            type: "post",
            url: url,
            data: {'type':value},
            success: function (response) {
                console.log(response);
                // $('#i_order_edit').selectpicker('val', ['1','2']).selectpicker('refresh');
                if(response > 0){
                    for (var i = 0; i < response; i++){
                        option_html = option_html + '<option value="' + (i + 1)  + '">' + (i + 1) + '</option>';
                    }
                }
                option_html = option_html + '<option value="' + (parseInt(response) + 1)  + '">' + (parseInt(response) + 1) + '</option>';
                
                $('#i_order_edit').html(option_html).selectpicker('refresh');
                $('#i_order_edit').prop('disabled', false).selectpicker('refresh');
            }
        });
    });
    
    $('#file_input_edit_trriger_after').click(function() {
        $('#v_banner_image_after_edit').trigger('click');
    });
    $('#v_banner_image_after_edit').change(function(){
        var file = this.files[0];
        if(file.name.split(".").splice(-1) && file.name.split(".").splice(-1)[0]){
            var file_extension = file.name.split(".").splice(-1)[0];
        } else{
            var file_extension = '';
        }
        if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' || file.type == 'psd' || file_extension == 'psd') {
            $(this).closest('div').find('.help-block-error').remove();
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#banner_img_preview_after_edit').attr('src', e.target.result).removeClass('hide');
                $('#banner_img_preview_after_edit').attr('src', e.target.result).show();
            }
            reader.readAsDataURL(file);
        } else {
            toastr.error('Please select only image file (eg: .png, .jpeg, .jpg, .psd)', 'Error!');
            $('#banner_img_preview_after_edit').attr('src', '').addClass('hide');
            $('#banner_img_preview_after_edit').attr('src', '').hide();
            $('#v_banner_image_after_edit').val('');
            return false;
        }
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
                        toastr.success('Banner edited.', 'Success!');
                        $('#datatable_ajax').DataTable().ajax.reload();
                        var reloadId = $("#datatableId").val();
                        if(reloadId != undefined) {
                            $('#'+reloadId).DataTable().ajax.reload();
                        }
                    } else {
                        //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                        $('#frmAdd_new').trigger("reset");
                        $('#edit-form').hide();
                        $('#add-form').show();
                        toastr.success('Banner edited.', 'Success!');
                        $('#datatable_ajax').DataTable().ajax.reload();
                        var reloadId = $("#datatableId").val();
                        if(reloadId != undefined) {
                            $('#'+reloadId).DataTable().ajax.reload();
                        }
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