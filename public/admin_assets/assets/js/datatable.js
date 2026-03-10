var Datatable = function() {
    var t, e, a, r, n, o, c = !1,
        i = {},
        s = function() {
            var e = $('tbody > tr > td:nth-child(1) input[type="checkbox"]:checked', a).length;
            t.dataTable.language.metronicGroupActions;
            e > 0 || $(".table-group-actions > span", n).text("")
        };
    return {
        init: function(l) {
            if ($("#search_submit").click(function() {
                    $('#frmSearchForm textarea.form-filter, #frmSearchForm select.form-filter, #frmSearchForm input:not([type="radio"],[type="checkbox"])').each(function() {
                        o.setAjaxParam($(this).attr("name"), $(this).val())
                    }), $('input.form-filter[type="checkbox"]:checked', a).each(function() {
                        o.addAjaxParam($(this).attr("name"), $(this).val())
                    }), $('input.form-filter[type="radio"]:checked', a).each(function() {
                        o.setAjaxParam($(this).attr("name"), $(this).val())
                    }), e.ajax.reload()
                }), $("#btn_show_all").click(function() {
                    $('#frmSearchForm textarea.form-filter, #frmSearchForm select.form-filter, #frmSearchForm input:not([type="radio"],[type="checkbox"])').each(function() {
                        $(this).val(""), o.setAjaxParam($(this).attr("name"), "")
                    }), $('input.form-filter[type="checkbox"]:checked', a).each(function() {
                        $(this).val(""), o.addAjaxParam($(this).attr("name"), "")
                    }), $('input.form-filter[type="radio"]:checked', a).each(function() {
                        $(this).val(""), o.setAjaxParam($(this).attr("name"), "")
                    }), e.ajax.reload()
                }), $().dataTable) {
                o = this, l = $.extend(!0, {
                    src: "",
                    filterApplyAction: "filter",
                    filterCancelAction: "filter_cancel",
                    resetGroupActionInputOnSuccess: !0,
                    loadingMessage: "Loading...",
                    dataTable: {
                        responsive: true,
                        dom: '<"row" <"col-sm-12 col-md-5"l><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-5"f><"col-sm-12 col-md-7" <"row" <"col-sm-12 col-md-1"B><"col-sm-12 col-md-11"pi>>>>>>\
                        <"row" <"col-sm-12"t>>',
                        pagingType: "simple",
                        pageLength: 10,
                        "oLanguage": {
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
                                        <g transform="translate(0.000000,280.000000) scale(0.100000,-0.100000)" class="btn-gray-svg" fill="#888ea8" stroke="none">\
                                        <path d="M1808 2777 c-81 -28 -167 -85 -213 -141 -39 -48 -83 -131 -91 -175 l-6 -31 -709 0 c-426 0 -718 -4 -733 -10 -27 -10 -56 -56 -56 -89 0 -12 13 -35 29 -53 l29 -33 721 -3 c693 -2 721 -3 721 -21 0 -37 71 -159 122 -210 64 -64 170 -118 261 -133 126 -21 276 25 373 114 58 53 117 141 133 201 l13 45 70 4 c64 3 73 7 99 36 33 37 36 60 14 103 -20 37 -50 49 -124 49 l-57 0 -17 54 c-40 124 -149 239 -275 287 -89 33 -218 36 -304 6z m257 -191 c56 -26 119 -90 143 -145 8 -20 15 -65 16 -101 1 -196 -183 -327 -370 -263 -70 24 -147 103 -168 173 -20 68 -20 112 2 176 28 79 88 141 166 171 55 20 155 16 211 -11z"/>\
                                        <path d="M505 1849 c-74 -26 -154 -78 -201 -133 -39 -44 -104 -169 -104 -198 0 -16 -10 -18 -71 -18 -65 0 -73 -2 -100 -29 -39 -40 -39 -82 0 -122 27 -26 36 -29 96 -29 59 0 68 -2 72 -20 13 -49 74 -161 110 -201 140 -155 392 -196 572 -92 96 56 169 143 207 248 l22 60 722 5 722 5 24 28 c31 36 31 78 0 114 l-24 28 -722 5 -722 5 -22 60 c-51 141 -164 248 -305 289 -77 23 -202 20 -276 -5z m264 -188 c59 -31 94 -65 125 -120 89 -164 -4 -361 -190 -402 -145 -33 -293 67 -325 219 -28 136 55 273 193 318 55 18 146 11 197 -15z"/>\
                                        <path d="M1497 940 c-79 -14 -187 -71 -245 -130 -51 -52 -122 -175 -122 -211 0 -18 -23 -19 -536 -21 l-536 -3 -29 -33 c-16 -18 -29 -41 -29 -53 0 -33 29 -79 56 -89 15 -6 238 -10 545 -10 407 0 521 -3 524 -12 32 -94 52 -133 92 -183 85 -105 197 -163 333 -172 140 -10 261 38 362 145 58 61 87 109 108 180 l13 42 243 0 c133 0 254 4 268 10 27 10 56 56 56 89 0 12 -13 35 -29 53 l-29 33 -254 3 -254 3 -18 52 c-53 154 -184 269 -345 303 -72 15 -102 16 -174 4z m175 -196 c150 -51 227 -239 155 -379 -52 -102 -137 -155 -247 -154 -36 0 -79 6 -97 12 -138 51 -210 198 -169 342 21 72 98 153 166 178 58 20 135 21 192 1z"/></g>\
                                        </svg>',
                                className: 'edit btn default btn-sm btn-gray yellow-gold mb5 mt-2',
                                action: function ( e, dt, node, config ) {
                                    if($(document).find('.filter').hasClass('hide')) {
                                        $(document).find('.filter').removeClass('hide');
                                    } else {
                                        $(document).find('.filter').addClass('hide');
                                    }
                                }
                            }
                        ],
                        language: {
                            metronicGroupActions: "_TOTAL_ records selected:  ",
                            metronicAjaxRequestGeneralError: "Could not complete request. Please check your internet connection",
                            lengthMenu: "<span class='seperator'>|</span>View _MENU_ records",
                            info: "<span class='seperator'>|</span>Found total _TOTAL_ records",
                            infoEmpty: "No records found to show",
                            emptyTable: "No data available.",
                            zeroRecords: "No matching records found",
                            
                        },
                        stripeClasses: [],
                        orderCellsTop: !0,
                        columnDefs: [{
                            targets: "no-sort",
                            orderable: !1
                        }],
                        autoWidth: !1,
                        processing: !1,
                        serverSide: !0,
                        ajax: {
                            url: "",
                            type: "POST",
                            timeout: 2e4,
                            data: function(e) {
                               
                                o.setAjaxParam("action", t.filterApplyAction), $('textarea.form-filter, select.form-filter, input.form-filter:not([type="radio"],[type="checkbox"])', a).each(function() {
                                    o.setAjaxParam($(this).attr("name"), $(this).val())
                                }), $('input.form-filter[type="checkbox"]:checked', a).each(function() {
                                    o.addAjaxParam($(this).attr("name"), $(this).val())
                                }), $('input.form-filter[type="radio"]:checked', a).each(function() {
                                    o.setAjaxParam($(this).attr("name"), $(this).val())
                                });

                                e.page = e.start / e.length + 1, $.each(i, function(t, a) {
                                    e[t] = a
                                }), Metronic.blockUI({
                                    message: t.loadingMessage,
                                    target: r,
                                    overlayColor: "none",
                                    cenrerY: !0,
                                    boxed: !0
                                });
                            },
                            dataSrc: function(e) {
                                return e.customActionMessage && Metronic.alert({
                                    type: "OK" == e.customActionStatus ? "success" : "danger",
                                    icon: "OK" == e.customActionStatus ? "check" : "warning",
                                    message: e.customActionMessage,
                                    container: n,
                                    place: "prepend"
                                }), e.customActionStatus && t.resetGroupActionInputOnSuccess && $(".table-group-action-input", n).val(""), t.onSuccess && t.onSuccess.call(void 0, o), Metronic.unblockUI(r), e.data
                            },
                            error: function() {
                                t.onError && t.onError.call(void 0, o), Metronic.alert({
                                    type: "danger",
                                    icon: "warning",
                                    message: t.dataTable.language.metronicAjaxRequestGeneralError,
                                    container: n,
                                    place: "prepend"
                                }), Metronic.unblockUI(r)
                            }
                        },
                        drawCallback: function(t) {
                            c === !1 && (c = !0, a.show()), Metronic.initUniform($('input[type="checkbox"]', a)), s()
                        }
                    }
                }, l), t = l, a = $(l.src), r = a.parents(".table-container");
                var u = $.fn.dataTableExt.oStdClasses;
                $.fn.dataTableExt.oStdClasses.sWrapper = $.fn.dataTableExt.oStdClasses.sWrapper + " dataTables_extended_wrapper", $.fn.dataTableExt.oStdClasses.sFilterInput = "form-control input-small input-sm input-inline", $.fn.dataTableExt.oStdClasses.sLengthSelect = "form-control input-xsmall input-sm input-inline", e = a.DataTable(l.dataTable), $.fn.dataTableExt.oStdClasses.sWrapper = u.sWrapper, $.fn.dataTableExt.oStdClasses.sFilterInput = u.sFilterInput, $.fn.dataTableExt.oStdClasses.sLengthSelect = u.sLengthSelect, n = a.parents(".dataTables_wrapper"), 1 === $(".table-actions-wrapper", r).length && ($(".table-group-actions", n).html($(".table-actions-wrapper", r).html()), $(".table-actions-wrapper", r).remove()), $(".group-checkable", a).change(function() {
                    var t = $('tbody > tr > td:nth-child(1) input[type="checkbox"]', a),
                        e = $(this).is(":checked");
                    $(t).each(function() {
                        $(this).attr("checked", e)
                    }), $.uniform.update(t), s()
                }), a.on("change", 'tbody > tr > td:nth-child(1) input[type="checkbox"]', function() {
                    s()
                }), a.on("click", ".filter-submit", function(t) {
                    t.preventDefault(), o.submitFilter()
                }), a.on("keyup", 'input[type="text"],input[type="number"]', function(t) {
                    var e = t.keyCode;
                    13 == e && (t.preventDefault(), o.submitFilter())
                }), a.on("click", ".filter-cancel", function(t) {
                    t.preventDefault(), o.resetFilter()
                })
            }
        },
        submitFilter: function() {
            o.setAjaxParam("action", t.filterApplyAction), $('textarea.form-filter, select.form-filter, input.form-filter:not([type="radio"],[type="checkbox"])', a).each(function() {
                o.setAjaxParam($(this).attr("name"), $(this).val())
            }), $('input.form-filter[type="checkbox"]:checked', a).each(function() {
                o.addAjaxParam($(this).attr("name"), $(this).val())
            }), $('input.form-filter[type="radio"]:checked', a).each(function() {
                o.setAjaxParam($(this).attr("name"), $(this).val())
            }), e.ajax.reload()
        },
        resetFilter: function() {
            $("textarea.form-filter, select.form-filter, input.form-filter", a).each(function() {
                $(this).val("")
            }), $('input.form-filter[type="checkbox"]', a).each(function() {
                $(this).attr("checked", !1)
            }), /* $(".reset_select").select2("val", ""),  */o.clearAjaxParams(), o.addAjaxParam("action", t.filterCancelAction), e.ajax.reload()
        },
        getSelectedRowsCount: function() {
            return $('tbody > tr > td:nth-child(1) input[type="checkbox"]:checked', a).length
        },
        getSelectedRows: function() {
            var t = [];
            return $('tbody > tr > td:nth-child(1) input[type="checkbox"]:checked', a).each(function() {
                t.push($(this).val())
            }), t
        },
        setAjaxParam: function(t, e) {
            i[t] = e
        },
        addAjaxParam: function(t, e) {
            i[t] || (i[t] = []), skip = !1;
            for (var a = 0; a < i[t].length; a++) i[t][a] === e && (skip = !0);
            skip === !1 && i[t].push(e)
        },
        clearAjaxParams: function(t, e) {
            i = {}
        },
        getDataTable: function() {
            return e
        },
        getTableWrapper: function() {
            return n
        },
        gettableContainer: function() {
            return r
        },
        getTable: function() {
            return a
        },
        getAjaxParams: function() {
            return setAjaxParam, i.page = i.export_page, i.length = i.export_length, i
        }
    }
};