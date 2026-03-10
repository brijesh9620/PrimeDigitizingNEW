@extends(ADMIN_LAYOUT)
@section('content')
<style>
    .error-inner{color:red;}
    svg.feather-eye{
        position: absolute;
        top: 42px;
        right: 23px;
        color: #888ea8;
        fill: rgba(0, 23, 55, 0.08);
        width: 17px;
        cursor: pointer;
    }
</style>
<div class="layout-px-spacing table-order-pagi-half">

    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
    </div> --}}
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
        <li class="breadcrumb-item active"  aria-current="page">Users - {{ $title }}</li>
    </ol>
</nav>
</div>
<div class="row layout-top-spacing admin-user-tabel" id="cancel-row">

    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h4>{{ $title }} List</h4>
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

            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover table-bordered " id="datatable_ajax">
                    <thead>                
                        <tr role="row" class="heading">
                            <th class="userid" width="10%">
                                User Id
                            </th> 
                            <th class="fullname">
                                Full Name
                            </th>
                            <th class="username">
                                Username
                            </th>
                            <th class="emailId">
                                Email ID
                            </th>
                            <th class="userType">User Type</th>
                            <th class="status">Status</th>
                            <th class="actions no-sort">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            <td class="userid" rowspan="1" colspan="1">
                                <input type="text" name="user_id" class="form-control form-filter input-sm"/>
                            </td>
                            <td class="fullname" rowspan="1" colspan="1">
                                <input type="text" name="v_firstname" class="form-control form-filter input-sm"/>
                            </td>
                            <td class="username" rowspan="1" colspan="1">
                                <input type="text" name="v_username" class="form-control form-filter input-sm"/>
                            </td>
                            <td class="emailId" rowspan="1" colspan="1">
                                <input type="text" name="v_email" class="form-control form-filter input-sm"/>
                            </td>
                            <td class="userType" rowspan="1" colspan="1">
                                <div class="filter-selectpicker select-filter">
                                    <select class="form-filter selectpicker" id="e_user_type" name="e_user_type">
                                        <option value="">Select</option>
                                        <option value="Admin">Admin</option>
                                        <option value="Designer">Designer</option>
                                        <option value="Support">Support User</option>
                                        <option value="Quality Control">Quality Control</option>
                                        <option value="Sampling User">Sampling User</option>
                                        <option value="SEO">SEO User</option>
                                    </select>
                                </div>
                            </td>
                            <td class="status" rowspan="1" colspan="1">
                                <div class="filter-selectpicker select-filter">
                                    <select class="form-filter selectpicker" id="e_status" name="e_status">
                                        <option value="">Select</option>
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </td>
                            <td rowspan="1" class="actions" colspan="1">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary filter-submit "><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary filter-cancel"><i class="fa fa-times"></i> Reset</button>
                                </div>
                            </td>
                        </tr>                                
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
        <div class="widget-content widget-content-area br-6">
            <h4>Manage {{ $title }}</h4>
            <div class="add-form" id="add-form">
                <div class="table-responsive mb-4">
                    <form  action="{{action('Admin\AdminUserController@anyAdd')}}" class="form-horizontal" id="frmAdd_new" method="POST">
                        <input type="hidden" value="{{ action('Admin\AdminUserController@getIndex') }}" name="redirect_url" id="redirect_url">

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label for="inputAddress">First Name <span class="text-danger"> *</span></label>
                                    <input type="hidden" name="for" value="User" id="request_for">
                                    <input type="text" class="form-control form-control-sm input-icon required alphanumeric" name="v_firstname" id="v_firstname" placeholder="First Name">
                                    @if ($errors->has('v_firstname'))
                                    <span class="help-block help-block-error" >{{ $errors->first('v_firstname') }}</span>
                                    @endif
                                </div>
                            </div> 
                            <div class="col">
                                <div class="form-group">
                                    <label for="inputAddress">Last Name <span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control form-control-sm input-icon required alphanumeric" name="v_lastname" id="v_lastname" placeholder="Last Name">
                                    @if ($errors->has('v_lastname'))
                                    <span class="help-block help-block-error" >{{ $errors->first('v_lastname') }}</span>
                                    @endif 
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputAddress">Username <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control form-control-sm input-icon required alpha" name="v_username" id="v_username" placeholder="Username">
                            @if ($errors->has('v_username'))
                            <span class="help-block help-block-error" >{{ $errors->first('v_username') }}</span>
                            @endif 
                        </div>

                        <div class="form-group">
                            <label for="inputAddress">Email</label>
                            <input type="text" class="form-control form-control-sm input-icon email" name="v_email" placeholder="Email Address" id="v_email"/>
                            @if ($errors->has('v_email'))
                            <span class="help-block help-block-error" >{{ $errors->first('v_email') }}</span>
                            @endif 
                            <div id="error_v_email" class="duplicate-error " style="display: none;">Email Id already exits.</div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label for="inputAddress">Password <span class="text-danger"> *</span></label>
                                    <input type="password" class="form-control form-control-sm input-icon required validate_password" name="password" id="password" placeholder="Password" />
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-password" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    @if ($errors->has('password'))
                                    <span class="help-block help-block-error" >{{ $errors->first('password') }}</span>
                                    @endif
                                </div>
                            </div> 
                            <div class="col">
                                <div class="form-group">
                                    <label for="inputAddress">Confirm Password <span class="text-danger"> *</span></label>
                                    <input type="password" class="form-control form-control-sm input-icon required"  id='cpassword' name="cpassword" placeholder="Confirm password" equalTo="password"/>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-cpassword" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    @if ($errors->has('cpassword'))
                                    <span class="help-block help-block-error" >{{ $errors->first('cpassword') }}</span>
                                    @endif
                                </div> 
                            </div>
                        </div>

                        <div class="form-group user-type-dropdown">
                            <label for="type">User Type <span class="text-danger"> *</span></label>
                            <select class="form-control form-control-sm input-icon required selectpicker" id="e_user_type" name="e_user_type"  placeholder="user type">
                                <option value="">Select</option>
                                <option value="Admin">Admin</option>
                                <option value="Designer">Designer</option>
                                <option value="Support">Support User</option>
                                <option value="Quality Control">Quality Control</option>
                                <option value="Sampling User">Sampling User</option>
                                <option value="SEO">SEO User</option>
                            </select> 
                            @if ($errors->has('e_user_type'))
                            <span class="help-block help-block-error" >{{ $errors->first('e_user_type') }}</span>
                            @endif                                 
                        </div>

                        <div class="form-group">
                            <label for="inputState">Status <span class="text-danger"> *</span></label>
                            <!-- <select class="form-control form-control-sm input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                                <option value="">Select</option>
                                <option value="{{ACTIVE_STATUS}}" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == ACTIVE_STATUS) selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                <option value="{{INACTIVE_STATUS}}" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == INACTIVE_STATUS) selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                            </select> -->
                            <div class="form-group">
                                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                    <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" checked="checked">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            @if ($errors->has('e_status'))
                            <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                            @endif  
                        </div>
                        <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                        <button type="button" class="btn btn-outline-danger mt-3" id="reset_form">Cancel</button>
                    </form>
                </div>
            </div>
            <div class="edit-form" id="edit-form">
            </div>
        </div>
    </div>
