<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\PriceSettings;
use App\Models\DesignSettings;
use App\Models\OrderApplications;
use Illuminate\Support\Facades\Storage;
use Session,
    DB;
use Hashids\Hashids;
use App\Models\DesignFileType;
use App\Models\DesignCategory;
use Carbon\Carbon;

class DesignController extends BaseController {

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

    public function getIndex(Request $request) {
        $data = $request->all();
        $id = (isset($data['k'])) ? $data['k'] : '';
        return view('admin.design.index', ['title' => 'Design', 'id' => $id]);
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();

        $query = new DesignSettings;
        $sortColumn = array('', 'design_sku', 'design_name', '', 'price', 'discount_price', 'is_active', '');

        if (isset($data['k']) && $data['k'] != '') {
            $id = $hashids->decode($data['k'])[0];
            $query = $query->where('id', $id);
        }
        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('design_name', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('design_sku', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('design_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('price', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('stitch_count', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('file_type', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['design_name']) && $data['design_name'] != '') {
            $query = $query->where('design_name', trim($data['design_name']));
        }

        if (isset($data['design_sku']) && $data['design_sku'] != '') {
            $query = $query->where('design_sku', trim($data['design_sku']));
        }

        if (isset($data['design_type']) && $data['design_type'] != '') {
            $query = $query->where('design_type', trim($data['design_type']));
        }

        if (isset($data['price']) && $data['price'] != '') {
            $query = $query->where('price', trim($data['price']));
        }

        if (isset($data['discount_price']) && $data['discount_price'] != '') {
            $query = $query->where('discount_price', trim($data['discount_price']));
        }

        if (isset($data['is_active']) && $data['is_active'] != '') {
            $query = $query->where('is_active', trim($data['is_active']));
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
            if ($order_field == 'i_application_id') {
                $query = $query->orderBy(DB::raw("FIELD(i_application_id, '10', '4', '6', '9', '8', '3', '7', '1', '5', '11', '2')"), $sort_order);
            } else {
                $query = $query->orderBy($order_field, $sort_order);
            }
        } else {
            $query = $query->orderBy('is_active', 'desc');
            $query = $query->orderBy('created_at', 'desc');
        }

        $paginate = $query->paginate($rec_per_page);
        $arrUsers = $paginate->toArray();

        $data = array();

        if (!isset($request->start)) {
            $index_id = 0;
        } else {
            $index_id = $request->start;
        }

        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = ++$index_id;
            $data[$key][$index++] = ' <a class="design-show hide_content" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal" >' . $val['design_sku'] . '</a>';
            $data[$key][$index++] = $val['design_name'];

            $html = '';
            $v_image = [];
            if (isset($val['design']) && $val['design'] != '') {
                $v_image = json_decode($val['design']);
                if (json_last_error() !== 0) {
                    $v_image[] = $val['design'];
                }
            }
            $html = '';
            if (isset($v_image) && !empty($v_image)) {
                foreach ($v_image as $index1 => $image) {
                    if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image)) {
                        $cnt = ($index1 >= 1) ? $index1 : '';
                        $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                        $filename = str_replace(' ', '', $val['design_name']) . ' ' . $cnt . '.' . $file_ext;
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                        $download_url = SITE_URL . 'get-design-image/' . $image . '/' . $filename;
                        $html .= ($index1 >= 1) ? '<br/>' : '';
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $html .= '<img src="' . $generate_url . '" style="display: inline-block; max-height: 100px;margin-left: 10px;">';
//                            '<span class="ml-2"><a href="' . $download_url . '" download="' . $filename . '">' . $filename . '</a></span>'
                        } else {
                            $html .= '<span class="ml-2"><a href="' . $download_url . '" download="' . $filename . '">' . $filename . '</a></span>';
                        }
                    }
                }
            }

