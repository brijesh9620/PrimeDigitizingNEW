@extends('admin.layouts.default')
@section('content')
    <div class="page-content-wrapper">
        <div class="page-content" style="min-height:1100px">
            <div class="row">
                <div class="col-md-12">
               	    <div class="portlet">
					   <div class="portlet-title">
                          <div class="page-title caption"><strong><i class="fa fa-list"></i> Email Template List</strong></div>
                          <div class="actions">
                            <a class="btn blue-madison btn-circle hide" href="{{ ADMIN_URL }}/email_template/add">
                                <i class="fa fa-plus"></i>
                                <span class="hidden-480">Add New Email Template</span>
                            </a>
                        </div>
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
                            <div class="table-actions-wrapper">
                                <span></span>
    						<!--	<select class="table-group-action-input form-control input-inline input-small input-sm">
    								<option value="">Select...</option>
    								<option value="Delete">Delete</option>
    							</select>
    							<button class="btn btn-sm blue-madison table-group-action-submit btn-circle" id="bulk_action"><i class="fa fa-check"></i> Submit</button>  -->
                              <!--  <input type="hidden"  class="table-group-action-url" value="<?php echo ADMIN_URL.'/email_template/bulk-action';?>"/>-->
    					   </div>
                            <table class="table table-striped table-hover table-bordered" id="datatable_ajax"> <!-- editable_resources_filter -->
                                <thead>
                                    <tr role="row" class="heading">
                                      <!--  <th  style="padding-right: 0px; background-image: none ! important;" class="actions no-sort"><input type="checkbox" class="group-checkable" /></th>-->
                                        <th>
                                           Template Title
                                        </th>
                                        <th>
                                            Template Subject
                                        </th>
                                        <th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort">
                                             Actions
                                        </th>
                                    </tr>
                                    <tr role="row" class="filter">
                                    
                                         <td rowspan="1" colspan="1">
                                            <input type="text" name="v_template_title" class="form-control form-filter input-sm"/>
            						     </td>
                                         <td rowspan="1" colspan="1">
                                            <input type="text" name="v_template_subject" class="form-control form-filter input-sm"/>
            						     </td>
                                         <td rowspan="1" class="actions" colspan="1">
                                            <div class="margin-bottom-5">
            									<button class="btn btn-sm blue-madison filter-submit margin-bottom btn-circle"><i class="fa fa-search"></i> Search</button>
                                                <button class="btn btn-sm default filter-cancel btn-circle"><i class="fa fa-times"></i> Reset</button>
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
            </div>
        </div>
    </div>
<script>
    $(document).ready(function(){
        var url = ADMIN_URL+'email_template/list-ajax';
        TableAjax.init(url);

    });
</script>
@stop
