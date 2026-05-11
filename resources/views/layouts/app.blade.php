<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#16a34a">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <title>MatchaBoy POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { -webkit-tap-highlight-color: transparent; }
        .nav-active { color: #166534; font-weight: bold; }
    </style>
</head>
<body class="bg-gray-100 pb-20"> <main class="w-full">
        @yield('content')
    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t flex justify-around items-center py-3 shadow-lg z-50">
        <a href="/kasir" class="flex flex-col items-center {{ Request::is('kasir') ? 'nav-active' : 'text-gray-400' }}">
            <i class="fas fa-shopping-basket text-xl"></i>
            <span class="text-xs">Kasir</span>
        </a>
        <a href="/pengeluaran" class="flex flex-col items-center {{ Request::is('pengeluaran') ? 'nav-active' : 'text-gray-400' }}">
            <i class="fas fa-wallet text-xl"></i>
            <span class="text-xs">Biaya</span>
        </a>
        <a href="/laporan" class="flex flex-col items-center {{ Request::is('laporan') ? 'nav-active' : 'text-gray-400' }}">
            <i class="fas fa-history text-xl"></i>
            <span class="text-xs">Riwayat</span>
        </a>
        <a href="/shopee" class="flex flex-col items-center {{ Request::is('shopee') ? 'nav-active' : 'text-gray-400' }}">
            <i class="fas fa-store text-xl"></i>
            <span class="text-xs">Shopee</span>
        </a>
    </nav>

</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(registration => {
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                })
                .catch(err => {
                    console.log('ServiceWorker registration failed: ', err);
                });
        });
    }
</script>
</html>
