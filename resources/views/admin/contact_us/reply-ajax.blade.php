
<form role="form" method="post" class="form-horizontal contact_form_reply" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\ContactUsController@anyReply',array('id'=>$id) )}}" enctype="multipart/form-data">
    <input type="hidden" name="redirect_url" id="redirect_url" value="{{action('Admin\ContactUsController@getIndex')}}">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
        <div class="form-group">
            <label>
                <strong>Name:</strong>
            </label>
            {{$contact->v_name}}
        </div>
        <div class="form-group">
            <label>
                <strong>Email:</strong>
            </label>
            {{$contact->v_email}}
        </div>
        <div class="form-group">
            <label>
                <strong>Message: </strong>
            </label>
            <div class="comment more">
                @if(strlen($contact->t_message) > 500)
                {!! substr(nl2br($contact->t_message),0,500) !!}
                <a class="read-more-show hide_content" href="javascript:;" data-toggle="modal" data-id="{{$id}}" style="color: #007bff;">View more</a>
                @else
                {!! nl2br($contact->t_message) !!}
                @endif
            </div>
        </div>
        <div class="form-group">
            @if (isset($contact->attachment_file) && $contact->attachment_file != '')
            <label>
                <strong>Attachment: </strong>
            </label>
            <div class="comment more">
                <?php
                $v_image = $resize_generate_url = [];

                if (isset($contact->attachment_resize_file) && $contact->attachment_resize_file != '') {
                    $v_resize_image = json_decode($contact->attachment_resize_file);
                    $v_resize_image[] = $contact->attachment_resize_file;
                    if (!empty($v_resize_image)) {
                        foreach ($v_resize_image as $index => $image) {
                            if (Storage::disk('publics3')->exists(CONTACTUS_PATH . $image)) {
                                $resize_generate_url[] = \App\Http\Controllers\AuthenticateController::getURI($image, 'resize_contact_us');
                            }
                        }
                    }
                }
                if (isset($contact->attachment_file) && $contact->attachment_file != '') {
                    $v_image = json_decode($contact->attachment_file);
                    $v_image_name = json_decode($contact->attachment_file_name);
                    if (json_last_error() !== 0) {
                        $v_image[] = $contact->attachment_file;
                        $v_image_name[] = $contact->attachment_file_name;
                    }
                }
                ?>
                <div id="v_edit_image_preview">
                    @if(isset($v_image) && !empty($v_image))
                    @foreach($v_image as $index => $image)
                    @if(Storage::disk('s3')->exists(CONTACTUS_PATH . $image))
                    <?php
                    if (!empty($resize_generate_url)) {
                        $generate_url = $resize_generate_url[$index];
                    } else {
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'contact_us');
                    }
                    $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                    $fileName = 'attchment_' . ($index + 1) . '.' . $file_ext;
                    $download_url = SITE_URL . 'get-image-contact-us/' . $image . '/' . $v_image_name[$index];
                    ?>
                    <div class="att-img-preview margin-top-5"><img src="{{$generate_url}}" style="display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;max-width: 40px;"><span class="attach-img-name ml-1"> <a href="{{ $download_url }}" download="{{$v_image_name[$index]}}" class='margin-right-10'>{{$v_image_name[$index]}}</a></span></div>
                    @endif
                    @endforeach
                    @endif
                </div>
            </div>
            @endif
        </div>
        @if($contact->t_reply_content != '')
        <div class="form-group">
            <label>
                <strong>Subject: </strong>
            </label>
            {{$contact->v_subject}}
        </div>
        <div class="form-group">
            <label>
                <strong>Reply Message: </strong>
            </label>
            {!! nl2br($contact->t_reply_content) !!}
        </div>
        <div class="form-group">
            @if (isset($contact->t_reply_attachment) && $contact->t_reply_attachment != '')
            <label>
                <strong>Attachment: </strong>
            </label>
            <div class="comment more">
                <?php
                $reply_attachment = [];
                if (isset($contact->t_reply_attachment) && $contact->t_reply_attachment != '') {
                    $reply_attachment = json_decode($contact->t_reply_attachment);
                    $reply_attachment_name = json_decode($contact->t_reply_attachment_name);
                    if (json_last_error() !== 0) {
                        $reply_attachment[] = $contact->t_reply_attachment;
                        $reply_attachment_name[] = $contact->t_reply_attachment_name;
                    }
                }
                ?>
                <div id="v_edit_image_preview">
                    @if(isset($reply_attachment) && !empty($reply_attachment))
                    @foreach($reply_attachment as $index => $image)
                    @if(Storage::disk('s3')->exists(CONTACTUS_PATH . $image))
                    <?php
                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'contact_us');
                    $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                    $fileName = 'attchment_' . ($index + 1) . '.' . $file_ext;
                    $download_url = SITE_URL . 'get-image-contact-us/' . $image . '/' . $reply_attachment_name[$index];
                    ?>
                    <div class="att-img-preview margin-top-5"><img src="{{$generate_url}}" style="display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;max-width: 40px;"><span class="attach-img-name ml-1"><a href="{{ $download_url }}" download="{{$reply_attachment_name[$index]}}" class='margin-right-10'>{{$reply_attachment_name[$index]}}</a></span></div>
                    @endif
                    @endforeach
                    @endif
                </div>
            </div>
            @endif
        </div>
        @else

        <div><br /></div>
        <div><h4>Reply Message</h4></div>
        <div><br /></div>
        <div class="form-group">
            <label>
                <strong>Subject: </strong>
            </label>
            <input type="text" class="form-control input-icon required" name="v_subject" placeholder="Subject" id="v_subject" value=""/>
        </div>

        <div class="form-group">
            <label>
                <strong>Reply Message: </strong>
            </label>
            <textarea name="v_reply_content" class="form-control input-icon required" placeholder="Message" rows="8"></textarea>
        </div>

        <div class="form-group">
            <label>
                <strong>Attachment: </strong>
            </label>
            <div class="form-group file-input-button">
                <button class="btn btn-outline-primary" type="button" id="v_attachment_trriger" data-key="1">Attach Image</button>
                <input name="v_attachment[]" id="v_attachment_1" type="file" class="hide v_attachment" multiple="" />
                <div id="v_attachment_preview">
                </div>
            </div>
        </div>
        @endif
        @if($contact->t_reply_content == '')
        <div class="form-actions">
            <div class="row">
                <div class="col-md-offset-2 col-md-9">
                    <button type="submit" class="btn btn-primary mt-3">Send <div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div></button>

                </div>
            </div>
        </div>
        @endif
    </div>
