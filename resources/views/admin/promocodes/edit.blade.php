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
        <li class="breadcrumb-item active"  aria-current="page">{{$title}}e</li>
    </ol>
</nav>
</div>

<?php
$sampling_custId = '';
$sampling_customer = '';
$sampling_desc = '';
$sampling_type = '';
$sampling_amount = '';
$sampling_startdate = '';
$sampling_enddate = '';
$sampling_status = '';
$sampling_orders = '';

$design_vcode = '';
$design_customer = '';
$design_desc = '';
$design_type = '';
$design_amount = '';
$design_startdate = '';
$design_enddate = '';
$design_status = '';
$design_orders = '';

$promocode_custId = '';
$promocode_customer = '';
$promocode_type = '';
$promocode_order_type = '';
$promocode_application = '';
$promocode_appId = '';
$promocode_desc = '';
$promocode_turnaround = '';
$promocode_amount = '';
$promocode_startdate = '';
$promocode_enddate = '';
$promocode_status = '';
$promocode_orders = '';

$default_class = '';
$class = '';
$design_class = '';
if ($record->promocode_type == 'Sampling') {
    $sampling_custId = $cutomer_ids;
    $sampling_customer = json_decode($cutomer_ids);
    $sampling_desc = $record->v_description;
    $sampling_type = $record->e_is_fixed;
    $sampling_amount = $record->i_discount;
    $sampling_startdate = $record->d_starts_date;
    $sampling_enddate = $record->d_expiry_date;
    $sampling_status = $record->e_status;
    $sampling_orders = $record->no_of_orders;
    $default_class = 'active';
} else if ($record->promocode_type == 'Design') {
    $design_vcode = $record->v_code;
    $design_desc = $record->v_description;
    $design_type = $record->e_is_fixed;
    $design_amount = $record->i_discount;
    $design_startdate = $record->d_starts_date;
    $design_enddate = $record->d_expiry_date;
    $design_status = $record->e_status;
    $design_orders = $record->no_of_orders;
    $design_class = 'active';
} else {
    $promocode_custId = $cutomer_ids;
    $promocode_customer = json_decode($cutomer_ids);
    $promocode_order_type = json_decode($record->order_type);
    $promocode_appId = $record->i_application_id;
    $promocode_application = json_decode($record->i_application_id);
    $promocode_turnaround = json_decode($record->i_turnaround_id);
    $promocode_desc = $record->v_description;
    $promocode_type = $record->e_is_fixed;
    $promocode_amount = $record->i_discount;
    $promocode_startdate = $record->d_starts_date;
    $promocode_enddate = $record->d_expiry_date;
    $promocode_status = $record->e_status;
    $promocode_orders = $record->no_of_orders;
    $class = 'active';
}
?>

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
                                        <a class="nav-link {{$class}}" id="underline-home-tab" {{$record->promocode_type == 'Promocode' ? 'data-toggle="tab"' : ''}} href="#underline-home" role="tab" aria-controls="underline-home" aria-selected="true"> Promocode</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{$default_class}}" id="underline-profile-tab" {{$record->promocode_type == 'Sampling' ? 'data-toggle="tab"' : ''}} href="#underline-profile" role="tab" aria-controls="underline-profile" aria-selected="false"> Sampling</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{$design_class}}" id="design-tab" {{$record->promocode_type == 'Design' ? 'data-toggle="tab"' : ''}} href="#design" role="tab" aria-controls="design" aria-selected="false"> Design</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="lineTabContent-3">
                                    <div class="tab-pane fade show {{$class}}" id="underline-home" role="tabpanel" aria-labelledby="underline-home-tab">
                                        <form role="form" method="post" class="form-horizontal" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\PromocodesController@anyEdit', ['id'=> $id] )}}" enctype="multipart/form-data">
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
                                                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="1" groupid="order_type" {{isset($record->is_for_all) && $record->is_for_all == '1' ? 'checked="checked"' : ''}}>
                                                                                        <span class="new-control-indicator"></span>All customer
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="2" groupid="order_type" {{isset($record->is_for_all) && $record->is_for_all == '2' ? 'checked="checked"' : ''}}>
                                                                                        <span class="new-control-indicator"></span>New customers only
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch is_for_all" name="is_for_all" id="is_for_all" value="0" groupid="order_type" {{isset($record->is_for_all) && $record->is_for_all == '0' ? 'checked="checked"' : ''}}>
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
                                                            <div class="row customer_list {{isset($record->is_for_all) && in_array($record->is_for_all,['1','2'])? 'hide' : ''}}">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                                                                        <input type="hidden" name="for" value="promocode" id="request_for">
                                                                        <input type="hidden" value="{{ action('Admin\PromocodesController@getIndex') }}" name="redirect_url" id="redirect_url">
                                                                        <div class="customers-boxs">
                                                                            <input type="hidden" value="{{$promocode_custId}}" id="customer_ids"/>
                                                                            <select class="selectpicker form-control required " multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="customers" name="customers[]" placeholder="customers">
                                                                                @if(isset($customers)&&!empty($customers))
                                                                                @foreach($customers as $val)
                                                                                <option value="{{$val->enc_id}}" <?php
                                                                                if ($promocode_customer != '') {
                                                                                    echo (in_array($val->enc_id, $promocode_customer)) ? 'selected="selected"' : '';
                                                                                }
                                                                                ?>><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                                                                }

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
                                                                                        <input type="checkbox" class="new-control-input switch required-least-one" name="order_type[]" id="embroidery" value="Embroidery" groupid="order_type" <?php
                                                                                        if ($promocode_order_type != '') {
                                                                                            echo (in_array("Embroidery", $promocode_order_type)) ? 'checked="checked"' : '';
                                                                                        }
                                                                                        ?>>
                                                                                        <span class="new-control-indicator"></span>Embroidery
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="checkbox" class="new-control-input switch" name="order_type[]" id="vectors" value="Vectors" groupid="order_type" <?php
                                                                                        if ($promocode_order_type != '') {
                                                                                            echo (in_array('Vectors', $promocode_order_type)) ? 'checked="checked"' : '';
                                                                                        }
                                                                                        ?>>
                                                                                        <span class="new-control-indicator"></span>Vector Art
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="checkbox" class="new-control-input switch" name="order_type[]" id="both" value="Both">
                                                                                        <span class="new-control-indicator" groupid="order_type" <?php
                                                                                        if ($promocode_order_type != '') {
                                                                                            echo (in_array('Both', $promocode_order_type)) ? 'checked="checked"' : '';
                                                                                        }
                                                                                        ?>></span>Both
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
                                                                                <input type="hidden" name="i_application_id" id="i_app_id" value="{{$promocode_appId}}">
                                                                                <div class="customers-boxs">
                                                                                    <select class="selectpicker form-control required" multiple data-actions-box="true" data-selected-text-format="count > 1" id="i_application_id" name="i_application_id[]" placeholder="Application">
                                                                                        @if(isset($promocode_order_type) && !empty($promocode_order_type) && in_array("Embroidery", $promocode_order_type))
                                                                                        @foreach($applications['embroidery'] as $key => $val)
                                                                                        <option value="{{$key}}" <?php
                                                                                        if ($promocode_application != '') {
                                                                                            echo (in_array($key, $promocode_application)) ? 'selected="selected"' : '';
                                                                                        }
                                                                                        ?>>{{ $val['name'] }}</option>
                                                                                        @endforeach
                                                                                        @endif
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
                                                                                <select class="selectpicker form-control required" multiple data-actions-box="true" data-selected-text-format="count > 1" id="i_turnaround_id" name="i_turnaround_id[]" placeholder="Turnaround">
                                                                                    @if(isset($turnaround)&&!empty($turnaround))
                                                                                    @foreach($turnaround as $value)
                                                                                    <option value="{{$value['id']}}" <?php
                                                                                    if ($promocode_turnaround != '') {
                                                                                        echo (in_array($value['id'], $promocode_turnaround)) ? 'selected="selected"' : '';
                                                                                    }
                                                                                    ?>><?php echo ($value['id'] == 1) ? implode(' ', array_slice(explode(' ', $value['text']), 0, 1)) : implode(' ', array_slice(explode(' ', $value['text']), 0, 2)); ?></option>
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
                                                                        <input type="text" class="form-control form-control-sm input-icon required" name="v_code" placeholder="Promo code" id="v_code_design" value="{{ $record->v_code }}"/>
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
                                                                        <textarea class="form-control  input-icon" name="v_description" placeholder="Description" id="v_description" maxlength="255">{{ $promocode_desc }}</textarea>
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
                                                                                        <input type="radio" class="new-control-input switch required-one" id="percentage" name="e_is_fixed" placeholder="promo code type" value="0" groupid="Promo Code Type" <?php echo ($promocode_type == '0') ? 'checked="checked"' : ''; ?>>
                                                                                        <span class="new-control-indicator"></span>Percentage
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio radio-primary">
                                                                                        <input type="radio" class="new-control-input switch required-one" id="fixed" name="e_is_fixed" placeholder="promo code type" value="1" <?php echo ($promocode_type == '1') ? 'checked="checked"' : ''; ?>>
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
                                                                        <label for="inputAddress" class="control-label " id="amt_text"> {{ ($promocode_type == '0') ? 'Percentage' : 'Amount '}}<span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon required digit max_amount" name="i_discount" placeholder="{{ ($promocode_type == '0') ? 'Percentage' : 'Amount '}}" id="i_discount" value="{{ $promocode_amount }} "/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row max_dis_amt_div {{ ($promocode_type == '0') ? '' : 'hide'}}">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label" id="">Maximum discount amount <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit required" name="max_discount_amount" placeholder="Maximum discount amount" id="max_discount_amount" value="{{ $record->max_discount_amount }}"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Min Order Value </label>
                                                                        <input type="text" class="form-control form-control-sm input-icon" name="i_min_order_value" placeholder="Min Order Value" id="i_min_order_value" value="{{ $record->i_min_order_value }}"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> For No. of Orders </label>
                                                                        <input type="text" class="form-control form-control-sm input-icon" name="no_of_orders" placeholder="For No of Orders" id="order_number" value="{{ $promocode_orders }} "/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Start Date <span class="text-danger">*</span></label>
                                                                                <input type="text" class="form-control form-control-sm input-icon required" name="d_starts_date" placeholder="Start Date" id="d_starts_date" value="{{ date('m/d/Y', strtotime($promocode_startdate)) }}"/>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Expiry Date </label>
                                                                                <input type="text" class="form-control form-control-sm input-icon" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ strtotime($promocode_enddate) > 0 ? date('m/d/Y', strtotime($promocode_enddate)) : ''}}"/>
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
                                                                                <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($promocode_status == '1') checked="checked"; @endif @endif>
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
                                    <div class="tab-pane fade show {{$default_class}}" id="underline-profile" role="tabpanel" aria-labelledby="underline-profile-tab">
                                        <form role="form" method="post" class="form-horizontal" id="frmEditSampling" name="frmEditSampling" onsubmit="return false;" action="{{action('Admin\PromocodesController@anyEdit', ['id'=> $id] )}}" enctype="multipart/form-data">
                                            <input type="hidden" name="for" value="sampling" id="request_for">
                                            <input type="hidden" value="{{ action('Admin\PromocodesController@getIndex') }}" name="redirect_url" id="redirect_url">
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
                                                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all_sampling" name="is_for_all" id="is_for_all" value="1" groupid="order_type" {{isset($record->is_for_all) && $record->is_for_all == '1' ? 'checked="checked"' : ''}}>
                                                                                        <span class="new-control-indicator"></span>All customer
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch required-least-one is_for_all_sampling" name="is_for_all" id="is_for_all" value="2" groupid="order_type" {{isset($record->is_for_all) && $record->is_for_all == '2' ? 'checked="checked"' : ''}}>
                                                                                        <span class="new-control-indicator"></span>New customers only
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-checkbox checkbox-primary">
                                                                                        <input type="radio" class="new-control-input switch is_for_all_sampling" name="is_for_all" id="is_for_all" value="0" groupid="order_type" {{isset($record->is_for_all) && $record->is_for_all == '0' ? 'checked="checked"' : ''}}>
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
                                                            <div class="row customer_list_sampling {{isset($record->is_for_all) && in_array($record->is_for_all,['1','2'])? 'hide' : ''}}">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                                                                        <div class="customers-boxs">
                                                                            <select class="selectpicker form-control required" multiple data-actions-box="true" data-selected-text-format="count > 1" id="customer" name="customers[]" placeholder="customers">
                                                                                @if(isset($customers)&&!empty($customers))
                                                                                @foreach($customers as $val)
                                                                                <option value="{{$val->enc_id}}" 
                                                                                <?php
                                                                                if ($sampling_customer != '') {
                                                                                    echo (in_array($val->enc_id, $sampling_customer)) ? 'selected="selected"' : '';
                                                                                }
                                                                                ?>><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                                                                @endforeach
                                                                                @endif
                                                                            </select>
                                                                            <input type="hidden" name="sampling_for" value="{{$sampling_custId}}" id="sampling_customer_ids">
                                                                            <!-- <select class="form-control input-icon required multiselect-toggle-sampling-selection" multiple="multiple" id="sampling_customers" name="customers[]" placeholder="customers">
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
                                                                        <textarea class="form-control  input-icon" name="v_description" placeholder="Description" id="description" maxlength="255">{{ $sampling_desc }}</textarea>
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
                                                                                        <input type="radio" class="new-control-input switch" id="percentage" name="e_is_fixed" placeholder="promo code type" value="2" <?php echo ($sampling_type == '2') ? 'checked="checked"' : ''; ?>>
                                                                                        <span class="new-control-indicator"></span>Discount
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio radio-primary">
                                                                                        <input type="radio" class="new-control-input switch" id="fixed" name="e_is_fixed" placeholder="promo code type" value="3" <?php echo ($sampling_type == '3') ? 'checked="checked"' : ''; ?>>
                                                                                        <span class="new-control-indicator"></span>Free
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row <?php echo ($sampling_type == '2') ? '' : 'hide'; ?>" id="amt_field">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label ">Discount (%)<span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit" name="i_discount" placeholder="Discount (%)" id="i_discount" value="{{$sampling_amount}}" />
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row max_dis_amt_sampling_div {{ ($sampling_type == '2') ? 'hide' : ''}}">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label" id="">Maximum discount amount <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit required" name="max_discount_amount" placeholder="Maximum discount amount" id="max_discount_sampling_amount" value="{{ $record->max_discount_amount }}"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> For No. of Orders </label>
                                                                        <input type="text" class="form-control form-control-sm input-icon" name="no_of_orders" placeholder="For No of Orders" id="order_number" value="{{ $sampling_orders }}"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Start Date <span class="text-danger">*</span></label>
                                                                                <input type="text" class="form-control form-control-sm input-icon required d_starts_date" name="d_starts_date" placeholder="Start Date" id="d_starts_date" value="{{$sampling_startdate}}" />
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Expiry Date </label>
                                                                                <input type="text" class="form-control form-control-sm input-icon d_expiry_date" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ strtotime($sampling_enddate) > 0 ? date('m/d/Y', strtotime($sampling_enddate)) : ''}}" />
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
                                                                                <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($sampling_status == '1') checked="checked"; @endif @endif>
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
                                    <div class="tab-pane fade show {{$design_class}}" id="design" role="tabpanel" aria-labelledby="design-tab">
                                        <form role="form" method="post" class="form-horizontal" id="frmEditDesign" name="frmEditDesign" onsubmit="return false;" action="{{action('Admin\PromocodesController@anyEdit', ['id'=> $id] )}}" enctype="multipart/form-data">
                                            <input type="hidden" name="for" value="design" id="request_for">
                                            <input type="hidden" value="{{ action('Admin\PromocodesController@getIndex') }}" name="redirect_url" id="redirect_url">
                                            <div class="row">
                                                <div class="col-xl-12 col-lg-12 col-md-12 mt-md-0 mt-4">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> Promo Code <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon required" name="v_code" placeholder="Promo code" id="v_code" value="{{ $record->v_code }}"/>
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
                                                                        <textarea class="form-control  input-icon" name="v_description" placeholder="Description" id="description" maxlength="255">{{ $design_desc }}</textarea>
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
                                                                                        <input type="radio" class="new-control-input switch" id="percentage" name="e_is_fixed" placeholder="promo code type" value="2" <?php echo ($design_type == '2') ? 'checked="checked"' : ''; ?>>
                                                                                        <span class="new-control-indicator"></span>Discount
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="n-chk">
                                                                                    <label class="new-control new-radio radio-primary">
                                                                                        <input type="radio" class="new-control-input switch" id="fixed" name="e_is_fixed" placeholder="promo code type" value="3" <?php echo ($design_type == '3') ? 'checked="checked"' : ''; ?>>
                                                                                        <span class="new-control-indicator"></span>Free
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row <?php echo ($design_type == '2') ? '' : 'hide'; ?>" id="amt_field">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label ">Discount (%) <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit" name="i_discount" placeholder="Discount (%)" id="i_discount" value="{{$design_amount}}" />
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row max_dis_amt_design_div {{ ($design_type == '2') ? '' : 'hide'}}">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label" id="">Maximum discount amount <span class="text-danger"> *</span></label>
                                                                        <input type="text" class="form-control form-control-sm input-icon digit required" name="max_discount_amount" placeholder="Maximum discount amount" id="max_discount_design_amount" value="{{ $record->max_discount_amount }}"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="inputAddress" class="control-label "> For No. of Items </label>
                                                                        <input type="text" class="form-control form-control-sm input-icon" name="no_of_orders" placeholder="For No of Items" id="order_number" value="{{ $design_orders }}"/>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Start Date <span class="text-danger">*</span></label>
                                                                                <input type="text" class="form-control form-control-sm input-icon required d_starts_date" name="d_starts_date" placeholder="Start Date" id="d_starts_date" value="{{date('m/d/Y', strtotime($design_startdate))}}" />
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">Expiry Date </label>
                                                                                <input type="text" class="form-control form-control-sm input-icon d_expiry_date" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ strtotime($design_enddate) > 0 ? date('m/d/Y', strtotime($design_enddate)) : ''}}" />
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
                                                                                <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($design_status == '1') checked="checked"; @endif @endif>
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
<!-- <div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-edit"></i> {{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\PromocodesController@anyEdit', ['id'=> $id] )}}" enctype="multipart/form-data">

                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Promo Code: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon required" name="v_code" placeholder="Promo code" id="v_code" value="{{ $record->v_code }}"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Description: </label>
                                        <div class="col-md-4">
                                            <textarea class="form-control input-icon" name="v_description" placeholder="Description" id="v_description" maxlength="255">{{ $record->v_description }}</textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Promo Code Type: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon required" id="e_is_fixed" name="e_is_fixed" placeholder="promo code type">
                                                <option value="" >--Select--</option>
                                                <option value="0" {{ $record->e_is_fixed == '0' ? ' selected=""' :  ''}}>Percentage</option>
                                                <option value="1" {{ $record->e_is_fixed == '1' ? ' selected=""' :  ''}}>Fixed Amount</option>
                                            </select>
                                        </div>
                                    </div>																
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Amount: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon required digit" name="i_discount" placeholder="Amount" id="i_discount" value="{{ $record->i_discount }} "/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Min Order Value: </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon" name="i_min_order_value" placeholder="Min Order Value" id="i_min_order_value" value="{{ $record->i_min_order_value }} "/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Start Date:  <span class="redLabel"> *</span></label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon required" name="d_starts_date" placeholder="Start Date" id="d_starts_date" value="{{ date('m/d/Y', strtotime($record->d_starts_date)) }}" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Expiry Date: </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ strtotime($record->d_expiry_date) > 0 ? date('m/d/Y', strtotime($record->d_expiry_date)) : ''}}"/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Status:
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon" id="e_status" name="e_status" placeholder="Status">
                                                <option value="1" {{ $record->e_design_type == '1' ? 'selected=""' : '' }}>{{ACTIVE_STATUS}}</option>
                                                <option value="0" {{ $record->e_design_type == '0' ? 'selected=""' : '' }}>{{INACTIVE_STATUS}}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-9">
                                    <button type="submit" class="btn blue-madison button-next">Save  <i class="fa fa-check-square-o "></i></button>
                                    <a href="{{ ADMIN_URL }}promocodes" class=" btn default button-previous">Cancel </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> -->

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

        /*if($('input[name="order_type[]"]:checked').length > 0) {
         $('input[name="order_type[]"]').trigger('change');
         }*/

        $('input[name="e_is_fixed"]').change(function () {
            var value = $(this).val();
            if (value == '0') {
                $("#i_discount").attr('placeholder', 'Percentage');
                $("#amt_text").text("Percentage");
            } else if (value == '1') {
                $("#i_discount").attr('placeholder', 'Amount');
                $("#amt_text").text("Amount");
            }
            if (value == '2') {
                if ($(this).prop('checked')) {
                    $("#amt_field").removeClass('hide');
                } else {
                    $("#amt_field").addClass('hide');
                }
            } else if (value == '3') {
                $("#amt_field").addClass('hide');
            }

        });
        $("#d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            // startDate: new Date(),
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('#d_expiry_date').datepicker('setStartDate', startDate);
            $('#d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('#d_expiry_date').datepicker('setStartDate', null);
        });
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
            // startDate: new Date(),
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_expiry_date').datepicker('setStartDate', startDate);
            $('.d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_expiry_date').datepicker('setStartDate', null);
        })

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
        $('.is_for_all').click(function () {
            console.log($(this).val());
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