<?php

use \App\Http\Controllers\Controller; ?>
@extends('layouts.main')
@section('content')
<link href="{{FRONT_ASSET_URL}}css/owl.carousel.css" rel="stylesheet" type="text/css">
    <script src="{{FRONT_ASSET_URL}}js/owl.carousel.js"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <script src="{{FRONT_ASSET_URL}}js/plugins/tables/datatables/extensions/fixed_header.min.js"></script>
    <script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
    <script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
    <script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>


    <div class="content order-details-page">
        <div class="container">
            @include('partials.alert_messages')
            <div class="row">
                <!--            <div class="back-arrow-col col-1 col-sm-1 col-md-1 col-lg-1">
                <?php
//                    $previous = "javascript:history.go(-1)";
                /* $previous = SITE_URL . "dashboard";
                  if (isset($_SERVER['HTTP_REFERER'])) {
                  $previous = $_SERVER['HTTP_REFERER'];
                  }
                  $last_url = str_replace(url('/'), '', url()->previous());
                  $prev = url()->previous();
                  if (Str::contains($prev, ['place-order', 'vector-art-place-order', 'edit'])) {
                  echo ' <a href="/orders" class="back-button">
                  <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M3.02341 5.99999L7.14841 10.125L5.97008 11.3033L0.666748 5.99999L5.97008 0.696655L7.14841 1.87499L3.02341 5.99999Z" fill="#151515"/>
                  </svg>
                  </a>';
                  } else {
                  echo ' <a href="' . SITE_URL . "dashboard" . '" class="back-button">
                  <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M3.02341 5.99999L7.14841 10.125L5.97008 11.3033L0.666748 5.99999L5.97008 0.696655L7.14841 1.87499L3.02341 5.99999Z" fill="#151515"/>
                  </svg>
                  </a>';
                  } */
                ?>
                                {{-- <a href="javascript:history.go(-1)" class="back-button">
                                        <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/200                        0/svg">
                                        <path d="M3.02341 5.99999L7.14841 10.125L5.97008 11.3033L0.666748 5.99999L5.97008 0.696655L7.14841 1.87499L3.02341 5.99999Z" fill="#151515"/>
                                        </svg>
                                    </a> --}}
                            </div>-->
                <?php
                $dueAmount = 0;
                $expire = 0;
                if (isset($promocode) && !empty($promocode)) {
                    if ($promocode->d_expiry_date == '' || $promocode->d_expiry_date >= $start_date) {
                        $expire = 1;
                    }
                }
                ?>
                <input type="hidden" class="form-check-input-styled-primary" id="sampling_promocode" name="sampling_promocode" value="{{(isset($promocode) && !empty($promocode)) ? $promocode->e_is_fixed : ''}}" />
                <input type="hidden" class="form-check-input-styled-primary" id="promocode_expire" name="promocode_expire" value="{{$expire}}" />
                <input type="hidden" class="form-check-input-styled-primary" id="promocode_id" name="promocode_id" value="{{(isset($promocode) && !empty($promocode)) ? $promocode->id : ''}}" />
                <input type="hidden" class="form-check-input-styled-primary" id="monthly_payment_allow" name="monthly_payment_allow" value="" />
                <input type="hidden" class="form-check-input-styled-primary" id="monthly_payment_default_card" name="monthly_payment_default_card" value="" />
                <input type="hidden" class="form-check-input-styled-primary" id="manual_payment_allow" name="manual_payment_allow" value="" />
                <input type="hidden" class="form-check-input-styled-primary" id="is_sewout_mandatory" name="is_sewout_mandatory" value="" />
                <?php
                $generate_url = '';
                $download_url = '';
                ?>
                <?php
                $design_bg_class = '';
                if ($record->change_design_bg_status == 1) {
                    $design_bg_class = 'sample-image-bg-changed';
                }
                ?>
                @if($record->is_cart_order == '1')
                @include('cart-order-details')
                @else
                <div class="right-content-col col-12 col-sm-11 col-md-11 col-lg-11">
                    <div class="row header-penal">
                        <div class="col-12 col-lg-12">
                            <div class="page-header clearfix">
                                <div class="header-left float-left">
                                    <h1>{{ ucwords(($record->request_type =='Embroidery')?'Digitizing':'Vector Art') }} order #{{$record->v_order_id}} </h1>
                                    <span> {{ date('m/d/Y H:i', strtotime(Controller::getTime($record->created_at))) }}</span>
                                </div>
                                <div class="header-right float-right">  
                                    <ul class="btn-action clearfix">
                                        @if(($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order'))
                                        <?php
                                        $paidAmount = 0;
                                        foreach ($record->order_payment_detail as $key => $value) {
                                            $paidAmount += $value->v_transaction_amount;
                                        }

                                        $dueAmount = number_format((($record->d_total_price + $record->d_additional_cost + (($record->is_sewout == 1 && $record->customer->e_allow_monthly_payment == '1' && $record->is_sewout_mandatory == '0') ? $record->sewout_price : 0))) - $paidAmount, 2, '.', ',');
                                        ?>
                                        @if($record['is_delete'] == 0)
                                        @if((($record->customer->e_allow_monthly_payment == '1') && (($record->is_monthly_payment_paid == 0 && $record->i_order_status_id == '7') || ($record->e_upfront_payment == '1' || $record->is_add_in_billing == '0'))) || ($record->customer->e_allow_monthly_payment == '0' && $record->is_monthly_payment_paid == 0 ))
                                        <?php
                                        $dueAmountShow = (($record->d_total_price + $record->d_additional_cost + ((($record->is_sewout == 1 && $record->customer->e_allow_monthly_payment == '1' && $record->is_sewout_mandatory == '0') || ($record->is_sewout == 1 && $record->is_sewout_later == '1')) ? $record->sewout_price : 0))) - $paidAmount;
                                        ?>
                                        @if($dueAmountShow > 0)
                                        <li class="amount-due">Amount due: ${{number_format($dueAmountShow, 2, '.', ',')}}</li>
                                        @endif
                                        <!--<li class="amount-due">Amount due: ${{--number_format((($record->d_total_price + $record->d_additional_cost + (($record->is_sewout == 1 && $record->customer->e_allow_monthly_payment == '1' && $record->is_sewout_mandatory == '0') ? $record->sewout_price : 0))) - $paidAmount, 2, '.', ',')--}}</li>-->
                                        @if($record->v_order_id > LAST_OLD_ORDER)
                                        @if(($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order'))
                                        <li class="invoicexs"><a class="btn btn-light" href="{{SITE_URL}}invoice/{{$order_id}}" target="_blank">Invoice</a></li>
                                        @endif
                                        @endif
                                        @endif
                                        @endif
                                        @endif
                                        @if($record->v_order_id > LAST_OLD_ORDER)
                                        <li class="place-dropdownMenu d-block d-sm-none ">
                                            <a class="btn dropLink btn-light" href="javascript:void(0);">Action<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"></path></svg></a>
                                            <ul class="dropdownMenubtn-action dropLinkMenu clearfix">
                                                @if(($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order'))
                                                @if((($record->customer->e_allow_monthly_payment == '1') && (($record->is_monthly_payment_paid == 0 && $record->i_order_status_id == '7') || ($record->e_upfront_payment == '1' || $record->is_add_in_billing == '0'))) || ($record->customer->e_allow_monthly_payment == '0' && $record->is_monthly_payment_paid == 0 ))
                                                <li class="invoice"><a class="btn btn-light" href="{{SITE_URL}}invoice/{{$order_id}}" target="_blank">Invoice</a></li>
                                                @endif
                                                @endif

                                                @if(($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order') && ($record->i_designer_id === null && $record->d_reopen_date === null && (!in_array($record->i_order_status_id, [4,5,6,7,8]))) && $record->is_delete == 0)
                                                <li><a class="btn btn-secondary" href=" <?php echo SITE_URL . 'order/edit/' . $order_id ?>">Edit order details</a></li>
                                                @elseif ($record->e_request_type == 'Get A Quote' && $record->i_order_status_id == 1 && $record->is_delete == 0)
                                                <li><a class="btn btn-secondary" href="<?php echo SITE_URL . 'quotation/edit/' . $order_id ?>">Edit quote</a></li>
                                                @endif

                                                @if(($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order') && ($record->i_order_status_id == '7' && $record->is_paid_order_reopend == 0) || $record->i_order_status_id == '6')
                                                <li><a class="btn btn-secondary reopen_order" data-id="<?php echo $order_id ?>" data-toggle="modal" href="#" data-sewout='{{$record->is_sewout}}' data-target="#reopen_remark_modal" data-val="{{ $record->v_order_id }} | Request edit">Request edit </a></li>
                                                @endif

                                                @if($record->is_delete == 0)
                                                @if($record->e_request_type == 'Get A Quote' && ($record->i_order_status_id == '5' || $record->i_order_status_id == '1'))
                                                @if($record->i_order_status_id == '5' )
                                                <li><a class="btn btn-secondary show_updated_quote" data-id="{{ $order_id }}" data-toggle="modal" href="#" data-target="#updated_quote_details">Quote received </a></li>
                                                <?php $quote_class = 'hide'; ?>
                                                @if($record->order_detail->is_quotation_received == 1)
                                                <?php $quote_class = '' ?>
                                                @endif 
                                                <span class="quote-detail-update-alert quote_update_{{$order_id}} {{ $quote_class }}"></span>
                                                @endif
                                                @if($customer['is_sewout'] == 0)
                                                <li><a href="<?php echo SITE_URL . 'quote-generate-as-order/' . $order_id ?>" class="btn btn-primary">Convert to order</a></li>
                                                @else 
                                                <input type="hidden" class="form-check-input-styled-primary sewout_paid" name="sewout_paid" />
                                                <li><a href="javascript: void(0);" payment-url=" <?php echo SITE_URL . 'order/payment-method/' . $id ?>" data-id="{{ $id }}" data-href="<?php echo SITE_URL . 'quote-generate-as-order/' . $order_id ?>" class="btn btn-primary generate_as_order my_quote_convert" data-requestType="{{ $record->request_type }}" payment-amt="{{$record->sewout_price}}">Convert to order</a></li>
                                                @endif
                                                @endif
                                                @endif

                                                @if($record->is_delete == 0)
                                                @if($record->i_designer_id === null && $record->d_reopen_date === null && !in_array($record->i_order_status_id, [4,5,6,7,8]))
                                                <li><a class="btn btn-outline-danger cancel_order_btn" data-id="{{ $order_id }}" href="#" data-toggle="modal" data-target="#cancel_order">Cancel {{(($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order')) ? 'order' : 'quote'}}</a></li>
                                                @endif
                                                @else
                                                <a class="btn btn-primary ml-2" href="<?php echo SITE_URL . 'order/restore/' . $order_id ?>" >Reinstate order</a>
                                                @endif

                                                <?php
                                                $needToPay = $record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0);
                                                $paidAmount = $record->getPaidAmount();
                                                ?>
                                                {{--@if($record->e_request_type == 'Place Order' && ((($record->i_order_status_id == '6' && ($record->customer->e_allow_monthly_payment == '0' || ($record->e_upfront_payment == '1' || $record->is_add_in_billing == '0'))) && $record->e_allow_without_payment == '0')) && $paidAmount < $needToPay)--}}
                                                @if((($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order') && ((($record->i_order_status_id == '6' && ($record->customer->e_allow_monthly_payment == '0' || ($record->e_upfront_payment == '1' || $record->is_add_in_billing == '0'))))) && $paidAmount < $needToPay) || ($dueAmount > 0 && ($record->is_add_in_billing == '0') && ($record->i_order_status_id == '7' || ($record->i_order_status_id == '6' && ($record->e_allow_without_payment == '1' || ($record->customer->e_allow_monthly_payment == '1' && $record->is_add_in_billing == '1'))))))
                                                <li class="pay_btn"><a href="<?php echo SITE_URL . 'order/payment-method/' . $order_id ?>" data-toggle="modal" id="pay_now_{{ $order_id }}" data-target="#payment_method_modal" class="btn btn-primary pay-now">Pay Now </a></li>
                                                @endif

                                                @if (($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order') && ($dueAmount <= 0 || ($record->customer->e_allow_monthly_payment == '1' && $record->is_add_in_billing == '1')) && (($record->i_order_status_id == '7' || ($record->i_order_status_id == '6' && ($record->e_allow_without_payment == '1' || ($record->customer->e_allow_monthly_payment == '1' && $record->is_add_in_billing == '1')))) && $paymentReceived == 0) && $record->e_upfront_payment == '0' && (((isset($record->order_detail_design_file) && $record->order_detail_design_file != '')))) 

                                                <?php
                                                $temp_file = [];
                                                $temp_name = [];
                                                $Designer_files = [];
                                                $Designer_file_Names = [];
                                                $designer_file_Status = [];
                                                foreach ($record->order_detail_design_file as $key => $order_file) {
                                                    if (isset($order_file->v_designer_file) && $order_file->v_designer_file != '') {
                                                        $designer_file_Status = json_decode($order_file->v_designer_file_status);
                                                        $temp_name = json_decode($order_file->v_designer_file_name);
                                                        $temp_file = json_decode($order_file->v_designer_file);

                                                        if (json_last_error() !== 0) {
                                                            $temp_file[] = $order_file->v_designer_file;
                                                            $temp_name[] = $order_file->v_designer_file_name;
                                                            $designer_file_Status[] = $order_file->v_designer_file_status;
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
                                                @if($record->v_order_id > LAST_ORDER)
                                                @if(count($Designer_files) == 1)
                                                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_files[0]))
                                                <?php
                                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_files[0];
                                                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                                ?>
                                                <li class="down_btn"><a href="{{ $download_url }}" download="{{ $download_url }}" class="btn btn-primary">Download</a></li>
                                                @endif
                                                @else
                                                <li>
                                                    <div class="dropdown"> 
                                                        <button class="btn btn-primary dropdown-toggle mb-0" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Download 
                                                            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                                            </svg>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">
                                                            @foreach ($Designer_files as $index3 => $Designer_file)
                                                            <?php
                                                            $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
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
                                                            <a class="dropdown-item" href="{{ $download_url }}" download="{{ $download_url }} " >{{ ($index3+1) }} . {{ $Designer_file_Names[$index3]}} ({{ $file_size }})</a>
                                                            @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </li>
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
                                                $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file;
                                                //$download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                                //$download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[0];
                                                if (count($str) > 2) {
                                                    $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[0];
                                                } else {
                                                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[0];
                                                }
                                                ?>
                                                <li class="down_btn"><a href="{{ $download_url }}" download="{{ $download_url }} " class="btn btn-primary">Download</a></li>
                                                @endif
                                                @else
                                                <li>
                                                    <div class="dropdown">
                                                        <button class="btn btn-primary dropdown-toggle mb-0" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Download 
                                                            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                                            </svg>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile"> 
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
                                                            //$generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file;
                                                            //$download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                                            ?>
                                                            @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                            <?php
                                                            if (count($str) > 2) {
                                                                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                                                $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                                                            } else {
                                                                $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index3];
                                                                $file_size = Storage::disk('s3')->size(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file);
                                                            }
                                                            if ($file_size >= 1048576) {
                                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                                            } else {
                                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                                            }
                                                            ?>
                                                            <a class="dropdown-item" href="{{ $download_url }}" download="{{ $download_url }} " >{{ ($index3+1) }} . {{ $Designer_file_Names[$index3]}} ({{ $file_size }})</a>
                                                            @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </li>
                                                @endif
                                                @endif
                                                @endif
                                                @endif
                                            </ul>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="content-inner">
                        <div class="row">
                            <div class="col-12 col-sm-11 offset-sm-1 col-lg-8">
                                <div class="order-detail-penal">
                                    <ul class="order-process d-flex flex-wrap align-content-center">
                                        @if($record->is_delete == 1)
                                        <li class="order-placed order-cancelled @if(in_array($record->i_order_status_id, [1, 2, 3, 4, 5, 6, 7, 8, 10, 11, 13, 14])) active @endif">
                                            <span class="order-logs"><i class="icon"></i> Order canceled</span>
                                        </li>
                                        @else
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
                                        @endif
                                    </ul>
                                    <div class="order-detail scrollbar-inner">
                                        <div class="order-header clearfix">
                                            <div class="float-left left-info">
                                                <div class="info-inner">
                                                    <?php
                                                    if ($record->order_detail->d_dimensions_height != '') {
                                                        $d_dimensions_type = "Height";
                                                        $d_dimensions_width = $record->order_detail->d_dimensions_height;
                                                    } else {
                                                        $d_dimensions_type = "Width";
                                                        $d_dimensions_width = $record->order_detail->d_dimensions_width;
                                                    }
                                                    ?>
                                                    <p>{{$record->order_detail->v_design_name}}</p>
                                                    <?php
                                                    $application = isset($record->order_detail->order_application->name) ? $record->order_detail->order_application->name : '';
                                                    $turnaround = isset($record->order_detail->order_turnaround->text) ? $record->order_detail->order_turnaround->text : '';
                                                    $design_type = isset($record->order_detail->e_design_type) ? $record->order_detail->e_design_type : '';
                                                    ?>
                                                    @if($record->request_type=='Embroidery')
                                                    @if($design_type!='' && $application!='')
                                                    <p>{{$design_type}} | {{$application}}{{($record->is_sewout == 1) ? " (With SewOut) " : ''}}</p>
                                                    @endif
                                                    @else
                                                    <p>{{$application}}{{($record->is_sewout == 1) ? " (With SewOut) " : ''}}</p>
                                                    @endif

                                                    @if($record->order_detail->v_po_number!='')
                                                    <p>PO Number | {{$record->order_detail->v_po_number}}</p>
                                                    @endif
                                                    <p>{{$turnaround}}</p>
                                                    <?php
                                                    $designs = [];
                                                    $resize_designs = [];
                                                    $convert_designs = [];
                                                    $reopen_designs = [];
                                                    $reopen_convert = [];
                                                    $temp_file = [];
                                                    $temp_name = [];
                                                    $reopen_resize = [];

                                                    if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                                                        $designs = json_decode($record->order_detail->v_design);
                                                        $convert_designs = json_decode($record->order_detail->v_design_converted_file);
                                                        $resize_designs = json_decode($record->order_detail->v_resize_design_file);
                                                        if (json_last_error() !== 0) {
                                                            $designs[] = $record->order_detail->v_design;
                                                            $resize_designs[] = $record->order_detail->v_resize_design_file;
                                                            $convert_designs[] = $record->order_detail->v_design_converted_file;
                                                        }
                                                    }

                                                    if ($record->reopen_v_design !== null && $record->reopen_v_design != '') {
                                                        $reopen_designs = json_decode($record->reopen_v_design);
                                                        $reopen_resize = json_decode($record->reopen_resize_design);
                                                        $reopen_convert = json_decode($record->reopen_converted_design);
                                                        if (json_last_error() !== 0) {
                                                            $reopen_designs[] = $record->reopen_v_design;
                                                            $reopen_resize[] = $record->reopen_resize_design;
                                                            $reopen_convert[] = $record->reopen_converted_design;
                                                        }
                                                    }
                                                    ?>

                                                    @if (intval($record->v_order_id) > LAST_ORDER)
                                                    @if(isset($designs) && !empty($designs))
                                                    @foreach($designs as $index => $design)
                                                    <?php
                                                    $download_url = '';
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
                                                    ?>
                                                    @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                    <p class="file-info d-flex flex-wrap align-content-center">
                                                        <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $order_id }}">
                                                            <img src="{{  $generate_url }}" width="750" height="565"/>
                                                        </a>
                                                        <span class="file-name"><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                                                    </p>
                                                    @else
                                                    <?php
                                                    //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                                    $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                                                    ?>
                                                    <p class="file-name-text"><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></p>
                                                    @endif
                                                    @else
                                                    <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                                                    @endif
                                                    @endforeach
                                                    @endif
                                                    @if(isset($reopen_designs) && !empty($reopen_designs))
                                                    @foreach($reopen_designs as $index1 => $reopen_design)
                                                    <?php
                                                    $download_url = '';
                                                    $cnt = ($index1 >= 1) ? $index1 : '';
                                                    $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                                                    $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . 'edit' . $cnt . '.' . $file_ext;
                                                    ?>
                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$reopen_design))
                                                    <?php
                                                    $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                                                    if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                                        $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                                                        if (empty($reopen_resize)) {
                                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_design);
                                                        } else {
                                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_resize[$index1], 'resize');
                                                        }
                                                    } else {
                                                        if ($record->reopen_converted_design != '') {
                                                            $file_ext = strtolower(pathinfo($reopen_convert[$index1], PATHINFO_EXTENSION));
                                                            if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_convert[$index1]);
                                                            } else {
                                                                $generate_url = DEFAULT_IMAGE;
                                                            }
                                                        } else {
                                                            $file_ext = strtolower(pathinfo($reopen_convert[$index1], PATHINFO_EXTENSION));
                                                            $generate_url = DEFAULT_IMAGE;
                                                        }
                                                    }
                                                    $download_url = SITE_URL . 'get-image/' . $reopen_design . '/' . $filename;
                                                    ?>
                                                    @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                    <p class="file-info d-flex flex-wrap align-content-center">
                                                        <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $order_id }}">
                                                            <img src="{{  $generate_url }}" width="750" height="565"/>
                                                        </a>
                                                        <span class="file-name"><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                                                    </p>
                                                    @else
                                                    <p class="file-name-text"><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></p>
                                                    @endif
                                                    @else
                                                    <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                                                    @endif
                                                    @endforeach
                                                    @endif
                                                    @else
                                                    @if(isset($designs) && !empty($designs))
                                                    @foreach($designs as $index => $design)
                                                    @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                                                    <?php
                                                    //$generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists');
                                                    $download_url = SITE_URL . 'get-exist-image/' . $design;
                                                    ?>
                                                    @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                                    <p class="file-info d-flex flex-wrap align-content-center">
                                                        @if($record->v_order_id > LAST_OLD_ORDER)
                                                        <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $order_id }}">
                                                            <img src="{{  $generate_url }}" width="750" height="565"/>
                                                        </a>
                                                        @endif
                                                        <span class="file-name"><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                    </p>
                                                    @else
                                                    <p class="file-name-text"><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></p>
                                                    @endif
                                                    @else
                                                    <!-- <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/> -->
                                                    @endif
                                                    @endforeach
                                                    @endif
                                                    @if(isset($reopen_designs) && !empty($reopen_designs))
                                                    @foreach($reopen_designs as $index1 => $reopen_design)
                                                    <?php
                                                    $download_url = '';
                                                    $cnt = ($index1 >= 1) ? $index1 : '';
                                                    $file_ext = strtolower(pathinfo($reopen_design, PATHINFO_EXTENSION));
                                                    $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . 'edit' . $cnt . '.' . $file_ext;
                                                    ?>
                                                    @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$reopen_design))
                                                    <?php
                                                    //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                    $generate_url = $generate_url = \App\Http\Controllers\AuthenticateController::getURI($reopen_design, 'exists');
                                                    $download_url = SITE_URL . 'get-image/' . $reopen_design . '/' . $filename;
                                                    ?>
                                                    @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                    <p class="file-info d-flex flex-wrap align-content-center">
                                                        @if($record->v_order_id > LAST_OLD_ORDER)
                                                        <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $order_id }}">
                                                            <img src="{{  $generate_url }}" width="750" height="565"/>
                                                        </a>
                                                        @endif
                                                        <span class="file-name"><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                                                    </p>
                                                    @else
                                                    <p class="file-name-text"><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></p>
                                                    @endif
                                                    @else
                                                    <!-- <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/> -->
                                                    @endif
                                                    @endforeach
                                                    @endif
                                                    @endif
                                                </div>
                                                @if($record->e_request_type == 'Place Complete Order')
                                                <div class="order-content-tbl">
                                                    <br/>
                                                    <h6>Since this order was placed using a different method, the details section is blank</h6>
                                                </div>
                                                @else
                                                <div class="order-content-tbl">
                                                    <h6>Specifications</h6>
                                                    <table>
                                                        <tbody>
                                                            @if($record->is_sewout=='1' && (isset($sewout_used) && $sewout_used != ''))
                                                            <tr>
                                                                <td>Sewout</td>
                                                                <td> {{$sewout_used}}</td>
                                                            </tr>
                                                            @endif
                                                            @if($record->order_detail->order_stitch)
                                                            <tr>
                                                                <td>Stich file type</td>
                                                                <td> {{$record->order_detail->order_stitch->text}} </td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <td>Dimensions</td>
                                                                <td>{{$d_dimensions_width}} {{$record->order_detail->e_dimensions_type}} | {{$d_dimensions_type}}  </td>
                                                            </tr>
                                                            @if($record->order_detail->v_color) 
                                                            <tr>
                                                                <td>Include background color</td>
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
                                                                <td>{!! nl2br(trim($record->order_detail->t_comments)) !!} </td>
                                                            </tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                                @endif
                                            </div>

                                            <div class="float-right right-logo">
                                                @if($record->v_order_id > LAST_OLD_ORDER)
                                                <ul class="d-none d-sm-block btn-action clearfix">
                                                    @if(($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order') && ($record->i_designer_id === null && $record->d_reopen_date === null && (!in_array($record->i_order_status_id, [4,5,6,7,8]))) && $record->is_delete == 0)
                                                    <li><a class="btn btn-secondary" href=" <?php echo SITE_URL . 'order/edit/' . $order_id ?>">Edit order details</a></li>
                                                    @endif

                                                    @if(($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order') && ($record->i_order_status_id == '7' && $record->is_paid_order_reopend == 0) || $record->i_order_status_id == '6')
                                                    <li><a class="btn btn-secondary reopen_order" data-id="<?php echo $order_id ?>" data-toggle="modal" href="#" data-sewout='{{$record->is_sewout}}' data-target="#reopen_remark_modal" data-val="{{ $record->v_order_id }} | Request edit">Request edit </a></li>
                                                    @endif

                                                    @if($record->is_delete == 0)
                                                    @if($record->i_designer_id === null && $record->d_reopen_date === null && !in_array($record->i_order_status_id, [4,5,6,7,8]))
                                                    @if(($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order'))
                                                    <li><a class="btn btn-outline-danger cancel_order_btn" data-id="{{ $order_id }}" href="#" data-toggle="modal" data-target="#cancel_order">Cancel order</a></li>
                                                    @endif
                                                    @endif
                                                    @else
                                                    <li><a class="btn btn-primary ml-2" href="<?php echo SITE_URL . 'order/restore/' . $order_id ?>" >Reinstate order</a></li>
                                                    @endif

                                                    @if($record->is_delete == 0)
                                                    @if($record->e_request_type == 'Get A Quote' && ($record->i_order_status_id == '5' || $record->i_order_status_id == '1'))
                                                    @if($record->i_order_status_id == '5' )
                                                    <li><a class="btn btn-secondary show_updated_quote" data-id="{{ $order_id }}" data-toggle="modal" href="#" data-target="#updated_quote_details">Quote received </a></li>
                                                    <?php $quote_class = 'hide'; ?>
                                                    @if($record->order_detail->is_quotation_received == 1)
                                                    <?php $quote_class = '' ?>
                                                    @endif 
                                                    <span class="quote-detail-update-alert quote_update_{{$order_id}} {{ $quote_class }}"></span>
                                                    @endif
                                                    @if($customer['is_sewout'] == 0 || $record->app_sewout_price == 0)
                                                    <li><a href="<?php echo SITE_URL . 'quote-generate-as-order/' . $order_id ?>" class="btn btn-primary">Convert to order</a></li>
                                                    @else 
                                                    <input type="hidden" class="form-check-input-styled-primary sewout_paid" name="sewout_paid" />
                                                    <li><a href="javascript: void(0);" payment-url=" <?php echo SITE_URL . 'order/payment-method/' . $id ?>" data-id="{{ $id }}" data-href="<?php echo SITE_URL . 'quote-generate-as-order/' . $order_id ?>" class="btn btn-primary generate_as_order my_quote_convert" data-requestType="{{ $record->request_type }}" payment-amt="{{$record->sewout_price}}">Convert to order</a></li>
                                                    @endif
                                                    @endif
                                                    @endif

                                                    @if (($record->e_request_type == 'Get A Quote' && $record->i_order_status_id == 1 && $record->is_delete == 0) && ($record->i_designer_id === null && $record->d_reopen_date === null && !in_array($record->i_order_status_id, [4,5,6,7,8])))
                                                    <div class="btn-group-vertical ml-1" role="group" aria-label="Vertical button group">
                                                        <div class="btn-group" role="group">
                                                            <button id="btnGroupVerticalDrop1" type="button" class="btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                Manage
                                                            </button>
                                                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">
                                                                @if ($record->e_request_type == 'Get A Quote' && $record->i_order_status_id == 1 && $record->is_delete == 0)
                                                                <a class="dropdown-item" href="<?php echo SITE_URL . 'quotation/edit/' . $order_id ?>">Edit quote</a>
                                                                @endif
                                                                @if($record->i_designer_id === null && $record->d_reopen_date === null && !in_array($record->i_order_status_id, [4,5,6,7,8]))
                                                                <a class="dropdown-item cancel_order_btn" data-id="{{ $order_id }}" href="#" data-toggle="modal" data-target="#cancel_order">Cancel order</a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endif

                                                    <?php
                                                    $needToPay = $record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0);
                                                    $paidAmount = $record->getPaidAmount();
                                                    ?>
                                                    {{--@if($record->e_request_type == 'Place Order' && ((($record->i_order_status_id == '6' && ($record->customer->e_allow_monthly_payment == '0' || ($record->e_upfront_payment == '1' || $record->is_add_in_billing == '0'))) && $record->e_allow_without_payment == '0')) && $paidAmount < $needToPay)--}}
                                                    @if((($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order') && ((($record->i_order_status_id == '6' && ($record->customer->e_allow_monthly_payment == '0' || ($record->e_upfront_payment == '1' || $record->is_add_in_billing == '0'))))) && $paidAmount < $needToPay) || ($dueAmount > 0  && ($record->is_add_in_billing == '0') && ($record->i_order_status_id == '7' || ($record->i_order_status_id == '6' && ($record->e_allow_without_payment == '1' || ($record->customer->e_allow_monthly_payment == '1' && $record->is_add_in_billing == '1'))))))
                                                    <li class="pay_btn"><a href="<?php echo SITE_URL . 'order/payment-method/' . $order_id ?>" data-toggle="modal" id="pay_now_{{ $order_id }}" data-target="#payment_method_modal" class="btn btn-primary pay-now">Pay Now </a></li>
                                                    @endif
                                                    @if (($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order') && ($dueAmount <= 0 || ($record->customer->e_allow_monthly_payment == '1' && $record->is_add_in_billing == '1')) && (($record->i_order_status_id == '7' || ($record->i_order_status_id == '6' && ($record->e_allow_without_payment == '1' || ($record->customer->e_allow_monthly_payment == '1' && $record->is_add_in_billing == '1')))) && $paymentReceived == 0) && $record->e_upfront_payment == '0' && (((isset($record->order_detail_design_file) && $record->order_detail_design_file != '')))) 

                                                    <?php
                                                    $temp_file = [];
                                                    $temp_name = [];
                                                    $Designer_files = [];
                                                    $Designer_file_Names = [];
                                                    $designer_file_Status = [];
                                                    foreach ($record->order_detail_design_file as $key => $order_file) {
                                                        if (isset($order_file->v_designer_file) && $order_file->v_designer_file != '') {
                                                            $designer_file_Status = json_decode($order_file->v_designer_file_status);
                                                            $temp_name = json_decode($order_file->v_designer_file_name);
                                                            $temp_file = json_decode($order_file->v_designer_file);

                                                            if (json_last_error() !== 0) {
                                                                $temp_file[] = $order_file->v_designer_file;
                                                                $temp_name[] = $order_file->v_designer_file_name;
                                                                $designer_file_Status[] = $order_file->v_designer_file_status;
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
                                                    @if($record->v_order_id > LAST_ORDER)
                                                    @if(count($Designer_files) == 1)
                                                    @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_files[0]))
                                                    <?php
                                                    $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_files[0];
                                                    $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                                    ?><li class="down_btn"><a href="{{ $download_url }}" download="{{ $download_url }} " class="btn btn-primary">Download</a></li>
                                                    @endif
                                                    @else
                                                    <li>
                                                        <div class="dropdown"> 
                                                            <button class="btn btn-primary dropdown-toggle mb-0" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Download 
                                                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                                                </svg>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">
                                                                @foreach ($Designer_files as $index3 => $Designer_file)
                                                                <?php
                                                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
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
                                                                <a class="dropdown-item" href="{{ $download_url }}" download="{{ $download_url }} " >{{ ($index3+1) }} . {{ $Designer_file_Names[$index3]}} ({{ $file_size }})</a>
                                                                @endif
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </li>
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
                                                    $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file;
                                                    if (count($str) > 2) {
                                                        $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[0];
                                                    } else {
                                                        $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[0];
                                                    }
                                                    //$download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[0];
                                                    ?>
                                                    <li class="down_btn"><a href="{{ $download_url }}" download="{{ $download_url }} " class="btn btn-primary">Download</a></li>
                                                    @endif
                                                    @else
                                                    <li>
                                                        <div class="dropdown">
                                                            <button class="btn btn-primary dropdown-toggle mb-0" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Download 
                                                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                                                </svg>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile"> 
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
                                                                $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file;
                                                                $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index3];
                                                                //$download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                                                ?>
                                                                @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                                <?php
                                                                if (count($str) > 2) {
                                                                    $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                                                    $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $Designer_file);
                                                                } else {
                                                                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index3];
                                                                    $file_size = Storage::disk('s3')->size(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file);
                                                                }
                                                                if ($file_size >= 1048576) {
                                                                    $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                                                } else {
                                                                    $file_size = number_format($file_size / 1024, 2) . ' KB';
                                                                }
                                                                ?>
                                                                <a class="dropdown-item" href="{{ $download_url }}" download="{{ $download_url }}">{{ ($index3+1) }} . {{ $Designer_file_Names[$index3]}} ({{ $file_size }})</a>
                                                                @endif
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </li>
                                                    @endif
                                                    @endif
                                                    @endif
                                                    @endif
                                                </ul>
                                                @else
                                                <ul>
                                                    <?php
                                                    $temp_file = [];
                                                    $temp_name = [];
                                                    $Designer_files = [];
                                                    $Designer_file_Names = [];
                                                    $designer_file_Status = [];

                                                    foreach ($record->order_detail_design_file as $key => $order_file) {
                                                        if (isset($order_file->v_designer_file) && $order_file->v_designer_file != '') {
                                                            $designer_file_Status = json_decode($order_file->v_designer_file_status);
                                                            $temp_name = json_decode($order_file->v_designer_file_name);
                                                            $temp_file = json_decode($order_file->v_designer_file);

                                                            if (json_last_error() !== 0) {
                                                                $temp_file[] = $order_file->v_designer_file;
                                                                $temp_name[] = $order_file->v_designer_file_name;
                                                                $designer_file_Status[] = $order_file->v_designer_file_status;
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
                                                    @if($record->v_order_id > LAST_ORDER)
                                                    @if(count($Designer_files) == 1)
                                                    @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$Designer_files[0]))
                                                    <?php
                                                    $generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $Designer_files[0];
                                                    $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_files[0] . '/' . $Designer_file_Names[0];
                                                    ?><li class="down_btn"><a href="{{ $download_url }}" download="{{ $download_url }} " class="btn btn-primary">Download</a></li>
                                                    @endif
                                                    @else
                                                    <li>
                                                        <div class="dropdown"> 
                                                            <button class="btn btn-primary dropdown-toggle mb-0" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Download 
                                                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                                                </svg>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">
                                                                @foreach ($Designer_files as $index3 => $Designer_file)
                                                                <?php
                                                                $generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $Designer_file;
                                                                $download_url = SITE_URL . 'get-image-ready-file/' . $Designer_file . '/' . $Designer_file_Names[$index3];
                                                                ?>
                                                                @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$Designer_file))
                                                                <?php
                                                                $file_size = Storage::disk('s3')->size(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $Designer_file);
                                                                if ($file_size >= 1048576) {
                                                                    $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                                                } else {
                                                                    $file_size = number_format($file_size / 1024, 2) . ' KB';
                                                                }
                                                                ?>
                                                                <a class="dropdown-item" href="{{ $download_url }}" download="{{ $download_url }} " >{{ ($index3+1) }} . {{ $Designer_file_Names[$index3]}} ({{ $file_size }})</a>
                                                                @endif
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </li>
                                                    @endif
                                                    @else
                                                    @if(count($Designer_files) == 1)
                                                    <?php $Designer_files[0] = str_replace('designer_files/', '', $Designer_files[0]); ?>
                                                    @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_files[0]))
                                                    <?php
                                                    $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_files[0];
                                                    $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_files[0] . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[0];
                                                    ?>
                                                    <li class="down_btn"><a href="{{ $download_url }}" download="{{ $download_url }} " class="btn btn-primary">Download</a></li>
                                                    @endif
                                                    @else
                                                    <li>
                                                        <div class="dropdown">
                                                            <button class="btn btn-primary dropdown-toggle mb-0" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Download 
                                                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                                                </svg>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile"> 
                                                                @foreach ($Designer_files as $index3 => $Designer_file)
                                                                <?php
                                                                $Designer_file = str_replace('designer_files/', '', $Designer_file);
                                                                $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file;
                                                                $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index3];
                                                                ?>
                                                                @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                                <?php
                                                                $file_size = Storage::disk('s3')->size(DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file);
                                                                if ($file_size >= 1048576) {
                                                                    $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                                                } else {
                                                                    $file_size = number_format($file_size / 1024, 2) . ' KB';
                                                                }
                                                                ?>
                                                                <a class="dropdown-item" href="{{ $download_url }}" download="{{ $download_url }} " >{{ ($index3+1) }} . {{ $Designer_file_Names[$index3]}} ({{ $file_size }})</a>
                                                                @endif
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </li>
                                                    @endif
                                                    @endif
                                                    @endif
                                                </ul>
                                                @endif
                                                <?php
                                                $designs = [];
                                                $convert_designs = [];
                                                $temp_file = [];
                                                $temp_name = [];
                                                $sample_files = [];
                                                $sample_files_status = [];
                                                $Sample_file = '';
                                                if (isset($record->order_sample_file) && $record->order_sample_file != '') {
                                                    foreach ($record->order_sample_file as $key => $order_file) {
                                                        if (isset($order_file['v_designer_sample_file']) && $order_file['v_designer_sample_file'] != '') {
                                                            $sample_files_status = json_decode($order_file['v_designer_sample_file_status']);
                                                            $temp_file = json_decode($order_file['v_designer_sample_file']);

                                                            if (json_last_error() !== 0) {
                                                                $temp_file[] = $order_file['v_designer_sample_file'];
                                                                $sample_files_status[] = $order_file['v_designer_sample_file_status'];
                                                            }
                                                            foreach ($temp_file as $key => $value) {
                                                                if ($sample_files_status[$key] == "1") {
                                                                    $sample_files[] = $value;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                                /* $sewout_temp_file = [];
                                                  $sewout_temp_name = [];
                                                  $sewout_sample_files = [];
                                                  if (isset($record->order_sample_file) && $record->order_sample_file != '') {
                                                  foreach ($record->order_sample_file as $key => $sewout_file) {
                                                  if (isset($sewout_file['v_sewout_file']) && $sewout_file['v_sewout_file'] != '') {
                                                  $sewout_temp_file = json_decode($sewout_file['v_sewout_file']);
                                                  if (json_last_error() !== 0) {
                                                  $sewout_temp_file[] = $sewout_file['v_sewout_file'];
                                                  }
                                                  foreach ($sewout_temp_file as $key => $value) {
                                                  $sewout_sample_files[] = $value;
                                                  }
                                                  }
                                                  }
                                                  } */
                                                $class = '';
                                                if (isset($sample_files) && empty($sample_files)) {
                                                    if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                                                        $designs = json_decode($record->order_detail->v_design);
                                                        $convert_designs = json_decode($record->order_detail->v_design_converted_file);
                                                        if (json_last_error() !== 0) {
                                                            $designs[] = $record->order_detail->v_design;
                                                            $convert_designs[] = $record->order_detail->v_design_converted_file;
                                                        }
                                                    }
                                                }
                                                //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $designs[0];
                                                ?>
                                                @if($record->v_order_id > LAST_ORDER)
                                                <!--@if($record->is_sewout == '0')-->
                                                @if((isset($sample_files) && !empty($sample_files)))
                                                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$sample_files[0]))
                                                <?php
                                                $file_ext = strtolower(pathinfo($sample_files[0], PATHINFO_EXTENSION));
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sample_files[0]);
                                                ?>
                                                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $order_id }}"> 
                                                    <img class="{{$design_bg_class}}" id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                                                </a>
                                                @else
                                                <div class="v_design_edit_print_span {{$class}}">
                                                    <a href="#" class="order-image-thumbnail-carousel" data-id="{{ $order_id }}">
                                                        <img id="v_design_edit_view" src="{{BLANK_IMAGE}}" alt="your image" width="128" height="97" />
                                                    </a>
                                                </div>
                                                @endif
                                                @else
                                                <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                                                @endif
                                                @endif
                                                <!--                                                    @else
                                                                                                        @if(isset($sewout_sample_files) && !empty($sewout_sample_files))
                                                                                                            @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$sewout_sample_files[0]))
                                                <?php
                                                $file_ext = strtolower(pathinfo($sewout_sample_files[0], PATHINFO_EXTENSION));
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sewout_sample_files[0]);
                                                ?>
                                                                                                                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                                                                                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $order_id }}"> 
                                                                                                                    <img id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                                                                                                                </a>
                                                                                                                @else
                                                                                                                <div class="v_design_edit_print_span">
                                                                                                                    <a href="#" class="order-image-thumbnail-carousel" data-id="{{ $order_id }}">
                                                                                                                        <img id="v_design_edit_view" src="{{BLANK_IMAGE}}" alt="your image" width="128" height="97" />
                                                                                                                    </a>
                                                                                                                </div>
                                                                                                                @endif
                                                                                                            @else
                                                                                                            <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/>
                                                                                                            @endif
                                                                                                        @endif
                                                                                                    @endif-->
                                                @else
                                                <!--@if($record->is_sewout == '0')-->
                                                @if((isset($sample_files) && !empty($sample_files)))
                                                <?php $Sample_file = str_replace('sample_image_files/', '', $sample_files[0]); ?>
                                                @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file) || Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                                <?php
                                                $file_ext = strtolower(pathinfo($Sample_file, PATHINFO_EXTENSION));
                                                //$generate_url = \App\Http\Controllers\AuthenticateController::getURI($sample_files[0]);
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($Sample_file, 'sample_exists');
                                                ?>
                                                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $order_id }}"> 
                                                    <img class="{{$design_bg_class}}" id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                                                </a>
                                                @else
                                                <div class="v_design_edit_print_span {{$class}}">
                                                    <a href="#" class="order-image-thumbnail-carousel" data-id="{{ $order_id }}">
                                                        <img id="v_design_edit_view" src="{{BLANK_IMAGE}}" alt="your image" width="128" height="97" />
                                                    </a>
                                                </div>
                                                @endif
                                                @else
                                                <!-- <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/> -->
                                                @endif
                                                @else
                                                <!-- <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/> -->
                                                @endif
                                                <!--                                                    @else
                                                                                                        @if(isset($sewout_sample_files) && !empty($sewout_sample_files))
                                                                                                            @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$sewout_sample_files[0]))
                                                <?php
                                                $file_ext = strtolower(pathinfo($sewout_sample_files[0], PATHINFO_EXTENSION));
                                                //$generate_url = \App\Http\Controllers\AuthenticateController::getURI($sewout_sample_files[0]);
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($sewout_sample_files[0], 'exists');
                                                ?>
                                                                                                                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                                                                                <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $order_id }}"> 
                                                                                                                    <img id="image0" src="{{ $generate_url }}" width="128" height="97"/>
                                                                                                                </a>
                                                                                                                @else
                                                                                                                <div class="v_design_edit_print_span">
                                                                                                                    <a href="#" class="order-image-thumbnail-carousel" data-id="{{ $order_id }}">
                                                                                                                        <img id="v_design_edit_view" src="{{BLANK_IMAGE}}" alt="your image" width="128" height="97" />
                                                                                                                    </a>
                                                                                                                </div>
                                                                                                                @endif
                                                                                                            @else
                                                                                                             <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/> 
                                                                                                            @endif
                                                                                                        @else
                                                                                                         <img id="image0" src="{{DEFAULT_IMAGE}}" width="128" height="97"/> 
                                                                                                        @endif
                                                                                                    @endif -->
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-11 offset-sm-1 col-lg-4">
                                <?php
                                if ($record->e_request_type == 'Place Order' || $record->e_request_type == 'Place Complete Order') {
                                    $view = 'admin.orders.order_discussion';
                                } elseif ($record->e_request_type == 'Get A Quote') {
                                    $view = 'admin.quotations.order_discussion';
                                }
                                ?>
                                @include($view, ['from' => 'Front'])
                            </div>
                        </div>
                    </div>

                </div>
                @endif
            </div>
        </div>
    </div>

    @include('partials.modal')
    <div class="payment_modals"></div>
    <script>
