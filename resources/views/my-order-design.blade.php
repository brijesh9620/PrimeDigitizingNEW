<?php

use Hashids\Hashids;
use \App\Http\Controllers\Controller;
?>
@if(isset($myOrders) && !empty($myOrders) && count($myOrders) > 0)
<?php
$dueAmount = 0;
?>
<?php $hashids = new Hashids(); ?>
@foreach ($myOrders as $key => $val) 
<?php
$design_bg_class = '';
if ($val['change_design_bg_status'] == 1) {
    $design_bg_class = 'sample-image-bg-changed';
}
?>
@if($val['is_cart_order'] == '1')
<div class="card" id="{{$val['v_order_id']}}">
    <?php
    $dueAmount = 0;
    $orderDetail = [];
    if (isset($val['my_order_detail']['design_order_detail']) && $val['my_order_detail']['design_order_detail'] != '') {
        $orderDetail = json_decode($val['my_order_detail']['design_order_detail']);
        if (json_last_error() !== 0) {
            $orderDetail[] = $val['my_order_detail']['design_order_detail'];
        }
    }
    ?>
    @if(isset($orderDetail) && !empty($orderDetail))
    <div class="card-header d-flex align-items-center clearfix">
        <div class="info-left float-left mr-auto">
            <ul class="d-flex flex-wrap">
                <li class="order-id">
                    <a class="order_number" href="{{SITE_URL}}order/{{$hashids->encode($val['v_order_id'])}}" data-id="{{ $hashids->encode($val['v_order_id']) }}">{{ $val['v_order_id'] }}</a>
                </li>
                <li class="order-number order-font-weight-semibold">{{ (count($orderDetail) > 1) ? MULTIPLE_DESIGNS : $orderDetail['0']->design_name }}</li>
                <li class="order-date">{{ date('m/d/Y', strtotime(Controller::getTime($val['order_created_at']))) }}</li>
            </ul>
        </div>
        <div class="info-right d-flex flex-wrap align-items-center float-right">
            <div class="d-flex flex-wrap align-items-center btn-bundal">
                <p class="amount-due">Amount paid: {{ ($val['d_total_price'] > 0) ? '$'.number_format($val['d_total_price'] - ($val['d_discount_amount'] != null ? $val['d_discount_amount'] : 0), 2, '.', ',') : 'FREE' }}</p>
                <a href="{{SITE_URL}}order/{{$hashids->encode($val['v_order_id'])}}" class="btn btn-light" data-id="{{ $hashids->encode($val['v_order_id']) }}">Order details </a>
                <a href="{{SITE_URL}}invoice/{{$hashids->encode($val['v_order_id'])}}" class="btn btn-light" target="_blank">Invoice</a>
            </div>
        </div>
    </div>

    <div class="card-body d-table w-100">
        <div class="thumbnail-content d-table-cell align-top">           
            <div class="product-img d-table-cell align-middle {{$design_bg_class}}">
                <?php
                $v_image = [];
                if (isset($orderDetail['0']->design) && $orderDetail['0']->design != '') {
                    $v_image = json_decode($orderDetail['0']->design);
                    if (json_last_error() !== 0) {
                        $v_image[] = $orderDetail['0']->design;
                    }
                }
                ?>
                @if(isset($v_image) && !empty($v_image))
                @foreach($v_image as $index1 => $image)
                @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                <?php
                $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                } else {
                    $generate_url = DEFAULT_IMAGE;
                }
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $hashids->encode($val['v_order_id']) }}"> 
                    <img id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                </a>
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                @endif
                @endforeach
                @endif
            </div>
            @if(count($orderDetail) > 1) 
            <div class="product-content d-table-cell more_design">
                <a href="{{SITE_URL}}order/{{$hashids->encode($val['v_order_id'])}}" class="btn btn-light" data-id="{{ $hashids->encode($val['v_order_id']) }}">+{{count($orderDetail) - 1}} More </a>
            </div>
            @else
            <div class="product-content d-table-cell">
                <span class="badge badge-grey"> Paid </span>
                <ul class="product-type d-flex flex-wrap">
                    <li> {{ $orderDetail['0']->design_type }} </li>
                </ul>
                <span class="product-price"> {{$orderDetail['0']->is_free == '1' ? 'Free' : ($orderDetail['0']->discount_price == '' ? "$".$orderDetail['0']->price : "$".$orderDetail['0']->discount_price)}} </span>
            </div>
            @endif
        </div>
        <div class="product-action d-table-cell">
            <div class="btn-action float-right">
                @if(count($orderDetail) == 1)
                <?php
                $digitizedFile = [];
                $digitizedFileName = [];
                $designOrder = getDesignRecord($orderDetail['0']->design_id);
                if (isset($designOrder) && !empty($designOrder)) {
                    $designFile = json_decode($designOrder->digitized_file);
                    $designFileName = json_decode($designOrder->digitized_file_name);
                    $designStatus = json_decode($designOrder->digitized_file_status);
                    if (json_last_error() !== 0) {
                        $designFile[] = $designOrder->digitized_file;
                        $designFileName[] = $designOrder->digitized_file_name;
                        $designStatus[] = $designOrder->digitized_file_status;
                    }
                }

                if (isset($designFile) && !empty($designFile)) {
                    foreach ($designFile as $key => $value) {
                        if ($designStatus[$key] == '1') {
                            $digitizedFile[] = $value;
                            $digitizedFileName[] = $designFileName[$key];
                        }
                    }
                }
                ?>

                @if(isset($digitizedFile) && !empty($digitizedFile)) 
                @if(count($digitizedFile) == 1)
                @if(Storage::disk('s3')->exists(DESIGN_PATH.'/'.$digitizedFile[0]))
                <?php
                $file_ext = strtolower(pathinfo($digitizedFile[0], PATHINFO_EXTENSION));
                $filename = $digitizedFileName[0];
                $download_url = SITE_URL . 'get-design-image/' . $digitizedFile[0] . '/' . $filename . '/' . $val['v_order_id'];
                ?>
                <a href="{{ $download_url }}" download="{{ $download_url }} " class="btn btn-primary download_update_file" data-id="{{$hashids->encode($val['v_order_id'])}}">Download</a>
                @endif
                @else 
                <div class="dropdown"> 
                    <button class="btn btn-primary dropdown-toggle mb-0" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Download 
                        <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">
                        @foreach ($digitizedFile as $index3 => $digitized)
                        <?php
                        $cnt = ($index3 >= 1) ? $index3 : '';
                        $file_ext = strtolower(pathinfo($digitized, PATHINFO_EXTENSION));
                        $filename = $digitizedFileName[$index3];
                        $download_url = SITE_URL . 'get-design-image/' . $digitized . '/' . $filename . '/' . $val['v_order_id'];
                        ?>
                        @if(Storage::disk('s3')->exists(DESIGN_PATH.'/'.$digitized))
                        <?php
                        $file_size = Storage::disk('s3')->size(DESIGN_PATH . '/' . $digitized);
                        if ($file_size >= 1048576) {
                            $file_size = number_format($file_size / 1048576, 2) . ' MB';
                        } else {
                            $file_size = number_format($file_size / 1024, 2) . ' KB';
                        }
                        ?>
                        <a class="dropdown-item download_update_file" href="{{ $download_url }}" download="{{ $download_url }} " data-id="{{$hashids->encode($val['v_order_id'])}}">{{ ($index3+1) }} . {{ $filename }} ({{ $file_size }})</a>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif
                @endif
                @endif
                <a href="{{SITE_URL}}order/{{$hashids->encode($val['v_order_id'])}}" class="btn btn-secondary-light chatButton mb-0" type="button" data-id="{{ $val['v_order_id'] }}">Chat with support
                    <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.33335 0.5H10.6667C12.4348 0.5 14.1305 1.20238 15.3807 2.45262C16.631 3.70286 17.3334 5.39856 17.3334 7.16667C17.3334 8.93478 16.631 10.6305 15.3807 11.8807C14.1305 13.131 12.4348 13.8333 10.6667 13.8333V16.75C6.50002 15.0833 0.666687 12.5833 0.666687 7.16667C0.666687 5.39856 1.36907 3.70286 2.61931 2.45262C3.86955 1.20238 5.56524 0.5 7.33335 0.5ZM9.00002 12.1667H10.6667C11.3233 12.1667 11.9735 12.0373 12.5801 11.7861C13.1867 11.5348 13.7379 11.1665 14.2022 10.7022C14.6665 10.2379 15.0348 9.68671 15.2861 9.08008C15.5374 8.47346 15.6667 7.82328 15.6667 7.16667C15.6667 6.51006 15.5374 5.85988 15.2861 5.25325C15.0348 4.64662 14.6665 4.09543 14.2022 3.63113C13.7379 3.16684 13.1867 2.79854 12.5801 2.54727C11.9735 2.296 11.3233 2.16667 10.6667 2.16667H7.33335C6.00727 2.16667 4.7355 2.69345 3.79782 3.63113C2.86014 4.56881 2.33335 5.84058 2.33335 7.16667C2.33335 10.175 4.38502 12.1383 9.00002 14.2333V12.1667Z" fill="#3E3F3F"/>
                    </svg>
                    <?php $class = 'hide'; ?>
                    @if(!empty($order_comments_record))
                    <?php $class = '' ?>
                    @endif 
                    <span class="chat-noti-alert {{ $class }}"></span>
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@else
<div class="card" id="{{$val['v_order_id']}}">
    <div class="card-header d-flex align-items-center clearfix">
        <div class="info-left float-left mr-auto">
            <ul class="d-flex flex-wrap">
                <li class="order-id">
                    <?php $upload_class = 'hide'; ?>
                    @if($val['is_updated'] == 1)
                    <?php $upload_class = '' ?>
                    @endif
                    @if($val['e_request_type'] == 'Get A Quote')
                    <span class="upload-alert upload_noti_alert {{$upload_class}}" id="upload_noti_alert_{{$hashids->encode($val['v_order_id'])}}"></span><a class="order_number" href="{{SITE_URL}}quotation/{{$hashids->encode($val['v_order_id'])}}" data-id="{{ $hashids->encode($val['v_order_id']) }}">{{ $val['v_order_id'] }}</a>
                    @else
                    <span class="upload-alert upload_noti_alert {{$upload_class}}" id="upload_noti_alert_{{$hashids->encode($val['v_order_id'])}}"></span><a class="order_number" href="{{SITE_URL}}order/{{$hashids->encode($val['v_order_id'])}}" data-id="{{ $hashids->encode($val['v_order_id']) }}">{{ $val['v_order_id'] }}</a>
                    @endif

                </li>
                <li class="order-number order-font-weight-semibold">{{ $val['v_design_name'] }}</li>
                <li class="order-date">{{ date('m/d/Y', strtotime(Controller::getTime($val['order_created_at']))) }}</li>
            </ul>
        </div>
        <div class="info-right d-flex flex-wrap align-items-center float-right">
            <div class="d-flex flex-wrap align-items-center btn-bundal">
                @if($val['e_request_type'] == 'Place Order')
                @if($val['is_delete'] == '0')
                @if(($val['customer']['e_allow_monthly_payment'] == '1' && (($val['is_monthly_payment_paid'] == 0 && $val['i_order_status_id'] == '7') || ($val['e_upfront_payment'] == '1' || $val['is_add_in_billing'] == '0' ))) || ($val['customer']['e_allow_monthly_payment'] == '0' && $val['is_monthly_payment_paid'] == 0 ))
                <?php
                $dueAmountShow = (($val['d_total_price'] + $val['d_additional_cost'] + ((($val['is_sewout'] == 1 && $val['customer']['e_allow_monthly_payment'] == '1' && $val['is_sewout_mandatory'] == '0') || ($val['is_sewout'] == 1 && $val['is_sewout_later'] == '1')) ? $val['sewout_price'] : 0) - $val['d_discount_amount'])) - $val['payment_price'];
                ?>
                @if($dueAmountShow > 0)
                <p class="amount-due">Amount due: ${{number_format($dueAmountShow, 2, '.', ',')}}</p>
                @endif
                @endif
                @endif
                <?php
                $dueAmount = number_format((($val['d_total_price'] + $val['d_additional_cost'] + (($val['is_sewout'] == 1 && $val['customer']['e_allow_monthly_payment'] == '1' && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0) - $val['d_discount_amount'])) - $val['payment_price'], 2, '.', ',');
                ?>
                <a href="{{SITE_URL}}order/{{$hashids->encode($val['v_order_id'])}}" class="btn btn-light" data-id="{{ $hashids->encode($val['v_order_id']) }}">Order details</a>
                @if($val['v_order_id'] > LAST_OLD_ORDER)
                @if($val['is_delete'] == '0')

                @if(($val['customer']['e_allow_monthly_payment'] == '1' && (($val['is_monthly_payment_paid'] == 0 && $val['i_order_status_id'] == '7') || ($val['e_upfront_payment'] == '1' || $val['is_add_in_billing'] == '0' ))) || ($val['customer']['e_allow_monthly_payment'] == '0' && $val['is_monthly_payment_paid'] == 0 ))
                <a href="{{SITE_URL}}invoice/{{$hashids->encode($val['v_order_id'])}}" class="btn btn-light" target="_blank">Invoice</a>
                @endif
                @endif
                @endif
                @elseif($val['e_request_type'] == 'Get A Quote')
                <a href="{{SITE_URL}}quotation/{{$hashids->encode($val['v_order_id'])}}" class="btn btn-light" data-id="{{ $hashids->encode($val['v_order_id']) }}">Quote details</a>
                @endif
            </div>
        </div>  
    </div>

    <div class="card-body d-table w-100">
        <div class="thumbnail-content d-table-cell align-top">
            <div class="product-img d-table-cell align-middle {{$design_bg_class}}">
                <?php
                $designs = [];
                $resize_designs = [];
                $convert_designs = [];
                $temp_file = [];
                $temp_name = [];
                $sample_files = [];
                $sample_files_status = [];
                $Sample_file = '';
                if (isset($val['orders_sample_file']) && $val['orders_sample_file'] != '') {
                    foreach ($val['orders_sample_file'] as $key => $order_file) {
                        if (isset($order_file['v_designer_sample_file']) && $order_file['v_designer_sample_file'] != '') {
                            $sample_files_status = json_decode($order_file['v_designer_sample_file_status']);
                            $temp_file = json_decode($order_file['v_designer_sample_file']);
                            if (json_last_error() !== 0) {
                                $temp_file[] = $order_file['v_designer_sample_file'];
                                $sample_files_status[] = $order_file['v_designer_sample_file_status'];
                            }

                            foreach ($temp_file as $key1 => $value) {
                                if ($sample_files_status[$key1] == "1") {
                                    $sample_files[] = $value;
                                }
                            }
                        }
                    }
                }

                if (isset($sample_files) && empty($sample_files)) {
                    if ($val['v_design'] !== null && $val['v_design'] != '') {
                        $designs = json_decode($val['v_design']);
                        $resize_designs = json_decode($val['v_resize_design_file']);
                        $convert_designs = json_decode($val['v_design_converted_file']);
                        if (json_last_error() !== 0) {
                            $designs[] = $val['v_design'];
                            $resize_designs[] = $val['v_resize_design_file'];
                            $convert_designs[] = $val['v_design_converted_file'];
                        }
                    }
                }
                ?>
                @if (intval($val['v_order_id']) > LAST_ORDER)
                @if(isset($designs) && !empty($designs))
                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$designs['0']))
                <?php
                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                    $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                    if (empty($resize_designs)) {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                    } else {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                    }
                } else {
                    if ($val['v_design_converted_file'] != '') {
                        $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($convert_designs['0']);
                        } else {
                            $generate_url = DEFAULT_IMAGE;
                        }
                    } else {
                        $file_ext = strtolower(pathinfo($convert_designs['0'], PATHINFO_EXTENSION));
                        $generate_url = DEFAULT_IMAGE;
                    }
                }
