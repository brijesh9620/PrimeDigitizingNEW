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
        <li class="breadcrumb-item"><a href="{{ ADMIN_URL }}design">Designs</a></li>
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
                            <form role="form" method="post" class="form-horizontal" id="frmEdit_design" name="frmEdit" onsubmit="return false;" action="{{action('Admin\DesignController@anyEdit', ['id'=> $id] )}}" enctype="multipart/form-data">
                                <h3>{{ $title }} </h3>
                                <input type="hidden" name="for" value="Design" id="request_for">
                                <input type="hidden" name="redirect_url" value="{{ADMIN_URL}}design" id="redirect_url">
                                <div class="row">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label>
                                                Design Type <span class="text-danger"> *</span>
                                            </label>
<!--                                                <select class="form-control form-control-sm input-icon selectpicker required" id="design_type" name="design_type" placeholder="Design Type">
                                                <option value="" >--Select--</option>
                                                <option value="Embroidery" {{ $record->design_type == 'Embroidery' ? 'selected=""' : '' }}>Embroidery</option>
                                                <option value="Vector Art" {{ $record->design_type == 'Vector Art' ? 'selected=""' : '' }}>Vector Art</option>
                                            </select>-->
                                            <div class="row">
                                                <div class="col-4">
                                                    <div class="n-chk">
                                                        <label class="new-control new-checkbox checkbox-primary">
                                                            <input type="radio" class="new-control-input switch required-least-one design_type" name="design_type" id="embroidery" value="Embroidery" groupid="design_type" {{ $record->design_type == 'Embroidery' ? 'checked="checked"' : '' }}>
                                                            <span class="new-control-indicator "></span>Embroidery
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="n-chk">
                                                        <label class="new-control new-checkbox checkbox-primary">
                                                            <input type="radio" class="new-control-input switch design_type" name="design_type" id="vector_art" value="Vector Art" groupid="design_type" {{ $record->design_type == 'Vector Art' ? 'checked="checked"' : '' }}>
                                                            <span class="new-control-indicator"></span>Vector Art
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Name <span class="text-danger"> * </span>
                                            </label>
                                            <input type="text" class="form-control form-control-sm required" name="design_name" placeholder="Design Name" id="design_name" value="{{$record->design_name}}" />
                                        </div>


                                        <div class="form-group">
                                            <label class="col-form-label">Dimensions <span class="text-danger">*</span> <span data-popup="popover-custom" title="" data-trigger="hover" data-content="<span class='text-white'><h5> Note </h5>Enter 1 dimension to let the design's aspect ratio determine the other. Or leave blank to let our digitizer decide. All orders over 125mm (5 inches) are considered back designs.</span>" data-html="true"><i class='icon-help'></i></span></label>
                                            <?php
                                            if ($record->dimensions_height != '') {
                                                $d_dimensions_type = "Height";
                                                $d_dimensions_width = $record->dimensions_height;
                                            } else {
                                                $d_dimensions_type = "Width";
                                                $d_dimensions_width = $record->dimensions_width;
                                            }
                                            ?>
                                            <div class="row">
                                                <div class="col-4 dimension-size">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control required number max-value-Dimensions maxlengthdecimal" placeholder="Dimensions" name="d_dimensions_width" value="{{ old('d_dimensions_width',$d_dimensions_width) }}" groupid="dimension" max-value="10000" maxlengthdecimal="2">
                                                        @if ($errors->has('d_dimensions_width'))
                                                        <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_width')}}</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <select class="form-control selectpicker required" id="e_dimensions_type" name="e_dimensions_type" placeholder="Measurement">
                                                            <option value="">Measurement</option>
                                                            <!--<option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>Measurement</option>-->
                                                            <option value="Inches" {{ old('e_dimensions_type', $record->dimensions_type) == 'inches' ? ' selected=""' : '' }}>inches</option>
                                                            <!--<option value="cm" {{ old('e_dimensions_type', $record->dimensions_type) == 'cm' ? ' selected=""' : '' }}>cm</option>-->
                                                            <!--<option value="mm" {{ old('e_dimensions_type', $record->dimensions_type) == 'mm' ? ' selected=""' : '' }}>mm</option>-->
                                                        </select>
                                                        @if ($errors->has('e_dimensions_type'))
                                                        <span class="help-block help-block-error" >{{ $errors->first('e_dimensions_type') }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <select class="form-control selectpicker required" name="d_dimensions_type" id="d_dimensions_type" placeholder="Width/Height">
                                                            <option value="">Width/Height</option>
                                                            <option value="Width" {{ old('d_dimensions_type',$d_dimensions_type) == 'Width' ? ' selected=""' : '' }}>Width</option>
                                                            <option value="Height" {{ old('d_dimensions_type',$d_dimensions_type) == 'Height' ? ' selected=""' : '' }}>Height</option>
                                                        </select>
                                                        @if ($errors->has('d_dimensions_type'))
                                                        <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_type') }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group design-stitch-count {{ $record->design_type == 'Vector Art' ? 'hide' : '' }}">
                                            <label>
                                                Stitch Count
                                            </label>
                                            <input type="text" class="form-control form-control-sm number" name="stitch_count" placeholder="Stitch Count" id="stitch_count" value="{{$record->stitch_count}}" />
                                        </div>
                                        <!--                                        <div class="form-group">
                                                                                    <label>
                                                                                        File Type
                                                                                    </label>
                                                                                    <input type="text" class="form-control form-control-sm" name="file_type" placeholder="File Type" id="file_type" value="{{$record->file_type}}" />
                                                                                </div>-->
                                        <div class="form-group">
                                            <label>
                                                Design Category
                                            </label>
                                            <div class="customers-boxs">
                                                <select class="selectpicker form-control required" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="category" name="category[]" placeholder="Design Category">
                                                    @if(isset($categories) && !empty($categories))
                                                    @foreach($categories as $key=>$category)
                                                    <?php
                                                    $selected = '';
                                                    if (!empty($existing_categories) && in_array($key, $existing_categories)) {
                                                        $selected = 'selected="selected"';
                                                    }
                                                    ?>
                                                    <option value="{{$key}}" {{$selected}}>{{$category}}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>
                                                File Type
                                            </label>
                                            <!--<input type="text" class="form-control form-control-sm" name="file_type" placeholder="File Type" id="file_type"/>-->
                                            <div class="customers-boxs">
                                                <select class="selectpicker form-control required" multiple data-actions-box="true" data-live-search="true" data-selected-text-format="count > 1" id="file_type" name="file_type[]" placeholder="File Type">
                                                    @if(isset($file_types) && !empty($file_types))
                                                    @foreach($file_types as $key=>$type)
                                                    <?php
                                                    $selected = '';
                                                    if (!empty($types) && in_array($key, $types)) {
                                                        $selected = 'selected="selected"';
                                                    }
                                                    ?>
                                                    <option value="{{$key}}" {{$selected}}>{{$type}}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="inputAddress">Image </label>
                                            <div class="form-group file-edit-input-button">
                                                <button class="btn btn-outline-primary" type="button" id="edit_design_image_btn" data-key="1">Select Image</button>
                                                <input name="v_image[]" id="v_edit_image_1" type="file" class="hide v_edit_design_image" multiple="" />
                                                <?php
                                                $v_image = [];
                                                if (isset($record->design) && $record->design != '') {
                                                    $v_image = json_decode($record->design);
                                                    if (json_last_error() !== 0) {
                                                        $v_image[] = $record->design;
                                                    }
                                                }
                                                ?>
                                                <div id="v_edit_image_preview">
                                                    @if(isset($v_image) && !empty($v_image))
                                                    @foreach($v_image as $index => $image)
                                                    @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                                                    <?php
                                                    $cnt = ($index >= 1) ? $index : '';
                                                    $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                                    $filename = str_replace(' ', '', $record->design_name) . ' ' . $cnt . '.' . $file_ext;
                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                                                    $download_url = SITE_URL . 'get-design-image/' . $image . '/' . $filename;
                                                    ?>
                                                    <div class="att-img-preview margin-top-5">
                                                        @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                                        <img src="{{$generate_url}}" style="display: inline-block; max-height: 50px; margin-top: 10px;  margin-left: 10px;">
                                                        @endif
                                                        <span class="attach-img-name ml-1"><a href="{{$download_url}}" download="{{$filename}}">{{$filename}}</a></span>
                                                    </div>
                                                    @endif
                                                    @endforeach
                                                    @endif
                                                </div>
                                                <p class="mt-1"><span class="label label-sm label-danger">Note</span> Maximum file size 30 kb.</p>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="inputAddress">Digitized File </label>
                                            <div class="form-group file-digitized-edit-input-button">
                                                <button class="btn btn-outline-primary" type="button" id="image_digitized_edit_upload_btn" data-key="1">Select Image</button>
                                                <input name="v_digitized_image[]" id="v_digitized_edit_image_1" type="file" class="hide v_digitized_edit_image" multiple="" />
                                                <?php
                                                $v_image = [];
                                                $v_image_name = [];
                                                $digitized_status = [];
                                                if (isset($record->digitized_file) && $record->digitized_file != '') {
                                                    $v_image = json_decode($record->digitized_file);
                                                    $v_image_name = json_decode($record->digitized_file_name);
                                                    $digitized_status = json_decode($record->digitized_file_status);
                                                    if (json_last_error() !== 0) {
                                                        $v_image[] = $record->digitized_file;
                                                        $v_image_name[] = $record->digitized_file_name;
                                                        $digitized_status[] = $record->digitized_file_status;
                                                    }
                                                }
                                                ?>
                                                <div id="v_active_edit_image_preview">
                                                    @if(isset($v_image) && !empty($v_image))
                                                    @foreach($v_image as $index1 => $img)
                                                    @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $img))
                                                    <?php
                                                    $cnt = ($index1 >= 1) ? $index1 : '';
                                                    $file_ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
                                                    $filename = str_replace(' ', '', $record->design_name) . '_digitized ' . $cnt . '.' . $file_ext;
                                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($img, 'design');
                                                    $download_url = SITE_URL . 'get-design-image/' . $img . '/' . $v_image_name[$index1];
                                                    $d_status = $digitized_status[$index1] == '1' ? 'checked' : '';
                                                    ?>
                                                    <div class="att-img-preview margin-top-5">
                                                        @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                                        <img src="{{$generate_url}}" style="display: inline-block; max-height: 50px; margin-top: 10px;  margin-left: 10px;">
                                                        @endif
                                                        <span class="attach-img-name ml-1"><a href="{{$download_url}}" download="{{$v_image_name[$index1]}}">{{$v_image_name[$index1]}}</a></span>
                                                        <a href="javascript:void(0);" class="remove_sample ml-4" id="{{($index1 + 1)}}" data-fileid="{{($index1 + 1)}}" rel="{{$index1}}" data-type="digitized" data-id="{{$id}}" data-href="{{ ADMIN_URL }}design/remove-upload-image"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a>
                                                        <label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 digitized_design_status">
                                                            <input type="checkbox" name="digitized_edit_status[]" rel="{{$index1}}" class="customer_sew_out switch change_digitizing_edit_status digitized_edit_status" data-from="edit" data-href="{{ADMIN_URL}}design/change-upload-image-status" data-type="sample" data-id="{{$id}}" id="digitized_status" {{$d_status}}>
                                                            <span class="slider"></span>
                                                        </label>
                                                    </div>
                                                    @endif
                                                    @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                Status
                                            </label>
                                            <div class="form-group">
                                                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                                                    <input type="checkbox" name="is_active" class="customer_sew_out switch" id="is_active" @if(old('is_active', empty($record))) " "; @else @if($record->is_active == '1') checked="checked"; @endif @endif>
                                                           <span class="slider"></span>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="inputAddress" class="control-label "> Is free? <span class="text-danger"> *</span></label>
                                            <div class="row">
                                                <div class="col-4">
                                                    <div class="n-chk">
                                                        <label class="new-control new-checkbox checkbox-primary">
                                                            <input type="radio" class="new-control-input switch required-least-one" name="is_free" id="free" value="1" groupid="is_free" {{ (isset($record) && !empty($record) && $record->is_free == '1') ? 'checked="checked"' : '' }}>
                                                            <span class="new-control-indicator"></span>Free
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="n-chk">
                                                        <label class="new-control new-checkbox checkbox-primary">
                                                            <input type="radio" class="new-control-input switch" name="is_free" id="paid" value="0" groupid="is_free" {{ (isset($record) && !empty($record) && $record->is_free == '0') ? 'checked="checked"' : '' }}>
                                                            <span class="new-control-indicator"></span>Paid
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group design-wise-price {{$record->is_free == '0' ? '' : 'hide'}}">
                                            <label>
                                                Price
                                                <span class="text-danger"> * </span>
                                            </label>
                                            <input type="text" class="form-control form-control-sm number" name="price" placeholder="Price" id="design_price" maxlength="10" value="{{$record->price}}" />
                                        </div>

                                        <div class="form-group design-wise-price {{$record->is_free == '0' ? '' : 'hide'}}">
                                            <label>
                                                Discounted price
                                            </label>
                                            <input type="text" class="form-control form-control-sm number" name="discount_price" placeholder="Discount Price" id="discount_price" maxlength="10" value="{{$record->discount_price}}" />
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-3">Save</i></button>
                                        <a type="button" class="btn btn-outline-danger mt-3" id="reset_form" href="{{ ADMIN_URL }}design">Cancel</a>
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
<div class="modal fade" id="design_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title status-title" id="exampleModalLabel"><span id="title_order_id">Design detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body">
                {{-- <div class="row static-info">
                    <div class="col-md-3 name">Description</div>
                    <div class="col-md-9 value">
                        <textarea id="cancel_remark" name="cancel_remark" class="form-control" rows="3" required></textarea>
                    </div>
                </div> --}}
                <div class="table-responsive mb-4">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr role="row" class="heading">
                                <th width="30%">Type</th>
                                <th width="70%">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Design Type</td>
                                <td id="design_type_modal"></td>
                            </tr>
                            <tr>
                                <td>Name</td>
                                <td id="design_name_modal"></td>
                            </tr>
                            <tr>
                                <td>Dimensions</td>
                                <td id="dimensions_modal"></td>
                            </tr>
                            <tr>
                                <td>Design Category</td>
                                <td id="category_modal"></td>
                            </tr>
                            <tr>
                                <td>File Type</td>
                                <td id="file_type_modal"></td>
                            </tr>
                            <tr>
                                <td>Image</td>
                                <td id="v_image_modal">
                                    <?php
                                        $v_image = [];
                                        if (isset($record->design) && $record->design != '') {
                                            $v_image = json_decode($record->design);
                                            if (json_last_error() !== 0) {
                                                $v_image[] = $record->design;
                                            }
                                        }
                                    ?>
                                    @if(isset($v_image) && !empty($v_image))
                                    @foreach($v_image as $index => $image)
                                    @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image))
                                    <?php
                                    $cnt = ($index >= 1) ? $index : '';
                                    $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                    $filename = str_replace(' ', '', $record->design_name) . ' ' . $cnt . '.' . $file_ext;
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                                    $download_url = SITE_URL . 'get-design-image/' . $image . '/' . $filename;
                                    ?>
                                    <div class="att-img-preview margin-top-5">
                                        @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                        <img src="{{$generate_url}}" style="display: inline-block; max-height: 50px; margin-top: 10px;  margin-left: 10px;">
                                        @endif
                                        <span class="attach-img-name ml-1"><a href="{{$download_url}}" download="{{$filename}}">{{$filename}}</a></span>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Digitized File</td>
                                <td id="digitized_file_modal">
                                    <?php
                                    $v_image = [];
                                    $v_image_name = [];
                                    $digitized_status = [];
                                    if (isset($record->digitized_file) && $record->digitized_file != '') {
                                        $v_image = json_decode($record->digitized_file);
                                        $v_image_name = json_decode($record->digitized_file_name);
                                        $digitized_status = json_decode($record->digitized_file_status);
                                        if (json_last_error() !== 0) {
                                            $v_image[] = $record->digitized_file;
                                            $v_image_name[] = $record->digitized_file_name;
                                            $digitized_status[] = $record->digitized_file_status;
                                        }
                                    }
                                    ?>
                                    @if(isset($v_image) && !empty($v_image))
                                    @foreach($v_image as $index1 => $img)
                                    @if(Storage::disk('s3')->exists(DESIGN_PATH . '/' . $img))
                                    <?php
                                    $cnt = ($index1 >= 1) ? $index1 : '';
                                    $file_ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
                                    $filename = str_replace(' ', '', $record->design_name) . '_digitized ' . $cnt . '.' . $file_ext;
                                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($img, 'design');
                                    $download_url = SITE_URL . 'get-design-image/' . $img . '/' . $v_image_name[$index1];
                                    $d_status = $digitized_status[$index1] == '1' ? 'checked' : '';
                                    ?>
                                    <div class="att-img-preview margin-top-5">
                                        @if(in_array($file_ext, ['jpeg','jpg', 'png'])) 
                                        <img src="{{$generate_url}}" style="display: inline-block; max-height: 50px; margin-top: 10px;  margin-left: 10px;">
                                        @endif
                                        <span class="attach-img-name ml-1"><a href="{{$download_url}}" download="{{$v_image_name[$index1]}}">{{$v_image_name[$index1]}}</a></span>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td id="status_modal"></td>
                            </tr>
                            <tr>
                                <td>Is free?</td>
                                <td id="is_free_modal"></td>
                            </tr>
                            <tr>
                                <td>Price </td>
                                <td id="price_modal"></td>
                            </tr>
                            <tr>
                                <td>Discounted price</td>
                                <td id="discount_price_modal"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary blue-madison button-next" id="confirm_form"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Confirm</button>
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

        $(document).on('change', 'input[name="is_free"]', function () {
            var value = $(this).val();

            if (value == 0) {
                $('.design-wise-price').removeClass('hide');
                $('#design_price').addClass('required');
            } else {
                $('.design-wise-price').addClass('hide');
                $('#design_price').removeClass('required');
            }
        });

        $(document).on('change', '#design_type', function () {
            var value = $(this).val();

            if (value == 'Vector Art') {
                $('.design-stitch-count').addClass('hide');
            } else {
                $('.design-stitch-count').removeClass('hide');
            }
        });
    });

