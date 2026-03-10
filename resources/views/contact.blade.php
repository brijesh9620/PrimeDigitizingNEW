
@extends('layouts.default')
@section('css')
<link href="{{FRONT_ASSET_URL}}css/contact.css" rel="stylesheet" />
@stop

@section('js')
<script src='https://www.google.com/recaptcha/api.js'></script>
@stop

@section('content')

{{--  <div class="inner-banner wow zoomIn" style="background-image: url({{FRONT_ASSET_URL}}images/contact-banner.jpg);">
<div class="container">
    <h1>{{$title}}</h1>
</div>
</div> --}}
<!-- .inner-banner -->

<section class="contact-bg inner-page contact-page">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-9 col-md-9 col-lg-6 mx-auto">
                <div class="heading">
                    <h2>Contact us</h2>
                    <p>Have something on your mind? Send us a message and one of our team members will get back to you within 24 hours. Or have a simple question?  
                        <!-- <a href="{{SITE_URL}}faqs">Check out our FAQs</a> -->
                    </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-sm-9 col-md-9 col-lg-6 mx-auto">
                <div class="contact-form">
                    @if(Session::has('success_contact'))
                    <div class="Metronic-alerts alert show alert-success fade in">
                        <i class="fa-lg fa fa-check "></i>
                        <span class="message">{!!Session::get('success_contact')!!}</span>
                    </div>
                    @endif
                    <form action="{{action('ContactController@contactForm')}}" id="contactFrm" method="POST" enctype="multipart/form-data">
                        @if(!auth()->guard('web')->check())
                        <div class="form-inline">
                            <label class="">Full name<span class="text-danger">*</span></label>
                            <input name="v_name" type="text" class="form-control required" value="{{ old('v_name') }}" placeholder="Full Name">
                            @if ($errors->has('v_name'))
                            <span class="help-block help-block-error">{{ $errors->first('v_name') }}</span>
                            @endif
                        </div>
                        <div class="form-inline">
                            <label class="">Email ID<span class="text-danger">*</span></label>
                            <input class="form-control required email" name="v_email" type="email" value="{{ old('v_email') }}" placeholder="Email">
                            @if ($errors->has('v_email'))
                            <span class="help-block help-block-error">{{ $errors->first('v_email') }}</span>
                            @endif
                        </div>
                        <div class="form-inline" style="position: relative;">
                            <label class="">Phone number</label>
                            <input class="form-control digits" name="v_phone" type="tel" value="{{ old('v_phone') }}"  maxlength="10" placeholder="Phone">
                            @if ($errors->has('v_phone'))
                            <span class="help-block help-block-error">{{ $errors->first('v_phone') }}</span>
                            @endif
                        </div>
                        <div class="form-inline" style="position: relative;">
                            <label class="">Company name</label>
                            <input class="form-control" name="v_company_name" type="tel" value="{{ old('v_company_name') }}"  placeholder="Company name">
                            @if ($errors->has('v_company_name'))
                            <span class="help-block help-block-error">{{ $errors->first('v_company_name') }}</span>
                            @endif
                        </div>
                        @endif
                        <div class="message-box form-inline">
                            <label>What would you like to discuss about?<span class="text-danger">*</span></label>
                            <textarea class="form-control required" name="t_message" placeholder="Enter your comments here..." cols="" rows="">{{ old('t_message') }}</textarea>
                            @if ($errors->has('t_message'))
                            <span class="help-block help-block-error">{{ $errors->first('t_message') }}</span>
                            @endif
                        </div>
                        <div class="form-inline attach-box">
                            <span class="btn btn-secondary sample_image_file_button" id="sample_image_file_button" data-key="1" type="button">Attach file</span>  
                            <!-- <span class="file-name ml-1"></span> 
                            <input type="file" name="attach_file" id="sample_image_file_1" class="sample_image_file" style="display: none;"> -->
                            <input name="attach_file[]" id="sample_image_file_1" type="file" class="hide sample_image_file" multiple="" />
                            <div id="file-name">
                            </div>
                        </div>
                        <div class="form-inline recaptcha-row">
                            <div class="g-recaptcha" data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}"  style="text-align: center"> </div>
                            @if ($errors->has('g-recaptcha-response'))
                            <span class="help-block help-block-error">Please ensure that you are a human! </span>
                            @endif
                        </div>
                        <div class="form-inline submitBtn">
                            <button type="submit" class="btn btn-primary" style="width: 100%;"><span class="allow-loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span>Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


