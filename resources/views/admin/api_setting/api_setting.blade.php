@extends('admin.layouts.default')
@section('content') 
<style>
    .error-inner {color:red;}
    .duplicate-error{color:red;}
</style>
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-bars"></i>{{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <form role="form" action="{{action('Admin\SiteSettingsController@getAPISetting')}}" name="update_site_setting" class="form-horizontal" id="update_site_setting" method="post" onsubmit="return false;" enctype="multipart/form-data">
                    <div class="form-body">
                        
                        {!! csrf_field() !!}                       
                        <div class="alert alert-success display-hide" id="alert-success">
                            <span class="close" data-close="alert"></span>
                            API Information saved.
                        </div>
                        <div class="alert alert-danger display-hide">
                            <span class="close" data-close="alert"></span>
                            You have some form errors. Please check below.
                        </div>
                        <h3 class="form-section">Stripe API Keys</h3>
                        <h4  class="form-section">Sandbox</h4>
                        <?php
                        $data = [];
                        if(isset($records) && !empty($records)){
                            $data = (array) json_decode($records['value']);
                        }
                        ?>
                        <div class="form-group">
                            <label class="control-label col-md-3">Public Key <span class="redLabel">*</span></label>
                            <div class="col-md-6"><input type="text" value="{{$data['sandbox']->public}}" name="sandbox_public" placeholder="Stripe sandbox public key" class="form-control input-icon required" id="sandbox_public"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3">Secret Key <span class="redLabel">*</span></label>
                            <div class="col-md-6"><input type="text" value="{{$data['sandbox']->secret}}" name="sandbox_secret" placeholder="Stripe sandbox secret key" class="form-control input-icon required" id="sandbox_secret"/></div>
                        </div>

                        <h4  class="form-section">Live</h4>
                        <div class="form-group">
                            <label class="control-label col-md-3">Public Key <span class="redLabel">*</span></label>
                            <div class="col-md-6"><input type="text" value="{{$data['live']->public}}" name="live_public" placeholder="Stripe live public key" class="form-control input-icon required" id="live_public"/></div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3">Secret Key <span class="redLabel">*</span></label>
                            <div class="col-md-6"><input type="text" value="{{$data['live']->secret}}" name="live_secret" placeholder="Stripe live secret key" class="form-control input-icon required" id="live_secret"/></div>
                        </div>
                    </div>

                    <div class="margiv-top-10 form-actions">
                        <div class="row">
                            <div class="col-md-offset-3 col-md-9">
                                <button type="submit" class="btn blue-madison" id="survey-form-btn" >
                                    Save Changes 
                                </button>
                                <a href="{{ ADMIN_URL }}dashboard" class="btn btn-outline-danger">Cancel </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    handleSiteSettingForm();
    function controlselectHandler(evt) {
        evt.preventDefault();
    }
</script>
@stop