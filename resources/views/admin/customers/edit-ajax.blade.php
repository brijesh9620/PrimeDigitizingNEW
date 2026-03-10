<div class="table-responsive mb-4">
    <form  action="{{action('Admin\CustomersController@anyEdit',array('id' => $id))}}" class="form-horizontal" id="frmEdit" method="POST">
        <input type="hidden" value="{{ action('Admin\CustomersController@getIndex') }}" name="redirect_url" id="redirect_url">
        <div class="form-group">
            <label for="inputAddress">Customer ID </label>
            <label class="pt5 ml-3">{{ $record->v_cust_id }}</label>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">First Name <span class="text-danger"> *</span></label>
                    <input type="text" class="form-control form-control-sm input-icon required alpha mr-1" name="v_firstname" placeholder="First Name" id="v_firstname" value="{{ $record->v_firstname }}"/>
                    @if ($errors->has('firstname'))
                    <span class="help-block help-block-error" >{{ $errors->first('firstname') }}</span>
                    @endif 
                </div>
            </div> 
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">Last Name <span class="text-danger"> *</span></label>
                    <input type="text" class="form-control form-control-sm input-icon required alpha" name="v_lastname" placeholder="Last Name" id="v_lastname" value="{{ $record->v_lastname }}"/>
                    @if ($errors->has('firstname'))
                    <span class="help-block help-block-error" >{{ $errors->first('firstname') }}</span>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="inputAddress">Email <span class="text-danger"> *</span></label>
            <input type="email" autocomplete="off" class="form-control form-control-sm input-icon required email" name="v_email" placeholder="Email" id="v_email" value="{{ $record->v_email }}"/>
            <div id="error_v_email" class="duplicate-error" style="display: none;color: #a94442;">The email has already been taken.</div>
            @if ($errors->has('email'))
            <span class="help-block help-block-error">{{ $errors->first('email') }}</span>
            @endif
        </div>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">Password </label>
                    <input type="password" class="form-control form-control-sm input-icon validate_password" name="password" id="password" placeholder="Password"/>
                </div>
            </div> 
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">Confirm Password </label>
                    <input type="password" class="form-control form-control-sm input-icon" name="cpassword" equalTo="password" placeholder="Confirm Password"/>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="inputState">Status <span class="text-danger"> *</span></label>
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

        <div class="form-group">
            <label for="inputAddress">Mobile </label>
            <input type="text" class="form-control form-control-sm digits error-next" placeholder="Phone" name="phone" value="{{ $record->v_phone }}" disabled="">
        </div>

        <div class="form-group">
            <label for="inputAddress">Company Name </label>
            <input type="text" class="form-control form-control-sm" placeholder="Company name" name="v_company_name" value="{{ $record->v_company_name }}" disabled=""> 
        </div>

        <div class="form-group">
            <label for="inputAddress">Cc Email </label>
            <input type="email" class="form-control form-control-sm" placeholder="Company Email" name="v_comp_email" value="{{ $record->v_comp_email }}" disabled="">
        </div>
        <?php
        $data = explode("$$", $record->v_address_line_1);
        $v_address_line_1 = '';
        $v_address_line_2 = '';
        $v_city = '';
        $v_state = '';
        $v_zipcode = '';
        if (count($data) > 1) {
            $record->v_address_line_1 = $data[0];
            $record->v_address_line_2 = ($data[1] ? $data[1] : '');
            $record->v_city = ($data[2] ?  $data[2] : '');
            $record->v_state = ($data[3] ? $data[3] : '');
            $record->v_zipcode = ($data[4] ? $data[4] : '');
        }
        ?>
        <div class="form-group">
            <label for="inputAddress">Address </label>
            <input type="text" class="form-control form-control-sm" placeholder="Address" name="v_address_line_1" value="{{ $record->v_address_line_1 }}" disabled="">
        </div>

        <div class="form-group">
            <label for="inputAddress">Work/Company Mobile </label>
            <input type="text" class="form-control form-control-sm" placeholder="Company Mobile" name="v_comp_phone" value="{{ $record->v_comp_phone }}" disabled="">
        </div>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">City </label>
                    <input type="text" class="form-control form-control-sm" placeholder="City" name="v_address_city" value="{{ $record->v_city }}" disabled="">
                </div>
            </div> 
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">State </label>
                    <input type="text" class="form-control form-control-sm" placeholder="State" name="v_address_state" value="{{ $record->v_state }}" disabled="">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">Zip </label>
                    <input type="text" class="form-control form-control-sm" placeholder="Zip code" name="v_address_zipcode" value="{{ $record->v_zipcode }}" disabled="">
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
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
                        toastr.success('Customer updated.', 'Success!');
                        $('#datatable_ajax').DataTable().ajax.reload();
                    } else {
                        //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                        $('#frmAdd_new').trigger("reset");
                        $('#edit-form').hide();
                        $('#add-form').show();
                        toastr.success('Customer updated.', 'Success!');
                        $('#datatable_ajax').DataTable().ajax.reload();
                    }
                } else if (data.success == "valid_error") {
                    $('.spinner-add-edit-form').hide();
                    $.each(data.errors, function (key, item){
                        $('#' + key).closest('.form-group').addClass('has-error');
                        $('#error_' + key).show();
                    });
                    if ($('.has-error .form-control').length > 0) {
                        $('html, body').animate({
                            scrollTop: $('.has-error .form-control').first().offset().top - 200
                        }, 1000);
                        $('.has-error .form-control').first().focus()
                    }
                }else {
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