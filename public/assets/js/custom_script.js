var timeoutID;
var email_flag = true; // for email unique validation
var notificationLatestId = '';
var chatLatestId = '';
var editfileIdCounter = [];
var editattachmentFiles = [];
var editActivefileIdCounter = [];
var editActiveattachmentFiles = [];
//var ADMIN_URL = 'http://localhost:8000/admin/';
$('.date_picker_new').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true
});
var i = 0;
function move(elem, intervel) {
    // console.log("called");
    if (i == 0) {
        i = 1;
        // var elem = document.getElementById("progress-bar-animated");
        var width = 0;
        var id = setInterval(frame, intervel);
        function frame() {
            if (width >= 99) {
                clearInterval(id);
                i = 0;
            } else {
                width++;
                elem.style.width = width + "%";
                elem.innerHTML = width + "%";
            }
        }
    }
    return true;
}
$(document).ready(function () {
    $(document).on('click', '.copy-login-link', function (e) {
        e.preventDefault();
        var action = $(this).attr('data-href');
        var $temp = $("<input>");
        $("body").append($temp);
        $temp.val(action).select();
        document.execCommand("Copy", false, null);
        $temp.remove();
    });
    $('.form-check-input-styled').uniform();
    $('.spinner-add-edit-form').hide();
    // Select all/Deselect all
    $(document).on('click', '#search_order_btn', function () {
        searchOrder();
    });
    $(document).on('keyup', '#search_order_id', function () {
        var orderId = $('#search_order_id').val();
        if ($.trim(orderId) !== '') {
            $('#order_search_error').addClass('hide');
        }
    });
    $(document).on('keypress', '#search_order_id', function () {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {
            searchOrder();
        }
    });
    $("#search_order_id").autocomplete({
        source: function (request, response) {
// Fetch data
            $.ajax({
                url: ADMIN_URL + "get-search-customer",
                type: 'post',
                dataType: "json",
                data: {
                    search: request.term
                },
                success: function (data) {
                    // console.log(data);
                    response(data);
                }
            });
        }
// source: [{value:"Hello Brijesh",data:2},{value:"Hemadri Chavada",data:26},{value:"Dewayne Herbert",data:50}]
        ,
        select: function (event, ui) {
            // Set selection
            console.log(ui.item);
            if (ui.item.data != '' && typeof ui.item.data !== 'undefined' && ui.item.value != '' && typeof ui.item.value !== 'undefined') {
                if (ui.item.data == 'get_a_quote') {
                    window.location.href = ADMIN_URL + 'quotations/detail/' + ui.item.value;
                } else if (ui.item.data == 'place_order') {
                    window.location.href = ADMIN_URL + 'order/detail/' + ui.item.value;
                } else {
                    window.location.href = ADMIN_URL + 'customer/view/' + ui.item.data;
                }
            }
            // console.log('you selected ' + suggestion.id + ' which has data' + suggestion.text);
            // $('#search_order_id').val(ui.item.label); // display the selected text
            //$('#employeeid').val(ui.item.value); // save selected id to input
            return false;
        }
    });
    $(document).on("click", ".on_unhold_btn", function (e) {
        e.preventDefault();
        var href = $(this).attr('data-href');
        if (href != '') {
            bootbox.confirm({
                message: "Are you sure want to resume order?",
                buttons: {
                    confirm: {
                        label: 'Yes',
                    },
                    cancel: {
                        label: 'No',
                    }
                },
                callback: function (result) {
                    if (result) {
                        $.ajax({
                            type: "post",
                            url: href,
                            data: "",
                            success: function (response) {
                                if ($.trim(response) == "TRUE") {
                                    window.location.reload();
                                    toastr.success('Order Resumed.', 'Success!');
                                } else {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            }
                        });
                    }
                }
            });
        }
    });
    $(document).on("click", ".generate-login-link-cls", function (e) {
        e.preventDefault();
        var href = $(this).attr('data-href');
        if (href != '') {
//            bootbox.confirm({
//                message: "Are you sure want to generate login link?",
//                buttons: {
//                    confirm: {
//                        label: 'Yes',
//                    },
//                    cancel: {
//                        label: 'No',
//                    }
//                },
//                callback: function (result) {
//                    if (result) {
            $.ajax({
                type: "post",
                url: href,
                async: false,
                data: "",
                success: function (response) {
                    if (response != "False") {
                        bootbox.alert({
                            message: response,
                            callback: function () {
                                copyToClipboard(response);
                            }
                        }).init(function () {
//                            $('.btn.btn-primary').text('Copy');
                        });
                        toastr.success('Login link generated', 'Success!');
                    } else {
                        toastr.error('Something went wrong. Try again.', 'Error!');
                    }
                }
            });
//                    }
//                }
//            });
        }
    });

    function copyToClipboard(value) {
        var $temp = $("<input>");
        $("body").append($temp);
        $temp.val(value).select();
        document.execCommand("Copy");
        $temp.remove();
    }
    $(document).on("click", ".on_hold_btn", function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        if (id != '') {
            bootbox.prompt({
                required: true, title: 'Remarks',
                buttons: {
                    confirm: {
                        label: 'Hold',
                        className: 'btn-outline-primary'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'btn-outline-danger'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed == null) {
                        return true;
                    }

                    $('.bootbox-input').css('border-color:#e5e5e5');
                    $('.error').hide();
                    $.post(ADMIN_URL + 'order/put_on_hold/' + id, {'hold_details': confirmed}, function (data) {
                        if ($.trim(data) == "TRUE") {
                            toastr.success('Order on hold.', 'Success!');
                            el.closest('tr').fadeOut(1500, function () {
                                $(this).closest('tr').remove();
                                $('#admin-new-order').DataTable().ajax.reload();
                                window.location.reload();
                            });
                        } else {
                            bootbox.alert('Something went wrong!');
                        }
                    });
                }
            });
        }

    });
    $(document).on('click', '.filter-cancel', function () {
        $('.filter-selectpicker .selectpicker').val('default').selectpicker('refresh');
    });
    $(document).on('click', '#image_edit_upload_btn', function () {
        key = $(this).attr('data-key');
        $(document).find('#v_edit_image_' + key).trigger('click');
    });
    $(document).on('click', '.chat-link', function () {
        $(".chat_noti_alert").addClass('hide');
    });
    $(document).on('change', '.v_edit_image', function () {
        var names = [];
        var html = '';
        for (var i = 0; i < $(this).get(0).files.length; ++i) {
            var file = $(this).get(0).files[i];
            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                var fileId = 'file' + editfileIdCounter;
                var filename = file.name;
                editattachmentFiles.push({
                    id: fileId,
                    file: file
                });
                editfileIdCounter++;
                //console.log(filename);
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.fileName = file.name;
                reader.fileId = fileId;
                reader.onload = function (e) {
                    var html = '<div class="att-img-preview margin-top-5"><img src="' + e.target.result + '" style="display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;"><span class="attach-img-name ml-1">' + e.target.fileName + '</span><a href="javascipt:void(0);" class="remove-edit-attach-img ml-4" id="' + e.target.fileId + '" data-fileid="' + e.target.fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a>';
                    $(document).find("#v_edit_image_preview").append(html);
                }
                reader.readAsDataURL(file);
                var count = parseInt(key) + 1;
                $('.file-edit-input-button').append('<input name="v_image[]" id="v_edit_image_' + count + '" type="file" class="hide v_edit_image" multiple="" />');
                $(document).find("#image_edit_upload_btn").attr('data-key', count);
            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $("#login_img_preview").empty();
                $('#v_banner_image').val('');
                return false;
            }
//names.push($(this).get(0).files[i].name);
        }
    });
    $(this).on("click", ".remove-edit-attach-img", function (e) {
        e.preventDefault();
        var fileId = $(this).parent().children("a").data("fileid");
        for (var i = 0; i < editattachmentFiles.length; ++i) {
            if (editattachmentFiles[i].id === fileId) {
                editattachmentFiles.splice(i, 1);
            }
        }

        $(this).parent().remove();
    });
    $(this).on("click", ".remove-edit-active-img", function (e) {
        e.preventDefault();
        var fileId = $(this).parent().children("a").data("fileid");
        for (var i = 0; i < editActiveattachmentFiles.length; ++i) {
            if (editActiveattachmentFiles[i].id === fileId) {
                editActiveattachmentFiles.splice(i, 1);
            }
        }

        $(this).parent().remove();
    });
    $(document).on('click', '#image_active_edit_upload_btn', function () {
        key = $(this).attr('data-key');
        $(document).find('#v_edit_active_image_' + key).trigger('click');
    });
    $(document).on('change', '.v_edit_active_image', function () {
        var names = [];
        var html = '';
        for (var i = 0; i < $(this).get(0).files.length; ++i) {
            var file = $(this).get(0).files[i];
            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                var fileId = 'file' + editActivefileIdCounter;
                var filename = file.name;
                editActiveattachmentFiles.push({
                    id: fileId,
                    file: file
                });
                editActivefileIdCounter++;
                //console.log(filename);
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.fileName = file.name;
                reader.fileId = fileId;
                reader.onload = function (e) {
                    var html = '<div class="att-img-preview margin-top-5"><img src="' + e.target.result + '" style="background-color: #000;display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;"><span class="attach-img-name ml-1">' + e.target.fileName + '</span><a href="javascipt:void(0);" class="remove-edit-active-img ml-4" id="' + e.target.fileId + '" data-fileid="' + e.target.fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a>';
                    $(document).find("#v_active_edit_image_preview").append(html);
                }
                reader.readAsDataURL(file);
                var count = parseInt(key) + 1;
                $('.file-edit-active-input-button').append('<input name="v_edit_active_image[]" id="v_edit_active_image_' + count + '" type="file" class="hide v_edit_active_image" multiple="" />');
                $(document).find("#image_active_edit_upload_btn").attr('data-key', count);
            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $("#login_img_preview").empty();
                $('#v_banner_image').val('');
                return false;
            }
//names.push($(this).get(0).files[i].name);
        }
    });
    $(document).on('click', '.add_main_banner_btn_div', function () {
        var div_id = $(this).parents('.sample_body').attr('data-value');
        var num = parseInt(div_id) + 1;
        var html = '<div class="form-group btn_body button-info" data-value="' + num + '" id="sample_body_' + num + '"><div class="row align-items-center">\
                        <div class="col">\
                            <input type="text" class="form-control form-control-sm input-icon alpha main_banner_btn" name="main_banner_btn[]" id="main_banner_btn_' + num + '" placeholder="Button Name">\
                        </div>\
                        <div class="col">\
                            <input type="text" class="form-control form-control-sm input-icon main_banner_btn_link" name="main_banner_btn_link[]" id="main_banner_btn_link_' + num + '" placeholder="Button link">\
                        </div>\
                        <div class="col-md-1">\
                            <a class="remove_main_banner_btn_div" href="javascript:void(0)" id="add_designed_sample_image_div_1"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"></path></svg></a>\
                        </div>\
                    </div></div>';
        $('.sample_div').append(html);
        $(this).parents('.sample_body').attr('data-value', num);
        //$('#upload_files_btn_' + div_id).remove();
        //$('#add_designed_sample_image_div_' + div_id).remove();

    });
    $(this).on("click", ".remove_main_banner_btn_div", function (e) {
        e.preventDefault();
        //var fileId = $(this).parent().data("data-value");
        // for (var i = 0; i < activeFiles.length; ++i) {
        //     if (activeFiles[i].id === fileId) {
        //         activeFiles.splice(i, 1);
        //     }
        // }

        $(this).parent().parent().parent().remove();
    });
    $(this).on("click", ".remove_sample_image_div", function (e) {
        e.preventDefault();
        var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
        var total = parseInt(total_id) - 1;
        $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
        $(this).parent().parent().remove();
    });
    $(this).on("click", ".remove_designer_image_div", function (e) {
        e.preventDefault();
        var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
        var total = parseInt(total_id) - 1;
        $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
        $(this).parent().parent().remove();
    });
    $(this).on("click", ".remove_quotation_image_div", function (e) {
        e.preventDefault();
        var total_id = $(this).parents('.quotation_body').parents('.quotation_div').attr('data-total');
        var total = parseInt(total_id) - 1;
        $(this).parents('.quotation_body').parents('.quotation_div').attr('data-total', total);
        $(this).parent().parent().remove();
    });
    $(this).on("click", ".remove_designed_designer_image_div", function (e) {
        e.preventDefault();
        var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
        var total = parseInt(total_id) - 1;
        $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
        $(this).parent().parent().remove();
    });
    $(this).on("click", ".remove_designed_sample_image_div", function (e) {
        e.preventDefault();
        var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
        var total = parseInt(total_id) - 1;
        $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
        $(this).parent().parent().remove();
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
    $(this).on("click", ".remove_promocode", function (e) {
        var url = $(this).data('href');
        // var id = $(this).data('id');
        bootbox.confirm({
            message: "Are you sure want to remove promocode?",
            buttons: {
                confirm: {
                    label: 'Yes',
                },
                cancel: {
                    label: 'No',
                }
            },
            callback: function (result) {
                if (result) {
                    $.ajax({
                        type: "get",
                        url: url,
                        data: "",
                        success: function (response) {
                            if ($.trim(response) == "TRUE") {
                                toastr.success('Promocode removed.', 'Success!');
                            } else {
                                toastr.error('Something went wrong. Try again.', 'Error!');
                            }
                        }
                    });
                }
            }
        });
    });
    $(this).on("click", ".add_promocode", function (e) {
        var url = $(this).data('href');
        $('#add_promocode_table').modal('show');
    });
    $("#frmAddPromocode").submit(function () {
        var url = $("#frmAddPromocode").attr("action");
        var formData = new FormData($('#frmAddPromocode')[0]);
        if (form_valid("#frmAddPromocode")) {
            $('.add_promocode_loader').show();
            $.ajax({
                type: "post",
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                success: function (response) {
                    $('.add_promocode_loader').hide();
                    $('#add_promocode_table').modal('hide');
                    if ($.trim(response) == "TRUE") {
                        toastr.success('Promocode added.', 'Success!');
                    } else {
                        toastr.error('Something went wrong. Try again.', 'Error!');
                    }
                }
            });
        }
    });
    $(document).on('change', '.change_design_bg_status', function () {
        var url = $(this).data('href');
        var status = 0;
        var btn = $(this);
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        $.post(url, {'status': status}, function (data) {
            if ($.trim(data) == 'FALSE') {
                toastr.error('Something went wrong. Try again.', 'Error!');
                if ($(btn).prop('checked')) {
                    $(btn).prop('checked', false);
                } else {
                    $(btn).prop('checked', true);
                }
            } else {
                toastr.success('Image Background Status changed for Customer.', 'Success!');
            }
        });
        $(btn).prop('checked', true);
    });
    $(document).on('change', '.change_upload_image_status', function () {
        var image_no = $(this).attr('rel');
        var url = $(this).data('href');
        var order_id = $(this).data('id');
        var image_type = $(this).data('type');
        var status = '';
        var vstatus = '';
        var btn = $(this);
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var flag = true;
        if (image_type == "sample" && status == 0) {
            var numberOfChecked = $('.sample_image_status:checked').length;
            if (numberOfChecked >= 1) {
                flag = true;
            } else {
                flag = false;
            }
        } else if (image_type == "digitized" && status == 0) {
            var numberOfChecked = $('.digitized_file_status:checked').length;
            if (numberOfChecked >= 1) {
                flag = true;
            } else {
                flag = false;
            }
        }
        if (flag) {
            bootbox.confirm('Are you sure you want to do this? ', function (confirmed) {
                if (confirmed) {
                    $.post(url, {'order_id': order_id, 'image_type': image_type, 'image_no': image_no, 'status': status}, function (data) {
                        if ($.trim(data) == 'FALSE') {
                            toastr.error('Something went wrong. Try again.', 'Error!');
                            if ($(btn).prop('checked')) {
                                $(btn).prop('checked', false);
                            } else {
                                $(btn).prop('checked', true);
                            }
                        } else {
                            toastr.success('Status changed.', 'Success!');
                        }
                    });
                    //return false;
                } else {
                    if ($(btn).prop('checked')) {
                        $(btn).prop('checked', false);
                    } else {
                        $(btn).prop('checked', true);
                    }

                }
            });
        } else {
            if (image_type == "sample") {
                toastr.error('You must have one sample image activated.', 'Error!');
            } else if (image_type == "digitized") {
                toastr.error('You must have one file activated.', 'Error!');
            }
            $(btn).prop('checked', true);
        }
    });
    $(document).on('change', '.change_digitizing_design_image_status', function () {
// event.preventDefault();
        var image_no = $(this).attr('rel');
        var url = $(this).data('href');
        var order_id = $(this).data('id');
        var image_type = $(this).data('type');
        var page = $(this).data('from');
        var status = '';
        var btn = $(this);
        var flag = true;
        if (page == 'edit') {
            if ($('.digitized_edit_status:checked').length == 0) {
                flag = false;
            }
            var numberOfChecked = $('.digitized_edit_status:checked').length;
            $('.digitized_edit_status:checked').prop('checked', false);
        } else {
            if ($('.digitized_table_status:checked').length == 0) {
                flag = false;
            }
            var numberOfChecked = $('.digitized_table_status:checked').length;
            // $('.digitized_table_status:checked').prop('checked', false);
        }
        $(this).prop('checked', true);
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }

        if (flag) {
            bootbox.confirm('Are you sure you want to do this? ', function (confirmed) {
                if (confirmed) {
                    $.post(url, {'order_id': order_id, 'image_type': image_type, 'image_no': image_no, 'status': status}, function (data) {
                        if ($.trim(data) == 'FALSE') {
                            toastr.error('Something went wrong. Try again.', 'Error!');
                            if ($(btn).prop('checked')) {
                                $(btn).prop('checked', false);
                            } else {
                                $(btn).prop('checked', true);
                            }
                        } else {
                            if ($(btn).prop('checked')) {
                                $(btn).prop('checked', false);
                            } else {
                                $(btn).prop('checked', true);
                            }
                            toastr.success('Status changed.', 'Success!');
                        }
                    });
                    if (page == 'edit') {
                        $('.digitized_edit_status:checked').prop('checked', false);
                    } else {
                        $('.digitized_table_status:checked').prop('checked', false);
                    }
//return false;
                } else {
                    if ($(btn).prop('checked')) {
                        $(btn).prop('checked', false);
                    } else {
                        $(btn).prop('checked', true);
                        console.log("called");
                    }
// $('.digitized_table_status:checked').prop('checked', false);
//                    if ($(btn).prop('checked')) {
//                        $(btn).prop('checked', false);
//                    } else {
//                        $(btn).prop('checked', true);
//                    }

                }
            });
        } else {
            /* toastr.error('You will be activate only one file at a time.', 'Error!');
             $(btn).prop('checked', false);*/
        }
    });
    $(document).on('click', '.mail_pdf', function (e) {
        e.preventDefault();
        var btn = $(this);
        //$(this).text('Sending...');
        var orderId = $(this).attr('data-id');
        var url = $(this).attr('data-url');
        $.ajax({
            type: "post",
            url: url,
            success: function (data) {
                if (data != '') {
                    //$(btn).html('<i class="fa fa-envelope"></i> Send Email');
                    $(document).find("#invoice_" + orderId).removeClass('hide');
                    if (data == 1) {
                        var file = 'time';
                    } else {
                        var file = 'times';
                    }
                    $(document).find("#invoice_" + orderId).text('(' + data + ' ' + file + ')');
                    toastr.success('Invoice sent.', 'Success!');
                } else {
                    toastr.error('Please try again later.', 'Error!');
                }
                return false;
            }
        });
    });
    function searchOrder() {
        var orderId = $(document).find('#search_order_id').val();
        if ($.trim(orderId) !== '') {
            $(document).find('#search_order_btn').attr('disabled', 'disabled');
            $.post(ADMIN_URL + 'search-order', {
                orderId: orderId
            }, function (data) {
                if ($.trim(data.status) == 'TRUE') {
                    window.location.href = data.url;
                } else if (data.status == 'NOT_FOUND') {
                    //$(document).find('#order_search_error').text('The order id not found.').removeClass('hide');
                    toastr.error('Order not found.', 'Error!');
                } else {
                    //$(document).find('#order_search_error').text('Something went wrong. Try again.').removeClass('hide');
                    toastr.error('Something went wrong. Try again.', 'Error!');
                }
                $(document).find('#search_order_btn').removeAttr('disabled');
            });
        } else {
            //$(document).find('#order_search_error').text('Please enter order Id.').removeClass('hide');
            toastr.error('Please enter order/customer Id', 'Error!');
        }
    }

    $(".fancybox-button").fancybox({
        groupAttr: 'data-rel',
        prevEffect: 'none',
        nextEffect: 'none',
        closeBtn: true,
        helpers: {
            title: {
                type: 'inside'
            }
        }
    });
    $(document).on('click', '.copy', function () {
        var $temp = $("<input>");
        $("body").append($temp);
        $temp.val($(this).data('url')).select();
        document.execCommand("Copy", false, null);
        $temp.remove();
    });
    $(document).on('click', '.copy-table', function () {
        var btn = $(this);
        $(document).find("#copy_text").text("Copying...");
        var url = $(this).data('url');
        $.ajax({
            type: "post",
            url: url,
            data: "",
            success: function (response) {
                //console.log(response);
                var $temp = $("<div id='copy_value'></div>");
                $(document).find("#right_table_detail").append($temp);
                $temp.html(response);
                var urlField = document.querySelector('#copy_value');
                window.getSelection().removeAllRanges();
                var range = document.createRange();
                range.selectNode(urlField);
                window.getSelection().addRange(range);
                document.execCommand("Copy", false, null);
                $(document).find("#copy_text").text("");
                $temp.remove();
            }
        });
    });
    $(document).on('click', '.open-login-confirmation-popup', function () {
        var url = $(this).attr('data-href');
        var username = $(this).attr('data-username');
        bootbox.confirm({
            message: "Are you sure want to log in as '" + username + "'?",
            buttons: {
                confirm: {
                    label: 'Yes',
                },
                cancel: {
                    label: 'No',
                }
            },
            callback: function (result) {
                if (result) {
                    window.open(url, '_blank');
                    //                    window.location.href = url
                }
            }
        });
    });
    $(document).on('click', '#password-reset-from-admin', function (e) {
        var id = $(this).attr('data-id');
        var username = $(this).attr('data-username');
        bootbox.confirm({
            message: "Are you sure want to sent password reset link to '" + username + "'?",
            buttons: {
                confirm: {
                    label: 'Yes',
                },
                cancel: {
                    label: 'No',
                }
            },
            callback: function (result) {
                if (result) {
                    $.ajax({
                        type: "POST",
                        url: ADMIN_URL + "customers/reset-password",
                        data: {'id': id},
                        success: function (response) {
                            if ($.trim(response) == "TRUE") {
                                $('#status_success').hide();
                                $('#reset_password_success').show();
                                $('#reset_password_error').hide();
                                toastr.success('Reset password link sent.', 'Success!');
                                setTimeout(function () {
                                    $("#reset_password_success").fadeOut(2000);
                                }, 4000);
                            } else {
                                $('#reset_password_success').hide();
                                $('#reset_password_error').show();
                                toastr.error('You have some errors. Please try after sometimes.', 'Error!');
                                setTimeout(function () {
                                    $("#reset_password_error").fadeOut(2000);
                                }, 4000);
                            }
                        }
                    });
                }
            }
        });
    });
    if ($('#CkEditor').length) {
        CKEDITOR.replace('CkEditor', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic']
                },
                {
                    name: 'paragraph',
                    groups: ['list', 'indent', 'blocks', 'align', 'bidi'],
                    items: ['-', 'Outdent', 'Indent', '-']
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink']
                },
            ]
        });
    }

    $(document).on('change', '#v_applique', function () {
        if ($(this).val() == 'Yes') {
            $('[name="v_applique_value"]').closest('.selectbox-group').removeClass('hide');
            $('[name="v_applique_value"]').addClass('required');
        } else {
            $('[name="v_applique_value"]').closest('.selectbox-group').addClass('hide');
            $('[name="v_applique_value"]').removeClass('required');
        }
    });
    if ($('#header_notification_bar').length > 0) {
        setTimeout(function () {
            getNotification(1);
        }, 2000);
    }

    if ($('#chat_notification_bar').length > 0) {
        getChatNotification(1);
        //        setTimeout(function () {
        //            getChatNotification(1);
        //        }, 2000);
    }

    if ($('#contact_notification_bar').length > 0) {
        getConatctNotification(1);
        //        setTimeout(function () {
        //            getConatctNotification(1);
        //        }, 2000);
    }

    if ($('#request_notification_bar').length > 0) {
        getRequestNotification(1);
        //        setTimeout(function () {
        //            getRequestNotification(1);
        //        }, 2000);
    }

    $(document).ajaxError(function (event, request, settings) {
        if (request.responseText === 'Unauthorized.') {
            window.location = SITE_URL;
        }
    });
    setTimeout(function () {
        $(".alert-success").fadeOut(3000);
    }, 4000);
    if ($(window).height() > 900) {
        $("#main-content").attr('style', "min-height: " + (eval($(window).height()) - 95) + "px");
    }
    if ($("#sidebar").height() > $("#main-content").height()) {
        $("#main-content").attr('style', "min-height: " + ($("#sidebar").height() + 50) + "px");
    }

    $(document).on('click', "input[type=checkbox]", function () {
        if ($(this).is(':checked')) {
            $(this).parent().addClass('checked');
            $(this).attr('checked', 'checked');
        } else {
            $(this).removeAttr('checked');
            $(this).parent().removeClass('checked');
        }
    });
    handleUniform();
    $(document).on('change', '#import-excel-file', function () {
        $('#import-excel').trigger('submit');
    });
    $(document).on("click", "#delete_record", function () {
        var url = $(this).attr('delete-url');
        var arrId = $(this).attr('rel');
        var deleteMsg = $(this).attr('delete-msg');
        if (deleteMsg == undefined) {
            deleteMsg = "";
        }
        var el = $(this);
        if (arrId != '') {
            bootbox.prompt({
                required: true, title: 'Are you sure you want to delete this record? please give remark. ' + deleteMsg,
                buttons: {
                    confirm: {
                        label: 'Delete',
                        className: 'btn-outline-danger'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'btn-outline-primary'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed == null) {
                        return true;
                    }
                    if (confirmed.length < 1) {
                        // console.log('1');
                        $('.bootbox-input').css('border-color:red');
                        $('.bootbox-form').append('<p class="error" style="color:red">Please enter your remark here.</p>');
                        return false;
                        alert('Field is require');
                    } else {
                        $('.bootbox-input').css('border-color:#e5e5e5');
                        $('.error').hide();
                        $.get(url, {'cancel_remark': confirmed, 'remark_from': 'admin_remark'}, function (data) {
                            //alert(data);
                            if ($.trim(data) == "TRUE") {
                                toastr.success('Record deleted.', 'Success!');
                                el.closest('tr').fadeOut(1500, function () {
                                    $(this).closest('tr').remove();
                                    $('#datatable_ajax').DataTable().ajax.reload();
                                    /*  if($("#datatable_ajax tbody > tr").length <= 1) {
                                     $(".filter-submit").trigger( "click" );
                                     $('#datatable_ajax').DataTable().ajax.reload();
                                     }*/
                                });
                            } else {
                                var data = JSON.parse(data);
                                if (data.status == 'DELETE_ERROR') {
                                    bootbox.alert($.trim(data.error_message));
                                }

                            }
                        });
                        console.log(confirmed);
                    }
                }
            });
        }
    });
    $(document).on("click", "#delete_application", function () {
        var url = $(this).attr('delete-url');
        var arrId = $(this).attr('rel');
        var deleteMsg = $(this).attr('delete-msg');
        if (deleteMsg == undefined) {
            deleteMsg = "";
        }
        var hasViewClass = false;
        if ($(this).hasClass('delete_view')) {
            hasViewClass = true;
        }
        var el = $(this);
        if (arrId != '') {
            bootbox.confirm({
                message: 'Are you sure you want to delete this record?' + deleteMsg,
                buttons: {
                    confirm: {
                        label: 'Delete',
                        className: 'btn-outline-danger'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'btn-outline-primary'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed) {
                        $.get(url, function (data) {
                            //alert(data);
                            if ($.trim(data) == "TRUE") {
                                var record = (typeof $('input[name=for]').val() != 'undefined') ? $('input[name=for]').val() : 'Record';
                                toastr.success(record + ' deleted.', 'Success!');
                                if (hasViewClass) {
                                    window.location.href = document.referrer;
                                } else {
                                    el.closest('tr').fadeOut(1500, function () {
                                        $(this).closest('tr').remove();
                                        $('#datatable_ajax').DataTable().ajax.reload();
                                        $('#promocode_ajax').DataTable().ajax.reload();
                                    });
                                }
                            } else if ($.trim(data.message) == "TRUE") {
                                var record = (typeof $('input[name=for]').val() != 'undefined') ? $('input[name=for]').val() : 'Record';
                                toastr.success(record + ' deleted.', 'Success!');
                                if (data.default_count >= 2) {
                                    $(".default_form_text").removeClass('hide');
                                    $(".default_form").addClass('hide');
                                } else {
                                    $(".default_form_text").addClass('hide');
                                    $(".default_form").removeClass('hide');
                                }
                                el.closest('tr').fadeOut(1500, function () {
                                    $(this).closest('tr').remove();
                                    $('#datatable_ajax').DataTable().ajax.reload();
                                });
                            } else if ($.trim(data.message) == "APPLICATION_TRUE") {
                                var record = (typeof $('input[name=for]').val() != 'undefined') ? $('input[name=for]').val() : 'Record';
                                toastr.success(record + ' deleted.', 'Success!');
                                el.closest('tr').fadeOut(1500, function () {
                                    $(this).closest('tr').remove();
                                    $('#datatable_ajax').DataTable().ajax.reload();
                                });
                                if (data.type == "Embroidery") {
                                    if ($("#add-form #sequence_div").length > 0) {
                                        $("#add-form #sequence_no option:last").remove();
                                        $("#add-form #sequence_div .selectpicker").selectpicker('refresh')
                                    }
                                }

                            } else if ($.trim(data.message) == "MESSAGE_TRUE") {
                                var record = (typeof $('input[name=for]').val() != 'undefined') ? $('input[name=for]').val() : 'Record';
                                toastr.success(record + ' deleted.', 'Success!');
                                el.closest('tr').fadeOut(1500, function () {
                                    $(this).closest('tr').remove();
                                    $('#datatable_ajax').DataTable().ajax.reload();
                                });
                                if (data.type == "Message") {
                                    if ($("#add-form #message_sequence_div").length > 0) {
                                        $("#add-form #message_sequence_no option:last").remove();
                                        $("#add-form #message_sequence_div .selectpicker").selectpicker('refresh')
                                    }
                                }

                            } else {
                                var data = JSON.parse(data);
                                if (data.status == 'DELETE_ERROR') {
                                    bootbox.alert($.trim(data.error_message));
                                }

                            }
                        });
                    }
                }
            });
        }
    });
    $(document).on('click', '.restore_customer', function () {
        var url = $(this).attr('data-url');
        var hasViewClass = false;
        if ($(this).hasClass('archive_view')) {
            hasViewClass = true;
        }
        if (typeof url !== 'undefined') {
            var el = $(this);
            bootbox.confirm({
                message: "Are you sure want to restore this customer?",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'btn-outline-primary'
                    },
                    cancel: {
                        label: 'No',
                        className: 'btn-outline-danger'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed) {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            success: function (data) {
                                if ($.trim(data) == "TRUE") {
                                    toastr.success('Customer restored.', 'Success!');
                                    if (hasViewClass) {
                                        window.location.href = document.referrer;
                                    } else {
                                        el.closest('tr').fadeOut(1500, function () {
                                            el.closest('tr').remove();
                                            $('#datatable_ajax').DataTable().ajax.reload();
                                        });
                                    }
                                } else {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            }
                        });
                    }
                }
            });
        } else {
            toastr.error('Something went wrong. Try again.', 'Error!');
        }
    });
    $(document).on('click', '.archive_customer', function () {
        var url = $(this).attr('data-url');
        var hasViewClass = false;
        if ($(this).hasClass('archive_view')) {
            hasViewClass = true;
        }
        if (typeof url !== 'undefined') {
            var el = $(this);
            bootbox.confirm({
                message: "Are you sure want to archive this customer?",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'btn-outline-primary'
                    },
                    cancel: {
                        label: 'No',
                        className: 'btn-outline-danger'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed) {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            success: function (data) {
                                if ($.trim(data) == "TRUE") {
                                    toastr.success('Customer archived.', 'Success!');
                                    if (hasViewClass) {
                                        window.location.href = document.referrer;
                                    } else {
                                        el.closest('tr').fadeOut(1500, function () {
                                            el.closest('tr').remove();
                                            $('#datatable_ajax').DataTable().ajax.reload();
                                        });
                                    }
                                } else {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            }
                        });
                    }
                }
            });
        } else {
            toastr.error('Something went wrong. Try again.', 'Error!');
        }
    });
    $(document).on('click', '.restore_archive_order', function () {
        var url = $(this).attr('data-url');
        var hasViewClass = false;
        if ($(this).hasClass('archive_view')) {
            hasViewClass = true;
        }
        if (typeof url !== 'undefined') {
            var el = $(this);
            bootbox.confirm({
                message: "Are you sure want to restore this archived order?",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'btn-outline-primary'
                    },
                    cancel: {
                        label: 'No',
                        className: 'btn-outline-danger'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed) {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            success: function (data) {
                                if ($.trim(data) == "TRUE") {
                                    toastr.success('Archived order restored.', 'Success!');
                                    if (hasViewClass) {
                                        window.location.href = document.referrer;
                                    } else {
                                        el.closest('tr').fadeOut(1500, function () {
                                            el.closest('tr').remove();
                                            $('#datatable_ajax').DataTable().ajax.reload();
                                        });
                                    }
                                } else {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            }
                        });
                    }
                }
            });
        } else {
            toastr.error('Something went wrong. Try again.', 'Error!');
        }
    });
    $(document).on('click', '.archive_order', function () {
        var url = $(this).attr('data-url');
        var hasViewClass = false;
        if ($(this).hasClass('archive_view')) {
            hasViewClass = true;
        }
        if (typeof url !== 'undefined') {
            var el = $(this);
            bootbox.confirm({
                message: "Are you sure want to archive this order?",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'btn-outline-primary'
                    },
                    cancel: {
                        label: 'No',
                        className: 'btn-outline-danger'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed) {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            success: function (data) {
                                if ($.trim(data) == "TRUE") {
                                    toastr.success('Order archived.', 'Success!');
                                    if (hasViewClass) {
                                        window.location.href = document.referrer;
                                    } else {
                                        el.closest('tr').fadeOut(1500, function () {
                                            el.closest('tr').remove();
                                            $('#datatable_ajax').DataTable().ajax.reload();
                                        });
                                    }
                                } else {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            }
                        });
                    }
                }
            });
        } else {
            toastr.error('Something went wrong. Try again.', 'Error!');
        }
    });
    $(document).on('click', '.restore_archive_quote', function () {
        var url = $(this).attr('data-url');
        var hasViewClass = false;
        if ($(this).hasClass('archive_view')) {
            hasViewClass = true;
        }
        if (typeof url !== 'undefined') {
            var el = $(this);
            bootbox.confirm({
                message: "Are you sure want to restore this archived quote?",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'btn-outline-primary'
                    },
                    cancel: {
                        label: 'No',
                        className: 'btn-outline-danger'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed) {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            success: function (data) {
                                if ($.trim(data) == "TRUE") {
                                    toastr.success('Archived quote restored.', 'Success!');
                                    if (hasViewClass) {
                                        window.location.href = document.referrer;
                                    } else {
                                        el.closest('tr').fadeOut(1500, function () {
                                            el.closest('tr').remove();
                                            $('#datatable_ajax').DataTable().ajax.reload();
                                        });
                                    }
                                } else {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            }
                        });
                    }
                }
            });
        } else {
            toastr.error('Something went wrong. Try again.', 'Error!');
        }
    });
    $(document).on('click', '.archive_quote', function () {
        var url = $(this).attr('data-url');
        var hasViewClass = false;
        if ($(this).hasClass('archive_view')) {
            hasViewClass = true;
        }
        if (typeof url !== 'undefined') {
            var el = $(this);
            bootbox.confirm({
                message: "Are you sure want to archive this quote?",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'btn-outline-primary'
                    },
                    cancel: {
                        label: 'No',
                        className: 'btn-outline-danger'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed) {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            success: function (data) {
                                if ($.trim(data) == "TRUE") {
                                    toastr.success('Quote archived.', 'Success!');
                                    if (hasViewClass) {
                                        window.location.href = document.referrer;
                                    } else {
                                        el.closest('tr').fadeOut(1500, function () {
                                            el.closest('tr').remove();
                                            $('#datatable_ajax').DataTable().ajax.reload();
                                        });
                                    }
                                } else {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            }
                        });
                    }
                }
            });
        } else {
            toastr.error('Something went wrong. Try again.', 'Error!');
        }
    });
    $(document).on('click', '#send_completed_email', function (e) {
        e.preventDefault();
        var btn = $(this);
        //$(this).text('Sending...');
        var orderId = $(this).attr('data-id');
        var url = $(this).attr('data-url');
        $.ajax({
            type: "get",
            url: url,
            success: function (data) {
                if ($.trim(data.message) == 'TRUE') {
                    if (data.count == 1) {
                        var file = 'time';
                    } else {
                        var file = 'times';
                    }
                    $(document).find("#completed_email_" + orderId).text('(' + data.count + ' ' + file + ')');
                    toastr.success('Completed email sent.', 'Success!');
                } else {
                    toastr.error('Please try again later.', 'Error!');
                }
                return false;
            }
        });
    });
    $(document).on("click", ".delete_multiple", function () {
        var url = $(this).attr('delete-url');
        var ids = [];
        $('input[name="delete_id[]"]:checked').each(function () {
            ids.push(this.value);
        });
        if (ids.length > 0) {
            bootbox.confirm({
                message: 'Are you sure you want to delete these records?',
                buttons: {
                    confirm: {
                        label: 'Delete',
                        className: 'btn-outline-danger'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'btn-outline-primary'
                    }
                },
                callback: function (confirmed) {
                    if (confirmed) {
                        $.post(url, {ids: ids}, function (data) {
                            //alert(data);
                            if ($.trim(data) == "TRUE") {
                                toastr.success('Records deleted.', 'Success!');
                                $.each(ids, function (index, value) {
                                    $(document).find('delete_' + value).closest('tr').fadeOut(1500, function () {
                                        $(this).closest('tr').remove();
                                    });
                                });
                                $('#datatable_ajax').DataTable().ajax.reload();
                            } else {
                                var data = JSON.parse(data);
                                if (data.status == 'DELETE_ERROR') {
                                    bootbox.alert($.trim(data.error_message));
                                }

                            }
                        });
                    }
                }
            });
        } else {
            return false;
        }
//var ids[] = $(document).find("input[name='delete_id[]']").val();
        console.log(ids);
        return false;
    });
    $(document).on("click", "#edit_application", function () {
        var url = $(this).attr('edit-url');
        var arrId = $(this).attr('rel');
        if (arrId != '') {

            $.get(url, function (data) {
                $('#edit-form').html(data);
                $('#add-form').hide();
                $('#edit-form').show();
                $('.selectpicker').selectpicker('refresh');
                $(document).find(".d_starts_date").datepicker({
                    format: 'mm/dd/yyyy',
                    autoclose: true,
                    todayHighlight: true,
                }).on('changeDate', function (selected) {
                    var startDate = new Date(selected.date.valueOf());
                    $('.d_expiry_date').datepicker('setStartDate', startDate);
                    $('.d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
                }).on('clearDate', function (selected) {
                    $('.d_expiry_date').datepicker('setStartDate', null);
                });
                $(document).find(".d_expiry_date").datepicker({
                    format: 'mm/dd/yyyy',
                    autoclose: true,
                    todayHighlight: true,
                    startDate: new Date($(".d_starts_date").val()),
                }).on('changeDate', function (selected) {
                    var endDate = new Date(selected.date.valueOf());
                    $('.d_starts_date').datepicker('setEndDate', endDate);
                    $('.d_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
                }).on('clearDate', function (selected) {
                    $('.d_starts_date').datepicker('setEndDate', null);
                });
            });
        }
//alert();
    });
    $(document).on("click", "#restore_record", function () {
        var url = $(this).attr('restore-url');
        var arrId = $(this).attr('rel');
        var restoreMsg = $(this).attr('restore-msg');
        if (restoreMsg == undefined) {
            restoreMsg = "";
        }
        var el = $(this);
        if (arrId != '') {
            bootbox.confirm('Are you sure you want to Restore this record? ' + restoreMsg, function (confirmed) {
                if (confirmed) {
                    $.get(url, function (data) {
//alert(data);
                        if ($.trim(data) == "TRUE") {
                            toastr.success('Record Restored.', 'Success!');
                            el.closest('tr').fadeOut(1500, function () {
                                $(this).closest('tr').remove();
                                $('#datatable_ajax').DataTable().ajax.reload();
                                /*  if($("#datatable_ajax tbody > tr").length <= 1) {
                                 $(".filter-submit").trigger( "click" );
                                 $('#datatable_ajax').DataTable().ajax.reload();
                                 }*/
                            });
                        } else {
                            var data = JSON.parse(data);
                            if (data.status == 'DELETE_ERROR') {
                                bootbox.alert($.trim(data.error_message));
                            }
                        }
                    });
                }
            });
        }
    });
    $(document).on("click", "#change_status", function () {
        var url = $(this).attr('change-url');
        var id = $(this).attr('data-id');
        var value = $(this).attr('rel');
        var el = $(this);
        if (id != '') {
            if (value == 'Active') {
                var message = 'Inactive';
                var change_val = 'Inactive';
            } else if (value == 'Inactive') {
                var message = 'Active';
                var change_val = 'Active';
            }
            bootbox.confirm("Are you sure that you want to " + message + " this record?", function (confirmed) {
                if (confirmed) {
                    $.post(url, {
                        id: id,
                        status: change_val
                    }, function (result) {
                        if ($.trim(result) == 'TRUE') {
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else if (result == 'status_count') {
                            bootbox.alert("Maximum 3 records can be set 'active' at a time. Please set status to 'inactive' to any active record in order to 'active' this record.");
                        }
                    });
                }
            });
        }
    });
    $(document).on("click", ".back_table", function () {
        if ($(".edit-record").length > 0) {
            if (!confirm('Updated information will discarded. Are you sure you want to continue?')) {
                return false;
            }
        }
        $('#widget-view-inner-content').fadeOut(500, function () {
            $('#widget-body-inner-content').fadeIn(500);
            $('#widget-view-inner-content').removeClass('edit-record');
            $('#widget-view-inner-content').removeClass('view-record');
            $('#widget-view-inner-content').html("");
        });
        return true;
    });
    $("#frmEdit").submit(function () {
        $('.spinner-add-edit-form').show();
        var form = $("#frmEdit");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#v_cms_content').length > 0) {
            CKEDITOR.instances.v_cms_content.updateElement();
            $('#v_cms_content').val(CKEDITOR.instances['v_cms_content'].getData());
        }
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }

        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }

        if ($('#t_full_description').length > 0) {
            CKEDITOR.instances.t_full_description.updateElement();
            $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
        }
        if ($('#t_terms_conditions').length > 0) {
            CKEDITOR.instances.t_terms_conditions.updateElement();
            $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
        }
        if ($('#t_check_in_information').length > 0) {
            CKEDITOR.instances.t_check_in_information.updateElement();
            $('#t_check_in_information').val(CKEDITOR.instances['t_check_in_information'].getData());
        }

        if (form_valid("#frmEdit")) {
            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEdit')[0]);
            if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                    formData.append("v_application_images[]", attachmentFiles[i].file);
                }
//attachmentFiles = [];
            }
            if (typeof activeFiles !== 'undefined' && activeFiles.length > 0) {
                for (var i = 0, len = activeFiles.length; i < len; i++) {
                    formData.append("v_activeFiles[]", activeFiles[i].file);
                }
//activeFiles = [];
            }
            if (typeof attachmentFilesStatus !== 'undefined' && attachmentFilesStatus.length > 0) {
                if ($('.design_jq_change').length > 0) {
                    $('.design_jq_change').each(function (i, obj) {
                        var status = '';
                        if ($(obj).is(":checked")) {
                            attachmentFilesStatus[i].status = '1';
                        } else {
                            attachmentFilesStatus[i].status = '0';
                        }
                    });
                }
                for (var i = 0, len = attachmentFilesStatus.length; i < len; i++) {
                    formData.append("digitizing_status[]", attachmentFilesStatus[i].status);
                }


//activeFiles = [];
            }

            if ($('.change_digitizing_edit_status').length > 0) {
                $('.change_digitizing_edit_status').each(function (i, obj) {
                    var status = '';
                    if ($(obj).is(":checked")) {
                        status = '1';
                    } else {
                        status = '0';
                    }

                    formData.append("digitizing_status_edit[]", status);
                });
            }

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEdit").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    $('.spinner-add-edit-form').hide();
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function () {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            $("html, body").animate({
                                scrollTop: 0
                            }, 600);
                            $('.spinner-add-edit-form').hide();
                            toastr.success($('input[name=for]').val() + ' edited.', 'Success!');
                            setTimeout(function () {
                                window.location.href = $("#redirect_url").val();
                            }, 3000);
                            //window.location.href = $("#redirect_url").val();
                            /*$('#frmAdd_new').trigger("reset");
                             $('#edit-form').hide();
                             $('#add-form').show();
                             toastr.success('User edited successfully.', 'Success!');
                             $('#datatable_ajax').DataTable().ajax.reload();*/
                        } else {
                            //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('#add-form').show();
                            toastr.success('User updated.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                    } else {
                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(document).find(".validate_error").remove();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#frmEdit #' + key).closest('.form-group').addClass('has-error');
                                $('#frmEdit #' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#frmEdit #' + key).after('<span id="' + key + '_error" class="help-block help-block-error validate_error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Something went wrong.', 'error!');
                        $('.spinner-add-edit-form').hide();
                    }
                }
            });
        } else {
            $('.spinner-add-edit-form').hide();
            save_and_continue_flag = false;
        }
        return false;
    });
    $("#frmEditSampling").submit(function () {
        var form = $("#frmEditSampling");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#v_cms_content').length > 0) {
            CKEDITOR.instances.v_cms_content.updateElement();
            $('#v_cms_content').val(CKEDITOR.instances['v_cms_content'].getData());
        }
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }

        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }

        if ($('#t_full_description').length > 0) {
            CKEDITOR.instances.t_full_description.updateElement();
            $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
        }
        if ($('#t_terms_conditions').length > 0) {
            CKEDITOR.instances.t_terms_conditions.updateElement();
            $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
        }
        if ($('#t_check_in_information').length > 0) {
            CKEDITOR.instances.t_check_in_information.updateElement();
            $('#t_check_in_information').val(CKEDITOR.instances['t_check_in_information'].getData());
        }

        if (form_valid("#frmEditSampling")) {
            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEditSampling')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEditSampling").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function () {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            $('.spinner-add-edit-form').hide();
                            toastr.success($('input[name=for]').val() + ' updated.', 'Success!');
                            setTimeout(function () {
                                window.location.href = $("#redirect_url").val();
                            }, 4000);
                        } else {
                            window.location = strstr($("#frmEditSampling").attr("action"), '/edit/', true);
                        }
                    } else {
                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(document).find(".validate_error").remove();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#frmEdit #' + key).closest('.form-group').addClass('has-error');
                                $('#frmEdit #' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#frmEdit #' + key).after('<span id="' + key + '_error" class="help-block help-block-error validate_error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Something went wrong.', 'error!');
                        $('.spinner-add-edit-form').hide();
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
    $("#frmEditDesign").submit(function () {
        var form = $("#frmEditDesign");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#v_cms_content').length > 0) {
            CKEDITOR.instances.v_cms_content.updateElement();
            $('#v_cms_content').val(CKEDITOR.instances['v_cms_content'].getData());
        }
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }

        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }

        if ($('#t_full_description').length > 0) {
            CKEDITOR.instances.t_full_description.updateElement();
            $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
        }
        if ($('#t_terms_conditions').length > 0) {
            CKEDITOR.instances.t_terms_conditions.updateElement();
            $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
        }
        if ($('#t_check_in_information').length > 0) {
            CKEDITOR.instances.t_check_in_information.updateElement();
            $('#t_check_in_information').val(CKEDITOR.instances['t_check_in_information'].getData());
        }

        if (form_valid("#frmEditDesign")) {
            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEditDesign')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEditDesign").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function () {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            $('.spinner-add-edit-form').hide();
                            toastr.success($('input[name=for]').val() + ' updated.', 'Success!');
                            setTimeout(function () {
                                window.location.href = $("#redirect_url").val();
                            }, 4000);
                        } else {
                            window.location = strstr($("#frmEditDesign").attr("action"), '/edit/', true);
                        }
                    } else {
                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(document).find(".validate_error").remove();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#frmEdit #' + key).closest('.form-group').addClass('has-error');
                                $('#frmEdit #' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#frmEdit #' + key).after('<span id="' + key + '_error" class="help-block help-block-error validate_error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Something went wrong.', 'error!');
                        $('.spinner-add-edit-form').hide();
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
    var save_and_continue_flag = false;
    $("#frmAddNewSubmit").click(function () {
        save_and_continue_flag = true
    });
    $(document).on('click', ".remove", function () {
        del_id = $(this).attr('id1');
        $("#" + del_id).remove();
    });
    $("#frmAdd").submit(function () {
        $('.spinner-add-edit-form').show();
        var form = $("#frmAdd");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if (form_valid("#frmAdd")) {
            $('.required_captcha').html("");
            jQuery('#g-recaptcha-response').val('');
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            if ($('#image_val img').prop('src') != undefined && $('#image_val img').prop('src') != '') {
                $('#v_logo_val').val($('#image_val img').prop('src'));
            }
            if ($('#t_full_description').length > 0) {
                CKEDITOR.instances.t_full_description.updateElement();
                $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
            }
            if ($('#t_terms_conditions').length > 0) {
                CKEDITOR.instances.t_terms_conditions.updateElement();
                $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
            }
// var send_data = $("#frmAdd").serialize();
            var formData = new FormData($('#frmAdd')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmAdd").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        $('#d_error').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            window.location.href = window.location.href;
                        } else {
                            save_and_continue_flag = false;
                            window.location.href = (window.location.href).replace('/add', '');
                        }
                    } else if ($.trim(data) == 'TRUE') {
                        $('#d_error').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            window.location.href = window.location.href;
                        } else {
                            save_and_continue_flag = false;
                            window.location.href = (window.location.href).replace('/add-multiple', '');
                        }
                    } else {
                        $('.spinner-add-edit-form').hide();
                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#frmAdd #' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#' + key).after('<span id="' + key + '_error" class="help-block help-block-error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                    }
                }
            });
        } else {
            $('.spinner-add-edit-form').hide();
            save_and_continue_flag = false;
        }
        return false;
    });
    $("#frmAddSampling").submit(function () {
        var form = $("#frmAddSampling");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if (form_valid("#frmAddSampling")) {
            $('.required_captcha').html("");
            jQuery('#g-recaptcha-response').val('');
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            if ($('#image_val img').prop('src') != undefined && $('#image_val img').prop('src') != '') {
                $('#v_logo_val').val($('#image_val img').prop('src'));
            }
            if ($('#t_full_description').length > 0) {
                CKEDITOR.instances.t_full_description.updateElement();
                $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
            }
            if ($('#t_terms_conditions').length > 0) {
                CKEDITOR.instances.t_terms_conditions.updateElement();
                $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
            }
// var send_data = $("#frmAdd").serialize();
            var formData = new FormData($('#frmAddSampling')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmAddSampling").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        $('#d_error').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            window.location.href = window.location.href;
                        } else {
                            save_and_continue_flag = false;
                            window.location.href = (window.location.href).replace('/add', '');
                        }
                    } else if ($.trim(data) == 'TRUE') {
                        $('#d_error').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            window.location.href = window.location.href;
                        } else {
                            save_and_continue_flag = false;
                            window.location.href = (window.location.href).replace('/add-multiple', '');
                        }
                    } else {

                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#frmAdd #' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#' + key).after('<span id="' + key + '_error" class="help-block help-block-error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
    $("#frmAddDesign").submit(function () {
        var form = $("#frmAddDesign");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if (form_valid("#frmAddDesign")) {
            $('.required_captcha').html("");
            jQuery('#g-recaptcha-response').val('');
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            if ($('#image_val img').prop('src') != undefined && $('#image_val img').prop('src') != '') {
                $('#v_logo_val').val($('#image_val img').prop('src'));
            }
            if ($('#t_full_description').length > 0) {
                CKEDITOR.instances.t_full_description.updateElement();
                $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
            }
            if ($('#t_terms_conditions').length > 0) {
                CKEDITOR.instances.t_terms_conditions.updateElement();
                $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
            }
// var send_data = $("#frmAdd").serialize();
            var formData = new FormData($('#frmAddDesign')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmAddDesign").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        $('#d_error').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            window.location.href = window.location.href;
                        } else {
                            save_and_continue_flag = false;
                            window.location.href = (window.location.href).replace('/add', '');
                        }
                    } else if ($.trim(data) == 'TRUE') {
                        $('#d_error').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            window.location.href = window.location.href;
                        } else {
                            save_and_continue_flag = false;
                            window.location.href = (window.location.href).replace('/add-multiple', '');
                        }
                    } else {

                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#frmAdd #' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#' + key).after('<span id="' + key + '_error" class="help-block help-block-error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
    $("#frmAddMessage").submit(function () {
        var form = $("#frmAddMessage");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if (form_valid("#frmAddMessage")) {
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            // var send_data = $("#frmAdd").serialize();
            var formData = new FormData($('#frmAddMessage')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmAddMessage").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        $('#d_error').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            window.location.href = window.location.href;
                        } else {
                            save_and_continue_flag = false;
                            window.location.href = (window.location.href).replace('/add', '');
                        }
                    } else if ($.trim(data) == 'TRUE') {
                        $('#d_error').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            window.location.href = window.location.href;
                        } else {
                            save_and_continue_flag = false;
                            window.location.href = (window.location.href).replace('/add-default', '');
                        }
                    } else {
                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#' + key).after('<span id="' + key + '_error" class="help-block help-block-error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
    /*$("#frmAddDefaultMessage").submit(function () {
     var form = $("#frmAddDefaultMessage");
     form.find('.duplicate-error').hide();
     form.find(".form-group").removeClass('has-error');
     if (form_valid("#frmAddDefaultMessage")) {
     var curObj = $(this);
     curObj.find('button[type=submit]').attr('disabled', 'disabled');
     // var send_data = $("#frmAdd").serialize();
     var formData = new FormData($('#frmAddDefaultMessage')[0]);
     $.ajax({
     type: "POST",
     enctype: 'multipart/form-data',
     url: $("#frmAddDefaultMessage").attr("action"),
     data: formData,
     processData: false,
     contentType: false,
     cache: false,
     timeout: 600000,
     success: function (data) {
     curObj.find('button[type=submit]').removeAttr('disabled');
     if ($.trim(data) == '') {
     $('#d_error').hide();
     form.find('.alert-success').fadeOut(5000);
     form.find('.alert-danger').hide();
     $("html, body").animate({
     scrollTop: 0
     }, 600);
     if (save_and_continue_flag) {
     save_and_continue_flag = false;
     window.location.href = window.location.href;
     } else {
     save_and_continue_flag = false;
     window.location.href = (window.location.href).replace('/add', '');
     }
     } else if ($.trim(data) == 'TRUE') {
     $('#d_error').hide();
     form.find('.alert-success').fadeOut(5000);
     form.find('.alert-danger').hide();
     $("html, body").animate({
     scrollTop: 0
     }, 600);
     if (save_and_continue_flag) {
     save_and_continue_flag = false;
     window.location.href = window.location.href;
     } else {
     save_and_continue_flag = false;
     window.location.href = (window.location.href).replace('/add-default', '');
     }
     } else {
     form.find('.alert-success').hide();
     form.find('.alert-danger').show();
     $(data).each(function (i, val) {
     $.each(val, function (key, v) {
     $('#' + key).closest('.form-group').addClass('has-error');
     $('#' + key).after('<span id="' + key + '_error" class="help-block help-block-error">' + v + '</span>');
     });
     });
     if ($('.has-error .form-control').length > 0) {
     $('html, body').animate({
     scrollTop: $('.has-error .form-control').first().offset().top - 200
     }, 1000);
     $('.has-error .form-control').first().focus()
     }
     }
     }
     });
     } else {
     save_and_continue_flag = false;
     }
     return false;
     });*/
    $(document).on("click", "#reset_form", function () {
        $('#v_vector_img').val('');
        $('#banner_img_preview').attr('src', '').hide();
        $('#image_preview').attr('src', '').addClass('hide');
        $('#v_image').val('');
        $("#login_img_preview").empty();
        $("#SlugUrlLink").empty();
        $('#art_img_preview').empty();
        if ($('#v_description').length > 0) {
            CKEDITOR.instances.v_description.setData('');
        }
        $('#v_image_preview').empty();
        $("#image_active_preview").empty();
        $('#v_active_image_preview').empty();
        $(document).find('.selectpicker').selectpicker('refresh');
        $(document).find('.required').removeAttr('style');
        $(document).find('.help-block').remove();
        $(document).find('#frmAdd_new .form-group').removeClass('has-error');
        $(document).find('.duplicate-error').hide();
        $(document).find('.duplicate_name_error').hide();
        $('#frmAdd_new').trigger("reset");
        $(document).find('#add-form').show();
        $(document).find('#edit-form').hide();
        if ($("#login_image_trriger").length > 0) {
            $("#login_image_trriger").attr('data-key', '1');
            $(document).find('.v_banner_image').not(".required").remove();
            attachmentFiles = [];
            names = [];
        }
        if ($("#vector_file_input_trriger").length > 0) {
            $('#vector_file_input_trriger').attr('data-key', '1');
            $(document).find('.v_vector_img').not(".required").remove();
            attachmentFiles = [];
            names = [];
        }
        if ($("#application_file_input_trriger").length > 0) {
            $("#application_file_input_trriger").attr('data-key', '1');
            $(document).find('.v_image').not(':first').remove();
            attachmentFiles = [];
            activeFiles = [];
            names = [];
        }
        if ($("#application_active_file_input_trriger").length > 0) {
            $("#application_active_file_input_trriger").attr('data-key', '1');
            $(document).find('.v_active_image').not(':first').remove();
            attachmentFiles = [];
            activeFiles = [];
            active_names = [];
        }
    });
    $(document).on("click", ".reset_message_form", function () {
        $('#image_file').val('');
        $('#image_file_preview').attr('src', '').addClass('hide');
        $('#image_default_file').val('');
        $('#image_default_file_preview').attr('src', '').addClass('hide');
        $('#frmAddDefaultMessage').trigger("reset");
        $('#frmAdd_new').trigger("reset");
        $(document).find('.selectpicker').selectpicker('refresh');
        $(document).find('.required').removeAttr('style');
        $(document).find('.help-block').remove();
        $(document).find('#frmAdd_new .form-group').removeClass('has-error');
        $(document).find('.duplicate-error').hide();
        $(document).find('.duplicate_name_error').hide();
        $(document).find('#add-form').show();
        $(document).find('#edit-form').hide();
    });
    $("#frmAdd_new").submit(function () {
        var form = $("#frmAdd_new");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }
        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }
        if ($('#quiz_desc').length > 0) {
            CKEDITOR.instances.quiz_desc.updateElement();
            $('#quiz_desc').val(CKEDITOR.instances['quiz_desc'].getData());
        }
        if ($('#intro_desc').length > 0) {
            CKEDITOR.instances.intro_desc.updateElement();
            $('#intro_desc').val(CKEDITOR.instances['intro_desc'].getData());
        }

        if (form_valid("#frmAdd_new")) {
            $('.spinner-add-edit-form').show();
            $('.required_captcha').html("");
            jQuery('#g-recaptcha-response').val('');
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            if ($('#image_val img').prop('src') != undefined && $('#image_val img').prop('src') != '') {
                $('#v_logo_val').val($('#image_val img').prop('src'));
            }

            var formData = new FormData($('#frmAdd_new')[0]);
            if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                    formData.append("v_application_images[]", attachmentFiles[i].file);
                }
//attachmentFiles = [];
            }
            if (typeof activeFiles !== 'undefined' && activeFiles.length > 0) {
                for (var i = 0, len = activeFiles.length; i < len; i++) {
                    formData.append("v_activeFiles[]", activeFiles[i].file);
                }
//activeFiles = [];
            }
            if (typeof attachmentFilesStatus !== 'undefined' && attachmentFilesStatus.length > 0) {
                for (var i = 0, len = attachmentFilesStatus.length; i < len; i++) {
                    formData.append("digitizing_status[]", attachmentFilesStatus[i].status);
                }
//activeFiles = [];
            }
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmAdd_new").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {

                        $('#d_error').hide();
                        $('#status_error_new').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            //window.location.href = window.location.href;
                            $('#banner_img_preview').attr('src', '').hide();
                            $("#login_img_preview").empty();
                            $('#v_vector_img').val('');
                            $('#art_img_preview').empty();
                            $('#v_image_preview').empty();
                            $("#image_active_preview").empty();
                            $('#v_active_image_preview').empty();
                            $('#image_file_preview').attr('src', '').addClass('hide');
                            $('#image_preview').attr('src', '').addClass('hide');
                            if ($("#vector_file_input_trriger").length > 0) {
                                $('#vector_file_input_trriger').attr('data-key', '1');
                                $(document).find('.v_vector_img').not(".required").remove();
                                names = [];
                            }
                            if ($("#login_image_trriger").length > 0) {
                                $("#login_image_trriger").attr('data-key', '1');
                                $(document).find('.v_banner_image').not(".required").remove();
                                names = [];
                            }
                            if ($("#application_file_input_trriger").length > 0) {
                                $("#application_file_input_trriger").attr('data-key', '1');
                                $(document).find('.v_image').not(':first').remove();
                                names = [];
                            }
                            if ($("#application_active_file_input_trriger").length > 0) {
                                $("#application_active_file_input_trriger").attr('data-key', '1');
                                $(document).find('.v_active_image').not(':first').remove();
                                active_names = [];
                            }
                            if ($("#sequence_div").length > 0) {
                                if ($("#app_type").val() == "Embroidery") {
                                    var totalCount = $("#total_count").val();
                                    $("#total_count").val(parseInt(totalCount) + 1);
                                    $("#sequence_no").append('<option value="' + (parseInt(totalCount) + 1) + '">' + (parseInt(totalCount) + 1) + '</option>');
                                }
                                $('.sequence_div').removeClass('hide');
                                $("#sequence_no").addClass('required');
                            }
                            if ($("#message_sequence_div").length > 0) {
                                var totalCount = $("#total_count").val();
                                $("#total_count").val(parseInt(totalCount) + 1);
                                $("#sequence_no").append('<option value="' + (parseInt(totalCount) + 1) + '">' + (parseInt(totalCount) + 1) + '</option>');
                                $('.message_sequence_div').removeClass('hide');
                                //$("#sequence_no").addClass('required');
                            }
                            if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                                attachmentFiles = [];
                            }
                            if (typeof activeFiles !== 'undefined' && activeFiles.length > 0) {
                                activeFiles = [];
                            }
                            if (typeof attachmentFilesStatus !== 'undefined' && attachmentFilesStatus.length > 0) {
                                attachmentFilesStatus = [];
                            }
                            if ($("#main_banner_div").length > 0) {
                                $(".btn_body").not(':first').remove();
                                $(".sample_body").attr('data-value', '1');
                                if ($(".main_banner_div").is(":hidden")) {
                                    $(".main_banner_div").slideDown("slow");
                                } else {
                                    $(".main_banner_div").slideUp("slow");
                                }
                            }
                            $('#image_file').val('');
                            $('#frmAdd_new').trigger("reset");
                            $('.form-content').hide();
                            $('.selectpicker').selectpicker('refresh');
                            $("#SlugUrlLink").empty();
                            //CKEDITOR.instances.v_description.setData('');
                            toastr.success($('input[name=for]').val() + ' added.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                            var reloadId = $("#datatableId").val();
                            if (reloadId != undefined) {
                                $('#' + reloadId).DataTable().ajax.reload();
                            }
                        } else {
                            save_and_continue_flag = false;
                            //window.location.href = (window.location.href).replace('/add', '');
                            $('#banner_img_preview').attr('src', '').hide();
                            $("#login_img_preview").empty();
                            $('#v_vector_img').val('');
                            $('#art_img_preview').empty();
                            $('#v_image_preview').empty();
                            $('#v_active_image_preview').empty();
                            $("#image_active_preview").empty();
                            $('#image_file_preview').attr('src', '').addClass('hide');
                            $('#image_preview').attr('src', '').addClass('hide');
                            if ($("#vector_file_input_trriger").length > 0) {
                                $('#vector_file_input_trriger').attr('data-key', '1');
                                $(document).find('.v_vector_img').not(".required").remove();
                                names = [];
                            }
                            if ($("#login_image_trriger").length > 0) {
                                $("#login_image_trriger").attr('data-key', '1');
                                $(document).find('.v_banner_image').not(".required").remove();
                                names = [];
                            }
                            if ($("#application_file_input_trriger").length > 0) {
                                $("#application_file_input_trriger").attr('data-key', '1');
                                $(document).find('.v_image').not(':first').remove();
                                names = [];
                            }
                            if ($("#application_active_file_input_trriger").length > 0) {
                                $("#application_active_file_input_trriger").attr('data-key', '1');
                                $(document).find('.v_active_image').not(':first').remove();
                                active_names = [];
                            }
                            $('#image_file').val('');
                            if ($("#sequence_div").length > 0) {
                                if ($("#app_type").val() == "Embroidery") {
                                    var totalCount = $("#total_count").val();
                                    $("#total_count").val(parseInt(totalCount) + 1);
                                    $("#sequence_no").append('<option value="' + (parseInt(totalCount) + 1) + '">' + (parseInt(totalCount) + 1) + '</option>');
                                }
                                $('.sequence_div').removeClass('hide');
                                $("#sequence_no").addClass('required');
                            }
                            if ($("#message_sequence_div").length > 0) {
                                var totalCount = $("#total_count").val();
                                $("#total_count").val(parseInt(totalCount) + 1);
                                $("#sequence_no").append('<option value="' + (parseInt(totalCount) + 1) + '">' + (parseInt(totalCount) + 1) + '</option>');
                                $('.message_sequence_div').removeClass('hide');
                                //$("#sequence_no").addClass('required');
                            }
                            if ($("#main_banner_div").length > 0) {
                                $(".btn_body").not(':first').remove();
                                $(".sample_body").attr('data-value', '1');
                                if ($(".main_banner_div").is(":hidden")) {
                                    $(".main_banner_div").slideDown("slow");
                                } else {
                                    $(".main_banner_div").slideUp("slow");
                                }
                            }
                            if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                                attachmentFiles = [];
                            }
                            if (typeof activeFiles !== 'undefined' && activeFiles.length > 0) {
                                activeFiles = [];
                            }
                            $('#frmAdd_new').trigger("reset");
                            $('.form-content').hide();
                            $('.selectpicker').selectpicker('refresh');
                            $("#SlugUrlLink").empty();
                            //CKEDITOR.instances.v_description.setData('');
                            toastr.success($('input[name=for]').val() + ' added.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                            var reloadId = $("#datatableId").val();
                            if (reloadId != undefined) {
                                $('#' + reloadId).DataTable().ajax.reload();
                            }
                            /*var ids = $('.datatable').map(function () {
                             return $(this).attr('id');
                             });
                             $.each(ids, function (key, id) {
                             $('#'+id).DataTable().ajax.reload();
                             });*/
                        }
                        $('.spinner-add-edit-form').hide();
                    } else if (data.success == "valid_error") {
                        form.find('.duplicate_name_error').show();
                        $('.spinner-add-edit-form').hide();
                        $.each(data.errors, function (key, item) {
                            $('#' + key).closest('.form-group').addClass('has-error');
                            $('#error_' + key).show();
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                    } else if (data == 'PRICE_ALEREADY') {
                        toastr.error('Price already added.', 'error!');
                        $('.spinner-add-edit-form').hide();
                    } else if (data.success == "url") {
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        $('.spinner-add-edit-form').hide();
                        toastr.success($('input[name=for]').val() + ' added.', 'Success!');
                        setTimeout(function () {
                            window.location.href = data.redirect_url;
                        }, 3000);
                    } else {
                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(document).find(".validate_error").remove();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#' + key).after('<span id="' + key + '_error" class="help-block help-block-error validate_error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Something went wrong.', 'error!');
                        $('.spinner-add-edit-form').hide();
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
    $("#frmAddDefaultMessage").submit(function () {
        var form = $("#frmAddDefaultMessage");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }
        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }
        if ($('#quiz_desc').length > 0) {
            CKEDITOR.instances.quiz_desc.updateElement();
            $('#quiz_desc').val(CKEDITOR.instances['quiz_desc'].getData());
        }
        if ($('#intro_desc').length > 0) {
            CKEDITOR.instances.intro_desc.updateElement();
            $('#intro_desc').val(CKEDITOR.instances['intro_desc'].getData());
        }

        if (form_valid("#frmAddDefaultMessage")) {
            $('.spinner-add-edit-form').show();
            $('.required_captcha').html("");
            jQuery('#g-recaptcha-response').val('');
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            if ($('#image_val img').prop('src') != undefined && $('#image_val img').prop('src') != '') {
                $('#v_logo_val').val($('#image_val img').prop('src'));
            }

            var formData = new FormData($('#frmAddDefaultMessage')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmAddDefaultMessage").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {

                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data.message) == 'TRUE') {

                        $('#d_error').hide();
                        $('#status_error_new').hide();
                        form.find('.alert-success').fadeOut(5000);
                        form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        if (save_and_continue_flag) {
                            save_and_continue_flag = false;
                            //window.location.href = window.location.href;
                            $('#banner_img_preview').attr('src', '').hide();
                            $("#login_img_preview").empty();
                            $('#v_vector_img').val('');
                            $('#frmAddDefaultMessage').trigger("reset");
                            if (data.default_count >= 2) {
                                $(".default_form_text").removeClass('hide');
                                $(".default_form").addClass('hide');
                            }
                            $('.form-content').hide();
                            $('#image_default_file_preview').attr('src', '').addClass('hide');
                            $('#image_default_file').val('');
                            $('.selectpicker').selectpicker('refresh');
                            toastr.success($('input[name=for]').val() + ' added.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else {
                            save_and_continue_flag = false;
                            //window.location.href = (window.location.href).replace('/add', '');
                            $('#banner_img_preview').attr('src', '').hide();
                            $("#login_img_preview").empty();
                            $('#v_vector_img').val('');
                            $('#frmAddDefaultMessage').trigger("reset");
                            if (data.default_count >= 2) {
                                $(".default_form_text").removeClass('hide');
                                $(".default_form").addClass('hide');
                            }
                            $('.form-content').hide();
                            $('#image_default_file_preview').attr('src', '').addClass('hide');
                            $('#image_default_file').val('');
                            $('.selectpicker').selectpicker('refresh');
                            toastr.success($('input[name=for]').val() + ' added.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                        $('.spinner-add-edit-form').hide();
                    } else {

                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#error_' + key).show();
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Something went wrong.', 'error!');
                        $('.spinner-add-edit-form').hide();
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
});
function handleGoTop() {
    /* set variables locally for increased performance */
    $('#footer .go-top').click(function () {
        $('html,body').animate({
            scrollTop: 0
        }, 'slow');
    });
}

function clearForm(form) {
    $(":input", form).each(function () {
        var type = this.type;
        var tag = this.tagName.toLowerCase();
        if (type == 'text') {
            this.value = "";
        }
    });
}
;
function handleUniform() {
    if (!$().uniform) {
        return;
    }
    if (test = $("input[type=checkbox]:not(.toggle, .switch), input[type=radio]:not(.toggle, .switch)")) {
        test.uniform();
    }
}

function handleProfileForm() {
    $("#update_profile").submit(function () {
        var form = $("#update_profile");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if (form_valid("#update_profile")) {
            var curObj = $(this);
            if ($('#image_val img').prop('src') != undefined && $('#image_val img').prop('src') != '') {
                $('#v_logo_val').val($('#image_val img').prop('src'));
            }

            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            //var send_data = $("#update_profile").serialize();
            var formData = new FormData($('#update_profile')[0]);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#update_profile").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    data = JSON.parse(data);
                    if ($.trim(data.status) == 'TRUE') {
                        if ($('.page-content').hasClass('my-profile')) {
                            if (data.image != '') {
                                $('.page-header').find('img.img-circle').attr('src', SITE_URL + USER_PROFILE_THUMB_IMAGE_PATH + data.image);
                            } else {
                                $('.page-header').find('img.img-circle').attr('src', SITE_URL + USER_PROFILE_THUMB_IMAGE_PATH + 'default-image.png');
                            }
                        }
                        $('#name').text($('#v_firstname').val() + ' ' + $('#v_lastname').val());
                        $('.duplicate-error').hide();
                        $('#password_new').val('');
                        $('#password_retype').val('');
                        //form.find('.alert-success').show();
                        //form.find('.alert-danger').hide();
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.success('Personal information updated.', 'Success!');
                        setTimeout(function () {
                            $(".alert-success").fadeOut(2000);
                        }, 4000);
                    } else {
                        //form.find('.alert-success').hide();
                        //form.find('.alert-danger').show();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#error_' + key).show();
                            });
                        });
                        $("html, body").animate({
                            scrollTop: 0
                        }, 600);
                        toastr.error('You have some form errors. Please check below.', 'Error!');
                        $('.has-error .form-control').first().focus();
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
    $("#update_setting").submit(function () {
        var form = $("#update_setting");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#privacypolicy').length > 0) {
            CKEDITOR.instances.privacypolicy.updateElement();
            $('#privacypolicy').val(CKEDITOR.instances['privacypolicy'].getData());
        }
        if ($('#aboutapp').length > 0) {
            CKEDITOR.instances.aboutapp.updateElement();
            $('#aboutapp').val(CKEDITOR.instances['aboutapp'].getData());
        }
        if ($('#terms_condition').length > 0) {
            CKEDITOR.instances.terms_condition.updateElement();
            $('#terms_condition').val(CKEDITOR.instances['terms_condition'].getData());
        }
        /*if($('#welcometext').length > 0){
         //  CKEDITOR.instances.welcometext.updateElement();
         $('#welcometext').val(CKEDITOR.instances['welcometext'].getData());
         }*/

        if (form_valid("#update_setting")) {
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            var send_data = $("#update_setting").serialize();
            $.post($("#update_setting").attr("action"), send_data, function (data) {
                curObj.find('button[type=submit]').removeAttr('disabled');
                if ($.trim(data) == 'TRUE') {
                    $('.duplicate-error').hide();
                    form.find('.alert-success').show();
                    form.find('.alert-danger').hide();
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    setTimeout(function () {
                        $(".alert-success").fadeOut(2000);
                    }, 4000);
                } else {
                    form.find('.alert-success').hide();
                    form.find('.alert-danger').show();
                    $(data).each(function (i, val) {
                        $.each(val, function (key, v) {
                            $('#' + key).closest('.form-group').addClass('has-error');
                            $('#error_' + key).show();
                        });
                    });
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    $('.has-error .form-control').first().focus()
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
}

// this is optional to use if you want animated show/hide. But plot charts can make the animation slow.
function handleSidebarTogglerAnimated() {
    $('.sidebar-toggler').click(function () {
        if ($('#sidebar > ul').is(":visible") === true) {
            $('#main-content').animate({
                'margin-left': '25px'
            });
            $('#sidebar').animate({
                'margin-left': '-190px'
            }, {
                complete: function () {
                    $('#sidebar > ul').hide();
                    $("#container").addClass("sidebar-closed");
                }
            });
        } else {
            $('#main-content').animate({
                'margin-left': '215px'
            });
            $('#sidebar > ul').show();
            $('#sidebar').animate({
                'margin-left': '0'
            }, {
                complete: function () {
                    $("#container").removeClass("sidebar-closed");
                }
            });
        }
    })
}

// by default used simple show/hide without animation due to the issue with handleSidebarTogglerAnimated.
function handleSidebarToggler() {
    $('.sidebar-toggler').click(function () {
        if ($('#sidebar > ul').is(":visible") === true) {
            $('#main-content').css({
                'margin-left': '25px'
            });
            $('#sidebar').css({
                'margin-left': '-190px'
            });
            $('#sidebar > ul').hide();
            $("#container").addClass("sidebar-closed");
        } else {
            $('#main-content').css({
                'margin-left': '215px'
            });
            $('#sidebar > ul').show();
            $('#sidebar').css({
                'margin-left': '0'
            });
            $("#container").removeClass("sidebar-closed");
        }
    })
}

function nl2br(str, is_xhtml) {
    var breakTag = (is_xhtml || typeof is_xhtml === 'undefined') ? '<br />' : '<br>';
    return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1' + breakTag + '$2');
}

function rtrim(str, lastChar) {
    if (str.substring(str.length - 1) == lastChar) {
        str = str.substring(0, str.length - 1);
    }
    return str;
}

function scroll_up_to(selector) {
    $('html, body').animate({
        scrollTop: (parseInt($(selector).offset().top, 10) - 200)
    }, 500);
}

function strstr(haystack, needle, bool) {
    var pos = 0;
    haystack += "";
    pos = haystack.indexOf(needle);
    if (pos == -1) {
        return false;
    } else {
        if (bool) {
            return haystack.substr(0, pos);
        } else {
            return haystack.slice(pos);
        }
    }
}

var OrderDetailPage = function () {
    return {
        init: function () {
            $('#change_order_designer').click(function () {
                var designerId = $('#order_designer_id').val();
                var remark = $('#designer_description').val();
                var order_id = $('#a_order_id').val();
                var sew_out = $('#sew_out').val();
                // console.log(order_id);
                var postData = {
                    order_id: order_id,
                    sew_out: sew_out,
                    remark: remark,
                    order_designer_id: designerId
                };
                if ($.trim(designerId) != '') {
//                    if ($('#order_designer_id').attr('old-value') != designerId) {
                    $('#change_order_designer').attr('disabled', 'disabled');
                    $('.change_order_designer_loader').show();
                    $.post(ADMIN_URL + 'order/assign-designer', postData, function (data) {
                        if ($.trim(data.status) == 'TRUE') {
                            toastr.success(data.msg, 'Success!');
                            setTimeout(function () {
                                window.location.href = window.location.href;
                            }, 1000);
                        } else {
                            toastr.error('Something went wrong. Try again.', 'Error!');
                        }
                        $('#change_order_designer').removeAttr('disabled');
                        $('.change_order_designer_loader').hide();
                    }).fail(function (response) {
                        $('#change_order_designer').removeAttr('disabled');
                        $('.change_order_designer_loader').hide();
                        toastr.error('Something went wrong. Try again.', 'Error!');
                    });
                    //                    } else {
                    //                        toastr.error('Please change value before click on the submit button.', 'Error!');
                    //                    }
                } else {
                    $('#order_designer_id').focus();
                    toastr.error('Please fill both fields.', 'Error!');
                }
            });
            $('#assign_edit_order').click(function () {
                var designerId = $('#order_edit_designer_id').val();
                console.log("called");
                var remark = $('#designer_edit_description').val();
                // var order_id = $('#a_edit_order_id').val();
                // var v_design_edit_order = $('#v_design_1').val();
                // console.log(v_design_edit_order);   
                // var postData = {
                //     order_id: order_id,
                //     remark: remark,
                //     order_designer_id: designerId,
                //     v_design: v_design_edit_order
                // };

                var formData = new FormData($('#frmReopenEditOrder')[0]);
                // var postData = $("#frmReopenEditOrder").serialize();
                if ($.trim(designerId) != '' && $.trim(remark) != '') {
                    $('#assign_edit_order').attr('disabled', 'disabled');
                    $('.assign_edit_order_loader').show();
                    $.ajax({
                        url: ADMIN_URL + 'order/assign-edit-designer',
                        enctype: 'multipart/form-data',
                        type: "POST",
                        processData: false,
                        contentType: false,
                        cache: false,
                        data: formData, // the FormData
                        success: function (data) {
                            if ($.trim(data.status) == 'TRUE') {
                                toastr.success(data.msg, 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Something went wrong. Try again.', 'Error!');
                            }
                            $('#assign_edit_order').removeAttr('disabled');
                            $('.assign_edit_order_loader').hide();
                        }
                    })
                    // $.post(ADMIN_URL + 'order/assign-edit-designer', postData, function (data) {
                    //     if (data.status == 'TRUE') {
                    //         toastr.success(data.msg, 'Success!');
                    //         setTimeout(function () {
                    //             window.location.href = window.location.href;
                    //         }, 1000);
                    //     } else {
                    //         toastr.error('Something went wrong. Try again.', 'Error!');
                    //     }
                    //     $('#assign_edit_order').removeAttr('disabled');
                    //     $('.assign_edit_order_loader').hide();
                    // }).fail(function (response) {
                    //     $('#assign_edit_order').removeAttr('disabled');
                    //     $('.assign_edit_order_loader').hide();
                    //     toastr.error('Something went wrong. Try again.', 'Error!');
                    // });
                } else {
                    $('#order_edit_designer_id').focus();
                    toastr.error('Please fill both fields.', 'Error!');
                }
            });
            $('#additionalCostFrm').submit(function () {
                if (form_valid('#additionalCostFrm')) {

                    var additional_cost = $('#additionalCostFrm #additional_cost').val();
                    var old_additional_cost = $('#additionalCostFrm #additional_cost').attr('old-value');
                    if (additional_cost != old_additional_cost) {
                        var postData = $("#additionalCostFrm").serialize();
                        $('#additional_cost_submit').attr('disabled', 'disabled');
                        $.post(ADMIN_URL + 'order/add-additional-cost', postData, function (data) {
                            if ($.trim(data) == 'TRUE') {
                                toastr.success('Additional cost saved.', 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Something went wrong. Try again.', 'Error!');
                            }
                            $('#additional_cost_submit').removeAttr('disabled');
                        }).fail(function (response) {
                            $('#additional_cost_submit').removeAttr('disabled');
                            toastr.error('Something went wrong. Try again.', 'Error!');
                        });
                    } else {
                        toastr.error('Please change additional cost before click on the submit button.',
                                'Error!');
                    }
                }

                return false
            });
            $('.quotation_image_file_button').click(function () {
                $('#quotation_image_file').trigger('click');
            });
            $('#sewout_image_file_button').click(function () {
                $('#sewout_image_file').trigger('click');
            });
            $('#sewout_image_file').change(function () {
                var btn = $(this);
                var file = this.files[0];
                var str = file.name;
                var v_order_id = $('#v_order_id').val();
                if (str.includes(v_order_id)) {
                    if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' || file.type == 'application/pdf') {
                        if (file.size > IMAGE_MAX_FILE_SIZE * 1024 * 1024) {
                            toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of ' + IMAGE_MAX_FILE_SIZE + ' MB.', 'Error!');
                            return false;
                        }
                        $(this).closest('div').find('.help-block-error').remove();
                        $(this).closest('div').find('.file-name').text(file.name);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: 'sewout_image_file'},
                            success: function (data) {
                                if ($.trim(data) == "FALSE") {
                                    $(btn).closest('div').find('.file-name').text('');
                                    toastr.error('Already file is exist.', 'Error!');
                                    $(btn).val('');
                                    return false;
                                } else {
                                    $(btn).closest('div').find('.help-block-error').remove();
                                    $(btn).closest('div').find('.file-name').text(file.name);
                                }
                            }
                        });
                    } else {
                        $(this).closest('div').find('.file-name').text('');
                        toastr.error('Please select only image file (eg: .png, .jpeg, .jpg) and PDF file.', 'Error!');
                        $(this).val('');
                        return false;
                    }
                } else {
                    $(this).closest('.file-name').text('');
                    toastr.error('Sewout File ' + str + ' should contains OrderID ' + v_order_id + '.', 'Error!');
                    $(this).val('');
                    return false;
                }
            });
            $(document).on('click', '.sample_image_file_button', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                console.log(div_id);
                $('#sample_image_file_' + div_id).trigger('click');
            });
            $(document).on('change', '.sample_image_file', function () {
                var btn = $(this);
                var div_id = $(this).parents('.sample_body').attr('data-value');
                var div = (div_id > 1) ? "(" + div_id + ")" : "";
                var file = this.files[0];
                var str = file.name;
                var v_order_id = $('#v_order_id').val();
                if (str.includes(v_order_id)) {
                    if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' || file.type == 'application/pdf') {
                        if (file.size > IMAGE_MAX_FILE_SIZE * 1024 * 1024) {
                            toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of ' + IMAGE_MAX_FILE_SIZE + ' MB.', 'Error!');
                            return false;
                        }
// $(this).closest('div').find('.help-block-error').remove();
// $(this).closest('div').find('.file-name').text(file.name);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: 'sample_image_file'},
                            success: function (data) {
                                if ($.trim(data) == "FALSE") {
                                    $(btn).closest('div').find('.file-name').text('');
                                    toastr.error('Already file is exist.', 'Error!');
                                    $(btn).val('');
                                    return false;
                                } else {
                                    var is_same_filename = false;
                                    $(".sample_image_file").not('#' + btn.attr('id')).each(function () {
                                        var file_all = this.files[0];
                                        if (file.name == file_all.name) {
                                            is_same_filename = true;
                                        }
                                    });
                                    if (is_same_filename == true) {
                                        toastr.error('Already file is exist.', 'Error!');
                                        $(btn).val('');
                                        return false;
                                    }
                                    $(btn).closest('div').find('.help-block-error').remove();
                                    $(btn).closest('div').find('.file-name').text(file.name);
                                }
                            }
                        });
                    } else {
                        $(this).closest('div').find('.file-name').text('');
                        toastr.error('Please select only image file (eg: .png, .jpeg, .jpg) and PDF file.', 'Error!');
                        $(this).val('');
                        return false;
                    }
                } else {
                    $(this).closest('div').find('.file-name').text('');
                    toastr.error('Sample File ' + div + ' name should contains OrderID ' + v_order_id + '.', 'Error!');
                    $(this).val('');
                    return false;
                }
            });
            $(document).on('click', '.add_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#sample_image_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row sample_body" data-value="' + num + '" id="sample_body_' + num + '">' + '<button class="mb-2 btn btn-outline-primary sample_image_file_button" id="sample_image_file_button_' + num + '" type="button" >Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                                '<div class="add_sample_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle add_sample_image_div" href="javascript:void(0)" id="add_sample_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '</div>';
                        $(this).parents('.sample_body').parents('.sample_div').append(html);
                        $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
                        var chtml = '<a class="remove_sample_image_div" href="javascript:void(0)" id="remove_sample_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('.add_sample_image_div_' + div_id).html(chtml);
                    }
                }
            });
            $(document).on('click', '.add_designed_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#sample_image_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row sample_body" data-value="' + num + '" id="sample_body_' + num + '">' + '<button class="btn btn-outline-primary btn-circle mb-2 sample_image_file_button" id="sample_image_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                                '<div class="add_designed_sample_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_designed_sample_image_div" href="javascript:void(0)" id="add_designed_sample_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '<button type="submit" class="btn btn-primary button-next upload_files_btn" id="upload_files_btn_' + num + '">Upload</button>' +
                                '</div>';
                        $(this).parents('.sample_div').append(html);
                        $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
                        var chtml = '<a class="remove_designed_sample_image_div ml-2" href="javascript:void(0)" id="remove_designed_sample_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('#upload_files_btn_' + div_id).remove();
                        $('.add_designed_sample_image_div_' + div_id).html(chtml);
                        //$('#add_designed_sample_image_div_' + div_id).remove();
                    }
                }
            });
            $(document).on('click', '.add_admin_designed_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var input_value = $('#sample_image_file_' + div_id).val();
                    if (input_value != '') {
                        var total = parseInt(total_id) + 1;
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row sample_body" data-value="' + num + '" id="sample_body_' + num + '">' + '<button class="btn btn-outline-primary btn-circle mb-2 sample_image_file_button" id="sample_image_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                                '<div class="add_admin_designed_sample_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_sample_image_div" href="javascript:void(0)" id="add_admin_designed_sample_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '</div>';
                        $(this).parents('.sample_div').append(html);
                        $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
                        var chtml = '<a class="remove_designed_sample_image_div ml-2" href="javascript:void(0)" id="remove_designed_sample_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('#upload_files_btn_' + div_id).remove();
                        $('.add_admin_designed_sample_image_div_' + div_id).html(chtml);
                    }
//$('#add_designed_sample_image_div_' + div_id).remove();
                }
            });
            $(document).on('click', '.designer_file_button', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                $('#designer_file_' + div_id).trigger('click');
            });
            $(document).on('change', '.designer_file', function () {
                var datatype = $(this).attr('data-type');
                if (datatype == "designer") {
                    type = "designer_file";
                } else {
                    type = "digitize_file";
                }
                var btn = $(this);
                var div_id = $(this).parents('.designer_body').attr('data-value');
                var div = (div_id > 1) ? "(" + div_id + ")" : "";
                var file = this.files[0];
                var str = file.name;
                var v_order_id = $('#v_order_id').val();
                if (str.includes(v_order_id)) {
                    if (1 /* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
                        if (file.size > ZIP_MAX_FILE_SIZE * 1024 * 1024) {
                            toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of ' + ZIP_MAX_FILE_SIZE + ' MB.', 'Error!');
                            return false;
                        }
// $(this).closest('div').find('.help-block-error').remove();
// $(this).closest('div').find('.file-name').text(file.value);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: type},
                            success: function (data) {
                                if ($.trim(data) == "FALSE") {
                                    $(btn).closest('div').find('.file-name').text('');
                                    toastr.error('Already file is exist.', 'Error!');
                                    $(btn).val('');
                                    return false;
                                } else {
                                    var is_same_filename = false;
                                    $(".designer_file").not('#' + btn.attr('id')).each(function () {
                                        var file_all = this.files[0];
                                        if (file.name == file_all.name) {
                                            is_same_filename = true;
                                        }
                                    });
                                    if (is_same_filename == true) {
                                        toastr.error('Already file is exist.', 'Error!');
                                        $(btn).val('');
                                        return false;
                                    }
                                    $(btn).closest('div').find('.help-block-error').remove();
                                    $(btn).closest('div').find('.file-name').text(file.name);
                                }
                            }
                        });
                    } else {
                        $(this).closest('div').find('.file-name').text('');
                        toastr.error('Please select only image file (eg: .png, .jpeg, .jpg) and file.', 'Error!');
                        $(this).val('');
                        return false;
                    }
                } else {
                    $(this).closest('div').find('.file-name').text('');
                    toastr.error('Designer File ' + div + ' name should contains OrderID ' + v_order_id + '.', 'Error!');
                    $(this).val('');
                    return false;
                }
            });
            $(document).on('click', '.add_designer_image_div', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#designer_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row designer_body" data-value="' + num + '" id="designer_body_' + num + '">' + '<button class="btn btn-outline-primary btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                                '<div class="add_designer_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '</div>';
                        $(this).parents('.designer_body').parents('.designer_div').append(html);
                        $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
                        var chtml = '<a class="remove_designer_image_div" href="javascript:void(0)" id="remove_designer_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('.add_designer_image_div_' + div_id).html(chtml);
                    }
                }
            });
            $(document).on('click', '.add_designed_designer_image_div', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#designer_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row designer_body" data-value="' + num + '" id="designer_body_' + num + '">' + '<button class="btn btn-outline-primary mb-2 btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                                '<div class="add_designed_designer_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_designed_designer_image_div" href="javascript:void(0)" id="add_designed_designer_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '<button type="submit" class="btn btn-primary button-next upload_files_btn" id="upload_dfiles_btn_' + num + '">Upload </button>' +
                                '</div>';
                        $(this).parents('.designer_body').parents('.designer_div').append(html);
                        $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
                        $('#upload_dfiles_btn_' + div_id).remove();
                        var chtml = '<a class="remove_designed_designer_image_div ml-2" href="javascript:void(0)" id="remove_designed_designer_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('.add_designed_designer_image_div_' + div_id).html(chtml);
                        //$('#add_designed_designer_image_div_' + div_id).remove();
                    }
                }
            });
            $(document).on('click', '.add_admin_designed_designer_image_div', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#designer_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row designer_body" data-value="' + num + '" id="designer_body_' + num + '">' + '<button class="btn btn-outline-primary mb-2 btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                                '<div class="add_admin_designed_designer_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_designer_image_div" href="javascript:void(0)" id="add_admin_designed_designer_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '</div>';
                        $(this).parents('.designer_body').parents('.designer_div').append(html);
                        $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
                        $('#upload_dfiles_btn_' + div_id).remove();
                        var chtml = '<a class="remove_designed_designer_image_div ml-2" href="javascript:void(0)" id="remove_designed_designer_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('.add_admin_designed_designer_image_div_' + div_id).html(chtml);
                        //$('#add_designed_designer_image_div_' + div_id).remove();
                    }
                }
            });
            $("#quotation_image_file").change(function () {
                var file = this.files[0];
                if (file.size > ZIP_MAX_FILE_SIZE * 1024 * 1024) {
                    toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of ' + ZIP_MAX_FILE_SIZE + ' MB.', 'Error!');
                    return false;
                }
                if (1 /* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
                    $(this).closest('div').find('.help-block-error').remove();
                    $(this).closest('div').find('.file-name').text(file.name);
                } else {
                    $(this).closest('div').find('.file-name').text('');
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg)', 'Error!');
                    return false;
                }
            });
            $('#uploadQuotationFrm').submit(function () {
                var elem = document.getElementById("progress_bar_quotation_animated");
                var intervel = 10;
                if (form_valid('#uploadQuotationFrm')) {
                    $('.quotation_cost_submit_loder').show();
                    var total_id = $('#uploadQuotationFrm input[name="quotation_image_file[]"]').parents('.quotation_body').parents('.quotation_div').attr('data-total');
                    if (total_id <= 1) {
                        if ($('#uploadQuotationFrm input[name="quotation_image_file[]"]').get(0).files.length <= 0) {
                            toastr.error('Please select quotation image file', 'Error!');
                            $('.quotation_cost_submit_loder').hide();
                            return false;
                        }
                    }
                    $('.progress_quotation_submit').removeClass('hide');
                    move(elem, intervel);
                    setTimeout(() => {
                        elem.style.width = "100%";
                        elem.innerHTML = "100%";
                    }, 1200);
                } else {
                    $('.quotation_cost_submit_loder').hide();
                    return false;
                }
            });
            $('#uploadDesignerFilesFrm').submit(function (event) {
                event.preventDefault();
                var elem = document.getElementById("progress-bar-upload-qc-animated");
                var intervel = 10;
                if (form_valid('#uploadDesignerFilesFrm')) {
                    $('.progress-upload-qc-design').removeClass('hide');
                    move(elem, intervel);
                    $('.uplaod_admin_qc_designer_files_loader').show();
                    $('#uplaod_designer_files_button').attr('disabled', 'disabled');
                    var formData = new FormData($('#uploadDesignerFilesFrm')[0]);
                    $.ajax({
                        type: "POST",
                        enctype: 'multipart/form-data',
                        url: ADMIN_URL + 'order/upload-designer-files',
                        data: formData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 600000,
                        success: function (data) {
                            if ($.trim(data) == "TRUE") {
                                toastr.success('Files uploaded.', 'Success!');
                                elem.style.width = "100%";
                                elem.innerHTML = "100%";
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Something went wrong. Try again.', 'Error!');
                            }
                            $('.uplaod_admin_qc_designer_files_loader').hide();
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                        },
                        error: function (e) {
                            $('.uplaod_admin_qc_designer_files_loader').hide();
                            $('.progress_all_upload_design').addClass('hide');
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                            toastr.error('Something went wrong. Try again.', 'Error!');
                        }
                    });
                }
                return false
            });
            $(document).on("click", "#uplaod_admin_designer_files_button", function (event) {
                event.preventDefault();
                var elem = document.getElementById("progress-bar-animated");
                var intervel = 10;
                if (form_valid('#uploadAdminDesignerFilesFrm')) {
                    if ((($('#designer_file_approve').val() != null && $('#designer_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) && (($('#designer_sample_file_approve').val() != null && $('#designer_sample_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
// bootbox.confirm({message: 'Are you sure you want to upload files?',
//     callback: function (confirmed) {
//         if (confirmed) {
                        if ((($('#designer_file_approve').val() != null && $('#designer_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) && (($('#designer_sample_file_approve').val() != null && $('#designer_sample_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
                            $('.progress-upload-design').removeClass('hide');
                            move(elem, intervel);
                            $('#uplaod_admin_designer_files_button').attr('disabled', 'disabled');
                            $('.uplaod_admin_designer_files_loader').show();
                            var formData = new FormData($('#uploadAdminDesignerFilesFrm')[0]);
                            $.ajax({
                                xhr: function () {
                                    var xhr = new window.XMLHttpRequest();
                                    xhr.upload.addEventListener("progress", function (evt) {
                                        if (evt.lengthComputable) {
                                            var percentComplete = ((evt.loaded / evt.total) * 100);
                                            $(".progress-bar").width(percentComplete + '%');
                                            $(".progress-bar").html(percentComplete + '%');
                                        }
                                    }, false);
                                    return xhr;
                                },
                                type: "POST",
                                enctype: 'multipart/form-data',
                                url: ADMIN_URL + 'order/upload-designer-files',
                                data: formData,
                                processData: false,
                                contentType: false,
                                cache: false,
                                timeout: 600000,
                                beforeSend: function () {
                                    $(".progress-bar").width('0%');
                                },
                                success: function (data) {
                                    if ($.trim(data) == "TRUE") {
                                        toastr.success('Order sent.', 'Success!');
                                        elem.style.width = "100%";
                                        elem.innerHTML = "100%";
                                        setTimeout(function () {
                                            window.location.href = window.location.href;
                                        }, 1000);
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                    $('#uplaod_admin_designer_files_button').removeAttr('disabled');
                                    $('#uplaod_admin_designer_files_loader').hide();
                                },
                                error: function (e) {
                                    $('#uplaod_admin_designer_files_button').removeAttr('disabled');
                                    $('#uplaod_admin_designer_files_loader').hide();
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            });
                        } else {
                            toastr.error('Please upload file.', 'Error!');
                            bootbox.hideAll()
                            return false;
                        }
//         }
//     }
// });
                    } else {
                        toastr.error('Please upload file.', 'Error!');
                        bootbox.hideAll()
                        return false;
                    }
                } else {
                    toastr.error('Please upload file.', 'Error!');
                    bootbox.hideAll()
                    return false;
                }
                return false;
            });
            $(document).on("click", "#uplaod_admin_all_designer_files_button", function (event) {
                event.preventDefault();
                var elem = document.getElementById("progress-all-upload-design-animated");
                var intervel = 10;
                if (form_valid('#uploadAdminDesignerFilesFrm')) {
                    if (($('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) || ($('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
// bootbox.confirm({message: 'Are you sure you want to upload files?',
//     callback: function (confirmed) {
//         if (confirmed) {
                        if (($('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) || ($('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
                            $('.progress-all-upload-design').removeClass('hide');
                            move(elem, intervel);
                            $('.uplaod_all_admin_designer_files_loader').show();
                            $('#uplaod_admin_all_designer_files_button').attr('disabled', 'disabled');
                            var formData = new FormData($('#uploadAdminDesignerFilesFrm')[0]);
                            $.ajax({
                                type: "POST",
                                enctype: 'multipart/form-data',
                                url: ADMIN_URL + 'order/upload-designer-files',
                                data: formData,
                                processData: false,
                                contentType: false,
                                cache: false,
                                timeout: 600000,
                                success: function (data) {
                                    if ($.trim(data) == "TRUE") {
                                        toastr.success('Order sent.', 'Success!');
                                        elem.style.width = "100%";
                                        elem.innerHTML = "100%";
                                        setTimeout(function () {
                                            window.location.href = window.location.href;
                                        }, 1000);
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                    // $('.progress-all-upload-design').addClass('hide');
                                    $('.uplaod_all_admin_designer_files_loader').hide();
                                    $('#uplaod_admin_all_designer_files_button').removeAttr('disabled');
                                },
                                error: function (e) {
                                    $('.progress-all-upload-design').addClass('hide');
                                    $('.uplaod_all_admin_designer_files_loader').hide();
                                    $('#uplaod_admin_all_designer_files_button').removeAttr('disabled');
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            });
                        } else {
                            toastr.error('Please upload file.', 'Error!');
                            bootbox.hideAll()
                            return false;
                        }
//         }
//     }
// });
                    } else {
                        toastr.error('Please upload file.', 'Error!');
                        bootbox.hideAll()
                        return false;
                    }
                } else {
                    toastr.error('Please upload file.', 'Error!');
                    bootbox.hideAll()
                    return false;
                }
                return false;
            });
            $(document).on("click", ".approve_allow_wo_payment", function (event) {
                event.preventDefault();
                var url = $(this).attr('data-href');
                bootbox.confirm({
                    message: 'Are you sure you want to do this?',
                    callback: function (confirmed) {
                        if (confirmed) {
                            $('#approve_allow_wo_payment').attr('disabled', 'disabled');
                            $.ajax({
                                type: "POST",
                                enctype: 'multipart/form-data',
                                url: url,
                                processData: false,
                                contentType: false,
                                cache: false,
                                timeout: 600000,
                                success: function (data) {
                                    if ($.trim(data) == "TRUE") {
                                        toastr.success('Payment terms changed.', 'Success!');
                                        setTimeout(function () {
                                            window.location.href = window.location.href;
                                        }, 1000);
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                    $('#approve_allow_wo_payment').removeAttr('disabled');
                                },
                                error: function (e) {
                                    $('#approve_allow_wo_payment').removeAttr('disabled');
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            });
                        }
                    }
                });
                return false;
            });
            $(document).on("click", ".upfront_payment", function (event) {
                event.preventDefault();
                var url = $(this).attr('data-href');
                var type = $(this).attr('data-type');
                bootbox.confirm({
                    message: 'Are you sure you want to do this?',
                    callback: function (confirmed) {
                        if (confirmed) {
                            $('#upfront_payment').attr('disabled', 'disabled');
                            $.ajax({
                                type: "GET",
                                enctype: 'multipart/form-data',
                                url: url,
                                processData: false,
                                contentType: false,
                                cache: false,
                                timeout: 600000,
                                success: function (data) {
                                    if ($.trim(data.status) == 'TRUE') {
                                        toastr.success(data.message, 'Success!');
                                        setTimeout(function () {
                                            window.location.href = window.location.href;
                                        }, 1000);
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                    $('#upfront_payment').removeAttr('disabled');
                                },
                                error: function (e) {
                                    $('#upfront_payment').removeAttr('disabled');
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            });
                        }
                    }
                });
                return false;
            });
            $('#uploadDigitizerFilesFrm').submit(function (event) {
                event.preventDefault();
                var elem = document.getElementById("progress-bar-upload-designer-animated");
                var intervel = 10;
                if (form_valid('#uploadDigitizerFilesFrm')) {
                    $.get(ADMIN_URL + 'get_tracker_log', function (data) {
                        if ($.trim(data) == "TRUE") {
                            toastr.error('You can\'t upload file as tracker is paused. Please start tracker and try again.', 'Error!');
                            window.location.reload();
                            return false;
                        } else {
                            $('.progress-upload-designer-design').removeClass('hide');
                            move(elem, intervel);
                            $('.uplaod_admin_designer_files_loader').show();
                            $('#uplaod_designer_files_button').attr('disabled', 'disabled');
                            var formData = new FormData($('#uploadDigitizerFilesFrm')[0]);
                            setTimeout(function () {
                                $.ajax({
                                    type: "POST",
                                    enctype: 'multipart/form-data',
                                    url: ADMIN_URL + 'order/upload-digitizer-files',
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    cache: false,
                                    timeout: 600000,
                                    success: function (data) {
                                        if ($.trim(data) == "TRUE") {
                                            toastr.success('Files uploaded.', 'Success!');
                                            elem.style.width = "100%";
                                            elem.innerHTML = "100%";
                                            setTimeout(function () {
                                                window.location.href = window.location.href;
                                            }, 1000);
                                        } else {
                                            toastr.error('Something went wrong. Try again.', 'Error!');
                                        }
                                        $('.uplaod_admin_designer_files_loader').hide();
                                        $('#uplaod_designer_files_button').removeAttr('disabled');
                                    },
                                    error: function (e) {
                                        $('.progress-upload-designer-design').addClass('hide');
                                        $('.uplaod_admin_designer_files_loader').hide();
                                        $('#uplaod_designer_files_button').removeAttr('disabled');
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                });
                            }, 800);
                        }
                    });
                }
                return false;
            });
            $('#uploadQuotationFilesFrm').submit(function (event) {
                event.preventDefault();
                var elem = document.getElementById("progress_bar_quotation_animated");
                var intervel = 10;
                if (form_valid('#uploadQuotationFilesFrm')) {
                    $('.progress_quotation_submit').removeClass('hide');
                    move(elem, intervel);
                    $('.quotation_cost_submit_loder').show();
                    $('#uplaod_designer_files_button').attr('disabled', 'disabled');
                    var formData = new FormData($('#uploadQuotationFilesFrm')[0]);
                    $.ajax({
                        type: "POST",
                        enctype: 'multipart/form-data',
                        url: ADMIN_URL + 'quotation/upload-quotations-files',
                        data: formData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 600000,
                        success: function (data) {
                            // console.log(data);
                            if ($.trim(data) == "TRUE") {
                                toastr.success('Files uploaded.', 'Success!');
                                elem.style.width = "100%";
                                elem.innerHTML = "100%";
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Something went wrong..', 'Error!');
                            }
                            $('.quotation_cost_submit_loder').hide();
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                        },
                        error: function (e) {
                            $('.quotation_cost_submit_loder').hide();
                            $('.progress_quotation_submit').addClass('hide');
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                            toastr.error('Something went wrong. Try again.', 'Error!');
                        }
                    });
                }

                return false;
            });
        }
    }
}();
var VectorOrderDetailPage = function () {
    return {
        init: function () {
            $('#change_order_designer').click(function () {
                var designerId = $('#order_designer_id').val();
                var remark = $('#designer_description').val();
                var order_id = $('#a_order_id').val();
                var postData = {
                    order_id: order_id,
                    remark: remark,
                    order_designer_id: designerId
                };
                if ($.trim(designerId) != '') {
                    //                    if ($('#order_designer_id').attr('old-value') != designerId) {
                    $('#change_order_designer').attr('disabled', 'disabled');
                    $('.change_order_designer_loader').show();
                    $.post(ADMIN_URL + 'order/assign-designer', postData, function (data) {
                        if ($.trim(data.status) == 'TRUE') {
                            toastr.success(data.msg, 'Success!');
                            setTimeout(function () {
                                window.location.href = window.location.href;
                            }, 1000);
                        } else {
                            toastr.error('Something went wrong. Try again.', 'Error!');
                        }
                        $('#change_order_designer').removeAttr('disabled');
                        $('.change_order_designer_loader').hide();
                    }).fail(function (response) {
                        $('#change_order_designer').removeAttr('disabled');
                        $('.change_order_designer_loader').hide();
                        toastr.error('Something went wrong. Try again.', 'Error!');
                    });
                    //                    } else {
                    //                        toastr.error('Please change value before click on the submit button.', 'Error!');
                    //                    }
                } else {
                    $('#order_designer_id').focus();
                    toastr.error('Please fill both fields.', 'Error!');
                }
            });
            $('#assign_edit_order').click(function () {
                var designerId = $('#order_edit_designer_id').val();
                var remark = $('#designer_edit_description').val();
                // var order_id = $('#a_edit_order_id').val();
                // var v_design_edit_order = $('#v_design_1').val();
                // console.log(v_design_edit_order);   
                // var postData = {
                //     order_id: order_id,
                //     remark: remark,
                //     order_designer_id: designerId,
                //     v_design: v_design_edit_order
                // };

                var formData = new FormData($('#frmReopenEditOrder')[0]);
                // var postData = $("#frmReopenEditOrder").serialize();
                if ($.trim(designerId) != '' && $.trim(remark) != '') {
                    $('#assign_edit_order').attr('disabled', 'disabled');
                    $('.assign_edit_order_loader').show();
                    $.ajax({
                        url: ADMIN_URL + 'order/assign-edit-designer',
                        enctype: 'multipart/form-data',
                        type: "POST",
                        processData: false,
                        contentType: false,
                        cache: false,
                        data: formData, // the FormData
                        success: function (data) {
                            if ($.trim(data.status) == 'TRUE') {
                                toastr.success(data.msg, 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Something went wrong. Try again.', 'Error!');
                            }
                            $('#assign_edit_order').removeAttr('disabled');
                            $('.assign_edit_order_loader').hide();
                        }
                    })
                    // $.post(ADMIN_URL + 'order/assign-edit-designer', postData, function (data) {
                    //     if (data.status == 'TRUE') {
                    //         toastr.success(data.msg, 'Success!');
                    //         setTimeout(function () {
                    //             window.location.href = window.location.href;
                    //         }, 1000);
                    //     } else {
                    //         toastr.error('Something went wrong. Try again.', 'Error!');
                    //     }
                    //     $('#assign_edit_order').removeAttr('disabled');
                    //     $('.assign_edit_order_loader').hide();
                    // }).fail(function (response) {
                    //     $('#assign_edit_order').removeAttr('disabled');
                    //     $('.assign_edit_order_loader').hide();
                    //     toastr.error('Something went wrong. Try again.', 'Error!');
                    // });
                } else {
                    $('#order_edit_designer_id').focus();
                    toastr.error('Please fill both fields.', 'Error!');
                }
            });
            $('#additionalCostFrm').submit(function () {
                if (form_valid('#additionalCostFrm')) {

                    var additional_cost = $('#additionalCostFrm #additional_cost').val();
                    var old_additional_cost = $('#additionalCostFrm #additional_cost').attr('old-value');
                    if (additional_cost != old_additional_cost) {
                        var postData = $("#additionalCostFrm").serialize();
                        $('#additional_cost_submit').attr('disabled', 'disabled');
                        $.post(ADMIN_URL + 'order/add-additional-cost', postData, function (data) {
                            if ($.trim(data) == "TRUE") {
                                toastr.success('Additional cost saved.', 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Something went wrong. Try again.', 'Error!');
                            }
                            $('#additional_cost_submit').removeAttr('disabled');
                        }).fail(function (response) {
                            $('#additional_cost_submit').removeAttr('disabled');
                            toastr.error('Something went wrong. Try again.', 'Error!');
                        });
                    } else {
                        toastr.error('Please change additional cost before click on the submit button.',
                                'Error!');
                    }
                }

                return false
            });
            $(document).on("click", "#uplaod_vector_designer_files_button", function (event) {
                event.preventDefault();
                var elem = document.getElementById("progress-bar-animated");
                var intervel = 10;
                if (form_valid('#uploadAdminDesignerFilesFrm')) {
                    if ((($('#designer_file_approve').val() != null && $('#designer_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) && (($('#designer_sample_file_approve').val() != null && $('#designer_sample_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
                        // bootbox.confirm({message: 'Are you sure you want to upload files?',
                        //     callback: function (confirmed) {
                        if ((($('#designer_file_approve').val() != null && $('#designer_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) && (($('#designer_sample_file_approve').val() != null && $('#designer_sample_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
                            // if (confirmed) { 
                            $('.progress-upload-design').removeClass('hide');
                            move(elem, intervel);
                            $('.uplaod_admin_designer_files_loader').show();
                            $('#uplaod_vector_designer_files_button').attr('disabled', 'disabled');
                            var formData = new FormData($('#uploadAdminDesignerFilesFrm')[0]);
                            $.ajax({
                                type: "POST",
                                enctype: 'multipart/form-data',
                                url: ADMIN_URL + 'order/upload-designer-files',
                                data: formData,
                                processData: false,
                                contentType: false,
                                cache: false,
                                timeout: 600000,
                                success: function (data) {
                                    //                            console.log(data);
                                    //                            return false;
                                    if ($.trim(data) == "TRUE") {
                                        toastr.success('Order sent.', 'Success!');
                                        elem.style.width = "100%";
                                        elem.innerHTML = "100%";
                                        setTimeout(function () {
                                            window.location.href = window.location.href;
                                        }, 1000);
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                    // $('.progress-upload-design').addClass('hide');
                                    $('.uplaod_admin_designer_files_loader').hide();
                                    $('#uplaod_vector_designer_files_button').removeAttr('disabled');
                                },
                                error: function (e) {
                                    $('.progress-upload-design').addClass('hide');
                                    $('.uplaod_admin_designer_files_loader').hide();
                                    $('#uplaod_vector_designer_files_button').removeAttr('disabled');
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            });
                            // }
                        } else {
                            toastr.error('Please upload file.', 'Error!');
                            bootbox.hideAll()
                            return false;
                        }
                        //     }
                        // });
                    } else {
                        toastr.error('Please upload file.', 'Error!');
                        bootbox.hideAll()
                        return false;
                    }
                }
                return false
            });
            $(document).on('click', '.sample_image_file_button', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                $('#sample_image_file_' + div_id).trigger('click');
            });
            $(document).on('change', '.sample_image_file', function () {
                var btn = $(this);
                var div_id = $(this).parents('.sample_body').attr('data-value');
                var div = (div_id > 1) ? "(" + div_id + ")" : "";
                var file = this.files[0];
                var str = file.name;
                var v_order_id = $(document).find('#v_order_id').val();
                if (str.includes(v_order_id)) {
                    if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' || file.type == 'application/pdf') {
                        if (file.size > IMAGE_MAX_FILE_SIZE * 1024 * 1024) {
                            toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of ' + IMAGE_MAX_FILE_SIZE + ' MB.', 'Error!');
                            return false;
                        }
                        // $(this).closest('div').find('.help-block-error').remove();
                        // $(this).closest('div').find('.file-name').text(file.name);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: 'sample_image_file'},
                            success: function (data) {
                                if ($.trim(data) == "FALSE") {
                                    $(btn).closest('div').find('.file-name').text('');
                                    toastr.error('Already file is exist.', 'Error!');
                                    $(btn).val('');
                                    return false;
                                } else {
                                    var is_same_filename = false;
                                    $(".sample_image_file").not('#' + btn.attr('id')).each(function () {
                                        var file_all = this.files[0];
                                        if (file.name == file_all.name) {
                                            is_same_filename = true;
                                        }
                                    });
                                    if (is_same_filename == true) {
                                        toastr.error('Already file is exist.', 'Error!');
                                        $(btn).val('');
                                        return false;
                                    }
                                    $(btn).closest('div').find('.help-block-error').remove();
                                    $(btn).closest('div').find('.file-name').text(file.name);
                                }
                            }
                        });
                    } else {
                        $(this).closest('div').find('.file-name').text('');
                        toastr.error('Please select only image file (eg: .png, .jpeg, .jpg) and PDF file.', 'Error!');
                        $(this).val('');
                        return false;
                    }
                } else {
                    $(this).closest('div').find('.file-name').text('');
                    toastr.error('Sample File ' + div + ' name should contains OrderID.', 'Error!');
                    $(this).val('');
                    return false;
                }
            });
            $(document).on('click', '.add_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#sample_image_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row sample_body" data-value="' + num + '" id="sample_body_' + num + '">' + '<button class="mb-2 btn btn-outline-primary sample_image_file_button" id="sample_image_file_button_' + num + '" type="button" >Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                                '<div class="add_sample_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle add_sample_image_div" href="javascript:void(0)" id="add_sample_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '</div>';
                        $(this).parents('.sample_body').parents('.sample_div').append(html);
                        $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
                        var chtml = '<a class="remove_sample_image_div" href="javascript:void(0)" id="remove_sample_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('.add_sample_image_div_' + div_id).html(chtml);
                    }
                }
            });
            $(document).on('click', '.add_designed_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#sample_image_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row sample_body" data-value="' + num + '" id="sample_body_' + num + '">' + '<button class="btn btn-outline-primary btn-circle mb-2 sample_image_file_button" id="sample_image_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                                '<div class="add_designed_sample_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_designed_sample_image_div" href="javascript:void(0)" id="add_designed_sample_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '<button type="submit" class="btn btn-primary button-next upload_files_btn" id="upload_files_btn_' + num + '">Upload</button>' +
                                '</div>';
                        $(this).parents('.sample_div').append(html);
                        $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
                        var chtml = '<a class="remove_designed_sample_image_div ml-2" href="javascript:void(0)" id="remove_designed_sample_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('#upload_files_btn_' + div_id).remove();
                        $('.add_designed_sample_image_div_' + div_id).html(chtml);
                        //$('#add_designed_sample_image_div_' + div_id).remove();
                    }
                }
            });
            $(document).on('click', '.add_admin_designed_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                var total_id = $(this).parents('.sample_body').parents('.sample_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#sample_image_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row sample_body" data-value="' + num + '" id="sample_body_' + num + '">' + '<button class="btn btn-outline-primary btn-circle mb-2 sample_image_file_button" id="sample_image_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                                '<div class="add_admin_designed_sample_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_sample_image_div" href="javascript:void(0)" id="add_admin_designed_sample_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '</div>';
                        $(this).parents('.sample_div').append(html);
                        $(this).parents('.sample_body').parents('.sample_div').attr('data-total', total);
                        var chtml = '<a class="remove_designed_sample_image_div ml-2" href="javascript:void(0)" id="remove_designed_sample_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('#upload_files_btn_' + div_id).remove();
                        $('.add_admin_designed_sample_image_div_' + div_id).html(chtml);
                        //$('#add_designed_sample_image_div_' + div_id).remove();
                    }
                }
            });
            $(document).on('click', '.designer_file_button', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                $('#designer_file_' + div_id).trigger('click');
            });
            $(document).on('change', '.designer_file', function () {
                var btn = $(this);
                var div_id = $(this).parents('.designer_body').attr('data-value');
                var div = (div_id > 1) ? "(" + div_id + ")" : "";
                var file = this.files[0];
                var str = file.name;
                var v_order_id = $('#v_order_id').val();
                if (str.includes(v_order_id)) {
                    if (file.size > ZIP_MAX_FILE_SIZE * 1024 * 1024) {
                        toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of ' + ZIP_MAX_FILE_SIZE + ' MB.', 'Error!');
                        return false;
                    }
                    if (1 /* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
                        // $(this).closest('div').find('.help-block-error').remove();
                        // $(this).closest('div').find('.file-name').text(file.name);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: 'digitize_file'},
                            success: function (data) {
                                if ($.trim(data) == "FALSE") {
                                    $(btn).closest('div').find('.file-name').text('');
                                    toastr.error('Already file is exist.', 'Error!');
                                    $(btn).val('');
                                    return false;
                                } else {
                                    var is_same_filename = false;
                                    $(".designer_file").not('#' + btn.attr('id')).each(function () {
                                        var file_all = this.files[0];
                                        if (file.name == file_all.name) {
                                            is_same_filename = true;
                                        }
                                    });
                                    if (is_same_filename == true) {
                                        toastr.error('Already file is exist.', 'Error!');
                                        $(btn).val('');
                                        return false;
                                    }
                                    $(btn).closest('div').find('.help-block-error').remove();
                                    $(btn).closest('div').find('.file-name').text(file.name);
                                }
                            }
                        });
                    } else {
                        $(this).closest('div').find('.file-name').text('');
                        toastr.error('Please select only image file (eg: .png, .jpeg, .jpg) and file.', 'Error!');
                        $(this).val('');
                        return false;
                    }
                } else {
                    $(this).closest('div').find('.file-name').text('');
                    toastr.error('Designer File ' + div + ' name should contains OrderID.', 'Error!');
                    $(this).val('');
                    return false;
                }
            });
            $(document).on('click', '.add_designer_image_div', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#designer_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row designer_body" data-value="' + num + '" id="designer_body_' + num + '">' + '<button class="btn btn-outline-primary btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                                '<div class="add_designer_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '</div>';
                        $(this).parents('.designer_body').parents('.designer_div').append(html);
                        $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
                        var chtml = '<a class="remove_designer_image_div" href="javascript:void(0)" id="remove_designer_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('.add_designer_image_div_' + div_id).html(chtml);
                    }
                }
            });
            $(document).on('click', '.add_designed_designer_image_div', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#designer_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row designer_body" data-value="' + num + '" id="designer_body_' + num + '">' + '<button class="btn btn-outline-primary mb-2 btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                                '<div class="add_designed_designer_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_designed_designer_image_div" href="javascript:void(0)" id="add_designed_designer_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '<button type="submit" class="btn btn-primary button-next upload_files_btn" id="upload_dfiles_btn_' + num + '">Upload </button>' +
                                '</div>';
                        $(this).parents('.designer_body').parents('.designer_div').append(html);
                        $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
                        $('#upload_dfiles_btn_' + div_id).remove();
                        var chtml = '<a class="remove_designed_designer_image_div ml-2" href="javascript:void(0)" id="remove_designed_designer_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('.add_designed_designer_image_div_' + div_id).html(chtml);
                        //$('#add_designed_designer_image_div_' + div_id).remove();
                    }
                }
            });
            $(document).on('click', '.add_admin_designed_designer_image_div', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                var total_id = $(this).parents('.designer_body').parents('.designer_div').attr('data-total');
                if (total_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var total = parseInt(total_id) + 1;
                    var input_value = $('#designer_file_' + div_id).val();
                    if (input_value != '') {
                        var html = '<div class="col-md-2 value pl0 btn-select-file dynamic-row designer_body" data-value="' + num + '" id="designer_body_' + num + '">' + '<button class="btn btn-outline-primary mb-2 btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button">Select File</button>' +
                                '<span class="file-name"></span>' +
                                '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                                '<div class="add_admin_designed_designer_image_div_' + num + '"><a class="btn btn-outline-primary btn-circle btn-plus add_admin_designed_designer_image_div" href="javascript:void(0)" id="add_admin_designed_designer_image_div_' + num + '">' +
                                '<i class="fa fa-plus"></i>' +
                                ' </a></div>' +
                                '</div>';
                        $(this).parents('.designer_body').parents('.designer_div').append(html);
                        $(this).parents('.designer_body').parents('.designer_div').attr('data-total', total);
                        $('#upload_dfiles_btn_' + div_id).remove();
                        var chtml = '<a class="remove_designed_designer_image_div ml-2" href="javascript:void(0)" id="remove_designed_designer_image_div_' + div_id + '">' +
                                '<i class="fa fa-close"></i>' +
                                ' </a>';
                        $('.add_admin_designed_designer_image_div_' + div_id).html(chtml);
                        //$('#add_designed_designer_image_div_' + div_id).remove();
                    }
                }
            });
            $(document).on("click", "#uplaod_admin_designer_files_button", function (event) {
                event.preventDefault();
                var elem = document.getElementById("progress-bar-animated");
                var intervel = 10;
                if (form_valid('#uploadAdminDesignerFilesFrm')) {
                    if ((($('#designer_file_approve').val() != null && $('#designer_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) && (($('#designer_sample_file_approve').val() != null && $('#designer_sample_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
                        // bootbox.confirm({message: 'Are you sure you want to upload files?',
                        //     callback: function (confirmed) {
                        //         if (confirmed) {
                        if ((($('#designer_file_approve').val() != null && $('#designer_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) && (($('#designer_sample_file_approve').val() != null && $('#designer_sample_file_approve').val() != '') || $('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
                            $('.progress-upload-design').removeClass('hide');
                            move(elem, intervel);
                            $('#uplaod_admin_designer_files_button').attr('disabled', 'disabled');
                            $('.uplaod_admin_designer_files_loader').show();
                            var formData = new FormData($('#uploadAdminDesignerFilesFrm')[0]);
                            $.ajax({
                                type: "POST",
                                enctype: 'multipart/form-data',
                                url: ADMIN_URL + 'order/upload-designer-files',
                                data: formData,
                                processData: false,
                                contentType: false,
                                cache: false,
                                timeout: 600000,
                                success: function (data) {
                                    if ($.trim(data) == 'TRUE') {
                                        toastr.success('Order sent.', 'Success!');
                                        elem.style.width = "100%";
                                        elem.innerHTML = "100%";
                                        setTimeout(function () {
                                            window.location.href = window.location.href;
                                        }, 1000);
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                    // $('.progress-upload-design').addClass('hide');
                                    $('#uplaod_admin_designer_files_button').removeAttr('disabled');
                                    $('.uplaod_admin_designer_files_loader').hide();
                                },
                                error: function (e) {
                                    $('.progress-upload-design').addClass('hide');
                                    $('#uplaod_admin_designer_files_button').removeAttr('disabled');
                                    $('.uplaod_admin_designer_files_loader').hide();
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            });
                        } else {
                            toastr.error('Please upload file.', 'Error!');
                            bootbox.hideAll()
                            return false;
                        }
                        //         }
                        //     }
                        // });
                    } else {
                        toastr.error('Please upload file.', 'Error!');
                        bootbox.hideAll()
                        return false;
                    }
                } else {
                    toastr.error('Please upload file.', 'Error!');
                    bootbox.hideAll()
                    return false;
                }
                return false;
            });
            $(document).on("click", "#uplaod_admin_all_designer_files_button", function (event) {
                event.preventDefault();
                var elem = document.getElementById("progress-all-upload-design-animated");
                var intervel = 10;
                if (form_valid('#uploadAdminDesignerFilesFrm')) {
                    if (($('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) || ($('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
                        // bootbox.confirm({message: 'Are you sure you want to upload files?',
                        //     callback: function (confirmed) {
                        //         if (confirmed) {
                        if (($('#uploadAdminDesignerFilesFrm input[name="designer_file[]"]').get(0).files.length > 0) || ($('#uploadAdminDesignerFilesFrm input[name="sample_image_file[]"]').get(0).files.length > 0)) {
                            $('.progress-all-upload-design').removeClass('hide');
                            move(elem, intervel);
                            $('.uplaod_admin_designer_files_loader').show();
                            $('#uplaod_admin_all_designer_files_button').attr('disabled', 'disabled');
                            var formData = new FormData($('#uploadAdminDesignerFilesFrm')[0]);
                            $.ajax({
                                type: "POST",
                                enctype: 'multipart/form-data',
                                url: ADMIN_URL + 'order/upload-designer-files',
                                data: formData,
                                processData: false,
                                contentType: false,
                                cache: false,
                                timeout: 600000,
                                success: function (data) {
                                    if ($.trim(data) == 'TRUE') {
                                        toastr.success('Order sent.', 'Success!');
                                        elem.style.width = "100%";
                                        elem.innerHTML = "100%";
                                        setTimeout(function () {
                                            window.location.href = window.location.href;
                                        }, 1000);
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                    // $('.progress-all-upload-design').addClass('hide');
                                    $('.uplaod_admin_designer_files_loader').hide();
                                    $('#uplaod_admin_all_designer_files_button').removeAttr('disabled');
                                },
                                error: function (e) {
                                    $('.progress-all-upload-design').addClass('hide');
                                    $('.uplaod_admin_designer_files_loader').hide();
                                    $('#uplaod_admin_all_designer_files_button').removeAttr('disabled');
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            });
                        } else {
                            toastr.error('Please upload file.', 'Error!');
                            bootbox.hideAll()
                            return false;
                        }
                        //         }
                        //     }
                        // });
                    } else {
                        toastr.error('Please upload file.', 'Error!');
                        bootbox.hideAll()
                        return false;
                    }
                } else {
                    toastr.error('Please upload file.', 'Error!');
                    bootbox.hideAll()
                    return false;
                }
                return false;
            });
            $(document).on("click", ".approve_allow_wo_payment", function (event) {
                event.preventDefault();
                var url = $(this).attr('data-href');
                bootbox.confirm({
                    message: 'Are you sure you want to do this?',
                    callback: function (confirmed) {
                        if (confirmed) {
                            $('#approve_allow_wo_payment').attr('disabled', 'disabled');
                            $.ajax({
                                type: "POST",
                                enctype: 'multipart/form-data',
                                url: url,
                                processData: false,
                                contentType: false,
                                cache: false,
                                timeout: 600000,
                                success: function (data) {
                                    if ($.trim(data) == 'TRUE') {
                                        toastr.success('Payment terms changed.', 'Success!');
                                        setTimeout(function () {
                                            window.location.href = window.location.href;
                                        }, 1000);
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                    $('#approve_allow_wo_payment').removeAttr('disabled');
                                },
                                error: function (e) {
                                    $('#approve_allow_wo_payment').removeAttr('disabled');
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            });
                        }
                    }
                });
                return false;
            });
            $(document).on("click", ".upfront_payment", function (event) {
                event.preventDefault();
                var url = $(this).attr('data-href');
                var type = $(this).attr('data-type');
                bootbox.confirm({
                    message: 'Are you sure you want to do this?',
                    callback: function (confirmed) {
                        if (confirmed) {
                            $('#upfront_payment').attr('disabled', 'disabled');
                            $.ajax({
                                type: "GET",
                                enctype: 'multipart/form-data',
                                url: url,
                                processData: false,
                                contentType: false,
                                cache: false,
                                timeout: 600000,
                                success: function (data) {
                                    if ($.trim(data) == 'TRUE') {
                                        if (type == "Add") {
                                            toastr.success('Upfront payment set', 'Success!');
                                        } else {
                                            toastr.success('Upfront payment remove', 'Success!');
                                        }
                                        setTimeout(function () {
                                            window.location.href = window.location.href;
                                        }, 1000);
                                    } else {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    }
                                    $('#upfront_payment').removeAttr('disabled');
                                },
                                error: function (e) {
                                    $('#upfront_payment').removeAttr('disabled');
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                }
                            });
                        }
                    }
                });
                return false;
            });
            $('#uploadDesignerFilesFrm').submit(function (event) {
                event.preventDefault();
                var elem = document.getElementById("progress-bar-vector-animated");
                var intervel = 10;
                if (form_valid('#uploadDesignerFilesFrm')) {
                    $('.progress-upload-vector-design').removeClass('hide');
                    move(elem, intervel);
                    $('.uplaod_designer_vector_files_loader').show();
                    $('#uplaod_designer_files_button').attr('disabled', 'disabled');
                    var formData = new FormData($('#uploadDesignerFilesFrm')[0]);
                    $.ajax({
                        type: "POST",
                        enctype: 'multipart/form-data',
                        url: ADMIN_URL + 'order/upload-designer-files',
                        data: formData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 600000,
                        success: function (data) {
                            //                            console.log(data);
                            //                            return false;
                            if ($.trim(data) == 'TRUE') {
                                elem.style.width = "100%";
                                elem.innerHTML = "100%";
                                toastr.success('Files uploaded.', 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Something went wrong. Try again.', 'Error!');
                            }
                            $('.uplaod_designer_vector_files_loader').hide();
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                        },
                        error: function (e) {
                            $('.progress-upload-vector-design').addClass('hide');
                            $('.uplaod_designer_vector_files_loader').hide();
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                            toastr.error('Something went wrong. Try again.', 'Error!');
                        }
                    });
                }

                return false
            });
        }
    }
}();
$(document).on('change', '.status', function () {
    if (this.id == 'cancel') {
        $(document).find('.status_cancel_quotation_div').removeClass('hide').slideDown(1000);
        $(document).find('.status_quotation_div').slideUp(1000).addClass('hide');
        $(document).find('.status_accept_order_div').slideUp(1000).addClass('hide');
    } else if (this.id == 'send') {
        $(document).find('.status_quotation_div').removeClass('hide').slideDown(1000);
        $(document).find('.status_cancel_quotation_div').slideUp(1000).addClass('hide');
        $(document).find('.status_accept_order_div').slideUp(1000).addClass('hide');
    } else if (this.id == 'accept') {
        $(document).find('.status_accept_order_div').removeClass('hide').slideDown(1000);
        $(document).find('.status_quotation_div').slideUp(1000).addClass('hide');
        $(document).find('.status_cancel_quotation_div').slideUp(1000).addClass('hide');
    }
});
$(document).on('change', '.message-type', function () {
    if (this.id == 'message') {
        $(document).find('#image_file').removeClass('required');
        $(document).find('#image_place').removeClass('required');
        $(document).find('#description').addClass('required');
        $(document).find('.type_message').removeClass('hide').slideDown(1000);
        $(document).find('.type_image').slideUp(1000).addClass('hide');
        $(document).find('.type_image_message').slideUp(1000).addClass('hide');
    } else if (this.id == 'image') {
        if ($(document).find('#image_file_preview').attr('src') == '') {
            $(document).find('#image_file').addClass('required');
        } else {
            $(document).find('#image_file').removeClass('required');
        }
//        $(document).find('#image_file').addClass('required');
        $(document).find('#description').removeClass('required');
        $(document).find('#image_place').removeClass('required');
        $(document).find('.type_image').removeClass('hide').slideDown(1000);
        $(document).find('.type_message').slideUp(1000).addClass('hide');
        $(document).find('.type_image_message').slideUp(1000).addClass('hide');
    } else if (this.id == 'text-image') {
        if ($(document).find('#image_file_preview').attr('src') == '') {
            $(document).find('#image_file').addClass('required');
        } else {
            $(document).find('#image_file').removeClass('required');
        }
//        $(document).find('#image_file').addClass('required');
        $(document).find('#description').addClass('required');
        $(document).find('#image_place').addClass('required');
        $(document).find('.type_message').removeClass('hide').slideDown(1000);
        $(document).find('.type_image').removeClass('hide').slideDown(1000);
        $(document).find('.type_image_message').removeClass('hide').slideDown(1000);
    }
});
$(document).on('change', '#i_order_status', function () {
    if ($(this).val() == '5') {
        $(document).find('.designer_file').removeClass('required');
        $(document).find('.sewout_image_file').removeClass('required');
        $(document).find('.sample_image_file').removeClass('required');
    } else {
        if (!$(document).find('.sample_image_file').hasClass("required"))
            $(document).find('.sample_image_file').addClass('required');
        if (!$(document).find('.designer_file').hasClass("required"))
            $(document).find('.designer_file').addClass('required');
        if (!$(document).find('.sewout_image_file').hasClass("required"))
            $(document).find('.sewout_image_file').addClass('required');
    }
});
$(document).on('click', '.add_order_image_div', function () {
    var div_id = $(this).parents('.order_body').attr('data-value');
    if (div_id < ALLOW_FILE_COUNT) {
        var num = parseInt(div_id) + 1;
        var html = '<div class="order_body" data-value="' + num + '" id="order_body_' + num + '">' +
                '<div class="form-group row">' +
                '<label class="control-label col-md-2">Additional <br/> Image ' + div_id + '</label>' +
                '<div class="col-md-2">' +
                '<a href="javascript:void(0);" class="btn btn-sm blue-madison button-next your_design_btn" id="your_design_btn_' + num + '"><i class="fa fa-upload"></i> Upload design </a>' +
                '<input name="v_design[]" type="file" value="Upload design" id="your_design_file_' + num + '" class="hide required your_design_file">' +
                '<p style="color: #25377e;" class="pt5 uploaded-file-name" id="uploaded-file-name-' + num + '"></p>' +
                '</div>' +
                '<div class="col-md-1 margin-left-30">' +
                '<div class="form-group add_order_image_btn_div">' +
                '<a class="btn btn-sm blue-madison add_order_image_div btn-circle" href="javascript:void(0)" id="add_order_image_div_' + num + '">' +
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
function handleSiteSettingForm() {
    $("#update_site_setting").submit(function () {
        var form = $("#update_site_setting");
        form.find(".form-group").removeClass('has-error');
        if ($('#v_contact_us_desc').length > 0) {
            CKEDITOR.instances.v_contact_us_desc.updateElement();
            $('#v_contact_us_desc').val(CKEDITOR.instances['v_contact_us_desc'].getData());
        }

        if (form_valid("#update_site_setting")) {
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            var send_data = $("#update_site_setting").serialize();
            /* console.log($('#v_contact_us_bck_img img').prop('src'));
             if ($('#v_contact_us_bck_img').val() != '') {
             send_data += 'v_contact_us_bck_img='+$('#v_contact_us_bck_img').val();
             }
             console.log(send_data); */
            $.post($("#update_site_setting").attr("action"), send_data, function (data) {
                curObj.find('button[type=submit]').removeAttr('disabled');
                data = JSON.parse(data);
                if ($.trim(data.status) == 'TRUE') {
                    /*form.find('.alert-success').show();
                     form.find('.alert-danger').hide();*/
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    toastr.success('Site information saved.', 'Success!');
                    /*setTimeout(function () {
                     $(".alert-success").fadeOut(2000);
                     }, 4000);*/
                } else {
                    /*form.find('.alert-success').hide();
                     form.find('.alert-danger').show();*/
                    data = $.parseJSON(data);
                    $(data).each(function (i, val) {
                        $.each(val, function (key, v) {
                            $('#' + key).closest('.form-group').addClass('has-error');
                            $('#error_' + key).show();
                        });
                    });
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    toastr.error('You have some form errors. Please check below.', 'Error!');
                    $('.has-error .form-control').first().focus();
                }
            });
        } else {
            return false;
        }
        return false;
    });
    $("#update_free_setting").submit(function () {
        var form = $("#update_free_setting");
        form.find(".form-group").removeClass('has-error');
        if (form_valid("#update_free_setting")) {
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            var send_data = $("#update_free_setting").serialize();
            $.post($("#update_free_setting").attr("action"), send_data, function (data) {
                curObj.find('button[type=submit]').removeAttr('disabled');
                data = JSON.parse(data);
                if ($.trim(data.status) == 'TRUE') {
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    toastr.success('Free limit saved.', 'Success!');
                } else {
                    data = $.parseJSON(data);
                    $(data).each(function (i, val) {
                        $.each(val, function (key, v) {
                            $('#' + key).closest('.form-group').addClass('has-error');
                            $('#error_' + key).show();
                        });
                    });
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    toastr.error('You have some form errors. Please check below.', 'Error!');
                    $('.has-error .form-control').first().focus();
                }
            });
        } else {
            return false;
        }
        return false;
    });
}

function handleApiSettingForm() {
    $("#update_api_setting").submit(function () {
        var form = $("#update_api_setting");
        form.find(".form-group").removeClass('has-error');
        if ($('#v_contact_us_desc').length > 0) {
            CKEDITOR.instances.v_contact_us_desc.updateElement();
            $('#v_contact_us_desc').val(CKEDITOR.instances['v_contact_us_desc'].getData());
        }

        if (form_valid("#update_api_setting")) {
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            var send_data = $("#update_api_setting").serialize();
            /* console.log($('#v_contact_us_bck_img img').prop('src'));
             if ($('#v_contact_us_bck_img').val() != '') {
             send_data += 'v_contact_us_bck_img='+$('#v_contact_us_bck_img').val();
             }
             console.log(send_data); */
            $.post($("#update_api_setting").attr("action"), send_data, function (data) {
                curObj.find('button[type=submit]').removeAttr('disabled');
                data = JSON.parse(data);
                if ($.trim(data.status) == 'TRUE') {
                    /*form.find('.alert-success').show();
                     form.find('.alert-danger').hide();*/
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    toastr.success('Stripe API setting saved.', 'Success!');
                    $(document).find("#stripe_frm").slideUp("slow");
                    /*setTimeout(function () {
                     $(".alert-success").fadeOut(2000);
                     }, 4000);*/
                } else {
                    /*form.find('.alert-success').hide();
                     form.find('.alert-danger').show();*/
                    data = $.parseJSON(data);
                    $(data).each(function (i, val) {
                        $.each(val, function (key, v) {
                            $('#' + key).closest('.form-group').addClass('has-error');
                            $('#error_' + key).show();
                        });
                    });
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    toastr.error('You have some form errors. Please check below.', 'Error!');
                    $('.has-error .form-control').first().focus();
                }
            });
        } else {
            return false;
        }
        return false;
    });
}

function handlePayPalApiSettingForm() {
    $("#update_paypal_setting").submit(function () {
        var form = $("#update_paypal_setting");
        form.find(".form-group").removeClass('has-error');
        if ($('#v_contact_us_desc').length > 0) {
            CKEDITOR.instances.v_contact_us_desc.updateElement();
            $('#v_contact_us_desc').val(CKEDITOR.instances['v_contact_us_desc'].getData());
        }

        if (form_valid("#update_paypal_setting")) {
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            var send_data = $("#update_paypal_setting").serialize();
            /* console.log($('#v_contact_us_bck_img img').prop('src'));
             if ($('#v_contact_us_bck_img').val() != '') {
             send_data += 'v_contact_us_bck_img='+$('#v_contact_us_bck_img').val();
             }
             console.log(send_data); */
            $.post($("#update_paypal_setting").attr("action"), send_data, function (data) {
                curObj.find('button[type=submit]').removeAttr('disabled');
                data = JSON.parse(data);
                if ($.trim(data.status) == 'TRUE') {
                    /*form.find('.alert-success').show();
                     form.find('.alert-danger').hide();*/
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    toastr.success('PayPal API setting saved.', 'Success!');
                    $(document).find("#paypal_form").slideUp("slow");
                    /*setTimeout(function () {
                     $(".alert-success").fadeOut(2000);
                     }, 4000);*/
                } else {
                    /*form.find('.alert-success').hide();
                     form.find('.alert-danger').show();*/
                    data = $.parseJSON(data);
                    $(data).each(function (i, val) {
                        $.each(val, function (key, v) {
                            $('#' + key).closest('.form-group').addClass('has-error');
                            $('#error_' + key).show();
                        });
                    });
                    $("html, body").animate({
                        scrollTop: 0
                    }, 600);
                    toastr.error('You have some form errors. Please check below.', 'Error!');
                    $('.has-error .form-control').first().focus();
                }
            });
        } else {
            return false;
        }
        return false;
    });
}

function getNotification($no) {
    $.post(ADMIN_URL + 'header-notifications', {
        LatestId: notificationLatestId
    }, function (result) {
        if (result.notifications !== undefined) {
            var html = '';
            $.each(result.notifications, function (index, val) {
                var target = '';
                var nClass = '';
                if (val.is_payment_notification == '1') {
                    target = "target='_blank'";
                    nClass = 'monthly_notification';
                }
                html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
                        '<a href="' + val.url + '" ' + target + ' class="' + nClass + ' ' + val.e_read_class + '" data-id="' + val.notification_id + '"><div class="media-body clearfix">' + (val.read == '0' ? '<span class="noti-alert notification-noti-alert noti_payment_' + val.notification_id + '"></span>' : '') +
                        '<div class="notiMSG">' + (val.order_id == null ? '' : val.order_id + ' - ') + val.message + '</div>' +
                        '<div class="notiTimestamp text-muted">' + val.time + '</div>' +
                        '</div>' +
                        '</a>' +
                        '</li>';
            });
            if (html != '') {
                $('#header_notification_bar .no-notification').addClass('hide');
                $('#header_notification_bar .dropdown-menu-list .notification-boxs').prepend(html);
                $('#header_notification_bar .notification-boxs').removeClass('hide');
            } else {
//$('#header_notification_bar .notification-boxs').addClass('hide');
            }

            if (result.unreadCount !== undefined && result.unreadCount > 0) {
                $('#header_notification_bar .number-of-notification').removeClass('hide').text(result.unreadCount);
            } else {
                $('#header_notification_bar .number-of-notification').addClass('hide');
            }

            if (result.read_notification == 'true') {
                $('.notification-noti-alert').show();
                $('.notification-mark-all').removeClass('disabled');
            } else {
                $('.notification-noti-alert').hide();
                $('.notification-mark-all').addClass('disabled');
            }

            if (result.latestId != '') {
                notificationLatestId = result.latestId;
            }
        }
    });
}
$(document).ready(function () {
    $('#mark-all-admin').click(function (e) {
        e.preventDefault();
        $.ajax({
            type: "post",
            url: ADMIN_URL + "notifications/mark-all",
            success: function (response) {
                if (response != '0') {
                    getNotification(2);
                }
            }
        });
    });
    $('#mark-all-admin-chat').click(function (e) {
        e.preventDefault();
        $.ajax({
            type: "post",
            url: ADMIN_URL + "chat-notifications/mark-all",
            success: function (response) {
                if (response != '0') {
                    getChatNotification(2);
                }
            }
        });
    });
    $('#mark-all-admin-chat').click(function (e) {
        e.preventDefault();
        $.ajax({
            type: "post",
            url: ADMIN_URL + "notifications/mark-all",
            success: function (response) {
                if (check == '1') {
                    getNotification();
                }
            }
        });
    });
    $(document).on('click', '.monthly_notification', function () {
        var id = $(this).attr('data-id');
        $.ajax({
            type: 'GET',
            url: ADMIN_URL + 'notifications/mark-payment-notification/' + id,
            success: function (data) {
                if ($.trim(data) == "TRUE") {
                    $(".noti_payment_" + id).addClass('hide');
                    getNotification(2);
                }
            }
        });
    });
    $(document).on('click', '.start_work', function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        var new_id = $(this).attr('data-new');
        var old_id = $(this).attr('data-old');
        var stop_id = $(this).attr('data-stop');
        var hasClass = $(this).hasClass('alreadyDownloaded');
        $.get(ADMIN_URL + 'order/get_inprogress_order', {'order_id': id}, function (data) {
            if ($.trim(data) == 'FALSE') {
                toastr.error('You can\'t add more than 5 orders in in-progress', 'Error!');
                return false;
            } else {
                if (hasClass) {
                    if (typeof id !== 'undefined' && typeof stop_id != 'undefined') {
                        bootbox.confirm('You are currently working on order <b>#' + old_id + '</b></br> Are you sure want to work on new order <b>#' + new_id + '</b> ?', function (confirmed) {
                            if (confirmed) {
                                $.post(ADMIN_URL + 'order/start-order-tracker/' + id + '/' + stop_id, {'new_order_id': new_id, 'old_order_id': old_id}, function (data) {
                                    if ($.trim(data) == 'FALSE') {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    } else if ($.trim(data) == 'TRUE') {
                                        toastr.success('Tracker started for #' + new_id, 'Success!');
                                        window.location.reload();
                                    }
                                });
                            } else {
                                return true;
                            }
                        });
                    } else {
                        toastr.error('Something went wrong. Try again.', 'Error!');
                    }
                } else {
                    if (typeof id !== 'undefined') {
                        bootbox.confirm('Are you sure want to work on new order <b>#' + new_id + '</b> ?', function (confirmed) {
                            if (confirmed) {
                                $.post(ADMIN_URL + 'order/start-order-tracker/' + id, function (data) {
                                    if ($.trim(data) == 'FALSE') {
                                        toastr.error('Something went wrong. Try again.', 'Error!');
                                    } else if ($.trim(data) == 'TRUE') {
                                        toastr.success('Tracker started for #' + new_id, 'Success!');
                                        window.location.reload();
                                    }
                                });
                            } else {
                                return true;
                            }
                        });
                    } else {
                        toastr.error('Something went wrong. Try again.', 'Error!');
                    }
                }
            }
        });
    });
    $(document).on('click', '.stop_work', function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        var new_id = $(this).attr('data-new');
        if (typeof id !== 'undefined') {
            bootbox.confirm('Are you sure want to stop work on order <b>#' + new_id + '</b> ?', function (confirmed) {
                if (confirmed) {
                    $.post(ADMIN_URL + 'order/stop-order-tracker-indivisual/' + id, function (data) {
                        if ($.trim(data) == 'FALSE') {
                            toastr.error('Something went wrong. Try again.', 'Error!');
                        } else if ($.trim(data) == 'TRUE') {
                            toastr.success('Tracker stopped for ' + new_id + '.', 'Success!');
                            window.location.reload();
                        }
                    });
                } else {
                    return true;
                }
            });
        } else {
            toastr.error('Something went wrong. Try again.', 'Error!');
        }
    });
    $(document).on('click', '.alreadyDownloadedDesign', function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        var old_id = $(this).attr('data-old');
        var new_id = $(this).attr('data-new');
        var download_url = $(this).attr('data-download');
        var href = $(this).attr('href');
        if (typeof id !== 'undefined') {
            $.get(ADMIN_URL + 'order/get_inprogress_order', {'order_id': id}, function (data) {
                if ($.trim(data) == 'FALSE') {
                    toastr.error('You can\'t hold more than 5 orders in in-progress', 'Error!');
                    return false;
                } else {
                    bootbox.confirm('You are currently working on order <b>#' + old_id + '</b></br> Are you sure want to work on new order <b>#' + new_id + '</b> ?', function (confirmed) {
                        if (confirmed) {
                            $.post(ADMIN_URL + 'order/stop-order-tracker/' + id, {'new_order_id': new_id, 'old_order_id': old_id}, function (data) {
                                if ($.trim(data) == 'FALSE') {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                } else if ($.trim(data) == 'TRUE') {
                                    $(document).find('.alreadyDownloadedDesign').attr('download', download_url);
                                    $(document).find('.alreadyDownloadedDesign').removeAttr('data-id').removeAttr('data-old').removeAttr('data-new').removeAttr('data-download').attr('class', '');
                                    window.location.href = href;
                                }
                            });
                        } else {
                            return true;
                        }
                    });
                }
            });
        } else {
            toastr.error('Something went wrong. Try again.', 'Error!');
        }
    });
});
function getChatNotification($no) {
    $.post(ADMIN_URL + 'chat-notifications', {
        LatestId: chatLatestId
    }, function (result) {
        if (result.notifications !== undefined) {
            var html = '';
            $.each(result.notifications, function (index, val) {
//                console.log('message_de',val.message);
//                var message_de = decodeURIComponent(escape(val.message));
                var message_de = val.message;
                html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
                        '<a href="' + val.url + '"><div class="media-body clearfix">' + (val.read == '0' ? '<span class="noti-alert chat-noti-alert"></span>' : '') +
                        '<div class="notiMSG">' + val.order_id + ' - ' + message_de + '</div>' +
                        '<div class="notiTimestamp text-muted">' + val.time + '</div>' +
                        '</div>' +
                        '</a>' +
                        '</li>';
            });
            if (html != '') {
                $('#chat_notification_bar .no-chat').addClass('hide');
                $('#chat_notification_bar .chat-boxs').prepend(html);
            }

            var sent_html = '';
            if (result.sent_notifications !== undefined) {
                $.each(result.sent_notifications, function (index, val) {
//                  console.log('sent_message_de',val.message);
//                  var sent_message_de = decodeURIComponent(escape(val.message));
                    var sent_message_de = val.message;
                    sent_html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
                            '<a href="' + val.url + '"><div class="media-body clearfix">' + (val.read == '0' ? '<span class="noti-alert chat-noti-alert"></span>' : '') +
                            '<div class="notiMSG">' + sent_message_de + '</div>' +
                            '<div class="notiTimestamp text-muted">' + val.time + '</div>' +
                            '</div>' +
                            '</a>' +
                            '</li>';
                });
            }
            if (sent_html != '') {
                $('#chat_notification_bar .no-sent-chat').addClass('hide');
                $('#chat_notification_bar .sent-chat-boxs').prepend(sent_html);
            }

            if (result.unreadCount !== undefined && result.unreadCount > 0) {
                $('#chat_notification_bar .number-of-chat').removeClass('hide').text(result.unreadCount);
            } else {
                $('#chat_notification_bar .number-of-chat').addClass('hide');
            }

            if (result.read_notification == 'true') {
                $('.chat-noti-alert').show();
                $('.chat-mark-all').removeClass('disabled');
            } else {
                $('.chat-noti-alert').hide();
                $('.chat-mark-all').addClass('disabled');
            }

            if (result.latestId != '') {
                chatLatestId = result.latestId;
            }

            setTimeout(function () {
                getChatNotification(2);
            }, 10000)
        }
    });
}

function getConatctNotification($no) {
    $.post(ADMIN_URL + 'contact-notifications', {
    }, function (result) {
        if (result.unreadCount !== undefined && result.unreadCount > 0) {
            $('#contact_notification_bar .contact_noti_alert').removeClass('hide');
        } else {
            $('#contact_notification_bar .contact_noti_alert').addClass('hide');
        }
// setTimeout(function () {
//     getConatctNotification(2);
// }, 10000)

    });
}

function getRequestNotification($no) {
    $.post(ADMIN_URL + 'request-notifications', {
    }, function (result) {
        if (result.unreadCount !== undefined && result.unreadCount > 0) {
            $('#request_notification_bar .access_noti_alert').removeClass('hide');
        } else {
            $('#request_notification_bar .access_noti_alert').addClass('hide');
        }
// setTimeout(function () {
//     getRequestNotification(2);
// }, 10000)

    });
}

function startTimer(duration, display) {
    var timer = duration, minutes, seconds;
    setInterval(function () {
        minutes = parseInt(timer / 60, 10);
        seconds = parseInt(timer % 60, 10);
        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;
        display.textContent = minutes + ":" + seconds;
        if (++timer < 0) {
            timer = duration;
        }
    }, 1000);
}
