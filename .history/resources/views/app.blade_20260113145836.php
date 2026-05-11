<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MatchaBoy POS - Modern Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .active-link { border-left: 4px solid #4ade80; background: #f0fdf4; color: #166534; }
    </style>
</head>
<body class="bg-gray-50 flex">

    <aside class="w-64 min-h-screen bg-white shadow-md flex flex-col">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold text-green-600">MatchaBoy</h1>
        </div>

        <nav class="flex-1 mt-4">
            <a href="/kasir" class="flex items-center px-6 py-4 text-gray-700 hover:bg-green-50 {{ Request::is('kasir') ? 'active-link' : '' }}">
                <i class="fas fa-cash-register mr-3"></i> Kasir
            </a>
            <a href="/pengeluaran" class="flex items-center px-6 py-4 text-gray-700 hover:bg-green-50 {{ Request::is('pengeluaran') ? 'active-link' : '' }}">
                <i class="fas fa-wallet mr-3"></i> Pengeluaran
            </a>
            <a href="/laporan" class="flex items-center px-6 py-4 text-gray-700 hover:bg-green-50 {{ Request::is('laporan') ? 'active-link' : '' }}">
                <i class="fas fa-chart-line mr-3"></i> Laporan
            </a>
        </nav>

        <div class="p-6 border-t text-sm text-gray-400">
            &copy; 2026 MatchaBoy POS
        </div>
    </aside>

    <main class="flex-1 p-8">
        @yield('content')
    </main>

</body>
</html>
