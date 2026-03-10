@extends(ADMIN_LAYOUT)
@section('content')
<div class="layout-px-spacing table-order-pagi-full">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
    </ol>
</nav>
{{-- <div class="toggle-switch">
            <a class="btn btn-outline-primary" href="javascript:void(0);" id="add_form_show">
                <i class="fa fa-plus"></i>
                <span class="">Add new a Art Sample</span>
            </a>
        </div> --}}
{{-- <div class="actions">
        <a class="btn blue-madison btn-circle" href="{{ ADMIN_URL }}price/add">
<i class="fa fa-plus"></i>
<span class="hidden-480">Add new a Art Sample</span>
</a>

</div> --}}

</div>
<div class="row layout-top-spacing" id="cancel-row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing table-content">
        <div class="widget-content widget-content-area br-6">
            <h4>{{ $title }} List</h4>
            <div class="alert alert-success display-hide" id="status_success">
                <span class="close" data-close="alert"></span>
                {{STATUS_SUCCESS}}
            </div>
            <div class="alert alert-danger display-hide" id="status_error">
                <span class="close" data-close="alert"></span>
                {{STATUS_ERROR}}
            </div>
            @if(Session::has('success-message'))
            <div class="Metronic-alerts alert alert-success fade in show">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                <i class="fa-lg fa fa-check "></i>
                <span class="message">{!!Session::get('success-message')!!}</span>
            </div>
            @endif
            @if(Session::has('error-message'))
            <div class="Metronic-alerts alert alert-danger fade in show">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                <i class="fa-lg fa fa-close "></i>
                <span class="message">{!!Session::get('error-message')!!}</span>
            </div>
            @endif

            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover table-bordered " id="datatable_ajax" width="100%">
                    <thead>                
                        <tr role="row" class="heading">
                            <th class="no-sort">
                                #
                            </th>
                            <th>
                                Name
                            </th>
                            <th>
                                Email
                            </th>
                            <th>
                                Phone No.
                            </th>
                            <th>
                                Company Name
                            </th>
                            <th>
                                Message
                            </th>
                            <th>
                                IP
                            </th>
                            <th>
                                Created Date
                            </th>
                            <th class="actions no-sort" style="width: 200px;">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">

                            <td rowspan="1" colspan="2">
                                <input type="text" name="v_name" class="form-control form-filter input-sm" />
                                <button
                                    class="btn btn-sm blue-madison filter-submit margin-bottom btn-circle display-none"><i
                                        class="fa fa-search"></i> Search</button>
                                <button class="btn btn-sm default filter-cancel btn-circle display-none"><i
                                        class="fa fa-times"></i> Reset</button>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_email" class="form-control form-filter input-sm" />
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_phone" class="form-control form-filter input-sm" />
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="v_company_name" class="form-control form-filter input-sm" />
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="t_message" class="form-control form-filter input-sm" />
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="ip" class="form-control form-filter input-sm" />
                            </td>
                            <td rowspan="1" colspan="1">
                                <input id="start_date" type="text" name="from_created_at" class="form-control form-filter input-sm from_datetime cursor-pointer margin-bottom-5" placeholder="From">
                                <input id="end_date" type="text" name="to_created_at" class="form-control form-filter input-sm to_datetime cursor-pointer" placeholder="To">
                            </td>
                            <td rowspan="1" class="actions" colspan="1">
                                <div class="margin-bottom-5">
                                    <button class="btn btn-sm btn-outline-primary filter-submit"><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary click_reset filter-submit"><i class="fa fa-times"></i> Reset</button>
                                </div>
                            </td>
                        </tr>                         
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 layout-spacing form-content">
        <div class="widget-content widget-content-area br-6">
            <button type="button" class="close" id="close_right_section">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            <h4>Contact Details</h4>
            <div class="add-form" id="add-form">
                <div class="table-responsive mb-4">
                </div>
            </div>
            <div class="table-responsive mb-4">
                <div class="edit-form" id="edit-form">
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="messagebox" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Message</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body" id="message-body">
            </div>
            <div class="modal-footer">
                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                <a type="button" href="javascript:;" id="reply_message" edit-url="' . ADMIN_URL . 'contact_us/reply/' . $hashids->encode($val['id']) . '" rel="' . $hashids->encode($val['id']) . '" class="btn btn-primary reply_message_popup_button" title="Reply">Replay</a>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        $('.form-content').hide();
        var order = [4, 'desc'];
        var url = ADMIN_URL + 'contact_us/list-ajax';
        TableAjax.init(url, order, 'contact_us_dom');

        $('.from_datetime').datepicker({
            autoclose: true,
            format: 'dd/mm/yyyy',
            todayHighlight: true,
        }).on('change', function (e) {
            $('.to_datetime').datepicker('remove');
            $('.to_datetime').datepicker({
                format: 'dd/mm/yyyy',
                startDate: $('.from_datetime').val(),
                showMeridian: true,
                autoclose: true,
                clearBtn: true,
                todayHighlight: true
            });
        });

        $('.click_search').click(function () {
            $('#datatable_ajax .filter-submit').trigger('click');
        });

        $('.click_reset').click(function () {
            $('#datatable_ajax .filter-cancel').trigger('click');
        });

        $(document).on("click", ".delete_contact_us", function () {
            var url = $(this).attr('delete-url');
            var arrId = $(this).attr('rel');
            var el = $(this);
            if (arrId != '') {
                bootbox.confirm({
                    message: "Are you sure you want to delete this record?",
                    callback: function (result) {
                        if (result) {
                            $.get(url, function (data) {
                                if ($.trim(data) == "TRUE") {
                                    toastr.success('Record deleted.', 'Success!');
                                    el.closest('tr').fadeOut(1500, function () {
                                        $(this).closest('tr').remove();
                                        $('#datatable_ajax').DataTable().ajax.reload();
                                    });
                                } else {
                                    toastr.error('Please try again later.', 'Error!');
                                }
                            });
                        }
                    }
                })
            }
        });
        $(document).on("click", "#reply_message", function () {
            var button = $(this).text();
            var url = $(this).attr('edit-url');
            var arrId = $(this).attr('rel');
            if (arrId != '') {

                $.get(url, function (data) {
                    if ($.trim(button) == 'View Reply')
                    {
                        $('#message-body').html(data);
                        $('#messagebox').modal('show');
                        $('#exampleModalLabel').html('View Reply');
                        $('.reply_message_popup_button').hide();
                    } else {
                        $('#edit-form').html(data);
                        $('.form-content').show();
                        $(".table-content").removeClass("col-xl-12 col-lg-12 col-md-12 col-sm-12");
                        $(".table-content").addClass("col-xl-9 col-lg-9 col-md-9 col-sm-9");
                        $('#add-form').hide();
                        $('#edit-form').show();
                        $('.selectpicker').selectpicker('refresh');
                        $('html, body').animate({
                            scrollTop: $('.form-content').first().offset().top - 200
                        }, 1000);
                    }

                });
            }
        });
        $(document).on("click", ".read-more-show", function (e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            $.ajax({
                type: "get",
                url: "contact_us/get-message",
                data: {'id': id},
                success: function (response) {
                    if ($.trim(response) == 'FALSE') {

                    } else {
                        $('#message-body').html(nl2br(response.records.t_message));
                        $('#message-body').append(nl2br(response.attachment_html));
                        console.log(response.attachment_html);
                        if(response.records.t_reply_content == null || response.records.t_reply_content == ''){
                            $('.reply_message_popup_button').show();
                        }else{
                            $('.reply_message_popup_button').hide();
                        }
                        $('#exampleModalLabel').html('Message');
                        $('#messagebox').modal('show');
                        $('.reply_message_popup_button').attr('edit-url', ADMIN_URL + 'contact_us/reply/' + id);
                        $('.reply_message_popup_button').attr('rel', '"' + id + '"');
                    }
                }
            });
        });

        $(document).on("click", "#close_right_section", function (e) {
            $(".table-content").addClass("col-xl-12 col-lg-12 col-md-12 col-sm-12");
            $(".table-content").removeClass("col-xl-9 col-lg-9 col-md-9 col-sm-9");
            $('.form-content').hide();
        });
        $(document).on("click", ".reply_message_popup_button", function (e) {
            $('#messagebox').modal('hide');
        });

        $(document).on("click", "#block_contact_ip", function () {
            var url = $(this).attr('data-url');
            $.ajax({
                type: "get",
                url: url,
                success: function (response) {
                    if ($.trim(response) == 'FALSE') {
                        toastr.error('Please try again later.', 'Error!');
                    } else {
                        toastr.success('IP blocked.', 'Success!');
                        $('#datatable_ajax').DataTable().ajax.reload();
                    }
                }
            });
        });

    });

</script>
@stop
