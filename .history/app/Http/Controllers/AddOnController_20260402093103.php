<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddOnController extends Controller
{
    public function index()
    {
        $addons = DB::table('add_ons')->orderBy('category', 'asc')->get();
        $ingredients = DB::table('ingredients')->orderBy('name', 'asc')->get();
        return view('admin.add_ons.index', compact('addons', 'ingredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'category' => 'required|in:topping,susu,matcha_base,sweetener',
            'price' => 'required|numeric',
            'cost_price' => 'required|numeric',
            'inventory_mode' => 'required|in:add,replace',
            'ingredient_id' => 'nullable|integer|exists:ingredients,id',
            'ingredient_amount' => 'nullable|integer|min:0',
        ]);

        if (!empty($validated['ingredient_amount']) && empty($validated['ingredient_id'])) {
            return back()->withErrors([
                'ingredient_id' => 'Pilih bahan yang dipotong jika jumlah bahan per cup diisi.'
            ])->withInput();
        }

        DB::table('add_ons')->insert([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'cost_price' => $validated['cost_price'],
            'inventory_mode' => $validated['inventory_mode'],
            'ingredient_id' => $validated['ingredient_id'] ?? null,
            'ingredient_amount' => $validated['ingredient_amount'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Add-on berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required',
            'category' => 'required|in:topping,susu,matcha_base,sweetener',
            'price' => 'required|numeric',
            'cost_price' => 'required|numeric',
            'inventory_mode' => 'required|in:add,replace',
            'ingredient_id' => 'nullable|integer|exists:ingredients,id',
            'ingredient_amount' => 'nullable|integer|min:0',
        ]);

        if (!empty($validated['ingredient_amount']) && empty($validated['ingredient_id'])) {
            return back()->withErrors([
                'ingredient_id' => 'Pilih bahan yang dipotong jika jumlah bahan per cup diisi.'
            ])->withInput();
        }

        DB::table('add_ons')->where('id', $id)->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'cost_price' => $validated['cost_price'],
            'inventory_mode' => $validated['inventory_mode'],
            'ingredient_id' => $validated['ingredient_id'] ?? null,
            'ingredient_amount' => $validated['ingredient_amount'] ?? null,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Add-on berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('add_ons')->where('id', $id)->delete();
        return back()->with('success', 'Add-on berhasil dihapus!');
    }
}
