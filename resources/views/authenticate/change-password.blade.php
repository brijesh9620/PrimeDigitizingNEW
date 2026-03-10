@extends('layouts.main')
@section('content')


<div class="content placeorder-bg edit-account-bg my-account-page">
    
    <!-- Container -->
    <div class="container h-100">
         <!-- Message -->
        <div class="row">
            <div class="col-md-12">
                @include('partials.alert_messages')
            </div>
        </div>
        <!-- End Message -->
        <div class="row no-gutters h-100">
            @include('authenticate.sidebar')

            <div class="account-details col-md-8 col-lg-9">
                <!-- Account Content -->
                <div class="card">
                    <!-- <div class="card-header bg-primary text-white header-elements-inline">
                        <h3 class="card-title">Edit Personal Details</h3>
                        <div class="header-elements">
                            <button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'my-account' ?>'" class="btn btn-melco legitRipple"> <i class='icon-user-tie mr-2'></i> My Profile</button>
                        </div>
                    </div> -->

                    <div class="card-header alpha-indigo text-white header-elements-inline">
                        <h3 class="card-title">Change your password</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ SITE_URL }}change-old-password" method="post" id="updateAccountFrm" enctype="multipart/form-data">
                            <div class="row two-row">
                                <div class='col-md-10 col-lg-6'>
                                    @if($user->password != null)
                                    <div class="form-group">
                                        <label class="col-form-label">Current password</label>
                                        <input type="password" class="form-control required" placeholder="Current password" name="current_password" id="current_password">                                        
                                        <i class="fa fa-eye togglePassword" id="current_eye"></i>
                                    </div>
                                    @endif
                                    <div class="form-group">
                                        <label class="col-form-label">New password</label>
                                        <input type="password" id="password" class="form-control required" placeholder="New password" name="new_password" autocomplete="off" value="">
                                        <i class="fa fa-eye togglePassword" id="newpass_eye"></i>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Confirm new password</label>
                                        <input type="password" class="form-control required" placeholder="Confirm new password" name="confirm_password" id="confirm_password" equalTo="password">
                                        <i class="fa fa-eye togglePassword" id="repeat_eye"></i>
                                    </div>
                                </div>

                                <div class="col-md-12 button-action">
                                    <div class="form-group d-flex justify-content-start mb-0">
                                        <button type="submit" class="btn btn-primary legitRipple mr-2">Save</button>
                                        <button type="reset" class="btn btn-outline-danger legitRipple reset_btn">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- End Account Content -->
            </div>
        </div>
    </div>
    <!-- End Container -->
</div>

<script>
    @if (Session::has('order_place_success') || Session::has('order_place_error'))
    $('html, body').animate({
    scrollTop: $('.place-order-frm').first().offset().top - 200
    }, 1000);
            @endif
</script>

<script type="text/javascript">
    $(document).on("click", "#current_eye", function(){
        var type = $("#current_password").attr('type');
        if (type == "password") {
           $("#current_password").attr('type' ,'text');
          } else {
            $("#current_password").attr('type' ,'password');
          }
    });

    $(document).on("click", "#newpass_eye", function(){
        var type = $("#password").attr('type');
        if (type == "password") {
           $("#password").attr('type' ,'text');
          } else {
            $("#password").attr('type' ,'password');
          }
    });

    $(document).on("click", "#repeat_eye", function(){
        var type = $("#confirm_password").attr('type');
        if (type == "password") {
           $("#confirm_password").attr('type' ,'text');
          } else {
            $("#confirm_password").attr('type' ,'password');
          }
    });

    $(document).on("click", ".reset_btn", function(){
        $("#current_password").attr('type' ,'password');
        $("#password").attr('type' ,'password');
        $("#confirm_password").attr('type' ,'password');
    });
</script>

@stop
