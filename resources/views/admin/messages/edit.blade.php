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
                <?php
                $generate_url = '';
                $image_link = '';
                $start_date = '';
                $status = '';
                $default_generate_url = '';
                $default_image_link = '';
                $defalut_status = '';
                $class = '';
                $default_class = '';
                if($record->message_type == 'Default') {
                    if($record->image!=''){
                        if(Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH.'/'.$record->image)){
                            $default_generate_url = \App\Http\Controllers\AuthenticateController::getURI($record->image,'message');
                        }
                    }
                    $default_image_link = $record->image_link;
                    $defalut_status = $record->status;
                    $default_class = 'active';
                } else if ($record->message_type == 'Message') {
                    if($record->image!=''){
                        if(Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH.'/'.$record->image)){
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($record->image,'message');
                        }
                    }
                    $image_link = $record->image_link;
                    $start_date = date('m/d/Y', strtotime($record->start_date));
                    $status = $record->status;
                    $class = 'active';
                }
                ?>
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item waves-effect waves-light {{$class}}">
                        <a class="nav-link {{$class}}" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="false" aria-expanded="true">New Message</a>
                    </li>
                    <li class="nav-item waves-effect waves-light {{$default_class}}">
                        <a class="nav-link {{$default_class}}" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Default Message</a>
                    </li>
                </ul>
                
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade {{$class}} in" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <form role="form" method="post" class="form-horizontal" id="frmAddMessage" name="frmAddMessage" onsubmit="return false;" action="{{ action('Admin\MessagesController@anyEdit', ['id'=> $id]) }}" enctype="multipart/form-data">
                            <div class="form-wizard">
                                <div class="form-body">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="tab1">
                                            <div class="form-group">
                                                <label class="control-label col-md-2">
                                                    Customers: <span class="redLabel"> *</span>
                                                </label>
                                                <div class="col-md-10">
                                                    <div class="customers-boxs">
                                                        <input type="hidden" value="{{$customer_ids}}" id="customer_ids"/>
                                                        <select class="form-control input-icon required multiselect-toggle-selection" multiple="multiple" id="customers" name="customers[]" placeholder="customers">
                                                            @if(isset($customers)&&!empty($customers))
                                                            @foreach($customers as $val)
                                                            <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                                            @endforeach
                                                            @endif
                                                        </select>
                                                        <button type="button" class="btn btn-light multiselect-toggle-selection-button">Select All</button>
                                                    </div>
                                                </div>
                                            </div>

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
                                                        <img src="{{ $generate_url }}" id="image_file_preview" class="" style="display: block; width: 200px; margin-top: 10px;">
                                                        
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
                                                <label class="control-label col-md-2"> Start Date:  <span class="redLabel"> *</span></label>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control input-icon required" name="start_date" placeholder="Start Date" id="d_starts_date" value="{{ $start_date }}"/>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="control-label col-md-2"> Expiry Date: </label>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control input-icon" name="end_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ strtotime($record->end_date) > 0 ? date('m/d/Y', strtotime($record->end_date)) : ''}}"/>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="control-label col-md-2"> Image Link: </label>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control input-icon" name="image_link" placeholder="Image Link" id="image_link" value="{{$image_link}}" />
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
                    <div class="tab-pane fade {{$default_class}} in" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <form role="form" method="post" class="form-horizontal" id="frmAddDefaultMessage" name="frmAddDefaultMessage" onsubmit="return false;" action="{{ action('Admin\MessagesController@anyDefaultedit', ['id'=> $id]) }}" enctype="multipart/form-data">
                            <div class="form-wizard">
                                <div class="form-body">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="tab1">
                                            <!-- <div class="form-group">
                                                <label class="control-label col-md-2"> Message Type: <span class="redLabel"> *</span>
                                                </label>
                                                <div class="col-md-10 value"> -->
        <!--                                            <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='message' name="type" <?php echo ($record->type == 1) ? 'checked="checked"' : ''; ?> value="1" data-fouc=""></span></div><span class="pt-7">Message</span></label>
                                                    </div>-->
                                                    <!-- <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='image' name="type" <?php echo ($record->type == 2) ? 'checked="checked"' : ''; ?> value="2" data-fouc=""></span></div><span class="pt-7">Image</span></label>
                                                    </div> -->
        <!--                                            <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='text-image' name="type" <?php echo ($record->type == 3) ? 'checked="checked"' : ''; ?>  value="3" data-fouc=""></span></div><span class="pt-7">Image + Message</span></label>
                                                    </div>-->
                                                <!-- </div>
                                            </div> -->
        <!--                                    <div class="type_message <?php echo (($record) && ($record->type == 1 || $record->type == 3 )) ? '' : 'hide'; ?>">
                                                <div class="form-group">
                                                    <label class="control-label col-md-2"> Description: <span class="redLabel"> *</span></label>
                                                    <div class="col-md-4">
                                                        <textarea class="form-control input-icon required" name="description" placeholder="Description" id="description" maxlength="255" >{{ $record->description }}</textarea>
                                                    </div>
                                                </div>
                                            </div>-->
                                            <input type="hidden" name="type" value="2">
                                            <div class="type_image <?php echo (($record) && ($record->type == 2 || $record->type == 3 )) ? '' : 'hide'; ?>">
                                                <div class="form-group">
                                                    <label class="control-label col-md-2"> Upload Image: <span class="redLabel"> *</span></label>
                                                    <div class="col-md-4">
                                                        <button class="btn btn-default" type="button" id="image_default_file_trriger">Select Image</button>
                                                        <input name="image_default_file" id="image_default_file" type="file" class="hide"  />
                                                        @if($record->image!='')
                                                        @if(Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH.'/'.$record->image))
                                                        <?php
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($record->image,'message');
                                                        ?>   
                                                        <img src="{{ $default_generate_url }}" id="image_default_file_preview" class="" style="display: block; width: 200px; margin-top: 10px;">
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
                                                    <input type="text" class="form-control input-icon" name="image_link" placeholder="Image Link" id="image_link" value="{{$default_image_link}}" />
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="control-label col-md-2"> Show Type: <span class="redLabel"> *</span>
                                                </label>
                                                <div class="col-md-10 value">
                                                    <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id="show_type" name="show_type" <?php echo ($record->show_type == 'order') ? 'checked="checked"' : ''; ?> value="order" data-fouc="" checked></span></div><span class="pt-7">Order wise</span></label>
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
                                                        <option value="1" <?php echo ($defalut_status == '1') ? 'selected=""' : ''; ?>>{{ ACTIVE_STATUS }}</option>
                                                        <option value="0" <?php echo ($defalut_status == '2') ? 'selected=""' : ''; ?>>{{ INACTIVE_STATUS }}</option>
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
    </div>
