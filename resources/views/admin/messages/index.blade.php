@extends(ADMIN_LAYOUT)
@section('content')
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
<!-- <div class="toggle-switch">
    <a class="btn btn-outline-primary" href="javascript:void(0);" id="add_form_show">
        <i class="fa fa-plus"></i>
        <span class="">Add a new Message</span>
    </a>
</div> -->
</div>
<div class="row layout-top-spacing" id="cancel-row">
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
            <div class="alert alert-danger display-hide" id="default_status_error">
                <span class="close" data-close="alert"></span>
                You have already 2 active default message.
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
                            <th>
                                Type
                            </th>
                            <!-- <th >
                                Description
                            </th> -->
                            <th width="80" class="no-sort">
                                Image
                            </th>
                            <th width="200">
                                Customers
                            </th >
                            <th width="80">
                                Start Date
                            </th>
                            <th width="80">
                                Expiry Date
                            </th>
                            <th width="80">
                                Sequence No.
                            </th> 
                            <th width="80">
                                Number of orders to display
                            </th>  
                            <th width="80">
                                Message Type
                            </th> 
                            <th>
                                Status
                            </th>                                   
                            <th class="actions no-sort" style="width: 190px;">
                                Actions
                            </th>
                        </tr>
                        <tr role="row" class="filter hide">
                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="type" name="type">
                                        <option value="">Select</option>
                                        <option value="1" >Message</option>
                                        <option value="2" >Image</option>
                                        <option value="3" >Image + Message</option>
                                    </select>
                                </div>
                            </td>
                            <!-- <td rowspan="1" colspan="1">
                                <input type="text" name="description" class="form-control form-filter input-sm"/>
                            </td> -->
                            <td rowspan="1" colspan="1">
                            </td>

                            <td rowspan="1" colspan="1">                                
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="customer_id" name="customer_id" data-live-search="true">
                                        <option value="">Select</option>
                                        @if(isset($customers)&&!empty($customers))
                                        @foreach($customers as $val)
                                        <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="d_starts_date" id="d_starts_date" class="form-control form-filter input-sm date_picker_new d_filter_starts_date" autocomplete="off"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="d_expiry_date" id="d_expiry_date" class="form-control form-filter input-sm date_picker_new d_filter_expiry_date" autocomplete="off"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="sequence_no" class="form-control form-filter input-sm"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <input type="text" name="no_of_orders" class="form-control form-filter input-sm"/>
                            </td>

                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="message_type" name="message_type">
                                        <option value="">Select</option>
                                        <option value="Message">Message</option>
                                        <option value="Default">Default</option>
                                    </select>
                                </div>
                            </td>

                            <td rowspan="1" colspan="1">
                                <div class="filter-selectpicker">
                                    <select class="form-filter selectpicker" id="e_status" name="e_status">
                                        <option value="">Select</option>
                                        <option value="1">{{ ACTIVE_STATUS }}</option>
                                        <option value="0">{{ INACTIVE_STATUS }}</option>
                                    </select>
                                </div>
                            </td>

                            <td rowspan="1" class="actions" colspan="1">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary filter-submit "><i class="fa fa-search"></i> Search</button>
                                    <button class="btn btn-sm btn-outline-primary filter-cancel mt-1"><i class="fa fa-times"></i> Reset</button>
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
    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 layout-spacing promocode_section">
        <div class="widget-content widget-content-area br-6">
            <h4>Manage {{$title}}</h4>
            <div class="add-form" id="add-form">
                <div class="table-responsive mb-4">
                    <div class="widget-content underline-content">
                        <ul class="nav nav-tabs mb-3" id="lineTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="underline-home-tab" data-toggle="tab" href="#underline-home" role="tab" aria-controls="underline-home" aria-selected="true"> New Message</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="underline-profile-tab" data-toggle="tab" href="#underline-profile" role="tab" aria-controls="underline-profile" aria-selected="false"> Default Message</a>
                            </li>
                        </ul>

                        <div class="tab-content" id="lineTabContent-3">
                            <div class="tab-pane fade show active" id="underline-home" role="tabpanel" aria-labelledby="underline-home-tab">
                                <form  action="{{ action('Admin\MessagesController@anyAdd') }}" class="form-horizontal" id="frmAdd_new" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" value="{{ action('Admin\MessagesController@getIndex') }}" name="redirect_url" id="redirect_url">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>
                                            <input type="hidden" name="for" value="Message" id="request_for">
                                            <input type="hidden" name="total_count" value="{{$message_count + 1}}" id="total_count">
                                            <!--                                            <div class="customers-boxs">
                                                                                            <select class="selectpicker form-control required" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="customers" name="customers[]" placeholder="customers">
                                                                                                @if(isset($customers)&&!empty($customers))
                                                                                                @foreach($customers as $val)
                                                                                                <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                                                                                @endforeach
                                                                                                @endif
                                                                                            </select>
                                                                                             <button type="button" class="btn btn-primary multiselect-toggle-selection-button">Select All</button> 
                                                                                            @if ($errors->has('customers'))
                                                                                            <span class="help-block help-block-error" >{{ $errors->first('customers') }}</span>
                                                                                            @endif
                                                                                        </div>-->
                                            <div class="row">
                                                <div class="col-4">
                                                    <div class="n-chk">
                                                        <label class="new-control new-checkbox checkbox-primary">
                                                            <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="1" groupid="order_type" checked="checked">
                                                            <span class="new-control-indicator"></span>All customer
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="n-chk">
                                                        <label class="new-control new-checkbox checkbox-primary">
                                                            <input type="radio" class="new-control-input switch required-least-one is_for_all" name="is_for_all" id="is_for_all" value="2" groupid="order_type">
                                                            <span class="new-control-indicator"></span>New customers only
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="n-chk">
                                                        <label class="new-control new-checkbox checkbox-primary">
                                                            <input type="radio" class="new-control-input switch is_for_all" name="is_for_all" id="is_for_all" value="0" groupid="order_type">
                                                            <span class="new-control-indicator"></span>Individual customer
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="row customer_list hide">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <!--<label for="inputAddress" class="control-label">Customers <span class="text-danger"> *</span></label>-->
                                                        <input type="hidden" name="for" value="promocode" id="request_for">
                                                        <div class="customers-boxs">
                                                            <select class="selectpicker form-control hide" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="customers" name="customers[]" placeholder="customers">
                                                                @if(isset($customers)&&!empty($customers))
                                                                @foreach($customers as $val)
                                                                <option value="{{$val->enc_id}}"><?php echo $val->v_cust_id . '-' . $val->v_firstname . ' ' . $val->v_lastname ?></option>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                            @if ($errors->has('customers'))
                                                            <span class="help-block help-block-error" >{{ $errors->first('customers') }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Message Type</label>
                                            <!-- <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='message' name="type" checked="checked" value="1" data-fouc=""></span></div><span class="pt-7">Message</span></label>
                                            </div> -->

                                            <!-- <div class="n-chk">
                                                <label class="new-control new-radio radio-primary">
                                                    <input type="radio" class="new-control-input" id='message' name="type" checked="checked" value="2" data-fouc="">
                                                    <span class="new-control-indicator"></span>Image
                                                </label>
                                            </div> -->
                                            <!-- <div class="form-check">
                                                <input class="form-check-input" type="radio" name="type" id="message" checked="checked" value="2" data-fouc="">
                                                <label class="form-check-label control-label" for="message" style="cursor: pointer;">
                                                Image
                                                </label>
                                            </div> -->
                                            <div class="n-chk">
                                                <label class="new-control new-radio radio-primary main-group">
                                                    <input type="radio" class="new-control-input switch required-one" name="type" id="message" checked="checked" value="2" data-fouc="">
                                                    <span class="new-control-indicator"></span>Image
                                                </label>
                                            </div>

                                            <!-- <div class="form-check form-check-inline">
                                                <label class="form-check-label">
                                                    <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='text-image' name="type"  value="3" data-fouc=""></span></div><span class="pt-7">Image + Message</span></label>
                                            </div> -->
                                            @if ($errors->has('message'))
                                            <span class="help-block help-block-error" >{{ $errors->first('message') }}</span>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Upload Image(352X610) <span class="text-danger"> *</span></label>
                                            <div class="form-group">
                                                <button class="btn btn-outline-primary" type="button" id="image_file_trriger">Select Image</button>
                                                <input name="image_file" id="image_file" type="file" class="required hide"  />
                                                <img src="" id="image_file_preview" class="hide" style="display: block; width: 200px; margin-top: 10px;">
                                            </div>
                                            <p class="mt-1"><span class="label label-sm label-danger">Note</span> Maximum file size 50 kb.</p>
                                            @if ($errors->has('v_banner_image'))
                                            <span class="help-block help-block-error" >{{ $errors->first('v_banner_image') }}</span>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Start Date <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control input-icon required d_starts_date" name="start_date" placeholder="Start Date" id="d_starts_date" autocomplete="off"/>
                                            @if ($errors->has('start_date'))
                                            <span class="help-block help-block-error" >{{ $errors->first('start_date') }}</span>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Expiry Date</label>
                                            <input type="text" class="form-control input-icon d_expiry_date" name="end_date" placeholder="Expiry Date" id="d_expiry_date" autocomplete="off"/>
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Redirect Link</label>
                                            <input type="text" class="form-control input-icon" name="image_link" placeholder="Redirect Link" id="image_link"/>
                                            <p class="mt-1"><span class="label label-sm label-danger">Note</span> Redirected to this link if clicked on this image.</p>
                                        </div>

                                        <!-- <div class="form-group">
                                            <label for="inputAddress" class="control-label">Sequence No. <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control input-icon required" name="sequence_no" placeholder="Sequence No." id="sequence_no"/>
                                            @if ($errors->has('sequence_no'))
                                            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                                            @endif
                                        </div> -->
                                        <div class="form-group message_sequence_div" id="message_sequence_div">
                                            <label for="type">Sequence No. <span class="text-danger"> *</span></label>
                                            <select class="form-control form-control-sm required selectpicker" id="message_sequence_no" name="sequence_no"  placeholder="Sequence No.">
                                                <option value="">Select</option>
                                                @if($message_count > 0)
                                                @for ($i = 0; $i < $message_count; $i++)
                                                <option value="{{$i + 1 }}">{{$i + 1 }}</option>
                                                @endfor
                                                @endif
                                                <option value="{{$message_count + 1 }}">{{$message_count + 1 }}</option>
                                            </select>
                                            @if ($errors->has('sequence_no'))
                                            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                                            @endif  
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label "> Description </label>
                                            <textarea class="form-control  input-icon" name="description" placeholder="Description" id="description" maxlength="60"></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="inputState" class="control-label">Status <span class="text-danger"> *</span></label>
                                            <!-- <select class="form-control input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                                                <option value="">Select</option>
                                                <option value="1" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '
                                                    1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                                <option value="0" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                                            </select> -->
                                            <div class="form-group">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                    <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" checked="checked">
                                                    <span class="slider"></span>
                                                </label>
                                            </div>
                                            @if ($errors->has('e_status'))
                                            <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                                            @endif 
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-3" id="cms_submit"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                        <button type="button" class="btn btn-outline-danger mt-3 reset_message_form">Cancel</button>
                                    </div>
                                </form>     
                            </div>
                            <div class="tab-pane fade" id="underline-profile" role="tabpanel" aria-labelledby="underline-profile-tab">
                                <p class="text-center default_form_text {{($default_count >= 2) ? '' : 'hide'}}">Default message section full</p>
                                <div class="default_form {{($default_count >= 2) ? 'hide' : ''}}">
                                    <form  action="{{ action('Admin\MessagesController@anyDefaultAdd') }}" class="form-horizontal" id="frmAddDefaultMessage" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" value="{{ action('Admin\MessagesController@getIndex') }}" name="redirect_url" id="redirect_url">
                                        <input type="hidden" name="for" value="Page" id="request_for">
                                        <input type="hidden" name="type" value="2">
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            {{-- <div class="form-group">
                                                    <label for="inputAddress" class="control-label">Message Type</label>
                                                <!-- <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='message' name="type" checked="checked" value="1" data-fouc=""></span></div><span class="pt-7">Message</span></label>
                                                    </div> -->
                                                    <div class="n-chk">
                                                        <label class="new-control new-radio radio-primary">
                                                            <input type="radio" class="new-control-input message-type" id='message' name="type" checked="checked" value="1" data-fouc="">
                                                            <span class="new-control-indicator"></span>Image
                                                        </label>
                                                    </div>
                                                    
                                                    <!-- <div class="form-check form-check-inline">
                                                        <label class="form-check-label">
                                                            <div class="uniform-choice"><span class=""><input type="radio" class="form-check-input-styled message-type" id='text-image' name="type"  value="3" data-fouc=""></span></div><span class="pt-7">Image + Message</span></label>
                                                    </div> -->
                                                    @if ($errors->has('message'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('message') }}</span>
                                            @endif
                                        </div>--}}

                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Upload Image(352X610) <span class="text-danger"> *</span></label>
                                            <div class="form-group">
                                                <button class="btn btn-outline-primary" type="button" id="image_default_file_trriger">Select Image</button>
                                                <input name="image_default_file" id="image_default_file" type="file" class="hide required"  /><br>
                                                <img src="" id="image_default_file_preview" class="hide" style="display: block; width: 200px; margin-top: 10px;">
                                            </div>
                                            <p class="mt-1"><span class="label label-sm label-danger">Note</span> Maximum file size 50 kb.</p>
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Redirect Link</label>
                                            <input type="text" class="form-control input-icon" name="image_link" placeholder="Redirect Link" id="image_link"/>
                                            <p class="mt-1"><span class="label label-sm label-danger">Note</span> Redirected to this link if clicked on this image.</p>
                                        </div>

                                        <!-- <div class="form-group">
                                            <label for="inputAddress" class="control-label">Sequence No. <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control input-icon required" name="sequence_no" placeholder="Sequence No." id="sequence_no"/>
                                            @if ($errors->has('sequence_no'))
                                            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                                            @endif
                                        </div> -->
                                        <div class="form-group">
                                            <label for="type">Sequence No. <span class="text-danger"> *</span></label>
                                            <select class="form-control form-control-sm required selectpicker" id="sequence_no" name="sequence_no"  placeholder="Type">
                                                <option value="">Select</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                            </select>
                                            @if ($errors->has('sequence_no'))
                                            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
                                            @endif  
                                        </div>

                                        {{-- <div class="form-group">
                                                    <label for="inputAddress" class="control-label">Show Type</label>
                                                    <!-- <div class="n-chk">
                                                        <label class="new-control new-radio radio-primary">
                                                            <input type="radio" class="new-control-input message-type" id="show_type" name="show_type" value="order" data-fouc="" checked>
                                                            <span class="new-control-indicator"></span>Order wise
                                                        </label>
                                                    </div> -->
                                                    <!-- <div class="form-check">
                                                        <input class="form-check-input message-type" type="radio" name="show_type" id="show_type" checked="checked" value="order" data-fouc="">
                                                        <label class="form-check-label control-label" for="show_type" style="cursor: pointer;">
                                                        Order wise
                                                        </label>
                                                    </div> -->
                                                    <div class="n-chk">
                                                        <label class="new-control new-radio radio-primary main-group">
                                                            <input type="radio" class="new-control-input switch required-one show_type" name="show_type" id="show_type_order" checked="checked" value="order" data-fouc="">
                                                            <span class="new-control-indicator"></span>Order wise
                                                        </label>
                                                    </div>
                                                </div> --}}

                                        {{-- </div> --}}
                                        <div class="form-group order-wise-div">
                                            <label for="inputAddress" class="control-label">Number of orders to display <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control input-icon required" name="order_num" placeholder="Number of orders to display" id="order_num"/>
                                            <p class="mt-1"><span class="label label-sm label-danger">Note</span> This message will disappear after this many of orders placed by customer.</p>
                                            @if ($errors->has('order_num'))
                                            <span class="help-block help-block-error" >{{ $errors->first('order_num') }}</span>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Start Date <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control input-icon required d_starts_date" name="start_date" placeholder="Start Date" id="d_starts_date" autocomplete="off"/>
                                            @if ($errors->has('start_date'))
                                            <span class="help-block help-block-error" >{{ $errors->first('start_date') }}</span>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label">Expiry Date</label>
                                            <input type="text" class="form-control input-icon d_expiry_date" name="end_date" placeholder="Expiry Date" id="d_expiry_date" autocomplete="off"/>
                                        </div>
                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label "> Description </label>
                                            <textarea class="form-control  input-icon" name="description" placeholder="Description" id="description" maxlength="60"></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="inputState" class="control-label">Status <span class="text-danger"> *</span></label>
                                            <!-- <select class="form-control input-icon required selectpicker" id="e_status" name="e_status" placeholder="Status">
                                                <option value="">Select</option>
                                                <option value="1" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '
                                                    1') selected="selected"; @endif @endif>{{ACTIVE_STATUS}}</option>
                                                <option value="0" @if(old('e_status', empty($record))) " "; @else @if($record->e_status == '0') selected="selected"; @endif @endif>{{INACTIVE_STATUS}}</option>
                                            </select> -->
                                            <div class="form-group">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                    <input type="checkbox" name="e_status" class="customer_sew_out switch required" id="e_status" checked="checked">
                                                    <span class="slider"></span>
                                                </label>
                                            </div>
                                            @if ($errors->has('e_status'))
                                            <span class="help-block help-block-error" >{{ $errors->first('e_status') }}</span>
                                            @endif 
                                        </div>

                                        <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
                                        <button type="button" class="btn btn-outline-danger mt-3 reset_message_form">Cancel</button>
                                </div>
                                </form>  
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="edit-form" id="edit-form">
        </div>
    </div>
</div>

</div>
</div>
<div class="modal fade" id="messagebox" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Customers <span class="btn btn-outline-dark p-0 total_customer_count"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body" id="message-body">
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-danger" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Close</button>
            </div>
        </div>
    </div>
</div>  
<script>
    $(document).ready(function () {
        //$('#customer_id').select2();

        var url = ADMIN_URL + 'messages/list-ajax';
        TableAjax.init(url);
    });

    $(document).on("click", ".read-more-show", function (e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        $(".total_customer_count").text($(this).attr('data-total'));
        $.ajax({
            type: "get",
            url: "message/get-customers",
            data: {id: id},
            success: function (response) {
                if ($.trim(response) == 'FALSE') {

                } else {
                    $('#message-body').html(response);
                    $('#messagebox').modal('show');
                }
            }
        });
    });

    $(document).on('change', '#change_status_message', function () {
        var status = '';
        if ($(this).prop('checked')) {
            status = 1;
        } else {
            status = 0;
        }
        var btn = $(this);
        var id = $(this).attr('data-id');
        var url = '{{ ADMIN_URL }}messages/edit-status/' + id;
        var token = '<?php echo csrf_token() ?>';
        $.ajax({
            type: 'POST',
            url: url,
            data: {_token: token, e_status: status},
            success: function (data) {
                if ($.trim(data.message) == "TRUE") {
                    $('#status_success').show();
                    $('#status_error').hide();
                    if (data.default_count >= 2) {
                        $(".default_form_text").removeClass('hide');
                        $(".default_form").addClass('hide');
                    } else {
                        $(".default_form_text").addClass('hide');
                        $(".default_form").removeClass('hide');
                    }
                    setTimeout(function () {
                        $("#status_success").fadeOut(2000);
                    }, 4000);
                } else if ($.trim(data) == "DEFAULT_FALSE") {
                    $(btn).prop('checked', false);
                    $(btn).parent().removeClass('checked');
                    $(btn).removeAttr('checked');
                    $('#status_success').hide();
                    $('#status_error').hide();
                    $('#default_status_error').show();
                    setTimeout(function () {
                        $("#default_status_error").fadeOut(2000);
                    }, 4000);
                } else {
                    $(btn).prop('checked', false);
                    $(btn).parent().removeClass('checked');
                    $(btn).removeAttr('checked');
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
<script>
    $(document).ready(function () {
        $('.form-content').hide();
        $(document).on('click', '#add_form_show', function () {
            $('#image_file_preview').attr('src', '').addClass('hide');
            $('#image_file').val('');
            $('.form-content').show();
            $("#edit-form").hide();
            $("#add-form").show();
            $('#image_default_file_preview').attr('src', '').addClass('hide');
            $('#image_default_file').val('');
        });
        $(".d_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_expiry_date').datepicker('setStartDate', startDate);
            $('.d_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_expiry_date').datepicker('setStartDate', null);
        }).datepicker("setDate", new Date());

        $(".d_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.d_starts_date').datepicker('setEndDate', endDate);
            $('.d_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_starts_date').datepicker('setEndDate', null);
        });

        $(".d_filter_starts_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.d_filter_expiry_date').datepicker('setStartDate', startDate);
            $('.d_filter_starts_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_filter_expiry_date').datepicker('setStartDate', null);
        }).datepicker();

        $(".d_filter_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.d_filter_starts_date').datepicker('setEndDate', endDate);
            $('.d_filter_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.d_filter_starts_date').datepicker('setEndDate', null);
        });


        $(".default_start_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.default_expiry_date').datepicker('setStartDate', startDate);
            $('.default_start_date').closest('.form-group').removeClass('has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.default_expiry_date').datepicker('setStartDate', null);
        }).datepicker("setDate", new Date());

        $(".default_expiry_date").datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true,
            todayHighlight: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.default_start_date').datepicker('setEndDate', endDate);
            $('.default_expiry_date').closest('.form-group').removeClass('.has-error').find('.help-block-error').remove();
        }).on('clearDate', function (selected) {
            $('.default_start_date').datepicker('setEndDate', null);
        });

        /*$(".d_starts_date").datepicker("setDate", 'today');
         $(".d_starts_date").val('');*/

        $('#image_file_trriger').click(function () {
            $('#image_file').trigger('click');
        });

        $('#image_file').change(function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                if (file.size > 50000) {
                    toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of 50 KB.', 'Error!');
                } else {
                    $(this).closest('div').find('.help-block-error').remove();
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#image_file_preview').attr('src', e.target.result).removeClass('hide');
                    }
                    reader.readAsDataURL(file);
                }

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg)', 'Error!');
                $('#image_file_preview').attr('src', '').addClass('hide');
                $('#image_file').val('');
                return false;
            }
        });

        $(document).on("click", '#image_file_edit_trriger', function () {
            $('#image_edit_file').trigger('click');
        });

        $(document).on("change", '#image_edit_file', function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                if (file.size > 50000) {
                    toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of 50 KB.', 'Error!');
                } else {
                    $(this).closest('div').find('.help-block-error').remove();
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#image_file_edit_preview').attr('src', e.target.result).removeClass('hide');
                    }
                    reader.readAsDataURL(file);
                }

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg)', 'Error!');
                $('#image_file_edit_preview').attr('src', '').addClass('hide');
                $('#image_edit_file').val('');
                return false;
            }
        });

