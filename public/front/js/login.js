
$(document).ready(function ($) {
	setTimeout(function () {
		$(".alert-success").fadeOut(3000);
	}, 4000);
	
	$('#signupFrm').submit(function () {
		if (form_valid('#signupFrm')) {
			
			var rcres = grecaptcha.getResponse();
			if(rcres.length) {
				return true;

			} else {
				if($('.recaptcha-row').find('.help-block-error').length == 0) {
					$('.recaptcha-row').append('<span class="help-block help-block-error">Please ensure that you are a human! </span>')
				} else {
					$('.recaptcha-row').find('.help-block-error').show();
				}

				return false;
			}
			
		}
		return false;
	});

	$('#loginFrm').submit(function () {
		if (form_valid('#loginFrm')) {
			return true;
		}
		return false;
	});

	$('#forgotPasswordFrm').submit(function () {
		if (form_valid('#forgotPasswordFrm')) {
			return true;
		}
		return false;
	});
	
});