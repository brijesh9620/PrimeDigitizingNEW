@extends('layouts.default')

@section('css')
<link href="{{ SITE_URL }}front/css/sample-page.css" rel="stylesheet" />
<link href="{{ SITE_URL }}front/css/bootstrap.min.css" rel="stylesheet" />
@stop

@section('js')
<script src='{{ SITE_URL }}front/js/bootstrap.min.js'></script>
<script src='https://www.google.com/recaptcha/api.js'></script>
@stop

@section('content')
{{-- <div class="inner-banner wow zoomIn" style="height: auto; background-image: url(front/images/sample-banner.jpg );"> --}}
<div class="inner-banner wow zoomIn" style="height: auto;">
    <div class="container">
        <h1 style="margin: 0;">Embroidery Digitizing</h1>
    </div>
</div> <!-- .inner-banner -->

<?php
$embroideryImgs = '<div class="tab-section padding-top-20" id="art_sample_list"> <div id="free-sample" class="tab-container"> <div class="gallery-section img-content"> <div class="gallery-blocks-section">';

if (count($embroiderys) > 0) {
    foreach ($embroiderys as $index => $val) {
        $val['v_vector_img'] = str_replace('vector_image_files/', '', $val['v_vector_img']);
        if (Storage::disk('s3')->exists(VECTOR_IMAGE_FILES_PATH . '/' . $val['v_vector_img'])):
            $embroideryImgs .= '<div class="gallery-block ' . $val['id'] . '" style="border-bottom: 0px"><a class="gallery-img" data-fancybox="image" href="' . S3_URL . VECTOR_IMAGE_FILES_PATH . '/' . $val['v_vector_img'] . '" > <img src="' . S3_URL . VECTOR_IMAGE_FILES_PATH . '/' . $val['v_vector_img'] . '" alt="" style="object-fit: contain;" /> <span class="clicktoenlarge"></span> </a> </div>';
        endif;
    }
}

$embroideryImgs .= '<div class="gallery-block emptyplaceholder"></div></div></div></div></div>';
$content = str_replace(array('[SITE_URL]', '[EMBROIDERY_IMAGES]'), array(SITE_URL, $embroideryImgs), $cms_content);
?>

<div class="inner-content-section sample-page about-page">
    <div class="container">
        {!! $content !!}
    </div>

    <div class="text-center margin-top-40">
        <a  href="{{ SITE_URL }}place-order" class="margin-right-5 custom-btn">Order Now</a>
    </div>
</div>

<script>
$(document).ready(function () {
    if ($('.Metronic-alerts').length > 0) {
        $('html, body').animate({
            scrollTop: $('.Metronic-alerts').first().offset().top - 200
        }, 1000);
    }

});

</script>
@stop
