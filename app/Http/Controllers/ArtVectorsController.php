<?php

namespace App\Http\Controllers;

use App\Models\ArtVectors;
use App\Models\Cms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use DB,
    Session;

class ArtVectorsController extends Controller {

    public function index() {
        $cmsContent = Cms:: where('id', '8')->first();

        $meta_title = $cmsContent->v_meta_title;
        $meta_keywords = $cmsContent->v_meta_keywords;
        $meta_description = $cmsContent->v_meta_description;
        $vectors = ArtVectors::where('e_image_type', 'vector')->where('e_status', '1')->get();

        return View('art_vectors', ['meta_title' => 'Art Vector', 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'vectors' => $vectors, 'cms_content' => $cmsContent->t_content]);
    }

    public function ourWork() {
        $cmsPages = Cms::find(12);
        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;

        $vectors = ArtVectors::where('e_status', '1')->take(LOAD_MORE)->get();

        return View('our_work', ['meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'vectors' => $vectors]);
    }

    public function loadMore(Request $request) {
        $data = $request->all();
        if (!empty($data) && isset($data['lastcount']) && isset($data['value'])):
            $vectors_count = ArtVectors::where('e_status', '1')->count();
            $offset = LOAD_MORE;
            if ($data['value'] == 'all') {
                $vectors = ArtVectors::where('e_status', '1')->skip($data['lastcount'])->take($offset)->get()->toArray();
            } else {
                $vectors = ArtVectors::where('e_status', '1')->where('e_image_type', $data['value'])->skip($data['lastcount'])->take($offset)->get()->toArray();
            }
            //pr($vectors, 1);
            //$vectors = ArtVectors::where('e_status', '1')->skip($data['lastcount'])->take($offset)->get()->toArray();
            if (!empty($vectors)) {
                $vectorImgs = '<div class="row" id="art_sample_list">';

                if (count($vectors) > 0) {
                    foreach ($vectors as $index => $val) {
                        $val['v_vector_img'] = str_replace('vector_image_files/', '', $val['v_vector_img']);
                        if (Storage::disk('s3')->exists(VECTOR_IMAGE_FILES_PATH . '/' . $val['v_vector_img'])) {
                            $vectorImgs .= '<div class="col-12 col-sm-6 col-md-4 col-lg-3 ' . $val['id'] . '"><a class="gallery-img" data-fancybox="image" href="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_vector_img'], 'vector') . '" > <img src="' . \App\Http\Controllers\AuthenticateController::getURI($val['v_vector_img'], 'vector') . '" alt=""/></a></div>';
                        }
                    }
                }
                $vectorImgs .= '<div class="gallery-block emptyplaceholder"></div></div>';
                return response()->json([
                            'status' => 'TRUE',
                            'next' => $vectorImgs,
                            'vectors_count' => $vectors_count,
                            'offset' => $offset,
                ]);
            } else {
                return response()->json([
                            'status' => 'NO',
                ]);
            }
        else:
            return response()->json([
                        'status' => 'FALSE',
                        'next' => 'No Images!!',
            ]);
        endif;
    }

}

?>
