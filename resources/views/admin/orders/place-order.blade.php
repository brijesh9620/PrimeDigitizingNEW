@extends(ADMIN_LAYOUT)
@section('content')
<link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}assets/css/place-order.css">
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>
<link href="{{FRONT_ASSET_URL}}css/components.min.css" rel="stylesheet" type="text/css">
<div class="layout-px-spacing">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{$title}}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{URL::previous()}}">Orders</a></li>
        <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
    </ol>
</nav>
{{-- @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
        <div class="toggle-switch">
            <button id="btnGroupVerticalDrop2" type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Add Order <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                <a class="dropdown-item" href="{{ ADMIN_URL }}orders/place-order/Embroidery">Embroidery</a>
<a class="dropdown-item" href="{{ ADMIN_URL }}orders/place-order/Vectors">Vector Art</a>
</div>
</div>
@endif --}}
</div>

<div class="row layout-top-spacing" id="place-order-page">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing placeorder-bg">
        <div class="bio layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <div class="alert alert-success display-hide" id="status_success">
                    <span class="close" data-close="alert"></span>
                    {{STATUS_SUCCESS}}
                </div>
                <div class="alert alert-danger display-hide" id="status_error">
                    <span class="close" data-close="alert"></span>
                    {{STATUS_ERROR}}
                </div>
                @if(Session::has('success-message'))
                <div class="Metronic-alerts alert alert-success fade in show">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                    <i class="fa-lg fa fa-check "></i>
                    <span class="message">{!!Session::get('success-message')!!}</span>
                </div>
                @endif
                @if(Session::has('error-message'))
                <div class="Metronic-alerts alert alert-danger fade in show">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                    <i class="fa-lg fa fa-close "></i>
                    <span class="message">{!!Session::get('error-message')!!}</span>
                </div>
                @endif
                <div class="row">
                    <div class="col-md-12">
                        <div class="card1">
                            <form  action="{{ ADMIN_URL }}orders/place-order/Embroidery" class="form-horizontal" id="editOrderFrm" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="offset" id="offset">
                                <input type="hidden" name="tz_string" id="tz_string">
                                <h3 class="order_title">Place Embroidery Order </h3>
                                <h3 class="mb-2">Customer </h3>
                                <div class="customer">
                                    <label class="col-form-label">Customer Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="row customer-plus">
                                        <div class="col-9 col-md-10">
                                            <div class="form-group">
                                                <select class="form-control required" name="customer_id" id="customer_id" placeholder="Customer name"></select>
                                            </div>
                                            @if ($errors->has('customer_id'))
                                            <span class="help-block help-block-error">{{ $errors->first('customer_id') }}</span>
                                            @endif
                                        </div>
                                        <div class="col-3 col-md-2">
                                            <a class="btn btn-primary dropdown-toggle" href="{{ ADMIN_URL }}customer/add?type=Embroidery" style="padding: 14px !important;">
                                                <i class="fa fa-plus"></i>
                                                <!-- <span class="hidden-480">Add Customer</span> -->
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <h3 class="mb-2">Design</h3>
                                <!-- Drag & drop files -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group file-input-div">
                                            <input type="hidden" name="file_count" id="file_count" value="0">
                                            <input type="hidden" name="file_count" id="cnt" value="0">
                                            <label class="col-form-label">Your Design <span class="text-danger">*</span></label>
                                            <span class="form-text text-muted">Maximum file size 5MB. Upload upto 5 files.</span>

                                            <div class="v_design_div" id="v_design_div_1">
                                                <input type="file" class="file-input required-file file_extension" id="v_design_1" name="v_design[]" multiple="multiple" data-key="1" groupid="v_design" data-fouc >
                                            </div>
                                            <!-- <div class="v_design_div" id="v_design_div_2" data-key="2" style="display: none;">
                                                <input type="file" class="file-input required file_extension" id="v_design_div_2" name="v_design[]" multiple="multiple" data-fouc>
                                            </div> -->
                                        </div>
                                        <input type="hidden" name="file_input_uploaded_files_count" id="file_input_uploaded_files_count" value="">
                                        <input type="hidden" name="file_input_uploaded_files" id="file_input_uploaded_files" value="">
                                        <input type="hidden" name="file_input_removed_files" id="file_input_removed_files" value="">
                                    </div>
                                </div>
                                <!-- End Drag & drop files -->
                                <h3 class="mb-2">Design Detail</h3>
                                <div class="form-group">
                                    <label class="col-form-label">Design Name <span class="text-danger">*</span>
                                    </label>
                                    <input name="v_design_name" type="text" placeholder="Design Name" class="form-control required" value="{{ old('v_design_name') }}">
                                    @if ($errors->has('v_design_name'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_design_name') }}</span>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label">
                                        PO Number
                                    </label>
                                    <input name="v_po_number" type="text" placeholder="" class="form-control number" value="{{ old('v_po_number') }}">
                                    @if ($errors->has('v_po_number'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_po_number') }}</span>
                                    @endif
                                </div>

                                <div class="text-area">
                                    <label class="col-form-label">Dimensions <span class="text-danger">*</span> <span data-popup="popover-custom" title="" data-trigger="hover" data-content="<span class='text-white'><h5> Note </h5>Enter 1 dimension to let the design's aspect ratio determine the other. Or leave blank to let our digitizer decide. All orders over 125mm (5 inches) are considered back designs.</span>" data-html="true"><i class='icon-help'></i></span></label>
                                    <div class="row">
                                        <div class="col-sm-4 dimension-size">
                                            <div class="form-group">
                                                <input type="text" class="form-control required number max-value-Dimensions maxlengthdecimal" placeholder="Dimensions" name="d_dimensions_width" value="{{ old('d_dimensions_width') }}" groupid="dimension" max-value="10000" maxlengthdecimal="2">
                                                @if ($errors->has('d_dimensions_width'))
                                                <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_width')}}</span>
                                                @endif
                                            </div>
                                        </div>
<div class="col-sm-4">
                                            <div class="form-group">
                                                <select class="form-control selectpicker required" id="e_dimensions_type" name="e_dimensions_type" placeholder="Measurement">
                                                    <option value="">Select</option>
                                                    <!--<option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>Measurement</option>-->
                                                    <option value="Inches" {{ old('e_dimensions_type') == 'Inches' ? ' selected=""' : '' }}>inches</option>
                                                    <option value="cm" {{ old('e_dimensions_type') == 'cm' ? ' selected=""' : '' }}>cm</option>
                                                    <option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>mm</option>
                                                </select>
                                                @if ($errors->has('e_dimensions_type'))
                                                <span class="help-block help-block-error" >{{ $errors->first('e_dimensions_type') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <select class="form-control selectpicker required" name="d_dimensions_type" placeholder="Width/Height">
                                                    <option value="">Select</option>
                                                    <option value="Width" {{ old('d_dimensions_type') == 'Width' ? ' selected=""' : '' }}>Width</option>
                                                    <option value="Height" {{ old('d_dimensions_type') == 'Height' ? ' selected=""' : '' }}>Height</option>
                                                </select>
                                                @if ($errors->has('d_dimensions_type'))
                                                <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_type') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Design Type <span class="text-danger">*</span>
                                    </label>
                                    <select name="e_design_type" id="e_design_type" class="form-control input-icon required selectpicker" placeholder="Design Type">
                                        <option value="">--Select--</option>
                                        <option value="Simple" {{ old('e_design_type') == 'Simple' ? ' selected=""' : ''  }}>Simple</option>
                                        <option value="Complex" {{ old('e_design_type') == 'Complex' ? ' selected=""' : ''  }}>Complex</option>
                                    </select>
                                    @if ($errors->has('e_design_type'))
                                    <span class="help-block help-block-error">{{ $errors->first('e_design_type') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Application <span class="text-danger">*</span> </label>
                                    <select name="v_application" class="form-control selectpicker required" placeholder="Application">
                                        <option value="">--Select--</option>
                                        @foreach($enableApplicationId as $val => $label)
                                        <option value="{{ $val }}" {{ old('v_application') == $val ? ' selected=""' : ''  }}>{{ $order_option['application'][$val] }}</option>
                                        @endforeach
                                    </select>

                                    @if ($errors->has('v_application'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_application') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Turnaround <span class="text-danger">*</span>
                                    </label>
                                    <select name="v_turnaround" class="form-control selectpicker required" placeholder="Turnaround">
                                        <option value="">--Select--</option>
                                        @foreach($order_option['turnaround'] as $val => $label)
                                        <option value="{{ $val }}" {{ old('v_turnaround') == $val ? ' selected=""' : ''  }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('v_design_name'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_turnaround') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label">Stitch <span class="text-danger">*</span>
                                    </label>
                                    <select name="v_stitch" class="form-control selectpicker required" placeholder="Stitch">
                                        <option value="">--Select--</option>
                                        @foreach($order_option['stitch'] as $val => $label)
                                        <option value="{{ $val }}" {{ old('v_stitch') == $val ? ' selected=""' : ''  }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('v_design_name'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_stitch') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label">Included background Color? <span class="text-danger">*</span>
                                    </label>
                                    <select name="e_include_background_color" class="form-control selectpicker required" placeholder="Include the background color?" id="e_include_background_color">
                                        <option value="">--Select--</option>
                                        <option value="Yes" {{ old('e_include_background_color') == 'Yes' ? ' selected=""' : ''  }}>Yes</option>
                                        <option value="No" {{ old('e_include_background_color')  == 'No' ? ' selected=""' : ''  }}> No</option>
                                    </select>
                                    @if ($errors->has('e_include_background_color'))
                                    <span class="help-block help-block-error">{{ $errors->first('e_include_background_color') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label">Number of colors in design </label>
                                    <select name="v_no_of_design_colors" class="form-control selectpicker" placeholder="No of design colors" id="v_no_of_design_colors">
                                        <option value="">--Select--</option>
                                        @foreach($order_option['no_of_design_colors'] as $val => $label)
                                        <option value="{{ $val }}" {{old('v_no_of_design_colors') == $val ? ' selected=""' : ''  }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('v_no_of_design_colors'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_no_of_design_colors') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Applique <span class="text-danger">*</span> </label>
                                    <select name="v_applique" class="form-control selectpicker required" id="v_applique" placeholder="Applique">
                                        <option value="">--Select--</option>
                                        <option value="Yes" {{ (old('v_applique') == 'Yes' || old('v_applique') == 'Laser-cut' || old('v_applique') == 'Hand-cut')  ? ' selected=""' : '' }}>Yes</option>
                                        <option value="No" {{ old('v_applique') == 'No' ? ' selected=""' : '' }}>No</option>
                                    </select>
                                    @if ($errors->has('v_applique'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_applique') }}</span>
                                    @endif

                                    <div class="pl0 selectbox-group {{ old('v_applique') == 'Yes' ? '': 'hide'}}">
                                        <div class="row col-md-12" style="margin-top: 8px;">
                                            <div class="n-chk">
                                                <label class="new-control new-radio radio-primary">
                                                    <input type="radio" class="new-control-input switch" name="v_applique_value" value="Laser-cut" {{ old('v_applique_value') == 'Laser-cut' ? ' checked=' : (old('v_applique_value') == 'Hand-cut'?'':' checked=' )}}>
                                                           <span class="new-control-indicator"></span>Laser-cut
                                                </label>
                                            </div>
                                            <div class="n-chk">
                                                <label class="new-control new-radio radio-primary">
                                                    <input type="radio" class="new-control-input switch" name="v_applique_value" value="Hand-cut" {{ old('v_applique_value') == 'Hand-cut' ? ' checked=' : '' }}>
                                                           <span class="new-control-indicator"></span>Hand-cut
                                                </label>
                                            </div>
                                        </div>
                                        @if ($errors->has('v_applique'))
                                        <span class="help-block help-block-error">{{ $errors->first('v_applique') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Fabric </label>
                                    <select name="v_fabric" class="form-control selectpicker" placeholder="Fabric">
                                        <option value="">--Select--</option>
                                        @foreach($order_option['fabric'] as $val => $label)
                                        <option value="{{ $val }}" {{ old('v_fabric') == $val ? ' selected=""' : ''  }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('v_fabric'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_fabric') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Thread </label>
                                    <select name="v_thread" class="form-control selectpicker" placeholder="Thread">
                                        <option value="">--Select--</option>
                                        @foreach($order_option['thread'] as $val => $label)
                                        <option value="{{ $val }}" {{ old('v_thread') == $val ? ' selected=""' : ''  }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('v_thread'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_thread') }}</span>
                                    @endif
                                </div>

                                <div class="form-group important-note">
                                    <label class="col-form-label">Important Note</label>
                                    <div class="note-div">
                                        <div class="form-check-div">
                                            @foreach($order_option['importantNote'] as $val => $label)  
                                            <div class="form-check">
                                                @if(old('v_important_note'))
                                                <div class="n-chk">
                                                    <label class="new-control new-checkbox checkbox-primary" for="place_order_important_note_{{ $val }}">
                                                        <input type="checkbox" class="new-control-input checkbox-* switch" value="{{ $val }}" name="v_important_note[]"  id="place_order_important_note_{{ $val }}" {{ in_array($val, old('v_important_note')) ? ' checked=""' : '' }}>
                                                               <span class="new-control-indicator"></span> {{ $label }}
                                                    </label>
                                                </div>
                                                @else
                                                <div class="n-chk">
                                                    <label class="new-control new-checkbox checkbox-primary" for="place_order_important_note_{{ $val }}">
                                                        <input type="checkbox" class="new-control-input switch" value="{{ $val }}" name="v_important_note[]"  id="place_order_important_note_{{ $val }}">
                                                        <span class="new-control-indicator"></span>{{ $label  }}
                                                    </label>
                                                </div>
                                                @endif
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @if ($errors->has('v_important_note'))
                                    <span class="help-block help-block-error" >{{ $errors->first('v_important_note') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Order By <span class="text-danger">*</span>
                                    </label>
                                    <select name="order_by" class="form-control selectpicker required" placeholder="Order by">
                                        <option value="">--Select--</option>
                                        <option value="Email" {{ old('order_by') == 'Email' ? ' selected=""' : ''  }}>Email</option>
                                        <option value="Phone" {{ old('order_by') == 'Phone' ? ' selected=""' : ''  }}>Phone</option>
                                        <option value="Chat" {{ old('order_by') == 'Chat' ? ' selected=""' : ''  }}>Chat</option>
                                    </select>
                                    @if ($errors->has('order_by'))
                                    <span class="help-block help-block-error">{{ $errors->first('order_by') }}</span>
                                    @endif
                                </div>

                                <div class="form-group form-comment ">
                                    <label class="col-form-label">Comment</label>
                                    <div class="price-div">
                                        <textarea rows="3" class="form-control alphanumericspace" placeholder="Enter your comment here" name='t_comments'>{{ old('t_comments') }}</textarea>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <div class="row">
                                        <div class="col-md-offset-2 col-md-9">
                                            <input type="hidden" name="place_order" value="Place Order">
                                            <button type="submit" class="btn btn-primary button-next place_order" name="place_order" value=""><span class="allow-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Place Order</button>
                                            <a href="{{ ADMIN_URL }}orders" class="btn btn-outline-danger button-previous">Cancel </a>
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

<script src="{{ ASSET_URL }}js/select2.min.js"></script>
<script src="{{ADMIN_ASSET_URL}}assets/js/file-input.js"></script>
<script>
$(document).ready(function () {
    // var secondUpload = new FileUploadWithPreview('mySecondImage');
    // $('.custom-file-container__image-preview').css('background-image','');
    // $('.custom-file-container__image-preview').hide();
    //  $('#v_design').change(function(){
    //     $('.custom-file-container__image-preview').show();
    //     $(this).trigger("blur");
    //      if(secondUpload.cachedFileArray.length > 5)
    //      { 
    //         var contant = $(".custom-file-container__custom-file__custom-file-control").clone().children().remove().end().text();
    //         $('.custom-file-container__custom-file__custom-file-control').contents().filter(function() {
    //             return this.nodeType == 3
    //         }).each(function(){
    //             this.textContent = this.textContent.replace(contant,'5 files selected');
    //         });
    //         $(this).parent().after('<span class="help-block help-block-error">Number of files selected for upload ('+secondUpload.cachedFileArray.length+') exceeds maximum allowed limit of 5.</span>');
    //         var count = 4 - secondUpload.cachedFileArray.length ;
    //         setTimeout(() => {
    //             $('.custom-file-container__image-multi-preview:gt('+count+')').fadeOut();
    //         }, 1000);
    //         var array_count = secondUpload.cachedFileArray.length - 5;
    //         secondUpload.cachedFileArray.splice(5,array_count);
    //     }
    //  });
    //  function FileListItems (files) {
    //     var b = new ClipboardEvent("").clipboardData || new DataTransfer()
    //     for (var i = 0, len = files.length; i<len; i++) b.items.add(files[i])
    //     return b.files
    // }
    /*$(document).ready(function () {
     
     
     });*/
    var offset = new Date().getTimezoneOffset();
    var zone = moment.tz.guess(); // "America/Los_Angeles"
    var tzstring = moment.tz(zone).format("z"); // either "PST" or "PDT", depending on when run

    $("#tz_string").val(tzstring);
    $("#offset").val(offset);

    $('.bs-select').selectpicker({
        iconBase: 'fa',
        tickIcon: 'fa-check'
    });

    $('#v_applique').change(function () {
        if ($(this).val() == 'Yes') {
            $('#v_applique_value').closest('div').removeClass('hide');
            $('#v_applique_value').addClass('required');

        } else {
            $('#v_applique_value').closest('div').addClass('hide');
            $('#v_applique_value').removeClass('required');
        }
    });

    // $('#e_include_background_color').change(function () {
    //     if ($(this).val() == 'Yes') {
    //         $('#v_no_of_design_colors').closest('div').removeClass('hide');
    //         $('#v_no_of_design_colors').addClass('required');

    //     } else {
    //         $('#v_no_of_design_colors').closest('div').addClass('hide');
    //         $('#v_no_of_design_colors').removeClass('required');
    //     }
    // });

    $(document).on('click', '.your_design_btn', function () {
        var div_id = $(this).parents('.order_body').attr('data-value');
        $('#your_design_file_' + div_id).trigger('click');
    });

    $('#supporting_design1_btn').click(function () {
        $('#supporting_design1_file').trigger('click');
    });

    $('#supporting_design2_btn').click(function () {
        $('#supporting_design2_file').trigger('click');
    });

    $(document).on('change', '.your_design_file', function () {
        var files = this.files;
        if (files.length > 1) {
            $(this).closest('.form-group').find('.uploaded-file-name').text(files.length + ' files').removeClass('hide');

        } else {
            $(this).closest('.form-group').find('.uploaded-file-name').text(files[0]['name']).removeClass('hide');
        }
    });

    $('#supporting_design1_file').change(function () {
        var files = this.files;
        $(this).closest('.form-group').find('.uploaded-file-name').text(files[0]['name']).removeClass('hide');
    });

    $('#supporting_design2_file').change(function () {
        var files = this.files;
        $(this).closest('.form-group').find('.uploaded-file-name').text(files[0]['name']).removeClass('hide');
    });

    $('#editOrderFrm').submit(function (e) {
        // e.preventDefault();
        var form = $(this);
        form.find(".form-col").removeClass('has-error');

        $(document).find(".file-input_error").remove();
        var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
        if (file_count == 0) {
            $('.file-input-div').append('<span class="help-block help-block-error file-input_error">Please upload design file </span>');
            scrollTo($('.help-block-error'), -200);
            return false;
        }

        if (form_valid('#editOrderFrm')) {
            $(document).find('.allow-loader').removeClass('hide');
            $(document).find('.place_order').attr('disabled', true);
            
            // arr1 = [];
            // input = document.getElementById('v_design');
            // for (var x = 0; x < secondUpload.cachedFileArray.length; x++) {
            //     arr1[x] = new File(['content'], secondUpload.cachedFileArray[x].name, {type: 'image/png'});
            // }
            // input.files = new FileListItems(arr1);
           return true;
        } else {
            return false;
        }
    });

    $('#customer_id').select2({
        placeholder: 'Select a Customer',
        ajax: {
            url: ADMIN_URL + 'customers/find-customer',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                //console.log(data);
                return {
                    results: data
                };
            },
            cache: true
        }
    });
    var customer = '<?php echo (isset($_GET['customer'])) ? $_GET['customer'] : '' ?>';
    if (customer != '') {
        $.ajax({
            enctype: 'multipart/form-data',
            url: ADMIN_URL + 'customers/getCustomer/' + customer,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            success: function (data) {
                if (data) {
                    data = JSON.parse(data);
                    $('#customer_id').select2('destroy').empty().select2({data: [data]});
                } else {
                    toastr.error('Please try again later.', 'Error!');
                }
                $('#uplaod_designer_files_button').removeAttr('disabled');


            },
            error: function (e) {
                $('#uplaod_designer_files_button').removeAttr('disabled');
                toastr.error('Please try again later.', 'Error!');
            }
        });
    }

});

</script>
@stop
