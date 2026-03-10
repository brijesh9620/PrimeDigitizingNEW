var project_array, DashboardTableAjax = function (table, t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (table, t, a) {
                "" == a && (a = [0, "desc"]);
                var e = new Datatable,
                        n = $("#" + table);
                e.init({
                    src: $("#" + table),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sInfoEmpty": "0 to 0 of 0",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
                        lengthMenu: [
                            [10, 20, 50, 100, 150],
                            [10, 20, 50, 100, 150]
                        ],
                        pageLength: 20,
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            var response = oSettings.json;
                            if (typeof response.recordsCount !== 'undefined') {
                                $(document).find('#new_order_count').text(response.recordsCount.new_order);
                                $(document).find('#in_progress_count').text(response.recordsCount.in_process_order);
                            }
//                            //For Row Colors
//                            if(typeof oSettings.json.totalAmount !== 'undefined'){
//                                $('.totalAmount').html(oSettings.json.totalAmount);
//                            }
//                            $('span.row-type').each(function () {
//                                var color = $(this).attr('row-color');
//
//                                if (color !== '') {
//                                    $(this).closest('tr').addClass(color);
//                                }
//                            });
                        }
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
                                        $(this).closest("tr").remove(), $("#" + table + " tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#" + table).DataTable().ajax.reload(), setTimeout(function () {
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
                    var a = $("#" + table).DataTable().ajax.params(),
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