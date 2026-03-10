@extends('layouts.main')
@section('content')
<?php

use Hashids\Hashids;

$hashids = new Hashids();
?>
<script src="https://js.stripe.com/v3/"></script>
<link href="{{FRONT_ASSET_URL}}css/owl.carousel.css" rel="stylesheet" type="text/css">
<script src="{{FRONT_ASSET_URL}}js/owl.carousel.js"></script>

<div class="notification-msg">
    <div class="alert alert-dismissible my-0 {{(isset($newses[0])) || (isset($feedback[0])) ? '' : 'hide'}}" role="alert">
        <div class="container">
            <!-- Slide -->
            <div class="slide-list">
                <?php $slider_count = 0; ?>
                {{-- Notification Message --}}
                @if(isset($newses) && !empty($newses))
                @foreach($newses as $news)
                <?php $slider_count++; ?>
                <!-- Text Slide -->
                <div class="slide">
                    {!! $news->description !!}
                </div>
                <!-- End Text Slide -->
                @endforeach
                {{-- End Notification Message --}}
                @endif
                @if(isset($feedback) && !empty($feedback))
                @foreach($feedback as $index => $fb)
                {{-- @if($fb->id != $fb->feedback_id) --}}
                <!-- Text Slide -->
                <div class="slide">
                    <div class="form-group-fed d-flex align-items-center justify-content-center">
                        <p class="m-0"><b>{!! $fb->question !!}</b>:</p>
                        <form class='frm_feedback_submit formSubmit m-0 d-flex align-items-center justify-content-center' id='frm_feedback_submit_{{$hashids->encode($fb->id)}}'>
                            <input type="hidden" name="feedback_id" value="{{$hashids->encode($fb->id)}}">
                            <input type="hidden" name="feedback_submit_id" value="{{$hashids->encode($fb->feedback_submit_id)}}">
                            <?php
                            $values = json_decode($fb->mcq_values);
                            ?>
                            @if($fb->feedback_type == 'star-rating')
                            <!-- Set Rating star here..-->
                            <div class="star-rating clearfix px-2">
                                <input class="star-rating-input hide" id="star-rating-5" type="radio" name="mcq_values" value="5">
                                <label class="star-rating-ico fa fa-star-o fa-lg" for="star-rating-5" title="5 out of 5 stars"></label>
                                <input class="star-rating-input hide" id="star-rating-4" type="radio" name="mcq_values" value="4">
                                <label class="star-rating-ico fa fa-star-o fa-lg" for="star-rating-4" title="4 out of 5 stars"></label>
                                <input class="star-rating-input hide" id="star-rating-3" type="radio" name="mcq_values" value="3">
                                <label class="star-rating-ico fa fa-star-o fa-lg" for="star-rating-3" title="3 out of 5 stars"></label>
                                <input class="star-rating-input hide" id="star-rating-2" type="radio" name="mcq_values" value="2">
                                <label class="star-rating-ico fa fa-star-o fa-lg" for="star-rating-2" title="2 out of 5 stars"></label>
                                <input class="star-rating-input hide" id="star-rating-1" type="radio" name="mcq_values" value="1">
                                <label class="star-rating-ico fa fa-star-o fa-lg" for="star-rating-1" title="1 out of 5 stars"></label>
                            </div>
                            @else

                            @if(isset($values) && !empty($values))
                            <div class="form-group clearfix px-2 d-flex align-items-center justify-content-center">
                                @foreach($values as $value)
                                <div class="form-check form-check-inline">
                                    <label class="form-check-label align-items-center pr-2">
                                        <input type="{{($fb->feedback_type == 'muticheck')?'checkbox':'radio'}}" class="form-check-input-styled muticheck" name="mcq_values[]" value="{{$value}}">
                                        {{$value}}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            @endif
                            @endif
                            <button name="submit_feedback" data-id='{{$hashids->encode($fb->id)}}' class="btn btn-secondary submit_feedback legitRipple js-remove-slide feedback_button" type="submit" data-count="{{$slider_count++}}"><span class='feedback_loader hide'><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Submit</button>
                        </form>
                    </div>
                </div>
                <!-- End Text Slide -->
                {{-- @endif --}}
                @endforeach
                @endif
            </div>
            <!-- End Slide -->
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/></svg></button>
    </div>
</div>

