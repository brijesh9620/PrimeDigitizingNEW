@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{color:red;}
</style>
<div class="layout-px-spacing table-order-pagi-half">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">Settings - {{ $title }} </li>
            </ol>
        </nav>
    </div>
    <div class="row layout-top-spacing" id="cancel-row">
        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h4>{{ $title }} List</h4>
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

                <div class="table-responsive mb-4">
                    <table class="table table-striped table-hover table-bordered display responsive nowrap text-center" id="datatable_ajax">
                        <thead>                
                            <tr role="row" class="heading">
                                <th class="no-sort" width="50%">
                                    Image
                                </th>
                                <th>
                                    Status
                                </th>

                                <th class="actions no-sort">
                                    Actions
                                </th>
                            </tr>
                            <tr role="row" class="filter hide">
                                    
                                <td rowspan="1" colspan="1">

                                </td>
                                <td rowspan="1" colspan="1">
                                    <div class="filter-selectpicker">
                                        <select class="form-filter selectpicker" id="e_status" name="e_status">
                                            <option value="">Select</option>
                                            <option value="1">{{ACTIVE_STATUS}}</option>
                                            <option value="0">{{INACTIVE_STATUS}}</option>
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
        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h4>Manage Login Image</h4>
                <div class="add-form" id="add-form">
                    <div class="table-responsive mb-4">
                        <form  action="{{action('Admin\LoginImagesController@anyAdd')}}" class="form-horizontal" id="frmAdd_new" method="POST" enctype="multipart/form-data">
                            <input type="hidden" value="{{ action('Admin\BannersController@getIndex') }}" name="redirect_url" id="redirect_url">
                            <div class="form-group">
                                <label for="inputAddress"> Image <span class="text-danger"> *</span></label>
                                <input type="hidden" name="for" value="Login image" id="request_for">
                                <div class="form-group file-input-button">
                                    <button class="btn btn-outline-primary" type="button" id="login_image_trriger" data-key="1">Select Image</button>
                                    <input name="v_banner_image[]" id="v_banner_image_1" type="file" class="required hide v_banner_image" multiple="" />
                                    <div id="login_img_preview">
                                    </div>
                                </div>
                                @if ($errors->has('v_banner_image'))
                                <span class="help-block help-block-error" >{{ $errors->first('v_banner_image') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputState">Status <span class="text-danger"> *</span></label>
                                {{-- <select class="form-control form-control-sm input-icon required selectpicker" id="v_status" name="v_status" placeholder="Status">
                                    <option value="">Select</option>
                                    <option value="1" @if(old('v_status', empty($record))) " "; @else @if($record->e_status == '1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                    <option value="0" @if(old('v_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                                </select> --}}
                                <div class="form-group">
                                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                        <input type="checkbox" name="v_status" class="customer_sew_out switch" id="v_status" checked="checked">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                @if ($errors->has('v_status'))
                                <span class="help-block help-block-error" >{{ $errors->first('v_status') }}</span>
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
    </div>
</div>
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'login-images/list-ajax';
        TableAjax.init(url, [1, "desc"]);
        $("#datatable_ajax_filter").hide();
    });

    $(document).on('change', '#change_status_image', function() {
        var status = '';
        if($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}login-images/edit-status/'+id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type:'POST',
            url:url,
            data:{_token:token ,e_status:status},
            success:function(data) {
                if($.trim(data) == "TRUE") {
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
    var attachmentFiles = [];
    var names = [];
    $(document).ready(function() {
        $('#login_image_trriger').click(function() {
            key = $(this).attr('data-key');
            $(document).find('#v_banner_image_'+key).trigger('click');
        });
        $(document).on('change', '.v_banner_image', function () {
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
                            var html = '<div class="att-img-preview margin-top-5"><img src="'+e.target.result+'" style="display: inline-block; max-width: 50px;max-height: 100px; margin-top: 10px;  margin-left: 10px;"><span class="attach-img-name ml-1">' + e.target.fileName + '</span><a href="javascipt:void(0);" class="remove-attach-img ml-4" id="' + e.target.fileId + '" data-fileid="' + e.target.fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a>';
                            $("#login_img_preview").append(html);
                            //$('#banner_img_preview').attr('src', e.target.result).removeClass('hide');
                        }
                        var count = parseInt(key) + 1;
                        $('.file-input-button').append('<input name="v_banner_image[]" id="v_banner_image_'+count+'" type="file" class="hide v_banner_image" multiple="" />');
                        $("#login_image_trriger").attr('data-key',count);
                        reader.readAsDataURL(file);
                        names.push(file.name);
                    }
                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    $("#login_img_preview").empty();
                    //$('#banner_img_preview').attr('src', '').addClass('hide');
                    $('#v_banner_image').val('');
                    return false;
                }
            }
            //console.log(names);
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
    });
</script>
@stop