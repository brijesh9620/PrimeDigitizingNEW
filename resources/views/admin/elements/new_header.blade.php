<!-- BEGIN HEADER -->
<div class="header-container">
    <header class="header navbar navbar-expand-sm">

        <a href="javascript:void(0);" class="sidebarCollapse" data-placement="bottom"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg></a>

        <div class="nav-logo align-self-center">
            <a class="navbar-brand" href="{{ADMIN_URL.'dashboard'}}"><img alt="logo" src="{{ ADMIN_ASSET_URL }}assets/img/logo-main.png"></a>
        </div>
        <?php
        $data = getCurrentControllerAction();
        $param = last(explode('/', url()->current()));
        $explode_data = explode("||", $data);
        $curr_controller = $explode_data[0];
        $curr_action = $explode_data[1];
        $usertype = auth()->guard('admin')->user()->e_user_type;
        ?>
        <ul class="navbar-item topbar-navigation">

            <!--  BEGIN TOPBAR  -->
            <div class="topbar-nav header navbar" role="banner">
                <div class="closeNav-btn fa fa-close"></div>
                <nav id="topbar">
                    <ul class="navbar-nav theme-brand flex-row  text-center">
                        <li class="nav-item theme-logo">
                            <a href="{{ SITE_URL }}">
                                <img src="{{ ADMIN_ASSET_URL }}assets/img/logo-main.png" class="navbar-logo" alt="logo">
                            </a>
                        </li>
                    </ul>

                    <ul class="list-unstyled menu-categories" id="topAccordion">
                        @if($usertype != 'SEO')
                        <li class="menu <?= $curr_controller == "Authenticate" && $curr_action == "dashboard" ? 'active' : null ?>">
                            <a href="{{ADMIN_URL.'dashboard'}}">
                                <div class="">                                
                                    <span>Dashboard</span>
                                </div>
                            </a>
                        </li>
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu single-menu <?= $curr_controller == "Orders" || ($curr_controller == 'OrderTransactions' && $curr_action = 'getIndex') ? 'active open' : '' ?>">
                            <a href="#orders" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <div class="">
                                    <span>Orders</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </a>
                            <ul class="collapse submenu list-unstyled animated fadeInUp" id="orders" data-parent="#topAccordion">
                                <li class="<?= ($curr_controller == "Orders" && $param == 'new') ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/new'}}">New</a>
                                </li>
                                <li class="<?= ($curr_controller == "Orders" && $param == 'in-process') ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/in-process'}}">In Progress</a>
                                </li>
                                <li class="<?= ($curr_controller == "Orders" && $param == 'pending-on-qc') ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/pending-on-qc'}}">Pending on QC</a>
                                </li>
                                <li class="<?= ($curr_controller == "Orders" && $param == "remaining") ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/remaining'}}">Remaining Hours</a>
                                </li>
                                <li class="<?= ($curr_controller == "Orders" && $param == 'ready') ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/ready'}}">Completed</a>
                                </li>
                                <li class="<?= ($curr_controller == "Orders" && $param == 'paid') ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/paid'}}">Paid</a>
                                </li>                              
                                <li class="<?= ($curr_controller == "Orders" && $param == 'sewout-in-process') ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/sewout-in-process'}}">Sewout in process</a>
                                </li>
                                <li class="<?= ($curr_controller == "Orders" && $param == 'canceled') ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/canceled'}}">Canceled</a>
                                </li>
                                <li class="<?= ($curr_controller == "Orders" && $param == 'all') ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/all'}}">All</a>
                                </li>
                                <li class="<?= ($curr_controller == "Orders" && $param == 'design') ? 'active' : '' ?>">
                                    <a href="{{ ADMIN_URL.'orders/design'}}">Design</a>
                                </li>
                                @if($usertype == 'Admin')
                                <li class="<?= $curr_controller == "OrderTransactions" ? 'active' : null ?>">
                                    <!--<a href="{{ ADMIN_URL.'payments'}}">Payments</a>-->
                                </li>
                                @endif
                            </ul>
                        </li>
                        @elseif($usertype != 'Support' && $usertype != 'SEO')
                        <li class="menu <?= $curr_controller == "Orders" ? 'active' : null ?>">
                            <a href="{{action('Admin\OrdersController@getIndex')}}">
                                <div class="">
                                    <span>Orders</span>
                                </div>
                            </a>
                        </li>
                        @endif
                        

                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu single-menu <?= $curr_controller == "Quotations" ? 'active open' : '' ?>">
                            <a href="#quotes" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <div class="">
                                    <span>Quotes</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </a>
                            <ul class="collapse submenu list-unstyled animated fadeInUp" id="quotes" data-parent="#topAccordion">
                                <li class="<?= ($curr_controller == "Quotations" && $param == 'new') ? 'active' : '' ?>">
                                    <a href="{{ADMIN_URL.'quotations/new'}}"> New </a>
                                </li>
                                <li class="<?= ($curr_controller == "Quotations" && $param == 'in-progress') ? 'active' : '' ?>">
                                    <a href="{{ADMIN_URL.'quotations/in-progress'}}">In Progress</a>
                                </li>
                                <li class="<?= ($curr_controller == "Quotations" && $param == 'canceled') ? 'active' : '' ?>">
                                    <a href="{{ADMIN_URL.'quotations/canceled'}}">Canceled</a>
                                </li>
                                <li class="<?= ($curr_controller == "Quotations" && $param == 'quote-sent') ? 'active' : '' ?>">
                                    <a href="{{ADMIN_URL.'quotations/quote-sent'}}">Quote Sent</a>
                                </li>                              
                                <li class="<?= ($curr_controller == "Quotations" && $param == 'accepted') ? 'active' : '' ?>">
                                    <a href="{{ADMIN_URL.'quotations/accepted'}}">Accepted as New Order</a>
                                </li>
                            </ul>
                        </li>
                        @endif
                        
                        @if($usertype == 'SEO')
                            <li class="menu <?= $curr_controller == "SiteSettings" && $curr_action == "Index" ? 'active' : null ?>">
                                <a href="{{action('Admin\SiteSettingsController@getIndex')}}">
                                    <div class="">
                                        <span>Page settings/SEO</span>
                                    </div>
                                </a>
                            </li>
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu single-menu <?= $curr_controller == "LoginImages" || $curr_controller == "Banners" || $curr_controller == "ArtVectors" || $curr_controller == "Messages" || $curr_controller == "Promocodes" || $curr_controller == "Price" || $curr_controller == "OrderApplications" || $curr_controller == "OrderTurnaround" || $curr_controller == "OrderStitch" || $curr_controller == "OrderThread" || $curr_controller == "OrderImportantNotes" || $curr_controller == "OrderFormat" || $curr_controller == "OrderFabric" || $curr_controller == "OrderUpdates" || $curr_controller == "OrderNotifications" || $curr_controller == "CMSPages" || $curr_controller == "SiteSettings" || $curr_controller == "Testimonials" || $curr_controller == "News" || $curr_controller == "Feedback" ? 'active open' : '' ?>">
                            <a href="#settings" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <div class="">
                                    <span>Settings</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </a>
                            <ul class="collapse submenu list-unstyled animated fadeInUp" id="settings" data-parent="#topAccordion" style="">

                                @if($usertype == 'Admin' || $usertype == 'Support')
                                <li class="sub-sub-submenu-list <?= $curr_controller == "LoginImages" || $curr_controller == "Banners" || $curr_controller == "ArtVectors" || $curr_controller == "Messages" || $curr_controller == "News" || $curr_controller == "Feedback" ? 'active open' : '' ?>">
                                    <a href="#communication" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle <?= $curr_controller == "LoginImages" || $curr_controller == "Banners" || $curr_controller == "ArtVectors" || $curr_controller == "Messages" ? 'active open' : '' ?>"> Communication
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> 
                                    </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="communication" data-parent="#settings">
                                        <li class="sub-sub-sub-submenu-list <?= $curr_controller == "LoginImages" || $curr_controller == "Banners" || $curr_controller == "ArtVectors" || $curr_controller == "Messages" ? 'active open' : '' ?>">
                                            <a href="#image_setting" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle <?= $curr_controller == "LoginImages" || $curr_controller == "Banners" || $curr_controller == "ArtVectors" || $curr_controller == "Messages" ? 'active open' : '' ?>"> Images setting
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> 
                                            </a>
                                            <ul class="collapse list-unstyled  sub-submenu animated fadeInUp" id="image_setting" data-parent="#communication">
                                                <li class="<?= $curr_controller == "LoginImages" ? 'active' : null ?>">
                                                    <a href="{{action('Admin\LoginImagesController@getIndex')}}"> Login Images</a>
                                                </li>
                                                <li class="<?= $curr_controller == "Banners" ? 'active' : null ?>">
                                                    <a href="{{action('Admin\BannersController@getIndex')}}"> Landing Page Images </a>
                                                </li>
                                                <li class="<?= $curr_controller == "ArtVectors" ? 'active' : null ?>">
                                                    <a href="{{action('Admin\ArtVectorsController@getIndex')}}">Embroidery & Vectors</a>
                                                </li>
                                                <li class="<?= $curr_controller == "Messages" ? 'active' : null ?>">
                                                    <a href="{{action('Admin\MessagesController@getIndex')}}">Client dashboard</a>
                                                </li>
                                            </ul>
                                        </li> 
                                        <li class="<?= $curr_controller == "News" ? 'active' : null ?>">
                                            <a href="{{action('Admin\NewsController@getIndex')}}">News </a>
                                        </li>
                                        <li class="<?= $curr_controller == "Feedback" ? 'active' : null ?>">
                                            <a href="{{action('Admin\FeedbackController@getIndex')}}">Feedback </a>
                                        </li>
                                    </ul>
                                </li>
                                @endif
                                @if($usertype == 'Admin')
                                <li class="<?= $curr_controller == "Promocodes" ? 'active' : null ?>">
                                    <a href="{{action('Admin\PromocodesController@getIndex')}}"> Promocodes</a>
                                </li>
                                <li class="sub-sub-submenu-list <?= $curr_controller == "Price" || $curr_controller == "CustomerPriceSettings" ? 'active open' : '' ?>">
                                    <a href="#design_setting" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle <?= $curr_controller == "Price" || $curr_controller == "CustomerPriceSettings" ? 'active open' : '' ?>"> Price
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> 
                                    </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="design_setting" data-parent="#settings">
                                        <li class="<?= $curr_controller == "Price" ? 'active' : null ?>">
                                            <a href="{{action('Admin\PriceController@getIndex')}}">Price Settings</a>
                                        </li>
                                        <li class="<?= $curr_controller == "CustomerPriceSettings" ? 'active' : null ?>">
                                            <a href="{{action('Admin\CustomerPriceSettingsController@getIndex')}}">Customer Price Settings</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="sub-sub-submenu-list <?= $curr_controller == "Sewout" || $curr_controller == "SewoutPrice" ? 'active open' : '' ?>">
                                    <a href="#design_setting" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle <?= $curr_controller == "Sewout" || $curr_controller == "SewoutPrice" ? 'active open' : '' ?>"> Sewout
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> 
                                    </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="design_setting" data-parent="#settings">
                                        <li class="<?= $curr_controller == "Sewout" ? 'active' : null ?>">
                                            <a href="{{action('Admin\SewoutController@getIndex')}}">Sewout Settings</a>
                                        </li>
                                        <li class="<?= $curr_controller == "SewoutPrice" ? 'active' : null ?>">
                                            <a href="{{action('Admin\SewoutPriceController@getIndex')}}">Sewout Price Settings</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="sub-sub-submenu-list <?= $curr_controller == "OrderApplications" || $curr_controller == "OrderTurnaround" || $curr_controller == "OrderStitch" || $curr_controller == "OrderThread" || $curr_controller == "OrderImportantNotes" || $curr_controller == "OrderFormat" || $curr_controller == "OrderFabric" || $curr_controller == "OrderUpdates" || $curr_controller == "OrderNotifications" ? 'active open' : '' ?>">
                                    <a href="#forms" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                        Order form details  
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="forms" data-parent="#settings">
                                        <li class="<?= $curr_controller == "OrderApplications" ? 'active' : null ?>">
                                            <a href="{{action('Admin\OrderApplicationsController@getIndex')}}"> Application </a>
                                        </li>
                                        <li class="<?= $curr_controller == "OrderTurnaround" ? 'active' : null ?>">
                                            <a href="{{action('Admin\OrderTurnaroundController@getIndex')}}"> Turnaround </a>
                                        </li>
                                        <li class="<?= $curr_controller == "OrderStitch" ? 'active' : null ?>">
                                            <a href="{{action('Admin\OrderStitchController@getIndex')}}"> Stich File </a>
                                        </li>
                                        <li class="<?= $curr_controller == "OrderThread" ? 'active' : null ?>">
                                            <a href="{{action('Admin\OrderThreadController@getIndex')}}"> Thread </a>
                                        </li>
                                        <li class="<?= $curr_controller == "OrderFabric" ? 'active' : null ?>">
                                            <a href="{{action('Admin\OrderFabricController@getIndex')}}"> Fabric </a>
                                        </li>
                                        <li class="<?= $curr_controller == "OrderImportantNotes" ? 'active' : null ?>">
                                            <a href="{{action('Admin\OrderImportantNotesController@getIndex')}}"> Important Notes </a>
                                        </li>
                                        <li class="<?= $curr_controller == "OrderFormat" ? 'active' : null ?>">
                                            <a href="{{action('Admin\OrderFormatController@getIndex')}}"> Format </a>
                                        </li>
                                        <li class="<?= $curr_controller == "OrderUpdates" ? 'active' : null ?>">
                                            <a href="{{action('Admin\OrderUpdatesController@getIndex')}}"> Order Updates </a>
                                        </li>
                                        <li class="<?= $curr_controller == "OrderNotifications" ? 'active' : null ?>">
                                            <a href="{{action('Admin\OrderNotificationsController@getIndex')}}"> Order Notifications </a>
                                        </li>
                                    </ul>
                                </li>

                                @endif
                                @if($usertype == 'Admin')
                                <li class="<?= $curr_controller == "CMSPages" ? 'active' : null ?>">
                                    <a href="{{action('Admin\CMSPagesController@getIndex')}}">Site pages</a>
                                </li>
                                @endif
                                @if($usertype == 'Admin' || $usertype == 'Support')
                                <li class="<?= $curr_controller == "Testimonials" ? 'active' : null ?>">
                                    <a href="{{action('Admin\TestimonialsController@getIndex')}}">Testimonials </a>
                                </li>
                                @endif
                                @if($usertype == 'Admin')
                                <li class="<?= $curr_controller == "SiteSettings" && $curr_action == "Index" ? 'active' : null ?>">
                                    <a href="{{action('Admin\SiteSettingsController@getIndex')}}" >Site setting <br/>(api, sewout, notification)</a>
                                </li>
                                @endif
                                @if($usertype == 'Admin' || $usertype == 'Support')
                                <li class="sub-sub-submenu-list <?= ($curr_controller == "customers" && $param == 'archived') || ($curr_controller == "orders" && $param == 'archived') || ($curr_controller == "quotations" && $param == 'archived') || ($curr_controller == "news" && $param == 'archived') || ($curr_controller == "feedback" && $param == 'archived') ? 'active open' : '' ?>">
                                    <a href="#archive" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                        Archive
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="archive" data-parent="#settings">
                                        <li class="<?= $curr_controller == "customers" && $param == 'archived' ? 'active' : null ?>">
                                            <a href="{{ADMIN_URL.'customer/archived'}}">Customers</a>
                                        </li>
                                        <li class="<?= $curr_controller == "orders" && $param == 'archived' ? 'active' : null ?>">
                                            <a href="{{ADMIN_URL.'orders/archived'}}">Orders</a>
                                        </li>
                                        <li class="<?= $curr_controller == "quotations" && $param == 'archived' ? 'active' : null ?>">
                                            <a href="{{ADMIN_URL.'quotations/archived'}}">Quotes</a>
                                        </li>
                                        <li class="<?= $curr_controller == "news" && $param == 'archived' ? 'active' : null ?>">
                                            <a href="{{ADMIN_URL.'news/archived'}}">News</a>
                                        </li>
                                        <li class="<?= $curr_controller == "feedback" && $param == 'archived' ? 'active' : null ?>">
                                            <a href="{{ADMIN_URL.'feedback/archived'}}">Feedback</a>
                                        </li>
                                    </ul>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif
                        @if($usertype == 'Admin')
                        <li class="menu single-menu <?= $curr_controller == "DesignCategory" || $curr_controller == "DesignFileType" || $curr_controller == "Design" ? 'active open' : '' ?>">
                            <a href="#design" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <div class="">
                                    <span>Designs</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </a>
                            <ul class="collapse submenu list-unstyled animated fadeInUp" id="design" data-parent="#topAccordion">
                                <li class="<?= $curr_controller == "Design" ? 'active' : null ?>">
                                    <a href="{{action('Admin\DesignController@getIndex')}}">Files</a>
                                </li>
                                <li class="sub-sub-submenu-list <?= $curr_controller == "DesignCategory" || $curr_controller == "DesignFileType" ? 'active open' : '' ?>">
                                    <a href="#design_setting" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle <?= $curr_controller == "DesignCategory" || $curr_controller == "DesignFileType" ? 'active open' : '' ?>"> Design setting
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> 
                                    </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="design_setting" data-parent="#settings">
                                        <li class="<?= $curr_controller == "DesignCategory" ? 'active' : null ?>">
                                            <a href="{{action('Admin\DesignCategoryController@getIndex')}}">Category</a>
                                        </li>
                                        <li class="<?= $curr_controller == "DesignFileType" ? 'active' : null ?>">
                                            <a href="{{action('Admin\DesignFileTypeController@getIndex')}}">File Type</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>                        
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu <?= $curr_controller == "ContactUs" ? 'active' : null ?>" id="contact_notification_bar">
                            <a href="{{action('Admin\ContactUsController@getIndex')}}">
                                <div class="">
                                    <span>Contact us</span>
                                    <?php
                                    $class = 'hide';
                                    $ContactCount = getContactUSCount();
                                    ?>
                                    @if($ContactCount > 0)
                                    <?php $class = '' ?>
                                    @endif 
                                    <span class="noti-alert contact_noti_alert {{$class}}"></span>
                                </div>
                            </a>
                        </li>
                        @endif
                        @if($usertype == 'Admin')
                        <li class="menu">
                            <a href="#">
                                <div class="">
                                    <span>Report</span>
                                </div>
                            </a>
                        </li>
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <?php
                        $access_class = 'hide';
                        $accessCount = getAccessCount();
                        ?>
                        @if($accessCount > 0)
                        <?php $access_class = '' ?>
                        @endif 
                        <li class="menu single-menu <?= $curr_controller == "AdminUser" || $curr_controller == "Customers" || $curr_controller == "RequestIps" || $curr_controller == "CustomerLoginLogs" || $curr_controller == "AdminLoginLogs" ? 'active open' : '' ?>" id="request_notification_bar">
                            <a href="#users" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <div class="">
                                    <span>Users</span>
                                    <span class="noti-user-alert access_noti_alert {{$access_class}}"></span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </a>
                            <ul class="collapse submenu list-unstyled animated fadeInUp" id="users" data-parent="#topAccordion">
                                @if($usertype == 'Admin')
                                <li class="<?= $curr_controller == "AdminUser" ? 'active' : null ?>">
                                    <a href="{{action('Admin\AdminUserController@getIndex')}}">Admin Users</a>
                                </li>
                                <li class="<?= $curr_controller == "Customers" ? 'active' : null ?>">
                                    <a href="{{action('Admin\CustomersController@getIndex')}}" >Customers </a>
                                </li>
                                <li class="<?= $curr_controller == "AccessCountries" ? 'active' : null ?>">
                                    <a href="{{action('Admin\AccessCountriesController@getIndex')}}"> Access Countries</a>
                                </li>
                                @endif
                                <li class="<?= $curr_controller == "RequestIps" ? 'active' : null ?>">
                                    <a href="{{action('Admin\RequestIpsController@getIndex')}}"> Access Requests</a>
                                    <span class="noti-access-alert access_noti_alert {{$access_class}}"></span>
                                </li>

                                <li class="sub-sub-submenu-list <?= $curr_controller == "CustomerLoginLogs" || $curr_controller == "AdminLoginLogs" ? 'active open' : '' ?>">
                                    <a href="#page" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle <?= $curr_controller == "CustomerLoginLogs" || $curr_controller == "AdminLoginLogs" ? 'active open' : '' ?>"> Login Logs <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="page" data-parent="#users">
                                        @if($usertype == 'Admin')
                                        <li class="<?= $curr_controller == "AdminLoginLogs" ? 'active' : '' ?>">
                                            <a href="{{action('Admin\AdminLoginLogsController@getIndex')}}">Admin Login Logs</a>
                                        </li>
                                        @endif
                                        <li class="<?= $curr_controller == "CustomerLoginLogs" ? 'active' : '' ?>">
                                            <a href="{{action('Admin\CustomerLoginLogsController@getIndex')}}">Customer Login Logs</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Designer')
