<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Hash,
    Session,
    Validator,
    DB,
    Redirect,
    Auth;
use App\Models\DesignCategory;
use App\Models\CustomerLoginLogs;
use Hashids\Hashids;

class DesignCategoryController extends Controller
{
      //
      public function __construct() {
        //$this->block_ip();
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
        return View('admin.design-category.index', array('title' => 'Design Category', 'auth_user' => $auth_user));
    }
    
    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('id', 'name', 'is_active','created_at');
        $query = new DesignCategory;
        $query = $query->where('is_deleted', 0);
        if(isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('name', 'LIKE', '%' . $data['search']['value']. '%');
        }
        if (isset($data['id']) && $data['id'] != '') {
            $query = $query->where('id', 'LIKE', '%' . $data['id'] . '%');
        }
        if (isset($data['name']) && $data['name'] != '') {
            $query = $query->where('name', 'LIKE', '%' . $data['name'] . '%');
        }
        if (isset($data['is_active']) && $data['is_active'] != '') {
            $query = $query->where('is_active', 'LIKE', '%' . $data['is_active'] . '%');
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
        if(isset($data['order'])) {
            $sort_order = $data['order']['0']['dir'];
            $order_field = $sortColumn[$data['order']['0']['column']];
        }
        if ($sort_order != '' && $order_field != '') {
            $query = $query->orderBy($order_field, $sort_order);
        } else {
            $query = $query->orderBy('is_active', 'desc');
            $query = $query->orderBy('id', 'asc');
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
            $data[$key][$index++] = ++$index_id;
            $data[$key][$index++] = $val['name'];
            $status = $val['is_active'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="'.$hashids->encode($val['id']).'" class="customer_sew_out" id="status" value="'.$val['is_active'].'" '.$status.' '. ($auth_user->e_user_type == 'Admin' ? '' : 'disabled').'>
                            <span class="slider"></span>
                        </label>
                    </div>';
            $action = "";
            if ($auth_user->e_user_type != 'Support') {
                /*$action .= '<a class="edit btn default btn-sm yellow-gold mb5 btn-outline-primary mr-2 mb-1" id="edit_application" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" edit-url="' . ADMIN_URL . 'order-stitch-file/edit/' . $hashids->encode($val['id']) . '" title="Edit" ><i class="fa fa-edit"></i> Edit </a>';

                if ($auth_user->e_user_type == 'Admin') {
                    $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'order-stitch-file/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                }*/
                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                        $action .= '<a class="dropdown-item" id="edit_application" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" edit-url="' . ADMIN_URL . 'design-category/edit/' . $hashids->encode($val['id']) . '" title="Edit" ><i class="fa fa-edit"></i> Edit </a>';

                                        $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'design-category/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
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
    public function create() {
        return View('admin.design-category.create-or-edit', array('title' => 'Create design category'));
    }

    public function store(Request $request) {
        $data = $request->all();
        $type = ($request->query('type')) ? $request->query('type') : '';
        $validator = Validator::make($data, [
                    "name" => 'required',
                    //"is_active" => 'required',
        ],
        [
            "name.required" => 'The name field is required',
            "is_active.required" => 'The status field is required',]    
    );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->input());
        } else {
           // $lastUser = OrderApplications::orderBy('id', 'desc')->first();
            $status = "0";
            if(isset($data['is_active']) && $data['is_active'] != '' && $data['is_active'] == "on") {
                $status = "1";
            }
            $record = new DesignCategory;
            $record->name = $data['name'];
            $record->is_deleted = 0;
            $record->is_active = $status;
            if ($record->save()) {
                Session::remove('msg');
                Session::flash('success-message', 'Design category file added.');
            }
            return '';
        }
    }
    public function anyEdit(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $current_user = auth()->guard('admin')->user();
        $data = $request->all();
        $record = DesignCategory::find($id);

        if ($record) {
            if ($data) {
                $validator = Validator::make($data, [
                    "name" => 'required',
                ],
                [
                    "name.required" => 'The name field is required',
                ]    
            );

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if(isset($data['is_active']) && $data['is_active'] != '' && $data['is_active'] == "on") {
                        $status = "1";
                    }
                    $record->name = $data['name'];
                    $record->is_active = $status;
                    if ($record->save()) {
                        Session::flash('success-message', 'Design category file updated');
                    }
                    return '';
                }
            } else {

                return View('admin.design-category.edit-ajax', array('record' => $record, 'title' => 'Edit Design category', 'id' => $hashids->encode($record->id)))->render();
            }
        }

        return redirect(ADMIN_URL . 'design-category');
    }
    public function getDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = DesignCategory::find($id);
        if (!empty($record)) {
            $record->is_deleted = 1;
            if ($record->save()) {
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }
    public function postBulkAction(Request $request) {
        $data = $request->all();
        if (count($data) > 0) {
            $hashids = new Hashids();
            foreach ($data['ids'] as $i => $d_id) {
                $data['ids'][$i] = $hashids->decode($d_id)[0];
            }
            if ($data['action'] == 'Active') {
                if (DesignCategory::whereIn('id', $data['ids'])->update(array('is_active' => '1'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Inactive') {
                if (DesignCategory::whereIn('id', $data['ids'])->update(array('is_active' => '0'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Delete') {
                $application_data = DesignCategory::whereIn('id', array_values($data['ids']))->get();
                if ($application_data) {
                    foreach ($application_data as $data) {
                        $data->is_deleted = 1;
                        $data->save();
                    }
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        }
    }

    public function editStatus(Request $request, $id){
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        //$current_user = auth()->guard('admin')->user();
        $data = $request->all();
        $record = DesignCategory::find($id);
        if ($record) {
                    $record->is_active = $data['is_active'];
                    if ($record->save()) {
                        return 'TRUE';
                    }
        }
        return 'FALSE';
    }
}
