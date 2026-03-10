<?php

use \App\Http\Controllers\Controller; ?>
<div class="row static-info">
    <div class="col-md-6">
        <table class="table table-striped table-hover table-bordered">
            <thead>
                <tr role="row" class="heading">
                    <th width="30%">Type</th>
                    <th width="70%">Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Order ID</td>
                    <td>{{ $record->v_order_id }}</td>
                </tr>
                <tr>
                    <td>Category</td>
                    <td>{{($record->request_type=='Vectors')? 'Vector Art':$record->request_type}}</td>
                </tr>
                <tr>
                    <td>Turnaround</td>
                    <td>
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
                <tr>
                    <td>Design Type</td>
                    <td>{{ $record->order_detail->e_design_type }}</td>
                </tr>
                @endif
                <tr>
                    <td>Dimensions</td>
                    <td>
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
                        {{$d_dimensions_type}} | {{$d_dimensions_width}} {{$record->order_detail->e_dimensions_type}}
                    </td>
                </tr>
                <tr>
                    <td>Background Color</td>
                    <td>{{ $record->order_detail->e_include_background_color }}</td>
                </tr>
                <tr>
                    <td>Application</td>
                    <td>{{ isset($orderOptions['application'][$record->order_detail->v_application]) ? $orderOptions['application'][$record->order_detail->v_application] : ''}}</td>
                </tr>
                @if(isset($orderOptions['stitch'][$record->order_detail->v_stitch]))
                <tr>
                    <td>Stitch</td>
                    <td><b>{{ isset($orderOptions['stitch'][$record->order_detail->v_stitch]) ? $orderOptions['stitch'][$record->order_detail->v_stitch] : ''}}</b></td>
                </tr>
                @endif
                @if($record->order_detail->stitch_count!='')
                <tr>
                    <td>Stitch Count</td>
                    <td>{{ $record->order_detail->stitch_count}}</td>
                </tr>
                @endif
                @if($record->order_detail->v_fabric!='')
                <tr>
                    <td>Fabric</td>
                    <td>{{isset($orderOptions['fabric'][$record->order_detail->v_fabric]) ? $orderOptions['fabric'][$record->order_detail->v_fabric] : ''}}</td>
                </tr>
                @endif
                @if($record->order_detail->v_thread!='')
                <tr>
                    <td>Thread</td>
                    <td>{{$orderOptions['thread'][$record->order_detail->v_thread]}}</td>
                </tr>
                @endif
                @if(isset($record->order_detail->v_applique))
                <tr>
                    <td>Applique</td>
                    <td>{{ $record->order_detail->v_applique }}</td>
                </tr>
                @endif
                @if($record->order_detail->v_format!='')
                <tr>
                    <td>Format</td>
                    <td>{{ isset($orderOptions['format'][$record->order_detail->v_format]) ? $orderOptions['format'][$record->order_detail->v_format] : ''}}</td>
                </tr>
                @endif
                @if($record->order_detail->v_printing_process!='')
                <tr>
                    <td>Printing Process</td>
                    <td> {{ $record->order_detail->v_printing_process }}</td>
                </tr>
                @endif
                @if($record->order_detail->v_color!='')
                <tr>
                    <td>Color</td>
                    <td>{{ $record->order_detail->v_color == 'Other' ? $record->order_detail->v_other_color : $record->order_detail->v_color }}</td>
                </tr>
                @endif
                @if($record->order_detail->v_no_of_design_colors!='')
                <tr>
                    <td>No. of colors</td>
                    <td>{{ $record->order_detail->v_no_of_design_colors }}</td>
                </tr>
                @endif
                @if($record->is_sewout==1)
                <tr>
                    <td>Sew Out</td>
                    <td>Yes</td>
                </tr>
                @endif
                <?php
                $important_note = explode(',', str_replace("'", '', $record->order_detail->v_important_note));
                if (isset($important_note) && $important_note != ''):
                    ?>
                    <tr>
                        <td>Important Note</td>
                        <td>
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
                    <tr>
                        <td>Comments</td>
                        <td>{{ $record->order_detail->t_comments }}</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>