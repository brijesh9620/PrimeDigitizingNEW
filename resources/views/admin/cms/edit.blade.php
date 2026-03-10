@extends(ADMIN_LAYOUT)
@section('content')
<div class="layout-px-spacing">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{$title}}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}cms-pages">Settings - Pages</a></li>
        <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
    </ol>
</nav>
</div>

<div class="row layout-top-spacing">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 layout-spacing placeorder-bg">
        <div class="bio layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <div class="alert alert-success display-hide" id="status_success">
                    <span class="close" data-close="alert"></span>
                    {{STATUS_SUCCESS}}
                </div>
                <div class="alert alert-danger display-hide" id="status_error">
                    <span class="close" data-close="alert"></span>
                    {{STATUS_ERROR}}
                </div>
                @if(Session::has('success-message'))
                <div class="Metronic-alerts alert alert-success fade in show">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                    <i class="fa-lg fa fa-check "></i>
                    <span class="message">{!!Session::get('success-message')!!}</span>
                </div>
                @endif
                @if(Session::has('error-message'))
                <div class="Metronic-alerts alert alert-danger fade in show">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                    <i class="fa-lg fa fa-close "></i>
                    <span class="message">{!!Session::get('error-message')!!}</span>
                </div>
                @endif
                <div class="row">

                    <div class="col-lg-6 offset-lg-3">
                        <div class="row">
                            <div class="col-lg-12 mx-auto">
                                <h3 class="">{{$title}}</h3>
                                <form role="form" method="post" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\CMSPagesController@anyEdit',array('id'=>$id) )}}" enctype="multipart/form-data">
                                    <input type="hidden" value="{{ action('Admin\CMSPagesController@getIndex') }}" name="redirect_url" id="redirect_url">
                                    <input type="hidden" name="for" value="Page" id="request_for">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="inputAddress" class="control-label">Page Title</label>
                                                <input type="hidden" name="for" value="Page" id="request_for">
                                                <input type="text" class="form-control input-icon required alpha" name="v_title" placeholder="Title" id="v_title_edit"  value="{{$modelCms->v_title}}"/>
                                                @if ($errors->has('v_title'))
                                                <span class="help-block help-block-error" >{{ $errors->first('v_title') }}</span>
                                                @endif 
                                            </div>
                                        </div>
                                    </div>

                                    @if($modelCms->e_page_type != 'Permanent')
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="inputAddress" class="control-label">Slug (Page Url)</label>
                                                @if($modelCms->e_page_type == 'Dynamic')
                                                <input type="text" class="form-control input-icon required alpha" name="v_slug" placeholder="Slug" id="v_slug_edit" value="{{$modelCms->v_slug}}"/>
                                                @else 
                                                <input type="hidden" class="form-control input-icon alpha" name="v_slug" placeholder="Slug" id="v_slug_edit" value="{{$modelCms->v_slug}}"/>
                                                @endif
                                                <div id="SlugUrlLink_edit">{{ SITE_URL.$modelCms->v_slug }}</div>
                                                @if ($errors->has('v_slug'))
                                                <span class="help-block help-block-error" >{{ $errors->first('v_slug') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="inputAddress" class="control-label">Banner Image</label>
                                                <div class="form-group">
                                                    <button class="btn btn-outline-primary" type="button" id="file_input_edit_trriger">Select Image</button>
                                                    <input name="v_banner_image" id="v_banner_edit_image" type="file" class="hide"  />
                                                    <img src="{{ $modelCms->v_banner_image != null && $modelCms->v_banner_image != '' && Storage::disk('s3')->exists(BANNERS_PATH . '/' . $modelCms->v_banner_image) ? \App\Http\Controllers\AuthenticateController::getURI($modelCms->v_banner_image, 'banner') : '' }}" id="banner_img_preview" class="{{ $modelCms->v_banner_image != null && $modelCms->v_banner_image != '' && Storage::disk('s3')->exists(BANNERS_PATH . '/' . $modelCms->v_banner_image) ? '' : 'hide' }}" style="display: block; max-width: 100%; margin-top: 10px;">
                                                </div>
                                                @if ($errors->has('v_banner_image'))
                                                <span class="help-block help-block-error" >{{ $errors->first('v_banner_image') }}</span>
                                                @endif 
                                            </div>
                                        </div>
                                    </div>
                                    @endif 

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="inputAddress" class="control-label">Meta Title <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control input-icon required" name="v_meta_title" placeholder="Meta Title" id="v_meta_title" value="{{ $modelCms->v_meta_title }}"/>
                                                @if ($errors->has('v_meta_title'))
                                                <span class="help-block help-block-error" >{{ $errors->first('v_meta_title') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="inputAddress" class="control-label">Meta Keywords <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control input-icon required" name="v_meta_keywords" placeholder="Meta Keywords" id="v_meta_keywords" maxlength="255" value="{{ $modelCms->v_meta_keywords }}"/>
                                                @if ($errors->has('v_meta_keywords'))
                                                <span class="help-block help-block-error" >{{ $errors->first('v_meta_keywords') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="inputAddress" class="control-label">Meta Description <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control input-icon required" name="v_meta_description" placeholder="Meta Description" id="v_meta_description" maxlength="500" value="{{ $modelCms->v_meta_description }}"/>
                                                @if ($errors->has('v_meta_description'))
                                                <span class="help-block help-block-error" >{{ $errors->first('v_meta_description') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    @if($modelCms->e_page_type != 'Permanent')
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="inputAddress" class="control-label">List Order <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control input-icon required digits" name="v_order" placeholder="Order" id="v_order" maxlength="500" value="{{ $modelCms->i_order }}"/>
                                                @if ($errors->has('v_order'))
                                                <span class="help-block help-block-error" >{{ $errors->first('v_order') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    @if($modelCms->e_page_type == 'Dynamic')
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="inputState" class="control-label">Status</label>
                                                <div class="form-group">
                                                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                        <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" @if(old('e_status', empty($modelCms))) " "; @else @if($modelCms->e_status == '1') checked="checked"; @endif @endif>
                                                               <span class="slider"></span>
                                                    </label>
                                                </div>
                                                @if ($errors->has('e_status'))
                                                <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                                                @endif 
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="inputAddress" class="control-label">Content 
                                                    <span class="text-danger"> *</span>
                                                </label>
                                                <textarea name="v_description" id="v_description" class="form-control input-icon  text_area required" placeholder="Content" rows="5">{{str_replace('[SITE_URL]', SITE_URL, str_replace('[site_url]', SITE_URL, $modelCms->t_content)) }}</textarea>
                                                @if ($errors->has('v_description'))
                                                <span class="help-block help-block-error" >{{ $errors->first('v_description') }}</span>
                                                @endif 
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <button type="submit" class="btn btn-primary mt-3" id="cms_submit"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                    <a href="{{ ADMIN_URL }}cms-pages" class="btn btn-outline-danger button-previous mt-3">Cancel </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    $(document).ready(function() {
    $('#v_description').ckeditor({
    extraAllowedContent: 'span;ul;li;table;td;style;*[id];*(*);*{*}',
            height: '500px',
    });
    CKEDITOR.instances.v_description.on('change', function() { CKEDITOR.instances.v_description.updateElement(); });
    CKEDITOR.instances.v_description.on('blur', function() { CKEDITOR.instances.v_description.updateElement(); });
    $("#cms_submit").click(function(){
    CKEDITOR.instances.v_description.updateElement();
    });
    $(document).on('click', '#file_input_edit_trriger', function() {
    $(document).find('#v_banner_edit_image').trigger('click');
    });
    $(document).on('change', '#v_banner_edit_image', function(){
    var file = this.files[0];
    if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
    $(this).closest('div').find('.help-block-error').remove();
    var reader = new FileReader();
    reader.onload = function(e) {
    $('#banner_img_edit_preview').attr('src', e.target.result).removeClass('hide');
    }
    reader.readAsDataURL(file);
    } else {
    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
    $('#banner_img_edit_preview').attr('src', '').addClass('hide');
    $('#v_banner_edit_image').val('');
    return false;
    }
    });
    $(document).on('keyup', '#v_title_edit', function(){
    let value = $(this).val();
    $('#v_slug_edit').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
    $("#SlugUrlLink_edit").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
    });
    $(document).on('keyup', '#v_slug_edit', function(){
    let value = $(this).val();
    $('#v_slug_edit').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
    $("#SlugUrlLink_edit").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
    });
    })
</script>

@stop