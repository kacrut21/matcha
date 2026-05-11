<?php

namespace App\Services;

use Illuminate\Support\Enumerable;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function decrementMenuIngredients(int $menuItemId, int $quantity): void
    {
        $this->adjustMenuIngredients($menuItemId, $quantity, 'decrement');
    }

    public function incrementMenuIngredients(int $menuItemId, int $quantity): void
    {
        $this->adjustMenuIngredients($menuItemId, $quantity, 'increment');
    }

    public function restoreTransactionItems(Enumerable $items): void
    {
        foreach ($items as $item) {
            $this->incrementMenuIngredients((int) $item->menu_item_id, (int) $item->quantity);
        }
    }

    private function adjustMenuIngredients(int $menuItemId, int $quantity, string $operation): void
    {
        if ($quantity <= 0) {
            return;
        }

        $recipes = DB::table('menu_ingredients')
            ->where('menu_item_id', $menuItemId)
            ->get();

        foreach ($recipes as $recipe) {
            $amount = (int) $recipe->amount * $quantity;

            if ($amount <= 0) {
                continue;
            }

            $ingredientQuery = DB::table('ingredients')->where('id', $recipe->ingredient_id);

            if ($operation === 'increment') {
                $ingredientQuery->increment('stock', $amount);
                continue;
            }

            $ingredientQuery->decrement('stock', $amount);
        }
    }
}
