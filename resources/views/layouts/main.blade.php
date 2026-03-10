<!DOCTYPE html>
<html lang="en">
    <head>
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-EKE8Y9DBKV"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', 'G-EKE8Y9DBKV');
        </script>
        <meta name="facebook-domain-verification" content="68lhtdbeuygfnif4djxnw30b2ykyi2" />
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>{{ (isset($meta_title) && $meta_title != '') ? $meta_title : ''}} | {{ SITE_NAME }}</title>
        <meta name="description" content="{{ (isset($meta_description) && $meta_description != '') ? $meta_description : '' }}" />
        <meta name="keywords" content="{{ (isset($meta_keywords) && $meta_keywords != '') ? $meta_keywords : '' }}">
        <link rel="icon" type="image/png" href="{{FRONT_ASSET_URL}}images/favicon_prime@2x.png" />
        @if(Session::has('download.in.the.next.request'))
        <meta http-equiv="refresh" content="0;url={{ Session::get('download.in.the.next.request') }}">
        @endif

        <!-- Global stylesheets -->
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;0,800;1,300;1,400;1,600;1,700;1,800&display=swap" rel="stylesheet"> 
        <link href="{{FRONT_ASSET_URL}}css/slick.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/icons/icomoon/styles.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/icons/fontawesome/styles.min.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/bootstrap_limitless.min.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/layout.min.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/components.min.css" rel="stylesheet" type="text/css">
        <!-- Jquery.scrollbar CSS -->
        <link href="{{FRONT_ASSET_URL}}css/jquery.scrollbar.css{{ CSS_VERSION }}" rel="stylesheet" />
        <link href="{{FRONT_ASSET_URL}}css/colors.min.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/developer.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/new-front-style.css{{ CSS_VERSION }}" rel="stylesheet" />
        <link href="{{FRONT_ASSET_URL}}css/new-developer.css" rel="stylesheet" type="text/css">
        <link href="{{ ASSET_URL }}plugins/bootstrap-datepicker/css/datepicker3.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <!-- /global stylesheets -->

        <!-- Core JS files -->
        <script src="{{FRONT_ASSET_URL}}js/jquery-1.9.1.min.js{{ JS_VERSION }}"></script>
        <script src="{{FRONT_ASSET_URL}}js/main/bootstrap.bundle.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/loaders/blockui.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/ripple.min.js"></script>
        <!-- /core JS files -->

        <!-- Theme JS files -->
        <script type="text/javascript" src="{{ ASSET_URL }}plugins/bootstrap-datepicker/js/bootstrap-datepicker.js{{JS_VERSION}}"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/visualization/d3/d3.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/visualization/d3/d3_tooltip.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/forms/styling/switchery.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/forms/selects/bootstrap_multiselect.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment_locales.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment-timezone-with-data.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/pickers/daterangepicker.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/forms/inputs/inputmask.js"></script>

        <script type="text/javascript" src="{{ ADMIN_ASSET_URL }}assets/js/metronic.js"></script>
        <script src="{{ ADMIN_ASSET_URL }}assets/js/datatable.js" type="text/javascript"></script>

        <script src="{{FRONT_ASSET_URL}}js/plugins/tables/datatables/datatables.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/tables/datatables/extensions/responsive.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/forms/selects/select2.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/forms/styling/uniform.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/notifications/sweet_alert.min.js{{ JS_VERSION }}"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/media/fancybox.min.js{{ JS_VERSION }}"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/notifications/jgrowl.min.js{{ JS_VERSION }}"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/notifications/noty.min.js{{ JS_VERSION }}"></script>
        <script src="{{FRONT_ASSET_URL}}js/app.js"></script>
        <script>
            var check_user = "<?php echo auth()->guard('web')->check(); ?>";
        </script>
        <!-- Jquery.scrollbar scripts -->
        <script type="text/javascript" src="{{ FRONT_ASSET_URL }}js/jquery.scrollbar.js{{ JS_VERSION }}"></script>
        <!--<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/plugins/uploaders/dropzone.min.js"></script>-->
        <script type="text/javascript" src="{{ FRONT_ASSET_URL }}js/new_custom_validation.js"></script>
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/new-general-scripts.js"></script>
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/slick.min.js"></script>
        <script>
            window.laravel_echo_port = '{{env("LARAVEL_ECHO_PORT")}}';
        </script>
       <!-- <script src="//{{ Request::getHost() }}:{{env('LARAVEL_ECHO_PORT')}}/socket.io/socket.io.js"></script>-->
        <!--<script src="//{{ Request::getHost() }}/socket.io/socket.io.js"></script>-->
        <!--<script src="{{ url('/js/laravel-echo-setup.js') }}" type="text/javascript"></script>-->
        <!-- <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/jquery.simple-scroll-follow.min.js"></script> -->
        <script>
            var SITE_URL = '{{ SITE_URL }}';
            var REC_PER_PAGE = '{{ REC_PER_PAGE }}';
            var REC_PER_PAGE_MY_ORDERS = '{{ REC_PER_PAGE_MY_ORDERS }}';
            var IMAGE_MAX_FILE_SIZE = '<?php echo IMAGE_MAX_FILE_SIZE; ?>';
            var ZIP_MAX_FILE_SIZE = '<?php echo ZIP_MAX_FILE_SIZE; ?>';
            var LOCK_TEXT = '<?php echo LOCK_TEXT; ?>';
            var UNLOCK_TEXT = '<?php echo UNLOCK_TEXT; ?>';
            var BEGINNER_LEVEL_ID  = '<?php echo BEGINNER_LEVEL_ID ; ?>';
        </script>
        <script>
            jQuery(document).ready(function () {
                jQuery('.scrollbar-inner').scrollbar();
            });
        </script>
        <!-- Facebook Pixel Code -->
        <script>
            !function (f, b, e, v, n, t, s)
            {
                if (f.fbq)
                    return;
                n = f.fbq = function () {
                    n.callMethod ?
                            n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq)
                    f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '158263279801024');
            fbq('track', 'PageView');
        </script>
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=158263279801024&ev=PageView&noscript=1"/></noscript>
    <!-- End Facebook Pixel Code -->
    <!-- Hotjar Tracking Code for https://primedigitizing.com/ -->
    <script>
        (function (h, o, t, j, a, r) {
            h.hj = h.hj || function () {
                (h.hj.q = h.hj.q || []).push(arguments)
            };
            h._hjSettings = {hjid: 2630346, hjsv: 6};
            a = o.getElementsByTagName('head')[0];
            r = o.createElement('script');
            r.async = 1;
            r.src = t + h._hjSettings.hjid + j + h._hjSettings.hjsv;
            a.appendChild(r);
        })(window, document, 'https://static.hotjar.com/c/hotjar-', '.js?sv=');
    </script>
