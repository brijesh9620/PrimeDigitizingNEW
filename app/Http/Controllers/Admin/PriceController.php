<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\PriceSettings;
use App\Models\CustomerPriceSettings;
use App\Models\OrderApplications;
use Illuminate\Support\Facades\Storage;
use Session,
    DB;
use Hashids\Hashids;

class PriceController extends BaseController {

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
        $applications = $this->getPricingApplication();

        $mixApplication = [];
        foreach ($applications['embroidery'] as $key => $value) {
            $mixApplication[] = ['value' => $key . '_embroidery', 'label' => $value . ' (Embroidery)'];
        }

        foreach ($applications['vectorArt'] as $key => $value) {
            $mixApplication[] = ['value' => $key . '_vectorArt', 'label' => $value . ' (Vector Art)'];
        }
        $turnaround = $this->getTurnaround();

        $alreadyAddedApplications = PriceSettings::select('e_design_type', 'i_application_id')->where('e_price_type', 'Embroidery Pricing')->get();

        $alreadyAddedApplications = $alreadyAddedApplications->mapToGroups(function ($item, $key) {
            return [$item['i_application_id'] => $item['e_design_type']];
        });

        $vectorAlreadyAddedApplications = PriceSettings::select('i_application_id')->where('e_price_type', 'Vector Art Pricing')->pluck('i_application_id', 'i_application_id');

        $application_count = PriceSettings::whereNull('deleted_at')->count();
        return view('admin.price.index', ['title' => 'Price Setting', 'mixApplication' => $mixApplication, 'turnaround' => $turnaround, 'alreadyAddedApplications' => $alreadyAddedApplications, 'vectorAlreadyAddedApplications' => $vectorAlreadyAddedApplications, 'applications' => $applications, 'application_count' => $application_count]);
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $getApplicationRecord = OrderApplications::where(['is_deleted' => 0, 'type' => 'Embroidery'])->select('id', 'name')->get();
        $res = [];
        if (isset($getApplicationRecord) && !empty($getApplicationRecord)) :
            foreach ($getApplicationRecord as $val):
                $getApplication[$val['id']] = $val['name'];
            endforeach;
        endif;

        $getVectorApplicationRecord = OrderApplications::where(['is_deleted' => 0, 'type' => 'VectorArt'])->select('id', 'name')->get();
        $res = [];
        if (isset($getVectorApplicationRecord) && !empty($getVectorApplicationRecord)) :
            foreach ($getVectorApplicationRecord as $val):
                $getVectorApplication[$val['id']] = $val['name'];
            endforeach;
        endif;
        $applications = [
            'embroidery' => $getApplication,
            'vectorArt' => $getVectorApplication
        ];

        $turnaround = $this->getTurnaround();

        $query = new PriceSettings;
        $sortColumn = array('', 'i_application_id', 'e_design_type', 'sequence_no', '', '', 'e_status');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('e_design_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('e_price_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('sequence_no', 'LIKE', '%' . $data['search']['value'] . '%');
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

        if (isset($data['e_design_type']) && $data['e_design_type'] != '') {
            $query = $query->where('e_design_type', trim($data['e_design_type']));
        }

        if (isset($data['sequence_no']) && $data['sequence_no'] != '') {
            $query = $query->where('sequence_no', trim($data['sequence_no']));
        }

        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', trim($data['e_status']));
        }