<!--                        <li class="<?= $curr_controller == "Notifications" ? 'active' : null ?>">
                            <a href="{{action('Admin\NotificationsController@getIndex')}}"> Notifications</a>
                        </li>-->
                        @endif
                        @if($usertype == 'Admin')
<!--                        <li class="<?= $curr_controller == "ChatNotifications" ? 'active' : null ?>">
                            <a href="{{action('Admin\ChatNotificationsController@getIndex')}}"> Chat Notifications</a>
                        </li>-->
                        @endif
                    </ul>
                </nav>
            </div>
        </ul>



        <ul class="navbar-item flex-row ml-auto nav-dropdowns">
            {{-- <li class="nav-item align-self-center search-animated">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search toggle-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <form class="form-inline search-full form-inline search" role="search">
                    <div class="search-bar">
                        <input type="text" class="form-control search-form-control  ml-lg-auto" placeholder="Search...">
                    </div>
                </form>
            </li> --}}
        </ul>

        @if(strtolower($usertype) == 'designer' || strtolower($usertype) == 'sampling user' || strtolower($usertype) == 'quality control')
        <ul class="navbar-item flex-row ml-auto nav-dropdowns" id="time_tracking_buttons">
            <div class="time mr-2" id="time" style="font-size: 25px;font-weight: 600;">00:00:00</div>
            <li class="nav-item"><a class="btn btn-primary mr-1" href="javascript:void(0)" id="timer_start_btn"> Start</a></li>
            <li class="nav-item"><a class="btn btn-primary hide mr-1" href="javascript:void(0)" id="timer_pause_btn"> Tea Break</a></li>
            <li class="nav-item"><a class="btn btn-primary hide mr-1" href="javascript:void(0)" id="timer_resume_btn"> Resume Task</a></li>
            <li class="navv-item"><a class="btn btn-primary hide mr-1" href="javascript:void(0)" id="timer_stop_btn"> Stop</a></li>
        </ul>
        @endif
        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
        <div class="search">
            <input type="text" class="form-control" name="search_order_id" placeholder="Order/Customer" id="search_order_id" />
            <span class="search-button">
                <button type="button" class="btn btn-primary " id="search_order_btn"><span class="fa fa-search"></span></button>
            </span>
        </div>
        @endif
        <ul class="navbar-item flex-row nav-dropdowns">
            <!-- <li class="nav-item dropdown notification-dropdown search-box">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" id="notificationDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search toggle-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </a>
                <div class="dropdown-menu position-absolute animated fadeInUp" aria-labelledby="notificationDropdown">
                    <div class="notification-scroll">

                        <div class="dropdown-item">
                            {{-- <div class="media server-log"> --}}
                            {{-- <div class="data-info"> --}}
                            <form class="" role="search" style="margin: 0;">
                                <input type="text" id="search_order_id" class="form-control" placeholder="Search...">
                            </form>
                            {{-- </div> --}}
                            {{-- </div> --}}
                        </div>
                    </div>
                </div>
            </li> -->
            {{-- <div class="dropdown-menu position-absolute animated fadeInUp" aria-labelledby="notificationDropdown" style="min-width: 0px;height: 63px;">
                <div class="notification-scroll">

                    <div class="dropdown-item">
                        <div class="media server-log">
                            <form class="form-inline search-full form-inline" role="search">
                                <input type="text" id="search_order_id" class="form-control" placeholder="Search...">
                            </form>
                        </div>
                    </div>
                </div>
            </div> --}}
            @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
            <li class="nav-item dropdown notification-dropdown" id="chat_notification_bar">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" id="messageDropdown">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-message-circle"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    <span class="badge badge-default number-of-chat hide" style="background: #d64635">0</span>
                </a>
                <div class="dropdown-menu position-absolute animated fadeInUp " aria-labelledby="notificationDropdown">
                    <div class="underline-content">
                        <ul class="nav nav-tabs mb-3" id="NotiTab" role="tablist">
                            <li class="nav-item" style="padding:0px 10px">
                                <a class="nav-link active" id="received-notification-tab" data-toggle="tab" href="#received-notification" role="tab" aria-controls="received-notification" aria-selected="true">Received</a>
                            </li>
                            <li class="nav-item" style="padding:0px 10px">
                                <a class="nav-link" id="sent-notification-tab" data-toggle="tab" href="#sent-notification" role="tab" aria-controls="sent-notification" aria-selected="false">Sent</a>
                            </li>

                        </ul>
                        <div class="tab-content" id="lineTabContent-3">
                            <div class="tab-pane fade show active" id="received-notification" role="tabpanel" aria-labelledby="received-notification" style="padding:0px">
                                <div class="notification-scroll dropdown-menu-list notification_list">
                                    <div class="card-header mark-header d-flex align-items-center">
                                        <h5 class="card-title mr-auto">Chat Notification</h5>
                                        <a href="{{SITE_URL}}chat-notifications" class="mark-all btn btn-light chat-mark-all" id="mark-all-admin-chat">Mark all as read</a>
                                    </div>
                                    <div class="card notification-box">
                                        <ul class="media-list notification-box chat-boxs">

                                        </ul>
                                    </div>
                                </div>

                                <div class="dropdown-item no-chat">
                                    <div class="media server-log">
                                        <div class="media-body ">
                                            <div class="data-info ">
                                                <h6 class="">No chat notification found.</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                                <a class="notification_view_all pt-2 pb-2" href="{{ ADMIN_URL }}chat-notifications" style=""><span class="bold">View all</span></a>
                            </div>
                            <div class="tab-pane fade" id="sent-notification" role="tabpanel" aria-labelledby="sent-notification" style="padding:0px">
                                <div class="notification-scroll dropdown-menu-list notification_list">
                                    <div class="card-header mark-header d-flex align-items-center">
                                        <h5 class="card-title mr-auto">Chat Notification</h5>
                                    </div>
                                    <div class="card notification-box">
                                        <ul class="media-list notification-box sent-chat-boxs">

                                        </ul>
                                    </div>
                                </div>

                                <div class="dropdown-item no-sent-chat">
                                    <div class="media server-log">
                                        <div class="media-body ">
                                            <div class="data-info ">
                                                <h6 class="">No sent notification found.</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <a class="notification_view_all pt-2 pb-2" href="{{ ADMIN_URL }}chat-notifications-sent" style=""><span class="bold">View all</span></a>
                            </div>
                        </div>

                    </div>
                </div>
            </li>
            @endif
            @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
            <li class="nav-item dropdown notification-dropdown" id="header_notification_bar">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" id="notificationDropdown">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                    <span class="badge badge-default number-of-notification hide" style="background: #d64635">0</span>
                </a>
                <div class="dropdown-menu position-absolute animated fadeInUp " aria-labelledby="notificationDropdown">
                    {{-- <div id="notificationPopup" class="notification-content"> --}}
                    <div class="notification-scroll dropdown-menu-list notification_list">
                        <div class="card-header mark-header d-flex align-items-center">
                            <h5 class="card-title mr-auto">Notification</h5>
                            <a href="{{SITE_URL}}notifications" class="mark-all btn btn-light notification-mark-all" id="mark-all-admin">Mark all as read</a>
                        </div>
                        <div class="card notification-box">
                            <ul class="media-list notification-boxs" id="notification_event">
                                {{-- <div id="notification"></div> --}}

                            </ul>
                        </div>
                        {{-- </div> --}}
                    </div>

                    <div class="dropdown-item no-notification">
                        <div class="media server-log">
                            <div class="media-body ">
                                <div class="data-info ">
                                    <h6 class="">No notification found.</h6>
                                </div>
                            </div>
                        </div>
                    </div> 

                    <a class="notification_view_all pt-2 pb-2" href="{{ ADMIN_URL }}notifications" style=""><span class="bold">View all</span></a>
                </div>
            </li>
            @endif

            <li class="nav-item dropdown user-profile-dropdown order-lg-0 order-1">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle user" id="user-profile-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="media">
                        <?php
                        $generate_url = '';
                        if (Storage::disk('s3')->exists(USER_PROFILE_IMAGE_PATH . '/' . Auth::guard('admin')->user()->v_profile_image) && Auth::guard('admin')->user()->v_profile_image != '') {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI(Auth::guard('admin')->user()->v_profile_image, 'profile');
                            $class = '';
                        } else {
                            if (Storage::disk('s3')->exists(USER_PROFILE_IMAGE_PATH . '/default-image.png')) {
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI('default-image.png', 'profile');
                            } else {
                                $generate_url = ASSET_URL . 'img/default-image.png';
                            }
                        }
                        ?>
                        <img src="{{$generate_url}}" class="img-fluid" alt="admin-profile">
                            <!--                        <div class="media-body align-self-center">
                                                        <h6><span>Hi,</span> Alan</h6>
                                                    </div> -->
                    </div>
                    <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg> -->
                </a>
                <div class="dropdown-menu position-absolute animated fadeInUp" aria-labelledby="userProfileDropdown">
                    <div class="user-profile-section">
                        <div class="media mx-auto">
                            <img src="{{$generate_url}}" class="img-fluid mr-2" alt="avatar">
                                <div class="media-body">
                                    <h5>{{ Auth::guard('admin')->user()->v_firstname }} {{ Auth::guard('admin')->user()->v_lastname }}</h5>
                                    <p>{{auth()->guard('admin')->user()->e_user_type}}</p>
                                </div>
                        </div>
                    </div>
                    <div class="dropdown-item">
                        <a href="{{ADMIN_URL}}my_profile">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg> <span>My Profile</span>
                        </a>
                    </div>
                    <div class="dropdown-item">
                        <a href="javascript:void(0);" data-href="{{ADMIN_URL}}logout" id="logout_admin">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg> <span>Log Out</span>
                        </a>
                    </div>
                </div>
            </li>
        </ul>
    </header>
