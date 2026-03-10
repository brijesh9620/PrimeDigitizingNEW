var attachmentFiles = [];
$('#reopen_remark_modal').on('show.bs.modal', function (event) {
    var myVal = $(event.relatedTarget).data('val');
    var order_id = $(event.relatedTarget).data('id');
    var is_sewout = $(event.relatedTarget).data('sewout');
    $(document).find('#send_reopen_order_remark').text('Request edit').removeAttr('disabled', 'disabled');
    $(this).find("#reopen_order_id").text(myVal);
    var vals = myVal.split('|');
    if (vals != undefined) {
        var v_order_id = vals[0].trim();
        $(this).find(".pay-now").attr('data-id', v_order_id);
    }
    if (is_sewout == '0') {
        $.ajax({
            type: 'POST',
            url: SITE_URL + 'sewout-price',
            data: {order_id: order_id, for : 'reopen_sewout'},
            success: function (data) {
                if (data.msg == 'TRUE') {
                    $("#sewout_error").addClass('hide');
                    if (data.is_sewout == '1' && data.is_sewout_mandatory == '0') {
                        var newhtml = "<h4 class='method'>Sampling</h4>";
                        newhtml += data.html;
                        $(document).find(".sampling_options_div").html(newhtml).removeClass('hide');
                        $(document).find(".send_reopen_order_remark_btn").addClass('hide');
                        $(document).find(".send_reopen_order_remark_a").removeClass('hide');
                    } else {
                        $(document).find(".send_reopen_order_remark_btn").removeClass('hide');
                        $(document).find(".send_reopen_order_remark_a").addClass('hide');
                    }
                } else if (data.msg == 'FALSE') {
                    $(document).find(".send_reopen_order_remark_btn").removeClass('hide');
                    $(document).find(".send_reopen_order_remark_a").addClass('hide');
                }
            }
        });
    } else {
        $(document).find(".send_reopen_order_remark_btn").removeClass('hide');
        $(document).find(".send_reopen_order_remark_a").addClass('hide');
    }
});

$(document).one('submit', '#frmReopenOrderRemark', function (e) {
    e.preventDefault();
    $(document).find('#send_reopen_order_remark').text('Requesting..').attr('disabled', 'disabled');
    e.currentTarget.submit();
});
$(document).on('hidden.bs.modal', '#reopen_remark_modal', function () {
    $("#frmReopenOrderRemark").trigger("reset");
    $(document).find('#send_reopen_order_remark').text('Request edit').removeAttr('disabled', 'disabled');
    $(".help-block-error").remove();
});
$(document).on("click", ".sewout-option-radio", function (e) {
    var sewout_id = $(this).attr('data-id');
    var price = $(this).val();
    $.ajax({
        type: 'POST',
        url: SITE_URL + 'sewout-price-check',
        data: {sewout_id: sewout_id, price: price},
        success: function (data) {
        }
    });
});

