<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\MenuItem;
use App\Models\Ingredient;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KasirController extends Controller
{
    public function index()
    {
        // Ambil data menu dari database
        $menus = MenuItem::where('is_active', 1)->orderBy('urut', 'asc')->get();

        $addons = DB::table('add_ons')->get();
        $coupons = Coupon::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'amount', 'discount_type', 'auto_apply_day']);

        $defaultCouponId = $coupons
            ->firstWhere('auto_apply_day', now()->dayOfWeekIso)?->id;

        return view('kasir', compact('menus', 'addons', 'coupons', 'defaultCouponId'));
    }

    public function store(Request $request, InventoryService $inventoryService)
    {
        $validator = Validator::make($request->all(), [
            'pembeli' => 'nullable|string|max:255',
            'member_id' => 'nullable|integer|exists:members,id',
            'coupon_id' => 'nullable|integer|exists:coupons,id',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:Cash,QRIS',
            'cash_received' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|integer|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.subtotal' => 'required|numeric|min:0',
            'items.*.addons' => 'nullable|array',
            'items.*.addons.*.id' => 'required|integer|exists:add_ons,id',
            'items.*.addons.*.name' => 'nullable|string|max:255',
            'items.*.addons.*.price' => 'required|numeric|min:0',
        ]);

        $validator->after(function ($validator) use ($request) {
            $items = $request->input('items', []);
            $requestedTotal = (float) $request->input('total_amount', 0);
            $cashReceived = (float) $request->input('cash_received', 0);
            $calculatedSubtotal = collect($items)->sum(function ($item) {
                return (float) ($item['subtotal'] ?? 0);
            });
            $menuIds = collect($items)
                ->pluck('menu_item_id')
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();
            $couponId = $request->input('coupon_id');
            $coupon = null;

            if ($couponId) {
                $coupon = Coupon::query()->active()->find($couponId);

                if (!$coupon) {
                    $validator->errors()->add('coupon_id', 'Kupon yang dipilih tidak aktif atau tidak ditemukan.');
                }
            }

            // Hitung diskon berdasarkan tipe kupon
            $totalQty = collect($items)->sum(function ($item) {
                return (int) ($item['quantity'] ?? 1);
            });
            $couponAmount = (float) ($coupon?->amount ?? 0);
            if ($coupon && $coupon->discount_type === 'per_item') {
                $discountAmount = min($couponAmount * $totalQty, $calculatedSubtotal);
            } else {
                $discountAmount = min($couponAmount, $calculatedSubtotal);
            }
            $finalTotal = $calculatedSubtotal - $discountAmount;

            if ($request->input('payment_method') === 'Cash' && $cashReceived < $finalTotal) {
                $validator->errors()->add('cash_received', 'Uang tunai tidak boleh kurang dari total transaksi.');
            }

            if (abs($finalTotal - $requestedTotal) > 0.01) {
                $validator->errors()->add('total_amount', 'Total transaksi tidak sesuai dengan rincian item.');
            }

            if ($menuIds->isNotEmpty()) {
                $menusWithoutRecipes = DB::table('menu_items')
                    ->leftJoin('menu_ingredients', 'menu_items.id', '=', 'menu_ingredients.menu_item_id')
                    ->whereIn('menu_items.id', $menuIds)
                    ->select('menu_items.name', DB::raw('COUNT(menu_ingredients.id) as recipe_count'))
                    ->groupBy('menu_items.id', 'menu_items.name')
                    ->havingRaw('COUNT(menu_ingredients.id) = 0')
                    ->pluck('menu_items.name');

                if ($menusWithoutRecipes->isNotEmpty()) {
                    $validator->errors()->add(
                        'items',
                        'Resep bahan belum diatur untuk menu: ' . $menusWithoutRecipes->implode(', ') . '.'
                    );
                }
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = DB::transaction(function () use ($request, $inventoryService) {
                $coupon = null;
                $addonIds = collect($request->items)
                    ->flatMap(fn ($item) => $item['addons'] ?? [])
                    ->pluck('id')
                    ->filter()
                    ->unique()
                    ->values();

                $addonCatalog = DB::table('add_ons')
                    ->whereIn('id', $addonIds)
                    ->get()
                    ->keyBy('id');

                if ($request->filled('coupon_id')) {
                    $coupon = Coupon::query()->active()->find($request->coupon_id);
                }

                $grossAmount = collect($request->items)->sum(function ($item) {
                    return (float) ($item['subtotal'] ?? 0);
                });
                $totalQty = collect($request->items)->sum(function ($item) {
                    return (int) ($item['quantity'] ?? 1);
                });
                $couponAmount = (float) ($coupon?->amount ?? 0);
                if ($coupon && $coupon->discount_type === 'per_item') {
                    $discountAmount = min($couponAmount * $totalQty, $grossAmount);
                } else {
                    $discountAmount = min($couponAmount, $grossAmount);
                }
                $totalAmount = $grossAmount - $discountAmount;
                $cashReceived = $request->cash_received;
                $changeAmount = ($request->payment_method === 'Cash') ? ($cashReceived - $totalAmount) : 0;

                // 1. Simpan Header Transaksi (Ditambah kolom member_id)
                $transactionId = DB::table('transactions')->insertGetId([
                    'transaction_code' => 'TRX' . date('YmdHis') . rand(100, 999),
                    'member_id' => $request->member_id ?? null, // Simpan ID Member jika ada
                    'coupon_id' => $coupon?->id,
                    'coupon_name' => $coupon?->name,
                    'pembeli' => $request->pembeli ?? 'Umum',
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->payment_method,
                    'cash_received' => ($request->payment_method === 'Cash') ? $cashReceived : null,
                    'change_amount' => $changeAmount,
                    'discount_amount' => $discountAmount,
                    'transaction_date' => now(),
                    'source' => 'offline',
                    'created_at' => now(),
                ]);

                // --- LOGIKA TAMBAH POIN MEMBER ---
                // Hanya jalan jika member_id dikirim dari frontend
                if ($request->member_id) {
                    DB::table('members')
                        ->where('id', $request->member_id)
                        ->increment('points', 10);
                }
                // ---------------------------------

                // 2. Simpan Detail Item & POTONG STOK
                foreach ($request->items as $item) {
                    $selectedAddons = collect($item['addons'] ?? [])
                        ->map(function ($addon) use ($addonCatalog) {
                            $masterAddon = $addonCatalog->get($addon['id']);

                            if (!$masterAddon) {
                                return null;
                            }

                            return [
                                'id' => (int) $masterAddon->id,
                                'name' => $masterAddon->name,
                                'price' => $addon['price'] ?? $masterAddon->price,
                                'category' => $masterAddon->category,
                                'inventory_mode' => $masterAddon->inventory_mode,
                                'ingredient_id' => $masterAddon->ingredient_id,
                                'ingredient_amount' => $masterAddon->ingredient_amount,
                            ];
                        })
                        ->filter()
                        ->values();

                    $transactionItemId = DB::table('transaction_items')->insertGetId([
                        'transaction_id' => $transactionId,
                        'menu_item_id' => $item['menu_item_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['subtotal'],
                        'created_at' => now(),
                    ]);
                    if ($selectedAddons->isNotEmpty()) {
                        foreach ($selectedAddons as $addon) {
                            DB::table('transaction_item_addons')->insert([
                                'transaction_item_id' => $transactionItemId,
                                'add_on_id' => $addon['id'],
                                'name' => $addon['name'],
                                'category' => $addon['category'],
                                'inventory_mode' => $addon['inventory_mode'],
                                'ingredient_id' => $addon['ingredient_id'],
                                'ingredient_amount' => $addon['ingredient_amount'],
                                'price' => $addon['price'], // Ini harga final (sudah 0 jika free swap)
                                'created_at' => now(),
                            ]);
                        }
                    }

                    $inventoryService->decrementMenuIngredients(
                        (int) $item['menu_item_id'],
                        (int) $item['quantity'],
                        $selectedAddons->all()
                    );
                }

                return [
                    'success' => true,
                    'change' => $changeAmount,
                    'id' => $transactionId,
                    'low_stock_count' => Ingredient::lowStock()->count()
                ];
            });

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkMember(Request $request)
    {
        $query = $request->get('query');

        // Cari member yang namanya atau no hp nya mirip
        $member = DB::table('members')
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhere('phone', 'LIKE', "%{$query}%")
            ->first();

        if ($member) {
            return response()->json([
                'exists' => true,
                'name' => $member->name,
                'phone' => $member->phone,
                'points' => $member->points,
                'id' => $member->id
            ]);
        }

        return response()->json(['exists' => false]);
    }
}
