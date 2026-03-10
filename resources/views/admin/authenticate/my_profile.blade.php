@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .profile-userpic img{ border-radius: 0 !important; }
    .error-inner {color:red;}
    .duplicate-error{color:red;}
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
<div class="layout-px-spacing">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{$title}}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
        <li class="breadcrumb-item active"  aria-current="page"><a href="javascript:void(0);">{{$title}}</a></li>
    </ol>
</nav>
</div>
<div class="account-settings-container layout-top-spacing">
    <div class="account-content">
        <div class="scrollspy-example" data-spy="scroll" data-target="#account-settings-scroll" data-offset="-100">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                    <form role="form" class="section general-info" action="{{action('Admin\AuthenticateController@my_profile')}}" name="update_profile" class="form-horizontal" id="update_profile" method="post" onsubmit="return false;" enctype="multipart/form-data">
                        <div class="info">

                            <div class="row">
                                <div class="col-lg-6 offset-lg-3">
                                    <div class="row">
                                        <div class="col-lg-11 mx-auto">
                                            <h6 class="">My Profile</h6>
                                            <div class="row">
                                                <div class="col-xl-4 col-lg-12 col-md-12">
                                                    <div class="upload mt-4 pr-md-4">
                                                        <?php
                                                        $generate_url = '';
                                                        $class = 'hide';
                                                        if (Storage::disk('s3')->exists(USER_PROFILE_IMAGE_PATH . '/' . $records['v_profile_image']) && $records['v_profile_image'] != '') {
                                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($records['v_profile_image'], 'profile');
                                                            $class = '';
                                                        } else {
                                                            if (Storage::disk('s3')->exists(USER_PROFILE_IMAGE_PATH . '/default-image.png')) {
                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI('default-image.png', 'profile');
                                                            } else {
                                                                $generate_url = ASSET_URL . 'img/default-image.png';
                                                            }
                                                        }
                                                        ?>

                                                        <input type="file" name="v_profile_image" id="v_profile_image" class="dropify" data-default-file="{{$generate_url}}" /><br>
                                                        <div class="profile-upload-button" style="margin-top:15px; margin-left: 28px;">
                                                            <button class="btn btn-primary" type="button" id="file_trriger"><?php echo Storage::disk('s3')->exists(USER_PROFILE_IMAGE_PATH . '/' . $records['v_profile_image']) && $records['v_profile_image'] != '' ? 'Change' : 'Upload'; ?></button>

                                                            <!-- <button class="btn btn-primary" type="button" id="remove_image" style="display: {{  File::exists(USER_PROFILE_IMAGE_PATH.$records['v_profile_image']) && $records['v_profile_image'] !='' ? 'inline-block' : 'none' }};">Remove</button> -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-8 col-lg-12 col-md-12 mt-md-0 mt-4">
                                                    <div class="row">
                                                        <div class="col-md-12 mx-auto">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">First Name <span class="text-danger">*</span></label>
                                                                                <input type="text" value="{{ $records['v_firstname'] }}" name="v_firstname" placeholder="Your first name" class="form-control input-icon required aplha" id="v_firstname"/>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Last Name <span class="text-danger">*</span></label>
                                                                                <input type="text" value="{{ $records['v_lastname'] }}" name="v_lastname" placeholder="Your last name" class="form-control input-icon required alpha" id="v_lastname"/>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="address">Username <span class="text-danger">*</span></label>
                                                                        <input type="text" name="v_username" placeholder="Username" value="{{ $records['v_username'] }}" class="form-control input-icon required"/>
                                                                        <div id="error_v_username" class="duplicate-error" style="display: none;">Username Id already exits.</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="location">Email</label>
                                                                        <input type="text" name="v_email" placeholder="Your email id" value="{{ $records['v_email'] }}" class="form-control input-icon email" disabled/>
                                                                        <div id="error_v_email" class="duplicate-error" style="display: none;">Email Id already exits.</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @endif

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="country">Password </label>
                                                                        <input type="password" name="password_new" id="password_new" class="form-control password validate_password"/>
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-password" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                                        <br /> <span class="label label-sm label-danger">Note</span> Password will be changed only if entered.
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="country">Confirm Password</label>
                                                                        <input type="password" name="password_retype" class="form-control input-icon password" id="password_retype"  equalTo="password_new"/>
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-cpassword" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <button type="submit" class="btn btn-primary mt-3" id="profile-btn" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<!-- <div class="page-content-wrapper">
    <div class="page-content my-profile" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-user"></i>{{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <div class="form-body">
                    <form role="form"  action="{{action('Admin\AuthenticateController@my_profile')}}" name="update_profile" class="form-horizontal" id="update_profile" method="post" onsubmit="return false;">
                        {!! csrf_field() !!}
                        <div class="alert alert-success display-hide">
                            <span class="close" data-close="alert"></span>
                            Your personal information has been successfully updated.
                        </div>
                        <div class="alert alert-danger display-hide">
                            <span class="close" data-close="alert"></span>
                            You have some form errors. Please check below.
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3"> First Name<span class="redLabel">*</span></label>
                            <div class="col-md-4"><input type="text" value="{{ $records['v_firstname'] }}" name="v_firstname" placeholder="Your first name" class="form-control input-icon required aplha" id="v_firstname"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3">Last Name<span class="redLabel">*</span></label>
                            <div class="col-md-4"><input type="text" value="{{ $records['v_lastname'] }}" name="v_lastname" placeholder="Your last name" class="form-control input-icon required alpha" id="v_lastname"/></div>
                        </div>
                        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                        <div class="form-group">
                            <label class="control-label col-md-3">Username<span class="redLabel">*</span></label>
                            <div class="col-md-4"><input type="text" name="v_username" placeholder="Username" value="{{ $records['v_username'] }}" class="form-control input-icon required"/>
                                <div id="error_v_username" class="duplicate-error" style="display: none;">Username Id already exits.</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3">Email<span class="redLabel">*</span></label>
                            <div class="col-md-4"><input type="text" name="v_email" placeholder="Your email id" value="{{ $records['v_email'] }}" class="form-control input-icon required email"/>
                                <div id="error_v_email" class="duplicate-error" style="display: none;">Email Id already exits.</div>
                            </div>
                        </div>
                        @endif

                        <div class="form-group">
                            <label class="control-label col-md-3">Profile Picture
                            </label>
                            <div class="input-file-box col-md-8">
                                <div class="fileinput" data-provides="fileinput">

                                    <img  width="220px" src="<?php
