@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{color:red;}
    .hide{display: none !important;}
</style>
<div class="layout-px-spacing table-order-pagi-half">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>Price</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">Settings - {{ $title }}</li>
            </ol>
        </nav>
        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
        <a class="btn btn-primary" href="{{ ADMIN_URL }}design/add" > Add Design</a>
        @endif
    </div>
    <div class="row layout-top-spacing" id="cancel-row">

        <div class="{{auth()->guard('admin')->user()->e_user_type == 'Admin'? 'col-xl-12 col-lg-12 col-md-12 col-sm-12' : 'col-xl-12 col-lg-12 col-md-12 col-sm-12'}} layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h4>{{$title}} List</h4>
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

                <div class="table-responsive mb-4">
                    <input type="hidden" name="for" value="Design" id="request_for">
                    <table class="table table-striped table-hover table-bordered display responsive nowrap" id="datatable_ajax">
                        <thead>                
                            <tr role="row" class="heading">
                                <th class="no-sort">
                                    #
                                </th>
                                <th>
                                    SKU
                                </th>
                                <th>
                                    Name
                                </th>
                                <th class="no-sort">
                                    Image
                                </th>
                                <th class="no-sort">
                                    Price
                                </th>
                                <th class="no-sort">
                                    Discounted price
                                </th>
                                <th>
                                    Design Type
                                </th>
                                <th>
                                    Status
                                </th>                                   
                                <th class="actions no-sort">
                                    Actions
                                </th>
                            </tr> 
                            <tr role="row" class="filter hide">
                                <td rowspan="1" colspan="2">
                                    <input type="text" name="design_sku" class="form-control form-filter"/>
                                </td>
                                <td rowspan="1" colspan="1">
                                    <input type="text" name="design_name" class="form-control form-filter"/>
                                </td>
                                <td rowspan="1" colspan="1"></td>
                                <td rowspan="1" colspan="1">
                                    <input type="text" name="price" class="form-control form-filter"/>
                                </td>
                                <td rowspan="1" colspan="1">
                                    <input type="text" name="discount_price" class="form-control form-filter"/>
                                </td>
                                <td class="type" rowspan="1" colspan="1">
                                    <div class="filter-selectpicker">
                                        <select class="form-filter selectpicker" id="design_type" name="design_type"  placeholder="Type" style="padding: 8px 30px 5px 14px;margin-top: 5px;">
                                            <option value="">Select</option>
                                            <option value="Embroidery">Embroidery</option>
                                            <option value="Vector Art">Vector Art</option>
                                        </select>
                                    </div>
                                </td>
                                <td class="status" rowspan="1" colspan="1">
                                    <div class="filter-selectpicker">
                                        <select class="form-filter selectpicker" id="is_active" name="is_active">
                                            <option value="">Select</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </td>
                                <td rowspan="1" class="actions" colspan="1">
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-outline-primary filter-submit "><i class="fa fa-search"></i> Search</button>
                                        <button class="btn btn-sm btn-outline-primary filter-cancel"><i class="fa fa-times"></i> Reset</button>
                                    </div>
                                </td>
                            </tr>                             
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@include('admin.elements.modal')
<script>
    $(document).ready(function () {
        var id = '<?php echo (isset($id)) ? $id : '' ?>';
        if (id != '')
            var url = ADMIN_URL + 'design/list-ajax?k=' + id;
        else
            var url = ADMIN_URL + 'design/list-ajax';
        TableAjax.init(url);
    });
    $(document).on('change', '#design_setting_status', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}design/edit-status/' + id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, e_status: status},
            success: function (data) {
                if ($.trim(data) == "TRUE") {
                    $('#status_success').show();
                    $('#status_error').hide();
                    setTimeout(function () {
                        $("#status_success").fadeOut(2000);
                    }, 4000);
                } else {
                    $('#status_success').hide();
                    $('#status_error').show();
                    setTimeout(function () {
                        $("#status_error").fadeOut(2000);
                    }, 4000);
                }
            }
        });
    });

    $(document).on('change', 'input[name="is_free"]', function () {
        var value = $(this).val();

        if (value == 0) {
            $('.design-wise-price').removeClass('hide');
            $('#design_price').addClass('required');
        } else {
            $('.design-wise-price').addClass('hide');
            $('#design_price').removeClass('required');
        }
    });



    $(document).on('click', '.edit-price', function () {
        // var value = $(this).val();
        var id = $(this).data('id');
        var price_value = $('#price-' + id).data('value');
        $('#price-input-' + id).val(price_value);
        $('#price-input-' + id).removeClass('hide');
        $('#change-price-button-' + id).removeClass('hide');
        $('#price-' + id).addClass('hide');
        $('#edit-price-' + id).addClass('hide');

        // console.log("called");
    });

    $(document).on('click', '.delete-discount-price', function () {
        // var value = $(this).val();
        var id = $(this).data('id');
        var price_value = $('#price-' + id).data('value');
        var price_value = $('#discount-price-' + id).data('value');
        $.ajax({
            type: "post",
            url: ADMIN_URL + "design/remove-design-discount-price",
            data: {'id': id, 'price_value': price_value},
            success: function (response) {
                if (response == "FALSE") {
                    toastr.error('Please try again later', 'Error!');
                } else {
                    toastr.success('Price changed.', 'Success!');
                    $('#discount-price-' + id).data('value', '00.00');
                    $('#discount-price-input-' + id).addClass('hide');
                    $('#change-discount-price-button-' + id).addClass('hide');
                    $('#discount-price-' + id).html('');
                    $('#discount-price-' + id).removeClass('hide');
                    $('#edit-discount-price-' + id).removeClass('hide');
                    $('#delete-discount-price-' + id).addClass('hide');
                    // $('#edit-discount-price-' + id).removeClass('hide');
                }
//                console.log(response);
            }
        });
        // $('#price-input-' + id).val(price_value);
        // $('#price-input-' + id).removeClass('hide');
        // $('#change-price-button-' + id).removeClass('hide');
        // $('#price-' + id).addClass('hide');
        // $('#edit-price-' + id).addClass('hide');
    });

    $(document).on('click', '.edit-discount-price', function () {
        // var value = $(this).val();
        var id = $(this).data('id');
        var price_value = $('#discount-price-' + id).data('value');
        $('#discount-price-input-' + id).val(price_value);
        $('#discount-price-input-' + id).removeClass('hide');
        $('#change-discount-price-button-' + id).removeClass('hide');
        $('#discount-price-' + id).addClass('hide');
        $('#edit-discount-price-' + id).addClass('hide');
        $('#delete-discount-price-' + id).removeClass('hide');
        // console.log("called");
    });

    $(document).ready(function () {
        $(document).on('click', '.change-discount-price-button', function () {
            // var value = $(this).val();
            // e.preventDefault();
            var id = $(this).data('id');
            var price_value = $('#discount-price-input-' + id).val();
            $.ajax({
                type: "post",
                url: ADMIN_URL + "design/change-design-discount-price",
                data: {'id': id, 'price_value': price_value},
                success: function (response) {
                    if ($.trim(response) == "FALSE") {
                        toastr.error('Please try again later', 'Error!');
                    } else {
                        toastr.success('Price changed.', 'Success!');
                        $('#discount-price-' + id).data('value', price_value);
                        $('#discount-price-input-' + id).addClass('hide');
                        $('#change-discount-price-button-' + id).addClass('hide');
                        $('#discount-price-' + id).html('$' + price_value);
                        $('#discount-price-' + id).removeClass('hide');
                        $('#edit-discount-price-' + id).removeClass('hide');
                    }
//                console.log(response);
                }
            });
            // console.log(price_value);
        });

        $(document).on('click', '.change-price-button', function () {
            // var value = $(this).val();
            // e.preventDefault();
            var id = $(this).data('id');
            var price_value = $('#price-input-' + id).val();
            $.ajax({
                type: "post",
                url: ADMIN_URL + "design/change-design-price",
                data: {'id': id, 'price_value': price_value},
                success: function (response) {
                    if ($.trim(response) == "FALSE") {
                        toastr.error('Please try again later', 'Error!');
                    } else {
                        toastr.success('Price changed.', 'Success!');
                        $('#price-' + id).data('value', price_value);
                        $('#price-input-' + id).addClass('hide');
                        $('#change-price-button-' + id).addClass('hide');
                        $('#price-' + id).html('$' + price_value);
                        $('#price-' + id).removeClass('hide');
                        $('#edit-price-' + id).removeClass('hide');
                    }
//                console.log(response);
                }
            });
            // console.log(price_value);
        });
    });
</script>
@stop