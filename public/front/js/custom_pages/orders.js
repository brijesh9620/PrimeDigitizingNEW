
$(window).scroll(function () {
    if ($(this).scrollTop() > 1) {
        $('.datatable-header').addClass("sticky");
    } else {
        $('.datatable-header').removeClass("sticky");
    }
});

$(document).ready(function () {
    if (typeof Status !== 'undefined') {
        var Ostatus = (Status != '') ? '/' + Status : '';
        var url = SITE_URL + 'order/get-orders' + Ostatus;
        $('.orders').dataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            fixedHeader: true,
            responsive: {
                details: {
                    type: 'column',
                    target: 'tr'
                }
            },
            columnDefs: [{
                    responsivePriority: 1,
                    className: 'control',
                    orderable: false,
                    targets: 0
                },
                {
                    responsivePriority: 2,
                    targets: -1
                }],
            pagingType: "simple",
            language: {
                info: "_START_ - _END_ of _TOTAL_",
                search: '<span>Filter:</span> _INPUT_',
                lengthMenu: '<span>Show:</span> _MENU_',
                paginate: {'first': 'First', 'last': 'Last', 'next': '&rarr;', 'previous': '&larr;'},
                emptyTable: 'No data currently available.'
            },
            sortable: false,
            dom: '<"datatable-header"fpil><"datatable-scroll"t>',
            order: [],
            ajax: url,
            "fnDrawCallback": function () {
                var info = document.querySelectorAll('.switchery-info');
                $(info).each(function () {
                    var switchery = new Switchery(this, {color: '#95e0eb'});
                });
            },
        });
        // Select2 for length menu styling
        // Initialize
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            dropdownAutoWidth: true,
            width: 'auto'
        });
    }
    $('#frmReopenOrderRemark').on('submit', function (e) {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');
        $(document).find(".file-input_error").remove();
        var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
        if (file_count == 0) {
            $('.file-input-div').append('<span class="help-block help-block-error file-input_error">Please upload design file </span>');
            scrollTo($('.help-block-error'), -200);
            return false;
        }
        if (form_valid('#frmReopenOrderRemark')) {
        } else {
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 100
            }, 1000);
            return false;
        }
    });
    $(document).on('click', '.reopen_order', function (e) {
        e.preventDefault();
        $('#order_id').val($(this).data('id'));
    });
    $(document).on('click', '.cancel_order_btn', function (e) {
        e.preventDefault();
        $('.btn-cancel-order').attr('data-url', SITE_URL + 'order/cancel/' + $(this).data('id'));
    });

    $(document).on('click', '.set_default_card', function (e) {
        var btn = $(this);
        var card_id = $("input[name='v_default_card']:checked").val();
        var is_sewout = $(this).attr('data-sewout');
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
                        if (is_sewout == '0') {
                            window.location.href = $(btn).attr('quote_url');
                        } else {
                            window.location.href = $(btn).attr('quote_url') + '?is_sewout=1';
                        }
                    } else if (data == "FALSE") {
                        return false;
                    }
                }
            });
        }
    });

    function setOutcome(result) {
        var successElement = document.querySelector('.success');
        var errorElement = document.querySelector('.error');
        successElement.classList.remove('visible');
        errorElement.classList.remove('visible');
        if (result.token) {
            if (form_valid('#add_default_card_stripe_frm')) {
                var form = $('#add_default_card_stripe_frm');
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
                            var is_sewout = $(".set_default_card").attr('data-sewout');
                            if (is_sewout == '0') {
                                window.location.href = $(".set_default_card").attr('quote_url');
                            } else {
                                window.location.href = $(".set_default_card").attr('quote_url') + '?is_sewout=1';
                            }
                        } else if ($.trim(data) == "FALSE") {
                            $(".error").addClass('hide');
                            $(".card_error").removeClass('hide');
                            /*setTimeout(function () {
                             $(".card_error").addClass('hide');
                             }, 4000);*/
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
        if (!card_name.match(/^[ A-Za-z0-9]+$/)) {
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

    $(document).on('click', '.monthly_payment_available', function (e) {
        $.ajax({
            type: 'GET',
            url: SITE_URL + 'order/payment-method/available',
            success: function (data) {
                if (data.error == true) {
                    $.jGrowl('Something went wrong. Try again.', {
                        header: 'Error!',
                        theme: 'bg-danger'
                    });
                } else if (data.success) {
                    e.preventDefault();
                    e.stopPropagation();
                    $('.retry_payment_div').empty();
                    $('.retry_payment_div').html(data.html);
                    setTimeout(function () {
                        $(document).find('#payment_method_modal').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                    }, 100);
                }
            }
        });
    });

    $(document).on('click', '.pay-now', function (e) {
        e.preventDefault();
        var url = $(this).attr('href');

        var btn = $(this);
        var code = $(document).find("#sampling_promocode").val();
        var expire = $(document).find("#promocode_expire").val();
        var monthly_payment_allow = $(document).find("#monthly_payment_allow").val();
        var monthly_payment_default_card = $(document).find("#monthly_payment_default_card").val();
        var manual_payment_allow = $(document).find("#manual_payment_allow").val();
        var is_sewout_mandatory = $(document).find("#is_sewout_mandatory").val();
        var sewout_payment_later = $(document).find("#sewout_payment_later").val();
        var json_data = {};

        if ($(document).find('#reopen_remark_modal').hasClass('show')) {
            var form = $('#frmReopenOrderRemark');
            form.find(".form-col").removeClass('has-error');
            $(document).find(".file-input_error").remove();
            var file_count = $(document).find(".file-preview-thumbnails .kv-preview-thumb").not('.removed-files').length;
            if (file_count == 0) {
                $('.file-input-div').append('<span class="help-block help-block-error file-input_error">Please upload design file </span>');
                scrollTo($('.help-block-error'), -200);
                return false;
            }
            if (form_valid('#frmReopenOrderRemark')) {
            } else {
                $('html, body').animate({
                    scrollTop: $('.help-block-error').first().offset().top - 100
                }, 1000);
                return false;
            }
            if ($(document).find(".sewout-option-div").length > 0) {
                var sewout_option = $(document).find('input[name="sewout_option"]:checked').attr('data-id');
                var sewout_price = $(document).find('input[name="sewout_option"]:checked').val();
                if (sewout_option != undefined) {
                    var req_for = $(this).attr('data-for');
                    if (req_for != undefined && req_for == 'request_edit') {
                        var id = $(this).attr('data-id');
                        var json_data = {sewout_price: sewout_price, sewout_option: sewout_option, id: id};
                    } else {
                        $.jGrowl('Something went wrong!Please check again', {
                            header: 'Error!',
                            theme: 'bg-danger'
                        });
                    }
                    $(document).find('#sewout_option_id').val(sewout_option);
                    if (sewout_payment_later == '1') {
                        $(document).find('.sewout_paid').val(1);
                        if ($('#frmReopenOrderRemark').length > 0) {
                            $(document).find("#frmReopenOrderRemark").submit();
                        }
                    } else {
                        if (sewout_price > 0) {
                            $.ajax({
                                type: "POST",
                                url: url,
                                data: json_data,
                                success: function (data) {
                                    if (data.error == true) {
                                        $.jGrowl('Something went wrong. Try again.', {
                                            header: 'Error!',
                                            theme: 'bg-danger'
                                        });
                                        $(this).val('');
                                        $('.design_div').addClass('hide');
                                        $('.application_div').addClass('hide');
                                    } else if (data.success) {
                                        if (req_for != undefined && req_for == 'request_edit') {
                                            $('.payment_modals').empty();
                                            $('.payment_modals').html(data.html);
                                            setTimeout(function () {
                                                $(document).find('#payment_sewout_modal').modal({
                                                    backdrop: 'static',
                                                    keyboard: false
                                                });
                                            }, 100);
                                        }
                                    }
                                    $("#payment_url").val(url);
                                }
                            });
                        } else {
                            $(document).find('.send_reopen_order_remark_btn').text('Requesting..').attr('disabled', 'disabled');
                            $(document).find('.sewout_paid').val(1);
                            if ($('#frmReopenOrderRemark').length > 0) {
                                $(document).find("#frmReopenOrderRemark").submit();
                            }
                        }
                    }
                } else {
//                    $.jGrowl('Please select any sampling Option', {
//                        header: 'Error!',
//                        theme: 'bg-danger'
//                    });
                    if ($('#frmReopenOrderRemark').length > 0) {
                        $(document).find("#frmReopenOrderRemark").submit();
                    }
                }
            } else {
                $(document).find('.sewout_paid').val(1);
                if ($('#frmReopenOrderRemark').length > 0) {
                    $(document).find("#frmReopenOrderRemark").submit();
                }
            }
        } else {
            if ($('.sewout_check').is(':checked')) {
                if ($(document).find(".sewout-option-div").length > 0 && $(document).find('#sewout_order').is(":visible")) {
                    var order_id = url.substring(url.lastIndexOf('/') + 1);
                    var sewout_option = $(document).find('input[name="sewout_option"]:checked').attr('data-id');
                    var sewout_price = $(document).find('input[name="sewout_option"]:checked').val();
                    if (sewout_option != undefined) {
                        console.log('order_id', order_id);
                        $(document).find('#sewout_selected_' + order_id).attr('data-sewoutoption', sewout_option);
                        $(document).find('#sewout_option_id').val(sewout_option);
                        console.log('sewout_option', sewout_option);
                        console.log('sewout_payment_later', sewout_payment_later);
                        console.log('sewout_price', sewout_price);
                        if (sewout_payment_later == '1') {
                            window.location.href = $(btn).attr('quote_url') + '?is_sewout=1&sewout_option=' + sewout_option;
                        } else {
                            if (sewout_price > 0) {
                                $.ajax({
                                    type: "GET",
                                    url: url,
                                    success: function (data) {
                                        if (data.error == true) {
                                            $.jGrowl('Something went wrong. Try again.', {
                                                header: 'Error!',
                                                theme: 'bg-danger'
                                            });
                                            $(this).val('');
                                            $('.design_div').addClass('hide');
                                            $('.application_div').addClass('hide');
                                        } else if (data.success) {
                                            if ($(btn).hasClass('quote_pay_now')) {
                                                if (monthly_payment_allow == '1' && monthly_payment_default_card == '1' && manual_payment_allow == '0') {
                                                    window.location.href = $(btn).attr('quote_url') + '?is_sewout=1';
                                                } else if (monthly_payment_allow == '1' && monthly_payment_default_card == '0' && manual_payment_allow == '0') {
                                                    e.preventDefault();
                                                    e.stopPropagation();
                                                    $('#sewout_order').modal('toggle');
                                                    $('.payment_modals').html(data.html);
                                                    setTimeout(function () {
                                                        $(document).find('#monthly_payment_modal').modal({
                                                            backdrop: 'static',
                                                            keyboard: false
                                                        });
                                                    }, 100);
                                                    $(document).find('.set_default_card').attr('quote_url', $(btn).attr('quote_url'));
                                                } else if (data.monthly_payment_allow == '1' && data.monthly_payment_default_card == '0' && data.manual_payment_allow == '1') {
                                                    window.location.href = $(btn).attr('quote_url') + '?is_sewout=1';
                                                } else {
                                                    $('#sewout_order').modal('toggle');
                                                    if (is_sewout_mandatory == '0') {
//                                                        if (code == '2' || expire == '0') {
                                                        $('.payment_modals').empty();
                                                        $('.payment_modals').html(data.html);
                                                        setTimeout(function () {
                                                            $(document).find('#payment_sewout_modal').modal({
                                                                backdrop: 'static',
                                                                keyboard: false
                                                            });
                                                        }, 100);
//                                                        } else {
//                                                            window.location.href = $(btn).attr('quote_url') + '?is_sewout=1';
//                                                        }
                                                    } else {
                                                        window.location.href = $(btn).attr('quote_url') + '?is_sewout=1';
                                                    }
                                                }
                                                $("#this_btn").val('quote');
                                            } else {
                                                $('.payment_modals').empty();
                                                $('.payment_modals').html(data.html);
                                                setTimeout(function () {
                                                    $(document).find('#payment_method_modal').modal({
                                                        backdrop: 'static',
                                                        keyboard: false
                                                    });
                                                }, 100);
                                                $("#this_btn").val('order');
                                            }
                                        }
                                        $("#payment_url").val(url);
                                    }
                                });
                            } else {
                                window.location.href = $(btn).attr('quote_url') + '?is_sewout=1&sewout_option=' + sewout_option;
                            }
                        }
                    } else {
                        $.jGrowl('Please select any sampling Option', {
                            header: 'Error!',
                            theme: 'bg-danger'
                        });
                    }
                }
            } else {
                $.ajax({
                    type: "GET",
                    url: url,
                    success: function (data) {
                        if (data.error == true) {
                            $.jGrowl('Something went wrong. Try again.', {
                                header: 'Error!',
                                theme: 'bg-danger'
                            });
                            $(this).val('');
                            $('.design_div').addClass('hide');
                            $('.application_div').addClass('hide');
                        } else if (data.success) {
                            if ($(btn).hasClass('quote_pay_now')) {
                                if (monthly_payment_allow == '1' && monthly_payment_default_card == '1' && manual_payment_allow == '0') {
                                    window.location.href = $(btn).attr('quote_url') + '?is_sewout=1';
                                } else if (monthly_payment_allow == '1' && monthly_payment_default_card == '0' && manual_payment_allow == '0') {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    $('#sewout_order').modal('toggle');
                                    $('.payment_modals').html(data.html);
                                    setTimeout(function () {
                                        $(document).find('#monthly_payment_modal').modal({
                                            backdrop: 'static',
                                            keyboard: false
                                        });
                                    }, 100);
                                    $(document).find('.set_default_card').attr('quote_url', $(btn).attr('quote_url'));
                                } else if (data.monthly_payment_allow == '1' && data.monthly_payment_default_card == '0' && data.manual_payment_allow == '1') {
                                    window.location.href = $(btn).attr('quote_url') + '?is_sewout=1';
                                } else {
                                    $('#sewout_order').modal('toggle');
                                    if (is_sewout_mandatory == '0') {
                                        if (code == '2' || expire == '0') {
                                            $('.payment_modals').empty();
                                            $('.payment_modals').html(data.html);
                                            setTimeout(function () {
                                                $(document).find('#payment_sewout_modal').modal({
                                                    backdrop: 'static',
                                                    keyboard: false
                                                });
                                            }, 100);
                                        } else {
                                            window.location.href = $(btn).attr('quote_url') + '?is_sewout=1';
                                        }
                                    } else {
                                        window.location.href = $(btn).attr('quote_url') + '?is_sewout=1';
                                    }
                                }
                                $("#this_btn").val('quote');
                            } else {
                                $('.payment_modals').empty();
                                $('.payment_modals').html(data.html);
                                setTimeout(function () {
                                    $(document).find('#payment_method_modal').modal({
                                        backdrop: 'static',
                                        keyboard: false
                                    });
                                }, 100);
                                $("#this_btn").val('order');
                            }
                        }
                        $("#payment_url").val(url);
                    }
                });
            }
        }

    });

    $(document).on("click", ".back_button", function (e) {
        e.preventDefault();
        var url = $("#payment_url").val();
        var btn = $("#this_btn").val();
        $.ajax({
            type: "GET",
            url: url,
            success: function (data) {
                if (data.error == true) {
                    $.jGrowl('Something went wrong. Try again.', {
                        header: 'Error!',
                        theme: 'bg-danger'
                    });
                    $(this).val('');
                    $('.design_div').addClass('hide');
                    $('.application_div').addClass('hide');
                } else if (data.success) {
                    if (btn == 'quote') {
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
                            $('.payment_modals').html(data.html);
                            setTimeout(function () {
                                $(document).find('#payment_sewout_modal').modal({
                                    backdrop: 'static',
                                    keyboard: false
                                });
                            }, 100);
                        }
                        $("#this_btn").val('quote');
                    } else {
                        if (($("#stripe_payment_modal").data('bs.modal') || {})._isShown) {
                            $('#stripe_payment_modal').modal('toggle');
                        }

                        if (($("#stripe_card_payment_modal").data('bs.modal') || {})._isShown) {
                            $('#stripe_card_payment_modal').modal('toggle');
                        }
                        $('.payment_modals').html(data.html);
                        setTimeout(function () {
                            $(document).find('#payment_method_modal').modal({
                                backdrop: 'static',
                                keyboard: false
                            });
                        }, 100);
                        $("#this_btn").val('order');
                    }
                }
                $("#payment_url").val(url);
            }
        });
    });

    $(document).on('hidden.bs.modal', '#payment_method_modal, #stripe_payment_modal, #payment_sewout_modal', function () {
        $(this).remove();
        //$(document).find('#stripe_payment_modal').nextAll('script').slice(0, 2).remove();
        // $(document).find('#stripe_payment_modal').remove();
    })

    var clientSecret = '';
    var customer = '';
    var card = '';
    var cardCvcExistingElement = '';
    var cardPostalCodeExistingElement = '';
    $(document).on('click', '.payment_method', function () {
        var url = $(this).data('url');
        if (this.id == 'stripe') {
            var response = fetch(url).then(function (response) {
                return response.json();
            }).then(function (responseJson) {
                if (responseJson.error) {
                    $.jGrowl(responseJson.message, {
                        header: 'Error!',
                        theme: 'bg-danger'
                    });
                } else {
                    clientSecret = responseJson.client_secret;
//                customer = responseJson.customer;
                    card = responseJson.card;
                    if (responseJson.card != undefined) {
                        //console.log(responseJson);
                        $(document).find('#pm_id').val(card.id);
                        $(document).find('#name_on_card').val(card.name);
                        $(document).find('#existing-card-number-element').val('xxxx-xxxx-xxxx-' + card.last4);
                        $(document).find('#existing-card-expiry-element').val(card.exp_month + '/' + card.exp_year);
                        $(document).find('#existing-card-postal-code-element').val(card.postal_code);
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
                            empty: 'empty',
                        };
                        cardCvcExistingElement = elements.create('cardCvc', {
                            style: style,
                            classes: elementClasses,
                        });
                        cardCvcExistingElement.mount('#existing-card-cvc-element');

                        /*cardPostalCodeExistingElement = elements.create('postalCode', {
                         style: style,
                         classes: elementClasses,
                         });
                         cardPostalCodeExistingElement.mount('#existing-card-postal-code-element');*/

                        setTimeout(function () {
                            $(document).find('#stripe_card_payment_modal').modal({
                                backdrop: 'static',
                                keyboard: false
                            });
                        }, 200);

                        if (($("#payment_method_modal").data('bs.modal') || {})._isShown) {
                            $('#payment_method_modal').modal('toggle');
                        }
                        if (($("#payment_sewout_modal").data('bs.modal') || {})._isShown) {
                            $('#payment_sewout_modal').modal('toggle');
                        }
                    } else {
//                    $(document).find('.existing-card-cvc-element').attr('id', '');
//                    $(document).find('.new-card-cvc-element').attr('id', 'card-cvc-element');
                        if (($("#payment_method_modal").data('bs.modal') || {})._isShown) {
                            $('#payment_method_modal').modal('toggle');
                        }
                        if (($("#payment_sewout_modal").data('bs.modal') || {})._isShown) {
                            $('#payment_sewout_modal').modal('toggle');
                        }
//                    setTimeout(function () {
                        $(document).find('#stripe_payment_modal').modal('toggle', {
                            backdrop: 'static',
                            keyboard: false
                        });
//                    }, 1000);
                    }
                }
            });
        } else {
            window.location.href = $(this).data('value');
        }
    });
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
        if (!name_on_card.match(/^[ A-Za-z0-9]+$/)) {
            $(document).find('#new_name_on_card').attr('style', 'border-bottom:solid 1px #eb1c26!important');
            flag = 1;
        }

        if (flag == 0) {
            stripe.createToken(cardNumberElement, {name: name_on_card})
                    .then(function (result) {
                        if (result.token) {
                            var stripe_token = result.token.id;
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
                                                    empty: 'empty',
                                                };
                                                cardCvcExistingElement = elements.create('cardCvc', {
                                                    style: style,
                                                    classes: elementClasses,
                                                });
                                                cardCvcExistingElement.mount('#existing-card-cvc-element');

                                                /*cardPostalCodeExistingElement = elements.create('postalCode', {
                                                 style: style,
                                                 classes: elementClasses,
                                                 });
                                                 cardPostalCodeExistingElement.mount('#existing-card-postal-code-element');*/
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
                            if (!name_on_card.match(/^[ A-Za-z0-9]+$/)) {
                                $(document).find('#new_name_on_card').attr('style', 'border-bottom:solid 1px #eb1c26!important');
                            }
                            $("#stripe_payment_modal #stripeSubmit").removeAttr("disabled").text('Pay Now');
                        }
                    });
        } else {
            $("#stripe_payment_modal #stripeSubmit").removeAttr("disabled").text('Pay Now');
            stripe.createToken(cardNumberElement, {name: name_on_card})
                    .then(function (result) {
                        if (result.error) {
                            return false;
                        }
                    });

        }
    });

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
                        postal_code: cardPostalCodeElement
                    }
                }
            },
            setup_future_usage: session
        }).then(function (response) {
            //console.log(response);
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
                    //alert("TEST");
                    if (data == 'TRUE') {
                        $('#stripe_payment_modal').modal('toggle');
                        $('#sewout_order').modal('hide');
                        $('.modal').modal('hide');
                        setTimeout(function () {
                            $(document).find('.sewout_paid').val(1);
                            if ($('#placeOrderFrm').length > 0) {
                                $(document).find("#placeOrderFrm").submit();
                            } else {
                                var url = $('.generate_as_order').attr('data-href');
                                window.location.href = url;
                            }
                        }, 200);
                    } else if (data == 'SUCCESS' || data == 'FAILED') {
                        window.location.href = SITE_URL + 'dashboard';
                    } else {
                        window.location.href = SITE_URL + 'order/' + data;
                    }
                });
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
        var v_order_id = $(document).find('#v_order_id').val();
        //console.log(cardCvcExistingElement);
        stripe.confirmCardPayment(clientSecret, {
            payment_method: pm_id,
            payment_method_options: {
                card: {
                    cvc: cardCvcExistingElement
                },
                /*billing_details: {
                 name: name_on_card,
                 address: {
                 postal_code: 'postalCode'
                 }
                 }*/
            }
        }).then(function (response) {
            //console.log(response);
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
                //$(document).find("#stripe_payment_card_frm").submit();
                var postData = $("#stripe_payment_card_frm").serialize();
                var url = $('#stripe_payment_card_frm').attr('action');
                var order_id = url.substring(url.lastIndexOf('/') + 1);
                $.post(url, postData, function (data) {
                    if (data == 'request_edit') {
                        $('#stripe_card_payment_modal').modal('toggle');
                        $('#sewout_order').modal('hide');
                        setTimeout(function () {
                            if ($('#frmReopenOrderRemark').length > 0) {
                                $(document).find("#frmReopenOrderRemark").submit();
                            } else {
                                $.jGrowl('Something went wrong. Try again.', {
                                    header: 'Error!',
                                    theme: 'bg-danger'
                                });
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 200);
                            }
                        }, 200);
                    } else if (data == 'TRUE') {
                        $('#stripe_payment_modal').modal('toggle');
                        $('#sewout_order').modal('hide');
                        //$('.modal').modal('hide');
                        setTimeout(function () {
                            $(document).find('.sewout_paid').val(1);
                            var generate_url = $(document).find('.generate_as_order').attr('data-href');
                            var sewout_option = $(document).find('.generate_as_order').attr('data-sewoutoption');
                            if (order_id != undefined) {
                                var generate_url = $(document).find('#sewout_selected_' + order_id).attr('data-href');
                                var sewout_option = $(document).find('#sewout_selected_' + order_id).attr('data-sewoutoption');
                                if (sewout_option != undefined) {
                                    generate_url = generate_url + '?is_sewout=1&sewout_option=' + sewout_option;
                                }
                            } else {
                                generate_url = generate_url + '?is_sewout=1';
                            }
                            window.location.href = generate_url;
                        }, 200);
                    } else if (data == 'SUCCESS' || data == 'FAILED') {
                        window.location.href = SITE_URL + 'dashboard';
                    } else if (data == 'FALSE') {
                        window.location.href = window.location.href;
                    } else {
                        window.location.href = SITE_URL + 'order/' + data;
                    }
                });
            }
        });
    });

    $(document).on('click', ".download_update_file", function () {
        var id = $(this).attr('data-id');
        $(document).find("#upload_noti_alert_" + id).addClass('hide');
        $(document).find(".noti_order_" + id).addClass('hide');
    });
});
