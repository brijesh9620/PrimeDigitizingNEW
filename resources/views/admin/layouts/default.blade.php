<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en">
    <!--<![endif]-->
    <!-- BEGIN HEAD -->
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
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <meta charset="utf-8"/>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title }} | {{ SITE_NAME }}</title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <meta content="" name="description"/>
        <meta content="" name="author"/>
        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}plugins/font-awesome/css/font-awesome.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}plugins/simple-line-icons/simple-line-icons.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}plugins/bootstrap/css/bootstrap.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}plugins/uniform/css/uniform.default.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <!-- <link href="{{ ASSET_URL }}plugins/bootstrap-switch/css/bootstrap-switch.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/> -->

        <link href="{{ ASSET_URL }}plugins/datatables/plugins/bootstrap/dataTables.bootstrap.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
        <!-- END GLOBAL MANDATORY STYLES -->
        <!-- BEGIN PAGE LEVEL PLUGIN STYLES -->

        <!-- <link href="{{ ASSET_URL }}plugins/bootstrap-daterangepicker/daterangepicker-bs3.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/> -->

        <link href="{{ ASSET_URL }}plugins/bootstrap-datepicker/css/datepicker3.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <!---<link href="{{ ASSET_URL }}plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}plugins/fullcalendar/fullcalendar.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link rel="stylesheet" type="text/css" href="{{ ASSET_URL }}plugins/bootstrap-select/bootstrap-select.min.css{{CSS_VERSION}}"/>
        <link rel="stylesheet" type="text/css" href="{{ ASSET_URL }}plugins/select2/select2.css{{CSS_VERSION}}"/> 
        <link rel="stylesheet" type="text/css" href="{{ ASSET_URL }}plugins/jquery-multi-select/css/multi-select.css{{CSS_VERSION}}"/> -->
        <link rel="stylesheet" type="text/css" href="{{ ASSET_URL }}plugins/bootstrap-toastr/toastr.min.css{{CSS_VERSION}}"/> 

        @yield('css')

        <!-- END PAGE LEVEL PLUGIN STYLES -->

        <!-- BEGIN PAGE STYLES -->

        <!-- END PAGE STYLES -->
        <!-- BEGIN THEME STYLES -->
        <link href="{{ ASSET_URL }}css/components.css{{CSS_VERSION}}" id="style_components" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}css/plugins.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}css/layout.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>

        <link href="{{ ASSET_URL }}css/themes/light2.css{{CSS_VERSION}}" rel="stylesheet" type="text/css" id="style_color"/>

        <!-- <link href="{{ASSET_URL}}css/profile.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/> -->
        <link href="{{ ASSET_URL }}css/custom.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}css/image-crop.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link href="{{ ASSET_URL }}plugins/jcrop/css/jquery.Jcrop.min.css{{CSS_VERSION}}" rel="stylesheet" type="text/css"/>
        <link rel="stylesheet" type="text/css" href="{{ ASSET_URL }}plugins/fancybox/source/jquery.fancybox.css?v=2.1.2" media="screen" />
        <!-- <link href="{{ ASSET_URL }}plugins/fullcalendar/fullcalendar.min.css{{CSS_VERSION}}" rel="stylesheet"/> -->

        <!-- END THEME STYLES -->

        <link rel="shortcut icon" href="{{ ASSET_URL }}img/favicon.ico"/>
        <script src="{{ ASSET_URL }}plugins/jquery.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/jquery-migrate.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/jquery-ui/jquery-ui-1.10.3.custom.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/bootstrap/js/bootstrap.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/bootstrap-hover-dropdown/bootstrap-hover-dropdown.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/jquery-slimscroll/jquery.slimscroll.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/jquery.blockui.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/jquery.cokie.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/uniform/jquery.uniform.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <!-- <script src="{{ ASSET_URL }}plugins/bootstrap-switch/js/bootstrap-switch.js{{JS_VERSION}}" type="text/javascript"></script> -->
        <!-- <script type="text/javascript" src="{{ ASSET_URL }}plugins/bootstrap-touchspin/bootstrap.touchspin.js{{JS_VERSION}}"></script> -->


        <!-- BEGIN PAGE LEVEL PLUGINS -->
        <script src="{{ ASSET_URL }}plugins/datatables/media/js/jquery.dataTables.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/datatables/extensions/TableTools/js/dataTables.tableTools.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/datatables/plugins/bootstrap/dataTables.bootstrap.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}js/datatable.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}js/table-ajax.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/bootbox/bootbox.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/typeahead/handlebars.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}plugins/typeahead/typeahead.bundle.min.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

        @yield('js')

        <script type="text/javascript" src="{{ ASSET_URL }}plugins/bootstrap-datepicker/js/bootstrap-datepicker.js{{JS_VERSION}}"></script>
        <script type="text/javascript" src="{{ ASSET_URL }}scripts/metronic.js{{JS_VERSION}}"></script>
        <script type="text/javascript" src="{{ ASSET_URL }}scripts/layout.js{{JS_VERSION}}"></script>

        <script type="text/javascript" src="{{ ASSET_URL }}plugins/jcrop/js/jquery.Jcrop.min.js{{JS_VERSION}}"></script>
        <!-- <script src="{{ ASSET_URL }}plugins/bootstrap-switch/js/bootstrap-switch.min.js{{JS_VERSION}}" type="text/javascript"></script> -->
        <script src="{{ ASSET_URL }}scripts/quick-sidebar.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}scripts/demo.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ ASSET_URL }}scripts/components-form-tools.js{{JS_VERSION}}"></script>

        <script type="text/javascript" src="{{ASSET_URL}}/plugins/fancybox/source/jquery.fancybox.js?v=2.1.2"></script>
        <script src="{{ ASSET_URL }}plugins/fancybox/source/helpers/jquery.fancybox-media.js?v=2.1.2" type="text/javascript" ></script>

        <script type="text/javascript" src="{{ ASSET_URL }}plugins/ckeditor/ckeditor.js{{JS_VERSION}}"></script>
        <script type="text/javascript" src="{{ ASSET_URL }}plugins/ckeditor/adapters/jquery.js{{JS_VERSION}}"></script>

  <!-- <script src="{{ASSET_URL}}js/table-editable.js{{ JS_VERSION }}" type="text/javascript"></script> -->
  <!-- <script src="{{ASSET_URL}}js/upload_script.js" type="text/javascript"></script> -->
  <!-- <script src="{{ ASSET_URL }}plugins/jcrop/js/jquery.color.js{{ JS_VERSION }}" type="text/javascript"></script> -->

        <script src="{{ ASSET_URL }}plugins/moment.min.js"></script>
        <script src="{{ ASSET_URL }}plugins/bootstrap-toastr/toastr.min.js"></script>
        <script src="{{ASSET_URL}}js/custom_script.js{{JS_VERSION}}" type="text/javascript"></script>
        <script src="{{ASSET_URL}}js/custom_validation.js{{ JS_VERSION }}" type="text/javascript"></script>
        <script src="{{ASSET_URL}}js/image_upload.js{{ JS_VERSION }}" type="text/javascript"></script>

        <!-- END PAGE LEVEL PLUGINS -->
        <!-- BEGIN PAGE LEVEL SCRIPTS -->
        <style>
            textarea:focus::-webkit-input-placeholder, input:focus::-webkit-input-placeholder  { opacity: 0;}
            /* Mozilla Firefox 4 to 18 */
            input:focus:-moz-placeholder {  opacity: 0;}
            /* Mozilla Firefox 19+ */
            input:focus::-moz-placeholder { opacity: 0; }
            /* Internet Explorer 10+ */
            input:focus:-ms-input-placeholder { opacity: 0;}
            textarea::-webkit-input-placeholder, input::-webkit-input-placeholder { color: #888;}
            input:-moz-placeholder { color: #888; }
            input::-moz-placeholder { color:#888; }
            input:-ms-input-placeholder { color: #888;}
            #loader{z-index:999999;display:block;position:fixed;top:0;left:0;width:100%;height:100%;
            }
        </style>
    </head>
    <body class="page-header-fixed page-quick-sidebar-over-content page-style-square">
        <!-- BEGIN PAGE SPINNER -->
        <div id="loading">
            <div class="loading-center">
                <div class="outer"></div>
                <div class="inner"></div>
            </div>
        </div>   
        <!-- END PAGE SPINNER -->

        <!-- BEGIN HEADER -->
        @include('admin.elements.header')
        <!-- END HEADER -->
        <!-- BEGIN CONTAINER -->
        <div class="page-container">

            <!-- BEGIN SIDEBAR -->
            @include('admin.elements.sidebar')
            <!-- END SIDEBAR -->

            <!-- BEGIN CONTENT -->
            @yield('content')
            <!-- END CONTENT -->
            <!-- BEGIN QUICK SIDEBAR -->
            <a href="javascript:;" class="page-quick-sidebar-toggler"><i class="icon-close"></i></a>        
            <!-- END QUICK SIDEBAR -->
        </div>
        <!-- BEGIN FOOTER -->
        @include('admin.elements.footer')
        <!-- END FOOTER -->
        @yield('cropboxsection')
        <!-- IMPORTANT! Load jquery-ui-1.10.3.custom.min.js before bootstrap.min.js to fix bootstrap tooltip conflict with jquery ui tooltip -->

        <!-- END PAGE LEVEL SCRIPTS -->
        <script type="text/javascript">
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
            $(document).ready(function () {
                Metronic.init();
                Layout.init(); // init current layout
                QuickSidebar.init(); // init quick sidebar
                Demo.init(); // init demo features
                setTimeout(function () {
                    $("input[type='checkbox']").uniform();
                }, 1000);
            });
            $(window).load(function () {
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

        @yield('custom-js')
        <!-- END JAVASCRIPTS -->
    </body>
    <!-- END BODY -->
</html>
