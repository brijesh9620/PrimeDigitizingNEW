<?php

namespace App\Http\Controllers;

use App\Models\Notifications;
use Illuminate\Http\Request;
use Carbon\Carbon,
    DB;
use Hashids\Hashids;

class NotificationsController extends Controller {

    public function index() {
        return view('notifications', ['title' => 'Notifications']);
    }

    public function anyListAjax(Request $request) {
        $data = $request->all();
        $auth_user = auth()->guard('web')->user();
        if ($data) {
            $sortColumn = array('v_order_id', 'v_message', 'created_at');
            $query = new Notifications;
            $query = $query->where('notifications.i_user_id', $auth_user->id);
            $query = $query->where('e_msg_sent_to', 'Customer')->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id');

            if (isset($data['v_order_id']) && $data['v_order_id'] != '') {
                $query = $query->where(function($q) use ($data) {
                    $q = $q->where('orders.v_order_id', trim($data['v_order_id']))->orWhere('vector_orders.v_order_id', trim($data['v_order_id']));
                });
            }

            if (isset($data['v_message']) && $data['v_message'] != '') {
                $query = $query->where('v_message', 'LIKE', '%' . trim($data['v_message']) . '%');
            }

            if (isset($data['page_type']) && $data['page_type'] != '') {
                if ($data['page_type'] == 'embroidery_order' || $data['page_type'] == 'embroidery_quotation') {
                    $query = $query->where('e_rel_type', 'Embroidery Order');

                    if ($data['page_type'] == 'embroidery_order') {
                        $query = $query->where('orders.e_request_type', 'Place Order');
                    } else {
                        $query = $query->where('orders.e_request_type', 'Get A Quote');
                    }
                } else if ($data['page_type'] == 'vector_order' || $data['page_type'] == 'vector_quotation') {
                    $query = $query->where('e_rel_type', 'Vector Order');

                    if ($data['page_type'] == 'embroidery_order') {
                        $query = $query->where('orders.e_request_type', 'Place Order');
                    } else {
                        $query = $query->where('orders.e_request_type', 'Get A Quote');
                    }
                }
            }

            if (isset($data['from_created_at']) && $data['from_created_at'] != "") {
                $data['from_created_at'] = str_replace('/', '-', $data['from_created_at']);
                $data['from_created_at'] = Carbon::createFromFormat('m-d-Y', $data['from_created_at'])->format('Y-m-d');

                $query = $query->where(DB::raw('DATE(notifications.created_at)'), $data['from_created_at']);
            }

            if (isset($data['to_created_at']) && $data['to_created_at'] != "") {
                $data['to_created_at'] = str_replace('/', '-', $data['to_created_at']);
                $data['to_created_at'] = Carbon::createFromFormat('d-m-Y', $data['to_created_at'])->format('Y-m-d 23:59:59');
                $query = $query->where(DB::raw('DATE(notifications.created_at)'), '<=', $data['to_created_at']);
            }


            $rec_per_page = REC_PER_PAGE;
            if (isset($data['length'])) {
                if ($data['length'] == '-1') {
                    $rec_per_page = '';
                } else {
                    $rec_per_page = $data['length'];
                }
            }

            $sort_order = $data['order']['0']['dir'];
            $order_field = $sortColumn[$data['order']['0']['column']];
            if ($sort_order != '' && $order_field != '') {
                $query = $query->orderBy($order_field, $sort_order);
            } else {
                $query = $query->orderBy('notifications.created_at', 'desc');
            }

            $result = $query->paginate($rec_per_page);
            ;
            $arrResult = $result->toArray();
            $data = array();

            /*  pr(DB::getQueryLog());
              exit; */

            $notiIds = [];
            foreach ($arrResult['data'] as $key => $val) {
                if ($val['e_read'] == '0')
                    $notiIds[] = $val['id'];
                $index = 0;

                $data[$key][$index++] = $val['v_order_id'];
                $data[$key][$index++] = $val['v_message'];
                $data[$key][$index++] = $val1['created_at'] = ($val['created_at'] != '' && $val['created_at'] != null) ? date('d/m/Y H:i A ', strtotime($this->getTime($val['created_at']))) : '';

                if ($val['e_request_type'] == 'Get A Quote') {
                    $url = SITE_URL . 'quotation/' . $val['v_order_id'];
                } else {
                    $url = SITE_URL . 'order/' . $val['v_order_id'];
                }

                $data[$key][$index++] = $val['e_rel_type'] == 'Embroidery Order' ? ('Embroidery - ' . ($val['e_request_type'] == 'Place Order' ? 'Order' : 'Quotation')) : ('Vector - ' . ($val['e_request_type'] == 'Place Order' ? 'Order' : 'Quotation'));

                $data[$key][$index++] = '<a class="btn btn-sm blue-hoki margin-bottom-5" href="' . $url . '" title="View">View Order Detail</a>';
            }

            if ($notiIds) {
                $res = Notifications::whereIn('id', $notiIds)->update(array('e_read' => '1'));
            }

            $return_data['data'] = $data;
            $return_data['recordsTotal'] = $arrResult['total'];
            $return_data['recordsFiltered'] = $arrResult['total'];
            $return_data['data_array'] = $arrResult['data'];
            return $return_data;
        }
    }

