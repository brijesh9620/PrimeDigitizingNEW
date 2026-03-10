<?php
if (Session::has('sewout_price')) {
    $orderTotal = Session::get('sewout_price');
} else {
    $orderTotal = SEWOUT_PRICE;
}
if (isset($record)) {
    $needToPay = $record->d_total_price;
    // $paidAmount = $record->getPaidAmount();
    $paidAmount = 0;
    foreach ($record->order_payment_detail as $key => $value) {
        $paidAmount += $value->v_transaction_amount;
    }
    $sewout_amt = 0;
    if ($record->is_sewout == 1 && $record->is_sewout_later == '1') {
        $sewout_amt = $record->sewout_price;
    }
    $discount = $record->d_discount_amount;
    $remainingAmount = number_format(($needToPay + $sewout_amt - $paidAmount - $discount), 2, '.', ',');
}
$paypalUrl = SITE_URL . 'order/payment/' . $order_id;
?>
<style>
    #postal-code{
        color: #31325F !important;
        line-height: 30px ;
        font-weight: 400 ;
        font-family: 'Roboto' ;
        font-size: 14px !important;
    } 
    #stripe_payment_modal #stripe_payment_frm .invalid {
        border-color: #eb1c26!important;
    }

    #stripe_card_payment_modal #stripe_payment_card_frm .invalid {
        border-color: #eb1c26!important;
    } 
    #stripe_card_payment_modal #stripe_payment_card_frm .StripeElement--invalid {
        border-color: #eb1c26!important;
    }

</style>