            $data[$key][$index++] = $html;
            $data[$key][$index++] = $val['is_free'] == '1' ? 'Free' : '<span id="price-' . $hashids->encode($val['id']) . '" class="price" data-value="' . $val['price'] . '">$' . $val['price'] . '</span><input type="text" class="price-input form-control input-icon hide" id="price-input-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '"><button class="change-price-button btn btn-primary hide" id="change-price-button-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '">Change</button><a class="edit-price ml-2" id="edit-price-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;"><i class="fa fa-edit"></i></i></a>';
            // $data[$key][$index++] = $val['discount_price'] != '' ? '$' . $val['discount_price'] : '';
            $data[$key][$index++] = $val['discount_price'] != '' ? '<span id="discount-price-' . $hashids->encode($val['id']) . '" class="discount-price" data-value="' . $val['discount_price'] . '">$' . $val['discount_price'] . '</span><input type="text" class="discount-price-input form-control input-icon hide" id="discount-price-input-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '"><button class="change-discount-price-button btn btn-primary hide" id="change-discount-price-button-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '">Change</button><a class="edit-discount-price ml-2" id="edit-discount-price-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;"><i class="fa fa-edit"></i></i></a><a class="delete-discount-price ml-2" id="delete-discount-price-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;"><i class="fa fa-times"></i></a>' : '<span id="discount-price-' . $hashids->encode($val['id']) . '" class="discount-price" data-value="00.00"></span><input type="text" class="discount-price-input form-control input-icon hide" id="discount-price-input-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '"><button class="change-discount-price-button btn btn-primary hide" id="change-discount-price-button-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '">Change</button><a class="edit-discount-price ml-2" id="edit-discount-price-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;"><i class="fa fa-edit"></i></a><a class="delete-discount-price ml-2 hide" id="delete-discount-price-' . $hashids->encode($val['id']) . '" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;"><i class="fa fa-times"></i></a>';
            $data[$key][$index++] = $val['design_type'];
//            $html = '';
//            $v_active_image = [];
//            $v_image_name = [];
//            $digitized_status = [];
//            if (isset($val['digitized_file']) && $val['digitized_file'] != '') {
//                $v_active_image = json_decode($val['digitized_file']);
//                $v_image_name = json_decode($val['digitized_file_name']);
//                $digitized_status = json_decode($val['digitized_file_status']);
//                if (json_last_error() !== 0) {
//                    $v_active_image[] = $val['digitized_file'];
//                    $v_image_name[] = $val['digitized_file_name'];
//                    $digitized_status[] = $val['digitized_file_status'];
//                }
//            }
//
//            $html = '';
//            if (isset($v_active_image) && !empty($v_active_image)) {
//                foreach ($v_active_image as $index2 => $img) {
//                    if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $img)) {
//                        $cnt = ($index2 >= 1) ? $index2 : '';
//                        $file_ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
//                        $filename = str_replace(' ', '', $val['design_name']) . '_digitized ' . $cnt . '.' . $file_ext;
//                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($img, 'design');
//                        $download_url = SITE_URL . 'get-design-image/' . $img . '/' . $v_image_name[$index2];
//                        $html .= ($index2 >= 1) ? '<br/>' : '';
//                        $d_status = $digitized_status[$index2] == '1' ? 'checked' : '';
//                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
//                            $html .= '<div class="att-img-preview margin-top-5 mt-1"><img src="' . $generate_url . '" style="display: inline-block; max-height: 100px;margin-left: 10px;"><span class="ml-2"><a href="' . $download_url . '" download="' . $v_image_name[$index2] . '">' . $v_image_name[$index2] . '</a></span>
//                                <label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 digitized_design_status">
//                                    <input type="checkbox" name="digitized_status" rel="' . $index2 . '" class="customer_sew_out switch change_digitizing_design_image_status digitized_table_status" data-href="' . ADMIN_URL . 'design/change-upload-image-status" data-type="sample" data-id="' . $hashids->encode($val['id']) . '" id="digitized_status" ' . $d_status . ' value="' . $digitized_status[$index2] . '">
//                                    <span class="slider"></span>
//                                </label></div>';
//                        } else {
//                            $html .= '<div class="att-img-preview margin-top-5 mt-1"><span class="ml-2"><a href="' . $download_url . '" download="' . $v_image_name[$index2] . '">' . $v_image_name[$index2] . '</a></span><label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 digitized_design_status">
//                                    <input type="checkbox" name="digitized_status" rel="' . $index2 . '" class="customer_sew_out switch change_digitizing_design_image_status digitized_table_status" data-href="' . ADMIN_URL . 'design/change-upload-image-status" data-type="sample" data-id="' . $hashids->encode($val['id']) . '" id="digitized_status" ' . $d_status . ' value="' . $digitized_status[$index2] . '">
//                                    <span class="slider"></span>
//                                </label></div>';
//                        }
//                    }
//                }
//            }
//            $data[$key][$index++] = $html;

            $status = $val['is_active'] == '1' ? 'checked' : '';

            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="price_change_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="design_setting_status" value="' . $val['is_active'] . '" ' . $status . ' ' . (auth()->guard('admin')->user()->e_user_type == 'Admin' ? '' : 'disabled') . '>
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
                $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'design/edit/' . $hashids->encode($val['id']) . '" edit-url="' . ADMIN_URL . 'design/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

