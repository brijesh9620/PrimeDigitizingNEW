<?php

use Hashids\Hashids;
use \App\Http\Controllers\Controller;

$hashids = new Hashids();
?>
<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 layout-spacing">
    <div class="statbox widget box box-shadow">
        <div class="widget-header p-0">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <h4 class='customer_name'><a href="{{ ADMIN_URL.'customer/view/'. $cid }}">{{ $record->customer->v_cust_id }}</a> - {{ $record->customer->v_firstname .' '.$record->customer->v_lastname }}</h4>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 mt-2 col-sm-4">
                    <div class="actions float-right">
                        <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                            <div class="btn-group" role="group">
                                <button id="btnGroupVerticalDrop1" type="button" class="btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">
                                    <a class="dropdown-item" rel="{{$cid}}" href="{{ADMIN_URL}}customer/edit/{{$cid}}" title="Edit" ><i class="fa fa-edit"></i> Edit </a>
                                    @if($record->customer->deleted_at !=null)
                                    <a class="dropdown-item text-danger delete_view" id="delete_application" rel="{{$cid}}" delete-url="{{ADMIN_URL}}customer/delete/{{$cid}}" title="Delete" ><i class="fa fa-times"></i> Delete </a>
                                    @endif
                                    @if($record->customer->is_archived == 0)
                                    <a class="dropdown-item archive_customer archive_view" rel="{{$cid}}" data-url="{{ADMIN_URL}}customer/archive/{{$cid}}" title="Archive" ><i class="fa fa-archive"></i> Archive </a>
                                    @else
                                    <a class="dropdown-item restore_customer archive_view" rel="{{$cid}}" data-url="{{ADMIN_URL}}customer/restore/{{$cid}}" title="Restore" ><i class="fa fa-folder"></i> Restore </a>
                                    @endif
                                    <a class="dropdown-item open-login-confirmation-popup" rel="{{$cid}}" href="javascript:;" data-username="{{ $record->customer->v_firstname . ' ' . $record->customer->v_lastname }}" data-href="{{ADMIN_URL}}customers/login-as-customer/{{$cid}}" title="Login As Customer" ><i class="fa fa-lock"></i> Login As Customer </a>
                                    <a class="dropdown-item" id="password-reset-from-admin" data-id="{{$cid}}" href="javascript:;" data-username="{{ $record->customer->v_firstname . ' ' . $record->customer->v_lastname }}" title="Send forgot password link"><i class="fa fa-lock"></i> Send forget password link </a>
                                    <a class="dropdown-item" href="{{ADMIN_URL}}payments/add?customer={{$cid}}" title="Add payment"><i class="fa fa-exchange"></i> Add payment </a>                    
                                    <?php if ($record->e_allow_monthly_payment == '0') { ?>
                                        <a class="dropdown-item" id="allow-monthly-payment-title" href="#allow_monthly_payment_modal" data-toggle="modal"  data-backdrop="static" data-keyboard="false" data-id="{{$cid}}" title="Allow monthly payment"><i class="fa fa-lock"></i> Allow auto payment </a>
                                    <?php } else { ?>
                                        <a class="dropdown-item text-danger" id="cancel-monthly-payment" href="javascript:;" data-id="{{$cid}}" title="Cancel monthly payment"><i class="fa fa-times"></i> Cancel {{$record->customer->payment_duration}} payment </a> 
                                    <?php } ?>
                                    <a class="dropdown-item" id="change-customer-level_btn" href="#change_customer_level_modal" data-toggle="modal"  data-backdrop="static" data-keyboard="false" data-id="{{$cid}}" data-level="{{(($hashids->encode($record->customer->customer_level_id)))}}" title="Change Customer Level"><i class="fa fa-edit"></i> Change Customer Level</a>
                                    <a class="dropdown-item generate-login-link-cls" rel="{{$cid}}" href="javascript:;" data-href="{{ADMIN_URL}}customers/generate-login-link/{{$cid}}" title="Generate Login Link"><i class="fa fa-lock"></i> Generate Login Link</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="widget-header p-0">
            <div class="row">
                <div class="col-sm-12 col-12">
                    <h4 class="right-header" id="open-order-history">History 
                        <span class="float-right" >
                            <div class="icons"> Total: {{(isset($TotalOrders)?$TotalOrders:0)}} <a class="customer_unpaid_orders" id="customer_unpaid_orders_modal" href="#customer_unpaid_orders" data-toggle="modal">Unpaid:{{(isset($UnpaidOrders)?$UnpaidOrders:0)}}</a>  <span id="open-order-history"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg></span></div>
                        </span>
                    </h4>
                    <div class="table-responsive pl-3 pr-3" id="order-history" style="display: none;">
                        <table class="table table-striped table-hover table-bordered dataTable">
                            <thead>
                                <tr role="row" class="heading">
                                    <th>
                                        Order ID
                                    </th>
                                    <th >
                                        Application
                                    </th>
                                    <th >
                                        Price
                                    </th>
                                    <th >
                                        Status
                                    </th>
                                    <!-- <th class="actions no-sort">
                                        Actions
                                    </th> -->
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($orderHistory['data']) && !empty($orderHistory['data']))
                                @foreach ($orderHistory['data'] as $key => $val)
                                <tr>
                                    <td><span class="row-type"><a href="<?php
                                            if ($val['e_request_type'] == "Place Order") {
                                                echo ADMIN_URL . 'order/detail/' . $hashids->encode($val['order_id']);
                                            } else {
                                                echo ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['order_id']);
                                            }
                                            ?>">{{ $val['v_order_id'] }}</a></span></td>
                                    <td>
                                        <?php
                                        if ($val['is_cart_order'] == '1'):
                                            $application = '-';
                                        else:
                                            $application = '';
                                            if ($val['request_type'] == "Vectors") {
                                                $application = 'Vector Art';
                                            } else {
                                                $application = (isset($val['my_order_detail']['order_application']['name']) ? $val['my_order_detail']['order_application']['name'] : '');
                                            }
                                        endif;
                                        ?>
                                        {{ $application }}
                                    </td>
                                    <td>{{$val['total_cost']}}</td>
                                    <td>
                                        <?php
                                        if ($val['order_is_delete'] == 1) {
                                            ?>
                                            {{-- <span class="badge outline-badge-danger">Canceled</span> --}}
                                            <?php
                                        } else {
                                            ?>
                                            {{-- <span class="badge outline-badge-primary"> --}}
                                            <?php
                                            // if ($val['e_request_type'] == "Place Order") {
                                            //     if ($val['i_order_status_id'] == '4') {
                                            //         $status = 'Designer Assigned';
                                            //     } else if (in_array($val['i_order_status_id'], [2, 3, 5])) {
                                            //         $status = 'In-Process';
                                            //     } else if ($val['i_order_status_id'] == '8') {
                                            //         $status = 'QC complete';
                                            //     } else if ($val['i_order_status_id'] == '6') {
                                            //         $status = 'Completed';
                                            //     } else if ($val['i_order_status_id'] == '7') {
                                            //         $status = 'Paid';
                                            //     } else if ($val['i_order_status_id'] == '1') {
                                            //         $status = 'New Order';
                                            //     } else if ($val['is_sewout'] == '0' && $val['i_order_status_id'] == '10') {
                                            //         $status = 'Quality check';
                                            //     } else {
                                            //         $status = 'In-Process';
                                            //     }
                                            //     echo $status;
                                            // } else {
                                            //     echo 'Quote';
                                            // }
                                            ?>
                                            {{-- </span> --}}
                                            <?php
                                        }
                                        ?>
                                        <?php
                                        if ($val['order_is_delete'] == 1) {
                                            $status = '<span class="badge outline-badge-danger">Canceled</span>';
                                        } else if ($val['is_on_hold'] == '1') {
                                            $status = '<span class="badge outline-badge-danger">Hold</span>';
                                        } else if ($val['i_order_status_id'] == '4') {
                                            $status = '<span class="badge outline-badge-primary">Designer Assigned</span>';
                                        } else if (in_array($val['i_order_status_id'], [2, 3])) {
                                            $status = '<span class="badge outline-badge-primary">In-Process</span>';
                                        } else if ($val['i_order_status_id'] == '5') {
                                            if (empty($val['d_reopen_date'])) {
                                                $status = '<span class="badge outline-badge-primary">In-Process</span>';
                                            } elseif ($val['i_designer_id'] == null) {
                                                $status = '<span class="badge outline-badge-primary">Edit Requested</span>';
                                            } else {
                                                $status = '<span class="badge outline-badge-primary">Edit In-Process</span>';
                                            }
                                        } else if ($val['i_order_status_id'] == '10') {
                                            if (empty($val['d_reopen_date'])) {
                                                $status = '<span class="badge outline-badge-primary">In-Process</span>';
                                            } else {
                                                $status = '<span class="badge outline-badge-primary">Edit In-Process</span>';
                                            }
                                        } else if ($val['i_order_status_id'] == '8') {
                                            $status = '<span class="badge outline-badge-primary">QC Completed</span>';
                                        } else if ($val['i_order_status_id'] == '6') {
                                            $status = '<span class="badge outline-badge-primary">Completed</span>';
                                        } else if ($val['i_order_status_id'] == '7') {
                                            if ($val['is_paid_order_reopend'] == '1') {
                                                if ($val['i_designer_id'] == null) {
                                                    $status = '<span class="badge outline-badge-primary status-paid-orders">Paid</span><span class="badge outline-badge-primary">Edit Requested</span>';
                                                } else {
                                                    $status = '<span class="badge outline-badge-primary status-paid-orders">Paid</span><span class="badge outline-badge-primary">Edit In-Process</span>';
                                                }
                                            } else if ($val['is_paid_order_reopend'] == '3') {
                                                $status = '<span class="badge outline-badge-primary status-paid-orders">Paid</span><span class="badge outline-badge-primary">Edit In-Process</span>';
                                            } else if ($val['is_paid_order_reopend'] == '2') {
                                                $status = '<span class="badge outline-badge-primary status-paid-orders">Paid</span><span class="badge outline-badge-primary">QC Completed</span>';
                                            } else {
                                                $status = '<span class="badge outline-badge-primary">Paid</span>';
                                            }
                                        } else if ($val['i_order_status_id'] == '1') {
                                            if ($val['e_request_type'] == "Place Order") {
                                                $status = '<span class="badge outline-badge-primary">New Order</span>';
                                            } else if ($val['e_request_type'] == "Get A Quote") {
                                                $status = '<span class="badge outline-badge-primary">New Quote</span>';
                                            }
                                        } else {
                                            $status = '<span class="badge outline-badge-primary">In-Process</span>';
                                        }
                                        echo $status;
                                        ?>
                                    </td>
                                <!-- <td class="text-center"><a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="" href="" title="View"><i class="fa fa-eye"></i> View </a></td> -->
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td class="text-center" colspan="4">No orders found </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="widget-header p-0">
            <div class="row">
                <div class="col-sm-12 col-12">
                    <h4 class="right-header">Private Note</h4>
                    <form role="form" method="post" class="form-horizontal" id="privateNoteFrm" name="privateNoteFrm" onsubmit="return false;">
                        <input type="hidden" value="{{ $cid }}" name="cust_id" />
                        <div class="col-md-12">
                            <textarea id="private_note" name="private_note" class="form-control form-filter required" rows="3" >{{$record->customer->private_note}}</textarea>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-outline-primary blue-madison button-next mt-3 mb-3 float-right" id="private_note_btn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="widget-header p-0">
            <div class="row">
                <div class="col-sm-12 col-12">
                    <h4 class="right-header">Labels</h4>
                    @if($record->v_order_id <= LAST_OLD_ORDER)
                    <p class="ml-3"><span class="badge outline-badge-danger">Old Order</span></p>
                    @endif
                    @if($record->new_customer)
                    <p class="ml-3"><span class="badge outline-badge-primary">New Customer</span></p>
                    @else 
                    <p class="ml-3">No Labels added.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@include('admin.orders.customer-unpaid-orders-modal',['UnpaidOrders' => (isset($UnpaidOrders)?$UnpaidOrders:0),'cid'=>$cid])