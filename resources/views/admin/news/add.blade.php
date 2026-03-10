@extends('admin.layouts.default')
@section('content')

<link rel="stylesheet" type="text/css" href="{{FRONT_ASSET_URL}}css/icons/icomoon/styles.css">
<script src="{{FRONT_ASSET_URL}}js/plugins/forms/selects/bootstrap_multiselect.js"></script>

<style type="text/css">
    
    .multiselect-item.multiselect-filter {position: relative; padding: 8px 16px; margin-bottom: 8px;}
    .multiselect-item.multiselect-filter .input-group {display: block;}
    .multiselect-item.multiselect-filter .input-group .input-group-append {display: none;}
    .multiselect-item.multiselect-filter .input-group .form-control.multiselect-search {width: calc(100% - 30px); float: none; padding-left: 0; padding-right: 0; border-width: 1px 0; border-color: transparent; border-bottom-color: #ddd; border-radius: 0; -webkit-box-shadow: none; box-shadow: none;}
    .multiselect-item.multiselect-filter .input-group .icon-search4 {float: left; width: 30px; padding: 10px 0; text-align: left;}

    .multiselect-item.active div.checker span {background-position: -76px -260px;}


</style>

<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-plus"></i> {{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item waves-effect waves-light active">
                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="false" aria-expanded="true">New Message</a>
                    </li>
                    <li class="nav-item waves-effect waves-light">
                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Default Message</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade active in" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <form role="form" method="post" class="form-horizontal" id="frmAddMessage" name="frmAddMessage" onsubmit="return false;" action="{{ action('Admin\MessagesController@anyAdd') }}" enctype="multipart/form-data">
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
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='message' name="type" checked="checked" value="1" data-fouc=""></span></div><span class="pt-7">Message</span></label>
                                                    </div>-->
                                                    <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='image' name="type" checked="checked" value="2" data-fouc=""></span></div><span class="pt-7">Image</span></label>
                                                    </div>
        <!--                                            <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='text-image' name="type"  value="3" data-fouc=""></span></div><span class="pt-7">Image + Message</span></label>
                                                    </div>-->
                                                </div>
                                            </div>
        <!--                                    <div class="type_message hide">
                                                <div class="form-group">
                                                    <label class="control-label col-md-2"> Description: <span class="redLabel"> *</span></label>
                                                    <div class="col-md-4">
                                                        <textarea class="form-control input-icon required" name="description" placeholder="Use [CUSTOMER_NAME] for display customer name on dashboard." id="description" maxlength="255"></textarea>
                                                    </div>
                                                </div>
                                            </div>-->
                                            <div class="type_image ">
                                                <div class="form-group">
                                                    <label class="control-label col-md-2"> Upload Image: <span class="redLabel"> *</span></label>
                                                    <div class="col-md-4">
                                                        <button class="btn btn-default" type="button" id="image_file_trriger">Select Image</button>
                                                        <input name="image_file" id="image_file" type="file" class="hide"  />
                                                        <img src="" id="image_file_preview" class="hide" style="display: block; width: 200px; margin-top: 10px;">
                                                    </div>
                                                </div>
                                            </div>
        <!--                                    <div class="type_image_message hide">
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
                                                    <input type="text" class="form-control input-icon required" name="start_date" placeholder="Start Date" id="d_starts_date"/>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="control-label col-md-2"> Expiry Date: </label>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control input-icon" name="end_date" placeholder="Expiry Date" id="d_expiry_date"/>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="control-label col-md-2"> Image Link: </label>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control input-icon" name="image_link" placeholder="Image Link" id="image_link"/>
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
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <form role="form" method="post" class="form-horizontal" id="frmAddDefaultMessage" name="frmAddDefaultMessage" onsubmit="return false;" action="{{ action('Admin\MessagesController@anyDefaultAdd') }}" enctype="multipart/form-data">
                            <div class="form-wizard">
                                <div class="form-body">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="tab1">
                                            {{-- <div class="form-group">
                                                <label class="control-label col-md-2"> Message Type: <span class="redLabel"> *</span>
                                                </label>
                                                <div class="col-md-10 value">
        <!--                                            <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='message' name="type" checked="checked" value="1" data-fouc=""></span></div><span class="pt-7">Message</span></label>
                                                    </div>-->
                                                    <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='image' name="type" checked="checked" value="2" data-fouc=""></span></div><span class="pt-7">Image</span></label>
                                                    </div>
        <!--                                            <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='text-image' name="type"  value="3" data-fouc=""></span></div><span class="pt-7">Image + Message</span></label>
                                                    </div>-->
                                                </div>
                                            </div> --}}
        <!--                                    <div class="type_message hide">
                                                <div class="form-group">
                                                    <label class="control-label col-md-2"> Description: <span class="redLabel"> *</span></label>
                                                    <div class="col-md-4">
                                                        <textarea class="form-control input-icon required" name="description" placeholder="Use [CUSTOMER_NAME] for display customer name on dashboard." id="description" maxlength="255"></textarea>
                                                    </div>
                                                </div>
                                            </div>-->
                                            <input type="hidden" name="type" value="2">
                                            <div class="type_image ">
                                                <div class="form-group">
                                                    <label class="control-label col-md-2"> Upload Image: <span class="redLabel"> *</span></label>
                                                    <div class="col-md-4">
                                                        <button class="btn btn-default" type="button" id="image_default_file_trriger">Select Image</button>
                                                        <input name="image_default_file" id="image_default_file" type="file" class="hide"  />
                                                        <img src="" id="image_default_file_preview" class="hide" style="display: block; width: 200px; margin-top: 10px;">
                                                    </div>
                                                </div>
                                            </div>
        <!--                                    <div class="type_image_message hide">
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
                                                    <input type="text" class="form-control input-icon" name="image_link" placeholder="Image Link" id="image_link"/>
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

                                            <div class="form-group order_type hide">
                                                <label class="control-label col-md-2"> No of Orders: <span class="redLabel"> *</span></label>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control input-icon required" name="order_num" placeholder="No of orders" id="order_num"/>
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
    </div>
</div>

<script>
    $(document).ready(function () {
        $("#d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            startDate: new Date(),
            autoclose: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('#d_expiry_date').datepicker('setStartDate', startDate);
            $('#d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('#d_expiry_date').datepicker('setStartDate', null);
        }).datepicker("setDate", new Date());
        ;

        $("#d_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('#d_starts_date').datepicker('setEndDate', endDate);
            $('#d_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('#d_starts_date').datepicker('setEndDate', null);
        });

//        $('#customers').select2();
// Initialize
        $('.multiselect-toggle-selection').multiselect({
            enableFiltering: true,
            nonSelectedText: 'Select Customers!',
            includeSelectAllOption: true,
            enableCaseInsensitiveFiltering: true,
        });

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