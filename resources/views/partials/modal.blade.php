<input type="hidden" name="payment_url" id="payment_url"/>
<input type="hidden" name="this_btn" id="this_btn"/>
<div id="reopen_remark_modal" class="modal" tabindex="-1">
    <?php
    $is_sewout = auth()->guard('web')->user()->is_sewout;
    $is_sewout_mandatory = auth()->guard('web')->user()->is_sewout_mandatory;
    $sewout_payment_later = SEWOUT_PAYMENT_LATER;
    if (auth()->guard('web')->check()) {
        if (isset($is_sewout) && $is_sewout == 1) {
            $sewout_payment_later = getCustomerSewoutPayment(auth()->guard('web')->user()->id);
        }
    }
    ?>
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header header-elements-inline">
                <h6 class="card-title" id="reopen_order_id"><?php echo (isset($record->v_order_id)) ? $record->v_order_id : '' ?> | Request edit </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                    </svg>
                </button>
            </div>
            <div class="header-section"></div>
            <div class="modal-body" id="place-order-page">
                <div class="order-id">
                    <form action="{{ SITE_URL }}order/reopen-order" method="post" id="frmReopenOrderRemark" enctype="multipart/form-data">
                        <input type="hidden" name="order_id" id="order_id" value=""/>
                        <input type="hidden" name="sewout_option_id" id="sewout_option_id" value=""/>
                        <input type="hidden" name="sewout_payment_later" id="sewout_payment_later" value="{{$sewout_payment_later}}"/>
                        <div class="form-group mb-3">
                            <div class="form-group file-input-div">
                                <input type="hidden" name="file_count" id="file_count" value="3"/>
                                <label class="col-form-label">Your Design <span class="text-danger">*</span></label>
                                <span class="form-text text-muted">Please upload upto 2 images showcasing the issue.
                                    <br/>(Upload sewout image to avoid delays)
                                    <br/>Only 5MB file size or less.
                                </span>
                                <div class="design-row model-design-upload">  
                                    <div class="v_design_div" id="v_design_div_1">
                                        <input type="file" class="file-input required-file file_extension" id="v_design_1" name="v_design[]" multiple="multiple" data-key="1" groupid="v_design" data-fouc >
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="file_input_uploaded_files_count" id="file_input_uploaded_files_count" value=""/>
                            <input type="hidden" name="file_input_uploaded_files" id="file_input_uploaded_files" value=""/>
                            <input type="hidden" name="file_input_removed_files" id="file_input_removed_files" value=""/>
                        </div>
                        <div class="sampling_options_div mb-3 hide" style="margin-top: 20px;">

                        </div>
                        <div class="form-group mb-3">
                            <label class="col-form-label">Comment <span class="text-danger">*</span></label>
                            <div class="price-div">
                                <textarea rows="3" class="form-control required" id="t_comments" placeholder="Enter your comment here" name='t_comments'>{{ old('t_comments') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-center w-100">
                            <?php
                            if (isset($is_sewout) && $is_sewout == 1) {
                                $a_hide = '';
                                $btn_hide = 'hide';
                            } else {
                                $a_hide = 'hide';
                                $btn_hide = '';
                            }
                            ?>
                            <a href="{{ SITE_URL.'order/payment-method/request_edit'}}" data-toggle="modal" id="send_reopen_order_remark" data-target="#payment_sewout_modal" class="btn btn-primary w-100 ml-2 pay-now {{$a_hide}} send_reopen_order_remark_a" data-id="" data-for="request_edit">Request edit</a>
                            <button class="btn btn-primary w-100 {{$btn_hide}} send_reopen_order_remark_btn" id="send_reopen_order_remark">Request edit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="cancel_order" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header header-elements-inline">
                <h6 class="card-title" id="reopen_order_id">Cancel order!</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                    </svg>
                </button>
            </div>
            <div class="delete-message text-center">
                <h4>You are about to cancel this order!</h4>
                <p>Are you sure?</p>
                <div class="modal-body">
                    <form class="" id="frmCancelOrderRemark">
                        <div class="form-group">
                            <label class="col-form-label">Remark <span class="text-danger">*</span></label>
                            <div class="price-div mt-1">
                                <textarea rows="3" id="cancel_remark" name="cancel_remark" class="form-control required alphanumericspace" placeholder="Enter your remark here" ></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="footer-section">
                    <button type="button" class="btn btn-outline-danger mr-2 btn-cancel-order" data-url="">Cancel order</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$is_sewout = auth()->guard('web')->user()->is_sewout;
$is_sewout_mandatory = auth()->guard('web')->user()->is_sewout_mandatory;
$sewout_payment_later = SEWOUT_PAYMENT_LATER;
if (auth()->guard('web')->check()) {
    if (isset($is_sewout) && $is_sewout == 1) {
        $sewout_payment_later = getCustomerSewoutPayment(auth()->guard('web')->user()->id);
    }
}
?>
<div id="sewout_order" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message">
                <div class="text-center card-header header-elements-inline">
                    <h6 class="card-title">Convert to Order</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="order_id" id="order_id" value=""/>
                    <input type="hidden" name="sewout_option_id" id="sewout_option_id" value=""/>
                    <input type="hidden" name="is_sewout_mandatory" id="is_sewout_mandatory" value="{{$is_sewout_mandatory}}"/>
                    <input type="hidden" name="sewout_payment_later" id="sewout_payment_later" value="{{$sewout_payment_later}}"/>
                    <div class="form-check form-check-inline mb-3 text-center">
                        <label class="form-check-label">
                            <input type="checkbox" class="form-check-input-styled-primary sewout_check" name="is_sewout" {{ old('is_sewout') == 'On'? 'checked=""' : '' }}>Do you need Sew Out image?
                    </label>
                </div>
                <div class="sampling_options_div hide"></div>
            </div>
            <div class="footer-section">
                <button type="button" class="btn btn-secondary" id='sewout_cancel' data-dismiss="modal">Convert To Order</button>
                <a href="" data-id="" id="" class="btn btn-primary ml-2 pay-now quote_pay_now hide quote_sewout">Place Order</a>
            </div>
        </div>
    </div>
</div>
</div>

<div id="modal_designs" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="header-section">
                <div class="item-number">
                    <h4 class="modal_order_id"></h4>
                    <button type="button" class="close" data-dismiss="modal"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"> <path id="Path_35" data-name="Path 35" d="M10,18a8,8,0,1,1,8-8A8,8,0,0,1,10,18Zm0-1.6A6.4,6.4,0,1,0,3.6,10,6.4,6.4,0,0,0,10,16.4Zm0-7.531,2.262-2.263,1.132,1.132L11.131,10l2.263,2.262-1.132,1.132L10,11.131,7.738,13.394,6.606,12.262,8.869,10,6.606,7.738,7.738,6.606Z" transform="translate(-2 -2)" fill="#637483"/> </svg></button>
                </div>
                <div class="upload-section d-flex">

                    <div class="upload-div modal_sample_file_div">
                        <span><i><svg xmlns="http://www.w3.org/2000/svg" width="14" height="16" viewBox="0 0 14 16"> <path id="Path_272" data-name="Path 272" d="M10.778,10h2.333L10,13.2,6.889,10H9.222V6.8h1.556Zm1.556-6.4H4.556V16.4H15.444V6.8H12.333ZM3,2.794A.785.785,0,0,1,3.777,2h9.334L17,6V17.194a.79.79,0,0,1-.772.806H3.772A.789.789,0,0,1,3,17.206Z" transform="translate(-3 -2)" fill="#186cc3"/> </svg></i>
                            <a href="#" class="modal_sample_file_download">Sample file</a>
                        </span>
                    </div>
                    <div class="upload-div updoad-file ml-3 modal_designer_file_div hide">
                        <div class="dropdown">
                            <button class="dropdown-toggle zip-btn" id="dropdownzipfile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="16" viewBox="0 0 14 16"><path id="Path_272" data-name="Path 272" d="M10.778,10h2.333L10,13.2,6.889,10H9.222V6.8h1.556Zm1.556-6.4H4.556V16.4H15.444V6.8H12.333ZM3,2.794A.785.785,0,0,1,3.777,2h9.334L17,6V17.194a.79.79,0,0,1-.772.806H3.772A.789.789,0,0,1,3,17.206Z" transform="translate(-3 -2)" fill="#186cc3"/></svg>Zip file
                            </button>
                            <div class="dropdown-menu dropdown-menu-left modal_designer_file_menu" aria-labelledby="dropdownzipfile">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="design-model modal_sample_file">

                </div>
                <!--                <div class="design-model two-img">
                                    <div class="image">
                                        <img src="../front/images/lion-image-sample.png">
                                    </div>
                                    <div class="image">
                                        <img src="../front/images/lion-image-sample.png">
                                    </div>
                                </div>-->
            </div>

            <div class="modal-body">
                <div class="count-price modal-price">
                    <div class="count-div">
                        <h5>PRICE</h5>
                        <p class="modal-pay-amount">$15</p>
                    </div>
                    <div class="comment-div d-block hide">
                        <h5>COMMENTS</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. <br> Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
                    </div>
                </div>
                <div class="footer-section">
                    <a href="" id="pay_now_modal"  class="btn btn-primary modal-btn-pay pay-now">Pay Now </a>
                    <a class="btn btn-secondary ml-2 modal-btn-reopen reopen_order" data-toggle="modal" id="reopen_order_modal" data-target="#reopen_remark_modal" data-id="" title="Edit request">Edit request</a>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="chatsupport" class="modal chat-popup" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="chat-support" id="chatsupport">                 
            </div>
        </div>
    </div>
</div>


<!-- Order Thumb Owl Carousel Popup -->

<div id="order-image-thumbnail-carousel-main" class="modal order-image-thumbnail-carousel-main" tabindex="-1">
    <div id="order-image-thumbnail-carousel" class="order-thumbnail-popup">

    </div>
</div>
<!-- Order Thumb Owl Carousel Popup -->

<!-- Order Thumb Owl Carousel Popup -->

<div id="quote-image-thumbnail-carousel-main" class="modal order-image-thumbnail-carousel-main" tabindex="-1">
    <div id="quote-image-thumbnail-carousel" class="quote-thumbnail-popup">

    </div>
</div>
<!-- Order Thumb Owl Carousel Popup -->

<!-- Modal For Quote Updates -->
<div id="updated_quote_details" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header header-elements-inline">
                <h6 class="card-title" id="reopen_order_id">Received quote</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                    </svg>
                </button>
            </div>
            <div class="quote-received-body modal-body p-0 hide" id="div-quote-search-details">
                <div class="loading">Loading&#8230;</div>
            </div>
            <div id="div-quote-details">
            </div>
        </div>
    </div>
</div>

@if(auth()->guard('web')->check())
<div id="confirm_email" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header header-elements-inline">
                <h6 class="card-title" id="reopen_order_id">Verify your details</h6>
                {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                    </svg>
                </button> --}}
            </div>
            <form class="" id="frmConfirmEmail" action="{{SITE_URL}}change-email">
                <div class="delete-message text-center">
                    {{-- <h4>Confirm your email!</h4> --}}
                    {{-- <p>Are you sure?</p> --}}
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="col-form-label"><strong class="mr-2">Name:-</strong><div class="user-name-div"><span class="edit-name-span">{{auth()->guard('web')->user()->v_firstname}} {{auth()->guard('web')->user()->v_lastname}}</span><input type="text" id="name" name="name" class="edit-name-input alphanumericspace hide" placeholder="Name" value="{{auth()->guard('web')->user()->v_firstname}} {{auth()->guard('web')->user()->v_lastname}}" ><a class="edit-name ml-2" id="edit-name" data-id="" href="javascript:;"><i class="fa fa-edit" title="Edit"></i></a><a class="close-name-input ml-2 hide" id="close-name-input" data-id="" href="javascript:;"><i class="fa fa-times"></i></a></div> </label>
                            {{-- <div class="price-div mt-1">
                                <input type="text" rows="1" id="cancel_remark" name="cancel_remark" class="form-control required alphanumericspace" placeholder="Enter your remark here" >
                            </div> --}}
                        </div>
                        <div class="confirm-email-form-group">
                            <label class="col-form-label"><strong class="mr-2">Email:-</strong><div class="user-email-div"><span class="edit-email-span">{{auth()->guard('web')->user()->v_email}}</span> <input type="text" id="email" name="email" class="edit-email-input hide" value="{{auth()->guard('web')->user()->v_email}}" ><a class="edit-email ml-2" id="edit-email" data-id="" href="javascript:;"><i class="fa fa-edit" title="Edit"></i></a><a class="close-email-input ml-2 hide" id="close-email-input" data-id="" href="javascript:;"><i class="fa fa-times"></i></a></div></label>
                            {{-- <div class="price-div mt-1"> --}}


                            {{-- </div> --}}
                        </div>
                    </div>
                    <div class="footer-section mb-3">
                        <button type="submit" id="confirm" class="btn btn-primary">Confirm</button>
                        {{-- <a class="btn btn-secondary ml-2 modal-btn-reopen reopen_order" data-toggle="modal" id="reopen_order_modal" data-target="#reopen_remark_modal" data-id="" title="Edit request">Edit request</a> --}}
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endif