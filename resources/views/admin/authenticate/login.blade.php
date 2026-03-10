@extends('admin.new-layouts.login')
@section('content')	
<!-- BEGIN LOGO -->

<!-- END LOGO -->
<div class="form-form">
    <div class="form-form-wrap">
        <div class="form-container">
            <div class="form-content form-login">
                <div class="logo">
                    <a href="{{ ADMIN_URL }}">
                        <img src="{{ ADMIN_ASSET_URL }}assets/img/logo-main.png" alt="" width="100" height="auto" />
                    </a>
                </div>
                <h1 class="mt-4">Sign In</h1>
                <p class="">Log in to your account to continue.</p>

                <form action="{{action('Admin\AuthenticateController@index')}}" id="login-form" name="loginFrm" class="login-form text-left" method="POST">
                    <div class="form">
                        
                        <?php
                        $msg = Session::get('message');
                        if ($msg) {
                            ?>
                            <!-- <div class="alert alert-danger">
                                <button type="button" class="close" data-close="alert"></button>
                                <span>{{ $msg }}</span>
                            </div> -->
                            <script type="text/javascript">
                                toastr.error('{{$msg}}', 'Error!');
                            </script>

                        <?php } ?>
                        <?php
                        $success_msg = Session::get('msg');
                        if ($success_msg) {
                            ?>
                            <!-- <div class="alert alert-success">
                                <button type="button" class="close" data-close="alert"></button>
                                {{ $success_msg }}
                            </div> -->
                            <script type="text/javascript">
                                toastr.success('{{$success_msg}}', 'Success!');
                            </script>
                        <?php } ?>
                        <input type="hidden" name="_token" id="_token" value="{!! csrf_token() !!}"/>
                        <div id="username-field" class="field-wrapper input">
                            <label for="username">EMAIL / USERNAME</label>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            <input class="form-control required" type="text" autocomplete="off" placeholder="Username or Email" id="v_email" name="v_email" />
                        </div>

                        <div id="password-field" class="field-wrapper input">
                            <div class="d-flex justify-content-between">
                                <label for="password">PASSWORD</label>
                                <a href="javascript:void(0);" id="forget-password">Forgot Password?</a>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            <input class="form-control required" type="password" autocomplete="off" placeholder="Password" name="password" id="password"/>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-password" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </div>
                        <div class="form-group remember-login mb-4">
                                    <div class="form-check">
                                        <label class="form-check-label text-grey-400" for="remember" >
                                            <input type="checkbox" class="form-check-input-styled-primary" id="remember" name="remember"> Remember me                                          
                                        </label>
                                    </div>
                        </div>
                        <div class="d-sm-flex justify-content-between">
                            <div class="field-wrapper">
                                <button type="submit" class="btn btn-primary" value="">Log In</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>                    
            <div class="form-forgot hide">
                <div class="form-content">
                    <div class="logo">
                        <a href="{{ ADMIN_URL }}">
                            <img src="{{ ADMIN_ASSET_URL }}assets/img/logo-main.png" alt="" width="100" height="auto" />
                        </a>
                    </div>

                    <h1 class="mt-4">Password Recovery</h1>
                    <p class="signup-link recovery">Enter your email and instructions will sent to you!</p>
                    <form action="{{action('Admin\AuthenticateController@forgot_password')}}" id="forget-form" name="forget-pass-form" class="forget-form text-left" method="POST" >
                        {!! csrf_field() !!}
                        <?php
                        $forget_msg = Session::get('forget_msg');
                        if ($forget_msg) {
                            ?>
                            <!-- <div class="alert alert-danger">
                                <button type="button" class="close" data-close="alert"></button>
                                <span>{{ $msg }}</span>
                            </div> -->
                            <script type="text/javascript">
                                toastr.success('{{$forget_msg}}', 'Success!');
                            </script>
                        <?php } ?>
                        <div id="username-field" class="field-wrapper input">
                            <label for="username">EMAIL / USERNAME</label>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            <input type="text" class="form-control required email" name="v_email" placeholder="Email" autocomplete="off" id="forget_v_email" />
                        </div>

                        <div class="d-sm-flex justify-content-between">

                            <div class="field-wrapper row">
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 text-center ">
                                    <button type="reset" class="btn btn-outline-primary" id="back-btn" value=""><i class="fa fa-angle-left"></i> Back</button>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 text-center mr-0 pr-0">
                                    <button type="submit" class="btn btn-primary" id="forget_btn" value="">Reset</button>
                                </div>
                            </div>
                        </div>
                    </form> 
                </div>                    
            </div>                    
        </div>
    </div>
</div>
@stop