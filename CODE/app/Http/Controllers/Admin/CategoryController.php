<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Category management (Q-03). Views: resources/views/admin/categories.
 * Switching a category off hides its products from the shop and stops them being bought.
 */
class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('products')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category(['sort_order' => 0, 'is_active' => true]),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated() + [
            'slug' => $this->uniqueSlug(Category::class, $request->validated('name')),
        ]);

        return redirect()->route('admin.categories.index')->with('status', 'Đã thêm danh mục.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('status', 'Đã cập nhật danh mục.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // products.category_id is restrictOnDelete: a category that still has products can only be switched off.
        if ($category->products()->exists()) {
            return back()->with('error', "Danh mục \"{$category->name}\" vẫn còn sản phẩm nên không thể xoá. Hãy tắt danh mục để ẩn nó khỏi cửa hàng.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Đã xoá danh mục.');
    }
}
