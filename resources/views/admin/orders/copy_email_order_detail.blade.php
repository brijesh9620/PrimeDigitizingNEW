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
                        <th width="30%" style="padding: .65rem;border: 1px solid #ebedf2 !important;">Type</th>
                        <th width="70%" style="padding: .65rem;border: 1px solid #ebedf2 !important;">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr  style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Order ID</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $record->v_order_id }}</td>
                    </tr>
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Turnaround</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">
                            <?php
                            if ($record->order_detail->v_turnaround == '1') {
                                $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$record->order_detail->v_turnaround]), 0, 1)) . '</span>';
                            } else if ($record->order_detail->v_turnaround == '2') {
                                $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$record->order_detail->v_turnaround]), 0, 2)) . '</span>';
                            } else {
                                $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$record->order_detail->v_turnaround]), 0, 2)) . '</span>';
                            }
                            ?>

                            {!! $turnaround !!}
                        </td>
                    </tr>
                    @if(isset($record->order_detail->e_design_type))
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Design Type</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $record->order_detail->e_design_type }}</td>
                    </tr>
                    @endif
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Dimensions</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">
                            <?php
                            $d_dimensions_type = "";
                            $d_dimensions_width = "";
                            if ($record->order_detail->d_dimensions_height != '') {
                                $d_dimensions_type = "Height";
                                $d_dimensions_width = $record->order_detail->d_dimensions_height;
                            } else {
                                $d_dimensions_type = "Width";
                                $d_dimensions_width = $record->order_detail->d_dimensions_width;
                            }
                            ?>
                            {{$d_dimensions_width}} {{$record->order_detail->e_dimensions_type}} | {{$d_dimensions_type}}
                        </td>
                    </tr>
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Background Color</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $record->order_detail->e_include_background_color }}</td>
                    </tr>
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Application</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ isset($orderOptions['application'][$record->order_detail->v_application]) ? $orderOptions['application'][$record->order_detail->v_application] : ''}}</td>
                    </tr>
                    @if(isset($orderOptions['stitch'][$record->order_detail->v_stitch]))
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Stitch</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;"><b>{{ isset($orderOptions['stitch'][$record->order_detail->v_stitch]) ? $orderOptions['stitch'][$record->order_detail->v_stitch] : ''}}</b></td>
                    </tr>
                    @endif
                    @if($record->order_detail->stitch_count!='')
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Stitch Count</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $record->order_detail->stitch_count}}</td>
                    </tr>
                    @endif
                    @if($record->order_detail->v_fabric!='')
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Fabric</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{isset($orderOptions['fabric'][$record->order_detail->v_fabric]) ? $orderOptions['fabric'][$record->order_detail->v_fabric] : ''}}</td>
                    </tr>
                    @endif
                    @if($record->order_detail->v_thread!='')
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Thread</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{$orderOptions['thread'][$record->order_detail->v_thread]}}</td>
                    </tr>
                    @endif
                    @if(isset($record->order_detail->v_applique))
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Applique</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $record->order_detail->v_applique }}</td>
                    </tr>
                    @endif
                    @if($record->order_detail->v_format!='')
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Format</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;"><b>{{ isset($orderOptions['format'][$record->order_detail->v_format]) ? $orderOptions['format'][$record->order_detail->v_format] : ''}}</b></td>
                    </tr>
                    @endif
                    @if($record->order_detail->v_printing_process!='')
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Printing Process</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;"> {{ $record->order_detail->v_printing_process }}</td>
                    </tr>
                    @endif
                    @if($record->order_detail->v_color!='')
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Color</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $record->order_detail->v_color == 'Other' ? $record->order_detail->v_other_color : $record->order_detail->v_color }}</td>
                    </tr>
                    @endif
                    @if($record->order_detail->v_no_of_design_colors!='')
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">No. of colors</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $record->order_detail->v_no_of_design_colors }}</td>
                    </tr>
                    @endif
                    @if($record->is_sewout==1)
                    <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Sew Out</td>
                        <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Yes</td>
                    </tr>
                    @endif
                    <?php
                    $important_note = explode(',', str_replace("'", '', $record->order_detail->v_important_note));
                    if (isset($important_note) && $important_note != ''):
                        ?>
                        <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                            <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Important Note</td>
                            <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">
                                @if(isset($important_note) && !empty($important_note))
                                @foreach($important_note as $index => $value)
                                @if(isset($orderOptions['importantNote'][$value]))- {!! $orderOptions['importantNote'][$value].(($index + 1) == count($important_note) ? '' : '<br>') !!}
                                @endif
                                @endforeach
                                @endif
                            </td>
                        </tr>
                        <?php
                    endif;
                    if ($record->order_detail->t_comments != ''):
                        ?>
                        <tr style="{{++$odd_even_class % 2 === 0 ? "background: #EAF1FF !important;" : ""}}">
                            <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">Comments</td>
                            <td style="padding: .65rem;border: 1px solid #ebedf2 !important;">{{ $record->order_detail->t_comments }}</td>
                        </tr>
<?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    {{-- <div class="col-lg-6">
        <div class="table-responsive mb-4">
                <table style="border: 0 none #ccc;border-bottom: 2px solid #ccc;border-radius: 0;" border="1px solid #F0                    0">
                        <thead>
                            <tr role="row" class="heading align-m                                    iddle">
                                <th class="align-middle" width="30%">Ty                                    pe</th>
                                <th class="align-middl                                        e" width="70%">
                                            <span class="d                                                    -table w-100 copy-tbl">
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