$(document).ready(function () {
    var my_order_ajax = null;
    /*$(".loading").removeClass('hide');
     setTimeout(function(){ 
     if($.trim($("#myorders-list").html()) != ''){
     $(".loading").addClass('hide');
     }
     }, 100);*/
    /*$(".loading").removeClass('hide');
     var perPage = REC_PER_PAGE ;
     var url = SITE_URL +'order/search-order/'+status;
     var token = $("#token").val();
     var search = $(this).val();
     var page = $("#page").val();
     var records = $("#records").val();
     if(page > 1) {
     var showFrom = ((page-1)  * perPage)+1;
     var showTo = (parseInt(showFrom - 1 ) + parseInt(perPage)) ;
     if(showTo > records) {
     showTo = perPage - (showTo - (records - 1));
     showTo = parseInt(showFrom) + showTo;
     }
     }
     $.ajax({
     type:'POST',
     url:url,
     data:{_token:token ,search:search, page:page},
     success:function(data) {
     $(".loading").addClass('hide');
     $("#myorders-list").html(data.html);
     if(page > 1) {
     $('.pagination_info').html('<span class="page-start">'+ (showFrom) +'</span> to <span page-end>'+ (showTo) +'</span> of <span class="page-total">'+ data.recordsTotal +'</span>');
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
     var hash = $("#notification_order_id").val();
     if(hash != '' && $("#"+hash).offset() != undefined) {
     $(document).find("#"+hash).addClass('border border-danger');
     var n = $(document).height();
     $('html, body').animate({
     scrollTop:  $("#"+hash).offset().top - 100 }, 800
     );
     }
     }
     });*/

    /*$(document).on("click", "#order_click", function(){
     var hash = $("#order_id").val();
     $(document).find("#"+hash).removeClass('border border-danger');
     hash = $(this).attr('data-id');
     if(hash != '' && $('#'+hash).offset() != undefined){
     $(document).find('#'+hash).addClass('border border-danger');
     $('html, body').animate({
     scrollTop:  $('#'+hash).offset().top - 100 }, 800
     );
     }
     return false;
     });*/

    $(document).on('click', '.my_quote_convert', function (e) {
        e.preventDefault();
        $('.quote_pay_now').attr('href', $(this).attr('payment-url'));
        $('.quote_pay_now').attr('id', 'pay_now_' + $(this).attr('data-id'));
        $('.quote_pay_now').attr('quote_url', $(this).attr('data-href'));
        $('.quote_pay_now').attr('data-id', $(this).attr('data-id'));
    });

    $(document).on('change', '#category', function (event) {
        event.preventDefault();
        var value = $(this).val();
        $('#v_application').children('option:not(:first)').remove();
        if (value == 'Embroidery') {
            $('.design_div').removeClass('hide');
            $.ajax({
                type: "POST",
                url: SITE_URL + 'order/get-application',
                data: {request_type: value},
                success: function (data) {
                    if (data == 'FALSE') {
                        toastr.error('Please try again later.', 'Error!');
                        $(this).val('');
                        $('.design_div').addClass('hide');
                        $('.application_div').addClass('hide');
                    } else {
                        data = $.parseJSON(data);
                        $.each(data, function (key, val) {
                            if (key == 6 || key == 8 || key == 9 || key == 10)
                                $('#v_application')
                                        .append($("<option></option>")
                                                .attr("value", key)
                                                .text(val));
                        });
                        $('.application_div').removeClass('hide');
                    }
                }
            });
        } else {
            $('.design_div').addClass('hide');
            $('#v_application')
                    .append($("<option></option>")
                            .attr("value", 11)
                            .text('Vector art'));
            $('.application_div').removeClass('hide');
        }
    });
    var SearchtypingTimer;
    var SearchdoneTypingInterval = 1000;

    $(document).on('keyup', '#search', function (e) {
        clearTimeout(SearchtypingTimer);
        SearchtypingTimer = setTimeout(SearchdoneTyping.bind($(this)), SearchdoneTypingInterval);

    });
    $(document).on('keydown', '#search', function (e) {
        clearTimeout(SearchtypingTimer);
    });
    function SearchdoneTyping() {
        var perPage = REC_PER_PAGE_MY_ORDERS;
        var url = SITE_URL + 'order/search-order';
        var token = $("#token").val();
        var search = $(this).val();
        if (search.length == 1) {
            $(".loading").removeClass('hide');
            $("#myorders-list").addClass('hide');
        }
        var page = $("#page").val();
        var total_pages = $("#total_pages").val();
        var records = $("#records").val();
        var showFrom = ((page - 1) * perPage) + 1;
        var showTo = (parseInt(showFrom - 1) + parseInt(perPage));
        if (showTo > records) {
            showTo = perPage - (showTo - (records - 1));
            showTo = parseInt(showFrom) + showTo;
        }
        $("#previous").addClass('disabled', 'disabled');
        $("#next").addClass('disabled', 'disabled');

        my_order_ajax = $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, search: search},
            beforeSend: function () {
                if (my_order_ajax && my_order_ajax.readyState != 4) {
                    my_order_ajax.abort();
                }
            },
            success: function (data) {
                $(".loading").addClass('hide');
                $("#myorders-list").removeClass('hide');
                $("#myorders-list").html(data.html);
                $("#total_pages").val(data.total_pages);
                $("#records").val(data.recordsTotal);
                if (data.recordsTotal < perPage) {
                    $(".pagination").hide();
                } else {
                    $(".pagination").show();
                }
                $("#page").val('1');
                var page = '1';
                if (page == 1) {
                    $("#previous").addClass('disabled', 'disabled');
                } else {
                    $("#previous").removeClass('disabled');
                }

                if (page == data.total_pages) {
                    $("#next").addClass('disabled');
                } else {
                    $("#next").removeClass('disabled', 'disabled');
                }
                //var page = '1';
                var total_pages = data.total_pages;
                var records = data.recordsTotal;
                var showFrom = ((page - 1) * perPage) + 1;
                var showTo = (parseInt(showFrom - 1) + parseInt(perPage));
                if (showTo > records) {
                    showTo = perPage - (showTo - (records - 1));
                    showTo = parseInt(showFrom) + showTo;
                }
                $('.pagination_info').html('<span class="page-start">' + (showFrom) + '</span> to <span page-end>' + (showTo) + '</span> of <span class="page-total">' + data.recordsTotal + '</span>');
            }
        });
    }
    $(document).on('click', '.sort_type', function (e) {
        $(document).find('.sort_type').removeClass('active');
        var sort_type = $(this).attr('data-value');
        var perPage = REC_PER_PAGE_MY_ORDERS;
        var url = SITE_URL + 'order/search-order';
        var token = $("#token").val();
        $(".loading").removeClass('hide');
        //$("#myorders-list").addClass('hide');
        var page = $("#page").val();
        var total_pages = $("#total_pages").val();
        var records = $("#records").val();
        var showFrom = ((page - 1) * perPage) + 1;
        var showTo = (parseInt(showFrom - 1) + parseInt(perPage));
        if (showTo > records) {
            showTo = perPage - (showTo - (records - 1));
            showTo = parseInt(showFrom) + showTo;
        }
        $("#previous").addClass('disabled', 'disabled');
        $("#next").addClass('disabled', 'disabled');
        $(this).addClass('active');
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, sort_type: sort_type},
            beforeSend: function () {
                if (my_order_ajax && my_order_ajax.readyState != 4) {
                    my_order_ajax.abort();
                }
            },
            success: function (data) {
                $(".loading").addClass('hide');
                $("#myorders-list").removeClass('hide');
                $("#myorders-list").html(data.html);
                $("#total_pages").val(data.total_pages);
                $("#records").val(data.recordsTotal);
                if (data.recordsTotal < perPage) {
                    $(".pagination").hide();
                } else {
                    $(".pagination").show();
                }
                $("#page").val('1');
                var page = '1';
                if (page == 1) {
                    $("#previous").addClass('disabled', 'disabled');
                } else {
                    $("#previous").removeClass('disabled');
                }

                if (page == data.total_pages) {
                    $("#next").addClass('disabled');
                } else {
                    $("#next").removeClass('disabled', 'disabled');
                }
                //var page = '1';
                var total_pages = data.total_pages;
                var records = data.recordsTotal;
                var showFrom = ((page - 1) * perPage) + 1;
                var showTo = (parseInt(showFrom - 1) + parseInt(perPage));
                if (showTo > records) {
                    showTo = perPage - (showTo - (records - 1));
                    showTo = parseInt(showFrom) + showTo;
                }
                $('.pagination_info').html('<span class="page-start">' + (showFrom) + '</span> to <span page-end>' + (showTo) + '</span> of <span class="page-total">' + data.recordsTotal + '</span>');
            }
        });
    });

    $(document).on('click', '#next, #previous', function (e) {
        $(".loading").removeClass('hide');
        var perPage = REC_PER_PAGE_MY_ORDERS;
        var url = SITE_URL + 'order/search-order';
        var token = $("#token").val();
        var search = $("#search").val();
        var sort_type = $("#sort_type").val();
        var id = $(this).attr('id');
        var page = $("#page").val();
        var total_pages = $("#total_pages").val();
        var records = $("#records").val();

        $("#previous").addClass('disabled', 'disabled');
        $("#next").addClass('disabled', 'disabled');
        if (id == "next") {
            page = parseInt(page) + 1;
        } else {
            page = parseInt(page) - 1;
        }

        var showFrom = ((page - 1) * perPage) + 1;
        var showTo = (parseInt(showFrom - 1) + parseInt(perPage));
        if (showTo > records) {
            showTo = perPage - (showTo - (records - 1));
            showTo = parseInt(showFrom) + showTo;
        }

        $("#page").val(page);
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, search: search, page: page, sort_type: sort_type},
            success: function (data) {
                $(".loading").addClass('hide');
                $("#myorders-list").html(data.html);
                /*if(records < perPage) {
                 $(".pagination").hide();
                 }*/
                if (page == 1) {
                    $("#previous").addClass('disabled', 'disabled');
                } else {
                    $("#previous").removeClass('disabled');
                }

                if (page == total_pages) {
                    $("#next").addClass('disabled');
                } else {
                    $("#next").removeClass('disabled', 'disabled');
                }
                $('.pagination_info').html('<span class="page-start">' + (showFrom) + '</span> to <span page-end>' + (showTo) + '</span> of <span class="page-total">' + records + '</span>');
            }
        });
    });

    /*$(document).on('click', '.chatButton', function (e) {
     $(".chat-support").empty();
     e.preventDefault();
     $(this).children(".chat-noti-alert").addClass('hide');
     var url = SITE_URL +'order/search-order';
     var token = $("#token").val();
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
     });*/

    // $(document).on('click', '#msg_send_btn', function (e) {
    //     e.preventDefault();

    //     var message_text = $('#message_text').val();
    //     $('#msg_send_btn').attr('disabled', 'disabled');
    //     if ((message_text != '' && $.trim(message_text) !== '') || attachmentFiles.length > 0) {

    //         var postData = new FormData();
    //         for (var i = 0, len = attachmentFiles.length; i < len; i++) {
    //             postData.append("attachments[]", attachmentFiles[i].file);
    //         }
    //         postData.append("message_text", message_text);
    //         postData.append("order_id", $(this).attr('data-id'));
    //         postData.append("page_type", $(this).attr('data-type'));

    //         $.ajax({
    //             url: SITE_URL +'order/save-comment',
    //             data: postData,
    //             processData: false,
    //             contentType: false,
    //             type: "POST",
    //             success: function (data) {
    //                 if (data == 'FALSE') {
    //                     $.jGrowl('Something went wrong. Try again.', {
    //                         header: 'Error!',
    //                         theme: 'bg-danger'
    //                     });
    //                 } else {
    //                     attachmentFiles = [];
    //                     $('#image_attachment_input').val('');
    //                     $('#image_upload_preview').html('');

    //                     if ($('#order-comment-' + data.id).length == 0) {
    //                         var attachmentHtml = '';
    //                         if (data.attach_html !== '' && data.attach_html.length > 0) {
    //                             attachmentHtml += '<div class="media-chat-item attachments mt-1">';
    //                             $.each(data.attach_html, function (index, val) {
    //                                 attachmentHtml += data.attach_html[index];
    //                             });
    //                             /*$.each(data.attachments, function (index, val) {
    //                                 var result = val.split('/');

    //                                 if (val != '' && result.length > 1) {

    //                                     var fileName = result[result.length - 1];

    //                                     var result1 = fileName.split('.');
    //                                     if (result1.length > 1) {
    //                                         var fileExt = result1[result1.length - 1].toLowerCase();
    //                                         if (fileExt == 'jpg' || fileExt == 'jpeg' || fileExt == 'png' || fileExt == 'gif') {
    //                                             attachmentHtml += '<a href="' + val + '" data-popup="lightbox"><img class="" src="' + val + '" style="width: 60px;margin-right: 5px;" /></a>';
    //                                         } else {

    //                                             attachmentHtml += '<a href="' + val + '" download="' + data.attach_name[index] + '" >' + data.attach_name[index] + '</a>';
    //                                         }
    //                                     }
    //                                 }
    //                             });*/
    //                             attachmentHtml += '</div>';
    //                         }
    //                         var comment_br = (nl2br(data.v_comments) != '' && data.v_comments != null && nl2br(attachmentHtml) != '') ? '<br/>' : '';
    //                         var html = '<li class="media media-chat-item-reverse" id="order-comment-' + data.id + '">' +
    //                                 '<div class="mr-3"></div>' +
    //                                 '<div class="media-body">' +
    //                                 (data.v_comments !== null && data.v_comments != '' ? '<div class="media-chat-item">' + nl2br(data.v_comments) + '</div>' : '') +
    //                                 comment_br +
    //                                 attachmentHtml +
    //                                 '<div class="font-size-sm text-muted mt-2">' + data.created_at + '</div>' +
    //                                 '</div><div class="ml-3"></div>' +
    //                                 '</li>';
    //                         $('.order-discussion #chat').append(html);
    //                         $('.order-discussion #chat').animate({scrollTop: $('.order-discussion #chat').prop("scrollHeight")}, 500);
    //                     }

    //                     $('#message_text').val('');
    //                     $('#msg_send_btn').removeAttr('disabled');
    //                 }
    //             },
    //             error: function (data) {
    //                 $('#msg_send_btn').removeAttr('disabled');
    //             }
    //         });
    //     } else {
    //         $('#message_text').focus();
    //         $('#msg_send_btn').removeAttr('disabled');
    //     }
    // });

    $(document).on('click', '.order-detail-ajax', function (e) {
        $(".order-number-popup").empty();
        e.preventDefault();
        var url = SITE_URL + 'order/order-detail-ajax';
        var token = $("#token").val();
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
                    //$("#order_detail_popup").modal('toggle');
                }
            }
        });
    });

    $(document).on('click', '#order-number-ajax', function (e) {
        $(".order-number-popup").empty();
        e.preventDefault();
        var url = SITE_URL + 'order/order-detail-ajax';
        var token = $("#token").val();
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

    $(document).on('hidden.bs.modal', '#order_detail_popup, #order-image-thumbnail-carousel-main, #chatsupport, #sewout_order', function () {
        $(".sewout_check").parents().removeClass('checked');
        $(".sewout_check").prop('checked', false);
        $("#sewout_cancel").removeClass('hide');
        $('.quote_pay_now').addClass('hide');
        $(".order-number-popup").empty();
        $(".order-thumbnail-popup").empty();
        $(".chat-support").empty();
    });

    $(document).on('click', '.order-image-thumbnail-carousel', function (e) {
        $(".order-thumbnail-popup").empty();
        e.preventDefault();
        // alert();
        var url = SITE_URL + 'order/order-image-carousel-ajax';
        var token = $("#token").val();
        var order_id = $(this).attr('data-id');
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, order_id: order_id},
            success: function (data) {
                if (data != null) {
                    if ($('.order-thumbnail-popup').is(':empty')) {
                        $(".order-thumbnail-popup").html(data);
                    }
                    //$(".order-number-popup").modal('show');
                }
            }
        });
    });
});