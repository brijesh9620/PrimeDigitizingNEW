<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use  Hash, Mail, Redirect, Validator,Excel,Cookie,Auth,Session,DB,URL;
use App\Models\SampleArtOrders;
use Illuminate\Support\Str;

class SampleOrdersController extends BaseController {

    public function getIndex() {

        return view('admin.sample_orders.index', array('title' => 'Sample Art Orders'));
    }

    public function anyListAjax(Request $request) {

        $data = $request->all();
        $query = new SampleArtOrders;
        $sortColumn = array('v_transaction_status','created_at','updated_at');

        // if(isset($data['v_title']) && $data['v_title'] != '') {
        //     $query = $query->where('v_title', 'LIKE',  '%'. trim($data['v_title']). '%');
        // }
        // if(isset($data['e_status']) && $data['e_status'] != '') {
        //     $query = $query->where('e_status', '=',  trim($data['e_status']));
        // }
        // if(isset($data['v_meta_title']) && $data['v_meta_title'] != '') {
        //     $query = $query->where('v_meta_title', 'LIKE',  '%'.trim($data['v_meta_title']).'%');
        // }
        // if(isset($data['v_meta_keywords']) && $data['v_meta_keywords'] != '') {
        //     $query = $query->where('v_meta_keywords', 'LIKE',  '%'.trim($data['v_meta_keywords']).'%');
        // }
        // if (isset($data['updated_at_from']) && $data['updated_at_from'] != '') {
        //     $query = $query->where(DB::raw('DATE(updated_at)'),  '>=' , trim(date('Y-m-d',strtotime($data['updated_at_from']))) );
        // }
        // if (isset($data['updated_at_to']) && $data['updated_at_to'] != '') {
        //     $query = $query->where(DB::raw('DATE(updated_at)'),  '<=' , trim(date('Y-m-d',strtotime($data['updated_at_to']))) );
        // }

        $query = $query->with('customer', 'sample_art');

        $rec_per_page = REC_PER_PAGE;
        if(isset($data['length'])) {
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

        if($sort_order != '' && $order_field != '') {
            $query = $query->orderBy($order_field,$sort_order);
        } else {
            $query = $query->orderBy('id','desc');
        }

        $paginate = $query->paginate($rec_per_page);
        $arrSampleArtOrders = $paginate->toArray();

        $data = array();

        foreach($arrSampleArtOrders['data'] as $key => $val) {
            $index = 0;
          //  $data[$key][$index++] = '<input type="checkbox" name="id[]" value="' . $val['id'] . '" class="delete_' . $val['id'] . '">';
            $data[$key][$index++] = $val['customer']['v_firstname']." ".$val['customer']['v_lastname'];
            $data[$key][$index++] = $val['sample_art']['v_title'];
            $data[$key][$index++] = "<b>Payment Id:</b> <br />".$val['v_paypal_payment_id']." <br /> <b>Transaction Id:</b> <br />".$val['v_paypal_transaction_id'];
            $data[$key][$index++] = $val['v_transaction_amount']." ".$val['v_transaction_currency'];
            $data[$key][$index++] = $val['v_transaction_status'];
            $data[$key][$index++] = date('m/d/Y h:i A',strtotime($val['created_at']));
            $action = '<div class="actions">';
            $action .= '<a href="' .ADMIN_URL. 'sample-orders/view/' . $val['id'] . '" rel="' . $val['id'] . '" class="btn btn-sm blue-hoki" title="View"><i class="fa fa-eye"></i> View</a>';
            $action .= '</div>';
            $data[$key][$index++] = $action;
        }

        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrSampleArtOrders['total'];
        $return_data['recordsFiltered'] = $arrSampleArtOrders['total'];
        $return_data['data_array'] = $arrSampleArtOrders['data'];
        return $return_data;
    }

    public function anyView($id) {
        $SampleArtOrders = SampleArtOrders::with('customer', 'sample_art')->find($id);
        if(empty($SampleArtOrders)) {
            return redirect(ADMIN_URL.'sample-orders');
        }
        // s
        return View('admin.sample_orders.view', array('title' => 'Sales Order Details', 'sampleArtOrders' => $SampleArtOrders));
    }

}
