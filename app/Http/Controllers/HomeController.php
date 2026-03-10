<?php

namespace App\Http\Controllers;

use App\Models\Cms,
    App\Models\Banners,
    App\Models\EmailTemplate,
    App\Models\News,
    App\Models\Testimonials;
use App\Models\ArtVectors;
use App\Models\OrderApplications;
use App\Models\DesignSettings;
use App\Models\DesignCategory;
use App\Models\DesignFileType;
use Illuminate\Http\Request;
use App\Models\AddToCart;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Input;
use Hash,
    Mail,
    Session,
    Redirect,
    Auth,
    Validator,
    DB,
    Config;
use Hashids\Hashids;
use Carbon\Carbon;
use App\Events\ListingViewed;

class HomeController extends Controller {

    public function index() {
        $url = explode('/', url()->previous());
        if (isset($url) && !empty($url)) {
            if (in_array('admin', $url)) {
                return redirect(ADMIN_URL . 'dashboard');
            }
        }
        $cmsPages = Cms::whereIn('id', [5, 6])->get()->keyBy('id')->toArray();

        $meta_title = $cmsPages[5]['v_meta_title'];
        $meta_keywords = $cmsPages[5]['v_meta_keywords'];
        $meta_description = $cmsPages[5]['v_meta_description'];

        $banners = Banners::where('e_status', '1')->orderBy('i_order')->get();
        $vectors = ArtVectors::where('e_status', '1')->where('landing_page', '1')->inRandomOrder()->take(8)->get();
        $testimonials = Testimonials::where('is_active', '1')->where('is_deleted', '0')->orderBy('updated_at')->get();

//        $newses = News::where('e_status', '1')->where('is_archived', '0')->whereIn('news_for', ['Landing Page', 'Landing Page + Dashboard'])->where('start_date', '<=', date('Y-m-d'))->Where('end_date', '>=', date('Y-m-d'))->get();

        $newses = News::where('e_status', '1')->where('is_archived', '0')->where('is_deleted', '0')->where(function ($q1) {
                    $q1->whereIn('news_for', ['Landing Page', 'Landing Page + Dashboard']);
                    $q1->orwhereIn('is_for_all', ['1']);
                })->where('start_date', '<=', date('Y-m-d'))->Where('end_date', '>=', date('Y-m-d'))->get();

//        $cmsPages = $banners = $vectors = $testimonials = $newses = array();
//        $meta_title = $meta_description = $meta_keywords = '';
        return View('new-home', ['title' => 'Home', 'cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'banners' => $banners, 'vectors' => $vectors, 'testimonials' => $testimonials, 'newses' => $newses]);
    }

    public function newHome() {
        $cmsPages = Cms::whereIn('id', [5, 6])->get()->keyBy('id')->toArray();

        $meta_title = $cmsPages[5]['v_meta_title'];
        $meta_keywords = $cmsPages[5]['v_meta_keywords'];
        $meta_description = $cmsPages[5]['v_meta_description'];

        $banners = Banners::where('e_status', '1')->orderBy('i_order')->get();
        $vectors = ArtVectors::where('e_status', '1')->take(8)->get();
        return View('new-home', ['title' => 'Home', 'cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'banners' => $banners, 'vectors' => $vectors]);
    }

    public function indexPage($slug) {
        $cmsPages = Cms::where('v_slug', $slug)->first();
        if ($cmsPages) {
            $meta_title = $cmsPages->v_meta_title;
            $meta_keywords = $cmsPages->v_meta_keywords;
            $meta_description = $cmsPages->v_meta_description;

            return View('cms-page', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
        } else {
            return redirect('/');
        }
    }

    public function aboutUs() {
        $cmsPages = Cms::find(1);
        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;

        return View('about-us', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
    }

    public function NewaboutUs() {
        $cmsPages = Cms::find(1);

        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;

        return View('new-about-us', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
    }

    public function comingSoon() {
        $cmsPages = Cms::find(1);

        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;

        return View('coming-soon', ['cmsPages' => $cmsPages, 'meta_title' => 'Coming Soon', 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
    }

    public function getFaqs() {
        $cmsPages = Cms::find(3);
        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;
        //return View('cms-page', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
        return View('faqs', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
    }

    public function contactReply() {
        $cmsPages = Cms::find(3);
        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;
        //return View('cms-page', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
        return View('contact-us-reply', ['cmsPages' => $cmsPages, 'meta_title' => "Contact Us Reply", 'meta_keywords' => "Contact Us Reply", 'meta_description' => $meta_description]);
    }

    public function shop($status = '', $category = '', Request $request) {
//        return redirect('coming-soon');;
        $data = $request->all();
        $hashids = new Hashids();
        $cmsPages = Cms::find(15);

        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;

        $query = new DesignSettings;

//        if (($status != '' && $status == 'Free') || (isset($data['payment']) && $data['payment'] == 'Free')) {
//            $query = $query->where('is_free', '1');
//        } elseif (($status != '' && $status == 'Paid') || (isset($data['design_type']) && $data['design_type'] == 'Paid')) {
//            $query = $query->where('is_free', '0');
//        }

        if (isset($data['payment']) && $data['payment'] != '') {
            $payment = explode(',', $data['payment']);
            if (isset($payment) && !empty($payment)) {
                $firstKey = array_key_first($payment);
                foreach ($payment as $key => $pay) {
                    if ($firstKey == $key) {
                        if ($pay == 'Free') {
                            $query = $query->where('is_free', '1');
                        } elseif ($pay == 'Paid') {
                            $query = $query->where('is_free', '0');
                        }
                    } else {
                        if ($pay == 'Free') {
                            $query = $query->orWhere('is_free', '1');
                        } elseif ($pay == 'Paid') {
                            $query = $query->orWhere('is_free', '0');
                        }
                    }
                }
            }
        }

//        if (($category != '' && $category == 'Vector Art') || (isset($data['design_type']) && $data['design_type'] == 'Vector Art')) {
//            $query = $query->where('design_type', 'Vector Art');
//        } else if (($category != '' && $category == 'Embroidery') || (isset($data['design_type']) && $data['design_type'] == 'Embroidery')) {
//            $query = $query->where('design_type', "Embroidery");
//        }

        if (isset($data['design_type']) && $data['design_type'] != '') {
            $categories = explode(',', $data['design_type']);
            if (isset($categories) && !empty($categories)) {
                $firstKey = array_key_first($categories);
                foreach ($categories as $key => $cat) {
                    if ($firstKey == $key) {
                        if ($cat == 'Vector Art') {
                            $query = $query->where('design_type', 'Vector Art');
                        } elseif ($cat == 'Embroidery') {
                            $query = $query->where('design_type', "Embroidery");
                        }
                    } else {
                        if ($cat == 'Vector Art') {
                            $query = $query->orWhere('design_type', 'Vector Art');
                        } elseif ($cat == 'Embroidery') {
                            $query = $query->orWhere('design_type', "Embroidery");
                        }
                    }
                }
            }
        }

        if ((isset($data['size']))) {
//            if ($data['size'] == '10+') {
//                $query = $query->where(function($q) {
//                    $q->where('dimensions_width', '>', 10)->orWhere('dimensions_height', '>', 10);
//                });
//            } else {
//                $getSize = explode('-', $data['size']);
//                if ($getSize[0] != 'All') {
//                    $query = $query->where(function($q)use ($getSize) {
//                        $q->where('dimensions_width', '>=', $getSize['0'])->orWhere('dimensions_width', '<=', $getSize['1'])->orWhere('dimensions_height', '>=', $getSize['0'])->orWhere('dimensions_height', '<=', $getSize['1']);
//                    });
//                }  
//            }
            $sizes = explode(',', $data['size']);
            $whereSize = '';
            if (isset($sizes) && !empty($sizes)) {
                $whereSize .= '(';
                foreach ($sizes as $key => $size) {
                    if ($size != '') {
                        $firstKey = array_key_first($sizes);
                        if ($size == '10' || $size == '10+') {
                            if ($firstKey == $key) {
                                $whereSize .= '((`dimensions_width` > 10 and `dimensions_width` is not null) or (`dimensions_height` > 10 AND `dimensions_height` is not null))';
                            } else {
                                $whereSize .= ' OR ((`dimensions_width` > 10 and `dimensions_width` is not null) or (`dimensions_height` > 10 AND `dimensions_height` is not null))';
                            }
                        } else {
                            $getSize = explode('-', $size);
                            if ($firstKey == $key) {
                                $whereSize .= '((`dimensions_width` >= ' . $getSize['0'] . ' and `dimensions_width` <= ' . $getSize['1'] . ' and `dimensions_width` is not null) or (`dimensions_height` >= ' . $getSize['0'] . ' and `dimensions_height` <= ' . $getSize['1'] . ' and `dimensions_height` is not null))';
                            } else {
                                $whereSize .= ' OR ((`dimensions_width` >= ' . $getSize['0'] . ' and `dimensions_width` <= ' . $getSize['1'] . ' and `dimensions_width` is not null) or (`dimensions_height` >= ' . $getSize['0'] . ' and `dimensions_height` <= ' . $getSize['1'] . ' and `dimensions_height` is not null))';
                            }
                        }
                    }
                }
                $whereSize .= ')';
            }
            if ($whereSize != '') {
                $query = $query->whereRaw($whereSize);
            }
        }
        if ((isset($data['category']))) {
//            $getCat = explode('_', $data['category']);
//            if ($getCat[0] != 'All') {
//                $get_cat_id = $hashids->decode($getCat[1])[0];
//                $query = $query->whereRaw('find_in_set(' . trim($get_cat_id) . ',design_category)');
//            }
            $whereOR = '';
            $design_category = explode(',', $data['category']);
            if (isset($design_category) && !empty($design_category)) {
                $whereOR .= '(';
                foreach ($design_category as $key => $cat) {
                    if ($cat != '') {
                        $firstKey = array_key_first($design_category);
                        $id = $hashids->decode($cat)[0];
                        if ($firstKey == $key) {
                            $whereOR .= 'find_in_set(' . trim($id) . ',design_category)';
                        } else {
                            $whereOR .= ' OR find_in_set(' . trim($id) . ',design_category)';
                        }
                    }
                }
                $whereOR .= ')';
            }
            if ($whereOR != '') {
                $query = $query->whereRaw($whereOR);
            }
        }

        if ((isset($data['search']) && $data['search'] != '')) {
//            $type_ids = DesignFileType::where('name', 'LIKE', '%' . $data['search'] . '%')->get()->pluck('id')->toArray();
            $type_ids = DesignFileType::where('name', $data['search'])->get()->pluck('id')->toArray();
            if (count($type_ids) > 0) {
                $whereOR = '';
                $firstKey = array_key_first($type_ids);
                foreach ($type_ids as $key => $id) {
                    if ($firstKey == $key) {
                        $whereOR .= 'find_in_set(' . trim($id) . ',file_type)';
                    } else {
                        $whereOR .= ' OR find_in_set(' . trim($id) . ',file_type)';
                    }
                }
                $data['whereOr'] = $whereOR;
                $query = $query->orWhere(function ($q)use ($data) {
                    $q->whereRaw($data['whereOr'])->orWhere('design_name', 'LIKE', '%' . $data['search'] . '%');
                });
            } else {
                $query = $query->where('design_name', 'LIKE', '%' . $data['search'] . '%');
            }
        }

        if (isset($data['sort_by']) && $data['sort_by'] == 'Price Low to high') {
            $query = $query->orderByRaw("if(is_free=0, price, discount_price) " . request('price', 'ASC'));
        } else if (isset($data['sort_by']) && $data['sort_by'] == 'Price High to low') {
            $query = $query->orderByRaw("if(is_free=0, price, discount_price) " . request('price', 'DESC'));
        } else if (isset($data['sort_by']) && $data['sort_by'] == 'Name A to Z') {
            $query = $query->orderBy('design_name', 'asc');
        } else if (isset($data['sort_by']) && $data['sort_by'] == 'Name Z to A') {
            $query = $query->orderBy('design_name', 'desc');
        }

        $query = $query->where('is_active', "1");
        $query = $query->where('is_deleted', '0');

        $desginCount = $query->count();
        $designs = $query->take(LOAD_MORE)->get();

        $cartId = array();
        if (auth()->guard('web')->check()) {
            $cartIds = AddToCart::where('customer_id', auth()->guard('web')->user()->id)->where('is_order_done', '0')->pluck('design_id', 'id')->toArray();
            foreach ($cartIds as $key => $id) {
                $cartId[$hashids->encode($key)] = $hashids->encode($id);
            }
        } elseif (Session::has('user_cart_data')) {
            $session_data = Session::get('user_cart_data');
//            $desginCount = count($session_data);
            $cartId = $session_data;
        }

        $AllCategories = DesignCategory::where(['is_active' => 1, 'is_deleted' => 0])->orderBy('name', 'asc')->pluck('name', 'id')->all();
        $all_categories = array();
        if ($AllCategories) {
            foreach ($AllCategories as $key => $type) {
                $all_categories[$hashids->encode($key)] = $type;
            }
        }
        if (!empty($designs)) {
            foreach ($designs as $design) {
                if (isset($design['design_category']) && $design['design_category'] != '') {
                    $design_category = explode(',', $design['design_category']);
                    $categories = DesignCategory::whereIn('id', $design_category)->pluck('name')->all();
                    $design['design_category_text'] = implode(', ', $categories);
                }
                if (isset($design['file_type']) && $design['file_type'] != '') {
                    $file_type = explode(',', $design['file_type']);
                    $FileTypes = DesignFileType::whereIn('id', $file_type)->pluck('name')->all();
                    $design['file_type_text'] = implode(', ', $FileTypes);
                }
            }
        }
        return View('shop', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'designs' => $designs, 'status' => $status, 'category' => $category, 'desginCount' => $desginCount, 'cartId' => $cartId, 'categories' => $all_categories, 'data' => $data]);
    }

    public function loadMore(Request $request) {
        $data = $request->all();
        $hashids = new Hashids();
        if (!empty($data)):
            if (isset($data['offset']) && $data['offset'] > 12) {
                $offset = $data['offset'];
            } else {
                $offset = LOAD_MORE;
            }
            $status = $data['status'];
            $category = $data['category'];
            $sort = $data['sort'];
            $search = $data['search'];
            $sizes_all = $data['size'];
            $design_category = $data['design_category'];

            $query = new DesignSettings;

            if ($search != '') {
                $type_ids = DesignFileType::where('name', $search)->get()->pluck('id')->toArray();
//                $type_ids = DesignFileType::where('name', 'LIKE', '%' . $search . '%')->get()->pluck('id')->toArray();
                if (count($type_ids) > 0) {
                    $whereOR = '';
                    $firstKey = array_key_first($type_ids);
                    foreach ($type_ids as $key => $id) {
                        if ($firstKey == $key) {
                            $whereOR .= 'find_in_set(' . $id . ',file_type)';
                        } else {
                            $whereOR .= ' OR find_in_set(' . $id . ',file_type)';
                        }
                    }
                    $data['search'] = $search;
                    $data['whereOr'] = $whereOR;
                    $query = $query->orWhere(function ($q)use ($data) {
                        $q->whereRaw($data['whereOr'])->orWhere('design_name', 'LIKE', '%' . $data['search'] . '%');
                    });
                } else {
                    $query = $query->where('design_name', 'LIKE', '%' . $search . '%');
                }
            }

            if ($sizes_all != '') {
//                if ($size == '10+') {
//                    $query = $query->where(function($q) {
//                        $q->where('dimensions_width', '>', 10)->orWhere('dimensions_height', '>', 10);
//                    });
//                } else {
//                    $getSize = explode('-', $size);
//                    if ($getSize[0] != 'All') {
//                        $query = $query->where(function($q)use ($getSize) {
//                            $q->where('dimensions_width', '>=', $getSize['0'])->orWhere('dimensions_width', '<=', $getSize['1'])->orWhere('dimensions_height', '>=', $getSize['0'])->orWhere('dimensions_height', '<=', $getSize['1']);
//                        });
//                    }
//                }
                $sizes = explode(',', $sizes_all);
                $whereSize = '';
                if (isset($sizes) && !empty($sizes)) {
                    $whereSize .= '(';
                    foreach ($sizes as $key => $size) {
                        if ($size != '') {
                            $firstKey = array_key_first($sizes);
                            if ($size == '10' || $size == '10+') {
                                if ($firstKey == $key) {
                                    $whereSize .= '((`dimensions_width` > 10 and `dimensions_width` is not null) or (`dimensions_height` > 10 AND `dimensions_height` is not null))';
                                } else {
                                    $whereSize .= ' OR ((`dimensions_width` > 10 and `dimensions_width` is not null) or (`dimensions_height` > 10 AND `dimensions_height` is not null))';
                                }
                            } else {
                                $getSize = explode('-', $size);
                                if ($firstKey == $key) {
                                    $whereSize .= '((`dimensions_width` >= ' . $getSize['0'] . ' and `dimensions_width` <= ' . $getSize['1'] . ' and `dimensions_width` is not null) or (`dimensions_height` >= ' . $getSize['0'] . ' and `dimensions_height` <= ' . $getSize['1'] . ' and `dimensions_height` is not null))';
                                } else {
                                    $whereSize .= ' OR ((`dimensions_width` >= ' . $getSize['0'] . ' and `dimensions_width` <= ' . $getSize['1'] . ' and `dimensions_width` is not null) or (`dimensions_height` >= ' . $getSize['0'] . ' and `dimensions_height` <= ' . $getSize['1'] . ' and `dimensions_height` is not null))';
                                }
                            }
                        }
                    }
                    $whereSize .= ')';
                }
                if ($whereSize != '') {
                    $query = $query->whereRaw($whereSize);
                }
            }

//            if (($status != '' && $status == 'Free')) {
//                $query = $query->where('is_free', '1');
//            } elseif (($status != '' && $status == 'Paid')) {
//                $query = $query->where('is_free', '0');
//            }
            if ($status != '') {
                $payment = explode(',', $status);
                if (isset($payment) && !empty($payment)) {
                    $firstKey = array_key_first($payment);
                    foreach ($payment as $key => $pay) {
                        if ($firstKey == $key) {
                            if ($pay == 'Free') {
                                $query = $query->where('is_free', '1');
                            } elseif ($pay == 'Paid') {
                                $query = $query->where('is_free', '0');
                            }
                        } else {
                            if ($pay == 'Free') {
                                $query = $query->orWhere('is_free', '1');
                            } elseif ($pay == 'Paid') {
                                $query = $query->orWhere('is_free', '0');
                            }
                        }
                    }
                }
            }
//            if (($category != '' && $category == 'Vector Art')) {
//                $query = $query->where('design_type', 'Vector Art');
//            } else if (($category != '' && $category == 'Embroidery')) {
//                $query = $query->where('design_type', "Embroidery");
//            }

            if ($category != '') {
                $categories = explode(',', $category);
                if (isset($categories) && !empty($categories)) {
                    $firstKey = array_key_first($categories);
                    foreach ($categories as $key => $cat) {
                        if ($firstKey == $key) {
                            if ($cat == 'Vector Art') {
                                $query = $query->where('design_type', 'Vector Art');
                            } elseif ($cat == 'Embroidery') {
                                $query = $query->where('design_type', "Embroidery");
                            }
                        } else {
                            if ($cat == 'Vector Art') {
                                $query = $query->orWhere('design_type', 'Vector Art');
                            } elseif ($cat == 'Embroidery') {
                                $query = $query->orWhere('design_type', "Embroidery");
                            }
                        }
                    }
                }
            }

            if ($design_category != '') {
//                if ($design_category != 'All') {
//                    $get_cat_id = $hashids->decode($design_category)[0];
//                    $query = $query->whereRaw('find_in_set(' . trim($get_cat_id) . ',design_category)');
//                }
                $whereOR = '';
                $design_category = explode(',', $design_category);
                if (isset($design_category) && !empty($design_category)) {
                    $whereOR .= '(';
                    foreach ($design_category as $key => $cat) {
                        if (trim($cat) != '') {
                            $firstKey = array_key_first($design_category);
                            $id = $hashids->decode($cat)[0];
                            if ($firstKey == $key) {
                                $whereOR .= 'find_in_set(' . trim($id) . ',design_category)';
                            } else {
                                $whereOR .= ' OR find_in_set(' . trim($id) . ',design_category)';
                            }
                        }
                    }
                    $whereOR .= ')';
                }
                if ($whereOR != '') {
                    $query = $query->whereRaw($whereOR);
                }
            }

            if ($sort != '' && $sort == 'Price Low to high') {
                $query = $query->orderByRaw("if(is_free=0, price, discount_price) " . request('price', 'ASC'));
            } else if ($sort != '' && $sort == 'Price High to low') {
                $query = $query->orderByRaw("if(is_free=0, price, discount_price) " . request('price', 'DESC'));
            } else if ($sort != '' && $sort == 'Name A to Z') {
                $query = $query->orderBy('design_name', 'asc');
            } else if ($sort != '' && $sort == 'Name Z to A') {
                $query = $query->orderBy('design_name', 'desc');
            }

            $query = $query->where('is_active', "1");
            $query = $query->where('is_deleted', '0');

            $last = 0;
            if (isset($data['lastcount'])) {
                $last = $data['lastcount'];
            }

            $desginCount = $query->count();

            $designs = $query->skip($last)->take($offset)->get()->toArray();

            $cartId = array();
            if (auth()->guard('web')->check()) {
                $cartIds = AddToCart::where('customer_id', auth()->guard('web')->user()->id)->where('is_order_done', '0')->pluck('design_id', 'id')->toArray();
                foreach ($cartIds as $key => $id) {
                    $cartId[$hashids->encode($key)] = $hashids->encode($id);
                }
            } elseif (Session::has('user_cart_data')) {
                $session_data = Session::get('user_cart_data');
                $cartCount = count($session_data);
                $cartId = $cartIds = $session_data;
                if (!empty($cartIds)) {
                    $design_ids = array();
                    foreach ($cartIds as $Id) {
                        $design_ids[] = $hashids->decode($Id)[0];
                    }
//                    $designs = $query->whereIn('id', $design_ids)->get();
                }
            }

            $html = '';
            if (!empty($designs)) {
                foreach ($designs as $key => $value) {
                    $html .= '<div class="pricing-block" bis_skin_checked="1"><div class="content" bis_skin_checked="1">';
                    $v_image = [];
                    if (isset($value['design']) && $value['design'] != '') {
                        $v_image = json_decode($value['design']);
                        if (json_last_error() !== 0) {
                            $v_image[] = $value['design'];
                        }
                    }
                    if (isset($v_image) && !empty($v_image)) {
                        foreach ($v_image as $index1 => $image) {
                            if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image)) {
                                $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                    $html .= '<a class="pricing-img" href="javascript:void(0);">
                                                        <img src="' . $generate_url . '" alt="">
                                                    </a>';
                                }
                            }
                        }
                    }
                    $html .= '<div class="pricing-ctnt" bis_skin_checked="1">
                                        <ul>';
                    $d_dimensions_type = "";
                    $d_dimensions_width = "";
                    if ($value['dimensions_height'] != '') {
                        $d_dimensions_type = "Height";
                        $d_dimensions_width = $value['dimensions_height'];
                    } else {
                        $d_dimensions_type = "Width";
                        $d_dimensions_width = $value['dimensions_width'];
                    }


                    $html .= '<li><strong>Size:</strong> ' . $d_dimensions_width . ' ' . $value['dimensions_type'] . '|' . $d_dimensions_type . '</li>';
                    if ($value['stitch_count'] != '') {
                        $html .= '<li><strong>Stich Count:</strong> ' . $value['stitch_count'] . '</li>';
                    }

                    if (isset($value['design_category']) && $value['design_category'] != '') {
                        $design_category = explode(',', $value['design_category']);
                        $categories = DesignCategory::whereIn('id', $design_category)->pluck('name')->all();
                        $design_category_text = implode(', ', $categories);
                        $html .= '<li><strong>Design Category:</strong> ' . $design_category_text . '</li>';
                    }

                    if (isset($value['file_type']) && $value['file_type'] != '') {
                        $file_type = explode(',', $value['file_type']);
                        $FileTypes = DesignFileType::whereIn('id', $file_type)->pluck('name')->all();
                        $file_type_text = implode(', ', $FileTypes);
                        if ($file_type_text != '') {
                            $html .= '<li><strong>File type:</strong> ' . $file_type_text . '</li>';
                        }
                    }

                    $price = '';
                    if ($value['is_free'] == '1') {
                        $price = 'Free';
                    } elseif ($value['discount_price'] == '' && $value['discount_price'] == null) {
                        $price = "$" . $value['price'];
                    } else {
                        $price = "$" . $value['discount_price'] . "<s class='text-danger'>$" . $value['price'] . '</s>';
                    }
                    $html .= '</ul>';
                    $html .= '</div>';
                    $html .= '</div>';
                    $html .= '<h4 class="inner-detail clearfix">';
                    $html .= '<div class="clearfix_design_name_price"><div class="clearfix_design_name">' . $value['design_name'] . '</div>';
                    $html .= '<span>' . $price . '</span> </div>';
                    if (isset($cartId) && !empty($cartId) && (false !== $removekey = array_search($hashids->encode($value['id']), $cartId))) {
                        $removeId = (auth()->guard('web')->check()) ? $removekey : $hashids->encode($value['id']);
                        $html .= '<span class="btn btn-outline-danger float-right remove_cart_design" data-id="' . $removeId . '"> Remove</span>';
                        $html .= '<span class="float-right hide" id="add_btn_' . $hashids->encode($value['id']) . '"><a href="javascript:void(0);" class="btn btn-secondary add_to_cart" data-id="' . $hashids->encode($value['id']) . '"> <span class="add_to_cart_loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span> Add to cart</a></span>';
                    } else {
                        $html .= '<span class="btn btn-outline-danger float-right remove_cart_design added_text_' . $hashids->encode($value['id']) . ' hide" data-id="' . $hashids->encode($value['id']) . '">Remove</span>';
                        $html .= '<span class="float-right" id="add_btn_' . $hashids->encode($value['id']) . '"><a href="javascript:void(0);" class="btn btn-secondary add_to_cart" data-id="' . $hashids->encode($value['id']) . '"> <span class="add_to_cart_loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span> Add to cart</a></span>';
                    }
                    $html .= '</h4>';
                    $html .= '</div>';
                }
                return response()->json([
                            'status' => 'TRUE',
                            'next' => $html,
                            'design_count' => $desginCount,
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

    public function searchDesign(Request $request, $status = '', $category = '', $search = '') {
        $data = $request->all();
        $hashids = new Hashids();
        if (!empty($data)):
            $offset = LOAD_MORE;

            $query = new DesignSettings;
            if ($status != '' && $status == 'free') {
                $query = $query->where('is_free', '1');
            } elseif ($status != '' && $status == 'paid') {
                $query = $query->where('is_free', '0');
            }

            if (($category != '' && $category == 'vector') || ($status != '' && $status == 'vector')) {
                if ($status != '' && $status == 'vector') {
                    $category = $status;
                }
                $query = $query->where('design_type', 'Vector Art');
            } else {
                $query = $query->where('design_type', "Embroidery");
            }
            $query = $query->where('is_active', "1");
            $query = $query->where('is_deleted', '0');

            $desginCount = $query->count();
            $last = 0;
            if (isset($data['lastcount'])) {
                $last = $data['lastcount'];
            }
            $query = $query->where('design_name', 'LIKE', '%' . $search . '%');
            $designs = $query->skip($last)->take($offset)->get()->toArray();

            $cartId = array();
            if (auth()->guard('web')->check()) {
                $cartIds = AddToCart::where('customer_id', auth()->guard('web')->user()->id)->where('is_order_done', '0')->pluck('design_id', 'id')->toArray();
                foreach ($cartIds as $key => $id) {
                    $cartId[$hashids->encode($key)] = $hashids->encode($id);
                }
            } elseif (Session::has('user_cart_data')) {
                $session_data = Session::get('user_cart_data');
                $cartCount = count($session_data);
                $cartId = $cartIds = $session_data;
                if (!empty($cartIds)) {
                    $design_ids = array();
                    foreach ($cartIds as $Id) {
                        $design_ids[] = $hashids->decode($Id)[0];
                    }
                    $designs = $query->whereIn('id', $design_ids)->get();
                }
            }

            $html = '';
            if (!empty($designs)) {
                foreach ($designs as $key => $value) {
                    $html .= '<div class="pricing-block" bis_skin_checked="1"><div class="content" bis_skin_checked="1">';
                    $v_image = [];
                    if (isset($value['design']) && $value['design'] != '') {
                        $v_image = json_decode($value['design']);
                        if (json_last_error() !== 0) {
                            $v_image[] = $value['design'];
                        }
                    }
                    if (isset($v_image) && !empty($v_image)) {
                        foreach ($v_image as $index1 => $image) {
                            if (Storage::disk('s3')->exists(DESIGN_PATH . '/' . $image)) {
                                $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image, 'design');
                                if (in_array($file_ext, ['jpeg', 'jpg', 'png'])) {
                                    $html .= '<a class="pricing-img" href="javascript:void(0);">
                                                        <img src="' . $generate_url . '" alt="">
                                                    </a>';
                                }
                            }
                        }
                    }
                    $html .= '<div class="pricing-ctnt" bis_skin_checked="1">
                                        <ul>';
                    $d_dimensions_type = "";
                    $d_dimensions_width = "";
                    if ($value['dimensions_height'] != '') {
                        $d_dimensions_type = "Height";
                        $d_dimensions_width = $value['dimensions_height'];
                    } else {
                        $d_dimensions_type = "Width";
                        $d_dimensions_width = $value['dimensions_width'];
                    }

                    $html .= '<li><strong>Size:</strong> ' . $d_dimensions_width . ' ' . $value['dimensions_type'] . '|' . $d_dimensions_type . '</li>';
                    if ($value['stitch_count'] != '') {
                        $html .= '<li><strong>Stich Count:</strong> ' . $value['stitch_count'] . '</li>';
                    }

//                    if ($value['file_type'] != '') {
//                        $html .= '<li><strong>File type:</strong> ' . $value['file_type'] . '</li>';
//                    }

                    if (isset($value['design_category']) && $value['design_category'] != '') {
                        $design_category = explode(',', $value['design_category']);
                        $categories = DesignCategory::whereIn('id', $design_category)->pluck('name')->all();
                        $design_category_text = implode(', ', $categories);
                        $html .= '<li><strong>Design Category:</strong> ' . $design_category_text . '</li>';
                    }

                    if (isset($value['file_type']) && $value['file_type'] != '') {
                        $file_type = explode(',', $value['file_type']);
                        $FileTypes = DesignFileType::whereIn('id', $file_type)->pluck('name')->all();
                        $file_type_text = implode(', ', $FileTypes);
                        if ($file_type_text != '') {
                            $html .= '<li><strong>File type:</strong> ' . $file_type_text . '</li>';
                        }
                    }

                    $price = '';
                    if ($value['is_free'] == '1') {
                        $price = 'Free';
                    } elseif ($value['discount_price'] == '' && $value['discount_price'] == null) {
                        $price = "$" . $value['price'];
                    } else {
                        $price = "$" . $value['discount_price'] . "<s class='text-danger'>$" . $value['price'] . '</s>';
                    }
                    $html .= '</ul>';
                    $html .= '</div>';
                    $html .= '</div>';
                    $html .= '<h4 class="inner-detail clearfix">';
                    $html .= '<div class="clearfix_design_name_price"><div class="clearfix_design_name">' . $value['design_name'] . '</div>';
                    $html .= '<span>' . $price . '</span> </div>';
                    if (isset($cartId) && !empty($cartId) && (false !== $removekey = array_search($hashids->encode($value['id']), $cartId))) {
                        $removeId = (auth()->guard('web')->check()) ? $removekey : $hashids->encode($value['id']);
                        $html .= '<span class="btn btn-outline-danger float-right remove_cart_design" data-id="' . $removeId . '"> Remove</span>';
                        $html .= '<span class="float-right hide" id="add_btn_' . $hashids->encode($value['id']) . '"><a href="javascript:void(0);" class="btn btn-secondary add_to_cart" data-id="' . $hashids->encode($value['id']) . '"> <span class="add_to_cart_loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span> Add to cart</a></span>';
                    } else {
                        $html .= '<span class="btn btn-outline-danger float-right remove_cart_design added_text_' . $hashids->encode($value['id']) . ' hide" data-id="' . $hashids->encode($value['id']) . '">Remove</span>';
                        $html .= '<span class="float-right" id="add_btn_' . $hashids->encode($value['id']) . '"><a href="javascript:void(0);" class="btn btn-secondary add_to_cart" data-id="' . $hashids->encode($value['id']) . '"> <span class="add_to_cart_loader hide"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-loader spin mr-2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg></span> Add to cart</a></span>';
                    }
                    $html .= '</h4>';
                    $html .= '</div>';
                }
                return response()->json([
                            'status' => 'TRUE',
                            'next' => $html,
                            'design_count' => $desginCount,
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

    public function submitEnquiry() {
        $data = Input::all();

        if (!empty($data)) {
            $validator = Validator::make($data, [
                        "newclient" => 'required',
                        "fullname" => 'required',
                        "height" => 'required',
                        "width" => 'required',
                        "sizeunit" => 'required',
                        "color" => 'required',
                        'g-recaptcha-response' => 'required|recaptcha'
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput($data);
            } else {
                // $contact = new ContactUs;
                // $contact->v_name = trim($data['v_name']);
                // $contact->v_email = trim($data['v_email']);
                // $contact->v_phone = (isset($data['v_phone']) && $data['v_phone'] != '') ? trim($data['v_phone']) : null;
                // $contact->t_message = (isset($data['t_message']) && $data['t_message'] != '') ? trim($data['t_message']) : null;
                // $contact->created_at = date('Y-m-d H:i:s');
                // $contact->updated_at = date('Y-m-d H:i:s');
                // if($contact->save()) {
                $objEmailTemplate = EmailTemplate::find(3)->toArray();
                $strTemplate = $objEmailTemplate['t_email_content'];
                $strTemplate = str_replace('[SITE_NAME]', SITE_NAME, $strTemplate);
                $strTemplate = str_replace('[FULLNAME]', trim($data['fullname']), $strTemplate);
                $strTemplate = str_replace('[HIEGHT]', trim($data['height']), $strTemplate);
                $strTemplate = str_replace('[WIDTH]', trim($data['width']), $strTemplate);
                $strTemplate = str_replace('[SIZEUNIT]', trim($data['sizeunit']), $strTemplate);
                $strTemplate = str_replace('[NO_OF_COLORS]', trim($data['color']), $strTemplate);
                $strTemplate = str_replace('[FORMAT_NEEDED]', trim($data['formate']), $strTemplate);
                $strTemplate = str_replace('[DESCRIPTION]', nl2br($data['message']), $strTemplate);

                Mail::send('emails.auth.generate-email-template', array('strTemplate' => $strTemplate), function ($message) {
                    $message->to(CONTACT_EMAIL_ID);
                    $message->replyTo(CONTACT_EMAIL_ID);
                    $message->subject('Enquiry Form');
                });
                //}
                Session::flash('success_enquiry', "Your request has been submitted successfully. Our executive will enquiry you soon.");
            }
        } else {
            Session::flash('error_enquiry', "Please try again later.");
        }

        return redirect('/' . trim($data['page_from']));
    }

    public function termsConditions() {
        // return View('terms-and-conditions');

        $cmsPages = Cms::find(2);

        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;

        return View('cms-page', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
    }

    public function privacyPolicy() {
        $cmsPages = Cms::find(3);
        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;
        return View('cms-page', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
//        return View('privacy-policy');
    }

    public function detailAboutEmbroideryOrde() {
        $cmsPages = Cms::find(7);

        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;

        return View('detail-about-embroidery', ['cmsPages' => $cmsPages, 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description]);
    }

    public function getPricing($category = '') {
        $pricing = \App\Models\PriceSettings::where('e_status', '1')->orderBy('sequence_no', 'asc')->get()->toArray();
        $Vpricing = [];
//        where('e_price_type', 'Embroidery Pricing')
        $turnaround = $this->getTurnaround();
        //$application = $this->getPricingApplication();
        $application = [];
        $record = OrderApplications::where(['is_deleted' => 0, 'type' => 'Embroidery'])->select('id', 'name')->orderBy('sequence_no', 'asc')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['name'];
            endforeach;
        endif;
        $application['embroidery'] = $res;
        $record = OrderApplications::where(['is_deleted' => 0, 'type' => 'VectorArt'])->select('id', 'name')->get();
        $res = [];
        if (isset($record) && !empty($record)) :
            foreach ($record as $val):
                $res[$val['id']] = $val['name'];
            endforeach;
        endif;
        $application['vectorArt'] = $res;
        if ($category != '') {
            if ($category == 'combos') {
                $category = '+';
            }
            $EmbIds = array_filter($application['embroidery'], function ($value) use ($category) {
                return strpos(strtolower($value), $category) !== false;
            });
            $VectorIds = array_filter($application['vectorArt'], function ($value) use ($category) {
                return strpos(strtolower($value), $category) !== false;
            });
            $EmbIds = array_keys($EmbIds);
            $VectorIds = array_keys($VectorIds);
            $pricing = \App\Models\PriceSettings::where('e_price_type', 'Embroidery Pricing')->where('e_status', '1')->whereIn('i_application_id', $EmbIds)->orderBy('sequence_no', 'asc')->get()->toArray();
            $Vpricing = \App\Models\PriceSettings::where('e_price_type', 'Vector Art Pricing')->where('e_status', '1')->whereIn('i_application_id', $VectorIds)->orderBy('sequence_no', 'asc')->get()->toArray();
            if ($category == 'vector') {
                $pricing = \App\Models\PriceSettings::where('e_price_type', 'Vector Art Pricing')->where('e_status', '1')->orderBy('sequence_no', 'asc')->get()->toArray();
            }
        }
        $cmsPages = Cms::find(11);
        $meta_title = $cmsPages->v_meta_title;
        $meta_keywords = $cmsPages->v_meta_keywords;
        $meta_description = $cmsPages->v_meta_description;
        return View('pricing', ['title' => 'Pricing', 'meta_title' => $meta_title, 'meta_keywords' => $meta_keywords, 'meta_description' => $meta_description, 'pricing' => $pricing, 'Vpricing' => $Vpricing, 'turnaround' => $turnaround, 'application' => $application, 'category' => $category]);
    }

    function searchapplicationarray($value, $array) {
        foreach ($array as $k => $val) {
            if ($val == $value) {
                return $k;
            }
        }
        return null;
    }

    public function audio() {
        return View('audio', ['title' => 'Audio Demo', 'meta_title' => 'Audio Demo']);
    }
}

?>
