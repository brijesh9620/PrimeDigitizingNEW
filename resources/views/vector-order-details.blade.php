@extends('layouts.main')
@section('content')
<script src="https://js.stripe.com/v3/"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>


<div class="order-title">
    <i class="back"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="11.556" viewBox="0 0 12 11.556"> <path id="Path_489" data-name="Path 489" d="M6.871,9.257H16v1.486H6.871l4.023,3.985-1.06,1.05L4,10,9.833,4.222l1.06,1.05Z" transform="translate(-4 -4.222)" fill="#637483"/> </svg></i>
    MY ORDER / <label>ORDER {{ $record->v_order_id }}</label>
</div>
<div class="content order-bg">
    @include('partials.alert_messages')
    <div class="row">
        <div class="col-12">
            <div class="card sticky-open">
                <div class="card-header header-elements-inline d-flex justify-content-between">
                    <?php
                    $status = '';
                    if ($record->is_delete == 1):
                        $status .= '<span class="badge badge-light canceled"> Canceled </span>';
                    else:
                        if ($record->i_order_status_id == 1) {
                            $status .= '<span class="badge badge-light new"> New Order</span>';
                        } elseif ($record->i_order_status_id == 2 || $record->i_order_status_id == 3 || $record->i_order_status_id == 4 || $record->i_order_status_id == 5 || $record->i_order_status_id == 8) {
                            if ($record->d_reopen_date != null && $record->reopen_remark != '') {
                                if ($record->i_order_status_id == 5 || $record->i_order_status_id == 8) {
                                    $status .= '<span class="badge badge-light"> Edit In-Process </span>';
                                } else {
                                    $status .= '<span class="badge badge-light"> Edit Request Sent </span>';
                                }
                            } else {
                                $status .= '<span class="badge badge-light"> In-Process </span>';
                            }
                        } elseif ($record->i_order_status_id == 6) {
                            if ($record->is_admin_cancelled_reopen == 1) {
                                $status .= '<span class="badge badge-light"> Edit Canceled </span>';
                            } else {
                                $status .= '<span class="badge badge-light"> Ready </span>';
                            }
                        } elseif ($record->i_order_status_id == 7) {
                            if ($record->is_admin_cancelled_reopen == 1) {
                                $status .= '<span class="badge badge-light"><span class="text-success">$</span> Edit Canceled </span>';
                            } else {
                                if ($record->is_paid_order_reopend == 1) {
                                    $status .= '<span class="badge badge-light"><span class="text-success">$</span> Edit Request Sent </span>';
                                } elseif ($record->is_paid_order_reopend == 2) {
                                    $status .= '<span class="badge badge-light"><span class="text-success">$</span> Edit In-Process </span>';
                                } elseif ($record->is_paid_order_reopend == 0) {
                                    $status .= '<span class="badge badge-light"> Paid </span>';
                                }
                            }
                        }
                    endif
                    ?>

                    <div class="header-left">
                        <h5 class="card-title">ORDER {{ $record->v_order_id }} - {{($record->request_type=='Vectors')? 'Vector Art':$record->request_type}}<?php echo $status ?>
                        </h5>
                        <div class="pop-buttons">
                            @if($record->i_designer_id === null && $record->d_reopen_date === null && (!in_array($record->i_order_status_id, [4,5,6,7,8])))
                            <button class="chat-box order-edit-btn" data-url="{{ SITE_URL }}order/edit/{{ $order_id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="15.971" viewBox="0 0 14 15.971"><path id="Path_294" data-name="Path 294" d="M5.655,13.2l7.888-8.111-1.1-1.131L4.556,12.071V13.2ZM6.3,14.8H3V11.408l8.894-9.145a.763.763,0,0,1,1.1,0l2.2,2.262a.816.816,0,0,1,0,1.131ZM3,16.4H17V18H3Z" transform="translate(-3 -2.029)" fill="#186cc3"/></svg>
                                Edit
                            </button>
                            @endif
                            @if(($record->i_order_status_id == '7' && $record->is_paid_order_reopend == 0) || $record->i_order_status_id == '6')
                            <button class="chat-box" data-toggle="modal" data-target="#reopen_remark_modal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path id="Path_493" data-name="Path 493" d="M4.77,3.946A8,8,0,0,1,16.552,14.592L14,10h2.4A6.4,6.4,0,0,0,5.568,5.382l-.8-1.436ZM15.23,16.054A8,8,0,0,1,3.448,5.408L6,10H3.6a6.4,6.4,0,0,0,10.832,4.618Z" transform="translate(-2 -2)" fill="#186cc3"/></svg>Reopen Order
                            </button>
                            @endif
                            <button class="chat-box" data-toggle="modal" data-target="#chatsupport">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path id="Path_292" data-name="Path 292" d="M6.233,17.059,2,18l.941-4.233a8,8,0,1,1,3.292,3.292Zm.232-1.69.522.28a6.4,6.4,0,1,0-2.635-2.636l.279.522-.524,2.358,2.358-.524Z" transform="translate(-2 -2)" fill="#186cc3"/></svg>
                                Chat with support
                            </button>
                            @if($record->is_delete == 0)
                            <button class="chat-box cancel_order" data-toggle="modal" data-target="#cancel_order">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path id="Path_495" data-name="Path 495" d="M5.2,10h9.6V6.8H11.6V3.6H5.2ZM3.6,10V2.8A.8.8,0,0,1,4.4,2h8l4,4v4H18v1.6H2V10Zm-.8,3.2H4.4V18H2.8Zm12.8,0h1.6V18H15.6Zm-3.2,0H14V18H12.4Zm-3.2,0h1.6V18H9.2ZM6,13.2H7.6V18H6Z" transform="translate(-2 -2)" fill="#186cc3"/></svg>Cancel
                            </button>
                            @else
                            <button class="chat-box restore_order" id="restore_order" data-url="{{ SITE_URL }}order/restore/{{ $order_id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path id="Path_495" data-name="Path 495" d="M5.2,10h9.6V6.8H11.6V3.6H5.2ZM3.6,10V2.8A.8.8,0,0,1,4.4,2h8l4,4v4H18v1.6H2V10Zm-.8,3.2H4.4V18H2.8Zm12.8,0h1.6V18H15.6Zm-3.2,0H14V18H12.4Zm-3.2,0h1.6V18H9.2ZM6,13.2H7.6V18H6Z" transform="translate(-2 -2)" fill="#186cc3"/></svg>Restore
                            </button>
                            @endif
                        </div>
                    </div>

                    <div class="header-right">                   
                        <div class="price-div">
                            <?php
                            $needToPay = $record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0);
                            $paidAmount = $record->getPaidAmount();
                            ?>
                            <h5>ORDER PRICE <span>${{ number_format(($needToPay), 2, '.', ',') }}</span></h5>
                        </div>
                        {{--@if((($record->i_order_status_id == '6' && $record->e_allow_without_payment == '0') || $record->e_upfront_payment == '1') && $paidAmount < $needToPay)--}}
                        @if((($record->i_order_status_id == '6') || $record->e_upfront_payment == '1') && $paidAmount < $needToPay)
                        <a href="{{ SITE_URL.'order/payment-method/'. $order_id}}" data-toggle="modal" id="pay_now_{{$order_id}}'" data-target="#payment_method_modal" class="btn btn-secondary pay-now ml-auto">Pay Now ${{ number_format(($needToPay - $paidAmount), 2, '.', ',') }}</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-lg-7">
                    <div class="card">
                        <div class="design-title">
                            <h5>Order Details</h5>
                        </div>
                        <div class="order-path">
                            <?php
                            $log = '';
                            if ($record->i_order_status_id == 1) {
                                $log = 1;
                            } elseif ($record->i_order_status_id == 2 || $record->i_order_status_id == 3 || $record->i_order_status_id == 4 || $record->i_order_status_id == 5 || $record->i_order_status_id == 8) {
                                $log = 2;
                            } elseif ($record->i_order_status_id == 6) {
                                $log = 3;
                            } elseif ($record->i_order_status_id == 7) {
                                if ($record->is_admin_cancelled_reopen == 1) {
                                    $log = 4;
                                } else {
                                    if ($record->is_paid_order_reopend == 1 || $record->is_paid_order_reopend == 2) {
                                        $log = 3;
                                    } elseif ($record->is_paid_order_reopend == 0) {
                                        $log = 4;
                                    }
                                }
                            }
                            ?>
                            <ul>
                                <li class="{{($log>=1)?'active':''}}"><span class="order-logs"><i class="icon"></i>Order placed</span></li>
                                <li class="{{($log>=2)?'active':''}}"><span class="order-logs"><i class="icon"></i>Order in process</span></li>
                                <li class="{{($log>=3)?'active':''}}"><span class="order-logs"><i class="icon"></i>Ready</span></li>
                                <li class="{{($log>=4)?'active':''}}"><span class="order-logs"><i class="icon"></i>Paid</span></li>
                            </ul>
                        </div>
                        <div class="order-detail">
                            <ul>
                                <li>Order ID <span>{{ $record->v_order_id }}</span></li>
                                <li>Order Date <span>{{ date(' j F, Y g:i A', strtotime($order_date)) }}</span></li>

                                <li>Design Name <span>{{ $record->order_detail->v_design_name }}</span></li>
                                <li>Turnaround
                                    <?php
                                    if ($record->order_detail->v_turnaround == '1') {
                                        $turnaround = '<span class="danger">' . $order_option ['turnaround'][$record->order_detail->v_turnaround] . '</span>';
                                    } else if ($record->order_detail->v_turnaround == '2') {
                                        $turnaround = '<span class="success">' . $order_option['turnaround'][$record->order_detail->v_turnaround] . '</span>';
                                    } else {
                                        $turnaround = '<span class="warning">' . $order_option['turnaround'][$record->order_detail->v_turnaround] . '</span>';
                                    }
                                    ?>

                                    {!! $turnaround !!}
                                </li>

                                <li>Application <span>{{ isset($order_option['application'][$record->order_detail->v_application]) ? $order_option['application'][$record->order_detail->v_application] : ''}}</span></li>
                                <li>Order Price <span>${{number_format($record->d_total_price + $record->d_additional_cost - ($record->d_discount_amount !== null ? $record->d_discount_amount : 0),2)}} <a href="#">(Additional cost)</a></span></li>

                                <li>Order Files 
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
                                    @if (intval($record->v_order_id) > LAST_ORDER)
                                    <ul class="file-icon d-block">
                                        @foreach($designs as $index => $design)
                                        <?php
                                        $cnt = ($index >= 1) ? $index : '';
                                        $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                        $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                                        ?>
                                        <li>@if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))
                                            <?php
                                            $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                            $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH.'/'.$design);
                                            if ($file_size >= 1048576)
                                            {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            }
                                            else
                                            {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            ?>
                                            @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                            <div class="image">
                                                <a href="{{$generate_url }}" data-popup="lightbox">
                                                    <img src="{{$generate_url }}" style="width: 25px;"/>
                                                </a>
                                            </div>
                                            <a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a>
                                            @else
                                            <a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a>
                                            @endif
                                            {{'('.$file_size.')'}}
                                            @endif
                                        </li>

                                        @endforeach
                                    </ul>
                                    @else
                                    <ul class="file-icon d-block">
                                        @foreach($designs as $index => $design)
                                        <?php
                                        $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                        ?>
                                        <li>@if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                                            <?php
                                            $generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                                            $download_url = SITE_URL . 'get-exist-image/' . $design;
                                            $file_size = Storage::disk('s3')->size(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design);
                                            if ($file_size >= 1048576)
                                            {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            }
                                            else
                                            {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            ?>
                                            @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                            {{-- <div class="image">
                                                <a href="{{$generate_url }}" data-popup="lightbox">
                                                    <img src="{{$generate_url }}" style="width: 25px;"/>
                                                </a>
                                            </div> --}}
                                            <a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a>
                                            @else
                                            <a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a>
                                            @endif
                                            {{'('.$file_size.')'}}
                                            @endif
                                        </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                    @endif
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card">
                        <div class="design-title">
                            <h5>Design Specifications</h5>
                        </div>
                        <div class="order-detail">
                            <ul>
                                <li>Format <span>{{ isset($order_option['format'][$record->order_detail->v_format]) ? $order_option['format'][$record->order_detail->v_format] : ' - '}}</span></li>
                                <li>Dimensions <span><?php
                                        if ($record->order_detail->d_dimensions_width != null && $record->order_detail->d_dimensions_height == null) {
                                            echo $record->order_detail->d_dimensions_width . ' X ' . $record->order_detail->d_dimensions_width . ' ( Width X Height in ' . $record->order_detail->e_dimensions_type . ')';
                                        } elseif ($record->order_detail->d_dimensions_height != null && $record->order_detail->d_dimensions_width == null) {
                                            echo $record->order_detail->d_dimensions_height . ' X ' . $record->order_detail->d_dimensions_height . ' ( Width X Height in ' . $record->order_detail->e_dimensions_type . ')';
                                        }
                                        ?></span>
                                </li>

                                <li>Background Color <span>{{ $record->order_detail->e_include_background_color }}</span></li>
                                <li>Printing Process <span>{{ (isset($record->order_detail->v_printing_process) && $record->order_detail->v_printing_process!='') ? $record->order_detail->v_printing_process : ' - '}}</span></li>
                                <li>Color <span>{{ ($record->order_detail->v_color!='')?($record->order_detail->v_color == 'Other' ? $record->order_detail->v_other_color : $record->order_detail->v_color):' - ' }}</span></li>
                                <li>Number of colors <span>{{isset($record->order_detail->v_no_of_design_colors) ? $record->order_detail->v_no_of_design_colors : ' - '}}</span></li>
                                <?php
                                $important_note = explode(',', str_replace("'", '', $record->order_detail->v_important_note));
                                if (isset($important_note) & !empty($important_note) && $important_note[0] != ''):
                                    ?>
                                    <li class="w-100">Important Note 
                                        <ul class="notes">
                                            @foreach($important_note as $index => $value)
                                            @if(isset($order_option['importantNote'][$value]))<li class="font-size-lg"> - {{strtolower($order_option['importantNote'][$value])}}</li>
                                            @endif
                                            @endforeach
                                        </ul>
                                    </li>
                                    <?php
                                endif;
                                if ($record->order_detail->t_comments != ''):
                                    ?>
                                    <li>Comments <span>{{ $record->order_detail->t_comments }}</span></li>
                                    <?php
                                endif;
                                ?>

                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    @if ((($record->i_order_status_id == '7' || $record->i_order_status_id == '6') || $record->d_reopen_date !== null) && (((isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '')) && ((isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != ''))))
                    <div class="card slidebar-sticky">
                        <div class="sample-file"> 
                            <h5 class="heading">Files</h5>
                            <?php
                            $Designer_files = [];
                            $Designer_file_Names = [];
                            if (isset($record->design_files->v_designer_file) && $record->design_files->v_designer_file != '') {
                                $Designer_file_Names = json_decode($record->design_files->v_designer_file_name);
                                $Designer_files = json_decode($record->design_files->v_designer_file);
                                if (json_last_error() !== 0) {
                                    $Designer_files[] = $record->design_files->v_designer_file;
                                    $Designer_file_Names[] = $record->design_files->v_designer_file_name;
                                }
                            }
                            $Sample_files = [];
                            $Sample_file_Names = [];
                            if (isset($record->design_files->v_designer_sample_file) && $record->design_files->v_designer_sample_file != '') {
                                $Sample_file_Names = json_decode($record->design_files->v_designer_sample_file_name);
                                $Sample_files = json_decode($record->design_files->v_designer_sample_file);
                                if (json_last_error() !== 0) {
                                    $Sample_files[] = $record->design_files->v_designer_sample_file;
                                    $Sample_file_Names[] = $record->design_files->v_designer_sample_file_name;
                                }
                            }
                            ?>
                            <?php
                            if (intval($record->v_order_id) > LAST_ORDER):
                                ?>
                                <div class="updoad-file">
                                    <?php
                                    if (isset($Sample_files) && !empty($Sample_files)):
                                        foreach ($Sample_files as $index => $Sample_file):
                                            ?>
                                            @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                            <?php
                                            $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Sample_file;
                                            $download_url = SITE_URL . 'get-image/' . $Sample_file . '/' . $Sample_file_Names[0];
                                            ?>
                                            <a href="{{ $download_url }}"><i><svg xmlns="http://www.w3.org/2000/svg" width="14" height="16" viewBox="0 0 14 16"><path id="Path_272" data-name="Path 272" d="M10.778,10h2.333L10,13.2,6.889,10H9.222V6.8h1.556Zm1.556-6.4H4.556V16.4H15.444V6.8H12.333ZM3,2.794A.785.785,0,0,1,3.777,2h9.334L17,6V17.194a.79.79,0,0,1-.772.806H3.772A.789.789,0,0,1,3,17.206Z" transform="translate(-3 -2)" fill="#186cc3"/></svg></i>Sample file
                                            </a>
                                            @endif
                                            <?php
                                        endforeach;
                                    endif;
                                    if (isset($Designer_files) && !empty($Designer_files)):
                                        ?>
                                        <div class="dropdown">
                                            <button class="dropdown-toggle zip-btn" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="16" viewBox="0 0 14 16"><path id="Path_272" data-name="Path 272" d="M10.778,10h2.333L10,13.2,6.889,10H9.222V6.8h1.556Zm1.556-6.4H4.556V16.4H15.444V6.8H12.333ZM3,2.794A.785.785,0,0,1,3.777,2h9.334L17,6V17.194a.79.79,0,0,1-.772.806H3.772A.789.789,0,0,1,3,17.206Z" transform="translate(-3 -2)" fill="#186cc3"/></svg>Zip file
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">
                                                @foreach ($Designer_files as $index => $Designer_file)
                                                <?php
                                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Designer_file;
                                                $download_url = SITE_URL . 'get-image/' . $Designer_file . '/' . $Designer_file_Names[$index];
                                                ?>
                                                @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Designer_file))
                                                <?php
                                                $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH.'/'.$Designer_file);
                                                if ($file_size >= 1048576)
                                                {
                                                    $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                                }
                                                else
                                                {
                                                    $file_size = number_format($file_size / 1024, 2) . ' KB';
                                                }?>
                                                <a class="dropdown-item" href="{{ $download_url }}" download="{{ $download_url }}" >{{($index+1)}}. {{ $Designer_file_Names[$index]}} {{'('.$file_size.')'}}</a>
                                                @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php
                            else:
                                ?>
                                <div class="updoad-file">
                                    <?php
                                    if (isset($Sample_files) && !empty($Sample_files)):
                                        foreach ($Sample_files as $index => $Sample_file):
                                            if ($index == 0):
                                                $Sample_file = str_replace('sample_image_files/', '', $Sample_file);
                                                ?>
                                                @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file))
                                                <?php
                                                $generate_url = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file;
                                                $download_url = SITE_URL . 'get-exist-designer-image/' . $Sample_file . '/' . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file_Names[$index];
                                                ?>
                                                <a href="{{ $download_url }}"><i><svg xmlns="http://www.w3.org/2000/svg" width="14" height="16" viewBox="0 0 14 16"><path id="Path_272" data-name="Path 272" d="M10.778,10h2.333L10,13.2,6.889,10H9.222V6.8h1.556Zm1.556-6.4H4.556V16.4H15.444V6.8H12.333ZM3,2.794A.785.785,0,0,1,3.777,2h9.334L17,6V17.194a.79.79,0,0,1-.772.806H3.772A.789.789,0,0,1,3,17.206Z" transform="translate(-3 -2)" fill="#186cc3"/></svg></i>Sample file
                                                </a>
                                                @endif
                                                <?php
                                            endif;
                                        endforeach;
                                    endif;
                                    if (isset($Designer_files) && !empty($Designer_files)):
                                        ?>
                                        <div class="dropdown">
                                            <button class="dropdown-toggle zip-btn" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="16" viewBox="0 0 14 16"><path id="Path_272" data-name="Path 272" d="M10.778,10h2.333L10,13.2,6.889,10H9.222V6.8h1.556Zm1.556-6.4H4.556V16.4H15.444V6.8H12.333ZM3,2.794A.785.785,0,0,1,3.777,2h9.334L17,6V17.194a.79.79,0,0,1-.772.806H3.772A.789.789,0,0,1,3,17.206Z" transform="translate(-3 -2)" fill="#186cc3"/></svg>Zip file
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-left" aria-labelledby="dropdownzipfile">
                                                @foreach ($Designer_files as $index => $Designer_file)
                                                <?php
                                                $Designer_file = str_replace('designer_files/', '', $Designer_file);
                                                ?>
                                                @if(Storage::disk('s3')->exists(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file))
                                                <?php
                                                $generate_url = S3_URL . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file;
                                                $download_url = SITE_URL . 'get-exist-designer-image/' . $Designer_file . '/' . DESIGNER_FILES_EXIST_PATH . '/' . $Designer_file_Names[$index];
                                                $file_size = Storage::disk('s3')->size(DESIGNER_FILES_EXIST_PATH.'/'.$Designer_file);
                                                if ($file_size >= 1048576)
                                                {
                                                    $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                                }
                                                else
                                                {
                                                    $file_size = number_format($file_size / 1024, 2) . ' KB';
                                                }
                                                ?>
                                                <a class="dropdown-item" href="{{ $download_url }}" download="{{ $download_url }}" >{{($index+1)}}. {{ $Designer_file_Names[$index]}} {{'('.$file_size.')'}}</a>
                                                @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php
                            endif;
                            ?>
                        </div>
                        <?php
                        if (intval($record->v_order_id) > LAST_ORDER):
                            ?>
                            <div class="uplod-imgs">
                                <?php
                                if (isset($Sample_files) && !empty($Sample_files)):
                                    foreach ($Sample_files as $index => $Sample_file):
                                        if ($index <= 1):
                                            ?>
                                            @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$Sample_file))
                                            <?php
                                            $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $Sample_file;
                                            ?>
                                            <div class="file-logo">
                                                <a href="{{ $generate_url }}" data-popup="lightbox"><img src="{{$generate_url}}" width="180px"></a>
                                            </div>
                                            @endif
                                            <?php
                                        endif;
                                    endforeach;
                                endif;
                                ?>
                            </div>
                            <?php
                        else:
                            ?>
                            <div class="uplod-imgs">
                                <?php
                                if (isset($Sample_files) && !empty($Sample_files)):
                                    foreach ($Sample_files as $index => $Sample_file):
                                        if ($index <= 1):
                                            $Sample_file = str_replace('sample_image_files/', '', $Sample_file);
                                            ?>
                                            @if(Storage::disk('s3')->exists(SAMPLE_FILES_EXIST_PATH.'/'.$Sample_file))
                                            <?php
                                            $generate_url = S3_URL . SAMPLE_FILES_EXIST_PATH . '/' . $Sample_file;
                                            ?>
                                            {{-- <div class="file-logo">
                                                <a href="{{ $generate_url }}" data-popup="lightbox"><img src="{{$generate_url}}" width="180px"></a>
                                            </div> --}}
                                            @endif
                                            <?php
                                        endif;
                                    endforeach;
                                endif;
                                ?>
                            </div>
                        <?php
                        endif;
                        ?>
                    </div>
                    @else
                    <div class="card slidebar-sticky">
                        <div class="sample-file"> 
                            <h5 class="heading">Files</h5>
                            <div class="updoad-file">
                                We creating the digitized file for this order
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
<div id="chatsupport" class="modal chat-popup" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="chat-support" id="chatsupport">
                @include('admin.orders.order_discussion', ['from' => 'Front'])                    
            </div>
        </div>
    </div>
