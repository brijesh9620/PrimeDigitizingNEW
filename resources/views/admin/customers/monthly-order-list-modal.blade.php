
{{-- @if($record->e_allow_monthly_payment != '0') --}}

{{-- <div id="order_monthly_payment" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message text-center">
                <div class="card-header header-elements-inline">
                    <h6 class="card-title">{{($record->payment_duration == 'monthly') ? date("M-Y", strtotime("-1 months", strtotime($record->next_payment_date))) : date("d M", strtotime("-1 week", strtotime($record->next_payment_date))) . ' - ' . date("d M", strtotime($record->next_payment_date))}} </h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="dashboard-page">
                        <div class="card table-last updated-order-tbl">
                            <div class="card-header monthly-payment-modal-header">
                                <h5 class="card-title">Total Orders : {{$totalOrders}}</h5>
                                    <span class="card-title float-right">Total Amount : ${{$orderTotal}}</span>
                            </div>
                            <div class="updated-order-table scrollbar-inner">
                                <table class="table table-striped table-hover table-bordered display responsive nowrap" id="order_monthly_payment_datatable">
                                    <thead>
                                        <tr role="row" class="heading">
                                            <th class="order no-sort">ORDER #</th>
                                            <th class="design-img no-sort">DESIGN</th>
                                            <th class="name no-sort">NAME</th>
                                            <th class="statuss no-sort">STATUS</th>
                                            <th class="action no-sort">PRICE</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                                @if($paymentReceived == '1')
                                    <a class="btn btn-primary float-right ml-2 buy-now-btn monthly_payment_failed monthly-payment-modal-footer" href="javascript:void(0);">Pay Now</a>
                                @elseif($isPaymentAvailable == '1')
                                    <a class="btn btn-primary float-right ml-2 buy-now-btn monthly_payment_available monthly-payment-modal-footer" href="javascript:void(0);">Pay Now</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-section">
                </div>
            </div>
        </div>
    </div>
</div> --}}
<div class="modal fade" id="order_monthly_payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title monthly_payment_date" >{{($record->payment_duration == 'monthly') ? date("M-Y", strtotime("-1 months", strtotime($record->next_payment_date))) : date("d M", strtotime("-1 week", strtotime($record->next_payment_date))) . ' - ' . date("d M", strtotime($record->next_payment_date))}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
                <div class="modal-body">
                    <div class="dashboard-page">
                        <div class="table-last updated-order-tbl">
                            <div class="card-header monthly-payment-modal-header">
                                <h5 class="card-title">Total Orders : <span class="monthly_order_total_orders">{{$totalOrders}}</span></h5>
                                    <span class="card-title float-right">Total Amount : $<span class="monthly_order_total_amount">{{$orderTotal}}</span></span>
                            </div>
                            <div class="updated-order-table scrollbar-inner">
                                <table class="table table-striped table-hover table-bordered display responsive nowrap" id="order_monthly_payment_datatable">
                                    <thead>
                                        <tr role="row" class="heading">
                                            <th class="order no-sort">ORDER #</th>
                                            <th class="design-img no-sort">DESIGN</th>
                                            <th class="name no-sort">NAME</th>
                                            <th class="statuss no-sort">STATUS</th>
                                            <th class="action no-sort">PRICE</th>
                                            {{-- <th class="updates no-sort">PAYMENT</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                                {{-- @if($paymentReceived == '1')
                                    <a class="btn btn-primary float-right ml-2 buy-now-btn monthly_payment_failed monthly-payment-modal-footer" href="javascript:void(0);">Pay Now</a>
                                @elseif($isPaymentAvailable == '1')
                                    <a class="btn btn-primary float-right ml-2 buy-now-btn monthly_payment_available monthly-payment-modal-footer" href="javascript:void(0);">Pay Now</a>
                                @endif   --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    {{-- <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary allow_payment"><span class="allow-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Allow</button> --}}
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
        $('#order_monthly_payment_popup').click(function (e) {
            // e.preventDefault();
            if ($.fn.DataTable.isDataTable('#order_monthly_payment_datatable')) {
                $('#order_monthly_payment_datatable').DataTable().destroy();
            }
            var url = ADMIN_URL + 'customer/order-monthly-payment/{{ $id }}';
                var orderBy = [0, "desc"];
                @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                var orderBy = [0, "desc"];
                @endif
                OrderMontlyPayemntAjax.init(url, orderBy);
                $('#order_monthly_payment_datatable_length').addClass('hide');
                $('#order_monthly_payment_datatable_filter').addClass('hide');
                $('#order_monthly_payment_datatable_paginate').addClass('hide');
                $('#order_monthly_payment_datatable_info').addClass('hide');
        });
        // setTimeout(function () {
            // e.preventDefault();
            var url = ADMIN_URL + 'customer/order-monthly-payment/{{ $id }}';
                var orderBy = [0, "desc"];
                @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                var orderBy = [0, "desc"];
                @endif
                OrderMontlyPayemntAjax.init(url, orderBy);
                $('#order_monthly_payment_datatable_length').addClass('hide');
                $('#order_monthly_payment_datatable_filter').addClass('hide');
                $('#order_monthly_payment_datatable_paginate').addClass('hide');
                $('#order_monthly_payment_datatable_info').addClass('hide');
        // }, 10000);
    });
</script>
{{-- @endif --}}
