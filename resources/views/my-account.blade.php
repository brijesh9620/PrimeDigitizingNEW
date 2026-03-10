@extends('layouts.main')
<script src="https://js.stripe.com/v3/"></script>

@section('content')
<!-- Page header -->
<div class="placeorder-title">My Account</div>

<!-- Content area -->
<div class="content my-account-bg">
    <div class="row">
        <div class="col-md-12">
            @if(Session::has('account_success_message'))
            <div class="alert alert-primary border-0 alert-dismissible">
                <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
                <span class="font-weight-semibold">{!! Session::get('account_success_message') !!}</span>
            </div>
            @endif
            @if(Session::has('account_error_message'))
            <div class="alert alert-danger border-0 alert-dismissible">
                <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
                <span class="font-weight-semibold">{!! Session::get('account_error_message') !!}</span>
            </div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header alpha-indigo text-white header-elements-inline">
                    <h3 class="card-title">Personal Details</h3>
                    <div class="header-elements ml-auto">
                        <button type="button" onclick="window.location.href = '<?php echo SITE_URL . 'edit-account' ?>'" class="edit-btn ml-auto"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="15.971" viewBox="0 0 14 15.971"> <path id="Path_294" data-name="Path 294" d="M5.655,13.2l7.888-8.111-1.1-1.131L4.556,12.071V13.2ZM6.3,14.8H3V11.408l8.894-9.145a.763.763,0,0,1,1.1,0l2.2,2.262a.816.816,0,0,1,0,1.131ZM3,16.4H17V18H3Z" transform="translate(-3 -2.029)" fill="#186cc3"/> </svg> Edit</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="personal-detail">
                        <ul>
                            <li>First Name <span class="d-block">{{ $user->v_firstname }}</span></li>
                            <li>Last Name <span class="d-block">{{ $user->v_lastname }}</span></li>

                            <li>Username <span class="d-block">{{ $user->username }}</span></li>
                            <li>Email Address <span class="d-block">{{ $user->v_email }}</span></li>
                            <li>Mobile <span class="d-block">{{ $user->v_phone}}</span></li>

                            <li>Company Name <span class="d-block">{{ $user->v_company_name }}</span></li>
                            <li>Work/Company Mobile <span class="d-block">{{ $user->v_comp_phone }}</span></li>

                            <li>Address <span class="d-block">{!! nl2br($user->v_address_line_1) !!}</span></li>
                            <li>Cc Email <span class="d-block">{{ $user->v_comp_email }}</span></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white header-elements-inline">
                    <h3 class="card-title">Save Cards</h3>
                </div>

                <div class="card-body card-detail">
                    <div class="contact-right">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="addcard-div">
                                    <button class="add-card-btn" id="add_card">
                                        <div class="add-img">  
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path id="Path_485" data-name="Path 485" d="M9.2,9.2V6h1.6V9.2H14v1.6H10.8V14H9.2V10.8H6V9.2ZM10,18a8,8,0,1,1,8-8A8,8,0,0,1,10,18Zm0-1.6A6.4,6.4,0,1,0,3.6,10,6.4,6.4,0,0,0,10,16.4Z" transform="translate(-2 -2)"/></svg>
                                        </div>
                                        <p>Another credit or debit card</p>
                                    </button>
                                    <div class="card-form add-card-form hide">
                                        <div class="payment-method">
                                            <form  method="POST" id="add_card_stripe_frm">
                                                <input type="hidden" name="paymentIntent_status" />
                                                <input type="hidden" name="paymentIntent" />
                                                <input type="hidden" name="stripe_token" />
                                                <!-- <input type="hidden" name="last4" /> -->
                                                <!-- <input type="hidden" name="brand" /> -->
