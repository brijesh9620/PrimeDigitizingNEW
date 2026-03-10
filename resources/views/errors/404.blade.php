<!DOCTYPE HTML>
<html>

    <head>
        <meta charset="UTF-8">
        <title>Prime Digitizing{{ (isset($meta_title) && $meta_title != '') ? " | ".$meta_title : ''}}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="description" content="{{ (isset($meta_description) && $meta_description != '') ? $meta_description : '' }}" />
        <meta name="keywords" content="{{ (isset($meta_keywords) && $meta_keywords != '') ? $meta_keywords : '' }}">
        <meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
        <link rel="icon" type="image/png" href="{{FRONT_ASSET_URL}}images/favicon_prime@2x.png" />
        @if(Session::has('download.in.the.next.request'))
        <meta http-equiv="refresh" content="0;url={{ Session::get('download.in.the.next.request') }}">
        @endif
        <!-- google fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;0,800;1,300;1,400;1,600;1,700;1,800&display=swap" rel="stylesheet">
        <!--<link href="https://fonts.googleapis.com/css?family=Barlow+Condensed:300,400,500,600,700,800|Barlow+Semi+Condensed:300,400,500,600,700,800|Noto+Serif:400,400i|Cookie&display=swap" rel="stylesheet">-->
        <link href="{{FRONT_ASSET_URL}}css/font-awesome.min.css{{ CSS_VERSION }}" rel="stylesheet" />
        <!-- common style sheet -->
        <link href="{{FRONT_ASSET_URL}}css/owl.carousel.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/icons/icomoon/styles.css" rel="stylesheet" type="text/css">
        <!-- Jquery.scrollbar CSS -->
        <link href="{{FRONT_ASSET_URL}}css/jquery.scrollbar.css{{ CSS_VERSION }}" rel="stylesheet" />

        <link href="{{FRONT_ASSET_URL}}css/style.css{{ CSS_VERSION }}" rel="stylesheet" />
        <link href="{{FRONT_ASSET_URL}}css/responsive.css{{ CSS_VERSION }}" rel="stylesheet" />
        <link href="{{FRONT_ASSET_URL}}css/developer.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/new-developer.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/new-front-style.css{{ CSS_VERSION }}" rel="stylesheet" />
        @yield('css')
        <script>
            var SITE_URL = '{{ SITE_URL }}';
        </script>
        <!-- jquery library -->
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/jquery-1.9.1.min.js{{ JS_VERSION }}"></script>   
        <!-- slick -->
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/slick.min.js{{ JS_VERSION }}"></script>
        <link href="{{FRONT_ASSET_URL}}css/slick.css{{ CSS_VERSION }}" rel="stylesheet" />
        <!-- fancybox -->
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/jquery.fancybox.min.js{{ JS_VERSION }}"></script>
        <link href="{{FRONT_ASSET_URL}}css/jquery.fancybox.css{{ CSS_VERSION }}" rel="stylesheet" />
        <!-- animation -->
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/wow.min.js{{ JS_VERSION }}"></script>
        {{--  <link href="{{FRONT_ASSET_URL}}css/animate.css{{ CSS_VERSION }}" rel="stylesheet" />  --}}

        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/owl.carousel.js"></script>

        <!-- common scripts -->
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/general-scripts.js{{ JS_VERSION }}"></script>
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/new-general-scripts.js{{ JS_VERSION }}"></script>
        <link href="{{FRONT_ASSET_URL}}css/custom.css{{ CSS_VERSION }}" rel="stylesheet" />
        <script type="text/javascript" src="{{ FRONT_ASSET_URL }}js/custom_validation.js{{ JS_VERSION }}"></script>
        <script type="text/javascript" src="{{ FRONT_ASSET_URL }}js/new_custom_validation.js"></script>
        <!-- Jquery.scrollbar scripts -->
        <script type="text/javascript" src="{{ FRONT_ASSET_URL }}js/jquery.scrollbar.js{{ JS_VERSION }}"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment_locales.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment-timezone-with-data.min.js"></script>
        <!--    Google Tracking Tag: UA-164656359-1-->
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-164656359-1">
        </script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', 'UA-164656359-1');
        </script>
        <script>
            jQuery(document).ready(function () {
                jQuery('.scrollbar-inner').scrollbar();
            });
        </script>
        @yield('js')

    </head>

    <body class="loaded">

        <div id="loader-wrapper">
            <div class="loader-section section-left"></div>
            <div class="loader-section section-right"></div>
        </div>

        <div id="wrapper" class="{{ isset($is_homepage) && $is_homepage ? '' : 'innner-page'}}">
            <!-- Header Section -->