<div class="content dashboard-page monthly-count-order-added">
    <!-- Dashboard -->
    <div class="container">
        <div class="row left-right-sidebar">
            <!-- Left Sidebar -->
            {{-- section width --}}
            {{-- @if((isset($Messages) && !empty($Messages)) || (isset($DefaultMessages) && !empty($DefaultMessages)))
                    @foreach($DefaultMessages as $val)
                    @if($val['orders'] > 0 && $val['customer_id'] == auth()->guard('web')->user()->id)
                    @if($val['image']!='' && $val['image']!=null)
                    @endif
                    @endif
                    @endforeach

                    @foreach($Messages as $val)
                    @if($val['image']!='' && $val['image']!=null)
                    @endif
                    @endforeach
            @endif --}}
            {{-- section width end --}}
            {{-- @if($right_sidebar_show == "Show") --}}
            <div class="col-12 col-lg-8 left-side">
                {{-- @else --}}
                {{-- <div class="col-12 col-lg-12 left-side"> --}}
                {{-- @endif --}}
                <!-- Oder Counter Box -->
                @include('partials.alert_messages')
                @if(auth()->guard('web')->user()->e_allow_monthly_payment == '0')
                <div class="row no-gutters order-count-div mx-0">
                    <div class="col-12 col-sm-6 col-md-6 px-0">
                        <div class="card holder-box embroidery-order" id='ready-orders'>
                            <a href="{{ SITE_URL }}place-order">Place digitizing order</a>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 px-0">
                        <div class="card holder-box vector-order" id='in-process-orders'>
                            <a href="{{ SITE_URL }}vector-art-place-order">Place vector art order</a>
                        </div>
                    </div>
                </div>
                @else
                <div class="row order-count-div new-order-count">
                    <div class="col-12 col-sm-5 col-md-5">
                        <div class="place-order-list">
                            <div class="row no-gutters">
                                <div class="col-12 col-sm-12 col-md-12">
                                    <div class="card holder-box embroidery-order" id='ready-orders'>
                                        <a href="{{ SITE_URL }}place-order">Place digitizing order</a>
                                    </div>
                                </div>
                            </div>

                            <div class="row no-gutters">
                                <div class="col-12 col-sm-12 col-md-12">
                                    <div class="card holder-box monthly-vector-order" id='in-process-orders'>
                                        <a href="{{ SITE_URL }}vector-art-place-order">Place vector art order</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-7 col-md-7">
                        <div class="card holder-box monthly-div" id='monthly-process-orders'>
                            <h5>
                                <span class="order-date">{{(auth()->guard('web')->user()->payment_duration == 'monthly') ? date("M-Y", strtotime("-1 months", strtotime(auth()->guard('web')->user()->next_payment_date))) : date("d M", strtotime("-1 week", strtotime(auth()->guard('web')->user()->next_payment_date))) . ' - ' . date("d M", strtotime(auth()->guard('web')->user()->next_payment_date))}} 
                                    @if($paymentReceived == '1')
                                    <span class="badge badge-red declined m-0">Declined</span>
                                    @endif
                                </span>                            

                                @if($paymentReceived == '1')
                                <div class="acition-btn">
                                    <a class="float-right view-report-link" href="{{$invoice_generate_url}}" target="_blank">View Report</a>
                                </div>                               
                                @endif
                            </h5>

                            <div class="total-order w-100">
                                <p><a href="#order_monthly_payment" data-toggle="modal" id="order_monthly_payment_popup">Total Orders : {{$totalOrders}}</a><br/>Total Amount : ${{$orderTotal}}</p>
                                @if($paymentReceived == '1')
                                <a class="btn btn-primary float-right ml-2 buy-now-btn monthly_payment_failed" href="javascript:void(0);">Pay Now</a>
                                @elseif($isPaymentAvailable == '1')
                                <a class="btn btn-primary float-right ml-2 buy-now-btn monthly_payment_available" href="javascript:void(0);">Pay Now</a>
                                @endif  
                            </div>

                            <div class="date-view-order">
                                <span class="float-left">
                                    @if(isset($totalOrders) && $totalOrders>0)
                                    Due Date: {{date("d M Y", strtotime(auth()->guard('web')->user()->next_payment_date))}}
                                    @endif
                                </span>
                                <span class="float-right"><a class="float-right" href="{{SITE_URL.'payment-details'}}">View All Report</a></span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                <!-- End Oder Counter Box -->
                <?php
                $expire = 0;
                if (isset($promocode) && !empty($promocode)) {
                    if ($promocode->d_expiry_date == '' || $promocode->d_expiry_date >= $start_date) {
                        $expire = 1;
                    }
                }
                ?>
                <input type="hidden" class="form-check-input-styled-primary" id="sampling_promocode" name="sampling_promocode" value="{{(isset($promocode) && !empty($promocode)) ? $promocode->e_is_fixed : ''}}" />
                <input type="hidden" class="form-check-input-styled-primary" id="promocode_expire" name="promocode_expire" value="{{$expire}}" />
                <input type="hidden" class="form-check-input-styled-primary" id="promocode_id" name="promocode_id" value="{{(isset($promocode) && !empty($promocode)) ? $promocode->id : ''}}" />
                <input type="hidden" class="form-check-input-styled-primary" id="monthly_payment_allow" name="monthly_payment_allow" value="" />
                <input type="hidden" class="form-check-input-styled-primary" id="monthly_payment_default_card" name="monthly_payment_default_card" value="" />
                <input type="hidden" class="form-check-input-styled-primary" id="manual_payment_allow" name="manual_payment_allow" value="" />
                <!-- Order Table -->
                <div class="card table-last updated-order-tbl">
                    <div class="card-header">
                        <span><h5 class="card-title">Last 5 updated orders</h5>
                            <!--<span class="card-title float-right">MemberID : {{auth()->guard('web')->user()->v_cust_id}}</span>-->
                            <span class="card-title float-right view_all_order hide"><a href='{{ SITE_URL }}orders' class="">View all orders</a></span>
                    </div>
                    <div class="updated-order-table scrollbar-inner">
                        <table class="table" id="updated_order_datatable">
                            <thead>
                                <tr>
                                    <th class="order no-sort">ORDER #</th>
                                    <th class="design-img no-sort">DESIGN</th>
                                    <th class="name no-sort">NAME</th>
                                    <th class="statuss no-sort">STATUS</th>
                                    <th class="action no-sort">ACTIONS</th>
                                    <th class="updates no-sort">UPDATES</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- End Order Table -->
            </div>
            <!-- End Left Sidebar -->

            <!-- Right Sidebar -->
            {{-- @if($right_sidebar_show == "Show") --}}
            @if((isset($Messages) && !empty($Messages)) || (isset($DefaultMessages) && !empty($DefaultMessages)))
            <div class="col-12 col-lg-4 right-side">
                <div class="card dashboard-slider-slick">
                    @foreach($DefaultMessages as $val)
                    @if($val['orders'] > 0 && $val['customer_id'] == auth()->guard('web')->user()->id)
                    @if($val['image']!='' && $val['image']!=null)
                    <?php
                    $default_generate_url = '';
                    $generate_url = '';
                    ?>
                    @if(Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH.'/'.$val['image']))
                    <?php
                    $default_generate_url = \App\Http\Controllers\AuthenticateController::getURI($val['image'], 'message');
                    ?>
                    @endif
                    @endif
                    <?php $description = str_replace('[CUSTOMER_NAME]', auth()->guard('web')->user()->v_firstname . ' ' . auth()->guard('web')->user()->v_lastname, $val['description']) ?>
                    @if($val['type']==1)
                    <div class="card content-boxs">
                        <p>{{$description}}</p>
                        <!--<a href="#">CLICK HERE</a>-->
                    </div>
                    @elseif($val['type']==2)
                    @if($val['image_link'] != '')
                    <a href="{{$val['image_link']}}" target="_blank">
                        @endif
                        <div class="card content-boxs dog-img">
                            <img src="{{$default_generate_url}}" alt="" width='100px'>
                        </div>
                        @if($val['image_link'] != '')
                    </a>
                    @endif
                    @elseif($val['type']==3)
                    @if($val['image_place']=='left')
                    <div class="card content-boxs dog-img">
                        <div class="imge">
                            <img src="{{$default_generate_url}}" alt="">
                        </div>
                        <div class="img-detail">
                            <p>{{$description}}</p>
                            <!--<a href="#">CLICK HERE</a>-->
                        </div>
                    </div>
                    @elseif($val['image_place']=='right')
                    <div class="card content-boxs dog-img">
                        <div class="img-detail">
                            <p>{{$description}}</p>
                            <!--<a href="#">CLICK HERE</a>-->
                        </div>
                        <div class="imge">
                            <img src="{{$default_generate_url}}" alt="">
                        </div>
                    </div>
                    @endif
                    @endif
                    @endif
                    @endforeach

                    @foreach($Messages as $val)
                    @if($val['image']!='' && $val['image']!=null)
                    <?php $generate_url = '' ?>
                    @if(Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH.'/'.$val['image']))
                    <?php
                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($val['image'], 'message');
                    ?>
                    @endif
                    @endif
                    <?php $description = str_replace('[CUSTOMER_NAME]', auth()->guard('web')->user()->v_firstname . ' ' . auth()->guard('web')->user()->v_lastname, $val['description']) ?>
                    @if($val['type']==1)
                    <div class="card content-boxs">
                        <p>{{$description}}</p>
                        <!--<a href="#">CLICK HERE</a>-->
                    </div>
                    @elseif($val['type']==2)
                    @if($val['image_link'] != '')
                    <a href="{{$val['image_link']}}" target="_blank">
                        @endif
                        <div class="card content-boxs dog-img">
                            <img src="{{$generate_url}}" alt="" width='100px'>
                        </div>
                        @if($val['image_link'] != '')
                    </a>
                    @endif
                    @elseif($val['type']==3)
                    @if($val['image_place']=='left')
                    <div class="card content-boxs dog-img">
                        <div class="imge">
                            <img src="{{$generate_url}}" alt="">
                        </div>
                        <div class="img-detail">
                            <p>{{$description}}</p>
                            <!--<a href="#">CLICK HERE</a>-->
                        </div>
                    </div>
                    @elseif($val['image_place']=='right')
                    <div class="card content-boxs dog-img">
                        <div class="img-detail">
                            <p>{{$description}}</p>
                            <!--<a href="#">CLICK HERE</a>-->
                        </div>
                        <div class="imge">
                            <img src="{{$generate_url}}" alt="">
                        </div>
                    </div>
                    @endif
                    @endif
                    @endforeach
                </div>
            </div>
            @endif
            {{-- @endif --}}
            <!-- End Right Sidebar -->
        </div>

        <!-- Social Link -->
        <div class="row bottom-social">
            <div class="col-12 col-md-12">
                <ul>
                    <li><a href="https://www.instagram.com/melcodigitizer" target="_blank">Instagram</a></li>
                    <li><a href="https://www.facebook.com/melcodigitizer.usa" target="_blank">Facebook</a></li>
                    <li><a href="{{SITE_URL}}contact-us" target="_blank">Contact us</a></li>
                    <li><a href="#" target="_blank">Feedback</a></li>
                </ul>
            </div>
        </div>
        <!-- End Social Link -->

    </div>
    <!-- End Dashboard -->
