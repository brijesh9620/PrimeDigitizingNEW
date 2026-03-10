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


<?php
$vectorImgs = '
<div class="row" id="art_sample_list">
';

if (count($vectors) > 0) {
    foreach ($vectors as $index => $val) {
        $val['v_vector_img'] = str_replace('vector_image_files/', '', $val['v_vector_img']);
        if (Storage::disk('s3')->exists(VECTOR_IMAGE_FILES_PATH . '/' . $val['v_vector_img'])):
            $vectorImgs .= '<div class="col-12 col-sm-6 col-md-4 col-lg-3 ' . $val['id'] . '"><a class="gallery-img" data-fancybox="image" href="' . S3_URL . VECTOR_IMAGE_FILES_PATH . '/' . $val['v_vector_img'] . '" > <img src="' . S3_URL . VECTOR_IMAGE_FILES_PATH . '/' . $val['v_vector_img'] . '" alt=""/></a></div>';
        endif;
    }
}

$vectorImgs .= '
<div class="gallery-block emptyplaceholder"></div>
</div>';

?>

<section class="work-bg">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center">VECTOR ART</h1>
            </div>
        </div>

        {!! str_replace('[VECTOR_IMAGES]', $vectorImgs, $cms_content) !!}

    
<!--        <div class="row">
            <div class="col-12 text-center">
                <a href="#">Load more</a>
            </div>
        </div>        -->

        <!-- <div class="text-center margin-top-40">
            <a  href="{{ SITE_URL }}vector-art-place-order" class="margin-right-5 custom-btn">Order Now</a>
        </div> -->
    </div>
</section>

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
