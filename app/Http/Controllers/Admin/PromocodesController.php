<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Promocodes;
use App\Models\Customers;
use App\Models\OrderApplications;
use App\Models\OrderTurnaround;
use App\Models\Orders;
use Illuminate\Support\Facades\Storage;
use Session,
    DB,
    Validator;
use Hashids\Hashids;

class PromocodesController extends BaseController {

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
        $applications = $this->getPricingApplication();

        $mixApplication = [];
        foreach ($applications['embroidery'] as $key => $value) {
            $mixApplication[] = ['value' => $key, 'label' => $value];
        }

        /* foreach ($applications['vectorArt'] as $key => $value) {
          $mixApplication[] = ['value' => $key , 'label' => $value . ' (Vector Art)'];
          } */
        $turnaround = $this->getTurnaround();
        $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
        foreach ($customers as $val):
            $val['enc_id'] = $hashids->encode($val['id']);
        endforeach;
        $Promocode = Promocodes::where('e_status', '1')->whereDate('d_expiry_date', '<', date('Y-m-d'))->update(['e_status' => '0']);
        return view('admin.promocodes.index', ['title' => 'Promo Codes', 'customers' => $customers, 'turnaround' => $turnaround, 'mixApplication' => $mixApplication,]);
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $applications = $this->getPricingApplication();
        $turnaround = $this->getTurnaround();

        $query = new Promocodes;
        $query = $query->where('promocode_type', 'Promocode');
        $sortColumn = array('v_code', 'customer_id', 'i_turnaround_id', 'i_application_id', 'order_type', 'e_is_fixed', 'i_discount', 'i_min_order_value', 'd_starts_date', 'd_expiry_date', 'e_status');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('v_code', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('e_is_fixed', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('i_discount', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('i_min_order_value', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('i_discount', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('d_starts_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value'] . '%'))))->orWhere('d_expiry_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value'] . '%'))));
        }

        if (isset($data['customer_id']) && $data['customer_id'] != '') {
            $data['customer_id'] = $hashids->decode($data['customer_id'])[0];
            $query = $query->whereRaw('json_contains(customer_id, \'["' . $data['customer_id'] . '"]\')');
        }

        if (isset($data['v_code']) && $data['v_code'] != '') {
            $query = $query->where('v_code', 'LIKE', '%' . $data['v_code'] . '%');
        }

        if (isset($data['e_is_fixed']) && $data['e_is_fixed'] != '') {
            $query = $query->where('e_is_fixed', trim($data['e_is_fixed']));
        }

        if (isset($data['i_discount']) && $data['i_discount'] != '') {
            $query = $query->where('i_discount', trim($data['i_discount']));
        }

        if (isset($data['i_min_order_value']) && $data['i_min_order_value'] != '') {
            $query = $query->where('i_min_order_value', trim($data['i_min_order_value']));
        }

        if (isset($data['d_starts_date']) && $data['d_starts_date'] != '') {
            $query = $query->where('d_starts_date', date('Y-m-d', strtotime(trim($data['d_starts_date']))));
        }

        if (isset($data['d_expiry_date']) && $data['d_expiry_date'] != '') {
            $query = $query->where('d_expiry_date', date('Y-m-d', strtotime(trim($data['d_expiry_date']))));
        }

        if (isset($data['v_turnaround']) && $data['v_turnaround'] != '') {
            $query = $query->whereRaw('json_contains(i_turnaround_id, \'["' . $data['v_turnaround'] . '"]\')');
        }

        if (isset($data['order_type']) && $data['order_type'] != '') {
            $query = $query->whereRaw('json_contains(order_type, \'["' . ucwords($data['order_type']) . '"]\')');
        }

        if (isset($data['v_application']) && $data['v_application'] != '') {
            $query = $query->whereRaw('json_contains(i_application_id, \'["' . $data['v_application'] . '"]\')');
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
            if ($order_field == 'e_is_fixed') {
                $query = $query->orderBy(DB::raw("FIELD(e_is_fixed, '1', '0')"), $sort_order);
            } else {
                $query = $query->orderBy($order_field, $sort_order);
            }
        } else {
            $query = $query->orderBy('e_status', 'desc');
            $query = $query->orderBy('created_at', 'desc');
        }
        //$query = $query->toSql();
        //pr($query, 1);
        $paginate = $query->paginate($rec_per_page);
        $arrUsers = $paginate->toArray();

        $data = array();

        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            $fix = '';
            $data[$key][$index++] = $val['v_code'];
            $Names = '';
            $customerIdsCount = 0;
            if (isset($val['is_for_all']) && $val['is_for_all'] == '1') {
                $Names .= 'All customer';
            } else if (isset($val['is_for_all']) && $val['is_for_all'] == '2') {
                $Names .= 'New customer';
            } else if ($val['customer_id'] != '') {
                $customerIds = json_decode($val['customer_id'], true);
                $customerIdsCount = count($customerIds);
                if ($customerIdsCount > 1) {
                    $customers = Customers::whereIn('id', $customerIds)->get();
                    $Names .= ' <a class="read-more-show hide_content" data-total = ' . count($customers) . ' data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal" data-type="customers">Click to View (' . count($customers) . ')</a>';
                } else {
                    $customers = Customers::where('id', $customerIds)->get();
                    foreach ($customers as $Ckey => $Cval):
                        $br = ($Ckey > 0 || last($customers) != $Ckey) ? '</br>' : '';
                        $Names .= $Cval->v_cust_id . '-' . $Cval->v_firstname . ' ' . $Cval->v_lastname . $br;
                    endforeach;
                }
            }
            $data[$key][$index++] = $Names;
            $turnName = '';
            if ($val['i_turnaround_id'] != '') {
                $orderOptions = $this->getOrderOption();
                $turnaround = json_decode($val['i_turnaround_id'], true);
                foreach ($turnaround as $Tkey => $Tval):
                    $br = ($Tkey > 0 || last($turnaround) != $Tkey) ? '</br>' : '';
                    if ($Tkey == '1') {
                        $turnName .= '<span class="badge outline-badge-twodays mt-1">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$Tval]), 0, 2)) . '</span><br>';
                    } else if ($Tkey == '2') {
                        $turnName .= '<span class="badge outline-badge-nextday mt-1">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$Tval]), 0, 2)) . '</span><br>';
                    } else {
                        $turnName .= '<span class="badge outline-badge-rush mt-1">' . implode(' ', array_slice(explode(' ', $orderOptions['turnaround'][$Tval]), 0, 1)) . '</span><br>';
                    }
                endforeach;
            }
            $data[$key][$index++] = $turnName;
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
            $oType = '';
            if ($val['order_type'] != '') {
                $order_type = json_decode($val['order_type'], true);
                foreach ($order_type as $Okey => $Oval):
                    $br = ($Okey > 0 || last($order_type) != $Okey) ? '</br>' : '';
                    $oType .= $Oval . '</br>';
                endforeach;
            }
            $data[$key][$index++] = $oType;
            if ($val['e_is_fixed'] == '0') {
                $fix = 'Percentage';
            } elseif ($val['e_is_fixed'] == '2') {
                $fix = 'Discount';
            } elseif ($val['e_is_fixed'] == '3') {
                $fix = 'Free';
            } else {
                $fix = 'Fixed Amount';
            }
            $data[$key][$index++] = $fix;
            $data[$key][$index++] = ($val['e_is_fixed'] == '0' || $val['e_is_fixed'] == '2') ? $val['i_discount'] . '%' : '<div class="">$' . number_format($val['i_discount'], 2, '.', ',') . '</div>';

            $data[$key][$index++] = $val['i_min_order_value'] !== null ? '$' . number_format($val['i_min_order_value'], 2, '.', ',') : '';
            $data[$key][$index++] = date('m/d/Y', strtotime($val['d_starts_date']));
            $data[$key][$index++] = strtotime($val['d_expiry_date']) > 0 ? date('m/d/Y', strtotime($val['d_expiry_date'])) : '';
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $disabled_class = $val['d_expiry_date'] != null && $val['d_expiry_date'] < date('Y-m-d') ? 'disabled' : '';
            $disabled_text = $val['d_expiry_date'] != null && $val['d_expiry_date'] < date('Y-m-d') ? 'Expired!! Change date to turn on' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_promocode" value="' . $val['e_status'] . '" ' . $status . ' data-disabled="' . $disabled_class . '">
                            <span title="' . $disabled_text . '" class="slider"></span>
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
            $action .= '<a class="dropdown-item view_total_promocode_used_cls" data-id="' . $hashids->encode($val['id']) . '" data-type="Promocode" data-href="' . ADMIN_URL . 'promocodes/view/' . $hashids->encode($val['id']) . '" title="View"  id="total_promocode_used_' . $hashids->encode($val['id']) . '"><i class="fa fa-eye"></i> View </a>';
