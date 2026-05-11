<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - MatchaBoy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Animasi halu untuk sidebar mobile */
        @media (max-width: 768px) {
            .sidebar-hide {
                transform: translateX(-100%);
            }

            .sidebar-show {
                transform: translateX(0);
            }
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden relative">

        <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden"></div>

        <aside id="mainSidebar" class="fixed md:relative w-64 h-full bg-gray-900 text-white flex flex-col shadow-xl z-50 transition-transform duration-300 sidebar-hide md:translate-x-0">
            <div class="h-16 flex items-center justify-between px-4 border-b border-gray-800">
                <h1 class="text-xl font-bold text-green-400 italic">MatchaBoy <span class="text-white not-italic text-xs bg-gray-700 px-2 py-1 rounded">Admin</span></h1>
                <button onclick="toggleSidebar()" class="md:hidden text-gray-400">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto py-4">
                <ul class="space-y-1 px-2">
                    @if(auth()->user()?->isExecutive())
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg {{ Request::routeIs('admin.dashboard') ? 'bg-green-600 text-white shadow-lg shadow-green-200' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition-all">
                                <i class="fas fa-chart-pie w-6"></i>
                                <span class="font-medium">Dashboard</span>
                            </a>
                        </li>
                        <li class="pt-4 pb-2 px-4 text-xs text-gray-500 font-bold uppercase tracking-wider">Master Data</li>
                        <li>
                            <a href="{{ route('admin.menus.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ Request::routeIs('admin.menus.*') ? 'bg-green-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition-all">
                                <i class="fas fa-coffee w-6"></i>
                                <span class="font-medium">Menu Matcha</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ Request::routeIs('admin.categories.*') ? 'bg-green-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition-all">
                                <i class="fas fa-tags w-6"></i>
                                <span class="font-medium">Kategori Biaya</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.coupons.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ Request::routeIs('admin.coupons.*') ? 'bg-green-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition-all">
                                <i class="fas fa-ticket-alt w-6"></i>
                                <span class="font-medium">Master Kupon</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ Request::routeIs('admin.users.*') ? 'bg-green-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition-all">
                                <i class="fas fa-user-shield w-6"></i>
                                <span class="font-medium">User Admin</span>
                            </a>
                        </li>
                    @else
                        <li class="pt-4 pb-2 px-4 text-xs text-gray-500 font-bold uppercase tracking-wider">Akses Staff</li>
                    @endif
                    <li>
                        <a href="{{ route('admin.ingredients.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ Request::routeIs('admin.ingredients.*') ? 'bg-green-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition-all">
                            <i class="fas fa-boxes w-6 text-sm"></i>
                            <span class="font-medium">Stok Bahan</span>
                            @if(($lowStockCount ?? 0) > 0)
                                <span class="ml-auto min-w-[1.5rem] px-2 py-0.5 rounded-full bg-red-500 text-white text-[10px] font-bold text-center">{{ $lowStockCount }}</span>
                            @endif
                        </a>
                    </li>
                    @if(auth()->user()?->isExecutive())
                        <li>
                            <a href="{{ route('admin.reports.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ Request::routeIs('admin.reports.*') ? 'bg-green-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition-all">
                                <i class="fa fa-file-invoice-dollar w-6 text-sm"></i>
                                <span class="font-medium">Executive Summary</span>
                            </a>
                        </li>
                    @endif

                    <li>
                        <a href="{{ route('admin.members.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ Request::routeIs('admin.members.*') ? 'bg-green-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition-all">
                            <i class="fas fa-users w-6"></i>
                            <span class="font-medium">Database Member</span>
                        </a>
                    </li>

                    @if(auth()->user()?->isExecutive())
                        <li>
                            <a href="{{ route('admin.addons.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ Request::routeIs('admin.addons.*') ? 'bg-green-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} transition-all">
                                <i class="fas fa-cookie-bite w-6"></i>
                                <span class="font-medium">Topping & Add-ons</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>

            <div class="p-4 border-t border-gray-800">
                <form method="POST" action="{{ route('admin.logout') }}" class="mb-3">
                    @csrf
                    <button type="submit" class="w-full flex items-center text-gray-400 hover:text-white transition gap-3 text-sm">
                        <i class="fas fa-user-shield"></i>
                        <span>Logout Admin</span>
                    </button>
                </form>
                <a href="/kasir" class="flex items-center text-gray-400 hover:text-white transition gap-3 text-sm">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Ke Halaman Kasir</span>
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-4 md:px-6">
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="p-2 rounded-lg bg-gray-50 text-gray-600 md:hidden outline-none">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 class="text-base md:text-lg font-semibold text-gray-700 truncate">@yield('title', 'Dashboard')</h2>
                </div>

                <div class="flex items-center gap-2 md:gap-3">
                    @if(($lowStockCount ?? 0) > 0)
                        <div class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-xl bg-red-50 text-red-700 border border-red-100">
                            <i class="fas fa-triangle-exclamation text-xs"></i>
                            <span class="text-xs font-bold">{{ $lowStockCount }} stok menipis</span>
                        </div>
                    @endif
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold text-xs">A</div>
                    <span class="text-xs md:text-sm font-medium text-gray-600 hidden sm:inline">{{ auth()->user()?->name }} • {{ auth()->user()?->role }}</span>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 md:p-6">
                <div class="max-w-full">
                    @if(($lowStockCount ?? 0) > 0)
                        <div class="mb-4 rounded-2xl border border-red-100 bg-gradient-to-r from-red-50 to-orange-50 p-4 md:p-5 shadow-sm">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.2em] text-red-500 mb-1">Alert Stok</p>
                                    <h3 class="text-base md:text-lg font-bold text-gray-800">Ada {{ $lowStockCount }} bahan yang sudah menyentuh batas minimum.</h3>
                                    <p class="text-sm text-gray-600 mt-1">
                                        {{ $lowStockIngredients->take(3)->map(fn ($item) => $item->name . ' (' . rtrim(rtrim(number_format((float) $item->stock, 2, '.', ''), '0'), '.') . ' ' . $item->unit . ')')->implode(', ') }}{{ $lowStockCount > 3 ? ', dan lainnya.' : '.' }}
                                    </p>
                                </div>
                                <a href="{{ route('admin.ingredients.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-700 transition-all">
                                    <i class="fas fa-boxes-stacked text-xs"></i>
                                    Cek Stok Bahan
                                </a>
                            </div>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (sidebar.classList.contains('sidebar-hide')) {
                sidebar.classList.remove('sidebar-hide');
                sidebar.classList.add('sidebar-show');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('sidebar-hide');
                sidebar.classList.remove('sidebar-show');
                overlay.classList.add('hidden');
            }
        }
    </script>
</body>

</html>
