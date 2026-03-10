// fornt page hero slider
var order_details = ['v_design', 'v_design_name', 'v_po_number', 'd_dimensions_width', 'd_dimensions_type', 'e_dimensions_type', 'e_design_type', 'v_application', 'v_turnaround'];
var specification_details = ['v_stitch', 'e_include_background_color', 'v_no_of_design_colors', 'v_thread', 'v_fabric', 'v_applique', 'v_important_note', 't_comments'];
var vector_order_details = ['v_design', 'v_design_name', 'v_po_number', 'd_dimensions_width', 'd_dimensions_type', 'e_dimensions_type', 'v_application', 'v_turnaround'];
var vector_specification_details = ['v_color', 'e_include_background_color', 'v_no_of_design_colors', 'v_format', 'v_printing_process', 't_comments'];
var vector_check = '';
var vector_count = 0;
var check = '';
var count = 0;
$(window).load(function () {
    $('#placeOrderFrm #estimated_price').text('$0.00');
    var application = $("#placeOrderFrm input[name='v_application']:checked").val();
    var turnaround = $("#placeOrderFrm input[name='v_turnaround']:checked").val();
    var design_type = $("#placeOrderFrm input[name='e_design_type']:checked").val();
    var vectorapplication = $("#vectorPlaceOrderFrm input[name='v_application']:checked").val();
    var vectorturnaround = $("#vectorPlaceOrderFrm input[name='v_turnaround']:checked").val();
    if (application !== undefined && turnaround !== undefined && design_type !== undefined) {
        $('#non-mandatory').removeClass('disabled');
    } else {
        $('#non-mandatory').addClass('disabled');
    }

    if (vectorapplication !== undefined && vectorturnaround !== undefined) {
        $('#non-v-mandatory').removeClass('disabled');
    } else {
        $('#non-v-mandatory').addClass('disabled');
    }

    $('.embroidery-art-gallery .gallery-blocks-section .gallery-block img').each(function () {
        var srcUrl = $(this).attr('data-src');
        $(this).attr('src', srcUrl);
    });
});

Noty.overrideDefaults({
    theme: 'limitless',
    layout: 'topRight',
    type: 'alert',
    timeout: 2500
});

$(window).scroll(function () {
    if ($(this).scrollTop() > 1) {
        $('.order-title').addClass("sticky");
        $('.sticky-open').addClass("sticky");
        $('.slidebar-sticky').addClass("sticky");
    } else {
        $('.order-title').removeClass("sticky");
        $('.sticky-open').removeClass("sticky");
        $('.slidebar-sticky').removeClass("sticky");
    }
});
$(document).ready(function ($) {
    $('ul.nav li.dropdown').hover(function () {
        $(this).find('.dropdown-menu').stop(true, true).delay(10).fadeIn(100);
    }, function () {
        $(this).find('.dropdown-menu').stop(true, true).delay(10).fadeOut(100);
    });
    $('ul.nav li.dropdown').click(function () {
        if ($(this).find('.dropdown-menu').is(":visible")) {
            $(this).find('.dropdown-menu').stop(true, true).delay(10).fadeOut(100);
        } else {
            $(this).find('.dropdown-menu').stop(true, true).delay(10).fadeIn(100);
        }
    });
    // loader
    setTimeout(function () {
        $('body').addClass('loaded');
    }, 150);
    setTimeout(function () {
        $(".alert-success").fadeOut(5000);
        $(".alert-danger").fadeOut(5000);
    }, 10000);
    $('body').on('click', '.Metronic-alerts .close', function () {
        $(this).closest('.Metronic-alerts').fadeOut(2000, function () {
            $(this).closest('.Metronic-alerts').remove();
        });
    });
    //wow effect
    var headrhgt = $('header').outerHeight();
    //mobile menu
    //----- smooth scroll script -----//
    $('.main-naivgation a').on('click', function () {
        $('html, body').animate({
            scrollTop: $($.attr(this, 'href')).offset().top - 101
        }, 800);
        return false;
    });
    //----- mobile smooth scroll script -----//
    $('.mobile-nav-block ul li a').on('click', function () {
        $('html, body').animate({
            scrollTop: $($.attr(this, 'href')).offset().top - 55
        }, 800);
        return false;
    });
    //----- mobile nav script ----- //
    $(".btn-mobile-nav").click(function () {
        if ($(this).hasClass("active")) {
//$(this).removeClass("active");
            $("body").removeClass("show-nav");
        } else {
//$(this).addClass("active");
            $("body").addClass("show-nav");
        }
    });
    $(".mobile-nav-block ul li, .mobile-nav-block ul li a").click(function () {
//$(".btn-mobile-nav").removeClass("active");
        $("body").removeClass("show-nav");
    });
    var wrapper = $('.btn-mobile-nav');
    $('body,html').click(function (e) {
        if (
                (wrapper[0] != e.target) &&
                (!wrapper.has(e.target).length)
                ) {
//$(".btn-mobile-nav").removeClass("active");
            $("body").removeClass("show-nav");
        }
    });
    //$( '.mobile-nav-block'  ).css('top', headrhgt )

    // front banner slider
//    $('.hero-section').slick({
//        speed: 500,
//        fade: true,
//        cssEase: 'linear',
//        slidesToShow: 1,
//        slidesToScroll: 1,
//        autoplay: true,
//        nextArrow: '<a class="slick-next"></a>',
//        prevArrow: '<a class="slick-prev"></a>',
//    });
//    $('.front-banner').css('padding-top', headrhgt + 10)

    // $('.front-banner').css('padding-top', headrhgt + 25)

    $('.dashboard-slider-slick').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 5000,
        arrows: true,
        nextArrow: '<a class="slick-next"><svg xmlns="http://www.w3.org/2000/svg" width="6.48" height="10.605" viewBox="0 0 6.48 10.605"> <path id="Path_260" data-name="Path 260" d="M12.346,10.938,8.222,6.814,9.4,5.636l5.3,5.3-5.3,5.3L8.222,15.062Z" transform="translate(-8.222 -5.636)" fill="#707070"/> </svg></a>',
        prevArrow: '<a class="slick-prev"><svg xmlns="http://www.w3.org/2000/svg" width="6.48" height="10.605" viewBox="0 0 6.48 10.605"> <path id="Path_260" data-name="Path 260" d="M12.346,10.938,8.222,6.814,9.4,5.636l5.3,5.3-5.3,5.3L8.222,15.062Z" transform="translate(-8.222 -5.636)" fill="#707070"/> </svg>  </a>'
    });
    // front testimonial slider
