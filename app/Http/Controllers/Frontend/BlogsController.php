<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\ContactDetails;
use App\Models\CompanyProfile;
use App\Models\Categories;
use App\Models\Banners;
use App\Models\ProductItems;
use App\Models\ContactUs;
use App\Models\Subscribers;
use App\Models\MetaTags;
use App\Models\BlogCategory;
use App\Models\Blog;
use App\Models\BlogSections;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogsController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        date_default_timezone_set('Asia/Dubai');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $contact_details    =   ContactDetails::find(1);
        $company_profile    =   CompanyProfile::find(5);
        $categories         =   Categories::where('status', 1)->where('show_category', 1)->orderBy('order_no', 'ASC')->get();
        $contact_details    =   ContactDetails::find(1);
        $meta_tags           =   MetaTags::find(201);
        $blog_categories    =   BlogCategory::where('status', 1)->get();
        // $blogs              =   Blog::where('status',1)->orderBy('blog_date','DESC')->get();


        $blogs         =   Blog::select(
            'blogs.*',
            'meta_tags.slug',
            'meta_tags.item_id'
        )
            ->leftJoin('meta_tags', 'meta_tags.blog_id', '=', 'blogs.id')
            ->where('blogs.status', 1)
            ->orderBy('order_no', 'ASC')
            ->get();
        return view('frontend.blogs', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'blog_categories', 'blogs'));
    }

    public function details($blog_id)
    {
        $contact_details    =   ContactDetails::find(1);
        $blog_categories         =   BlogCategory::select(
            'blog_categories.*',
            'meta_tags.slug',
            'meta_tags.item_id'  )
            ->leftJoin('meta_tags', 'meta_tags.blog_category_id', '=', 'blog_categories.id')
            ->where('blog_categories.status', 1)
            ->orderBy('order_no', 'ASC')
            ->get();

        $requestedSlug = $blog_id;
        if (is_numeric($blog_id)) {
            $blog_id = (int) $blog_id;
        } else {
            $meta_details = MetaTags::where('slug', $blog_id)->where('status', 1)->get();
            if (isset($meta_details[0])) {
                if (isset($meta_details[0]->blog_id) & $meta_details[0]->blog_id != '') {
                    $blog_id = $meta_details[0]->blog_id;
                }
            } elseif (preg_match('/-(\d+)$/', $blog_id, $matches)) {
                $blog_id = (int) $matches[1];
            } else {
                return view('frontend.page_not_found', compact('contact_details'));
            }
        }
        $blog               =   Blog::find($blog_id);
        if (!$blog) {
            return view('frontend.page_not_found', compact('contact_details'));
        }
        // $blogs              =   Blog::where('status',1)->where('id','<>',$blog_id)->orderBy('blog_date','DESC')->get();

        $blogs         =   Blog::select(
            'blogs.*',
            'meta_tags.slug',
            'meta_tags.item_id'
        )
            ->leftJoin('meta_tags', 'meta_tags.blog_id', '=', 'blogs.id')
            ->where('blogs.status', 1)
            ->where('blogs.id', '<>', $blog_id)
            ->orderBy('blog_date', 'DESC')
            ->get();
        $blog_sections      =   BlogSections::where('blog_id', $blog_id)->where('status', 1)->orderBy('order_no', 'ASC')->get();
        $category_wise_details = Blog::select(
            'blogs.blog_name',
            'blogs.category_id',
            'blogs.id',
            'meta_tags.slug',
            'meta_tags.item_id'
        )
            ->leftJoin('blog_categories', 'blog_categories.id', '=', 'blogs.category_id')
            ->leftJoin('meta_tags', 'meta_tags.blog_id', '=', 'blogs.id')
            ->where('blog_categories.status', 1)
            ->get();
        $arrCategoryWise = array();
        foreach ($category_wise_details as $key1 => $obj) {
            $arrCategoryWise[$obj->category_id][] = $obj;
        }
        $meta_tags          =   MetaTags::where('status', 1)->where('blog_id', $blog_id)->first();
        $canonicalSlug = !empty(optional($meta_tags)->slug)
            ? $meta_tags->slug
            : Str::slug($blog->blog_name ?: 'blog') . '-' . $blog->id;
        if (!is_numeric($requestedSlug) && $requestedSlug !== $canonicalSlug) {
            return redirect()->route('blog.detail', ['slug' => $canonicalSlug], 301);
        }


        return view('frontend.blog_details', compact('contact_details', 'meta_tags', 'blog_categories', 'blog', 'blog_sections', 'blogs', 'arrCategoryWise'));
    }
    function ShowCategoryWiseBlogs($category_id)
    {
        $requestedSlug = $category_id;
        $contact_details    =   ContactDetails::find(1);

         if (is_numeric($category_id)) {
            $category_id = $category_id;
        } else { 
            $meta_details = MetaTags::where('slug', $category_id)->where('status', 1)->first();
        //   echo'<pre>'; die(print_r( $meta_details ));
            if (isset($meta_details['blog_category_id'])) { 
                if (isset($meta_details['blog_category_id']) & $meta_details['blog_category_id'] != '') {
                    $category_id =$meta_details['blog_category_id'];
                }
            } elseif (preg_match('/-(\d+)$/', $category_id, $matches)) {
                $category_id = (int) $matches[1];
            } else {
                return view('frontend.page_not_found', compact('contact_details'));
            }
        }
       

        $blog_categories    =   BlogCategory::where('status', 1)->get();
        $blogs              =   Blog::select(
            'blogs.*',
            'meta_tags.slug',
            'meta_tags.item_id'

        )
            ->leftJoin('blog_categories', 'blogs.category_id', '=', 'blog_categories.id')
            ->leftJoin('meta_tags', 'meta_tags.blog_id', '=', 'blogs.id')
            ->where('blogs.status', 1)
            ->where('blog_categories.status', 1)
            ->where('blogs.category_id', $category_id)
            ->orderBy('blogs.blog_date', 'DESC')
            ->get(); 
        $blogs_categories   =   BlogCategory::select(
            'blog_categories.category_name',
            'blog_categories.id',
             DB::raw('COUNT(blogs.id) as blog_count'),
              'meta_tags.slug',
            'meta_tags.blog_category_id as blog_category_id'
        )
            ->leftJoin('blogs', 'blog_categories.id', '=', 'blogs.category_id')
            ->leftJoin('meta_tags', 'meta_tags.blog_category_id', '=', 'blog_categories.id')
            ->where('blog_categories.status', 1)
            ->groupBy('blog_categories.id', 'blog_categories.category_name','meta_tags.blog_category_id','meta_tags.slug')
            ->get()->toArray();
// echo'<pre>'; die(print_R( $blogs_categories ));

        $currentCategory = BlogCategory::find($category_id);
        if ($currentCategory) {
            $categoryMeta = MetaTags::where('status', 1)->where('blog_category_id', $category_id)->first();
            $canonicalSlug = !empty(optional($categoryMeta)->slug)
                ? $categoryMeta->slug
                : Str::slug($currentCategory->category_name ?: 'category') . '-' . $currentCategory->id;

            if (!is_numeric($requestedSlug) && $requestedSlug !== $canonicalSlug) {
                return redirect()->route('blog.category', ['slug' => $canonicalSlug], 301);
            }
        }

        return view('frontend.blog_category_page', compact('contact_details', 'blogs', 'blogs_categories'));
    }
}
