$(document).ready(function () {
    $('#order_monthly_payment_datatable').dataTable({
        autoWidth: false,
        processing: true,
        serverSide: true,
        responsive: {
            details: {
                type: 'column',
                target: 'tr'
            }
        },
//        columnDefs: [{
//                responsivePriority: 1,
//                className: 'control',
//                orderable: false,
//                targets: 0
//            },
//            {
//                responsivePriority: 2,
//                targets: -1
//            }
//        ],
        language: {
            search: '<span>Filter:</span> _INPUT_',
            lengthMenu: '<span>Show:</span> _MENU_',
            paginate: {'first': 'First', 'last': 'Last', 'next': '&rarr;', 'previous': '&larr;'},
            emptyTable: 'No data currently available.'
        },
        "aoColumnDefs": [
            { "bSortable": false, "aTargets": [ 0, 1, 2, 3, 4 ] }
        ],
        order: [],
        sortable: false,
        dom: '',
        ajax: SITE_URL + 'order/order-monthly-payment',
        "fnDrawCallback": function () {
            var info = document.querySelectorAll('.switchery-info');
            $(info).each(function () {
                var switchery = new Switchery(this, {color: '#95e0eb'});
            });

            var info = document.querySelectorAll('.upload-dashboard-alert');
            $(info).each(function () {
                if(!$(this).hasClass('hide')) {
                    $(this).closest('tr').addClass('unread_bg');
                }
            });
            
            var rowcount = $('table tr').length;
            if (rowcount == 6) {
                $(document).find('.view_all_order').removeClass('hide');
            }
        },
        // responsive: true
    });

    $('.pay-monthly-payment').click(function () {
        // console.log("called");
        $('#order_monthly_payment').modal();
    });
});
