@extends(ADMIN_LAYOUT)
@section('content')	
<style>
    .error-inner {
        color:red;
    }
    .duplicate-error{
        color:red;
    }
</style>

<!--  BEGIN CONTENT AREA  -->

<div class="layout-px-spacing">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active"  aria-current="page">Settings - {{ $title }}</li>
    </ol>
</nav>
</div>
<div class="row layout-spacing">
    <!-- Content -->
    <div class="col-xl-8 col-lg-6 col-md-7 col-sm-12 layout-top-spacing">
        <div class="skills layout-spacing ">
            <form role="form" action="{{action('Admin\SiteSettingsController@getIndex')}}" name="update_site_setting" class="form-horizontal" id="update_site_setting" method="post" onsubmit="return false;" enctype="multipart/form-data">
                <div class="widget-content widget-content-area">
                    <div class="row">
                        <div class="col-12 col-xl-6 col-lg-12 mb-xl-5 mb-5 ">
                            {!! csrf_field() !!}                       
                            <div class="alert alert-success display-hide" id="alert-success">
                                <span class="close" data-close="alert"></span>
                                    Site Information saved.
                            </div>
                            <div class="alert alert-danger display-hide">
                                <span class="close" data-close="alert"></span>
                                You have some form errors. Please check below.
                            </div>
                            <h3 class="">Address and Contact Details</h3>
                            <div class="form-group">
                                <label for="inputAddress">Address <span class="text-danger"> *</span></label>
                                <input type="text" value="{{ $records['v_address'] }}" name="v_address" placeholder="Site Address" class="form-control input-icon required" id="v_address"/>
                                @if ($errors->has('text'))
                                <span class="help-block help-block-error" >{{ $errors->first('text') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Email <span class="text-danger"> *</span></label>
                                <input type="text" value="{{ $records['v_email'] }}" name="v_email" placeholder="Site Email" class="form-control input-icon required email" id="v_email"/>
                                @if ($errors->has('text'))
                                <span class="help-block help-block-error" >{{ $errors->first('text') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Phone <span class="text-danger"> *</span></label>
                                <input type="text" value="{{ $records['v_phone'] }}" name="v_phone" placeholder="Site Phone" class="form-control input-icon required" id="v_phone"/>
                                @if ($errors->has('text'))
                                <span class="help-block help-block-error" >{{ $errors->first('text') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Footer Copyright Text <span class="text-danger"> *</span></label>
                                <input type="text" value="{{ $records['v_copyright_text'] }}" name="v_copyright_text" placeholder="Footer Copyright Text" class="form-control input-icon required" id="v_copyright_text"/>
                                @if ($errors->has('text'))
                                <span class="help-block help-block-error" >{{ $errors->first('text') }}</span>
                                @endif 
                            </div>
                        </div>
                        <div class="col-12 col-xl-6 col-lg-12 ">
                            <h3 class="">Social Links</h3>
                            <div class="form-group">
                                <label for="inputAddress">Facebook Link </label>
                                <input type="text" value="{{ $records['v_facebook_link'] }}" name="v_facebook_link" placeholder="Facebook Link" class="form-control input-icon url" id="v_facebook_link"/>
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Linkedin Link </label>
                                <input type="text" value="{{ $records['v_linkedin_link'] }}" name="v_linkedin_link" placeholder="Linkedin Link" class="form-control input-icon url" id="v_linkedin_link"/>
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Twitter Link </label>
                                <input type="text" value="{{ $records['v_twitter_link'] }}" name="v_twitter_link" placeholder="Twitter Link" class="form-control input-icon url" id="v_twitter_link"/>
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Instagram Link </label>
                                <input type="text" value="{{ $records['v_instagram_link'] }}" name="v_instagram_link" placeholder="Instagram Link" class="form-control input-icon url" id="v_instagram_link"/>
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Youtube Link</label>
                                <input type="text" value="{{ $records['v_youtube_link'] }}" name="v_youtube_link" placeholder="Youtube Link" class="form-control input-icon url" id="v_youtube_link"/>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3" id="survey-form-btn" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                </div>
            </form>

            <div class="bio layout-spacing ">
                <div class="widget-content widget-content-area">
                    <h3 class="mb-0">Payment API Settings</h3>
                    <div class="bio-skill-box">
                        <div class="row">
                            <div class="col-12 col-xl-12 col-lg-12 mb-xl-5 mb-5 ">
                                <div class="b-skills">
                                    <div>
                                    </div>
                                    <form role="form" action="{{action('Admin\SiteSettingsController@getAPISetting')}}" name="update_api_setting" class="form-horizontal" id="update_api_setting" method="post" onsubmit="return false;" enctype="multipart/form-data">
                                        <div class="">
                                            <h5>Stripe API
                                                <a href="javascript:void(0);" class="edit-profile float-right" id="stripe_btn"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-3"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg></a> 
                                            </h5>
                                            <!-- <p>Duis aute irure dolor in reprehenderit in voluptate velit esse eu fugiat nulla pariatur.</p> -->
                                            <div id="stripe_frm" style="display: none;">
                                                <div class="row">
                                                    <div class="col-4 mt-3 pl-0">
                                                        <div class="form-group">
                                                            <label class="switch s-icons s-outline s-outline-primary mr-2">
                                                                <input type="checkbox" name="stripe_mode" class="customer_sew_out switch" id="stripe_mode" value="live" @if(old('stripe_mode', empty($api_records))) " "; @else @if($api_records->payment_mode == 'live') checked="checked"; @endif @endif>
                                                                <span class="slider"></span>
                                                            </label> 
                                                            <span class="switch-text">Live Mode</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">

                                                    <div class="col-12 col-xl-6 col-lg-12 mt-3">
                                                        <h4 class="form-section">Sandbox</h4>
                                                        <?php
                                                        $data = [];
                                                        if (isset($api_records) && !empty($api_records)) {
                                                            $data = (array) json_decode($api_records['value']);
                                                        }
                                                        ?>
                                                        <div class="form-group">
                                                            <label for="inputAddress">Public Key <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{$data['sandbox']->public}}" name="sandbox_public" placeholder="Stripe sandbox public key" class="form-control input-icon required" id="sandbox_public"/>
                                                            @if ($errors->has('sandbox_public'))
                                                            <span class="help-block help-block-error" >{{ $errors->first('sandbox_public') }}</span>
                                                            @endif 
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="inputAddress">Secret Key <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{$data['sandbox']->secret}}" name="sandbox_secret" placeholder="Stripe sandbox secret key" class="form-control input-icon required" id="sandbox_secret"/>
                                                            @if ($errors->has('sandbox_secret'))
                                                            <span class="help-block help-block-error" >{{ $errors->first('sandbox_secret') }}</span>
                                                            @endif 
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-xl-6 col-lg-12 mt-3 ">
                                                        <h4  class="form-section">Live</h4>
                                                        <div class="form-group">
                                                            <label for="inputAddress">Public Key <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{$data['live']->public}}" name="live_public" placeholder="Stripe live public key" class="form-control input-icon required" id="live_public"/>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="inputAddress">Secret Key <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{$data['live']->secret}}" name="live_secret" placeholder="Stripe live secret key" class="form-control input-icon required" id="live_secret"/>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary mt-3" id="survey-form-btn" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-xl-12 col-lg-12 mb-xl-5 mb-5 ">
                                <div class="b-skills">
                                    <div>
                                    </div>
                                    <form role="form" action="{{action('Admin\SiteSettingsController@getPayPalAPISetting')}}" name="update_paypal_setting" class="form-horizontal" id="update_paypal_setting" method="post" onsubmit="return false;" enctype="multipart/form-data">
                                        <div class="">
                                            <h5>Paypal API
                                                <a href="javascript:void(0);" class="edit-profile float-right" id="paypal_btn"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-3"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg></a> 
                                            </h5>
                                            <!-- <p>Duis aute irure dolor in reprehenderit in voluptate velit esse eu fugiat nulla pariatur.</p> -->
                                            <div id="paypal_form" style="display: none;">
                                                <div class="row">
                                                    <div class="col-4 mt-3 pl-0">
                                                        <div class="form-group">
                                                            <label class="switch s-icons s-outline s-outline-primary mr-2">
                                                                <input type="checkbox" name="paypal_mode" class="customer_sew_out switch" id="paypal_mode" value="live" @if(old('paypal_mode', empty($paypal_record))) " "; @else @if($paypal_record->payment_mode == 'live') checked="checked"; @endif @endif>
                                                                <span class="slider"></span>
                                                            </label> 
                                                            <span class="switch-text">Live Mode</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">

                                                    <div class="col-12 col-xl-6 col-lg-12 mt-3">
                                                        <h4 class="form-section">Sandbox</h4>
                                                        <?php
                                                        $data = [];
                                                        if (isset($paypal_record) && !empty($paypal_record)) {
                                                            $data = (array) json_decode($paypal_record['value']);
                                                        }
                                                        ?>
                                                        <div class="form-group">
                                                            <label for="inputAddress">PayPal API Username <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{(isset($paypal_record) && !empty($paypal_record)) ? $data['sandbox']->username : ''}}" name="paypal_sandbox_username" placeholder="PayPal sandbox username" class="form-control input-icon required" id="paypal_sandbox_username"/>
                                                            @if ($errors->has('paypal_sandbox_username'))
                                                            <span class="help-block help-block-error" >{{ $errors->first('paypal_sandbox_username') }}</span>
                                                            @endif 
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="inputAddress">PayPal Client ID <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{(isset($paypal_record) && !empty($paypal_record)) ? $data['sandbox']->client_id : ''}}" name="paypal_sandbox_client_id" placeholder="PayPal sandbox client id" class="form-control input-icon required" id="paypal_sandbox_client_id"/>
                                                            @if ($errors->has('paypal_sandbox_client_id'))
                                                            <span class="help-block help-block-error" >{{ $errors->first('paypal_sandbox_client_id') }}</span>
                                                            @endif 
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="inputAddress">PayPal Client Secret <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{(isset($paypal_record) && !empty($paypal_record)) ? $data['sandbox']->client_secret : ''}}" name="paypal_sandbox_client_secret" placeholder="PayPal sandbox client secret" class="form-control input-icon required" id="paypal_sandbox_client_secret"/>
                                                            @if ($errors->has('paypal_sandbox_client_secret'))
                                                            <span class="help-block help-block-error" >{{ $errors->first('paypal_sandbox_client_secret') }}</span>
                                                            @endif 
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-xl-6 col-lg-12 mt-3 ">
                                                        <h4  class="form-section">Live</h4>
                                                        <div class="form-group">
                                                            <label for="inputAddress">PayPal API Username <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{(isset($paypal_record) && !empty($paypal_record)) ? $data['live']->username : ''}}" name="paypal_live_username" placeholder="PayPal live username" class="form-control input-icon required" id="paypal_live_username"/>
                                                            @if ($errors->has('paypal_live_username'))
                                                            <span class="help-block help-block-error" >{{ $errors->first('paypal_live_username') }}</span>
                                                            @endif 
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="inputAddress">PayPal Client ID <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{(isset($paypal_record) && !empty($paypal_record)) ? $data['live']->client_id : ''}}" name="paypal_live_client_id" placeholder="PayPal live client id" class="form-control input-icon required" id="paypal_live_client_id"/>
                                                            @if ($errors->has('paypal_live_client_id'))
                                                            <span class="help-block help-block-error" >{{ $errors->first('paypal_live_client_id') }}</span>
                                                            @endif 
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="inputAddress">PayPal Client Secret <span class="text-danger"> *</span></label>
                                                            <input type="text" value="{{(isset($paypal_record) && !empty($paypal_record)) ? $data['live']->client_secret : ''}}" name="paypal_live_client_secret" placeholder="PayPal live client secret" class="form-control input-icon required" id="paypal_live_client_secret"/>
                                                            @if ($errors->has('paypal_live_client_secret'))
                                                            <span class="help-block help-block-error" >{{ $errors->first('paypal_live_client_secret') }}</span>
                                                            @endif 
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary mt-3" id="survey-form-btn" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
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
        </div>
    </div>

    <div class="col-xl-4 col-lg-6 col-md-5 col-sm-12 layout-top-spacing">

        <div class="education layout-spacing ">
            <div class="widget-content widget-content-area">
                <form role="form" action="{{action('Admin\SiteSettingsController@freeLimitSetting')}}" name="update_free_setting" class="form-horizontal" id="update_free_setting" method="post" onsubmit="return false;" enctype="multipart/form-data">
                    <h3 class="">Free/Paid Design Setting</h3>
                    <div class="form-group">
                        <label for="inputAddress">Free design limit </label>
                        <input type="text" value="{{ $records['free_limit'] }}" name="free_limit" placeholder="Free Limit" class="form-control input-icon" id="free_limit"/>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3" id="survey-form-btn" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                </form>
            </div>
        </div>
        <div class="education layout-spacing ">
            <div class="widget-content widget-content-area social-media-login">
                <h3 class="">Social Media Login</h3>
                <div class="row">
                    <div class="col-4">
                        <?php
                        $status = '';
                        if ($records['is_google_signin'] == 1) {
                            $status = "checked";
                        }
                        ?>
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="social_login" class="customer_sew_out switch" id="social_login" value="site_settings/social-signin-setting/is_google_signin" {{$status}}>
                            <span class="slider"></span>
                        </label> 
                        <span class="switch-text">Google</span>
                    </div>
                    <div class="col-4">
                        <?php
                        $status = '';
                        if ($records['is_facebook_signin'] == 1) {
                            $status = "checked";
                        }
                        ?>
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="social_login" class="customer_sew_out switch" id="social_login" value="site_settings/social-signin-setting/is_facebook_signin" {{$status}}>
                            <span class="slider"></span>
                        </label>
                        <span class="switch-text">Facebook</span>
                    </div>

                    <div class="col-4">
                        <?php
                        $status = '';
                        if ($records['is_apple_signin'] == 1) {
                            $status = "checked";
                        }
                        ?>
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="social_login" class="customer_sew_out switch" id="social_login" value="site_settings/social-signin-setting/is_apple_signin" {{$status}}>
                            <span class="slider"></span>
                        </label>
                        <span class="switch-text">Apple</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="education layout-spacing ">
            <div class="widget-content widget-content-area">
                <h3 class="mb-2">Sew out for all customers</h3>
                <p class="mt-0 mb-4 text-blue">Note: This will reset all sew out changes</p>
                <div class="timeline-alter">
                    <div class="item-timeline">
                        <?php
                        $status = '';
                        $val = 0;
                        if ($is_sewout == 1) {
                            $status = "checked";
                            $val = 1;
                        }
                        ?>
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="customer_sew_out" class="customer_sew_out switch" id="customer_sew_out" value="{{$val}}" {{$status}}>
                            <span class="slider"></span>
                        </label> All Customers SewOut status
                    </div>
                </div>
            </div>
        </div>

        <div class="education layout-spacing ">
            <div class="widget-content widget-content-area notification-settings-customer">
                <h3 class="">Notification settings - Customer Side</h3>
                <p class="mt-4 mb-2 text-blue">Note: On Particular Email?</p>
                <div class="row">
                    <div class="col-6">
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_inprocess_active" {{App\Models\OrderNotificationSettings::where(['is_email_inprocess_active' => 1])->count() >= 1 ? "checked" : ""}}>
                            <span class="slider"></span>
                        </label> 
                        <span class="switch-text">In process</span>
                    </div>

                    <div class="col-6">
                        <label class="switch s-icons s-outline s-outline-primary  mr-2">
                            <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_ready_active" {{App\Models\OrderNotificationSettings::where(['is_email_ready_active' => 1])->count() >= 1 ? "checked" : ""}}>
                            <span class="slider"></span>
                        </label> 
                        <span class="switch-text">Ready</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_cancelled_active" {{App\Models\OrderNotificationSettings::where(['is_email_cancelled_active' => 1])->count() >= 1 ? "checked" : ""}}>
                            <span class="slider"></span>
                        </label> 
                        <span class="switch-text">Canceled</span>
                    </div>
                    <div class="col-6">
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_edit_request_cancelled_active" {{App\Models\OrderNotificationSettings::where(['is_email_edit_request_cancelled_active' => 1])->count() >= 1 ? "checked" : ""}}>
                            <span class="slider"></span>
                        </label> 
                        <span class="switch-text">Edit request canceled</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_quote_recieved_active" {{App\Models\OrderNotificationSettings::where(['is_email_quote_recieved_active' => 1])->count() >= 1 ? "checked" : ""}}>
                            <span class="slider"></span>
                        </label> 
                        <span class="switch-text">Quotes recieved</span>
                    </div>
                    <div class="col-6">
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_paid_active" {{App\Models\OrderNotificationSettings::where(['is_email_paid_active' => 1])->count() >= 1 ? "checked" : ""}}>
                            <span class="slider"></span>
                        </label> 
                        <span class="switch-text">Paid</span>
                    </div>
                </div>
                <p class="mt-4 mb-2 text-blue">Note: On all Emails / Notifications?</p>
                <div class="row">
                    <div class="col-6">
                        <?php
                        $status = '';
                        if ($records['is_notification_active'] == 1) {
                            $status = "checked";
                        }
                        ?>
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="social_login" class="customer_sew_out switch" id="notification_for_all" value="site_settings/social-signin-setting/is_notification_active" {{$status}}>
                            <span class="slider"></span>
                        </label> 
                        <span class="switch-text">Notification</span>
                    </div>
                    <div class="col-6">
                        <?php
                        $status = '';
                        if ($records['is_email_active'] == 1) {
                            $status = "checked";
                        }
                        ?>
                        <label class="switch s-icons s-outline s-outline-primary mr-2">
                            <input type="checkbox" name="social_login" class="customer_sew_out switch" id="notification_for_all" value="site_settings/social-signin-setting/is_email_active" {{$status}}>
                            <span class="slider"></span>
                        </label> 
                        <span class="switch-text">Email</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<!--  END CONTENT AREA  -->