                $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'design/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                $action .= '</div></div></div>';
            }
            $data[$key][$index++] = $action;
        }

        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrUsers['total'];
        $return_data['recordsFiltered'] = $arrUsers['total'];
        $return_data['data_array'] = $arrUsers['data'];
        return $return_data;
    }

    public function anyAdd(Request $request) {
        $inputs = $request->all();
        $hashids = new Hashids();

        if ($inputs) {
            $record = new DesignSettings;
            $status = "0";
            if (isset($inputs['is_active']) && $inputs['is_active'] != '' && $inputs['is_active'] == "on") {
                $status = "1";
            }

            $sku = 0;
            $sku_count = 0;
            if ($inputs['design_type'] == "Embroidery") {
                $count = DesignSettings::withTrashed()->where('design_type', 'Embroidery')->count();
                $sku_count = $count + 1;
                $sku = 'E' . str_pad($sku_count, 5, "0", STR_PAD_LEFT);
            } else {
                $count = DesignSettings::withTrashed()->where('design_type', 'Vector Art')->count();
                $sku_count = $count + 1;
                $sku = 'V' . str_pad($sku_count, 5, "0", STR_PAD_LEFT);
            }
            $record->design_type = trim($inputs['design_type']);
            $record->design_name = trim($inputs['design_name']);
            $record->design_sku = $sku;
            $record->is_free = trim($inputs['is_free']);
            $record->dimensions_type = trim($inputs['e_dimensions_type']);
            $record->dimensions_width = (isset($inputs['d_dimensions_type']) && $inputs['d_dimensions_type'] == 'Width') ? $inputs['d_dimensions_width'] : null;
            $record->dimensions_height = (isset($inputs['d_dimensions_type']) && $inputs['d_dimensions_type'] == 'Height') ? $inputs['d_dimensions_width'] : null;
            $record->price = $inputs['is_free'] == '1' ? null : $inputs['price'];
            $record->discount_price = $inputs['discount_price'];
            $record->stitch_count = $inputs['stitch_count'];
            $types = $categories = array();
            if ($inputs['category'] && !empty($inputs['category'])) {
                foreach ($inputs['category'] as $key => $category) {
                    $categories[$key] = $hashids->decode($category)[0];
                }
            }
            if ($inputs['file_type'] && !empty($inputs['file_type'])) {
                foreach ($inputs['file_type'] as $key => $type) {
                    $types[$key] = $hashids->decode($type)[0];
                }
            }
            $record->design_category = implode(',', $categories);
            $record->file_type = implode(',', $types);
            $record->is_active = $status;

            if ($request->has('v_image')) {
                $v_active_image = [];
                $files = $request->file('v_image');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                foreach ($files as $index => $file) {
                    $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $filePath = DESIGN_PATH;
                    $files_name = DESIGN_PATH . '/' . $fileName;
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
                $record->design = json_encode($v_active_image);
            }

            if ($request->has('v_application_images')) {
                $v_image = [];
                $v_image_name = [];
                $v_image_status = [];
                $files = $request->file('v_application_images');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                foreach ($files as $index => $file) {
                    $file_name = $file->getClientOriginalName();
                    $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $filePath = DESIGN_PATH;
                    $files_name = DESIGN_PATH . '/' . $fileName;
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
                        $v_image_name[] = $file_name;
                        $v_image_status[] = $inputs['digitizing_status'][$index];
                    }
                }
                $record->digitized_file = json_encode($v_image);
                $record->digitized_file_name = json_encode($v_image_name);
                $record->digitized_file_status = json_encode($v_image_status);
            }

            if ($record->save()) {
                Session::flash('success-message', 'design has been added.');
                //return '';
                $return['redirect_url'] = ADMIN_URL . 'design';
                $return['success'] = 'url';
                return $return;
            }
        }
        $record = DesignCategory::where(['is_active' => 1, 'is_deleted' => 0])->orderBy('name', 'asc')->pluck('name', 'id')->all();
        $categories = array();
        if ($record) {
            foreach ($record as $key => $type) {
                $categories[$hashids->encode($key)] = $type;
            }
        }
        return View('admin.design.add', ['title' => 'Add a new Design', 'categories' => $categories]);
    }

    public function anyEdit($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = DesignSettings::find($id);

        if (empty($record)) {
            return redirect(ADMIN_URL . 'price');
        } else {
            $types = $existing_categories = array();
            if ($record->design_category != '') {
                $category = explode(',', $record->design_category);
                if (!empty($category)) {
                    foreach ($category as $c) {
                        $existing_categories[] = $hashids->encode(trim($c));
                    }
                }
            }
            if ($record->file_type != '') {
                $file_type = explode(',', $record->file_type);
                if (!empty($file_type)) {
                    foreach ($file_type as $f) {
                        $types[] = $hashids->encode(trim($f));
                    }
                }
            }
        }

        $inputs = $request->all();

        if ($inputs) {
            //pr($inputs, 1);
            $status = "0";
            if (isset($inputs['is_active']) && $inputs['is_active'] != '' && $inputs['is_active'] == "on") {
                $status = "1";
            }
            $record->design_type = trim($inputs['design_type']);
            $record->design_name = trim($inputs['design_name']);
            $record->is_free = trim($inputs['is_free']);
            $record->dimensions_type = trim($inputs['e_dimensions_type']);
            $record->dimensions_width = (isset($inputs['d_dimensions_type']) && $inputs['d_dimensions_type'] == 'Width') ? $inputs['d_dimensions_width'] : null;
            $record->dimensions_height = (isset($inputs['d_dimensions_type']) && $inputs['d_dimensions_type'] == 'Height') ? $inputs['d_dimensions_width'] : null;
            $record->price = $inputs['is_free'] == '1' ? null : $inputs['price'];
            $record->discount_price = $inputs['discount_price'];
            $record->stitch_count = ($inputs['design_type'] == 'Embroidery' ? $inputs['stitch_count'] : null);
            $types = $categories = array();
            if ($inputs['category'] && !empty($inputs['category'])) {
                foreach ($inputs['category'] as $key => $category) {
                    $categories[$key] = trim($hashids->decode($category)[0]);
                }
            }
            if ($inputs['file_type'] && !empty($inputs['file_type'])) {
                foreach ($inputs['file_type'] as $key => $type) {
                    $types[$key] = trim($hashids->decode($type)[0]);
                }
            }
            $record->design_category = implode(',', $categories);
            $record->file_type = implode(',', $types);
            $record->is_active = $status;


            if ($request->has('v_image')) {
                $v_image = [];
                $files = $request->file('v_image');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                foreach ($files as $index => $file) {
                    $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $filePath = DESIGN_PATH;
                    $files_name = DESIGN_PATH . '/' . $fileName;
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
                $record->design = json_encode($v_image);
            }

            $v_image_status = [];
            if (isset($inputs['digitizing_status_edit']) && !empty($inputs['digitizing_status_edit'])) {
                $v_image_status = $inputs['digitizing_status_edit'];
            }

            if ($request->has('v_application_images')) {
                $v_active_image = [];
                //$v_image_status = [];
                $v_image_name = [];
                $files = $request->file('v_application_images');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                foreach ($files as $index => $file) {
                    $file_name = $file->getClientOriginalName();
                    $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $filePath = DESIGN_PATH;
                    $files_name = DESIGN_PATH . '/' . $fileName;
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
                        $v_image_name[] = $file_name;
                        $v_image_status[] = $inputs['digitizing_status'][$index];
                    }
                }
                $designfile1 = json_decode($record->digitized_file);
                if ($record->digitized_file != '') {
                    $DesignerFiles1 = array_merge($designfile1, $v_active_image);
                } else {
                    $DesignerFiles1 = $v_active_image;
                }
                $record->digitized_file = json_encode($DesignerFiles1);

                $designfilename1 = json_decode($record->digitized_file_name);
                if ($record->digitized_file_name != '') {
                    $DesignerFilesName1 = array_merge($designfilename1, $v_image_name);
                } else {
                    $DesignerFilesName1 = $v_image_name;
                }
                $record->digitized_file_name = json_encode($DesignerFilesName1);

                /* $designfilestatus1 = json_decode($record->digitized_file_status);
                  if($record->digitized_file != '') {
                  $DesignerFilesStatus1 = array_merge($designfilestatus1, $v_image_status);
                  } else {
                  $DesignerFilesStatus1 = $v_image_status;
                  } */
            }
            $record->digitized_file_status = json_encode($v_image_status);

            if ($record->save()) {
                Session::flash('success-message', 'design has been updated.');
                return '';
            }
        }
        $records = DesignCategory::where(['is_active' => 1, 'is_deleted' => 0])->orderBy('name', 'asc')->pluck('name', 'id')->all();
        $categories = array();
        if ($records) {
            foreach ($records as $key => $type) {
                $categories[$hashids->encode($key)] = $type;
            }
        }
        $FileTypes = DesignFileType::where(['design_type' => 'Embroidery', 'is_active' => 1, 'is_deleted' => 0])->orderBy('name', 'asc')->pluck('name', 'id')->all();
        $file_types = array();
        if ($FileTypes) {
            foreach ($FileTypes as $key => $type) {
                $file_types[$hashids->encode($key)] = $type;
            }
        }
        return View('admin.design.edit', array('title' => 'Edit Design', 'record' => $record, 'id' => $hashids->encode($record->id), 'types' => $types, 'existing_categories' => $existing_categories, 'categories' => $categories, 'file_types' => $file_types))->render();
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $application = DesignSettings::where('id', $id)->first();
        $record = DesignSettings::find($id);
        if (!empty($record)) {
            $record->is_deleted = '1';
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

    public function editStatus(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = DesignSettings::find($id);

        if ($record) {
            $record->is_active = $data['e_status'];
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
            $record = DesignSettings::where('id', $data['order_id'])->first();

            $Files = [];
            $FileNames = [];
            if ($data['image_type'] == 'simple') {
                $designFile = $record->design;
                $Files = json_decode($record->design);
                if (json_last_error() !== 0) {
                    $Files[] = $record->design;
                }
                unset($Files[$data['image_no']]);
                $record->design = json_encode(array_values($Files));
            } else if ($data['image_type'] == 'digitized') {
                $designFile = $record->digitized_file;
                $Files = json_decode($record->digitized_file);
                $FilesNames = json_decode($record->digitized_file_name);
                $fileStatus = json_decode($record->digitized_file_status);
                if (json_last_error() !== 0) {
                    $Files[] = $record->digitized_file;
                    $FilesNames[] = $record->digitized_file_name;
                    $fileStatus[] = $record->digitized_file_status;
                }
                unset($Files[$data['image_no']]);
                unset($FilesNames[$data['image_no']]);
                unset($fileStatus[$data['image_no']]);
                $record->digitized_file = json_encode(array_values($Files));
                $record->digitized_file_name = json_encode(array_values($FilesNames));
                $record->digitized_file_status = json_encode(array_values($fileStatus));
            }
            if ($record->save()) {

                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function changeUploadImageStatus(Request $request) {
        $data = $request->all();
        $hashids = new Hashids();

        if (isset($data['order_id']) && isset($data['image_type']) && isset($data['image_no']) && isset($data['status']) && $data['order_id'] != '' && $data['image_type'] != '' && $data['image_no'] != '' && $data['status'] != '') {
            $id = $hashids->decode($data['order_id'])[0];
            $designFile = DesignSettings::where('id', $id)->first();
            $Files_status = [];
            $FileNames = [];
            if (isset($designFile) && !empty($designFile)) {

                $Files_status = json_decode($designFile->digitized_file_status);
                if (json_last_error() !== 0) {
                    $Files_status[] = $designFile->digitized_file_status;
                }

                foreach ($Files_status as $key => $value) {
                    if ($key == $data['image_no']) {
                        $Files_status[$key] = $data['status'];
                    } else {
                        $Files_status[$key] = '0';
                    }
                }
                //$Files_status[$data['image_no']] = $data['status'];
                $designFile->digitized_file_status = json_encode(array_values($Files_status));

                if ($designFile->save()) {
                    return 'TRUE';
                }
            } else {
                return 'FALSE';
            }
        }
        return 'FALSE';
    }

    public function getDetails(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $design = DesignSettings::where('id', $id)->first();
        if (!empty($design)) {

            if (isset($design['design_category']) && $design['design_category'] != '') {
                $design_category = explode(',', $design['design_category']);
                $categories = DesignCategory::whereIn('id', $design_category)->pluck('name')->all();
                $design['design_category_text'] = implode(', ', $categories);
            }

            if (isset($design['file_type']) && $design['file_type'] != '') {
                $file_type = explode(',', $design['file_type']);
                $FileTypes = DesignFileType::whereIn('id', $file_type)->pluck('name')->all();
                $design['file_type_text'] = implode(', ', $FileTypes);
            }

            $html = '';
            $v_image = [];
            if (isset($design['design']) && $design['design'] != '') {
                $v_image = json_decode($design['design']);
                if (json_last_error() !== 0) {
                    $v_image[] = $design['design'];
                }
            }
            $html = '';
            if (isset($v_image) && !empty($v_image)) {
                foreach ($v_image as $index1 => $image) {
                    if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image)) {
                        $cnt = ($index1 >= 1) ? $index1 : '';
                        $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                        $filename = str_replace(' ', '', $design['design_name']) . ' ' . $cnt . '.' . $file_ext;
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                        $download_url = SITE_URL . 'get-design-image/' . $image . '/' . $filename;
                        $html .= ($index1 >= 1) ? '<br/>' : '';
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $html .= '<img src="' . $generate_url . '" style="display: inline-block; max-height: 100px;margin-left: 10px;"><span class="ml-2"><a href="' . $download_url . '" download="' . $filename . '">' . $filename . '</a></span>';
                        } else {
                            $html .= '<span class="ml-2"><a href="' . $download_url . '" download="' . $filename . '">' . $filename . '</a></span>';
                        }
                    }
                }
            }

            $design['design'] = $html;

            $html = '';
            $v_active_image = [];
            $v_image_name = [];
            $digitized_status = [];
            if (isset($design['digitized_file']) && $design['digitized_file'] != '') {
                $v_active_image = json_decode($design['digitized_file']);
                $v_image_name = json_decode($design['digitized_file_name']);
                $digitized_status = json_decode($design['digitized_file_status']);
                if (json_last_error() !== 0) {
                    $v_active_image[] = $design['digitized_file'];
                    $v_image_name[] = $design['digitized_file_name'];
                    $digitized_status[] = $design['digitized_file_status'];
                }
            }

            $html = '';
            if (isset($v_active_image) && !empty($v_active_image)) {
                foreach ($v_active_image as $index2 => $img) {
                    $checkbox_html = '';
                    if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $img)) {
                        $cnt = ($index2 >= 1) ? $index2 : '';
                        $file_ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
                        $filename = str_replace(' ', '', $design['design_name']) . '_digitized ' . $cnt . '.' . $file_ext;
                        $generate_url = \App\Http\Controllers\AuthenticateController::getURI($img, 'design');
                        $download_url = SITE_URL . 'get-design-image/' . $img . '/' . $v_image_name[$index2];
                        $html .= ($index2 >= 1) ? '<br/>' : '';
                        $d_status = $digitized_status[$index2] == '1' ? 'checked' : '';
                        if (count($v_active_image) > 1) {
                            $checkbox_html .= '<label class="switch s-icons s-outline s-outline-primary ml-2 mt-1 digitized_design_status"><input type="checkbox" name="digitized_status" rel="' . $index2 . '" class="customer_sew_out switch change_digitizing_design_image_status digitized_table_status" data-href="' . ADMIN_URL . 'design/change-upload-image-status" data-type="sample" data-id="' . $hashids->encode($design['id']) . '" id="digitized_status" ' . $d_status . ' value="' . $digitized_status[$index2] . '"><span class="slider"></span></label>';
                        }
                        if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                            $html .= '<div class="att-img-preview margin-top-5 mt-1"><img src="' . $generate_url . '" style="display: inline-block; max-height: 100px;margin-left: 10px;"><span class="ml-2"><a href="' . $download_url . '" download="' . $v_image_name[$index2] . '">' . $v_image_name[$index2] . '</a></span>' . $checkbox_html . '</div>';
                        } else {
                            $html .= '<div class="att-img-preview margin-top-5 mt-1"><span class="ml-2"><a href="' . $download_url . '" download="' . $v_image_name[$index2] . '">' . $v_image_name[$index2] . '</a></span>' . $checkbox_html . '</div>';
                        }
                    }
                }
            }
            $design['digitized_file'] = $html;
            unset($design['id']);
            return json_encode($design);
        }
        return false;
    }

    public function changeDesignPrice(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $record = DesignSettings::where('id', $id)->update(['price' => $request->price_value]);
        if ($record) {
            return 'TRUE';
        } else {
            return 'FALSE';
        }
    }

    public function changeDesignDiscountPrice(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $record = DesignSettings::where('id', $id)->update(['discount_price' => $request->price_value]);
        if ($record) {
            return 'TRUE';
        } else {
            return 'FALSE';
        }
    }

    public function removeDesignDiscountPrice(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $record = DesignSettings::where('id', $id)->update(['discount_price' => null]);
        if ($record) {
            return 'TRUE';
        } else {
            return 'FALSE';
        }
    }

}
