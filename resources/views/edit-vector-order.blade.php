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

<div id="place-order-page">
    <!-- Container -->
    <div class="container">
        <!-- Content Card One -->
        <div class="content placeorder-bg">
            <!-- Message -->
            <div class="row">
                <div class="col-md-12">
                    @if(Session::has('order_place_success'))
                    <div class="alert alert-primary border-0 alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
                        <span class="font-weight-semibold">{!! Session::get('order_place_success') !!}</span>
                    </div>
                    @endif
                    @if(Session::has('order_place_error'))
                    <div class="alert alert-danger border-0 alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
                        <span class="font-weight-semibold">{!! Session::get('order_place_error') !!}</span>
                    </div>
                    @endif
                </div>
            </div>
            <!-- End Message -->

            <div class="row">
                <div class="col-md-12">
                    <div class="card">

                        <!-- Content Card One -->
                        <form action="{{ SITE_URL }}order/edit/{{ $order_id }}" method="post" id="editVectorOrderFrm"enctype="multipart/form-data">
                            <input type="hidden" name="offset" id="offset" value="{{$record->order_detail->timezone}}">
                            <input type="hidden" name="tz_string" id="tz_string" value="{{$record->order_detail->timezone_string}}">
                            <input name="request_for" type="hidden" value="{{ old('request_for', $request_for) }}">
                            <input name="id" type="hidden" class="required" value="{{ $record->id }}">
                            <input name="request_type" type="hidden" value="{{ $record->request_type }}">
                            <?php
                                $designs = [];
                                $v_design_converted_file = [];
                                $resize_designs = [];
                                if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                                    $designs = json_decode($record->order_detail->v_design);
                                    $v_design_converted_file = json_decode($record->order_detail->v_design_converted_file);
                                    $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                                    if (json_last_error() !== 0) {
                                        $designs[] = $record->order_detail->v_design;
                                        $v_design_converted_file[] = $record->order_detail->v_design_converted_file;
                                        $resize_designs[] = $record->order_detail->v_resize_design_file;
                                    }
                                }
                                $last = (array_key_last($designs) + 2);
                            ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group file-input-div">
                                        <label class="col-form-label mb-1">Your Design </label>
                                        @if (intval($record->v_order_id) > LAST_ORDER)
                                            @foreach($designs as $index => $design)
                                                <?php
                                                    $cnt = ($index >= 1) ? $index : '';
                                                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                                    $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                                                ?>
                                                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))
                                                    <?php
                                                        $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                                        if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
                                                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                                            if(empty($resize_designs)) {
                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                                            } else {
                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs[$index], 'resize');
                                                            }
                                                        } else {
                                                            if ($record->order_detail->v_design_converted_file != '') {
                                                                $file_ext = strtolower(pathinfo($v_design_converted_file[$index], PATHINFO_EXTENSION));
                                                                if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
                                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($v_design_converted_file[$index]);
                                                                } else {
                                                                    $generate_url = DEFAULT_IMAGE;
                                                                }
                                                            } else {
                                                                $file_ext = strtolower(pathinfo($v_design_converted_file[$index], PATHINFO_EXTENSION));
                                                                $generate_url = DEFAULT_IMAGE;
                                                            }
                                                        }
                                                        $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                                                    ?>
                                                    @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                        <a href="{{ $generate_url }}" data-popup="lightbox">
                                                            <img class="mr-1 mb-1" src="{{  $generate_url }}" style="width: 50px;" />
                                                        </a>
                                                        <span class='mr-2'><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                                                        
                                                    @else
                                                    <span class='image-name'><a href="{{ $download_url }}"
                                                            download="{{ $filename }}">{{ $filename }}</a></span>
                                                    @endif
                                                    <input type='hidden' name='v_design_added[]' value='{{$design}}' />
                                                    <input type='hidden' name='v_design_convert_added[]' value='{{$v_design_converted_file[$index]}}' />
                                                    <input type='hidden' name='v_design_resize_added[]' value='{{$resize_designs[$index]}}' />
                                                    <br>
                                                @endif
                                            @endforeach
                                        @else
                                            @foreach($designs as $index => $design)
                                                @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                                                    <?php
                                                        $generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                                                        $download_url = SITE_URL . 'get-exist-image/' . $design;
                                                    ?>
                                                    @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg','png']))
                                                        {{-- <a href="{{ $generate_url}}" data-popup="lightbox">
                                                            <img class="mr-1 mb-1" src="{{  $generate_url }}" style="width: 50px;" />
                                                        </a> --}}
                                                        <span class='mr-2'><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                        <input type='hidden' name='v_design_added[]' value='{{$design}}' />
                                                    @else
                                                        <span class='image-name'><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                    @endif
                                                    <input type='hidden' name='v_design_added[]' value='{{$design}}' />
                                                    <input type='hidden' name='v_design_convert_added[]' value='{{$v_design_converted_file[$index]}}' />
                                                    <input type='hidden' name='v_design_resize_added[]' value='{{$resize_designs[$index]}}' />
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            @if(count($designs)<5)
                                <div class="row order_body" data-value="{{$last}}" id="order_body_{{$last}}">
                                    <div class="col-md-12">
                                        <div class="form-group file-input-div">
                                            <input type="hidden" name="file_count" id="file_count" value="{{count($designs)}}">
                                            <label class="col-form-label">Additional Design <span class="text-danger">*</span></label>
                                            <span class="form-text text-muted">Maximum file size 5MB. Upload upto 5 files.</span>

                                            <div class="v_design_div" id="v_design_div_1">
                                                <input type="file" class="file-input required-file file_extension" id="v_design_1" name="v_design[]" multiple="multiple" data-key="1" groupid="v_design" data-fouc >
                                            </div>
                                        </div>
                                        <input type="hidden" name="file_input_uploaded_files_count" id="file_input_uploaded_files_count" value="">
                                        <input type="hidden" name="file_input_uploaded_files" id="file_input_uploaded_files" value="">
                                        <input type="hidden" name="file_input_removed_files" id="file_input_removed_files" value="">
                                        <input type="hidden" name="file_input_uploaded_files_names" id="file_input_uploaded_files_names" value="">
                                    </div>
                                </div>
                            @endif
                
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Design Name <span class="text-danger">*</span></label>
                                        <div class="text-area">
                                            <input type="text" class="form-control required alphanumericspace" placeholder="Name"
                                                name="v_design_name"
                                                value="{{ old('v_design_name', $record->order_detail->v_design_name) }}">
                                        </div>
                                        @if ($errors->has('v_design_name'))
                                            <span class="help-block help-block-error">{{ $errors->first('v_design_name') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label col-md-4">PO number</label>
                                        <div class="text-area">
                                            <input type="text" class="form-control  number" placeholder=""
                                                name="v_po_number"
                                                value="{{ old('v_po_number', $record->order_detail->v_po_number) }}">
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-form-label">Dimensions <span class="text-danger">*</span>
                                        <?php
                                        if($record->order_detail->d_dimensions_height != '') {
                                            $d_dimensions_type = "Height";
                                            $d_dimensions_width = $record->order_detail->d_dimensions_height;
                                        } else {
                                            $d_dimensions_type = "Width";
                                            $d_dimensions_width = $record->order_detail->d_dimensions_width;
                                        }
                                        ?>
                                        <span data-popup="popover-custom" title="" data-trigger="hover" data-content="<span class='text-white'><h5> Note </h5>Enter 1 dimension to let the design's aspect ratio determine the other. Or leave blank to let our digitizer decide. All orders over 125mm (5 inches) are considered back designs.</span>" data-html="true"><i class='icon-help'></i></span></label>
                                        <?php
                                        if($record->order_detail->d_dimensions_height != '') {
                                            $d_dimensions_type = "Height";
                                            $d_dimensions_width = $record->order_detail->d_dimensions_height;
                                        } else {
                                            $d_dimensions_type = "Width";
                                            $d_dimensions_width = $record->order_detail->d_dimensions_width;
                                        }
                                        ?>
                                        <div class="text-area">
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <input type="text" class="form-control required number max-value-Dimensions maxlengthdecimal" placeholder="Number" name="d_dimensions_width" value="{{ old('d_dimensions_width',$d_dimensions_width) }}" groupid="dimension" max-value="10000" maxlengthdecimal="2">
                                                    @if ($errors->has('d_dimensions_width'))
                                                        <span class="help-block help-block-error">{{ $errors->first('d_dimensions_width')}} </span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-md-5 mt-0">
                                                    <select class="form-control select required" name="e_dimensions_type"
                                                        data-fouc data-placeholder="Measurement">
                                                        <option></option>
                                                        <!--<option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>Measurement</option>-->
                                                        <option value="Inches"
                                                            {{ old('e_dimensions_type',$record->order_detail->e_dimensions_type) == 'Inches' ? ' selected=""' : '' }}>
                                                            inches</option>
                                                        <option value="cm"
                                                            {{ old('e_dimensions_type',$record->order_detail->e_dimensions_type) == 'cm' ? ' selected=""' : '' }}>
                                                            cm</option>
                                                        <option value="mm"
                                                            {{ old('e_dimensions_type',$record->order_detail->e_dimensions_type) == 'mm' ? ' selected=""' : '' }}>
                                                            mm</option>
                                                    </select>
                                                    @if ($errors->has('e_dimensions_type'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('e_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-md-4">
                                                    <select class="form-control select required" name="d_dimensions_type"
                                                        data-placeholder="Width/Height" data-fouc>
                                                        <option></option>
                                                        <option value="Width"
                                                            {{ old('d_dimensions_type', $d_dimensions_type) == 'Width' ? ' selected=""' : '' }}>
                                                            Width</option>
                                                        <option value="Height"
                                                            {{ old('d_dimensions_type', $d_dimensions_type) == 'Height' ? ' selected=""' : '' }}>
                                                            Height</option>

                                                    </select>
                                                    @if ($errors->has('d_dimensions_type'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('d_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                
                                    <div class="form-group application-icon">
                                        <label class="col-form-label">Application <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple">
                                            @foreach($enableApplicationId as $key => $val)
                                            <div class="item">
                                                <input type="radio" id="v_application_{{ $val }}" name="v_application" value="{{ $val }}" {{ old('v_application',$record->order_detail->v_application) == $val? ' checked=""' : '' }} >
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
                                            <span class="help-block help-block-error">{{ $errors->first('v_application') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group application-icon">
                                        <label class="col-form-label">Turnaround <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple">
                                            @foreach($order_option['turnaround'] as $val => $label)
                                            <div class="item">
                                                <input type="radio" id="v_turnaround_{{ $val }}" name="v_turnaround" value="{{ $val }}"
                                                    {{ old('v_turnaround',$record->order_detail->v_turnaround) == $val ? ' checked=""' : '' }}>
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
                                            <span class="help-block help-block-error">{{ $errors->first('v_turnaround') }}</span>
                                        @endif
                                    </div>
                                    {{-- <div id='non-v-mandatory'> --}}
                                        <div class="form-group ">
                                            <label class="col-form-label">Color</label>
                                                <div class="text-area">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-select-multiple">
                                                                <div class="item">
                                                                    <input type="radio" id="As per art" name="v_color"value="As per art" {{ old('v_color',$record->order_detail->v_color) == 'As per art' ? ' checked=""' : '' }}>
                                                                    <label for="As per art">As per art</label>
                                                                </div>
                                                                <div class="item">
                                                                    <input type="radio" id="1-color logo" name="v_color"
                                                                        value="1-color logo" {{ old('v_color',$record->order_detail->v_color) == '1-color logo' ? ' checked=""' : '' }}>
                                                                    <label for="1-color logo">1-color logo</label>
                                                                </div>
                                                                <div class="item">
                                                                    <input type="radio" id="v_color" name="v_color" value="Other" {{ old('v_color',$record->order_detail->v_color) == 'Other' ? ' checked=""' : '' }}>
                                                                    <label for="v_color">Other</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div id="other-color-change"
                                                            class="mt-2 col-md-12 selectbox-group other-color-div {{ old('v_color',$record->order_detail->v_color) == 'Other' ? '': 'hide'}}">
                                                            <input name="v_other_color" type="text" placeholder="Other Color"
                                                                class="form-control  {{ old('v_color',$record->order_detail->v_color) == 'Other' ? 'required': '' }}"
                                                                id="v_other_color"
                                                                value="{{ old('v_other_color',$record->order_detail->v_other_color) }}">
                                                        </div>
                                                        @if ($errors->has('v_color'))
                                                        <span
                                                            class="help-block help-block-error">{{ $errors->first('v_color') }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                        </div>
                                    {{-- </div> --}}
                                    
                                {{-- <div class="col-md-6"> --}}

                                    <div class="form-group">
                                        <label class="col-form-label">Include background color?<span class="text-danger">*</span></label>
                                        <div class="text-area">
                                            <div class="form-select-multiple two-input-col clearfix">
                                                <div class="item">
                                                    <input type="radio" id="background_color1"
                                                        name="e_include_background_color" value="Yes"
                                                        {{ old('e_include_background_color',$record->order_detail->e_include_background_color) == 'Yes' ? ' checked=""' : '' }}>
                                                    <label for="background_color1">Yes</label>
                                                </div>
                                                <div class="item">
                                                    <input type="radio" id="background_color2"
                                                        name="e_include_background_color" value="No"
                                                        {{ old('e_include_background_color',$record->order_detail->e_include_background_color) == 'No' ? ' checked=""' : '' }}>
                                                    <label for="background_color2">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($errors->has('e_include_background_color'))
                                            <span class="help-block help-block-error">{{ $errors->first('e_include_background_color') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group no-of-colors">
                                        <label class="col-form-label">Number of colors in design</label>
                                        <select id="v_no_of_design_colors" class="form-control select" data-placeholder='--Select--' data-fouc
                                            name="v_no_of_design_colors">
                                            <optgroup>
                                                <option value="">--Select--</option>
                                                @for($i=1;$i<=7;$i++) <option value="{{$i}}"
                                                    {{ old('v_no_of_design_colors',$record->order_detail->v_no_of_design_colors) == $i ? ' selected=""' : '' }}>{{$i}}
                                                    </option>
                                                    @endfor
                                                    <option value="Multi"
                                                        {{ old('v_no_of_design_colors',$record->order_detail->v_no_of_design_colors) == 'Multi' ? ' selected=""' : '' }}>
                                                        Multi</option>
                                                    <option value="Let the Digitizer decide"
                                                        {{ old('v_no_of_design_colors',$record->order_detail->v_no_of_design_colors) == 'Let the Digitizer decide' ? ' selected=""' : '' }}>
                                                        Let the Digitizer decide</option>
                                            </optgroup>
                                        </select>
                                        @if ($errors->has('v_no_of_design_colors'))
                                        <span
                                            class="help-block help-block-error">{{ $errors->first('v_no_of_design_colors') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Format</label>
                                        <div class="text-area">
                                            <div class="form-select-multiple">
                                                <?php $i=0; ?>
                                                @foreach($order_option['format'] as $val => $label)
                                                <div class="item"><?php  $i++ ?>
                                                    <input type="radio" id="v_format_{{ $val }}" name="v_format"
                                                        value="{{ $val }}"
                                                        {{ old('v_format',$record->order_detail->v_format) == $val ? ' checked=""' : '' }}>
                                                    <label for="v_format_{{ $val }}">{{ $label }}</label>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @if ($errors->has('v_format'))
                                        <span class="help-block help-block-error">{{ $errors->first('v_format') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Printing Process</label>
                                        <div class="text-area">
                                            <div class="form-select-multiple">
                                                <div class="item">
                                                    <input type="radio" id="v_printing_process1" name="v_printing_process"
                                                        value="Spot colours"
                                                        {{ old('v_printing_process',$record->order_detail->v_printing_process) == 'Spot colours' ? ' checked=""' : '' }}>
                                                    <label for="v_printing_process1">Spot colours</label>
                                                </div>
                                                <div class="item">
                                                    <input type="radio" id="v_printing_process2" name="v_printing_process"
                                                        value="CMYK (Process color)"
                                                        {{ old('v_printing_process',$record->order_detail->v_printing_process) == 'CMYK (Process color)' ? ' checked=""' : '' }}>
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
                                            <textarea rows="3" class="form-control alphanumericspace" placeholder="Enter your comment here"
                                                name='t_comments'>{{ old('t_comments',$record->order_detail->t_comments) }}</textarea>
                                        </div>
                                    </div>
                                </div>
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
                                                    <h5><b>Review and place your order</b></h5>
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
                                                        <?php
                                                        $class = 'hide';
                                                        $designs = [];
                                                        $convert_designs = [];
                                                        $resize_designs = [];
                                                        if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                                                            $class = '';
                                                            $designs = json_decode($record->order_detail->v_design);
                                                            $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                                                            $convert_designs = json_decode($record->order_detail->v_design_converted_file);
                                                            if (json_last_error() !== 0) {
                                                                $designs[] = $record->order_detail->v_design;
                                                                $convert_designs[] = $record->order_detail->v_design_converted_file;
                                                                $resize_designs[] = $record->order_detail->v_resize_design_file;
                                                            }
                                                        }
                                                        //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $designs[0];
                                                        ?>
                                                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$designs[0]))
                                                            <?php
                                                            $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                            if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
                                                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                                if(empty($resize_designs)) {
                                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                                                                } else {
                                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                                                                }
                                                            } else {
                                                                if ($record->order_detail->v_design_converted_file != '') {
                                                                    $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
                                                                    if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
                                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs['0']);
                                                                    } else {
                                                                        $generate_url = DEFAULT_IMAGE;
                                                                    }
                                                                } else {
                                                                    $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
                                                                    $generate_url = DEFAULT_IMAGE;
                                                                }
                                                            }
                                                            //$download_url = SITE_URL . 'get-image/' . $designs['0'] . '/' . $filename;
                                                            ?>
                                                            @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                                <div class="v_design_edit_print_span {{$class}}">
                                                                    <a href="{{$generate_url}}" id="v_design_edit_light" data-popup="lightbox">
                                                                        <img id="v_design_edit_view" src="{{$generate_url}}" alt="your image" width="96px" height="96px" />
                                                                    </a>
                                                                </div>
                                                            
                                                            @else
                                                                <svg width="128" height="97" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <rect width="128" height="97" fill="#C4C4C4"/>
                                                                </svg>
                                                            @endif
                                                        @else
                                                            <svg width="128" height="97" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <rect width="128" height="97" fill="#C4C4C4"/>
                                                            </svg>
                                                        @endif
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
                                                    <div class="col-12 col-md-12">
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
                                                <button name="submit" type="submit" value="Update {{($record->e_request_type=='Get A Quote')?'Quotation':'Order'}}" class='btn btn-primary place_order legitRipple mr-2' /><span class="allow-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Update {{($record->e_request_type=='Get A Quote')?'Quotation':'Order'}}</button>
                                                <a href="{{ SITE_URL }}{{($record->e_request_type=='Get A Quote')?'quotation':'order'}}/{{ $order_id }}" class="btn btn-outline-danger get_a_quote legitRipple">Cancel</a>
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
                              
<script>
    @if(Session::has('order_place_success') || Session::has('order_place_error'))
    $('html, body').animate({
        scrollTop: $('.place-order-frm').first().offset().top - 200
    }, 1000);
    @endif


    $(document).ready(function () {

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
        setTimeout(function () {
            changeVectorPrice();
        }, 1000);
        $('input[name="v_design_name"]').val('<?php echo $record->order_detail->v_design_name ?>').trigger('change');
        $('input[name="v_po_number"]').val('<?php echo $record->order_detail->v_po_number ?>').trigger('change');
        $('select[name="e_dimensions_type"]').val('<?php echo $record->order_detail->e_dimensions_type ?>').trigger('change');
        $('input[name="e_include_background_color"][value="<?php echo $record->order_detail->e_include_background_color ?>"]').trigger('change');
        $('select[name="v_no_of_design_colors"]').val(
            '<?php echo $record->order_detail->v_no_of_design_colors ?>').trigger('change');
        $('input[name="v_turnaround"]:checked').val('<?php echo $record->order_detail->v_turnaround ?>').trigger(
            'change');
        $('input[name="v_application"]:checked').val('<?php echo $record->order_detail->v_application ?>').trigger(
            'change');
        $('input[name="v_format"]:checked').val('<?php echo $record->order_detail->v_format ?>').trigger('change');
        $('input[name="v_printing_process"]:checked').val('<?php echo $record->order_detail->v_printing_process ?>')
            .trigger('change');
        $('input[name="v_color"]:checked').val('<?php echo $record->order_detail->v_color ?>').trigger('change');
    });

</script>

@stop