//            href="#view_total_promocode_used" data-toggle="modal"
            $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'promocodes/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'promocodes/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            $action .= '</div></div></div>';
            /* $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'promocodes/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

              $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'promocodes/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>'; */
            $action .= '</div>';
            $data[$key][$index++] = $action;
        }

        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrUsers['total'];
        $return_data['recordsFiltered'] = $arrUsers['total'];
        $return_data['data_array'] = $arrUsers['data'];
        return $return_data;
    }

    public function anyListSamplingAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $applications = $this->getPricingApplication();
        $turnaround = $this->getTurnaround();

        $query = new Promocodes;
        $query = $query->where('promocode_type', 'Sampling');
        $sortColumn = array('customer_id', 'v_description', 'e_is_fixed', 'i_discount', 'd_starts_date', 'd_expiry_date', 'e_status');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('e_is_fixed', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('i_discount', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('d_starts_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value'] . '%'))))->orWhere('d_expiry_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value'] . '%'))));
        }

        if (isset($data['customer_id']) && $data['customer_id'] != '') {
            $data['customer_id'] = $hashids->decode($data['customer_id'])[0];
            $query = $query->whereRaw('json_contains(customer_id, \'["' . $data['customer_id'] . '"]\')');
        }

        if (isset($data['v_description']) && $data['v_description'] != '') {
            $query = $query->where('v_description', trim($data['v_description']));
        }

        if (isset($data['e_is_fixed']) && $data['e_is_fixed'] != '') {
            $query = $query->where('e_is_fixed', trim($data['e_is_fixed']));
        }

        if (isset($data['i_discount']) && $data['i_discount'] != '') {
            $query = $query->where('i_discount', trim($data['i_discount']));
        }

        if (isset($data['d_starts_date']) && $data['d_starts_date'] != '') {
            $query = $query->where('d_starts_date', date('Y-m-d', strtotime(trim($data['d_starts_date']))));
        }

        if (isset($data['d_expiry_date']) && $data['d_expiry_date'] != '') {
            $query = $query->where('d_expiry_date', date('Y-m-d', strtotime(trim($data['d_expiry_date']))));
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
            if ($order_field == 'e_is_fixed') {
                $query = $query->orderBy(DB::raw("FIELD(e_is_fixed, '1', '0')"), $sort_order);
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

        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            $fix = '';
            $Names = '';
            // if ($val['customer_id'] != '') {
            //     $customerIds = json_decode($val['customer_id'], true);
            //     $customers = Customers::whereIn('id', $customerIds)->get();
            //     foreach ($customers as $Ckey => $Cval):
            //         $br = ($Ckey > 0 || last($customers) != $Ckey) ? '</br>' : '';
            //         $Names .= $Cval->v_cust_id . '-' . $Cval->v_firstname . ' ' . $Cval->v_lastname . $br;
            //     endforeach;
            // }
            if (isset($val['is_for_all']) && $val['is_for_all'] == '1') {
                $Names .= 'All customer';
            } else if (isset($val['is_for_all']) && $val['is_for_all'] == '2') {
                $Names .= 'New customer';
            } else if ($val['customer_id'] != '') {
                $customerIds = json_decode($val['customer_id'], true);
                $customerIdsCount = count($customerIds);
                if ($customerIdsCount > 1) {
                    $customers = Customers::whereIn('id', $customerIds)->get();
                    $Names .= ' <a class="read-more-show hide_content" data-total = ' . count($customers) . ' data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal" data-type="customers">Click to View (' . count($customers) . ')</a>';
                } else {
                    $customers = Customers::where('id', $customerIds)->get();
                    foreach ($customers as $Ckey => $Cval):
                        $br = ($Ckey > 0 || last($customers) != $Ckey) ? '</br>' : '';
                        $Names .= $Cval->v_cust_id . '-' . $Cval->v_firstname . ' ' . $Cval->v_lastname . $br;
                    endforeach;
                }
            }
            $data[$key][$index++] = $Names;
            $data[$key][$index++] = $val['v_description'];
            if ($val['e_is_fixed'] == '0') {
                $fix = 'Percentage';
            } elseif ($val['e_is_fixed'] == '2') {
                $fix = 'Discount';
            } elseif ($val['e_is_fixed'] == '3') {
                $fix = 'Free';
            } else {
                $fix = 'Fixed Amount';
            }
            $data[$key][$index++] = $fix;
            $data[$key][$index++] = ($val['e_is_fixed'] == '2') ? $val['i_discount'] . '%' : '';

            $data[$key][$index++] = date('m/d/Y', strtotime($val['d_starts_date']));
            $data[$key][$index++] = strtotime($val['d_expiry_date']) > 0 ? date('m/d/Y', strtotime($val['d_expiry_date'])) : '';
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $disabled_class = $val['d_expiry_date'] != null && $val['d_expiry_date'] < date('Y-m-d') ? 'disabled' : '';
            $disabled_text = $val['d_expiry_date'] != null && $val['d_expiry_date'] < date('Y-m-d') ? 'Expired!! Change date to turn on' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_promocode" value="' . $val['e_status'] . '" ' . $status . ' data-disabled="' . $disabled_class . '">
                            <span title="' . $disabled_text . '" class="slider"></span>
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
            $action .= '<a class="dropdown-item view_total_promocode_used_cls" data-id="' . $hashids->encode($val['id']) . '" data-type="Sampling" data-href="' . ADMIN_URL . 'promocodes/view/' . $hashids->encode($val['id']) . '" title="View" id="total_promocode_used_' . $hashids->encode($val['id']) . '"><i class="fa fa-eye"></i> View </a>';
            $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'promocodes/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'promocodes/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            $action .= '</div></div></div>';

            /* $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'promocodes/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

              $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'promocodes/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>'; */
            $action .= '</div>';
            $data[$key][$index++] = $action;
        }

        $return_data['data'] = $data;
        $return_data['recordsTotal'] = $arrUsers['total'];
        $return_data['recordsFiltered'] = $arrUsers['total'];
        $return_data['data_array'] = $arrUsers['data'];
        return $return_data;
    }

    public function anyListDeisgnAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $applications = $this->getPricingApplication();
        $turnaround = $this->getTurnaround();

        $query = new Promocodes;
        $query = $query->where('promocode_type', 'Design');
        $sortColumn = array('v_code', 'v_description', 'e_is_fixed', 'i_discount', 'd_starts_date', 'd_expiry_date', 'e_status');

        if (isset($data['search']['value']) && $data['search']['value'] != '') {
            $query = $query->where('e_is_fixed', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_code', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('i_discount', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('d_starts_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value'] . '%'))))->orWhere('d_expiry_date', 'LIKE', '%' . date('Y-m-d', strtotime(trim($data['search']['value'] . '%'))));
        }

        if (isset($data['v_code']) && $data['v_code'] != '') {
            $query = $query->where('v_code', 'LIKE', '%' . $data['v_code'] . '%');
        }

        if (isset($data['v_description']) && $data['v_description'] != '') {
            $query = $query->where('v_description', trim($data['v_description']));
        }

        if (isset($data['e_is_fixed']) && $data['e_is_fixed'] != '') {
            $query = $query->where('e_is_fixed', trim($data['e_is_fixed']));
        }

        if (isset($data['i_discount']) && $data['i_discount'] != '') {
            $query = $query->where('i_discount', trim($data['i_discount']));
        }

        if (isset($data['d_starts_date']) && $data['d_starts_date'] != '') {
            $query = $query->where('d_starts_date', date('Y-m-d', strtotime(trim($data['d_starts_date']))));
        }

        if (isset($data['d_expiry_date']) && $data['d_expiry_date'] != '') {
            $query = $query->where('d_expiry_date', date('Y-m-d', strtotime(trim($data['d_expiry_date']))));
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
            if ($order_field == 'e_is_fixed') {
                $query = $query->orderBy(DB::raw("FIELD(e_is_fixed, '1', '0')"), $sort_order);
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

        foreach ($arrUsers['data'] as $key => $val) {
            $index = 0;
            $fix = '';
            $Names = '';
            $data[$key][$index++] = $val['v_code'];
            $data[$key][$index++] = $val['v_description'];
            if ($val['e_is_fixed'] == '0') {
                $fix = 'Percentage';
            } elseif ($val['e_is_fixed'] == '2') {
                $fix = 'Discount';
            } elseif ($val['e_is_fixed'] == '3') {
                $fix = 'Free';
            } else {
                $fix = 'Fixed Amount';
            }
            $data[$key][$index++] = $fix;
            $data[$key][$index++] = ($val['e_is_fixed'] == '2') ? $val['i_discount'] . '%' : '';

            $data[$key][$index++] = date('m/d/Y', strtotime($val['d_starts_date']));
            $data[$key][$index++] = strtotime($val['d_expiry_date']) > 0 ? date('m/d/Y', strtotime($val['d_expiry_date'])) : '';
            $status = $val['e_status'] == '1' ? 'checked' : '';
            $disabled_class = $val['d_expiry_date'] != null && $val['d_expiry_date'] < date('Y-m-d') ? 'disabled' : '';
            $disabled_text = $val['d_expiry_date'] != null && $val['d_expiry_date'] < date('Y-m-d') ? 'Expired!! Change date to turn on' : '';
            $data[$key][$index++] = '<div class="col-xl-6 mx-auto status_switch">
                        <label class="switch s-icons s-outline s-outline-primary">
                            <input type="checkbox" name="order_application_status" data-id ="' . $hashids->encode($val['id']) . '" class="customer_sew_out" id="change_status_promocode" value="' . $val['e_status'] . '" ' . $status . ' data-disabled="' . $disabled_class . '">
                            <span title="' . $disabled_text . '" class="slider"></span>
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
            $action .= '<a class="dropdown-item view_total_promocode_used_cls" data-id="' . $hashids->encode($val['id']) . '" data-type="Design" data-href="' . ADMIN_URL . 'promocodes/view/' . $hashids->encode($val['id']) . '" title="View" id="total_promocode_used_' . $hashids->encode($val['id']) . '"><i class="fa fa-eye"></i> View </a>';
            $action .= '<a class="dropdown-item" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'promocodes/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

            $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'promocodes/delete/' . $hashids->encode($val['id']) . '" class="dropdown-item text-danger" title="Delete"><i class="fa fa-times"></i> Delete </a>';
            $action .= '</div></div></div>';

            /* $action .= '<a class="edit btn default btn-sm btn-outline-primary mr-2 yellow-gold mb5 mb-1" rel="' . $hashids->encode($val['id']) . '" href="' . ADMIN_URL . 'promocodes/edit/' . $hashids->encode($val['id']) . '" title="Edit"><i class="fa fa-edit"></i> Edit </a>';

              $action .= '<a href="javascript:;" id="delete_application" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'promocodes/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary mb-1" title="Delete"><i class="fa fa-times"></i> Delete </a>'; */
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
        $hashids = new Hashids();
        $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
        foreach ($customers as $val):
            $val['enc_id'] = $hashids->encode($val['id']);
        endforeach;

        $start_date = date('Y-m-d');
        $query = new Promocodes;
        $query = $query->where('promocode_type', 'Sampling')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date);
        $query = $query->whereRaw('(`d_expiry_date` is null or DATE(`d_expiry_date`) >= ' . $start_date . ')');
        $promocodes = $query->get();

        $promocode_customer = [];
        if (isset($promocodes) && !empty($promocodes)) {
            foreach ($promocodes as $key => $promocode) {
                if ($promocode->customer_id != '') {
                    $customersIds = json_decode($promocode->customer_id);
                    foreach ($customersIds as $key2 => $value) {
                        $orders = new Orders;
                        $orders = $orders->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id');
                        $orders = $orders->where('orders.i_customer_id', $value);
                        $recordsTotal = $orders->count();
                        if ($promocode->no_of_orders != '' && $promocode->no_of_orders > $recordsTotal) {
                            $promocode_customer[] = $value;
                        }
                    }
                }
            }
        }

        $query1 = new Customers;
        $query1 = $query1->where('e_status', 1);

        if (isset($promocode_customer) && !empty($promocode_customer)) {
            $query1 = $query1->whereNotIn('id', $promocode_customer);
        }
        $query1 = $query1->select('id', 'v_cust_id', 'v_firstname', 'v_lastname');
        $samplingcustomer = $query1->get();
        foreach ($samplingcustomer as $val):
            $val['enc_id'] = $hashids->encode($val['id']);
        endforeach;

        $getApplicationRecord = OrderApplications::where(['is_active' => 1, 'is_deleted' => 0, 'type' => 'Embroidery'])->select('id', 'name', 'sequence_no')->orderBy('sequence_no', 'asc')->whereNotNull('sequence_no')->get();
        $res = [];
        if (isset($getApplicationRecord) && !empty($getApplicationRecord)) :
            foreach ($getApplicationRecord as $val):
//                $getApplication[$val['id']] = $val['name'];
                $getApplication[$val['id']] = array(
                    'id' => $val['id'],
                    'name' => $val['name'],
                );
            endforeach;
        endif;

        $getVectorApplicationRecord = OrderApplications::where(['is_deleted' => 0, 'type' => 'VectorArt'])->select('id', 'name')->orderBy('sequence_no', 'asc')->get();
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

        $turnaround = OrderTurnaround::select('id', 'text')->where('is_active', 1)->where('is_deleted', 0)->get();
        $inputs = $request->all();

        if ($inputs) {
            if ($inputs['for'] == "promocode") {
                $validator = Validator::make($request->all(), array(
                            "v_code" => 'required|unique:promocodes,v_code,NULL,id,deleted_at,NULL',
                            "i_discount" => 'required',
                            "e_is_fixed" => 'required',
                ));
                $attributeNames = array(
                    'v_code' => 'promo code',
                    'i_discount' => 'discount',
                    'e_is_fixed' => 'Promo code type',
                );
                $validator->setAttributeNames($attributeNames);

                if ($validator->fails()) {
                    return $validator->errors();
                } else {

                    $status = "0";
                    if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                        $status = "1";
                    }
                    $record = new Promocodes;

                    if (isset($inputs['is_for_all'])) {
                        $record->is_for_all = $inputs['is_for_all'];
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

                    $aIds = [];
                    if (isset($inputs['i_application_id']) && !empty($inputs['i_application_id'])) {
                        foreach ($inputs['i_application_id'] as $key1 => $aval):
                            $aIds[$key1] = trim(strval($aval));
                        endforeach;
                        $record->i_application_id = json_encode($aIds);
                    }

                    $tIds = [];
                    foreach ($inputs['i_turnaround_id'] as $key2 => $tval):
                        $tIds[$key2] = trim(strval($tval));
                    endforeach;
                    $record->i_turnaround_id = json_encode($tIds);

                    $type = [];
                    if (in_array("Both", $inputs['order_type'])) {
                        $order_type[0] = "Embroidery";
                        $order_type[1] = "Vectors";
                        foreach ($order_type as $key3 => $oval):
                            $type[$key3] = trim(strval($oval));
                        endforeach;
                        $record->order_type = json_encode($type);
                    } else {
                        foreach ($inputs['order_type'] as $key3 => $oval):
                            $type[$key3] = trim(strval($oval));
                        endforeach;
                        $record->order_type = json_encode($type);
                    }

                    $record->v_code = trim($inputs['v_code']);
                    $record->v_description = trim($inputs['v_description']);
                    $record->e_is_fixed = trim($inputs['e_is_fixed']);
                    $record->i_discount = trim($inputs['i_discount']);
                    $record->max_discount_amount = ($inputs['max_discount_amount']) ? trim($inputs['max_discount_amount']) : 0;
                    $record->i_min_order_value = trim($inputs['i_min_order_value']) !== '' ? trim($inputs['i_min_order_value']) : null;
                    $record->no_of_orders = trim($inputs['no_of_orders']) !== '' ? trim($inputs['no_of_orders']) : 0;
                    $record->d_starts_date = date('Y-m-d', strtotime(trim($inputs['d_starts_date'])));
                    $record->d_expiry_date = trim($inputs['d_expiry_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['d_expiry_date']))) : null;
                    $record->e_status = $status;
                    $record->promocode_type = 'Promocode';
                    $record->i_created_by = auth()->guard('admin')->user()->id;
                    if ($record->save()) {
                        Session::flash('success-message', 'Promo code added.');
                        return '';
                    }
                }
            } elseif ($inputs['for'] == "sampling") {
                $validator = Validator::make($request->all(), array(
                            "e_is_fixed" => 'required',
                ));
                $attributeNames = array(
                    'e_is_fixed' => 'Promo code type',
                );
                $validator->setAttributeNames($attributeNames);

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                        $status = "1";
                    }
                    $record = new Promocodes;
                    if (isset($inputs['is_for_all'])) {
                        $record->is_for_all = $inputs['is_for_all'];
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
                    $record->v_description = trim($inputs['v_description']);
                    $record->e_is_fixed = trim($inputs['e_is_fixed']);
                    $record->i_discount = trim($inputs['i_discount']);
                    $record->max_discount_amount = ($inputs['max_discount_amount']) ? trim($inputs['max_discount_amount']) : 0;
                    $record->d_starts_date = date('Y-m-d', strtotime(trim($inputs['d_starts_date'])));
                    $record->d_expiry_date = trim($inputs['d_expiry_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['d_expiry_date']))) : null;
                    $record->no_of_orders = trim($inputs['no_of_orders']) !== '' ? trim($inputs['no_of_orders']) : null;
                    $record->e_status = $status;
                    $record->promocode_type = 'Sampling';
                    $record->i_created_by = auth()->guard('admin')->user()->id;
                    if ($record->save()) {
                        Session::flash('success-message', 'Promo code added.');
                        return '';
                    }
                }
            } elseif ($inputs['for'] == "design") {
                $validator = Validator::make($request->all(), array(
                            "v_code_design" => 'required|unique:promocodes,v_code,NULL,id,deleted_at,NULL',
                            "e_is_fixed" => 'required',
                ));
                $attributeNames = array(
                    'v_code_design' => 'promo code',
                    'e_is_fixed' => 'Promo code type',
                );
                $validator->setAttributeNames($attributeNames);

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                        $status = "1";
                    }
                    $record = new Promocodes;
                    $record->v_code = trim($inputs['v_code_design']);
                    $record->v_description = trim($inputs['v_description']);
                    $record->e_is_fixed = trim($inputs['e_is_fixed']);
                    $record->i_discount = trim($inputs['i_discount']);
                    $record->max_discount_amount = ($inputs['max_discount_amount']) ? trim($inputs['max_discount_amount']) : 0;
                    $record->d_starts_date = date('Y-m-d', strtotime(trim($inputs['d_starts_date'])));
                    $record->d_expiry_date = trim($inputs['d_expiry_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['d_expiry_date']))) : null;
                    $record->no_of_orders = trim($inputs['no_of_orders']) !== '' ? trim($inputs['no_of_orders']) : null;
                    $record->e_status = $status;
                    $record->promocode_type = 'Design';
                    $record->i_created_by = auth()->guard('admin')->user()->id;
                    if ($record->save()) {
                        Session::flash('success-message', 'Promo code added.');
                        return '';
                    }
                }
            }
        }

        return View('admin.promocodes.add', ['title' => 'Add a new promo code', 'customers' => $customers, 'applications' => $applications, 'turnaround' => $turnaround, 'samplingcustomer' => $samplingcustomer]);
    }

    public function anyEdit($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = Promocodes::find($id);

        if (empty($record)) {
            return redirect(ADMIN_URL . 'promocodes');
        }

        $cutomer_ids = [];
        if ($record->customer_id != '') {
            $customers = json_decode($record->customer_id);
            foreach ($customers as $val) {
                $cutomer_ids[] = $hashids->encode(intval($val));
            }
        }
        $customers = Customers::select('id', 'v_cust_id', 'v_firstname', 'v_lastname')->where('e_status', 1)->get();
        foreach ($customers as $val):
            $val['enc_id'] = $hashids->encode($val['id']);
        endforeach;

        $start_date = date('Y-m-d');
        $query = new Promocodes;
        $query = $query->where('promocode_type', 'Sampling')->where(DB::raw('DATE(`d_starts_date`)'), '<=', $start_date);
        $query = $query->whereRaw('(`d_expiry_date` is null or DATE(`d_expiry_date`) >= ' . $start_date . ')');
        $promocodes = $query->get();

        $promocode_customer = [];
        if (isset($promocodes) && !empty($promocodes)) {
            foreach ($promocodes as $key => $promocode) {
                if ($promocode->customer_id != '') {
                    $customersIds = json_decode($promocode->customer_id);
                    foreach ($customersIds as $key2 => $value) {
                        $orders = new Orders;
                        $orders = $orders->join('order_detail', 'orders.id', '=', 'order_detail.i_order_id');
                        $orders = $orders->where('orders.i_customer_id', $value);
                        $recordsTotal = $orders->count();
                        if ($promocode->no_of_orders != '' && $promocode->no_of_orders > $recordsTotal) {
                            $promocode_customer[] = $value;
                        }
                    }
                }
            }
        }

        $query1 = new Customers;
        $query1 = $query1->where('e_status', 1);

        if (isset($promocode_customer) && !empty($promocode_customer)) {
            $query1 = $query1->whereNotIn('id', $promocode_customer);
        }
        $query1 = $query1->select('id', 'v_cust_id', 'v_firstname', 'v_lastname');
        $samplingcustomer = $query1->get();

        $getApplicationRecord = OrderApplications::where(['is_deleted' => 0, 'type' => 'Embroidery'])->orderBy('sequence_no', 'asc')->whereNotNull('sequence_no')->select('id', 'name', 'sequence_no')->get();
        $res = [];
        if (isset($getApplicationRecord) && !empty($getApplicationRecord)) :
            foreach ($getApplicationRecord as $val):
//                $getApplication[$val['id']] = $val['name'];
                $getApplication[$val['id']] = array(
                    'id' => $val['id'],
                    'name' => $val['name'],
                );
            endforeach;
        endif;

        $getVectorApplicationRecord = OrderApplications::where(['is_deleted' => 0, 'type' => 'VectorArt'])->orderBy('sequence_no', 'asc')->select('id', 'name')->get();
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

        $turnaround = OrderTurnaround::select('id', 'text')->where('is_active', 1)->where('is_deleted', 0)->get();

        $inputs = $request->all();
        if ($inputs) {
            /* echo "<pre>";
              print_r($inputs);
              die(); */
            if ($inputs['for'] == "promocode") {
                $validator = Validator::make($inputs, array(
                            "v_code" => 'required',
                            "i_discount" => 'required',
                            "e_is_fixed" => 'required',
                ));

                $attributeNames = array(
                    'v_code' => 'promo code',
                    'i_discount' => 'discount',
                    'e_is_fixed' => 'Promo code type',
                );

                $validator->setAttributeNames($attributeNames);

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                        $status = "1";
                    }
                    //$record = Promocodes::find($id);
                    if (isset($inputs['is_for_all'])) {
                        $old_is_for_all = $record->is_for_all;
                        $record->is_for_all = $inputs['is_for_all'];
                        if ($inputs['is_for_all'] == '0') {
                            $cIds = [];
                            foreach ($inputs['customers'] as $key => $val):
                                $cIds[$key] = trim(strval($hashids->decode($val)[0]));
                            endforeach;
                            $record->customer_id = json_encode($cIds);
                        }else if ($inputs['is_for_all'] == '2' && $old_is_for_all != $inputs['is_for_all']) {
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


                    $aIds = [];
                    if (isset($inputs['i_application_id']) && !empty($inputs['i_application_id']) && in_array("Embroidery", $inputs['order_type'])) {
                        foreach ($inputs['i_application_id'] as $key1 => $aval):
                            $aIds[$key1] = trim(strval($aval));
                        endforeach;
                        $record->i_application_id = json_encode($aIds);
                    } else {
                        $record->i_application_id = null;
                    }

                    $tIds = [];
                    foreach ($inputs['i_turnaround_id'] as $key2 => $tval):
                        $tIds[$key2] = trim(strval($tval));
                    endforeach;
                    $record->i_turnaround_id = json_encode($tIds);

                    $type = [];
                    foreach ($inputs['order_type'] as $key3 => $oval):
                        $type[$key3] = trim(strval($oval));
                    endforeach;
                    $record->order_type = json_encode($type);

                    $record->v_code = trim($inputs['v_code']);
                    $record->v_description = trim($inputs['v_description']);
                    $record->e_is_fixed = trim($inputs['e_is_fixed']);
                    $record->i_discount = trim($inputs['i_discount']);
                    $record->max_discount_amount = ($inputs['max_discount_amount']) ? trim($inputs['max_discount_amount']) : 0;
                    $record->i_min_order_value = trim($inputs['i_min_order_value']) !== '' ? trim($inputs['i_min_order_value']) : null;
                    $record->no_of_orders = trim($inputs['no_of_orders']) !== '' ? trim($inputs['no_of_orders']) : null;
                    $record->d_starts_date = date('Y-m-d', strtotime(trim($inputs['d_starts_date'])));
                    $record->d_expiry_date = trim($inputs['d_expiry_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['d_expiry_date']))) : null;
                    $record->e_status = $status;
                    $record->i_created_by = auth()->guard('admin')->user()->id;

                    if ($record->save()) {
                        Session::flash('success-message', 'Promo Code updated.');
                        return '';
                    }
                }
            } elseif ($inputs['for'] == "sampling") {
                $validator = Validator::make($request->all(), array(
                            "e_is_fixed" => 'required',
                ));
                $attributeNames = array(
                    'e_is_fixed' => 'Promo code type',
                );
                $validator->setAttributeNames($attributeNames);

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                        $status = "1";
                    }
                    if (isset($inputs['is_for_all'])) {
                        $old_is_for_all = $record->is_for_all;
                        $record->is_for_all = $inputs['is_for_all'];
                        if ($inputs['is_for_all'] == '0') {
                            $cIds = [];
                            foreach ($inputs['customers'] as $key => $val):
                                $cIds[$key] = trim(strval($hashids->decode($val)[0]));
                            endforeach;
                            $record->customer_id = json_encode($cIds);
                        }else if ($inputs['is_for_all'] == '2' && $old_is_for_all != $inputs['is_for_all']) {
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
                    $record->v_description = trim($inputs['v_description']);
                    $record->e_is_fixed = trim($inputs['e_is_fixed']);
                    $record->i_discount = trim($inputs['e_is_fixed']) == '2' ? trim($inputs['i_discount']) : null;
                    $record->max_discount_amount = ($inputs['max_discount_amount']) ? trim($inputs['max_discount_amount']) : 0;
                    $record->no_of_orders = trim($inputs['no_of_orders']) !== '' ? trim($inputs['no_of_orders']) : null;
                    $record->d_starts_date = date('Y-m-d', strtotime(trim($inputs['d_starts_date'])));
                    $record->d_expiry_date = trim($inputs['d_expiry_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['d_expiry_date']))) : null;
                    $record->e_status = $status;
                    $record->promocode_type = 'Sampling';
                    $record->i_created_by = auth()->guard('admin')->user()->id;
                    if ($record->save()) {
                        Session::flash('success-message', 'Promo Code updated.');
                        return '';
                    }
                }
            } elseif ($inputs['for'] == "design") {
                $validator = Validator::make($request->all(), array(
                            "e_is_fixed" => 'required',
                ));
                $attributeNames = array(
                    'e_is_fixed' => 'Promo code type',
                );
                $validator->setAttributeNames($attributeNames);

                if ($validator->fails()) {
                    return $validator->errors();
                } else {
                    $status = "0";
                    if (isset($inputs['e_status']) && $inputs['e_status'] != '' && $inputs['e_status'] == "on") {
                        $status = "1";
                    }
                    $record->v_code = trim($inputs['v_code']);
                    $record->v_description = trim($inputs['v_description']);
                    $record->e_is_fixed = trim($inputs['e_is_fixed']);
                    $record->i_discount = trim($inputs['e_is_fixed']) == '2' ? trim($inputs['i_discount']) : null;
                    $record->max_discount_amount = ($inputs['max_discount_amount']) ? trim($inputs['max_discount_amount']) : 0;
                    $record->no_of_orders = trim($inputs['no_of_orders']) !== '' ? trim($inputs['no_of_orders']) : null;
                    $record->d_starts_date = date('Y-m-d', strtotime(trim($inputs['d_starts_date'])));
                    $record->d_expiry_date = trim($inputs['d_expiry_date']) !== '' ? date('Y-m-d', strtotime(trim($inputs['d_expiry_date']))) : null;
                    $record->e_status = $status;
                    $record->promocode_type = 'Design';
                    $record->i_created_by = auth()->guard('admin')->user()->id;
                    if ($record->save()) {
                        Session::flash('success-message', 'Promo Code updated.');
                        return '';
                    }
                }
            }
        } else {
            return View('admin.promocodes.edit', array('title' => 'Edit Promo Code', 'record' => $record, 'id' => $hashids->encode($record->id), 'customers' => $customers, 'samplingcustomer' => $samplingcustomer, 'applications' => $applications, 'turnaround' => $turnaround, 'cutomer_ids' => json_encode($cutomer_ids)));
        }
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = Promocodes::find($id);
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
        $record = Promocodes::find($id);

        if ($record) {
            $record->e_status = $data['e_status'];
            if ($record->save()) {
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function changeExpiryDate(Request $request, $id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();
        $record = Promocodes::find($id);
        if ($record) {
            $record->d_expiry_date = date('Y-m-d', strtotime(trim($data['date'])));
            $record->e_status = $data['e_status'];
            if ($record->save()) {
                return 'TRUE';
            }
        }
        return 'FALSE';
    }

    public function getPromocodeCustomers(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        if ($request->type == "customers") {
            $message = Promocodes::where('id', $id)->select('customer_id')->first();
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
        } elseif ($request->type == "turnaround") {
            $message = Promocodes::where('id', $id)->select('i_turnaround_id')->first();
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
        } elseif ($request->type == "applications") {
            $message = Promocodes::where('id', $id)->select('i_application_id')->first();
            $appName = '';
            $customerIdsCount = 0;
            if ($message) {
                if ($message->i_application_id != '') {
                    $orderOptions = $this->getAllApplication();
                    $applications = json_decode($message->i_application_id, true);
                    foreach ($applications as $Akey => $Aval):
                        $br = ($Akey > 0 || last($applications) != $Akey) ? '</br>' : '';
                        $appName .= ($Akey + 1) . '. ' . $orderOptions[$Aval] . $br;
                    endforeach;
                }
                return $appName;
            }
        }
        return 'FALSE';
    }

    public function getPromocodeUsed($id, $type, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $data = $request->all();

        $sortColumn = array('customers.v_cust_id', 'orders.v_order_id', '', '', '');

        $query = new Promocodes;
        $query = $query->where('promocodes.id', $id)->where('promocode_type', $type);
        if ($type == 'Promocode') {
            $query = $query->join('orders', 'orders.i_promocode_id', '=', 'promocodes.id');
            $query = $query->select('customers.v_cust_id', 'orders.id', 'customers.id as customer_id', 'orders.v_order_id', 'd_total_price', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost))" . ') as total_cost'), DB::raw('CONCAT("$", "", (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount)) ) as total_discount'));
        } else if ($type == 'Sampling') {
            $query = $query->join('orders', 'orders.i_promocode_sampling_id', '=', 'promocodes.id');
            $query = $query->select('customers.v_cust_id', 'orders.id', 'customers.id as customer_id', 'orders.v_order_id', 'd_total_price', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost))" . ') as total_cost'), DB::raw('CONCAT("$", "", (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount)) ) as total_discount'));
        } else if ($type == 'Design') {
            $query = $query->join('orders', 'orders.i_promocode_design_id', '=', 'promocodes.id')->join('order_detail', 'order_detail.i_order_id', '=', 'orders.id');
            $query = $query->select('customers.v_cust_id', 'orders.id', 'customers.id as customer_id', 'orders.v_order_id', 'd_total_price', 'd_discount_amount', 'promocodes.v_code', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost))" . ') as total_cost'), DB::raw('CONCAT("$", "", (IF(orders.d_discount_amount IS NULL, 0, orders.d_discount_amount)) ) as total_discount'), 'order_detail.design_order_detail');
        }
        $query = $query->join('customers', 'orders.i_customer_id', '=', 'customers.id');
        // $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id);
        $query = $query->groupBy('orders.id');

        $promocodes = $query->count();

        $rec_per_page = REC_PER_PAGE;
        $paginate = $query->paginate($rec_per_page);
        $arrPromocodes = $paginate->toArray();

        $pdata = array();
        foreach ($arrPromocodes['data'] as $key => $val) {
            $index = 0;
            $pdata[$key][$index++] = '<a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($val['customer_id']) . '">' . $val['v_cust_id'] . '</a>';
            $pdata[$key][$index++] = '<a href="' . ADMIN_URL . 'order/detail/' . $hashids->encode($val['id']) . '">' . $val['v_order_id'] . '</a>';
            if ($type == 'Design') {
                $count_coupen_code = substr_count($val['design_order_detail'], '"coupon_code":"' . $val['v_code'] . '"');
                $total_design_discount = '<span class="float-left">$' . $val['d_discount_amount'] . '</span>';
                $pdata[$key][$index++] = isset($count_coupen_code) ? $count_coupen_code : $promocodes;
            }
            $pdata[$key][$index++] = $val['total_cost'];
            $pdata[$key][$index++] = isset($count_coupen_code) && $count_coupen_code > 1 ? $total_design_discount : '<span class="float-left">' . $val['total_discount'] . '</span>';
        }

        $return_data['data'] = $pdata;
        $return_data['recordsTotal'] = $arrPromocodes['total'];
        $return_data['recordsFiltered'] = $arrPromocodes['total'];
        $return_data['data_array'] = $arrPromocodes['data'];
        return $return_data;
    }

    public function getPromocodeTotal(Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($request->id)[0];
        $type = $request->type;
        $data = $request->all();

        // $sortColumn = array('customers.v_cust_id', 'orders.v_order_id', '', '', '');

        $query = new Promocodes;
        $query = $query->where('promocodes.id', $id)->where('promocode_type', $type);
        if ($type == 'Promocode') {
            $query = $query->join('orders', 'orders.i_promocode_id', '=', 'promocodes.id');
            $query = $query->select('customers.v_cust_id', 'orders.v_order_id', 'd_total_price', 'd_discount_amount', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost))" . ') as total_cost'));
        } else if ($type == 'Sampling') {
            $query = $query->join('orders', 'orders.i_promocode_sampling_id', '=', 'promocodes.id');
            $query = $query->select('customers.v_cust_id', 'orders.v_order_id', 'd_discount_amount', 'd_total_price', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost))" . ') as total_cost'));
        } else if ($type == 'Design') {
            $query = $query->join('orders', 'orders.i_promocode_design_id', '=', 'promocodes.id')->join('order_detail', 'order_detail.i_order_id', '=', 'orders.id');
            $query = $query->select('customers.v_cust_id', 'orders.v_order_id', 'd_total_price', 'd_discount_amount', 'promocodes.v_code', 'order_detail.design_order_detail', DB::raw('CONCAT("$", "", ' . "d_total_price + (IF(orders.d_additional_cost IS NULL, 0, orders.d_additional_cost))" . ') as total_cost'));
        }
        $query = $query->join('customers', 'orders.i_customer_id', '=', 'customers.id');
        // $query = $query->where('orders.i_customer_id', auth()->guard('web')->user()->id);
        $query = $query->groupBy('orders.id');

        $promocodes = $query->count();

        // $rec_per_page = REC_PER_PAGE;
        // $paginate = $query->paginate($rec_per_page);
        $arrPromocodes = $query->get()->toArray();

        $pdata = array();
        $index = 0;
        $total_discount = 0;
        foreach ($arrPromocodes as $key => $val) {
            if ($type == 'Design') {
                $count_coupen_code = substr_count($val['design_order_detail'], '"coupon_code":"' . $val['v_code'] . '"');
                $total_design_discount = '$' . $val['d_discount_amount'];
                $index = $index + $count_coupen_code;
            } else {
                $index = $index + 1;
            }
            $total_discount = $val['d_discount_amount'] + $total_discount;
        }
        // $return_data['data'] = $pdata;
        $first_promocode = Promocodes::where('promocodes.id', $id)->where('promocode_type', $type)->first();
        $return_data['promocodesUsed'] = $index;
        $return_data['totalDiscount'] = $total_discount;
        $return_data['PromocodeName'] = $first_promocode->v_code;
        // $return_data['data_array'] = $arrPromocodes['data'];
        return $return_data;
    }
    

}
