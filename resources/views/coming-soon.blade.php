@extends('layouts.default')
@section('css')
<link href="{{ SITE_URL }}front/css/sample-page.css" rel="stylesheet" />
@stop

@section('js')
<script src='https://www.google.com/recaptcha/api.js'></script>
@stop
@section('content')
<link href="{{SITE_URL}}front/css/about0.css" rel="stylesheet" />

<!-- Coming soon page -->
<section class="coming-soon-page inner-page">
    <div class="inner-content">
        <div class="container">
            <div class="coming-soon-inner">
                <h1>Coming very soon.</h1>
                @if(!auth()->guard('web')->check())
                <a href="{{ SITE_URL }}">Go back to home page</a>
                @else
                <a href="{{ SITE_URL }}dashboard">Go back to Dashboard</a>
                @endif
            </div>
        </div>
    </div>
</section>
<!-- Coming soon page -->

@stop
