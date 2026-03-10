<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerLoginLogs;
use App\Models\Customers;
use App\Models\Countries;
use Hash,
    Session,
    Validator,
    DB;
use Illuminate\Http\Request;
use Hashids\Hashids;

class CustomerLoginLogsController extends BaseController {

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
        $auth_user = auth()->guard('admin')->user();
        return View('admin.customer_login_logs.index', array('title' => 'Customer Login Logs', 'auth_user' => $auth_user));
    }

    public function anyListAjax(Request $request, $id = '') {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('customer_login_logs.id', 'customers.v_cust_id', 'customers.v_firstname', 'd_time', 'customers.v_ip_address', 'customers.v_city');
        $query = new CustomerLoginLogs;
        $query = $query->join('customers', 'customers.id', '=', 'customer_login_logs.i_customer_id');
        if ($id != '') {
            $query = $query->where('customers.id', $hashids->decode($id)[0]);
        }
        $query = $query->select('customer_login_logs.*', 'customers.v_cust_id', 'customers.id as cid', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_city');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('customers.v_firstname', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('customers.v_lastname', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_ip_address', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['v_cust_id']) && $data['v_cust_id'] != '') {
            $query = $query->where('customers.v_cust_id', trim($data['v_cust_id']));
        }

        if (isset($data['v_customer_name']) && $data['v_customer_name'] != '') {
            $query = $query->where('customers.v_firstname', 'LIKE', '%' . $data['v_customer_name'] . '%')->orWhere('customers.v_lastname', 'LIKE', '%' . $data['v_customer_name'] . '%');
        }

        if (isset($data['v_ip_address']) && $data['v_ip_address'] != '') {
            $query = $query->where('v_ip_address', trim($data['v_ip_address']));
        }

        if (isset($data['v_city']) && $data['v_city'] != '') {
            $query = $query->where('customer_login_logs.v_ip_address_location', 'LIKE', '%' . trim($data['v_city']) . '%');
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
            $query = $query->orderBy('customer_login_logs.id', 'desc');
        }
        $records = $query->paginate($rec_per_page);
        $arrRecords = $records->toArray();
        $data = array();
        if (!isset($request->start)) {
            $index_id = 0;
        } else {
            $index_id = $request->start;
        }

        foreach ($arrRecords['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = ++$index_id;
            $data[$key][$index++] = $val['v_cust_id'];
            $name = $val['v_firstname'] . " " . $val['v_lastname'];
            //$chk_box = '<input type="checkbox" name="id[]" value="'.$val['id'].'" class="delete_'.$val['id'].'">';
            //$data[$key][$index++] = $chk_box;
            $data[$key][$index++] = $name;
            $data[$key][$index++] = date("d-m-Y h:i:s A", strtotime($this->getTime($val['d_time'], $val['timezone']))) . '(' . $val["timezone_string"] . ')';
            $data[$key][$index++] = $val['v_ip_address'];
            $location = json_decode($val['v_ip_address_location']);
            $city = '';
            if (!empty($location)) {
                $city = $location->cityName;
                if (!empty($location->countryCode)) {
                    $country = Countries::where('country_code', strtoupper($location->countryCode))->first();
                    $city.=',' . $country['country_name'];
                }
            }
            $data[$key][$index++] = $city;
            if ($id == '') {
                $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['cid']) . '" title="Block"><i class="fa fa-ban"></i> Block </a>';


                // $action .= '<a class="edit btn default btn-sm yellow-gold mb5" rel="' . $val['id'] . '" href="' . ADMIN_URL . 'customer/edit/' . $val['id'] . '" title="Edit" ><i class="fa fa-edit"></i> Edit </a>';
                // if($auth_user->e_user_type == 'Admin'){
                //     $action .= '<a href="javascript:;" id="delete_record" rel="' . $val['id'] . '" delete-url="' . ADMIN_URL . 'customer/delete/' . $val['id'] . '" class="btn btn-sm btn-outline red mb5" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                // }

                $data[$key][$index++] = $action;
            }
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrRecords['total'];
        $return_data['recordsFiltered'] = $arrRecords['total'];
        $return_data['data_array'] = $arrRecords['data'];
        return $return_data;
    }

    public function removeCustomerLoginLogs($id = '') {

        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $query = new Customers;
        $query = $query->select('customers.v_cust_id', 'customers.id as cid', 'customers.v_firstname', 'customers.v_lastname', 'customers.v_city');
        if ($id != '') {
            $query = $query->where('customers.id', $hashids->decode($id)[0]);
        }
        $records = $query->get();
        $arrRecords = $records->toArray();

        if (!empty($arrRecords)) {
            foreach ($arrRecords as $val) {
                $query = new CustomerLoginLogs;
                $query = $query->select('customer_login_logs.id');
                $query = $query->join('customers', 'customers.id', '=', 'customer_login_logs.i_customer_id');
                $query = $query->where('customers.id', $val['cid']);
                $query = $query->orderBy('customer_login_logs.id', 'desc');
                $cllrecords = $query->limit(10)->get();
                $arrCllRecords = $cllrecords->toArray();
                if (!empty($arrCllRecords) && count($arrCllRecords) == 10) {
                    $ids = array_column($arrCllRecords, 'id');
                    $res = CustomerLoginLogs::whereNotIn('id', $ids)->where('i_customer_id', $val['cid'])->delete();
                }
            }
        }
    }

}
