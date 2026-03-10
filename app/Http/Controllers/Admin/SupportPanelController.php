<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Hash, Session, Validator, DB, Str;
use App\Jobs\SendEmailJob;
use App\Models\Orders, App\Models\Notifications, App\Models\QrderQueries;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SupportPanelController extends BaseController {
    public function __construct() {
        $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if($auth_user->e_user_type != 'Support') {
                return redirect(ADMIN_PATH.'dashboard');
            }
            return $next($request);
        });
    }

    public function anyListAjax(Request $request) {
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        /* pr($data);
        exit;
         */
        $orderOptions = $this->getOrderOption();
        $sortColumn = array('v_order_id', 'v_cust_id', 'v_design_name', 'v_turnaround', 'i_order_status_id', 'created_at');

        $query = new Orders;

        if(isset($data['v_cust_id']) || isset($data['v_order_id'])){
            if(isset($data['v_cust_id']) && $data['v_cust_id'] != '') {
                $query = $query->where('v_cust_id', 'LIKE',  '%'. $data['v_cust_id']. '%');
            }

            if(isset($data['v_order_id']) && $data['v_order_id'] != '') {
                $query = $query->where('v_order_id', 'LIKE',  '%'. $data['v_order_id']. '%');
            }

        } else {
            $query = $query->where(DB::raw('1'), '=', '0');
        }

        $query = $query->with(['order_status']);

        $query =$query->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id')->join('customers', 'orders.i_customer_id', '=', 'customers.id');
        

        $query = $query->where('e_request_type', 'Place Order')->select('order_detail.*', 'orders.id', 'orders.id as order_id', 'orders.created_at as order_created_at', 'v_order_id', 'i_customer_id', 'i_order_status_id', 'customers.id as cust_id', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_cust_id');

        $rec_per_page = REC_PER_PAGE;
        if(isset($data['length'])){
            if($data['length'] == '-1') {
                $rec_per_page = '';
            } else {
                $rec_per_page = $data['length'];
            }
        }

        $sort_order = '';
        $order_field = '';
        if(isset($data['order'])) {
            $sort_order = $data['order']['0']['dir'];
            $order_field = $sortColumn[$data['order']['0']['column']];
        }

        if($sort_order != '' && $order_field != ''){
            $query = $query->orderBy($order_field,$sort_order);
		} else {
		      $query = $query->orderBy('updated_at', 'desc');
		}
        $records = $query->paginate($rec_per_page);;
        $records = $records->toArray();
        $recordsData = array();
        
        $recordsData = [];
        foreach($records['data'] as $key => $val) {
            $index = 0;
            
            $recordsData[$key][$index++] = $val['v_order_id'];
            $recordsData[$key][$index++] = $val['v_firstname'] . ' ' . $val['v_lastname'];
            $recordsData[$key][$index++] = $val['v_design_name'];

            if ($val['v_turnaround'] == '1') {
                $turnaround = '<span class="badge outline-badge-rush">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 1)) . '</span>';
            } else if ($val['v_turnaround'] == '2') {
                $turnaround = '<span class="badge outline-badge-nextday">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
            } else {
                $turnaround = '<span class="badge outline-badge-twodays">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$val['v_turnaround']]), 0, 2)) . '</span>';
            }

            $recordsData[$key][$index++] = $turnaround;
            $recordsData[$key][$index++] = $val['order_status']['v_status'];
            $recordsData[$key][$index++] = date('d-m-Y H:i A', strtotime($val['created_at']));
            
            $action = '<a class="btn btn-sm blue-hoki margin-bottom-5" rel="' . $val['order_id'] . '" href="' . ADMIN_URL . 'support-panel/order/detail/' . $val['v_order_id'] . '" title="View"><i class="fa fa-eye"></i> View </a>';

            $recordsData[$key][$index++] = $action;
        }

        $return_data['data'] = $recordsData;
        $return_data['recordsTotal'] = $records['total'];
        $return_data['recordsFiltered'] = $records['total'];

        return $return_data;
    }

    public function orderDetail($order_id) {
        $record = Orders::where('v_order_id', $order_id)->where('e_request_type', 'Place Order')->with(['customer', 'order_status', 'order_detail', 'order_queries'])->whereHas('order_detail')->first();

        if(!isset($record) && empty($record)){
           return redirect(ADMIN_URL.'dashboard');
        }

        $orderOptions = $this->getOrderOption();
        return View('admin.support-dashboard.order-detail', ['title' => 'Order Detail - ' . $record->v_order_id, 'record' => $record, 'orderOptions' => $orderOptions]);
    }

    public function submitQueries(Request $request) {
        $data = $request->all();
        if(isset($data['message_text']) && isset($data['order_id'])) {
            $orderQuery = new QrderQueries;
            $orderQuery->i_order_id = $data['order_id'];
            $orderQuery->v_query = $data['message_text'];
            $orderQuery->i_admin_user_id = auth()->guard('admin')->user()->id;
            $orderQuery->created_at = date('Y-m-d h:i:s');
            
            if($orderQuery->save()) {
                $order = Orders::find($orderQuery->i_order_id);
                $objEmailTemplate = EmailTemplate::find(21)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[SITE_URL]', SITE_URL, $strTemplate);
                $strTemplate = str_replace('[USERNAME]', $order->customer->v_firstname, $strTemplate);
                $strTemplate = str_replace('[ORDER_ID]', $order->v_order_id, $strTemplate);
                $subject = str_replace('[ORDER_ID]', $order->v_order_id, $objEmailTemplate['v_template_subject']);
                $strTemplate = str_replace('[QUERY_MESSAGE]', nl2br($orderQuery->v_query), $strTemplate);
                $strTemplate = str_replace('[ORDER_DETAIL_LINK]', ADMIN_URL.'order/detail/'.$order->id, $strTemplate);

                $sendEmailData['from'] = CONTACT_EMAIL_ID;
                $sendEmailData['from_name'] = SITE_NAME;

                $sendEmailData['subject'] = $subject;
                $sendEmailData['strTemplate'] = $strTemplate;

                $email_body = str_replace('[USERNAME]', 'Admin', $strTemplate);
                $sendEmailData['email'] = ORDER_UPDATE_EMAIL_ID;
                $sendEmailData['strTemplate'] = $email_body;
                $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                dispatch($sendEmail);
                
                $admins = \App\Models\Admin::where('e_user_type', 'Admin')->pluck('id');
                foreach ($admins as $key => $value) {
                    $notificationData = [];
                    $notificationData['i_order_id'] = $order->id;
                    $notificationData['e_msg_sent_to'] = 'Admin';
                    $notificationData['i_user_id'] = $value;
                    $notificationData['v_message'] = $orderQuery->v_query . '(Customer query)';
                    $this->saveNotifications($notificationData);
                }

                $returnData = [
                    'id' => $orderQuery->id,
                    'v_query' => $orderQuery->v_query,
                    'i_customer_id' => $orderQuery->i_adminuser_id,
                    'created_at' => date('d-m-Y H:i A', strtotime($orderQuery->created_at)),
                ];

                return $returnData;
            }
        }

        return 'FALSE';
    }

}
