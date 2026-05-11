<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Ingredient;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    public function index($menu_id)
    {
        $menu = MenuItem::findOrFail($menu_id);
        $ingredients = Ingredient::all(); // Untuk pilihan di dropdown

        // Ambil data resep dengan join manual karena tidak pakai FK
        $recipes = DB::table('menu_ingredients')
            ->join('ingredients', 'menu_ingredients.ingredient_id', '=', 'ingredients.id')
            ->where('menu_item_id', $menu_id)
            ->select('menu_ingredients.*', 'ingredients.name', 'ingredients.unit')
            ->get();

        return view('admin.menus.recipe', compact('menu', 'ingredients', 'recipes'));
    }

    public function store(Request $request, $menu_id)
    {
        DB::table('menu_ingredients')->insert([
            'menu_item_id' => $menu_id,
            'ingredient_id' => $request->ingredient_id,
            'amount' => $request->amount,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Bahan berhasil ditambahkan ke resep!');
    }

    public function destroy($id)
    {
        DB::table('menu_ingredients')->where('id', $id)->delete();
        return back()->with('success', 'Bahan resep dihapus!');
    }
}
