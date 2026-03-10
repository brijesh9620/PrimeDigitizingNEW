@extends('layouts.main')
@section('content')
<!-- Page header -->
<div class="page-header page-header-light border-bottom-1 border-top-1 border-top-melco border-bottom-melco">
    <div class="breadcrumb-line breadcrumb-line-light header-elements-md-inline">
        <div class="d-flex">
            <div class="breadcrumb">
                <a href="{{ SITE_URL }}dashboard" class="breadcrumb-item"><i class="icon-home7 mr-2"></i> Dashboard</a>
                <span class="breadcrumb-item active"><i class="icon-bell2 mr-2"></i>Notifications</span>
            </div>
        </div>
    </div>
</div>
<div class="content">
    <div class="row">
        <div class="col-md-12">
            @if(Session::has('account_success_message'))
            <div class="alert alert-primary border-0 alert-dismissible">
                <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
                <span class="font-weight-semibold">{!! Session::get('account_success_message') !!}</span>
            </div>
            @endif
            @if(Session::has('account_error_message'))
            <div class="alert alert-danger border-0 alert-dismissible">
                <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
                <span class="font-weight-semibold">{!! Session::get('account_error_message') !!}</span>
            </div>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card border-1 border-primary">
                <div class="card-header alpha-indigo text-white header-elements-inline">
                    <h3 class="card-title"><i class="icon-basket mr-2"></i> Notifications</h3>
                </div>

                <div class="card-body">
                    <table class="table notifications">
                        <thead>
                            <tr>
                                <th></th>
                                <th width="13%">Order ID</th>
                                <th>Notification</th>
                                <th>Page</th>
                                <th>Date</th>
                                <th class="text-center">Actions</th>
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
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/notifications.js"></script>
@stop
