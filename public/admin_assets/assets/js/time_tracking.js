$(document).on("click", "#timer_start_btn", function () {
    var url = ADMIN_URL + 'order/start';
    var token = TOKEN;
    $.ajax({
        type: 'POST',
        url: url,
        data: {_token: token},
        success: function (data) {
            if (data == "TRUE") {
                timer.start(); // start timer
                timer.addEventListener('secondsUpdated', function (e) {
                    $('#time').html(timer.getTimeValues().toString()); // update every second
                });
                //$("#start_btn").text('Start');
                $("#timer_pause_btn").removeClass('hide');
                $("#timer_start_btn").addClass('hide');
                $("#timer_stop_btn").removeClass('hide');
                $("#timer_resume_btn").addClass('hide');
            }
        }
    });
});

$(document).on("click", "#timer_pause_btn", function () {
    var url = ADMIN_URL + 'order/break';
    var token = TOKEN;
    if (typeof TOKEN !== 'undefined') {
        bootbox.confirm('Are you sure want to pause work?', function (confirmed) {
            if (confirmed) {
                $.ajax({
                    type: 'POST',
                    url: url,
                    data: {_token: token},
                    success: function (data) {
                        if (data == "TRUE") {
                            timer.pause(); // start timer
                            //$("#start_btn").text('Resume');

                            $("#timer_start_btn").addClass('hide');
                            $("#timer_pause_btn").addClass('hide');
                            $("#timer_resume_btn").removeClass('hide');
                        }
                    }
                });
            }
        });
    } else {
        toastr.error('Something went wrong. Try again.', 'Error!');
    }

});

$(document).on("click", "#timer_resume_btn", function () {

    var url = ADMIN_URL + 'order/resume';
    var token = TOKEN;
    $.get(ADMIN_URL + 'order/get_pause_order', function (data) {

        if (data == 'FALSE') {
            if (typeof TOKEN !== 'undefined') {
                bootbox.confirm('Are you sure want to resume work?', function (confirmed) {
                    if (confirmed) {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            data: {_token: token},
                            success: function (sdata) {
                                if (sdata == "TRUE") {
                                    timer.start(); // start timer

                                    timer.addEventListener('secondsUpdated', function (e) {
                                        $('#time').html(timer.getTimeValues().toString()); // update every second
                                    });
                                    //$("#start_btn").text('Resume');
                                    $("#timer_start_btn").addClass('hide');
                                    $("#timer_pause_btn").removeClass('hide');
                                    $("#timer_resume_btn").addClass('hide');
                                }
                            }
                        });
                    }
                });
            } else {
                toastr.error('Something went wrong. Try again.', 'Error!');
            }
        } else {
            var response = JSON.parse(data);
            if (response.status == "TRUE") {
                var InProgressOrderID = data.InProgressOrderID;
                if (typeof InProgressOrderID !== 'undefined') {
                    bootbox.confirm('Your order <b>$' + InProgressOrderID + '</b> is in-progress, are you want to continue?', function (confirmed) {
                        if (confirmed) {
                            $.post(ADMIN_URL + 'start-tracker-for-last-pause-order', function (data) {
                                if (data == 'FALSE') {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
//                                window.location.reload();
                                } else if (data == 'TRUE') {
                                    toastr.success('Tracker started for Order #' + InProgressOrderID, 'Success!');
                                }
                            });
                        } else {
                            $.post(ADMIN_URL + 'start-tracker-for-last-pause-order', {'continue': false}, function (data) {
                                if (data == 'FALSE') {
                                    toastr.error('Something went wrong. Try again.', 'Error!');
                                    window.location.reload();
                                } else if (data == 'TRUE') {
//                    toastr.success('Tracker started for Order #' + InProgressOrderID, 'Success!');
                                }
                            });
                        }
                    });
                }
                setTimeout(function () {
                    $.ajax({
                        type: 'POST',
                        url: url,
                        data: {_token: token},
                        success: function (sdata) {
                            if (sdata == "TRUE") {
                                timer.start(); // start timer

                                timer.addEventListener('secondsUpdated', function (e) {
                                    $('#time').html(timer.getTimeValues().toString()); // update every second
                                });
                                //$("#start_btn").text('Resume');
                                $("#timer_start_btn").addClass('hide');
                                $("#timer_pause_btn").removeClass('hide');
                                $("#timer_resume_btn").addClass('hide');
                            }
                        }
                    });
                }, 2000);
            }
        }
    });
    return false;

});


$(document).on("click", "#timer_stop_btn", function () {
    var url = ADMIN_URL + 'order/stop';
    var token = TOKEN;
    if (typeof TOKEN !== 'undefined') {
        bootbox.confirm('Are you sure want to stop work?', function (confirmed) {
            if (confirmed) {
                $.ajax({
                    type: 'POST',
                    url: url,
                    data: {_token: token},
                    success: function (data) {
                        if (data == "TRUE") {
                            timer.stop(); // start timer
                            $('#time').html('00:00:00');
                            $("#timer_start_btn").text('Start');
                            $("#timer_start_btn").removeClass('hide');
                            $("#timer_pause_btn").addClass('hide');
                            $("#timer_stop_btn").addClass('hide');
                            $("#timer_resume_btn").addClass('hide');
                        }
                    }
                });
            }
        });
    } else {
        toastr.error('Something went wrong. Try again.', 'Error!');
    }
});

$(document).on("click", "#logout_admin", function () {
    timer.stop();
    window.location.href = $(this).attr('data-href');
});