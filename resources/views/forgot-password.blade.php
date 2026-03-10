@extends('layouts.default')

@section('css')
<link href="{{ SITE_URL }}front/css/login0.css" rel="stylesheet" />
@stop

@section('js')
<script src="{{ SITE_URL }}front/js/login.js"></script>
<!-- <script src="{{ SITE_URL }}front/js/custom_validation.js"></script> -->
<script src='https://www.google.com/recaptcha/api.js'></script>
@stop

@section('content')


<section class="login-bg login-page inner-page forgot-password-page" style="background: url({{ $image }}) no-repeat top center; background-size: 100% 100%;">
    <div class="inner-content">
        <div class="container">
            <!-- Alert Message -->
            <div class="row">
                <div class="col-12">
                    @if(Session::has('forgot_pass_message'))
                    <div class="Metronic-alerts alert alert-danger fade in show">
                        <i class="failed-logo"><img src="front/images/failed-i.png"></i>
                        <span class="message">{!!Session::get('forgot_pass_message')!!}</span>
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path id="Path_35" data-name="Path 35" d="M10,18a8,8,0,1,1,8-8A8,8,0,0,1,10,18Zm0-1.6A6.4,6.4,0,1,0,3.6,10,6.4,6.4,0,0,0,10,16.4Zm0-7.531,2.262-2.263,1.132,1.132L11.131,10l2.263,2.262-1.132,1.132L10,11.131,7.738,13.394,6.606,12.262,8.869,10,6.606,7.738,7.738,6.606Z" transform="translate(-2 -2)" fill="#637483"/></svg></button>
                    </div>
                    @endif
                </div>
            </div>
            <!-- End Alert Message -->
            <!-- Content -->
            <div class="row login-content">
                <div class="col-12 col-md-12 col-lg-12 mx-auto">
                    <div class="login-form-box forgott-pass-form form-content inner">
                        <a href="{{ SITE_URL }}" class="theme-logo"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>
                        <h2>Forgot password?</h2>
                        <p>Enter the email you're using for your account.</p>
                        <form class="form-ac" action="{{ SITE_URL }}forgot-password"  method="post" id="forgotPasswordFrm">
                            <div class="form-row">
                                <label class="col-form-label">Email ID<span class="text-danger">*</span></label>
                                <input name="v_email" type="text" placeholder="Email" class="form-control required">
                            </div>
                            <div class="lost-password-link">
                                <a href="{{ SITE_URL }}login" class="back-to-login">Go back to sign in</a>
                            </div>
                            <div class="form-row submit-row">
                                <input name="Submit" type="submit" value="Continue" class="btn btn-primary btn-block">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End Content -->
        </div>
    </div>
</section>


@stop
