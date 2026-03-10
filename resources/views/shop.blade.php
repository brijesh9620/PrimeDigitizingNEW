<?php

use Hashids\Hashids; ?>
<?php $hashids = new Hashids(); ?>
@extends('layouts.default')
@section('css')
<link href="{{SITE_URL}}front/css/sample-page.css" rel="stylesheet" />
@stop
@section('js')
<script src="{{SITE_URL}}front/js/plugins/forms/selects/bootstrap_multiselect.js"></script>
@stop
@section('content')


<div class="shop-page pricing-page page-content">
    <div class="sticky-boxs">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="heading">
                        <h2>Stock Designs</h2>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                {{-- <div class="col-12 col-md-3 col-lg-4">
                    <div class="heading">
                        <h2>Stock Designs</h2>
                    </div>
                </div> --}}
                <!-- Shop page filter -->
                <div class="col-12 col-md-12 col-lg-12">
                    <h4 class="titleOnClick d-sm-none">Stock Designs</h4>
                    <ul class="shop-select-filter d-flex flex-wrap justify-content-end">
                        <li class="search">
                            <div class="input-group">
                                <?php
                                $search_value = '';
                                if (isset($data['search']) && $data['search'] != '') {
                                    $search_value = $data['search'];
                                }
                                ?>
                                <input type="text" name="search_product" id="search_product" class="form-control input-icon" placeholder="Search" value="{{$search_value}}" >
                                <div class="input-group-prepend"><button type="submit" class="input-group-text fa fa-search search_product_button"></button></div>
                            </div>
                        </li>
                        <li>
                            <select class="form-control multiselect-onchange-notice filter_design" id="design_category" multiple="multiple" data-fouc data-value="Category">
                                @if(isset($categories) && !empty($categories))
                                <?php
//                                $selected_value = $selected_text = 'All';
                                $getCat = [];
                                if (isset($data['category']) && $data['category'] != '') {
                                    $getCat = explode(',', $data['category']);
//                                    if (isset($getCat) && !empty($getCat)) {
//                                        foreach ($getCat as $key => $cat) {
//                                            $selected_text = $categories[$cat];
//                                            $selected_value = (($data['category'] != 'All') ? 'All' : (isset($cat) ? $cat : 'All'));
//                                        }
//                                    }
                                }
                                ?>
                                <!--<option value="{{--$selected_value--}}" selected="selected">Category: {{--$selected_text--}}</option>-->
                                <!--<option value="All" selected="selected">Category: All</option>-->
                                @foreach($categories as $key=>$cat)
                                <option value="{{$key}}" <?php echo (isset($getCat) && !empty($getCat) && in_array($key, $getCat)) ? 'selected="selected"' : '' ?>>{{$cat}}</option>
                                @endforeach
                                @endif
                            </select>
                        </li>

                        <li>
                            <select id="design_size" class="filter_design form-control multiselect-size" data-value="Size" multiple="multiple" data-fouc>
                                <?php
//                                $selected_value = 'All';
                                $getSizes = [];
                                if (isset($data['size']) && $data['size'] != '') {
                                    $getSizes = explode(',', $data['size']);
//                                    $selected_value = $data['size'];
                                }
                                ?>
                                <!--<option value="{{--$selected_value--}}" selected="selected">Size: {{--$selected_value--}} Inches</option>-->
                                <!--<option value="All">All</option>-->
                                <option value="1-2" <?php echo (isset($getSizes) && !empty($getSizes) && in_array('1-2', $getSizes)) ? 'selected="selected"' : '' ?>>1-2 Inches</option>
                                <option value="3-4" <?php echo (isset($getSizes) && !empty($getSizes) && in_array('3-4', $getSizes)) ? 'selected="selected"' : '' ?>>3-4 Inches</option>
                                <option value="5-6" <?php echo (isset($getSizes) && !empty($getSizes) && in_array('5-6', $getSizes)) ? 'selected="selected"' : '' ?>>5-6 Inches</option>
                                <option value="7-8" <?php echo (isset($getSizes) && !empty($getSizes) && in_array('7-8', $getSizes)) ? 'selected="selected"' : '' ?>>7-8 Inches</option>
                                <option value="9-10" <?php echo (isset($getSizes) && !empty($getSizes) && in_array('9-10', $getSizes)) ? 'selected="selected"' : '' ?>>9-10 Inches</option>
                                <option value="10+" <?php echo (isset($getSizes) && !empty($getSizes) && in_array('10+', $getSizes)) ? 'selected="selected"' : '' ?>>10+ Inches</option>
                            </select> 
                        </li>

                        <li>
                            <select id="design_type" class="filter_design form-control multiselect-type" multiple="multiple" data-fouc data-value="Design type">
                                <?php