</form>
<script>
    $(document).ready(function() {
        $('#file_input_trriger').click(function() {
            $('#v_banner_image').trigger('click');
        });
        $('#v_banner_image').change(function() {
            var file = this.files[0];
            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                $(this).closest('div').find('.help-block-error').remove();
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#banner_img_preview').attr('src', e.target.result).removeClass('hide');
                }
                reader.readAsDataURL(file);
            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                $('#banner_img_preview').attr('src', '').addClass('hide');
                $('#v_banner_image').val('');
                return false;
            }
        });
        $('#v_title').keyup(function() {
            let value = $(this).val();
            $('#v_slug').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
            $("#SlugUrlLink").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
        });
        $('#v_slug').keyup(function() {
            let value = $(this).val();
            $('#v_slug').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
            $("#SlugUrlLink").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
        });
    })
</script>

<script>
    var key = '';
    var fileIdCounter = 0;
    var attachmentFiles = [];
    $(document).ready(function() {
        $('#v_attachment_trriger').click(function() {
            key = $(this).attr('data-key');
            $(document).find('#v_attachment_' + key).trigger('click');
        });
        $(document).on('change', '.v_attachment', function() {
            var names = [];
            var html = '';
            console.log($(this).get(0).files.length);
            for (var i = 0; i < $(this).get(0).files.length; ++i) {
                var file = $(this).get(0).files[i];
                if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' || file.type == 'pdf' || file.type == 'ai' || file.type == 'emb' || file.type == 'dst' || file.type == 'pes' || file.type == 'melo ofm' || file.type == 'melco exp') {
                    if (file.size > '<?php echo IMAGE_MAX_FILE_SIZE * 1024 * 1024 ?>') {
                        toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of <?php echo IMAGE_MAX_FILE_SIZE; ?> MB.', 'Error!');
                        return false;
                    }
                    var fileId = 'file' + fileIdCounter;
                    var filename = file.name;
                    attachmentFiles.push({
                        id: fileId,
                        file: file
                    });
                    fileIdCounter++;
                    $(this).closest('div').find('.help-block-error').remove();
                    var reader = new FileReader();
                    reader.fileName = file.name;
                    reader.fileId = fileId;
                    reader.onload = function(e) {
                        var html = '<div class="att-img-preview margin-top-5"><img src="' + e.target.result + '" style="display: inline-block; max-width: 50px;max-height: 100px; margin-top: 10px;  margin-left: 10px;"><span class="attach-img-name ml-1">' + e.target.fileName + '</span><a href="javascipt:void(0);" class="remove-attach-img ml-4" id="' + e.target.fileId + '" data-fileid="' + e.target.fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a>';
                        $("#v_attachment_preview").append(html);
                        //$('#banner_img_preview').attr('src', e.target.result).removeClass('hide');
                    }
                    var count = parseInt(key) + 1;
                    $('.file-input-button').append('<input name="v_attachment[]" id="v_attachment_' + count + '" type="file" class="hide v_attachment" multiple="" />');
                    $("#v_attachment_trriger").attr('data-key', count);
                    reader.readAsDataURL(file);
                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    $("#login_img_preview").empty();
                    //$('#banner_img_preview').attr('src', '').addClass('hide');
                    $('#v_banner_image').val('');
                    return false;
                }
                names.push($(this).get(0).files[i].name);
            }
            //console.log(names);
        });
        $(this).on("click", ".remove-attach-img", function(e) {
            e.preventDefault();
            var fileId = $(this).parent().children("a").data("fileid");
            for (var i = 0; i < attachmentFiles.length; ++i) {
                if (attachmentFiles[i].id === fileId) {
                    attachmentFiles.splice(i, 1);
                }
            }

            $(this).parent().remove();
        });
    });
