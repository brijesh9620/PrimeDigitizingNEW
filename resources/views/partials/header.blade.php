<!-- Header Section -->
<header class="front-header">
    <div class="container">
        <div class="header-inner">
            <a href="{{ SITE_URL }}" class="theme-logo mr-auto"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>
            <ul class="mobile-nav d-md-none d-lg-none">
                <li class="nav-item dropdown place-order">
                    <a href="#" class="dropdown-toggle nav-link" id="dropdownquote" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Place order
                        <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/></svg>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="dropdownquote">
                        <ul class="clearfix d-flex flex-column">
                            <li><a class="btn dropdown-item first" href="{{ SITE_URL.'place-order' }}">Embroidery digitizing</a></li>
                            <li><a class="btn dropdown-item" href="{{ SITE_URL.'vector-art-place-order' }}">Vector art</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item orderBtn">
                    <?php
                    $desginCount = 0;
                    if (auth()->guard('web')->check()) {
                        $desginCount = getCartCount(auth()->guard('web')->user()->id);
                    } elseif (Session::has('user_cart_data')) {
                        $session_data = Session::get('user_cart_data');
                        $desginCount = count($session_data);
                    }
                    ?>
                    <a href="{{SITE_URL.'add-to-cart'}}" class="nav-link pr-0">
                        <div class="cart-inner {{($desginCount>0)?'active':''}}">
                            <svg class="align-middle d-inline-block" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3.33317 13.3332V3.33317H1.6665V1.6665H4.1665C4.38752 1.6665 4.59948 1.7543 4.75576 1.91058C4.91204 2.06686 4.99984 2.27882 4.99984 2.49984V12.4998H15.3648L17.0315 5.83317H6.6665V4.1665H18.0998C18.2265 4.16651 18.3515 4.19539 18.4653 4.25095C18.5792 4.30651 18.6789 4.3873 18.7568 4.48716C18.8347 4.58702 18.8889 4.70334 18.9151 4.82726C18.9413 4.95119 18.939 5.07946 18.9082 5.20234L16.8248 13.5357C16.7797 13.7159 16.6756 13.8758 16.5292 13.9901C16.3827 14.1044 16.2023 14.1665 16.0165 14.1665H4.1665C3.94549 14.1665 3.73353 14.0787 3.57725 13.9224C3.42097 13.7661 3.33317 13.5542 3.33317 13.3332ZM4.99984 19.1665C4.55781 19.1665 4.13389 18.9909 3.82133 18.6783C3.50877 18.3658 3.33317 17.9419 3.33317 17.4998C3.33317 17.0578 3.50877 16.6339 3.82133 16.3213C4.13389 16.0088 4.55781 15.8332 4.99984 15.8332C5.44186 15.8332 5.86579 16.0088 6.17835 16.3213C6.49091 16.6339 6.6665 17.0578 6.6665 17.4998C6.6665 17.9419 6.49091 18.3658 6.17835 18.6783C5.86579 18.9909 5.44186 19.1665 4.99984 19.1665ZM14.9998 19.1665C14.5578 19.1665 14.1339 18.9909 13.8213 18.6783C13.5088 18.3658 13.3332 17.9419 13.3332 17.4998C13.3332 17.0578 13.5088 16.6339 13.8213 16.3213C14.1339 16.0088 14.5578 15.8332 14.9998 15.8332C15.4419 15.8332 15.8658 16.0088 16.1783 16.3213C16.4909 16.6339 16.6665 17.0578 16.6665 17.4998C16.6665 17.9419 16.4909 18.3658 16.1783 18.6783C15.8658 18.9909 15.4419 19.1665 14.9998 19.1665Z" fill="black"/>
                            </svg><span class="align-middle counter-num">{{$desginCount}}</span>
                        </div>
                    </a>
                </li>
            </ul>
            <button class="toggle-menu menu-toggle-line p-0 d-md-none d-lg-none" type="button" data-toggle="collapse" data-target="#navbar-mobile"><span></span><span></span><span></span></button>

            <?php
            $data = getCurrentControllerAction();
            $param = last(explode('/', url()->current()));
            $explode_data = explode("||", $data);
            $curr_controller = $explode_data[0];
            $curr_action = $explode_data[1];
            ?>

            <!-- Main Navbar -->
            <div class="main-navigation">
                <?php if ($curr_controller == 'ArtVectors' || $curr_controller == 'ArtEmbroidery' || $curr_controller == 'Contact' || ($curr_controller == 'Home') || $curr_controller == 'Authenticate'): ?>
                    <ul class="nav-left">
                        {{-- <li class="nav-item"><a href="/" class="nav-link">Home</a></li> --}}
                        {{-- <li class="nav-item active"><a href="/" class="nav-link">Home</a></li> --}}
                        @if(auth()->guard('web')->check())
                        <li class="nav-item overview"><a href="{{SITE_URL.'dashboard'}}" class="nav-link <?= $curr_controller == "Authenticate" && $curr_action == "dashboard" ? 'selected' : null ?>">Dashboard</a></li>
                        <li class="nav-item orders"><a href="{{ SITE_URL }}orders" class="nav-link <?= $curr_controller == "Order" && ($curr_action == "myOrders" || $curr_action == "orderDetails" || $curr_action == "editOrder") ? 'selected' : null ?>">My Order</a></li>
                        @endif
                        @if(!auth()->guard('web')->check())
                        <li class="nav-item"><a href="{{SITE_URL}}pricing" class="nav-link">Pricing</a></li>
                        @endif
                        <li class="nav-item"><a href="{{SITE_URL}}stock-designs" class="nav-link">Stock Designs</a></li>
                        <li class="nav-item dropdown company"> 
                            <a href="#" class="dropdown-toggle nav-link" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Company
                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/></svg>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <ul class="clearfix d-flex flex-column">
                                    <li><a class="dropdown-item" href="{{SITE_URL}}about-us">About Us</a></li>
                                    <li><a class="dropdown-item" href="{{SITE_URL}}our-work">Our Work</a></li>
                                    @if(auth()->guard('web')->check())
                                    <li><a class="dropdown-item" href="{{SITE_URL}}pricing">Pricing</a></li>
                                    @endif
                                    <li><a class="dropdown-item" href="{{SITE_URL}}contact-us">Contact Us</a></li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item dropdown place-order">
                            <a href="#" class="dropdown-toggle nav-link" id="dropdownquote" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Place order
                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/></svg>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownquote">
                                <ul class="clearfix d-flex flex-column">
                                    <li><a class="btn dropdown-item first" href="{{ SITE_URL.'place-order' }}">Embroidery digitizing</a></li>
                                    <li><a class="btn dropdown-item" href="{{ SITE_URL.'vector-art-place-order' }}">Vector art</a></li>
                                </ul>
                            </div>
                        </li>
                        @if(!auth()->guard('web')->check())
                        <li class="nav-item login-link">
                            <a href="{{ SITE_URL }}login" class="nav-link">Sign In</a>
                        </li> 
                        @else
                        <li class="nav-item notification-box">
                            <a href="#" class="nav-link" id="notificationlink">
                                <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.6666 13.1666H17.3333V14.8333H0.666626V13.1666H2.33329V7.33329C2.33329 5.56518 3.03567 3.86949 4.28591 2.61925C5.53616 1.36901 7.23185 0.666626 8.99996 0.666626C10.7681 0.666626 12.4638 1.36901 13.714 2.61925C14.9642 3.86949 15.6666 5.56518 15.6666 7.33329V13.1666ZM14 13.1666V7.33329C14 6.00721 13.4732 4.73544 12.5355 3.79776C11.5978 2.86008 10.326 2.33329 8.99996 2.33329C7.67388 2.33329 6.40211 2.86008 5.46443 3.79776C4.52674 4.73544 3.99996 6.00721 3.99996 7.33329V13.1666H14ZM6.49996 16.5H11.5V18.1666H6.49996V16.5Z" fill="#1986E5"/>
                                </svg>
                                <span class="noti-alert" style="display:none"></span>
                            </a>
                        </li>
                        <li class="nav-item dropdown account">
                            <a href="#" class="dropdown-toggle nav-link" id="dropdownMenuAccount" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ auth()->guard('web')->user()->v_firstname .' '.auth()->guard('web')->user()->v_lastname }}
                                <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.99999 5.50005L0.464157 1.96422L1.64332 0.785889L3.99999 3.14339L6.35666 0.785889L7.53582 1.96422L3.99999 5.50005Z" fill="#3E3F3F"/>
                                </svg>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuAccount">
                                <ul class="clearfix d-flex flex-column">
                                    <li><a class="dropdown-item" href="{{ SITE_URL }}my-account">My Account</a></li>
                                    <li><a class="dropdown-item" href="{{ SITE_URL }}logout">Logout</a></li>
                                </ul>
                            </div>
                        </li>
                        @endif

                        <li class="nav-item orderBtn">
                            <?php
                            $desginCount = 0;
                            if (auth()->guard('web')->check()) {
                                $desginCount = getCartCount(auth()->guard('web')->user()->id);
                            } elseif (Session::has('user_cart_data')) {
                                $session_data = Session::get('user_cart_data');
                                $desginCount = count($session_data);
                            }
                            ?>
                            <a href="{{SITE_URL.'add-to-cart'}}" class="nav-link pr-0">
                                <div class="cart-inner {{($desginCount>0)?'active':''}}">
                                    <svg class="align-middle" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3.33317 13.3332V3.33317H1.6665V1.6665H4.1665C4.38752 1.6665 4.59948 1.7543 4.75576 1.91058C4.91204 2.06686 4.99984 2.27882 4.99984 2.49984V12.4998H15.3648L17.0315 5.83317H6.6665V4.1665H18.0998C18.2265 4.16651 18.3515 4.19539 18.4653 4.25095C18.5792 4.30651 18.6789 4.3873 18.7568 4.48716C18.8347 4.58702 18.8889 4.70334 18.9151 4.82726C18.9413 4.95119 18.939 5.07946 18.9082 5.20234L16.8248 13.5357C16.7797 13.7159 16.6756 13.8758 16.5292 13.9901C16.3827 14.1044 16.2023 14.1665 16.0165 14.1665H4.1665C3.94549 14.1665 3.73353 14.0787 3.57725 13.9224C3.42097 13.7661 3.33317 13.5542 3.33317 13.3332ZM4.99984 19.1665C4.55781 19.1665 4.13389 18.9909 3.82133 18.6783C3.50877 18.3658 3.33317 17.9419 3.33317 17.4998C3.33317 17.0578 3.50877 16.6339 3.82133 16.3213C4.13389 16.0088 4.55781 15.8332 4.99984 15.8332C5.44186 15.8332 5.86579 16.0088 6.17835 16.3213C6.49091 16.6339 6.6665 17.0578 6.6665 17.4998C6.6665 17.9419 6.49091 18.3658 6.17835 18.6783C5.86579 18.9909 5.44186 19.1665 4.99984 19.1665ZM14.9998 19.1665C14.5578 19.1665 14.1339 18.9909 13.8213 18.6783C13.5088 18.3658 13.3332 17.9419 13.3332 17.4998C13.3332 17.0578 13.5088 16.6339 13.8213 16.3213C14.1339 16.0088 14.5578 15.8332 14.9998 15.8332C15.4419 15.8332 15.8658 16.0088 16.1783 16.3213C16.4909 16.6339 16.6665 17.0578 16.6665 17.4998C16.6665 17.9419 16.4909 18.3658 16.1783 18.6783C15.8658 18.9909 15.4419 19.1665 14.9998 19.1665Z" fill="black"/>
                                    </svg><span class="align-middle counter-num">{{$desginCount}}</span>
                                </div>
                            </a>
                        </li>
                    </ul>

                <?php else: ?>
                    <!-- Login page Menu  -->
                    <ul class="signup-link">
                        @if($curr_controller == 'Authenticate' && in_array($curr_action, ['index', 'forgotPassword']))
                        <li>Don’t have an account? <a href="{{ SITE_URL }}signup">Sign up</a></li>
                        @elseif($curr_controller == 'Authenticate' && $curr_action=='signup')
                        <li>Already have an account? <a href="{{ SITE_URL }}login">Sign in</a></li>
                        @endif
                    </ul> 
                <?php endif; ?>
            </div>
            <!-- End Main Navbar -->

            <div id="notificationPopup" class="notification-content">
                <div class="card notification-box">
                    <div class="card-header mark-header d-flex align-items-center">
                        <h5 class="card-title mr-auto">Notification</h5>
                        <a href="{{SITE_URL}}notifications" class="mark-all btn btn-light" id="mark-all">Mark all as read</a>
                    </div>
                    <ul class="media-list notification-boxs">
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- End Header Section -->