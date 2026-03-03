<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = User::where('role', 'tradesperson')
            ->withCount('reviewsReceived')
            ->withAvg('reviewsReceived', 'rating');

        if ($request->filled('category')) {
            $query->whereHas('services', function ($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('services', function ($sq) use ($search) {
                      $sq->where('title', 'like', "%{$search}%")
                         ->orWhere('description', 'like', "%{$search}%");
                  });
            });
        }

        $sortBy = $request->get('sort', 'rating');
        if ($sortBy === 'rating') {
            $query->orderByDesc('reviews_received_avg_rating');
        } elseif ($sortBy === 'reviews') {
            $query->orderByDesc('reviews_received_count');
        } else {
            $query->latest();
        }

        $tradespeople = $query->paginate(12)->withQueryString();

        return view('search.index', compact('tradespeople', 'categories'));
    }
}