    public function getNotificationAjaxData(Request $request) {
        if (auth()->guard('web')->check()) {
            $auth_user = auth()->guard('web')->user();
            $data = $request->all();
            $sortColumn = array('', 'v_order_id', 'v_message', 'e_rel_type', 'notifications.created_at', 'notifications.id');
            $query = new Notifications;
            $query = $query->where('notifications.i_user_id', $auth_user->id);
            $query = $query->where('e_msg_sent_to', 'Customer')->leftJoin('orders', 'orders.id', 'notifications.i_order_id')->select('notifications.*', 'orders.id as order_id', 'orders.v_order_id', 'orders.e_request_type', 'orders.i_designer_id');

            $keyword = $data['search']['value'];
            if ($keyword != '') {
                $query->Where(function($q) use($keyword) {
                    $q->orWhere('v_order_id', 'LIKE', '%' . $keyword . '%')->orWhere('v_message', 'LIKE', '%' . $keyword . '%')->orWhere('e_rel_type', 'LIKE', '%' . $keyword . '%')->orWhere(DB::raw("(DATE_FORMAT(notifications.created_at,'%d-%m-%Y %h:%i %p'))"), 'LIKE', '%' . $keyword . '%');
                });
            }
            $rec_per_page = REC_PER_PAGE;
            if (isset($data['length'])) {
                if ($data['length'] == '-1') {
                    $rec_per_page = '';
                } else {
                    $rec_per_page = $data['length'];
                }
            }

            $sort_order = $data['order']['0']['dir'];
            $order_field = $sortColumn[$data['order']['0']['column']];
            if ($sort_order != '' && $order_field != '') {
                $query = $query->orderBy($order_field, $sort_order);
            } else {
                $query = $query->orderBy('notifications.id', 'desc');
            }
            $recordsTotal = $query->count();
            $records = $query->skip($data['start'])
                    ->take($rec_per_page)
                    ->get();
            $records = $records->toArray();
            $recordsData = array();

            $hashids = new Hashids();
            $notiIds = [];
            foreach ($records as $key => $val) {
                $index = 0;
                if ($val['e_read'] == '0' || $val['e_read'] == 0)
                    $notiIds[] = $val['id'];
                $recordsData[$key][$index++] = '';
                $recordsData[$key][$index++] = '<a class="order-id-ajax" href="' . SITE_URL . 'order/' . $hashids->encode($val['v_order_id']) . '">' . $val['v_order_id'] . '</a>';

                $recordsData[$key][$index++] = $val['v_message'];
                $v_order_id = $hashids->encode($val['v_order_id']);
                $order_id = $hashids->encode($val['order_id']);

                if ($val['e_request_type'] == 'Get A Quote') {
                    $url = SITE_URL . 'quotation/' . $v_order_id;
                } else {
                    $url = SITE_URL . 'order/' . $v_order_id;
                }
                $recordsData[$key][$index++] = $val['e_rel_type'] == 'Embroidery Order' ? ('Embroidery ' . ($val['e_request_type'] == 'Place Order' ? 'Order' : 'Quotation')) : ('Vector ' . ($val['e_request_type'] == 'Place Order' ? 'Order' : 'Quotation'));

                $recordsData[$key][$index++] = ($val['created_at'] != '' && $val['created_at'] != null) ? date('d/m/Y H:i A ', strtotime($this->getTime($val['created_at']))) : '';
                $recordsData[$key][$index++] = '<a class="btn btn-sm btn-melco" href="' . $url . '" title="View">View Order Detail</a>';
            }
            if ($notiIds) {
                $res = Notifications::whereIn('id', $notiIds)->update(array('e_read' => '1'));
            }

            $return_data['data'] = $recordsData;
            $return_data['recordsTotal'] = $recordsTotal;
            $return_data['recordsFiltered'] = $recordsTotal;

            return $return_data;
        }
    }

}

?>
