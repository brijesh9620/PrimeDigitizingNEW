<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Auth,
    Session,
    DB,
    URL,
    Storage;
use App\Http\Controllers\Controller;
use App\Models\Notifications;
use App\Models\Orders;
use App\Models\ContactUs;
use App\Models\AllowedIps;
use Hashids\Hashids;
use App\Models\OrderComments;

class SendMessage extends Controller implements ShouldBroadcastNow {

    use InteractsWithSockets,
        SerializesModels;

    public $last_id;
    public $e_user_type;
    // public $message;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($e_user_type,$last_id = '') {
        $this->last_id = $last_id;
        $this->e_user_type = $e_user_type;
        // $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn() {
        return new Channel('user-channel');
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs() {
        return 'UserEvent';
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastWith() {
        $hashids = new Hashids();
        if($this->e_user_type == 'Admin' && auth()->guard('admin')->check()){
            $auth_user = auth()->guard('admin')->user();
            // $data = $request->all();
    
            $query = new Notifications;
    
            $query = $query->where('e_msg_sent_to', 'Admin')->where('is_chat_notification', 0)->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id');
    
            $query = $query->where('notifications.i_user_id', $auth_user->id);
    
            //$query = $query->where('e_read', '0');
            
            if (isset($this->last_id) &&  $this->last_id > 0 &&  $this->last_id != '') {
                $query = $query->where('notifications.id', '>',  $this->last_id);
            }
    
            $records = $query->orderBy('created_at', 'desc')->take(20)->get();
    
            $query1 = Notifications::where('e_read', '0')->where('e_msg_sent_to', 'Admin')->where('is_chat_notification', '0')->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id')->where('notifications.i_user_id', $auth_user->id);
            $unreadCount = $query1->count();
    
            $notifications = [];
            $latestId = '';
    
            foreach ($records as $key => $value) {
                $e_read_class = '';
                if($value['is_payment_notification'] == '1') {
                    if ($value['invoice_file'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $value['invoice_file'])) {
                        $url = \App\Http\Controllers\AuthenticateController::getURI($value['invoice_file'], 'monthly');
                    }
                } else {
                    if ($value['e_request_type'] == 'Get A Quote') {
                        $url = ADMIN_URL . 'quotations/detail/' . $hashids->encode($value['i_order_id']);
                    } elseif ($value['e_request_type'] == 'Place Order') {
                        $url = ADMIN_URL . 'order/detail/' . $hashids->encode($value['i_order_id']);
                    } else {
                        $url = 'javascript:void(0);';
                        $e_read_class = 'payment_notification_link';
                    }
                }
    
                $notifications[] = [
                    'message' => strlen(strip_tags($value->v_message)) > 55 ? substr(strip_tags($value->v_message), 0, 55) . '...' : strip_tags($value->v_message),
                    'time' => $this->time_elapsed_string_user($value->created_at),
                    'url' => $url,
                    'e_read_class' => $e_read_class,
                    'read' => $value->e_read,
                    'order_id' => $value->v_order_id,
                    'is_payment_notification' => $value['is_payment_notification'],
                    'notification_id' => $hashids->encode($value->id),
                ];
    
                if ($key == 0) {
                    $latestId = $value->id;
                }
            }
            $read_message = Notifications::where(['e_msg_sent_to' => 'Admin', 'e_read' => '0', 'is_chat_notification' => '0', 'i_user_id' => $auth_user->id])->get()->toArray();
            $read_notification = 'false';
            if (!empty($read_message)) {
                $read_notification = 'true';
            }
            $from = 'Admin';
            return ['notifications' => $notifications, 'latestId' => $latestId, 'unreadCount' => $unreadCount, 'read_notification' => $read_notification, 'from' => $from];
        }elseif($this->e_user_type == 'AdminChat' && auth()->guard('admin')->check()){
            $auth_user = auth()->guard('admin')->user();
            // $data = $request->all();
    
            $query = new Notifications;
    
            $query = $query->where('e_msg_sent_to', 'Admin')->where('is_chat_notification', 1)->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id');
    
            $query = $query->where('notifications.i_user_id', $auth_user->id);
    
            // $query1 = $query->where('e_read', '0');
            // $unreadCount = $query1->count();
    
            // $query = $query->where('e_read', '0');
            if (isset($this->last_id) && $this->last_id > 0 && $this->last_id != '') {
                $query = $query->where('notifications.id', '>', $this->last_id);
            }
    
            $records = $query->orderBy('created_at', 'desc')->take(20)->get();
    
            $query1 = Notifications::where('e_read', '0')->where('e_msg_sent_to', 'Admin')->where('is_chat_notification', 1)->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id')->where('notifications.i_user_id', $auth_user->id);
            $unreadCount = $query1->count();
    
            $notifications = [];
            $latestId = '';
    
            foreach ($records as $key => $value) {
    
                if ($value['e_request_type'] == 'Get A Quote') {
                    $url = ADMIN_URL . 'quotations/detail/' . $hashids->encode($value['i_order_id']) . '/chat';
                } else {
                    $url = ADMIN_URL . 'order/detail/' . $hashids->encode($value['i_order_id']) . '/chat';
                }
    
                $notifications[] = [
                    'message' => strlen(strip_tags($value->v_message)) > 55 ? substr(strip_tags($value->v_message), 0, 55) . '...' : strip_tags($value->v_message),
                    'time' => $this->time_elapsed_string_user($value->created_at),
                    'url' => $url,
                    'read' => $value->e_read,
                    'order_id' => $value->v_order_id,
                ];
    
                if ($key == 0) {
                    $latestId = $value->id;
                }
            }
            $read_message = Notifications::where(['e_msg_sent_to' => 'Admin', 'e_read' => '0', 'is_chat_notification' => '1', 'i_user_id' => $auth_user->id])->get()->toArray();
            $read_notification = 'false';
            if (!empty($read_message)) {
                $read_notification = 'true';
            }
            $from = 'AdminChat';
            return ['notifications' => $notifications, 'latestId' => $latestId, 'unreadCount' => $unreadCount, 'read_notification' => $read_notification, 'from' => $from];
        }elseif($this->e_user_type == 'Customer' && auth()->guard('web')->check()){
            $auth_user = auth()->guard('web')->user();
            // $data = $request->all();

            $query = new Notifications;

            $query = $query->where('e_msg_sent_to', 'Customer')->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id');

            $query = $query->where('notifications.i_user_id', $auth_user->id);

    //        $query1 = $query->where('e_read', '0');
    //        $unreadCount = $query1->count();
            $unreadCount = 0;

            if (isset($this->last_id) && $this->last_id > 0 && $this->last_id != '') {
                $query = $query->where('notifications.id', '>', $this->last_id);
            }

            $records = $query->orderBy('created_at', 'desc')->take(20)->get();

            $notifications = [];
            $latestId = '';
            $hashids = new Hashids();
            foreach ($records as $key => $value) {
                $e_read_class = '';
                $url = '';
                if($value['is_payment_notification'] == '1' && $value['is_payment_failed'] == '0') {
                    if ($value['invoice_file'] !== null && Storage::disk('publics3')->exists(MONTHLY_INVOICE_PATH . '/' . $value['invoice_file'])) {
                        $url = \App\Http\Controllers\AuthenticateController::getURI($value['invoice_file'], 'monthly');
                    }
                } else {
                    if ($value['e_request_type'] == 'Get A Quote') {
                        $url = SITE_URL . 'quotation/' . $hashids->encode($value['v_order_id']);
                        //$request->session()->put('notification_order', $value['v_order_id']);
                        //$url = SITE_URL . 'orders/';
                    } elseif ($value['e_request_type'] == 'Place Order') {
                        $url = SITE_URL . 'order/' . $hashids->encode($value['v_order_id']);
                        //$request->session()->put('notification_order', $value['v_order_id']);
                        //$url = SITE_URL . 'orders/';
                    } else {
                        $url = 'javascript:void(0);';
                        $e_read_class = 'payment_notification_link';
                    }
                }

                $comment = OrderComments::where('i_order_id', $value->order_id)->whereNotNull('i_adminuser_id')->where('e_read', '0')->first();
                $order_comment = 0;
                if (!empty($comment)) {
                    $order_comment = 1;
                }
                $notifications[] = [
                    'message' => strlen(strip_tags($value->v_message)) > 55 ? substr(strip_tags($value->v_message), 0, 55) . '...' : strip_tags($value->v_message),
                    'time' => $this->time_elapsed_string_user($value->created_at),
                    'url' => $url,
                    'e_read_class' => $e_read_class,
                    'read' => $value->e_read,
                    'order_id' => $value->v_order_id,
                    'id' => $hashids->encode($value->v_order_id),
                    'order_comment' => $order_comment,
                    'is_payment_notification' => $value['is_payment_notification'],
                    'is_payment_failed' => $value['is_payment_failed'],
                    'notification_id' => $hashids->encode($value->id),
                ];

                if ($key == 0) {
                    $latestId = $value->id;
                }
            }
            $read_message = Notifications::where(['e_msg_sent_to' => 'Customer', 'e_read' => '0', 'i_user_id' => $auth_user->id])->get()->toArray();
            $read_notification = 'false';
            if (!empty($read_message)) {
                $read_notification = 'true';
            }
            $from = 'Customer';
            return ['notifications' => $notifications, 'latestId' => $latestId, 'unreadCount' => $unreadCount, 'read_notification' => $read_notification, 'from' => $from];
        }elseif($this->e_user_type == 'RequestIp' && auth()->guard('admin')->check()){
            $auth_user = auth()->guard('admin')->user();
            // $data = $request->all();

            $query = new AllowedIps;

            // if (isset($this->last_id) && $this->last_id > 0 && $this->last_id != '') {
            //     $query = $query->where('id', '>', $this->last_id);
            // }

            $query = $query->where('e_read', '0');
            $unreadCount = $query->count();
            
            $from = 'RequestIp';
            return ['unreadCount' => $unreadCount, 'from' => $from];
        }elseif($this->e_user_type == 'ContactUs' && auth()->guard('admin')->check()){
            $auth_user = auth()->guard('admin')->user();
            // $data = $request->all();
    
            $query = new ContactUs;
    
            // if (isset($data['LatestId']) && $data['LatestId'] > 0 && $data['LatestId'] != '') {
            //     $query = $query->where('contact_us.id', '>', $data['LatestId']);
            // }
    
            $query = $query->where('e_read', '0');
            $unreadCount = $query->count();
            
            $from = 'ContactUs';
            return ['unreadCount' => $unreadCount, 'from' => $from];
        }
        else{
            return ['from' => 'not login'];
        }
    }

}
