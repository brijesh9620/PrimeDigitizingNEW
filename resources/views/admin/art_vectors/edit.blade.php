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
                <form role="form" method="post" class="form-horizontal" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\ArtVectorsController@anyEdit', array('id'=> $id) )}}" enctype="multipart/form-data">

                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Vector Image: <span class="redLabel"> * </span>
                                        </label>
                                        <div class="col-md-9">
                                            <button class="btn btn-default" type="button" id="vector_file_input_trriger">Select Image</button>
                                            <input name="v_vector_img" id="v_vector_img" type="file" class="hide"  />
                                            <img src="{{ $record->v_vector_img !== null && Storage::disk('s3')->exists(VECTOR_IMAGE_FILES_PATH.'/'.str_replace('vector_image_files/', '', $record->v_vector_img)) ? S3_URL.VECTOR_IMAGE_FILES_PATH.'/'.str_replace('vector_image_files/', '', $record->v_vector_img) : ''}}" id="banner_img_preview" class="{{ $record->v_vector_img !== null && Storage::disk('s3')->exists(VECTOR_IMAGE_FILES_PATH.'/'.str_replace('vector_image_files/', '', $record->v_vector_img)) ? '' : 'hide'}}" style="display: block; width: 200px; margin-top: 10px;">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Image Type:
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon" id="e_image_type" name="e_image_type">
                                                <option value="embroidery" {{$record->e_image_type == 'embroidery' ? 'selected' : ''}}>Embroidery</option>
                                                <option value="vector" {{$record->e_image_type == 'vector' ? 'selected' : ''}}>Vector</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Status:
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon" id="v_status" name="v_status">
                                                <option value="1" {{$record->e_status == '1' ? 'selected' : ''}}>{{ACTIVE_STATUS}}</option>
                                                <option value="0" {{$record->e_status == '0' ? 'selected' : ''}}>{{INACTIVE_STATUS}}</option>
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
                                    <a href="{{ ADMIN_URL }}art-vectors" class=" btn btn-outline-danger button-previous">Cancel </a>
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
        $('#vector_file_input_trriger').click(function () {
            $('#v_vector_img').trigger('click');
        });

        $('#designer_file_input_trriger').click(function () {
            $('#v_design_file').trigger('click');
        });

        $('#v_vector_img').change(function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#banner_img_preview').attr('src', e.target.result).removeClass('hide');
                }
                reader.readAsDataURL(file);

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $('#banner_img_preview').attr('src', '').addClass('hide');
                $('#v_vector_img').val('');
                return false;
            }
        });

        $('#v_design_file').change(function () {
            var file = this.files[0];

            if (1/* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
                $(this).closest('div').find('.help-block-error').remove();
                $('.file-text').text(file.name);

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $('#v_design_file').val('');
                return false;
            }
        });

        $('#e_vector_type').change(function () {
            let value = $(this).val();
            if (value == 'Free') {
                $('.price-div').addClass('hide');
                $('.price-div #d_price').removeClass('required');
            } else {
                $('.price-div').removeClass('hide');
                $('.price-div #d_price').addClass('required');
            }
        });

    });
</script>

@stop
