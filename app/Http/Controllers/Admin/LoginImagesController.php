<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LoginImages;
use Session;
use Hashids\Hashids;
use Illuminate\Support\Facades\Storage;

class LoginImagesController extends Controller
{
    //
    public function __construct() {
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user->e_user_type != 'Admin') {
                return redirect(ADMIN_PATH . 'dashboard');
            }
            return $next($request);
        });
    }

    public function getIndex() {

        return view('admin.login_images.index', array('title' => 'Login Images'));
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $query = new LoginImages;
        $sortColumn = array( '', 'e_status');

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
        $sort_order = '';
        $order_field = '';
        if(isset($data['order'])) {
            $sort_order = $data['order']['0']['dir'];
            $order_field = $sortColumn[$data['order']['0']['column']];
        }

        if ($sort_order != '' && $order_field != '') {
            $query = $query->orderBy($order_field, $sort_order);
        } else {
            $query = $query->orderBy('e_status', 'asc');
            $query = $query->orderBy('created_at', 'desc');
        }

        $paginate = $query->paginate($rec_per_page);
        $arrUsers = $paginate->toArray();

        $data = array();

        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = $val['v_image'] !== null && Storage::disk('s3')->exists(BANNERS_PATH . '/' . $val['v_image']) ? '<img src="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_image'],'banner') . '" width="100">' : '';
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_image" value="' . $val['e_status'] . '" ' . $status . '>
                            <span class="slider"></span>
                        </label>
                    </div>';
            $action = '<div class="actions">';
            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'login-images/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            $action .= '</div>';
            $data[$key][$index++] = $action;
        }

        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrUsers['total'];
        $return_data['recordsFiltered'] = $arrUsers['total'];
        $return_data['data_array'] = $arrUsers['data'];
        return $return_data;
    }

    /*public function anyAdd(Request $request) {

        $inputs = $request->all();

        if ($inputs) {
            $modelCms = new LoginImages;
            $modelCms->e_status = trim($inputs['v_status']);

            if ($request->hasFile('v_banner_image')) {
                $image = $request->file('v_banner_image');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                // $image = $request->file('v_banner_image');
                // $name = time() . '.' . $image->getClientOriginalExtension();
                // $store = Storage::disk('s3')->put(BANNERS_PATH, $image, 'public');
                $fileName = time() . '.' . $image->getClientOriginalExtension();
                $filePath = BANNERS_PATH;
                $files_name = BANNERS_PATH. '/' . $fileName;
                $request_status = $s3->putObject([ 
                    'Bucket' => $bucket, 
                    'Key' => $filePath."/".$fileName,
                    'SourceFile' => $image,
                    'ContentType' => $image->getMimeType(),
                    'ACL' => ACL_VISIBILITY 
                ]);
                if ($request_status) {
                    $filename = $fileName;
                    $modelCms->v_image = $filename;
                }
            }

            if ($modelCms->save()) {
                Session::flash('success-message', 'Image has been added successully.');
                return '';
            }
        }
        return View('admin.login_images.add', array('title' => 'Add a new image'));
    }*/

    public function anyAdd(Request $request) {

        $inputs = $request->all();

        if ($inputs) {
            foreach ($inputs['v_application_images'] as $key => $value) {
                $image = $value;
                $modelCms = new LoginImages;
                $status = "0";
                if(isset($inputs['v_status']) && $inputs['v_status'] != '' && $inputs['v_status'] == "on") {
                    $status = "1";
                }
                $modelCms->e_status = $status;

                if ($image) {
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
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

                    $result = $modelCms->save();
                }
            }
            

            if ($result) {
                Session::flash('success-message', 'Image added.');
                return '';
            }
        }
        return View('admin.login_images.multiple', array('title' => 'Add multiple images'));
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $modelCms = LoginImages::find($id);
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
        $record = LoginImages::find($id);

        if ($record) {
            $record->e_status = $data['e_status'];
            if ($record->save()) {
                return 'TRUE';
            }
        }
        return 'FALSE';
    }
}
