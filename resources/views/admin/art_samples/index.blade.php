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
						<div class="page-title caption"><strong><i class="icon-docs"></i> &nbsp; {{ $title }}</strong></div>
						<div class="actions">
							<a class="btn blue-madison btn-circle" href="{{ ADMIN_URL }}art-samples/add">
								<i class="fa fa-plus"></i>
								<span class="hidden-480">Add new a Art Sample</span>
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

						<table class="table table-striped table-hover table-bordered" id="datatable_ajax">
							<thead>                
								<tr role="row" class="heading">
									<th>
										Title
									</th>
								    <th class="no-sort">
										Sample Image
									</th>
									<th width="80">
										Sample Type
									</th>
									<th width="70">
										Price
									</th>
									<th>
										Status
									</th>
                                   
									<th class="actions no-sort">
										Actions
									</th>
								</tr>
								<tr role="row" class="filter">
									<!--<td rowspan="1" colspan="1"></td> -->
									<td rowspan="1" colspan="1">
										<input type="text" name="v_title" class="form-control form-filter input-sm"/>
									</td>
									<td rowspan="1" colspan="1">
										
									</td>
									<td rowspan="1" colspan="1">
										<select class="form-control form-filter input-sm filter" id="e_sample_type" name="e_sample_type">
											<option value="">Select</option>
											<option value="Free">Free</option>
											<option value="Paid">Paid</option>
										</select>
									</td>
									
									<td rowspan="1" colspan="1">
										<input type="text" name="d_price" class="form-control form-filter input-sm"/>
									</td>
									<td rowspan="1" colspan="1">
										<select class="form-control form-filter input-sm filter" id="e_status" name="e_status">
											<option value="">Select</option>
											<option value="1">{{ACTIVE_STATUS}}</option>
											<option value="0">{{INACTIVE_STATUS}}</option>
										</select>
									</td>
                                    
									<td rowspan="1" class="actions" colspan="1">
										<div class="margin-bottom-5">
											<button class="btn btn-sm blue-madison filter-submit btn-circle"><i class="fa fa-search"></i> Search</button>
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
    $(document).ready(function() {
        var url = ADMIN_URL+'art-samples/list-ajax';
        TableAjax.init(url);
	});
</script>
@stop