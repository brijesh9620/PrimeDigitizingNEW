@extends('layouts.default')
@section('content')
<link href="{{SITE_URL}}front/css/developer.css" rel="stylesheet" />
<link href="{{SITE_URL}}front/css/new-developer.css" rel="stylesheet" />


<!--<div class="inner-banner wow zoomIn" style="height: auto;">
    <div class="container">
        <h1 style="margin: 0;">{{ $cmsPages->v_title }}</h1>
    </div>
</div>  .inner-banner -->


<!--<div class="inner-content-section about-page">
    <div class="welcome-section wow slideInUp" data-wow-duration="2500ms">
        <div class="container">
            <div class="content-box">
                <div class="welcome-content" style="padding: 0 20px;">-->
{!! str_replace('[SITE_URL]', SITE_URL, str_replace('[site_url]', SITE_URL, $cmsPages->t_content)) !!}
<!--                </div>
            </div>
        </div>
    </div>-->

<!--

-->

<script>
    $(document).ready(function () {
        $(".term-list ul li a").click(function (event) {
            event.preventDefault();
            $("html, body").animate({scrollTop: $($(this).attr("href")).offset().top - 70}, 500);
        });
        $(".q-links a").click(function (event) {
            event.preventDefault();
            $("html, body").animate({scrollTop: $($(this).attr("href")).offset().top - 70}, 500);
        });
    });
</script>

<!--</div>  .content-section -->
@stop
