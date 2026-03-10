@extends(ADMIN_LAYOUT)
@section('content')
<div class="layout-px-spacing">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{$title}}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}promocodes">Promocode</a></li>
        <li class="breadcrumb-item active"  aria-current="page">{{$title}}</li>
    </ol>
</nav>
</div>

<div class="row layout-top-spacing" id="place-order-page">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing placeorder-bg">
        <div class="bio layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <div class="row">

                    <div class="col-lg-6 offset-lg-3">
                        <div class="row">
                            <div class="col-lg-10 mx-auto underline-content">
                                <h3 class="">{{$title}}</h3>
                                <ul class="nav nav-tabs mb-3" id="lineTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="underline-home-tab" data-toggle="tab" href="#underline-home" role="tab" aria-controls="underline-home" aria-selected="true"> Promocode</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="underline-profile-tab" data-toggle="tab" href="#underline-profile" role="tab" aria-controls="underline-profile" aria-selected="false"> Sampling</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="underline-design-tab" data-toggle="tab" href="#underline-design" role="tab" aria-controls="underline-design" aria-selected="false"> Design</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="lineTabContent-3">
                                    <div class="tab-pane fade show active" id="underline-home" role="tabpanel" aria-labelledby="underline-home-tab">
                                        <form class="mb-5" role="form" method="post" id="frmAdd" name="frmAdd" onsubmit="return false;" action="{{ action('Admin\PromocodesController@anyAdd') }}" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-xl-12 col-lg-12 col-md-12 mt-md-0 mt-4">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Customers <span class="text-danger"> *</span></label>
                                                                        <div class="row">
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="1" groupid="order_type" checked="checked">
                                                                                        <span class="new-control-indicator"></span>All customer
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="2" groupid="order_type">
                                                                                        <span class="new-control-indicator"></span>New customers only
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch is_for_all" name="is_for_all" id="is_for_all" value="0" groupid="order_type">
                                                                                        <span class="new-control-indicator"></span>Individual customer
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        @if ($errors->has('order_type'))
                                                                        <span class="help-block help-block-error" >{{ $errors->first('order_type') }}</span>
                                                                        @endif 
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row customer_list hide">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                                                                        <input type="hidden" name="for" value="promocode" id="request_for">
                                                                        <div class="customers-boxs">
                                                                            <select class="selectpicker form-control hide" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="customers" name="customers[]" placeholder="customers">
                                                                                @if(isset($customers)&&!empty($customers))
                                                                                @foreach($customers as $val)
                                                                                <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                                                                @endforeach
                                                                                @endif
                                                                            </select>
                                                                            <!-- <button type="button" class="btn btn-primary multiselect-toggle-selection-button">Select All</button> -->

                                                                            <!-- <select class="form-control input-icon required multiselect-toggle-selection" multiple="multiple" id="customers" name="customers[]" placeholder="customers">
                                                                                @if(isset($customers)&&!empty($customers))
                                                                                @foreach($customers as $val)
                                                                                <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                                                                @endforeach
                                                                                @endif
                                                                            </select>
                                                                            <button type="button" class="btn btn-primary multiselect-toggle-selection-button ml-2">Select All</button> -->
                                                                            @if ($errors->has('customers'))
                                                                            <span class="help-block help-block-error" >{{ $errors->first('customers') }}</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Order type <span class="text-danger"> *</span></label>
                                                                        <div class="row">
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="checkbox" class="new-control-input switch required-least-one" name="order_type[]" id="embroidery" value="Embroidery" groupid="order_type">
                                                                                        <span class="new-control-indicator"></span>Embroidery
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="checkbox" class="new-control-input switch" name="order_type[]" id="vectors" value="Vectors" groupid="order_type">
                                                                                        <span class="new-control-indicator"></span>Vector Art
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="checkbox" class="new-control-input switch" name="order_type[]" id="both" value="Both">
                                                                                        <span class="new-control-indicator" groupid="order_type"></span>Both
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        @if ($errors->has('order_type'))
                                                                        <span class="help-block help-block-error" >{{ $errors->first('order_type') }}</span>
                                                                        @endif 
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Application <span class="text-danger">*</span></label>
                                                                                <div class="customers-boxs">
                                                                                    <select class="selectpicker form-control required" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="i_application_id" name="i_application_id[]" placeholder="Application">
                                                                                    </select>
                                                                                    <!-- <button type="button" class="btn btn-primary multiselect-toggle-selection-button">Select All</button> -->
                                                                                    @if ($errors->has('i_application_id'))
                                                                                    <span class="help-block help-block-error" >{{ $errors->first('i_application_id') }}</span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Turnaround <span class="text-danger">*</span></label>
                                                                                <select class="selectpicker form-control required" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="i_turnaround_id" name="i_turnaround_id[]" placeholder="Turnaround">
                                                                                    @if(isset($turnaround)&&!empty($turnaround))
                                                                                    @foreach($turnaround as $value)
                                                                                    <option value="{{$value['id']}}"><?php echo ($value['id'] == 1) ? implode(' ', array_slice(explode(' ', $value['text']), 0, 1)) : implode(' ', array_slice(explode(' ', $value['text']), 0, 2)); ?></option>
                                                                                    @endforeach
                                                                                    @endif
                                                                                </select>
                                                                                @if ($errors->has('i_turnaround_id'))
                                                                                <span class="help-block help-block-error" >{{ $errors->first('i_turnaround_id') }}</span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Promo Code <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon required" name="v_code" placeholder="Promo code" id="v_code"/>
                                                                        @if ($errors->has('v_code'))
                                                                        <span class="help-block help-block-error" >{{ $errors->first('v_code') }}</span>
                                                                        @endif 
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Description </label>
                                                                        <textarea class="form-control  input-icon" name="v_description" placeholder="Description" id="v_description" maxlength="255"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Promo Code Type <span class="text-danger"> *</span></label>
                                                                        <!-- <select class="form-control form-control-sm input-icon required selectpicker" id="e_is_fixed" name="e_is_fixed" placeholder="promo code type">
                                                                            <option value="" >Select</option>
                                                                            <option value="0" >Percentage</option>
                                                                            <option value="1" >Fixed Amount</option>
                                                                        </select> -->
                                                                        <div class="row ">
                                                                            <div class="col-6">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio radio-primary main-group">
                                                                                        <input type="radio" class="new-control-input switch required-one" id="percentage" name="e_is_fixed" placeholder="promo code type" value="0" groupid="Promo Code Type" checked="">
                                                                                        <span class="new-control-indicator"></span>Percentage
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio radio-primary">
                                                                                        <input type="radio" class="new-control-input switch required-one" id="fixed" name="e_is_fixed" placeholder="promo code type" value="1">
                                                                                        <span class="new-control-indicator"></span>Fixed Amount
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label" id="amt_text">Percentage <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon required digit max_amount" name="i_discount" placeholder="Percentage" id="i_discount"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row max_dis_amt_div">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label" id="">Maximum discount amount <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit required max_discount_amount" name="max_discount_amount" placeholder="Maximum discount amount" id="max_discount_amount"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Min Order Value </label>
                                                                        <input type="text" class="form-control form-control-sm input-icon" name="i_min_order_value" placeholder="Min Order Value" id="i_min_order_value"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> For No. of Orders </label>
                                                                        <input type="text" class="form-control form-control-sm input-icon" name="no_of_orders" placeholder="For No of Orders" id="order_number"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Start Date <span class="text-danger">*</span></label>
                                                                                <input type="text" class="form-control form-control-sm input-icon required" name="d_starts_date" placeholder="Start Date" id="d_starts_date"/>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Expiry Date </label>
                                                                                <input type="text" class="form-control form-control-sm input-icon" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date"/>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputState" class="control-label ">Status <span class="text-danger"> *</span></label>
                                                                        <!-- <select class="form-control form-control-sm input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                                                                            <option value="">Select</option>
                                                                            <option value="1" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                                                            <option value="0" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                                                                        </select> -->
                                                                        <div class="form-group">
                                                                            <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                                                <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" checked="checked">
                                                                                <span class="slider"></span>
                                                                            </label>
                                                                        </div>
                                                                        @if ($errors->has('e_status'))
                                                                        <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                                                                        @endif  
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <button type="submit" class="btn btn-primary" id="profile-btn" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                                            <a href="{{ ADMIN_URL }}promocodes" class="btn btn-outline-danger button-previous">Cancel </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="tab-pane fade" id="underline-profile" role="tabpanel" aria-labelledby="underline-profile-tab">
                                        <form role="form" class="mb-5" method="post" id="frmAddSampling" name="frmAddSampling" onsubmit="return false;" action="{{ action('Admin\PromocodesController@anyAdd') }}" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-xl-12 col-lg-12 col-md-12 mt-md-0 mt-4">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Customers <span class="text-danger"> *</span></label>
                                                                        <div class="row">
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all_sampling" name="is_for_all" id="is_for_all" value="1" groupid="order_type" checked="checked">
                                                                                        <span class="new-control-indicator"></span>All customer
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all_sampling" name="is_for_all" id="is_for_all" value="2" groupid="order_type">
                                                                                        <span class="new-control-indicator"></span>New customers only
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch is_for_all_sampling" name="is_for_all" id="is_for_all" value="0" groupid="order_type">
                                                                                        <span class="new-control-indicator"></span>Individual customer
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        @if ($errors->has('order_type'))
                                                                        <span class="help-block help-block-error" >{{ $errors->first('order_type') }}</span>
                                                                        @endif 
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row customer_list_sampling hide">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                                                                        <input type="hidden" name="for" value="sampling" id="request_for">
                                                                        <div class="customers-boxs">
                                                                            <select class="selectpicker form-control" multiple data-actions-box="true" data-selected-text-format="count > 1" id="customer_sampling" name="customers[]" placeholder="customers">
                                                                                @if(isset($samplingcustomer)&&!empty($samplingcustomer))
                                                                                @foreach($samplingcustomer as $value)
                                                                                <option value="{{$value->enc_id}}"><?php echo $value->v_cust_id . '-' . $value->v_firstname . ' ' . $value->v_lastname ?></option>
                                                                                @endforeach
                                                                                @endif
                                                                            </select>
                                                                            <!-- <select class="form-control input-icon required multiselect-toggle-sampling-selection" multiple="multiple" id="customers" name="customers[]" placeholder="customers">
                                                                                @if(isset($customers)&&!empty($customers))
                                                                                @foreach($customers as $val)
                                                                                <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                                                                @endforeach
                                                                                @endif
                                                                            </select>
                                                                            <button type="button" class="btn btn-primary multiselect-toggle-selection-sampling-button ml-2">Select All</button> -->
                                                                            @if ($errors->has('customers'))
                                                                            <span class="help-block help-block-error" >{{ $errors->first('customers') }}</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Description </label>
                                                                        <textarea class="form-control  input-icon" name="v_description" placeholder="Description" id="description" maxlength="255"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Promo Code Type <span class="text-danger"> *</span></label>
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio radio-primary">
                                                                                        <input type="radio" class="new-control-input switch" id="percentage" name="e_is_fixed" data-page="sampling" placeholder="promo code type" value="2" checked="">
                                                                                        <span class="new-control-indicator"></span>Discount
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio radio-primary">
                                                                                        <input type="radio" class="new-control-input switch" id="fixed" name="e_is_fixed" data-page="sampling" placeholder="promo code type" value="3">
                                                                                        <span class="new-control-indicator"></span>Free
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row" id="amt_field">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label ">Discount (%) <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit required" name="i_discount" placeholder="Discount (%)" id="i_discount"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row max_dis_amt_sampling_div">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label" id="">Maximum discount amount <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit required" name="max_discount_amount" placeholder="Maximum discount amount" id="max_discount_amount_sampling"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> For No. of Orders </label>
                                                                        <input type="text" class="form-control form-control-sm input-icon" name="no_of_orders" placeholder="For No of Orders" id="order_number"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Start Date <span class="text-danger">*</span></label>
                                                                                <input type="text" class="form-control form-control-sm input-icon required d_starts_date" name="d_starts_date" placeholder="Start Date" id="d_starts_date"/>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Expiry Date </label>
                                                                                <input type="text" class="form-control form-control-sm input-icon d_expiry_date" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date"/>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputState" class="control-label ">Status <span class="text-danger"> *</span></label>
                                                                        <div class="form-group">
                                                                            <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                                                <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" checked="checked">
                                                                                <span class="slider"></span>
                                                                            </label>
                                                                        </div>
                                                                        @if ($errors->has('e_status'))
                                                                        <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                                                                        @endif  
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <button type="submit" class="btn btn-primary" id="profile-btn" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                                            <a href="{{ ADMIN_URL }}promocodes" class="btn btn-outline-danger button-previous">Cancel </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="tab-pane fade" id="underline-design" role="tabpanel" aria-labelledby="underline-design-tab">
                                        <form role="form" class="mb-5" method="post" id="frmAddDesign" name="frmAddDesign" onsubmit="return false;" action="{{ action('Admin\PromocodesController@anyAdd') }}" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-xl-12 col-lg-12 col-md-12 mt-md-0 mt-4">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <input type="hidden" name="for" value="design" id="request_for">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Promo Code <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon required" name="v_code_design" placeholder="Promo code" id="v_code_design"/>
                                                                        @if ($errors->has('v_code_design'))
                                                                        <span class="help-block help-block-error" >{{ $errors->first('v_code_design') }}</span>
                                                                        @endif 
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Description </label>
                                                                        <textarea class="form-control  input-icon" name="v_description" placeholder="Description" id="description" maxlength="255"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Promo Code Type <span class="text-danger"> *</span></label>
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio radio-primary">
                                                                                        <input type="radio" class="new-control-input switch" id="percentage" name="e_is_fixed" data-page="design" placeholder="promo code type" value="2" checked="">
                                                                                        <span class="new-control-indicator"></span>Discount
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio radio-primary">
                                                                                        <input type="radio" class="new-control-input switch" id="fixed" name="e_is_fixed" data-page="design" placeholder="promo code type" value="3">
                                                                                        <span class="new-control-indicator"></span>Free
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row" id="design_discount">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label ">Discount (%) <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit required" name="i_discount" placeholder="Discount (%)" id="i_discount"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row max_dis_amt_design_div">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label" id="">Maximum discount amount <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit required" name="max_discount_amount" placeholder="Maximum discount amount" id="max_discount_amount_design"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> For No. of Items </label>
                                                                        <input type="text" class="form-control form-control-sm input-icon" name="no_of_orders" placeholder="For No of Items" id="order_number"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Start Date <span class="text-danger">*</span></label>
                                                                                <input type="text" class="form-control form-control-sm input-icon required d_starts_date" name="d_starts_date" placeholder="Start Date" id="d_starts_date"/>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Expiry Date </label>
                                                                                <input type="text" class="form-control form-control-sm input-icon d_expiry_date" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date"/>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputState" class="control-label ">Status <span class="text-danger"> *</span></label>
                                                                        <div class="form-group">
                                                                            <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                                                <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" checked="checked">
                                                                                <span class="slider"></span>
                                                                            </label>
                                                                        </div>
                                                                        @if ($errors->has('e_status'))
                                                                        <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                                                                        @endif  
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <button type="submit" class="btn btn-primary" id="profile-btn" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                                            <a href="{{ ADMIN_URL }}promocodes" class="btn btn-outline-danger button-previous">Cancel </a>
                                                        </div>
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
    </div>