</div>

@include('partials.modal')
@include('partials.monthly-order-list-modal')
<div class="payment_modals"></div>

@if($auto == '1')
<script>
$(window).on("load", function () {
    $('.monthly_payment_available').trigger('click');
});
</script>
@endif

<script>
    $(document).ready(function () {
        $(".order-thumbnail-popup").empty();
        $(document).on('click', '.order-image-thumbnail-carousel', function (e) {
            e.preventDefault();
            console.log('here carousel');
            var url = '{{ SITE_URL }}order/order-image-carousel-ajax';
            var token = '<?php echo csrf_token() ?>';
            var order_id = $(this).attr('data-id');
            $.ajax({
                type: 'POST',
                url: url,
                data: {_token: token, order_id: order_id},
                success: function (data) {
                    if (data != null) {
                        if ($('.order-thumbnail-popup').is(':empty')) {
                            $(".order-thumbnail-popup").html(data);
                            setTimeout(function () {
                                var bigimage = $("#big");
                                var thumbs = $("#thumbs");

                                //var totalslides = 10;
                                var syncedSecondary = true;

                                bigimage.owlCarousel({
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
                                }).on("changed.owl.carousel", syncPosition);

                                thumbs.on("initialized.owl.carousel", function () {
                                    thumbs.find(".owl-item").eq(0).addClass("current");
                                }).owlCarousel({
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
                                }).on("changed.owl.carousel", syncPosition2);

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
                                    thumbs.find(".owl-item").removeClass("current").eq(current).addClass("current");
                                    var onscreen = thumbs.find(".owl-item.active").length - 1;
                                    var start = thumbs.find(".owl-item.active").first().index();
                                    var end = thumbs.find(".owl-item.active").last().index();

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
                            }, 100);
                        }
                        //$(".order-number-popup").modal('show');
                    }
                }
            });
        });

    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        if ('<?php echo auth()->guard("web")->user()->is_first_time_login ?>' == '1') {
            $(document).find('#confirm_email').modal({
                backdrop: 'static',
                keyboard: false
            });
        }
        $(document).on('click', '.order-detail-ajax', function (e) {
            $(".order-number-popup").empty();
            e.preventDefault();
            var url = '{{ SITE_URL }}order/order-detail-ajax';
            var token = '<?php echo csrf_token() ?>';
            var order_id = $(this).attr('data-id');
            $.ajax({
                type: 'POST',
                url: url,
                data: {_token: token, order_id: order_id},
                success: function (data) {
                    if (data != null) {
                        if ($('.order-number-popup').is(':empty')) {
                            $(".order-number-popup").html(data);
                        }
                        //$(".order-number-popup").modal('show');
                    }
                }
            });
        });

        $(document).on('hidden.bs.modal', '#order_detail_popup, #order-image-thumbnail-carousel-main', function () {
            $(".order-number-popup").empty();
            $(".order-thumbnail-popup").empty();
        });
    });