</script>

<script type="text/javascript">
    $(document).on('click', '.remove_sample', function () {
        var btn = $(this);
        var image_no = $(this).attr('rel');
        var url = $(this).data('href');
        var order_id = $(this).data('id');
        var image_type = $(this).data('type');
        bootbox.confirm('Are you sure you want to do this? ', function (confirmed) {
            if (confirmed) {
                $.post(url, {'order_id': order_id, 'image_type': image_type, 'image_no': image_no}, function (data) {
                    if (data == 'FALSE') {
                        toastr.error('Please try again later.', 'Error!');
                    } else {
                        $(btn).parent().remove();
                    }
                });
            }
        });
    });
    $(document).on('click', '.design_type', function () {
        var value = $(this).val();
        getFileType(value);
        if (value == 'Vector Art') {
            $('.design-stitch-count').addClass('hide');
        } else {
            $('.design-stitch-count').removeClass('hide');
        }
    });
    function getFileType(value = 'Embroidery') {
        var options = '';
        $.get(ADMIN_URL + 'design-file-type/get-list', {'design_type': value}, function (data) {
            data = JSON.parse(data);
            $.each(data, function (val, label) {
                options += '<option value="' + val + '">' + label + '</option>';
            });
            $('.form-group #file_type').html(options);
            $('.form-group #file_type').selectpicker('val', options);
            $('.form-group #file_type').selectpicker('refresh');
        });
    }
