<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Account\OrderController as AccountOrderController;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Customers (Q-09): view their details and lock or unlock the account.
 * Only customer accounts are listed, so an administrator can never lock an administrator.
 * A locked customer cannot log in (R-23) and is logged out on their next request (EnsureAccountIsActive).
 */
class CustomerController extends Controller
{
    public const PER_PAGE = 20;

    /** GET /admin/customers?q=  search by name, email or phone */
    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $customers = User::where('role', User::ROLE_CUSTOMER)
            ->withCount('orders')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $query->where(fn ($match) => $match->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like));
            })
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('admin.customers.index', ['customers' => $customers, 'q' => $q]);
    }

    public function show(User $user): View
    {
        abort_unless($user->role === User::ROLE_CUSTOMER, 404);

        return view('admin.customers.show', [
            'customer' => $user,
            'orders' => $user->orders()->with('items')->latest('id')->get(),
            'statusLabels' => AccountOrderController::statusLabels(),
        ]);
    }

    /** PATCH /admin/customers/{user}/status  switches between active and locked */
    public function toggleStatus(User $user): RedirectResponse
    {
        abort_unless($user->role === User::ROLE_CUSTOMER, 404);

        $locking = ! $user->isLocked();
        // "status" is not mass assignable on purpose, so a profile form can never unlock an account.
        $user->forceFill(['status' => $locking ? User::STATUS_LOCKED : User::STATUS_ACTIVE])->save();

        return back()->with('status', $locking
            ? "Đã khoá tài khoản {$user->email}."
            : "Đã mở khoá tài khoản {$user->email}.");
    }
}
