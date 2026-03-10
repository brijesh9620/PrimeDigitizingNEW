@extends('layouts.main')
@section('content')
<script>
    var priceSettings = '{!! json_encode($priceSettings) !!}';
    priceSettings = $.parseJSON(priceSettings);</script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>
<!--<script src='https://www.google.com/recaptcha/api.js'></script>-->
<link href="{{ FRONT_ASSET_URL }}css/new-developer.css" rel="stylesheet" />
<script src="https://js.stripe.com/v3/"></script>
<!-- Place Order Page -->
<div id="place-order-page">
    <!-- Container -->
    <div class="container">
        <!-- Content Card One -->
        <div class="content placeorder-bg">
            <!-- Message -->
            <div class="row">
                <div class="col-md-12">
                    @include('partials.alert_messages')
                </div>
            </div>
            <!-- End Message -->

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <!-- Content Card One -->
                        <form action="{{ SITE_URL }}place-order" method="post" id="placeOrderFrm" enctype="multipart/form-data">
                            <input type="hidden" name="offset" id="offset">
                            <input type="hidden" name="tz_string" id="tz_string">
                            <input name="request_for" id="request_for" type="hidden" value="{{ old('request_for', $request_for) }}">
                            <input name="request_type" type="hidden" value="Embroidery">
                            <input type="hidden" id="customer_level_id" value='{{(auth()->guard('web')->check())?auth()->guard('web')->user()->customer_level_id:null}}'>
                            <!-- Drag & drop files -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group file-input-div">
                                        <input type="hidden" name="file_count" id="file_count" value="0">
                                        <input type="hidden" name="file_count" id="cnt" value="0">
                                        <label class="col-form-label">Your Design <span class="text-danger">*</span></label>
                                        <span class="form-text text-muted">Maximum file size 5MB. Upload upto 5 files.</span>
                                        <div class="design-row">
                                            <div class="v_design_div" id="v_design_div_1" data-key="1">
                                                <input type="file" class="file-input required-file file_extension" id="v_design_1" name="v_design[]" multiple="multiple" data-fouc data-key="1">
                                            </div>

                                        </div>
                                    </div>
                                    <input type="hidden" name="file_input_uploaded_files_count" id="file_input_uploaded_files_count" value="">
                                    <input type="hidden" name="file_input_uploaded_files" id="file_input_uploaded_files" value="">
                                    <input type="hidden" name="file_input_removed_files" id="file_input_removed_files" value="">
                                    <input type="hidden" name="file_input_uploaded_files_names" id="file_input_uploaded_files_names" value="">
                                </div>
                            </div>
                            <!-- End Drag & drop files -->

                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Design Name <span class="text-danger">*</span></label>
                                        <div class="text-area">
                                            <input type="text" class="form-control py-0 required alphanumericspace" id="v_design_name" placeholder="Name" name="v_design_name" value="{{ old('v_design_name') }}">
                                        </div>
                                        @if ($errors->has('v_design_name'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_design_name') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group po-number">
                                        <label class="col-form-label">PO number</label>
                                        <div class="text-area">
                                            <input type="text" class="form-control py-0 number" placeholder="" name="v_po_number" id="v_po_number" value="{{ old('v_po_number') }}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Dimensions <span class="text-danger">*</span> <span data-popup="popover" data-trigger="hover" data-content="Enter 1 dimension to let the design's aspect ratio determine the other. Or leave blank to let our digitizer decide. All orders over 125mm (5 inches) are considered back designs." ><i class='icon-info22'></i></span></label>
                                        <!--data-html="true"-->
                                        <div class="text-area">
                                            <div class="row">
                                                <div class="col-12 col-sm-4 dimension-size">
                                                    <input type="text" class="form-control required number max-value-Dimensions maxlengthdecimal" placeholder="Dimensions" name="d_dimensions_width" value="{{ old('d_dimensions_width') }}" groupid="dimension" max-value="10000" maxlengthdecimal="2">
                                                    @if ($errors->has('d_dimensions_width'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_width')}}</span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-sm-4">
                                                    <select class="form-control select required" id="e_dimensions_type" name="e_dimensions_type" data-fouc data-placeholder="Select">
                                                        <option value=""></option>
                                                        <!--<option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>Measurement</option>-->
                                                        <option value="Inches" {{ old('e_dimensions_type') == 'Inches' ? ' selected=""' : 'selected=""' }}>inches</option>
                                                        <option value="cm" {{ old('e_dimensions_type') == 'cm' ? ' selected=""' : '' }}>cm</option>
                                                        <option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>mm</option>
                                                    </select>
                                                    @if ($errors->has('e_dimensions_type'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('e_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-sm-4">
                                                    <select class="form-control select required" name="d_dimensions_type" data-placeholder="Select" data-fouc>
                                                        <!--Width/Height-->
                                                        <option value=""></option>
                                                        <option value="Width" {{ old('d_dimensions_type') == 'Width' ? ' selected=""' : 'selected=""' }}>Width</option>
                                                        <option value="Height" {{ old('d_dimensions_type') == 'Height' ? ' selected=""' : '' }}>Height</option>
                                                    </select>
                                                    @if ($errors->has('d_dimensions_type'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group design-type">
                                        <label class="col-form-label">Design type <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple two-input-col clearfix">
                                            <div class="item">
                                                <input type="radio" class="required" id="design_type_simple" name="e_design_type" placeholder="Design type" value="Simple" {{ old('e_design_type') == 'Simple' ? ' checked=""' : '' }}>
                                                       <label for="design_type_simple">Simple</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="design_type_complex" name="e_design_type" value="Complex" {{ old('e_design_type') == 'Complex' ? ' checked=""' : '' }}>
                                                       <label for="design_type_complex">Complex</label>
                                            </div>
                                        </div>
                                        <div class="e_design_type_error d.none"></div> 
                                        @if ($errors->has('e_design_type'))
                                        <span class="help-block help-block-error" >{{ $errors->first('e_design_type') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group application-icon">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Application <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="application_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->application_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 lock_unlock cursor-pointer" data-value="application" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->application_id) != '' ? 'unlock' : 'lock' }}" id="lock_application" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->application_id) != '' ? $customerLockDetail->application_id : '' }}" data-field="application_id" >
                                                        <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->application_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Application <span class="text-danger">*</span></label> -->
                                        <div class="form-select-multiple">
                                            <?php $i = 0; ?>
                                            @foreach($enableApplicationId as $key => $val)
                                            <?php
                                            $class = '';
                                            if ($i == 0) {
                                                $class = "required";
                                            }
                                            ?>
                                            <div class="item">
                                                <input type="radio" class="{{$class}}" placeholder="Application" id="v_application_{{ $val }}" name="v_application" value="{{ $val }}" lock_id = "lock_application" data-field="application" {{ (old('v_application') == $val ? ' checked=""' : !empty($customerLockDetail) && $customerLockDetail->application_id != '' && $customerLockDetail->application_id == $val) ? ' checked=""' : ''  }}>
                                                <label for="v_application_{{ $val }}">{{ $order_option['application'][$val] }}</label>
                                                <?php
                                                $v_image = [];
                                                $v_active_image = [];
                                                if (isset($applicationData[$key]['v_image']) && $applicationData[$key]['v_image'] != '') {
                                                    $v_image = json_decode($applicationData[$key]['v_image']);
                                                    if (json_last_error() !== 0) {
                                                        $v_image[] = $applicationData[$key]['v_image'];
                                                    }
                                                }
                                                if (isset($applicationData[$key]['v_active_image']) && $applicationData[$key]['v_active_image'] != '') {
                                                    $v_active_image = json_decode($applicationData[$key]['v_active_image']);
                                                    if (json_last_error() !== 0) {
                                                        $v_active_image[] = $applicationData[$key]['v_active_image'];
                                                    }
                                                }
                                                ?>
                                                @if(isset($v_image) && !empty($v_image) && isset($v_active_image) && !empty($v_active_image))
                                                <div class="icons">
                                                    @foreach ($v_image as $index => $image)
                                                    @if(Storage::disk('s3')->exists(APPLICATION_PATH . '/' . $image))
                                                    <img class="rightIcon default" src="{{ \App\Http\Controllers\AuthenticateController::getURI($image,'application')}}" width="30" alt="{{ $order_option['application'][$val] }}" />
                                                    @endif
                                                    @endforeach
                                                    @foreach ($v_active_image as $index => $active_image)
                                                    @if(Storage::disk('s3')->exists(APPLICATION_PATH . '/' . $active_image))
                                                    <img class="rightIcon active" src="{{ \App\Http\Controllers\AuthenticateController::getURI($active_image,'application')}}" width="30" alt="{{ $order_option['application'][$val] }}" />
                                                    @endif
                                                    @endforeach
                                                </div>
                                                @endif
                                            </div>
                                            <?php $i++; ?>
                                            @endforeach
                                        </div>
                                        <div class="e_application_error d.none"></div> 
                                        @if ($errors->has('v_application'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_application') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group application-icon">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Turnaround <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="turnaround_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->turnaround_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 lock_unlock cursor-pointer" data-value="turnaround" data-type="{{ (!empty($customerLockDetail) && ($customerLockDetail->turnaround_id)) != '' ? 'unlock' : 'lock' }}" id="lock_turnaround" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->turnaround_id) != '' ? $customerLockDetail->turnaround_id : '' }}" data-field="turnaround_id">  <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->turnaround_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Turnaround <span class="text-danger">*</span></label> -->
                                        <div class="form-select-multiple">
                                            <?php $i = 0; ?>
                                            @foreach($order_option['turnaround'] as $val => $label)
                                            <?php
                                            $class = '';
                                            if ($i == 0) {
                                                $class = "required";
                                            }
                                            ?>
                                            <div class="item">
                                                <input type="radio" class="{{$class}}" placeholder="Turnaround" id="v_turnaround_{{ $val }}" name="v_turnaround" value="{{ $val }}"  lock_id = "lock_turnaround" data-field="turnaround" {{ (old('v_turnaround') == $val ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->turnaround_id != '' && $customerLockDetail->turnaround_id == $val)) ? ' checked=""' : '' }}>
                                                <label for="v_turnaround_{{ $val }}">{{ $label }}</label>
                                                <div class="icons">
                                                    @if($turnaroundData[$val]['v_image'] !== null && Storage::disk('s3')->exists(TURNAROUND_PATH . '/' . $turnaroundData[$val]['v_image']))
                                                    <img class="rightIcon default" src="{{ \App\Http\Controllers\AuthenticateController::getURI($turnaroundData[$val]['v_image'],'turnaround')}}" width="30" alt="{{ $order_option['turnaround'][$val] }}" />
                                                    @endif
                                                    @if($turnaroundData[$val]['v_active_image'] !== null && Storage::disk('s3')->exists(TURNAROUND_PATH . '/' . $turnaroundData[$val]['v_active_image']))
                                                    <img class="rightIcon active" src="{{ \App\Http\Controllers\AuthenticateController::getURI($turnaroundData[$val]['v_active_image'],'turnaround')}}" width="30" alt="{{ $order_option['turnaround'][$val] }}" />
                                                    @endif
                                                </div>
                                            </div>
                                            <?php $i++; ?>
                                            @endforeach
                                        </div>
                                        <div class="e_turnaround_error d.none"></div>
                                        @if ($errors->has('v_turnaround'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_turnaround') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Stitch file type <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-md-6">
                                                <!--<span data-popup="popover-custom" title="" data-trigger="hover" data-content="<span class='text-white'><h5> Help </h5></span>" data-html="true">-->
                                                <span class="stitch_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->stich_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 lock_unlock cursor-pointer" data-value="stitch" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->stich_id) != '' ? 'unlock' : 'lock' }}" id="lock_stitch" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->stich_id) != '' ? $customerLockDetail->stich_id : '' }}" data-field="stich_id">  
                                                        <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->stich_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Stitch file type <span class="text-danger">*</span></label> -->
                                        <div class="text-area">
                                            <select class="form-control select-search required" data-fouc id="v_stitch" name="v_stitch" placeholder="stitch file type" data-placeholder="Choose an option" lock_id = "lock_stitch">
                                                <optgroup>
                                                    <option value=""></option>
                                                    @foreach($order_option['stitch'] as $val => $label)
                                                    <option value="{{ $val }}" data-field="stitch" {{ (old('v_stitch') == $val ? ' selected=""' : !empty($customerLockDetail) && ($customerLockDetail->stich_id != '' && $customerLockDetail->stich_id == $val)) ? ' selected=""' : '' }}>{{ $label }}</option>
                                                    @endforeach
                                                </optgroup>
                                            </select>
                                        </div>
                                        @if ($errors->has('v_stitch'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_stitch') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group background-clr">
                                        <label class="col-form-label">Include background color? <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple two-input-col clearfix">
                                            <div class="item">
                                                <input type="radio" class="required" placeholder="background color" id="background_color1" name="e_include_background_color" value="Yes" {{ old('e_include_background_color') == 'Yes' ? ' checked=""' : '' }}>
                                                       <label for="background_color1">Yes</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="background_color2" name="e_include_background_color" value="No" {{ old('e_include_background_color') == 'No' ? ' checked=""' : '' }}>
                                                       <label for="background_color2">No</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group no-of-colors">
                                        <label class="col-form-label ">Number of colors in design</label>
                                        <div class="text-area">
                                            <select class="form-control select" id="v_no_of_design_colors"  data-fouc name="v_no_of_design_colors" data-placeholder="Select">
                                                <optgroup>
                                                    <option value=""></option>
                                                    <option value="Let the Digitizer decide"  {{ old('v_no_of_design_colors') == 'Let the Digitizer decide' ? ' selected=""' : '' }}>Let the Digitizer decide</option>
                                                    <option value="Multi"  {{ old('v_no_of_design_colors') == 'Multi' ? ' selected=""' : '' }}>Multi</option>
                                                    @for($i=1;$i<=7;$i++)
                                                    <option value="{{$i}}"  {{ old('v_no_of_design_colors') == $i ? ' selected=""' : '' }}>{{$i}}</option>
                                                    @endfor
                                                </optgroup>
                                            </select>
                                        </div>
                                        @if ($errors->has('v_no_of_design_colors'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_no_of_design_colors') }}</span>
                                        @endif
                                    </div> 

                                    <div class="form-group applique">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Applique <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="applique_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->applique_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 lock_unlock cursor-pointer" data-value="applique" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->applique_id) != '' ? 'unlock' : 'lock' }}" id="lock_applique" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->applique_id) != '' ? $customerLockDetail->applique_id : '' }}" data-field="applique_id" data-field-type="" data_type_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->applique_type_id) != '' ? $customerLockDetail->applique_type_id : '' }}">  
                                                        <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->applique_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Applique <span class="text-danger">*</span></label> -->
                                        <div class="form-select-multiple two-input-col clearfix">
                                            <div class="item">
                                                <input type="radio" placeholder="Applique" id="applique_Yes" class="v_applique required" lock_id = "lock_applique" data-field="applique" name="v_applique" value="Yes" {{ ((old('v_applique') == 'Yes' || old('v_applique_value') == 'Laser-cut' || old('v_applique_value') == 'Hand-cut') ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->applique_id != '') && $customerLockDetail->applique_id == 'Yes') ? ' checked=""' : '' }}>
                                                       <label for="applique_Yes">Yes</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="applique_No" class="v_applique" lock_id = "lock_applique" data-field="applique" name="v_applique" value="No" {{ (old('v_applique') == 'No' ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->applique_id != '' && $customerLockDetail->applique_id == 'No')) ? ' checked=""' : '' }}>
                                                <label for="applique_No">No</label>
                                            </div>
                                        </div>
                                        @if ($errors->has('v_applique'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_applique') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group applique-opt {{ (old('v_applique') == 'Yes' ? '' : !empty($customerLockDetail) && ($customerLockDetail->applique_id != '' && $customerLockDetail->applique_id == 'Yes')) ? '' : 'hide' }}">
                                        <label class="col-form-label d-none"></label>
                                        <div class="form-select-multiple">

                                            <div class="item">
                                                <input type="radio" placeholder="Applique value" id="applique_laser_cut" value="Laser-cut" lock_id = "lock_applique" data-field="applique" class="v_applique_value required" name="v_applique_value" {{ (old('v_applique_value') == 'Laser-cut' ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->applique_type_id != '' && $customerLockDetail->applique_type_id == 'Laser-cut')) ? ' checked=""' : '' }}>
                                                <label for="applique_laser_cut">Laser-cut</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="applique_hand_cut" value="Hand-cut" class="v_applique_value" lock_id = "lock_applique" data-field="applique" name="v_applique_value" {{ (old('v_applique_value') == 'Hand-cut' ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->applique_type_id != '' && $customerLockDetail->applique_type_id == 'Hand-cut')) ? ' checked=""' : '' }}>
                                                <label for="applique_hand_cut">Hand-cut</label>
                                            </div>
                                        </div>
                                        @if ($errors->has('v_applique_value'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_applique_value') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group fabric-icon">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Fabric </label>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="fabric_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->fabric_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 lock_unlock cursor-pointer" data-value="fabric" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->fabric_id) != '' ? 'unlock' : 'lock' }}" id="lock_fabric" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->fabric_id) != '' ? $customerLockDetail->fabric_id : '' }}" data-field="fabric_id">  
                                                        <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->fabric_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Fabric</label> -->
                                        <div class="form-select-multiple">
                                            @foreach($order_option['fabric'] as $val => $label)
                                            <div class="item">
                                                <input type="radio" id="v_fabric{{$val}}" name="v_fabric" value="{{$val}}" lock_id = "lock_fabric" data-field="fabric" {{ (old('v_fabric') == $val ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->fabric_id != '' && $customerLockDetail->fabric_id == $val)) ? ' checked=""' : '' }}>
                                                <label for="v_fabric{{$val}}">{{$label}}</label>
                                                @if($fabricData[$val]['v_image'] !== null && Storage::disk('s3')->exists(FABRIC_PATH . '/' . $fabricData[$val]['v_image']))
                                                <img class="rightIcon default" src="{{ \App\Http\Controllers\AuthenticateController::getURI($fabricData[$val]['v_image'],'fabric')}}"width="30" alt="v_fabric{{$val}}" />
                                                <div class="img-toltip">
                                                    <img class="imgIcon" src="{{ \App\Http\Controllers\AuthenticateController::getURI($fabricData[$val]['v_image'],'fabric')}}" width="200" alt="v_fabric{{$val}}" />
                                                </div>
                                                @endif

                                            </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Thread </label>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="thread_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->thread_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 lock_unlock cursor-pointer" data-value="thread" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->thread_id) != '' ? 'unlock' : 'lock' }}" id="lock_thread" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->thread_id) != '' ? $customerLockDetail->thread_id : '' }}" data-field="thread_id">  
                                                        <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->thread_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Thread</label> -->
                                        <div class="form-select-multiple">
                                            @foreach($order_option['thread'] as $val => $label)
                                            <div class="item">
                                                <input type="radio" id="v_thread{{$val}}" name="v_thread" value="{{$val}}" lock_id = "lock_thread" data-field="thread" {{ (old('v_thread') == $val ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->thread_id != '' && $customerLockDetail->thread_id == $val)) ? ' checked=""' : '' }}>
                                                <label for="v_thread{{$val}}">{{$label}}</label>
                                            </div>
                                            @endforeach
                                            @if ($errors->has('v_thread'))
                                            <span class="help-block help-block-error">{{ $errors->first('v_thread') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>                       

                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group important-note">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Important Note </label>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="important_note_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->important_note_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 lock_unlock cursor-pointer" data-value="important_note" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->important_note_id) != '' ? 'unlock' : 'lock' }}" id="lock_important_note" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->important_note_id) != '' ? $customerLockDetail->important_note_id : '' }}" data-field="important_note_id" data-lock = ''>  
                                                        <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->important_note_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Important Note</label> -->
                                        <div class="note-div">
                                            <div class="form-check-div">
                                                @foreach($order_option['importantNote'] as $val => $label)  
                                                <div class="form-check">
                                                    @if(old('v_important_note'))
                                                    <label class="form-check-label text-grey-400" for="place_order_important_note_{{ $val }}" >
                                                        <input type="checkbox" class="form-check-input-styled-primary" lock_id = "lock_important_note" data-field="important_note" value="{{ $val }}" name="v_important_note[]"  id="place_order_important_note_{{ $val }}" {{ in_array($val, old('v_important_note')) ? ' checked=""' : '' }}>
                                                               {{ $label }}
                                                    </label>
                                                    @else
                                                    <label class="form-check-label text-grey-400" for="place_order_important_note_{{ $val }}">
                                                        <input type="checkbox" class="form-check-input-styled-primary" lock_id = "lock_important_note" data-field="important_note" value="{{ $val }}" name="v_important_note[]"  id="place_order_important_note_{{ $val }}" {{ !empty($customerLockDetail) && ($customerLockDetail->important_note_id != '' && in_array($val, [json_decode($customerLockDetail->important_note_id)])) ? ' checked=""' : '' }}>
                                                        {{ $label  }}
                                                    </label>
                                                    @endif
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @if ($errors->has('v_important_note'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_important_note') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 col-md-12">
                                    <div class="form-group form-comment mb-0">
                                        <label class="col-form-label">Comment</label>
                                        <div class="price-div">
                                            <textarea rows="3" class="form-control alphanumericspace" placeholder="Enter your comment here" name='t_comments'>{{ old('t_comments') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="rectangle-full hide"></div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card review-place-order-card">
                                        <!-- Review and place -->
                                        <div class="review-order">
                                            <div class="review-place-order">
                                                <div class="order-detail hide">
                                                    <h5>Review and place your order</h5>
                                                    <div class="rectangle-line"></div>
                                                    <div class="review-order-content d-flex flex-wrap">
                                                        <div class="order-content mr-auto">
                                                            <table>
                                                                <tr class="v_design_name_print_span hide">
                                                                    <td>Design Name</td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr class="v_po_number_print_span hide">
                                                                    <td>PO Number</td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr class="e_design_type_print_span hide">
                                                                    <td>Design Type</td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr class="d_dimensions_width_print_span hide">
                                                                    <td>Design Size</td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr class="v_application_print_span hide">
                                                                    <td>Application</td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr class="v_turnaround_print_span hide">
                                                                    <td>Turnaround</td>
                                                                    <td></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        <div class="v_design_print_span hide" style="width: 100px;">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="order-specification hide">
                                                    <h6>Specifications of your order</h6>
                                                    <table>
                                                        <tr class="v_stitch_print_span hide">
                                                            <td>Stitch file type</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr class="e_include_background_color_print_span hide">
                                                            <td>Include background color</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr class="v_no_of_design_colors_print_span hide">
                                                            <td>Number of colors</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr class="v_thread_print_span hide">
                                                            <td>Thread</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr class="v_fabric_print_span hide">
                                                            <td>Fabric</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr class="v_applique_print_span hide">
                                                            <td>Applique</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr class="v_important_note_print_span hide">
                                                            <td>Important notes</td>
                                                            <td>match size exactly like mention in order form <br/> brother pes issue: separate each section to different color <br/> hate running stitches</td>
                                                        </tr>
                                                        <tr class="t_comments_print_span hide">
                                                            <td>Comments</td>
                                                            <td></td>
                                                        </tr>
                                                    </table>
                                                </div> 
                                            </div>
                                        </div>
                                        <!-- End Review and place -->

                                        <div class="rectangle-full"></div>

                                        <!-- Promo Code -->
                                        <div class="promo-price-offer">
                                            <div class="promo-inner-offer">
                                                <div class="row">
                                                    <div class="col-12 col-md-12 promo-code-div">
                                                        <input type="hidden" name="promo_code_id" id="promo_code_id">
                                                        <input type="hidden" name="discount_text" id="discount_text">
                                                        <input type="hidden" name="estimate_text" id="estimate_text">
                                                        <div class="form-group">
                                                            <label class="col-form-label promo_code">Promo Code</label>

                                                            <div class="promocode-inp d-flex flex-row">
                                                                <input name="promo_code" id="promo_code" type="text" placeholder="" class='form-control py-0'>
                                                                <span id="promocode_desc" class='text-melco'></span>

                                                                <button type="button" id="promocode_apply" class="btn btn-secondary">Apply</button>
                                                                <button type="button" id="promocode_remove" class="btn btn-primary hide">Remove</button>
                                                            </div>

                                                            <div class="show-message">
                                                                <span class='d-flex align-content-center promo-code-applied hide'>
                                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M9.99996 18.3333C5.39746 18.3333 1.66663 14.6025 1.66663 10C1.66663 5.3975 5.39746 1.66666 9.99996 1.66666C14.6025 1.66666 18.3333 5.3975 18.3333 10C18.3333 14.6025 14.6025 18.3333 9.99996 18.3333ZM9.99996 16.6667C11.7681 16.6667 13.4638 15.9643 14.714 14.714C15.9642 13.4638 16.6666 11.7681 16.6666 10C16.6666 8.23189 15.9642 6.5362 14.714 5.28595C13.4638 4.03571 11.7681 3.33333 9.99996 3.33333C8.23185 3.33333 6.53616 4.03571 5.28591 5.28595C4.03567 6.5362 3.33329 8.23189 3.33329 10C3.33329 11.7681 4.03567 13.4638 5.28591 14.714C6.53616 15.9643 8.23185 16.6667 9.99996 16.6667ZM9.16913 13.3333L5.63329 9.7975L6.81163 8.61916L9.16913 10.9767L13.8825 6.2625L15.0616 7.44083L9.16913 13.3333Z" fill="#00875A"/>
                                                                    </svg>
                                                                    <p class="promo-code-applied promo_code_lable"></p>
                                                                </span>
                                                                <span class="d-flex align-content-center promo-code-exist hide">
                                                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M8.99996 17.3333C4.39746 17.3333 0.666626 13.6025 0.666626 9C0.666626 4.3975 4.39746 0.666668 8.99996 0.666668C13.6025 0.666668 17.3333 4.3975 17.3333 9C17.3333 13.6025 13.6025 17.3333 8.99996 17.3333ZM8.99996 15.6667C10.7681 15.6667 12.4638 14.9643 13.714 13.714C14.9642 12.4638 15.6666 10.7681 15.6666 9C15.6666 7.23189 14.9642 5.5362 13.714 4.28596C12.4638 3.03571 10.7681 2.33333 8.99996 2.33333C7.23185 2.33333 5.53616 3.03571 4.28591 4.28596C3.03567 5.5362 2.33329 7.23189 2.33329 9C2.33329 10.7681 3.03567 12.4638 4.28591 13.714C5.53616 14.9643 7.23185 15.6667 8.99996 15.6667ZM8.99996 7.82167L11.3566 5.46417L12.5358 6.64333L10.1783 9L12.5358 11.3567L11.3566 12.5358L8.99996 10.1783L6.64329 12.5358L5.46413 11.3567L7.82163 9L5.46413 6.64333L6.64329 5.46417L8.99996 7.82167Z" fill="#DE350B"/>
                                                                    </svg>
                                                                    <p class="promo-code-exist promo_code_error_lable"></p>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-12">
                                                        <div class="form-group discount d-flex flex-wrap discount-amount-div hide">
                                                            <label class="col-form-label mr-auto">Discount Price</label>
                                                            <span id="discount_amount"></span>
                                                        </div>
                                                        <div class="form-group discount d-flex flex-wrap discount-amount-div hide">
                                                            <label class="col-form-label mr-auto"></label>
                                                            <span id="max_discount_amount" class="text-danger"></span>
                                                        </div>
                                                        <div class="form-group discount d-flex flex-wrap">
                                                            <label class="col-form-label mr-auto">Estimated Price</label>
                                                            <span id="estimated_price"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Promo Code -->

                                        <!-- Buttton Action -->
                                        <div class="row bottom-action">
                                            <div class="col-md-12 text-center">
                                                <input type="hidden" class="form-check-input-styled-primary default_card_added" name="default_card_added" />
                                                @if($sewout_status == 1 || $is_sewout_mandatory == '1')
                                                <input type="hidden" class="form-check-input-styled-primary sewout_paid" name="sewout_paid" />
                                                <?php
                                                $expire = 0;
                                                if (isset($promocode) && !empty($promocode)) {
                                                    if ($promocode->d_expiry_date == '' || $promocode->d_expiry_date >= $start_date) {
                                                        $expire = 1;
                                                    }
                                                }
                                                $sewout_class = '';
                                                $sewout_disabled = '';
                                                if ($is_sewout_mandatory == '1') {
                                                    $sewout_class = 'checked="checked"';
                                                    $sewout_disabled = 'disabled="disabled"';
                                                }
                                                ?>
                                                <input type="hidden" class="form-check-input-styled-primary" id="sampling_promocode" name="sampling_promocode" value="{{(isset($promocode) && !empty($promocode)) ? $promocode->e_is_fixed : ''}}" />
                                                <input type="hidden" class="form-check-input-styled-primary" id="promocode_expire" name="promocode_expire" value="{{$expire}}" />
                                                <input type="hidden" class="form-check-input-styled-primary" id="promocode_id" name="promocode_id" value="{{(isset($promocode) && !empty($promocode)) ? $promocode->id : ''}}" />
                                                <input type="hidden" class="form-check-input-styled-primary sewout_price" name="sewout_price" id="sewout_price" />
                                                <input type="hidden" class="form-check-input-styled-primary" id="monthly_payment_allow" name="monthly_payment_allow" value="" />
                                                <input type="hidden" class="form-check-input-styled-primary" id="manual_payment_allow" name="manual_payment_allow" value="" />
                                                <input type="hidden" class="form-check-input-styled-primary" id="monthly_payment_default_card" name="monthly_payment_default_card" value="" />
                                                <input type="hidden" class="form-check-input-styled-primary" id="sewout_price_id" name="sewout_price_id" value="" />
                                                <?php
                                                $sewout_payment_later = SEWOUT_PAYMENT_LATER;
                                                if (auth()->guard('web')->check()) {
                                                    if ($sewout_status == 1) {
                                                        $sewout_payment_later = getCustomerSewoutPayment(auth()->guard('web')->user()->id);
                                                    }
                                                }
                                                ?>
                                                <input type="hidden" class="form-check-input-styled-primary" id="sewout_payment_later" name="sewout_payment_later" value="{{$sewout_payment_later}}"/>

                                                <div class="form-check form-check-inline mb-3" id="sewout_option">
                                                    <input type="checkbox" class="form-check-input-styled-primary sewout" id="is_sewout" name="is_sewout" {{$sewout_class}} {{$sewout_disabled}} {{ old('is_sewout') == 'On'? 'checked=""' : '' }}>
                                                           <label class="form-check-label" for="is_sewout">
                                                        Do you need Sew Out images?</u>
                                                    </label>
                                                </div>
                                                <div class="text-danger hide" id="sewout_error">Please fill in the required fields.</div>
                                                @endif
                                                <div class="form-check form-check-inline mb-3">
                                                    <input type="checkbox" class="form-check-input-styled-primary terms">
                                                    <label class="form-check-label">
                                                        I accept the <a href="{{SITE_URL.'terms-and-conditions'}}" class='temrs_condition' target="_blank">Terms and conditions</a>
                                                    </label>
                                                </div>
                                                <br/>
                                                @if(old('page_name', $request_for) == 'Get A Quote')
                                                <button name="get_a_quote" class="btn btn-secondary get_a_quote legitRipple get_a_quote_loader" type="submit" value="Get A Quote" ><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Get A Quote</button>
                                                @else
                                                <button name="place_order" class="btn btn-primary place_order legitRipple mr-2 place_order_loader" type="submit" value="Place Order" id="placeorder"><span class="allow-loader-place-order hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Place Order</button>
                                                <button name="get_a_quote" class="btn btn-secondary get_a_quote legitRipple {{$is_sewout_mandatory == '1' ? 'hide' : ''}} get_a_quote_loader" type="submit" value="Get A Quote" id="getquote"><span class="allow-loader-get-a-quote hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Get A Quote</button>
                                                @endif
                                            </div>
                                        </div>
                                        <!-- End Buttton Action -->
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End Content Form -->
        </div>
        <!-- End Content Card -->
    </div>
    <!-- End Container -->
</div>
<!-- End Place Order Page -->
<input type="hidden" name="payment_url" id="payment_url">
<div id="sewout_order" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message text-center">
                <div class="card-header header-elements-inline">
                    <h6 class="card-title">Sewout Options!</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                        </svg>
                    </button>
                </div>
                <div class="modal-body text-left">
                    <h4 class="method">Sampling</h4>
                    <div class="sampling_options_div"></div>
                    <!--<p> We require a <span id="modal_body_text">${{--Session::get('sewout_price')--}}</span> upfront payment for sew-out!<br/> Click place order to proceed.</p>-->
                </div>
                <div class="footer-section">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <a href="javascript:void(0)" data-href="{{ SITE_URL.'order/payment-method/'. $order_id}}" data-toggle="modal" id="pay_now_{{$order_id}}'" data-target="#payment_sewout_modal" class="btn btn-primary ml-2 pay-now pay-sewout place_order_loader"><span class="allow-loader-place-order-sewout hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Place order</a>
                </div>
            </div>
        </div>
    </div>
</div>

@if($paymentReceived == 1) 
@include('index')
@endif

@if($autoCanceled == 1) 
@include('partials.auto_canceled_modal')
@endif

@if($paymentReceived == 1) 
<script type="text/javascript">
    $(document).ready(function () {
        $('#monthlydeclinedModal').modal({
            backdrop: 'static',
            keyboard: false
        });
        $('#monthlydeclinedModal').modal('show');
    });
</script>
@endif

@if($autoCanceled == 1) 
<script type="text/javascript">
    $(document).ready(function () {
        $('#monthlyCanceledModal').modal({
            backdrop: 'static',
            keyboard: false
        });
        $('#monthlyCanceledModal').modal('show');
    });
</script>
@endif

@if(!empty($customerLockDetail) && $customerLockDetail->application_id != '')
<script>
    $(document).ready(function () {
        $('input[name="v_application"][value="<?php echo $customerLockDetail->application_id ?>"]').trigger('change');
    });
</script>
@endif

@if(!empty($customerLockDetail) && $customerLockDetail->turnaround_id != '')
<script>
    $(document).ready(function () {
        $('input[name="v_turnaround"][value="<?php echo $customerLockDetail->turnaround_id ?>"]').trigger('change');
    });
</script>
@endif

@if(!empty($customerLockDetail) && $customerLockDetail->fabric_id != '')
<script>
    $(document).ready(function () {
        $('input[name="v_fabric"][value="<?php echo $customerLockDetail->fabric_id ?>"]').trigger('change');
    });
</script>
@endif

@if(!empty($customerLockDetail) && $customerLockDetail->thread_id != '')
<script>
    $(document).ready(function () {
        $('input[name="v_thread"][value="<?php echo $customerLockDetail->thread_id ?>"]').trigger('change');
    });
</script>
@endif

@if(!empty($customerLockDetail) && $customerLockDetail->stich_id != '')
<script>
    $(document).ready(function () {
        $('select[name="v_stitch"]').val('<?php echo $customerLockDetail->stich_id ?>').trigger('change');
    });
</script>
@endif

@if(!empty($customerLockDetail) && $customerLockDetail->important_note_id != '')
<script>
    $(document).ready(function () {
        $('input[name="v_important_note[]"]').trigger('change');
    });
</script>
@endif

<script>
    @if (Session::has('order_place_success') || Session::has('order_place_error'))
            $('html, body').animate({
    scrollTop: $('.place-order-frm').first().offset().top - 200
    }, 1000);
            @endif


            $(document).ready(function () {

        var offset = new Date().getTimezoneOffset();
        var zone = moment.tz.guess(); // "America/Los_Angeles"
        var tzstring = moment.tz(zone).format("z"); // either "PST" or "PDT", depending on when run

        $("#tz_string").val(tzstring);
        $("#offset").val(offset);

        if ($('.help-block-error').length > 0) {
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 200
            }, 1000);
        }
        // Uniform
        $('.your_design_file').change(function () {
            $('#'.$(this).attr('id')).next('.filename').addClass('selected');
        });
        if (!$('.terms').checked) {
            $('.get_a_quote').attr('disabled', 'disabled');
            $('.place_order').attr('disabled', 'disabled');
        }
        $('.terms').on('change', function () {
            if ($(this).is(':checked')) {
                $('.get_a_quote').removeAttr('disabled');
                $('.place_order').removeAttr('disabled');
            } else {
                $('.get_a_quote').attr('disabled', 'disabled');
                $('.place_order').attr('disabled', 'disabled');
            }
        });

        $('.place_order_loader').click(function (e) {
            $(document).find('.allow-loader-place-order').removeClass('hide');
        });
        $('.get_a_quote_loader').click(function (e) {
            $(document).find('.allow-loader-get-a-quote').removeClass('hide');
        });
    }
    );
    $('.sewout').on('change', function () {
        if ($(this).is(':checked')) {
            var application = $("#placeOrderFrm input[name='v_application']:checked").val();
            var turnaround = $("#placeOrderFrm input[name='v_turnaround']:checked").val();
            var design_type = $("#placeOrderFrm input[name='e_design_type']:checked").val();
            var promocode_id = $("#placeOrderFrm input[name='promocode_id']").val();
            if (design_type == undefined || turnaround == undefined || application == undefined) {
                $(this).prop('checked', false);
                $("#sewout_error").removeClass('hide');
            } else {
                $("#sewout_error").addClass('hide');
                $('.get_a_quote').addClass('hide');
            }

        } else {
            $("#sewout_error").addClass('hide');
            $('.get_a_quote').removeClass('hide');
        }
    });</script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/sewout-payment.js"></script>
@stop
