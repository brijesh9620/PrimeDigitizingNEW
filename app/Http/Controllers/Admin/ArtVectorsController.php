<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\ArtVectors;
use Illuminate\Support\Facades\Storage;
use Session;
use Hashids\Hashids;

class ArtVectorsController extends BaseController {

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

        return view('admin.art_vectors.index', array('title' => 'Embroidery & Vectors'));
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $query = new ArtVectors;
        $sortColumn = array('','','e_image_type','landing_page','e_status');

        if(isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('e_image_type', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['e_image_type']) && $data['e_image_type'] != '') {
            $query = $query->where('e_image_type', trim($data['e_image_type']));
        }

        if (isset($data['landing_page_status']) && $data['landing_page_status'] != '') {
            $query = $query->where('landing_page', trim($data['landing_page_status']));
        }

        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', trim($data['e_status']));
        }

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
                $query = $query->orderBy('e_status', 'desc');
                $query = $query->orderBy('created_at', 'desc');
            }
        } else {
            $query = $query->orderBy('e_status', 'desc');
            $query = $query->orderBy('created_at', 'desc');
        }

        $paginate = $query->paginate($rec_per_page);
        $arrUsers = $paginate->toArray();

        $data = array();

        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            $chk_box = '<input type="checkbox" name="delete_id[]" id="delete_' . $hashids->encode($val['id']) . '" value="' . $hashids->encode($val['id']) . '" class="delete_' . $hashids->encode($val['id']) . '">';
            $data[$key][$index++] = $chk_box;
            $val['v_vector_img'] = str_replace('vector_image_files/', '', $val['v_vector_img']);
            if(Storage::disk('s3')->exists(VECTOR_IMAGE_FILES_PATH . '/' . $val['v_vector_img'])){
                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($val['v_vector_img'],'vector');
            }
            $data[$key][$index++] = ($val['v_vector_img'] !== null && Storage::disk('s3')->exists(VECTOR_IMAGE_FILES_PATH . '/' . $val['v_vector_img'])) ? '<img src="' . $generate_url . '" width="100">' : '';
            $data[$key][$index++] = ($val['e_image_type'] == "hall_of_fame") ? 'Hall of Fame' : ucfirst($val['e_image_type']);

            $status = $val['landing_page'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="change_landing_art_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_landing_art_status" value="' . $val['landing_page'] . '" ' . $status .' '. (auth()->guard('admin')->user()->e_user_type == 'Admin' ? '' : 'disabled'). '>
                            <span class="slider"></span>
                        </label>
                    </div>';

            $status = $val['e_status'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_art_status" value="' . $val['e_status'] . '" ' . $status .' '. (auth()->guard('admin')->user()->e_user_type == 'Admin' ? '' : 'disabled'). '>
                            <span class="slider"></span>
                        </label>
                    </div>';
            $action = '';
            if (auth()->guard('admin')->user()->e_user_type != 'Support') {
                $action = '';
                $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
                                        $action .= '<a class="dropdown-item" href="javascript:;" id="edit_application" rel="' . $hashids->encode($val['id']) . '" edit-url="' . ADMIN_URL . 'art-vectors/edit/' . $hashids->encode($val['id']) . '" title="Edit" edit-for="Arts"><i class="fa fa-edit"></i> Edit </a>';

                                        $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'art-vectors/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            $action .= '</div></div></div>';
                /*$action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" href="javascript:;" id="edit_application" rel="' . $hashids->encode($val['id']) . '" edit-url="' . ADMIN_URL . 'art-vectors/edit/' . $hashids->encode($val['id']) . '" title="Edit" edit-for="Arts"><i class="fa fa-edit"></i> Edit </a>';

                $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'art-vectors/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>';*/
            }
            $data[$key][$index++] = $action;
        }

        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrUsers['total'];
        $return_data['recordsFiltered'] = $arrUsers['total'];
        $return_data['data_array'] = $arrUsers['data'];
        return $return_data;
    }

    public function postBulkAction(Request $request) {
        $data = $request->all();
        if (count($data) > 0) {
            $hashids = new Hashids();
            foreach ($data['ids'] as $i => $d_id) {
                $data['ids'][$i] = $hashids->decode($d_id)[0];
            }
            $application_data = ArtVectors::whereIn('id', array_values($data['ids']))->get();
            if ($application_data) {
                foreach ($application_data as $data) {
                    $data->delete();
                }
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        }
    }

    public function anyAdd(Request $request) {

        $inputs = $request->all();

        if ($inputs) {
            //pr($inputs,1);
            foreach ($inputs['v_application_images'] as $key => $value) {
                $status = "0";
                if(isset($inputs['v_status']) && $inputs['v_status'] != '' && $inputs['v_status'] == "on") {
                    $status = "1";
                }
                $landing_page = "0";
                if(isset($inputs['landing_page']) && $inputs['landing_page'] != '' && $inputs['landing_page'] == "on") {
                    $landing_page = "1";
                }
 
                $record = new ArtVectors;
                $record->e_image_type = trim($inputs['e_image_type']);
                $record->e_status = $status;
                $record->landing_page = $landing_page;
                $record->i_created_by = auth()->guard('admin')->user()->id;
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                if ($request->has('v_application_images')) {
                    $vector_img = $value;
                    $fileName = md5(uniqid(rand(),true).microtime()).'.'.$vector_img->getClientOriginalExtension();
                    $filePath = VECTOR_IMAGE_FILES_PATH;
                    $filename = $fileName;
                    $request_status = $s3->putObject([ 
                        'Bucket' => $bucket, 
                        'Key' => $filePath."/".$fileName,
                        'SourceFile' => $vector_img,
                        'ContentType' => $vector_img->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    $record->v_vector_img = $filename;
                    $result = $record->save();
                    //$store = Storage::disk('s3')->put(VECTOR_IMAGE_FILES_PATH, $vector_img, S3_VISIBILITY);
                    /*if ($store) {
                        $filename = str_replace(VECTOR_IMAGE_FILES_PATH . '/', '', $store);
                        $record->v_vector_img = $filename;
                    }*/
                }
            }

            if ($result) {
                Session::flash('success-message', 'Image added.');
                return '';
            }
        }
        return View('admin.art_vectors.add', array('title' => 'Add a new Art Vector'));
    }

    public function anyEdit($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = ArtVectors::find($id);
        $art_vectors = ArtVectors::where('e_image_type', $record->e_image_type)->where('landing_page', '1')->count();
        if (empty($record)) {
            return redirect(ADMIN_URL . 'banners');
        }

        $inputs = $request->all();

        if ($inputs) {
            $status = "0";
            if(isset($inputs['v_status']) && $inputs['v_status'] != '' && $inputs['v_status'] == "on") {
                $status = "1";
            }

            $landing_page = "0";
            if(isset($inputs['landing_page']) && $inputs['landing_page'] != '' && $inputs['landing_page'] == "on") {
                $landing_page = "1";
            }
            $record->e_image_type = trim($inputs['e_image_type']);
            $record->e_status = $status;
            $record->landing_page = $landing_page;
            $record->i_created_by = auth()->guard('admin')->user()->id;
            $s3 = $this->getS3Client();
            $bucket = $this->getS3Bucket();
            if ($request->has('v_vector_img')) {
                $vector_img = $request->file('v_vector_img');
                $fileName = md5(uniqid(rand(),true).microtime()).'.'.$vector_img->getClientOriginalExtension();
                $filePath = VECTOR_IMAGE_FILES_PATH;
                $filename = $fileName;
                $request_status = $s3->putObject([ 
                    'Bucket' => $bucket, 
                    'Key' => $filePath."/".$fileName,
                    'SourceFile' => $vector_img,
                    'ContentType' => $vector_img->getMimeType(),
                    'ACL' => ACL_VISIBILITY,
                    'CacheControl' => CACHE_CONTROL,
                ]);
                $record->v_vector_img = $filename;
                //$store = Storage::disk('s3')->put(VECTOR_IMAGE_FILES_PATH, $vector_img, S3_VISIBILITY);
                /*if ($store) {
                    $filename = str_replace(VECTOR_IMAGE_FILES_PATH . '/', '', $store);
                    $record->v_vector_img = $filename;
                }*/
            }

            if ($record->save()) {
                Session::flash('success-message', 'Image updated.');
                return '';
            }
        }
        return View('admin.art_vectors.edit-ajax', array('title' => 'Edit Art Vector', 'record' => $record, 'id' => $hashids->encode($record->id), 'art_vectors' => $art_vectors));
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = ArtVectors::find($id);
        if (!empty($record)) {
            if ($record->delete()) {
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function editStatus(Request $request, $id){
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = ArtVectors::find($id);

        if ($record) {
                    $record->e_status = $data['e_status'];
                    if ($record->save()) {
                        return 'TRUE';
                    }
        }
        return 'FALSE';
    }

    public function editLandingPageStatus(Request $request, $id){
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = ArtVectors::find($id);
        $total = 0;
        if ($record) {
            if($data['e_status'] == 1) {
                $art_vectors = ArtVectors::where('e_image_type', $record->e_image_type)->where('landing_page', '1')->count();
                if($record->e_image_type == "hall_of_fame") {
                    $total = HALL_OF_FAME_ALLOWED;
                } else if($record->e_image_type == "vector") {
                    $total = VECTOR_ALLOWED;
                } else if($record->e_image_type == "embroidery") {
                    $total = EMB_ALLOWED;
                }
                if($art_vectors < $total){
                    $record->landing_page = $data['e_status'];
                    if ($record->save()) {
                        return 'TRUE';
                    }
                } else {
                    $data = [];
                    $data['msg'] = 'COUNT_FALSE';
                    $data['total'] = $total; 
                    return $data;
                }
            } else {
                $record->landing_page = $data['e_status'];
                if ($record->save()) {
                    return 'TRUE';
                }
            }
        }
        return 'FALSE';
    }

    public function totalLandingPageArt(Request $request){
        $data = $request->all();
        $record = ArtVectors::where('e_image_type', $data['value'])->where('landing_page', '1')->count();
        return $record;
    }

}