<header class="front-header">
    <div class="container">
        <div class="header-inner">

            <a href="{{ SITE_URL }}" class="theme-logo mr-auto"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>

<!--            <button id="notificationlink" class="mobile-notification-box" type="button">
                <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.6666 13.1666H17.3333V14.8333H0.666626V13.1666H2.33329V7.33329C2.33329 5.56518 3.03567 3.86949 4.28591 2.61925C5.53616 1.36901 7.23185 0.666626 8.99996 0.666626C10.7681 0.666626 12.4638 1.36901 13.714 2.61925C14.9642 3.86949 15.6666 5.56518 15.6666 7.33329V13.1666ZM14 13.1666V7.33329C14 6.00721 13.4732 4.73544 12.5355 3.79776C11.5978 2.86008 10.326 2.33329 8.99996 2.33329C7.67388 2.33329 6.40211 2.86008 5.46443 3.79776C4.52674 4.73544 3.99996 6.00721 3.99996 7.33329V13.1666H14ZM6.49996 16.5H11.5V18.1666H6.49996V16.5Z" fill="#1986E5"/>
                </svg>
                <span class="noti-alert" style="display:none"></span>
            </button>-->
            <button class="toggle-menu menu-toggle-line p-0" type="button" data-toggle="collapse" data-target="#navbar-mobile">
                <span></span><span></span><span></span>
            </button>


            <!-- Main Navbar -->
            <div class="main-navigation">
                    <ul class="nav-left">
                        @if(auth()->guard('web')->check())
                        <li class="nav-item"><a href="{{SITE_URL.'dashboard'}}" class="nav-link">Dashboard</a></li>
                        <li class="nav-item"><a href="{{ SITE_URL }}orders" class="nav-link">My Order</a></li>
                        @endif
                        <li class="nav-item dropdown company"> 
                            <a href="#" class="dropdown-toggle nav-link" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Company
                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                </svg>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <ul class="clearfix d-flex flex-column">
                                    <li><a class="dropdown-item" href="{{SITE_URL}}about-us">About Us</a></li>
                                    <li><a class="dropdown-item" href="{{SITE_URL}}our-work">Our Work</a></li>
                                    <li><a class="dropdown-item" href="{{SITE_URL}}pricing">Pricing</a></li>
                                    <li><a class="dropdown-item" href="{{SITE_URL}}contact-us">Contact Us</a></li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item"><a href="{{SITE_URL}}stock-designs" class="nav-link">Stock Designs</a></li>
                        <li class="nav-item dropdown place-order">
                            <a href="#" class="dropdown-toggle nav-link" type="button" id="dropdownquote" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Place order
                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                </svg>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownquote">
                                <ul class="clearfix d-flex flex-column">
                                    <li><a class="btn dropdown-item first" href="{{ SITE_URL.'place-order' }}">Embroidery digitizing</a></li>
                                    <li><a class="btn dropdown-item" href="{{ SITE_URL.'vector-art-place-order' }}">Vector art</a></li>
                                </ul>
                            </div>
                        </li>
                        @if(!auth()->guard('web')->check())
                        <li class="nav-item login-link">
                            <a href="{{ SITE_URL }}login" class="nav-link">Sign In</a>
                        </li> 
                        @else
                        <li class="nav-item notification-box">
                            <a href="#" class="nav-link" id="notificationlink">
                                <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.6666 13.1666H17.3333V14.8333H0.666626V13.1666H2.33329V7.33329C2.33329 5.56518 3.03567 3.86949 4.28591 2.61925C5.53616 1.36901 7.23185 0.666626 8.99996 0.666626C10.7681 0.666626 12.4638 1.36901 13.714 2.61925C14.9642 3.86949 15.6666 5.56518 15.6666 7.33329V13.1666ZM14 13.1666V7.33329C14 6.00721 13.4732 4.73544 12.5355 3.79776C11.5978 2.86008 10.326 2.33329 8.99996 2.33329C7.67388 2.33329 6.40211 2.86008 5.46443 3.79776C4.52674 4.73544 3.99996 6.00721 3.99996 7.33329V13.1666H14ZM6.49996 16.5H11.5V18.1666H6.49996V16.5Z" fill="#1986E5"/>
                                </svg>
                                <span class="noti-alert" style="display:none"></span>
                            </a>
                        </li>
                        <li class="nav-item dropdown account">
                            <a href="#" class="dropdown-toggle nav-link" type="button" id="dropdownMenuAccount" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ auth()->guard('web')->user()->v_firstname .' '.auth()->guard('web')->user()->v_lastname }}
                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                </svg>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuAccount">
                                <ul class="clearfix d-flex flex-column">
                                    <li><a class="dropdown-item" href="{{ SITE_URL }}my-account">My Account</a></li>
                                    <li><a class="dropdown-item" href="{{ SITE_URL }}logout">Logout</a></li>
                                </ul>
                            </div>
                            <!--                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item" href="{{ SITE_URL }}my-account">My Account</a>
                                                    <a class="dropdown-item" href="{{ SITE_URL }}logout">Logout</a>
                                                </div>-->
                        </li>
                        @endif
                        <li class="nav-item orderBtn">
                            <a href="{{SITE_URL.'add-to-cart'}}" class="nav-link pr-0">
                                <svg class="align-middle" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.33317 13.3332V3.33317H1.6665V1.6665H4.1665C4.38752 1.6665 4.59948 1.7543 4.75576 1.91058C4.91204 2.06686 4.99984 2.27882 4.99984 2.49984V12.4998H15.3648L17.0315 5.83317H6.6665V4.1665H18.0998C18.2265 4.16651 18.3515 4.19539 18.4653 4.25095C18.5792 4.30651 18.6789 4.3873 18.7568 4.48716C18.8347 4.58702 18.8889 4.70334 18.9151 4.82726C18.9413 4.95119 18.939 5.07946 18.9082 5.20234L16.8248 13.5357C16.7797 13.7159 16.6756 13.8758 16.5292 13.9901C16.3827 14.1044 16.2023 14.1665 16.0165 14.1665H4.1665C3.94549 14.1665 3.73353 14.0787 3.57725 13.9224C3.42097 13.7661 3.33317 13.5542 3.33317 13.3332ZM4.99984 19.1665C4.55781 19.1665 4.13389 18.9909 3.82133 18.6783C3.50877 18.3658 3.33317 17.9419 3.33317 17.4998C3.33317 17.0578 3.50877 16.6339 3.82133 16.3213C4.13389 16.0088 4.55781 15.8332 4.99984 15.8332C5.44186 15.8332 5.86579 16.0088 6.17835 16.3213C6.49091 16.6339 6.6665 17.0578 6.6665 17.4998C6.6665 17.9419 6.49091 18.3658 6.17835 18.6783C5.86579 18.9909 5.44186 19.1665 4.99984 19.1665ZM14.9998 19.1665C14.5578 19.1665 14.1339 18.9909 13.8213 18.6783C13.5088 18.3658 13.3332 17.9419 13.3332 17.4998C13.3332 17.0578 13.5088 16.6339 13.8213 16.3213C14.1339 16.0088 14.5578 15.8332 14.9998 15.8332C15.4419 15.8332 15.8658 16.0088 16.1783 16.3213C16.4909 16.6339 16.6665 17.0578 16.6665 17.4998C16.6665 17.9419 16.4909 18.3658 16.1783 18.6783C15.8658 18.9909 15.4419 19.1665 14.9998 19.1665Z" fill="black"/>
                                </svg><span class="counter-num"><?php
                                    if (auth()->guard('web')->check()) {
                                        echo getCartCount(auth()->guard('web')->user()->id);
                                    } elseif (Session::has('user_cart_data')) {
                                        $session_data = Session::get('user_cart_data');
                                        echo $desginCount = count($session_data);
                                    }
                                    ?></span>
                            </a>
                        </li>
                    </ul>
                    {{-- <ul class="nav-right">
                    </ul> --}}
            </div>
            <!-- End Main Navbar -->

            <div id="notificationPopup" class="notification-content" style="display:none">
                <div class="card notification-box">
                    <div class="card-header mark-header d-flex align-items-center">
                        <h5 class="card-title mr-auto">Notification</h5>
                        <a href="{{SITE_URL}}notifications" class="mark-all btn btn-light" id="mark-all">Mark all as read</a>
                    </div>
                    <ul class="media-list notification-boxs">
                    </ul>
                </div>
            </div>

            <!--  <li><a href="{{ SITE_URL }}embroidery-digitizing">Embroidery</a></li>
             <li><a href="{{ SITE_URL }}vector">Vector</a></li>
        
             {{--  <li><a href="{{ SITE_URL }}art-samples">Samples</a></li>  --}}
             {{-- <li><a href="#">Testimonials</a></li> --}}
             {{-- @if(auth()->guard('web')->check()) --}}
             {{-- @endif --}} -->


            <!--  <ul class="nav navbar-nav">
        
                     @if(!auth()->guard('web')->check())
                     <li class="dropdown dropdown-user">                         
                         <a href="javascript:;" class="dropdown-toggle login-btn" data-toggle="dropdown" data-hover="dropdown" data-close-others="false" style="padding: 10px 20px;">Login<i class="fa fa-angle-down" style="font-size: 14px; font-weight: 700;"></i>&nbsp; 
                         </a>
                         <ul class="dropdown-menu dropdown-menu-default">
                             <li>
                                 <div class="form-header">
                                     <h4>Login</h4>
                                     <p>Login here if you have an account</p>
                                 </div>
                                 <form action="{{ SITE_URL }}login" method="post" name="loginFrm" id="loginFrm">
                                     <div class="form-row">
                                         <input name="v_email" type="text" value="" placeholder="Email" class="required" >
                                     </div>
                                     <div class="form-row">
                                         <input name="password" type="password" value="" placeholder="Password" class="required" >
                                     </div>
                                     <div class="form-row">
                                         <input name="" type="submit" value="Login">
                                     </div>
                                     <div class="lost-password-link">
                                         <a href="javascript:void(0);" class="forgot-pass-link">Forgot password</a>
                                     </div>
                                 </form>
                             </li>
                         </ul>
                     </li> 
                     <li class="dropdown dropdown-user">
                         <a href="{{ SITE_URL }}login" class="login-btn">Login/Register</a>
                     </li>
                     @endif
        
                     @if(auth()->guard('web')->check())
                     <li class="dropdown dropdown-user dropdown-notification" id="header_notification_bar">
                         <a href="#" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true" style="position: relative;">
                             <i class="fa fa-bell" style="font-size: 16px; color: rgba(37,56,126,1);"></i>
                             <span class="badge badge-default number-of-notification hide">0</span>
                         </a>
        
                         <ul class="dropdown-menu dropdown-menu-default">
                             <li>
                                 <ul class="dropdown-menu-list scroller" data-handle-color="#637283">
                                     <li class="no-notification" style="">No notification found.</li>
                                 </ul>
                             </li>
                             <li class="external" style="padding: 0;">
                                 <a href="{{ SITE_URL }}notifications"><span class="bold">View all</span></a>
                             </li>
                         </ul>
                     </li>
        
                     <li class="dropdown dropdown-user">
                         <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                             <span class="username username-hide-mobile" id="name">Hi, {{ auth()->guard('web')->user()->v_firstname }}</span>
                             <i class="fa fa-angle-down"></i>
                         </a>
                         <ul class="dropdown-menu dropdown-menu-default">
                             <li>
                                 <a href="{{ SITE_URL }}my-account"><i class="fa fa-user"></i> My Account </a>
                             </li>
                             <li class="divider"> </li>
                             <li>
                                 <a href="{{ SITE_URL }}orders"><i class="fa fa-first-order"></i> My Orders </a>
                             </li>
                             <li class="divider"> </li>
                             <li>
                                 <a href="{{ SITE_URL }}quotations"><i class="fa fa-first-order"></i> Embroidery Quotations </a>
                             </li>
                             <li class="divider"> </li>
                                                        <li>
                                                             <a href="{{ SITE_URL }}vector-art-orders"><i class="fa fa-first-order"></i> My Vector Art Orders </a>
                                                         </li>
                             <li class="divider"> </li>
                             <li>
                                 <a href="{{ SITE_URL }}vector-art-quotations"><i class="fa fa-first-order"></i> Vector Art Quotations </a>
                             </li>
                             <li class="divider"> </li>
                             <li>
                                 <a href="{{ SITE_URL }}logout"><i class="fa fa-key"></i> Logout </a>
                             </li>
                         </ul>
                     </li>                       
                     @endif
                 </ul> -->

    <!-- <div class="btn-mobile-nav"> <span></span></div> --->
        </div>
    </div>
