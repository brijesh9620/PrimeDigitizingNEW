<section class="featured-bg">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Featured Work</h3>
            </div>
        </div>
    </div>


    <div class="gallery-blocks-section owl-carousel">
        @foreach($artSamplesCommon as $index => $value)
        @if (isset($value['v_vector_img']) && $value['v_vector_img'] != '')
            <?php $value['v_vector_img'] = str_replace('vector_image_files/', '', $value['v_vector_img']) ?>
            @if (Storage::disk('s3')->exists(VECTOR_IMAGE_FILES_PATH . '/' . $value['v_vector_img']))
            <div class="gallery-block item">
                <a class="gallery-img" href="{{ \App\Http\Controllers\AuthenticateController::getURI($value['v_vector_img'], 'vector') }}" data-fancybox="image" >
                    <img src="{{ \App\Http\Controllers\AuthenticateController::getURI($value['v_vector_img'], 'vector') }}" data-src="{{ \App\Http\Controllers\AuthenticateController::getURI($value['v_vector_img'], 'vector') }}" alt="" />
                </a>
            </div>
            @endif
        @endif
        @endforeach
    </div>


    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <a href="{{ SITE_URL }}art-samples" class="see-link">See all work</a>
            </div>
        </div>
    </div>
</section>


