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
                <form role="form" method="post" class="form-horizontal" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\BannersController@anyEdit', array('id'=> $id) )}}" enctype="multipart/form-data">

                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Banner Title:
                                        </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon alpha" name="v_title" placeholder="Title" id="v_title" value="{{$record->v_title}}" maxlength="255" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Banner Image: <span class="redLabel"> * </span>
                                        </label>
                                        <div class="col-md-9">
                                            <button class="btn btn-default" type="button" id="file_input_trriger">Select Image</button>
                                            <input name="v_banner_image" id="v_banner_image" type="file" class="hide"  />
                                            <img src="{{ $record->v_image != null && $record->v_image != '' && Storage::disk('s3')->exists(BANNERS_PATH.'/'.$record->v_image) ? S3_URL.BANNERS_PATH.'/'.$record->v_image : '' }}" id="banner_img_preview" class="{{ $record->v_image != null && $record->v_image != '' && Storage::disk('s3')->exists(BANNERS_PATH.'/'.$record->v_image) ? '' : 'hide' }}" style="display: block; max-height: 200px; margin-top: 10px;">
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Display Order:
                                            <span class="redLabel">
                                                *
                                            </span>
                                        </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon required digits" name="i_order" placeholder="Order" id="i_order" value="{{ $record->i_order }}"/>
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
                                    <a href="{{ ADMIN_URL }}banners" class=" btn btn-outline-danger button-previous">Cancel </a>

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
    $(document).ready(function() {
    $('#file_input_trriger').click(function() {
    $('#v_banner_image').trigger('click');
    });
    $('#v_banner_image').change(function(){
    var file = this.files[0];
    if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
    $(this).closest('div').find('.help-block-error').remove();
    var reader = new FileReader();
    reader.onload = function(e) {
    $('#banner_img_preview').attr('src', e.target.result).removeClass('hide');
    }
    reader.readAsDataURL(file);
    } else {
    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
    $('#banner_img_preview').attr('src', '').addClass('hide');
    $('#v_banner_image').val('');
    return false;
    }
    });
    $('#v_title').keyup(function() {
    let value = $(this).val();
    $('#v_slug').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
    $("#SlugUrlLink").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
    });
    $('#v_slug').keyup(function() {
    let value = $(this).val();
    $('#v_slug').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
    $("#SlugUrlLink").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
    });
    })
</script>

@stop
