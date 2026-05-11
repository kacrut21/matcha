<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ShopeeOrderController extends Controller
{
    public function index()
    {
        // Ambil data menu untuk pilihan di form
        $menuItems = DB::table('menu_items')->get();
        return view('shopee', compact('menuItems'));
    }

    public function store(Request $request, InventoryService $inventoryService)
    {
        $validator = Validator::make($request->all(), [
            'pembeli' => 'required|string|max:255',
            'gross_amount' => 'required|numeric|min:0',
            'net_received' => 'required|numeric|min:0|lte:gross_amount',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|integer|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ], [
            'net_received.lte' => 'Nominal diterima tidak boleh lebih besar dari subtotal aplikasi.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $menuIds = collect($request->input('items', []))
                ->pluck('menu_item_id')
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            if ($menuIds->isEmpty()) {
                return;
            }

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
        });

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        DB::transaction(function () use ($validated, $inventoryService) {
            $gross = (float) $validated['gross_amount'];
            $net = (float) $validated['net_received'];
            $calculatedFee = $gross - $net;

            // 1. Simpan Header Transaksi
            $transactionId = DB::table('transactions')->insertGetId([
                'transaction_code' => 'SHP-' . date('YmdHis'),
                'member_id'        => 0,
                'pembeli'          => $validated['pembeli'],
                'total_amount'     => $net,
                'payment_method'   => 'ShopeePay', // Sesuaikan dengan enum db kamu dulu (Quick Fix)
                'cash_received'    => 0,
                'change_amount'    => 0,
                'transaction_date' => now(),
                'source'           => 'shopee',
                'gross_amount'     => $gross,
                'platform_fee'     => $calculatedFee,
            ]);

            // 2. Loop setiap item yang dibeli
            foreach ($validated['items'] as $item) {
                $menu = DB::table('menu_items')->where('id', $item['menu_item_id'])->first();

                if ($menu) {
                    // Simpan ke detail transaksi
                    DB::table('transaction_items')->insert([
                        'transaction_id' => $transactionId,
                        'menu_item_id'   => $item['menu_item_id'],
                        'quantity'       => $item['quantity'],
                        'price'          => $menu->selling_price,
                        'subtotal'       => $item['quantity'] * $menu->selling_price,
                        'created_at'     => now(),
                    ]);

                    $inventoryService->decrementMenuIngredients(
                        (int) $item['menu_item_id'],
                        (int) $item['quantity']
                    );
                }
            }
        });

        return redirect()->back()->with('success', 'Order Shopee Berhasil Dicatat & Stok Berkurang!');
    }
}