//    $('.testimonials').slick({
//        slidesToShow: 3,
//        slidesToScroll: 1,
//        autoplay: true,
//        nextArrow: '<a class="slick-next"></a>',
//        prevArrow: '<a class="slick-prev"></a>',
//        responsive: [
//            {
//                breakpoint: 980,
//                settings: {
//                    slidesToShow: 2
//                }
//            },
//            {
//                breakpoint: 641,
//                settings: {
//                    slidesToShow: 1
//                }
//            }
//        ]
//    });
    $(".forgot-pass-link").click(function () {
        $(".login-form-box").css("display", "none");
        $(".forgott-pass-form").css("display", "block");
    });
    $(".back-to-login").click(function () {
        $(".forgott-pass-form").css("display", "none");
        $(".login-form-box").css("display", "block");
    });
    $('#placeOrderFrm .v_applique').on('click', function () {
        if ($(this).attr('id') == 'applique_Yes') {
            $('#placeOrderFrm .v_applique_value').closest('.form-group').removeClass('hide');
            //$('#placeOrderFrm .v_applique_value').addClass('required');
        } else {
            $('#placeOrderFrm .v_applique_value').closest('.form-group').addClass('hide');
            //$('#placeOrderFrm .v_applique_value').removeClass('required');
        }
    });
    $('#editOrderFrm .v_applique').change(function () {
        if ($(this).attr('id') == 'applique_Yes') {
            $('#editOrderFrm .v_applique_value').closest('.form-group').removeClass('hide');
            // $('#editOrderFrm .v_applique_value').addClass('required');
        } else {
            $('#editOrderFrm .v_applique_value').closest('.form-group').addClass('hide');
            //$('#editOrderFrm .v_applique_value').removeClass('required');
        }
    });
    $('#your_design_btn').click(function () {
        $('#your_design_file').trigger('click');
    });
    $('#supporting_design1_btn').click(function () {
        $('#supporting_design1_file').trigger('click');
    });
    $('#supporting_design2_btn').click(function () {
        $('#supporting_design2_file').trigger('click');
    });
    $('#your_design_file').change(function () {
        alert($("#file_count").val());
        var files = this.files;
        if (files.length > 1) {
            $(this).closest('.form-col').find('.uploaded-file-name').text(files.length + ' files').removeClass('hide');
        } else {
            $(this).closest('.form-col').find('.uploaded-file-name').text(files[0]['name']).removeClass('hide');
        }
    });
    $('#supporting_design1_file').change(function () {
        var files = this.files;
        $(this).closest('.form-col').find('.uploaded-file-name').text(files[0]['name']).removeClass('hide');
    });
    $('#supporting_design2_file').change(function () {
        var files = this.files;
        $(this).closest('.form-col').find('.uploaded-file-name').text(files[0]['name']).removeClass('hide');
    });

    $(".lock_unlock").click(function () {
        var type = $(this).attr('data-type');
        var value = $(this).attr('data-value');
        var btn = $(this);
        var field = $(this).attr('data-field');
        var select_value = $(this).attr('data-lock');
        var request_type = $("input[name='request_type']").val();
        var lockId = '';
        var ids = '';
        var applique_type = '';
        if (value == "application") {
            var lockId = $("#placeOrderFrm input[name='v_application']:checked").val();
            var ids = "#placeOrderFrm input[name='v_application']";
        } else if (value == "turnaround") {
            var lockId = $("#placeOrderFrm input[name='v_turnaround']:checked").val();
            var ids = "#placeOrderFrm input[name='v_turnaround']";
        } else if (value == "stitch") {
            var lockId = $("#placeOrderFrm #v_stitch").val();
            var ids = "#placeOrderFrm #v_stitch";
        } else if (value == "fabric") {
            var lockId = $("#placeOrderFrm input[name='v_fabric']:checked").val();
            var ids = "#placeOrderFrm input[name='v_fabric']";
        } else if (value == "thread") {
            var lockId = $("#placeOrderFrm input[name='v_thread']:checked").val();
            var ids = "#placeOrderFrm input[name='v_thread']";
        } else if (value == "applique") {
            var lockId = $("#placeOrderFrm input[name='v_applique']:checked").val();
            var ids = "#placeOrderFrm input[name='v_applique']";
            var applique_type = $("#placeOrderFrm input[name='v_applique_value']:checked").val();
        } else if (value == "important_note") {
            var lockId = [];
            $("#placeOrderFrm input[name='v_important_note[]']:checked").each(function () {
                lockId.push($(this).val());
            });
            //var lockId = $("#placeOrderFrm input[name='v_important_note[]']").val();
            var ids = "#placeOrderFrm #place_order_important_note_" + lockId;
        }
        if (lockId !== undefined) {
            $.ajax({
                type: 'POST',
                url: SITE_URL + 'order-lock-unlock',
                data: {type: type, value: value, lockId: lockId, field: field, request_type: request_type, applique_type: applique_type},
                success: function (data) {
                    if ($.trim(data) == "TRUE") {
                        if ($.trim(type) == "lock") {
                            if ($.trim(value) == "important_note") {
                                $(btn).attr('data_lock_id', JSON.stringify(lockId));
                            } else {
                                $(btn).attr('data_lock_id', lockId);
                            }
                            $(btn).html('<i class="fa fa-lock"></i>');
                            $(btn).attr('data-lock', lockId);
                            $(btn).attr('data-type', 'unlock');
                            if ($.trim(value) == "applique") {
                                $(btn).attr('data_type_lock_id', applique_type);
                            }
                            $('.' + value + '_popover').attr('data-content', UNLOCK_TEXT);
                            /*$("[data-popup=popover]").popover({
                             content: UNLOCK_TEXT
                             });*/
                        } else if ($.trim(type) == "unlock") {
                            $(btn).html('<i class="fa fa-unlock"></i>');
                            $(btn).attr('data-lock', '');
                            $(btn).attr('data_lock_id', '');
                            if ($.trim(value) == "applique") {
                                $(btn).attr('data_type_lock_id', '');
                                if ($.trim(lockId) == "Yes") {
                                    $(".applique-opt").addClass('hide');
                                }
                                $("#placeOrderFrm input[name='v_applique_value']").prop('checked', false);
                            }
                            $(btn).attr('data-type', 'lock');
                            $('.' + value + '_popover').attr('data-content', LOCK_TEXT)
                            /*$("[data-popup=popover]").popover({
                             content: LOCK_TEXT
                             });*/
                            if (value == "application" || value == "turnaround" || value == "fabric" || value == "thread" || value == "applique") {
                                $(ids).prop('checked', false);
                            }
                            if (value == "stitch") {
                                $(ids).prop('selected', false);
                            }
                        }
                    }
                }
            });
        }
    });

    $("#placeOrderFrm input[name='v_application'], #placeOrderFrm input[name='v_turnaround'], #placeOrderFrm #v_stitch, #placeOrderFrm input[name='v_fabric'], #placeOrderFrm input[name='v_thread'], #placeOrderFrm input[name='v_applique']").change(function () {
        var mId = "#" + $(this).attr('lock_id');
        var lockId = $(mId).attr('data_lock_id');
        var value = $(this).val();
        var field = $(this).attr('data-field');
        if (value == lockId) {
            $(mId).html('<i class="fa fa-lock"></i>');
            $(mId).attr('data-lock', value);
            $(mId).attr('data-type', 'unlock');
            $('.' + field + '_popover').attr('data-content', UNLOCK_TEXT);
        } else {
            $(mId).html('<i class="fa fa-unlock"></i>');
            $(mId).attr('data-lock', value);
            $(mId).attr('data-type', 'lock');
            $('.' + field + '_popover').attr('data-content', LOCK_TEXT);
        }
    });

    $("#placeOrderFrm input[name='v_applique_value']").change(function () {
        var value = $(this).val();
        var mId = "#" + $(this).attr('lock_id');
        var lockId = $(mId).attr('data-field-type');
        var lockTypeId = $(mId).attr('data_type_lock_id');
        var field = $(this).attr('data-field');
        if (value == lockTypeId) {
            $(mId).html('<i class="fa fa-lock"></i>');
            $(mId).attr('data-field-type', value);
            $(mId).attr('data-type', 'unlock');
            $('.' + field + '_popover').attr('data-content', UNLOCK_TEXT);
        } else {
            $(mId).html('<i class="fa fa-unlock"></i>');
            $(mId).attr('data-lock', value);
            $(mId).attr('data-type', 'lock');
            $('.' + field + '_popover').attr('data-content', LOCK_TEXT);
        }
    });

    $("#placeOrderFrm input[name='v_important_note[]']").change(function () {
        var mId = "#" + $(this).attr('lock_id');
        var lockId = $(mId).attr('data_lock_id');
        var value = $(this).val();
        var field = $(this).attr('data-field');
        if (lockId != '') {
            var jsonArr = jQuery.parseJSON(lockId);
        } else {
            var jsonArr = '';
        }
        var icount = 0;
        if ($(this).is(":checked")) {
            //if(value == lockId) {
            if ($.inArray(value, lockId) !== -1 && $("#placeOrderFrm input[name='v_important_note[]']:checked").length == jsonArr.length) {
                $(mId).html('<i class="fa fa-lock"></i>');
                $(mId).attr('data-lock', value);
                $(mId).attr('data-type', 'unlock');
                $('.important_note_popover').attr('data-content', UNLOCK_TEXT);
            } else {
                $(mId).html('<i class="fa fa-unlock"></i>');
                $(mId).attr('data-lock', value);
                $(mId).attr('data-type', 'lock');
                $('.important_note_popover').attr('data-content', LOCK_TEXT);
            }

        } else {
            //if(value != lockId) {
            $("#placeOrderFrm input[name='v_important_note[]']:checked").each(function () {
                if ($.inArray($(this).val(), lockId) !== -1) {
                    icount++;
                }
            });

            if (icount == jsonArr.length && $("#placeOrderFrm input[name='v_important_note[]']:checked").length == jsonArr.length) {
                $(mId).html('<i class="fa fa-lock"></i>');
                $(mId).attr('data-lock', lockId);
                $(mId).attr('data-type', 'unlock');
                $('.important_note_popover').attr('data-content', UNLOCK_TEXT);
            } else {
                $(mId).html('<i class="fa fa-unlock"></i>');
                $(mId).attr('data-lock', value);
                $(mId).attr('data-type', 'lock');
                $('.important_note_popover').attr('data-content', LOCK_TEXT);
            }
            /*if($.inArray(value, lockId) !== -1) {
             $(mId).html('<i class="fa fa-unlock"></i>');
             $(mId).attr('data-lock', value);
             $(mId).attr('data-type','lock');
             } else {
             $(mId).html('<i class="fa fa-lock"></i>');
             $(mId).attr('data-lock', lockId);
             $(mId).attr('data-type','unlock');
             }*/
        }
    });

    $(document).on("change", "input[name='v_default_card']", function () {
        if ($(this).prop("checked") == true) {
            $(document).find('.set_default_card').removeClass('hide');
        } else {
            $(document).find('.set_default_card').addClass('hide');
        }
    });

    $('#placeOrderFrm').on('submit', function (e) {
        e.stopImmediatePropagation();
        e.stopPropagation();
        var form = $(this);
        $('.get_a_quote').prop('disabled', true);
        $('.place_order').prop('disabled', true);
        form.find(".form-col").removeClass('has-error');
        $(document).find(".file-input_error").remove();
        var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;

        if (file_count == 0) {
            $('.file-input-div').append('<span class="help-block help-block-error file-input_error">Please upload design file </span>');
            scrollTo($('.help-block-error'), -200);
            $('.get_a_quote').prop('disabled', false);
            $('.place_order').prop('disabled', false);
            $(document).find('.allow-loader-place-order').addClass('hide');
            $(document).find('.allow-loader-get-a-quote').addClass('hide');
            return false;
        }

        if (form_valid('#placeOrderFrm')) {
            var is_sewout_paid = $(document).find('.sewout_paid').val();
            var is_default_card_added = $(document).find('.default_card_added').val();
            var code = $(document).find("#sampling_promocode").val();
            var expire = $(document).find("#promocode_expire").val();
            var application = $("#placeOrderFrm input[name='v_application']:checked").val();
            var turnaround = $("#placeOrderFrm input[name='v_turnaround']:checked").val();
            var design_type = $("#placeOrderFrm input[name='e_design_type']:checked").val();
            if (!is_sewout_paid && typeof is_sewout_paid != 'undefined') {
                if ($(document).find("#is_sewout").prop('checked')) {
                    e.preventDefault();
                    $.ajax({
                        type: 'POST',
                        url: SITE_URL + 'sewout-price',
                        data: {application: application, turnaround: turnaround, design_type: design_type},
                        success: function (data) {
                            if ($.trim(data.msg) == 'TRUE') {
                                $("#sewout_error").addClass('hide');
                                $('.get_a_quote').addClass('hide');
                                $("#modal_body_text").html('$' + data.price);
                                $(document).find("#monthly_payment_allow").val(data.monthly_payment_allow);
                                $(document).find("#monthly_payment_default_card").val(data.monthly_payment_default_card);
                                $(document).find("#manual_payment_allow").val(data.manual_payment_allow);
                                if (data.monthly_payment_allow == '1' && data.monthly_payment_default_card == '1' && data.manual_payment_allow == '0') {
                                    $(document).find('.sewout_paid').val(1);
                                    if ($('#placeOrderFrm').length > 0) {
                                        $(document).find("#placeOrderFrm").submit();
                                    }
                                } else if (data.monthly_payment_allow == '1' && data.monthly_payment_default_card == '0' && data.manual_payment_allow == '0') {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    $('#sewout_order').after(data.html);
                                    setTimeout(function () {
                                        $(document).find('#monthly_payment_modal').modal({
                                            backdrop: 'static',
                                            keyboard: false
                                        });
                                    }, 100);
                                } else if (data.monthly_payment_allow == '1' && data.monthly_payment_default_card == '0' && data.manual_payment_allow == '1') {
                                    $(document).find('.sewout_paid').val(1);
                                    if ($('#placeOrderFrm').length > 0) {
                                        $(document).find("#placeOrderFrm").submit();
                                    }
                                } else {
                                    if (data.is_sewout_mandatory == '0') {
                                        if (data.code != undefined && (data.code == '2' || data.expire == '0')) {
                                            if ($('.sewout').prop("checked") == true) {
                                                e.preventDefault();
                                                e.stopPropagation();
                                                $(document).find('#sewout_order').modal({
                                                    backdrop: 'static',
                                                    keyboard: false
                                                });
                                                $('.get_a_quote').prop('disabled', false);
                                                $('.place_order').prop('disabled', false);
                                                $(document).find('.allow-loader-place-order').addClass('hide');
                                                $(document).find('.allow-loader-get-a-quote').addClass('hide');
                                                return false;
                                            }
                                        } else if (data.code != undefined && data.code == '3') {
                                            if ($('#placeOrderFrm').length > 0) {
                                                $(document).find("#placeOrderFrm").submit();
                                            }
                                        } else {
                                            $(document).find(".sampling_options_div").html(data.html).removeClass('hide');
//                                            $('#sewout_order').modal('toggle');
                                            $(document).find('#sewout_order').modal({
                                                backdrop: 'static',
                                                keyboard: false
                                            });
                                        }
                                    } else {
                                        $(document).find('.sewout_paid').val(1);
                                        if ($('#placeOrderFrm').length > 0) {
                                            $(document).find("#placeOrderFrm").submit();
                                        }
                                    }
                                }
                            } else {
                                //There is no sewout price > 0
                                $(document).find('.sewout_paid').val(1);
                                if ($('#placeOrderFrm').length > 0) {
                                    $(document).find("#placeOrderFrm").submit();
                                }
                            }
                        }
                    });
                } else if (!is_default_card_added && typeof is_default_card_added != 'undefined') {
                    e.preventDefault();
                    $.ajax({
                        type: 'POST',
                        url: SITE_URL + 'check-default-card',
                        success: function (data) {
                            if ($.trim(data.msg) == 'TRUE') {
                                if (data.monthly_payment_allow == '1' && data.monthly_payment_default_card == '0' && data.manual_payment_allow == '0') {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    $('#sewout_order').after(data.html);
                                    setTimeout(function () {
                                        $(document).find('#monthly_payment_modal').modal({
                                            backdrop: 'static',
                                            keyboard: false
                                        });
                                    }, 100);
                                    return false;
                                } else {
                                    $(document).find('.default_card_added').val(1);
                                    if ($('#placeOrderFrm').length > 0) {
                                        $(document).find("#placeOrderFrm").submit();
                                    }
                                }
                            }
                        }
                    });
                }
            }
        } else {
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 100
            }, 1000);
            $('.get_a_quote').prop('disabled', false);
            $('.place_order').prop('disabled', false);
            $(document).find('.allow-loader-place-order').addClass('hide');
            $(document).find('.allow-loader-get-a-quote').addClass('hide');
            return false;
        }
    });

    $('.get_a_quote').click(function (e) {
        $('<input>').attr('type', 'hidden').attr('name', 'get_a_quote').attr('value', 'Get A Quote').appendTo('#placeOrderFrm');
    });

    $(document).on('click', '.add_default_card', function () {
        if (($("#monthly_payment_modal").data('bs.modal') || {})._isShown) {
            $('#monthly_payment_modal').modal('toggle');
        }
        setTimeout(function () {
            $(document).find('#default_card_modal').modal({
                backdrop: 'static',
                keyboard: false
            });
        }, 100);
    });

    $(".vector_lock_unlock").click(function () {
        var type = $(this).attr('data-type');
        var value = $(this).attr('data-value');
        var btn = $(this);
        var field = $(this).attr('data-field');
        var select_value = $(this).attr('data-lock');
        var request_type = $("input[name='request_type']").val();
        var lockId = '';
        var ids = '';
        if (value == "application") {
            var lockId = $("#vectorPlaceOrderFrm input[name='v_application']:checked").val();
            var ids = "#vectorPlaceOrderFrm input[name='v_application']";
        } else if (value == "turnaround") {
            var lockId = $("#vectorPlaceOrderFrm input[name='v_turnaround']:checked").val();
            var ids = "#vectorPlaceOrderFrm input[name='v_turnaround']";
        } else if (value == "format") {
            var lockId = $("#vectorPlaceOrderFrm input[name='v_format']:checked").val();
            var ids = "#vectorPlaceOrderFrm input[name='v_format']:checked";
        } else if (value == "printing_process") {
            var lockId = $("#vectorPlaceOrderFrm input[name='v_printing_process']:checked").val();
            var ids = "#vectorPlaceOrderFrm input[name='v_printing_process']";
        }

        if (lockId !== undefined) {
            $.ajax({
                type: 'POST',
                url: SITE_URL + 'order-lock-unlock',
                data: {type: type, value: value, lockId: lockId, field: field, request_type: request_type},
                success: function (data) {
                    if ($.trim(data) == "TRUE") {
                        if (type == "lock") {
                            //console.log(lockId);
                            $(btn).html('<i class="fa fa-lock"></i>');
                            $(btn).attr('data-lock', lockId);
                            $(btn).attr('data_lock_id', lockId);
                            $(btn).attr('data-type', 'unlock');
                            $('.' + value + '_popover').attr('data-content', UNLOCK_TEXT);
                            /*$("[data-popup=popover]").popover({
                             content: UNLOCK_TEXT
                             });*/
                        } else if (type == "unlock") {
                            $(btn).html('<i class="fa fa-unlock"></i>');
                            $(btn).attr('data-lock', '');
                            $(btn).attr('data_lock_id', '');
                            $(btn).attr('data-type', 'lock');
                            $('.' + value + '_popover').attr('data-content', LOCK_TEXT);
                            /*$("[data-popup=popover]").popover({
                             content: LOCK_TEXT
                             });*/
                            if (value == "application" || value == "turnaround" || value == "fabric" || value == "thread") {
                                $(ids).prop('checked', false);
                            }
                            if (value == "stitch") {
                                $(ids).prop('selected', false);
                            }
                        }
                    }
                }
            });
        }
    });

    $("#vectorPlaceOrderFrm input[name='v_application'], #vectorPlaceOrderFrm input[name='v_turnaround'], #vectorPlaceOrderFrm input[name='v_format'], #vectorPlaceOrderFrm input[name='v_printing_process']").change(function () {
        var mId = "#" + $(this).attr('lock_id');
        var lockId = $(mId).attr('data_lock_id');
        var value = $(this).val();
        var field = $(this).attr('data-field');
        if (value == lockId) {
            $(mId).html('<i class="fa fa-lock"></i>');
            $(mId).attr('data-lock', value);
            $(mId).attr('data-type', 'unlock');
            $('.' + field + '_popover').attr('data-content', UNLOCK_TEXT);
        } else {
            $(mId).html('<i class="fa fa-unlock"></i>');
            $(mId).attr('data-lock', value);
            $(mId).attr('data-type', 'lock');
            $('.' + field + '_popover').attr('data-content', LOCK_TEXT);
        }
    });

    $('#vectorPlaceOrderFrm').on('submit', function (e) {
        e.stopImmediatePropagation();
        e.stopPropagation();
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        $(document).find(".file-input_error").remove();
        var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
        if (file_count == 0) {
            $('.file-input-div').append('<span class="help-block help-block-error file-input_error">Please upload design file </span>');
            scrollTo($('.help-block-error'), -200);
            return false;
        }
        if (form_valid('#vectorPlaceOrderFrm')) {
            $('.place_order').prop('disabled', true);
            $(document).find('.allow-loader').removeClass('hide');
            /*var rcres = grecaptcha.getResponse();
             if (rcres.length) {
             return true;
             } else {
             if ($('.recaptcha-row').find('.help-block-error').length == 0) {
             $('.recaptcha-row').append('<span class="help-block help-block-error">Please ensure that you are a human! </span>')
             } else {
             $('.recaptcha-row').find('.help-block-error').show();
             }
             
             return false;
             }*/

            var is_default_card_added = $(document).find('.default_card_added').val();
            if (!is_default_card_added && check_user != '') {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: SITE_URL + 'check-default-card',
                    success: function (data) {
                        if ($.trim(data.msg) == 'TRUE') {
                            if (data.monthly_payment_allow == '1' && data.monthly_payment_default_card == '0' && data.manual_payment_allow == '0') {
                                e.preventDefault();
                                e.stopPropagation();
                                $('.sewout_order').html(data.html);
                                setTimeout(function () {
                                    $(document).find('#monthly_payment_modal').modal({
                                        backdrop: 'static',
                                        keyboard: false
                                    });
                                }, 100);
                                return false;
                            } else {
                                $(document).find('.default_card_added').val(1);
                                if ($('#vectorPlaceOrderFrm').length > 0) {
                                    $(document).find("#vectorPlaceOrderFrm").submit();
                                }
                            }
                        }
                    }
                });
            }
        } else {
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 100
            }, 1000);
            return false;
        }
    });
    $('#editOrderFrm').submit(function () {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        $('.edit_order_disabled').attr('disabled', true);
        if (form_valid('#editOrderFrm')) {
            $('.place_order').prop('disabled', true);
            $(document).find('.allow-loader').removeClass('hide');
            var rcres = grecaptcha.getResponse();
            if (rcres.length) {
                return true;
            } else {
                if ($('.recaptcha-row').find('.help-block-error').length == 0) {
                    $('.recaptcha-row').append('<span class="help-block help-block-error">Please ensure that you are a human! </span>')
                } else {
                    $('.recaptcha-row').find('.help-block-error').show();
                }
                $('.place_order').prop('disabled', false);
                return false;
            }
        } else {
            $('.edit_order_disabled').attr('disabled', false);
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 100
            }, 1000);
            return false;
        }
    });
    $('#editVectorOrderFrm').submit(function () {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        if (form_valid('#editVectorOrderFrm')) {
            $('.place_order').prop('disabled', true);
            $(document).find('.allow-loader').removeClass('hide');
            console.log('called');
            var rcres = grecaptcha.getResponse();
            if (rcres.length) {
                return true;
            } else {
                if ($('.recaptcha-row').find('.help-block-error').length == 0) {
                    $('.recaptcha-row').append('<span class="help-block help-block-error">Please ensure that you are a human! </span>')
                } else {
                    $('.recaptcha-row').find('.help-block-error').show();
                }

                return false;
            }

        } else {
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 100
            }, 1000);
            return false;
        }
    });
    $('#updateAccountFrm').submit(function () {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        if (form_valid('#updateAccountFrm')) {
            return true;
        } else {
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 100
            }, 1000);
            return false;
        }
    });
    $('#orderReportFrm').submit(function () {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        if (form_valid('#orderReportFrm')) {
            return true;
        } else {
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 100
            }, 1000);
            return false;
        }
    });
    // $('#contactFrm').submit(function () {
    //     // alert("TEST");
    //     var form = $(this);
    //     form.find(".form-row").removeClass('has-error');
    //     if (form_valid('#contactFrm')) {

    //         var rcres = grecaptcha.getResponse();
    //         if (rcres.length) {
    //             var formData = new FormData($('#contactFrm')[0]);
    //             if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
    //                 for (var i = 0, len = attachmentFiles.length; i < len; i++) {
    //                     formData.append("v_application_images[]", attachmentFiles[i].file);
    //                 }
    //                 attachmentFiles = [];
    //             }
    //             $.ajax({
    //                 type: "POST",
    //                 enctype: 'multipart/form-data',
    //                 url: $("#contactFrm").attr("action"),
    //                 data: formData,
    //                 processData: false,
    //                 contentType: false,
    //                 cache: false,
    //                 timeout: 600000,
    //                 success: function (data) {
    //                     curObj.find('button[type=submit]').removeAttr('disabled');
    //                     if (data.message == 'TRUE') {
    //                         //window.location.href = data.redirect_url;
    //                     }
    //                 }
    //             });
    //         } else {
    //             if ($('.recaptcha-row').find('.help-block-error').length == 0) {
    //                 $('.recaptcha-row').append('<span class="help-block help-block-error">Please ensure that you are a human! </span>')
    //             } else {
    //                 $('.recaptcha-row').find('.help-block-error').show();
    //             }

    //             return false;
    //         }

    //     } else {
    //         $('html, body').animate({
    //             scrollTop: $('.help-block-error').first().offset().top - 100
    //         }, 1000);
    //         return false;
    //     }
    //     return false;
    // });

    $("#placeOrderFrm input[type!='file'], #placeOrderFrm radio, #placeOrderFrm select, #placeOrderFrm textarea, #placeOrderFrm checkbox, #editOrderFrm input[type!='file'], #editOrderFrm radio, #editOrderFrm select, #editOrderFrm textarea, #editOrderFrm checkbox").change(function () {

        var total_checked = 1;
        var scount = 0;
        var ele_name = $(this).attr('name');
        var ele_value = $(this).val().trim();
        var ele_type = $(this).attr('type');
        var ele_id = $(this).attr('id');
        if (ele_value == '') {
            if (ele_name == 'd_dimensions_width' || ele_name == 'd_dimensions_type' || ele_name == 'e_dimensions_type') {
                count = count - 3;
            } else {
                count = count - 1;
            }
            $('.' + ele_name + '_print_span').addClass('hide');
        } else if (ele_value != '') {
            count = count + 1;
            //design size
            if (ele_name == 'd_dimensions_width' || ele_name == 'd_dimensions_type' || ele_name == 'e_dimensions_type') {
                var ele_value = $('select[name="d_dimensions_type"]').val() + ' | ' + $('input[name="d_dimensions_width"]').val() + " " + $('select[name="e_dimensions_type"]').val();
                $('.d_dimensions_width_print_span td:eq(1)').text(ele_value);
                $('.d_dimensions_width_print_span').removeClass('hide');
            } else if (ele_name == 'v_applique' || ele_name == 'v_applique_value') {
                if ($('input[name="v_applique"]:checked').val() == "Yes") {
                    var ele_value = $('input[name="v_applique"]:checked').val() + ' | ' + $('input[name="v_applique_value"]:checked').val();
                } else {
                    var ele_value = $('input[name="v_applique"]:checked').val();
                }
                $('.v_applique_print_span td:eq(1)').text(ele_value);
                $('.v_applique_print_span').removeClass('hide');
            } else {
                if (ele_type == 'radio') {
                    ele_value = $("label[for='" + ele_id + "']").text();
                } else if ($(this).is('select')) {
                    ele_id = $(this).attr('id');
                    ele_value = $("#" + ele_id + " option:selected").text();
                } else if (ele_type == 'checkbox' && ele_name == 'v_important_note[]') {
                    total_checked = $("input[name='" + ele_name + "']:checked").length;
                    ele_name = ele_name.replace("[]", '');
                    if ($('#' + ele_id).is(":checked")) {
                        if (check == '') {
                            check = "- " + $("label[for='" + ele_id + "']").text() + "<br>";
                        } else {
                            check = check + "- " + $("label[for='" + ele_id + "']").text() + "<br>";
                        }
                    } else {
                        check = check.replace("- " + $("label[for='" + ele_id + "']").text() + "<br>", '');
                    }
                    ele_value = check;
                }
            }
            $('body').find('.' + ele_name + '_print_span td:eq(1)').html(ele_value);
            if (total_checked < 1) {
                $('.' + ele_name + '_print_span').addClass('hide');
            } else {
                $('.' + ele_name + '_print_span').removeClass('hide');
            }
        }

        if (inArray(ele_name, order_details)) {
            if (count > 0) {
                $('.order-detail').removeClass('hide');
            } else {
                $('.order-detail').addClass('hide');
            }
        } else {
            for (var i = 0; i < specification_details.length; i++) {
                if (specification_details[i] == 'v_important_note') {
                    total_checked = $("input[name='" + specification_details[i] + "[]']:checked").length;
                    if (total_checked > 0) {
                        scount = 1;
                        break;
                    }
                } else if (specification_details[i] == 'e_include_background_color' || specification_details[i] == 'v_thread' || specification_details[i] == 'v_fabric' || specification_details[i] == 'v_applique') {
                    total_checked = $("input[name='" + specification_details[i] + "']:checked").length;
                    if (total_checked > 0) {
                        scount = 1;
                        break;
                    }

                } else if (specification_details[i] == 'v_stitch' || specification_details[i] == 'v_no_of_design_colors') {
                    if ($("input[name='" + specification_details[i] + "']").val() != undefined) {
                        scount = 1;
                        break;
                    }

                } else if (specification_details[i] == 't_comments') {
                    if ($("textarea[name='" + specification_details[i] + "']").val() != '') {
                        scount = 1;
                        break;
                    }
                }
            }

            if (scount > 0) {
                $('.order-specification').removeClass('hide');
            } else {
                $('.order-specification').addClass('hide');
            }
        }

    });

    $("#vectorPlaceOrderFrm input[type!='file'], #vectorPlaceOrderFrm radio, #vectorPlaceOrderFrm select, #vectorPlaceOrderFrm textarea, #vectorPlaceOrderFrm checkbox,#editVectorOrderFrm input[type!='file'], #editVectorOrderFrm radio, #editVectorOrderFrm select, #editVectorOrderFrm textarea, #editVectorOrderFrm checkbox").change(function () {
        //var value = $(this).val();
        var total_checked = 1;
        var scount = 0;
        var ele_name = $(this).attr('name');
        var ele_value = $(this).val().trim();
        var ele_type = $(this).attr('type');
        var ele_id = $(this).attr('id');
        //console.log(ele_value);
        if (ele_value == '') {
            if (ele_name == 'd_dimensions_width' || ele_name == 'd_dimensions_type' || ele_name == 'e_dimensions_type') {
                vector_count = vector_count - 3;
            } else {
                vector_count = vector_count - 1;
            }
            $('.' + ele_name + '_print_span').addClass('hide');
        } else if (ele_value != '') {
            vector_count = vector_count + 1;
            //design size
            if (ele_name == 'd_dimensions_width' || ele_name == 'd_dimensions_type' || ele_name == 'e_dimensions_type') {
                var ele_value = $('select[name="d_dimensions_type"]').val() + ' | ' + $('input[name="d_dimensions_width"]').val() + " " + $('select[name="e_dimensions_type"]').val();
                $('.d_dimensions_width_print_span td:eq(1)').text(ele_value);
                $('.d_dimensions_width_print_span').removeClass('hide');
            } else {
                if (ele_type == 'radio') {
                    ele_value = $("label[for='" + ele_id + "']").text();
                } else if ($(this).is('select')) {
                    ele_id = $(this).attr('id');
                    ele_value = $("#" + ele_id + " option:selected").text();
                } else if (ele_type == 'checkbox' && ele_name == 'v_important_note[]') {
                    total_checked = $("input[name='" + ele_name + "']:checked").length;
                    // alert(total_checked);
                    ele_name = ele_name.replace("[]", '');
                    if ($('#' + ele_id).is(":checked")) {
                        if (vector_check == '') {
                            vector_check = "- " + $("label[for='" + ele_id + "']").text() + "<br>";
                        } else {
                            vector_check = vector_check + "- " + $("label[for='" + ele_id + "']").text() + "<br>";
                        }
                    } else {
                        vector_check = vector_check.replace("- " + $("label[for='" + ele_id + "']").text() + "<br>", '');
                    }
                    ele_value = vector_check;
                }
            }
            $('body').find('.' + ele_name + '_print_span td:eq(1)').html(ele_value);
            if (total_checked < 1) {
                $('.' + ele_name + '_print_span').addClass('hide');
            } else {
                $('.' + ele_name + '_print_span').removeClass('hide');
            }
        }

        if (inArray(ele_name, vector_order_details)) {
            if (vector_count > 0) {
                $('.order-detail').removeClass('hide');
            } else {
                $('.order-detail').addClass('hide');
            }
        } else {
            for (var i = 0; i < vector_specification_details.length; i++) {
                if (vector_specification_details[i] == 'v_color') {
                    total_checked = $("input[name='" + vector_specification_details[i] + "']:checked").length;
                    if (total_checked > 0) {
                        scount = 1;
                        break;
                    }
                } else if (vector_specification_details[i] == 'e_include_background_color' || vector_specification_details[i] == 'v_format' || vector_specification_details[i] == 'v_printing_process') {
                    total_checked = $("input[name='" + vector_specification_details[i] + "']:checked").length;
                    if (total_checked > 0) {
                        scount = 1;
                        break;
                    }

                } else if (vector_specification_details[i] == 'v_no_of_design_colors') {
                    if ($("input[name='" + vector_specification_details[i] + "']").val() != undefined) {
                        scount = 1;
                        break;
                    }

                } else if (vector_specification_details[i] == 't_comments') {
                    if ($("textarea[name='" + vector_specification_details[i] + "']").val() != '') {
                        scount = 1;
                        break;
                    }
                }
            }

            if (scount > 0) {
                $('.order-specification').removeClass('hide');
            } else {
                $('.order-specification').addClass('hide');
            }
        }
    });

    $('#placeOrderFrm input[name="v_application"], #placeOrderFrm input[name="v_turnaround"], #placeOrderFrm input[name="e_design_type"], #editOrderFrm input[name="v_application"], #editOrderFrm input[name="v_turnaround"], #editOrderFrm input[name="e_design_type"]').change(function () {
        //$(".sewout").parents().removeClass('checked');
        //$(".sewout").prop('checked', false);
        changePrice();
    });
    $('#vectorPlaceOrderFrm input[name="v_application"], #vectorPlaceOrderFrm input[name="v_turnaround"],#editVectorOrderFrm input[name="v_application"], #editVectorOrderFrm input[name="v_turnaround"]').change(function () {
        changeVectorPrice();
    });

    $('#placeOrderFrm input[name="v_application"]').change(function () {
        var application = $("#placeOrderFrm input[name='v_application']:checked").val();
        var url = SITE_URL + 'check-sewout';
        if (application !== undefined) {
            $.ajax({
                type: "POST",
                url: url,
                data: {application: application},
                success: function (data) {
                    if ($.trim(data.msg) == "FALSE") {
                        if (data.is_sewout_mandatory == '0') {
                            $(".sewout").prop('checked', false);
                            $("#sewout_option").addClass('hide');
                        }
                    } else {
                        $("#sewout_option").removeClass('hide');
                    }
                }
            });
        }
    });

    $('#placeOrderFrm #promocode_apply').click(function () {
        var promocode = $('#promo_code').val();
        var order_type = $("#placeOrderFrm input[name='request_type']").val();
        var application = $("#placeOrderFrm input[name='v_application']:checked").val();
        var turnaround = $("#placeOrderFrm input[name='v_turnaround']:checked").val();
        var design_type = $("#placeOrderFrm input[name='e_design_type']:checked").val();
        if (promocode == '') {
            $('#promo_code').focus();
            $('.promo-code-applied').addClass('hide');
            $('.promo-code-exist').removeClass('hide');
            $('.promo_code_error_lable').text('Please enter promocode.');
        } else if (design_type == '') {
            $('.e_design_type_error').removeClass('hide').text('Please select design type.');
            $('#placeOrderFrm input[name="e_design_type"]').blur().focus();
        } else if (turnaround == '') {
            $('.e_turnaround_error').removeClass('hide').text('Please select turnaround.');
            $('#placeOrderFrm input[name="v_turnaround"]').blur().focus();
        } else if (application == '') {
            $('.e_application_error').removeClass('hide').text('Please select application.');
            $('#placeOrderFrm input[name="v_application"]').blur().focus();
        } else {
            $('#placeOrderFrm #promocode_apply').attr('disabled');
            $('#placeOrderFrm #promocode_apply').text('Validating...');
            $.ajax({
                url: SITE_URL + 'validate-promocode',
                type: "POST",
                data: {promocode: promocode, application: application, turnaround: turnaround, design_type: design_type, order_type: order_type},
                success: function (data) {
                    console.log(data);
                    if ($.trim(data.status) == 'FALSE') {
//                        $('<p style="width: 280px;">' + data.message + '</p>').appendTo('body').modal();
                        $('.promo-code-exist').removeClass('hide');
                        $('.promo-code-applied').addClass('hide');
                        $('.promo_code_error_lable').text(data.message);
                        $('#placeOrderFrm #promo_code_id').val();
                    } else if ($.trim(data.status) == 'TRUE') {
                        $('#placeOrderFrm .promo-code-exist').addClass('hide');
                        $('#placeOrderFrm #promo_code').addClass('disabled');
                        $('#placeOrderFrm #promo_code_id').val(data.id);
                        $('#placeOrderFrm #promocode_apply').addClass('hide');
                        $('#placeOrderFrm #promocode_remove').removeClass('hide');
//                        $('#placeOrderFrm #promocode_desc').html('<p style="color: green;">' + data.message + '</p>');
                        $('.promo-code-applied').removeClass('hide');
                        $('.promo-code-exist').addClass('hide');
                        $('.promo_code_error_lable').text('');
                        $('.promo_code_lable').text(data.message);
                        if (data.exMessage != '') {
                            $('#placeOrderFrm #max_discount_amount').text(data.exMessage);
                        }
                        $('#placeOrderFrm #discount_text').val(data.discount);
                        $('#placeOrderFrm #discount_amount').text('$' + data.discount + ' USD');
                        $('#placeOrderFrm #estimated_price').text('$' + data.discountedAmount + ' USD');
                        $('#placeOrderFrm .discount-amount-div').removeClass('hide');
                    } else {
                        $('.promo-code-applied').addClass('hide');
                        $('.promo-code-exist').removeClass('hide');
                        $('#placeOrderFrm #promo_code_id').val();
                        $('.promo_code_error_lable').text(promocode + ' Invalid promocode !!');
                    }
                    $('#placeOrderFrm #promocode_apply').removeAttr('disabled');
                    $('#placeOrderFrm #promocode_apply').text('Apply');
                }
            });
        }

    });
    $('#placeOrderFrm #promocode_remove').click(function () {
        $('#placeOrderFrm #estimated_price').text('$' + $("#estimate_text").val() + ' USD');
        $('#placeOrderFrm #promo_code').val('');
        $('#placeOrderFrm #promo_code').removeClass('hide');
        $('#placeOrderFrm #promo_code_id').val('');
        $('#placeOrderFrm #promocode_apply').removeClass('hide');
        $('#placeOrderFrm #promocode_remove').addClass('hide');
        $('#placeOrderFrm #promocode_desc').html('');
        $('#placeOrderFrm #discount_amount').text('');
        $('#placeOrderFrm #discount_text').val('');
        $('#placeOrderFrm .discount-amount-div').addClass('hide');
        $('#placeOrderFrm #promo_code').removeClass('disabled');
        $('#placeOrderFrm .promo-code-applied').addClass('hide');
    });
    $('#vectorPlaceOrderFrm #promocode_apply').click(function () {
        var promocode = $('#promo_code').val();
        var order_type = $("#vectorPlaceOrderFrm input[name='request_type']").val();
        var application = $("#vectorPlaceOrderFrm input[name='v_application']:checked").val();
        var turnaround = $("#vectorPlaceOrderFrm input[name='v_turnaround']:checked").val();
        if (promocode == '') {
            $('#promo_code').focus();
            $('.promo-code-applied').addClass('hide');
            $('.promo-code-exist').removeClass('hide');
            $('.promo_code_error_lable').text('Please enter promocode.');
        } else if (turnaround == '') {
            $('#vector_place_order_turnaround').blur().focus();
        } else if (application == '') {
            $('#vector_place_order_application').blur().focus();
        } else {
            $('#vectorPlaceOrderFrm #promocode_apply').attr('disabled');
            $('#vectorPlaceOrderFrm #promocode_apply').text('Validating...');
            $.ajax({
                url: SITE_URL + 'validate-promocode',
                type: "POST",
                data: {promocode: promocode, application: application, turnaround: turnaround, page: 'Vector', order_type: order_type},
                success: function (data) {
                    if ($.trim(data.status) == 'FALSE') {
//                        $('<p style="width: 280px;">' + data.message + '</p>').appendTo('body').modal();
                        $('.promo-code-exist').removeClass('hide');
                        $('.promo-code-applied').addClass('hide');
                        $('.promo_code_error_lable').text(data.message);
                    } else if ($.trim(data.status) == 'TRUE') {
                        $('#vectorPlaceOrderFrm .promo-code-exist').addClass('hide');
                        $('#vectorPlaceOrderFrm #promo_code').addClass('disabled');
                        $('#vectorPlaceOrderFrm #promo_code_id').val(data.id);
                        $('#vectorPlaceOrderFrm #promocode_apply').addClass('hide');
                        $('#vectorPlaceOrderFrm #promocode_remove').removeClass('hide');
//                        $('#vectorPlaceOrderFrm #promocode_desc').html('<p style="color: green;">' + data.message + '</p>');
                        $('.promo-code-applied').removeClass('hide');
                        $('.promo-code-exist').addClass('hide');
                        $('#vectorPlaceOrderFrm #promo_code_id').val('');
                        $('.promo_code_lable').html(data.message);
                        if (data.exMessage != '') {
                            $('#vectorPlaceOrderFrm #max_discount_amount').text(data.exMessage);
                        }
                        $('#vectorPlaceOrderFrm #discount_amount').text('$' + data.discount + ' USD');
                        $('#vectorPlaceOrderFrm #estimated_price').text('$' + data.discountedAmount + ' USD');
                        $('#vectorPlaceOrderFrm .discount-amount-div').removeClass('hide');
                    } else {
//                        $('<p style="width: 280px;"> Invalid promocode !!</p>').appendTo('body').modal();
                        $('.promo-code-applied').addClass('hide');
                        $('.promo-code-exist').removeClass('hide');
                        $('#vectorPlaceOrderFrm #promo_code_id').val('');
                        $('.promo_code_error_lable').text(promocode + ' Invalid promocode !!');
                    }

                    $('#vectorPlaceOrderFrm #promocode_apply').removeAttr('disabled');
                    $('#vectorPlaceOrderFrm #promocode_apply').text('Apply');
                }
            });
        }

    });
    $('#vectorPlaceOrderFrm #promocode_remove').click(function () {
        $('#vectorPlaceOrderFrm #estimated_price').text('$' + $("#estimate_text").val() + ' USD');
        $('#vectorPlaceOrderFrm #promo_code').val('');
        $('#vectorPlaceOrderFrm #promo_code').removeClass('hide');
        $('#vectorPlaceOrderFrm #promo_code_id').val('');
        $('#vectorPlaceOrderFrm #promocode_apply').removeClass('hide');
        $('#vectorPlaceOrderFrm #promocode_remove').addClass('hide');
        $('#vectorPlaceOrderFrm #promocode_desc').html('');
        $('#vectorPlaceOrderFrm #discount_amount').text('');
        $('#vectorPlaceOrderFrm .discount-amount-div').addClass('hide');
        $('#vectorPlaceOrderFrm #promo_code').removeClass('disabled');
        $('#vectorPlaceOrderFrm .promo-code-applied').addClass('hide');
    });
    $(document).on('click', '.add_order_image_div', function () {
        var div_id = $(this).parents('.order_body').attr('data-value');
        if (div_id < 5) {
            var num = parseInt(div_id) + 1;
            var html = '<div class="order_body" data-value="' + num + '" id="order_body_' + num + '">' +
                    '<div class="form-group row">' +
                    '<label class="col-form-label col-md-2">Additional Image ' + div_id + '</label>' +
                    '<div class="col-md-4">' +
                    '<input type="file" class="form-input-styled" name="v_design[]" id="your_design_file_' + num + '" data-fouc>' +
                    '</div>' +
                    '<div class="col-md-1">' +
                    '<div class="form-group add_order_image_btn_div">' +
                    '<a class="btn btn-melco add_order_image_div legitRipple" href="javascript:void(0)" id="add_order_image_div_' + num + '">' +
                    '<i class="fa fa-plus"></i>' +
                    '</a>' +
                    '</div>' +
                    '</div>' +
                    '</div>' +
                    '</div>';
            setTimeout(function () {
                $('.form-input-styled').uniform({
                    fileButtonClass: 'action btn btn-melco'
                });
            }, 10);
            $(this).parents('.main_order_body').append(html);
            $('#add_order_image_div_' + parseInt(div_id)).parents('.add_order_image_btn_div').remove();
        }
    });
    // Initialize File Upload
    $('.form-input-styled').uniform({
        fileButtonClass: 'action btn btn-melco'
    });
