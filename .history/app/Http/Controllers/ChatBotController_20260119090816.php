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
        $reply = "Aduh sori Bro, saya belum paham maksudnya. Coba tanya 'cek semua stok', 'jual berapa cup', atau 'pengeluaran hari ini'.";

        // 1. CEK SEMUA STOK BAHAN
        if (str_contains($message, 'semua stok') || str_contains($message, 'stok bahan')) {
            $ingredients = DB::table('ingredients')->get();

            if ($ingredients->count() > 0) {
                $reply = "Oke Bro, ini rincian stok bahan kita:\n";
                foreach ($ingredients as $item) {
                    $reply .= "• " . $item->name . ": " . number_format($item->stock, 0) . " " . ($item->unit ?? 'unit') . "\n";
                }
                $reply .= "\nSegera belanja kalau ada yang tipis ya!";
            } else {
                $reply = "Belum ada data bahan di database nih, Bro.";
            }
        }

        // 2. CEK PENJUALAN HARI INI (BERAPA CUP)
        elseif (str_contains($message, 'jual') || str_contains($message, 'laku') || str_contains($message, 'berapa cup')) {
            $totalCup = DB::table('transaction_items')
                ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
                ->whereDate('transactions.transaction_date', now()->format('Y-m-d'))
                ->whereNull('transactions.deleted_at') // Pastikan tidak menghitung yang sudah dihapus
                ->sum('transaction_items.quantity');

            $totalDuit = DB::table('transactions')
                ->whereDate('transaction_date', now()->format('Y-m-d'))
                ->whereNull('deleted_at')
                . sum('total_amount');

            $reply = "Laporan Penjualan Hari Ini:\n";
            $reply .= "• Terjual: " . ($totalCup ?? 0) . " Cup\n";
            $reply .= "• Omset: Rp " . number_format($totalDuit, 0, ',', '.') . "\n";
            $reply .= "Gokil, gas terus Bro!";
        }

        // 3. CEK PENGELUARAN HARI INI
        elseif (str_contains($message, 'keluar') || str_contains($message, 'pengeluaran') || str_contains($message, 'biaya')) {
            // Asumsi kamu punya tabel 'expenses' atau 'spending'
            $totalPengeluaran = DB::table('expenses')
                ->whereDate('date', now()->format('Y-m-d'))
                ->sum('amount');

            $rincian = DB::table('expenses')
                ->whereDate('date', now()->format('Y-m-d'))
                ->get();

            if ($totalPengeluaran > 0) {
                $reply = "Total pengeluaran hari ini: Rp " . number_format($totalPengeluaran, 0, ',', '.') . "\n";
                $reply .= "Rincian:\n";
                foreach ($rincian as $exp) {
                    $reply .= "• " . $exp->description . " (Rp " . number_format($exp->amount, 0, ',', '.') . ")\n";
                }
            } else {
                $reply = "Hari ini belum ada catatan pengeluaran, Bro. Masih aman!";
            }
        }

        return response()->json(['reply' => nl2br($reply)]);
    }
}
