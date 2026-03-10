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
                <form role="form" method="post" class="form-horizontal" id="frmAdd" name="frmAdd" onsubmit="return false;" action="{{action('Admin\AdminUserController@anyAdd')}}">
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
							    <div class="tab-pane active" id="tab1">
									<div class="form-group">
										<label class="control-label col-md-2">
											First Name:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required alpha" name="v_firstname" placeholder="First Name" id="v_firstname"/>
                                            
										</div>
									</div>
                                    <div class="form-group">
										<label class="control-label col-md-2">
											Last Name:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required alpha" name="v_lastname" placeholder="Last Name" id="v_lastname"/>
										</div>
									</div>
                                    <div class="form-group">
										<label class="control-label col-md-2">
											Email:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="text" class="form-control input-icon required email" name="v_email" placeholder="Email Address" id="v_email"/>
                                             <div id="error_v_email" class="duplicate-error " style="display: none;">Email Id already exits.</div>
										</div>
									</div>
                                    <div class="form-group">
										<label class="control-label col-md-2">
											Create Password:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="password" class="form-control input-icon required validate_password" name="password" id="password" placeholder="Password" />
										</div>
                                    </div>
                                    <div class="form-group">
										<label class="control-label col-md-2">
											Re-Enter Password:
											<span class="redLabel">
												*
											</span>
										</label>
										<div class="col-md-4">
											<input type="password" class="form-control input-icon required"  name="cpassword" placeholder="Confirm password" equalTo="password"/>
										</div>
									</div>
									<div class="form-group">
										<label class="control-label col-md-2">
											 User Type:
											 <span class="redLabel">*</span>
										</label>
										<div class="col-md-4">
											<select class="form-control required" id="e_user_type" name="e_user_type" placeholder="user type">
												<option value="">--Select User Type--</option>
                                                <option value="Admin">Admin</option>
                                                <option value="Manager">Manager</option>
                                                <option value="Designer">Designer</option>
                                            </select>
										</div>		                             
									</div>

									<div class="form-group managers-list hide">
										<label class="control-label col-md-2">
											 Manager:
											 <span class="redLabel">*</span>
										</label>
										<div class="col-md-4">
											<select class="form-control" id="i_manager_id" name="i_manager_id" placeholder="Manager">
												<option value="">--Select Manager--</option>
												@foreach($managers as $id => $name)
													<option value="{{ $id }}">{{ $name }}</option>
												@endforeach
                                            </select>
										</div>		                             
									</div>
								
                                    <div class="form-group">
										<label class="control-label col-md-2">
											 Status:                                             
										</label>
										<div class="col-md-4">
											<select class="form-control input-icon" id="e_status" name="e_status">
                                                <option value="{{ACTIVE_STATUS}}" >{{ACTIVE_STATUS}}</option>
                                                <option value="{{INACTIVE_STATUS}}" >{{INACTIVE_STATUS}}</option>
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
                                    <a href="{{ ADMIN_URL }}users" class=" btn btn-outline-danger button-previous">Cancel </a>
                                   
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
$(document).ready(function(){
	$('#e_user_type').change(function(){
		var user_type = $(this).val();

		if(user_type == 'Designer') {
			$('.managers-list').removeClass('hide');
			$('#i_manager_id').addClass('required');

		} else {
			$('.managers-list').addClass('hide');
			$('#i_manager_id').removeClass('required');
			$('#i_manager_id').val('');
		}
	});
});

</script>

@stop