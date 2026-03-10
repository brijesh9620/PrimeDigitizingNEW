<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Sewout;
use App\Models\OrderApplications;
use App\Models\CustomerPriceSettings;
use App\Models\SewoutPriceSettings;
use Illuminate\Support\Facades\Storage;
use Session,
    DB,
    Validator;
use Carbon\Carbon;
use Hashids\Hashids;

class SewoutController extends BaseController {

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
        $applications = $this->getPricingApplication();
        $mixApplication = [];
        foreach ($applications['embroidery'] as $key => $value) {
            $mixApplication[] = ['value' => $key, 'label' => $value . ' (Embroidery)'];
        }

//        foreach ($applications['vectorArt'] as $key => $value) {
//            $mixApplication[] = ['value' => $key, 'label' => $value . ' (Vector Art)'];
//        }
        return view('admin.sewout.index', ['title' => 'Sewout Settings', 'applications' => $applications, 'mixApplication' => $mixApplication]);
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $applications = $this->getPricingApplication();
        $turnaround = $this->getTurnaround();
        $auth_user = auth()->guard('admin')->user();

        $query = new Sewout;
        $sortColumn = array('id', 'name', 'i_application_id', 'e_status');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('name', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['i_application_id']) && $data['i_application_id'] != '') {
            $res = explode('_', $data['i_application_id']);
            if (isset($res[1])) {
                if ($res[1] == 'vectorArt') {
                    $query = $query->where('e_price_type', 'Vector Art Pricing')->where('i_application_id', $res[0]);
                } else {
                    $query = $query->where('e_price_type', 'Embroidery Pricing')->where('i_application_id', $res[0]);
                }
            }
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
            $query = $query->orderBy('e_status', 'desc');
            $query = $query->orderBy('created_at', 'desc');
        }

        $paginate = $query->paginate($rec_per_page);
        $arrSewout = $paginate->toArray();

        $data = array();

        foreach ($arrSewout['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = $val['id'];
            $data[$key][$index++] = $val['name'];

//            $added_applications = array();
//            $application_ids = json_decode($val['i_application_id']);
//            $all_app = $applications['embroidery'] + $applications['vectorArt'];
//            if (isset($application_ids) && !empty($application_ids)) {
//                foreach ($application_ids as $k => $v) {
//                    $added_applications[] = $all_app[$v];
//                }
//            }
//            $data[$key][$index++] = implode(', ', $added_applications);

            $appName = '';
            $appIdsCount = 0;
            if ($val['i_application_id'] != '') {
                $orderOptions = $this->getOrderOption();
                $applications = json_decode($val['i_application_id'], true);
                $appIdsCount = count($applications);
                if ($appIdsCount > 1) {
                    $appName .= ' <a class="read-more-show hide_content" data-total = ' . count($applications) . ' data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal" data-type="applications">Click to View (' . count($applications) . ')</a>';
                } else {
                    foreach ($applications as $Akey => $Aval):
                        $br = ($Akey > 0 || last($applications) != $Akey) ? '</br>' : '';
                        $appName .= '<span class="badge outline-badge-primary mb-1">' . $orderOptions['application'][$Aval] . '</span>' . $br;
                    endforeach;
                }
            }
            $data[$key][$index++] = $appName;

            $status = $val['e_status'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary mb-4 mr-2">
                            <input type="checkbox" name="e_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="e_status" value="' . $val['e_status'] . '" ' . $status . ' ' . ($auth_user->e_user_type == 'Admin' ? '' : 'disabled') . '>
                            <span class="slider"></span>
                        </label>
                    </div>';

            $action = '';
            $action .= '<div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop1" type="button" class="edit btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1">';
            $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" id="edit_application" edit-url="' . ADMIN_URL . 'sewout/edit/' . $hashids->encode($val['id']) . '" title="Edit" edit-for="Sewout"><i class="fa fa-edit"></i> Edit </a>';

            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'sewout/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            $action .= '</div></div></div>';
            $data[$key][$index++] = $action;
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrSewout['total'];
        $return_data['recordsFiltered'] = $arrSewout['total'];
        $return_data['data_array'] = [];
        return $return_data;
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = Sewout::find($id);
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

    public function editStatus(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = Sewout::find($id);

        if ($record) {
            $record->e_status = $data['e_status'];
            if ($record->save()) {
                return "TRUE";
            }
        }
        return 'FALSE';
    }

    public function store(Request $request) {
        $data = $request->all();
        $type = ($request->query('type')) ? $request->query('type') : '';
        $validator = Validator::make($data, [
                    "name" => 'required',
                    "i_application_id" => 'required',
                        ], [
                    "name.required" => 'The Sewout text field is required',
                    "i_application_id.required" => 'Please select Application',]
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->input());
        } else {
            $status = "0";
            if (isset($data['e_status']) && $data['e_status'] != '' && $data['e_status'] == "on") {
                $status = "1";
            }
            $record = new Sewout;
            $record->name = $data['name'];
            $appilcations = array();
            foreach ($data['i_application_id'] as $key => $val) {
                $appilcations[$key] = $val;
            }
            $record->i_application_id = json_encode($appilcations);
            $record->e_status = $status;

            if ($record->save()) {
                $CustomerLevels = CustomerPriceSettings::select('id')->get()->pluck('id')->toArray();
                $id = $record->id;
//                $SewoutPriceSettingsRecords = SewoutPriceSettings::whereIn('i_application_id', $appilcations)->get()->toArray();
                if (isset($appilcations) && !empty($appilcations)) {
                    foreach ($appilcations as $key => $val) {
                        $sewout_new_record = SewoutPriceSettings::where('i_application_id', $val)->first();
                        if ($sewout_new_record) {
                            $SewoutID = $sewout_new_record->id;
                            $sewout_price_array = (!empty($sewout_new_record->sewout_price)) ? (array) json_decode($sewout_new_record->sewout_price) : array();
                            if (isset($sewout_price_array) && !empty($sewout_price_array)) {
                                $existingLevels = $CustomerLevels;
                                foreach ($sewout_price_array as $spk => $spv) {
                                    if (in_array($spk, $CustomerLevels)) {
                                        $existingLevels = array_diff($existingLevels, array($spk));
                                        $sewout_option_array = (array) $spv;
                                        $sewout_option_array[$id] = 0;
                                        $sewout_price_array[$spk] = $sewout_option_array;
                                    }
                                }
                                if (!empty($existingLevels)) {
                                    $sewout_price_array = (array) $sewout_price_array;
                                    $existingLevelsValues = (array) $sewout_price_array[array_key_first($sewout_price_array)];
                                    foreach ($existingLevels as $ek => $ev) {
                                        foreach ($existingLevelsValues as $elk => $elv) {
                                            $sewout_price_array[$ev][$elk] = 0;
                                        }
                                    }
                                }
                            }

                            $sewout_record = SewoutPriceSettings::find($SewoutID);
                            $sewout_record->sewout_price = json_encode($sewout_price_array);
                            $sewout_record->save();
                        }
                    }
                }
                Session::remove('msg');
                Session::flash('success-message', 'Sewout added.');
            }
            return '';
        }
    }

    public function anyEdit(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $current_user = auth()->guard('admin')->user();
        $data = $request->all();
        $record = Sewout::find($id);

        if ($record) {
            if ($data) {
                $validator = Validator::make($data, [
                            "name" => 'required',
                            "i_application_id" => 'required',
                                ], [
                            "name.required" => 'The Sewout name field is required',
                            "i_application_id.required" => 'Please select Application',]
                );

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if (isset($data['e_status']) && $data['e_status'] != '' && $data['e_status'] == "on") {
                        $status = "1";
                    }
                    $record->name = $data['name'];
                    $appilcations = array();
                    foreach ($data['i_application_id'] as $key => $val) {
                        $appilcations[$key] = $val;
                    }
                    $record->i_application_id = json_encode($appilcations);
                    $record->e_status = $status;
                    if ($record->save()) {
                        Session::flash('success-message', 'Sewout updated');
                    }
                    return '';
                }
            } else {
                $applications = $this->getPricingApplication();
                $mixApplication = [];
                foreach ($applications['embroidery'] as $key => $value) {
                    $mixApplication[$key] = ['value' => $key, 'label' => $value . ' (Embroidery)'];
                }

//                foreach ($applications['vectorArt'] as $key => $value) {
//                    $mixApplication[$key] = ['value' => $key, 'label' => $value . ' (Vector Art)'];
//                }
                return View('admin.sewout.edit-ajax', array('record' => $record, 'title' => 'Edit Sewout', 'applications' => $applications, 'mixApplication' => $mixApplication, 'id' => $hashids->encode($record->id)))->render();
            }
        }

        return redirect(ADMIN_URL . 'sewout');
    }

    public function getSewoutApplication(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        if ($request->type == "applications") {
            $message = Sewout::where('id', $id)->select('i_application_id')->first();
            $appName = '';
            if ($message) {
                if ($message->i_application_id != '') {
                    $orderOptions = $this->getPricingApplication();
                    $applications = json_decode($message->i_application_id, true);
//                    $all_app = $orderOptions['embroidery'] + $orderOptions['vectorArt'];
                    $all_app = $orderOptions['embroidery'];
                    foreach ($applications as $Akey => $Aval):
                        $br = ($Akey > 0 || last($applications) != $Akey) ? '</br>' : '';
                        $appName .= ($Akey + 1) . '. ' . $all_app[$Aval] . $br;
                    endforeach;
                }
                return $appName;
            }
        }
        return 'FALSE';
    }

    public function checkSewoutApplication(Request $request) {
        $hashids = new Hashids();
        $application_id = $request->application_id;
        if ($application_id != "") {
            $Sewouts = Sewout::whereJsonContains('i_application_id', $application_id)->get()->toArray();
            $CustomerLevels = array();
            $CustomerPrices = CustomerPriceSettings::select('id', 'name')->get();
            if (isset($CustomerPrices) && !empty($CustomerPrices) && count($CustomerPrices) > 0) {
                foreach ($CustomerPrices as $levels) {
                    $CustomerLevels[$hashids->encode($levels->id)] = $levels->name;
                }
            }
            if ($Sewouts) {

                $html = '';
                if (isset($CustomerLevels) && !empty($CustomerLevels)) {
                    $html = '<div class="row">';
                    $html.= '<div class="table-responsive" bis_skin_checked="1">' .
                            '<table class="table table-hover table-striped mb-4">';
                    $html.='<thead>' .
                            '<tr>' .
                            '<th class="text-center">Sewout Option</th>';
                    foreach ($CustomerLevels as $levelkey => $level) {
                        $html.='<th class="text-center">' . $level . '</th>';
                    }
                    $html.='</tr>' .
                            '</thead>' .
                            '<tbody>';
                    foreach ($Sewouts as $key => $val) {
                        $html.='<tr class="price-row form-group">';
                        $cnt = 1;
                        foreach ($CustomerLevels as $levelkey => $level) {
                            if ($cnt == 1) {
                                $html.= '<td class="text-center">' . $val['name'] . '</td>';
                            }
                            $html.= '<td class="text-center"><input type="text" class="form-control form-control-sm number required" name="sewout_price[' . $hashids->decode($levelkey)[0] . '][' . $val['id'] . ']" placeholder="" id="sewout_price" maxlength="10"/></td>';
                            $cnt++;
                        }
                        $html.='</tr>';
                    }
                    $html.= '</table></div>';
                    $html.= '</div>';
                }
                return $html;
            }
        }
        return 'FALSE';
    }

}
