<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Storage;

class MenuAdminController extends Controller
{
    public function index()
    {
        $menus = MenuItem::orderBy('urut', 'asc')->get();
        return view('admin.menus.index', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'selling_price' => 'required|numeric',
            'cost_price' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        // Handle Upload Gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            // Simpan di storage/app/public/menu
            $file->storeAs('menu', $filename, 'public');
            $data['gambar'] = $filename;
        }

        MenuItem::create($data);
        return back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $menu = MenuItem::find($id);

        // Tambahkan validasi agar proses lebih aman
        $request->validate([
            'name' => 'required',
            'selling_price' => 'required|numeric',
            'cost_price' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada di storage/app/public/menu/
            if ($menu->gambar) {
                Storage::delete('public/menu/' . $menu->gambar);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();

            // Simpan file baru
            $file->storeAs('menu', $filename, 'public');
            $data['gambar'] = $filename;
        } else {
            // JANGAN timpa kolom gambar jika tidak ada upload baru
            unset($data['gambar']);
        }

        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $menu->update($data);

        return back()->with('success', 'Menu berhasil diupdate!');
    }

    public function destroy($id)
    {
        $menu = MenuItem::find($id);
        $menu->delete();
        return back()->with('success', 'Menu dihapus!');
    }
}
