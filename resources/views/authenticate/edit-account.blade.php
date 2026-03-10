@extends('layouts.main')
@section('content')


<div class="content placeorder-bg edit-account-bg my-account-page">
    <!-- Container -->
    <div class="container h-100">
        <div class="row no-gutters min-h100">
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
                        <h3 class="card-title">Edit profile</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ SITE_URL }}my-account" method="post" id="updateAccountFrm" enctype="multipart/form-data">
                            <div class="row two-row">
                                <div class='col-md-10 col-lg-6'>
                                    <div class="form-group">
                                        <label class="col-form-label">First name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control required alphanumericspace" placeholder="First name" name="v_firstname" value="{{ $user->v_firstname }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Last name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control required alphanumericspace" placeholder="Last name" name="v_lastname" value="{{ $user->v_lastname }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Username</label>
                                        <input type="text" class="form-control" placeholder="Username" name="username" value="{{ $user->username }}">
                                        @if ($errors->has('username'))
                                        <span class="help-block help-block-error">{{ $errors->first('username') }}</span>
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Email address <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control required email" placeholder="Email address" name="v_email" value="{{ $user->v_email }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">CC Email</label>
                                        <input type="text" class="form-control " placeholder="CC Email" name="v_cc_email" value="{{ $user->v_cc_email }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Mobile <span class="text-danger">*</label>
                                        <input type="text" class="form-control required" placeholder="Mobile" name="v_phone" value="{{ $user->v_phone }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Company name</label>
                                        <input type="text" class="form-control" placeholder="" name="v_company_name" value="{{ $user->v_company_name }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Address Line 1</label>
                                        <input type="text" class="form-control" placeholder="Street address, P.O. Box, company name, c/o" name="v_address_line_1" value="{{ $user->v_address_line_1 }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Address Line 2</label>
                                        <input type="text" class="form-control" placeholder="Apprtment, unit, building, floor, etc" name="v_address_line_2" value="{{ $user->v_address_line_2 }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">City</label>
                                        <input type="text" class="form-control" placeholder="" name="v_city" value="{{ $user->v_city }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">State</label>
                                        <select class="form-control form-select" name="v_state">
                                            <option value="">Select state</option>
                                            @foreach($states as $state)
                                            <option value="{{$state}}" {{ ($user->v_state == $state) ? ' selected=""' : '' }}>{{$state}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Zip/Postal code</label>
                                        <input type="text" class="form-control" placeholder="" name="v_zipcode" value="{{ $user->v_zipcode }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Work/company mobile</label>
                                        <input type="text" class="form-control" placeholder="" name="v_comp_phone" value="{{ $user->v_comp_phone }}" data-mask="(999) 999-9999">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">Company email</label>
                                        <input type="text" class="form-control" placeholder="" name="v_comp_email" value="{{ $user->v_comp_email }}">
                                    </div>
                                </div> 
                                <div class="col-md-12 button-action">
                                    <div class="form-group d-flex justify-content-start mb-0">
                                        <button type="submit" class="btn btn-primary legitRipple mr-2">Save</button>
                                        <button type="reset" class="btn btn-outline-danger legitRipple">Cancel</button>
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

@stop
