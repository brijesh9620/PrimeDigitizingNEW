<div class="modal fade" id="customer_unpaid_orders" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title">Unpaid Orders - {{$UnpaidOrders}}</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="dashboard-page">
                    <div class="table-last updated-order-tbl">
                        <input type="hidden" value="{{$cid}}" id="cid"/>
                        <!--                        <div class="card-header umpaid-order-modal-header">
                                                    <span class="card-title float-right">Total Amount : $<span class="unpaid_order_total_amount"></span></span>
                                                </div>-->
                        <div class="updated-order-table scrollbar-inner">
                            <table class="table table-striped table-hover table-bordered display responsive nowrap" id="customer_unpaid_order_datatable">
                                <thead>
                                    <tr role="row" class="heading">
                                        <th class="order no-sort">ORDER #</th>
                                        <th class="design-img no-sort">APPLICATION</th>
                                        <th class="name no-sort">NAME</th>
                                        <th class="action no-sort">PRICE</th>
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
    var cid = $(document).find('#cid').val();
    $(document).ready(function () {
        $('#customer_unpaid_orders_modal').click(function (e) {
            e.preventDefault();
            if ($.fn.DataTable.isDataTable('#customer_unpaid_order_datatable')) {
                $('#customer_unpaid_order_datatable').DataTable().destroy();
            }
            getData();
        });
        getData();
    });
    function getData()
    {
        var url = ADMIN_URL + 'orders/customer-unpaid-orders/' + cid;
        var orderBy = [0, "desc"];

        CustomerUnpaidOrdersAjax.init(url, orderBy);
        $('#customer_unpaid_order_datatable_length').addClass('hide');
        $('#customer_unpaid_order_datatable_filter').addClass('hide');
        $('#customer_unpaid_order_datatable_paginate').addClass('hide');
        $('#customer_unpaid_order_datatable_info').addClass('hide');

    }
</script>
