var err_element = 'span';
var err_class = 'help-block-error';
var swipe_status = 0;
var parse_status = 0;
var keycode = 0;
$(document).ready(function () {

// Install input filters.
    $('input.digits').inputFilter(function (value) {
        return /^\d*$/.test(value);
    });
    $('input.number').inputFilter(function (value) {
        return /^-?\d*[.]?\d*$/.test(value);
    });
    $('.select').on("select2:open", function (event) {
        var Form = $(this).closest("form").attr('id');
        var id = this.id;
        var current_obj = $(this);
        var field_value = $.trim(current_obj.val());
        var placeholder = '';
        if ($(this).hasClass('ignore_required_onfocus'))
        {
            return true;
        }
        current_obj.closest('div.form-group').removeClass('has-error');
        current_obj.parents('.form-group').find('.' + err_class).remove();

    })
    $('input:radio').click(function (event) {
        $(this).trigger("blur");
    });
    $('input:checkbox').click(function (event) {
        if ($(this).attr('groupid') == 'order_type' || $(this).attr('groupid') == 'order_status' || $(this).attr('groupid') == 'order_report_type') {
            if ($('input[groupid="' + $(this).attr('groupid') + '"]:checked').length >= 1)
            {
                $("#" + $(this).attr('groupid') + '_error').remove();
            }
        }

    });
    $('select').change(function (event) {
        $(this).trigger("blur");
    });
    $('input.maxlengthdecimal').keypress(function (event) {
        var current_obj = $(this);
        var field_value = $.trim(current_obj.val());
        var placeholder = '';
        var attr_obj = current_obj.attr('maxlengthdecimal');
        var temp = 1;
        if (typeof attr_obj !== typeof undefined && attr_obj !== false && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var num = parseFloat($(this).val());
            var cleanNum = num.toFixed(attr_obj - temp);
            if (num / cleanNum < 1) {
                return false;
            }
        }
    });
    $('input,select,textarea').on('blur', function (event) {
        var Form = $(this).closest("form").attr('id');
        var id = this.id;
        var current_obj = $(this);
        var field_value = $.trim(current_obj.val());
        var placeholder = '';
        if ($(this).hasClass('ignore_required_onfocus'))
        {
            return true;
        }
        current_obj.closest('div.form-group').removeClass('has-error');
        if (current_obj.hasClass('form-input-styled')) {
            current_obj.parents('.uniform-uploader').next('.' + err_class).remove();
        } else {
            current_obj.next('.' + err_class).remove();
        }
        if (current_obj.attr('placeholder') !== undefined) {
            placeholder = current_obj.attr('placeholder');
        }

        if ($(this).hasClass('required-report')) {
            var err_element_start = '<' + err_element + ' id="' + $(this).attr('groupid') + '_error" class="help-block ' + err_class + '">';
            var err_element_end = '.</' + err_element + '>';
        } else {
            var err_element_start = '<' + err_element + ' id="' + this.id + '_error" class="help-block ' + err_class + '">';
            var err_element_end = '.</' + err_element + '>';
        }
        var error_msg = '';
        flag = true;
        if (field_value.length > 1) {
            if (current_obj.hasClass('email') && field_value != "" && field_value !== undefined && field_value != placeholder) {
                var pattern = new RegExp(/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/igm);
                if (!pattern.test(field_value)) {
                    error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                    flag = false;
                }
            }
        }

        if (current_obj.hasClass('url') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = new RegExp(/((([A-Za-z]{3,9}:(?:\/\/)?)(?:[-;:&=\+\$,\w]+@)?[A-Za-z0-9.-]+|(?:www.|[-;:&=\+\$,\w]+@)[A-Za-z0-9.-]+)((?:\/[\+~%\/.\w-_]*)?\??(?:[-\+=&;%@.\w_]*)#?(?:[\w]*))?)/);
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid URL';
                flag = false;
            }
        }

        if (current_obj.hasClass('digits') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!(field_value.match(/^\d+$/))) {
                error_msg = 'Please enter valid digits';
                flag = false;
            }
        }

        if (current_obj.hasClass('number') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!(field_value.match(/^-?(?:\d+|\d{1,3}(?:,\d{3})+)(?:\.\d+)?$/))) {
                error_msg = 'Please enter valid number';
                flag = false;
            }

        }
        if (current_obj.hasClass("alphanumeric") && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!field_value.match(/^[A-Za-z0-9]+$/)) {
                error_msg = "Please enter valid " + placeholder.toLowerCase();
                flag = false;
            }
        }
        if (current_obj.hasClass("alphanumericspace") && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if ($(this)['0'].tagName !== undefined && $(this)['0'].tagName == 'TEXTAREA') {
                if (!field_value.match(/^[A-Za-z0-9 ]+$/)) {
                    error_msg = "Please enter valid comment";
                    flag = false;
                }
            } else {
                if (!field_value.match(/^[A-Za-z0-9 ]+$/)) {
                    error_msg = "Please enter valid " + placeholder.toLowerCase();
                    flag = false;
                }
            }
        }

        if (current_obj.hasClass("email_ids") && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!field_value.match(/^^(([a-zA-Z0-9_\-\.]+)@([a-zA-Z0-9_\-\.]+)\.([a-zA-Z]{2,5}){1,25})+([,.](([a-zA-Z0-9_\-\.]+)@([a-zA-Z0-9_\-\.]+)\.([a-zA-Z]{2,5}){1,25})+)*$/)) {
                error_msg = "Please enter valid " + placeholder.toLowerCase() + ". Email address should be seprated by comma(,) only.";
                flag = false
            }
        }
        if (current_obj.hasClass('percentage') && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (!(field_value.match(/^(^(100{1,1}$)|^(100{1,1}\.[0]+?$))|(^([0]*\d{0,2}$)|^([0]*\d{0,2}\.(([0][1-9]{1,1}[0]*)|([1-9]{1,1}[0]*)|([0]*)|([1-9]{1,2}[0]*)))$)$/))) {
                error_msg = 'Please enter valid percentage amount';
                flag = false;
            }

            /*var x = parseFloat(field_value);
             if (isNaN(x) || x < 0 || x > 100) {
             error_msg = 'Please enter valid percentage amount';
             flag = false;
             }*/
        }

        if (current_obj.hasClass('max-value') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (parseFloat(field_value) > parseFloat(current_obj.attr('max-value'))) {
                error_msg = 'Amount must be less than or equal to max purchase price';
                flag = false;
            }
        }
        if (current_obj.hasClass('max-value-Dimensions') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (parseFloat(field_value) > parseFloat(current_obj.attr('max-value'))) {
                error_msg = 'Dimensions  must be less than or equal to ' + $(this).attr('max-value');
                flag = false;
            }
        }

        var attr_obj = current_obj.attr('payoff-max-value');
        if (typeof attr_obj !== typeof undefined && attr_obj !== false && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (parseFloat(field_value) > parseFloat(current_obj.attr('payoff-max-value'))) {
                error_msg = 'Amount must be less than or equal to total balance owed';
                flag = false;
            }
        }

        var attr_obj = current_obj.attr('maxlength');
        if (typeof attr_obj !== typeof undefined && attr_obj !== false && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (field_value.length > attr_obj) {
                error_msg = 'Maximum characters length is ' + attr_obj + '.';
                flag = false;
            }
        }

        var attr_obj = current_obj.attr('zout-max-value');
        if (typeof attr_obj !== typeof undefined && attr_obj !== false && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (parseFloat(field_value) > parseFloat(current_obj.attr('zout-max-value'))) {
                error_msg = 'Amount must be less than or equal to Count';
                flag = false;
            }
        }
        var attr_obj = current_obj.attr('card_balance-min-value');
        if (typeof attr_obj !== typeof undefined && attr_obj !== false && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (parseFloat(field_value) > parseFloat(current_obj.attr('card_balance-min-value'))) {
                error_msg = 'Amount must be less than or equal to ' + parseFloat(current_obj.attr('card_balance-min-value')) + " (Brand/Customer FV limit)";
                flag = false;
            }
        }


        if ($(this).hasClass('max') && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (parseFloat($("#payout_min").val()) > parseFloat($("#payout_max").val())) {
                error_msg = 'payout max value must be greater than payout min value';
                flag = false;
            }
        }
        if (this.id == 'payout_min' && $(this).hasClass('required') && $(this).hasClass('number')) {
            if ($("#payout_min").val() == 0) {
                error_msg = 'payout min value must be greater than 0';
                flag = false;
            }

        }
        if ($(this).hasClass('max_date') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var startDate = new Date($('#d_start_date').val());
            var endDate = new Date($('#d_end_date').val());
            if (startDate > endDate) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
        }

        if ($(this).hasClass('max_date_end') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var startDate = new Date($('#startdate').val());
            var endDate = new Date($('#enddate').val());
            if (startDate > endDate) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
        }
        if ($(this).hasClass('max_dates') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var startDate = new Date($('#d_start_date0').val());
            var endDate = new Date($('#d_end_date0').val());
            if (startDate > endDate) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
            var startDate1 = new Date($('#d_start_date1').val());
            var endDate1 = new Date($('#d_end_date1').val());
            if (startDate1 > endDate1) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
            var startDate2 = new Date($('#d_start_date2').val());
            var endDate2 = new Date($('#d_end_date2').val());
            if (startDate2 > endDate2) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
            var startDate3 = new Date($('#d_start_date3').val());
            var endDate3 = new Date($('#d_end_date3').val());
            if (startDate3 > endDate3) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
        }

        if (this.id == 'expiry_date_information') {
            if ($("#expiry_date_information").val().length = 5) {
                var tmp = $("#expiry_date_information").val().split('/');
                if (tmp.length > 1) {
                    if (tmp[0].indexOf("_") > -1 || tmp[1].indexOf("_") > -1) {
                        error_msg = 'Please Enter valid date';
                        flag = false;
                    }
                }
            }
        }
        if (this.id == 'payout_max' && $(this).hasClass('required') && $(this).hasClass('number')) {

            if ($("#payout_max").val() == 0) {
                error_msg = 'payout max value must be greater than 0';
                flag = false;
            }
        }
        if (this.id == 'fraud_new' && $(this).hasClass('required') && $(this).hasClass('number')) {
            var current_balance = $('#current_balance').val();
            var fraud_balance = $('#fraud_new').val();
            if (parseFloat(fraud_balance) >= parseFloat(current_balance)) {
                error_msg = 'Amount must be less than card balance';
                flag = false;
            }

        }

        if (current_obj.hasClass('validate_zip') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!(field_value.match(/^[a-z][0-9][a-z]\-s*?[0-9][a-z][0-9]$/i) || field_value.match(/^[a-z][0-9][a-z]\s*?[0-9][a-z][0-9]$/i))) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }

        if (current_obj.hasClass('validate_creditcard') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = new RegExp(/^\d{15,16}$/);
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }

        if (current_obj.hasClass('validate_month') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var re = /^[0-9]{1,2}$/;
            if (!re.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }
        if (current_obj.hasClass('validate_current_year') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var re = /^[0-9]{4}$/;
            var currentYear = (new Date).getFullYear();
            if (!re.test(field_value) || parseInt(field_value) < parseInt(currentYear)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }
        if (current_obj.hasClass('validate_year') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var re = /^[0-9]{4}$/;
            if (!re.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }
        if (current_obj.hasClass('validate_cvccode') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var re = /^[0-9]{3}$/;
            if (!re.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }



        if (field_value != "" && current_obj.attr('equalTo') !== undefined) {
            if (field_value != 'Confirm Password' && $.trim($("#" + current_obj.attr('equalTo')).val()) != field_value) {
                error_msg = 'Password does not match';
                flag = false;
            }
        }

        if (current_obj.hasClass('color-hex') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = /^(#)?([0-9a-fA-F]{3})([0-9a-fA-F]{3})?$/;
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid color';
                flag = false;
            }
        }

        /* if(current_obj.hasClass('validate_password') && current_obj.val() !='' && field_value !== undefined && field_value != placeholder ) {
         // var re = /[a-zA-Z0-9\!\@\#\$\.\%\^\&\*\(\)\_\\ \+]{6,}/;
         var re = /^(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[!@#\$.%\^&\*])(?=.{6,})/;
         if(!re.test(field_value)){
         error_msg = 'Password pattern does not match.';
         flag = false;
         }
         
         } */

        if (current_obj.hasClass('validate_zero') && current_obj.val() != '' && field_value !== undefined && field_value != placeholder) {
            if (field_value < 1) {
                error_msg = 'Must be greater than 0';
                flag = false;
            }
        }

        if (current_obj.hasClass('validate_social_secutiry') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var re = /[a-zA-Z0-9\!\@\#\$\.\%\^\&\*\(\)\_\+]{9,}/;
            if (!re.test(field_value)) {
                error_msg = 'Invalid social security number';
                flag = false;
            }
        }

        var attr_obj = current_obj.attr('zout-max-value');
        if (typeof attr_obj !== typeof undefined && attr_obj !== false && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (parseFloat(field_value) > parseFloat(current_obj.attr('zout-max-value'))) {
                error_msg = 'Amount must be less than or equal to Count';
                flag = false;
            }
        }

        if (current_obj.hasClass('features_name') && current_obj.attr('class').indexOf("duplicate-name-error") >= 0) {
            flag = false;
            error_msg = 'Name already exist';
        }

        if (current_obj.hasClass('code') && current_obj.attr('class').indexOf("duplicate-code-error") >= 0) {
            flag = false;
            error_msg = 'Coupon Code already exist';
        }

        if (this.id == 'error_msgs' && $('#error_msgs').hasClass('required')) {
            flag = false;
            error_msg = 'Please upload image';
        }
        if (current_obj.hasClass('unique') && current_obj.attr('class').indexOf("duplicate-error") >= 0 && field_value != "" && field_value !== undefined && field_value != placeholder) {
            flag = false;
            error_msg = ucfirst(placeholder) + ' already exist';
        }

        if (current_obj.hasClass('phone') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = /^[0-9()\s]+$/; //space and 0-9 number allow
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid phone';
                flag = false;
            }
        }
        if (this.id == 'birthdate' && $('#birthdate').val() != "") {
            var dob = new Date($('#birthdate').val());
            var today = new Date();
            if (dob.getFullYear() >= today.getFullYear() - 18)
            {
                error_msg = 'Date of Birth must be greater than 18 years';
                flag = false;
            }

        }
        if (this.id == 'date_of_birth' && $('#date_of_birth').val() != "") {
            var age = 18;
            var mydate = new Date($('#date_of_birth').val());
            var currdate = new Date();
            var setDate = new Date();
            setDate.setFullYear(mydate.getFullYear() + age, mydate.getMonth(), mydate.getDate());
            if ((currdate - setDate) <= 0) {
                error_msg = 'Date of Birth must be greater than 18 years';
                flag = false;
            }

        }
        if (this.id == 'f_payout_percentage' && $('#f_payout_percentage').val() != "") {
            var payout = $('#f_payout_percentage').val();
            if (payout <= 0 || payout <= "0.00")
            {
                error_msg = 'Payout Percentage must be greater than 0';
                flag = false;
            }

        }

        if (current_obj.hasClass('check-url-char') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = new RegExp(/[a-zA-Z0-9-]/g);
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid text';
                flag = false;
            }
        }

        if (current_obj.hasClass('page_url') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = new RegExp(/^[A-Za-z0-9_-]+$/);
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLocaleLowerCase();
                flag = false;
            }
        }

        if (current_obj.hasClass('check-youtube-vimeo-url') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = new RegExp(/^https:\/\/(?:.*?)\.?(youtube|vimeo)\.com\/(watch\?[^#]*v=(\w+)|(\d+)).+$/);
            var pattern_2 = new RegExp(/https?:\/\/(?:www\.|player\.)?vimeo.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)(?:$|\/|\?)/);
            if (!pattern.test(field_value) && !pattern_2.test(field_value)) {
                error_msg = 'Please enter only youtube or vimeo url';
                flag = false;
            }
        }

        if (current_obj.hasClass('required') && (field_value == "" || field_value == undefined || field_value == placeholder))
        {
            if (current_obj['0'].tagName !== undefined && current_obj['0'].tagName == 'SELECT') {
                error_msg = 'Please select ' + placeholder.toLowerCase();
            } else if (current_obj.attr('type') !== undefined && current_obj.attr('type') == 'hidden') {
                error_msg = 'Please select ' + placeholder.toLowerCase();
            } else if (current_obj.attr('type') !== undefined && current_obj.attr('type') == 'select') {
                error_msg = 'Please upload file';
            } else {
                if (field_value.length >= 1) {
                    if (placeholder.toLowerCase() != '' && placeholder.toLowerCase() !== undefined) {
                        error_msg = 'Please enter ' + placeholder.toLowerCase();
                    }
                }
                //console.log(error_msg);
            }
            flag = false;
        }
        if (current_obj.hasClass('required-least-one') && current_obj.attr('groupid') != "" && current_obj.attr('groupid') != undefined) {
            if ($('input[groupid="' + current_obj.attr('groupid') + '"]:checked').length < 1)
            {
                error_msg = 'Please select any option';
                flag = false;
            }
        }
        if (current_obj.hasClass('required-one') && current_obj.attr('groupid') != "" && current_obj.attr('groupid') != undefined) {
            flag = false;
            error_msg = 'Please fill any one ' + current_obj.attr('groupid') + ' value';
            $('input[groupid="' + current_obj.attr('groupid') + '"]').each(function () {
                if ($(this).val() != '')
                {
                    error_msg = '';
                    flag = true;
                }
            });
        }

        if (!flag && error_msg != '') {
            $('input.required-one[groupid="' + current_obj.attr('groupid') + '"]').parents('div.form-col').find("." + err_class).remove();
            error_msg = err_element_start + error_msg + err_element_end;
            //$("#"+id+"_error").html(error_msg);
            current_obj.closest('div.form-group').addClass('has-error');
            if (current_obj.hasClass('ckeditor')) {
                current_obj.next('div').after(error_msg);
            } else if (current_obj.hasClass('error-next')) {
                current_obj.parent().parent().find('.help-block-error').remove();
                current_obj.parent().after(error_msg);
            } else if (current_obj.hasClass('listing_type')) {
                current_obj.next('div').after(error_msg);
            } else if (current_obj.hasClass('text_area')) {
                current_obj.after(error_msg);
            } else if (current_obj['0'].tagName !== undefined && current_obj['0'].tagName == 'TEXTAREA') {
                $("#" + current_obj['0'].id).next('small').next("span").remove()
                current_obj.next('small').after(error_msg);
            } else if (current_obj.hasClass('required-one')) {
                $('input[groupid="' + current_obj.attr('groupid') + '"]').parents('div.form-col').append(error_msg);
            } else if (current_obj.hasClass('form-input-styled')) {
                current_obj.parent().after(error_msg);
            } else {
                current_obj.after(error_msg);
            }

            if (current_obj.closest('form').find('.has-error').length > 0)
            {
                current_obj.closest('form').find('.alert-danger').show();
                current_obj.closest('form').find('.override-error').hide();
                current_obj.closest('form').find('.error-contain').hide();
            } else {
                current_obj.closest('form').find('.alert-danger').hide();
            }
        } else {
            $('input.required-one[groupid="' + current_obj.attr('groupid') + '"]').parents('div.form-col').find("." + err_class).remove();
            var this_error_obj = current_obj.next("." + err_class);
            this_error_obj.closest('div.form-group').removeClass('has-error');
            this_error_obj.remove();
            var error_id = $('input[name^="' + this.name + '"]').attr('id');
            if (this.name.indexOf('[]') == -1) {
                $('#' + error_id + '_error').remove();
                $('#' + this.name + '_error').remove();
            } else {
                $('#' + error_id + '_error').remove();
            }
            if ($("#div_validation_msg").is(':empty'))
            {
                $("#div_validation_msg").hide();
            }

            if (current_obj.closest('form').find('.has-error').length > 0)
            {
                current_obj.closest('form').find('.alert-danger').show();
                current_obj.closest('form').find('.override-error').hide();
                current_obj.closest('form').find('.error-contain').hide();
            } else {
                current_obj.closest('form').find('.alert-danger').hide();
            }
        }
        return flag;
    });
});
//this function will automaticall append the error msg to next to field
//err_container: If err_container is set, than append all messages to the error container(err_container) element
function form_valid(form, err_container) {
    var flag = true;
    var is_check = false;
    //setTimeout(function(){
    err_container = typeof err_container !== 'undefined' ? err_container : '';
    if (err_container != '') {
        $(err_container).html('');
    }

    $("." + err_class).closest('div.form-group').removeClass('has-error');
    $("." + err_class).remove();
    $(form).find('input,select,textarea,radio,checkbox').each(function () {

        var field_value = $.trim($(this).val());
        var placeholder = '';
        if ($(this).attr('placeholder') !== undefined) {
            placeholder = $(this).attr('placeholder');
        }
        if (this.id == 'error_msgs' && $('#error_msgs').hasClass('required')) {
            flag = false;
            error_msg = 'Please upload image';
        }

        if ($(this).hasClass('required-report')) {
            var err_element_start = '<' + err_element + ' id="' + $(this).attr('groupid') + '_error" class="help-block ' + err_class + '">';
            var err_element_end = '.</' + err_element + '>';
        } else {
            var err_element_start = '<' + err_element + ' id="' + this.id + '_error" class="help-block ' + err_class + '">';
            var err_element_end = '.</' + err_element + '>';
        }
        var error_msg = '';
        if ($(this).hasClass('email') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = new RegExp(/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/igm);
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }

        if ($(this).hasClass('url') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = new RegExp(/((([A-Za-z]{3,9}:(?:\/\/)?)(?:[-;:&=\+\$,\w]+@)?[A-Za-z0-9.-]+|(?:www.|[-;:&=\+\$,\w]+@)[A-Za-z0-9.-]+)((?:\/[\+~%\/.\w-_]*)?\??(?:[-\+=&;%@.\w_]*)#?(?:[\w]*))?)/);
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid URL';
                flag = false;
            }
        }
        if (this.id == 'birthdate' && $('#birthdate').val() != "") {
            var dob = new Date($('#birthdate').val());
            var today = new Date();
            if (dob.getFullYear() >= today.getFullYear() - 18)
            {
                error_msg = 'Date of Birth must be greater than 18 years';
                flag = false;
            }

        }
        if (this.id == 'date_of_birth' && $('#date_of_birth').val() != "") {
            var age = 18;
            var mydate = new Date($('#date_of_birth').val());
            var currdate = new Date();
            var setDate = new Date();
            setDate.setFullYear(mydate.getFullYear() + age, mydate.getMonth(), mydate.getDate());
            if ((currdate - setDate) <= 0) {
                error_msg = 'Date of Birth must be greater than 18 years';
                flag = false;
            }
        }
        if (this.id == 'f_payout_percentage' && $('#f_payout_percentage').val() != "") {
            var payout = $('#f_payout_percentage').val();
            if (payout <= "0" || payout <= "0.00")
            {
                error_msg = 'Payout Percentage must be greater than 0';
                flag = false;
            }

        }
        if (this.id == 'fraud_new' && $(this).hasClass('required') && $(this).hasClass('number')) {
            var current_balance = $('#current_balance').val();
            var fraud_balance = $('#fraud_new').val();
            if (parseFloat(fraud_balance) >= parseFloat(current_balance)) {
                error_msg = 'Amount must be less than card balance';
                flag = false;
            }
        }
        if ($(this).hasClass('digits') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!(field_value.match(/^\d+$/))) {
                error_msg = 'Please enter valid digits';
                flag = false;
            }
        }
        if ($(this).hasClass("alphanumeric") && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!field_value.match(/^[A-Za-z0-9]+$/)) {
                error_msg = "Please enter valid " + placeholder.toLowerCase();
                flag = false;
            }
        }
        if ($(this).hasClass("alphanumericspace") && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if ($(this)['0'].tagName !== undefined && $(this)['0'].tagName == 'TEXTAREA') {
                var iChars = "<>";
                for (var i = 0; i < field_value.length; i++) {
                    if (iChars.indexOf(field_value.charAt(i)) != -1) {
                        error_msg = "Please enter valid comment";
                        flag = false;
                    }
                }
            } else {
                if (!field_value.match(/^[ A-Za-z0-9]+$/)) {
                    error_msg = "Please enter valid " + placeholder.toLowerCase();
                    flag = false;
                }
            }
        }
        if ($(this).hasClass("email_ids") && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!field_value.match(/^^(([a-zA-Z0-9_\-\.]+)@([a-zA-Z0-9_\-\.]+)\.([a-zA-Z]{2,5}){1,25})+([,.](([a-zA-Z0-9_\-\.]+)@([a-zA-Z0-9_\-\.]+)\.([a-zA-Z]{2,5}){1,25})+)*$/)) {
                error_msg = "Please enter valid " + placeholder.toLowerCase() + ". Email address should be seprated by comma(,) only.";
                flag = false;
            }
        }
        if ($(this).hasClass('percentage') && field_value != "" && field_value !== undefined && field_value != placeholder) {

            var x = parseFloat(field_value);
            if (isNaN(x) || x < 0 || x > 100) {
                error_msg = 'Please enter valid percentage amount';
                flag = false;
            }
        }

        if ($(this).hasClass('max-value') && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (parseFloat(field_value) > parseFloat($(this).attr('max-value'))) {
                error_msg = 'Amount must be less than or equal to max purchase price';
                flag = false;
            }
        }

        if ($(this).hasClass('max-value-Dimensions') && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (parseFloat(field_value) > parseFloat($(this).attr('max-value'))) {
                error_msg = 'Dimensions  must be less than or equal to ' + $(this).attr('max-value');
                flag = false;
            }
        }

        var attr_obj = $(this).attr('payoff-max-value');
        if (typeof attr_obj !== typeof undefined && attr_obj !== false && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (parseFloat(field_value) > parseFloat($(this).attr('payoff-max-value'))) {
                error_msg = 'Amount must be less than or equal to total balance owed';
                flag = false;
            }
        }

        var attr_obj = $(this).attr('card_balance-min-value');
        if (typeof attr_obj !== typeof undefined && attr_obj !== false && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (parseFloat(field_value) > parseFloat($(this).attr('card_balance-min-value'))) {
                error_msg = 'Amount must be less than or equal to ' + $(this).attr('card_balance-min-value') + " (Brand FV limit)";
                flag = false;
            }
        }

        var attr_obj = $(this).attr('maxlength');
        if (typeof attr_obj !== typeof undefined && attr_obj !== false && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if (field_value.length > attr_obj) {
                error_msg = 'Maximum characters length is ' + attr_obj + '.';
                flag = false;
            }
        }

        if ($(this).hasClass('seo_url') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!(field_value.match(/^[A-Za-z0-9_-]+$/))) {
                error_msg = 'Please enter valid seo url';
                flag = false;
            }
        }

        if ($(this).hasClass('number') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!(field_value.match(/^-?(?:\d+|\d{1,3}(?:,\d{3})+)(?:\.\d+)?$/))) {
                error_msg = 'Please enter valid number';
                flag = false;
            }

        }
        if ($(this).hasClass('max') && field_value != "" && field_value !== undefined && field_value != placeholder) {

            if ($("#payout_min").val() > $("#payout_max").val()) {
                error_msg = 'payout max value must be greater than payout min value';
                flag = false;
            }
        }
        if (this.id == 'payout_min' && $(this).hasClass('required') && $(this).hasClass('number')) {
            if ($("#payout_min").val() == 0) {
                error_msg = 'payout min value must be greater than 0';
                flag = false;
            }

        }
        if (this.id == 'payout_max' && $(this).hasClass('required') && $(this).hasClass('number')) {

            if ($("#payout_max").val() == 0) {
                error_msg = 'payout max value must be greater than 0';
                flag = false;
            }
        }

        if ($(this).hasClass('check-youtube-vimeo-url') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!(field_value.match(/^https:\/\/(?:.*?)\.?(youtube|vimeo)\.com\/(watch\?[^#]*v=(\w+)|(\d+)).+$/)) && !(field_value.match(/https?:\/\/(?:www\.|player\.)?vimeo.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)(?:$|\/|\?)/))) {
                error_msg = 'Please enter only youtube or vimeo url';
                flag = false;
            }
        }
        if ($(this).hasClass('validate_zip') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            if (!(field_value.match(/^[a-z][0-9][a-z]\-s*?[0-9][a-z][0-9]$/i) || field_value.match(/^[a-z][0-9][a-z]\s*?[0-9][a-z][0-9]$/i))) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }

        if ($(this).hasClass('validate_creditcard') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = new RegExp(/^\d{15,16}$/);
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }


        if ($(this).hasClass('validate_month') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var re = /^[0-9]{1,2}$/;
            if (!re.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }
        if ($(this).hasClass('validate_current_year') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var re = /^[0-9]{4}$/;
            var currentYear = (new Date).getFullYear();
            if (!re.test(field_value) || parseInt(field_value) < parseInt(currentYear)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }
        if ($(this).hasClass('validate_year') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var re = /^[0-9]{4}$/;
            if (!re.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }
        if ($(this).hasClass('validate_cvccode') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var re = /^[0-9]{3}$/;
            if (!re.test(field_value)) {
                error_msg = 'Please enter valid ' + placeholder.toLowerCase();
                flag = false;
            }
        }

        if ($(this).attr('equalTo') !== undefined) {
            if (field_value != 'Confirm Password' && $.trim($("#" + $(this).attr("equalTo")).val()) != field_value) {
                error_msg = 'Password does not match';
                flag = false;
            }
        }

        if ($(this).hasClass('features_name') && $(this).attr('class').indexOf("duplicate-name-error") >= 0) {
            flag = false;
            error_msg = 'Name already exist';
        }

        if ($(this).hasClass('code') && $(this).attr('class').indexOf("duplicate-code-error") >= 0) {
            flag = false;
            error_msg = 'Coupon Code already exist';
        }

        if ($(this).hasClass('unique') && $(this).attr('class').indexOf("duplicate-error") >= 0 && field_value != "" && field_value !== undefined && field_value != placeholder) {
            error_msg = ucfirst(placeholder) + ' already exist';
            flag = false;
        }
        if ($(this).hasClass('max_date') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var startDate = Date.parse($('#d_start_date').val());
            var endDate = Date.parse($('#d_end_date').val());
            if (startDate >= endDate) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
        }
        if ($(this).hasClass('max_date_end') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var startDate = new Date($('#startdate').val());
            var endDate = new Date($('#enddate').val());
            if (startDate > endDate) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
        }

        if ($(this).hasClass('max_dates') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var startDate = new Date($('#d_start_date0').val());
            var endDate = new Date($('#d_end_date0').val());
            if (startDate > endDate) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
            var startDate1 = new Date($('#d_start_date1').val());
            var endDate1 = new Date($('#d_end_date1').val());
            if (startDate1 > endDate1) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
            var startDate2 = new Date($('#d_start_date2').val());
            var endDate2 = new Date($('#d_end_date2').val());
            if (startDate2 > endDate2) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
            var startDate3 = new Date($('#d_start_date3').val());
            var endDate3 = new Date($('#d_end_date3').val());
            if (startDate3 > endDate3) {
                error_msg = 'End date must be greater than Start date';
                flag = false;
            }
        }
        if (this.id == 'expiry_date_information') {
            if ($("#expiry_date_information").val().length = 5) {
                var tmp = $("#expiry_date_information").val().split('/');
                if (tmp.length > 1) {
                    if (tmp[0].indexOf("_") > -1 || tmp[1].indexOf("_") > -1) {
                        error_msg = 'Please Enter valid date';
                        flag = false;
                    }
                }
            }
        }

        if ($(this).hasClass('check-url-char') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = new RegExp(/[a-zA-Z0-9-]/g);
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid text';
                flag = false;
            }
        }
        if ($(this).hasClass('phone') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = /^[0-9()\s]+$/; //space and 0-9 number allow
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid phone';
                flag = false;
            }
        }

        if ($(this).hasClass('color-hex') && field_value != "" && field_value !== undefined && field_value != placeholder) {
            var pattern = /^(#)?([0-9a-fA-F]{3})([0-9a-fA-F]{3})?$/;
            if (!pattern.test(field_value)) {
                error_msg = 'Please enter valid color';
                flag = false;
            }
        }

        if ($(this).hasClass('ckeditor')) {
            if (this.id == 'CkEditor') {
                $(this).val(CKEDITOR.instances.CkEditor.getData());
                field_value = $(this).val();
            }
        }

        if ($(this).hasClass('required') && $(this).attr('type') == 'radio') {
            if ($(this)['0'].name !== undefined && ($(this)['0'].name == 'e_design_type' || $(this)['0'].name == 'v_application' || $(this)['0'].name == 'v_turnaround' || $(this)['0'].name == 'e_include_background_color' || $(this)['0'].name == 'v_printing_process' || $(this)['0'].name == 'v_applique' || ($(this)['0'].name == 'v_applique_value' && !$(this).parents().parents().parents().hasClass('hide')))) {
                //console.log($(this)['0'].name);
                if ($('input[type=radio][name=' + $(this)['0'].name + ']:checked').length == 0) {
                    error_msg = 'Please select ' + $(this).attr('placeholder');
                    flag = false;
                }
            }
        }

        if ($(this).hasClass('file_extension') && $(this).attr('type') == 'file') {
            var re = /(\.jpg|\.jpeg|\.gif|\.png|\.10o|\.ai|\.amt42|\.art|\.art42|\.cnd|\.csd|\.dat|\.doc|\.docx|\.dsb|\.dst|\.emb|\.eps|\.esl|\.ess|\.exp|\.hus|\.jef|\.ksm|\.mjd|\.ngs|\.ofm|\.pcd|\.pcq|\.pcs|\.pdf|\.pec|\.pes|\.png|\.sas|\.svg|\.sew)$/i;
            for (var i = 0; i < $(this).get(0).files.length; ++i) {
                var file = $(this).get(0).files[i].name;
                if (!re.exec(file)) {
                    error_msg = "Please upload valid design";
                    flag = false;
                }
            }
        }

        if ($(this).hasClass('required') && (field_value == "" || field_value == undefined || field_value == placeholder)) {
            if ($(this)['0'].tagName !== undefined && $(this)['0'].tagName == 'SELECT') {
                if ($(this)['0'].name !== undefined && $(this)['0'].name == 'e_dimensions_type') {
                    error_msg = 'Please select design type';
                } else if ($(this)['0'].name !== undefined && $(this)['0'].name == 'e_design_type') {
                    error_msg = 'Please select design type';
                } else if ($(this)['0'].name !== undefined && $(this)['0'].name == 'e_include_background_color') {
                    error_msg = 'Please select background color';
                } else if ($(this)['0'].name !== undefined && $(this)['0'].name == 'v_turnaround') {
                    error_msg = 'Please select turnaround';
                } else if ($(this)['0'].name !== undefined && $(this)['0'].name == 'v_application') {
                    error_msg = 'Please select application';
                } else if ($(this)['0'].name !== undefined && $(this)['0'].name == 'v_printing_process') {
                    error_msg = 'Please select printing process';
                } else if ($(this)['0'].name !== undefined && $(this)['0'].name == 'v_stitch') {
                    error_msg = 'Please select stitch';
                } else if ($(this)['0'].name !== undefined && $(this)['0'].name == 'd_dimensions_type') {
                    error_msg = 'Please select dimention type';
                } else if ($(this)['0'].name !== undefined && $(this)['0'].name == 'v_applique') {
                    error_msg = 'Please select applique';
                } else if ($(this)['0'].name !== undefined && $(this)['0'].name == 'v_applique_value' && $(this).parents().hasClass('hide')) {
                    error_msg = 'Please select applique value';
                }
            } else if ($(this).attr('type') !== undefined && $(this).attr('type') == 'file') {
                error_msg = 'Please upload your design';
            } else if ($(this).attr('type') !== undefined && $(this).attr('type') == 'hidden') {
                error_msg = 'Please select ' + placeholder.toLowerCase();
            } else if ($(this)['0'].tagName !== undefined && $(this)['0'].tagName == 'INPUT') {
                if ($(this)['0'].name !== undefined && $(this)['0'].name == 'v_design_name') {
                    error_msg = 'Please enter design name';
                } else {
                    error_msg = 'Please enter ' + placeholder.toLowerCase();
                }
            } else if ($(this)['0'].tagName !== undefined && $(this)['0'].tagName == 'TEXTAREA') {
                error_msg = 'Please enter comment';
            } else if ($(this).hasClass('select_msg')) {
                error_msg = 'Please select ' + placeholder.toLowerCase();
            } else {
                error_msg = 'Please enter ' + placeholder.toLowerCase();
            }
            flag = false;
        }

        if ($(this).hasClass('required-least-one') && $(this).attr('groupid') != "" && $(this).attr('groupid') != undefined) {
            if ($('input[groupid="' + $(this).attr('groupid') + '"]:checked').length < 1)
            {
                error_msg = 'Please select any Checkbox.';
                flag = false;
                is_check = true;
            }
        }

        if ($(this).hasClass('required-report') && $(this).attr('groupid') != "" && $(this).attr('groupid') != undefined) {
            if ($('input[groupid="' + $(this).attr('groupid') + '"]:checked').length < 1)
            {
                error_msg = 'Please select any Checkbox.';
                flag = false;
                is_check = true;
            }
        }

        if ($(this).hasClass('required-one') && $(this).attr('groupid') != "" && $(this).attr('groupid') != undefined) {
            flag = false;
            error_msg = 'Please fill any one ' + $(this).attr('groupid') + ' value';
            $('input.required-one[groupid="' + $(this).attr('groupid') + '"]').each(function () {
                if ($(this).val() != '')
                {
                    error_msg = '';
                    flag = true;
                }
            });
        }

        if (!flag && error_msg != '') {
            $('input.required-one[groupid="' + $(this).attr('groupid') + '"]').parents('div.form-col').find("." + err_class).remove();
            error_msg = err_element_start + error_msg + err_element_end;
            if (err_container != '') {
                //$(err_container).append( error_msg );
                $(this).closest('div.form-group').addClass('has-error');
                if ($(this).hasClass('ckeditor')) {
                    $(this).next('div').after(error_msg);
                } else if ($(this).hasClass('listing_type')) {
                    $(this).next("div").after(error_msg);
                } else if ($(this).hasClass('tag_class')) {
                    $(this).next("div").after(error_msg);
                } else if ($(this).hasClass('front_reset')) {
                    $(this).parent('div').after(error_msg);
                } else if ($(this)['0'].tagName !== undefined && $(this)['0'].tagName == 'TEXTAREA') {
                    $(this).next('small').after(error_msg);
                } else if (is_check == true) {
                    $('.check_error').html('');
                    $('.check_error').append(error_msg);
                } else if ($(this).hasClass('text_area')) {
                    $(this).after(error_msg);
                } else if ($(this).hasClass('required-one')) {
                    $('input[groupid="' + $(this).attr('groupid') + '"]').parents('div.form-col').append(error_msg);
                } else if ($(this).hasClass('error-next')) {
                    $(this).next().after(error_msg);
                } else {
                    // $(this).after( error_msg );
                }
            } else {
                $('input.required-one[groupid="' + $(this).attr('groupid') + '"]').parents('.col-md-4').find("." + err_class).remove();
                if ($(this).hasClass('ckeditor')) {
                    $(this).next('div').after(error_msg);
                } else if ($(this).hasClass('listing_type')) {
                    $(this).next('div').after(error_msg);
                } else if ($(this).hasClass('required-one')) {
                    $('input[groupid="' + $(this).attr('groupid') + '"]').parents('.col-md-4').append(error_msg);
                } else if ($(this).hasClass('required-file')) {
                    $('input[groupid="' + $(this).attr('groupid') + '"]').parents('.v_design_div').parents('.file-input-div').append(err_element_start + "Please upload design file" + err_element_end);
                } else if ($(this).hasClass('required-report')) {
                    $($(this)).parents('.form-check-label').parents('.form-check').parents('.form-check-div').after(error_msg);
                } else {
                    if ($(this)['0'].tagName !== undefined && $(this)['0'].tagName == 'SELECT') {
                        $(this).siblings('.select2-container').find('span.select2-selection').addClass('has-error');
                        if ($(this)['0'].name !== undefined && ($(this)['0'].name == 'd_dimensions_type' || $(this)['0'].name == 'e_dimensions_type')) {
                            $(this).parent('.col-sm-4').append(error_msg);
                        } else {
                            $(this).parent('.text-area').append(error_msg);
                        }
                    } else if ($(this).attr('type') !== undefined && $(this).attr('type') == 'file') {
                        $(this).parents('div.file-caption-main').after(error_msg);
                    } else if ($(this).attr('type') !== undefined && $(this).attr('type') == 'radio') {
                        $(this).parents('.item').parents('.form-select-multiple').after(error_msg);
                    } else if (this.id == "month" || $(this).hasClass('error-next')) {
                        $(this).parent().after(error_msg);
                    } else if (this.id == "date")
                    {
                        $(this).next().after(error_msg);
                    } else if (this.id == "year")
                    {
                        $(this).next().after(error_msg);
                    } else if (this.id == "v_social_secutiry_number")
                    {
                        $(this).next().after(error_msg);
                    } else
                    {
                        $(this).addClass('has-error');
                        $(this).closest('div.form-group').addClass('has-error');
                        $(this).after(error_msg);
                    }
                }
            }
        }

    });
    if (flag) {
        $(form).find('.alert-danger').hide();
        //$('.alert-success').show();
        /* For building section in admin */
        if ($('#floor_tab').length > 0) {
            $('#floor_tab').attr('data-target', '#tab2').attr('data-toggle', 'tab');
        }
    } else {
        if ($('.help-block-error').length > 0)
        {
            $(form).find('.alert-danger').show();
            $(form).find('.override-error').hide();
            scrollTo($('.help-block-error'), -200);
            $(form).find(".has-error:first input").focus();
        } else {
            $(form).find('.alert-danger').hide();
        }

        if ($(form).find('.card-amount-error').length > 0) {
            $(form).find('.card-amount-error').remove();
        }
        //$('.alert-success').hide();
    }

    return flag;
//}, 500);



}

function ucfirst(str) {
    str += '';
    var f = str.charAt(0)
            .toUpperCase();
    return f + str.substr(1);
}

function scrollTo(el, offeset) {
    var pos = (el && el.size() > 0) ? el.offset().top : 0;
    if (el) {
        if ($('body').hasClass('page-header-fixed')) {
            pos = pos - $('.page-header').height();
        }
        pos = pos + (offeset ? offeset : -1 * el.height());
    }

    $('html,body').animate({
        scrollTop: pos
    }, 1000);
}

(function ($) {
    $.fn.inputFilter = function (inputFilter) {
        return this.on("input keydown keyup mousedown mouseup select contextmenu drop", function () {
            if (inputFilter(this.value)) {
                this.oldValue = this.value;
                this.oldSelectionStart = this.selectionStart;
                this.oldSelectionEnd = this.selectionEnd;
            } else if (this.hasOwnProperty("oldValue")) {
                this.value = this.oldValue;
                this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
            }
        });
    };
}(jQuery));


//  document.onkeydown = function(e) {
//            if (event.keyCode == 123) {
//                return false;
//            }
//            if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
//                return false;
//            }
//            if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
//                return false;
//            }
//            if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
//                return false;
//            }
//            if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
//                return false;
//            }
//        }
//        var message_cus = "This function is not allowed here.";
//
//        function clickIE4() {
//            if (event.button == 2) {
//                alert(message_cus);
//                return false;
//            }
//        }
//
//        function clickNS4(e) {
//            if (document.layers || document.getElementById && !document.all) {
//                if (e.which == 2 || e.which == 3) {
//                    alert(message_cus);
//                    return false;
//                }
//            }
//        }
//        if (document.layers) {
//            document.captureEvents(Event.MOUSEDOWN);
//            document.onmousedown = clickNS4;
//        } else if (document.all && !document.getElementById) {
//            document.onmousedown = clickIE4;
//        }
//        document.oncontextmenu = new Function("alert(message_cus);return false;")
//
//        //End prevent code
//
//        //Start submit form
//        function giveNotation(textToShow) {
//            if (textToShow == null || textToShow == "undefined")
//                textToShow = 'Plese select one record to continue !!';
//
//            var bvm = 0;
//            for (var i = 0; i < document.delete_form.elements.length; i++) {
//                var e = document.delete_form.elements[i];
//                if ((e.name != 'allbox') && (e.name != 'is_active') && (e.type == 'checkbox') && e.checked)
//                    bvm++;
//            }
//            if (bvm == 0) {
//                alert(textToShow);
//                return false;
//            }
//        }
//End submit form

$(document).ready(function (e) {
    $('#mark-all').click(function (e) {
        e.preventDefault();
        $.ajax({
            type: "post",
            url: SITE_URL + "notifications/mark-all",
            success: function (response) {
                if (check == '1') {
                    getNotification();
                }
            }
        });
    });
});

function getNotification($no) {
    $.post(SITE_URL + 'header-notifications', {
        LatestId: notificationLatestId
    }, function (result) {
        if (result.notifications !== undefined) {
            var orderPage = $("#order_page").val();
            var html = '';
            $.each(result.notifications, function (index, val) {
                if (orderPage != undefined && orderPage == 1) {
                    if (val.order_comment == 1) {
                        $('#' + val.order_id + ' .btn-action .chatButton .chat-noti-alert').removeClass('hide');
                    }
                }
                var target = '';
                if (val.is_payment_notification == '1') {
                    target = "target='_blank'";
                }
                html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
                        // '<div class="mr-3">' +
                        // '<a href="" class="order_notification" data-id="' + val.id + '" data-href="' + val.url + '">' +
                        // (val.read == '0' ? '<span class="badge bg-danger"></span>' : '') +
                        // val.order_id +
                        // '</div>' +
                        '<a href="' + val.url + '" ' + target + ' data-id="' + val.notification_id + '" class="' + val.e_read_class + '"><div class="media-body">' + (val.read == '0' ? '<span class="noti-alert noti_order_' + val.id + ' noti_payment_' + val.notification_id + '"></span>' : '') +
                        '<div class="notiMSG">' + val.message + '</div>' +
                        '<div class="text-muted">' + val.time + '</div>' +
                        '</div>' +
                        '</a>' +
                        '</li>';
            });
            if (html != '') {
                //                            $('.notification-boxs li.no-notification').addClass('hide');
                $('.notification-boxs').prepend(html);
            }

            if (result.unreadCount !== undefined && result.unreadCount > 0) {
                $('.number-of-notification').removeClass('hide').text(result.unreadCount);
            } else {
                $('.number-of-notification').addClass('hide');
            }

            if (result.latestId != '') {
                notificationLatestId = result.latestId;
            }
            // setTimeout(function () {
            // getNotification(2);
            // }, 10000)
        }

        if (result.read_notification == 'true') {
            $('.noti-alert').show();
            $('.mark-all').removeClass('disabled');
        } else {
            $('.noti-alert').hide();
            $('.mark-all').addClass('disabled');
        }
    });
}
/*$(document).ready(function() {
 // var notificationLatestId = '';
 window.Echo.channel('user-channel').listen('.UserEvent', (result) => {
 setTimeout(function() {
 if (result.from == 'Customer') {
 // console.log(result);
 if (result.notifications !== undefined) {
 var orderPage = $("#order_page").val();
 var html = '';
 $.each(result.notifications, function(index, val) {
 if (orderPage != undefined && orderPage == 1) {
 if (val.order_comment == 1) {
 $('#' + val.order_id + ' .btn-action .chatButton .chat-noti-alert').removeClass('hide');
 }
 }
 var target = '';
 if (val.is_payment_notification == '1') {
 target = "target='_blank'";
 }
 html += '<li class="media ' + (val.read == '0' ? 'active' : '') + '">' +
 // '<div class="mr-3">' +
 // '<a href="" class="order_notification" data-id="' + val.id + '" data-href="' + val.url + '">' +
 // (val.read == '0' ? '<span class="badge bg-danger"></span>' : '') +
 // val.order_id +
 // '</div>' +
 '<a href="' + val.url + '" ' + target + ' data-id="' + val.notification_id + '" class="' + val.e_read_class + '"><div class="media-body">' + (val.read == '0' ? '<span class="noti-alert noti_order_' + val.id + ' noti_payment_' + val.notification_id + '"></span>' : '') +
 '<div class="notiMSG">' + val.message + '</div>' +
 '<div class="text-muted">' + val.time + '</div>' +
 '</div>' +
 '</a>' +
 '</li>';
 });
 if (html != '') {
 //                            $('.notification-boxs li.no-notification').addClass('hide');
 $('.notification-boxs').prepend(html);
 }
 
 if (result.unreadCount !== undefined && result.unreadCount > 0) {
 $('.number-of-notification').removeClass('hide').text(result.unreadCount);
 } else {
 $('.number-of-notification').addClass('hide');
 }
 
 if (result.latestId != '') {
 notificationLatestId = result.latestId;
 }
 // setTimeout(function () {
 // getNotification(2);
 // }, 10000)
 }
 if (result.read_notification == 'true') {
 $('.noti-alert').show();
 $('.mark-all').removeClass('disabled');
 } else {
 $('.noti-alert').hide();
 $('.mark-all').addClass('disabled');
 }
 // $(".notification-boxs").append(html);
 }
 }, 1000);
 });
 });*/

//Start check extension
function check_extension(input_val) {
    if ($('#' + input_val).val() != '') {
        var photo_ext = $('#' + input_val).val().split('.').pop().toLowerCase(); //Get value using jquery.
        var photo_size = ($('#' + input_val)[0].files[0].size / 1024);
        var tt = photo_size / 1024;
        if (($.inArray(photo_ext, ['gif', 'png', 'jpg', 'jpeg']) == -1)) {
            alert('Invalid images !!');
            return false;
        } else {
            if (tt <= 2) {
                return true;
            } else {
                alert('Allowed only 2MB filesize !!');
                return false;
            }
        }
    } else {
        return true;
    }
}
//End

function on_sub(frmname) {
    $('#loadingweb').show();
    document.getElementById(frmname).submit();
}

//Disabled Enter button
function stopRKey(evt) {
    var evt = (evt) ? evt : ((event) ? event : null);
    var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
    if (((evt.keyCode == 13) && (node.type == "text")) && (node.name != "search")) {
        return false;
    }
}
document.onkeypress = stopRKey;
//End

$(document).ready(function () {
    $(document).on('click', '.payment_notification_link', function () {
        var id = $(this).attr('data-id');
        $.ajax({
            type: 'GET',
            url: SITE_URL + 'notifications/mark-payment-notification/' + id,
            success: function (data) {
                if (data == "TRUE") {
                    $(".noti_payment_" + id).addClass('hide');
                }
            }
        });
    });
});