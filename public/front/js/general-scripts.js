// fornt page hero slider
$(window).load(function () {
    $('.embroidery-art-gallery .gallery-blocks-section .gallery-block img').each(function () {
        var srcUrl = $(this).attr('data-src');
        $(this).attr('src', srcUrl);
    });
});


$(document).ready(function ($) {
    // pricing-page sticky boxs on on scroll down
    var didScroll;
    var lastScrollTop = 0;
    var delta = 0;
    var navbarHeight = $('.pricing-page .sticky-boxs').outerHeight();

    $(window).scroll(function (event) {
        didScroll = true;
    });

    setInterval(function () {
        if (didScroll) {
            hasScrolled();
            didScroll = false;
        }
    }, 0);

    function hasScrolled() {
        var st = $(this).scrollTop();

        // Make sure they scroll more than delta
        if (Math.abs(lastScrollTop - st) <= delta)
            return;

        // If they scrolled down and are past the navbar, add class .nav-up.
        // This is necessary so you never see what is "behind" the navbar.
        if (st > lastScrollTop && st > navbarHeight) {
            // Scroll Down
            $('.pricing-page .sticky-boxs').removeClass('category-down').addClass('category-up');
        } else {
            // Scroll Up
            if (st + $(window).height() < $(document).height()) {
                $('.pricing-page .sticky-boxs').removeClass('category-up').addClass('category-down');
            }
        }
        lastScrollTop = st;
    }

    $(".titleOnClick").click(function () {
        $('.titleOnDrop').slideToggle(function () {
            $('.titleOnDrop').toggleClass('active');
        });
        $('.titleOnClick').toggleClass('active');
    });


    $("#notificationlink,.notification-box #notificationlink").click(function () {
        $('#notificationPopup').slideToggle(function () {
            $('#notificationPopup').toggleClass('active');
        });
        $('#notificationlink,.notification-box #notificationlink').toggleClass('active');
    });

    // Out side click by hide
    $(document).mouseup(function (e) {
        // Notification popup Out side click by hide
        if (!$(event.target).closest("#notificationlink,.notification-box #notificationlink").length) {
            $('#notificationlink,.notification-box #notificationlink').removeClass('active');
            $("#notificationPopup").removeClass("active");
        }

        // Navbar Out side click by hide
        if (!$(event.target).closest(".toggle-menu").length) {
            $(".toggle-menu").removeClass("open");
            $(".main-navigation").removeClass("open");
        }
    });

    $(document).on('click', '.order_notification', function () {
        var perPage = '{{ REC_PER_PAGE_MY_ORDERS }}';
        var orderPage = $("#order_page").val();
        if (orderPage != undefined && orderPage == 1) {
            var hash = $("#notification_order_id").val();
            if (hash != '') {
                $(document).find("#" + hash).removeClass('border border-danger');
            }
            hash = $(this).attr('data-id');
            $.ajax({
                type: 'POST',
                url: SITE_URL + 'order/search-order',
                data: {notification_order_id: hash},
                success: function (data) {
                    if (data.html != '') {
                        $("#page").val(data.page);
                        var records = $("#records").val();
                        var showFrom = ((data.page - 1) * perPage) + 1;
                        var showTo = (parseInt(showFrom - 1) + parseInt(perPage));
                        if (showTo > records) {
                            showTo = perPage - (showTo - (records - 1));
                            showTo = parseInt(showFrom) + showTo;
                        }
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
                        $("#myorders-list").html(data.html);
                        $('.pagination_info').html('<span class="page-start">' + (showFrom) + '</span> to <span page-end>' + (showTo) + '</span> of <span class="page-total">' + data.recordsTotal + '</span>');
                        //$("#"+hash).html(data.html);
                        if (hash != '' && $('#' + hash).offset() != undefined) {
                            $(document).find('#' + hash).addClass('border border-danger');
                            $('html, body').animate({
                                scrollTop: $('#' + hash).offset().top - 100}, 800
                                    );
                        }
                    } else {
                        return false;
                    }
                }
            });
        } else {
            var order_id = $(this).attr('data-id');
            $.ajax({
                type: 'POST',
                url: SITE_URL + 'notification-session',
                data: {order_id: order_id},
                success: function (data) {
                    if (data == 'TRUE') {
                        window.location.href = SITE_URL + 'orders';
                    } else {
                        return false;
                    }

                }
            });

        }
        return false;
    });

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
    new WOW().init();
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
    $('.hero-section').slick({
        speed: 500,
        fade: true,
        cssEase: 'linear',
        slidesToShow: 1,
        slidesToScroll: 1,
        // autoplay: false,
        // nextArrow: '<a class="slick-next"></a>',
        // prevArrow: '<a class="slick-prev"></a>',
    });

    $('.gallery-blocks-section.owl-carousel').owlCarousel({
        loop: false,
        margin: 30,
        nav: true,
        stagePadding: 250,
        // center: true,
        items: 3,
        responsive: {
            0: {
                stagePadding: 30,
                margin: 10,
                items: 2
            },
            568: {
                stagePadding: 30,
                margin: 10
            },
            769: {
                stagePadding: 50,
                margin: 30,
                items: 3
            },
            1025: {
                stagePadding: 150
            }
        },
        navText: [
            '<span class="slick-prev"><svg xmlns="http://www.w3.org/2000/svg" width="6.48" height="10.605" viewBox="0 0 6.48 10.605"><path id="Path_260" data-name="Path 260" d="M12.346,10.938,8.222,6.814,9.4,5.636l5.3,5.3-5.3,5.3L8.222,15.062Z" transform="translate(-8.222 -5.636)"/></svg></span>',
            '<span class="slick-next"><svg xmlns="http://www.w3.org/2000/svg" width="6.48" height="10.605" viewBox="0 0 6.48 10.605"><path id="Path_260" data-name="Path 260" d="M12.346,10.938,8.222,6.814,9.4,5.636l5.3,5.3-5.3,5.3L8.222,15.062Z" transform="translate(-8.222 -5.636)"/></svg></span>'
        ],
        nextArrow: '',
        prevArrow: '',
    });


    $('.main-bg').css('padding-top', headrhgt)

    // $('.front-banner').css('padding-top', headrhgt + 25)

    // front testimonial slider
    $('.testimonials').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        nextArrow: '<a class="slick-next"></a>',
        prevArrow: '<a class="slick-prev"></a>',
        responsive: [
            {
                breakpoint: 980,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 641,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });

    $(".forgot-pass-link").click(function () {
        $(".login-form-box").css("display", "none");
        $(".forgott-pass-form").css("display", "block");
    });
    $(".back-to-login").click(function () {
        $(".forgott-pass-form").css("display", "none");
        $(".login-form-box").css("display", "block");
    });

    $('#editOrderFrm #v_applique').change(function () {
        if ($(this).val() == 'Yes') {
            $('#editOrderFrm #v_applique_value').closest('.selectbox-group').removeClass('hide');
            $('#editOrderFrm #v_applique_value').addClass('required');
        } else {
            $('#editOrderFrm #v_applique_value').closest('.selectbox-group').addClass('hide');
            $('#editOrderFrm #v_applique_value').removeClass('required');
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
    $('#placeOrderFrm').submit(function () {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        if (form_valid('#placeOrderFrm')) {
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
    $('#vectorPlaceOrderFrm').submit(function () {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        if (form_valid('#vectorPlaceOrderFrm')) {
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
    $('#editOrderFrm').submit(function () {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        if (form_valid('#editOrderFrm')) {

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
    $('#editVectorOrderFrm').submit(function () {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        if (form_valid('#editVectorOrderFrm')) {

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
        console.log('here');
        return false;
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
    $('#contactFrm').submit(function () {
        var form = $(this);
        form.find(".form-row").removeClass('has-error');
        if (form_valid('#contactFrm')) {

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
    $('#place_order_application, #place_order_turnaround, #place_order_design_type').change(function () {
        changePrice();
    });
    $('#vector_place_order_application, #vector_place_order_turnaround').change(function () {
        changeVectorPrice();
    });
    $('#placeOrderFrm #promocode_apply').click(function () {

        var promocode = $('#promo_code').val();
        var application = $('#place_order_application').val();
        var turnaround = $('#place_order_turnaround').val();
        var design_type = $('#place_order_design_type').val();
        if (promocode == '') {
            $('#promo_code').focus();
        } else if (design_type == '') {
            $('.e_design_type_error').removeClass('hide').text('Please select design type.');
            $('#place_order_design_type').blur().focus();
        } else if (turnaround == '') {
            $('.e_turnaround_error').removeClass('hide').text('Please select turnaround.');
            $('#place_order_turnaround').blur().focus();
        } else if (application == '') {
            $('.e_application_error').removeClass('hide').text('Please select application.');
            $('#place_order_application').blur().focus();
        } else {

            $('#placeOrderFrm #promocode_apply').attr('disabled');
            $('#placeOrderFrm #promocode_apply').text('Validating...');
            $.ajax({
                url: SITE_URL + 'validate-promocode',
                type: "POST",
                data: {promocode: promocode, application: application, turnaround: turnaround, design_type: design_type},
                success: function (data) {
                    if (data.status == 'FALSE') {
                        $('<p style="width: 280px;">' + data.message + '</p>').appendTo('body').modal();
                    } else if (data.status == 'TRUE') {
                        $('#placeOrderFrm #promo_code').addClass('hide');
                        $('#placeOrderFrm #promo_code_id').val(data.id);
                        $('#placeOrderFrm #promocode_apply').addClass('hide');
                        $('#placeOrderFrm #promocode_remove').removeClass('hide');
                        $('#placeOrderFrm #promocode_desc').html('<p style="color: green;">' + data.message + '</p>');
                        $('#placeOrderFrm #discount_amount').text('$' + data.discount + ' USD');
                        $('#placeOrderFrm .discount-amount-div').removeClass('hide');
                    } else {
                        $('<p style="width: 280px;"> Invalid promocode !!</p>').appendTo('body').modal();
                    }

                    $('#placeOrderFrm #promocode_apply').removeAttr('disabled');
                    $('#placeOrderFrm #promocode_apply').text('Apply');
                }
            });
        }

    });
    $('#placeOrderFrm #promocode_remove').click(function () {
        $('#placeOrderFrm #promo_code').val('');
        $('#placeOrderFrm #promo_code').removeClass('hide');
        $('#placeOrderFrm #promo_code_id').val('');
        $('#placeOrderFrm #promocode_apply').removeClass('hide');
        $('#placeOrderFrm #promocode_remove').addClass('hide');
        $('#placeOrderFrm #promocode_desc').html('');
        $('#placeOrderFrm #discount_amount').text('');
        $('#placeOrderFrm .discount-amount-div').addClass('hide');
    });
    $('#vectorPlaceOrderFrm #promocode_apply').click(function () {

        var promocode = $('#promo_code').val();
        var application = $('#vector_place_order_application').val();
        var turnaround = $('#vector_place_order_turnaround').val();
        if (promocode == '') {
            $('#promo_code').focus();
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
                data: {promocode: promocode, application: application, turnaround: turnaround, page: 'Vector'},
                success: function (data) {
                    if (data.status == 'FALSE') {
                        $('<p style="width: 280px;">' + data.message + '</p>').appendTo('body').modal();
                    } else if (data.status == 'TRUE') {
                        $('#vectorPlaceOrderFrm #promo_code').addClass('hide');
                        $('#vectorPlaceOrderFrm #promo_code_id').val(data.id);
                        $('#vectorPlaceOrderFrm #promocode_apply').addClass('hide');
                        $('#vectorPlaceOrderFrm #promocode_remove').removeClass('hide');
                        $('#vectorPlaceOrderFrm #promocode_desc').html('<p style="color: green;">' + data.message + '</p>');
                        $('#vectorPlaceOrderFrm #discount_amount').text('$' + data.discount + ' USD');
                        $('#vectorPlaceOrderFrm .discount-amount-div').removeClass('hide');
                    } else {
                        $('<p style="width: 280px;"> Invalid promocode !!</p>').appendTo('body').modal();
                    }

                    $('#vectorPlaceOrderFrm #promocode_apply').removeAttr('disabled');
                    $('#vectorPlaceOrderFrm #promocode_apply').text('Apply');
                }
            });
        }

    });
    $('#vectorPlaceOrderFrm #promocode_remove').click(function () {
        $('#vectorPlaceOrderFrm #promo_code').val('');
        $('#vectorPlaceOrderFrm #promo_code').removeClass('hide');
        $('#vectorPlaceOrderFrm #promo_code_id').val('');
        $('#vectorPlaceOrderFrm #promocode_apply').removeClass('hide');
        $('#vectorPlaceOrderFrm #promocode_remove').addClass('hide');
        $('#vectorPlaceOrderFrm #promocode_desc').html('');
        $('#vectorPlaceOrderFrm #discount_amount').text('');
        $('#vectorPlaceOrderFrm .discount-amount-div').addClass('hide');
    });

    $('header .toggle-menu').click(function (e) {
        // alert('dsffsd');
        $(this).next().toggleClass('open');
        $(this).toggleClass('open');
        e.preventDefault();
    });

    $(".mobile-nav .dropdown-toggle").click(function (e) {
        $(this).toggleClass('active');
        $(".mobile-nav .dropdown-menu").slideToggle();
        $('.mobile-nav .dropdown-menu').toggleClass('menu-active');
        e.preventDefault();
    });

    /* Leadinng Page */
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
    
    $('.main-Slide-section').slick({
        dots: false,
        speed: 500,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 4000,
        slidesToShow: 1,
        prevArrow: '<div class="slick-nav prev-arrow"><div class="arrow"><i></i><svg><use xlink:href="#circle"></svg></div></div>',
        nextArrow: '<div class="slick-nav next-arrow"><div class="arrow"><i></i><svg><use xlink:href="#circle"></svg></div></div>',
        arrows: true
    });
    
    $('.customer-section .customer-list').slick({
        dots: false,
        speed: 500,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 4000,
        slidesToShow: 1,
        prevArrow: '<div class="slick-nav prev-arrow"><div class="arrow"><i></i><svg><use xlink:href="#circle"></svg></div></div>',
        nextArrow: '<div class="slick-nav next-arrow"><div class="arrow"><i></i><svg><use xlink:href="#circle"></svg></div></div>',
        arrows: true
    });
    
        /* Our work */
    $(".work-filter-btn").click(function () {
        var value = $(this).attr('data-filter');
        if (value === "all") {
            $('.work-filter').show('1000');
        } else {
            $('.work-filter').hide('1000');
            //                $(".work-filter").not('.' + value).hide('3000');
            setTimeout(function () {
                $('.work-filter').filter('.' + value).show('3000');
            }, 400);
        }
        if ($(".work-filter-btn").removeClass("active")) {
            $(this).removeClass("active");
        }
        $(this).addClass("active");
    });
    
});


function changePrice() {
    var application = $('#place_order_application').val();
    var turnaround = $('#place_order_turnaround').val();
    var design_type = $('#place_order_design_type').val();
    if (application != '' && turnaround != '' && design_type != '') {
        var priceObj = priceSettings.filter(function (val) {
            return val.i_application_id == application && val.e_design_type == design_type;
        });
        if (priceObj[0] !== undefined) {
            if (priceObj[0]['v_price'][turnaround] !== undefined) {
                var price = priceObj[0]['v_price'][turnaround];
                price = parseFloat(price);
                $('#estimated_price').text('$' + price.toFixed(2).replace('.00', '') + ' USD');
                $('#placeOrderFrm #promo_code').removeClass('hide');
                $('#placeOrderFrm #promo_code_id').val('');
                $('#placeOrderFrm #promocode_apply').removeClass('hide');
                $('#placeOrderFrm #promocode_remove').addClass('hide');
                $('#placeOrderFrm #promocode_desc').html('');
                $('#placeOrderFrm #discount_amount').text('');
                $('#placeOrderFrm .discount-amount-div').addClass('hide');
            }
        }

    } else {
        $('#estimated_price').val('- -');
    }
}

function changeVectorPrice() {
    var application = $('#vector_place_order_application').val();
    var turnaround = $('#vector_place_order_turnaround').val();
    if (application != '' && turnaround != '') {
        var priceObj = priceSettings.filter(function (val) {
            return val.i_application_id == application;
        });
        if (priceObj[0] !== undefined) {
            if (priceObj[0]['v_price'][turnaround] !== undefined) {
                var price = priceObj[0]['v_price'][turnaround];
                price = parseFloat(price);
                $('#estimated_price').text('$' + price.toFixed(2).replace('.00', '') + ' USD');
            }
        }

    } else {
        $('#estimated_price').val('- -');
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
    if (typeof evt.currentTarget != 'undefined')
        evt.currentTarget.className += " activetab";
}

function nl2br(str, is_xhtml) {
    var breakTag = (is_xhtml || typeof is_xhtml === 'undefined') ? '<br />' : '<br>';
    return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1' + breakTag + '$2');
}

$(document).on('click', '.vectorart', function (event) {
    event.preventDefault()
    window.location.href = SITE_URL + 'pricing/vector';
});
$(document).on('click', '.embroidery', function (event) {
    event.preventDefault()
    $(document).find('.non-vector').removeClass('hide');
    window.location.href = SITE_URL + 'pricing';
});
