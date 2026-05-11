<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::query()->orderByDesc('is_active')->orderBy('name')->get();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:coupons,name',
            'amount' => 'required|numeric|min:0',
            'discount_type' => 'required|in:per_transaction,per_item',
            'auto_apply_day' => 'nullable|in:5',
            'is_active' => 'nullable|boolean',
        ]);

        Coupon::create([
            'name' => $validated['name'],
            'amount' => $validated['amount'],
            'discount_type' => $validated['discount_type'],
            'auto_apply_day' => $validated['auto_apply_day'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('success', 'Kupon berhasil ditambahkan.');
    }

    public function update(Request $request, Coupon $coupon)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:coupons,name,' . $coupon->id,
            'amount' => 'required|numeric|min:0',
            'discount_type' => 'required|in:per_transaction,per_item',
            'auto_apply_day' => 'nullable|in:5',
            'is_active' => 'nullable|boolean',
        ]);

        $coupon->update([
            'name' => $validated['name'],
            'amount' => $validated['amount'],
            'discount_type' => $validated['discount_type'],
            'auto_apply_day' => $validated['auto_apply_day'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('success', 'Kupon berhasil diperbarui.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return back()->with('success', 'Kupon berhasil dihapus.');
    }
}
