<?php

namespace App\Services;

use Illuminate\Support\Enumerable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function decrementMenuIngredients(int $menuItemId, int $quantity, array $addons = []): void
    {
        $this->adjustMenuIngredients($menuItemId, $quantity, 'decrement', $addons);
    }

    public function incrementMenuIngredients(int $menuItemId, int $quantity, array $addons = []): void
    {
        $this->adjustMenuIngredients($menuItemId, $quantity, 'increment', $addons);
    }

    public function restoreTransactionItems(Enumerable $items): void
    {
        $addonsByItemId = DB::table('transaction_item_addons')
            ->whereIn('transaction_item_id', $items->pluck('id'))
            ->get()
            ->groupBy('transaction_item_id');

        foreach ($items as $item) {
            $addons = $addonsByItemId->get($item->id, collect())->map(function ($addon) {
                return (array) $addon;
            })->all();

            $this->incrementMenuIngredients((int) $item->menu_item_id, (int) $item->quantity, $addons);
        }
    }

    private function adjustMenuIngredients(int $menuItemId, int $quantity, string $operation, array $addons = []): void
    {
        if ($quantity <= 0) {
            return;
        }

        $recipes = DB::table('menu_ingredients')
            ->join('ingredients', 'ingredients.id', '=', 'menu_ingredients.ingredient_id')
            ->where('menu_item_id', $menuItemId)
            ->select('menu_ingredients.ingredient_id', 'menu_ingredients.amount', 'ingredients.inventory_category')
            ->get();

        $preparedAddons = collect($addons);
        $replaceAddons = $preparedAddons
            ->filter(fn ($addon) => ($addon['inventory_mode'] ?? null) === 'replace' && !empty($addon['category']))
            ->keyBy('category');
        $additiveAddons = $preparedAddons
            ->filter(fn ($addon) => ($addon['inventory_mode'] ?? 'add') === 'add' && !empty($addon['ingredient_id']));

        $replacedBaseAmounts = [];

        foreach ($recipes as $recipe) {
            $category = $recipe->inventory_category ?: 'other';

            if ($replaceAddons->has($category)) {
                $replacedBaseAmounts[$category] = ($replacedBaseAmounts[$category] ?? 0) + (int) $recipe->amount;
                continue;
            }

            $amount = (int) $recipe->amount * $quantity;
            $this->adjustIngredientStock((int) $recipe->ingredient_id, $amount, $operation);
        }

        foreach ($replaceAddons as $category => $addon) {
            $ingredientId = (int) ($addon['ingredient_id'] ?? 0);
            $baseAmount = (int) ($replacedBaseAmounts[$category] ?? 0);
            $amountPerUnit = (int) ($addon['ingredient_amount'] ?? 0);

            if ($ingredientId <= 0) {
                continue;
            }

            if ($amountPerUnit <= 0) {
                $amountPerUnit = $baseAmount;
            }

            $this->adjustIngredientStock($ingredientId, $amountPerUnit * $quantity, $operation);
        }

        foreach ($additiveAddons as $addon) {
            $ingredientId = (int) ($addon['ingredient_id'] ?? 0);
            $amountPerUnit = (int) ($addon['ingredient_amount'] ?? 0);

            if ($ingredientId <= 0) {
                continue;
            }

            if ($amountPerUnit <= 0) {
                $amountPerUnit = 1;
            }

            $this->adjustIngredientStock($ingredientId, $amountPerUnit * $quantity, $operation);
        }
    }

    private function adjustIngredientStock(int $ingredientId, int $amount, string $operation): void
    {
        if ($ingredientId <= 0 || $amount <= 0) {
            return;
        }

        $ingredientQuery = DB::table('ingredients')->where('id', $ingredientId);

        if ($operation === 'increment') {
            $ingredientQuery->increment('stock', $amount);
            return;
        }

        $ingredientQuery->decrement('stock', $amount);
    }
}
