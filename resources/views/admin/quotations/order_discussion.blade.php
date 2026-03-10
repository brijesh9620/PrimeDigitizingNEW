<?php

use \App\Http\Controllers\Controller; ?>
@if ($from == 'Front')
<div class="timeline-row">
    <div class="timeline-icon">
        <div class="bg-info-400">
            <i class="icon-comment-discussion"></i>
        </div>
    </div>
    <div class="chat-box-div">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Chat with support</h6>
        </div>

        <div class="card-body order-discussion">
            <ul class="media-list media-chat media-chat-scrollable" id="chat">
                <?php
                $last_message_id = '';
                $order_comments = $record->order_comments->where('e_page', 'Quote');
                $cntindex = 0;
                ?>
                @foreach($order_comments as $in => $value)
                <?php
                $messageClass = $value->i_customer_id !== null ? 'media-chat-item-reverse' : '';
                $messageName = $value->i_customer_id == null ? 'Support' : 'Customer';
                $last_message_id = $value->id;
                ?>

                <li class="media {{$messageClass}} {{($value->comment_for == 'Customer' && $value->i_adminuser_id != null && $value->e_read == '0') ? 'unread' : ''}}" id="order-comment-{{ $value->id }}">
                    <?php
                    $attachments = [];
                    $attachments_name = [];
                    if ($value->v_attachments !== null && $value->v_attachments != '') {
                        $attachments = json_decode($value->v_attachments);
                        $attachments_name = json_decode($value->v_attachment_name);
                    }
                    ?>
                    <div class="mr-1">
                    </div>
                    <div class="media-body">
                        @if(trim($value->v_comments) != '')
                        <div class="media-chat-item">{!! $value->v_comments !!}</div>
                        @if(trim($value->v_comments) != '' && count($attachments) > 0 )
                        <br/>
                        @endif
                        @endif
                        @if(count($attachments) > 0)
                        @if(intval($record->v_order_id) > LAST_ORDER)
                        <?php $cntindex = $cntindex + 1 ?>
                        <div class="media-chat-item attachments mt-1">
                            @foreach($attachments as $index => $design)
                            <?php
                            $nameArr = explode(".", $design);
                            if (count($nameArr) > 1 && Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                if ($file_size >= 1048576) {
                                    $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                } else {
                                    $file_size = number_format($file_size / 1024, 2) . ' KB';
                                }
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                $ext = strtolower(end($nameArr));
                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                $dis_name = $record->v_order_id . '_' . $record->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                    ?>
                                    <a href="{{ $generate_url }}" data-popup="lightbox"><img class="" src="{{ $generate_url }}" style="width: 60px;margin-right: 5px;"/></a><?php echo '(' . $file_size . ')'; ?>
                                    <br><a href="{{ $download_url}}" download="{{$dis_name}}" style="font-size: 13px;">{{$dis_name}}</a>
                                    <?php
                                } else {
                                    $cnt_index = ($index >= 1) ? '_' . $index : '';
                                    ?>
                                    <a href="{{ $download_url}}" download="{{$dis_name}}" style="font-size: 13px;">{{$dis_name}}</a>
                                    <?php
                                    echo '(' . $file_size . ')';
                                }
                                echo '<br><br>';
                            }
                            ?>
                            @endforeach
                        </div>
                        @else
                        <?php $cntindex = $cntindex + 1 ?>
                        <div class="media-chat-item attachments mt-1">
                            @foreach($attachments as $index => $design)
                            <?php
                            $nameArr = explode(".", $design);
                            if (count($nameArr) > 1 && Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design)) {
                                //$generate_url = S3_URL . ATTACHMENT_FILE_EXIST_PATH . '/' . $design;
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists_attachment');
                                $download_url = SITE_URL . 'get-exist-image/' . $design . '/' . ATTACHMENT_FILE_EXIST_PATH;
                                $dis_name = ltrim(strstr($design, '_', false), '_');
                                $file_size = Storage::disk('s3')->size(ATTACHMENT_FILE_EXIST_PATH . '/' . $design);
                                if ($file_size >= 1048576) {
                                    $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                } else {
                                    $file_size = number_format($file_size / 1024, 2) . ' KB';
                                }
                                $ext = strtolower(end($nameArr));
                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                    ?>
                                    @if($record->v_order_id > LAST_OLD_ORDER)
                                    <a href="{{ $generate_url }}" data-popup="lightbox"><img class="" src="{{ $generate_url }}" style="width: 60px;margin-right: 5px;"/></a>
                                    <br><a href="{{ $download_url}}" download="{{$dis_name}}" style="font-size: 13px;">{{$dis_name}}</a>
                                    @endif
                                    <?php
                                } else {
                                    ?>
                                    <a href="{{ $download_url }}" download="{{$dis_name}}" >{{$dis_name}}</a>
                                    <?php
                                    echo '(' . $file_size . ')';
                                }
                                echo '<br>';
                            }
                            ?>
                            @endforeach
                        </div>
                        @endif
                        @endif
                        <div class="font-size-sm text-muted mt-1">{{ date('d-m-Y') == date('d-m-Y', strtotime(Controller::getTime($value->created_at))) ?  date('h:iA', strtotime(Controller::getTime($value->created_at))) . ', Today' : date('h:iA, m/d/Y', strtotime(Controller::getTime($value->created_at))) }}</div>
                    </div>
                    <div class="ml-1">
                    </div>
                </li>

                @endforeach
            </ul>

            <div class="chat-footer">
                <a href="javascript:void(0);" class="attech-icon" id="image_attachment_link">
                    <svg width="19" height="20" viewBox="0 0 19 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.828 5.75689L7.17201 11.4139C7.0765 11.5061 7.00032 11.6165 6.94791 11.7385C6.8955 11.8605 6.86792 11.9917 6.86676 12.1245C6.86561 12.2573 6.89091 12.3889 6.94119 12.5118C6.99147 12.6347 7.06572 12.7464 7.15962 12.8403C7.25351 12.9342 7.36516 13.0084 7.48806 13.0587C7.61095 13.109 7.74263 13.1343 7.87541 13.1331C8.00819 13.132 8.13941 13.1044 8.26142 13.052C8.38342 12.9996 8.49377 12.9234 8.58601 12.8279L14.243 7.17189C14.8057 6.60923 15.1218 5.8461 15.1218 5.05039C15.1218 4.25467 14.8057 3.49154 14.243 2.92889C13.6804 2.36623 12.9172 2.05013 12.1215 2.05013C11.3258 2.05013 10.5627 2.36623 10 2.92889L4.34301 8.58589C3.86909 9.04802 3.49164 9.59965 3.23257 10.2088C2.9735 10.8179 2.83796 11.4724 2.83381 12.1344C2.82966 12.7963 2.95699 13.4525 3.20841 14.0648C3.45983 14.6771 3.83033 15.2334 4.29843 15.7015C4.76652 16.1695 5.3229 16.5399 5.93527 16.7913C6.54764 17.0426 7.20382 17.1698 7.86575 17.1656C8.52768 17.1614 9.18217 17.0257 9.79127 16.7666C10.4004 16.5074 10.952 16.1299 11.414 15.6559L17.071 9.99989L18.485 11.4139L12.828 17.0709C12.178 17.7209 11.4063 18.2366 10.5569 18.5884C9.70761 18.9402 8.79731 19.1212 7.87801 19.1212C6.95871 19.1212 6.04841 18.9402 5.19909 18.5884C4.34977 18.2366 3.57806 17.7209 2.92801 17.0709C2.27797 16.4208 1.76233 15.6491 1.41053 14.7998C1.05872 13.9505 0.877655 13.0402 0.877655 12.1209C0.877655 11.2016 1.05872 10.2913 1.41053 9.44197C1.76233 8.59264 2.27797 7.82093 2.92801 7.17089L8.58601 1.51489C9.52902 0.604097 10.792 0.100125 12.103 0.111517C13.414 0.122909 14.6681 0.648754 15.5951 1.57579C16.5221 2.50284 17.048 3.7569 17.0594 5.06788C17.0708 6.37887 16.5668 7.64188 15.656 8.58489L10 14.2439C9.72135 14.5225 9.39054 14.7435 9.02647 14.8942C8.6624 15.045 8.2722 15.1225 7.87816 15.1225C7.48411 15.1224 7.09394 15.0448 6.7299 14.894C6.36587 14.7431 6.03511 14.5221 5.75651 14.2434C5.47791 13.9647 5.25693 13.6339 5.10618 13.2698C4.95542 12.9058 4.87786 12.5156 4.8779 12.1215C4.87795 11.7275 4.95561 11.3373 5.10645 10.9733C5.25728 10.6092 5.47835 10.2785 5.75701 9.99989L11.414 4.34289L12.828 5.75689Z" fill="#151515"/>
                    </svg>
                </a>
                <div class="text-part">
                    <textarea id="message_text" class="form-control" rows="1" cols="1" placeholder="Type your message"></textarea>
                </div>

                <button type="button" class="button-next btn btn-primary legitRipple" id="msg_send_btn" data-id = {{$id}} data-type="Quote">Send</button>

                <!-- <button type="button" class="button-next legitRipple" id="msg_send_btn" dataid = {{$id}}><i class="icon-paperplane"></i></button> -->

            </div>
            <span class="help-block help-block-error margin-top-5 hide" style="margin-left: 27px;padding-bottom: 10px;" id="chat-message-error">Message is required</span>
            <input type="file" class="hide" name="image_attachment_input" id="image_attachment_input" multiple/>
            <div class="margin-top-5" id="image_upload_preview"></div>
            <input type="hidden" name="last_message_id" id="last_message_id" value="{{ $last_message_id }}"/>
            <input type="hidden" name="user_id" id="user_id" value="{{ (auth()->guard('admin')->user() == '')?null:auth()->guard('admin')->id() }}"/>
        </div>
    </div>
