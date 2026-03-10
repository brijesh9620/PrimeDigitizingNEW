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
        <li class="breadcrumb-item active"  aria-current="page">Settings - {{ $title }}</li>
    </ol>
</nav>
<div class="toggle-switch">
    <a class="btn btn-primary" href="{{ ADMIN_URL }}promocodes/add">
    <span class="">Add Promocode</span>
    </a>
</div>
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
            @if(Session::has('success-message'))
            <!-- <div class="Metronic-alerts alert alert-success fade in show">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                <i class="fa-lg fa fa-check "></i>
                <span class="message">{!!Session::get('success-message')!!}</span>
            </div> -->
            <script type="text/javascript">
                toastr.success('<?php echo Session::get('success-message') ?>', 'Success!');
            </script>
            @endif
            @if(Session::has('error-message'))
            <!-- <div class="Metronic-alerts alert alert-danger fade in show">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                <i class="fa-lg fa fa-close "></i>
                <span class="message">{!!Session::get('error-message')!!}</span>
            </div> -->
            <script type="text/javascript">
                toastr.error('<?php echo Session::get('error-message') ?>', 'Error!');
            </script>
            @endif
            <input type="hidden" name="for" value="Promocode">
            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover table-bordered " id="datatable_ajax">
                    <thead>                
                        <tr role="row" class="heading">
                            <th width="80">
                                Promo Code
                            </th>
                            <th width="80">
                                Customers
                            </th>
                            <th width="80">
                                Turnaround
                            </th>
                            <th width="80">
                                Application
                            </th>
                            <th width="80">
                                Order Type
                            </th>
                            <th >
                                Promo Code Type
                            </th>
                            <th width="80">
                                Amount
                            </th>
                            <th width="100">
                                Min Order Value
                            </th >
                            <th width="80">
                                Start Date
                            </th>
                            <th width="80">
                                Expiry Date
                            </th>  
                            <th>
                                Status
                            </th>                                   
                            <th style="padding-right: 0px; background-image: none ! important; width: 220px;" class="actions no-sort" style="width: 250px;">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_code" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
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
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" name="v_turnaround">
                                        <option value="">Select</option>
                                        @if(isset($turnaround) && !empty($turnaround)) 
                                        @foreach($turnaround as $index => $value)
                                        <option value="{{ $index }}"> {{ $value }} </option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="v_application" name="v_application">
                                        <option value="">Select</option>
                                        @foreach($mixApplication as $key => $value)
                                        <option value="{{ $value['value'] }}" >{{ $value['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" name="order_type">
                                        <option value="">Select</option>
                                        <option value="Embroidery">Embroidery</option>
                                        <option value="Vectors">Vector Art</option>
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="e_is_fixed" name="e_is_fixed">
                                        <option value="">Select</option>
                                        <option value="0" >Percentage</option>
                                        <option value="1" >Fixed Amount</option>
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="i_discount" class="form-control form-filter input-sm"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="i_min_order_value" class="form-control form-filter input-sm"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="d_starts_date" class="form-control form-filter input-sm date_picker_new d_starts_date" autocomplete="off"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="d_expiry_date" class="form-control form-filter input-sm date_picker_new d_expiry_date" autocomplete="off"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter input-sm filter selectpicker" id="e_status" name="e_status">
                                        <option value="">Select</option>
                                        <option value="1">{{ ACTIVE_STATUS }}</option>
                                        <option value="0">{{ INACTIVE_STATUS }}</option>
                                    </select>
                                </div>
                            </td>

                            <td rowspan="1" class="actions" colspan="1">
                                <div class="margin-bottom-5">
                                    <button class="btn btn-sm btn-outline-primary filter-submit mb-1"><i class="fa fa-search"></i> Search</button>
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
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h4>Sampling List</h4>
            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover table-bordered " id="promocode_ajax">
                    <thead>                
                        <tr role="row" class="heading">
                            <th width="80">
                                Customers
                            </th>
                            <th >
                                Description
                            </th>
                            <th >
                                Promo Code Type
                            </th>
                            <th width="80">
                                Amount
                            </th>
                            <th width="80">
                                Start Date
                            </th>
                            <th width="80">
                                Expiry Date
                            </th>  
                            <th>
                                Status
                            </th>                                   
                            <th style="padding-right: 0px; background-image: none ! important; width: 220px;" class="actions no-sort" style="width: 250px;">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            <td rowspan="1" colspan="1">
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
                                <input type="text" name="v_description" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="e_is_fixed" name="e_is_fixed">
                                        <option value="">Select</option>
                                        <option value="2" >Discount</option>
                                        <option value="3" >Free</option>
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="i_discount" class="form-control form-filter input-sm"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="d_starts_date" class="form-control form-filter input-sm date_picker_new d_starts_date" autocomplete="off"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="d_expiry_date" class="form-control form-filter input-sm date_picker_new d_expiry_date" autocomplete="off"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter input-sm filter selectpicker" id="e_status" name="e_status">
                                        <option value="">Select</option>
                                        <option value="1">{{ ACTIVE_STATUS }}</option>
                                        <option value="0">{{ INACTIVE_STATUS }}</option>
                                    </select>
                                </div>
                            </td>

                            <td rowspan="1" class="actions" colspan="1">
                                <div class="margin-bottom-5">
                                    <button class="btn btn-sm btn-outline-primary filter-submit"><i class="fa fa-search"></i> Search</button>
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
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h4>Design List</h4>
            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover table-bordered " id="design_ajax">
                    <thead>                
                        <tr role="row" class="heading">
                            <th width="80">
                                Promo code
                            </th>
                            <th >
                                Description
                            </th>
                            <th >
                                Promo Code Type
                            </th>
                            <th width="80">
                                Amount
                            </th>
                            <th width="80">
                                Start Date
                            </th>
                            <th width="80">
                                Expiry Date
                            </th>  
                            <th>
                                Status
                            </th>                                   
                            <th style="padding-right: 0px; background-image: none ! important; width: 220px;" class="actions no-sort" style="width: 250px;">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_code" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_description" class="form-control form-filter input-sm"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="e_is_fixed" name="e_is_fixed">
                                        <option value="">Select</option>
                                        <option value="2" >Discount</option>
                                        <option value="3" >Free</option>
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="i_discount" class="form-control form-filter input-sm"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="d_starts_date" class="form-control form-filter input-sm date_picker_new d_starts_date" autocomplete="off"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="d_expiry_date" class="form-control form-filter input-sm date_picker_new d_expiry_date" autocomplete="off"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter input-sm filter selectpicker" id="e_status" name="e_status">
                                        <option value="">Select</option>
                                        <option value="1">{{ ACTIVE_STATUS }}</option>
                                        <option value="0">{{ INACTIVE_STATUS }}</option>
                                    </select>
                                </div>
                            </td>

                            <td rowspan="1" class="actions" colspan="1">
                                <div class="margin-bottom-5">
                                    <button class="btn btn-sm btn-outline-primary filter-submit"><i class="fa fa-search"></i> Search</button>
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
<div class="modal fade" id="promo-expiry-change" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><span class="header_name">Change Promocode Expiry</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body" id="message-body">
                <div class="row">
                    <div class="col-md-12">
                        <input type="hidden" class="form-control form-control-sm" name="promocode_id" id="promocode_id" value=""/>
                        <div class="form-group">
                            <label for="country">Expiry Date </label>
                            <input type="text" class="form-control form-control-sm input-icon d_expiry_date_promo_change" name="d_expiry_date" placeholder="Expiry Date" id="d_expiry_date_promo_change" value=""/>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-danger" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Close</button>
                <button type="submit" class="btn btn-primary" id="change_promocode_expiry_date">Change</button>

            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="messagebox" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><span class="header_name">Customers <span class="btn btn-outline-dark p-0 total_customer_count"></span></h5>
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
<div class="modal fade" id="view_total_promocode_used" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title promocode-title">Promocode used details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="dashboard-page">
                    <div class="table-last updated-order-tbl">
                        <div class="card-header monthly-payment-modal-header">
                            <h5 class="card-title">Total time used : <span class="totalUsed">0</span></h5>
                            <h5 class="card-title"> <span class="PromocodeName"></span></h5>
                            <span class="card-title float-right">Total Discount : $<span class="totalDiscount">0</span></span>
                        </div>
                        <div class="updated-order-table scrollbar-inner promocode_used_datatable_div">
                            <table class="table table-striped table-hover table-bordered display responsive nowrap" id="promocode_used_datatable">
                                <thead>
                                    <tr role="row" class="heading">
                                        <th class="order no-sort">Customer Id</th>
                                        <th class="design-img no-sort">Order id</th>
                                        {{-- <th class="name no-sort">Promocode used</th> --}}
                                        <th class="statuss no-sort">Order Amount</th>
                                        <th class="text-left no-sort">Discount Amount</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="updated-order-table scrollbar-inner design_promocode_used_datatable_div">
                        <table class="table table-striped table-hover table-bordered display responsive nowrap" id="design_promocode_used_datatable">
                            <thead>
                                <tr role="row" class="heading">
                                    <th class="order no-sort">Customer Id</th>
                                    <th class="design-img no-sort">Order id</th>
                                    <th class="name no-sort">Promocode used</th>
                                    <th class="statuss no-sort">Order Amount</th>
                                    <th class="text-left no-sort">Discount Amount</th>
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
</div>
</div>

<style>
    .card-header{
        border: 0px !important;
        justify-content: space-between;
        display: flex;
        width: 100%;
        align-items: center;
    }
    .card-title{
        color: #3D4043;
        font-size: 16px;
        font-weight: 600;
        position: relative;
        /* float: right; */
    }
</style>
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'promocodes/list-ajax';
        TableAjax.init(url);

        var url = ADMIN_URL + 'promocodes/list-ajax-sampling';
        PromocodeAjax.init(url);

        var url = ADMIN_URL + 'promocodes/list-ajax-design';
        DesignAjax.init(url);

    });

    $(document).on('change', '#change_status_promocode', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var token = '<?php echo csrf_token() ?>';
        var disabled = $(this).attr('data-disabled');
        if (status == 1 && $.trim(disabled) == 'disabled') {
            $(document).find('#promocode_id').val(id);
            $(".d_expiry_date_promo_change").datepicker({
                format: 'mm/dd/yyyy',
                autoclose: true,
                todayHighlight: true,
            });
            $(document).find('#promo-expiry-change').modal('show');
        } else {
            var url = '{{ ADMIN_URL }}promocodes/edit-status/' + id;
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
        }
    });

    $(document).on('click', '#change_promocode_expiry_date', function (e) {
        e.preventDefault();
        var id = $(document).find('#promocode_id').val();
        if (id !== undefined && id != '') {
            var date = $(document).find('#d_expiry_date_promo_change').val();
            var token = '<?php echo csrf_token() ?>';
            var url = '{{ ADMIN_URL }}promocodes/change-expiry-date/' + id;
            $.ajax({
                type: 'POST',
                url: url,
                data: {_token: token, e_status: 1, date: date},
                success: function (data) {
                    if ($.trim(data) == "TRUE") {
                        $(document).find('#promocode_id').val('');
                        toastr.success('Exipry date changes and Promocode activated', 'Success!');
                        $(document).find('#promo-expiry-change').modal('hide');
                    } else {
                        toastr.error('Please try again later.', 'error!');
                    }
                }
            });
        } else {
            toastr.error('Please try again later.', 'error!');
        }
    })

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
            url: "promocodes/get-customers",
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
    $(document).on("click", ".view_total_promocode_used_cls", function (e) {
        e.preventDefault();
        e.stopPropagation();
        var id = $(this).attr('data-id');
        var type = $(this).attr('data-type');
        var href = $(this).attr('data-href');

        var url = href + '/' + type;
        if ($.trim(type) == "Design") {
            $('.design_promocode_used_datatable_div').removeClass('hide');
            $('.promocode_used_datatable_div').addClass('hide');
            if ($.fn.DataTable.isDataTable('#design_promocode_used_datatable')) {
                $('#design_promocode_used_datatable').DataTable().destroy();
            }
            DesignPromocodeUsedAjax.init(url);
        } else {
            $('.promocode_used_datatable_div').removeClass('hide');
            $('.design_promocode_used_datatable_div').addClass('hide');
            if ($.fn.DataTable.isDataTable('#promocode_used_datatable')) {
                $('#promocode_used_datatable').DataTable().destroy();
            }
            PromocodeUsedAjax.init(url);
        }

        $.ajax({
            type: "post",
            url: "promocodes/total-used",
            data: {id: id, type: type},
            success: function (response) {
                $('.totalUsed').html(response.promocodesUsed);
                $('.totalDiscount').html(response.totalDiscount);
                $('.PromocodeName').html(response.PromocodeName);
            }
        });
        $('#view_total_promocode_used').modal('show');
    });

    $(document).ready(function () {
        $('.form-content').hide();
        $(document).on('click', '#add_form_show', function () {
            $('.form-content').show();
            $("#edit-form").hide();
            $("#add-form").show();
        });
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
    });
</script>
@stop
