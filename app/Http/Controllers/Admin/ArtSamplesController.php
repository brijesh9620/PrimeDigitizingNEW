<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\ArtSamples;
use Illuminate\Support\Facades\Storage;
use Session;

class ArtSamplesController extends BaseController {

    public function __construct() {
        $this->block_ip();
    }

    public function getIndex() {

        return view('admin.art_samples.index', array('title' => 'Art Samples'));
    }

    public function anyListAjax(Request $request) {

        $data = $request->all();
        $query = new ArtSamples;
        $sortColumn = array('v_title', '', 'e_sample_type', 'd_price', 'e_status');

        if (isset($data['v_title']) && $data['v_title'] != '') {
            $query = $query->where('v_title', 'LIKE', '%' . trim($data['v_title']) . '%');
        }

        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', trim($data['e_status']));
        }
        if (isset($data['d_price']) && $data['d_price'] != '') {
            $query = $query->where('d_price', trim($data['d_price']));
        }
        if (isset($data['e_sample_type']) && $data['e_sample_type'] != '') {
            $query = $query->where('e_sample_type', trim($data['e_sample_type']));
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
            $query = $query->orderBy('updated_at', 'desc');
        }

        $paginate = $query->paginate($rec_per_page);
        $arrUsers = $paginate->toArray();

        $data = array();

        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = $val['v_title'];
            $data[$key][$index++] = '<img src="' . ADMIN_URL . 'view-image/' . $val['v_sample_img'] . '" width="100">';
            $data[$key][$index++] = $val['e_sample_type'];
            $data[$key][$index++] = $val['e_sample_type'] == 'Free' ? '' : $val['d_price'];
            $data[$key][$index++] = ($val['e_status'] == '1') ? 'Active' : 'Inactive';

            $action = '<div class="actions">';

            $action .= '<a class="edit btn default btn-sm yellow-gold" rel="' . $val['id'] . '" href="' . ADMIN_URL . 'art-samples/edit/' . $val['id'] . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

            $action .= '<a href="javascript:;" id="delete_record" rel="' . $val['id'] . '" delete-url="' . ADMIN_URL . 'art-samples/delete/' . $val['id'] . '" class="btn btn-sm btn-outline red" title="Delete"><i class="fa fa-times"></i> Delete </a>';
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
            $record = new ArtSamples;
            $record->v_title = trim($inputs['v_title']);
            $record->e_sample_type = trim($inputs['e_sample_type']);
            $record->e_status = trim($inputs['v_status']);
            $record->d_price = $inputs['e_sample_type'] == 'Free' ? Null : trim($inputs['d_price']);
            $record->i_created_by = auth()->guard('admin')->user()->id;

            if ($request->has('v_sample_img')) {
                $sample_img = $request->file('v_sample_img');
                $record->v_sample_img = Storage::disk('local')->putFile('sample_image_files', $sample_img);
            }

            if ($request->has('v_design_file')) {
                $designer_file = $request->file('v_design_file');
                $record->v_design_file = Storage::disk('local')->putFile('sample_art_designer_file', $designer_file);
            }

            if ($record->save()) {
                Session::flash('success-message', 'Art sample added.');
                return '';
            }
        }
        return View('admin.art_samples.add', array('title' => 'Add a new Art Sample'));
    }

    public function anyEdit($id, Request $request) {
        $record = ArtSamples::find($id);

        if (empty($record)) {
            return redirect(ADMIN_URL . 'banners');
        }

        $inputs = $request->all();

        if ($inputs) {
            $record->v_title = trim($inputs['v_title']);
            $record->e_sample_type = trim($inputs['e_sample_type']);
            $record->e_status = trim($inputs['v_status']);
            $record->d_price = $inputs['e_sample_type'] == 'Free' ? Null : trim($inputs['d_price']);
            $record->i_created_by = auth()->guard('admin')->user()->id;

            if ($request->has('v_sample_img')) {
                $sample_img = $request->file('v_sample_img');
                $record->v_sample_img = Storage::disk('local')->putFile('sample_image_files', $sample_img);
            }

            if ($request->has('v_design_file')) {
                $designer_file = $request->file('v_design_file');
                $record->v_design_file = Storage::disk('local')->putFile('sample_art_designer_file', $designer_file);
            }
            if ($record->save()) {
                Session::flash('success-message', 'Art sample updated.');
                return '';
            }
        }
        return View('admin.art_samples.edit', array('title' => 'Edit Art Sample', 'record' => $record));
    }

    public function anyDelete($id) {
        $record = ArtSamples::find($id);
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

}
