@extends(ADMIN_LAYOUT)
@section('content')
<script type="text/javascript" src="{{ ADMIN_ASSET_URL }}assets/js/landing-table-ajax.js"></script>
<style>
    .error-inner{color:red;}
</style>
<div class="layout-px-spacing table-order-pagi-half">
    <div class="page-header">
        <nav class="breadcrumb-one" aria-label="breadcrumb">
            {{-- <div class="title">
                <h3>{{ $title }}</h3>
            </div> --}}
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"  aria-current="page">Settings - {{ $title }}</li>
            </ol>
        </nav>
    </div>
    <div class="row layout-top-spacing" id="cancel-row">
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 layout-spacing underline-content">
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
                <input type="hidden" name="datatableId" id="datatableId" value="main_banner_ajax">
                <ul class="nav nav-tabs mb-3" id="lineTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active banners-list" id="main_header_banner" data-id="main_banner_ajax" data-toggle="tab" href="#main_header_banner_list" role="tab" aria-controls="underline-home" aria-selected="true"> Main Header Banner </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link banners-list" id="embroidry_services_banner" data-id="embroidry_services_ajax" data-toggle="tab" href="#embroidry_services_banner_list" role="tab" aria-controls="underline-profile" aria-selected="false"> Embroidery Services Banner</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link banners-list" id="vector_services_banner" data-id="vector_services_ajax" data-toggle="tab" href="#vector_services_banner_list" role="tab" aria-controls="underline-contact" aria-selected="false">Vector Art Services Banner</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link banners-list" id="embroidry_software_images" data-id="eembroidry_software_ajax" data-toggle="tab" href="#embroidry_software_images_list" role="tab" aria-controls="underline-contact" aria-selected="false">Embroidery Software Images</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link banners-list" id="vector_software_images" data-id="vector_software_ajax" data-toggle="tab" href="#vector_software_images_list" role="tab" aria-controls="underline-contact" aria-selected="false">Vector Art Software Images</a>
                    </li>
                </ul>

                <div class="tab-content" id="lineTabContent-3">
                    <div class="tab-pane fade show active" id="main_header_banner_list" role="tabpanel" aria-labelledby="main_header_banner">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="main_banner_ajax" data-url="{{ADMIN_URL .'landing-page/list-ajax/main'}}">
                                        <thead>                
                                                <tr role="row" class="heading">
                                                    <th width="29%">
                                                        Banner Title
                                                    </th>
                                                    <th class="no-sort">
                                                        Image
                                                    </th>
                                                    <th width="1%">
                                                        Order
                                                    </th>
                                                    <th>
                                                        Status
                                                    </th>

                                                    <th class="actions no-sort">
                                                        Actions
                                                    </th>
                                                </tr>
                                                <tr role="row" class="filter hide">
                                                        
                                                    <td rowspan="1" colspan="1">
                                                        <input type="text" name="v_title" class="form-control form-filter input-sm"/>
                                                    </td>
                                                    <td rowspan="1" colspan="1">

                                                    </td>
                                                    <td rowspan="1" colspan="1">
                                                        <input type="text" name="i_order" class="form-control form-filter input-sm"/>
                                                    </td>
                                                    <td rowspan="1" colspan="1">
                                                        <div class="filter-selectpicker select-filter">
                                                            <select class="form-filter input-sm filter selectpicker" id="e_status" name="e_status">
                                                                <option value="">Select</option>
                                                                <option value="1">{{ACTIVE_STATUS}}</option>
                                                                <option value="0">{{INACTIVE_STATUS}}</option>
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
                    </div>
                    <div class="tab-pane fade" id="embroidry_services_banner_list" role="tabpanel" aria-labelledby="embroidry_services_banner">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="embroidry_services_ajax" data-url="{{ADMIN_URL .'landing-page/list-ajax/embroidry_services'}}">
                                        <thead>                
                                            <tr role="row" class="heading">
                                                <th width="29%">
                                                    Banner Title
                                                </th>
                                                <th class="no-sort">
                                                    Image
                                                </th>
                                                <th class="no-sort">
                                                    After Image
                                                </th>
                                                <th width="1%">
                                                    Order
                                                </th>
                                                <th>
                                                    Status
                                                </th>

                                                <th class="actions no-sort">
                                                    Actions
                                                </th>
                                            </tr>
                                            <tr role="row" class="filter hide">
                                                <td class="no-sort" rowspan="1" colspan="1">
                                                    <input type="text" name="v_title" class="form-control form-filter input-sm"/>
                                                </td>
                                                <td rowspan="1" colspan="1">

                                                </td>
                                                <td rowspan="1" colspan="1">

                                                </td>
                                                <td rowspan="1" colspan="1">
                                                    <input type="text" name="i_order" class="form-control form-filter input-sm"/>
                                                </td>
                                                <td rowspan="1" colspan="1">
                                                    <div class="filter-selectpicker select-filter">
                                                        <select class="form-filter input-sm filter selectpicker" id="e_status" name="e_status">
                                                            <option value="">Select</option>
                                                            <option value="1">{{ACTIVE_STATUS}}</option>
                                                            <option value="0">{{INACTIVE_STATUS}}</option>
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
                    </div>
                    <div class="tab-pane fade" id="vector_services_banner_list" role="tabpanel" aria-labelledby="vector_services_banner">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="vector_services_ajax" data-url="{{ADMIN_URL .'landing-page/list-ajax/vector_services'}}">
                                        <thead>                
                                                <tr role="row" class="heading">
                                                    <th width="29%">
                                                        Banner Title
                                                    </th>
                                                    <th class="no-sort">
                                                        Image
                                                    </th>
                                                    <th class="no-sort">
                                                        After Image
                                                    </th>
                                                    <th width="1%">
                                                        Order
                                                    </th>
                                                    <th>
                                                        Status
                                                    </th>

                                                    <th class="actions no-sort">
                                                        Actions
                                                    </th>
                                                </tr>
                                                <tr role="row" class="filter hide">
                                                        
                                                    <td rowspan="1" colspan="1">
                                                        <input type="text" name="v_title" class="form-control form-filter input-sm"/>
                                                    </td>
                                                    <td rowspan="1" colspan="1">

                                                    </td>
                                                    <td rowspan="1" colspan="1">

                                                    </td>
                                                    <td rowspan="1" colspan="1">
                                                        <input type="text" name="i_order" class="form-control form-filter input-sm"/>
                                                    </td>
                                                    <td rowspan="1" colspan="1">
                                                        <div class="filter-selectpicker select-filter">
                                                            <select class="form-filter input-sm filter selectpicker" id="e_status" name="e_status">
                                                                <option value="">Select</option>
                                                                <option value="1">{{ACTIVE_STATUS}}</option>
                                                                <option value="0">{{INACTIVE_STATUS}}</option>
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
                    </div>
                    <div class="tab-pane fade" id="embroidry_software_images_list" role="tabpanel" aria-labelledby="embroidry_software_images">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="eembroidry_software_ajax" data-url="{{ADMIN_URL .'landing-page/list-ajax/embroidry_software'}}">
                                        <thead>                
                                                <tr role="row" class="heading">
                                                    <th width="29%">
                                                        Banner Title
                                                    </th>
                                                    <th class="no-sort">
                                                        Image
                                                    </th>
                                                    <th width="1%">
                                                        Order
                                                    </th>
                                                    <th>
                                                        Status
                                                    </th>

                                                    <th class="actions no-sort">
                                                        Actions
                                                    </th>
                                                </tr>
                                                <tr role="row" class="filter hide">
                                                        
                                                    <td rowspan="1" colspan="1">
                                                        <input type="text" name="v_title" class="form-control form-filter input-sm"/>
                                                    </td>
                                                    <td rowspan="1" colspan="1">

                                                    </td>
                                                    <td rowspan="1" colspan="1">
                                                        <input type="text" name="i_order" class="form-control form-filter input-sm"/>
                                                    </td>
                                                    <td rowspan="1" colspan="1">
                                                        <div class="filter-selectpicker select-filter">
                                                            <select class="form-filter input-sm filter selectpicker" id="e_status" name="e_status">
                                                                <option value="">Select</option>
                                                                <option value="1">{{ACTIVE_STATUS}}</option>
                                                                <option value="0">{{INACTIVE_STATUS}}</option>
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
                    </div>
                    <div class="tab-pane fade" id="vector_software_images_list" role="tabpanel" aria-labelledby="vector_software_images">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive mb-4">
                                    <table class="table table-striped table-hover table-bordered datatable" id="vector_software_ajax" data-url="{{ADMIN_URL .'landing-page/list-ajax/vector_software'}}">
                                        <thead>                
                                                <tr role="row" class="heading">
                                                    <th width="29%">
                                                        Banner Title
                                                    </th>
                                                    <th class="no-sort">
                                                        Image
                                                    </th>
                                                    <th width="1%">
                                                        Order
                                                    </th>
                                                    <th>
                                                        Status
                                                    </th>

                                                    <th class="actions no-sort">
                                                        Actions
                                                    </th>
                                                </tr>
                                                <tr role="row" class="filter hide">
                                                        
                                                    <td rowspan="1" colspan="1">
                                                        <input type="text" name="v_title" class="form-control form-filter input-sm"/>
                                                    </td>
                                                    <td rowspan="1" colspan="1">

                                                    </td>
                                                    <td rowspan="1" colspan="1">
                                                        <input type="text" name="i_order" class="form-control form-filter input-sm"/>
                                                    </td>
                                                    <td rowspan="1" colspan="1">
                                                        <div class="filter-selectpicker select-filter">
                                                            <select class="form-filter input-sm filter selectpicker" id="e_status" name="e_status">
                                                                <option value="">Select</option>
                                                                <option value="1">{{ACTIVE_STATUS}}</option>
                                                                <option value="0">{{INACTIVE_STATUS}}</option>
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
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h4>Manage {{$title}}</h4>
                <div class="add-form" id="add-form">
                    <div class="table-responsive mb-4">
                        <form  action="{{action('Admin\BannersController@anyAdd')}}" class="form-horizontal" id="frmAdd_new" method="POST" enctype="multipart/form-data">
                            <input type="hidden" value="{{ action('Admin\BannersController@getIndex') }}" name="redirect_url" id="redirect_url">
                            <div class="form-group">
                                <label for="inputAddress"> Banner Title <span class="text-danger"> *</span></label>
                                <input type="hidden" name="for" value="Banner" id="request_for">
                                <input type="text" class="form-control form-control-sm input-icon required alpha" name="v_title" placeholder="Title" id="v_title" maxlength="255" />
                                @if ($errors->has('v_title'))
                                <span class="help-block help-block-error" >{{ $errors->first('v_title') }}</span>
                                @endif 
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Banner Image <span class="text-danger"> *</span></label>
                                <div class="form-group">
                                    <button class="btn btn-outline-primary" type="button" id="file_input_trriger">Select Image</button>
                                    <input name="v_banner_image" id="v_banner_image" type="file" class="required hide"  /><br>
                                    <img src="" id="banner_img_preview" class="hide" style="display: block; max-height: 200px; margin-top: 10px;">
                                </div>
                                @if ($errors->has('v_banner_image'))
                                <span class="help-block help-block-error" >{{ $errors->first('v_banner_image') }}</span>
                                @endif 
                            </div>
                            <div class="after_banner_image_div" id="after_banner_image_div" style="display: none;">
                                <div class="form-group">
                                    <label for="inputAddress">After Banner Image <span class="text-danger"> *</span></label>
                                    <div class="form-group">
                                        <button class="btn btn-outline-primary" type="button" id="file_input_trriger_after">Select Image</button>
                                        <input name="v_banner_image_after" id="v_banner_image_after" type="file" class="hide"  /><br>
                                        <img src="" id="banner_img_preview_after" class="hide" style="display: block; max-height: 200px; margin-top: 10px;">
                                    </div>
                                    @if ($errors->has('v_banner_image'))
                                    <span class="help-block help-block-error" >{{ $errors->first('v_banner_image') }}</span>
                                    @endif 
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="inputState">Type <span class="text-danger"> *</span></label>
                                <select class="form-control form-control-sm input-icon required selectpicker" id="type" name="type" placeholder="Type">
                                    <option value="">Select</option>
                                    <option value="main_header_banner">Main Header Banner (1980x550)</option>
                                    <option value="embroidry_services_banner">Embroidery Services Banner (545x465)</option>
                                    <option value="vector_services_banner">Vector Art Services Banner (545x465)</option>
                                    <option value="embroidry_software_images">Embroidery Software Images</option>
                                    <option value="vector_software_images">Vector Art Software Images</option>
                                </select>
                                @if ($errors->has('type'))
                                <span class="help-block help-block-error" >{{ $errors->first('type') }}</span>
                                @endif  
                            </div>

                            <div class="form-group">
                                <label for="inputAddress">Display Order <span class="text-danger"> *</span></label>
                                {{-- <input type="text" class="form-control form-control-sm input-icon required digits" name="i_order" placeholder="Order" id="i_order" maxlength="500"/> --}}
                                <select class="form-control form-control-sm required selectpicker" id="i_order" name="i_order"  placeholder="Type" disabled>
                                    <option value="">Select</option>
                                    {{-- @if($application_count > 0)
                                    @for ($i = 0; $i < $application_count; $i++)
                                    <option value="{{$i + 1 }}">{{$i + 1 }}</option>
                                    @endfor
                                    @endif
                                    <option value="{{$application_count + 1 }}">{{$application_count + 1 }}</option> --}}
                                </select>
                                @if ($errors->has('i_order'))
                                <span class="help-block help-block-error" >{{ $errors->first('i_order') }}</span>
                                @endif 
                            </div>

                            <div class="main_banner_div" id="main_banner_div" style="display: none;">
                                <div class="form-group">
                                    <label for="inputAddress">Main Title</label>
                                    <textarea name="main_title" id="main_title" class="form-control input-icon text_area" placeholder="Main Title" rows="3"></textarea>
                                    @if ($errors->has('main_title'))
                                    <span class="help-block help-block-error" >{{ $errors->first('main_title') }}</span>
                                    @endif 
                                </div>

                                <div class="form-group">
                                    <label for="inputAddress">Description</label>
                                    <textarea class="form-control input-icon text_area" name="description" placeholder="Description" id="description" rows="5"></textarea>
                                    @if ($errors->has('main_title'))
                                    <span class="help-block help-block-error" >{{ $errors->first('main_title') }}</span>
                                    @endif 
                                </div>

                                <div class="form-group">
                                    <label for="inputAddress">Display Gradient <span class="text-danger"> *</span></label>
                                    <div class="form-group">
                                        <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                            <input type="checkbox" name="display_gradient" class="customer_sew_out switch" id="display_gradient" checked="checked">
                                            <span class="slider"></span>
                                        </label>
                                    </div>
                                    @if ($errors->has('main_title'))
                                    <span class="help-block help-block-error" >{{ $errors->first('main_title') }}</span>
                                    @endif 
                                </div>
                                
                                <div class="form-group">
                                    <label for="inputAddress">Button Status <span class="text-danger"> *</span></label>
                                    <div class="form-group">
                                        <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                            <input type="checkbox" name="btn_status" class="customer_sew_out switch" id="btn_status" checked="checked">
                                            <span class="slider"></span>
                                        </label>
                                    </div>
                                    @if ($errors->has('main_title'))
                                    <span class="help-block help-block-error" >{{ $errors->first('main_title') }}</span>
                                    @endif 
                                </div>

                                <div class="form-group">
                                    <div class="row mb-1">
                                        <div class="col-md-6">
                                            <label for="inputAddress">Button Info.</label>
                                        </div>
                                        <div class="col-md-6 sample_body" data-value="1">
                                            <a class="btn btn-outline-primary btn-circle add_main_banner_btn_div float-right" href="javascript:void(0)" id="add_designed_sample_image_div_1">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="form-group sample_div">
                                        <div class="form-group btn_body" data-value="1" id="sample_body_1">
                                            <div class="row align-items-center">
                                                <div class="col">
                                                    <input type="text" class="form-control form-control-sm input-icon alpha main_banner_btn" name="main_banner_btn[]" id="main_banner_btn_1" placeholder="Button Name">
                                                </div>
                                                <div class="col">
                                                    <input type="text" class="form-control form-control-sm input-icon main_banner_btn_link" name="main_banner_btn_link[]" id="main_banner_btn_link_1" placeholder="Button link">
                                                </div>
                                                <div class="col-md-1">
                                                    <a class="remove_main_banner_btn_div" href="javascript:void(0)" id="add_designed_sample_image_div_1"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"></path></svg></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="inputState">Status <span class="text-danger"> *</span></label>
                                {{-- <select class="form-control form-control-sm input-icon required selectpicker" id="v_status" name="v_status" placeholder="Status">
                                    <option value="">Select</option>
                                    <option value="1" @if(old('v_status', empty($record))) " "; @else @if($record->e_status == '1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                    <option value="0" @if(old('v_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                                </select> --}}
                                <div class="form-group">
                                    <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                        <input type="checkbox" name="e_status" class="customer_sew_out switch" id="e_status" checked="checked">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                @if ($errors->has('v_status'))
                                <span class="help-block help-block-error" >{{ $errors->first('v_status') }}</span>
                                @endif  
                            </div>

                            <button type="submit" class="btn btn-primary mt-3" id="landing_submit"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                            <button type="button" class="btn btn-outline-danger mt-3 cancel_btn" id="reset_form">Cancel</button>
                        </form>
                    </div>
                </div>
                <div class="edit-form" id="edit-form">
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        /*var url = ADMIN_URL + 'banners/list-ajax';
        TableAjax.init(url);*/
        var datatableId = '';
        var url = '';
        url = $('#main_banner_ajax').data('url');
        datatableId = "main_banner_ajax";
        LandingTableAjax.init('main_banner_ajax', url, [0, "desc"]);
    });

    $(document).on('click', '.banners-list', function(){
        var datatableId = $(this).attr('data-id');
        var url = $('#'+datatableId).data('url');
        $("#datatableId").val(datatableId);
        $("#"+datatableId).dataTable().fnDestroy();
        LandingTableAjax.init(datatableId, url, [0, "desc"]);
    });

    $(document).on('change', '#change_status_banners', function() {
        var status = '';
        if($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}landing-page/edit-status/'+id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type:'POST',
            url:url,
            data:{_token:token ,e_status:status},
            success:function(data) {
                if($.trim(data) == "TRUE") {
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

    $(document).on('change', '#type', function() {
        var value = $(this).val();
        var url = '{{ ADMIN_URL }}landing-page/count-order';
        var option_html = '';
        $('#i_order').prop('disabled', true).selectpicker('refresh');
        if(value == "main_header_banner") {
            if ($( ".main_banner_div" ).is( ":hidden" )) {
                $( ".main_banner_div" ).slideDown( "slow" );
            } else {
                $( ".main_banner_div" ).slideUp( "slow" );
            }
        } else {
            $( ".main_banner_div" ).slideUp( "slow" );
        }
        if(value == "embroidry_services_banner" || value == "vector_services_banner") {
            if ($( ".after_banner_image_div" ).is( ":hidden" )) {
                $( ".after_banner_image_div" ).slideDown( "slow" );
            }
            if(!$("#v_banner_image_after").hasClass('required')){
                $('#v_banner_image_after').addClass('required');
            }
        } else {
            $( ".after_banner_image_div" ).slideUp( "slow" );
            $('#v_banner_image_after').removeClass('required');
        }
        $.ajax({
            type: "post",
            url: url,
            data: {'type':value},
            success: function (response) {
                console.log(response);
                // $('#i_order').selectpicker('val', ['1','2']).selectpicker('refresh');
                if(response > 0){
                    for (var i = 0; i < response; i++){
                        option_html = option_html + '<option value="' + (i + 1)  + '">' + (i + 1) + '</option>';
                    }
                }
                option_html = option_html + '<option value="' + (parseInt(response) + 1)  + '">' + (parseInt(response) + 1) + '</option>';
                
                $('#i_order').html(option_html).selectpicker('refresh');
                $('#i_order').prop('disabled', false).selectpicker('refresh');
            }
        });
    });

    $('#file_input_trriger').click(function() {
        $('#v_banner_image').trigger('click');
    });
    $('#v_banner_image').change(function(){
        var file = this.files[0];
        if(file.name.split(".").splice(-1) && file.name.split(".").splice(-1)[0]){
            var file_extension = file.name.split(".").splice(-1)[0];
        } else{
            var file_extension = '';
        }
        if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' || file.type == 'psd' || file_extension == 'psd') {
            $(this).closest('div').find('.help-block-error').remove();
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#banner_img_preview').attr('src', e.target.result).removeClass('hide');
                $('#banner_img_preview').attr('src', e.target.result).show();
            }
            reader.readAsDataURL(file);
        } else {
            toastr.error('Please select only image file (eg: .png, .jpeg, .jpg, .psd)', 'Error!');
            $('#banner_img_preview').attr('src', '').addClass('hide');
            $('#banner_img_preview').attr('src', '').hide();
            $('#v_banner_image').val('');
            return false;
        }
    });

    $('#file_input_trriger_after').click(function() {
        $('#v_banner_image_after').trigger('click');
    });
    $('#v_banner_image_after').change(function(){
        var file = this.files[0];
        if(file.name.split(".").splice(-1) && file.name.split(".").splice(-1)[0]){
            var file_extension = file.name.split(".").splice(-1)[0];
        } else{
            var file_extension = '';
        }
        if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg' || file.type == 'psd' || file_extension == 'psd') {
            $(this).closest('div').find('.help-block-error').remove();
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#banner_img_preview_after').attr('src', e.target.result).removeClass('hide');
                $('#banner_img_preview_after').attr('src', e.target.result).show();
            }
            reader.readAsDataURL(file);
        } else {
            toastr.error('Please select only image file (eg: .png, .jpeg, .jpg, .psd)', 'Error!');
            $('#banner_img_preview_after').attr('src', '').addClass('hide');
            $('#banner_img_preview_after').attr('src', '').hide();
            $('#v_banner_image_after').val('');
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

    $(document).ready(function() {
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
        $('#v_title_edit').keyup(function() {
            let value = $(this).val();
            $('#v_slug').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
            $("#SlugUrlLink").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
        });
        $('#v_slug_edit').keyup(function() {
            let value = $(this).val();
            $('#v_slug').val(value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
            $("#SlugUrlLink").text('{{ SITE_URL }}' + value.toLowerCase().replace(/[^a-zA-Z0-9-]/g, "-"));
        });
        
        $('#main_title').ckeditor({
            extraAllowedContent: 'span;ul;li;table;td;style;*[id];*(*);*{*}',
            height: '500px',
        });
        $('#description').ckeditor({
            extraAllowedContent: 'span;ul;li;table;td;style;*[id];*(*);*{*}',
            height: '500px',
        });
        CKEDITOR.instances.main_title.on('change', function() { CKEDITOR.instances.main_title.updateElement();});
        
        CKEDITOR.instances.main_title.on('blur', function() { CKEDITOR.instances.main_title.updateElement();});

        CKEDITOR.instances.description.on('change', function() { CKEDITOR.instances.description.updateElement();});
        
        CKEDITOR.instances.description.on('blur', function() { CKEDITOR.instances.description.updateElement();});

        $("#landing_submit").click(function(){
            CKEDITOR.instances.main_title.updateElement();
            CKEDITOR.instances.description.updateElement();
        });
    });
</script>
@stop