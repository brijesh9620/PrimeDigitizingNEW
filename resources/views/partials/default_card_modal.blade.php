<!-- Modal For Add monthly payment card -->
<?php
if (isset($record)) {
    $needToPay = $record->d_total_price;
    $paidAmount = $record->getPaidAmount();
    $discount = $record->d_discount_amount;
    $remainingAmount = number_format(($needToPay - $paidAmount - $discount), 2, '.', ',');
}
$paypalUrl = SITE_URL . 'order/payment/' . $order_id;
if (Session::has('sewout_price')) {
    $orderTotal = Session::get('sewout_price');
} else {
    $orderTotal = SEWOUT_PRICE;
}
?>
<div id="monthly_payment_modal" class="modal card-payment-modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header header-elements-inline">
                <h6 class="card-title backarrow">Add Default Card</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                    </svg>
                </button>
            </div>
            <div class="header-section">
                <div class="price d-block">
                    @if(isset($status) && $status == 'default')
                    @else
                        @if (isset($record))
                        <p>Total Price</p>
                        <h2>${{$remainingAmount}}</h2>
                        @else
                        <p>SewOut Price</p>
                        <h2>${{$orderTotal}}</h2>
                        @endif
                    @endif
                </div>
            </div>
            <div class="modal-body">
                <h4 class="method">Payment Method</h4>
                @if(isset($PMCards)&& !empty($PMCards))
                @foreach($PMCards as $key => $card)
                <div class="card-number mt-2">
                    <!-- <button type="button" class="add-card-btn payment_method" id='stripe' data-url='{{ SITE_URL }}order/stripe-intent/{{$order_id}}/{{$card['id']}}' for="stripe">
                        <div class="logo-number">
                            <p type='button' class="number">XXXX-XXXX-XXXX-{{$card['last4']}}</p>
                        </div>
                    </button> -->
                    <div class="item">
                        <input type="radio" id="default_{{$key}}" name="v_default_card" value="{{$card['id']}}" class="add-card-btn hide">
                        <label for="default_{{$key}}" class="card_text">XXXX-XXXX-XXXX-{{$card['last4']}}</label>
                    </div>
                </div>
                @endforeach
                @endif
                <div class="footer-section">
                    <button type="button" class="btn btn-secondary w-100 text-center set_default_card mb-2 hide" data-id = "{{(isset($status) ? $status : '')}}">Set card as Default</button>

                    <button type="button" class="btn btn-secondary w-100 text-center add_default_card" id='stripe' for="stripe">Add new card as default</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="default_card_modal" class="modal card-payment-modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header header-elements-inline">
                <a class="back_button" href="javascript:void(0);" id="back_button">
                    <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.02341 5.99999L7.14841 10.125L5.97008 11.3033L0.666748 5.99999L5.97008 0.696655L7.14841 1.87499L3.02341 5.99999Z" fill="#151515"/>
                    </svg>
                </a>
                <h6 class="card-title backarrow">New card details</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                    </svg>
                </button>
            </div>

            <div class="header-section">
                <div class="price d-block">
                    @if(isset($status) && $status == 'default')
                    @else
                        @if (isset($remainingAmount))
                        <p>Total Price</p>
                        <h2>${{$remainingAmount}}</h2>
                        @else
                        <p>SewOut Price</p>
                        <h2>${{$orderTotal}}</h2>
                        @endif
                    @endif
                </div>
            </div>
            <div class="modal-body">
                <form class="mb-0" method="POST" id="add_default_card_stripe_frm">
                    <input type="hidden" name="paymentIntent_status" />
                    <input type="hidden" name="paymentIntent" />
                    <input type="hidden" name="stripe_token" />
                    <input type="hidden" name="card_type" value="default" />
                    <div class="footer-section">
                        <div class="card-detail">
                            <div class="form-inline name">
                                <label>Name on Card</label>
                                <input type="text" class="form-control" name="name_on_card" id='default_name_on_card'>
                            </div>

                            <div class="form-inline number">
                                <label>Card Number</label>
                                <div id="default_card-number-element"></div>
                                <div class="form-control-feedback form-control-feedback-lg">
                                    <span class="brand"><i class="fa fa-credit-card" id="brand-icon"></i></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-inline">
                                        <label>Expire Date</label>
                                        <div id="default_card-expiry-element"></div>
                                    </div>    
                                </div>
                                <div class="col-md-4">
                                    <div class="form-inline">   
                                        <label class="d-flex">
                                            CVV Code 
                                            <span class="tool-tip"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path id="Path_298" data-name="Path 298" d="M10,18a8,8,0,1,1,8-8A8,8,0,0,1,10,18Zm0-1.6A6.4,6.4,0,1,0,3.6,10,6.4,6.4,0,0,0,10,16.4ZM9.2,6h1.6V7.6H9.2Zm0,3.2h1.6V14H9.2Z" transform="translate(-2 -2)" fill="#637483"/></svg>
                                                <div class="tool-message">
                                                    <p></p>
                                                </div>
                                            </span>
                                        </label>
                                        <!--<input type="text" class="form-control" name="cvv" id='cvv'  maxlength="3">-->
                                        <div id="default_card-cvc-element"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-inline">
                                        <label>Zip Code</label>
                                        <div id="default_card-postal-code-element"></div>  
                                        <!-- <input type="text" class="form-control" name="postal_code" id='default_postal-code'> -->
                                    </div>
                                </div>
                            </div>
                            <div class="outcome">
                                <span class="text-red-melco error"></span>
                                <span class="text-melco success hide">Success! Your Stripe token is <span class="token"></span></span>
                            </div>
                            <div class="row card_error hide">
                                <div class="col-12">
                                    <span class="text-center text-danger">Card already exists.</span>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary w-100 text-center" id="default_card_submit_btn" data-id = "{{(isset($status) ? $status : '')}}">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$secretKey = getStripeKey('public');