// Default initialization
    $('.select').select2({
        minimumResultsForSearch: Infinity,
    });
    $('.select-search').select2();
    $('.form-check-input-styled').uniform();
    $('.form-check-input-styled-primary').uniform({
        wrapperClass: 'border-grey-400'
    });
    setTimeout(function () {
        $('#editOrderFrm .uniform-checker').each(function (index, element) {
            if ($(element).children().hasClass('checked')) {
                $('#' + $(element).attr('id')).removeClass('border-grey-400').addClass('border-melco').addClass('text-melco');
            } else {
                $('#' + $(element).attr('id')).parent('.form-check-label').removeClass('text-melco').removeClass('font-weight-semibold').addClass('text-grey-400')
            }

        })
    }, 800);
    $(document).on('click', '.uniform-checker', function () {
        var id = $(this).attr('id');
        var chk_id = $('#' + id).children().children('.form-check-input-styled-primary').attr('id');
        if ($('#' + chk_id).prop("checked") == true) {
            $('#' + id).parent('.form-check-label').removeClass('text-grey-400').addClass('text-melco').addClass('font-weight-semibold')
            $('#' + id).removeClass('border-grey-400').addClass('border-melco').addClass('text-melco');
        } else {
            $('#' + id).parent('.form-check-label').removeClass('text-melco').removeClass('font-weight-semibold').addClass('text-grey-400')
            $('#' + id).addClass('border-grey-400').removeClass('border-melco').removeClass('text-melco');
        }
    });
    $('[data-popup=popover]').popover({
//        template: '<div class="popover border-primary"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body bg-melco"></div></div>'
    });
    // Image lightbox
    $('[data-popup="lightbox"]').fancybox({
        padding: 3,
        helpers: {
            overlay: {
                locked: false,
                closeClick: false
            }
        }
    });
    $(document).on('click', '.btn-cancel-order', function () {
        var url = $(this).data('url');
        var remark = $('#cancel_remark').val();
        var id = url.substring(url.lastIndexOf('/') + 1);
        if (form_valid('#frmCancelOrderRemark')) {
            $(this).attr('disabled', 'disabled');
            $(this).text('Canceling...');
            var postData = $("#frmCancelOrderRemark").serialize();
            $.post(url, postData, function (data) {
                $('.btn-cancel-order').removeAttr('disabled');
                $('.btn-cancel-order').text('Cancel');
                if ($.trim(data) == 'TRUE') {
                    $('#cancel_order').modal('toggle');
                    $('#canceled_sucessfully').modal('toggle');
                    setTimeout(function () {
                        window.location.href = SITE_URL + 'order/' + id;
                    }, 200);
                }
            });
        }
    });
    $(document).on('click', '.show_updated_quote', function (e) {
        $("#div-quote-details").empty();
        var order_id = $(this).data('id');

        $.ajax({
            type: 'GET',
            url: SITE_URL + "order/get-updated-quote-details/" + order_id,
            beforeSend: function () {
                $('#div-quote-search-details').removeClass('hide');
            }, complete: function () {
                $('#div-quote-search-details').addClass('hide');
            },
            success: function (data) {
                if ($.trim(data.msg) == 'TRUE') {
                    $(".quote_update_" + order_id).addClass('hide');
                    $("#div-quote-details").html(data.html);
                    if ($.trim(data.status) == '200') {
                        e.preventDefault();
                        e.stopPropagation();
                        $(document).find('#updated_quote_details').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                        return false;
                    }
                }
            }
        });
    });

    $(document).on('click', '.quote-image-thumbnail-carousel', function (e) {
        if (($("#updated_quote_details").data('bs.modal') || {})._isShown) {
            $('#updated_quote_details').modal('toggle');
        }
        $(".order-thumbnail-popup").empty();
        e.preventDefault();
        // alert();
        var url = SITE_URL + 'order/quote-image-carousel-ajax';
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

    $(document).on('click', '#restore_order', function () {
        window.location.href = $(this).data('url');
    });
    if (!$().fileinput) {
        console.warn('Warning - fileinput.min.js is not loaded.');
        return;
    }

//
// Define variables
//

// Modal template
    var modalTemplate = '<div class="modal-dialog modal-lg" role="document">\n' +
            '  <div class="modal-content">\n' +
            '    <div class="modal-header align-items-center">\n' +
            '      <h6 class="modal-title">{heading} <small><span class="kv-zoom-title"></span></small></h6>\n' +
            '      <div class="kv-zoom-actions btn-group">{toggleheader}{fullscreen}{borderless}{close}</div>\n' +
            '    </div>\n' +
            '    <div class="modal-body">\n' +
            '      <div class="floating-buttons btn-group"></div>\n' +
            '      <div class="kv-zoom-body file-zoom-content"></div>\n' + '{prev} {next}\n' +
            '    </div>\n' +
            '  </div>\n' +
            '</div>\n';
    // Buttons inside zoom modal
    var previewZoomButtonClasses = {
        toggleheader: 'btn btn-light btn-icon btn-header-toggle btn-sm',
        fullscreen: 'btn btn-light btn-icon btn-sm',
        borderless: 'btn btn-light btn-icon btn-sm',
        close: 'btn btn-light btn-icon btn-sm'
    };
    // Icons inside zoom modal classes
    var previewZoomButtonIcons = {
        prev: '<i class="icon-arrow-left32"></i>',
        next: '<i class="icon-arrow-right32"></i>',
        toggleheader: '<i class="icon-menu-open"></i>',
        fullscreen: '<i class="icon-screen-full"></i>',
        borderless: '<i class="icon-alignment-unalign"></i>',
        close: '<i class="icon-cross2 font-size-base"></i>'
    };
    var fileActionSettings = {
        removeIcon: '<i class="icon-bin"></i>',
        uploadClass: '',
        zoomIcon: '<i class="icon-zoomin3"></i>',
        zoomClass: '',
//        indicatorNew: '<i class="icon-file-plus text-success"></i>',
        indicatorSuccess: '<i class="icon-checkmark3 file-icon-large text-success"></i>',
        indicatorError: '<i class="icon-cross2 text-danger"></i>',
        indicatorLoading: '<i class="icon-spinner2 spinner text-muted"></i>',
    };

    var fileinput_option = '';
    var file_id = '#' + $(document).find('.file-input:last').attr('id');

    var allfiles = [];
    var removefiles = [];
    var previewFiles = [];
    var previewIdFiles = [];
    var allfilesnames = [];

    var total_allowed = 0;

    function set_fileinput() {
        file_id = '#' + $(document).find('.file-input:last').attr('id');
        var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
        total_allowed = (5 - parseInt(file_count) - $(document).find('#file_count').val());
        total_allowed = (total_allowed < 0) ? 0 : total_allowed;
        $(document).find("#file_input_uploaded_files_count").val(total_allowed);
        fileinput_option = {
            browseLabel: 'Upload Design',
            browseIcon: '<i class="icon-file-plus mr-2"></i>',
            showUpload: false,
            showRemove: true,
            showCancel: false,
            removeLabel: 'Remove',
            removeClass: 'btn btn-danger',
            removeIcon: '<i class="icon-cross2 font-size-base mr-2"></i>',
            validateInitialCount: true,
            maxFileCount: total_allowed,
            maxFileSize: 5000,
            previewFileType: 'any',
            dropZoneEnabled: false,
            layoutTemplates: {
                icon: '<i class="icon-file-check"></i>',
                modal: modalTemplate
            },
            removeFromPreviewOnError: true,
            allowedFileExtensions: ["10o", "ai", "amt42", "art", "art42", "cnd", "csd", "dat", "doc", "docx", "dsb", "dst", "dsz", "emb", "eps", "esl", "ess", "exp", "gif", "hus", "jef", "jpeg", "jpg", "ksm", "mjd", "ngs", "ofm", "pcd", "pcq", "pcs", "pdf", "pec", "pes", "png", "sas", "sew", "svg"],
            disabledPreviewExtensions: ["10o", "amt42", "art", "art42", "cnd", "csd", "dat", "dsb", "dst", "dsz", "emb", "esl", "ess", "exp", "hus", "jef", "ksm", "mjd", "ngs", "ofm", "pcd", "pcq", "pcs", "pec", "pes", "sas", "sew"],
            msgInvalidFileExtension: "Invalid extension for file '<b>{name}</b>'",
            msgFilesTooMany: "Number of files selected for upload <b>({n})</b> exceeds maximum allowed limit of <b>5</b>. Please retry your upload!",
            initialCaption: "Selecte images and embroidery file only",
            previewZoomButtonClasses: previewZoomButtonClasses,
            previewZoomButtonIcons: previewZoomButtonIcons,
            fileActionSettings: fileActionSettings,
            uploadUrl: SITE_URL + "place-order", // server upload action
            uploadAsync: true,
        }

    }

    function fileloaded(previewId, ufile) {
        var ucount = 0;
        allfiles.push(previewId);
        allfilesnames.push(ufile.name);
        $("#file_input_uploaded_files").val(allfiles);
        $("#file_input_uploaded_files_names").val(allfilesnames);
        var ht = $(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').children('.kv-file-content').first().html();
        $('.v_design_print_span').html(ht);
        $('.v_design_print_span').removeClass('hide');
        count = count + 1;
        vector_count = vector_count + 1;
        if (inArray('v_design', order_details) || inArray('v_design', vector_order_details)) {
            if (count > 0 || vector_count > 0) {
                $('.order-detail').removeClass('hide');
            } else {
                $('.order-detail').addClass('hide');
            }
        }
        if ($.inArray(ufile.name, previewFiles) !== -1) {
            var pfiles = $(document).find(".file-preview-thumbnails .kv-preview-thumb");
            $.each(pfiles, function (key, v) {
                if (previewId == v.id) {
                    $(document).find(this).addClass('removed-files').fadeOut();
                }
            });
            removefiles.push(previewId);
            $("#file_input_removed_files").val(removefiles);
            $('.file-input-div').append('<span class="help-block help-block-error file-input_error">' + ufile.name + ' is already upload.</span>');
        } else {
            previewFiles.push(ufile.name);
            previewIdFiles.push(previewId);
        }

        if (ucount == 0) {
            var key = $(document).find('.file-input:last').attr('data-key');
            $(document).find("#v_design_div_" + key + " .file-input .input-group").hide();
            var count = 0;
            count = parseInt(key) + 1;
            var html = '<div class="v_design_div" id="v_design_div_' + count + '">' +
                    '<input type="file" class="file-input" id="v_design_' + count + '" name="v_design[]" multiple="multiple" data-key="' + count + '" data-fouc groupid="v_design" >' +
                    '</div>';
            $(".file-input-div #v_design_div_" + key).after(html);
            file_id = '#v_design_' + count;
            set_fileinput_plugin(file_id);
            var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
            var tw = (5 - parseInt(file_count) - $(document).find('#file_count').val());
            tw = (tw < 0) ? 0 : tw;
            if (tw > 0) {

            } else {
                $("#v_design_div_" + count).addClass('hide');
            }
        }
        ucount = parseInt(ucount) + 1;
    }

    function fileimagesloaded(file_id) {
        $(document).find(".file-input_error").remove();
        /*var key = $(document).find('.file-input:last').attr('data-key');
         $(document).find("#v_design_div_" + key + " .file-input .input-group").hide();
         var count = 0;
         count = parseInt(key) + 1;
         var html = '<div class="v_design_div" id="v_design_div_' + count + '">' +
         '<input type="file" class="file-input required-file file_extension" id="v_design_' + count + '" name="v_design[]" multiple="multiple" data-key="' + count + '" data-fouc groupid="v_design" >' +
         '</div>';
         $(".file-input-div #v_design_div_" + key).after(html);
         file_id = '#v_design_' + count;
         set_fileinput_plugin(file_id);
         var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
         var tw = (5 - parseInt(file_count) - $(document).find('#file_count').val());
         tw = (tw < 0) ? 0 : tw;
         if (tw > 0) {
         
         } else {
         $("#v_design_div_" + count).addClass('hide');
         }*/
    }


    function filepreremove(id) {
        removefiles.push(id);
        $("#file_input_removed_files").val(removefiles);
        var files = $(document).find(".file-preview-thumbnails .kv-preview-thumb");
        $.each(files, function (key, v) {
            if (id == v.id) {
                $(document).find(this).addClass('removed-files').fadeOut();
            }
        });

        var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
        if (file_count < 5) {
            var key = $(document).find('.file-input:last').attr('data-key');
            file_id = '#' + $(document).find('.file-input:last').attr('id');
            var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
            total_allowed = (5 - parseInt(file_count) - $(document).find('#file_count').val());
            total_allowed = (total_allowed < 0) ? 0 : total_allowed;
            $(file_id).fileinput('destroy').fileinput(fileinput_option);
            set_fileinput();
            $(file_id).fileinput('refresh', fileinput_option);
            $("#v_design_div_" + key).removeClass('hide');
            //set_fileinput_plugin(file_id);    

        }

        var index = previewIdFiles.indexOf(id);
        previewIdFiles.splice(index, 1);
        previewFiles.splice(index, 1);

        var ht = $(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').children('.kv-file-content').first().html();
        $('.v_design_print_span').html('');
        if (ht != undefined) {
            $('.v_design_print_span').html(ht);
        } else {
            $('.v_design_print_span').addClass('hide');
        }
        count = count - 1;
        vector_count = vector_count - 1;
        if (inArray('v_design', order_details) || inArray('v_design', vector_order_details)) {
            if (count > 0 || vector_count > 0) {
                $('.order-detail').removeClass('hide');
            } else {
                $('.order-detail').addClass('hide');
            }
        }

    }

    function set_fileinput_plugin(file_id) {
        set_fileinput();
        //if (total_allowed > 0) {
        $(document).find(file_id).fileinput(fileinput_option).on('filepreremove', function (event, id, index) {
            filepreremove(id);
            return false;
        }).on('fileloaded', function (event, file, previewId, fileId, index, reader) {
            fileloaded(previewId, file);
        }).on('fileimagesloaded', function (event, previewId) {
            fileimagesloaded(file_id);
        });
        //}
    }

    set_fileinput_plugin(file_id);

    $(document).on('click', '.file-drop-zone', function (e) {
        e.preventDefault();
        $(".file-input").trigger('click');
    });
    //kv-file-remove
    $(document).on('click', '.kv-file-remove', function (e) {
        e.stopPropagation();
        return false;
    });

//Dropzone Configuration
    // File limitations
    if ($('#dropzone_file_limits').length) {
//        Dropzone.autoDiscover = false;
//        var myDropZone = new Dropzone('#dropzone_file_limits', {
////    $("div#dropzone_file_limits").dropzone({
//            autoProcessQueue: false,
//            url: SITE_URL + "place-order",
//            method: "post",
//            uploadMultiple: true,
//            addRemoveLinks: true, //to remove
//            maxFiles: 5,
//            paramName: "file", // The name that will be used to transfer the file
//            dictDefaultMessage: '<div class="drag-text">Drag and drop file here</div> <div class="or-text">OR</div> <div class="choose-text"><img src="../front/images/active-file-upload.png" />CHOOSE FILE</div> ',
//            maxFilesize: 0.5, // MB
//            acceptedFiles: "image/*,.zip,.rar",
//            dictMaxFilesExceeded: "You can not upload any more files.",
//            parallelUploads: 5,
//            init: function () {
//                $('#placeOrderFrm').on('submit', function (e) {
//                    e.preventDefault();
//                    e.stopPropagation();
//                    myDropZone.processQueue();
//                });
//                this.on("addedfile", function (event) {
//                    while (this.files.length > this.options.maxFiles) {
//                        this.removeFile(this.files[0]);
//                    }
//                });
//                this.on("errormultiple", function (files, errorMessage) {
//                });
//            }
//        });
    }

// $('.order-title').simpleScrollFollow({
//     min_width: 992,
//     setEnabled: true,
//     limit_elem: '.page-content',
//     upper_side: '.header-bg','.submenu-bg',
//     lower_side: ''
// });

// $( ".chat-box" ).click(function( event ) {
//     event.preventDefault();
//     $(".chat-support").animate({ scrollTop: $($(this).attr("href")).offset().top }, 500);
// });



    $("a").on('click', function (event) {
        if (this.hash !== "") {
// Prevent default anchor click behavior
            event.preventDefault();
            // Store hash
            var hash = this.hash;
            // Using jQuery's animate() method to add smooth page scroll
            // The optional number (800) specifies the number of milliseconds it takes to scroll to the specified area
            $('html, body').animate({
                scrollTop: $(hash).offset().top
            }, 800, function () {

// Add hash (#) to URL when done scrolling (default click behavior)
                window.location.hash = hash;
            });
        } // End if
    });
});

function changePrice() {
    var application = $("input[name='v_application']:checked").val();
    var turnaround = $("input[name='v_turnaround']:checked").val();
    var design_type = $("input[name='e_design_type']:checked").val();
    var customer_level = $("#customer_level_id").val();
    if (application !== undefined && turnaround !== undefined && design_type !== undefined && customer_level != '') {
        var priceObj = priceSettings.filter(function (val) {
            return val.i_application_id == application && val.e_design_type == design_type;
        });
        if (customer_level == '') {
            customer_level = BEGINNER_LEVEL_ID;
        }
        if (priceObj[0] !== undefined) {
            if (priceObj[0]['v_price'][customer_level][turnaround] !== undefined) {
                var price = priceObj[0]['v_price'][customer_level][turnaround];
                price = parseFloat(price);
                $('#estimated_price').text('$' + price.toFixed(2).replace('.00', '') + ' USD');
                $('#estimate_text').val(price.toFixed(2).replace('.00', ''));
                $('#placeOrderFrm #promo_code').removeClass('hide');
                $('#placeOrderFrm #promo_code').val('');
                $('#placeOrderFrm #promo_code').removeClass('disabled');
                $('#placeOrderFrm #promocode_apply').removeClass('hide');
                $('#placeOrderFrm #promocode_remove').addClass('hide');
                $('#placeOrderFrm #promocode_desc').html('');
                $('#placeOrderFrm #discount_amount').text('');
                $('#placeOrderFrm .discount-amount-div').addClass('hide');
                $('.promo-code-applied').addClass('hide');
                $('.promo-code-exist').addClass('hide');
                $('#non-mandatory').removeClass('disabled');
            }
        }
    } else {
        $('#estimated_price').text('$0.00');
        $('#non-mandatory').addClass('disabled');
    }
}
function changeVectorPrice() {
    var application = $("input[name='v_application']:checked").val();
    var turnaround = $("input[name='v_turnaround']:checked").val();
    var customer_level = $("#customer_level_id").val();
    if (application != undefined && turnaround != undefined && customer_level != '') {
        var priceObj = priceSettings.filter(function (val) {
            return val.i_application_id == application;
        });
        if (priceObj[0] !== undefined) {
            if (priceObj[0]['v_price'][customer_level][turnaround] !== undefined) {
                var price = priceObj[0]['v_price'][customer_level][turnaround];
                price = parseFloat(price);
                $('#estimated_price').text('$' + price.toFixed(2).replace('.00', '') + ' USD');
                $('#estimate_text').val(price.toFixed(2).replace('.00', ''));
                $('#promo_code').removeClass('hide');
                $('#promo_code').val('');
                $('#promo_code').removeClass('disabled');
                $('#promocode_apply').removeClass('hide');
                $('#promocode_remove').addClass('hide');
                $('#promocode_desc').html('');
                $('#discount_amount').text('');
                $('.discount-amount-div').addClass('hide');
                $('.promo-code-applied').addClass('hide');
                $('.promo-code-exist').addClass('hide');
                $('#non-v-mandatory').removeClass('disabled');
            }
        }
    } else {
        $('#estimated_price').text('$0.00');
        $('#non-v-mandatory').addClass('disabled');
    }
}

var notificationLatestId = '';
function horizontaltab(evt, cityName) {

    var i, x, tablinks;
    x = document.getElementsByClassName("tab-container");
    for (i = 0; i < x.length; i++) {
        x[i].style.display = "none";
    }

    tablinks = document.getElementsByClassName("tablink");
    for (i = 0; i < x.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" activetab", "");
    }

    document.getElementById(cityName).style.display = "block";
    evt.currentTarget.className += " activetab";
}

function nl2br(str, is_xhtml) {
    var breakTag = (is_xhtml || typeof is_xhtml === 'undefined') ? '<br />' : '<br>';
    return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1' + breakTag + '$2');
}
function inArray(needle, haystack) {
    var length = haystack.length;
    for (var i = 0; i < length; i++) {
        if (haystack[i] == needle)
            return true;
    }
    return false;
}

$(document).on('click', '.display_designs', function (e) {
    e.preventDefault();
    var id = $(this).attr('id');
    var v_order_id = $(this).data('id');
    $.ajax({
        type: "GET",
        url: SITE_URL + 'order/get-files-details/' + v_order_id,
        success: function (data) {
            var data = $.parseJSON(data);
            if (data.error == true) {
                $.jGrowl('Something went wrong. Try again.', {
                    header: 'Error!',
                    theme: 'bg-danger'
                });
            } else if (data.success) {
                var res = data.result;
                $('.modal_order_id').text(res.v_order_id);
                if (res.reopen_order == false)
                    $('.modal-btn-reopen').addClass('hide');
                else
                    $('.modal-btn-reopen').removeClass('hide');
                $('#reopen_order_modal').attr('data-id', res.order_id);
                if (res.pay_order == false) {
                    $('.modal-price').addClass('hide');
                    $('.modal-btn-pay').addClass('hide');
                } else {
                    $('.modal-price').removeClass('hide');
                    $('.modal-btn-pay').removeClass('hide');
                    $('.modal-pay-amount').text('$' + res.payableAmount);
                    var url = SITE_URL + 'order/payment-method/' + res.order_id;
                    $('#pay_now_modal').attr('href', url);
                }
                if (res.comment != '')
                    $('.comment-div').removeClass('hide');
                else
                    $('.comment-div').addClass('hide');
                if (res.status_id == 6 || res.status_id == 7) {
                    var html = '';
                    var num = 1;
                    $('.modal_designer_file_div').addClass('hide');
                    $('.modal_sample_file').text('');
                    $('.modal_designer_file_menu').text('');
                    if (res.files.length > 1) {
                        $('.modal_sample_file').addClass('two-img');
                    }
                    $.each(res.files, function (i, val) {
                        if (i == 0)
                            $('.modal_sample_file_download').attr('href', val.sample_download_url);
                        html += '<div class="image">' +
                                '<img class="" src="' + val.sample_generate_url + '">' +
                                '</div>';
                    });
                    $('.modal_sample_file').append(html);
                    if (res.status_id == 7) {
                        var dhtml = '';
                        $.each(res.files, function (j, val) {
                            $('.modal_designer_file_div').removeClass('hide');
                            if (typeof val.designer_generate_url != 'undefined')
                                dhtml += '<a class="dropdown-item" href="' + val.designer_download_url + '">' + (num++) + '.' + val.designer_filename + '</a>';
                        });
                        $('.modal_designer_file_menu').append(dhtml);
                    }
                }
                setTimeout(function () {
                    $(document).find('#modal_designs').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                }, 100);
            }
        }
    });
})
$(document).on('click', '.order-edit-btn', function () {
    window.location.href = $(this).data('url');
});
$(document).on('click', '#remove-card', function (e) {
    e.preventDefault();
    $(document).find('.remove-card').attr('action', $(this).data('url'));
});

$(document).on('click', '#vectorPlaceOrderFrm input[name="v_color"], #editVectorOrderFrm input[name="v_color"]', function (e) {
    var color = $('input[name="v_color"]:checked').val();
    if (color != 'Other') {
        $('#other-color-change').addClass('hide');
        $('#v_other_color').removeClass('required');
    } else {
        $('#other-color-change').removeClass('hide');
        $('#v_other_color').addClass('required');
    }

});

$(document).mouseup(function (e)
{
    var container = $("#notificationPopup");

    // if the target of the click isn't the container nor a descendant of the container
    if (!container.is(e.target) && container.has(e.target).length === 0)
    {
        container.hide();
    }
});

function ChangeUrl(page, url) {
    if (typeof (history.pushState) != "undefined") {
        var obj = {Page: page, Url: url};
        history.pushState(obj, obj.Page, obj.Url);
    } else {
        alert("Browser does not support HTML5.");
    }
}

function updateQueryStringParameter(uri, gkey, value) {
    var key = gkey.toLowerCase().replace(/ /g, "_");
//    var value = gvalue.replace(/ /g, "_");
    var re = new RegExp("([?&])" + key + "=.*?(&|$)", "i");
    var separator = uri.indexOf('?') !== -1 ? "&" : "?";
    if (uri.match(re)) {
        return uri.replace(re, '$1' + key + "=" + value + '$2');
    } else {
        return uri + separator + key + "=" + value;
    }
}

function ChangePageUrl() {
    var url = "";
    var pathArray = document.URL.split('/');
    if (typeof pathArray[5] !== 'undefined') {
        var page = pathArray[5].split('?')[0];
        var querystring = pathArray[5].split('?')[1];
        if (page == 1) {
            url = window.location.protocol + "//" + window.location.host + "/" + pathArray[3] + "/" + pathArray[4] + "?" + querystring;
        } else {
            url = window.location.href;
        }
    } else {
        url = window.location.href;
    }
    return url;
}