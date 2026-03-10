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
        {{-- @if(auth()->guard('admin')->user()->e_user_type == 'Admin')
            <a class="btn btn-primary" href="{{ ADMIN_URL }}customer/add" > Add Customer</a>
        @endif --}}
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
                                <?php
                                $queryString = '';
                                $type = isset($_GET['type']) ? $_GET['type'] : '';
                                if ($type != '') {
                                    $queryString = '?type=' . $type;
                                }
                                ?>
                                <form  action="{{url(ADMIN_URL.'customer/store'.$queryString)}}" class="form-horizontal" id="frmAdd_new" method="POST" enctype="multipart/form-data">
                                    <h3>{{ $title }} </h3>
                                    <input type="hidden" name="for" value="Customer" id="request_for">
                                    <input type="hidden" value="{{ action('Admin\CustomersController@getIndex') }}" name="redirect_url" id="redirect_url">
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label class="col-form-label">First Name <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control required alpha mr-1" name="firstname" placeholder="First Name" id="v_firstname" value=""/>
                                                @if ($errors->has('firstname'))
                                                <span class="help-block help-block-error" >{{ $errors->first('firstname') }}</span>
                                                @endif 
                                            </div>
                                        </div> 
                                        <div class="col">
                                            <div class="form-group">
                                                <label class="col-form-label">Last Name <span class="text-danger"> *</span></label>
                                                <input type="text" class="form-control required alpha" name="lastname" placeholder="Last Name" id="v_lastname" value=""/>
                                                @if ($errors->has('firstname'))
                                                <span class="help-block help-block-error" >{{ $errors->first('firstname') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group custome-m">
                                        <label class="col-form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" autocomplete="off" class="form-control input-icon required email" name="email" placeholder="email" id="email" value=""/>
                                        <div id="error_v_email" class="duplicate-error duplicate_name_error" style="display: none;color: #a94442;">Email already exits.</div>
                                        @if ($errors->has('email'))
                                        <span class="help-block help-block-error">{{ $errors->first('email') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group custome-m">
                                        <label class="col-form-label">Mobile </label>
                                        <input type="text" class="form-control digits error-next " placeholder="Phone" name="phone">
                                    </div>
                                <!--                                    <div class="form-row col-md-12">
                                    <div class="col-md-6 custome-m">
                                        <label>Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control input-icon required validate_password" name="password" id="password" placeholder="Password" />
                                    </div>
                                    <div class="col-md-6 custome-m">
                                        <label>Confirm Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" name="cpassword" equalTo="password" placeholder="confirm password" id="cpassword">
                                    </div>
                                </div>-->
                                    <div class="form-group custome-m">
                                        <label class="col-form-label">Company Name:</label>
                                        <input type="text" class="form-control" placeholder="Company name" name="v_company_name">
                                    </div>
                                    <div class="form-group custome-m">
                                        <label class="col-form-label">Cc Email:</label>
                                        <input type="email" class="form-control" placeholder="Company Email" name="v_comp_email">
                                    </div>
                                    <div class="form-group custome-m">
                                        <label class="col-form-label">Address:</label>
                                        <input type="text" class="form-control" placeholder="Address" name="v_address_line_1">
                                    </div>
                                    <div class="form-group custome-m">
                                        <label class="col-form-label">Work/Company Mobile:</label>
                                        <input type="text" class="form-control" placeholder="Company Mobile" name="v_comp_phone">
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-4 custome-m">
                                                <label class="col-form-label">City:</label>
                                                <input type="text" class="form-control" placeholder="City" name="v_address_city">
                                            </div>
                                            <div class="col-md-4 custome-m">
                                                <label class="col-form-label">State:</label>
                                                <input type="text" class="form-control" placeholder="State" name="v_address_state">
                                            </div>
                                            <div class="col-md-4 custome-m custom-zip">
                                                <label class="col-form-label">Zip:</label>
                                                <input type="text" class="form-control" placeholder="Zip code" name="v_address_zipcode">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group custome-m" style="margin-top:15px;">
                                        <button type="submit" class="btn btn-primary button-next"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Create </button>
                                        <a href="{{ ADMIN_URL }}customers" class="btn btn-outline-danger button-previous">Cancel </a>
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
    .custome-m {
        margin-bottom: 15px;
    }
    .first-form-row {
        margin-top: 12px;
    }
    .custom-zip {
        padding-right: 0px;

    }
</style>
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
        $("#frmCreate").submit(function () {
            var form = $("#frmCreate");
            form.find('.duplicate-error').hide();
            form.find(".form-group").removeClass('has-error');
        });
    });

</script>

@stop
