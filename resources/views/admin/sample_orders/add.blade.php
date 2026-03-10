@extends('admin.layouts.default')
@section('content')
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
    		<div class="portlet-title">
    			<div class="caption">
    				<i class="fa fa-plus"></i> {{ $title }}
    			</div>
    		</div>
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal cms_form_add_edit" id="frmAdd" name="frmAdd" onsubmit="return false;" action="{{action('Admin\CMSPagesController@anyAdd')}}" enctype="multipart/form-data">
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
							    <div class="tab-pane active" id="tab1">
									<div class="form-group">
										<label class="control-label col-md-2">
											Page Title:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required alpha" name="v_title" placeholder="Title" id="v_title"/>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-md-2">
											Slug (Page Url):
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required alpha" name="v_slug" placeholder="Slug" id="v_slug"/>
											<div id="SlugUrlLink"></div>
										</div>
									</div>

                                    <div class="form-group">
										<label class="control-label col-md-2">
											Banner Image:
										</label>
										<div class="col-md-9">
											<button class="btn btn-default" type="button" id="file_input_trriger">Select Image</button>
											<input name="v_banner_image" id="v_banner_image" type="file" class=" hide"  />
											<img src="" id="banner_img_preview" class="hide" style="display: block; max-width: 100%; margin-top: 10px;">
										</div>
									</div>

									<div class="form-group">
										<label class="control-label col-md-2">
											Content:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-9">
                                            <textarea name="v_description" class="form-control input-icon required text_area ckeditor" placeholder="Content" rows="5"></textarea>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-md-2">
											Meta Title:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required" name="v_meta_title" placeholder="Meta Title" id="v_meta_title"/>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-md-2">
											Meta Keywords:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required" name="v_meta_keywords" placeholder="Meta Keywords" id="v_meta_keywords" maxlength="255"/>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-md-2">
											Meta Description:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required" name="v_meta_description" placeholder="Meta Description" id="v_meta_description" maxlength="500"/>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-md-2">
											List Order:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required digits" name="v_order" placeholder="Order" id="v_order" maxlength="500"/>
										</div>
									</div>

                                    <div class="form-group">
										<label class="control-label col-md-2">
											 Status:
										</label>
										<div class="col-md-4">
											<select class="form-control input-icon" id="v_status" name="v_status">
                                                <option value="1" >{{ACTIVE_STATUS}}</option>
                                                <option value="0" >{{INACTIVE_STATUS}}</option>
                                            </select>
										</div>
		                            </div>
                                </div>
						     </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-9">
                                 <button type="submit" class="btn blue-madison button-next">Save  <i class="fa fa-check-square-o "></i></button>
                                    <a href="{{ ADMIN_URL }}cms-pages" class=" btn btn-outline-danger button-previous">Cancel </a>
                                </div>
                            </div>
                        </div>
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
		$('#v_slug').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g,"-"));
        $("#SlugUrlLink").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g,"-"));
	});
	$('#v_slug').keyup(function() {
		let value = $(this).val();
		$('#v_slug').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g,"-"));
        $("#SlugUrlLink").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g,"-"));
	});	
})
</script>
@stop