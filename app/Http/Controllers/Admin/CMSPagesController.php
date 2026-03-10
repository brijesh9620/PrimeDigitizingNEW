<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Hash,
    Mail,
    Redirect,
    Validator,
    Excel,
    Cookie,
    Auth,
    Session,
    DB,
    URL;
use App\Models\Cms;
use Illuminate\Support\Str;
use Hashids\Hashids;

class CMSPagesController extends BaseController {

    public function __construct() {
        $this->block_ip();
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user->e_user_type != 'Admin' && $auth_user->e_user_type != 'SEO') {
                return redirect(ADMIN_PATH . 'dashboard');
            }
            return $next($request);
        });
    }

    public function getIndex() {

        return view('admin.cms.index', array('title' => 'Pages'));
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $query = new Cms;
        $sortColumn = array('v_title', 'v_meta_title', 'v_meta_keywords', 'e_status', 'updated_at');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('v_title', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_meta_title', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_meta_keywords', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['v_title']) && $data['v_title'] != '') {
            $query = $query->where('v_title', 'LIKE', '%' . trim($data['v_title']) . '%');
        }
        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', '=', trim($data['e_status']));
        }
        if (isset($data['v_meta_title']) && $data['v_meta_title'] != '') {
            $query = $query->where('v_meta_title', 'LIKE', '%' . trim($data['v_meta_title']) . '%');
        }
        if (isset($data['v_meta_keywords']) && $data['v_meta_keywords'] != '') {
            $query = $query->where('v_meta_keywords', 'LIKE', '%' . trim($data['v_meta_keywords']) . '%');
        }
        if (isset($data['updated_at_from']) && $data['updated_at_from'] != '') {
            $query = $query->where(DB::raw('DATE(updated_at)'), '>=', trim(date('Y-m-d', strtotime($data['updated_at_from']))));
        }
        if (isset($data['updated_at_to']) && $data['updated_at_to'] != '') {
            $query = $query->where(DB::raw('DATE(updated_at)'), '<=', trim(date('Y-m-d', strtotime($data['updated_at_to']))));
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

        $paginate = $query->paginate($rec_per_page);
        $arrUsers = $paginate->toArray();

        $data = array();

        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            //  $data[$key][$index++] = '<input type="checkbox" name="id[]" value="' . $hashids->encode($val['id']) . '" class="delete_' . $hashids->encode($val['id']) . '">';
            $data[$key][$index++] = $val['v_title'];
            $data[$key][$index++] = $val['v_meta_title'];
            $data[$key][$index++] = $val['v_meta_keywords'];
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $status_html = '<div class="col-xl-6 mx-aut status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_page" value="' . $val['e_status'] . '" ' . $status . '>
                            <span class="slider"></span>
                        </label>
                    </div>';
            $data[$key][$index++] = ($val['e_page_type'] != 'Permanent') ? $status_html : '';
            $data[$key][$index++] = date('m/d/Y h:i A', strtotime($val['updated_at']));
            $action = '<div class="actions">';
            /* $action .= '<a href="' . ADMIN_URL . 'cms-pages/view/' . $hashids->encode($val['id']) . '" rel="' . $hashids->encode($val['id']) . '" class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" title="View"><i class="fa fa-eye"></i> View</a>';
              $action .= '<a href="' . ADMIN_URL . 'cms-pages/edit/' . $hashids->encode($val['id']) . '" class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5" rel="' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

              if ($val['e_page_type'] == 'Dynamic') {
              $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'cms-pages/delete/' . $hashids->encode($val['id']) . '" class="edit btn btn-sm btn-outline-primary" title="Delete"><i class="fa fa-times"></i> Delete </a>';
              } */
            $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
            if ($val['e_page_type'] != 'Permanent') {
                $action .= '<a href="' . ADMIN_URL . 'cms-pages/view/' . $hashids->encode($val['id']) . '" rel="' . $hashids->encode($val['id']) . '" class="dropdown-item" title="View"><i class="fa fa-eye"></i> View</a>';
            }
            $action .= '<a href="' . ADMIN_URL . 'cms-pages/edit/' . $hashids->encode($val['id']) . '" class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';
            if ($val['e_page_type'] == 'Dynamic') {
                $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'cms-pages/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            }
            $action .= '</div></div></div>';
            $action .= '</div>';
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

        if ($inputs) {
            $modelCmsCount = Cms::where(['v_slug' => $inputs['v_slug']])->count();
            $status = "0";
            if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                $status = "1";
            }
            if ($modelCmsCount == 0) {
                $modelCms = new Cms;
                $modelCms->v_title = trim($inputs['v_title']);
                $modelCms->t_content = str_replace(SITE_URL, '[SITE_URL]', trim($inputs['v_description']));
                $modelCms->i_order = trim($inputs['v_order']);
                $modelCms->e_status = $status;
                $modelCms->v_slug = trim($inputs['v_slug']);
                $modelCms->v_meta_title = trim($inputs['v_meta_title']);
                $modelCms->v_meta_keywords = trim($inputs['v_meta_keywords']);
                $modelCms->v_meta_description = trim($inputs['v_meta_description']);

                if ($request->hasFile('v_banner_image')) {
                    /* $image = $request->file('v_banner_image');
                      $name = time() . '.' . $image->getClientOriginalExtension();
                      $destinationPath = BANNERS_PATH;
                      $image->move($destinationPath, $name);
                      $modelCms->v_banner_image = $name; */

                    $image = $request->file('v_banner_image');
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $fileName = time() . '.' . $image->getClientOriginalExtension();
                    $filePath = BANNERS_PATH;
                    $files_name = BANNERS_PATH . '/' . $fileName;
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $fileName,
                        'SourceFile' => $image,
                        'ContentType' => $image->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);

                    $modelCms->v_banner_image = $fileName;
                }

                if ($modelCms->save()) {
                    Session::flash('success-message', 'CMS page added successully.');
                    $return['redirect_url'] = ADMIN_URL . 'cms-pages';
                    $return['success'] = 'url';
                    return $return;
                }
            } else {
                return json_encode(['v_slug' => array('Slug already exists.')]);
            }
        }
        return View('admin.cms.add', array('title' => 'Add a new page'));
    }

    public function anyEdit($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $modelCms = Cms::find($id);

        if (empty($modelCms)) {
            return redirect(ADMIN_URL . 'cms-pages');
        }

        $inputs = $request->all();
        if ($inputs) {
            $modelCmsCount = 0;
            if (isset($inputs['v_slug'])) {
                $modelCmsCount = Cms::where(['v_slug' => $inputs['v_slug']])->where('id', '!=', $id)->count();
            }
            $status = "0";
            if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                $status = "1";
            }

            if ($modelCmsCount == 0) {
                $records = Cms::where('id', $id)->first();
                $oldOrder = $records['i_order'];
                if (isset($inputs['v_order'])) {
                    if ($oldOrder > $inputs['v_order']) {
                        $orderData = Cms::where('i_order', '>=', $inputs['v_order'])->where('i_order', '<', $oldOrder)->pluck('id');
                        $orderData = $orderData->toArray();

                        if ($orderData) {
                            Cms::whereIn('id', $orderData)->increment('i_order');
                        }
                    } else if ($oldOrder < $inputs['v_order']) {
                        $orderData = Cms::where('i_order', '<=', $inputs['v_order'])->where('i_order', '>', $oldOrder)->pluck('id');
                        $orderData = $orderData->toArray();

                        if ($orderData) {
                            Cms::whereIn('id', $orderData)->decrement('i_order');
                        }
                        $countData = Cms::count();

                        if ($inputs['v_order'] > $countData) {
                            $inputs['v_order'] = $countData;
                        }
                    }
                }

                $modelCms->v_title = trim($inputs['v_title']);
                $modelCms->t_content = (isset($inputs['v_description'])) ? str_replace(SITE_URL, '[SITE_URL]', trim($inputs['v_description'])) : '';
                $modelCms->i_order = isset($inputs['v_order']) ? trim($inputs['v_order']) : 0;
                /* $slug = preg_replace("/[^a-zA-Z0-9-]/", '-', $inputs['v_title']);
                  $slug = preg_replace('/-{2,}/','-', $slug);
                  $slug = strtolower(trim($slug, '-')); */
                $modelCms->v_slug = isset($inputs['v_slug']) ? trim($inputs['v_slug']) : '';
                if ($modelCms->e_page_type == 'Dynamic') {
                    $modelCms->e_status = $status;
                }
                $modelCms->v_meta_title = trim($inputs['v_meta_title']);
                $modelCms->v_meta_keywords = trim($inputs['v_meta_keywords']);
                $modelCms->v_meta_description = trim($inputs['v_meta_description']);

                if ($request->hasFile('v_banner_image')) {
                    $image = $request->file('v_banner_image');
                    $name = time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = BANNERS_PATH;
                    $image->move($destinationPath, $name);
                    $modelCms->v_banner_image = $name;
                }

                if ($modelCms->save()) {
                    Session::flash('success-message', 'CMS edited.');
                    return '';
                }
            } else {
                return json_encode(['v_slug' => array('Slug already exists.')]);
            }
        }
        return View('admin.cms.edit', array('title' => 'Edit Page Content', 'modelCms' => $modelCms, 'id' => $hashids->encode($modelCms->id)));
    }

    public function anyView($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $modelCms = Cms::find($id);
        if (empty($modelCms)) {
            return redirect(ADMIN_URL . 'cms-pages');
        }

        return View('admin.cms.view', array('title' => 'Page Content', 'modelCms' => $modelCms, 'id' => $hashids->encode($id)));
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $modelCms = Cms::find($id);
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

    public function getCmsPage($slug) {
        $modelCms = Cms::where(['v_slug' => $slug])->first();
        if (!empty($modelCms)) {
            return View('admin.cms.cms_page', array('title' => $modelCms->v_title, 'modelCms' => $modelCms));
        }
    }

    public function postCheckSlugExists(Request $request) {
        $data = $request->all();
        if (isset($data['id'])) {
            
        } else {
            $modelCms = Cms::where(['v_slug' => $data['v_slug']])->count();
            $result = $modelCms == 0 ? 'TRUE' : 'FALSE';
        }
        return $result;
    }

    public function editStatus(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = Cms::find($id);

        if ($record) {
            $record->e_status = $data['e_status'];
            if ($record->save()) {
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

}
