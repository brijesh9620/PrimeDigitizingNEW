@extends('admin.layouts.default')
@section('content')

<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="row">
            <div class="col-md-12">
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="page-title caption"><strong> {{ $title }}</strong></div>
                        
                    </div>
                </div>

                <div class="portlet-body">
                    <div class="table-container ">
                        <div class="row">
                            <div class="col-md-12">
                                <form role="form" method="post" class="form-horizontal" id="frmSearchForm" name="frmSearchForm">
                                    <div class="form-wizard">
                                        <div class="form-body">
                                            <div class="tab-content">
                                                <div class="tab-pane active" id="tab1">
                                                    <div class="col-md-4 col-sm-12">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-4" style="padding-left: 0; text-align: left;"> Customer Id:</label>
                                                            <div class="col-md-8">
                                                                <input type="text" class="form-control input-icon" name="v_cust_id" placeholder="Customer Id" id="v_cust_id" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 col-sm-12">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-4" style="padding-left: 0;"> Order Id:</label>
                                                            <div class="col-md-8">
                                                                <input type="text" class="form-control input-icon" name="v_order_id" placeholder="Order Id" id="v_order_id" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 col-sm-12">
                                                        <div class="form-group">
                                                            <label class="control-label col-md-1"> &nbsp;</label>
                                                            <button type="button" class="btn blue-madison hide" id="search_submit"><i class="fa fa-search "></i> Search </button>
                                                            <button type="submit" class="btn btn-md blue-madison button-next"><i class="fa fa-search "></i> Search </button> &nbsp; 
                                                            <button type="reset" class="btn btn-md default filter-cancel btn-circle" id="btn_show_all"><i class="fa fa-times"></i> Reset</button>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="row mt30">

                            <div class="col-md-12">
                                <h4 class="mb-20">Search Result:</h4>
                                <table class="table table-striped table-hover table-bordered" id="datatable_ajax">
                                    <thead>                
                                        <tr role="row" class="heading">                                            
                                            <th>Order ID</th>
                                            <th>Customer name</th>
                                            <th>Design name</th>
                                            <th>Order type</th>                                            
                                            <th>Status</th>
                                            <th>Order date</th>
                                            <th style="padding-right: 0px; background-image: none ! important; width: 160px;" class="actions no-sort" style="width: 250px;">
                                                Actions
                                            </th>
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
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        var order = [5, 'desc'];

        var url = ADMIN_URL + 'support-panel/list-ajax';
        TableAjax.init(url, order);

        $('#frmSearchForm').submit(function () {           
            $('#search_submit').trigger('click');
            return false;
        });
    });
</script>
@stop