        if (isset($data['e_price_type']) && $data['e_price_type'] != '') {
            $query = $query->where('e_price_type', trim($data['e_price_type']));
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
        $arrUsers = $paginate->toArray();

        $data = array();

        $boXColorClass = ['1' => 'text-danger', '2' => 'text-success', '3' => 'text-warning-light'];
        if (!isset($request->start)) {
            $index_id = 0;
        } else {
            $index_id = $request->start;
        }

        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = ++$index_id;
            $data[$key][$index++] = $val['e_price_type'] == 'Vector Art Pricing' ? $applications['vectorArt'][$val['i_application_id']] : $applications['embroidery'][$val['i_application_id']];
            $data[$key][$index++] = $val['e_design_type'];
            $data[$key][$index++] = $val['sequence_no'];

            $CustomerLevels = CustomerPriceSettings::select('id', 'name')->get()->pluck('id', 'name');

            $price = @json_decode($val['v_price'], true);
//            $sewout = @json_decode($val['sewout_price'], true);
            $pricehtml = '<div class="table-responsive">' .
                    '<table class="table table-hover table-striped mb-4">';
            $pricehtml .= '<thead><tr>';
            $pricehtml .= '<th class="text-center"></th>';
            foreach ($CustomerLevels as $ck => $cv) {
                foreach ($turnaround as $k => $v) {
                    if ($k == 1) {
                        $pricehtml .= '<th class="text-center">' . $ck . '</th>';
                    }
                }
            }
            $pricehtml .= '</tr></thead>' .
                    '<tbody>';

//            foreach ($CustomerLevels as $ck => $cv) {
//                $keyT = $cv;
//                $pricehtml .= '<tr>';
//                foreach ($turnaround as $k => $v) {
//                    if ($k == array_key_first($turnaround)) {
//                        $turn = explode(' ', $turnaround[$keyT]);
//                        $T = ($v != 'Rush') ? $turn[0] . ' ' . $turn[1] : $turn[0];
//                        $pricehtml .= '<td class="text-center"><span class="' . $boXColorClass[$keyT] . '">' . $T . '</span></td>';
//                        $keyT++;
//                    }
//                    $pricehtml .= '<td class="text-center"><strong>$' . number_format((float) $price[$cv][$k]) . '</strong></td>';
//                }
//                $pricehtml .= '</tr>';
//            }
            foreach ($turnaround as $k => $v) {
                $pricehtml .= '<tr>';
                foreach ($CustomerLevels as $ck => $cv) {
                    $keyT = $k;
                    if ($cv == array_key_first($turnaround)) {
                        $turn = explode(' ', $turnaround[$keyT]);
                        $T = ($v == 'Rush 6 to 8 hours') ? $turn[0] : $turn[0] . ' ' . $turn[1];
                        $pricehtml .= '<td class="text-center"><span class="' . $boXColorClass[$keyT] . '">' . $T . '</span></td>';
                        $keyT++;
                    }
                    $existing_price = isset($price[$cv][$k]) ? number_format((float) $price[$cv][$k]) : '0';
//                    $pricehtml .= '<td class="text-center"><strong>$' . number_format((float) $price[$cv][$k]) . '</strong></td>';
                    $pricehtml .= '<td class="text-center"><span class="td_price" id="td_price_' . $val['id'] . '_' . $cv . '_' . $k . '" data-price="' . $existing_price . '" data-level="' . $cv . '" data-turnaround="' . $k . '" data-row="' . $key . '" data-id="' . $hashids->encode($val['id']) . '"><strong>$' . $existing_price . '</strong></span><span class="td_price_input"></span></td>';
                }
                $pricehtml .= '</tr>';
            }
//            
//            $pricehtml .= '<tr>';
//            foreach ($CustomerLevels as $ck => $cv) {
//                if ($val['e_price_type'] == 'Embroidery Pricing') {
//                    if ($cv == 1) {
//                        $pricehtml .= '<td class="text-center"><span class="text-primary">Sewout </span></td>';
//                    }
//                    $sewout_price = number_format((float) $sewout[$cv]);
////                    $pricehtml .= '<td class="text-center"><strong>$' . number_format((float) $sewout[$cv]) . '<strong></td>';
//                    $pricehtml .= '<td class="text-center"><span class="td_sewout_price" id="td_sewout_price_' . $val['id'] . '_' . $cv . '" data-price="' . $sewout_price . '" data-level="' . $cv . '" data-sewoutp="' . $key . '" data-id="' . $hashids->encode($val['id']) . '"><strong>$' . $sewout_price . '</strong></span><span class="td_sewout_price_input"></span></td>';
//                }
//            }
//            $pricehtml .= '</tr>';
            $pricehtml .= '</tbody>' .
                    '</table>' .
                    '</div>';
            $data[$key][$index++] = $pricehtml;
//            $data[$key][$index++] = '$'.$val['sewout_price'];
            $data[$key][$index++] = ($val['v_image'] !== null && Storage::disk('s3')->exists(PRICE_IMG_PATH . '/' . $val['v_image'])) ? '<img src="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_image'], 'price') . '" width="100">' : '';