//                                $selected_value = 'All';
                                $getTypes = [];
                                if (isset($data['design_type']) && $data['design_type'] != '') {
                                    $getTypes = explode(',', $data['design_type']);
//                                    $selected_value = $data['design_type'];
                                }
                                ?>
                                <!--<option value="{{--$selected_value--}}" selected="selected">Design type: {{--$selected_value--}}</option>-->
                                <!--<option value="All">All</option>-->
                                <option value="Embroidery" <?php echo (isset($getTypes) && !empty($getTypes) && in_array('Embroidery', $getTypes)) ? 'selected="selected"' : '' ?>>Embroidery</option>
                                <option value="Vector Art" <?php echo (isset($getTypes) && !empty($getTypes) && in_array('Vector Art', $getTypes)) ? 'selected="selected"' : '' ?>>Vector Art</option>
                            </select> 
                        </li>
                        <li>
                            <select id="payment" class="filter_design form-control multiselect-payment" multiple="multiple" data-fouc data-value="Payment">
                                <?php
//                                $selected_value = 'All';
                                $getPayment = [];
                                if (isset($data['payment']) && $data['payment'] != '') {
                                    $getPayment = explode(',', $data['payment']);
//                                    $selected_value = $data['payment'];
                                }
                                ?>
                                <!--<option value="{{--$selected_value--}}" selected="selected">Payment: {{--$selected_value--}}</option>-->
                                <!--<option value="All">All</option>-->
                                <option value="Paid" <?php echo (isset($getPayment) && !empty($getPayment) && in_array('Paid', $getPayment)) ? 'selected="selected"' : '' ?>>Paid</option>
                                <option value="Free" <?php echo (isset($getPayment) && !empty($getPayment) && in_array('Free', $getPayment)) ? 'selected="selected"' : '' ?>>Free</option>
                            </select>
                        </li>
                        <li>
                            <select id="sort_by" class="filter_design" data-value="Sort by">
                                <?php
                                $selected_value = '';
                                $selected_text = 'Default';
                                if (isset($data['sort_by']) && $data['sort_by'] != '') {
                                    $selected_value = $selected_text = $data['sort_by'];
                                }
                                ?>
                                <option value="{{$selected_value}}" selected="selected">Sort by: {{$selected_text}}</option>
                                <option value="">Sort by: Default</option>
                                <option value="Price Low to high">Price: Low to high</option>
                                <option value="Price High to low">Price: High to low</option>
                                <option value="Name A to Z">Name: A to Z</option>
                                <option value="Name Z to A">Name: Z to A</option>
                            </select>
                        </li>
                    </ul>
                </div>
                <!-- End Shop page filter -->
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tab-section" id="art_sample_list">
                    <div class="tab-content-block">
                        <div class="loading hide">Loading&#8230;</div> 
                        <div id="embroidery-design" class="tab-container">
                            <div class="gallery-section picDisplay">
                                @if(isset($designs) && !empty($designs) && count($designs) > 0)
                                @foreach ($designs as $key => $value)
                                <div class="pricing-block" bis_skin_checked="1">
                                    <!--                                            <h5>
                                                                                    {{-- {{$value->design_name}} --}}
                                                                                </h5>-->
                                    <div class="content" bis_skin_checked="1">
                                        <?php
                                        $v_image = [];
                                        if (isset($value['design']) && $value['design'] != '') {
                                            $v_image = json_decode($value['design']);
                                            if (json_last_error() !== 0) {
                                                $v_image[] = $value['design'];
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
                                        <a class="pricing-img" href="javascript:void(0);">
                                            <img src="{{$generate_url}}" alt="">
                                        </a>
                                        @else

                                        @endif
                                        @endif
                                        @endforeach
                                        @endif
                                        <div class="pricing-ctnt" bis_skin_checked="1">
                                            <ul>
                                                <?php
                                                $d_dimensions_type = "";
                                                $d_dimensions_width = "";
                                                if ($value['dimensions_height'] != '') {
                                                    $d_dimensions_type = "Height";
                                                    $d_dimensions_width = $value['dimensions_height'];
                                                } else {
                                                    $d_dimensions_type = "Width";
                                                    $d_dimensions_width = $value['dimensions_width'];
                                                }
                                                ?>
                                                <li><strong>Size:</strong> {{$d_dimensions_width .' '. $value['dimensions_type'] .'|'. $d_dimensions_type}}</li>
                                                @if($value['stitch_count'] != '')
                                                <li><strong>Stich Count:</strong> {{$value['stitch_count']}}</li>
                                                @endif
                                                @if($value['design_category_text'] != '')
                                                <li><strong>Design Category:</strong> {{$value['design_category_text']}}</li>
                                                @endif
                                                @if($value['file_type_text'] != '')
                                                <li><strong>File type:</strong> {{$value['file_type_text']}}</li>
                                                @endif
                                                {{-- <div class="pricing-ctnt" bis_skin_checked="1">
                                                    <ul>
                                                        ?>
                                                <li><strong>Size:</strong> {{$d_dimensions_width .' '. $value['dimensions_type'] .'|'. $d_dimensions_type}}</li>
                                                @if($value['stitch_count'] != '')
                                                <li><strong>Stich Count:</strong> {{$value['stitch_count']}}</li>
                                                @endif
                                                @if($value['file_type'] != '')
                                                <li><strong>File type:</strong> {{$value['file_type']}}</li>
                                                @endif
                                            </ul>
                                        </div> --}}
                                        <!--</div>-->
                                        </ul>
                                    </div>
                                </div>
                                <!--<h5>{{$value->design_name}}</h5>-->
                                <h4 class="inner-detail clearfix">
                                    <div class="clearfix_design_name_price">
                                        <div class="clearfix_design_name">{{$value->design_name}}</div>
                                        <span class="float-left"><?php
                                            $price = '';
                                            if ($value['is_free'] == '1') {
                                                $price = 'Free';
                                            } elseif ($value['discount_price'] == '' && $value['discount_price'] == null) {
                                                $price = "$" . $value['price'];
                                            } else {
                                                $price = "$" . $value['discount_price'] . "<s class='text-danger'>$" . $value['price'] . '</s>';
                                            }
                                            echo $price;
                                            ?>
                                        </span>
                                    </div>
                                    <!-- badge badge-primary (Added text) TO btn btn-secondary  -->
                                    <!--in_array($hashids->encode($value['id']), $cartId)-->
                                    @if(isset($cartId) && !empty($cartId) && (false !== $key = array_search($hashids->encode($value['id']), $cartId)))
                                    <?php $removeId = (auth()->guard('web')->check()) ? $key : $hashids->encode($value['id']); ?>
                                    <span class="btn btn-outline-danger float-right remove_cart_design" data-id="{{$removeId}}">Remove</span>
                                    <span class="float-right hide" id="add_btn_{{$hashids->encode($value['id'])}}"><a href="javascript:void(0);" class="btn btn-secondary add_to_cart place_order_loader" data-id="{{$hashids->encode($value['id'])}}">
                                            <span class="add_to_cart_loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span> Add to cart</a></span>
                                    @else
                                    <span class="btn btn-outline-danger float-right remove_cart_design added_text_{{$hashids->encode($value['id'])}} hide" data-id="{{$hashids->encode($value['id'])}}" >Remove</span>
                                    <span class="float-right" id="add_btn_{{$hashids->encode($value['id'])}}"><a href="javascript:void(0);" class="btn btn-secondary add_to_cart place_order_loader" data-id="{{$hashids->encode($value['id'])}}">
                                            <span class="add_to_cart_loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span> Add to cart</a></span>
                                    @endif
                                </h4>
                            </div>
                            @endforeach
                            @else 
                            <p class="text-center">No records found!</p>
                            @endif
                        </div>
                    </div>
                    <span class="shop-page-view-more-span">Viewing {{ $desginCount >= 12 ? '12' : $desginCount}} of {{$desginCount}} results.</span>
                    @if (count($designs) > 0 && $desginCount > LOAD_MORE)
                    <div class="row mb-3">
                        <div class="col-12 text-center">
                            <a href="javascript:void(0)" id="loadMore" class="load-more-btn btn btn-secondary">Loading more</a>
                        </div>
                    </div> 
                    @endif
                    <!-- <div id="artwork-design" class="tab-container" style="display: none;">
                        <div class="gallery-section">
                            <div class="pricing-block" bis_skin_checked="1">
                                <h5>
                                    Design Name
                                </h5>
                                <div class="content" bis_skin_checked="1">
                                    <a class="pricing-img" href="javascript:void(0);">
                                        <img src="http://primedigitizing.s3.us-west-1.amazonaws.com/files/price_files/XLfot_c242558ad7efd373620ff9d220aad951.jpg?X-Amz-Content-Sha256=UNSIGNED-PAYLOAD&amp;X-Amz-Algorithm=AWS4-HMAC-SHA256&amp;X-Amz-Credential=AKIAYOSUGSXSFQAIXQOH%2F20210614%2Fus-west-1%2Fs3%2Faws4_request&amp;X-Amz-Date=20210614T090034Z&amp;X-Amz-SignedHeaders=host&amp;X-Amz-Expires=518400&amp;X-Amz-Signature=ed8c240414add1f5be78961f3e5d32e90ee68ca82c4835ace7072d36fe599db9" alt="">
                                    </a>
                                    <div class="pricing-ctnt" bis_skin_checked="1">
                                        <ul>
                                            <li>Size: 4inch | width</li>
                                            <li>Stitch Count: 12000</li>
                                            <li>File type: Melco, etc</li>
                                        </ul>
                                    </div>
                                </div>
                                <h5>
                                    <span>$45</span>
                                    <span class="text-right"><a href="" class="btn btn-primary add_to_cart">Add to cart</a></span>
                                </h5>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<style>
    .filter_design option:first-child {
        display: none;
    }
</style>
<script type="text/javascript">
$(document).ready(function () {

    var lastId = $(document).find('.pricing-block').length;
    var action = 'active';
    if (lastId > 11) {
        var action = 'inactive';
    }

    $(window).scroll(function () {
        if ($(window).scrollTop() + $(window).height() > $(document).find("#loadMore").height() && action == 'inactive')
        {
            action = 'active';
            var lastId = $(document).find('.pricing-block').length;
            setTimeout(function () {
                load_more_data(lastId);
            }, 1000);
        }
    });
    function load_more_data(index) {
        $(".loading").removeClass('hide');
//        var status = $('#payment').val();
//        var category = $('#design_type').val();
        var payment = $('.multiselect-payment').val() || [];
        var status = payment.join(',');
        var type = $('.multiselect-type').val() || [];
        var category = type.join(',');
        var search = $('#search_product').val();
        var sort = $('#sort_by').val();
//        var size = $('#design_size').val();
        var sizes = $('.multiselect-size').val() || [];
        var size = sizes.join(',');
        var categories = $('.multiselect-onchange-notice').val() || [];
        var design_category = categories.join(',');
        $.ajax({
            url: SITE_URL + 'load-more-design',
            type: "get",
            data: {
                'lastcount': index,
                'category': category,
                'status': status,
                'design_category': design_category,
                'sort': sort,
                'size': size,
                'search': search
            },
            success: function (data) {
                $(".loading").addClass('hide');
                $('#loadMore').removeAttr('disabled');
                $('#loadMore').text('Loading more');
                if (data.status == 'FALSE') {
                    $('<p style="width: 280px;">' + data.message + '</p>').appendTo('body').modal();
                    action = 'active';
                } else if (data.status == 'TRUE') {
                    $('.picDisplay').append(data.next);
                    $('.shop-page-view-more-span').text('Viewing ' + $('.pricing-block').length + ' of ' + data.design_count + ' results.')
                    action = 'inactive';
                    if (data.design_count <= (parseInt(index) + parseInt(data.offset))) {
                        $('#loadMore').addClass('hide');
                        action = 'active';
                    }
                } else if (data.status == 'NO') {
                    $('#loadMore').addClass('hide');
                    action = 'active';
                }

            }
        });
    }

    $(".filter_design").on('change', function (event) {
        if ($(this).attr('id') == 'design_category') {
            $('#' + $(this).attr('id') + ' > option:first-child').text($(this).attr('data-value') + ': ' + $('#' + $(this).attr('id') + ' option:selected').text());
            var category_values = $('.multiselect-onchange-notice').val() || [];
            var value = category_values.join(',');
//            var value = $(this).val();
        } else if ($(this).attr('id') == 'design_size') {
            var inches = ' Inches';
            if ($(this).val() == 'All') {
                inches = '';
            }
//            $('#' + $(this).attr('id') + ' > option:first-child').text($(this).attr('data-value') + ': ' + $(this).val() + inches);
//            var value = $(this).val();
            var size_values = $('.multiselect-size').val() || [];
            var value = size_values.join(',');
        } else {
            $('#' + $(this).attr('id') + ' > option:first-child').text($(this).attr('data-value') + ': ' + $(this).val());
            var value = $(this).val();
        }
        var index = '0';
        var offset = $('.pricing-block').length;
//        var status = $('#payment').val();
//        var category = $('#design_type').val();
        var payment = $('.multiselect-payment').val() || [];
        var status = payment.join(',');
        var type = $('.multiselect-type').val() || [];
        var category = type.join(',');
        var search = $('#search_product').val();
        var sort = $('#sort_by').val();
//        var size = $('#design_size').val();
        var sizes = $('.multiselect-size').val() || [];
        var size = sizes.join(',');
        var categories = $('.multiselect-onchange-notice').val() || [];
        var design_category = categories.join(',');
        var astatus = '';
        if ($(this).attr('id') == 'sort_by') {
            $('#' + $(this).attr('id') + ' > option:first-child').attr('value', $(this).val());
            $('#' + $(this).attr('id') + ' > option:first-child').removeAttr('selected', 'selected');
            $('#' + $(this).attr('id') + ' > option:first-child').attr('selected', 'selected');
        }
        $(".loading").removeClass('hide');
        var $this = $(this);
        $.ajax({
            url: SITE_URL + 'load-more-design',
            type: "get",
            data: {
                'lastcount': index,
                'category': category,
                'status': status,
                'sort': sort,
                'design_category': design_category,
                'search': search,
                'size': size,
                'offset': offset,
            },
            success: function (data) {
                $(".loading").addClass('hide');
                if (data.status == 'FALSE') {
                    action = 'active';
                    $('<p style="width: 280px;">' + data.message + '</p>').appendTo('body').modal();
                } else if (data.status == 'TRUE') {
                    $('.picDisplay').empty();
                    $('.picDisplay').html(data.next);
                    $('.shop-page-view-more-span').text('Viewing ' + $('.pricing-block').length + ' of ' + data.design_count + ' results.');
                    if (data.design_count <= (data.offset)) {
                        action = 'active';
                        $('#loadMore').addClass('hide');
                    } else {
                        action = 'inactive';
                        $('#loadMore').removeClass('hide');
                    }
                    //set parameter in url
                    var url = ChangePageUrl();
                    if (value != '' || value != null) {
                        var newurl = updateQueryStringParameter(url, $this.attr('data-value'), value);
                        ChangeUrl('stock-designs', newurl);
                    }
                } else if (data.status == 'NO') {
                    action = 'active';
                    $('.picDisplay').empty();
                    $('.picDisplay').html('<p class="text-center ml-3 no-record">No records found!</p>');
                    $('.shop-page-view-more-span').text('Viewing 0 of 0 results.');
                    $('#loadMore').addClass('hide');
                }
                //set parameter in url
                var url = ChangePageUrl();
                if (value != '' && value != null) {
                    var newurl = updateQueryStringParameter(url, $this.attr('data-value'), value);
                    ChangeUrl('stock-designs', newurl);
                }
            }
        });
    });
    $('.search_product_button').click(function () {
        clearTimeout(typingTimer);
        doneTyping();
    });
    var typingTimer; //timer identifier
    var doneTypingInterval = 2000; //time in ms, 2 second for example
    var $input = $('#search_product');
    //on keyup, start the countdown
    $input.on('keyup', function () {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(doneTyping, doneTypingInterval);
    });
    //on keydown, clear the countdown 
    $input.on('keydown', function () {
        clearTimeout(typingTimer);
    });
    //user is "finished typing," do something
    function doneTyping() {

        var index = '0';
        var offset = $('.pricing-block').length;
        var payment = $('.multiselect-payment').val() || [];
        var status = payment.join(',');
        var type = $('.multiselect-type').val() || [];
        var category = type.join(',');
        var sizes = $('.multiselect-size').val() || [];
        var size = sizes.join(',');
        var categories = $('.multiselect-onchange-notice').val() || [];
        var design_category = categories.join(',');
        var search = $('#search_product').val();
        var sort = $('#sort_by').val();
        $(".loading").removeClass('hide');
        $.ajax({
            url: SITE_URL + 'load-more-design',
            type: "get",
            data: {
                'lastcount': index,
                'category': category,
                'status': status,
                'design_category': design_category,
                'sort': sort,
                'size': size,
                'search': search,
                'offset': offset,
            },
            success: function (data) {
                $('#loadMore').removeAttr('disabled');
                $('#loadMore').text('Loading more');
                $(".loading").addClass('hide');
                if (data.status == 'FALSE') {
                    action = 'active';
                    $('<p style="width: 280px;">' + data.message + '</p>').appendTo('body').modal();
                } else if (data.status == 'TRUE') {
                    $('.picDisplay').html(data.next);
                    $('.shop-page-view-more-span').text('Viewing ' + $('.pricing-block').length + ' of ' + data.design_count + ' results.');
                    if (data.design_count <= (parseInt(index) + parseInt(data.offset))) {
                        action = 'active';
                        $('#loadMore').addClass('hide');
                    } else {
                        action = 'inactive';
                        $('#loadMore').removeClass('hide');
                    }
                    //set parameter in url
                    var url = ChangePageUrl();
                    if (search != '' || search != null) {
                        var newurl = updateQueryStringParameter(url, 'search', search);
                        ChangeUrl('stock-designs', newurl);
                    }
                } else if (data.status == 'NO') {
                    action = 'active';
                    $('.picDisplay').empty();
                    $('.picDisplay').html('<p class="text-center ml-3 no-record">No records found!</p>');
                    $('#loadMore').addClass('hide');
                    $('.shop-page-view-more-span').text('Viewing 0 of 0 results.');
                }
                //set parameter in url
                var url = ChangePageUrl();
                if (search != '' || search != null) {
                    var newurl = updateQueryStringParameter(url, 'search', search);
                    ChangeUrl('stock-designs', newurl);
                }
            }
        });
    }

    $(document).on('click', '.add_to_cart', function () {
        $('.allow-loader').removeClass('hide');
        var id = $(this).attr('data-id');
        var curObj = $(this);
        $(this).attr('disabled', true);
        $(this).find('.add_to_cart_loader').removeClass('hide');
        $.ajax({
            type: "POST",
            url: SITE_URL + "add-design-to-cart/" + id,
            success: function (response) {
                $(curObj).find('.add_to_cart_loader').addClass('hide');
                $(curObj).attr('disabled', false);
                if (response.msg == "TRUE") {
                    //                        console.log(id);
                    //window.location.href = SITE_URL + 'add-to-cart';
                    $(document).find("#add_btn_" + id).addClass('hide');
                    //                        $(".added_text_" + id).removeClass('hide');
                    $(document).find("#add_btn_" + id).prev(".remove_cart_design").removeClass('hide');
                    $(document).find(".counter-num").text(response.cartcount);
                    if (typeof response.lastId !== 'undefined') {
                        $(document).find("#add_btn_" + id).prev(".remove_cart_design").attr('data-id', response.lastId);
                    }
                    if (response.cartcount > 0) {
                        $(document).find(".cart-inner").addClass('active');
                    }
                    new Noty({
                        text: 'Design added to your cart.',
                        type: 'success',
                        timeout: 2000
                    }).show();
                } else if (response.msg == 'FREE_LIMIT') {
                    new Noty({
                        text: 'You can add only ' + response.limit + ' free design at a time.',
                        type: 'error',
                        timeout: 3000
                    }).show();
                } else if (response == 'FALSE') {
                    new Noty({
                        text: 'Something went wrong, Please check again.',
                        type: 'error',
                        timeout: 2000
                    }).show();
                } else {
                    //                        window.location.href = SITE_URL + 'login';
                }
            }
        });
        return false;
    });
    $(document).on('click', '.remove_cart_design', function () {
        var id = $(this).attr('data-id');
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
                        success: function (response) {
                            $(this).attr('disabled', false);
                            if (response.msg == "TRUE") {
                                if (typeof response.design_id !== 'undefined') {
                                    id = response.design_id;
                                }
                                $('#add_btn_' + id).prev(".remove_cart_design").addClass('hide').attr('data-id', id);
                                $('#add_btn_' + id).removeClass('hide');
                                $(document).find(".counter-num").text(response.cartcount);
                                if (response.cartcount == 0) {
                                    $(document).find(".cart-inner").removeClass('active');
                                }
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
});</script>

<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.min.js"></script>-->
<script>
//    $(document).ready(function () {
//        $('#design_category').multiselect({
//            buttonWidth: '160px',
//            includeSelectAllOption: true,
//            nonSelectedText: 'Category : All'
//        });
//    });
//    function getSelectedValues() {
//        var selectedVal = $(".multiselect").val();
//        for (var i = 0; i < selectedVal.length; i++) {
//            function innerFunc(i) {
//                setTimeout(function () {
//                    location.href = selectedVal[i];
//                }, i * 2000);
//            }
//            innerFunc(i);
//        }
//    }

    $('.multiselect-onchange-notice').multiselect({
        nonSelectedText: 'Category: All',
    });
    $('.multiselect-size').multiselect({
        nonSelectedText: 'Size: All',
    });
    $('.multiselect-type').multiselect({
        nonSelectedText: 'Design type: All',
    });
    $('.multiselect-payment').multiselect({
        nonSelectedText: 'Payment: All',
    });

</script>

@stop