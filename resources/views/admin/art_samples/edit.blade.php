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
                <form role="form" method="post" class="form-horizontal" id="frmEdit" name="frmEdit" onsubmit="return false;" action="{{action('Admin\ArtSamplesController@anyEdit', array('id'=> $record->id) )}}" enctype="multipart/form-data">
                    
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
							    <div class="tab-pane active" id="tab1">
									<div class="form-group">
										<label class="control-label col-md-2">
											Title:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required alpha" name="v_title" placeholder="Title" id="v_title" value="{{ $record->v_title }}"/>
										</div>
									</div>

									<div class="form-group">
										<label class="control-label col-md-2">
											Sample Image: <span class="redLabel"> * </span>
										</label>
										<div class="col-md-9">
											<button class="btn btn-default" type="button" id="sample_file_input_trriger">Select Image</button>
											<input name="v_sample_img" id="v_sample_img" type="file" class="hide"  />
											<img src="{{ SITE_URL.'view-image/'. $record->v_sample_img }}" id="banner_img_preview" class="" style="display: block; width: 200px; margin-top: 10px;">
										</div>
									</div>

									<div class="form-group">
										<label class="control-label col-md-2">
											Upload Designer File: <span class="redLabel"> * </span>
										</label>
										<div class="col-md-9">
											<button class="btn btn-default" type="button" id="designer_file_input_trriger">Select File</button>
											<span class="file-text"><a href="{{ ADMIN_URL.'download-file/'. $record->v_sample_img }}" download="">Download</a></span>
											<input name="v_design_file" id="v_design_file" type="file" class="hide"  />
											
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-md-2">
												Sample Type:
										</label>
										<div class="col-md-4">
											<select class="form-control input-icon" id="e_sample_type" name="e_sample_type">
												<option value="" >--Select--</option>
												<option value="Free" {{ $record->e_sample_type == 'Free' ? 'selected' : ''}}>Free </option>
												<option value="Paid" {{ $record->e_sample_type == 'Paid' ? 'selected' : ''}}>Paid</option>
											</select>
										</div>
									</div>
									<div class="form-group price-div {{ $record->e_sample_type == 'Free' ? 'hide' : '' }}">
										<label class="control-label col-md-2">
											Price:
											<span class="redLabel"> * </span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon number" name="d_price" placeholder="Price" id="d_price" value="{{ $record->d_price }}"/>
										</div>
									</div>

                                    <div class="form-group">
										<label class="control-label col-md-2">
											 Status:
										</label>
										<div class="col-md-4">
											<select class="form-control input-icon" id="v_status" name="v_status">
                                                <option value="1" {{$record->e_status == '1' ? 'selected' : ''}}>{{ACTIVE_STATUS}}</option>
                                                <option value="0" {{$record->e_status == '0' ? 'selected' : ''}}>{{INACTIVE_STATUS}}</option>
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
                                    <a href="{{ ADMIN_URL }}art-samples" class=" btn btn-outline-danger button-previous">Cancel </a>
                                   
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
		$('#sample_file_input_trriger').click(function() {
			$('#v_sample_img').trigger('click');
		});

		$('#designer_file_input_trriger').click(function() {
			$('#v_design_file').trigger('click');
		});

		$('#v_sample_img').change(function(){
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
				$('#v_sample_img').val('');
				return false;
			}
		});

		$('#v_design_file').change(function(){
			var file = this.files[0];
			
			if (1/* file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' */) {
				$(this).closest('div').find('.help-block-error').remove();
				$('.file-text').text(file.name);

			} else {
				toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
				$('#v_design_file').val('');
				return false;
			}
		});

		$('#e_sample_type').change(function() {
			let value = $(this).val();
			if(value == 'Free') {
				$('.price-div').addClass('hide');
				$('.price-div #d_price').removeClass('required');
			} else {
				$('.price-div').removeClass('hide');
				$('.price-div #d_price').addClass('required');
			}
		});
		
	});
</script>
	
@stop