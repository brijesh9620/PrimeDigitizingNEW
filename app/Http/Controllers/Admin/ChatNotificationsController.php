<?php

namespace App\Http\Controllers\Admin;

use Hash,
    Mail,
    Session,
    Redirect,
    Auth,
    DB;
use App\Models\Notifications;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Route;
use Hashids\Hashids;

class ChatNotificationsController extends BaseController {

    public function __construct() {
        $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user->e_user_type != 'Admin' && $auth_user->e_user_type != 'Designer' && $auth_user->e_user_type != 'Support') {
                return redirect(ADMIN_PATH . 'dashboard');
            }
            return $next($request);
        });
    }

    public function getIndex($status = '') {
        $user = Auth::guard('admin')->user();
        return View('admin.notifications.chat_notification', ['title' => 'Chat Notifications', 'status' => $status]);
    }

    public function getSentIndex() {
        return View('admin.notifications.sent_chat_notification', ['title' => 'Sent Chat Notifications']);
    }

    public function anyListAjax($status = '', Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $auth_user = Auth::guard('admin')->user();
        if ($data) {
            $sortColumn = array('v_order_id', 'v_message', 'created_at');
            $query = new Notifications;

            $query = $query->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->leftJoin('vector_orders', 'vector_orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id', 'vector_orders.v_order_id as vector_order_id', 'vector_orders.id as vector_id', 'vector_orders.e_request_type as vector_request_type', 'vector_orders.i_designer_id as vector_designer_id');

            if ($status != '' && $status == 'chat') {
                $query = $query->where('notifications.is_chat_notification', 1);
                $query = $query->where('notifications.e_read', '0');
            }

            if ($status != '' && $status == 'sent') {
                $this->deleteNotification($status);
                $query = $query->where('e_msg_sent_to', '!=', 'Admin');
                $query = $query->where('notifications.is_chat_notification', 1);
            } else {
                $this->deleteNotification();
                $query = $query->where('notifications.i_user_id', $auth_user->id);
                $query = $query->where('e_msg_sent_to', 'Admin');
            }


            if (isset($data['search']['value']) && $data['search']['value'] != '') {
                $query = $query->where('orders.v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_message', 'LIKE', '%' . $data['search']['value'] . '%');
            }

            if (isset($data['v_order_id']) && $data['v_order_id'] != '') {
                $query = $query->where(function($q) use ($data) {
                    $q = $q->where('orders.v_order_id', trim($data['v_order_id']))->orWhere('vector_orders.v_order_id', trim($data['v_order_id']));
                });
            }

            if (isset($data['v_message']) && $data['v_message'] != '') {
                $query = $query->where('v_message', 'LIKE', '%' . trim($data['v_message']) . '%');
            }

            if (isset($data['from_created_at']) && $data['from_created_at'] != "") {
                $data['from_created_at'] = str_replace('/', '-', $data['from_created_at']);
                $data['from_created_at'] = Carbon::createFromFormat('d-m-Y', $data['from_created_at'])->format('Y-m-d 00:00:00');
                $query = $query->where('notifications.created_at', '>=', $data['from_created_at']);
            }

            if (isset($data['to_created_at']) && $data['to_created_at'] != "") {
                $data['to_created_at'] = str_replace('/', '-', $data['to_created_at']);
                $data['to_created_at'] = Carbon::createFromFormat('d-m-Y', $data['to_created_at'])->format('Y-m-d 23:59:59');
                $query = $query->where('notifications.created_at', '<=', $data['to_created_at']);
            }


            $rec_per_page = REC_PER_PAGE;
            if (isset($data['length'])) {
                if ($data['length'] == '-1') {
                    $rec_per_page = '';
                } else {
                    $rec_per_page = $data['length'];
                }
            }

            $sort_order = '';
            $order_field = '';
            if (isset($data['order'])) {
                $sort_order = $data['order']['0']['dir'];
                $order_field = $sortColumn[$data['order']['0']['column']];
            }
            if ($sort_order != '' && $order_field != '') {
                $query = $query->orderBy($order_field, $sort_order);
            } else {
                $query = $query->orderBy('notifications.id', 'desc');
            }

            $result = $query->paginate($rec_per_page);
//            $result = $query->toSql();
//            pr($result, 1);
            $arrResult = $result->toArray();
            $data = array();


            $notiIds = [];
            foreach ($arrResult['data'] as $key => $val) {
                if ($val['e_read'] == '0')
                    $notiIds[] = $val['id'];
                $index = 0;

                $url = ADMIN_URL . 'order/detail/' . $hashids->encode($val['i_order_id']);
                $title = "Order";
                if ($val['e_request_type'] == 'Get A Quote') {
                    $url = ADMIN_URL . 'quotations/detail/' . $hashids->encode($val['i_order_id']);
                    $title = "Quote";
                }

                if ($status != '' && $status == 'chat') {
                    $data[$key][$index++] = $val['v_order_id'];
                    $data[$key][$index++] = $val['v_message'];
                    $data[$key][$index++] = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" href="' . $url . '" title="View"><i class="fa fa-eye"></i> View Comment</a>';
                } elseif ($status != '' && $status == 'sent') {
                    $data[$key][$index++] = $val['v_order_id'];
                    $data[$key][$index++] = $val['v_message'];
                    $data[$key][$index++] = $val1['created_at'] = ($val['created_at'] != '' && $val['created_at'] != null) ? date('d/m/Y H:i A ', strtotime($val['created_at'])) : '';

                    $data[$key][$index++] = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" href="' . $url . '" title="View ' . $title . ' Detail"><i class="fa fa-eye"></i> View ' . $title . ' Detail</a>';
                    if ($notiIds) {
                        Notifications::whereIn('id', $notiIds)->where('e_read', '0')->update(['e_read' => '1']);
                    }
                } else {
                    $data[$key][$index++] = $val['v_order_id'];
                    $data[$key][$index++] = $val['v_message'];
                    $data[$key][$index++] = $val1['created_at'] = ($val['created_at'] != '' && $val['created_at'] != null) ? date('d/m/Y H:i A ', strtotime($val['created_at'])) : '';

                    $data[$key][$index++] = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" href="' . $url . '" title="View ' . $title . ' Detail"><i class="fa fa-eye"></i> View ' . $title . ' Detail</a>';
                    if ($notiIds) {
                        Notifications::whereIn('id', $notiIds)->where('e_read', '0')->update(['e_read' => '1']);
                    }
                }
            }
            $return_data['data'] = $data;
            $return_data['recordsTotal'] = $arrResult['total'];
            $return_data['recordsFiltered'] = $arrResult['total'];
            $return_data['data_array'] = $arrResult['data'];
            return $return_data;
        }
    }

    public function deleteNotification($action = '') {
        $except = 50;
        if ($action != '' && $action == 'sent') {
            $records = Notifications::where('notifications.e_read', '1')->where('notifications.is_chat_notification', 1)->where('e_msg_sent_to', '!=', 'Admin')
                    ->take($except)
                    ->orderBy('created_at', 'desc')
                    ->pluck('id');
            if (isset($records) && !empty($records)) {
                $deleted = Notifications::where('notifications.e_read', '1')->where('notifications.is_chat_notification', 1)->where('e_msg_sent_to', '!=', 'Admin')->whereNotIn('id', $records)->delete();
            }
        } else {
            $records = Notifications::where('notifications.e_read', '1')->where('notifications.is_chat_notification', 1)->where('e_msg_sent_to', 'Admin')
                    ->take($except)
                    ->orderBy('created_at', 'desc')
                    ->pluck('id');
            if (isset($records) && !empty($records)) {
                $deleted = Notifications::where('notifications.e_read', '1')->where('notifications.is_chat_notification', 1)->where('e_msg_sent_to', 'Admin')->whereNotIn('id', $records)->delete();
            }
        }
    }

}

?>