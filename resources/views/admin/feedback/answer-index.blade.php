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
@if(auth()->guard('admin')->user()->e_user_type == 'Admin')
<a class="btn btn-primary" href="{{ ADMIN_URL }}feedback/add" > Add feedback</a>
@endif
<!-- <div class="toggle-switch">
    <a class="btn btn-outline-primary" href="javascript:void(0);" id="add_form_show">
        <i class="fa fa-plus"></i>
        <span class="">Add a new Message</span>
    </a>
</div> -->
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
            <div class="alert alert-danger display-hide" id="default_status_error">
                <span class="close" data-close="alert"></span>
                You have already 2 active default message.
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
                            <th>
                                #
                            </th>
                            <th>
                                Customer
                            </th>
                            <th>
                                Answer
                            </th> 
                            <th>
                                Add to report?
                            </th>                                   
                            <th class="actions no-sort" style="width: 190px!important;">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            {{-- <td rowspan="1" colspan="2">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="type" name="type">
                                        <option value="">Select</option>
                                        <option value="0" >Landing</option>
                                        <option value="1" >Dashboard</option>
                                        <option value="2" >Landing + Dashboard</option>
                                    </select>
                                </div>
                            </td> --}}
                            {{-- <td rowspan="1" colspan="1">
                                <input type="text" name="id" class="form-control form-filter input-sm"/>
                            </td>  --}}
                            <input type="hidden" name="id" value="{{$id}}">
                            <td rowspan="1" colspan="2">  
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="customer_id" name="customer_id" data-live-search="true">
                                        <option value="">Select</option>
                                        @if(isset($customers)&&!empty($customers))
                                        @foreach($customers as $val)
                                        <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="answer" class="form-control form-filter input-sm"/>
                            </td> 

                            {{-- <td rowspan="1" colspan="1">
                                <input type="text" name="d_starts_date" id="d_starts_date" class="form-control form-filter input-sm date_picker_new d_starts_date" autocomplete="off"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="d_expiry_date" id="d_expiry_date" class="form-control form-filter input-sm date_picker_new d_expiry_date" autocomplete="off"/>
                            </td> --}}

                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="e_status" name="e_status">
                                        <option value="">Select</option>
                                        <option value="1">{{ ACTIVE_STATUS }}</option>
                                        <option value="0">{{ INACTIVE_STATUS }}</option>
                                    </select>
                                </div>
                            </td>

                            <td rowspan="1" class="actions" colspan="1">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary filter-submit "><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary filter-cancel "><i class="fa fa-times"></i> Reset</button>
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
<div class="modal fade" id="messagebox" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Customers <span class="btn btn-outline-dark p-0 total_customer_count"></span></h5>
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
        //$('#customer_id').select2();

        var url = ADMIN_URL + 'feedback/answer/list-ajax/{{$id}}';
        TableAjax.init(url);
    });


    $(document).on("click", ".read-more-show", function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        $(".total_customer_count").text($(this).attr('data-total'));
        $.ajax({
            type: "get",
            url: "feedback/get-customers",
            data: {id: id},
            success: function (response) {
                if (response == 'FALSE') {

                } else {
                    $('#message-body').html(response);
                    $('#messagebox').modal('show');
                }
            }
        });
    });

    $(document).on('change', '#change_status_message', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var btn = $(this);
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}feedback/answer/edit-status/' + id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, e_status: status},
            success: function (data) {
                if ($.trim(data.message) == "TRUE") {
                    $('#status_success').show();
                    $('#status_error').hide();
                    if (data.default_count >= 2) {
                        $(".default_form_text").removeClass('hide');
                        $(".default_form").addClass('hide');
                    } else {
                        $(".default_form_text").addClass('hide');
                        $(".default_form").removeClass('hide');
                    }
                    setTimeout(function () {
                        $("#status_success").fadeOut(2000);
                    }, 4000);
                } else if ($.trim(data) == "DEFAULT_FALSE") {
                    $(btn).prop('checked', false);
                    $(btn).parent().removeClass('checked');
                    $(btn).removeAttr('checked');
                    $('#status_success').hide();
                    $('#status_error').hide();
                    $('#default_status_error').show();
                    setTimeout(function () {
                        $("#default_status_error").fadeOut(2000);
                    }, 4000);
                } else {
                    $(btn).prop('checked', false);
                    $(btn).parent().removeClass('checked');
                    $(btn).removeAttr('checked');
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
        }).datepicker();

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
        }).datepicker();

        $(".d_filter_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_filter_expiry_date').datepicker('setStartDate', startDate);
            $('.d_filter_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_filter_expiry_date').datepicker('setStartDate', null);
        }).datepicker("setDate", new Date());

        $(".d_filter_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.d_filter_starts_date').datepicker('setEndDate', endDate);
            $('.d_filter_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_filter_starts_date').datepicker('setEndDate', null);
        }).datepicker("setDate", new Date());

        $('.feedback_type').click(function () {
            if ($(this).val() == 'muticheck' || $(this).val() == 'mcq') {
                $("#feedback-values-div").removeClass('hide');
                $(".feedback_values").each(function () {
                    $(this).addClass('required');
                });
            } else {
                $(".feedback_values").each(function () {
                    $(this).removeClass('required');
                });
                $("#feedback-values-div").addClass('hide');
            }
        });

        $('.is_for_all').click(function () {
            if ($(this).val() == 1) {
                $(".customer_list").addClass('hide');
                $("#customers").removeClass('required');

            } else {
                $(".customer_list").removeClass('hide');
                $("#customers").addClass('required');
            }
        });

    });
</script>
@stop