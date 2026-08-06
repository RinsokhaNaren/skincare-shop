<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $q = Review::query()->with(['product','user'])->latest();

        if ($request->filled('status')) {
            if ($request->status === 'approved') $q->where('is_approved', true);
            if ($request->status === 'pending') $q->where('is_approved', false);
        }

        $reviews = $q->paginate(15)->withQueryString();
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $oldApproved = (bool)$review->is_approved;

        $review->update(['is_approved' => true]);

        // ✅ Audit log
        AuditLogger::log('review.approved', 'Review', $review->id, [
            'old_is_approved' => $oldApproved,
            'new_is_approved' => true,
            'review' => [
                'id' => $review->id,
                'product_id' => $review->product_id,
                'user_id' => $review->user_id,
                'rating' => $review->rating,
            ],
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success', 'Review approved.');
    }

    public function hide(Review $review)
    {
        $oldApproved = (bool)$review->is_approved;

        $review->update(['is_approved' => false]);

        // ✅ Audit log
        AuditLogger::log('review.hidden', 'Review', $review->id, [
            'old_is_approved' => $oldApproved,
            'new_is_approved' => false,
            'review' => [
                'id' => $review->id,
                'product_id' => $review->product_id,
                'user_id' => $review->user_id,
                'rating' => $review->rating,
            ],
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success', 'Review hidden.');
    }

    public function destroy(Review $review)
    {
        // snapshot before delete
        $snapshot = $review->only([
            'id','product_id','user_id','rating','comment','is_approved','created_at'
        ]);

        $review->delete();

        // ✅ Audit log
        AuditLogger::log('review.deleted', 'Review', $snapshot['id'] ?? null, [
            'deleted' => $snapshot,
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success', 'Review deleted.');
    }
}