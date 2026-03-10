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
        <li class="breadcrumb-item active"  aria-current="page">Users - {{ $title }}</li>
    </ol>
</nav>
@if(auth()->guard('admin')->user()->e_user_type == 'Admin')
<a class="btn btn-primary" href="{{ ADMIN_URL }}customer/add" > Add Customer</a>
@endif
</div>
<div class="row layout-top-spacing" id="cancel-row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h4>{{ $title }} List</h4>
            <div class="alert alert-success display-hide" id="edit_status_success">
                <span class="close" data-close="alert"></span>
                {{STATUS_SUCCESS}}
            </div>
            <div class="alert alert-success display-hide" id="status_success">
                <span class="close" data-close="alert"></span>
                Sew-out status changed successfully.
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
                <table class="table table-striped table-hover table-bordered" id="datatable_ajax">
                    <thead>
                        <tr role="row" class="heading">
                            <th>
                                Customer ID
                            </th>
                            <th width="80">
                                First Name
                            </th>
                            <th width="80">
                                Last Name
                            </th>
                            <th width="400">
                                Email ID
                            </th>
                            {{-- <th width="80">
                                Last IP
                            </th> --}}
                            <th width="130">
                                Join Date
                            </th>
                            <th width="130">
                                Last order date
                            </th>
                            <th width="80">
                                Total orders
                            </th>
                            <th width="80">
                                Login Link
                            </th>
                            <th width="80">
                                Status
                            </th>
                            <th width="80">
                                Sew-out
                            </th>
                            <th class="actions no-sort" style="width: 190px;" class="actions no-sort">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_cust_id" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_firstname" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_lastname" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_email" class="form-control form-filter input-sm"/>
                            </td>
                            {{-- <td rowspan="1" colspan="1">
                                <input type="text" name="v_last_ip" class="form-control form-filter input-sm"/>
                            </td> --}}
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_join_date" class="form-control form-filter input-sm datepicker" autocomplete="false" />
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="last_order_date" class="form-control form-filter input-sm datepicker" autocomplete="false" />
                            </td>
                            <td rowspan="1" colspan="1">                           
                                <input type="text" name="total_orders" class="form-control form-filter input-sm"/>

                            </td>
                            <td rowspan="1" colspan="1">                           
                                <input type="text" name="login_link" class="form-control form-filter input-sm"/>

                            </td>
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="e_status" name="e_status">
                                        <option value="">Select</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="is_sewout" name="is_sewout">
                                        <option value="">Select</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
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
</div>
</div>
@include('admin.customers.allow_monthly')
@include('admin.customers.change_customer_level')
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'customers/list-ajax';
        TableAjax.init(url, []);

        var offset = new Date().getTimezoneOffset();
        var zone = moment.tz.guess(); // "America/Los_Angeles"
        var tzstring = moment.tz(zone).format("z"); // either "PST" or "PDT", depending on when run
        var url = ADMIN_URL + 'login/set/' + offset;
        var token = '<?php echo csrf_token() ?>';
        jQuery("#tz").val(offset);
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, tz: offset, tzstring: tzstring},
            success: function (data) {

            }
        });
    });

    $(document).on('change', '#customer_sew_out', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}site_settings/sew-out-status/' + id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, status: status},
            success: function (data) {
                if ($.trim(data) == "TRUE") {
                    $('#edit_status_success').hide();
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
        // $('#console-event').html('Toggle: ' + $(this).prop('checked'));
    });

    $(document).on('change', '#customer_status', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}customers/edit-status/' + id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, e_status: status},
            success: function (data) {
                if ($.trim(data) == "TRUE") {
                    $('#status_success').hide();
                    $('#edit_status_success').show();
                    $('#status_error').hide();
                    setTimeout(function () {
                        $("#edit_status_success").fadeOut(2000);
                    }, 4000);
                } else {
                    $('#edit_status_success').hide();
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
