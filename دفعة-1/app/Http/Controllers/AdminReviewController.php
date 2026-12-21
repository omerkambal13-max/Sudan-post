<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminReviewController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewReviews');

        $search = trim($request->string('search')->toString());
        $rating = $request->integer('rating');
        $reviews = Review::query()
            ->with([
                'customer:id,name,phone',
                'shipment:id,tracking_number,origin_branch_id,destination_branch_id',
                'shipment.originBranch:id,name_ar',
                'shipment.destinationBranch:id,name_ar',
            ])
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"))
                    ->orWhereHas('shipment', fn ($shipment) => $shipment->where('tracking_number', 'like', "%{$search}%"));
            }))
            ->when($rating >= 1 && $rating <= 5, fn ($query) => $query->where('rating', $rating))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'count' => Review::query()->count(),
            'average' => Review::query()->avg('rating'),
        ];

        return view('admin.reviews.index', compact('reviews', 'search', 'rating', 'summary'));
    }
}
