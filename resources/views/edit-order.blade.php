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
<link href="{{ FRONT_ASSET_URL }}css/new-developer.css" rel="stylesheet" />
<script src="https://js.stripe.com/v3/"></script>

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
                        <form action="{{ SITE_URL }}order/edit/{{ $order_id }}" method="post" id="editOrderFrm" enctype="multipart/form-data">
                            <input type="hidden" name="offset" id="offset" value="{{$record->order_detail->timezone}}">
                            <input type="hidden" name="tz_string" id="tz_string" value="{{$record->order_detail->timezone_string}}">
                            <input name="request_for" type="hidden" value="{{ old('request_for', $request_for) }}">
                            <input name="id" type="hidden" class="required" value="{{ $record->id }}">
                            <input name="request_type" type="hidden" value="{{ $record->request_type }}">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group file-input-div">
                                        <label class="col-form-label mb-1">Your Design</label>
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
                                        @if (intval($record->v_order_id) > LAST_ORDER)
                                            @foreach($designs as $index => $design)
                                                <?php
                                                    $cnt = ($index >= 1) ? $index : '';
                                                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                                    $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                                                ?>
                                                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))
                                                    <div class="col-md-10">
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
                                                                <img class="mr-1 mb-1" src="{{  $generate_url }}" style="width: 30px;"/>
                                                            </a>
                                                            <span class='mr-2'><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                                                            
                                                        @else
                                                            <span class='image-name'><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                                                        @endif
                                                    </div>
                                                    <input type='hidden' name='v_design_added[]' value='{{$design}}' />
                                                    <input type='hidden' name='v_design_convert_added[]' value='{{$v_design_converted_file[$index]}}' />
                                                    <input type='hidden' name='v_design_resize_added[]' value='{{$resize_designs[$index]}}' />
                                                @endif
                                            @endforeach
                                        @else
                                            @foreach($designs as $index => $design)
                                                @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                                                    <div class="col-md-10">
                                                        <?php
                                                        $generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                                                        $download_url = SITE_URL . 'get-exist-image/' . $design;
                                                        ?>
                                                        @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                                            {{-- <a href="{{ $generate_url}}" data-popup="lightbox">
                                                                <img class="mr-1 mb-1" src="{{  $generate_url }}" style="width: 50px;"/>
                                                            </a> --}}
                                                            <span class='mr-2'><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                            
                                                        @else
                                                            <span class='image-name'><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                        @endif
                                                        <input type='hidden' name='v_design_added[]' value='{{$design}}' />
                                                        <input type='hidden' name='v_design_convert_added[]' value='{{$v_design_converted_file[$index]}}' />
                                                        <input type='hidden' name='v_design_resize_added[]' value='{{$resize_designs[$index]}}' />
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <!-- Drag & drop files -->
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
                            <!-- End Drag & drop files -->

                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Design Name <span class="text-danger">*</span></label>
                                        <div class="text-area">
                                            <input type="text" class="form-control py-0 required alphanumericspace" id="v_design_name" placeholder="Name" name="v_design_name" value="{{ old('v_design_name', $record->order_detail->v_design_name) }}">
                                        </div>
                                        @if ($errors->has('v_design_name'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_design_name') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group po-number">
                                        <label class="col-form-label">PO number</label>
                                        <div class="text-area">
                                            <input type="text" class="form-control py-0 number" placeholder="PO number" name="v_po_number" id="v_po_number" value="{{ old('v_po_number', $record->order_detail->v_po_number) }}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Dimensions <span class="text-danger">*</span> <span data-popup="popover-custom" title="" data-trigger="hover" data-content="<span class='text-white'><h5> Note </h5>Enter 1 dimension to let the design's aspect ratio determine the other. Or leave blank to let our digitizer decide. All orders over 125mm (5 inches) are considered back designs.</span>" data-html="true"><i class='icon-help'></i></span></label>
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
                                                <div class="col-sm-3 dimension-size">
                                                    <input type="text" class="form-control required number max-value-Dimensions maxlengthdecimal" placeholder="Size" name="d_dimensions_width" value="{{ old('d_dimensions_width',$d_dimensions_width) }}" groupid="dimension" max-value="10000" maxlengthdecimal="2">
                                                    @if ($errors->has('d_dimensions_width'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_width')}}</span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-md-5 mt-0">
                                                    <select class="form-control select required" id="e_dimensions_type" name="e_dimensions_type" data-fouc data-placeholder="Measurement">
                                                        <option value=""></option>
                                                        <!--<option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>Measurement</option>-->
                                                        <option value="Inches" {{ old('e_dimensions_type') == 'Inches' ? ' selected=""' : '' }}>inches</option>
                                                        <option value="cm" {{ old('e_dimensions_type') == 'cm' ? ' selected=""' : '' }}>cm</option>
                                                        <option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>mm</option>
                                                    </select>
                                                    @if ($errors->has('e_dimensions_type'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('e_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-md-4">
                                                    <select class="form-control select required" name="d_dimensions_type" data-placeholder="Width/Height" data-fouc>
                                                        <option value=""></option>
                                                        <option value="Width" {{ old('d_dimensions_type',$d_dimensions_type) == 'Width' ? ' selected=""' : '' }}>Width</option>
                                                        <option value="Height" {{ old('d_dimensions_type',$d_dimensions_type) == 'Height' ? ' selected=""' : '' }}>Height</option>
                                                    </select>
                                                    @if ($errors->has('d_dimensions_type'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Design type <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple">
                                            <!-- $record->order_detail->e_design_type -->
                                            <div class="item">
                                                <input type="radio" class="required" id="design_type_simple" name="e_design_type" placeholder="Design type" value="Simple" {{ old('e_design_type', $record->order_detail->e_design_type)== "Simple" ? 'checked' : '' }}>
                                                <label for="design_type_simple">Simple</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="design_type_complex" name="e_design_type" value="Complex" {{ old('e_design_type', $record->order_detail->e_design_type)== "Complex" ? 'checked' : '' }}>
                                                <label for="design_type_complex">Complex</label>
                                            </div>
                                        </div>
                                        <div class="e_design_type_error d.none"></div> 
                                        @if ($errors->has('e_design_type'))
                                            <span class="help-block help-block-error" >{{ $errors->first('e_design_type') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group application-icon">
                                        <label class="col-form-label">Application <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple">
                                            <?php $i = 0; ?>
                                            @foreach($enableApplicationId as $key => $val)
                                                <?php
                                                $class = '';
                                                if($i == 0) {
                                                    $class="required" ;
                                                }
                                                ?>
                                                <div class="item">
                                                    <input type="radio" class="{{$class}}" placeholder="Application" id="v_application_{{ $val }}" name="v_application" value="{{ $val }}" {{ old('v_application',$record->order_detail->v_application) == $val ? ' checked ' : '' }}>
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
                                        <label class="col-form-label">Turnaround <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple">
                                            <?php $i = 0; ?>
                                            @foreach($order_option['turnaround'] as $val => $label)
                                                <?php
                                                    $class = '';
                                                    if($i == 0) {
                                                        $class="required" ;
                                                    }
                                                ?>
                                                <div class="item">
                                                    <input type="radio" class="{{$class}}" placeholder="Turnaround" id="v_turnaround_{{ $val }}" name="v_turnaround" value="{{ $val }}" {{ old('v_turnaround',$record->order_detail->v_turnaround) == $val ? ' checked ' : '' }}>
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
                                        <label class="col-form-label">Stitch file type <span class="text-danger">*</span></label>
                                        <div class="text-area">
                                            <select class="form-control select-search required" data-fouc id="v_stitch" name="v_stitch" data-placeholder="File type">
                                                <optgroup>
                                                    <option value=""></option>
                                                    @foreach($order_option['stitch'] as $val => $label)
                                                    <option value="{{ $val }}" {{ old('v_stitch',$record->order_detail->v_stitch) == $val ? ' selected=""' : '' }}>{{ $label }}</option>
                                                    @endforeach
                                                </optgroup>
                                            </select>
                                        </div>
                                        @if ($errors->has('v_stitch'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_stitch') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Include background color? <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple two-input-col clearfix">
                                            <div class="item">
                                                <input type="radio" class="required" placeholder="background color" id="background_color1" name="e_include_background_color" value="Yes" {{ old('e_include_background_color',$record->order_detail->e_include_background_color) == 'Yes' ? ' checked ' : '' }}>
                                                <label for="background_color1">Yes</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="background_color2" name="e_include_background_color" value="No" {{ old('e_include_background_color',$record->order_detail->e_include_background_color) == 'No' ? ' checked ' : '' }}>
                                                <label for="background_color2">No</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group no-of-colors">
                                        <label class="col-form-label ">Number of colors in design</label>
                                        <div class="text-area">
                                            <select class="form-control select" id="v_no_of_design_colors"  data-fouc name="v_no_of_design_colors" data-placeholder="Color">
                                                <optgroup>
                                                    <option value=""></option>
                                                    @for($i=1;$i<=7;$i++)
                                                    <option value="{{$i}}"  {{ old('v_no_of_design_colors') == $i ? ' selected=""' : '' }}>{{$i}}</option>
                                                    @endfor
                                                    <option value="Multi"  {{ old('v_no_of_design_colors') == 'Multi' ? ' selected=""' : '' }}>Multi</option>
                                                    <option value="Let the Digitizer decide"  {{ old('v_no_of_design_colors') == 'Let the Digitizer decide' ? ' selected=""' : '' }}>Let the Digitizer decide</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                        @if ($errors->has('v_no_of_design_colors'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_no_of_design_colors') }}</span>
                                        @endif
                                    </div> 

                                    <div class="form-group applique">
                                        <label class="col-form-label">Applique <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple two-input-col clearfix">
                                            <div class="item">
                                                <input type="radio" placeholder="Applique" id="applique_Yes" class="v_applique required" name="v_applique" value="Yes" {{ (old('v_applique',$record->order_detail->v_applique) == 'Yes' || old('v_applique_value',$record->order_detail->v_applique) == 'Laser-cut' || old('v_applique_value',$record->order_detail->v_applique) == 'Hand-cut') ? ' checked ' : '' }}>
                                                <label for="applique_Yes">Yes</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="applique_No" class="v_applique" name="v_applique" value="No" {{ old('v_applique',$record->order_detail->v_applique) == 'No' ? ' checked ' : '' }}>
                                                <label for="applique_No">No</label>
                                            </div>
                                        </div>
                                        @if ($errors->has('v_applique'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_applique') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group fabric-icon">
                                        <label class="col-form-label">Fabric</label>
                                        <div class="form-select-multiple">
                                            @foreach($order_option['fabric'] as $val => $label)
                                            <div class="item">
                                                <input type="radio" id="v_fabric_{{$val}}" name="v_fabric" value="{{$val}}" {{ old('v_fabric',$record->order_detail->v_fabric) == $val ? ' checked ' : '' }}>
                                                <label for="v_fabric_{{$val}}">{{$label}}</label>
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
                                        <label class="col-form-label">Thread</label>
                                        <div class="form-select-multiple">
                                            @foreach($order_option['thread'] as $val => $label)
                                            <div class="item">
                                                <input type="radio" id="v_thread_{{$val}}" name="v_thread" value="{{$val}}" {{ old('v_thread',$record->order_detail->v_thread) == $val ? ' checked ' : '' }}>
                                                <label for="v_thread_{{$val}}">{{$label}}</label>
                                            </div>
                                            @endforeach
                                            @if ($errors->has('v_thread'))
                                            <span class="help-block help-block-error">{{ $errors->first('v_thread') }}</span>
                                            @endif
                                        </div>
                                    </div>  

                                    <div class="form-group applique-opt {{ old('v_applique') == 'Yes' ? '': 'hide'}}">
                                        <label class="col-form-label"></label>
                                        <div class="form-select-multiple">
                                            
                                            <div class="item">
                                                <input type="radio" placeholder="Applique value" id="applique_laser_cut" value="Laser-cut" class="v_applique_value required" name="v_applique_value" {{ old('v_applique_value',$record->order_detail->v_applique) == 'Laser-cut' ? ' checked ' : '' }}>
                                                <label for="applique_laser_cut">Laser-cut</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="applique_hand_cut" value="Hand-cut" class="v_applique_value" name="v_applique_value" {{ old('v_applique_value',$record->order_detail->v_applique) == 'Hand-cut' ? ' checked ' : '' }}>
                                                <label for="applique_hand_cut">Hand-cut</label>
                                            </div>
                                        </div>
                                        @if ($errors->has('v_applique_value'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_applique_value') }}</span>
                                        @endif
                                    </div> 
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group important-note">
                                        <label class="col-form-label">Important Note</label>
                                            <div class="note-div">
                                                <div class="form-check-div">
                                                    <?php
                                                    $important_note = explode(',', str_replace("'", '', $record->order_detail->v_important_note));
                                                    ?>
                                                    @foreach($order_option['importantNote'] as $val => $label)  
                                                    <div class="form-check">
                                                        @if(old('v_important_note'))
                                                        <label class="form-check-label text-grey-400" for="place_order_important_note_{{ $val }}" >
                                                            <input type="checkbox" class="form-check-input-styled-primary"  value="{{ $val }}" name="v_important_note[]"  id="place_order_important_note_{{ $val }}" {{ in_array($val, old('v_important_note',$important_note)) ? ' checked ' : '' }}>
                                                                   {{ $label  }}
                                                        </label>
                                                        @else
                                                        <label class="form-check-label text-grey-400" for="place_order_important_note_{{ $val }}">
                                                            <input type="checkbox" class="form-check-input-styled-primary" value="{{ $val }}" name="v_important_note[]"  id="place_order_important_note_{{ $val }}" {{ in_array($val, old('v_important_note',$important_note)) ? ' checked ' : '' }}>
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
                                </div>

                                <div class="col-12 col-md-12">
                                    <div class="form-group form-comment mb-0">
                                        <label class="col-form-label">Comment</label>
                                        <div class="price-div">
                                            <textarea rows="3" class="form-control alphanumericspace" placeholder="Enter your comment here" name='t_comments'>{{ old('t_comments',$record->order_detail->t_comments) }}</textarea>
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
                                                <button name="submit" type="submit" value="Update {{($record->e_request_type=='Get A Quote')?'Quotation':'Order'}}" class='btn btn-primary legitRipple mr-3 edit_order_disabled'/><span class="allow-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Update {{($record->e_request_type=='Get A Quote')?'Quotation':'Order'}}</button>
                                                <a href="{{ SITE_URL }}{{($record->e_request_type=='Get A Quote')?'quotation':'order'}}/{{ $order_id }}" class="btn btn-outline-danger legitRipple">Cancel</a>
                                            </div>
                                        </div>
                                        <!-- End Buttton Action -->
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
    @if (Session::has('order_place_success') || Session::has('order_place_error'))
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

    setTimeout(function () {
        changePrice();
    }, 10);

        $('input[name="v_design_name"]').val('<?php echo $record->order_detail->v_design_name ?>').trigger('change');

        $('input[name="v_po_number"]').val('<?php echo $record->order_detail->v_po_number ?>').trigger('change');

        $('select[name="e_dimensions_type"]').val('<?php echo $record->order_detail->e_dimensions_type ?>').trigger('change');

        $('input[name="e_design_type"][value="<?php echo $record->order_detail->e_design_type ?>"]').trigger('change');

        $('input[name="e_include_background_color"][value="<?php echo $record->order_detail->e_include_background_color ?>"]').trigger('change');

        $('select[name="v_no_of_design_colors"]').val('<?php echo $record->order_detail->v_no_of_design_colors ?>').trigger('change');
        $('input[name="v_turnaround"][value="<?php echo $record->order_detail->v_turnaround ?>"]').trigger('change');

        $('select[name="v_stitch"]').val('<?php echo $record->order_detail->v_stitch ?>').trigger('change');

        $('input[name="v_application"][value="<?php echo $record->order_detail->v_application ?>"]').trigger('change');

        $('input[name="v_fabric"][value="<?php echo $record->order_detail->v_fabric ?>"]').trigger('change');

        $('input[name="v_thread"][value="<?php echo $record->order_detail->v_thread ?>"]').trigger('change');

        var applique = '<?php echo $record->order_detail->v_applique ?>';
        var applique_value = "No";
        if(applique == "Laser-cut" || applique == "Hand-cut") {
            applique_value = "Yes";
        }

        $('input[name="v_applique"][value="'+applique_value+'"]').trigger('change');
        
        if($("input[name='v_important_note[]']:checked").length > 0) {
            $('input[name="v_important_note[]"]').trigger('change');
        }

        $('textarea[name="t_comments"]').trigger('change')
        /*$('textarea[name="t_comments"]').val('<?php echo nl2br(stripcslashes($record->order_detail->t_comments)) ?>').trigger('change');*/

//        $('select[name="v_applique_value"]').val('<?php echo $record->order_detail->v_applique ?>').trigger('change');
    });
</script>

@stop
