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
                            <form action="{{ ADMIN_URL }}orders/place-order/Vectors" class="form-horizontal" id="editOrderFrm" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="offset" id="offset">
                                <input type="hidden" name="tz_string" id="tz_string">
                                <h3 class="order_title">Place Vector Art Order </h3>
                                <h3 class="mb-2">Customer </h3>

                                <div class="customer">
                                    <label class="col-form-label">
                                        Customer Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="row customer-plus">
                                        <div class="col-9 col-md-10">
                                            <div class="form-group">
                                                <select class="form-control required" name="customer_id" id='customer_id' placeholder="Customer"></select>

                                            </div>  
                                            @if ($errors->has('phone'))
                                            <span class="help-block help-block-error">{{ $errors->first('customer_id') }}</span>
                                            @endif

                                        </div>
                                        <div class="col-3 col-md-2">
                                            <a class="btn btn-primary dropdown-toggle" href="{{ ADMIN_URL }}customer/add?type=Vectors" style="padding: 14px !important;">
                                                <i class="fa fa-plus"></i>
                                                <!-- <span class="hidden-480">Add Customer</span> -->
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <h3 class="mb-2">Design </h3>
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
                                        <div class="col-12 col-sm-4 dimension-size">
                                            <div class="form-group">
                                                <input type="text" class="form-control required number max-value-Dimensions maxlengthdecimal" placeholder="Dimensions" name="d_dimensions_width" value="{{ old('d_dimensions_width') }}" groupid="dimension" max-value="10000" maxlengthdecimal="2">
                                                @if ($errors->has('d_dimensions_width'))
                                                <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_width')}}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6 col-sm-4">
                                            <div class="form-group">
                                                <select class="form-control selectpicker select required" id="e_dimensions_type" name="e_dimensions_type" placeholder="Measurement">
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
                                        <div class="col-6 col-sm-4">
                                            <div class="form-group">
                                                <select class="form-control selectpicker select required" name="d_dimensions_type" placeholder="Width/Height">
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
                                    <label class="col-form-label"> Application <span  class="text-danger">*</span> </label>
                                    <select name="v_application" class="form-control selectpicker required"  placeholder="Application">
                                        <option value="">--Select--</option>
                                        @foreach($enableApplicationId as $val => $label)
                                        <option value="{{ $val }}"  {{ old('v_application') == $val ? ' selected=""' : ''  }}>  {{ $order_option['application'][$val] }}</option>
                                        @endforeach
                                    </select>

                                    @if ($errors->has('v_application'))
                                    <span
                                        class="help-block help-block-error">{{ $errors->first('v_application') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Turnaround <span class="text-danger">*</span>
                                    </label>
                                    <select name="v_turnaround" class="form-control selectpicker required" placeholder="Turnaround">
                                        <option value="">--Select--</option>
                                        @foreach($order_option['turnaround'] as $val => $label)
                                        <option value="{{ $val }}" {{ old('v_turnaround') == $val ? ' selected=""' : ''  }}> {{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('v_design_name'))
                                    <span
                                        class="help-block help-block-error">{{ $errors->first('v_turnaround') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Color </label>
                                    <select name="v_color" class="form-control selectpicker" placeholder="Color" id="v_color">
                                        <option value="">--Select--</option>
                                        <option value="As per art"  {{ old('v_color') == 'As per art' ? ' selected=""' : '' }}>As per art</option>
                                        <option value="1-color logo" {{ old('v_color') == '1-color logo' ? ' selected=""' : '' }}>1-color logo</option>
                                        <option value="Other" {{ old('v_color') == 'Other' ? ' selected=""' : '' }}>Other</option>

                                    </select>

                                    @if ($errors->has('v_color'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_color') }}</span>
                                    @endif

                                    <div class="other-color-div {{ old('v_color') == 'Other' ? '': 'hide '}}">
                                        <label class="col-form-label"> Other Color Name <span class="text-danger">*</span></label>
                                        <input name="v_other_color" type="text" placeholder="Other Color" class="form-control {{ old('v_color') == 'Other' ? 'required': '' }}" id="v_other_color" value="{{ old('v_other_color') }}">

                                        @if ($errors->has('v_other_color'))
                                        <span class="help-block help-block-error">{{ $errors->first('v_other_color') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label">
                                        Include the background color? <span class="text-danger">*</span>
                                    </label>
                                    <select name="e_include_background_color" class="form-control selectpicker required" placeholder="Include the background color?" id="e_include_background_color">
                                        <option value="">--Select--</option>
                                        <option value="Yes"
                                                {{ old('e_include_background_color') == 'Yes' ? ' selected=""' : ''  }}>
                                                Yes</option>
                                        <option value="No"
                                                {{ old('e_include_background_color')  == 'No' ? ' selected=""' : ''  }}>
                                                No</option>
                                    </select>
                                    @if ($errors->has('e_include_background_color'))
                                    <span
                                        class="help-block help-block-error">{{ $errors->first('e_include_background_color') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> No. of colors in Design: (Select One)
                                    </label>
                                    <select name="v_no_of_design_colors" class="form-control selectpicker" placeholder="No. of colors in Design">
                                        <option value="">--Select--</option>
                                        @for($i=1;$i<=7;$i++)
                                        <option value="{{$i}}" {{ old('v_no_of_design_colors') == $i ? ' selected=""' : '' }}> {{$i}}</option>
                                        @endfor
                                        <option value="Multi" {{ old('v_no_of_design_colors') == 'Multi' ? ' selected=""' : '' }}> Multi</option>
                                        <option value="Let the Digitizer decide" {{ old('v_no_of_design_colors') == 'Let the Digitizer decide' ? ' selected=""' : '' }}> Let the Digitizer decide</option>
                                    </select>
                                    @if ($errors->has('v_no_of_design_colors'))
                                    <span
                                        class="help-block help-block-error">{{ $errors->first('v_no_of_design_colors') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Format: (Select One)</label>
                                    <select name="v_format" class="form-control selectpicker" placeholder="format">
                                        <option value="">--Select--</option>
                                        @foreach($order_option['format'] as $val => $label)
                                        <option value="{{ $val }}" {{ old('v_format') == $val ? ' selected=""' : ''  }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('v_format'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_format') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Printing process</label>
                                    <select name="v_printing_process" class="form-control selectpicker" placeholder="Printing process">
                                        <option value="">--Select--</option>
                                        <option value="Spot colors"  {{ old('v_printing_process') == 'Spot colors' ? ' selected=""' : '' }}>Spot colors</option>
                                        <option value="CMYK (Process color)" {{ old('v_printing_process') == 'CMYK (Process color)' ? ' selected=""' : '' }}>CMYK (Process color)</option>

                                    </select>
                                    @if ($errors->has('v_printing_process'))
                                    <span class="help-block help-block-error">{{ $errors->first('v_printing_process') }}</span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label"> Order By <span class="text-danger">*</span>
                                    </label>
                                    <select name="order_by" class="form-control required selectpicker" placeholder="Order by">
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
                                            <a href="{{ ADMIN_URL }}orders"
                                               class="btn btn-outline-danger button-previous">Cancel </a>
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

{{-- <link rel="stylesheet" type="text/css" href="{{ ASSET_URL }}plugins/bootstrap-select/bootstrap-select.min.css{{CSS_VERSION}}" /> --}}
{{-- <link href="{{ ASSET_URL }}css/select2.min.css" rel="stylesheet" /> --}}
{{-- <script type="text/javascript" src="{{ ASSET_URL }}plugins/bootstrap-select/bootstrap-select.min.js{{JS_VERSION}}"></script> --}}
<script src="{{ ASSET_URL }}js/select2.min.js"></script>
<script src="{{ADMIN_ASSET_URL}}assets/js/file-input.js"></script>
<script>
$(document).ready(function () {
    // var secondUpload = new FileUploadWithPreview('mySecondImage');
    // $('.custom-file-container__image-preview').css('background-image','');
    // $('.custom-file-container__image-preview').hide();
    // $('#design_file_error').hide();
    //  $(document).on('change','#v_design',function(){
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
    //     //input.files = arr1;
    //     }
    //     arr1 = [];
    //     input = document.getElementById('v_design');
    //     for (var x = 0; x < secondUpload.cachedFileArray.length; x++) {
    //         arr1[x] = new File(['content'], secondUpload.cachedFileArray[x].name);
    //         //arr1.addHeader("Content-Type", "image/jpg");
    //         //arr1[x] = arr1.put("image", new FileInputStream(secondUpload.cachedFileArray[x].name), "image/jpg");
    //     }
    //     input.files = new FileListItems(arr1);
    //     //input.files = arr1;
    //     console.log(input.files);
    //  });
    // function FileListItems (files) {
    //     var b = new ClipboardEvent("").clipboardData || new DataTransfer({type:'image/png'})
    //     for (var i = 0, len = files.length; i<len; i++) {
    //         b.items.add(files[i]);
    //     }
    //     return b.files
    // }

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

    $('#v_color').change(function () {
        if ($(this).val() == 'Other') {
            $('.other-color-div').removeClass('hide');
            $('#v_other_color').addClass('required');

        } else {
            $('.other-color-div').addClass('hide');
            $('#v_other_color').removeClass('required');
        }
    });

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
            //     arr1[x] = new File(['content'], secondUpload.cachedFileArray[x].name);
            // }
            // input.files = new FileListItems(arr1);
            //input.files = arr1;
            // console.log(arr1);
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
