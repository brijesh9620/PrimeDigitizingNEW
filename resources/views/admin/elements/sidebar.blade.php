<style>
    .page-sidebar-menu-closed span.main_logo{
        display: none;
    }
    .page-sidebar-menu i.small_logo {
        display: none;
    }
    .page-sidebar-menu-closed i.small_logo {
        display: block;
    }
</style>
<div class="page-sidebar navbar-collapse collapse">
    <?php
    $data = getCurrentControllerAction();
    $param = last(explode('/', url()->current()));
    $explode_data = explode("||", $data);
    $curr_controller = $explode_data[0];
    $curr_action = $explode_data[1];
//    $usertype = Session::get('admin_logged_id');
    $usertype = auth()->guard('admin')->user()->e_user_type;
    ?>
    <ul class="page-sidebar-menu" data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200">
        <li class="sidebar-toggler-wrapper" >
            <!-- BEGIN SIDEBAR TOGGLER BUTTON -->
            <div class="sidebar-toggler" ng-click="toggleState()">
            </div>
            <!-- END SIDEBAR TOGGLER BUTTON -->
        </li>
        <li class="sidebar-search-wrapper">
            <form class="sidebar-search sidebar-search-bordered" action="" method="POST">
                <a href="javascript:;" class="remove"><i class="icon-close"></i></a>
            </form>
        </li>
        <li class="<?= $curr_controller == "Authenticate" && $curr_action == "dashboard" ? 'active' : null ?>">
            <a href="{{action('Admin\AuthenticateController@dashboard')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-home"></i>
                <span class="title">Dashboard</span>
                <span class="<?= $curr_controller == "Authenticate" && $curr_action == "dashboard" ? 'selected' : null ?>"></span>
            </a>
        </li>
        @if($usertype == 'Admin')
        <li class="<?= $curr_controller == "AdminUser" ? 'active' : null ?>">
            <a href="{{action('Admin\AdminUserController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="fa fa-users"></i>
                <span class="title">Admin Users</span>
            </a>
        </li>
        @endif
        @if($usertype == 'Admin')<!-- Author | Neeraj Agrawal | 11-06-2020 -->
<!--        <li class="<?= $curr_controller == "AdminUser" ? 'active' : null ?>">
            <a href="{{action('Admin\BaseController@backupDatabaseTables')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="fa fa-database"></i>
                <span class="title">Backup Tables</span>
            </a>
        </li>-->
        @endif
        <!-- <li class="<?= $curr_controller == "Orders" ? 'active' : null ?>">
            <a href="{{action('Admin\OrdersController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-basket"></i>
                <span class="title">Orders </span>
                <span class="{{ $curr_action == 'OrdersController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li> -->
        @if($usertype == 'Admin' || $usertype == 'Support')
        <li class="<?= $curr_controller == "Orders" || $curr_controller == "Quotations" ? 'active open' : '' ?>">
            <a href="javascript:;">
                <i class="icon-basket"></i>
                <span class="title">Orders</span>
                <span class="selected"></span>
                <span class="arrow <?= $curr_controller == "Orders" || $curr_controller == "Quotations" ? 'open' : '' ?>"></span>
            </a>
            <ul class="sub-menu">
                <li class="<?= ($curr_controller == "Quotations" && $param == 'new') ? 'active' : '' ?>">
                    <a href="{{ADMIN_URL.'quotations/new'}}">
                        <i class="icon-basket"></i>
                        New Quotation</a>
                </li>
                <li class="<?= ($curr_controller == "Quotations" && $param == 'in-progress') ? 'active' : '' ?>">
                    <a href="{{ADMIN_URL.'quotations/in-progress'}}">
                        <i class="icon-basket"></i>
                        Quotation In Progress</a>
                </li>
                <li class="<?= ($curr_controller == "Quotations" && $param == 'canceled') ? 'active' : '' ?>">
                    <a href="{{ADMIN_URL.'quotations/canceled'}}">
                        <i class="icon-basket"></i>
                        Canceled Quotation</a>
                </li>
                <li class="<?= ($curr_controller == "Quotations" && $param == 'accepted') ? 'active' : '' ?>">
                    <a href="{{ADMIN_URL.'quotations/accepted'}}">
                        <i class="icon-basket"></i>
                        Accepted Quotation In New Order</a>
                </li>
                <li class="<?= ($curr_controller == "Orders" && $param == 'new') ? 'active' : '' ?>">
                    <a href="{{ ADMIN_URL.'orders/new'}}">
                        <i class="icon-basket"></i>
                        New Order</a>
                </li>
                <li class="<?= ($curr_controller == "Orders" && $param == 'in-progress') ? 'active' : '' ?>">
                    <a href="{{ ADMIN_URL.'orders/in-process'}}">
                        <i class="icon-basket"></i>
                        Order in Progress</a>
                </li>
