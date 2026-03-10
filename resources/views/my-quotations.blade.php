@extends('layouts.main')
@section('content')
<script src="https://js.stripe.com/v3/"></script>
<link href="{{FRONT_ASSET_URL}}css/owl.carousel.css" rel="stylesheet" type="text/css">
<script src="{{FRONT_ASSET_URL}}js/owl.carousel.js"></script>

<script src="{{FRONT_ASSET_URL}}js/plugins/tables/datatables/extensions/fixed_header.min.js"></script>
<!-- <script src="{{FRONT_ASSET_URL}}js/demo_pages/datatables_responsive.js"></script> -->

<!-- Page header -->
<!--<div class="page-header page-header-light border-bottom-1 border-top-1 border-top-melco border-bottom-melco">
    <div class="breadcrumb-line breadcrumb-line-light header-elements-md-inline">
        <div class="d-flex">
            <div class="breadcrumb">
                <a href="{{ SITE_URL }}dashboard" class="breadcrumb-item"><i class="icon-home7 mr-2"></i> Dashboard</a>
                <span class="breadcrumb-item active"><i class="icon-basket mr-2"></i>Quotations</span>
            </div>
            <a href="#" class="header-elements-toggle text-default d-md-none"><i class="icon-more"></i></a>
        </div>
    </div>
</div>-->
<div class="content px-0 my-orders-page">
    <div class="container">
        @include('partials.alert_messages')
        <div class="row">
            <div class="col-md-12 col-lg-10 offset-lg-1">
                <!-- Search Form / Pagination -->
                <div class="search-pagination-action d-flex align-items-center clearfix">
                    <!-- Search Form -->
                    <form class="search-form float-left position-relative mr-auto">
                        <input class="form-control" type="search" id="search" placeholder="Search" name="search" aria-label="Search" />
                        <button class="btn search-btn" type="submit">
                            <svg class="m-0" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.16669 0.666626C12.3067 0.666626 15.6667 4.02663 15.6667 8.16663C15.6667 12.3066 12.3067 15.6666 8.16669 15.6666C4.02669 15.6666 0.666687 12.3066 0.666687 8.16663C0.666687 4.02663 4.02669 0.666626 8.16669 0.666626ZM8.16669 14C11.3892 14 14 11.3891 14 8.16663C14 4.94329 11.3892 2.33329 8.16669 2.33329C4.94335 2.33329 2.33335 4.94329 2.33335 8.16663C2.33335 11.3891 4.94335 14 8.16669 14ZM15.2375 14.0591L17.595 16.4158L16.4159 17.595L14.0592 15.2375L15.2375 14.0591Z" fill="#151515"/>
                            </svg>
                        </button>
                    </form>
                    <!-- End Search Form -->
                    <!-- Pagination -->
                    <input type="hidden" name="page" id="page" value="1">
                    <input type="hidden" name="total_pages" id="total_pages" value="{{$total_pages}}">
                    <input type="hidden" name="records" id="records" value="{{$recordsTotal}}">
                    @if($recordsTotal > REC_PER_PAGE)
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
                            <span class="page-start">1</span> to <span page-end>{{REC_PER_PAGE}}</span> of <span class="page-total">{{$recordsTotal}}</span>
                        </div>
                    </div>
                    @endif
                    <!-- End Pagination -->
                </div>
                <!-- End Search Form / Pagination -->
                <!-- Order list -->
                <div class="loading hide">Loading&#8230;</div>
                <div class="myorders-list" id="myorders-list">
                </div>
                <!-- End Order list -->
            </div>
        </div>
    </div>
</div>
<!-- <div class="content myquotations">
    
    <div class="row">
        <div class="col-md-12">
            <div class="card myorders-bg">
                <div class="card-header alpha-indigo text-white header-elements-inline">
                    <h3 class="card-title"><i class="icon-basket mr-2"></i> My Quotations</h3>
                    <div class="header-elements dashboard-elements">     
                        <a href="{{SITE_URL.'place-order'}}" class="btn btn-melco legitRipple"><i class="icon-cart-add mr-2"></i><span>New Embroidery Quote</span></a>
                        <a href="{{SITE_URL.'vector-art-place-order'}}" class="ml-3 btn btn-melco legitRipple"><i class="icon-cart-add mr-2"></i><span>New Vector Art Quote</span></a>
                    </div>
                </div>

                <div class="card-body">
                    <table class="table quotations nowrap">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Order ID</th>
                                <th>Design Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> -->

