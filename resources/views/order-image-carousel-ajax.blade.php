<style>
    .item span.file-name{
        float: right;
        padding-top: 10px;
        padding-right: 10px;
    }
</style>
<div class="modal-dialog modal-sm">
    <div class="modal-content">
        <button type="button" class="close" data-dismiss="modal">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 4.82178L10.125 0.696777L11.3033 1.87511L7.17834 6.00011L11.3033 10.1251L10.125 11.3034L6 7.17844L1.875 11.3034L0.696671 10.1251L4.82167 6.00011L0.696671 1.87511L1.875 0.696777L6 4.82178Z" fill="#151515"/>
            </svg>
        </button>
        <?php
        $design_bg_class = '';
        if ($record->change_design_bg_status == 1) {
            $design_bg_class = 'sample-image-bg-changed';
        }
        ?>
        @if($record->is_cart_order == '1') 
        <?php
        $orderDetail = [];
        $tempFile = [];
        $v_image = [];
        if (isset($record->order_detail->design_order_detail) && $record->order_detail->design_order_detail != '') {
            $orderDetail = json_decode($record->order_detail->design_order_detail);
            if (json_last_error() !== 0) {
                $orderDetail[] = $record->order_detail->design_order_detail;
            }
        }
        ?>
        @if(isset($orderDetail) && !empty($orderDetail) && count($orderDetail) > 0)
        @foreach ($orderDetail as $key => $order)
        <?php
        if (isset($order->design) && $order->design != '') {
            $tempFile = json_decode($order->design);
            if (json_last_error() !== 0) {
                $tempFile[] = $order->design;
            }

            foreach ($tempFile as $key1 => $value) {
                $v_image[] = $value;
            }
        }
        ?>
        @endforeach
        @endif

        @if(isset($v_image) && !empty($v_image))
        <div class="order-thumbnail-carousel">
            <div id="big" class="owl-carousel owl-theme">
                @foreach($v_image as $index1 => $image)
                @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                <?php
                $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                $download_url = SITE_URL . 'get-design-image/' . $digitizedFile[0] . '/' . $image . '/' . $val['v_order_id'];
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                <div class="item">
                    <img src="{{$generate_url }}" alt="image"/>
                </div>
                @endif
                @endif
                @endforeach
            </div>
            <div id="thumbs" class="owl-carousel owl-theme">
                @foreach($v_image as $index1 => $image)
                @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                <?php
                $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                <div class="item">
                    <img src="{{$generate_url }}" alt="image"/>
                </div>
                @endif
                @endif
                @endforeach
            </div>
        </div>
        @endif
        @else
        <?php
        $designs = [];
        $convert_designs = [];
        $reopen_designs = [];
        $reopen_convert = [];
        $resize_designs = [];
        $reopen_resize = [];
        if (isset($record->order_sample_file) && $record->order_sample_file != '') {
            $temp_file = [];
            $temp_name = [];
            $Designer_files = [];
            $Designer_file_Names = [];
            $sample_files_status = [];
            foreach ($record->order_sample_file as $key => $order_file) {

                if (isset($order_file['v_designer_sample_file']) && $order_file['v_designer_sample_file'] != '') {
                    $sample_files_status = json_decode($order_file['v_designer_sample_file_status']);
                    $temp_name = json_decode($order_file['v_designer_sample_file_name']);
                    $temp_file = json_decode($order_file['v_designer_sample_file']);

                    if (json_last_error() !== 0) {
                        $temp_file[] = $order_file['v_designer_sample_file'];
                        $temp_name[] = $order_file['v_designer_sample_file_name'];
                        $sample_files_status[] = $order_file['v_designer_sample_file_status'];
                    }
                    foreach ($temp_file as $key1 => $value) {
                        if ($sample_files_status[$key1] == "1") {
                            $Designer_files[] = $value;
                            $Designer_file_Names[] = $temp_name[$key1];
                        }
                    }
                }
            }
        }

        if ($record->reopen_v_design !== null && $record->reopen_v_design != '') {
            $reopen_designs = json_decode($record->reopen_v_design);
            $reopen_convert = json_decode($record->reopen_converted_design);
            $reopen_resize = json_decode($record->reopen_resize_design);
            if (json_last_error() !== 0) {
                $reopen_designs[] = $record->reopen_v_design;
                $reopen_convert[] = $record->reopen_converted_design;
                $reopen_resize[] = $record->reopen_resize_design;
            }
        }
        // if(isset($Designer_files) && empty($Designer_files)) {
        if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
            $designs = json_decode($record->order_detail->v_design);
            $resize_designs = json_decode($record->order_detail->v_resize_design_file);
            $convert_designs = json_decode($record->order_detail->v_design_converted_file);
            if (json_last_error() !== 0) {
                $designs[] = $record->order_detail->v_design;
                $convert_designs[] = $record->order_detail->v_design_converted_file;
                $resize_designs[] = $record->order_detail->v_resize_design_file;
            }
        }
        // }
        ?>
        <!-- Order Thumb Owl Carousel -->
        <div class="order-thumbnail-carousel">
            <!-- Big Image -->
            <div id="big" class="owl-carousel owl-theme">
                @if((isset($designs) && !empty($designs)) || (isset($Designer_files) && !empty($Designer_files)))
                @if(intval($record->v_order_id) > LAST_ORDER)
                @foreach ($Designer_files as $index3 => $Designer_file)
                <?php
                $file_ext1 = strtolower(pathinfo($Designer_file, PATHINFO_EXTENSION));
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file);
                $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                ?>
                @if(in_array($file_ext1, ['jpeg','jpg', 'png']))
                <div class="item {{$design_bg_class}}">
                    <img src="{{$generate_url }}" alt="image"/>
                    <span class="file-name">
                        <a href="{{ $download_url }}" download="{{ $Designer_file_Names[$index3] }}">Download</a>
                    </span>
                </div>
                @endif
                @endforeach

                @if(isset($reopen_designs) && !empty($reopen_designs))
                @foreach($reopen_designs as $index4 => $reopen_design)
                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$reopen_design))
                <?php
                $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                    if (empty($reopen_resize)) {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_design);
                    } else {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_resize[$index4], 'resize');
                    }
                } else {
                    if ($record->reopen_converted_design != '') {
                        $file_ext = strtolower(pathinfo($reopen_convert[$index4], PATHINFO_EXTENSION));
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_convert[$index4]);
                        } else {
                            $generate_url = DEFAULT_IMAGE;
                        }
                    } else {
                        $file_ext = strtolower(pathinfo($reopen_convert[$index4], PATHINFO_EXTENSION));
                        $generate_url = DEFAULT_IMAGE;
                    }
                }
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <div class="item">
                    <img src="{{$generate_url }}" alt="image"/>
                </div>
                @endif
                @endif
                @endforeach
                @endif

                @foreach($designs as $index => $design)
                <?php
                $cnt = ($index >= 1) ? $index : '';
                ?>
                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))
                <?php
                $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                    if (empty($resize_designs)) {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                    } else {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs[$index], 'resize');
                    }
                } else {
                    if ($record->order_detail->v_design_converted_file != '') {
                        $file_ext = strtolower(pathinfo($convert_designs[$index], PATHINFO_EXTENSION));
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs[$index]);
                        } else {
                            $generate_url = DEFAULT_IMAGE;
                        }
                    } else {
                        $file_ext = strtolower(pathinfo($convert_designs[$index], PATHINFO_EXTENSION));
                        $generate_url = DEFAULT_IMAGE;
                    }
                }
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <div class="item">
                    <img src="{{$generate_url }}" alt="image"/>
                </div>
                @endif
                @endif
                @endforeach
                @else
                @foreach ($Designer_files as $index3 => $Designer_file)
                <?php
                $Designer_file = str_replace('sample_image_files/', '', $Designer_file);
                ?>
                @if (Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH . '/' . $Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_file))
                <?php
                $file_ext1 = strtolower(pathinfo($Designer_file, PATHINFO_EXTENSION));
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file, 'sample_exists');
                $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                ?>
                @if(in_array($file_ext1, ['jpeg','jpg', 'png']))
                <div class="item {{$design_bg_class}}">
                    <img src="{{$generate_url }}" alt="image"/>
                    <span class="file-name">
                        <a href="{{ $download_url }}" download="{{ $download_url }}">Download</a>
                    </span>
                </div>
                @endif
                @endif
                @endforeach

                @if(isset($reopen_designs) && !empty($reopen_designs))
                @foreach($reopen_designs as $index4 => $reopen_design)
                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$reopen_design))
                <?php
                $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                    if (empty($reopen_resize)) {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_design, 'exists');
                    } else {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_resize[$index4], 'resize');
                    }
                } else {
                    if ($record->reopen_converted_design != '') {
                        $file_ext = strtolower(pathinfo($reopen_convert[$index4], PATHINFO_EXTENSION));
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_convert[$index4], 'exists');
                        } else {
                            $generate_url = DEFAULT_IMAGE;
                        }
                    } else {
                        $file_ext = strtolower(pathinfo($reopen_convert[$index4], PATHINFO_EXTENSION));
                        $generate_url = DEFAULT_IMAGE;
                    }
                }
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <div class="item">
                    <img src="{{$generate_url }}" alt="image"/>
                </div>
                @endif
                @endif
                @endforeach
                @endif
                @foreach($designs as $index => $design)
                <?php
                $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                ?>
                @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                <?php
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
                $download_url = SITE_URL . 'get-exist-image/' . $design;
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <div class="item">
                    <img src="{{$generate_url }}" alt="image"/>
                </div>
                @endif
                @endif
                @endforeach
                @endif
                @endif
            </div>
            <!-- End Big Image -->
            <!-- Thumb Image -->
            <div id="thumbs" class="owl-carousel owl-theme">
                @if((isset($designs) && !empty($designs)) || (isset($Designer_files) && !empty($Designer_files)) || (isset($sewout_sample_files) && !empty($sewout_sample_files)))
                @if(intval($record->v_order_id) > LAST_ORDER)
                @foreach ($Designer_files as $index3 => $Designer_file)
                <?php
                $file_ext1 = strtolower(pathinfo($Designer_file, PATHINFO_EXTENSION));
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file);
                //$download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                ?>
                @if(in_array($file_ext1, ['jpeg','jpg', 'png']))
                <div class="item {{$design_bg_class}}">
                    <img src="{{$generate_url }}" alt="image" id="samplefile" />
                </div>
                @endif
                @endforeach

                @if(isset($reopen_designs) && !empty($reopen_designs))
                @foreach($reopen_designs as $index4 => $reopen_design)
                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$reopen_design))
                <?php
                $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                    if (empty($reopen_resize)) {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_design);
                    } else {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_resize[$index4], 'resize');
                    }
                } else {
                    if ($record->reopen_converted_design != '') {
                        $file_ext = strtolower(pathinfo($reopen_convert[$index4], PATHINFO_EXTENSION));
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_convert[$index4]);
                        } else {
                            $generate_url = DEFAULT_IMAGE;
                        }
                    } else {
                        $file_ext = strtolower(pathinfo($reopen_convert[$index4], PATHINFO_EXTENSION));
                        $generate_url = DEFAULT_IMAGE;
                    }
                }
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <div class="item">
                    <img src="{{$generate_url }}" alt="image" id="reopenfile" />
                </div>
                @endif
                @endif
                @endforeach
                @endif
                @foreach($designs as $index => $design)
                <?php
                $cnt = ($index >= 1) ? $index : '';
                // $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                // $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                ?>
                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))
                <?php
                $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                    if (empty($resize_designs)) {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                    } else {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs[$index], 'resize');
                    }
                } else {
                    if ($record->order_detail->v_design_converted_file != '') {
                        $file_ext = strtolower(pathinfo($convert_designs[$index], PATHINFO_EXTENSION));
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs[$index]);
                        } else {
                            $generate_url = DEFAULT_IMAGE;
                        }
                    } else {
                        $file_ext = strtolower(pathinfo($convert_designs[$index], PATHINFO_EXTENSION));
                        $generate_url = DEFAULT_IMAGE;
                    }
                }
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <div class="item">
                    <img src="{{$generate_url }}" alt="image" id="customerfile" />
                </div>
                @endif
                @endif
                @endforeach
                @else
                @foreach ($Designer_files as $index3 => $Designer_file)
                <?php
                $Designer_file = str_replace('sample_image_files/', '', $Designer_file);
                ?>
                @if (Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH . '/' . $Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Designer_file))
                <?php
                $file_ext1 = strtolower(pathinfo($Designer_file, PATHINFO_EXTENSION));
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Designer_file, 'sample_exists');
                $str = explode("/", $Designer_file);
                if (count($str) > 2) {
                    $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                } else {
                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index3];
                }
                //$download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                ?>
                @if(in_array($file_ext1, ['jpeg','jpg', 'png']))
                <div class="item {{$design_bg_class}}">
                    <img src="{{$generate_url }}" alt="image"/>
                    <span class="file-name">
                        <a href="{{ $download_url }}" download="{{ $Designer_file_Names[$index3] }}">Download</a>
                    </span>

                </div>
                @endif
                @endif
                @endforeach

                @if(isset($reopen_designs) && !empty($reopen_designs))
                @foreach($reopen_designs as $index4 => $reopen_design)
                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$reopen_design))
                <?php
                $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                    if (empty($reopen_resize)) {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_design, 'exists');
                    } else {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_resize[$index4], 'resize');
                    }
                } else {
                    if ($record->reopen_converted_design != '') {
                        $file_ext = strtolower(pathinfo($reopen_convert[$index4], PATHINFO_EXTENSION));
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_convert[$index4], 'exists');
                        } else {
                            $generate_url = DEFAULT_IMAGE;
                        }
                    } else {
                        $file_ext = strtolower(pathinfo($reopen_convert[$index4], PATHINFO_EXTENSION));
                        $generate_url = DEFAULT_IMAGE;
                    }
                }
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <div class="item">
                    <img src="{{$generate_url }}" alt="image"/>
                </div>
                @endif
                @endif
                @endforeach
                @endif
                @foreach($designs as $index => $design)
                <?php
                $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                ?>
                @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                <?php
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
                $download_url = SITE_URL . 'get-exist-image/' . $design;
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <div class="item">
                    <img src="{{$generate_url }}" alt="image"/>
                </div>
                @endif
                @endif
                @endforeach
                @endif
                @endif
            </div>
            <!-- End Thumb Image -->
        </div>
        <!-- Order Thumb Owl Carousel -->
        @endif
    </div>
