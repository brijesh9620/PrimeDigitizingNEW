<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Customers;
use App\Models\CustomerDashboard;
use App\Models\Feedback;
use App\Models\FeedbackSubmit;
use App\Models\News;
use Illuminate\Support\Facades\Storage;
use Session,
    DB,
    Validator;
use Carbon\Carbon;
use Hashids\Hashids;

class FeedbackController extends BaseController {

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

        $default_count = Feedback::where('e_status', '1')->where('is_archived', '0')->count();
        $Feedback = Feedback::where('e_status', 1)->where('is_archived', '0')->whereDate('end_date', '<', date('Y-m-d'))->update(['e_status' => '0']);

        $message_count = Feedback::count();

        return view('admin.feedback.index', ['title' => 'Feedback', 'customers' => $customers, 'default_count' => $default_count, 'message_count' => $message_count]);
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $applications = $this->getPricingApplication();
        $turnaround = $this->getTurnaround();

        $query = new Feedback;
        $sortColumn = array('id', 'feedback_type', 'question', 'mcq_values', 'customer_id', 'start_date', 'end_date', 'e_status');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('start_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value']))) . '%')->orWhere('end_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value']))) . '%')->orWhere('message_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('no_of_order', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['type']) && $data['type'] != '') {
            $query = $query->where('feedback_type', $data['type']);
        }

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

        if (isset($data['question']) && $data['question'] != '') {
            $query = $query->where('question', trim($data['question']));
        }

        if (isset($data['sequence_no']) && $data['sequence_no'] != '') {
            $query = $query->where('sequence_no', trim($data['sequence_no']));
        }

        if (isset($data['mcq_values']) && $data['mcq_values'] != '') {
            $query = $query->whereRaw('json_contains(mcq_values, \'["' . $data['mcq_values'] . '"]\')');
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
        $query = $query->where('is_archived', '0');
        $query = $query->where('is_deleted', '0');

        if ($sort_order != '' && $order_field != '') {
            $query = $query->orderBy($order_field, $sort_order);
        } else {
            $query = $query->orderBy('e_status', 'desc');
            $query = $query->orderBy('created_at', 'desc');
        }

        $paginate = $query->paginate($rec_per_page);
        $arrMessages = $paginate->toArray();

        $data = array();
        if (!isset($request->start)) {
            $index_id = 0;
        } else {
            $index_id = $request->start;
        }

        foreach ($arrMessages['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = ++$index_id;
            if ($val['feedback_type'] == 'star-rating') {
                $type = 'Ratings';
            } else if ($val['feedback_type'] == 'muticheck') {
                $type = 'Multi choice';
            } else if ($val['feedback_type'] == 'mcq') {
                $type = 'Single choice';
            } else {
                $type = $val['feedback_type'];
            }
            $data[$key][$index++] = $type;
            $data[$key][$index++] = $val['question'];
            $Names = '';
            $mcqValuesNames = '';
            if ($val['mcq_values'] != '' && $val['mcq_values'] != '0') {
                $mcqValues = json_decode($val['mcq_values']);
                $mcqValuesCount = count($mcqValues);
                foreach ($mcqValues as $Ckey => $Cval):
                    $mcqValuesNames .= ++$Ckey . '. ' . $Cval . '<br>';
                endforeach;
            }
            $data[$key][$index++] = $mcqValuesNames;
            $customerIdsCount = 0;
            if ($val['customer_id'] != '') {
                $customerIds = json_decode($val['customer_id'], true);
                $customerIdsCount = count($customerIds);
                if ($customerIdsCount > 1) {
                    $customers = Customers::whereIn('id', $customerIds)->get();
                    $Names .= ' <a class="read-more-show hide_content" data-total = ' . count($customers) . ' data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal"  style="color: #007bff;">Click to View (' . count($customers) . ')</a>';
                } else {
                    $customers = Customers::where('id', $customerIds)->get();
                    foreach ($customers as $Ckey => $Cval):
                        $br = ($Ckey > 0 || last($customers) != $Ckey) ? '</br>' : '';
                        $Names .= $Cval->v_cust_id . '-' . $Cval->v_firstname . ' ' . $Cval->v_lastname . $br;
                    endforeach;
                }
            }else {
                if (isset($val['is_for_all']) && $val['is_for_all'] == '1') {
                    $Names .= 'All customer';
                }
            }
            $data[$key][$index++] = $Names;
            $data[$key][$index++] = strtotime($val['start_date']) > 0 ? date('m/d/Y', strtotime($val['start_date'])) : '';
            $data[$key][$index++] = strtotime($val['end_date']) > 0 ? date('m/d/Y', strtotime($val['end_date'])) : '';
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $disabled_class = $val['end_date'] < date('Y-m-d') ? 'disabled' : '';
            $disabled_text = $val['end_date'] < date('Y-m-d') ? 'Expired!! Change date to turn on' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_message" value="' . $val['e_status'] . '" ' . $status . ' data-disabled="' . $disabled_class . '">
                            <span title="' . $disabled_text . '" class="slider"></span>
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
            $action .= '<a href="' . ADMIN_URL . 'feedback/answer/' . $hashids->encode($val['id']) . '" id="edit_answer" class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" title="Answer"><i class="fa fa-eye"></i> Answer </a>';
            $action .= '<a href="' . ADMIN_URL . 'feedback/edit/' . $hashids->encode($val['id']) . '" id="edit_application" class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'feedback/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            if ($val['is_archived'] == 0) {
                $action .= '<a href="javascript:;" id="" rel="' . $hashids->encode($val['id']) . '" data-url="' . ADMIN_URL . 'feedback/archive/' . $hashids->encode($val['id']) . '" class="dropdown-item archive_feedback" title="Archive"><i class="fa fa-archive"></i> Archive </a>';
            }
            $action .= '</div></div></div>';
            $data[$key][$index++] = $action;
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrMessages['total'];
        $return_data['recordsFiltered'] = $arrMessages['total'];
        $return_data['data_array'] = [];
        return $return_data;
    }

    public function getArchived() {
        $hashids = new Hashids();
        $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
        foreach ($customers as $val):
            $val['enc_id'] = $hashids->encode($val['id']);
        endforeach;

        $default_count = Feedback::where('e_status', '1')->where('is_archived', '0')->count();
        $Feedback = Feedback::where('e_status', 1)->where('is_archived', '0')->whereDate('end_date', '<', date('Y-m-d'))->update(['e_status' => '0']);

        $message_count = Feedback::count();

        return view('admin.feedback.archived', ['title' => 'Archived Feedback', 'customers' => $customers, 'default_count' => $default_count, 'message_count' => $message_count]);
    }

    public function anyArchivedListAjax(Request $request) {

        $hashids = new Hashids();
        $data = $request->all();

        $query = new Feedback;
        $sortColumn = array('id', 'feedback_type', 'question', 'mcq_values', 'customer_id', 'start_date', 'end_date', 'e_status');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('start_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value']))) . '%')->orWhere('end_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value']))) . '%')->orWhere('message_type', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('no_of_order', 'LIKE', '%' . $data['search']['value'] . '%');
        }

        if (isset($data['type']) && $data['type'] != '') {
            $query = $query->where('feedback_type', $data['type']);
        }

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

        if (isset($data['question']) && $data['question'] != '') {
            $query = $query->where('question', trim($data['question']));
        }

        if (isset($data['sequence_no']) && $data['sequence_no'] != '') {
            $query = $query->where('sequence_no', trim($data['sequence_no']));
        }

        if (isset($data['mcq_values']) && $data['mcq_values'] != '') {
            $query = $query->whereRaw('json_contains(mcq_values, \'["' . $data['mcq_values'] . '"]\')');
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
        $query = $query->where('is_archived', '1');
        $query = $query->where('is_deleted', '0');

        if ($sort_order != '' && $order_field != '') {
            $query = $query->orderBy($order_field, $sort_order);
        } else {
            $query = $query->orderBy('e_status', 'desc');
            $query = $query->orderBy('updated_at', 'desc');
        }

        $paginate = $query->paginate($rec_per_page);
        $arrMessages = $paginate->toArray();

        $data = array();
        if (!isset($request->start)) {
            $index_id = 0;
        } else {
            $index_id = $request->start;
        }

        foreach ($arrMessages['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = ++$index_id;
            if ($val['feedback_type'] == 'star-rating') {
                $type = 'Ratings';
            } else if ($val['feedback_type'] == 'muticheck') {
                $type = 'Multi choice';
            } else if ($val['feedback_type'] == 'mcq') {
                $type = 'Single choice';
            } else {
                $type = $val['feedback_type'];
            }
            $data[$key][$index++] = $type;
            $data[$key][$index++] = $val['question'];
            $Names = '';
            $mcqValuesNames = '';
            if ($val['mcq_values'] != '' && $val['mcq_values'] != '0') {
                $mcqValues = json_decode($val['mcq_values']);
                $mcqValuesCount = count($mcqValues);
                foreach ($mcqValues as $Ckey => $Cval):
                    $mcqValuesNames .= ++$Ckey . '. ' . $Cval . '<br>';
                endforeach;
            }
            $data[$key][$index++] = $mcqValuesNames;
            $customerIdsCount = 0;
            if ($val['customer_id'] != '') {
                $customerIds = json_decode($val['customer_id'], true);
                $customerIdsCount = count($customerIds);
                if ($customerIdsCount > 1) {
                    $customers = Customers::whereIn('id', $customerIds)->get();
                    $Names .= ' <a class="read-more-show hide_content" data-total = ' . count($customers) . ' data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal"  style="color: #007bff;">Click to View (' . count($customers) . ')</a>';
                } else {
                    $customers = Customers::where('id', $customerIds)->get();
                    foreach ($customers as $Ckey => $Cval):
                        $br = ($Ckey > 0 || last($customers) != $Ckey) ? '</br>' : '';
                        $Names .= $Cval->v_cust_id . '-' . $Cval->v_firstname . ' ' . $Cval->v_lastname . $br;
                    endforeach;
                }
            }else {
                if (isset($val['is_for_all']) && $val['is_for_all'] == '1') {
                    $Names .= 'All customer';
                }
            }
            $data[$key][$index++] = $Names;
            $data[$key][$index++] = strtotime($val['start_date']) > 0 ? date('m/d/Y', strtotime($val['start_date'])) : '';
            $data[$key][$index++] = strtotime($val['end_date']) > 0 ? date('m/d/Y', strtotime($val['end_date'])) : '';
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $disabled_class = $val['end_date'] < date('Y-m-d') ? 'disabled' : '';
            $disabled_text = $val['end_date'] < date('Y-m-d') ? 'Expired!! Change date to turn on' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_message" value="' . $val['e_status'] . '" ' . $status . ' data-disabled="' . $disabled_class . '">
                            <span title="' . $disabled_text . '" class="slider"></span>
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
            $action .= '<a href="javascript:;" id="" rel="' . $hashids->encode($val['id']) . '" data-url="' . ADMIN_URL . 'feedback/restore/' . $hashids->encode($val['id']) . '" class="dropdown-item restore_feedback" title="Restore"><i class="fa fa-archive"></i> Restore </a>';
            $action .= '</div></div></div>';
            $data[$key][$index++] = $action;
        }
        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrMessages['total'];
        $return_data['recordsFiltered'] = $arrMessages['total'];
        $return_data['data_array'] = [];
        return $return_data;
    }

    public function getAnswer($id = '', Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
        foreach ($customers as $val):
            $val['enc_id'] = $hashids->encode($val['id']);
        endforeach;

        $answer = FeedbackSubmit::where('feedback_id', $id);
        $default_count = Feedback::where('e_status', '1')->where('is_archived', '0')->count();

        $message_count = Feedback::count();

        return view('admin.feedback.answer-index', ['title' => 'Feedback', 'customers' => $customers, 'default_count' => $default_count, 'message_count' => $message_count, 'id' => $hashids->encode($id)]);
    }

    public function anyAnswerListAjax($id = '', Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $applications = $this->getPricingApplication();
        $turnaround = $this->getTurnaround();

        $query = new FeedbackSubmit;
        $sortColumn = array('id', 'customer_id', 'answer', 'e_status', '');

        $query = $query->where('feedback_id', $id)->whereNotNull('answer');
        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $customer_ids = Customers::where("v_firstname", 'LIKE', '%' . $data['search']['value'] . '%')->orWhere("v_lastname", 'LIKE', '%' . $data['search']['value'] . '%')->get()->pluck('id');
            $query = $query->whereRaw('json_contains(answer, \'["' . $data['search']['value'] . '"]\')')->orWhereIn('customer_id', $customer_ids);
        }

        if (isset($data['customer_id']) && $data['customer_id'] != '') {
            $data['customer_id'] = $hashids->decode($data['customer_id'])[0];
            $query = $query->whereRaw('json_contains(customer_id, ' . $data['customer_id'] . ')');
        }

        if (isset($data['e_status']) && $data['e_status'] != '') {
            $query = $query->where('e_status', trim($data['e_status']));
        }

        if (isset($data['answer']) && $data['answer'] != '') {
            $query = $query->whereRaw('json_contains(answer, \'["' . $data['answer'] . '"]\')');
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
        $query = $query->where('is_deleted', '0');
        if ($sort_order != '' && $order_field != '') {
            $query = $query->orderBy($order_field, $sort_order);
        } else {
            $query = $query->orderBy('e_status', 'desc');
            $query = $query->orderBy('created_at', 'desc');
        }
        $paginate = $query->paginate($rec_per_page);
        $arrMessages = $paginate->toArray();

        $data = array();
        if (!isset($request->start)) {
            $index_id = 0;
        } else {
            $index_id = $request->start;
        }

        foreach ($arrMessages['data'] as $key => $val) {
            $index = 0;
            $data[$key][$index++] = ++$index_id;
            $Names = '';
            $customerIdsCount = 0;
            if ($val['customer_id'] != '') {

                $customers = Customers::where('id', $val['customer_id'])->get();
                foreach ($customers as $Ckey => $Cval):
                    $br = ($Ckey > 0 || last($customers) != $Ckey) ? '</br>' : '';
                    $Names .= $Cval->v_cust_id . '-' . $Cval->v_firstname . ' ' . $Cval->v_lastname . $br;
                endforeach;
            }else {
                if (isset($val['is_for_all']) && $val['is_for_all'] == '1') {
                    $Names .= 'All customer';
                }
            }
            $data[$key][$index++] = $Names;

            $answer = '';
            if ($val['answer'] != '' && $val['answer'] != '0') {
                $answers = json_decode($val['answer']);
                if (is_array($answers)) {
                    $answersCount = count($answers);

                    foreach ($answers as $Ckey => $Cval):
                        $answer .= ++$Ckey . '. ' . $Cval . '<br>';
                    endforeach;
                }else {
                    $answer .= $val['answer'] . '<br>';
                }
            }
            $data[$key][$index++] = $answer;
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_message" value="' . $val['e_status'] . '" ' . $status . '>
                            <span class="slider"></span>
                        </label>
                    </div>';

            $action = '';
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
        $message = Feedback::where('id', $id)->select('customer_id')->first();
        // return $message;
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
            $validator = Validator::make($request->all(), array(
                        // "customers" => 'required',
                        "start_date" => 'required',
            ));
            $attributeNames = array(
                // 'customers' => 'Customers',
                'start_date' => 'Start Date',
            );
            $validator->setAttributeNames($attributeNames);

            if ($validator->fails()) {
                return $validator->errors();
            } else {
                $status = "0";
                if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                    $status = "1";
                }
                $record = new Feedback();
                $data = [];
                // if (isset($inputs['image_file'])) {
                //     $s3 = $this->getS3Client();
                //     $bucket = $this->getS3Bucket();
                //     $file = $inputs['image_file'];
                //     $file_name = '';
                //     $filePath = MESSAGE_IMAGE_FILES_PATH;
                //     //$fileUrl = Storage::disk('s3')->put($filePath, $file, S3_VISIBILITY);
                //     //$files_name = str_replace(MESSAGE_IMAGE_FILES_PATH . '/', '', $fileUrl);
                //     $files_name = md5(uniqid(rand(),true).microtime()) . '.' . $file->getClientOriginalExtension();
                //     $request_status = $s3->putObject([ 
                //         'Bucket' => $bucket, 
                //         'Key' => $filePath."/".$files_name,
                //         'SourceFile' => $file,
                //         'ContentType' => $file->getMimeType(),
                //         'ACL' => ACL_VISIBILITY,
                //         'CacheControl' => CACHE_CONTROL, 
                //     ]);
                //     $data['image'] = (isset($files_name) && !empty($files_name)) ? $files_name : null;
                // }
                // $data['description'] = trim($inputs['news_description']);
                // $data['description'] = trim($inputs['news_description']);
                $data['feedback_type'] = trim($inputs['feedback_type']);
                $data['question'] = trim($inputs['question']);
                //$data['image_place'] = trim($inputs['image_place']);
                $data['start_date'] = date('Y-m-d', strtotime(trim($inputs['start_date'])));
                $data['end_date'] = trim($inputs['end_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['end_date']))) : null;
                // $data['image_link'] = $inputs['image_link'] !== '' ? $inputs['image_link'] : null;
                // $data['is_permanent'] = trim($inputs['end_date']) == '' ? 1 : 0;
                // $data['sequence_no'] = $inputs['sequence_no'] !== '' ? $inputs['sequence_no'] : null;
                $data['e_status'] = $status;
                $data['is_for_all'] = $inputs['is_for_all'];
                // $cIds = [];
                //     foreach ($inputs['customers'] as $key => $val):
                //         $cIds[$key] = trim(strval($hashids->decode($val)[0]));
                //     endforeach;
                //     $data['customer_id'] = json_encode($cIds);
                // $data['message_type'] = 'Message';
                $data['created_at'] = Carbon::now();
                $data['updated_at'] = Carbon::now();
                $cIds = [];
                if (isset($inputs['customers'])) {
                    foreach ($inputs['customers'] as $key => $val):
                        $cIds[$key] = trim(strval($hashids->decode($val)[0]));
                    endforeach;
                    $data['customer_id'] = json_encode($cIds);
                }
                // $default = Messages::where('message_type', 'Message')->where('sequence_no',$inputs['sequence_no'])->first();
                // if(!empty($default)){
                //     DB::update('update messages set sequence_no = sequence_no + 1 where sequence_no >= '.$default->sequence_no.' AND message_type = "'.$default->message_type.'"');
                // }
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

    public function anyEdit($id = '', Request $request) {
        $hashids = new Hashids();
        $inputs = $request->all();
        if ($inputs) {
            if ($id != '') {
                $id = $hashids->decode($id)[0];
                $message_count = Feedback::count();
                $message_record = Feedback::find($id);
                $record = Feedback::find($id);
                $cutomer_ids = [];
                if (empty($record)) {
                    // return redirect(ADMIN_URL . 'messages');
                    Session::flash('error-message', 'Message added.');
                } else {
                    if ($record->customer_id != '') {
                        $customers = json_decode($record->customer_id);
                        foreach ($customers as $val) {
                            $cutomer_ids[] = $hashids->encode(intval($val));
                        }
                    }
                }
            } else {
                $record = new Feedback();
            }
            $inputs = $request->all();

            if ($inputs) {
                $validator = Validator::make($request->all(), array(
                            "start_date" => 'required',
                ));
                $attributeNames = array(
                    'start_date' => 'Start Date',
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

                    $record->feedback_type = $inputs['feedback_type'];
                    $record->is_for_all = $inputs['is_for_all'];
                    $record->question = trim($inputs['question']);
                    $record->mcq_values = ($inputs['feedback_type'] != 'star-rating' && !empty($inputs['feedback_values'])) ? json_encode($inputs['feedback_values']) : '';
                    $record->start_date = date('Y-m-d', strtotime(trim($inputs['start_date'])));
                    $record->end_date = trim($inputs['end_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['end_date']))) : null;
                    $record->e_status = $status;
                    $cIds = [];
                    if (isset($inputs['customers'])) {
                        foreach ($inputs['customers'] as $key => $val):
                            $cIds[$key] = trim(strval($hashids->decode($val)[0]));
                        endforeach;
                        $record->customer_id = json_encode($cIds);
                    }
                    $message = ' updated';
                    if ($id == '') {
                        $record->created_at = Carbon::now();
                        $message = ' added';
                    }
                    if ($record->save()) {
                        Session::flash('success-message', 'Feedback' . $message);
                        return '';
                    }
                }
            }
            // $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
            // foreach ($customers as $val):
            //     $val['enc_id'] = $hashids->encode($val['id']);
            // endforeach;
            // return View('admin.feedback.edit-ajax', array('title' => 'Edit feedback', 'record' => $record, 'id' => $hashids->encode($record->id), 'customer_ids' => json_encode($cutomer_ids), 'customers' => $customers, 'message_count' => $message_count));
        }
        $cutomer_ids = [];
        if ($id != '') {
            $id = $hashids->decode($id)[0];
            $record = Feedback::find($id);
            $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
            if (empty($record)) {
                // return redirect(ADMIN_URL . 'messages');
                Session::flash('error-message', 'Message added.');
            } else {
                if ($record->customer_id != '') {
                    $customers = json_decode($record->customer_id);
                    foreach ($customers as $val) {
                        $cutomer_ids[] = $hashids->encode(intval($val));
                    }
                }
            }
            $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
            foreach ($customers as $val):
                $val['enc_id'] = $hashids->encode($val['id']);
            endforeach;
            return View('admin.feedback.add', ['title' => 'Edit feedback', 'customers' => $customers, 'record' => $record, 'id' => $hashids->encode($id), 'customer_ids' => json_encode($cutomer_ids)]);
        } else {
            $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
            foreach ($customers as $val):
                $val['enc_id'] = $hashids->encode($val['id']);
            endforeach;
            return View('admin.feedback.add', ['title' => 'Add feedback', 'customers' => $customers]);
        }
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        // $message = Feedback::where('id',$id)->first();
        $record = Feedback::find($id);
        if (!empty($record)) {
            $record->is_deleted = '1';
            if ($record->save()) {
                return 'TRUE';
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function anyArchive($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        if ($id != '') {
            $record = Feedback::find($id);
            if (!empty($record)) {
                $record->is_archived = '1';
                if ($record->save()) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
                }
            } else {
                return 'FALSE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function anyRestore($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        if ($id != '') {
            $record = Feedback::find($id);
            if (!empty($record)) {
                $record->is_archived = '0';
                if ($record->save()) {
                    return 'TRUE';
                } else {
                    return 'FALSE';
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
        $default_count = Feedback::where('e_status', '1')->where('is_archived', '0')->count();

        $record = Feedback::find($id);
        $exp_date = Feedback::where('id', $id)->whereDate('end_date', '<', date('Y-m-d'))->first();

        if ($record) {
            if ($exp_date) {
                $d1['message'] = "DEFAULT_FALSE";
                return $d1;
            } else {
                $record->e_status = $data['e_status'];
                if ($record->save()) {
                    $default_count = Feedback::where('e_status', '1')->where('is_archived', '0')->count();
                    $d1['message'] = "TRUE";
                    $d1['default_count'] = $default_count;
                    return $d1;
                }
            }
        }
        return 'FALSE';
    }

    public function editStatusAnswer(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $default_count = FeedbackSubmit::where('e_status', '1')->count();

        $record = FeedbackSubmit::find($id);

        if ($record) {
            $record->e_status = $data['e_status'];
            if ($record->save()) {
                $default_count = FeedbackSubmit::where('e_status', '1')->count();
                $d1['message'] = "TRUE";
                $d1['default_count'] = $default_count;
                return $d1;
            }
        }
        return 'FALSE';
    }

    public function changeExpiryDate(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = Feedback::find($id);
        if ($record) {
            $record->end_date = date('Y-m-d', strtotime(trim($data['date'])));
            $record->e_status = $data['e_status'];
            if ($record->save()) {
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

}
