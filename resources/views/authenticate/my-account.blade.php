@extends('layouts.main')
<script src="https://js.stripe.com/v3/"></script>

@section('content')

<!-- Content area -->
<div class="content my-account-page">
    <!-- Container -->
    <div class="container h-100">
        <div class="row">
            <div class="col-md-12">
                @include('partials.alert_messages')
            </div>
        </div>

        <div class="row no-gutters min-h100">
            @include('authenticate.sidebar')
            <div class="account-details col-md-8 col-lg-9">
                <!-- Account Content -->
                <div class="card my-account-content">
                    <div class="card-header alpha-indigo text-white header-elements-inline">
                        <h3 class="card-title">Account details</h3>
                    </div>
                    <div class="card-body">
                        <div class="personal-detail table-content">
                            <table>
                                <tr>
                                    <td>ID</td>
                                    <td>{{ $user->v_cust_id }}</td>
                                </tr>
                                <tr>
                                    <td>First name</td>
                                    <td>{{ $user->v_firstname }}</td>
                                </tr>
                                <tr>
                                    <td>Last name</td>
                                    <td>{{ $user->v_lastname }}</td>
                                </tr>
                                <tr>
                                    <td>Username</td>
                                    <td>{{ $user->username }}</td>
                                </tr>
                                <tr>
                                    <td>Email address</td>
                                    <td>{{ $user->v_email }}</td>
                                </tr>
                                <tr>
                                    <td>CC email</td>
                                    <td>{{ ($user->v_cc_email == '') ? '-' : $user->v_cc_email }}</td>
                                </tr>
                                <tr>
                                    <td>Mobile</td>
                                    <td>{{($user->v_phone == '') ? '-' :  $user->v_phone}}</td>
                                </tr>
                                <tr>
                                    <td>Company name</td>
                                    <td>{{($user->v_company_name == '') ? '-' :  $user->v_company_name}}</td>
                                </tr>
                                <tr>
                                    <td>Work/company number</td>
                                    <td>{{ ($user->v_comp_phone == '') ? '-' :  $user->v_comp_phone }}</td>
                                </tr>
                                <tr>
                                    <td>Address</td>
                                    <?php
                                    $data = explode("$$", $user->v_address_line_1);
                                    $v_address_line_1 = '-';
                                    $v_address_line_2 = '';
                                    $v_city = '';
                                    $v_state = '';
                                    $v_zipcode = '';
                                    if (count($data) > 1) {
                                        $v_address_line_1 = ($data[0] ? ' ' . $data[0] . ', ' : '');
                                        $v_address_line_2 = ($data[1] ? ' ' . $data[1] . ', ' : '');
                                        $v_city = ($data[2] ? $data[2] . ', ' : '');
                                        $v_state = ($data[3] ? $data[3] . ', ' : '');
                                        $v_zipcode = ($data[4] ? $data[4] . ', ' : '');
                                    }
                                    ?>
                                    <td>{{$v_address_line_1}}{{$v_address_line_2}}{{$v_city}}{{$v_zipcode}}{{$v_state}}</td>
                                </tr>
                                <tr>
                                    <td>Company email</td>
                                    <td>{{ ($user->v_comp_email == '') ? '-' : $user->v_comp_email }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- End Account Content -->
            </div>
        </div>
    </div>
    <!-- End Container -->
</div>
<!-- End Content area -->

<?php
/* if (env('PAYMENT_MODE') == 'sandbox') {
  $secretKey = getStripeKey(env('PAYMENT_MODE'),'public');
  } else {
  $secretKey = getStripeKey(env('PAYMENT_MODE'),'public');
  } */
$secretKey = getStripeKey('public');
$session = 'FALSE';
if (Session::has('order_place_success') || Session::has('order_place_error')):
    $session = 'TRUE';
endif;
?>
<script type='text/javascript'>
var session = '<?php $session ?>';
if (session == 'TRUE') {
    $('html, body').animate({
        scrollTop: $('.place-order-frm').first().offset().top - 200
    }, 1000);
}
$(document).ready(function () {
    $('.cancel_card_submit').click(function () {
        $('.add-card-btn').removeClass('border-0');
        $('.add-card-form').slideUp("slow").addClass('hide');
    });
    $('#add_card').click(function () {
        $('.add-card-btn').addClass('border-0');
        $('.add-card-form').slideToggle("slow").removeClass('hide');
        setTimeout(function () {
            initStripeFrm();
        }, 100);
    });
    $('#remove_card').click(function () {
        var url = $(this).attr('data-href');
        swal({
            title: '<span class="text-melco">Are you sure you want remove this card?</span>',
            text: 'You will not be able to recover card!',
            type: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove it!',
            confirmButtonClass: 'btn btn-melco',
            cancelButtonClass: 'btn btn-outline-danger'
        }).then(function (result) {
            if (result.value == true) {
                window.location.href = url;
            }
        });
    })

    function initStripeFrm() {
        var stripe = Stripe('{{ $secretKey }}');
        var elements = stripe.elements();
        var style = {
            base: {
                iconColor: '#666EE8',
                color: '#31325F',
                lineHeight: '30px',
                fontWeight: 400,
                fontFamily: 'Roboto',
                fontSize: '14px',
                '::placeholder': {
                    color: '#999',
                },
            },
        };
        var cardNumberElement = elements.create('cardNumber', {
            style: style
        });
        cardNumberElement.mount('#card-number-element');
        var cardExpiryElement = elements.create('cardExpiry', {
            style: style
        });
        cardExpiryElement.mount('#card-expiry-element');
        var cardCvcElement = elements.create('cardCvc', {
            style: style
        });
        cardCvcElement.mount('#card-cvc-element');
        function setOutcome(result) {
            var successElement = document.querySelector('.success');
            var errorElement = document.querySelector('.error');
            successElement.classList.remove('visible');
            errorElement.classList.remove('visible');
            if (result.token) {
                if (form_valid('#add_card_stripe_frm')) {
                    var form = $('#add_card_stripe_frm');
                    form.find('input[name="stripe_token"]').val(result.token.id);
                    form.find('input[name="exp_month"]').val(result.token.card.exp_month);
                    form.find('input[name="exp_year"]').val(result.token.card.exp_year);
                    form.find('input[name="last4"]').val(result.token.card.last4);
                    form.find('input[name="name"]').val(result.token.card.name);
                    var formData = new FormData($('#add_card_stripe_frm')[0]);
                    $.ajax({
                        url: SITE_URL + 'save-card',
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 600000,
                        success: function (data) {
                            window.location.href = window.location.href;
                            $('#card_submit_btn').removeAttr('disabled');
                        }
                    });
                }
            } else if (result.error) {
                $('#card_submit_btn').removeAttr('disabled');
                errorElement.textContent = result.error.message;
                errorElement.classList.add('visible');
            }
        }

        var cardBrandToPfClass = {
            'visa': 'fa-cc-visa',
            'mastercard': 'fa-cc-mastercard',
            'amex': 'fa-cc-amex',
            'discover': 'fa-cc-discover',
            'diners': 'fa-cc-diners-club',
            'jcb': 'fa-cc-jcb',
            'unknown': 'fa-credit-card',
        }

        function setBrandIcon(brand) {
            console.log(brand);
            var brandIconElement = document.getElementById('brand-icon');
            var pfClass = 'fa-credit-card';
            if (brand in cardBrandToPfClass) {
                pfClass = cardBrandToPfClass[brand];
            }
            for (var i = brandIconElement.classList.length - 1; i >= 0; i--) {
                brandIconElement.classList.remove(brandIconElement.classList[i]);
            }
            brandIconElement.classList.add('fa');
            brandIconElement.classList.add(pfClass);
        }

        cardNumberElement.on('change', function (event) {
            if (event.brand) {
                setBrandIcon(event.brand);
            }
        });
        $(document).on('click', '#card_submit_btn', function (e) {
            var card_name = $('#name_on_card').val();
//                var card_number = $(document).find('[name="cardnumber"]').val();
//                var card_cvv = $(document).find('[name="cvv"]').val();
//                console.log(card_number, card_cvv);
//                $('#add_card_stripe_frm').find('input[name="card_number"]').val(card_number);
//                $('#add_card_stripe_frm').find('input[name="card_cvc"]').val(card_cvv);
            $(this).attr("disabled", true).text('Saving...');
            e.preventDefault();
            stripe.createToken(cardNumberElement, {name: card_name}).then(setOutcome);
        });
    }

});
</script>

@stop
