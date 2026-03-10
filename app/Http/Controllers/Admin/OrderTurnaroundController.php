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
use App\Models\OrderTurnaround;
use App\Models\CustomerLoginLogs;
use Hashids\Hashids;
use Illuminate\Support\Facades\Storage;
class OrderTurnaroundController extends Controller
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
        return View('admin.turnaround.index', array('title' => 'Turnaround', 'auth_user' => $auth_user));
    }
    
    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('id', 'text', '', '', 'is_active','created_at');
        $query = new OrderTurnaround;
        $query = $query->where('is_deleted', 0);
        if(isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('text', 'LIKE', '%' . $data['search']['value']. '%');
        }
        if (isset($data['id']) && $data['id'] != '') {
            $query = $query->where('id', 'LIKE', '%' . $data['id'] . '%');
        }
        if (isset($data['text']) && $data['text'] != '') {
            $query = $query->where('text', 'LIKE', '%' . $data['text'] . '%');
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
            $data[$key][$index++] = $val['text'];
            $data[$key][$index++] = $val['v_image'] !== null && Storage::disk('s3')->exists(TURNAROUND_PATH . '/' . $val['v_image']) ? '<img src="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_image'],'turnaround') . '">' : '';
            $data[$key][$index++] = $val['v_image'] !== null && Storage::disk('s3')->exists(TURNAROUND_PATH . '/' . $val['v_image']) ? '<img src="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_active_image'],'turnaround') . '" style="background-color: #000;">' : '';
            $status = $val['is_active'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="'.$hashids->encode($val['id']).'" class="customer_sew_out" id="status" value="'.$val['is_active'].'" '.$status.' '. ($auth_user->e_user_type == 'Admin' ? '' : 'disabled').'>
                            <span class="slider"></span>
                        </label>
                    </div>';
            $action = "";
            if ($auth_user->e_user_type != 'Support') {
                /*$action .= '<a class="edit btn btn-sm btn-outline-primary mr-2 mb-1" rel="' . $hashids->encode($val['id']) . '" id="edit_application" href="javascript:;" edit-url="' . ADMIN_URL . 'order-turnaround/edit/' . $hashids->encode($val['id']) . '" title="Edit" ><i class="fa fa-edit"></i> Edit </a>';

                if ($auth_user->e_user_type == 'Admin') {
                    $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'order-turnaround/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                }*/
                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                        $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" id="edit_application" href="javascript:;" edit-url="' . ADMIN_URL . 'order-turnaround/edit/' . $hashids->encode($val['id']) . '" title="Edit" ><i class="fa fa-edit"></i> Edit </a>';

                                        $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'order-turnaround/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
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
        return View('admin.turnaround.create-or-edit', array('title' => 'Create Turnaround'));
    }

    public function store(Request $request) {
        $data = $request->all();
        $type = ($request->query('type')) ? $request->query('type') : '';
        $validator = Validator::make($data, [
                    "text" => 'required',
                    //"is_active" => 'required',
        ],
        [
            "text.required" => 'The text field is required',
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
            $record = new OrderTurnaround;
            $record->text = $data['text'];
            $record->is_deleted = 0;
            $record->is_active = $status;
            if ($request->has('v_image')) {
                $file = $request->file('v_image');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                $filePath = TURNAROUND_PATH;
                $files_name = TURNAROUND_PATH . '/' . $fileName;
                $request_status = $s3->putObject([
                    'Bucket' => $bucket,
                    'Key' => $filePath . "/" . $fileName,
                    'SourceFile' => $file,
                    'ContentType' => $file->getMimeType(),
                    'ACL' => ACL_VISIBILITY,
                    'CacheControl' => CACHE_CONTROL,
                ]);
                if ($request_status) {
                    $filename = $fileName;
                    $record->v_image = $filename;
                }
            }

            if ($request->has('v_active_image')) {
                $file = $request->file('v_active_image');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                $filePath = TURNAROUND_PATH;
                $files_name = TURNAROUND_PATH . '/' . $fileName;
                $request_status = $s3->putObject([
                    'Bucket' => $bucket,
                    'Key' => $filePath . "/" . $fileName,
                    'SourceFile' => $file,
                    'ContentType' => $file->getMimeType(),
                    'ACL' => ACL_VISIBILITY,
                    'CacheControl' => CACHE_CONTROL,
                ]);
                if ($request_status) {
                    $filename = $fileName;
                    $record->v_active_image = $filename;
                }
            }
            if ($record->save()) {
                Session::remove('msg');
                Session::flash('success-message', 'Turnaround added.');
            }
            return '';
        }
    }
    public function anyEdit(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $current_user = auth()->guard('admin')->user();
        $data = $request->all();
        $record = OrderTurnaround::find($id);

        if ($record) {
            if ($data) {
                
                $validator = Validator::make($data, [
                    "text" => 'required',
                ],
                [
                    "text.required" => 'The text field is required',
                    "is_active.required" => 'The status field is required',
                ]    
            );

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if(isset($data['is_active']) && $data['is_active'] != '' && $data['is_active'] == "on") {
                        $status = "1";
                    }
                    $record->text = $data['text'];
                    $record->is_active = $status;
                    if ($request->has('v_image')) {
                        $file = $request->file('v_image');
                        $s3 = $this->getS3Client();
                        $bucket = $this->getS3Bucket();
                        $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                        $filePath = TURNAROUND_PATH;
                        $files_name = TURNAROUND_PATH . '/' . $fileName;
                        $request_status = $s3->putObject([
                            'Bucket' => $bucket,
                            'Key' => $filePath . "/" . $fileName,
                            'SourceFile' => $file,
                            'ContentType' => $file->getMimeType(),
                            'ACL' => ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);
                        if ($request_status) {
                            $filename = $fileName;
                            $record->v_image = $filename;
                        }
                    }

                    if ($request->has('v_active_image')) {
                        $file = $request->file('v_active_image');
                        $s3 = $this->getS3Client();
                        $bucket = $this->getS3Bucket();
                        $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                        $filePath = TURNAROUND_PATH;
                        $files_name = TURNAROUND_PATH . '/' . $fileName;
                        $request_status = $s3->putObject([
                            'Bucket' => $bucket,
                            'Key' => $filePath . "/" . $fileName,
                            'SourceFile' => $file,
                            'ContentType' => $file->getMimeType(),
                            'ACL' => ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);
                        if ($request_status) {
                            $filename = $fileName;
                            $record->v_active_image = $filename;
                        }
                    }
                    if ($record->save()) {
                        Session::flash('success-message', 'Turnaround updated');
                    }
                    return '';
                }
            } else {
                return View('admin.turnaround.edit-ajax', array('record' => $record, 'title' => 'Edit Turnaround', 'id' => $hashids->encode($record->id)))->render();
            }
        }

        return redirect(ADMIN_URL . 'order-turnaround');
    }
    public function getDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = OrderTurnaround::find($id);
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
                if (OrderTurnaround::whereIn('id', $data['ids'])->update(array('is_active' => '1'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Inactive') {
                if (OrderTurnaround::whereIn('id', $data['ids'])->update(array('is_active' => '0'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Delete') {
                $application_data = OrderTurnaround::whereIn('id', array_values($data['ids']))->get();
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
        $record = OrderTurnaround::find($id);
        if ($record) {
                    $record->is_active = $data['is_active'];
                    if ($record->save()) {
                        return 'TRUE';
                    }
        }
        return 'FALSE';
    }
}