</script>



<script>
    $(document).ready(function() {
        $('.spinner-add-edit-form').hide();
    });
    $("#frmEdit").submit(function() {
        var form = $("#frmEdit");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');
        if ($('#v_cms_content').length > 0) {
            CKEDITOR.instances.v_cms_content.updateElement();
            $('#v_cms_content').val(CKEDITOR.instances['v_cms_content'].getData());
        }
        if ($('#topic_desc').length > 0) {
            CKEDITOR.instances.topic_desc.updateElement();
            $('#topic_desc').val(CKEDITOR.instances['topic_desc'].getData());
        }

        if ($('#section_desc').length > 0) {
            CKEDITOR.instances.section_desc.updateElement();
            $('#section_desc').val(CKEDITOR.instances['section_desc'].getData());
        }

        if ($('#t_full_description').length > 0) {
            CKEDITOR.instances.t_full_description.updateElement();
            $('#t_full_description').val(CKEDITOR.instances['t_full_description'].getData());
        }
        if ($('#t_terms_conditions').length > 0) {
            CKEDITOR.instances.t_terms_conditions.updateElement();
            $('#t_terms_conditions').val(CKEDITOR.instances['t_terms_conditions'].getData());
        }
        if ($('#t_check_in_information').length > 0) {
            CKEDITOR.instances.t_check_in_information.updateElement();
            $('#t_check_in_information').val(CKEDITOR.instances['t_check_in_information'].getData());
        }

        if (form_valid("#frmEdit")) {
            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEdit')[0]);
            if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                    formData.append("v_application_images[]", attachmentFiles[i].file);
                }
                attachmentFiles = [];
            }
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEdit").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                beforeSend: function() {
                    $('.spinner-add-edit-form').show();
                },
                success: function(data) {
                    $('.spinner-add-edit-form').hide();
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function() {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            //window.location.href = $("#redirect_url").val();
                            $('#frmAdd_new').trigger("reset");
                            $('.selectpicker').selectpicker('refresh');
                            $('.form-content').hide();
                            $(".table-content").addClass("col-xl-12 col-lg-12 col-md-12 col-sm-12");
                            $(".table-content").removeClass("col-xl-9 col-lg-9 col-md-9 col-sm-9");
                            toastr.success('Reply sent.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        } else {
                            //window.location = strstr($("#frmEdit").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('.selectpicker').selectpicker('refresh');
                            $('.form-content').hide();
                            toastr.success('Reply sent.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                    } else {
                        form.find('.duplicate_name_error').show();
                        $("#btn_usp_intro").text("Save");
                        $("#btn_usp_intro").append("<i class='fa fa-check-square-o'></i>");
                        $(data).each(function(i, val) {

                            $.each(val, function(key, v) {
                                $('#' + key).closest('.form-group').addClass('has-error');
                                $('#error_' + key).show();
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Please try again later.', 'error!');
                    }
                }
            });
        } else {
            save_and_continue_flag = false;
        }
        return false;
    });
</script>