//$download_url = SITE_URL . 'get-image/' . $designs['0'] . '/' . $filename;
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $hashids->encode($val['v_order_id']) }}"> 
                    <img id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                </a>
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                @endif
                @elseif((isset($sample_files) && !empty($sample_files)) || (isset($sewout_sample_files) && !empty($sewout_sample_files)))
                @if(isset($sample_files) && !empty($sample_files))
                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$sample_files[0]))
                <?php
                $file_ext = strtolower(pathinfo($sample_files[0], PATHINFO_EXTENSION));
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sample_files[0]);
                ?>
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $hashids->encode($val['v_order_id']) }}"> 
                    <img id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                </a>
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                @endif
                @endif
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                @else
                @if(isset($designs) && !empty($designs))
                @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$designs['0']))
                <?php
                $file_size = Storage::disk('s3')->size(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0']);
                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
//$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0'];
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs[0], 'exists');
                $download_url = SITE_URL . 'get-exist-image/' . $designs['0'];
                if ($file_size >= 1048576) {
                    $file_size = number_format($file_size / 1048576, 2) . ' MB';
                } else {
                    $file_size = number_format($file_size / 1024, 2) . ' KB';
                }
                ?>
                {{-- @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                    <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $hashids->encode($val['v_order_id']) }}"> 
                <img id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                </a>
                @else --}}
                @if($val['v_order_id'] > LAST_OLD_ORDER)
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $hashids->encode($val['v_order_id']) }}"> 
                    <img id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                </a>
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif

                {{-- @endif --}}
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                @elseif(isset($sample_files) && !empty($sample_files))
                @if(isset($sample_files) && !empty($sample_files))
                <?php $Sample_file = str_replace('sample_image_files/', '', $sample_files[0]); ?>
                @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $Sample_file))
                <?php
                $file_ext = strtolower(pathinfo($Sample_file, PATHINFO_EXTENSION));
                //$generate_url = \App\Http\Controllers\AuthenticateController::getURI($sample_files[0]);
                //$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $sample_files['0'];
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file, 'sample_exists');
                $download_url = SITE_URL . 'get-exist-image/' . $Sample_file;
                ?>
                {{-- @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $hashids->encode($val['v_order_id']) }}"> 
                <img id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                </a>
                @else --}}
                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                @if($val['v_order_id'] > LAST_OLD_ORDER)
                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $hashids->encode($val['v_order_id']) }}"> 
                    <img id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                </a>
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                {{-- @endif --}}
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                @endif
                @else
                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                @endif
                @endif
            </div>
            <div class="product-content d-table-cell">
                @if ($val['is_delete'] == 1)
                @if($val['e_request_type'] == 'Place Order')
                <span class="badge badge-red"> Order canceled </span>
                @elseif($val['e_request_type'] == 'Get A Quote')
                <span class="badge badge-red"> Quote canceled </span>
                @endif
                @else
                @if($val['is_on_hold'] == 1)
                <span class="badge badge-red"> Hold </span>
                @else
                @if($val['i_order_status_id'] == 1)
                @if($val['e_request_type'] == 'Place Order')
                <span class="badge badge-blue"> New order </span>
                @elseif($val['e_request_type'] == 'Get A Quote')
                <span class="badge badge-blue"> Quote requested </span>
                @endif
                @elseif(in_array($val['i_order_status_id'], [2, 3, 4, 5, 8, 10, 11, 13, 14]))
                @if($val['d_reopen_date'] != null && $val['reopen_remark'] != '')
                @if (in_array($val['i_order_status_id'], [5, 8, 10, 11, 13, 14])) 
                <span class="badge badge-yellow"> Edit in-process </span>
                @else
                <span class="badge badge-yellow"> Edit requested </span>
                @endif
                @else
                @if($val['e_request_type'] == 'Place Order')
                <span class="badge badge-yellow"> In-process </span>
                @elseif($val['e_request_type'] == 'Get A Quote')
                <span class="badge badge-violet"> Quote received </span>
                @endif
                @endif 
                @elseif($val['i_order_status_id'] == 6)
                @if ($val['is_admin_cancelled_reopen'] == 1)
                <span class="badge badge-red"> Edit request canceled </span>
                @else
                <span class="badge badge-green"> Ready </span>
                @endif
                @elseif ($val['i_order_status_id'] == 7)
                @if ($val['is_admin_cancelled_reopen'] == 1)
                <span class="badge badge-grey"> Paid </span><span class="badge badge-red"> Edit request canceled </span>
                @else
                @if ($val['is_paid_order_reopend'] == 1)
                <span class="badge badge-grey"> Paid </span><span class="badge badge-yellow"> Edit requested </span>
                @elseif ($val['is_paid_order_reopend'] == 2 || $val['is_paid_order_reopend'] == 3)
                <span class="badge badge-grey"> Paid </span><span class="badge badge-yellow"> Edit in-process </span>
                @elseif ($val['is_paid_order_reopend'] == 0)
                <span class="badge badge-grey"> Paid </span>
                @endif
                @endif
                @endif
                @endif
                @endif
                <ul class="product-type d-flex flex-wrap">
                    <li> {{ ($val['request_type']=='Embroidery')?'Digitizing':'Vector Art' }} </li>
                    @if($val['request_type']=='Embroidery')
                    <li> {{ $val['application'] }}</li>
                    @endif
                </ul>
                <span class="product-price"> {{ $val['total_cost'] }}</span>
            </div>
        </div>
        <div class="product-action d-table-cell">
            <div class="btn-action float-right">
                @if($val['v_order_id'] > LAST_OLD_ORDER) 
                @if($val['e_request_type'] == 'Place Order' && ($val['i_designer_id'] === null && $val['d_reopen_date'] === null && (!in_array($val['i_order_status_id'], [4,5,6,7,8]))) && $val['is_delete'] == 0)
                <a class="btn btn-secondary" href=" <?php echo SITE_URL . 'order/edit/' . $hashids->encode($val['v_order_id']) ?>">Edit order details</a>
                @elseif ($val['e_request_type'] == 'Get A Quote' && $val['i_order_status_id'] == 1 && $val['is_delete'] == 0)
                <!-- <a class="btn btn-secondary" href="<?php echo SITE_URL . 'quotation/edit/' . $hashids->encode($val['v_order_id']) ?>">Edit quote details</a> -->
                @endif           

                @if($val['e_request_type'] == 'Place Order' && ($val['i_order_status_id'] == '7' && $val['is_paid_order_reopend'] == 0) || $val['i_order_status_id'] == '6')
                <a class="btn btn-secondary reopen_order" data-id="<?php echo $hashids->encode($val['v_order_id']) ?>" data-toggle="modal" href="#" data-sewout='{{$val['is_sewout']}}' data-target="#reopen_remark_modal" data-val="{{ $val['v_order_id'] }} | Request edit">Request edit </a>
                @endif

                @if($val['is_delete'] == 0)
                @if($val['e_request_type'] == 'Get A Quote' && ($val['i_order_status_id'] == '5' || $val['i_order_status_id'] == '1'))
                @if($val['i_order_status_id'] == '5' )
                <a class="btn btn-secondary show_updated_quote" data-id="<?php echo $hashids->encode($val['v_order_id']) ?>" data-toggle="modal" href="#" data-target="#updated_quote_details">Quote received 
                </a>
                <?php $class = 'hide'; ?>
                @if($val['is_quotation_received'] == 1)
                <?php $class = '' ?>
                @endif 
                <span class="quote-update-alert quote_update_{{$hashids->encode($val['v_order_id'])}} {{ $class }}"></span>
                @endif
                @if($customer['is_sewout'] == 0 || $val['app_sewout_price'] == 0)
                <a href="<?php echo SITE_URL . 'quote-generate-as-order/' . $hashids->encode($val['v_order_id']) ?>" class="btn btn-primary">Convert to Order</a>
                @else 
                <input type="hidden" class="form-check-input-styled-primary sewout_paid" name="sewout_paid" />
                <a href="javascript: void(0);" payment-url=" <?php echo SITE_URL . 'order/payment-method/' . $hashids->encode($val['order_id']) ?>" data-id="{{ $hashids->encode($val['order_id']) }}" data-href="<?php echo SITE_URL . 'quote-generate-as-order/' . $hashids->encode($val['v_order_id']) ?>" class="btn btn-primary generate_as_order my_quote_convert" data-requestType="{{ $val['request_type'] }}" payment-amt="{{$val['sewout_price']}}">Convert to Order</a>
                @endif
                @endif
                @endif

                @if($val['is_delete'] == 0)
                @if($val['i_designer_id'] === null && $val['d_reopen_date'] === null && !in_array($val['i_order_status_id'], [4,5,6,7,8]))
                <a class="btn btn-outline-danger cancel_order_btn" data-id="{{ $hashids->encode($val['v_order_id']) }}" href="#" data-toggle="modal" data-target="#cancel_order">Cancel {{($val['e_request_type'] == 'Place Order') ? 'order' : 'quote'}}</a>
                @endif
                @else
                <a class="btn btn-primary" href="<?php echo SITE_URL . 'order/restore/' . $hashids->encode($val['v_order_id']) ?>" >Reinstate order</a>
                @endif

                <?php
                $needToPay = $val['d_total_price'] + $val['d_additional_cost'] - ($val['d_discount_amount'] !== null ? $val['d_discount_amount'] : 0);
                $paidAmount = $val->getPaidAmount();
                ?>

                {{--@if($val['e_request_type'] == 'Place Order' && ((($val['i_order_status_id'] == '6' && ($val['customer']['e_allow_monthly_payment'] == '0' || ($val['e_upfront_payment'] == '1' || $val['is_add_in_billing'] == '0'))) && $val['e_allow_without_payment'] == '0')) && $paidAmount < $needToPay)--}}
                @if(($val['e_request_type'] == 'Place Order' && ((($val['i_order_status_id'] == '6' && ($val['customer']['e_allow_monthly_payment'] == '0' || ($val['e_upfront_payment'] == '1' || $val['is_add_in_billing'] == '0'))))) && $paidAmount < $needToPay) || (($dueAmount > 0 && $val['is_add_in_billing'] == '0') && ($val['i_order_status_id'] == '7' || ($val['i_order_status_id'] == '6' && ($val['e_allow_without_payment'] == '1' || ($val['customer']['e_allow_monthly_payment'] == '1' && $val['is_add_in_billing'] == '1'))))))
                <a href="<?php echo SITE_URL . 'order/payment-method/' . $hashids->encode($val['v_order_id']) ?>" data-toggle="modal" id="pay_now_{{ $hashids->encode($val['v_order_id']) }}" class="btn btn-primary pay-now">Pay Now </a>
                @endif
                @endif
                @if ($val['e_request_type'] == 'Place Order' && ($dueAmount <= 0 || ($val['customer']['e_allow_monthly_payment'] == '1' && $val['is_add_in_billing'] == '1')) && ((($val['i_order_status_id'] == '7') || ($val['i_order_status_id'] == '6' && ($val['e_allow_without_payment'] == '1'  || ($val['customer']['e_allow_monthly_payment'] == '1' && $val['is_add_in_billing'] == '1')))) && $val['paymentReceived'] == 0) && $val['e_upfront_payment'] == '0' && (((isset($val['order_design_file']) && $val['order_design_file'] != '')))) 
                <?php
                $temp_file = [];
                $temp_name = [];
                $Designer_files = [];
                $Designer_file_Names = [];
                $designer_file_Status = [];
                foreach ($val['order_design_file'] as $key => $order_file) {
                    if (isset($order_file['v_designer_file']) && $order_file['v_designer_file'] != '') {
                        $designer_file_Status = json_decode($order_file['v_designer_file_status']);
                        $temp_name = json_decode($order_file['v_designer_file_name']);
                        $temp_file = json_decode($order_file['v_designer_file']);
                        if (json_last_error() !== 0) {
                            $temp_file[] = $order_file['v_designer_file'];
                            $temp_name[] = $order_file['v_designer_file_name'];
                            $designer_file_Status[] = $order_file['v_designer_file_status'];
                        }

                        foreach ($temp_file as $key => $value) {
                            if ($designer_file_Status[$key] == "1") {
                                $Designer_files[] = $value;
                                $Designer_file_Names[] = $temp_name[$key];
                            }
                        }
                    }
                }
                ?>

                @if(isset($Designer_files) && !empty($Designer_files))
                @if($val['v_order_id'] > LAST_ORDER)
                @if(count($Designer_files) == 1)
                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_files[0]))
                <?php
                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                ?>
                <a href="{{ $download_url }}" download="{{ $download_url }} " class="btn btn-primary download_update_file" data-id="{{$hashids->encode($val['v_order_id'])}}">Download</a>
                @endif
                @else
                <div class="dropdown"> 
                    <button class="btn btn-primary dropdown-toggle mb-0" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Download 
                        <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                        </svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">
                        @foreach ($Designer_files as $index3 => $Designer_file)
                        <?php
                        $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                        ?>
                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                        <?php
                        $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                        if ($file_size >= 1048576) {
                            $file_size = number_format($file_size / 1048576, 2) . ' MB';
                        } else {
                            $file_size = number_format($file_size / 1024, 2) . ' KB';
                        }
                        ?>
                        <a class="dropdown-item download_update_file" href="{{ $download_url }}" download="{{ $download_url }} " data-id="{{$hashids->encode($val['v_order_id'])}}">{{ ($index3+1) }} . {{ $Designer_file_Names[$index3]}} ({{ $file_size }})</a>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif
                @else
                @if(count($Designer_files) == 1)
                <?php
                $Designer_file = '';
                $str = explode("/", $Designer_files[0]);
                if (count($str) > 2) {
                    $Designer_file = $Designer_files[0];
                } else {
                    $Designer_file = str_replace('designer_files/', '', $Designer_files[0]);
                }
                ?>
                @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                <?php
                $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[0];
                //                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                ?>
                <a href="{{ $download_url }}" download="{{ $download_url }} " class="btn btn-primary download_update_file" data-id="{{$hashids->encode($val['v_order_id'])}}">Download</a>
                @endif
                @else
                <div class="dropdown"><button class="btn btn-primary dropdown-toggle mb-0" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Download <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                        </svg>
                    </button><div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile"> 
                        @foreach ($Designer_files as $index3 => $Designer_file)
                        <?php
                        $str = explode("/", $Designer_file);
                        if (count($str) > 2) {
                            $Designer_file = $Designer_file;
                        } else {
                            $Designer_file = str_replace('designer_files/', '', $Designer_file);
                        }
                        ?>
                        <?php
                        //$download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                        $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index3];
                        ?>
                        @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                        <?php
                        //$file_size = Storage::disk('s3')->size(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file);
                        if (count($str) > 2) {
                            $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                        } else {
                            $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                            $file_size = Storage::disk('s3')->size(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file);
                        }
                        if ($file_size >= 1048576) {
                            $file_size = number_format($file_size / 1048576, 2) . ' MB';
                        } else {
                            $file_size = number_format($file_size / 1024, 2) . ' KB';
                        }
                        ?>
                        <a class="dropdown-item download_update_file" href="{{ $download_url }}" download="{{ $download_url }} " data-id="{{$hashids->encode($val['v_order_id'])}}">{{ ($index3+1) }} . {{ $Designer_file_Names[$index3]}} ({{ $file_size }})</a>
                        @endif
                        @endforeach
                    </div></div>
                @endif
                @endif
                @endif
                @endif
                @if($val['v_order_id'] > LAST_OLD_ORDER)
                @if($val['e_request_type'] == 'Place Order') 
                <a href="{{SITE_URL}}order/{{$hashids->encode($val['v_order_id'])}}" class="btn btn-secondary-light chatButton mb-0" type="button" data-id="{{ $val['v_order_id'] }}">Chat with support
                    @elseif($val['e_request_type'] == 'Get A Quote')
                    <a href="{{SITE_URL}}quotation/{{$hashids->encode($val['v_order_id'])}}" class="btn btn-secondary-light chatButton mb-0" type="button" data-id="{{ $val['v_order_id'] }}">Chat with support
                        @endif
                        <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.33335 0.5H10.6667C12.4348 0.5 14.1305 1.20238 15.3807 2.45262C16.631 3.70286 17.3334 5.39856 17.3334 7.16667C17.3334 8.93478 16.631 10.6305 15.3807 11.8807C14.1305 13.131 12.4348 13.8333 10.6667 13.8333V16.75C6.50002 15.0833 0.666687 12.5833 0.666687 7.16667C0.666687 5.39856 1.36907 3.70286 2.61931 2.45262C3.86955 1.20238 5.56524 0.5 7.33335 0.5ZM9.00002 12.1667H10.6667C11.3233 12.1667 11.9735 12.0373 12.5801 11.7861C13.1867 11.5348 13.7379 11.1665 14.2022 10.7022C14.6665 10.2379 15.0348 9.68671 15.2861 9.08008C15.5374 8.47346 15.6667 7.82328 15.6667 7.16667C15.6667 6.51006 15.5374 5.85988 15.2861 5.25325C15.0348 4.64662 14.6665 4.09543 14.2022 3.63113C13.7379 3.16684 13.1867 2.79854 12.5801 2.54727C11.9735 2.296 11.3233 2.16667 10.6667 2.16667H7.33335C6.00727 2.16667 4.7355 2.69345 3.79782 3.63113C2.86014 4.56881 2.33335 5.84058 2.33335 7.16667C2.33335 10.175 4.38502 12.1383 9.00002 14.2333V12.1667Z" fill="#3E3F3F"/>
                        </svg>
                        <?php $class = 'hide'; ?>
                        @if(!empty($order_comments_record))
                        <?php $class = '' ?>
                        @endif 
                        <span class="chat-noti-alert {{ $class }}"></span>
                    </a>
                    @endif
            </div>

        </div>
    </div>
    @if($val['e_request_type'] == 'Get A Quote' && $val['quotation_description'] != '')
    <!-- <div class="card-footer d-none d-sm-block">
        <h3>Comments</h3>
        <p>{{ $val['quotation_description'] }}</p>
    </div>-->
    @endif
</div>
@endif
@endforeach
@else
<p class=text-center>No data currently available.</p>
@endif