</div>

<div id="reopen_remark_modal" class="modal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header header-elements-inline">
                <h6 class="card-title" id="reopen_order_id"><?php // $record->v_order_id ?> | Request edit </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                    </svg>
                </button>
            </div>
            <div class="header-section"></div>
            <div class="modal-body">
                <form action="" method="post" id="frmReopenOrderRemark" enctype="multipart/form-data">
                    <input type="hidden" name="order_id" id="order_id" value="">
                    <div class="form-group mb-3">
                        <div class="form-group file-input-div">
                            <input type="hidden" name="file_count" id="file_count" value="3">

                            <label class="col-form-label">Your Design <span class="text-danger">*</span></label>
                                <span class="form-text text-muted">Please upload upto 2 images showcasing the issue.<br>Only 5MB file size or less.</span>

                                <input type="file" class="file-input required" id="v_design" name="v_design[]" multiple="multiple" data-fouc>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="col-form-label">Comment</label>
                        <div class="price-div">
                            <textarea rows="3" class="form-control required" id="t_comments" placeholder="Enter your comment here" name='t_comments'>{{ old('t_comments') }}</textarea>
                        </div>
                    </div>
                
                    <div class="d-flex flex-wrap justify-content-center w-100"><button class="btn btn-primary w-100" id="send_reopen_order_remark">Request edit</button></div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="cancel_order" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message text-center">
                <h4>You are about to cancel this order!</h4>
                <p>This action can’t be undone.<br>Are you sure?</p>
                <div class="modal-body">
                    <form class="" id="frmCancelOrderRemark">
                        <div class="form-group">
                            <label class="col-form-label">Remark</label>
                            <div class="price-div mt-1">
                                <textarea rows="3" id="cancel_remark" name="cancel_remark" class="form-control required" placeholder="Enter your remark here" ></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="footer-section">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Dismiss</button>
                    <button type="button" class="btn btn-outline-danger ml-2 btn-cancel-order" data-url="{{ SITE_URL }}order/cancel/{{ $order_id }}">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="canceled_sucessfully" class="modal pay-alert">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-body">
                <div class="popup-detail">
                    <div class="body-content">
                        <div class="logo-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="38" height="45" viewBox="0 0 38 45"><path id="Path_344" data-name="Path 344" d="M11.444,16V11.714a10.557,10.557,0,1,1,21.111,0V16h6.333A2.127,2.127,0,0,1,41,18.143V43.857A2.127,2.127,0,0,1,38.889,46H5.111A2.127,2.127,0,0,1,3,43.857V18.143A2.127,2.127,0,0,1,5.111,16Zm0,4.286H7.222V41.714H36.778V20.286H32.556v4.286H28.333V20.286H15.667v4.286H11.444ZM15.667,16H28.333V11.714a6.334,6.334,0,1,0-12.667,0Z" transform="translate(-3 -1)" fill="#7f9b20"/></svg>
                        </div>
                        <p>Order Canceled Successfully</p>
                    </div>
                    <div class="close-i">
                        <button type="button" class="close" data-dismiss="modal"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"> <path id="Path_35" data-name="Path 35" d="M10,18a8,8,0,1,1,8-8A8,8,0,0,1,10,18Zm0-1.6A6.4,6.4,0,1,0,3.6,10,6.4,6.4,0,0,0,10,16.4Zm0-7.531,2.262-2.263,1.132,1.132L11.131,10l2.263,2.262-1.132,1.132L10,11.131,7.738,13.394,6.606,12.262,8.869,10,6.606,7.738,7.738,6.606Z" transform="translate(-2 -2)" fill="#637483"/> </svg></button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<script>
var attachmentFiles = [];
$(document).ready(function () {
// $('.order-discussion #chat').animate({ scrollTop: $('.order-discussion #chat').prop("scrollHeight")}, 500);

    $('#msg_send_btn').click(function (e) {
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
                                $.each(data.attachments, function (index, val) {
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
                                });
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

        } else {
            $('#message_text').focus();
            $('#msg_send_btn').removeAttr('disabled');
        }
    });
});
</script>
<script type="text/javascript" src="{{FRONT_ASSET_URL}}js/custom_pages/orders.js"></script>
@stop
