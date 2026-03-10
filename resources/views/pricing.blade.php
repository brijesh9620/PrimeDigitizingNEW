@extends('layouts.default')
@section('css')
<link href="{{SITE_URL}}front/css/sample-page.css" rel="stylesheet" />
@stop
@section('content')


<div class="pricing-page">
    <div class="sticky-boxs">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    {{-- <h4 class="titleOnClick"></h4> --}}
                    <h4 class="titleOnClick">Pricing category <span class="header-breadcrumbs"> > </span> <span class="main_category">{{($category != '' && $category == 'vector') ? 'Vector art':'Embroidery'}}</span> <span class="header-breadcrumbs"> {{($category != '' && $category == 'vector') ? '':'>'}} </span> <span class="sub_category">{{($category != '' && $category == 'vector') ? '': (($category == '')?'All':$category)}}</span></h4>
                    <div class="titleOnDrop">
                        <div class="tab-block">
                            <a href="JavaScript:void(0);" class="tab-item tablink embroidery {{($category=='' || $category!='vector')?'activetab':''}}" onload="horizontaltab(event, 'embroidery-pricing')">Embroidery</a>

                            <a href="JavaScript:void(0);" class="tab-item tablink vectorart {{($category!='' && $category=='vector')?'activetab':''}}" onload="horizontaltab(event, 'artwork-pricing')">Vector art</a>
                        </div>
                        <ul class="list">
                            <li class='all'><a href="{{SITE_URL.'pricing'}}" class="{{($category == '')?'active':''}}">All</a></li>
                            <li class="non-vector"><a href="{{SITE_URL.'pricing/cap'}}" class="{{($category!='' && $category=='cap')?'active':''}}">Cap</a></li>
                            <li class="non-vector"><a href="{{SITE_URL.'pricing/chest'}}" class="{{($category!='' && $category=='chest')?'active':''}}">Left chest</a></li>
                            <li class="non-vector"><a href="{{SITE_URL.'pricing/jacket'}}" class="{{($category!='' && $category=='jacket')?'active':''}}">Jacket back</a></li>
                            <li class="non-vector"><a href="{{SITE_URL.'pricing/combos'}}" class="{{($category!='' && $category=='+')?'active':''}}">Combos</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tab-section" id="art_sample_list">
                    <div class="tab-content-block">
                        <div id="embroidery-pricing" class="tab-container">
                            <div class="gallery-section">
                                <?php
                                $embroideryCount = 0;
                                ?>
                                @foreach($pricing as $val)
                                @if($val['e_price_type'] == 'Embroidery Pricing')
                                <?php
                                $imageUrl = SITE_URL . 'front/images/theme-logo.png';
                                if (Storage::disk('s3')->exists(PRICE_IMG_PATH . '/' . $val['v_image']) && $val['v_image'] != null && $val['v_image'] != '') {
                                    //$imageUrl = S3_URL . PRICE_IMG_PATH . '/' . $val['v_image'];
                                    $imageUrl = \App\Http\Controllers\AuthenticateController::getURI($val['v_image'], 'price');
                                }
                                $price = json_decode($val['v_price'], true);
                                $customer_level_id = BEGINNER_LEVEL_ID;
                                if (auth()->guard('web')->check()) {
                                    $customer_level_id = getCustomerLevelId(auth()->guard('web')->user()->id);
                                }
                                $price = $price[$customer_level_id];
                                ?>
                                <?php $str = ''; ?>

                                <div class="pricing-block">
                                    <h5>
                                        {{ $application['embroidery'][$val['i_application_id']] }}
                                        <span>{{ $val['e_design_type'] }}</span>
                                    </h5>
                                    <div class="content">
                                        <a class="pricing-img" href="javascript:void(0);">
                                            <img src="{{ $imageUrl }}" alt="" />
                                        </a>
                                        <div class="pricing-ctnt">
                                            <ul>
                                                @foreach($price as $key1 => $val1)
                                                <li>{{ $turnaround[$key1] }} <span> ${{ $val1 }}</span></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>

                                </div>

                                <?php
                                $embroideryCount++;
                                ?>
                                @endif
                                @endforeach

                                @if($embroideryCount == 0)
                                <div class="col-12"><p class="no-records-found alert alert-danger">No record found.</p></div>
                                @else
                                <div class="gallery-block emptyplaceholder"></div>
                                <div class="gallery-block emptyplaceholder"></div>
                                <div class="gallery-block emptyplaceholder"></div>
                                @endif
                            </div>
                        </div>

                        <div id="artwork-pricing" class="tab-container" style="display: none;">
                            <div class="gallery-section">

                                {{-- <div class="gallery-blocks-section"> --}}
                                <?php
                                $artworkCount = 0;
                                if ($category != ''):
                                    $pricing = $Vpricing;
                                endif;
                                ?>

                                @foreach($pricing as $val)
                                @if($val['e_price_type'] == 'Vector Art Pricing')
                                <?php
                                $imageUrl = SITE_URL . 'front/images/theme-logo.png1';
                                if (Storage::disk('s3')->exists(PRICE_IMG_PATH . '/' . $val['v_image']) && $val['v_image'] != null && $val['v_image'] != '') {
                                    // $imageUrl = S3_URL . PRICE_IMG_PATH . '/' . $val['v_image'];
                                    $imageUrl = \App\Http\Controllers\AuthenticateController::getURI($val['v_image'], 'price');
                                }
                                $price = json_decode($val['v_price'], true);
                                $price = $price[BEGINNER_LEVEL_ID];
                                ?>

                                <div class="pricing-block">
                                    <h5>
                                        {{ $application['vectorArt'][$val['i_application_id']] }}
                                        <span>{{ $val['e_design_type'] }}</span>
                                    </h5>
                                    <div class="content">
                                        <a class="pricing-img" href="javascript:void(0);">
                                            <img src="{{ $imageUrl }}" alt="" class="{{ $imageUrl == SITE_URL.'front/images/theme-logo.png' ? 'default-img' : '' }}  "/>
                                        </a>
                                        <div class="pricing-ctnt">
                                            <ul>
                                                @foreach($price as $key1 => $val1)
                                                <li>{{ $turnaround[$key1] }} <span>${{ $val1 }}</span> </li>
                                                @endforeach
                                            </ul>
                                        </div>                                            
                                    </div>
                                </div>
                                <?php $artworkCount++; ?>
                                @endif
                                @endforeach
                                @if($artworkCount == 0)
                                <div class="col-12"><p class="no-records-found alert alert-danger">No record found.</p></div>
                                @else
                                <div class="gallery-block emptyplaceholder"></div>
                                <div class="gallery-block emptyplaceholder"></div>
                                <div class="gallery-block emptyplaceholder"></div>
                                @endif
                                {{-- </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@if(($category!='' && $category=='vector'))
<script>
    $(document).find('.all>a').addClass('active');
    $(document).find('.non-vector').addClass('hide');
    horizontaltab('load', 'artwork-pricing');
</script>
@endif

@stop