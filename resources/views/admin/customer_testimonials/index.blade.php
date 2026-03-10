@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{
        color:red;
    }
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
                                Customer_name
                            </th>
                            <th class="type no-sort">
                                Image
                            </th>
                            <th class="type">
                                text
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
                            <td rowspan="1" colspan="1">

                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="text" class="form-control form-filter"/>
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
                    <form  action="{{action('Admin\TestimonialsController@store')}}" class="form-horizontal" id="frmAdd_new" method="POST" >
                        <input type="hidden" value="{{ action('Admin\TestimonialsController@getIndex') }}" name="redirect_url" id="redirect_url">
                        <div class="form-group">
                            <label for="inputAddress">Customer name <span class="text-danger"> *</span></label>
                            <input type="hidden" name="for" value="Testimonials" id="request_for">
                            {{-- <input type="hidden" name="total_count" value="{{$application_count + 1}}" id="total_count"> --}}
                            {{-- <input type="hidden" name="app_type" value="" id="app_type"> --}}
                            <input type="text" class="form-control form-control-sm required" name="customer_name" value="" id="customername" placeholder="Customer name" />
                            @if ($errors->has('customer_name'))
                            <span class="help-block help-block-error" >{{ $errors->first('customer_name') }}</span>
                            @endif 
                        </div>

                        <div class="form-group">
                            <label for="type">Text <span class="text-danger"> *</span></label>
                            <textarea type="text" class="form-control form-control-sm required" name="text" value="" id="text" placeholder="Text" rows="3"></textarea>
                            @if ($errors->has('type'))
                            <span class="help-block help-block-error" >{{ $errors->first('text') }}</span>
                            @endif  
                        </div>

                        <div class="form-group">
                            <label for="inputAddress">Image<span class="text-danger"> *</span></label>
                            <div class="form-group">
                                <button class="btn btn-outline-primary" type="button" id="image_upload_btn">Select Image</button>
                                <input name="v_image" id="v_image" type="file" class="hide required"  /><br>
                                <img src="" id="image_preview" class="hide" style="display: block; width: 200px; margin-top: 10px;">
                            </div>
                            @if ($errors->has('v_image'))
                            <span class="help-block help-block-error" >{{ $errors->first('v_image') }}</span>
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
<div class="modal fade" id="messagebox" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Message</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body" id="message-body">
            </div>
            <div class="modal-footer">
                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                {{-- <a type="button" href="javascript:;" id="reply_message" edit-url="' . ADMIN_URL . 'contact_us/reply/' . $hashids->encode($val['id']) . '" rel="' . $hashids->encode($val['id']) . '" class="btn btn-primary reply_message_popup_button" title="Reply">Replay</a> --}}
            </div>
        </div>
    </div>
</div>  
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'customer-testimonials/list-ajax';
        TableAjax.init(url);

    });

    // $(document).on('change', '#type', function () {
    //     var value = $(this).val();
    //     if(value == "Embroidery") {
    //         $("#app_type").val(value);
    //         $('.sequence_div').removeClass('hide');
    //         $("#sequence_no").addClass('required');
    //     } else if (value == "VectorArt") {
    //         $("#app_type").val(value);
    //         $('.sequence_div').addClass('hide');
    //         $("#sequence_no").removeClass('required');
    //     }
    // });

    $(document).on('change', '#application_status', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}customer-testimonials/edit-status/' + id;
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
    $(document).ready(function () {
        $('#application_file_input_trriger').click(function () {
            key = $(this).attr('data-key');
            $(document).find('#v_image_' + key).trigger('click');
        });
        $(document).on('click', '#image_upload_btn', function () {
            $('#v_image').trigger('click');
        });

        $(document).on('change', '#v_image', function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.onload = function (e) {
                    if ($("#add-form").is(":visible")) {
                        $('#add-form #image_preview').attr('src', e.target.result).removeClass('hide');
                    } else {
                        $('#edit-form #image_preview').attr('src', e.target.result).removeClass('hide');
                    }
                }
                reader.readAsDataURL(file);

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $('#image_preview').attr('src', '').addClass('hide');
                $('#v_image').val('');
                return false;
            }
        });

        $(document).on('click', '#image_edit_upload_btn', function () {
            $('#v_edit_image').trigger('click');
        });
        $(document).on('change', '#v_edit_image', function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#image_edit_preview').attr('src', e.target.result).removeClass('hide');
                }
                reader.readAsDataURL(file);

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $('#image_preview').attr('src', '').addClass('hide');
                $('#v_edit_image').val('');
                return false;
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
        $(document).on("click", ".read-more-show", function (e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            $.ajax({
                type: "get",
                url: "customer-testimonials/get-message",
                data: {'id': id},
                success: function (response) {
                    if ($.trim(response) == 'FALSE') {

                    } else {
                        $('#message-body').html(nl2br(response.records.text));
                        // $('#message-body').append(nl2br(response.attachment_html));
                        // if(response.records.t_reply_content == null || response.records.t_reply_content == ''){
                        //     $('.reply_message_popup_button').show();
                        // }else{
                        //     $('.reply_message_popup_button').hide();
                        // }
                        $('#exampleModalLabel').html('Text');
                        $('#messagebox').modal('show');
                        // $('.reply_message_popup_button').attr('edit-url', ADMIN_URL + 'customer-testimonials/reply/' + id);
                        $('.reply_message_popup_button').attr('rel', '"' + id + '"');
                    }
                }
            });
        });
    });
</script>
<script type="text/javascript">
    $(document).on('click', '.remove_sample', function () {
        var btn = $(this);
        var image_no = $(this).attr('rel');
        var url = $(this).data('href');
        var order_id = $(this).data('id');
        var image_type = $(this).data('type');
        bootbox.confirm('Are you sure you want to do this? ', function (confirmed) {
            if (confirmed) {
                $.post(url, {'order_id': order_id, 'image_type': image_type, 'image_no': image_no}, function (data) {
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
