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
{{--  <div class="inner-banner wow zoomIn" style="background-image: url(front/images/sample-banner.jpg );">  --}}
<div class="inner-banner wow zoomIn" style="height: auto;">
    <div class="container">
        <h1>DIGITIZER EMBROIDERY ART SAMPLES</h1>
    </div>
</div> <!-- .inner-banner -->


<div class="inner-content-section sample-page">
    <div class="container">
        <div class="content-box wow slideInUp" data-wow-duration="1500ms">
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
            quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
            consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
            cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
            proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

            @if(Session::has('sample_download_error'))
                <div class="Metronic-alerts alert alert-danger">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                    <i class="fa-lg fa fa-close"></i>
                    <span class="message">{!!Session::get('sample_download_error')!!}</span>
                </div>
            @endif

            @if(Session::has('sample_download_success'))
                <div class="Metronic-alerts alert alert-success">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
                    <i class="fa-lg fa fa-check "></i>
                    <span class="message">{!!Session::get('sample_download_success')!!}</span>
                </div>
            @endif
            <div class="tab-section" id="art_sample_list">
                <div class="tab-block">
                    <a href="JavaScript:void(0);" class="tab-item tablink {{ $activeRecordType == 'Free' || $activeRecordType == '' ? 'activetab' : ''}}" onclick="horizontaltab( event,'free-sample' )">Free Sample</a>

                    <a href="JavaScript:void(0);" class="tab-item tablink {{ $activeRecordType == 'Paid' ? 'activetab' : ''}}" onclick="horizontaltab( event,'paid-sample' )">Paid Sample</a>
                </div>
                <div class="tab-content-block" >
                    <div id="free-sample" class="tab-container" style="display: {{ $activeRecordType == 'Free' || $activeRecordType == '' ? 'block' : 'none'}}">
                        <div class="sample-number"><span>{{ count($freeSamples) }} </span>&nbsp;Samples</div>
                        <div class="gallery-section">

                            <div class="gallery-blocks-section">
                                @if(count($freeSamples) > 0)
                                    @foreach($freeSamples as $index => $val)
                                        <div class="gallery-block {{ $val['id'] }}  {{ $val['id'] == $active_id ? 'active' : '' }}">
                                            <a class="gallery-img" data-fancybox="image" href="{{ SITE_URL.'view-image/'.$val['v_sample_img'] }}" >
                                                <img src="{{ SITE_URL.'view-image/'.$val->v_sample_img }}" alt="" />
                                                <span class="clicktoenlarge"></span>
                                            </a>

                                            <a redirect-url="{{ SITE_URL }}download-sample-art/{{ $val['id'] }}" class="download-btn free-sample-link" href="javascipt: void(0);" >
                                                <img src="{{ SITE_URL }}front/images/download-icon.png" alt="" />Download Free Sample
                                            </a>
                                        </div>
                                    @endforeach
                                @endif


                                <div class="gallery-block emptyplaceholder"></div>

                            </div>
                        </div> <!-- .gallery-section -->
                    </div>

                    <div id="paid-sample" class="tab-container" style="display: {{ $activeRecordType == 'Paid' ? 'block' : 'none'}}">
                        <div class="sample-number"><span>{{ count($paidSamples) }} </span>&nbsp;Samples</div>
                        <div class="gallery-section">

                            <div class="gallery-blocks-section">
                                @if(count($paidSamples) > 0)
                                    @foreach($paidSamples as $index => $val)
                                        <div class="gallery-block {{ $val['id'] }}  {{ $val['id'] == $active_id ? 'active' : '' }}">
                                            <a class="gallery-img" data-fancybox="image" href="{{ SITE_URL.'view-image/'.$val['v_sample_img'] }}">
                                                <img src="{{ SITE_URL.'view-image/'.$val['v_sample_img'] }}" alt="" />
                                                <span class="clicktoenlarge"></span>
                                            </a>
                                            <a href="{{ SITE_URL }}download-sample-art/{{ $val['id'] }}" class="buy-btn"> ${{ $val->d_price }} Order Now</a>
                                        </div>
                                    @endforeach
                                @endif


                                <div class="gallery-block emptyplaceholder"></div>

                            </div>
                        </div> <!-- .gallery-section -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="free_sample_recaptcha" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Captcha</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body" style="margin: 10px auto;;">
            <div class="row-form recaptcha-row">
                <input id="download_url_after_captch" type="hidden">
                <div class="g-recaptcha" data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}" data-callback="imNotARobot"></div>
                @if ($errors->has('g-recaptcha-response'))
                    <span class="help-block help-block-error">Please ensure that you are a human! </span>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        if($('.Metronic-alerts').length > 0) {
            $('html, body').animate({
                scrollTop: $('.Metronic-alerts').first().offset().top - 200
            }, 1000);
        }

        $('.free-sample-link').click(function() {
            $('#download_url_after_captch').val($(this).attr('redirect-url'));
            grecaptcha.reset();
            $('#free_sample_recaptcha').modal('show');
        });

    });
    var imNotARobot = function() {
        window.location.href = $('#download_url_after_captch').val();
    };
</script>
@stop
