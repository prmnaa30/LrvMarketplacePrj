<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\Customer\ReviewService;
use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    protected $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function store(Request $request)
    {
        $product = Product::findOrFail($request->validated()['product_id']);

        $this->authorize('create', [Product::class, $product]);

        try {
            $this->reviewService->createReview($request->all());

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Thank you for the review!'
            ]);

            return back();
        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'danger',
                'message' => $e->getMessage()
            ]);

            return back();
        }
    }
}