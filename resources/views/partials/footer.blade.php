<!-- Quote Form -->
@if (!in_array($curr_action, ['stock-designs', 'addToCart']))
    @include('partials.get_quote_bottom')
@endif
<!-- End Quote Form -->

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12">
                <div class="row">
                    <div class="col-12 col-sm-12 footer-logo d-block d-lg-none"><img src="{{FRONT_ASSET_URL}}images/footer-logo.png" alt="" /></div>
                    <div class="col-12 col-sm-12 col-lg-5 column1">
                        <div class="footer-logo d-none d-lg-block"><img src="{{FRONT_ASSET_URL}}images/footer-logo.png" alt="" /></div>
                        <p>{{ $siteSettings->v_copyright_text }}</p>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 column2">
                        <div class="menu-list">
                            <h5>Company</h5>
                            <ul class="footer-menu">
                                <li><a href="{{ SITE_URL }}our-work">Our work</a></li>
                                <li><a href="{{ SITE_URL }}pricing">Price</a></li>
                                <!-- <li><a href="{{ SITE_URL }}faqs">FAQs</a></li> -->
                                <li><a href="{{ SITE_URL }}terms-and-conditions">Terms and conditions</a></li>
                                <li><a href="{{ SITE_URL }}privacy-policy">Privacy policy</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 column3">
                        <div class="menu-list contact-info">
                            <ul class="footer-menu">
                                @if($siteSettings->v_linkedin_link !== null)
                                <li><a href="{{ $siteSettings->v_linkedin_link }}" target="blank">Linkedin</a></li>
                                @endif
                                @if($siteSettings->v_twitter_link !== null)
                                <li><a href="{{ $siteSettings->v_twitter_link }}" target="blank">Twitter</a></li>
                                @endif
                                @if($siteSettings->v_instagram_link !== null)
                                <li><a href="{{ $siteSettings->v_instagram_link }}" target="blank"><img src="{{FRONT_ASSET_URL}}images/front/instagram.png" alt="instagram" title="Instagram" /></a></li>
                                @endif
                                @if($siteSettings->v_facebook_link !== null)
                                <li><a href="{{ $siteSettings->v_facebook_link }}" target="blank"><img src="{{FRONT_ASSET_URL}}images/front/facebook.png" alt="facebook" title="Facebook" /></a></li>
                                @endif
                                @if($siteSettings->v_youtube_link !== null)
                                <li><a href="{{ $siteSettings->v_youtube_link }}" target="blank">Youtube</a></li>
                                @endif
                            </ul>
                            <ul class="footer-menu contact-me">
                                <li><a class="address">
                                        <?php
                                        $address = explode(',', $siteSettings->v_address);
                                        echo $address[0] . ',<br/>' . $address[1] . ',' . $address[2];
                                        ?>
                                    </a></li>
                                <li><a href="tel:{{ $siteSettings->v_phone }}">{{ $siteSettings->v_phone }}</a></li>
                                <li><a href="mailto:{{$siteSettings->v_email}}" class='footer-mail'>{{ $siteSettings->v_email }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- End Footer -->
