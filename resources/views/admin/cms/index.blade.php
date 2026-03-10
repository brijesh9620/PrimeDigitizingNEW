@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{
        color:red;
    }
</style>
<div class="layout-px-spacing table-order-pagi-full">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active"  aria-current="page">Settings - {{$title}}</li>
    </ol>
</nav>
@if(auth()->guard('admin')->user()->e_user_type == 'Admin')
<a class="btn btn-primary" href="{{ ADMIN_URL }}cms-pages/add" > Add Page</a>
@endif
</div>
<div class="row layout-top-spacing" id="cancel-row">

    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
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

            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover table-bordered " id="datatable_ajax">
                    <thead>                
                        <tr role="row" class="heading">
                            <th>
                                Page Title
                            </th>
                            <th>
                                Meta Title
                            </th>
                            <th>
                                Meta Keywords
                            </th>
                            <th>
                                Status
                            </th>
                            <th>
                                Last Updated At
                            </th>
                            <th style="padding-right: 0px; background-image: none ! important; width: 220px;" class="actions no-sort" style="width: 250px;">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_title" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_meta_title" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_meta_keywords" class="form-control form-filter input-sm"/>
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

                            <td rowspan="1" colspan="1">
                                <input type="text" name="updated_at_from" class="form-control form-filter input-sm date_picker_new d_starts_date margin-bottom-5" placeholder="From Date" autocomplete="off"/>
                                <input type="text" name="updated_at_to" class="form-control form-filter input-sm date_picker_new d_expiry_date" placeholder="To Date" autocomplete="off"/>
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
</div>
</div>
<!-- <div class="page-content-wrapper">
        <div class="page-content" style="min-height:1100px">
                <div class="row">
                        <div class="col-md-12">
                                <div class="portlet">
                                        <div class="portlet-title">
                                                <div class="page-title caption"><strong><i class="icon-docs"></i> &nbsp; {{ $title }}</strong></div>
                                                <div class="actions">
                                                        <a class="btn blue-madison btn-circle" href="{{ ADMIN_URL }}cms-pages/add">
                                                                <i class="fa fa-plus"></i>
                                                                <span class="hidden-480">Add a new page</span>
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
        var url = ADMIN_URL + 'cms-pages/list-ajax';
        TableAjax.init(url);
    });

    $(document).on('change', '#change_status_page', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}cms-pages/edit-status/' + id;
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
</script>
<script>
    $(document).ready(function () {

        $(".d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_expiry_date').datepicker('setStartDate', startDate);
            $('.d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_expiry_date').datepicker('setStartDate', null);
        });

        $(".d_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.d_starts_date').datepicker('setEndDate', endDate);
            $('.d_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_starts_date').datepicker('setEndDate', null);
        });

        /*$(".d_starts_date").datepicker("setDate", 'today');
         $(".d_starts_date").val('');*/
    });
</script>
@stop