<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactUs;
use App\Models\Customers;
use App\Models\Cms;
use App\Models\EmailTemplate;
use Carbon\Carbon;
use App\Jobs\SendEmailJob;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Input;
use Hash,
    Mail,
    Session,
    Redirect,
    Auth,
    Validator,
    DB,
    Config;
use Illuminate\Http\File;
use Spatie\PdfToImage\Exceptions\InvalidFormat;
use Spatie\PdfToImage\Exceptions\PageDoesNotExist;
use Spatie\PdfToImage\Exceptions\PdfDoesNotExist;
use Org_Heigl\Ghostscript\Ghostscript;
use imagick;
use PDF;
use Montesjmm\ResizeAndWatermark\ResizeAndWatermark;

class ContactController extends Controller {

    public function index(Request $request) {
        $cmsData = Cms::where('id', 4)->first();

        return view('contact', array('title' => $cmsData->v_title, 'meta_title' => $cmsData->v_meta_title, 'meta_description' => $cmsData->v_meta_description, 'meta_keywords' => $cmsData->v_meta_keywords, 'cmsData' => $cmsData));
    }

    public function contactForm(Request $request) {
        $data = Input::all();
        if (!empty($data)) {
            if (!auth()->guard('web')->check()) {
                $validator = Validator::make($data, [
                            "v_name" => 'required',
                            "v_email" => 'required',
                            "t_message" => 'required',
                            'g-recaptcha-response' => 'required|recaptcha'
                ]);
            } else {
                $validator = Validator::make($data, [
                            "t_message" => 'required',
                            'g-recaptcha-response' => 'required|recaptcha'
                ]);
            }

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput($data);
            } else {
                $contact = new ContactUs;
                if (!auth()->guard('web')->check()) {
                    $userData = Customers::where('v_email', $data['v_email'])->first();
                    $userDetail = [];
                    if ($userData) {
                        $contact->v_name = trim($userData->v_firstname . ' ' . $userData->v_lastname);
                        $contact->v_email = trim($userData->v_email);
                        $contact->v_phone = (($userData->v_phone == '') ? ((isset($data['v_phone']) && $data['v_phone'] != '') ? trim($data['v_phone']) : null) : $userData->v_phone);
                        $contact->v_company_name = (($userData->v_company_name == '') ? ((isset($data['v_company_name']) && $data['v_company_name'] != '') ? trim($data['v_company_name']) : null) : $userData->v_company_name);
                        $userDetail['fullname'] = trim($data['v_name']);
                        $userDetail['v_email'] = trim($data['v_email']);
                        $userDetail['v_phone'] = (isset($data['v_phone']) && $data['v_phone'] != '') ? trim($data['v_phone']) : null;
                        $userDetail['v_company_name'] = (isset($data['v_company_name']) && $data['v_company_name'] != '') ? trim($data['v_company_name']) : null;
                        $contact->user_detail = json_encode($userDetail);
                    } else {
                        $contact->v_name = trim($data['v_name']);
                        $contact->v_email = trim($data['v_email']);
                        $contact->v_phone = (isset($data['v_phone']) && $data['v_phone'] != '') ? trim($data['v_phone']) : null;
                        $contact->v_company_name = (isset($data['v_company_name']) && $data['v_company_name'] != '') ? trim($data['v_company_name']) : null;
                    }
                } else {
                    $contact->v_name = trim(auth()->guard('web')->user()->v_firstname . ' ' . auth()->guard('web')->user()->v_lastname);
                    $contact->v_email = trim(auth()->guard('web')->user()->v_email);
                    $contact->v_phone = (isset(auth()->guard('web')->user()->v_phone) && auth()->guard('web')->user()->v_phone != '') ? trim(auth()->guard('web')->user()->v_phone) : null;
                    $contact->v_company_name = (isset(auth()->guard('web')->user()->v_company_name) && auth()->guard('web')->user()->v_company_name != '') ? trim(auth()->guard('web')->user()->v_company_name) : null;
                }
                /* if(isset($data['attach_file']) && $data['attach_file'] != '') {
                  $image = $data['attach_file'];
                  $s3 = $this->getS3Client();
                  $bucket = $this->getS3Bucket();
                  $fileName = time() . '.' . $image->getClientOriginalExtension();
                  $filePath = CONTACTUS_PATH;
                  $files_name = CONTACTUS_PATH . $fileName;
                  $request_status = $s3->putObject([
                  'Bucket' => $bucket,
                  'Key' => $filePath.$fileName,
                  'SourceFile' => $image,
                  'ContentType' => $image->getMimeType(),
                  'ACL' => ACL_VISIBILITY
                  ]);
                  if ($request_status) {
                  $filename = $fileName;
                  $contact->attachment_file = $filename;
                  }
                  } */

                if ($request->has('v_application_images')) {
                    $v_image = [];
                    $v_image_name = [];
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
                    $contact->attachment_file = json_encode($v_image);
                    $contact->attachment_file_name = json_encode($v_image_name);
                }
                $contact->attachment_resize_file = (isset($files_resized_name) && !empty($files_resized_name)) ? '["' . implode('","', $files_resized_name) . '"]' : null;
                $contact->t_message = (isset($data['t_message']) && $data['t_message'] != '') ? trim($data['t_message']) : null;
                $ip = $this->getClientIPaddress();
                $contact->ip = $ip;
                $contact->created_at = date('Y-m-d H:i:s');
                $contact->updated_at = date('Y-m-d H:i:s');
                if ($contact->save()) {
                    event(new \App\Events\SendMessage('ContactUs'));
//                    $objEmailTemplate = EmailTemplate::find(13)->toArray();
//
//                    $strTemplate = $objEmailTemplate['t_email_content'];
//                    $strTemplate = str_replace('[SITE_URL]',SITE_URL,$strTemplate);
//                    $strTemplate = str_replace('[SITE_NAME]',SITE_NAME,$strTemplate);
//                    $strTemplate = str_replace('[CONTACT_NAME]', $contact->v_name ,$strTemplate);
//                    $strTemplate = str_replace('[CONTACT_EMAIL]', $contact->v_email ,$strTemplate);
//                    $strTemplate = str_replace('[CONTACT_PHONE]', $contact->v_phone ,$strTemplate);
//                    $strTemplate = str_replace('[CONTACT_DESCRIPTION]', nl2br($contact->t_message) ,$strTemplate);
//
//                    $html = view('emails.auth.generate-email-template', ['strTemplate'=>$strTemplate])->render();
//
//                    $sendEmailData['email'] = CONTACT_EMAIL_ID;
//                    $sendEmailData['from'] = env('MAIL_USERNAME');
//                    $sendEmailData['from_name'] = SITE_NAME;
//                    $sendEmailData['strTemplate'] = $html;
//                    $sendEmailData['subject'] = 'Contact Us';

                    /* $sendEmail = (new SendEmailJob($sendEmailData))->delay(Carbon::now()->addSeconds(5));
                      dispatch($sendEmail); */

                    // Mail::send('emails.auth.generate-email-template', array('strTemplate'=>$strTemplate), function($message)
                    // {
                    //     $message->to(CONTACT_EMAIL_ID);
                    //     $message->replyTo(CONTACT_EMAIL_ID);
                    //     $message->subject('Contact Us');
                    // });
                    //$request->file('attach_file')->storeAs('',$contact->id . '.' .$image->getClientOriginalExtension());
                    //Storage::putFileAs(storage_path() . '/app/' . $contact->id . '.' .$image->getClientOriginalExtension(), $image->output());
                    //     $mgClient = $this->getMailgunClient();
                    //     $domain = $this->getMailgunDomain();
                    //    // $recipient = $record->customer->v_email;
                    //     $mode = (MAILGUN_MODE == 'live') ? 'false' : 'true';
                    //     $result = $mgClient->messages()->send($domain, array(
                    //         'from' => SITE_NAME . ' ' . CONTACT_EMAIL_ID,
                    //         'to' => $contact->v_email,
                    //         'subject' => 'Contact Us',
                    //         'o:testmode' => $mode,
                    //         'template' => CONTACT_US,
                    //         'v:NAME' => $contact->v_name,
                    //         'v:EMAIL' => $contact->v_email,
                    //         'v:PHONE' => $contact->v_phone,
                    //         'v:MESSAGE' => (isset($data['t_message']) && $data['t_message'] != '') ? trim($data['t_message']) : null,
                    //         'attachment' => array(
                    //             array(
                    //                 'filePath' => storage_path().'/app/'.$contact->id . '.' . $image->getClientOriginalExtension(),
                    //                 'filename' => $filename
                    //           )
                    //       )
                    //     ));
                    //     if ($result) {
                    //         unlink(storage_path().'/app/'.$contact->id . '.' . $image->getClientOriginalExtension());
                    //     }
                }
                Session::flash('success_contact', "Your request has been submitted successfully. Our executive will contact you soon.");
                $data = [];
                $data['message'] = "TRUE";
                $data['redirect_url'] = SITE_URL . 'contact-us-reply';
                return $data;
                //return redirect('/contact-us-reply');
            }
        } else {
            Session::flash('error_contact', "Please try again later.");
        }

        return redirect('/contact-us');
    }

}
