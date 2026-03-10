@extends(ADMIN_LAYOUT)
@section('content')
<script type="text/javascript" src="{{ ASSET_URL }}js/dashboard-table-ajax.js"></script>
<style>
    .dashboard-stat.blue-madison {background-color: #e1e1e1 !important; color: #3a3737 !important;}
    .dashboard-stat.blue-madison .details .number, .dashboard-stat.blue-madison .details .desc{color: #3a3737 !important;}
    .dashboard-stat.blue-madison .more{background-color: #e1e1e1 !important; color: #000 !important;font-weight: bold;}
    .breadcrumb-one .title{border-right:none !important;}

</style>
<div class="layout-px-spacing dashboard-stat table-order-pagi-full">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            <div class="title">
                <h3>{{ $title }}</h3>
            </div>
            <!-- <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page"><a href="javascript:void(0);">{{ $title }} List</a></li>
            </ol> -->
        </nav>

        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
        <!-- <div class="toggle-switch">
            <a class="btn btn-outline-primary" href="{{action('Admin\BaseController@backupDatabaseTables')}}">
                <i class="fa fa-database"></i>
                <span class="">Take Database Backup</span>
            </a>
        </div> -->
        @endif
    </div>

    @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')
    <!-- <div class="row layout-top-spacing" id="cancel-row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h4>Chat Notifications</h4>
                <div class="table-responsive mb-4">
                    <table class="table table-striped table-hover table-bordered datatable" id="chat_notifications_datatable" data-url="{{ADMIN_URL .'notifications/list-ajax/chat'}}">
                        <thead>
                            <tr role="row" class="heading">
                                <th width="70">Order ID</th>
                                <th>Comment</th>
                                <th class="actions no-sort" width="50"> <a href="{{ADMIN_URL.'notifications'}}">Check All </th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> -->
    <div class="row layout-top-spacing">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing underline-content">
            <div class="widget-content widget-content-area">
                <ul class="nav nav-tabs mb-3" id="lineTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active dashboard-list" id="admin-new-order" data-id="new_order_datatable" data-toggle="tab" href="#admin-new-order-list" role="tab" aria-controls="underline-home" aria-selected="true" data-type="new"> New Orders <span class="btn btn-outline-dark p-0 {{ ($responseData['new_order'] > 0 ?  '' : 'hide' )}}" id="new_order_count"> {{ ($responseData['new_order'] > 0 ? $responseData['new_order'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="admin-new-quotation" data-id="new_quotation_datatable" data-toggle="tab" href="#admin-new-quotation-list" role="tab" aria-controls="underline-profile" aria-selected="false" data-type="quote"> New Quotations <span class="btn btn-outline-dark p-0 {{ ($responseData['quote_order'] > 0 ?  '' : 'hide' )}}" id="new_quote_count"> {{ ($responseData['quote_order'] > 0 ?  $responseData['quote_order'] : '' )}} </span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="admin-edit-order" data-id="edited_order_datatable" data-toggle="tab" href="#admin-edit-order-list" role="tab" aria-controls="underline-contact" aria-selected="false" data-type="edit">New Edit Orders <span class="btn btn-outline-dark p-0 {{ ($responseData['order_new_edit'] > 0 ?  '' : 'hide' )}}" id="new_edit_count">{{ ($responseData['order_new_edit'] > 0 ? $responseData['order_new_edit'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="admin-in-process-order" data-id="in-process_order_datatable" data-toggle="tab" href="#admin-in-process-order-list" role="tab" aria-controls="underline-contact" aria-selected="false">In-Process Orders <span class="btn btn-outline-dark p-0 {{ ($responseData['in_process_order'] > 0 ?  '' : 'hide' )}}" id="new_edit_count">{{ ($responseData['in_process_order'] > 0 ? $responseData['in_process_order'] : '') }}</span></a>
                    </li>
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="admin-ready-order" data-id="ready_order_datatable" data-toggle="tab" href="#admin-ready-order-list" role="tab" aria-controls="underline-contact" aria-selected="false">Ready Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['ready_order']) && $responseData['ready_order'] > 0 ?  '' : 'hide' )}}" id="new_edit_count">{{ (isset($responseData['ready_order']) && $responseData['ready_order'] > 0 ? $responseData['ready_order'] : '') }}</span></a>
                    </li>
                    @endif
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')
                    <!--                    <li class="nav-item">
                                            <a class="nav-link dashboard-list" id="admin-hold-order" data-id="hold_order_datatable" data-toggle="tab" href="#admin-hold-order-list" role="tab" aria-controls="underline-contact" aria-selected="false">Hold Orders <span class="btn btn-outline-dark p-0 {{-- (isset($responseData['hold_order']) && $responseData['hold_order'] > 0 ?  '' : 'hide' )--}}" id="hold_count">{{-- (isset($responseData['hold_order']) && $responseData['hold_order'] > 0 ? $responseData['hold_order'] : '') --}}</span></a>
                                        </li>-->
                    @endif
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="admin-rush-order" data-id="rush_order_datatable" data-toggle="tab" href="#admin-rush-order-list" role="tab" aria-controls="underline-contact" aria-selected="false">Rush Orders <span class="btn btn-outline-dark p-0 {{(isset($responseData['rush_order']) && $responseData['rush_order'] > 0 ?  '' : 'hide' )}}" id="hold_count">{{(isset($responseData['rush_order']) && $responseData['rush_order'] > 0 ? $responseData['rush_order'] : '')}}</span></a>
                    </li>
                    @endif
                </ul>

                <div class="tab-content" id="lineTabContent-3">
                    <div class="tab-pane fade show active" id="admin-new-order-list" role="tabpanel" aria-labelledby="admin-new-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="new_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/new'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th>Customer ID</th>
                                                <th>Turnaround</th>
                                                <th>Stitch File</th>
                                                <th>Application</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="admin-new-quotation-list" role="tabpanel" aria-labelledby="admin-new-quotation">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="new_quotation_datatable" data-url="{{ADMIN_URL .'quotations/dashboard-list-ajax/new'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th >Order ID</th>
                                                <th >Customer ID</th>
                                                <th>Turnaround</th>
                                                <th>Stitch File</th>
                                                <th>Application</th>
                                                <th>Price</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="admin-edit-order-list" role="tabpanel" aria-labelledby="admin-edit-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="edited_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/edited'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th >Order ID</th>
                                                <th >Customer ID</th>
                                                <th class="no-sort">File</th>
                                                <th>Comment</th>
                                                <th class="actions no-sort"  width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="admin-in-process-order-list" role="tabpanel" aria-labelledby="admin-in-process-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="in-process_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/in-process'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th>Customer ID</th>
                                                <th>Remaining Hour</th>
                                                <th>User Status</th>
<!--                                                <th>Stitch File</th>
                                                <th>Application</th>-->
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')
                    <div class="tab-pane fade" id="admin-ready-order-list" role="tabpanel" aria-labelledby="admin-ready-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="ready_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/ready'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th>Customer ID</th>
                                                <th>Remaining Hour</th>
                                                <th>Turnaround</th>
                                                <th>Stitch File</th>
                                                <th>Application</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')
                    <!--                    <div class="tab-pane fade" id="admin-hold-order-list" role="tabpanel" aria-labelledby="admin-hold-order">
                                            <div class="row">
                                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                                    <div class="table-responsive mb-4">
                                                        <table class="table table-striped table-hover table-bordered datatable" id="hold_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/hold'}}">
                                                            <thead>
                                                                <tr role="row" class="heading">
                                                                    <th>Order ID</th>
                                                                    <th>Customer ID</th>
                                                                    <th>Remaining Hour</th>
                                                                    <th>Turnaround</th>
                                                                    <th>Stitch File</th>
                                                                    <th>Application</th>
                                                                    <th>Hold Remark</th>
                                                                    <th class="actions no-sort" width="50"> Actions </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>-->
                    @endif
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')
                    <div class="tab-pane fade" id="admin-rush-order-list" role="tabpanel" aria-labelledby="admin-rush-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="rush_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/rush'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th>Customer ID</th>
                                                <th>Remaining Hour</th>
                                                <th>Turnaround</th>
                                                <th>Stitch File</th>
                                                <th>Application</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @elseif(auth()->guard('admin')->user()->e_user_type == 'Designer')
    @if(isset($responseData['InProgressOrderID']) && $responseData['InProgressOrderID']>0)
    <script>
var InProgressOrderID = '<?php echo $responseData['InProgressOrderID'] ?>';
if (typeof InProgressOrderID !== 'undefined') {
    bootbox.confirm('Your order <b>$' + InProgressOrderID + '</b> is in-progress, are you want to continue?', function (confirmed) {
        if (confirmed) {
            $.post(ADMIN_URL + 'start-tracker-for-last-pause-order', function (data) {
                if (data == 'FALSE') {
                    toastr.error('Something went wrong. Try again.', 'Error!');
                } else if (data == 'TRUE') {
                    window.location.reload();
                    toastr.success('Tracker started for Order #' + InProgressOrderID, 'Success!');
                }
            });
        } else {
            $.post(ADMIN_URL + 'start-tracker-for-last-pause-order', {'continue': false}, function (data) {
                if (data == 'FALSE') {
                    toastr.error('Something went wrong. Try again.', 'Error!');
                } else if (data == 'TRUE') {
//                    toastr.success('Tracker started for Order #' + InProgressOrderID, 'Success!');
                }
//                window.location.reload();
            }
            );
        }
    });
}
    </script>
    @endif
    <div class="row layout-top-spacing">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing underline-content">
            <div class="widget-content widget-content-area">
                <ul class="nav nav-tabs mb-3" id="lineTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active dashboard-list" id="sampline-new-order" data-id="new_order_datatable" data-toggle="tab" href="#sampline-new-order-list" role="tab" aria-controls="underline-home" aria-selected="true"> New Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['new_order']) && $responseData['new_order'] > 0 ?  '' : 'hide' )}}" id="new_order_count"> {{ (isset($responseData['new_order']) && $responseData['new_order'] > 0 ? $responseData['new_order'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="sampling-in-process-order" data-id="in-process_order_datatable" data-toggle="tab" href="#sampling-in-process-order-list" role="tab" aria-controls="underline-profile" aria-selected="false"> In-Process Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['in_process_order']) && $responseData['in_process_order'] > 0 ?  '' : 'hide' )}}" id="in_progress_count">{{ (isset($responseData['in_process_order']) && $responseData['in_process_order'] > 0 ? $responseData['in_process_order'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="sampling-edit-order" data-id="edited_order_datatable" data-toggle="tab" href="#sampling-edit-order-list" role="tab" aria-controls="underline-contact" aria-selected="false">New Edit Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['order_new_edit']) && $responseData['order_new_edit'] > 0 ?  '' : 'hide' )}}" id="new_edit_count">{{ (isset($responseData['order_new_edit']) && $responseData['order_new_edit'] > 0 ? $responseData['order_new_edit'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="sampling-complete-order" data-id="completed_order_datatable" data-toggle="tab" href="#sampling-complete-order-list" role="tab" aria-controls="underline-contact" aria-selected="false">Completed Orders 
<!--                            <span class="btn btn-outline-dark p-0 {{ (isset($responseData['completed_order']) && $responseData['completed_order'] > 0 ?  '' : 'hide' )}}" id="new_edit_count"><?php // echo (isset($responseData['completed_order']) && $responseData['completed_order'] > 0 ? $responseData['completed_order'] : '')       ?></span>-->
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="lineTabContent-3">
                    <div class="tab-pane fade show active" id="sampline-new-order-list" role="tabpanel" aria-labelledby="sampline-new-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="new_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/new'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th>Turnaround</th>
                                                <th class="remaining-hour">Remaining Hour</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="sampling-in-process-order-list" role="tabpanel" aria-labelledby="sampling-in-process-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="in-process_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/in-process'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th >Order ID</th>
                                                <th>Turnaround</th> 
                                                <th>Time taken</th>
                                                <th>Status</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="sampling-edit-order-list" role="tabpanel" aria-labelledby="sampling-edit-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="edited_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/edited'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th >Order ID</th>
                                                <th >File</th>
                                                <th >New comment</th>
                                                <th >Past work-time</th>
                                                <th class="actions no-sort"  width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="sampling-complete-order-list" role="tabpanel" aria-labelledby="sampling-complete-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="completed_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/completed'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th >File</th>
                                                <th>Time taken</th>
                                                <th class="actions no-sort"  width="50"> Actions </th>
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
    </div>

    @elseif(auth()->guard('admin')->user()->e_user_type == 'Sampling User' )
    <div class="row layout-top-spacing">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing underline-content">
            <div class="widget-content widget-content-area">
                <ul class="nav nav-tabs mb-3" id="lineTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active dashboard-list" id="sampline-new-order" data-id="new_order_datatable" data-toggle="tab" href="#sampline-new-order-list" role="tab" aria-controls="underline-home" aria-selected="true"> New Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['new_order']) && $responseData['new_order'] > 0 ?  '' : 'hide' )}}" id="new_order_count"> {{ (isset($responseData['new_order']) && $responseData['new_order'] > 0 ? $responseData['new_order'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="sampling-in-process-order" data-id="in-process_order_datatable" data-toggle="tab" href="#sampling-in-process-order-list" role="tab" aria-controls="underline-profile" aria-selected="false"> In-Process Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['in_process_order']) && $responseData['in_process_order'] > 0 ?  '' : 'hide' )}}" id="new_edit_count">{{ (isset($responseData['in_process_order']) && $responseData['in_process_order'] > 0 ? $responseData['in_process_order'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="sampling-edit-order" data-id="edited_order_datatable" data-toggle="tab" href="#sampling-edit-order-list" role="tab" aria-controls="underline-contact" aria-selected="false">New Edit Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['order_new_edit']) && $responseData['order_new_edit'] > 0 ?  '' : 'hide' )}}" id="new_edit_count">{{ (isset($responseData['order_new_edit']) && $responseData['order_new_edit'] > 0 ? $responseData['order_new_edit'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="sampling-complete-order" data-id="completed_order_datatable" data-toggle="tab" href="#sampling-complete-order-list" role="tab" aria-controls="underline-contact" aria-selected="false">Completed Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['completed_order']) && $responseData['completed_order'] > 0 ?  '' : 'hide' )}}" id="new_edit_count">{{ (isset($responseData['completed_order']) && $responseData['completed_order'] > 0 ? $responseData['completed_order'] : '') }}</span></a>
                    </li>
                </ul>

                <div class="tab-content" id="lineTabContent-3">
                    <div class="tab-pane fade show active" id="sampline-new-order-list" role="tabpanel" aria-labelledby="sampline-new-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="new_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/new'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th>Turnaround</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="sampling-in-process-order-list" role="tabpanel" aria-labelledby="sampling-in-process-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="in-process_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/in-process'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th >Order ID</th>
                                                <th>Turnaround</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="sampling-edit-order-list" role="tabpanel" aria-labelledby="sampling-edit-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="edited_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/edited'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th >Order ID</th>
                                                <th >File</th>
                                                <th class="actions no-sort"  width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="sampling-complete-order-list" role="tabpanel" aria-labelledby="sampling-complete-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="completed_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/completed'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th >File</th>
                                                <th class="actions no-sort"  width="50"> Actions </th>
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
    </div>

    @elseif(auth()->guard('admin')->user()->e_user_type == 'Quality Control')
    <div class="row layout-top-spacing">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing underline-content">
            <div class="widget-content widget-content-area">
                <ul class="nav nav-tabs mb-3" id="lineTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active dashboard-list" id="qc-new-order" data-id="new_order_datatable" data-toggle="tab" href="#qc-new-order-list" role="tab" aria-controls="underline-home" aria-selected="true"> New Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['new_order']) && $responseData['new_order'] > 0 ?  '' : 'hide' )}}" id="new_order_count"> {{ (isset($responseData['new_order']) && $responseData['new_order'] > 0 ? $responseData['new_order'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="qc-pending-order" data-id="in-process_order_datatable" data-toggle="tab" href="#qc-pending-order-list" role="tab" aria-controls="underline-profile" aria-selected="false"> Pending Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['pending_order']) && $responseData['pending_order'] > 0 ?  '' : 'hide' )}}" id="new_edit_count">{{ (isset($responseData['pending_order']) && $responseData['pending_order'] > 0 ? $responseData['pending_order'] : '') }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dashboard-list" id="qc-complete-order" data-id="completed_order_datatable" data-toggle="tab" href="#qc-complete-order-list" role="tab" aria-controls="underline-contact" aria-selected="false">Completed Orders <span class="btn btn-outline-dark p-0 {{ (isset($responseData['completed_order']) && $responseData['completed_order'] > 0 ?  '' : 'hide' )}}" id="new_edit_count">{{ (isset($responseData['completed_order']) && $responseData['completed_order'] > 0 ? $responseData['completed_order'] : '') }}</span></a>
                    </li>
                </ul>

                <div class="tab-content" id="lineTabContent-3">
                    <div class="tab-pane fade show active" id="qc-new-order-list" role="tabpanel" aria-labelledby="qc-new-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="new_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/new'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th>Turnaround</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="qc-pending-order-list" role="tabpanel" aria-labelledby="qc-pending-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="in-process_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/pending'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th >Order ID</th>
                                                <th>Turnaround</th>
                                                <th class="actions no-sort" width="50"> Actions </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="qc-complete-order-list" role="tabpanel" aria-labelledby="qc-complete-order">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="completed_order_datatable" data-url="{{ADMIN_URL .'orders/dashboard-list-ajax/completed'}}">
                                        <thead>
                                            <tr role="row" class="heading">
                                                <th>Order ID</th>
                                                <th >File</th>
                                                <th class="actions no-sort"  width="50"> Actions </th>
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
    </div>
    @endif