?>
<script>
    var secretKey = '<?php echo $secretKey ?>';
    var defaulstripe = Stripe('{{ $secretKey }}');
    var elements = defaulstripe.elements();

    var style = {
        hidePostalCode: false,
        base: {
            iconColor: '#666EE8',
            color: '#31325F',
            lineHeight: '40px',
            fontWeight: 300,
            fontFamily: 'Helvetica Neue',
            fontSize: '15px',
            '::placeholder': {
                color: '#CFD7E0',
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

    var defaultCardNumberElement = elements.create('cardNumber', {
        style: style,
        classes: elementClasses,
    });
    defaultCardNumberElement.mount('#default_card-number-element');

    var cardExpiryElement = elements.create('cardExpiry', {
        style: style,
        classes: elementClasses,
    });
    cardExpiryElement.mount('#default_card-expiry-element');

    var cardCvcElement = elements.create('cardCvc', {
        style: style,
        classes: elementClasses,
    });
    cardCvcElement.mount('#default_card-cvc-element');

    var cardPostalCodeElement = elements.create('postalCode', {
        style: style,
        classes: elementClasses,
    });
    cardPostalCodeElement.mount('#default_card-postal-code-element');
    
    var cardBrandToPfClass = {
        'visa': 'pf-visa',
        'mastercard': 'pf-mastercard',
        'amex': 'pf-american-express',
        'discover': 'pf-discover',
        'diners': 'pf-diners',
        'jcb': 'pf-jcb',
        'unknown': 'pf-credit-card',
    }

    function setBrandIcon(brand) {
        var brandIconElement = document.getElementById('brand-icon');
        var pfClass = 'pf-credit-card';
        if (brand in cardBrandToPfClass) {
            pfClass = cardBrandToPfClass[brand];
        }
        for (var i = brandIconElement.classList.length - 1; i >= 0; i--) {
            brandIconElement.classList.remove(brandIconElement.classList[i]);
        }
        brandIconElement.classList.add('pf');
        brandIconElement.classList.add(pfClass);
    }

    defaultCardNumberElement.on('change', function (event) {
        if (event.brand) {
            setBrandIcon(event.brand);
        }
    });
</script>