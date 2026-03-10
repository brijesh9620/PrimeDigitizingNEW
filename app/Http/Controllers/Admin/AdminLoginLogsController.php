<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLoginLogs;
use App\Models\Admin;
use Hash,
    Session,
    Validator,
    DB;
use Illuminate\Http\Request;
use Hashids\Hashids;

class AdminLoginLogsController extends BaseController {

    public function __construct() {
        $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user->e_user_type != 'Admin') {
                return redirect(ADMIN_PATH . 'dashboard');
            }
            return $next($request);
        });
    }

    public function getIndex() {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $admins = Admin::where('e_status', 'Active')->get();
        $admins = $admins->toArray();
        foreach ($admins as $i => $admin):
            $admins[$i]['id'] = $hashids->encode($admin['id']);
        endforeach;
        return View('admin.admin_login_logs.index', array('title' => 'Admin Login Logs', 'auth_user' => $auth_user, 'admins' => $admins));
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('admin_login_logs.id','administrator.v_admin_id', 'administrator.v_firstname', 'administrator.e_user_type', 'd_time');
        $query = new AdminLoginLogs;
        $query = $query->join('administrator', 'administrator.id', '=', 'admin_login_logs.i_user_id');
        $query = $query->select('admin_login_logs.*', 'administrator.v_admin_id', 'administrator.id as aid', 'administrator.v_firstname', 'administrator.v_lastname', 'administrator.e_user_type');

        if(isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('administrator.e_user_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('administrator.v_firstname', 'LIKE', '%' . $data['search']['value']. '%')->orWhere('administrator.v_lastname', 'LIKE', '%' . $data['search']['value']. '%')->orWhere('v_ip_address', 'LIKE', '%' . $data['search']['value']. '%');
        }

        if (isset($data['v_admin_id']) && $data['v_admin_id'] != '') {
            $query = $query->where('administrator.v_admin_id', '=', $data['v_admin_id']);
        }

        if (isset($data['e_user_type']) && $data['e_user_type'] != '') {
            $query = $query->where('administrator.e_user_type', '=', $data['e_user_type']);
        }
        if (isset($data['v_ip_address']) && $data['v_ip_address'] != '') {
            $query = $query->where('v_ip_address', trim($data['v_ip_address']));
        }
        if (isset($data['i_admin_id']) && $data['i_admin_id'] != '') {
            $data['i_admin_id'] = $hashids->decode($data['i_admin_id'])[0];
            $query = $query->where('i_user_id', '=', $data['i_admin_id']);
        }

        ///$query = $query->where('administrator.e_user_type', '=', 'Active');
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
        if(isset($data['order'])) {
            $sort_order = $data['order']['0']['dir'];
            $order_field = $sortColumn[$data['order']['0']['column']];
        }
        if ($sort_order != '' && $order_field != '') {
            $query = $query->orderBy($order_field, $sort_order);
        } else {
            $query = $query->orderBy('admin_login_logs.id', 'desc');
        }
        $records = $query->paginate($rec_per_page);
        $arrRecords = $records->toArray();
        $data = array();
        if(!isset($request->start)){
            $index_id = 0;
        }
        else{
            $index_id = $request->start;
        }

        foreach ($arrRecords['data'] as $key => $val) {
            $index = 0;
            //$chk_box = '<input type="checkbox" name="id[]" value="'.$val['id'].'" class="delete_'.$val['id'].'">';
            //$data[$key][$index++] = $chk_box;
            $data[$key][$index++] = ++$index_id;
            $data[$key][$index++] = $val['v_admin_id'];
            $data[$key][$index++] = $val['v_firstname'] . " " . $val['v_lastname'];
            $data[$key][$index++] = $val['e_user_type'];
            $data[$key][$index++] = date("d-m-Y h:i:s A", strtotime($val['d_time']));
            $data[$key][$index++] = $val['v_ip_address'];


           /* $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" href="javascript:;" id="edit_application" rel="' . $hashids->encode($val['id']) . '" edit-url="' . ADMIN_URL . 'users/edit/' . $hashids->encode($val['aid']) . '" title="Edit" edit-for="Users"><i class="fa fa-eye"></i> View </a>';*/

            // $action .= '<a class="edit btn default btn-sm yellow-gold mb5" rel="' . $val['id'] . '" href="' . ADMIN_URL . 'customer/edit/' . $val['id'] . '" title="Edit" ><i class="fa fa-edit"></i> Edit </a>';
            // if($auth_user->e_user_type == 'Admin'){
            //     $action .= '<a href="javascript:;" id="delete_record" rel="' . $val['id'] . '" delete-url="' . ADMIN_URL . 'customer/delete/' . $val['id'] . '" class="btn btn-sm btn-outline red mb5" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            // }

            //$data[$key][$index++] = '';
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrRecords['total'];
        $return_data['recordsFiltered'] = $arrRecords['total'];
        $return_data['data_array'] = $arrRecords['data'];
        return $return_data;
    }

}
