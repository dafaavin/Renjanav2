<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Collaboration;
use App\Models\TestimonialCollaborator;
use Illuminate\Http\Request;

class CollaborationController extends Controller
{
    public function index()
    {
        // Get collaboration banners
        $banners = Banner::where('banner_key', 'collaboration')
            ->first();

        // Get collaborations
        $collaborations = Collaboration::latest()->get();

        // Get testimonials from collaborators
        $testimonials = TestimonialCollaborator::latest()
            ->get();

        return view('collaboration', compact(
            'banners',
            'collaborations',
            'testimonials'
        ));
    }

    public function show($id)
    {
        // Get specific collaboration
        $collaboration = Collaboration::findOrFail($id);

        // Get collaboration banners
        $banners = Banner::where('banner_key', 'collaboration')
            ->first();

        return view('collaboration-detail', compact(
            'collaboration',
            'banners'
        ));
    }
}
