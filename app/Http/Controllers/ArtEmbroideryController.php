<?php
namespace App\Http\Controllers;
use App\Models\ArtVectors;
use App\Models\Cms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use DB, Session;

class ArtEmbroideryController extends Controller {
    public function index() {
        $cmsContent = Cms::where('id', '7')->first();

        $meta_title = $cmsContent->v_meta_title;
        $meta_keywords = $cmsContent->v_meta_keywords;
        $meta_description = $cmsContent->v_meta_description;
        $embroiderys = ArtVectors::where('e_image_type', 'embroidery')->where('e_status', '1')->orderBy('id', 'desc')->get();

        return View('detail-about-embroidery', ['meta_title' => 'Embroidery', 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'embroiderys' => $embroiderys, 'cms_content' => $cmsContent->t_content]);
    }

}

?>