<div class="pop-up box">
    <div id="modal_quotations" class="modal">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="header-section">
                    <div class="item-number">
                        <h4 class="modal_order_id"></h4>
                        <button type="button" class="close" data-dismiss="modal"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"> <path id="Path_35" data-name="Path 35" d="M10,18a8,8,0,1,1,8-8A8,8,0,0,1,10,18Zm0-1.6A6.4,6.4,0,1,0,3.6,10,6.4,6.4,0,0,0,10,16.4Zm0-7.531,2.262-2.263,1.132,1.132L11.131,10l2.263,2.262-1.132,1.132L10,11.131,7.738,13.394,6.606,12.262,8.869,10,6.606,7.738,7.738,6.606Z" transform="translate(-2 -2)" fill="#637483"/> </svg>
                        </button>
                    </div>
                    <div class="upload-div modal_quotation_file_div">
                        <span><i></i>
                            <a href="#" class="modal_quotation_file_download">SAMPLE FILE</a>
                        </span>
                        <div class="upload-img">
                            <img class="modal_quotation_file" id="modal_quotation_file1" src="">
                        </div>

                    </div>
                </div>

                <div class="modal-body">
                    <div class="count-price">
                        <div class="count-div">
                            <h5>STITCH COUNT</h5>
                            <p class="modal-stitch-count"></p>
                        </div>
                        <div class="price-div modal-price">
                            <h5>PRICE</h5>
                            <p class="modal-pay-amount"></p>
                        </div>
                    </div>
                    <div class="detail">
                        <h5>COMMENTS</h5>
                        <p class="modal-quotation-description"></p>
                    </div>
                    <div class="footer-section">
                        <a href="javascript: void(0);" data-href="" class="btn btn-primary modal-btn-convert generate_as_order" data-dismiss="modal">Convert To Order</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="chatsupport" class="modal chat-popup" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="chat-support" id="chatsupport">                 
            </div>
        </div>
    </div>
</div>

<div id="cancel_order" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message text-center">
                <h4>You are about to cancel this order!</h4>
                <p>This action can’t be undone.<br>Are you sure?</p>
                <div class="modal-body">
                    <form class="" id="frmCancelOrderRemark">
                        <div class="form-group">
                            <label class="col-form-label">Remark</label>
                            <div class="price-div mt-1">
                                <textarea rows="3" id="cancel_remark" name="cancel_remark" class="form-control required" placeholder="Enter your remark here" ></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="footer-section">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Dismiss</button>
                    <button type="button" class="btn btn-outline-danger ml-2 btn-cancel-order" data-url="">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="canceled_sucessfully" class="modal pay-alert">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-body">
                <div class="popup-detail">
                    <div class="body-content">
                        <div class="logo-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="38" height="45" viewBox="0 0 38 45"><path id="Path_344" data-name="Path 344" d="M11.444,16V11.714a10.557,10.557,0,1,1,21.111,0V16h6.333A2.127,2.127,0,0,1,41,18.143V43.857A2.127,2.127,0,0,1,38.889,46H5.111A2.127,2.127,0,0,1,3,43.857V18.143A2.127,2.127,0,0,1,5.111,16Zm0,4.286H7.222V41.714H36.778V20.286H32.556v4.286H28.333V20.286H15.667v4.286H11.444ZM15.667,16H28.333V11.714a6.334,6.334,0,1,0-12.667,0Z" transform="translate(-3 -1)" fill="#7f9b20"/></svg>
                        </div>
                        <p>Quotation Canceled Successfully</p>
                    </div>
                    <div class="close-i">
                        <button type="button" class="close" data-dismiss="modal"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"> <path id="Path_35" data-name="Path 35" d="M10,18a8,8,0,1,1,8-8A8,8,0,0,1,10,18Zm0-1.6A6.4,6.4,0,1,0,3.6,10,6.4,6.4,0,0,0,10,16.4Zm0-7.531,2.262-2.263,1.132,1.132L11.131,10l2.263,2.262-1.132,1.132L10,11.131,7.738,13.394,6.606,12.262,8.869,10,6.606,7.738,7.738,6.606Z" transform="translate(-2 -2)" fill="#637483"/> </svg></button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!--<div id="sewout_order" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message text-center">
                <h4>Sewout Payment!</h4>
                <div class="modal-body">
                    <p> If you checked sewout, you need to pay $10. Please pay for same before place order.</p>
                </div>
                <div class="footer-section">
                    <button type="button" class="btn btn-secondary"  id='sewout_cancel' data-dismiss="modal">Convert To Order</button>
                    <a href="" data-toggle="modal" id="" data-target="#payment_sewout_modal" class="btn btn-primary ml-2 pay-now quote_pay_now">Pay Now</a>
                </div>
            </div>
        </div>
    </div>
