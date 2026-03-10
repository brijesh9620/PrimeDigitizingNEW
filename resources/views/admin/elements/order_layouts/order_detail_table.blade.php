<?php

use \App\Http\Controllers\Controller;
use Hashids\Hashids;

$hashids = new Hashids();
?>
@if($record['e_request_type'] == 'Place Order')
@if($record->v_order_id <= LAST_OLD_ORDER)
<div class="widget-content widget-content-area vertical-pill mb-3 order-comment">
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="caption">
                <div class="label bagde-primary-danger">
                    <h4 class="comment-heading">Do not make any changes.</h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@if($record['cancel_remark'] !== null && $record['cancel_remark'] != '' && $record['is_delete']==1)
<div class="widget-content widget-content-area vertical-pill mb-3 order-comment">
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="caption">
                <div class="label bagde-primary-danger">
                    <h4 class="comment-heading">Cancel Remark</h4>
                    <p>{{ $record['cancel_remark'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@else
@if($record['hold_details'] !== null && $record['hold_details'] != '' && $record['is_on_hold']==1)
<div class="widget-content widget-content-area vertical-pill mb-3 order-comment">
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="caption">
                <div class="label bagde-primary-danger">
                    <h4 class="comment-heading">Hold Remark</h4>
                    <p>{{ $record['hold_details'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@else
@if($record['reopen_remark'] !== null && $record['reopen_remark'] != '')
<div class="widget-content widget-content-area vertical-pill mb-3 order-comment">
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="caption">
                <div class="label bagde-primary-danger">
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                    {{-- @foreach($orderReopenLog as $index => $reopen_record) --}}
                    <div class="row">
                        <div class="col-sm-6 col-6"><h4 class="comment-heading">Edit {{ $orderReopenLog <= 0 ? '': $orderReopenLog }}</h4></div>
                        <div class="col-sm-6 col-6"><span class="float-right">{{ date('d-m-Y H:i A', strtotime($record['d_reopen_date']))}}</span></div>
                    </div>
                    <p class='reopen-remark-p'>{{ $record['reopen_remark'] }}</p>
                    {{-- @endforeach --}}
                    @else
                    <div class="row">
                        <div class="col-sm-6 col-6"><h4 class="comment-heading">Edit Remark</h4></div>
                        <div class="col-sm-6 col-6"><span class="float-right">{{ date('d-m-Y H:i A', strtotime($record['d_reopen_date']))}}</span></div>
                    </div>
                    <p class='reopen-remark-p'>{{ $record['reopen_remark'] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@elseif(auth()->guard('admin')->user()->e_user_type == 'Designer')
@if($record['decline_remark'] !== null && $record['decline_remark'] != '')
<div class="widget-content widget-content-area vertical-pill mb-3 order-comment">
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="caption">
                <div class="label bagde-primary-danger">
                    <h4 class="comment-heading">Decline Design Remark</h4>
                    <p>{{ $record['decline_remark'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@else
@if( auth()->guard('admin')->user()->e_user_type == 'Designer' && isset($record['designer_remark']) && $record['designer_remark'] != '')
<div class="widget-content widget-content-area vertical-pill mb-3 order-comment">
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="caption">
                <div class="label bagde-primary-danger">
                    <h4 class="comment-heading">Comment</h4>
                    <p>{{ $record['designer_remark'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endif

@elseif(auth()->guard('admin')->user()->e_user_type == 'Quality Control' || auth()->guard('admin')->user()->e_user_type == 'Sampling User')
@if((auth()->guard('admin')->user()->e_user_type == 'Quality Control' || auth()->guard('admin')->user()->e_user_type == 'Sampling User') && isset($designerOrderComment->comments) && $designerOrderComment->comments != '')
<div class="widget-content widget-content-area vertical-pill mb-3 order-comment">
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="caption">
                <div class="label bagde-primary-danger">
                    <h4 class="comment-heading">Designer Comment</h4>
                    <p><?php
                        if ($record->order_status_history) {
                            $Designerstatus = $record->order_status_history->where('user_role', 'Designer');
                            if (isset($Designerstatus) && !empty($Designerstatus)) {
                                if (isset($designerOrderComment->comments) && $designerOrderComment->comments != '') {
                                    echo $designerOrderComment->comments;
                                }
                                /* foreach ($Designerstatus as $k => $s) {
                                  echo $s->comments;
                                  } */
                            }
                        }
                        ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@elseif($record['i_order_status_id'] != '' && $record['i_order_status_id'] == 8 && $record['request_type'] == "Embroidery")
@if (false && isset($QcOrderComment->comments) && $QcOrderComment->comments != '')
<div class="widget-content widget-content-area vertical-pill mb-3 order-comment">
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="caption">
                <div class="label bagde-primary-danger">
                    <h4 class="comment-heading">QC Comment</h4>
                    <p><?php
                        if ($record->order_status_history) {
                            $QCComment = $record->order_status_history->where('user_role', 'Quality Control');
                            if (isset($QCComment) && !empty($QCComment)) {
                                if (isset($QcOrderComment->comments) && $QcOrderComment->comments != '') {
                                    echo $QcOrderComment->comments;
                                }
                                /* foreach ($QCComment as $k => $s) {
                                  echo $s->comments;
                                  } */
                            }
                        }
                        ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@elseif($record['reopen_remark'] !== null && $record['reopen_remark'] != '')
<div class="widget-content widget-content-area vertical-pill mb-3 order-comment">
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="caption">
                <div class="label bagde-primary-danger">
                    <!-- <h4 class="comment-heading">Reopened On</h4>
                    <p>{{ date('d-m-Y H:i A', strtotime($record['d_reopen_date']))}}</p> -->
                    <div class="row">
                        <div class="col-sm-6 col-6"><h4 class="comment-heading">Edit Remark</h4></div>
                        <div class="col-sm-6 col-6"><span class="float-right">{{ date('d-m-Y H:i A', strtotime($record['d_reopen_date']))}}</span></div>
                    </div>
                    <p>{{ $record['reopen_remark'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endif
@endif
@endif
<div class="row static-info">
    <div class="col-lg-6">
        <div class="table-responsive mb-4">
            <table class="table table-striped table-bordered table-hover table-order-detail">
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
                        </td>
                    </tr>
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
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
                    @endif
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
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                    <tr>
                        <td>Price</td>
                        <td>
                            <?php
                            if ($record->d_discount_amount !== null) {
                                echo '$' . number_format($record->d_total_price, 2) . ' - $' . number_format($record->d_discount_amount, 2) . ' = $' . number_format($record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0), 2);
                            } else {
                                echo '$' . number_format($record->d_total_price, 2);
                                ?> 
                                <a class="add_promocode {{$record->i_order_status_id == '7' ? 'hide' : ''}}" data-href="{{ADMIN_URL.'promocode/remove/'.$id}}" data-id="{{$id}}" href="javascript:;">Add promocode</a>
                                <?php
                            }
                            ?>
                        </td>   
                    </tr>
                    @if($record->is_sewout == 1)
                    <tr>
                        <td>Sewout Price</td>
                        <td>
                            <?php
                            $label = '';
                            if ($record->sewout_price > 0) {
                                $label = '<span class="badge outline-badge-primary">' . $sewout_paid_label . '</span>';
                            }
                            echo '$' . number_format($record->sewout_price, 2) . ' ' . $label;
                            ?>
                        </td>   
                    </tr>
                    @endif
                    @endif
                    @if(auth()->guard('admin')->user()->e_user_type == 'Admin' && $record->v_promocode_name)
                    <tr>
                        <td>Promocode</td>
                        <td>
                            {{$record->v_promocode_name}} (${{$record->d_discount_amount}}) <a class="remove_promocode {{$record->i_order_status_id == '7' ? 'hide' : ''}}" data-href="{{ADMIN_URL.'promocode/remove/'.$id}}" data-id="{{$id}}" href="javascript:;"><i class="fa fa-close"></i></a>
                        </td>   
                    </tr>
                    @endif
                    {{-- @if(auth()->guard('admin')->user()->e_user_type == 'Admin' && $record->i_promocode_sampling_id != null)
                    <tr>
                    <td>Sampling promocode</td>
                    <td>
                    (${{$promocode_sampling->i_discount}}) <a class="remove_promocode hide_content" data-href="promocode/remove/{{$id}}/Sampling" data-id="{{$id}}" href="javascript:;">Remove</a>
                        </td>   
                    </tr>
                    @endif --}}
                            <tr>
                        <td>Order Date</td>
                        <td>
                            @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                            {{ date(' j F, Y g:i A', strtotime(Controller::getTime($record->created_at, $record->order_detail->timezone))). ' ('.$record->order_detail->timezone_string. ')'}} <br>
                            @endif
                            {{ date(' j F, Y g:i A', strtotime(Controller::getTime($record->created_at, '-330'))). ' (IST)'}}
                        </td>
                    </tr>
                    <tr>
                        <td>Order Files</td>
                        <td>
                            <?php
                            $designs = [];
                            $convert_designs = [];
                            $resize_designs = [];
                            if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                                $designs = json_decode($record->order_detail->v_design);
                                $convert_designs = json_decode($record->order_detail->v_design_converted_file);
                                if ($record->order_detail->v_resize_design_file !== null && $record->order_detail->v_resize_design_file != '') {
                                    $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                                }
                                if (json_last_error() !== 0) {
                                    $designs[] = $record->order_detail->v_design;
                                    $convert_designs[] = $record->order_detail->v_design_converted_file;
                                    if ($record->order_detail->v_resize_design_file !== null && $record->order_detail->v_resize_design_file != '') {
                                        $resize_designs[] = $record->order_detail->v_resize_design_file;
                                    }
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
                            $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                if (empty($resize_designs)) {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                } else {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs[$index], 'resize');
                                }
                            } else {
                                if ($record->order_detail->v_design_converted_file != '') {
                                    $file_ext = strtolower(pathinfo($convert_designs[$index], PATHINFO_EXTENSION));
                                    if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs[$index]);
                                    } else {
                                        $generate_url = DEFAULT_IMAGE;
                                    }
                                } else {
                                    $file_ext = strtolower(pathinfo($convert_designs[$index], PATHINFO_EXTENSION));
                                    $generate_url = DEFAULT_IMAGE;
                                }
                            }
                            $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
//                            $download_attr = 'href=' . $download_url . ' download=' . $filename;
                            $download_attr = ' download=' . $filename;
                            if (isset($alreadyDownloaded) && $alreadyDownloaded > 0 && !empty($alreadyDownloadedOrder)) {
                                $download_attr = ' class=alreadyDownloadedDesign data-id=' . $hashids->encode($record->id) . ' data-download=' . $filename . ' data-old=' . $alreadyDownloadedOrder->v_order_id . ' data-new=' . $record->v_order_id;
                            }
                            ?>

                            @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                            <div class="d-flex align-items-center mb-2">

                                <a href="{{ $generate_url }}"  class="fancybox-img-link" data-rel="fancybox-button-order-files" data-fancybox="image"><img class="" src="{{ $generate_url }}" width="50" height="50" /></a>
                                <span class='mr-2'><a href="{{ $download_url }}" {{ $download_attr }}>{{ $filename }}</a></span>

                            </div>
                            @else
                            <a href="{{ $download_url }}" {{ $download_attr }}>{{ $filename }}</a><br>
                            @endif
                            @endif
                            @endforeach
                            @else
                            @foreach($designs as $index => $design)
                            @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))   
                            <?php
                            //$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
                            $download_url = SITE_URL . 'get-exist-image/' . $design;
                            ?>
                            @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                            <?php echo (count($designs) >= 1 && $index >= 1) ? '<br/>' : ''; ?>
                            @if($record->v_order_id > LAST_OLD_ORDER)
                            <a href="{{ $generate_url }}"  class="fancybox-img-link" data-rel="fancybox-button-order-files" data-fancybox="image"><img class="" src="{{ $generate_url }}" width="50" height="50" /></a>
                            @endif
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
                    @if(isset($orderReopenFiles) && !empty($orderReopenFiles))
                    @foreach($orderReopenFiles as $key=>$orderReopenFile)
                    @if($record->e_request_type == 'Place Order')
                    <tr>
                        <td>Edit Request <?php echo ($key + 1) ?> Files</td>
                        <td>
                            <?php
                            $designs = [];
                            $reopen_convert = [];
                            $reopen_resize = [];
                            $filename = '';
                            if ($orderReopenFile->reopen_v_design !== null && $orderReopenFile->reopen_v_design != '') {
                                $designs = json_decode($orderReopenFile->reopen_v_design);
                                $reopen_convert = json_decode($orderReopenFile->reopen_converted_design);
                                if ($orderReopenFile->reopen_resize_design !== null && $orderReopenFile->reopen_resize_design != '') {
                                    $reopen_resize = json_decode($orderReopenFile->reopen_resize_design);
                                }
                                if (json_last_error() !== 0) {
                                    $designs[] = $orderReopenFile->reopen_v_design;
                                    $reopen_convert[] = $orderReopenFile->reopen_converted_design;
                                    if ($orderReopenFile->reopen_resize_design !== null && $orderReopenFile->reopen_resize_design != '') {
                                        $reopen_resize[] = $orderReopenFile->reopen_resize_design;
                                    }
                                }
                            }
                            ?>
                            @if(isset($designs) && !empty($designs))
                            @if(intval($record->v_order_id) > LAST_ORDER)
                            @foreach($designs as $index => $reopen_design)
                            <?php
                            $cnt = ($index >= 1) ? '_' . $index : '';
                            $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                            $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . ' Edit_' . ($key + 1) . ' ' . $cnt . '.' . $file_ext;
                            //$file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                            ?>
                            @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$reopen_design))   
                            <?php
                            $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                                if (empty($reopen_resize)) {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_design);
                                } else {
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_resize[$index], 'resize');
                                }
                            } else {
                                if ($orderReopenFile->reopen_converted_design != '') {
                                    if (isset($reopen_convert[$index])) {
                                        $file_ext = strtolower(pathinfo($reopen_convert[$index], PATHINFO_EXTENSION));
                                    }
                                    if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_convert[$index]);
                                    } else {
                                        $generate_url = DEFAULT_IMAGE;
                                    }
                                } else {
                                    if (isset($reopen_convert[$index])) {
                                        $file_ext = strtolower(pathinfo($reopen_convert[$index], PATHINFO_EXTENSION));
                                    }
                                    $generate_url = DEFAULT_IMAGE;
                                }
                            }
                            $download_url = SITE_URL . 'get-image/' . $reopen_design . '/' . $filename;
                            ?>
                            @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                            <a href="{{ $generate_url }}"  class="fancybox-img-link" data-rel="fancybox-button-reopen" data-fancybox="image"><img class="" src="{{ $generate_url }}" width="50" height="50" /></a>
                            <span class='mr-2'><a href="{{$download_url }}" download="{{ $filename }}">{{ $filename }}</a></span><br>
                            @else
                            <a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a><br>
                            @endif
                            @endif
                            @endforeach
                            @else
                            @foreach($designs as $index => $design)
                            <?php
                            $design = str_replace('designer_files/', '', $design);
                            $str = explode("/", $design);
                            $filename = '';
                            if (count($str) > 1) {
                                if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                    $cnt = ($index >= 1) ? $index : '';
                                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                    $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . ' Edit ' . $cnt . '.' . $file_ext;
                                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                    if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                        $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                        if (empty($reopen_resize)) {
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                        } else {
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_resize[$index], 'resize');
                                        }
                                    } else {
                                        if ($orderReopenFile->reopen_converted_design != '') {
                                            $file_ext = strtolower(pathinfo($reopen_convert[$index], PATHINFO_EXTENSION));
                                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_convert[$index]);
                                            } else {
                                                $generate_url = DEFAULT_IMAGE;
                                            }
                                        } else {
                                            if (isset($reopen_convert[$index])) {
                                                $file_ext = strtolower(pathinfo($reopen_convert[$index], PATHINFO_EXTENSION));
                                            }
                                            $generate_url = DEFAULT_IMAGE;
                                        }
                                    }
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                    $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                                }
                            } else {
                                if (Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design)) {
                                    $cnt = ($index >= 1) ? $index : '';
                                    $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                    $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . ' Edit ' . $cnt . '.' . $file_ext;
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
                                    $download_url = SITE_URL . 'get-exist-image/' . $design;
                                }
                            }
                            ?>
                            @if($download_url != '' && $generate_url != '')   
                            @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                            <?php echo (count($designs) >= 1 && $index >= 1) ? '<br/>' : ''; ?>
                            @if($record->v_order_id > LAST_OLD_ORDER)
                            <a href="{{ $generate_url }}"  class="fancybox-img-link" data-rel="fancybox-button-reopen" data-fancybox="image"><img class="" src="{{ $generate_url }}" width="50" height="50" /></a>
                            @endif
                            @if($filename!='')
                            <span class='mr-2'><a href="{{$download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                            @else

                            <span class='mr-2'><a href="{{$download_url }}" download="{{ $design }}">{{ $filename }}</a></span>
                            @endif
                            @else
                            <a href="{{ $download_url }}" download="{{ $design }}">{{ $filename }}</a>
                            @endif
                            @endif
                            @endforeach
                            @endif
                            @endif
                        </td>
                    </tr>
                    @endif
                    @endforeach

                    @endif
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
                                //$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;.
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
                                $download_url = SITE_URL . 'get-exist-image/' . $design;
                                ?>
                                @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                <a href="{{ $generate_url }}"  class="fancybox-img-link" data-rel="fancybox-button-additional1" data-fancybox="image"><img class="" src="{{  $generate_url }}" width="50" height="50" /></a>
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
                                //$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
                                $download_url = SITE_URL . 'get-exist-image/' . $design;
                                ?>
                                @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                <a href="{{ $generate_url }}" class="fancybox-img-link" data-rel="fancybox-button-additional2" data-fancybox="image"><img class="" src="{{  $generate_url }}" width="50" height="50" /></a>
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
    </div>

    <div class="col-lg-6">
        <div class="table-responsive mb-4">
            <table class="table table-striped table-hover table-bordered table-order-detail">
                <thead>
                    <tr role="row" class="heading align-middle">
                        <th class="align-middle" width="30%">Type</th>
                        <th class="align-middle" width="70%">
                            <span class="d-table w-100 copy-tbl">
                                <span class="d-table-cell align-middle">Details</span>
                                @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
                                <span class="d-table-cell align-middle text-right"><a href="javascript:void(0)" class="copy-table btn btn-outline-primary btn-sm text-right" data-url="{{ADMIN_URL.'order/copy-order-detail/'.$id}}"><i class="fa fa-copy"></i> <span id="copy_text"></span></a></span>
                                @endif
                            </span>
                        </th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Order ID</td>
                        <td>{{ $record->v_order_id }}</td>
                    </tr>
                    <tr>
                        <td>Turnaround</td>
                        <td>
                            <?php
                            $turnaround = '';
                            if (isset($record->order_detail->v_turnaround)) {
                                if ($record->order_detail->v_turnaround == '1') {
                                    $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$record->order_detail->v_turnaround]), 0, 1)) . '</span>';
                                } else if ($record->order_detail->v_turnaround == '2') {
                                    $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$record->order_detail->v_turnaround]), 0, 2)) . '</span>';
                                } else {
                                    $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$record->order_detail->v_turnaround]), 0, 2)) . '</span>';
                                }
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
                            if ($d_dimensions_width != '') {
                                ?>
                                {{$d_dimensions_width}} {{$record->order_detail->e_dimensions_type}} | {{$d_dimensions_type}}
                            <?php } ?>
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
                        <td><b>{{ isset($orderOptions['format'][$record->order_detail->v_format]) ? $orderOptions['format'][$record->order_detail->v_format] : ''}}</b></td>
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
                        <td>
                            <?php
                            echo (isset($sewout_used) && $sewout_used != '') ? '<b>' . $sewout_used . '</b>' : 'Yes';
                            ?>
                        </td>
                    </tr>
                    @endif
                    <?php
                    if (isset($record->order_detail->v_important_note) && $record->order_detail->v_important_note != ''):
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
                    if ($record->order_detail->t_comments != '' && auth()->guard('admin')->user()->e_user_type == "Admin"):
                        ?>
                        <tr>
                            <td>Comments</td>
                            <td><b>{{ $record->order_detail->t_comments }}</b></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
