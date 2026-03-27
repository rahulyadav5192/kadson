<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\ContactDetails;
use App\Models\CompanyProfile;
use App\Models\ContactUs;
use App\Models\Subscribers;
use App\Models\MetaTags;
use App\Models\Galleries;

class GalleryController extends Controller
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
        $contact_details    =   ContactDetails::find(1);
        $meta_tags           =   MetaTags::find(225);


        $gallery         =   Galleries::select(
            'galleries.*'
        )
            ->where('galleries.status', 1)
            ->orderBy('order_no', 'ASC')
            ->get();
        return view('frontend.gallery', compact('contact_details', 'company_profile', 'meta_tags', 'gallery'));
    }
}
