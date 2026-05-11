<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin MatchaBoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_top,_#fef3c7,_#f8fafc_48%,_#e5e7eb)] flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white/95 backdrop-blur rounded-3xl shadow-2xl border border-white/70 p-8">
        <div class="mb-8">
            <p class="text-[11px] font-bold tracking-[0.3em] uppercase text-amber-500 mb-3">Admin Access</p>
            <h1 class="text-3xl font-black text-gray-900">MatchaBoy</h1>
            <p class="text-sm text-gray-500 mt-2">Login untuk akses panel executive atau staff.</p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-4 rounded-2xl border border-red-100 bg-red-50 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3.5 outline-none focus:ring-2 focus:ring-amber-400" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Password</label>
                <input type="password" name="password" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3.5 outline-none focus:ring-2 focus:ring-amber-400" required>
            </div>
            <button type="submit" class="w-full rounded-2xl bg-gray-900 text-white py-3.5 font-bold hover:bg-black transition-all">Masuk ke Admin</button>
        </form>

        <a href="{{ route('kasir.index') }}" class="mt-5 inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke kasir</span>
        </a>
    </div>
</body>
</html>