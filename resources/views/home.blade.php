@extends('layouts.default')

@section('content')

<div class="front-banner">
    <div class="container">
        <div class="row flex-row-reverse">            
            <div class="col-12 col-md-7">
                <div class="hero-section">
                    @foreach($banners as $banner)
                    <div class="banner-item">
                        <div class="banner-image">
                            <!-- <img src="{{ S3_URL.BANNERS_PATH.'/'.$banner->v_image }}" alt="{{ $banner->v_title }}" /> -->
                            <img src="{{\App\Http\Controllers\AuthenticateController::getURI($banner->v_image,'banner') }}" alt="{{ $banner->v_title }}" />
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-12 col-md-5 d-flex flex-wrap align-content-center">
                <div class="front-boxs">
                    <h1>Quality digitized <span>on time!</span></h1>
                    <p>Keeping precision on our mind, we make your design look effortless.</p>
                    <a href="{{ SITE_URL }}place-order" class="btn btn-primary">Place digitizing order</a>
                    <a href="{{ SITE_URL }}vector-art-place-order" class="btn btn-primary">Place vector art order</a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="helping-bg">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-10 mx-auto text-center">
                <div class="row">
                    <div class="col-12">
                        <h2>Helping you to get the best results</h2>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="helping-boxs">
                            <img src="{{FRONT_ASSET_URL}}images/turnaround.png">
                            <!--<div class="img"></div>-->
                            <h5>Select from multiple turnaround</h5>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="helping-boxs">
                            <img src="{{FRONT_ASSET_URL}}images/message.png">
                            <h5>Dedicated customer support</h5>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="helping-boxs">
                            <img src="{{FRONT_ASSET_URL}}images/free_edit.png">
                            <h5>Free editing</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="embrvec-bg">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="embrvec-box">
                    <div class="img">
                        <img src="{{FRONT_ASSET_URL}}images/embroidery-img.png">
                    </div>
                    <h5>Embroidery</h5>
                    <p>Converting an artwork into computerized stitch commands and that format can be transferred upon any material. Our team takes extra effort to make the design look perfect.</p>
                    <ul class="client-logos">
                        <li><img src="{{FRONT_ASSET_URL}}images/logo-1.png"></li>
                        <li><img src="{{FRONT_ASSET_URL}}images/logo-2.png"></li>
                        <li><img src="{{FRONT_ASSET_URL}}images/logo-3.png"></li>
                        <li><img src="{{FRONT_ASSET_URL}}images/logo-4.png"></li>
                        <li><img src="{{FRONT_ASSET_URL}}images/logo-5.png"></li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="embrvec-box">
                    <div class="img">
                        <img src="{{FRONT_ASSET_URL}}images/vector-img.png">
                    </div>
                    <h5>Vector Art</h5>
                    <p>Simplifying the complex process of the vector art design and make it useful for your brand image. Our team ensures minimum vector nodes and no overlapping cut lines in the vector file and deliver the best.</p> 
                    <ul class="client-logos">
                        <li><img src="{{FRONT_ASSET_URL}}images/logo-6.png"></li>
                        <li><img src="{{FRONT_ASSET_URL}}images/logo-7.png"></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="placeorder-bg">   
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-10 mx-auto text-center">
                <div class="ease-box">
                    <h2>Place order with ease</h2>
                    <div class="background-img"></div>
                </div>
            </div>
        </div>
    </div>
</section>  

@include('partials.embroidery_art_gallery')

<section class="customer-bg">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-10 mx-auto text-center">
                <div class="row">
                    <div class="col-12">
                        <h2>Our customer’s words</h2>
                    </div>
                    <div class="col-4">
                        <div class="customer-img">
                            <img src="{{FRONT_ASSET_URL}}images/Mask-1.png">
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="customer-img">
                            <img src="{{FRONT_ASSET_URL}}images/Mask-2.png">
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="customer-img">
                            <img src="{{FRONT_ASSET_URL}}images/Mask-3.png">
                        </div>
                    </div>
                    <div class="col-12 col-lg-7 mx-auto text-left">
                        <div class="customer-review">
                            <div class="content">
                            <span class="top">“</span>
                                <p>I purchased Kobe Bryant embroidery design it 
                                    stitched out lovely So I needed Michael and went 
                                    to another company. It was horrible so I 
                                    contacted Prime and this is what I got back.<span>IT 
                                    LOOKS JUST LIKE THE IMAGE I SENT!!!!!!! 
                                    THANK YOU GUYS SOO MUCH YOU HAVE A 
                                    CUSTOMER FOR LIFE!</span>
                                </p>
                                <i>- Salees Williams </i>
                            <span class="bottom">“</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@stop
