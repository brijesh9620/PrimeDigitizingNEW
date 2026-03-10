@extends(ADMIN_LAYOUT)
@section('content')

<?php

use Hashids\Hashids;

$hashids = new Hashids();
?>

<div class="layout-px-spacing">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}price">Price Setting </a></li>
                <li class="breadcrumb-item active"  aria-current="page">{{$title}}</li>
            </ol>
        </nav>
    </div>

    <div class="row layout-top-spacing" id="place-order-page">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing placeorder-bg">
            <div class="bio layout-spacing">
                <div class="widget-content widget-content-area br-6">
                    <div class="row">

                        <div class="col-lg-6 offset-lg-3">
                            <div class="row">
                                <div class="col-lg-10 mx-auto underline-content">
                                    <h3 class="">Manage {{$title}}</h3>
                                    <div class="add-form" id="add-form">
                                        <form role="form" method="post" class="form-horizontal" id="frmAdd_new" name="frmAdd" action="{{isset($record->id)?action('Admin\PriceController@anyEdit', ['id'=> $hashids->encode($record->id)]):action('Admin\PriceController@anyAdd')}}" enctype="multipart/form-data">
                                            <input type="hidden" name="for" value="Price setting" id="request_for">
                                            <input type="hidden" name="redirect_url" value="{{ADMIN_URL}}price" id="redirect_url">
                                            <div class="form-group">
                                                <label>
                                                    Pricing Type <span class="text-danger"> *</span>
                                                </label>
                                                <select class="form-control form-control-sm input-icon selectpicker required" id="e_price_type" name="e_price_type" placeholder="Pricing Type" {{isset($record->id) ? 'disabled="disabled"' : ''}}>
                                                    <option value="" >--Select--</option>
                                                    <option value="Embroidery Pricing" {{ (isset($record->e_price_type) && $record->e_price_type == 'Embroidery Pricing') ? 'selected=""' : '' }}>Embroidery Pricing</option>
                                                    <option value="Vector Art Pricing" {{ (isset($record->e_price_type) && $record->e_price_type == 'Vector Art Pricing') ? 'selected=""' : '' }}>Vector Art Pricing</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>
                                                    Application <span class="text-danger"> *</span>
                                                </label>
                                                <select class="form-control form-control-sm input-icon required selectpicker" id="i_application_id" name="i_application_id" placeholder="Application" {{isset($record->id) ? 'disabled="disabled"' : ''}}>
                                                    <option value="" >--Select--</option>
                                                    @if(isset($record->e_price_type) && $record->e_price_type == 'Embroidery Pricing')
                                                    @foreach($applications['embroidery'] as $key => $value)
                                                    <option value="{{ $key }}" {{  $key == $record->i_application_id ? 'selected=""' : '' }}>{{ $value }}</option>
                                                    @endforeach
                                                    @elseif(isset($record->e_price_type) && $record->e_price_type == 'Vector Art Pricing')
                                                    @foreach($applications['vectorArt'] as $key => $value)
                                                    <option value="{{ $key }}" {{ (isset($record->e_price_type))? ($key == $record->i_application_id ? 'selected=""' : '' ):''}}>{{ $value }}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="form-group design-type-div">
                                                <label>
                                                    Design Type <span class="text-danger"> *</span>
                                                </label>
                                                <select class="form-control form-control-sm input-icon selectpicker required" id="e_design_type" name="e_design_type" placeholder="design type" {{isset($record->id) ? 'disabled="disabled"' : ''}}>
                                                    <option value="" >--Select--</option>
                                                    <option value="Simple" {{(isset($record->e_design_type) && 'Simple' == $record->e_design_type) ? 'selected=""' : '' }}>Simple</option>
                                                    <option value="Complex" {{ (isset($record->e_design_type) && 'Complex' == $record->e_design_type) ? 'selected=""' : '' }}>Complex</option>
                                                </select>
                                            </div>
                                            <div class="form-group sequence_div user-type-dropdown" id="sequence_div">
                                                <label for="type">Sequence No. <span class="text-danger"> *</span></label>
                                                <select class="form-control form-control-sm required selectpicker" id="sequence_no" name="sequence_no"  placeholder="Type">
                                                    <option value="">Select</option>
                                                    @if($application_count > 0)
                                                    @for ($i = 0; $i < $application_count; $i++)
                                                    <option value="{{$i + 1 }}" {{(isset($record->sequence_no) && ($i + 1)== $record->sequence_no) ?'selected="selected"' :''}}>{{$i + 1 }}</option>
                                                    @endfor
                                                    @endif
                                                    <option value="{{$application_count + 1 }}">{{$application_count + 1 }}</option>
                                                </select>
                                                @if ($errors->has('sequence_no'))
                                                <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                                                @endif  
                                            </div>
                                            <div class="form-group">
                                                <label>
                                                    Image (250x230)
                                                </label>
                                                <div class="form-group">
                                                    <button class="btn btn-outline-primary" type="button" id="image_upload_btn">Select Image</button>
                                                    <input name="v_image" id="v_image" type="file" class="hide {{ (isset($record->v_image) && $record->v_image !== null && Storage::disk('s3')->exists(PRICE_IMG_PATH.'/'.$record->v_image)) ? '' : 'required'}}"  /><br>
                                                    <img src="{{ (isset($record->v_image) && $record->v_image !== null && Storage::disk('s3')->exists(PRICE_IMG_PATH.'/'.$record->v_image)) ?  \App\Http\Controllers\AuthenticateController::getURI($record->v_image, 'price') : ''}}" id="image_preview" class="{{ (isset($record->v_image) && $record->v_image !== null && Storage::disk('s3')->exists(PRICE_IMG_PATH.'/'.$record->v_image)) ? '' : 'hide'}}" style="display: block; width: 200px; margin-top: 10px;">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>
                                                    Status
                                                </label>
                                                <div class="form-group">
                                                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                        <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" checked="checked">
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="form-group design-wise-price">
                                                <label>
                                                    Price
                                                    <span class="text-danger"> * </span>
                                                </label>
                                                <div class="row">
                                                    <?php
                                                    $price = array();
                                                    if (isset($record->v_price)) {
                                                        $price = @json_decode($record->v_price, true);
                                                    }