<!--                <li class="<?= ($curr_controller == "Orders" && $param == 'pending_qc') ? 'active' : '' ?>">
                    <a href="{{action('Admin\QuotationsController@getIndex')}}">
                        <i class="icon-basket"></i>
                        Pending From QC</a>
                </li>
                <li class="<?= ($curr_controller == "Orders" && $param == 'pending_admin') ? 'active' : '' ?>">
                    <a href="{{action('Admin\QuotationsController@getIndex')}}">
                        <i class="icon-basket"></i>
                        Pending From Admin</a>
                </li>-->
                <li class="<?= ($curr_controller == "Orders" && $param == "remaining") ? 'active' : '' ?>">
                    <a href="{{ ADMIN_URL.'orders/remaining'}}">
                        <i class="icon-basket"></i>
                        Remaining Hour Order</a>
                </li>
                <li class="<?= ($curr_controller == "Orders" && $param == 'ready') ? 'active' : '' ?>">
                    <a href="{{ ADMIN_URL.'orders/ready'}}">
                        <i class="icon-basket"></i>
                        Ready Order</a>
                </li>
                <li class="<?= ($curr_controller == "Orders" && $param == 'paid') ? 'active' : '' ?>">
                    <a href="{{ ADMIN_URL.'orders/paid'}}">
                        <i class="icon-basket"></i>
                        Paid Order</a>
                </li>
                <li class="<?= ($curr_controller == "Orders" && $param == 'canceled') ? 'active' : '' ?>">
                    <a href="{{ ADMIN_URL.'orders/canceled'}}">
                        <i class="icon-basket"></i>
                        Canceled Order</a>
                </li>
<!--                <li class="<?= $curr_controller == "Orders" ? 'active' : '' ?>">
                    <a href="#">
                        <i class="icon-basket"></i>
                        Order Email</a>
                </li>-->
            </ul>
        </li>

        @elseif($usertype != 'Support')
        <li class="<?= $curr_controller == "Orders" ? 'active' : null ?>">
            <a href="{{action('Admin\OrdersController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-basket"></i>
                <span class="title">Orders </span>
                <span class="{{ $curr_action == 'OrdersController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif

        @if($usertype == 'Admin' || $usertype == 'Support')
<!--        <li class="<?= $curr_controller == "VectorOrders" || $curr_controller == "VectorQuotations" ? 'active open' : '' ?>">
            <a href="javascript:;">
                <i class="icon-basket"></i>
                <span class="title">Vector Art</span>
                <span class="selected"></span>
                <span class="arrow <?= $curr_controller == "VectorOrders" || $curr_controller == "VectorQuotations" ? 'open' : '' ?>"></span>
            </a>
            <ul class="sub-menu">
                <li class="<?= $curr_controller == "VectorOrders" ? 'active' : '' ?>">
                    <a href="{{action('Admin\VectorOrdersController@getIndex')}}">
                        <i class="icon-basket"></i>
                        Orders</a>
                </li>
                <li class="<?= $curr_controller == "VectorQuotations" ? 'active' : '' ?>">
                    <a href="{{action('Admin\VectorQuotationsController@getIndex')}}">
                        <i class="icon-basket"></i>
                        Quotations</a>
                </li>
            </ul>
        </li>-->

        @elseif($usertype == 'Designer')
