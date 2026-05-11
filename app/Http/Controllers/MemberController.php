<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MemberActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function index()
    {
        $members = DB::table('members')->orderBy('name', 'asc')->get();
        $logs = MemberActivityLog::query()
            ->leftJoin('users', 'users.id', '=', 'member_activity_logs.user_id')
            ->select('member_activity_logs.*', 'users.name as actor_name', 'users.role as actor_role')
            ->latest('member_activity_logs.created_at')
            ->limit(15)
            ->get();

        return view('admin.members.index', compact('members', 'logs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30|unique:members,phone',
            'points' => 'nullable|integer|min:0',
        ]);

        $memberId = DB::table('members')->insertGetId([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'points' => $validated['points'] ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->writeLog($memberId, 'create', null, [
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'points' => $validated['points'] ?? 0,
        ]);

        return back()->with('success', 'Member baru berhasil didaftarkan!');
    }

    public function update(Request $request, $id)
    {
        $before = DB::table('members')->where('id', $id)->first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30|unique:members,phone,' . $id,
            'points' => 'required|integer|min:0',
        ]);

        DB::table('members')->where('id', $id)->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'points' => $validated['points'],
            'updated_at' => now(),
        ]);

        $this->writeLog($id, 'update', $before ? (array) $before : null, $validated);

        return back()->with('success', 'Data member berhasil diupdate!');
    }

    public function destroy($id)
    {
        $before = DB::table('members')->where('id', $id)->first();
        DB::table('members')->where('id', $id)->delete();

        $this->writeLog($id, 'delete', $before ? (array) $before : null, null);

        return back()->with('success', 'Member telah dihapus.');
    }

    private function writeLog(?int $memberId, string $action, ?array $beforeData, ?array $afterData): void
    {
        MemberActivityLog::create([
            'member_id' => $memberId,
            'user_id' => Auth::id(),
            'action' => $action,
            'before_data' => $beforeData,
            'after_data' => $afterData,
        ]);
    }
}
