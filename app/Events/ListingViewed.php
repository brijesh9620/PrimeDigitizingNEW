<?php

namespace App\Events;

//use App\Listing;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class ListingViewed implements ShouldBroadcastNow {

    use Dispatchable,
        InteractsWithSockets,
        SerializesModels;

    public $data = [];

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($message) {
        $this->data = [
            'message' => $message,
        ];
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs() {
        return 'NotificationEvent';
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn() {
        return new Channel('noti-channel');
    }

    public function broadcastWith() {
        if (auth()->guard('admin')->check()) {
            $auth_user = auth()->guard('admin')->user();
            if (!empty($auth_user)) {
                $user_details = array(
                    'user_id' => $auth_user->id,
                    'message' => $auth_user->v_firstname . ' ' . $this->data['message'],
                );
            }
            return $user_details;
        }
        return false;
    }

}
