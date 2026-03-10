

    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header header-elements-inline">
                <h6 class="card-title">{{$record->v_order_id}}</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                    </svg>
                </button>
            </div>

            <ul class="order-process d-flex flex-wrap align-content-center">
                <li class="order-placed @if(in_array($record->i_order_status_id, [1, 2, 3, 4, 5, 6, 7, 8, 10, 11, 13, 14])) active @endif">
                    <span class="order-logs"><i class="icon"></i> Order placed</span>
                </li>
                <li class="order-in-process @if(in_array($record->i_order_status_id, [2, 3, 4, 5, 6, 8, 7 ,10, 11, 13, 14])) active @endif">
                    <span class="order-logs"><i class="icon"></i> Order in process</span>
                </li>
                <li class="ready @if(in_array($record->i_order_status_id, [6, 7])) active @endif">
                    <span class="order-logs"><i class="icon"></i> Ready</span>
                </li>
                <li class="completed @if(in_array($record->i_order_status_id, [7])) active @endif">
                    <span class="order-logs"><i class="icon"></i> Completed</span>
                </li>
            </ul>

            <div class="card-body">
                <div class="order-detail">
                    <div class="order-header">
                        <?php
                        if($record->order_detail->d_dimensions_height != '') {
                            $d_dimensions_type = "Height";
                            $d_dimensions_width = $record->order_detail->d_dimensions_height;
                        } else {
                            $d_dimensions_type = "Width";
                            $d_dimensions_width = $record->order_detail->d_dimensions_width;
                        }
?>
                        <p>{{($record->request_type=='Embroidery')?'Digitizing':'Vector Art'}} {{$record->order_detail->v_design_name}}</p>
                        <p>{{$record->order_detail->e_design_type}}</p>
                        <p>{{$d_dimensions_type}} | {{$d_dimensions_width}} {{$record->order_detail->e_dimensions_type}}</p>
                        <p>{{$record->order_detail->order_application->name}}</p>
                        <p>{{$record->order_detail->order_turnaround->text}}</p>
                    </div>
                    <div class="order-content-tbl">
                        <h6>Specifications</h6>
                        <table>
                            @if($record->order_detail->order_stitch)
                            <tr>
                                <td>Stich file type</td>
                                <td> {{$record->order_detail->order_stitch->text}} </td>
                            </tr>
                            @endif
                            @if($record->order_detail->v_color) 
                            <tr>
                                <td>Color</td>
                                @if($record->order_detail->v_other_color)
                                <td>{{$record->order_detail->v_other_color}}</td>
                                @else
                                <td>{{$record->order_detail->v_color}}</td>
                                @endif
                            </tr>
                            @endif
                            @if($record->order_detail->e_include_background_color) 
                            <tr>
                                <td>Include background color</td>
                                <td>{{$record->order_detail->e_include_background_color}}</td>
                            </tr>
                            @endif
                            @if($record->order_detail->v_no_of_design_colors) 
                            <tr>
                                <td>Number of colors</td>
                                <td>{{$record->order_detail->v_no_of_design_colors}}</td>
                            </tr>
                            @endif
                            @if($record->order_detail->order_thread) 
                            <tr>
                                <td>Thread</td>
                                <td>{{$record->order_detail->order_thread->text}}</td>
                            </tr>
                            @endif
                            @if($record->order_detail->order_fabric) 
                            <tr>
                                <td>Fabric</td>
                                <td>{{$record->order_detail->order_fabric->text}}</td>
                            </tr>
                            @endif
                            @if($record->order_detail->v_applique) 
                            <tr>
                                <td>Applique</td>
                                <td>
                                    @if($record->order_detail->v_applique == 'Laser-cut' || $record->order_detail->v_applique == 'Hand-cut')
                                        {{ "Yes | ".$record->order_detail->v_applique }}
                                    @else 
                                        {{ "No" }}
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @if($record->order_detail->order_format) 
                            <tr>
                                <td>Format</td>
                                <td>{{$record->order_detail->order_format->text}}</td>
                            </tr>
                            @endif
                            @if($record->order_detail->v_printing_process) 
                            <tr>
                                <td>Printing process</td>
                                <td>{{$record->order_detail->v_printing_process}}</td>
                            </tr>
                            @endif
                            @if($record->order_detail->v_important_note) 
                            <tr class="important-notes">
                                <td>Important notes</td>
                                <td>
                                    @foreach($important_notes as $important_note)
                                        <p class="mb-0">- {{$important_note->text}}</p>
                                     @endforeach   
                                </td>
                            </tr>
                            @endif
                            @if($record->order_detail->t_comments) 
                            <tr class="comments">
                                <td>Comments</td>
                                <td>{{$record->order_detail->t_comments}} </td>
                            </tr>
                            @endif
                        </table> 
                    </div>
                </div>
            </div>
        </div>
    </div>
