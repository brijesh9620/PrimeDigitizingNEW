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
                <li class="breadcrumb-item active"  aria-current="page">Settings - {{ $title }}</li>
            </ol>
        </nav>
</div>
<div class="row layout-top-spacing" id="cancel-row">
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
            <div class="table-responsive mb-4">
                <div class="table-actions-wrapper">
                    <input type="hidden"  class="table-group-action-url" value="<?php
                    echo
                    ADMIN_URL . 'art-vectors/bulk-action';
                    ?>"/>
                </div>
                <table class="table table-striped table-hover table-bordered display responsive nowrap" id="datatable_ajax">
                    <thead>
                        <tr role="row" class="heading">
                            <th class="no-sort" width="3%">
                                #
                            </th>
                            <th class="no-sort">
                                Image
                            </th>
                            <th>
                                Type
                            </th>
                            <th>
                                Landing Page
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

                            </td>
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="e_table_image_type" name="e_image_type">
                                        <option value="">Select</option>
                                        <option value="embroidery">Embroidery</option>
                                        <option value="vector">Vector</option>
                                        <option value="hall_of_fame">Hall of fame</option>
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="landing_page_status" name="landing_page_status">
                                        <option value="">Select</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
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
                                    <button class="btn btn-sm btn-outline-primary delete_multiple" id="bulk_action" delete-url="{{ADMIN_URL}}art-vectors/bulk-action"><i class="fa fa-times"></i> Delete</button>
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
                    <form  action="{{action('Admin\ArtVectorsController@anyAdd')}}" class="form-horizontal" id="frmAdd_new" method="POST" enctype="multipart/form-data">
                        <input type="hidden" value="{{ action('Admin\ArtVectorsController@getIndex') }}" name="redirect_url" id="redirect_url">
                        <div class="form-group">
                            <label for="inputAddress">Vector Image (260x220)<span class="text-danger"> *</span></label>
                            <input type="hidden" name="for" value="Art vector" id="request_for">
                            <input type="hidden" name="art_type_total" value="" id="art_type_total">
                            <div class="form-group file-input-button">
                                <button class="btn btn-outline-primary" type="button" id="vector_file_input_trriger" data-key="1">Select Image</button>
                                <input name="v_vector_img[]" id="v_vector_img_1" type="file" class="required hide v_vector_img" multiple="" style="display: none" /><br>
                                <div id="art_img_preview">
                                </div>
                                <!-- <img src="" id="banner_img_preview" class="hide" style="display: none; width: 200px; margin-top: 10px;"> -->
                            </div>
                            @if ($errors->has('v_vector_img'))
                            <span class="help-block help-block-error" >{{ $errors->first('v_vector_img') }}</span>
                            @endif 
                        </div>

                        <div class="form-group">
                            <label for="type">Image Type <span class="text-danger"> *</span></label>
                            <select class="form-control form-control-sm input-icon required selectpicker" id="e_image_type" name="e_image_type"  placeholder="user type">
                                <option value="">Select</option>
                                <option value="embroidery">Embroidery</option>
                                <option value="vector">Vector</option>
                                <option value="hall_of_fame">Hall of fame</option>
                            </select> 
                            @if ($errors->has('e_image_type'))
                            <span class="help-block help-block-error" >{{ $errors->first('e_image_type') }}</span>
                            @endif                                 
                        </div>

                        <div class="form-group">
                            <label for="inputState">Show on Landing page <span class="text-danger"> *</span></label>
                            <div class="form-group">
                                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                    <input type="checkbox" name="landing_page" class="customer_sew_out switch required" id="landing_page">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            @if ($errors->has('landing_page'))
                            <span class="help-block help-block-error" >{{ $errors->first('landing_page') }}</span>
                            @endif 
                        </div>
                        
                        <div class="form-group">
                            <label for="inputState">Status <span class="text-danger"> *</span></label>
                            <!-- <select class="form-control form-control-sm input-icon required selectpicker" id="v_status" name="v_status" placeholder="Status">
                                <option value="">Select</option>
                                <option value="1" @if(old('e_status', empty($record))) " "; @else @if($record->v_status == '1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                <option value="0" @if(old('e_status', empty($record))) " "; @else @if($record->v_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                            </select> -->
                            <div class="form-group">
                                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                    <input type="checkbox" name="v_status" class="customer_sew_out switch required" id="v_status" checked="checked">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            @if ($errors->has('v_status'))
                            <span class="help-block help-block-error" >{{ $errors->first('v_status') }}</span>
                            @endif  
                        </div>

                        <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                        <button type="button" class="btn btn-outline-danger mt-3 cancel_btn" id="reset_form">Cancel</button>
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
        var url = ADMIN_URL + 'art-vectors/list-ajax';
        TableAjax.init(url);
    });

    $(document).on('change', '#change_art_status', function() {
        var status = '';
        if($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}art-vectors/edit-status/'+id;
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

    $(document).on('change', '#change_landing_art_status', function() {
        var status = '';
        if($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}art-vectors/edit-landing-status/'+id;
        var token = '<?php echo csrf_token() ?>';
        var btn = $(this);
        $.ajax({
            type:'POST',
            url:url,
            data:{_token:token ,e_status:status},
            success:function(data) {
                if($.trim(data) == "TRUE") {
                    toastr.success('Status changed successfully', 'Success!');
                } else if($.trim(data.msg) == "COUNT_FALSE") {
                    toastr.error('Already '+data.total+' images are actived', 'Error!');
                    $(btn).prop('checked', false);
                } else {
                    toastr.error('You have some form errors. Please check below', 'Error!');
                    $(btn).prop('checked', false);
                }
            }
        });
    });

    $(document).on('change', '#e_image_type', function() {
        $("#landing_page").prop('checked', false);
        $("#landing_page").attr('disabled', 'disabled');
        var value = $(this).val();
        var token = '<?php echo csrf_token() ?>';
        var url = '{{ ADMIN_URL }}landing-page-art';
        $.ajax({
            type:'POST',
            url:url,
            data:{_token:token ,value:value},
            success:function(data) {
                $("#art_type_total").val(data);
                $("#landing_page").removeAttr('disabled');
            }
        });
    });

    $(document).on('change', '#landing_page', function() {
        var total = $("#art_type_total").val();
        var type = $("#e_image_type").val();
        if(type == "hall_of_fame") {
            if(total >= HALL_OF_FAME_ALLOWED) {
                toastr.error('Only '+HALL_OF_FAME_ALLOWED+' Hall of Fame images are allowed!', 'Error!');
                $(this).prop('checked', false);
            }
        } else if(type == "vector") {
            if(total >= VECTOR_ALLOWED) {
                toastr.error('Only '+VECTOR_ALLOWED+' Vector images are allowed!', 'Error!');
                $(this).prop('checked', false);
            }
        } else if(type == "embroidery") {
            if(total >= EMB_ALLOWED) {
                toastr.error('Only '+EMB_ALLOWED+' Embroidery images are allowed!', 'Error!');
                $(this).prop('checked', false);
            }
        }
        
    });

</script>
<script>
    var key = '';
    var fileIdCounter = 0;
    var attachmentFiles = [];
    var names = [];
    $(document).ready(function () {
        var uploadFiles = [];
        $(document).on('click', '#vector_file_input_edit_trriger', function () {
            $('#v_vector_edit_img').trigger('click');
        });

        $(document).on('change', '#v_vector_edit_img', function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#banner_img_edit_preview').attr('src', e.target.result).removeClass('hide');
                }
                reader.readAsDataURL(file);

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $('#banner_img_edit_preview').attr('src', '').addClass('hide');
                $('#v_vector_edit_img').val('');
                return false;
            }
        });

        $(document).on('click', '#vector_file_input_trriger', function () {
            key = $(this).attr('data-key');
            $(document).find('#v_vector_img_'+key).trigger('click');
        });

        $('#designer_file_input_trriger').click(function () {
            $('#v_design_file').trigger('click');
        });

        $(document).on('change', '.v_vector_img', function () {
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
                        $(this).closest('div').find('#banner_img_preview').removeClass('hide');
                        var reader = new FileReader();
                        reader.fileName = file.name;
                        reader.fileId = fileId;
                        reader.onload = function (e) {
                            var html = '<div class="att-img-preview margin-top-5"><img src="'+e.target.result+'" style="display: inline-block; max-width: 50px; max-height: 100px; margin-top: 10px;  margin-left: 10px;"><span class="attach-img-name ml-1">' + e.target.fileName + '</span><a href="javascipt:void(0);" class="remove-attach-img ml-4" id="' + e.target.fileId + '" data-fileid="' + e.target.fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a>';
                            $("#art_img_preview").append(html);
                            
                            //$('#banner_img_preview').attr('src', e.target.result).show();
                        }
                        var count = parseInt(key) + 1;
                        $('.file-input-button').append('<input name="v_vector_img[]" id="v_vector_img_'+count+'" type="file" class="hide v_vector_img" multiple="" style="display: none" />');
                        $("#vector_file_input_trriger").attr('data-key',count);
                        uploadFiles.push($(this).get(0).files[i]);
                        reader.readAsDataURL(file);
                        names.push(file.name);
                    }

                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    $('#banner_img_preview').attr('src', '').hide();
                    $('#v_vector_img').val('');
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
                $('.price-div').hide();
                $('.price-div #d_price').removeClass('required');
            } else {
                $('.price-div').show();
                $('.price-div #d_price').addClass('required');
            }
        });

    })
</script>
@stop
