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
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}price">Price Settings</a></li>
        <li class="breadcrumb-item active"  aria-current="page"> {{ $title }}</li>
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
                                Name
                            </th>
                            <th>
                                Description
                            </th>
                            <th>
                                No. of Orders
                            </th>
                            <th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            <td rowspan="1" colspan="2">
                                <input type="text" name="name" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="description" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="number" name="no_of_orders" class="form-control form-filter input-sm"/>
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
                    <form  action="{{action('Admin\CustomerPriceSettingsController@store')}}" class="form-horizontal" id="frmAdd_new" method="POST" >
                        <input type="hidden" value="{{ action('Admin\CustomerPriceSettingsController@getIndex') }}" name="redirect_url" id="redirect_url">
                        <input type="hidden" name="for" value="Customer Price Settings" id="request_for">
                        <div class="form-group">
                            <label for="inputAddress">Name <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control required form-control-sm" name="name" placeholder="Name" id="name">
                            @if ($errors->has('name'))
                            <span class="help-block help-block-error" >{{ $errors->first('name') }}</span>
                            @endif 
                        </div>
                        <div class="form-group">
                            <label>Description <span class="text-danger"> *</span> </label>
                            <input type="text" class="form-control required form-control-sm" name="description" placeholder="Description" id="description">
                            @if ($errors->has('description'))
                            <span class="help-block help-block-error" >{{ $errors->first('description') }}</span>
                            @endif 
                        </div>
                        <div class="form-group">
                            <label>No. of Orders <span class="text-danger"> *</span></label>
                            <input type="number" class="form-control required form-control-sm" name="no_of_orders" placeholder="No. of Orders" id="no_of_orders">
                            @if ($errors->has('no_of_orders'))
                            <span class="help-block help-block-error" >{{ $errors->first('no_of_orders') }}</span>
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
        var url = ADMIN_URL + 'customer-price-settings/list-ajax';
        TableAjax.init(url);
    });
</script>
@stop
