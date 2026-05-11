<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingredient;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::orderBy('name', 'asc')->get();
        return view('admin.ingredients.index', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:ingredients,name',
            'unit' => 'required',
            'inventory_category' => 'required|in:other,susu,matcha_base,sweetener,topping,cup',
            'stock' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
        ]);

        Ingredient::create($validated);
        return back()->with('success', 'Bahan baku berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $ingredient = Ingredient::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|unique:ingredients,name,' . $ingredient->id,
            'unit' => 'required',
            'inventory_category' => 'required|in:other,susu,matcha_base,sweetener,topping,cup',
            'stock' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
        ]);

        $ingredient->update($validated);
        return back()->with('success', 'Data stok berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Ingredient::findOrFail($id)->delete();
        return back()->with('success', 'Bahan baku dihapus!');
    }
}
