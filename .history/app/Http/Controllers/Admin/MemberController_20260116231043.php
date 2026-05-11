<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function index()
    {
        $members = DB::table('members')->orderBy('name', 'asc')->get();
        return view('admin.members.index', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);
        DB::table('members')->insert([
            'name' => $request->name,
            'points' => $request->points ?? 0,
            'created_at' => now(),
        ]);
        return back()->with('success', 'Member baru berhasil didaftarkan!');
    }

    public function update(Request $request, $id)
    {
        DB::table('members')->where('id', $id)->update([
            'name' => $request->name,
            'points' => $request->points,
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Data member berhasil diupdate!');
    }

    public function destroy($id)
    {
        DB::table('members')->where('id', $id)->delete();
        return back()->with('success', 'Member telah dihapus.');
    }
}
