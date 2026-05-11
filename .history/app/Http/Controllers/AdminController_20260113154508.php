<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Expense;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. RINGKASAN ATAS (CARD)
        $today = Carbon::today();
        $salesToday = Transaction::whereDate('transaction_date', $today)->sum('total_amount');
        $expenseToday = Expense::whereDate('expense_date', $today)->sum('amount');
        $profitToday = $salesToday - $expenseToday;
        $totalMenus = MenuItem::count();

        // 2. DATA GRAFIK (7 HARI TERAKHIR)
        // Kita butuh array tanggal, array total penjualan, dan array total pengeluaran
        $dates = [];
        $salesData = [];
        $expenseData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dates[] = Carbon::now()->subDays($i)->format('d M'); // Label (Tgl)

            // Query Penjualan per tanggal
            $sales = Transaction::whereDate('transaction_date', $date)->sum('total_amount');
            $salesData[] = $sales;

            // Query Pengeluaran per tanggal
            $expenses = Expense::whereDate('expense_date', $date)->sum('amount');
            $expenseData[] = $expenses;
        }

        return view('admin.dashboard', compact(
            'salesToday', 'expenseToday', 'profitToday', 'totalMenus',
            'dates', 'salesData', 'expenseData'
        ));
    }
}
