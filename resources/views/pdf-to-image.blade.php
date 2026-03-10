@extends('layouts.main')
@section('content')
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>
<!-- Content area -->
<div class="content pt-0">
    <div class="row">
        <div class="col-md-12">
            <form action="{{ SITE_URL }}pdf-to-image" method="post" id="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="col-form-label">Your Design <span class="text-danger">*</span></label>
                            <input type="file" class="file-input required" name="v_design[]" multiple="multiple" data-fouc>
                            <span class="form-text text-muted">Upload Maximum of 5 Images</span>
                        </div>
                    </div>
                </div>
                <input name="place_order" class="btn btn-primary place_order legitRipple mr-2" type="submit" value="Order Now"> 
            </form>
        </div>
    </div>
</div>
@stop