@extends(ADMIN_LAYOUT)
@section('content')
<link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}assets/css/new-developer.css">
<link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}assets/css/place-order.css">
<style>
    .btn-select-file{
        display: flex !important;
        align-items: center;
    }
</style>
<div class="layout-px-spacing">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{URL::previous()}}">Orders</a></li>
                <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
            </ol>
        </nav>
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
                                <form  action="{{ ADMIN_URL }}orders/place-complete-order" class="form-horizontal" id="editCompleteOrderFrm" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="offset" id="offset">
                                    <input type="hidden" name="tz_string" id="tz_string">
                                    <h3 class="order_title">Place Complete Order </h3>
                                    <h3 class="mb-2">Customer </h3>
                                    <div class="customer">
                                        <label class="col-form-label">Customer Name <span class="text-danger">*</span>
                                        </label>
                                        <div class="row customer-plus">
                                            <div class="col-9 col-md-10">
                                                <div class="form-group">
                                                    <select class="form-control required" name="customer_id" id="customer_id" placeholder="Customer name" ></select>
                                                </div>
                                                @if ($errors->has('customer_id'))
                                                <span class="help-block help-block-error">{{ $errors->first('customer_id') }}</span>
                                                @endif
                                            </div>
                                            <div class="col-3 col-md-2">
                                                <a class="btn btn-primary dropdown-toggle" href="{{ ADMIN_URL }}customer/add?type=Embroidery&for=CompleteOrder" style="padding: 14px !important;">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <h3 class="mb-2">Design</h3>
                                    <div class="b-skills sample-images">
                                        <label class="col-form-label">Sample Image <span class="text-danger">*</span></label>
                                        <div class="row static-info mb-20">
                                            <div class="sample_div" data-total="1">
                                                <div class="col-md-2 value pl0 btn-select-file sample_body" data-value="1" id="sample_body_1">
                                                    <button class="btn btn-outline-primary btn-circle sample_image_file_button" id="sample_image_file_button_1" type="button">Select File</button>
                                                    <span class="file-name"></span>
                                                    <input type="file" name="sample_image_file[]" id="sample_image_file_1" data-id="" class="sample_image_file" style="display: none;">
                                                    <div class="add_admin_designed_sample_image_div_1">
                                                        <a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_sample_image_div" href="javascript:void(0)" id="add_admin_designed_sample_image_div_1">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="b-skills sample-images">
                                        <label class="col-form-label">Digitize File <span class="text-danger">*</span></label>
                                        <div class="row static-info mb-20">
                                            <div class="designer_div" data-total="1">
                                                <div class="col-md-2 value pl0 btn-select-file designer_body" data-value="1" id="designer_body_1">
                                                    <button class="btn btn-outline-primary btn-circle designer_file_button" id="designer_file_button_1" type="button">Select File</button>
                                                    <span class="file-name"></span>
                                                    <input type="file" name="designer_file[]" id="designer_file_1" class="designer_file" style="display: none;">
                                                    <div class="add_admin_designed_designer_image_div_1">
                                                        <a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_designer_image_div" href="javascript:void(0)" id="add_admin_designed_designer_image_div_1">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                    <!-- <button type="submit" class="btn btn-primary button-next mb-2 upload_files_btn" id="upload_dfiles_btn_1">Upload </button> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Drag & drop files -->
                                    <h3 class="mb-2">Design Detail</h3>
                                    <div class="form-group">
                                        <label class="col-form-label">Request Type <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control selectpicker required" id="request_type" name="request_type" placeholder="Request Type">
                                            <option value="">Select</option>
                                            <option value="Embroidery" {{ old('request_type') == 'Embroidery' ? ' selected=""' : '' }}>Embroidery</option>
                                            <option value="Vectors" {{ old('request_type') == 'Vectors' ? ' selected=""' : '' }}>Vector Art</option>
                                        </select>
                                        @if ($errors->has('request_type'))
                                        <span class="help-block help-block-error" >{{ $errors->first('request_type') }}</span>
                                        @endif
                                    </div>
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
                                            Price <span class="text-danger">*</span>
                                        </label>
                                        <input name="v_price" type="text" placeholder="" class="form-control" value="{{ old('v_price') }}">
                                        @if ($errors->has('v_price'))
                                        <span class="help-block help-block-error">{{ $errors->first('v_price') }}</span>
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
                                                <input type="hidden" name="place_complete_order" value="Place Complete Order">
                                                <button type="submit" class="btn btn-primary button-next place_complete_order" value=""><span class="allow-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Place Complete Order</button>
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
<script>
$(document).ready(function () {
    var offset = new Date().getTimezoneOffset();
    var zone = moment.tz.guess(); // "America/Los_Angeles"
    var tzstring = moment.tz(zone).format("z"); // either "PST" or "PDT", depending on when run

    $("#tz_string").val(tzstring);
    $("#offset").val(offset);

    $('.bs-select').selectpicker({
        iconBase: 'fa',
        tickIcon: 'fa-check'
    });

    $('#editCompleteOrderFrm').submit(function (e) {
// e.preventDefault();
        var form = $(this);
        form.find(".form-col").removeClass('has-error');

        $(document).find(".file-input_error").remove();

        if (form_valid('#editCompleteOrderFrm')) {
            $(document).find('.allow-loader').removeClass('hide');
            $(document).find('.place_order').attr('disabled', true);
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
    console.log(customer);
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

$(document).on('click', '.sample_image_file_button', function () {
    var div_id = $(this).parents('.sample_body').attr('data-value');
    $('#sample_image_file_' + div_id).trigger('click');
});
$(document).on('change', '.sample_image_file', function () {
    var btn = $(this);
    var div_id = $(this).parents('.sample_body').attr('data-value');
    var div = (div_id > 1) ? "(" + div_id + ")" : "";
    var file = this.files[0];
    var str = file.name;
    if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' || file.type == 'application/pdf') {
        if (file.size > IMAGE_MAX_FILE_SIZE * 1024 * 1024) {
            toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of ' + IMAGE_MAX_FILE_SIZE + ' MB.', 'Error!');
            return false;
        }
    } else {
        $(this).closest('div').find('.file-name').text('');
        toastr.error('Please select only image file (eg: .png, .jpeg, .jpg) and PDF file.', 'Error!');
        $(this).val('');
        return false;
    }
});
$(document).on('click', '.add_sample_image_div', function () {
    var div_id = $(this).parents('.sample_body').attr('data-value');
    var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
    if (total_id < ALLOW_FILE_COUNT) {
        var num = parseInt(div_id) + 1;
        var total = parseInt(total_id) + 1;
        var input_value = $('#sample_image_file_' + div_id).val();
        if (input_value != '') {
            var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row sample_body" data-value="' + num + '" id="sample_body_' + num + '">' + '<button class="mb-2 btn btn-outline-primary sample_image_file_button" id="sample_image_file_button_' + num + '" type="button" >Select File</button>' +
                    '<span class="file-name"></span>' +
                    '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                    '<div class="add_sample_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle add_sample_image_div" href="javascript:void(0)" id="add_sample_image_div_' + num + '">' +
                    '<i class="fa fa-plus"></i>' +
                    ' </a></div>' +
                    '</div>';
            $(this).parents('.sample_body').parents('.sample_div').append(html);
            $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
            var chtml = '<a class="remove_sample_image_div" href="javascript:void(0)" id="remove_sample_image_div_' + div_id + '">' +
                    '<i class="fa fa-close"></i>' +
                    ' </a>';
            $('.add_sample_image_div_' + div_id).html(chtml);
        }
    }
});
$(document).on('click', '.add_designed_sample_image_div', function () {
    var div_id = $(this).parents('.sample_body').attr('data-value');
    var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
    if (total_id < ALLOW_FILE_COUNT) {
        var num = parseInt(div_id) + 1;
        var total = parseInt(total_id) + 1;
        var input_value = $('#sample_image_file_' + div_id).val();
        if (input_value != '') {
            var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row sample_body" data-value="' + num + '" id="sample_body_' + num + '">' + '<button class="btn btn-outline-primary btn-circle mb-2 sample_image_file_button" id="sample_image_file_button_' + num + '" type="button">Select File</button>' +
                    '<span class="file-name"></span>' +
                    '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                    '<div class="add_designed_sample_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_designed_sample_image_div" href="javascript:void(0)" id="add_designed_sample_image_div_' + num + '">' +
                    '<i class="fa fa-plus"></i>' +
                    ' </a></div>' +
                    '<button type="submit" class="btn btn-primary button-next upload_files_btn" id="upload_files_btn_' + num + '">Upload</button>' +
                    '</div>';
            $(this).parents('.sample_div').append(html);
            $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
            var chtml = '<a class="remove_designed_sample_image_div ml-2" href="javascript:void(0)" id="remove_designed_sample_image_div_' + div_id + '">' +
                    '<i class="fa fa-close"></i>' +
                    ' </a>';
            $('#upload_files_btn_' + div_id).remove();
            $('.add_designed_sample_image_div_' + div_id).html(chtml);
            //$('#add_designed_sample_image_div_' + div_id).remove();
        }
    }
});
$(document).on('click', '.add_admin_designed_sample_image_div', function () {
    var div_id = $(this).parents('.sample_body').attr('data-value');
    var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
    console.log('total_id', total_id);
    console.log('total_id', total_id);
    if (total_id < ALLOW_FILE_COUNT) {
        var num = parseInt(div_id) + 1;
        var total = parseInt(total_id) + 1;
        var input_value = $('#sample_image_file_' + div_id).val();
        console.log('input_value', input_value);
        if (input_value != '') {
            var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row sample_body" data-value="' + num + '" id="sample_body_' + num + '">' + '<button class="btn btn-outline-primary btn-circle mb-2 sample_image_file_button" id="sample_image_file_button_' + num + '" type="button">Select File</button>' +
                    '<span class="file-name"></span>' +
                    '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                    '<div class="add_admin_designed_sample_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_sample_image_div" href="javascript:void(0)" id="add_admin_designed_sample_image_div_' + num + '">' +
                    '<i class="fa fa-plus"></i>' +
                    ' </a></div>' +
                    '</div>';
            $(this).parents('.sample_div').append(html);
            $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
            var chtml = '<a class="remove_designed_sample_image_div ml-2" href="javascript:void(0)" id="remove_designed_sample_image_div_' + div_id + '">' +
                    '<i class="fa fa-close"></i>' +
                    ' </a>';
            $('#upload_files_btn_' + div_id).remove();
            $('.add_admin_designed_sample_image_div_' + div_id).html(chtml);
            //$('#add_designed_sample_image_div_' + div_id).remove();
        }
    }
});

$(document).on('click', '.designer_file_button', function () {
    var div_id = $(this).parents('.designer_body').attr('data-value');
    $('#designer_file_' + div_id).trigger('click');
});
$(document).on('change', '.designer_file', function () {
    var btn = $(this);
    var div_id = $(this).parents('.designer_body').attr('data-value');
    var div = (div_id > 1) ? "(" + div_id + ")" : "";
    var file = this.files[0];
    var str = file.name;

    if (file.size > ZIP_MAX_FILE_SIZE * 1024 * 1024) {
        toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of ' + ZIP_MAX_FILE_SIZE + ' MB.', 'Error!');
        return false;
    }
    if (1 /* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
    } else {
        $(this).closest('div').find('.file-name').text('');
        toastr.error('Please select only image file (eg: .png, .jpeg, .jpg) and file.', 'Error!');
        $(this).val('');
        return false;
    }
});
$(document).on('click', '.add_designer_image_div', function () {
    var div_id = $(this).parents('.designer_body').attr('data-value');
    var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
    if (total_id < ALLOW_FILE_COUNT) {
        var num = parseInt(div_id) + 1;
        var total = parseInt(total_id) + 1;
        var input_value = $('#designer_file_' + div_id).val();
        if (input_value != '') {
            var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row designer_body" data-value="' + num + '" id="designer_body_' + num + '">' + '<button class="btn btn-outline-primary btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button">Select File</button>' +
                    '<span class="file-name"></span>' +
                    '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                    '<div class="add_designer_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_' + num + '">' +
                    '<i class="fa fa-plus"></i>' +
                    ' </a></div>' +
                    '</div>';
            $(this).parents('.designer_body').parents('.designer_div').append(html);
            $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
            var chtml = '<a class="remove_designer_image_div" href="javascript:void(0)" id="remove_designer_image_div_' + div_id + '">' +
                    '<i class="fa fa-close"></i>' +
                    ' </a>';
            $('.add_designer_image_div_' + div_id).html(chtml);
        }
    }
});
$(document).on('click', '.add_designed_designer_image_div', function () {
    var div_id = $(this).parents('.designer_body').attr('data-value');
    var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
    if (total_id < ALLOW_FILE_COUNT) {
        var num = parseInt(div_id) + 1;
        var total = parseInt(total_id) + 1;
        var input_value = $('#designer_file_' + div_id).val();
        if (input_value != '') {
            var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row designer_body" data-value="' + num + '" id="designer_body_' + num + '">' + '<button class="btn btn-outline-primary mb-2 btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button">Select File</button>' +
                    '<span class="file-name"></span>' +
                    '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                    '<div class="add_designed_designer_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_designed_designer_image_div" href="javascript:void(0)" id="add_designed_designer_image_div_' + num + '">' +
                    '<i class="fa fa-plus"></i>' +
                    ' </a></div>' +
                    '<button type="submit" class="btn btn-primary button-next upload_files_btn" id="upload_dfiles_btn_' + num + '">Upload </button>' +
                    '</div>';
            $(this).parents('.designer_body').parents('.designer_div').append(html);
            $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
            $('#upload_dfiles_btn_' + div_id).remove();
            var chtml = '<a class="remove_designed_designer_image_div ml-2" href="javascript:void(0)" id="remove_designed_designer_image_div_' + div_id + '">' +
                    '<i class="fa fa-close"></i>' +
                    ' </a>';
            $('.add_designed_designer_image_div_' + div_id).html(chtml);
            //$('#add_designed_designer_image_div_' + div_id).remove();
        }
    }
});
$(document).on('click', '.add_admin_designed_designer_image_div', function () {
    var div_id = $(this).parents('.designer_body').attr('data-value');
    var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
    if (total_id < ALLOW_FILE_COUNT) {
        var num = parseInt(div_id) + 1;
        var total = parseInt(total_id) + 1;
        var input_value = $('#designer_file_' + div_id).val();
        if (input_value != '') {
            var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row designer_body" data-value="' + num + '" id="designer_body_' + num + '">' + '<button class="btn btn-outline-primary mb-2 btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button">Select File</button>' +
                    '<span class="file-name"></span>' +
                    '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                    '<div class="add_admin_designed_designer_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_designer_image_div" href="javascript:void(0)" id="add_admin_designed_designer_image_div_' + num + '">' +
                    '<i class="fa fa-plus"></i>' +
                    ' </a></div>' +
                    '</div>';
            $(this).parents('.designer_body').parents('.designer_div').append(html);
            $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
            $('#upload_dfiles_btn_' + div_id).remove();
            var chtml = '<a class="remove_designed_designer_image_div ml-2" href="javascript:void(0)" id="remove_designed_designer_image_div_' + div_id + '">' +
                    '<i class="fa fa-close"></i>' +
                    ' </a>';
            $('.add_admin_designed_designer_image_div_' + div_id).html(chtml);
            //$('#add_designed_designer_image_div_' + div_id).remove();
        }
    }
});

</script>
@stop
