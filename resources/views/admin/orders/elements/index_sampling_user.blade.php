<?php
if (!isset($default_filter_field)) {
    $default_filter_field = '';
} if (!isset($default_filter_value)) {
    $default_filter_value = '';
}
?>
<div class="table-responsive mb-4">
<table class="table table-striped table-hover table-bordered" id="datatable_ajax">
    <thead>
        <tr role="row" class="heading">
            <th width="50">Order ID</th>
            <th>Category</th>
            <th>Turnaround</th>
            <th>Application</th>
            <th class="no-sort">Remaining Time (HH:MM)</th>
            <th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort" width="225">
                Actions
            </th>
        </tr>
        <tr role="row" class="filter hide">
            <td rowspan="1" colspan="1">
                <input type="text" name="order_id" class="form-control form-filter" placeholder="Order ID"/>
            </td>

            <td rowspan="1" colspan="1">
                <div class="filter-selectpicker">
                    <select class="form-filter selectpicker" name="request_type">
                        <option value="">Select</option>
                        <option value="Embroidery">Embroidery</option>
                        <option value="Vectors">Vector Art</option>
                    </select>
                </div>
            </td>			
            <td rowspan="1" colspan="1">
                <div class="filter-selectpicker">
                    <select class="form-filter selectpicker" name="order_type">
                        <option value="">Select</option>
                        @if(isset($turnaround) && !empty($turnaround)) 
                        @foreach($turnaround as $index => $value)
                        <option value="{{ $index }}"> {{ $value }} </option>
                        @endforeach
                        @endif
                    </select>
                </div>
            </td>
            <td rowspan="1" colspan="1">
                <input type="text" name="v_application" class="form-control form-filter input-sm" placeholder="Application"/>
            </td>
            <td rowspan="1" colspan="1">
                <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>
            </td>
            <td rowspan="1" class="actions" colspan="1">
                <div class="margin-bottom-5">
                    <button class="btn btn-sm btn-outline-primary filter-submit"><i class="fa fa-search"></i> Search</button>
                    <button class="btn btn-sm btn-outline-primary filter-cancel"><i class="fa fa-times"></i> Reset</button>
                </div>
            </td>
        </tr>                                
    </thead>
    <tbody>
    </tbody>
</table>
</div>