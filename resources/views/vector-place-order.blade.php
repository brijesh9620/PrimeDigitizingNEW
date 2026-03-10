@extends('layouts.main')
@section('content')

<script>
    var priceSettings = '{!! json_encode($priceSettings) !!}';
    priceSettings = $.parseJSON(priceSettings);

</script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>
<!--<script src='https://www.google.com/recaptcha/api.js'></script>-->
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
                        <form action="{{ SITE_URL }}place-order" method="post" id="vectorPlaceOrderFrm"  enctype="multipart/form-data">
                            <input type="hidden" name="offset" id="offset">
                            <input type="hidden" name="tz_string" id="tz_string">
                            <input name="request_for" type="hidden" value="{{ old('request_for', $request_for) }}">
                            <input name="request_type" type="hidden" value="Vectors">
                            <input type="hidden" id="customer_level_id" value='{{(auth()->guard('web')->check())?auth()->guard('web')->user()->customer_level_id:null}}'>
                            <!-- <div class="main_order_body">
                                <div class="order_body" data-value="1" id="order_body_1">
                                    <div class="form-group row">
                                        <label class="col-form-label col-md-2">Your Design <span class="text-danger">*</span></label>
                                        <div class="col-md-4">
                                            <input type="file" class="form-input-styled required your_design_file" name="v_design[]" id="your_design_file_1" data-fouc>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group add_order_image_btn_div">
                                                <a class="btn btn-melco add_order_image_div legitRipple" href="javascript:void(0)" id="add_order_image_div_1">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                        @if ($errors->has('v_design'))
                                        <span class="help-block help-block-error">{{ $errors->first('v_design') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>-->
                            <!--<legend class="text-melco"></legend>-->

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group file-input-div">
                                        <input type="hidden" name="file_count" id="file_count" value="0">
                                        <input type="hidden" name="file_count" id="cnt" value="0">
                                        <label class="col-form-label">Your Design <span class="text-danger">*</span></label>
                                        <span class="form-text text-muted">Maximum file size 5MB. Upload upto 5 files.</span>
                                        <div class="design-row">
                                            <div class="v_design_div" id="v_design_div_1">
                                                <input type="file" class="file-input required-file file_extension" id="v_design_1" name="v_design[]" multiple="multiple" data-key="1" groupid="v_design" data-fouc >
                                            </div>
                                        </div>
                                        <!-- <div class="v_design_div" id="v_design_div_2" data-key="2" style="display: none;">
                                            <input type="file" class="file-input required file_extension" id="v_design_div_2" name="v_design[]" multiple="multiple" data-fouc>
                                        </div> -->
                                    </div>
                                    <input type="hidden" name="file_input_uploaded_files_count" id="file_input_uploaded_files_count" value="">
                                    <input type="hidden" name="file_input_uploaded_files" id="file_input_uploaded_files" value="">
                                    <input type="hidden" name="file_input_removed_files" id="file_input_removed_files" value="">
                                    <input type="hidden" name="file_input_uploaded_files_names" id="file_input_uploaded_files_names" value="">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Design Name <span
                                                class="text-danger">*</span></label>
                                        <div class="text-area">
                                            <input type="text" class="form-control py-0 required alphanumericspace"
                                                   placeholder="Name" name="v_design_name"
                                                   value="{{ old('v_design_name') }}">
                                        </div>
                                        @if ($errors->has('v_design_name'))
                                        <span
                                            class="help-block help-block-error">{{ $errors->first('v_design_name') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">PO number</label>
                                        <div class="text-area">
                                            <input type="text" class="form-control py-0 number"
                                                   placeholder="" name="v_po_number"
                                                   value="{{ old('v_po_number') }}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Dimensions <span class="text-danger">*</span>
                                            <span data-popup="popover" data-trigger="hover" data-content="Enter 1 dimension to let the design's aspect ratio determine the other. Or leave blank to let our digitizer decide. All orders over 125mm (5 inches) are considered back designs." ><i class='icon-info22'></i></span></label>
                                        <div class="text-area">
                                            <div class="row">
                                                <div class="col-12 col-sm-4 dimension-size">
                                                    <input type="text" class="form-control required number max-value-Dimensions maxlengthdecimal"
                                                           placeholder="Dimensions" name="d_dimensions_width" max-value="10000" maxlengthdecimal="2"
                                                           value="{{ old('d_dimensions_width') }}" groupid="dimension">
                                                    @if ($errors->has('d_dimensions_width'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('d_dimensions_width')}}</span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-sm-4">
                                                    <select class="form-control select required" name="e_dimensions_type" data-fouc data-placeholder="Select">
                                                        <option></option>
                                                        <!--<option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>Measurement</option>-->
                                                        <option value="Inches" {{ old('e_dimensions_type') == 'Inches' ? ' selected=""' : 'selected=""' }}> inches</option>
                                                        <option value="cm" {{ old('e_dimensions_type') == 'cm' ? ' selected=""' : '' }}> cm</option>
                                                        <option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}> mm</option>
                                                    </select>
                                                    @if ($errors->has('e_dimensions_type'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('e_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-sm-4">
                                                    <select class="form-control select required" name="d_dimensions_type" data-placeholder="Select" data-fouc>
                                                        <option></option>
                                                        <option value="Width" {{ old('d_dimensions_type') == 'Width' ? ' selected=""' : 'selected=""' }}> Width</option>
                                                        <option value="Height" {{ old('d_dimensions_type') == 'Height' ? ' selected=""' : '' }}> Height</option>
                                                    </select>
                                                    @if ($errors->has('d_dimensions_type'))
                                                    <span class="help-block help-block-error">{{ $errors->first('d_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group application-icon">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Application <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-md-6">
                                                <!--<span data-popup="popover-custom" title="" data-trigger="hover" data-content="<span class='text-white'><h5> Help </h5></span>" data-html="true">-->
                                                <span class="application_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->application_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 vector_lock_unlock cursor-pointer" data-value="application" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->application_id) != '' ? 'unlock' : 'lock' }}" id="lock_application" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->application_id) != '' ? $customerLockDetail->application_id : '' }}" data-field="application_id">
                                                        <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->application_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Application <span
                                                class="text-danger">*</span></label> -->
                                        <?php $i = 0; ?>
                                        <div class="form-select-multiple">
                                            @foreach($enableApplicationId as $key => $val)
                                            <?php
                                            $class = '';
                                            if ($i == 0) {
                                                $class = "required";
                                            }
                                            $i++;
                                            ?>
                                            <div class="item">
                                                <input type="radio" id="v_application_{{ $val }}" class="{{$class}}" placeholder="Application" name="v_application" lock_id = "lock_vector_application" data-field="application" value="{{ $val }}" {{ (old('v_application') == $val? ' checked=""' : (!empty($customerLockDetail) && $customerLockDetail->application_id != '' && $customerLockDetail->application_id == $val)) ? ' checked=""' : '' }}>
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
                                            @endforeach
                                        </div>
                                        @if ($errors->has('v_application'))
                                        <span
                                            class="help-block help-block-error">{{ $errors->first('v_application') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group application-icon">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Turnaround <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="turnaround_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->turnaround_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 vector_lock_unlock cursor-pointer" data-value="turnaround" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->turnaround_id) != '' ? 'unlock' : 'lock' }}" id="lock_turnaround" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->turnaround_id) != '' ? $customerLockDetail->turnaround_id : '' }}" data-field="turnaround_id">  <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->turnaround_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Turnaround <span
                                                class="text-danger">*</span></label> -->
                                        <div class="form-select-multiple">
                                            <?php $i = 0; ?>
                                            @foreach($order_option['turnaround'] as $val => $label)
                                            <?php
                                            $class = '';
                                            if ($i == 0) {
                                                $class = "required";
                                            }
                                            $i++;
                                            ?>
                                            <div class="item">
                                                <input type="radio" id="v_turnaround_{{ $val }}" lock_id = "lock_turnaround" class="{{$class}}" placeholder="Turnaround" name="v_turnaround" value="{{ $val }}" data-field="turnaround" {{ (old('v_turnaround') == $val ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->turnaround_id != '' && $customerLockDetail->turnaround_id == $val)) ? ' checked=""' : '' }}>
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
                                            @endforeach
                                        </div>
                                        @if ($errors->has('v_turnaround'))
                                        <span
                                            class="help-block help-block-error">{{ $errors->first('v_turnaround') }}</span>
                                        @endif
                                    </div>


                                    <div class="form-group ">
                                        <label class="col-form-label">Color</label>
                                        <div class="text-area">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-select-multiple">
                                                        <div class="item">
                                                            <input type="radio" id="As per art" name="v_color" value="As per art" {{ old('v_color') == 'As per art' ? ' checked=""' : '' }}>
                                                                   <label for="As per art">As per art</label>
                                                        </div>
                                                        <div class="item">
                                                            <input type="radio" id="1-color logo" name="v_color" value="1-color logo" {{ old('v_color') == '1-color logo' ? ' checked=""' : '' }}>
                                                                   <label for="1-color logo">1-color logo</label>
                                                        </div>
                                                        <div class="item">
                                                            <input type="radio" id="v_color" name="v_color" value="Other" {{ old('v_color') == 'Other' ? ' checked=""' : '' }} >
                                                                   <label for="v_color">Other</label>
                                                        </div>
                                                    </div>
                                                    @if ($errors->has('v_color'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('v_color') }}</span>
                                                    @endif
                                                </div>
                                                <div id="other-color-change" class="mt-2 col-md-12 selectbox-group other-color-div {{ old('v_color') == 'Other' ? '': 'hide'}}">
                                                    <input name="v_other_color" type="text"
                                                           placeholder="Other Color"
                                                           class="form-control  {{ old('v_color') == 'Other' ? 'required': '' }}"
                                                           id="v_other_color" value="{{ old('v_other_color') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Include background
                                            color?<span class="text-danger">*</span></label>
                                        <div class="text-area">
                                            <div class="form-select-multiple two-input-col clearfix">
                                                <div class="item">
                                                    <input type="radio" class="required" placeholder="Include the background
                                                           color" id="background_color1" name="e_include_background_color" value="Yes" {{ old('e_include_background_color') == 'Yes' ? ' checked=""' : '' }}>
                                                           <label for="background_color1">Yes</label>
                                                </div>
                                                <div class="item">
                                                    <input type="radio" id="background_color2" name="e_include_background_color" value="No" {{ old('e_include_background_color') == 'No' ? ' checked=""' : '' }}>
                                                           <label for="background_color2">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($errors->has('e_include_background_color'))
                                        <span
                                            class="help-block help-block-error">{{ $errors->first('e_include_background_color') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group no-of-colors">
                                        <label class="col-form-label ">Number of colors in design</label>
                                        <div class="text-area">
                                            <select class="form-control select" id="v_no_of_design_colors"  name="v_no_of_design_colors" data-fouc name="v_no_of_design_colors" data-placeholder="Select">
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

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Format <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="format_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->format_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 vector_lock_unlock cursor-pointer" data-value="format" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->format_id) != '' ? 'unlock' : 'lock' }}" id="lock_format" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->format_id) != '' ? $customerLockDetail->format_id : '' }}" data-field="format_id">
                                                        <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->format_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- <label class="col-form-label">Format</label> -->
                                        <div class="text-area">
                                            <div class="form-select-multiple">
                                                <?php $i = 0; ?>
                                                @foreach($order_option['format'] as $val => $label)
                                                <?php
                                                $class = '';
                                                if ($i == 0) {
                                                    $class = "required";
                                                }
                                                $i++;
                                                ?>
                                                <div class="item"><?php $i++ ?>
                                                    <input type="radio" class="{{$class}}" id="v_format_{{ $val }}" lock_id = "lock_format" data-field="format" name="v_format" value="{{ $val }}" {{ (old('v_format') == $val ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->format_id != '' && $customerLockDetail->format_id == $val)) ? ' checked=""' : '' }}>
                                                    <label for="v_format_{{ $val }}">{{ $label }}</label>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @if ($errors->has('v_format'))
                                        <span
                                            class="help-block help-block-error">{{ $errors->first('v_format') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="col-form-label">Printing Process <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-md-6">
                                                <span class="printing_process_popover" data-popup="popover" data-trigger="hover" data-content="{{ !empty($customerLockDetail) && ($customerLockDetail->pricing_process_id) != '' ? UNLOCK_TEXT : LOCK_TEXT }}">
                                                    <label class="col-form-label text-right mr-2 vector_lock_unlock cursor-pointer" data-value="printing_process" data-type="{{ !empty($customerLockDetail) && ($customerLockDetail->pricing_process_id) != '' ? 'unlock' : 'lock' }}" id="lock_printing_process" data_lock_id="{{ !empty($customerLockDetail) && ($customerLockDetail->pricing_process_id) != '' ? $customerLockDetail->pricing_process_id : '' }}" data-field="pricing_process_id">
                                                        <i class="{{ !empty($customerLockDetail) && ($customerLockDetail->pricing_process_id) != '' ? 'fa fa-lock' : 'fa fa-unlock' }}"></i>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-area">
                                            <div class="form-select-multiple">
                                                <div class="item">
                                                    <input type="radio" lock_id="lock_printing_process" data-field="printing_process" id="v_printing_process1" name="v_printing_process" class="required" placeholder="Printing Process" value="Spot colours" {{ (old('v_printing_process') == 'Spot colours' ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->pricing_process_id != '' && $customerLockDetail->pricing_process_id == "Spot colours")) ? ' checked=""' : ''  }}>
                                                           <label for="v_printing_process1">Spot colours</label>
                                                </div>
                                                <div class="item">
                                                    <input type="radio" lock_id="lock_printing_process" data-field="printing_process" id="v_printing_process2" name="v_printing_process" placeholder="Printing Process" value="CMYK (Process color)"  {{ (old('v_printing_process') == 'CMYK (Process color)' ? ' checked=""' : !empty($customerLockDetail) && ($customerLockDetail->pricing_process_id != '' && $customerLockDetail->pricing_process_id == "CMYK (Process color)")) ? ' checked=""' : ''  }}>
                                                           <label for="v_printing_process2">CMYK (Process color)</label>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($errors->has('v_printing_process'))
                                        <span
                                            class="help-block help-block-error">{{ $errors->first('v_printing_process') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Comment</label>
                                        <div class="price-div">
                                            <textarea rows="3" class="form-control alphanumericspace"
                                                      placeholder="Enter your comment here"
                                                      name='t_comments'>{{ old('t_comments') }}</textarea>
                                        </div>
                                    </div>

                                </div> 
                            </div>

                            <div class="rectangle-full hide"></div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card review-place-order-card">
                                        <!-- <div class="row text-center">
                                            <div class="col-md-12 recaptcha-row">
                                                <div class="g-recaptcha" data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}"> </div>
                                                @if ($errors->has('g-recaptcha-response'))
                                                <span class="help-block help-block-error">Please ensure that you are a human! </span>
                                                @endif
                                            </div>
                                        </div> -->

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
                                                        <tr class="v_color_print_span hide">
                                                            <td>Color</td>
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
                                                        <tr class="v_format_print_span hide">
                                                            <td>Format</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr class="v_printing_process_print_span hide">
                                                            <td>Printing Process</td>
                                                            <td></td>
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
                                                        <div class="form-group">
                                                            <label class="col-form-label promo_code">Promo Code</label>
                                                            <div class="promocode-inp d-flex flex-row">
                                                                <input type="hidden" name="discount_text" id="discount_text">
                                                                <input type="hidden" name="estimate_text" id="estimate_text">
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
                                                        <div class="form-group discount d-flex flex-wrap discount-amount-div hide ">
                                                            <label class="col-form-label mr-auto"></label>
                                                            <span id="max_discount_amount" class="text-danger"></span>
                                                        </div>
                                                        <div class="form-group discount d-flex flex-wrap">
                                                            <label class="col-form-label mr-auto">Estimated Price</label>
                                                            <span id="estimated_price"></span>
                                                        </div>
                                                        <!--form-text--> 
                                                        <span class="text-danger">*Based on size and complexity, price will be updated for this artwork.</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Promo Code -->

                                        <!-- Buttton Action -->
                                        <div class="row bottom-action">
                                            <div class="col-md-12 text-center">
                                                <div class="form-check form-check-inline mb-3">
                                                    <input type="checkbox" class="form-check-input-styled-primary terms">
                                                    <label class="form-check-label">
                                                        I accept the <a href="{{SITE_URL.'terms-and-conditions'}}" class=' temrs_condition' target="_blank">Terms and conditions</a>
                                                    </label>
                                                </div>
                                                <input type="hidden" class="form-check-input-styled-primary default_card_added" name="default_card_added" />
                                                <br />
                                                {{-- @if(old('page_name', $request_for) == 'Get A Quote')
                                                    <input name="get_a_quote" class="btn btn-secondary get_a_quote legitRipple" type="submit" value="Get A Quote">
                                                @else --}}
                                                <button name="place_order" class="btn btn-primary place_order legitRipple mr-2" type="submit" value="Place Order"><span class="allow-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Place Order</button>
                                                {{-- <input name="get_a_quote" class="btn btn-secondary get_a_quote legitRipple" type="submit" value="Get A Quote">
                                                @endif --}}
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
        </div>
    </div>
</div>
<div class="sewout_order"></div>
@if($paymentReceived == 1) 
@include('index');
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

@if(!empty($customerLockDetail) && $customerLockDetail->format_id != '')
<script>
    $(document).ready(function () {
        $('input[name="v_format"][value="<?php echo $customerLockDetail->format_id ?>"]').trigger('change');
    });
</script>
@endif

@if(!empty($customerLockDetail) && $customerLockDetail->pricing_process_id != '')
<script>
    $(document).ready(function () {
        $('input[name="v_printing_process"][value="<?php echo $customerLockDetail->pricing_process_id ?>"]').trigger('change');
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

        $('#v_color').change(function () {
            if ($(this).val() == 'Other') {
                $('.other-color-div').find('.help-block-error').remove();
                $('.other-color-div').removeClass('hide');
                $('#v_other_color').addClass('required');

            } else {
                $('.other-color-div').addClass('hide');
                $('#v_other_color').removeClass('required');
            }
        });

        changeVectorPrice();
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

    });

</script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/sewout-payment.js"></script>
@stop
