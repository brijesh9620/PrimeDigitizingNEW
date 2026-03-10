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
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">Settings - Sewout - {{ $title }}</li>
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
                    <table class="table table-striped table-hover table-bordered display responsive nowrap" id="datatable_ajax">
                        <thead>
                            <tr role="row" class="heading">
                                <th class="actions no-sort">
                                    #
                                </th>
                                <th>
                                    Text
                                </th>
                                <th>
                                    Application
                                </th>
                                <th>
                                    Status
                                </th>
                                <th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort">
                                    Actions
                                </th>
                            </tr>
                            <tr role="row" class="filter hide">
                                <td rowspan="1" colspan="1">
                                    <input type="text" name="text" class="form-control form-filter input-sm"/>
                                </td>
                                <td rowspan="1" colspan="2">
                                    <div class="filter-selectpicker">
                                        <select class="form-filter selectpicker" id="type" name="type">
                                            <option value="">Select</option>
                                            @foreach($mixApplication as $key => $value)
                                            <option value="{{ $value['value'] }}" >{{ $value['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </td>
                                <td rowspan="1" colspan="1">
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
                    <div class="mb-4">
                        <form  action="{{action('Admin\SewoutController@store')}}" class="form-horizontal" id="frmAdd_new" method="POST" >
                            <input type="hidden" value="{{ action('Admin\SewoutController@getIndex') }}" name="redirect_url" id="redirect_url">
                            <div class="form-group">
                                <label for="country">Application <span class="text-danger">*</span></label>
                                <div class="customers-boxs">
                                    <select class="selectpicker form-control required" multiple data-actions-box="true" data-selected-text-format="count > 1" id="i_application_id" name="i_application_id[]" placeholder="Application">
                                        @foreach($mixApplication as $key => $val)
                                        <option value="{{$val['value']}}">{{ $val['label'] }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('i_application_id'))
                                    <span class="help-block help-block-error" >{{ $errors->first('i_application_id') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputAddress">Text <span class="text-danger"> *</span></label>
                                <input type="hidden" name="for" value="Sewout" id="request_for">
                                <input type="text" class="form-control form-control-sm required" name="name" placeholder="Text" id="text" >
                                @if ($errors->has('text'))
                                <span class="help-block help-block-error" >{{ $errors->first('text') }}</span>
                                @endif 
                            </div>
                            <div class="form-group">
                                <label for="inputState">Status <span class="text-danger"> *</span></label>
                                <div class="form-group">
                                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                        <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="is_active" checked="checked">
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
                <h5 class="modal-title" id="exampleModalLabel"><span class="header_name">Applications <span class="btn btn-outline-dark p-0 total_customer_count"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body" id="message-body">

            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-danger" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'sewout/list-ajax';
        TableAjax.init(url);
    });

    $(document).on('change', '#e_status', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}sewout/edit-status/' + id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, e_status: status},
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
    $(document).on("click", ".read-more-show", function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        var type = $(this).attr('data-type');
        if ($.trim(type) == "customers") {
            $(".total_customer_count").text('Customers');
        } else {
            $(".total_customer_count").text('Applications');
        }
        $(".total_customer_count").text($(this).attr('data-total'));
        $.ajax({
            type: "get",
            url: "sewout/get-applications",
            data: {id: id, type: type},
            success: function (response) {
                if ($.trim(response) == 'FALSE') {
                    toastr.error('Please try again later.', 'error!');
                } else {
                    $('#message-body').html(response);
                    $('#messagebox').modal('show');
                }
            }
        });
    });
</script>
@stop
