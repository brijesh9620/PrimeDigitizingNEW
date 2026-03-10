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
use App\Models\Testimonials;
use App\Models\EmailTemplate,
    App\Models\Notifications;
use App\Models\CustomerLoginLogs;
use Mail;
use Carbon\Carbon;
use App\Jobs\SendEmailJob;
use Hashids\Hashids;
use Illuminate\Support\Facades\Storage;

class TestimonialsController extends Controller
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
        $application_count = Testimonials::where('is_deleted' , '0')->count();
        $auth_user = auth()->guard('admin')->user();
        return View('admin.customer_testimonials.index', array('title' => 'Testimonials', 'auth_user' => $auth_user, 'application_count' => $application_count));
    }
    
    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $auth_user = auth()->guard('admin')->user();
        $data = $request->all();
        $sortColumn = array('id', 'customer_name','','text', 'is_active','created_at');
        $query = new Testimonials;
        $query = $query->where('is_deleted', 0);
        if(isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('id', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('name', 'LIKE', '%' . $data['search']['value']. '%')->orWhere('type', 'LIKE', '%' . $data['search']['value'] . '%');
        }
        if (isset($data['id']) && $data['id'] != '') {
            $query = $query->where('id', 'LIKE', '%' . $data['id'] . '%');
        }
        if (isset($data['name']) && $data['name'] != '') {
            $query = $query->where('customer_name', 'LIKE', '%' . $data['name'] . '%');
        }
        if (isset($data['text']) && $data['text'] != '') {
            $query = $query->where('text', 'LIKE', '%' . $data['type'] . '%');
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
                $query = $query->orderBy('updated_at', 'desc');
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
            $data[$key][$index++] = $val['customer_name'];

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
                    if(Storage::disk('s3')->exists(TESTIMONIAL_PATH . '/' . $image)){
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'testimonial');
                        $html .= '<img src="' . $generate_url . '" style="display: inline-block; max-height: 100px;margin-left: 10px;">';
                    }
                }
            }

            $data[$key][$index++] = $html;
            $data[$key][$index++] = ($val['text'] != '' && $val['text'] != null ) ? ((strlen($val['text']) > 50) ? substr(nl2br($val['text']), 0, 50) . ' <a class="read-more-show hide_content" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal"  style="color: #007bff;">View more</a>' : substr(nl2br($val['text']), 0, 50)) : '';
            $status = $val['is_active'] == '1' ? 'checked' : '';

            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="application_status" value="' . $val['is_active'] . '" ' . $status .' '. ($auth_user->e_user_type == 'Admin' ? '' : 'disabled'). '>
                            <span class="slider"></span>
                        </label>
                    </div>';
            $action = "";
            if ($auth_user->e_user_type != 'Support') {
                /*$action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" id="edit_application" edit-url="' . ADMIN_URL . 'customer-testimonials/edit/' . $hashids->encode($val['id']) . '" title="Edit" edit-for="Application"><i class="fa fa-edit"></i> Edit </a>';

                if ($auth_user->e_user_type == 'Admin') {
                    $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'customer-testimonials/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                }*/
                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                        $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" id="edit_application" edit-url="' . ADMIN_URL . 'customer-testimonials/edit/' . $hashids->encode($val['id']) . '" title="Edit" edit-for="Testimonial"><i class="fa fa-edit"></i> Edit </a>';

                                        $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'customer-testimonials/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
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
        $application_count = Testimonials::where('type' , 'Embroidery')->where('is_deleted' , '0')->count();
        return View('admin.customer_testimonials.create-or-edit', array('title' => 'Create Testimonial', 'application_count' => $application_count));
    }

    public function store(Request $request) {
        $data = $request->all();
        $type = ($request->query('type')) ? $request->query('type') : '';
        $validator = Validator::make($data, [
                    "customer_name" => 'required',
                    // "type" => 'required',
                    //"is_active" => 'required',
        ],
        [
            "customer_name.required" => 'The customer name field is required',
            // "is_active.required" => 'The status field is required',
            ]    
    );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->input());
        } else {
           // $lastUser = Testimonials::orderBy('id', 'desc')->first();
            $status = "0";
            if(isset($data['is_active']) && $data['is_active'] != '' && $data['is_active'] == "on") {
                $status = "1";
            }
            $record = new Testimonials;
            $record->customer_name = $data['customer_name'];
            $record->text = $data['text'];
            $record->is_deleted = 0;
            $record->is_active = $status;
            if ($request->has('v_image')) {
                $file = $request->file('v_image');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                $filePath = TESTIMONIAL_PATH;
                $files_name = TESTIMONIAL_PATH . '/' . $fileName;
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
            if ($record->save()) {
                Session::remove('msg');
                Session::flash('success-message', 'Testimonial added.');
            }
            return '';
        }
    }
    public function anyEdit(Request $request, $id) {
        $application_count = Testimonials::where('is_deleted' , '0')->count();
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $current_user = auth()->guard('admin')->user();
        $data = $request->all();
        $application_record = Testimonials::find($id);
        $record = Testimonials::find($id);

        if ($record) {
            if ($data) {
                $validator = Validator::make($data, [
                    "customer_name" => 'required',
                ],
                [
                    "customer_name.required" => 'The Testimonial name field is required',
                ]    
            );

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if(isset($data['is_active']) && $data['is_active'] != '' && $data['is_active'] == "on") {
                        $status = "1";
                    }
                    $record->customer_name = $data['customer_name'];
                    $record->text = $data['text'];
                    // $record->sequence_no = $data['sequence_no'];
                    $record->is_active = $status;
                    if ($request->has('v_image')) {
                        $file = $request->file('v_image');
                        $s3 = $this->getS3Client();
                        $bucket = $this->getS3Bucket();
                        $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                        $filePath = TESTIMONIAL_PATH;
                        $files_name = TESTIMONIAL_PATH . '/' . $fileName;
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
                        
                    if ($record->save()) {
                        Session::flash('success-message', 'Testimonial updated.');
                    }
                    return '';
                }
            } else {

                return View('admin.customer_testimonials.edit-ajax', array('record' => $record, 'title' => 'Edit Testimonial', 'id' => $hashids->encode($record->id), 'application_count' => $application_count))->render();
            }
        }

        return '';
    }
    public function getDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $application = Testimonials::where('id',$id)->first();
        $record = Testimonials::find($id);
        if (!empty($record)) {
            $record->is_deleted = 1;
            if ($record->save()) {
                // $data = [];
                // $data['message'] = "APPLICATION_TRUE";
                // $data['type'] = $application->type;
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
                if (Testimonials::whereIn('id', $data['ids'])->update(array('is_active' => '1'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Inactive') {
                if (Testimonials::whereIn('id', $data['ids'])->update(array('is_active' => '0'))) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else if ($data['action'] == 'Delete') {
                $application_data = Testimonials::whereIn('id', array_values($data['ids']))->get();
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
        $record = Testimonials::find($id);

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
            $record = Testimonials::where('id', $data['order_id'])->first();
           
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
            }
            if ($record->save()) {
//                $record->i_order_status_id = 5;
//                $record->save();

                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function getMessage(Request $req) {
        $hashids = new Hashids();
        $id = $hashids->decode($req->id)[0];
        $testimonial_message['records'] = Testimonials::where('id', $id)->select('text')->first();
        // $contact = Testimonials::where('id', $id)->first();
        // $attachment_html = '';
        // $v_image = [];
        // if (isset($contact->attachment_file) && $contact->attachment_file != '') {
        //     $v_image = json_decode($contact->attachment_file);
        //     $v_image_name = json_decode($contact->attachment_file_name);
        //     if (json_last_error() !== 0) {
        //         $v_image[] = $contact->attachment_file;
        //         $v_image_name[] = $contact->attachment_file_name;
        //     }
        // }
        // $contact_message['attachment_html'] = $attachment_html;
        if ($testimonial_message) {
            return $testimonial_message;
        }
        return 'FALSE';
    }
}