//            $data[$key][$index++] = $val['e_price_type'];
            $status = $val['e_status'] == '1' ? 'checked' : '';
            //$data[$key][$index++] = '<input type="checkbox" name="price_change_status" data-id ="'.$hashids->encode($val['id']).'"  class="form-control input-icon customer_sew_out" id="price_setting_status" data-on="Yes" data-off="No" data-toggle="toggle" value="'.$val['e_status'].'" '.$status.'/></div>';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="price_change_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="price_setting_status" value="' . $val['e_status'] . '" ' . $status . ' ' . (auth()->guard('admin')->user()->e_user_type == 'Admin' ? '' : 'disabled') . '>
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
//                $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" id="edit_application" edit-url="' . ADMIN_URL . 'price/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';
                $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" id="edit_application" href="' . ADMIN_URL . 'price/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

                $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'price/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                $action .= '</div></div></div>';
                /* $action .= '<a class="edit btn default btn-sm yellow-gold btn-outline-primary mr-2 mb-1" rel="' . $hashids->encode($val['id']) . '" href="javascript:;" id="edit_application" edit-url="' . ADMIN_URL . 'price/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

                  $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'price/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline red btn-outline-primary mr-2 mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>'; */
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
        $hashids = new Hashids();
        $inputs = $request->all();

        if ($inputs) {
            $e_design_type = trim($inputs['e_price_type']) == 'Embroidery Pricing' ? trim($inputs['e_design_type']) : null;
            $priceSettings = PriceSettings::where(['i_application_id' => $inputs['i_application_id'], 'e_price_type' => $inputs['e_price_type'], 'e_design_type' => $e_design_type])->first();
            if ($priceSettings) {
                Session::flash('success-message', 'Price already added');
                return 'PRICE_ALEREADY';
            } else {
                $record = new PriceSettings;
                $status = "0";
                if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                    $status = "1";
                }

                $record->i_application_id = trim($inputs['i_application_id']);
                $record->e_design_type = trim($inputs['e_price_type']) == 'Embroidery Pricing' ? trim($inputs['e_design_type']) : null;
                $record->e_price_type = trim($inputs['e_price_type']);
                $record->sewout_price = json_encode($inputs['sewout_price']);
                $record->e_status = $status;
                $record->sequence_no = $inputs['sequence_no'];
                $price_sequence = PriceSettings::where('sequence_no', $inputs['sequence_no'])->first();
                $record->i_created_by = auth()->guard('admin')->user()->id;
                $record->v_price = json_encode($inputs['d_price']);

                if ($request->has('v_image')) {
                    $file = $request->file('v_image');
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    // $filename = str_random(5) . '_' . $request->file('v_image')->getClientOriginalName();
                    // $store = Storage::disk('s3')->put(PRICE_IMG_PATH, $file, S3_VISIBILITY);
                    $fileName = str_random(5) . '_' . $request->file('v_image')->getClientOriginalName();
                    $filePath = PRICE_IMG_PATH;
                    $files_name = PRICE_IMG_PATH . '/' . $fileName;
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
                if ($price_sequence) {
                    DB::update('update price_settings set sequence_no = sequence_no + 1 where sequence_no >= ' . $price_sequence['sequence_no']);
                }
                if ($record->save()) {
                    Session::flash('success-message', 'Price has been added.');
                    return '';
                }
            }
        }

        $alreadyAddedApplications = PriceSettings::select('e_design_type', 'i_application_id')->where('e_price_type', 'Embroidery Pricing')->get();

        $alreadyAddedApplications = $alreadyAddedApplications->mapToGroups(function ($item, $key) {
            return [$item['i_application_id'] => $item['e_design_type']];
        });

        $vectorAlreadyAddedApplications = PriceSettings::select('i_application_id')->where('e_price_type', 'Vector Art Pricing')->pluck('i_application_id', 'i_application_id');

        $applications = $this->getPricingApplication();
        $turnaround = $this->getTurnaround();

        $application_count = PriceSettings::whereNull('deleted_at')->count();

        $CustomerLevels = array();
        $CustomerPrices = CustomerPriceSettings::select('id', 'name')->get();
        if (isset($CustomerPrices) && !empty($CustomerPrices) && count($CustomerPrices) > 0) {
            foreach ($CustomerPrices as $levels) {
                $CustomerLevels[$hashids->encode($levels->id)] = $levels->name;
            }
        }
        $record = array();

        return View('admin.price.add', ['title' => 'Add a new Price', 'applications' => $applications, 'alreadyAddedApplications' => $alreadyAddedApplications, 'turnaround' => $turnaround, 'vectorAlreadyAddedApplications' => $vectorAlreadyAddedApplications, 'application_count' => $application_count, 'customer_levels' => $CustomerLevels, 'record' => $record]);
    }

    public function anyEdit($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = PriceSettings::find($id);
        $price_record = PriceSettings::find($id);

        if (empty($record)) {
            return redirect(ADMIN_URL . 'price');
        }

        $inputs = $request->all();

        if ($inputs) {
            $status = "0";
            if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                $status = "1";
            }

//            $record->i_application_id = trim($inputs['i_application_id']);
//            $record->e_design_type = trim($inputs['e_price_type']) == 'Embroidery Pricing' ? trim($inputs['e_design_type']) : null;
//            $record->e_price_type = trim($inputs['e_price_type']);

            $record->e_status = $status;
            $record->i_created_by = auth()->guard('admin')->user()->id;
            $record->v_price = json_encode($inputs['d_price']);
            $record->sewout_price = json_encode($inputs['sewout_price']);
            if ($price_record->sequence_no > $inputs['sequence_no']) {
                $orderData = PriceSettings::where('sequence_no', '>=', $inputs['sequence_no'])->where('sequence_no', '<', $price_record->sequence_no)->pluck('id');
                $orderData = $orderData->toArray();

                if ($orderData) {
                    PriceSettings::whereIn('id', $orderData)->increment('sequence_no');
                }
            } else if ($price_record->sequence_no < $inputs['sequence_no']) {
                $orderData = PriceSettings::where('sequence_no', '<=', $inputs['sequence_no'])->where('sequence_no', '>', $price_record->sequence_no)->pluck('id');
                $orderData = $orderData->toArray();

                if ($orderData) {
                    PriceSettings::whereIn('id', $orderData)->decrement('sequence_no');
                }
                $countData = PriceSettings::count();

                if ($inputs['sequence_no'] > $countData) {
                    $inputs['sequence_no'] = $countData;
                }
            }
            $record->sequence_no = $inputs['sequence_no'];
            if ($request->has('v_image')) {
                $file = $request->file('v_image');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                // $filename = str_random(5) . '_' . $request->file('v_image')->getClientOriginalName();
                // $store = Storage::disk('s3')->put(PRICE_IMG_PATH, $file, S3_VISIBILITY);
                $fileName = str_random(5) . '_' . $request->file('v_image')->getClientOriginalName();
                $filePath = PRICE_IMG_PATH;
                $files_name = PRICE_IMG_PATH . '/' . $fileName;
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
                Session::flash('success-message', 'Price has been updated.');
                $return_data['success'] = "url";
                $return_data['redirect_url'] = ADMIN_URL . "price";
                return $return_data;
            }
        }

        $alreadyAddedApplications = PriceSettings::select('e_design_type', 'i_application_id')->where('e_price_type', 'Embroidery Pricing')->get();

        $alreadyAddedApplications = $alreadyAddedApplications->mapToGroups(function ($item, $key) {
            return [$item['i_application_id'] => $item['e_design_type']];
        });

        $vectorAlreadyAddedApplications = PriceSettings::select('i_application_id')->where('e_price_type', 'Vector Art Pricing')->pluck('i_application_id', 'i_application_id');

        $applications = $this->getPricingApplication();
        $turnaround = $this->getTurnaround();

        $application_count = PriceSettings::whereNull('deleted_at')->count();

        $CustomerLevels = array();
        $CustomerPrices = CustomerPriceSettings::select('id', 'name')->get();
        if (isset($CustomerPrices) && !empty($CustomerPrices) && count($CustomerPrices) > 0) {
            foreach ($CustomerPrices as $levels) {
                $CustomerLevels[$hashids->encode($levels->id)] = $levels->name;
            }
        }

        return View('admin.price.add', array('title' => 'Edit Price', 'record' => $record, 'applications' => $applications, 'turnaround' => $turnaround, 'id' => $hashids->encode($record->id), 'application_count' => $application_count, 'customer_levels' => $CustomerLevels, 'alreadyAddedApplications' => $alreadyAddedApplications, 'vectorAlreadyAddedApplications' => $vectorAlreadyAddedApplications));
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = PriceSettings::find($id);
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
        $record = PriceSettings::find($id);

        if ($record) {
            $record->e_status = $data['e_status'];
            if ($record->save()) {
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function editPrice(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = PriceSettings::find($id);

        if ($record) {
            $price = (array) json_decode($record->v_price);
            if (isset($price) && !empty($price)) {
                $price[$data['level']] = (array) $price[$data['level']];
                $price[$data['level']][$data['turnaround']] = $data['price'];
                $record->v_price = json_encode($price);
                if ($record->save()) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else {
                return 'FALSE';
            }
        }
        return 'FALSE';
    }

    public function editSewoutPrice(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = PriceSettings::find($id);

        if ($record) {
            $sewout_price = (array) json_decode($record->sewout_price);
            if (isset($sewout_price) && !empty($sewout_price)) {
                $sewout_price[$data['level']] = $data['price'];
                $record->sewout_price = json_encode($sewout_price);
                if ($record->save()) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else {
                return 'FALSE';
            }
        }
        return 'FALSE';
    }

    public function SetPriceDynamically() {
        $hashids = new Hashids();
        $record = PriceSettings::get();
        $CustomerLevels = array();
        $CustomerPrices = CustomerPriceSettings::select('id', 'name')->get();
        if (isset($CustomerPrices) && !empty($CustomerPrices) && count($CustomerPrices) > 0) {
            foreach ($CustomerPrices as $levels) {
                $CustomerLevels[$levels->id] = $levels->name;
            }
        }
        $finalArray = array();
        if (!empty($CustomerLevels)) {
            if ($record) {
                $price = array();
                $sewout = array();
                foreach ($record as $rkey => $rval) {
                    if (isset($rval->v_price)) {
                        $price[$rval->id] = @json_decode($rval->v_price, true);
                        $sewout[$rval->id] = $rval->sewout_price;
                    }
                }
            }
            if (!empty($price)) {
                foreach ($price as $pkey => $pval) {
                    foreach ($CustomerLevels as $levelkey => $level) {
                        $finalArray[$pkey][$levelkey] = $pval;
                    }
                }
            }
            if (!empty($finalArray)) {
                foreach ($finalArray as $fkey => $fval) {
                    $record = PriceSettings::find($fkey);
                    if ($record) {
                        $record->v_price = json_encode($fval);
//                        $record->save();
                    }
                }
            }
            $finalSewoutArray = array();
            if (!empty($sewout)) {
                foreach ($sewout as $skey => $sval) {
                    foreach ($CustomerLevels as $levelkey => $level) {
                        $finalSewoutArray[$skey][$levelkey] = $sval;
                    }
                }
            }
            if (!empty($finalSewoutArray)) {
                foreach ($finalSewoutArray as $fskey => $fsval) {
                    $record = PriceSettings::find($fskey);
                    if ($record) {
                        $record->sewout_price = json_encode($fsval);
//                        $record->save();
                    }
                }
            }
        }
    }

}
