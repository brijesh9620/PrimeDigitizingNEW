<?php use \App\Http\Controllers\Controller; ?>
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
                        <li class="amount-due">Amount paid: {{ ($record->d_total_price > 0) ? '$'.number_format($record->d_total_price, 2, '.', ',') : 'FREE' }}</li>
                        <li class="invoicexs"><a class="btn btn-light" href="{{SITE_URL}}invoice/{{$order_id}}" target="_blank">Invoice</a></li>

                        <li class="place-dropdownMenu d-block d-sm-none ">
                            <a class="btn dropLink btn-light" href="javascript:void(0);">Action<svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"></path></svg></a>
                            <ul class="dropdownMenubtn-action dropLinkMenu clearfix">
                                <li class="invoice"><a class="btn btn-light" href="{{SITE_URL}}invoice/{{$order_id}}" target="_blank">Invoice</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="content-inner">
        <div class="row">
            <div class="col-12 col-sm-11 offset-sm-1 col-lg-8">
                <div class="order-detail-penal cart-detail-panel">
                    <div class="order-detail scrollbar-inner">
                        <div class="order-header clearfix">
                            <div class="cart-page m-0">
                                <?php
                                $orderDetail = [];
                                if(isset($record->order_detail->design_order_detail) && $record->order_detail->design_order_detail != '') {
                                    $orderDetail = json_decode($record->order_detail->design_order_detail);
                                    if (json_last_error() !== 0) {
                                        $orderDetail[] = $record->order_detail->design_order_detail;
                                    }
                                }
                                ?>
                                @if(isset($orderDetail) && !empty($orderDetail))
                                    @foreach ($orderDetail as $key => $order)
                                        <div class="cart-item clearfix">
                                            <div class="cart-item-inner clearfix">
                                                <!-- Cart Image -->
                                                <?php
                                                $v_image = [];
                                                if (isset($order->design) && $order->design != '') {
                                                    $v_image = json_decode($order->design);
                                                    if (json_last_error() !== 0) {
                                                        $v_image[] = $order->design;
                                                    }
                                                }
                                                ?>
                                                @if(isset($v_image) && !empty($v_image))
                                                    @foreach($v_image as $index1 => $image)
                                                        @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                                                            <?php
                                                            $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'design');
                                                            ?>
                                                            @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                                                <div class="cart-image float-left">
                                                                    <a href="#" class="order-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $order_id }}">
                                                                        <img class="img-fluid" src="{{$generate_url}}" width="130" alt="" />
                                                                    </a>
                                                                </div>
                                                            @else
                                                                
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
                                                <!-- End Cart Image -->

                                                <!-- Cart Content -->
                                                <div class="cart-content clearfix">
                                                    <div class="leftside">
                                                        <h4>{{ucwords($order->design_name)}}</h4>
                                                        <ul>
                                                            <?php
                                                            $d_dimensions_type = "";
                                                            $d_dimensions_width = "";
                                                            if ($order->dimensions_height != '') {
                                                                $d_dimensions_type = "Height";
                                                                $d_dimensions_width = $order->dimensions_height;
                                                            } else {
                                                                $d_dimensions_type = "Width";
                                                                $d_dimensions_width = $order->dimensions_width;
                                                            }
                                                            ?>
                                                            <li>Design Type: {{$order->design_type}}</li>
                                                            <li>Size: {{$d_dimensions_width .' '. $order->dimensions_type .'|'. $d_dimensions_type}}</li>
                                                            @if($order->stitch_count != '')
                                                                <li>Stich Count: {{$order->stitch_count}}</li>
                                                            @endif
                                                            @if($order->file_type != '')
                                                                <li>File type: {{$order->file_type}}</li>
                                                            @endif
                                                            <li>{{$order->is_free == '1' ? 'Free' : ($order->discount_price == '' ? "$".($order->price - ($order->coupon_amount != null ? $order->coupon_amount : 0)) : "$".$order->discount_price)}}</li>
                                                        </ul>
                                                    </div>
                                                    <div class="rightside download_btn_right">
                                                        <div class="price text-right">
                                                            <?php
                                                            $digitizedFile = [];
                                                            $digitizedFileName = [];
                                                            if(isset($order->digitizedFile) && $order->digitizedFile != '') {
                                                                $digitizedFile = json_decode($order->digitizedFile);
                                                                $digitizedFileName = json_decode($order->digitizedFileName);
                                                                if (json_last_error() !== 0) {
                                                                    $digitizedFile[] = $order->digitizedFile;
                                                                    $digitizedFileName[] = $order->digitizedFileName;
                                                                }
                                                            }
                                                            ?>
                                                            @if(isset($digitizedFile) && !empty($digitizedFile)) 
                                                                @if(count($digitizedFile) == 1)
                                                                    @if(Storage::disk('s3')->exists(DESIGN_PATH.'/'.$digitizedFile[0]))
                                                                        <?php
                                                                        $file_ext = strtolower(pathinfo($digitizedFile[0], PATHINFO_EXTENSION));
                                                                        $filename = $digitizedFileName[0];
                                                                        $download_url = SITE_URL . 'get-design-image/'. $digitizedFile[0] . '/' . $filename . '/' . $record->v_order_id;
                                                                        ?><a href="{{ $download_url }}" download="{{ $download_url }} " class="btn btn-primary card_download_btn">Download</a>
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
                                                                            $download_url = SITE_URL . 'get-design-image/' . $digitized . '/' . $filename . '/' .$record->v_order_id;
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
                                                                            <a class="dropdown-item" href="{{ $download_url }}" download="{{ $download_url }} " >{{ ($index3+1) }} . {{ $filename }} ({{ $file_size }})</a>
                                                                            @endif
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Cart Content -->
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-11 offset-sm-1 col-lg-4">
                <?php
                if ($record->e_request_type == 'Place Order') {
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