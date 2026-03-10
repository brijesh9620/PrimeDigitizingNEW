@extends('admin.layouts.default')
@section('content')
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-plus"></i> {{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal" id="frmAdd" name="frmAdd" onsubmit="return false;" action="{{action('Admin\LoginImagesController@anyAddMultiple')}}" enctype="multipart/form-data">
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Banner Image: <span class="redLabel"> * </span>
                                        </label>
                                        <div class="col-md-9">
                                            <button class="btn btn-default" type="button" id="file_input_trriger">Select Image</button>
                                            <input name="v_banner_image[]" id="v_banner_image" type="file" class="required hide" multiple="" />
                                            <div id="banner_img_preview">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Status:
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon" id="v_status" name="v_status">
                                                <option value="1" >{{ACTIVE_STATUS}}</option>
                                                <option value="0" >{{INACTIVE_STATUS}}</option>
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
                                    <a href="{{ ADMIN_URL }}login-images" class=" btn btn-outline-danger button-previous">Cancel </a>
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
            var names = [];
            for (var i = 0; i < $(this).get(0).files.length; ++i) {
                var file = $(this).get(0).files[i];
                if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                    $(this).closest('div').find('.help-block-error').remove();
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $("#banner_img_preview").append('<img src="'+e.target.result+'" style="display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;">')
                        //$('#banner_img_preview').attr('src', e.target.result).removeClass('hide');
                        }
                        reader.readAsDataURL(file);
                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    $("#banner_img_preview").empty();
                    //$('#banner_img_preview').attr('src', '').addClass('hide');
                    $('#v_banner_image').val('');
                    return false;
                }
                names.push($(this).get(0).files[i].name);
            }
            //console.log(names);
        });
    /*$('#v_banner_image').change(function(){
    var file = this.files[0];
    if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
    $(this).closest('div').find('.help-block-error').remove();
    var reader = new FileReader();
    reader.onload = function(e) {
    $("#banner_img_preview").append('<img src="'+e.target.result+'" style="display: block; max-height: 200px; margin-top: 10px;">')
    //$('#banner_img_preview').attr('src', e.target.result).removeClass('hide');
    }
    reader.readAsDataURL(file);
    } else {
    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
    $("#banner_img_preview").empty();
    //$('#banner_img_preview').attr('src', '').addClass('hide');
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
    });*/
    });
</script>
@stop
