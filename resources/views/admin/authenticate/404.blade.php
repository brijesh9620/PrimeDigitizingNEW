<?php
    $data = timerDetail(auth()->guard('admin')->user()->id);
    $timedetail = timerDetail(auth()->guard('admin')->user()->id);
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>404 | {{ SITE_NAME }}</title>
        <link rel="icon" type="image/x-icon" href="{{ ADMIN_ASSET_URL }}assets/img/favicon_prime@2x.png"/>
        <link href="{{ADMIN_ASSET_URL}}assets/css/loader.css" rel="stylesheet" type="text/css" />
        <script src="{{ADMIN_ASSET_URL}}assets/js/loader.js"></script>
        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        
        <link href="https://fonts.googleapis.com/css?family=Quicksand:400,500,600,700&display=swap" rel="stylesheet">
        <link href="{{ ADMIN_ASSET_URL }}plugins/font-awesome/css/font-awesome.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ADMIN_ASSET_URL }}plugins/simple-line-icons/simple-line-icons.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ADMIN_ASSET_URL}}bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ADMIN_ASSET_URL}}assets/css/plugins.css" rel="stylesheet" type="text/css" />
        <link href="{{ADMIN_ASSET_URL}}plugins/animate/animate.css" rel="stylesheet" type="text/css" />
        <link href="{{ADMIN_ASSET_URL}}assets/css/scrollspyNav.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}assets/css/forms/switches.css">
        <link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}plugins/bootstrap-select/bootstrap-select.min.css">
        <link href="{{ADMIN_ASSET_URL}}assets/css/components/custom-modal.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{ADMIN_ASSET_URL}}plugins/font-icons/fontawesome/css/regular.css">

        
        <link rel="stylesheet" href="{{ADMIN_ASSET_URL}}plugins/table/datatable/responsive.bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.2.7/css/rowReorder.dataTables.min.css">

        <link href="{{ADMIN_ASSET_URL}}assets/css/components/tabs-accordian/custom-accordions.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{ADMIN_ASSET_URL}}plugins/font-icons/fontawesome/css/fontawesome.css">
        <link href="{{ADMIN_ASSET_URL}}plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}assets/css/forms/theme-checkbox-radio.css">
        <link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}plugins/table/datatable/datatables.css">
        <link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}plugins/table/datatable/dt-global_style.css">
        <link href="{{ADMIN_ASSET_URL}}assets/css/components/custom-modal.css" rel="stylesheet" type="text/css" />
        <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="{{ ADMIN_ASSET_URL }}plugins/select2/select2.min.css">
        <link href="{{ADMIN_ASSET_URL}}assets/css/bootstrap-multiselect.css" rel="stylesheet" type="text/css" />
        <link href="{{ ASSET_URL }}plugins/bootstrap-datepicker/css/datepicker3.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}plugins/jcrop/css/jquery.Jcrop.min.css" rel="stylesheet" type="text/css"/>
        <link href="{{ADMIN_ASSET_URL}}plugins/lightbox/photoswipe.css" rel="stylesheet" type="text/css" />
        <link href="{{ADMIN_ASSET_URL}}plugins/lightbox/default-skin/default-skin.css" rel="stylesheet" type="text/css" />
        <link href="{{ADMIN_ASSET_URL}}plugins/lightbox/custom-photswipe.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="{{ ASSET_URL }}plugins/fancybox/source/jquery.fancybox.css?v=2.1.2" media="screen" />
        <link rel="stylesheet" type="text/css" href="{{ ASSET_URL }}plugins/bootstrap-toastr/toastr.min.css{{CSS_VERSION}}"/> 
        <link href="{{ADMIN_ASSET_URL}}assets/css/components/tabs-accordian/custom-tabs.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="{{ADMIN_ASSET_URL}}plugins/dropify/dropify.min.css">
        <link href="{{ADMIN_ASSET_URL}}assets/css/users/account-setting.css" rel="stylesheet" type="text/css" />
        <link href="{{ADMIN_ASSET_URL}}assets/css/users/user-profile.css" rel="stylesheet" type="text/css" />
        
       
        <link href="{{ADMIN_ASSET_URL}}assets/css/developer.css" rel="stylesheet" type="text/css" />
        <link href="{{ADMIN_ASSET_URL}}assets/css/new-developer.css" rel="stylesheet" type="text/css" />
        <!-- END GLOBAL MANDATORY STYLES -->

        <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES -->
        <style class="dark-theme">
            #chart-2 path {
                stroke: #0e1726;
            }
        </style>
        <!-- END PAGE LEVEL PLUGINS/CUSTOM STYLES -->
        <script src="{{ADMIN_ASSET_URL}}assets/js/libs/jquery-3.1.1.min.js{{ JS_VERSION }}"></script>
        <script type="text/javascript">
          //  var jquery_3_1_1 = jQuery.noConflict();
            </script>
        <script src="{{ADMIN_ASSET_URL}}assets/js/libs/jquery-ui.js"></script>
        <script src="{{ADMIN_ASSET_URL}}bootstrap/js/popper.min.js"></script>
        <script src="{{ADMIN_ASSET_URL}}bootstrap/js/bootstrap.min.js"></script>
        <script src="{{ADMIN_ASSET_URL}}plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>

        <script src="{{ ASSET_URL }}plugins/jquery-slimscroll/jquery.slimscroll.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ADMIN_ASSET_URL}}assets/js/app.js"></script>
        <script src="{{ADMIN_ASSET_URL}}assets/js/custom.js"></script> 
        <script src="{{ADMIN_ASSET_URL}}plugins/table/datatable/datatables.js"></script>
        {{-- <script src="{{FRONT_ASSET_URL}}js/plugins/forms/inputs/inputmask.js"></script> --}}
        <!-- <script src="{{ADMIN_ASSET_URL}}plugins/table/datatable/button-ext/dataTables.responsive.min.js"></script> -->
        <!-- <script src="https://cdn.datatables.net/1.10.15/js/dataTables.bootstrap.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.1.1/js/responsive.bootstrap.min.js"></script> -->
        <script src="{{ADMIN_ASSET_URL}}plugins/table/datatable/button-ext/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/rowreorder/1.2.7/js/dataTables.rowReorder.min.js"></script>

        <script src="{{ADMIN_ASSET_URL}}assets/js/components/ui-accordions.js"></script>
        <script src="{{ ADMIN_ASSET_URL }}assets/js/jquery.blockui.min.js" type="text/javascript"></script>
        <script src="{{ ADMIN_ASSET_URL }}assets/js/datatable.js" type="text/javascript"></script>
        <script src="{{ ADMIN_ASSET_URL }}assets/js/table-ajax.js" type="text/javascript"></script>
        <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

        <script type="text/javascript" src="{{ ASSET_URL }}plugins/bootstrap-datepicker/js/bootstrap-datepicker.js{{JS_VERSION}}"></script>
        <script type="text/javascript" src="{{ ASSET_URL }}plugins/jcrop/js/jquery.Jcrop.min.js"></script>
        <script src="{{ ASSET_URL }}plugins/moment.min.js"></script>
        
        <script type="text/javascript" src="{{ ADMIN_ASSET_URL }}assets/js/metronic.js"></script>
        
        <script src="{{ ADMIN_ASSET_URL }}plugins/highlight/highlight.pack.js"></script>
        <script src="{{ ADMIN_ASSET_URL }}plugins/dropify/dropify.min.js"></script>
        <script src="{{ ADMIN_ASSET_URL }}plugins/blockui/jquery.blockUI.min.js"></script>
        <script src="{{ ADMIN_ASSET_URL }}assets/js/users/account-settings.js"></script>
        <script src="{{ADMIN_ASSET_URL}}plugins/file-upload/file-upload-with-preview.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/jquery-1.9.1.min.js{{ JS_VERSION }}"></script>
        <script type="text/javascript">
            var jquery_1_9_1 =  jQuery.noConflict(true);
        </script>
        {{-- <script src="{{FRONT_ASSET_URL}}js/main/bootstrap.bundle.min.js"></script> -- }}
        {{-- <script src="{{FRONT_ASSET_URL}}js/plugins/loaders/blockui.min.js"></script> -- }}
        {{-- <script src="{{FRONT_ASSET_URL}}js/plugins/ui/ripple.min.js"></script> --}}
        {{-- <script src="{{FRONT_ASSET_URL}}js/plugins/forms/selects/select2.min.js"></script> --}}
        {{-- <script src="{{FRONT_ASSET_URL}}js/plugins/forms/styling/uniform.min.js"></script> --}}
        {{-- <script src="{{FRONT_ASSET_URL}}js/plugins/media/fancybox.min.js{{ JS_VERSION }}"></script> --}}
        
        {{-- <script src="{{FRONT_ASSET_URL}}js/plugins/notifications/noty.min.js{{ JS_VERSION }}"></script> --}}
        {{-- <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/new-general-scripts.js"></script> --}}
        {{-- <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/slick.min.js"></script> --}}


        <script>
jQuery.browser = {};
(function () {
    jQuery.browser.msie = false;
    jQuery.browser.version = 0;
    if (navigator.userAgent.match(/MSIE ([0-9]+)\./)) {
        jQuery.browser.msie = true;
        jQuery.browser.version = RegExp.$1;
    }
})();
$(document).ready(function() {
            App.init();
        });
        </script>
        <script type="text/javascript" src="{{ADMIN_ASSET_URL}}plugins/easytimer/dist/easytimer.js"></script>
        <script type="text/javascript" src="{{ADMIN_ASSET_URL}}plugins/easytimer/dist/easytimer.min.js"></script>
        <script src="{{ ASSET_URL }}plugins/bootbox/bootbox.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/bootstrap-toastr/toastr.min.js"></script>
        <script src="{{ ASSET_URL }}plugins/uniform/jquery.uniform.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script type="text/javascript" src="{{ASSET_URL}}/plugins/fancybox/source/jquery.fancybox.js?v=2.1.2"></script>
        <script src="{{ ADMIN_ASSET_URL }}assets/js/bootstrap-multiselect.js" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/fancybox/source/helpers/jquery.fancybox-media.js?v=2.1.2" type="text/javascript" ></script>
        <script type="text/javascript" src="{{ ASSET_URL }}plugins/ckeditor/ckeditor.js{{JS_VERSION}}"></script>
        <script type="text/javascript" src="{{ ASSET_URL }}plugins/ckeditor/adapters/jquery.js{{JS_VERSION}}"></script>
        <script src="{{ADMIN_ASSET_URL}}assets/js/custom_validation.js{{ JS_VERSION }}" type="text/javascript"></script>
        <script src="{{ASSET_URL}}js/custom_script.js{{JS_VERSION}}" type="text/javascript"></script>

        <script src="{{ ADMIN_ASSET_URL }}plugins/select2/select2.min.js"></script>
        <script src="{{ ADMIN_ASSET_URL }}plugins/select2/custom-select2.js"></script>
        <script src="{{ ADMIN_ASSET_URL }}assets/js/scrollspyNav.js"></script>
        <script src="{{ASSET_URL}}js/image_upload.js" type="text/javascript"></script>


    </head>
    <body class="alt-menu sidebar-noneoverflow" data-spy="scroll" data-target="#navSection" data-offset="140">
        <!-- BEGIN LOADER -->
        <div id="load_screen"> 
            <div class="loader"> 
                <div class="loader-content">
                    <div class="spinner-grow align-self-center"></div>
                </div>
            </div>
        </div>
        <!--  END LOADER -->

        <!-- BEGIN HEADER -->
        <!-- BEGIN HEADER -->
<div class="header-container">
    <header class="header navbar navbar-expand-sm">

        <a href="javascript:void(0);" class="sidebarCollapse" data-placement="bottom"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg></a>

        <div class="nav-logo align-self-center">
            <a class="navbar-brand" href="{{ SITE_URL }}"><img alt="logo" src="{{ ADMIN_ASSET_URL }}assets/img/logo-main.png"></a>
        </div>
        <?php
        $data = getCurrentControllerAction();
        $param = last(explode('/', url()->current()));
        $explode_data = explode("||", $data);
        // $curr_controller = 'Home';
        // $curr_action = 'index';
        $usertype = auth()->guard('admin')->user()->e_user_type;
        ?>
        <ul class="navbar-item topbar-navigation">

            <!--  BEGIN TOPBAR  -->
            <div class="topbar-nav header navbar" role="banner">
                <nav id="topbar">
                    <ul class="navbar-nav theme-brand flex-row  text-center">
                        <li class="nav-item theme-logo">
                            <a href="{{ SITE_URL }}">
                                <img src="{{ ADMIN_ASSET_URL }}assets/img/logo-main.png" class="navbar-logo" alt="logo">
                            </a>
                        </li>
                    </ul>

                    <ul class="list-unstyled menu-categories" id="topAccordion">
                        <li class="menu">
                            <a href="{{ADMIN_URL.'dashboard'}}">
                                <div class="">                                
                                    <span>Dashboard</span>
                                </div>
                            </a>
                        </li>
                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu single-menu">
                            <a href="#orders" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <div class="">
                                    <span>Orders</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </a>
                            <ul class="collapse submenu list-unstyled animated fadeInUp" id="orders" data-parent="#topAccordion">
                                <li class="">
                                    <a href="{{ ADMIN_URL.'orders/new'}}">New</a>
                                </li>
                                <li class="">
                                    <a href="{{ ADMIN_URL.'orders/in-process'}}">In Progress</a>
                                </li>
                                <li class="">
                                    <a href="{{ ADMIN_URL.'orders/remaining'}}">Remaining Hours</a>
                                </li>
                                <li class="">
                                    <a href="{{ ADMIN_URL.'orders/ready'}}">Completed</a>
                                </li>
                                <li class="">
                                    <a href="{{ ADMIN_URL.'orders/paid'}}">Paid</a>
                                </li>
                                <li class="">
                                    <a href="{{ ADMIN_URL.'orders/canceled'}}">Canceled</a>
                                </li>
                                <li class="">
                                    <a href="{{ ADMIN_URL.'orders/sewout-in-process'}}">Sewout in process</a>
                                </li>
                                @if($usertype == 'Admin')
                                <li class="">
                                    <a href="{{ ADMIN_URL.'payments'}}">Payments</a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @elseif($usertype != 'Support')
                        <li class="menu">
                            <a href="{{action('Admin\OrdersController@getIndex')}}">
                                <div class="">
                                    <span>Orders</span>
                                </div>
                            </a>
                        </li>
                        @endif

                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu single-menu">
                            <a href="#orders" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <div class="">
                                    <span>Quotes</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </a>
                            <ul class="collapse submenu list-unstyled animated fadeInUp" id="orders" data-parent="#topAccordion">
                                <li class="">
                                    <a href="{{ADMIN_URL.'quotations/new'}}"> New </a>
                                </li>
                                <li class="">
                                    <a href="{{ADMIN_URL.'quotations/in-progress'}}">In Progress</a>
                                </li>
                                <li class="">
                                    <a href="{{ADMIN_URL.'quotations/canceled'}}">Canceled</a>
                                </li>
                                <li class="">
                                    <a href="{{ADMIN_URL.'quotations/accepted'}}">Accepted as New Order</a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu single-menu">
                            <a href="#orders" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <div class="">
                                    <span>Settings</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </a>
                            <ul class="collapse submenu list-unstyled animated fadeInUp" id="components" data-parent="#topAccordion" style="">
                                @if($usertype == 'Admin')
                                <li class="sub-sub-submenu-list">
                                    <a href="#image_setting" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"> Images setting
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> 
                                    </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="image_setting" data-parent="#components">
                                        <li class="">
                                            <a href="{{action('Admin\LoginImagesController@getIndex')}}"> Login Images</a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\BannersController@getIndex')}}"> Landing Page Images </a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\ArtVectorsController@getIndex')}}">Embroidery & Vectors</a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\MessagesController@getIndex')}}">Client dashboard</a>
                                        </li>
                                    </ul>
                                </li>
                                @endif
                                <li class="">
                                    <a href="{{action('Admin\PromocodesController@getIndex')}}"> Promocodes</a>
                                </li>
                                <li class="">
                                    <a href="{{action('Admin\PriceController@getIndex')}}">Price setting</a>
                                </li>
                                <li class="sub-sub-submenu-list">
                                    <a href="#forms" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                        Form Details
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="forms" data-parent="#components">
                                        <li class="">
                                            <a href="{{action('Admin\OrderApplicationsController@getIndex')}}"> Application </a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\OrderTurnaroundController@getIndex')}}"> Turnaround </a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\OrderStitchController@getIndex')}}"> Stich File </a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\OrderThreadController@getIndex')}}"> Thread </a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\OrderFabricController@getIndex')}}"> Fabric </a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\OrderImportantNotesController@getIndex')}}"> Important Notes </a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\OrderFormatController@getIndex')}}"> Format </a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\OrderUpdatesController@getIndex')}}"> Order Updates </a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\OrderNotificationsController@getIndex')}}"> Order Notifications </a>
                                        </li>
                                    </ul>
                                </li>
                                @if($usertype == 'Admin')
                                <li class="">
                                    <a href="{{action('Admin\CMSPagesController@getIndex')}}">Pages </a>
                                </li>
                                <li class="">
                                    <a href="{{action('Admin\SiteSettingsController@getIndex')}}" >Site setting <br/>(api, sewout, notification)</a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu">
                            <a href="#">
                                <div class="">
                                    <span>Designs</span>
                                </div>
                            </a>
                        </li>
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu">
                            <a href="{{action('Admin\ContactUsController@getIndex')}}">
                                <div class="">
                                    <span>ContactUs</span>
                                </div>
                            </a>
                        </li>
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu">
                            <a href="#">
                                <div class="">
                                    <span>Report</span>
                                </div>
                            </a>
                        </li>
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Support')
                        <li class="menu single-menu">
                            <a href="#orders" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <div class="">
                                    <span>Users</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </a>
                            <ul class="collapse submenu list-unstyled animated fadeInUp" id="users" data-parent="#topAccordion">
                                @if($usertype == 'Admin')
                                <li class="">
                                    <a href="{{action('Admin\AdminUserController@getIndex')}}">Admin Users</a>
                                </li>
                                @endif
                                <li class="">
                                    <a href="{{action('Admin\CustomersController@getIndex')}}" >Customers </a>
                                </li>
                                <li class="">
                                    <a href="{{action('Admin\RequestIpsController@getIndex')}}"> Access Requests</a>
                                </li>
                                @if($usertype == 'Admin')
                                <li class="sub-sub-submenu-list">
                                    <a href="#page" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"> Login Logs <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> </a>
                                    <ul class="collapse list-unstyled sub-submenu animated fadeInUp" id="page" data-parent="#users">
                                        <li class="">
                                            <a href="{{action('Admin\AdminLoginLogsController@getIndex')}}">Admin Login Logs</a>
                                        </li>
                                        <li class="">
                                            <a href="{{action('Admin\CustomerLoginLogsController@getIndex')}}">Customer Login Logs</a>
                                        </li>
                                    </ul>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif
                        @if($usertype == 'Admin' || $usertype == 'Designer')
