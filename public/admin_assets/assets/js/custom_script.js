var timeoutID;
var email_flag = true; // for email unique validation
var notificationLatestId = '';
//var ADMIN_URL = 'http://localhost:8000/admin/';
$('.date_picker_new').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true
});
$(document).ready(function () {
    $('.form-check-input-styled').uniform();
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
    $(document).on('click', '.filter-cancel', function () {
        $('.filter-selectpicker .selectpicker').val('default').selectpicker('refresh');
    });

    function searchOrder() {
        var orderId = $(document).find('#search_order_id').val();
        if ($.trim(orderId) !== '') {
            $(document).find('#search_order_btn').text('Searching...').attr('disabled', 'disabled');
            $.post(ADMIN_URL + 'search-order', {
                orderId: orderId
            }, function (data) {
                if (data.status == 'TRUE') {
                    window.location.href = data.url;
                } else if (data.status == 'NOT_FOUND') {
                    $(document).find('#order_search_error').text('The order id not found.').removeClass('hide');
                } else {
                    $(document).find('#order_search_error').text('Something went wrong. Try again.').removeClass('hide');
                }
                $(document).find('#search_order_btn').text('Search').removeAttr('disabled');
            });
        } else {
            $(document).find('#order_search_error').text('Please enter order Id.').removeClass('hide');
        }
    }

    /*$(".fancybox-button").fancybox({
     groupAttr: 'data-rel',
     prevEffect: 'none',
     nextEffect: 'none',
     closeBtn: true,
     helpers: {
     title: {
     type: 'inside'
     }
     }
     });*/

    $(document).on('click', '.copy', function () {
        var $temp = $("<input>");
        $("body").append($temp);
        $temp.val($(this).data('url')).select();
        document.execCommand("copy");
        $temp.remove();
    });
    $(document).on('click', '.open-login-confirmation-popup', function () {
        var url = $(this).attr('data-href');
        var username = $(this).attr('data-username');
        bootbox.confirm({
            message: "Are you sure want to log in as '" + username + "'?",
            buttons: {
                confirm: {
                    label: 'Yes',
                    className: 'btn-success'
                },
                cancel: {
                    label: 'No',
                    className: 'btn-danger'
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
                    className: 'btn-success'
                },
                cancel: {
                    label: 'No',
                    className: 'btn-danger'
                }
            },
            callback: function (result) {
                if (result) {
                    $.ajax({
                        type: "POST",
                        url: "customers/reset-password",
                        data: {'id': id},
                        success: function (response) {
                            if (response == "TRUE") {
                                $('#status_success').hide();
                                $('#reset_password_success').show();
                                $('#reset_password_error').hide();
                                setTimeout(function () {
                                    $("#reset_password_success").fadeOut(2000);
                                }, 4000);
                            } else {
                                $('#reset_password_success').hide();
                                $('#reset_password_error').show();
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
        getNotification(1);
    }

    if ($('#chat_notification_bar').length > 0) {
        getChatNotification(1);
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
            bootbox.prompt({required: true, title: 'Are you sure you want to delete this record? please give remark. ' + deleteMsg,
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
        alert("TEST");
        var url = $(this).attr('delete-url');
        var arrId = $(this).attr('rel');
        var deleteMsg = $(this).attr('delete-msg');
        if (deleteMsg == undefined) {
            deleteMsg = "";
        }
        var el = $(this);
        if (arrId != '') {
            bootbox.confirm({message: 'Are you sure you want to delete this record?' + deleteMsg,
                callback: function (confirmed) {
                    if (confirmed) {
                        $.get(url, function (data) {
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
                    }
                }
            });

        }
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
                        if (result == 'TRUE') {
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
                            window.location.href = $("#redirect_url").val();
                        } else {
                            window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                        }
                    } else {
                        form.find('.duplicate_name_error').show();
                        $("#btn_usp_intro").text("Save");
                        $("#btn_usp_intro").append("<i class='fa fa-check-square-o'></i>");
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
    $("#frmAddDefaultMessage").submit(function () {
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
            $('.required_captcha').html("");
            jQuery('#g-recaptcha-response').val('');
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            if ($('#image_val img').prop('src') != undefined && $('#image_val img').prop('src') != '') {
                $('#v_logo_val').val($('#image_val img').prop('src'));
            }

            var send_data = $("#frmAdd_new").serialize();
            $.post($("#frmAdd_new").attr("action"), send_data, function (data) {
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
                        window.location.href = window.location.href;
                    } else {
                        save_and_continue_flag = false;
                        window.location.href = (window.location.href).replace('/add', '');
                    }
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
    if (test = $("input[type=checkbox]:not(.toggle), input[type=radio]:not(.toggle)")) {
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
            var send_data = $("#update_profile").serialize();
            $.post($("#update_profile").attr("action"), send_data, function (data) {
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
                    $('.has-error .form-control').first().focus();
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
                if (data == 'TRUE') {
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
                var postData = {
                    order_id: order_id,
                    remark: remark,
                    order_designer_id: designerId
                };
                if ($.trim(designerId) != '' && $.trim(remark) != '') {
//                    if ($('#order_designer_id').attr('old-value') != designerId) {
                    $('#change_order_designer').attr('disabled', 'disabled');
                    $.post(ADMIN_URL + 'order/assign-designer', postData, function (data) {
                        if (data == 'TRUE') {
                            toastr.success('Order accepted.', 'Success!');
                            setTimeout(function () {
                                window.location.href = window.location.href;
                            }, 1000);
                        } else {
                            toastr.error('Please try again later.', 'Error!');
                        }
                        $('#change_order_designer').removeAttr('disabled');
                    }).fail(function (response) {
                        $('#change_order_designer').removeAttr('disabled');
                        toastr.error('Please try again later.', 'Error!');
                    });
//                    } else {
//                        toastr.error('Please change value before click on the submit button.', 'Error!');
//                    }
                } else {
                    $('#order_designer_id').focus();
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
                            if (data == 'TRUE') {
                                toastr.success('Additional cost saved.', 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Please try again later.', 'Error!');
                            }
                            $('#additional_cost_submit').removeAttr('disabled');
                        }).fail(function (response) {
                            $('#additional_cost_submit').removeAttr('disabled');
                            toastr.error('Please try again later.', 'Error!');
                        });
                    } else {
                        toastr.error('Please change additional cost.',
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
                        $(this).closest('div').find('.help-block-error').remove();
                        $(this).closest('div').find('.file-name').text(file.name);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: 'sewout_image_file'},
                            success: function (data) {
                                if (data == "FALSE") {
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
                        $(this).closest('div').find('.help-block-error').remove();
                        $(this).closest('div').find('.file-name').text(file.name);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: 'sample_image_file'},
                            success: function (data) {
                                if (data == "FALSE") {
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
                    $(this).closest('div').find('.file-name').text('');
                    toastr.error('Sample File ' + div + ' name should contains OrderID ' + v_order_id + '.', 'Error!');
                    $(this).val('');
                    return false;
                }
            });
            $(document).on('click', '.add_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                if (div_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var html = '<div class="row static-info mb-20 sample_body" data-value="' + num + '" id="sample_body_' + num + '">' +
                            '<div class="col-md-2 name pr0"></div>' +
                            '<div class="col-md-9 value pl0">' + '<button class="btn btn-sm default filter-cancel btn-circle sample_image_file_button" id="sample_image_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
                            '<span class="file-name"></span>' +
                            '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<a class="btn blue-madison btn-circle add_sample_image_div" href="javascript:void(0)" id="add_sample_image_div_' + num + '">' +
                            '<i class="fa fa-plus"></i>' +
                            ' </a>' +
                            '</div>' +
                            '</div>';
                    $(this).parents('.sample_div').append(html);
                    $('#add_sample_image_div_' + div_id).remove();
                }
            });
            $(document).on('click', '.add_designed_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                if (div_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var html = '<div class="row static-info mb-20 sample_body" data-value="' + num + '" id="sample_body_' + num + '">' +
                            '<div class="col-md-11 value pl0">' + '<button class="btn btn-sm default filter-cancel btn-circle sample_image_file_button" id="sample_image_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
                            '<span class="file-name" style="margin-right: 4px;"></span>' +
                            '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                            '<button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_files_btn_' + num + '">Upload <i class="fa fa-check-square-o"></i></button>' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<a class="btn blue-madison btn-circle add_designed_sample_image_div" href="javascript:void(0)" id="add_designed_sample_image_div_' + num + '">' +
                            '<i class="fa fa-plus"></i>' +
                            ' </a>' +
                            '</div>' +
                            '</div>';
                    $(this).parents('.sample_div').append(html);
                    $('#upload_files_btn_' + div_id).remove();
                    $('#add_designed_sample_image_div_' + div_id).remove();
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
                        $(this).closest('div').find('.help-block-error').remove();
                        $(this).closest('div').find('.file-name').text(file.name);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: type},
                            success: function (data) {
                                if (data == "FALSE") {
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
                if (div_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var html = '<div class="row static-info mb-20 designer_body" data-value="' + num + '" id="designer_body_' + num + '">' +
                            '<div class="col-md-2 name pr0"></div>' +
                            '<div class="col-md-9 value pl0">' + '<button class="btn btn-sm default filter-cancel btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
                            '<span class="file-name"></span>' +
                            '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<a class="btn blue-madison btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_' + num + '">' +
                            '<i class="fa fa-plus"></i>' +
                            ' </a>' +
                            '</div>' +
                            '</div>';
                    $(this).parents('.designer_div').append(html);
                    $('#add_designer_image_div_' + div_id).remove();
                }
            });
            $(document).on('click', '.add_designed_designer_image_div', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                if (div_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var html = '<div class="row static-info mb-20 designer_body" data-value="' + num + '" id="designer_body_' + num + '">' +
                            '<div class="col-md-11 value pl0">' + '<button class="btn btn-sm default filter-cancel btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
                            '<span class="file-name" style="margin-right: 4px;"></span>' +
                            '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                            '<button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_dfiles_btn_' + num + '">Upload <i class="fa fa-check-square-o"></i></button>' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<a class="btn blue-madison btn-circle add_designed_designer_image_div" href="javascript:void(0)" id="add_designed_designer_image_div_' + num + '">' +
                            '<i class="fa fa-plus"></i>' +
                            ' </a>' +
                            '</div>' +
                            '</div>';
                    $(this).parents('.designer_div').append(html);
                    $('#upload_dfiles_btn_' + div_id).remove();
                    $('#add_designed_designer_image_div_' + div_id).remove();
                }
            });
            $("#quotation_image_file").change(function () {
                var file = this.files[0];
                if (1 /* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
                    $(this).closest('div').find('.help-block-error').remove();
                    $(this).closest('div').find('.file-name').text(file.name);
                } else {
                    $(this).closest('div').find('.file-name').text('');
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg)', 'Error!');
                    return false;
                }
            });
            $('#uploadDesignerFilesFrm').submit(function (event) {
                event.preventDefault();
                if (form_valid('#uploadDesignerFilesFrm')) {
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
                            if (data == 'TRUE') {
                                toastr.success('Files uploaded.', 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Please try again later.', 'Error!');
                            }
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                        },
                        error: function (e) {
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                            toastr.error('Please try again later.', 'Error!');
                        }
                    });
                }

                return false
            });
            $('#uploadDigitizerFilesFrm').submit(function (event) {
                event.preventDefault();
                if (form_valid('#uploadDigitizerFilesFrm')) {
                    $('#uplaod_designer_files_button').attr('disabled', 'disabled');
                    var formData = new FormData($('#uploadDigitizerFilesFrm')[0]);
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
                            if (data == 'TRUE') {
                                toastr.success('Files uploaded.', 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Please try again later.', 'Error!');
                            }
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                        },
                        error: function (e) {
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                            toastr.error('Please try again later.', 'Error!');
                        }
                    });
                }

                return false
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
                if ($.trim(designerId) != '' && $.trim(remark) != '') {
//                    if ($('#order_designer_id').attr('old-value') != designerId) {
                    $('#change_order_designer').attr('disabled', 'disabled');
                    $.post(ADMIN_URL + 'order/assign-designer', postData, function (data) {
                        if (data == 'TRUE') {
                            toastr.success('Order accepted.', 'Success!');
                            setTimeout(function () {
                                window.location.href = window.location.href;
                            }, 1000);
                        } else {
                            toastr.error('Please try again later.', 'Error!');
                        }
                        $('#change_order_designer').removeAttr('disabled');
                    }).fail(function (response) {
                        $('#change_order_designer').removeAttr('disabled');
                        toastr.error('Please try again later.', 'Error!');
                    });
//                    } else {
//                        toastr.error('Please change value before click on the submit button.', 'Error!');
//                    }
                } else {
                    $('#order_designer_id').focus();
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
                            if (data == 'TRUE') {
                                toastr.success('Additional cost saved.', 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Please try again later.', 'Error!');
                            }
                            $('#additional_cost_submit').removeAttr('disabled');
                        }).fail(function (response) {
                            $('#additional_cost_submit').removeAttr('disabled');
                            toastr.error('Please try again later.', 'Error!');
                        });
                    } else {
                        toastr.error('Please change additional cost.',
                                'Error!');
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
                        $(this).closest('div').find('.help-block-error').remove();
                        $(this).closest('div').find('.file-name').text(file.name);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: 'sample_image_file'},
                            success: function (data) {
                                if (data == "FALSE") {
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
                    $(this).closest('div').find('.file-name').text('');
                    toastr.error('Sample File ' + div + ' name should contains OrderID.', 'Error!');
                    $(this).val('');
                    return false;
                }
            });
            $(document).on('click', '.add_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                if (div_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var html = '<div class="row static-info mb-20 sample_body" data-value="' + num + '" id="sample_body_' + num + '">' +
                            '<div class="col-md-2 name pr0"></div>' +
                            '<div class="col-md-9 value pl0">' + '<button class="btn btn-sm default filter-cancel btn-circle sample_image_file_button" id="sample_image_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
                            '<span class="file-name"></span>' +
                            '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<a class="btn blue-madison btn-circle add_sample_image_div" href="javascript:void(0)" id="add_sample_image_div_' + num + '">' +
                            '<i class="fa fa-plus"></i>' +
                            ' </a>' +
                            '</div>' +
                            '</div>';
                    $(this).parents('.sample_div').append(html);
                    $('#add_sample_image_div_' + div_id).remove();
                }
            });
            $(document).on('click', '.add_designed_sample_image_div', function () {
                var div_id = $(this).parents('.sample_body').attr('data-value');
                if (div_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var html = '<div class="row static-info mb-20 sample_body" data-value="' + num + '" id="sample_body_' + num + '">' +
                            '<div class="col-md-11 value pl0">' + '<button class="btn btn-sm default filter-cancel btn-circle sample_image_file_button" id="sample_image_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
                            '<span class="file-name"></span>' +
                            '<input type="file" name="sample_image_file[]" class="sample_image_file" id="sample_image_file_' + num + '" style="display: none;">' +
                            '<button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_files_btn_' + num + '">Upload <i class="fa fa-check-square-o"></i></button>' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<a class="btn blue-madison btn-circle add_designed_sample_image_div" href="javascript:void(0)" id="add_designed_sample_image_div_' + num + '">' +
                            '<i class="fa fa-plus"></i>' +
                            ' </a>' +
                            '</div>' +
                            '</div>';
                    $(this).parents('.sample_div').append(html);
                    $('#upload_files_btn_' + div_id).remove();
                    $('#add_designed_sample_image_div_' + div_id).remove();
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
                    if (1 /* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
                        $(this).closest('div').find('.help-block-error').remove();
                        $(this).closest('div').find('.file-name').text(file.name);
                        $.ajax({
                            type: 'POST',
                            url: ADMIN_URL + 'order/upload-file-validation',
                            data: {file: str, order_id: v_order_id, type: 'digitize_file'},
                            success: function (data) {
                                if (data == "FALSE") {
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
                if (div_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var html = '<div class="row static-info mb-20 designer_body" data-value="' + num + '" id="designer_body_' + num + '">' +
                            '<div class="col-md-2 name pr0"></div>' +
                            '<div class="col-md-9 value pl0">' + '<button class="btn btn-sm default filter-cancel btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
                            '<span class="file-name"></span>' +
                            '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<a class="btn blue-madison btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_' + num + '">' +
                            '<i class="fa fa-plus"></i>' +
                            ' </a>' +
                            '</div>' +
                            '</div>';
                    $(this).parents('.designer_div').append(html);
                    $('#add_designer_image_div_' + div_id).remove();
                }
            });
            $(document).on('click', '.add_designed_designer_image_div', function () {
                var div_id = $(this).parents('.designer_body').attr('data-value');
                if (div_id < ALLOW_FILE_COUNT) {
                    var num = parseInt(div_id) + 1;
                    var html = '<div class="row static-info mb-20 designer_body" data-value="' + num + '" id="designer_body_' + num + '">' +
                            '<div class="col-md-11 value pl0">' + '<button class="btn btn-sm default filter-cancel btn-circle designer_file_button" id="designer_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
                            '<span class="file-name"></span>' +
                            '<input type="file" name="designer_file[]" class="designer_file" id="designer_file_' + num + '" style="display: none;">' +
                            '<button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_dfiles_btn_' + num + '">Upload <i class="fa fa-check-square-o"></i></button>' +
                            '</div>' +
                            '<div class="col-md-1">' +
                            '<a class="btn blue-madison btn-circle add_designed_designer_image_div" href="javascript:void(0)" id="add_designed_designer_image_div_' + num + '">' +
                            '<i class="fa fa-plus"></i>' +
                            ' </a>' +
                            '</div>' +
                            '</div>';
                    $(this).parents('.designer_div').append(html);
                    $('#upload_dfiles_btn_' + div_id).remove();
                    $('#add_designed_designer_image_div_' + div_id).remove();
                }
            });
            $('#uploadDesignerFilesFrm').submit(function (event) {
                event.preventDefault();
                if (form_valid('#uploadDesignerFilesFrm')) {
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
                            if (data == 'TRUE') {
                                toastr.success('Files uploaded.', 'Success!');
                                setTimeout(function () {
                                    window.location.href = window.location.href;
                                }, 1000);
                            } else {
                                toastr.error('Please try again later.', 'Error!');
                            }
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                        },
                        error: function (e) {
                            $('#uplaod_designer_files_button').removeAttr('disabled');
                            toastr.error('Please try again later.', 'Error!');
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
                html += '<li class="' + (val.read == '0' ? 'active' : '') + '"> <a href="' + val.url + '"> <span class="time">' + val.time + '</span> <span class="details">' + val.message + '</span> </a></li>';
            });
            if (html != '') {
                $('#header_notification_bar li.no-notification').addClass('hide');
                $('#header_notification_bar .dropdown-menu-list').prepend(html);
            }

            if (result.unreadCount !== undefined && result.unreadCount > 0) {
                $('#header_notification_bar .number-of-notification').removeClass('hide').text(result.unreadCount);
            } else {
                $('#header_notification_bar .number-of-notification').addClass('hide');
            }

            if (result.latestId != '') {
                notificationLatestId = result.latestId;
            }

            setTimeout(function () {
                getNotification(2);
            }, 10000)
        }
    });
}

function getChatNotification($no) {
    $.post(ADMIN_URL + 'chat-notifications', {
        LatestId: chatLatestId
    }, function (result) {
        if (result.notifications !== undefined) {
            var html = '';
            $.each(result.notifications, function (index, val) {
                html += '<li class="' + (val.read == '0' ? 'active' : '') + '"> <a href="' + val.url + '"> <span class="time">' + val.time + '</span> <span class="details">' + val.message + '</span> </a></li>';
            });
            if (html != '') {
                $('#chat_notification_bar li.no-chat').addClass('hide');
                $('#chat_notification_bar .chat_list').prepend(html);
            }

            if (result.unreadCount !== undefined && result.unreadCount > 0) {
                $('#chat_notification_bar .number-of-chat').removeClass('hide').text(result.unreadCount);
            } else {
                $('#chat_notification_bar .number-of-chat').addClass('hide');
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