</header>
<!-- End Header Section -->

<div class="flex-center position-ref full-height">
    <div class="code">
        404
    </div>

    <div class="message" style="padding: 10px;">
        NOT FOUND
    </div>
</div>

<!-- mobile nav part -->
<!-- <div class="mobile-nav-block">
    <div class="btn-mobile-nav active"> <span></span></div>
    <ul>
        <li><a href="{{ SITE_URL }}place-order">Place Order - Embroidery </a></li>
        <li><a href="{{ SITE_URL }}vector-art-place-order">Place Order - Vector Art </a></li>
        <li><a href="{{ SITE_URL }}about-us">About Us</a></li>
        <li><a href="{{ SITE_URL }}embroidery-digitizing">Embroidery</a></li>
        <li><a href="{{ SITE_URL }}vector">Vector</a></li>
        {{--  <li><a href="{{ SITE_URL }}art-samples">Samples</a></li>  --}}
        {{-- <li><a href="#">Testimonials</a></li> --}}
        {{-- @if(auth()->guard('web')->check()) --}}
        <li><a href="{{ SITE_URL }}pricing">Pricing</a></li>
        {{-- @endif --}}
        <li><a href="{{ SITE_URL }}contact-us">Contact</a></li>

    </ul>
</div> -->

<!-- Quote Form -->

