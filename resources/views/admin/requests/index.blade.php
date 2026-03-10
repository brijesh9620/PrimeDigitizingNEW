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
        <li class="breadcrumb-item active"  aria-current="page">Users - {{ $title }}</li>
    </ol>
</nav>
</div>
<div class="row layout-top-spacing" id="cancel-row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing">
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
                <table class="table table-striped table-hover table-bordered " id="datatable_ajax">
                    <thead>
                        <tr role="row" class="heading">
                            <th>
                                Date
                            </th>
                            <th>
                                IP
                            </th>
                            <th>
                                Country
                            </th>
                            <th>
                                Remark
                            </th>
                            <th>
                                Status
                            </th>
                            <th class="no-sort" >
                                Action
                            </th>
                            <!--style=" width:00px !important;"-->
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="change_action_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" id="exampleModalLabel">Active Request</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <form role="form" method="post" id="frmChangeActionRemark" name="frmChangeActionRemark" onsubmit="return false;">
                <div class="modal-body">
                    <div class="form-group">
                        <input type="hidden" class="form-control input-icon" id="ip_id" value=""/>
                        <input type="hidden" class="form-control input-icon" id="status" value=""/>
                        <label>Remark </label>
                        <div class="input-group" style="width: 100%;">
                            <input type="text" class="form-control input-icon required" name="change_status_remark" placeholder="Enter Remark" id="change_status_remark" value=""/>
                        </div>
                    </div>
                    <span id="t_remark_content_error" class="help-block help-block-error hide">Please enter remark content.</span>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-danger" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Close</button>
                    <button type="submit" class="btn btn-primary" id="send_change_status_remark">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        var order = [2, 'desc'];
        var url = ADMIN_URL + 'request-ips/list-ajax';
        TableAjax.init(url, order, 'contact_us_dom');

        $(document).find('.dt-buttons').addClass('hide');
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

        $(document).on('change', '.change-status', function () {
            var status = $(this).data('status');
            var ip_id = $(this).data('id');
            $('#ip_id').val(ip_id);
            $(document).find('.status-title').text(status + ' Request');
            $(document).find('#status').val(status);
            $('#change_action_modal').modal("show");
        });
        $(document).on('click', '.check-location', function (e) {
            var ip = $(this).data('ip');
            var id = $(this).data('id');
            e.preventDefault();
            console.log(ip + ' ' + id);
            return false;
            $.ajax({
                type: 'POST',
                url: ADMIN_URL + 'request-ips/check-location/' + ip + '/' + id,
                success: function (data) {
                    console.log(data);
                    return false;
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
        });

        $("#change_action_modal").on('hide.bs.modal', function () {
            $('#datatable_ajax').DataTable().ajax.reload();
        });

        $('#frmChangeActionRemark').submit(function () {
            var status = $('#status').val();
            var ip_id = $('#ip_id').val();
            if (form_valid('#frmChangeActionRemark')) {
                $('#change_action_modal').find('button').attr('disabled', 'disabled');
                $('#send_change_status_remark').text('Sending...');
                var postData = $("#frmChangeActionRemark").serialize();
                $.post(ADMIN_URL + 'request-ips/change-status/' + status + '/' + ip_id, postData, function (data) {
                    $('#change_action_modal').find('button').removeAttr('disabled');
                    $('#send_change_status_remark').text('Send');
                    if ($.trim(data) == 'TRUE') {
                        $('#change_action_modal').modal('toggle');
                        toastr.success('Ip has been ' + status + 'ed successfully.', 'Success!');
                        setTimeout(function () {
                            //window.location.reload();
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }, 200);
                    } else {
                        toastr.error('Please try again later.', 'Error!');
                    }
                });
            }

        });
    });

</script>
<style>
    .status-title{
        text-transform: capitalize;
    }
</style>
@stop
