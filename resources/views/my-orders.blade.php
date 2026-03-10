<?php

use Hashids\Hashids;
use \App\Http\Controllers\Controller;
?>
@extends('layouts.main')
@section('content')
<link href="{{FRONT_ASSET_URL}}css/owl.carousel.css" rel="stylesheet" type="text/css">
    <script src="{{FRONT_ASSET_URL}}js/owl.carousel.js"></script>
    <script src="https://js.stripe.com/v3/"></script>

    <script src="{{FRONT_ASSET_URL}}js/plugins/tables/datatables/extensions/fixed_header.min.js"></script>
    <script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
    <script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
    <script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>


    <div class="content px-0 my-orders-page">
        <div class="container">
            @include('partials.alert_messages')
            <div class="row">
                <div class="col-md-12 col-lg-10 offset-lg-1">
                    <!-- Search Form / Pagination -->
                    <div class="search-pagination-action d-flex align-items-center clearfix">
                        <!-- Search Form -->
                        <form class="search-form float-left position-relative mr-2">
                            <input class="form-control" type="search" id="search" placeholder="Search" name="search" aria-label="Search" />
                            <button class="btn search-btn disabled" type="submit">
                                <svg class="m-0" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8.16669 0.666626C12.3067 0.666626 15.6667 4.02663 15.6667 8.16663C15.6667 12.3066 12.3067 15.6666 8.16669 15.6666C4.02669 15.6666 0.666687 12.3066 0.666687 8.16663C0.666687 4.02663 4.02669 0.666626 8.16669 0.666626ZM8.16669 14C11.3892 14 14 11.3891 14 8.16663C14 4.94329 11.3892 2.33329 8.16669 2.33329C4.94335 2.33329 2.33335 4.94329 2.33335 8.16663C2.33335 11.3891 4.94335 14 8.16669 14ZM15.2375 14.0591L17.595 16.4158L16.4159 17.595L14.0592 15.2375L15.2375 14.0591Z" fill="#151515"/>
                                </svg>
                            </button>
                        </form>

                        <form class="search-form float-left position-relative mr-auto sort-form">
                            <div class="dropdown">
                                <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path d="M12 8H8.001L8 20H6V8H2l5-5 5 5zm10 8l-5 5-5-5h4V4h2v12h4z"/>
                                    </svg>Sort
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="sort_type" href="javascript:void(0);" data-value="name_asc">Name, A-Z</a>
                                    <a class="sort_type" href="javascript:void(0);" data-value="name_desc">Name, Z-A</a>
                                    <a class="sort_type" href="javascript:void(0);" data-value="date_asc">Date, old to new</a>
                                    <a class="sort_type active" href="javascript:void(0);" data-value="date_desc">Date, new to old</a>
                                    <a class="sort_type" href="javascript:void(0);" data-value="updated_date_desc">Last updated</a>
                                </div>
                            </div>
                            <!-- <select class="form-control selectpicker sort_filter" id="sort_type" name="sort_type"  placeholder="user type">
                                <option value="name_asc">Name, A-Z</option>
                                <option value="name_desc">Name, Z-A</option>
                                <option value="date_asc">Date, old to new</option>
                                <option value="date_desc" selected="">Date, new to old</option>
                            </select>  -->
                        </form>

                        <!-- End Search Form -->
                        <!-- Pagination -->
                        <input type="hidden" name="page" id="page" value="{{$page}}"/>
                        <input type="hidden" name="notification_order_id" id="notification_order_id" value="{{$order_id}}"/>
                        <input type="hidden" name="order_page" id="order_page" value="1"/>
                        <input type="hidden" name="total_pages" id="total_pages" value="{{$total_pages}}"/>
                        <input type="hidden" name="records" id="records" value="{{$recordsTotal}}"/>
                        <input type="hidden" name="token" id="token" value="{{csrf_token()}}"/>
                        @if($recordsTotal > REC_PER_PAGE_MY_ORDERS)
                        <div class="pagination align-items-center float-right">
                            <div class="orders_paginate float-left">
                                <a class="paginate_button previous disabled" id="previous" href="javascript:void(0);">
                                    <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3.02334 5.99999L7.14834 10.125L5.97 11.3033L0.666672 5.99999L5.97 0.696655L7.14834 1.87499L3.02334 5.99999Z" fill="#151515"/>
                                    </svg>
                                </a>
                                <a class="paginate_button next" id="next" href="javascript:void(0);">
                                    <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.97668 5.99999L0.851677 1.87499L2.03001 0.696655L7.33334 5.99999L2.03001 11.3033L0.851677 10.125L4.97668 5.99999Z" fill="#151515"/>
                                    </svg>
                                </a>
                            </div>
                            <div class="pagination_info float-right">
                                <span class="page-start">1</span> to <span page-end>{{REC_PER_PAGE_MY_ORDERS}}</span> of <span class="page-total">{{$recordsTotal}}</span>
                            </div>
                        </div>
                        @endif
                        <!-- End Pagination -->
                    </div>
                    <!-- End Search Form / Pagination -->
                    <div class="loading hide">Loading&#8230;</div>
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
                    <!-- Order list -->
                    <div class="myorders-list" id="myorders-list">
                        @include('my-order-design')
                    </div>
                    <!-- End Order list -->
                    @if($recordsTotal > REC_PER_PAGE_MY_ORDERS)
                    <div class="pagination align-items-center float-right">
                        <div class="orders_paginate float-left">
                            <a class="paginate_button previous disabled" id="previous" href="javascript:void(0);">
                                <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.02334 5.99999L7.14834 10.125L5.97 11.3033L0.666672 5.99999L5.97 0.696655L7.14834 1.87499L3.02334 5.99999Z" fill="#151515"/>
                                </svg>
                            </a>
                            <a class="paginate_button next" id="next" href="javascript:void(0);">
                                <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.97668 5.99999L0.851677 1.87499L2.03001 0.696655L7.33334 5.99999L2.03001 11.3033L0.851677 10.125L4.97668 5.99999Z" fill="#151515"/>
                                </svg>
                            </a>
                        </div>
                        <div class="pagination_info float-right">
                            <span class="page-start">1</span> to <span page-end>{{REC_PER_PAGE_MY_ORDERS}}</span> of <span class="page-total">{{$recordsTotal}}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!--<div class="pop-up d-flex justify-content-center">
        <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#modal_designs">Launch <i class="icon-play3 position-right"></i></button>
    </div>-->

    @include('partials.modal')
    <div class="payment_modals"></div>

    <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/quotations.js"></script>
    <!-- <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/sewout-payment.js"></script> -->
    <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/orders.js"></script>
    <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/my-orders.js"></script>

    @stop
