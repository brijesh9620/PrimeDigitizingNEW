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
        <tr role="row" class="total">
            <th width="50" colspan="11" class="text-center">Total Amount - $<span id="totalAmount">0</span></th>
        </tr>
        <tr role="row" class="heading">
            <?php if ($default_filter_field == 'remaining'): ?>
                <th class="order-ID" width="50">Order ID</th>
                <th class="turnaround">Turnaround</th>
                <th class="order-date">Remaining Hour</th>
                <th class="employee">Employee</th>
                <!--<th>QC</th>-->
                <th class="status">Status</th>
                <th class="category">Category</th>
                <th class="application">Application</th>
                <th class="price" width="50">Price</th>
                <th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort" width="225"> Actions </th>
            <?php else: ?>
                <th class="order-ID" width="50">Order ID</th>
                <th class="customer-ID" width="50">Customer ID</th>
                {{-- <th>Company Name</th> --}}
                <th class="category">Category</th>
                <th class="price">Price</th>
                <th class="turnaround">Turnaround</th>
                <th class="application">Application</th>
                <th class="order-as">Order As</th>			
                <th class="order-on">Order On <span class="order_timezone"> (IST) </span></th>				
                <th style="padding-right: 0px; background-image: none ! important align:right;" class="actions no-sort" width="225"> Actions </th>
            <?php endif; ?>
        </tr>
        <tr role="row" class="filter hide">
            <?php if ($default_filter_field == 'remaining'): ?>
                <td class="order-ID" rowspan="1" colspan="1">
                    <!-- <input type="text" name="order_id" class="form-control form-filter" placeholder="Order ID"/> -->
                <td class="turnaround" rowspan="1" colspan="1">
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
                <td class="order-date" rowspan="1" colspan="1">
                    <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>
                </td>
                <td class="employee" rowspan="1" colspan="1">
                    <input type="text" name="designer_name" class="form-control form-filter input-sm" placeholder="Employee"/>
                </td>
    <!--                <td rowspan="1" colspan="1">
                    <input type="text" name="qc" class="form-control form-filter input-sm datepicker" placeholder="QC"/>
                </td>-->
                <td class="status" rowspan="1" colspan="1">
                    <div class="filter-selectpicker">
                        <select class="form-filter selectpicker" name="i_order_status_id">
                            <option value="">Select</option>
                            @foreach($order_status  as $key => $value)
                            @if(in_array($key, [1,4,5]))
                            <option value="{{ $key }}">{{ $value }}</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                </td>
                <td class="category" rowspan="1" colspan="1">
                    <div class="filter-selectpicker">
                        <select class="form-filter selectpicker" name="request_type">
                            <option value="">Select</option>
                            <option value="Embroidery">Embroidery</option>
                            <option value="Vectors">Vector Art</option>
                        </select>
                    </div>
                </td>
                <td class="application" rowspan="1" colspan="1">
                    <input type="text" name="v_application" class="form-control form-filter input-sm" placeholder="Application"/>
                </td>
                <td class="price" rowspan="1" colspan="1">
                    <input type="number" name="price_min" class="form-control form-filter input-sm mb-5" placeholder="Min Price" style="width:60px"/>
                    <input type="number" name="price_max" class="form-control form-filter input-sm" placeholder="Max Price" style="width:60px"/>
                </td>
                <td rowspan="1" class="actions" colspan="1">
                    <div class="margin-bottom-5">
                        <button class="btn btn-sm btn-outline-primary filter-submit"><i class="fa fa-search"></i> Search</button>
                        <button class="btn btn-sm btn-outline-primary filter-cancel"><i class="fa fa-times"></i> Reset</button>
                    </div>
                </td>
            <?php else: ?>
                <td class="order-ID" rowspan="1" colspan="1">
                    <!-- <input type="text" name="order_id" class="form-control form-filter" placeholder="Order ID"/> -->
                </td>
                <td class="customer-ID" rowspan="1" colspan="1">
                    <input type="text" name="v_cust_id" class="form-control form-filter" placeholder="Customer ID"/>
                </td>
                {{-- <td rowspan="1" colspan="1">
                    <input type="text" name="v_company_name" class="form-control form-filter input-sm" placeholder="Company Name"/>
    </td> --}}
    <td class="category" rowspan="1" colspan="1">
        <div class="filter-selectpicker">
            <select class="form-filter selectpicker" name="request_type">
                <option value="">Select</option>
                <option value="Embroidery">Embroidery</option>
                <option value="Vectors">Vector Art</option>
            </select>
        </div>
    </td>
    <td rowspan="1" colspan="1">
        <input type="number" name="price_min" class="form-control form-filter input-sm mb-5" placeholder="Min Price" style="width:60px"/>
        <input type="number" name="price_max" class="form-control form-filter input-sm" placeholder="Max Price" style="width:60px"/>
    </td>
    <td class="turnaround" rowspan="1" colspan="1">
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
    <td class="application" rowspan="1" colspan="1">
        <input type="text" name="v_application" class="form-control form-filter input-sm" placeholder="Application"/>
    </td>
    <td class="order-as" rowspan="1" colspan="1">
        <div class="filter-selectpicker">
            <select class="form-filter selectpicker" name="order_as">
                <option value="">Select</option>
                <option value="Client">Client</option>
                <option value="Admin">Admin</option>
            </select>
        </div>
    </td>
    <td class="oder-date" rowspan="1" colspan="1">
        <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>            
    </td>

    <td rowspan="1" class="actions" colspan="1">
        <div class="margin-bottom-5">
            <button class="btn btn-sm btn-outline-primary filter-submit"><i class="fa fa-search"></i> Search</button>
            <button class="btn btn-sm btn-outline-primary filter-cancel"><i class="fa fa-times"></i> Reset</button>
        </div>
    </td>
<?php endif; ?>
</tr>                                
</thead>
<tbody>
</tbody>
</table>
</div>