@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{color:red;}
</style>
<div class="layout-px-spacing table-order-pagi-full">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">Users - Login Logs - {{ $title }}</li>
            </ol>
        </nav>
    </div>
    <div class="row layout-top-spacing" id="cancel-row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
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
                    <table class="table table-striped table-hover table-bordered display responsive nowrap" id="datatable_ajax">
                        <thead>
                                <tr role="row" class="heading">
                                    <th class="no-sort">
                                        #
                                    </th>
                                    <th>
                                       Admin ID
                                    </th>
                                    <th>
                                        Name
                                    </th>
                                    <th>
                                        Type
                                    </th>
                                    <th>
                                        Time
                                    </th>
                                    <th class="no-sort">
                                        IP Address
                                    </th>
                                </tr>
                                <tr role="row" class="filter hide">
                                    <td rowspan="1" colspan="2">
                                        <input type="text" name="v_admin_id" class="form-control form-filter input-sm" />
                                    </td>

                                    <td rowspan="1" colspan="1">
                                        <div class="filter-selectpicker">
                                            <select name="i_admin_id" class="form-filter selectpicker">
                                                <option value="">Select</option>
                                                @foreach ($admins as $user)
                                                <option value="{{ $user['id'] }}">{{ $user['v_firstname']." ".$user['v_lastname'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </td>
                                    <td rowspan="1" colspan="1">
                                        <div class="filter-selectpicker">
                                            <select name="e_user_type" class="form-filter selectpicker">
                                                <option value="">Select</option>
                                                <option value="Admin">Admin</option>
                                                <option value="Designer">Designer</option>
                                                <option value="Support">Support User</option>
                                                <option value="Quality Control">Quality Control</option>
                                                <option value="Sampling User">Sampling User</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td rowspan="1" colspan="1">

                                    </td>
                                    <td rowspan="1" colspan="1">
                                        <div class="row">
                                            <div class="col-8">
                                                <input type="text" name="v_ip_address" class="form-control form-filter input-sm" />
                                            </div>
                                            <div class="col-4 mt-2 float-right">
                                                <button class="btn btn-sm btn-outline-primary filter-submit "><i class="fa fa-search"></i> Search</button>
                                                <button class="btn btn-sm btn-outline-primary filter-cancel"><i class="fa fa-times"></i> Reset</button>
                                            </div>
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
<!-- <div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="row">
            <div class="col-md-12">
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="page-title caption"><strong><i class="icon-users"></i> {{ $title }}</strong></div>
                    </div>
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

                        <table class="table table-striped table-hover table-bordered" id="datatable_ajax">
                            
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'admin-login-logs/list-ajax';
        TableAjax.init(url);
    });
</script>
@stop
