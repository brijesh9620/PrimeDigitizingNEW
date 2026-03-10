@extends('admin.layouts.default')
@section('css')
<link rel="stylesheet" type="text/css"
      href="{{ ASSET_URL }}plugins/bootstrap-select/bootstrap-select.min.css{{CSS_VERSION}}" />
@stop

@section('js')
<script type="text/javascript"
src="{{ ASSET_URL }}plugins/bootstrap-select/bootstrap-select.min.js{{JS_VERSION}}"></script>
@stop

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
                <form action="{{action('Admin\QuotationsController@anyEdit', array('id' => $id))}}" class="form-horizontal" id="editOrderFrm" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="request_type" value="{{$record->request_type}}"/>
                    <div class="form-wizard">
                        <div class="form-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab1">

                                    <h3 class="form-section">Design</h3>
                                    <div class="main_order_body">
                                        <?php
                                        $designs = [];
                                        if ($record->order_detail->v_design !== null && $record->order_detail->v_design != '') {
                                            $designs = json_decode($record->order_detail->v_design);
                                            if (json_last_error() !== 0) {
                                                $designs[] = $record->order_detail->v_design;
                                            }
                                        }
                                        $last = (array_key_last($designs) + 2);
                                        ?>
                                        @if (intval($record->v_order_id) > LAST_ORDER)
                                        @foreach($designs as $index => $design)
                                        <?php
                                        $cnt = ($index >= 1) ? $index : '';
                                        $file_ext = strtolower(pathinfo($design, PATHINFO_EXTENSION));
                                        $filename = $record->v_order_id . '-' . str_replace(' ', '', $record->order_detail->v_design_name) . $cnt . '.' . $file_ext;
                                        ?>
                                        @if(Storage::disk('s3')->exists(ORDER_FILES_PATH.'/'.$design))
                                        <div class="form-group row">
                                            <label class="control-label col-md-2"><?php echo ($index == 0) ? 'Your Design' : 'Additional <br/> Design ' . ($index) ?>
                                            </label>
                                            <div class="col-md-10">
                                                @if(in_array($file_ext, ['jpeg','jpg', 'png']))
                                                <?php
                                                $generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                $download_url = SITE_URL . 'get-image/' . $design . '/' . $filename;
                                                ?>
                                                <a href="{{ $generate_url }}" data-popup="lightbox">
                                                    <img class="mr-1 mb-1" src="{{  $generate_url}}" style="width: 70px;"/>
                                                </a>
                                                <span class='mr-2'><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                                                <input type='hidden' name='v_design_added[]' value='{{$design}}' />
                                                @else
                                                <span class='image-name'><a href="{{ $download_url }}" download="{{ $filename }}">{{ $filename }}</a></span>
                                                @endif
                                            </div>
                                        </div>

                                        @endif
                                        @endforeach
                                        @else
                                        @foreach($designs as $index => $design)
                                        @if(Storage::disk('s3')->exists(CUSTOMER_DESIGNS_EXIST_PATH.'/'.$design))
                                        <div class="form-group row">
                                            <label class="control-label col-md-2"><?php echo ($index == 0) ? 'Your Design' : 'Additional <br/> Design ' . ($index) ?>                                
                                            </label>
                                            <div class="col-md-10">
                                                @if(in_array(strtolower(pathinfo($design, PATHINFO_EXTENSION)), ['jpeg','jpg', 'png']))
                                                <?php
                                                $generate_url = S3_URL . CUSTOMER_DESIGNS_EXIST_PATH . '/' . $design;
                                                $download_url = SITE_URL . 'get-exist-image/' . $design;
                                                ?>
                                                @if($record->v_order_id > LAST_OLD_ORDER)
                                                <a href="{{ $generate_url }}" data-popup="lightbox">
                                                    <img class="mr-1 mb-1" src="{{  $generate_url }}" style="width: 70px;"/>
                                                </a>
                                                @endif
                                                <span class='mr-2'><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                <input type='hidden' name='v_design_added[]' value='{{$design}}' />
                                                @else
                                                <span class='image-name'><a href="{{ $download_url }}" download="{{ $design }}">{{ $design }}</a></span>
                                                @endif
                                            </div>
                                        </div>

                                        @endif
                                        @endforeach
                                        @endif
                                        @if(count($designs)<5)
                                        <div class="order_body" data-value="{{$last}}" id="order_body_{{$last}}">
                                            <div class="form-group row">

                                                <label class="control-label col-md-2">
                                                    <?php echo (count($designs) > 0) ? 'Additional <br/> Design ' . ($last - 1) : 'Your Design' ?>
                                                    @if(count($designs)==0)
                                                    <span class="text-danger">*</span>
                                                    @endif
                                                </label>
                                                <div class="col-md-2">
                                                    <a href="javascript:void(0);" class="btn btn-sm blue-madison button-next your_design_btn" id="your_design_btn_{{$last}}"><i class="fa fa-upload"></i> Upload design </a>
                                                    <input name="v_design[]" type="file" value="Upload design" id="your_design_file_{{$last}}" class="hide required your_design_file">
                                                    <p style="color: #25377e;" class="pt5 uploaded-file-name" id="uploaded-file-name-{{$last}}"></p>

                                                </div>
                                                <div class="col-md-1 margin-left-30">
                                                    <div class="form-group add_order_image_btn_div">
                                                        <a class="btn btn-sm blue-madison add_order_image_div btn-circle" href="javascript:void(0)" id="add_order_image_div_{{$last}}"><i class="fa fa-plus"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($errors->has('v_design'))
                                            <span class="help-block help-block-error" >{{ $errors->first('v_design') }}</span>
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                    <h3 class="form-section">Design Detail</h3>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4">
                                                    Design Name <span class="redLabel">*</span>
                                                </label>
                                                <div class="col-md-6">
                                                    <input name="v_design_name" type="text" placeholder="Design Name"
                                                           class="form-control required"
                                                           value="{{ old('v_design_name', $record->order_detail->v_design_name) }}">
                                                    @if ($errors->has('v_design_name'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('v_design_name') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4">
                                                    PO Number
                                                </label>
                                                <div class="col-md-6">
                                                    <input name="v_po_number" type="text" placeholder="PO number"
                                                           class="form-control number"
                                                           value="{{ old('v_po_number', $record->order_detail->v_po_number) }}">
                                                    @if ($errors->has('v_po_number'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('v_po_number') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4"> Dimensions <span class="redLabel">*</span>
                                                </label>
                                                <div class="col-md-6">
                                                    <select name="e_dimensions_type" class="form-control required"
                                                            placeholder="dimensions">
                                                        <option value="Inches"
                                                                {{ old('e_dimensions_type', $record->order_detail->e_dimensions_type) == 'Inches' ? ' selected=""' : ''  }}>
                                                                inches</option>
                                                        <option value="cm"
                                                                {{ old('e_dimensions_type', $record->order_detail->e_dimensions_type) ? ' selected=""' : ''  }}>
                                                                cm</option>
                                                        <option value="mm"
                                                                {{ old('e_dimensions_type', $record->order_detail->e_dimensions_type) ? ' selected=""' : ''  }}>
                                                                mm</option>
                                                    </select>
                                                    @if ($errors->has('e_dimensions_type'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('e_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4">
                                                    Include the background color? <span class="redLabel">*</span>
                                                </label>
                                                <div class="col-md-6">
                                                    <select name="e_include_background_color"  class="form-control required" placeholder="Include the background color?" id="e_include_background_color">
                                                        <option value="">--Select--</option>
                                                        <option value="Yes"
                                                                {{ old('e_include_background_color', $record->order_detail->e_include_background_color) == 'Yes' ? ' selected=""' : ''  }}>
                                                                Yes</option>
                                                        <option value="No"
                                                                {{ old('e_include_background_color', $record->order_detail->e_include_background_color)  == 'No' ? ' selected=""' : ''  }}>
                                                                No</option>
                                                    </select>
                                                    @if ($errors->has('e_include_background_color'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('e_include_background_color') }}</span>
                                                    @endif

                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4">
                                                    [Width] [Height] <span class="redLabel">*</span>
                                                </label>
                                                <div class="col-md-6 main-group">
                                                    <div class="col-md-6" style="padding-left:0">
                                                        <input name="d_dimensions_width" type="text" placeholder="Width" class="form-control required-one number" groupid="dimension" value="{{ old('d_dimensions_width', $record->order_detail->d_dimensions_width) }}">

                                                    </div>
                                                    <div class="col-md-6" style="padding-right:0">
                                                        <input name="d_dimensions_height" type="text" placeholder="Height" class="form-control required-one number" groupid="dimension" value="{{ old('d_dimensions_height', $record->order_detail->d_dimensions_height) }}">

                                                    </div>

                                                </div>
                                                @if ($errors->has('d_dimensions_width'))
                                                <span
                                                    class="help-block help-block-error">{{ $errors->first('d_dimensions_width') }}</span>
                                                @endif
                                                @if ($errors->has('d_dimensions_height'))
                                                <span
                                                    class="help-block help-block-error">{{ $errors->first('d_dimensions_height') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4"> No. of colors in Design: (Select
                                                    One)
                                                </label>
                                                <div class="col-md-6">
                                                    <select name="v_no_of_design_colors" class="form-control" placeholder="No. of colors in Design">
                                                        <option value="">--Select--</opt#on>
                                                            @for($i=1;$i<=7;$i++) <option value="{{$i}}"
                                                                                      {{ old('v_no_of_design_colors', $record->order_detail->v_no_of_design_colors) == $i ? ' selected=""' : '' }}>
                                                                                      {{$i}}</option>
                                                        @endfor
                                                        <option value="Multi"
                                                                {{ old('v_no_of_design_colors', $record->order_detail->v_no_of_design_colors) == 'Multi' ? ' selected=""' : '' }}>
                                                                Multi</option>
                                                        <option value="Let the Digitizer decide"
                                                                {{ old('v_no_of_design_colors', $record->order_detail->v_no_of_design_colors) == 'Let the Digitizer decide' ? ' selected=""' : '' }}>
                                                                Let the Digitizer decide</option>
                                                    </select>
                                                    @if ($errors->has('v_no_of_design_colors'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('v_no_of_design_colors') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                    </div>


                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4">
                                                    Turnaround <span class="redLabel">*</span>
                                                </label>
                                                <div class="col-md-6">
                                                    <select name="v_turnaround" class="form-control required"
                                                            placeholder="Turnaround">
                                                        <option value="">--Select--</option>
                                                        @foreach($order_option['turnaround'] as $val => $label)
                                                        <option value="{{ $val }}"
                                                                {{ old('v_turnaround', $record->order_detail->v_turnaround) == $val ? ' selected=""' : ''  }}>
                                                                {{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if ($errors->has('v_design_name'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('v_turnaround') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4"> Format: (Select One)</label>
                                                <div class="col-md-6">
                                                    <select name="v_format" class="form-control" placeholder="format">
                                                        <option value="">--Select--</option>
                                                        @foreach($order_option['format'] as $val => $label)
                                                        <option value="{{ $val }}" {{ old('v_format', $record->order_detail->v_format) == $val ? ' selected=""' : ''  }}>{{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if ($errors->has('v_format'))
                                                    <span class="help-block help-block-error">{{ $errors->first('v_format') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4"> Application <span
                                                        class="redLabel">*</span> </label>
                                                <div class="col-md-6">
                                                    <select name="v_application" class="form-control required" placeholder="Application">
                                                        <option value="">--Select--</option>
                                                        @foreach($enableApplicationId as $val)
                                                        <option value="{{ $val }}" {{ old('v_application', $record->order_detail->v_application) == $val ? ' selected=""' : ''  }}>{{ $order_option['application'][$val] }}</option>
                                                        @endforeach
                                                    </select>

                                                    @if ($errors->has('v_application'))
                                                    <span
                                                        class="help-block help-block-error">{{ $errors->first('v_application') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="control-label col-md-4"> Color </label>
                                            <div class="col-md-6">
                                                <select name="v_color" class="form-control" placeholder="Color" id="v_color">
                                                    <option value="">--Select--</option>
                                                    <option value="As per art"  {{ old('v_color', $record->order_detail->v_color) == 'As per art' ? ' selected=""' : '' }}>As per art</option>
                                                    <option value="1-color logo" {{ old('v_color', $record->order_detail->v_color) == '1-color logo' ? ' selected=""' : '' }}>1-color logo</option>
                                                    <option value="Other" {{ old('v_color', $record->order_detail->v_color) == 'Other' ? ' selected=""' : '' }}>Other</option>

                                                </select>

                                                @if ($errors->has('v_color'))
                                                <span class="help-block help-block-error">{{ $errors->first('v_color') }}</span>
                                                @endif
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4"> Printing process</label>
                                                <div class="col-md-6">
                                                    <select name="v_printing_process" class="form-control" placeholder="Printing process">
                                                        <option value="">--Select--</option>
                                                        <option value="Spot colors"  {{ old('v_printing_process', $record->order_detail->v_printing_process) == 'Spot colors' ? ' selected=""' : '' }}>Spot colors</option>
                                                        <option value="CMYK (Process color)" {{ old('v_printing_process', $record->order_detail->v_printing_process) == 'CMYK (Process color)' ? ' selected=""' : '' }}>CMYK (Process color)</option>

                                                    </select>
                                                    @if ($errors->has('v_printing_process'))
                                                    <span class="help-block help-block-error">{{ $errors->first('v_printing_process') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-6 other-color-div {{ old('v_color', $record->order_detail->v_color) == 'Other' ? '': 'hide '}}">
                                            <label class="control-label col-md-4"> Other Color Name <span class="redLabel">*</span></label>
                                            <div class="col-md-6">
                                                <input name="v_other_color" type="text" placeholder="Other Color" class="form-control {{ old('v_color', $record->order_detail->v_color) == 'Other' ? 'required': '' }}" id="v_other_color" value="{{ old('v_other_color', $record->order_detail->v_other_color) }}">

                                                @if ($errors->has('v_other_color'))
                                                <span class="help-block help-block-error">{{ $errors->first('v_other_color') }}</span>
                                                @endif
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-9">
                                    <button type="submit" class="btn blue-madison button-next">Update <i class="fa fa-check-square-o "></i></button>
                                    <a href="{{ ADMIN_URL }}quotations/detail/{{$id}}" class="btn btn-outline-danger button-previous">Cancel </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('custom-js')
<script>
$(document).ready(function () {
    $('.bs-select').selectpicker({
        iconBase: 'fa',
        tickIcon: 'fa-check'
    });

    $('#v_applique').change(function () {
        if ($(this).val() == 'Yes') {
            $('#v_applique_value').closest('div').removeClass('hide');
            $('#v_applique_value').addClass('required');

        } else {
            $('#v_applique_value').closest('div').addClass('hide');
            $('#v_applique_value').removeClass('required');
        }
    });

    $('#v_color').change(function () {
        if ($(this).val() == 'Other') {
            $('.other-color-div').removeClass('hide');
            $('#v_other_color').addClass('required');

        } else {
            $('.other-color-div').addClass('hide');
            $('#v_other_color').removeClass('required');
        }
    });

    $(document).on('click', '.your_design_btn', function () {
        var div_id = $(this).parents('.order_body').attr('data-value');
        $('#your_design_file_' + div_id).trigger('click');
    });

    $('#supporting_design1_btn').click(function () {
        $('#supporting_design1_file').trigger('click');
    });

    $('#supporting_design2_btn').click(function () {
        $('#supporting_design2_file').trigger('click');
    });

    $(document).on('change', '.your_design_file', function () {
        var files = this.files;
        if (files.length > 1) {
            $(this).closest('.form-group').find('.uploaded-file-name').text(files.length + ' files').removeClass('hide');

        } else {
            $(this).closest('.form-group').find('.uploaded-file-name').text(files[0]['name']).removeClass('hide');
        }
    });

    $('#supporting_design1_file').change(function () {
        var files = this.files;
        $(this).closest('.form-group').find('.uploaded-file-name').text(files[0]['name']).removeClass('hide');
    });

    $('#supporting_design2_file').change(function () {
        var files = this.files;
        $(this).closest('.form-group').find('.uploaded-file-name').text(files[0]['name']).removeClass('hide');
    });

    $('#editOrderFrm').submit(function () {
        var form = $(this);
        form.find(".form-col").removeClass('has-error');

        if (form_valid('#editOrderFrm')) {
            return true;

        } else {

            return false;
        }
    });

});

</script>
@stop
