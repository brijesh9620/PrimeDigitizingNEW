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
use App\Models\Customers;
use App\Models\OrderApplications;
use App\Models\EmailTemplate,
    App\Models\Notifications;
use App\Models\CustomerLoginLogs;
use Mail;
use Carbon\Carbon;
use App\Jobs\SendEmailJob;
use Hashids\Hashids;
use Illuminate\Support\Facades\Storage;

class OrderApplicationsController extends Controller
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
        $application_count = OrderApplications::where('type' , 'Embroidery')->where('is_deleted' , '0')->count();
        $auth_user = auth()->guard('admin')->user();
        return View('admin.applications.index', array('title' => 'Application', 'auth_user' => $auth_user, 'application_count' => $application_count));
    }
    
    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('id', 'name', 'type','sequence_no','','', 'is_active','created_at');
        $query = new OrderApplications;
        $query = $query->where('is_deleted', 0);
        if(isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('name', 'LIKE', '%' . $data['search']['value']. '%')->orWhere('type', 'LIKE', '%' . $data['search']['value'] . '%');
        }
        if (isset($data['id']) && $data['id'] != '') {
            $query = $query->where('id', 'LIKE', '%' . $data['id'] . '%');
        }
        if (isset($data['name']) && $data['name'] != '') {
            $query = $query->where('name', 'LIKE', '%' . $data['name'] . '%');
        }
        if (isset($data['type']) && $data['type'] != '') {
            $query = $query->where('type', 'LIKE', '%' . $data['type'] . '%');
        }
        if (isset($data['is_active']) && $data['is_active'] != '') {
            $query = $query->where('is_active', 'LIKE', '%' . $data['is_active'] . '%');
        }
        
        // if (isset($data['v_cust_id']) && $data['v_cust_id'] != '') {
        //     $query = $query->where('v_cust_id', 'LIKE', '%' . $data['v_cust_id'] . '%');
        // }

        // if (isset($data['e_status']) && $data['e_status'] != '') {
        //     $query = $query->where('e_status', "=", $data['e_status']);
        // }

        $rec_per_page = REC_PER_PAGE;
        if (isset($data['length'])) {
            if ($data['length'] == '-1') {
                $rec_per_page = '';
            } else {
                $rec_per_page = $data['length'];
            }
        }

        if($data['draw'] > 1){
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
                $query = $query->orderBy('created_at', 'desc');
            }
        } else {
            $query = $query->orderBy('is_active', 'desc');
            $query = $query->orderBy('created_at', 'desc');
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
            $data[$key][$index++] =  ++$index_id;  
            $data[$key][$index++] = $val['name'];
            $data[$key][$index++] = $val['type'];
            $data[$key][$index++] = $val['sequence_no'];

            $html = '';
            $v_image = [];
            if (isset($val['v_image']) && $val['v_image'] != '') {
                $v_image = json_decode($val['v_image']);
                if (json_last_error() !== 0) {
                    $v_image[] = $val['v_image'];
                }
            }
            $html = '';
            if(isset($v_image) && !empty($v_image)){
                foreach($v_image as $image){
                    if(Storage::disk('s3')->exists(APPLICATION_PATH . '/' . $image)){
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'application');
                        $html .= '<img src="' . $generate_url . '" style="display: inline-block; max-height: 100px;margin-left: 10px;">';
                    }
                }
            }

            $data[$key][$index++] = $html;
            $html = '';
            $v_active_image = [];
            if (isset($val['v_active_image']) && $val['v_active_image'] != '') {
                $v_active_image = json_decode($val['v_active_image']);
                if (json_last_error() !== 0) {
                    $v_active_image[] = $val['v_active_image'];
                }
            }
            $html = '';
            if(isset($v_active_image) && !empty($v_active_image)){
                foreach($v_active_image as $img){
                    if(Storage::disk('s3')->exists(APPLICATION_PATH . '/' . $img)){
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($img,'application');
                        $html .= '<img src="' . $generate_url . '" style="background-color: #000;display: inline-block; max-height: 100px;margin-left: 10px;">';
                    }
                }
            }
            $data[$key][$index++] = $html;
            $status = $val['is_active'] == '1' ? 'checked' : '';

            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="application_status" value="' . $val['is_active'] . '" ' . $status .' '. ($auth_user->e_user_type == 'Admin' ? '' : 'disabled'). '>
                            <span class="slider"></span>
                        </label>
                    </div>';
            $action = "";
            if ($auth_user->e_user_type != 'Support') {
                /*$action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" id="edit_application" edit-url="' . ADMIN_URL . 'order-applications/edit/' . $hashids->encode($val['id']) . '" title="Edit" edit-for="Application"><i class="fa fa-edit"></i> Edit </a>';

                if ($auth_user->e_user_type == 'Admin') {
                    $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'order-applications/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                }*/
                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                        $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" id="edit_application" edit-url="' . ADMIN_URL . 'order-applications/edit/' . $hashids->encode($val['id']) . '" title="Edit" edit-for="Application"><i class="fa fa-edit"></i> Edit </a>';

                                        $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'order-applications/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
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
        $application_count = OrderApplications::where('type' , 'Embroidery')->where('is_deleted' , '0')->count();
        return View('admin.applications.create-or-edit', array('title' => 'Create Order Application', 'application_count' => $application_count));
    }

    public function store(Request $request) {
        $data = $request->all();
        $type = ($request->query('type')) ? $request->query('type') : '';
        $validator = Validator::make($data, [
                    "applicationname" => 'required',
                    "type" => 'required',
                    //"is_active" => 'required',
        ],
        [
            "applicationname.required" => 'The application name field is required',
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
            $record = new OrderApplications;
            $record->name = $data['applicationname'];
            $record->type = $data['type'];
            $record->sequence_no = $data['sequence_no'];
            $application = OrderApplications::where('type',$data['type'])->where('sequence_no',$data['sequence_no'])->first();
            $record->is_deleted = 0;
            $record->is_active = $status;
            if ($request->has('v_application_images')) {
                $v_image = [];
                $files = $request->file('v_application_images');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                foreach ($files as $index => $file) {
                    $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                    $filePath = APPLICATION_PATH;
                    $files_name = APPLICATION_PATH . '/' . $fileName;
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $fileName,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    if ($request_status) {
                        $v_image[] = $fileName;
                    }
                }
                $record->v_image = json_encode($v_image);
            }
            if ($request->has('v_activeFiles')) {
                $v_active_image = [];
                $files = $request->file('v_activeFiles');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                foreach ($files as $index => $file) {
                    $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                    $filePath = APPLICATION_PATH;
                    $files_name = APPLICATION_PATH . '/' . $fileName;
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $fileName,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    if ($request_status) {
                        $v_active_image[] = $fileName;
                    }
                }
                $record->v_active_image = json_encode($v_active_image);
            }
            if($data['type'] == "Embroidery"){
                if($application){
                    DB::update('update order_applications set sequence_no = sequence_no + 1 where sequence_no >= '.$application['sequence_no'].' AND type = "'.$application['type'].'"');
                }

            }
            if ($record->save()) {
                Session::remove('msg');
                Session::flash('success-message', 'Application added.');
            }
            return '';
        }
    }
    public function anyEdit(Request $request, $id) {
        $application_count = OrderApplications::where('type' , 'Embroidery')->where('is_deleted' , '0')->count();
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $current_user = auth()->guard('admin')->user();
        $data = $request->all();
        $application_record = OrderApplications::find($id);
        $record = OrderApplications::find($id);

        if ($record) {
            if ($data) {
                $validator = Validator::make($data, [
                    "applicationname" => 'required',
                ],
                [
                    "applicationname.required" => 'The application name field is required',
                ]    
            );

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if(isset($data['is_active']) && $data['is_active'] != '' && $data['is_active'] == "on") {
                        $status = "1";
                    }
                    $record->name = $data['applicationname'];
                    $record->type = $data['type'];
                    $record->sequence_no = $data['sequence_no'];
                    $record->is_active = $status;
                    if ($request->has('v_application_images')) {
                        $v_image = [];
                        $files = $request->file('v_application_images');
                        $s3 = $this->getS3Client();
                        $bucket = $this->getS3Bucket();
                        foreach ($files as $index => $file) {
                            $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                            $filePath = APPLICATION_PATH;
                            $files_name = APPLICATION_PATH . '/' . $fileName;
                            $request_status = $s3->putObject([
                                'Bucket' => $bucket,
                                'Key' => $filePath . "/" . $fileName,
                                'SourceFile' => $file,
                                'ContentType' => $file->getMimeType(),
                                'ACL' => ACL_VISIBILITY,
                                'CacheControl' => CACHE_CONTROL,
                            ]);
                            if ($request_status) {
                                $v_image[] = $fileName;
                            }
                        }
                        $designfile = json_decode($record->v_image);
                        if($record->v_image != '') {
                            $DesignerFiles = array_merge($designfile, $v_image);
                        } else {
                            $DesignerFiles = $v_image; 
                        }
                        $record->v_image = json_encode($DesignerFiles);
                    }
                    if ($request->has('v_activeFiles')) {
                        $v_active_image = [];
                        $files = $request->file('v_activeFiles');
                        $s3 = $this->getS3Client();
                        $bucket = $this->getS3Bucket();
                        foreach ($files as $index => $file) {
                            $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                            $filePath = APPLICATION_PATH;
                            $files_name = APPLICATION_PATH . '/' . $fileName;
                            $request_status = $s3->putObject([
                                'Bucket' => $bucket,
                                'Key' => $filePath . "/" . $fileName,
                                'SourceFile' => $file,
                                'ContentType' => $file->getMimeType(),
                                'ACL' => ACL_VISIBILITY,
                                'CacheControl' => CACHE_CONTROL,
                            ]);
                            if ($request_status) {
                                $v_active_image[] = $fileName;
                            }
                        }
                        $designfile1 = json_decode($record->v_active_image);
                        if($record->v_active_image != '') {
                            $DesignerFiles1 = array_merge($designfile1, $v_active_image);
                        } else {
                            $DesignerFiles1 = $v_active_image; 
                        }
                        $record->v_active_image = json_encode($DesignerFiles1);
                        //$record->v_active_image = json_encode($v_active_image);
                    }
                    if($data['type'] == "Embroidery") {
                        if($application_record->sequence_no > $data['sequence_no']) {
                            $application = OrderApplications::where('type',$data['type'])->where('sequence_no',$data['sequence_no'])->where('id' ,'!=',$id)->first();
                            if(!empty($application)) {
                                //UPDATE va_categories SET is_showing = '1' WHERE category_id > 1076 AND category_id < 1412
                                DB::update('update order_applications set sequence_no = sequence_no + 1 where sequence_no >= '.$application->sequence_no.' AND sequence_no <= '.$application_record->sequence_no.'  AND type = "'.$application->type.'"');
                            }
                        } else {
                            $application = OrderApplications::where('type',$data['type'])->where('sequence_no',$data['sequence_no'])->where('id' ,'!=',$id)->first();
                            if(!empty($application)) {
                                DB::update('update order_applications set sequence_no = sequence_no + 1 where sequence_no >= '.$application->sequence_no.' AND type = "'.$application->type.'"');
                            }
                        }
                    }
                        
                    if ($record->save()) {
                        Session::flash('success-message', 'Order application updated.');
                    }
                    return '';
                }
            } else {

                return View('admin.applications.edit-ajax', array('record' => $record, 'title' => 'Edit Order Application', 'id' => $hashids->encode($record->id), 'application_count' => $application_count))->render();
            }
        }

        return '';
    }
    public function getDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $application = OrderApplications::where('id',$id)->first();
        $record = OrderApplications::find($id);
        if (!empty($record)) {
            $record->is_deleted = 1;
            if ($record->save()) {
                if($application){
                    DB::update('update order_applications set sequence_no = sequence_no - 1 where sequence_no > '.$application->sequence_no.' AND type = "'.$application->type.'"');
                }
                $data = [];
                $data['message'] = "APPLICATION_TRUE";
                $data['type'] = $application->type;
                return $data;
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
                if (OrderApplications::whereIn('id', $data['ids'])->update(array('is_active' => '1'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Inactive') {
                if (OrderApplications::whereIn('id', $data['ids'])->update(array('is_active' => '0'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Delete') {
                $application_data = OrderApplications::whereIn('id', array_values($data['ids']))->get();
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
        $record = OrderApplications::find($id);

        if ($record) {
                    $record->is_active = $data['is_active'];
                    if ($record->save()) {
                        return 'TRUE';
                    }
        }
        return 'FALSE';
    }

    public function removeUploadImage(Request $request) {
        $data = $request->all();
        if (isset($data['order_id']) && isset($data['image_type']) && isset($data['image_no']) && $data['order_id'] != '' && $data['image_type'] != '' && $data['image_no'] != '') {
            $hashids = new Hashids();
            $data['order_id'] = $hashids->decode($data['order_id'])[0];
            $record = OrderApplications::where('id', $data['order_id'])->first();
           
            $Files = [];
            $FileNames = [];
            if ($data['image_type'] == 'simple') {
                $designFile = $record->v_image;
                $Files = json_decode($record->v_image);
                if (json_last_error() !== 0) {
                   $Files[] = $record->v_image;
                }
                unset($Files[$data['image_no']]);
                $record->v_image = json_encode(array_values($Files));
            } else if ($data['image_type'] == 'active') {
                $designFile = $record->v_active_image;
                $Files = json_decode($record->v_active_image);
                if (json_last_error() !== 0) {
                   $Files[] = $record->v_active_image;
                }
                unset($Files[$data['image_no']]);
                $record->v_active_image = json_encode(array_values($Files));
            }
            if ($record->save()) {
//                $record->i_order_status_id = 5;
//                $record->save();

                return 'TRUE';
            }
        }
        return 'FALSE';
    }

}