</div>
</div>
<!-- <div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="row">
            <div class="col-md-12">
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="page-title caption"><strong><i class="icon-users"></i> {{ $title }}</strong></div>
                        <div class="actions">
                            <a class="btn blue-madison btn-circle" href="{{ ADMIN_URL }}users/add">
                                <i class="fa fa-plus"></i>
                                <span class="hidden-480">Add User</span>
                            </a>
                        </div>
                    </div>
                </div>       
                <div class="alert alert-success display-hide" id="status_success">
                    <span class="close" data-close="alert"></span>
                    Status changed successfully.
                </div>
                <div class="alert alert-danger display-hide" id="status_error">
                    <span class="close" data-close="alert"></span>
                    You have some form errors. Please check below.
                </div>              
                <div class="portlet-body">
                    <div class="table-container ">
                        @if(Session::has('success-message'))                    
                        <div class="Metronic-alerts alert alert-success fade in">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                            <i class="fa-lg fa fa-check "></i> 
                            <span class="message">{!!Session::get('success-message')!!}</span>
                        </div>
                        @endif

                        <div class="table-actions-wrapper">
                            <span></span>
                            <select class="table-group-action-input form-control input-inline input-small input-sm">
                                <option value="">Select...</option>
                                <option value="{{ACTIVE_STATUS}}">{{ACTIVE_STATUS}}</option>
                                <option value="{{INACTIVE_STATUS}}">{{INACTIVE_STATUS}}</option>
                                <option value="Delete">Delete</option>
                            </select>
                            <button class="btn btn-sm blue-madison table-group-action-submit btn-circle" id="bulk_action"><i class="fa fa-check"></i> Submit</button>
                            <input type="hidden"  class="table-group-action-url" value="<?php
echo
ADMIN_URL . 'users/bulk-action';
?>"/>
                        </div>
                        <table class="table table-striped table-hover table-bordered" id="datatable_ajax">
                            
                        </table>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div> -->
<script>
    $(document).ready(function () {
        var url = ADMIN_URL + 'users/list-ajax';
        TableAjax.init(url);
    });
    
    $(document).on("click", "#toggle-password", function(){
        var type = $("#password").attr('type');
        if (type == "password") {
            $("#password").attr('type', 'text');
        } else {
            $("#password").attr('type', 'password');
        }
    });
    $(document).on("click", "#toggle-cpassword", function(){
        var type = $("#cpassword").attr('type');
        if (type == "password") {
            $("#cpassword").attr('type', 'text');
        } else {
            $("#cpassword").attr('type', 'password');
        }
    });

    $(document).on('change', '#admin_user_status', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}users/edit-status/' + id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, e_status: status},
            success: function (data) {
                if ($.trim(data) == "TRUE") {
                    $('#status_success').show();
                    $('#status_error').hide();
                    setTimeout(function () {
                        $("#status_success").fadeOut(2000);
                    }, 4000);
                } else {
                    $('#status_success').hide();
                    $('#status_error').show();
                    setTimeout(function () {
                        $("#status_error").fadeOut(2000);
                    }, 4000);
                }
            }
        });
    });
</script>
@stop