@extends(ADMIN_LAYOUT)
@section('content')
<!-- Content area -->
<div class="content pt-0">
    <div class="row">
        <div class="col-md-12">

        </div>
    </div>
</div>
<script>
    window.Echo.channel('noti-channel').listen('.NotificationEvent', (result) => {
        console.log(result);
        return false;
        if (result.user_id) {
            showNotification(result.message);
        }
    });
    function showNotification(msg) {
        var notification = new Notification(msg);
        if (!("Notification" in window)) {
            alert("This browser does not support desktop notification");
        } else if (Notification.permission === "granted") {
            // If it's okay let's create a notification
            alert('Please allow notification to this browser');
        } else if (Notification.permission !== "denied") {
            Notification.requestPermission().then(function (permission) {
                // If the user accepts, let's create a notification
                if (permission === "granted") {
                    var notification = new Notification(msg);
                }
            });
        }
    }
</script>
@stop