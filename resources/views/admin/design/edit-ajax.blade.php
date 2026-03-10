<div class="table-responsive mb-4">
    <form role="form" method="post" class="form-horizontal" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\DesignController@anyEdit', ['id'=> $id] )}}" enctype="multipart/form-data">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="form-group">
                    <label>
                        Design Type <span class="text-danger"> *</span>
                    </label>
                    <select class="form-control form-control-sm input-icon selectpicker required" id="design_type" name="design_type" placeholder="Design Type">
                        <option value="" >--Select--</option>
                        <option value="Embroidery" {{ $record->design_type == 'Embroidery' ? 'selected=""' : '' }}>Embroidery</option>
                        <option value="Vector Art" {{ $record->design_type == 'Vector Art' ? 'selected=""' : '' }}>Vector Art</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>
                        Name <span class="text-danger"> * </span>
                    </label>
                    <input type="text" class="form-control form-control-sm required" name="design_name" placeholder="Design Name" id="design_name" value="{{$record->design_name}}" />
                </div>

                <div class="form-group">
                    <label for="inputAddress" class="control-label "> Is free? <span class="text-danger"> *</span></label>
                    <div class="row">
                        <div class="col-4">
                            <div class="n-chk">
                                <label class="new-control new-checkbox checkbox-primary">
                                    <input type="radio" class="new-control-input switch required-least-one" name="is_free" id="free" value="1" groupid="is_free" {{ (isset($record) && !empty($record) && $record->is_free == '1') ? 'checked="checked"' : '' }}>
                                    <span class="new-control-indicator"></span>Free
                                </label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="n-chk">
                                <label class="new-control new-checkbox checkbox-primary">
                                    <input type="radio" class="new-control-input switch" name="is_free" id="paid" value="0" groupid="is_free" {{ (isset($record) && !empty($record) && $record->is_free == '0') ? 'checked="checked"' : '' }}>
                                    <span class="new-control-indicator"></span>Paid
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-area">
                    <label class="col-form-label">Dimensions <span class="text-danger">*</span> <span data-popup="popover-custom" title="" data-trigger="hover" data-content="<span class='text-white'><h5> Note </h5>Enter 1 dimension to let the design's aspect ratio determine the other. Or leave blank to let our digitizer decide. All orders over 125mm (5 inches) are considered back designs.</span>" data-html="true"><i class='icon-help'></i></span></label>
                    <?php
                    if($record->dimensions_height != '') {
                        $d_dimensions_type = "Height";
                        $d_dimensions_width = $record->dimensions_height;
                    } else {
                        $d_dimensions_type = "Width";
                        $d_dimensions_width = $record->dimensions_width;
                    }
                    ?>
                    <div class="row">
                        <div class="col-sm-12 dimension-size">
                            <div class="form-group">
                                <input type="text" class="form-control required number max-value-Dimensions maxlengthdecimal" placeholder="Dimensions" name="d_dimensions_width" value="{{ old('d_dimensions_width',$d_dimensions_width) }}" groupid="dimension" max-value="10000" maxlengthdecimal="2">
                                @if ($errors->has('d_dimensions_width'))
                                <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_width')}}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <select class="form-control selectpicker required" name="d_dimensions_type" placeholder="Width/Height">
                                    <option value="">Width/Height</option>
                                    <option value="Width" {{ old('d_dimensions_type',$d_dimensions_type) == 'Width' ? ' selected=""' : '' }}>Width</option>
                                    <option value="Height" {{ old('d_dimensions_type',$d_dimensions_type) == 'Height' ? ' selected=""' : '' }}>Height</option>
                                </select>
                                @if ($errors->has('d_dimensions_type'))
                                <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_type') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <select class="form-control selectpicker required" id="e_dimensions_type" name="e_dimensions_type" placeholder="Measurement">
                                    <option value="">Measurement</option>
                                    <!--<option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>Measurement</option>-->
                                    <option value="Inches" {{ old('e_dimensions_type', $record->dimensions_type) == 'inches' ? ' selected=""' : '' }}>inches</option>
                                    <option value="cm" {{ old('e_dimensions_type', $record->dimensions_type) == 'cm' ? ' selected=""' : '' }}>cm</option>
                                    <option value="mm" {{ old('e_dimensions_type', $record->dimensions_type) == 'mm' ? ' selected=""' : '' }}>mm</option>
                                </select>
                                @if ($errors->has('e_dimensions_type'))
                                <span class="help-block help-block-error" >{{ $errors->first('e_dimensions_type') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group design-wise-price {{$record->is_free == '0' ? '' : 'hide'}}">
                    <label>
                        Price
                        <span class="text-danger"> * </span>
                    </label>
                    <input type="text" class="form-control form-control-sm number" name="price" placeholder="Price" id="design_price" maxlength="10" value="{{$record->price}}" />
                </div>

                <div class="form-group">
                    <label>
                        Stitch Count
                    </label>
                    <input type="text" class="form-control form-control-sm" name="stitch_count" placeholder="Stitch Count" id="stitch_count" value="{{$record->stitch_count}}" />
                </div>
                <div class="form-group">
                    <label>
                        File Type
                    </label>
                    <input type="text" class="form-control form-control-sm" name="file_type" placeholder="File Type" id="file_type" value="{{$record->file_type}}" />
                </div>

                <div class="form-group">
                    <label for="inputAddress">Image </label>
                    <div class="form-group file-edit-input-button">
                        <button class="btn btn-outline-primary" type="button" id="edit_design_image_btn" data-key="1">Select Image</button>
                        <input name="v_image[]" id="v_edit_image_1" type="file" class="hide v_edit_design_image" multiple="" />
                        <?php
                        $v_image = [];
                        if (isset($record->design) && $record->design != '') {
                            $v_image = json_decode($record->design);
                            if (json_last_error() !== 0) {
                                $v_image[] = $record->design;
                            }
                        }
                        ?>
                        <div id="v_edit_image_preview">
                            @if(isset($v_image) && !empty($v_image))
                                @foreach($v_image as $index => $image)
                                    @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                                        <?php
                                            $cnt = ($index >= 1) ? $index : '';
                                            $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                            $filename = str_replace(' ', '', $record->design_name) . ' ' . $cnt . '.' . $file_ext;
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'design');
                                            $download_url = SITE_URL . 'get-design-image/' . $image . '/' . $filename;
                                        ?>
                                        <div class="att-img-preview margin-top-5">
                                        @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                            <img src="{{$generate_url}}" style="display: inline-block; max-height: 50px; margin-top: 10px;  margin-left: 10px;">
                                        @endif
                                        <span class="attach-img-name ml-1"><a href="{{$download_url}}" download="{{$filename}}">{{$filename}}</a></span>
                                        <a href="javascript:void(0);" class="remove_sample ml-4" id="{{($index + 1)}}" data-fileid="{{($index + 1)}}" rel="{{$index}}" data-type="simple" data-id="{{$id}}" data-href="{{ ADMIN_URL }}design/remove-upload-image"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a></div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="inputAddress">Digitized File </label>
                    <div class="form-group file-digitized-edit-input-button">
                        <button class="btn btn-outline-primary" type="button" id="image_digitized_edit_upload_btn" data-key="1">Select Image</button>
                        <input name="v_digitized_image[]" id="v_digitized_edit_image_1" type="file" class="hide v_digitized_edit_image" multiple="" />
                        <?php
                        $v_image = [];
                        $digitized_status = [];
                        if (isset($record->digitized_file) && $record->digitized_file != '') {
                            $v_image = json_decode($record->digitized_file);
                            $digitized_status = json_decode($record->digitized_file_status);
                            if (json_last_error() !== 0) {
                                $v_image[] = $record->digitized_file;
                                $digitized_status[] = $record->digitized_file_status;
                            }
                        }
                        ?>
                        <div id="v_active_edit_image_preview">
                            @if(isset($v_image) && !empty($v_image))
                                @foreach($v_image as $index1 => $img)
                                    @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $img))
                                        <?php
                                            $cnt = ($index1 >= 1) ? $index1 : '';
                                            $file_ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
                                            $filename = str_replace(' ', '', $record->design_name) . '_digitized ' . $cnt . '.' . $file_ext;
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($img,'design');
                                            $download_url = SITE_URL . 'get-design-image/' . $img . '/' . $filename;
                                            $d_status = $digitized_status[$index1] == '1' ? 'checked' : '';
                                        ?>
                                        <div class="att-img-preview margin-top-5">
                                        @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                            <img src="{{$generate_url}}" style="display: inline-block; max-height: 50px; margin-top: 10px;  margin-left: 10px;">
                                        @endif
                                        <span class="attach-img-name ml-1"><a href="{{$download_url}}" download="{{$filename}}">{{$filename}}</a></span>
                                        <a href="javascript:void(0);" class="remove_sample ml-4" id="{{($index1 + 1)}}" data-fileid="{{($index1 + 1)}}" rel="{{$index1}}" data-type="digitized" data-id="{{$id}}" data-href="{{ ADMIN_URL }}design/remove-upload-image"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a>
                                        <label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 digitized_design_status">
                                            <input type="checkbox" name="digitized_status" rel="{{$index1}}" class="customer_sew_out switch change_digitizing_design_image_status digitized_edit_status" data-from="edit" data-href="{{ADMIN_URL}}design/change-upload-image-status" data-type="sample" data-id="{{$id}}" id="digitized_status" {{$d_status}} value="{{$digitized_status[$index1]}}">
                                            <span class="slider"></span>
                                        </label>
                                    </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        Status
                    </label>
                    <div class="form-group">
                        <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                            <input type="checkbox" name="is_active" class="customer_sew_out switch" id="is_active" @if(old('is_active', empty($record))) " "; @else @if($record->is_active == '1') checked="checked"; @endif @endif>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
        
                <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</i></button>
                <button type="button" class="btn btn-outline-danger mt-3" id="reset_form">Cancel</button>
            </div>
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
        if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
            for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                formData.append("v_application_images[]", attachmentFiles[i].file);
            }
            //attachmentFiles = [];
        }
        if (typeof activeFiles !== 'undefined' && activeFiles.length > 0) {
            for (var i = 0, len = activeFiles.length; i < len; i++) {
                formData.append("v_activeFiles[]", activeFiles[i].file);
            }
            //activeFiles = [];
        }
        if (typeof attachmentFilesStatus !== 'undefined' && attachmentFilesStatus.length > 0) {
            for (var i = 0, len = attachmentFilesStatus.length; i < len; i++) {
                formData.append("digitizing_status[]", attachmentFilesStatus[i].status);
            }
            //activeFiles = [];
        }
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
                        $('#v_active_edit_image_preview').empty();
                        $('#v_edit_image_preview').empty();
                        $('#v_image_preview').empty();
                        $('#v_active_image_preview').empty();
                        $('#edit-form').hide();
                        $('#add-form').show();
                        if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                            attachmentFiles = [];
                        }
                        if (typeof activeFiles !== 'undefined' && activeFiles.length > 0) {
                            activeFiles = [];
                        }
                        if (typeof attachmentFilesStatus !== 'undefined' && attachmentFilesStatus.length > 0) {
                            attachmentFilesStatus = [];
                        }
                        toastr.success('Design edited.', 'Success!');
                        $('#datatable_ajax').DataTable().ajax.reload();
                    } else {
                        //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                        $('#frmAdd_new').trigger("reset");
                        $('#v_active_edit_image_preview').empty();
                        $('#v_edit_image_preview').empty();
                        $('#v_image_preview').empty();
                        $('#v_active_image_preview').empty();
                        $('#edit-form').hide();
                        $('#add-form').show();
                        if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                            attachmentFiles = [];
                        }
                        if (typeof activeFiles !== 'undefined' && activeFiles.length > 0) {
                            activeFiles = [];
                        }
                        if (typeof attachmentFilesStatus !== 'undefined' && attachmentFilesStatus.length > 0) {
                            attachmentFilesStatus = [];
                        }
                        toastr.success('Design edited.', 'Success!');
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