<div id="payment_method_modal" class="modal card-payment-modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="card-header header-elements-inline">
                @if (isset($record))
                <h6 class="card-title backarrow">{{ $record->v_order_id }} | Confirm order and pay</h6>
                @elseif($order_id == 'cart_order' || $order_id == 'available')
                <h6 class="card-title backarrow">Confirm order and pay</h6>
                @else
                <h6 class="card-title backarrow">Upfront Payment for Sewout</h6>
                @endif
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                    </svg>
                </button>
            </div>
            <div class="header-section">
                <div class="price d-block">
                    @if (isset($record))
                    <p>Total Price</p>
                    <h2>${{$remainingAmount}}</h2>
                    @elseif($order_id == 'cart_order' || $order_id == 'available')
                    <p>Total Price</p>
                    <h2>${{$totalAmount}}</h2>
                    @else
                    <p>SewOut Price</p>
                    <h2>${{$orderTotal}}</h2>
                    @endif

                </div>
            </div>
            <div class="modal-body">
                <h4 class="method">Payment Method</h4>
                @if(isset($cards)&& !empty($cards))
                @foreach($cards as $key => $card)
                <div class="card-number">
                    <!--<input type="radio" <?php echo ($key == intval(array_key_first($cards))) ? "checked='checked'" : '' ?> name="card_option" value="{{$card['last4']}}"/>-->
                    <button type="button" class="add-card-btn payment_method" id='stripe' data-url='{{ SITE_URL }}order/stripe-intent/{{$order_id}}/{{$card['id']}}' for="stripe">
                        <div class="logo-number">
                            <p type='button' class="number">XXXX-XXXX-XXXX-{{$card['last4']}}</p>
                        </div>
                    </button>
                </div>
                @endforeach
                @endif
                <div class="footer-section">
                    @if(isset($cards)&& !empty($cards))
                    <button type="button" class="add-card-btn payment_method" id='stripe' data-url='{{ SITE_URL }}order/stripe-intent/{{$order_id}}' for="stripe">Credit or debit card</button>
                    @else
                    <button type="button" class="btn btn-secondary w-100 text-center payment_method credit-debit" id='stripe' data-url='{{ SITE_URL }}order/stripe-intent/{{$order_id}}' for="stripe">Credit or Debit Card</button>
                    @endif
                    <button type="button" class="btn btn-secondary w-100 pay-pal payment_method" id='paypal' data-value="{{ $paypalUrl }}" for="paypal">
                        <svg width="75" height="20" viewBox="0 0 75 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M27.9502 4.08984H23.8137C23.5307 4.08984 23.2899 4.2959 23.2458 4.5759L21.5728 15.2044C21.5395 15.4141 21.7016 15.6032 21.9139 15.6032H23.8887C24.1718 15.6032 24.4125 15.3971 24.4567 15.1165L24.9079 12.2498C24.9514 11.9692 25.1928 11.7632 25.4752 11.7632H26.7847C29.5095 11.7632 31.0821 10.442 31.4928 7.82378C31.6778 6.67833 31.5006 5.77833 30.9653 5.14803C30.3774 4.4559 29.3347 4.08984 27.9502 4.08984ZM28.4274 7.97166C28.2012 9.45894 27.0672 9.45893 25.9706 9.45893H25.3464L25.7843 6.68136C25.8103 6.51348 25.9555 6.38984 26.1248 6.38984H26.4109C27.1579 6.38984 27.8625 6.38984 28.2266 6.81651C28.4438 7.07106 28.5103 7.44924 28.4274 7.97166Z" fill="#253B80"/>
                            <path d="M40.3149 7.92397H38.3341C38.1653 7.92397 38.0196 8.04761 37.9935 8.21549L37.9058 8.77064L37.7673 8.56943C37.3385 7.94579 36.3823 7.7373 35.4278 7.7373C33.2389 7.7373 31.3694 9.39852 31.0052 11.7288C30.8159 12.8912 31.0851 14.0028 31.7431 14.7779C32.3468 15.4906 33.2105 15.7876 34.2381 15.7876C36.0018 15.7876 36.9798 14.6512 36.9798 14.6512L36.8915 15.2028C36.8583 15.4137 37.0204 15.6028 37.2315 15.6028H39.0157C39.2994 15.6028 39.5389 15.3967 39.5837 15.1161L40.6542 8.32276C40.6881 8.11367 40.5266 7.92397 40.3149 7.92397ZM37.5538 11.787C37.3627 12.9209 36.4645 13.6822 35.319 13.6822C34.7437 13.6822 34.2841 13.4973 33.9889 13.147C33.6962 12.7991 33.5849 12.304 33.678 11.7525C33.8565 10.6282 34.7698 9.84215 35.8978 9.84215C36.4603 9.84215 36.9175 10.0294 37.2187 10.3828C37.5206 10.7397 37.6403 11.2379 37.5538 11.787Z" fill="#253B80"/>
                            <path d="M50.8645 7.92383H48.874C48.6841 7.92383 48.5056 8.01837 48.398 8.17656L45.6526 12.2287L44.4889 8.33474C44.4157 8.0911 44.1913 7.92383 43.9373 7.92383H41.9812C41.7435 7.92383 41.5784 8.15656 41.654 8.3808L43.8466 14.8281L41.7853 17.7438C41.6232 17.9735 41.7865 18.2893 42.0665 18.2893H44.0546C44.2433 18.2893 44.4199 18.1972 44.527 18.042L51.1476 8.46625C51.306 8.23716 51.1433 7.92383 50.8645 7.92383Z" fill="#253B80"/>
                            <path d="M57.4549 4.08984H53.3178C53.0353 4.08984 52.7946 4.2959 52.7504 4.5759L51.0774 15.2044C51.0442 15.4141 51.2063 15.6032 51.4174 15.6032H53.5403C53.7375 15.6032 53.9063 15.4589 53.9371 15.2626L54.4119 12.2498C54.4555 11.9692 54.6968 11.7632 54.9793 11.7632H56.2881C59.0135 11.7632 60.5855 10.442 60.9968 7.82378C61.1825 6.67833 61.0041 5.77833 60.4688 5.14803C59.8815 4.4559 58.8393 4.08984 57.4549 4.08984ZM57.9321 7.97166C57.7065 9.45894 56.5724 9.45893 55.4752 9.45893H54.8516L55.2901 6.68136C55.3161 6.51348 55.4601 6.38984 55.6301 6.38984H55.9161C56.6625 6.38984 57.3678 6.38984 57.7319 6.81651C57.949 7.07106 58.0149 7.44924 57.9321 7.97166Z" fill="#179BD7"/>
                            <path d="M69.819 7.92397H67.8393C67.6694 7.92397 67.5248 8.04761 67.4994 8.21549L67.4117 8.77064L67.2726 8.56943C66.8438 7.94579 65.8881 7.7373 64.9337 7.7373C62.7448 7.7373 60.8758 9.39852 60.5117 11.7288C60.323 12.8912 60.5909 14.0028 61.249 14.7779C61.8538 15.4906 62.7163 15.7876 63.744 15.7876C65.5077 15.7876 66.4857 14.6512 66.4857 14.6512L66.3974 15.2028C66.3641 15.4137 66.5262 15.6028 66.7385 15.6028H68.5222C68.8046 15.6028 69.0454 15.3967 69.0895 15.1161L70.1607 8.32276C70.1934 8.11367 70.0313 7.92397 69.819 7.92397ZM67.0579 11.787C66.8679 12.9209 65.9686 13.6822 64.823 13.6822C64.249 13.6822 63.7881 13.4973 63.4929 13.147C63.2002 12.7991 63.0901 12.304 63.1821 11.7525C63.3617 10.6282 64.2738 9.84215 65.4018 9.84215C65.9643 9.84215 66.4216 10.0294 66.7228 10.3828C67.0258 10.7397 67.1456 11.2379 67.0579 11.787Z" fill="#179BD7"/>
                            <path d="M72.1542 4.38196L70.4564 15.205C70.4232 15.4147 70.5853 15.6038 70.7964 15.6038H72.5032C72.7869 15.6038 73.0276 15.3977 73.0711 15.1171L74.7453 4.48924C74.7786 4.27954 74.6165 4.08984 74.4054 4.08984H72.4941C72.3254 4.09045 72.1802 4.21409 72.1542 4.38196Z" fill="#179BD7"/>
                            <path d="M4.39478 17.6696L4.71111 15.6562L4.00647 15.6399H0.641754L2.98006 0.783518C2.98732 0.73867 3.01091 0.696851 3.04538 0.667154C3.07986 0.637457 3.12401 0.621094 3.16998 0.621094H8.84337C10.7268 0.621094 12.0266 1.01382 12.7053 1.78897C13.0234 2.15261 13.226 2.53261 13.324 2.95079C13.4268 3.38958 13.4286 3.91382 13.3282 4.55322L13.321 4.59988V5.00958L13.6391 5.19018C13.9071 5.33261 14.12 5.49564 14.2833 5.68231C14.5555 5.99322 14.7315 6.38837 14.8059 6.85685C14.8827 7.33867 14.8573 7.912 14.7315 8.56109C14.5863 9.30776 14.3516 9.95806 14.0347 10.4902C13.7432 10.9805 13.3718 11.3872 12.9309 11.7023C12.5099 12.0017 12.0097 12.229 11.4442 12.3744C10.8962 12.5175 10.2714 12.5896 9.58611 12.5896H9.14458C8.82885 12.5896 8.5222 12.7035 8.28147 12.9078C8.04014 13.1162 7.88046 13.4011 7.83147 13.7126L7.79821 13.8938L7.23933 17.4423L7.21393 17.5726C7.20728 17.6138 7.19579 17.6344 7.17885 17.6484C7.16373 17.6611 7.14196 17.6696 7.12079 17.6696H4.39478Z" fill="#253B80"/>
                            <path d="M13.9403 4.64648C13.9234 4.75497 13.904 4.86588 13.8822 4.97982C13.134 8.82891 10.5744 10.1586 7.30522 10.1586H5.6407C5.2409 10.1586 4.90401 10.4495 4.84171 10.8447L3.98949 16.2604L3.74816 17.7956C3.70764 18.055 3.90723 18.2889 4.16852 18.2889H7.12074C7.47034 18.2889 7.76731 18.0344 7.82235 17.6889L7.85139 17.5386L8.40723 14.0041L8.44292 13.8101C8.49735 13.4635 8.79494 13.2089 9.14453 13.2089H9.58606C12.4463 13.2089 14.6855 12.0453 15.3399 8.678C15.6133 7.27133 15.4717 6.09679 14.7484 5.27073C14.5294 5.02164 14.2578 4.81497 13.9403 4.64648Z" fill="#179BD7"/>
                            <path d="M13.1577 4.33354C13.0433 4.30021 12.9254 4.26991 12.8044 4.24263C12.6829 4.21597 12.5583 4.19233 12.43 4.17173C11.9813 4.099 11.4895 4.06445 10.9627 4.06445H6.51593C6.40645 4.06445 6.30242 4.0893 6.20928 4.13415C6.00424 4.23294 5.85182 4.42748 5.81492 4.66567L4.86895 10.6693L4.84174 10.8445C4.90403 10.4493 5.24093 10.1584 5.64073 10.1584H7.30524C10.5744 10.1584 13.1341 8.82809 13.8823 4.9796C13.9046 4.86567 13.9234 4.75476 13.9403 4.64627C13.751 4.54567 13.546 4.4596 13.3252 4.38627C13.2708 4.36809 13.2145 4.35051 13.1577 4.33354Z" fill="#222D65"/>
                            <path d="M5.81491 4.66606C5.85181 4.42788 6.00423 4.23333 6.20927 4.13515C6.30302 4.0903 6.40644 4.06545 6.51592 4.06545H10.9627C11.4895 4.06545 11.9812 4.1 12.43 4.17273C12.5583 4.19333 12.6829 4.21697 12.8044 4.24364C12.9254 4.27091 13.0433 4.30121 13.1577 4.33455C13.2145 4.35152 13.2708 4.36909 13.3258 4.38667C13.5466 4.46 13.7516 4.54667 13.9409 4.64667C14.1635 3.22424 13.9391 2.25576 13.1716 1.37879C12.3254 0.413333 10.7982 0 8.84394 0H3.17056C2.77136 0 2.43084 0.290909 2.36915 0.686667L0.00604163 15.6958C-0.040531 15.9927 0.188098 16.2606 0.486888 16.2606H3.98951L4.86895 10.6697L5.81491 4.66606Z" fill="#253B80"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="payment-group-popups">  
    <div id="payment_sewout_modal" class="modal card-payment-modal">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="card-header header-elements-inline">
                    <h6 class="card-title backarrow">Upfront Payment for Sewout</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                        </svg>
                    </button>
                </div>

                <div class="header-section">
                    <div class="price d-block">
                        <p>SewOut Price</p>
                        <h2>${{$orderTotal}}</h2>
                    </div>
                </div>                
                <div class="modal-body">
                    <h4 class="method">Payment Method</h4>
                    @if(isset($cards)&& !empty($cards))
                    @foreach($cards as $key => $card)
                    <div class="card-number">
                        <!--<input type="radio" <?php echo ($key == intval(array_key_first($cards))) ? "checked='checked'" : '' ?> name="card_option" value="{{$card['last4']}}"/>-->
                        <button type="button" class="add-card-btn payment_method" id='stripe' data-url='{{ SITE_URL }}order/stripe-intent/{{$order_id}}/{{$card["id"]}}' for="stripe">
                            <div class="logo-number">
                                <p type='button' class="number">XXXX-XXXX-XXXX-{{$card['last4']}}</p>
                            </div>
                        </button>
                    </div>
                    @endforeach
                    @endif
                    <div class="footer-section">
                        @if(isset($cards)&& !empty($cards))
                        <button type="button" class="add-card-btn payment_method" id='stripe' data-url='{{ SITE_URL }}order/stripe-intent/{{$order_id}}' for="stripe">Credit or debit card</p>
                        </button>
                        @else
                        <button type="button" class="btn btn-secondary w-100 text-center payment_method credit-debit" id='stripe' data-url='{{ SITE_URL }}order/stripe-intent/{{$order_id}}' for="stripe">Credit or Debit Card</button>
                        @endif
