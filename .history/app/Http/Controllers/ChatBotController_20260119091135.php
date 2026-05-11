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
        $reply = "Maaf Bro, saya belum paham. Coba tanya 'stok matcha' atau 'jual berapa cup'.";

        // LOGIC CEK STOK SATUAN (Pintar mencocokkan nama bahan)
        if (str_contains($message, 'stok')) {
            // Bersihkan kata 'stok' dan spasi untuk mencari nama bahannya
            $keyword = trim(str_replace('stok', '', $message));

            $item = DB::table('ingredients')
                ->where('name', 'like', '%' . $keyword . '%')
                ->first();

            if ($item) {
                $reply = "Sisa stok " . strtoupper($item->name) . " saat ini adalah " . number_format($item->stock, 0) . " " . ($item->unit ?? 'unit') . ", Bro.";
            } else {
                $reply = "Bahan '" . $keyword . "' nggak ketemu di data stok, Bro. Coba cek lagi namanya.";
            }

            // Jika user cuma ngetik 'stok' tanpa nama bahan
            if (empty($keyword)) {
                $reply = "Mau cek stok apa? Contoh: 'stok matcha' atau 'stok cup'.";
            }
        }

        // LOGIC PENJUALAN & PENGELUARAN (Tetap sama seperti sebelumnya)
        elseif (str_contains($message, 'jual') || str_contains($message, 'laku')) {
            // ... (Kodingan penjualan yang sudah dibuat sebelumnya) ...
        }

        return response()->json(['reply' => $reply]);
    }
}
