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
        $reply = "Aduh sori Bro, saya belum paham. Coba tanya:\n- 'cek stok bahan'\n- 'penjualan hari ini'\n- 'pengeluaran hari ini'";

        // 1. CEK SEMUA STOK BAHAN DENGAN INDIKATOR
        if (str_contains($message, 'stok')) {
            $ingredients = DB::table('ingredients')->get();

            if ($ingredients->count() > 0) {
                $reply = "📦 *STATUS STOK BAHAN*\n\n";
                foreach ($ingredients as $item) {
                    // Tentukan batas minimum stok (misal 10 atau 500g tergantung unit)
                    // Kamu bisa sesuaikan angka ini sesuai kebutuhan
                    $isLow = $item->stock <= 10;
                    $status = $isLow ? "⚠️ *Wajib Beli!*" : "✅ Aman";

                    $reply .= "• " . strtoupper($item->name) . ": " . number_format($item->stock, 0) . " " . ($item->unit ?? '') . " [" . $status . "]\n";
                }
                $reply .= "\nJangan sampai kehabisan stok ya, Bro!";
            } else {
                $reply = "Data bahan belum ada di database nih.";
            }
        }

        // 2. CEK PENJUALAN HARI INI
        elseif (str_contains($message, 'jual') || str_contains($message, 'laku') || str_contains($message, 'penjualan')) {
            $totalCup = DB::table('transaction_items')
                ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
                ->whereDate('transactions.transaction_date', now()->format('Y-m-d'))
                ->whereNull('transactions.deleted_at')
                ->sum('transaction_items.quantity');

            $totalDuit = DB::table('transactions')
                ->whereDate('transaction_date', now()->format('Y-m-d'))
                ->whereNull('deleted_at')
                ->sum('total_amount');

            $reply = "💰 *LAPORAN PENJUALAN HARI INI*\n\n";
            $reply .= "• Terjual: " . ($totalCup ?? 0) . " Cup\n";
            $reply .= "• Omset: Rp " . number_format($totalDuit, 0, ',', '.') . "\n";
            $reply .= "\nSemangat, makin sore makin rame biasanya! 🔥";
        }

        // 3. CEK PENGELUARAN HARI INI
        elseif (str_contains($message, 'keluar') || str_contains($message, 'pengeluaran') || str_contains($message, 'biaya')) {
            $totalPengeluaran = DB::table('expenses')
                ->whereDate('date', now()->format('Y-m-d'))
                ->sum('amount');

            $rincian = DB::table('expenses')
                ->whereDate('date', now()->format('Y-m-d'))
                ->get();

            $reply = "💸 *PENGELUARAN HARI INI*\n\n";
            if ($totalPengeluaran > 0) {
                $reply .= "Total: Rp " . number_format($totalPengeluaran, 0, ',', '.') . "\n";
                $reply .= "Rincian:\n";
                foreach ($rincian as $exp) {
                    $reply .= "- " . $exp->description . " (Rp " . number_format($exp->amount, 0, ',', '.') . ")\n";
                }
            } else {
                $reply .= "Belum ada pengeluaran hari ini. Mantap, hemat!";
            }
        }

        return response()->json(['reply' => $reply]);
    }
}
