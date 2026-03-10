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
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}customers">Users - Customers</a></li>
                <li class="breadcrumb-item active"  aria-current="page">{{ $title }}</li>
            </ol>
        </nav>
        @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
            <a class="btn btn-primary" href="{{ ADMIN_URL }}customer/view/{{$id}}" > View Customer</a>
        @endif
    </div>
    <div class="row layout-top-spacing" id="place-order-page">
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
                        <div class="col-md-12">
                            <div class="card1">
                                <form  action="{{action('Admin\CustomersController@anyEdit',array('id' => $id))}}" class="form-horizontal" id="frmEdit" method="POST" onsubmit="return false;">
                                    <h3>{{ $title }} </h3>
                                    <input type="hidden" name="for" value="Customer" id="request_for">
                                    <input type="hidden" value="{{ action('Admin\CustomersController@getIndex') }}" name="redirect_url" id="redirect_url">
                                    <h5>Customer ID : <span>{{ $record->v_cust_id }}</span></h5>
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label class="col-form-label">First Name <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control required alpha mr-1" name="firstname" placeholder="First Name" id="v_firstname" value="{{ $record->v_firstname }}"/>
                                                @if ($errors->has('firstname'))
                                                <span class="help-block help-block-error" >{{ $errors->first('firstname') }}</span>
                                                @endif 
                                            </div>
                                        </div> 
                                        <div class="col">
                                            <div class="form-group">
                                                <label class="col-form-label">Last Name <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control required alpha" name="lastname" placeholder="Last Name" id="v_lastname" value="{{ $record->v_lastname }}"/>
                                                @if ($errors->has('lastname'))
                                                <span class="help-block help-block-error" >{{ $errors->first('lastname') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-form-label">
                                            Email
                                            <span class="text-danger">
                                                *
                                            </span>
                                        </label>
                                            <input type="text" class="form-control input-icon required email" name="v_email" placeholder="email" id="v_email" value="{{ $record->v_email }}"/>
                                            <div id="error_v_email" class="duplicate-error duplicate_name_error" style="display: none;color: #a94442;">Email already exits.</div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label class="col-form-label">Create Password </label>
                                               <input type="password" class="form-control input-icon validate_password" name="password" id="password" placeholder="Password"/>
                                            </div>
                                        </div> 
                                        <div class="col">
                                            <div class="form-group">
                                                <label class="col-form-label">Re-Enter Password</label>
                                                <input type="password" class="form-control input-icon" name="cpassword" equalTo="password" placeholder="Confirm Password"/>
                                            </div>
                                        </div>
                                    </div>
                                                    
                                    <div class="form-group">
                                        <label class="col-form-label">
                                            Status
                                            <span class="text-danger">
                                                *
                                            </span>
                                        </label>
                                        <div class="form-group">
                                            <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '1') checked="checked"; @endif @endif>
                                                <span class="slider"></span>
                                            </label>
                                        </div>
                                            <!-- <select class="form-control selectpicker input-icon" id="e_status" name="e_status">
                                                <option value="1" @if($record->e_status == '1') selected="selected" @endif>{{ACTIVE_STATUS}}</option>
                                                <option value="0" @if($record->e_status == '0') selected="selected" @endif>{{INACTIVE_STATUS}}</option>
                                            </select> -->
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="inputAddress">Mobile </label>
                                        <input type="text" class="form-control digits error-next" placeholder="Phone" name="phone" value="{{ $record->v_phone }}" >
                                    </div>
                            
                                    <div class="form-group">
                                        <label for="inputAddress">Company Name </label>
                                        <input type="text" class="form-control" placeholder="Company name" name="v_company_name" value="{{ $record->v_company_name }}" > 
                                    </div>
                            
                                    <div class="form-group">
                                        <label for="inputAddress">Cc Email </label>
                                        <input type="email" class="form-control" placeholder="Company Email" name="v_comp_email" value="{{ $record->v_comp_email }}" >
                                    </div>
                                    <?php
                                    $data = explode("$$", $record->v_address_line_1);
                                    $v_address_line_1 = '';
                                    $v_address_line_2 = '';
                                    $v_city = '';
                                    $v_state = '';
                                    $v_zipcode = '';
                                    if (count($data) > 1) {
                                        $record->v_address_line_1 = $data[0];
                                        $record->v_address_line_2 = ($data[1] ? $data[1] : '');
                                        $record->v_city = ($data[2] ?  $data[2] : '');
                                        $record->v_state = ($data[3] ? $data[3] : '');
                                        $record->v_zipcode = ($data[4] ? $data[4] : '');
                                    }
                                    ?>
                                    <div class="form-group">
                                        <label for="inputAddress">Address </label>
                                        <input type="text" class="form-control" placeholder="Address" name="v_address_line_1" value="{{ $record->v_address_line_1 }}" >
                                    </div>
                            
                                    <div class="form-group">
                                        <label for="inputAddress">Work/Company Mobile </label>
                                        <input type="text" class="form-control" placeholder="Company Mobile" name="v_comp_phone" value="{{ $record->v_comp_phone }}" >
                                    </div>
                            
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="inputAddress">City </label>
                                                <input type="text" class="form-control" placeholder="City" name="v_address_city" value="{{ $record->v_city }}" >
                                            </div>
                                        </div> 
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="inputAddress">State </label>
                                                <input type="text" class="form-control" placeholder="State" name="v_address_state" value="{{ $record->v_state }}" >
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="inputAddress">Zip </label>
                                                <input type="text" class="form-control" placeholder="Zip code" name="v_address_zipcode" value="{{ $record->v_zipcode }}" >
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-2 col-md-9">
                                                <button type="submit" class="btn btn-primary button-next"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Update </button>
                                                <a href="{{ ADMIN_URL }}customers" class="btn btn-outline-danger button-previous">Cancel </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<style>
    #place-order-page .placeorder-bg .card1 {
        padding: 16px 0 24px;
        max-width: 485px;
        margin: 0 auto;
        box-shadow: none !important;
    }
    .custom-file-container__custom-file__custom-file-control__button {
        background-color: #1b55e2;
        color: #fff;
        height: calc(1.4em + 1.4rem + 2px);
        line-height: normal;
    }
    .custom-file-container__custom-file__custom-file-control {
        border-radius: 4px;
        border: 1px solid #bfc9d4;
        color: #3b3f5c!important;
        font-size: 15px;
        background-color: #fff;
        height: calc(1.4em + 1.4rem + 2px);
        padding: .75rem 1.25rem;
    }
    .select-dropdown{
        transform: translate3d(0px, 48px, 0px) !important;
    }
    .text-area .btn{
        padding: 10px 10px !important;
    }
    .customer .mb-4{
            margin-bottom: 0 !important;
        }
    </style>
<script>
    $(document).ready(function () {
        $('#e_user_type').change(function () {
            var user_type = $(this).val();

            if (user_type == 'Designer') {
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