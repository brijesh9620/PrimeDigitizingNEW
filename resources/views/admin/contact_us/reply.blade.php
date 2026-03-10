@extends('admin.layouts.default')
@section('content')
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-edit"></i> {{ $title }}
                </div>
            </div>
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal contact_form_reply" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\ContactUsController@anyReply',array('id'=>$id) )}}" enctype="multipart/form-data">
                    <input type="hidden" name="redirect_url" id="redirect_url" value="{{action('Admin\ContactUsController@getIndex')}}">
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Contact Name:
                                        </label>
                                        <div class="col-md-4">
                                            {{$contact->v_name}}
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Contact Email:
                                        </label>
                                        <div class="col-md-4">
                                            {{$contact->v_email}}
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Contact Message:
                                        </label>
                                        <div class="col-md-4">
                                            {!! nl2br($contact->t_message) !!}
                                        </div>
                                    </div>
                                    @if($contact->t_reply_content != '')
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Reply Subject:
                                        </label>
                                        <div class="col-md-4">
                                            {{$contact->v_subject}}
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Reply Message:
                                        </label>
                                        <div class="col-md-4">
                                            {!! nl2br($contact->t_reply_content) !!}
                                        </div>
                                    </div>
                                    @else

                                    <div><br /></div>
                                    <div><h3><strong>Reply Message</strong></h3></div>
                                    <div><br /></div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Subject:
                                        </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control input-icon" name="v_subject" placeholder="Subject" id="v_subject" value="Reply: Prime Digitizing"/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2">
                                            Reply Message:
                                        </label>
                                        <div class="col-md-6">
                                            <textarea name="v_reply_content" class="form-control input-icon" placeholder="Reply Message" rows="8"></textarea>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @if($contact->t_reply_content == '')
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-9">
                                    <button type="submit" class="btn blue-madison button-next">Send  <i class="fa fa-send-o"></i></button>
                                    <a href="{{ ADMIN_URL }}contact_us" class=" btn btn-outline-danger button-previous">Cancel </a>

                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
    $('#file_input_trriger').click(function() {
    $('#v_banner_image').trigger('click');
    });
    $('#v_banner_image').change(function(){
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

@stop
