<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Messages,
    App\Models\Customers;
use App\Models\Promocodes;
use App\Models\CustomerDashboard;
use Illuminate\Support\Facades\Storage;
use Session,
    DB,
    Validator;
use Carbon\Carbon;
use Hashids\Hashids;

class MessagesController extends BaseController {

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
        $hashids = new Hashids();
        $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
        foreach ($customers as $val):
            $val['enc_id'] = $hashids->encode($val['id']);
        endforeach;

        $default_count = Messages::where('e_status', '1')->where('message_type', 'Default')->count();

        $message_count = Messages::where('message_type', 'Message')->count();

        return view('admin.messages.index', ['title' => 'Client Dashboard', 'customers' => $customers, 'default_count' => $default_count, 'message_count' => $message_count]);
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $applications = $this->getPricingApplication();
        $turnaround = $this->getTurnaround();

        $query = new Messages;
        $sortColumn = array('type', '', 'customer_id', 'start_date', 'end_date', 'sequence_no', 'no_of_order', 'message_type', 'e_status');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('start_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value']))) . '%')->orWhere('end_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value']))) . '%')->orWhere('message_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('no_of_order', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['type']) && $data['type'] != '') {
            $query = $query->where('type', $data['type']);
        }

        /* if (isset($data['description']) && $data['description'] != '') {
          $query = $query->where('description', 'LIKE', '%' . $data['description'] . '%');
          } */

        if (isset($data['customer_id']) && $data['customer_id'] != '') {
            $data['customer_id'] = $hashids->decode($data['customer_id'])[0];
            $query = $query->whereRaw('json_contains(customer_id, \'["' . $data['customer_id'] . '"]\')');
        }

        if (isset($data['d_starts_date']) && $data['d_starts_date'] != '') {
            $query = $query->where('start_date', date('Y-m-d', strtotime(trim($data['d_starts_date']))));
        }

        if (isset($data['d_expiry_date']) && $data['d_expiry_date'] != '') {
            $query = $query->where('end_date', date('Y-m-d', strtotime(trim($data['d_expiry_date']))));
        }

        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', trim($data['e_status']));
        }

        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', trim($data['e_status']));
        }

        if (isset($data['sequence_no']) && $data['sequence_no'] != '') {
            $query = $query->where('sequence_no', trim($data['sequence_no']));
        }

        if (isset($data['no_of_orders']) && $data['no_of_orders'] != '') {
            $query = $query->where('no_of_order', trim($data['no_of_orders']));
        }

        if (isset($data['message_type']) && $data['message_type'] != '') {
            $query = $query->where('message_type', trim($data['message_type']));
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
            $query = $query->orderBy('sequence_no', 'asc');
        }

        $paginate = $query->paginate($rec_per_page);
        $arrMessages = $paginate->toArray();
        /* echo "<pre>";
          print_r($arrMessages);
          die(); */
        $data = array();

        foreach ($arrMessages['data'] as $key => $val) {
            $index = 0;
            $type = '';
            if ($val['type'] == 1) {
                $type = 'Message';
            } elseif ($val['type'] == 2) {
                $type = 'Image';
            } elseif ($val['type'] == 3) {
                $type = 'Image + Message';
            }
            $image = '';
            if ($val['image'] != '' && ($val['type'] == 2 || $val['type'] == 3)):
                if (Storage::disk('s3')->exists(MESSAGE_IMAGE_FILES_PATH . '/' . $val['image'])):
                    //$generate_url = S3_URL . MESSAGE_IMAGE_FILES_PATH . $val['image'];
                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($val['image'], 'message');
                    $image = '<img src="' . $generate_url . '" alt="" width="70px">';
                endif;
            endif;
            $data[$key][$index++] = $type;
            //$data[$key][$index++] = ($val['type'] == 1 || $val['type'] == 3) ? $val['description'] : '';
            $data[$key][$index++] = ($val['type'] == 2 || $val['type'] == 3) ? $image : '';
            $Names = '';
            $customerIdsCount = 0;
            if ($val['customer_id'] != '') {
                $customerIds = json_decode($val['customer_id'], true);
                $customerIdsCount = count($customerIds);
                if ($customerIdsCount > 1) {
                    $customers = Customers::whereIn('id', $customerIds)->get();
                    /* foreach ($customers as $Ckey => $Cval):
                      if($customerIdsCount > 1): */
                    $Names .= ' <a class="read-more-show hide_content" data-total = ' . count($customers) . ' data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal"  style="color: #007bff;">Click to View (' . count($customers) . ')</a>';
                    /* endif;
                      endforeach; */
                } else {
                    $customers = Customers::where('id', $customerIds)->get();
                    foreach ($customers as $Ckey => $Cval):
                        $br = ($Ckey > 0 || last($customers) != $Ckey) ? '</br>' : '';
                        $Names .= $Cval->v_cust_id . '-' . $Cval->v_firstname . ' ' . $Cval->v_lastname . $br;
                    endforeach;
                }
            }
            $data[$key][$index++] = $Names;
            $data[$key][$index++] = strtotime($val['start_date']) > 0 ? date('m/d/Y', strtotime($val['start_date'])) : '';
            $data[$key][$index++] = strtotime($val['end_date']) > 0 ? date('m/d/Y', strtotime($val['end_date'])) : '';
            $data[$key][$index++] = $val['sequence_no'] != '' ? $val['sequence_no'] : '';
            $data[$key][$index++] = $val['no_of_order'] != '' ? $val['no_of_order'] : '';
            $data[$key][$index++] = $val['message_type'] != '' ? $val['message_type'] : '';
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_message" value="' . $val['e_status'] . '" ' . $status . '>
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
            $action .= '<a href="javascript:;" id="edit_application" class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" edit-url="' . ADMIN_URL . 'messages/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'messages/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            $action .= '</div></div></div>';
            //if($val['message_type'] == 'Message') {
            // $action .= '<a href="javascript:;" id="edit_application" class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['id']) . '" edit-url="' . ADMIN_URL . 'messages/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';
            //} elseif ($val['message_type'] == 'Default') {
            //$action .= '<a class="edit btn default btn-sm yellow-gold" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'messages/edit-default/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';
            //}

            /* $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'messages/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>'; */
            $data[$key][$index++] = $action;
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrMessages['total'];
        $return_data['recordsFiltered'] = $arrMessages['total'];
        $return_data['data_array'] = [];
        return $return_data;
    }

    public function getMessageCustomers(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $message = Messages::where('id', $id)->select('customer_id')->first();
        $Names = '';
        $customerIdsCount = 0;
        if ($message) {
            if ($message->customer_id != '') {
                $customerIds = json_decode($message->customer_id, true);
                $customerIdsCount = count($customerIds);
                $customers = Customers::whereIn('id', $customerIds)->get();
                foreach ($customers as $Ckey => $Cval):
                    $br = ($Ckey > 0 || last($customers) != $Ckey) ? '</br>' : '';
                    $Names .= ($Ckey + 1) . '. ' . $Cval->v_cust_id . '-' . $Cval->v_firstname . ' ' . $Cval->v_lastname . $br;
                endforeach;
            }
            return $Names;
        }
        return 'FALSE';
    }

    public function anyAdd(Request $request) {
        $hashids = new Hashids();
        $inputs = $request->all();
        if ($inputs) {
            $validatorArray = array(
                "start_date" => 'required',
                "sequence_no" => 'required',
            );
            $attributeNames = array(
                'start_date' => 'Start Date',
                'sequence_no' => 'Sequence No',
            );
            if ($inputs['is_for_all'] == '0') {
                $validatorArray["customers"] = 'required';
                $attributeNames["customers"] = 'Customers';
            } else {
                unset($validatorArray["customers"]);
                unset($attributeNames["customers"]);
            }
            $validator = Validator::make($request->all(), $validatorArray);
            $validator->setAttributeNames($attributeNames);

            if ($validator->fails()) {
                return $validator->errors();
            } else {
                $status = "0";
                if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                    $status = "1";
                }
                $record = new Messages();
                $data = [];
                if (isset($inputs['image_file'])) {
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $file = $inputs['image_file'];
                    $file_name = '';
                    $filePath = MESSAGE_IMAGE_FILES_PATH;
                    //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                    //$files_name = str_replace(MESSAGE_IMAGE_FILES_PATH . '/', '', $fileUrl);
                    $files_name = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $files_name,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    $data['image'] = (isset($files_name) && !empty($files_name)) ? $files_name : null;
                }
                $data['description'] = trim($inputs['description']);
                $data['type'] = trim($inputs['type']);
                //$data['image_place'] = trim($inputs['image_place']);
                $data['start_date'] = date('Y-m-d', strtotime(trim($inputs['start_date'])));
                $data['end_date'] = trim($inputs['end_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['end_date']))) : null;
                $data['image_link'] = $inputs['image_link'] !== '' ? $inputs['image_link'] : null;
                $data['is_permanent'] = trim($inputs['end_date']) == '' ? 1 : 0;
                $data['sequence_no'] = $inputs['sequence_no'] !== '' ? $inputs['sequence_no'] : null;
                $data['e_status'] = $status;
                $data['message_type'] = 'Message';
                $data['created_at'] = Carbon::now();
                $data['updated_at'] = Carbon::now();
                $cIds = [];
                if (isset($inputs['is_for_all'])) {
                    $data['is_for_all'] = $inputs['is_for_all'];
                    if ($inputs['is_for_all'] == '0') {
                        $cIds = [];
                        foreach ($inputs['customers'] as $key => $val):
                            $cIds[$key] = trim(strval($hashids->decode($val)[0]));
                        endforeach;
                        $data['customer_id'] = json_encode($cIds);
                    } else if ($inputs['is_for_all'] == '2') {
                        $customers = Customers::pluck('id')->toArray();
                        $cIds = [];
                        foreach ($customers as $key => $val):
                            $cIds[$key] = (string) $val;
                        endforeach;
                        $data['customer_id'] = json_encode($cIds);
                    }
                }else {
                    $cIds = [];
                    foreach ($inputs['customers'] as $key => $val):
                        $cIds[$key] = trim(strval($hashids->decode($val)[0]));
                    endforeach;
                    $data['customer_id'] = json_encode($cIds);
                }

//                foreach ($inputs['customers'] as $key => $val):
//                    $cIds[$key] = trim(strval($hashids->decode($val)[0]));
//                endforeach;
                $default = Messages::where('message_type', 'Message')->where('sequence_no', $inputs['sequence_no'])->first();
                if (!empty($default)) {
                    DB::update('update messages set sequence_no = sequence_no + 1 where sequence_no >= ' . $default->sequence_no . ' AND message_type = "' . $default->message_type . '"');
                }
                /* $default = Messages::where('e_status', '1')->where('message_type', 'Message')->where('sequence_no', $inputs['sequence_no'])->first();
                  if(!empty($default)) {
                  DB::update('update messages set sequence_no = sequence_no + 1 where sequence_no >= '.$default->sequence_no.' AND message_type = "'.$default->message_type.'"');
                  } */
                $record->insert($data);
                Session::flash('success-message', 'Message added.');
                return '';
            }
        }

        $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
        foreach ($customers as $val):
            $val['enc_id'] = $hashids->encode($val['id']);
        endforeach;
        return View('admin.messages.add', ['title' => 'Add a new message', 'customers' => $customers]);
    }

    public function anyDefaultAdd(Request $request) {
        $hashids = new Hashids();
        $inputs = $request->all();
        if ($inputs) {
            $validator = Validator::make($request->all(), array(
                        // "show_type" => 'required',
                        "order_num" => 'required',
            ));
            $attributeNames = array(
                // 'show_type' => 'Show type',
                'order_num' => 'No of orders',
            );
            $validator->setAttributeNames($attributeNames);

            if ($validator->fails()) {
                return $validator->errors();
            } else {
                $status = "0";
                if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                    $status = "1";
                }
                $record = new Messages();
                $data = [];
                if (isset($inputs['image_default_file'])) {
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $file = $inputs['image_default_file'];
                    $file_name = '';
                    $filePath = MESSAGE_IMAGE_FILES_PATH;
                    //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                    //$files_name = str_replace(MESSAGE_IMAGE_FILES_PATH . '/', '', $fileUrl);
                    $files_name = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $files_name,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    $data['image'] = (isset($files_name) && !empty($files_name)) ? $files_name : null;
                }
                $data['description'] = trim($inputs['description']);
                $data['type'] = trim($inputs['type']);
                $data['image_link'] = $inputs['image_link'] !== '' ? $inputs['image_link'] : null;
                // $data['show_type'] = $inputs['show_type'] !== '' ? $inputs['show_type'] : null;
                $data['no_of_order'] = $inputs['order_num'] !== '' ? $inputs['order_num'] : null;
                $data['start_date'] = date('Y-m-d', strtotime(trim($inputs['start_date'])));
                $data['end_date'] = trim($inputs['end_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['end_date']))) : null;
                $data['sequence_no'] = $inputs['sequence_no'] !== '' ? $inputs['sequence_no'] : null;
                $data['e_status'] = $status;
                $data['message_type'] = 'Default';
                $data['created_at'] = Carbon::now();
                $data['updated_at'] = Carbon::now();

                $default = Messages::where('e_status', '1')->where('message_type', 'Default')->where('sequence_no', $inputs['sequence_no'])->first();
                if (!empty($default)) {
                    $default->sequence_no = $default->sequence_no + 1;
                    $default->save();
                }
                $record->insert($data);
                Session::flash('success-message', 'Message added.');
                $default_count = Messages::where('e_status', '1')->where('message_type', 'Default')->count();
                $d1['message'] = "TRUE";
                $d1['default_count'] = $default_count;
                return $d1;
            }
        }
        return View('admin.messages.default-add', ['title' => 'Add default message']);
    }

    public function anyEdit($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $message_count = Messages::where('message_type', 'Message')->count();
        $message_record = Messages::find($id);
        $record = Messages::find($id);
        $cutomer_ids = [];
        if (empty($record)) {
            return redirect(ADMIN_URL . 'messages');
        } else {
            if ($record->customer_id != '') {
                $customers = json_decode($record->customer_id);
                foreach ($customers as $val) {
                    $cutomer_ids[] = $hashids->encode(intval($val));
                }
            }
        }

        $inputs = $request->all();

        if ($inputs) {
            $validatorArray = array(
                "start_date" => 'required',
                "sequence_no" => 'required',
            );
            $attributeNames = array(
                'start_date' => 'Start Date',
                'sequence_no' => 'Sequence No',
            );
            if ($inputs['is_for_all'] == '0') {
                $validatorArray["customers"] = 'required';
                $attributeNames["customers"] = 'Customers';
            } else {
                unset($validatorArray["customers"]);
                unset($attributeNames["customers"]);
            }
            $validator = Validator::make($request->all(), $validatorArray);
            $validator->setAttributeNames($attributeNames);

            if ($validator->fails()) {
                return $validator->errors();
            } else {
                $data = [];
                $status = "0";
                if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                    $status = "1";
                }
                if (isset($inputs['image_file'])) {
                    /* $file = $inputs['image_file'];
                      $file_name = '';
                      $filePath = MESSAGE_IMAGE_FILES_PATH;
                      $fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                      $files_name = str_replace(MESSAGE_IMAGE_FILES_PATH . '/', '', $fileUrl); */
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $file = $inputs['image_file'];
                    $file_name = '';
                    $filePath = MESSAGE_IMAGE_FILES_PATH;
                    //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                    //$files_name = str_replace(MESSAGE_IMAGE_FILES_PATH . '/', '', $fileUrl);
                    $files_name = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $files_name,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    $record->image = (isset($files_name) && !empty($files_name)) ? $files_name : null;
                }
                $record->description = trim($inputs['description']);
                $record->type = trim($inputs['type']);
                $record->sequence_no = $inputs['sequence_no'] !== '' ? $inputs['sequence_no'] : null;
                //$record->image_place = trim($inputs['image_place']);
                $record->start_date = date('Y-m-d', strtotime(trim($inputs['start_date'])));
                $record->end_date = trim($inputs['end_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['end_date']))) : null;
                $record->image_link = $inputs['image_link'] !== '' ? $inputs['image_link'] : null;
                $record->is_permanent = trim($inputs['end_date']) == '' ? 1 : 0;
                $record->e_status = $status;
                $record->created_at = Carbon::now();
//                $cIds = [];
//                foreach ($inputs['customers'] as $key => $val):
//                    $cIds[$key] = trim(strval($hashids->decode($val)[0]));
//                endforeach;
//                $record->customer_id = json_encode($cIds);

                $cIds = [];
                if (isset($inputs['is_for_all'])) {
                    $data['is_for_all'] = $inputs['is_for_all'];
                    if ($inputs['is_for_all'] == '0') {
                        $cIds = [];
                        foreach ($inputs['customers'] as $key => $val):
                            $cIds[$key] = trim(strval($hashids->decode($val)[0]));
                        endforeach;
                        $record->customer_id = json_encode($cIds);
                    } else if ($inputs['is_for_all'] == '2') {
                        $customers = Customers::pluck('id')->toArray();
                        $cIds = [];
                        foreach ($customers as $key => $val):
                            $cIds[$key] = (string) $val;
                        endforeach;
                        $record->customer_id = json_encode($cIds);
                    }
                }else {
                    $cIds = [];
                    foreach ($inputs['customers'] as $key => $val):
                        $cIds[$key] = trim(strval($hashids->decode($val)[0]));
                    endforeach;
                    $record->customer_id = json_encode($cIds);
                }


                if ($message_record->sequence_no > $inputs['sequence_no']) {
                    $default = Messages::where('message_type', 'Message')->where('sequence_no', $inputs['sequence_no'])->where('id', '!=', $id)->first();
                    if (!empty($default)) {
                        DB::update('update messages set sequence_no = sequence_no + 1 where sequence_no >= ' . $default->sequence_no . ' AND sequence_no <= ' . $message_record->sequence_no . ' AND message_type = "Message"');
                    }
                } else {
                    $default = Messages::where('message_type', 'Message')->where('sequence_no', $inputs['sequence_no'])->where('id', '!=', $id)->first();
                    if (!empty($default)) {
                        DB::update('update messages set sequence_no = sequence_no + 1 where sequence_no >= ' . $default->sequence_no . ' AND message_type = "Message"');
                    }
                }

                if ($record->save()) {
                    Session::flash('success-message', 'Message updated.');
                    return '';
                }
            }
        }
        $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
        foreach ($customers as $val):
            $val['enc_id'] = $hashids->encode($val['id']);
        endforeach;
        return View('admin.messages.edit-ajax', array('title' => 'Edit Message', 'record' => $record, 'id' => $hashids->encode($record->id), 'customer_ids' => json_encode($cutomer_ids), 'customers' => $customers, 'message_count' => $message_count));
    }

    public function anyDefaultedit($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $default_message = Messages::find($id);
        $record = Messages::find($id);
        if (empty($record)) {
            return redirect(ADMIN_URL . 'messages');
        }

        $inputs = $request->all();

        if ($inputs) {
            $validator = Validator::make($request->all(), array(
                        // "show_type" => 'required',
                        "order_num" => 'required',
            ));
            $attributeNames = array(
                // 'show_type' => 'Show type',
                'order_num' => 'No of orders',
            );

            $validator->setAttributeNames($attributeNames);

            if ($validator->fails()) {
                return $validator->errors();
            } else {
                $data = [];
                $status = "0";
                if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                    $status = "1";
                }
                if (isset($inputs['image_default_file'])) {
                    /* $file = $inputs['image_file'];
                      $file_name = '';
                      $filePath = MESSAGE_IMAGE_FILES_PATH;
                      $fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                      $files_name = str_replace(MESSAGE_IMAGE_FILES_PATH . '/', '', $fileUrl); */
                    $s3 = $this->getS3Client();
                    $bucket = $this->getS3Bucket();
                    $file = $inputs['image_default_file'];
                    $file_name = '';
                    $filePath = MESSAGE_IMAGE_FILES_PATH;
                    //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                    //$files_name = str_replace(MESSAGE_IMAGE_FILES_PATH . '/', '', $fileUrl);
                    $files_name = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . "/" . $files_name,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    $record->image = (isset($files_name) && !empty($files_name)) ? $files_name : null;
                }
                $record->description = trim($inputs['description']);
                $record->type = trim($inputs['type']);
                $record->sequence_no = $inputs['sequence_no'] !== '' ? $inputs['sequence_no'] : null;
                $record->image_link = $inputs['image_link'] !== '' ? $inputs['image_link'] : null;
                // $record->show_type = $inputs['show_type'] !== '' ? $inputs['show_type'] : null;
                $record->no_of_order = $inputs['order_num'] !== '' ? $inputs['order_num'] : null;
                $record->start_date = date('Y-m-d', strtotime(trim($inputs['start_date'])));
                $record->end_date = trim($inputs['end_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['end_date']))) : null;
                $record->e_status = $status;
                $record->created_at = Carbon::now();
                $default = Messages::where('e_status', '1')->where('message_type', 'Default')->where('sequence_no', $inputs['sequence_no'])->first();
                if (!empty($default)) {
                    $default->sequence_no = $default->sequence_no + 1;
                    $default->save();
                }

                if ($default_message->sequence_no > $inputs['sequence_no']) {
                    $default = Messages::where('message_type', 'Default')->where('sequence_no', $inputs['sequence_no'])->where('id', '!=', $id)->first();
                    if (!empty($default)) {
                        $default->sequence_no = $default->sequence_no + 1;
                        $default->save();
                    }
                } elseif ($default_message->sequence_no < $inputs['sequence_no']) {
                    $default = Messages::where('message_type', 'Default')->where('sequence_no', $inputs['sequence_no'])->where('id', '!=', $id)->first();
                    if (!empty($default)) {
                        $default->sequence_no = $default->sequence_no - 1;
                        $default->save();
                    }
                }
                /* $default = Messages::where('message_type', 'Default')->where('sequence_no', $inputs['sequence_no'])->where('id' ,'!=', $id)->first();
                  if(!empty($default)) {
                  DB::update('update messages set sequence_no = sequence_no + 1 where sequence_no >= '.$default->sequence_no.' AND message_type = "Message"');
                  } */

                if ($record->save()) {
                    Session::flash('success-message', 'Message updated.');
                    $default_count = Messages::where('e_status', '1')->where('message_type', 'Default')->count();
                    $d1['message'] = "TRUE";
                    $d1['default_count'] = $default_count;
                    return $d1;
                    //return '';
                }
            }
        }
        return View('admin.messages.default-edit', array('title' => 'Edit Message', 'record' => $record, 'id' => $hashids->encode($record->id)));
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $message = Messages::where('id', $id)->first();
        $record = Messages::find($id);
        if (!empty($record)) {
            if ($record->delete()) {
                /* Messages::where('sequence_no', '>' , $message->sequence_no)->where('message_type', 'Messages')->update(['sequence_no' => DB::Raw('sequence_no - 1')]); */
                DB::update('update messages set sequence_no = sequence_no - 1 where sequence_no > ' . $message->sequence_no . ' AND message_type = "' . $message->message_type . '"');
                if ($message->message_type == "Message") {
                    $data = [];
                    $data['message'] = "MESSAGE_TRUE";
                    $data['type'] = $message->message_type;
                    return $data;
                } else {
                    $default_count = Messages::where('e_status', '1')->where('message_type', 'Default')->count();
                    $d1['message'] = "TRUE";
                    $d1['default_count'] = $default_count;
                    return $d1;
                }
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
        $record = Messages::find($id);
        $default_count = Messages::where('e_status', '1')->where('message_type', 'Default')->count();
        if (isset($record->message_type) && $record->message_type == 'Default' && $default_count >= 2 && $data['e_status'] == '1') {
            return 'DEFAULT_FALSE';
        } else {
            $record = Messages::find($id);

            if ($record) {
                $record->e_status = $data['e_status'];
                if ($record->save()) {
                    $default_count = Messages::where('e_status', '1')->where('message_type', 'Default')->count();
                    $d1['message'] = "TRUE";
                    $d1['default_count'] = $default_count;
                    return $d1;
                }
            }
            return 'FALSE';
        }
    }

}
