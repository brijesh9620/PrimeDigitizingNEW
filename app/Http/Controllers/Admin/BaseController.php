<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AllowedIps;
use App\Models\Admin;
use Auth,
    View,
    Session;
use App\Models\Orders,
    App\Models\AdminUserTimeTracking;

class BaseController extends Controller {

    public $tools_list = array('Adodb Photoshop', 'PHP Editor', 'Wamp');
    protected $auth;
    public $permissions = [];

    public function __construct() {
        $this->block_ip();
        $this->auth = Auth::guard('admin');
        $this->checkActiveStatus();
    }

    public function checkActiveStatus() {
        $this->middleware(function ($request, $next) {
            $auth_user = auth()->guard('admin')->user();
            if ($auth_user) {
                if ($auth_user->e_user_type == 'Designer' || $auth_user->e_user_type == 'Quality Control' || $auth_user->e_user_type == 'Sampling User') {
                    $record = Admin::where('e_status', 'Active')->where('id', $auth_user->id)->first();
                    if (empty($record)) {
                        Auth::guard('admin')->logout();
                        Session::remove('admin_logged_id');
                        Session::remove('admin_array');
                        Session::flash('error-message', 'You are not authorized to access this account.');
                        return redirect(ADMIN_PATH . 'login');
                    }
                }
            }
            return $next($request);
        });
    }

    public function getClientIPaddress() {
        if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
            $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
            $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        }
        $client = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote = $_SERVER['REMOTE_ADDR'];

