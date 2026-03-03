<?php

namespace App\Http\Controllers;

use App\Models\JobRequest;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfferController extends Controller
{
    public function store(Request $request, JobRequest $jobRequest)
    {
        $validated = $request->validate([
            'price' => ['required', 'numeric', 'min:0'],
            'message' => ['required', 'string', 'max:2000'],
            'estimated_days' => ['nullable', 'integer', 'min:1'],
        ]);

        $validated['job_request_id'] = $jobRequest->id;
        $validated['user_id'] = Auth::id();

        Offer::create($validated);

        return redirect()->route('jobs.show', $jobRequest)->with('success', 'Ponuda je uspješno poslana.');
    }

    public function accept(Offer $offer)
    {
        $jobRequest = $offer->jobRequest;
        $this->authorize('update', $jobRequest);

        $jobRequest->offers()->where('id', '!=', $offer->id)->update(['status' => 'rejected']);
        $offer->update(['status' => 'accepted']);
        $jobRequest->update(['status' => 'in_progress']);

        return redirect()->route('jobs.show', $jobRequest)->with('success', 'Ponuda je prihvaćena.');
    }

    public function reject(Offer $offer)
    {
        $this->authorize('update', $offer->jobRequest);
        $offer->update(['status' => 'rejected']);

        return redirect()->route('jobs.show', $offer->jobRequest)->with('success', 'Ponuda je odbijena.');
    }
}
