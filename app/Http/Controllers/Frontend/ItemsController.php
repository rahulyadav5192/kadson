<?php



namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\ContactDetails;
use App\Models\CompanyProfile;
use App\Models\Categories;
use App\Models\ProductItems;
use App\Models\Product;
use App\Models\ItemImages;
use App\Models\MetaTags;

use Illuminate\Support\Facades\Session;
use Auth;
use Mail;
use Illuminate\Support\Facades\DB;



class ItemsController extends Controller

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

     public function product()
     {
         $contact_details    =   ContactDetails::find(1);
         $company_profile    =   CompanyProfile::find(1);
         $meta_tags          =   MetaTags::find(2);
         $noindex            =   1;
         $categories         =   Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
         return view('frontend.single_product', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'noindex'));
        //  return view('frontend.single_product', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'noindex'));
     }
    public function index($item)
    { 

        $contact_details     =   ContactDetails::find(1);
        $categories          =   Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        if (is_numeric($item)) {
            $item_id = $item;
        } else {
            $meta_details = MetaTags::where('slug', $item)->where('status', 1)->get();
            if (isset($meta_details[0])) {
                if (isset($meta_details[0]->item_id) & $meta_details[0]->item_id != '') {
                    $item_id = $meta_details[0]->item_id;
                }
            } else {
                return view('frontend.page_not_found', compact('contact_details'));
            }
        }

        $items               =   ProductItems::select(
            'product_items.id as item_id',
            'product_items.name',
            'products.name as product_name',
            'product_items.price',
            'product_items.description',
            'product_items.specification',
            'product_items.availability',
            'product_items.available_stock_count',
            'products.category_id',
            'product_items.online_selling'
        )

            ->leftJoin('products', 'product_items.product_id', '=', 'products.id')
            ->where('product_items.id', $item_id)
            ->where('product_items.status', 1)
            ->where('product_items.availability', '<>', 2)
            ->first();


        if (!$items) {
            return back()->with('error', 'This item not available now');
        }

        $category            =   Categories::find($items->category_id);
        $item_images         =   ItemImages::select(
            'item_images.image',
            'item_images.product_image_small',
            'item_images.name',
            'meta_tags.slug',
            'meta_tags.item_id',
            'meta_tags.tag'
        )
            ->leftJoin('meta_tags', 'meta_tags.item_id', '=', 'item_images.item_id')
            ->where('item_images.status', 1)
            ->where('meta_tags.status', 1)
            ->where('item_images.item_id', $item_id)
            ->orderBy('order_no', 'ASC')
            ->get();
        // $item_images        =   ItemImages::where('item_id',$item_id)->where('status',1)->get();
        $meta_tags          =   MetaTags::where('status', 1)->where('item_id', $item_id)->first();
        $relatedProducts    =   ProductItems::select(
            'product_items.id as id',
            'product_items.name',
            'products.name as product_name',
            'product_items.price',
            'product_items.image',
            'products.category_id',
            'meta_tags.slug',
            'meta_tags.item_id',
            'meta_tags.status as slug_status',
            'meta_tags.tag'

        )

            ->leftJoin('products', 'product_items.product_id', '=', 'products.id')
            ->leftJoin('meta_tags', 'meta_tags.item_id', '=', 'product_items.id')
            ->where('products.category_id', $items->category_id)
            ->where('product_items.id', '<>', $item_id)
            ->where('product_items.status', 1)
            ->where('product_items.availability', 1)
            ->limit(5)
            ->get();

        $relatedCategories         =   Categories::select(
            'categories.id',
            'categories.name',
            'categories.image',
            'meta_tags.slug',
        )
            ->leftJoin('meta_tags', 'meta_tags.category_id', '=', 'categories.id')
            
            ->where('show_in_menu', 1)
            ->where('categories.status', 1)
            ->where('categories.id', '<>', $items->category_id)
            ->orderBy('order_no', 'ASC')
            ->get();



        $reviewDetails        =   ReviewComments::select(
            'review_comments.name',
            'review_comments.comment',
            'review_comments.user_id',
            'review_stars.star',
            'review_comments.created_at'

        )
            ->leftJoin('review_stars', 'review_comments.review_star_id', '=', 'review_stars.id')
            ->where('review_comments.confirm', 1)
            ->where('review_stars.product_id', $item_id)
            ->get();


        $totalStars = 0;
        for ($n = 0; $n < count($reviewDetails); $n++) {
            $totalStars += $reviewDetails[$n]['star'];
        }
        if (count($reviewDetails) > 0)
            $averageStars = $totalStars / count($reviewDetails);
        else
            $averageStars = 0;


        // ProductItems::select(
        //                                     'product_items.product_id',
        //                                     'product_items.name',
        //                                     'product_items.price',
        //                                     'product_items.image',
        //                                     'product_items.online_selling',
        //                                     // 'meta_tags.slug',
        //                                     // 'meta_tags.item_id',
        //                                     // 'meta_tags.status as slug_status'
        //                                 )
        //                                 ->leftJoin('products','product_items.product_id','=','products.id')
        //                                 // ->leftJoin('meta_tags', 'meta_tags.item_id', '=', 'product_items.id')
        //                                 ->where('products.category_ida',$items->category_id)
        //                                 ->where('product_items.status',1)
        //                                 ->where('product_items.availability',1)
        //                                 ->limit(5)
        //                                 ->get();

        // echo'<prE>';die(print_r( $relatedProducts));

        $disabled_dates     =   DisabledDate::select(DB::raw('DATE_FORMAT(disabled_date,"%Y-%m-%d") AS disabled_date'))
            ->pluck('disabled_date')
            ->toArray();
        $disabled_new_dates     = [];
        foreach ($disabled_dates as $value) {
            $disabled_new_dates[] = date('Y-n-j', strtotime($value));
            //$disabled_new_dates=explode(' ',$value)[0];
        }
        

        if (isset($items['category_id']) && $items['category_id'] == 13) {

            return view('frontend.venue_details', compact('contact_details', 'category', 'categories', 'items', 'item_images', 'disabled_new_dates', 'meta_tags'));
        } else { 
            return view('frontend.item_details', compact('contact_details', 'category', 'categories', 'items', 'item_images', 'disabled_new_dates', 'meta_tags', 'relatedProducts', 'relatedCategories', 'reviewDetails', 'averageStars'));
        }
    }

    public function getTimeSlots($dropdown, $day)
    {
        $time_slots = TimeSlots::where('day', $day)
            ->where('status', 1)
            ->pluck("time_slots", "id");
        return json_encode($time_slots);
    }

    public function filterItems(Request $request)
    {

        $contact_details    =   ContactDetails::find(1);
        $categories         =   Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        $category           =   Categories::find($request->category_id);
        $products           =   Product::where('status', 1)->where('category_id', $request->category_id)->orderBy('products.order_no', 'ASC')->get();
        $item_images        =   ItemImages::where('item_id', $request->category_id)->where('status', 1)->get();
        $arrproductsIds     =   $request->products;
        $meta_tags          =   MetaTags::where('status', 1)->where('category_id', $request->category_id)->first();
        $query              =   ProductItems::select(
            'product_items.id',
            'product_items.product_id',
            'product_items.name',
            'product_items.quantity',
            'product_items.price',
            'product_items.available_stock_count',
            'product_items.image',
            'product_items.description',
            'product_items.id as item_id',
            'product_items.availability',
            'product_items.is_basic',
            'product_items.is_professional',
            'meta_tags.slug',
            'meta_tags.item_id',
            'meta_tags.status as slug_status',
            'meta_tags.tag'

        )

            ->leftJoin('products', 'product_items.product_id', '=', 'products.id')
            ->leftJoin('meta_tags', 'meta_tags.item_id', '=', 'product_items.id');
        if ($arrproductsIds != '') {
            $query->wherein('product_items.product_id', $arrproductsIds);
        }

        $ids = array();
        $product_items_all = array();
        $product_items_basic = array();
        $product_items_professional = array();
        foreach ($categories as $element) {
            $ids[] = $element->id;
        }

        $query->where('product_items.status', 1)
            ->where('products.category_id', $request->category_id);


        if (isset($request->min) && isset($request->max) && $request->type == 'basic') {
            $query->whereBetween('price', [$request->min, $request->max]);
            // $query->whereRaw('price >= ', $request->min);
            // $query->whereRaw('price <= ', $request->max);
            $query->where('products.category_id', '<>', 13); //venue booking
        } else {
            $query->whereBetween('price', [$request->min, $request->max]);
            // $query->whereRaw('price >= ?', $request->min);
            // $query->whereRaw('price <= ?', $request->max);
        }

        if (isset($request->type)) {
            if ($request->type == 'basic') {
                $query->where('product_items.is_basic', 1);
            } else if ($request->type == 'professional') {
                $query->where('product_items.is_professional', 1);
            }
        }

        if ($request->type == 'basic') {
            $query->where('product_items.availability', 1);
            $product_items_basic = $query->orderBy('product_items.order_no', 'ASC')
                ->paginate(
                    $perPage = 12,
                    $columns = ['*'],
                    $pageName = 'product_items'
                )->appends(request()->except('page'));
        }

        if ($request->type == 'professional') {
            $product_items_professional = $query->orderBy('product_items.order_no', 'ASC')
                ->paginate(
                    $perPage = 12,
                    $columns = ['*'],
                    $pageName = 'product_items'
                )->appends(request()->except('page'));
        }
         if ($request->type == 'all') {
            $product_items_all = $query->orderBy('product_items.order_no', 'ASC')
                            ->paginate(
                                $perPage = 12,
                                $columns = ['*'],
                                $pageName = 'product_items'
                            )->appends(request()->except('page'));

                            // echo'<pre>'; die(print_r( $product_items_all));
        }
        if (!isset($request->type)) {
            $product_items_basic = $query->orderBy('product_items.order_no', 'ASC')
                ->paginate(
                    $perPage = 12,
                    $columns = ['*'],
                    $pageName = 'product_items'
                )->appends(request()->except('page'));
        }

        return view('frontend.category_details', compact('contact_details', 'category', 'categories', 'products', 'product_items_basic', 'product_items_professional','product_items_all','meta_tags'));
    }
    function packageDetails()
    {
        $contact_details    =   ContactDetails::find(1);
        $company_profile    =   CompanyProfile::find(1);
        $categories         =   Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.package_details', compact('contact_details', 'company_profile', 'categories'));
    }
    function submitReview(Request $request)
    {


        if (Auth::guard('customers')->check()) {
            $userId = Auth::guard('customers')->user()->id;
            $ReviewStars = ReviewStars::create([
                'user_id'       => $userId,
                'product_id'       => $request->product_id,
                'star'          => $request->star

            ]);
            if ($ReviewStars->id) {


                ReviewComments::create([
                    'user_id'           => $userId,
                    'review_star_id'    => $ReviewStars->id,
                    'confirm'           => 0,
                    'comment'           => $request->comment,
                    'name'              => $request->name

                ]);

                $Product                        =   ProductItems::find($request->product_id);
                $mailContent                    =   array();
                $mailContent['product_name']    =   $Product->name;
                $mailContent['name']            =   $request->name;
                $mailContent['comment']         =   $request->comment;
                $mailContent['star']            =   $request->star;
                $mailContent['subject']         =   'New Review Received';
                $mailContent['message']         =   'New Review Received';

                $subject = 'New Review Received';
                $email = 'noreply.myeventstore@gmail.com';
                try {
                    Mail::send(
                        'Mails.product_review',
                        compact('mailContent'),
                        function ($message) use ($subject, $email) {
                            $message->from($email, 'My Event Store');
                            // $message->to('puremagictest@gmail.com')->subject($subject);
                            // $message->cc(['vishnupriya325@gmail.com'], 'My Event Store');
                            $message->to('info@myeventstore.co')->subject($subject);
                            $message->cc(['operations@puremagic.me', 'cardozs@puremagic.me'], 'My Event Store');
                        }
                    );
                    $return = 1;
                } catch (\Exception $e) {
                }
                return $return;
            }
        } else {
            return 0;
        }
    }
}
