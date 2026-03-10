@extends('admin.layouts.default')
@section('content')
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-edit"></i> {{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\PriceController@anyEdit', ['id'=> $id] )}}" enctype="multipart/form-data">

                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Pricing Type: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon selectpicker" id="e_price_type" name="e_price_type" placeholder="Pricing Type" disabled="disabled">
                                                <option value="" >--Select--</option>
                                                <option value="Embroidery Pricing" {{ $record->e_price_type == 'Embroidery Pricing' ? 'selected=""' : '' }}>Embroidery Pricing</option>
                                                <option value="Vector Art Pricing" {{ $record->e_price_type == 'Vector Art Pricing' ? 'selected=""' : '' }}>Vector Art Pricing</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Application: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon selectpicker" id="i_application_id" name="i_application_id" placeholder="Application" disabled="disabled">
                                                <option value="" >--Select--</option>
                                                @if($record->e_price_type == 'Embroidery Pricing')
                                                @foreach($applications['embroidery'] as $key => $value)
                                                <option value="{{ $key }}" {{  $key == $record->i_application_id ? 'selected=""' : '' }}>{{ $value }}</option>
                                                @endforeach
                                                @else 
                                                @foreach($applications['vectorArt'] as $key => $value)
                                                <option value="{{ $key }}" {{  $key == $record->i_application_id ? 'selected=""' : '' }}>{{ $value }}</option>
                                                @endforeach
                                                @endif

                                            </select>
                                        </div>
                                    </div>

                                    @if($record->e_price_type == 'Embroidery Pricing')
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Design Type: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon selectpicker" id="e_design_type" name="e_design_type" placeholder="design type"  disabled="disabled">
                                                <option value="" >--Select--</option>
                                                <option value="Simple" {{ 'Simple' == $record->e_design_type ? 'selected=""' : '' }}>Simple</option>
                                                <option value="Complex" {{  'Complex' == $record->e_design_type ? 'selected=""' : '' }}>Complex</option>
                                            </select>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="form-group design-wise-price">
                                        <label class="control-label col-md-2">
                                            Price:
                                            <span class="redLabel"> * </span>
                                        </label>
                                        <div class="col-md-10">
                                            <?php $price = @json_decode($record->v_price, true); ?>
                                            @foreach($turnaround as $key => $val)
                                            <div class="price-row form-group ml0">
                                                <label class="control-label col-md-2 text-left pr0 pl0">{{ $val }}:</label>
                                                <div class="col-md-3 pr0 pl0">
                                                    <input type="text" class="form-control number required" name="d_price[{{ $key }}]" placeholder="Price" id="d_price" maxlength="10" value="{{ $price[$key] }}"/>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="form-group design-type-div">
                                        <label class="control-label col-md-2">
                                            SewOut Price: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control number required" name="sewout_price" placeholder="SewOut Price" id="sewout_price" maxlength="10"/>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Image:
                                        </label>
                                        <div class="col-md-9">
                                            <button class="btn btn-default" type="button" id="image_upload_btn">Select Image</button>
                                            <input name="v_image" id="v_image" type="file" class="hide"  />
                                            <img src="{{ $record->v_image !== null && Storage::disk('s3')->exists(PRICE_IMG_PATH.'/'.$record->v_image) ? S3_URL.PRICE_IMG_PATH.'/'.$record->v_image : ''}}" id="image_preview" class="{{ $record->v_image !== null && Storage::disk('s3')->exists(PRICE_IMG_PATH.'/'.$record->v_image) ? '' : 'hide'}}" style="display: block; width: 200px; margin-top: 10px;">

                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Pricing Type: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon" id="e_price_type" name="e_price_type" placeholder="Pricing Type">
                                                <option value="" >--Select--</option>
                                                <option value="Embroidery Pricing" {{ $record->e_price_type == 'Embroidery Pricing' ? 'selected=""' : '' }}>Embroidery Pricing</option>
                                                <option value="Vector Art Pricing" {{ $record->e_price_type == 'Vector Art Pricing' ? 'selected=""' : '' }}>Vector Art Pricing</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Status:
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon" id="e_status" name="e_status" placeholder="Status">
                                                <option value="1" {{ $record->e_design_type == '1' ? 'selected=""' : '' }}>{{ACTIVE_STATUS}}</option>
                                                <option value="0" {{ $record->e_design_type == '0' ? 'selected=""' : '' }}>{{INACTIVE_STATUS}}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-9">
                                    <button type="submit" class="btn blue-madison button-next">Save  <i class="fa fa-check-square-o "></i></button>
                                    <a href="{{ ADMIN_URL }}price" class=" btn btn-outline-danger button-previous">Cancel </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#image_upload_btn').click(function () {
            $('#v_image').trigger('click');
        });


        $('#v_image').change(function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#image_preview').attr('src', e.target.result).removeClass('hide');
                }
                reader.readAsDataURL(file);

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $('#image_preview').attr('src', '').addClass('hide');
                $('#v_image').val('');
                return false;
            }
        });

    });
</script>

@stop