if (File::exists(USER_PROFILE_IMAGE_PATH . $records['v_profile_image']) && $records['v_profile_image'] != '') {
    echo SITE_URL . USER_PROFILE_IMAGE_PATH . $records['v_profile_image'];
} else {
    echo SITE_URL . USER_PROFILE_IMAGE_PATH . 'default-image.png';
}
?>" class="img-responsive default_img_size" name="profileimg"  alt="" id="profile_pic" />

                                    <img  width="220px" src="{{ SITE_URL.USER_PROFILE_IMAGE_PATH.'default-image.png'}}" class="img-responsive default_img_size" id="defailt_profile_pic" style="display: none;"/>
                                </div>
                                <div class="clearfix"></div>
                                <div style="margin-top:20px">
                                    <button class="btn btn-default" type="button" id="file_trriger"><?php echo File::exists(USER_PROFILE_IMAGE_PATH . $records['v_profile_image']) && $records['v_profile_image'] != '' ? 'Change' : 'Select Image'; ?></button>

                                    <button class="btn btn-default" type="button" id="remove_image" style="display: {{  File::exists(USER_PROFILE_IMAGE_PATH.$records['v_profile_image']) && $records['v_profile_image'] !='' ? 'inline-block' : 'none' }};">Remove</button>
                                </div>


                                <input type="file" id="image_change" style="display: none;" />

                                <input type="hidden" id="user_profile_iamge" name="user_profile_iamge" value="<?php
if (File::exists(USER_PROFILE_IMAGE_PATH . $records['v_profile_image']) && $records['v_profile_image'] != '') {
    echo SITE_URL . USER_PROFILE_IMAGE_PATH . $records['v_profile_image'];
} else {
    echo '';
}
?>"/>

                                <input type="hidden" id="default_img" name="default_img" value="<?php
if (File::exists(USER_PROFILE_IMAGE_PATH . $records['v_profile_image']) && $records['v_profile_image'] != '') {
    echo '0';
} else {
    echo '1';
}
?>"/>
                                <input type="hidden" name="imgbase64" value=""  id="imgbase64" />
                                <input type="hidden" id="x" name="x" />
                                <input type="hidden" id="y" name="y" />
                                <input type="hidden" id="x2" name="x2" />
                                <input type="hidden" id="y2" name="y2" />
                                <input type="hidden" id="w" name="w" />
                                <input type="hidden" id="h" name="h" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3">Password</label>
                            <div class="col-md-4">
                                <input type="password" name="password_new" id="password_new" class="form-control password validate_password"/>
                                <br /> <span class="label label-sm label-danger">Note</span> Password will be changed only if entered.
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3">Confirm Password</label>
                            <div class="col-md-4"><input type="password" name="password_retype" class="form-control input-icon password" id="password_retype"  equalTo="password_new"/></div>
                        </div>
                        <div class="margiv-top-10 form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9">
                                    <button type="submit" class="btn blue-madison" id="profile-btn" >
                                        Save Changes
                                    </button>
                                    <a href="{{ ADMIN_URL }}dashboard" class="btn default">Cancel </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> -->
<script>
    $(document).ready(function () {
        $('#profile_pic').hide();
        handleProfileForm();
        $('#tab_2_visible').removeClass('tab_2_visible');
        var im = '<?php echo $records['v_profile_image']; ?>';
        if (im != '') {
            $('#up_img').hide();
            $('#change_img').show();
            $('#rmv_img').show();
        } else {
            $('#image_val').removeClass('thumbnail');
            $('#up_img').show();
            $('#change_img').hide();
            $('#rmv_img').hide();

        }
        $('#rmv_img').on('click', function () {
            $('#edit_img').hide();
            $('#up_img').show();
            $('#change_img').hide();
            $('#rmv_img').hide();
            $("#img_remove_flag").val("Yes");
        });
        $('#image_upload').on('change', function () {
            var t = $('#image_upload').val();
            $('#image_val').addClass('thumbnail');
            if (t != '') {
                $('#up_img').hide();
                $('#change_img').show();
                $('#rmv_img').show();
                $("#img_remove_flag").val("");
            }
            $("#img_div").attr('style', "display:block");
        });
        
        $(document).on("click", "#toggle-password", function(){
            var type = $("#password_new").attr('type');
            if (type == "password") {
                    $("#password_new").attr('type', 'text');
            } else {
                    $("#password_new").attr('type', 'password');
            }
        });
        $(document).on("click", "#toggle-cpassword", function(){
            var type = $("#password_retype").attr('type');
            if (type == "password") {
                    $("#password_retype").attr('type', 'text');
            } else {
                    $("#password_retype").attr('type', 'password');
            }
        });
    });
</script>
@stop
