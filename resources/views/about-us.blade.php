@extends('layouts.default')
@section('css')
<link href="{{ SITE_URL }}front/css/sample-page.css" rel="stylesheet" />
@stop

@section('js')
<script src='https://www.google.com/recaptcha/api.js'></script>
@stop
@section('content')
<link href="{{SITE_URL}}front/css/about0.css" rel="stylesheet" />

{{--  <div class="inner-banner wow zoomIn" style="height: auto; background-image: url({{ BANNERS_PATH.$cmsPages['v_banner_image'] }});">  --}}
@if($cmsPages['e_status'] == '1')
{!! str_replace('[FRONT_ASSET_URL]', FRONT_ASSET_URL, $cmsPages['t_content']) !!}
@endif
@stop