var attachmentFiles = [];
$(document).ready(function () {
    // $('.order-discussion #chat').animate({ scrollTop: $('.order-discussion #chat').prop("scrollHeight")}, 500);
    $('.timeline-icon').addClass('hide');
    //$('.close').addClass('hide');
    $('#msg_send_btn').click(function (e) {
        e.preventDefault();
        $(document).find(".chat_file_error").remove();
        var message_text = $('#message_text').val();
        $('#msg_send_btn').attr('disabled', 'disabled');
        if ((message_text != '' && $.trim(message_text) !== '') || attachmentFiles.length > 0) {
            var postData = new FormData();
            for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                postData.append("attachments[]", attachmentFiles[i].file);
            }
            postData.append("message_text", message_text);
            postData.append("order_id", '{{ $id }}');
            postData.append("page_type", $(this).attr('data-type'));

            // let postData = { message_text: message_text, order_id: '{{ $record->id }}' };
            $.ajax({
                url: '{{ SITE_URL }}order/save-comment',
                data: postData,
                processData: false,
                contentType: false,
                type: "POST",
                success: function (data) {
                    if (data == 'FALSE') {
                        $.jGrowl('Something went wrong. Try again.', {
                            header: 'Error!',
                            theme: 'bg-danger'
                        });
                    } else {
                        attachmentFiles = [];
                        $('#image_attachment_input').val('');
                        $('#image_upload_preview').html('');
                        if ($('#order-comment-' + data.id).length == 0) {
                            var attachmentHtml = '';
                            if (data.attachments !== '' && data.attachments.length > 0) {
                                attachmentHtml += '<div class="media-chat-item attachments mt-1">';
                                $.each(data.attach_html, function (index, val) {
                                    attachmentHtml += data.attach_html[index];
                                });
                                /*$.each(data.attachments, function (index, val) {
                                 var result = val.split('/');
                                 if (val != '' && result.length > 1) {
                                 var fileName = result[result.length - 1];
                                 var result1 = fileName.split('.');
                                 if (result1.length > 1) {
                                 var fileExt = result1[result1.length - 1].toLowerCase();
                                 if (fileExt == 'jpg' || fileExt == 'jpeg' || fileExt == 'png' || fileExt == 'gif') {
                                 attachmentHtml += '<a href="' + val + '" data-popup="lightbox"><img class="" src="' + val + '" style="width: 60px;margin-right: 5px;" /></a>';
                                 } else {
                                 attachmentHtml += '<a href="' + val + '" download="' + data.attach_name[index] + '" >' + data.attach_name[index] + '</a>';
                                 }
                                 }
                                 }
                                 });*/
                                attachmentHtml += '</div>';
                            }
                            var comment_br = (nl2br(data.v_comments) != '' && data.v_comments != null && nl2br(attachmentHtml) != '') ? '<br/>' : '';
                            var html = '<li class="media media-chat-item-reverse" id="order-comment-' + data.id + '">' +
                                    '<div class="mr-3"></div>' +
                                    '<div class="media-body">' +
                                    (data.v_comments !== null && data.v_comments != '' ? '<div class="media-chat-item">' + nl2br(data.v_comments) + '</div>' : '') +
                                    comment_br +
                                    attachmentHtml +
                                    '<div class="font-size-sm text-muted mt-2">' + data.created_at + '</div>' +
                                    '</div><div class="ml-3"></div>' +
                                    '</li>';
                            $('.order-discussion #chat').append(html);
                            $('.order-discussion #chat').animate({scrollTop: $('.order-discussion #chat').prop("scrollHeight")}, 500);
                        }
                        $('#message_text').val('');
                        $('#msg_send_btn').removeAttr('disabled');
                    }
                },
                error: function (data) {
                    $('#msg_send_btn').removeAttr('disabled');
                }
            });
            $('#chat-message-error').addClass('hide');
        } else {
            $('#message_text').focus();
            $('#msg_send_btn').removeAttr('disabled');
            $('#chat-message-error').removeClass('hide');
        }
    });
    /*$(document).on('click', '.order-image-thumbnail-carousel', function (e) {
     $(".order-thumbnail-popup").empty();
     e.preventDefault();
     // alert();
     var url = SITE_URL + 'order/order-image-carousel-ajax';
     var token = $("#token").val();
     var order_id = $(this).attr('data-id');
     $.ajax({
     type: 'POST',
     url: url,
     data: {_token: token, order_id: order_id},
     success: function (data) {
     if (data != null) {
     if ($('.order-thumbnail-popup').is(':empty')) {
     $(".order-thumbnail-popup").html(data);
     }
     //$(".order-number-popup").modal('show');
     }
     }
     });
     });*/
});
    </script>
    <script type="text/javascript">
        $('#message_text').on('input', function () {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    </script>
    <script>
        $(".place-dropdownMenu .dropLink").click(function () {
            $(this).toggleClass("active");
            $(".dropdownMenubtn-action").slideToggle();
        });
    </script>
    <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/quotations.js"></script>
    <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/orders.js"></script>
    <script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/my-orders.js"></script>
    @stop