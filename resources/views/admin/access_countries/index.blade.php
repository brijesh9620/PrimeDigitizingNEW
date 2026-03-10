@extends(ADMIN_LAYOUT)
@section('content')
<div class="layout-px-spacing table-order-pagi-full">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb"> 
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">Users - {{ $title }}</li>
            </ol>
        </nav>
    </div>
    <div class="row layout-top-spacing" id="cancel-row">
        <div class="col-12 col-xl-7 col-lg-7 col-md-7 col-sm-7 layout-spacing">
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
                                    Country
                                </th>
<!--                                <th>
                                    Status
                                </th>-->
<!--                                <th class="no-sort" >
                                    Action
                                </th>-->
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-5 col-lg-5 col-md-5 col-sm-5 col-12 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h4>Manage Country Access</h4>
                <div class="add-form" id="add-form">
                    <div class="table-responsive mb-4">
                        <form action="{{ action('Admin\AccessCountriesController@store') }}" class="form-horizontal" id="frm_access_country_new" method="POST" >
                            <div class="form-group">
                                <label for="country">Countries <span class="text-danger">*</span></label>
                                <select class="selectpicker form-control" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="country_id" name="country_id[]" placeholder="Country">
                                    @if(isset($Countries)&&!empty($Countries))
                                    @foreach($Countries as $value)
                                    <?php
                                    $selected = '';
                                    if (isset($access_countries) && in_array($value['country_id'], $access_countries)) {
                                        $selected = 'selected="selected"';
                                    }
                                    ?>
                                    <option value="{{$value['country_id']}}" {{$selected}}><?php echo $value['country_code'] . ' - ' . $value['country_name'] ?></option>
                                    @endforeach
                                    @endif
                                </select>
                                @if ($errors->has('country_id'))
                                <span class="help-block help-block-error" >{{ $errors->first('country_id') }}</span>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">
                                <div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem">
                                </div>Save
                            </button>
                            <button type="button" class="btn btn-outline-danger mt-3" id="reset_form">Cancel</button>
                        </form>
                    </div>
                </div>
                <div class="edit-form" id="edit-form">
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        var order = [0, 'asc'];
        var url = ADMIN_URL + 'access-countries/list-ajax';
        TableAjax.init(url, order, 'contact_us_dom');

        setTimeout(function () {
            $(document).find('.dt-buttons').remove();
        }, 3000);


        $("#frm_access_country_new").submit(function (e) {
            e.preventDefault();
            var form = $("#frm_access_country_new");
            form.find('.duplicate-error').hide();
            form.find(".form-group").removeClass('has-error');
            if (form_valid("#frm_access_country_new")) {
                var curObj = $(this);
                curObj.find('button[type=submit]').attr('disabled', 'disabled');
                var formData = new FormData($('#frm_access_country_new')[0]);
                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: $("#frm_access_country_new").attr("action"),
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    timeout: 600000,
                    success: function (data) {
                        console.log(data);
                        curObj.find('button[type=submit]').removeAttr('disabled');
                        if ($.trim(data) == '') {
                            form.find('.alert-success').show();
                            setTimeout(function () {
                                form.find('.alert-success').fadeOut(4000);
                            }, 3000);
                            toastr.success('Country updated successfully.', 'Success!');
                            form.find('.alert-danger').hide();
                            $("html, body").animate({
                                scrollTop: 0
                            }, 600);
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                    }
                });
            }
            return false;
        });
    });

</script>
@stop
