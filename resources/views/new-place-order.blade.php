@extends('layouts.main')
@section('content')
<script>
    var priceSettings = '{!! json_encode($priceSettings) !!}';
    priceSettings = $.parseJSON(priceSettings);
</script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>
<!--<script src='https://www.google.com/recaptcha/api.js'></script>-->
<link href="{{ FRONT_ASSET_URL }}css/new-developer.css" rel="stylesheet" />

<!-- Place Order Page -->
<div id="place-order-page">
    <!-- Container -->
    <div class="container">
        <!-- Page header -->
        <div class="placeorder-title">Place Order Embroidery <label><span class="text-danger">*</span>are mandatory fields</label></div>
        <!-- End Page header -->

        <!-- Content Card One -->
        <div class="content placeorder-bg">
            <!-- Message -->
            <div class="row">
                <div class="col-md-12">
                    @if(Session::has('order_place_success'))
                    <div class="alert alert-primary border-0 alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
                        <span class="font-weight-semibold">{!! Session::get('order_place_success') !!}</span>
                    </div>
                    @endif
                    @if(Session::has('order_place_error'))
                    <div class="alert alert-danger border-0 alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
                        <span class="font-weight-semibold">{!! Session::get('order_place_error') !!}</span>
                    </div>
                    @endif
                </div>
            </div>
            <!-- End Message -->

            <!-- Content Form -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <form action="{{ SITE_URL }}place-order" method="post" id="placeOrderFrm" enctype="multipart/form-data">
                            <input name="request_for" type="hidden" value="{{ old('request_for', $request_for) }}">
                            <input name="request_type" type="hidden" value="Embroidery">
                            <!-- Drag & drop files -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group file-input-div">
                                        <label class="col-form-label">Your Design <span class="text-danger">*</span></label>
                                        <span class="form-text text-muted">Only 5MB file size or less. Also, upload of maximum 5 images.</span>

                                        <input type="file" class="file-input required" name="v_design[]" multiple="multiple" data-fouc>
                                    </div>
                                </div>
                            </div>
                            <!-- End Drag & drop files -->

                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Design Name <span class="text-danger">*</span></label>
                                        <div class="text-area">
                                            <input type="text" class="form-control py-0 required" placeholder="Name" name="v_design_name" value="{{ old('v_design_name') }}">
                                        </div>
                                        @if ($errors->has('v_design_name'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_design_name') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group po-number">
                                        <label class="col-form-label">PO number</label>
                                        <div class="text-area">
                                            <input type="text" class="form-control py-0 number" placeholder="Number" name="v_po_number" value="{{ old('v_po_number') }}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Dimensions <span class="text-danger">*</span> <span data-popup="popover-custom" title="" data-trigger="hover" data-content="<span class='text-white'><h5> Note </h5>Enter 1 dimension to let the design's aspect ratio determine the other. Or leave blank to let our digitizer decide. All orders over 125mm (5 inches) are considered back designs.</span>" data-html="true"><i class='icon-help'></i></span></label>
                                        <div class="text-area">
                                            <div class="row">
                                                <div class="col-sm-12 dimension-size">
                                                    <input type="text" class="form-control required number" placeholder="Size" name="d_dimensions_width" value="{{ old('d_dimensions_width') }}" groupid="dimension" >
                                                    @if ($errors->has('d_dimensions_width'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_width')}}</span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <select class="form-control select required" name="d_dimensions_type" data-placeholder="Width/Height" data-fouc>
                                                        <option></option>
                                                        <option value="Width" {{ old('d_dimensions_type') == 'Width' ? ' selected=""' : '' }}>Width</option>
                                                        <option value="Height" {{ old('d_dimensions_type') == 'Height' ? ' selected=""' : '' }}>Height</option>
                                                    </select>
                                                    @if ($errors->has('d_dimensions_type'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('d_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                                <div class="col-6 col-md-6 mt-0">
                                                    <select class="form-control select required has-error" name="e_dimensions_type" data-fouc data-placeholder="Measurement">
                                                        <option></option>
                                                        <!--<option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>Measurement</option>-->
                                                        <option value="Inches" {{ old('e_dimensions_type') == 'Inches' ? ' selected=""' : '' }}>inches</option>
                                                        <option value="cm" {{ old('e_dimensions_type') == 'cm' ? ' selected=""' : '' }}>cm</option>
                                                        <option value="mm" {{ old('e_dimensions_type') == 'mm' ? ' selected=""' : '' }}>mm</option>
                                                    </select>
                                                    @if ($errors->has('e_dimensions_type'))
                                                    <span class="help-block help-block-error" >{{ $errors->first('e_dimensions_type') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Design type <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple">
                                            <div class="item">
                                                <input type="radio" id="design_type1" name="design-type-group">
                                                <label for="design_type1">Simple</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="design_type2" name="design-type-group">
                                                <label for="design_type2">Complex</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Turnaround <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple">
                                            <div class="item">
                                                <input type="radio" id="turnaround1" name="turnaround-group">
                                                <label for="turnaround1">Rush</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="turnaround2" name="turnaround-group">
                                                <label for="turnaround2">Next day</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="turnaround3" name="turnaround-group">
                                                <label for="turnaround3">Two days</label>
                                            </div>
                                        </div>
                                    </div>  

                                    <div class="form-group">
                                        <label class="col-form-label">Stitch file type <span class="text-danger">*</span></label>
                                        <div class="text-area">
                                            <select class="form-control select-search required" data-fouc name="v_stitch" data-placeholder="File type">
                                                <optgroup label="Stitch">
                                                    <option value=""></option>
                                                    @foreach($order_option['stitch'] as $val => $label)
                                                    <option value="{{ $val }}" {{ old('v_stitch') == $val ? ' selected=""' : '' }}>{{ $label }}</option>
                                                    @endforeach
                                                </optgroup>
                                            </select>
                                        </div>
                                        @if ($errors->has('v_stitch'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_stitch') }}</span>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Include the background color? <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple">
                                            <div class="item">
                                                <input type="radio" id="background_color1" name="background-color-group">
                                                <label for="background_color1">Yes</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="background_color2" name="background-color-group">
                                                <label for="background_color2">No</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group no-of-colors">
                                        <label class="col-form-label ">Number of colors in design</label>
                                        <div class="text-area">
                                            <select class="form-control select"  data-fouc name="v_no_of_design_colors" data-placeholder="Color">
                                                <optgroup label="No. of colors in Design">
                                                    <option value=""></option>
                                                    @for($i=1;$i<=7;$i++)
                                                    <option value="{{$i}}"  {{ old('v_no_of_design_colors') == $i ? ' selected=""' : '' }}>{{$i}}</option>
                                                    @endfor
                                                    <option value="Multi"  {{ old('v_no_of_design_colors') == 'Multi' ? ' selected=""' : '' }}>Multi</option>
                                                    <option value="Let the Digitizer decide"  {{ old('v_no_of_design_colors') == 'Let the Digitizer decide' ? ' selected=""' : '' }}>Let the Digitizer decide</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                        @if ($errors->has('v_no_of_design_colors'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_no_of_design_colors') }}</span>
                                        @endif
                                    </div> 

                                    <div class="form-group">
                                        <label class="col-form-label">Thread</label>
                                        <div class="form-select-multiple">
                                            <div class="item">
                                                <input type="radio" id="thread_option1" name="thread-group">
                                                <label for="thread_option1">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="thread_option2" name="thread-group">
                                                <label for="thread_option2">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="thread_option3" name="thread-group">
                                                <label for="thread_option3">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="thread_option4" name="thread-group">
                                                <label for="thread_option4">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="thread_option5" name="thread-group">
                                                <label for="thread_option5">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="thread_option6" name="thread-group">
                                                <label for="thread_option6">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="thread_option7" name="thread-group">
                                                <label for="thread_option7">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="thread_option8" name="thread-group">
                                                <label for="thread_option8">Option</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Fabric</label>
                                        <div class="form-select-multiple">
                                            <div class="item">
                                                <input type="radio" id="fabric_option1" name="fabric-group">
                                                <label for="fabric_option1">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="fabric_option2" name="fabric-group">
                                                <label for="fabric_option2">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="fabric_option3" name="fabric-group">
                                                <label for="fabric_option3">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="fabric_option4" name="fabric-group">
                                                <label for="fabric_option4">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="fabric_option5" name="fabric-group">
                                                <label for="fabric_option5">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="fabric_option6" name="fabric-group">
                                                <label for="fabric_option6">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="fabric_option7" name="fabric-group">
                                                <label for="fabric_option7">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="fabric_option8" name="fabric-group">
                                                <label for="fabric_option8">Option</label>
                                            </div>
                                            <div class="text-area">
                                                <input type="text" class="form-control py-0 required" placeholder="Fabric name">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label">Applique <span class="text-danger">*</span></label>
                                        <div class="form-select-multiple">
                                            <div class="item">
                                                <input type="radio" id="applique_option1" name="applique-group">
                                                <label for="applique_option1">Yes</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="applique_option2" name="applique-group">
                                                <label for="applique_option2">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="applique_option3" name="applique-group">
                                                <label for="applique_option3">Option</label>
                                            </div>
                                            <div class="item">
                                                <input type="radio" id="applique_option4" name="applique-group">
                                                <label for="applique_option4">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>                       

                            <div class="row">
                                <div class="col-12 col-md-12">
                                    <div class="form-group important-note">
                                        <label class="col-form-label">Important Note</label>
                                        <div class="note-div">
                                            <div class="form-check-div">
                                                @foreach($order_option['importantNote'] as $val => $label)  
                                                <div class="form-check">
                                                    @if(old('v_important_note'))
                                                    <label class="form-check-label text-grey-400" for="place_order_important_note_{{ $val }}" >
                                                        <input type="checkbox" class="form-check-input-styled-primary"  value="{{ $val }}" name="v_important_note[]"  id="place_order_important_note_{{ $val }}" {{ in_array($val, old('v_important_note')) ? ' checked=""' : '' }}>
                                                               {{ $label  }}
                                                    </label>
                                                    @else
                                                    <label class="form-check-label text-grey-400" for="place_order_important_note_{{ $val }}">
                                                        <input type="checkbox" class="form-check-input-styled-primary" value="{{ $val }}" name="v_important_note[]"  id="place_order_important_note_{{ $val }}">
                                                        {{ $label  }}
                                                    </label>
                                                    @endif
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @if ($errors->has('v_important_note'))
                                        <span class="help-block help-block-error" >{{ $errors->first('v_important_note') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 col-md-12">
                                    <div class="form-group form-comment mb-0">
                                        <label class="col-form-label">Comment</label>
                                        <div class="price-div">
                                            <textarea rows="3" class="form-control" placeholder="Enter your comment here" name='t_comments'>{{ old('t_comments') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End Content Form -->
        </div>
        <!-- End Content Card One -->

        <!-- Content Card Two -->
        <div class="content placeorder-bg">
            <div class="row">
                <div class="col-md-12">
                    <div class="card review-place-order-card">
                        <form action="{{ SITE_URL }}place-order" method="post" id="placeOrderFrm" enctype="multipart/form-data">
                            <!-- Review and place -->
                            <div class="review-order">
                                <div class="review-place-order">
                                    <h5>Review and place your order</h5>
                                    <p>Embroidery name for logo</p>
                                    <p>Complex</p>
                                    <p>Height | 26cm</p>
                                    <p>Rush</p>

                                    <h6>Specifications of your order</h6>
                                    <table>
                                        <tr>
                                            <td>Stich file type</td>
                                            <td>Melco FM</td>
                                        </tr>
                                        <tr>
                                            <td>Include background color</td>
                                            <td>Yes</td>
                                        </tr>
                                        <tr>
                                            <td>Number of colors</td>
                                            <td>7</td>
                                        </tr>
                                        <tr>
                                            <td>Thread</td>
                                            <td>Madarna #40</td>
                                        </tr>
                                        <tr>
                                            <td>Fabric</td>
                                            <td>Nylon</td>
                                        </tr>
                                        <tr>
                                            <td>Applique</td>
                                            <td>Yes | Laser cut</td>
                                        </tr>
                                        <tr>
                                            <td>Important notes</td>
                                            <td>match size exactly like mention in order form <br/> brother pes issue: separate each section to different color <br/> hate running stitches</td>
                                        </tr>
                                        <tr>
                                            <td>Comments</td>
                                            <td>Comments will go there, there is no limit show the whole comment here.</td>
                                        </tr>
                                    </table> 
                                </div>
                            </div>
                            <!-- End Review and place -->

                            <!-- Promo Code -->
                            <div class="promo-price-offer">
                                <div class="promo-inner-offer">
                                    <div class="row">
                                        <div class="col-12 col-md-12 promo-code-div">
                                            <div class="form-group">
                                                <label class="col-form-label promo_code">Promo Code</label>
                                                <div class="promocode-inp">
                                                    <input name="promo_code" id="promo_code" type="text" placeholder="Code" class='form-control py-0'>
                                                    <span id="promocode_desc" class='text-melco'></span>
                                                </div>
                                                <div class="promocode-btn d-inline-block">
                                                    <button type="button" id="promocode_apply" class="btn btn-secondary">Apply</button>
                                                    <button type="button" id="promocode_remove" class="btn btn-primary hide">Remove</button>
                                                </div>
                                            </div>
                                            <div class="form-group promo-offer">
                                                <label class="col-form-label">
                                                    MDDC25 <br> 25% PROMOTIONAL OFFER ON ORDERS ABOVE $10
                                                </label>
                                            </div>
                                        </div> 
                                        <div class="col-12 col-md-12">
                                            <div class="form-group discount">
                                                <label class="col-form-label">Estimated Price</label>
                                                <span>$15.00</span>
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                            <!-- Promo Code -->

                            <!-- Buttton Action -->
                            <div class="row bottom-action">
                                <div class="col-md-12 text-center">
                                    <div class="form-check form-check-inline mb-3 hide">
                                        <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input-styled-primary sewout" name="is_sewout">Is Sewout?</u>
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline mb-3">
                                        <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input-styled-primary terms">I accept the<a href="{{SITE_URL.'terms-and-conditions'}}"class='ml-1'>Terms and Conditions</a>
                                        </label>
                                    </div>
                                    <br/>
                                    @if(old('page_name', $request_for) == 'Get A Quote')
                                    <input name="get_a_quote" class="btn btn-secondary get_a_quote legitRipple" type="submit" value="Get a Quote" >
                                    @else
                                    <input name="place_order" class="btn btn-primary place_order legitRipple mr-2" type="submit" value="Place Order">
                                    <input name="get_a_quote" class="btn btn-secondary get_a_quote legitRipple" type="submit" value="Get a Quote" >
                                    @endif
                                </div>
                            </div>
                            <!-- End Buttton Action -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Content Card Two -->
    </div>
    <!-- End Container -->
</div>
<!-- End Place Order Page -->


<script>
    @if (Session::has('order_place_success') || Session::has('order_place_error'))
            $('html, body').animate({
    scrollTop: $('.place-order-frm').first().offset().top - 200
    }, 1000);
            @endif

            $(document).ready(function () {
        if ($('.help-block-error').length > 0) {
            $('html, body').animate({
                scrollTop: $('.help-block-error').first().offset().top - 200
            }, 1000);
        }
        // Uniform
        $('.your_design_file').change(function () {
            $('#'.$(this).attr('id')).next('.filename').addClass('selected');
        });

        if (!$('.terms').checked) {
            $('.get_a_quote').attr('disabled', 'disabled');
            $('.place_order').attr('disabled', 'disabled');
        }
        $('.terms').on('change', function () {
            if ($(this).is(':checked')) {
                $('.get_a_quote').removeAttr('disabled');
                $('.place_order').removeAttr('disabled');
            } else {
                $('.get_a_quote').attr('disabled', 'disabled');
                $('.place_order').attr('disabled', 'disabled');
            }
        });
    }
    );


</script>
@stop