<!--                                                <input type="hidden" name="exp_month" />
                                                <input type="hidden" name="exp_year" />
                                                <input type="hidden" name="last4" />
                                                <input type="hidden" name="card_number" />
                                                <input type="hidden" name="card_cvc" />-->
                                                <div class="form-inline name">
                                                    <label>Name on Card</label>
                                                    <input type="text" class="form-control" name="name_on_card" placeholder="Name on Card" id='name_on_card'>

                                                </div>
                                                <div class="form-inline number">
                                                    <label>Card Number</label>
                                                    <div id="card-number-element"></div>
                                                    <div class="form-control-feedback form-control-feedback-lg">
                                                        <span class="brand"><i class="fa fa-credit-card" id="brand-icon"></i></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-inline">
                                                            <label>Expire Date</label>
                                                            <div id="card-expiry-element"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-inline">
                                                            <label class="d-flex">CVV Code <span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path id="Path_298" data-name="Path 298" d="M10,18a8,8,0,1,1,8-8A8,8,0,0,1,10,18Zm0-1.6A6.4,6.4,0,1,0,3.6,10,6.4,6.4,0,0,0,10,16.4ZM9.2,6h1.6V7.6H9.2Zm0,3.2h1.6V14H9.2Z" transform="translate(-2 -2)" fill="#637483"/></svg></span></label>
                                                            <div id="card-cvc-element"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-inline">
                                                            <label>Zip Code</label>  
                                                            <input type="text" class="form-control" name="" id='postal-code' placeholder="Zip Code">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="outcome">
                                                    <span class="text-red-melco error"></span>
                                                    <span class="text-melco success hide">Success! Your Stripe token is <span class="token"></span></span>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="buttons">
                                            <button type="button" class="btn btn-outline-danger cancel_card_submit">Cancel</button>
                                            <button type="button" class="btn btn-primary ml-2" id="card_submit_btn">Save</button>
                                        </div>
                                    </div>
                                </div>
                                @if(count($user->saved_card) > 0)
                                @if(isset($PMCards)&& !empty($PMCards))
                                @foreach($PMCards as $key => $card)
                                <div class="card-number">
                                    <div class="logo-number">
                                        <div class="card-logo">
                                            <img src="../front/images/mastercard.png">
                                        </div>
                                        <p class="number">xxxx - xxxx - xxxx - {{$card['last4']}}</p>
                                    </div>
                                    <button  type="button" class="delete" id="remove-card" data-url="{{ SITE_URL . 'my-account/remove-card/' . $card['id'] }}" data-toggle="modal" data-target="#delete-message">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"> <path id="Path_487" data-name="Path 487" d="M14,5.2h4V6.8H16.4V17.2a.8.8,0,0,1-.8.8H4.4a.8.8,0,0,1-.8-.8V6.8H2V5.2H6V2.8A.8.8,0,0,1,6.8,2h6.4a.8.8,0,0,1,.8.8Zm.8,1.6H5.2v9.6h9.6ZM7.6,9.2H9.2V14H7.6Zm3.2,0h1.6V14H10.8ZM7.6,3.6V5.2h4.8V3.6Z" transform="translate(-2 -2)" fill="#637483"/></svg>
                                    </button>
                                </div>
                                @endforeach
                                @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="delete-message" class="modal">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="delete-message text-center">
                            <form class="remove-card" method="post">
                                <h4>You are about to delete this card!</h4>
                                <p>This action can’t be undone.<br>Are you sure?</p>
                                <div class="footer-section">
                                    <input type="hidden" id="remove-url" data-url=""/>
                                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary ml-2 delete-card">Delete</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<?php
/*if (env('PAYMENT_MODE') == 'sandbox') {
    $secretKey = getStripeKey(env('PAYMENT_MODE'),'public');
} else {
    $secretKey = getStripeKey(env('PAYMENT_MODE'),'public');
}*/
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
                        form.find('input[name="brand"]').val(result.token.card.brand);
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
                if (event.complete == true) {
                    console.log(event);
                }
            });
            $(document).on('click', '#card_submit_btn', function (e) {
                var card_name = $('#name_on_card').val();
                var postalCode = $('#postal-code').val();
                $(this).attr("disabled", true).text('Saving...');
                e.preventDefault();
                stripe.createToken(cardNumberElement, {name: card_name, address_zip: postalCode}).then(setOutcome);
            });
        }

    });
</script>

@stop
