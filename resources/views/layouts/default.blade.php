<!DOCTYPE HTML>
<html>

    <head>
        <!-- Global site tag (gtag.js) - Google Analytics -->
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
        <meta charset="UTF-8">
        <title>{{(isset($meta_title) && $meta_title != '') ? $meta_title : ''}} | {{ SITE_NAME }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="description" content="{{ (isset($meta_description) && $meta_description != '') ? $meta_description : '' }}" />
        <meta name="keywords" content="{{ (isset($meta_keywords) && $meta_keywords != '') ? $meta_keywords : '' }}">
        <meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> 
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
        <link href="{{FRONT_ASSET_URL}}css/components.min.css" rel="stylesheet" type="text/css">
        <!-- Jquery.scrollbar CSS -->
        <link href="{{FRONT_ASSET_URL}}css/jquery.scrollbar.css{{ CSS_VERSION }}" rel="stylesheet" />
        <!-- <link href="{{FRONT_ASSET_URL}}css/custom.css{{ CSS_VERSION }}" rel="stylesheet" /> -->

        <link href="{{FRONT_ASSET_URL}}css/style.css{{ CSS_VERSION }}" rel="stylesheet" />
        <link href="{{FRONT_ASSET_URL}}css/responsive.css{{ CSS_VERSION }}" rel="stylesheet" />
        <link href="{{FRONT_ASSET_URL}}css/developer.css" rel="stylesheet" type="text/css">
        <link href="{{FRONT_ASSET_URL}}css/new-front-style.css{{ CSS_VERSION }}" rel="stylesheet" />
        <link href="{{FRONT_ASSET_URL}}css/new-developer.css" rel="stylesheet" type="text/css">
        @yield('css')
        <script>
            var SITE_URL = '{{ SITE_URL }}';
        </script>
        <!-- jquery library -->
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/jquery-1.9.1.min.js{{ JS_VERSION }}"></script>   
        <script src="{{FRONT_ASSET_URL}}js/main/bootstrap.bundle.min.js"></script>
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

        <!-- Jquery.scrollbar scripts -->
        <script src="{{FRONT_ASSET_URL}}js/plugins/forms/selects/select2.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/forms/styling/uniform.min.js"></script>
        <script type="text/javascript" src="{{ FRONT_ASSET_URL }}js/jquery.scrollbar.js{{ JS_VERSION }}"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment_locales.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment-timezone-with-data.min.js"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/notifications/jgrowl.min.js{{ JS_VERSION }}"></script>
        <script src="{{FRONT_ASSET_URL}}js/plugins/notifications/noty.min.js{{ JS_VERSION }}"></script>
        <script src="{{ ASSET_URL }}plugins/bootbox/bootbox.min.js{{JS_VERSION}}" type="text/javascript"></script>

        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/general-scripts.js{{ JS_VERSION }}"></script>
        <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/new-general-scripts.js{{ JS_VERSION }}"></script>
        <script type="text/javascript" src="{{ FRONT_ASSET_URL }}js/custom_validation.js{{ JS_VERSION }}"></script>
        <script type="text/javascript" src="{{ FRONT_ASSET_URL }}js/new_custom_validation.js"></script>
        <script>
            window.laravel_echo_port = '{{env("LARAVEL_ECHO_PORT")}}';
        </script>
        <!--<script src="//{{ Request::getHost() }}:{{env('LARAVEL_ECHO_PORT')}}/socket.io/socket.io.js"></script>-->
        <!--<script src="//{{ Request::getHost() }}/socket.io/socket.io.js"></script>-->
        <!--<script src="{{ url('/js/laravel-echo-setup.js') }}" type="text/javascript"></script>-->
        <!--    Google Tracking Tag: UA-164656359-1-->
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <!--<script async src="https://www.googletagmanager.com/gtag/js?id=UA-164656359-1"></script>-->
        <script>
//            window.dataLayer = window.dataLayer || [];
//            function gtag() {
//                dataLayer.push(arguments);
//            }
//            gtag('js', new Date());
//
//            gtag('config', 'UA-164656359-1');
            var IMAGE_MAX_FILE_SIZE = '<?php echo IMAGE_MAX_FILE_SIZE; ?>';
            var ZIP_MAX_FILE_SIZE = '<?php echo ZIP_MAX_FILE_SIZE; ?>';
        </script>
        <script>
            jQuery(document).ready(function () {
                jQuery('.scrollbar-inner').scrollbar();
            });
        </script>
        @yield('js')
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
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=158263279801024&ev=PageView&noscript=1" /></noscript>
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

<body class="loaded">

    <div id="loader-wrapper">
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
    </div>

    <div id="wrapper" class="{{ isset($is_homepage) && $is_homepage ? '' : 'innner-page'}}">

        <?php
        $data = getCurrentControllerAction();
        $param = last(explode('/', url()->current()));
        $explode_data = explode("||", $data);
        $curr_controller = $explode_data[0];
        $curr_action = $explode_data[1];
        $showHeaderFooter = false;
        $showFooter = true;
        if (($curr_controller == 'Home' && in_array($curr_action, ['index', 'NewaboutUs', 'comingSoon', 'aboutUs', 'Faqs', 'termsConditions', 'privacyPolicy', 'Pricing', 'contactReply', 'newHome', 'shop', 'add-to-cart']) || ($curr_controller == 'Contact' && in_array($curr_action, ['index'])) || ($curr_controller == 'ArtVectors' && in_array($curr_action, ['ourWork'])) || ($curr_controller == 'Authenticate' && in_array($curr_action, ['addToCart'])))) {
            $showHeaderFooter = true;
        }
        if (($curr_controller == 'Home' && in_array($curr_action, ['contactReply']))) {
            $showFooter = false;
        }
        ?>
        @if($showHeaderFooter)
        @include('partials.header')
        @endif
        <div class="main-bg">
            @yield('content')
        </div>
        @if($showHeaderFooter && $showFooter)
        @include('partials.footer')
        @endif

    </div> <!-- #wrapper -->

    <script type="application/javascript">
        $(document).ready(function(e) {
            @if(auth()->guard('web')->check())
            getNotification();
            @endif
        });
    </script>
</body>

</html>
