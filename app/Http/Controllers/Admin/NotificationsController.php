<?php

namespace App\Http\Controllers\Admin;

use Hash,
    Mail,
    Session,
    Redirect,
    Auth,
    DB;
use App\Models\Notifications,
    App\Models\OrderDetail;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Route;
use Hashids\Hashids;

class NotificationsController extends BaseController {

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

    public function getIndex() {
        $user = Auth::guard('admin')->user();
        return View('admin.notifications.index', ['title' => 'Notifications']);
    }

    public function anyListAjax($status = '', Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $auth_user = Auth::guard('admin')->user();
        if ($data) {
            $sortColumn = array('v_order_id', 'v_message', 'created_at');
            $query = new Notifications;
            $query = $query->where('notifications.i_user_id', $auth_user->id);
            $query = $query->where('notifications.is_chat_notification', 0);
            $query = $query->where('e_msg_sent_to', 'Admin')->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->leftJoin('vector_orders', 'vector_orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id', 'vector_orders.v_order_id as vector_order_id', 'vector_orders.id as vector_id', 'vector_orders.e_request_type as vector_request_type', 'vector_orders.i_designer_id as vector_designer_id');

            if ($status != '' && $status = 'chat') {
                $query = $query->where('notifications.is_chat_notification', 1);
                $query = $query->where('notifications.e_read', '0');
            }

            if (isset($data['search']['value']) && $data['search']['value'] != '') {
                $query = $query->where('orders.v_order_id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_message', 'LIKE', '%' . $data['search']['value'] . '%');
                /* if(strlen($data['search']['value']) >= 6){
                  $data['search']['value'] = str_replace('/', '-', $data['search']['value']);
                  $data['search']['value'] = Carbon::createFromFormat('d-m-Y', $data['search']['value'])->format('Y-m-d');
                  $query = $query->orWhere('notifications.created_at', 'LIKE', '%' . $data['search']['value'] . '%');
                  } */
            }

            if (isset($data['v_order_id']) && $data['v_order_id'] != '') {
                $query = $query->where(function($q) use ($data) {
                    $q = $q->where('orders.v_order_id', trim($data['v_order_id']))->orWhere('vector_orders.v_order_id', trim($data['v_order_id']));
                });
            }

            if (isset($data['v_message']) && $data['v_message'] != '') {
                $query = $query->where('v_message', 'LIKE', '%' . trim($data['v_message']) . '%');
            }

            if (isset($data['v_application']) && $data['v_application'] != '') {
                if (strpos('vector art', strtolower($data['v_application'])) !== false) {
                    $key = 19;
                    $order_id_array = [];
                    $v_application = OrderDetail::where('v_application', $key)->get();
                    foreach ($v_application as $application) {
                        $order_id_array[] = $application->i_order_id;
                    }
                    $query = $query->whereIn('i_order_id', $order_id_array);
                } else {
                    $order_option = $this->getApplication();
                    $order_id_array = [];
                    foreach ($order_option as $key => $val) {
                        //$query = $query->where('v_application', 'LIKE', '%' . trim($data['v_application']) . '%');
                        if (strpos($val, $data['v_application']) !== false) {
                            $v_application = OrderDetail::where('v_application', $key)->get();
                            foreach ($v_application as $application) {
                                $order_id_array[] = $application->i_order_id;
                            }
                        }
                    }
                    $query = $query->whereIn('i_order_id', $order_id_array);
                }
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
                $query = $query->orderBy('notifications.created_at', 'desc');
            }
            //$query = $query->toSql();
            //pr($query,1);
            $result = $query->paginate($rec_per_page);
            $arrResult = $result->toArray();
            $data = array();

            /*   pr($arrResult['data']);
              exit; */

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

                if ($status != '' && $status = 'chat') {
                    $data[$key][$index++] = $val['v_order_id'];
                    $data[$key][$index++] = $val['v_message'];
                    $data[$key][$index++] = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" href="' . $url . '" title="View"><i class="fa fa-eye"></i> View Comment</a>';
                } else {
                    $notification = OrderDetail::where('i_order_id', $val['i_order_id'])->with('order_application')->first();
                    $data[$key][$index++] = $val['v_order_id'];
                    $data[$key][$index++] = $val['v_message'];
                    $data[$key][$index++] = ($notification && isset($notification->order_application->name)) ? $notification->order_application->name : '';
                    $data[$key][$index++] = $val1['created_at'] = ($val['created_at'] != '' && $val['created_at'] != null) ? date('d/m/Y H:i A ', strtotime($val['created_at'])) : '';
                    // $data[$key][$index++] = $val['e_rel_type'] == 'Embroidery Order' ? ('Embroidery - ' . ($val['e_request_type'] == 'Place Order' ? 'Order' : 'Quotation')) : ('Vector - ' . ($val['e_request_type'] == 'Place Order' ? 'Order' : 'Quotation'));

                    $data[$key][$index++] = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" href="' . $url . '" title="View ' . $title . ' Detail"><i class="fa fa-eye"></i> View ' . $title . ' Detail</a>';
                    if ($notiIds) {
                        Notifications::whereIn('id', $notiIds)->update(['e_read' => '1']);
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

}

?>