</div>
@elseif ($from == 'Admin' || $from == 'Support')
<div class="order-discussion chat-box-inner" id="admin-chat-box">
    <div class="chat-conversation-box"  id="chat-conversation-box">
        <div id="chat-conversation-box-scroll" class="chat-conversation-box-scroll">
            <div class="chat active-chat" id="chat">
                <?php
                $last_message_id = '';
                $order_comments = $record->order_comments->where('e_page', 'Quote');
                $cntindex = 0;
                ?>
                @foreach($order_comments as $in => $value)
                <?php
                $messageClass = '';
                $messageName = '';
                if ($from == 'Admin') {
                    if ($value->i_adminuser_id != null && $value->i_adminuser_id != auth()->guard('admin')->user()->id) {
                        $messageClass = 'you';
                        $messageName = 'Support';
                    } else if ($value->i_customer_id != null && $value->i_adminuser_id == null) {
                        $messageClass = 'you';
                        $messageName = 'Customer';
                    } else {
                        $messageName = 'You';
                        $messageClass = 'me';
                    }
                } else if ($from == 'Support') {
                    if ($value->i_adminuser_id != null && $value->i_adminuser_id != auth()->guard('admin')->user()->id) {
                        $messageClass = 'you';
                        $messageName = 'Support';
                    } else if ($value->i_customer_id != null && $value->i_adminuser_id == null) {
                        $messageClass = 'you';
                        $messageName = 'Customer';
                    } else {
                        $messageName = 'You';
                        $messageClass = 'me';
                    }
                } else {
                    $messageClass = $value->i_customer_id !== null ? 'me' : 'you';
                    $messageName = $value->i_customer_id == null ? 'Support' : 'Customer';
                }
                $last_message_id = $value->id;
                ?>

                <div class="entete {{ $messageClass}}">
                    <h2 class="no-margin chat-customer">{{$messageName}}</h2>
                    <h3 class="no-margin chat-time">
                        {{ date('d-m-Y') == date('d-m-Y', strtotime($value->created_at)) ?  date('h:iA', strtotime($value->created_at)) . ', Today' : date('h:iA, Y-m-d', strtotime($value->created_at)) }}
                    </h3>
                    {{-- @if($messageClass == 'me' && $value->e_read == '1')
                    <img src="{{ SITE_URL }}front/images/read-icon.png" style="width: 15px; vertical-align: middle;">
                    @endif --}}
                </div>
                <div id="order-comment-{{ $value->id }}" class="{{($value->comment_for == 'Customer' && $value->i_customer_id != null && $value->e_read == '0') ? 'unread' : ''}}">

                    @if(trim($value->v_comments) != '')
                    <div class="bubble {{ $messageClass }}" >
                        @if(auth()->guard('admin')->check() && in_array(auth()->guard('admin')->user()->e_user_type, ['Designer']))
                        {!! preg_replace('/\$\w+\s*/i', '*** ', $value->v_comments) !!}
                        @else
                        {!! $value->v_comments !!}
                        @endif
                    </div>
                    @endif


                    <?php
                    $attachments = [];
                    if ($value->v_attachments !== null && $value->v_attachments != '') {
                        $attachments = json_decode($value->v_attachments);
                    }
                    ?>

                    @if(count($attachments) > 0)
                    <div class="bubble {{ $messageClass }}" >
                        @if(intval($record->v_order_id) > LAST_ORDER)
                        <?php $cntindex = $cntindex + 1 ?>
                        <div class="attachments margin-top-5">
                            @foreach($attachments as $index => $design)
                            <?php
                            $nameArr = explode(".", $design);
                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                            $ext = strtolower(end($nameArr));
                            $cnt_index = ($index >= 1) ? '_' . $index : '';
                            $dis_name = $record->v_order_id . '_' . $record->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                            $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                            if (count($nameArr) > 1 && Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                $ext = strtolower(end($nameArr));
                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                    ?>
                                    <a href="{{ $generate_url }}" class="fancybox-img-link" data-rel="fancybox-button-chat" data-fancybox="image"><img class="" src="{{ $generate_url }}" style="width: 50px;margin-right: 5px;"/></a>
                                    <a href="{{ $download_url}}" download="{{$dis_name}}" style="font-size: 13px;">{{$dis_name}}</a><br>

                                    <?php
                                } else {
                                    //$cnt_index = ($index >= 1) ? '_' . $index : '';
                                    //$dis_name = $record->v_order_id . '_chatattach' . $cntindex . $cnt_index . '.' . $ext;
                                    //$download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                    ?>
                                    <a href="{{ $download_url }}" download="{{$dis_name}}" >{{$dis_name}}</a><br>
                                    <?php
                                }
                            }
                            ?>
                            @endforeach
                        </div>
                        @else
                        <?php $cntindex = $cntindex + 1 ?>
                        <div class="attachments margin-top-5">
                            @foreach($attachments as $index => $design)
                            <?php
                            $nameArr = explode(".", $design);
                            //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                            //$generate_url = S3_URL . ATTACHMENT_FILE_EXIST_PATH . '/' . $design;
                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists_attachment');
                            $ext = strtolower(end($nameArr));
                            $cnt_index = ($index >= 1) ? '_' . $index : '';
                            $dis_name = $record->v_order_id . '_' . $record->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                            $download_url = SITE_URL . 'get-exist-image/' . $design . '/' . ATTACHMENT_FILE_EXIST_PATH;
                            if (count($nameArr) > 1 && Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design)) {
                                $ext = strtolower(end($nameArr));
                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                    ?>
                                    @if($record->v_order_id > LAST_OLD_ORDER)
                                    <a href="{{ $generate_url }}" class="fancybox-img-link" data-rel="fancybox-button-chat" data-fancybox="image"><img class="" src="{{ $generate_url }}" style="width: 50px;margin-right: 5px;"/></a>
                                    @endif
                                    <a href="{{ $download_url}}" download="{{$dis_name}}" style="font-size: 13px;">{{$dis_name}}</a><br>

                                    <?php
                                } else {
                                    //$cnt_index = ($index >= 1) ? '_' . $index : '';
                                    //$dis_name = $record->v_order_id . '_chatattach' . $cntindex . $cnt_index . '.' . $ext;
                                    //$download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                    ?>
                                    <a href="{{ $download_url }}" download="{{$dis_name}}" >{{$dis_name}}</a><br>
                                    <?php
                                }
                            }
                            ?>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    @endif
                </div>
                @if($messageClass == 'me' && $value->e_read == '1' && $value->e_read_time != null)
                <div class="entete {{ $messageClass}}">
                    <h2 class="no-margin chat-customer">Read</h2>
                    <h3 class="no-margin chat-time">
                        {{ date('d-m-Y') == date('d-m-Y', strtotime($value->e_read_time)) ?  date('h:iA', strtotime($value->e_read_time)) . ', Today' : date('h:iA, Y-m-d', strtotime($value->e_read_time)) }}
                    </h3>
                    @if($messageClass == 'me' && $value->e_read == '1')
                    <img src="{{ SITE_URL }}front/images/read-icon.png" style="width: 15px; vertical-align: middle;">
                    @endif
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>

    @if((auth()->guard('admin')->check() && (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')) || auth()->guard('web')->check())
    <div class="chat-footer chat-active">
        <div class="chat-input">
            <form class="chat-form" action="javascript:void(0);">
                <div class="chat-input-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-message-square"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    <textarea type="text" class="mail-write-box form-control" placeholder="Type your message" id="message_text"></textarea>
                    <button type="button" class="btn btn-primary btn-sm blue-madison button-next" id="msg_send_btn">Send</button>
                </div>
                <a href="javascript:void(0);" id="image_attachment_link"><i class="fa fa-paperclip" aria-hidden="true"></i> Attach image</a>
                <input type="file" class="hide" name="image_attachment_input" id="image_attachment_input" multiple/>
                <div class="margin-top-5" id="image_upload_preview">

                </div>
                <input type="hidden" name="last_message_id" id="last_message_id" value="{{ $last_message_id }}"/>
                <input type="hidden" name="user_id" id="user_id" value="{{ (auth()->guard('admin')->user() == '')?null:auth()->guard('admin')->id() }}"/>
            </form>
        </div>
    </div>
    @endif
</div>
@endif
<script>

    $(document).ready(function () {

        // var attachmentFiles = [];
        var from = '<?php echo $from; ?>'
        var user_id = $('#user_id').val();
        var fileIdCounter = 0;
        var hash = window.location.hash;
        var unread_id = $('.unread:first').attr('id');
        // console.log(unread_id);
        const validImageTypes = ['image/gif', 'image/jpeg', 'image/png'];
        var validExtension = /(\.jpg|\.jpeg|\.gif|\.png|\.10o|\.ai|\.amt42|\.art|\.art42|\.cnd|\.csd|\.dat|\.doc|\.docx|\.dsb|\.dst|\.emb|\.eps|\.esl|\.ess|\.exp|\.hus|\.jef|\.ksm|\.mjd|\.ngs|\.ofm|\.pcd|\.pcq|\.pcs|\.pdf|\.pec|\.pes|\.png|\.sas|\.svg|\.sew)$/i;

        setTimeout(function () {
            if(from == 'Front'){
                if(unread_id == undefined) {
                    $('.order-discussion #chat').animate({ scrollTop: $('.order-discussion #chat')[0].scrollHeight}, 500);
                } else {
                    if ($('li' + hash + ':first').length > 0) {
                        $('li' + hash + ':first').css('background', '#e9eff3');
                        $('.order-discussion #chat').animate({scrollTop: $('#' + unread_id).offset().top - 220}, 500);
                        // $('html, body').animate({
                        //     scrollTop: $('#chat').offset().top - 200
                        // }, 1000);
                        var id = $("#message-id").val();
                        var url = '{{ ADMIN_URL }}order/edit-chat';
                        var token = '<?php echo csrf_token() ?>';
                        $.ajax({
                        type: "post",
                                url: "{{ ADMIN_URL }}order/designer-chat-read/Customer",
                                data: {'id': '{{ $record->id }}'},
                                success: function (response) {
                                    // $('#designerUnreadCounterShow').html(designerUnreadCount);
                                }
                        });
                    } else {
                        // $('.order-discussion #chat').animate({ scrollTop: $("#chat")[0].offsetTop}, 500);
                    }
                }
            }
        }, 1000);

        $('#v-order-chat-tab').click(function (e) {
            var unread_id = $('.unread:first').attr('id');
            setTimeout(function () {
                if(unread_id == undefined){
                    $('#admin-chat-box #chat-conversation-box').animate({ scrollTop: $('#admin-chat-box #chat-conversation-box')[0].scrollHeight}, 500);
                }else{
                    $.ajax({
                        type: "post",
                                url: "{{ ADMIN_URL }}order/designer-chat-read/Admin",
                                data: {'id': '{{ $record->id }}'},
                                success: function (response) {
                                    // $('#designerUnreadCounterShow').html(designerUnreadCount);
                                }
                        });
                    $(document).find('#admin-chat-box #chat-conversation-box').animate({scrollTop: $(document).find('#' + unread_id).offset().top - 225}, 500);
                    $('div').removeClass('unread');
                }
            }, 1000);
        });
        // setTimeout(function () {
        //     if (hash != '' && $('li' + hash + ':first').length > 0) {
        //         $('li' + hash + ':first').css('background', '#e9eff3');
        //         var scrollOffset = $('li' + hash)[0].offsetTop - $("#chat")[0].offsetTop;
        //         $('.order-discussion #chat').animate({scrollTop: scrollOffset}, 500);
        //         $('html, body').animate({
        //             scrollTop: $('#chat').offset().top - 200
        //         }, 1000);
        //     } else {
        //         $('.order-discussion #chat').animate({scrollTop: $('#chat').prop("scrollHeight")}, 500);
        //         // $('.order-discussion #chat').animate({ scrollTop: $("#chat")[0].offsetTop}, 500);
        //     }
        // }, 10);

        $(document).on('keypress', '#message_text', function () {
            $(document).find(".chat_file_error").remove();
        });

        $('#image_attachment_link').click(function () {
            $(document).find(".chat_file_error").remove();
            $('#image_attachment_input').trigger('click');
        });
        $('#image_attachment_input').change(function () {
            $(document).find(".chat_file_error").remove();
            var files = this.files;
            if (files.length > 10) {
                alert('Maximum 10 files are allowed to upload at a time.');
                return false;
            } else {
                /*  $.each(files, function( index, file ) {
                 if (!validImageTypes.includes(file["type"])) {
                 alert('Invalid image format. Image must be JPG, JPEG, PNG, GIF.');
                 return false;
                 }
                 }); */

                $.each(files, function (index, file) {
                    var fileName = file.name;
                    if (!validExtension.exec(fileName)) {
                        $(".chat-footer").after('<p class="help-block help-block-error chat_file_error" style="margin-left: 5px;padding-bottom: 10px;">Invalid extension for file ' + fileName + '.</p>');
                    } else {
                        if (file.size > 5242880) {
                            $(".chat-footer").after('<p class="help-block help-block-error chat_file_error" style="margin-left: 5px;padding-bottom: 10px;">File ' + fileName + ' exceeds maximum allowed upload size of 5 MB.</p>');
                        } else {
                            var fileId = 'file' + fileIdCounter;
                            attachmentFiles.push({
                                id: fileId,
                                file: file
                            });
                            fileIdCounter++;
                            var html = '';
                            if (!validImageTypes.includes(file["type"])) {
                                if (from == 'Front') {
                                    html += '<div class="col-md-6 py-2 px-3 rounded-top mb-1 item">' + file.name + '<a href="javascipt:void(0);" class="ml-2 text-danger remove-attach-img" id="' + fileId + '" data-fileid="' + fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a></div>';
                                } else {
                                    var html = '<div class="att-img-preview margin-top-5"><span class="attach-img-name">' + file.name + '</span><a href="javascipt:void(0);" class="remove-attach-img" id="' + fileId + '" data-fileid="' + fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></i></a>';
                                }
                            } else {
                                if (from == 'Front') {
                                    html += '<div class="col-md-6 py-2 px-3 rounded-top mb-1 item">' + file.name + '<a href="javascipt:void(0);" class="ml-2 text-danger remove-attach-img" id="' + fileId + '" data-fileid="' + fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a></div>';
                                } else {
                                    var html = '<div class="att-img-preview margin-top-5"><span class="attach-img-name">' + file.name + '</span><a href="javascipt:void(0);" class="remove-attach-img" id="' + fileId + '" data-fileid="' + fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></i></a>';
                                }
                            }
                            $('#image_upload_preview').append(html);
                        }
                    }
                });
            }

        });
        $(this).on("click", ".remove-attach-img", function (e) {
            e.preventDefault();
            var fileId = $(this).parent().children("a").data("fileid");
            for (var i = 0; i < attachmentFiles.length; ++i) {
                if (attachmentFiles[i].id === fileId) {
                    attachmentFiles.splice(i, 1);
                }
            }

            $(this).parent().remove();
        });
        function get_latest_chat() {
            var postData = new FormData();
            postData.append("last_message_id", $('#last_message_id').val());
            postData.append("order_id", '{{ $id }}');
            postData.append("request_from", '{{ $from }}');
            postData.append("page_type", 'Quote');
            $.ajax({
                type: "POST",
                url: '{{ SITE_URL }}order/get-latest-chat',
                data: postData,
                processData: false,
                contentType: false,
                cache: false,
                success: function (data) {
                    if (data !== '' && data.length > 0) {
                        var chatHtml = '';
                        $.each(data, function (index, val) {
                            var messageName = '';
                            if (from == 'Admin') {
                                if (!$(".chat-link").hasClass('active')) {
                                    $(".chat_noti_alert").removeClass('hide');
                                }
                                if (val.i_adminuser_id != null && val.i_adminuser_id != user_id) {
                                    messageName = 'Support';
                                } else if (val.i_customer_id != null && val.i_adminuser_id == null) {
                                    messageName = 'Customer';
                                } else {
                                    messageName = 'You';
                                }
                            } else if (from == 'Support') {
                                if (val.i_adminuser_id != null && val.i_adminuser_id != user_id) {
                                    messageName = 'Support';
                                } else if (val.i_customer_id != null && val.i_adminuser_id == null) {
                                    messageName = 'Customer';
                                } else {
                                    messageName = 'You';
                                }
                            } else {
                                messageName = (val.i_customer_id == null ? "Support" : "Customer")
                            }
                            if (from == 'Front') {
                                chatHtml += '<li class="media ' + val.messageClass + '" id="order-comment-' + val.id + '">' +
                                        '<div class="mr-3">' +
                                        '</div>' +
                                        '<div class="media-body">';
                                if (nl2br(val.v_comments) != '' && val.v_comments !== null && val.v_comments != 'null') {
                                    chatHtml += '<div class="media-chat-item">' + nl2br(val.v_comments) + '</div>';
                                }
                                if (nl2br(val.v_comments) != '' && val.v_comments != null && nl2br(val.attachmentHtml) != '' && val.attachmentHtml != null) {
                                    chatHtml += '<br/>';

                                }
                                if (nl2br(val.attachmentHtml) != '' && val.attachmentHtml !== null) {
                                    chatHtml += val.attachmentHtml;
                                }
                                chatHtml += '<div class="font-size-sm text-muted mt-1">' + val.message_time + '</div>';
                                chatHtml += '</div></li>';
                            } else {
                                chatHtml += '<div class="entete ' + val.messageClass + '"><h3 class="no-margin chat-customer">' + messageName + '</h3> <h3 class="no-margin chat-time">' + val.message_time + '</h3></div><div id="order-comment-' + val.id + '">' + ((val.v_comments != null) ? '<div class="bubble ' + val.messageClass + '" id="">' + nl2br(val.v_comments) + '</div> ' : '') + val.attachmentHtml + ' </div>';
                            }
                            $('#order-comment-' + val.id).remove();
                            $('#last_message_id').val(val.id);
                        });
                        $('.order-discussion #chat').append(chatHtml);
                        setTimeout(function () {
                            $('.order-discussion #chat').animate({scrollTop: $('#chat').prop("scrollHeight")}, 500);
                        }, 10);
                    }
                    // setTimeout(function () {
                    //     get_latest_chat();
                    // }, 20000);
                },
                error: function (e) {
                    // setTimeout(function () {
                    //     get_latest_chat();
                    // }, 30000);
                }
            });
        }
        /*$(document).ready(function () {
            window.Echo.channel('chat-message')
            .listen('.ChatEvent', (data) => {
                // setTimeout(function(){
                    if (data !== '') {
                            var chatHtml = '';
                            var order_id = '';
                            $.each(data, function (index, val) {
                                if(val != null && index != 'from_display' && index != 'comment_for_which'){
                                    var messageName = '';
                                    order_id = val.i_order_id;
                                    if (from == 'Admin') {
                                        if (!$(".chat-link").hasClass('active')) {
                                            $(".chat_noti_alert").removeClass('hide');
                                        }
                                        if (val.i_adminuser_id != null && val.i_adminuser_id != user_id) {
                                            messageName = 'Support';
                                        } else if (val.i_customer_id != null && val.i_adminuser_id == null) {
                                            messageName = 'Customer';
                                        } else {
                                            messageName = 'You';
                                        }
                                    } else if (from == 'Support') {
                                        if (val.i_adminuser_id != null && val.i_adminuser_id != user_id) {
                                            messageName = 'Support';
                                        } else if (val.i_customer_id != null && val.i_adminuser_id == null) {
                                            messageName = 'Customer';
                                        } else {
                                            messageName = 'You';
                                        }
                                    } else {
                                        messageName = (val.i_customer_id == null ? "Support" : "Customer")
                                    }
                                    if (from == 'Front') {
                                        chatHtml += '<li class="media ' + val.messageClass + ' unread" id="order-comment-' + val.id + '">' +
                                                '<div class="mr-3">' +
                                                '</div>' +
                                                '<div class="media-body">';
                                        if (nl2br(val.v_comments) != '' && val.v_comments !== null && val.v_comments != 'null') {
                                            chatHtml += '<div class="media-chat-item">' + nl2br(val.v_comments) + '</div>';
                                        }
                                        if (nl2br(val.v_comments) != '' && val.v_comments != null && nl2br(val.attachmentHtml) != '' && val.attachmentHtml != null) {
                                            chatHtml += '<br/>';

                                        }
                                        if (nl2br(val.attachmentHtml) != '' && val.attachmentHtml !== null) {
                                            chatHtml += val.attachmentHtml;
                                        }
                                        chatHtml += '<div class="font-size-sm text-muted mt-1">' + val.message_time + '</div>';
                                        chatHtml += '</div></li>';
                                        // if (val.i_order_id == '{{ $record->id }}') {
                                        //     $.ajax({
                                        //         type: "post",
                                        //         url: "{{ ADMIN_URL }}order/designer-chat-read/Customer",
                                        //         data: {'id': '{{ $record->id }}'},
                                        //         success: function (response) {
                                        //             // $('#designerUnreadCounterShow').html(designerUnreadCount);
                                        //         }
                                        //     });
                                        // }
                                    } else {
                                        chatHtml += '<div class="entete ' + val.messageClass + '"><h3 class="no-margin chat-customer">' + messageName + '</h3> <h3 class="no-margin chat-time">' + val.message_time + '</h3></div><div id="order-comment-' + val.id + '" class="unread">' + ((val.v_comments != null) ? '<div class="bubble ' + val.messageClass + '" id="">' + nl2br(val.v_comments) + '</div> ' : '') + val.attachmentHtml + ' </div>';
                                        // console.log(val.i_order_id);
                                        if (val.i_order_id == '{{ $record->id }}' && $('#v-order-chat-tab').hasClass('active')) {
                                        $.ajax({
                                            type: "post",
                                            url: "{{ ADMIN_URL }}order/designer-chat-read/Admin",
                                            data: {'id': '{{ $record->id }}'},
                                            success: function (response) {
                                                // $('#designerUnreadCounterShow').html(designerUnreadCount);
                                            }
                                        });
                                        }
                                    }
                                    $('#order-comment-' + val.id).remove();
                                    $('#last_message_id').val(val.id);
                                }
                            });
                            if (order_id == '{{ $record->id }}') {
                                if (from == 'Front') {
                                    if(data.from_display == 'Admin'){
                                        $('.order-discussion #chat').append(chatHtml);
                                    }
                                } else {
                                    if(data.from_display == 'Customer'){
                                        $('#chat-conversation-box-scroll #chat').append(chatHtml);
                                    }
                                }
                            }
                            $('.chat_edit').hide();
                                setTimeout(function () {
                                $('.order-discussion #chat').animate({scrollTop: $('#chat').prop("scrollHeight")}, 500);
                            }, 10);
                        }
                // }, 1000);
            });
        });*/
//        setTimeout(function () {
//            get_latest_chat();
//        }, 20000);
    });
</script>