</div>
<script>

    $(document).ready(function () {
//    $('#search_order_btn').click(function () {
//        searchOrder();
//    });
//
//    $('#search_order_id').keyup(function () {
//        var orderId = $('#search_order_id').val();
//
//        if ($.trim(orderId) !== '') {
//            $('#order_search_error').addClass('hide');
//        }
//    });
//
//    $('#search_order_id').keypress(function () {
//        var keycode = (event.keyCode ? event.keyCode : event.which);
//        if (keycode == '13') {
//            searchOrder();
//        }
//    });
//
//    function searchOrder() {
//        var orderId = $('#search_order_id').val();
//
//        if ($.trim(orderId) !== '') {
//            $('#search_order_btn').text('Searching...').attr('disabled', 'disabled');
//
//            $.post(ADMIN_URL + 'search-order', {orderId: orderId}, function (data) {
//                console.log(data);
//                if (data.status == 'TRUE') {
//                    window.location.href = data.url;
//
//                } else if (data.status == 'NOT_FOUND') {
//                    $('#order_search_error').text('The order id not found.').removeClass('hide');
//
//                } else {
//                    $('#order_search_error').text('Something went wrong. Try again.').removeClass('hide');
//                }
//                $('#search_order_btn').text('Search').removeAttr('disabled');
//            });
//
//        } else {
//            $('#order_search_error').text('Please enter order Id.').removeClass('hide');
//        }
//    }
        /*var url = '';
         var ids = $('.datatable').map(function () {
         return $(this).attr('id');
         });
         $.each(ids, function (key, id) {
         url = $('#' + id).data('url');
         DashboardTableAjax.init(id, url, [0, "desc"]);
         });*/
        var datatableId = '';
        var url = '';
        url = $('#new_order_datatable').data('url');
        datatableId = "new_order_datatable";
        DashboardTableAjax.init(datatableId, url, []);
        $(document).on('click', '.dashboard-list', function () {
            var type = $(this).attr('data-type');
            var datatableId = $(this).attr('data-id');
            var url = $('#' + datatableId).data('url');
            $("#" + datatableId).dataTable().fnDestroy();
            DashboardTableAjax.init(datatableId, url, []);
            // if(type == 'new') {
            //     $("#new_order_count").fadeOut();
            // } else if (type == 'quote') {
            //     $("#new_quote_count").fadeOut();
            // } else if (type == 'edit') {
            //     $("#new_edit_count").fadeOut();
            // }
        });
        $(".fancybox-button").fancybox({
            groupAttr: 'data-rel',
            prevEffect: 'none',
            nextEffect: 'none',
            closeBtn: true,
            helpers: {
                title: {
                    type: 'inside'
                }
            }
        });
    })
</script>
@stop
