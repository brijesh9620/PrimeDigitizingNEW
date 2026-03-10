@extends('layouts.default')

@section('css')
<link href="{{ SITE_URL }}front/css/login.css" rel="stylesheet" />
@stop

@section('js')
<script src="{{ SITE_URL }}front/js/login.js"></script>
<!-- <script src="{{ SITE_URL }}front/js/custom_validation.js"></script> -->
<!--<script src='https://www.google.com/recaptcha/api.js'></script>-->
@stop

@section('content')

<section class="login-bg">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-9 col-lg-6 mx-auto">
                <div class="setup-form">
                    <h4>Setup User</h4>
                    <form action="{{ SITE_URL }}setup-user-details/{{$user_id}}" method="POST" name="setupUserFrm" id="setupUserFrm">
                        <div class="form-row">
                            <label>Username</label>
                            <input name="username" type="text" placeholder="Email" class="required" autocomplete="off" value="{{ old('username', '') }}">
                            @if ($errors->has('username'))
                            <span class="help-block help-block-error">{{ $errors->first('username') }}</span>
                            @endif
                        </div>
                        <div class="form-row">
                            <label>Password</label>
                            <input name="password" type="password" placeholder="Password" class="required" autocomplete="off" id="signup_password" >
                            @if ($errors->has('password'))
                            <span class="help-block help-block-error">{{ $errors->first('password') }}</span>
                            @endif
                        </div>
                        <div class="form-row">
                            <label>Confirm Password</label>
                            <input name="confirmpassword" type="password" placeholder="Confirm Password" class="required" equalTo="signup_password" >
                            @if ($errors->has('confirmpassword'))
                            <span class="help-block help-block-error">{{ $errors->first('confirmpassword') }}</span>
                            @endif
                        </div>

                        <div class="form-row">
                            <input name="Save" type="submit" value="Submit" class="btn btn-primary">
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>
<script>

$('#setupUserFrm').on('submit', function () {
    var form = $(this);
    form.find(".form-col").removeClass('has-error');
    if (form_valid('#setupUserFrm')) {

    } else {
        $('html, body').animate({
            scrollTop: $('.help-block-error').first().offset().top - 100
        }, 1000);
        return false;
    }
});
</script>

@stop
