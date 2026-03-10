
<div class="modal-dialog modal-sm">
    <div class="modal-content">
        <button type="button" class="close" data-dismiss="modal">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 4.82178L10.125 0.696777L11.3033 1.87511L7.17834 6.00011L11.3033 10.1251L10.125 11.3034L6 7.17844L1.875 11.3034L0.696671 10.1251L4.82167 6.00011L0.696671 1.87511L1.875 0.696777L6 4.82178Z" fill="#151515"/>
            </svg>
        </button>
        <?php
        
            $designs = [];
            
            if ($record->order_detail->quotation_images !== null && $record->order_detail->quotation_images != '') {
                $designs = json_decode($record->order_detail->quotation_images);
                if (json_last_error() !== 0) {
                    $designs[] = $record->order_detail->quotation_images;
                }
            }
            
        ?>
        <!-- Order Thumb Owl Carousel -->
        <div class="order-thumbnail-carousel">
            <!-- Big Image -->
            <div id="big" class="owl-carousel owl-theme">
                @if((isset($designs) && !empty($designs)))
                    @if(intval($record->v_order_id) > LAST_ORDER)
                        @foreach($designs as $index => $design)
                            <?php
                                $cnt = ($index >= 1) ? $index : '';
                            ?>
                            @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))
                                <?php
                                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                ?>
                                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                <?php
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                ?>
                                <div class="item">
                                    <img src="{{$generate_url }}" alt="image"/>
                                </div>
                                @endif
                            @endif
                        @endforeach
                    @else
                        @foreach($designs as $index => $design)
                            <?php
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            ?>
                            @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                                <?php
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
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
                @if((isset($designs) && !empty($designs)))
                @if(intval($record->v_order_id) > LAST_ORDER)
                    @foreach($designs as $index => $design)
                    <?php
                    $cnt = ($index >= 1) ? $index : '';
                    ?>
                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))
                        <?php
                        $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                        ?>
                        @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                        <?php
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                        ?>
                        <div class="item">
                            <img src="{{$generate_url }}" alt="image" id="customerfile" />
                        </div>
                        @endif
                        @endif
                    @endforeach
                @else
                   @foreach($designs as $index => $design)
                    <?php
                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                    ?>
                    @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                        <?php
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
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
    </div>
</div>
 <!-- Order Thumb Owl Carousel JS -->
 <script>
    $(document).ready(function () {
            var bigimage = $("#big");
            var thumbs = $("#thumbs");
            //var totalslides = 10;
            var syncedSecondary = true;
    
            bigimage
                    .owlCarousel({
                        items: 1,
                        slideSpeed: 2000,
                        nav: true,
                        autoplay: true,
                        dots: false,
                        loop: true,
                        responsiveRefreshRate: 200,
                        navText: [
                            '<i class="fa fa-chevron-left" aria-hidden="true"></i>',
                            '<i class="fa fa-chevron-right" aria-hidden="true"></i>'
                        ]
                    })
                    .on("changed.owl.carousel", syncPosition);
    
            thumbs
                    .on("initialized.owl.carousel", function () {
                        thumbs
                                .find(".owl-item")
                                .eq(0)
                                .addClass("current");
                    })
                    .owlCarousel({
                        items: 7,
                        dots: true,
                        nav: true,
                        navText: [
                            '<i class="fa fa-chevron-left" aria-hidden="true"></i>',
                            '<i class="fa fa-chevron-right" aria-hidden="true"></i>'
                        ],
                        smartSpeed: 200,
                        slideSpeed: 500,
                        slideBy: 4,
                        responsiveRefreshRate: 100
                    })
                    .on("changed.owl.carousel", syncPosition2);
    
            function syncPosition(el) {
                //if loop is set to false, then you have to uncomment the next line
                //var current = el.item.index;
    
                //to disable loop, comment this block
                var count = el.item.count - 1;
                var current = Math.round(el.item.index - el.item.count / 2 - 0.5);
    
                if (current < 0) {
                    current = count;
                }
                if (current > count) {
                    current = 0;
                }
                //to this
                thumbs
                        .find(".owl-item")
                        .removeClass("current")
                        .eq(current)
                        .addClass("current");
                var onscreen = thumbs.find(".owl-item.active").length - 1;
                var start = thumbs
                        .find(".owl-item.active")
                        .first()
                        .index();
                var end = thumbs
                        .find(".owl-item.active")
                        .last()
                        .index();
    
                if (current > end) {
                    thumbs.data("owl.carousel").to(current, 100, true);
                }
                if (current < start) {
                    thumbs.data("owl.carousel").to(current - onscreen, 100, true);
                }
            }
    
            function syncPosition2(el) {
                if (syncedSecondary) {
                    var number = el.item.index;
                    bigimage.data("owl.carousel").to(number, 100, true);
                }
            }
    
            thumbs.on("click", ".owl-item", function (e) {
                e.preventDefault();
                var number = $(this).index();
                bigimage.data("owl.carousel").to(number, 300, true);
            });
    });
        </script>
        <!-- End Order Thumb Owl Carousel JS -->