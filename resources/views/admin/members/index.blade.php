@extends('layouts.admin')

@section('title', 'Database Member')

@section('content')
@if(session('success'))
<div class="mb-5 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm animate-fade-in">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
</div>
@endif

@if($errors->any())
<div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm">
    <span class="font-medium">{{ $errors->first() }}</span>
</div>
@endif

<div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
    <div class="px-4 md:px-6 py-5 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">Daftar Member Matcha</h3>
            <p class="text-xs text-gray-400 mt-1">Kelola data pelanggan loyal dan saldo poin mereka</p>
        </div>
        <button onclick="openModal('add')" class="w-full md:w-auto bg-gray-900 text-white px-5 py-3 md:py-2.5 rounded-xl text-sm font-bold hover:bg-gray-800 transition-all active:scale-95 shadow-lg flex justify-center items-center gap-2">
            <i class="fas fa-plus-circle text-xs"></i> Tambah Member
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                    <th class="py-4 px-6 whitespace-nowrap">ID Member</th>
                    <th class="py-4 px-6 whitespace-nowrap">Nama Lengkap</th>
                    <th class="py-4 px-6 whitespace-nowrap">No. HP</th>
                    <th class="py-4 px-6 text-center whitespace-nowrap">Saldo Poin</th>
                    <th class="py-4 px-6 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($members as $member)
                <tr class="group hover:bg-green-50/30 transition-colors duration-200">
                    <td class="py-4 px-6 whitespace-nowrap">
                        <span class="text-xs font-mono text-gray-400">#MB-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <span class="font-bold text-gray-700 block">{{ $member->name }}</span>
                        <span class="text-[10px] text-gray-400 italic">Terdaftar: {{ date('d M Y', strtotime($member->created_at)) }}</span>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500">{{ $member->phone }}</td>
                    <td class="py-4 px-6 text-center whitespace-nowrap">
                        <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-[11px] font-black">
                            {{ number_format($member->points, 0, ',','.') }} POIN
                        </span>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <div class="flex justify-end gap-2">
                            <button type="button" data-member='@json($member)' onclick="editMember(JSON.parse(this.dataset.member))"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-500 hover:text-white transition-all shadow-sm"
                                    title="Edit Member">
                                <i class="fas fa-edit text-xs"></i>
                            </button>

                            <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus member ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm"
                                    title="Hapus Member">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
    <div class="px-4 md:px-6 py-5 border-b border-gray-50 bg-white">
        <h3 class="font-bold text-gray-800 text-lg">Log Aktivitas Member</h3>
        <p class="text-xs text-gray-400 mt-1">Semua perubahan member oleh executive maupun staff akan terekam di sini</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50/50">
                    <th class="py-4 px-6 whitespace-nowrap">Waktu</th>
                    <th class="py-4 px-6 whitespace-nowrap">Aktor</th>
                    <th class="py-4 px-6 whitespace-nowrap">Aksi</th>
                    <th class="py-4 px-6 whitespace-nowrap">Member</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($logs as $log)
                    <tr>
                        <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500">{{ date('d M Y H:i', strtotime($log->created_at)) }}</td>
                        <td class="py-4 px-6 whitespace-nowrap">
                            <span class="font-bold text-gray-700">{{ $log->actor_name ?? 'System' }}</span>
                            <span class="text-[10px] text-gray-400 uppercase ml-1">{{ $log->actor_role ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap uppercase text-[11px] font-bold text-gray-500">{{ $log->action }}</td>
                        <td class="py-4 px-6 text-sm text-gray-500">{{ $log->after_data['name'] ?? $log->before_data['name'] ?? 'Member #' . $log->member_id }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 px-6 text-center text-sm text-gray-400">Belum ada aktivitas member yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="memberModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300 p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-center mb-8">
            <h3 id="modalTitle" class="font-bold text-xl text-gray-800">Tambah Member</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="memberForm" method="POST">
            @csrf
            <div id="methodField"></div>

            <div class="space-y-5">
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                    <input type="text" name="name" id="inputName" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 focus:bg-white outline-none transition-all placeholder-gray-300" placeholder="Masukkan nama pelanggan" required>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">No. HP</label>
                    <input type="text" name="phone" id="inputPhone" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 focus:bg-white outline-none transition-all placeholder-gray-300" placeholder="Contoh: 08123456789" required>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Saldo Poin</label>
                    <input type="number" name="points" id="inputPoints" class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-green-500 focus:bg-white outline-none transition-all font-bold text-green-600" value="0">
                    <p class="text-[10px] text-gray-400 mt-2 italic">*Poin otomatis bertambah 10 setiap transaksi di kasir</p>
                </div>
            </div>

            <div class="mt-10 flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 py-4 rounded-2xl text-gray-500 font-bold hover:bg-gray-50 transition-colors text-sm">Batal</button>
                <button type="submit" class="flex-1 bg-green-600 text-white rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition-all active:scale-95 text-sm">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(mode) {
        const modal = document.getElementById('memberModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        if (mode === 'add') {
            document.getElementById('modalTitle').innerText = 'Tambah Member';
            document.getElementById('memberForm').action = "{{ route('admin.members.store') }}";
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('memberForm').reset();
            document.getElementById('inputPoints').value = 0;
        }
    }

    function editMember(member) {
        const modal = document.getElementById('memberModal');
        modal.classList.remove('hidden');
        document.getElementById('modalTitle').innerText = 'Edit Member';

        let url = "{{ route('admin.members.update', ':id') }}";
        url = url.replace(':id', member.id);
        document.getElementById('memberForm').action = url;

        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';

        document.getElementById('inputName').value = member.name;
        document.getElementById('inputPhone').value = member.phone;
        document.getElementById('inputPoints').value = member.points;
    }

    function closeModal() {
        document.getElementById('memberModal').classList.add('hidden');
        document.getElementById('memberModal').classList.remove('flex');
    }
</script>
@endsection
