<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChatBotController extends Controller
{
    /**
     * Menampilkan halaman chat asisten pribadi
     */
    public function index()
    {
        // Kita cukup return view saja, karena data akan ditarik via AJAX saat chat
        return view('admin.chatbot.index');
    }

    /**
     * Memproses pertanyaan user dan memberikan jawaban
     */
    public function ask(Request $request)
    {
        $message = strtolower($request->message);
        $reply = "Aduh sori Bro, saya belum paham maksudnya. Coba tanya 'stok matcha', 'stok cup', atau 'penjualan hari ini'.";

        // LOGIKA CEK STOK BAHAN
        if (str_contains($message, 'stok')) {
            if (str_contains($message, 'matcha')) {
                $item = DB::table('ingredients')->where('name', 'like', '%matcha%')->first();
                $reply = $item
                    ? "Stok Matcha kita saat ini tinggal " . number_format($item->stock, 0) . " gram, Bro."
                    : "Data bahan matcha nggak ketemu di sistem, Bro.";
            }
            elseif (str_contains($message, 'cup')) {
                $item = DB::table('ingredients')->where('name', 'like', '%cup%')->first();
                $reply = $item
                    ? "Sisa Cup ada " . number_format($item->stock, 0) . " pcs lagi. Aman lah ya?"
                    : "Data stok cup belum di-input di sistem, Bro.";
            }
        }

        // LOGIKA CEK PENJUALAN HARI INI
        if (str_contains($message, 'jual') || str_contains($message, 'laku') || str_contains($message, 'terjual')) {
            $totalCup = DB::table('transaction_items')
                ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
                ->whereDate('transactions.transaction_date', Carbon::today())
                ->sum('transaction_items.quantity');

            $totalDuit = DB::table('transactions')
                ->whereDate('transaction_date', Carbon::today())
                ->sum('total_amount');

            $reply = "Laporan buat hari ini: Kita sudah jual " . ($totalCup ?? 0) . " cup dengan total uang masuk Rp " . number_format($totalDuit, 0, ',', '.') . ", Bro. Gas terus!";
        }

        // LOGIKA CEK MEMBER (Contoh tambahan)
        if (str_contains($message, 'member')) {
            $count = DB::table('members')->count();
            $reply = "Saat ini kita sudah punya " . $count . " member terdaftar di MatchaBoy, Bro.";
        }

        return response()->json([
            'reply' => $reply
        ]);
    }
}
