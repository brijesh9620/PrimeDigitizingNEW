<!-- BEGIN HEADER -->
<div class="page-header navbar navbar-fixed-top">
    <!-- BEGIN HEADER INNER -->
    <div class="page-header-inner">
        <!-- BEGIN LOGO -->
        <div class="page-logo">
            <a href="{{ SITE_URL }}">
                <img src="{{ ASSET_URL }}img/logo-main.png" alt="logo" class="logo-default">
            </a>			
        </div>
        <!-- END LOGO -->
        <!-- BEGIN RESPONSIVE MENU TOGGLER -->
        <a href="javascript:;" class="menu-toggler responsive-toggler" data-toggle="collapse" data-target=".navbar-collapse">
        </a>
        <!-- END RESPONSIVE MENU TOGGLER -->
        <!-- BEGIN TOP NAVIGATION MENU -->
        <div class="top-menu">
            <ul class="nav navbar-nav pull-right">
                <!-- BEGIN USER LOGIN DROPDOWN -->
                <!-- DOC: Apply "dropdown-dark" class after below "dropdown-extended" to change the dropdown styte -->
                @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Designer')
                <div class="search">
                    <input type="text" class="form-control input-icon" name="search_order_id" placeholder="Order/Customer Id" id="search_order_id" style="width: 150px;display: inline; margin-right: 5px;vertical-align: middle;"/>
                    <span class="search-button">
                        <button type="button" class="btn blue-madison " id="search_order_btn"><span class="fa fa-search"></span></button>
                    </span>
                </div>
                @endif
                @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Designer')
                <li class="dropdown dropdown-extended dropdown-notification" id="header_notification_bar">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                        <i class="icon-bell"></i>
                        <span class="badge badge-default number-of-notification hide" style="background: #d64635">0</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <ul class="dropdown-menu-list scroller" style="height: 250px;" data-handle-color="#637283">
                                <li class="no-notification" style="padding: 15px 0px; text-align: center;">No notification found.</li>                            
                            </ul>
                        </li>
                        <li class="external">
                            <a href="{{ ADMIN_URL }}notifications" style="position: relative; display: block;text-align: center;"><span class="bold">View all</span></a>
                        </li>
                    </ul>
                </li>
                @endif

               
                <li class="dropdown dropdown-user">
                    <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                        <img alt="" style="width:29px" class="img-circle" src="<?php
                        if (Storage::disk('s3')->exists(USER_PROFILE_IMAGE_PATH . '/' . Auth::guard('admin')->user()->v_profile_image) && Auth::guard('admin')->user()->v_profile_image != '') {
                            echo S3_URL . USER_PROFILE_THUMB_IMAGE_PATH . '/' . Auth::guard('admin')->user()->v_profile_image;
                        } else {
                            echo S3_URL . USER_PROFILE_IMAGE_PATH . '/' . 'default-image.png';
                        }
                        ?>"/>
                        <span class="username username-hide-mobile" id="name">{{ Auth::guard('admin')->user()->v_firstname }} {{ Auth::guard('admin')->user()->v_lastname }}</span>
                        <i class="fa fa-angle-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-default">
                        <li>
                            <a href="<?php echo ADMIN_URL . "my_profile"; ?>">
                                <i class="icon-user"></i> My Profile </a>
                        </li>
                        <li class="divider">
                        </li>
                        <li>
                            <a href="<?php echo ADMIN_URL . "logout"; ?>">
                                <i class="icon-key"></i> Logout </a>
                        </li>
                    </ul>
                </li>
                <!-- END USER LOGIN DROPDOWN -->
                <!-- BEGIN QUICK SIDEBAR TOGGLER -->
                <!-- DOC: Apply "dropdown-dark" class after below "dropdown-extended" to change the dropdown styte -->
                <!-- END QUICK SIDEBAR TOGGLER -->
            </ul>
        </div>
        <!-- END TOP NAVIGATION MENU -->
    </div>
    <!-- END HEADER INNER -->
</div>
<!-- END HEADER -->
<div class="clearfix">
</div>