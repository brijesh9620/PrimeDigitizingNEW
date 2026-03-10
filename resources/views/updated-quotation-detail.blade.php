<?php

use Hashids\Hashids;
use \App\Http\Controllers\Controller;

$hashids = new Hashids();
?>
<div class="modal-body p-0">
    <div class="updated-order-table scrollbar-inner table-responsive" id="quotation_detail_table">
        <table class="table">
            <thead>
                <tr role="row" class="heading">
                    <th>
                        Image
                    </th>
                    <th >
                        Quotation Amount
                    </th>
                    <th >
                        Stitch Count
                    </th>
                    <th >
                        Comments
                    </th>
                </tr>
            </thead>
            <tbody>
                @if(isset($record) && !empty($record))
                <tr>
                    <td>
                        <?php
                        $designs = [];
                        if ($record->order_detail->quotation_images !== null && $record->order_detail->quotation_images != '') {
                            $designs = json_decode($record->order_detail->quotation_images);
                            if (json_last_error() !== 0) {
                                $designs[] = $record->order_detail->quotation_images;
                            }
                        }
                        ?>
                        @if(isset($designs) && !empty($designs))
                        @foreach($designs as $index => $design)
                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))
                        <?php
                        $download_url = '';
                        $cnt = ($index >= 1) ? $index : '';
                        $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                        $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                        $file_ext = strtolower(pathinfo($designs['0'], PATHINFO_EXTENSION));
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                        $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                        ?>
                        @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                        <div class="d-flex align-items-center mb-2">
                            <a href="#" class="quote-image-thumbnail-carousel" data-toggle="modal" data-target="#order-image-thumbnail-carousel-main" data-id="{{ $hashids->encode($record->v_order_id) }}">
                            <img src="{{  $generate_url }}" class="quote_image" />
                            </a>
                            <!--<span class="file-name"><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>-->
                        </div>
                        @else
                        <!--<p class="file-name-text"><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></p>-->
                        @endif
                        @endif
                        @endforeach
                        @endif
                    </td>
                    <td><span class="row-type ml-2">${{ $record->order_detail->quotation_cost }}</span></td>
                    <td><span class="row-type">{{ $record->order_detail->stitch_count }}</span></td>
                    <td style="text-align: left !important"><span class="row-type">{{ $record->order_detail->quotation_description }}</span></td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
    @if(isset($record) && !empty($record))
    @if($record->app_sewout_price == 0)
    <a href="<?php echo SITE_URL . 'quote-generate-as-order/' . $hashids->encode($record->v_order_id) ?>" class="btn btn-primary">Convert to Order</a>
    @else 
    <input type="hidden" class="form-check-input-styled-primary sewout_paid" name="sewout_paid" />
    <a href="javascript: void(0);" payment-url=" <?php echo SITE_URL . 'order/payment-method/' . $hashids->encode($record->id) ?>" data-id="{{ $hashids->encode($record->id) }}" data-href="<?php echo SITE_URL . 'quote-generate-as-order/' . $hashids->encode($record->v_order_id) ?>" class="btn btn-primary generate_as_order my_quote_convert" data-requestType="{{ $record->request_type }}" payment-amt="{{$record->sewout_price}}">Convert to Order</a>
    @endif
    @endif
</div>