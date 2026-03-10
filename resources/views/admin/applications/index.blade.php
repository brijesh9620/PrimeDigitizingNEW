@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{color:red;}
</style>
<div class="layout-px-spacing table-order-pagi-half">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{$title}}</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">Settings - Form Details - {{ $title }}</li>
            </ol>
        </nav>
    </div>
    <div class="row layout-top-spacing application-list" id="cancel-row">
        <div class="{{auth()->guard('admin')->user()->e_user_type == 'Admin'? 'col-xl-8 col-lg-8 col-md-8 col-sm-8' : 'col-xl-12 col-lg-12 col-md-12 col-sm-12'}} layout-spacing">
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

                <div class="table-responsive mb-4 order-applications">
                    <table class="table table-striped table-hover table-bordered display responsive nowrap" id="datatable_ajax">
                        <thead>
                            <tr role="row" class="heading">
                                <th class="no-sort"> 
                                    #
                                </th>
                                <th class="sorting_desc">
                                    Name
                                </th>
                                <th class="type">
                                    Type
                                </th>
                                <th class="type">
                                    Sequence No.
                                </th>
                                <th class="type no-sort">
                                    Image
                                </th>
                                <th class="type no-sort">
                                    Active Image
                                </th>
                                <th class="status">
                                    Status
                                </th>
                                <th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort">
                                    Actions
                                </th>
                            </tr>
                            <tr role="row" class="filter hide">
                                <!--                                <td rowspan="1" colspan="1">
                                                                    <input type="text" name="id" class="form-control form-filter input-sm"/>
                                                                </td>-->
                                <td rowspan="1" colspan="2">
                                    <input type="text" name="name" class="form-control form-filter"/>
                                </td>
                                <td class="type" rowspan="1" colspan="1">
                                    <div class="filter-selectpicker">
                                        <select class="form-filter selectpicker" id="type" name="type"  placeholder="Type" style="padding: 8px 30px 5px 14px;margin-top: 5px;">
                                            <option value="">Select</option>
                                            <option value="Embroidery">Embroidery</option>
                                            <option value="VectorArt">Vector Art</option>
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
                                <td class="status" rowspan="1" colspan="1">
                                    <div class="filter-selectpicker">
                                        <select class="form-filter selectpicker" id="is_active" name="is_active">
                                            <option value="">Select</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </td>
                                <td rowspan="1" class="actions" colspan="1">
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-outline-primary filter-submit "><i class="fa fa-search"></i> Search</button>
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
        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h4>Manage {{$title}}</h4>
                <div class="add-form" id="add-form">
                    <div class="table-responsive mb-4">
                        <form  action="{{action('Admin\OrderApplicationsController@store')}}" class="form-horizontal" id="frmAdd_new" method="POST" >
                            <input type="hidden" value="{{ action('Admin\OrderApplicationsController@getIndex') }}" name="redirect_url" id="redirect_url">
                            <div class="form-group">
                                <label for="inputAddress">Name <span class="text-danger"> *</span></label>
                                <input type="hidden" name="for" value="Application" id="request_for">
                                <input type="hidden" name="total_count" value="{{$application_count + 1}}" id="total_count">
                                <input type="hidden" name="app_type" value="" id="app_type">
                                <input type="text" class="form-control form-control-sm required" name="applicationname" value="" id="applicationname" placeholder="Application Name" />
                                @if ($errors->has('applicationname'))
                                <span class="help-block help-block-error" >{{ $errors->first('applicationname') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="type">Type <span class="text-danger"> *</span></label>
                                <select class="form-control form-control-sm required selectpicker" id="type" name="type"  placeholder="Type">
                                    <option value="">Select</option>
                                    <option value="Embroidery" @if(old('type', empty($record))) " "; @else @if($record->type == 'Embroidery') selected="selected"; @endif @endif>Embroidery</option>
                                    <option value="VectorArt" @if(old('type', empty($record))) " "; @else @if($record->type == 'VectorArt') selected="selected"; @endif @endif>VectorArt</option>
                                </select>
                                @if ($errors->has('type'))
                                <span class="help-block help-block-error" >{{ $errors->first('type') }}</span>
                                @endif  
                            </div>

                            <!-- <div class="form-group">
                                <label for="inputAddress">Sequence No. <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control form-control-sm required" name="sequence_no" value="" id="sequence_no" placeholder="Sequence No." />
                                @if ($errors->has('sequence_no'))
                                <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                                @endif 
                            </div> -->

                            <div class="form-group sequence_div user-type-dropdown" id="sequence_div">
                                <label for="type">Sequence No. <span class="text-danger"> *</span></label>
                                <select class="form-control form-control-sm required selectpicker" id="sequence_no" name="sequence_no"  placeholder="Type">
                                    <option value="">Select</option>
                                    @if($application_count > 0)
                                    @for ($i = 0; $i < $application_count; $i++)
                                    <option value="{{$i + 1 }}">{{$i + 1 }}</option>
                                    @endfor
                                    @endif
                                    <option value="{{$application_count + 1 }}">{{$application_count + 1 }}</option>
                                </select>
                                @if ($errors->has('sequence_no'))
                                <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                                @endif  
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Image (32x32)</label>
                                <div class="form-group file-input-button">
                                    <button class="btn btn-outline-primary" type="button" id="application_file_input_trriger" data-key="1">Select Image</button>
                                    <input name="v_image[]" id="v_image_1" type="file" class="hide v_image" multiple="" />
                                    <div id="v_image_preview">
                                    </div>
                                </div>
                                @if ($errors->has('v_image'))
                                <span class="help-block help-block-error" >{{ $errors->first('v_image') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Active Image (32x32)</label>
                                <div class="form-group file-active-input-button">
                                    <button class="btn btn-outline-primary" type="button" id="application_active_file_input_trriger" data-key="1">Select Image</button>
                                    <input name="v_active_image[]" id="v_active_image_1" type="file" class="hide v_active_image" multiple="" />
                                    <div id="v_active_image_preview">
                                    </div>
                                </div>
                                @if ($errors->has('v_active_image'))
                                <span class="help-block help-block-error" >{{ $errors->first('v_active_image') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputState">Status <span class="text-danger"> *</span></label>
                                <!-- <select class="form-control form-control-sm input-icon required selectpicker" id="is_active" name="is_active" placeholder="Status">
                                    <option value="">Select</option>
                                    <option value="1" @if(old('is_active', empty($record))) " "; @else @if($record->is_active == '1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                    <option value="0" @if(old('is_active', empty($record))) " "; @else @if($record->is_active == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                                </select> -->
                                <div class="form-group">
                                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                        <input type="checkbox" name="is_active" class="customer_sew_out switch" id="is_active" checked="checked">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                @if ($errors->has('is_active'))
                                <span class="help-block help-block-error" >{{ $errors->first('is_active') }}</span>
                                @endif  
                            </div>
                            <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                            <button type="button" class="btn btn-outline-danger mt-3" id="reset_form">Cancel</button>
                        </form>
                    </div>
                </div>
                <div class="edit-form" id="edit-form">
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'order-applications/list-ajax';
        TableAjax.init(url);

    });

    $(document).on('change', '#type', function () {
        var value = $(this).val();
        if(value == "Embroidery") {
            $("#app_type").val(value);
            $('.sequence_div').removeClass('hide');
            $("#sequence_no").addClass('required');
        } else if (value == "VectorArt") {
            $("#app_type").val(value);
            $('.sequence_div').addClass('hide');
            $("#sequence_no").removeClass('required');
        }
    });

    $(document).on('change', '#application_status', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}order-applications/edit-status/' + id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, is_active: status},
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
</script>

<script>
    var key = '';
    var fileIdCounter = 0;
    var activefileIdCounter = 0;
    var attachmentFiles = [];
    var activeFiles = [];
    var names = [];
    var active_names = [];
    $(document).ready(function() {
        $('#application_file_input_trriger').click(function() {
            key = $(this).attr('data-key');
            $(document).find('#v_image_'+key).trigger('click');
        });
        $(document).on('change', '.v_image', function () {
            var html = '';
            for (var i = 0; i < $(this).get(0).files.length; ++i) {
                var file = $(this).get(0).files[i];
                if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                    if($.inArray(file.name, names) !== -1) {
                        toastr.error(file.name + ' is already upload.', 'Error!');
                    } else {
                        var fileId = 'file' + fileIdCounter;
                        var filename = file.name;
                        attachmentFiles.push({
                            id: fileId,
                            file: file
                        });
                        fileIdCounter++;
                        $(this).closest('div').find('.help-block-error').remove();
                        var reader = new FileReader();
                        reader.fileName = file.name;
                        reader.fileId = fileId;
                        reader.onload = function(e) {
                            var html = '<div class="att-img-preview margin-top-5"><img src="'+e.target.result+'" style="display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;"><span class="attach-img-name ml-1">' + e.target.fileName + '</span><a href="javascipt:void(0);" class="remove-attach-img ml-4" id="' + e.target.fileId + '" data-fileid="' + e.target.fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a>';
                            $("#v_image_preview").append(html);
                        }
                        reader.readAsDataURL(file);
                        var count = parseInt(key) + 1;
                        $('.file-input-button').append('<input name="v_image[]" id="v_image_'+count+'" type="file" class="hide v_image" multiple="" />');
                        $("#application_file_input_trriger").attr('data-key',count);
                        names.push($(this).get(0).files[i].name);
                    }
                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    $("#login_img_preview").empty();
                    $('#v_banner_image').val('');
                    return false;
                }
            }
        });

        $(this).on("click", ".remove-attach-img", function (e) {
            e.preventDefault();
            var fileId = $(this).parent().children("a").data("fileid");
            for (var i = 0; i < attachmentFiles.length; ++i) {
                if (attachmentFiles[i].id === fileId) {
                    attachmentFiles.splice(i, 1);
                    names.splice(i, 1);
                }
            }

            $(this).parent().remove();
        });

        $(this).on("click", ".remove-active-img", function (e) {
            e.preventDefault();
            var fileId = $(this).parent().children("a").data("fileid");
            for (var i = 0; i < activeFiles.length; ++i) {
                if (activeFiles[i].id === fileId) {
                    activeFiles.splice(i, 1);
                    active_names.splice(i, 1);
                }
            }

            $(this).parent().remove();
        });

        $('#application_active_file_input_trriger').click(function() {
            key = $(this).attr('data-key');
            $(document).find('#v_active_image_'+key).trigger('click');
        });
        $(document).on('change', '.v_active_image', function () {
           
            for (var i = 0; i < $(this).get(0).files.length; ++i) {
                var file = $(this).get(0).files[i];
                if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                    if($.inArray(file.name, active_names) !== -1) {
                        toastr.error(file.name + ' is already upload.', 'Error!');
                    } else {
                        var fileId = 'file' + activefileIdCounter;
                        activeFiles.push({
                            id: fileId,
                            file: file
                        });
                        activefileIdCounter++;
                        
                        $(this).closest('div').find('.help-block-error').remove();
                        var reader = new FileReader();
                        reader.fileName = file.name;
                        reader.fileId = fileId;
                        reader.onload = function(e) {
                            var html = '<div class="att-img-preview margin-top-5"><img src="'+e.target.result+'" style="background-color:#000; display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;"><span class="attach-img-name ml-1">' + e.target.fileName + '</span><a href="javascipt:void(0);" class="remove-active-img ml-4" id="' + e.target.fileId + '" data-fileid="' + e.target.fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a></div>';
                            $("#v_active_image_preview").append(html);
                        }
                        var count = parseInt(key) + 1;
                        $('.file-active-input-button').append('<input name="v_active_image[]" id="v_active_image_'+count+'" type="file" class="hide v_active_image" multiple="" />');
                        $("#application_active_file_input_trriger").attr('data-key',count);
                        reader.readAsDataURL(file);
                        active_names.push($(this).get(0).files[i].name);
                    }
                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    $("#login_img_preview").empty();
                    $('#v_banner_image').val('');
                    return false;
                }
               
            }
        });
    });
</script>
<script type="text/javascript">
    $(document).on('click', '.remove_sample', function(){
        var btn = $(this);
        var image_no = $(this).attr('rel');
        var url = $(this).data('href');
        var order_id = $(this).data('id');
        var image_type = $(this).data('type');
        bootbox.confirm('Are you sure you want to do this? ', function(confirmed) {
            if (confirmed) {
                $.post(url, {'order_id':order_id, 'image_type':image_type, 'image_no':image_no}, function(data) {
                    if ($.trim(data) == 'FALSE') {
                        toastr.error('Please try again later.', 'Error!');
                    } else {
                        $(btn).parent().remove();
                    }
                });
            }
        });
    });
</script>
@stop
