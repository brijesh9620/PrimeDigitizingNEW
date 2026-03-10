
@if(auth()->guard('web')->user()->e_allow_monthly_payment != '0')

<div id="order_monthly_payment" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message text-center">
                <div class="card-header header-elements-inline">
                    <h6 class="card-title">{{(auth()->guard('web')->user()->payment_duration == 'monthly') ? date("M-Y", strtotime("-1 months", strtotime(auth()->guard('web')->user()->next_payment_date))) : date("d M", strtotime("-1 week", strtotime(auth()->guard('web')->user()->next_payment_date))) . ' - ' . date("d M", strtotime(auth()->guard('web')->user()->next_payment_date))}} </h6>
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
                                <table class="table" id="order_monthly_payment_datatable">
                                    <thead>
                                        <tr>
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
</div>
@endif