</head>

<body>
    <?php
    $data = getCurrentControllerAction();
    $param = last(explode('/', url()->current()));
    $explode_data = explode("||", $data);
    $curr_controller = $explode_data[0];
    $curr_action = $explode_data[1];
    ?>
    <div class="navbar navbar-expand-lg fixed-top header-bg p-0">
        <div class="header-inner container">
            <!-- Header with logos -->
            <div class="navbar-header m-auto d-none d-lg-flex align-items-md-center">
                <div class="navbar-brand m-0 w-auto">
                    <a href="{{ SITE_URL }}" class="d-inline-block">
                        <img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime">
                    </a>
                </div>

                <div class="navbar-brand navbar-brand-xs">
                    <a href="{{ SITE_URL }}" class="d-inline-block">
                        <img src="{{ SITE_URL }}front/images/favicon.ico" alt="Prime">
                    </a>
                </div>
            </div>
            <!-- /header with logos -->

            <!-- Mobile controls -->
            <div class="d-flex align-content-center flex-1 d-lg-none">
                <div class="navbar-brand mr-auto my-auto p-0">
                    <a href="{{ SITE_URL }}" class="d-inline-block">
                        <img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="">
                    </a>
                </div>	

                <ul class="mobile-nav d-flex d-lg-none">
                    <li class="nav-item dropdown place-order">
                        <a href="#" class="dropdown-toggle nav-link" id="dropdownquote" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Place order
                            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/></svg>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropdownquote">
                            <ul class="clearfix d-flex flex-column">
                                <li><a class="btn dropdown-item first" href="{{ SITE_URL.'place-order' }}">Embroidery digitizing</a></li>
                                <li><a class="btn dropdown-item" href="{{ SITE_URL.'vector-art-place-order' }}">Vector art</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item orderBtn">
                        <?php
                        $desginCount = 0;
                        if (auth()->guard('web')->check()) {
                            $desginCount = getCartCount(auth()->guard('web')->user()->id);
                        } elseif (Session::has('user_cart_data')) {
                            $session_data = Session::get('user_cart_data');
                            $desginCount = count($session_data);
                        }
                        ?>
                        <a href="{{SITE_URL.'add-to-cart'}}" class="nav-link pr-0">
                            <div class="cart-inner {{($desginCount>0)?'active':''}}">
                                <svg class="align-middle d-inline-block" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3.33317 13.3332V3.33317H1.6665V1.6665H4.1665C4.38752 1.6665 4.59948 1.7543 4.75576 1.91058C4.91204 2.06686 4.99984 2.27882 4.99984 2.49984V12.4998H15.3648L17.0315 5.83317H6.6665V4.1665H18.0998C18.2265 4.16651 18.3515 4.19539 18.4653 4.25095C18.5792 4.30651 18.6789 4.3873 18.7568 4.48716C18.8347 4.58702 18.8889 4.70334 18.9151 4.82726C18.9413 4.95119 18.939 5.07946 18.9082 5.20234L16.8248 13.5357C16.7797 13.7159 16.6756 13.8758 16.5292 13.9901C16.3827 14.1044 16.2023 14.1665 16.0165 14.1665H4.1665C3.94549 14.1665 3.73353 14.0787 3.57725 13.9224C3.42097 13.7661 3.33317 13.5542 3.33317 13.3332ZM4.99984 19.1665C4.55781 19.1665 4.13389 18.9909 3.82133 18.6783C3.50877 18.3658 3.33317 17.9419 3.33317 17.4998C3.33317 17.0578 3.50877 16.6339 3.82133 16.3213C4.13389 16.0088 4.55781 15.8332 4.99984 15.8332C5.44186 15.8332 5.86579 16.0088 6.17835 16.3213C6.49091 16.6339 6.6665 17.0578 6.6665 17.4998C6.6665 17.9419 6.49091 18.3658 6.17835 18.6783C5.86579 18.9909 5.44186 19.1665 4.99984 19.1665ZM14.9998 19.1665C14.5578 19.1665 14.1339 18.9909 13.8213 18.6783C13.5088 18.3658 13.3332 17.9419 13.3332 17.4998C13.3332 17.0578 13.5088 16.6339 13.8213 16.3213C14.1339 16.0088 14.5578 15.8332 14.9998 15.8332C15.4419 15.8332 15.8658 16.0088 16.1783 16.3213C16.4909 16.6339 16.6665 17.0578 16.6665 17.4998C16.6665 17.9419 16.4909 18.3658 16.1783 18.6783C15.8658 18.9909 15.4419 19.1665 14.9998 19.1665Z" fill="black"/>
                                </svg><span class="align-middle counter-num">{{$desginCount}}</span>
                            </div>
                        </a>
                    </li>
                </ul>
                <button id="notificationlink" class="mobile-notification-box" type="button">
                    <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.6666 13.1666H17.3333V14.8333H0.666626V13.1666H2.33329V7.33329C2.33329 5.56518 3.03567 3.86949 4.28591 2.61925C5.53616 1.36901 7.23185 0.666626 8.99996 0.666626C10.7681 0.666626 12.4638 1.36901 13.714 2.61925C14.9642 3.86949 15.6666 5.56518 15.6666 7.33329V13.1666ZM14 13.1666V7.33329C14 6.00721 13.4732 4.73544 12.5355 3.79776C11.5978 2.86008 10.326 2.33329 8.99996 2.33329C7.67388 2.33329 6.40211 2.86008 5.46443 3.79776C4.52674 4.73544 3.99996 6.00721 3.99996 7.33329V13.1666H14ZM6.49996 16.5H11.5V18.1666H6.49996V16.5Z" fill="#1986E5"/>
                    </svg>
                    <span class="noti-alert" style="display:none"></span>
                </button>

                <button class="navbar-toggler menu-toggle-line p-0" type="button" data-toggle="collapse" data-target="#navbar-mobile">
                    <span></span><span></span><span></span>
                </button>
            </div>
            <!-- /mobile controls -->

            <!-- Navbar content -->

            <div class="collapse navbar-collapse my-auto p-0" id="navbar-mobile">
                <ul class="navbar-nav ml-auto">
                    @if(auth()->guard('web')->check())
                    <li class="nav-item overview"><a href="{{SITE_URL.'dashboard'}}" class="nav-link <?= $curr_controller == "Authenticate" && $curr_action == "dashboard" ? 'selected' : null ?>">Dashboard</a></li>
                    <li class="nav-item orders"><a href="{{ SITE_URL }}orders" class="nav-link <?= $curr_controller == "Order" && ($curr_action == "myOrders" || $curr_action == "orderDetails" || $curr_action == "editOrder") ? 'selected' : null ?>">My Order</a></li>
                    @endif
                    <li class="nav-item"><a href="{{SITE_URL}}stock-designs" class="nav-link">Stock Designs</a></li>
                    <li class="nav-item dropdown company">
                        <a href="#" class="dropdown-toggle nav-link" id="dropdownMenuCompany" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Company
                            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/></svg>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuCompany">
                            <ul class="clearfix d-flex flex-column">
                                <li><a class="dropdown-item" href="{{SITE_URL}}about-us">About Us</a></li>
                                <li><a class="dropdown-item" href="{{SITE_URL}}our-work">Our Work</a></li>
                                <li><a class="dropdown-item" href="{{SITE_URL}}pricing">Pricing</a></li>
                                <li><a class="dropdown-item" href="{{SITE_URL}}contact-us">Contact Us</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item dropdown place-order">
                        <a href="#" class="dropdown-toggle nav-link" id="dropdownquote" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Place order
                            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/></svg>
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
                            <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.6666 13.1666H17.3333V14.8333H0.666626V13.1666H2.33329V7.33329C2.33329 5.56518 3.03567 3.86949 4.28591 2.61925C5.53616 1.36901 7.23185 0.666626 8.99996 0.666626C10.7681 0.666626 12.4638 1.36901 13.714 2.61925C14.9642 3.86949 15.6666 5.56518 15.6666 7.33329V13.1666ZM14 13.1666V7.33329C14 6.00721 13.4732 4.73544 12.5355 3.79776C11.5978 2.86008 10.326 2.33329 8.99996 2.33329C7.67388 2.33329 6.40211 2.86008 5.46443 3.79776C4.52674 4.73544 3.99996 6.00721 3.99996 7.33329V13.1666H14ZM6.49996 16.5H11.5V18.1666H6.49996V16.5Z" fill="#1986E5"/></svg>
                            <span class="noti-alert" style="display:none"></span>
                        </a>
                    </li>
                    <li class="nav-item dropdown account">
                        <a href="#" class="dropdown-toggle nav-link" id="dropdownMenuAccount" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ auth()->guard('web')->user()->v_firstname .' '.auth()->guard('web')->user()->v_lastname }}
                            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                            </svg>
                        </a>

                        <div class="dropdown-menu" aria-labelledby="dropdownMenuAccount">
                            <ul class="clearfix d-flex flex-column">
                                <li><a class="dropdown-item <?= $curr_controller == "Authenticate" && ($curr_action == "myAccount" || $curr_action == "editAccount") ? 'selected' : null ?>" href="{{ SITE_URL }}my-account">My Account</a></li>
                                <li><a class="dropdown-item" href="{{ SITE_URL }}logout">Logout</a></li>
                            </ul>
                        </div>
                    </li>
                    @endif
                    <li class="nav-item orderBtn">
                        <?php
                        $desginCount = 0;
                        if (auth()->guard('web')->check()) {
                            $desginCount = getCartCount(auth()->guard('web')->user()->id);
                        } elseif (Session::has('user_cart_data')) {
                            $session_data = Session::get('user_cart_data');
                            $desginCount = count($session_data);
                        }
                        ?>
                        <a href="{{SITE_URL.'add-to-cart'}}" class="nav-link pr-0">
                            <div class="cart-inner {{($desginCount>0)?'active':''}}">
                                <svg class="align-middle d-inline-block" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3.33317 13.3332V3.33317H1.6665V1.6665H4.1665C4.38752 1.6665 4.59948 1.7543 4.75576 1.91058C4.91204 2.06686 4.99984 2.27882 4.99984 2.49984V12.4998H15.3648L17.0315 5.83317H6.6665V4.1665H18.0998C18.2265 4.16651 18.3515 4.19539 18.4653 4.25095C18.5792 4.30651 18.6789 4.3873 18.7568 4.48716C18.8347 4.58702 18.8889 4.70334 18.9151 4.82726C18.9413 4.95119 18.939 5.07946 18.9082 5.20234L16.8248 13.5357C16.7797 13.7159 16.6756 13.8758 16.5292 13.9901C16.3827 14.1044 16.2023 14.1665 16.0165 14.1665H4.1665C3.94549 14.1665 3.73353 14.0787 3.57725 13.9224C3.42097 13.7661 3.33317 13.5542 3.33317 13.3332ZM4.99984 19.1665C4.55781 19.1665 4.13389 18.9909 3.82133 18.6783C3.50877 18.3658 3.33317 17.9419 3.33317 17.4998C3.33317 17.0578 3.50877 16.6339 3.82133 16.3213C4.13389 16.0088 4.55781 15.8332 4.99984 15.8332C5.44186 15.8332 5.86579 16.0088 6.17835 16.3213C6.49091 16.6339 6.6665 17.0578 6.6665 17.4998C6.6665 17.9419 6.49091 18.3658 6.17835 18.6783C5.86579 18.9909 5.44186 19.1665 4.99984 19.1665ZM14.9998 19.1665C14.5578 19.1665 14.1339 18.9909 13.8213 18.6783C13.5088 18.3658 13.3332 17.9419 13.3332 17.4998C13.3332 17.0578 13.5088 16.6339 13.8213 16.3213C14.1339 16.0088 14.5578 15.8332 14.9998 15.8332C15.4419 15.8332 15.8658 16.0088 16.1783 16.3213C16.4909 16.6339 16.6665 17.0578 16.6665 17.4998C16.6665 17.9419 16.4909 18.3658 16.1783 18.6783C15.8658 18.9909 15.4419 19.1665 14.9998 19.1665Z" fill="black"/>
                                </svg><span class="align-middle counter-num">{{$desginCount}}</span>
                            </div>
                        </a>
                    </li>
                </ul>

            </div>
            <!-- /navbar content -->

            <!-- Notification Popup -->
            <div id="notificationPopup" class="notification-content">
                <div class="card notification-box">
                    <div class="card-header mark-header d-flex align-items-center">
                        <h5 class="card-title mr-auto">Notification</h5>
                        <a href="{{SITE_URL}}notifications" class="mark-all btn btn-light" id="mark-all">Mark all as read</a>
                    </div>
                    <ul class="media-list notification-boxs">

                    </ul>
                </div>
            </div>
            <!-- End Notification Popup -->
        </div>
    </div>
    @include('index')
    <div class="retry_payment_div"></div>
    <!-- /main navbar -->

    <!-- Page content -->
    <div class="page-content">
        @if((auth()->guard('web')->check()) || ($curr_controller=='Order' && $curr_action=='placeOrder')|| ($curr_controller=='VectorOrder' && $curr_action=='placeOrder'))
        <!-- Main content -->
        <div class="content-wrapper">

            @yield('content')
            <!-- /content area -->
            <footer>{{ $siteSettings->v_copyright_text }}</footer>
        </div>
        <!-- /footer -->
        @endif
    </div>

    <!-- /main content -->

    <!-- /page content -->
    
    <script>

