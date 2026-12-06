<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** How many featured products the home page shows. */
    public const FEATURED_COUNT = 8;

    /**
     * Home page (C-01): store identity, category menu and featured products.
     *
     * Variables for shop/home.blade.php (Mẫn), see DOCUMENTATION/guides/PRODUCT_PAGES.md:
     *   $featured    featured products, each with ->price and ->image_url
     *   $categories  active categories, in menu order
     *   $priceType   "guest" or "member"
     */
    public function index(Request $request, PricingService $pricing): View
    {
        $user = $request->user();

        $featured = Product::visible()
            ->where('is_featured', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->with(['category', 'brand', 'images'])
            ->latest('id')
            ->take(self::FEATURED_COUNT)
            ->get()
            ->each(function (Product $product) use ($pricing, $user) {
                $product->setAttribute('price', $pricing->priceFor($product, $user));
                $product->setAttribute('image_url', $product->primaryImageUrl());
            });

        return view('shop.home', [
            'featured' => $featured,
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            'priceType' => $user ? 'member' : 'guest',
        ]);
    }
}
