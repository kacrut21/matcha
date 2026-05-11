<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExpenseCategory; // Memanggil model kategori asli

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        $categories = ExpenseCategory::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:expense_categories,name'
        ]);

        ExpenseCategory::create([
            'name' => $request->name,
            'created_at' => now()
        ]);

        return back()->with('success', 'Kategori biaya berhasil ditambahkan!');
    }

    // TAMBAHKAN FUNGSI UPDATE INI
    public function update(Request $request, $id)
    {
        // Validasi: Nama harus unik, kecuali untuk kategori yang sedang diedit ini
        $request->validate([
            'name' => 'required|unique:expense_categories,name,' . $id
        ]);

        $category = ExpenseCategory::find($id);

        if (!$category) {
            return back()->with('error', 'Kategori tidak ditemukan!');
        }

        $category->update([
            'name' => $request->name
        ]);

        return back()->with('success', 'Kategori biaya berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $category = ExpenseCategory::find($id);

        // Cek apakah kategori ini sedang dipakai di tabel pengeluaran agar tidak error relasi
        $check = \App\Models\Expense::where('category_id', $id)->exists();

        if ($check) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih ada data pengeluarannya!');
        }

        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
