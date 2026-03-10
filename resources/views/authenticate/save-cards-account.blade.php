<?php

use Hashids\Hashids;

$hashids = new Hashids();
?>
@extends('layouts.main')
<script src="https://js.stripe.com/v3/"></script>

@section('content')
<style>
    #postal-code{
        color: #31325F !important;
        line-height: 30px ;
        font-weight: 400 ;
        font-family: 'Roboto' ;
        font-size: 14px !important;
    }
    #add_card_stripe_frm .invalid {
        border-color: #eb1c26!important;
    }
    #edit_card_stripe_frm .invalid {
        border-color: #eb1c26!important;
    }
</style>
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
                <div class="card">
                    <div class="card-header bg-primary text-white header-elements-inline">
                        <h3 class="card-title">Saved cards</h3>
                    </div>
                    <!-- Card detail -->
                    <div class="card-body card-detail">
                        <!-- Card number -->
                        <!-- Card item -->
                        @if(count($user->saved_card) > 0)
                        @if(isset($PMCards)&& !empty($PMCards))
                        @foreach($PMCards as $key => $card)
                        <div class="card-item">
                            <div class="card-number">
                                <div class="card-data d-flex flex-wrap">
                                    <p class="number">XXXX-XXXX-XXXX-{{$card['last4']}}</p>
                                    <p class="expire-date">Expires <span>{{$card['i_card_exp_month'] . '/'.$card['i_card_exp_year']}}</span></p>
                                </div>
                                <?php
                                $card_id = $hashids->decode($card['id']);
                                $id = (isset($card_id[0]) ? $card_id[0] : '');
                                ?>
                                @if($id==$monthly_payment_card_id )
                                <span class="text-grey"> Default </span>
                                @else
                                <span class="text-melco"><a href="javascript:void(0);" class="mark_as_default" data-href="{{ SITE_URL . 'my-account/mark-card-as-default/' . $card['id'] }}">Mark as default</a> </span>
                                @endif
                                <div class="card-action">
                                    <button  type="button" class="btn btn-light card-buttons delete edit-card" id="edit-card" data-url="{{ SITE_URL . 'my-account/edit-card/' . $card['payment_id'] }}">
                                        Edit
                                    </button>
                                    <button  type="button" class="btn btn-light card-buttons delete" id="remove-card" data-url="{{ SITE_URL . 'my-account/remove-card/' . $card['id'] }}" data-toggle="modal" data-target="#delete-message">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @endif
                        @endif
                        <!-- End Card item -->
                        <!-- End Card number -->

                        <!-- Add new card -->
                        <div class="addcard-div">
                            <!-- New card button -->
                            <button class="add-card-btn btn btn-secondary" id="add_card" type="button">Add new card</button>
                            <!-- End New card button -->
                            <!-- New card -->

                            <div class="card-form add-card-form hide">
                                <div class="row">
                                    <div class="col-md-12 col-lg-8">
                                        <h5>New card details</h5>
                                        <div class="payment-method">
                                            <form class="mb-0" method="POST" id="add_card_stripe_frm">
                                                <input type="hidden" name="paymentIntent_status" />
                                                <input type="hidden" name="paymentIntent" />
                                                <input type="hidden" name="stripe_token" />
                                                <!-- <input type="hidden" name="exp_month" />
                                                <input type="hidden" name="exp_year" />
                                                <input type="hidden" name="last4" />
                                                <input type="hidden" name="card_number" />
                                                <input type="hidden" name="card_cvc" />-->

                                                <div class="form-inline name">
                                                    <label>Name on card</label>
                                                    <input type="text" class="form-control" name="name_on_card" placeholder="Name" id='name_on_card'>
                                                </div>
                                                <div class="form-inline number card_num">
                                                    <label>Card number</label>
                                                    <div id="card-number-element"></div>
                                                    <div class="form-control-feedback form-control-feedback-lg">
                                                        <span class="brand"><i class="fa fa-credit-card" id="brand-icon"></i></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="form-inline">
                                                            <label>Expiry date</label>
                                                            <div id="card-expiry-element"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-inline">
                                                            <label class="d-flex">CVV code</label>
                                                            <div id="card-cvc-element"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-inline">
                                                            <label>Zip code</label>  
                                                            <div id="card-postal-code-element"></div>
                                                            <!-- <input type="text" class="form-control" name="postal_code" id='postal-code' placeholder="Zip Code"> -->
                                                        </div>       
                                                    </div>
                                                </div>
                                                <div class="outcome">
                                                    <span class="text-red-melco error"></span>
                                                    <span class="text-melco success hide">Success! Your Stripe token is <span class="token"></span></span>
                                                </div>
                                            </form>
                                            <div class="row card_error hide">
                                                <div class="col-12">
                                                    <span class="text-center text-danger">Card already exists.</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group d-flex justify-content-start mb-0 button-action">
                                            <button type="button" class="btn btn-primary mr-2" id="card_submit_btn">Save</button>
                                            <button type="button" class="btn btn-outline-danger cancel_card_submit">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End New card -->
                        </div>
                        <!-- End Add new card -->

                        <!-- Edit card -->
                        <div class="addcard-div">
                            <!-- New card button -->
                            <!-- End New card button -->
                            <!-- New card -->

                            <div class="card-form edit-card-form hide">
                                <div class="row">
                                    <div class="col-md-12 col-lg-8">
                                        <h5>Edit card details</h5>
                                        <div class="payment-method">
                                            <form class="mb-0" method="POST" id="edit_card_stripe_frm">
                                                <input type="hidden" name="paymentIntent_status" />
                                                <input type="hidden" name="paymentIntent" />
                                                <input type="hidden" name="stripe_token" />
                                                <!-- <input type="hidden" name="exp_month" />
                                                <input type="hidden" name="exp_year" />
                                                <input type="hidden" name="last4" />
                                                <input type="hidden" name="card_number" />
                                                <input type="hidden" name="card_cvc" />-->

                                                <div class="form-inline name">
                                                    <label>Name on card</label>
                                                    <input type="hidden" id="pm_id" name="pm_id" />
                                                    <input type="hidden" id="customer_id" name="customer_id" />
                                                    <input type="text" class="form-control" name="name_on_existing_card" placeholder="Name" id='name_on_existing_card' disabled="disabled">
                                                </div>
                                                <div class="form-inline number card_num">
                                                    <label>Card number</label>
                                                    <input type="text" class="form-control" id="existing-card-number-element" name='card_last4' disabled="disabled">
                                                    <div ></div>
                                                    <div class="form-control-feedback form-control-feedback-lg">
                                                        <span class="brand"><i class="fa fa-credit-card" id="brand-icon"></i></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="form-inline">
                                                            <label>Expiry date</label>
                                                            <!-- <div id="existing-card-expiry-element"></div> -->
                                                            <input type="text" class="form-control" name="existing_card_expiry"  id="existing-card-expiry-element" data-mask="99/99" placeholder="MM/YY">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-inline">
                                                            <label class="d-flex">CVV code</label>
                                                            <input type="text" class="form-control" name="existing_card_cvv" id="existing-card-cvv-element" value="***" disabled="disabled">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-inline">
                                                            <label>Zip code</label>  
                                                            <input type="text" class="form-control" name="existing_card_postal_code" id='existing-card-postal-code-element' disabled="disabled">
                                                            <!-- <input type="text" class="form-control" name="postal_code" id='postal-code' placeholder="Zip Code"> -->
                                                        </div>       
                                                    </div>
                                                </div>
                                                <div class="outcome">
                                                    <span class="text-red-melco edit_error"></span>
                                                    <span class="text-melco success hide">Success! Your Stripe token is <span class="token"></span></span>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="form-group d-flex justify-content-start mb-0 button-action">
                                            <button type="button" class="btn btn-primary mr-2" id="edit_card_submit_btn">Save</button>
                                            <button type="button" class="btn btn-outline-danger cancel_edit_card_submit">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End New card -->
                        </div>
                        <!-- End Edit card -->
                    </div>
                    <!-- End Card detail -->
                </div>

                <!-- Card remove model -->
                <div id="delete-message" class="modal">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="card-header header-elements-inline">
                                <h6 class="card-title" id="reopen_order_id">Remove this card</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="delete-message text-center">
                                <form class="remove-card mb-0" method="post">
                                    <h4>You are about to delete this card!</h4>
                                    <p>This action can’t be undone.<br>Are you sure?</p>
                                    <div class="footer-section">
                                        <input type="hidden" id="remove-url" data-url=""/>
                                        <button type="submit" class="btn btn-primary mr-2 delete-card">Delete</button>
                                        <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Card remove model -->
            </div>
        </div>
    </div>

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
        $('#add_card_stripe_frm')[0].reset();

    });

    $('.cancel_edit_card_submit').click(function () {
        $('.add-card-btn').removeClass('border-0');
        $('.edit-card-form').slideUp("slow").addClass('hide');
        $('#edit_card_stripe_frm')[0].reset();

    });
    $('#add_card').click(function () {
        $(".error").addClass('hide');
        $('#add_card_stripe_frm')[0].reset();
        $('.add-card-btn').addClass('border-0');
        $('.edit-card-form').addClass('hide');
        $('.add-card-form').slideToggle("slow").removeClass('hide');
        $(".card_error").addClass('hide');
        setTimeout(function () {
            initStripeFrm();
        }, 100);
    });

    $(document).on('click', '.mark_as_default', function (e) {
        var url = $(this).attr('data-href');
        $.ajax({
            url: url,
            type: "GET",
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            success: function (data) {
                if ($.trim(data) == "TRUE") {
                    location.reload();
                } else if ($.trim(data) == "FALSE") {
                    return false;
                }
            }
        });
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
    });

    var card = '';
    var cardCvcExistingElement = '';
    var cardExistingExpiryElement = '';
    var stripe1 = Stripe('{{ $secretKey }}');
    $('.edit-card').click(function () {
        $('.add-card-form').addClass('hide');
        var url = $(this).data('url');
        var response = fetch(url).then(function (response) {
            return response.json();
        }).then(function (responseJson) {
            if (responseJson.error) {
                $.jGrowl(responseJson.message, {
                    header: 'Error!',
                    theme: 'bg-danger'
                });
            } else {
                card = responseJson.card;
                if (responseJson.card != undefined) {
                    $(document).find('#pm_id').val(card.id);
                    $(document).find('#customer_id').val(responseJson.customer);
                    $(document).find('#name_on_existing_card').val(card.name);
                    $(document).find('#existing-card-number-element').val('xxxx-xxxx-xxxx-' + card.last4);
                    //$(document).find('#existing-card-expiry-element').inputmask('99/99').val(card.exp_month + '/' + card.exp_year);
                    /*$(document).find('#existing-card-expiry-element').val(card.exp_month + '/' + card.exp_year);*/
                    $(document).find('#existing-card-postal-code-element').val(card.postal_code);

                    setTimeout(function () {
                        $(".error").addClass('hide');

                        $('.edit-card-form').slideToggle("slow").removeClass('hide');
                        $(".card_error").addClass('hide');
                    }, 200);
                }
            }
        });
    });

    $(document).on('click', '#edit_card_submit_btn', function (e) {
        $(".edit_error").addClass('hide');
        var card_name = $('#name_on_existing_card').val();
        var formData = new FormData($('#edit_card_stripe_frm')[0]);
        $.ajax({
            url: SITE_URL + 'my-account/edit-card',
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            success: function (data) {
                //console.log(data);
                if ($.trim(data) == "TRUE") {
                    $(".card_error").addClass('hide');
                    window.location.href = SITE_URL + 'save-cards-account';
                } else {
                    $(".error").addClass('hide');
                    $(".edit_error").removeClass('hide');
                    $(".edit_error").text(data);
                }
                $('#edit_card_submit_btn').removeAttr('disabled');
                $('#edit_card_submit_btn').text('Save');
            }
        });
    });

    $(document).on('change keypress', '#name_on_card', function (e) {
        $(document).find('#name_on_card').removeAttr('style');
    });

    $(document).on('change keypress', '#postal-code', function (e) {
        $(document).find('#postal-code').removeAttr('style');
    });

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
            invalid: {
                ':focus': {
                    color: '#eb1c26',
                },
            },
        };

        var elementClasses = {
            invalid: 'invalid',
        };
        var cardNumberElement = elements.create('cardNumber', {
            style: style,
            classes: elementClasses,
        });
        cardNumberElement.mount('#card-number-element');
        var cardExpiryElement = elements.create('cardExpiry', {
            style: style,
            classes: elementClasses,
        });
        cardExpiryElement.mount('#card-expiry-element');
        var cardCvcElement = elements.create('cardCvc', {
            style: style,
            classes: elementClasses,
        });
        cardCvcElement.mount('#card-cvc-element');

        var cardPostalCodeElement = elements.create('postalCode', {
            style: style,
            classes: elementClasses,
        });
        cardPostalCodeElement.mount('#card-postal-code-element');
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
                            if ($.trim(data) == "TRUE") {
                                $(".card_error").addClass('hide');
                                window.location.href = SITE_URL + 'save-cards-account';
                            } else if ($.trim(data) == "FALSE") {
                                $(".error").addClass('hide');
                                $(".card_error").removeClass('hide');
                                /*setTimeout(function () {
                                 $(".card_error").addClass('hide');
                                 }, 4000);*/
                            }
                            $('#card_submit_btn').removeAttr('disabled');
                            $('#card_submit_btn').text('Save');
                        }
                    });
                }
            } else if (result.error) {
                $(".error").removeClass('hide');
                $('#card_submit_btn').removeAttr('disabled').text('Save');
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
            var flag = 0;
            var card_name = $('#name_on_card').val();
            var zipcode = $('#postal-code').val();
            var successElement = document.querySelector('.success');
            var errorElement = document.querySelector('.error');
            successElement.classList.remove('visible');
            errorElement.classList.remove('visible');
            if (!card_name.match(/^[ A-Za-z0-9]+$/)) {
                $(document).find('#name_on_card').attr('style', 'border-bottom:solid 1px #eb1c26!important');
                flag = 1;
            }
            if (flag == 0) {
                $('#name_on_card').removeAttr('style');
                $(this).attr("disabled", true).text('Saving...');
                e.preventDefault();
                stripe.createToken(cardNumberElement, {name: card_name}).then(setOutcome);
            } else {
                $(".error").removeClass('hide');
                $('#card_submit_btn').removeAttr('disabled').text('Save');
                errorElement.textContent = 'Please fill in the fields';
                errorElement.classList.add('visible');
                stripe.createToken(cardNumberElement, {name: card_name})
                        .then(function (result) {
                            if (result.error) {
                                return false;
                            }
                        });
            }
            // var card_number = $(document).find('[name="cardnumber"]').val();
            // var card_cvv = $(document).find('[name="cvv"]').val();
            // console.log(card_number, card_cvv);
            // $('#add_card_stripe_frm').find('input[name="card_number"]').val(card_number);
            // $('#add_card_stripe_frm').find('input[name="card_cvc"]').val(card_cvv);

        });
    }
});
</script>

@stop
