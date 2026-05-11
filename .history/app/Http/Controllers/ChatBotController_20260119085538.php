<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatBotController extends Controller
{
    public function ask(Request $request)
    {
        $chat = strtolower($request->message);
        $response = "Maaf Bro, saya kurang paham. Coba tanya 'stok matcha' atau 'penjualan hari ini'.";

        // Logic Cek Stok
        if (str_contains($chat, 'stok')) {
            if (str_contains($chat, 'matcha')) {
                $stok = DB::table('ingredients')->where('name', 'like', '%matcha%')->first();
                $response = "Stok Matcha saat ini tinggal " . ($stok->stock ?? 0) . " gram, Bro.";
            } elseif (str_contains($chat, 'cup')) {
                $stok = DB::table('ingredients')->where('name', 'like', '%cup%')->first();
                $response = "Sisa Cup kita ada " . ($stok->stock ?? 0) . " pcs lagi.";
            }
        }

        // Logic Cek Penjualan
        if (str_contains($chat, 'terjual') || str_contains($chat, 'laku')) {
            $count = DB::table('transaction_items')
                ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
                ->whereDate('transactions.transaction_date', today())
                ->sum('quantity');
            $response = "Hari ini sudah terjual " . ($count ?? 0) . " cup, Bro. Semangat!";
        }

        return response()->json(['reply' => $response]);
    }
}
