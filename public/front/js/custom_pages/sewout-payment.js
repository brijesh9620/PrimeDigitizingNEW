$(document).on('click', '.pay-now', function (e) {
    e.preventDefault();
    e.stopPropagation();
    var url = $(this).attr('href');
    if ($(this).hasClass("pay-sewout")) {
        var url = $(this).attr('data-href');
    }
    var monthly_payment_allow = $(document).find("#monthly_payment_allow").val();
    var monthly_payment_default_card = $(document).find("#monthly_payment_default_card").val();
    var manual_payment_allow = $(document).find("#manual_payment_allow").val();
    var sewout_payment_later = $(document).find('#sewout_payment_later').val();
    var sewout_option = $(document).find('input[name="sewout_option"]:checked').attr('data-id');
    var sewout_price = $(document).find('input[name="sewout_option"]:checked').val();
    if (sewout_option != undefined) {
        $(this).unbind("click");
        $(document).find('.allow-loader-place-order-sewout').removeClass('hide');
        $(document).find('#sewout_price_id').val(sewout_option);
        if (sewout_payment_later == '1') {
            $(document).find('.sewout_paid').val(1);
            if ($('#placeOrderFrm').length > 0) {
                $(document).find("#placeOrderFrm").submit();
            }
        } else {
            if (sewout_price > 0) {
                $.ajax({
                    type: "POST",
                    url: url,
                    success: function (data) {
                        if (data.error == true) {
                            $.jGrowl('Something went wrong. Try again.', {
                                header: 'Error!',
                                theme: 'bg-danger'
                            });
                        } else if (data.success) {
                            if (monthly_payment_allow == '1' && monthly_payment_default_card == '1' && manual_payment_allow == '0') {
                                $(document).find('.sewout_paid').val(1);
                                if ($('#placeOrderFrm').length > 0) {
                                    $(document).find("#placeOrderFrm").submit();
                                }
                            } else if (monthly_payment_allow == '1' && monthly_payment_default_card == '0' && manual_payment_allow == '0') {
                                e.preventDefault();
                                e.stopPropagation();
                                $('#sewout_order').after(data.html);
                                setTimeout(function () {
                                    $(document).find('#monthly_payment_modal').modal({
                                        backdrop: 'static',
                                        keyboard: false
                                    });
                                }, 100);
                            } else if (monthly_payment_allow == '1' && monthly_payment_default_card == '0' && manual_payment_allow == '1') {
                                $(document).find('.sewout_paid').val(1);
                                if ($('#placeOrderFrm').length > 0) {
                                    $(document).find("#placeOrderFrm").submit();
                                }

                            } else {
                                $('#sewout_order').modal('toggle');
                                $('#sewout_order').after(data.html);
                                setTimeout(function () {
                                    $(document).find('#payment_sewout_modal').modal({
                                        backdrop: 'static',
                                        keyboard: false
                                    });
                                }, 100);
                            }
                            $("#payment_url").val(url);
                        }
                    }
                });
            } else {
                $(document).find('.sewout_paid').val(1);
                if ($('#placeOrderFrm').length > 0) {
                    $(document).find("#placeOrderFrm").submit();
                }
            }
        }
    } else {
        $.jGrowl('Please select any sampling Option', {
            header: 'Error!',
            theme: 'bg-danger'
        });
    }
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
$(document).on("click", ".back_button", function (e) {
    e.preventDefault();
    var url = $("#payment_url").val();
    $.ajax({
        type: "POST",
        url: url,
        success: function (data) {
            if (data.error == true) {
                $.jGrowl('Something went wrong. Try again.', {
                    header: 'Error!',
                    theme: 'bg-danger'
                });
            } else if (data.success) {

                if (($("#stripe_payment_modal").data('bs.modal') || {})._isShown) {
                    $('#stripe_payment_modal').modal('toggle');
                }

                if (($("#stripe_card_payment_modal").data('bs.modal') || {})._isShown) {
                    $('#stripe_card_payment_modal').modal('toggle');
                }
                if (($("#default_card_modal").data('bs.modal') || {})._isShown) {
                    $('#default_card_modal').modal('toggle');
                    $('.payment_modals').html(data.html);
                    setTimeout(function () {
                        $(document).find('#monthly_payment_modal').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                    }, 100);
                } else {
                    //$('#sewout_order').modal('toggle');
                    $('#sewout_order').after(data.html);
                    setTimeout(function () {
                        $(document).find('#payment_sewout_modal').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                    }, 100);
                }
                $("#payment_url").val(url);
            }
        }
    });
});

var clientSecret = '';
var customer = '';
var card = '';
var cardCvcExistingElement = '';
$(document).on('click', '.payment_method', function () {
    var url = $(this).data('url');

    if (this.id == 'stripe') {
        var response = fetch(url).then(function (response) {
            return response.json();
        }).then(function (responseJson) {
            clientSecret = responseJson.client_secret;
            card = responseJson.card;
            if (responseJson.card != undefined) {
                $(document).find('#pm_id').val(card.id);
                $(document).find('#name_on_card').val(card.name);
                $(document).find('#existing-card-number-element').val('xxxx-xxxx-xxxx-' + card.last4);
                $(document).find('#existing-card-expiry-element').val(card.exp_month + '/' + card.exp_year);
                $(document).find('#existing-card-postal-code-element').val(card.postal_code);
                //var stripe = Stripe(secretKey);
                var elements = stripe.elements();

                var style = {
                    hidePostalCode: false,
                    base: {
                        iconColor: '#666EE8',
                        color: '#31325F',
                        lineHeight: '40px',
                        fontWeight: 300,
                        fontFamily: 'Helvetica Neue',
                        fontSize: '15px',
                        '::placeholder': {
                            color: '#CFD7E0',
                        },
                    },
                };
                cardCvcExistingElement = elements.create('cardCvc', {
                    style: style
                });
                cardCvcExistingElement.mount('#existing-card-cvc-element');
                setTimeout(function () {
                    $(document).find('#stripe_card_payment_modal').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                }, 200);
                if (($("#payment_sewout_modal").data('bs.modal') || {})._isShown) {
                    $('#payment_sewout_modal').modal('toggle');
                }
            } else {
                setTimeout(function () {
                    $(document).find('#stripe_payment_modal').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                }, 200);
                if (($("#payment_sewout_modal").data('bs.modal') || {})._isShown) {
                    $('#payment_sewout_modal').modal('toggle');
                }
            }
        });
    } else {
        window.location.href = $(this).data('value');
    }
});

$(document).on('hidden.bs.modal', '#payment_sewout_modal, #stripe_payment_modal', function () {
    $(this).remove();
    //$(document).find('#stripe_payment_modal').nextAll('script').slice(0, 2).remove();
    //$(document).find('#stripe_payment_modal').remove();
})

$('.payment-method-modal').on('show.bs.modal', function (event, modal) {
    $('.payment-method .radio-input input').prop('checked', false);
});
$(document).on('change keypress', '#new_name_on_card', function (e) {
    $(document).find('#new_name_on_card').removeAttr('style');
});

$(document).on('change keypress', '#new-postal-code', function (e) {
    $(document).find('#new-postal-code').removeAttr('style');
});
$(document).on('click', '#stripeSubmit', function (e) {
    var flag = 0;
    $(this).attr("disabled", true).text('Paying...');
    e.preventDefault();
    var name_on_card = $(document).find('#new_name_on_card').val();
    var postalCode = $(document).find('#new-postal-code').val();
    var successElement = document.querySelector('#stripe_payment_modal .success');
    var errorElement = document.querySelector('#stripe_payment_modal .error');
    successElement.classList.remove('visible');
    errorElement.classList.remove('visible');
    if ($(document).find('#new_name_on_card').length > 0) {
        if (!name_on_card.match(/^[A-Za-z0-9]+$/)) {
            $(document).find('#new_name_on_card').attr('style', 'border-bottom:solid 1px #eb1c26!important');
            flag = 1;
        }
    }
    if ($(document).find('#new-postal-code').length > 0) {
        if (!postalCode.match(/^[0-9]+$/)) {
            $(document).find('#new-postal-code').attr('style', 'border-bottom:solid 1px #eb1c26!important');
            flag = 1;
        }
    }

    if (flag == 0) {
        stripe.createToken(cardNumberElement, {name: name_on_card, address_zip: postalCode})
                .then(function (result) {
                    if (result.token) {
                        var stripe_token = result.token.id;
                        var sewout_price = $("#sewout_price").val();
                        var url = SITE_URL + 'order/stripe-card';
                        $.ajax({
                            type: 'POST',
                            url: url,
                            data: {stripe_token: stripe_token},
                            success: function (data) {
                                if ($.trim(data.msg) == "TRUE") {
                                    var errorElement = document.querySelector('#stripe_payment_modal .error');
                                    errorElement.classList.remove('visible');
                                    errorElement.textContent = "Your card already saved.";
                                    errorElement.classList.add('visible');
                                    //$("#stripeSubmit").attr("disabled", false).text('Pay Now');

                                    setTimeout(function () {
                                        $(document).find('#stripe_payment_modal').modal('toggle');

                                    }, 2000);

                                    setTimeout(function () {
                                        $(document).find('#stripe_card_payment_modal').modal('show');
                                    }, 2000);

                                    var url = SITE_URL + 'order/stripe-intent/' + $("#orderId").val() + '/' + data.pm_id;
                                    var response = fetch(url).then(function (response) {
                                        return response.json();
                                    }).then(function (responseJson) {
                                        clientSecret = responseJson.client_secret;
                                        //                customer = responseJson.customer;
                                        card = responseJson.card;
                                        if (responseJson.card != undefined) {
                                            $(document).find('#stripe_card_payment_modal #pm_id').val(card.id);
                                            $(document).find('#stripe_card_payment_modal #name_on_card').val(card.name);
                                            $(document).find('#stripe_card_payment_modal #existing-card-number-element').val('xxxx-xxxx-xxxx-' + card.last4);
                                            $(document).find('#stripe_card_payment_modal #existing-card-expiry-element').val(card.exp_month + '/' + card.exp_year);
                                            //                    $(document).find('.new-card-cvc-element').attr('id', '');
                                            //                    $(document).find('.existing-card-cvc-element').attr('id', 'card-cvc-element');
                                            //var stripe = Stripe(secretKey);
                                            var elements = stripe.elements();

                                            var style = {
                                                hidePostalCode: false,
                                                base: {
                                                    iconColor: '#666EE8',
                                                    color: '#31325F',
                                                    lineHeight: '40px',
                                                    fontWeight: 300,
                                                    fontFamily: 'Helvetica Neue',
                                                    fontSize: '15px',
                                                    '::placeholder': {
                                                        color: '#CFD7E0',
                                                    },
                                                },
                                                invalid: {
                                                    ':focus': {
                                                        color: '#eb1c26',
                                                    },
                                                },
                                            };
                                            var elementClasses = {
                                                invalid: 'invalid',
                                            };
                                            cardCvcExistingElement = elements.create('cardCvc', {
                                                style: style,
                                                classes: elementClasses,
                                            });
                                            cardCvcExistingElement.mount('#existing-card-cvc-element');
                                            setTimeout(function () {
                                                $(document).find('#stripe_card_payment_modal').modal({
                                                    backdrop: 'static',
                                                    keyboard: false
                                                });
                                            }, 200);
                                        }
                                    });
                                } else if (data.msg == "FALSE") {
                                    $("#stripe_payment_modal .error").hide();
                                    stripePayment(data);
                                }

                            }
                        });
                    } else {
                        /*$(".error").removeClass('hide');
                         errorElement.textContent = result.error.message;
                         errorElement.classList.add('visible');*/
                        $(document).find('#new_name_on_card').removeAttr('style');
                        $(document).find('#new-postal-code').removeAttr('style');
                        $("#stripe_payment_modal #stripeSubmit").removeAttr("disabled").text('Pay Now');
                    }
                });
    } else {
        $("#stripe_payment_modal #stripeSubmit").removeAttr("disabled").text('Pay Now');
        stripe.createToken(cardNumberElement, {name: name_on_card, address_zip: postalCode})
                .then(function (result) {
                    if (result.error) {
                        return false;
                    }
                });

    }
})

function stripePayment(data) {
    var save_card = 0;
    var session = '';
    if ($(document).find('#securely').is(':checked')) {
        if (data.msg == "FALSE") {
            save_card = 1;
            session = 'on_session';
        }
    }
    var name_on_card = $(document).find('#new_name_on_card').val();
    var postalCode = $(document).find('#new-postal-code').val();
    stripe.confirmCardPayment(clientSecret, {
        payment_method: {card: cardNumberElement,
            billing_details: {
                name: name_on_card,
                address: {
                    postal_code: postalCode
                }
            }
        },
        setup_future_usage: session
    }).then(function (response) {
        if (response.error || (response.paymentIntent && response.paymentIntent.status === 'payment_failed')) {
            var errorElement = document.querySelector('.error');
            errorElement.classList.remove('visible');
            errorElement.textContent = response.error.message;
            errorElement.classList.add('visible');
            var remainingAmount = $(document).find('#remainingAmount').attr('data-value');
            $('#stripeSubmit').attr("disabled", false).text('Pay $' + remainingAmount);
        } else if (response.paymentIntent && response.paymentIntent.status === 'succeeded') {
            var successElement = document.querySelector('.success');
            successElement.classList.remove('visible');
            $(document).find('input[name="paymentIntent_status"]').val(response.paymentIntent.status);
            $(document).find('input[name="paymentIntent"]').val(JSON.stringify(response.paymentIntent));
            $(document).find('input[name="save_card"]').val(save_card);
            var postData = $("#stripe_payment_frm").serialize();
            var url = $('#stripe_payment_frm').attr('action');
            $.post(url, postData, function (data) {
                if (data == 'TRUE') {
                    $('#stripe_payment_modal').modal('toggle');
                    $('#sewout_order').modal('hide');
                    //$('.modal').modal('hide');
                    setTimeout(function () {
                        $(document).find('.sewout_paid').val(1);
                        if ($('#placeOrderFrm').length > 0) {
                            $(document).find("#placeOrderFrm").submit();
                        } else {
                            var url = $('.generate_as_order').attr('data-href');
                            window.location.href = url;
                        }
                    }, 200);
                }
            });
//                    $(document).find("#stripe_payment_frm").submit();
        }
    });
}

$(document).on('click', '#stripeCardSubmit', function (e) {
    $(this).attr("disabled", true).text('Paying...');
    var btn = $(this);
    e.preventDefault();
    var name_on_card = $(document).find('#name_on_card').val();
    var postalCode = $(document).find('#postal-code').val();
    var pm_id = $(document).find('#pm_id').val();
    stripe.confirmCardPayment(clientSecret, {
        payment_method: pm_id,
        payment_method_options: {
            card: {
                cvc: cardCvcExistingElement
            },
            /*billing_details: {
             name: name_on_card,
             address: {
             postal_code: postalCode
             }
             }*/
        }
    }).then(function (response) {
        if (response.error || (response.paymentIntent && response.paymentIntent.status === 'payment_failed')) {
            // Handle error here  payment_failed
            var errorElement = document.querySelector('.error');
            errorElement.classList.remove('visible');
            errorElement.textContent = response.error.message;
            errorElement.classList.add('visible');
            var remainingAmount = $(document).find('#remainingCardAmount').attr('data-value');
            $(btn).attr("disabled", false).text('Pay Now');
        } else if (response.paymentIntent && response.paymentIntent.status === 'succeeded') {
            var successElement = document.querySelector('.success');
            successElement.classList.remove('visible');
            $(document).find('input[name="paymentIntent_status"]').val(response.paymentIntent.status);
            $(document).find('input[name="paymentIntent"]').val(JSON.stringify(response.paymentIntent));
            var postData = $("#stripe_payment_card_frm").serialize();
            var url = $('#stripe_payment_card_frm').attr('action');
            $.post(url, postData, function (data) {
                if (data == 'TRUE') {
                    $('#stripe_card_payment_modal').modal('toggle');
                    $('#sewout_order').modal('toggle');
                    $('.modal').modal('hide');
                    setTimeout(function () {
                        $(document).find('.sewout_paid').val(1);
                        if ($(document).find('#placeOrderFrm').length > 0) {
                            $(document).find("#placeOrderFrm").submit();
                        } else {
                            var url = $(document).find('.generate_as_order').attr('data-href');
                            window.location.href = url;
                        }
                    }, 200);
                }
            });
//                    $(document).find("#stripe_payment_card_frm").submit();
        }
    });
});
function setOutcome(result) {
    var successElement = document.querySelector('.success');
    var errorElement = document.querySelector('.error');
    successElement.classList.remove('visible');
    errorElement.classList.remove('visible');
    if (result.token) {
        if (form_valid('#add_default_card_stripe_frm')) {
            var form = $('#add_default_card_stripe_frm');
            var data_id = $('#default_card_submit_btn').attr('data-id');
            form.find('input[name="stripe_token"]').val(result.token.id);
            form.find('input[name="exp_month"]').val(result.token.card.exp_month);
            form.find('input[name="exp_year"]').val(result.token.card.exp_year);
            form.find('input[name="last4"]').val(result.token.card.last4);
            form.find('input[name="name"]').val(result.token.card.name);
            var formData = new FormData($('#add_default_card_stripe_frm')[0]);
            $.ajax({
                url: SITE_URL + 'save-card',
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    if ($.trim(data) == "TRUE") {
                        $(".card_error").addClass('hide');
                        $("#default_card_modal").modal('toggle');
                        if (data_id == '') {
                            $(document).find('.sewout_paid').val(1);
                        } else {
                            $(document).find('.default_card_added').val(1);
                        }
                        if ($('#placeOrderFrm').length > 0) {
                            $(document).find("#placeOrderFrm").submit();
                        }

                        if ($('#vectorPlaceOrderFrm').length > 0) {
                            $(document).find("#vectorPlaceOrderFrm").submit();
                        }
                    } else if (data == "FALSE") {
                        $(".error").addClass('hide');
                        $(".card_error").removeClass('hide');
                    }
                    $('#default_card_submit_btn').removeAttr('disabled');
                    $('#default_card_submit_btn').text('Save');
                }
            });
        }
    } else if (result.error) {
        $(".error").removeClass('hide');
        $('#default_card_submit_btn').removeAttr('disabled').text('Save');
        errorElement.textContent = result.error.message;
        errorElement.classList.add('visible');
    }
}
$(document).on('click', '#default_card_submit_btn', function (e) {
    var flag = 0;
    var card_name = $('#default_name_on_card').val();
    var zipcode = $('#default_postal-code').val();
    var successElement = document.querySelector('.success');
    var errorElement = document.querySelector('.error');
    successElement.classList.remove('visible');
    errorElement.classList.remove('visible');
    if (!card_name.match(/^[A-Za-z0-9]+$/)) {
        $(document).find('#default_name_on_card').attr('style', 'border-bottom:solid 1px #eb1c26!important');
        flag = 1;
    }
    if (flag == 0) {
        $('#default_name_on_card').removeAttr('style');
        $(this).attr("disabled", true).text('Saving...');
        e.preventDefault();
        defaulstripe.createToken(defaultCardNumberElement, {name: card_name}).then(setOutcome);
    } else {
        $(".error").removeClass('hide');
        $('#default_card_submit_btn').removeAttr('disabled').text('Save');
        errorElement.textContent = 'Please fill in the fields';
        errorElement.classList.add('visible');
        defaulstripe.createToken(defaultCardNumberElement, {name: card_name})
                .then(function (result) {
                    if (result.error) {
                        return false;
                    }
                });
    }

});

$(document).on('click', '.set_default_card', function (e) {
    var card_id = $("input[name='v_default_card']:checked").val();
    var data_id = $(this).attr('data-id');
    if (card_id !== undefined) {
        $(this).attr("disabled", true);
        $.ajax({
            url: SITE_URL + 'my-account/mark-card-as-default/' + card_id,
            type: "GET",
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            success: function (data) {
                if ($.trim(data) == "TRUE") {
                    $('#default_card_submit_btn').removeAttr('disabled');
                    $("#monthly_payment_modal").modal('toggle');
                    if (data_id == '') {
                        $(document).find('.sewout_paid').val(1);
                    } else {
                        $(document).find('.default_card_added').val(1);
                    }
                    if ($('#placeOrderFrm').length > 0) {
                        $(document).find("#placeOrderFrm").submit();
                    }

                    if ($('#vectorPlaceOrderFrm').length > 0) {
                        $(document).find("#vectorPlaceOrderFrm").submit();
                    }
                } else if (data == "FALSE") {
                    return false;
                }
            }
        });
    }
});