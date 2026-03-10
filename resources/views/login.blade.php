@extends('layouts.default')

@section('css')

@stop

@section('js')
<script src="{{ SITE_URL }}front/js/login.js"></script>
<!-- <script src="{{ SITE_URL }}front/js/custom_validation.js"></script> -->
<script src='https://www.google.com/recaptcha/api.js'></script>
@stop

@section('content')

<?php
$data = getCurrentControllerAction();
$param = last(explode('/', url()->current()));
$explode_data = explode("||", $data);
$curr_controller = $explode_data[0];
$curr_action = $explode_data[1];
?>

<section class="login-bg login-page inner-page" style="background: url({{ $image }}) no-repeat top center; background-size: 100% 100%;">
    <input type="hidden" name="image" id="image" value="{{$image}}">
        <div class="inner-content">
            <div class="container">
                <!-- Alert Message -->
                <div class="row">

                    <div class="col-12">
                    </div>
                </div>
                <!-- End Alert Message -->
                <!-- Content -->
                <div class="login-content">
                    <div class="loginPopups">
                        <div class="login-forms-box signinactive">                        
                            <!-- Sign in form -->
                            <div class="login-form-box login-signup-section inner form-signin" id="login_block">
                                <!-- Logo -->
                                <a href="{{ SITE_URL }}" class="theme-logo"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>
                                <!-- End Logo -->
                                <h1 class="heading">Sign in</h1>
                                <!-- links -->
                                <ul class="signup-link">
                                    @if(($curr_controller == 'Authenticate' && in_array($curr_action, ['index', 'forgotPassword'])) || $param == 'login')
                                    <li class="signupf">New user?<a class="btn-link to-signup" href="javascript:void(0);" id="signup">Create an account</a></li>
                                    @elseif($curr_controller == 'Authenticate' && $curr_action=='signup')
                                    <li class="signupf">Already have an account?<a class="btn-link to-signin" href="{{ SITE_URL }}login">Sign in</a></li>
                                    @endif
                                </ul>
                                <!-- End links -->  
                                <!-- Form Alert Message -->
                                @if(Session::has('login_error'))
                                <div class="Metronic-alerts alert alert-danger fade in show">

                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM6.10258 4.92413L13.0759 11.8975C12.7513 12.353 12.3531 12.7512 11.8976 13.0758L4.92425 6.10246C5.2489 5.64724 5.64713 5.24929 6.10258 4.92496V4.92413Z" fill="#DE350B"/>
                                        </svg>
                                        <h6 class="message">{!!Session::get('login_error')!!}</h6>
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.99987 4.82166L10.1249 0.696655L11.3032 1.87499L7.1782 5.99999L11.3032 10.125L10.1249 11.3033L5.99987 7.17832L1.87487 11.3033L0.696533 10.125L4.82153 5.99999L0.696533 1.87499L1.87487 0.696655L5.99987 4.82166Z" fill="#0E0E0E"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                @endif
                                @if(Session::has('login_success'))
                                <div class="Metronic-alerts alert alert-success fade in show">

                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM8.16925 12.3333L4.63341 8.79746L5.81175 7.61913L8.16925 9.97663L12.8826 5.26246L14.0617 6.44079L8.16925 12.3333Z" fill="#00875A"/>
                                        </svg>
                                        <h6 class="message">{!!Session::get('login_success')!!}</h6>
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.99987 4.82166L10.1249 0.696655L11.3032 1.87499L7.1782 5.99999L11.3032 10.125L10.1249 11.3033L5.99987 7.17832L1.87487 11.3033L0.696533 10.125L4.82153 5.99999L0.696533 1.87499L1.87487 0.696655L5.99987 4.82166Z" fill="#0E0E0E"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                @endif

                                @if(Session::has('signup_message'))
                                <div class="Metronic-alerts alert show alert-success fade in show">
                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM8.16925 12.3333L4.63341 8.79746L5.81175 7.61913L8.16925 9.97663L12.8826 5.26246L14.0617 6.44079L8.16925 12.3333Z" fill="#00875A"/>
                                        </svg>
                                        <h6 class="message signup_message">{!!Session::get('signup_message')!!}</h6>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                @endif
                                <!--                                <div class="Metronic-alerts alert show alert-success fade in hide" id="signup_message">
                                                                    <div class="alert-inner d-flex flex-wrap">
                                                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM8.16925 12.3333L4.63341 8.79746L5.81175 7.61913L8.16925 9.97663L12.8826 5.26246L14.0617 6.44079L8.16925 12.3333Z" fill="#00875A"/>
                                                                        </svg>
                                                                        <h6 class="message signup_message">You have successfully registered. Please check your registered email for email verification.</h6>
                                                                    </div>
                                                                    <div class="alert-bd-line"></div>
                                                                </div>-->
                                <div class="Metronic-alerts alert show alert-danger fade in hide" id="login_error_inactive">
                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM6.10258 4.92413L13.0759 11.8975C12.7513 12.353 12.3531 12.7512 11.8976 13.0758L4.92425 6.10246C5.2489 5.64724 5.64713 5.24929 6.10258 4.92496V4.92413Z" fill="#DE350B"/>
                                        </svg>
                                        <h6 class="message signup_message">Your account is inactivated. To reactivate your account email us at support@primedigitizing.com.</h6>
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.99987 4.82166L10.1249 0.696655L11.3032 1.87499L7.1782 5.99999L11.3032 10.125L10.1249 11.3033L5.99987 7.17832L1.87487 11.3033L0.696533 10.125L4.82153 5.99999L0.696533 1.87499L1.87487 0.696655L5.99987 4.82166Z" fill="#0E0E0E"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                <div class="Metronic-alerts alert show alert-danger fade in hide" id="login_error_deleted">
                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM6.10258 4.92413L13.0759 11.8975C12.7513 12.353 12.3531 12.7512 11.8976 13.0758L4.92425 6.10246C5.2489 5.64724 5.64713 5.24929 6.10258 4.92496V4.92413Z" fill="#DE350B"/>
                                        </svg>
                                        <h6 class="message signup_message">Your account deleted by admin, For more details please contact administrator.</h6>
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.99987 4.82166L10.1249 0.696655L11.3032 1.87499L7.1782 5.99999L11.3032 10.125L10.1249 11.3033L5.99987 7.17832L1.87487 11.3033L0.696533 10.125L4.82153 5.99999L0.696533 1.87499L1.87487 0.696655L5.99987 4.82166Z" fill="#0E0E0E"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                <div class="Metronic-alerts alert show alert-danger fade in hide" id="login_error">
                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM6.10258 4.92413L13.0759 11.8975C12.7513 12.353 12.3531 12.7512 11.8976 13.0758L4.92425 6.10246C5.2489 5.64724 5.64713 5.24929 6.10258 4.92496V4.92413Z" fill="#DE350B"/>
                                        </svg>
                                        <h6 class="message signup_message">{{ERR_PWS}}</h6>
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.99987 4.82166L10.1249 0.696655L11.3032 1.87499L7.1782 5.99999L11.3032 10.125L10.1249 11.3033L5.99987 7.17832L1.87487 11.3033L0.696533 10.125L4.82153 5.99999L0.696533 1.87499L1.87487 0.696655L5.99987 4.82166Z" fill="#0E0E0E"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                <div class="Metronic-alerts alert show alert-success fade in hide" id="forgot_pass_message">
                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM8.16925 12.3333L4.63341 8.79746L5.81175 7.61913L8.16925 9.97663L12.8826 5.26246L14.0617 6.44079L8.16925 12.3333Z" fill="#00875A"/>
                                        </svg>
                                        <h6 class="message signup_message">{{PWD_SENT}}</h6>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                <!-- End Form Alert Message -->
                                <form class="form-ac" action="{{ SITE_URL }}login" method="post" name="loginFrm" id="loginFrm" onsubmit="return false;">
                                    <div class="form-row">
                                        <input type="hidden" name="tz" id="tz">
                                            <label class="col-form-label">Email address<span class="text-danger">*</span></label>
                                            <input name="username" type="text" value="" id="login_username" placeholder="Email address" class="form-control required email" />
                                            @if ($errors->has('username'))  
                                            <span class="help-block help-block-error">Please enter email.</span>
                                            @endif
                                    </div>
                                    <div class="form-row">
                                        <label class="col-form-label">Password<span class="text-danger">*</span></label>
                                        <input name="password" type="password" value="" id="login_password" placeholder="password" class="form-control required" />
                                        <i class="fa fa-eye togglePassword" id="togglePassword"></i>
                                        @if ($errors->has('password'))
                                        <span class="help-block help-block-error login_valid_error">Please enter password.</span>
                                        @endif
                                    </div>
                                    <div class="lost-password-link">
                                        <a href="javascript:void(0);" class="forgot-pass-link to-forgotpass" id="forget_password">Forgot password?</a>
                                    </div><br>
                                    
                                    <div class="form-check form-check-inline " id="remember_login">
                                        <input type="checkbox" class="form-check-input-styled" id="remember" name="remember">
                                        <label class="form-check-label col-form-label" for="remember">Remember me</label>
                                    </div>
                                    
                                    {{-- <div class="form-group">
                                        <div class="form-check form-check-inline mb-3">
                                            <label class="form-check-label">
                                                <input type="checkbox" class="form-check-input-styled-primary" name="remember">Remember me?
                                            </label>
                                        </div>
                                    </div> --}}
                                    <div class="form-row submit-row">
                                        <input name="" type="submit" id="login_btn" value="Log in" class="btn btn-primary btn-block">
                                    </div>
                                    <div class="other-login-way">
                                        @if($records['is_google_signin'] == 1 || $records['is_facebook_signin'] == 1 || $records['is_apple_signin'] == 1)
                                        <h6>Or sign in with:</h6>
                                        @endif

                                        @if($records['is_google_signin'] == 1)
                                        <a href="{{ SITE_URL }}login/google" class="btn btn-secondary google">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6.1027 11.4604L5.61537 13.2796L3.83423 13.3173C3.30193 12.33 3 11.2004 3 10C3 8.83923 3.2823 7.7446 3.78269 6.78076H3.78307L5.36879 7.07148L6.06343 8.64768C5.91804 9.07154 5.8388 9.52654 5.8388 10C5.83886 10.5138 5.93193 11.0062 6.1027 11.4604Z" fill="#FBBB00"/>
                                                <path d="M16.8777 8.69238C16.9581 9.11583 17 9.55314 17 10.0001C17 10.5012 16.9473 10.9901 16.8469 11.4616C16.5062 13.0662 15.6158 14.4674 14.3823 15.4589L14.3819 15.4585L12.3846 15.3566L12.1019 13.592C12.9204 13.112 13.56 12.3608 13.897 11.4616H10.1539V8.69238H13.9516H16.8777Z" fill="#518EF8"/>
                                                <path d="M14.3819 15.4585L14.3823 15.4589C13.1827 16.4231 11.6588 17 10 17C7.33423 17 5.01654 15.5101 3.83423 13.3174L6.10269 11.4604C6.69384 13.0381 8.21576 14.1612 10 14.1612C10.7669 14.1612 11.4854 13.9539 12.1019 13.592L14.3819 15.4585Z" fill="#28B446"/>
                                                <path d="M14.468 4.61153L12.2003 6.46806C11.5623 6.06923 10.808 5.83883 9.99997 5.83883C8.17535 5.83883 6.62495 7.01343 6.06342 8.64769L3.78304 6.78077H3.78265C4.94766 4.53461 7.29458 3 9.99997 3C11.6984 3 13.2557 3.60501 14.468 4.61153Z" fill="#F14336"/>
                                            </svg>Continue with Google
                                        </a>
                                        @endif
                                        @if($records['is_facebook_signin'] == 1)
                                        <a href="{{ SITE_URL }}login/facebook" class="btn facebook">
                                            <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.335 17.5V11.695H15.2792L15.57 9.43833H13.335V7.99833C13.335 7.345 13.5167 6.89917 14.4533 6.89917H15.6483V4.88083C15.0698 4.81945 14.4884 4.78969 13.9067 4.79167C12.1842 4.79167 11.005 5.84333 11.005 7.775V9.43833H9.05667V11.695H11.005V17.5H3.83333C3.61232 17.5 3.40036 17.4122 3.24408 17.2559C3.0878 17.0996 3 16.8877 3 16.6667V3.33333C3 3.11232 3.0878 2.90036 3.24408 2.74408C3.40036 2.5878 3.61232 2.5 3.83333 2.5H17.1667C17.3877 2.5 17.5996 2.5878 17.7559 2.74408C17.9122 2.90036 18 3.11232 18 3.33333V16.6667C18 16.8877 17.9122 17.0996 17.7559 17.2559C17.5996 17.4122 17.3877 17.5 17.1667 17.5H13.335Z" fill="white"/>
                                            </svg>Continue with Facebook
                                        </a>
                                        @endif
                                        @if($records['is_apple_signin'] == 1)
                                        <a href="{{ SITE_URL }}login/apple" class="btn apple">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.68666 6.0185C8.95666 6.0185 7.82666 5.1885 6.63666 5.2185C5.06666 5.2385 3.62666 6.1285 2.81666 7.5385C1.18666 10.3685 2.39666 14.5485 3.98666 16.8485C4.76666 17.9685 5.68666 19.2285 6.90666 19.1885C8.07666 19.1385 8.51666 18.4285 9.93666 18.4285C11.3467 18.4285 11.7467 19.1885 12.9867 19.1585C14.2467 19.1385 15.0467 18.0185 15.8167 16.8885C16.7067 15.5885 17.0767 14.3285 17.0967 14.2585C17.0667 14.2485 14.6467 13.3185 14.6167 10.5185C14.5967 8.1785 16.5267 7.0585 16.6167 7.0085C15.5167 5.3985 13.8267 5.2185 13.2367 5.1785C11.6967 5.0585 10.4067 6.0185 9.68666 6.0185ZM12.2867 3.6585C12.9367 2.8785 13.3667 1.7885 13.2467 0.708496C12.3167 0.748496 11.1967 1.3285 10.5267 2.1085C9.92666 2.7985 9.40666 3.9085 9.54666 4.9685C10.5767 5.0485 11.6367 4.4385 12.2867 3.6585Z" fill="white"/>
                                            </svg>Continue with Apple
                                        </a>
                                        @endif
                                    </div>
                                </form>
                            </div>
                            <!-- End Sign in form -->

                            <!-- Sign up form -->
                            <div class="login-form-box login-signup-section inner form-signup hide" id="signup_block">
                                <!-- Logo -->
                                <a href="{{ SITE_URL }}" class="theme-logo"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>
                                <!-- End Logo -->
                                <h1 class="heading">Create an account</h1>
                                <!-- links -->
                                <ul class="signup-link">
                                    <li class="signinf">Already have an account?<a class="btn-link to-signin" href="javascript:void(0);" id="signin">Sign in</a></li>
                                </ul>
                                <!-- End links -->
                                <!-- Form Alert Message -->
                                @if(Session::has('signup_message'))
                                <div class="Metronic-alerts alert alert-success fade in show">
                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM8.16925 12.3333L4.63341 8.79746L5.81175 7.61913L8.16925 9.97663L12.8826 5.26246L14.0617 6.44079L8.16925 12.3333Z" fill="#00875A"/>
                                        </svg>
                                        <h6 class="message">{!!Session::get('signup_message')!!}</h6>
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.99987 4.82166L10.1249 0.696655L11.3032 1.87499L7.1782 5.99999L11.3032 10.125L10.1249 11.3033L5.99987 7.17832L1.87487 11.3033L0.696533 10.125L4.82153 5.99999L0.696533 1.87499L1.87487 0.696655L5.99987 4.82166Z" fill="#0E0E0E"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                @endif
                                <div class="Metronic-alerts alert show alert-success fade in hide" id="signup_message">
                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM8.16925 12.3333L4.63341 8.79746L5.81175 7.61913L8.16925 9.97663L12.8826 5.26246L14.0617 6.44079L8.16925 12.3333Z" fill="#00875A"/>
                                        </svg>
                                        <h6 class="message signup_message">You have successfully registered. Please check your registered email for email verification.</h6>
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.99987 4.82166L10.1249 0.696655L11.3032 1.87499L7.1782 5.99999L11.3032 10.125L10.1249 11.3033L5.99987 7.17832L1.87487 11.3033L0.696533 10.125L4.82153 5.99999L0.696533 1.87499L1.87487 0.696655L5.99987 4.82166Z" fill="#0E0E0E"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                <!-- End Form Alert Message -->

                                <form class="form-ac" action="{{ SITE_URL }}signup" method="POST" name="signupFrm" id="signupFrm" onsubmit="return false;">
                                    
                                    <div class="two-row">
                                        <div class="form-row">
                                            <label class="col-form-label">First name<span class="text-danger">*</span></label>
                                            <input name="firstname" type="text" id="firstname" placeholder="First name" class="form-control required alphanumericspace" value="{{Request::old('firstname')}}">
                                                @if ($errors->has('firstname'))
                                                <span class="help-block help-block-error" id="firstname_error">{{ $errors->first('firstname') }}</span>
                                                @endif
                                        </div>

                                        <div class="form-row">
                                            <label class="col-form-label">Last name<span class="text-danger">*</span></label>
                                            <input name="lastname" id="lastname" type="text" placeholder="Last name" class="form-control required alphanumericspace" value="{{ Request::old('lastname', '') }}">
                                                @if ($errors->has('lastname'))
                                                <span class="help-block help-block-error">{{ $errors->first('lastname') }}</span>
                                                @endif
                                        </div> 
                                    </div>
                                    <div class="form-row">
                                        <label class="col-form-label">Email address<span class="text-danger">*</span></label>
                                        <input name="email" type="email" id="email" placeholder="Email address" class="form-control required email" autocomplete="off" value="{{ old('email', '') }}">
                                            @if ($errors->has('email'))
                                            <span class="help-block help-block-error">{{ $errors->first('email') }}</span>
                                            @endif
                                    </div>
                                    <!--
                                    <div class="form-row">
                                        <label class="col-form-label">Username<span class="text-danger">*</span></label>
                                        <input name="username" type="text" id="username" placeholder="Username" class="form-control required" autocomplete="off" value="{{ old('username', '') }}">
                                        @if ($errors->has('username'))
                                        <span class="help-block help-block-error" id="username_error">{{ $errors->first('username') }}</span>
                                        @endif
                                    </div>
                                    -->

                                    <div class="form-row">
                                        <label class="col-form-label">Password<span class="text-danger">*</span></label>
                                        <input name="password" type="password" placeholder="Password" class="form-control required" autocomplete="off" id="password" />
                                        <i class="fa fa-eye togglePassword" id="signup_passwordToggle"></i>
                                        @if ($errors->has('password'))
                                        <span class="help-block help-block-error" id="password_error">{{ $errors->first('password') }}</span>
                                        @endif
                                    </div>
                                    <div class="form-inline recaptcha-row">
                                        <div class="g-recaptcha" data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}" style="text-align: center"> </div>
                                        @if ($errors->has('g-recaptcha-response'))
                                        <span class="help-block help-block-error">Please ensure that you are a human! </span>
                                        @endif
                                    </div>
                                    <div class="form-row submit-row">
                                        <input name="signup" type="submit" value="Sign up" class="btn btn-primary btn-block" id="signup_btn">
                                    </div>
                                    <div class="other-login-way">
                                        @if($records['is_google_signin'] == 1 || $records['is_facebook_signin'] == 1 || $records['is_apple_signin'] == 1)
                                        <h6>Or sign in with:</h6>
                                        @endif
                                        @if($records['is_google_signin'] == 1)
                                        <a href="{{ SITE_URL }}login/google" class="btn btn-secondary google">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6.1027 11.4604L5.61537 13.2796L3.83423 13.3173C3.30193 12.33 3 11.2004 3 10C3 8.83923 3.2823 7.7446 3.78269 6.78076H3.78307L5.36879 7.07148L6.06343 8.64768C5.91804 9.07154 5.8388 9.52654 5.8388 10C5.83886 10.5138 5.93193 11.0062 6.1027 11.4604Z" fill="#FBBB00"/>
                                                <path d="M16.8777 8.69238C16.9581 9.11583 17 9.55314 17 10.0001C17 10.5012 16.9473 10.9901 16.8469 11.4616C16.5062 13.0662 15.6158 14.4674 14.3823 15.4589L14.3819 15.4585L12.3846 15.3566L12.1019 13.592C12.9204 13.112 13.56 12.3608 13.897 11.4616H10.1539V8.69238H13.9516H16.8777Z" fill="#518EF8"/>
                                                <path d="M14.3819 15.4585L14.3823 15.4589C13.1827 16.4231 11.6588 17 10 17C7.33423 17 5.01654 15.5101 3.83423 13.3174L6.10269 11.4604C6.69384 13.0381 8.21576 14.1612 10 14.1612C10.7669 14.1612 11.4854 13.9539 12.1019 13.592L14.3819 15.4585Z" fill="#28B446"/>
                                                <path d="M14.468 4.61153L12.2003 6.46806C11.5623 6.06923 10.808 5.83883 9.99997 5.83883C8.17535 5.83883 6.62495 7.01343 6.06342 8.64769L3.78304 6.78077H3.78265C4.94766 4.53461 7.29458 3 9.99997 3C11.6984 3 13.2557 3.60501 14.468 4.61153Z" fill="#F14336"/>
                                            </svg>Continue with Google
                                        </a>
                                        @endif
                                        @if($records['is_facebook_signin'] == 1)
                                        <a href="{{ SITE_URL }}login/facebook" class="btn facebook">
                                            <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.335 17.5V11.695H15.2792L15.57 9.43833H13.335V7.99833C13.335 7.345 13.5167 6.89917 14.4533 6.89917H15.6483V4.88083C15.0698 4.81945 14.4884 4.78969 13.9067 4.79167C12.1842 4.79167 11.005 5.84333 11.005 7.775V9.43833H9.05667V11.695H11.005V17.5H3.83333C3.61232 17.5 3.40036 17.4122 3.24408 17.2559C3.0878 17.0996 3 16.8877 3 16.6667V3.33333C3 3.11232 3.0878 2.90036 3.24408 2.74408C3.40036 2.5878 3.61232 2.5 3.83333 2.5H17.1667C17.3877 2.5 17.5996 2.5878 17.7559 2.74408C17.9122 2.90036 18 3.11232 18 3.33333V16.6667C18 16.8877 17.9122 17.0996 17.7559 17.2559C17.5996 17.4122 17.3877 17.5 17.1667 17.5H13.335Z" fill="white"/>
                                            </svg>Continue with Facebook
                                        </a>
                                        @endif
                                        @if($records['is_apple_signin'] == 1)
                                        <a href="{{ SITE_URL }}login/apple" class="btn apple">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.68666 6.0185C8.95666 6.0185 7.82666 5.1885 6.63666 5.2185C5.06666 5.2385 3.62666 6.1285 2.81666 7.5385C1.18666 10.3685 2.39666 14.5485 3.98666 16.8485C4.76666 17.9685 5.68666 19.2285 6.90666 19.1885C8.07666 19.1385 8.51666 18.4285 9.93666 18.4285C11.3467 18.4285 11.7467 19.1885 12.9867 19.1585C14.2467 19.1385 15.0467 18.0185 15.8167 16.8885C16.7067 15.5885 17.0767 14.3285 17.0967 14.2585C17.0667 14.2485 14.6467 13.3185 14.6167 10.5185C14.5967 8.1785 16.5267 7.0585 16.6167 7.0085C15.5167 5.3985 13.8267 5.2185 13.2367 5.1785C11.6967 5.0585 10.4067 6.0185 9.68666 6.0185ZM12.2867 3.6585C12.9367 2.8785 13.3667 1.7885 13.2467 0.708496C12.3167 0.748496 11.1967 1.3285 10.5267 2.1085C9.92666 2.7985 9.40666 3.9085 9.54666 4.9685C10.5767 5.0485 11.6367 4.4385 12.2867 3.6585Z" fill="white"/>
                                            </svg>Continue with Apple
                                        </a>
                                        @endif
                                    </div>
                                </form>
                            </div>
                            <!-- End Sign up form -->

                            <!-- Forgot password form -->
                            <div class="login-form-box forgotPass-form form-content inner hide" id="forget_password_block">
                                <!-- Logo -->
                                <a href="{{ SITE_URL }}" class="theme-logo"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>
                                <!-- End Logo -->
                                <h2>Forgot password?</h2>
                                <p>Enter the email you're using for your account.</p>
                                <!-- Form Alert Message -->
                                <div class="Metronic-alerts alert show alert-success fade in hide" id="forgot_pass_message">
                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM8.16925 12.3333L4.63341 8.79746L5.81175 7.61913L8.16925 9.97663L12.8826 5.26246L14.0617 6.44079L8.16925 12.3333Z" fill="#00875A"/>
                                        </svg>
                                        <h6 class="message signup_message">{{PWD_SENT}}</h6>
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.99987 4.82166L10.1249 0.696655L11.3032 1.87499L7.1782 5.99999L11.3032 10.125L10.1249 11.3033L5.99987 7.17832L1.87487 11.3033L0.696533 10.125L4.82153 5.99999L0.696533 1.87499L1.87487 0.696655L5.99987 4.82166Z" fill="#0E0E0E"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>

                                <div class="Metronic-alerts alert show alert-danger fade in hide" id="forgot_pass_message_error">
                                    <div class="alert-inner d-flex flex-wrap">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM6.10258 4.92413L13.0759 11.8975C12.7513 12.353 12.3531 12.7512 11.8976 13.0758L4.92425 6.10246C5.2489 5.64724 5.64713 5.24929 6.10258 4.92496V4.92413Z" fill="#DE350B"/>
                                        </svg>
                                        <h6 class="message signup_message">{{INVALID_EMAIL}}</h6>
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M5.99987 4.82166L10.1249 0.696655L11.3032 1.87499L7.1782 5.99999L11.3032 10.125L10.1249 11.3033L5.99987 7.17832L1.87487 11.3033L0.696533 10.125L4.82153 5.99999L0.696533 1.87499L1.87487 0.696655L5.99987 4.82166Z" fill="#0E0E0E"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="alert-bd-line"></div>
                                </div>
                                <form class="form-ac" action="{{ SITE_URL }}forgot-password"  method="post" id="forgotPasswordFrm" onsubmit="return false;">
                                    <div class="form-row">
                                        <label class="col-form-label">Email address<span class="text-danger">*</span></label>
                                        <input name="v_email" type="text" id="forget_email" placeholder="Email address" class="form-control required email">
                                    </div>
                                    <div class="lost-password-link">
                                        <a href="javascript:void(0);" class="back-to-login to-signin" id="signin">Go back to sign in</a>
                                    </div>
                                    <div class="form-row submit-row">
                                        <input name="Submit" type="submit" value="Continue" class="btn btn-primary btn-block" id="forget_password_btn">
                                    </div>
                                </form>
                            </div>
                            <!-- Forgot password form -->     

                            <!-- Mailbox form -->
                            <div class="login-form-box form-content inner hide" id="mailbox_block">
                                <!-- Logo -->
                                <a href="{{ SITE_URL }}" class="theme-logo"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>
                                <!-- End Logo -->
                                <h2>Check your mailbox</h2>
                                <p>We've sent password reset instructions to your email address. If no email is received within ten minutes, check that the submitted address is correct.</p>
                                <form class="form-ac" action="{{ SITE_URL }}login" method="get" name="loginFrm1" id="loginFrm1">
                                    <div class="form-row submit-row">
                                        <input name="Submit" type="button" id="mailbox_link" value="Sign in" class="btn btn-primary btn-block">
                                    </div>
                                </form>
                            </div>
                            <!-- Mailbox form -->
                        </div>
                    </div>
                </div>
                <!-- End Content -->
            </div>
        </div>
