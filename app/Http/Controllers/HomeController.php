<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Campaign;
use App\Models\Ad;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get home banners
        $banners = Banner::where('banner_key', 'home')
            ->first();

        // Get featured products
        $featuredProducts = Product::where('is_featured', true)
            ->latest()
            ->get();

        // Get testimonials
        $testimonials = Testimonial::latest()
            ->get();

        // Get FAQs of all types
        $faqs = Faq::all();

        // Get latest events (limit to 3)
        $events = Campaign::event()->latest()->take(3)->get();

        // Get latest promos (limit to 3)
        $promos = Campaign::promo()->latest()->take(3)->get();

        // Get the latest ad
        $latestAd = Ad::inRandomOrder()->first();

        return view('home', compact(
            'banners',
            'featuredProducts',
            'testimonials',
            'faqs',
            'events',
            'promos',
            'latestAd'
        ));
    }
}
