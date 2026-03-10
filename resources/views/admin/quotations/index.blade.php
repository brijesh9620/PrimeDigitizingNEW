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
                <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
            </ol>
        </nav>
    </div>
    <div class="row layout-top-spacing" id="cancel-row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h4>{{ $title }} </h4>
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
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                    @include('admin.quotations.elements.index_admin')
                    @elseif(auth()->guard('admin')->user()->e_user_type == 'Support')
                    @include('admin.quotations.elements.index_support_user')
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="start_date_filter" id="start_date_filter" value="">
<input type="hidden" name="end_date_filter" id="end_date_filter" value="">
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

                        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                        <div class="table-actions-wrapper">
                            <span></span>
                            <select class="table-group-action-input form-control input-inline input-small input-sm">
                                <option value="">Select...</option>
                                <option value="Delete">Delete</option>
                            </select>
                            <button class="btn btn-sm blue-madison table-group-action-submit btn-circle" id="bulk_action"><i class="fa fa-check"></i> Submit</button>
                            <input type="hidden"  class="table-group-action-url" value="<?php
                                   echo
                                   ADMIN_URL . 'users/bulk-action';
                                   ?>"/>
                        </div>
                        @endif

                        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                        @include('admin.quotations.elements.index_admin')
                        @elseif(auth()->guard('admin')->user()->e_user_type == 'Support')
                        @include('admin.quotations.elements.index_support_user')
                        @endif
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div> -->
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'quotations/list-ajax/' + '<?php echo $status ?>';
        var orderBy = [0, "desc"];
                @if (auth()->guard('admin')->user()->e_user_type == 'Admin')
                var orderBy = [0, "desc"];
                @endif
                OrderTableAjax.init(url, orderBy);
        $('input[name="daterange"]').daterangepicker({
        autoUpdateInput: false,
        opens: 'left',
        ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()],
           'This Month': [moment().startOf('month'), moment().endOf('month')],
           'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        locale: {
          cancelLabel: 'Clear'
        }
        }, function(start, end, label) {
            $('#start_date_filter').val(start.format('YYYY-MM-DD'));
            $('#end_date_filter').val(end.format('YYYY-MM-DD'));
            $('input[name="daterange"]').attr('placeholder',start.format('YYYY/MM/DD') + ' - ' + end.format('YYYY/MM/DD'));
            $('#datatable_ajax').DataTable().ajax.reload();
        });
        $('input[name="daterange"]').on('cancel.daterangepicker', function(ev, picker) {
            //do something, like clearing an input
            $('input[name="daterange"]').attr('placeholder','Search order between..');
            $('#start_date_filter').val('');
            $('#end_date_filter').val('');
            $('#datatable_ajax').DataTable().ajax.reload();
        });
    });
</script>
@stop