</script>
<script>
    var key = '';
    var validExtension = /(\.jpg|\.jpeg|\.gif|\.png|\.zip)$/i;
    var names = [];
    var attachmentFiles = [];
    var attachmentFilesStatus = [];
    var fileIdCounter = 0;
    var activefileIdCounter = 0;
    var activeFiles = [];
    var active_names = [];
    $(document).ready(function () {

        $(document).on('click', '#image_digitized_edit_upload_btn', function () {
            key = $(this).attr('data-key');
            $(document).find('#v_digitized_edit_image_' + key).trigger('click');
        });

        $(document).on('change', '.v_digitized_edit_image', function () {
            var html = '';
            for (var i = 0; i < $(this).get(0).files.length; ++i) {
                var file = $(this).get(0).files[i];
                var fileName = file.name;
                if (validExtension.exec(fileName)) {
                    if ($.inArray(file.name, names) !== -1) {
                        toastr.error(file.name + ' is already upload.', 'Error!');
                    } else {
                        var fileId = 'file' + fileIdCounter;
                        var filename = file.name;
                        attachmentFiles.push({
                            id: fileId,
                            file: file
                        });
                        fileIdCounter++;
                        if (fileIdCounter == 1) {
                            $('.digitized_edit_status:checked').prop('checked', false);
                            attachmentFilesStatus.push({
                                id: fileId,
                                status: '1'
                            });
                        } else {
                            attachmentFilesStatus.push({
                                id: fileId,
                                status: '0'
                            });
                        }
                        $(this).closest('div').find('.help-block-error').remove();
                        var reader = new FileReader();
                        reader.fileName = file.name;
                        reader.fileId = fileId;
                        reader.fileType = file.type;
                        reader.fileIdCounter = fileIdCounter;
                        reader.onload = function (e) {
                            var html = '';
                            var html_modal = '';
                            html += '<div class="att-img-preview margin-top-5 mt-1">';
                            html += '<div class="att-img-preview margin-top-5 mt-1">';
                            if (e.target.fileType == 'image/png' || e.target.fileType == 'image/jpeg' || e.target.fileType == 'image/jpg') {
                                html += '<img src="' + e.target.result + '" style="display: inline-block; max-height: 40px; margin-top: 10px;  margin-left: 10px;">';
                                html_modal += '<img src="' + e.target.result + '" style="display: inline-block; max-height: 40px; margin-top: 10px;  margin-left: 10px;">';
                            }
                            var checkClass = '';
                            if (e.target.fileIdCounter == 1) {
                                checkClass = 'checked="checked"';
                            }
                            html += '<span class="attach-img-name ml-1">' + e.target.fileName + '</span><a href="javascipt:void(0);" class="remove-edit-attach-img ml-4" id="' + e.target.fileId + '" data-fileid="' + e.target.fileId + '"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a><label class="switch s-icons s-outline s-outline-primary ml-4 mt-1 digitized_design_status"><input type="checkbox" name="digitized_status[]" class="customer_sew_out switch change_digitizing_edit_status digitized_edit_status design_jq_change" id="digitized_status" value="0" image_no="' + e.target.fileId + '" data-count="' + e.target.fileIdCounter + '" ' + checkClass + '><span class="slider"></span></label>';
                            html_modal += '<span class="attach-img-name ml-1">' + e.target.fileName + '</span>';
                            $("#v_active_edit_image_preview").append(html);
                            $("#digitized_file_modal").append(html_modal);
                        }
                        reader.readAsDataURL(file);
                        var count = parseInt(key) + 1;
                        $('.file-digitized-edit-input-button').append('<input name="v_digitized_image[]" id="v_digitized_edit_image_' + count + '" type="file" class="hide v_digitized_edit_image" multiple="" />');
                        $("#image_digitized_edit_upload_btn").attr('data-key', count);
                        names.push($(this).get(0).files[i].name);
                    }
                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    //$("#login_img_preview").empty();
                    //$('#v_banner_image').val('');
                    return false;
                }
            }
        });

        $(this).on("click", ".remove-edit-attach-img", function (e) {
            e.preventDefault();
            var fileId = $(this).parent().children("a").data("fileid");
            for (var i = 0; i < attachmentFiles.length; ++i) {
                if (attachmentFiles[i].id === fileId) {
                    attachmentFiles.splice(i, 1);
                    attachmentFilesStatus.splice(i, 1);
                    names.splice(i, 1);
                    fileIdCounter--;
                }
            }

            $(this).parent().remove();
        });

        // $(document).on('change', '.design_jq_change', function(){
        //     var numberOfChecked = $('.digitized_edit_status:checked').length;
        //     $('.digitized_edit_status:checked').prop('checked', false);
        //     $(this).prop('checked', true);
        //     var fileId = $(this).attr('image_no');
        //     for (var i = 0; i < attachmentFilesStatus.length; ++i) {
        //         if (attachmentFilesStatus[i].id === fileId) {
        //             if($(this).is(':checked')) {
        //                 attachmentFilesStatus[i].status = '1';
        //             } else {
        //                 attachmentFilesStatus[i].status = '0';
        //             }
        //         } else {
        //             attachmentFilesStatus[i].status = '0';
        //         }
        //     }
        // });

        $(document).on('change', '.change_digitizing_edit_status', function () {
            var numberOfChecked = $('.change_digitizing_edit_status:checked').length;
            $('.change_digitizing_edit_status:checked').prop('checked', false);

            $(this).prop('checked', true);
        });

        $(document).on('click', '#edit_design_image_btn', function () {
            key = $(this).attr('data-key');
            $(document).find('#v_edit_image_' + key).trigger('click');
        });

        $(document).on('change', '.v_edit_design_image', function () {
            var html = '';
            for (var i = 0; i < $(this).get(0).files.length; ++i) {
                var file = $(this).get(0).files[i];
                var fileName = file.name;
                if (validExtension.exec(fileName)) {
                    if ($.inArray(file.name, active_names) !== -1) {
                        toastr.error(file.name + ' is already upload.', 'Error!');
                    } else {
                        if (file.size > 30720) {
                            toastr.error('File ' + file.name + ' exceeds maximum allowed upload size of 30 KB.', 'Error!');
                        } else {
                            var fileId = 'file' + activefileIdCounter;
                            var filename = file.name;
                            $(this).closest('div').find('.help-block-error').remove();
                            var reader = new FileReader();
                            reader.fileName = file.name;
                            reader.fileId = fileId;
                            reader.fileType = file.type;
                            reader.onload = function (e) {
                                var html = '';
                                var html_modal = '';
                                html += '<div class="att-img-preview margin-top-5 mt-1">';
                                html_modal += '<div class="att-img-preview margin-top-5 mt-1">';
                                if (e.target.fileType == 'image/png' || e.target.fileType == 'image/jpeg' || e.target.fileType == 'image/jpg') {
                                    html += '<img src="' + e.target.result + '" style="display: inline-block; max-height: 40px; margin-top: 10px;  margin-left: 10px;">';
                                    html_modal += '<img src="' + e.target.result + '" style="display: inline-block; max-height: 40px; margin-top: 10px;  margin-left: 10px;">';
                                }
                                html += '<span class="attach-img-name ml-1">' + e.target.fileName + '</span>';
                                html_modal += '<span class="attach-img-name ml-1">' + e.target.fileName + '</span>';
                                $("#v_edit_image_preview").html(html);
                                $("#v_image_modal").html(html_modal);
                            }
                            reader.readAsDataURL(file);
                            var count = parseInt(key) + 1;
                            active_names.push($(this).get(0).files[i].name);
                        }
                    }
                } else {
                    toastr.error('Please select only image file (eg: .png, .jpeg, .jpg,', 'Error!');
                    //$("#login_img_preview").empty();
                    //$('#v_banner_image').val('');
                    return false;
                }
            }
        });

        $(this).on("click", ".remove-edit-active-img", function (e) {
            e.preventDefault();
            var fileId = $(this).parent().children("a").data("fileid");
            for (var i = 0; i < activeFiles.length; ++i) {
                if (activeFiles[i].id === fileId) {
                    activeFiles.splice(i, 1);
                    active_names.splice(i, 1);
                }
            }

            $(this).parent().remove();
        });
        $("#frmEdit_design").submit(function () {
        var form = $("#frmEdit_design");
        form.find('.duplicate-error').hide();
        form.find(".form-group").removeClass('has-error');

        if (form_valid("#frmEdit_design")) {
             // $('.spinner-add-edit-form').show();
             $('#design_type_modal').text($('input[name="design_type"]:checked').val());
            $('#design_name_modal').text($('input[name="design_name"]').val());
            $('#dimensions_modal').text($('#d_dimensions_type' ).find(':selected').text() + ' | ' + $('input[name="d_dimensions_width"]' ).val() + ' ' + $('#e_dimensions_type' ).find(':selected').text());
            var category_modal = '';
            $("#category").find(':selected').each(function() {
                category_modal += this.text + '<br>';
            });
            $('#category_modal').html(category_modal);

            var file_type_modal = '';
            $("#file_type").find(':selected').each(function() {
                file_type_modal += this.text + '<br>';
            });
            $('#file_type_modal').html(file_type_modal);
            if($('#is_active').attr("checked")){
                $('#status_modal').text('On');
            } else {
                $('#status_modal').text('Off');
            }
            var is_free = $('input[name="is_free"]:checked').val();
            if(is_free == '1'){
                $('#is_free_modal').text('Yes');
                $('#price_modal').parent().hide();
                $('#discount_price_modal').parent().hide();
            }else{
                $('#is_free_modal').text('No');
                $('#price_modal').text('$' + $('input[name="price"]').val());
                $('#discount_price_modal').text('$' + $('input[name="discount_price"]').val());
                $('#price_modal').parent().show();
                if($('input[name="discount_price"]').val() != ''){
                    $('#discount_price_modal').parent().show();
                }else{
                    $('#discount_price_modal').parent().hide();
                }
            }

            if ($('#image_val1 img').prop('src') != undefined && $('#image_val1 img').prop('src') != '' && $('#image_val1 img').prop('src').indexOf("base64") > 0) {
                $('#v_logo_val1').val($('#image_val1 img').prop('src'));
            }

            $('#design_modal').modal('toggle');
        } else {
            $('.spinner-add-edit-form').hide();
            save_and_continue_flag = false;
        }
        return false;
    });
        $('#confirm_form').click(function (e) { 
            var form = $("#frmEdit_design");
            $('.spinner-add-edit-form').show();
            var curObj = $(this);
            curObj.find('button[type=submit]').attr('disabled', 'disabled');
            $("#btn_usp_intro").text("Please wait");
            var formData = new FormData($('#frmEdit_design')[0]);
            if (typeof attachmentFiles !== 'undefined' && attachmentFiles.length > 0) {
                for (var i = 0, len = attachmentFiles.length; i < len; i++) {
                    formData.append("v_application_images[]", attachmentFiles[i].file);
                }
//attachmentFiles = [];
            }
            if (typeof activeFiles !== 'undefined' && activeFiles.length > 0) {
                for (var i = 0, len = activeFiles.length; i < len; i++) {
                    formData.append("v_activeFiles[]", activeFiles[i].file);
                }
//activeFiles = [];
            }
            if (typeof attachmentFilesStatus !== 'undefined' && attachmentFilesStatus.length > 0) {
                if ($('.design_jq_change').length > 0) {
                    $('.design_jq_change').each(function (i, obj) {
                        var status = '';
                        if ($(obj).is(":checked")) {
                            attachmentFilesStatus[i].status = '1';
                        } else {
                            attachmentFilesStatus[i].status = '0';
                        }
                    });
                }
                for (var i = 0, len = attachmentFilesStatus.length; i < len; i++) {
                    formData.append("digitizing_status[]", attachmentFilesStatus[i].status);
                }


//activeFiles = [];
            }

            if ($('.change_digitizing_edit_status').length > 0) {
                $('.change_digitizing_edit_status').each(function (i, obj) {
                    var status = '';
                    if ($(obj).is(":checked")) {
                        status = '1';
                    } else {
                        status = '0';
                    }

                    formData.append("digitizing_status_edit[]", status);
                });
            }

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $("#frmEdit_design").attr("action"),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (data) {
                    $('.spinner-add-edit-form').hide();
                    curObj.find('button[type=submit]').removeAttr('disabled');
                    if ($.trim(data) == '') {
                        form.find('.alert-success').show();
                        form.find('.alert-danger').hide();
                        form.find('.duplicate-error').hide();
                        form.find('.duplicate_name_error').hide();
                        setTimeout(function () {
                            form.find('.alert-success').fadeOut(4000);
                        }, 3000);
                        if ($("#redirect_url").length == 1) {
                            $("html, body").animate({
                                scrollTop: 0
                            }, 600);
                            $('.spinner-add-edit-form').hide();
                            toastr.success($('input[name=for]').val() + ' edited.', 'Success!');
                            setTimeout(function () {
                                window.location.href = $("#redirect_url").val();
                            }, 3000);
                            //window.location.href = $("#redirect_url").val();
                            /*$('#frmAdd_new').trigger("reset");
                             $('#edit-form').hide();
                             $('#add-form').show();
                             toastr.success('User edited successfully.', 'Success!');
                             $('#datatable_ajax').DataTable().ajax.reload();*/
                        } else {
                            //window.location = strstr($("#frmEdit_design").attr("action"), '/edit/', true);
                            $('#frmAdd_new').trigger("reset");
                            $('#edit-form').hide();
                            $('#add-form').show();
                            toastr.success('User updated.', 'Success!');
                            $('#datatable_ajax').DataTable().ajax.reload();
                        }
                    } else {
                        form.find('.alert-success').hide();
                        form.find('.alert-danger').show();
                        $(document).find(".validate_error").remove();
                        $(data).each(function (i, val) {
                            $.each(val, function (key, v) {
                                $('#frmEdit_design #' + key).closest('.form-group').addClass('has-error');
                                $('#frmEdit_design #' + key).attr('style', 'border-color: rgb(185, 74, 72)');
                                $('#frmEdit_design #' + key).after('<span id="' + key + '_error" class="help-block help-block-error validate_error">' + v + '</span>');
                            });
                        });
                        if ($('.has-error .form-control').length > 0) {
                            $('html, body').animate({
                                scrollTop: $('.has-error .form-control').first().offset().top - 200
                            }, 1000);
                            $('.has-error .form-control').first().focus()
                        }
                        toastr.error('Something went wrong.', 'error!');
                        $('.spinner-add-edit-form').hide();
                    }
                }
            });
            
        });
    });
</script>

@stop