<!--                        <button type="button" class="btn btn-secondary w-100 pay-pal payment_method" data-for='sewout' id='paypal' data-value="{{ $paypalUrl.'/yes' }}" for="paypal">
                            <svg width="75" height="20" viewBox="0 0 75 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M27.9502 4.08984H23.8137C23.5307 4.08984 23.2899 4.2959 23.2458 4.5759L21.5728 15.2044C21.5395 15.4141 21.7016 15.6032 21.9139 15.6032H23.8887C24.1718 15.6032 24.4125 15.3971 24.4567 15.1165L24.9079 12.2498C24.9514 11.9692 25.1928 11.7632 25.4752 11.7632H26.7847C29.5095 11.7632 31.0821 10.442 31.4928 7.82378C31.6778 6.67833 31.5006 5.77833 30.9653 5.14803C30.3774 4.4559 29.3347 4.08984 27.9502 4.08984ZM28.4274 7.97166C28.2012 9.45894 27.0672 9.45893 25.9706 9.45893H25.3464L25.7843 6.68136C25.8103 6.51348 25.9555 6.38984 26.1248 6.38984H26.4109C27.1579 6.38984 27.8625 6.38984 28.2266 6.81651C28.4438 7.07106 28.5103 7.44924 28.4274 7.97166Z" fill="#253B80"/>
                                <path d="M40.3149 7.92397H38.3341C38.1653 7.92397 38.0196 8.04761 37.9935 8.21549L37.9058 8.77064L37.7673 8.56943C37.3385 7.94579 36.3823 7.7373 35.4278 7.7373C33.2389 7.7373 31.3694 9.39852 31.0052 11.7288C30.8159 12.8912 31.0851 14.0028 31.7431 14.7779C32.3468 15.4906 33.2105 15.7876 34.2381 15.7876C36.0018 15.7876 36.9798 14.6512 36.9798 14.6512L36.8915 15.2028C36.8583 15.4137 37.0204 15.6028 37.2315 15.6028H39.0157C39.2994 15.6028 39.5389 15.3967 39.5837 15.1161L40.6542 8.32276C40.6881 8.11367 40.5266 7.92397 40.3149 7.92397ZM37.5538 11.787C37.3627 12.9209 36.4645 13.6822 35.319 13.6822C34.7437 13.6822 34.2841 13.4973 33.9889 13.147C33.6962 12.7991 33.5849 12.304 33.678 11.7525C33.8565 10.6282 34.7698 9.84215 35.8978 9.84215C36.4603 9.84215 36.9175 10.0294 37.2187 10.3828C37.5206 10.7397 37.6403 11.2379 37.5538 11.787Z" fill="#253B80"/>
                                <path d="M50.8645 7.92383H48.874C48.6841 7.92383 48.5056 8.01837 48.398 8.17656L45.6526 12.2287L44.4889 8.33474C44.4157 8.0911 44.1913 7.92383 43.9373 7.92383H41.9812C41.7435 7.92383 41.5784 8.15656 41.654 8.3808L43.8466 14.8281L41.7853 17.7438C41.6232 17.9735 41.7865 18.2893 42.0665 18.2893H44.0546C44.2433 18.2893 44.4199 18.1972 44.527 18.042L51.1476 8.46625C51.306 8.23716 51.1433 7.92383 50.8645 7.92383Z" fill="#253B80"/>
                                <path d="M57.4549 4.08984H53.3178C53.0353 4.08984 52.7946 4.2959 52.7504 4.5759L51.0774 15.2044C51.0442 15.4141 51.2063 15.6032 51.4174 15.6032H53.5403C53.7375 15.6032 53.9063 15.4589 53.9371 15.2626L54.4119 12.2498C54.4555 11.9692 54.6968 11.7632 54.9793 11.7632H56.2881C59.0135 11.7632 60.5855 10.442 60.9968 7.82378C61.1825 6.67833 61.0041 5.77833 60.4688 5.14803C59.8815 4.4559 58.8393 4.08984 57.4549 4.08984ZM57.9321 7.97166C57.7065 9.45894 56.5724 9.45893 55.4752 9.45893H54.8516L55.2901 6.68136C55.3161 6.51348 55.4601 6.38984 55.6301 6.38984H55.9161C56.6625 6.38984 57.3678 6.38984 57.7319 6.81651C57.949 7.07106 58.0149 7.44924 57.9321 7.97166Z" fill="#179BD7"/>
                                <path d="M69.819 7.92397H67.8393C67.6694 7.92397 67.5248 8.04761 67.4994 8.21549L67.4117 8.77064L67.2726 8.56943C66.8438 7.94579 65.8881 7.7373 64.9337 7.7373C62.7448 7.7373 60.8758 9.39852 60.5117 11.7288C60.323 12.8912 60.5909 14.0028 61.249 14.7779C61.8538 15.4906 62.7163 15.7876 63.744 15.7876C65.5077 15.7876 66.4857 14.6512 66.4857 14.6512L66.3974 15.2028C66.3641 15.4137 66.5262 15.6028 66.7385 15.6028H68.5222C68.8046 15.6028 69.0454 15.3967 69.0895 15.1161L70.1607 8.32276C70.1934 8.11367 70.0313 7.92397 69.819 7.92397ZM67.0579 11.787C66.8679 12.9209 65.9686 13.6822 64.823 13.6822C64.249 13.6822 63.7881 13.4973 63.4929 13.147C63.2002 12.7991 63.0901 12.304 63.1821 11.7525C63.3617 10.6282 64.2738 9.84215 65.4018 9.84215C65.9643 9.84215 66.4216 10.0294 66.7228 10.3828C67.0258 10.7397 67.1456 11.2379 67.0579 11.787Z" fill="#179BD7"/>
                                <path d="M72.1542 4.38196L70.4564 15.205C70.4232 15.4147 70.5853 15.6038 70.7964 15.6038H72.5032C72.7869 15.6038 73.0276 15.3977 73.0711 15.1171L74.7453 4.48924C74.7786 4.27954 74.6165 4.08984 74.4054 4.08984H72.4941C72.3254 4.09045 72.1802 4.21409 72.1542 4.38196Z" fill="#179BD7"/>
                                <path d="M4.39478 17.6696L4.71111 15.6562L4.00647 15.6399H0.641754L2.98006 0.783518C2.98732 0.73867 3.01091 0.696851 3.04538 0.667154C3.07986 0.637457 3.12401 0.621094 3.16998 0.621094H8.84337C10.7268 0.621094 12.0266 1.01382 12.7053 1.78897C13.0234 2.15261 13.226 2.53261 13.324 2.95079C13.4268 3.38958 13.4286 3.91382 13.3282 4.55322L13.321 4.59988V5.00958L13.6391 5.19018C13.9071 5.33261 14.12 5.49564 14.2833 5.68231C14.5555 5.99322 14.7315 6.38837 14.8059 6.85685C14.8827 7.33867 14.8573 7.912 14.7315 8.56109C14.5863 9.30776 14.3516 9.95806 14.0347 10.4902C13.7432 10.9805 13.3718 11.3872 12.9309 11.7023C12.5099 12.0017 12.0097 12.229 11.4442 12.3744C10.8962 12.5175 10.2714 12.5896 9.58611 12.5896H9.14458C8.82885 12.5896 8.5222 12.7035 8.28147 12.9078C8.04014 13.1162 7.88046 13.4011 7.83147 13.7126L7.79821 13.8938L7.23933 17.4423L7.21393 17.5726C7.20728 17.6138 7.19579 17.6344 7.17885 17.6484C7.16373 17.6611 7.14196 17.6696 7.12079 17.6696H4.39478Z" fill="#253B80"/>
                                <path d="M13.9403 4.64648C13.9234 4.75497 13.904 4.86588 13.8822 4.97982C13.134 8.82891 10.5744 10.1586 7.30522 10.1586H5.6407C5.2409 10.1586 4.90401 10.4495 4.84171 10.8447L3.98949 16.2604L3.74816 17.7956C3.70764 18.055 3.90723 18.2889 4.16852 18.2889H7.12074C7.47034 18.2889 7.76731 18.0344 7.82235 17.6889L7.85139 17.5386L8.40723 14.0041L8.44292 13.8101C8.49735 13.4635 8.79494 13.2089 9.14453 13.2089H9.58606C12.4463 13.2089 14.6855 12.0453 15.3399 8.678C15.6133 7.27133 15.4717 6.09679 14.7484 5.27073C14.5294 5.02164 14.2578 4.81497 13.9403 4.64648Z" fill="#179BD7"/>
                                <path d="M13.1577 4.33354C13.0433 4.30021 12.9254 4.26991 12.8044 4.24263C12.6829 4.21597 12.5583 4.19233 12.43 4.17173C11.9813 4.099 11.4895 4.06445 10.9627 4.06445H6.51593C6.40645 4.06445 6.30242 4.0893 6.20928 4.13415C6.00424 4.23294 5.85182 4.42748 5.81492 4.66567L4.86895 10.6693L4.84174 10.8445C4.90403 10.4493 5.24093 10.1584 5.64073 10.1584H7.30524C10.5744 10.1584 13.1341 8.82809 13.8823 4.9796C13.9046 4.86567 13.9234 4.75476 13.9403 4.64627C13.751 4.54567 13.546 4.4596 13.3252 4.38627C13.2708 4.36809 13.2145 4.35051 13.1577 4.33354Z" fill="#222D65"/>
                                <path d="M5.81491 4.66606C5.85181 4.42788 6.00423 4.23333 6.20927 4.13515C6.30302 4.0903 6.40644 4.06545 6.51592 4.06545H10.9627C11.4895 4.06545 11.9812 4.1 12.43 4.17273C12.5583 4.19333 12.6829 4.21697 12.8044 4.24364C12.9254 4.27091 13.0433 4.30121 13.1577 4.33455C13.2145 4.35152 13.2708 4.36909 13.3258 4.38667C13.5466 4.46 13.7516 4.54667 13.9409 4.64667C14.1635 3.22424 13.9391 2.25576 13.1716 1.37879C12.3254 0.413333 10.7982 0 8.84394 0H3.17056C2.77136 0 2.43084 0.290909 2.36915 0.686667L0.00604163 15.6958C-0.040531 15.9927 0.188098 16.2606 0.486888 16.2606H3.98951L4.86895 10.6697L5.81491 4.66606Z" fill="#253B80"/>
                            </svg>
                        </button>-->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="stripe_card_payment_modal" class="modal card-payment-modal">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="card-header header-elements-inline">
                    @if($order_id != 'cart_order')
                    <a class="back_button" href="javascript:void(0);" id="back_button">
                        <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3.02341 5.99999L7.14841 10.125L5.97008 11.3033L0.666748 5.99999L5.97008 0.696655L7.14841 1.87499L3.02341 5.99999Z" fill="#151515"/>
                        </svg>
                    </a>
                    @endif
                    @if (isset($record))
                    <h6 class="card-title backarrow">Checkout Order ID {{$record->v_order_id}}</h6>
                    @elseif($order_id == 'cart_order' || $order_id == 'available')
                    <h6 class="card-title backarrow">Checkout Order</h6>
                    @else
                    <h6 class="card-title backarrow">Payment for SewOut</h6>
                    @endif
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                        </svg>
                    </button>
                </div>

                <div class="header-section">
                    <div class="price d-block">
                        @if (isset($remainingAmount))
                        <p>Total Price</p>
                        <h2>${{$remainingAmount}}</h2>
                        @elseif($order_id == 'cart_order' || $order_id == 'available')
                        <p>Total Price</p>
                        <h2>${{$totalAmount}}</h2>
                        @else
                        <p>SewOut Price</p>
                        <h2>${{$orderTotal}}</h2>
                        @endif
                    </div>
                </div>
                <div class="modal-body">
                    <form action="{{ SITE_URL . 'order/stripe-payment/' . $order_id }}" method="POST" id="stripe_payment_card_frm"> 
                        <input type="hidden" name="paymentIntent_status" />
                        <input type="hidden" name="paymentIntent" />
                        <input type="hidden" name="orderId" id="orderId" value="{{$order_id}}" />    
                        <input type="hidden" name="v_order_id" id="v_order_id" value="{{isset($sewoutrecord)?$sewoutrecord->v_order_id:0}}" />
                        <input type="hidden" id='remainingAmount' data-value="{{isset($remainingAmount)?$remainingAmount:0}}" />
                        <div class="footer-section">
                            <div class="card-detail">
                                <div class="form-inline name">
                                    <label>Name on Card</label>
                                    <input type="hidden" id="pm_id" />
                                    <input type="text" class="form-control" name="name_on_card" id='name_on_card' disabled="disabled">
                                </div>

                                <div class="form-inline number">
                                    <label>Card Number</label>
                                    <input type="text" class="form-control" id="existing-card-number-element" name='card_last4' disabled="disabled">
                                        <div ></div>
                                        <div class="form-control-feedback form-control-feedback-lg">
                                            <span class="brand"><i class="fa fa-credit-card" id="brand-icon"></i></span>
                                        </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-inline">
                                            <label>Expire Date</label>
                                            <input type="text" class="form-control" name="" placeholder="MM/YY"  id="existing-card-expiry-element" disabled="disabled">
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
                                            <div id="existing-card-cvc-element"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-inline">
                                            <label>Zip Code</label>  
                                            <!-- <div id="existing-card-postal-code-element"></div> -->
                                            <input type="text" class="form-control" name="" id='existing-card-postal-code-element' disabled="disabled">
                                        </div>
                                    </div>
                                </div>
                                <div class="outcome">
                                    <span class="text-red-melco error"></span>
                                    <span class="text-melco success hide">Success! Your Stripe token is <span class="token"></span></span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary w-100 text-center pay-btn" id="stripeCardSubmit">Pay Now</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="stripe_payment_modal" class="modal card-payment-modal">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="card-header header-elements-inline">
                    @if($order_id != 'cart_order')
                    <a class="back_button" href="javascript:void(0);" id="back_button">
                        <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3.02341 5.99999L7.14841 10.125L5.97008 11.3033L0.666748 5.99999L5.97008 0.696655L7.14841 1.87499L3.02341 5.99999Z" fill="#151515"/>
                        </svg>
                    </a>
                    @endif
                    @if (isset($record))
                    <h6 class="card-title">Checkout Order ID {{$record->v_order_id}}</h6>
                    @elseif($order_id == 'cart_order' || $order_id == 'available')
                    <h6 class="card-title">Checkout Order</h6>
                    @else
                    <h6 class="card-title">Payment for SewOut</h6>
                    @endif
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.99999 4.82178L10.125 0.696777L11.3033 1.87511L7.17832 6.00011L11.3033 10.1251L10.125 11.3034L5.99999 7.17844L1.87499 11.3034L0.696655 10.1251L4.82166 6.00011L0.696655 1.87511L1.87499 0.696777L5.99999 4.82178Z" fill="#151515"/>
                        </svg>
                    </button>
                </div>

                <div class="header-section">
                    <div class="price d-block">
                        @if (isset($remainingAmount))
                        <p>Total Price</p>
                        <h2>${{$remainingAmount}}</h2>
                        @elseif($order_id == 'cart_order' || $order_id == 'available')
                        <p>Total Price</p>
                        <h2>${{$totalAmount}}</h2>
                        @else
                        <p>SewOut Price</p>
                        <h2>${{$orderTotal}}</h2>
                        @endif
                    </div>
                </div>
                <div class="modal-body">
                    <form action="{{ SITE_URL . 'order/stripe-payment/' . $order_id }}" method="POST" class="stripe_payment_frm" id="stripe_payment_frm">
                        <input type="hidden" name="save_card" />
                        <input type="hidden" name="paymentIntent_status" />
                        <input type="hidden" name="paymentIntent" />
                        <input type="hidden" name="orderId" id="orderId" value="{{$order_id}}" />                       
                        <input type="hidden" name="v_order_id" id="v_order_id" value="{{isset($sewoutrecord)?$sewoutrecord->v_order_id:0}}" />                     
                        <input type="hidden" id='remainingAmount' data-value="{{isset($remainingAmount)?$remainingAmount:0}}" />
                        <div class="footer-section">
                            <div class="card-detail">
                                <div class="form-inline name">
                                    <label>Name on Card</label>                              
                                    <input type="text" class="form-control" name="name_on_card" id='new_name_on_card'>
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
                                            <div id="card-expiry-element" ></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-inline">
                                            <label class="d-flex">CVV Code <span class="text-danger">*</span></label>
                                            <div id="card-cvc-element"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-inline">
                                            <label>Zip Code</label>
                                            <div id="card-postal-code-element"></div>
                                            <!-- <input type="text" class="form-control" name="new_postal_code" id='new-postal-code'> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="outcome">
                                    <span class="text-red-melco error"></span>
                                    <span class="text-melco success hide">Success! Your Stripe token is <span class="token"></span></span>
                                </div>
                                <div class="form-check text-left pl-0">
                                    <label class="form-check-label text-grey-400" for="securely" >
                                        <input type="checkbox" class="form-check-input-styled-primary mr-1" value="1" name="securely" id="securely">
                                            Securely save card
                                    </label>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary w-100 text-center pay-btn" id="stripeSubmit">Pay Now</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('partials.default_card_modal')

<?php
/* if (env('PAYMENT_MODE') == 'sandbox') {
  $secretKey = getStripeKey(env('PAYMENT_MODE'), 'public');
  } else {
  $secretKey = getStripeKey(env('PAYMENT_MODE'), 'public');
  } */
$secretKey = getStripeKey('public');
?>
<script>
    var secretKey = '<?php echo $secretKey ?>';
    var stripe = Stripe('{{ $secretKey }}');
    var elements = stripe.elements();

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

    cardNumberElement.on('change', function (event) {
        if (event.brand) {
            setBrandIcon(event.brand);
        }
    });

    //    $(document).find('select[name="v_address_state"]').val('<?php // echo (isset($card) && !empty($card)) ? $card->state : ''                                                                                          ?>').trigger('change');
</script>
