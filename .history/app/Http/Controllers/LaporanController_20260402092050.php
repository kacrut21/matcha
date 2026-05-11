<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Expense;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // 1. FILTER TANGGAL (Default: Hari Ini)
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::today();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::today()->endOfDay();

        // 2. AMBIL DATA TRANSAKSI
        // Kita tambahkan 'items.addons' agar data topping ikut terpanggil
        $transactions = Transaction::with(['items.menu', 'items.addons'])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->orderBy('transaction_date', 'desc')
            ->get();

        // 3. AMBIL DATA PENGELUARAN
        $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate])->get();

        // 4. HITUNG RINGKASAN
        $totalOmset = $transactions->sum('total_amount'); // Uang Masuk
        $totalKeluar = $expenses->sum('amount');          // Uang Keluar
        $labaBersih = $totalOmset - $totalKeluar;         // Sisa Duit

        return view('laporan', compact(
            'transactions',
            'totalOmset',
            'totalKeluar',
            'labaBersih',
            'startDate',
            'endDate'
        ));
    }

    /**
     * FUNGSI HAPUS TRANSAKSI
     * Menghapus transaksi, item detail, dan addons penampung.
     */
    public function destroy($id, InventoryService $inventoryService)
    {
        try {
            DB::transaction(function () use ($id, $inventoryService) {
                // 1. AMBIL DATA ITEMS SEBELUM DIHAPUS
                // Kita butuh menu_item_id dan quantity-nya
                $items = DB::table('transaction_items')
                    ->where('transaction_id', $id)
                    ->get();

                $inventoryService->restoreTransactionItems($items);

                // --- PROSES HAPUS SEPERTI BIASA ---

                // Ambil ID items untuk hapus addons
                $itemIds = $items->pluck('id');

                // Hapus data di tabel penampung Add-ons
                DB::table('transaction_item_addons')
                    ->whereIn('transaction_item_id', $itemIds)
                    ->delete();

                // Hapus data di tabel items
                DB::table('transaction_items')
                    ->where('transaction_id', $id)
                    ->delete();

                // Hapus data di tabel transaksi utama
                DB::table('transactions')
                    ->where('id', $id)
                    ->delete();
            });

            return back()->with('success', 'Transaksi dihapus & stok dikembalikan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }
}
