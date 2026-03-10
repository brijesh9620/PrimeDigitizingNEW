var project_array, TableAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [1, "desc"]);
                var e = new Datatable,
                        n = $("#datatable_ajax");
                e.init({
                    src: $("#datatable_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"B><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "language": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sInfoEmpty": "0 to 0 of 0",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
                        buttons: [
                            {
                                text: '<svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="260.000000pt" height="280.000000pt" viewBox="0 0 260.000000 280.000000" preserveAspectRatio="xMidYMid meet">\
                                        <g transform="translate(0.000000,280.000000) scale(0.100000,-0.100000)"  class="btn-gray-svg" fill="#888ea8" stroke="none">\
                                        <path d="M1808 2777 c-81 -28 -167 -85 -213 -141 -39 -48 -83 -131 -91 -175 l-6 -31 -709 0 c-426 0 -718 -4 -733 -10 -27 -10 -56 -56 -56 -89 0 -12 13 -35 29 -53 l29 -33 721 -3 c693 -2 721 -3 721 -21 0 -37 71 -159 122 -210 64 -64 170 -118 261 -133 126 -21 276 25 373 114 58 53 117 141 133 201 l13 45 70 4 c64 3 73 7 99 36 33 37 36 60 14 103 -20 37 -50 49 -124 49 l-57 0 -17 54 c-40 124 -149 239 -275 287 -89 33 -218 36 -304 6z m257 -191 c56 -26 119 -90 143 -145 8 -20 15 -65 16 -101 1 -196 -183 -327 -370 -263 -70 24 -147 103 -168 173 -20 68 -20 112 2 176 28 79 88 141 166 171 55 20 155 16 211 -11z"/>\
                                        <path d="M505 1849 c-74 -26 -154 -78 -201 -133 -39 -44 -104 -169 -104 -198 0 -16 -10 -18 -71 -18 -65 0 -73 -2 -100 -29 -39 -40 -39 -82 0 -122 27 -26 36 -29 96 -29 59 0 68 -2 72 -20 13 -49 74 -161 110 -201 140 -155 392 -196 572 -92 96 56 169 143 207 248 l22 60 722 5 722 5 24 28 c31 36 31 78 0 114 l-24 28 -722 5 -722 5 -22 60 c-51 141 -164 248 -305 289 -77 23 -202 20 -276 -5z m264 -188 c59 -31 94 -65 125 -120 89 -164 -4 -361 -190 -402 -145 -33 -293 67 -325 219 -28 136 55 273 193 318 55 18 146 11 197 -15z"/>\
                                        <path d="M1497 940 c-79 -14 -187 -71 -245 -130 -51 -52 -122 -175 -122 -211 0 -18 -23 -19 -536 -21 l-536 -3 -29 -33 c-16 -18 -29 -41 -29 -53 0 -33 29 -79 56 -89 15 -6 238 -10 545 -10 407 0 521 -3 524 -12 32 -94 52 -133 92 -183 85 -105 197 -163 333 -172 140 -10 261 38 362 145 58 61 87 109 108 180 l13 42 243 0 c133 0 254 4 268 10 27 10 56 56 56 89 0 12 -13 35 -29 53 l-29 33 -254 3 -254 3 -18 52 c-53 154 -184 269 -345 303 -72 15 -102 16 -174 4z m175 -196 c150 -51 227 -239 155 -379 -52 -102 -137 -155 -247 -154 -36 0 -79 6 -97 12 -138 51 -210 198 -169 342 21 72 98 153 166 178 58 20 135 21 192 1z"/></g>\
                                        </svg>',
                                className: 'edit btn default btn-sm btn-gray yellow-gold mb5 mt-2',
                                action: function (e, dt, node, config) {
                                    if ($(document).find('.filter').hasClass('hide')) {
                                        $(document).find('.filter').removeClass('hide');
                                    } else {
                                        $(document).find('.filter').addClass('hide');
                                    }
                                }
                            },
                            'excelHtml5',
                        ],
                        lengthMenu: [
                            [10, 20, 50, 100, 150, 500, 1000],
                            [10, 20, 50, 100, 150, 500, 1000]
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
var project_array, OrderTableAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [1, "desc"]);
                var e = new Datatable,
                        n = $("#datatable_ajax");
                e.init({
                    src: $("#datatable_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"B><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "language": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sInfoEmpty": "0 to 0 of 0",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
                        buttons: [
                            {
                                text: ' <input type="text" class="form-control input-small input-sm input-inline" name="daterange" value="" placeholder="Search order between.."/>',
                                className: 'button date-input',
                                action: function (e, dt, node, config) {
                                    // if($(document).find('.filter').hasClass('hide')) {
                                    //     $(document).find('.filter').removeClass('hide');
                                    // } else {
                                    //     $(document).find('.filter').addClass('hide');
                                    // }
                                }
                            },
                            {
                                text: '<svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="260.000000pt" height="280.000000pt" viewBox="0 0 260.000000 280.000000" preserveAspectRatio="xMidYMid meet">\
                                        <g transform="translate(0.000000,280.000000) scale(0.100000,-0.100000)"  class="btn-gray-svg" fill="#888ea8" stroke="none">\
                                        <path d="M1808 2777 c-81 -28 -167 -85 -213 -141 -39 -48 -83 -131 -91 -175 l-6 -31 -709 0 c-426 0 -718 -4 -733 -10 -27 -10 -56 -56 -56 -89 0 -12 13 -35 29 -53 l29 -33 721 -3 c693 -2 721 -3 721 -21 0 -37 71 -159 122 -210 64 -64 170 -118 261 -133 126 -21 276 25 373 114 58 53 117 141 133 201 l13 45 70 4 c64 3 73 7 99 36 33 37 36 60 14 103 -20 37 -50 49 -124 49 l-57 0 -17 54 c-40 124 -149 239 -275 287 -89 33 -218 36 -304 6z m257 -191 c56 -26 119 -90 143 -145 8 -20 15 -65 16 -101 1 -196 -183 -327 -370 -263 -70 24 -147 103 -168 173 -20 68 -20 112 2 176 28 79 88 141 166 171 55 20 155 16 211 -11z"/>\
                                        <path d="M505 1849 c-74 -26 -154 -78 -201 -133 -39 -44 -104 -169 -104 -198 0 -16 -10 -18 -71 -18 -65 0 -73 -2 -100 -29 -39 -40 -39 -82 0 -122 27 -26 36 -29 96 -29 59 0 68 -2 72 -20 13 -49 74 -161 110 -201 140 -155 392 -196 572 -92 96 56 169 143 207 248 l22 60 722 5 722 5 24 28 c31 36 31 78 0 114 l-24 28 -722 5 -722 5 -22 60 c-51 141 -164 248 -305 289 -77 23 -202 20 -276 -5z m264 -188 c59 -31 94 -65 125 -120 89 -164 -4 -361 -190 -402 -145 -33 -293 67 -325 219 -28 136 55 273 193 318 55 18 146 11 197 -15z"/>\
                                        <path d="M1497 940 c-79 -14 -187 -71 -245 -130 -51 -52 -122 -175 -122 -211 0 -18 -23 -19 -536 -21 l-536 -3 -29 -33 c-16 -18 -29 -41 -29 -53 0 -33 29 -79 56 -89 15 -6 238 -10 545 -10 407 0 521 -3 524 -12 32 -94 52 -133 92 -183 85 -105 197 -163 333 -172 140 -10 261 38 362 145 58 61 87 109 108 180 l13 42 243 0 c133 0 254 4 268 10 27 10 56 56 56 89 0 12 -13 35 -29 53 l-29 33 -254 3 -254 3 -18 52 c-53 154 -184 269 -345 303 -72 15 -102 16 -174 4z m175 -196 c150 -51 227 -239 155 -379 -52 -102 -137 -155 -247 -154 -36 0 -79 6 -97 12 -138 51 -210 198 -169 342 21 72 98 153 166 178 58 20 135 21 192 1z"/></g>\
                                        </svg>',
                                className: 'edit btn default btn-sm btn-gray yellow-gold mb5 mt-2',
                                action: function (e, dt, node, config) {
                                    if ($(document).find('.filter').hasClass('hide')) {
                                        $(document).find('.filter').removeClass('hide');
                                    } else {
                                        $(document).find('.filter').addClass('hide');
                                    }
                                }
                            },
                        ],
                        lengthMenu: [
                            [10, 20, 50, 100, 150],
                            [10, 20, 50, 100, 150]
                        ],
                        pageLength: 10,
                        columnDefs: [{
                                targets: "no-sort",
                                orderable: !1
                            }],
                        ajax: {
                            'url': t,
                            'data': function (d) {
                                var temp = [];
                                // d.searchType = GetSearchType();
                                // d.searchText = GetSearchText();
                                d.start_date_filter = $('#start_date_filter').val();
                                d.end_date_filter = $('#end_date_filter').val();
                                var form = $('#datatable_ajax :input').serializeArray();
                                form.forEach((index) => {
                                    d[index.name] = index.value;
                                });
                                // console.log(temp);
                                // foreach(form as index)  {
                                //     // var name = 'd' + '.' + $(this).attr('name');
                                //     // console.log(name);
                                //     // name = $(this).val();
                                //     // var name = [$(this).attr('name') + ':' + $(this).val()];
                                //     // Object.assign(d, {name} );
                                //     // console.log( $(this).attr('name') + ':' + $(this).val() );
                                //   };
                            },
                        },
                        // columns: [
                        //     { data: 'emp_name' }, 
                        //     { data: 'email' },
                        //     { data: 'gender' },
                        //     { data: 'salary' },
                        //     { data: 'city' },
                        //  ],
                        displayStart: 0,
                        fnRowCallback: function (t, a, e, n) {
                            /*   setTimeout(function() {
                             $(t).find(".make-switch").bootstrapSwitch()
                             }, 1) */
                        },
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
var project_array, PromocodeAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#promocode_ajax");
                e.init({
                    src: $("#promocode_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"B><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
                        buttons: [
                            {
                                text: '<svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="260.000000pt" height="280.000000pt" viewBox="0 0 260.000000 280.000000" preserveAspectRatio="xMidYMid meet">\
                                        <g transform="translate(0.000000,280.000000) scale(0.100000,-0.100000)" class="btn-gray-svg" fill="#888ea8" stroke="none">\
                                        <path d="M1808 2777 c-81 -28 -167 -85 -213 -141 -39 -48 -83 -131 -91 -175 l-6 -31 -709 0 c-426 0 -718 -4 -733 -10 -27 -10 -56 -56 -56 -89 0 -12 13 -35 29 -53 l29 -33 721 -3 c693 -2 721 -3 721 -21 0 -37 71 -159 122 -210 64 -64 170 -118 261 -133 126 -21 276 25 373 114 58 53 117 141 133 201 l13 45 70 4 c64 3 73 7 99 36 33 37 36 60 14 103 -20 37 -50 49 -124 49 l-57 0 -17 54 c-40 124 -149 239 -275 287 -89 33 -218 36 -304 6z m257 -191 c56 -26 119 -90 143 -145 8 -20 15 -65 16 -101 1 -196 -183 -327 -370 -263 -70 24 -147 103 -168 173 -20 68 -20 112 2 176 28 79 88 141 166 171 55 20 155 16 211 -11z"/>\
                                        <path d="M505 1849 c-74 -26 -154 -78 -201 -133 -39 -44 -104 -169 -104 -198 0 -16 -10 -18 -71 -18 -65 0 -73 -2 -100 -29 -39 -40 -39 -82 0 -122 27 -26 36 -29 96 -29 59 0 68 -2 72 -20 13 -49 74 -161 110 -201 140 -155 392 -196 572 -92 96 56 169 143 207 248 l22 60 722 5 722 5 24 28 c31 36 31 78 0 114 l-24 28 -722 5 -722 5 -22 60 c-51 141 -164 248 -305 289 -77 23 -202 20 -276 -5z m264 -188 c59 -31 94 -65 125 -120 89 -164 -4 -361 -190 -402 -145 -33 -293 67 -325 219 -28 136 55 273 193 318 55 18 146 11 197 -15z"/>\
                                        <path d="M1497 940 c-79 -14 -187 -71 -245 -130 -51 -52 -122 -175 -122 -211 0 -18 -23 -19 -536 -21 l-536 -3 -29 -33 c-16 -18 -29 -41 -29 -53 0 -33 29 -79 56 -89 15 -6 238 -10 545 -10 407 0 521 -3 524 -12 32 -94 52 -133 92 -183 85 -105 197 -163 333 -172 140 -10 261 38 362 145 58 61 87 109 108 180 l13 42 243 0 c133 0 254 4 268 10 27 10 56 56 56 89 0 12 -13 35 -29 53 l-29 33 -254 3 -254 3 -18 52 c-53 154 -184 269 -345 303 -72 15 -102 16 -174 4z m175 -196 c150 -51 227 -239 155 -379 -52 -102 -137 -155 -247 -154 -36 0 -79 6 -97 12 -138 51 -210 198 -169 342 21 72 98 153 166 178 58 20 135 21 192 1z"/></g>\
                                        </svg>',
                                className: 'edit btn default btn-sm btn-gray yellow-gold mb5 mt-2',
                                action: function (e, dt, node, config) {
                                    if ($(document).find('.filter').hasClass('hide')) {
                                        $(document).find('.filter').removeClass('hide');
                                    } else {
                                        $(document).find('.filter').addClass('hide');
                                    }
                                }
                            }
                        ],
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
                                        $(this).closest("tr").remove(), $("#promocode_ajax tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#promocode_ajax").DataTable().ajax.reload(), setTimeout(function () {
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
                    var a = $("#promocode_ajax").DataTable().ajax.params(),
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
var project_array, DesignAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#design_ajax");
                e.init({
                    src: $("#design_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"B><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
                        buttons: [
                            {
                                text: '<svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="260.000000pt" height="280.000000pt" viewBox="0 0 260.000000 280.000000" preserveAspectRatio="xMidYMid meet">\
                                        <g transform="translate(0.000000,280.000000) scale(0.100000,-0.100000)" class="btn-gray-svg" fill="#888ea8" stroke="none">\
                                        <path d="M1808 2777 c-81 -28 -167 -85 -213 -141 -39 -48 -83 -131 -91 -175 l-6 -31 -709 0 c-426 0 -718 -4 -733 -10 -27 -10 -56 -56 -56 -89 0 -12 13 -35 29 -53 l29 -33 721 -3 c693 -2 721 -3 721 -21 0 -37 71 -159 122 -210 64 -64 170 -118 261 -133 126 -21 276 25 373 114 58 53 117 141 133 201 l13 45 70 4 c64 3 73 7 99 36 33 37 36 60 14 103 -20 37 -50 49 -124 49 l-57 0 -17 54 c-40 124 -149 239 -275 287 -89 33 -218 36 -304 6z m257 -191 c56 -26 119 -90 143 -145 8 -20 15 -65 16 -101 1 -196 -183 -327 -370 -263 -70 24 -147 103 -168 173 -20 68 -20 112 2 176 28 79 88 141 166 171 55 20 155 16 211 -11z"/>\
                                        <path d="M505 1849 c-74 -26 -154 -78 -201 -133 -39 -44 -104 -169 -104 -198 0 -16 -10 -18 -71 -18 -65 0 -73 -2 -100 -29 -39 -40 -39 -82 0 -122 27 -26 36 -29 96 -29 59 0 68 -2 72 -20 13 -49 74 -161 110 -201 140 -155 392 -196 572 -92 96 56 169 143 207 248 l22 60 722 5 722 5 24 28 c31 36 31 78 0 114 l-24 28 -722 5 -722 5 -22 60 c-51 141 -164 248 -305 289 -77 23 -202 20 -276 -5z m264 -188 c59 -31 94 -65 125 -120 89 -164 -4 -361 -190 -402 -145 -33 -293 67 -325 219 -28 136 55 273 193 318 55 18 146 11 197 -15z"/>\
                                        <path d="M1497 940 c-79 -14 -187 -71 -245 -130 -51 -52 -122 -175 -122 -211 0 -18 -23 -19 -536 -21 l-536 -3 -29 -33 c-16 -18 -29 -41 -29 -53 0 -33 29 -79 56 -89 15 -6 238 -10 545 -10 407 0 521 -3 524 -12 32 -94 52 -133 92 -183 85 -105 197 -163 333 -172 140 -10 261 38 362 145 58 61 87 109 108 180 l13 42 243 0 c133 0 254 4 268 10 27 10 56 56 56 89 0 12 -13 35 -29 53 l-29 33 -254 3 -254 3 -18 52 c-53 154 -184 269 -345 303 -72 15 -102 16 -174 4z m175 -196 c150 -51 227 -239 155 -379 -52 -102 -137 -155 -247 -154 -36 0 -79 6 -97 12 -138 51 -210 198 -169 342 21 72 98 153 166 178 58 20 135 21 192 1z"/></g>\
                                        </svg>',
                                className: 'edit btn default btn-sm btn-gray yellow-gold mb5 mt-2',
                                action: function (e, dt, node, config) {
                                    if ($(document).find('.filter').hasClass('hide')) {
                                        $(document).find('.filter').removeClass('hide');
                                    } else {
                                        $(document).find('.filter').addClass('hide');
                                    }
                                }
                            }
                        ],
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
                                        $(this).closest("tr").remove(), $("#design_ajax tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#design_ajax").DataTable().ajax.reload(), setTimeout(function () {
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
                    var a = $("#design_ajax").DataTable().ajax.params(),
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
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"B><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
                        buttons: [
                            {
                                text: '<svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="260.000000pt" height="280.000000pt" viewBox="0 0 260.000000 280.000000" preserveAspectRatio="xMidYMid meet">\
                                        <g transform="translate(0.000000,280.000000) scale(0.100000,-0.100000)"  class="btn-gray-svg" fill="#888ea8" stroke="none">\
                                        <path d="M1808 2777 c-81 -28 -167 -85 -213 -141 -39 -48 -83 -131 -91 -175 l-6 -31 -709 0 c-426 0 -718 -4 -733 -10 -27 -10 -56 -56 -56 -89 0 -12 13 -35 29 -53 l29 -33 721 -3 c693 -2 721 -3 721 -21 0 -37 71 -159 122 -210 64 -64 170 -118 261 -133 126 -21 276 25 373 114 58 53 117 141 133 201 l13 45 70 4 c64 3 73 7 99 36 33 37 36 60 14 103 -20 37 -50 49 -124 49 l-57 0 -17 54 c-40 124 -149 239 -275 287 -89 33 -218 36 -304 6z m257 -191 c56 -26 119 -90 143 -145 8 -20 15 -65 16 -101 1 -196 -183 -327 -370 -263 -70 24 -147 103 -168 173 -20 68 -20 112 2 176 28 79 88 141 166 171 55 20 155 16 211 -11z"/>\
                                        <path d="M505 1849 c-74 -26 -154 -78 -201 -133 -39 -44 -104 -169 -104 -198 0 -16 -10 -18 -71 -18 -65 0 -73 -2 -100 -29 -39 -40 -39 -82 0 -122 27 -26 36 -29 96 -29 59 0 68 -2 72 -20 13 -49 74 -161 110 -201 140 -155 392 -196 572 -92 96 56 169 143 207 248 l22 60 722 5 722 5 24 28 c31 36 31 78 0 114 l-24 28 -722 5 -722 5 -22 60 c-51 141 -164 248 -305 289 -77 23 -202 20 -276 -5z m264 -188 c59 -31 94 -65 125 -120 89 -164 -4 -361 -190 -402 -145 -33 -293 67 -325 219 -28 136 55 273 193 318 55 18 146 11 197 -15z"/>\
                                        <path d="M1497 940 c-79 -14 -187 -71 -245 -130 -51 -52 -122 -175 -122 -211 0 -18 -23 -19 -536 -21 l-536 -3 -29 -33 c-16 -18 -29 -41 -29 -53 0 -33 29 -79 56 -89 15 -6 238 -10 545 -10 407 0 521 -3 524 -12 32 -94 52 -133 92 -183 85 -105 197 -163 333 -172 140 -10 261 38 362 145 58 61 87 109 108 180 l13 42 243 0 c133 0 254 4 268 10 27 10 56 56 56 89 0 12 -13 35 -29 53 l-29 33 -254 3 -254 3 -18 52 c-53 154 -184 269 -345 303 -72 15 -102 16 -174 4z m175 -196 c150 -51 227 -239 155 -379 -52 -102 -137 -155 -247 -154 -36 0 -79 6 -97 12 -138 51 -210 198 -169 342 21 72 98 153 166 178 58 20 135 21 192 1z"/></g>\
                                        </svg>',
                                className: 'edit btn default btn-sm btn-gray yellow-gold mb5 mt-2',
                                action: function (e, dt, node, config) {
                                    if ($(document).find('.filter').hasClass('hide')) {
                                        $(document).find('.filter').removeClass('hide');
                                    } else {
                                        $(document).find('.filter').addClass('hide');
                                    }
                                }
                            }
                        ],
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            // $(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
var project_array, MonthlyTableAJax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#monthly_table_ajax");
                e.init({
                    src: $("#monthly_table_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
                        buttons: [
                            {
                                text: ' <input type="text" class="form-control input-small input-sm input-inline" name="daterange" value="" placeholder="Search order between.."/>',
                                className: 'button date-input',
                                action: function (e, dt, node, config) {
                                    // if($(document).find('.filter').hasClass('hide')) {
                                    //     $(document).find('.filter').removeClass('hide');
                                    // } else {
                                    //     $(document).find('.filter').addClass('hide');
                                    // }
                                }
                            },
                            {
                                text: '<svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="260.000000pt" height="280.000000pt" viewBox="0 0 260.000000 280.000000" preserveAspectRatio="xMidYMid meet">\
                                        <g transform="translate(0.000000,280.000000) scale(0.100000,-0.100000)" fill="#888ea8" stroke="none" class="btn-gray-svg">\
                                        <path d="M1808 2777 c-81 -28 -167 -85 -213 -141 -39 -48 -83 -131 -91 -175 l-6 -31 -709 0 c-426 0 -718 -4 -733 -10 -27 -10 -56 -56 -56 -89 0 -12 13 -35 29 -53 l29 -33 721 -3 c693 -2 721 -3 721 -21 0 -37 71 -159 122 -210 64 -64 170 -118 261 -133 126 -21 276 25 373 114 58 53 117 141 133 201 l13 45 70 4 c64 3 73 7 99 36 33 37 36 60 14 103 -20 37 -50 49 -124 49 l-57 0 -17 54 c-40 124 -149 239 -275 287 -89 33 -218 36 -304 6z m257 -191 c56 -26 119 -90 143 -145 8 -20 15 -65 16 -101 1 -196 -183 -327 -370 -263 -70 24 -147 103 -168 173 -20 68 -20 112 2 176 28 79 88 141 166 171 55 20 155 16 211 -11z"/>\
                                        <path d="M505 1849 c-74 -26 -154 -78 -201 -133 -39 -44 -104 -169 -104 -198 0 -16 -10 -18 -71 -18 -65 0 -73 -2 -100 -29 -39 -40 -39 -82 0 -122 27 -26 36 -29 96 -29 59 0 68 -2 72 -20 13 -49 74 -161 110 -201 140 -155 392 -196 572 -92 96 56 169 143 207 248 l22 60 722 5 722 5 24 28 c31 36 31 78 0 114 l-24 28 -722 5 -722 5 -22 60 c-51 141 -164 248 -305 289 -77 23 -202 20 -276 -5z m264 -188 c59 -31 94 -65 125 -120 89 -164 -4 -361 -190 -402 -145 -33 -293 67 -325 219 -28 136 55 273 193 318 55 18 146 11 197 -15z"/>\
                                        <path d="M1497 940 c-79 -14 -187 -71 -245 -130 -51 -52 -122 -175 -122 -211 0 -18 -23 -19 -536 -21 l-536 -3 -29 -33 c-16 -18 -29 -41 -29 -53 0 -33 29 -79 56 -89 15 -6 238 -10 545 -10 407 0 521 -3 524 -12 32 -94 52 -133 92 -183 85 -105 197 -163 333 -172 140 -10 261 38 362 145 58 61 87 109 108 180 l13 42 243 0 c133 0 254 4 268 10 27 10 56 56 56 89 0 12 -13 35 -29 53 l-29 33 -254 3 -254 3 -18 52 c-53 154 -184 269 -345 303 -72 15 -102 16 -174 4z m175 -196 c150 -51 227 -239 155 -379 -52 -102 -137 -155 -247 -154 -36 0 -79 6 -97 12 -138 51 -210 198 -169 342 21 72 98 153 166 178 58 20 135 21 192 1z"/></g>\
                                        </svg>',
                                className: 'edit btn default btn-sm btn-gray yellow-gold mb5 mt-2',
                                action: function (e, dt, node, config) {
                                    if ($(document).find('.filter').hasClass('hide')) {
                                        $(document).find('.filter').removeClass('hide');
                                    } else {
                                        $(document).find('.filter').addClass('hide');
                                    }
                                }
                            }
                        ],
                        searching: false,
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
                                        $(this).closest("tr").remove(), $("#monthly_table_ajax tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#monthly_table_ajax").DataTable().ajax.reload(), setTimeout(function () {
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
                    var a = $("#monthly_table_ajax").DataTable().ajax.params(),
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
var project_array, MonthlyOrderTableAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [1, "desc"]);
                var e = new Datatable,
                        n = $("#monthly_datatable_ajax");
                e.init({
                    src: $("#monthly_datatable_ajax"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"B><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "language": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sInfoEmpty": "0 to 0 of 0",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
                        buttons: [
                            {
                                text: '<svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="260.000000pt" height="280.000000pt" viewBox="0 0 260.000000 280.000000" preserveAspectRatio="xMidYMid meet">\
                                        <g transform="translate(0.000000,280.000000) scale(0.100000,-0.100000)"  class="btn-gray-svg" fill="#888ea8" stroke="none">\
                                        <path d="M1808 2777 c-81 -28 -167 -85 -213 -141 -39 -48 -83 -131 -91 -175 l-6 -31 -709 0 c-426 0 -718 -4 -733 -10 -27 -10 -56 -56 -56 -89 0 -12 13 -35 29 -53 l29 -33 721 -3 c693 -2 721 -3 721 -21 0 -37 71 -159 122 -210 64 -64 170 -118 261 -133 126 -21 276 25 373 114 58 53 117 141 133 201 l13 45 70 4 c64 3 73 7 99 36 33 37 36 60 14 103 -20 37 -50 49 -124 49 l-57 0 -17 54 c-40 124 -149 239 -275 287 -89 33 -218 36 -304 6z m257 -191 c56 -26 119 -90 143 -145 8 -20 15 -65 16 -101 1 -196 -183 -327 -370 -263 -70 24 -147 103 -168 173 -20 68 -20 112 2 176 28 79 88 141 166 171 55 20 155 16 211 -11z"/>\
                                        <path d="M505 1849 c-74 -26 -154 -78 -201 -133 -39 -44 -104 -169 -104 -198 0 -16 -10 -18 -71 -18 -65 0 -73 -2 -100 -29 -39 -40 -39 -82 0 -122 27 -26 36 -29 96 -29 59 0 68 -2 72 -20 13 -49 74 -161 110 -201 140 -155 392 -196 572 -92 96 56 169 143 207 248 l22 60 722 5 722 5 24 28 c31 36 31 78 0 114 l-24 28 -722 5 -722 5 -22 60 c-51 141 -164 248 -305 289 -77 23 -202 20 -276 -5z m264 -188 c59 -31 94 -65 125 -120 89 -164 -4 -361 -190 -402 -145 -33 -293 67 -325 219 -28 136 55 273 193 318 55 18 146 11 197 -15z"/>\
                                        <path d="M1497 940 c-79 -14 -187 -71 -245 -130 -51 -52 -122 -175 -122 -211 0 -18 -23 -19 -536 -21 l-536 -3 -29 -33 c-16 -18 -29 -41 -29 -53 0 -33 29 -79 56 -89 15 -6 238 -10 545 -10 407 0 521 -3 524 -12 32 -94 52 -133 92 -183 85 -105 197 -163 333 -172 140 -10 261 38 362 145 58 61 87 109 108 180 l13 42 243 0 c133 0 254 4 268 10 27 10 56 56 56 89 0 12 -13 35 -29 53 l-29 33 -254 3 -254 3 -18 52 c-53 154 -184 269 -345 303 -72 15 -102 16 -174 4z m175 -196 c150 -51 227 -239 155 -379 -52 -102 -137 -155 -247 -154 -36 0 -79 6 -97 12 -138 51 -210 198 -169 342 21 72 98 153 166 178 58 20 135 21 192 1z"/></g>\
                                        </svg>',
                                className: 'edit btn default btn-sm btn-gray yellow-gold mb5 mt-2',
                                action: function (e, dt, node, config) {
                                    if ($(document).find('.filter').hasClass('hide')) {
                                        $(document).find('.filter').removeClass('hide');
                                    } else {
                                        $(document).find('.filter').addClass('hide');
                                    }
                                }
                            }
                        ],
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.monthlytotalAmount !== 'undefined') {
                                $('.totalMonthlyAmount').html(oSettings.json.monthlytotalAmount);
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
                                        $(this).closest("tr").remove(), $("#monthly_datatable_ajax tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#monthly_datatable_ajax").DataTable().ajax.reload(), setTimeout(function () {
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
                    var a = $("#monthly_datatable_ajax").DataTable().ajax.params(),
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
var project_array, OrderMontlyPayemntAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#order_monthly_payment_datatable");
                e.init({
                    src: $("#order_monthly_payment_datatable"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
                                        $(this).closest("tr").remove(), $("#order_monthly_payment_datatable tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#order_monthly_payment_datatable").DataTable().ajax.reload(), setTimeout(function () {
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
                    var a = $("#order_monthly_payment_datatable").DataTable().ajax.params(),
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
var project_array, PromocodeUsedAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#promocode_used_datatable");
                e.init({
                    src: $("#promocode_used_datatable"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
                                        $(this).closest("tr").remove(), $("#promocode_used_datatable tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#promocode_used_datatable").DataTable().ajax.reload(), setTimeout(function () {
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
                    var a = $("#promocode_used_datatable").DataTable().ajax.params(),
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
var project_array, DesignPromocodeUsedAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#design_promocode_used_datatable");
                e.init({
                    src: $("#design_promocode_used_datatable"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
                                        $(this).closest("tr").remove(), $("#design_promocode_used_datatable tbody > tr").length <= 1 && $(".filter-submit").trigger("click")
                                    })
                                }), $("#design_promocode_used_datatable").DataTable().ajax.reload(), setTimeout(function () {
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
                    var a = $("#design_promocode_used_datatable").DataTable().ajax.params(),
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
var project_array, CustomerUnpaidOrdersAjax = function (t) {
    var a = function () {
        $(".date-picker").datepicker({
            rtl: Metronic.isRTL(),
            autoclose: !0
        })
    },
            e = function (t, a) {
                "" == a && (a = [0, "asc"]);
                var e = new Datatable,
                        n = $("#customer_unpaid_order_datatable");
                e.init({
                    src: $("#customer_unpaid_order_datatable"),
                    onSuccess: function (t) {},
                    onError: function (t) {},
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        "oLanguage": {
                            "oPaginate": {"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'},
                            "sInfo": "_START_ to _END_ of _TOTAL_",
                            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                            "sSearchPlaceholder": "Search...",
                            "sLengthMenu": "Results :  _MENU_",
                        },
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
                        order: [],
                        "fnDrawCallback": function (oSettings) {
                            //For Row Colors
                            //$(".customer_sew_out").bootstrapToggle();
                            if (typeof oSettings.json.totalAmount !== 'undefined') {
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
                })
            };
    return {
        init: function (t, n) {
            a(), void 0 == n && (n = ""), e(t, n)
        }
    }
}();