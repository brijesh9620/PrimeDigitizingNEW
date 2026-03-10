<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Hash,
    Session,
    Validator,
    DB;
use App\Models\Admin;
use App\Models\Orders;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Hashids\Hashids;

class AdminUserController extends BaseController {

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
        return View('admin.admin_user.index', array('title' => 'Admin User', 'auth_user' => $auth_user));
    }

    public function anyListAjax(Request $request) { //User Listing
        $id_count = Admin::count();
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('v_admin_id', DB::raw('CONCAT(v_firstname, " ", v_lastname)'), 'v_username', 'v_email', 'e_user_type', 'e_status');
        $query = new Admin;

        $query = $query->where("id", "!=", $auth_user->id)->where('is_delete', "0");

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('v_admin_id', 'LIKE', '"%' . $data['search']['value'] . '%"')->orWhere(DB::raw('CONCAT(v_firstname, " ", v_lastname)'), 'LIKE', '"%' . $data['search']['value'] . '%"')->orWhere('v_email', 'LIKE', '"%' . $data['search']['value'] . '%"')->orWhere('v_username', 'LIKE', '"%' . $data['search']['value'] . '%"')->orWhere('e_user_type', 'LIKE', '"%' . $data['search']['value'] . '%"');
        }
        //$query = $query->toSql();
        //pr($query,1);

        if (isset($data['v_manager_firstname']) && $data['v_manager_firstname'] != '') {
            $query = $query->whereHas('manager', function($q) use($data) {
                $q = $q->where(DB::raw('CONCAT(v_firstname, " ", v_lastname)'), 'LIKE', '%' . $data['v_manager_firstname'] . '%');
            });
        }

        if (isset($data['v_firstname']) && $data['v_firstname'] != '') {
            $query = $query->where(DB::raw('CONCAT(v_firstname, " ", v_lastname)'), 'LIKE', '%' . $data['v_firstname'] . '%');
        }
        if (isset($data['user_id']) && $data['user_id'] != '') {
            $query = $query->where('v_admin_id', 'LIKE', '%' . $data['user_id'] . '%');
        }
        if (isset($data['v_email']) && $data['v_email'] != '') {
            $query = $query->where('v_email', 'LIKE', '%' . $data['v_email'] . '%');
        }
        if (isset($data['v_username']) && $data['v_username'] != '') {
            $query = $query->where('v_username', 'LIKE', '%' . $data['v_username'] . '%');
        }
        if (isset($data['e_user_type']) && $data['e_user_type'] != '') {
            $query = $query->where('e_user_type', $data['e_user_type']);
        }
        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', $data['e_status']);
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
            $query = $query->orderBy('e_status', 'asc');
            $query = $query->orderBy('created_at', 'desc');
        }
        //$query = $query->toSql();
        //pr($query, 1);
        $users = $query->paginate($rec_per_page);

        $arrUsers = $users->toArray();
        $data = array();


        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = $val['v_admin_id'];
            $data[$key][$index++] = $val['v_firstname'] . ' ' . $val['v_lastname'];
            $data[$key][$index++] = $val['v_username'];
            $data[$key][$index++] = $val['v_email'];
            $data[$key][$index++] = $val['e_user_type'] == 'Support' ? 'Support User' : $val['e_user_type'];
            $status = $val['e_status'] == 'Active' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="admin_user_status" value="' . $val['e_status'] . '" ' . $status . '>
                            <span class="slider"></span>
                        </label>
                    </div>';

            $action = '<div class="actions">';
            $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
            $action .= '<a class="dropdown-item" href="javascript:;" id="edit_application" rel="' . $hashids->encode($val['id']) . '" edit-url="' . ADMIN_URL . 'users/edit/' . $hashids->encode($val['id']) . '" title="Edit" edit-for="Users"><i class="fa fa-edit"></i> Edit </a>';

            $action .= '<a class="dropdown-item copy-login-link" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" data-href="' . ADMIN_URL . 'login-as-admin-user/' . $hashids->encode($val['id']) . '" title="Copy Login Link" ><i class="fa fa-lock"></i> Copy Login Link </a>';

            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '"  delete-url="' . ADMIN_URL . 'users/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            $action .= '</div></div></div>';
            $action .= '</div>';
            /* $action = '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" href="javascript:;" id="edit_application" rel="' . $hashids->encode($val['id']) . '" edit-url="' . ADMIN_URL . 'users/edit/' . $hashids->encode($val['id']) . '" title="Edit" edit-for="Users"><i class="fa fa-edit"></i> Edit </a>';

              $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '"  delete-url="' . ADMIN_URL . 'users/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>'; */


            $data[$key][$index++] = $action;
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrUsers['total'];
        $return_data['recordsFiltered'] = $arrUsers['total'];
        $return_data['data_array'] = $arrUsers['data'];
        return $return_data;
    }

    public function anyAdd(Request $request) {
        $current_user = auth()->guard('admin')->user();
        $id_count = Admin::count();
        $id = $current_user->id;
        $inputs = $request->all();
        if ($inputs) {
            $records = new Admin;
            $validator = Validator::make($request->all(), array(
//                        "v_email" => 'unique:administrator,v_email,NULL,id,deleted_at,NULL',
                        "v_email" => 'nullable|sometimes|unique:administrator,v_email,NULL,id,deleted_at,NULL',
                        "v_username" => 'required|unique:administrator,v_username,NULL,id,deleted_at,NULL'
            ));

            $attributeNames = array(
                'v_email' => 'Email',
                'v_username' => 'Username',
            );

            $validator->setAttributeNames($attributeNames);

            if ($validator->fails()) {
                return $validator->errors();
            } else {
                $status = INACTIVE_STATUS;
                if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                    $status = ACTIVE_STATUS;
                }

                $records->v_admin_id = 'PD' . str_pad(($id_count + 1), 5, "0", STR_PAD_LEFT);
                $records->v_email = trim($inputs['v_email']);
                $records->v_username = trim($inputs['v_username']);
                $records->v_firstname = trim($inputs['v_firstname']);
                $records->v_lastname = trim($inputs['v_lastname']);
                $records->e_status = $status;
                $records->e_user_type = trim($inputs['e_user_type']);
                $records->created_at = Carbon::now();
                // checking two passwords
                if ($inputs['password'] != "" && $inputs['cpassword'] != "" && $inputs['password'] == $inputs['cpassword']) {
                    $records->password = Hash::make($inputs['password']);
                }
                if ($records->save()) {
                    $id = $records->id;
                    Session::flash('success-message', 'New User added.');
                    return '';
                }
            }
        } else {
            $managers = Admin::where('e_user_type', 'Manager')->select(DB::raw('CONCAT(v_firstname, " ", v_lastname) as name'), 'id')->pluck('name', 'id');

            return View('admin.admin_user.add_admin_user', array('title' => 'Add User', 'managers' => $managers));
        }
        return redirect(ADMIN_URL . 'users');
    }

    public function anyEdit(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $current_user = auth()->guard('admin')->user();
        $inputs = $request->all();
        if ($id != $current_user->id) {
            $records = Admin::find($id);
            if ($records) {
                if ($inputs) {
                    $validator = Validator::make($request->all(), array(
                                "v_email" => 'unique:administrator,v_email,' . $id . ',id,deleted_at,NULL',
                                "v_username" => 'required|unique:administrator,v_username,' . $id . ',id,deleted_at,NULL'
                    ));

                    $attributeNames = array(
                        'v_email' => 'Email',
                        'v_username' => 'Username',
                    );

                    $validator->setAttributeNames($attributeNames);
                    if ($validator->fails()) {
                        return $validator->errors();
                    } else {
                        $status = "Inactive";
                        if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                            $status = "Active";
                        }
                        $records->v_email = trim($inputs['v_email']);
                        $records->v_username = trim($inputs['v_username']);
                        $records->v_firstname = trim($inputs['v_firstname']);
                        $records->v_lastname = trim($inputs['v_lastname']);
                        $records->e_status = $status;
                        $records->e_user_type = trim($inputs['e_user_type']);
                        // checking two passwords
                        if ($inputs['password'] != "" && $inputs['cpassword'] != "" && $inputs['password'] == $inputs['cpassword']) {
                            $records->password = Hash::make($inputs['password']);
                        }
                        if ($records->save()) {
                            Session::flash('success-message', 'User updated.');
                            return '';
                        }
                    }
                } else {
                    $managers = Admin::where('id', '!=', $id)->where('e_user_type', 'Manager')->select(DB::raw('CONCAT(v_firstname, " ", v_lastname) as name'), 'id')->pluck('name', 'id');
                    return View('admin.admin_user.edit-ajax', array('record' => $records, 'title' => 'Edit User', 'managers' => $managers, 'id' => $hashids->encode($records->id)))->render();
                }
            }
        }
        //return redirect(ADMIN_URL . 'users');
    }

    public function postChangeStatus(Request $request) {
        $data = $request->all();
        if (!empty($data)) {
            if ($data['data'] == 'true') {
                $status = 'Active';
            } else {
                $status = 'Inactive';
            }
            $user = Admin::find($data['id']);
            $user->e_status = $status;
            if ($user->save()) {
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        }
        return "TRUE";
    }

    public function getDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $user = Admin::find($id);
        if (!empty($user)) {
            $exist_user_count = Admin::onlyTrashed()->where('v_email', 'LIKE', '%dl_' . $user->v_email)->count();
            if ($exist_user_count > 0) {
                $user->v_email = ($exist_user_count + 1) . '_dl_' . $user->v_email;
                $user->v_username = ($exist_user_count + 1) . '_dl_' . $user->v_username;
                $user->is_delete = 1;
                $user->e_status = 'Inactive';
            } else {
                $user->v_email = '1_dl_' . $user->v_email;
                $user->v_username = '1_dl_' . $user->v_username;
                $user->is_delete = 1;
                $user->e_status = 'Inactive';
            }

            if ($user->save()) {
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
                if (Admin::whereIn('id', $data['ids'])->update(array('e_status' => ACTIVE_STATUS))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Inactive') {
                if (Admin::whereIn('id', $data['ids'])->update(array('e_status' => INACTIVE_STATUS))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Delete') {
                $user_data = Admin::whereIn('id', array_values($data['ids']))->get();
                if ($user_data) {
                    foreach ($user_data as $data) {
                        $exist_user_count = Admin::onlyTrashed()->where('v_email', 'LIKE', '%dl_' . $data->v_email)->count();
                        if ($exist_user_count > 0) {
                            $data->v_email = ($exist_user_count + 1) . '_dl_' . $data->v_email;
                            $data->v_username = ($exist_user_count + 1) . '_dl_' . $data->v_username;
                        } else {
                            $data->v_email = '1_dl_' . $data->v_email;
                            $data->v_username = '1_dl_' . $data->v_username;
                        }
                        $data->save();
                        $data->delete();
                    }
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        }
    }

    public function editStatus(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = Admin::find($id);

        if ($record) {
            $record->e_status = $data['e_status'] == '1' ? 'Active' : 'Inactive';
            if ($record->save()) {
                if ($record->e_status == 'Inactive') {
                    $order = Orders::where('i_order_status_id', '5')->where('i_designer_id', $record->id)->update(['i_order_status_id' => '1', 'i_designer_id' => null]);
                    $order = Orders::where('i_order_status_id', '7')->Where('is_paid_order_reopend', '1')->where('i_designer_id', $record->id)->update(['i_designer_id' => null]);
                }
                return 'TRUE';
            }
        }
        return 'FALSE';
    }
}
