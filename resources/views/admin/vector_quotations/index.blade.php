@extends('admin.layouts.default')
@section('content')
<style>
    .error-inner{color:red;}
</style>
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="row">
            <div class="col-md-12">
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="page-title caption"><strong><i class="icon-basket"></i> {{ $title }}</strong></div>
                        <!-- <div class="actions">
                                <a class="btn blue-madison btn-circle" href="{{ ADMIN_URL }}users/add">
                                        <i class="fa fa-plus"></i>
                                        <span class="hidden-480">Orders</span>
                                </a>
                        </div> -->
                    </div>
                </div>                     
                <div class="portlet-body">
                    <div class="table-container ">
                        @if(Session::has('success-message'))                    
                        <div class="Metronic-alerts alert alert-success fade in">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                            <i class="fa-lg fa fa-check "></i> 
                            <span class="message">{!!Session::get('success-message')!!}</span>
                        </div>
                        @endif

                        @if(Session::has('error-message'))                    
                        <div class="Metronic-alerts alert alert-danger fade in">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                            <i class="fa-lg fa fa-close "></i> 
                            <span class="message">{!!Session::get('error-message')!!}</span>
                        </div>
                        @endif

                        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                        <div class="table-actions-wrapper">
                            <span></span>
                            <select class="table-group-action-input form-control input-inline input-small input-sm">
                                <option value="">Select...</option>
                                <option value="Delete">Delete</option>
                            </select>
                            <button class="btn btn-sm blue-madison table-group-action-submit btn-circle" id="bulk_action"><i class="fa fa-check"></i> Submit</button>
                            <input type="hidden"  class="table-group-action-url" value="<?php
                                   echo
                                   ADMIN_URL . 'users/bulk-action';
                                   ?>"/>
                        </div>
                        @endif	
                        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                        @include('admin.vector_quotations.elements.index_admin')
                        @elseif(auth()->guard('admin')->user()->e_user_type == 'Designer')
                        @include('admin.vector_quotations.elements.index_designer')
                        @elseif(auth()->guard('admin')->user()->e_user_type == 'Support')
                        @include('admin.vector_quotations.elements.index_support_user')
                        @endif
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'vector-art-quotations/list-ajax';
        var orderBy = [0, "desc"];
                 @if (auth()->guard('admin')->user()->e_user_type == 'Admin')
                var orderBy = [1, "desc"];
                @endif
                TableAjax.init(url, orderBy);
    });
</script>
@stop