<style>
    svg.feather-eye{
        position: absolute;
        top: 42px;
        right: 23px;
        color: #888ea8;
        fill: rgba(0, 23, 55, 0.08);
        width: 17px;
        cursor: pointer;
    }
</style>
<div class="table-responsive mb-4">
    <form  action="{{action('Admin\AdminUserController@anyEdit',array('id'=>$id))}}" class="form-horizontal" id="frmEdit" method="POST">
        <input type="hidden" value="{{ action('Admin\AdminUserController@getIndex') }}" name="redirect_url" id="redirect_url">
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">First Name <span class="text-danger"> *</span></label>
                    <input type="hidden" name="for" value="User" id="request_for">
                    <input type="text" class="form-control form-control-sm input-icon required alphanumeric" name="v_firstname" id="v_firstname" placeholder="First Name" value="{{ old('v_firstname', empty($record) ? '' : $record->v_firstname) }}">
                    @if ($errors->has('v_firstname'))
                    <span class="help-block help-block-error" >{{ $errors->first('v_firstname') }}</span>
                    @endif
                </div>
            </div> 
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">Last Name <span class="text-danger"> *</span></label>
                    <input type="text" class="form-control form-control-sm input-icon required alphanumeric" name="v_lastname" id="v_lastname" placeholder="Last Name" value="{{ old('v_lastname', empty($record) ? '' : $record->v_lastname) }}">
                    @if ($errors->has('v_lastname'))
                    <span class="help-block help-block-error" >{{ $errors->first('v_lastname') }}</span>
                    @endif 
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="inputAddress">Username <span class="text-danger"> *</span></label>
            <input type="text" class="form-control form-control-sm  input-icon required alpha" name="v_username" id="v_username" placeholder="Username" value="{{ old('v_username', empty($record) ? '' : $record->v_username) }}">
            @if ($errors->has('v_username'))
            <span class="help-block help-block-error" >{{ $errors->first('v_username') }}</span>
            @endif 
            <div id="error_v_username" class="duplicate-error " style="display: none;">Username already exits.</div>
        </div>

        <div class="form-group">
            <label for="inputAddress">Email </label>
            <input type="text" class="form-control form-control-sm input-icon email" name="v_email" placeholder="Email Address" id="v_email" value="{{ old('v_email', empty($record) ? '' : $record->v_email) }}"/>
            @if ($errors->has('v_email'))
            <span class="help-block help-block-error" >{{ $errors->first('v_email') }}</span>
            @endif 
            <div id="error_v_email" class="duplicate-error " style="display: none;">Email Id already exits.</div>
        </div>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">Password </label>
                    <input type="password" class="form-control form-control-sm input-icon validate_password" name="password" id="edit_password" placeholder="Password" />
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-password" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    @if ($errors->has('password'))
                    <span class="help-block help-block-error" >{{ $errors->first('password') }}</span>
                    @endif
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="inputAddress">Confirm Password </label>
                    <input type="password" class="form-control form-control-sm input-icon" name="cpassword" id="edit_cpassword" placeholder="Confirm password" equalTo="edit_password"/>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-ecpassword" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    @if ($errors->has('cpassword'))
                    <span class="help-block help-block-error" >{{ $errors->first('cpassword') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="type">User Type <span class="text-danger"> *</span></label>
            <select class="form-control form-control-sm input-icon required selectpicker" id="e_user_type" name="e_user_type"  placeholder="user type">
                <option value="">Select</option>
                <option value="Admin" @if(old('e_user_type', empty($record))) " "; @else @if($record->e_user_type == 'Admin') selected="selected"; @endif @endif>Admin</option>

                <option value="Designer" @if(old('e_user_type', empty($record))) " "; @else @if($record->e_user_type == 'Designer') selected="selected"; @endif @endif>Designer</option>

                <option value="Support" @if(old('e_user_type', empty($record))) " "; @else @if($record->e_user_type == 'Support') selected="selected"; @endif @endif>Support User</option>

                <option value="Quality Control" @if(old('e_user_type', empty($record))) " "; @else @if($record->e_user_type == 'Quality Control') selected="selected"; @endif @endif>Quality Control</option>

                <option value="Sampling User" @if(old('e_user_type', empty($record))) " "; @else @if($record->e_user_type == 'Sampling User') selected="selected"; @endif @endif>Sampling User</option>
                
                <option value="SEO" @if(old('e_user_type', empty($record))) " "; @else @if($record->e_user_type == 'SEO') selected="selected"; @endif @endif>SEO User</option>
            </select> 
            @if ($errors->has('e_user_type'))
            <span class="help-block help-block-error" >{{ $errors->first('e_user_type') }}</span>
            @endif                                 
        </div>

        <div class="form-group">
            <label for="inputState">Status <span class="text-danger"> *</span></label>
            <!--  <select class="form-control input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                <option value="">Select</option>
                <option value="{{ACTIVE_STATUS}}" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == ACTIVE_STATUS) selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                <option value="{{INACTIVE_STATUS}}" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == INACTIVE_STATUS) selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
            </select> -->
            <div class="form-group">
                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                    <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == ACTIVE_STATUS) checked="checked"; @endif @endif>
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

        $(document).on('keyup', "#edit-form #password", function () {

        });
    });
    $(document).on("click", "#toggle-password", function(){
        var type = $("#edit_password").attr('type');
        if (type == "password") {
            $("#edit_password").attr('type', 'text');
        } else {
            $("#edit_password").attr('type', 'password');
        }
    });
    $(document).on("click", "#toggle-ecpassword", function(){
        var type = $("#edit_cpassword").attr('type');
        if (type == "password") {
            $("#edit_cpassword").attr('type', 'text');
        } else {
            $("#edit_cpassword").attr('type', 'password');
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
                            toastr.success('User edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else {
                            //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('#add-form').show();
                            toastr.success('User edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                    } else {
                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(document).find(".validate_error").remove();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#frmEdit #' + key).closest('.form-group').addClass('has-error');
                                $('#frmEdit #' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#frmEdit #' + key).after('<span id="' + key + '_error" class="help-block help-block-error validate_error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Please try again later.', 'error!');
                        $('.spinner-add-edit-form').hide();
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
</script>