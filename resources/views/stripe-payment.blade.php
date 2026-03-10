@extends('layouts.default')
@section('css')
    <link href="{{ SITE_URL }}front/css/sample-page.css" rel="stylesheet" />
    <style>
            
    .StripeElement {
      box-sizing: border-box;
    
      height: 40px;
    
      padding: 10px 12px;
    
      border: 1px solid transparent;
      border-radius: 4px;
      background-color: white;
    
      box-shadow: 0 1px 3px 0 #e6ebf1;
      -webkit-transition: box-shadow 150ms ease;
      transition: box-shadow 150ms ease;
    }
    
    .StripeElement--focus {
      box-shadow: 0 1px 3px 0 #cfd7df;
    }
    
    .StripeElement--invalid {
      border-color: #fa755a;
    }
    
    .StripeElement--webkit-autofill {
      background-color: #fefde5 !important;
    }
    </style>
@stop

@section('js')
    <script src='{{ SITE_URL }}front/js/bootstrap.min.js'></script>
    <script src="https://js.stripe.com/v3/"></script>
@stop
@section('content')
<link href="{{SITE_URL}}front/css/about.css" rel="stylesheet" />

<?php $order_id = 1;?>

<div class="inner-banner wow zoomIn" style="height: auto;">
    <div class="container">
        <h1 style="margin: 0;">About Us</h1>
    </div>
</div> <!-- .inner-banner -->


<div class="inner-content-section about-page">
    <div class="welcome-section wow slideInUp" data-wow-duration="2500ms">
        <div class="container">
            <div class="content-box">
                <div class="welcome-content">
                    <form action="{{ SITE_URL }}order/stripe-payment/{{ $order_id }}" method="post" id="payment-form">
                        <div class="form-row">
                        <label for="card-element">
                            Credit or debit card
                        </label>
                        <div id="card-element">
                            <!-- A Stripe Element will be inserted here. -->
                        </div>
                    
                        <!-- Used to display form errors. -->
                        <div id="card-errors" role="alert"></div>
                        </div>
                    
                        <button>Submit Payment</button>
                    </form>
                </div>
                
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
   // Create a Stripe client.
    var stripe = Stripe('pk_test_TYooMQauvdEDq54NiTphI7jx');
    var elements = stripe.elements();


    // Custom styling can be passed to options when creating an Element.
    // (Note that this demo uses a wider set of styles than the guide below.)
    var style = {
    base: {
        color: '#32325d',
        fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
        fontSmoothing: 'antialiased',
        fontSize: '16px',
        '::placeholder': {
        color: '#aab7c4'
        }
    },
    invalid: {
        color: '#fa755a',
        iconColor: '#fa755a'
    }
    };

    // Create an instance of the card Element.
    var card = elements.create('card', {style: style});

    // Add an instance of the card Element into the `card-element` <div>.
    card.mount('#card-element');

    // Create a token or display an error when the form is submitted.
    var form = document.getElementById('payment-form');
    form.addEventListener('submit', function(event) {
        event.preventDefault();

        stripe.createToken(card).then(function(result) {
            if (result.error) {
            // Inform the customer that there was an error.
            var errorElement = document.getElementById('card-errors');
            errorElement.textContent = result.error.message;
            } else {
            // Send the token to your server.
            stripeTokenHandler(result.token);
            }
        });
    });

    function stripeTokenHandler(token) {
    // Insert the token ID into the form so it gets submitted to the server
        var form = document.getElementById('payment-form');
        var hiddenInput = document.createElement('input');
        hiddenInput.setAttribute('type', 'hidden');
        hiddenInput.setAttribute('name', 'stripeToken');
        hiddenInput.setAttribute('value', token.id);
        form.appendChild(hiddenInput);

        // Submit the form
        form.submit();
    }
})
</script>

@stop