</div>-->

<!-- Order number Popup | Order Details -->

<div id="order_detail_popup" class="modal order_detail_popup" tabindex="-1">
    <div id="order-number-popup" class="order-number-popup">                 
    </div>
</div>
<!-- End Order number Popup | Order Details -->

 <!-- Order Thumb Owl Carousel Popup -->

 <div id="order-image-thumbnail-carousel-main" class="modal order-image-thumbnail-carousel-main" tabindex="-1">
    <div id="order-image-thumbnail-carousel" class="order-thumbnail-popup">
    
    </div>
</div>
<!-- Order Thumb Owl Carousel Popup -->
@if(!empty(Session::get('order_detail')))
<script type="text/javascript">
$(window).load(function() {
    var url = '{{ SITE_URL }}order/order-detail-ajax';
    var token = '<?php echo csrf_token() ?>';
    var order_id = '<?php echo Session::get('order_detail'); ?>';
    $.ajax({
        type:'POST',
        url:url,
        data:{_token:token ,order_id:order_id},
        success:function(data) {
            if(data != null) {
                $(".order-number-popup").empty();
                if($('.order-number-popup').is(':empty')){
                    $(".order-number-popup").html(data);
                }
                $("#order_detail_popup").modal('toggle');
            }
        }
    });
});
</script>
@endif
<script type="text/javascript">
    var attachmentFiles = [];
    $(document).ready(function(){
        $(".loading").removeClass('hide');
        var url =  SITE_URL + 'order/get-quotes';
        var token = '<?php echo csrf_token() ?>';
        var search = $("#search").val();
        var page = $("#page").val();
        $.ajax({
            type:'POST',
            url:url,
            data:{_token:token ,search:search, page:page},
            success:function(data) {
                $(".loading").addClass('hide');
                $("#myorders-list").html(data.html);
            }
        });

        $(document).on('click', '.my_quote_convert', function (e) {
            e.preventDefault();
            $('.quote_pay_now').attr('href', $(this).attr('payment-url'));
            $('.quote_pay_now').attr('id', 'pay_now_'+ $(this).attr('data-id'));
        });

        $(document).on('keyup', '#search', function (e) {
            var perPage = '{{ REC_PER_PAGE }}';
            var url = '{{ SITE_URL }}order/get-quotes';
            var token = '<?php echo csrf_token() ?>';
            var search = $(this).val();
            if(search.length == 1) {
                $(".loading").removeClass('hide');
                $("#myorders-list").addClass('hide');
            }
            var page = $("#page").val();
            var total_pages = $("#total_pages").val();
            var records = $("#records").val();
            var showFrom = ((page-1)  * perPage)+1;
            var showTo = (parseInt(showFrom - 1 ) + parseInt(perPage)) ;
            if(showTo > records) {
                showTo = perPage - (showTo - (records - 1));
                showTo = parseInt(showFrom) + showTo;
            }
            $("#previous").addClass('disabled','disabled');
            $("#next").addClass('disabled','disabled');
            $.ajax({
                type:'POST',
                url:url,
                data:{_token:token ,search:search,page:page},
                success:function(data) {
                    $("#myorders-list").html(data.html);
                    $("#total_pages").val(data.total_pages);
                    $("#records").val(data.recordsTotal);
                    if(data.recordsTotal < perPage) {
                        $(".pagination").hide();
                    } else {
                        $(".pagination").show();
                    }
                    if(page == 1) {
                        $("#previous").addClass('disabled','disabled');
                    } else {
                        $("#previous").removeClass('disabled');
                    }

                    if(page == data.total_pages) {
                        $("#next").addClass('disabled');
                    } else {
                        $("#next").removeClass('disabled','disabled');
                    }
                    $('.pagination_info').html('<span class="page-start">'+ (showFrom) +'</span> to <span page-end>'+ (showTo) +'</span> of <span class="page-total">'+ data.recordsTotal +'</span>');
                }
            });
        });

        $(document).on('click', '#next, #previous', function (e) {
            $(".loading").removeClass('hide');
            var perPage = '{{ REC_PER_PAGE }}';
            var url = '{{ SITE_URL }}order/get-quotes';
            var token = '<?php echo csrf_token() ?>';
            var search = $("#search").val();
            var id = $(this).attr('id');
            var page = $("#page").val();
            var total_pages = $("#total_pages").val();
            var records = $("#records").val();
            $("#previous").addClass('disabled','disabled');
            $("#next").addClass('disabled','disabled');

            if(id == "next") {
                page = parseInt(page) + 1;
            } else {
                page = parseInt(page) - 1;
            }

            if(page == 1) {
                $("#previous").addClass('disabled','disabled');
            } else {
                $("#previous").removeClass('disabled');
            }

            if(page == total_pages) {
                $("#next").addClass('disabled');
            } else {
                $("#next").removeClass('disabled','disabled');
            }

            var showFrom = ((page-1)  * perPage)+1;
            var showTo = (parseInt(showFrom - 1 ) + parseInt(perPage)) ;
            if(showTo > records) {
                showTo = perPage - (showTo - (records - 1));
                showTo = parseInt(showFrom) + showTo;
            }

            $("#page").val(page);
            $.ajax({
                type:'POST',
                url:url,
                data:{_token:token ,search:search, page:page},
                success:function(data) {
                    $(".loading").addClass('hide');
                    $("#myorders-list").html(data.html);
                    /*if(records < perPage) {
                        $(".pagination").hide();
                    }*/
                    if(page == 1) {
                        $("#previous").addClass('disabled','disabled');
                    } else {
                        $("#previous").removeClass('disabled');
                    }

                    if(page == total_pages) {
                        $("#next").addClass('disabled');
                    } else {
                        $("#next").removeClass('disabled','disabled');
                    }
                    $('.pagination_info').html('<span class="page-start">'+ (showFrom) +'</span> to <span page-end>'+ (showTo) +'</span> of <span class="page-total">'+ records +'</span>');
                }
            });
        });

        $(document).on('click', '.chatButton', function (e) {
            $(".chat-support").empty();
            e.preventDefault();
            var url = SITE_URL +'order/get-quotes';
            var token = '<?php echo csrf_token() ?>';
            var order_id = $(this).attr('data-id');
            $.ajax({
                type:'POST',
                url:url,
                data:{_token:token ,order_id:order_id},
                success:function(data) {
                    if(data != null) {
                        if($('.chat-support').is(':empty')){
                            $(".chat-support").html(data);
                        }
                    }
                }
            });
        });

        $(document).on('click', '#msg_send_btn', function (e) {
            e.preventDefault();

            var message_text = $('#message_text').val();
            $('#msg_send_btn').attr('disabled', 'disabled');
            if ((message_text != '' && $.trim(message_text) !== '') || attachmentFiles.length > 0) {

                var postData = new FormData();
                for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                    postData.append("attachments[]", attachmentFiles[i].file);
                }
                postData.append("message_text", message_text);
                postData.append("order_id", $(this).attr('dataid'));
                postData.append("page_type", 'Quote');

                $.ajax({
                    url: '{{ SITE_URL }}order/save-comment',
                    data: postData,
                    processData: false,
                    contentType: false,
                    type: "POST",
                    success: function (data) {

                        if (data == 'FALSE') {
                            toastr.error('Please try again later.', 'Error!');
                        } else {
                            attachmentFiles = [];
                            $('#image_attachment_input').val('');
                            $('#image_upload_preview').html('');

                            if ($('#order-comment-' + data.id).length == 0) {
                                var attachmentHtml = '';
                                if (data.attachments !== '' && data.attachments.length > 0) {
                                    attachmentHtml += '<div class="media-chat-item attachments mt-1">';
                                    $.each(data.attachments, function (index, val) {
                                        var result = val.split('/');
                                        if (val != '' && result.length > 1) {

                                            var fileName = result[result.length - 1];

                                            var result1 = fileName.split('.');
                                            if (result1.length > 1) {
                                                var fileExt = result1[result1.length - 1].toLowerCase();
                                                if (fileExt == 'jpg' || fileExt == 'jpeg' || fileExt == 'png' || fileExt == 'gif') {
                                                    attachmentHtml += '<a href="' + val + '" data-popup="lightbox"><img class="" src="' + val + '" style="width: 60px;margin-right: 5px;" /></a>';
                                                } else {
                                                    attachmentHtml += '<a href="' + val + '" download="' + data.attach_name[index] + '" >' + data.attach_name[index] + '</a>';
                                                }
                                            }
                                        }
                                    });
                                    attachmentHtml += '</div>';
                                }
                                var comment_br = (nl2br(data.v_comments) != '' && data.v_comments != null && nl2br(attachmentHtml) != '') ? '<br/>' : '';
                                var html = '<li class="media media-chat-item-reverse" id="order-comment-' + data.id + '">' +
                                        '<div class="mr-3"></div>' +
                                        '<div class="media-body">' +
                                        (data.v_comments !== null && data.v_comments != '' ? '<div class="media-chat-item">' + nl2br(data.v_comments) + '</div>' : '') +
                                        comment_br +
                                        attachmentHtml +
                                        '<div class="font-size-sm text-muted mt-2">' + data.created_at + '</div>' +
                                        '</div><div class="ml-3"></div>' +
                                        '</li>';
                                $('.order-discussion #chat').append(html);
                                $('.order-discussion #chat').animate({scrollTop: $('.order-discussion #chat').prop("scrollHeight")}, 500);
                            }

                            $('#message_text').val('');
                            $('#msg_send_btn').removeAttr('disabled');
                        }
                    },
                    error: function (data) {
                        $('#msg_send_btn').removeAttr('disabled');
                    }
                });

            } else {
                $('#message_text').focus();
                $('#msg_send_btn').removeAttr('disabled');
            }
        });
        $(document).on('click', '.order-detail-ajax', function (e) {
            $(".order-number-popup").empty();
            e.preventDefault();
            var url = '{{ SITE_URL }}order/order-detail-ajax';
            var token = '<?php echo csrf_token() ?>';
            var order_id = $(this).attr('data-id');
            $.ajax({
                type:'POST',
                url:url,
                data:{_token:token ,order_id:order_id},
                success:function(data) {
                    if(data != null) {
                        if($('.order-number-popup').is(':empty')){
                            $(".order-number-popup").html(data);
                        }
                        //$(".order-number-popup").modal('show');
                    }
                }
            });
        });
        $(document).on('click', '#order-number-ajax', function (e) {
            $(".order-number-popup").empty();
            e.preventDefault();
            var url = '{{ SITE_URL }}order/order-detail-ajax';
            var token = '<?php echo csrf_token() ?>';
            var order_id = $(this).attr('data-id');
            $.ajax({
                type:'POST',
                url:url,
                data:{_token:token ,order_id:order_id},
                success:function(data) {
                    if(data != null) {
                        if($('.order-number-popup').is(':empty')){
                            $(".order-number-popup").html(data);
                        }
                        //$(".order-number-popup").modal('show');
                    }
                }
            });
        });
        $(document).on('click', '.order-image-thumbnail-carousel', function (e) {
            $(".order-thumbnail-popup").empty();
            e.preventDefault();
           //alert();
            var url = '{{ SITE_URL }}order/order-image-carousel-ajax';
            var token = '<?php echo csrf_token() ?>';
            var order_id = $(this).attr('data-id');
            $.ajax({
                type:'POST',
                url:url,
                data:{_token:token ,order_id:order_id},
                success:function(data) {
                    if(data != null) {
                        if($('.order-thumbnail-popup').is(':empty')){
                            $(".order-thumbnail-popup").html(data);
                        }
                        //$(".order-number-popup").modal('show');
                    }
                }
            });
        });

        $(document).on('hidden.bs.modal', '#order_detail_popup, #order-image-thumbnail-carousel-main, #chatsupport', function () {
            $(".order-number-popup").empty();
            $(".order-thumbnail-popup").empty();
            $(".chat-support").empty();
        });
    });
</script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/quotations.js"></script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/sewout-payment.js"></script>
@stop
