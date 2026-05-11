<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChatBotController extends Controller
{
    public function index()
    {
        return view('admin.chatbot.index');
    }

    public function ask(Request $request)
    {
        $message = strtolower($request->message);
        $reply = "Aduh sori Bro, saya belum paham. Coba tanya:<br>• cek stok bahan<br>• penjualan hari ini<br>• pengeluaran hari ini";

        // Gunakan Carbon untuk memastikan format tanggal akurat
        $today = \Carbon\Carbon::today()->toDateString();

        // 1. LOGIC STOK (Sudah Aman)
        if (str_contains($message, 'stok')) {
            $ingredients = DB::table('ingredients')->get();
            if ($ingredients->count() > 0) {
                $reply = "<b>📦 STATUS STOK BAHAN</b><br><br>";
                foreach ($ingredients as $item) {
                    $isLow = $item->stock <= 10;
                    $status = $isLow ? "<span class='text-red-500 font-bold'>⚠️ Wajib Beli!</span>" : "<span class='text-green-500'>✅ Aman</span>";
                    $reply .= "• " . strtoupper($item->name) . ": " . number_format($item->stock, 0) . " " . ($item->unit ?? '') . " [" . $status . "]<br>";
                }
            }
        }

        // 2. FIX LOGIC PENJUALAN
        elseif (str_contains($message, 'jual') || str_contains($message, 'laku') || str_contains($message, 'penjualan')) {
            // Hitung Qty Cup
            $totalCup = DB::table('transaction_items')
                ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
                ->whereDate('transactions.transaction_date', $today)
                ->whereNull('transactions.deleted_at')
                ->sum('transaction_items.quantity');

            // Hitung Total Uang
            $totalDuit = DB::table('transactions')
                ->whereDate('transaction_date', $today)
                ->whereNull('deleted_at')
                ->sum('total_amount');

            $reply = "<b>💰 LAPORAN PENJUALAN HARI INI</b><br><br>";
            $reply .= "• Terjual: <b>" . ($totalCup ?? 0) . " Cup</b><br>";
            $reply .= "• Omset: <b>Rp " . number_format($totalDuit, 0, ',', '.') . "</b><br><br>";
            $reply .= "Gokil, gas terus MatchaBoy-nya Bro! 🔥";
        }

        // 3. FIX LOGIC PENGELUARAN
        elseif (str_contains($message, 'keluar') || str_contains($message, 'pengeluaran') || str_contains($message, 'biaya')) {
            // Pastikan kolom tanggal di tabel expenses adalah 'created_at' atau 'date'
            // Di sini saya coba cek menggunakan 'created_at' sesuai standar Laravel
            $totalPengeluaran = DB::table('expenses')
                ->whereDate('created_at', $today)
                ->sum('amount');

            $rincian = DB::table('expenses')
                ->whereDate('created_at', $today)
                ->get();

            $reply = "<b>💸 PENGELUARAN HARI INI</b><br><br>";
            if ($totalPengeluaran > 0) {
                $reply .= "Total: <b>Rp " . number_format($totalPengeluaran, 0, ',', '.') . "</b><br><br>";
                $reply .= "Rincian:<br>";
                foreach ($rincian as $exp) {
                    $reply .= "- " . $exp->description . " (Rp " . number_format($exp->amount, 0, ',', '.') . ")<br>";
                }
            } else {
                $reply .= "Belum ada pengeluaran hari ini. Mantap, hemat!";
            }
        }

        return response()->json(['reply' => $reply]);
    }
}
