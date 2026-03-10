
@extends('layouts.default')
@section('css')
<link href="{{FRONT_ASSET_URL}}css/contact.css" rel="stylesheet" />
@stop

@section('content')

{{--  <div class="inner-banner wow zoomIn" style="background-image: url({{FRONT_ASSET_URL}}images/contact-banner.jpg);">
<div class="container">
    <h1>{{$title}}</h1>
</div>
</div> --}}
<!-- .inner-banner -->

<section class="contact-bg inner-page contact-page contact-reply-page">
   <div class="inner-content">
      <div class="container">
         <div class="row contact-us-reply">
            <div class="col-12 col-sm-9 offset-sm-2 col-lg-6 offset-lg-3">
               <h1 class="page-title">Thank you!</h1>
               <p>We got your message, and you can hope to get our reply within 24hrs.</p>
               @if(!auth()->guard('web')->check())
               <a class="btn-link" href="{{ SITE_URL }}">Go back to homepage</a>
               @else
               <a class="btn-link" href="{{ SITE_URL }}dashboard">Go back to overview page</a>
               @endif
               
            </div>
         </div>
      </div>
   </div>
</section>

<script>

</script>
@stop