<script>
@if (Session::has('success_contact') || Session::has('success_contact'))
        $('html, body').animate({
scrollTop: $('.place-order-frm').first().offset().top - 200
}, 1000);
        @endif

$(document).ready(function () {
    if ($('.help-block-error').length > 0) {
        $('html, body').animate({
            scrollTop: $('.help-block-error').first().offset().top - 200
        }, 1000);
    }

    /*$(document).on('click', '.sample_image_file_button', function () {
        $('#sample_image_file_1').trigger('click');
    });

    $(document).on('change', '#sample_image_file_1', function () {
        var file = this.files[0];
        var str = file.name;
        if (file) {
            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' || file.type == 'application/pdf') {
                $(this).closest('div').find('.help-block-error').remove();
                $(this).closest('div').find('.file-name').text(file.name);
            } else {
                $(this).closest('div').find('.file-name').text('');
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg) and PDF file.', 'Error!');
                $(this).val('');
                return false;
            }
        } else {
            $(this).closest('div').find('.file-name').text('');
            toastr.error('Sample File name should contains OrderID.', 'Error!');
            $(this).val('');
            return false;
        }
    });*/
});

    var key = '';
    var fileIdCounter = 0;
    var attachmentFiles = [];
    $(document).ready(function() {
        $('#sample_image_file_button').click(function() {
            key = $(this).attr('data-key');
            $(document).find('#sample_image_file_'+key).trigger('click');
        });
        $(document).on('change', '.sample_image_file', function () {
            var names = [];
            var html = '';
            for (var i = 0; i < $(this).get(0).files.length; ++i) {
                var file = $(this).get(0).files[i];
                if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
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
                        var html = '<div class="att-img-preview margin-top-5"><img class="contact_attach" src="'+e.target.result+'"><span class="attach-img-name ml-1">' + e.target.fileName + '</span><a href="javascipt:void(0);" class="remove-attach-img ml-4" id="' + e.target.fileId + '" data-fileid="' + e.target.fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a>';
                        $("#file-name").append(html);
                        //$('#banner_img_preview').attr('src', e.target.result).removeClass('hide');
                        }
                        var count = parseInt(key) + 1;
                        $('.attach-box').append('<input name="attach_file[]" id="sample_image_file_'+count+'" type="file" class="hide sample_image_file" multiple="" />');
                        $("#sample_image_file_button").attr('data-key',count);
                        reader.readAsDataURL(file);
                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    //$("#login_img_preview").empty();
                    //$('#banner_img_preview').attr('src', '').addClass('hide');
                    //$('#v_banner_image').val('');
                    return false;
                }
                names.push($(this).get(0).files[i].name);
            }
            //console.log(names);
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
    });

    $('#contactFrm').submit(function (e) {
        e.preventDefault();
        var form = $(this);
        form.find(".form-row").removeClass('has-error');
        if (form_valid('#contactFrm')) {

            var rcres = grecaptcha.getResponse();
            if (rcres.length) {
                var curObj = $(this);
                curObj.find('button[type=submit]').attr('disabled', 'disabled');
                var formData = new FormData($('#contactFrm')[0]);
                if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                    for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                        formData.append("v_application_images[]", attachmentFiles[i].file);
                    }
                    attachmentFiles = [];
                }
                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: $("#contactFrm").attr("action"),
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    timeout: 600000,
                    success: function (data) {
                        curObj.find('button[type=submit]').removeAttr('disabled');
                        if (data.message == 'TRUE') {
                            $(document).find('.allow-loader').removeClass('hide');
                            window.location.href = data.redirect_url;
                        }
                    }
                });
            } else {
                if ($('.recaptcha-row').find('.help-block-error').length == 0) {
                    $('.recaptcha-row').append('<span class="help-block help-block-error">Please ensure that you are a human! </span>')
                } else {
                    $('.recaptcha-row').find('.help-block-error').show();
                }

                return false;
            }
            $(document).find('.allow-loader').removeClass('hide');
        } else {
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 100
            }, 1000);
            return false;
        }
        return false;
    });

</script>
@stop