</section>

<div id="InactiveModel" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message text-center">
                <div class="card-header header-elements-inline">
                    <h6 class="card-title">Reactivate Account!</h6>
                </div>
                <div class="modal-body">
                    <p> Your account is inactivated. To reactivate your account email us at <a href="mailto:support@primedigitizing.com">support@primedigitizing.com</a></p>
                </div>
                <div class="footer-section">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .recaptcha-row{
        padding-top: 10px;
    }
</style>
@if(Session::has('sign_up_error'))
<script type="text/javascript">
    $("#signin").trigger('click');</script>
@endif
<script>
    $(document).ready(function () {
    @if (Session::has('signup_message') || Session::has('login_error'))
            $('html, body').animate({scrollTop: $('#login-signup-section').offset().top - 50}, 700);
    @endif

    var offset = new Date().getTimezoneOffset();
    var zone = moment.tz.guess(); // "America/Los_Angeles"
    var tzstring = moment.tz(zone).format("z"); // either "PST" or "PDT", depending on when run
    var url = '{{ SITE_URL }}login/set/' + offset;
    var token = '<?php echo csrf_token() ?>';
    jQuery("#tz").val(offset);
    $.ajax({
    type:'POST',
            url:url,
            data:{_token:token, tz:offset, tzstring:tzstring},
            success:function(data) {
            
            }
    });
    });
    $(document).on("click", "#signup", function(e){
    $("#signup_btn").removeClass('disabled');
    $("#login_password").attr('type', 'password');
    $("#password").attr('type', 'password');
    //$("#confirmpassword").attr('type', 'password');
    $("#signupFrm").trigger("reset");
    $(".help-block").remove();
    $('#login_block').addClass('hide');
    $('.login-forms-box').addClass('signupactive');
    $("#forget_password_block").addClass('hide');
    $("#mailbox_block").addClass('hide');
    $("#signup_block").removeClass('hide');
    $('.login-forms-box').removeClass('signinactive');
    $('.login-forms-box').removeClass('forgetactive');
    $("#signup_block").show();
    return false;
    });
    $(document).on("click", "#signin", function(){
    $("#login_btn").removeClass('disabled');
    $("#login_password").attr('type', 'password');
    $("#password").attr('type', 'password');
    //$("#confirmpassword").attr('type', 'password');
    $("#loginFrm").trigger("reset");
    $(".help-block").remove();
    $("#signup_block").addClass('hide');
    $('.login-forms-box').addClass('signinactive');
    $("#forget_password_block").addClass('hide');
    $("#mailbox_block").addClass('hide');
    $('#login_block').removeClass('hide');
    $('.login-forms-box').removeClass('signupactive');
    $('.login-forms-box').removeClass('forgetactive');
    return false;
    });
    $(document).on("click", "#mailbox_link", function(){
    $("#login_btn").removeClass('disabled');
    $("#login_password").attr('type', 'password');
    $("#password").attr('type', 'password');
    //$("#confirmpassword").attr('type', 'password');
    $("#loginFrm").trigger("reset");
    $("#signup_block").addClass('hide');
    $("#forget_password_block").addClass('hide');
    $('.login-forms-box').addClass('signinactive');
    $("#mailbox_block").addClass('hide');
    $('#login_block').removeClass('hide');
    $('.login-forms-box').removeClass('forgetactive');
    $('.login-forms-box').removeClass('mailboxactive');
    $('.login-forms-box').removeClass('signupactive');
    $('#login_block').show();
    return false;
    });
    $(document).on("click", "#forget_password", function(){
    $("#forget_password_btn").removeClass('disabled');
    $("#login_password").attr('type', 'password');
    $("#password").attr('type', 'password');
    //$("#confirmpassword").attr('type', 'password');
    $("#forgotPasswordFrm").trigger("reset");
    $(".help-block").remove();
    $("#signup_block").addClass('hide');
    $("#login_block").addClass('hide');
    $("#mailbox_block").addClass('hide');
    $('.login-forms-box').addClass('forgetactive');
    $('#forget_password_block').removeClass('hide');
    $('.login-forms-box').removeClass('signinactive');
    $('.login-forms-box').removeClass('signupactive');
    return false;
    });
    $(document).on("click", "#signup_btn", function(){
    if (form_valid('#signupFrm')) {
        var rcres = grecaptcha.getResponse();
        if (rcres.length) {
            $(this).addClass('disabled');
            var url = $("#signupFrm").attr('action');
            var token = '<?php echo csrf_token() ?>';
            var firstname = $("#firstname").val();
            var lastname = $("#lastname").val();
            var username = $("#username").val();
            var email = $("#email").val();
            var signup_password = $("#password").val();
            var recaptcha = $("#g-recaptcha-response").val();
            //var confirmpassword = $("#confirmpassword").val();
            $.ajax({
            type:'POST',
                    url:url,
                    data:{_token:token, firstname:firstname, lastname:lastname, username:username, email:email, password:signup_password, g_recaptcha_response:recaptcha},
                    success:function(data) {
                    $("#signup_btn").removeClass('disabled');
                    if (data.success == 'false'){
                    $.each(data.errors, function (key, item)
                    {
                    $(document).find("#" + key).after('<span class="help-block help-block-error">' + item + '</span>');
                    });
                    return false;
                    } else{
                    $("#signup_btn").removeClass('disabled');
                    /*$("#signin").trigger('click');
                    $(document).find("#signup_message").removeClass('hide');
                    $("#signup_message").delay(5000).fadeOut(4500);
                    $("#signup_message").show();
                    $(document).find(".signup_message").text(data.message);*/
                    window.location.href = data.url;
                    }
                    return false;
                    }
            });
        }else{
            if ($('.recaptcha-row').find('.help-block-error').length == 0) {
                $('.recaptcha-row').append('<span class="help-block help-block-error">Please ensure that you are a human! </span>')
            } else {
                $('.recaptcha-row').find('.help-block-error').show();
            }

            return false;
        }
    } else {
    return false;
    }
    });
    $(document).ready(function(){
    $(document).on('keydown', "#firstname, #username, #email, #password", function(e){
    var key = e.which;
    if (key == 13) {
        e.preventDefault(); 
    $("#signup_btn").trigger('click');
    }
    });
    $(document).on('keydown', "#login_username, #login_password", function(e){ 
    var key = e.which;
    if (key == 13) {
        e.preventDefault(); 
    $("#login_btn").trigger('click');
    }
    });
    $(document).on('keydown', "#forget_email", function(e){

    var key = e.which;
    if (key == 13) {
        e.preventDefault(); 
    $("#forget_password_btn").trigger('click');
    }
    });
    });
    $(document).on("click", "#forget_password_btn", function(){
    if (form_valid('#forgotPasswordFrm')) {
    $(this).addClass('disabled');
    var url = $("#forgotPasswordFrm").attr('action');
    var token = '<?php echo csrf_token() ?>';
    var email = $("#forget_email").val();
    $.ajax({
    type:'POST',
            url:url,
            data:{_token:token, v_email:email},
            success:function(data) {
            $("#forget_password_btn").removeClass('disabled');
            if (data.success == 'false') {
            $("#forgot_pass_message_error").removeClass('hide');
            $("#forgot_pass_message_error").show();
            $("#forgot_pass_message_error").delay(3000).fadeOut(4500)
                    $("#forgot_pass_message").addClass('hide');
            return false;
            } else if (data.success == 'valid_error') {
            return false;
            } else {
            //$("#mailbox_link").trigger('click');
            $("#signup_block").addClass('hide');
            $("#forget_password_block").addClass('hide');
            $("#mailbox_block").removeClass('hide');
            $("#mailbox_block").show();
            $('#login_block').addClass('hide');
            return false;
            }

            }
    });
    } else {
    return false;
    }
    });
    $(document).on("click", "#login_btn", function(e){
    e.preventDefault(); 
    if (form_valid('#loginFrm')) {
    $(this).addClass('disabled');
    var url = $("#loginFrm").attr('action');
    var token = '<?php echo csrf_token() ?>';
    var username = $("#login_username").val();
    var password = $("#login_password").val();
    if($("#remember").prop('checked') == true){
        var remember = $("#remember").val();
    }
    $.ajax({
    type:'POST',
            url:url,
            data:{_token:token, username:username, password:password, remember:remember },
            success:function(data) {
            $('#login_btn').removeClass('disabled');
//                console.log(data);
//                return false;
            if (data.success == 'false'){
            $("#login_error").removeClass('hide');
            $("#login_error_inactive").addClass('hide');
            $("#login_error_deleted").addClass('hide');
            $("#login_error").show();
            $("#login_error").delay(3000).fadeOut(4500);
            $("#signup_message").addClass('hide');
            return false;
            } else if (data.success == 'valid_error') {
            return false;
            } if(data.success == 'delete'){
                $("#login_error").addClass('hide');
                $("#login_error_inactive").addClass('hide');
                $("#login_error_deleted").removeClass('hide');
                $("#login_error_deleted").show();
                $("#login_error_deleted").delay(3000).fadeOut(4500);
                $("#signup_message").addClass('hide');
                return false;
            } if (data.success == 'inactive'){
                $("#login_error").addClass('hide');
                //$("#login_error_inactive").removeClass('hide');
                //$("#login_error_deleted").addClass('hide');
                $("#login_error_inactive").show();
                //$("#login_error_inactive").delay(3000).fadeOut(5000);
                if(($("#InactiveModel").data('bs.modal') || {})._isShown ){
                    
                } else {
                    $('#InactiveModel').modal('toggle');
                }
                //$('#InactiveModel').modal('toggle');
                //swal("Reactivate Account!", data.error, "info");
                $("#signup_message").addClass('hide');
                return false;
            } else {
            $("#mailbox_link").trigger('click');
            $('#login_btn').removeClass('disabled');
            window.location.href = data.url;
            }
            }
    });
    } else {
    return false;
    }
    });
    $(document).on("click", "#togglePassword", function(){
    var type = $("#login_password").attr('type');
    if (type == "password") {
    $("#login_password").attr('type', 'text');
    } else {
    $("#login_password").attr('type', 'password');
    }
    });
    $(document).on("click", "#signup_passwordToggle", function(){
    var type = $("#password").attr('type');
    if (type == "password") {
    $("#password").attr('type', 'text');
    } else {
    $("#password").attr('type', 'password');
    }
    });
    /*$(document).on("click", "#signup_confrimPassToggle", function(){
     var type = $("#confirmpassword").attr('type');
     if (type == "password") {
     $("#confirmpassword").attr('type', 'text');
     } else {
     $("#confirmpassword").attr('type', 'password');
     }
     });*/
</script>

<script>
    /*
     autosize();
     function autosize(){
     var text = $('.login-page .loginPopups');
     
     text.each(function(){
     $(this).attr('rows',1);
     resize($(this));
     });
     
     text.on('.inner', function(){
     resize($(this));
     });
     
     function resize ($text) {
     $text.css('height', 'auto');
     $text.css('height', $text[0].scrollHeight+'px');
     }
     }
     */
</script>
@stop