        if (filter_var($client, FILTER_VALIDATE_IP)) {
            $clientIp = $client;
        } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
            $clientIp = $forward;
        } else {
            $clientIp = $remote;
        }
        if (empty($clientIp)) {
            $clientIp = \Request::ip();
        }

        return $clientIp;
    }

    public function block_ip() {
        $data = getCurrentControllerAction();
        $param = last(explode('/', url()->current()));
        $explode_data = explode("||", $data);
        $curr_action = $explode_data[1];
        $ip = $this->getClientIPaddress();
//        $ip = '123.201.235.127';
//        $ip = '47.51.37.243';
        $location = \Location::get($ip);
        if (!empty($location)) {
            if ($curr_action == 'RequestIpForAllow') {
                $AllowIp = AllowedIps::where('country', $location->countryCode)->where('ip', $ip)->first();
                if (empty($AllowIp)) {
                    $AllowNewIp = new AllowedIps();
                    $AllowNewIp->ip = $ip;
                    $AllowNewIp->city = $location->cityName;
                    $AllowNewIp->country = $location->countryCode;
                    $AllowNewIp->created_at = date("Y-m-d H:i:s");
                    $AllowNewIp->e_read = '0';
                    $AllowNewIp->save();
                    event(new \App\Events\SendMessage('RequestIp'));
                    redirect(SITE_URL);
                }
            }
//            if (!in_array($location->countryCode, ['IN', 'US', 'CA', 'FR', 'AU', 'GB', 'DE', 'ES', 'JP', 'SG', 'HK', 'ZA', 'BR', 'GL', 'NZ', 'IL'])) {
            if (!in_array($location->countryCode, ['IN', 'US', 'CA', 'GB'])) {
                $Ips = AllowedIps::where('country', $location->countryCode)->where('ip', $ip)->where('is_allowed', 1)->first();
                if (empty($Ips)) {
                    abort(403, 'Unauthorized action.');
                }
            } else {
                $Ips = AllowedIps::where('ip', $ip)->where('is_allowed', 2)->first();
                if (!empty($Ips)) {
                    abort(403, 'Unauthorized action.');
                }
            }
        }
    }

    protected function setupLayout() {
        if (!is_null($this->layout)) {
            $this->layout = View::make($this->layout);
        }
    }

    public function saveImage($base64img, $path) {
        $v_random_image = time() . '-' . str_random(6) . '.png';
        $tmpFile = $v_random_image;
        if (strpos($base64img, 'data:image/jpeg;base64,') !== false) {
            $base64img = str_replace('data:image/jpeg;base64,', '', $base64img);
        }
        if (strpos($base64img, 'data:image/png;base64,') !== false) {
            $base64img = str_replace('data:image/png;base64,', '', $base64img);
        }
        if (strpos($base64img, 'data:image/webp;base64,') !== false) {
            $base64img = str_replace('data:image/webp;base64,', '', $base64img);
        }

        if (strpos($base64img, 'data:image/jpg;base64,') !== false) {
            $base64img = str_replace('data:image/jpg;base64,', '', $base64img);
        }
        if (strpos($base64img, 'data:image/gif;base64,') !== false) {
            $base64img = str_replace('data:image/gif;base64,', '', $base64img);
        }
        $data = base64_decode($base64img);
        $file = $path . $tmpFile;
        file_put_contents($file, $data);

        return $tmpFile;
    }

    /* For Crop Image */

    public function crop($file_thumb, $x, $y, $w, $h) {
        $targ_w = $targ_h = 550;
        $original_info = getimagesize($file_thumb);
        $type = $original_info['mime'];

        if ($type == 'image/jpeg' || $type == 'image/jpg') {
            $img_r = imagecreatefromjpeg($file_thumb);
        }
        if ($type == 'image/png') {
            $img_r = imagecreatefrompng($file_thumb);
        }
        if ($type == 'image/gif') {
            $img_r = imagecreatefromgif($file_thumb);
        }

        $dst_r = imagecreatetruecolor($targ_w, $targ_h);

        imagecopyresampled($dst_r, $img_r, 0, 0, intval($x), intval($y), $targ_w, $targ_h, intval($w), intval($h));
        header("Content-type: image/jpg");

        if ($type == 'image/jpeg' || $type == 'image/jpg') {
            imagejpeg($dst_r, $file_thumb);
        }
        if ($type == 'image/png') {
            imagepng($dst_r, $file_thumb);
        }
        if ($type == 'image/gif') {
            imagegif($dst_r, $file_thumb);
        }
    }

    public function saveImageCrop($base64img, $path, $crop_options, $thumbImageWidth = 0, $thumbImageHeight = 0) {
        $imagequality = 100;
        $split = explode('/', $base64img);
        $type = $split[1];
        $type = explode(";", $type);

        $v_random_image = time() . '-' . str_random(6) . '.' . $type[0];
        $tmpFile = $v_random_image;

        $base64imgOri = $base64img;

        if (strpos($base64img, 'data:image/jpeg;base64,') !== false) {
            $base64img = str_replace('data:image/jpeg;base64,', '', $base64img);
        }
        if (strpos($base64img, 'data:image/png;base64,') !== false) {
            $base64img = str_replace('data:image/png;base64,', '', $base64img);
        }
        if (strpos($base64img, 'data:image/webp;base64,') !== false) {
            $base64img = str_replace('data:image/webp;base64,', '', $base64img);
        }

        if (strpos($base64img, 'data:image/jpg;base64,') !== false) {
            $base64img = str_replace('data:image/jpg;base64,', '', $base64img);
        }
        if (strpos($base64img, 'data:image/gif;base64,') !== false) {
            $base64img = str_replace('data:image/gif;base64,', '', $base64img);
        }
        $data = base64_decode($base64img);
        $file = $path . 'original/' . $tmpFile;
        file_put_contents($file, $data);

        $filename = ADMIN_URL . $file;

        list($width, $height) = getimagesize($filename);

        $info = @exif_read_data($filename);

        if (!isset($info) || $info == "") {
            $info['MimeType'] = 'image/' . $type[0];
        }

        $crop_options['top'] = (($crop_options['imageHeight'] * $thumbImageHeight) / $crop_options['height'] * $crop_options['top']) / $crop_options['imageHeight'];

        $crop_options['left'] = (($crop_options['imageWidth'] * $thumbImageWidth) / $crop_options['width'] * $crop_options['left']) / $crop_options['imageWidth'];

        $crop_options['imageWidth'] = ($crop_options['imageWidth'] * $thumbImageWidth) / $crop_options['width'];
        $crop_options['imageHeight'] = ($crop_options['imageHeight'] * $thumbImageHeight) / $crop_options['height'];
        $crop_options['height'] = $thumbImageHeight;
        $crop_options['width'] = $thumbImageWidth;

        if (isset($info['MimeType'])) {
            $file = $path . $tmpFile;
            if ($info['MimeType'] == 'image/jpeg' || $info['MimeType'] == 'image/jpg') {
                $src_img = imageCreateFromJpeg($filename);
            } elseif ($info['MimeType'] == 'image/png') {
                $src_img = imageCreateFromPng($filename);
            } elseif ($info['MimeType'] == 'image/webp') {
                $src_img = imagecreatefromwebp($filename);
            } elseif ($info['MimeType'] == 'image/gif') {
                $src_img = imageCreateFromGif($filename);
            }
            $resizedImage = imagecreatetruecolor($crop_options['imageWidth'], $crop_options['imageHeight']);
            imagecopyresampled($resizedImage, $src_img, 0, 0, 0, 0, $crop_options['imageWidth'], $crop_options['imageHeight'], $crop_options['imageOriginalWidth'], $crop_options['imageOriginalHeight']);

            $finalImage = imagecreatetruecolor($crop_options['width'], $crop_options['height']);

            imagecopyresampled($finalImage, $resizedImage, 0, 0, $crop_options['left'], $crop_options['top'], $crop_options['width'], $crop_options['height'], $crop_options['width'], $crop_options['height']);

            if ($info['MimeType'] == 'image/jpeg' || $info['MimeType'] == 'image/jpg') {
                imagejpeg($finalImage, $file, $imagequality);
            } elseif ($info['MimeType'] == 'image/png') {
                imagepng($finalImage, $file, 9);
            } elseif ($info['MimeType'] == 'image/webp') {
                imagewebp($finalImage, $file, $imagequality);
            } elseif ($info['MimeType'] == 'image/gif') {
                imagegif($finalImage, $file);
            }
        }
        return $tmpFile;
    }

    public function create_thumbnail($base64img, $tmpFile, $path, $crop_options, $thumbImageWidth = 0, $thumbImageHeight = 0) {
        $imagequality = 100;
        $split = explode('/', $base64img);
        $type = $split[1];
        $type = explode(";", $type);

        $v_random_image = time() . '-' . str_random(6) . '.' . $type[0];

        $base64imgOri = $base64img;

        if (strpos($base64img, 'data:image/jpeg;base64,') !== false) {
            $base64img = str_replace('data:image/jpeg;base64,', '', $base64img);
        }
        if (strpos($base64img, 'data:image/png;base64,') !== false) {
            $base64img = str_replace('data:image/png;base64,', '', $base64img);
        }
        if (strpos($base64img, 'data:image/webp;base64,') !== false) {
            $base64img = str_replace('data:image/webp;base64,', '', $base64img);
        }

        if (strpos($base64img, 'data:image/jpg;base64,') !== false) {
            $base64img = str_replace('data:image/jpg;base64,', '', $base64img);
        }
        if (strpos($base64img, 'data:image/gif;base64,') !== false) {
            $base64img = str_replace('data:image/gif;base64,', '', $base64img);
        }
        $data = base64_decode($base64img);
        $file = $path . $tmpFile;
        file_put_contents($file, $data);

        $filename = ADMIN_URL . $file;

        list($width, $height) = getimagesize($filename);

        $info = @exif_read_data($filename);

        if (!isset($info) || $info == "") {
            $info['MimeType'] = 'image/' . $type[0];
        }

        $crop_options['top'] = (($crop_options['imageHeight'] * $thumbImageHeight) / $crop_options['height'] * $crop_options['top']) / $crop_options['imageHeight'];

        $crop_options['left'] = (($crop_options['imageWidth'] * $thumbImageWidth) / $crop_options['width'] * $crop_options['left']) / $crop_options['imageWidth'];

        $crop_options['imageWidth'] = ($crop_options['imageWidth'] * $thumbImageWidth) / $crop_options['width'];
        $crop_options['imageHeight'] = ($crop_options['imageHeight'] * $thumbImageHeight) / $crop_options['height'];
        $crop_options['height'] = $thumbImageHeight;
        $crop_options['width'] = $thumbImageWidth;
        if (isset($info['MimeType'])) {
            $file = $path . $tmpFile;
            if ($info['MimeType'] == 'image/jpeg' || $info['MimeType'] == 'image/jpg') {
                $src_img = imageCreateFromJpeg($filename);
            } elseif ($info['MimeType'] == 'image/png') {
                $src_img = imageCreateFromPng($filename);
            } elseif ($info['MimeType'] == 'image/webp') {
                $src_img = imagecreatefromwebp($filename);
            } elseif ($info['MimeType'] == 'image/gif') {
                $src_img = imageCreateFromGif($filename);
            }
            $resizedImage = imagecreatetruecolor($crop_options['imageWidth'], $crop_options['imageHeight']);
            imagecopyresampled($resizedImage, $src_img, 0, 0, 0, 0, $crop_options['imageWidth'], $crop_options['imageHeight'], $crop_options['imageOriginalWidth'], $crop_options['imageOriginalHeight']);

            $finalImage = imagecreatetruecolor($crop_options['width'], $crop_options['height']);

            imagecopyresampled($finalImage, $resizedImage, 0, 0, $crop_options['left'], $crop_options['top'], $crop_options['width'], $crop_options['height'], $crop_options['width'], $crop_options['height']);

            if ($info['MimeType'] == 'image/jpeg' || $info['MimeType'] == 'image/jpg') {
                imagejpeg($finalImage, $file, $imagequality);
            } elseif ($info['MimeType'] == 'image/png') {
                imagepng($finalImage, $file, 9);
            } elseif ($info['MimeType'] == 'image/webp') {
                imagewebp($finalImage, $file, $imagequality);
            } elseif ($info['MimeType'] == 'image/gif') {
                imagegif($finalImage, $file);
            }
        }
    }

    public function cropImages($base64img, $x, $y, $w, $h, $path, $thumb_path) {
        $v_random_image = time() . '-' . str_random(6);

        $base64img = substr(strstr($base64img, ','), 1);

        $tmpFile = $v_random_image . '.png';
        $targ_w = $targ_h = 150;
        $jpeg_quality = 90;
        $img_src = base64_decode($base64img);
        $file = $path . $tmpFile;
        file_put_contents($file, $img_src);

        $img_r = imagecreatefromstring($img_src);
        $dst_r = ImageCreateTrueColor($targ_w, $targ_h);
        imagecopyresampled($dst_r, $img_r, 0, 0, $x, $y, $targ_w, $targ_h, $w, $h);
        header('Content-type: image/jpeg');
        ob_start();
        imagejpeg($dst_r, null, $jpeg_quality);
        $image_data = ob_get_contents();
        ob_end_clean();
        $fileThumb = $thumb_path . '/' . $tmpFile;
        //file_put_contents($fileThumb, $image_data);

        return $tmpFile;
    }

    public function time_elapsed_string($datetime, $full = false) {
        $now = new \DateTime;
        $ago = new \DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = array(
            'y' => 'year',
            'm' => 'month',
            'w' => 'week',
            'd' => 'day',
            'h' => 'hour',
            'i' => 'minute',
            's' => 'second',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }

        if (!$full)
            $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . '' : 'just now';
    }

    /**
     * @function    backupDatabaseTables
     * @author      Neeraj Agrawal, 11-06-2020
     * @usage       Backup database tables and save in SQL file
     */
    public function backupDatabaseTables() {
        $database = env("DB_DATABASE");
        $uname = env("DB_USERNAME");
        $pass = env("DB_PASSWORD");
        $save_path = public_path('/storage/sql_backup/') . $database . strtotime("now") . '.sql';
        $command = 'mysqldump -u' . $uname . ' -p' . $pass . '  ' . $database . ' > ' . $save_path;
        $exe = exec($command);
        if (file_exists($save_path)) {
            ob_end_clean();
            return response()->download($save_path);
        } else {
            return response('Database is not created successfully Please check storage permissiom');
        }
    }

    public function getDesignerDashboardCount() {
        $responseData = array();
        $order_ids = Orders::where(['i_designer_id' => auth()->guard('admin')->user()->id, 'i_order_status_id' => 5, 'is_delete' => '0'])->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->pluck('id')->all();
        $Inorder_ids = AdminUserTimeTracking::where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->whereNull('upload_time')->whereNotNull('download_time')->pluck('order_id', 'id')->all();
        $order_ids = array_diff($order_ids, $Inorder_ids);
        $query_diff = Orders::Where(function ($q1) {
                    $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                    $q1->where('i_order_status_id', 5);
                });
        $Inorder_ids = $query_diff->orWhere(function ($q1) {
                    $q1->whereNotNull('d_reopen_date')->whereNotNull('reopen_remark');
                    $q1->Where('is_paid_order_reopend', 1)->where('i_order_status_id', 7);
                })->pluck('id')->all();
        $order_ids = array_diff($order_ids, $Inorder_ids);
        $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id, 'is_rework' => 0])->get()->unique('order_id')->pluck('id');
        $Inorder_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
                    $q1->whereNull('upload_time');
                    $q1->orWhereNull('v_file');
                })->pluck('order_id', 'id')->all();
        $resultIds = array_diff($order_ids, $Inorder_ids);

        $responseData['new_order'] = Orders::whereIn('orders.id', $resultIds)->where('i_designer_id', auth()->guard('admin')->user()->id)->where('is_delete', '0')->where('orders.is_archived', '0')->where('orders.is_on_hold', '0')->count();

        $query1 = AdminUserTimeTracking::orderBy('created_at', 'DESC')->where(['admin_user_id' => auth()->guard('admin')->user()->id])->get()->unique('order_id')->pluck('id');
        $order_ids = AdminUserTimeTracking::whereIn('id', $query1)->whereNotNull('download_time')->Where(function ($q1) {
                    $q1->whereNull('upload_time');
                    $q1->orWhereNull('v_file');
                })->get()->pluck('order_id', 'id');
        $query = Orders::whereIn('orders.id', $order_ids)->where('orders.is_archived', '0')->where('orders.is_on_hold', '0');
        $responseData['in_process_order'] = $query->where('i_designer_id', auth()->guard('admin')->user()->id)->where('is_delete', '0')->count();

        $responseData['hold_order'] = Orders::where('e_request_type', 'Place Order')->where('orders.is_archived', '0')->where('orders.is_on_hold', '1')->where('is_delete', '0')->whereHas('order_detail')->count();

        return $responseData;
    }
}
