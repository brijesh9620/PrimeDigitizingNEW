@extends('layouts.default')

@section('css')
<link href="{{ SITE_URL }}front/css/sample-page.css" rel="stylesheet" />
@stop

@section('js')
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
            $vectorImgs .= '<div class="work-filter col-6 col-sm-6 col-md-4 col-lg-3 data-'.$val['e_image_type'].' ' . $val['id'] . '"><a class="gallery-img" data-fancybox="image" href="'. \App\Http\Controllers\AuthenticateController::getURI($val['v_vector_img'], 'vector') . '" > <img src="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_vector_img'], 'vector') . '" alt=""/></a></div>';
        endif;
    }
}

$vectorImgs .= '<div class="gallery-block emptyplaceholder"></div>
</div>';
?>

<section class="work-bg inner-page ourwork-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="page-title">Our work</h1>
            </div>
            <div class="col-12">
                <div class="work-inner">
                    <div class="work-nav work-filters clearfix">
                        <ul class="d-flex flex-wrap float-left" id="work-list">
                            <li class="nav-item work-filter-btn active" data-filter="all">All</li>
                            <li class="nav-item work-filter-btn" data-filter="embroidery">Embroidery digitizing</li>
                            <li class="nav-item work-filter-btn" data-filter="vector">Vector art</li>
                            <li class="nav-item work-filter-btn" data-filter="hall_of_fame">Hall of fame</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="picDisplay">
            {!! $vectorImgs !!}
        </div>
        @if (count($vectors) > 0)
            <div class="row">
                <div class="col-12 text-center">
                    <a href="javascript:void(0)" id="loadMore" class="load-more-btn btn btn-secondary">Load more</a>
                </div>
            </div> 
        @endif       
    </div>
</section>

<script>
$(document).ready(function () {
    if ($('.Metronic-alerts').length > 0) {
        $('html, body').animate({
            scrollTop: $('.Metronic-alerts').first().offset().top - 200
        }, 1000);
    }
    $("#loadMore").click(function () {
        var value = $(document).find('.work-filter-btn.active').attr('data-filter');
        var index = $('.gallery-img').length;
        $('#loadMore').attr('disabled');
        $('#loadMore').text('Loading...');
        $.ajax({
            url: SITE_URL + 'load-more-images',
            type: "get",
            data: {lastcount: index, value: value},
            success: function (data) {
                $('#loadMore').removeAttr('disabled');
                $('#loadMore').text('Load more');
                if (data.status == 'FALSE') {
                    $('<p style="width: 280px;">' + data.message + '</p>').appendTo('body').modal();
                } else if (data.status == 'TRUE') {
                    $('.picDisplay').append(data.next);
                    if(data.vectors_count <= (index + data.offset)) {
                        $('#loadMore').addClass('hide');
                    }
                } else if (data.status == 'NO') {
                    $('#loadMore').addClass('hide');
                }

            }
        });
    });

    $(".work-filter-btn").click(function () {
        var value = $(this).attr('data-filter');
        if($('.gallery-img').length > 0) 
        {
            var index = 0;
        } else {
            var index = $('.gallery-img').length;
        }
        if ($(".work-filter-btn").removeClass("active")) {
            $(this).removeClass("active");
        }
        $(this).addClass("active");
        $.ajax({
            url: SITE_URL + 'load-more-images',
            type: "get",
            data: {value: value, lastcount: index},
            success: function (data) {
                $('#loadMore').removeAttr('disabled');
                $('#loadMore').text('Load more');
                if (data.status == 'FALSE') {
                    $('<p style="width: 280px;">' + data.message + '</p>').appendTo('body').modal();
                } else if (data.status == 'TRUE') {
                    $('.picDisplay').html(data.next);
                } else if (data.status == 'NO') {
                    $('#loadMore').addClass('hide');
                }
            }
        });
    });
});
</script>
@stop
