<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\JobRequest;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('services')->get();
        $featuredTradespeople = User::where('role', 'tradesperson')
            ->withCount('reviewsReceived')
            ->withAvg('reviewsReceived', 'rating')
            ->having('reviews_received_count', '>', 0)
            ->orderByDesc('reviews_received_avg_rating')
            ->limit(6)
            ->get();
        $recentJobs = JobRequest::where('status', 'open')
            ->with(['user', 'category'])
            ->latest()
            ->limit(6)
            ->get();

        return view('home', compact('categories', 'featuredTradespeople', 'recentJobs'));
    }
}