//        document.onkeydown = function (e) {
//            if (e.keyCode == 123) {
//                return false;
//            }
//            if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
//                return false;
//            }
//            if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
//                return false;
//            }
//            if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
//                return false;
//            }
//            if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
//                return false;
//            }
//        }
//        var message_cus = "This function is not allowed here.";
//        function clickIE4() {
//            if (event.button == 2) {
//                alert(message_cus);
//                return false;
//            }
//        }
//        function clickNS4(e) {
//            if (document.layers || document.getElementById && !document.all) {
//                if (e.which == 2 || e.which == 3) {
//                    alert(message_cus);
//                    return false;
//                }
//            }
//        }
//        if (document.layers) {
//            document.captureEvents(Event.MOUSEDOWN);
//            document.onmousedown = clickNS4;
//        } else if (document.all && !document.getElementById) {
//            document.onmousedown = clickIE4;
//        }
//        document.oncontextmenu = new Function("alert(message_cus);return false;")
//
//        //End prevent code
//
//        //Start submit form
//        function giveNotation(textToShow) {
//            if (textToShow == null || textToShow == "undefined")
//                textToShow = 'Plese select one record to continue !!';
//            var bvm = 0;
//            for (var i = 0; i < document.delete_form.elements.length; i++) {
//                var e = document.delete_form.elements[i];
//                if ((e.name != 'allbox') && (e.name != 'is_active') && (e.type == 'checkbox') && e.checked)
//                    bvm++;
//            }
//            if (bvm == 0) {
//                alert(textToShow);
//                return false;
//            }
//        }
//        //End submit form

        $(document).ready(function (e) {
            var check = '<?php echo auth()->guard("web")->check() ?>';
            if (check == '1') {
                getNotification();
            }

            $('#mark-all').click(function (e) {
                e.preventDefault();
                $.ajax({
                    type: "post",
                    url: SITE_URL + "notifications/mark-all",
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
                        var target = '';
                        if (val.is_payment_notification == '1' && val.is_payment_failed == '0') {
                            target = "target='_blank'";
                        }
                        var fclass = '';
                        if (val.is_payment_failed == '1') {
                            var fclass = "monthly_payment_failed";
                        }
                        html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
                                // '<div class="mr-3">' +
                                // '<a href="" class="order_notification" data-id="' + val.id + '" data-href="' + val.url + '">' +
                                // (val.read == '0' ? '<span class="badge bg-danger"></span>' : '') +
                                // val.order_id +
                                // '</div>' +
                                '<a href="' + val.url + '" ' + target + ' data-id="' + val.notification_id + '" class="' + fclass + ' ' + val.e_read_class + '"><div class="media-body clearfix">' + (val.read == '0' ? '<span class="noti-alert noti_order_' + val.id + ' noti_payment_' + val.notification_id + '"></span>' : '') +
                                '<div class="notiMSG">' + val.message + '</div>' +
                                '<div class="notiTimestamp text-muted">' + val.time + '</div>' +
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

                    // setTimeout(function () {
                    //     getNotification(2);
                    // }, 10000)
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
//        $(document).ready(function () {
//            // var notificationLatestId = '';
//            window.Echo.channel('user-channel')
//                    .listen('.UserEvent', (result) => {
//                    setTimeout(function () {
//                        if (result.from == 'Customer') {
//                            // console.log(result);
//                            if (result.notifications !== undefined) {
//                                var orderPage = $("#order_page").val();
//                                var html = '';
//                                $.each(result.notifications, function (index, val) {
//                                    if (orderPage != undefined && orderPage == 1) {
//                                        if (val.order_comment == 1) {
//                                            $('#' + val.order_id + ' .btn-action .chatButton .chat-noti-alert').removeClass('hide');
//                                        }
//                                    }
//                                    var target = '';
//                                    if (val.is_payment_notification == '1') {
//                                        target = "target='_blank'";
//                                    }
//                                    html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
//                                            // '<div class="mr-3">' +
//                                            // '<a href="" class="order_notification" data-id="' + val.id + '" data-href="' + val.url + '">' +
//                                            // (val.read == '0' ? '<span class="badge bg-danger"></span>' : '') +
//                                            // val.order_id +
//                                            // '</div>' +
//                                            '<a href="' + val.url + '" ' + target + ' data-id="' + val.notification_id + '" class="' + val.e_read_class + '"><div class="media-body">' + (val.read == '0' ? '<span class="noti-alert noti_order_' + val.id + ' noti_payment_' + val.notification_id + '"></span>' : '') +
//                                            '<div class="notiMSG">' + val.message + '</div>' +
//                                            '<div class="text-muted">' + val.time + '</div>' +
//                                            '</div>' +
//                                            '</a>' +
//                                            '</li>';
//                                });
//                                if (html != '') {
//                                    //                            $('.notification-boxs li.no-notification').addClass('hide');
//                                    $('.notification-boxs').prepend(html);
//                                }
//
//                                if (result.unreadCount !== undefined && result.unreadCount > 0) {
//                                    $('.number-of-notification').removeClass('hide').text(result.unreadCount);
//                                } else {
//                                    $('.number-of-notification').addClass('hide');
//                                }
//
//                                if (result.latestId != '') {
//                                    notificationLatestId = result.latestId;
//                                }
//                                // setTimeout(function () {
//                                // getNotification(2);
//                                // }, 10000)
//                            }
//                            if (result.read_notification == 'true') {
//                                $('.noti-alert').show();
//                                $('.mark-all').removeClass('disabled');
//                            } else {
//                                $('.noti-alert').hide();
//                                $('.mark-all').addClass('disabled');
//                            }
//                            // $(".notification-boxs").append(html);
//                        }
//                    }, 1000);
//                    });
//        });
        //Start check extension
        function check_extension(input_val) {
            if ($('#' + input_val).val() != '') {
                var photo_ext = $('#' + input_val).val().split('.').pop().toLowerCase(); //Get value using jquery.
                var photo_size = ($('#' + input_val)[0].files[0].size / 1024);
                var tt = photo_size / 1024;
                if (($.inArray(photo_ext, ['gif', 'png', 'jpg', 'jpeg']) == -1)) {
                    alert('Invalid images !!');
                    return false;
                } else {
                    if (tt <= 2) {
                        return true;
                    } else {
                        alert('Allowed only 2MB filesize !!');
                        return false;
                    }
                }
            } else {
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
            if (((evt.keyCode == 13) && (node.type == "text")) && (node.name != "search")) {
                return false;
            }
        }
        document.onkeypress = stopRKey;

        $('[data-popup=tooltip-custom]').tooltip({
            template: '<div class="tooltip"><div class="arrow border-melco"></div><div class="tooltip-inner bg-melco"></div></div>'
        });
        //End           
    </script>

    <!-- Notification Popup JS -->
    <script>
        $(document).ready(function () {
            $("#notificationlink,.notification-box #notificationlink").click(function () {
                $('#notificationPopup').slideToggle(function () {
                    $('#notificationPopup').toggleClass('active');
                });
                $('#notificationlink,.notification-box #notificationlink').toggleClass('active');
            });

            // Notification popup Out side click by hide
            $(document).mouseup(function (e) {
                // Notification popup Out side click by hide
                if (!$(event.target).closest("#notificationlink,.notification-box #notificationlink").length) {
                    $('#notificationlink,.notification-box #notificationlink').removeClass('active');
                    $("#notificationPopup").removeClass("active");
                }
            });

            $(document).on('click', '.payment_notification_link', function () {
                var id = $(this).attr('data-id');
                $.ajax({
                    type: 'GET',
                    url: SITE_URL + 'notifications/mark-payment-notification/' + id,
                    success: function (data) {
                        if (data == "TRUE") {
                            $(".noti_payment_" + id).addClass('hide');
                        }
                    }
                });
            });

            $(document).on('click', '.order_notification', function () {
                var perPage = '{{ REC_PER_PAGE_MY_ORDERS }}';
                var orderPage = $("#order_page").val();
                if (orderPage != undefined && orderPage == 1) {
                    var hash = $("#notification_order_id").val();
                    if (hash != '') {
                        $(document).find("#" + hash).removeClass('border border-danger');
                    }
                    hash = $(this).attr('data-id');
                    $.ajax({
                        type: 'POST',
                        url: SITE_URL + 'order/search-order',
                        data: {notification_order_id: hash},
                        success: function (data) {
                            if (data.html != '') {
                                $("#page").val(data.page);
                                var records = $("#records").val();
                                var showFrom = ((data.page - 1) * perPage) + 1;
                                var showTo = (parseInt(showFrom - 1) + parseInt(perPage));
                                if (showTo > records) {
                                    showTo = perPage - (showTo - (records - 1));
                                    showTo = parseInt(showFrom) + showTo;
                                }
                                if (page == 1) {
                                    $("#previous").addClass('disabled', 'disabled');
                                } else {
                                    $("#previous").removeClass('disabled');
                                }

                                if (page == data.total_pages) {
                                    $("#next").addClass('disabled');
                                } else {
                                    $("#next").removeClass('disabled', 'disabled');
                                }
                                $("#myorders-list").html(data.html);
                                $('.pagination_info').html('<span class="page-start">' + (showFrom) + '</span> to <span page-end>' + (showTo) + '</span> of <span class="page-total">' + data.recordsTotal + '</span>');
                                //$("#"+hash).html(data.html);
                                if (hash != '' && $('#' + hash).offset() != undefined) {
                                    $(document).find('#' + hash).addClass('border border-danger');
                                    $('html, body').animate({
                                        scrollTop: $('#' + hash).offset().top - 100}, 800
                                            );
                                }
                            } else {
                                return false;
                            }
                        }
                    });
                } else {
                    var order_id = $(this).attr('data-id');
                    $.ajax({
                        type: 'POST',
                        url: SITE_URL + 'notification-session',
                        data: {order_id: order_id},
                        success: function (data) {
                            if (data == 'TRUE') {
                                window.location.href = SITE_URL + 'orders';
                            } else {
                                return false;
                            }

                        }
                    });

                }
                return false;
            });
        });
    </script>
    <!-- End Notification Popup JS -->

</body>
</html>
