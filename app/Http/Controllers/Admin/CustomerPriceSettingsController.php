<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\CustomerPriceSettings;
use App\Models\OrderApplications;
use Illuminate\Support\Facades\Storage;
use Session,
    Validator,
    DB;
use Hashids\Hashids;

class CustomerPriceSettingsController extends BaseController {

    public function __construct() {
        $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user->e_user_type != 'Admin' && $auth_user->e_user_type != 'Support') {
                return redirect(ADMIN_PATH . 'dashboard');
            }
            return $next($request);
        });
    }

    public function getIndex() {
        $auth_user = auth()->guard('admin')->user();
        return View('admin.customer-price-settings.index', array('title' => 'Customer Price Settings', 'auth_user' => $auth_user));
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('id', 'name', 'description', 'no_of_orders', 'created_at');
        $query = new CustomerPriceSettings;
        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('description', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('name', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('no_of_orders', 'LIKE', '%' . $data['search']['value'] . '%');
        }
        if (isset($data['name']) && $data['name'] != '') {
            $query = $query->where('name', 'LIKE', '%' . $data['name'] . '%');
        }
        if (isset($data['description']) && $data['description'] != '') {
            $query = $query->where('description', 'LIKE', '%' . $data['description'] . '%');
        }
        if (isset($data['no_of_orders']) && $data['no_of_orders'] != '') {
            $query = $query->where('no_of_orders', 'LIKE', '%' . $data['no_of_orders'] . '%');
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
            $query = $query->orderBy('id', 'asc');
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
            $data[$key][$index++] = $val['name'];
            $data[$key][$index++] = $val['description'];
            $data[$key][$index++] = $val['no_of_orders'];
            $action = "";
            if ($auth_user->e_user_type != 'Support') {
                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                $action .= '<a class="dropdown-item" id="edit_application" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" edit-url="' . ADMIN_URL . 'customer-price-settings/edit/' . $hashids->encode($val['id']) . '" title="Edit" ><i class="fa fa-edit"></i> Edit </a>';

                $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'customer-price-settings/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                $action .= '</div></div></div>';
            }

            $data[$key][$index++] = $action;
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrRecords['total'];
        $return_data['recordsFiltered'] = $arrRecords['total'];
        $return_data['data_array'] = $arrRecords['data'];
        return $return_data;
    }

    public function store(Request $request) {
        $data = $request->all();
        $validator = Validator::make($data, [
                    "name" => 'required',
                    "description" => 'required',
                    "no_of_orders" => 'required',
                        ], [
                    "name.required" => 'The name field is required',
                    "description.required" => 'The description field is required',
                    "no_of_orders.required" => 'The No. of orders field is required',
                        ]
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->input());
        } else {
            $record = new CustomerPriceSettings;
            $record->name = $data['name'];
            $record->description = $data['description'];
            $record->no_of_orders = $data['no_of_orders'];
            if ($record->save()) {
                Session::remove('msg');
                Session::flash('success-message', 'Customer price settings added.');
            }
            return '';
        }
    }

    public function anyEdit(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $current_user = auth()->guard('admin')->user();
        $data = $request->all();
        $record = CustomerPriceSettings::find($id);

        if ($record) {
            if ($data) {
                $validator = Validator::make($data, [
                            "name" => 'required',
                            "description" => 'required',
                            "no_of_orders" => 'required',
                                ], [
                            "name.required" => 'The name field is required',
                            "description.required" => 'The description field is required',
                            "no_of_orders.required" => 'The No. of orders field is required',
                                ]
                );

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $record->name = $data['name'];
                    $record->description = $data['description'];
                    $record->no_of_orders = $data['no_of_orders'];
                    if ($record->save()) {
                        Session::flash('success-message', 'Customer price settings updated');
                    }
                    return '';
                }
            } else {
                return View('admin.customer-price-settings.edit-ajax', array('record' => $record, 'title' => 'Edit Customer price settings', 'id' => $hashids->encode($record->id)))->render();
            }
        }

        return redirect(ADMIN_URL . 'customer-price-settings');
    }

    public function getDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = CustomerPriceSettings::find($id);
        if (!empty($record)) {
            $record->deleted_at = Carbon::now();
            if ($record->save()) {
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

}