<!--                        <li class="">
                            <a href="{{action('Admin\NotificationsController@getIndex')}}"> Notifications</a>
                        </li>-->
                        @endif
                        @if($usertype == 'Admin')
<!--                        <li class="">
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
            <input type="text" class="form-control" name="search_order_id" placeholder="Order/Customer Id" id="search_order_id" />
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
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" id="messageDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-message-circle"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    <span class="badge badge-default number-of-chat hide" style="background: #d64635">0</span>
                </a>
                <div class="dropdown-menu position-absolute animated fadeInUp " aria-labelledby="notificationDropdown">
                    {{-- <div id="notificationPopup" class="notification-content"> --}}
                    <div class="notification-scroll dropdown-menu-list notification_list">
                        <div class="card-header mark-header d-flex align-items-center">
                            <h5 class="card-title mr-auto">Chat Notification</h5>
                            <a href="{{SITE_URL}}chat-notifications" class="mark-all btn btn-light chat-mark-all" id="mark-all-admin-chat">Mark all as read</a>
                        </div>
                        <div class="card notification-box">
                            <ul class="media-list notification-box chat-boxs">

                            </ul>
                        </div>
                        {{-- </div> --}}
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

                    <a class="notification_view_all btn btn-primary pt-2 pb-2" href="{{ ADMIN_URL }}chat-notifications" style=""><span class="bold">View all</span></a>
                </div>
            </li>
            @endif
            @if(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Designer')
            <li class="nav-item dropdown notification-dropdown" id="header_notification_bar">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" id="notificationDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                            <ul class="media-list notification-boxs">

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

                    <a class="notification_view_all btn btn-primary pt-2 pb-2" href="{{ ADMIN_URL }}notifications" style=""><span class="bold">View all</span></a>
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
        <!-- END HEADER -->
        <!-- BEGIN CONTAINER -->
        <div class="main-container" id="container">

            <div class="overlay"></div>
            <div class="search-overlay"></div>
            <div id="content" class="main-content">
               
                <div class="flex-center position-ref full-height">
                    <div class="code">
                        404
                    </div>
                
                    <div class="message" style="padding: 10px;">
                        NOT FOUND
                    </div>
                </div>
            </div>
        </div>
        <!-- END GLOBAL MANDATORY SCRIPTS -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 100;
                height: 100vh;
                margin: 0;
            }
        
            .full-height {
                height: 100vh;
            }
        
            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }
        
            .position-ref {
                position: relative;
            }
        
            .code {
                border-right: 2px solid;
                font-size: 26px;
                padding: 0 15px 0 15px;
                text-align: center;
            }
        
            .message {
                font-size: 18px;
                text-align: center;
            }
        </style>

        <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
        <script>
