<?php

use Hashids\Hashids;
use \App\Http\Controllers\Controller;
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invoice Report</title>
        
        <link href="//fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,800;1,700&display=swap" rel="stylesheet">
        
        <style type="text/css">
            
            @import url('//fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;0,700;0,800;1,300;1,400;1,600;1,700;1,800&display=swap');

            *, ::after, ::before { box-sizing: border-box; }
            body { font-family:'Open Sans', sans-serif; padding: 0px; margin: 0px; }
            table { border-collapse: collapse; border-spacing: 0px; }
            ul { list-style-type: none; padding: 0px; margin: 0px;}           
            /* @page { sheet-size: A4; } */
            
        </style>
    </head>
    <body style="padding: 0; margin: 0;border: none;background: #fff;white-space: normal;word-wrap: anywhere;">
        <div style="font-family:'Open Sans', sans-serif;position: relative;width: 100%; max-width: 100%; height: 100%; min-height: 100%;margin: 0 auto;background-color:#fff;color: #000000;padding: 0 0 0;border: none;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;">
            <table cellspacing="0" cellpadding="0" width="" align="left" style="font-family:'Open Sans', sans-serif;border-collapse: collapse;border-spacing: 0px;border-style: outset;table-layout: inherit;border: none;background-color:#fff;color: #000000;margin: 0;padding: 0;">
                <tbody>
                    <tr>
                        <td align="left" valign="top" style="padding: 0 0 16px;vertical-align: middle;">
                            <div style="display: table;width: 100%;">
                                <span style="font-family:'Open Sans', sans-serif;display: table-cell;vertical-align: middle;border: none;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;text-align: left;letter-spacing: 0.32px;color: #000000;padding: 0 0;margin: 0;">{{ date('m/d/Y', strtotime(Controller::getTime('now'))) }}</span>
                                <span style="font-family:'Open Sans', sans-serif;display: table-cell;vertical-align: middle;border: none;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;text-align: left;letter-spacing: 0.32px;color: #000000;padding: 0 0 0 42px;margin: 0;">INVOICE - PRIME DIGITIZING</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" valign="top" style="padding: 0 0 12px;vertical-align: middle;">
                            <div style="display: table;width: 100%;">
                                <span style="font-family:'Open Sans', sans-serif;display: table-cell;vertical-align: middle;border: none;font-style: normal;font-weight: normal;padding: 0 0;width: 99px;margin: 0;">
                                    <img style="vertical-align: middle;border: none;display: block;font-style: normal;font-weight: normal;width: 99px;padding: 0;margin: 0;" src="data:image/png;base64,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">
                                </span>
                                <!-- <span style="display: table-cell;vertical-align: middle;border: none;font-style: normal;font-weight: normal;font-size: 16px;line-height: 16px;text-align: left;letter-spacing: 0.32px;color: #000000;padding: 0 0 0 8px;margin: 0;">Prime Digitizing</span> -->
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" valign="top" style="font-family:'Open Sans', sans-serif;border: none;padding:0 0 5px;font-style: normal;font-weight: normal;font-size: 14px;line-height: 20px;letter-spacing: 0.16px;color: #000000;margin: 0;">{{$report->invoice_id}}</td>
                    </tr>
                    <tr>
                        <td align="left" valign="top" style="font-family:'Open Sans', sans-serif;border: none;padding:0 0 16px;font-style: normal;font-weight: normal;font-size: 14px;line-height: 20px;letter-spacing: 0.16px;color: #000000;margin: 0;">{{ date('m/d/Y', strtotime(Controller::getTime('now'))) }}</td>
                    </tr>
                </tbody>
            </table>
            <table cellspacing="0" cellpadding="0" width="60%" align="left" style="font-family:'Open Sans', sans-serif;border-collapse: collapse;border-spacing: 0;table-layout: inherit;background-color:#fff;color: #000000;margin: 0;padding: 0;">
                <tbody>
                    <tr>
                        <th align="left" valign="top" style="font-family:'Open Sans', sans-serif;padding:0 0 4px;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0;">Sold To</th>
                    </tr>
                    <tr>
                        <td align="left" valign="top" style="padding:0;">
                            <span style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;display: block;padding: 0 0 4px;margin: 0;">{{ucwords($customer['v_firstname']) . ' ' . ucwords($customer['v_lastname'])}}</span>
                            <span style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;display: block;padding: 0 0 4px;margin: 0;">Member ID: {{$customer['v_cust_id']}}</span>
                            <span style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;display: block;padding: 0 0 4px;margin: 0;">
                                <?php
                                $data = explode("$$", $customer['v_address_line_1']);
                                $v_address_line_1 = '';
                                $v_address_line_2 = '';
                                $v_city = '';
                                $v_state = '';
                                $v_zipcode = '';
                                if (count($data) > 1) {
                                    $v_address_line_1 = $data[0];
                                    $v_address_line_2 = ($data[1] ? ' ' . $data[1] : '');
                                    $v_city = ($data[2] ? ', ' . $data[2] : '');
                                    $v_state = ($data[3] ? ', ' . $data[3] : '');
                                    $v_zipcode = ($data[4] ? ' - ' . $data[4] : '');
                                }
                                ?>
                                {{$v_address_line_1}}{{$v_address_line_2}}{{$v_city}}{{$v_zipcode}}{{$v_state}}
                            </span>
                            <span style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;display: block;padding: 0 0 4px;margin: 0;">{{$customer['v_phone']}}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table cellspacing="0" cellpadding="0" width="" align="left" style="font-family:'Open Sans', sans-serif;border-collapse: collapse;border-spacing: 0;table-layout: inherit;background-color:#fff;color: #000000;margin: 0;padding: 0;width: 100%;">
                <tbody>
                    <tr>
                        <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 14px;line-height: 20px;letter-spacing: 0.16px;color: #000000;margin: 0;padding: 32px 0 8px;">Order details</td>
                    </tr>
                </tbody>
            </table>
            <table cellspacing="0" cellpadding="0" width="" align="left" style="font-family:'Open Sans', sans-serif;border-collapse: collapse;border-spacing: 0;table-layout: inherit;background-color:#fff;color: #000000;margin: 0;padding: 0;width: 100%;">
                <thead>
                    <tr>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px 0;border-bottom: 2px solid #000000;text-align: left;vertical-align: bottom;">#</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px;border-bottom: 2px solid #000000;text-align: left;vertical-align: bottom;">Design</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px;border-bottom: 2px solid #000000;text-align: left;vertical-align: bottom;">Name</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px 10px;border-bottom: 2px solid #000000;text-align: left;vertical-align: bottom;">Order Date</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px 10px;border-bottom: 2px solid #000000;text-align: left;vertical-align: bottom;">Type</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px 10px;border-bottom: 2px solid #000000;text-align: left;vertical-align: bottom;">Turnaround</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px;border-bottom: 2px solid #000000;text-align: right;vertical-align: bottom;">Price</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px;border-bottom: 2px solid #000000;text-align: left;vertical-align: bottom;">Paid / Unpaid</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px;border-bottom: 2px solid #000000;text-align: left;vertical-align: bottom;">Invoice Number</th>
                        <!-- <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px;border-bottom: 2px solid #000000;text-align: left;vertical-align: bottom;">Order Number</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px 10px;border-bottom: 2px solid #000000;text-align: right;vertical-align: bottom;">Additional price</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px 10px;border-bottom: 2px solid #000000;text-align: right;vertical-align: bottom;">SewOut price</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 0 4px 4px;border-bottom: 2px solid #000000;text-align: right;vertical-align: bottom;">Total price</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    $subtotal = 0;
                    $promotional_saving = 0;
                    $total = 0;
                    $amount_due = 0;
                    foreach ($record as $key => $val) {
                        $i = $i + 1;
                        $subtotal = $subtotal + $val['d_total_price'] + $val['d_additional_cost'] + (($val['is_sewout'] == 1 && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0 );
                        $promotional_saving = $promotional_saving + ($val['d_discount_amount'] ? $val['d_discount_amount'] : 0 );
                        $total = $total + $val['d_total_price'] - $val['d_discount_amount'] + (($val['is_sewout'] == 1 && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0 );
                        $amount_due = $amount_due + (($val['d_total_price'] + $val['d_additional_cost'] - $val['d_discount_amount']) + (($val['is_sewout'] == 1 && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0 ));
                        ?>
                        @if($val['is_cart_order'] == '1')
                            <?php
                                $orderDetail = [];
                                if(isset($val['order_detail']['design_order_detail']) && $val['order_detail']['design_order_detail'] != '') {
                                    $orderDetail = json_decode($val['order_detail']['design_order_detail']);
                                    if (json_last_error() !== 0) {
                                        $orderDetail[] = $val['order_detail']['design_order_detail'];
                                    }
                                }
                            ?>
                        @endif
                        <tr>
                            <td style="font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding: 4px 4px 4px 0;vertical-align: middle;">{{$i}}</td>
                            <td style="vertical-align: middle;padding: 4px;width: 40px;">
                                @if($val['is_cart_order'] == '1')   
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
                                                if(in_array($file_ext, ['jpeg','jpg', 'png'])) {
                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'design');
                                                } else {
                                                    $generate_url = DEFAULT_IMAGE;
                                                }
                                                ?>
                                                @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                                    <img id="image0" src="{{ $generate_url }}" width="40" height="40"/>
                                                @else
                                                    <img id="image0" src="{{ DEFAULT_IMAGE }}" width="40" height="40"/>
                                                @endif
                                            @endif
                                        @endforeach
                                    @endif
                                @else
                                    <?php
                                    $designs = [];
                                    $convert_designs = [];
                                    $resize_designs = [];
                                    if ($val['order_detail']['v_design'] !== null && $val['order_detail']['v_design'] != '') {
                                        $designs = json_decode($val['order_detail']['v_design']);
                                        $convert_designs = json_decode($val['order_detail']['v_design_converted_file']);
                                        $resize_designs = json_decode($val['order_detail']['v_resize_design_file']);
                                        if (json_last_error() !== 0) {
                                            $designs[] = $val['order_detail']['v_design'];
                                            $resize_designs[] = $val['order_detail']['v_resize_design_file'];
                                            $convert_designs[] = $val['order_detail']['v_design_converted_file'];
                                        }
                                    }
                                    ?>
                                    @if(isset($designs) && !empty($designs))
                                        @if (intval($val['v_order_id']) > LAST_ORDER)
                                            @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$designs['0']))
                                                <?php
                                                $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $designs['0']);
                                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                ?>
                                                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                    <?php
                                                    if(empty($resize_designs)) {
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0']);
                                                    } else {
                                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($resize_designs['0'], 'resize');
                                                    }
                                                    ?>
                                                    <img style="vertical-align: middle;max-width: 35px;max-height: 35px;object-fit: contain;padding: 4px 0 0;" id="image0" src="{{ $generate_url }}" width="35" height="35" />
                                                @else
                                                    <img style="vertical-align: middle;max-width: 35px;max-height: 35px;object-fit: contain;padding: 4px 0 0;" id="image0" src="{{ DEFAULT_IMAGE }}" width="35" height="35" />
                                                @endif
                                            @endif
                                        @else
                                            @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$designs['0']))
                                                <?php
                                                $file_size = Storage::disk('s3')->size(CUSTOMER_DESIGNS_EXIST_PATH . '/' . $designs['0']);
                                                $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                //$download_url = SITE_URL . 'get-image/' . $designs['0'] . '/' . $filename;
                                                ?>
                                                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                    <?php
                                                    $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($designs['0'], 'exists');
                                                    ?>
                                                    @if($val['v_order_id'] > LAST_OLD_ORDER)
                                                    <img id="image0" src="{{ $generate_url }}" width="48" height="48" style="max-width: 48px;max-height: 48px;padding: 4px 0 0;"/>
                                                    @endif
                                                @else
                                                    <img id="image0" src="{{ DEFAULT_IMAGE }}" width="48" height="48" style="max-width: 48px;max-height: 48px;padding: 4px 0 0;"/>
                                                @endif
                                            @endif
                                        @endif
                                    @else
                                    <img style="vertical-align: middle;max-width: 35px;max-height: 35px;object-fit: contain;padding: 4px 0 0;" id="image0" src="{{ DEFAULT_IMAGE }}" width="35" height="35" />
                                    @endif
                                @endif
                            </td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding: 4px;vertical-align: middle;max-width:80px;min-width:80px;width:80px;">{{ ( $val['is_cart_order'] == 1 ? ((count($orderDetail) > 1) ? MULTIPLE_DESIGNS : $orderDetail['0']->design_name) :ucwords($val['order_detail']['v_design_name'])) }}</td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding: 4px;vertical-align: middle;white-space: nowrap;">{{ date('m/d/Y', strtotime(Controller::getTime($val['created_at']))) }}</td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding: 4px;vertical-align: middle;white-space: nowrap;">{{ $val['is_cart_order'] == 1 ? '-' : $val['request_type'] }}</td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding: 4px;vertical-align: middle;white-space: nowrap;">{{ ($val['is_cart_order'] == 1 ? '-' : $order_option['turnaround'][$val['order_detail']['v_turnaround']] ) }}</td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: right;margin: 0;padding: 4px 0 4px 4px;vertical-align: middle;">${{number_format($val['d_total_price'] + $val['d_additional_cost'] + (($val['is_sewout'] == 1 && $val['is_sewout_mandatory'] == '0') ? $val['sewout_price'] : 0 ), 2, '.', ',')}}</td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding: 4px;vertical-align: middle;">{{ (($val['i_order_status_id'] == '7') ? 'Paid' : 'Unpaid' ) }}</td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding: 4px;vertical-align: middle;">{{($val['v_invoice_id'] != '') ? $val['v_invoice_id'] : 'INV-'.substr( auth()->guard('web')->user()->v_cust_id, -3 ).$val['v_order_id'] }}</td>
                            
                            <!-- <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding: 4px;vertical-align: middle;">{{$val['v_order_id']}}</td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: right;margin: 0;padding: 4px;vertical-align: middle;">${{$val['d_total_price']}}</td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: right;margin: 0;padding: 4px;vertical-align: middle;">{{($val['d_additional_cost'] ? '$'.$val['d_additional_cost'] : '-' )}}</td>
                            <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 11px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: right;margin: 0;padding: 4px;vertical-align: middle;">{{(($val['is_sewout'] == 1) ? '$'.number_format($val['sewout_price'], 2, '.', ',') : '-' )}}</td> -->
                            
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
            <table cellspacing="0" cellpadding="0" width="100%" align="right" style="font-family:'Open Sans', sans-serif;table-layout: fixed;width: 100%;border-collapse: collapse;border-spacing: 0;table-layout: inherit;background-color:#fff;color: #000000;margin: 0;padding: 32px 0 0;">
                <tbody>
                    <tr>
                        <th align="left" width="85%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;vertical-align: middle;padding: 0 35px 4px 0;padding-left: 80%;white-space: nowrap;margin: 0;text-align: left;">Subtotal</th>
                        <td align="right" width="15%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0;padding: 0 0 4px;vertical-align: middle;text-align: right;">${{number_format($subtotal, 2, '.', ',')}}</td>
                    </tr>
                    <tr>
                        <th align="left" width="85%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;vertical-align: middle;padding: 0 35px 4px 0;padding-left: 80%;white-space: nowrap;margin: 0;text-align: left;">Promotional savings</th>
                        <td align="right" width="15%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0;padding: 0 0 4px;vertical-align: middle;text-align: right;">{{($promotional_saving ? '-$'.number_format($promotional_saving, 2, '.', ',') : '-' )}}</td>
                    </tr>
                    <tr>
                        <th align="left" width="85%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;vertical-align: middle;padding: 0 35px 4px 0;padding-left: 80%;white-space: nowrap;margin: 0;text-align: left;">Total</th>
                        <td align="right" width="15%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0;padding: 0 0 4px;vertical-align: middle;text-align: right;">${{number_format($total, 2, '.', ',')}}</td>
                    </tr>
                    <tr>
                        <th align="left" width="85%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;vertical-align: middle;padding: 0 35px 4px 0;padding-left: 80%;white-space: nowrap;margin: 0;text-align: left;">Amount paid</th>
                        <td align="right" width="15%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0;padding: 0 0 4px;vertical-align: middle;text-align: right;">${{number_format($paidAmount, 2, '.', ',')}}</td>
                    </tr>
                    <tr>
                        <th align="left" width="85%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;vertical-align: middle;padding: 0 35px 0 0;padding-left: 80%;white-space: nowrap;margin: 0;text-align: left;">Amount due</th>
                        <td align="right" width="15%" style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0;padding: 0;vertical-align: middle;text-align: right;"><strong style="font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;">${{number_format((($subtotal - $promotional_saving) - $paidAmount), 2, '.', ',')}}</strong></td>
                    </tr>
                </tbody>
            </table>
            @if(isset($payment) && !empty($payment))
            <table cellspacing="0" cellpadding="0" width="" align="left" style="font-family:'Open Sans', sans-serif;border-collapse: collapse;border-spacing: 0;table-layout: inherit;background-color:#fff;color: #000000;margin: 0;padding: 0;width: 100%;">
                <tbody>
                    <tr>
                        <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 14px;line-height: 20px;letter-spacing: 0.16px;color: #000000;margin: 0;padding: 32px 0 8px;">Payment details</td>
                    </tr>
                </tbody>
            </table>
            <table cellspacing="0" cellpadding="0" width="" align="left" style="font-family:'Open Sans', sans-serif;border-collapse: collapse;border-spacing: 0;table-layout: inherit;background-color:#fff;color: #000000;margin: 0;padding: 0;width: 100%;">
                <thead>
                    <tr>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px 0;border-bottom: 2px solid #000000;text-align: left;">Payment date</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px 32px;border-bottom: 2px solid #000000;text-align: left;">Payment ID</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 4px 4px 32px;border-bottom: 2px solid #000000;text-align: left;">Payment Method</th>
                        <th style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;margin: 0; padding: 0 0 4px 4px;border-bottom: 2px solid #000000;text-align: right;">Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($payment) && !empty($payment))
                    @foreach ($record as $key => $val)
                    @foreach($val['order_payment_transaction'] as $key => $value)
                    <tr>
                        <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding:4px 4px 4px 0;vertical-align: middle;">{{ date('d-m-Y', strtotime(Controller::getTime($value['created_at']))) }}</td>
                        <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding:4px 4px 4px 32px;vertical-align: middle;">{{$value['v_payment_id']}}</td>
                        <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: left;margin: 0;padding:4px 4px 4px 32px;vertical-align: middle;">{{(strtolower($value['e_payment_method']) == 'stripe') ? $payment[$key]['card']['brand'].' '. 'XXXXXXXXXXXX'.$payment[$key]['card']['last4'] : $value['e_payment_method']}}</td>
                        <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;text-align: right;margin: 0;padding:4px 0 4px 4px;vertical-align: middle;">${{$value['v_transaction_amount']}}</td>
                    </tr>
                    @endforeach
                    @endforeach
                    @endif
                </tbody>
            </table>
            @endif
            <table cellspacing="0" cellpadding="0" width="" align="left" style="font-family:'Open Sans', sans-serif;border-collapse: collapse;border-spacing: 0;table-layout: inherit;background-color:#fff;color: #000000;margin: 0;padding: 0;width: 100%;position: absolute;bottom: 10px;left: 0;right: 0;">
                <tbody>
                    <tr>
                        <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;text-decoration: underline;color: #000000;padding-left: 0;text-align: left;">Prime  Digitizing</td>
                        <td style="font-family:'Open Sans', sans-serif;font-style: normal;font-weight: normal;font-size: 12px;line-height: 16px;letter-spacing: 0.32px;color: #000000;padding-right: 0;text-align: right;">1/1</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </body>
</html>