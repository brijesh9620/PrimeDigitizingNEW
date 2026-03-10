<div class="col-md-4 col-lg-3">
    <!-- Mobile Dropdown menu -->
    <h3 class="mobile-dropdown-link d-md-none">My account
        <svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5.99999 4.97656L10.125 0.851562L11.3033 2.0299L5.99999 7.33323L0.696655 2.0299L1.87499 0.851562L5.99999 4.97656Z" fill="black"/>
        </svg>
    </h3>
    <!-- End Mobile Dropdown menu -->
    <!-- Account Links -->
    <div class="mobile-dropdown-menu card my-account-links">
        <ul>
            <li class="account-overview"><button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'my-account' ?>'" class="btn {{ request()->is('my-account') ? 'active' : '' }}">Account overview</button></li>
            <li class="edit-profile"><button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'edit-account' ?>'" class="btn {{ request()->is('edit-account') ? 'active' : '' }}">Edit profile</button></li>
            <li class="change-password"><button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'change-password' ?>'" class="btn {{ request()->is('change-password') ? 'active' : '' }}">Change password</button></li>
            <li class="save-cards"><button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'save-cards-account' ?>'" class="btn {{ request()->is('save-cards-account') ? 'active' : '' }}">Saved cards</button></li>
            <li class="order-reports"><button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'order-reports-account' ?>'" class="btn {{ request()->is('order-reports-account') ? 'active' : '' }}">Invoice reports</button></li>
            @if(auth()->guard('web')->user()->e_allow_monthly_payment == '1')
                <li class="payment-details"><button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'payment-details' ?>'" class="btn {{ request()->is('payment-details') ? 'active' : '' }}">Payment details</button></li>
            @endif
            <li class="notification-settings"><button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'notification-settings-account' ?>'" class="btn {{ request()->is('notification-settings-account') ? 'active' : '' }}">Notification settings</button></li>
        </ul>
    </div>
    <!-- End Account Links -->
</div>

<script type='text/javascript'>
    $('.mobile-dropdown-link').on("click", function () {
        if ($(window).width() < 767) {
            $('.mobile-dropdown-menu').slideToggle();
        }
        $('.mobile-dropdown-link').toggleClass('active');
        $('.mobile-dropdown-menu').toggleClass('active');
    });
</script>