@extends('admin.layouts.default')
@section('content')
<script src="{{FRONT_ASSET_URL}}js/plugins/forms/selects/bootstrap_multiselect.js"></script>

<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-plus"></i> {{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal" id="frmAddMessage" name="frmAddMessage" onsubmit="return false;" action="{{ action('Admin\MessagesController@anyDefaultedit', ['id'=> $id]) }}" enctype="multipart/form-data">
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Message Type: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-10 value">
<!--                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='message' name="type" <?php echo ($record->type == 1) ? 'checked="checked"' : ''; ?> value="1" data-fouc=""></span></div><span class="pt-7">Message</span></label>
                                            </div>-->
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='image' name="type" <?php echo ($record->type == 2) ? 'checked="checked"' : ''; ?> value="2" data-fouc=""></span></div><span class="pt-7">Image</span></label>
                                            </div>
<!--                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='text-image' name="type" <?php echo ($record->type == 3) ? 'checked="checked"' : ''; ?>  value="3" data-fouc=""></span></div><span class="pt-7">Image + Message</span></label>
                                            </div>-->
                                        </div>
                                    </div>
<!--                                    <div class="type_message <?php echo (($record) && ($record->type == 1 || $record->type == 3 )) ? '' : 'hide'; ?>">
                                        <div class="form-group">
                                            <label class="control-label col-md-2"> Description: <span class="redLabel"> *</span></label>
                                            <div class="col-md-4">
                                                <textarea class="form-control input-icon required" name="description" placeholder="Description" id="description" maxlength="255" >{{ $record->description }}</textarea>
                                            </div>
                                        </div>
                                    </div>-->
                                    <div class="type_image <?php echo (($record) && ($record->type == 2 || $record->type == 3 )) ? '' : 'hide'; ?>">
                                        <div class="form-group">
                                            <label class="control-label col-md-2"> Upload Image: <span class="redLabel"> *</span></label>
                                            <div class="col-md-4">
                                                <button class="btn btn-default" type="button" id="image_file_trriger">Select Image</button>
                                                <input name="image_file" id="image_file" type="file" class="hide"  />
                                                @if($record->image!='')
                                                @if(Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH.'/'.$record->image))
                                                <?php
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($record->image,'message');
                                                ?>   
                                                <img src="{{ $generate_url }}" id="image_file_preview" class="" style="display: block; width: 200px; margin-top: 10px;">
                                                @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
<!--                                    <div class="type_image_message <?php echo (($record) && $record->type == 3) ? '' : 'hide'; ?>">
                                        <div class="form-group">
                                            <label class="control-label col-md-2"> Image Place: <span class="redLabel"> *</span></label>
                                            <div class="col-md-4">
                                                <select class="form-control input-icon" id="image_place" name="image_place" placeholder="Image Place">
                                                    <option value="left" selected>Left</option>
                                                    <option value="right" >Right</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>-->

                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Image Link: </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon" name="image_link" placeholder="Image Link" id="image_link" value="{{$record->image_link}}" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Show Type: <span class="redLabel"> *</span>
                                        </label>
                                        <div class="col-md-10 value">
                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id="show_type" name="show_type" value="order" data-fouc="" checked></span></div><span class="pt-7">Order wise</span></label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group order_type">
                                        <label class="control-label col-md-2"> No of Orders: </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon" name="order_num" placeholder="No of orders" id="order_num" value="{{$record->no_of_order}}" />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Status:
                                        </label>
                                        <div class="col-md-4">
                                            <select class="form-control input-icon" id="e_status" name="e_status" placeholder="Status">
                                                <option value="1" selected>{{ ACTIVE_STATUS }}</option>
                                                <option value="0" >{{ INACTIVE_STATUS }}</option>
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
                                    <a href="{{ ADMIN_URL }}messages" class=" btn btn-outline-danger button-previous">Cancel </a>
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

        $('#show_type').click(function () {
            if($(this).prop('checked')){
                $(".order_type").removeClass('hide');
            } else {
                $(".order_type").addClass('hide'); 
            }
        });
        
        $('#image_file_trriger').click(function () {
            $('#image_file').trigger('click');
        });

        $('#image_file').change(function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#image_file_preview').attr('src', e.target.result).removeClass('hide');
                }
                reader.readAsDataURL(file);

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $('#image_file_preview').attr('src', '').addClass('hide');
                $('#image_file').val('');
                return false;
            }
        });

        var element = document.getElementById('customers');
        var customer_ids = $('#customer_ids').val();
        customer_ids = JSON.parse(customer_ids);
        $.each(customer_ids, function (key, id) {
            $('.multiselect-toggle-selection').multiselect('select', id);
        });
//        for (var i = 0; i < element.options.length; i++) {
//            element.options[i].selected = customer_ids.indexOf(element.options[i].value) >= 0;
//        }
    });
</script>
@stop