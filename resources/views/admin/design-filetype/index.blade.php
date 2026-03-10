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
                                Type
                            </th>
                            <th>
                                Status
                            </th>
                            <th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            <td rowspan="1" colspan="2">
                                <input type="name" name="name" class="form-control form-filter input-sm"/>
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
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="design_type" name="design_type">
                                        <option value="">Select</option>
                                        <option value="Embroidery">Embroidery</option>
                                        <option value="Vector Art">Vector Art</option>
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
                    <form  action="{{action('Admin\DesignFileTypeController@store')}}" class="form-horizontal" id="frmAdd_new" method="POST" >
                        <input type="hidden" value="{{ action('Admin\DesignFileTypeController@getIndex') }}" name="redirect_url" id="redirect_url">
                        <input type="hidden" name="for" value="Design File Type" id="request_for">
                        <div class="form-group">
                            <label for="inputAddress">Name <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control required form-control-sm" name="name" placeholder="Name" id="name">
                            @if ($errors->has('name'))
                            <span class="help-block help-block-error" >{{ $errors->first('name') }}</span>
                            @endif 
                        </div>
                        <div class="form-group">
                            <label>
                                Design Type <span class="text-danger"> *</span>
                            </label>
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="radio" class="new-control-input switch required-least-one design_type" name="design_type" id="embroidery" value="Embroidery" groupid="design_type" checked="checked">
                                            <span class="new-control-indicator "></span>Embroidery
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="radio" class="new-control-input switch design_type" name="design_type" id="vector_art" value="Vector Art" groupid="design_type">
                                            <span class="new-control-indicator"></span>Vector Art
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputState">Status <span class="text-danger"> *</span></label>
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
{{-- <div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="row">
            <div class="col-md-12">
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="page-title caption"><strong><i class="icon-users"></i> {{ $title }}</strong></div>
<div class="actions">
    <a class="btn blue-madison btn-circle" href="{{ ADMIN_URL }}design-file-type/add">
        <i class="fa fa-plus"></i>
        <span class="hidden-480">Add Stitch File</span>
    </a>
</div>
</div>
</div>
<div class="alert alert-success display-hide" id="status_success">
    <span class="close" data-close="alert"></span>
    Status changed successfully.
</div>
<div class="alert alert-danger display-hide" id="status_error">
    <span class="close" data-close="alert"></span>
    You have some form errors. Please check below.
</div>
<div class="portlet-body">
    <div class="table-container ">
        @if(Session::has('success-message'))
        <div class="Metronic-alerts alert alert-success fade in">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
            <i class="fa-lg fa fa-check "></i>
            <span class="message">{!!Session::get('success-message')!!}</span>
        </div>
        @endif
        @if(Session::has('error-message'))
        <div class="Metronic-alerts alert alert-danger fade in">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
            <i class="fa-lg fa fa-close "></i>
            <span class="message">{!!Session::get('error-message')!!}</span>
        </div>
        @endif

        <div class="table-actions-wrapper">
            <span></span>
            <select class="table-group-action-input form-control input-inline input-small input-sm">
                <option value="">Select...</option>
                <option value="{{ACTIVE_STATUS}}">{{ACTIVE_STATUS}}</option>
                <option value="{{INACTIVE_STATUS}}">{{INACTIVE_STATUS}}</option>
                @if($auth_user->e_user_type == 'Admin')
                <option value="Delete">Delete</option>
                @endif
            </select>
            <button class="btn btn-sm blue-madison table-group-action-submit btn-circle" id="bulk_action"><i class="fa fa-check"></i> Submit</button>
            <input type="hidden"  class="table-group-action-url" value=""/>
        </div>
        <table class="table table-striped table-hover table-bordered" id="datatable_ajax">
            <thead>
                <tr role="row" class="heading">
                    <th style="padding-right: 0px; background-image: none ! important;" class="actions no-sort"><input type="checkbox" class="group-checkable" /></th>
                    <th width="70">
                        ID
                    </th>
                    <th>
                        Text
                    </th>
                    <th>
                        Status
                    </th>
                    <th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort">
                        Actions
                    </th>
                </tr>
                <tr role="row" class="filter">
                    <td rowspan="1" colspan="1">
                    </td>
                    <td rowspan="1" colspan="1">
                        <input type="text" name="id" class="form-control form-filter input-sm"/>
                    </td>
                    <td rowspan="1" colspan="1">
                        <input type="text" name="text" class="form-control form-filter input-sm"/>
                    </td>
                    <td rowspan="1" colspan="1">
                        <select class="form-control form-filter input-sm filter" id="is_active" name="is_active">
                            <option value="">Select</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </td>
                    <td rowspan="1" class="actions" colspan="1">
                        <div class="margin-bottom-5">
                            <button class="btn btn-sm blue-madison filter-submit margin-bottom btn-circle"><i class="fa fa-search"></i> Search</button>
                            <button class="btn btn-sm default filter-cancel btn-circle"><i class="fa fa-times"></i> Reset</button>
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
</div>
</div>
</div> --}}
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'design-file-type/list-ajax';
        TableAjax.init(url);
    });

    $(document).on('change', '#status', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}design-file-type/edit-status/' + id;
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
@stop
