<?php

namespace App\Http\Controllers\Admin;

use Hash,
    Mail,
    Session,
    Redirect,
    Auth,
    Validator,
    Excel,
    Cookie,
    DB;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Route;
use Hashids\Hashids;

class EmailTemplateController extends BaseController {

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
        $user = Auth::guard('admin')->user();
        return View('admin.email_templates.index', array('title' => 'Email Template List'));
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $user = Auth::guard('admin')->user();
        if ($data) {
            $sortColumn = array('v_template_title', 'v_template_subject');
            $query = EmailTemplate::select(['id', 'v_template_title', 'v_template_subject', 't_email_content']);

            if (isset($data['v_template_title']) && $data['v_template_title'] != '') {
                $query = $query->where('v_template_title', 'LIKE', '%' . trim($data['v_template_title']) . '%');
            }
            if (isset($data['v_template_subject']) && $data['v_template_subject'] != '') {
                $query = $query->where('v_template_subject', 'LIKE', '%' . trim($data['v_template_subject']) . '%');
            }
            if (isset($data['t_email_content']) && $data['t_email_content'] != '') {
                $query = $query->where('t_email_content', 'LIKE', '%' . trim($data['t_email_content']) . '%');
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
                $query = $query->orderBy('updated_at', 'desc');
            }

            $result = $query->paginate($rec_per_page);
            ;
            $arrResult = $result->toArray();

            $data = array();

            foreach ($arrResult['data'] as $key => $val) {
                $tech_array = [];
                $index = 0;
                $data[$key][$index++] = nl2br($val['v_template_title']);
                $data[$key][$index++] = $val['v_template_subject'];
                $action = '<div class="actions">';
                $action = '<div class="actions"><a class="btn btn-sm yellow-gold margin-bottom-5" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'email_template/edit/' . $hashids->encode($val['id']) . '"  title="Edit"><i class="fa fa-edit"></i> Edit</a>';

                $data[$key][$index++] = $action;
            }

            $return_data['data'] = $data;
            $return_data['recordsTotal'] = $arrResult['total'];
            $return_data['recordsFiltered'] = $arrResult['total'];
            $return_data['data_array'] = $arrResult['data'];
            return $return_data;
        }
    }

    public function anyAdd() {
        if (Input::all()) {
            $user = Auth::guard('admin')->user();

            Input::merge(array_map('trim', Input::all()));
            $inputs = Input::all();
            $records = new EmailTemplate;
            $records->v_template_title = trim($inputs['v_template_title']);
            $records->v_template_subject = trim($inputs['v_template_subject']);
            $records->t_email_content = trim($inputs['t_email_content']);
            $records->created_at = Carbon::now();
            $records->updated_at = Carbon::now();

            if ($records->save()) {
                Session::flash('success-message', 'Email Template added.');
                return '';
            }
        } else {
            return View('admin.email_templates.add_email_template', array('title' => 'Email Templates'));
        }
        return Redirect(ADMIN_URL . 'email_template');
    }

    public function anyEdit($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        if (Input::all()) {
            $user = Auth::guard('admin')->user();

            Input::merge(array_map('trim', Input::all()));

            $authUser = Auth::guard('admin')->user();
            $inputs = Input::all();

            $records = EmailTemplate::find($id);
            $records->v_template_title = trim($inputs['v_template_title']);
            $records->v_template_subject = trim($inputs['v_template_subject']);
            $records->t_email_content = str_replace(SITE_URL, '[SITE_URL]', trim($inputs['t_email_content']));

            $records->updated_at = Carbon::now();
            if ($records->save()) {
                Session::flash('success-message', 'Email Template has been updated successfully.');
                return '';
            }
        } else {
            $records = EmailTemplate::where('id', $id)->first();
            if ($records && !empty($records)) {
                return View('admin.email_templates.edit_email_template', array('records' => $records, 'title' => 'Email Templates', 'id' => $hashids->encode($records->id)));
            }
        }
        return Redirect(ADMIN_URL . 'email_template');
    }

    public function getDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $email_templates = EmailTemplate::find($id);
        if (!empty($email_templates)) {
            $email_templates->delete();
            return 'TRUE';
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
            $authUser = Auth::guard('admin')->user();
            if ($data['action'] == 'Delete') {
                $email_templates = EmailTemplate::whereIn('id', $data['ids'])->delete();
                if ($email_templates) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            }
        }
    }

}
