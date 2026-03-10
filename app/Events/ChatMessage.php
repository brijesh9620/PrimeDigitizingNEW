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
use App\Http\Controllers\Controller;
use App\Models\Notifications;
use App\Models\Orders;
use App\Models\ContactUs;
use App\Models\AllowedIps;
use Hashids\Hashids;
use App\Models\OrderComments;
use Illuminate\Support\Facades\Storage;

class ChatMessage extends Controller implements ShouldBroadcastNow
{
    use InteractsWithSockets,
    SerializesModels;

    public $last_id;
    public $e_user_type;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($e_user_type,$last_id = '')
    {
        $this->last_id = $last_id;
        $this->e_user_type = $e_user_type;
        //
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new Channel('chat-message');
    }
     /**
     * The event's broadcast name.
     *
     * @return string
     */
    
    public function broadcastAs() {
        return 'ChatEvent';
    }

    public function broadcastWith(){
        if (auth()->guard('web')->check() || auth()->guard('admin')->check()) {
            $data = $this->last_id;
            $latestComment = [];
            $order = [];
            if (isset($data['order_id'])) {
                $hashids = new Hashids();
                $data['order_id'] = $data['order_id'];
                $query = OrderComments::where('i_order_id', $data['order_id'])->where('e_page', $data['page_type']);
                if(isset($data['comment_for_which']) && $data['comment_for_which'] == "Edit"){
                    $query = $query->where('id', $data['last_message_id']);
                }else{
                    if (isset($data['last_message_id']) && $data['last_message_id'] > 0) {
                        $query = $query->where('id', '>', $data['last_message_id']);
                    }
                }

// $query->orderBy('id', 'asc')->update(['e_read' => '1']);
                $records = $query->get();
                $records = $records->toArray();
                // return ["records" => $data];
            }
            
            $total_attachment = OrderComments::where('i_order_id', $data['order_id'])->whereNotNull('v_attachments')->count();
            $order = Orders::where('id', $data['order_id'])->first();
            $order_name = Orders::with(['order_detail'])->where('id', $data['order_id'])->whereHas('order_detail')->first();
            if ($this->e_user_type == "GetLatestChat") {
                if (isset($records) && !empty($records)) {
                    foreach ($records as $key => $value) {
                        
                        // return ["records" => $data];
                        if ($data['request_from'] == 'Admin') {
                            if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                $messageClass = 'you';
                            } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                $messageClass = 'you';
                            } else {
                                $messageClass = 'me';
                            }
                        } else if ($data['request_from'] == 'Support') {
                            if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                $messageClass = 'me';
                            } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                $messageClass = 'you';
                            } else {
                                $messageClass = 'you';
                            }
                        } else if ($data['request_from'] == 'Designer') {
                            if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                $messageClass = 'me';
                            } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                $messageClass = 'you';
                            } else {
                                $messageClass = 'you';
                            }
                        } else {
                            $messageClass = $value['i_customer_id'] !== null ? 'media-chat-item-reverse' : '';
                        }
                        $value['messageClass'] = $messageClass;
                        $value['message_time'] = (date('d-m-Y') == date('d-m-Y', strtotime($value['created_at']))) ? date('h:iA', strtotime($this->getTime($value['created_at']))) . ', Today' : date('h:iA, m/d/Y', strtotime($this->getTime($value['created_at'])));

                        $attachments = [];
                        $attachments_name = [];
                        if ($value['v_attachments'] !== null && $value['v_attachments'] != '') {
                            $attachments = json_decode($value['v_attachments']);
                            $attachments_name = json_decode($value['v_attachment_name']);
                        }

                        $attachmentHtml = '';
                        $cntindex = 0;
                        if ($total_attachment > 0) {
                            $cntindex = $total_attachment - 1;
                        }
                        if (count($attachments) > 0) {
                            $attachmentHtml = '<div class="media-chat-item attachments mt-1">';
                            if (intval($order->v_order_id) > LAST_ORDER) {
                                foreach ($attachments as $index => $design) {
                                    if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                        $cntindex = $cntindex + 1;
                                        $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                        if ($file_size >= 1048576) {
                                            $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                        } else {
                                            $file_size = number_format($file_size / 1024, 2) . ' KB';
                                        }
                                        $nameArr = explode(".", $design);
                                        //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                        if (count($nameArr) > 1) {
                                            $cnt_index = ($index >= 1) ? '_' . $index : '';
                                            $ext = strtolower(end($nameArr));
                                            $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                            $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                            if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>(' . $file_size . ')' . '<br><a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a>';
                                            } else {
                                                $attachmentHtml .= '<a href="' . $download_url . '" download >' . $dis_name . '</a>' . '(' . $file_size . ')';
                                                $attachment_name[] = $dis_name;
                                            }
                                            //$attachmentHtml .= '<br><br>';
                                        }
                                    }
                                }
                            } else {
                                foreach ($attachments as $index => $design) {
                                    if (Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                        $cntindex = $cntindex + 1;
                                        $nameArr = explode(".", $design);
                                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists_attachment');
                                        $ext = strtolower(end($nameArr));
                                        $cnt_index = ($index >= 1) ? '_' . $index : ''; 
                                        $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                        if(Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design)) {
                                            $file_size = Storage::disk('s3')->size(ATTACHMENT_FILE_EXIST_PATH . '/' . $design);
                                            $download_url = SITE_URL . 'get-exist-image/' . $design . '/' . ATTACHMENT_FILE_EXIST_PATH;
                                        } else if(Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                            $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                        }
                                        if ($file_size >= 1048576) {
                                            $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                        } else {
                                            $file_size = number_format($file_size / 1024, 2) . ' KB';
                                        }
                                        if (count($nameArr) > 1) {
                                            $ext = strtolower(end($nameArr));
                                            if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                if($order->v_order_id > LAST_OLD_ORDER) {
                                                    $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>(' . $file_size . ')' . '<br><a href="' . $download_url . '" download style="font-size: 13px;">' . $design . '</a>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a>'. '(' . $file_size . ')';
                                                }
                                            } else {
                                                $attachmentHtml .= '<a href="' . $download_url . '" download >' . $design . '</a>' . '(' . $file_size . ')';
                                            }
                                            //$attachmentHtml .= '<br><br>';
                                        }
                                    }
                                }
                            }

                            $attachmentHtml .= '</div>';
                        }

                        $value['attachmentHtml'] = $attachmentHtml;

                        $latestComment[] = $value;
                    }
                }
            } else if ($this->e_user_type == "AdminLatestChat" || $this->e_user_type == "DesignerLatestChat") {
                if ($this->e_user_type == "AdminLatestChat") {
                    if (isset($records) && !empty($records)) {
                        foreach ($records as $key => $value) {
                            $messageClass = '';
                            if ($data['request_from'] == 'Admin' || $this->e_user_type == "AdminLatestChat") {
                                    if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                        $messageClass = 'you';
                                    } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                        $messageClass = 'you';
                                    } else if ($value['i_designer_id'] != null && $value['i_adminuser_id'] == null) {
                                        $messageClass = 'you';
                                    } else {
                                        $messageClass = 'me';
                                    }
                            } else if ($data['request_from'] == 'Support') {
                                if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                    $messageClass = 'me';
                                } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                    $messageClass = 'you';
                                } else {
                                    $messageClass = 'you';
                                }
                            } else if ($data['request_from'] == 'Designer') {
                                if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                    $messageClass = 'me';
                                } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                    $messageClass = 'you';
                                } else {
                                    $messageClass = 'you';
                                }
                            } else {
                                $messageClass = $value['i_customer_id'] !== null ? 'me' : 'you';
                            }
                            $value['messageClass'] = $messageClass;
                            $value['message_time'] = date('d-m-Y') == date('d-m-Y', strtotime($value['created_at'])) ? date('h:iA', strtotime($value['created_at'])) . ', Today' : date('h:iA, Y-m-d', strtotime($value['created_at']));
                            if (auth()->guard('admin')->check() && in_array(auth()->guard('admin')->user()->e_user_type, ['Designer'])) {
                                $comments = preg_replace('/\$\w+\s*/i', '*** ', $value['v_comments']);
                                if ($comments != '' && $comments != null) {
                                    $value['v_comments'] = $comments;
                                } 
                                // else {
                                //     $value['v_comments'] = '';
                                // }
                            }

                            $attachments = [];
                            if ($value['v_attachments'] !== null && $value['v_attachments'] != '') {
                                $attachments = json_decode($value['v_attachments']);
                            }

                            $attachmentHtml = '';
                            $attachment_name = [];
                            $cntindex = 0;
                            if ($total_attachment > 0) {
                                $cntindex = $total_attachment - 1;
                            }
                            if (count($attachments) > 0) {
                                $attachmentHtml = '<div class="bubble ' . $messageClass . '" id=""><div class="attachments margin-top-5">';
                                if (intval($order->v_order_id) > LAST_ORDER) {
                                    foreach ($attachments as $index => $design) {
                                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                            $cntindex = $cntindex + 1;
                                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                            if ($file_size >= 1048576) {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            } else {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            $nameArr = explode(".", $design);
                                            if (count($nameArr) > 1) {
                                                $ext = strtolower(end($nameArr));
                                                //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                                $ext = strtolower(end($nameArr));
                                                $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                                $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                    $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>';
                                                    if ($data['request_from'] == 'Admin' && $value['v_edit_attachment'] == '' && ($value['i_customer_id'] != '' || $value['i_designer_id'] != '')) {
                                                        $attachmentHtml .= '<a class="edit btn default btn-sm yellow-gold mb5 chat_edit" rel="" href="#" title="Edit" data-toggle="modal" data-target="#chatEditModal" data-img-msg="' . $design . '" data-msg="' . $generate_url . '" data-id="' . $value['id'] . '" data-type="attachment" id="attach_edit_' . $value['id'] . '"><i class="fa fa-paper-plane"></i> </a>';
                                                    }
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a><br>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="margin-right: 5px;font-size: 15px;">' . $dis_name . '</a><br>';
                                                    if ($data['request_from'] == 'Admin' && $value['v_edit_attachment'] == '' && ($value['i_customer_id'] != '' || $value['i_designer_id'] != '')) {
                                                        $attachmentHtml .= '<a class="edit btn default btn-sm yellow-gold mb5 chat_edit" rel="" href="#" title="Edit" data-toggle="modal" data-target="#chatEditModal" data-img-msg="' . $design . '" data-msg="' . $generate_url . '" data-id="' . $value['id'] . '" data-type="attachment" id="attach_edit_' . $value['id'] . '"><i class="fa fa-paper-plane"></i> </a><br>';
                                                    }
                                                    $attachment_name[] = $dis_name;
                                                }
                                                //$attachmentHtml .= '<br><br>';
                                            }
                                        }
                                    }
                                } else {
                                    foreach ($attachments as $index => $design) {
                                        if (Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design) || Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                            $cntindex = $cntindex + 1;
                                            $nameArr = explode(".", $design);
                                            $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design, 'exists_attachment');
                                            $ext = strtolower(end($nameArr));
                                            $cnt_index = ($index >= 1) ? '_' . $index : ''; 
                                            $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . '_' . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                            if(Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design)) {
                                                $file_size = Storage::disk('s3')->size(ATTACHMENT_FILE_EXIST_PATH . '/' . $design);
                                                $download_url = SITE_URL . 'get-exist-image/' . $design . '/' . ATTACHMENT_FILE_EXIST_PATH;
                                            } else if(Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {
                                                $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                                $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                            }
                                            if ($file_size >= 1048576) {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            } else {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            if (count($nameArr) > 1) {
                                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                    // $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>';
                                                    if ($data['request_from'] == 'Admin' && $value['v_edit_attachment'] == '' && ($value['i_customer_id'] != '' || $value['i_designer_id'] != '')) {
                                                        if($order->v_order_id > LAST_OLD_ORDER) {
                                                            $attachmentHtml .= '<a class="edit btn default btn-sm yellow-gold mb5 chat_edit" rel="" href="#" title="Edit" data-toggle="modal" data-target="#chatEditModal" data-img-msg="' . $design . '" data-msg="' . $generate_url . '" data-id="' . $value['id'] . '" data-type="attachment" id="attach_edit_' . $value['id'] . '"><i class="fa fa-paper-plane"></i> </a>';
                                                        }
                                                    }
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a><br>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="margin-right: 5px;font-size: 15px;">' . $dis_name . '</a><br>';
                                                    if ($data['request_from'] == 'Admin' && $value['v_edit_attachment'] == '' && ($value['i_customer_id'] != '' || $value['i_designer_id'] != '')) {
                                                        $attachmentHtml .= '<a class="edit btn default btn-sm yellow-gold mb5 chat_edit" rel="" href="#" title="Edit" data-toggle="modal" data-target="#chatEditModal" data-img-msg="' . $design . '" data-msg="' . $generate_url . '" data-id="' . $value['id'] . '" data-type="attachment" id="attach_edit_' . $value['id'] . '"><i class="fa fa-paper-plane"></i> </a><br>';
                                                    }
                                                    $attachment_name[] = $dis_name;
                                                }
                                                //$attachmentHtml .= '<br><br>';
                                            }
                                        }
                                    }
                                }

                                $attachmentHtml .= '</div></div>';
                            }

                            $value['attachmentHtml'] = $attachmentHtml;
                            $latestComment[] = $value;
                        }
                    }
                } else if ($this->e_user_type == "DesignerLatestChat") {
                    $cntindex = 0;
                    if (isset($records) && !empty($records)) {
                        foreach ($records as $key => $value) {
                            $messageClass = '';
                            $messageName = '';
                            if ($data['request_from']) {
                                if ($value['i_adminuser_id'] != null && $value['i_adminuser_id'] != auth()->guard('admin')->user()->id) {
                                    $messageClass = 'me';
                                    $messageName = 'Designer';
                                } else if ($value['i_customer_id'] != null && $value['i_adminuser_id'] == null) {
                                    $messageClass = 'you';
                                    $messageName = 'Customer';
                                } else {
                                    $messageClass = 'you';
                                    $messageName = 'You';
                                }
                            } else {
                                $messageClass = $value['i_customer_id'] !== null ? 'me' : 'you';
                                $messageName = $value['i_customer_id'] == null ? 'Support' : 'Customer';
                            }
                            $value['messageClass'] = $messageClass;
                            $value['messageName'] = $messageName;
                            $value['message_time'] = date('d-m-Y') == date('d-m-Y', strtotime($value['created_at'])) ? date('h:iA', strtotime($value['created_at'])) . ', Today' : date('h:iA, Y-m-d', strtotime($value['created_at']));
                            if (auth()->guard('admin')->check() && in_array(auth()->guard('admin')->user()->e_user_type, ['Designer'])) {
                                $comments = preg_replace('/\$\w+\s*/i', '*** ', $value['v_edit_comments']);
                                if ($comments != '' && $comments != null) {
                                    $value['v_edit_comments'] = $comments;
                                } 
                                // else {
                                //     $value['v_edit_comments'] = '';
                                // }
                            }

                            $attachments = [];
                            if (($value['v_edit_attachment'] !== null && $value['v_edit_attachment'] != '' && $value['comment_for'] == 'Customer') || ($value['v_attachments'] !== null && $value['v_attachments'] != '' && $value['comment_for'] == 'Designer')) {
                                if (trim($value['v_attachments']) != '') {
                                    $attachments = json_decode($value['v_attachments']);
                                }
                            }

                            $attachmentHtml = '';
                            $attachment_name = [];

                            if (count($attachments) > 0) {
                                $attachmentHtml = '<div class="bubble ' . $messageClass . '" id=""><div class="attachments margin-top-5">';
                                if (intval($order->v_order_id) > LAST_ORDER) {
                                    $cntindex = $cntindex + 1;
                                    foreach ($attachments as $index => $design) {
                                        if (Storage::disk('s3')->exists(ORDER_FILES_PATH . '/' . $design)) {

                                            $file_size = Storage::disk('s3')->size(ORDER_FILES_PATH . '/' . $design);
                                            if ($file_size >= 1048576) {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            } else {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            $nameArr = explode(".", $design);
                                            if (count($nameArr) > 1) {
                                                $ext = strtolower(end($nameArr));
                                                //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($design);
                                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                                $ext = strtolower(end($nameArr));
                                                $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                                $download_url = SITE_URL . 'get-image/' . $design . '/' . $dis_name;
                                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                    $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>';
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a><br>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="margin-right: 5px;font-size: 15px;">' . $dis_name . '</a><br>';
                                                    $attachment_name[] = $dis_name;
                                                }
                                                //$attachmentHtml .= '<br><br>';
                                            }
                                        }
                                    }
                                } else {
                                    $cntindex = $cntindex + 1;
                                    foreach ($attachments as $index => $design) {
                                        if (Storage::disk('s3')->exists(ATTACHMENT_FILE_EXIST_PATH . '/' . $design)) {

                                            $file_size = Storage::disk('s3')->size(ATTACHMENT_FILE_EXIST_PATH . '/' . $design);
                                            if ($file_size >= 1048576) {
                                                $file_size = number_format($file_size / 1048576, 2) . ' MB';
                                            } else {
                                                $file_size = number_format($file_size / 1024, 2) . ' KB';
                                            }
                                            $nameArr = explode(".", $design);
                                            if (count($nameArr) > 1) {
                                                $ext = strtolower(end($nameArr));
                                                //$generate_url = S3_URL . ORDER_FILES_PATH . '/' . $design;
                                                $generate_url = S3_URL . ATTACHMENT_FILE_EXIST_PATH . '/' . $design;
                                                $cnt_index = ($index >= 1) ? '_' . $index : '';
                                                $ext = strtolower(end($nameArr));
                                                $dis_name = $order->v_order_id . '_' . $order_name->order_detail->v_design_name . 'attach' . $cntindex . $cnt_index . '.' . $ext;
                                                $download_url = SITE_URL . 'get-exist-image/' . $design . '/' . ATTACHMENT_FILE_EXIST_PATH;
                                                if (strtolower($ext) == 'jpg' || strtolower($ext) == 'jpeg' || strtolower($ext) == 'png' || strtolower($ext) == 'gif') {
                                                    // $attachmentHtml .= '<a href="' . $generate_url . '" data-popup="lightbox"><img class="" src="' . $generate_url . '" style="width: 60px;margin-right: 5px;"/></a>';
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="font-size: 13px;">' . $dis_name . '</a><br>';
                                                } else {
                                                    $attachmentHtml .= '<a href="' . $download_url . '" download style="margin-right: 5px;font-size: 15px;">' . $dis_name . '</a><br>';
                                                    $attachment_name[] = $dis_name;
                                                }
                                                //$attachmentHtml .= '<br><br>';
                                            }
                                        }
                                    }
                                }

                                $attachmentHtml .= '</div></div>';
                            }

                            $value['attachmentHtml'] = $attachmentHtml;

                            $latestComment[] = $value;
                        }
                    }
                }
            }
            $latestComment['comment_for_which'] = $data['comment_for_which'];
            if($this->e_user_type == "AdminLatestChat"){
                $latestComment['from_display'] = 'Customer';
            }elseif($this->e_user_type == "DesignerLatestChat"){
                $latestComment['from_display'] = 'Designer';
            }else{
                $latestComment['from_display'] = 'Admin';
            }
            return $latestComment;
        }
    }
}