</div>
</div>

<script>
    $(document).ready(function () {
        var applications = '{!! json_encode($applications) !!}';
        applications = JSON.parse(applications);
        $('input[name="order_type[]"]').change(function () {
            var value = $(this).val();
            var application_option = '';

            if (value == 'Vectors') {
                if (!$("#embroidery").prop('checked')) {
                    $('.form-group #i_application_id').attr('disabled', true);
                }
            } else {
                if ($(this).prop('checked')) {
                    $('.form-group #i_application_id').removeAttr('disabled');
                    $.each(applications.embroidery, function (val, label) {
                        application_option += '<option value="' + label.id + '">' + label.name + '</option>';
                    });
                } else {
                    $('.form-group #i_application_id').attr('disabled', true);
                    //$('.selectpicker').selectpicker('refresh');
                }
            }

            if (value == "Both") {
                if ($(this).prop('checked')) {
                    $('input[name="order_type[]"]').not(this).prop('checked', true);
                    //$('input[name="order_type[]"]').not(this).prop('disabled', true);
                    $('.form-group #i_application_id').removeAttr('disabled');
                } else {
                    $('input[name="order_type[]"]').not(this).prop('checked', false);
                    //$('input[name="order_type[]"]').not(this).prop('disabled', false); 
                }
            } else {
                if ($("#embroidery").prop('checked') && $("#vectors").prop('checked')) {
                    $('#both').prop('checked', true);
                } else {
                    $('#both').prop('checked', false);
                }
            }
            $('.form-group #i_application_id').html(application_option);
            $('.form-group #i_application_id').selectpicker('val', application_option);
            $('.selectpicker').selectpicker('refresh');

        });

        $('input[name="e_is_fixed"]').change(function () {
            var value = $(this).val();
            if (value == '0') {
                $("#i_discount").attr('placeholder', 'Percentage');
                $(".max_dis_amt_div").removeClass('hide');
                $("#max_discount_amount").addClass('required');
                $("#amt_text").text("Percentage");
            } else if (value == '1') {
                $("#i_discount").attr('placeholder', 'Amount');
                $(".max_dis_amt_div").addClass('hide');
                $("#max_discount_amount").removeClass('required');
                $("#amt_text").text("Amount");
            }
            if (value == '2') {
                var page = $(this).attr('data-page');
                $("#amt_field").removeClass('hide');
                if (page == 'sampling') {
                    $(".max_dis_amt_sampling_div").removeClass('hide');
                    $("#max_discount_amount_sampling").addClass('required');
                } else if (page == 'design') {
                    $(".max_dis_amt_design_div").removeClass('hide');
                    $("#max_discount_amount_design").addClass('required');
                }
                $("#amt_field #i_discount").addClass('required');
                $("#design_discount #i_discount").addClass('required');
                $("#design_discount").removeClass('hide');
//                if ($(this).prop('checked')) {
//                } else {
//                }
            } else if (value == '3') {
                var page = $(this).attr('data-page');
                $("#amt_field #i_discount").removeClass('required');
                $("#amt_field").addClass('hide');
                if (page == 'sampling') {
                    $(".max_dis_amt_sampling_div").addClass('hide');
                    $("#max_discount_amount_sampling").removeClass('required');
                } else if (page == 'design') {
                    $(".max_dis_amt_design_div").addClass('hide');
                    $("#max_discount_amount_design").removeClass('required');
                }
                $("#design_discount #i_discount").removeClass('required');
                $("#design_discount").addClass('hide');

            }

        });
        $("#d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            startDate: new Date(),
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('#d_expiry_date').datepicker('setStartDate', startDate);
            $('#d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('#d_expiry_date').datepicker('setStartDate', null);
        }).datepicker("setDate", new Date());
        ;

        $("#d_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('#d_starts_date').datepicker('setEndDate', endDate);
            $('#d_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('#d_starts_date').datepicker('setEndDate', null);
        });

        $(".d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            startDate: new Date(),
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_expiry_date').datepicker('setStartDate', startDate);
            $('.d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_expiry_date').datepicker('setStartDate', null);
        }).datepicker("setDate", new Date());
        ;

        $(".d_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.d_starts_date').datepicker('setEndDate', endDate);
            $('.d_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_starts_date').datepicker('setEndDate', null);
        });

        $('.multiselect-toggle-selection, .multiselect-toggle-sampling-selection').multiselect({
            enableFiltering: true,
            nonSelectedText: 'Select Customers!',
            includeSelectAllOption: true,
            enableCaseInsensitiveFiltering: true,
        });

        function multiselect_selected($el) {
            var ret = true;
            $('option', $el).each(function (element) {
                if (!!!$(this).prop('selected')) {
                    ret = false;
                }
            });
            return ret;
        }
        function multiselect_selectAll($el) {
            $('option', $el).each(function (element) {
                $el.multiselect('select', $(this).val());
            });
        }
        function multiselect_deselectAll($el) {
            $('option', $el).each(function (element) {
                $el.multiselect('deselect', $(this).val());
            });
        }
        function multiselect_toggle($el, $btn) {
            if (multiselect_selected($el)) {
                multiselect_deselectAll($el);
                $btn.text('Select All');
            } else {
                multiselect_selectAll($el);
                $btn.text('Deselect All');
            }
        }


        // Toggle selection on button click
        $('.multiselect-toggle-selection-button').on('click', function (e) {
            e.preventDefault();
            multiselect_toggle($('.multiselect-toggle-selection'), $(this));
        });

        $('.multiselect-toggle-selection-sampling-button').on('click', function (e) {
            e.preventDefault();
            multiselect_toggle($('.multiselect-toggle-sampling-selection'), $(this));
        });

        $('.is_for_all').click(function () {
            if ($(this).val() == 1 || $(this).val() == 2) {
                $(".customer_list").addClass('hide');
                $("#customers").removeClass('required');

            } else {
                $(".customer_list").removeClass('hide');
                $("#customers").addClass('required');
            }
        });

        $('.is_for_all_sampling').click(function () {
            if ($(this).val() == 1 || $(this).val() == 2) {
                $(".customer_list_sampling").addClass('hide');
                $("#customers_sampling").removeClass('required');

            } else {
                $(".customer_list_sampling").removeClass('hide');
                $("#customers_sampling").addClass('required');
            }
        });

    });
</script>
@stop