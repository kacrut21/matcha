<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-d');
        $endDate = $request->end_date ?? date('Y-m-d');
        $startDateTime = $startDate . ' 00:00:00';
        $endDateTime = $endDate . ' 23:59:59';

        // 1. Data untuk Summary Cards (Net Revenue)
        $paymentData = DB::table('transactions')
            ->whereBetween('transaction_date', [$startDateTime, $endDateTime])
            ->select('payment_method', 'source', DB::raw('SUM(total_amount) as total'), DB::raw('SUM(platform_fee) as total_fee'))
            ->groupBy('payment_method', 'source')
            ->get();

        $shopeeRevenue = $paymentData->where('source', 'shopee')->sum('total');
        $totalShopeeFees = $paymentData->sum('total_fee');

        // Hitung Offline (Belum potong diskon Jumat manual jika ada)
        $dbQris = $paymentData->where('payment_method', 'QRIS')->where('source', 'offline')->first()->total ?? 0;
        $dbCash = $paymentData->where('payment_method', 'Cash')->where('source', 'offline')->first()->total ?? 0;

        // 2. Query Detail & Pecah per Cup (flatMap)
        $transactionDetails = DB::table('transactions')
            ->leftJoin('transaction_items', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->leftJoin('menu_items', 'transaction_items.menu_item_id', '=', 'menu_items.id')
            ->leftJoin('members', 'transactions.pembeli', '=', 'members.name')
            ->whereBetween('transactions.transaction_date', [$startDateTime, $endDateTime])
            ->select(
                'transactions.id',
                'transactions.transaction_date',
                'transactions.pembeli',
                'transactions.payment_method',
                'transactions.source',
                'transactions.gross_amount',
                'transactions.platform_fee',
                'transactions.total_amount as net_db',
                'menu_items.name as variant',
                'transaction_items.price as harga_asli',
                'transaction_items.quantity',
                'transaction_items.subtotal as subtotal_item',
                'members.id as is_member'
            )
            ->orderBy('transactions.transaction_date', 'desc')
            ->get()
            ->flatMap(function ($item) {
                $rows = [];
                $qty = $item->quantity ?? 1;

                // Hitung total subtotal untuk pembagi porsi Shopee
                $totalSubtotalTrx = DB::table('transaction_items')
                    ->where('transaction_id', $item->id)
                    ->sum('subtotal');

                for ($i = 0; $i < $qty; $i++) {
                    $cup = clone $item;
                    $cup->quantity = 1;

                    // Porsi harga per cup dibanding total transaksi
                    $porsi = $item->harga_asli / max($totalSubtotalTrx, 1);

                    if ($item->source == 'shopee') {
                        $cup->total_akhir = $item->net_db * $porsi;
                        $cup->potongan_label = $item->platform_fee * $porsi;
                        $cup->tipe_potongan = 'admin';
                    } else {
                        $isFriday = date('N', strtotime($item->transaction_date)) == 5;
                        $isOG = str_contains(strtolower($item->variant), 'og');
                        $disc = ($isFriday && $isOG) ? 5000 : 0;

                        $cup->total_akhir = $item->harga_asli - $disc;
                        $cup->potongan_label = $disc;
                        $cup->tipe_potongan = 'jumat';
                    }
                    $rows[] = $cup;
                }
                return $rows;
            });

        // 3. Final Revenue Calculation dari Data yang sudah di-split (Agar Akurat)
        $qrisRevenue = $transactionDetails->where('source', 'offline')->where('payment_method', 'QRIS')->sum('total_akhir');
        $cashRevenue = $transactionDetails->where('source', 'offline')->where('payment_method', 'Cash')->sum('total_akhir');
        $revenue = $qrisRevenue + $cashRevenue + $shopeeRevenue;

        // 4. HPP, Expense & Profit (Gunakan data standar)
        $totalHpp = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('menu_items', 'transaction_items.menu_item_id', '=', 'menu_items.id')
            ->whereBetween('transactions.transaction_date', [$startDateTime, $endDateTime])
            ->sum(DB::raw('menu_items.cost_price * transaction_items.quantity'));

        $totalExpense = DB::table('expenses')->whereBetween('expense_date', [$startDate, $endDate])->sum('amount');
        $netProfit = $revenue - $totalHpp - $totalExpense;

        // 5. Top Charts Data
        $topMenus = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('menu_items', 'transaction_items.menu_item_id', '=', 'menu_items.id')
            ->whereBetween('transactions.transaction_date', [$startDateTime, $endDateTime])
            ->select('menu_items.name', DB::raw('SUM(transaction_items.quantity) as qty'))
            ->groupBy('menu_items.id', 'menu_items.name')
            ->orderBy('qty', 'desc')->limit(5)->get();

        return view('admin.reports.index', compact(
            'revenue',
            'totalHpp',
            'totalExpense',
            'netProfit',
            'startDate',
            'endDate',
            'qrisRevenue',
            'cashRevenue',
            'shopeeRevenue',
            'totalShopeeFees',
            'transactionDetails',
            'topMenus'
        ));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-d');
        $endDate = $request->end_date ?? date('Y-m-d');

        // Logika flatMap yang sama agar data Excel identik dengan Dashboard
        $transactions = DB::table('transactions')
            ->leftJoin('transaction_items', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->leftJoin('menu_items', 'transaction_items.menu_item_id', '=', 'menu_items.id')
            ->whereBetween('transactions.transaction_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select(
                'transactions.id',
                'transactions.transaction_date as tanggal',
                'transactions.pembeli as nama',
                'transactions.payment_method as payment',
                'transactions.source',
                'transactions.platform_fee',
                'transactions.total_amount as net_db',
                'menu_items.name as variant',
                'transaction_items.price as harga_satuan',
                'transaction_items.quantity as qty'
            )
            ->orderBy('transactions.transaction_date', 'asc')
            ->get()
            ->flatMap(function ($item) {
                $rows = [];
                $qty = $item->qty ?? 1;
                $totalSubtotalTrx = DB::table('transaction_items')->where('transaction_id', $item->id)->sum(DB::raw('price * quantity'));

                for ($i = 0; $i < $qty; $i++) {
                    $cup = clone $item;
                    $porsi = $item->harga_satuan / max($totalSubtotalTrx, 1);

                    if ($item->source == 'shopee') {
                        $cup->diskon_nominal = $item->platform_fee * $porsi;
                        $cup->total = $item->net_db * $porsi;
                        $cup->keterangan = 'Fee Shopee';
                    } else {
                        $isFriday = date('N', strtotime($item->tanggal)) == 5;
                        $isOG = str_contains(strtolower($item->variant), 'og');
                        $disc = ($isFriday && $isOG) ? 5000 : 0;
                        $cup->diskon_nominal = $disc;
                        $cup->total = $item->harga_satuan - $disc;
                        $cup->keterangan = $disc > 0 ? 'Jumat Berkah' : '-';
                    }
                    $rows[] = $cup;
                }
                return $rows;
            });

        // Hitung Rekap untuk Footer Excel
        $totalCash = $transactions->where('source', 'offline')->where('payment', 'Cash')->sum('total');
        $totalQris = $transactions->where('source', 'offline')->where('payment', 'QRIS')->sum('total');
        $totalShopee = $transactions->where('source', 'shopee')->sum('total');

        $fileName = "Laporan_MatchaBoy_" . $startDate . "_to_" . $endDate . ".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$fileName\"");

        return view('admin.reports.excel', compact('transactions', 'startDate', 'endDate', 'totalCash', 'totalQris', 'totalShopee'));
    }
}
