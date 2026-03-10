<div class="table-responsive mb-4">
    <form role="form" method="post" class="form-horizontal" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\PriceController@anyEdit', ['id'=> $id] )}}" enctype="multipart/form-data">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="form-group">
                    <label>
                        Pricing Type <span class="text-danger"> *</span>
                    </label>
                    <select class="form-control form-control-sm input-icon selectpicker" id="e_price_type" name="e_price_type" placeholder="Pricing Type" disabled="disabled">
                        <option value="" >--Select--</option>
                        <option value="Embroidery Pricing" {{ $record->e_price_type == 'Embroidery Pricing' ? 'selected=""' : '' }}>Embroidery Pricing</option>
                        <option value="Vector Art Pricing" {{ $record->e_price_type == 'Vector Art Pricing' ? 'selected=""' : '' }}>Vector Art Pricing</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>
                        Application <span class="text-danger"> *</span>
                    </label>
                    <select class="form-control form-control-sm input-icon selectpicker" id="i_application_id" name="i_application_id" placeholder="Application" disabled="disabled">
                        <option value="" >--Select--</option>
                        @if($record->e_price_type == 'Embroidery Pricing')
                        @foreach($applications['embroidery'] as $key => $value)
                        <option value="{{ $key }}" {{  $key == $record->i_application_id ? 'selected=""' : '' }}>{{ $value }}</option>
                        @endforeach
                        @else 
                        @foreach($applications['vectorArt'] as $key => $value)
                        <option value="{{ $key }}" {{  $key == $record->i_application_id ? 'selected=""' : '' }}>{{ $value }}</option>
                        @endforeach
                        @endif

                    </select>
                </div>

                @if($record->e_price_type == 'Embroidery Pricing')
                <div class="form-group design-type-div">
                    <label>
                        Design Type <span class="text-danger"> *</span>
                    </label>
                    <select class="form-control form-control-sm input-icon selectpicker" id="e_design_type" name="e_design_type" placeholder="design type"  disabled="disabled">
                        <option value="" >--Select--</option>
                        <option value="Simple" {{ 'Simple' == $record->e_design_type ? 'selected=""' : '' }}>Simple</option>
                        <option value="Complex" {{  'Complex' == $record->e_design_type ? 'selected=""' : '' }}>Complex</option>
                    </select>
                </div>
                @endif  
                <div class="form-group sequence_div user-type-dropdown" id="sequence_div">
                    <label for="type">Sequence No. <span class="text-danger"> *</span></label>
                    <select class="form-control form-control-sm {{ ($record->type == 'Embroidery') ? 'required' : ''  }} selectpicker" id="sequence_no" name="sequence_no"  placeholder="Type">
                        <option value="">Select</option>
                        @if($application_count > 0)
                        @for ($i = 0; $i < $application_count; $i++)
                        <option value="{{$i + 1 }}" @if(old('sequence_no', empty($record))) " "; @else @if($record->sequence_no == ($i + 1)) selected="selected"; @endif @endif>{{$i + 1 }}</option>
                        @endfor
                        @endif
                    </select>
                    @if ($errors->has('sequence_no'))
                    <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                    @endif  
                </div>
                <div class="form-group">
                    <label>
                        Image
                    </label>
                    <div class="form-group">
                        <button class="btn btn-outline-primary" type="button" id="image_upload_btn_edit">Select Image</button>
                        <input name="v_image" id="v_image_edit" type="file" class="hide"  />
                        <?php
                        $generate_url = '';
                        if(Storage::disk('s3')->exists(PRICE_IMG_PATH . '/' . $record->v_image)) {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($record->v_image,'price');
                        }
                        ?>
                        <img src="{{ Storage::disk('s3')->exists(PRICE_IMG_PATH . '/' . $record->v_image)  ? $generate_url : 'hide'}}" id ="image_preview" style="display: block; width: 200px; margin-top: 10px;">
                    </div>
                </div>
                <div class="form-group">
                    <label>
                        Status
                    </label>
                    {{-- <select class="form-control input-icon selectpicker" id="e_status" name="e_status" placeholder="Status">
                        <option value="1" {{ $record->e_status == '1' ? 'selected=""' : '' }}>{{ACTIVE_STATUS}}</option>
                        <option value="0" {{ $record->e_status == '0' ? 'selected=""' : '' }}>{{INACTIVE_STATUS}}</option>
                    </select> --}}
                    <div class="form-group">
                        <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                            <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') checked="checked"; @endif @endif>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
                <div class="form-group design-wise-price">
                    <label>
                        Price (250x230)
                        <span class="text-danger"> * </span>
                    </label>
                    <?php $price = @json_decode($record->v_price, true); ?>
                    @foreach($turnaround as $key => $val)
                    <div class="price-row form-group">
                        <label>{{ $val }}:</label>
                        <input type="text" class="form-control number required" name="d_price[{{ $key }}]" placeholder="Price" id="d_price" maxlength="10" value="{{ $price[$key] }}"/>
                    </div>
                    @endforeach
                </div>
                
                <div class="form-group design-type-div {{$record->e_price_type == 'Embroidery Pricing' ? '' : 'hide'}}">
                    <label>
                        SewOut Price <span class="text-danger"> *</span>
                    </label>
                    <input type="text" class="form-control number required" name="sewout_price" placeholder="SewOut Price" id="sewout_price" maxlength="10" value="{{$record->sewout_price}}"/>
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
                        $('.selectpicker').selectpicker('refresh');
                        $('#edit-form').hide();
                        $('.form-content').hide();
                        $('#add-form').show();
                        toastr.success('Price setting edited.', 'Success!');
                        $('#datatable_ajax').DataTable().ajax.reload();
                    } else {
                        //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                        $('#frmAdd_new').trigger("reset");
                        $('.selectpicker').selectpicker('refresh');
                        $('#edit-form').hide();
                        $('.form-content').hide();
                        $('#add-form').show();
                        toastr.success('Price setting edited.', 'Success!');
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