<script>
    $(document).ready(function () {
        $("#paypal_btn").click(function () {
            $("#paypal_form").removeClass('hide');
            if ($("#paypal_form").is(":hidden")) {
                var url = ADMIN_URL + 'site_settings/check-password';
                bootbox.prompt({required: true, title: 'Please enter password to change the payment API settings. ', inputType: 'password',
                    callback: function (confirmed) {
                        if (confirmed == null) {
                            return true;
                        }
                        if (confirmed.length < 1) {
                            $('.bootbox-input').css('border-color:red');
                            $('.bootbox-form').append('<p class="error" style="color:red">Please enter your password here.</p>');
                            return false;
                            alert('Field is require');
                        } else {
                            $('.bootbox-input').css('border-color:#e5e5e5');
                            $('.error').hide();
                            $.post(url, {'password': confirmed}, function (data) {
                                if ($.trim(data) == "TRUE") {
                                    $("#paypal_form").slideDown("slow");
                                } else {
                                    if ($.trim(data.status) == 'PASSWORD_ERROR') {
                                        toastr.error($.trim(data.error_message), 'Error!');
                                    }
                                }
                            });
                        }
                    }
                });
            } else {
                $("#paypal_form").slideUp("slow");
            }
        });
        $("#stripe_btn").click(function () {
            if ($("#stripe_frm").is(":hidden")) {
                var url = ADMIN_URL + 'site_settings/check-password';
                bootbox.prompt({required: true, title: 'Please enter password to change the payment API settings. ', inputType: 'password',
                    callback: function (confirmed) {
                        if (confirmed == null) {
                            return true;
                        }
                        if (confirmed.length < 1) {
                            $('.bootbox-input').css('border-color:red');
                            $('.bootbox-form').append('<p class="error" style="color:red">Please enter your password here.</p>');
                            return false;
                            alert('Field is require');
                        } else {
                            $('.bootbox-input').css('border-color:#e5e5e5');
                            $('.error').hide();
                            $.post(url, {'password': confirmed}, function (data) {
                                if ($.trim(data) == "TRUE") {
                                    $("#stripe_frm").slideDown("slow");
                                } else {
                                    if ($.trim(data.status) == 'PASSWORD_ERROR') {
                                        toastr.error($.trim(data.error_message), 'Error!');
                                    }
                                }
                            });
                        }
                    }
                });
            } else {
                $("#stripe_frm").slideUp("slow");
            }
        });
        $('#customer_sew_out').change(function () {
            var status = '';
            if ($(this).prop('checked')) {
                status = 1;
            } else {
                status = 0;
            }
            $(this).attr('disabled', 'disabled');
            var url = '{{ ADMIN_URL }}site_settings/sew-out-status/';
            var token = '<?php echo csrf_token() ?>';
            $.ajax({
                type: 'POST',
                url: url,
                data: {_token: token, status: status},
                success: function (data) {
                    if (data == "TRUE") {
                        //$('.status_error_message').hide();
                        //$('.status_success_message').hide();
                        $('#status_success').show();
                        $('#status_error').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.success('Customer SewOut status changed.', 'Success!');
                        setTimeout(function () {
                            $("#status_success").fadeOut(2000);
                        }, 4000);
                        $("#customer_sew_out").removeAttr('disabled');
                    } else {
                        //$('.status_error_message').hide();
                        // $('.status_success_message').hide();
                        $('#status_success').hide();
                        $('#status_error').show();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.error('You have some form errors. Please check below.', 'Error!');
                        setTimeout(function () {
                            $("#status_error").fadeOut(2000);
                        }, 4000);
                        $("#customer_sew_out").removeAttr('disabled');
                    }
                }
            });
            // $('#console-event').html('Toggle: ' + $(this).prop('checked'));
        });

        $(document).on('change', '#notification', function (e) {
            e.preventDefault();
            var url = '{{ ADMIN_URL }}' + $(this).val();
            var status = "";
            if ($(this).prop('checked')) {
                status = 1;
            } else {
                status = 0;
            }
            $.ajax({
                type: "post",
                url: url,
                data: {status: status},
                success: function (data) {
                    if ($.trim(data) == "True") {
                        $('.status_error_message').hide();
                        $('#status_error').hide();
                        $('#status_success').hide();
                        $('.status_success_message').show();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.success('Notification status changed.', 'Success!');
                        setTimeout(function () {
                            $(".status_success_message").fadeOut(2000);
                        }, 4000);
                    } else {
                        $('.status_success_message').hide();
                        $('#status_error').hide();
                        $('#status_success').hide();
                        $('.status_error_message').show();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.error('You have some form errors. Please check below.', 'Error!');
                        setTimeout(function () {
                            $(".status_error_message").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        });

        $(document).on('change', '#social_login', function (e) {
            e.preventDefault();
            var url = '{{ ADMIN_URL }}' + $(this).val();
            var status = "";
            if ($(this).prop('checked')) {
                status = 1;
            } else {
                status = 0;
            }
            $.ajax({
                type: "post",
                url: url,
                data: {status: status},
                success: function (data) {
                    if ($.trim(data) == "True") {
                        $('.status_error_message').hide();
                        $('#status_error').hide();
                        $('#status_success').hide();
                        $('.status_success_message').show();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.success('Social login status changed.', 'Success!');
                        setTimeout(function () {
                            $(".status_success_message").fadeOut(2000);
                        }, 4000);
                    } else {
                        $('.status_success_message').hide();
                        $('#status_error').hide();
                        $('#status_success').hide();
                        $('.status_error_message').show();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.error('You have some form errors. Please check below.', 'Error!');
                        setTimeout(function () {
                            $(".status_error_message").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        });

        $(document).on('change', '#notification_for_all', function (e) {
            e.preventDefault();
            var url = '{{ ADMIN_URL }}' + $(this).val();
            var status = "";
            if ($(this).prop('checked')) {
                status = 1;
            } else {
                status = 0;
            }
            $.ajax({
                type: "post",
                url: url,
                data: {status: status},
                success: function (data) {
                    if ($.trim(data) == "True") {
                        $('.status_error_message').hide();
                        $('#status_error').hide();
                        $('#status_success').hide();
                        $('.status_success_message').show();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.success('Notification status changed.', 'Success!');
                        setTimeout(function () {
                            $(".status_success_message").fadeOut(2000);
                        }, 4000);
                    } else {
                        $('.status_success_message').hide();
                        $('#status_error').hide();
                        $('#status_success').hide();
                        $('.status_error_message').show();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.error('You have some form errors. Please check below.', 'Error!');
                        setTimeout(function () {
                            $(".status_error_message").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        });

        handleSiteSettingForm();
        handleApiSettingForm();
        handlePayPalApiSettingForm();
        function controlselectHandler(evt) {
            evt.preventDefault();
        }
        /*CKEDITOR.dom.event('mousedown'function(evt) {
         evt.preventDefault();
         });
         CKEDITOR.dom.event('mouseup'function(evt) {
         evt.preventDefault();
         });*/

        $("#check_trigger").click(function () {
            $("#v_contact_us_bck_img").val('');
            $("#v_contact_us_bck_img").trigger("click");

        });

        document.body.addEventListener('mscontrolselect', controlselectHandler);

        if ($("#v_error_text").length > 0) {
            var e = CKEDITOR.replace('v_error_text', {
                toolbar: [
                    {name: 'basicstyles', items: ['Bold', 'Italic']},
                    {name: 'paragraph', groups: ['list', 'indent', 'blocks', 'align', 'bidi'], items: ['-', 'Outdent', 'Indent', '-']},
                    {name: 'links', items: ['Link', 'Unlink']},
                ]
            });
            e.on("keyup keypress blur change", function (t) {
                $("#v_error_text").val(e.getData());
                $("#v_error_text").html(e.getData());
            });
        }

        if ($("#v_greeting_text").length > 0) {
            var e = CKEDITOR.replace('v_greeting_text', {
                toolbar: [
                    {name: 'basicstyles', items: ['Bold', 'Italic']},
                    {name: 'paragraph', groups: ['list', 'indent', 'blocks', 'align', 'bidi'], items: ['-', 'Outdent', 'Indent', '-']},
                ]
            });
            e.on("keyup keypress blur change", function (t) {
                $("#v_greeting_text").val(e.getData());
                $("#v_greeting_text").html(e.getData());
            });
        }

        if ($("#t_email_content").length > 0) {
            var e = CKEDITOR.replace('t_email_content', {
                toolbar: [
                    {name: 'basicstyles', items: ['Bold', 'Italic']},
                    {name: 'paragraph', groups: ['list', 'indent', 'blocks', 'align', 'bidi'], items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-']},
                    {name: 'links', items: ['Link', 'Unlink']},
                    {name: 'about', items: ['About']}
                ]
            });

            e.on("keyup keypress blur change", function (t) {
                $("#t_email_content").val(e.getData());
                $("#t_email_content").html(e.getData());
            });
        }

        $('#v_contact_us_bck_img').on('change', function (evt) {
            $('#loading').removeClass('hide');
            $('#loading').css('background', 'none');
            var file = evt.currentTarget.files[0];
            var filename = file.name;
            $(".test_file_name").text(filename);

            var reader = new FileReader();
            setTimeout(function () {
                reader.onload = function (evt) {
                    if (evt.target.result.toLowerCase().indexOf("data:;base64") >= 0 || evt.target.result.toLowerCase().indexOf("data:image/jpeg;base64") >= 0 || evt.target.result.toLowerCase().indexOf("data:image/jpg;base64") >= 0 || evt.target.result.toLowerCase().indexOf("data:image/png;base64") >= 0) {
                        $('#loading').addClass('hide');
                        $('#loading').css('background', '#111 none repeat scroll 0 0');
                        $("#show_image").attr("src", evt.target.result);
                        $("#imgbase64").attr("value", evt.target.result);
                        $('#v_contact_us_bck_img_name').val(filename);
                    } else {
                        $('#loading').addClass('hide');
                        $('#loading').css('background', '#111 none repeat scroll 0 0');
                        $('#v_contact_us_bck_img').val('');
                        $('#imgbase64').val('');
                        $('#v_contact_us_bck_img_name').val('');
                        $(".test_file_name").text('');
                        bootbox.alert('Please upload correct file. Only these file types are supported: jpeg, jpg, png.');
                        return false;
                    }

                };
                reader.readAsDataURL(file);
            }, 1000);
        });
    });


</script>
@stop