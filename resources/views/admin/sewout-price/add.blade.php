@extends(ADMIN_LAYOUT)
@section('content')

<?php

use Hashids\Hashids;

$hashids = new Hashids();
?>

<div class="layout-px-spacing">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}sewout-price-settings">Sewout Price Setting </a></li>
                <li class="breadcrumb-item active"  aria-current="page">{{$title}}</li>
            </ol>
        </nav>
    </div>

    <div class="row layout-top-spacing" id="place-order-page">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing placeorder-bg">
            <div class="bio layout-spacing">
                <div class="widget-content widget-content-area br-6">
                    <div class="row">

                        <div class="col-lg-8 offset-lg-2">
                            <div class="row">
                                <div class="col-lg-10 mx-auto underline-content">
                                    <h3 class="">Manage {{$title}}</h3>
                                    <div class="add-form" id="add-form">
                                        <form role="form" method="post" class="form-horizontal" id="frmAdd_new" name="frmAdd" action="{{isset($record->id)?action('Admin\SewoutPriceController@anyEdit', ['id'=> $hashids->encode($record->id)]):action('Admin\SewoutPriceController@anyAdd')}}" enctype="multipart/form-data">
                                            <input type="hidden" value="{{isset($record->id)?$hashids->encode($record->id):0}}" id="sewout_id">
                                            <input type="hidden" name="for" value="Price setting" id="request_for">
                                            <input type="hidden" name="redirect_url" value="{{ADMIN_URL}}price" id="redirect_url">
                                            <div class="form-group">
                                                <label>
                                                    Application <span class="text-danger"> *</span>
                                                </label>
                                                <select class="form-control form-control-sm input-icon required selectpicker" id="i_application_id" name="i_application_id" placeholder="Application" {{isset($record->id) ? 'disabled="disabled"' : ''}}>
                                                    <option value="" >--Select--</option>
                                                    @foreach($applications['embroidery'] as $key => $value)
                                                    <option value="{{ $key }}" {{ isset($record->id) && $key == $record->i_application_id ? 'selected=""' : '' }}>{{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>
                                                    Status
                                                </label>
                                                <div class="form-group">
                                                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                        <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" checked="checked">
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            @if(isset($sewouts) && !empty($sewouts))
                                            <div class="form-group design-wise-price">
                                                <label>
                                                    Sewout Price
                                                    <span class="text-danger"> * </span>
                                                </label>
                                                <?php
                                                $sewout = array();
                                                if (isset($record->sewout_price)) {
                                                    $sewout = @json_decode($record->sewout_price, true);
                                                }
                                                ?>
                                                <div class="sewout-price-div">
                                                    <div class="row">
                                                        <div class="table-responsive" bis_skin_checked="1">
                                                            <table class="table table-hover table-striped mb-4">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="text-center">Sewout Option</th>
                                                                        @foreach($customer_levels as $levelkey => $level)
                                                                        <th class="text-center">{{ $level }}</th>
                                                                        @endforeach
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($sewouts as $k => $v)
                                                                    <tr class="price-row form-group">
                                                                        <?php $cnt = 1 ?>
                                                                        @foreach($customer_levels as $ck => $cv)
                                                                        @if($cnt==1)
                                                                        <td class="text-center">{{ $v->name }}</td>
                                                                        @endif
                                                                        <td class="text-center"><input type="text" class="form-control form-control-sm number required" name="sewout_price[{{$hashids->decode($ck)[0]}}][{{ $v->id }}]" placeholder="" id="sewout_price" maxlength="10" value="{{(!empty($sewout) && isset($sewout[$hashids->decode($ck)[0]]) && isset($sewout[$hashids->decode($ck)[0]][$v->id]))? $sewout[$hashids->decode($ck)[0]][$v->id] :0}}"/></td>
                                                                        <?php $cnt++ ?>
                                                                        @endforeach
                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            <button type="submit" class="btn btn-primary mt-3 price_submit_button"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</i></button>
                                            <a href="{{ ADMIN_URL }}price" class="btn btn-outline-danger mt-3" id="">Cancel</a>
                                        </form>
                                    </div>
                                    <div class="edit-form" id="edit-form"></div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        var applications = '{!! json_encode($applications) !!}';
        applications = JSON.parse(applications);
        $('.form-group #i_application_id').on('change', function () {
            let value = $(this).val();
            var url = '{{ ADMIN_URL }}sewout/check-sewout';
            var token = '<?php echo csrf_token() ?>';
            $.ajax({
                type: 'POST',
                url: url,
                data: {
                    _token: token,
                    application_id: value
                },
                success: function (data) {
                    if (data && data != 'FALSE') {
                        $(".design-wise-price").removeClass('hide');
                        $(".sewout-price-div").html(data);
                    } else {
                        $(".design-wise-price").addClass('hide');
                    }

                }
            });
        });
        setTimeout(function () {
            var sewout_id = $(document).find('#sewout_id').val();
            console.log(sewout_id);
            if (sewout_id == 0) {
                var application_option = '<option value="">--Select--</option>';
                $.each(applications.embroidery, function (val, label) {
                    application_option += '<option value="' + val + '">' + label + '</option>';
                });
                $('.form-group #i_application_id').html(application_option);
                $('.form-group #i_application_id').selectpicker('val', application_option);
                $('.selectpicker').selectpicker('refresh');
            }
        }, 2000);

        $('.price_submit_button').click(function (e) {
            if (!$('.form-group #i_application_id').is(':disabled')) {
                var value = $('.form-group #i_application_id').val();
                var customer_level_id = $(document).find('#customer_level_id option:selected').val();
            }
            setTimeout(function () {
                window.location.href = ADMIN_URL + 'sewout-price-settings';
            }, 7000);
        });
    });
</script>
@stop