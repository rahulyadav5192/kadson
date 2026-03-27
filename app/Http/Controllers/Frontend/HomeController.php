<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Redirect;
use Illuminate\Http\Request;

use App\Models\ContactDetails;
use App\Models\CompanyProfile;
use App\Models\Categories;
use App\Models\Banners;
use App\Models\ProductItems;
use App\Models\ContactUs;
use App\Models\Subscribers;
use App\Models\MetaTags;
use App\Models\StickyImages;
use App\Models\FeaturedProducts;
use App\Models\ItemImages;

use App\Models\Brands;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\ActiveCampaignScripts;
use App\Models\Nationals;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\SubCategories;
use App\Models\Testimonials;
use App\Models\Catalogue;
class HomeController extends Controller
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
        // Cache frequently accessed data
        $contact_details = ContactDetails::find(1);

        $categories = Categories::select(
                'categories.id',
                'categories.name',
                'categories.image',
                'meta_tags.slug',
                'meta_tags.item_id',
                'meta_tags.tag'
            )
                ->leftJoin('meta_tags', 'meta_tags.category_id', '=', 'categories.id')
                ->where('categories.status', 1)
                ->orderBy('order_no', 'ASC')
                ->get();

        $banners = Banners::where('status', 1)->orderBy('order_no', 'ASC')->get();

        $sticky_images = StickyImages::where('status', 1)->orderBy('id', 'ASC')->get();

        $featured_products = FeaturedProducts::select(
                'product_items.image',
                'product_items.name',
                'product_items.id',
                'meta_tags.slug',
                'meta_tags.item_id',
                'meta_tags.status as slug_status',
                'meta_tags.tag'
            )
                ->leftJoin('product_items', 'featured_products.product_items_id', '=', 'product_items.id')
                ->leftJoin('meta_tags', 'meta_tags.item_id', '=', 'product_items.id')
                ->where('featured_products.status', 1)
                ->orderBy('featured_products.order_no', 'ASC')
                ->get();

        $featured_categories = Categories::where('status', 1)->WhereIn('id', [9, 10])->orderBy('order_no', 'ASC')->get();

        $meta_tags = MetaTags::find(1);

        $Brands = Brands::where('status', 1)->orderBy('order_no', 'ASC')->get();

        $blogs = Blog::select(
                'blogs.*',
                'meta_tags.slug',
                'meta_tags.item_id'
            )
                ->leftJoin('meta_tags', 'meta_tags.blog_id', '=', 'blogs.id')
                ->where('blogs.status', 1)
                ->orderBy('id', 'desc')
                ->limit(3)
                ->get();

        $testimonials = Testimonials::where('status', 1)
            ->orderBy('order_no', 'ASC')
            ->limit(3)
            ->get();

        $homeCategories = Categories::select('categories.id', 'categories.name')
            ->join('product_items', function ($join) {
                $join->on('product_items.category_id', '=', 'categories.id')
                    ->where('product_items.status', 1);
            })
            ->where('categories.status', 1)
            ->groupBy('categories.id', 'categories.name')
            ->orderByRaw('COUNT(product_items.id) DESC')
            ->orderBy('categories.order_no', 'ASC')
            ->limit(5)
            ->get();

        $categoryProducts = [];
        foreach ($homeCategories as $category) {
            $categoryProducts[$category->id] = ProductItems::where('status', 1)
                ->where('category_id', $category->id)
                ->orderBy('order_no', 'ASC')
                ->limit(4)
                ->get(['id', 'name', 'description', 'image', 'category_id']);
        }

        return view('frontend.index', compact(
            'contact_details',
            'categories',
            'banners',
            'featured_categories',
            'meta_tags',
            'sticky_images',
            'featured_products',
            'Brands',
            'blogs',
            'testimonials',
            'homeCategories',
            'categoryProducts'
        ));
    }

    public function generalPage($page_id)
    {
        $contact_details = ContactDetails::find(1);
        $company_profile = CompanyProfile::find($page_id);
        $noindex = 1;
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.general_page', compact('contact_details', 'company_profile', 'categories', 'noindex'));
    }

    public function aboutUs()
    {
        $contact_details = ContactDetails::find(1);
        $company_profile = CompanyProfile::find(1);
        $meta_tags = MetaTags::find(2);
        $noindex = 1;
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        $testimonials = Testimonials::where('status', 1)
            ->orderBy('order_no', 'ASC')
            ->limit(3)
            ->get();
        return view('frontend.about_us', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'noindex', 'testimonials'));
    }

    public function privacyPolicy()
    {
        $contact_details = ContactDetails::find(1);
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        $company_profile = CompanyProfile::find(2);
        $meta_tags = MetaTags::find(2);
        $noindex = 1;

        return view('frontend.privacy_policy', compact(
            'contact_details',
            'categories',
            'company_profile',
            'meta_tags',
            'noindex'
        ));
    }

    public function products()
    {
        $contact_details = ContactDetails::find(1);
        $company_profile = CompanyProfile::find(1);
        $meta_tags = MetaTags::find(2);
        $noindex = 1;
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.products', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'noindex'));
    }

    public function productsListing(Request $request)
    {
        $contact_details = ContactDetails::find(1);
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get(['id', 'name']);
        $meta_tags = MetaTags::find(2);
        $selectedSort = $request->input('sort', 'recommended');
        if (!in_array($selectedSort, ['recommended', 'new_to_old', 'old_to_new'], true)) {
            $selectedSort = 'recommended';
        }

        $selectedCategories = collect((array) $request->input('categories', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
        $productQuery = ProductItems::where('status', 1);

        if (!empty($selectedCategories)) {
            $productQuery->whereIn('category_id', $selectedCategories);
        }

        if ($selectedSort === 'new_to_old') {
            $productQuery->orderBy('id', 'DESC');
        } elseif ($selectedSort === 'old_to_new') {
            $productQuery->orderBy('id', 'ASC');
        } else {
            $productQuery->orderBy('order_no', 'ASC')->orderBy('id', 'DESC');
        }

        $products = $productQuery
            ->paginate(15)
            ->appends($request->query());

        return view('frontend.prodlist', compact(
            'contact_details',
            'categories',
            'products',
            'meta_tags',
            'selectedSort',
            'selectedCategories'
        ));
    }

    public function blogListing(Request $request)
    {
        $contact_details = ContactDetails::find(1);
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        $meta_tags = MetaTags::find(201);
        $selectedCategory = (string) $request->query('category', '');

        $selectedCategoryId = null;
        if ($selectedCategory !== '') {
            if (is_numeric($selectedCategory)) {
                $selectedCategoryId = (int) $selectedCategory;
            } else {
                $categoryMeta = MetaTags::where('slug', $selectedCategory)
                    ->where('status', 1)
                    ->whereNotNull('blog_category_id')
                    ->first();

                if (!empty($categoryMeta?->blog_category_id)) {
                    $selectedCategoryId = (int) $categoryMeta->blog_category_id;
                } elseif (preg_match('/-(\d+)$/', $selectedCategory, $matches)) {
                    $selectedCategoryId = (int) $matches[1];
                }
            }

            if ($selectedCategoryId) {
                $exists = BlogCategory::where('id', $selectedCategoryId)
                    ->where('status', 1)
                    ->exists();
                if (!$exists) {
                    $selectedCategoryId = null;
                }
            }
        }

        $blogs = Blog::select(
                'blogs.*',
                'meta_tags.slug',
                'meta_tags.item_id'
            )
            ->leftJoin('meta_tags', 'meta_tags.blog_id', '=', 'blogs.id')
            ->where('blogs.status', 1)
            ->when($selectedCategoryId, function ($query) use ($selectedCategoryId) {
                $query->where('blogs.category_id', $selectedCategoryId);
            })
            ->orderBy('blogs.blog_date', 'DESC')
            ->orderBy('blogs.order_no', 'ASC')
            ->get();

        $recentBlogs = $blogs->take(3);

        return view('frontend.blogs', compact('contact_details', 'categories', 'meta_tags', 'blogs', 'recentBlogs'));
    }

    public function cataloguesListing()
    {
        $contact_details = ContactDetails::find(1);
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get(['id', 'name']);
        $meta_tags = MetaTags::find(2);

        $catalogues = Catalogue::where('status', 1)
            ->orderBy('order_no', 'ASC')
            ->orderBy('id', 'DESC')
            ->paginate(12);

        return view('frontend.catalogues', compact(
            'contact_details',
            'categories',
            'meta_tags',
            'catalogues'
        ));
    }

    public function productDetail($slug)
    {
        $contact_details = ContactDetails::find(1);
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get(['id', 'name']);

        $productId = null;
        $metaTag = MetaTags::where('slug', $slug)
            ->where('status', 1)
            ->whereNotNull('item_id')
            ->first();

        if ($metaTag && !empty($metaTag->item_id)) {
            $productId = (int) $metaTag->item_id;
        } elseif (preg_match('/-(\d+)$/', $slug, $matches)) {
            $productId = (int) $matches[1];
        } elseif (is_numeric($slug)) {
            $productId = (int) $slug;
        }

        $product = null;
        if ($productId) {
            $product = ProductItems::where('status', 1)->where('id', $productId)->first();
        }

        if (!$product) {
            abort(404);
        }

        $canonicalSlug = (!empty($metaTag?->slug))
            ? $metaTag->slug
            : Str::slug($product->name ?: 'product') . '-' . $product->id;

        if ($slug !== $canonicalSlug) {
            return redirect()->route('product.detail', ['slug' => $canonicalSlug], 301);
        }

        $galleryImages = collect();
        if (!empty($product->image)) {
            $galleryImages->push(asset('uploads/product_items/' . $product->image));
        }

        $itemImages = ItemImages::where('item_id', $product->id)
            ->where('status', 1)
            ->orderBy('order_no', 'ASC')
            ->limit(4)
            ->get(['image']);

        foreach ($itemImages as $itemImage) {
            if (!empty($itemImage->image)) {
                $galleryImages->push(asset('uploads/product_items/' . $itemImage->image));
            }
        }

        $galleryImages = $galleryImages->filter()->unique()->values();
        if ($galleryImages->isEmpty()) {
            $galleryImages->push(asset('assets/images/backgrounds/hero-bg.jpg'));
        }

        $relatedProducts = ProductItems::where('status', 1)
            ->where('id', '<>', $product->id)
            ->when($product->category_id, function ($query) use ($product) {
                $query->where('category_id', $product->category_id);
            })
            ->orderBy('order_no', 'ASC')
            ->limit(4)
            ->get(['id', 'name', 'description', 'image']);

        if ($relatedProducts->count() < 4) {
            $usedIds = $relatedProducts->pluck('id')->push($product->id)->all();
            $extra = ProductItems::where('status', 1)
                ->whereNotIn('id', $usedIds)
                ->orderBy('order_no', 'ASC')
                ->limit(4 - $relatedProducts->count())
                ->get(['id', 'name', 'description', 'image']);
            $relatedProducts = $relatedProducts->concat($extra)->values();
        }

        return view('frontend.proddetail', compact(
            'contact_details',
            'categories',
            'product',
            'galleryImages',
            'relatedProducts'
        ));
    }

    public function solutions()
    {
        $contact_details = ContactDetails::find(1);
        $company_profile = CompanyProfile::find(1);
        $meta_tags = MetaTags::find(2);
        $noindex = 1;
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.solutions_page', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'noindex'));
    }

    public function termsAndConditions()
    {
        $contact_details = ContactDetails::find(1);
        $company_profile = CompanyProfile::find(3);
        $meta_tags = MetaTags::find(4);
        $noindex = 1;
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.general_page', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'noindex'));
    }

    public function rentalPolicy()
    {
        $contact_details = ContactDetails::find(1);
        $company_profile = CompanyProfile::find(4);
        $meta_tags = MetaTags::find(5);
        $noindex = 1;
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.general_page', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'noindex'));
    }

    public function cancellationPolicy()
    {
        $contact_details = ContactDetails::find(1);
        $company_profile = CompanyProfile::find(5);
        $meta_tags = MetaTags::find(6);
        $noindex = 1;
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.general_page', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'noindex'));
    }

    public function contactus()
    {
        $contact_details = ContactDetails::find(1);
        $meta_tags = MetaTags::find(7);
        $noindex = 1;
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.contact_page', compact('contact_details', 'categories', 'meta_tags', 'noindex'));
    }

    public function cart()
    {
        $contact_details = ContactDetails::find(1);
        $categories = Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        $meta_tags = MetaTags::find(8);
        $noindex = 1;

        $cart = session('enquiry_cart', []);
        $productIds = array_map('intval', array_keys($cart));
        $products = collect();

        if (!empty($productIds)) {
            $products = ProductItems::where('status', 1)
                ->whereIn('id', $productIds)
                ->get(['id', 'name', 'image', 'category_id', 'base_material']);
        }

        $categoryNames = Categories::whereIn('id', $products->pluck('category_id')->filter()->unique()->values()->all())
            ->pluck('name', 'id');

        $cartItems = $products->map(function ($product) use ($cart, $categoryNames) {
            $entry = $cart[$product->id] ?? 1;
            $quantity = 1;
            $engravingDetails = null;
            if (is_array($entry)) {
                $quantity = max(1, (int) ($entry['quantity'] ?? 1));
                $engravingDetails = trim((string) ($entry['engraving_details'] ?? ''));
                $engravingDetails = $engravingDetails !== '' ? $engravingDetails : null;
            } else {
                $quantity = max(1, (int) $entry);
            }

            return (object) [
                'id' => $product->id,
                'name' => $product->name,
                'image' => $product->image,
                'category_name' => $categoryNames[$product->category_id] ?? 'Product',
                'base_material' => $product->base_material,
                'quantity' => $quantity,
                'engraving_details' => $engravingDetails,
            ];
        })->values();

        $totalUnits = (int) $cartItems->sum('quantity');

        return view('frontend.cart', compact('contact_details', 'categories', 'meta_tags', 'noindex', 'cartItems', 'totalUnits'));
    }

    public function addToEnquiryCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:product_items,id',
            'quantity' => 'nullable|integer|min:1|max:10000',
            'engraving_details' => 'nullable|string|max:2000',
        ]);

        $product = ProductItems::where('id', $request->product_id)->where('status', 1)->first();
        if (!$product) {
            return redirect()->back()->with('error', 'Product not available.');
        }

        $qty = (int) ($request->quantity ?? 1);
        $engravingDetails = trim((string) $request->input('engraving_details', ''));
        $cart = session('enquiry_cart', []);
        $existingEntry = $cart[$product->id] ?? null;

        $existingQty = 0;
        $existingEngraving = '';
        if (is_array($existingEntry)) {
            $existingQty = max(0, (int) ($existingEntry['quantity'] ?? 0));
            $existingEngraving = trim((string) ($existingEntry['engraving_details'] ?? ''));
        } else {
            $existingQty = max(0, (int) $existingEntry);
        }

        $cart[$product->id] = [
            'quantity' => max(1, $existingQty + $qty),
            'engraving_details' => $engravingDetails !== '' ? $engravingDetails : $existingEngraving,
        ];
        session(['enquiry_cart' => $cart]);

        return redirect('/cart')->with('success', 'Product added to enquiry cart.');
    }

    public function updateEnquiryCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0|max:10000',
        ]);

        $cart = session('enquiry_cart', []);
        $productId = (int) $request->product_id;
        $qty = (int) $request->quantity;

        if (!array_key_exists($productId, $cart)) {
            return redirect('/cart');
        }

        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $existingEntry = $cart[$productId];
            $engravingDetails = '';
            if (is_array($existingEntry)) {
                $engravingDetails = trim((string) ($existingEntry['engraving_details'] ?? ''));
            }
            $cart[$productId] = [
                'quantity' => $qty,
                'engraving_details' => $engravingDetails,
            ];
        }

        session(['enquiry_cart' => $cart]);
        return redirect('/cart');
    }

    public function removeEnquiryCartItem($productId)
    {
        $cart = session('enquiry_cart', []);
        unset($cart[(int) $productId]);
        session(['enquiry_cart' => $cart]);
        return redirect('/cart');
    }

    public function clearEnquiryCart()
    {
        session()->forget('enquiry_cart');
        return redirect('/cart');
    }

    public function submitCartEnquiry(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact_no' => 'required|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $cart = session('enquiry_cart', []);
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Your enquiry cart is empty.');
        }

        $productIds = array_map('intval', array_keys($cart));
        $products = ProductItems::whereIn('id', $productIds)->where('status', 1)->get(['id', 'name']);
        if ($products->isEmpty()) {
            return redirect('/cart')->with('error', 'No valid products found in your enquiry cart.');
        }

        $hasProductIdColumn = Schema::hasTable('contact_us') && Schema::hasColumn('contact_us', 'product_id');

        $productSummaryLines = [];
        foreach ($products as $product) {
            $entry = $cart[$product->id] ?? 1;
            $itemQty = 1;
            $engravingDetails = '';

            if (is_array($entry)) {
                $itemQty = max(1, (int) ($entry['quantity'] ?? 1));
                $engravingDetails = trim((string) ($entry['engraving_details'] ?? ''));
            } else {
                $itemQty = max(1, (int) $entry);
            }

            $line = '- Product ID: ' . $product->id . ' | Name: ' . ($product->name ?: 'Product') . ' | Qty: ' . $itemQty;
            if ($engravingDetails !== '') {
                $line .= ' | Engraving: ' . $engravingDetails;
            }
            $productSummaryLines[] = $line;
        }

        $message = trim((string) $request->message);
        if (!empty($productSummaryLines)) {
            $message .= "\n\nEnquiry Products:\n" . implode("\n", $productSummaryLines);
        }

        $payload = [
            'name' => $request->name,
            'contact_no' => $request->contact_no,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $message,
            'status' => 0,
            'brand_id' => 1,
        ];

        if ($hasProductIdColumn) {
            // Keep backward compatibility by storing the first product id.
            $payload['product_id'] = (int) $products->first()->id;
        }

        ContactUs::create($payload);

        session()->forget('enquiry_cart');
        return redirect('/cart')->with('success', 'Thank you for your enquiry. Our team will contact you shortly.');
    }

    public function submitContactUs(Request $request)
{
    // Get brand_id from request or default to 1
    $brand_id = $request->has('brand_id') && $request->brand_id != '' ? $request->brand_id : 1;

    // Get brand information
    $brand = Brands::find($brand_id);
    $brand_name = $brand ? $brand->name : 'Default Brand';

    // Get contact details
    $contact_details = ContactDetails::find(1);

    // Save enquiry
    $contact = ContactUs::create([
        'name'       => $request->name,
        'contact_no' => $request->contact_no,
        'email'      => $request->email,
        'subject'    => $request->subject,
        'message'    => $request->message,
        'status'     => 0,
        'brand_id'   => $brand_id,
    ]);

    $emailSent  = false;
    $emailError = null;

    try {
        $client = new Client();

        $htmlContent = '
        <div style="font-family:Arial,sans-serif;background:#f5f7fa;padding:20px">
            <div style="max-width:600px;margin:auto;background:#ffffff;border-radius:8px;overflow:hidden">
                <div style="background:#0f766e;color:#ffffff;padding:20px;text-align:center">
                    <h2 style="margin:0">New Contact Enquiry</h2>
                    <p style="margin:5px 0">' . e($brand_name) . '</p>
                </div>

                <div style="padding:20px;color:#111827">
                    <p><strong>Name:</strong> ' . e($request->name) . '</p>
                    <p><strong>Email:</strong> ' . e($request->email) . '</p>
                    <p><strong>Contact No:</strong> ' . e($request->contact_no) . '</p>
                    <p><strong>Subject:</strong> ' . e($request->subject) . '</p>

                    <hr style="margin:20px 0">

                    <p><strong>Message:</strong></p>
                    <div style="background:#f9fafb;padding:15px;border-radius:6px">
                        ' . nl2br(e($request->message)) . '
                    </div>
                </div>

                <div style="background:#f1f5f9;padding:12px;text-align:center;font-size:12px;color:#6b7280">
                    Sent from Sun Cleaning Website<br>
                    info@sun-cleaning.com
                </div>
            </div>
        </div>';

        $client->post('https://api.brevo.com/v3/smtp/email', [
            'headers' => [
                'api-key'     => env('BREVO_API_KEY'),
                'Content-Type'=> 'application/json',
                'Accept'      => 'application/json',
            ],
            'json' => [
                'sender' => [
                    'name'  => 'Sun Cleaning',
                    'email' => 'info@sun-cleaning.com',
                ],
                'to' => [
                    [
                        'email' => 'sales@sun-cleaning.com',
                        'name'  => 'Rahul Yadav',
                    ]
                ],
                'subject'     => 'Contact Us - ' . $request->subject,
                'htmlContent' => $htmlContent,
            ]
        ]);

        $emailSent = true;

        Log::info('Brevo Contact Email Sent', [
            'contact_id' => $contact->id
        ]);

    } catch (\Exception $e) {
        $emailError = $e->getMessage();

        Log::error('Brevo Contact Email Failed', [
            'error' => $e->getMessage(),
            'contact_id' => $contact->id
        ]);
    }

    return response()->json([
        'success'      => true,
        'message'      => 'Thank you for contacting us! We will get back to you soon.',
        'email_sent'   => $emailSent,
        'email_error'  => $emailError,
    ]);
}

    /**
     * Function to submit subscribers
     */
    public function submitSubscribers(Request $request)
    {
        $this->validate($request, [
            'email'   => 'required|email',

        ]);
        if ($request->email) {
            Subscribers::create([
                'email'         => $request->email,
                'status'        => 0,
            ]);
            $data['status'] = "success";
        } else {
            $data['status'] = "fail";
            $data['error']  = "Enter valid email!";
        }

        return $data;
    }

    public function customerSearch(Request $request)
    {
        $data = Categories::select('id', 'name')->where('name', 'like', "%{$request->keyword}%")->get();
        foreach ($data as $key => $value) {
        }
    }
    function productAutocomplete(Request $request)
    {
        $search = $request->term;

        $items              =   ProductItems::select(
            'product_items.id as item_id',
            'product_items.name',
            'categories.name as category_name',
            'meta_tags.slug',
            'meta_tags.item_id',
            'meta_tags.status as slug_status',
            'meta_tags.tag'

        )

            ->leftJoin('products', 'product_items.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('meta_tags', 'meta_tags.item_id', '=', 'product_items.id')
            ->where('product_items.status', 1)
            // ->where('product_items.availability', 1);
            // ->where("product_items.name", "LIKE", "%{$search}%");
            // ->orWhere("categories.name", "LIKE", "%{$search}%")
            ->where(function($query) use ($search) {
            $query->where("product_items.name", "LIKE", "%{$search}%")
                  ->orWhere("categories.name", "LIKE", "%{$search}%");
             })
            ->get();
        //



        $response = array();
        foreach ($items as $autocomplate) {
            if ($autocomplate->slug != '') {
                $link =  $autocomplate->slug;
            } else {
                $link =  $autocomplate->value;
            }
            $response[] = array("value" => $autocomplate->item_id, "label" => $autocomplate->name, "link" => $link);
        }

        echo json_encode($response);
        exit;
    }
    public function corporateEvents()
    {
        $contact_details    =   ContactDetails::find(1);
        $company_profile    =   CompanyProfile::find(1);
        $meta_tags          =   MetaTags::find(121);
        $categories         =   Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.corporate_events', compact('contact_details', 'company_profile', 'categories', 'meta_tags'));
    }
    public function eventServices()
    {
        $contact_details    =   ContactDetails::find(1);
        $company_profile    =   CompanyProfile::find(1);
        $meta_tags          =   MetaTags::find(122);
        $categories         =   Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.event_services', compact('contact_details', 'company_profile', 'categories', 'meta_tags'));
    }
    public function venueBookings()
    {
        $contact_details    =   ContactDetails::find(1);
        $company_profile    =   CompanyProfile::find(1);
        $meta_tags          =   MetaTags::find(123);
        $categories         =   Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();
        return view('frontend.venue_bookings', compact('contact_details', 'company_profile', 'categories', 'meta_tags'));
    }
    public function createEvent()
    {
        return view('frontend.create_event');
    }
    public function artistsPerformers()
    {
        return view('frontend.artists_and_performers');
    }
    public function nationalityAutocomplete(Request $request){
        $search = $request->term;
        $nationality         =   Nationals::where('is_active', 1)->orderBy('sort_order', 'ASC')->where("country_name", "LIKE", "%{$search}%")->get();
      
        $response = array();
        foreach ($nationality as $autocomplate) {
            $response[] = array("value" => $autocomplate->id, "label" => $autocomplate->country_name, "slug" => $autocomplate->country_name);
        }

        echo json_encode($response);
        exit;
    }
      public function termsAndConditionsforArtists()
    {
        $contact_details    =   ContactDetails::find(1);
        $company_profile    =   CompanyProfile::find(6);
        $meta_tags          =   MetaTags::find(4);
        $noindex            =   1;
        $categories         =   Categories::where('status', 1)->orderBy('order_no', 'ASC')->get();

       
        return view('frontend.general_page', compact('contact_details', 'company_profile', 'categories', 'meta_tags', 'noindex'));
    }

}
