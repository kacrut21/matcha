<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopeeOrderController extends Controller
{
    public function index()
    {
        // Ambil data menu untuk pilihan di form
        $menuItems = DB::table('menu_items')->get();
        return view('shopee', compact('menuItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pembeli' => 'required|string|max:255',
            'gross_amount' => 'required|numeric|min:0',
            'net_received' => 'required|numeric|min:0|lte:gross_amount',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|integer|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ], [
            'net_received.lte' => 'Nominal diterima tidak boleh lebih besar dari subtotal aplikasi.',
        ]);

        DB::transaction(function () use ($validated) {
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

                    // --- LOGIKA POTONG STOK MULAI DISINI ---
                    // Ambil resep untuk menu ini
                    $recipes = DB::table('menu_ingredients')
                        ->where('menu_item_id', $item['menu_item_id'])
                        ->get();

                    foreach ($recipes as $recipe) {
                        // Kurangi stok di tabel gudang/ingredients kamu
                        DB::table('ingredients')
                            ->where('id', $recipe->ingredient_id)
                            ->decrement('stock', $recipe->amount * $item['quantity']);
                    }
                    // --- LOGIKA POTONG STOK SELESAI ---
                }
            }
        });

        return redirect()->back()->with('success', 'Order Shopee Berhasil Dicatat & Stok Berkurang!');
    }
}
