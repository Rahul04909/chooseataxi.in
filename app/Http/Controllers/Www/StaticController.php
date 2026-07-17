<?php

namespace App\Http\Controllers\Www;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

class StaticController extends Controller
{
    public function aboutUs()
    {
        $data['page'] = getPage('About us');

        return view('www.static.about-us', $data);
    }

    public function termsAndConditions()
    {
        $data['page'] = getPage('Terms & Conditions');

        return view('www.static.terms-and-conditions', $data);
    }

    public function refundPolicy()
    {
        $data['page'] = getPage('Refund Policy');

        return view('www.static.refund-policy', $data);
    }

    public function privacyPolicy()
    {
        $data['page'] = getPage('Privacy Policy');

        return view('www.static.privacy-policy', $data);
    }

    public function bookingPolicy()
    {
        $data['page'] = getPage('Booking Policy');

        return view('www.static.booking-policy', $data);
    }

    public function sitemap(Request $request)
    {
        $data['page'] = getPage('Sitemap');

        $data['blogs'] = Blog::select('name', 'slug')->where('status', 'Active')->orderBy('id', 'desc')->get();

        return view('www.static.sitemap', $data);
    }
}
