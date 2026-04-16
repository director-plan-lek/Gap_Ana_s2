<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\ReviewRequest;
use App\Models\ReviewResponse;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(private readonly AuditLogger $audit)
    {
    }

    public function review(Assessment $assessment): View
    {
        $assessment->load('gapDetails.requirement', 'reviewRequests.responses');

        return view('assessments.review', compact('assessment'));
    }

    public function storeRequest(Request $request, Assessment $assessment): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string'],
            'gap_detail_id' => ['nullable', 'exists:gap_details,id'],
        ]);

        $reviewRequest = ReviewRequest::create([
            'assessment_id' => $assessment->id,
            'gap_detail_id' => $data['gap_detail_id'] ?? null,
            'requested_by' => $request->user()->id,
            'message' => $data['message'],
            'status' => 'open',
        ]);

        $assessment->update(['status' => 'request_info']);

        $this->audit->log($request, 'review_request.created', ReviewRequest::class, $reviewRequest->id);

        return back()->with('status', 'Request info sent');
    }

    public function requests(Assessment $assessment): View
    {
        $assessment->load('reviewRequests.responses');

        return view('assessments.requests', compact('assessment'));
    }

    public function respond(Request $request, Assessment $assessment, ReviewRequest $reviewRequest): RedirectResponse
    {
        abort_unless($reviewRequest->assessment_id === $assessment->id, 404);

        $data = $request->validate([
            'message' => ['required', 'string'],
            'confirm' => ['nullable', 'boolean'],
        ]);

        $response = ReviewResponse::create([
            'review_request_id' => $reviewRequest->id,
            'responded_by' => $request->user()->id,
            'message' => $data['message'],
            'is_confirmed' => ! empty($data['confirm']),
            'confirmed_at' => ! empty($data['confirm']) ? now() : null,
        ]);

        $reviewRequest->update(['status' => ! empty($data['confirm']) ? 'answered' : 'open']);

        $this->audit->log($request, 'review_request.responded', ReviewResponse::class, $response->id, ['confirmed' => ! empty($data['confirm'])]);

        return back()->with('status', 'Response submitted');
    }
}
