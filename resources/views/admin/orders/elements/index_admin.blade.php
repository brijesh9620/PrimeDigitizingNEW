<?php
if (!isset($default_filter_field)) {
    $default_filter_field = '';
} if (!isset($default_filter_value)) {
    $default_filter_value = '';
}
?>
@if($default_filter_field == 'ready')
<div class="underline-content">
    <ul class="nav nav-tabs mb-3" id="lineTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="underline-home-tab" data-toggle="tab" href="#underline-home" role="tab" aria-controls="underline-home" aria-selected="true"> Orders</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="underline-profile-tab" data-toggle="tab" href="#underline-profile" role="tab" aria-controls="underline-profile" aria-selected="false"> Monthly orders</a>
        </li>
    </ul>
</div>
<div class="tab-content" id="lineTabContent-3">
    <div class="tab-pane fade show active" id="underline-home" role="tabpanel" aria-labelledby="underline-home-tab">
        @endif
        <div class="table-responsive mb-4">
            <table class="table table-striped table-hover table-bordered " id="datatable_ajax">
                <thead>
                    <tr role="row" class="total">
                        <th width="50" colspan="11" class="text-center">
                            Total Amount - $<span class="totalAmount">0</span>
                            <!-- <div class="margin-bottom-5 alignright">
                                <button class="btn btn-sm blue-madison filter-submit margin-bottom btn-circle"><i class="fa fa-search"></i> Search</button>
                                <button class="btn btn-sm default filter-cancel btn-circle"><i class="fa fa-times"></i> Reset</button>
                            </div> -->
                        </th>
                    </tr>
                    <tr role="row" class="heading">
                        <?php if ($default_filter_field == 'remaining'): ?>
                            <th class="order-ID" width="50">Order ID</th>
                            <th class="turnaround">Turnaround</th>
                            <th class="remaining-hour">Remaining Hour</th>
                            <th class="employee">Employee</th>
                            <!--<th>QC</th>-->
                            <th class="status no-sort">Status</th>
                            <th class="category">Category</th>
                            <th class="application">Application</th>
                            <th  class="price" width="50">Price</th>
                            <th class="actions no-sort" style="width: 286px;" class="actions no-sort"> Actions </th>
                        <?php elseif ($default_filter_field == 'all' || $default_filter_field == 'archived'): ?>
                            <th class="order-ID" width="50">Order ID</th>
                            <th class="customer-ID" width="50">Customer ID</th>
                            <th class="category">Category</th>
                            <th class="price">Price</th>
                            <th class="turnaround">Turnaround</th>
                            <th class="application">Application</th>
                            <th class="status no-sort">Status</th>
                            <th class="order-as">Order As</th>			
                            <th class="order-on">Order On <span class="order_timezone"> (IST) </span></th>			
                            <th style="width: 276px;" class="actions no-sort" width="225"> Actions </th>
                        <?php elseif ($default_filter_field == 'design'): ?>
                            <th class="order-ID" width="50">Order ID</th>
                            <th class="customer-ID" width="50">Customer ID</th>
                            <th class="price no-sort">Design SKU</th>
                            <th class="order-as no-sort">Design Name</th>          
                            <th class="order-on no-sort">Total Items </th>   
                            <th class="order-on">Total Discount </th>  
                            <th class="order-on">Total Price </th>   
                            <th class="order-on">Order On <span class="order_timezone"> (IST) </span></th>
                            <th style="width: 276px;" class="actions no-sort" width="225"> Actions </th>
                        <?php elseif ($default_filter_field == 'pending-on-qc'): ?>
                            <th class="order-ID" width="50">Order ID</th>
                            <th class="customer-ID" width="50">Customer ID</th>
                            <th class="remaining-hour">Remaining Hour</th>
                            <th class="category">Category</th>
                            <th style="width: 276px;" class="actions no-sort" width="225"> Actions </th>
                            {{-- <th>Company Name</th> --}}
                            <!--<th class="price">Price</th>-->
                            <!--<th class="turnaround">Turnaround</th>-->
                            {{-- <th class="turnaround">Status</th> --}}
                            <!--<th class="application">Application</th>-->
                            <!--<th class="order-as">Order As</th>-->			
                        <?php elseif ($default_filter_field == 'in-process'): ?>
                            <th class="order-ID" width="50">Order ID</th>
                            <th class="customer-ID" width="50">Customer ID</th>
                            {{-- <th>Company Name</th> --}}
                            <th class="category">Category</th>
                            <th class="price">Price</th>
                            <th class="turnaround">Turnaround</th>
                            {{-- <th class="turnaround">Status</th> --}}
                            <th class="application">Application</th>
                            <th class="order-as no-sort">Status</th>			
                            <th class="order-on">Order On <span class="order_timezone"> (IST) </span></th>			
                            <th style="width: 276px;" class="actions no-sort" width="225"> Actions </th>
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
                            <th style="width: 276px;" class="actions no-sort" width="225"> Actions </th>
                        <?php endif; ?>
                    </tr>
                    <tr role="row" class="filter hide">
                        <?php if ($default_filter_field == 'remaining'): ?>
                            <td rowspan="1" colspan="1">
                                <!-- <input type="text" name="order_id" class="form-control form-filter" placeholder="Order ID"/> -->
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
                                <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="designer_name" class="form-control form-filter input-sm" placeholder="Employee"/>
                            </td>
                <!--                <td rowspan="1" colspan="1">
                                <input type="text" name="qc" class="form-control form-filter input-sm datepicker" placeholder="QC"/>
                            </td>-->
                            <td rowspan="1" colspan="1">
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
                                <input type="text" name="v_application" class="form-control form-filter input-sm" placeholder="Application"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="number" name="price_min" class="form-control form-filter input-sm mb-2" placeholder="Min Price"/>
                                <input type="number" name="price_max" class="form-control form-filter input-sm" placeholder="Max Price"/>
                            </td>
                            <td rowspan="1" class="actions" colspan="1">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary filter-submit"><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary filter-cancel"><i class="fa fa-times"></i> Reset</button>
                                </div>
                            </td>
                        <?php elseif ($default_filter_field == 'all' || $default_filter_field == 'archived'): ?>
                            <td class="order-ID" rowspan="1" colspan="1">
                                <!-- <input type="text" name="order_id" class="form-control form-filter" placeholder="Order ID"/> -->
                            </td>
                            <td class="customer-ID" rowspan="1" colspan="1">
                                <input type="text" name="v_cust_id" class="form-control form-filter" placeholder="Customer ID"/>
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
                            <td class="price" rowspan="1" colspan="1">
                                <input type="number" name="price_min" class="form-control form-filter input-sm mb-2" placeholder="Min Price"/>
                                <input type="number" name="price_max" class="form-control form-filter input-sm" placeholder="Max Price"/>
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
                            <td rowspan="1" colspan="1">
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
                            <td class="order-as" rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" name="order_as">
                                        <option value="">Select</option>
                                        <option value="Client">Client</option>
                                        <option value="Admin">Admin</option>
                                    </select>
                                </div>
                            </td>
                            <td class="order-on" rowspan="1" colspan="1">
                                <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>            
                            </td>

                            <td rowspan="1" class="actions" colspan="1">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary filter-submit mb-1"><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary filter-cancel mb-1"><i class="fa fa-times"></i> Reset</button>
                                </div>
                            </td>
                        <?php elseif ($default_filter_field == 'design'): ?>
                            <td class="order-ID" rowspan="1" colspan="1">
                                <input type="text" name="order_id" class="form-control form-filter" placeholder="Order ID"/> 
                            </td>
                            <td class="customer-ID" rowspan="1" colspan="1">
                                <input type="text" name="v_cust_id" class="form-control form-filter" placeholder="Customer ID"/>
                            </td>
                            <td class="customer-ID" rowspan="1" colspan="1">
                                <input type="text" name="design_sku" class="form-control form-filter"/>
                            </td>
                            <td class="customer-ID" rowspan="1" colspan="1">
                                <input type="text" name="design_name_json" class="form-control form-filter"/>
                            </td>
                            <td class="price" rowspan="1" colspan="1">
                                {{-- <input type="text" name="items" class="form-control form-filter"/> --}}
                            </td>
                            <td class="order-as" rowspan="1" colspan="1">
                                <input type="text" name="discount_price" class="form-control form-filter"/>
                            </td>
                            <td class="order-on" rowspan="1" colspan="1">
                                <input type="number" name="price_min" class="form-control form-filter input-sm mb-2" placeholder="Min Price"/>
                                <input type="number" name="price_max" class="form-control form-filter input-sm" placeholder="Max Price"/>
                            </td>
                            <td class="order-on" rowspan="1" colspan="1">
                                <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>            
                            </td>
                            <td rowspan="1" class="actions" colspan="1">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary filter-submit mb-1"><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary filter-cancel mb-1"><i class="fa fa-times"></i> Reset</button>
                                </div>
                            </td>
                        <?php elseif ($default_filter_field == 'pending-on-qc'): ?>
                            <td class="order-ID" rowspan="1" colspan="1">
                               <!-- <input type="text" name="order_id" class="form-control form-filter" placeholder="Order ID"/> -->
                            </td>
                            <td class="customer-ID" rowspan="1" colspan="1">
                                <input type="text" name="v_cust_id" class="form-control form-filter" placeholder="Customer ID"/>
                            </td>
                            <td rowspan="1" colspan="1">
                                <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>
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
                            <td rowspan="1" class="actions" colspan="1">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary filter-submit mb-1"><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary filter-cancel mb-1"><i class="fa fa-times"></i> Reset</button>
                                </div>
                            </td>
                        <?php elseif ($default_filter_field == 'in-process'): ?>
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
                            <td class="price" rowspan="1" colspan="1">
                                <input type="number" name="price_min" class="form-control form-filter input-sm mb-2" placeholder="Min Price"/>
                                <input type="number" name="price_max" class="form-control form-filter input-sm" placeholder="Max Price"/>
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
                            {{-- <td class="application" rowspan="1" colspan="1">
                                                <input type="text" name="v_status" class="form-control form-filter input-sm" placeholder="Application"/>
                                            </td> --}}
                            <td class="application" rowspan="1" colspan="1">
                                <input type="text" name="v_application" class="form-control form-filter input-sm" placeholder="Application"/>
                            </td>
                            {{-- <td class="order-as" rowspan="1" colspan="1">
                                                <div class="filter-selectpicker">
                                                    <select class="form-filter selectpicker" name="order_as">
                                                        <option value="">Select</option>
                                                        <option value="Client">Client</option>
                                                        <option value="Admin">Admin</option>
                                                    </select>
                                                </div>
                                            </td> --}}
                            <td class="order-on" rowspan="1" colspan="1">          
                            </td>
                            <td class="order-on" rowspan="1" colspan="1">
                                <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>            
                            </td>

                            <td rowspan="1" class="actions" colspan="1">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary filter-submit mb-1"><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary filter-cancel mb-1"><i class="fa fa-times"></i> Reset</button>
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
                            <td class="price" rowspan="1" colspan="1">
                                <input type="number" name="price_min" class="form-control form-filter input-sm mb-2" placeholder="Min Price"/>
                                <input type="number" name="price_max" class="form-control form-filter input-sm" placeholder="Max Price"/>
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
                            <td class="order-on" rowspan="1" colspan="1">
                                <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>            
                            </td>

                            <td rowspan="1" class="actions" colspan="1">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary filter-submit mb-1"><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary filter-cancel mb-1"><i class="fa fa-times"></i> Reset</button>
                                </div>
                            </td>
                        <?php endif; ?>
                    </tr> 
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
        @if($default_filter_field == 'ready')
    </div>
    <div class="tab-pane fade" id="underline-profile" role="tabpanel" aria-labelledby="underline-profile-tab">
        <div class="table-responsive mb-4">
            <table class="table table-striped table-hover table-bordered " id="monthly_datatable_ajax">
                <thead>
                    <tr role="row" class="total">
                        <th width="50" colspan="11" class="text-center">
                            Total Amount - $<span class="totalMonthlyAmount">0</span>
                            <!-- <div class="margin-bottom-5 alignright">
                                <button class="btn btn-sm blue-madison filter-submit margin-bottom btn-circle"><i class="fa fa-search"></i> Search</button>
                                <button class="btn btn-sm default filter-cancel btn-circle"><i class="fa fa-times"></i> Reset</button>
                            </div> -->
                        </th>
                    </tr>
                    <tr role="row" class="heading">
                        <th class="order-ID" width="50">Order ID</th>
                        <th class="customer-ID" width="50">Customer ID</th>
                        {{-- <th>Company Name</th> --}}
                        <th class="category">Category</th>
                        <th class="price">Price</th>
                        <th class="turnaround">Turnaround</th>
                        <th class="application">Application</th>
                        <th class="order-as">Order As</th>          
                        <th class="order-on">Order On <span class="order_timezone"> (IST) </span></th>          
                        <th style="width: 276px;" class="actions no-sort" width="225"> Actions </th>
                    </tr>
                    <tr role="row" class="filter hide">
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
                        <td class="price" rowspan="1" colspan="1">
                            <input type="number" name="price_min" class="form-control form-filter input-sm mb-2" placeholder="Min Price"/>
                            <input type="number" name="price_max" class="form-control form-filter input-sm" placeholder="Max Price"/>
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
                        <td class="order-on" rowspan="1" colspan="1">
                            <input type="text" name="order_date" class="form-control form-filter input-sm datepicker" placeholder="Order Date"/>            
                        </td>

                        <td rowspan="1" class="actions" colspan="1">
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary filter-submit mb-1"><i class="fa fa-search"></i> Search</button>
                                <button class="btn btn-sm btn-outline-primary filter-cancel mb-1"><i class="fa fa-times"></i> Reset</button>
                            </div>
                        </td>
                    </tr> 
                </thead>
                <tbody>
                </tbody>
            </table>
        </div></div>
    @endif