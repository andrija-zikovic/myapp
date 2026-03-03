<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isTradesperson()) {
            $services = $user->services()->with('category')->get();
            $offers = $user->offers()->with('jobRequest.user')->latest()->limit(10)->get();
            $reviews = $user->reviewsReceived()->with('reviewer')->latest()->limit(5)->get();
            $avgRating = $user->averageRating();
            $reviewCount = $user->reviewCount();

            return view('dashboard.tradesperson', compact('user', 'services', 'offers', 'reviews', 'avgRating', 'reviewCount'));
        }

        $jobRequests = $user->jobRequests()->with(['category', 'offers'])->latest()->get();
        $reviews = $user->reviewsGiven()->with('tradesperson')->latest()->limit(5)->get();

        return view('dashboard.customer', compact('user', 'jobRequests', 'reviews'));
    }
}
