<?php

use \App\Http\Controllers\Controller; 
$odd_even_class = 0;
?>
<div class="row static-info">
    <div class="col-lg-6">
        <div class="table-responsive mb-4">
            <table style="border:0;border-collapse: collapse;">
                <thead>
                    <tr role="row" class="heading">
                        <th width="30%" style="padding: .65rem;border: 1px solid #ebedf2 !important;">Order Id</th>
                        <th width="70%" style="padding: .65rem;border: 1px solid #ebedf2 !important;">Date</th>
                        <th width="70%" style="padding: .65rem;border: 1px solid #ebedf2 !important;">Name</th>
                        <th width="70%" style="padding: .65rem;border: 1px solid #ebedf2 !important;">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($record as $key => $value)
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $value['v_order_id'] }}</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $value['created_date'] }}</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $value['v_design_name'] }}</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $value['d_total_price'] }}</td>
                    </tr>
                    @endforeach
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td colspan="4" style="text-align: center;padding: .65rem;border: 1px solid #ebedf2 !important;">TOTAL: {{$totalOrderPayment}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- <div class="col-lg-6">
        <div class="table-responsive mb-4">
            <table style="border: 0 none #ccc;border-bottom: 2px solid #ccc;border-radius: 0;" border="1px solid #F00">
                <thead>
                    <tr role="row" class="heading align-middle">
                        <th class="align-middle" width="30%">Type</th>
                        <th class="align-middle" width="70%">
                            <span class="d-table w-100 copy-tbl">
                                <span class="d-table-cell align-middle">Details</span>
                            </span>
                        </th>
                    </tr>
                </thead>

                <tbody>
                    
                </tbody>
            </table>
        </div>
    </div> --}}
</div>