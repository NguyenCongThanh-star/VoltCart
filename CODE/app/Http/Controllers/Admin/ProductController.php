<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Product management (Q-04, Q-05, Q-06). Follows activity diagram AD-06.
 * Views: resources/views/admin/products.
 *
 * Images are stored on the "public" disk under products/, the place Product::primaryImageUrl() reads from.
 * Prices are copied into each order line when it is placed (R-04), so editing a price never changes old orders.
 */
class ProductController extends Controller
{
    public const PER_PAGE = 15;

    /** GET /admin/products?q=  Q-05: search by name. Hidden products are listed too. */
    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $products = Product::with(['category', 'brand', 'images'])
            ->when($q !== '', fn ($query) => $query->where('name', 'like', '%'.addcslashes($q, '%_\\').'%'))
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('admin.products.index', ['products' => $products, 'q' => $q]);
    }

    public function create(): View
    {
        return $this->form(new Product(['status' => Product::STATUS_ACTIVE, 'stock' => 0]));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = DB::transaction(function () use ($request) {
            $product = Product::create($request->productData() + [
                'slug' => $this->uniqueSlug(Product::class, $request->validated('name')),
            ]);
            $this->saveSpecifications($product, $request->specifications());
            $this->saveImages($product, $request);

            return $product;
        });

        return redirect()->route('admin.products.edit', $product)->with('status', 'Đã thêm sản phẩm.');
    }

    public function edit(Product $product): View
    {
        return $this->form($product->load(['images', 'specifications']));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $removedFiles = DB::transaction(function () use ($request, $product) {
            $data = $request->productData();
            // Orders may have taken stock while the form was open: write it only if the admin changed it.
            if ((int) $data['stock'] === (int) $request->validated('stock_before', -1)) {
                unset($data['stock']);
            }
            $product->update($data);
            $this->saveSpecifications($product, $request->specifications());

            return $this->saveImages($product, $request);
        });

        // Files go only once the database change is saved, so a failed save loses no picture.
        Storage::disk('public')->delete($removedFiles);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Đã lưu sản phẩm.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Q-06: order lines point to the product (restrictOnDelete), so a product that was sold can only be hidden.
        if ($product->orderItems()->exists()) {
            return back()->with('error', "Sản phẩm \"{$product->name}\" đã có trong đơn hàng nên không thể xoá. Hãy chuyển sản phẩm sang trạng thái Ẩn.");
        }

        $files = $product->images()->pluck('path')->all();
        $product->delete(); // its images, specifications and cart lines are deleted with it (cascade)
        Storage::disk('public')->delete($files);

        return redirect()->route('admin.products.index')->with('status', 'Đã xoá sản phẩm.');
    }

    // ------------------------------------------------------------------

    private function form(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'statuses' => [Product::STATUS_ACTIVE => 'Đang bán', Product::STATUS_HIDDEN => 'Ẩn'],
            // Shown in the textarea as one "Label: value" line per specification.
            'specificationsText' => $product->specifications
                ->map(fn (ProductSpecification $spec) => "{$spec->label}: {$spec->value}")
                ->implode("\n"),
        ]);
    }

    /** @param array<string, string> $specifications label => value, in display order */
    private function saveSpecifications(Product $product, array $specifications): void
    {
        ProductSpecification::where('product_id', $product->id)->delete();

        $order = 0;
        foreach ($specifications as $label => $value) {
            $product->specifications()->create(['label' => $label, 'value' => $value, 'sort_order' => ++$order]);
        }
    }

    /**
     * Removes the ticked images, stores the new files and keeps exactly one primary image.
     *
     * @return list<string> paths of the removed images, for the caller to delete from the disk
     */
    private function saveImages(Product $product, ProductRequest $request): array
    {
        $removed = $product->images()->whereIn('id', $request->validated('delete_images', []))->get();
        ProductImage::whereKey($removed->modelKeys())->delete();

        $sortOrder = (int) ProductImage::where('product_id', $product->id)->max('sort_order');
        // An empty file field may arrive as [null] when no new picture was chosen.
        foreach (array_filter($request->file('images', [])) as $file) {
            $product->images()->create([
                'path' => $file->store('products', 'public'),
                'alt_text' => $product->name,
                'sort_order' => ++$sortOrder,
            ]);
        }

        // The primary image is the one chosen, else the current one, else the first one.
        $images = $product->images()->get();
        $primary = $images->firstWhere('id', (int) $request->validated('primary_image'))
            ?? $images->firstWhere('is_primary', true)
            ?? $images->first();

        if ($primary) {
            ProductImage::where('product_id', $product->id)->whereKeyNot($primary->id)->update(['is_primary' => false]);
            $primary->update(['is_primary' => true]);
        }

        return $removed->pluck('path')->all();
    }
}
