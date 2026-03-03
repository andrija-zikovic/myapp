<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobRequestController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = JobRequest::where('status', 'open')->with(['user', 'category'])->withCount('offers');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('urgency')) {
            $query->where('urgency', $request->urgency);
        }

        $jobs = $query->latest()->paginate(12)->withQueryString();

        return view('jobs.index', compact('jobs', 'categories'));
    }

    public function show(JobRequest $jobRequest)
    {
        $jobRequest->load(['user', 'category', 'offers.user']);
        return view('jobs.show', compact('jobRequest'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('jobs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'urgency' => ['required', 'in:low,medium,high'],
            'deadline' => ['nullable', 'date', 'after:today'],
        ]);

        Auth::user()->jobRequests()->create($validated);

        return redirect()->route('jobs.index')->with('success', 'Zahtjev za posao je uspješno objavljen.');
    }

    public function edit(JobRequest $jobRequest)
    {
        $this->authorize('update', $jobRequest);
        $categories = Category::all();
        return view('jobs.edit', compact('jobRequest', 'categories'));
    }

    public function update(Request $request, JobRequest $jobRequest)
    {
        $this->authorize('update', $jobRequest);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'urgency' => ['required', 'in:low,medium,high'],
            'status' => ['in:open,in_progress,completed,cancelled'],
            'deadline' => ['nullable', 'date'],
        ]);

        $jobRequest->update($validated);

        return redirect()->route('jobs.show', $jobRequest)->with('success', 'Zahtjev je ažuriran.');
    }
}
