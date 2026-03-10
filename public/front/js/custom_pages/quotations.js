$(document).ready(function () {

    $(document).on('click', '.cancel_order_btn', function (e) {
        e.preventDefault();
        $('.btn-cancel-order').attr('data-url', SITE_URL + 'order/cancel/' + $(this).data('id'));
    });

    $(document).on('click', '.generate_as_order', function (e) {
        $(document).find("#sewout_cancel").attr('data-href', $(this).attr('data-href'));
        if (($("#updated_quote_details").data('bs.modal') || {})._isShown) {
            $('#updated_quote_details').modal('toggle');
        }
        var requestType = $(this).attr('data-requestType');
        if (requestType == 'Embroidery') {
            var order_id = $(this).attr('data-id');
            $(this).attr('id', 'sewout_selected_' + $(this).attr('data-id'));
            $(document).find(".quote_monthly_sewout").attr('data-id', order_id);
            $.ajax({
                type: 'POST',
                url: SITE_URL + 'sewout-price',
                data: {order_id: order_id},
                success: function (data) {
                    console.log(data);
                    if (data.msg == 'TRUE') {
                        $(".modal_body_text").html('$' + data.price);
                        if (data.code == '2' || data.expire == '0') {
                            //$(document).find("#modal_sewout_text").show();
                            $(document).find(".quote_sewout").text('Place Order');
                        } else {
                            //$(document).find("#modal_sewout_text").hide();
                            $(document).find(".quote_sewout").text('Place Order');
                        }
                        $(document).find("#sampling_promocode").val(data.code);
                        $(document).find("#promocode_expire").val(data.expire);
                        $(document).find("#monthly_payment_allow").val(data.monthly_payment_allow);
                        $(document).find("#monthly_payment_default_card").val(data.monthly_payment_default_card);
                        $(document).find("#manual_payment_allow").val(data.manual_payment_allow);
                        $(document).find("#is_sewout_mandatory").val(data.is_sewout_mandatory);
                        if (data.monthly_payment_allow == '1') {
                            $(document).find('.sewout_payment_text').addClass('hide');
                        } else {
                            $(document).find('.sewout_payment_text').removeClass('hide');
                        }
                        if (data.is_sewout_mandatory == 1) {
                            $(document).find(".sewout_check").parents().addClass('checked');
                            $(document).find('.sewout_check').prop('checked', true);
                            $(document).find('.sewout_check').attr('disabled', 'disabled');
                            $(document).find('.quote_pay_now').removeClass('hide');
                            $(document).find('#sewout_cancel').addClass('hide');
                        }
                        var newhtml = "<h4>Sampling</h4>";
                        newhtml += data.html;
                        $(document).find(".sampling_options_div").html(newhtml);
                        var is_sewout_paid = $(document).find('.sewout_paid').val();
                        if (!is_sewout_paid) {
                            e.preventDefault();
                            e.stopPropagation();
                            $(document).find('#sewout_order').modal({
                                backdrop: 'static',
                                keyboard: false
                            });
                        } else {
                            var url = $(this).attr('data-href');
                            window.location.href = url;
                        }
                    }
                }
            });
        } else {
            var url = $(this).attr('data-href');
            window.location.href = url;
        }
    });

    $('#sewout_order').on('show.bs.modal', function () {
        $(document).find(".sampling_options_div").addClass('hide');
        $(document).find('.generate_as_order').removeAttr('data-sewoutoption');
    });

    $('#sewout_cancel').on('click', function (e) {
        e.preventDefault();
        var url = $(this).attr('data-href');
        $.ajax({
            type: 'POST',
            url: SITE_URL + 'check-default-card',
            success: function (data) {
                if (data.msg == 'TRUE') {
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
                        $(document).find('.set_default_card').attr('quote_url', url);
                        $(document).find('.set_default_card').attr('data-sewout', '0');
                        return false;
                    } else {
                        window.location.href = url;
                    }
                }
            }
        });
        /*e.preventDefault();
         e.stopPropagation();*/
        //var url = $('.generate_as_order').attr('data-href');
    });

    $('.sewout_check').on('change', function () {
        if ($(this).is(':checked')) {
            $("#sewout_cancel").addClass('hide');
            $('.quote_pay_now').removeClass('hide');
            $(document).find(".sampling_options_div").removeClass('hide');
        } else {
            $("#sewout_cancel").removeClass('hide');
            $('.quote_pay_now').addClass('hide');
            $(document).find(".sampling_options_div").addClass('hide');
        }
    });

    $('.quotations').dataTable({
        autoWidth: false,
        processing: true,
        serverSide: true,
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
        order: [[1, "desc"]],
        ajax: SITE_URL + 'quotation/get-quotations',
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

//    $('.dataTables_filter input[type=search]').attr('placeholder', 'Type to filter...');
//    var add_button = '<div class="text-left add-btn"><a href="' + site_url + MANAGEMENT + 'orders/add" class="btn btn-green btn-labeled btn-labeled-left custom_add_button"><b><i class="icon-plus2"></i></b> Quotation</a></div>';
    //$('.header-elements').append(add_button)

    $(document).on('click', '.display_quotations', function (e) {
        e.preventDefault();
        var id = $(this).attr('id');
        var v_order_id = $(this).data('id');
        $.ajax({
            type: "GET",
            url: SITE_URL + 'order/get-quotation-details/' + v_order_id,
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
                    $('.modal-stitch-count').text(res.stitch_count);
                    $('.modal-pay-amount').text(res.quotation_cost);
                    $('.modal-quotation-description').text(res.quotation_description);
                    $('.generate_as_order').attr('data-href', res.convert_href);

                    $.each(res.files, function (i, val) {
                        $('.modal_quotation_file_download').attr('href', val.download_url);
                        $('.modal_quotation_file').attr('src', val.generate_url);
                    });
                    setTimeout(function () {
                        $(document).find('#modal_quotations').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                    }, 300);
                }
            }
        });

    })
});