@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{color:red;}
    .dashboard-stat.blue-madison {background-color: #e1e1e1 !important; color: #3a3737 !important;}
    .dashboard-stat.blue-madison .details .number, .dashboard-stat.blue-madison .details .desc{color: #3a3737 !important;}
    .portlet-title{border-bottom-style: none !important;margin-bottom: 0 !important;}
    .portlet-body {padding-top:15px !important; border-top: 1px solid #eee !important;}
</style>

<div class="layout-px-spacing table-order-pagi-full">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{$title}}</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
            </ol>
        </nav>
        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
        <div class="toggle-switch">
            <a class="btn btn-primary" href="{{ ADMIN_URL }}orders/place-complete-order" > Add Complete Order</a>
            <button id="btnGroupVerticalDrop2" type="button" class="btn btn-primary dropdown-toggle ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Add Order <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                <a class="dropdown-item" href="{{ ADMIN_URL }}orders/place-order/Embroidery">Embroidery</a>
                <a class="dropdown-item" href="{{ ADMIN_URL }}orders/place-order/Vectors">Vector Art</a>
            </div>
            
        </div>
        @endif
    </div>

    <div class="row layout-top-spacing" id="cancel-row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
            <div class="widget-content widget-content-area br-6">
<!--                <h4>{{ $title }} </h4>-->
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

                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                    @include('admin.orders.elements.index_admin')
                    @elseif(auth()->guard('admin')->user()->e_user_type == 'Designer')
                    @include('admin.orders.elements.index_designer')
                    @elseif(auth()->guard('admin')->user()->e_user_type == 'Support')
                    @include('admin.orders.elements.index_support_user')
                    @elseif(auth()->guard('admin')->user()->e_user_type == 'Quality Control')
                    @include('admin.orders.elements.index_quality_control')
                    @elseif(auth()->guard('admin')->user()->e_user_type == 'Sampling User')
                    @include('admin.orders.elements.index_sampling_user')
                    @endif
            </div>
        </div>
    </div>
    
</div>

<div class="modal fade" id="refund_payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" id="exampleModalLabel"><span id="title_order_id"></span> | Refund</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
                <!-- <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title status-title" id="exampleModalLabel"><span id="title_order_id"></span> | Refund</h4> -->
            </div>
            <form role="form" method="post" id="frmRefund" name="frmRefund" onsubmit="return false;">
                <div class="modal-body">

                    <div class="price d-block">
                        <p>Order Price</p>
                        <h4 id="order_title_price" style="font-size: 21px;"></h4>
                    </div>

                    <div class="price d-block">
                        <p>Payment ID</p>
                        <h4 id="order_payment_id" style="font-size: 19px;"></h4>
                    </div> <br> 
                    <div class="form-group">
                        <input type="hidden" class="form-control input-icon" name="order_id"  id="refund_order_id" value=""/>
                        <input type="hidden" class="form-control input-icon" name="order_price"  id="order_price" value=""/>
                        <input type="hidden" class="form-control input-icon" name="refund_amt"  id="refund_amt" value=""/>
                        <label>How much do you want to refund?</label>
                        <div class="input-group" style="width: 100%;">
                            <input type="text" class="form-control input-icon required" name="refund_amount" placeholder="Refund amount" id="refund_amount" value=""/>
                        </div>
                    </div>
                    <span id="t_remark_content_error" class="help-block help-block-error hide">Please enter refund amount.</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="send_decline_design_remark">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>
<input type="hidden" name="start_date_filter" id="start_date_filter" value="">
<input type="hidden" name="end_date_filter" id="end_date_filter" value="">
<?php
if (isset($default_filter_field) && $default_filter_field == "design") {
    ?>
    @include('admin.elements.modal')
<?php } ?>
<script>
    $(document).ready(function () {
        var field = '<?php echo (isset($default_filter_field) && $default_filter_field != '') ? $default_filter_field : '' ?>';
//        var value = '<?php echo (isset($default_filter_value) && $default_filter_field == 'status' && $default_filter_value != '') ? $default_filter_value : '' ?>';
        var url = '';
        if (field != '') {
            url = ADMIN_URL + 'orders/list-ajax/' + field;
        } else {
            url = ADMIN_URL + 'orders/list-ajax';
        }
        var orderBy = [0, "desc"];
        @if (auth()->guard('admin')->user()->e_user_type == 'Admin')
            var orderBy = [0, "desc"];
            if (field == 'remaining'){
                orderBy = [0, "desc"];
            }else if (field == 'all'){
                orderBy = [8, "desc"];
            }
        @endif
        OrderTableAjax.init(url, orderBy);
        if(field == 'ready') {
            MonthlyOrderTableAjax.init(ADMIN_URL + 'orders/list-ajax/monthly', orderBy);
        }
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
        $(document).on('click', '.refund_btn', function(){
            var order_id = $(this).attr('rel');
            var order_price = $(this).attr('data-price');
            $('#frmRefund').trigger('reset');
            $('#refund_order_id').val(order_id);
            $('#order_price').val(order_price);
            $('#refund_amt').val($(this).attr('data-refund'));
            $("#title_order_id").text($(this).attr('data-id'));
            $("#order_title_price").text('$'+$(this).attr('data-price'));
            $("#order_payment_id").text($(this).attr('data-payment'));
        });

        $('#frmRefund').submit(function() {
            var order_id = $('#refund_order_id').val();
            var amount = $("#refund_amount").val();
            var order_price = $('#order_price').val();
            var refund_amt = $("#refund_amt").val();
            if(amount >= (order_price - refund_amt)) {
                $("#refund_amount").after('<span id="refund_payment_error" class="help-block help-block-error">Please enter valid refund amount.</span>');
                return false;
            }
            if (form_valid('#frmRefund')) {

                $('#refund_payment').find('button').attr('disabled', 'disabled');
                $('#send_decline_design_remark').text('Sending...');
                var postData = $("#frmRefund").serialize();
                $.post(ADMIN_URL + 'orders/refund-amount/' + order_id, postData, function(data) {
                    $('#refund_payment').find('button').removeAttr('disabled');
                    $('#send_decline_design_remark').text('Send');
                    if ($.trim(data) == 'TRUE') {
                        $('#refund_payment').modal('toggle');
                        toastr.success('Refund successfully.', 'Success!');
                        setTimeout(function(){window.location.reload(); }, 200);
                    } else if ($.trim(data) == 'UNATHORIZED'){
                        toastr.error('You are not authorized to access this page.', 'Error!');
                     } else if ($.trim(data) != 'FALSE' && $.trim(data)!=''){
                        toastr.error($.trim(data), 'Error!');
                    } else {
                        toastr.error('Please try again later.', 'Error!');
                    }
                });
            }
        });
    }); 
</script>
@stop