var ADMIN_URL = "<?php echo ADMIN_URL; ?>";
var WWW_ROOT = "<?php echo str_replace('\\', '/', WWW_ROOT); ?>";
var ADMIN_PATH = "<?php echo ADMIN_PATH; ?>";
var SITE_URL = "<?php echo SITE_URL; ?>";
var DEFAULT_IMG_SERVER = "<?php echo DEFAULT_IMG_SERVER; ?>";
//var WWW_ROOT = "<?php echo WWW_ROOT; ?>";
var ASSET_URL = "<?php echo ASSET_URL; ?>";
var TEMP_FILES_PATH = '{{TEMP_FILES_PATH}}'
var USER_PROFILE_IMAGE_PATH = "{{ USER_PROFILE_IMAGE_PATH }}";
var USER_PROFILE_THUMB_IMAGE_PATH = "{{ USER_PROFILE_THUMB_IMAGE_PATH }}";
var TOKEN = '<?php echo csrf_token() ?>';
$(document).ready(function () {
    Metronic.init();
    App.init();
});
$(window).on('load', function () {
    $('#loading').addClass('hide');
});

toastr.options = {
    "closeButton": true,
    "debug": false,
    "positionClass": "toast-top-right",
    "onclick": null,
    "showDuration": "1000",
    "hideDuration": "1000",
    "timeOut": "5000",
    "extendedTimeOut": "1000",
    "showEasing": "swing",
    "hideEasing": "linear",
    "showMethod": "fadeIn",
    "hideMethod": "fadeOut"
}
        </script> 
        <script src="{{ADMIN_ASSET_URL}}plugins/bootstrap-select/bootstrap-select.min.js"></script>

        <script type="text/javascript">
            var sec = '<?php echo $timedetail['diff']; ?>';
            var r1 = '<?php echo $timedetail['resume']; ?>';
            var timer = new easytimer.Timer();
            if(sec > 0) {
                if(r1 > 0) {
                    timer.start({startValues: {seconds: parseInt(sec)}});
                    $('#time').html(timer.getTimeValues().toString()); 
                    timer.pause();
                    $("#timer_start_btn").addClass('hide');
                    $("#timer_pause_btn").addClass('hide');
                    $("#timer_stop_btn").removeClass('hide');
                    $("#timer_resume_btn").removeClass('hide');
                } else {
                    timer.start({startValues: {seconds: parseInt(sec)}});
                    $('#time').html(timer.getTimeValues().toString()); 
                    timer.addEventListener('secondsUpdated', function (e) {
                        $('#time').html(timer.getTimeValues().toString()); // update every second
                    });
                    $("#timer_start_btn").text('Start');
                    $("#timer_pause_btn").removeClass('hide');
                    $("#timer_start_btn").addClass('hide');
                    $("#timer_stop_btn").removeClass('hide');
                    $("#timer_resume_btn").addClass('hide');
                }
            }
        </script>
        <script src="{{ ADMIN_ASSET_URL }}plugins/lightbox/photoswipe.min.js"></script>
        <script src="{{ ADMIN_ASSET_URL }}plugins/lightbox/photoswipe-ui-default.min.js"></script>
        <script src="{{ ADMIN_ASSET_URL }}plugins/lightbox/custom-photswipe.js"></script>
    <script src="{{ADMIN_ASSET_URL}}plugins/bootstrap-select/bootstrap-select.min.js"></script>
    <script src="{{ADMIN_ASSET_URL}}assets/js/time_tracking.js"></script>
        <!--@yield('custom-js')-->
        <!-- END JAVASCRIPTS -->


    </body>
    <!-- END BODY -->
</html>

