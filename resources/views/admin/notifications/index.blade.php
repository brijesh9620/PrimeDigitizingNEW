@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{color:red;}
</style>
<div class="layout-px-spacing">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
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
                    <table class="table table-striped table-hover table-bordered " id="datatable_ajax">
                        <thead>
                            <tr role="row" class="heading">
                                <th width="100">
                                    Order ID
                                </th>
                                <th>
                                    Message
                                </th>
                                <th class="no-sort"  width="150">
                                    Application
                                </th>
                                <th width="150">
                                    Date
                                </th>
                                <th class="no-sort"  width="150">
                                    Action
                                </th>
                                
                            </tr>
                            <tr role="row" class="filter hide">
                                <td rowspan="1" colspan="1">
                                    <input type="text" name="v_order_id" class="form-control form-filter input-sm" />
                                </td>

                                <td rowspan="1" colspan="1">
                                    <input type="text" name="v_message" class="form-control form-filter input-sm" />
                                </td>
                                <td rowspan="1" colspan="1">
                                    <input type="text" name="v_application" class="form-control form-filter input-sm" />
                                </td>
                                <td rowspan="1" colspan="1">
                                    <input id="start_date" type="text" name="from_created_at" class="form-control form-filter input-sm from_datetime cursor-pointer margin-bottom-5" placeholder="From">
                                    
                                    <input id="end_date" type="text" name="to_created_at" class="form-control form-filter input-sm to_datetime cursor-pointer" placeholder="To">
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
                        <div class="page-title caption"><strong><i class="fa fa-list"></i>&nbsp;{{ $title }}</strong> </div>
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
        var order = [2, 'desc'];
        var url = ADMIN_URL + 'notifications/list-ajax';
        TableAjax.init(url, order, 'contact_us_dom');

        $('.from_datetime').datepicker({
            autoclose: true,
            format: 'dd/mm/yyyy',
            todayHighlight: true,
        }).on('change', function (e) {
            $('.to_datetime').datepicker('remove');
            $('.to_datetime').datepicker({
                format: 'dd/mm/yyyy',
                startDate: $('.from_datetime').val(),
                showMeridian: true,
                autoclose: true,
                clearBtn: true,
                todayHighlight: true
            });
        });
    });

</script>
@stop