</div>

<script>
    $(document).ready(function () {
        $('.navbar .sidebarCollapse').on("click", function () {
            if ($(window).width() < 991) {
                $('.topbar-nav.header').slideToggle();
            }
            $('.topbar-nav.header').toggleClass('menuOpen');
        });
        /* Navbar closed onclick close button */
        $(".closeNav-btn").click(function () {
            $(".topbar-nav.header").removeClass("menuOpen");
        });
        /* Navbar Out side click by hide
         $(document).mouseup(function (e) {  
         if (!$(event.target).closest('.closeNav-btn').length) {
         $('.topbar-nav.header').removeClass('menuOpen');
         }
         });
         */
    });</script>

<!--<script type="text/javascript">
    var notificationLatestId = '';
    window.Echo.channel('user-channel')
            .listen('.UserEvent', (result) => {
            setTimeout(function () {
                if (result.from == 'Admin') {
                    // console.log(result);
                    if (result.notifications !== undefined) {
                        var html = '';
                        $.each(result.notifications, function (index, val) {
                            var target = '';
                            var nClass = '';
                            if (val.is_payment_notification == '1') {
                                target = "target='_blank'";
                                nClass = 'monthly_notification';
                            }
                            html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
                                    '<a href="' + val.url + '" ' + target + ' class="' + nClass + ' ' + val.e_read_class + '" data-id="' + val.notification_id + '"><div class="media-body clearfix">' + (val.read == '0' ? '<span class="noti-alert notification-noti-alert noti_payment_' + val.notification_id + '"></span>' : '') +
                                    '<div class="notiMSG">' + (val.order_id == null ? '' : val.order_id + ' - ') + val.message + '</div>' +
                                    '<div class="notiTimestamp text-muted">' + val.time + '</div>' +
                                    '</div>' +
                                    '</a>' +
                                    '</li>';
                        });
                        if (html != '') {

                            $('#header_notification_bar .no-notification').addClass('hide');
                            $('#header_notification_bar .dropdown-menu-list .notification-boxs').prepend(html);
                            $('#header_notification_bar .notification-boxs').removeClass('hide');
                        } else {

                            //$('#header_notification_bar .notification-boxs').addClass('hide');
                        }

                        if (result.unreadCount !== undefined && result.unreadCount > 0) {
                            $('#header_notification_bar .number-of-notification').removeClass('hide').text(result.unreadCount);
                        } else {
                            $('#header_notification_bar .number-of-notification').addClass('hide');
                        }

                        if (result.read_notification == 'true') {
                            $('.notification-noti-alert').show();
                            $('.notification-mark-all').removeClass('disabled');
                        } else {
                            $('.notification-noti-alert').hide();
                            $('.notification-mark-all').addClass('disabled');
                        }

                        if (result.latestId != '') {
                            notificationLatestId = result.latestId;
                        }

                        // setTimeout(function () {
                        //     getNotification(2);
                        // }, 10000)
                    }
                } else if (result.from == 'AdminChat') {
                    if (result.notifications !== undefined) {
                        var html = '';
                        $.each(result.notifications, function (index, val) {
                            html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
                                    '<a href="' + val.url + '"><div class="media-body clearfix">' + (val.read == '0' ? '<span class="noti-alert chat-noti-alert"></span>' : '') +
//                                    '<div class="notiMSG">' + val.order_id + ' - ' + val.message + ' (New chat message) ' + '</div>' +
                                    '<div class="notiMSG">' + val.order_id + ' - ' + val.message + '</div>' +
                                    '<div class="notiTimestamp text-muted">' + val.time + '</div>' +
                                    '</div>' +
                                    '</a>' +
                                    '</li>';
                        });
                        if (html != '') {
                            $('#chat_notification_bar .no-chat').addClass('hide');
                            $('#chat_notification_bar .chat-boxs').prepend(html);
                        }

                        if (result.unreadCount !== undefined && result.unreadCount > 0) {
                            $('#chat_notification_bar .number-of-chat').removeClass('hide').text(result.unreadCount);
                        } else {
                            $('#chat_notification_bar .number-of-chat').addClass('hide');
                        }

                        if (result.read_notification == 'true') {
                            $('.chat-noti-alert').show();
                            $('.chat-mark-all').removeClass('disabled');
                        } else {
                            $('.chat-noti-alert').hide();
                            $('.chat-mark-all').addClass('disabled');
                        }

                        if (result.latestId != '') {
                            chatLatestId = result.latestId;
                        }

                    }
                } else if (result.from == 'RequestIp') {
                    if (result.unreadCount !== undefined && result.unreadCount > 0) {
                        $('#request_notification_bar .access_noti_alert').removeClass('hide');
                    } else {
                        $('#request_notification_bar .access_noti_alert').addClass('hide');
                    }
                   
                } else if (result.from == 'ContactUs') {
                    if (result.unreadCount !== undefined && result.unreadCount > 0) {
                        $('#contact_notification_bar .contact_noti_alert').removeClass('hide');
                    } else {
                        $('#contact_notification_bar .contact_noti_alert').addClass('hide');
                    }
                }
            }
            , 1000);
        });
</script>-->
