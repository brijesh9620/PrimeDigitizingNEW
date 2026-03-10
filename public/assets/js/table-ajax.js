var project_array, TableAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#datatable_ajax");
                e.init({
                    src: $("#datatable_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "Showing page _PAGE_ of _PAGES_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
                        responsive: true,
                        lengthMenu: [
                            [10, 20, 50, 100, 150],
                            [10, 20, 50, 100, 150]
                        ],
                        pageLength: 10,
                        ajax: {
                            url: t
                        },
                        columnDefs: [{
                                targets: "no-sort",
                                orderable: !1
                            }],
                        displayStart: 0,
                        fnRowCallback: function (t, a, e, n) {
                            /*   setTimeout(function() {
                             $(t).find(".make-switch").bootstrapSwitch()
                             }, 1) */
                        },
                        order: a,
                        fnDrawCallback: function (oSettings) {
                            //For Row Colors
                            $(".customer_sew_out").bootstrapToggle();
                            console.log('here');
                            if(typeof oSettings.json.totalAmount !== 'undefined'){
                                $('.totalAmount').html(oSettings.json.totalAmount);
                            }
                            $('span.row-type').each(function () {
                                var color = $(this).attr('row-color');

                                if (color !== '') {
                                    $(this).closest('tr').addClass(color);
                                }
                            });
                        },
                    }
                }), e.getTableWrapper().on("click", ".table-group-action-submit", function (t) {
                    t.preventDefault();
                    var a = $(".table-group-action-input", e.getTableWrapper()),
                            o = $(".table-group-action-url", e.getTableWrapper()).val();
                    if ("" != a.val() && e.getSelectedRowsCount() > 0) {
                        var c = {};
                        c.action = a.val(), c.ids = e.getSelectedRows(), $.post(o, c, function (t) {
                            if ("TRUE" == t) {
                                send_data_action = c.action.toLowerCase(), "active" == send_data_action ? send_data_action = "activated" : "inactive" == send_data_action ? send_data_action = "inactivated" : "approved" == send_data_action ? send_data_action = "approved" : send_data_action = "deleted", Metronic.alert({
                                    type: "success",
                                    icon: "check",
                                    message: "Record has been " + send_data_action + " successfully.",
                                    container: e.getTableWrapper(),
                                    place: "prepend"
                                }), $.each(c.ids, function (t, a) {
                                    "Active" == c.action ? ($("tbody > tr > td > .status_" + a, n).addClass("label-success"), $("tbody > tr > td > .status_" + a, n).removeClass("label-danger"), $("tbody > tr > td > .status_" + a, n).text(c.action)) : "Inactive" == c.action ? ($("tbody > tr > td > .status_" + a, n).addClass("label-danger"), $("tbody > tr > td > .status_" + a, n).removeClass("label-success"), $("tbody > tr > td > .status_" + a, n).text(c.action)) : "Approved" == c.action ? $("tbody > tr > td > .status_" + a, n).text(c.action) : $("tbody > tr > td  .delete_" + a, n).closest("tr").fadeOut(1500, function () {
                                        $(this).closest("tr").remove(), $("#datatable_ajax tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#datatable_ajax").DataTable().ajax.reload(), setTimeout(function () {
                                    $(".alert-success").fadeOut(4e3)
                                }, 3e3);
                                var a = $('tbody > tr > td:nth-child(1) input[type="checkbox"]', n);
                                $(this).is(":checked");
                                $(a).each(function () {
                                    $(this).attr("checked", !1)
                                }), $(".table-group-action-input").val(""), $(".group-checkable").attr("checked", !1), $.uniform.update(a, n), $.uniform.update($(".group-checkable", n))
                            }
                        })
                    } else
                        "" == a.val() ? Metronic.alert({
                            type: "danger",
                            icon: "warning",
                            message: "Please select an action",
                            container: e.getTableWrapper(),
                            place: "prepend"
                        }) : 0 === e.getSelectedRowsCount() && Metronic.alert({
                            type: "danger",
                            icon: "warning",
                            message: "No record selected",
                            container: e.getTableWrapper(),
                            place: "prepend"
                        })
                }), /* $(".form-filter").val(""), */ $(document).on("click", "#export_to_excel", function (t) {
                    var a = $("#datatable_ajax").DataTable().ajax.params(),
                            a = $.param(a),
                            e = $(this).attr("action-url");
                    window.location.href = e + "?" + a
                })
            };
    return {
        init: function (t, n) {
            a(), void 0 == n && (n = ""), e(t, n)
        }
    }
}();

var project_array, LoginLogsAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#login_logs_ajax");
                e.init({
                    src: $("#login_logs_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        lengthMenu: [
                            [10, 20, 50, 100, 150],
                            [10, 20, 50, 100, 150]
                        ],
                        pageLength: 10,
                        ajax: {
                            url: t
                        },
                        columnDefs: [{
                                targets: "no-sort",
                                orderable: !1
                            }],
                        displayStart: 0,
                        fnRowCallback: function (t, a, e, n) {
                            /*   setTimeout(function() {
                             $(t).find(".make-switch").bootstrapSwitch()
                             }, 1) */
                        },
                        order: a,
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            $(".customer_sew_out").bootstrapToggle();
                            if(typeof oSettings.json.totalAmount !== 'undefined'){
                                $('.totalAmount').html(oSettings.json.totalAmount);
                            }
                            $('span.row-type').each(function () {
                                var color = $(this).attr('row-color');

                                if (color !== '') {
                                    $(this).closest('tr').addClass(color);
                                }
                            });
                        },
                    }
                }), e.getTableWrapper().on("click", ".table-group-action-submit", function (t) {
                    t.preventDefault();
                    var a = $(".table-group-action-input", e.getTableWrapper()),
                            o = $(".table-group-action-url", e.getTableWrapper()).val();
                    if ("" != a.val() && e.getSelectedRowsCount() > 0) {
                        var c = {};
                        c.action = a.val(), c.ids = e.getSelectedRows(), $.post(o, c, function (t) {
                            if ("TRUE" == t) {
                                send_data_action = c.action.toLowerCase(), "active" == send_data_action ? send_data_action = "activated" : "inactive" == send_data_action ? send_data_action = "inactivated" : "approved" == send_data_action ? send_data_action = "approved" : send_data_action = "deleted", Metronic.alert({
                                    type: "success",
                                    icon: "check",
                                    message: "Record has been " + send_data_action + " successfully.",
                                    container: e.getTableWrapper(),
                                    place: "prepend"
                                }), $.each(c.ids, function (t, a) {
                                    "Active" == c.action ? ($("tbody > tr > td > .status_" + a, n).addClass("label-success"), $("tbody > tr > td > .status_" + a, n).removeClass("label-danger"), $("tbody > tr > td > .status_" + a, n).text(c.action)) : "Inactive" == c.action ? ($("tbody > tr > td > .status_" + a, n).addClass("label-danger"), $("tbody > tr > td > .status_" + a, n).removeClass("label-success"), $("tbody > tr > td > .status_" + a, n).text(c.action)) : "Approved" == c.action ? $("tbody > tr > td > .status_" + a, n).text(c.action) : $("tbody > tr > td  .delete_" + a, n).closest("tr").fadeOut(1500, function () {
                                        $(this).closest("tr").remove(), $("#login_logs_ajax tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#login_logs_ajax").DataTable().ajax.reload(), setTimeout(function () {
                                    $(".alert-success").fadeOut(4e3)
                                }, 3e3);
                                var a = $('tbody > tr > td:nth-child(1) input[type="checkbox"]', n);
                                $(this).is(":checked");
                                $(a).each(function () {
                                    $(this).attr("checked", !1)
                                }), $(".table-group-action-input").val(""), $(".group-checkable").attr("checked", !1), $.uniform.update(a, n), $.uniform.update($(".group-checkable", n))
                            }
                        })
                    } else
                        "" == a.val() ? Metronic.alert({
                            type: "danger",
                            icon: "warning",
                            message: "Please select an action",
                            container: e.getTableWrapper(),
                            place: "prepend"
                        }) : 0 === e.getSelectedRowsCount() && Metronic.alert({
                            type: "danger",
                            icon: "warning",
                            message: "No record selected",
                            container: e.getTableWrapper(),
                            place: "prepend"
                        })
                }), /* $(".form-filter").val(""), */ $(document).on("click", "#export_to_excel", function (t) {
                    var a = $("#login_logs_ajax").DataTable().ajax.params(),
                            a = $.param(a),
                            e = $(this).attr("action-url");
                    window.location.href = e + "?" + a
                })
            };
    return {
        init: function (t, n) {
            a(), void 0 == n && (n = ""), e(t, n)
        }
    }
}();

var project_array, InvoiceTableAJax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#invoice_table_ajax");
                e.init({
                    src: $("#invoice_table_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        lengthMenu: [
                            [10, 20, 50, 100, 150],
                            [10, 20, 50, 100, 150]
                        ],
                        pageLength: 10,
                        ajax: {
                            url: t
                        },
                        columnDefs: [{
                                targets: "no-sort",
                                orderable: !1
                            }],
                        displayStart: 0,
                        fnRowCallback: function (t, a, e, n) {
                            /*   setTimeout(function() {
                             $(t).find(".make-switch").bootstrapSwitch()
                             }, 1) */
                        },
                        order: a,
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            $(".customer_sew_out").bootstrapToggle();
                            if(typeof oSettings.json.totalAmount !== 'undefined'){
                                $('.totalAmount').html(oSettings.json.totalAmount);
                            }
                            $('span.row-type').each(function () {
                                var color = $(this).attr('row-color');

                                if (color !== '') {
                                    $(this).closest('tr').addClass(color);
                                }
                            });
                        },
                    }
                }), e.getTableWrapper().on("click", ".table-group-action-submit", function (t) {
                    t.preventDefault();
                    var a = $(".table-group-action-input", e.getTableWrapper()),
                            o = $(".table-group-action-url", e.getTableWrapper()).val();
                    if ("" != a.val() && e.getSelectedRowsCount() > 0) {
                        var c = {};
                        c.action = a.val(), c.ids = e.getSelectedRows(), $.post(o, c, function (t) {
                            if ("TRUE" == t) {
                                send_data_action = c.action.toLowerCase(), "active" == send_data_action ? send_data_action = "activated" : "inactive" == send_data_action ? send_data_action = "inactivated" : "approved" == send_data_action ? send_data_action = "approved" : send_data_action = "deleted", Metronic.alert({
                                    type: "success",
                                    icon: "check",
                                    message: "Record has been " + send_data_action + " successfully.",
                                    container: e.getTableWrapper(),
                                    place: "prepend"
                                }), $.each(c.ids, function (t, a) {
                                    "Active" == c.action ? ($("tbody > tr > td > .status_" + a, n).addClass("label-success"), $("tbody > tr > td > .status_" + a, n).removeClass("label-danger"), $("tbody > tr > td > .status_" + a, n).text(c.action)) : "Inactive" == c.action ? ($("tbody > tr > td > .status_" + a, n).addClass("label-danger"), $("tbody > tr > td > .status_" + a, n).removeClass("label-success"), $("tbody > tr > td > .status_" + a, n).text(c.action)) : "Approved" == c.action ? $("tbody > tr > td > .status_" + a, n).text(c.action) : $("tbody > tr > td  .delete_" + a, n).closest("tr").fadeOut(1500, function () {
                                        $(this).closest("tr").remove(), $("#invoice_table_ajax tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#invoice_table_ajax").DataTable().ajax.reload(), setTimeout(function () {
                                    $(".alert-success").fadeOut(4e3)
                                }, 3e3);
                                var a = $('tbody > tr > td:nth-child(1) input[type="checkbox"]', n);
                                $(this).is(":checked");
                                $(a).each(function () {
                                    $(this).attr("checked", !1)
                                }), $(".table-group-action-input").val(""), $(".group-checkable").attr("checked", !1), $.uniform.update(a, n), $.uniform.update($(".group-checkable", n))
                            }
                        })
                    } else
                        "" == a.val() ? Metronic.alert({
                            type: "danger",
                            icon: "warning",
                            message: "Please select an action",
                            container: e.getTableWrapper(),
                            place: "prepend"
                        }) : 0 === e.getSelectedRowsCount() && Metronic.alert({
                            type: "danger",
                            icon: "warning",
                            message: "No record selected",
                            container: e.getTableWrapper(),
                            place: "prepend"
                        })
                }), /* $(".form-filter").val(""), */ $(document).on("click", "#export_to_excel", function (t) {
                    var a = $("#invoice_table_ajax").DataTable().ajax.params(),
                            a = $.param(a),
                            e = $(this).attr("action-url");
                    window.location.href = e + "?" + a
                })
            };
    return {
        init: function (t, n) {
            a(), void 0 == n && (n = ""), e(t, n)
        }
    }
}();

var project_array, GroupTableAJax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#group_table_ajax");
                e.init({
                    src: $("#group_table_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        lengthMenu: [
                            [10, 20, 50, 100, 150],
                            [10, 20, 50, 100, 150]
                        ],
                        pageLength: 10,
                        ajax: {
                            url: t
                        },
                        columnDefs: [{
                                targets: "no-sort",
                                orderable: !1
                            }],
                        displayStart: 0,
                        fnRowCallback: function (t, a, e, n) {
                            /*   setTimeout(function() {
                             $(t).find(".make-switch").bootstrapSwitch()
                             }, 1) */
                        },
                        order: a,
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            $(".customer_sew_out").bootstrapToggle();
                            if(typeof oSettings.json.totalAmount !== 'undefined'){
                                $('.totalAmount').html(oSettings.json.totalAmount);
                            }
                            $('span.row-type').each(function () {
                                var color = $(this).attr('row-color');

                                if (color !== '') {
                                    $(this).closest('tr').addClass(color);
                                }
                            });
                        },
                    }
                }), e.getTableWrapper().on("click", ".table-group-action-submit", function (t) {
                    t.preventDefault();
                    var a = $(".table-group-action-input", e.getTableWrapper()),
                            o = $(".table-group-action-url", e.getTableWrapper()).val();
                    if ("" != a.val() && e.getSelectedRowsCount() > 0) {
                        var c = {};
                        c.action = a.val(), c.ids = e.getSelectedRows(), $.post(o, c, function (t) {
                            if ("TRUE" == t) {
                                send_data_action = c.action.toLowerCase(), "active" == send_data_action ? send_data_action = "activated" : "inactive" == send_data_action ? send_data_action = "inactivated" : "approved" == send_data_action ? send_data_action = "approved" : send_data_action = "deleted", Metronic.alert({
                                    type: "success",
                                    icon: "check",
                                    message: "Record has been " + send_data_action + " successfully.",
                                    container: e.getTableWrapper(),
                                    place: "prepend"
                                }), $.each(c.ids, function (t, a) {
                                    "Active" == c.action ? ($("tbody > tr > td > .status_" + a, n).addClass("label-success"), $("tbody > tr > td > .status_" + a, n).removeClass("label-danger"), $("tbody > tr > td > .status_" + a, n).text(c.action)) : "Inactive" == c.action ? ($("tbody > tr > td > .status_" + a, n).addClass("label-danger"), $("tbody > tr > td > .status_" + a, n).removeClass("label-success"), $("tbody > tr > td > .status_" + a, n).text(c.action)) : "Approved" == c.action ? $("tbody > tr > td > .status_" + a, n).text(c.action) : $("tbody > tr > td  .delete_" + a, n).closest("tr").fadeOut(1500, function () {
                                        $(this).closest("tr").remove(), $("#group_table_ajax tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#group_table_ajax").DataTable().ajax.reload(), setTimeout(function () {
                                    $(".alert-success").fadeOut(4e3)
                                }, 3e3);
                                var a = $('tbody > tr > td:nth-child(1) input[type="checkbox"]', n);
                                $(this).is(":checked");
                                $(a).each(function () {
                                    $(this).attr("checked", !1)
                                }), $(".table-group-action-input").val(""), $(".group-checkable").attr("checked", !1), $.uniform.update(a, n), $.uniform.update($(".group-checkable", n))
                            }
                        })
                    } else
                        "" == a.val() ? Metronic.alert({
                            type: "danger",
                            icon: "warning",
                            message: "Please select an action",
                            container: e.getTableWrapper(),
                            place: "prepend"
                        }) : 0 === e.getSelectedRowsCount() && Metronic.alert({
                            type: "danger",
                            icon: "warning",
                            message: "No record selected",
                            container: e.getTableWrapper(),
                            place: "prepend"
                        })
                }), /* $(".form-filter").val(""), */ $(document).on("click", "#export_to_excel", function (t) {
                    var a = $("#group_table_ajax").DataTable().ajax.params(),
                            a = $.param(a),
                            e = $(this).attr("action-url");
                    window.location.href = e + "?" + a
                })
            };
    return {
        init: function (t, n) {
            a(), void 0 == n && (n = ""), e(t, n)
        }
    }
}();