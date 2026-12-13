<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\PricingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

/**
 * Product list with search, filters and sorting (C-02, C-03, C-04) and product detail (C-05).
 * Follows sequence diagram SQ-02 and activity diagram AD-02.
 *
 * The views are written by Mẫn: shop/products/index.blade.php and shop/products/show.blade.php.
 * The variables they receive are listed in DOCUMENTATION/guides/PRODUCT_PAGES.md.
 *
 * Business rules:
 *   R-02/R-03  The price shown and used for the price filter and sorting is the guest price
 *              for guests and the member price for members, worked out on the server.
 *   Only active products in active categories are shown.
 */
class ProductController extends Controller
{
    public const PER_PAGE = 12;

    /** Values of the "sort" parameter (the <select> in the list view). */
    public const SORTS = [
        'newest' => 'Newest',
        'price-asc' => 'Price: low to high',
        'price-desc' => 'Price: high to low',
    ];

    public function __construct(private readonly PricingService $pricing) {}

    /** GET /products?q=&category[]=&brand[]=&ram[]=&min_price=&max_price=&sort=&page= (category and brand are slugs) */
    public function index(Request $request): View
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable'],
            'category.*' => ['string', 'max:120'],
            'brand' => ['nullable', 'array'],
            'brand.*' => ['string', 'max:80'],
            'ram' => ['nullable', 'array'],
            'ram.*' => ['integer', 'min:1', 'max:1024'],
            'min_price' => ['nullable', 'integer', 'min:0'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ], [
            'min_price.integer' => 'The lowest price must be a whole number.',
            'max_price.integer' => 'The highest price must be a whole number.',
            'sort.in' => 'Unknown sort order.',
        ]);

        // The lowest price cannot be above the highest price (SQ-02).
        $validator->after(function ($v) use ($request) {
            $min = $request->query('min_price');
            $max = $request->query('max_price');
            if (is_numeric($min) && is_numeric($max) && (int) $min > (int) $max) {
                $v->errors()->add('min_price', 'The lowest price cannot be higher than the highest price.');
            }
        });

        // A wrong field is ignored and its message is shown; the other filters still apply.
        $invalid = array_keys($validator->errors()->toArray());
        $invalidRoots = array_unique(array_map(fn ($key) => explode('.', $key)[0], $invalid));
        if (in_array('min_price', $invalidRoots, true)) {
            $invalidRoots[] = 'max_price';
        }
        $filters = collect($this->filtersFrom($request))->except($invalidRoots)->all();

        $user = $request->user();
        $priceColumn = $user ? 'member_price' : 'guest_price';

        $products = $this->search($filters, $priceColumn)
            ->with(['category', 'brand', 'images'])
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $products->getCollection()->each(fn (Product $p) => $this->addPrice($p, $user));

        // Quick brand choices depend only on the category, not the selected brands.
        $categoryProducts = $this->search(array_intersect_key($filters, ['category' => true]), $priceColumn);

        return view('shop.products.index', [
            'products' => $products,
            'quickBrandIds' => $categoryProducts->reorder()->distinct()->pluck('brand_id'),
            'priceCeiling' => max(100000, ceil($this->visibleProducts()->max($priceColumn) / 100000) * 100000),
            'filters' => $filters + ['sort' => 'newest'],
            'categories' => $this->activeCategories(),
            // Only brands that have products on show, so no filter option gives an empty list.
            'brands' => Brand::whereHas('products', fn ($q) => $q->visible()
                ->whereHas('category', fn ($c) => $c->where('is_active', true)))
                ->orderBy('name')
                ->get(),
            'ramOptions' => $this->visibleProducts()->whereNotNull('ram_gb')->distinct()->orderBy('ram_gb')->pluck('ram_gb'),
            'sorts' => self::SORTS,
            'priceType' => $user ? 'member' : 'guest',
        ])->withErrors($validator);
    }

    /** GET /products/{slug} */
    public function show(Request $request, string $slug): View
    {
        $product = $this->visibleProducts()
            ->where('slug', $slug)
            ->with(['category', 'brand', 'images', 'specifications'])
            ->firstOrFail(); // hidden or unknown product: 404 page

        $this->addPrice($product, $request->user());

        return view('shop.products.show', [
            'product' => $product,
            'priceType' => $request->user() ? 'member' : 'guest',
        ]);
    }

    // ------------------------------------------------------------------

    /**
     * Reads the filters from the URL. category may be one slug (?category=laptops, from the menu)
     * or several (?category[]=laptops&category[]=accessories, from the filter form).
     *
     * @return array<string, mixed>
     */
    private function filtersFrom(Request $request): array
    {
        return array_filter([
            'q' => is_string($q = $request->query('q')) ? trim($q) : '', // ?q[]= is refused by the rules
            'category' => array_values(array_filter((array) $request->query('category', []), 'is_string')),
            'brand' => array_values(array_filter((array) $request->query('brand', []), 'is_string')),
            'ram' => array_values(array_map('intval', array_filter((array) $request->query('ram', []), 'is_numeric'))),
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'sort' => $request->query('sort'),
        ], fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    /** @param array<string, mixed> $filters */
    private function search(array $filters, string $priceColumn): Builder
    {
        $query = $this->visibleProducts();

        // C-03: search the product name and the brand.
        if (isset($filters['q'])) {
            $like = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where(fn ($q) => $q->where('name', 'like', $like)
                ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $like)));
        }

        if (isset($filters['category'])) {
            $query->whereHas('category', fn ($q) => $q->whereIn('slug', $filters['category']));
        }

        if (isset($filters['brand'])) {
            $query->whereHas('brand', fn ($q) => $q->whereIn('slug', $filters['brand']));
        }

        if (isset($filters['ram'])) {
            $query->whereIn('ram_gb', $filters['ram']);
        }

        // C-04: the price range uses the price this visitor pays.
        if (isset($filters['min_price'])) {
            $query->where($priceColumn, '>=', (int) $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where($priceColumn, '<=', (int) $filters['max_price']);
        }

        match ($filters['sort'] ?? 'newest') {
            'price-asc' => $query->orderBy($priceColumn)->orderBy('id'),
            'price-desc' => $query->orderByDesc($priceColumn)->orderBy('id'),
            default => $query->latest('id'),
        };

        return $query;
    }

    /** Active products whose category is also active. */
    private function visibleProducts(): Builder
    {
        return Product::visible()->whereHas('category', fn ($q) => $q->where('is_active', true));
    }

    private function activeCategories()
    {
        return Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
    }

    /**
     * Adds two read-only values for the views (they are not saved):
     *   $product->price      the price this visitor pays (R-02)
     *   $product->image_url  the primary image, the first image, or null
     */
    private function addPrice(Product $product, $user): void
    {
        $product->setAttribute('price', $this->pricing->priceFor($product, $user));
        $product->setAttribute('image_url', $product->primaryImageUrl());
    }
}
