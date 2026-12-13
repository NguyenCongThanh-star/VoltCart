<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CouponRequest;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Coupons (Q-10): create, change the amount and minimum order, switch on or off.
 * There is no delete: orders keep a link to the coupon they used (orders.coupon_id).
 * A coupon switched off is refused at checkout and removed from carts that hold it (R-12, R-13).
 */
class CouponController extends Controller
{
    public function index(): View
    {
        return view('admin.coupons.index', [
            'coupons' => Coupon::withCount('orders')->orderByDesc('is_active')->orderBy('code')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.coupons.form', [
            'coupon' => new Coupon(['min_order_amount' => 0, 'is_active' => true]),
        ]);
    }

    public function store(CouponRequest $request): RedirectResponse
    {
        Coupon::create($request->validated());

        return redirect()->route('admin.coupons.index')->with('status', 'Đã thêm mã giảm giá.');
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.form', ['coupon' => $coupon]);
    }

    public function update(CouponRequest $request, Coupon $coupon): RedirectResponse
    {
        $coupon->update($request->validated());

        return redirect()->route('admin.coupons.index')->with('status', "Đã cập nhật mã {$coupon->code}.");
    }

    /** PATCH /admin/coupons/{coupon}/toggle  switches the coupon on or off */
    public function toggle(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);

        return back()->with('status', $coupon->is_active
            ? "Đã bật mã {$coupon->code}."
            : "Đã tắt mã {$coupon->code}.");
    }
}
