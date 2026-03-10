@extends('admin.layouts.default')
@section('content')
<link href="{{ SITE_URL }}css/order-descussion.css" rel="stylesheet" />
<script src="{{FRONT_ASSET_URL}}js/plugins/media/fancybox.min.js{{ JS_VERSION }}"></script>
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-shopping-cart"></i>{{($record->request_type=='Vectors')? 'Vector Art':$record->request_type}} Order {{ $record->v_order_id }}
                    <span class="hidden-480"> | {{ date('M d, Y H:i:s A', strtotime($record->created_at)) }}</span>
                    @if($record['is_delete']==1)
                    <span class="label label-danger">Canceled</span>
                    @elseif($record->i_order_status_id == 2)
                    <span class="label label-warning">{{ $record->order_status->v_status }}</span>
                    @elseif($record->i_order_status_id == 3 && $record->v_additional_cost_approved_by == 'Admin' && isset($record->additional_cost_approved_by->id))
                    <span class="label label-success">Additional Cost Approved by {{ $record->additional_cost_approved_by->v_firstname .' '. $record->additional_cost_approved_by->v_lastname}}</span>
                    @else
                    <span class="label label-success">
                        @if(auth()->guard('admin')->user()->e_user_type != 'Admin')
                        @if(auth()->guard('admin')->user()->e_user_type == 'Designer' || auth()->guard('admin')->user()->e_user_type == 'Sampling User' || auth()->guard('admin')->user()->e_user_type == 'Quality Control')
                        {{($designerStatus!='')? $designerStatus : $record->order_status->v_status}}
                        @else
                        {{ $record->i_order_status_id == '6' || $record->i_order_status_id == '7' ? 'Ready' : $record->order_status->v_status }}
                        @endif
                        @else
                        {{ $record->order_status->v_status }}
                        @endif
                    </span>
                    @endif
                    @if($record['is_delete']==0)
                    @if($record['d_reopen_date'] !== null && $record['d_reopen_date'] != '')
                    &nbsp; &nbsp;<span class="label label-danger"> Reopend On
                        {{ date('d-m-Y H:i A', strtotime($record['d_reopen_date']))}}</span> 
                    @endif
                    @endif

                </div>
                <div class="actions">
                    <a href="{{ url()->previous() }}" class="btn default yellow-stripe">
                        <i class="fa fa-angle-left"></i>
                        <span class="hidden-480"> Back </span>
                    </a>
                    @if($record['is_delete'] == 0)
                    <a href="javascript:void(0)" class="copy btn default btn-sm yellow-gold" data-url="{{SITE_URL.'order/'.$id}}"><i class="fa fa-copy"></i> Copy Link</a>
                    @if((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') && ($record->i_order_status_id == '6' || ($record->i_order_status_id == '7' && $record->is_paid_order_reopend == 0)))
                    <a class="edit btn default btn-sm blue-hoki margin-bottom-5 margin-right ml5" id="reopen_order" href="#reopen_order_modal" data-toggle="modal"  data-backdrop="static" data-keyboard="false" data-id="{{$id}}"  title="Reopen Order"><i class="fa fa-repeat"></i> Reopen Order</a>
                    @endif

                    @if((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support' ) && (($record->i_order_status_id != '7' && $record->i_order_status_id != '6' && $record['d_reopen_date'] !== null && $record['d_reopen_date'] != '') || $record->i_order_status_id == '7' && $record->is_paid_order_reopend == 1))
                    <a class="edit btn default btn-sm btn-outline red margin-bottom-5 margin-right ml5" id="cancel_reopen_order" href="javascript: void(0);" data-href="{{ ADMIN_URL . 'order/cancel-reopen-order/' . $id}}" title="Cancel Reopen Order"><i class="fa fa-close"></i> Cancel Reopen Order</a>
                    @endif

                    <!-- @if(auth()->guard('admin')->user()->e_user_type == 'Admin' && $record->i_order_status_id == '2')
                        <a href="{{ ADMIN_URL }}order/additional-cost-approved/{{ $record->v_order_id }}" class="btn green"><i class="fa-lg fa fa-check"></i>&nbsp; Approved Addition Cost</a>
                    @endif -->

                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin' && !in_array($record->i_order_status_id,[6,7]))
                    <a class="edit btn default btn-sm yellow-gold margin-bottom-5 ml5" href="{{ ADMIN_URL . 'order/edit/' . $id}}" title="Edit"><i class="fa fa-edit"></i> Edit Order Detail</a>
                    @endif
                    @endif
                    @if(auth()->guard('admin')->user()->e_user_type == 'Designer' && $record->i_order_status_id == '4')
                    <a href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/change-status-in-process/{{ $record->v_order_id }}" class="btn green open-confirmation-popup"><i class="fa-lg fa fa-check"></i>&nbsp; In Process</a>
                    @endif
                </div>
                <div class="caption">
                    @if($record['cancel_remark'] !== null && $record['cancel_remark'] != '' && $record['is_delete']==1)
                    <span class="ml-5 label label-danger font-bold"> Cancel Remark : {{ $record['cancel_remark'] }}</span>
                    @else
                    @if($record['reopen_remark'] !== null && $record['reopen_remark'] != '')
                    <span class="ml-5 label label-warning font-bold"> Edit request Remark : {{ $record['reopen_remark'] }}</span>
                    @endif

                    @if(in_array(auth()->guard('admin')->user()->e_user_type, ['Designer','Quality Control','Sampling User']) && $record['decline_remark'] !== null && $record['decline_remark'] != '')
                    <span class="ml-5 label label-danger font-bold"> Decline Design Remark : {{ $record['decline_remark'] }}</span>
                    @endif
                    @endif
                </div>
            </div>

            <div class="portlet-body">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-cogs"></i>Order Detail
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="row static-info">
                                    <div class="col-md-6">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr role="row" class="heading">
                                                    <th width="30%">Type</th>
                                                    <th width="70%">Details</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Member ID</td>
                                                    <td><a href="{{ ADMIN_URL.'customer/view/'. $cid }}">{{ $record->customer->v_cust_id }}</a>
                                                        @if($record->new_customer)
                                                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="label label-info">New Customer</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Member Name</td>
                                                    <td>
                                                        <span class="margin-bottom-5">{{ $record->customer->v_firstname .' '.$record->customer->v_lastname }}</span>

                                                        <!--                                                        @if(auth()->guard('admin')->user()->e_user_type != 'Support')
                                                                                                                <div class="margin-top-5 row">
                                                                                                                    @if($record->customer->e_allow_monthly_payment == '1')
                                                                                                                    <div class="col-md-12 value">
                                                                                                                        <span class="label label-success">Allowed Monthly Payment</span>  
                                                                                                                    </div>
                                                                                                                    @elseif($record->is_delete==0 || $record->deleted_at==null)
                                                                                                                    <div class="col-md-12 name">                                       
                                                                                                                        <a class="btn btn-sm blue-madison allow-monthly-payment" href="javascript:void(0);" data-href="{{ ADMIN_URL }}customer/allow-monthly-payment/{{$record->customer->v_cust_id }}" title="Allow Monthly Payment" > Allow Monthly Payment for this Customer</a>                                    
                                                                                                                    </div>
                                                                                                                    @endif
                                                                                                                </div>
                                                                                                                @endif-->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Category</td>
                                                    <td>{{($record->request_type=='Vectors')? 'Vector Art':$record->request_type}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Design Name</td>
                                                    <td>{{ $record->order_detail->v_design_name }}</td>
                                                </tr>
                                                @if($record->order_detail->v_po_number!='')
                                                <tr>
                                                    <td>PO Number</td>
                                                    <td>{{ $record->order_detail->v_po_number }}</td>
                                                </tr>
                                                @endif
<!--                                                <tr>
                                                    <td>Post Billing</td>
                                                    <td></td>
                                                </tr>-->
                                                <tr>
                                                    <td>Price</td>
                                                    <td>
                                                        <?php
                                                        if ($record->d_discount_amount !== null) {
                                                            echo '$' . number_format($record->d_total_price, 2) . ' - $' . number_format($record->d_discount_amount, 2) . ' = $' . number_format($record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0), 2);
                                                        } else {
                                                            echo '$' . number_format($record->d_total_price, 2);
                                                        }
                                                        ?>
                                                    </td>   
                                                </tr>
                                                <tr>
                                                    <td>Order Date</td>
                                                    <td>{{ date(' j F, Y g:i A', strtotime($record->created_at)) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Client Order Files</td>
                                                    <td>

                                                        <?php
                                                        $designs = [];
                                                        if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                                                            $designs = json_decode($record->order_detail->v_design);
                                                            if (json_last_error() !== 0) {
                                                                $designs[] = $record->order_detail->v_design;
                                                            }
                                                        }
                                                        ?>
                                                        @if(isset($designs) && !empty($designs))
                                                        @if(intval($record->v_order_id) > LAST_ORDER)
                                                        @foreach($designs as $index => $design)
                                                        <?php
                                                        $cnt = ($index >= 1) ? $index : '';
                                                        $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                                        $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                                                        ?>
                                                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))   
                                                        <?php
                                                        $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                        $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                                                        ?>
                                                        @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                                        <?php echo (count($designs) >= 1 && $index >= 1) ? '<br/>' : ''; ?>
                                                        <span class='font-black'>Click here to below</span><br/>
                                                        <a href="{{ $generate_url }}"  class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="{{ $generate_url }}" style="width: 70px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                        <span class='mr-2'><a href="{{$download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                                                        @else
                                                        <a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a>
                                                        @endif
                                                        @endif
                                                        @endforeach
                                                        @else
                                                        @foreach($designs as $index => $design)
                                                        @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))   
                                                        <?php
                                                        $generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                                                        $download_url = SITE_URL . 'get-exist-image/' . $design;
                                                        ?>
                                                        @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                                        <?php echo (count($designs) >= 1 && $index >= 1) ? '<br/>' : ''; ?>
                                                        <span class='font-black'>Click here to below</span><br/>
                                                        <a href="{{ $generate_url }}"  class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="{{ $generate_url }}" style="width: 70px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                        <span class='mr-2'><a href="{{$download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                        @else
                                                        <a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a>
                                                        @endif
                                                        @endif
                                                        @endforeach
                                                        @endif
                                                        @endif
                                                    </td>
                                                </tr>
                                                <?php
                                                $designs = [];
                                                if ($record->order_detail->v_suporting_design1 !== null && $record->order_detail->v_suporting_design1 != '') {
                                                    $designs = json_decode($record->order_detail->v_suporting_design1);
                                                    if (json_last_error() !== 0) {
                                                        $designs[] = $record->order_detail->v_suporting_design1;
                                                    }
                                                }
                                                if (isset($designs) && !empty($designs)) {
                                                    ?>
                                                    <tr>
                                                        <td>Additional Files 1</td>
                                                        <td>
                                                            @if(isset($designs) && !empty($designs))
                                                            @foreach($designs as $index => $design)
                                                            @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                                                            <?php
                                                            $generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                                                            $download_url = SITE_URL . 'get-exist-image/' . $design;
                                                            ?>
                                                            @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                                            <span class='font-black'>Click here to below</span><br/>
                                                            <a href="{{ $generate_url }}"  class="fancybox-button" data-rel="fancybox-button" data-fancybox="image""><img class="" src="{{  SITE_URL.CUSTOMER_DESIGNS_PATH.$design }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                            <span class='mr-2'><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                            @else
                                                            <a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a>
                                                            @endif
                                                            @endif
                                                            @endforeach
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                                $designs = [];
                                                if ($record->order_detail->v_suporting_design2 !== null && $record->order_detail->v_suporting_design2 != '') {
                                                    $designs = json_decode($record->order_detail->v_suporting_design2);
                                                    if (json_last_error() !== 0) {
                                                        $designs[] = $record->order_detail->v_suporting_design2;
                                                    }
                                                }
                                                if (isset($designs) && !empty($designs)) {
                                                    ?>
                                                    <tr>
                                                        <td>Additional Files 2</td>
                                                        <td>
                                                            @if(isset($designs) && !empty($designs))
                                                            @foreach($designs as $index => $design)
                                                            @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                                                            <?php
                                                            $generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                                                            $download_url = SITE_URL . 'get-exist-image/' . $design;
                                                            ?>
                                                            @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                                            <span class='font-black'>Click here to below</span><br/>
                                                            <a href="{{ $generate_url }}" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="{{  $generate_url }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                            <span class='mr-2'><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                            @else
                                                            <a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a>
                                                            @endif
                                                            @endif
                                                            @endforeach</td>
                                                        @endif
                                                    </tr>
                                                    <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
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
                                                    <td>Turnaround</td>
                                                    <td><?php
                                                        if ($record->order_detail->v_turnaround == '1') {
                                                            $turnaround = '<span class="label label-sm label-danger" style="font-size: 14px;font-weight: bold;">' . $orderOptions['turnaround'][$record->order_detail->v_turnaround] . '</span>';
                                                        } else if ($record->order_detail->v_turnaround == '2') {
                                                            $turnaround = '<span class="label label-sm label-success" style="font-size: 14px;font-weight: bold;">' . $orderOptions['turnaround'][$record->order_detail->v_turnaround] . '</span>';
                                                        } else {
                                                            $turnaround = '<span class="label label-sm label-warning" style="font-size: 14px;font-weight: bold;">' . $orderOptions['turnaround'][$record->order_detail->v_turnaround] . '</span>';
                                                        }
                                                        ?>

                                                        {!! $turnaround !!}</td>
                                                </tr>
                                                <tr>
                                                    <td>Design Type</td>
                                                    <td>{{ $record->order_detail->e_design_type }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Dimensions</td>
                                                    <td>
                                                        <?php
                                                        if ($record->order_detail->d_dimensions_width != null && $record->order_detail->d_dimensions_height != null) {
                                                            echo $record->order_detail->d_dimensions_width . ' X ' . $record->order_detail->d_dimensions_height . ' ( Width X Height in ' . $record->order_detail->e_dimensions_type . ')';
                                                        } elseif ($record->order_detail->d_dimensions_width != null && $record->order_detail->d_dimensions_height == null) {
                                                            echo $record->order_detail->d_dimensions_width . ' X ' . $record->order_detail->d_dimensions_width . ' ( Width X Height in ' . $record->order_detail->e_dimensions_type . ')';
                                                        } elseif ($record->order_detail->d_dimensions_height != null && $record->order_detail->d_dimensions_width == null) {
                                                            echo $record->order_detail->d_dimensions_height . ' X ' . $record->order_detail->d_dimensions_height . ' ( Width X Height in ' . $record->order_detail->e_dimensions_type . ')';
                                                        }
                                                        ?>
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
                                                <tr>
                                                    <td>Stitch</td>
                                                    <td><b>{{ isset($orderOptions['stitch'][$record->order_detail->v_stitch]) ? $orderOptions['stitch'][$record->order_detail->v_stitch] : ''}}</b></td>
                                                </tr>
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
                                                <tr>
                                                    <td>Applique</td>
                                                    <td>{{ $record->order_detail->v_applique }}</td>
                                                </tr>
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
                                                if (isset($important_note) && $important_note != ''):
                                                    $important_note = explode(',', str_replace("'", '', $record->order_detail->v_important_note));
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
                            </div>
                        </div>
                    </div>
                </div>

                @if($record['is_delete']==0)
                <div class="row">
                    @if(in_array(auth()->guard('admin')->user()->e_user_type, ['Admin','Quality Control']) && (($record->i_order_status_id == 6 || $record->i_order_status_id == 11 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 2)) || $record->i_order_status_id == 8)))
                    <div class="col-md-12 col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-file"></i>Designed Files
                                </div>
                            </div>

                            <div class="portlet-body" style="min-height: 158px;">
                                <div class="row static-info mb-20">
                                    <div class="col-md-2 name pr0">
                                        Sample Image:
                                    </div>
                                    <div class="col-md-10 value pl0">
                                        <?php
                                        $Sample_files = [];
                                        $Sample_file_Names = [];
                                        if (isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') {
                                            $Sample_file_Names = json_decode($record->design_files->v_designer_sample_file_name);
                                            $Sample_files = json_decode($record->design_files->v_designer_sample_file);
                                            if (json_last_error() !== 0) {
                                                $Sample_file_Names[] = $record->design_files->v_designer_sample_file_name;
                                                $Sample_files[] = $record->design_files->v_designer_sample_file;
                                            }
                                        }
                                        ?>
                                        @if(isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file!= '' && !empty($Sample_files))
                                        <?php
                                        if (isset($Sample_files) && !empty($Sample_files)):
                                            if (intval($record->v_order_id) > LAST_ORDER):foreach ($Sample_files as $index => $Sample_file):
                                                    ?>
                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                                    <?php
                                                    $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Sample_file;
                                                    $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$index];
                                                    ?>
                                                    <div style="display: table;">
                                                        @if(in_array(pathinfo($Sample_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                        <a href="{{ $generate_url }}" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="{{ $generate_url }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                        @endif
                                                        <a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index] }}" class='margin-right-10'>{{ $Sample_file_Names[$index] }}</a>
                                                        @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2 ))
                                                        <a class="font-red margin-left-5 margin-bottom-5 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='sample' data-id='{{ $id }}' title="Remove Sample Image"><i class="fa fa-close"></i> Remove</a>
                                                        @endif
                                                    </div>
                                                    @endif
                                                    <?php
                                                endforeach;
                                            else:
                                                foreach ($Sample_files as $index => $Sample_file):
                                                    $Sample_file = str_replace('sample_image_files/', '', $Sample_file);
                                                    ?>
                                                    @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file))
                                                    <?php
                                                    $generate_url = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file;
                                                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$index];
                                                    ?>
                                                    <div style="display: table;">
                                                        @if(in_array(pathinfo($Sample_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                        <a href="{{ $generate_url}}" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="{{$generate_url}}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                        @endif
                                                        <a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index] }}" class='margin-right-10'>{{ $Sample_file_Names[$index] }}</a>
                                                        @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2 ))
                                                        <a class="font-red margin-left-5 margin-bottom-5 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='sample' data-id='{{ $id }}' title="Remove Sample Image"><i class="fa fa-close"></i> Remove</a>
                                                        @endif
                                                    </div>
                                                    @endif
                                                    <?php
                                                endforeach;
                                            endif;
                                        endif;
                                        ?>
                                        @elseif($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 2)))
                                        <form role="form" method="post" class="form-horizontal uploadImageFrm" id="uploadSampleImageFrm" name="uploadImageFrm" onsubmit="return false;" enctype="multipart/form-data">
                                            <input type="hidden" value="{{ $id }}" name="order_id"/>
                                            <input type="hidden" value="sample" name="image_type" id='sample_image_type' />
                                            <input type="hidden" value="{{$record->v_order_id}}" name='v_order_id' id="v_order_id" />
                                            <div class="sample_div">
                                                <div class="row static-info mb-20 sample_body" data-value="1" id="sample_body_1">
                                                    <div class="col-md-11 value pl0 ">
                                                        <button class="btn btn-sm default filter-cancel btn-circle sample_image_file_button" id="sample_image_file_button_1" type="button">Upload File</button>
                                                        <span class="file-name"></span>
                                                        <input type="file" name="sample_image_file[]" id="sample_image_file_1" data-id="{{$record->v_order_id}}" class="required sample_image_file" style="display: none;">
                                                        <button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_files_btn_1">Upload <i class="fa fa-check-square-o"></i></button>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <a class="btn blue-madison btn-circle add_designed_sample_image_div" href="javascript:void(0)" id="add_designed_sample_image_div_1">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        @endif
                                    </div>
                                </div>

                                <div class="row static-info mb-20">
                                    <div class="col-md-2 name pr0">
                                        Digitized File:
                                    </div>
                                    <div class="col-md-10 value pl0">
                                        <?php
                                        $Designer_files = [];
                                        $Designer_file_Names = [];
                                        if (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '') {
                                            $Designer_file_Names = json_decode($record->design_files->v_designer_file_name);
                                            $Designer_files = json_decode($record->design_files->v_designer_file);
                                            if (json_last_error() !== 0) {
                                                $Designer_file_Names[] = $record->design_files->v_designer_file_name;
                                                $Designer_files[] = $record->design_files->v_designer_file;
                                            }
                                        }
                                        ?>
                                        @if(isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '' && !empty($Designer_files))
                                        <?php
                                        if (isset($Designer_files) && !empty($Designer_files)):
                                            if (intval($record->v_order_id) > LAST_ORDER):
                                                foreach ($Designer_files as $index => $Designer_file):
                                                    ?>
                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                    <?php
                                                    $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
                                                    $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index];
                                                    ?>
                                                    <div style="display: table;">
                                                        @if(in_array(pathinfo($Designer_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                        <a href="{{$generate_url}}" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="{{$generate_url }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                        <a href="{{ $download_url}}" download="{{ $Designer_file_Names[$index] }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                        @else
                                                        <a href="{{ $download_url }}" download="{{ $download_url }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                        @endif
                                                        @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                                                        <a class="font-red margin-left-5 margin-bottom-5 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='digitized' data-id='{{ $id }}' title="Remove Digitized File"><i class="fa fa-close"></i> Remove</a>
                                                        @endif
                                                    </div>
                                                    @endif
                                                    <?php
                                                endforeach;
                                            else:
                                                foreach ($Designer_files as $index => $Designer_file):
                                                    $Designer_file = str_replace('designer_files/', '', $Designer_file);
                                                    ?>
                                                    @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file))
                                                    <?php
                                                    $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file;
                                                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index];
                                                    ?>
                                                    <div style="display: table;">
                                                        @if(in_array(pathinfo($Designer_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                        <a href="{{ $generate_url}}" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="{{$generate_url }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                        <a href="{{ $download_url }}" download="{{ $Designer_file_Names[$index] }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                        @else
                                                        <a href="{{ $download_url }}" download="{{ $Designer_file_Names[$index] }}" class='margin-right-10'>{{ $Designer_file_Names[$index]}}</a>
                                                        @endif
                                                        @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                                                        <a class="font-red margin-left-5 margin-bottom-5 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='digitized' data-id='{{ $id }}' title="Remove Digitized File"><i class="fa fa-close"></i> Remove</a>
                                                        @endif
                                                    </div>
                                                    @endif
                                                    <?php
                                                endforeach;
                                            endif;

                                        endif;
                                        ?>
                                        @elseif($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 2)))
                                        <form role="form" method="post" class="form-horizontal uploadImageFrm" id="uploadDesignerImageFrm" name="uploadImageFrm" onsubmit="return false;" enctype="multipart/form-data">
                                            <input type="hidden" value="{{ $id }}" name="order_id" />
                                            <input type="hidden" value="degitized" name="image_type" id='designer_image_type' />
                                            <input type="hidden" value="{{$record->v_order_id}}" name='v_order_id' id="v_order_id" />
                                            <div class="designer_div">
                                                <div class="row static-info mb-20 designer_body" data-value="1" id="designer_body_1">
                                                    <div class="col-md-11 value pl0 ">
                                                        <button class="btn btn-sm default filter-cancel btn-circle designer_file_button" id="designer_file_button_1" type="button">Upload File</button>
                                                        <span class="file-name"></span>

                                                        <input type="file" name="designer_file[]" id="designer_file_1" class="required designer_file" style="display: none;">
                                                        <button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_dfiles_btn_1">Upload <i class="fa fa-check-square-o"></i></button>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <a class="btn blue-madison btn-circle add_designed_designer_image_div" href="javascript:void(0)" id="add_designed_designer_image_div_1">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                                @if($record->is_sewout==1)
                                <div class="row static-info mb-20">
                                    <div class="col-md-2 name pr0">
                                        Sew Out File:
                                    </div>
                                    <div class="col-md-10 value pl0">
                                        <?php
                                        $SewOut_files = [];
                                        $SewOut_file_Names = [];
                                        if (isset($record->design_files->v_sewout_file) && $record->design_files->v_sewout_filename != '') {
                                            $SewOut_file_Names = json_decode($record->design_files->v_sewout_filename);
                                            $SewOut_files = json_decode($record->design_files->v_sewout_file);
                                            if (json_last_error() !== 0) {
                                                $SewOut_file_Names[] = $record->design_files->v_sewout_filename;
                                                $SewOut_files[] = $record->design_files->v_sewout_file;
                                            }
                                        }
                                        ?>
                                        @if(isset($record->design_files->v_sewout_file) && $record->design_files->v_sewout_file != '' && !empty($SewOut_files))
                                        <?php
                                        if (isset($SewOut_files) && !empty($SewOut_files)):
                                            if (intval($record->v_order_id) > LAST_ORDER):
                                                foreach ($SewOut_files as $index => $SewOut_file):
                                                    ?>
                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$SewOut_file))
                                                    <?php
                                                    $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $SewOut_file;
                                                    $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index];
                                                    ?>
                                                    <div style="display: table;">
                                                        @if(in_array(pathinfo($SewOut_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                        <a href="{{$generate_url}}" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="{{$generate_url }}" style="width: 50px; margin-right: 5px;margin-bottom: 5px;" /></a>
                                                        <a href="{{ $download_url}}" download="{{ $SewOut_file_Names[$index] }}" class='margin-right-10'>{{ $SewOut_file_Names[$index]}}</a>
                                                        @else
                                                        <a href="{{ $download_url }}" download="{{ $download_url }}" class='margin-right-10'>{{ $SewOut_file_Names[$index]}}</a>
                                                        @endif
                                                        @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                                                        <a class="font-red margin-left-5 margin-bottom-5 remove_sample" rel="{{$index}}" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/remove-upload-image" data-type='digitized' data-id='{{ $id }}' title="Remove Digitized File"><i class="fa fa-close"></i> Remove</a>
                                                        @endif
                                                    </div>
                                                    @endif
                                                    <?php
                                                endforeach;
                                            endif;
                                        endif;
                                        ?>
                                        @elseif($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && ($record->is_paid_order_reopend == 0 || $record->is_paid_order_reopend == 2)))
                                        <form role="form" method="post" class="form-horizontal uploadImageFrm" id="uploadDesignerImageFrm" name="uploadImageFrm" onsubmit="return false;" enctype="multipart/form-data">
                                            <input type="hidden" value="{{ $id }}" name="order_id" />
                                            <input type="hidden" value="degitized" name="image_type" id='designer_image_type' />
                                            <input type="hidden" value="{{$record->v_order_id}}" name='v_order_id' id="v_order_id" />
                                            <div class="designer_div">
                                                <div class="row static-info mb-20 designer_body" data-value="1" id="designer_body_1">
                                                    <div class="col-md-11 value pl0 ">
                                                        <button class="btn btn-sm default filter-cancel btn-circle designer_file_button" id="designer_file_button_1" type="button">Upload File</button>
                                                        <span class="file-name"></span>

                                                        <input type="file" name="designer_file[]" id="designer_file_1" class="required designer_file" style="display: none;">
                                                        <button type="submit" class="btn btn-sm blue-madison button-next upload_files_btn" id="upload_dfiles_btn_1">Upload <i class="fa fa-check-square-o"></i></button>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <a class="btn blue-madison btn-circle add_designed_designer_image_div" href="javascript:void(0)" id="add_designed_designer_image_div_1">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                @if(auth()->guard('admin')->user()->e_user_type == 'Admin' )
                                @if($record->i_order_status_id == 8 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 2))
                                <?php
                                $disabled = '';
                                if ((isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file == null) || (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file == null)):
                                    $disabled = 'disabled="disabled"';
                                endif;
                                ?>
                                <div class="row static-info mb-20">
                                    <div class="col-md-12 name pr0">
                                        <a class="btn btn-sm blue-madison margin-bottom-5 open-confirmation-popup approve_design" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Approved/{{ $id }}" title="View" {{$disabled}}><i class="fa fa-check"></i> Approve Design </a> &nbsp;

                                        @if($record->e_upfront_payment == '0')
                                        <a class="btn btn-sm blue-madison  margin-bottom-5 open-confirmation-popup approve_allow_wo_payment" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Approved-Without-Payment/{{ $id }}" title="View" {{$disabled}}><i class="fa fa-check" ></i> Approve And Allow Without Payment</a> &nbsp;
                                        @endif

                                        <a class="btn btn-sm btn-outline red margin-bottom-5 decline_design" href="#decline_design_modal" data-toggle="modal" data-backdrop="static" data-keyboard="false" rel="1" href="javascript: void(0);" data-href="{{ ADMIN_URL }}order/design-check/Decline/{{ $id }}" title="View" {{$disabled}}><i class="fa fa-close"></i> Decline Design</a>
                                    </div>
                                </div>
                                @endif
                                @endif

                                @if(in_array($record->i_order_status_id, [6,7]) || (isset($record->past_design_files) && count($record->past_design_files) > 1))
                                <div class="row">
                                    <div class="col-md-12 name pr0">
                                        @if(in_array($record->i_order_status_id, [6,7]))
                                        <p class="label label-success"
                                           style="font-size: 14px; vertical-align: middle; padding: 4px 10px 5px 10px;">Design sent to customer</p> &nbsp;&nbsp;&nbsp;
                                        @endif

                                        @if(isset($record->past_design_files) && count($record->past_design_files) > 1)
                                        <a href="#past_designer_file_modal" data-toggle="modal"
                                           class="btn btn-sm blue-madison">Past Digitized Files</a>
                                        @endif
                                    </div>
                                </div>
                                @endif

                            </div>
                        </div>
                    </div>

                    @endif
                </div>
                @endif
                @if((auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support') && ($record->is_delete==0))
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption"> <i class="fa fa-cogs"></i>Actions </div>
                                @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                @if(in_array($record->i_order_status_id, [1,2,3,4,5]))
                                <div class="actions">
                                    <div class="btn-group">
                                        <a class="edit btn btn-sm red-sunglo open-confirmation-popup" rel="1" href="javascript:void(0);" data-href="{{ ADMIN_URL }}order/upfront-payment/{{ $record->e_upfront_payment == '1' ? 'Remove' : 'Add' }}/{{ $id }}" title="{{ $record->e_upfront_payment == '1' ? 'Remove' : 'Required' }} Upfront Payment " style="margin-bottom: 0;">{{ $record->e_upfront_payment == '1' ? 'Remove' : 'Required' }} Upfront Payment</a>
                                    </div>
                                </div>
                                @endif
                                @endif
                            </div>
                            @if(auth()->guard('admin')->user()->e_user_type != 'Support')
                            <div class="portlet-body">
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="well">
                                            <div class="row static-info">
                                                <div class="col-md-2 name">
                                                    Estimated Price
                                                </div>
                                                <div class="col-md-10 value">
                                                    <div class="estimated-price">
                                                        <span class='estimated-price-value'>${{ number_format($record->d_total_price, 2) }}</span>                                                    
                                                        <span class="btn btn-xs blue-madison margin-left-15 edit-estimated-price-btn" title="Edit Estimated Price">Update <i class="fa fa-edit"></i></span>
                                                    </div>
                                                    <div class="edit-estimated-price row hide">
                                                        <form role="form" method="post" class="form-horizontal" id="estimatedPriceFrm" name="estimatedPriceFrm" onsubmit="return false;">
                                                            <input type="hidden" value="{{ $id }}" name="order_id" />
                                                            <div class='col-md-2'>
                                                                <input type="text" class="form-control form-filter input-sm number required" id="estimated_price" name="estimated_price" value="{{ number_format($record->d_total_price, 2) }}"  old-value="{{ number_format($record->d_total_price, 2) }}" placeholder="Estimated Price">
                                                            </div>
                                                            <div class='col-md-2'>
                                                                <button type="submit" class="btn btn-sm blue-madison button-next" id="estimated_price_submit">Save <i class="fa fa-check-square-o"></i></button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>                              
                                            </div>
                                            <div class="row static-info margin-top-5"style="margin-bottom: 0px;">
                                                <div class="col-md-2 name" style="margin-right: -5px;">
                                                    Status
                                                </div>
                                                <div class="col-md-10 value">
                                                    <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled status" id='accept' name="status" checked="" data-fouc=""></span></div>
                                                            @if($record->i_order_status_id >=5 )
                                                            Assign New Designer
                                                            @else
                                                            Accept Order
                                                            @endif
                                                        </label>
                                                    </div>
                                                    @if($record->i_order_status_id == 1 )
                                                    <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled status" id='send' name="status" data-fouc=""></span></div>
                                                            Convert to Quotation
                                                        </label>
                                                    </div>
                                                    @endif
                                                    <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class="checked"><input type="radio" id='cancel' class="form-check-input-styled status" name="status" data-fouc=""></span></div>
                                                            Cancel Order
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12 col-sm-12 status_accept_order_div">
                                            <form action="{{ ADMIN_URL }}order/accept/{{$id}}" method="post" class="form-horizontal margin-top-25" enctype="multipart/form-data">
                                                @if($record->i_order_status_id >=5 )
                                                <div class="row static-info">
                                                    <div class="col-md-3 name">
                                                        Assigned Designer
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        @if(isset($record->i_designer_id))
                                                        <?php
                                                        echo (isset($designers[$record->i_designer_id])) ? $designers[$record->i_designer_id] : '';
                                                        ?>

                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row static-info">
                                                    <div class="col-md-3 name">
                                                        Assign New Designer
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        @if(isset($record->i_designer_id))
                                                        <input type="hidden" id="a_order_id" value="{{$id}}" />
                                                        <select class="form-control form-filter input-sm" id="order_designer_id" name="order_designer_id" style="width: 200px; margin-bottom: 10px;">
                                                            <option value="">Select</option>
                                                            @if(isset($designers) && !empty($designers))
                                                            @foreach($designers as $key => $val)
                                                            @if($record->i_designer_id != $key)
                                                            <option value="{{ $key }}">{{ $val }}</option>
                                                            @endif
                                                            @endforeach
                                                            @endif
                                                        </select>
                                                        @endif
                                                    </div>
                                                </div>
                                                @else
                                                <div class="row static-info">
                                                    <div class="col-md-3 name">
                                                        Assign Designer
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        <input type="hidden" id="a_order_id" value="{{$id}}" />
                                                        <select class="form-control form-filter input-sm" id="order_designer_id" name="order_designer_id" old-value="{{ $record->i_designer_id }}" style="width: 200px; margin-bottom: 10px;">
                                                            <option value="">Select</option>
                                                            @if(isset($designers) && !empty($designers))
                                                            @foreach($designers as $key => $val)
                                                            <option value="{{ $key }}"{{ $record->i_designer_id == $key ? 'selected=""' : '' }}>{{ $val }}
                                                            </option>
                                                            @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>
                                                @endif
                                                <div class="row static-info">
                                                    <div class="col-md-3 name">
                                                        Description
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        <textarea id="designer_description" name="designer_description" class="form-control required" rows="3" style="margin-bottom: 10px;">{{($record->designer_remark!='')?$record->designer_remark:''}}</textarea>
                                                        <button type="button" class="btn btn-sm blue-madison button-next" id="change_order_designer">Save <i class="fa fa-check-square-o"></i></button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-md-12 col-sm-12 status_quotation_div hide">
                                            <form action="{{ ADMIN_URL }}quotations/send-updation-mail" method="post" class="form-horizontal margin-top-25" enctype="multipart/form-data">
                                                <input type="hidden" value="{{ $id }}" name="order_id" />
                                                <input type="hidden" value="1" name="convert"/>
                                                <div class="quotation_div">
                                                    <div class="row static-info quotation_body" data-value="1" id="quotation_body_1">
                                                        <div class="col-md-3 name">
                                                            Image File
                                                        </div>
                                                        <div class="col-md-7 value quotation_body" data-value="1">
                                                            <button class="btn btn-sm default filter-cancel btn-circle quotation_image_file_button" id="quotation_image_file_button_1" type="button">Upload File</button>
                                                            <span class="file-name"></span>
                                                            <input type="file" name="quotation_image_file[]" class="quotation_image_file" id="quotation_image_file_1" style="display: none;">
                                                        </div>
                                                        <div class="col-md-1">
                                                            <a class="btn blue-madison btn-circle add_quotation_image_div" href="javascript:void(0)" id="add_quotation_image_div_1">
                                                                <i class="fa fa-plus"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row static-info">
                                                    <div class="col-md-3 name">
                                                        Quotation Amount
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        <input type="number" class="form-control form-filter input-sm number required" id="quotation_cost" name="quotation_cost" style="margin-bottom: 5px;" placeholder="Quotation Amount" value='{{ number_format($record->d_total_price, 2) }}'>
                                                    </div>
                                                </div>

                                                <div class="row static-info">
                                                    <div class="col-md-3 name">
                                                        Stitch Count
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        <input type="number" class="form-control form-filter input-sm number required" id="stitch_count" name="stitch_count" style="margin-bottom: 5px;" placeholder="Stitch Count">
                                                    </div>
                                                </div>

                                                <div class="row static-info">
                                                    <div class="col-md-3 name">
                                                        Description
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        <textarea id="quotation_description" name="quotation_description" class="form-control required" rows="3" style="margin-bottom: 10px;"></textarea>
                                                        <button type="submit" class="btn btn-sm blue-madison button-next" id="quotation_cost_submit">Save <i class="fa fa-check-square-o"></i></button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-md-12 col-sm-12 status_cancel_quotation_div hide">
                                            <form action="{{ ADMIN_URL }}order/delete/{{$id}}" method="post" class="form-horizontal margin-top-25">
                                                <div class="row static-info">
                                                    <div class="col-md-3 name">
                                                        Description
                                                    </div>
                                                    <div class="col-md-7 value">
                                                        <textarea id="cancel_remark" name="cancel_remark" class="form-control" rows="3" style="margin-bottom: 10px;" required></textarea>
                                                        <button type="submit" class="btn btn-sm blue-madison button-next">Save <i class="fa fa-check-square-o"></i></button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>                                
                            @endif
                        </div>
                    </div>
                </div>
                @endif
                @if($record->is_delete==0)
                <?php
                $Digitizer_files = [];
                $Digitizer_file_Names = [];
                if (isset($record->design_files->v_designer_digitized_file) && $record->design_files->v_designer_digitized_file != '') {
                    $Digitizer_file_Names = json_decode($record->design_files->v_designer_digitized_filename);
                    $Digitizer_files = json_decode($record->design_files->v_designer_digitized_file);
                    if (json_last_error() !== 0) {
                        $Digitizer_file_Names[] = $record->design_files->v_designer_digitized_filename;
                        $Digitizer_files[] = $record->design_files->v_designer_digitized_file;
                    }
                }
                $Sample_files = [];
                $Sample_file_Names = [];
                if (isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') {
                    $Sample_file_Names = json_decode($record->design_files->v_designer_sample_file_name);
                    $Sample_files = json_decode($record->design_files->v_designer_sample_file);
                    if (json_last_error() !== 0) {
                        $Sample_file_Names[] = $record->design_files->v_designer_sample_file_name;
                        $Sample_files[] = $record->design_files->v_designer_sample_file;
                    }
                }
                $Designer_files = [];
                $Designer_file_Names = [];
                if (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '') {
                    $Designer_file_Names = json_decode($record->design_files->v_designer_file_name);
                    $Designer_files = json_decode($record->design_files->v_designer_file);
                    if (json_last_error() !== 0) {
                        $Designer_file_Names[] = $record->design_files->v_designer_file_name;
                        $Designer_files[] = $record->design_files->v_designer_file;
                    }
                }
                ?>
                @if(auth()->guard('admin')->user()->e_user_type == 'Designer' || 
                ((auth()->guard('admin')->user()->e_user_type == 'Admin' && ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 1))||
                ((auth()->guard('admin')->user()->e_user_type == 'Admin') && !in_array($record->i_order_status_id, [6,7,8]))) ||
                (auth()->guard('admin')->user()->e_user_type == 'Sampling User' && $record->is_sewout==1 && !empty($Digitizer_files)) ||
                (auth()->guard('admin')->user()->e_user_type == 'Quality Control'))

                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-file"></i>Upload Files
                                </div>
                            </div>
                            <div class="portlet-body">                               
                                <?php
                                if (isset($Digitizer_files) && !empty($Digitizer_files)):
                                    ?>
                                    @if(auth()->guard('admin')->user()->e_user_type != 'Designer')
                                    <div class='row'>
                                        <div class='col-md-2'>
                                            <label>Completed By:</label>
                                        </div>
                                        <div class='col-md-8'>
                                            <?php
                                            echo (isset($record->designer)) ? $record->designer->manager_name : '';
                                            ?>
                                        </div>
                                    </div>
                                    @endif
                                    <div class='row'>
                                        <div class='col-md-2'>
                                            <label>Uploaded Digitizer File:</label>
                                        </div>
                                        <div class='col-md-8'>
                                            <?php
                                            if (intval($record->v_order_id) > LAST_ORDER):
                                                foreach ($Digitizer_files as $index => $Digitizer_file):
                                                    ?>
                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Digitizer_file))
                                                    <?php
                                                    $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Digitizer_file;
                                                    $download_url = SITE_URL . 'get-image/' . $Digitizer_file . '/' . $Digitizer_file_Names[$index];
                                                    ?>
                                                    <div style="display: table;" class="mb-2">
                                                        @if(in_array(pathinfo($Digitizer_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                        <a href="{{ $generate_url }}" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="mr-1 mb-1" src="{{ $generate_url }}" style="width: 70px;" /></a>
                                                        @endif
                                                        <span class='mr-2'><a href="{{$download_url }}" download="{{ $Digitizer_file_Names[$index]}}">{{ $Digitizer_file_Names[$index] }}</a></span>
                                                    </div>
                                                    @endif
                                                    <?php
                                                endforeach;
                                            endif;
                                            ?>
                                        </div>
                                    </div>
                                    <div class='row'>
                                        <div class='col-md-2'>
                                            <label>{{(auth()->guard('admin')->user()->e_user_type != 'Designer')?'Designer':''}} Comments:</label>
                                        </div>
                                        <div class='col-md-8'>
                                            <?php
                                            if ($record->order_status_history) {
                                                $Designerstatus = $record->order_status_history->where('user_role', 'Designer');
                                                if (isset($Designerstatus) && !empty($Designerstatus)) {
                                                    foreach ($Designerstatus as $k => $s) {
                                                        echo $s->comments;
                                                    }
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?php
                                endif;
                                ?>
                                @if (((isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '' && isset($Designer_files) && !empty($Designer_files))) && ((isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') && isset($Sample_files) && !empty($Sample_files)) && (auth()->guard('admin')->user()->e_user_type=='Admin' && auth()->guard('admin')->user()->e_user_type=='Support'))
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr role="row" class="heading">
                                                    <th>Uploaded Sample File</th>
                                                    <th>Uploaded Digitized File</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        @if(isset($record->design_files->v_designer_sample_file) && isset($Sample_files) && !empty($Sample_files))
                                                        <?php
                                                        if (isset($Sample_files) && !empty($Sample_files)):
                                                            if (intval($record->v_order_id) > LAST_ORDER):
                                                                foreach ($Sample_files as $index => $Sample_file):
                                                                    ?>
                                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                                                    <?php
                                                                    $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Sample_file;
                                                                    $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$index];
                                                                    ?>
                                                                    <div style="display: table;" class="mb-2">
                                                                        @if(in_array(pathinfo($Sample_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                                        <a href="{{ $generate_url }}"  data-popup="lightbox"><img class="mr-1 mb-1" src="{{ $generate_url }}" style="width: 70px;" /></a>
                                                                        @endif
                                                                        <span class='mr-2'><a href="{{$generate_url }}" download="{{ $Sample_file_Names[$index]}}">{{ $Sample_file_Names[$index] }}</a></span>
                                                                    </div>
                                                                    @endif
                                                                    <?php
                                                                endforeach;
                                                            else:
                                                                foreach ($Sample_files as $index => $Sample_file):
                                                                    $Sample_file = str_replace('sample_image_files/', '', $Sample_file);
                                                                    ?>
                                                                    @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file))
                                                                    <?php
                                                                    $generate_url = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file;
                                                                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$index];
                                                                    ?>
                                                                    <div style="display: table;" class="mb-2">
                                                                        @if(in_array(pathinfo($Sample_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                                        <a href="{{ $generate_url }}" data-popup="lightbox"><img class="mr-1 mb-1" src="{{ $generate_url}}" style="width: 70px;" /></a>
                                                                        @endif
                                                                        <span class='mr-2'><a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index]}}">{{ $Sample_file_Names[$index] }}</a></span>
                                                                    </div>
                                                                    @endif
                                                                    <?php
                                                                endforeach;
                                                            endif;
                                                        endif;
                                                        ?>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(isset($record->design_files->v_designer_sample_file) && isset($Designer_files) && !empty($Designer_files))
                                                        <?php
                                                        if (isset($Designer_files) && !empty($Designer_files)):
                                                            foreach ($Designer_files as $index => $Designer_file):
                                                                ?>
                                                                @if(Storage::disk('local')->exists($Designer_file))
                                                                <div style="display: table;" class="mb-2">
                                                                    @if(in_array(pathinfo($Designer_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                                    <a href="{{ SITE_URL.'view-image/'.$Designer_file }}"  data-popup="lightbox"><img class="mr-1 mb-1" src="{{ SITE_URL.'view-image/'.$Designer_file }}" style="width: 70px;" /></a>
                                                                    @endif
                                                                    <span class='mr-2'><a href="{{ SITE_URL.'view-image/'.$Designer_file }}" download="{{ $Designer_file_Names[$index]}}">{{ $Designer_file_Names[$index] }}</a></span>
                                                                </div>
                                                                @endif
                                                                <?php
                                                            endforeach;
                                                        endif;
                                                        ?>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @endif
                                @if($record->i_order_status_id == 6 || ($record->i_order_status_id == 7 && $record->is_paid_order_reopend == 0) || $record->i_order_status_id == 8)
                                <!--                                <div class="row static-info mb-20">
                                                                    <div class="col-md-2 name pr0">
                                                                        Sample Image:
                                                                    </div>
                                                                    <div class="col-md-5 value pl0">
                                                                        @if(isset($record->design_files->v_designer_sample_file) && isset($Sample_files) && !empty($Sample_files))
                                <?php
                                if (isset($Sample_files) && !empty($Sample_files)):
                                    if (intval($record->v_order_id) > LAST_ORDER):
                                        foreach ($Sample_files as $index => $Sample_file):
                                            ?>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                            <?php
                                            $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Sample_file;
                                            $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$index];
                                            ?>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div style="display: table;" class="mb-2">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            @if(in_array(pathinfo($Sample_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="{{ $generate_url }}"  data-popup="lightbox"><img class="mr-1 mb-1" src="{{ $generate_url }}" style="width: 70px;" /></a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            @endif
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class='mr-2'><a href="{{$generate_url }}" download="{{ $Sample_file_Names[$index]}}">{{ $Sample_file_Names[$index] }}</a></span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        @endif
                                            <?php
                                        endforeach;
                                    else:
                                        foreach ($Sample_files as $index => $Sample_file):
                                            $Sample_file = str_replace('sample_image_files/', '', $Sample_file);
                                            ?>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file))
                                            <?php
                                            $generate_url = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file;
                                            $download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$index];
                                            ?>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div style="display: table;" class="mb-2">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            @if(in_array(pathinfo($Sample_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="{{ $generate_url }}" data-popup="lightbox"><img class="mr-1 mb-1" src="{{ $generate_url}}" style="width: 70px;" /></a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            @endif
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class='mr-2'><a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index]}}">{{ $Sample_file_Names[$index] }}</a></span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        @endif
                                            <?php
                                        endforeach;
                                    endif;
                                endif;
                                ?>
                                                                                        @endif
                                                                    </div>
                                                                </div>
                                
                                                                <div class="row static-info mb-20">
                                                                    <div class="col-md-2 name pr0">
                                                                        Digitized File:
                                                                    </div>
                                                                    <div class="col-md-5 value pl0">
                                                                        @if(isset($record->design_files->v_designer_file) && Storage::disk('local')->exists($record->design_files->v_designer_file))
                                                                        <a href="{{ ADMIN_URL }}order/download/designer-file/{{ $record->design_files->id }}" download="{{  $record->design_files->v_designer_file_name }}">{{ $record->design_files->v_designer_file_name }}</a>
                                                                        @endif
                                                                    </div>
                                                                </div>-->
                                @else
                                @if(auth()->guard('admin')->user()->e_user_type == 'Designer' && (empty($Digitizer_files) || ($record['reopen_remark'] !== null && $record['reopen_remark'] != '' && $record->i_order_status_id == 5)))
                                <?php
                                if ($record->admin_user_time_tracking) {
                                    $Designerstatus = $record->admin_user_time_tracking->where(['admin_user_role' => auth()->guard('admin')->user()->e_user_type, 'admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 1]);
                                    if (isset($Designerstatus) && !empty($Designerstatus)) {
                                        $QCComment = $record->order_status_history->where(['user_role' => 'Quality Control']);
                                        if (isset($QCComment) && !empty($QCComment)) {
                                            foreach ($QCComment as $k => $s) {
                                                ?>
                                                <div class="row static-info">
                                                    <div class="col-md-2 name pr0">
                                                        QC Comment for Rework :
                                                    </div>
                                                    <div class="col-md-5 value pl0">
                                                        <?php echo $s->comments; ?>
                                                    </div>
                                                </div>
                                                <?php
//                                        }
                                            }
                                        }
                                    }
                                }
                                ?>
                                <form role="form" method="post" class="form-horizontal" id="uploadDigitizerFilesFrm" name="" onsubmit="return false;" enctype="multipart/form-data">
                                    <input type="hidden" value="{{ $id }}" name="order_id" />
                                    <input type="hidden" value="{{$record->v_order_id}}" id="v_order_id" />
                                    <div class="row static-info">
                                        <div class="col-md-2 name pr0">
                                            QC :
                                        </div>
                                        <div class="col-md-5 value pl0">
                                            <select class="form-control form-filter input-sm" id="qc_id" name="qc_id" old-value="{{ $record->qc_id }}" style="width: 150px;">
                                                <option value="">Select</option>
                                                @if(isset($QC) && !empty($QC))
                                                @foreach($QC as $key => $val)
                                                <option value="{{ $key }}" {{($record->qc_id==$key)?"selected='selected'":''}}>{{ $val }}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="designer_div">
                                        <div class="row static-info mb-20 designer_body" data-value="1" id="designer_body_1">
                                            <div class="col-md-2 name pr0">
                                                Digitizer File:
                                            </div>
                                            <div class="col-md-9 value pl0 ">
                                                <button class="btn btn-sm default filter-cancel btn-circle designer_file_button" id="designer_file_button_1" type="button">Upload File</button>
                                                <span class="file-name"></span>

                                                <input type="file" name="designer_file[]" id="designer_file_1" class="required designer_file" style="display: none;">
                                            </div>
                                            <div class="col-md-1">
                                                <a class="btn blue-madison btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_1">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row static-info">
                                        <div class="col-md-2 name pr0">
                                            Remark :
                                        </div>
                                        <div class="col-md-5 value pl0">
                                            <textarea name="designer_remark" type="text" placeholder="Remark" class="form-control required" value="{{ old('designer_remark') }}"></textarea>
                                        </div>
                                    </div>
                                    <div class="row static-info mt30">
                                        <div class="col-md-2 name pr0">
                                            &nbsp;
                                        </div>
                                        <div class="col-md-5 value pl0">
                                            <button type="submit" class="btn btn-sm blue-madison button-next" id="uplaod_designer_files_button">Upload <i class="fa fa-check-square-o"></i></button>
                                        </div>
                                    </div>
                                </form>
                                @elseif(auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Quality Control' || auth()->guard('admin')->user()->e_user_type == 'Sampling User')
                                <form role="form" method="post" class="form-horizontal" id="uploadDesignerFilesFrm" name="additionalCostFrm" onsubmit="return false;" enctype="multipart/form-data">
                                    <input type="hidden" value="{{ $id }}" name="order_id" />
                                    <input type="hidden" value="{{$record->v_order_id}}" id="v_order_id" />
                                    @if((auth()->guard('admin')->user()->e_user_type == 'Admin') || (auth()->guard('admin')->user()->e_user_type == 'Quality Control' && $record->is_sewout== 0) || (auth()->guard('admin')->user()->e_user_type == 'Sampling User' && $record->is_sewout==1 && empty($Sample_files)))
                                    <div class="sample_div">
                                        <div class="row static-info mb-20 sample_body" data-value="1" id="sample_body_1">
                                            <div class="col-md-2 name pr0">
                                                Sample Image:
                                            </div>
                                            <div class="col-md-9 value pl0 ">
                                                <button class="btn btn-sm default filter-cancel btn-circle sample_image_file_button" id="sample_image_file_button_1" type="button">Upload File</button>
                                                <span class="file-name"></span>
                                                <input type="file" name="sample_image_file[]" id="sample_image_file_1" class="required sample_image_file" style="display: none;">
                                            </div>
                                            <div class="col-md-1">
                                                <a class="btn blue-madison btn-circle add_sample_image_div" href="javascript:void(0)" id="add_sample_image_div_1">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    @if(auth()->guard('admin')->user()->e_user_type == 'Quality Control' && $record->i_order_status_id == 13)
                                    <div class='row'>
                                        <div class='col-md-2'>
                                            <label>Sampling Status:</label>
                                        </div>
                                        <div class='col-md-8'>
                                            {{$record->order_status->v_status}}
                                        </div>
                                    </div>
                                    @else
                                    @if(isset($record->design_files->v_designer_sample_file) && isset($Sample_files) && !empty($Sample_files))
                                    <div class='row'>
                                        <div class='col-md-2'>
                                            <label>Uploaded Sample File:</label>
                                        </div>
                                        <div class='col-md-8'>
                                            <?php
                                            if (isset($Sample_files) && !empty($Sample_files)):
                                                if (intval($record->v_order_id) > LAST_ORDER):
                                                    foreach ($Sample_files as $index => $Sample_file):
                                                        ?>
                                                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                                        <?php
                                                        $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Sample_file;
                                                        $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[$index];
                                                        ?>
                                                        <div style="display: table;" class="mb-2">
                                                            @if(in_array(pathinfo($Sample_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                            <a href="{{ $generate_url }}" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="mr-1 mb-1" src="{{ $generate_url }}" style="width: 70px;" /></a>
                                                            @endif
                                                            <span class='mr-2'><a href="{{$download_url }}" download="{{ $Sample_file_Names[$index]}}">{{ $Sample_file_Names[$index] }}</a></span>
                                                        </div>
                                                        @endif
                                                        <?php
                                                    endforeach;
                                                else:
                                                    foreach ($Sample_files as $index => $Sample_file):
                                                        $Sample_file = str_replace('sample_image_files/', '', $Sample_file);
                                                        ?>
                                                        @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file))
                                                        <?php
                                                        $generate_url = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file;
                                                        $download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$index];
                                                        ?>
                                                        <div style="display: table;" class="mb-2">
                                                            @if(in_array(pathinfo($Sample_file,PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png']))
                                                            <a href="{{ $generate_url }}"  data-popup="lightbox"><img class="mr-1 mb-1" src="{{ $generate_url}}" style="width: 70px;" /></a>
                                                            @endif
                                                            <span class='mr-2'><a href="{{ $download_url}}" download="{{ $Sample_file_Names[$index]}}">{{ $Sample_file_Names[$index] }}</a></span>
                                                        </div>
                                                        @endif
                                                        <?php
                                                    endforeach;
                                                endif;
                                            endif;
                                            ?>
                                        </div>
                                    </div>
                                    @endif
                                    <div class='row'>
                                        <div class='col-md-2'>
                                            <label>{{(auth()->guard('admin')->user()->e_user_type != 'Sampling User')?'Sampling':''}} Comments:</label>
                                        </div>
                                        <div class='col-md-8'>
                                            <?php
                                            if ($record->order_status_history) {
                                                $Samplingstatus = $record->order_status_history->where('user_role', 'Sampling User');
                                                if (isset($Samplingstatus) && !empty($Samplingstatus)) {
                                                    foreach ($Samplingstatus as $k => $s) {
                                                        echo $s->comments;
                                                    }
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    @endif
                                    @endif
                                    @if(auth()->guard('admin')->user()->e_user_type == 'Quality Control' || auth()->guard('admin')->user()->e_user_type == 'Admin')
                                    <div class="designer_div">
                                        <div class="row static-info mb-20 designer_body" data-value="1" id="designer_body_1">
                                            <div class="col-md-2 name pr0">
                                                Digitized File:
                                            </div>
                                            <div class="col-md-9 value pl0">
                                                <button class="btn btn-sm default filter-cancel btn-circle designer_file_button" id="designer_file_button_1" type="button">Upload File</button>
                                                <span class="file-name"></span>

                                                <input type="file" name="designer_file[]" id="designer_file_1" class="required designer_file" style="display: none;">
                                            </div>
                                            <div class="col-md-1">
                                                <a class="btn blue-madison btn-circle add_designer_image_div" href="javascript:void(0)" id="add_designer_image_div_1">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    @if(auth()->guard('admin')->user()->e_user_type == 'Quality Control' && $record->is_sewout==1)
                                    <div class="sewout_div">
                                        <div class="row static-info mb-20">
                                            <div class="col-md-2 name pr0">
                                                Sew Out File:
                                            </div>
                                            <div class="col-md-9 value pl0">
                                                <button class="btn btn-sm default filter-cancel btn-circle " id="sewout_image_file_button" type="button">Upload File</button>
                                                <span class="file-name"></span>

                                                <input type="file" name="sewout_image_file[]" id="sewout_image_file" class="required sewout_image_file" style="display: none;">
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @endif
                                    @if((auth()->guard('admin')->user()->e_user_type == 'Sampling User' && empty($Sample_files)) || (auth()->guard('admin')->user()->e_user_type == 'Quality Control' && empty($Designer_files)) || auth()->guard('admin')->user()->e_user_type == 'Admin')
                                    <div class="row static-info">
                                        <div class="col-md-2 name pr0">
                                            Order Status :
                                        </div>
                                        <div class="col-md-5 value pl0">
                                            <select class="form-control form-filter input-sm" id="i_order_status" name="i_order_status" old-value="{{ $record->i_order_status_id }}" style="width: 150px;">
                                                <!-- <option value="5" {{ $record->i_order_status_id == '5' ? 'selected=""' : '' }}>In-Process</option> -->
                                                @if(auth()->guard('admin')->user()->e_user_type == 'Sampling User')
                                                <option value="10" >Send to QC</option>
                                                <option value="14" >Sample Query</option>
                                                @elseif(auth()->guard('admin')->user()->e_user_type == 'Quality Control')
                                                <option value="8">Send to Admin</option>
                                                <option value="6">Approve Order and Send File to Customer</option>
                                                <option value="5">Back to Employee</option>
                                                @if($record->i_order_status_id == '14')
                                                <option value="51">Back to Employee and Sampling</option>
                                                @endif
                                                @elseif(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                                <option value="8">Ready for Review</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    @if(auth()->guard('admin')->user()->e_user_type != 'Admin')
                                    <div class="row static-info">
                                        <div class="col-md-2 name pr0">
                                            Remark :
                                        </div>
                                        <div class="col-md-5 value pl0">
                                            <textarea name="remark" type="text" placeholder="Remark" class="form-control required" value="{{ old('remark') }}"></textarea>
                                        </div>
                                    </div>
                                    @endif
                                    @if(auth()->guard('admin')->user()->e_user_type == 'Quality Control' || auth()->guard('admin')->user()->e_user_type == 'Admin')
                                    <div class="row">
                                        <div class="col-md-2">
                                            Assign New Designer
                                        </div>
                                        <div class="col-md-10">
                                            @if(isset($record->i_designer_id))
                                            <input type="hidden" id="a_order_id" value="{{$id}}" />
                                            <select class="form-control form-filter input-sm" id="order_designer_id" name="order_designer_id" old-value="{{ $record->i_designer_id }}" style="width: 200px; margin-bottom: 10px;">
                                                <option value="">Select</option>
                                                @if(isset($designers) && !empty($designers))
                                                @foreach($designers as $key => $val)
                                                @if($record->i_designer_id != $key)
                                                <option value="{{ $key }}">{{ $val }}</option>
                                                @endif
                                                @endforeach
                                                @endif
                                            </select>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                    <div class="row static-info mt30">
                                        <div class="col-md-2 name pr0">
                                            &nbsp;
                                        </div>
                                        <div class="col-md-5 value pl0">
                                            <button type="submit" class="btn btn-sm blue-madison button-next" id="uplaod_designer_files_button">Upload <i class="fa fa-check-square-o"></i></button>
                                        </div>
                                    </div>
                                    @endif
                                </form>
                                @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @endif               
                <div class="row">
                    @if(in_array(auth()->guard('admin')->user()->e_user_type, ['Admin', 'Designer','Support','Sampling User','Quality Control']))
                    <div class="col-md-12 col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-file"></i>Order Discussion
                                </div>
                            </div>
                            <div class="portlet-body" style="min-height: 158px; padding: 0;">
                                @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                @include('admin.orders.order_discussion', ['from' => 'Admin'])
                                @elseif(auth()->guard('admin')->user()->e_user_type == 'Support')
                                @include('admin.orders.order_discussion', ['from' => 'Support'])
                                @endif
                            </div>
                        </div>
                    </div>

                    @endif
                </div>
                <?php
                $payment_transaction = $record->payment_transaction;
                //->where('v_transaction_status', 'Approved');
                $totalTransaction = count($payment_transaction);
                ?>

                @if($totalTransaction > 0 && $record->is_delete==0)
                <div class="row">
                    <div class="col-md-12  col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption"> <i class="fa fa-money"></i>Payment Details</div>
                            </div>

                            <div class="portlet-body">
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">

                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Payment Date</th>
                                                    <th>Total Amount</th>
                                                    <th>Payment ID</th>
                                                    <th>Payment Method</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (isset($payment_transaction) && !empty($payment_transaction))
                                                @foreach($payment_transaction as $index => $val)
                                                <tr>
                                                    <td width='22%'>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $val->created_at)->format('m-d-Y H:i') }}</td>
                                                    <td>{{ '$'.number_format($val->v_transaction_amount, 2) }}</td>
                                                    <td>{{ $val->v_payment_id }}</td>
                                                    <td>{{ $val->e_payment_method }}</td>
                                                    <td>{{ $val->v_transaction_status == 'Approved' ? 'Success' : 'Failed' }}</td>
                                                </tr>
                                                @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                <div class="row">
                    @if( in_array(auth()->guard('admin')->user()->e_user_type, ['Admin','Designer','Support']))
                    <div class="col-md-12 col-sm-12">
                        <div class="portlet blue-hoki box">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-file"></i>Order Logs
                                </div>
                            </div>
                            <div class="portlet-body" style="padding: 0;">
                                <div style="padding: 20px; min-height: 70px; max-height: 300px; overflow:auto">
                                    @if(count($record->order_logs) > 0)
                                    <ul class="feeds">

                                        @foreach($record->order_logs as $v)
                                        <li>
                                            <div class="col1">
                                                <div class="cont">
                                                    <div class="cont-col1">
                                                        <div class="label label-success">
                                                            <i class="fa fa-bell-o"></i>
                                                        </div>
                                                    </div>
                                                    <div class="cont-col2">
                                                        <div class="desc">
                                                            {!! $v->v_message !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col2">
                                                <div class="date">
                                                    {{ \Carbon\Carbon::parse($v->created_at)->format('g:i A j F, Y')}}
                                                </div>
                                            </div>
                                        </li>
                                        @endforeach
                                    </ul>
                                    @else
                                    <div style="text-align: center;">No logs found.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($record->past_design_files) && count($record->past_design_files) > 1)
<div class="modal" id="past_designer_file_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Past Digitized Files</h4>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-hover table-bordered dataTable no-footer">
                    <thead>
                        <tr>
                            <th>Digitized File</th>
                            <th>Sample Image</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($record->past_design_files as $index => $val)
                        @if($index != 0)
                        <tr>
                            <td>
                                <?php
                                $html = '';
                                $Designer_files = [];
                                $Designer_file_Names = [];
                                if (isset($val->v_designer_file) && $val->v_designer_file != '') {
                                    $Designer_file_Names = json_decode($val->v_designer_file_name);
                                    $Designer_files = json_decode($val->v_designer_file);
                                    if (json_last_error() !== 0) {
                                        $Designer_file_Names[] = $val->v_designer_file_name;
                                        $Designer_files[] = $val->v_designer_file;
                                    }
                                }
                                ?>
                                @if(isset($Designer_files) && !empty($Designer_files))
                                @foreach($Designer_files as $i => $Designer_file)
                                @if(Storage::disk('local')->exists($Designer_file))
                                <?php
                                $html .= '<a href="' . ADMIN_URL . "order/download/" . $Designer_file . '" download="' . $Designer_file_Names[$i] . '">' . $Designer_file_Names[$i] . '</a><br/>';
                                ?>
                                @endif
                                @endforeach
                                <?php echo $html; ?>
                                @endif
                            </td>
                            <td>
                                <?php
                                $html = '';
                                $Sample_files = [];
                                $Sample_file_Names = [];
                                if (isset($val->v_designer_sample_file) && $val->v_designer_sample_file != '') {
                                    $Sample_file_Names = json_decode($val->v_designer_sample_file_name);
                                    $Sample_files = json_decode($val->v_designer_sample_file);
                                    if (json_last_error() !== 0) {
                                        $Sample_file_Names[] = $val->v_designer_sample_file_name;
                                        $Sample_files[] = $val->v_designer_sample_file;
                                    }
                                }
                                ?>
                                @if(isset($Sample_files) && !empty($Sample_files))
                                @foreach($Sample_files as $i => $Sample_file)
                                @if(Storage::disk('local')->exists($Sample_file))
                                <?php
                                $html .= '<a href="' . ADMIN_URL . "order/download/" . $Sample_file . '" download="' . $Sample_file_Names[$i] . '">' . $Sample_file_Names[$i] . '</a><br/>';
                                ?>
                                @endif
                                @endforeach
                                <?php echo $html; ?>
                                @endif
                            </td>
                            <td>{{ $val->e_approved == '1' ? 'Approved' : 'Not Approved' }}</td>
                            <td>{{ date('m/d/Y H:i A', strtotime($val->created_at)) }}</td>
                        </tr>
                        @endif
                        @endforeach

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif

<div class="modal" id="send_email_to_customer_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Send Email to Customer</h4>
            </div>
            <form role="form" method="post" id="frmSendEmailToCustomer" name="frmSendEmailToCustomer" onsubmit="return false;
                  ">
                <input type="hidden" class="form-control input-icon required" name="v_email"  id="v_email" value=" {{$record->customer->v_email}}"/>
                <div class="modal-body">  

                    <div class="form-group">
                        <label>Subject <span class="redLabel"> * </span></label>
                        <div class="input-group" style="width: 100%;
                             ">
                            <input type="text" class="form-control input-icon required" name="v_subject" placeholder="Subject" id="v_subject" value="Your design is ready"/>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email Content <span class="redLabel"> * </span></label>
                        <div class="input-group" style="width: 100%;
                             ">
                            <textarea id="t_email_content" name="t_email_content" class="form-control ckeditor input-icon required" placeholder="Email Content">
                                            <p>Hello {{ $record->customer->v_firstname }},<br></p>
                                            
                                            <p>Your design is ready as per request, please make a pay using your login credentials and receive you design.<br></p>
                                            
                                            <p><br></p>
                                            
                                            <p>Thanks, <br>{{ SITE_NAME }}</p>
                                            
                            </textarea>  
                        </div>
                    </div>


                    <span id="t_email_content_error" class="help-block help-block-error hide">Please enter email content.</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn blue-madison" id="send_email_to_customer">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal" id="decline_design_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Decline Design</h4>
            </div>
            <form role="form" method="post" id="frmDeclineDesignRemark" name="frmDeclineDesignRemark" onsubmit="return false;">
                <div class="modal-body">  
                    <div class="form-group">
                        <input type="hidden" class="form-control input-icon" id="d_order_id" value="{{$id}}"/>
                        <label>Remark </label>
                        <div class="input-group" style="width: 100%;">
                            <input type="text" class="form-control input-icon required" name="decline_design_remark" placeholder="Enter Remark" id="decline_design_remark" value=""/>
                        </div>
                    </div>
                    <span id="t_remark_content_error" class="help-block help-block-error hide">Please enter remark content.</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn blue-madison" id="send_decline_design_remark">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal" id="reopen_order_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                <h4 class="modal-title">Reopen Order</h4>
            </div>
            <form role="form" method="post" id="frmReopenOrderRemark" name="frmReopenOrderRemark" onsubmit="return false;
                  ">
                <div class="modal-body">  
                    <input type="hidden" class="form-control input-icon" name="order_id"  id="order_id" value="{{$id}}"/>
                    <div class="form-group">
                        <label>Remark <?php
                            if (isset(auth()->guard('admin')->user()->e_user_type) & auth()->guard('admin')->user()->e_user_type != 'Admin') {
                                echo '<span class="redLabel"> * </span>';
                            }
                            ?></label>
                        <div class="input-group" style="width: 100%;
                             ">
                            <input type="text" class="form-control input-icon <?php echo (isset(auth()->guard('admin')->user()->e_user_type) & auth()->guard('admin')->user()->e_user_type == 'Admin') ? '' : 'required'
                            ?>" name="reopen_remark" placeholder="Enter reopen remark" id="reopen_remark" value=""/>
                        </div>
                    </div>

                    <span id="t_remark_content_error" class="help-block help-block-error hide">Please enter remark content.</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn blue-madison" id="send_reopen_order_remark">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var attachmentFiles = [];
    $(document).ready(function() {
    @if (Session::has('success-message'))
            toastr.success('{{ Session::get("success-message") }}', 'Success!');
    @endif

            OrderDetailPage.init();
    $('.order-discussion #chat').animate({
    scrollTop: $('.order-discussion #chat').prop("scrollHeight")
    }, 500);
    $('#msg_send_btn').click(function(e) {
    e.preventDefault();
    var message_text = $('#message_text').val();
    $('#msg_send_btn').attr('disabled', 'disabled');
    if ((message_text != '' && $.trim(message_text) !== '') || attachmentFiles.length > 0) {
    var postData = new FormData();
    for (var i = 0, len = attachmentFiles.length; i < len; i++) {
    postData.append("attachments[]", attachmentFiles[i].file);
    }
    postData.append("message_text", message_text);
    postData.append("order_id", '{{ $id }}');
    postData.append("page_type", 'Order');
    $.ajax({
    url: '{{ ADMIN_URL }}order/send-comment',
            data: postData,
            processData: false,
            contentType: false,
            type: "POST",
            success: function(data) {
            if (data == 'FALSE') {
            toastr.error('Something went wrong. Try again.', 'Error!');
            } else {
            attachmentFiles = [];
            $('#image_attachment_input').val('');
            $('#image_upload_preview').html('');
            if ($('#order-comment-' + data.id).length == 0) {
            var attachmentHtml = '';
            if (data.attachments !== '' && data.attachments.length > 0) {             attachmentHtml += '<div class="attachments margin-top-5">';
            $.each(data.attachments, function(index, val) {
            var result = val.split('/');
            if (val != '' && result.length > 1) {
            var fileName = result[result.length - 1];
            var result1 = fileName.split('.');
            if (result1.length > 1) {
            var fileExt = result1[result1.length - 1].toLowerCase(); if (fileExt == 'jpg' || fileExt == 'jpeg' || fileExt == 'png' || fileExt == 'gif') {             attachmentHtml += '<a href="' + val + '" class="fancybox-button" data-rel="fancybox-button" data-fancybox="image"><img class="" src="' + val + '" style="width: 50px;margin-right: 5px;" /></a>';
            } else {             attachmentHtml += '<a href="' + val + '" download="' + data.attach_name[index] + '" >' + data.attach_name[index] + '</a>';
            }
            }
            }
            }); attachmentHtml += '</div>';
            }
            var cmt = (data.v_comments !== null && data.v_comments != '' ? '<div class="message">' + nl2br(data.v_comments) + '</div>' : '');
            var html = '<li class="me" id="order-comment-' + data.id + '"> \
                                                <div class="entete"> \
                                                    <h2 class="no-margin">You</h2> \
                                                    <h3 class="no-margin">' + data.created_at + '</h3> \
                                                </div>\
                                                ' + cmt + ' \
                                                ' + attachmentHtml + ' \
            </li>';
            $('.order-discussion #chat').append(html);
            $('.order-discussion #chat').animate({
            scrollTop: $('.order-discussion #chat').prop("scrollHeight")
            }, 500);
            }

            $('#message_text').val('');
            $('#msg_send_btn').removeAttr('disabled');
            }
            },
            error: function(data) {
            // alert("ERROR - " + data.responseText);
            }
    });
    } else {
    $('#message_text').focus();
    }

    });
    //    $('#reopen_order').click(function () {
    //    var url = $(this).attr('data-href');
    //    bootbox.confirm('Are you sure you want to reopen this order? ', function (confirmed) {
    //    if (confirmed) {
    //    window.location.href = url
    //    }
    //    });
    //    });
    $('.allow-monthly-payment').click(function() {
    var url = $(this).attr('data-href');
    bootbox.confirm('Are you sure you want to allow monthly payment for this customer? ', function(confirmed) {
    if (confirmed) {     window.location.href = url
    }
    });
    });
    $('#cancel_reopen_order').click(function() {
    var url = $(this).attr('data-href');
    bootbox.confirm('Are you sure you want to cancel reopen order? ', function(confirmed) {
    if (confirmed) {     window.location.href = url
    }
    });
    });
    $('.open-confirmation-popup').click(function() {
    var url = $(this).attr('data-href');
    bootbox.confirm('Are you sure you want to do this? ', function(confirmed) {
    if (confirmed) {     window.location.href = url
    }
    });
    });
    if ($("#t_email_content").length > 0) {
    var e = CKEDITOR.replace('t_email_content', {
    toolbar: [{
    name: 'basicstyles',
            items: ['Bold', 'Italic']
    },
    {
    name: 'paragraph',
            groups: ['list', 'indent', 'blocks', 'align', 'bidi'],
            items: ['-', 'Outdent', 'Indent', '-']
    },
    ]
    });
    CKEDITOR.instances['t_email_content'].on('change', function() {
    CKEDITOR.instances['t_email_content'].updateElement();
    if ($($("#t_email_content").val()).text() !== '') {
    $('#send_email_to_customer_modal').find('#t_email_content_error').addClass('hide');
    } else {
    $('#send_email_to_customer_modal').find('#t_email_content_error').removeClass('hide');
    }
    });
    }

    $('#frmSendEmailToCustomer').submit(function() {
    CKEDITOR.instances.t_email_content.updateElement();
    $('#t_email_content').val(CKEDITOR.instances['t_email_content'].getData());
    var emailContent = $('#t_email_content').val();
    if (form_valid('#frmSendEmailToCustomer')) {
    $('#send_email_to_customer_modal').find('button').attr('disabled', 'disabled');
    $('#send_email_to_customer').text('Sending...');
    var postData = $("#frmSendEmailToCustomer").serialize();
    $.post(ADMIN_URL + 'email-send-to-customer', postData, function(data) {
    $('#send_email_to_customer_modal').find('button').removeAttr('disabled');
    $('#send_email_to_customer').text('Send');
    if ($.trim(data) == 'TRUE') {
    $('#send_email_to_customer_modal').modal('toggle');
    toastr.success('The email successfully sent to customer.', 'Success!');
    } else {
    toastr.error('Something went wrong. Try again.', 'Error!');
    }
    });
    }

    });
    $('#frmReopenOrderRemark').submit(function() {
    var remark = $('#reopen_remark').val();
    var order_id = $('#reopen_order').data('id');
    if (form_valid('#frmReopenOrderRemark')) {
    $('#reopen_order_modal').find('button').attr('disabled', 'disabled');
    $('#send_reopen_order_remark').text('Sending...');
    var postData = $("#frmReopenOrderRemark").serialize();
    $.post(ADMIN_URL + 'order/reopen-order', postData, function(data) {
    $('#reopen_order_modal').find('button').removeAttr('disabled');
    $('#send_reopen_order_remark').text('Send');
    if ($.trim(data) == 'TRUE') {
    $('#reopen_order_modal').modal('toggle');
    toastr.success('Order successfully reopened.', 'Success!');
    setTimeout(function(){window.location.reload(); }, 200);
    } else if ($.trim(data) == 'UNATHORIZED'){
    toastr.error('You are not authorized to access this page.', 'Error!');
    } else {
    toastr.error('Your request cannot be processed at this time. Please try again later.', 'Error!');
    }
    });
    }

    });
    $(document).on('click', '.remove_sample', function(){
    var image_no = $(this).attr('rel');
    var url = $(this).data('href');
    var order_id = $(this).data('id');
    console.log(order_id);
    var image_type = $(this).data('type');
    bootbox.confirm('Are you sure you want to do this? ', function(confirmed) {
    if (confirmed) {
    $.post(url, {'order_id':order_id, 'image_type':image_type, 'image_no':image_no}, function(data) {
    if (data == 'FALSE') {
    toastr.error('Something went wrong. Try again.', 'Error!');
    } else {
    window.location.reload();
    }
    });
    return false;
    }
    });
    });
    var total_sample = $(document).find('.sample_body').length;
    var total_desginer = $(document).find('.designer_div').length;
    if (total_sample > 0 || total_desginer > 0){
    $('.approve_design').attr('disabled', 'disabled');
    $('.approve_allow_wo_payment').attr('disabled', 'disabled');
    $('.decline_design').attr('disabled', 'disabled');
    }
    $(document).on('submit', '.uploadImageFrm', function (event) {
    event.preventDefault();
    var ajaxData = new FormData();
    var form_id = $(this).attr('id');
    var order_id = $('#order_id').val();
    var v_order_id = $('#v_order_id').val();
    ajaxData.append('order_id', order_id);
    ajaxData.append('v_order_id', v_order_id);
    if (form_valid('#' + form_id)) {
    var btn_id = $('.upload_files_btn').attr('id');
    $('#' + btn_id).attr('disabled', 'disabled');
    if (form_id == 'uploadSampleImageFrm'){
    var image_type = $('#sample_image_type').val();
    ajaxData.append('image_type', image_type);
    $.each($("input[name^='sample_image_file[]']"), function(j, obj) {
    $.each(obj.files, function(i, file){
    ajaxData.append('file[' + j + ']', file)
    })
    });
    } else if (form_id == 'uploadDesignerImageFrm'){
    var image_type = $('#designer_image_type').val();
    ajaxData.append('image_type', image_type);
    $.each($("input[name^='designer_file[]']"), function(j, obj) {
    $.each(obj.files, function(i, file){
    ajaxData.append('file[' + j + ']', file)
    })
    });
    }
    $.ajax({
    type: "POST",
            //            enctype: 'multipart/form-data',             url: ADMIN_URL + 'order/upload-new-files',
            data: ajaxData,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            success: function (data) {
            if (data == 'TRUE') {
            toastr.success('Files successfully uploaded.', 'Success!');
            $('.approve_design').removeAttr('disabled');
            $('.approve_allow_wo_payment').removeAttr('disabled');
            $('.decline_design').removeAttr('disabled');
            setTimeout(function () {
            window.location.reload();
            }, 1000);
            } else {
            toastr.error('Something went wrong. Try again.', 'Error!');
            }
            $('#upload_files_btn').removeAttr('disabled');
            },
            error: function (e) {
            $('#upload_files_btn').removeAttr('disabled');
            toastr.error('Something went wrong. Try again.', 'Error!');
            }
    });
    }
    return false
    });
    $('#frmDeclineDesignRemark').submit(function() {
    var order_id = $('#d_order_id').val();
    if (form_valid('#frmDeclineDesignRemark')) {
    $('#decline_design_modal').find('button').attr('disabled', 'disabled');
    $('#send_decline_design_remark').text('Sending...');
    var postData = $("#frmDeclineDesignRemark").serialize();
    $.post(ADMIN_URL + 'order/design-check/Decline/' + order_id, postData, function(data) {
    $('#decline_design_modal').find('button').removeAttr('disabled');
    $('#send_decline_design_remark').text('Send');
    if ($.trim(data) == 'TRUE') {
    $('#decline_design_modal').modal('toggle');
    toastr.success('Design successfully declined.', 'Success!');
    setTimeout(function(){window.location.reload(); }, 200);
    } else if ($.trim(data) == 'UNATHORIZED'){
    toastr.error('You are not authorized to access this page.', 'Error!');
    } else {
    toastr.error('Your request cannot be processed at this time. Please try again later.', 'Error!');
    }
    });
    }
    });
    $('.edit-estimated-price-btn').on('click', function(){
    $(document).find('.estimated-price').addClass('hide');
    $(document).find('.edit-estimated-price').removeClass('hide');
    });
    $('#estimatedPriceFrm').on('submit', function(){
    if (form_valid('#estimatedPriceFrm')) {
    var estimated_price = $('#estimatedPriceFrm #estimated_price').val();
    var old_estimated_price = $('#estimatedPriceFrm #estimated_price').attr('old-value'); if (estimated_price != old_estimated_price) {
    var postData = $("#estimatedPriceFrm").serialize();
    $('#estimated_price_submit').attr('disabled', 'disabled');
    $.post(ADMIN_URL + 'order/update-estimated-price', postData, function (data) {
    if (data == 'TRUE') {
    $(document).find('.estimated-price-value').text('$' + estimated_price);
    $(document).find('.estimated-price').removeClass('hide');
    $(document).find('.edit-estimated-price').addClass('hide');
    $('#estimated_price_submit').removeAttr('disabled');
    toastr.success('Estimated price successfully saved.', 'Success!');
    setTimeout(function () {
    //    window.location.href = window.location.href;
    }, 1000);
    } else {
    toastr.error('Something went wrong. Try again.', 'Error!');
    }
    $('#estimated_price_submit').removeAttr('disabled');
    }).fail(function (response) {
    $('#estimated_price_submit').removeAttr('disabled');
    toastr.error('Something went wrong. Try again.', 'Error!');
    });
    } else {
    //    toastr.error('Please change Estimated price before click on the submit button.', 'Error!');
    $(document).find('.estimated-price').removeClass('hide');
    $(document).find('.edit-estimated-price').addClass('hide');
    }
    }

    return false
    });
    $(document).on('click', '.quotation_image_file_button', function () {
    var div_id = $(this).parents('.quotation_body').attr('data-value');
    $('#quotation_image_file_' + div_id).trigger('click');
    });
    $(document).on('change', '.quotation_image_file', function() {
    var div_id = $(this).parents('.quotation_body').attr('data-value');
    var file = this.files[0];
    if (1 /* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
    $(this).closest('div').find('.help-block-error').remove();
    $(this).closest('div').find('.file-name').text(file.name);
    } else {
    $(this).closest('div').find('.file-name').text('');
    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg)', 'Error!');
    return false;
    }
    });
    $(document).on('click', '.add_quotation_image_div', function(){
    var div_id = $(this).parents('.quotation_body').attr('data-value');
    if (div_id < 5){
    var num = parseInt(div_id) + 1;
    var html = '<div class="row static-info quotation_body" data-value="' + num + '" id="quotation_body_' + num + '">' +
            '<div class="col-md-3 name"></div>' +
            '<div class="col-md-7 value quotation_body_' + num + '">' + '<button class="btn btn-sm default filter-cancel btn-circle quotation_image_file_button" id="quotation_image_file_button_' + num + '" type="button" style="margin-right: 4px;">Upload File</button>' +
            '<span class="file-name"></span>' +
            '<input type="file" name="quotation_image_file[]" class="quotation_image_file" id="quotation_image_file_' + num + '" style="display: none;">' +
            '</div>' +
            '<div class="col-md-1">' +
            '<a class="btn blue-madison btn-circle add_quotation_image_div" href="javascript:void(0)" id="add_quotation_image_div_' + num + '">' +
            '<i class="fa fa-plus"></i>' +
            ' </a>' +
            '</div>' +
            '</div>';
    $(this).parents('.quotation_div').append(html);
    $('#add_quotation_image_div_' + div_id).remove();
    }
    });
    });
</script>

@stop
