@if(auth()->guard('web')->check())
<div id="monthlydeclinedModal" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message text-center">
                <div class="card-header header-elements-inline">
                    <h6 class="card-title">Payment Declined!</h6>
                </div>
                <div class="modal-body pt-1">
                    <p>Your monthly payment has been declined, Please retry now. <br>
                        <a href="javascript:void(0)" class="monthly_diff_card" data-type="{{(auth()->guard('web')->user()->is_manual_payment == '1' ? 'available' : 'retry' )}}">Pay from different card</a>
                    </p>
                </div>
                <div class="footer-section pb-2">
                    <?php
                    $last_url = str_replace(url('/'), '', url()->previous());
                    $prev = url()->current();
                    ?>
                    @if(Str::contains($prev, ['place-order', 'vector-art-place-order']))
                    <a href="{{ SITE_URL.'dashboard'}}" class="btn btn-outline-danger">Close</a>
                    @else
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    @endif
                    <a href="{{SITE_URL.'retry-payment'}}" class="btn btn-primary ml-2">Retry</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('click', '.monthly_payment_failed', function () {
            $('#monthlydeclinedModal').modal({
                backdrop: 'static',
                keyboard: false
            });
            $('#monthlydeclinedModal').modal('show');
        });

        $(document).on('click', '.monthly_diff_card', function (e) {
            var type = $(this).attr('data-type');
            $.ajax({
                type: 'GET',
                url: SITE_URL + 'order/payment-method/' + type,
                success: function (data) {
                    if (data.error == true) {
                        $.jGrowl('Something went wrong. Try again.', {
                            header: 'Error!',
                            theme: 'bg-danger'
                        });
                    } else if (data.success) {
                        e.preventDefault();
                        e.stopPropagation();
                        $('.retry_payment_div').empty();
                        $('.retry_payment_div').html(data.html);

                        if (($("#monthlydeclinedModal").data('bs.modal') || {})._isShown) {
                            $('#monthlydeclinedModal').modal('toggle');
                        }

                        if (type == 'retry') {
                            setTimeout(function () {
                                $(document).find('#retry_monthly_payment_modal').modal({
                                    backdrop: 'static',
                                    keyboard: false
                                });
                            }, 100);
                        } else {
                            setTimeout(function () {
                                $(document).find('#payment_method_modal').modal({
                                    backdrop: 'static',
                                    keyboard: false
                                });
                            }, 100);
                        }
                    }
                }
            });
        });

        $(document).on('click', '.retry_add_default_card', function () {
            if (($("#retry_monthly_payment_modal").data('bs.modal') || {})._isShown) {
                $('#retry_monthly_payment_modal').modal('toggle');
            }
            setTimeout(function () {
                $(document).find('#retry_default_card_modal').modal({
                    backdrop: 'static',
                    keyboard: false
                });
            }, 100);
        });

        function retryOutcome(result) {
            var successElement = document.querySelector('.success');
            var errorElement = document.querySelector('.error');
            successElement.classList.remove('visible');
            errorElement.classList.remove('visible');
            if (result.token) {
                if (form_valid('#retry_add_default_card_stripe_frm')) {
                    var form = $('#retry_add_default_card_stripe_frm');
                    form.find('input[name="stripe_token"]').val(result.token.id);
                    form.find('input[name="exp_month"]').val(result.token.card.exp_month);
                    form.find('input[name="exp_year"]').val(result.token.card.exp_year);
                    form.find('input[name="last4"]').val(result.token.card.last4);
                    form.find('input[name="name"]').val(result.token.card.name);
                    var formData = new FormData($('#retry_add_default_card_stripe_frm')[0]);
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
                                $("#retry_default_card_modal").modal('toggle');
                                setTimeout(function () {
                                    window.location.href = SITE_URL + 'retry-payment';
                                }, 200);

                            } else if ($.trim(data) == "FALSE") {
                                $(".error").addClass('hide');
                                $(".card_error").removeClass('hide');
                                /*setTimeout(function () {
                                 $(".card_error").addClass('hide');
                                 }, 4000);*/
                            }
                            $(".retry-loader").addClass('hide');
                            $('#retry_default_card_submit_btn').removeAttr('disabled');
                            $('#retry_default_card_submit_btn').text('Save');
                        }
                    });
                }
            } else if (result.error) {
                $(".error").removeClass('hide');
                $(".retry-loader").addClass('hide');
                $('#retry_default_card_submit_btn').removeAttr('disabled').text('Save');
                errorElement.textContent = result.error.message;
                errorElement.classList.add('visible');
            }
        }

        $(document).on('click', '#retry_default_card_submit_btn', function (e) {
            var flag = 0;
            var card_name = $('#retry_default_name_on_card').val();
            var zipcode = $('#default_postal-code').val();
            var successElement = document.querySelector('.success');
            var errorElement = document.querySelector('.error');
            successElement.classList.remove('visible');
            errorElement.classList.remove('visible');
            if (!card_name.match(/^[ A-Za-z0-9]+$/)) {
                $(document).find('#default_name_on_card').attr('style', 'border-bottom:solid 1px #eb1c26!important');
                flag = 1;
            }
            if (flag == 0) {
                $('#default_name_on_card').removeAttr('style');
                $(".retry-loader").removeClass('hide');
                $(this).attr("disabled", true).text('Saving...');
                e.preventDefault();
                defaulstripe.createToken(defaultCardNumberElement, {name: card_name}).then(retryOutcome);
            } else {
                $(".error").removeClass('hide');
                $(".retry-loader").addClass('hide');
                $('#retry_default_card_submit_btn').removeAttr('disabled').text('Save');
                errorElement.textContent = 'Please fill in the fields';
                errorElement.classList.add('visible');
                defaulstripe.createToken(defaultCardNumberElement, {name: card_name})
                        .then(function (result) {
                            if (result.error) {
                                return false;
                            }
                        });
            }

        });
    });
</script>


