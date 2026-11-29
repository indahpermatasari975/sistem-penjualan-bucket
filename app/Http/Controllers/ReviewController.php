<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function adminIndex(Request $request)
    {
        $request->validate([
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'search' => ['nullable', 'string', 'max:200'],
        ]);

        $query = Review::with(['user', 'product', 'order'])->latest();

        if ($request->filled('rating')) {
            $query->where('rating', $request->integer('rating'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();
            $query->where(function ($reviews) use ($search) {
                $reviews->where('comment', 'like', '%' . $search . '%')
                    ->orWhereHas('user', fn ($users) => $users->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('product', fn ($products) => $products->where('name', 'like', '%' . $search . '%'));
            });
        }

        $reviews = $query->paginate(15)->withQueryString();
        $reviewCount = Review::count();
        $averageRating = (float) Review::avg('rating');
        $ratingCounts = Review::query()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');
        $photoReviewCount = Review::whereNotNull('image')->count();

        return view('reviews.index', compact(
            'reviews', 'reviewCount', 'averageRating', 'ratingCounts', 'photoReviewCount'
        ) + ['adminMode' => true]);
    }

    public function index(Request $request, Product $product)
    {
        $request->validate(['rating' => 'nullable|integer|between:1,5']);

        $reviewsQuery = $product->reviews()->with('user')->latest();
        if ($request->filled('rating')) {
            $reviewsQuery->where('rating', $request->integer('rating'));
        }

        $reviews = $reviewsQuery->paginate(10)->withQueryString();
        $ratingCounts = $product->reviews()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');
        $averageRating = (float) $product->reviews()->avg('rating');
        $reviewCount = $product->reviews()->count();

        return view('reviews.index', compact(
            'product', 'reviews', 'ratingCounts', 'averageRating', 'reviewCount'
        ));
    }

    public function create(Request $request, Order $order, Product $product)
    {
        $order = $this->findReviewableOrder($request, $order, $product);

        if (!$order) {
            abort(404);
        }

        if ($this->hasReviewed($request, $order, $product)) {
            return redirect()->route('reviews.index', $product)
                ->with('success', 'Produk ini sudah Anda ulas pada pesanan tersebut.');
        }

        return view('reviews.create', compact('order', 'product'));
    }

    public function store(Request $request, Order $order, Product $product)
    {
        $order = $this->findReviewableOrder($request, $order, $product);

        if (!$order) {
            abort(404);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'image.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'image.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        if ($this->hasReviewed($request, $order, $product)) {
            return redirect()->route('reviews.index', $product)
                ->with('success', 'Produk ini sudah Anda ulas pada pesanan tersebut.');
        }

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('reviews', 'public')
            : null;

        Review::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'image' => $imagePath,
        ]);

        return redirect()->route('reviews.index', $product)
            ->with('success', 'Terima kasih, ulasan Anda berhasil dikirim.');
    }

    private function findReviewableOrder(Request $request, Order $order, Product $product): ?Order
    {
        return Order::whereKey($order->id)
            ->where('user_id', $request->user()->id)
            ->where('order_status', 'Selesai')
            ->whereHas('items', fn ($query) => $query->where('product_id', $product->id))
            ->first();
    }

    private function hasReviewed(Request $request, Order $order, Product $product): bool
    {
        return Review::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('order_id', $order->id)
            ->exists();
    }
}
