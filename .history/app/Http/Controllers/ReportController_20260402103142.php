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
            ->select('payment_method', 'source', DB::raw('SUM(total_amount) as total'), DB::raw('SUM(platform_fee) as total_fee'), DB::raw('SUM(discount_amount) as total_discount'))
            ->groupBy('payment_method', 'source')
            ->get();

        $shopeeRevenue = $paymentData->where('source', 'shopee')->sum('total');
        $totalShopeeFees = $paymentData->sum('total_fee');
        $totalCouponDiscounts = $paymentData->where('source', 'offline')->sum('total_discount');

        $dbQris = $paymentData->where('payment_method', 'QRIS')->where('source', 'offline')->first()->total ?? 0;
        $dbCash = $paymentData->where('payment_method', 'Cash')->where('source', 'offline')->first()->total ?? 0;
        $qrisRevenue = $dbQris;
        $cashRevenue = $dbCash;

        $transactionDetails = $this->buildTransactionBreakdown($startDateTime, $endDateTime, 'desc');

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
            'totalCouponDiscounts',
            'transactionDetails',
            'topMenus'
        ));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-d');
        $endDate = $request->end_date ?? date('Y-m-d');

        $transactions = $this->buildTransactionBreakdown($startDate . ' 00:00:00', $endDate . ' 23:59:59', 'asc')
            ->map(function ($item) {
                $item->tanggal = $item->transaction_date;
                $item->nama = $item->pembeli;
                $item->payment = $item->payment_method;
                $item->harga_satuan = $item->harga_asli;
                $item->diskon_nominal = $item->potongan_label;
                $item->total = $item->total_akhir;
                $item->keterangan = $item->potongan_name ?: '-';

                return $item;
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

    private function buildTransactionBreakdown(string $startDateTime, string $endDateTime, string $sortDirection = 'desc')
    {
        $rows = DB::table('transactions')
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
                'transactions.platform_fee',
                'transactions.discount_amount',
                'transactions.coupon_name',
                'transactions.total_amount as net_db',
                'menu_items.name as variant',
                'transaction_items.quantity',
                'transaction_items.subtotal as subtotal_item',
                'members.id as is_member'
            )
            ->orderBy('transactions.transaction_date', $sortDirection)
            ->get();

        $transactionSubtotals = DB::table('transaction_items')
            ->whereIn('transaction_id', $rows->pluck('id')->unique()->filter())
            ->select('transaction_id', DB::raw('SUM(subtotal) as subtotal_total'))
            ->groupBy('transaction_id')
            ->pluck('subtotal_total', 'transaction_id');

        return $rows->flatMap(function ($item) use ($transactionSubtotals) {
            $rows = [];
            $qty = max((int) ($item->quantity ?? 1), 1);
            $unitSubtotal = ((float) ($item->subtotal_item ?? 0)) / $qty;
            $totalSubtotalTrx = (float) ($transactionSubtotals[$item->id] ?? 0);

            for ($i = 0; $i < $qty; $i++) {
                $cup = clone $item;
                $cup->quantity = 1;
                $cup->harga_asli = $unitSubtotal;

                $porsi = $unitSubtotal / max($totalSubtotalTrx, 1);

                if ($item->source === 'shopee') {
                    $cup->total_akhir = (float) $item->net_db * $porsi;
                    $cup->potongan_label = (float) ($item->platform_fee ?? 0) * $porsi;
                    $cup->potongan_name = ($cup->potongan_label > 0) ? 'Fee Admin' : null;
                    $cup->tipe_potongan = 'admin';
                } else {
                    $discount = (float) ($item->discount_amount ?? 0) * $porsi;

                    $cup->total_akhir = $unitSubtotal - $discount;
                    $cup->potongan_label = $discount;
                    $cup->potongan_name = $discount > 0 ? ($item->coupon_name ?: 'Kupon') : null;
                    $cup->tipe_potongan = 'coupon';
                }

                $rows[] = $cup;
            }

            return $rows;
        });
    }
}
