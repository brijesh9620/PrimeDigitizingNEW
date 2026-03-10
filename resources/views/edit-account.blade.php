@extends('layouts.main')
@section('content')
<div class="placeorder-title">Edit Personal Details</div>
<!-- /page header -->
<div class="content placeorder-bg edit-account-bg">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <!-- <div class="card-header bg-primary text-white header-elements-inline">
                    <h3 class="card-title">Edit Personal Details</h3>
                    <div class="header-elements">
                        <button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'my-account' ?>'" class="btn btn-melco legitRipple"> <i class='icon-user-tie mr-2'></i> My Profile</button>
                    </div>
                </div> -->

                <form action="{{ SITE_URL }}my-account" method="post" id="updateAccountFrm" enctype="multipart/form-data">
                    <div class="row">
                        <div class='col-md-5'>
                            <div class="form-group">
                                <label class="col-form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control  required" placeholder="First Name" name="v_firstname" value="{{ $user->v_firstname }}">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control  required" placeholder="Last Name" name="v_lastname" value="{{ $user->v_lastname }}">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Password</label>
                                <input type="password" class="form-control " placeholder="Password" name="password" value="" autocomplete="off">
                                <span class="mt-2 label label-sm text-bold text-melco">Note :</span><span style=" font-size: 14px;" class='text-melco'> Password will be changed only if you entered.</span>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Company Name</label>
                                <input type="text" class="form-control " placeholder="Company Name" name="v_company_name" value="{{ $user->v_company_name }}">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Address</label>
                                <input type="text" class="form-control " placeholder="Address line 1" name="v_address_line_1" value="{{ $user->v_address_line_1 }}">
                                <input type="text" class="form-control " placeholder="Address line 2 (Optional)" name="v_address_line_2" value="{{ $user->v_address_line_2 }}">
                                <div class='row'>
                                    <div class='col-md-4'>
                                        <input type="text" class="form-control " placeholder="City" name="v_address_city" value="{{ $user->v_address_city }}">
                                    </div>
                                    <div class='col-md-4'>
                                        <input type="text" class="form-control " placeholder="State" name="v_address_state" value="{{ $user->v_address_state }}">
                                    </div>
                                    <div class='col-md-4'>
                                        <input type="text" class="form-control " placeholder="Zipcode" name="v_address_zipcode" value="{{ $user->v_address_zipcode }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class='col-md-5 ml-auto'>
                            <div class="form-group">
                                <label class="col-form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control  required" placeholder="Username" name="username" value="{{ $user->username }}">
                                @if ($errors->has('username'))
                                <span class="help-block help-block-error">{{ $errors->first('username') }}</span>
                                @endif
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Email <span class="text-danger">*</span></label>
                                <input type="text" class="form-control  required email" placeholder="Email" name="v_email" value="{{ $user->v_email }}">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">CC Email</label>
                                <input type="text" class="form-control " placeholder="CC Email" name="v_cc_email" value="{{ $user->v_cc_email }}">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Mobile <span class="text-danger">*</label>
                                <input type="text" class="form-control  required" placeholder="Mobile" name="v_phone" value="{{ $user->v_phone }}">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Confirm Password</label>
                                <input type="password" class="form-control" placeholder="Confirm Password" name="password" equalTo="password">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Company Email</label>
                                <input type="text" class="form-control " placeholder="Company Email" name="v_comp_email" value="{{ $user->v_comp_email }}">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Company Phone</label>
                                <input type="text" class="form-control " placeholder="Company Email" name="v_comp_phone" value="{{ $user->v_comp_phone }}" data-mask="(999) 999-9999">
                            </div>
                        </div> 
                        <div class="col-md-12 mt-3">
                            <div class="form-group d-flex justify-content-end">
                                <button type="submit" class="btn btn-outline-danger legitRipple">Cancel</button>
                                <button type="submit" class="btn btn-primary legitRipple ml-2">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    @if (Session::has('order_place_success') || Session::has('order_place_error'))
            $('html, body').animate({
    scrollTop: $('.place-order-frm').first().offset().top - 200
    }, 1000);
            @endif
</script>

@stop
