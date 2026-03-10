<?php
$generate_url = '';
$image_link = '';
$sequence_no = '';
$start_date = '';
$description = '';
$status = '';
$default_generate_url = '';
$default_image_link = '';
$default_sequence_no = '';
$default_description = '';
$defalut_status = '';
$class = '';
$default_class = '';
$defalut_image = 'hide';
$image = 'hide';
if ($record->message_type == 'Default') {
    if ($record->image != '') {
        if (Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH . '/' . $record->image)) {
            $default_generate_url = \App\Http\Controllers\AuthenticateController::getURI($record->image, 'message');
        }
    }
    $defalut_image = '';
    $default_image_link = $record->image_link;
    $default_sequence_no = $record->sequence_no;
    $defalut_status = $record->e_status;
    $default_description = $record->description;
    $default_class = 'active';
} else if ($record->message_type == 'Message') {
    if ($record->image != '') {
        if (Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH . '/' . $record->image)) {
            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($record->image, 'message');
        }
    }
    $image_link = $record->image_link;
    $sequence_no = $record->sequence_no;
    $start_date = date('m/d/Y', strtotime($record->start_date));
    $status = $record->e_status;
    $description = $record->description;
    $class = 'active';
    $image = '';
}
?>
<div class="table-responsive mb-4">
    <div class="widget-content underline-content">
        <ul class="nav nav-tabs  mb-3" id="lineTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link {{$class}}" id="underline-home-tab" data-toggle="tab" href="#underline-home-edit" role="tab" aria-controls="underline-home" aria-selected="true"> New Message</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{$default_class}}" id="underline-profile-tab" data-toggle="tab" href="#underline-profile-edit" role="tab" aria-controls="underline-profile" aria-selected="false"> Default Message</a>
            </li>
        </ul>

        <div class="tab-content" id="lineTabContent-3">
            <div class="tab-pane fade show {{$class}}" id="underline-home-edit" role="tabpanel" aria-labelledby="underline-home-tab">
                <form  action="{{ action('Admin\MessagesController@anyEdit', ['id'=> $id]) }}" class="form-horizontal" id="frmEdit" method="POST" enctype="multipart/form-data">
                    <input type="hidden" value="{{ action('Admin\MessagesController@getIndex') }}" name="redirect_url" id="redirect_url">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="form-group">
                            <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                            <input type="hidden" name="for" value="Message" id="request_for">
                            <input type="hidden" value="{{$customer_ids}}" id="customer_ids"/>
                            <?php
                            $customers_id = (isset($customer_ids) && !empty($customer_ids)) ? json_decode($customer_ids) : array();
                            ?>
                            <!--                            <div class="customers-boxs">
                                                            <select class="selectpicker form-control required" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="customers" name="customers[]" placeholder="customers">
                            
                                                                @if(isset($customers)&&!empty($customers))
                                                                    @foreach($customers as $val)
                                                                    <option value="{{$val->enc_id}}" <?php // echo (in_array($val->enc_id, $customers_id)) ? 'selected="selected"' : '';  ?>><?php // echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname  ?></option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                             <button type="button" class="btn btn-primary multiselect-toggle-selection-button">Select All</button> 
                                                            
                                                        </div>-->
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="1" groupid="order_type" <?php echo ($record->is_for_all == 1) ? 'checked="checked"' : ''; ?>>
                                            <span class="new-control-indicator"></span>All customer
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="2" groupid="order_type" <?php echo ($record->is_for_all == 2) ? 'checked="checked"' : ''; ?>>
                                            <span class="new-control-indicator"></span>New customers only
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="radio" class="new-control-input switch is_for_all" name="is_for_all" id="is_for_all" value="0" groupid="order_type" <?php echo ($record->is_for_all == 0) ? 'checked="checked"' : ''; ?>>
                                            <span class="new-control-indicator"></span>Individual customer
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row customer_list <?php echo ($record->is_for_all == 0) ? '' : 'hide'; ?>">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                                    <div class="customers-boxs">
                                        <select class="selectpicker form-control hide" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="customers" name="customers[]" placeholder="customers">
                                            @if(isset($customers)&&!empty($customers))
                                            @foreach($customers as $val)
                                            <option value="{{$val->enc_id}}" <?php echo (in_array($val->enc_id, $customers_id)) ? 'selected="selected"' : ''; ?>><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                            @endforeach
                                            @endif
                                        </select>
                                        @if ($errors->has('customers'))
                                        <span class="help-block help-block-error" >{{ $errors->first('customers') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputAddress" class="control-label ">Message Type</label>
                            <!-- <div class="form-check form-check-inline">
                                <label class="form-check-label">
                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='message' name="type" checked="checked" value="1" data-fouc=""></span></div><span class="pt-7">Message</span></label>
                            </div> -->
                            <!-- <div class="n-chk">
                                <label class="new-control new-radio radio-primary">
                                    <input type="radio" class="new-control-input message-type" id='message' name="type" checked="checked" value="2" data-fouc="" <?php echo ($record->type == 2) ? 'checked="checked"' : ''; ?>>
                                    <span class="new-control-indicator"></span>Image
                                </label>
                            </div> -->

                            <!-- <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="message" checked="checked" value="2" data-fouc="" <?php echo ($record->type == 2) ? 'checked="checked"' : ''; ?>>
                                <label class="form-check-label control-label" for="message" style="cursor: pointer;">
                                Image
                                </label>
                            </div> -->

                            <div class="n-chk">
                                <label class="new-control new-radio radio-primary main-group">
                                    <input type="radio" class="new-control-input switch required-one" name="type" id="message" checked="checked" value="2" data-fouc="" <?php echo ($record->type == 2) ? 'checked="checked"' : ''; ?>>
                                    <span class="new-control-indicator"></span>Image
                                </label>
                            </div>

                            <!-- <div class="form-check form-check-inline">
                                <label class="form-check-label">
                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='text-image' name="type"  value="3" data-fouc=""></span></div><span class="pt-7">Image + Message</span></label>
                            </div> -->
                            @if ($errors->has('message'))
                            <span class="help-block help-block-error" >{{ $errors->first('message') }}</span>
                            @endif
                        </div>

                        <div class="type_image <?php echo (($record) && ($record->type == 2 || $record->type == 3 )) ? '' : 'hide'; ?>">
                            <div class="form-group">
                                <label for="inputAddress" class="control-label">Upload Image(352X610)</label>
                                <div class="form-group">
                                    <button class="btn btn-outline-primary" type="button" id="image_file_edit_trriger">Select Image</button>
                                    <input name="image_file" id="image_edit_file" type="file" class="hide"  />
                                    <img src="{{ $generate_url }}" id="image_file_edit_preview" class="{{$image}}" style="display: block; width: 200px; margin-top: 10px;">
                                </div>
                                <p class="mt-1"><span class="label label-sm label-danger">Note</span> Maximum file size 50 kb.</p>
                                @if ($errors->has('v_banner_image'))
                                <span class="help-block help-block-error" >{{ $errors->first('v_banner_image') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputAddress" class="control-label">Start Date <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control input-icon required d_starts_date" name="start_date" placeholder="Start Date" id="d_starts_date" value="{{ $start_date }}" autocomplete="off"/>
                            @if ($errors->has('start_date'))
                            <span class="help-block help-block-error" >{{ $errors->first('start_date') }}</span>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="inputAddress" class="control-label">Expiry Date</label>
                            <input type="text" class="form-control input-icon d_expiry_date" name="end_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ strtotime($record->end_date) > 0 ? date('m/d/Y', strtotime($record->end_date)) : ''}}" autocomplete="off"/>
                        </div>

                        <div class="form-group">
                            <label for="inputAddress" class="control-label">Redirect Link</label>
                            <input type="text" class="form-control input-icon" name="image_link" placeholder="Redirect Link" id="image_link" value="{{$image_link}}"/>
                            <p class="mt-1"><span class="label label-sm label-danger">Note</span> Redirected to this link if clicked on this image.</p>
                        </div>

                        <!-- <div class="form-group">
                            <label for="inputAddress" class="control-label">Sequence No. <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control input-icon required" name="sequence_no" placeholder="Sequence No." id="sequence_no" value="{{$sequence_no}}" />
                            @if ($errors->has('sequence_no'))
                            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                            @endif
                        </div> -->

                        <div class="form-group message_sequence_div" id="message_sequence_div">
                            <label for="type">Sequence No. <span class="text-danger"> *</span></label>
                            <select class="form-control form-control-sm required selectpicker" id="sequence_no" name="sequence_no"  placeholder="Type">
                                <option value="">Select</option>
                                @if($message_count > 0)
                                @for ($i = 0; $i < $message_count; $i++)
                                <option value="{{$i + 1 }}" @if(old('sequence_no', empty($record))) " "; @else @if($sequence_no == ($i + 1)) selected="selected"; @endif @endif>{{$i + 1 }}</option>
                                @endfor
                                @endif
                            </select>
                            @if ($errors->has('sequence_no'))
                            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                            @endif  
                        </div>


                        <div class="form-group">
                            <label for="inputAddress" class="control-label "> Description </label>
                            <textarea class="form-control  input-icon" name="description" placeholder="Description" id="description" maxlength="60">{{ $description }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="inputState" class="control-label">Status <span class="text-danger"> *</span></label>
                            <!-- <select class="form-control input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                                <option value="">Select</option>
                                <option value="1" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '
                                    1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                <option value="0" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                            </select> -->
                            <div class="form-group">
                                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                    <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') checked="checked"; @endif @endif>
                                           <span class="slider"></span>
                                </label>
                            </div>
                            @if ($errors->has('e_status'))
                            <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                            @endif 
                        </div>
                        <button type="submit" class="btn btn-primary mt-3" id="cms_submit"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                        <button type="button" class="btn btn-outline-danger mt-3 reset_message_form">Cancel</button>
                    </div>
                </form>     
            </div>
            <div class="tab-pane fade show {{$default_class}}" id="underline-profile-edit" role="tabpanel" aria-labelledby="underline-profile-tab">
                <form  action="{{ action('Admin\MessagesController@anyDefaultedit', ['id'=> $id]) }}" class="form-horizontal" id="frmEditDefault" method="POST" enctype="multipart/form-data">
                    <input type="hidden" value="{{ action('Admin\MessagesController@anyDefaultedit', ['id'=> $id]) }}" name="redirect_url" id="redirect_url">
                    <input type="hidden" name="for" value="Message" id="request_for">
                    <input type="hidden" name="type" value="2">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        {{-- <div class="form-group">
                            <label for="inputAddress" class="control-label">Message Type</label>
                            <!-- <div class="form-check form-check-inline">
                                <label class="form-check-label">
                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='message' name="type" checked="checked" value="1" data-fouc=""></span></div><span class="pt-7">Message</span></label>
                            </div> -->
                            <div class="n-chk">
                                <label class="new-control new-radio radio-primary">
                                    <input type="radio" class="new-control-input message-type" id='message' name="type" checked="checked" value="1" data-fouc="">
                                    <span class="new-control-indicator"></span>Image
                                </label>
                            </div>
                            
                            <!-- <div class="form-check form-check-inline">
                                <label class="form-check-label">
                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='text-image' name="type"  value="3" data-fouc=""></span></div><span class="pt-7">Image + Message</span></label>
                            </div> -->
                            @if ($errors->has('message'))
                            <span class="help-block help-block-error" >{{ $errors->first('message') }}</span>
                        @endif
                    </div>--}}

                    <div class="type_image <?php echo (($record) && ($record->type == 2 || $record->type == 3 )) ? '' : 'hide'; ?>">
                        <div class="form-group">
                            <label for="inputAddress" class="control-label">Upload Image(352X610)</label>
                            <div class="form-group">
                                <button class="btn btn-outline-primary" type="button" id="image_default_file_edit_trriger">Select Image</button>
                                <input name="image_default_file" id="image_default_edit_file" type="file" class="hide"  />
                                @if($record->image!='')
                                @if(Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH.'/'.$record->image))
                                <?php
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($record->image, 'message');
                                ?>   
                                <img src="{{ $default_generate_url }}" id="image_default_file_edit_preview" class="{{$defalut_image}}" style="display: block; width: 200px; margin-top: 10px;">
                                @endif
                                @endif
                            </div>
                            <p class="mt-1"><span class="label label-sm label-danger">Note</span> Maximum file size 50 kb.</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputAddress" class="control-label">Redirect Link</label>
                        <input type="text" class="form-control input-icon" name="image_link" placeholder="Redirect Link" id="image_link" value="{{$default_image_link}}"/>
                        <p class="mt-1"><span class="label label-sm label-danger">Note</span> Redirected to this link if clicked on this image.</p>
                    </div>

                    <!-- <div class="form-group">
                        <label for="inputAddress" class="control-label">Sequence No. <span class="text-danger"> *</span></label>
                        <input type="text" class="form-control input-icon required" name="sequence_no" placeholder="Sequence No." id="sequence_no" value="{{$default_sequence_no}}" />
                        @if ($errors->has('sequence_no'))
                        <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                        @endif
                    </div> -->

                    <div class="form-group">
                        <label for="type">Sequence No. <span class="text-danger"> *</span></label>
                        <select class="form-control form-control-sm required selectpicker" id="sequence_no" name="sequence_no"  placeholder="Type">
                            <option value="">Select</option>
                            <option value="1" @if(old('sequence_no', empty($record))) " "; @else @if($default_sequence_no == 1) selected="selected"; @endif @endif>1</option>
                            <option value="2" @if(old('sequence_no', empty($record))) " "; @else @if($default_sequence_no == 2) selected="selected"; @endif @endif>2</option>
                        </select>
                        @if ($errors->has('sequence_no'))
                        <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                        @endif  
                    </div>

                    {{-- <div class="form-group">
                            <label for="inputAddress" class="control-label">Show Type</label>
                            <!-- <div class="n-chk">
                                <label class="new-control new-radio radio-primary">
                                    <input type="radio" class="new-control-input message-type" id="show_type" name="show_type" value="order" data-fouc=""  checked>
                                    <span class="new-control-indicator"></span>Order wise
                                </label>
                            </div> -->
                            <!-- <div class="form-check">
                                <input class="form-check-input message-type" type="radio" name="show_type" id="show_type" checked="checked" value="order" data-fouc="" >
                                <label class="form-check-label control-label" for="show_type" style="cursor: pointer;">
                                Order wise
                                </label>
                            </div> -->
                            <div class="n-chk">
                                <label class="new-control new-radio radio-primary main-group">
                                    <input type="radio" class="new-control-input switch required-one" name="show_type" id="show_type" value="order" data-fouc="" >
                                    <span class="new-control-indicator"></span>Order wise
                                </label>
                            </div>
                        </div> --}}

                    <div class="form-group">
                        <label for="inputAddress" class="control-label">Number of orders to display <span class="text-danger"> *</span></label>
                        <input type="text" class="form-control input-icon required" name="order_num" placeholder="No of orders" id="order_num" value="{{$record->no_of_order}}"/>
                        <p class="mt-1"><span class="label label-sm label-danger">Note</span> This message will disappear after this many of orders placed by customer.</p>
                        @if ($errors->has('order_num'))
                        <span class="help-block help-block-error" >{{ $errors->first('order_num') }}</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="inputAddress" class="control-label">Start Date <span class="text-danger"> *</span></label>
                        <input type="text" class="form-control input-icon required d_starts_date" name="start_date" placeholder="Start Date" id="d_starts_date" value="{{ strtotime($record->start_date) > 0 ? date('m/d/Y', strtotime($record->start_date)) : ''}}" autocomplete="off"/>
                        @if ($errors->has('start_date'))
                        <span class="help-block help-block-error" >{{ $errors->first('start_date') }}</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="inputAddress" class="control-label">Expiry Date</label>
                        <input type="text" class="form-control input-icon d_expiry_date" name="end_date" placeholder="Expiry Date" id="d_expiry_date" value="{{ strtotime($record->end_date) > 0 ? date('m/d/Y', strtotime($record->end_date)) : ''}}" autocomplete="off"/>
                    </div>

                    <div class="form-group">
                        <label for="inputAddress" class="control-label "> Description </label>
                        <textarea class="form-control  input-icon" name="description" placeholder="Description" id="description" maxlength="60">{{$default_description}}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="inputState" class="control-label">Status <span class="text-danger"> *</span></label>
                        <!-- <select class="form-control input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                            <option value="">Select</option>
                            <option value="1" @if(old('e_status', empty($record))) " "; @else @if($defalut_status == '
                                1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                            <option value="0" @if(old('e_status', empty($record))) " "; @else @if($defalut_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                        </select> -->
                        <div class="form-group">
                            <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($defalut_status == '1') checked="checked"; @endif @endif>
                                       <span class="slider"></span>
                            </label>
                        </div>
                        @if ($errors->has('e_status'))
                        <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                        @endif 
                    </div>

                    <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                    <button type="button" class="btn btn-outline-danger mt-3 reset_message_form">Cancel</button>
            </div>
            </form>  
        </div>
    </div>
</div>
</div>
<script>
    $(document).ready(function () {
        $('.spinner-add-edit-form').hide();


    });
    $("#frmEdit").submit(function () {
        var form = $("#frmEdit");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#v_cms_content').length > 0) {
            CKEDITOR.instances.v_cms_content.updateElement();
            $('#v_cms_content').val(CKEDITOR.instances['v_cms_content'].getData());
        }
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }

        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }

        if ($('#t_full_description').length > 0) {
            CKEDITOR.instances.t_full_description.updateElement();
            $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
        }
        if ($('#t_terms_conditions').length > 0) {
            CKEDITOR.instances.t_terms_conditions.updateElement();
            $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
        }
        if ($('#t_check_in_information').length > 0) {
            CKEDITOR.instances.t_check_in_information.updateElement();
            $('#t_check_in_information').val(CKEDITOR.instances['t_check_in_information'].getData());
        }

        if (form_valid("#frmEdit")) {
            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEdit')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEdit").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                beforeSend: function () {
                    $('.spinner-add-edit-form').show();
                },
                success: function (data) {
                    $('.spinner-add-edit-form').hide();
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        $(document).find('.required').removeAttr('style');
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function () {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            //window.location.href = $("#redirect_url").val();
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('.form-content').hide();
                            $('#add-form').show();
                            toastr.success('Message edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else {
                            //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('.form-content').hide();
                            $('#add-form').show();
                            toastr.success('Message edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                    } else {
                        form.find('.duplicate_name_error').show();
                        $("#btn_usp_intro").text("Save");
                        $("#btn_usp_intro").append("<i class='fa fa-check-square-o'></i>");
                        $(data).each(function (i, val) {

                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#error_' + key).show();
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Please try again later.', 'error!');
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
    $("#frmEditDefault").submit(function () {
        var form = $("#frmEditDefault");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#v_cms_content').length > 0) {
            CKEDITOR.instances.v_cms_content.updateElement();
            $('#v_cms_content').val(CKEDITOR.instances['v_cms_content'].getData());
        }
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }

        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }

        if ($('#t_full_description').length > 0) {
            CKEDITOR.instances.t_full_description.updateElement();
            $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
        }
        if ($('#t_terms_conditions').length > 0) {
            CKEDITOR.instances.t_terms_conditions.updateElement();
            $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
        }
        if ($('#t_check_in_information').length > 0) {
            CKEDITOR.instances.t_check_in_information.updateElement();
            $('#t_check_in_information').val(CKEDITOR.instances['t_check_in_information'].getData());
        }

        if (form_valid("#frmEditDefault")) {
            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEditDefault')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEditDefault").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                beforeSend: function () {
                    $('.spinner-add-edit-form').show();
                },
                success: function (data) {
                    $('.spinner-add-edit-form').hide();
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if (data.message == 'TRUE') {
                        $(document).find('.required').removeAttr('style');
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function () {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            //window.location.href = $("#redirect_url").val();
                            $('#frmAdd_new').trigger("reset");
                            $('#frmAddDefaultMessage').trigger("reset");
                            $('#edit-form').hide();
                            $('.form-content').hide();
                            $('#add-form').show();
                            if (data.default_count >= 2) {
                                $(document).find(".default_form_text").removeClass('hide');
                                $(document).find(".default_form").addClass('hide');
                            } else {
                                $(document).find(".default_form_text").addClass('hide');
                                $(document).find(".default_form").removeClass('hide');
                            }
                            toastr.success('Message edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else {
                            //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#frmAddDefaultMessage').trigger("reset");
                            $('#edit-form').hide();
                            $('.form-content').hide();
                            $('#add-form').show();
                            if (data.default_count >= 2) {
                                $(document).find(".default_form_text").removeClass('hide');
                                $(document).find(".default_form").addClass('hide');
                            } else {
                                $(document).find(".default_form_text").addClass('hide');
                                $(document).find(".default_form").removeClass('hide');
                            }
                            toastr.success('Message edited.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                    } else {
                        form.find('.duplicate_name_error').show();
                        $("#btn_usp_intro").text("Save");
                        $("#btn_usp_intro").append("<i class='fa fa-check-square-o'></i>");
                        $(data).each(function (i, val) {

                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#error_' + key).show();
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Please try again later.', 'error!');
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;

    });
    $('.is_for_all').click(function () {
        if ($(this).val() == 1 || $(this).val() == 2) {
            $(".customer_list").addClass('hide');
            $("#customers").removeClass('required');

        } else {
            $(".customer_list").removeClass('hide');
            $("#customers").addClass('required');
        }
    });

    $('.is_for_all_sampling').click(function () {
        if ($(this).val() == 1 || $(this).val() == 2) {
            $(".customer_list_sampling").addClass('hide');
            $("#customers_sampling").removeClass('required');

        } else {
            $(".customer_list_sampling").removeClass('hide');
            $("#customers_sampling").addClass('required');
        }
    });
</script>