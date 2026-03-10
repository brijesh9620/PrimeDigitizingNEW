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

<section class="login-bg login-page inner-page" style="background: url({{ $image }}) no-repeat top center; background-size: 100% 100%;">
    <div class="inner-content">
        <div class="container">
            <!-- Alert Message -->
            <div class="row">
                <div class="col-12">

                </div>
            </div>
            <!-- End Alert Message -->
            <!-- Content  -->
            <div class="row login-content">
                <div class="col-12 col-md-12 col-lg-12 mx-auto">
                    <div class="login-form-box form-content inner">
                        <a href="{{ SITE_URL }}" class="theme-logo"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>
                        <h2>Check your mailbox</h2>
                        <p>We've sent password reset instructions to your email address. If no email is received within ten minutes, check that the submitted address is correct.</p>
                        <form class="form-ac" action="{{ SITE_URL }}login" method="get" name="loginFrm" id="loginFrm">
                            <div class="form-row submit-row">
                                <input name="Submit" type="submit" value="Sign in" class="btn btn-primary">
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
