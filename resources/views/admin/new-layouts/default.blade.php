<?php
$data = timerDetail(auth()->guard('admin')->user()->id);
?>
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
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.dataTables.min.css">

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
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">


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
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.4/js/buttons.html5.min.js"></script>

    <script src="{{ADMIN_ASSET_URL}}assets/js/components/ui-accordions.js"></script>
    <script src="{{ ADMIN_ASSET_URL }}assets/js/jquery.blockui.min.js" type="text/javascript"></script>
    <script src="{{ ADMIN_ASSET_URL }}assets/js/datatable.js" type="text/javascript"></script>
    <script src="{{ ADMIN_ASSET_URL }}assets/js/table-ajax.js" type="text/javascript"></script>
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

    <script type="text/javascript" src="{{ ASSET_URL }}plugins/bootstrap-datepicker/js/bootstrap-datepicker.js{{JS_VERSION}}"></script>
    <script type="text/javascript" src="{{ ASSET_URL }}plugins/jcrop/js/jquery.Jcrop.min.js"></script>
    <script src="{{ ASSET_URL }}plugins/moment.min.js"></script>
    <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment_locales.min.js"></script>
    <script src="{{FRONT_ASSET_URL}}js/plugins/ui/moment/moment-timezone-with-data.min.js"></script>

    <script type="text/javascript" src="{{ ADMIN_ASSET_URL }}assets/js/metronic.js"></script>

    <script src="{{ ADMIN_ASSET_URL }}plugins/highlight/highlight.pack.js"></script>
    <script src="{{ ADMIN_ASSET_URL }}plugins/dropify/dropify.min.js"></script>
    <script src="{{ ADMIN_ASSET_URL }}plugins/blockui/jquery.blockUI.min.js"></script>
    <script src="{{ ADMIN_ASSET_URL }}assets/js/users/account-settings.js"></script>
    <script src="{{ADMIN_ASSET_URL}}plugins/file-upload/file-upload-with-preview.min.js"></script>
    <script src="{{FRONT_ASSET_URL}}js/jquery-1.9.1.min.js{{ JS_VERSION }}"></script>
    <script type="text/javascript">
var jquery_1_9_1 = jQuery.noConflict(true);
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
    var IMAGE_MAX_FILE_SIZE = '<?php echo IMAGE_MAX_FILE_SIZE; ?>';
    var ZIP_MAX_FILE_SIZE = '<?php echo ZIP_MAX_FILE_SIZE; ?>';
    $(document).ready(function () {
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
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script src="{{ASSET_URL}}js/image_upload.js" type="text/javascript"></script>
<script>
    window.laravel_echo_port = '{{env("LARAVEL_ECHO_PORT")}}';
</script>
<!--<script src="//{{ Request::getHost() }}:{{env('LARAVEL_ECHO_PORT')}}/socket.io/socket.io.js"></script>-->
<!--<script src="//{{ Request::getHost() }}/socket.io/socket.io.js"></script>-->
<!--<script src="{{ url('/js/laravel-echo-setup.js') }}" type="text/javascript"></script>-->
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
<body class="alt-menu sidebar-noneoverflow" data-spy="scroll" data-target="#navSection" data-offset="140">
    <!-- BEGIN LOADER -->
    <div id="load_screen"> 
        <div class="loader"> 
            <div class="loader-content">
                <div class="spinner-grow align-self-center"></div>
            </div>
        </div>
    </div>
    <div id="preloader" class="preloader active">
        <div class="preloader-inner"><span class="sr-only">Loading...</span></div>
    </div>
    <!--  END LOADER -->

    <!-- BEGIN HEADER -->
    @include('admin.elements.new_header')
    <!-- END HEADER -->
    <!-- BEGIN CONTAINER -->
    <div class="main-container" id="container">

        <div class="overlay"></div>
        <div class="search-overlay"></div>
        <div id="content" class="main-content">
            @yield('content')
        </div>
    </div>
    <!-- END GLOBAL MANDATORY SCRIPTS -->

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
        var HALL_OF_FAME_ALLOWED = '<?php echo HALL_OF_FAME_ALLOWED; ?>';
        var VECTOR_ALLOWED = '<?php echo VECTOR_ALLOWED; ?>';
        var EMB_ALLOWED = '<?php echo EMB_ALLOWED; ?>';
        var ALLOW_FILE_COUNT = <?php echo (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Designer') ? TOTAL_FILE_UPLOAD_ALLOW : TOTAL_FILE_UPLOAD_ALLOW_OTHER; ?>;
        $(document).ready(function () {
            Metronic.init();
            App.init();
        });
        $(window).on('load', function () {
            $('#loading').addClass('hide');
        });
        $(window).on('load', function () {
            $('.preloader').removeClass("active");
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
        var sec = '<?php echo $data['diff']; ?>';
        var r1 = '<?php echo $data['resume']; ?>';
        var timer = new easytimer.Timer();
        if (sec > 0) {
            if (r1 > 0) {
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
    <style>
        .preloader {
            display:none;
            position:fixed;
            top:0;
            left:0;
            right:0;
            bottom:0;
            width:100%;
            height:100vh;
            margin:0 auto;
            text-align:center;
            z-index:99999;
        }
        .preloader.active {
            display:block;
        }
        .preloader-inner {
            position:absolute;
            top:50%;
            left:0;
            right:0;
            margin:0 auto;
            border:4px solid hsla(0,0%,0%,0.2);
            border-top-color:#333333;
            border-radius:50%;
            -webkit-border-radius:50%;
            width:50px;
            height:50px;
            animation:spin 1s linear infinite;
        }
        @keyframes spin {
            to {
                -ms-transform:rotate(360deg);
                -webkit-transform:rotate(360deg);
                transform:rotate(360deg);
            }
        }
    </style>

</body>
<!-- END BODY -->
</html>

