
@extends('layouts.default')
@section('css')
<link href="{{ SITE_URL }}front/css/sample-page.css" rel="stylesheet" />
@stop
@section('js')
<script src='https://www.google.com/recaptcha/api.js'></script>
@stop
@section('content')
<link href="{{SITE_URL}}front/css/about0.css" rel="stylesheet" />
{{--  
<div class="inner-banner wow zoomIn" style="height: auto; background-image: url({{ BANNERS_PATH.$cmsPages['v_banner_image'] }});">
--}}

<!-- About Us page -->
<section class="about-bg about-page inner-page">
   <div class="inner-content">
   <!-- Page Title Header -->
   <div class="page-title-header">
      <div class="container">
         <h1>ABOUT US</h1>
         <p>Prime digitizing’s mission is to help everyone by creating files which can be effortlessly printed or embroidered.</p>
      </div>
   </div>
   <!-- End Page Title Header -->

   <!-- Section one -->
   <div class="content-1-section about-section-spacing">
      <div class="container">
         <div class="row content-1 image-text">
            <div class="col-12 col-lg-6">
               <div class="block-text">
                  <p>To meet such strict quality standards, we have a special team of Quality Control that makes our services never fall below the bar.</p>
                  <p>Extreme quality check and control environments is maintained to ensure that the work is delivered on time with perfection. </p>
               </div>
               <div class="block-quote">
                  <span class="top">“</span>
                  <span>WE BRING YOU <span class="blue-color">QUALITY</span> AND <span class="blue-color">PERFECTION</span> FOR YOUR BUSINESS</span>
               </div>
            </div>
            <div class="col-12 col-lg-6">
               <div class="block-img">
                  <img src="{{FRONT_ASSET_URL}}images/front/about-1.png" alt="image" />
               </div>
            </div>
         </div>
      </div>
   </div>
  <!-- Section one -->

   <!-- Section Two -->
   <div class="content-2-section about-section-spacing">
      <div class="container">
         <div class="row content-2 flex-row-reverse">
            <div class="col-12 col-lg-6">
               <div class="block-text">
                  <p>We do not believe in illegitimacy and thus, we send free quotes if requested. If you like the work, we then begin with the actual project.</p>
                  <p>We complete the designs on the same day if requested, along with sew out option.</p>
               </div>
               <div class="block-quote">
                  <span class="top">“</span>
                  <span><span class="blue-color">SEEMLESS</span> STITCHING INTO REALITY AND SUCCESSFULLY RECREATING ART!</span>
               </div>
            </div>
            <div class="col-12 col-lg-6">
               <div class="block-img">
                  <img src="{{FRONT_ASSET_URL}}images/front/image-2.png" alt="image" />	
               </div>
            </div>
         </div>
      </div>
   </div>
    <!-- Section Two -->
    
    <!-- Section Three -->
   <div class="content-3-section about-section-spacing">
      <div class="container">
         <div class="row content-1 image-text">
            <div class="col-12 col-lg-6">
               <div class="block-text">
                  <p>We work with formats like EMB, DST, PES, Melco OFM and many others. Our proficiency with vector art software like Illustrator and Corel Draw ensures superior images that can run on any machine.</p>
                  <p>We are always ready to provide expectional support for all your design needs and questions.</p>
               </div>
            </div>
            <div class="col-12 col-lg-6">
               <div class="block-img">
                  <img src="{{FRONT_ASSET_URL}}images/front/image-3.png" alt="image" />
               </div>
            </div>
            <div class="col-12 col-lg-12">
               <div class="block-quote">
                  <span class="top">“</span>
                  <span>WE <span class="blue-color">SIMPLIFY</span> THE COMPLEX PROCESS OF <span class="blue-color">YOUR DESIGN</span> AND MAKE IT USEFUL FOR YOUR BRAND IMAGE.</span>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- End Section Three -->
</section>
<!-- About Us page -->

@stop