</div>
<!-- Order Thumb Owl Carousel JS -->
<script>
    $(document).ready(function () {
//        var bigimage = $("#big");
//        var thumbs = $("#thumbs");
//
//        //var totalslides = 10;
//        var syncedSecondary = true;
//
//        bigimage.owlCarousel({
//            items: 1,
//            slideSpeed: 2000,
//            nav: true,
//            autoplay: true,
//            dots: false,
//            loop: true,
//            responsiveRefreshRate: 200,
//            navText: [
//                '<i class="fa fa-chevron-left" aria-hidden="true"></i>',
//                '<i class="fa fa-chevron-right" aria-hidden="true"></i>'
//            ]
//        }).on("changed.owl.carousel", syncPosition);
//
//        thumbs.on("initialized.owl.carousel", function () {
//            thumbs.find(".owl-item").eq(0).addClass("current");
//        }).owlCarousel({
//            items: 7,
//            dots: true,
//            nav: true,
//            navText: [
//                '<i class="fa fa-chevron-left" aria-hidden="true"></i>',
//                '<i class="fa fa-chevron-right" aria-hidden="true"></i>'
//            ],
//            smartSpeed: 200,
//            slideSpeed: 500,
//            slideBy: 4,
//            responsiveRefreshRate: 100
//        }).on("changed.owl.carousel", syncPosition2);
//
//        function syncPosition(el) {
//            //if loop is set to false, then you have to uncomment the next line
//            //var current = el.item.index;
//
//            //to disable loop, comment this block
//            var count = el.item.count - 1;
//            var current = Math.round(el.item.index - el.item.count / 2 - 0.5);
//
//            if (current < 0) {
//                current = count;
//            }
//            if (current > count) {
//                current = 0;
//            }
//            //to this
//            thumbs.find(".owl-item").removeClass("current").eq(current).addClass("current");
//            var onscreen = thumbs.find(".owl-item.active").length - 1;
//            var start = thumbs.find(".owl-item.active").first().index();
//            var end = thumbs.find(".owl-item.active").last().index();
//
//            if (current > end) {
//                thumbs.data("owl.carousel").to(current, 100, true);
//            }
//            if (current < start) {
//                thumbs.data("owl.carousel").to(current - onscreen, 100, true);
//            }
//        }
//
//        function syncPosition2(el) {
//            if (syncedSecondary) {
//                var number = el.item.index;
//                bigimage.data("owl.carousel").to(number, 100, true);
//            }
//        }
//
//        thumbs.on("click", ".owl-item", function (e) {
//            e.preventDefault();
//            var number = $(this).index();
//            bigimage.data("owl.carousel").to(number, 300, true);
//        });
    });
</script>
<!-- End Order Thumb Owl Carousel JS -->