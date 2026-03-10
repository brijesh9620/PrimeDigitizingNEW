<?php
if(!isset($default_filter_field)){
	$default_filter_field = '';
} if(!isset($default_filter_value)){
	$default_filter_value = '';
}
?>
<table class="table table-striped table-hover table-bordered" id="datatable_ajax">
<thead>                
	<tr role="row" class="heading">
		<th style="padding-right: 0px; background-image: none ! important;" class="actions no-sort"><input type="checkbox"  class="group-checkable" /></th>
		<th width="80">Order ID</th>
		<th>Customer name</th>
		<th>Design name</th>
		<th>Order Type</th>
		<th class="no-sort">Designer Name</th>
		<th width="100">Total Price</th>
		<th width="150" class="no-sort">Order Status</th>
		<th>Order Date</th>	
		<th class="no-sort">Paid / Unpaid</th>
		<th class="no-sort">Remaining Time (HH:MM)</th>
		<th style="padding-right: 0px; background-image: none ! important; align:right;" class="actions no-sort" width="225"> Actions </th>
	</tr>
	<tr role="row" class="filter">
		<td rowspan="1" colspan="1"> </td>
		<td rowspan="1" colspan="1">
			<input type="text" name="order_id" class="form-control form-filter" placeholder="Order ID"/>
		</td>
		<td rowspan="1" colspan="1">
			<input type="text" name="cust_name" class="form-control form-filter input-sm" placeholder="Customer Name"/>
		</td>
		<td rowspan="1" colspan="1">
			<input type="text" name="design_name" class="form-control form-filter input-sm" placeholder="Design Name"/>
		</td>
		<td rowspan="1" colspan="1">
			<select class="form-control form-filter input-sm filter" name="order_type">
				<option value="">Select</option>
				<option value="1">Rush</option>
				<option value="2">Next day</option>
				<option value="3">Two days</option>
			</select>
		</td>
		<td rowspan="1" colspan="1">
			<input type="text" name="designer_name" class="form-control form-filter input-sm" placeholder="Designer Name"/>
		</td>
		<td rowspan="1" colspan="1">
			<input type="number" name="price_min" class="form-control form-filter input-sm mb-5" placeholder="Min Price"/>
			<input type="number" name="price_max" class="form-control form-filter input-sm" placeholder="Max Price"/>
		</td>
		<td rowspan="1" colspan="1">
			<select class="form-control form-filter input-sm filter" name="i_order_status_id">
				<option value="">Select</option>
				@foreach($order_status  as $key => $value)
					<option value="{{ $key }}" {{ $default_filter_field == 'status' && $default_filter_value == $key ? ' selected=""' : '' }}>{{ $value }}</option>
				@endforeach
			</select>
		</td>
		<td rowspan="1" colspan="1">
			<input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>
		</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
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