<!-- End Quote Form -->
@if(!auth()->guard('web')->check())
@include('partials.get_quote_bottom')
<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-12 offset-sm-1 col-sm-10">
                <div class="row">
                    <div class="col-12 col-sm-12 col-lg-5 column1">
                        <div class="footer-logo"><img src="{{FRONT_ASSET_URL}}images/footer-logo.png" alt="" /></div>
                        <p>2020 © All rights reserved</p>
                    </div>
                    <div class="col-12 col-sm-5 col-lg-3 column2">
                        <div class="menu-list">
                            <h5>Company</h5>
                            <ul class="footer-menu">
                                <li><a href="{{ SITE_URL }}our-work">Our work</a></li>
                                <li><a href="{{ SITE_URL }}pricing">Price</a></li>
                                <li><a href="{{ SITE_URL }}faqs">FAQs</a></li>
                                <li><a href="{{ SITE_URL }}terms-and-conditions">Terms and conditions</a></li>
                                <li><a href="{{ SITE_URL }}privacy-policy">Privacy policy</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-sm-7 col-lg-4 column3">
                        <div class="menu-list contact-info">
                            <ul class="footer-menu">
                                @if($siteSettings->v_linkedin_link !== null)
                                <li><a href="{{ $siteSettings->v_linkedin_link }}" target="blank">Linkedin</a></li>
                                @endif
                                @if($siteSettings->v_twitter_link !== null)
                                <li><a href="{{ $siteSettings->v_twitter_link }}" target="blank">Twitter</a></li>
                                @endif
                                @if($siteSettings->v_instagram_link !== null)
                                <li><a href="{{ $siteSettings->v_instagram_link }}" target="blank"><img src="{{FRONT_ASSET_URL}}images/front/instagram.png" alt="instagram" title="Instagram" /></a></li>
                                @endif
                                @if($siteSettings->v_facebook_link !== null)
                                <li><a href="{{ $siteSettings->v_facebook_link }}" target="blank"><img src="{{FRONT_ASSET_URL}}images/front/facebook.png" alt="facebook" title="Facebook" /></a></li>
                                @endif
                                @if($siteSettings->v_youtube_link !== null)
                                <li><a href="{{ $siteSettings->v_youtube_link }}" target="blank">Youtube</a></li>
                                @endif
                            </ul>
                            <ul class="footer-menu contact-me">
                                <li><a class="address">{{ $siteSettings->v_address }}</a></li>
                                <li><a href="tel:{{ $siteSettings->v_phone }}">{{ $siteSettings->v_phone }}</a></li>
                                <li><a href="mailto:{{ $siteSettings->v_email }}">{{ $siteSettings->v_email }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
@else
<footer style="padding: 20px 0 20px 0 !important;">{{ $siteSettings->v_copyright_text }}</footer>
@endif
<!-- End Footer -->
</div> <!-- #wrapper -->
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
<script type="application/javascript">

    document.onkeydown = function (e) {
    if (event.keyCode == 123) {
    return false;
    }
    if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
    return false;
    }
    if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
    return false;
    }
    if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
    return false;
    }
    if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
    return false;
    }
    }
    var message_cus = "This function is not allowed here.";

    function clickIE4() {
    if (event.button == 2) {
    alert(message_cus);
    return false;
    }
    }
    function clickNS4(e) {
    if (document.layers || document.getElementById && !document.all) {
    if (e.which == 2 || e.which == 3) {
    alert(message_cus);
    return false;
    }
    }
    }
    if (document.layers) {
    document.captureEvents(Event.MOUSEDOWN);
    document.onmousedown = clickNS4;
    }
    else if (document.all && !document.getElementById) {
    document.onmousedown = clickIE4;
    }
    document.oncontextmenu = new Function("alert(message_cus);return false;")

    //End prevent code

    //Start submit form
    function giveNotation(textToShow) {
    if (textToShow == null || textToShow == "undefined")
    textToShow = 'Plese select one record to continue !!';

    var bvm = 0;
    for (var i = 0; i < document.delete_form.elements.length; i++) {
    var e = document.delete_form.elements[i];
    if ((e.name != 'allbox') && (e.name != 'is_active') && (e.type == 'checkbox') && e.checked)
    bvm++;
    }
    if (bvm == 0) {
    alert(textToShow);
    return false;
    }
    }
    //End submit form

    $(document).ready(function (e) {
    @if(auth()->guard('web')->check())
    getNotification();
    @endif

    $('#mark-all').click(function (e) {
            e.preventDefault();
            $.ajax({
                type: "post",
                url: "notifications/mark-all",
                success: function (response) {
                    if (check == '1') {
                        getNotification();
                    }
                }
            });
        });
    });

    function getNotification($no) {
        $.post(SITE_URL + 'header-notifications', {LatestId: notificationLatestId}, function (result) {
            if (result.notifications !== undefined) {
                var orderPage = $("#order_page").val();
                var html = '';
                $.each(result.notifications, function (index, val) {
                    if (orderPage != undefined && orderPage == 1) {
                        if (val.order_comment == 1) {
                            $('#' + val.order_id + ' .btn-action .chatButton .chat-noti-alert').removeClass('hide');
                        }
                    }
                    html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
                            // '<div class="mr-3">' +
                            // '<a href="" class="order_notification" data-id="' + val.id + '" data-href="' + val.url + '">' +
                            // (val.read == '0' ? '<span class="badge bg-danger"></span>' : '') +
                            // val.order_id +
                            // '</div>' +
                            '<a href="' + SITE_URL + 'order/' + val.id + '"><div class="media-body">' + (val.read == '0' ? '<span class="noti-alert"></span>' : '') +       
                            '<div class="notiMSG">' + val.message + '</div>' +
                            '<div class="text-muted">' + val.time + '</div>' +
                            '</div>' +
                            '</a>' +
                            '</li>';
                });
                if (html != '') {
//                            $('.notification-boxs li.no-notification').addClass('hide');
                    $('.notification-boxs').prepend(html);
                }

                if (result.unreadCount !== undefined && result.unreadCount > 0) {
                    $('.number-of-notification').removeClass('hide').text(result.unreadCount);
                } else {
                    $('.number-of-notification').addClass('hide');
                }

                if (result.latestId != '') {
                    notificationLatestId = result.latestId;
                }
                setTimeout(function () {
                    getNotification(2);
                }, 10000)
            }

            if (result.read_notification == 'true') {
                $('.noti-alert').show();
                $('.mark-all').removeClass('disabled');
            } else {
                $('.noti-alert').hide();
                $('.mark-all').addClass('disabled');
            }
        });
    }

    //Start check extension
    function check_extension(input_val) {
    if ($('#' + input_val).val() != '') {
    var photo_ext = $('#' + input_val).val().split('.').pop().toLowerCase();   //Get value using jquery.
    var photo_size = ($('#' + input_val)[0].files[0].size / 1024);
    var tt = photo_size / 1024;
    if (($.inArray(photo_ext, ['gif', 'png', 'jpg', 'jpeg']) == -1)) {
    alert('Invalid images !!');
    return false;
    }
    else {
    if (tt <= 2) {
    return true;
    }
    else {
    alert('Allowed only 2MB filesize !!');
    return false;
    }
    }
    }
    else {
    return true;
    }
    }
    //End

    function on_sub(frmname) {
    $('#loadingweb').show();
    document.getElementById(frmname).submit();
    }

    //Disabled Enter button
    function stopRKey(evt) {
    var evt = (evt) ? evt : ((event) ? event : null);
    var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
    if (((evt.keyCode == 13) && (node.type == "text")) && (node.name != "search")) { return false; }
    }
    document.onkeypress = stopRKey;
    //End
</script>
</body>

</html>