</div>

<script>
    $(document).ready(function () {
        $("#d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('#d_expiry_date').datepicker('setStartDate', startDate);
            $('#d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('#d_expiry_date').datepicker('setStartDate', null);
        });

        $("#d_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            startDate: new Date($("#d_starts_date").val()),
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('#d_starts_date').datepicker('setEndDate', endDate);
            $('#d_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('#d_starts_date').datepicker('setEndDate', null);
        });

//        $('#customers').select2();
// Initialize

        $('.multiselect-toggle-selection').multiselect();

        function multiselect_selected($el) {
            var ret = true;
            $('option', $el).each(function (element) {
                if (!!!$(this).prop('selected')) {
                    ret = false;
                }
            });
            return ret;
        }
        function multiselect_selectAll($el) {
            $('option', $el).each(function (element) {
                $el.multiselect('select', $(this).val());
            });
        }
        function multiselect_deselectAll($el) {
            $('option', $el).each(function (element) {
                $el.multiselect('deselect', $(this).val());
            });
        }
        function multiselect_toggle($el, $btn) {
            if (multiselect_selected($el)) {
                multiselect_deselectAll($el);
                $btn.text('Select All');
            } else {
                multiselect_selectAll($el);
                $btn.text('Deselect All');
            }
        }


        // Toggle selection on button click
        $('.multiselect-toggle-selection-button').on('click', function (e) {
            e.preventDefault();
            multiselect_toggle($('.multiselect-toggle-selection'), $(this));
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

        if($('#show_type').prop('checked')){
            $(".order_type").removeClass('hide');
        } else {
            $(".order_type").addClass('hide'); 
        }

        $('#show_type').click(function () {
            if($(this).prop('checked')){
                $(".order_type").removeClass('hide');
            } else {
                $(".order_type").addClass('hide'); 
            }
        });
        
        $('#image_default_file_trriger').click(function () {
            $('#image_default_file').trigger('click');
        });

        $('#image_default_file').change(function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#image_default_file_preview').attr('src', e.target.result).removeClass('hide');
                }
                reader.readAsDataURL(file);

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $('#image_default_file_preview').attr('src', '').addClass('hide');
                $('#image_default_file').val('');
                return false;
            }
        });
    });
</script>
@stop