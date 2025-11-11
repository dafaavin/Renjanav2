<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Campaign;

class EventController extends Controller
{
    public function index()
    {
        $banners = Banner::where('banner_key', 'campaign')
            ->first();

        // Get all events
        $events = Campaign::event()
            ->latest()
            ->get();

        // Get all promos
        $promos = Campaign::promo()
            ->latest()
            ->get();

        return view('event', compact(
            'banners',
            'events',
            'promos'
        ));
    }
}
