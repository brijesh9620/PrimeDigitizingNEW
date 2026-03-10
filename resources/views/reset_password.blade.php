@extends('layouts.default')

@section('css')
<link href="{{ SITE_URL }}front/css/login0.css" rel="stylesheet" />
@stop

@section('js')
<script src="{{ SITE_URL }}front/js/custom_validation.js"></script>
@stop

@section('content')
<?php  use Illuminate\Support\Facades\Crypt; ?>
@if(auth()->guard('web')->check())
<section class="login-bg login-page inner-page forgot-password-page" style="background: black; background-size: 100% 100%;">
@else
<section class="login-bg login-page inner-page forgot-password-page" style="background: url({{ $image }}) no-repeat top center; background-size: 100% 100%;">
@endif

    <div class="inner-content">
        <div class="container">
            <div class="login-form-box" style="display: {{ Session::has('FORGOTPASS_FLAG') ? 'none' : 'block' }}">
                <!-- Alert Message -->
                <div class="row">
                    <div class="col-12">
                    </div>
                </div>
                <!-- End Alert Message -->
                <!-- Content -->
                <div class="login-content">
                    <div class="loginPopups">
                        <div class="login-form-box forgott-pass-form form-content inner">
                            <a href="{{ SITE_URL }}" class="theme-logo"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>
                            <h2>Reset your password</h2>
                            <p>A strong password helps prevent unauthorized access to your account.</p>
                            <!-- Alert Message -->
                            @if(Session::has('reset_pass_error'))
                            <div class="Metronic-alerts alert alert-danger fade in show">                           
                                <div class="alert-inner d-flex flex-wrap">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.00008 17.3333C4.39758 17.3333 0.666748 13.6025 0.666748 8.99996C0.666748 4.39746 4.39758 0.666626 9.00008 0.666626C13.6026 0.666626 17.3334 4.39746 17.3334 8.99996C17.3334 13.6025 13.6026 17.3333 9.00008 17.3333ZM9.00008 15.6666C10.7682 15.6666 12.4639 14.9642 13.7141 13.714C14.9644 12.4638 15.6667 10.7681 15.6667 8.99996C15.6667 7.23185 14.9644 5.53616 13.7141 4.28591C12.4639 3.03567 10.7682 2.33329 9.00008 2.33329C7.23197 2.33329 5.53628 3.03567 4.28604 4.28591C3.03579 5.53616 2.33341 7.23185 2.33341 8.99996C2.33341 10.7681 3.03579 12.4638 4.28604 13.714C5.53628 14.9642 7.23197 15.6666 9.00008 15.6666ZM6.10258 4.92413L13.0759 11.8975C12.7513 12.353 12.3531 12.7512 11.8976 13.0758L4.92425 6.10246C5.2489 5.64724 5.64713 5.24929 6.10258 4.92496V4.92413Z" fill="#DE350B"/>
                                    </svg>
                                    <h6 class="message signup_message">{!!Session::get('reset_pass_error')!!}</h6>
                                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="alert-bd-line"></div>
                            </div>
                            @endif
                            <!-- End Alert Message -->
                            <form class="form-ac" action="{{ SITE_URL }}reset-password/{{ Crypt::encryptString($record->v_reset_pass_token) }}" method="post" name="resetPasswordFrm" id="resetPasswordFrm">
                                <div class="form-row">
                                    <label class="col-form-label">Password<span class="text-danger">*</span></label>
                                    <input name="password" type="password"  placeholder="Password" class="form-control required" id="reset_password" value="" >
                                </div>
                                <div class="form-row">
                                    <label class="col-form-label">Confirm Password<span class="text-danger">*</span></label>
                                    <input name="confirm_password" type="password"  placeholder="Confirm Password" class="form-control required" value="" id="confirm_password" equalTo="reset_password" autocomplete="off">
                                </div>
                                <div class="form-row submit-row">
                                    <input name="" type="submit" value="Reset" class="btn btn-primary btn-block">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- End Content -->
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function () {

    $('#resetPasswordFrm').submit(function () {
        if (form_valid('#resetPasswordFrm')) {
            return true;
        }
        return false;
    });
});

</script>
@stop
