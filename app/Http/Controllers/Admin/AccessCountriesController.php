<?php

namespace App\Http\Controllers\Admin;

use Hash,
    Session,
    Mail,
    Validator,
    DB,
    Redirect,
    Auth;
use App\Models\AllowedIps;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Route;
use Hashids\Hashids;
use App\Models\Countries;
use App\Models\AccessCountries;

class AccessCountriesController extends BaseController {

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
        $Countries = Countries::get();
        $access_countries = AccessCountries::select('country_id')->where('is_allowed', 1)->get()->pluck('country_id')->toArray();
        return View('admin.access_countries.index', ['title' => 'Access Countries', 'Countries' => $Countries, 'access_countries' => $access_countries]);
    }

    public function anyListAjax($status = '', Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        if ($data) {
            $sortColumn = array('country_code', 'is_allowed');
            $query = new AccessCountries;
            $query = $query->select('site_access_countries.*', 'countries.country_code', 'countries.country_name');
//            $query = $query->with(['countries']);
            $query = $query->join('countries', 'countries.country_id', '=', 'site_access_countries.country_id');

            if (isset($data['search']['value']) && $data['search']['value'] != '') {
                $query = $query->where('ip', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('country', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('city', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('created_at', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value'] . '%'))));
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
            foreach ($arrResult['data'] as $key => $val) {
                $index = 0;
                $data[$key][$index++] = '[' . $val['country_code'] . '] - ' . $val['country_name'];
                $status = 'Inactive';
                $btn = '';
                $con_status = $val['is_allowed'] == '1' ? 'checked' : '';

                if ($val['is_allowed'] == 1) {
                    $status = 'Active';
                    if (auth()->guard('admin')->user()->e_user_type == 'Admin') {
                        $btn .= '<div class="col-md-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary"><input type="checkbox" name="is_allowed" data-id ="' . $hashids->encode($val['id']) . '" class="change-country-status" value="' . $val['is_allowed'] . '" ' . $con_status . ' data-status="active"><span class="slider"></span></label></div>';
                    }
                }
//                $data[$key][$index++] = $status;
//                $data[$key][$index++] = $btn;
            }
            $return_data['data'] = $data;
            $return_data['recordsTotal'] = $arrResult['total'];
            $return_data['recordsFiltered'] = $arrResult['total'];
            return $return_data;
        }
    }

    public function store(Request $request) {
        $data = $request->all();
        $validator = Validator::make($data, [
                    "country_id" => 'required',
                        ], [
                    "country_id.required" => 'The country field is required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->input());
        } else {
            $access_countries = AccessCountries::truncate();
            if (!empty($data['country_id'])) {
                foreach ($data['country_id'] as $country) {
                    $add_data[] = array('country_id' => $country);
                }
                AccessCountries::insert($add_data);
                Session::remove('msg');
                Session::flash('success-message', 'Country updated.');
            }
            return '';
        }
    }

}

?>