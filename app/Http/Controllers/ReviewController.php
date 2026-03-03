<?php

namespace App\Http\Controllers;

use App\Models\JobRequest;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, JobRequest $jobRequest)
    {
        $user = Auth::user();
        abort_unless($jobRequest->user_id === $user->id, 403);
        abort_unless($jobRequest->status === 'completed', 403);

        $acceptedOffer = $jobRequest->acceptedOffer();
        abort_unless($acceptedOffer, 404);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::updateOrCreate(
            [
                'reviewer_id' => $user->id,
                'job_request_id' => $jobRequest->id,
            ],
            [
                'tradesperson_id' => $acceptedOffer->user_id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
            ]
        );

        return redirect()->route('jobs.show', $jobRequest)->with('success', 'Recenzija je uspješno ostavljena.');
    }
}