//        if ($('#show_type').prop('checked')) {
//            $(".order_type").removeClass('hide');
//        } else {
//            $(".order_type").addClass('hide');
//        }
        // $('.show_type').click(function () {
        //     if ($(this).val() == 'order') {
        //         $("#order_num").addClass('required');
        //         $(".date-wise-div").addClass('hide');
        //         $(".order-wise-div").removeClass('hide');
        //     } else if ($(this).val() == 'date') {
        //         $("#order_num").removeClass('required');
        //         $(".order-wise-div").addClass('hide');
        //         $(".date-wise-div").removeClass('hide');
        //     }
        // });

        $('#image_default_file_trriger').click(function () {
            $('#image_default_file').trigger('click');
        });

        $('#image_default_file').change(function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                if (file.size > 50000) {
                    toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of 50 KB.', 'Error!');
                } else {
                    $(this).closest('div').find('.help-block-error').remove();
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#image_default_file_preview').attr('src', e.target.result).removeClass('hide');
                    }
                    reader.readAsDataURL(file);
                }

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg)', 'Error!');
                $('#image_default_file_preview').attr('src', '').addClass('hide');
                $('#image_default_file').val('');
                return false;
            }
        });

        $(document).on("click", '#image_default_file_edit_trriger', function () {
            $('#image_default_edit_file').trigger('click');
        });

        $(document).on("change", '#image_default_edit_file', function () {
            var file = this.files[0];

            if (file.type == 'image/png' || file.type == 'image/jpeg' || file.type == 'image/jpg') {
                if (file.size > 50000) {
                    toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of 50 KB.', 'Error!');
                } else {
                    $(this).closest('div').find('.help-block-error').remove();
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#image_default_file_edit_preview').attr('src', e.target.result).removeClass('hide');
                    }
                    reader.readAsDataURL(file);
                }

            } else {
                toastr.error('Please select only image file (eg: .png, .jpeg, .jpg)', 'Error!');
                $('#image_default_file_edit_preview').attr('src', '').addClass('hide');
                $('#image_default_edit_file').val('');
                return false;
            }
        });

        $('.is_for_all').click(function () {
            if ($(this).val() == 1 || $(this).val() == 2) {
                $(".customer_list").addClass('hide');
                $("#customers").removeClass('required');

            } else {
                $(".customer_list").removeClass('hide');
                $("#customers").addClass('required');
            }
        });

        $('.is_for_all_sampling').click(function () {
            if ($(this).val() == 1 || $(this).val() == 2) {
                $(".customer_list_sampling").addClass('hide');
                $("#customers_sampling").removeClass('required');

            } else {
                $(".customer_list_sampling").removeClass('hide');
                $("#customers_sampling").addClass('required');
            }
        });
    });
</script>
@stop