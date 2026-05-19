<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Destination;
use App\Models\Hotel;

class FrontController extends Controller
{
    public function index()
    {
        $banner = Banner::first();
        $destinations = Destination::all();
        // pour afficher les hotels avec leurs destinations
        $hotels = Hotel::with('destination')->get();

        return view('front.page.index', compact('banner', 'destinations', 'hotels'));
    }

    //pour afficher les details d'une destination et ses hotels
    public function hotelDetails($slug)
    {
        $destination = Destination::with('hotels')->where('slug', $slug)->firstOrFail();
        return view('front.page.destination_details', compact('destination'));
    }

    public function locations()
    {
        $destinations = Destination::all();
        return view('front.page.locations', compact('destinations'));
    }

    public function contact()
    {
        return view('front.page.contact');
    }

    public function about()
    {
        return view('front.page.index');
    }
}
