
<div class="order-discussion">
    <ul id="chat">
        <?php
        $last_message_id = '';
        $order_comments = $record->order_comments->where('e_page', 'VectorQuote');
        ?>
        @foreach($order_comments as $value)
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
        <li class="{{ $messageClass }}" id="order-comment-{{ $value->id }}">
            <div class="entete">
                <h2 class="no-margin" style="vertical-align: middle;">{{ $messageName}}</h2>
                <h3 class="no-margin" style="vertical-align: middle;">
                    {{ date('d-m-Y') == date('d-m-Y', strtotime($value->created_at)) ?  date('h:iA', strtotime($value->created_at)) . ', Today' : date('h:iA, Y-m-d', strtotime($value->created_at)) }}
                </h3>
                @if($messageClass == 'me' && $value->e_read == '1')
                <img src="{{ SITE_URL }}front/images/read-icon.png" style="width: 15px; vertical-align: middle;">
                @endif
            </div>
            @if(trim($value->v_comments) != '')
            <div class="message">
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
            <div class="attachments margin-top-5">
                @foreach($attachments as $index => $design)
                <?php
                //echo $design;
                $nameArr = explode(".", $design);
                if (count($nameArr) > 1 && file_exists(ATTACHMENTS_PATH . $design)) {
                    $ext = strtolower(end($nameArr));
                    if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                        ?>
                        <a href="{{ SITE_URL.ATTACHMENTS_PATH.$design }}" class="fancybox-img-link" data-rel="fancybox-button-chat" data-fancybox="image"><img class="" src="{{ SITE_URL.ATTACHMENTS_PATH.$design }}" style="width: 50px;margin-right: 5px;"/></a>
                        <?php
                    } else {
                        $dis_name = ltrim(strstr($design, '_', false), '_');
                        ?>
                        <a href="{{ SITE_URL.ATTACHMENTS_PATH.$design }}" download="{{$dis_name}}" >{{$dis_name}}</a>
                        <?php
                    }
                }
                ?>
                @endforeach
            </div>
            @endif
        </li>
        @endforeach
    </ul>
    @if((auth()->guard('admin')->check() && (auth()->guard('admin')->user()->e_user_type == 'Admin' || auth()->guard('admin')->user()->e_user_type == 'Support')) || auth()->guard('web')->check())
    <div class="footer">
        <textarea placeholder="Type your message" id="message_text"></textarea>
        <button type="button" class="btn btn-sm blue-madison button-next" id="msg_send_btn">Send <i class="fa fa-paper-plane" aria-hidden="true"></i></button>

        <a href="javascript:void(0);" id="image_attachment_link"><i class="fa fa-paperclip" aria-hidden="true"></i> Attach image</a>
        <input type="file" class="hide" name="image_attachment_input" id="image_attachment_input" multiple/>
        <div class="margin-top-5" id="image_upload_preview">

        </div>
        <input type="hidden" name="last_message_id" id="last_message_id" value="{{ $last_message_id }}"/>
        <input type="hidden" name="user_id" id="user_id" value="{{ (auth()->guard('admin')->user() == '')?null:auth()->guard('admin')->user() }}"/>
    </div>
    @endif
</div>

<script>

    $(document).ready(function () {

        // var attachmentFiles = [];
        var from = '<?php echo $from; ?>'
        var user_id = $('#user_id').val();

        var fileIdCounter = 0;
        var hash = window.location.hash;
        const validImageTypes = ['image/gif', 'image/jpeg', 'image/png'];

        setTimeout(function () {
            if (hash != '' && $('li' + hash + ':first').length > 0) {
                $('li' + hash + ':first').css('background', '#e9eff3');
                var scrollOffset = $('li' + hash)[0].offsetTop - $("#chat")[0].offsetTop;
                $('.order-discussion #chat').animate({scrollTop: scrollOffset}, 500);

                $('html, body').animate({
                    scrollTop: $('#chat').offset().top - 200
                }, 1000);

            } else {
                $('.order-discussion #chat').animate({scrollTop: $('#chat').prop("scrollHeight")}, 500);
                // $('.order-discussion #chat').animate({ scrollTop: $("#chat")[0].offsetTop}, 500);
            }
        }, 10);

        $('#image_attachment_link').click(function () {
            $('#image_attachment_input').trigger('click');
        });

        $('#image_attachment_input').change(function () {
            var files = this.files;
            if (files.length > 10) {
                alert('Maximum 10 files are allowed to upload at a time.');
                return false;
            } else {
                /* $.each(files, function( index, file ) {
                 if (!validImageTypes.includes(file["type"])) {
                 alert('Invalid image format. Image must be JPG, JPEG, PNG, GIF.');
                 return false;
                 }
                 });
                 */
                $.each(files, function (index, file) {

                    var fileId = 'file' + fileIdCounter;
                    attachmentFiles.push({
                        id: fileId,
                        file: file
                    });
                    fileIdCounter++;
                    if (!validImageTypes.includes(file["type"])) {
                        var html = '<div class="att-img-preview margin-top-5"><span class="attach-img-name">' + file.name + '</span><a href="javascipt:void(0);" class="remove-attach-img" id="' + fileId + '" data-fileid="' + fileId + '"><i class="fa fa-close" aria-hidden="true"></i></a>';
                    } else {
                        var html = '<div class="att-img-preview margin-top-5"><span class="attach-img-name">' + file.name + '</span><a href="javascipt:void(0);" class="remove-attach-img" id="' + fileId + '" data-fileid="' + fileId + '"><i class="fa fa-close" aria-hidden="true"></i></a>';
                    }
                    $('#image_upload_preview').append(html);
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
                            chatHtml += '<li class="' + val.messageClass + '" id="order-comment-' + val.id + '"> <div class="entete"> <h2 class="no-margin">' + messageName + '</h2> <h3 class="no-margin">' + val.message_time + ' </h3> </div>' + ((val.v_comments != '') ? ' <div class="message"> ' + nl2br(val.v_comments) : '') + '</div>' + val.attachmentHtml + ' </li>';
                            $('#order-comment-' + val.id).remove();
                            $('#last_message_id').val(val.id);
                        });

                        $('.order-discussion #chat').append(chatHtml);
                        setTimeout(function () {
                            $('.order-discussion #chat').animate({scrollTop: $('#chat').prop("scrollHeight")}, 500);
                        }, 10);
                    }
                    setTimeout(function () {
                        get_latest_chat();
                    }, 20000);
                },
                error: function (e) {
                    setTimeout(function () {
                        get_latest_chat();
                    }, 30000);
                }
            });
        }

        setTimeout(function () {
            get_latest_chat();
        }, 20000);

    });
</script>
