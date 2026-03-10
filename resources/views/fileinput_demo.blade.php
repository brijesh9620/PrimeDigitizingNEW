<!DOCTYPE html>
<html>
<head>
	<link href="{{ FRONT_ASSET_URL }}css/new-developer.css" rel="stylesheet" />
	<title></title>


</head>
<body>


	
<form action="{{ SITE_URL }}place-order" method="post" id="placeOrderFrm" enctype="multipart/form-data">
	<label for="input-24">Planets and Satellites</label>
    <div class="file-loading">
        <input id="input-24" name="input24[]" type="file" multiple>
    </div>
	<input name="place_order" class="btn btn-primary place_order legitRipple mr-2" type="submit" value="Place Order">
</form>
<script src="{{FRONT_ASSET_URL}}js/jquery-1.9.1.min.js{{ JS_VERSION }}"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/purify.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/plugins/sortable.min.js"></script>
<script src="{{FRONT_ASSET_URL}}js/plugins/uploaders/fileinput/fileinput.min.js"></script>
<script>

$(document).ready(function() {
    var url1 = 'http://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/FullMoon2010.jpg/631px-FullMoon2010.jpg',
        url2 = 'http://upload.wikimedia.org/wikipedia/commons/thumb/6/6f/Earth_Eastern_Hemisphere.jpg/600px-Earth_Eastern_Hemisphere.jpg';
    $("#input-24").fileinput({
        uploadUrl: '{{ SITE_URL }}place-order',
        maxFilePreviewSize: 10240,
        deleteUrl: '{{ SITE_URL }}place-order',
        
    });
});
</script>
</script>
</body>
</html>