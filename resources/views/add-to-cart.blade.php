<?php

use Hashids\Hashids; ?>
<?php $hashids = new Hashids(); ?>
@extends('layouts.default')
@section('css')
<link href="{{SITE_URL}}front/css/sample-page.css" rel="stylesheet" />
@stop
<script src="https://js.stripe.com/v3/"></script>
@section('content')
<div class="cart-page">
    <div class="container">
        @include('partials.alert_messages')
        @if(isset($cartData) && !empty($cartData) && count($cartData) > 0)
        <div class="row">
            <div class="left-content col-12 col-sm-12 col-lg-8">
                <div class="shopping-inner">
                    <!-- Cart Header -->
                    <div class="cart-header">
                        <h2>My Shopping Bag (<span class="crt-count">{{count($cartData)}}</span> {{count($cartData) > 1 ? 'Items' : 'Item'}}) </h2>
                        <?php
                        $totalAmount = 0;
                        $totalMRP = 0;
                        $totalDiscount = 0;
                        $coupon_code = array();
                        foreach ($cartData as $key => $value) {
                            $totalAmount += $value['is_free'] == '1' ? 0 : ($value['discount_price'] == '' ? $value['price'] : $value['discount_price']);
                            $totalMRP += $value['is_free'] == '1' ? 0 : $value['price'];
                            $totalDiscount += $value['discount_price'] == '' ? 0 : ($value['price'] - $value['discount_price']);
                            $coupon_code[$hashids->encode($value['id'])] = $value['coupon_code'];
                        }
                        ?>
                        <h2>Total: <span class="crt-price">{{ ($totalAmount > 0) ? '$'.number_format($totalAmount, 2, '.', ',') : 'FREE' }}</span></h2>
                    </div>
                    <!-- End Cart Header -->

                    <!-- Cart Items -->
                    <div class="cart-items">
                        <!-- Cart Item -->
                        @if(isset($cartData) && !empty($cartData) && count($cartData) > 0)
                        @foreach ($cartData as $key => $cart)
                        <?php $cart['cart_id'] = (isset($cart['cart_id']) ? $cart['cart_id'] : $cart['id']) ?>
                        <div class="cart-item clearfix" id="cart_item_{{$hashids->encode($cart['cart_id'])}}">
                            <div class="cart-item-inner clearfix">
                                <!-- Cart Image -->
                                <?php
                                $v_image = [];
                                if (isset($cart['design']) && $cart['design'] != '') {
                                    $v_image = json_decode($cart['design']);
                                    if (json_last_error() !== 0) {
                                        $v_image[] = $cart['design'];
                                    }
                                }
                                ?>
                                @if(isset($v_image) && !empty($v_image))
                                @foreach($v_image as $index1 => $image)
                                @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                                <?php
                                $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                                ?>
                                @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                <div class="cart-image float-left">
                                    <img class="img-fluid" src="{{$generate_url}}" width="130" alt="" />
                                </div>
                                @else

                                @endif
                                @endif
                                @endforeach
                                @endif
                                <!-- End Cart Image -->

                                <!-- Cart Content -->
                                <div class="cart-content clearfix">
                                    <div class="leftside">
                                        <h4>{{ucwords($cart['design_name'])}}</h4>
                                        <ul>
                                            <?php
                                            $d_dimensions_type = "";
                                            $d_dimensions_width = "";
                                            if ($cart['dimensions_height'] != '') {
                                                $d_dimensions_type = "Height";
                                                $d_dimensions_width = $cart['dimensions_height'];
                                            } else {
                                                $d_dimensions_type = "Width";
                                                $d_dimensions_width = $cart['dimensions_width'];
                                            }
                                            ?>
                                            <li>Design Type: {{$cart['design_type']}}</li>
                                            <li>Size: {{$d_dimensions_width .' '. $cart['dimensions_type'] .'|'. $d_dimensions_type}}</li>
                                            @if($cart['stitch_count'] != '')
                                            <li>Stich Count: {{$cart['stitch_count']}}</li>
                                            @endif
                                            @if($cart['file_type'] != '')
                                            <li>File type: {{$cart['file_type']}}</li>
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="rightside">
                                        <div class="price text-right">
                                            <span class="regular-price" id="regular_price_{{$hashids->encode($cart['cart_id'])}}">{{$cart['is_free'] == '1' ? 'Free' : ($cart['discount_price'] == '' ? "$".$cart['price'] : "$".$cart['discount_price'])}}</span>
                                            <span class="sale-price" id="sale_price_{{$hashids->encode($cart['cart_id'])}}">{{$cart['discount_price'] != '' ? "$".$cart['price'] : ''}}</span>
                                            <!--<span class="coupon-price" id="coupon_price_{{$hashids->encode($cart['cart_id'])}}"></span>-->
                                        </div>
                                        <div class="text-right">
                                            <span class="max-sale-price " id="max_sale_price_{{$hashids->encode($cart['cart_id'])}}"></span>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Cart Content -->
                            </div>
                            <!-- Cart Action -->
                            <div class="cart-item-action text-center clearfix">
                                <a href="javascript:void(0);" class="remove remove_cart_design" data-id="{{$hashids->encode($cart['cart_id'])}}">Remove</a>
                            </div>
                            <!-- End Cart Action -->
                        </div>
                        @endforeach

                        @if(count($cartData) == 1)
                        <div class="cart-item clearfix">
                            <div class="cart-item-empty-inner clearfix m-5 text-center">
                                <h6 class="empty-cart">Add more designs to it now.</h6>
                                <a class="btn btn-outline-primary" href="{{ SITE_URL.'stock-designs' }}">Shop Now</a>
                            </div>
                        </div>
                        @endif
                        @endif
                    </div>
                </div>
            </div>

            <div class="right-content col-12 col-sm-12 col-lg-4">
                <!-- Price Details -->
                <div class="price-dtails">
                    <!-- Table wrapper -->
                    <h4>Price Details (<span class="crt-count">{{count($cartData)}}</span> {{count($cartData) > 1 ? 'Items' : 'Item'}})</h4>
                    <div class="table-wrapper">
                        <table>
                            <tr class="total">
                                <th>Total MRP</th>
                                <td class="total_mrp_text">{{ ($totalMRP > 0) ? '$'.number_format($totalMRP, 2, '.', ',') : '-' }}</td>
                            </tr>
                            <tr class="discount">
                                <th>Discount on MRP</th>
                                <td class="total_disocunt_text">{{ ($totalDiscount > 0) ? '-$'.number_format($totalDiscount, 2, '.', ',') : '-' }}</td>
                            </tr>
                            <?php
                            if (isset($coupon_code) && !empty($coupon_code)) {
//                            pr($coupon_code);
                            }
                            ?>
                            @if($totalAmount > 0)
                            <tr class="coupon coupon_btn_div">
                                <th>Coupon Discount</th>
                                <td><a href="javascript:void(0);" class="coupon_btn">Apply Coupon</a></td>
                            </tr>
                            @endif
                            <tr class="discount coupon_price_div hide">
                                <th>Coupon Discount</th>
                                <td class="coupon_price"></td>
                            </tr>
                            <tr class="coupon_form hide">
                                <th><input type="text" name="coupon_name" id="coupon_name" class="form-control"></th>
                                <td>
                                    <button class="btn btn-outline-primary apply_coupon place_order_loader"><span class="coupon-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Apply</button>  
                                </td>
                            </tr>
                            <tr class="coupon_remove hide">
                                <th>Coupon (<span class="coupon_applied_text"></span>)</th>
                                <td>
                                    <a href="javascript:void(0);" class="remove_coupon text-danger place_order_loader"><span class="remove-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span> Remove</a> 
                                </td>
                            </tr>
                            <!-- <tr class="convenience">
                                <th>Convenience Fee <a href="#">Know More</a></th>
                                <td><span class="cf">$99</span> <span>FREE</span></td>
                            </tr> -->
                        </table>
                    </div>
                    <!-- End Table wrapper -->

                    <!-- Total Amount -->
                    <div class="checkout-action">
                        <input type="hidden" name="total_mrp" id="total_mrp" value="{{number_format($totalMRP, 2, '.', ',')}}">
                        <input type="hidden" name="discount_mrp" id="discount_mrp" value="{{number_format($totalDiscount, 2, '.', ',')}}">
                        <input type="hidden" name="total_price" id="total_price" value="{{number_format($totalAmount, 2, '.', ',')}}">
                        <input type="hidden" name="coupon_discount_price" id="coupon_discount_price" value="0">
                        <input type="hidden" name="coupon_code" id="coupon_code" value="">
                        <h2>Total Amount <span class="crt-price float-right">{{ ($totalAmount > 0) ? '$'.number_format($totalAmount, 2, '.', ',') : 'FREE' }}</span></h2>
                        <?php $loginClass = (auth()->guard('web')->check()) ? '' : 'login_redirect' ?>
                        @if($totalAmount > 0)
                        <a class="btn btn-primary w-100 place-cart-order {{$loginClass}}" href="javascript:void(0);">Place Order</a>
                        <a class="btn btn-primary w-100 place-simple-order hide {{$loginClass}}" href="{{SITE_URL.'save-order/cart'}}">Place Order</a>
                        @else
                        <a class="btn btn-primary w-100" href="{{SITE_URL.'save-order/cart'}} {{$loginClass}}">Place Order</a>
                        @endif
                    </div>
                    <!-- End Total Amount -->
                </div>
                <!-- End Price Details -->
            </div>
        </div>
        @else
        <div class="card text-center">
            <div class="row m-5">
                <div class="col-12 col-sm-12 col-lg-12">
                    <h5 class="page-title">Your cart is empty!</h5>
                    <p class="empty-cart">Add designs to it now.</p>
                    <a class="btn btn-outline-primary" href="{{ SITE_URL.'stock-designs' }}">Shop Now</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
