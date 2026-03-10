@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{color:red;}
    .hide{display: none !important;}
    .edit_price_input,.edit_sewout_price_input {min-width: 30%;width: 30%;margin-right: 10px;}
    a.disabled {
        pointer-events: none;
        cursor: default;
    }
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
        <div class="toggle-switch">
            <a class="btn btn-primary" href="{{ ADMIN_URL }}price/add">
                <span class="">Add Price Setting</span>
            </a>
        </div>
    </div>
    <div class="row layout-top-spacing" id="cancel-row">

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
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
                    <table class="table table-striped table-hover table-bordered display responsive nowrap" id="datatable_ajax">
                        <thead>                
                            <tr role="row" class="heading">
                                <th class="no-sort">
                                    #
                                </th>
                                <th>
                                    Application
                                </th>
                                <th>
                                    Design Type
                                </th>
                                <th class="type">
                                    Sequence No.
                                </th>
                                <th class="no-sort">
                                    Price
                                </th>
                                <th class="no-sort">
                                    Image
                                </th>
                                <th>
                                    Status
                                </th>                                   
                                <th class="actions no-sort">
                                    Actions
                                </th>
                            </tr>
                            <tr role="row" class="filter hide">
                                    <!--<td rowspan="1" colspan="1"></td> -->
                                <td rowspan="1" colspan="2">
                                    <div class="filter-selectpicker">
                                        <select class="form-filter selectpicker" id="i_application_id" name="i_application_id">
                                            <option value="">Select</option>
                                            @foreach($mixApplication as $key => $value)
                                            <option value="{{ $value['value'] }}" >{{ $value['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </td>
                                <td rowspan="1" colspan="1">
                                    <div class="filter-selectpicker">
                                        <select class="form-filter selectpicker" id="e_design_type" name="e_design_type">
                                            <option value="">Select</option>
                                            <option value="Simple">Simple</option>
                                            <option value="Complex">Complex</option>
                                        </select>
                                    </div>
                                </td>
                                <td rowspan="1" colspan="1">
                                    <input type="text" name="sequence_no" class="form-control form-filter"/>
                                </td>
                                <td rowspan="1" colspan="1">

                                </td>

                                <td rowspan="1" colspan="1">

                                </td>
                                <td rowspan="1" colspan="1">
                                    <div class="filter-selectpicker">
                                        <select class="form-filter selectpicker" id="e_status" name="e_status">
                                            <option value="">Select</option>
                                            <option value="1">{{ ACTIVE_STATUS }}</option>
                                            <option value="0">{{ INACTIVE_STATUS }}</option>
                                        </select>
                                    </div>
                                </td>

                                <td rowspan="1" class="actions" colspan="1">
                                    <div class="margin-bottom-5">
                                        <button class="btn btn-sm btn-outline-primary filter-submit"><i class="fa fa-search"></i> Search</button>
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
    <script>
        $(document).ready(function () {
            var url = ADMIN_URL + 'price/list-ajax';
            TableAjax.init(url);
        });
        $(document).on('change', '#price_setting_status', function () {
            var status = '';
            if ($(this).prop('checked')) {
                status = 1;
            } else {
                status = 0;
            }
            var id = $(this).attr('data-id');
            var url = '{{ ADMIN_URL }}price/edit-status/' + id;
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

        $(document).on('click', '.td_price', function () {
            var price = $(this).attr('data-price');
            var level = $(this).attr('data-level');
            var turnaround = $(this).attr('data-turnaround');
            var row = $(this).attr('data-row');
            var id = $(this).attr('data-id');
            $(this).addClass('hide');
            $(this).next('.td_price_input').append('<input type="number" class="edit_price_input" id="edit_price_input_' + row + '_' + level + '_' + turnaround + '" value="' + price + '" data-price="' + price + '"  min="0"/><a class="edit_price" id="edit_price_' + row + '_' + level + '_' + turnaround + '" href="javascript:void(0)" data-id="' + id + '" title="Save"><i class="fa fa-edit"></i></a>');
        });

        $(document).on('click', '.edit_price', function () {
            var $this = $(this);
            $this.addClass('disabled');
            $this.html('<i class="fa fa-spinner" aria-hidden="true"></i>');

            var id = $(this).attr('id');
            var price_id = $(this).attr('data-id');
            var data = id.split('_');
            var row = data[2];
            var level = data[3];
            var turnaround = data[4];
            var price = $('#edit_price_input_' + row + '_' + level + '_' + turnaround).val();
            var old_price = $('#edit_price_input_' + row + '_' + level + '_' + turnaround).attr('data-price');
            var url = '{{ ADMIN_URL }}price/edit-price/' + price_id;
            var token = '<?php echo csrf_token() ?>';
            $.ajax({
                type: 'POST',
                url: url,
                data: {_token: token, level: level, turnaround: turnaround, price: price},
                success: function (data) {
                    if (data == "TRUE") {
                        $('#price_success').show();
                        $('#status_error').hide();
                        $this.parent('.td_price_input').prev('.td_price').removeClass('hide');
                        $this.parent('.td_price_input').prev('.td_price').html('<strong>$' + price + '</strong>');
                        $this.parent('.td_price_input').prev('.td_price').attr('data-price', price);
                        $this.parent('.td_price_input').html('');
                        setTimeout(function () {
                            $("#price_success").fadeOut(2000);
                        }, 4000);
                    } else {
                        $('#price_success').hide();
                        $('#status_error').show();
                        $this.parent('.td_price_input').prev('.td_price').removeClass('hide');
                        $this.parent('.td_price_input').prev('.td_price').html('<strong>$' + old_price + '</strong>');
                        $this.parent('.td_price_input').prev('.td_price').attr('data-price', old_price);
                        $this.parent('.td_price_input').html('');
                        setTimeout(function () {
                            $("#price_success").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        });

//        $(document).on('click', '.td_sewout_price', function () {
//            var price = $(this).attr('data-price');
//            var level = $(this).attr('data-level');
//            var sewoutp = $(this).attr('data-sewoutp');
//            var id = $(this).attr('data-id');
//            $(this).addClass('hide');
//            $(this).next('.td_sewout_price_input').append('<input type="number" class="edit_sewout_price_input" id="edit_sewout_price_input_' + sewoutp + '_' + level + '" value="' + price + '" data-price="' + price + '"/><a class="edit_sewout_price" id="edit_sewout_price_' + sewoutp + '_' + level + '" href="javascript:void(0)" data-id="' + id + '" title="Save"><i class="fa fa-edit"></i></a>');
//        });
//
//        $(document).on('click', '.edit_sewout_price', function () {
//            var $this = $(this);
//            $this.addClass('disabled');
//            $this.html('<i class="fa fa-spinner" aria-hidden="true"></i>');
//
//            var id = $(this).attr('id');
//            var sewout_id = $(this).attr('data-id');
//            var data = id.split('_');
//            var sewoutp = data[3];
//            var level = data[4];
//            var price = $('#edit_sewout_price_input_' + sewoutp + '_' + level).val();
//            var old_price = $('#edit_sewout_price_input_' + sewoutp + '_' + level).attr('data-price');
//            var url = '{{ ADMIN_URL }}price/edit-sewout-price/' + sewout_id;
//            var token = '<?php echo csrf_token() ?>';
//            $.ajax({
//                type: 'POST',
//                url: url,
//                data: {_token: token, level: level, price: price},
//                success: function (data) {
//                    if (data == "TRUE") {
//                        $('#price_success').show();
//                        $('#status_error').hide();
//                        console.log($this.parent('.td_sewout_price_input').prev('.td_sewout_price'));
//                        $this.parent('.td_sewout_price_input').prev('.td_sewout_price').removeClass('hide');
//                        $this.parent('.td_sewout_price_input').prev('.td_sewout_price').html('<strong>$' + price + '</strong>');
//                        $this.parent('.td_sewout_price_input').prev('.td_sewout_price').attr('data-price', price);
//                        $this.parent('.td_sewout_price_input').html('');
//                        setTimeout(function () {
//                            $("#price_success").fadeOut(2000);
//                        }, 4000);
//                    } else {
//                        $('#price_success').hide();
//                        $('#status_error').show();
//                        $this.parent('.td_sewout_price_input').prev('.td_sewout_price').removeClass('hide');
//                        $this.parent('.td_sewout_price_input').prev('.td_sewout_price').html('<strong>$' + old_price + '</strong>');
//                        $this.parent('.td_sewout_price_input').prev('.td_sewout_price').attr('data-price', old_price);
//                        $this.parent('.td_sewout_price_input').html('');
//                        setTimeout(function () {
//                            $("#price_success").fadeOut(2000);
//                        }, 4000);
//                    }
//                }
//            });
//        });
    </script>

    <script>
        $(document).ready(function () {
            var alreadyAddedApplications = '{{ json_encode($alreadyAddedApplications) }}';
            alreadyAddedApplications = alreadyAddedApplications.replace(/&quot;/g, '"');
            var alreadyAddedApplications = JSON.parse(alreadyAddedApplications);

            var vectorAlreadyAddedApplications = '{{ json_encode($vectorAlreadyAddedApplications) }}';
            vectorAlreadyAddedApplications = vectorAlreadyAddedApplications.replace(/&quot;/g, '"');
            var vectorAlreadyAddedApplications = JSON.parse(vectorAlreadyAddedApplications);

            var applications = '{!! json_encode($applications) !!}';
            applications = JSON.parse(applications);

            $(document).on('click', '#image_upload_btn', function () {
                $('#v_image').trigger('click');
            });
            $(document).on('click', '#image_upload_btn_edit', function () {
                $('#v_image_edit').trigger('click');
            });

            $(document).on('change', '#v_image,#v_image_edit', function () {
                var file = this.files[0];

                if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                    $(this).closest('div').find('.help-block-error').remove();
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        if ($("#add-form").is(":visible")) {
                            $('#add-form #image_preview').attr('src', e.target.result).removeClass('hide');
                        } else {
                            $('#edit-form #image_preview').attr('src', e.target.result).removeClass('hide');
                        }
                    }
                    reader.readAsDataURL(file);

                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    $('#image_preview').attr('src', '').addClass('hide');
                    $('#v_image').val('');
                    return false;
                }
            });

            $('.form-group #i_application_id').change(function () {
                let value = $(this).val();
                $('.form-group #i_application_id').parent('div').removeAttr("style");
                if (alreadyAddedApplications[value] !== undefined) {
                    $(".form-group #e_design_type").val('');

                    if ($.inArray('Complex', alreadyAddedApplications[value]) !== -1 && $.inArray('Simple', alreadyAddedApplications[value]) !== -1) {
                        $(".form-group #e_design_type option[value=Complex]").hide();
                        $(".form-group #e_design_type option[value=Simple]").hide();
                        $('.form-group #i_application_id').after('<span id="i_application_id_error" class="help-block help-block-error">This application already added price for both designs.</span>');
                        $('.form-group #i_application_id').parent('div').attr('style', 'margin-bottom: 3rem !important');
                    } else if ($.inArray('Complex', alreadyAddedApplications[value]) !== -1) {
                        $(".form-group #e_design_type option[value=Complex]").hide();
                    } else if ($.inArray('Simple', alreadyAddedApplications[value]) !== -1) {
                        $(".form-group #e_design_type option[value=Simple]").hide();
                    }
                } else {
                    $(".form-group #e_design_type option[value=Complex]").show();
                    $(".form-group #e_design_type option[value=Simple]").show();
                }
            });


            $('#e_price_type').change(function () {
                var value = $(this).val();
                var application_option = '<option value="">--Select--</option>';

                if (value == 'Vector Art Pricing') {
                    //$('.form-group #e_design_type').removeClass('required');
                    $('.design-type-div').hide();
                    $('.form-group #sewout_price').removeClass('required');
                    $('.form-group #e_design_type').removeClass('required');
                    $.each(applications.vectorArt, function (val, label) {
                        if (vectorAlreadyAddedApplications[val] === undefined) {
                            application_option += '<option value="' + val + '">' + label + '</option>';
                        }
                    });
                } else {
                    $('.design-type-div').show();
                    $('.form-group #sewout_price').addClass('required');
                    $('.form-group #e_design_type').addClass('required');
                    //$('.form-group #e_design_type').addClass('required');
                    $.each(applications.embroidery, function (val, label) {
                        application_option += '<option value="' + val + '">' + label + '</option>';
                    });
                }
                $('.form-group #i_application_id').html(application_option);
                $('.form-group #i_application_id').selectpicker('val', application_option);
                $('.selectpicker').selectpicker('refresh');


            });


        });
    </script>
    @stop