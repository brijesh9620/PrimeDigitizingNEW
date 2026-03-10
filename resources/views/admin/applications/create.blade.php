@extends('admin.layouts.default')
@section('content')
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-edit"></i> {{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <?php
                $queryString = '';
                $type = isset($_GET['type']) ? $_GET['type'] : '';
                if ($type != '') {
                    $queryString = '?type=' . $type;
                }
                ?>
                <form  action="{{url(ADMIN_URL.'orderapplications/store'.$queryString)}}" class="form-horizontal" id="frmCreate" method="POST" >
                    {{-- <input type="hidden" value="{{ action('Admin\orderapplications@getIndex') }}" name="redirect_url" id="redirect_url"> --}}
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="row tab-pane active" id="tab1">
                                    <div class="form-row col-md-12 first-form-row">
                                        <div class="col-md-6 custome-m">
                                            <label>Application Name <span class="redLabel">*</span></label>
                                            <input type="text" class="form-control input-icon required alpha" name="applicationname" placeholder="Application Name" id="applicationname" value=""/>
                                            @if ($errors->has('applicationname'))
                                            <span class="help-block help-block-error">{{ $errors->first('applicationname') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-row col-md-12">
                                        <div class="col-md-2 custome-m">
                                            <label>Type<span class="redLabel">*</span></label>
                                            <select class="form-control form-filter input-sm required" id="type" name="type"  placeholder="Type">
                                            <option value="">Select</option>
                                            <option value="Embroidery">Embroidery</option>
                                            <option value="VectorArt">VectorArt</option>
                                            </select>
                                            <!-- <div id="error_v_email" class="duplicate-error " style="display: none;">Email already exits.</div> -->
                                            @if ($errors->has('type'))
                                            <span class="help-block help-block-error">{{ $errors->first('type') }}</span>
                                            @endif
                                        </div>
                                        <div class="col-md-2 custome-m">
                                            <label>Status<span class="redLabel">*</span></label>
                                            <select class="form-control form-filter input-sm filter required" id="is_active" name="is_active" placeholder="Status">
                                            <option value="">Select</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                            </select>
                                            @if ($errors->has('is_active'))
                                            <span class="help-block help-block-error">{{ $errors->first('is_active') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-row col-md-12">
                                        <div class="col-md-6 custome-m" style="margin-top:15px;">
                                            <button type="submit" class="btn blue-madison button-next">Create <i class="fa fa-check-square-o "></i></button>
                                            <a href="{{ ADMIN_URL }}customers" class="btn btn-outline-danger button-previous">Cancel </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<style>
    .custome-m {
        margin-bottom: 15px;
    }
    .first-form-row {
        margin-top: 12px;
    }
    .custom-zip {
        padding-right: 0px;

    }
</style>
<script>
    $(document).ready(function () {
        $("#frmCreate").submit(function () {
            var form = $("#frmCreate");
            form.find('.duplicate-error').hide();
            form.find(".form-group").removeClass('has-error');
        });
    });

</script>

@stop
