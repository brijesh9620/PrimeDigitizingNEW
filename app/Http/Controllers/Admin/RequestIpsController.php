<?php

namespace App\Http\Controllers\Admin;

use Hash,
    Mail,
    Session,
    Redirect,
    Auth,
    DB;
use App\Models\AllowedIps;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Route;
use Hashids\Hashids;
use App\Models\Countries;

class RequestIpsController extends BaseController {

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
        return View('admin.requests.index', ['title' => 'Access Requests']);
    }

    public function anyListAjax($status = '', Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        if ($data) {
            $sortColumn = array('created_at', 'ip', 'country', 'remark', 'is_allowed');
            $query = new AllowedIps;
            $query = $query->select('allowed_ips.*');

            if (isset($data['search']['value']) && $data['search']['value'] != '') {
                $query = $query->where('ip', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('country', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('city', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('created_at', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value'] . '%'))));
            }

            if (isset($data['v_message']) && $data['v_message'] != '') {
                $query = $query->where('v_message', 'LIKE', '%' . trim($data['v_message']) . '%');
            }

            if (isset($data['from_created_at']) && $data['from_created_at'] != "") {
                $data['from_created_at'] = str_replace('/', '-', $data['from_created_at']);
                $data['from_created_at'] = Carbon::createFromFormat('d-m-Y', $data['from_created_at'])->format('Y-m-d 00:00:00');
                $query = $query->where('created_at', '>=', $data['from_created_at']);
            }

            if (isset($data['to_created_at']) && $data['to_created_at'] != "") {
                $data['to_created_at'] = str_replace('/', '-', $data['to_created_at']);
                $data['to_created_at'] = Carbon::createFromFormat('d-m-Y', $data['to_created_at'])->format('Y-m-d 23:59:59');
                $query = $query->where('created_at', '<=', $data['to_created_at']);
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
                $query = $query->orderBy('id', 'desc');
            }

            $result = $query->paginate($rec_per_page);
            $arrResult = $result->toArray();
            $data = array();
            $accessIds = [];
            foreach ($arrResult['data'] as $key => $val) {
                if ($val['e_read'] == '0') {
                    $accessIds[] = $val['id'];
                }
                $index = 0;
                $data[$key][$index++] = $val1['created_at'] = ($val['created_at'] != '' && $val['created_at'] != null) ? date('d/m/Y H:i A ', strtotime($val['created_at'])) : '';
                $data[$key][$index++] = $val['ip'];
                $city = '';
                if (!empty($val['city'])) {
                    $city = $val['city'];
                    if (!empty($val['country'])) {
                        $country = Countries::where('country_code', strtoupper($val['country']))->first();
                        $city.=',' . $country['country_name'];
                    }
                }
                $data[$key][$index++] = $city;
                $data[$key][$index++] = $val['remark'];
                $status = '';
                $btn = '';
                $ip_status = $val['is_allowed'] == '1' ? 'checked' : '';

                if ($val['is_allowed'] == 0 || $val['is_allowed'] == 2) {
                    $status = 'Requested';
                    if ($val['is_allowed'] == 2) {
                        $status = 'Inactive';
                    }
                    if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                        $btn .= '<div class="col-md-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary"><input type="checkbox" name="customer_status" data-id ="' . $hashids->encode($val['id']) . '" class="change-status" value="' . $val['is_allowed'] . '" ' . $ip_status . ' data-status="active"><span class="slider"></span></label></div>';
//                        $btn = '<a class="change-status edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" title=Allow" data-href="' . $hashids->encode($val['id']) . '" href="#change_action_modal" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-status="allow"><i class="fa fa-check-square-o mr-2"></i> Allow</a><a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 change-status mt-1" data-href="' . $hashids->encode($val['id']) . '" title="Deny" href="#change_action_modal" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-status="deny"><i class="fa fa-close mr-2"></i> Deny</a>';
                    }
                } else if ($val['is_allowed'] == 1) {
                    $status = 'Active';
                    if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                        $btn .= '<div class="col-md-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary"><input type="checkbox" name="customer_status" data-id ="' . $hashids->encode($val['id']) . '" class="change-status" value="' . $val['is_allowed'] . '" ' . $ip_status . ' data-status="inactive"><span class="slider"></span></label></div>';
//                        $btn = '<a class="change-status edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" title="Inactive" data-href="' . $hashids->encode($val['id']) . '" href="#change_action_modal" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-status="inactive"><i class="fa fa-close mr-2"></i> Inactive</a>';
                    }
                }
                if ($city == '') {
//                    $btn .= '<div class="col-md-6"><a class="check-location edit btn default btn-sm btn-outline-primary ml-2 yellow-gold" title="Check Location" data-id="' . $hashids->encode($val['id']) . '" data-ip="' . $val['ip'] . '" href="javascript:void(0);"><i class="fa fa-close mr-2"></i> Check Location</a></div>';
                }
                $data[$key][$index++] = $status;
                $data[$key][$index++] = $btn;

                if ($accessIds) {
                    AllowedIps::whereIn('id', $accessIds)->update(['e_read' => '1']);
                }
            }
            $return_data['data'] = $data;
            $return_data['recordsTotal'] = $arrResult['total'];
            $return_data['recordsFiltered'] = $arrResult['total'];
//            $return_data['data_array'] = $arrResult['data'];
            return $return_data;
        }
    }

    public function changeStatus($status = '', $id = '', Request $request) {
        if ($status != '' && $id != '') {
            $data = $request->all();
            $hashids = new Hashids();
            $id = $hashids->decode($id)[0];
            $ips = AllowedIps::where('id', $id)->first();
            if ($ips) {
                if ($status == 'allow' || $status == 'active') {
                    $ips->is_allowed = 1;
                } else if ($status == 'deny' || $status == 'inactive') {
                    $ips->is_allowed = 2;
                }
                $ips->remark = $data['change_status_remark'];
                if ($ips->save()) {
                    return "TRUE";
                } else {
                    return "FALSE";
                }
            } else {
                return "FALSE";
            }
        } else {
            return "FALSE";
        }
    }

    public function checkLocation($ip = '', $id = '', Request $request) {
        if ($ip != '' && $id != '') {
            echo $ip;
            echo $id;
            die;
            $data = $request->all();
            $hashids = new Hashids();
            $id = $hashids->decode($id)[0];
            $ips = AllowedIps::where('id', $id)->first();
            if ($ips) {
                if ($status == 'allow' || $status == 'active') {
                    $ips->is_allowed = 1;
                } else if ($status == 'deny' || $status == 'inactive') {
                    $ips->is_allowed = 2;
                }
                $ips->remark = $data['change_status_remark'];
                if ($ips->save()) {
                    return "TRUE";
                } else {
                    return "FALSE";
                }
            } else {
                return "FALSE";
            }
        } else {
            return "FALSE";
        }
    }

}

?>