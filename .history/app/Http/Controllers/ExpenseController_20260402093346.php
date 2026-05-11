<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        $expenses = Expense::with('category')
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->orderBy('expense_date', 'desc')
            ->get();

        $totalExpense = $expenses->sum('amount');
        $categories = ExpenseCategory::all();
        $filterStartDate = $startDate->format('Y-m-d');
        $filterEndDate = $endDate->format('Y-m-d');
        $periodLabel = $startDate->isSameDay($endDate)
            ? $startDate->translatedFormat('d M Y')
            : $startDate->translatedFormat('d M Y') . ' - ' . $endDate->translatedFormat('d M Y');

        return view('pengeluaran', compact(
            'expenses',
            'totalExpense',
            'categories',
            'filterStartDate',
            'filterEndDate',
            'periodLabel'
        ));
    }

    public function store(Request $request)
    {
        // 1. BERSIHKAN TITIK DARI FORMAT RUPIAH
        // Mengubah "1.000.000" menjadi "1000000" sebelum divalidasi
        $request->merge([
            'amount' => str_replace('.', '', $request->amount)
        ]);

        // 2. Validasi (Sekarang aman karena sudah jadi angka murni)
        $request->validate([
            'category_id' => 'required',
            'description' => 'required',
            'amount' => 'required|numeric', // Laravel bakal happy karena ini angka
            'expense_date' => 'required'
        ]);

        // 3. Simpan
        Expense::create([
            'category_id' => $request->category_id,
            'description' => $request->description,
            'amount' => $request->amount, // Ini yang masuk ke DB (tanpa titik)
            'expense_date' => $request->expense_date,
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Pengeluaran berhasil dicatat!');
    }

    public function destroy($id)
    {
        Expense::find($id)->delete();
        return back()->with('success', 'Data dihapus');
    }
}
