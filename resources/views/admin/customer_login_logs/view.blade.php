@extends('admin.layouts.default')
@section('content')
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-eye"></i> {{ $title }}
                    <span style="font-size: 13px;">Last Updated: {{ date('m-d-Y H:i A', strtotime($record->updated_at)) }}</span>
                </div>
                <div class="actions">

                    <a href="{{ ADMIN_URL }}customers" class=" btn blue-madison button-previous"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                </div>
            </div>
            <div class="portlet-body form">
                <form class="form-horizontal">
                    <div class="form-wizard">
                        <div class="form-body">

                            <h3 class="form-section">Personal Details</h3>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>First Name: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{{ $record->v_firstname }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Last Name: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{{ $record->v_lastname }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Email: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{{ $record->v_email }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Phone: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{{ $record->v_phone }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Company Name: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{{ $record->v_company_name }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Cc Email: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{{ $record->v_comp_email }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Address: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{!! nl2br($record->v_address_line_1) !!}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Work/Company Mobile: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{{ $record->v_comp_phone }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Email Verified: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{{ $record->e_email_verification == '1' ? 'Verified' : 'Not Verified' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Signup IP: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static">{{ $record->v_signup_ip }}</p>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <br><br>
                            <h3 class="form-section">Orders</h3>

                            <div class="table-container ">
                                @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                <div class="table-actions-wrapper">
                                    <span></span>
                                    <select class="table-group-action-input form-control input-inline input-small input-sm">
                                        <option value="">Select...</option>
                                        <option value="Delete">Delete</option>
                                    </select>
                                    <button class="btn btn-sm blue-madison table-group-action-submit btn-circle" id="bulk_action"><i class="fa fa-check"></i> Submit</button>
                                    <input type="hidden"  class="table-group-action-url" value="<?php echo
ADMIN_URL . 'users/bulk-action';
?>"/>
                                </div>
                                @endif

                                @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                @include('admin.orders.elements.index_admin')
                                @include('admin.orders.elements.index_support')
                                @elseif(auth()->guard('admin')->user()->e_user_type == 'Designer')
                                @include('admin.orders.elements.index_designer')
                                @endif
                            </div>


                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-9">
                                    <a href="{{ ADMIN_URL }}customers" class=" btn blue-madison button-previous"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'orders/list-ajax/{{ $record->id }}';
        TableAjax.init(url);
    });
</script>


@stop