//                                                    $sewout = array();
//                                                    if (isset($record->sewout_price)) {
//                                                        $sewout = @json_decode($record->sewout_price, true);
//                                                    }
                                                    ?>
                                                    @foreach($customer_levels as $levelkey => $level)
                                                    <?php
                                                    $span = 'col-4';
                                                    if (count($customer_levels) > 3) {
                                                        $span = 'col-4';
                                                    } else {
                                                        $span = 'col-' . (12 / count($customer_levels));
                                                    }
                                                    ?>
                                                    <div class="{{$span}}">
                                                        <h3>{{ $level }}</h3>
                                                        @foreach($turnaround as $key => $val)
                                                        <div class="price-row form-group">
                                                            <label>{{ $val }}</label>
                                                            <?php $price_val = (!empty($price) && isset($price[$hashids->decode($levelkey)[0]][$key])) ? $price[$hashids->decode($levelkey)[0]][$key] : 0; ?>
                                                            <input type="text" class="form-control form-control-sm number required" name="d_price[{{$hashids->decode($levelkey)[0]}}][{{ $key }}]" placeholder="Price" id="d_price" maxlength="10" value="{{(!empty($price_val))? $price_val :0}}"/>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary mt-3 price_submit_button"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</i></button>
                                            <a href="{{ ADMIN_URL }}price" class="btn btn-outline-danger mt-3" id="">Cancel</a>
                                        </form>
                                    </div>
                                    <div class="edit-form" id="edit-form"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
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


        $('.form-group #i_application_id').on('change', function () {
            let value = $(this).val();
            $('.form-group #i_application_id').parent('div').removeAttr("style");
            var customer_level_id = $(document).find('#customer_level_id option:selected').val();
            if (alreadyAddedApplications[value] !== undefined) {
                $(".form-group #e_design_type").val('');
                if ($.inArray('Complex', alreadyAddedApplications[value]) !== -1 && $.inArray('Simple', alreadyAddedApplications[value]) !== -1) {
                    $(".form-group #e_design_type option[value=Complex]").hide();
                    $(".form-group #e_design_type option[value=Simple]").hide();
                    $('.form-group #i_application_id').after('<span id="i_application_id_error" class="help-block help-block-error">This application already added price for both designs.</span>');
                    $('.form-group #i_application_id').parent('div').attr('style', 'margin-bottom: 3rem !important');
                } else if ($.inArray('Complex', alreadyAddedApplications[value]) !== -1) {
                    $("#e_design_type option[value=Complex]").hide();
                } else if ($.inArray('Simple', alreadyAddedApplications[value]) !== -1) {
                    $("#e_design_type option[value=Simple]").hide();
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
                    if (vectorAlreadyAddedApplications[val] !== undefined) {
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


        $('.price_submit_button').click(function (e) {
            if (!$('.form-group #i_application_id').is(':disabled')) {
                let value = $('.form-group #i_application_id').val();
                var customer_level_id = $(document).find('#customer_level_id option:selected').val();
                if (alreadyAddedApplications[value] !== undefined) {
                    if ($.inArray('Complex', alreadyAddedApplications[value]) !== -1 && $.inArray('Simple', alreadyAddedApplications[value]) !== -1) {
                        $('html, body').animate({
                            scrollTop: $('.form-group #i_application_id').first().offset().top - 200
                        }, 1000);
                        return false;
                    }
                }
            }
            // if ($(document).find("#i_application_id_error").length > 0) {
            //     toastr.error('Price settings are already exists', 'Error!');
            //     return false;
            // }
//            $(document).find("#frmAdd_new").submit();
            // return true;

        });
    });
</script>
@stop