<!--        <li class="<?= $curr_controller == "VectorOrders" ? 'active' : null ?>">
            <a href="{{action('Admin\VectorOrdersController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-basket"></i>
                <span class="title">Vector Orders </span>
                <span class="{{ $curr_action == 'VectorOrdersController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>-->
        @endif

        @if($usertype == 'Admin'  || $usertype == 'Support')
        <li class="<?= $curr_controller == "PriceController" ? 'active' : null ?>">
            <a href="{{action('Admin\PriceController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-docs"></i>
                <span class="title">Price Settings </span>
                <span class="{{ $curr_action == 'PriceController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif


        @if($usertype == 'Admin' || $usertype == 'Support')
        <li class="<?= $curr_controller == "Customers" ? 'active' : null ?>">
            <a href="{{action('Admin\CustomersController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="fa fa-users"></i>
                <span class="title">Customers </span>
                <span class="{{ $curr_action == 'CustomersController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif

        @if($usertype == 'Admin' || $usertype == 'Support')
        <li class="<?= $curr_controller == "OrderApplications" || $curr_controller == "OrderTurnaround" || $curr_controller == "OrderStitch" || $curr_controller == "OrderThread" || $curr_controller == "OrderImportantNotes" || $curr_controller == "OrderFormat" || $curr_controller == "OrderFabric" || $curr_controller == "OrderUpdates" ? 'active open' : '' ?>">
            <a href="javascript:;">
                <i class="icon-basket"></i>
                <span class="title">Order Details</span>
                <span class="selected"></span>
                <span class="arrow <?= $curr_controller == "OrderApplications" || $curr_controller == "OrderTurnaround" || $curr_controller == "OrderStitch" || $curr_controller == "OrderThread" || $curr_controller == "OrderImportantNotes" || $curr_controller == "OrderFormat" || $curr_controller == "OrderFabric" ? 'open' : '' ?>"></span>
            </a>
            <ul class="sub-menu">
                <li class="<?= $curr_controller == "OrderApplications" ? 'active' : null ?>">
                    <a href="{{action('Admin\OrderApplicationsController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                        <i class="fa fa-list-alt"></i>
                        Applications
                    </a>
                </li>
                <li class="<?= $curr_controller == "OrderTurnaround" ? 'active' : null ?>">
                    <a href="{{action('Admin\OrderTurnaroundController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                        <i class="fa fa-clock-o"></i>
                        Turnaround
                    </a>
                </li>
                <li class="<?= $curr_controller == "OrderStitch" ? 'active' : null ?>">
                    <a href="{{action('Admin\OrderStitchController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                        <i class="fa fa-file-archive-o"></i>
                        Stich File
                    </a>
                </li>
                <li class="<?= $curr_controller == "OrderThread" ? 'active' : null ?>">
                    <a href="{{action('Admin\OrderThreadController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                        <i class="fa fa-thumb-tack"></i>
                        Thread
                    </a>
                </li>
                <li class="<?= $curr_controller == "OrderFabric" ? 'active' : null ?>">
                    <a href="{{action('Admin\OrderFabricController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                        <i class="fa fa-area-chart"></i>   
                        Fabric
                    </a>
                </li>
                <li class="<?= $curr_controller == "OrderImportantNotes" ? 'active' : null ?>">
                    <a href="{{action('Admin\OrderImportantNotesController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                        <i class="fa fa-list-alt"></i>
                        Important Notes
                    </a>
                </li>
                <li class="<?= $curr_controller == "OrderFormat" ? 'active' : null ?>">
                    <a href="{{action('Admin\OrderFormatController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                        <i class="fa fa-file"></i>
                        Format
                    </a>
                </li>
                <li class="<?= $curr_controller == "OrderUpdates" ? 'active' : null ?>">
                    <a href="{{action('Admin\OrderUpdatesController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                        <i class="fa fa-quote-left"></i>
                        Order Updates
                    </a>
                </li>
                <li class="<?= $curr_controller == "OrderNotifications" ? 'active' : null ?>">
                    <a href="{{action('Admin\OrderNotificationsController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                        <i class="icon-bell"></i>
                        Order Notifications
                    </a>
                </li>
            </ul>
        </li>
        @endif

        @if($usertype == 'Admin'  || $usertype == 'Support')
            <!-- li class="<?= $curr_controller == "ArtSamples" ? 'active' : null ?>">
                <a href="{{action('Admin\ArtSamplesController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                    <i class="icon-docs"></i>
                    <span class="title">Art Samples</span>
                    <span class="{{ $curr_action == 'ArtSamplesController@getIndex' ? 'selected' : null }}"></span>
                </a>
            </li -->
        <li class="<?= $curr_controller == "ArtVectors" ? 'active' : null ?>">
            <a href="{{action('Admin\ArtVectorsController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-docs"></i>
                <span class="title">Embroidery & Vectors</span>
                <span class="{{ $curr_action == 'ArtVectorsController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif

        @if($usertype == 'Admin')
        <li class="<?= $curr_controller == "Messages" ? 'active' : null ?>">
            <a href="{{action('Admin\MessagesController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="fa fa-envelope-o"></i>
                <span class="title">Messages</span>
                <span class="{{ $curr_action == 'MessagesController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        <li class="<?= $curr_controller == "Promocodes" ? 'active' : null ?>">
            <a href="{{action('Admin\PromocodesController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class=" icon-tag"></i>
                <span class="title">Promo Codes</span>
                <span class="{{ $curr_action == 'PromocodesController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>

        <li class="<?= $curr_controller == "Banners" ? 'active' : null ?>">
            <a href="{{action('Admin\BannersController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-docs"></i>
                <span class="title">Banners </span>
                <span class="{{ $curr_action == 'BannersController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>

        <li class="<?= $curr_controller == "LoginImages" ? 'active' : null ?>">
            <a href="{{action('Admin\LoginImagesController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-docs"></i>
                <span class="title">Login Images </span>
                <span class="{{ $curr_action == 'LoginImagesController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif

        @if($usertype == 'Admin' || $usertype == 'Designer')
        <li class="<?= $curr_controller == "Notifications" ? 'active' : null ?>">
            <a href="{{action('Admin\NotificationsController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-bell"></i>
                <span class="title">Notifications</span>
                <span class="{{ $curr_action == 'NotificationsController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif

        @if($usertype == 'Admin' || $usertype == 'Support')
        <li class="<?= $curr_controller == "RequestIps" ? 'active' : null ?>">
            <a href="{{action('Admin\RequestIpsController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-bell"></i>
                <span class="title">Access Requests </span>
                <span class="{{ $curr_action == 'RequestIpsController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        <li class="<?= $curr_controller == "ContactUs" ? 'active' : null ?>">
            <a href="{{action('Admin\ContactUsController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="fa fa-envelope-o"></i>
                <span class="title">ContactUs</span>
                <span class="{{ $curr_action == 'ContactUsController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif

        @if($usertype == 'Admin'  || $usertype == 'Support')
        @if($usertype == 'Admin')
        <li class="<?= $curr_controller == "CustomerLoginLogs" || $curr_controller == "AdminLoginLogs" ? 'active open' : '' ?>">
            <a href="javascript:;">
                <i class="fa fa-bars"></i>
                <span class="title">Login Logs</span>
                <span class="selected"></span>
                <span class="arrow <?= $curr_controller == "AdminLoginLogs" || $curr_controller == "CustomerLoginLogs" ? 'open' : '' ?>"></span>
            </a>
            <ul class="sub-menu">
                <li class="<?= $curr_controller == "AdminLoginLogs" ? 'active' : '' ?>">
                    <a href="{{action('Admin\AdminLoginLogsController@getIndex')}}">
                        <i class="fa fa-bars"></i>
                        Admin Login Logs</a>
                </li>
                <li class="<?= $curr_controller == "CustomerLoginLogs" ? 'active' : '' ?>">
                    <a href="{{action('Admin\CustomerLoginLogsController@getIndex')}}">
                        <i class="fa fa-bars"></i>
                        Customer Login Logs</a>
                </li>
            </ul>
        </li>
        @endif
        @if($usertype == 'Support' || $usertype == 'Admin' )
        <li class="<?= $curr_controller == "OrderTransactions" ? 'active' : null ?>">
            <a href="{{action('Admin\OrderTransactionsController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="fa fa-money"></i>
                <span class="title">Payments </span>
                <span class="{{ $curr_action == 'OrderTransactionsController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif
        @if($usertype == 'Admin')
        <li class="<?= $curr_controller == "CMSPages" ? 'active' : null ?>">
            <a href="{{action('Admin\CMSPagesController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="icon-docs"></i>
                <span class="title">Pages </span>
                <span class="{{ $curr_action == 'CMSPagesController@getIndex' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif
        @if($usertype == 'Admin')
        <li class="<?= $curr_controller == "SiteSettings" && $curr_action == "Index" ? 'active' : null ?>">
            <a href="{{action('Admin\SiteSettingsController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="fa fa-bars"></i>
                <span class="title">Site Settings </span>
                <span class="<?= $curr_controller == "SiteSettings" && $curr_action == "Index" ? 'selected' : null ?>"></span>
            </a>
        </li>
        <li class="<?= $curr_controller == "SiteSettings" && $curr_action == "APISetting" ? 'active' : null ?>">
            <a href="{{action('Admin\SiteSettingsController@getAPISetting')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="fa fa-bars"></i>
                <span class="title">API Settings </span>
                <span class="<?= $curr_controller == "SiteSettings" && $curr_action == "APISetting" ? 'selected' : null ?>"></span>
            </a>
        </li>
        @endif
        @if($usertype == 'Admin')
        <li class="{{ $curr_controller == 'EmailTemplate' ? 'active' : null }}">
            <a href="{{action('Admin\EmailTemplateController@getIndex')}}" data-container="body" data-placement="bottom" data-html="true" >
                <i class="fa fa-envelope"></i>
                <span class="title">Email Templates </span>
                <span class="{{ $curr_controller == 'EmailTemplate' ? 'selected' : null }}"></span>
            </a>
        </li>
        @endif
        @endif
        <li class="<?= $curr_controller == "Authenticate" && $curr_action == "my_profile" ? 'active' : null ?> setting">
            <a href="{{action('Admin\AuthenticateController@my_profile')}}">
                <i class="icon-user"></i>
                <span class="title">My Profile</span>
                <span class="<?= $curr_controller == "Authenticate" && $curr_action == "my_profile" ? 'selected' : null ?>"></span>
            </a>
        </li>
    </ul>
</div>


