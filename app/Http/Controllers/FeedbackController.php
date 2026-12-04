<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\tbl_feedback;
use App\Models\tbl_purchaserequest;

class FeedbackController extends Controller
{
    // Show feedback form
    public function create($request_id)
    {
        $buyer = \App\Models\tbl_buyer::where(
            'login_id',
            Auth::id()
        )->first();

        if (!$buyer) {
            abort(403, 'Buyer account not found.');
        }

        $purchaseRequest = tbl_purchaserequest::with([
            'food',
            'payment',
        ])
        ->where('request_id', $request_id)
        ->where('buyer_id', $buyer->buyer_id)
        ->firstOrFail();

        if (!$purchaseRequest->payment) {
            return redirect()
                ->back()
                ->with('error', 'Feedback is allowed only after payment.');
        }

        if (tbl_feedback::where('request_id', $request_id)->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Feedback has already been submitted.');
        }

        return view('Buyer.feedback', compact('purchaseRequest'));
    }

    // Save feedback
    public function store(Request $request, $request_id)
    {
        $buyer = \App\Models\tbl_buyer::where(
            'login_id',
            Auth::id()
        )->first();

        if (!$buyer) {
            abort(403, 'Buyer account not found.');
        }

        $purchaseRequest = tbl_purchaserequest::with('payment')
            ->where('request_id', $request_id)
            ->where('buyer_id', $buyer->buyer_id)
            ->firstOrFail();

        if (!$purchaseRequest->payment) {
            return redirect()
                ->back()
                ->with('error', 'Feedback is allowed only after payment.');
        }

        if (tbl_feedback::where('request_id', $request_id)->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Feedback has already been submitted.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'freshness_rating' => 'required|in:Poor,Average,Good,Excellent',
            'quality_rating' => 'required|in:Poor,Average,Good,Excellent',
            'packaging_rating' => 'required|in:Poor,Average,Good,Excellent',
            'comments' => 'nullable|string|max:1000',
        ]);

        tbl_feedback::create([
            'request_id' => $purchaseRequest->request_id,
            'buyer_id' => $buyer->buyer_id,
            'rating' => $validated['rating'],
            'freshness_rating' => $validated['freshness_rating'],
            'quality_rating' => $validated['quality_rating'],
            'packaging_rating' => $validated['packaging_rating'],
            'comments' => $validated['comments'] ?? null,
            'feedback_date' => now(),
        ]);

        return redirect()
    ->route('buyer.my.requests')
    ->with('success', 'Thank you! Your feedback has been submitted.');
}

// Donor: View feedback received for their own food
public function donorFeedback()
{
    // Get the currently logged-in donor
    $donor = \App\Models\tbl_donor::where(
        'login_id',
        Auth::id()
    )->firstOrFail();

    // Fetch feedback only for food belonging to this donor
    $feedbacks = \Illuminate\Support\Facades\DB::table('tbl_feedback')
        ->join(
            'tbl_purchaserequests',
            'tbl_feedback.request_id',
            '=',
            'tbl_purchaserequests.request_id'
        )
        ->join(
            'tbl_foods',
            'tbl_purchaserequests.food_id',
            '=',
            'tbl_foods.food_id'
        )
        ->join(
            'tbl_buyers',
            'tbl_feedback.buyer_id',
            '=',
            'tbl_buyers.buyer_id'
        )
        ->where('tbl_foods.donor_id', $donor->donor_id)
        ->select(
            'tbl_feedback.*',
            'tbl_foods.food_name',
            'tbl_buyers.buyer_name'
        )
        ->orderByDesc('tbl_feedback.feedback_date')
        ->get();

    return view('Donor.feedbackview', compact('feedbacks'));
}
}
