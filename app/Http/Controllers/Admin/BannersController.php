<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Banners;
use Session,DB;
use Hashids\Hashids;
use Illuminate\Support\Facades\Storage;

class BannersController extends BaseController {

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

        return view('admin.banners.index', array('title' => 'Landing Page'));
    }

    public function anyListAjax($status='', Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $query = new Banners;
        $sortColumn = array('v_title', '', 'i_order', 'e_status');
        
        if($status == 'main'){
            $query = $query->where('type', 'main_header_banner');
        } elseif ($status == 'embroidry_services') {
            $query = $query->where('type', 'embroidry_services_banner');
        } elseif ($status == 'vector_services') {
            $query = $query->where('type', 'vector_services_banner');
        } elseif ($status == 'embroidry_software') {
            $query = $query->where('type', 'embroidry_software_images');
        } elseif ($status == 'vector_software') {
            $query = $query->where('type', 'vector_software_images');
        }

        if(isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('v_title', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['v_title']) && $data['v_title'] != '') {
            $query = $query->where('v_title', 'LIKE', '%' . trim($data['v_title']) . '%');
        }

        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', trim($data['e_status']));
        }

        if (isset($data['i_order']) && $data['i_order'] != '') {
            $query = $query->where('i_order', trim($data['i_order']));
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
            $query = $query->orderBy('e_status', 'desc');
            $query = $query->orderBy('i_order', 'asc');
        }
        //$query = $query->toSql();
        //pr($query,1);
        $paginate = $query->paginate($rec_per_page);
        $arrUsers = $paginate->toArray();

        $data = array();

        if ($status == 'embroidry_services' || $status == 'vector_services') {
            foreach ($arrUsers['data'] as $key => $val) {
                $index = 0;
                $data[$key][$index++] = $val['v_title'];
                $data[$key][$index++] = $val['v_image'] !== null && Storage::disk('s3')->exists(BANNERS_PATH . '/' . $val['v_image']) ? '<img src="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_image'],'banner') . '" width="100">' : '';
                $data[$key][$index++] = $val['v_after_image'] !== null && Storage::disk('s3')->exists(BANNERS_PATH . '/' . $val['v_after_image']) ? '<img src="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_after_image'],'banner') . '" width="100">' : '';
                $data[$key][$index++] = $val['i_order'];
                $status = $val['e_status'] == '1' ? 'checked' : '';
                $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                            <label class="switch s-icons s-outline s-outline-primary">
                                <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_banners" value="' . $val['e_status'] . '" ' . $status . '>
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
                                            $action .= '<a class="dropdown-item"  href="javascript:;" id="edit_application" rel="' . $hashids->encode($val['id']) . '"  edit-url="' . ADMIN_URL . 'landing-page/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

                                            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'landing-page/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                $action .= '</div></div></div>';
                /*$action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1"  href="javascript:;" id="edit_application" rel="' . $hashids->encode($val['id']) . '"  edit-url="' . ADMIN_URL . 'landing-page/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

                $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'landing-page/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>';*/
                $action .= '</div>';
                $data[$key][$index++] = $action;
            }
        }else{
            foreach ($arrUsers['data'] as $key => $val) {
                $index = 0;
                $data[$key][$index++] = $val['v_title'];
                $data[$key][$index++] = $val['v_image'] !== null && Storage::disk('s3')->exists(BANNERS_PATH . '/' . $val['v_image']) ? '<img src="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_image'],'banner') . '" width="100">' : '';
                $data[$key][$index++] = $val['i_order'];
                $status = $val['e_status'] == '1' ? 'checked' : '';
                $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                            <label class="switch s-icons s-outline s-outline-primary">
                                <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_banners" value="' . $val['e_status'] . '" ' . $status . '>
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
                                            $action .= '<a class="dropdown-item"  href="javascript:;" id="edit_application" rel="' . $hashids->encode($val['id']) . '"  edit-url="' . ADMIN_URL . 'landing-page/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

                                            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'landing-page/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                $action .= '</div></div></div>';
                /*$action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1"  href="javascript:;" id="edit_application" rel="' . $hashids->encode($val['id']) . '"  edit-url="' . ADMIN_URL . 'landing-page/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

                $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'landing-page/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>';*/
                $action .= '</div>';
                $data[$key][$index++] = $action;
            }
        }

        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrUsers['total'];
        $return_data['recordsFiltered'] = $arrUsers['total'];
        $return_data['data_array'] = $arrUsers['data'];
        return $return_data;
    }

    public function anyAdd(Request $request) {

        $inputs = $request->all();

        if ($inputs) {
            $modelCms = new Banners;
            $status = "0";
            if(isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                $status = "1";
            }
            $modelCms->v_title = trim($inputs['v_title']);
            $modelCms->i_order = trim($inputs['i_order']);
            $modelCms->type = trim($inputs['type']);
            $modelCms->e_status = $status;
            $banner_sequece = Banners::where('type',$inputs['type'])->where('i_order',$inputs['i_order'])->first();
            if($banner_sequece){
                DB::update('update banners set i_order = i_order + 1 where i_order >= '.$banner_sequece['i_order'].' AND type = "'.$banner_sequece['type'].'"');
            }

            if ($request->hasFile('v_banner_image')) {
                $image = $request->file('v_banner_image');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                //$name = time() . '.' . $image->getClientOriginalExtension();
//                $image->move($destinationPath, $name);
                //$store = Storage::disk('s3')->put(BANNERS_PATH, $image, S3_VISIBILITY);
                $fileName = microtime() . '.' . $image->getClientOriginalExtension();
                $filePath = BANNERS_PATH;
                $files_name = BANNERS_PATH. '/' . $fileName;
                $request_status = $s3->putObject([ 
                    'Bucket' => $bucket, 
                    'Key' => $filePath."/".$fileName,
                    'SourceFile' => $image,
                    'ContentType' => $image->getMimeType(),
                    'ACL' => ACL_VISIBILITY,
                    'CacheControl' => CACHE_CONTROL, 
                ]);
                if ($request_status) {
                    $filename = $fileName;
                    $modelCms->v_image = $filename;
                }
            }
            if ($request->hasFile('v_banner_image_after')) {
                $image = $request->file('v_banner_image_after');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                //$name = time() . '.' . $image->getClientOriginalExtension();
//                $image->move($destinationPath, $name);
                //$store = Storage::disk('s3')->put(BANNERS_PATH, $image, S3_VISIBILITY);
                $fileName = microtime() . '.' . $image->getClientOriginalExtension();
                $filePath = BANNERS_PATH;
                $files_name = BANNERS_PATH. '/' . $fileName;
                $request_status = $s3->putObject([ 
                    'Bucket' => $bucket, 
                    'Key' => $filePath."/".$fileName,
                    'SourceFile' => $image,
                    'ContentType' => $image->getMimeType(),
                    'ACL' => ACL_VISIBILITY,
                    'CacheControl' => CACHE_CONTROL, 
                ]);
                if ($request_status) {
                    $filename = $fileName;
                    $modelCms->v_after_image = $filename;
                }
            }
            if($inputs['type'] == "main_header_banner") {
                $btn_status = "0";
                if(isset($inputs['btn_status']) && $inputs['btn_status'] != '' && $inputs['btn_status'] == "on") {
                    $btn_status = "1";
                }
                $display_gradient = "0";
                if(isset($inputs['display_gradient']) && $inputs['display_gradient'] != '' && $inputs['display_gradient'] == "on") {
                    $display_gradient = "1";
                }
                $modelCms->main_title = $inputs['main_title'];
                $modelCms->description = $inputs['description'];
                $modelCms->button_status = $btn_status;
                $modelCms->display_gradient = $display_gradient;
                $main_btn = [];
                if((isset($inputs['main_banner_btn']) && !empty($inputs['main_banner_btn'])) && (isset($inputs['main_banner_btn_link']) && !empty($inputs['main_banner_btn_link']))) {
                    foreach ($inputs['main_banner_btn'] as $key => $value) {
                        if($value != '' && $inputs['main_banner_btn_link'][$key] != '') {
                            $main_btn[$key]['button'] = $value;
                            $main_btn[$key]['button_link'] = $inputs['main_banner_btn_link'][$key];
                        }
                    }   
                    $modelCms->button_info = json_encode($main_btn);
                }
            }

            if ($modelCms->save()) {
                Session::flash('success-message', 'Banner added.');
                return '';
            }
        }
        return View('admin.banners.add', array('title' => 'Add a new Banner'));
    }

    public function anyEdit($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = Banners::find($id);

        if (empty($record)) {
            return redirect(ADMIN_URL . 'banners');
        }

        $inputs = $request->all();

        if ($inputs) {
            $status = "0";
            if(isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                $status = "1";
            }
            $oldOrder = $record->i_order;
            if ($oldOrder > $inputs['i_order']) {
                $orderData = Banners::where('i_order', '>=', $inputs['i_order'])->where('i_order', '<', $oldOrder)->where('type', $inputs['type'])->pluck('id');
                $orderData = $orderData->toArray();

                if ($orderData) {
                    Banners::whereIn('id', $orderData)->where('type', $inputs['type'])->increment('i_order');
                }
            } else if ($oldOrder < $inputs['i_order']) {
                $orderData = Banners::where('i_order', '<=', $inputs['i_order'])->where('i_order', '>', $oldOrder)->where('type', $inputs['type'])->pluck('id');
                $orderData = $orderData->toArray();

                if ($orderData) {
                    Banners::whereIn('id', $orderData)->where('type', $inputs['type'])->decrement('i_order');
                }
                $countData = Banners::count();

                if ($inputs['i_order'] > $countData) {
                    $inputs['i_order'] = $countData;
                }
            }

            $record->v_title = trim($inputs['v_title']);
            $record->type = trim($inputs['type']);
            $record->i_order = trim($inputs['i_order']);
            $record->e_status = $status;
            // $banner_sequece = Banners::where('type',$inputs['type'])->where('i_order',$inputs['i_order'])->first();
            // if(isset($banner_sequece) && $banner_sequece->i_order > $inputs['i_order']) {
            //     $banner_i_order = Banners::where('type',$inputs['type'])->where('i_order',$inputs['i_order'])->where('id' ,'!=',$id)->first();
            //     if(!empty($banner_i_order)) {
            //         //UPDATE va_categories SET is_showing = '1' WHERE category_id > 1076 AND category_id < 1412
            //         DB::update('update banners set i_order = i_order + 1 where i_order >= '.$banner_i_order->i_order.' AND i_order <= '.$banner_i_order->i_order.'AND type = "'.$banner_i_order->type.'"');
            //     }
            // } else {
            //     $banner_i_order = Banners::where('type',$inputs['type'])->where('i_order',$inputs['i_order'])->where('id' ,'!=',$id)->first();
            //     if(!empty($banner_i_order)) {
            //         DB::update('update banners set i_order = i_order + 1 where i_order >= '.$banner_i_order->i_order.' AND type = "'.$banner_i_order->type.'"');
            //     }
            // }

            if ($request->hasFile('v_banner_image')) {
                $image = $request->file('v_banner_image');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                /*$name = time() . '.' . $image->getClientOriginalExtension();
                $store = Storage::disk('s3')->put(BANNERS_PATH, $image, S3_VISIBILITY);
                if ($store) {
                    $filename = str_replace(BANNERS_PATH . '/', '', $store);
                    $record->v_image = $filename;
                }*/
                $fileName = microtime() . '.' . $image->getClientOriginalExtension();
                $filePath = BANNERS_PATH;
                $files_name = BANNERS_PATH. '/' . $fileName;
                $request_status = $s3->putObject([ 
                    'Bucket' => $bucket, 
                    'Key' => $filePath."/".$fileName,
                    'SourceFile' => $image,
                    'ContentType' => $image->getMimeType(),
                    'ACL' => ACL_VISIBILITY,
                    'CacheControl' => CACHE_CONTROL, 
                ]);
                if ($request_status) {
                    $filename = $fileName;
                    $record->v_image = $filename;
                }
            }
            if ($request->hasFile('v_banner_image_after')) {
                $image = $request->file('v_banner_image_after');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                //$name = time() . '.' . $image->getClientOriginalExtension();
//                $image->move($destinationPath, $name);
                //$store = Storage::disk('s3')->put(BANNERS_PATH, $image, S3_VISIBILITY);
                $fileName = microtime() . '.' . $image->getClientOriginalExtension();
                $filePath = BANNERS_PATH;
                $files_name = BANNERS_PATH. '/' . $fileName;
                $request_status = $s3->putObject([ 
                    'Bucket' => $bucket, 
                    'Key' => $filePath."/".$fileName,
                    'SourceFile' => $image,
                    'ContentType' => $image->getMimeType(),
                    'ACL' => ACL_VISIBILITY,
                    'CacheControl' => CACHE_CONTROL, 
                ]);
                if ($request_status) {
                    $filename = $fileName;
                    $record->v_after_image = $filename;
                }
            }

            if($inputs['type'] == "main_header_banner") {
                $btn_status = "0";
                if(isset($inputs['btn_status']) && $inputs['btn_status'] != '' && $inputs['btn_status'] == "on") {
                    $btn_status = "1";
                }
                $display_gradient = "0";
                if(isset($inputs['display_gradient']) && $inputs['display_gradient'] != '' && $inputs['display_gradient'] == "on") {
                    $display_gradient = "1";
                }
                $record->main_title = $inputs['main_title'];
                $record->description = $inputs['description'];
                $record->button_status = $btn_status;
                $record->display_gradient = $display_gradient;
                $main_btn = [];
                if((isset($inputs['main_banner_btn']) && !empty($inputs['main_banner_btn'])) && (isset($inputs['main_banner_btn_link']) && !empty($inputs['main_banner_btn_link']))) {
                    foreach ($inputs['main_banner_btn'] as $key => $value) {
                        if($value != '' && $inputs['main_banner_btn_link'][$key] != '') {
                            $main_btn[$key]['button'] = $value;
                            $main_btn[$key]['button_link'] = $inputs['main_banner_btn_link'][$key];
                        }
                    }   
                    $record->button_info = json_encode($main_btn);
                }
            }

            if ($record->save()) {
                Session::flash('success-message', 'Banners updated.');
                return '';
            }
        } else {
            $banners_order_count = Banners::where('type' , $record->type)->count();
            return View('admin.banners.edit-ajax', array('title' => 'Edit Banner', 'record' => $record, 'id' => $hashids->encode($record->id), 'banners_order_count' => $banners_order_count));
        }
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $modelCms = Banners::find($id);
        if (!empty($modelCms)) {
            if ($modelCms->delete()) {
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
        $record = Banners::find($id);

        if ($record) {
                    $record->e_status = $data['e_status'];
                    if ($record->save()) {
                        return 'TRUE';
                    }
        }
        return 'FALSE';
    }

    public function countOrder(Request $request){
        $order_count = Banners::where('type' , $request->type)->count();
        return $order_count;
    }

}