<div class="payment_modals"></div>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/orders.js"></script>
<script type="text/javascript">
$(document).ready(function () {
    $(document).on('click', '.coupon_btn', function () {
        $("#coupon_name").removeAttr('style');
        $(".coupon_error").remove();
        $("#coupon_name").val('');
        $(".apply_coupon").removeAttr('disabled');
        $(".coupon-loader").addClass('hide');
        if ($('.coupon_form').hasClass('hide')) {
            $('.coupon_form').removeClass('hide');
        } else {
            $('.coupon_form').addClass('hide');
        }
    });

    $(document).on('click', '.remove_coupon', function () {
        var coupon = $("#coupon_name").val();
        var total = $("#total_price").val();
        var discount = $("#coupon_discount_price").val();
        var btn = $(this);
        $(".remove-loader").removeClass('hide');
        $(this).attr('disabled', true);
        $.ajax({
            type: "POST",
            url: SITE_URL + "remove-design-coupon",
            data: {coupon: coupon, total: total, discount: discount},
            success: function (data) {
                if (data.status == 'TRUE') {
                    $(btn).attr('disabled', false);
                    $(".remove-loader").addClass('hide');
                    if (data.totalPrice > 0) {
                        $('.place-cart-order').removeClass('hide');
                        $('.place-simple-order').addClass('hide');
                    } else {
                        $('.place-simple-order').removeClass('hide');
                        $('.place-cart-order').addClass('hide');
                    }
                    $("#coupon_code").val('');
                    $("#coupon_discount_price").val('');
                    $('.crt-price').text('$' + data.totalPrice);
                    $('.coupon_btn_div').removeClass('hide');
                    $('.coupon_price').text('');
                    $('.coupon_price_div').addClass('hide');
                    $('.coupon_form').addClass('hide');
                    $('.coupon_applied_text').text('');
                    $('.coupon_remove').addClass('hide');
                    $.each(data.designInfo, function (index, value) {
                        $("#regular_price_" + index).text('$' + value.price);
                        $("#coupon_price_" + index).text('');
                        $("#sale_price_" + index).html('');
                        $("#max_sale_price_" + index).html('');
                    });
                } else if (data.status == 'FALSE') {
                    $("#coupon_name").attr('style', 'border-bottom:solid 1px #eb1c26!important');
                    $("#coupon_name").after('<span class="coupon_error text-danger">' + data.message + '</span>')
                }
            }
        });
        return false;
    });

    $(document).on('click', '.apply_coupon', function () {
        var coupon = $("#coupon_name").val();
        var total = $("#total_price").val();
        var btn = $(this);
        $("#coupon_name").removeAttr('style');
        $(".coupon_error").remove();
        $(".coupon-loader").removeClass('hide');
        $(this).attr('disabled', true);
        if (coupon !== '') {
            $.ajax({
                type: "POST",
                url: SITE_URL + "apply-design-coupon",
                data: {coupon: coupon, total: total},
                success: function (data) {
//                    console.log(data);
//                    return false;
                    $(".coupon-loader").addClass('hide');
                    $(btn).attr('disabled', false);
                    if (data.status == 'TRUE') {
                        if (data.totalPrice > 0) {
                            $('.place-cart-order').removeClass('hide');
                            $('.place-simple-order').addClass('hide');
                        } else {
                            $('.place-simple-order').removeClass('hide');
                            $('.place-cart-order').addClass('hide');
                        }
                        $("#coupon_code").val(coupon);
                        $("#coupon_discount_price").val(data.discount);
                        $('.crt-price').text('$' + data.totalPrice);
                        $('.coupon_btn_div').addClass('hide');
                        $('.coupon_price').text('-$' + data.discount);
                        $('.coupon_price_div').removeClass('hide');
                        $('.coupon_form').addClass('hide');
                        $('.coupon_applied_text').text(coupon);
                        $('.coupon_remove').removeClass('hide');
                        $.each(data.designInfo, function (index, value) {
                            $("#regular_price_" + index).html('$' + value.discounted_amt);
                            $("#sale_price_" + index).html('<s class="text-danger">$' + value.price + '<s>');
                            $("#max_sale_price_" + index).html('<span class="font-weight-thin">(Max discount $' + value.max_discount_price + ')</span>');
//                            $("#coupon_price_" + index).text('-$' + value.discount);
                        });
                    } else if (data.status == 'FALSE') {
                        $("#coupon_name").attr('style', 'border-bottom:solid 1px #eb1c26!important');
                        $("#coupon_name").after('<span class="coupon_error text-danger">' + data.message + '</span>')
                    }
                }
            });
        } else {
            $("#coupon_name").attr('style', 'border-bottom:solid 1px #eb1c26!important');
        }
        return false;
    });

    $('#coupon_name').keyup(function () {
        $("#coupon_name").removeAttr('style');
    });

    $(document).on('click', '.remove_cart_design', function () {
        var id = $(this).attr('data-id');
        var total_price = $("#total_price").val();
        var total_mrp = $("#total_mrp").val();
        var discount_mrp = $("#discount_mrp").val();
        $(this).attr('disabled', true);
        bootbox.confirm({message: 'Are you sure you want to remove this item from cart?',
            buttons: {
                confirm: {
                    label: 'Remove',
                    className: 'btn-outline-danger'
                },
                cancel: {
                    label: 'Cancel',
                    className: 'btn-outline-primary'
                }
            },
            callback: function (confirmed) {
                if (confirmed) {
                    $.ajax({
                        type: "POST",
                        url: SITE_URL + "remove-design-to-cart/" + id,
                        data: {'total_price': total_price, 'total_mrp': total_mrp, 'discount_mrp': discount_mrp},
                        success: function (response) {
                            $('.allow-loader').addClass('hide');
                            $(this).attr('disabled', false);
                            if ($.trim(response.msg) == "TRUE") {
                                $('#cart_item_' + id).fadeOut('slow');
                                $(document).find(".crt-count").text(response.cartcount);
                                $(document).find(".counter-num").text(response.cartcount);
                                $('.crt-price').text('$' + response.total_price.toFixed(2));
                                $('.total_mrp_text').text('$' + response.total_mrp.toFixed(2));
                                $('.total_disocunt_text').text('$' + response.discount_mrp.toFixed(2));
                                $("#total_price").val(response.total_price);
                                $("#total_mrp").val(response.total_mrp);
                                $("#discount_mrp").val(response.discount_mrp);
                                setTimeout(function () {
                                    if (response.success_message !== undefined && response.success_message != '') {
                                        new Noty({
                                            text: response.success_message,
                                            type: 'success',
                                            timeout: 2000
                                        }).show();
                                    }
//                                    window.location.href = window.location.href;
                                }, 500);
                            } else if (response == 'FALSE') {
                                new Noty({
                                    text: 'Something went wrong, Please check again.',
                                    type: 'error',
                                    timeout: 2000
                                }).show();
                            } else {
//                                    window.location.href = SITE_URL + 'login';
                            }
                        }
                    });
                }
            }
        });
        return false;
    });

    $(document).on('click', '.place-cart-order', function (e) {
        if ($(this).hasClass('login_redirect')) {
            window.location.href = SITE_URL + 'login?redirect=add-to-cart';
        } else {
            $.ajax({
                type: 'GET',
                url: SITE_URL + 'order/payment-method/cart_order',
                success: function (data) {
                    if (data.error == true) {
                        $.jGrowl('Something went wrong. Try again.', {
                            header: 'Error!',
                            theme: 'bg-danger'
                        });
                    } else if (data.success) {
                        $('.payment_modals').empty();
                        $('.payment_modals').html(data.html);
                        setTimeout(function () {
                            $(document).find('#payment_method_modal').modal({
                                backdrop: 'static',
                                keyboard: false
                            });
                        }, 100);
                    }
                }
            });
        }
    });

});
</script>
@stop