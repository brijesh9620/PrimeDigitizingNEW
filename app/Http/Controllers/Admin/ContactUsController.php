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
    Config,
    DB;
use App\Jobs\SendEmailJob;
use App\Models\ContactUs;
use App\Models\Customers;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Route;
use Hashids\Hashids;
use Illuminate\Support\Facades\Storage;
use App\Models\AllowedIps;
use Stevebauman\Location\Facades\Location;
use Org_Heigl\Ghostscript\Ghostscript;
use imagick;
use Montesjmm\ResizeAndWatermark\ResizeAndWatermark;

class ContactUsController extends BaseController {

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
        $user = Auth::guard('admin')->user();
        return View('admin.contact_us.index', array('title' => 'Contact Us'));
    }

    public function anyListAjax(Request $request) {
        $hashids = new Hashids();
        $data = $request->all();
        $user = Auth::guard('admin')->user();
        if ($data) {
            $sortColumn = array('id', 'v_name', 'v_email', 'v_phone', 'v_company_name', 't_message', 'ip', 'created_at');
            $query = new ContactUs;

            if (isset($data['search']['value']) && $data['search']['value'] != '') {
                $query = $query->where('v_name', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('t_message', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_email', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_phone', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('ip', 'LIKE', '%' . $data['search']['value'] . '%')->orWhere('v_company_name', 'LIKE', '%' . $data['search']['value'] . '%');
            }

            if (isset($data['v_name']) && $data['v_name'] != '') {
                $query = $query->where('v_name', 'LIKE', '%' . trim($data['v_name']) . '%');
            }
            if (isset($data['t_message']) && $data['t_message'] != '') {
                $query = $query->where('t_message', 'LIKE', '%' . trim($data['t_message']) . '%');
            }
            if (isset($data['v_email']) && $data['v_email'] != '') {
                $query = $query->where('v_email', 'LIKE', '%' . trim($data['v_email']) . '%');
            }
            if (isset($data['v_phone']) && $data['v_phone'] != '') {
                $query = $query->where('v_phone', 'LIKE', '%' . trim($data['v_phone']) . '%');
            }
            if (isset($data['v_company_name']) && $data['v_company_name'] != '') {
                $query = $query->where('v_company_name', 'LIKE', '%' . trim($data['v_company_name']) . '%');
            }

            if (isset($data['from_created_at']) && $data['from_created_at'] != "") {
                $data['from_created_at'] = str_replace('/', '-', $data['from_created_at']);
                $data['from_created_at'] = Carbon::createFromFormat('d-m-Y', $data['from_created_at'])->format('Y-m-d 00:00:00');
                $query = $query->where('created_at', '>=', $data['from_created_at']);
            }
            if (isset($data['to_created_at']) && $data['to_created_at'] != "") {
                $data['to_created_at'] = str_replace('/', '-', $data['to_created_at']);
                $data['to_created_at'] = Carbon::createFromFormat('d-m-Y', $data['to_created_at'])->format('Y-m-d 23:59:59');
                $query = $query->where('created_at', '<=', $data['to_created_at']);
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
                $query = $query->orderBy('contact_us.updated_at', 'desc');
            }

            $result = $query->paginate($rec_per_page);
            $arrResult = $result->toArray();
            $data = array();

            if (!isset($request->start)) {
                $index_id = 0;
            } else {
                $index_id = $request->start;
            }
            $contactIds = [];
            foreach ($arrResult['data'] as $key => $val) {
                if ($val['e_read'] == '0') {
                    $contactIds[] = $val['id'];
                }
                $index = 0;
                $data[$key][$index++] = ++$index_id;
                $customer = Customers::where('v_email', $val['v_email'])->first();
                if ($customer) {
                    $data[$key][$index++] = $val['v_name'] . '<br>' . '<span class="row-type"><a href="' . ADMIN_URL . 'customer/view/' . $hashids->encode($customer->id) . '">' . $customer->v_cust_id . '</a></span>';
                } else {
                    $data[$key][$index++] = $val['v_name'];
                }
                $data[$key][$index++] = $val['v_email'];
                $data[$key][$index++] = ($val['v_phone'] != '' && $val['v_phone'] != null) ? $val['v_phone'] : '';
                $data[$key][$index++] = ($val['v_company_name'] != '' && $val['v_company_name'] != null) ? $val['v_company_name'] : '';
                $message = utf8_encode($val['t_message']);
//                $message = $val['t_message'];
                $message = mb_convert_encoding($message, 'UTF-8', 'auto');
//                $data[$key][$index++] = ($message != '' && $message != null ) ? ((strlen($message) > 100) ? strip_tags(substr(nl2br($message), 0, 100)) . ' <a class="read-more-show hide_content" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal"  style="color: #007bff;">View more</a>' : substr(nl2br($message), 0, 100)) : '';
                $data[$key][$index++] = ($message != '' && $message != null ) ? ((strlen($message) > 100) ? substr(nl2br($message), 0, 100) . ' <a class="read-more-show hide_content" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal"  style="color: #007bff;">View more</a>' : substr(nl2br($message), 0, 100)) : '';
//                $data[$key][$index++] = ($val['t_message'] != '' && $val['t_message'] != null ) ? ((strlen($val['t_message']) > 100) ? substr(nl2br($val['t_message']), 0, 100) . ' <a class="read-more-show hide_content" data-id="' . $hashids->encode($val['id']) . '" href="javascript:;" data-toggle="modal"  style="color: #007bff;">View more</a>' : substr(nl2br($val['t_message']), 0, 100)) : '';
                $data[$key][$index++] = $val['ip'];
                $data[$key][$index++] = $val1['created_at'] = ($val['created_at'] != '' && $val['created_at'] != null) ? date('d-m-Y H:i A', strtotime($val['created_at'])) : '';
                $action = '';
                if (auth()->guard('admin')->user()->e_user_type != 'Support') {
                    $action = '<div class="actions">';
                    $button_name = '<i class="fa fa-mail-reply"></i> Reply';
                    if ($val['t_reply_content'] != '') {
                        $button_name = '<i class="fa fa-eye"></i> View Reply';
                    }
                    $action .= '<a href="javascript:;" rel="' . $hashids->encode($val['id']) . '" delete-url="' . ADMIN_URL . 'contact_us/delete/' . $hashids->encode($val['id']) . '" class="btn btn-sm btn-outline-primary delete_contact_us" title="Delete"><i class="fa fa-times"></i> Delete </a>';
                    $action .= '<a href="javascript:;" id="reply_message" edit-url="' . ADMIN_URL . 'contact_us/reply/' . $hashids->encode($val['id']) . '" rel="' . $hashids->encode($val['id']) . '" class="btn btn-sm blue-hoki btn-outline-primary " title="Reply">' . $button_name . '</a>';
                    if ($val['is_blocked'] == 0 && $val['ip'] != null) {
                        $action .= '<a href="javascript:;" id="block_contact_ip" data-url="' . ADMIN_URL . 'contact_us/block_ip/' . $val['ip'] . '/' . $hashids->encode($val['id']) . '" class="btn btn-sm blue-hoki btn-outline-primary block_contact_ip" title="Block"><i class="fa fa-ban"></i> Block IP</a>';
                    }
                    $action .= '</div>';
                }
                $data[$key][$index++] = $action;
                if ($contactIds) {
                    ContactUs::whereIn('id', $contactIds)->update(['e_read' => '1']);
                }
            }

            $return_data['data'] = $data;
            $return_data['recordsTotal'] = $arrResult['total'];
            $return_data['recordsFiltered'] = $arrResult['total'];
            $return_data['data_array'] = $arrResult['data'];
            return $return_data;
        }
    }

    public function anyReply($id, Request $request) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $contact = ContactUs::find($id);
        if (empty($contact)) {
            return redirect(ADMIN_URL . 'contact_us');
        }

        $inputs = $request->all();
        if ($inputs) {
            // $sendEmailData['email'] = $contact->v_email;
            // $sendEmailData['from'] = CONTACT_EMAIL_ID;
            // $sendEmailData['from_name'] = SITE_NAME;
            // $sendEmailData['subject'] = trim($inputs['v_subject']);
            // $replyContent = nl2br($inputs['v_reply_content']);
            // $replyContent .= '<br /><br /> --------------------------------------------------------------------------------------------- <br /><br /><b>Replied on your below message:</b> <br /><br />';
            // $replyContent .= nl2br($contact->t_message);
            // $sendEmailData['strTemplate'] = $replyContent;
            // $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
            // dispatch($sendEmail);
            // Contact reply save to database
            $contact->v_subject = trim($inputs['v_subject']);
            $contact->t_reply_content = $inputs['v_reply_content'];
            $v_image = [];
            $v_image_name = [];
            $v_email_image = [];
            if ($request->has('v_application_images')) {
                $count = 0;
                $files = $request->file('v_application_images');
                $s3 = $this->getS3Client();
                $bucket = $this->getS3Bucket();
                $publics3 = $this->getPublicS3Client();
                $publicbucket = $this->getPublicS3Bucket();
                $mimeType = '';
                foreach ($files as $index => $file) {
                    $fileName = microtime() . '.' . $file->getClientOriginalExtension();
                    $TempFileNames = $file->getClientOriginalName();
                    $filePath = CONTACTUS_PATH;
                    $files_name = CONTACTUS_PATH . $fileName;
                    $request_status = $s3->putObject([
                        'Bucket' => $bucket,
                        'Key' => $filePath . $fileName,
                        'SourceFile' => $file,
                        'ContentType' => $file->getMimeType(),
                        'ACL' => ACL_VISIBILITY,
                        'CacheControl' => CACHE_CONTROL,
                    ]);
                    $count++;
                    $file->storeAs('', $contact->id . '-' . $count . '.' . $file->getClientOriginalExtension());
                    $v_email_image[] = array(
                        'filePath' => storage_path() . '/app/' . $contact->id . '-' . $count . '.' . $file->getClientOriginalExtension(),
                        'filename' => $fileName
                    );
                    if ($request_status) {
                        $v_image[] = $fileName;
                        $v_image_name[] = $TempFileNames;
                    }

                    $file_ext = $file->getClientOriginalExtension();
                    if (strtolower($file_ext) == 'jpeg' || strtolower($file_ext) == 'jpg' || strtolower($file_ext) == 'png') {
                        $resizer = new ResizeAndWatermark;
                        $filename = $file->getClientOriginalName();
                        $picture = $resizer->store($file);
                        $pic_url = $picture->url('medium');
                        $resize_url = str_replace(SITE_URL, public_path() . '/', $pic_url);

                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                        $filePath = CONTACTUS_PATH;
                        $files_resized_name[] = $fileName;
                        $request_status = $publics3->putObject([
                            'Bucket' => $publicbucket,
                            'Key' => $filePath . $fileName,
                            'SourceFile' => $resize_url,
                            'ContentType' => $mimeType,
                            'ACL' => PUBLIC_ACL_VISIBILITY,
                            'CacheControl' => CACHE_CONTROL,
                        ]);
                        //unlink($resize_url);

                        gc_collect_cycles();
                        unlink($resize_url);
                        $private_pic_url = str_replace(SITE_URL . 'uploads', base_path() . '/private-uploads/', $pic_url);
                        $private_pic_url = str_replace('medium', 'orig', $private_pic_url);
                        gc_collect_cycles();
                        unlink($private_pic_url);
                    } else {
                        $fileName = md5(uniqid(rand(), true) . microtime()) . '.' . $file->getClientOriginalExtension();
                        $filePath = CONTACTUS_PATH;
                        $files_resized_name[] = $fileName;
                    }
                }
                $contact->t_reply_attachment = json_encode($v_image, JSON_INVALID_UTF8_SUBSTITUTE);
                $contact->t_reply_attachment_name = json_encode($v_image_name, JSON_INVALID_UTF8_SUBSTITUTE);
                $contact->t_reply_attachment_resize = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;
            }

            if ($contact->save()) {
                $siteSettings = \App\Models\SiteSettings::first();
                if (isset($siteSettings->is_email_active) && $siteSettings->is_email_active == '1') {
                    $mgClient = $this->getMailgunClient();
                    $domain = $this->getMailgunDomain();
                    $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    $sendDetails = array(
                        'from' => SITE_NAME . ' ' . SUPPORT_EMAIL_ID,
                        'to' => $contact->v_email,
                        'subject' => trim($inputs['v_subject']),
                        'o:testmode' => $mode,
                        'template' => CONTACT_US_REPLAY,
                        'v:REPLAY_MESSAGE' => nl2br($inputs['v_reply_content']),
                        'v:USER_MESSAGE' => nl2br($contact->t_message),
                    );
                    if (isset($v_email_image) && !empty($v_email_image)) {
                        $sendDetails['attachment'] = $v_email_image;
                    }
                    $result = $mgClient->messages()->send($domain, $sendDetails);
                }
                if ($request->has('v_application_images')) {
                    $count = 0;
                    foreach ($files as $index => $file) {
                        $count++;
                        unlink(storage_path() . '/app/' . $contact->id . '-' . $count . '.' . $file->getClientOriginalExtension());
                    }
                }
                Session::flash('success-message', 'Reply send successfully.');
                return '';
            }
        }
        return View('admin.contact_us.reply-ajax', array('title' => 'Reply ContactUs Email', 'contact' => $contact, 'id' => $hashids->encode($contact->id)))->render();
    }

    public function anyExportToCsv() {
        $data = Input::all();
        $time = date('Y_m_d_h_i_A');
        $sortColumn = array('v_name', 'v_email', 'v_phone', 't_message', 'created_at');
        $query = new ContactUs;

        if (isset($data['v_name']) && $data['v_name'] != '') {
            $query = $query->where('v_name', 'LIKE', '%' . trim($data['v_name']) . '%');
        }
        if (isset($data['t_message']) && $data['t_message'] != '') {
            $query = $query->where('t_message', 'LIKE', '%' . trim($data['t_message']) . '%');
        }
        if (isset($data['v_email']) && $data['v_email'] != '') {
            $query = $query->where('v_email', 'LIKE', '%' . trim($data['v_email']) . '%');
        }
        if (isset($data['v_phone']) && $data['v_phone'] != '') {
            $query = $query->where('v_phone', 'LIKE', '%' . trim($data['v_phone']) . '%');
        }

        if (isset($data['from_created_at']) && $data['from_created_at'] != "") {
            $data['from_created_at'] = str_replace('/', '-', $data['from_created_at']);
            $data['from_created_at'] = Carbon::createFromFormat('d-m-Y', $data['from_created_at'])->format('Y-m-d 00:00:00');
            $query = $query->where('created_at', '>=', $data['from_created_at']);
        }
        if (isset($data['to_created_at']) && $data['to_created_at'] != "") {
            $data['to_created_at'] = str_replace('/', '-', $data['to_created_at']);
            $data['to_created_at'] = Carbon::createFromFormat('d-m-Y', $data['to_created_at'])->format('Y-m-d 23:59:59');
            $query = $query->where('created_at', '<=', $data['to_created_at']);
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
            $query = $query->orderBy('contact_us.updated_at', 'desc');
        }

        $arrResult = $query->get()->toArray();

        if (count($arrResult) > 0) {
            $field = array();
            $field['id'] = 'ID';
            $field['v_name'] = 'Name';
            $field['v_email'] = 'Email';
            $field['v_phone'] = 'Phone No.';
            $field['t_message'] = 'Message';
            $field['created_at'] = 'Created Date';
            $field['updated_at'] = 'Updated Date';

            Excel::create('Contact_Us_' . $time, function ($excel) use ($arrResult, $field) {
                $excel->sheet('Contact_Us_', function ($sheet) use ($arrResult, $field) {
                    $sheet->setOrientation('landscape');
                    $sheet->setHeight(1, 30);
                    $sheet->mergeCells('A1:G1');
                    $sheet->setWidth(array('A' => 10, 'B' => 30, 'C' => 20, 'D' => 20, 'E' => 30, 'F' => 30, 'G' => 30));

                    $sheet->cells('A1:G1', function ($cell) {
                        $cell->setAlignment('center');
                        $cell->setValignment('middle');
                        $cell->setFontSize('20');
                        $cell->setFontWeight('bold');
                    });
                    $sheet->row(1, array('Who Are You List'));
                    $sheet->cells('A2:G2', function ($cell) {
                        $cell->setAlignment('center');
                        $cell->setValignment('middle');
                        $cell->setFontSize('12');
                        $cell->setFontWeight('bold');
                    });
                    $sheet->row(2, $field);
                    $intCount = 3;
                    $srNo = 1;

                    foreach ($arrResult as $index => $val) {
                        $val1 = array();
                        $val1['id'] = $val['id'];
                        $val1['v_name'] = $val['v_name'];
                        $val1['v_email'] = $val['v_email'];
                        $val1['v_phone'] = ($val['v_phone'] != '' && $val['v_phone'] != null) ? $val['v_phone'] : '';
                        $val1['t_message'] = ($val['t_message'] != '' && $val['t_message'] != null) ? nl2br($val['t_message']) : '';
                        $val1['created_at'] = date('d/m/Y H:s:i', strtotime($val['created_at']));
                        $val1['updated_at'] = ($val['updated_at'] != '' && $val['updated_at'] != null) ? date('d/m/Y H:s:i', strtotime($val['updated_at'])) : '';
                        $sheet->row($intCount, $val1);
                        $intCount++;
                        $srNo++;
                    }
                });
            })->export('csv');
        }
    }

    public function anyExportToExcel() {
        $data = Input::all();
        $time = date('Y_m_d_h_i_A');
        $sortColumn = array('v_name', 'v_email', 'v_phone', 't_message', 'created_at');
        $query = new ContactUs;

        if (isset($data['v_name']) && $data['v_name'] != '') {
            $query = $query->where('v_name', 'LIKE', '%' . trim($data['v_name']) . '%');
        }
        if (isset($data['t_message']) && $data['t_message'] != '') {
            $query = $query->where('t_message', 'LIKE', '%' . trim($data['t_message']) . '%');
        }
        if (isset($data['v_email']) && $data['v_email'] != '') {
            $query = $query->where('v_email', 'LIKE', '%' . trim($data['v_email']) . '%');
        }
        if (isset($data['v_phone']) && $data['v_phone'] != '') {
            $query = $query->where('v_phone', 'LIKE', '%' . trim($data['v_phone']) . '%');
        }

        if (isset($data['from_created_at']) && $data['from_created_at'] != "") {
            $data['from_created_at'] = str_replace('/', '-', $data['from_created_at']);
            $data['from_created_at'] = Carbon::createFromFormat('d-m-Y', $data['from_created_at'])->format('Y-m-d 00:00:00');
            $query = $query->where('created_at', '>=', $data['from_created_at']);
        }
        if (isset($data['to_created_at']) && $data['to_created_at'] != "") {
            $data['to_created_at'] = str_replace('/', '-', $data['to_created_at']);
            $data['to_created_at'] = Carbon::createFromFormat('d-m-Y', $data['to_created_at'])->format('Y-m-d 23:59:59');
            $query = $query->where('created_at', '<=', $data['to_created_at']);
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
            $query = $query->orderBy('contact_us.updated_at', 'desc');
        }

        $arrResult = $query->get()->toArray();

        if (count($arrResult) > 0) {
            $field = array();
            $field['id'] = 'ID';
            $field['v_name'] = 'Name';
            $field['v_email'] = 'Email';
            $field['v_phone'] = 'Phone No.';
            $field['t_message'] = 'Message';
            $field['created_at'] = 'Created Date';
            $field['updated_at'] = 'Updated Date';

            Excel::create('Contact_Us_' . $time, function ($excel) use ($arrResult, $field) {
                $excel->sheet('Contact_Us_', function ($sheet) use ($arrResult, $field) {
                    $sheet->setOrientation('landscape');
                    $sheet->setHeight(1, 30);
                    $sheet->mergeCells('A1:G1');
                    $sheet->setWidth(array('A' => 10, 'B' => 30, 'C' => 20, 'D' => 20, 'E' => 30, 'F' => 30, 'G' => 30));

                    $sheet->cells('A1:G1', function ($cell) {
                        $cell->setAlignment('center');
                        $cell->setValignment('middle');
                        $cell->setFontSize('20');
                        $cell->setFontWeight('bold');
                    });
                    $sheet->row(1, array('Who Are You List'));
                    $sheet->cells('A2:G2', function ($cell) {
                        $cell->setAlignment('center');
                        $cell->setValignment('middle');
                        $cell->setFontSize('12');
                        $cell->setFontWeight('bold');
                    });
                    $sheet->row(2, $field);
                    $intCount = 3;
                    $srNo = 1;

                    foreach ($arrResult as $index => $val) {
                        $val1 = array();
                        $val1['id'] = $val['id'];
                        $val1['v_name'] = $val['v_name'];
                        $val1['v_email'] = $val['v_email'];
                        $val1['v_phone'] = ($val['v_phone'] != '' && $val['v_phone'] != null) ? $val['v_phone'] : '';
                        $val1['t_message'] = ($val['t_message'] != '' && $val['t_message'] != null) ? nl2br($val['t_message']) : '';
                        $val1['created_at'] = date('d/m/Y H:s:i', strtotime($val['created_at']));
                        $val1['updated_at'] = ($val['updated_at'] != '' && $val['updated_at'] != null) ? date('d/m/Y H:s:i', strtotime($val['updated_at'])) : '';
                        $sheet->row($intCount, $val1);
                        $intCount++;
                        $srNo++;
                    }
                });
            })->export('xls');
        }
    }

    public function getMessage(Request $req) {
        $hashids = new Hashids();
        $id = $hashids->decode($req->id)[0];
        $contact_message['records'] = ContactUs::where('id', $id)->select('t_message', 't_reply_content')->first();
        $contact = ContactUs::where('id', $id)->first();
        $attachment_html = '';
        $v_image = [];
        if (isset($contact->attachment_file) && $contact->attachment_file != '') {
            $v_image = json_decode($contact->attachment_file);
            $v_image_name = json_decode($contact->attachment_file_name);
            if (json_last_error() !== 0) {
                $v_image[] = $contact->attachment_file;
                $v_image_name[] = $contact->attachment_file_name;
            }
        }
        if (isset($v_image) && !empty($v_image)) {
            $attachment_html .= '<div id="v_edit_image_preview">';
            $attachment_html .= '<strong>Attachment:</strong>';
            foreach ($v_image as $index => $image) {
                if (Storage::disk('s3')->exists(CONTACTUS_PATH . $image)) {
                    $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'contact_us');
                    $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                    $fileName = 'attchment_' . ($index + 1) . '.' . $file_ext;
                    $download_url = SITE_URL . 'get-image-contact-us/' . $image . '/' . $v_image_name[$index];
                    $attachment_html .= '<div class="att-img-preview margin-top-5"><img src="' . $generate_url . '" style="display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;max-width: 40px;"><span class="attach-img-name ml-1"><a href="' . $download_url . '" download="' . $v_image_name[$index] . '" class="margin-right-10">' . $v_image_name[$index] . '</a></span></div>';
                }
            }
            $attachment_html .= '</div>';
        }
        // $reply_attachment = [];
        // if (isset($contact->t_reply_attachment) && $contact->t_reply_attachment != '') {
        //     $reply_attachment = json_decode($contact->t_reply_attachment);
        //     $reply_attachment_name = json_decode($contact->t_reply_attachment_name);
        //     if (json_last_error() !== 0) {
        //         $reply_attachment[] = $contact->t_reply_attachment;
        //         $reply_attachment_name[] = $contact->t_reply_attachment_name;
        //     }
        // }
        // if(isset($reply_attachment) && !empty($reply_attachment)){
        //     $attachment_html .= '<div id="v_edit_image_preview">';
        //     $attachment_html .= '<strong>Reply Attachment:</strong>';
        //     foreach($reply_attachment as $index => $image){
        //         if(Storage::disk('s3')->exists(CONTACTUS_PATH . $image)){
        //             $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'contact_us');
        //             $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        //             $fileName = 'attchment_' .($index + 1).'.'.$file_ext;
        //             $download_url = SITE_URL . 'get-image-contact-us/' . $image . '/' . $reply_attachment_name[$index];
        //             $attachment_html .= '<div class="att-img-preview margin-top-5"><img src="'.$generate_url.'" style="display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;max-width: 40px;"><span class="attach-img-name ml-1"><a href="'. $download_url .'" download="'.$reply_attachment_name[$index].'" class="margin-right-10">'.$reply_attachment_name[$index].'</a></span></div>';
        //             }
        //     }
        //     $attachment_html .= '</div>';
        // }
        $contact_message['attachment_html'] = $attachment_html;
        if ($contact_message) {
            return $contact_message;
        }
        return 'FALSE';
    }

    public function anyDelete($id) {
        $hashids = new Hashids();
        $id = $hashids->decode($id)[0];
        $record = ContactUs::find($id);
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

    public function block_contact_ip($ip, $id) {
        $locations = new \Stevebauman\Location\Location();
        $hashids = new Hashids();
        //$location = \Location::get($ip);
        $location = $locations->get($ip);
        //pr($location,1);
        $AllowIp = AllowedIps::where('ip', $ip)->first();
        $id = $hashids->decode($id)[0];
        $contact = ContactUs::find($id);
        if (!empty($contact)) {
            $contact->is_blocked = 1;
            $contact->save();
            if (empty($AllowIp)) {
                $AllowNewIp = new AllowedIps();
                $AllowNewIp->ip = $ip;
                $AllowNewIp->city = isset($location->cityName) ? $location->cityName : '';
                $AllowNewIp->country = isset($location->countryCode) ? $location->countryCode : '';
                $AllowNewIp->is_allowed = 2;
                $AllowNewIp->created_at = date("Y-m-d H:i:s");
                $AllowNewIp->e_read = '0';
                $AllowNewIp->save();
                event(new \App\Events\SendMessage('RequestIp'));
                return 'TRUE';
            } else {
                $AllowIp->is_allowed = 2;
                $AllowIp->save();
                return 'TRUE';
            }
        } else {
            return 'FALSE';
        }
    }

    public function testContactIpLocation($ip = '') {
        $location = new \Stevebauman\Location\Location();
        if ($ip != '') {
            $location1 = $location->get($ip);
            echo $ip . "<br>";
            pr($location1, 1);
        } else {
            $ip = $this->getClientIPaddress();
            $location1 = $location->get($ip);
            echo $ip . "<br>";
            pr($location1, 1);
        }
    }
}

?>
