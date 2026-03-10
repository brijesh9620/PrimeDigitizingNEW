@extends(ADMIN_LAYOUT)
@section('content')

<div class="layout-px-spacing  table-order-pagi-half">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}customers">Customers</a></li>
        <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
    </ol>
    <!--</nav>-->
</div>


<?php
if (Session::has('account_warning_message')):
    ?>
    <script type="text/javascript">
        toastr.error('<?php echo Session::get('account_warning_message') ?>', 'Error!');
    </script>
    <?php
endif;
?>
<div class="row layout-spacing">
    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 layout-top-spacing">
        <div class="education layout-spacing">
            <div class="widget-content widget-content-area">
                <div class="row">
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8">
                        <?php
                        if ($record->customer_level_id == 1) {
                            $class = 'outline-badge-success';
                        } elseif ($record->customer_level_id == 2) {
                            $class = 'outline-badge-info';
                        } elseif ($record->customer_level_id == 3) {
                            $class = 'outline-badge-warning';
                        }
                        ?>
                        <h3 class="cust-number">{{ $record->v_cust_id }} <span class="badge {{$class}}">{{$record->name}}</span> <span class="ml-1 view_heading">Last Updated: {{ date('d-m-Y H:i A', strtotime($record->customer_updated_at)) }}</span></h3>
                        @if($record->e_allow_monthly_payment == '1')
                        <!--<h3><span class="view_heading">Next Payment On: {{ date('m-d-Y H:i A', strtotime($record->next_payment_date)) }}</span><span class="badge outline-badge-primary ml-2"><?php echo ucfirst($record->payment_duration) ?></span>-->
                        @endif

                        </h3>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                        <div class="actions float-right">
                            <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                                <div class="btn-group" role="group">
                                    <button id="btnGroupVerticalDrop1" type="button" class="btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Actions
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">
                                        <a class="dropdown-item" rel="{{$id}}" href="{{ADMIN_URL}}customer/edit/{{$id}}" title="Edit" ><i class="fa fa-edit"></i> Edit </a>
                                        @if($record->deleted_at !=null)
                                        <a class="dropdown-item text-danger delete_view" id="delete_application" rel="{{$id}}" delete-url="{{ADMIN_URL}}customer/delete/{{$id}}" title="Delete" ><i class="fa fa-times"></i> Delete </a>
                                        @endif
                                        @if($record->is_archived == 0)
                                        <a class="dropdown-item archive_customer archive_view" rel="{{$id}}" data-url="{{ADMIN_URL}}customer/archive/{{$id}}" title="Archive" ><i class="fa fa-archive"></i> Archive </a>
                                        @else
                                        <a class="dropdown-item restore_customer archive_view" rel="{{$id}}" data-url="{{ADMIN_URL}}customer/restore/{{$id}}" title="Restore" ><i class="fa fa-folder"></i> Restore </a>
                                        @endif
                                        <a class="dropdown-item open-login-confirmation-popup" rel="{{$id}}" href="javascript:;" data-username="{{ $record->v_firstname . ' ' . $record->v_lastname }}" data-href="{{ADMIN_URL}}customers/login-as-customer/{{$id}}" title="Login As Customer" ><i class="fa fa-lock"></i> Login As Customer </a>
                                        <a class="dropdown-item" id="password-reset-from-admin" data-id="{{$id}}" href="javascript:;" data-username="{{ $record->v_firstname . ' ' . $record->v_lastname }}" title="Send forgot password link"><i class="fa fa-lock"></i> Send forget password link </a>
                                        <a class="dropdown-item" href="{{ADMIN_URL}}payments/add?customer={{$id}}" title="Add payment"><i class="fa fa-exchange"></i> Add payment </a>                    
                                        <?php if ($record->e_allow_monthly_payment == '0') { ?>
                                            <a class="dropdown-item" id="allow-monthly-payment-title" href="#allow_monthly_payment_modal" data-toggle="modal"  data-backdrop="static" data-keyboard="false" data-id="{{$id}}" title="Allow monthly payment"><i class="fa fa-lock"></i> Allow auto payment </a>
                                        <?php } else { ?>
                                            <a class="dropdown-item text-danger" id="cancel-monthly-payment" href="javascript:;" data-id="{{$id}}" title="Cancel monthly payment"><i class="fa fa-times"></i> Cancel {{$record->payment_duration}} payment </a> 
                                        <?php } ?>
                                        <a class="dropdown-item" id="change-customer-level_btn" href="#change_customer_level_modal" data-toggle="modal"  data-backdrop="static" data-keyboard="false" data-id="{{$id}}" data-level="{{($current_level)}}" title="Change Customer Level"><i class="fa fa-edit"></i> Change Customer Level</a>
                                        <a class="dropdown-item generate-login-link-cls" rel="{{$id}}" href="javascript:;" data-href="{{ADMIN_URL}}customers/generate-login-link/{{$id}}" title="Generate Login Link"><i class="fa fa-lock"></i> Generate Login Link</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>First Name </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static">{{ $record->v_firstname }}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Last Name </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static">{{ $record->v_lastname }}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Email </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static">{{ $record->v_email }}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Phone </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static text-primary">{{ $record->v_phone}}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Join Date </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static">{{ date('d-m-Y H:i A', strtotime($record->customer_created_at)) }}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Company Name </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static">{{ $record->v_company_name}}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Cc Email </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static">{{ $record->v_comp_email}}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Address </strong></label>
                        </div>
                        <div class="col-8">
                            <?php
                            $data = explode("$$", $record->v_address_line_1);
                            $v_address_line_1 = '';
                            $v_address_line_2 = '';
                            $v_city = '';
                            $v_state = '';
                            $v_zipcode = '';
                            if (count($data) > 1) {
                                $v_address_line_1 = $data[0];
                                $v_address_line_2 = ($data[1] ? ' ' . $data[1] : '');
                                $v_city = ($data[2] ? ', ' . $data[2] : '');
                                $v_state = ($data[3] ? ', ' . $data[3] : '');
                                $v_zipcode = ($data[4] ? ' - ' . $data[4] : '');
                            }
                            ?>
                            <p class="form-control-static">{{$v_address_line_1}}{{$v_address_line_2}}{{$v_city}}{{$v_zipcode}}{{$v_state}}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Work/Company Mobile </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static">{{ $record->v_comp_phone }}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Email Verified </strong></label>
                        </div>
                        <div class="col-8">
                            <p class="form-control-static">{{ $record->e_email_verification == '1' ? 'Verified' : 'Not Verified' }}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label class="control-label"><strong>Signup IP </strong></label>
                        </div>
                        <div class="col-8">
                            <?php
                            $location = json_decode($record->v_signup_ip_location);
                            ?>
                            <p class="form-control-static">{{ $record->v_signup_ip }}{{ !empty($location) ? " (".($location->cityName != '' ? $location->cityName  : "").",".($location->countryName != '' ? $country['country_name'] : "") .")": "" }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
    <div class="col-xl-9 col-lg-9 col-md-9 col-sm-12 layout-top-spacing">
        <div class="skills layout-spacing underline-content">
            <div class="widget-content widget-content-area">
                <ul class="nav nav-tabs mb-3" id="lineTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (!isset($getData['t']) && empty($getData)) ? 'active' : '' ?>" id="underline-home-tab" data-toggle="tab" href="#underline-home" role="tab" aria-controls="underline-home" aria-selected="true"> Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="underline-payment-tab" data-toggle="tab" href="#underline-payment" role="tab" aria-controls="underline-payment" aria-selected="false">Payment Settings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (isset($getData) && !empty($getData)) ? 'active' : '' ?>" id="underline-profile-tab" data-toggle="tab" href="#underline-profile" role="tab" aria-controls="underline-profile" aria-selected="false"> Invoice</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="underline-account-tab" data-toggle="tab" href="#underline-account" role="tab" aria-controls="underline-account" aria-selected="false">Account Settings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="underline-contact-tab" data-toggle="tab" href="#underline-contact" role="tab" aria-controls="underline-contact" aria-selected="false">Login Logs</a>
                    </li>
                </ul>
                <div class="tab-content" id="lineTabContent-3">
                    <div class="tab-pane fade  <?php echo (!isset($getData['t']) && empty($getData)) ? 'show active' : '' ?>" id="underline-home" role="tabpanel" aria-labelledby="underline-home-tab">
                        @include('admin.customers.order_index')
                    </div>
                    <div class="tab-pane fade show" id="underline-payment" role="tabpanel" aria-labelledby="underline-payment-tab">
                        <ul class="nav nav-tabs" id="account-settingsTab" role="tablist">
                            <li class="nav-item waves-effect waves-light">
                                <a class="nav-link active" id="auto-tab" data-toggle="tab" href="#auto-settings" role="tab" aria-controls="auto" aria-selected="false">Auto Payment Settings</a>
                            </li>
                            <li class="nav-item waves-effect waves-light">
                                <a class="nav-link" id="add-customer-tab" data-toggle="tab" href="#add-customer-payment" role="tab" aria-controls="monthly" aria-selected="false">Add Customer Payment</a>
                            </li>
                            @if($orderTotal > 0 && ($paymentReceived == '1' || $isPaymentAvailable == '1'))
                            <li class="nav-item waves-effect waves-light">
                                <a class="nav-link" id="add-monthly-tab" data-toggle="tab" href="#add-monthly-payment" role="tab" aria-controls="add-monthly" aria-selected="false">Add Monthly Payment</a>
                            </li>
                            @endif
                        </ul>
                        <div class="tab-content" id="account-settings-divTab">
                            <div class="tab-pane fade show active" id="auto-settings" role="tabpanel" aria-labelledby="auto-tab">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="education layout-spacing customer-payment-settings">
                                            <div class="widget-content widget-content-area">
                                                <h3 class="">Allow Auto Payment</h3>

                                                <label class="switch s-icons s-outline s-outline-primary  mr-2">
                                                    <input type="checkbox" class="switch" id="allow-monthly-payment" data-url="customers/sewout-settings/is_manual_payment" data-duration="<?php echo isset($record->payment_duration) ? $record->payment_duration : "" ?>" data-id="{{$id}}" title="Allow auto payment" {{isset($record->e_allow_monthly_payment) && $record->e_allow_monthly_payment == 1 ? "checked" : "" }} >
                                                        <span class="slider"></span>
                                                </label>
                                                <span class="switch-text">Allow customer to auto payment</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-8 col-sm-8 col-md-8 allow-auto-payment <?php echo ($record->e_allow_monthly_payment == '0') ? 'hide' : '' ?>">
                                        <div class="education layout-spacing">
                                            <div class="widget-content widget-content-area">
                                                <h5>
                                                    <span class="order-date monthly_payment_date">{{($record->payment_duration == 'monthly') ? date("M-Y", strtotime("-1 months", strtotime($record->next_payment_date))) : date("d M", strtotime("-1 week", strtotime($record->next_payment_date))) . ' - ' . date("d M", strtotime($record->next_payment_date))}} 
                                                        @if($paymentReceived == '1')
                                                        <span class="badge badge-red declined m-0">Declined</span>
                                                        @endif
                                                    </span>                            

                                                    @if($paymentReceived == '1')
                                                    <div class="acition-btn">
                                                        <a class="float-right view-report-link" href="{{$invoice_generate_url}}" target="_blank">View Report</a>
                                                    </div>                               
                                                    @endif
                                                </h5>

                                                <div class="total-order w-100">
                                                    <p><a href="#order_monthly_payment" data-toggle="modal" id="order_monthly_payment_popup">Total Orders : <span class="monthly_order_total_orders">{{$totalOrders}}</span></a><br/>Total Amount : $<span class="monthly_order_total_amount">{{$orderTotal}}</span></p>
                                                    {{-- @if($paymentReceived == '1')
                                                    <a class="btn btn-primary float-right ml-2 buy-now-btn monthly_payment_failed" href="javascript:void(0);">Pay Now</a>
                                                    @elseif($isPaymentAvailable == '1')
                                                    <a class="btn btn-primary float-right ml-2 buy-now-btn monthly_payment_available" href="javascript:void(0);">Pay Now</a>
                                                    @endif   --}}
                                                </div>

                                                <div class="date-view-order">
                                                    <span class="float-left monthly_due_date">Due Date: {{date("d M Y", strtotime($record->next_payment_date))}}</span>
                                                    <span class="float-right"><a class="float-right" href="#monthly" id="view_all_report_tab">View All Report</a></span>
                                                    {{-- <a class="nav-link active float-right" id="monthly-tab" data-toggle="tab" href="#monthly" role="tab" aria-controls="monthly" aria-selected="true">View All Report</a> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row allow-auto-payment <?php echo ($record->e_allow_monthly_payment == '0') ? 'hide' : '' ?>">
                                    <div class="col-5">
                                        <div class="education layout-spacing customer-notification-settings">
                                            <div class="widget-content widget-content-area">
                                                <div class="alert sewout_status_success_message alert-success display-hide" id="status_success">
                                                    <span class="close" data-close="alert"></span>
                                                    {{STATUS_SUCCESS}}
                                                </div>
                                                <h3 class="">Manual Payment</h3>
                                                <label class="switch s-icons s-outline s-outline-primary  mr-2">
                                                    <input type="checkbox" name="sewout" class="switch" id="sewout" value="customers/sewout-settings/is_manual_payment" {{isset($record->is_manual_payment) && $record->is_manual_payment == 1 ? "checked" : "" }}>
                                                        <span class="slider"></span>
                                                </label>
                                                <span class="switch-text">Allow customer to pay manually. (No need to save card)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-7">
                                        <div class="education layout-spacing customer-notification-settings">
                                            <div class="widget-content widget-content-area">
                                                <h3 class="">Old invoice payment not received</h3>
                                                <form role="form" action="{{action('Admin\CustomersController@autoCanceledLimitSetting', ['id'=> $id] )}}" name="update_canceled_setting" class="form-horizontal" id="update_canceled_setting" method="post" enctype="multipart/form-data">
                                                    <div class="form-group">
                                                        <label class="switch s-icons s-outline s-outline-primary  mr-2">
                                                            <input type="checkbox" name="order_payment" class="switch" id="order_payment" {{isset($record->is_get_old_order_payment) && $record->is_get_old_order_payment == 1 ? "checked" : "" }}>
                                                                <span class="slider"></span>
                                                        </label>
                                                        <span class="switch-text">Allow customer to place an order if last invoice is not paid. </span>
                                                    </div>

                                                    <div class="form-group canceled_limit {{isset($record->is_get_old_order_payment) && $record->is_get_old_order_payment == 1 ? '' : 'hide' }}">
                                                        <label for="inputAddress">Auto payment canceled limit (In days) </label>
                                                        <!--<input type="text" name="canceled_limit" placeholder="Auto payment canceled limit (In days)" class="form-control input-icon {{isset($record->is_get_old_order_payment) && $record->is_get_old_order_payment == 1 ? 'required' : '' }}" id="canceled_limit" value="{{$record->auto_canceled_limit}}" />-->
                                                        <!--                                                        <label for="inputAddress">Due date </label>
                                                        -->                                                      <input type="text" name="canceled_limit" placeholder="Due date" class="form-control input-icon {{isset($record->is_get_old_order_payment) && $record->is_get_old_order_payment == 1 ? 'required' : '' }} auto_payment_due_date" id="canceled_limit" value="{{isset($record->auto_canceled_limit) && strtotime($record->auto_canceled_limit) > 0 ? date('m/d/Y', strtotime($record->auto_canceled_limit)) : date('m/7/Y', strtotime('+1 month'))}}" />
                                                    </div>

                                                    <button type="submit" class="btn btn-primary mt-3" id="survey-form-btn" ><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade show" id="add-customer-payment" role="tabpanel" aria-labelledby="add-customer-tab">
                                @include('admin.order_transactions.add_customer_payment',['id' => $id])
                            </div>
                            @if($orderTotal > 0 && ($paymentReceived == '1' || $isPaymentAvailable == '1'))
                            <div class="tab-pane fade show" id="add-monthly-payment" role="tabpanel" aria-labelledby="add-monthly-tab">
                                @include('admin.order_transactions.add_monthly_payment',['id' => $id])
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="tab-pane fade <?php echo (isset($getData) && !empty($getData)) ? 'show active' : '' ?>" id="underline-profile" role="tabpanel" aria-labelledby="underline-profile-tab">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item waves-effect waves-light <?php echo (!isset($getData['t']) && empty($getData)) ? 'active' : ((isset($getData['t']) && $getData['t'] == 1) ? 'active' : '') ?>">
                                <a class="nav-link <?php echo (!isset($getData['t']) && empty($getData)) ? 'active' : ((isset($getData['t']) && $getData['t'] == 1) ? 'active' : '') ?>" id="single-tab" data-toggle="tab" href="#single" role="tab" aria-controls="single" aria-selected="false" aria-expanded="true">Single Invoice</a>
                            </li>

                            <li class="nav-item waves-effect waves-light <?php echo (!isset($getData['t']) && empty($getData)) ? '' : ((isset($getData['t']) && $getData['t'] == 2) ? 'active' : '') ?>" id="monthly_invoice">
                                <a class="nav-link <?php echo (!isset($getData['t']) && empty($getData)) ? '' : ((isset($getData['t']) && $getData['t'] == 2) ? 'active' : '') ?>" id="monthly-tab" data-toggle="tab" href="#monthly" role="tab" aria-controls="monthly" aria-selected="false">Monthly Invoice</a>
                            </li>
                            <li class="nav-item waves-effect waves-light">
                                <a class="nav-link" id="group-tab" data-toggle="tab" href="#group" role="tab" aria-controls="group" aria-selected="false">Group Invoice</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="myInvoiceTab">
                            <div class="tab-pane fade show <?php echo (!isset($getData['t']) && empty($getData)) ? 'active' : ((isset($getData['t']) && $getData['t'] == 1) ? 'active' : '') ?>" id="single" role="tabpanel" aria-labelledby="single-tab">
                                @include('admin.customers.invoice')
                            </div>
                            <div class="tab-pane fade show <?php echo (!isset($getData['t']) && empty($getData)) ? '' : ((isset($getData['t']) && $getData['t'] == 2) ? 'active' : '') ?>" id="monthly" role="tabpanel" aria-labelledby="monthly-tab">
                                @include('admin.customers.monthly_invoice')
                            </div>
                            <div class="tab-pane fade" id="group" role="tabpanel" aria-labelledby="group-tab">
                                @include('admin.customers.group_invoice')
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade " id="underline-account" role="tabpanel" aria-labelledby="underline-account-tab">
                        <ul class="nav nav-tabs" id="account-settingsTab" role="tablist">
                            <li class="nav-item waves-effect waves-light active">
                                <a class="nav-link active" id="single-tab" data-toggle="tab" href="#email-settings" role="tab" aria-controls="single" aria-selected="false" aria-expanded="true">Email Settings</a>
                            </li>
                            <li class="nav-item waves-effect waves-light">
                                <a class="nav-link" id="monthly-tab" data-toggle="tab" href="#sewout-settings" role="tab" aria-controls="monthly" aria-selected="false">Sewout Settings</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="account-settings-divTab">
                            <div class="tab-pane fade show active" id="email-settings" role="tabpanel" aria-labelledby="single-tab">
                                <div class="education layout-spacing customer-notification-settings">
                                    <div class="widget-content widget-content-area">
                                        <h3 class="">Email Notification settings</h3>
                                        <div class="alert status_success_message alert-success display-hide" id="status_success">
                                            <span class="close" data-close="alert"></span>
                                            {{STATUS_SUCCESS}}
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2">
                                                    <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_inprocess_active" {{isset($notification_record->is_email_inprocess_active) && $notification_record->is_email_inprocess_active == 1 ? "checked" : "" }}>
                                                        <span class="slider"></span>
                                                </label> 
                                                <span class="switch-text">In process</span>
                                            </div>

                                            <div class="col-6">
                                                <label class="switch s-icons s-outline s-outline-primary  mr-2">
                                                    <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_ready_active" {{isset($notification_record->is_email_ready_active) && $notification_record->is_email_ready_active == 1 ? "checked" : "" }}>
                                                        <span class="slider"></span>
                                                </label> 
                                                <span class="switch-text">Ready</span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2">
                                                    <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_cancelled_active" {{isset($notification_record->is_email_cancelled_active) && $notification_record->is_email_cancelled_active == 1 ? "checked" : "" }}>
                                                        <span class="slider"></span>
                                                </label> 
                                                <span class="switch-text">Canceled</span>
                                            </div>
                                            <div class="col-6">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2">
                                                    <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_paid_active" {{isset($notification_record->is_email_paid_active) && $notification_record->is_email_paid_active == 1 ? "checked" : "" }}>
                                                        <span class="slider"></span>
                                                </label> 
                                                <span class="switch-text">Paid</span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2">
                                                    <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_quote_recieved_active" {{isset($notification_record->is_email_quote_recieved_active) && $notification_record->is_email_quote_recieved_active == 1 ? "checked" : "" }}>
                                                        <span class="slider"></span>
                                                </label> 
                                                <span class="switch-text">Quotes recieved</span>
                                            </div>
                                            <div class="col-6">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2">
                                                    <input type="checkbox" name="notification" class="switch" id="notification" value="site_settings/notification-settings-account/is_email_edit_request_cancelled_active" {{isset($notification_record->is_email_edit_request_cancelled_active) && $notification_record->is_email_edit_request_cancelled_active == 1 ? "checked" : "" }}>
                                                        <span class="slider"></span>
                                                </label> 
                                                <span class="switch-text">Edit request canceled</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade show" id="sewout-settings" role="tabpanel" aria-labelledby="monthly-tab">
                                <div class="education layout-spacing customer-notification-settings">
                                    <div class="widget-content widget-content-area">
                                        <h3 class="">Sewout settings</h3>
                                        <div class="alert sewout_status_success_message alert-success display-hide" id="status_success">
                                            <span class="close" data-close="alert"></span>
                                            {{STATUS_SUCCESS}}
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2">
                                                    <input type="checkbox" name="sewout" class="switch sewout_mandatory" id="sewout" value="customers/sewout-settings/is_sewout_mandatory" {{isset($record->is_sewout_mandatory) && $record->is_sewout_mandatory == 1 ? "checked" : "" }}>
                                                        <span class="slider"></span>
                                                </label> 
                                                <span class="switch-text">Sewout mandatory for all orders, sewout price will be added in order price</span>
                                                <span class="text-danger">Note: It will set in priority </span>
                                                <div class="sewout_mandatory_option_div {{isset($record->is_sewout_mandatory) && $record->is_sewout_mandatory == 1 ? "" : "hide" }} ">
                                                    <label class='text-primary' style="margin-top:15px">
                                                        Select Mandatory Sewout Option <span class="text-danger"> *</span>
                                                    </label>
                                                    @if(isset($sewouts) && !empty($sewouts))
                                                    <div class="col-12">
                                                        <div class="n-chk" style="display:grid">
                                                            @foreach($sewouts as $key => $value)
                                                            <label class="new-control new-checkbox checkbox-primary">
                                                                <input type="radio" class="new-control-input switch required-least-one" name="sewout_mandatory_option" id="sewout_mandatory_option" value="{{ $key }}" groupid="order_type" {{(isset($record->sewout_mandatory_option) && $key == $record->sewout_mandatory_option)?'checked="checked"':''}}>
                                                                    <span class="new-control-indicator"></span> {{ $value }}
                                                            </label>
                                                            @endforeach
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <label class="switch s-icons s-outline s-outline-primary  mr-2">
                                                    <input type="checkbox" name="sewout" class="switch sewout_only" id="sewout" value="customers/sewout-settings/is_sewout" {{isset($record->is_sewout) && $record->is_sewout == 1 ? "checked" : "" }}>
                                                        <span class="slider"></span>
                                                </label>
                                                <span class="switch-text">Sewout</span>
                                                <div class="sewout_pay_later_div {{isset($record->is_sewout) && $record->is_sewout == 1 ? "" : "hide" }} ">
                                                    <label class="switch s-icons s-outline s-outline-primary  mr-2">
                                                        <input type="checkbox" name="is_sewout_later" class="switch" id="is_sewout_later" value="customers/sewout-settings/is_sewout_later" {{isset($record->is_sewout_later) && $record->is_sewout_later == 1 ? "checked" : "" }}>
                                                            <span class="slider"></span>
                                                    </label>
                                                    <span class="switch-text">Sewout Later</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="tab-pane fade" id="underline-contact" role="tabpanel" aria-labelledby="underline-contact-tab">
                        <div class="table-responsive mb-4">
                            <table class="table table-striped table-hover table-bordered display responsive nowrap" id="login_logs_ajax">
                                <thead>
                                    <tr role="row" class="heading">
                                        <th class="actions no-sort">
                                            #
                                        </th>
                                        <th>
                                            Customer ID
                                        </th>
                                        <th>
                                            Customer Name
                                        </th>
                                        <th>
                                            Time
                                        </th>
                                        <th class="no-sort">
                                            IP Address
                                        </th>
                                        <th>
                                            City
                                        </th>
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
@include('admin.customers.allow_monthly')
@include('admin.customers.monthly_payment_refund')
@include('admin.customers.monthly-order-list-modal',['record' => $record])
@include('admin.customers.change_customer_level')
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'customers/order-list-ajax/{{ $id }}';
        var orderBy = [0, "desc"];
                @if (auth()-> guard('admin')-> user()-> e_user_type == 'Admin')
                var orderBy = [0, "desc"];
                @endif
                TableAjax.init(url, orderBy);

        var url = ADMIN_URL + 'customer-login-logs/list-ajax/{{ $id }}';
        var orderBy = [0, "desc"];
                @if (auth()-> guard('admin')-> user()-> e_user_type == 'Admin')
                var orderBy = [0, "desc"];
                @endif
                LoginLogsAjax.init(url, orderBy);

        var url = ADMIN_URL + 'customers/customer-invoice/{{ $id }}';
        var invoice = '<?php echo (isset($getData) && !empty($getData) && isset($getData['inv'])) ? $getData['inv'] : '' ?>';
        if (typeof invoice !== 'undefined' && invoice != '') {
            var url = ADMIN_URL + 'customers/customer-invoice/{{ $id }}/' + invoice;
        }
        var orderBy = [0, "desc"];
                @if (auth()-> guard('admin')-> user()-> e_user_type == 'Admin')
                var orderBy = [1, "desc"];
                @endif
                InvoiceTableAJax.init(url, orderBy);

        var url = ADMIN_URL + 'customers/customer-monthly-invoice/{{ $id }}';
        var invoice = '<?php echo (isset($getData) && !empty($getData) && isset($getData['inv'])) ? $getData['inv'] : '' ?>';
        if (typeof invoice !== 'undefined' && invoice != '') {
            var url = ADMIN_URL + 'customers/customer-monthly-invoice/{{ $id }}/' + invoice;
        }
        var orderBy = [0, "desc"];
                @if (auth()-> guard('admin')-> user()-> e_user_type == 'Admin')
                var orderBy = [0, "desc"];
                @endif
                MonthlyTableAJax.init(url, orderBy);

        $("#login_logs_ajax_filter").hide();
        $(document).on('change', '#notification', function (e) {
            e.preventDefault();
            var url = '{{ ADMIN_URL }}' + $(this).val();
            var status = "";
            var id = '{{ $id }}';
            if ($(this).prop('checked')) {
                status = 1;
            } else {
                status = 0;
            }
            $.ajax({
                type: "post",
                url: url,
                data: {status: status, id: id},
                success: function (data) {
                    if ($.trim(data) == "True") {
                        $('.status_error_message').hide();
                        $('.status_success_message').show();
                        // $("html, body").animate({
                        //     scrollTop: 0
                        // }, 600);
                        setTimeout(function () {
                            $(".status_success_message").fadeOut(2000);
                        }, 4000);
                    } else {
                        $('.status_success_message').hide();
                        $('.status_error_message').show();
                        // $("html, body").animate({
                        //     scrollTop: 0
                        // }, 600);
                        setTimeout(function () {
                            $(".status_error_message").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        });

        $(document).on('change', '#sewout', function (e) {
            e.preventDefault();
            var url = '{{ ADMIN_URL }}' + $(this).val();
            var status = "";
            var id = '{{ $id }}';
            if ($(this).prop('checked')) {
                status = 1;
                if ($(this).hasClass('sewout_mandatory')) {
                    $(document).find('.sewout_mandatory_option_div').removeClass('hide');
                } else if ($(this).hasClass('sewout_only')) {
                    $(document).find('.sewout_pay_later_div').removeClass('hide');
                }

            } else {
                status = 0;
                if ($(this).hasClass('sewout_mandatory')) {
                    $(document).find('.sewout_mandatory_option_div').addClass('hide');
                } else if ($(this).hasClass('sewout_only')) {
                    $(document).find('.sewout_pay_later_div').addClass('hide');
                }
            }
            $.ajax({
                type: "post",
                url: url,
                data: {status: status, id: id},
                success: function (data) {
                    if ($.trim(data) == "True") {
                        $('.status_error_message').hide();
                        $('.sewout_status_success_message').show();
                        setTimeout(function () {
                            $(".sewout_status_success_message").fadeOut(2000);
                        }, 4000);
                    } else {
                        $('.sewout_status_success_message').hide();
                        $('.status_error_message').show();
                        setTimeout(function () {
                            $(".status_error_message").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        });
        $(document).on('change', '#is_sewout_later', function (e) {
            e.preventDefault();
            var url = '{{ ADMIN_URL }}' + $(this).val();
            var status = "";
            var id = '{{ $id }}';
            if ($(this).prop('checked')) {
                status = 1;
            } else {
                status = 0;
            }
            $.ajax({
                type: "post",
                url: url,
                data: {status: status, id: id},
                success: function (data) {
                    if ($.trim(data) == "True") {
                        $('.status_error_message').hide();
                        $('.sewout_status_success_message').show();
                        setTimeout(function () {
                            $(".sewout_status_success_message").fadeOut(2000);
                        }, 4000);
                    } else {
                        $('.sewout_status_success_message').hide();
                        $('.status_error_message').show();
                        setTimeout(function () {
                            $(".status_error_message").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        });
        $(document).on('change', '#sewout_mandatory_option', function (e) {
            e.preventDefault();
            var sewout_mandatory_option = $(this).val();
            var url = '{{ ADMIN_URL }}' + 'customers/sewout-settings/sewout_mandatory_option';
            var id = '{{ $id }}';
            $.ajax({
                type: "post",
                url: url,
                data: {sewout_mandatory_option: sewout_mandatory_option, id: id},
                success: function (data) {
                    if ($.trim(data) == "True") {
                        $('.status_error_message').hide();
                        $('.sewout_status_success_message').show();
                        setTimeout(function () {
                            $(".sewout_status_success_message").fadeOut(2000);
                        }, 4000);
                    } else {
                        $('.sewout_status_success_message').hide();
                        $('.status_error_message').show();
                        setTimeout(function () {
                            $(".status_error_message").fadeOut(2000);
                        }, 4000);
                    }
                }
            });
        });

        $(document).on('change', '#order_payment', function (e) {
            if ($(this).prop('checked')) {
                $(".canceled_limit").removeClass('hide');
                $("#canceled_limit").addClass('required');
            } else {
                $(".canceled_limit").addClass('hide');
                $("#canceled_limit").removeClass('required');
            }
        });

        $("#update_canceled_setting").submit(function () {
            var form = $("#update_canceled_setting");
            form.find(".form-group").removeClass('has-error');
            if (form_valid("#update_canceled_setting")) {
                var curObj = $(this);
                curObj.find('button[type=submit]').attr('disabled', 'disabled');
                var send_data = $("#update_canceled_setting").serialize();
                bootbox.confirm('Do you want to send email to customer? ', function (confirmed) {
                    var email_sent = '0';
                    if (confirmed) {
                        email_sent = '1';
                    }
                    var action = $(document).find('#update_canceled_setting').attr('action');
                    var new_action = action + '/' + email_sent;
                    //                    $(document).find('#update_canceled_setting').attr('action',new_action);
                    //                    $(document).find('#update_canceled_setting').submit();
                    $.post(new_action, send_data, function (data) {
                        curObj.find('button[type=submit]').removeAttr('disabled');
                        if ($.trim(data) == 'TRUE') {
                            $("html, body").animate({
                                scrollTop: 0
                            }, 600);
                            toastr.success('Auto payment setting saved', 'Success!');
                        } else {
                            data = $.parseJSON(data);
                            $(data).each(function (i, val) {
                                $.each(val, function (key, v) {
                                    $('#' + key).closest('.form-group').addClass('has-error');
                                    $('#error_' + key).show();
                                });
                            });
                            $("html, body").animate({
                                scrollTop: 0
                            }, 600);
                            toastr.error('You have some form errors. Please check below.', 'Error!');
                            $('.has-error .form-control').first().focus();
                        }
                    });
                });
            } else {
                return false;
            }
            return false;
        });

        $(document).on('click', '.refund_btn', function () {
            var order_id = $(this).attr('rel');
            var order_price = $(this).attr('data-price');
            $('#frmRefund').trigger('reset');
            $('#refund_order_id').val(order_id);
            $('#order_price').val(order_price);
            $('#refund_amt').val($(this).attr('data-refund'));
            $("#title_order_id").text($(this).attr('data-id'));
            $("#order_title_price").text('$' + $(this).attr('data-price'));
            $("#order_payment_id").text($(this).attr('data-payment'));
        });

        $('#frmRefund').submit(function () {
            var order_id = $('#refund_order_id').val();
            var amount = $("#refund_amount").val();
            var order_price = $('#order_price').val();
            var refund_amt = $("#refund_amt").val();
            if (amount >= (order_price - refund_amt)) {
                $("#refund_amount").after('<span id="refund_payment_error" class="help-block help-block-error">Please enter valid refund amount.</span>');
                return false;
            }
            if (form_valid('#frmRefund')) {

                $('#refund_payment').find('button').attr('disabled', 'disabled');
                $('#send_decline_design_remark').text('Sending...');
                var postData = $("#frmRefund").serialize();
                $.post(ADMIN_URL + 'orders/refund-amount/' + order_id, postData, function (data) {
                    $('#refund_payment').find('button').removeAttr('disabled');
                    $('#send_decline_design_remark').text('Send');
                    if ($.trim(data) == 'TRUE') {
                        $('#refund_payment').modal('toggle');
                        toastr.success('Refund successfully.', 'Success!');
                        setTimeout(function () {
                            window.location.reload();
                        }, 200);
                    } else if ($.trim(data) == 'UNATHORIZED') {
                        toastr.error('You are not authorized to access this page.', 'Error!');
                    } else if ($.trim(data) != 'FALSE' && $.trim(data)!=''){
                        toastr.error($.trim(data), 'Error!');
                    } else {
                        toastr.error('Please try again later.', 'Error!');
                    }
                });
            }
        });

        $(document).find(".d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_end_date').datepicker('setStartDate', startDate);
            $('.d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_end_date').datepicker('setStartDate', null);
        }).datepicker("setDate", new Date());

        $(document).find(".d_end_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.d_starts_date').datepicker('setEndDate', endDate);
            $('.d_end_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_starts_date').datepicker('setEndDate', null);
        }).datepicker('setEndDate', new Date());

        $(document).on('change', '#order_status_select_all', function () {
            if ($(this).prop('checked')) {
                $(document).find(".order_status").prop('checked', true);
            } else {
                $(document).find(".order_status").prop('checked', false);
            }
        });

        $(document).on('change', '.order_status', function () {
            var numberOfChecked = $(document).find('.order_status:checked').length;
            var numberOfCheckbox = $(document).find('.order_status').length;
            if (numberOfCheckbox == numberOfChecked) {
                $(document).find("#order_status_select_all").prop('checked', true);
            } else {
                $(document).find("#order_status_select_all").prop('checked', false);
            }
        });
        $('#view_all_report_tab').click(function (e) {
            // e.preventDefault();
            $("#underline-profile-tab").trigger("click");
            $("#monthly-tab").trigger("click");
        });
        //        $(document).on('change', '#payment_duration', function () {
        //            var payment_duration = $(this).val();
        //            if (payment_duration == 'monthly') {
        //                $(document).find(".payment_date_picker").removeClass('hide');
        //            } else {
        //                $(document).find(".payment_date_picker").addClass('hide');
        //            }
        //        });

        $(".auto_payment_due_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
            minDate: 0
        }).on('changeDate', function (selected) {
            //            $('.auto_payment_due_date').datepicker('setEndDate', "{{date('m-7-Y', strtotime('+1 month'))}}");
        }).datepicker();

        //        $(document).on('click', '#survey-form-btn', function (e) {
        //            e.preventDefault();
        //            
        //        });


    });
</script>
{{-- <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/order-monthly-payment.js"></script> --}}
@stop