</script>

<script>
    // var slideIndex = 0;
    // console.log(slideIndex);
    $('.notificationlink').click(function (e) {
        $('#notificationPopup').toggleClass('toggled');
        e.preventDefault();
    });
    $('.notification-msg .slide-list').slick({
        dots: false,
        arrows: false,
        infinite: true,
        fade: true,
        speed: 500,
        cssEase: 'ease-in-out',
        touchThreshold: 100,
        slidesToShow: 1,
        slidesToScroll: 1,
        // boolean: false,
        autoplay: true,
        autoplaySpeed: 4000,
        adaptiveHeight: true,
        pauseOnHover: true,
        pauseOnFocus: true
    });
    $('.form-check-input-styled').uniform({
        wrapperClass: 'border-danger-600 text-danger-800'
    });

    $(document).find('.submit_feedback').click(function (e) {

        e.preventDefault();
        id = $(this).attr('data-id');
        count = $(this).attr('data-count');
        var formData = $("#frm_feedback_submit_" + id).serializeArray();
        // return false;
        $.ajax({
            type: 'POST',
            url: SITE_URL + 'feedback/answer',
            data: formData,
            success: function (data) {
                if ($.trim(data) == 'TRUE') {
                    $('.notification-msg .slide-list').slick('slickRemove', count);
                    $(document).find('.feedback_button').each(function (i, v) {
                        // console.log($(this).attr('data-count'));
                        var slideCount = $(this).attr('data-count');
                        if (count <= slideCount) {
                            $(this).attr('data-count', (slideCount - 1));
                        }
                    });
                    if (!$('.notification-msg .slide-list .draggable .slick-track .slide').hasClass("slick-slide")) {
                        $('.alert-dismissible').hide();
                        // console.log("not available");
                    }
                    new Noty({
                        text: 'Thank you for your feedback.',
                        type: 'success',
                        timeout: 10000
                    }).show();
                } else {
                    new Noty({
                        text: 'Please try again later',
                        type: 'error',
                        timeout: 10000
                    }).show();
                }
            }
        });
    });

    $(document).ready(function () {
        $('#edit-email').click(function () {
            $('.edit-email-span').addClass('hide');
            $('a.edit-email').addClass('hide');
            $('.edit-email-input').removeClass('hide');
            $('#close-email-input').removeClass('hide');
        });

        $('#close-email-input').click(function () {
            $('.edit-email-span').removeClass('hide');
            $('a.edit-email').removeClass('hide');
            $('.edit-email-input').addClass('hide');
            $('#close-email-input').addClass('hide');
        });

        $('#edit-name').click(function () {
            $('.edit-name-span').addClass('hide');
            $('#name_error').removeClass('hide');
            $('a.edit-name').addClass('hide');
            $('.edit-name-input').removeClass('hide');
            $('#close-name-input').removeClass('hide');
        });

        $('#close-name-input').click(function () {
            $('.edit-name-span').removeClass('hide');
            $('#name_error').addClass('hide');
            $('a.edit-name').removeClass('hide');
            $('.edit-name-input').addClass('hide');
            $('#close-name-input').addClass('hide');
        });

        $('#frmConfirmEmail').submit(function () {
            event.preventDefault();
            if (form_valid('#frmConfirmEmail')) {
                var formData = new FormData($('#frmConfirmEmail')[0]);
                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: SITE_URL + 'change-email',
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    timeout: 600000,
                    success: function (data) {
                        if ($.trim(data) == 'TRUE') {
                            new Noty({
                                text: 'Details changed.',
                                type: 'success',
                                timeout: 10000
                            }).show();
                            $(document).find('#confirm_email').modal('toggle');
                        } else if ($.trim(data) == 'FALSE') {
                            new Noty({
                                text: 'Please try again later.',
                                type: 'error',
                                timeout: 10000
                            }).show();
                            $(document).find('#confirm_email').modal('toggle');
                        } else if ($.trim(data) == 'Changed') {
                            $(document).find('#confirm_email').modal('toggle');
                        } else if ($.trim(data) == 'ERROR_UNIQUE') {
                            new Noty({
                                text: 'Email already exits.',
                                type: 'error',
                                timeout: 10000
                            }).show();
                        }
                        // return false;
                    }
                });
            }
            // console.log("called");
        });
    });
</script>

<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/quotations.js"></script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/dashboard.js"></script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/orders.js"></script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/my-orders.js"></script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/order-monthly-payment.js"></script>
@stop

