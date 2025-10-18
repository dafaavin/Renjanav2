<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Career;

class CareerController extends Controller
{
    /**
     * Display a listing of the careers.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index(Request $request)
    {
        $banners = Banner::where('banner_key', 'career')
            ->first();

        $query = Career::query();

        // Apply type filter
        if ($request->has('type')) {
            $type = $request->input('type');
            switch ($type) {
                case 'full-time':
                    $query->fullTime();
                    break;
                case 'part-time':
                    $query->partTime();
                    break;
                case 'internship':
                    $query->internship();
                    break;
                case 'freelance':
                    $query->freelance();
                    break;
            }
        }

        // Apply location/city filter
        if ($request->has('city')) {
            $query->where('city', 'like', '%' . $request->input('city') . '%');
        }

        // Apply division filter
        if ($request->has('division')) {
            $query->where('division', 'like', '%' . $request->input('division') . '%');
        }

        // Get all available cities and divisions for filters
        $cities = Career::select('city')->distinct()->pluck('city');
        $divisions = Career::select('division')->distinct()->pluck('division');
        $types = ['full-time', 'part-time', 'internship', 'freelance'];

        // Get paginated results
        $careers = $query->latest()->paginate(10);

        return view('career', compact('careers', 'cities', 'divisions', 'types', 'banners'));
    }

    /**
     * Display the specified career.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function show($id)
    {
        $career = Career::findOrFail($id);
        $banners = Banner::where('banner_key', 'career')->first();

        return view('career-detail', compact('career', 'banners'));
    }
}
