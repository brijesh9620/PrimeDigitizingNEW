<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title }} | {{ SITE_NAME }}</title>
        <link rel="icon" type="image/x-icon" href="{{ ADMIN_ASSET_URL }}assets/img/favicon_prime@2x.png"/>
        <link href="{{ADMIN_ASSET_URL}}assets/css/loader.css" rel="stylesheet" type="text/css" />
        <script src="{{ADMIN_ASSET_URL}}assets/js/loader.js"></script>
        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <link href="https://fonts.googleapis.com/css?family=Quicksand:400,500,600,700&display=swap" rel="stylesheet">
        <link href="{{ ASSET_URL }}plugins/font-awesome/css/font-awesome.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}plugins/simple-line-icons/simple-line-icons.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ADMIN_ASSET_URL }}bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ ADMIN_ASSET_URL }}assets/css/plugins.css" rel="stylesheet" type="text/css" />
        <link href="{{ ADMIN_ASSET_URL }}assets/css/authentication/form-2.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="{{ ASSET_URL }}plugins/bootstrap-toastr/toastr.min.css{{CSS_VERSION}}"/> 
        <!--<link rel="stylesheet" type="text/css" href="{{ ADMIN_ASSET_URL }}assets/css/forms/theme-checkbox-radio.css">-->
        <!--<link rel="stylesheet" type="text/css" href="{{ ADMIN_ASSET_URL }}assets/css/forms/switches.css">-->        
        <!-- END GLOBAL MANDATORY STYLES -->

        <script src="{{ADMIN_ASSET_URL}}assets/js/libs/jquery-3.1.1.min.js"></script>
        <script src="{{ADMIN_ASSET_URL}}assets/js/libs/jquery-ui.js"></script>
        <script src="{{ADMIN_ASSET_URL}}bootstrap/js/popper.min.js"></script>
        <script src="{{ADMIN_ASSET_URL}}bootstrap/js/bootstrap.min.js"></script>
        <script src="{{ADMIN_ASSET_URL}}assets/js/app.js"></script>
        <script src="{{ADMIN_ASSET_URL}}assets/js/custom.js"></script>
        <script src="{{ ASSET_URL }}plugins/bootstrap-toastr/toastr.min.js"></script>

        <script type="text/javascript">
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
        </script>


        <style>
            .hide{
                display: none !important;
            }
        </style>
    </head>
    <body class="form">
        <!-- BEGIN LOADER -->
        <div id="load_screen"> 
            <div class="loader"> 
                <div class="loader-content">
                    <div class="spinner-grow align-self-center"></div>
                </div>
            </div>
        </div>
        <!--  END LOADER -->

        <!-- BEGIN CONTAINER -->
        <div class="form-container outer">
            @yield('content')
        </div>
        <!-- END GLOBAL MANDATORY SCRIPTS -->

        <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
        <script>
            var ADMIN_URL = "<?php echo ADMIN_URL; ?>";
            $(document).ready(function () {
                Metronic.init();
                setTimeout(function () {
                    $(".alert-success").fadeOut(3000);
                }, 4000);
            });
            $(window).on('load', function () {
                $('#loading').addClass('hide');
            });
        </script> 
        <script src="{{ ASSET_URL }}plugins/moment.min.js"></script>
        <script type="text/javascript" src="{{ ADMIN_ASSET_URL }}assets/js/metronic.js"></script>
        <script src="{{ ASSET_URL }}plugins/bootbox/bootbox.min.js{{JS_VERSION}}" type="text/javascript"></script>
        
        <script src="{{ ASSET_URL }}plugins/uniform/jquery.uniform.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script type="text/javascript" src="{{ASSET_URL}}/plugins/fancybox/source/jquery.fancybox.js?v=2.1.2"></script>
        <script src="{{ ASSET_URL }}plugins/fancybox/source/helpers/jquery.fancybox-media.js?v=2.1.2" type="text/javascript" ></script>
        <script src="{{ASSET_URL}}js/custom_validation.js{{ JS_VERSION }}" type="text/javascript"></script>
        <script src="{{ASSET_URL}}js/custom_script.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}scripts/login.js{{ JS_VERSION }}" type="text/javascript"></script>
        <!--@yield('custom-js')-->
        <!-- END JAVASCRIPTS -->
    </body>
    <!-- END BODY -->
</html>
